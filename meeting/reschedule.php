<?php
use dbObject\ExternalCalendar;
use dbObject\ExternalCalendarEvent;
use dbObject\MeetingBooking;
use dbObject\MeetingProfile;

function meetingRescheduleProfile(MeetingBooking $booking): MeetingProfile
{
    $profile = MeetingProfile::forUser((int)$booking->get('IDuser'));
    // A later change to the public booking calendar does not move existing reservations.
    $profile->set('IDexternalcalendar', $booking->get('IDexternalcalendar'));
    return $profile;
}

function meetingRescheduleSlots(MeetingBooking $booking, MeetingProfile $profile, DateTimeImmutable $day,
    DateTimeImmutable $now, bool $live = false, ?callable $request = null): array
{
    $duration = (int)(($booking->get('end_at')->getTimestamp() - $booking->get('start_at')->getTimestamp()) / 60);
    $preparation = (int)$booking->get('preparation_minutes');
    $closing = (int)$booking->get('closing_minutes');
    $event = commonExternalCalendarParseEvents((string)$booking->get('calendar_data'))[0] ?? null;
    if ($event && ($cached = ExternalCalendarEvent::findForImportedValues((int)$booking->get('IDexternalcalendar'), $event))) {
        $preparation = (int)$cached->get('preparation_minutes');
        $closing = (int)$cached->get('closing_minutes');
    }
    $busy = meetingBusy($profile, $day->modify('-' . $preparation . ' minutes'), $day->modify('+1 day +' . $closing . ' minutes'),
        $live, (string)$booking->get('token'), $request);
    return array_values(array_filter(meetingDay($day, $profile->hours(), $busy, $now, $duration, $preparation, $closing)['slots'],
        static fn(array $slot): bool => $slot['bookable'] && $slot['start'] != $booking->get('start_at')));
}

function meetingCalendarItem(MeetingBooking $booking, ExternalCalendar $calendar, string $resource, callable $request): array
{
    $expectedResource = commonExternalCalendarResolveHref(rtrim($calendar->get('calendar_url'), '/') . '/',
        'omo-meeting-' . $booking->get('token') . '.ics');
    $password = commonExternalCalendarDecryptPassword($calendar->get('password_encrypted'));
    if (!$expectedResource || $resource !== $expectedResource || $password === null) {
        throw new RuntimeException('reschedule_calendar_unavailable');
    }
    $result = $request($resource, $calendar->get('username'), $password, '', 'GET', 0);
    if (empty($result['status'])) {
        throw new RuntimeException(($result['code'] ?? 0) === 404 ? 'reschedule_calendar_changed' : 'reschedule_calendar_unavailable');
    }
    $data = (string)($result['body'] ?? '');
    $components = commonExternalCalendarIcsComponents($data);
    $lines = $components['events'][0] ?? [];
    $uid = commonExternalCalendarIcsProperty($lines, 'UID')['value'] ?? '';
    $events = commonExternalCalendarParseEvents($data, (string)($result['etag'] ?? ''), true);
    if ($uid !== $booking->get('token') . '@omo2.org' || count($components['events']) !== 1 || count($events) !== 1 || $events[0]['is_all_day']) {
        throw new RuntimeException('reschedule_calendar_changed');
    }
    return ['event' => $events[0], 'data' => $data, 'etag' => (string)($result['etag'] ?? ''), 'password' => $password,
        'sequence' => (int)(commonExternalCalendarIcsProperty($lines, 'SEQUENCE')['value'] ?? 0)];
}

function meetingShiftIcs(array $item, DateTimeInterface $start, DateTimeInterface $end, int $revision): string
{
    $utc = new DateTimeZone('UTC');
    $lines = [];
    $depth = 0;
    foreach (commonExternalCalendarUnfoldLines($item['data']) as $line) {
        if (strcasecmp($line, 'BEGIN:VEVENT') === 0) {
            $depth = 1;
            array_push($lines, $line,
                'DTSTART:' . DateTimeImmutable::createFromInterface($start)->setTimezone($utc)->format('Ymd\THis\Z'),
                'DTEND:' . DateTimeImmutable::createFromInterface($end)->setTimezone($utc)->format('Ymd\THis\Z'),
                'DTSTAMP:' . gmdate('Ymd\THis\Z'),
                'SEQUENCE:' . max($revision, $item['sequence'] + 1));
            continue;
        }
        if ($depth > 0 && preg_match('/^BEGIN:/i', $line)) { $depth++; }
        if ($depth === 1 && preg_match('/^(?:DTSTART|DTEND|DTSTAMP|DURATION|SEQUENCE)[:;]/i', $line)) { continue; }
        if ($depth > 0 && preg_match('/^END:/i', $line)) { $depth--; }
        $lines[] = $line;
    }
    return meetingFoldIcs($lines);
}

function meetingPutCalendarItem(ExternalCalendar $calendar, string $resource, array $item, string $data, callable $request): array
{
    // A conditional write protects edits made from a calendar client during rescheduling.
    if (!preg_match('/^"[^"\x00-\x20\x7f]*"$/D', $item['etag'])) { throw new RuntimeException('reschedule_calendar_unavailable'); }
    return $request($resource, $calendar->get('username'), $item['password'], $data, 'PUT', 0, 0, ['If-Match: ' . $item['etag']]);
}

function meetingScheduleText(DateTimeInterface $start, DateTimeInterface $end): string
{
    $zone = new DateTimeZone('Europe/Zurich');
    $localStart = DateTimeImmutable::createFromInterface($start)->setTimezone($zone);
    $localEnd = DateTimeImmutable::createFromInterface($end)->setTimezone($zone);
    return $localStart->format('d.m.Y H:i') . ' – ' . $localEnd->format($localEnd->format('Y-m-d') === $localStart->format('Y-m-d') ? 'H:i' : 'd.m.Y H:i');
}

function meetingReschedule(MeetingBooking $booking, int $userId, string $key, ?int $revision, string $date = '', string $time = '',
    ?callable $request = null, ?callable $mailer = null): MeetingBooking
{
    $id = (int)$booking->getId();
    $ownerId = (int)$booking->get('IDuser');
    if (!$booking->canManage($userId, $key)) { throw new RuntimeException('reschedule_access'); }
    if (!MeetingProfile::lock($ownerId)) { throw new RuntimeException('busy'); }
    $request ??= 'commonExternalCalendarHttpRequest';
    try {
        if (!$booking->load($id, true) || !$booking->canManage($userId, $key)) { throw new RuntimeException('reschedule_access'); }
        $pendingStart = $booking->get('pending_start_at');
        if ($pendingStart instanceof DateTimeInterface || $revision !== null) {
            $currentRevision = (int)$booking->get('schedule_revision');
            if ($revision !== null && $revision !== $currentRevision) { throw new RuntimeException('reschedule_stale'); }
            $retry = $pendingStart instanceof DateTimeInterface;
            if ($retry && $revision !== null) { throw new RuntimeException('reschedule_pending'); }
            $profile = meetingRescheduleProfile($booking);
            $calendar = $profile->getDestinationCalendar();
            if (!$calendar || (string)$calendar->get('provider') !== 'caldav') { throw new RuntimeException('reschedule_calendar_unavailable'); }
            $resource = (string)$booking->get('resource_url');
            $item = meetingCalendarItem($booking, $calendar, $resource, $request);
            $event = $item['event'];
            if ($retry && $event['start_at'] == $pendingStart && $event['end_at'] == $booking->get('pending_end_at')) {
                meetingConfirmReschedule($booking, $calendar, $item['data']);
            } else {
                $zone = new DateTimeZone((string)$profile->get('timezone'));
                $now = new DateTimeImmutable('now', $zone);
                if ($booking->get('start_at') <= $now) { throw new RuntimeException('reschedule_past'); }
                if ($event['start_at'] != $booking->get('start_at') || $event['end_at'] != $booking->get('end_at')) {
                    if ($retry) { meetingClearPendingReschedule($booking); }
                    throw new RuntimeException('reschedule_calendar_changed');
                }
                if ($retry) {
                    $pendingLocal = DateTimeImmutable::createFromInterface($pendingStart)->setTimezone($zone);
                    $date = $pendingLocal->format('Y-m-d');
                    $time = $pendingLocal->format('H:i');
                }
                $day = meetingDate($date, $zone);
                if ($day < $now->setTime(0, 0) || $day > $now->modify('+365 days')) { throw new RuntimeException('date_invalid'); }
                $slots = array_column(meetingRescheduleSlots($booking, $profile, $day, $now, true, $request), null, 'time');
                $slot = $slots[$time] ?? null;
                if (!$slot) {
                    if ($retry) { meetingClearPendingReschedule($booking); }
                    throw new RuntimeException('slot_taken');
                }
                $data = meetingShiftIcs($item, $slot['start'], $slot['booking_end'], $currentRevision + 1);
                $storageZone = new DateTimeZone(date_default_timezone_get());
                $booking->set('pending_start_at', $slot['start']->setTimezone($storageZone));
                $booking->set('pending_end_at', $slot['booking_end']->setTimezone($storageZone));
                meetingSave($booking);
                try {
                    $result = meetingPutCalendarItem($calendar, $resource, $item, $data, $request);
                } catch (RuntimeException $exception) {
                    if (!$retry && $exception->getMessage() === 'reschedule_calendar_unavailable') { meetingClearPendingReschedule($booking); }
                    throw $exception;
                }
                if (empty($result['status'])) {
                    $code = (int)($result['code'] ?? 0);
                    if ($code >= 400 && $code < 500 && $code !== 408) {
                        if ($retry && $code === 412) { throw new RuntimeException('reschedule_pending'); }
                        meetingClearPendingReschedule($booking);
                        throw new RuntimeException(in_array($code, [404, 409, 412], true) ? 'reschedule_calendar_changed' : 'reschedule_write_failed');
                    }
                    throw new RuntimeException('reschedule_pending');
                }
                meetingConfirmReschedule($booking, $calendar, $data);
            }
        }
        meetingDeliverReschedule($booking, $request, $mailer ?? 'meetingMail');
        return $booking;
    } finally {
        MeetingProfile::unlock($ownerId);
    }
}

function meetingClearPendingReschedule(MeetingBooking $booking): void
{
    $booking->set('pending_start_at', null);
    $booking->set('pending_end_at', null);
    meetingSave($booking);
}

function meetingConfirmReschedule(MeetingBooking $booking, ExternalCalendar $calendar, string $data): void
{
    meetingCacheEvent($calendar, $data);
    $booking->ensureManageToken();
    $previous = meetingScheduleText($booking->get('start_at'), $booking->get('end_at'));
    $booking->set('start_at', $booking->get('pending_start_at'));
    $booking->set('end_at', $booking->get('pending_end_at'));
    $booking->set('calendar_data', $data);
    $booking->set('schedule_revision', (int)$booking->get('schedule_revision') + 1);
    $booking->set('reschedule_delivery', json_encode([
        'previous' => $previous,
        'notify' => true,
        'email' => (int)$booking->get('IDuser_guest') <= 0,
        'calendar' => $booking->get('guest_calendar_status') === 'added',
    ], JSON_THROW_ON_ERROR));
    meetingClearPendingReschedule($booking);
}

function meetingDeliverReschedule(MeetingBooking $booking, callable $request, callable $mailer): void
{
    $delivery = $booking->rescheduleDelivery();
    if (!$delivery) { return; }
    $body = meetingT('reschedule_notice', [
        'previous' => $delivery['previous'],
        'current' => meetingScheduleText($booking->get('start_at'), $booking->get('end_at')),
    ]);
    $original = $delivery;
    foreach (['calendar', 'notify', 'email'] as $channel) {
        if (empty($delivery[$channel])) { continue; }
        try {
            if ($channel === 'calendar') { meetingRescheduleVisitorCopy($booking, $request); }
            if ($channel === 'notify') { notificationCenterDispatchMeetingReschedule($booking, $body); }
            if ($channel === 'email' && !$mailer($booking, $body)) { continue; }
            $delivery[$channel] = false;
        } catch (Throwable $exception) {
            error_log('Meeting reschedule ' . $channel . ' retry needed for booking ' . (int)$booking->getId());
        }
    }
    if ($delivery !== $original) {
        try {
            $booking->set('reschedule_delivery', json_encode($delivery, JSON_THROW_ON_ERROR));
            meetingSave($booking);
        } catch (Throwable $exception) {
            error_log('Meeting reschedule deliveries could not be recorded for booking ' . (int)$booking->getId());
        }
    }
}

function meetingRescheduleVisitorCopy(MeetingBooking $booking, callable $request): void
{
    $calendarId = (int)$booking->get('IDexternalcalendar_guest');
    if ($calendarId === (int)$booking->get('IDexternalcalendar')) { return; }
    if ($calendarId <= 0 && !$booking->get('guest_resource_url')) { return; }
    $guestId = (int)$booking->get('IDuser_guest');
    if ($guestId <= 0 || $calendarId <= 0) { throw new RuntimeException('guest_calendar_invalid'); }
    $needsLock = $guestId !== (int)$booking->get('IDuser');
    if ($needsLock && !MeetingProfile::lock($guestId)) { throw new RuntimeException('busy'); }
    try {
        $calendar = meetingVisitorCalendar($guestId, $calendarId);
        $resource = (string)$booking->get('guest_resource_url');
        $item = meetingCalendarItem($booking, $calendar, $resource, $request);
        $data = $item['data'];
        if ($item['event']['start_at'] != $booking->get('start_at') || $item['event']['end_at'] != $booking->get('end_at')) {
            $data = meetingShiftIcs($item, $booking->get('start_at'), $booking->get('end_at'), (int)$booking->get('schedule_revision'));
            $result = meetingPutCalendarItem($calendar, $resource, $item, $data, $request);
            if (empty($result['status'])) { throw new RuntimeException('reschedule_calendar_unavailable'); }
        }
        meetingCacheEvent($calendar, $data);
    } finally {
        if ($needsLock) { MeetingProfile::unlock($guestId); }
    }
}

function meetingRecoverLinks(string $email): void
{
    require_once dirname(__DIR__) . '/common/email_layout.php';
    $bookings = MeetingBooking::upcomingForGuestEmail($email, new DateTimeImmutable());
    if (!$bookings) { return; }
    $links = [];
    try {
        foreach ($bookings as $booking) {
            if (!$booking->get('manage_token')) {
                $ownerId = (int)$booking->get('IDuser');
                if (!MeetingProfile::lock($ownerId)) { continue; }
                try {
                    if (!$booking->load((int)$booking->getId(), true) || $booking->get('status') !== 'confirmed') { continue; }
                    $booking->ensureManageToken();
                } finally { MeetingProfile::unlock($ownerId); }
            }
            $url = commonSecurityUrl($booking->managePath(true));
            $label = meetingScheduleText($booking->get('start_at'), $booking->get('end_at'));
            $links[] = '<li><a href="' . meetingEscape($url) . '">' . meetingEscape($label) . '</a></li>';
        }
        if (!$links) { return; }
        $title = meetingT('recover_title');
        $body = commonRenderMailLayout(['brand_name' => 'OMO', 'heading' => $title,
            'intro_html' => commonMailTextToHtml(meetingT('recover_mail')),
            'body_html' => '<ul>' . implode('', $links) . '</ul>']);
        if (!myHTMLMail(meetingMailFrom(), $email, $title, $body)) { error_log('Meeting recovery email failed'); }
    } catch (Throwable $exception) {
        error_log('Meeting recovery email could not be prepared: ' . get_class($exception));
    }
}

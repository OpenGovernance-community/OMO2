<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/shared_functions.php';
require_once dirname(__DIR__) . '/common/auth.php';
require_once dirname(__DIR__) . '/meeting/service.php';
require_once dirname(__DIR__) . '/meeting/translations.php';

// Explicit opt-in: this test delivers synthetic messages to local Mailpit only.
if (!in_array('--run', $argv, true) || ($GLOBALS['mailHost'] ?? '') !== 'mailpit'
    || (int)($GLOBALS['mailPort'] ?? 0) !== 1025 || !empty($GLOBALS['mailAuth'])) {
    echo "meeting_mailpit_test: SKIP (requires --run and local unauthenticated Mailpit)\n";
    exit;
}
function meetingMailpitGet(string $path): string
{
    $curl = curl_init('http://mailpit:8025/api/v1/' . $path);
    curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5, CURLOPT_PROXY => '']);
    $body = curl_exec($curl);
    if (!is_string($body) || curl_getinfo($curl, CURLINFO_RESPONSE_CODE) !== 200) {
        throw new RuntimeException('Mailpit API request failed');
    }
    return $body;
}

function meetingMailpitFind(string $reference, string $subject): array
{
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $result = json_decode(meetingMailpitGet('search?query=' . rawurlencode('subject:' . $reference)), true, 512, JSON_THROW_ON_ERROR);
        foreach ($result['messages'] ?? [] as $candidate) {
            if (($candidate['Subject'] ?? '') === $subject) { return $candidate; }
        }
        usleep(200000);
    }
    throw new RuntimeException('Synthetic message not found in Mailpit.');
}

function meetingMailpitInvitation(string $messageId, array $detail): string
{
    $path = 'message/' . rawurlencode($messageId);
    $attachment = $detail['Attachments'][0] ?? null;
    if (count($detail['Attachments'] ?? []) !== 1 || ($attachment['FileName'] ?? '') !== 'rendez-vous.ics') {
        throw new RuntimeException('The single downloadable calendar attachment is missing.');
    }
    $file = meetingMailpitGet($path . '/part/' . rawurlencode($attachment['PartID']));
    $raw = meetingMailpitGet($path . '/raw');
    if (!str_contains($raw, 'multipart/alternative') || preg_match_all('~^Content-Type:\h*text/calendar;~mi', $raw) !== 1
        || !preg_match('~^Content-Type:\h*text/calendar; method=REQUEST; charset=UTF-8\r?\nContent-Transfer-Encoding:\h*base64\r?\n\r?\n((?:[a-z0-9+/=]+\r?\n)+)~mi', $raw, $parts)
        || rtrim((string)base64_decode($parts[1], true), "\r\n") !== rtrim($file, "\r\n")) {
        throw new RuntimeException('The calendar request and the downloadable ICS must contain the same event.');
    }
    return $file;
}

$GLOBALS['mailUser'] = '';
$_SERVER['HTTP_HOST'] = 'localhost';
$reference = 'OMO-Mailpit-meeting-test-' . bin2hex(random_bytes(8));
$start = new DateTimeImmutable('tomorrow 10:00', new DateTimeZone('Europe/Zurich'));
$method = ['id' => 'fixture', 'type' => 'video', 'value' => 'https://meet.example.invalid/room?x=1&y=2'];
$ics = meetingIcs(bin2hex(random_bytes(32)), $start, $start->modify('+1 hour'), $reference, 'Rendez-vous d’essai à Bienne.', meetingMethodLabel($method));
$booking = new \dbObject\MeetingBooking();
$booking->setId(987654321);
$booking->set('manage_token', bin2hex(random_bytes(32)));
$booking->set('calendar_data', $ics);
$booking->set('start_at', $start);
$booking->set('end_at', $start->modify('+1 hour'));
$booking->set('meeting_method', json_encode($method));
$booking->set('guest_name', 'Mailpit Test <visitor>');
$booking->set('guest_email', 'meeting-test+visitor@example.invalid');
$booking->set('reason', "Synthetic email test only. No appointment created.\n<script>untrusted input</script>");
if (!meetingMail($booking)) { throw new RuntimeException('Meeting confirmation could not reach Mailpit'); }
$message = meetingMailpitFind($reference, $reference);
$detail = json_decode(meetingMailpitGet('message/' . rawurlencode($message['ID'])), true, 512, JSON_THROW_ON_ERROR);
$html = (string)($detail['HTML'] ?? '');
if (!str_contains($html, "width='640'") || !str_contains($html, 'background:#004663')
    || !str_contains($html, commonMailEscape(meetingT('confirmed')))
    || !str_contains($html, commonMailEscape(commonSecurityUrl($booking->managePath(true))))
    || !str_contains($html, 'Mailpit Test &lt;visitor&gt;')
    || !str_contains($html, commonMailEscape(meetingMethodLabel($method)))
    || !str_contains($html, '&lt;script&gt;untrusted input&lt;/script&gt;') || str_contains($html, '<script>')) {
    throw new RuntimeException('Shared OMO mail layout missing or visitor text not escaped');
}
$receivedIcs = meetingMailpitInvitation($message['ID'], $detail);
$original = commonExternalCalendarIcsComponents($ics)['events'][0];
$firstInvite = commonExternalCalendarIcsComponents($receivedIcs)['events'][0];
if (!in_array('METHOD:REQUEST', commonExternalCalendarUnfoldLines($receivedIcs), true)
    || commonExternalCalendarIcsProperty($firstInvite, 'UID') !== commonExternalCalendarIcsProperty($original, 'UID')
    || (commonExternalCalendarIcsProperty($firstInvite, 'SEQUENCE')['value'] ?? null) !== '0'
    || (commonExternalCalendarIcsProperty($firstInvite, 'ORGANIZER')['value'] ?? '') !== 'mailto:' . meetingMailFrom()[0]
    || (commonExternalCalendarIcsProperty($firstInvite, 'ATTENDEE')['value'] ?? '') !== 'mailto:meeting-test+visitor@example.invalid'
    || !str_contains($receivedIcs, 'Rendez-vous d’essai à Bienne.')) {
    throw new RuntimeException('The first invitation must keep the appointment UID and address the visitor.');
}

$newStart = $start->modify('+1 day +30 minutes');
$newEnd = $newStart->modify('+1 hour');
$booking->set('start_at', $newStart);
$booking->set('end_at', $newEnd);
$booking->set('schedule_revision', 1);
$change = meetingT('reschedule_notice', ['previous' => $start->format('d.m.Y H:i'), 'current' => $newStart->format('d.m.Y H:i')]);
if (!meetingMail($booking, $change)) { throw new RuntimeException('Meeting reschedule could not reach Mailpit'); }
$update = meetingMailpitFind($reference, meetingT('reschedule_mail_subject', ['title' => $reference]));
$updateDetail = json_decode(meetingMailpitGet('message/' . rawurlencode($update['ID'])), true, 512, JSON_THROW_ON_ERROR);
$updatedIcs = meetingMailpitInvitation($update['ID'], $updateDetail);
$revised = commonExternalCalendarIcsComponents($updatedIcs)['events'][0];
$parsed = commonExternalCalendarParseEvents($updatedIcs, '', true)[0];
foreach (['UID', 'ORGANIZER', 'ATTENDEE'] as $property) {
    if (commonExternalCalendarIcsProperty($revised, $property) !== commonExternalCalendarIcsProperty($firstInvite, $property)) {
        throw new RuntimeException('Rescheduling must preserve the original invitation identity.');
    }
}
if ((commonExternalCalendarIcsProperty($revised, 'SEQUENCE')['value'] ?? null) !== '1'
    || $parsed['start_at'] != $newStart || $parsed['end_at'] != $newEnd
    || str_contains(meetingGuestIcs($booking), 'METHOD:REQUEST')) {
    throw new RuntimeException('The email update must carry the new schedule and calendar revision.');
}

$owner = new \dbObject\User();
$owner->set('email', 'meeting-owner-test@example.invalid');
$ownerTitle = $reference . '-owner';
if (!notificationCenterSendEmail($owner, null, $ownerTitle, 'Guest <visitor> : <script>private reason</script>', '/omo/#calendar')) {
    throw new RuntimeException('Personal owner notification could not reach Mailpit');
}
$ownerMessage = meetingMailpitFind($ownerTitle, $ownerTitle);
$ownerDetail = json_decode(meetingMailpitGet('message/' . rawurlencode($ownerMessage['ID'])), true, 512, JSON_THROW_ON_ERROR);
$ownerHtml = (string)($ownerDetail['HTML'] ?? '');
if (($ownerDetail['To'][0]['Address'] ?? '') !== 'meeting-owner-test@example.invalid'
    || !str_contains($ownerHtml, '&lt;script&gt;private reason&lt;/script&gt;') || str_contains($ownerHtml, '<script>')) {
    throw new RuntimeException('Owner recipient or escaping incorrect');
}
echo "meeting_mailpit_test: OK (visitor invitation, reschedule of the same event, escaped owner notification)\n";

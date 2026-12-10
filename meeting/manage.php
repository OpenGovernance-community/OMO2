<?php
require_once dirname(__DIR__) . '/shared_functions.php';
require_once dirname(__DIR__) . '/common/auth.php';
require_once __DIR__ . '/translations.php';
require_once __DIR__ . '/service.php';
require_once __DIR__ . '/reschedule.php';
require_once __DIR__ . '/availability-view.php';

use dbObject\AuthRateLimit;
use dbObject\MeetingBooking;
use dbObject\MeetingProfile;

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: frame-ancestors 'none'; base-uri 'none'; form-action 'self'");

$csrf = commonCsrfToken();
$userId = (int)commonRestoreRememberedUser();
$zone = new DateTimeZone('Europe/Zurich');
$now = new DateTimeImmutable('now', $zone);
$id = (int)filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
$key = is_string($_GET['key'] ?? null) ? $_GET['key'] : '';
$recover = !isset($_GET['id']) && isset($_GET['recover']);
$path = $recover ? '/meeting/manage.php?recover=1' : '/meeting/manage.php';
$booking = null;
$bookings = [];
$confirmed = false;
$dayResults = [];
$selectedDay = null;
$selectedSlot = null;
$feedback = '';
$kind = 'error';
$ip = commonAuthHashIdentifier('meeting-manage-ip', commonGetRequestIp());

try {
    if (!MeetingProfile::isStorageAvailable()) { throw new RuntimeException('storage'); }
    if (empty(AuthRateLimit::consume('meeting-manage-view', $ip, 90, 60)['allowed'])) {
        http_response_code(429);
        throw new RuntimeException('rate');
    }
    if (isset($_GET['id'])) {
        $candidate = new MeetingBooking();
        if ($id <= 0 || !$candidate->load($id) || !$candidate->canManage($userId, $key)) {
            http_response_code(404);
            throw new RuntimeException('reschedule_access');
        }
        $booking = $candidate;
        $isParticipant = $booking->canManage($userId);
        if ($isParticipant) { $key = ''; }
        $path = $booking->managePath(!$isParticipant);
        $confirmedRevision = filter_var($_GET['confirmed'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $confirmed = $confirmedRevision === (int)$booking->get('schedule_revision');
        if ($confirmed) { $path .= '&confirmed=' . $confirmedRevision; }
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['download'])) {
            header('Content-Type: text/calendar; charset=UTF-8');
            header('Content-Disposition: attachment; filename="rendez-vous.ics"');
            echo meetingGuestIcs($booking);
            exit;
        }
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!is_string($_POST['_csrf'] ?? null) || !hash_equals($csrf, $_POST['_csrf'])) {
            http_response_code(403);
            throw new RuntimeException('csrf');
        }
        if (empty(AuthRateLimit::consume('meeting-manage-submit', $ip, 20, 600)['allowed'])) {
            http_response_code(429);
            throw new RuntimeException('rate');
        }
        if ($recover) {
            $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
            if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) { throw new RuntimeException('recover_email_invalid'); }
            $emailKey = commonAuthHashIdentifier('meeting-recovery-email', $email);
            if (!empty(AuthRateLimit::consume('meeting-recover-email', $emailKey, 3, 3600)['allowed'])) { meetingRecoverLinks($email); }
            $_SESSION['meeting_manage_flash'] = ['path' => $path, 'key' => 'recover_sent'];
        } elseif ($booking) {
            $action = $_POST['action'] ?? '';
            if (!in_array($action, ['reschedule', 'retry'], true)) { throw new RuntimeException('reschedule_access'); }
            $revision = filter_var($_POST['revision'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            if ($action === 'reschedule' && $revision === false) { throw new RuntimeException('reschedule_stale'); }
            $date = is_string($_POST['date'] ?? null) ? $_POST['date'] : '';
            $time = is_string($_POST['time'] ?? null) ? $_POST['time'] : '';
            $previousRevision = (int)$booking->get('schedule_revision');
            meetingReschedule($booking, $userId, $key, $action === 'reschedule' ? $revision : null, $date, $time);
            $delivery = $booking->rescheduleDelivery();
            $currentRevision = (int)$booking->get('schedule_revision');
            if ($currentRevision > $previousRevision) {
                $path = $booking->managePath(!$isParticipant) . '&confirmed=' . $currentRevision;
            } elseif (empty($delivery['notify']) && empty($delivery['email']) && empty($delivery['calendar'])) {
                $_SESSION['meeting_manage_flash'] = ['path' => $path, 'key' => 'reschedule_delivery_done'];
            }
        } else {
            throw new RuntimeException('reschedule_access');
        }
        header('Location: ' . $path, true, 303);
        exit;
    }
    $flash = $_SESSION['meeting_manage_flash'] ?? [];
    if (($flash['path'] ?? null) === $path) {
        unset($_SESSION['meeting_manage_flash']);
        $feedback = $flash['key'];
        $kind = 'success';
    }
    if (!$booking && !$recover && $userId > 0) { $bookings = MeetingBooking::upcomingForUser($userId, $now); }
} catch (Throwable $exception) {
    $feedback = $exception instanceof RuntimeException ? $exception->getMessage() : '';
    if (!in_array($feedback, ['storage', 'unavailable', 'rate', 'csrf', 'busy', 'reschedule_access', 'reschedule_stale', 'reschedule_past',
        'reschedule_calendar_unavailable', 'reschedule_calendar_changed', 'reschedule_pending', 'reschedule_write_failed',
        'date_invalid', 'slot_taken', 'recover_email_invalid'], true)) {
        error_log('Meeting management failed: ' . get_class($exception));
        $feedback = 'unavailable';
    }
}

$pending = $booking && $booking->get('pending_start_at') instanceof DateTimeInterface;
$past = $booking && $booking->get('start_at') <= $now;
$delivery = $booking ? $booking->rescheduleDelivery() : [];
$undelivered = !empty($delivery['notify']) || !empty($delivery['email']) || !empty($delivery['calendar']);
if ($booking && !$confirmed && !$pending && !$past) {
    try {
        $originalStart = DateTimeImmutable::createFromInterface($booking->get('start_at'))->setTimezone($zone);
        $requestedMonth = $_GET['month'] ?? null;
        $date = $_POST['date'] ?? $_GET['date'] ?? ($requestedMonth === null ? $originalStart->format('Y-m-d') : null);
        if ($date !== null) { $selectedDay = meetingDate(is_string($date) ? $date : '', $zone); }
        $monthValue = $selectedDay?->format('Y-m') ?? (is_string($requestedMonth) ? $requestedMonth : '');
        $month = meetingDate($monthValue . '-01', $zone);
        $lastDate = $now->modify('+365 days');
        if ($month < $now->modify('first day of this month')->setTime(0, 0) || $month > $lastDate
            || ($selectedDay && ($selectedDay < $now->setTime(0, 0) || $selectedDay > $lastDate))) { throw new RuntimeException('date_invalid'); }

        $profile = meetingRescheduleProfile($booking);
        if (!$profile->getDestinationCalendar()) { throw new RuntimeException('reschedule_calendar_unavailable'); }
        [$durationMinutes, $preparationMinutes, $closingMinutes] = meetingRescheduleTiming($booking);
        $dayResults = meetingAvailableMonth($profile, $month, $now, $durationMinutes, $preparationMinutes, $closingMinutes, $booking);
        if ($selectedDay && $_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['time'])) {
            $time = is_string($_GET['time']) ? $_GET['time'] : '';
            $selectedSlot = meetingFindSlot($dayResults[$selectedDay->format('Y-m-d')], $time);
            if (!$selectedSlot) { throw new RuntimeException('slot_taken'); }
        }
    } catch (Throwable $exception) {
        $availabilityError = $exception->getMessage();
        if ($feedback === '') {
            $feedback = in_array($availabilityError, ['date_invalid', 'reschedule_calendar_unavailable', 'slot_taken'], true)
                ? $availabilityError : 'unavailable';
        }
    }
}
$headingKey = $booking ? ($confirmed ? 'reschedule_confirmed_heading' : 'reschedule_action') : ($recover ? 'recover_title' : 'reschedule_list');
$heading = meetingT($headingKey);
$inlineFeedback = $kind === 'error' && in_array($feedback, ['reschedule_access', 'reschedule_calendar_unavailable', 'reschedule_calendar_changed',
    'storage', 'unavailable', 'date_invalid', 'recover_email_invalid'], true);
?>
<!doctype html>
<html lang="<?= meetingEscape(translationBundleResolveRequestLocale('lang', translationBundleGetSupportedLocales(), 'fr')) ?>">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= meetingEscape($heading) ?> - OMO</title>
    <script src="<?= meetingEscape(commonAssetUrl('/shared_functions.js')) ?>"></script>
    <script>sharedApplyDocumentTheme();</script>
    <link rel="stylesheet" href="<?= meetingEscape(commonAssetUrl('/common/assets/components.css')) ?>">
    <link rel="stylesheet" href="<?= meetingEscape(commonAssetUrl('/common/meeting/public.css')) ?>">
    <link rel="stylesheet" href="<?= meetingEscape(commonAssetUrl('/common/notifications/notifications.css')) ?>">
</head>
<body class="meeting-page">
<main class="generic-page-shell meeting-shell">
    <div class="meeting-topbar">
        <a href="/omo/#calendar" class="meeting-brand"><span><img class="meeting-brand__logo" src="<?= meetingEscape(commonAssetUrl('/img/omo2/logo-omo-dark.png')) ?>" width="1076" height="332" alt="OMO2"></span></a>
    </div>
    <section class="generic-soft-panel generic-soft-panel--elevated generic-soft-panel--stack meeting-summary<?= $confirmed ? ' meeting-summary--confirmed' : '' ?>">
        <div class="meeting-summary__heading">
            <?php if ($confirmed): ?><span class="meeting-success-mark"><?= meetingIcon('check') ?></span><?php endif; ?>
            <h1 class="generic-card-title generic-card-title--display"><?= meetingEscape($heading) ?></h1>
        </div>
        <?php if ($feedback): ?>
            <p class="generic-feedback is-<?= $kind ?>" role="<?= $kind === 'error' ? 'alert' : 'status' ?>"<?= $inlineFeedback ? '' : ' data-meeting-feedback="' . $kind . '"' ?>><?= meetingEscape(meetingT($feedback)) ?></p>
        <?php endif; ?>
        <?php if ($recover): ?>
            <p class="meeting-muted"><?= meetingEscape(meetingT('recover_hint')) ?></p>
            <form class="generic-form-stack" method="post" action="<?= meetingEscape($path) ?>">
                <input type="hidden" name="_csrf" value="<?= meetingEscape($csrf) ?>">
                <label class="generic-form-field">
                    <span><?= meetingEscape(meetingT('email')) ?></span>
                    <input class="generic-form-control" name="email" type="email" maxlength="254" autocomplete="email" required>
                </label>
                <button class="generic-action-button generic-action-button--main"><?= meetingEscape(meetingT('recover_submit')) ?></button>
            </form>
        <?php elseif ($booking): ?>
            <?php $title = commonExternalCalendarParseEvents((string)$booking->get('calendar_data'))[0]['title'] ?? ''; ?>
            <div class="generic-soft-panel generic-soft-panel--tinted generic-soft-panel--stack">
                <?php if ($title !== ''): ?><h2 class="generic-card-title generic-card-title--medium"><?= meetingEscape($title) ?></h2><?php endif; ?>
                <span class="generic-meta-label"><?= meetingEscape(meetingT($confirmed ? 'reschedule_new' : 'reschedule_current')) ?></span>
                <strong><?= meetingEscape(meetingScheduleText($booking->get('start_at'), $booking->get('end_at'))) ?></strong>
                <span class="generic-help-text"><?= meetingEscape(meetingT('reschedule_zone')) ?></span>
                <?php if ($method = $booking->meetingMethod()): ?><span><?= meetingEscape(meetingMethodLabel($method)) ?></span><?php endif; ?>
            </div>
            <?php if ($pending || $undelivered): ?>
                <?php if ($feedback !== 'reschedule_pending'): ?>
                    <p class="generic-help-text"><?= meetingEscape(meetingT($pending ? 'reschedule_pending' : 'reschedule_delivery_pending')) ?></p>
                <?php endif; ?>
                <form method="post" action="<?= meetingEscape($path) ?>">
                    <input type="hidden" name="_csrf" value="<?= meetingEscape($csrf) ?>">
                    <button class="generic-action-button generic-action-button--secondary" name="action" value="retry"><?= meetingEscape(meetingT($pending ? 'reschedule_retry' : 'reschedule_delivery_retry')) ?></button>
                </form>
            <?php endif; ?>
            <?php if ($past && !$pending): ?>
                <p class="generic-help-text"><?= meetingEscape(meetingT('reschedule_past')) ?></p>
            <?php endif; ?>
            <a class="generic-action-button generic-action-button--link" href="<?= meetingEscape($path . '&download=1') ?>"><?= meetingEscape(meetingT('download')) ?></a>
        <?php elseif (!isset($_GET['id']) && $userId > 0): ?>
            <?php if (!$bookings && !$feedback): ?><p class="meeting-muted"><?= meetingEscape(meetingT('reschedule_list_empty')) ?></p><?php endif; ?>
            <?php foreach ($bookings as $upcoming): ?>
                <div class="generic-soft-panel generic-soft-panel--tinted generic-soft-panel--stack">
                    <h2 class="generic-card-title generic-card-title--medium"><?= meetingEscape(commonExternalCalendarParseEvents((string)$upcoming->get('calendar_data'))[0]['title'] ?? meetingT('title')) ?></h2>
                    <p><?= meetingEscape(meetingScheduleText($upcoming->get('start_at'), $upcoming->get('end_at'))) ?></p>
                    <a class="generic-action-button generic-action-button--secondary" href="<?= meetingEscape($upcoming->managePath()) ?>"><?= meetingEscape(meetingT('reschedule_action')) ?></a>
                </div>
            <?php endforeach; ?>
        <?php elseif (!isset($_GET['id'])): ?>
            <p class="meeting-muted"><?= meetingEscape(meetingT('reschedule_sign_in')) ?></p>
            <a class="generic-action-button generic-action-button--main" href="/omo/#calendar"><?= meetingEscape(meetingT('reschedule_open_omo')) ?></a>
        <?php endif; ?>
        <?php if (!$recover && !$booking && !$userId): ?>
            <a class="meeting-back" href="/meeting/manage.php?recover=1"><?= meetingEscape(meetingT('recover_title')) ?></a>
        <?php elseif ($booking && $userId && $booking->canManage($userId)): ?>
            <a class="meeting-back" href="/meeting/manage.php"><?= meetingEscape(meetingT('reschedule_list')) ?></a>
        <?php endif; ?>
    </section>
    <?php if ($dayResults):
        $renderSelection = static function (DateTimeImmutable $selectedDay, array $selectedSlot) use ($path, $csrf, $booking): void {
            ?>
            <form class="generic-form-stack generic-form-stack--compact" method="post" action="<?= meetingEscape($path . '#meeting-times') ?>">
                <input type="hidden" name="_csrf" value="<?= meetingEscape($csrf) ?>">
                <input type="hidden" name="revision" value="<?= (int)$booking->get('schedule_revision') ?>">
                <input type="hidden" name="date" value="<?= $selectedDay->format('Y-m-d') ?>">
                <input type="hidden" name="time" value="<?= meetingEscape($selectedSlot['time']) ?>">
                <button class="generic-action-button generic-action-button--main generic-action-button--wide" name="action" value="reschedule"><?= meetingEscape(meetingT('reschedule_confirm')) ?><?= meetingIcon('arrow') ?></button>
            </form>
            <?php
        };
        meetingRenderAvailability($path, $month, $now, $dayResults, $selectedDay, $selectedSlot, $durationMinutes,
            $preparationMinutes, $renderSelection, originalStart: $originalStart);
    endif; ?>
</main>
<script src="<?= meetingEscape(commonAssetUrl('/common/notifications/notifications.js')) ?>"></script>
<script>
    const meetingFeedback = document.querySelector('[data-meeting-feedback]');
    if (meetingFeedback && typeof window.commonNotify === 'function') {
        window.commonNotify(meetingFeedback.textContent.trim(), meetingFeedback.dataset.meetingFeedback);
        meetingFeedback.remove();
    }
</script>
</body>
</html>

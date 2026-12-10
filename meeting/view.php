<?php
// Public booking presentation, rendered only through index.php.
if (!isset($csrf, $monthKeys)) { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/common/meeting/steps.php';
function meetingIcon(string $name): string
{
    $paths = [
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/>',
        'repeat' => '<path d="m17 2 4 4-4 4M3 11V9a3 3 0 0 1 3-3h15M7 22l-4-4 4-4m14-1v2a3 3 0 0 1-3 3H3"/>',
        'arrow' => '<path d="M4 12h16m-6-6 6 6-6 6"/>',
        'previous' => '<path d="m14 6-6 6 6 6"/>', 'next' => '<path d="m10 6 6 6-6 6"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'user' => '<circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2Z"/>',
        'note' => '<path d="M14 2H5v20h14V7Zm0 0v5h5M8 12h8m-8 4h6"/>',
    ];
    return '<svg class="meeting-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ($paths[$name] ?? $paths['calendar']) . '</svg>';
}
$formatDay = static fn(DateTimeInterface $date): string => $date->format('j') . ' ' . mb_strtolower(meetingT($monthKeys[(int)$date->format('n')])) . ' ' . $date->format('Y');
$displayName = trim($ownerName);
$shareTitle = $displayName !== '' ? meetingT('share_title', ['name' => $displayName]) : meetingT('title');
$shareDescription = $displayName !== '' ? meetingT('share_description', ['name' => $displayName]) : meetingT('title');
$siteBaseUrl = rtrim((string)appGetCurrentSiteBaseUrl(), '/');
$shareUrl = $siteBaseUrl !== '' ? $siteBaseUrl . $path : $path;
$shareImageUrl = $ownerPhoto;
if ($shareImageUrl !== '' && str_starts_with($shareImageUrl, '/') && $siteBaseUrl !== '') {
    $shareImageUrl = $siteBaseUrl . $shareImageUrl;
}
$activeStep = $receipt || $draft ? 3 : ($selectedSlot ? 2 : 1);
$currentMonth = $now->modify('first day of this month')->setTime(0, 0);
$durationMinutes = $receipt ? (int)(($receipt->get('end_at')->getTimestamp() - $receipt->get('start_at')->getTimestamp()) / 60) : ($draft['duration'] ?? ($draft ? 60 : ($durationMinutes ?? 30)));
$methods = $profile ? $profile->methods() : [];
$selectedMethod = $receipt ? $receipt->meetingMethod() : ($draft ? ($draft['method'] ?? null) : ($selectedMethod ?? ($methods[0] ?? null)));
$methodQuery = $selectedMethod ? '&method=' . rawurlencode($selectedMethod['id']) : '';
$monthData = ['month' => ($month ?? $currentMonth)->format('Y-m'), 'path' => $path, 'durationSlots' => intdiv($durationMinutes, 30), 'maxDuration' => $profile ? $profile->maxDurationMinutes() : 60, 'days' => [], 'dates' => [], 'weekdays' => [], 'labels' => []];
$monthData['preparationMinutes'] = $profile ? (int)$profile->get('preparation_minutes') : 0;
foreach (($dayResults ?? []) as $date => $result) {
    $dateObject = new DateTimeImmutable($date, $zone);
    $monthData['dates'][$date] = $formatDay($dateObject);
    $monthData['weekdays'][$date] = meetingT(meetingWeekdayKeys()[(int)$dateObject->format('N')]);
    $monthData['days'][$date] = ['state' => $result['state'], 'workingCount' => $result['workingCount'] ?? 0,
        'busySlotCount' => $result['busySlotCount'] ?? 0, 'slots' => array_map(static fn(array $slot): array => [
            'time' => $slot['time'], 'end' => $slot['end']->format('H:i'), 'startEpoch' => $slot['start']->getTimestamp(),
            'free' => $slot['free'], 'pause' => $slot['pause'], 'bookable' => $slot['bookable'],
            'beforeFree' => $slot['before_free'], 'afterFree' => $slot['after_free'],
        ], $result['slots'])];
}
foreach (['free', 'partial', 'full', 'closed', 'day_availability', 'select_day', 'day_hint', 'select_time', 'no_slots', 'pause', 'occupied', 'change_time', 'loading_month', 'unavailable', 'wait', 'continue', 'range_unavailable', 'duration_limited'] as $key) {
    $monthData['labels'][$key] = meetingT($key);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
    <script src="<?= meetingEscape(commonAssetUrl('/shared_functions.js')) ?>"></script>
    <script>sharedApplyDocumentTheme();</script>
    <title><?= meetingEscape($shareTitle) ?> - OMO</title>
    <meta name="description" content="<?= meetingEscape($shareDescription) ?>">
    <link rel="canonical" href="<?= meetingEscape($shareUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="OMO2 · OpenMyOrganization">
    <meta property="og:title" content="<?= meetingEscape($shareTitle) ?>">
    <meta property="og:description" content="<?= meetingEscape($shareDescription) ?>">
    <meta property="og:url" content="<?= meetingEscape($shareUrl) ?>">
    <?php if ($shareImageUrl !== ''): ?>
        <meta property="og:image" content="<?= meetingEscape($shareImageUrl) ?>">
        <meta property="og:image:alt" content="<?= meetingEscape(meetingT('share_image_alt', ['name' => $displayName])) ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= meetingEscape($shareTitle) ?>">
    <meta name="twitter:description" content="<?= meetingEscape($shareDescription) ?>">
    <?php if ($shareImageUrl !== ''): ?><meta name="twitter:image" content="<?= meetingEscape($shareImageUrl) ?>"><?php endif; ?>
    <link rel="stylesheet" href="<?= meetingEscape(commonAssetUrl('/common/assets/components.css')) ?>"><link rel="stylesheet" href="<?= meetingEscape(commonAssetUrl('/common/meeting/public.css')) ?>">
    <link rel="stylesheet" href="/common/notifications/notifications.css">
</head>
<body class="meeting-page">
<main class="generic-page-shell meeting-shell">
    <div class="meeting-topbar">
        <a class="meeting-brand" href="<?= meetingEscape($path) ?>" aria-label="<?= meetingEscape(meetingT('title')) ?>"><span><img class="meeting-brand__logo" src="<?= meetingEscape(commonAssetUrl('/img/omo2/logo-omo-dark.png')) ?>" alt="OMO" width="1076" height="332"><span class="meeting-brand__label"><?= meetingEscape(meetingT('title')) ?></span></span></a>
        <?php if ($profile): ?>
        <?= commonMeetingRenderSteps(
            [meetingT('step_time'), meetingT('step_details'), meetingT('step_confirm')],
            $activeStep,
            (bool)$receipt,
            meetingT('steps')
        ) ?>
        <?php endif; ?>
    </div>
    <header class="generic-soft-panel generic-soft-panel--elevated meeting-host">
        <?php if ($ownerName): ?>
            <div class="meeting-avatar" aria-hidden="true"><span><?= meetingEscape(\dbObject\User::buildInitials($ownerName)) ?></span><?php if ($ownerPhoto): ?><img src="<?= meetingEscape($ownerPhoto) ?>" alt="" width="96" height="96" data-meeting-avatar referrerpolicy="no-referrer"><?php endif; ?></div>
        <?php endif; ?>
        <div class="meeting-host__copy">
            <h1 class="generic-card-title generic-card-title--display"><?= meetingEscape($displayName ? meetingT('book_with', ['name' => $displayName]) : meetingT('title')) ?></h1>
            <div class="meeting-meta"><span><?= meetingIcon('globe') ?>Europe/Zurich</span>
                <?php if ($profile && !$receipt && !$draft): ?>
                <form class="meeting-duration" method="get" action="<?= meetingEscape($path) ?>">
                    <input type="hidden" name="month" value="<?= meetingEscape($monthData['month']) ?>">
                    <?php if ($selectedDay): ?><input type="hidden" name="date" value="<?= meetingEscape($selectedDay->format('Y-m-d')) ?>"><?php endif; ?>
                    <label class="generic-inline-help"><?= meetingIcon('clock') ?><select name="duration" data-meeting-duration class="generic-form-control generic-form-control--compact" aria-label="<?= meetingEscape(meetingT('duration')) ?>">
                        <?php for ($minutes = 30; $minutes <= $profile->maxDurationMinutes(); $minutes += 30): ?><option value="<?= $minutes ?>"<?= $minutes === $durationMinutes ? ' selected' : '' ?>><?= meetingEscape(meetingT('duration_minutes', ['minutes' => $minutes])) ?></option><?php endfor; ?>
                    </select></label>
                    <?php if ($methods): ?>
                    <label class="generic-inline-help meeting-method"><?= meetingIcon('user') ?><select name="method" data-meeting-method class="generic-form-control generic-form-control--compact" aria-label="<?= meetingEscape(meetingT('method')) ?>">
                        <?php foreach ($methods as $method): ?><option value="<?= meetingEscape($method['id']) ?>"<?= ($selectedMethod['id'] ?? '') === $method['id'] ? ' selected' : '' ?>><?= meetingEscape(meetingMethodLabel($method)) ?></option><?php endforeach; ?>
                    </select></label>
                    <?php endif; ?>
                    <noscript><button class="generic-action-button generic-action-button--secondary"><?= meetingEscape(meetingT('continue')) ?></button></noscript>
                </form>
                <?php else: ?><span><?= meetingIcon('clock') ?><?= meetingEscape(meetingT('duration_minutes', ['minutes' => $durationMinutes])) ?></span><?php endif; ?>
            </div>
        </div>
        <div class="meeting-host__note"><span class="meeting-icon-disc"><?= meetingIcon('calendar') ?></span><span><?= meetingEscape(meetingT('tagline')) ?><small><?= meetingEscape(meetingT('tagline_hint')) ?></small></span></div>
    </header>
    <?php if ($error): ?><p class="generic-feedback is-error" role="alert" data-meeting-error><?= meetingEscape($error) ?></p><?php endif; ?>
    <?php if ($receipt || $draft): ?>
        <?php
        $summaryStart = $receipt ? DateTimeImmutable::createFromInterface($receipt->get('start_at'))->setTimezone($zone) : new DateTimeImmutable($draft['date'] . ' ' . $draft['time'], $zone);
        $summaryEnd = $receipt ? DateTimeImmutable::createFromInterface($receipt->get('end_at'))->setTimezone($zone) : $summaryStart->modify('+' . $durationMinutes . ' minutes');
        $summaryName = $receipt ? $receipt->get('guest_name') : $draft['name'];
        $summaryEmail = $receipt ? $receipt->get('guest_email') : $draft['email'];
        $summaryReason = $receipt ? $receipt->get('reason') : $draft['reason'];
        ?>
        <section class="generic-soft-panel generic-soft-panel--elevated generic-soft-panel--stack meeting-summary <?= $receipt ? 'meeting-summary--confirmed' : '' ?>">
            <div class="meeting-summary__heading">
                <?php if ($receipt): ?><span class="meeting-success-mark"><?= meetingIcon('check') ?></span><?php endif; ?>
                <h2 class="generic-card-title generic-card-title--display"><?= meetingEscape(meetingT($receipt ? 'confirmed_heading' : 'summary')) ?></h2>
                <p class="meeting-muted"><?= meetingEscape(meetingT($receipt ? 'confirmed_hint' : 'summary_hint', ['name' => $displayName])) ?></p>
            </div>
            <div class="meeting-summary__details">
                <div class="generic-soft-panel generic-soft-panel--tinted meeting-detail-row"><span class="meeting-icon-disc"><?= meetingIcon('calendar') ?></span><div><span class="meeting-muted"><?= meetingEscape(meetingT('date_time')) ?></span><strong><?= meetingEscape($formatDay($summaryStart)) ?> &middot; <?= meetingEscape($summaryStart->format('H:i') . ' - ' . $summaryEnd->format('H:i')) ?></strong><span class="meeting-muted">Europe/Zurich</span></div></div>
                <div class="generic-soft-panel generic-soft-panel--tinted meeting-detail-row"><span class="meeting-icon-disc"><?= meetingIcon('user') ?></span><div><span class="meeting-muted"><?= meetingEscape(meetingT('your_details')) ?></span><strong><?= meetingEscape($summaryName) ?></strong><span class="meeting-muted"><?= meetingEscape($summaryEmail) ?></span></div></div>
                <div class="generic-soft-panel generic-soft-panel--tinted meeting-detail-row"><span class="meeting-icon-disc"><?= meetingIcon('note') ?></span><div><span class="meeting-muted"><?= meetingEscape(meetingT('reason')) ?></span><strong><?= nl2br(meetingEscape($summaryReason)) ?></strong></div></div>
                <?php if ($selectedMethod): ?><div class="generic-soft-panel generic-soft-panel--tinted meeting-detail-row"><span class="meeting-icon-disc"><?= meetingIcon('user') ?></span><div><span class="meeting-muted"><?= meetingEscape(meetingT('method')) ?></span><strong><?= meetingEscape(meetingMethodLabel($selectedMethod)) ?></strong></div></div><?php endif; ?>
            </div>
            <?php if ($receipt): ?>
                <?php if ($receipt->get('guest_calendar_status')): ?>
                    <p class="<?= $receipt->get('guest_calendar_status') === 'added' ? 'meeting-muted' : 'generic-feedback is-error' ?>" role="status"><?= meetingEscape(meetingT($receipt->get('guest_calendar_status') === 'added' ? 'visitor_calendar_added' : 'visitor_calendar_pending')) ?></p>
                    <?php if ($receipt->get('guest_calendar_status') === 'pending' && (int)$receipt->get('IDuser_guest') === (int)($visitor['id'] ?? 0) && $visitor): ?>
                        <form method="post" action="<?= meetingEscape($path) ?>"><input type="hidden" name="csrf" value="<?= meetingEscape($csrf) ?>"><input type="hidden" name="action" value="confirm"><input type="hidden" name="token" value="<?= meetingEscape($receipt->get('token')) ?>"><button class="generic-action-button generic-action-button--secondary"><?= meetingEscape(meetingT('retry_calendar')) ?></button></form>
                    <?php endif; ?>
                <?php endif; ?>
                <p class="<?= $receipt->get('email_sent_at') ? 'meeting-muted' : 'generic-feedback is-error' ?>" role="status"><?= meetingEscape(meetingT($receipt->get('email_sent_at') ? 'email_sent' : 'email_failed')) ?></p>
                <a class="generic-action-button generic-action-button--main generic-action-button--wide" href="<?= meetingEscape($path . '?receipt=' . $receipt->get('token') . '&download=1') ?>"><?= meetingIcon('calendar') ?><?= meetingEscape(meetingT('download')) ?></a>
                <?php if ($receipt->get('manage_token')): ?>
                    <a class="generic-action-button generic-action-button--secondary generic-action-button--wide" href="<?= meetingEscape($receipt->managePath(true)) ?>"><?= meetingEscape(meetingT('reschedule_action')) ?></a>
                <?php endif; ?>
                <?php if (!$receipt->get('email_sent_at')): ?>
                    <form method="post" action="<?= meetingEscape($path) ?>"><input type="hidden" name="csrf" value="<?= meetingEscape($csrf) ?>"><input type="hidden" name="action" value="confirm"><input type="hidden" name="token" value="<?= meetingEscape($receipt->get('token')) ?>"><button class="generic-action-button generic-action-button--secondary"><?= meetingEscape(meetingT('retry_email')) ?></button></form>
                <?php endif; ?>
            <?php else: ?>
                <?php if (!empty($draft['guest_calendar_id'])): ?><p class="generic-help-text"><?= meetingEscape(meetingT('visitor_calendar_planned', ['calendar' => $draft['guest_calendar_title']])) ?></p><?php endif; ?>
                <form method="post" action="<?= meetingEscape($path) ?>" data-meeting-confirm><input type="hidden" name="csrf" value="<?= meetingEscape($csrf) ?>"><input type="hidden" name="action" value="confirm"><input type="hidden" name="token" value="<?= meetingEscape($draft['token']) ?>"><button class="generic-action-button generic-action-button--main generic-action-button--wide"><?= meetingEscape(meetingT('confirm')) ?><?= meetingIcon('arrow') ?></button></form>
                <a class="meeting-back" href="<?= meetingEscape($path . '?date=' . $draft['date'] . '&duration=' . $durationMinutes . $methodQuery) ?>"><?= meetingEscape(meetingT('back')) ?></a>
            <?php endif; ?>
        </section>
    <?php elseif ($profile && $dayResults): ?>
        <div class="meeting-layout">
            <section class="generic-soft-panel generic-soft-panel--elevated generic-soft-panel--stack" aria-labelledby="meeting-month">
                <div class="meeting-month-nav">
                    <h2 id="meeting-month" class="generic-card-title generic-card-title--large"><?= meetingEscape(meetingT($monthKeys[(int)$month->format('n')]) . ' ' . $month->format('Y')) ?></h2>
                    <nav aria-label="<?= meetingEscape(meetingT('availability')) ?>">
                        <?php if ($month > $currentMonth): ?><a class="generic-action-button generic-action-button--secondary generic-action-button--icon-only" href="<?= meetingEscape($path . '?month=' . $month->modify('-1 month')->format('Y-m') . '&duration=' . $durationMinutes . $methodQuery) ?>" aria-label="<?= meetingEscape(meetingT('previous')) ?>"><?= meetingIcon('previous') ?></a><?php else: ?><button class="generic-action-button generic-action-button--secondary generic-action-button--icon-only generic-action-button--unavailable" disabled aria-label="<?= meetingEscape(meetingT('previous')) ?>"><?= meetingIcon('previous') ?></button><?php endif; ?>
                        <a class="generic-action-button generic-action-button--secondary" href="<?= meetingEscape($path . '?date=' . $now->format('Y-m-d') . '&duration=' . $durationMinutes . $methodQuery . '#meeting-times') ?>"><?= meetingEscape(meetingT('today')) ?></a>
                        <?php if ($month->modify('+1 month') <= $now->modify('+365 days')): ?><a class="generic-action-button generic-action-button--secondary generic-action-button--icon-only" href="<?= meetingEscape($path . '?month=' . $month->modify('+1 month')->format('Y-m') . '&duration=' . $durationMinutes . $methodQuery) ?>" aria-label="<?= meetingEscape(meetingT('next')) ?>"><?= meetingIcon('next') ?></a><?php else: ?><button class="generic-action-button generic-action-button--secondary generic-action-button--icon-only generic-action-button--unavailable" disabled aria-label="<?= meetingEscape(meetingT('next')) ?>"><?= meetingIcon('next') ?></button><?php endif; ?>
                    </nav>
                </div>
                <div class="meeting-calendar">
                    <?php foreach (meetingWeekdayKeys() as $label): ?><span class="meeting-calendar__weekday" title="<?= meetingEscape(meetingT($label)) ?>"><?= meetingEscape(mb_substr(meetingT($label), 0, 3)) ?></span><?php endforeach; ?>
                    <?php for ($i = 1; $i < (int)$month->format('N'); $i++): ?><span aria-hidden="true"></span><?php endfor; ?>
                    <?php foreach ($dayResults as $date => $data): ?>
                        <?php
                        $dayLabel = !empty($data['workingCount']) ? meetingT('day_availability', ['free' => $data['workingCount'] - $data['busySlotCount'], 'total' => $data['workingCount']]) : meetingT($data['state']);
                        $dateLabel = $formatDay(new DateTimeImmutable($date, $zone)) . ' : ' . $dayLabel;
                        $occupationAttributes = !empty($data['busySlotCount']) ? ' data-busy-slots="' . (int)$data['busySlotCount'] . '" style="--param-freebusy-busy-hue:' . (48 * (1 - $data['busySlotCount'] / $data['workingCount'])) . '"' : '';
                        ?>
                        <?php if ($data['state'] === 'closed'): ?><span class="meeting-calendar__day" data-state="closed" aria-label="<?= meetingEscape($dateLabel) ?>"><strong><?= (int)substr($date, -2) ?></strong></span>
                        <?php else: ?><a class="meeting-calendar__day" data-date="<?= meetingEscape($date) ?>" data-state="<?= $data['state'] ?>"<?= $occupationAttributes ?> title="<?= meetingEscape($dayLabel) ?>" href="<?= meetingEscape($path . '?date=' . $date . '&duration=' . $durationMinutes . $methodQuery . '#meeting-times') ?>" aria-label="<?= meetingEscape($dateLabel) ?>" <?= $selectedDay && $selectedDay->format('Y-m-d') === $date ? 'aria-current="date"' : '' ?>><strong><?= (int)substr($date, -2) ?></strong></a><?php endif; ?>
                    <?php endforeach; ?>
                </div>
                <ul class="meeting-legend" aria-label="<?= meetingEscape(meetingT('availability')) ?>"><?php foreach (['free', 'occupation', 'closed'] as $state): ?><li data-state="<?= $state ?>"><span class="meeting-status-dot" aria-hidden="true"></span><?= meetingEscape(meetingT($state === 'closed' ? 'closed_short' : ($state === 'occupation' ? 'occupation_scale' : $state))) ?></li><?php endforeach; ?></ul>
            </section>
            <aside id="meeting-times" class="generic-soft-panel generic-soft-panel--elevated generic-soft-panel--stack meeting-times" aria-labelledby="meeting-day">
                <?php if (!$selectedDay): ?>
                    <div class="meeting-empty"><span class="meeting-icon-disc"><?= meetingIcon('calendar') ?></span><h2 id="meeting-day" class="generic-card-title generic-card-title--large"><?= meetingEscape(meetingT('select_day')) ?></h2><p class="meeting-muted"><?= meetingEscape(meetingT('day_hint')) ?></p></div>
                <?php else: ?>
                    <?php if ($selectedSlot): ?>
                        <div class="meeting-selection">
                            <p class="meeting-eyebrow"><?= meetingEscape(meetingT(meetingWeekdayKeys()[(int)$selectedDay->format('N')])) ?></p>
                            <div class="meeting-selection__line"><h2 id="meeting-day" class="generic-card-title generic-card-title--big"><?= meetingEscape($formatDay($selectedDay)) ?></h2><strong class="meeting-selection__time"><?= meetingEscape($selectedSlot['time'] . ' - ' . $selectedSlot['booking_end']->format('H:i')) ?></strong></div>
                            <a href="<?= meetingEscape($path . '?date=' . $selectedDay->format('Y-m-d') . '&duration=' . $durationMinutes . $methodQuery . '#meeting-times') ?>"><?= meetingEscape(meetingT('change_time')) ?></a>
                        </div>
                        <form class="generic-form-stack generic-form-stack--compact" method="post" action="<?= meetingEscape($path . '#meeting-times') ?>">
                            <input type="hidden" name="csrf" value="<?= meetingEscape($csrf) ?>"><input type="hidden" name="date" value="<?= meetingEscape($selectedDay->format('Y-m-d')) ?>"><input type="hidden" name="time" value="<?= meetingEscape($selectedSlot['time']) ?>"><input type="hidden" name="duration" value="<?= $durationMinutes ?>"><input type="hidden" name="method" value="<?= meetingEscape($selectedMethod['id'] ?? '') ?>">
                            <label class="meeting-honeypot" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
                            <?php if ($identifiedVisitor): ?>
                                <input type="hidden" name="identity_user_id" value="<?= (int)$identifiedVisitor['id'] ?>">
                                <div class="generic-inline-help generic-meta meeting-identity" data-meeting-identity data-identity-key="<?= (int)$profile->get('IDuser') ?>:<?= (int)$identifiedVisitor['id'] ?>">
                                    <span class="meeting-identity__details" title="<?= meetingEscape($identifiedVisitor['name'] . ' · ' . $identifiedVisitor['email']) ?>"><strong><?= meetingEscape($identifiedVisitor['name']) ?></strong> · <?= meetingEscape($identifiedVisitor['email']) ?></span>
                                    <button type="submit" name="action" value="manual_identity" formnovalidate class="generic-action-button generic-action-button--compact generic-action-button--link"><?= meetingEscape(meetingT('not_me')) ?></button>
                                </div>
                                <?php if (count($visitorCalendars)): ?>
                                    <label class="generic-form-field"><span><?= meetingEscape(meetingT('visitor_calendar')) ?></span>
                                        <select name="guest_calendar_id" class="generic-form-control generic-form-control--compact">
                                            <option value="0"<?= $visitorCalendarId === 0 ? ' selected' : '' ?>><?= meetingEscape(meetingT('visitor_calendar_none')) ?></option>
                                            <?php foreach ($visitorCalendars as $calendar): ?><option value="<?= (int)$calendar->getId() ?>"<?= $visitorCalendarId === (int)$calendar->getId() ? ' selected' : '' ?>><?= meetingEscape($calendar->get('title')) ?></option><?php endforeach; ?>
                                        </select>
                                    </label>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if ($identifiedVisitor): ?><template data-meeting-manual-fields><?php endif; ?>
                                <div class="generic-form-grid generic-form-grid--pair"><?php foreach (['name', 'email'] as $field): ?><label class="generic-form-field"><span><?= meetingEscape(meetingT($field)) ?></span><input class="generic-form-control generic-form-control--compact" name="<?= $field ?>" type="<?= $field === 'email' ? 'email' : 'text' ?>" autocomplete="<?= $field ?>" maxlength="<?= $field === 'email' ? 254 : 190 ?>" required value="<?= meetingEscape($identifiedVisitor ? '' : $guest[$field]) ?>"></label><?php endforeach; ?></div>
                            <?php if ($identifiedVisitor): ?></template><?php endif; ?>
                            <label class="generic-form-field"><span><?= meetingEscape(meetingT('reason')) ?></span><textarea class="generic-form-control generic-form-control--compact" name="reason" rows="3" maxlength="4000" required placeholder="<?= meetingEscape(meetingT('reason_placeholder')) ?>"><?= meetingEscape($guest['reason']) ?></textarea></label>
                            <p class="generic-help-text"><?= meetingEscape(meetingT('privacy')) ?></p>
                            <button class="generic-action-button generic-action-button--main generic-action-button--wide"><?= meetingEscape(meetingT('review')) ?><?= meetingIcon('arrow') ?></button>
                        </form>
                    <?php else: ?>
                        <div><p class="meeting-eyebrow"><?= meetingEscape(meetingT(meetingWeekdayKeys()[(int)$selectedDay->format('N')])) ?></p><h2 id="meeting-day" class="generic-card-title generic-card-title--large"><?= meetingEscape($formatDay($selectedDay)) ?></h2></div>
                        <p class="meeting-muted"><?= meetingEscape(meetingT('select_time')) ?></p>
                        <?php if ($dayResults[$selectedDay->format('Y-m-d')]['state'] === 'full' || !$dayResults[$selectedDay->format('Y-m-d')]['slots']): ?><p class="generic-help-text"><?= meetingEscape(meetingT('no_slots')) ?></p><?php endif; ?>
                        <div class="meeting-slots">
                            <?php $inPause = false; foreach ($dayResults[$selectedDay->format('Y-m-d')]['slots'] as $slot): ?>
                                <?php if ($slot['pause']): ?>
                                    <?php if (!$inPause): ?><div class="meeting-slots__pause" role="separator" aria-label="<?= meetingEscape(meetingT('pause')) ?>"></div><?php endif; ?>
                                    <?php $inPause = true; continue; ?>
                                <?php endif; ?>
                                <?php $inPause = false; ?>
                                <?php if ($slot['selection_time'] !== null): ?><a class="generic-action-button generic-action-button--choice meeting-slot" href="<?= meetingEscape($path . '?date=' . $selectedDay->format('Y-m-d') . '&time=' . $slot['selection_time'] . '&duration=' . $durationMinutes . $methodQuery . '#meeting-times') ?>"><?= meetingEscape($slot['time'] . ' - ' . $slot['end']->format('H:i')) ?></a>
                                <?php elseif ($slot['free']): ?><button class="generic-action-button generic-action-button--choice generic-action-button--choice-limited meeting-slot" disabled title="<?= meetingEscape(meetingT('duration_limited')) ?>" aria-label="<?= meetingEscape($slot['time'] . ' - ' . $slot['end']->format('H:i') . ' : ' . meetingT('duration_limited')) ?>"><?= meetingEscape($slot['time'] . ' - ' . $slot['end']->format('H:i')) ?></button>
                                <?php else: ?><button class="generic-action-button generic-action-button--secondary generic-action-button--unavailable meeting-slot" disabled aria-label="<?= meetingEscape($slot['time'] . ' - ' . $slot['end']->format('H:i') . ' : ' . meetingT('occupied')) ?>"><?= meetingEscape($slot['time'] . ' - ' . $slot['end']->format('H:i')) ?></button><?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </aside>
        </div>
    <?php elseif ($profile): ?><a class="meeting-back" href="<?= meetingEscape($path) ?>"><?= meetingEscape(meetingT('back')) ?></a><?php endif; ?>
    <footer class="meeting-footer"><a href="/meeting/manage.php?recover=1"><?= meetingEscape(meetingT('recover_title')) ?></a> &middot; <?= meetingEscape(meetingT('powered_by')) ?> <a href="/">OMO2</a> &middot; <a href="/">OpenMyOrganization</a></footer>
</main>
<script src="/common/notifications/notifications.js"></script>
<?php if ($profile && !$receipt && !$draft && !empty($dayResults)): ?>
<script type="application/json" data-meeting-month-data><?= json_encode($monthData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
<script src="/common/calendar/availability-model.js?v=<?= (int)filemtime(dirname(__DIR__) . '/common/calendar/availability-model.js') ?>"></script>
<script src="/common/calendar/availability-view.js?v=<?= (int)filemtime(dirname(__DIR__) . '/common/calendar/availability-view.js') ?>"></script>
<script src="/meeting/meeting.js?v=<?= (int)filemtime(__DIR__ . '/meeting.js') ?>"></script>
<?php endif; ?>
<script>
document.querySelectorAll('[data-meeting-error]').forEach(function (message) {
    if (typeof window.commonNotify === 'function') {
        window.commonNotify(message.textContent, {type: 'error', duration: 5000});
        message.hidden = true;
    }
});
document.querySelectorAll('[data-meeting-avatar]').forEach(function (image) {
    function fallback() { image.hidden = true; }
    image.addEventListener('error', fallback);
    if (image.complete && !image.naturalWidth) { fallback(); }
});
document.querySelectorAll('[data-meeting-identity]').forEach(function (identity) {
    var form = identity.closest('form');
    var template = form.querySelector('[data-meeting-manual-fields]');
    var storageKey = 'meeting-manual-identity:' + identity.dataset.identityKey;
    function useManualIdentity(focus) {
        form.querySelector('[name="identity_user_id"]').value = '0';
        var calendar = form.querySelector('[name="guest_calendar_id"]');
        if (calendar) { calendar.closest('label').remove(); }
        identity.replaceWith(template.content.cloneNode(true));
        template.remove();
        var mode = document.createElement('input');
        mode.type = 'hidden'; mode.name = 'identity_mode'; mode.value = 'manual';
        form.appendChild(mode);
        if (focus) { form.querySelector('[name="name"]').focus(); }
    }
    identity.querySelector('button').addEventListener('click', function (event) {
        event.preventDefault();
        try { sessionStorage.setItem(storageKey, '1'); } catch (error) { /* Optional browser persistence. */ }
        useManualIdentity(true);
    });
    try { if (sessionStorage.getItem(storageKey) === '1') { useManualIdentity(false); } } catch (error) { /* Keep the identified form. */ }
});
document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        var button = event.submitter || form.querySelector('button');
        if (button && button.name) {
            var action = document.createElement('input');
            action.type = 'hidden'; action.name = button.name; action.value = button.value;
            form.appendChild(action);
        }
        if (button) { button.disabled = true; button.textContent = <?= json_encode(meetingT('wait')) ?>; }
    });
});
</script>
</body>
</html>

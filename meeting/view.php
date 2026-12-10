<?php
// Public booking presentation, rendered only through index.php.
if (!isset($csrf, $now)) { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/common/meeting/steps.php';
require_once __DIR__ . '/availability-view.php';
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
$durationMinutes = $receipt ? (int)(($receipt->get('end_at')->getTimestamp() - $receipt->get('start_at')->getTimestamp()) / 60) : ($draft['duration'] ?? ($draft ? 60 : ($durationMinutes ?? 30)));
$methods = $profile ? $profile->methods() : [];
$selectedMethod = $receipt ? $receipt->meetingMethod() : ($draft ? ($draft['method'] ?? null) : ($selectedMethod ?? ($methods[0] ?? null)));
$methodQuery = $selectedMethod ? '&method=' . rawurlencode($selectedMethod['id']) : '';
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
                    <input type="hidden" name="month" value="<?= meetingEscape($month->format('Y-m')) ?>">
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
                <div class="generic-soft-panel generic-soft-panel--tinted meeting-detail-row"><span class="meeting-icon-disc"><?= meetingIcon('calendar') ?></span><div><span class="meeting-muted"><?= meetingEscape(meetingT('date_time')) ?></span><strong><?= meetingEscape(meetingFormatDay($summaryStart)) ?> &middot; <?= meetingEscape($summaryStart->format('H:i') . ' - ' . $summaryEnd->format('H:i')) ?></strong><span class="meeting-muted">Europe/Zurich</span></div></div>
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
    <?php elseif ($profile && $dayResults):
        $renderSelection = static function (DateTimeImmutable $selectedDay, array $selectedSlot) use ($path, $csrf, $durationMinutes,
            $selectedMethod, $identifiedVisitor, $profile, $visitorCalendars, $visitorCalendarId, $guest): void {
            ?>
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
            <?php
        };
        meetingRenderAvailability($path, $month, $now, $dayResults, $selectedDay, $selectedSlot, $durationMinutes,
            (int)$profile->get('preparation_minutes'), $renderSelection,
            maxDuration: $profile->maxDurationMinutes(), methodId: $selectedMethod['id'] ?? null);
    ?>
    <?php elseif ($profile): ?><a class="meeting-back" href="<?= meetingEscape($path) ?>"><?= meetingEscape(meetingT('back')) ?></a><?php endif; ?>
    <footer class="meeting-footer">
        <?php if (!$receipt): ?><a href="/meeting/manage.php?recover=1"><?= meetingEscape(meetingT('recover_title')) ?></a> &middot; <?php endif; ?>
        <?= meetingEscape(meetingT('powered_by')) ?> <a href="/">OMO2</a> &middot; <a href="/">OpenMyOrganization</a>
    </footer>
</main>
<script src="/common/notifications/notifications.js"></script>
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

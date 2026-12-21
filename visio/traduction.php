<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/shared_functions.php';
require_once dirname(__DIR__) . '/common/auth.php';
require_once dirname(__DIR__) . '/common/visio_translation_broadcast.php';

use dbObject\AuthRateLimit;
use dbObject\VideoRoom;

$locale = commonAuthGetTranslationLocale();
$translate = visioTranslationTranslator($locale);
$escape = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$path = '/visio/traduction.php';
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$userId = (int)commonGetCurrentUserId();

header('Cache-Control: no-store, private');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');

$respond = static function (int $status, array $payload): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload, JSON_THROW_ON_ERROR);
    exit;
};

if ($userId <= 0) {
    if ($isPost) {
        $respond(401, ['message' => $translate('login_required')]);
    }
    $organization = commonResolveOrganizationContext(1);
    if (commonGetRequestSubdomain(commonGetRequestHost()) === '' && commonGetRequestedOrganizationId() <= 0) {
        $organization['domain'] = '';
    }
    commonRenderMagicLoginPage([
        'title' => $translate('title'),
        'appName' => 'OMO2',
        'intro' => $translate('login_intro'),
        'returnTo' => $path,
        'organization' => $organization,
        'layout' => 'public',
        'headHtml' => commonStylesheetTags('/common/assets/components.css'),
    ]);
    exit;
}

$csrf = commonCsrfToken();
if ($isPost && (!is_string($_POST['_csrf'] ?? null) || !hash_equals($csrf, $_POST['_csrf']))) {
    $respond(403, ['message' => $translate('csrf')]);
}

if ($isPost && isset($_POST['broadcast'])) {
    session_write_close();
    try {
        $action = $_POST['broadcast'];
        $result = match ($action) {
            'start' => visioStartTranslationBroadcast($_POST, $userId, $translate),
            'publish', 'keepalive', 'stop' => visioUpdateTranslationBroadcast($_POST, $userId, $translate),
            default => [422, ['message' => $translate('service_error')]],
        };
    } catch (Throwable $error) {
        error_log('Live translation broadcast failed: ' . get_class($error) . ' at ' . $error->getFile() . ':' . $error->getLine());
        $result = [503, ['message' => $translate('service_error')]];
    }
    $respond(...$result);
}

$room = null;
if ($isPost && array_key_exists('room', $_POST)) {
    $code = $_POST['room'];
    $room = is_string($code) ? VideoRoom::findByInvitation($code) : null;
    if (!$room || !$room->hasValidContribution()) {
        $respond(403, ['message' => $translate('room_unavailable')]);
    }
}

$direct = $isPost && ($_POST['source'] ?? '') === 'jitsi';
if ($direct && (!$room || !visioDirectTranslationAvailable())) {
    $respond(503, ['message' => $translate('service_error')]);
}
$participant = $_POST['participant'] ?? '';
if ($direct && (!is_string($participant) || !preg_match('/\A[a-f0-9]{8}\z/D', $participant))) {
    $respond(422, ['message' => $translate('jitsi_join_first')]);
}

$organizationId = (int)$room?->get('IDorganization') ?: commonAiContextOrganization($userId);
$translationAccess = visioTranslationAccess($userId, $room, $organizationId);
$unavailable = '';
if (isset($translationAccess['error'])) {
    $unavailable = $translationAccess['error'] === 'organization_blocked'
        ? commonAiOrganizationBlockedMessage()
        : $translate($translationAccess['error']);
}

if ($isPost) {
    if ($unavailable !== '') {
        $respond($translationAccess['status'], ['message' => $unavailable]);
    }
    $language = $_POST['language'] ?? '';
    if (!in_array($language, VISIO_TRANSLATION_LANGUAGES, true)) {
        $respond(422, ['message' => $translate('invalid_language')]);
    }

    $userHash = commonAuthHashIdentifier('visio-translation-user', (string)$userId);
    $limit = AuthRateLimit::consume('visio-translation', $userHash, 12, 60);
    if (empty($limit['allowed'])) {
        $respond(429, ['message' => $translate('rate_limit')]);
    }
    session_write_close();

    [$httpStatus, $data] = visioTranslationOpenAiPost('realtime/translations/client_secrets', [
        'expires_after' => ['anchor' => 'created_at', 'seconds' => $direct ? 60 : 30],
        'session' => [
            'model' => 'gpt-realtime-translate',
            'audio' => ['output' => ['language' => $language]],
        ],
    ], $translationAccess['key'], $userHash);
    $token = $data['value'] ?? null;
    if ($httpStatus >= 200 && $httpStatus < 300 && is_string($token) && $token !== '') {
        $connection = $direct ? visioDirectTranslationConnection($room, $userId, $participant, $language, $token)
            : ['value' => $token];
        if ($connection === null) {
            error_log('Could not encrypt a Jitsi translation ticket.');
            $respond(503, ['message' => $translate('service_error')]);
        }
        $respond(200, $connection);
    }

    $respond(...visioTranslationOpenAiError($httpStatus, $translate));
}

?>
<!doctype html>
<html lang="<?= $escape($locale) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($translate('title')) ?></title>
    <?= commonStylesheetTags('/shared_css.css') ?>
    <?php if ($unavailable === ''): ?>
        <?= commonStylesheetTags('/visio/traduction.css') ?>
        <?= commonStylesheetTags('/common/notifications/notifications.css') ?>
        <script src="<?= $escape(commonAssetUrl('/common/notifications/notifications.js')) ?>" defer></script>
        <script src="<?= $escape(commonAssetUrl('/visio/traduction-texte.js')) ?>" defer></script>
        <script src="<?= $escape(commonAssetUrl('/visio/traduction-partage.js')) ?>" defer></script>
    <?php endif; ?>
</head>
<body class="generic-public-page">
<main class="generic-page-shell generic-stack" style="--param-page-shell-width: 960px">
    <header class="generic-public-brand">
        <a href="/visio/" aria-label="<?= $escape($translate('back')) ?>">
            <img class="generic-public-brand__logo" src="/img/omo2/logo-omo-dark.png" alt="OMO2" width="1076" height="332">
        </a>
    </header>
    <section class="generic-soft-panel generic-soft-panel--stack">
        <h1 class="generic-card-title generic-card-title--display"><?= $escape($translate('title')) ?></h1>
        <?php if ($unavailable !== ''): ?>
            <p class="generic-description"><?= $escape($unavailable) ?></p>
        <?php else: ?>
            <p class="generic-description"><?= $escape($translate('intro')) ?></p>
            <form id="visio-translation-broadcast" class="generic-form-stack" method="post" action="<?= $escape($path) ?>"
                data-translation-storage-key="visio-translation-<?= (int)$userId ?>-<?= (int)$organizationId ?>">
                <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                <fieldset class="generic-fieldset">
                    <legend class="generic-form-label"><?= $escape($translate('targets')) ?></legend>
                    <div class="generic-form-grid generic-form-grid--compact" style="--param-form-grid-min: 125px">
                        <?php foreach (VISIO_TRANSLATION_LANGUAGES as $language): ?>
                            <label class="generic-checkbox">
                                <input type="checkbox" name="languages[]" value="<?= $escape($language) ?>"<?= in_array($language, ['fr', 'de', 'it'], true) ? ' checked' : '' ?>>
                                <?= $escape($translate($language)) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <label class="generic-checkbox">
                    <input type="checkbox" name="transcribe_original" value="1">
                    <?= $escape($translate('include_original')) ?>
                </label>
                <div class="generic-action-row generic-action-row--start">
                    <button type="submit" class="generic-action-button generic-action-button--main" disabled><?= $escape($translate('start')) ?></button>
                    <button type="button" class="generic-action-button" data-translation-stop disabled><?= $escape($translate('stop')) ?></button>
                </div>
                <p class="generic-help-text" role="status" data-translation-status hidden></p>
                <noscript><p class="generic-help-text"><?= $escape($translate('no_js')) ?></p></noscript>
                <div class="generic-soft-panel generic-soft-panel--stack" data-translation-meter
                    data-translation-rate="<?= VISIO_TRANSLATION_USD_PER_MINUTE ?>"
                    data-transcription-rate="<?= VISIO_TRANSCRIPTION_USD_PER_MINUTE ?>" hidden>
                    <div class="generic-form-grid generic-form-grid--compact" style="--param-form-grid-min: 145px">
                        <div>
                            <p class="generic-meta-label"><?= $escape($translate('cost_estimate')) ?></p>
                            <p class="generic-meta-value" data-translation-cost></p>
                        </div>
                        <div>
                            <p class="generic-meta-label"><?= $escape($translate('cost_duration')) ?></p>
                            <p class="generic-meta-value" data-translation-duration></p>
                        </div>
                        <div>
                            <p class="generic-meta-label"><?= $escape($translate('cost_channels')) ?></p>
                            <p class="generic-meta-value" data-translation-channels></p>
                        </div>
                        <div>
                            <p class="generic-meta-label"><?= $escape($translate('cost_per_minute')) ?></p>
                            <p class="generic-meta-value" data-translation-per-minute></p>
                        </div>
                    </div>
                    <p class="generic-help-text">
                        <span data-translation-cost-rates></span>
                        <a href="https://developers.openai.com/api/docs/pricing#transcription" target="_blank" rel="noopener noreferrer"><?= $escape($translate('cost_pricing')) ?></a>
                    </p>
                </div>
                <section class="generic-soft-panel generic-soft-panel--stack" data-translation-share hidden>
                    <h2 class="generic-card-title"><?= $escape($translate('share_title')) ?></h2>
                    <div class="generic-action-row generic-action-row--start visio-translation-share">
                        <img class="visio-translation-share__qr" width="192" height="192" alt="<?= $escape($translate('share_qr')) ?>" hidden>
                        <div class="generic-form-stack generic-form-stack--compact">
                            <p class="generic-description"><?= $escape($translate('share_intro')) ?></p>
                            <div class="generic-action-row generic-action-row--start">
                                <button type="button" class="generic-action-button" data-translation-copy-link><?= $escape($translate('share_copy')) ?></button>
                                <a class="generic-action-button" data-translation-share-link target="_blank" rel="noopener noreferrer"><?= $escape($translate('share_open')) ?></a>
                                <button type="submit" class="generic-action-button" data-translation-new-link disabled><?= $escape($translate('share_new')) ?></button>
                            </div>
                        </div>
                    </div>
                </section>
                <div class="generic-form-stack" data-translation-output hidden>
                    <div class="generic-form-field" data-translation-reader-language>
                        <label class="generic-form-label" for="translation-language"><?= $escape($translate('reader_language')) ?></label>
                        <select id="translation-language" class="generic-form-control"></select>
                    </div>
                    <div class="generic-form-grid" data-translation-text-grid>
                        <div class="generic-form-field" data-translation-original hidden>
                            <label class="generic-form-label" for="translation-original"><?= $escape($translate('original_transcript')) ?></label>
                            <textarea id="translation-original" class="generic-form-control" rows="10" placeholder="<?= $escape($translate('original_placeholder')) ?>" dir="auto" translate="no" readonly></textarea>
                        </div>
                        <div class="generic-form-field" data-translation-translated>
                            <label class="generic-form-label" for="translation-text"><?= $escape($translate('transcript')) ?></label>
                            <textarea id="translation-text" class="generic-form-control" rows="10" placeholder="<?= $escape($translate('placeholder')) ?>" translate="no" readonly></textarea>
                            <div class="generic-action-row generic-action-row--start">
                                <button type="button" class="generic-action-button" data-translation-copy hidden><?= $escape($translate('copy_transcript')) ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <script id="visio-translation-messages" type="application/json"><?= visioTranslationMessages($translate, array_merge(
                VISIO_TRANSLATION_LANGUAGES, ['permission', 'connecting', 'listening', 'reconnecting', 'stopped',
                    'service_error', 'connection_lost', 'connection_timeout', 'microphone_denied', 'microphone_unavailable',
                    'microphone_ended', 'https_required', 'unsupported', 'transcript_copied', 'transcript_copy_failed',
                    'targets_required', 'share_copied', 'share_copy_failed', 'share_finishing', 'share_delivery_failed',
                    'cost_rates']
            )) ?></script>
        <?php endif; ?>
    </section>
</main>
</body>
</html>

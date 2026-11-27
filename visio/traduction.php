<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/shared_functions.php';
require_once dirname(__DIR__) . '/common/auth.php';
require_once dirname(__DIR__) . '/common/visio_translation.php';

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

$translationAccess = visioTranslationAccess($userId, $room);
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

    $request = curl_init('https://api.openai.com/v1/realtime/translations/client_secrets');
    curl_setopt_array($request, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $translationAccess['key'],
            'Content-Type: application/json',
            'OpenAI-Safety-Identifier: ' . $userHash,
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'expires_after' => ['anchor' => 'created_at', 'seconds' => $direct ? 60 : 30],
            'session' => [
                'model' => 'gpt-realtime-translate',
                'audio' => ['output' => ['language' => $language]],
            ],
        ], JSON_THROW_ON_ERROR),
    ]);
    $raw = curl_exec($request);
    $httpStatus = curl_getinfo($request, CURLINFO_RESPONSE_CODE);
    $data = is_string($raw) ? json_decode($raw, true) : null;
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

    error_log('Live translation session failed (OpenAI HTTP ' . $httpStatus . ', cURL ' . curl_errno($request) . ').');
    if ($httpStatus === 429) {
        $respond(429, ['message' => $translate('rate_limit')]);
    }
    $messageKey = in_array($httpStatus, [401, 403, 404], true) ? 'service_denied' : 'service_error';
    $respond(502, ['message' => $translate($messageKey)]);
}

?>
<!doctype html>
<html lang="<?= $escape($locale) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($translate('title')) ?></title>
    <?= commonStylesheetTags('/shared_css.css') ?>
    <?= commonStylesheetTags('/common/assets/components.css') ?>
    <?php if ($unavailable === ''): ?>
        <?= commonStylesheetTags('/common/notifications/notifications.css') ?>
        <script src="<?= $escape(commonAssetUrl('/common/notifications/notifications.js')) ?>" defer></script>
        <script src="<?= $escape(commonAssetUrl('/visio/traduction.js')) ?>" defer></script>
    <?php endif; ?>
</head>
<body class="generic-public-page">
<main class="generic-page-shell generic-stack" style="--param-page-shell-width: 760px">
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
            <form id="visio-translation" class="generic-form-stack" method="post" action="<?= $escape($path) ?>">
                <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                <div class="generic-form-field">
                    <label class="generic-form-label" for="translation-language"><?= $escape($translate('target')) ?></label>
                    <select id="translation-language" class="generic-form-control" name="language">
                        <?= visioTranslationLanguageOptions($locale, $translate) ?>
                    </select>
                </div>
                <div class="generic-action-row generic-action-row--start">
                    <button type="submit" class="generic-action-button generic-action-button--main" disabled><?= $escape($translate('start')) ?></button>
                    <button type="button" class="generic-action-button" data-translation-stop disabled><?= $escape($translate('stop')) ?></button>
                    <button type="button" class="generic-action-button" data-translation-copy hidden><?= $escape($translate('copy_transcript')) ?></button>
                </div>
                <p class="generic-help-text" role="status" data-translation-status hidden></p>
                <noscript><p class="generic-help-text"><?= $escape($translate('no_js')) ?></p></noscript>
                <div class="generic-form-field">
                    <label class="generic-form-label" for="translation-text"><?= $escape($translate('transcript')) ?></label>
                    <textarea id="translation-text" class="generic-form-control" rows="10" placeholder="<?= $escape($translate('placeholder')) ?>" readonly></textarea>
                </div>
            </form>
            <script id="visio-translation-messages" type="application/json"><?= visioTranslationClientMessages($translate) ?></script>
        <?php endif; ?>
    </section>
</main>
</body>
</html>

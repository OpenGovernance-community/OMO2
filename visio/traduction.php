<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/shared_functions.php';
require_once dirname(__DIR__) . '/common/auth.php';
require_once dirname(__DIR__) . '/common/ai_access.php';
require_once dirname(__DIR__) . '/common/translation_bundles.php';

use dbObject\AuthRateLimit;

$sourceLang = [
    'title' => ['text' => 'Traduction en direct', 'context' => 'Microphone translation test page title'],
    'login_intro' => ['text' => 'Connectez-vous avec votre compte OMO2 pour tester la traduction en direct.', 'context' => 'Sign in to the microphone translation test page'],
    'back' => ['text' => 'Retour à la visioconférence', 'context' => 'Link back to the video application'],
    'intro' => ['text' => 'Choisissez une langue cible, démarrez le micro, puis parlez. Le son est transmis à OpenAI, qui détecte automatiquement la langue parlée.', 'context' => 'Instructions and microphone audio disclosure for live translation'],
    'target' => ['text' => 'Traduire vers', 'context' => 'Target language selector label'],
    'start' => ['text' => 'Démarrer le micro', 'context' => 'Start microphone translation button'],
    'stop' => ['text' => 'Arrêter', 'context' => 'Stop microphone translation button'],
    'transcript' => ['text' => 'Texte traduit', 'context' => 'Live translated text field label'],
    'placeholder' => ['text' => 'La traduction s’affichera ici au fil de la parole.', 'context' => 'Empty translated text field placeholder'],
    'permission' => ['text' => 'Autorisation du micro en attente…', 'context' => 'Waiting for browser microphone permission'],
    'connecting' => ['text' => 'Connexion au service de traduction…', 'context' => 'Opening the live translation connection'],
    'listening' => ['text' => 'Micro actif. Vous pouvez parler.', 'context' => 'Live microphone is transmitting audio'],
    'reconnecting' => ['text' => 'Connexion interrompue. Tentative de rétablissement…', 'context' => 'Temporary live translation connection interruption'],
    'stopped' => ['text' => 'Micro arrêté.', 'context' => 'Microphone translation was stopped'],
    'session_closed' => ['text' => 'La session est terminée. Vous pouvez redémarrer le micro.', 'context' => 'Translation service closed the session normally'],
    'login_required' => ['text' => 'Reconnectez-vous à OMO2 pour démarrer une traduction.', 'context' => 'The signed-in session expired before starting live translation'],
    'access_denied' => ['text' => 'Votre compte n’a pas accès aux fonctions IA.', 'context' => 'Account does not have AI access for live translation'],
    'configuration' => ['text' => 'Configurez une clé API OpenAI sur le serveur pour activer ce test.', 'context' => 'OpenAI API configuration is missing for this test'],
    'csrf' => ['text' => 'Rechargez la page avant de démarrer la traduction.', 'context' => 'Expired translation session request token'],
    'invalid_language' => ['text' => 'Choisissez une langue de destination proposée.', 'context' => 'Unsupported translation target validation'],
    'rate_limit' => ['text' => 'La limite de nouvelles sessions est atteinte. Réessayez dans un instant.', 'context' => 'Live translation session creation request rate limit'],
    'service_denied' => ['text' => 'OpenAI a refusé la session. Vérifiez la clé API et l’accès au modèle de traduction.', 'context' => 'OpenAI rejected live translation credentials or model access'],
    'service_error' => ['text' => 'Le service de traduction est indisponible. Réessayez dans un instant.', 'context' => 'Live translation service or session setup error'],
    'connection_lost' => ['text' => 'La connexion au service de traduction a été perdue.', 'context' => 'Live translation connection permanently dropped'],
    'connection_timeout' => ['text' => 'La connexion au service de traduction a pris trop de temps.', 'context' => 'Live translation connection did not open in time'],
    'microphone_denied' => ['text' => 'Autorisez l’accès au micro dans votre navigateur, puis réessayez.', 'context' => 'Browser microphone access denied'],
    'microphone_unavailable' => ['text' => 'Le micro est indisponible. Vérifiez qu’il est branché et accessible.', 'context' => 'Missing or unavailable microphone'],
    'microphone_ended' => ['text' => 'Le navigateur a interrompu l’accès au micro.', 'context' => 'Microphone track ended unexpectedly'],
    'https_required' => ['text' => 'Ouvrez la page en HTTPS pour accéder au micro.', 'context' => 'Browser microphone capture needs a secure web origin'],
    'unsupported' => ['text' => 'Ce navigateur ne prend pas en charge la traduction en direct.', 'context' => 'Missing WebRTC or microphone support'],
    'no_js' => ['text' => 'Activez JavaScript pour utiliser ce test.', 'context' => 'Live translation requires JavaScript'],
    'de' => ['text' => 'Allemand', 'context' => 'German target language name'],
    'en' => ['text' => 'Anglais', 'context' => 'English target language name'],
    'zh' => ['text' => 'Chinois', 'context' => 'Chinese target language name'],
    'ko' => ['text' => 'Coréen', 'context' => 'Korean target language name'],
    'es' => ['text' => 'Espagnol', 'context' => 'Spanish target language name'],
    'fr' => ['text' => 'Français', 'context' => 'French target language name'],
    'hi' => ['text' => 'Hindi', 'context' => 'Hindi target language name'],
    'id' => ['text' => 'Indonésien', 'context' => 'Indonesian target language name'],
    'it' => ['text' => 'Italien', 'context' => 'Italian target language name'],
    'ja' => ['text' => 'Japonais', 'context' => 'Japanese target language name'],
    'pt' => ['text' => 'Portugais', 'context' => 'Portuguese target language name'],
    'ru' => ['text' => 'Russe', 'context' => 'Russian target language name'],
    'vi' => ['text' => 'Vietnamien', 'context' => 'Vietnamese target language name'],
];
$locale = commonAuthGetTranslationLocale();
$bundle = loadTranslationBundle('visio_live_translation', $locale, $sourceLang);
$translate = static fn (string $key): string => t($key, [], $bundle, $sourceLang);
$escape = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$languages = ['de', 'en', 'zh', 'ko', 'es', 'fr', 'hi', 'id', 'it', 'ja', 'pt', 'ru', 'vi'];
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

$organizationId = commonAiContextOrganization($userId);
$apiKey = commonAiGetProvider() === 'openai' ? commonAiGetApiKey() : commonAiGetLegacyApiKey();
if ($apiKey === '' && commonAiGetTranscriptionProvider() === 'openai') {
    $apiKey = commonAiGetTranscriptionApiKey();
}
$unavailable = '';
$unavailableStatus = 403;
if (!commonAiOrganizationAllows($organizationId)) {
    $unavailable = commonAiOrganizationBlockedMessage();
} elseif (!patreonUserCanUseAi($userId, $organizationId)) {
    $unavailable = $translate('access_denied');
} elseif ($apiKey === '' || !function_exists('curl_init')) {
    $unavailable = $translate('configuration');
    $unavailableStatus = 503;
}

if ($isPost) {
    if ($unavailable !== '') {
        $respond($unavailableStatus, ['message' => $unavailable]);
    }
    $language = $_POST['language'] ?? '';
    if (!in_array($language, $languages, true)) {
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
            'Authorization: Bearer ' . $apiKey,
            'Content-Type: application/json',
            'OpenAI-Safety-Identifier: ' . $userHash,
        ],
        CURLOPT_POSTFIELDS => json_encode([
            'expires_after' => ['anchor' => 'created_at', 'seconds' => 30],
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
        $respond(200, ['value' => $token]);
    }

    error_log('Live translation session failed (OpenAI HTTP ' . $httpStatus . ', cURL ' . curl_errno($request) . ').');
    if ($httpStatus === 429) {
        $respond(429, ['message' => $translate('rate_limit')]);
    }
    $messageKey = in_array($httpStatus, [401, 403, 404], true) ? 'service_denied' : 'service_error';
    $respond(502, ['message' => $translate($messageKey)]);
}

$messages = [];
foreach (['permission', 'connecting', 'listening', 'reconnecting', 'stopped', 'session_closed',
    'service_error', 'connection_lost', 'connection_timeout', 'microphone_denied', 'microphone_unavailable',
    'microphone_ended', 'https_required', 'unsupported'] as $key) {
    $messages[$key] = $translate($key);
}
$defaultLanguage = explode('-', $locale)[0] === 'en' ? 'fr' : 'en';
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
                        <?php foreach ($languages as $language): ?>
                            <option value="<?= $escape($language) ?>"<?= $language === $defaultLanguage ? ' selected' : '' ?>><?= $escape($translate($language)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="generic-action-row generic-action-row--start">
                    <button type="submit" class="generic-action-button generic-action-button--main" disabled><?= $escape($translate('start')) ?></button>
                    <button type="button" class="generic-action-button" data-translation-stop disabled><?= $escape($translate('stop')) ?></button>
                </div>
                <p class="generic-help-text" role="status" data-translation-status hidden></p>
                <noscript><p class="generic-help-text"><?= $escape($translate('no_js')) ?></p></noscript>
                <div class="generic-form-field">
                    <label class="generic-form-label" for="translation-text"><?= $escape($translate('transcript')) ?></label>
                    <textarea id="translation-text" class="generic-form-control" rows="10" placeholder="<?= $escape($translate('placeholder')) ?>" readonly></textarea>
                </div>
            </form>
            <script id="visio-translation-messages" type="application/json"><?= json_encode($messages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR) ?></script>
        <?php endif; ?>
    </section>
</main>
</body>
</html>

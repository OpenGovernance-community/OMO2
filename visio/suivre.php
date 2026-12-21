<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/shared_functions.php';
require_once dirname(__DIR__) . '/common/visio_translation.php';

use dbObject\VideoTranslation;

session_write_close();
header('Cache-Control: no-store, private');
header('X-Robots-Tag: noindex, nofollow');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

if (isset($_GET['stream'])) {
    header('Content-Type: application/json; charset=UTF-8');
    $authorization = (string)($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
    try {
        $after = filter_var($_GET['after'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        $stream = $after !== false && preg_match('/\ABearer ([A-Za-z0-9_-]{43})\z/iD', $authorization, $match)
            ? VideoTranslation::readForGuest($match[1], $after) : null;
        if ($stream === null) http_response_code(404);
        echo json_encode($stream, JSON_THROW_ON_ERROR);
    } catch (Throwable $error) {
        error_log('Live translation reader failed: ' . get_class($error) . ' at ' . $error->getFile() . ':' . $error->getLine());
        http_response_code(503);
        echo 'null';
    }
    exit;
}

$locale = commonAuthGetTranslationLocale();
$translate = visioTranslationTranslator($locale);
$escape = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="<?= $escape($locale) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title><?= $escape($translate('title')) ?></title>
    <?= commonStylesheetTags('/common/assets/components.css') ?>
    <?= commonStylesheetTags('/visio/traduction.css') ?>
    <script src="<?= $escape(commonAssetUrl('/visio/traduction-texte.js')) ?>" defer></script>
    <script src="<?= $escape(commonAssetUrl('/visio/suivre.js')) ?>" defer></script>
</head>
<body class="generic-public-page">
<main class="generic-page-shell generic-page-shell--compact-bottom visio-translation-reader">
    <section class="generic-soft-panel generic-soft-panel--stack" aria-labelledby="translation-title">
        <h1 id="translation-title" class="generic-card-title generic-card-title--display"><?= $escape($translate('title')) ?></h1>
        <p class="generic-help-text" role="status" data-reader-status hidden></p>
        <noscript><p class="generic-help-text"><?= $escape($translate('no_js')) ?></p></noscript>
        <div class="generic-form-stack generic-form-stack--compact" data-translation-output hidden>
            <div class="generic-form-grid generic-form-grid--compact visio-translation-reader__settings">
                <div class="generic-form-field">
                    <label class="generic-form-label" for="translation-language"><?= $escape($translate('reader_language')) ?></label>
                    <select id="translation-language" class="generic-form-control"></select>
                </div>
                <div class="generic-form-field">
                    <label class="generic-form-label" for="translation-size"><?= $escape($translate('reader_size')) ?></label>
                    <select id="translation-size" class="generic-form-control">
                        <option value="normal"><?= $escape($translate('reader_size_default')) ?></option>
                        <option value="large"><?= $escape($translate('reader_size_large')) ?></option>
                        <option value="largest"><?= $escape($translate('reader_size_largest')) ?></option>
                    </select>
                </div>
            </div>
            <textarea id="translation-text" class="generic-form-control visio-translation-reader__text"
                aria-label="<?= $escape($translate('transcript')) ?>" placeholder="<?= $escape($translate('placeholder')) ?>"
                rows="10" translate="no" readonly></textarea>
            <label class="generic-checkbox">
                <input type="checkbox" data-reader-wake checked>
                <?= $escape($translate('reader_awake')) ?>
            </label>
            <p class="generic-help-text" data-reader-wake-status hidden></p>
        </div>
    </section>
</main>
<script id="visio-translation-messages" type="application/json"><?= visioTranslationMessages($translate, array_merge(
    VISIO_TRANSLATION_LANGUAGES, ['reader_connecting', 'reader_live', 'reader_paused', 'reader_ended', 'reader_unavailable',
        'reader_reconnecting', 'reader_awake_unavailable']
)) ?></script>
</body>
</html>

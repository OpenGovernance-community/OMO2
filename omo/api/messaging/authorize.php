<?php
require_once __DIR__ . '/shared.php';

use dbObject\MessagingMobileSession;
use dbObject\User;

header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
header('X-Frame-Options: DENY');

$route = '/omo/api/messaging/authorize.php';
$method = (string)$_SERVER['REQUEST_METHOD'];
$requests = array_filter($_SESSION['omo_messaging_requests'] ?? [], static fn (array $request) => $request['expires'] > time());
$_SESSION['omo_messaging_requests'] = $requests;
$requestId = $_GET['request'] ?? '';
$pending = is_string($requestId) ? ($requests[$requestId] ?? null) : null;
$error = 'authorization_expired';
$callback = '';
$account = null;

if ($method === 'GET' && $requestId === '') {
    $challenge = $_GET['challenge'] ?? '';
    $state = $_GET['state'] ?? '';
    if (is_string($challenge) && is_string($state)
        && preg_match('/\A[A-Za-z0-9_-]{43}\z/', $challenge) && preg_match('/\A[A-Za-z0-9_-]{43}\z/', $state)) {
        $requestId = bin2hex(random_bytes(24));
        if (count($requests) >= 5) {
            array_shift($requests);
        }
        $requests[$requestId] = ['challenge' => $challenge, 'state' => $state, 'expires' => time() + 900];
        $_SESSION['omo_messaging_requests'] = $requests;
        header('Location: ' . $route . '?request=' . $requestId, true, 303);
        exit;
    }
}

if (!in_array($method, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    $error = 'invalid_request';
} elseif ($pending) {
    $returnTo = $route . '?request=' . $requestId;
    $userId = commonGetCurrentUserId();
    if ($userId <= 0) {
        commonRenderMagicLoginPage([
            'title' => omoMessagingT('title'),
            'appName' => omoMessagingT('title'),
            'intro' => omoMessagingT('intro'),
            'returnTo' => $returnTo,
            'layout' => 'public',
        ]);
        exit;
    }
    $account = new User();
    if (!empty($_SESSION['auth_delegated_identity']) || !$account->load($userId) || !$account->get('active')) {
        http_response_code(403);
        $error = 'delegated_session';
    } elseif ($method === 'POST') {
        $csrf = $_POST['_csrf'] ?? '';
        $decision = $_POST['decision'] ?? '';
        if (!is_string($csrf) || !hash_equals(commonCsrfToken(), $csrf) || !in_array($decision, ['allow', 'cancel'], true)) {
            http_response_code(403);
            $error = 'invalid_request';
        } else {
            try {
                $parameters = ['state' => $pending['state']];
                if ($decision === 'allow') {
                    $parameters['code'] = MessagingMobileSession::issueCode($account, $pending['challenge']);
                } else {
                    $parameters['error'] = 'access_denied';
                }
                unset($_SESSION['omo_messaging_requests'][$requestId]);
                $callback = OMO_MESSAGING_CALLBACK . '?' . http_build_query($parameters, '', '&', PHP_QUERY_RFC3986);
                $error = $decision === 'allow' ? 'authorized' : 'authorization_cancelled';
            } catch (Throwable $exception) {
                error_log('OMO messaging authorization failed: ' . get_class($exception));
                http_response_code(500);
                $error = 'save_failed';
            }
        }
    } else {
        $error = '';
    }
} else {
    http_response_code(400);
}

$escape = static fn (string $value) => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="<?= $escape(commonAuthGetTranslationLocale()) ?>" data-color-style="turquoise">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape(omoMessagingT('title')) ?></title>
    <link rel="stylesheet" href="/common/assets/components.css">
    <link rel="stylesheet" href="/omo/messages/app.css">
</head>
<body class="omo-message-page">
    <main class="messaging-authorization">
        <section class="generic-soft-panel generic-soft-panel--stack">
            <h1 class="generic-card-title generic-card-title--section"><?= $escape(omoMessagingT('title')) ?></h1>
            <?php if ($error === ''): ?>
                <p><?= $escape(omoMessagingT('signed_in_as', ['name' => (string)$account->getScopedDisplayName()])) ?></p>
                <p><?= $escape(omoMessagingT('consent')) ?></p>
                <form method="post" action="<?= $escape($returnTo) ?>" class="messaging-actions">
                    <input type="hidden" name="_csrf" value="<?= $escape(commonCsrfToken()) ?>">
                    <button type="submit" name="decision" value="cancel" class="generic-action-button generic-action-button--secondary"><?= $escape(omoMessagingT('cancel')) ?></button>
                    <button type="submit" name="decision" value="allow" class="generic-action-button generic-action-button--main"><?= $escape(omoMessagingT('allow')) ?></button>
                </form>
            <?php else: ?>
                <p><?= $escape(omoMessagingT($error)) ?></p>
                <?php if ($callback !== ''): ?>
                    <a class="generic-action-button generic-action-button--main" href="<?= $escape($callback) ?>"><?= $escape(omoMessagingT('return_to_app')) ?></a>
                <?php endif; ?>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>

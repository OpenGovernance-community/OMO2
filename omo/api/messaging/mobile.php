<?php
// This endpoint accepts native bearer tokens only. Browser sessions use index.php.
require_once __DIR__ . '/shared.php';

use dbObject\MessagingMobileSession;

$input = omoMessagingInput();
$action = $input['action'] ?? '';
if ($action === 'server' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    omoMessagingRespond(['protocol' => OMO_MESSAGING_PROTOCOL]);
}
try {
    if ($action === 'exchange' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $code = $input['code'] ?? null;
        $verifier = $input['verifier'] ?? null;
        $token = is_string($code) && is_string($verifier) ? MessagingMobileSession::exchange($code, $verifier) : null;
        if ($token === null) {
            omoMessagingError('authorization_expired', 401);
        }
        omoMessagingRespond(['token' => $token]);
    }

    $authorization = (string)($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
    $token = preg_match('/\ABearer ([a-f0-9]{64})\z/i', $authorization, $matches) ? $matches[1] : '';
    $userId = MessagingMobileSession::authenticate($token);
    if ($userId <= 0) {
        header('WWW-Authenticate: Bearer');
        omoMessagingError('sign_in', 401);
    }
    if ($action === 'logout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!MessagingMobileSession::revoke($token)) {
            omoMessagingError('save_failed', 500);
        }
        omoMessagingRespond(['ok' => true]);
    }
} catch (Throwable $error) {
    error_log('OMO messaging mobile session failed: ' . get_class($error));
    omoMessagingError('save_failed', 500);
}

omoMessagingDispatch($userId, $input);

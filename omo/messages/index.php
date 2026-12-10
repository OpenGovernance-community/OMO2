<?php
require_once dirname(__DIR__) . '/api/messaging/shared.php';

if (commonGetCurrentUserId() <= 0) {
    commonRenderMagicLoginPage([
        'title' => omoMessagingT('title'),
        'appName' => omoMessagingT('title'),
        'intro' => omoMessagingT('intro'),
        'returnTo' => '/omo/messages/',
        'layout' => 'public',
    ]);
    exit;
}

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
readfile(__DIR__ . '/index.html');

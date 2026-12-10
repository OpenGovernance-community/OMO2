<?php
require_once dirname(__DIR__, 3) . '/common/translation_bundles.php';

function omoMessagingT(string $key, array $variables = []): string
{
    static $sourceLang = [
        'title' => ['text' => 'Messagerie OMO', 'context' => 'Mobile messaging application name and sign-in title.'],
        'intro' => ['text' => 'Connectez-vous pour retrouver les discussions de vos cercles et rôles.', 'context' => 'Sign-in page introduction.'],
        'consent' => ['text' => 'Autoriser l’application de messagerie à accéder aux discussions de votre compte ?', 'context' => 'Native app authorization request in the system browser.'],
        'signed_in_as' => ['text' => 'Compte connecté · {name}', 'context' => 'Current account shown during authorization.'],
        'allow' => ['text' => 'Autoriser', 'context' => 'Approve a mobile messaging application connection.'],
        'cancel' => ['text' => 'Annuler', 'context' => 'Cancel a mobile authorization request.'],
        'return_to_app' => ['text' => 'Ouvrir la messagerie', 'context' => 'Return to the native messaging app after authorization.'],
        'authorized' => ['text' => 'Connexion autorisée. Ouvrez la messagerie pour continuer.', 'context' => 'Authorization succeeded in the browser.'],
        'authorization_cancelled' => ['text' => 'Connexion annulée.', 'context' => 'Authorization was denied in the system browser.'],
        'authorization_expired' => ['text' => 'La demande de connexion a expiré. Relancez la connexion depuis la messagerie.', 'context' => 'Invalid or expired mobile sign-in request.'],
        'delegated_session' => ['text' => 'Connectez-vous avec votre propre compte OMO pour autoriser cette application.', 'context' => 'Mobile authorization is blocked during delegated identity.'],
        'sign_in' => ['text' => 'Connectez-vous à votre compte OMO.', 'context' => 'Authentication required for messaging.'],
        'organization_unavailable' => ['text' => 'Vous n’avez pas accès à cette organisation.', 'context' => 'Messaging access error.'],
        'channel_unavailable' => ['text' => 'Vous n’avez pas accès aux discussions de ce canal.', 'context' => 'Messaging access error.'],
        'thread_unavailable' => ['text' => 'Ce fil n’est plus accessible.', 'context' => 'Messaging access error.'],
        'thread_archived' => ['text' => 'Ce fil est archivé. Il peut être consulté, mais il est fermé aux nouveaux messages.', 'context' => 'Sending a message to an archived thread is forbidden.'],
        'manage_forbidden' => ['text' => 'Vous n’avez pas le droit de modifier ce fil.', 'context' => 'Unauthorized archive or rename action.'],
        'invalid_title' => ['text' => 'Le titre doit contenir entre 1 et 120 caractères.', 'context' => 'Thread title validation.'],
        'invalid_message' => ['text' => 'Le message doit contenir entre 1 et 4 000 caractères.', 'context' => 'Message length validation.'],
        'invalid_request' => ['text' => 'La requête de messagerie est invalide.', 'context' => 'Invalid messaging API request.'],
        'save_failed' => ['text' => 'La messagerie n’a pas pu traiter la demande. Réessayez dans un instant.', 'context' => 'Temporary messaging failure.'],
    ];
    $bundle = commonAuthLoadBundle('omo-messaging', $sourceLang);
    return t($key, $variables, $bundle, $sourceLang);
}

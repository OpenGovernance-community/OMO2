<?php
declare(strict_types=1);

require_once __DIR__ . '/ai_access.php';
require_once __DIR__ . '/translation_bundles.php';
require_once __DIR__ . '/visio.php';

use dbObject\VideoRoom;

const VISIO_TRANSLATION_LANGUAGES = ['de', 'en', 'zh', 'ko', 'es', 'fr', 'hi', 'id', 'it', 'ja', 'pt', 'ru', 'vi'];

function visioTranslationTranslator(string $locale): Closure
{
    $sourceLang = [
        'title' => ['text' => 'Traduction en direct', 'context' => 'Microphone translation test page title'],
        'login_intro' => ['text' => 'Connectez-vous avec votre compte OMO2 pour tester la traduction en direct.', 'context' => 'Sign in to the microphone translation test page'],
        'back' => ['text' => 'Retour à la visioconférence', 'context' => 'Link back to the video application'],
        'intro' => ['text' => 'Choisissez une langue cible, démarrez le micro, puis parlez. Le son est transmis à OpenAI, qui détecte automatiquement la langue parlée.', 'context' => 'Instructions and microphone audio disclosure for live translation'],
        'target' => ['text' => 'Traduire vers', 'context' => 'Target language selector label'],
        'start' => ['text' => 'Démarrer le micro', 'context' => 'Start microphone translation button'],
        'stop' => ['text' => 'Arrêter', 'context' => 'Stop microphone translation button'],
        'transcript' => ['text' => 'Texte traduit', 'context' => 'Live translated text field label'],
        'copy_transcript' => ['text' => 'Copier', 'context' => 'Copy the complete translated text to the clipboard after stopping translation'],
        'transcript_copied' => ['text' => 'Texte traduit copié.', 'context' => 'The translated text has been copied to the clipboard'],
        'transcript_copy_failed' => ['text' => 'Impossible de copier le texte traduit.', 'context' => 'The browser did not allow copying the translated text'],
        'placeholder' => ['text' => 'La traduction s’affichera ici au fil de la parole.', 'context' => 'Empty translated text field placeholder'],
        'permission' => ['text' => 'Autorisation du micro en attente…', 'context' => 'Waiting for browser microphone permission'],
        'connecting' => ['text' => 'Connexion au service de traduction…', 'context' => 'Opening the live translation connection'],
        'listening' => ['text' => 'Micro actif. Vous pouvez parler.', 'context' => 'Live microphone is transmitting audio'],
        'reconnecting' => ['text' => 'Connexion interrompue. Tentative de rétablissement…', 'context' => 'Temporary live translation connection interruption'],
        'stopped' => ['text' => 'Micro arrêté.', 'context' => 'Microphone translation was stopped'],
        'session_closed' => ['text' => 'La session est terminée. Vous pouvez redémarrer le micro.', 'context' => 'Translation service closed the session normally'],
        'login_required' => ['text' => 'Reconnectez-vous à OMO2 pour démarrer une traduction.', 'context' => 'The signed-in session expired before starting live translation'],
        'access_denied' => ['text' => 'Votre compte n’a pas accès aux fonctions IA.', 'context' => 'Account does not have AI access for live translation'],
        'configuration' => ['text' => 'Configurez une clé API OpenAI sur le site OMO2 pour activer la traduction.', 'context' => 'OpenAI API configuration is missing on the OMO2 website'],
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
        'room_start' => ['text' => 'Traduire', 'context' => 'Start translating a video meeting'],
        'room_unavailable' => ['text' => 'Cette salle de visioconférence est indisponible.', 'context' => 'Translation requested for an unavailable video room'],
        'audio_source' => ['text' => 'Source audio', 'context' => 'Audio source selector label'],
        'jitsi_audio' => ['text' => 'Son de Jitsi', 'context' => 'Direct audio from the Jitsi meeting bridge'],
        'jitsi_connecting' => ['text' => 'Raccordement au son de Jitsi…', 'context' => 'Waiting for the Jitsi audio relay'],
        'jitsi_join_first' => ['text' => 'Rejoignez la réunion pour traduire le son de Jitsi.', 'context' => 'The viewer has to be admitted to the Jitsi room before server-side translation'],
        'tab_audio' => ['text' => 'Son de l’onglet', 'context' => 'Audio that plays in the current browser tab'],
        'microphone' => ['text' => 'Micro', 'context' => 'Local microphone as an audio source'],
        'room_placeholder' => ['text' => 'Le son sélectionné est transmis à OpenAI pendant la traduction.', 'context' => 'Meeting audio disclosure shown in the empty translation line'],
        'tab_permission' => ['text' => 'Choisissez cet onglet dans la fenêtre de partage et activez le partage de son audio.', 'context' => 'Instructions while waiting for browser tab audio permission'],
        'tab_required' => ['text' => 'Partagez le son de l’onglet de la réunion, ou choisissez le micro.', 'context' => 'Missing tab audio, cancelled share or wrong selected tab'],
        'tab_ended' => ['text' => 'Le partage du son de l’onglet s’est arrêté.', 'context' => 'Browser stopped the tab audio capture'],
        'room_listening' => ['text' => 'Traduction en cours avec OpenAI.', 'context' => 'Video meeting translation is running'],
        'room_stopped' => ['text' => 'Traduction arrêtée.', 'context' => 'Video meeting translation has stopped'],
    ];
    $bundle = loadTranslationBundle('visio_live_translation', $locale, $sourceLang);
    return static fn (string $key): string => t($key, [], $bundle, $sourceLang);
}

function visioTranslationLanguageOptions(string $locale, Closure $translate): string
{
    $default = explode('-', $locale)[0] === 'en' ? 'fr' : 'en';
    $options = '';
    foreach (VISIO_TRANSLATION_LANGUAGES as $language) {
        $label = htmlspecialchars($translate($language), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $options .= '<option value="' . $language . '"' . ($language === $default ? ' selected' : '') . '>' . $label . '</option>';
    }
    return $options;
}

function visioTranslationClientMessages(Closure $translate): string
{
    $messages = [];
    foreach (['permission', 'connecting', 'listening', 'reconnecting', 'stopped', 'session_closed',
        'service_error', 'connection_lost', 'connection_timeout', 'microphone_denied', 'microphone_unavailable',
        'microphone_ended', 'https_required', 'unsupported', 'tab_permission', 'tab_required', 'tab_ended',
        'room_listening', 'room_stopped', 'jitsi_connecting', 'jitsi_join_first',
        'transcript_copied', 'transcript_copy_failed'] as $key) {
        $messages[$key] = $translate($key);
    }
    return json_encode($messages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
}

function visioDirectTranslationAvailable(): bool
{
    return envBool('JITSI_DIRECT_TRANSLATION_ENABLED', false) && visioConfig()['enabled']
        && function_exists('openssl_encrypt');
}

function visioDirectTranslationConnection(VideoRoom $room, int $userId, string $participant, string $language, string $clientSecret): ?array
{
    $config = visioConfig();
    $claims = json_encode([
        'room' => $room->jitsiRoomName(),
        'user' => visioUserIdentity($userId, $config['secret']),
        'participant' => $participant,
        'language' => $language,
        'clientSecret' => $clientSecret,
        'expires' => time() + 30,
    ], JSON_THROW_ON_ERROR);

    // The browser forwards the ticket without receiving the OpenAI credential.
    $key = hash_hmac('sha256', 'omo-translation-ticket-v2', $config['secret'], true);
    $nonce = random_bytes(12);
    $encrypted = openssl_encrypt($claims, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $nonce, $tag);
    if ($encrypted === false) return null;

    $url = preg_replace('~^http~', 'ws', $config['url']) . '/omo-translation';
    return ['value' => 'v2.' . visioBase64Url($nonce . $tag . $encrypted), 'url' => $url];
}

function visioTranslationAccess(int $userId, ?VideoRoom $room = null): array
{
    $organizationId = (int)$room?->get('IDorganization') ?: commonAiContextOrganization($userId);
    if (!commonAiOrganizationAllows($organizationId)) {
        return ['status' => 403, 'error' => 'organization_blocked'];
    }
    if (!patreonUserCanUseAi($userId, $organizationId)) {
        return ['status' => 403, 'error' => 'access_denied'];
    }

    $apiKey = commonAiGetProvider() === 'openai' ? commonAiGetApiKey() : commonAiGetLegacyApiKey();
    if ($apiKey === '' && commonAiGetTranscriptionProvider() === 'openai') {
        $apiKey = commonAiGetTranscriptionApiKey();
    }
    if (!function_exists('curl_init') || $apiKey === '') {
        return ['status' => 503, 'error' => 'configuration'];
    }

    return ['key' => $apiKey];
}

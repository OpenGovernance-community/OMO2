<?php
declare(strict_types=1);

require_once __DIR__ . '/ai_access.php';
require_once __DIR__ . '/translation_bundles.php';
require_once __DIR__ . '/visio.php';

use dbObject\VideoRoom;

const VISIO_TRANSLATION_LANGUAGES = ['de', 'en', 'zh', 'ko', 'es', 'fr', 'hi', 'id', 'it', 'ja', 'pt', 'ru', 'vi'];
const VISIO_TRANSLATION_READER = '/visio/suivre.php';

// Standard OpenAI rates for gpt-realtime-translate and gpt-live-transcribe.
// https://developers.openai.com/api/docs/pricing#transcription
const VISIO_TRANSLATION_USD_PER_MINUTE = 0.034;
const VISIO_TRANSCRIPTION_USD_PER_MINUTE = 0.017;

function visioTranslationTranslator(string $locale): Closure
{
    $sourceLang = [
        'title' => ['text' => 'Traduction en direct', 'context' => 'Microphone translation test page title'],
        'login_intro' => ['text' => 'Connectez-vous avec votre compte OMO2 pour démarrer une traduction en direct.', 'context' => 'Sign in to the microphone translation page'],
        'back' => ['text' => 'Retour à la visioconférence', 'context' => 'Link back to the video application'],
        'intro' => ['text' => 'Choisissez les langues cibles ou activez la transcription originale, puis démarrez le micro. Le son est transmis à OpenAI, qui détecte automatiquement la langue parlée.', 'context' => 'Instructions and microphone audio disclosure for live translation and transcription'],
        'target' => ['text' => 'Traduire vers', 'context' => 'Target language selector label'],
        'targets' => ['text' => 'Langues cibles', 'context' => 'Group of target language checkboxes'],
        'targets_required' => ['text' => 'Choisissez une langue cible ou activez la transcription originale.', 'context' => 'No translation language or original transcription selected'],
        'start' => ['text' => 'Démarrer le micro', 'context' => 'Start microphone translation button'],
        'stop' => ['text' => 'Arrêter', 'context' => 'Stop microphone translation button'],
        'cost_estimate' => ['text' => 'Coût OpenAI estimé', 'context' => 'Running estimate of the live translation broadcast cost'],
        'cost_duration' => ['text' => 'Durée du micro actif', 'context' => 'Total time the microphone has been streaming in this broadcast'],
        'cost_channels' => ['text' => 'Canaux sélectionnés', 'context' => 'Number of target-language channels selected in the broadcast settings'],
        'cost_per_minute' => ['text' => 'Tarif estimé par minute', 'context' => 'Estimated combined API price per minute for the current settings'],
        'cost_rates' => ['text' => 'Par minute audio, {translation} par canal de traduction et {transcription} si la transcription originale est activée.', 'context' => 'OpenAI audio pricing breakdown, with {translation} and {transcription} as rates in US dollars'],
        'cost_pricing' => ['text' => 'Tarifs OpenAI', 'context' => 'Link to the official OpenAI API price list'],
        'include_original' => ['text' => 'Inclure la transcription originale', 'context' => 'Opt in to source-language transcription for the next microphone session'],
        'original_transcript' => ['text' => 'Transcription originale', 'context' => 'Label for the transcript before translation on the host page'],
        'original_placeholder' => ['text' => 'Le texte reconnu à partir du micro s’affichera ici.', 'context' => 'Empty original transcript field on the host page'],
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
        'no_js' => ['text' => 'Activez JavaScript pour utiliser la traduction en direct.', 'context' => 'Live translation requires JavaScript'],
        'share_title' => ['text' => 'Suivre la traduction sur un téléphone', 'context' => 'Share panel title on the host page'],
        'share_intro' => ['text' => 'Scannez le code QR pour lire la traduction sans compte. Le lien reste valable 24 heures à partir de sa création.', 'context' => 'Instructions and validity of the read-only live translation link'],
        'share_qr' => ['text' => 'Code QR du lien de lecture', 'context' => 'Alternative text for the live translation QR image'],
        'share_copy' => ['text' => 'Copier le lien', 'context' => 'Copy the public reader link'],
        'share_copied' => ['text' => 'Lien de lecture copié.', 'context' => 'The reader link has been copied to the clipboard'],
        'share_copy_failed' => ['text' => 'Impossible de copier le lien de lecture.', 'context' => 'The browser did not allow copying the reader link'],
        'share_open' => ['text' => 'Ouvrir la page de lecture', 'context' => 'Link to open the reader in a new tab without stopping capture'],
        'share_new' => ['text' => 'Démarrer avec un nouveau lien', 'context' => 'Starts a new broadcast with a different public reader link'],
        'share_inactive' => ['text' => 'Cette diffusion est terminée. Vous pouvez en démarrer une nouvelle.', 'context' => 'The host can no longer publish to this broadcast'],
        'share_finishing' => ['text' => 'Envoi des derniers passages…', 'context' => 'The microphone stopped and the remaining transcript is being published'],
        'share_delivery_failed' => ['text' => 'La diffusion a été interrompue. Des passages récents peuvent manquer.', 'context' => 'The host could not deliver one or more fragments'],
        'reader_language' => ['text' => 'Langue de lecture', 'context' => 'Target language of the displayed transcript'],
        'reader_connecting' => ['text' => 'Ouverture de la diffusion…', 'context' => 'Waiting for the public live translation link to load'],
        'reader_live' => ['text' => 'Traduction en cours', 'context' => 'Live translation is active'],
        'reader_paused' => ['text' => 'Micro arrêté. La traduction reprendra si l’hôte redémarre la diffusion.', 'context' => 'A resumable broadcast is waiting for the host'],
        'reader_ended' => ['text' => 'Diffusion terminée. Le texte reste disponible pour la relecture.', 'context' => 'Live translation ended, with existing text still visible'],
        'reader_unavailable' => ['text' => 'Ce lien de lecture est invalide ou a expiré.', 'context' => 'Invalid or expired public live translation link'],
        'reader_reconnecting' => ['text' => 'Reconnexion à la traduction…', 'context' => 'The reader is retrying its connection to the server'],
        'reader_size' => ['text' => 'Taille du texte', 'context' => 'Live translation text size selector label'],
        'reader_size_default' => ['text' => 'Normale', 'context' => 'Default translation text size'],
        'reader_size_large' => ['text' => 'Grande', 'context' => 'Large translation text size'],
        'reader_size_largest' => ['text' => 'Très grande', 'context' => 'Largest translation text size for a phone on a table'],
        'reader_awake' => ['text' => 'Garder l’écran allumé', 'context' => 'Toggle to prevent screen sleep on the reader'],
        'reader_awake_unavailable' => ['text' => 'Le maintien de l’écran allumé est indisponible sur cet appareil.', 'context' => 'The browser or device does not currently allow the screen wake lock'],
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
    return visioTranslationMessages($translate, ['permission', 'connecting', 'listening', 'reconnecting', 'stopped', 'session_closed',
        'service_error', 'connection_lost', 'connection_timeout', 'microphone_denied', 'microphone_unavailable',
        'microphone_ended', 'https_required', 'unsupported', 'tab_permission', 'tab_required', 'tab_ended',
        'room_listening', 'room_stopped', 'jitsi_connecting', 'jitsi_join_first',
        'transcript_copied', 'transcript_copy_failed']);
}

function visioTranslationMessages(Closure $translate, array $keys): string
{
    $messages = [];
    foreach ($keys as $key) {
        $messages[$key] = $translate($key);
    }
    return json_encode($messages, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
}

function visioTranslationOpenAiRequest(string $endpoint, array $payload, string $apiKey, string $userHash): CurlHandle
{
    $request = curl_init('https://api.openai.com/v1/' . $endpoint);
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
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_THROW_ON_ERROR),
    ]);
    return $request;
}

function visioTranslationOpenAiResponse(CurlHandle $request, string|bool|null $raw): array
{
    $status = (int)curl_getinfo($request, CURLINFO_RESPONSE_CODE);
    if ($status < 200 || $status >= 300) {
        error_log('Live translation: OpenAI HTTP ' . $status . ', cURL ' . curl_errno($request) . '.');
    }
    return [$status, is_string($raw) ? json_decode($raw, true) : null];
}

function visioTranslationOpenAiPost(string $endpoint, array $payload, string $apiKey, string $userHash): array
{
    $request = visioTranslationOpenAiRequest($endpoint, $payload, $apiKey, $userHash);
    return visioTranslationOpenAiResponse($request, curl_exec($request));
}

function visioTranslationOpenAiError(int $status, Closure $translate): array
{
    if ($status === 429) return [429, ['message' => $translate('rate_limit')]];
    $key = in_array($status, [401, 403, 404], true) ? 'service_denied' : 'service_error';
    return [502, ['message' => $translate($key)]];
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

function visioTranslationAccess(int $userId, ?VideoRoom $room = null, ?int $organizationId = null): array
{
    $organizationId ??= (int)$room?->get('IDorganization') ?: commonAiContextOrganization($userId);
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

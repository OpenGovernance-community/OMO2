<?php
require_once __DIR__ . '/account-translations.php';


require_once __DIR__ . '/environment_subdomains.php';
require_once __DIR__ . '/runtime_log.php';
require_once __DIR__ . '/totp.php';
require_once __DIR__ . '/assets.php';
require_once __DIR__ . '/request_security.php';

function commonGetDemoOrganizationId()
{
    return 1;
}

function commonGetRequestHost()
{
    $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
    return preg_replace('/:\d+$/', '', $host);
}

function commonGetRequestScheme()
{
    return commonSecurityRequestScheme($_SERVER);
}

function commonGetRequestPath()
{
    $requestUri = (string)($_SERVER['REQUEST_URI'] ?? '/');
    $path = parse_url($requestUri, PHP_URL_PATH);

    if (!is_string($path) || $path === '') {
        return '/';
    }

    return $path;
}

function commonGetReservedEnvironmentSubdomains()
{
    if (function_exists('appGetReservedEnvironmentSubdomains')) {
        return appGetReservedEnvironmentSubdomains();
    }
    return commonGetConfiguredEnvironmentSubdomains();
}

function commonBuildOrganizationEntryPath($organizationId)
{
    return '/omo/o/' . (int)$organizationId;
}

function commonGetRootHost($host = null)
{
    $host = is_string($host) && $host !== '' ? strtolower($host) : strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
    $host = trim($host);

    if ($host === '') {
        return '';
    }

    $port = '';
    if (preg_match('/:(\d+)$/', $host, $matches)) {
        $port = ':' . $matches[1];
        $host = substr($host, 0, -strlen($port));
    }

    $parts = array_values(array_filter(explode('.', $host)));
    $rootPartCount = commonGetHostRootPartCount($parts);
    if ($rootPartCount > 0 && count($parts) > $rootPartCount) {
        $host = implode('.', array_slice($parts, -$rootPartCount));
    } elseif ($rootPartCount > 0) {
        $host = implode('.', $parts);
    }

    return $host . $port;
}

function commonBuildUrl($path = '/', $host = null, $scheme = null)
{
    $path = commonNormalizeLocalPath($path, '/');
    $host = is_string($host) && $host !== '' ? $host : (string)($_SERVER['HTTP_HOST'] ?? '');
    $scheme = is_string($scheme) && $scheme !== '' ? strtolower($scheme) : commonGetRequestScheme();

    return $scheme . '://' . $host . $path;
}

function commonBuildAbsoluteAssetUrl($pathOrUrl, $host = null, $scheme = null)
{
    $value = trim((string)$pathOrUrl);
    if ($value === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $value) === 1) {
        return $value;
    }

    if (strpos($value, '//') === 0) {
        $resolvedScheme = is_string($scheme) && $scheme !== '' ? strtolower($scheme) : commonGetRequestScheme();
        return $resolvedScheme . ':' . $value;
    }

    if ($value[0] !== '/') {
        $value = '/' . ltrim($value, '/');
    }

    return commonBuildUrl($value, $host, $scheme);
}

function commonBuildOrganizationHost($shortname, $baseHost = null)
{
    $shortname = strtolower(trim((string)$shortname));
    $baseHost = commonGetRootHost($baseHost);

    if ($shortname === '' || $baseHost === '') {
        return $baseHost;
    }

    $hostOnly = $baseHost;
    $port = '';
    if (preg_match('/:(\d+)$/', $baseHost, $matches)) {
        $port = ':' . $matches[1];
        $hostOnly = substr($baseHost, 0, -strlen($port));
    }

    return $shortname . '.' . $hostOnly . $port;
}

function commonBuildOrganizationHomeUrl($organizationId, $shortname = '', $baseHost = null, $scheme = null)
{
    $organizationId = (int)$organizationId;
    $shortname = strtolower(trim((string)$shortname));

    if (commonUseOrganizationSubdomains() && $shortname !== '') {
        return commonBuildUrl('/omo/', commonBuildOrganizationHost($shortname, commonGetRootHost($baseHost)), $scheme);
    }

    return commonBuildUrl(commonBuildOrganizationEntryPath($organizationId), commonGetRootHost($baseHost), $scheme);
}

function commonBuildOrganizationAccessLabel($organizationId, $shortname = '', $baseHost = null)
{
    $rootHost = commonGetRootHost($baseHost);
    $shortname = strtolower(trim((string)$shortname));

    if (commonUseOrganizationSubdomains() && $shortname !== '' && $rootHost !== '') {
        return $shortname . '.' . $rootHost;
    }

    if ($rootHost === '') {
        return commonBuildOrganizationEntryPath($organizationId);
    }

    return $rootHost . commonBuildOrganizationEntryPath($organizationId);
}

function commonGetRequestSubdomain($host = null)
{
    $host = is_string($host) && $host !== '' ? strtolower($host) : commonGetRequestHost();
    $host = preg_replace('/:\d+$/', '', $host);
    $parts = array_values(array_filter(explode('.', $host)));
    $rootPartCount = commonGetHostRootPartCount($parts);
    if (count($parts) <= $rootPartCount) {
        return '';
    }

    return (string)$parts[0];
}

function commonIsDemoHost($host = null)
{
    return commonGetRequestSubdomain($host) === 'demo';
}

function commonCanAccessWithoutLogin(?array $organizationContext = null)
{
    if ($organizationContext === null) {
        return commonIsDemoHost() && (int)($_SESSION['currentOrganization'] ?? -1) === commonGetDemoOrganizationId();
    }

    return commonIsDemoHost($organizationContext['host'] ?? null) && (int)($organizationContext['id'] ?? -1) === commonGetDemoOrganizationId();
}

function commonNormalizeLocalPath($path, $fallback = '/')
{
    // Browsers treat backslashes as slashes in HTTP redirects. Validate the fallback too.
    foreach ([$path, $fallback, '/'] as $candidate) {
        if (!is_string($candidate) || preg_match('~[\x00-\x1f\x7f\\\\]~', $candidate)) {
            continue;
        }
        $candidate = trim($candidate);
        if ($candidate === '' || str_starts_with($candidate, '//')
            || preg_match('/^[a-z][a-z0-9+\-.]*:/i', $candidate)) {
            continue;
        }
        return $candidate[0] === '/' ? $candidate : '/' . $candidate;
    }
    return '/';
}

function commonGetRequestedOrganizationId()
{
    $path = commonGetRequestPath();
    if (preg_match('#^/omo/o/(\d+)(?:/c/\d+)?/?$#', $path, $matches)) {
        return (int)$matches[1];
    }

    if (isset($_GET['oid']) && is_numeric($_GET['oid'])) {
        return (int)$_GET['oid'];
    }

    return 0;
}

function commonGetCookieDomain()
{
    if (function_exists('appGetCookieDomain')) {
        return appGetCookieDomain(commonGetRequestHost());
    }

    $host = commonGetRequestHost();
    if ($host === '' || filter_var($host, FILTER_VALIDATE_IP)) {
        return '';
    }

    if ($host === 'localhost' || preg_match('/(^|\.)localhost$/', $host)) {
        return '';
    }

    $rootHost = preg_replace('/:\d+$/', '', commonGetRootHost($host));
    if ($rootHost === '' || $rootHost === 'localhost' || preg_match('/(^|\.)localhost$/', $rootHost)) {
        return '';
    }

    return '.' . $rootHost;
}

function commonShouldUseSecureCookies()
{
    if (function_exists('appShouldUseSecureCookies')) {
        return appShouldUseSecureCookies();
    }

    return commonGetRequestScheme() === 'https';
}

function commonSetCookieValue($name, $value, $expires, $httpOnly = true)
{
    if (function_exists('appSetCookie')) {
        return appSetCookie($name, $value, $expires, $httpOnly, commonGetRequestHost());
    }

    $cookieDomain = commonGetCookieDomain();
    $options = [
        'expires' => (int)$expires,
        'path' => '/',
        'secure' => commonShouldUseSecureCookies(),
        'httponly' => (bool)$httpOnly,
        'samesite' => 'Lax',
    ];

    if ($cookieDomain !== '') {
        $options['domain'] = $cookieDomain;
    }

    return setcookie($name, $value, $options);
}

function commonExpireCookieValue($name, $httpOnly = true)
{
    if (function_exists('appExpireCookieAcrossDomains')) {
        return appExpireCookieAcrossDomains($name, $httpOnly, commonGetRequestHost());
    }

    return commonSetCookieValue($name, '', time() - 3600, $httpOnly);
}

function commonGetRememberDurationSeconds()
{
    return \dbObject\UserRemember::lifetimeSeconds();
}

function commonGetRememberCookieName()
{
    if (function_exists('appShouldScopeSensitiveCookieNames')
        && function_exists('appBuildScopedCookieName')
        && appShouldScopeSensitiveCookieNames(commonGetRequestHost())
    ) {
        return appBuildScopedCookieName('remember_token', commonGetRequestHost());
    }

    $cookieDomain = ltrim((string)commonGetCookieDomain(), '.');
    if ($cookieDomain === '') {
        $cookieDomain = commonGetRequestHost();
    }

    $suffix = preg_replace('/[^a-z0-9]+/i', '_', strtolower((string)$cookieDomain));
    $suffix = trim((string)$suffix, '_');

    if ($suffix === '') {
        return 'remember_token';
    }

    return 'remember_token_' . $suffix;
}

function commonBuildRememberCookieNameFromSuffixSource($suffixSource)
{
    $suffix = preg_replace('/[^a-z0-9]+/i', '_', strtolower(trim((string)$suffixSource)));
    $suffix = trim((string)$suffix, '_');

    if ($suffix === '') {
        return 'remember_token';
    }

    return 'remember_token_' . $suffix;
}

function commonGetRememberLegacyCookieNames()
{
    $names = ['remember_token'];
    $host = commonGetRequestHost();

    if (function_exists('appGetEnvironmentCookieDomain')) {
        $environmentDomain = ltrim((string)appGetEnvironmentCookieDomain($host), '.');
        if ($environmentDomain !== '') {
            $names[] = commonBuildRememberCookieNameFromSuffixSource($environmentDomain);
        }
    }

    if (function_exists('appGetParentCookieDomain')) {
        $parentDomain = ltrim((string)appGetParentCookieDomain($host), '.');
        if ($parentDomain !== '') {
            $names[] = commonBuildRememberCookieNameFromSuffixSource($parentDomain);
        }
    }

    $currentName = commonGetRememberCookieName();
    $uniqueNames = [];
    foreach ($names as $name) {
        $name = trim((string)$name);
        if ($name === '' || $name === $currentName || in_array($name, $uniqueNames, true)) {
            continue;
        }

        $uniqueNames[] = $name;
    }

    return $uniqueNames;
}

function commonGetRememberCookieValue()
{
    foreach (array_merge([commonGetRememberCookieName()], commonGetRememberLegacyCookieNames()) as $cookieName) {
        if (isset($_COOKIE[$cookieName]) && $_COOKIE[$cookieName] !== '') {
            return (string)$_COOKIE[$cookieName];
        }
    }

    return '';
}

function commonExpireLegacyRememberCookie()
{
    foreach (commonGetRememberLegacyCookieNames() as $cookieName) {
        commonExpireCookieValue($cookieName, true);
    }
}

function commonRefreshRememberedUser($remember)
{
    if (!$remember) {
        return;
    }

    $remember->renew();
    commonSetCookieValue(
        commonGetRememberCookieName(),
        commonGetRememberCookieValue(),
        time() + commonGetRememberDurationSeconds(),
        true
    );
    commonExpireLegacyRememberCookie();
}

function commonGetOrganizationExplicitColor(array $organizationContext)
{
    $color = trim((string)($organizationContext['color'] ?? ''));
    if ($color === '' || stripos($color, 'var(') !== false) {
        return '';
    }

    return $color;
}

function commonGetOrganizationAccentColor(array $organizationContext, $fallback = '#004663')
{
    $color = commonGetOrganizationExplicitColor($organizationContext);
    if ($color !== '') {
        return $color;
    }

    return (string)$fallback;
}

function commonAuthEnsureTranslationHelpers()
{
    if (!function_exists('loadTranslationBundle')) {
        require_once __DIR__ . '/translation_bundles.php';
    }
}

function commonAuthGetTranslationLocale()
{
    return translationBundleResolveRequestLocale('lang', translationBundleGetSupportedLocales(), 'fr');
}

function commonGetAuthSharedSourceLang(): array
{
    return [
        'auth.button.resend_code' => [
            'text' => 'Envoyer un nouveau code',
            'context' => 'Resend button label in the shared authentication user interface.'
        ],
        'auth.button.resend_code_countdown' => [
            'text' => 'Envoyer un nouveau code ({seconds} s)',
            'context' => 'Disabled login code resend button showing the remaining cooldown in seconds.'
        ],
        'auth.button.send_code' => [
            'text' => 'Envoyer le code',
            'context' => 'Primary action button label in the shared authentication user interface.'
        ],
        'auth.button.sign_in_password' => [
            'text' => 'Se connecter',
            'context' => 'Primary action button label in the shared authentication user interface when password login mode is active.'
        ],
        'auth.button.validate' => [
            'text' => 'Valider',
            'context' => 'Validation button label in the shared authentication user interface.'
        ],
        'auth.button.validate_code' => [
            'text' => 'Valider le code',
            'context' => 'Code verification button label in the shared authentication user interface.'
        ],
        'auth.challenge.answer_placeholder' => [
            'text' => 'Votre réponse',
            'context' => 'Placeholder in the anti-spam challenge answer field of the shared authentication user interface.'
        ],
        'auth.code.instructions' => [
            'text' => 'Entrez le code reçu par e-mail sur cet appareil.',
            'context' => 'Instruction shown above the email code field in the shared authentication user interface.'
        ],
        'auth.code.placeholder' => [
            'text' => 'ABC123',
            'context' => 'Placeholder shown in the email code input field in the shared authentication user interface.'
        ],
        'auth.copy.login_code' => [
            'text' => 'Un code de connexion vous sera envoyé par e-mail. Il reste valable 5 minutes.',
            'context' => 'Introductory helper text in the shared authentication user interface.'
        ],
        'auth.copy.login_password' => [
            'text' => 'Utilisez votre mot de passe pour vous connecter directement sur cet appareil.',
            'context' => 'Introductory helper text in the shared authentication user interface when password login mode is active.'
        ],
        'auth.placeholder.full_email' => [
            'text' => 'nom@domaine.ch',
            'context' => 'Email input placeholder when a full email address is expected in the shared authentication user interface.'
        ],
        'auth.placeholder.password' => [
            'text' => 'Votre mot de passe',
            'context' => 'Password input placeholder in the shared authentication user interface.'
        ],
        'auth.placeholder.username' => [
            'text' => "Nom d'utilisateur",
            'context' => 'Email input placeholder when the organization domain is appended automatically in the shared authentication user interface.'
        ],
        'auth.remember_me' => [
            'text' => 'Se souvenir de moi sur cet appareil',
            'context' => 'Checkbox label to remember the user on the current device in the shared authentication user interface.'
        ],
        'auth.toggle.use_other_email' => [
            'text' => 'Utiliser une autre adresse e-mail',
            'context' => 'Toggle label to switch away from the organization email mode in the shared authentication user interface.'
        ],
        'auth.toggle.use_password_login' => [
            'text' => 'Se connecter plutôt avec un mot de passe',
            'context' => 'Link label used to switch from magic code login to password login in the shared authentication user interface.'
        ],
        'auth.toggle.use_magic_login' => [
            'text' => 'Se connecter plutôt avec un code par e-mail',
            'context' => 'Link label used to switch from password login back to magic code login in the shared authentication user interface.'
        ],
        'auth.link.reset_password' => [
            'text' => 'Réinitialiser le mot de passe',
            'context' => 'Link label used on the shared authentication page to request a password reset email.'
        ],
        'auth.error.rate_limited' => [
            'text' => 'Trop de tentatives. Veuillez patienter avant de réessayer.',
            'context' => 'Generic error shown when an authentication request is temporarily rate limited.'
        ],
        'auth.error.rate_limited_seconds' => [
            'text' => 'Trop de tentatives. Veuillez patienter {seconds} secondes avant d’essayer à nouveau.',
            'context' => 'Authentication cooldown below one minute, with the remaining seconds.'
        ],
        'auth.error.rate_limited_minutes' => [
            'text' => 'Trop de tentatives. Veuillez patienter {minutes} minutes avant d’essayer à nouveau.',
            'context' => 'Authentication cooldown of at least one minute, rounded up to whole minutes.'
        ],
        'auth.error.rate_limited_one_second' => [
            'text' => 'Trop de tentatives. Veuillez patienter 1 seconde avant d’essayer à nouveau.',
            'context' => 'Authentication cooldown with one second remaining.'
        ],
        'auth.error.rate_limited_one_minute' => [
            'text' => 'Trop de tentatives. Veuillez patienter 1 minute avant d’essayer à nouveau.',
            'context' => 'Authentication cooldown with one minute remaining.'
        ],
        'auth.error.mail_configuration' => [
            'text' => 'L’envoi des e-mails de connexion est indisponible : la configuration du serveur est incomplète. Contactez l’administrateur.',
            'context' => 'Authentication email service is unavailable because its canonical public URL is missing or invalid.'
        ],
        'auth.error.password_login_disabled' => [
            'text' => 'La connexion avec mot de passe n’est pas autorisée pour ce compte. Utilisez le code reçu par e-mail.',
            'context' => 'Error shown after a correct password is refused because the account only allows CalDAV or CardDAV use.'
        ],
        'auth.error.secondary_email_in_use' => [
            'text' => 'Cette adresse est déjà enregistrée comme adresse secondaire sur un profil. Aucun nouveau compte ne sera créé. Utilisez l’adresse principale de ce profil pour vous connecter.',
            'context' => 'Error shown when automatic account creation is blocked because the email already belongs to an organization-specific profile field.'
        ],
    ];
}

function commonGetAuthPhpSourceLang(): array
{
    return array_merge(commonGetAuthSharedSourceLang(), [
        'auth.challenge.number.1' => [
            'text' => 'un',
            'context' => 'Word for the number one in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.number.2' => [
            'text' => 'deux',
            'context' => 'Word for the number two in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.number.3' => [
            'text' => 'trois',
            'context' => 'Word for the number three in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.number.4' => [
            'text' => 'quatre',
            'context' => 'Word for the number four in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.number.5' => [
            'text' => 'cinq',
            'context' => 'Word for the number five in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.number.6' => [
            'text' => 'six',
            'context' => 'Word for the number six in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.number.7' => [
            'text' => 'sept',
            'context' => 'Word for the number seven in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.number.8' => [
            'text' => 'huit',
            'context' => 'Word for the number eight in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.number.9' => [
            'text' => 'neuf',
            'context' => 'Word for the number nine in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.operator.plus' => [
            'text' => 'plus',
            'context' => 'Operator word used between the two numbers in the arithmetic anti-spam challenge generated by the authentication PHP endpoint.'
        ],
        'auth.challenge.prompt' => [
            'text' => '{left} {operator} {right}',
            'context' => 'Arithmetic anti-spam challenge text returned by the authentication PHP endpoint.'
        ],
        'auth.button.continue' => [
            'text' => 'Continuer',
            'context' => 'Fallback form submit button label on the authentication verification page.'
        ],
        'auth.email.body.connection_heading' => [
            'text' => 'Connexion à votre espace',
            'context' => 'Heading shown in the authentication email containing the login code.'
        ],
        'auth.email.body.from_name_fallback' => [
            'text' => 'Organisation',
            'context' => 'Fallback sender name used in the authentication email when no organization name is available.'
        ],
        'auth.email.body.continue_button' => [
            'text' => 'Continuer la connexion',
            'context' => 'Primary call to action button label in the authentication email.'
        ],
        'auth.email.body.enter_code' => [
            'text' => "Saisissez ce code dans l'application pour vous connecter :",
            'context' => 'Instruction shown above the login code in the authentication email.'
        ],
        'auth.email.body.network_notice' => [
            'text' => 'Si votre réseau change, demandez simplement un nouveau code.',
            'context' => 'Security notice shown at the bottom of the authentication email.'
        ],
        'auth.email.body.open_link' => [
            'text' => 'Ou cliquez simplement sur ce lien depuis le même appareil :',
            'context' => 'Instruction shown above the direct login link in the authentication email.'
        ],
        'auth.email.body.validity_notice' => [
            'text' => 'Ce code est valable 5 minutes et doit être saisi depuis le même réseau.',
            'context' => 'Validity and security notice shown at the bottom of the authentication email.'
        ],
        'auth.email.subject' => [
            'text' => 'Code de connexion',
            'context' => 'Email subject for the authentication code email.'
        ],
        'auth.email.reset.subject' => [
            'text' => 'Réinitialisation du mot de passe',
            'context' => 'Email subject for the password reset email.'
        ],
        'auth.email.reset.body.heading' => [
            'text' => 'Choisissez un nouveau mot de passe',
            'context' => 'Heading shown in the password reset email.'
        ],
        'auth.email.reset.body.copy' => [
            'text' => 'Cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe pour votre compte.',
            'context' => 'Main explanatory text shown in the password reset email.'
        ],
        'auth.email.reset.body.button' => [
            'text' => 'Réinitialiser le mot de passe',
            'context' => 'Primary call to action button label in the password reset email.'
        ],
        'auth.email.reset.body.validity_notice' => [
            'text' => 'Ce lien est valable 1 heure.',
            'context' => 'Validity notice shown at the bottom of the password reset email.'
        ],
        'auth.email.reset.body.ignore_notice' => [
            'text' => "Si vous n’êtes pas à l’origine de cette demande, vous pouvez simplement ignorer cet e-mail.",
            'context' => 'Notice shown in the password reset email when the recipient did not request the reset.'
        ],
        'auth.error.reset_send_failed' => [
            'text' => "Impossible d'envoyer l'e-mail de réinitialisation.",
            'context' => 'Error returned by the password reset request endpoint when the reset email could not be sent.'
        ],
        'auth.page.invalid_request' => [
            'text' => "Veuillez retourner dans l'application et saisir le code reçu par e-mail.",
            'context' => 'Message shown when the authentication verification page is opened without a valid token and code.'
        ],
        'auth.page.language_label' => [
            'text' => 'Langue',
            'context' => 'Label of the language selector shown on the shared authentication login page.'
        ],
        'auth.page.language_system_label' => [
            'text' => 'Système',
            'context' => 'System language option label shown in the shared authentication login page selector.'
        ],
        'auth.page.login.app_default' => [
            'text' => 'Espace',
            'context' => 'Default application name shown in the shared authentication page hero.'
        ],
        'auth.page.login.intro_default' => [
            'text' => 'Connectez-vous pour continuer.',
            'context' => 'Default introductory text shown in the shared authentication page hero.'
        ],
        'auth.page.login.title_default' => [
            'text' => 'Connexion',
            'context' => 'Default page title shown in the shared authentication page.'
        ],
        'auth.page.logo_alt' => [
            'text' => 'Logo',
            'context' => 'Alternative text for the organization logo in the shared authentication page.'
        ],
        'auth.page.verify.auto_unavailable' => [
            'text' => 'Vérification impossible automatiquement. Utilisez le bouton ci-dessous.',
            'context' => 'Message shown when the automatic verification submission is unavailable on the authentication verification page.'
        ],
        'auth.page.verify.description' => [
            'text' => 'Nous vérifions votre code sur cet appareil.',
            'context' => 'Description shown on the authentication verification page before automatic form submission.'
        ],
        'auth.page.verify.heading' => [
            'text' => 'Connexion en cours',
            'context' => 'Heading shown on the authentication verification page.'
        ],
        'auth.page.verify.status' => [
            'text' => 'Vérification...',
            'context' => 'Status text shown on the authentication verification page while the code is being checked.'
        ],
        'auth.page.verify.title' => [
            'text' => 'Connexion en cours',
            'context' => 'HTML page title for the authentication verification page.'
        ],
    ]);
}

function commonGetAuthJsSourceLang(): array
{
    return array_merge(commonGetAuthSharedSourceLang(), [
        'auth.button.send_other_challenge' => [
            'text' => 'Envoyer un autre calcul',
            'context' => 'Primary action button label after a challenge is already displayed in the shared authentication JavaScript component.'
        ],
        'auth.button.validate_and_send_code' => [
            'text' => 'Valider et envoyer le code',
            'context' => 'Challenge validation button label when it also triggers the email code sending in the shared authentication JavaScript component.'
        ],
        'auth.error.ask_new_code_first' => [
            'text' => "Demandez d'abord un nouveau code.",
            'context' => 'Error shown in the shared authentication JavaScript component when the user tries to verify a code without a pending login token.'
        ],
        'auth.error.challenge_expired' => [
            'text' => 'Le défi a expiré. Relancez la connexion.',
            'context' => 'Error shown in the shared authentication JavaScript component when the anti-spam challenge expired.'
        ],
        'auth.error.enter_full_code' => [
            'text' => 'Veuillez saisir le code complet à 6 caractères.',
            'context' => 'Error shown in the shared authentication JavaScript component when the user entered an incomplete code.'
        ],
        'auth.error.expired' => [
            'text' => 'Le code a expiré. Demandez un nouveau code.',
            'context' => 'Error shown in the shared authentication JavaScript component when the email code expired.'
        ],
        'auth.error.invalid_code' => [
            'text' => 'Code invalide. Demandez un nouveau code.',
            'context' => 'Fallback error shown in the shared authentication JavaScript component when the provided code is invalid.'
        ],
        'auth.error.invalid_email' => [
            'text' => 'Veuillez saisir une adresse e-mail valide.',
            'context' => 'Error shown in the shared authentication JavaScript component when the provided email is invalid.'
        ],
        'auth.error.ip_changed' => [
            'text' => 'Votre réseau a changé. Pour votre sécurité, demandez un nouveau code.',
            'context' => 'Error shown in the shared authentication JavaScript component when the request IP changed between code request and verification.'
        ],
        'auth.error.locked' => [
            'text' => 'Trop d’essais. Demandez un nouveau code.',
            'context' => 'Error shown in the shared authentication JavaScript component after too many invalid code attempts.'
        ],
        'auth.error.missing_code' => [
            'text' => 'Veuillez saisir le code reçu par e-mail.',
            'context' => 'Error shown in the shared authentication JavaScript component when no verification code was provided.'
        ],
        'auth.error.request_failed' => [
            'text' => "Impossible d'envoyer la demande.",
            'context' => 'Error shown in the shared authentication JavaScript component when the AJAX request to start login fails.'
        ],
        'auth.error.reset_send_failed' => [
            'text' => "Impossible d'envoyer l'e-mail de réinitialisation.",
            'context' => 'Error shown in the shared authentication JavaScript component when the password reset email could not be sent.'
        ],
        'auth.error.invalid_credentials' => [
            'text' => "Nom d'utilisateur ou mot de passe invalide.",
            'context' => 'Error shown in the shared authentication JavaScript component when the provided email and password do not match an account.'
        ],
        'auth.error.missing_password' => [
            'text' => 'Veuillez saisir votre mot de passe.',
            'context' => 'Error shown in the shared authentication JavaScript component when the password field is empty in password login mode.'
        ],
        'auth.error.missing_mfa_code' => [
            'text' => 'Veuillez saisir le code de validation.',
            'context' => 'Error shown when the TOTP second factor is empty.'
        ],
        'auth.error.wrong_mfa_code' => [
            'one' => 'Code de validation incorrect. Il reste {count} essai.',
            'other' => 'Code de validation incorrect. Il reste {count} essais.',
            'context' => 'Error shown when the TOTP second factor is wrong.'
        ],
        'auth.error.password_login_disabled' => [
            'text' => 'La connexion avec mot de passe n’est pas autorisée pour ce compte. Utilisez le code reçu par e-mail.',
            'context' => 'Error shown in the shared authentication JavaScript component after a correct password is refused because password login is disabled.'
        ],
        'auth.error.restart_login' => [
            'text' => 'Merci de relancer la connexion.',
            'context' => 'Error shown in the shared authentication JavaScript component when the anti-spam flow must be restarted.'
        ],
        'auth.error.send_failed' => [
            'text' => "Impossible d'envoyer le code par e-mail.",
            'context' => 'Error shown in the shared authentication JavaScript component when the server cannot send the email code.'
        ],
        'auth.error.unexpected' => [
            'text' => 'Une erreur est survenue.',
            'context' => 'Generic error shown in the shared authentication JavaScript component for unexpected responses.'
        ],
        'auth.error.verify_failed' => [
            'text' => 'Impossible de vérifier le code.',
            'context' => 'Error shown in the shared authentication JavaScript component when the AJAX request to verify the code fails.'
        ],
        'auth.error.wrong_answer' => [
            'text' => 'Réponse incorrecte. Merci de réessayer.',
            'context' => 'Error shown in the shared authentication JavaScript component when the anti-spam challenge answer is wrong.'
        ],
        'auth.error.wrong_code' => [
            'one' => 'Code incorrect. Il reste {count} essai.',
            'other' => 'Code incorrect. Il reste {count} essais.',
            'context' => 'Error shown in the shared authentication JavaScript component when the verification code is wrong and the remaining attempts count is displayed.'
        ],
        'auth.button.validate_mfa' => [
            'text' => 'Valider',
            'context' => 'Button used to submit the TOTP second factor during login.'
        ],
        'auth.totp.title' => [
            'text' => 'Double authentification',
            'context' => 'Title displayed above the TOTP second-factor instructions during login.'
        ],
        'auth.totp.instructions' => [
            'text' => 'Ouvrez votre application de validation et saisissez le code à 6 chiffres.',
            'context' => 'Instruction displayed while a TOTP second factor is required.'
        ],
        'auth.totp.placeholder' => [
            'text' => 'Code à 6 chiffres',
            'context' => 'Placeholder for the TOTP second factor input.'
        ],
        'auth.status.answer_verification' => [
            'text' => 'Veuillez répondre à la question de vérification.',
            'context' => 'Status message shown in the shared authentication JavaScript component when a challenge question is displayed.'
        ],
        'auth.status.code_pending' => [
            'text' => "Le code a peut-être déjà été envoyé. Si vous l’avez reçu, saisissez-le ci-dessous.",
            'context' => 'Success status shown in the shared authentication JavaScript component when code delivery is uncertain but a token was created.'
        ],
        'auth.status.code_sent' => [
            'text' => 'Le code de connexion a été envoyé par e-mail.',
            'context' => 'Success status shown in the shared authentication JavaScript component after the code email was sent.'
        ],
        'auth.status.password_signing_in' => [
            'text' => 'Connexion en cours...',
            'context' => 'Status message shown in the shared authentication JavaScript component while a password login request is being sent.'
        ],
        'auth.status.mfa_required' => [
            'text' => 'Saisissez le code de votre application de validation.',
            'context' => 'Status shown after the first login factor requires TOTP.'
        ],
        'auth.status.verifying_mfa' => [
            'text' => 'Vérification de la double authentification…',
            'context' => 'Status shown while the TOTP code is being verified.'
        ],
        'auth.status.reset_email_sent' => [
            'text' => "Si cette adresse existe, un lien de réinitialisation vient d'être envoyé.",
            'context' => 'Success status shown in the shared authentication JavaScript component after a password reset request was accepted.'
        ],
        'auth.status.reset_sending' => [
            'text' => "Préparation de l'e-mail de réinitialisation...",
            'context' => 'Status message shown in the shared authentication JavaScript component while the password reset request is being sent.'
        ],
        'auth.status.enter_received_code' => [
            'text' => 'Saisissez le code reçu par e-mail.',
            'context' => 'Status message shown in the shared authentication JavaScript component when a pending token already exists.'
        ],
        'auth.status.sending' => [
            'text' => 'Envoi en cours...',
            'context' => 'Status message shown in the shared authentication JavaScript component while the code request is being sent.'
        ],
        'auth.status.verifying_code' => [
            'text' => 'Vérification du code...',
            'context' => 'Status message shown in the shared authentication JavaScript component while the verification code is being checked.'
        ],
        'auth.toggle.use_org_email' => [
            'text' => "Utiliser l'adresse de l'organisation",
            'context' => 'Toggle label to switch to the organization email mode in the shared authentication JavaScript component.'
        ],
    ]);
}

function commonAuthLoadBundle(string $bundleKey, array $sourceLang, ?string $locale = null): array
{
    commonAuthEnsureTranslationHelpers();

    $locale = $locale !== null && $locale !== '' ? $locale : commonAuthGetTranslationLocale();
    $cacheKey = $bundleKey . '|' . $locale;
    static $cache = [];

    if (!isset($cache[$cacheKey])) {
        $cache[$cacheKey] = loadTranslationBundle($bundleKey, $locale, $sourceLang);
    }

    return $cache[$cacheKey];
}

function commonAuthT(string $key, array $variables = [], ?array $bundle = null, ?array $sourceLang = null): string
{
    commonAuthEnsureTranslationHelpers();

    return translationBundleTranslate($key, $variables, $bundle, $sourceLang);
}

function commonBuildAuthChallengeLabel(int $leftNumber, int $rightNumber, ?array $bundle = null, ?array $sourceLang = null): string
{
    $sourceLang = is_array($sourceLang) ? $sourceLang : commonGetAuthPhpSourceLang();

    return commonAuthT('auth.challenge.prompt', [
        'left' => commonAuthT('auth.challenge.number.' . $leftNumber, [], $bundle, $sourceLang),
        'operator' => commonAuthT('auth.challenge.operator.plus', [], $bundle, $sourceLang),
        'right' => commonAuthT('auth.challenge.number.' . $rightNumber, [], $bundle, $sourceLang),
    ], $bundle, $sourceLang);
}

function commonResolveOrganizationContext($defaultOrganizationId = 1)
{
    $host = commonGetRequestHost();
    $requestedOrganizationId = commonGetRequestedOrganizationId();
    $organizationSubdomainsEnabled = commonUseOrganizationSubdomains();
    $requestSubdomain = commonGetRequestSubdomain($host);
    $usePathRouting = !commonIsDemoHost($host)
        && (!$organizationSubdomainsEnabled || $requestSubdomain === '')
        && $requestedOrganizationId > 0;
    $routeMode = commonIsDemoHost($host) ? 'host' : (($organizationSubdomainsEnabled && !$usePathRouting) ? 'host' : 'path');

    if (commonIsDemoHost($host)) {
        $organization = new \dbObject\Organization();
        $organization = $organization->load(commonGetDemoOrganizationId()) ? $organization : false;
    } elseif ($usePathRouting) {
        $organization = new \dbObject\Organization();
        $organization = $organization->load($requestedOrganizationId) ? $organization : false;
    } elseif (!$organizationSubdomainsEnabled && $requestSubdomain !== '') {
        $organization = false;
    } else {
        $organization = \dbObject\Organization::resolveFromHost($host, (int)$defaultOrganizationId);
    }

    if ($organization === false) {
        $_SESSION['currentOrganization'] = -1;
        $GLOBALS['common_request_organization_id'] = -1;

        return [
            'isValid' => false,
            'id' => -1,
            'name' => 'Organisation introuvable',
            'shortname' => '',
            'domain' => '',
            'logo' => '',
            'banner' => '',
            'color' => '#CCCCCC',
            'host' => $host,
            'error' => 'invalid_subdomain',
            'isDemo' => commonIsDemoHost($host),
            'routeMode' => $routeMode,
        ];
    }

    $context = [
        'isValid' => true,
        'id' => (int)$organization->getId(),
        'name' => (string)$organization->get('name'),
        'shortname' => (string)$organization->get('shortname'),
        'domain' => (string)$organization->get('domain'),
        'logo' => (string)$organization->get('logo'),
        'banner' => (string)$organization->get('banner'),
        'color' => trim((string)$organization->get('color')),
        'interface_level' => $organization->getInterfaceLevel(),
        'lexicon' => $organization->getLexicon(),
        'datecreation' => $organization->get('datecreation') instanceof \DateTimeInterface
            ? $organization->get('datecreation')->format('Y-m-d')
            : '',
        'host' => $host,
        'error' => null,
        'isDemo' => commonIsDemoHost($host),
        'routeMode' => $routeMode,
    ];

    $_SESSION['currentOrganization'] = $context['id'];
    $GLOBALS['common_request_organization_id'] = $context['id'];

    return $context;
}

function commonResolveLoginActivityOrganizationId($returnTo = null)
{
    $returnTo = is_string($returnTo) ? trim($returnTo) : '';
    if ($returnTo !== '') {
        $normalizedReturnTo = commonNormalizeLocalPath($returnTo, '/');
        $returnToPath = (string)parse_url($normalizedReturnTo, PHP_URL_PATH);
        if (preg_match('#^/omo/o/(\d+)(?:/c/\d+)?/?$#', $returnToPath, $matches)) {
            return (int)$matches[1];
        }

        $returnToQuery = (string)parse_url($normalizedReturnTo, PHP_URL_QUERY);
        if ($returnToQuery !== '') {
            $params = array();
            parse_str($returnToQuery, $params);
            if (isset($params['oid']) && is_numeric($params['oid'])) {
                return (int)$params['oid'];
            }
        }
    }

    $requestedOrganizationId = commonGetRequestedOrganizationId();
    if ($requestedOrganizationId > 0) {
        return $requestedOrganizationId;
    }

    $host = commonGetRequestHost();
    if (commonUseOrganizationSubdomains() && $host !== '' && !commonIsDemoHost($host) && commonGetRequestSubdomain($host) !== '') {
        $organization = \dbObject\Organization::resolveFromHost($host, 0);
        if ($organization) {
            return (int)$organization->getId();
        }
    }

    $requestOrganizationId = (int)($GLOBALS['common_request_organization_id'] ?? 0);
    if ($requestOrganizationId > 0) {
        return $requestOrganizationId;
    }

    return 0;
}

function commonUpdateGlobalLastConnection($userId, $activateUser = false)
{
	$userId = (int)$userId;
	if ($userId <= 0) {
		return false;
    }

    $now = new \DateTimeImmutable();
    $updated = false;

    $user = new \dbObject\User();
    if ($user->load($userId)) {
        $user->set('dateconnexion', $now);
        if ($activateUser) {
            $user->set('active', 1);
        }

		$saveResult = $user->save();
		$updated = !empty($saveResult['status']);
	}

	return $updated;
}

function commonUpdateOrganizationLastConnection($userId, $organizationId)
{
	$userId = (int)$userId;
	$organizationId = (int)$organizationId;
	if ($userId <= 0 || $organizationId <= 0) {
		return false;
	}

	$now = new \DateTimeImmutable();
	$membership = new \dbObject\UserOrganization();
	if (!$membership->load([
		['IDuser', $userId],
		['IDorganization', $organizationId],
		['active', 1],
	])) {
		return false;
	}

	$membership->set('dateconnexion', $now);
	$saveResult = $membership->save();
	return !empty($saveResult['status']);
}

function commonUpdateLastConnection($userId, $returnTo = null, $activateUser = false)
{
	return commonUpdateGlobalLastConnection($userId, $activateUser);
}

function commonRestoreRememberedUser()
{
    if (commonIsDemoHost()) {
        unset($_SESSION['currentUser']);
        commonClearCurrentUserAllAdminModes();
        unset($_SESSION['permissionCacheByOrganization']);
        unset($_SESSION['userRef']);
        unset($_SESSION['challenge']);
        return 0;
    }

    if (isset($_SESSION['currentUser']) && (int)$_SESSION['currentUser'] > 0) {
        $currentUserId = (int)$_SESSION['currentUser'];
        $sessionUser = new \dbObject\User();
        if (!$sessionUser->load($currentUserId) || !(bool)$sessionUser->get('active')
            || (int)($_SESSION['auth_security_version'] ?? 0) !== (int)$sessionUser->get('security_version')) {
            commonLogoutUser();
            return 0;
        }
        $rememberCookie = commonGetRememberCookieValue();
        if ($rememberCookie !== '') {
            $remember = \dbObject\UserRemember::findValidByToken($rememberCookie);
            if ($remember && (int)$remember->get('IDuser') === $currentUserId) {
                commonRefreshRememberedUser($remember);
            }
        }

        return $currentUserId;
    }

    $rememberCookie = commonGetRememberCookieValue();
    if ($rememberCookie === '') {
        return 0;
    }

    $remember = \dbObject\UserRemember::findValidByToken($rememberCookie);
    if (!$remember) {
        commonAuthSecurityLog('remember_login', 'failed', ['reason' => 'invalid_or_expired_token']);
        commonExpireCookieValue(commonGetRememberCookieName(), true);
        commonExpireLegacyRememberCookie();
        return 0;
    }

	unset($_SESSION['permissionCacheByOrganization']);
	commonClearCurrentUserAllAdminModes();
	$_SESSION['currentUser'] = (int)$remember->get('IDuser');
	$rememberedUser = new \dbObject\User();
	if (!$rememberedUser->load((int)$_SESSION['currentUser']) || !(bool)$rememberedUser->get('active')) {
		commonLogoutUser();
		return 0;
	}
	$_SESSION['auth_security_version'] = (int)$rememberedUser->get('security_version');
	session_regenerate_id(true);
	commonUpdateGlobalLastConnection((int)$_SESSION['currentUser']);
	commonRefreshRememberedUser($remember);
    commonAuthSecurityLog('remember_login', 'success', ['user_id' => (int)$_SESSION['currentUser']]);
    return (int)$_SESSION['currentUser'];
}

function commonGetCurrentUserId()
{
    if (commonIsDemoHost()) {
        return 0;
    }

    return (int)($_SESSION['currentUser'] ?? 0);
}

/** Explicit opt-in for read screens, including GET branches of mixed editor endpoints. */
function commonEnableReadOnlyCaches(): void
{
    if (!in_array(strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? '')), ['GET', 'HEAD'], true)) {
        \dbObject\DbObject::enableReadOnlyMemoization(false);
        return;
    }
    if (!\dbObject\DbObject::isReadOnlyMemoizationEnabled()) {
        \dbObject\DbObject::enableReadOnlyMemoization();
    }
}

/** Call after the last session write, including form tokens, on read-only endpoints. */
function commonReleaseReadOnlySession(): void
{
    commonEnableReadOnlyCaches();
    if (session_status() === PHP_SESSION_ACTIVE) commonCsrfToken();
    if (session_status() === PHP_SESSION_ACTIVE) {
        // Persist the current permission cache before rendering can refresh it lazily.
        if (commonGetCurrentUserId() > 0) {
            commonGetCurrentUserOrganizationPermissionSet();
        }
        // Renderers such as the sidebar first read applications after closing the session.
        if (\dbObject\DbObject::isReadOnlyMemoizationEnabled()) {
            \dbObject\Application::loadOrganizationCatalog((int)($_SESSION['currentOrganization'] ?? 0));
        }
        session_write_close();
    }
}

function commonGetCurrentUserDisplayName()
{
    $userId = commonGetCurrentUserId();
    if ($userId <= 0) {
        return '';
    }

    $user = new \dbObject\User();
    if (!$user->load($userId)) {
        return '';
    }

    $organizationId = (int)($_SESSION['currentOrganization'] ?? 0);

    $fullName = trim((string)$user->get('firstname') . ' ' . (string)$user->get('lastname'));
    if ($fullName !== '') {
        return $fullName;
    }

    $username = $user->getScopedUsername($organizationId);
    if ($username !== '') {
        return $username;
    }

    return $user->getScopedEmail($organizationId);
}

function commonUserIsSiteAdmin($userId)
{
    static $cache = array();

    $userId = (int)$userId;
    if ($userId <= 0) {
        return false;
    }

    if (array_key_exists($userId, $cache)) {
        return $cache[$userId];
    }

    $user = new \dbObject\User();
    $cache[$userId] = $user->load($userId) && $user->isSiteAdmin();

    return $cache[$userId];
}

function commonCurrentUserIsSiteAdmin()
{
    return commonUserIsSiteAdmin(commonGetCurrentUserId());
}

function commonClearCurrentUserAdminMode()
{
    unset($_SESSION['isAdmin']);
    unset($_SESSION['isAdminByOrganization']);
}

function commonClearCurrentUserSiteAdminMode()
{
    unset($_SESSION['isSiteAdminModeEnabled']);
    unset($_SESSION['isAdminModeEnabled']);
}

function commonClearCurrentUserAllAdminModes()
{
    commonClearCurrentUserAdminMode();
    commonClearCurrentUserSiteAdminMode();
    unset($_SESSION['extendedAuthoritiesByOrganization']);
}

function commonCurrentUserCanUseExtendedAuthorities($organizationId): bool
{
    return \dbObject\HolonPermission::userHasExtendedAuthorities((int)commonGetCurrentUserId(), (int)$organizationId);
}

function commonCurrentUserIsExtendedAuthoritiesEnabled($organizationId): bool
{
    $userId = (int)commonGetCurrentUserId();
    return $userId > 0 && (int)($_SESSION['extendedAuthoritiesByOrganization'][(int)$organizationId] ?? 0) === $userId;
}

function commonSetCurrentUserExtendedAuthorities(bool $enabled, int $organizationId): bool
{
    $active = $enabled && $organizationId > 0 && commonCurrentUserCanUseExtendedAuthorities($organizationId);
    if ($active) $_SESSION['extendedAuthoritiesByOrganization'][$organizationId] = (int)commonGetCurrentUserId();
    else unset($_SESSION['extendedAuthoritiesByOrganization'][$organizationId]);
    commonClearCurrentUserPermissionCache();
    commonGetCurrentUserOrganizationPermissionSet($organizationId, true);
    return $active;
}

function commonCurrentUserCanUseAdminMode($organizationId = null)
{
    $organizationId = $organizationId !== null
        ? (int)$organizationId
        : (int)($_SESSION['currentOrganization'] ?? 0);
    $currentUserId = (int)commonGetCurrentUserId();

    if ($currentUserId <= 0 || $organizationId <= 0) {
        return false;
    }

    $user = new \dbObject\User();
    if (!$user->load($currentUserId)) {
        return false;
    }

    $membership = $user->getOrganizationMembership($organizationId);
    return $membership && (bool)$membership->get('active') && $membership->isOrganizationAdmin();
}

function commonCurrentUserCanUseSiteAdminMode()
{
    return commonCurrentUserIsSiteAdmin();
}

function commonCurrentUserIsAdminModeEnabled($organizationId = null)
{
    $organizationId = $organizationId !== null
        ? (int)$organizationId
        : (int)($_SESSION['currentOrganization'] ?? 0);

    if (!commonCurrentUserCanUseAdminMode($organizationId) || $organizationId <= 0) {
        return false;
    }

    return isset($_SESSION['isAdminByOrganization'])
        && is_array($_SESSION['isAdminByOrganization'])
        && !empty($_SESSION['isAdminByOrganization'][$organizationId]);
}

function commonCurrentUserIsAdminModeExplicitlyEnabled($organizationId = null)
{
    $organizationId = $organizationId !== null
        ? (int)$organizationId
        : (int)($_SESSION['currentOrganization'] ?? 0);

    if (!commonCurrentUserCanUseAdminMode($organizationId) || $organizationId <= 0) {
        return false;
    }

    return isset($_SESSION['isAdminByOrganization'])
        && is_array($_SESSION['isAdminByOrganization'])
        && !empty($_SESSION['isAdminByOrganization'][$organizationId]);
}

function commonCurrentUserIsSiteAdminModeEnabled()
{
    if (!commonCurrentUserCanUseSiteAdminMode()) {
        return false;
    }

    return !empty($_SESSION['isSiteAdminModeEnabled']);
}

function commonUserHasSiteAdminOverride($userId)
{
    $userId = (int)$userId;
    if ($userId <= 0) {
        return false;
    }

    return $userId === (int)commonGetCurrentUserId() && commonCurrentUserIsSiteAdminModeEnabled();
}

function commonUserHasAdminOverride($userId, $organizationId = null)
{
    $userId = (int)$userId;
    if ($userId <= 0) {
        return false;
    }

    if ($userId !== (int)commonGetCurrentUserId()) {
        return false;
    }

    if (commonUserHasSiteAdminOverride($userId)) {
        return true;
    }

    return commonCurrentUserIsAdminModeEnabled($organizationId);
}

function commonSetCurrentUserAdminMode($enabled, $organizationId = null)
{
    $enabled = (bool)$enabled;
    $organizationId = $organizationId !== null
        ? (int)$organizationId
        : (int)($_SESSION['currentOrganization'] ?? 0);

    if (!commonCurrentUserCanUseAdminMode($organizationId) || $organizationId <= 0) {
        commonClearCurrentUserAdminMode();
        commonClearCurrentUserPermissionCache();
        return false;
    }

    if (!isset($_SESSION['isAdminByOrganization']) || !is_array($_SESSION['isAdminByOrganization'])) {
        $_SESSION['isAdminByOrganization'] = [];
    }

    if ($enabled) {
        $_SESSION['isAdminByOrganization'][$organizationId] = true;
    } else {
        unset($_SESSION['isAdminByOrganization'][$organizationId]);
        if ($_SESSION['isAdminByOrganization'] === []) {
            unset($_SESSION['isAdminByOrganization']);
        }
    }

    unset($_SESSION['isAdmin']);
    commonClearCurrentUserPermissionCache();
    return !empty($_SESSION['isAdminByOrganization'][$organizationId]);
}

function commonSetCurrentUserSiteAdminMode($enabled)
{
    $enabled = (bool)$enabled;

    if (!commonCurrentUserCanUseSiteAdminMode()) {
        commonClearCurrentUserSiteAdminMode();
        commonClearCurrentUserPermissionCache();
        return false;
    }

    if ($enabled) {
        $_SESSION['isSiteAdminModeEnabled'] = true;
    } else {
        unset($_SESSION['isSiteAdminModeEnabled']);
    }

    unset($_SESSION['isAdminModeEnabled']);
    commonClearCurrentUserPermissionCache();
    return !empty($_SESSION['isSiteAdminModeEnabled']);
}

function commonUserHasOrganizationMembership($userId, $organizationId)
{
    static $cache = array();

    $userId = (int)$userId;
    $organizationId = (int)$organizationId;
    $cacheKey = $userId . ':' . $organizationId;

    if (array_key_exists($cacheKey, $cache)) {
        return $cache[$cacheKey];
    }

    if ($userId <= 0 || $organizationId <= 0) {
        $cache[$cacheKey] = false;
        return false;
    }

    if (commonUserHasSiteAdminOverride($userId)) {
        $cache[$cacheKey] = true;
        return true;
    }

    $hasMembership = \dbObject\DbObject::fetchValue(
        "SELECT 1
        FROM user_organization
        WHERE IDuser = :user_id
          AND IDorganization = :organization_id
          AND active = 1
        LIMIT 1",
        array(
            'user_id' => $userId,
            'organization_id' => $organizationId,
        )
    );

    $cache[$cacheKey] = $hasMembership !== false && $hasMembership !== null;

    return $cache[$cacheKey];
}

function commonNormalizeShareToken($token)
{
    $token = trim((string)$token);
    if ($token === '') {
        return '';
    }

    return (string)preg_replace('/[^A-Za-z0-9\-_]/', '', $token);
}

function commonGetCurrentShareToken()
{
    static $resolved = false;
    static $token = '';

    if ($resolved) {
        return $token;
    }

    $resolved = true;

    if (isset($_POST['token'])) {
        $token = commonNormalizeShareToken($_POST['token']);
        return $token;
    }

    if (isset($_GET['token'])) {
        $token = commonNormalizeShareToken($_GET['token']);
        return $token;
    }

    return $token;
}

function commonIsSharePasswordVerified($token)
{
    $token = commonNormalizeShareToken($token);
    if ($token === '') {
        return false;
    }

    return !empty($_SESSION['omo_share_password_verified'][$token]);
}

function commonRememberSharePasswordVerified($token)
{
    $token = commonNormalizeShareToken($token);
    if ($token === '') {
        return false;
    }

    if (!isset($_SESSION['omo_share_password_verified']) || !is_array($_SESSION['omo_share_password_verified'])) {
        $_SESSION['omo_share_password_verified'] = array();
    }

    $_SESSION['omo_share_password_verified'][$token] = time();
    return true;
}

function commonForgetSharePasswordVerified($token = null)
{
    if ($token === null) {
        unset($_SESSION['omo_share_password_verified']);
        return;
    }

    $token = commonNormalizeShareToken($token);
    if ($token === '' || empty($_SESSION['omo_share_password_verified']) || !is_array($_SESSION['omo_share_password_verified'])) {
        return;
    }

    unset($_SESSION['omo_share_password_verified'][$token]);
    if (count($_SESSION['omo_share_password_verified']) === 0) {
        unset($_SESSION['omo_share_password_verified']);
    }
}

function commonGetCurrentShareLink($requirePasswordVerified = true)
{
    static $cache = array();

    $token = commonGetCurrentShareToken();
    if ($token === '') {
        return null;
    }

    $cacheKey = $token . ':' . ($requirePasswordVerified ? '1' : '0');
    if (array_key_exists($cacheKey, $cache)) {
        return $cache[$cacheKey];
    }

    $link = \dbObject\HolonShareLink::findValidByToken($token);
    if (!$link) {
        commonForgetSharePasswordVerified($token);
        $cache[$cacheKey] = null;
        return null;
    }

    if ($requirePasswordVerified && $link->requiresPassword() && !commonIsSharePasswordVerified($token)) {
        $cache[$cacheKey] = null;
        return null;
    }

    $cache[$cacheKey] = $link;
    return $cache[$cacheKey];
}

function commonCurrentShareCanViewOrganization($organizationId)
{
    $link = commonGetCurrentShareLink();
    return $link ? $link->canViewOrganization((int)$organizationId) : false;
}

function commonCurrentShareCanViewHolon($holon)
{
    $link = commonGetCurrentShareLink();
    return $link && $holon instanceof \dbObject\Holon ? $link->canViewHolon($holon) : false;
}

function commonCurrentShareContainsHolon($holon)
{
    $link = commonGetCurrentShareLink();
    return $link && $holon instanceof \dbObject\Holon ? $link->containsHolon($holon) : false;
}

function commonCurrentShareCanViewUser($user, $requireDetail = false)
{
    $link = commonGetCurrentShareLink();
    return $link && $user instanceof \dbObject\User ? $link->canViewUser($user, $requireDetail) : false;
}

function commonCurrentShareAllowsStructure()
{
    $link = commonGetCurrentShareLink();
    return $link ? $link->allowsStructure() : false;
}

function commonCurrentShareAllowsPeople()
{
    $link = commonGetCurrentShareLink();
    return $link ? $link->allowsPeople() : false;
}

function commonCurrentShareAllowsPeopleDetail()
{
    $link = commonGetCurrentShareLink();
    return $link ? $link->allowsPeopleDetail() : false;
}

function commonUserCanViewOrganization($userId, $organizationId)
{
    $userId = (int)$userId;
    $organizationId = (int)$organizationId;

    if ($organizationId <= 0) {
        return false;
    }

    if (commonCanAccessWithoutLogin(array(
        'host' => $_SERVER['HTTP_HOST'] ?? '',
        'id' => $organizationId,
    ))) {
        return true;
    }

    if (commonUserHasOrganizationMembership($userId, $organizationId)) {
        return true;
    }

    return commonCurrentShareCanViewOrganization($organizationId);
}

function commonUserHasOrganizationAccess($userId, $organizationId)
{
    return commonUserCanViewOrganization($userId, $organizationId);
}

function commonCurrentUserHasOrganizationAccess($organizationId = null)
{
    $organizationId = $organizationId !== null
        ? (int)$organizationId
        : (int)($_SESSION['currentOrganization'] ?? 0);

    if ($organizationId <= 0) {
        return false;
    }

    $organization = new \dbObject\Organization();
    if (!$organization->load($organizationId)) {
        return false;
    }

    return $organization->canViewDetail();
}

function commonClearCurrentUserPermissionCache()
{
    unset($_SESSION['permissionCacheByOrganization']);
}

function commonBuildCurrentUserPermissionCacheMetadata($organizationId)
{
    $organizationId = (int)$organizationId;

    return [
        'cachedAtHistoryId' => $organizationId > 0
            ? (int)\dbObject\History::getLatestOrganizationEntryId($organizationId)
            : 0,
    ];
}

function commonIsCurrentUserPermissionCacheEntryFresh(array $permissionCacheEntry, $organizationId, $currentUserId)
{
    $organizationId = (int)$organizationId;
    $currentUserId = (int)$currentUserId;
    if ($organizationId <= 0 || $currentUserId <= 0) {
        return false;
    }

    if ((int)($permissionCacheEntry['cacheVersion'] ?? 0) !== \dbObject\HolonPermission::PERMISSION_CACHE_VERSION) {
        return false;
    }

    if ((int)($permissionCacheEntry['userId'] ?? 0) !== $currentUserId) {
        return false;
    }

    if (!empty($permissionCacheEntry['extendedAuthoritiesActive']) !== commonCurrentUserIsExtendedAuthoritiesEnabled($organizationId)) {
        return false;
    }

    $cachedAtHistoryId = (int)($permissionCacheEntry['cachedAtHistoryId'] ?? -1);
    if ($cachedAtHistoryId < 0) {
        return false;
    }

    return $cachedAtHistoryId >= (int)\dbObject\History::getLatestOrganizationEntryId($organizationId);
}

function commonGetCurrentUserOrganizationPermissionSet($organizationId = null, $forceRefresh = false)
{
    $organizationId = $organizationId !== null
        ? (int)$organizationId
        : (int)($_SESSION['currentOrganization'] ?? 0);
    $currentUserId = (int)commonGetCurrentUserId();

    if ($currentUserId <= 0 || $organizationId <= 0) {
        return [
            'cacheVersion' => \dbObject\HolonPermission::PERMISSION_CACHE_VERSION,
            'userId' => $currentUserId,
            'organizationId' => $organizationId,
            'permissions' => [],
        ];
    }

    if (
        !$forceRefresh
        && isset($_SESSION['permissionCacheByOrganization'][$organizationId])
        && commonIsCurrentUserPermissionCacheEntryFresh(
            (array)$_SESSION['permissionCacheByOrganization'][$organizationId],
            $organizationId,
            $currentUserId
        )
    ) {
        return $_SESSION['permissionCacheByOrganization'][$organizationId];
    }

    $permissionSet = \dbObject\HolonPermission::buildUserPermissionSetForOrganization($currentUserId, $organizationId);
    if (!isset($_SESSION['permissionCacheByOrganization']) || !is_array($_SESSION['permissionCacheByOrganization'])) {
        $_SESSION['permissionCacheByOrganization'] = [];
    }

    $permissionSet = array_merge($permissionSet, commonBuildCurrentUserPermissionCacheMetadata($organizationId));
    $_SESSION['permissionCacheByOrganization'][$organizationId] = $permissionSet;
    return $permissionSet;
}

function commonCurrentUserHasPermission($permissionKey, $contextHolon = null, $organizationId = null, $forceRefresh = false)
{
    $permissionKey = trim((string)$permissionKey);
    if ($permissionKey === '') {
        return false;
    }

    $currentUserId = (int)commonGetCurrentUserId();
    if ($currentUserId <= 0) {
        return false;
    }

    $organizationId = $organizationId !== null
        ? (int)$organizationId
        : (int)($_SESSION['currentOrganization'] ?? 0);
    if ($organizationId <= 0) {
        return false;
    }

    if (commonUserHasAdminOverride($currentUserId, $organizationId)) {
        return true;
    }

    $permissionSet = commonGetCurrentUserOrganizationPermissionSet($organizationId, $forceRefresh);
    if (empty($permissionSet['definedPermissionKeys'][$permissionKey])) {
        $fallback = \dbObject\Permission::getUnconfiguredFallbackPermissionKey($permissionKey);
        if ($fallback !== null) {
            return commonCurrentUserHasPermission($fallback, $contextHolon, $organizationId);
        }
        if (\dbObject\Permission::requiresExplicitAssignment($permissionKey)) {
            return false;
        }
        // An unconfigured permission is open to organization members.
        return commonUserHasOrganizationMembership($currentUserId, $organizationId);
    }

    $scope = $permissionSet['permissions'][$permissionKey] ?? null;
    if (!is_array($scope)) {
        return false;
    }

    if (!empty($scope['organization'])) {
        return true;
    }

    if ($contextHolon === null) {
        return false;
    }

    $holon = null;
    if (is_object($contextHolon) && $contextHolon instanceof \dbObject\Holon) {
        $holon = $contextHolon;
    } else {
        $holonId = is_object($contextHolon) && method_exists($contextHolon, 'getId')
            ? (int)$contextHolon->getId()
            : (int)$contextHolon;

        if ($holonId <= 0) {
            return false;
        }

        $holon = new \dbObject\Holon();
        if (!$holon->load($holonId)) {
            return false;
        }
    }

    $contextHolonId = (int)$holon->getId();
    if ($contextHolonId <= 0) {
        return false;
    }

    $contextOrganizationId = (int)$holon->get('IDorganization');
    if ($contextOrganizationId <= 0) {
        $rootHolonId = (int)$holon->get('IDholon_org');
        if ($rootHolonId > 0) {
            $rootHolon = new \dbObject\Holon();
            if ($rootHolon->load($rootHolonId)) {
                $contextOrganizationId = (int)$rootHolon->get('IDorganization');
            }
        }
    }

    if ($contextOrganizationId !== $organizationId) {
        return false;
    }

    if (!empty($scope['exact'][$contextHolonId])) {
        return true;
    }

    foreach (array_keys($scope['subtree'] ?? []) as $rootHolonId) {
        if ($holon->isDescendantOf((int)$rootHolonId, true)) {
            return true;
        }
    }

    return false;
}

function commonGetLegacyAuthCookieNames()
{
    $names = ['currentUser', 'currentCode'];
    if (function_exists('appGetCurrentUserCookieName')) {
        $names[] = appGetCurrentUserCookieName(commonGetRequestHost());
    }
    if (function_exists('appGetCurrentCodeCookieName')) {
        $names[] = appGetCurrentCodeCookieName(commonGetRequestHost());
    }

    return array_values(array_unique(array_filter(array_map('trim', $names))));
}

function commonHasLegacyAuthCookies()
{
    foreach (commonGetLegacyAuthCookieNames() as $cookieName) {
        if (array_key_exists($cookieName, $_COOKIE)) {
            return true;
        }
    }

    return false;
}

function commonExpireLegacyAuthCookies()
{
    $expired = false;
    foreach (commonGetLegacyAuthCookieNames() as $cookieName) {
        if (array_key_exists($cookieName, $_COOKIE)) {
            unset($_COOKIE[$cookieName]);
            $expired = true;
        }
        commonExpireCookieValue($cookieName, true);
    }

    return $expired;
}

function commonLogoutUser()
{
    unset($_SESSION['currentUser']);
    unset($_SESSION['auth_security_version'], $_SESSION['auth_delegated_identity'], $_SESSION['common_csrf'], $_SESSION['pending_totp_setup']);
    commonClearCurrentUserAllAdminModes();
    unset($_SESSION['permissionCacheByOrganization']);
    unset($_SESSION['userRef']);
    unset($_SESSION['challenge']);

    commonExpireCookieValue(commonGetRememberCookieName(), true);
    commonExpireLegacyRememberCookie();
    commonExpireLegacyAuthCookies();
}

function commonGetRequestIp()
{
    $remoteAddress = commonNormalizeIpAddress($_SERVER['REMOTE_ADDR'] ?? '');
    if ($remoteAddress === '') {
        return '';
    }

    $trustedProxies = commonGetTrustedProxyRanges();
    if ($trustedProxies === [] || !commonIpMatchesAnyRange($remoteAddress, $trustedProxies)) {
        return $remoteAddress;
    }

    $forwardedAddresses = array_filter(array_map(
        'commonNormalizeIpAddress',
        explode(',', (string)($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''))
    ));
    if ($forwardedAddresses === []) {
        return $remoteAddress;
    }

    $chain = array_merge(array_values($forwardedAddresses), [$remoteAddress]);
    for ($index = count($chain) - 1; $index >= 0; $index--) {
        $candidate = $chain[$index];
        if (!commonIpMatchesAnyRange($candidate, $trustedProxies)) {
            return $candidate;
        }
    }

    return $remoteAddress;
}

function commonNormalizeIpAddress($value)
{
    $value = trim((string)$value);
    if ($value === '' || filter_var($value, FILTER_VALIDATE_IP) === false) {
        return '';
    }

    return substr($value, 0, 45);
}

function commonGetTrustedProxyRanges()
{
    $configured = function_exists('envValue')
        ? (string)envValue('AUTH_TRUSTED_PROXY_IPS', '')
        : (string)(getenv('AUTH_TRUSTED_PROXY_IPS') ?: '');

    return array_values(array_filter(array_map('trim', explode(',', $configured))));
}

function commonIpMatchesAnyRange($ipAddress, array $ranges)
{
    foreach ($ranges as $range) {
        if (commonIpMatchesRange($ipAddress, $range)) {
            return true;
        }
    }

    return false;
}

function commonIpMatchesRange($ipAddress, $range)
{
    $ipAddress = commonNormalizeIpAddress($ipAddress);
    $range = trim((string)$range);
    if ($ipAddress === '' || $range === '') {
        return false;
    }

    if (strpos($range, '/') === false) {
        $rangeAddress = commonNormalizeIpAddress($range);
        return $rangeAddress !== '' && hash_equals($rangeAddress, $ipAddress);
    }

    [$networkAddress, $prefixLength] = array_pad(explode('/', $range, 2), 2, '');
    $networkAddress = commonNormalizeIpAddress($networkAddress);
    if ($networkAddress === '' || !ctype_digit((string)$prefixLength)) {
        return false;
    }

    $ipBinary = @inet_pton($ipAddress);
    $networkBinary = @inet_pton($networkAddress);
    if ($ipBinary === false || $networkBinary === false || strlen($ipBinary) !== strlen($networkBinary)) {
        return false;
    }

    $maximumBits = strlen($ipBinary) * 8;
    $prefixLength = (int)$prefixLength;
    if ($prefixLength < 0 || $prefixLength > $maximumBits) {
        return false;
    }

    $wholeBytes = intdiv($prefixLength, 8);
    $remainingBits = $prefixLength % 8;
    if ($wholeBytes > 0 && substr($ipBinary, 0, $wholeBytes) !== substr($networkBinary, 0, $wholeBytes)) {
        return false;
    }
    if ($remainingBits === 0) {
        return true;
    }

    $mask = (0xff << (8 - $remainingBits)) & 0xff;
    return (ord($ipBinary[$wholeBytes]) & $mask) === (ord($networkBinary[$wholeBytes]) & $mask);
}

function commonAuthReadEnvironmentValue($key, $default = null)
{
    if (function_exists('envValue')) {
        return envValue((string)$key, $default);
    }

    $value = getenv((string)$key);
    return $value === false ? $default : $value;
}

function commonAuthEnvironmentBoolean($key, $default)
{
    $value = commonAuthReadEnvironmentValue($key, $default ? 'true' : 'false');
    if (is_bool($value)) {
        return $value;
    }

    return in_array(strtolower(trim((string)$value)), ['1', 'true', 'yes', 'on'], true);
}

function commonAuthRateLimitsEnabled()
{
    return commonAuthEnvironmentBoolean('AUTH_RATE_LIMITS_ENABLED', true);
}

function commonGetAuthRateLimitPolicy($name)
{
    $policies = [
        'password_account' => ['scope' => 'password_account', 'maximum' => 5, 'window' => 900, 'block' => 900],
        'password_ip' => ['scope' => 'password_ip', 'maximum' => 30, 'window' => 900, 'block' => 900],
        'magic_email_minute' => ['scope' => 'magic_email_minute', 'maximum' => 1, 'window' => 60, 'block' => 60],
        'magic_email_hour' => ['scope' => 'magic_email_hour', 'maximum' => 5, 'window' => 3600, 'block' => 3600],
        'magic_ip_hour' => ['scope' => 'magic_ip_hour', 'maximum' => 30, 'window' => 3600, 'block' => 3600],
        'magic_request_ip' => ['scope' => 'magic_request_ip', 'maximum' => 60, 'window' => 900, 'block' => 900],
        'reset_email_short' => ['scope' => 'reset_email_short', 'maximum' => 1, 'window' => 300, 'block' => 300],
        'reset_email_hour' => ['scope' => 'reset_email_hour', 'maximum' => 3, 'window' => 3600, 'block' => 3600],
        'reset_ip_hour' => ['scope' => 'reset_ip_hour', 'maximum' => 20, 'window' => 3600, 'block' => 3600],
        'otp_account' => ['scope' => 'otp_account', 'maximum' => 10, 'window' => 900, 'block' => 900],
        'otp_ip' => ['scope' => 'otp_ip', 'maximum' => 30, 'window' => 900, 'block' => 900],
    ];

    return $policies[(string)$name] ?? null;
}

function commonGetAuthRateLimitSecret()
{
    $configured = trim((string)commonAuthReadEnvironmentValue('AUTH_RATE_LIMIT_SECRET', ''));
    if ($configured !== '') {
        return $configured;
    }

    return hash('sha256', implode('|', [
        (string)($GLOBALS['dbPassword'] ?? ''),
        (string)($GLOBALS['dbName'] ?? ''),
        (string)($GLOBALS['siteTitle'] ?? ''),
        'auth-rate-limit-fallback',
    ]));
}

function commonAuthHashIdentifier($kind, $value)
{
    $kind = strtolower(trim((string)$kind));
    $value = strtolower(trim((string)$value));
    return hash_hmac('sha256', $kind . "\0" . $value, commonGetAuthRateLimitSecret());
}

function commonAuthRunLimit($policyName, $identityKind, $identityValue, $operation = 'consume')
{
    if (!commonAuthRateLimitsEnabled()) {
        return ['available' => true, 'allowed' => true, 'count' => 0, 'remaining' => PHP_INT_MAX, 'retry_after' => 0];
    }

    static $purgeAttempted = false;
    if (!$purgeAttempted) {
        $purgeAttempted = true;
        if (random_int(1, 200) === 1) {
            \dbObject\AuthRateLimit::purgeStale(30, 1000);
        }
    }

    $policy = commonGetAuthRateLimitPolicy($policyName);
    if (!is_array($policy)) {
        return ['available' => false, 'allowed' => false, 'count' => 0, 'remaining' => 0, 'retry_after' => 60];
    }

    $keyHash = commonAuthHashIdentifier($identityKind, $identityValue);
    if ($operation === 'inspect') {
        return \dbObject\AuthRateLimit::inspect($policy['scope'], $keyHash, $policy['window']);
    }
    if ($operation === 'failure') {
        return \dbObject\AuthRateLimit::recordFailure(
            $policy['scope'],
            $keyHash,
            $policy['maximum'],
            $policy['window'],
            $policy['block']
        );
    }

    return \dbObject\AuthRateLimit::consume(
        $policy['scope'],
        $keyHash,
        $policy['maximum'],
        $policy['window'],
        $policy['block']
    );
}

function commonAuthRunLimits(array $limits, $operation = 'consume')
{
    $combined = ['available' => true, 'allowed' => true, 'retry_after' => 0];
    foreach ($limits as $limit) {
        $result = commonAuthRunLimit(
            $limit['policy'] ?? '',
            $limit['kind'] ?? '',
            $limit['value'] ?? '',
            $operation
        );
        if (empty($result['available'])) {
            $combined['available'] = false;
            $combined['allowed'] = false;
        } elseif (empty($result['allowed'])) {
            $combined['allowed'] = false;
        }
        $combined['retry_after'] = max((int)$combined['retry_after'], (int)($result['retry_after'] ?? 0));
        if (empty($combined['available']) || empty($combined['allowed'])) {
            break;
        }
    }

    return $combined;
}

function commonAuthClearLimit($policyName, $identityKind, $identityValue)
{
    if (!commonAuthRateLimitsEnabled()) {
        return true;
    }

    $policy = commonGetAuthRateLimitPolicy($policyName);
    if (!is_array($policy)) {
        return false;
    }

    return \dbObject\AuthRateLimit::clearBucket(
        $policy['scope'],
        commonAuthHashIdentifier($identityKind, $identityValue)
    );
}

function commonAuthEmailDeliveryLimits($flow, $email, $operation = 'consume')
{
    $email = strtolower(trim((string)$email));
    $ipAddress = commonGetRequestIp();
    if ($flow === 'reset') {
        $limits = [
            ['policy' => 'reset_ip_hour', 'kind' => 'ip', 'value' => $ipAddress],
            ['policy' => 'reset_email_short', 'kind' => 'email', 'value' => $email],
            ['policy' => 'reset_email_hour', 'kind' => 'email', 'value' => $email],
        ];
    } else {
        $limits = [
            ['policy' => 'magic_request_ip', 'kind' => 'ip', 'value' => $ipAddress],
            ['policy' => 'magic_ip_hour', 'kind' => 'ip', 'value' => $ipAddress],
            ['policy' => 'magic_email_minute', 'kind' => 'email', 'value' => $email],
            ['policy' => 'magic_email_hour', 'kind' => 'email', 'value' => $email],
        ];
    }
    if (!commonAuthRateLimitsEnabled()) {
        return ['available' => true, 'allowed' => true, 'retry_after' => 0];
    }
    $buckets = [];
    foreach ($limits as $limit) {
        $policy = commonGetAuthRateLimitPolicy($limit['policy']);
        $buckets[] = $policy + ['key_hash' => commonAuthHashIdentifier($limit['kind'], $limit['value'])];
    }
    return \dbObject\AuthRateLimit::consumeBuckets($buckets, $operation === 'inspect');
}

function commonAuthRateLimitFeedback(array $result, array $lang, array $sourceLang): array
{
    $seconds = max(1, (int)($result['retry_after'] ?? 60));
    $minutes = (int)ceil($seconds / 60);
    $key = $seconds < 60
        ? ($seconds === 1 ? 'auth.error.rate_limited_one_second' : 'auth.error.rate_limited_seconds')
        : ($minutes === 1 ? 'auth.error.rate_limited_one_minute' : 'auth.error.rate_limited_minutes');
    return [
        'error' => 'rate_limited',
        'retry_after' => $seconds,
        'message' => commonAuthT($key, ['seconds' => $seconds, 'minutes' => $minutes], $lang, $sourceLang),
    ];
}

function commonAuthSetLimitHttpResponse(array $result)
{
    $storageAvailable = !empty($result['available']);
    http_response_code($storageAvailable ? 429 : 503);
    $retryAfter = max(1, (int)($result['retry_after'] ?? 60));
    header('Retry-After: ' . $retryAfter);
}

function commonAuthGetSecurityAlertRecipient()
{
    $configured = trim((string)commonAuthReadEnvironmentValue('AUTH_SECURITY_ALERT_EMAIL', ''));
    if ($configured === '') {
        $configured = trim((string)($GLOBALS['mailUser'] ?? ''));
    }

    return filter_var($configured, FILTER_VALIDATE_EMAIL) ? $configured : '';
}

function commonAuthSecurityAlertsEnabled()
{
    return commonAuthEnvironmentBoolean('AUTH_SECURITY_ALERT_ENABLED', true)
        && commonAuthGetSecurityAlertRecipient() !== ''
        && function_exists('myHTMLMail');
}

function commonAuthGetSecurityAlertCooldownSeconds()
{
    $configured = (int)commonAuthReadEnvironmentValue('AUTH_SECURITY_ALERT_COOLDOWN_SECONDS', 3600);
    return max(300, min(86400, $configured));
}

function commonAuthAcquireSecurityAlertSlot($eventKey)
{
    $eventKey = preg_replace('/[^a-z0-9_.-]+/i', '_', (string)$eventKey);
    if ($eventKey === '') {
        return false;
    }

    $path = commonRuntimeLogPath('auth/security-alert-throttle.json');
    $directory = dirname($path);
    if (!is_dir($directory) && !@mkdir($directory, 0770, true) && !is_dir($directory)) {
        return false;
    }

    $handle = @fopen($path, 'c+');
    if ($handle === false) {
        return false;
    }

    try {
        if (!flock($handle, LOCK_EX)) {
            return false;
        }

        $content = stream_get_contents($handle);
        $state = json_decode(is_string($content) ? $content : '', true);
        $state = is_array($state) ? $state : [];
        $now = time();
        $cooldown = commonAuthGetSecurityAlertCooldownSeconds();
        $lastSentAt = (int)($state[$eventKey] ?? 0);
        if ($lastSentAt > 0 && ($now - $lastSentAt) < $cooldown) {
            return false;
        }

        foreach ($state as $key => $sentAt) {
            if (!is_string($key) || (int)$sentAt < ($now - 172800)) {
                unset($state[$key]);
            }
        }
        $state[$eventKey] = $now;

        rewind($handle);
        if (!ftruncate($handle, 0)) {
            return false;
        }
        $encoded = json_encode($state, JSON_UNESCAPED_SLASHES);
        if (!is_string($encoded) || fwrite($handle, $encoded) === false) {
            return false;
        }

        return fflush($handle);
    } finally {
        flock($handle, LOCK_UN);
        fclose($handle);
    }
}

function commonAuthSendSecurityAlert(array $payload)
{
    if (!commonAuthSecurityAlertsEnabled()) {
        return false;
    }

    $eventKey = implode('.', [
        (string)($payload['event'] ?? 'authentication'),
        (string)($payload['outcome'] ?? 'rate_limited'),
        (string)($payload['scope'] ?? 'all'),
    ]);
    if (!commonAuthAcquireSecurityAlertSlot($eventKey)) {
        return false;
    }

    $recipient = commonAuthGetSecurityAlertRecipient();
    $siteTitle = trim((string)($GLOBALS['siteTitle'] ?? 'Site'));
    $fromAddress = trim((string)($GLOBALS['mailUser'] ?? ''));
    if (!filter_var($fromAddress, FILTER_VALIDATE_EMAIL)) {
        $fromAddress = $recipient;
    }

    $fields = [
        'Heure' => (string)($payload['time'] ?? ''),
        'Evenement' => (string)($payload['event'] ?? ''),
        'Resultat' => (string)($payload['outcome'] ?? ''),
        'Portee' => (string)($payload['scope'] ?? 'all'),
        'Attente (s)' => (string)($payload['retry_after'] ?? ''),
        'Empreinte IP' => (string)($payload['ip_hash'] ?? ''),
        'Empreinte compte' => (string)($payload['account_hash'] ?? ''),
        'Utilisateur' => (string)($payload['user_id'] ?? ''),
    ];
    $rows = '';
    foreach ($fields as $label => $value) {
        if ($value === '') {
            continue;
        }
        $rows .= '<tr><th style="text-align:left;padding:4px 10px 4px 0;">'
            . htmlspecialchars($label, ENT_QUOTES, 'UTF-8')
            . '</th><td style="padding:4px 0;word-break:break-all;">'
            . htmlspecialchars($value, ENT_QUOTES, 'UTF-8')
            . '</td></tr>';
    }

    $subject = '[' . $siteTitle . '] Limite de sécurité atteinte';
    $body = '<p>Une limite de protection des connexions a été atteinte.</p>'
        . '<table>' . $rows . '</table>'
        . '<p>Consultez le journal privé <code>../log/auth/authentication.jsonl</code> si une investigation est nécessaire.</p>';
    $sent = myHTMLMail([$fromAddress, $siteTitle], $recipient, $subject, $body);
    if (!$sent) {
        error_log('Unable to send authentication security alert.');
    }

    return $sent;
}

function commonAuthSecurityLog($event, $outcome, array $context = [])
{
    if (!commonAuthEnvironmentBoolean('AUTH_SECURITY_LOG_ENABLED', true)) {
        return true;
    }

    $email = strtolower(trim((string)($context['email'] ?? '')));
    unset($context['email']);
    $payload = [
        'time' => date('c'),
        'event' => preg_replace('/[^a-z0-9_.-]+/i', '_', (string)$event),
        'outcome' => preg_replace('/[^a-z0-9_.-]+/i', '_', (string)$outcome),
        'ip_hash' => commonAuthHashIdentifier('ip', commonGetRequestIp()),
    ];
    if ($email !== '') {
        $payload['account_hash'] = commonAuthHashIdentifier('email', $email);
    }

    foreach (['user_id', 'target_user_id', 'organization_id', 'reason', 'scope', 'retry_after', 'legacy'] as $key) {
        if (array_key_exists($key, $context)) {
            $payload[$key] = $context[$key];
        }
    }

    $logPath = commonRuntimeLogPath('auth/authentication.jsonl');
    $logDirectory = dirname($logPath);
    if (!is_dir($logDirectory) && !@mkdir($logDirectory, 0770, true) && !is_dir($logDirectory)) {
        error_log('Unable to create authentication log directory.');
        return false;
    }

    $line = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($line) || $line === '') {
        return false;
    }

    $written = file_put_contents($logPath, $line . PHP_EOL, FILE_APPEND | LOCK_EX) !== false;
    if ($payload['outcome'] === 'rate_limited') {
        commonAuthSendSecurityAlert($payload);
    }

    return $written;
}

function commonNormalizeLoginCode($code)
{
    $code = strtoupper(trim((string)$code));
    return preg_replace('/[^A-Z0-9]/', '', $code);
}

function commonHashUserPassword($password)
{
    return password_hash((string)$password, PASSWORD_DEFAULT);
}

function commonGetPasswordPolicyMinLength()
{
    return 12;
}

function commonGetPasswordPolicyRequiredRuleKeys()
{
    return array('length', 'lower', 'upper', 'digit', 'special');
}

function commonEvaluatePasswordComplexity($password, $email = '', $minLength = null)
{
    $password = (string)$password;
    $email = trim(strtolower((string)$email));
    $emailLocalPart = '';
    $minLength = is_numeric($minLength) && (int)$minLength > 0
        ? (int)$minLength
        : commonGetPasswordPolicyMinLength();

    if ($email !== '' && strpos($email, '@') !== false) {
        $emailParts = explode('@', $email, 2);
        $emailLocalPart = trim((string)($emailParts[0] ?? ''));
    }

    $rules = [
        'length' => strlen($password) >= $minLength,
        'lower' => preg_match('/[a-z]/', $password) === 1,
        'upper' => preg_match('/[A-Z]/', $password) === 1,
        'digit' => preg_match('/\d/', $password) === 1,
        'special' => preg_match('/[^a-zA-Z0-9]/', $password) === 1,
        'email' => $emailLocalPart === '' || strlen($emailLocalPart) < 4 || stripos($password, $emailLocalPart) === false,
    ];

    $requiredRuleKeys = commonGetPasswordPolicyRequiredRuleKeys();
    $valid = true;
    foreach ($requiredRuleKeys as $requiredRuleKey) {
        if (empty($rules[$requiredRuleKey])) {
            $valid = false;
            break;
        }
    }

    return [
        'rules' => $rules,
        'valid' => $valid,
        'minLength' => $minLength,
        'requiredRuleKeys' => $requiredRuleKeys,
    ];
}

function commonGetPasswordPolicyValidationMessage($minLength = null)
{
    $minLength = is_numeric($minLength) && (int)$minLength > 0
        ? (int)$minLength
        : commonGetPasswordPolicyMinLength();

    return commonAccountUiT('copy.le_mot_de_passe_doit_faire_au_moins_minlength_caracteres_et_contenir_u', ['minLength' => $minLength]);
}

function commonUserHasPasswordHash($hash)
{
    return trim((string)$hash) !== '';
}

function commonUserAllowsPasswordLogin($user)
{
    if (!is_object($user) || !method_exists($user, 'get')) {
        return false;
    }

    if (method_exists($user, 'allowsPasswordLogin')) {
        return (bool)$user->allowsPasswordLogin();
    }

    return commonUserHasPasswordHash((string)$user->get('password'))
        && (bool)$user->get('allow_password_login');
}

function commonVerifyUserPassword($password, $hash)
{
    $password = (string)$password;
    $hash = (string)$hash;

    if ($password === '' || $hash === '') {
        return false;
    }

    return password_verify($password, $hash);
}

function commonValidateUserPasswordUpdate($currentHash, $currentPassword, $newPassword, $newPasswordConfirm, $email = '')
{
    $currentHash = (string)$currentHash;
    $currentPassword = (string)$currentPassword;
    $newPassword = (string)$newPassword;
    $newPasswordConfirm = (string)$newPasswordConfirm;
    $email = (string)$email;
    $hasExistingPassword = commonUserHasPasswordHash($currentHash);
    $wantsPasswordChange = $currentPassword !== '' || $newPassword !== '' || $newPasswordConfirm !== '';

    if (!$wantsPasswordChange) {
        return array(
            'status' => true,
            'shouldUpdate' => false,
            'message' => '',
        );
    }

    if ($hasExistingPassword && $currentPassword === '') {
        return array(
            'status' => false,
            'shouldUpdate' => false,
            'message' => 'Veuillez saisir votre ancien mot de passe.',
        );
    }

    if ($hasExistingPassword && !commonVerifyUserPassword($currentPassword, $currentHash)) {
        return array(
            'status' => false,
            'shouldUpdate' => false,
            'message' => 'Ancien mot de passe invalide.',
        );
    }

    if ($newPassword === '' || $newPasswordConfirm === '') {
        return array(
            'status' => false,
            'shouldUpdate' => false,
            'message' => 'Veuillez saisir le nouveau mot de passe deux fois.',
        );
    }

    $passwordComplexity = commonEvaluatePasswordComplexity($newPassword, $email);
    if (empty($passwordComplexity['valid'])) {
        return array(
            'status' => false,
            'shouldUpdate' => false,
            'message' => commonGetPasswordPolicyValidationMessage($passwordComplexity['minLength'] ?? null),
        );
    }

    if ($newPassword !== $newPasswordConfirm) {
        return array(
            'status' => false,
            'shouldUpdate' => false,
            'message' => 'Les deux nouveaux mots de passe ne correspondent pas.',
        );
    }

    return array(
        'status' => true,
        'shouldUpdate' => true,
        'message' => '',
    );
}

function commonGenerateLoginCode($length = 6)
{
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $maxIndex = strlen($alphabet) - 1;
    $code = '';

    for ($i = 0; $i < $length; $i++) {
        $code .= $alphabet[random_int(0, $maxIndex)];
    }

    return $code;
}

function commonStorePendingLoginToken($token)
{
    if ($token === null || $token === '') {
        unset($_SESSION['pending_login_token']);
        return;
    }

    $_SESSION['pending_login_token'] = (string)$token;
}

function commonGetLoginDeviceCookieName(int $userId): string
{
    return preg_replace('/^remember_token/', 'login_device', commonGetRememberCookieName()) . '_' . $userId;
}

function commonNotifyInteractiveLogin(int $userId, string $ipAddress): void
{
    // Notification/recognition failures must not invalidate an authenticated session.
    try {
        $cookieName = commonGetLoginDeviceCookieName($userId);
        $device = \dbObject\UserLoginDevice::recordLogin($userId, (string)($_COOKIE[$cookieName] ?? ''));
        commonSetCookieValue($cookieName, $device['token'], time() + \dbObject\UserLoginDevice::lifetimeSeconds(), true);
        $_COOKIE[$cookieName] = $device['token'];
        $known = $device['known'];
    } catch (\Throwable $error) {
        $known = false;
        error_log('Login device recognition failed: ' . $error->getMessage());
    }
    try {
        require_once __DIR__ . '/notification_center.php';
        $titleKey = $known ? 'notification.login.known' : 'notification.login.new';
        $body = notificationCenterT('notification.login.body', [
            'date' => (new \DateTimeImmutable('now', new \DateTimeZone('Europe/Zurich')))->format('d.m.Y H:i:s'),
            'ip' => $ipAddress,
            'browser' => mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 250, 'UTF-8'),
        ]);
        notificationCenterCreateForUsers(0, $known ? 'user_login_known_device' : 'user_login_new_device', [$userId],
            'user-login:' . bin2hex(random_bytes(16)), notificationCenterT($titleKey), $body, '/omo/#parameters');
    } catch (\Throwable $error) {
        error_log('Login notification failed: ' . $error->getMessage());
    }
}

function commonCompleteInteractiveLogin($userId, $remember, $ipAddress)
{
    $userId = (int)$userId;
    if ($userId <= 0) {
        return false;
    }

    $authenticatedUser = new \dbObject\User();
    if (!$authenticatedUser->load($userId, true) || !$authenticatedUser->activateForVerifiedLogin()) return false;
    if ((int)$remember > 0) {
        $rememberToken = bin2hex(random_bytes(32));
        $ua = (string)($_SERVER['HTTP_USER_AGENT'] ?? '');
        $browser = strpos($ua, 'Chrome') !== false ? 'Chrome' : (strpos($ua, 'Firefox') !== false ? 'Firefox' : (strpos($ua, 'Safari') !== false ? 'Safari' : 'Unknown'));
        $os = strpos($ua, 'Windows') !== false ? 'Windows' : (strpos($ua, 'Mac') !== false ? 'MacOS' : (strpos($ua, 'Linux') !== false ? 'Linux' : (strpos($ua, 'Android') !== false ? 'Android' : (strpos($ua, 'iPhone') !== false ? 'iOS' : 'Unknown'))));
        \dbObject\UserRemember::issue($userId, $rememberToken, $ipAddress, $ua, $browser, $os);
        commonSetCookieValue(commonGetRememberCookieName(), $rememberToken, time() + commonGetRememberDurationSeconds(), true);
        commonExpireLegacyRememberCookie();
    }

    commonUpdateGlobalLastConnection($userId, true);
    commonExpireLegacyAuthCookies();
    session_regenerate_id(true);
    $_SESSION['currentUser'] = $userId;
    $_SESSION['auth_security_version'] = (int)$authenticatedUser->get('security_version');
    unset($_SESSION['auth_delegated_identity']);
    commonClearCurrentUserAllAdminModes();
    unset($_SESSION['permissionCacheByOrganization']);
    commonStorePendingLoginToken(null);
    commonNotifyInteractiveLogin($userId, (string)$ipAddress);
    return true;
}

function commonBeginTotpLogin($user, $ipAddress, $remember, $loginToken = null)
{
    if (!commonUserHasTotpEnabled($user)) {
        return ['status' => true];
    }

    if (commonUserGetTotpSecret($user) === null) {
        return ['status' => false, 'error' => 'mfa_unavailable'];
    }

    if ($loginToken instanceof \dbObject\UserLoginToken) {
        $result = $loginToken->beginMfaVerification();
        if (!is_array($result) || empty($result['status'])) {
            return ['status' => false, 'error' => 'mfa_unavailable'];
        }
    } else {
        $loginToken = \dbObject\UserLoginToken::issueMfaPending((int)$user->getId(), $ipAddress, $remember);
        if (!$loginToken) {
            return ['status' => false, 'error' => 'mfa_unavailable'];
        }
    }

    return ['status' => false, 'error' => 'mfa_required', 'mfa_token' => (string)$loginToken->get('token')];
}

function commonStripLoginFeedbackParams($path, $fallback = '/')
{
    $normalized = commonNormalizeLocalPath($path, $fallback);
    $parsedPath = parse_url($normalized, PHP_URL_PATH);
    $query = parse_url($normalized, PHP_URL_QUERY);
    $fragment = parse_url($normalized, PHP_URL_FRAGMENT);

    $params = [];
    if (is_string($query) && $query !== '') {
        parse_str($query, $params);
    }

    unset(
        $params['login_error'],
        $params['login_message'],
        $params['login_status_type'],
        $params['login_token'],
        $params['login_mfa_token'],
        $params['login_remaining_attempts']
    );

    $rebuilt = is_string($parsedPath) && $parsedPath !== '' ? $parsedPath : $fallback;
    if ($params !== []) {
        $rebuilt .= '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }
    if (is_string($fragment) && $fragment !== '') {
        $rebuilt .= '#' . $fragment;
    }

    return $rebuilt;
}

function commonBuildLoginFeedbackUrl($returnTo, array $params = [])
{
    $base = commonStripLoginFeedbackParams($returnTo, '/');
    $path = parse_url($base, PHP_URL_PATH);
    $query = parse_url($base, PHP_URL_QUERY);
    $fragment = parse_url($base, PHP_URL_FRAGMENT);

    $merged = [];
    if (is_string($query) && $query !== '') {
        parse_str($query, $merged);
    }

    foreach ($params as $key => $value) {
        if ($value === null || $value === '') {
            continue;
        }
        $merged[(string)$key] = (string)$value;
    }

    $rebuilt = is_string($path) && $path !== '' ? $path : '/';
    if ($merged !== []) {
        $rebuilt .= '?' . http_build_query($merged, '', '&', PHP_QUERY_RFC3986);
    }
    if (is_string($fragment) && $fragment !== '') {
        $rebuilt .= '#' . $fragment;
    }

    return $rebuilt;
}

function commonIsAjaxJsonRequest()
{
    $requestedWith = strtolower((string)($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''));
    if ($requestedWith === 'xmlhttprequest') {
        return true;
    }

    $accept = strtolower((string)($_SERVER['HTTP_ACCEPT'] ?? ''));
    return strpos($accept, 'application/json') !== false;
}

function commonSendLoginCode($userId, $email, array $organizationContext, $remember, $returnTo, $verifyPath = '/common/login_verify.php')
{
    $loginUser = new \dbObject\User();
    if (!$loginUser->load((int)$userId) || $loginUser->isRoleplayCharacter()) { return false; }
    $sourceLang = commonGetAuthPhpSourceLang();
    $lang = commonAuthLoadBundle('common_auth_page', $sourceLang);
    $requestToken = bin2hex(random_bytes(32));
    $loginCode = commonGenerateLoginCode(6);
    $codeHash = password_hash(commonNormalizeLoginCode($loginCode), PASSWORD_DEFAULT);
    $requestIp = commonGetRequestIp();
    $loginToken = \dbObject\UserLoginToken::issue($userId, $requestToken, $codeHash, $requestIp, $remember);

    if (!$loginToken) {
        return false;
    }

    $returnTo = commonNormalizeLocalPath($returnTo, '/');
    $verifyPath = commonNormalizeLocalPath($verifyPath, '/common/login_verify.php');
    $querySeparator = strpos($verifyPath, '?') === false ? '?' : '&';
    $link = commonSecurityUrl($verifyPath . $querySeparator . "token=" . urlencode($requestToken) . "&code=" . urlencode($loginCode) . "&return_to=" . urlencode($returnTo));

    $codeLabel = commonAuthT('auth.email.subject', [], $lang, $sourceLang);
    $subject = $codeLabel . ' : ' . $loginCode;
    // Keep the code contiguous and explicitly labelled in both MIME alternatives.
    $plainTextMessage = $codeLabel . ' : ' . $loginCode . "\n\n"
        . ($organizationContext['name'] ?: ($_SERVER['HTTP_HOST'] ?? 'Organisation')) . "\n\n"
        . commonAuthT('auth.email.body.enter_code', [], $lang, $sourceLang) . "\n"
        . commonAuthT('auth.email.body.validity_notice', [], $lang, $sourceLang) . "\n\n"
        . commonAuthT('auth.email.body.open_link', [], $lang, $sourceLang) . "\n"
        . $link . "\n\n"
        . commonAuthT('auth.email.body.network_notice', [], $lang, $sourceLang);
    $orgName = htmlspecialchars($organizationContext['name'] ?: ($_SERVER['HTTP_HOST'] ?? 'Organisation'));
    $color = htmlspecialchars(commonGetOrganizationAccentColor($organizationContext, '#004663'));
    $logo = commonBuildAbsoluteAssetUrl($organizationContext['logo'] ?? '');
    $banner = commonBuildAbsoluteAssetUrl($organizationContext['banner'] ?? '');

    $message = "
<html>
<body style='margin:0; font-family:Arial, sans-serif; background:#f5f5f5;'>
<table width='100%' cellpadding='0' cellspacing='0'>
<tr>
<td align='center'>
<table width='600' cellpadding='0' cellspacing='0' style='background:white; border-radius:var(--radius-md); overflow:hidden;'>
<tr>
<td style='background:$color; text-align:center; padding:30px 20px; position:relative;'>
    " . ($banner ? "<div style='background:url($banner) center/cover; opacity:0.3; position:absolute; inset:0;'></div>" : "") . "
    <div style='position:relative;'>
        " . ($logo ? "
        <div style='width:80px;height:80px;border-radius:50%;background:white;margin:0 auto 10px;padding:5px;'>
            <img src='$logo' style='width:100%;height:100%;object-fit:cover;border-radius:50%;'>
        </div>
        " : "") . "
        <h2 style='color:white; margin:0;'>$orgName</h2>
    </div>
</td>
</tr>
<tr>
<td style='padding:30px; text-align:center;'>
    <h3 style='margin-top:0;'>" . htmlspecialchars(commonAuthT('auth.email.body.connection_heading', [], $lang, $sourceLang)) . "</h3>
    <p style='color:#555;'>" . htmlspecialchars(commonAuthT('auth.email.body.enter_code', [], $lang, $sourceLang)) . "</p>
    <div style='display:inline-block;padding:16px 22px;background:#f3f4f6;border-radius:var(--radius-md);border:1px solid #e5e7eb;font:700 32px/1.2 Consolas, Monaco, monospace;letter-spacing:0.22em;color:#111827;margin-top:10px;'>
        $loginCode
    </div>
    <p style='margin:22px 0 0; color:#555;'>" . htmlspecialchars(commonAuthT('auth.email.body.open_link', [], $lang, $sourceLang)) . "</p>
    <p style='margin:14px 0 0;'>
        <a href='$link' style='display:inline-block;padding:12px 20px;background:$color;color:white;text-decoration:none;border-radius:999px;font-weight:bold;'>
            " . htmlspecialchars(commonAuthT('auth.email.body.continue_button', [], $lang, $sourceLang)) . "
        </a>
    </p>
    <p style='margin-top:12px; font-size:12px; word-break:break-all; color:#666;'><a href='$link' style='color:#2563eb; text-decoration:underline;'>$link</a></p>
    <p style='margin-top:20px; font-size:12px; color:#888;'>" . htmlspecialchars(commonAuthT('auth.email.body.validity_notice', [], $lang, $sourceLang)) . "</p>
    <p style='margin-top:12px; font-size:12px; color:#999;'>" . htmlspecialchars(commonAuthT('auth.email.body.network_notice', [], $lang, $sourceLang)) . "</p>
</td>
</tr>
</table>
</td>
</tr>
</table>
</body>
</html>
";

    $fromAddress = trim((string)($GLOBALS['mailUser'] ?? ''));
    if ($fromAddress === '') {
        $host = preg_replace('/:\d+$/', '', commonGetRootHost() ?: 'localhost');
        $fromAddress = 'noreply@' . ($host !== '' ? $host : 'localhost');
    }

    $fromName = (string)($organizationContext['name'] ?: commonAuthT('auth.email.body.from_name_fallback', [], $lang, $sourceLang));

    commonStorePendingLoginToken($requestToken);

    if (!myHTMLMail([$fromAddress, $fromName], $email, $subject, $message, plainTextBody: $plainTextMessage)) {
        $response = [
            'request_token' => $requestToken,
            'return_to' => $returnTo,
            'delivery_failed' => true,
        ];
        if (function_exists('appShouldExposeDevDiagnostics') && appShouldExposeDevDiagnostics()) {
            $response['mail_error'] = function_exists('appGetLastMailError') ? appGetLastMailError() : '';
        }
        return $response;
    }

    return [
        'request_token' => $requestToken,
        'return_to' => $returnTo,
    ];
}

function commonIssueUserPasswordResetCode(\dbObject\User $user)
{
    return $user->issuePasswordResetCode();
}

function commonBuildPasswordResetUrl($code)
{
    return commonSecurityUrl('/common/password_reset.php?code=' . rawurlencode(trim((string)$code)));
}

function commonSendPasswordResetEmail(\dbObject\User $user, array $organizationContext)
{
    $email = trim((string)$user->get('email'));
    if ($user->isRoleplayCharacter() || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'status' => false,
            'error' => 'invalid_email',
        ];
    }

    $resetCode = commonIssueUserPasswordResetCode($user);
    if ($resetCode === '') {
        return [
            'status' => false,
            'error' => 'save_failed',
        ];
    }

    $sourceLang = commonGetAuthPhpSourceLang();
    $lang = commonAuthLoadBundle('common_auth_page', $sourceLang);
    $link = commonBuildPasswordResetUrl($resetCode);
    $subject = commonAuthT('auth.email.reset.subject', [], $lang, $sourceLang);
    $orgName = htmlspecialchars($organizationContext['name'] ?: ($_SERVER['HTTP_HOST'] ?? 'Organisation'));
    $color = htmlspecialchars(commonGetOrganizationAccentColor($organizationContext, '#004663'));
    $logo = commonBuildAbsoluteAssetUrl($organizationContext['logo'] ?? '');
    $banner = commonBuildAbsoluteAssetUrl($organizationContext['banner'] ?? '');

    $message = "
<html>
<body style='margin:0; font-family:Arial, sans-serif; background:#f5f5f5;'>
<table width='100%' cellpadding='0' cellspacing='0'>
<tr>
<td align='center'>
<table width='600' cellpadding='0' cellspacing='0' style='background:white; border-radius:var(--radius-md); overflow:hidden;'>
<tr>
<td style='background:$color; text-align:center; padding:30px 20px; position:relative;'>
    " . ($banner ? "<div style='background:url($banner) center/cover; opacity:0.3; position:absolute; inset:0;'></div>" : "") . "
    <div style='position:relative;'>
        " . ($logo ? "
        <div style='width:80px;height:80px;border-radius:50%;background:white;margin:0 auto 10px;padding:5px;'>
            <img src='$logo' style='width:100%;height:100%;object-fit:cover;border-radius:50%;'>
        </div>
        " : "") . "
        <h2 style='color:white; margin:0;'>$orgName</h2>
    </div>
</td>
</tr>
<tr>
<td style='padding:30px; text-align:center;'>
    <h3 style='margin-top:0;'>" . htmlspecialchars(commonAuthT('auth.email.reset.body.heading', [], $lang, $sourceLang)) . "</h3>
    <p style='color:#555; line-height:1.6;'>" . htmlspecialchars(commonAuthT('auth.email.reset.body.copy', [], $lang, $sourceLang)) . "</p>
    <p style='margin:22px 0 0;'>
        <a href='$link' style='display:inline-block;padding:12px 20px;background:$color;color:white;text-decoration:none;border-radius:999px;font-weight:bold;'>
            " . htmlspecialchars(commonAuthT('auth.email.reset.body.button', [], $lang, $sourceLang)) . "
        </a>
    </p>
    <p style='margin-top:12px; font-size:12px; word-break:break-all; color:#666;'><a href='$link' style='color:#2563eb; text-decoration:underline;'>$link</a></p>
    <p style='margin-top:20px; font-size:12px; color:#888;'>" . htmlspecialchars(commonAuthT('auth.email.reset.body.validity_notice', [], $lang, $sourceLang)) . "</p>
    <p style='margin-top:12px; font-size:12px; color:#999;'>" . htmlspecialchars(commonAuthT('auth.email.reset.body.ignore_notice', [], $lang, $sourceLang)) . "</p>
</td>
</tr>
</table>
</td>
</tr>
</table>
</body>
</html>
";

    $fromAddress = trim((string)($GLOBALS['mailUser'] ?? ''));
    if ($fromAddress === '') {
        $host = preg_replace('/:\d+$/', '', commonGetRootHost() ?: 'localhost');
        $fromAddress = 'noreply@' . ($host !== '' ? $host : 'localhost');
    }

    $fromName = (string)($organizationContext['name'] ?: commonAuthT('auth.email.body.from_name_fallback', [], $lang, $sourceLang));

    if (!myHTMLMail([$fromAddress, $fromName], $email, $subject, $message)) {
        $response = [
            'status' => false,
            'error' => 'send_failed',
        ];
        if (function_exists('appShouldExposeDevDiagnostics') && appShouldExposeDevDiagnostics()) {
            $response['mail_error'] = function_exists('appGetLastMailError') ? appGetLastMailError() : '';
        }
        return $response;
    }

    return [
        'status' => true,
        'link' => $link,
    ];
}

function commonAuthRequireMailConfiguration(array $lang, array $sourceLang): void
{
    try {
        commonSecurityBaseUrl();
    } catch (\RuntimeException $error) {
        error_log('[auth mail configuration] ' . $error->getMessage());
        http_response_code(503);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'error' => 'mail_configuration',
            'message' => commonAuthT('auth.error.mail_configuration', [], $lang, $sourceLang),
        ]);
        exit;
    }
}

function commonHandleMagicLoginSend($defaultReturnTo = '/')
{
    header('Content-Type: application/json; charset=UTF-8');

    $sourceLang = commonGetAuthPhpSourceLang();
    $lang = commonAuthLoadBundle('common_auth_page', $sourceLang);
    $organizationContext = commonResolveOrganizationContext(1);
    $email = trim((string)($_POST['email'] ?? ''));
    $answer = $_POST['answer'] ?? null;
    $remember = isset($_POST['remember']) ? (int)$_POST['remember'] : 0;
    $returnTo = commonNormalizeLocalPath($_POST['return_to'] ?? $defaultReturnTo, $defaultReturnTo);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['error' => 'email']);
        exit;
    }

    commonAuthRequireMailConfiguration($lang, $sourceLang);
    $requestLimit = commonAuthEmailDeliveryLimits('magic', $email, 'inspect');
    if (empty($requestLimit['available']) || empty($requestLimit['allowed'])) {
        commonAuthSetLimitHttpResponse($requestLimit);
        commonAuthSecurityLog('magic_login_request', 'rate_limited', [
            'email' => $email,
            'retry_after' => (int)($requestLimit['retry_after'] ?? 60),
        ]);
        echo json_encode(commonAuthRateLimitFeedback($requestLimit, $lang, $sourceLang));
        exit;
    }

    $user = new \dbObject\User();
    if ($user->load(['email', $email])) {
        $deliveryLimit = commonAuthEmailDeliveryLimits('magic', $email);
        if (empty($deliveryLimit['available']) || empty($deliveryLimit['allowed'])) {
            commonAuthSetLimitHttpResponse($deliveryLimit);
            commonAuthSecurityLog('magic_login_email', 'rate_limited', [
                'email' => $email,
                'user_id' => (int)$user->getId(),
                'retry_after' => (int)($deliveryLimit['retry_after'] ?? 60),
            ]);
            echo json_encode(commonAuthRateLimitFeedback($deliveryLimit, $lang, $sourceLang));
            exit;
        }

        $loginRequest = commonSendLoginCode((int)$user->getId(), $email, $organizationContext, $remember, $returnTo);
        if ($loginRequest === false) {
            commonAuthSecurityLog('magic_login_email', 'failed', ['email' => $email, 'user_id' => (int)$user->getId()]);
            echo json_encode(['error' => 'send_failed']);
            exit;
        }
        if (!empty($loginRequest['delivery_failed'])) {
            commonAuthSecurityLog('magic_login_email', 'delivery_uncertain', [
                'email' => $email,
                'user_id' => (int)$user->getId(),
            ]);
            $response = [
                'status' => 'code_pending',
                'request_token' => $loginRequest['request_token'],
                'warning' => 'delivery_uncertain',
                'password_login_enabled' => commonUserAllowsPasswordLogin($user),
            ];
            if (!empty($loginRequest['mail_error'])) {
                $response['mail_error'] = (string)$loginRequest['mail_error'];
            }
            echo json_encode($response);
            exit;
        }
        commonAuthSecurityLog('magic_login_email', 'sent', ['email' => $email, 'user_id' => (int)$user->getId()]);
        echo json_encode([
            'status' => 'code_sent',
            'request_token' => $loginRequest['request_token'],
            'password_login_enabled' => commonUserAllowsPasswordLogin($user),
        ]);
        exit;
    }

    if (\dbObject\User::isOrganizationEmailInUse($email)) {
        commonAuthSecurityLog('magic_login_account_creation', 'blocked', [
            'email' => $email,
            'reason' => 'secondary_email_in_use',
        ]);
        echo json_encode([
            'error' => 'secondary_email_in_use',
            'message' => commonAuthT('auth.error.secondary_email_in_use', [], $lang, $sourceLang),
        ]);
        exit;
    }

    // Challenge requests still count against the request quota, but cooldown clicks do not.
    $challenge = $_SESSION['challenge'] ?? [];
    if ($answer === null || ($challenge['expires'] ?? 0) < time()
        || (int)$answer !== (int)($challenge['answer'] ?? 0)) {
        $requestLimit = commonAuthRunLimit('magic_request_ip', 'ip', commonGetRequestIp());
        if (empty($requestLimit['available']) || empty($requestLimit['allowed'])) {
            commonAuthSetLimitHttpResponse($requestLimit);
            echo json_encode(commonAuthRateLimitFeedback($requestLimit, $lang, $sourceLang));
            exit;
        }
    }

    if ($answer === null) {
        $a = rand(2, 9);
        $b = rand(2, 9);

        $_SESSION['challenge'] = [
            'answer' => $a + $b,
            'expires' => time() + 300,
        ];

        echo json_encode(['challenge' => commonBuildAuthChallengeLabel($a, $b, $lang, $sourceLang)]);
        exit;
    }

    if (!isset($_SESSION['challenge'])) {
        echo json_encode(['error' => 'no_challenge']);
        exit;
    }

    $challenge = $_SESSION['challenge'];
    if (($challenge['expires'] ?? 0) < time()) {
        unset($_SESSION['challenge']);
        echo json_encode(['error' => 'expired']);
        exit;
    }

    if ((int)$answer !== (int)$challenge['answer']) {
        echo json_encode(['error' => 'wrong_answer']);
        exit;
    }

    unset($_SESSION['challenge']);

    $deliveryLimit = commonAuthEmailDeliveryLimits('magic', $email);
    if (empty($deliveryLimit['available']) || empty($deliveryLimit['allowed'])) {
        commonAuthSetLimitHttpResponse($deliveryLimit);
        commonAuthSecurityLog('magic_login_email', 'rate_limited', [
            'email' => $email,
            'retry_after' => (int)($deliveryLimit['retry_after'] ?? 60),
        ]);
        echo json_encode(commonAuthRateLimitFeedback($deliveryLimit, $lang, $sourceLang));
        exit;
    }

    $user = new \dbObject\User();
    $user->set('email', $email);
    $user->set('active', 0);
    $user->set('activation_pending', 1);
    $saveResult = $user->save();

    if (empty($saveResult['status'])) {
        echo json_encode(['error' => 'user_creation']);
        exit;
    }

    $loginRequest = commonSendLoginCode((int)$user->getId(), $email, $organizationContext, $remember, $returnTo);
    if ($loginRequest === false) {
        commonAuthSecurityLog('magic_login_email', 'failed', ['email' => $email, 'user_id' => (int)$user->getId()]);
        echo json_encode(['error' => 'send_failed']);
        exit;
    }
    if (!empty($loginRequest['delivery_failed'])) {
        commonAuthSecurityLog('magic_login_email', 'delivery_uncertain', [
            'email' => $email,
            'user_id' => (int)$user->getId(),
        ]);
        echo json_encode([
            'status' => 'code_pending',
            'request_token' => $loginRequest['request_token'],
            'warning' => 'delivery_uncertain',
            'password_login_enabled' => false,
        ]);
        exit;
    }
    commonAuthSecurityLog('magic_login_email', 'sent', ['email' => $email, 'user_id' => (int)$user->getId()]);
    echo json_encode([
        'status' => 'code_sent',
        'request_token' => $loginRequest['request_token'],
        'password_login_enabled' => false,
    ]);
    exit;
}

function commonHandlePasswordResetRequest($defaultReturnTo = '/')
{
    header('Content-Type: application/json; charset=UTF-8');

    $sourceLang = commonGetAuthPhpSourceLang();
    $lang = commonAuthLoadBundle('common_auth_page', $sourceLang);
    $organizationContext = commonResolveOrganizationContext(1);
    $email = trim((string)($_POST['email'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode([
            'error' => 'email',
            'message' => commonAuthT('auth.error.invalid_email', [], $lang, $sourceLang),
        ]);
        exit;
    }

    commonAuthRequireMailConfiguration($lang, $sourceLang);
    $deliveryLimit = commonAuthEmailDeliveryLimits('reset', $email);
    if (empty($deliveryLimit['available']) || empty($deliveryLimit['allowed'])) {
        commonAuthSetLimitHttpResponse($deliveryLimit);
        commonAuthSecurityLog('password_reset_request', 'rate_limited', [
            'email' => $email,
            'retry_after' => (int)($deliveryLimit['retry_after'] ?? 60),
        ]);
        echo json_encode(commonAuthRateLimitFeedback($deliveryLimit, $lang, $sourceLang));
        exit;
    }

    $user = new \dbObject\User();
    if ($user->load(['email', $email])) {
        $resetResult = commonSendPasswordResetEmail($user, $organizationContext);
        if (empty($resetResult['status'])) {
            commonAuthSecurityLog('password_reset_request', 'failed', [
                'email' => $email,
                'user_id' => (int)$user->getId(),
            ]);
            $payload = [
                'error' => 'send_failed',
                'message' => commonAuthT('auth.error.reset_send_failed', [], $lang, $sourceLang),
            ];
            if (!empty($resetResult['mail_error'])) {
                $payload['mail_error'] = $resetResult['mail_error'];
            }

            echo json_encode($payload);
            exit;
        }
    }

    commonAuthSecurityLog('password_reset_request', 'accepted', ['email' => $email]);

    echo json_encode([
        'status' => 'reset_email_sent',
        'message' => commonAuthT('auth.status.reset_email_sent', [], $lang, $sourceLang),
        'return_to' => commonNormalizeLocalPath($defaultReturnTo, '/'),
    ]);
    exit;
}

function commonHandleMagicLoginVerify($defaultReturnTo = '/')
{
    $sourceLang = commonGetAuthPhpSourceLang();
    $lang = commonAuthLoadBundle('common_auth_page', $sourceLang);

    if (strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET')) !== 'POST') {
        $token = (string)($_GET['token'] ?? '');
        $code = commonNormalizeLoginCode($_GET['code'] ?? '');
        $returnTo = commonNormalizeLocalPath($_GET['return_to'] ?? $defaultReturnTo, $defaultReturnTo);

        if ($token !== '' && $code !== '') {
            ?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(commonAuthGetTranslationLocale()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(commonAuthT('auth.page.verify.title', [], $lang, $sourceLang)) ?></title>
    <link rel="stylesheet" href="/common/assets/auth.css">
</head>
<body class="auth-state-page">
    <div class="auth-state-card">
        <h1><?= htmlspecialchars(commonAuthT('auth.page.verify.heading', [], $lang, $sourceLang)) ?></h1>
        <p><?= htmlspecialchars(commonAuthT('auth.page.verify.description', [], $lang, $sourceLang)) ?></p>
        <div class="auth-state-status" id="verifyStatus"><?= htmlspecialchars(commonAuthT('auth.page.verify.status', [], $lang, $sourceLang)) ?></div>
        <form id="verifyFallbackForm" method="post" action="/common/login_verify.php">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(commonCsrfToken()) ?>">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
            <input type="hidden" name="code" value="<?= htmlspecialchars($code) ?>">
            <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo) ?>">
            <button type="submit" class="auth-state-btn auth-state-btn--primary"><?= htmlspecialchars(commonAuthT('auth.button.continue', [], $lang, $sourceLang)) ?></button>
        </form>
    </div>
    <script>
        (function () {
            var status = document.getElementById('verifyStatus');
            var form = document.getElementById('verifyFallbackForm');
            if (!form) {
                status.textContent = <?= json_encode(commonAuthT('auth.page.verify.auto_unavailable', [], $lang, $sourceLang), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
                status.className = 'auth-state-status error';
                return;
            }
            form.submit();
        })();
    </script>
</body>
</html>
<?php
            exit;
        }

        http_response_code(405);
        die(commonAuthT('auth.page.invalid_request', [], $lang, $sourceLang));
    }

    $token = (string)($_POST['token'] ?? ($_SESSION['pending_login_token'] ?? ''));
    $code = commonNormalizeLoginCode($_POST['code'] ?? '');
    $returnTo = commonNormalizeLocalPath($_POST['return_to'] ?? $defaultReturnTo, $defaultReturnTo);
    $currentIp = commonGetRequestIp();
    $wantsJson = commonIsAjaxJsonRequest();

    if ($wantsJson) {
        header('Content-Type: application/json; charset=UTF-8');
    }

    $respondError = function ($error, array $extra = []) use ($wantsJson, $returnTo) {
        $payload = array_merge(['error' => $error], $extra);

        if ($wantsJson) {
            echo json_encode($payload);
            exit;
        }

        $params = [
            'login_error' => $error,
            'login_token' => $extra['login_token'] ?? ($_POST['token'] ?? ''),
            'login_remaining_attempts' => $extra['remaining_attempts'] ?? null,
        ];

        header('Location: ' . commonBuildLoginFeedbackUrl($returnTo, $params));
        exit;
    };

    $ipLimit = commonAuthRunLimit('otp_ip', 'ip', $currentIp, 'inspect');
    if (empty($ipLimit['available']) || empty($ipLimit['allowed'])) {
        commonAuthSetLimitHttpResponse($ipLimit);
        commonAuthSecurityLog('login_code_verify', 'rate_limited', [
            'scope' => 'ip',
            'retry_after' => (int)($ipLimit['retry_after'] ?? 60),
        ]);
        $respondError('rate_limited', [
            'message' => commonAuthT('auth.error.rate_limited', [], $lang, $sourceLang),
        ]);
    }

    if ($token === '' || $code === '') {
        $respondError('missing_code');
    }

    $loginToken = \dbObject\UserLoginToken::findByToken($token);
    if (!$loginToken) {
        $failureLimit = commonAuthRunLimit('otp_ip', 'ip', $currentIp, 'failure');
        commonAuthSecurityLog('login_code_verify', 'failed', ['reason' => 'invalid_token']);
        commonStorePendingLoginToken(null);
        if (empty($failureLimit['available']) || empty($failureLimit['allowed'])) {
            commonAuthSetLimitHttpResponse($failureLimit);
            $respondError('rate_limited', [
                'message' => commonAuthT('auth.error.rate_limited', [], $lang, $sourceLang),
            ]);
        }
        $respondError('invalid');
    }

    $loginUserId = (int)$loginToken->get('IDuser');
    $accountLimit = commonAuthRunLimit('otp_account', 'user', (string)$loginUserId, 'inspect');
    if (empty($accountLimit['available']) || empty($accountLimit['allowed'])) {
        commonAuthSetLimitHttpResponse($accountLimit);
        commonAuthSecurityLog('login_code_verify', 'rate_limited', [
            'user_id' => $loginUserId,
            'scope' => 'account',
            'retry_after' => (int)($accountLimit['retry_after'] ?? 60),
        ]);
        $respondError('rate_limited', [
            'message' => commonAuthT('auth.error.rate_limited', [], $lang, $sourceLang),
        ]);
    }

    if ((int)$loginToken->get('used') > 0) {
        commonStorePendingLoginToken(null);
        $respondError('expired');
    }

    $expiresAt = $loginToken->get('expires_at');
    if (!$expiresAt instanceof \DateTimeInterface || $expiresAt <= new \DateTime()) {
        commonStorePendingLoginToken(null);
        $respondError('expired');
    }

    if ((int)$loginToken->get('attempt_count') >= 5) {
        commonStorePendingLoginToken(null);
        $respondError('locked');
    }

    if ((string)$loginToken->get('request_ip') !== $currentIp) {
        $loginToken->markUsed();
        commonAuthRunLimit('otp_ip', 'ip', $currentIp, 'failure');
        commonAuthRunLimit('otp_account', 'user', (string)$loginUserId, 'failure');
        commonAuthSecurityLog('login_code_verify', 'failed', [
            'user_id' => $loginUserId,
            'reason' => 'ip_changed',
        ]);
        commonStorePendingLoginToken(null);
        $respondError('ip_changed');
    }

    if ((bool)$loginToken->get('mfa_pending')) {
        commonStorePendingLoginToken((string)$loginToken->get('token'));
        if ($wantsJson) {
            echo json_encode([
                'status' => 'mfa_required',
                'mfa_token' => (string)$loginToken->get('token'),
            ]);
            exit;
        }

        header('Location: ' . commonBuildLoginFeedbackUrl($returnTo, [
            'login_mfa_token' => (string)$loginToken->get('token'),
        ]));
        exit;
    }

    if (!password_verify($code, (string)$loginToken->get('code_hash'))) {
        $loginToken->incrementAttemptCount();
        $aggregateLimit = commonAuthRunLimits([
            ['policy' => 'otp_ip', 'kind' => 'ip', 'value' => $currentIp],
            ['policy' => 'otp_account', 'kind' => 'user', 'value' => (string)$loginUserId],
        ], 'failure');
        $remainingAttempts = max(0, 5 - (int)$loginToken->get('attempt_count'));
        commonAuthSecurityLog('login_code_verify', 'failed', [
            'user_id' => $loginUserId,
            'reason' => 'wrong_code',
        ]);
        if (empty($aggregateLimit['available']) || empty($aggregateLimit['allowed'])) {
            commonAuthSetLimitHttpResponse($aggregateLimit);
            $respondError('rate_limited', [
                'message' => commonAuthT('auth.error.rate_limited', [], $lang, $sourceLang),
            ]);
        }
        $respondError(
            $remainingAttempts > 0 ? 'wrong_code' : 'locked',
            [
                'remaining_attempts' => $remainingAttempts,
                'login_token' => $token,
            ]
        );
    }

    $loginUser = new \dbObject\User();
    if (!$loginUser->load($loginUserId)) {
        $loginToken->markUsed();
        commonStorePendingLoginToken(null);
        $respondError('invalid');
    }

    $mfaResult = commonBeginTotpLogin($loginUser, $currentIp, (int)$loginToken->get('remember'), $loginToken);
    if (($mfaResult['error'] ?? '') === 'mfa_required') {
        commonStorePendingLoginToken((string)$mfaResult['mfa_token']);
        commonAuthSecurityLog('login_code_verify', 'mfa_required', ['user_id' => $loginUserId]);
        if ($wantsJson) {
            echo json_encode([
                'status' => 'mfa_required',
                'mfa_token' => (string)$mfaResult['mfa_token'],
            ]);
            exit;
        }

        header('Location: ' . commonBuildLoginFeedbackUrl($returnTo, [
            'login_mfa_token' => (string)$mfaResult['mfa_token'],
        ]));
        exit;
    }
    if (empty($mfaResult['status'])) {
        $loginToken->markUsed();
        commonStorePendingLoginToken(null);
        $respondError('mfa_unavailable');
    }

    $loginToken->markUsed();
    commonAuthClearLimit('otp_account', 'user', (string)$loginUserId);
    commonAuthSecurityLog('login_code_verify', 'success', ['user_id' => $loginUserId]);
    if (!commonCompleteInteractiveLogin($loginUserId, (int)$loginToken->get('remember'), $currentIp)) $respondError('invalid');
    session_write_close();

    if ($wantsJson) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['status' => 'ok', 'redirect_to' => $returnTo]);
        exit;
    }

    header('Location: ' . $returnTo);
    exit;
}

function commonAttemptPasswordLogin($email, $password, $remember = 0)
{
    $email = strtolower(trim((string)$email));
    $password = (string)$password;
    $ipAddress = commonGetRequestIp();
    $limits = [
        ['policy' => 'password_account', 'kind' => 'email', 'value' => $email],
        ['policy' => 'password_ip', 'kind' => 'ip', 'value' => $ipAddress],
    ];
    $currentLimit = commonAuthRunLimits($limits, 'inspect');
    if (empty($currentLimit['available']) || empty($currentLimit['allowed'])) {
        commonAuthSecurityLog('password_login', 'rate_limited', [
            'email' => $email,
            'retry_after' => (int)($currentLimit['retry_after'] ?? 60),
        ]);
        return [
            'status' => false,
            'error' => 'rate_limited',
            'limit' => $currentLimit,
        ];
    }

    $user = new \dbObject\User();
    $userLoaded = $user->load(['email', $email]);
    $passwordHash = $userLoaded
        ? (string)$user->get('password')
        : '$2y$10$BCGA/.XAbfOidWvfvAQItO/AzWcVuOTwmORj54PQTVMULknF8kxBe';
    if (!$userLoaded || !commonVerifyUserPassword($password, $passwordHash)) {
        $failedLimit = commonAuthRunLimits($limits, 'failure');
        commonAuthSecurityLog('password_login', 'failed', [
            'email' => $email,
            'reason' => 'invalid_credentials',
        ]);
        if (empty($failedLimit['available']) || empty($failedLimit['allowed'])) {
            return [
                'status' => false,
                'error' => 'rate_limited',
                'limit' => $failedLimit,
            ];
        }

        return [
            'status' => false,
            'error' => 'invalid_credentials',
        ];
    }

    if (!commonUserAllowsPasswordLogin($user)) {
        commonAuthSecurityLog('password_login', 'disabled', [
            'email' => $email,
            'user_id' => (int)$user->getId(),
        ]);
        return [
            'status' => false,
            'error' => 'password_login_disabled',
        ];
    }

    $mfaResult = commonBeginTotpLogin($user, $ipAddress, $remember);
    if (($mfaResult['error'] ?? '') === 'mfa_required') {
        commonAuthClearLimit('password_account', 'email', $email);
        commonAuthSecurityLog('password_login', 'mfa_required', [
            'email' => $email,
            'user_id' => (int)$user->getId(),
        ]);
        return $mfaResult;
    }
    if (empty($mfaResult['status'])) {
        return $mfaResult;
    }

    $userId = (int)$user->getId();
    commonAuthClearLimit('password_account', 'email', $email);
    if (!commonCompleteInteractiveLogin($userId, $remember, $ipAddress)) return ['status' => false, 'error' => 'invalid_credentials'];
    $_SESSION['userRef'] = $user;
    commonAuthSecurityLog('password_login', 'success', [
        'email' => $email,
        'user_id' => $userId,
    ]);

    return [
        'status' => true,
        'user_id' => $userId,
    ];
}

function commonHandlePasswordLogin($defaultReturnTo = '/')
{
    $sourceLang = commonGetAuthPhpSourceLang();
    $lang = commonAuthLoadBundle('common_auth_page', $sourceLang);
    $returnTo = commonNormalizeLocalPath($_POST['return_to'] ?? $defaultReturnTo, $defaultReturnTo);
    $wantsJson = commonIsAjaxJsonRequest();

    if ($wantsJson) {
        header('Content-Type: application/json; charset=UTF-8');
    }

    $respondError = function ($error, $message = '', array $limit = []) use ($wantsJson, $returnTo) {
        if ($error === 'rate_limited') {
            commonAuthSetLimitHttpResponse($limit);
        }

        $payload = ['error' => $error];
        if ($message !== '') {
            $payload['message'] = $message;
        }

        if ($wantsJson) {
            echo json_encode($payload);
            exit;
        }

        $target = commonBuildLoginFeedbackUrl($returnTo, [
            'login_error' => $error,
            'login_message' => $message,
            'login_status_type' => 'error',
        ]);
        header('Location: ' . $target);
        exit;
    };

    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $remember = isset($_POST['remember']) ? (int)$_POST['remember'] : 0;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $respondError('email', commonAuthT('auth.error.invalid_email', [], $lang, $sourceLang));
    }
    if ($password === '') {
        $respondError('missing_password', commonAuthT('auth.error.missing_password', [], $lang, $sourceLang));
    }

    $result = commonAttemptPasswordLogin($email, $password, $remember);
    if (empty($result['status'])) {
        $error = (string)($result['error'] ?? 'invalid_credentials');
        if ($error === 'mfa_required') {
            if ($wantsJson) {
                echo json_encode([
                    'status' => 'mfa_required',
                    'mfa_token' => (string)($result['mfa_token'] ?? ''),
                ]);
                exit;
            }

            header('Location: ' . commonBuildLoginFeedbackUrl($returnTo, [
                'login_mfa_token' => (string)($result['mfa_token'] ?? ''),
            ]));
            exit;
        }
        $messageKey = $error === 'rate_limited'
            ? 'auth.error.rate_limited'
            : ($error === 'password_login_disabled' ? 'auth.error.password_login_disabled' : 'auth.error.invalid_credentials');
        $respondError(
            $error,
            commonAuthT($messageKey, [], $lang, $sourceLang),
            is_array($result['limit'] ?? null) ? $result['limit'] : []
        );
    }

    session_write_close();
    if ($wantsJson) {
        echo json_encode(['status' => 'ok', 'redirect_to' => $returnTo]);
        exit;
    }

    header('Location: ' . $returnTo);
    exit;
}

function commonHandleTotpLoginVerify($defaultReturnTo = '/')
{
    $returnTo = commonNormalizeLocalPath($_POST['return_to'] ?? $defaultReturnTo, $defaultReturnTo);
    $wantsJson = commonIsAjaxJsonRequest();
    $respond = function (array $payload, $statusCode = 200) use ($wantsJson, $returnTo) {
        if ($wantsJson) {
            header('Content-Type: application/json; charset=UTF-8');
            http_response_code((int)$statusCode);
            echo json_encode($payload);
            exit;
        }

        header('Location: ' . commonBuildLoginFeedbackUrl($returnTo, [
            'login_error' => (string)($payload['error'] ?? 'mfa_failed'),
            'login_mfa_token' => (string)($payload['mfa_token'] ?? ''),
        ]));
        exit;
    };

    $token = (string)($_POST['token'] ?? ($_SESSION['pending_login_token'] ?? ''));
    $code = (string)($_POST['code'] ?? '');
    $ipAddress = commonGetRequestIp();
    if ($token === '' || !preg_match('/^\d{6}$/', preg_replace('/\s+/', '', $code))) {
        $respond(['error' => 'missing_mfa_code'], 400);
    }

    $loginToken = \dbObject\UserLoginToken::findByToken($token);
    if (!$loginToken
        || (int)$loginToken->get('used') > 0
        || !(bool)$loginToken->get('mfa_pending')
        || !($loginToken->get('expires_at') instanceof \DateTimeInterface)
        || $loginToken->get('expires_at') <= new \DateTime()
        || (string)$loginToken->get('request_ip') !== $ipAddress) {
        commonStorePendingLoginToken(null);
        $respond(['error' => 'expired'], 400);
    }

    $userId = (int)$loginToken->get('IDuser');
    $user = new \dbObject\User();
    $secret = $user->load($userId) ? commonUserGetTotpSecret($user) : null;
    if ($secret === null) {
        $loginToken->markUsed();
        commonStorePendingLoginToken(null);
        $respond(['error' => 'mfa_unavailable'], 503);
    }

    if ((int)$loginToken->get('mfa_attempt_count') >= 5 || !commonTotpVerifyCode($secret, $code)) {
        $loginToken->incrementMfaAttemptCount();
        $limits = commonAuthRunLimits([
            ['policy' => 'otp_ip', 'kind' => 'ip', 'value' => $ipAddress],
            ['policy' => 'otp_account', 'kind' => 'user', 'value' => (string)$userId],
        ], 'failure');
        $remaining = max(0, 5 - (int)$loginToken->get('mfa_attempt_count'));
        commonAuthSecurityLog('totp_login', 'failed', ['user_id' => $userId, 'reason' => 'wrong_code']);
        if (empty($limits['available']) || empty($limits['allowed'])) {
            commonAuthSetLimitHttpResponse($limits);
            $respond(['error' => 'rate_limited'], 429);
        }
        if ($remaining <= 0) {
            $loginToken->markUsed();
            commonStorePendingLoginToken(null);
            $respond(['error' => 'locked'], 429);
        }
        $respond(['error' => 'wrong_mfa_code', 'remaining_attempts' => $remaining, 'mfa_token' => $token], 422);
    }

    $loginToken->markUsed();
    commonAuthClearLimit('otp_account', 'user', (string)$userId);
    if (!commonCompleteInteractiveLogin($userId, (int)$loginToken->get('remember'), $ipAddress)) $respond(['error' => 'invalid'], 403);
    commonAuthSecurityLog('totp_login', 'success', ['user_id' => $userId]);
    session_write_close();
    $respond(['status' => 'ok', 'redirect_to' => $returnTo]);
}

function commonRenderMagicLoginPage(array $options = [])
{
    $sourceLang = commonGetAuthPhpSourceLang();
    $lang = commonAuthLoadBundle('common_auth_page', $sourceLang);
    $languageOptions = translationBundleGetLanguageOptions();
    $currentLocalePreference = translationBundleGetRequestLocalePreference('lang');
    $systemLocale = translationBundleResolveBrowserLocale(translationBundleGetSupportedLocales(), 'fr');
    $systemLocaleLabel = translationBundleGetSimpleLocaleLabel($systemLocale, 'fr');
    $organizationContext = $options['organization'] ?? commonResolveOrganizationContext(1);
    $title = $options['title'] ?? commonAuthT('auth.page.login.title_default', [], $lang, $sourceLang);
    $appName = $options['appName'] ?? commonAuthT('auth.page.login.app_default', [], $lang, $sourceLang);
    $intro = $options['intro'] ?? commonAuthT('auth.page.login.intro_default', [], $lang, $sourceLang);
    $returnTo = commonStripLoginFeedbackParams($options['returnTo'] ?? ($_SERVER['REQUEST_URI'] ?? '/'), '/');
    $loginSendPath = $options['loginSendPath'] ?? '/common/login_send.php';
    $headHtml = (string)($options['headHtml'] ?? '');
    $bodyEndHtml = (string)($options['bodyEndHtml'] ?? '');
    $topbar = !empty($options['topbar']) && is_array($options['topbar']) ? $options['topbar'] : null;
    $publicLayout = ($options['layout'] ?? '') === 'public';

    $config = [
        'csrfToken' => commonCsrfToken(),
        'loginSendPath' => $loginSendPath,
        'loginPasswordPath' => '/common/login_password.php',
        'loginResetRequestPath' => '/common/login_reset_request.php',
        'loginVerifyPath' => '/common/login_verify.php',
        'loginTotpPath' => '/common/login_totp.php',
        'returnTo' => $returnTo,
        'orgDomain' => $organizationContext['domain'] ?? '',
        'orgName' => $organizationContext['name'] ?? '',
        'hasOrgDomain' => !empty($organizationContext['domain']),
        'initialPendingToken' => (string)($_GET['login_token'] ?? ''),
        'initialPendingTotpToken' => (string)($_GET['login_mfa_token'] ?? ''),
        'initialError' => (string)($_GET['login_error'] ?? ''),
        'initialRemainingAttempts' => (int)($_GET['login_remaining_attempts'] ?? 0),
    ];

    $organizationLogo = !empty($organizationContext['logo'])
        ? (string)$organizationContext['logo']
        : '/img/logo-OGC.png';
    $organizationBanner = !empty($organizationContext['banner'])
        ? (string)$organizationContext['banner']
        : '/img/home.jpg';
    $organizationColor = commonGetOrganizationExplicitColor($organizationContext);

    ?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(commonAuthGetTranslationLocale()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <?= commonStylesheetTags('/shared_css.css') ?>
    <link rel="stylesheet" href="<?= htmlspecialchars(commonAssetUrl('/common/assets/auth.css')) ?>">
    <?php if ($organizationColor !== ''): ?>
    <style>
        :root {
            --color-primary: <?= htmlspecialchars($organizationColor) ?>;
            --auth-primary: <?= htmlspecialchars($organizationColor) ?>;
        }
    </style>
    <?php endif; ?>
    <?php if ($headHtml !== ''): ?>
    <?= $headHtml . PHP_EOL ?>
    <?php endif; ?>
    <script src="/shared_functions.js"></script>
    <script>
    if (typeof window.sharedApplyDocumentTheme === 'function') {
        window.sharedApplyDocumentTheme(document);
    }
    </script>
</head>
<body class="auth-page<?= $topbar !== null ? ' auth-page--with-topbar' : '' ?><?= $publicLayout ? ' generic-public-page auth-page--public' : '' ?>">
    <?php if ($topbar !== null && function_exists('commonRenderTopbar')): ?>
    <?php commonRenderTopbar($topbar); ?>
    <?php endif; ?>
    <main class="<?= $publicLayout ? 'generic-page-shell auth-public-shell' : 'auth-shell' ?>">
        <?php if ($publicLayout): ?>
        <header class="generic-public-brand">
            <img class="generic-public-brand__logo" src="<?= htmlspecialchars(commonAssetUrl('/img/omo2/logo-omo-dark.png')) ?>" alt="OMO" width="1076" height="332">
            <span class="generic-public-brand__label"><?= htmlspecialchars($appName) ?></span>
        </header>
        <section class="generic-soft-panel generic-soft-panel--elevated generic-soft-panel--stack">
            <h1 class="generic-card-title generic-card-title--display"><?= htmlspecialchars($title) ?></h1>
            <p><?= htmlspecialchars($intro) ?></p>
        </section>
        <?php else: ?>
        <div class="auth-hero" style="background-color: var(--auth-primary, var(--color-primary, #004663));">
            <div class="auth-hero-bg" style="background-image:url('<?= htmlspecialchars($organizationBanner) ?>')"></div>
            <div class="auth-hero-content">
                <div class="auth-logo">
                    <img src="<?= htmlspecialchars($organizationLogo) ?>" alt="<?= htmlspecialchars(commonAuthT('auth.page.logo_alt', [], $lang, $sourceLang)) ?>">
                </div>

                <h1><?= htmlspecialchars($organizationContext['name'] ?: $appName) ?></h1>
                <p><?= htmlspecialchars($intro) ?></p>
                <div class="auth-kicker"><?= htmlspecialchars($appName) ?></div>
            </div>
        </div>
        <?php endif; ?>

        <div class="<?= $publicLayout ? 'generic-soft-panel generic-soft-panel--elevated auth-public-card' : 'auth-card' ?>">
            <h2<?= $publicLayout ? ' class="generic-card-title"' : '' ?>><?= htmlspecialchars(commonAuthT('auth.page.login.title_default', [], $lang, $sourceLang)) ?></h2>
            <p class="auth-copy"><?= htmlspecialchars(commonAuthT('auth.copy.login_code', [], $lang, $sourceLang)) ?></p>
            <label class="auth-language-picker" for="authLanguageSelect">
                <span><?= htmlspecialchars(commonAuthT('auth.page.language_label', [], $lang, $sourceLang)) ?></span>
                <select id="authLanguageSelect" data-auth-language-select>
                    <option value="system" <?= $currentLocalePreference === 'system' ? 'selected' : '' ?>><?= htmlspecialchars(commonAuthT('auth.page.language_system_label', [], $lang, $sourceLang)) ?> (<?= htmlspecialchars($systemLocaleLabel) ?>)</option>
                    <?php foreach ($languageOptions as $languageOption): ?>
                    <option value="<?= htmlspecialchars((string)$languageOption['locale']) ?>" <?= $currentLocalePreference === (string)$languageOption['locale'] ? 'selected' : '' ?>><?= htmlspecialchars((string)$languageOption['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div id="authFirstFactorFields" class="auth-first-factor-fields">
                <div class="auth-email-row" id="authEmailRow">
                    <input type="text" id="authEmailInput" placeholder="<?= htmlspecialchars(!empty($organizationContext['domain']) ? commonAuthT('auth.placeholder.username', [], $lang, $sourceLang) : commonAuthT('auth.placeholder.full_email', [], $lang, $sourceLang)) ?>" autofocus>
                    <?php if (!empty($organizationContext['domain'])): ?>
                        <div class="auth-email-domain" id="authEmailDomain">@<?= htmlspecialchars($organizationContext['domain']) ?></div>
                    <?php endif; ?>
                </div>

                <div id="authPasswordBox" class="auth-password-box" style="display:none;">
                    <input type="password" id="authPasswordInput" autocomplete="current-password" placeholder="<?= htmlspecialchars(commonAuthT('auth.placeholder.password', [], $lang, $sourceLang)) ?>">
                    <a href="#" class="auth-link-btn auth-reset-link" id="authResetPasswordLink"><?= htmlspecialchars(commonAuthT('auth.link.reset_password', [], $lang, $sourceLang)) ?></a>
                </div>

                <label class="auth-remember">
                    <input type="checkbox" id="authRememberMe"> <?= htmlspecialchars(commonAuthT('auth.remember_me', [], $lang, $sourceLang)) ?>
                </label>

                <?php if (!empty($organizationContext['domain'])): ?>
                    <button type="button" class="auth-link-btn" id="authToggleMode"><?= htmlspecialchars(commonAuthT('auth.toggle.use_other_email', [], $lang, $sourceLang)) ?></button>
                <?php endif; ?>
            </div>

            <div id="authChallengeBox" class="auth-challenge" style="display:none;">
                <p id="authChallengeQuestion"></p>
                <input type="text" id="authChallengeAnswer" placeholder="<?= htmlspecialchars(commonAuthT('auth.challenge.answer_placeholder', [], $lang, $sourceLang)) ?>">
                <button type="button" id="authChallengeSubmit"><?= htmlspecialchars(commonAuthT('auth.button.validate', [], $lang, $sourceLang)) ?></button>
            </div>

            <div id="authCodeBox" class="auth-code-box" style="display:none;">
                <p><?= htmlspecialchars(commonAuthT('auth.code.instructions', [], $lang, $sourceLang)) ?></p>
                <input type="text" id="authCodeInput" name="code" inputmode="text" autocomplete="one-time-code" autocapitalize="characters" autocorrect="off" spellcheck="false" maxlength="6" aria-label="<?= htmlspecialchars(commonAuthT('auth.code.placeholder', [], $lang, $sourceLang)) ?>" placeholder="<?= htmlspecialchars(commonAuthT('auth.code.placeholder', [], $lang, $sourceLang)) ?>">
                <button type="button" id="authCodeSubmit"><?= htmlspecialchars(commonAuthT('auth.button.validate_code', [], $lang, $sourceLang)) ?></button>
            </div>
            <div id="authTotpBox" class="auth-code-box" style="display:none;">
                <h3><?= htmlspecialchars(commonAuthT('auth.totp.title', [], $lang, $sourceLang)) ?></h3>
                <p><?= htmlspecialchars(commonAuthT('auth.totp.instructions', [], $lang, $sourceLang)) ?></p>
                <input type="text" id="authTotpInput" inputmode="numeric" autocomplete="one-time-code" maxlength="6" placeholder="<?= htmlspecialchars(commonAuthT('auth.totp.placeholder', [], $lang, $sourceLang)) ?>">
                <button type="button" id="authTotpSubmit"><?= htmlspecialchars(commonAuthT('auth.button.validate_mfa', [], $lang, $sourceLang)) ?></button>
            </div>
            <form id="authVerifyForm" method="post" action="/common/login_verify.php" style="display:none;">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(commonCsrfToken()) ?>">
                <input type="hidden" name="token" id="authVerifyToken" value="">
                <input type="hidden" name="code" id="authVerifyCode" value="">
                <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo) ?>">
            </form>

            <button type="button" class="auth-link-btn auth-resend" id="authResendLink" style="display:none;"><?= htmlspecialchars(commonAuthT('auth.button.resend_code', [], $lang, $sourceLang)) ?></button>
            <button type="button" class="auth-submit" id="authLoginSubmit"><?= htmlspecialchars(commonAuthT('auth.button.send_code', [], $lang, $sourceLang)) ?></button>
            <div class="auth-login-links">
                <a href="#" class="auth-link-btn auth-login-switch" id="authLoginMethodSwitch"><?= htmlspecialchars(commonAuthT('auth.toggle.use_password_login', [], $lang, $sourceLang)) ?></a>
            </div>
            <div id="authStatus" class="auth-status" aria-live="polite"></div>
        </div>
    </main>

    <script>
        window.commonLoginConfig = <?= json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="/common/assets/auth.js"></script>
    <?php if ($bodyEndHtml !== ''): ?>
    <?= $bodyEndHtml . PHP_EOL ?>
    <?php endif; ?>
</body>
</html>
<?php
    exit;
}

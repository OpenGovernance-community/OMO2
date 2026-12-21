<?php

require_once __DIR__ . '/server_env_fields.php';

function omoParametersIndexSourceLang()
{
    static $sourceLang = null;

    if (is_array($sourceLang)) {
        return $sourceLang;
    }

    $sourceLang = [
        'parameters.index.card.tutorials.title' => ['text' => 'Tutoriels', 'context' => 'Organization tutorial settings card title.'],
        'parameters.index.card.tutorials.description' => ['text' => "Choisir le lecteur vidéo habituel ou le layout personnalisé avec masque et couleurs de l'organisation.", 'context' => 'Organization tutorial video settings card description.'],
        'parameters.index.card.calendar.title' => ['text' => 'Calendrier', 'context' => 'Organization calendar settings card title.'],
        'parameters.index.card.calendar.description' => ['text' => 'Définir les heures de début et de fin de journée utilisées en absence d’horaires personnels actifs.', 'context' => 'Organization calendar settings card description.'],
        'parameters.index.card.security.title' => ['text' => 'Sécurité', 'context' => 'Organization security settings card title.'],
        'parameters.index.card.security.description' => ['text' => "Configurer les sauvegardes, bloquer les fonctions IA et autoriser séparément l'API REST et le serveur MCP de l'organisation.", 'context' => 'Organization backup, internal AI policy and independent external integration access settings.'],
        'parameters.index.card.security.cta' => ['text' => 'configurer', 'context' => 'Open organization security settings.'],
        'parameters.index.title' => ['text' => 'Paramètres', 'context' => 'Main title of the OMO settings hub.'],
        'parameters.index.description' => ['text' => "Retrouvez ici vos réglages personnels ainsi que les écrans de configuration disponibles pour l'organisation.", 'context' => 'Intro text shown at the top of the OMO settings hub.'],
        'parameters.index.empty.login' => ['text' => 'Connectez-vous pour accéder à vos paramètres utilisateur.', 'context' => 'Empty state shown in the settings hub when no user is connected.'],
        'parameters.index.card.profile.title' => ['text' => 'Profil', 'context' => 'Card title used to open the current user profile editor from the settings hub.'],
        'parameters.index.card.profile.eyebrow' => ['text' => 'Mon compte', 'context' => 'Small eyebrow label shown on the profile card of the settings hub.'],
        'parameters.index.card.profile.description' => ['text' => "Ouvrir l'édition de votre profil.", 'context' => 'Card description used to open the current user profile editor from the settings hub.'],
        'parameters.index.card.notifications.title' => ['text' => 'Notifications', 'context' => 'Card title used to open the personal browser notification settings from the settings hub.'],
        'parameters.index.card.notifications.eyebrow' => ['text' => 'Cet appareil', 'context' => 'Small eyebrow label shown on the personal notifications card of the settings hub.'],
        'parameters.index.card.notifications.description' => ['text' => 'Autoriser les alertes OMO sur votre téléphone ou ordinateur.', 'context' => 'Card description used to open the personal browser notification settings from the settings hub.'],
        'parameters.index.card.notifications.cta' => ['text' => 'configurer', 'context' => 'Action shown on the personal notifications card of the settings hub.'],
        'parameters.index.card.organization.title' => ['text' => 'Organisation', 'context' => 'Card title used to open the organization settings editor from the settings hub.'],
        'parameters.index.card.organization.eyebrow' => ['text' => 'Votre structure', 'context' => 'Small eyebrow label shown on the organization card of the settings hub.'],
        'parameters.index.card.organization.fallback_name' => ['text' => 'cette organisation', 'context' => 'Fallback organization name used in the settings hub when the current organization has no display name.'],
        'parameters.index.card.organization.admin_mode_required' => ['text' => 'Activez le mode {adminLabel} dans votre profil pour modifier cette organisation.', 'context' => 'Card description shown when an organization admin has not enabled admin mode for the organization editor.'],
        'parameters.index.card.organization.admin_mode_cta' => ['text' => 'Mode {adminLabel} requis', 'context' => 'Card action shown when admin mode is required for the organization editor.'],
        'parameters.index.card.organization.description' => ['text' => 'Modifier le nom, l’identifiant URL, la position géographique, les illustrations et la couleur de {organizationName}.', 'context' => 'Card description used when the current user can edit the organization settings.'],
        'parameters.index.card.organization.forbidden' => ['text' => "Vous devez être {adminLabel} de l'organisation pour modifier ces paramètres.", 'context' => 'Card description shown when the current user cannot edit the organization settings.'],
        'parameters.index.card.export.title' => ['text' => 'Export', 'context' => 'Card title used to open the organization export popup from the settings hub.'],
        'parameters.index.card.export.eyebrow' => ['text' => 'Données', 'context' => 'Small eyebrow label shown on the organization export card.'],
        'parameters.index.card.export.description' => ['text' => 'Exporter la structure et les données choisies de {organizationName} dans un fichier JSON réutilisable.', 'context' => 'Card description used when the current user can export the organization.'],
        'parameters.index.card.export.forbidden' => ['text' => "Vous devez être {adminLabel} de l'organisation pour exporter ses données.", 'context' => 'Card description shown when the current user cannot export the organization.'],
        'parameters.index.card.application.eyebrow' => ['text' => 'Application', 'context' => 'Small eyebrow label shown on app-specific settings cards in the settings hub.'],
        'parameters.index.card.application.description' => ['text' => 'Configurer les options et intégrations de {applicationName} pour {organizationName}.', 'context' => 'Card description used to open an installed application settings screen from the settings hub.'],
        'parameters.index.card.application.forbidden' => ['text' => 'Activez le mode {adminLabel} de l’organisation pour modifier les paramètres de {applicationName}.', 'context' => 'Card description shown when the current user cannot manage an installed application settings screen.'],
            'parameters.index.card.holon_templates.title' => ['text' => 'Modèles des {spaceLabels}', 'context' => 'Card title used to open the structural template settings editor from the settings hub.'],
        'parameters.index.card.holon_templates.eyebrow' => ['text' => 'Architecture', 'context' => 'Small eyebrow label shown on the holon templates card of the settings hub.'],
        'parameters.index.card.holon_templates.description' => ['text' => 'Configurer les types d’éléments et leurs propriétés pour cette organisation.', 'context' => 'Card description used to open the structural template settings editor from the settings hub.'],
        'parameters.index.card.holon_templates.admin_mode_required' => ['text' => 'Activez le mode {adminLabel} dans votre profil pour ouvrir cet éditeur.', 'context' => 'Card description shown when an organization admin has not enabled admin mode for the holon template editor.'],
        'parameters.index.card.holon_templates.admin_mode_cta' => ['text' => 'Mode {adminLabel} requis', 'context' => 'Card action shown when admin mode is required for the holon template editor.'],
        'parameters.index.card.holon_templates.discovery_mode' => ['text' => 'Cet éditeur est disponible à partir du mode Autonome.', 'context' => 'Card description shown when the holon template editor is unavailable in discovery mode.'],
        'parameters.index.card.holon_templates.discovery_mode_cta' => ['text' => 'Mode Autonome requis', 'context' => 'Disabled card action shown for the holon template editor in discovery mode.'],
        'parameters.index.card.structure_display.title' => ['text' => 'Affichage de la structure', 'context' => 'Card title used to open the organization structure display settings.'],
        'parameters.index.card.structure_display.eyebrow' => ['text' => 'Architecture', 'context' => 'Small eyebrow label shown on the structure display settings card.'],
        'parameters.index.card.structure_display.description' => ['text' => 'Régler la profondeur, les libellés et l’estompage de la carte des espaces.', 'context' => 'Card description used to open the organization structure display settings.'],
        'parameters.index.card.structure_display.admin_mode_required' => ['text' => 'Activez le mode {adminLabel} dans votre profil pour modifier cet affichage.', 'context' => 'Card description shown when admin mode is required for structure display settings.'],
        'parameters.index.card.structure_display.admin_mode_cta' => ['text' => 'Mode {adminLabel} requis', 'context' => 'Card action shown when admin mode is required for structure display settings.'],
        'parameters.index.card.server_admin.title' => ['text' => 'Admin du serveur', 'context' => 'Card title used to open the server administration settings popup from the settings hub.'],
        'parameters.index.card.server_admin.eyebrow' => ['text' => 'Maintenance', 'context' => 'Small eyebrow label shown on the server administration card of the settings hub.'],
        'parameters.index.card.server_admin.description' => ['text' => 'Ouvrir les réglages globaux sensibles du fichier .env, hors configuration de la base de données.', 'context' => 'Card description used to open the sensitive server environment settings popup from the settings hub.'],
        'parameters.index.card.lexicon.title' => ['text' => 'Lexique', 'context' => 'Card title used to open the organization lexicon editor from the settings hub.'],
        'parameters.index.card.tensions.title' => ['text' => 'Types de tensions', 'context' => 'Card opening the organization tension catalog.'],
        'parameters.index.card.tensions.description' => ['text' => 'Définir les types de tensions et les champs de suivi de cette organisation.', 'context' => 'Description of the organization tension catalog card.'],
        'parameters.index.card.lexicon.eyebrow' => ['text' => 'Vocabulaire', 'context' => 'Small eyebrow label shown on the organization lexicon card.'],
        'parameters.index.card.lexicon.description' => ['text' => 'Adapter les termes utilisés dans l’interface de cette organisation.', 'context' => 'Card description used to open the organization lexicon editor.'],
        'parameters.index.card.lexicon.admin_mode_required' => ['text' => 'Activez le mode {adminLabel} dans votre profil pour ouvrir ce paramètre.', 'context' => 'Card description shown when an organization admin has not enabled admin mode for the organization lexicon editor.'],
        'parameters.index.card.lexicon.admin_mode_cta' => ['text' => 'Mode {adminLabel} requis', 'context' => 'Card action shown when admin mode is required for the organization lexicon editor.'],
        'parameters.index.drawer.loading' => ['text' => 'Chargement...', 'context' => 'Loading placeholder shown while a nested settings drawer is fetching its content.'],
        'parameters.index.drawer.error' => ['text' => 'Impossible de charger ce module.', 'context' => 'Error shown inside the nested settings drawer when the requested content cannot be loaded.'],
        'parameters.index.action.close' => ['text' => 'Fermer', 'context' => 'Close button label used in the nested settings drawer header.'],
    ];

    return $sourceLang;
}

function omoParametersIndexLang()
{
    static $lang = null;

    if ($lang === null) {
        $lang = omoLoadTranslationBundle('omo_parameters_index', omoParametersIndexSourceLang());
    }

    return $lang;
}

function omoParametersIndexT($key, array $replace = [])
{
    return t($key, $replace, omoParametersIndexLang(), omoParametersIndexSourceLang());
}

function omoServerEnvSourceLang()
{
    static $sourceLang = null;

    if (is_array($sourceLang)) {
        return $sourceLang;
    }

    $sourceLang = [
        'parameters.server_env.auth.required_title' => ['text' => 'Connexion requise', 'context' => 'Title shown in the server environment popup when the user is not connected.'],
        'parameters.server_env.auth.required_message' => ['text' => 'Connectez-vous pour accéder à ce panneau.', 'context' => 'Message shown in the server environment popup when the user is not connected.'],
        'parameters.server_env.auth.forbidden_title' => ['text' => 'Accès refusé', 'context' => 'Title shown in the server environment popup when the current user is not a site admin.'],
        'parameters.server_env.auth.forbidden_message' => ['text' => "Ce panneau est réservé à l'admin du serveur.", 'context' => 'Message shown in the server environment popup when the current user is not a site admin.'],
        'parameters.server_env.hero.eyebrow' => ['text' => 'Configuration sensible', 'context' => 'Small eyebrow shown above the server environment popup title.'],
        'parameters.server_env.hero.title' => ['text' => 'Admin du serveur', 'context' => 'Main title of the server environment popup.'],
        'parameters.server_env.hero.description' => ['text' => "Ce panneau permet de compléter les variables globales du fichier d'environnement hors base de données, comme Telegram, Patreon, IA, SMTP ou GitHub.", 'context' => 'Intro text shown in the server environment popup.'],
        'parameters.server_env.hero.target' => ['text' => 'Fichier cible : {target}', 'context' => 'Badge showing the target .env file edited by the server environment popup.'],
        'parameters.server_env.hero.unlock_ttl' => ['text' => 'Vérification valable {minutes} min', 'context' => 'Badge showing how long the password confirmation remains valid in the server environment popup.'],
        'parameters.server_env.password.unavailable_title' => ['text' => 'Mot de passe indisponible', 'context' => 'Title shown when the current account has no local password for server environment editing.'],
        'parameters.server_env.password.unavailable_message' => ['text' => "Ce compte n'a pas de mot de passe local vérifiable. L'édition de {target} via ce panneau est donc bloquée pour le moment.", 'context' => 'Message shown when the current account has no local password for server environment editing.'],
        'parameters.server_env.unlock.title' => ['text' => 'Vérifier votre identité', 'context' => 'Title shown before unlocking the server environment popup form.'],
        'parameters.server_env.unlock.description' => ['text' => "Avant d'afficher le formulaire, saisissez le mot de passe du compte connecté. Cela déverrouille temporairement l'édition de ce panneau.", 'context' => 'Intro text shown before unlocking the server environment popup form.'],
        'parameters.server_env.unlock.password_label' => ['text' => 'Mot de passe actuel', 'context' => 'Label of the password field used to unlock the server environment popup.'],
        'parameters.server_env.unlock.submit' => ['text' => 'Ouvrir le formulaire', 'context' => 'Submit button label used to unlock the server environment popup form.'],
        'parameters.server_env.edit.title' => ['text' => 'Modifier {target}', 'context' => 'Title shown above the editable .env form.'],
        'parameters.server_env.edit.secret_hint' => ['text' => 'Les champs secrets restent masqués. Si vous laissez un champ secret vide, la valeur actuelle est conservée.', 'context' => 'Hint shown above the editable .env form.'],
        'parameters.server_env.secret.configured' => ['text' => 'Déjà configuré', 'context' => 'Status label shown next to a configured secret field in the server environment popup.'],
        'parameters.server_env.secret.empty' => ['text' => 'Non renseigné', 'context' => 'Status label shown next to an empty secret field in the server environment popup.'],
        'parameters.server_env.action.close' => ['text' => 'Fermer', 'context' => 'Close button label used in the server environment popup.'],
        'parameters.server_env.action.save' => ['text' => 'Enregistrer {target}', 'context' => 'Submit button label used to save the editable .env form.'],
        'parameters.server_env.action.test_connection' => ['text' => 'Tester la connexion', 'context' => 'Button used to test a collaborative service connection before saving it.'],
        'parameters.server_env.feedback.invalid_response' => ['text' => 'Réponse invalide.', 'context' => 'Error shown when the server environment popup receives an invalid JSON response.'],
        'parameters.server_env.feedback.unlock_failed' => ['text' => 'Vérification impossible.', 'context' => 'Error shown when the password verification failed unexpectedly in the server environment popup.'],
        'parameters.server_env.feedback.unlock_success' => ['text' => 'Vérification effectuée.', 'context' => 'Success message shown after unlocking the server environment popup form.'],
        'parameters.server_env.feedback.operation_done' => ['text' => 'Opération terminée.', 'context' => 'Generic fallback message shown after saving the server environment popup form.'],
        'parameters.server_env.feedback.save_failed' => ['text' => "Impossible d'enregistrer le fichier {target}.", 'context' => 'Error shown when saving the .env file failed unexpectedly in the server environment popup.'],
        'parameters.server_env.feedback.test_failed' => ['text' => 'Test de connexion impossible.', 'context' => 'Error shown when a connection test request failed unexpectedly in the server environment popup.'],
        'parameters.server_env.tabs.aria' => ['text' => 'Services et paramètres du serveur', 'context' => 'Accessible label for the server configuration tabs.'],
        'parameters.server_env.technical.title' => ['text' => 'Réglages techniques', 'context' => 'Title of the collapsed advanced settings accordion below the service tabs.'],
        'parameters.server_env.technical.badge' => ['text' => 'Accès sensibles', 'context' => 'Visible warning badge on the technical settings accordion.'],
        'parameters.server_env.technical.toggle' => ['text' => 'Ouvrir ou fermer les réglages techniques', 'context' => 'Accessible label for the technical settings accordion toggle.'],
        'parameters.server_env.technical.warning' => ['text' => 'Ces réglages agissent sur le fonctionnement du site. Modifier les accès MySQL peut interrompre l’accès à l’application. Remplacer une clé de chiffrement peut rendre les données existantes illisibles. Sauvegardez la configuration avant toute modification.', 'context' => 'Persistent warning explaining the consequences of changing database and encryption settings.'],
        'parameters.server_env.technical.enable_database' => ['text' => 'Je souhaite modifier les accès MySQL de cette installation', 'context' => 'Explicit action unlocking database credentials for editing.'],
        'parameters.server_env.error.invalid_numeric_field' => ['text' => 'La valeur numérique de {label} est invalide.', 'context' => 'Invalid numeric environment setting.'],
        'parameters.server_env.error.invalid_email_field' => ['text' => 'L’adresse e-mail de {label} est invalide.', 'context' => 'Invalid email environment setting.'],
        'parameters.server_env.error.invalid_url_field' => ['text' => 'L’adresse de {label} est invalide.', 'context' => 'Invalid URL environment setting.'],
        'parameters.server_env.error.invalid_public_url' => ['text' => 'L’adresse publique doit être une origine HTTPS sans chemin ni paramètre. HTTP est réservé à localhost et 127.0.0.1.', 'context' => 'Invalid canonical origin used in security email links.'],
        'parameters.server_env.error.invalid_jitsi' => ['text' => 'Renseignez une origine HTTPS Jitsi, un identifiant JWT, un domaine XMPP et une clé de signature d’au moins 32 caractères.', 'context' => 'Invalid or incomplete enabled Jitsi JWT configuration.'],
        'parameters.server_env.tabs.ai' => ['text' => 'IA', 'context' => 'Server configuration tab for text, translation and audio services.'],
        'parameters.server_env.error.ai_provider_key' => ['text' => 'Saisissez la clé API du fournisseur choisi lorsque vous changez de fournisseur de texte ou d’adresse API.', 'context' => 'Prevent sending an existing secret to a different AI provider or API address.'],
        'parameters.server_env.error.transcription_provider_key' => ['text' => 'Saisissez la clé API du service choisi lorsque vous changez de fournisseur de transcription.', 'context' => 'Prevent sending an existing audio secret to a different provider.'],
        'parameters.server_env.error.ai_model_required' => ['text' => 'Indiquez le modèle principal du fournisseur de texte choisi.', 'context' => 'Claude, Mistral and compatible APIs require an explicit main model identifier.'],
        'parameters.server_env.error.ai_base_url' => ['text' => 'Indiquez une adresse de base HTTPS valide, sans identifiants, paramètres ni suffixe /chat/completions.', 'context' => 'Validation of the custom OpenAI-compatible API base URL.'],
        'parameters.server_env.tabs.documents' => ['text' => 'Documents', 'context' => 'Short shared tab label for EtherCalc and Etherpad connection settings.'],
        'parameters.server_env.section.github.title' => ['text' => 'GitHub', 'context' => 'Title of the GitHub connection tab.'],
        'parameters.server_env.section.github.intro' => ['text' => 'Dépôt et identité technique utilisés pour envoyer les signalements de bugs.', 'context' => 'Description of the GitHub connection settings.'],
        'parameters.server_env.section.patreon.title' => ['text' => 'Patreon', 'context' => 'Title of the Patreon connection tab.'],
        'parameters.server_env.section.patreon.intro' => ['text' => 'Connexion des comptes Patreon, campagne soutenue et accès du créateur.', 'context' => 'Description of the Patreon connection settings.'],
        'parameters.server_env.section.telegram.title' => ['text' => 'Telegram', 'context' => 'Title of the Telegram connection tab.'],
        'parameters.server_env.section.telegram.intro' => ['text' => 'Identité du bot et protection des appels entrants du webhook.', 'context' => 'Description of the Telegram connection settings.'],
        'parameters.server_env.section.maps.title' => ['text' => 'Cartographie', 'context' => 'Title of the mapping settings tab.'],
        'parameters.server_env.section.maps.intro' => ['text' => 'Clé utilisée pour afficher les fonds de carte Stadia Maps.', 'context' => 'Description of the mapping settings.'],
        'parameters.server_env.field.TELEGRAM_WEBHOOK_SECRET.label' => ['text' => 'Secret du webhook Telegram', 'context' => 'Label for the Telegram webhook authentication secret.'],
        'parameters.server_env.field.TELEGRAM_WEBHOOK_SECRET.help' => ['text' => 'Secret choisi pour protéger les appels du bot : 32 à 256 caractères, lettres, chiffres, tirets ou underscores. La même valeur doit être enregistrée auprès de Telegram avec setWebhook et son paramètre secret_token. Modifier ce champ ne réenregistre pas le webhook. Laissez vide pour conserver le secret actuel.', 'context' => 'Explain how the webhook secret is chosen, registered and retained.'],
        'parameters.server_env.error.invalid_telegram_webhook_secret' => ['text' => 'Le secret du webhook Telegram doit contenir 32 à 256 lettres, chiffres, tirets ou underscores.', 'context' => 'Validation error for the Telegram webhook secret.'],
        'parameters.server_env.section.general.title' => ['text' => 'Paramètres généraux', 'context' => 'Title of the general section in the server environment editor.'],
        'parameters.server_env.section.general.intro' => ['text' => 'Réglages globaux du site visibles sur plusieurs pages.', 'context' => 'Intro of the general section in the server environment editor.'],
        'parameters.server_env.section.etherpad.title' => ['text' => 'Etherpad', 'context' => 'Title of the Etherpad section in the server environment editor.'],
        'parameters.server_env.section.etherpad.intro' => ['text' => 'Connexion globale au serveur Etherpad utilisé par les documents collaboratifs.', 'context' => 'Intro of the Etherpad section in the server environment editor.'],
        'parameters.server_env.section.ethercalc.title' => ['text' => 'EtherCalc', 'context' => 'Title of the EtherCalc section in the server environment editor.'],
        'parameters.server_env.section.ethercalc.intro' => ['text' => 'Connexion globale au serveur EtherCalc utilisé par les tableurs collaboratifs.', 'context' => 'Intro of the EtherCalc section in the server environment editor.'],
        'parameters.server_env.section.spacedeck.title' => ['text' => 'SpaceDeck', 'context' => 'Title of the SpaceDeck section in the server environment editor.'],
        'parameters.server_env.section.spacedeck.intro' => ['text' => 'Connexion globale au serveur de tableaux blancs collaboratifs.', 'context' => 'Intro of the SpaceDeck section in the server environment editor.'],
        'parameters.server_env.section.mail.title' => ['text' => 'E-mail', 'context' => 'Title of the mail section in the server environment editor.'],
        'parameters.server_env.section.mail.intro' => ['text' => 'Configuration SMTP générale du serveur.', 'context' => 'Intro of the mail section in the server environment editor.'],
        'parameters.server_env.field.SITE_TITLE.label' => ['text' => 'Titre du site', 'context' => 'Label of the SITE_TITLE field in the server environment editor.'],
        'parameters.server_env.field.HOME_TITLE.label' => ['text' => "Titre de la page d'accueil", 'context' => 'Label of the HOME_TITLE field in the server environment editor.'],
        'parameters.server_env.field.APP_LANG.label' => ['text' => 'Langue par défaut', 'context' => 'Label of the APP_LANG field in the server environment editor.'],
        'parameters.server_env.field.ORGANIZATION_SUBDOMAIN_ROUTING.label' => ['text' => 'Sous-domaines par organisation', 'context' => 'Label of the ORGANIZATION_SUBDOMAIN_ROUTING field in the server environment editor.'],
        'parameters.server_env.field.ORGANIZATION_SUBDOMAIN_ROUTING.help' => ['text' => "Active les URL du type orgname.domaine.com. Cela demande une configuration spéciale de l'hébergement, avec DNS wildcard et serveur web capable d'accepter les sous-domaines.", 'context' => 'Help text of the ORGANIZATION_SUBDOMAIN_ROUTING field in the server environment editor.'],
        'parameters.server_env.field.COOKIE_SCOPE_MODE.label' => ['text' => 'Portée des cookies', 'context' => 'Label of the COOKIE_SCOPE_MODE field in the server environment editor.'],
        'parameters.server_env.field.COOKIE_SCOPE_MODE.help' => ['text' => 'Auto isole par défaut dev, bêta et deploy en host-only. Environment partage dans *.dev.domaine.tld. Parent partage dans *.domaine.tld. Host force un cookie limité au host courant.', 'context' => 'Help text of the COOKIE_SCOPE_MODE field in the server environment editor.'],
        'parameters.server_env.field.COOKIE_ROOT_HOST.label' => ['text' => 'Racine cookies', 'context' => 'Label of the COOKIE_ROOT_HOST field in the server environment editor.'],
        'parameters.server_env.field.COOKIE_ROOT_HOST.help' => ['text' => 'Optionnel. Si renseigné, force le partage des cookies à cette racine exacte, par exemple dev.opengov.tools pour partager entre dev.opengov.tools et *.dev.opengov.tools sans toucher à la prod.', 'context' => 'Help text of the COOKIE_ROOT_HOST field in the server environment editor.'],
        'parameters.server_env.field.ETHERPAD_URL.label' => ['text' => 'Adresses Etherpad', 'context' => 'Label of the ETHERPAD_URL field in the server environment editor.'],
        'parameters.server_env.field.ETHERPAD_URL.help' => ['text' => 'Une ou plusieurs adresses de base séparées par des virgules, sans /p/ ni /api/. OMO choisit celle qui correspond au domaine du site.', 'context' => 'Help text of the ETHERPAD_URL field in the server environment editor.'],
        'parameters.server_env.field.ETHERPAD_API_KEY.label' => ['text' => 'Clé API Etherpad', 'context' => 'Label of the ETHERPAD_API_KEY field in the server environment editor.'],
        'parameters.server_env.field.ETHERPAD_API_VERSION.label' => ['text' => 'Version de l’API Etherpad', 'context' => 'Label of the ETHERPAD_API_VERSION field in the server environment editor.'],
        'parameters.server_env.field.ETHERPAD_API_VERSION.help' => ['text' => 'Version renvoyée par le point d’entrée /api du serveur Etherpad.', 'context' => 'Help text of the ETHERPAD_API_VERSION field in the server environment editor.'],
        'parameters.server_env.field.ETHERPAD_COOKIE_DOMAIN.label' => ['text' => 'Domaine de partage des cookies', 'context' => 'Label of the ETHERPAD_COOKIE_DOMAIN field in the server environment editor.'],
        'parameters.server_env.field.ETHERPAD_COOKIE_DOMAIN.help' => ['text' => 'Optionnel. OMO déduit normalement le domaine du cookie de l’adresse Etherpad choisie.', 'context' => 'Help text of the ETHERPAD_COOKIE_DOMAIN field in the server environment editor.'],
        'parameters.server_env.field.ETHERCALC_URL.label' => ['text' => 'URL publique EtherCalc', 'context' => 'Label of the ETHERCALC_URL field in the server environment editor.'],
        'parameters.server_env.field.ETHERCALC_URL.help' => ['text' => 'Adresse de base du serveur EtherCalc, sans le nom de la feuille.', 'context' => 'Help text of the ETHERCALC_URL field in the server environment editor.'],
        'parameters.server_env.field.ETHERCALC_INTERNAL_URL.label' => ['text' => 'URL interne EtherCalc', 'context' => 'Label of the ETHERCALC_INTERNAL_URL field in the server environment editor.'],
        'parameters.server_env.field.ETHERCALC_INTERNAL_URL.help' => ['text' => 'Optionnel. Utilisé uniquement par le serveur OMO pour joindre EtherCalc dans le même réseau. Laissez vide dans les autres cas.', 'context' => 'Help text of the ETHERCALC_INTERNAL_URL field in the server environment editor.'],
        'parameters.server_env.field.ETHERCALC_KEY.label' => ['text' => 'Clé EtherCalc', 'context' => 'Label of the ETHERCALC_KEY field in the server environment editor.'],
        'parameters.server_env.field.SPACEDECK_URL.label' => ['text' => 'URL publique SpaceDeck', 'context' => 'Label of the SPACEDECK_URL field in the server environment editor.'],
        'parameters.server_env.field.SPACEDECK_URL.help' => ['text' => 'Adresse HTTPS ouverte dans les iframes OMO, sans le nom du tableau.', 'context' => 'Help text of the SPACEDECK_URL field in the server environment editor.'],
        'parameters.server_env.field.SPACEDECK_INTERNAL_URL.label' => ['text' => 'URL interne SpaceDeck', 'context' => 'Label of the SPACEDECK_INTERNAL_URL field in the server environment editor.'],
        'parameters.server_env.field.SPACEDECK_INTERNAL_URL.help' => ['text' => 'Optionnel. Utilisé par OMO pour créer et supprimer les tableaux. Laissez vide pour utiliser l’URL publique.', 'context' => 'Help text of the SPACEDECK_INTERNAL_URL field in the server environment editor.'],
        'parameters.server_env.field.SPACEDECK_PROVISIONING_TOKEN.label' => ['text' => 'Jeton de provisioning SpaceDeck', 'context' => 'Label of the SPACEDECK_PROVISIONING_TOKEN field in the server environment editor.'],
        'parameters.server_env.field.SPACEDECK_PROVISIONING_TOKEN.help' => ['text' => 'Jeton privé configuré sur le VPS. Il permet à OMO de créer et supprimer les tableaux.', 'context' => 'Help text of the SPACEDECK_PROVISIONING_TOKEN field in the server environment editor.'],
        'parameters.server_env.field.SPACEDOCK_EXTERNAL_ACCESS_SECRET.label' => ['text' => 'Clé de signature des accès', 'context' => 'Label of the SPACEDOCK_EXTERNAL_ACCESS_SECRET field in the server environment editor.'],
        'parameters.server_env.field.SPACEDOCK_EXTERNAL_ACCESS_SECRET.help' => ['text' => 'Clé privée longue et aléatoire, utilisée par OMO pour signer les accès de lecture et d’édition.', 'context' => 'Help text of the SPACEDOCK_EXTERNAL_ACCESS_SECRET field in the server environment editor.'],
        'parameters.server_env.field.MAIL_HOST.label' => ['text' => 'Serveur SMTP', 'context' => 'Label of the MAIL_HOST field in the server environment editor.'],
        'parameters.server_env.field.MAIL_PORT.label' => ['text' => 'Port SMTP', 'context' => 'Label of the MAIL_PORT field in the server environment editor.'],
        'parameters.server_env.field.MAIL_SECURE.label' => ['text' => 'Sécurité SMTP', 'context' => 'Label of the MAIL_SECURE field in the server environment editor.'],
        'parameters.server_env.field.MAIL_SECURE.placeholder' => ['text' => 'SSL, tls ou vide', 'context' => 'Placeholder of the MAIL_SECURE field in the server environment editor.'],
        'parameters.server_env.field.MAIL_AUTH.label' => ['text' => 'Authentification SMTP', 'context' => 'Label of the MAIL_AUTH field in the server environment editor.'],
        'parameters.server_env.field.MAIL_CHARSET.label' => ['text' => 'Jeu de caractères e-mail', 'context' => 'Label of the MAIL_CHARSET field in the server environment editor.'],
        'parameters.server_env.field.MAIL_USER.label' => ['text' => 'Utilisateur SMTP', 'context' => 'Label of the MAIL_USER field in the server environment editor.'],
        'parameters.server_env.field.MAIL_PASS.label' => ['text' => 'Mot de passe SMTP', 'context' => 'Label of the MAIL_PASS field in the server environment editor.'],
        'parameters.server_env.field.STADIA_MAPS_API_KEY.label' => ['text' => 'Clé Stadia Maps', 'context' => 'Label of the STADIA_MAPS_API_KEY field in the server environment editor.'],
        'parameters.server_env.field.TELEGRAM_BOT_TOKEN.label' => ['text' => 'Token Telegram', 'context' => 'Label of the TELEGRAM_BOT_TOKEN field in the server environment editor.'],
        'parameters.server_env.field.PATREON_CLIENT_ID.label' => ['text' => 'Client ID Patreon', 'context' => 'Label of the PATREON_CLIENT_ID field in the server environment editor.'],
        'parameters.server_env.field.PATREON_CLIENT_SECRET.label' => ['text' => 'Client secret Patreon', 'context' => 'Label of the PATREON_CLIENT_SECRET field in the server environment editor.'],
        'parameters.server_env.field.PATREON_CONNECT_URL.label' => ['text' => 'URL centrale de connexion Patreon', 'context' => 'Label of the PATREON_CONNECT_URL field in the server environment editor.'],
        'parameters.server_env.field.PATREON_CONNECT_URL.help' => ['text' => 'Adresse OMO du serveur qui gère les connexions Patreon, par exemple https://omo2.org/common/patreon_connect.php. Utilisez la même URL sur les sites qui partagent cette connexion. Ce n’est pas l’adresse de votre page Patreon.', 'context' => 'Help text of the PATREON_CONNECT_URL field in the server environment editor.'],
        'parameters.server_env.field.PATREON_CONNECT_ALLOWED_ORIGINS.label' => ['text' => 'Domaines de retour Patreon autorisés', 'context' => 'Label of the PATREON_CONNECT_ALLOWED_ORIGINS field in the server environment editor.'],
        'parameters.server_env.field.PATREON_CONNECT_ALLOWED_ORIGINS.help' => ['text' => 'Liste d’origines HTTPS séparées par des virgules. https://*.dev.opengov.tools autorise ses sous-domaines ; ajoutez aussi https://dev.opengov.tools pour le domaine principal.', 'context' => 'Help text of the PATREON_CONNECT_ALLOWED_ORIGINS field in the server environment editor.'],
        'parameters.server_env.field.PATREON_REDIRECT_URI.label' => ['text' => 'Redirect URI Patreon', 'context' => 'Label of the PATREON_REDIRECT_URI field in the server environment editor.'],
        'parameters.server_env.field.PATREON_CREATOR_CAMPAIGN_ID.label' => ['text' => 'Campaign ID Patreon', 'context' => 'Label of the PATREON_CREATOR_CAMPAIGN_ID field in the server environment editor.'],
        'parameters.server_env.field.PATREON_CREATOR_USER_ID.label' => ['text' => 'ID utilisateur Patreon du créateur', 'context' => 'Server setting for the verified Patreon creator identity allowed to use AI without a contribution.'],
        'parameters.server_env.field.PATREON_CREATOR_USER_ID.help' => ['text' => 'Dans OMO, ouvrez Mon profil > Patreon, connectez votre compte puis cliquez sur Synchroniser si nécessaire. Copiez le code affiché sous ID utilisateur Patreon. Ce n’est ni votre nom public, ni votre e-mail, ni l’ID de campagne ou l’ID OMO. Ce compte relié aura accès à l’IA sans contribution. Vide : aucune exception.', 'context' => 'Where to obtain the numeric verified creator identity without collecting additional Patreon data.'],
        'parameters.server_env.error.invalid_patreon_creator_user_id' => ['text' => 'L’ID utilisateur Patreon du créateur doit être un identifiant numérique strictement positif.', 'context' => 'Validation error for a malformed Patreon creator user ID in server settings.'],
        'parameters.server_env.field.PATREON_USER_AGENT.label' => ['text' => 'User-Agent Patreon', 'context' => 'Label of the PATREON_USER_AGENT field in the server environment editor.'],
        'parameters.server_env.field.GITHUB_BUGREPORT_TOKEN.label' => ['text' => 'Token GitHub bug report', 'context' => 'Label of the GITHUB_BUGREPORT_TOKEN field in the server environment editor.'],
        'parameters.server_env.field.GITHUB_BUGREPORT_REPO_OWNER.label' => ['text' => 'Repository owner GitHub', 'context' => 'Label of the GITHUB_BUGREPORT_REPO_OWNER field in the server environment editor.'],
        'parameters.server_env.field.GITHUB_BUGREPORT_REPO_NAME.label' => ['text' => 'Repository name GitHub', 'context' => 'Label of the GITHUB_BUGREPORT_REPO_NAME field in the server environment editor.'],
        'parameters.server_env.field.GITHUB_BUGREPORT_LABELS.label' => ['text' => 'Labels GitHub', 'context' => 'Label of the GITHUB_BUGREPORT_LABELS field in the server environment editor.'],
        'parameters.server_env.field.GITHUB_BUGREPORT_USER_AGENT.label' => ['text' => 'User-Agent GitHub', 'context' => 'Label of the GITHUB_BUGREPORT_USER_AGENT field in the server environment editor.'],
        'parameters.server_env.field.SITE_UPDATE_GITHUB_TOKEN.label' => ['text' => 'Token GitHub pour les descriptions des mises à jour', 'context' => 'Optional read token for private repository pull request descriptions.'],
        'parameters.server_env.field.secret_keep.help' => ['text' => 'Laissez vide pour conserver la valeur actuelle.', 'context' => 'Help text shown under secret fields in the server environment editor.'],
        'parameters.server_env.field.help_label' => ['text' => 'Aide : {field}', 'context' => 'Accessible label for a server configuration field help bubble.'],
        'parameters.server_env.field.help_source' => ['text' => 'Ouvrir la documentation Patreon', 'context' => 'Link inside Patreon settings help bubbles to the official documentation.'],
        'parameters.server_env.field.PATREON_CLIENT_ID.help' => ['text' => 'Dans Patreon, ouvrez la page Clients & API Keys et sélectionnez votre application OAuth v2. Copiez son Client ID. Il identifie l’application, pas votre compte ni votre campagne. Configurez ces accès sur le serveur central de connexion.', 'context' => 'Where to obtain the OAuth application Client ID.'],
        'parameters.server_env.field.PATREON_CLIENT_SECRET.help' => ['text' => 'Sur la page Patreon Clients & API Keys, ouvrez la même application que pour le Client ID et copiez son Client Secret. Gardez ce secret privé. Laissez vide pour conserver la valeur actuelle.', 'context' => 'Where to obtain the OAuth Client Secret and how blank input preserves it.'],
        'parameters.server_env.field.PATREON_REDIRECT_URI.help' => ['text' => 'Adresse de retour à déclarer aussi dans votre application Patreon, par exemple https://omo2.org/common/patreon_callback.php. Si l’URL centrale de connexion est renseignée, OMO utilise automatiquement /common/patreon_callback.php sur ce domaine. Les deux adresses doivent correspondre.', 'context' => 'How to choose and register the callback URL for central Patreon OAuth.'],
        'parameters.server_env.field.PATREON_CREATOR_CAMPAIGN_ID.help' => ['text' => 'Code numérique de la campagne soutenue. Il est renvoyé comme id par l’API Patreon /api/oauth2/v2/campaigns avec le jeton du créateur. Ce n’est ni le nom de la page Patreon, ni l’ID utilisateur du créateur. Conservez la valeur existante si la campagne ne change pas.', 'context' => 'Where to obtain the numeric campaign ID; distinguishes it from the creator user ID.'],
        'parameters.server_env.field.PATREON_USER_AGENT.help' => ['text' => 'Nom technique transmis à Patreon pour identifier les appels de votre site, par exemple OMO Patreon Sync. Vous choisissez ce texte ; aucune clé ni aucun identifiant Patreon n’est nécessaire ici.', 'context' => 'Explains the freely chosen API User-Agent value.'],
        'parameters.server_env.infomaniak.load' => ['text' => 'Actualiser les modèles', 'context' => 'Button directly below the Infomaniak token to load models for the entered product ID.'],
        'parameters.server_env.infomaniak.product_hint' => ['text' => 'Product ID numérique du produit AI Services, commun aux modèles de cette connexion. Recopiez-le depuis le Manager Infomaniak ; il sera conservé.', 'context' => 'Visible explanation next to the editable product identifier.'],
        'parameters.server_env.infomaniak.token_hint' => ['text' => 'Saisissez le Product ID et le token Infomaniak, puis cliquez sur Actualiser les modèles avant d’enregistrer. Laissez le token vide uniquement pour réutiliser un token Infomaniak déjà enregistré.', 'context' => 'Visible instructions next to the token; explicit product configuration before saving.'],
        'parameters.server_env.infomaniak.loading' => ['text' => 'Chargement des produits et modèles Infomaniak...', 'context' => 'Inline discovery progress, cleared when finished.'],
        'parameters.server_env.infomaniak.loaded' => ['text' => 'Modèles Infomaniak charges. Choisissez vos modèles puis enregistrez.', 'context' => 'Topbar notification after model discovery.'],
        'parameters.server_env.infomaniak.choose_product' => ['text' => 'Plusieurs produits sont disponibles : saisissez le Product ID voulu ou choisissez une suggestion, puis actualisez les modèles.', 'context' => 'Several detected products; use the editable product ID and native suggestions.'],
        'parameters.server_env.infomaniak.choose_model' => ['text' => 'Choisissez un modèle', 'context' => 'Main text model select placeholder.'],
        'parameters.server_env.infomaniak.main_model' => ['text' => 'Utiliser le modèle principal', 'context' => 'Empty translation model option.'],
        'parameters.server_env.infomaniak.product_required' => ['text' => 'Saisissez le Product ID Infomaniak, puis cliquez sur Actualiser les modèles sous le token avant d’enregistrer.', 'context' => 'Missing product: locate the input and explain discovery before saving.'],
        'parameters.server_env.infomaniak.verify_required' => ['text' => 'Rechargez les modèles Infomaniak pour valider le token, le produit et les modèles choisis.', 'context' => 'New Infomaniak configuration must match server-side discovery.'],
        'parameters.server_env.infomaniak.error.token_format' => ['text' => 'Le token contient des espaces ou des retours à la ligne à l’intérieur. Copiez uniquement le token API depuis le Manager Infomaniak, sans commande curl ni en-tete HTTP complet. Le préfixe Bearer seul est accepte.', 'context' => 'Local token format rejected before any provider API request.'],
        'parameters.server_env.infomaniak.error.token_length' => ['text' => 'La valeur saisie dépasse la taille maximale d’un token API. Copiez uniquement le token, sans la commande ou le document qui le contient.', 'context' => 'Token input exceeds the local size limit.'],
        'parameters.server_env.infomaniak.error.products' => ['text' => 'Aucun produit AI Services détecté. Saisissez directement son Product ID depuis le Manager Infomaniak puis actualisez les modèles.', 'context' => 'Automatic product discovery empty; manual configuration remains possible.'],
        'parameters.server_env.infomaniak.error.product' => ['text' => 'Ce Product ID est introuvable ou inaccessible avec ce token. Vérifiez le Product ID et les droits sur le produit AI Services.', 'context' => 'Product-specific endpoint returned not found.'],
        'parameters.server_env.infomaniak.error.product_format' => ['text' => 'Le Product ID Infomaniak doit être un entier positif, sans espace ni adresse URL.', 'context' => 'Explicit product identifier rejected before any API request.'],
        'parameters.server_env.infomaniak.audio_product_required' => ['text' => 'Renseignez le Product ID de transcription Infomaniak, ou celui du texte si Infomaniak est choisi pour les deux services.', 'context' => 'Missing audio product identifier with optional shared text product.'],
        'parameters.server_env.infomaniak.audio_token_required' => ['text' => 'Renseignez un token Infomaniak pour la transcription, ou configurez Infomaniak pour le texte afin de partager son token.', 'context' => 'Missing audio credentials with optional matching text-provider key.'],
        'parameters.server_env.infomaniak.error.models' => ['text' => 'Aucun modèle de texte disponible pour ce produit.', 'context' => 'No chat model available for the selected product.'],
        'parameters.server_env.infomaniak.error.connection' => ['text' => 'Impossible de charger les modèles Infomaniak. Vérifiez la connexion et réessayez ; les réglages enregistrés sont conservés.', 'context' => 'Generic safe discovery error.'],
        'parameters.server_env.infomaniak.error.token_missing' => ['text' => 'Saisissez le token Infomaniak dans le champ Clé API du fournisseur, puis cliquez sur Actualiser. Aucun token Infomaniak n’est enregistré.', 'context' => 'No entered token and no saved token belonging to Infomaniak.'],
        'parameters.server_env.infomaniak.error.token_invalid' => ['text' => 'Infomaniak refuse ce token (HTTP 401). Vérifiez sa valeur et sa validité dans le Manager Infomaniak.', 'context' => 'API token rejected by Infomaniak.'],
        'parameters.server_env.infomaniak.error.token_denied' => ['text' => 'Ce token ne donne pas accès a AI Services (HTTP 403). Vérifiez ses autorisations et vos droits techniques sur le produit dans le Manager Infomaniak.', 'context' => 'Infomaniak denied access to AI Services.'],
        'parameters.server_env.infomaniak.error.timeout' => ['text' => 'Le chargement Infomaniak a dépassé le délai d’attente. Réessayez avec Actualiser ; les réglages sont conservés.', 'context' => 'Bounded client or server discovery timeout.'],
        'parameters.server_env.infomaniak.error.rate_limit' => ['text' => 'Infomaniak limite temporairement les requêtes (HTTP 429). Attendez un moment puis cliquez sur Actualiser.', 'context' => 'Infomaniak rate limit without exposing upstream payloads.'],
        'parameters.server_env.infomaniak.error.response' => ['text' => 'Le serveur a renvoyé une réponse inattendue au lieu de la liste des modèles. Rechargez les réglages et réessayez ; si cela persiste, vérifiez les journaux du serveur.', 'context' => 'Invalid JSON, HTML login page or malformed discovery result.'],
        'parameters.server_env.infomaniak.error.network' => ['text' => 'La connexion avec le serveur OMO a échoué. Vérifiez votre connexion puis cliquez sur Actualiser.', 'context' => 'Browser fetch network failure.'],
        'parameters.server_env.infomaniak.error.http' => ['text' => 'Le chargement des modèles a échoué (HTTP {status}). Rechargez les réglages puis réessayez.', 'context' => 'HTTP endpoint error when no structured server message is available.'],
        'parameters.server_env.infomaniak.error.unlock' => ['text' => 'Le déverrouillage des réglages a expiré. Rouvrez les réglages du serveur et confirmez votre mot de passe avant de réessayer. Le token saisi ici n’a pas été enregistré.', 'context' => 'Expired admin unlock; do not silently reload and discard the entered token.'],
        'parameters.server_env.error.required' => ['text' => 'Connexion requise.', 'context' => 'JSON error returned when the current user is not connected to use the server environment endpoints.'],
        'parameters.server_env.error.forbidden' => ['text' => "Accès réservé à l'admin du serveur.", 'context' => 'JSON error returned when the current user is not allowed to use the server environment endpoints.'],
        'parameters.server_env.error.password_required' => ['text' => 'Veuillez renseigner votre mot de passe.', 'context' => 'JSON error returned when no password was provided to unlock the server environment endpoints.'],
        'parameters.server_env.error.password_unavailable' => ['text' => "Ce compte ne dispose pas de mot de passe local vérifiable.", 'context' => 'JSON error returned when the current account has no local password for the server environment endpoints.'],
        'parameters.server_env.error.password_invalid' => ['text' => 'Mot de passe invalide.', 'context' => 'JSON error returned when the provided password is invalid for the server environment endpoints.'],
        'parameters.server_env.status.unlocked' => ['text' => 'Vérification effectuée.', 'context' => 'JSON success message returned after unlocking the server environment endpoints.'],
        'parameters.server_env.error.unlock_required' => ['text' => 'Confirmation du mot de passe requise.', 'context' => 'JSON error returned when the server environment save endpoint requires a password confirmation.'],
        'parameters.server_env.status.saved' => ['text' => 'Le fichier {target} a été mis à jour.', 'context' => 'JSON success message returned after saving the server environment file.'],
        'parameters.server_env.error.invalid_field_value' => ['text' => 'La valeur choisie pour {label} est invalide.', 'context' => 'Validation error returned when a field value is invalid in the server environment editor.'],
        'parameters.server_env.error.invalid_etherpad_url' => ['text' => 'Chaque adresse Etherpad doit être une URL HTTP ou HTTPS valide.', 'context' => 'Validation error returned when an Etherpad URL is invalid in the server environment editor.'],
        'parameters.server_env.error.invalid_ethercalc_url' => ['text' => 'L’URL EtherCalc doit être une adresse HTTP ou HTTPS valide.', 'context' => 'Validation error returned when an EtherCalc URL is invalid in the server environment editor.'],
        'parameters.server_env.error.invalid_spacedeck_url' => ['text' => 'L’URL SpaceDeck doit être une adresse HTTP ou HTTPS valide.', 'context' => 'Validation error returned when a SpaceDeck URL is invalid in the server environment editor.'],
        'parameters.server_env.error.invalid_etherpad_api_version' => ['text' => 'La version de l’API Etherpad doit être numérique, par exemple 1.3.1.', 'context' => 'Validation error returned when the Etherpad API version is invalid in the server environment editor.'],
        'parameters.server_env.error.invalid_connection_service' => ['text' => 'Service de connexion invalide.', 'context' => 'Error returned when a connection test did not identify a supported server.'],
        'parameters.server_env.error.etherpad_connection_incomplete' => ['text' => 'Renseignez les adresses, la clé API et la version de l’API Etherpad avant le test.', 'context' => 'Error returned when the Etherpad connection test cannot run because settings are incomplete.'],
        'parameters.server_env.error.ethercalc_connection_incomplete' => ['text' => 'Renseignez l’URL publique et la clé EtherCalc avant le test.', 'context' => 'Error returned when the EtherCalc connection test cannot run because settings are incomplete.'],
        'parameters.server_env.error.spacedeck_connection_incomplete' => ['text' => 'Renseignez l’URL publique et le jeton de provisionnement SpaceDeck avant le test.', 'context' => 'Error returned when the SpaceDeck connection test cannot run because settings are incomplete.'],
        'parameters.server_env.error.connection_test_failed' => ['text' => 'La connexion avec {service} a échoué{reason}.', 'context' => 'Generic error returned when a server connection test failed.'],
        'parameters.server_env.error.connection_request_failed' => ['text' => 'La requête a échoué.', 'context' => 'Fallback error returned when the connection test request did not complete.'],
        'parameters.server_env.error.curl_required' => ['text' => 'cURL est requis pour tester cette connexion.', 'context' => 'Error returned when the PHP cURL extension is unavailable for a connection test.'],
        'parameters.server_env.status.etherpad_connection_ok' => ['text' => 'Connexion Etherpad vérifiée pour toutes les adresses : version de l’API et clé valides.', 'context' => 'Success message returned after valid Etherpad API connection tests.'],
        'parameters.server_env.status.ethercalc_connection_ok' => ['text' => 'Connexion EtherCalc vérifiée : l’URL publique, l’URL interne et la clé sont valides.', 'context' => 'Success message returned after a valid EtherCalc API connection test.'],
        'parameters.server_env.status.spacedeck_connection_ok' => ['text' => 'Connexion SpaceDeck vérifiée : l’URL et le jeton de provisionnement sont valides.', 'context' => 'Success message returned after a valid SpaceDeck API connection test.'],
        'parameters.server_env.error.read_failed' => ['text' => 'Impossible de lire le fichier {target}.', 'context' => 'Error returned when the server environment target file cannot be read.'],
        'parameters.server_env.error.write_failed' => ['text' => "Impossible d'écrire le fichier {target}. Vérifiez les permissions ou un montage Docker en lecture seule.", 'context' => 'Error returned when the server environment target file cannot be written.'],



        'parameters.server_env.option.boolean.true' => ['text' => 'Oui', 'context' => 'Yes option label used in boolean selects in the server environment editor.'],
        'parameters.server_env.option.boolean.false' => ['text' => 'Non', 'context' => 'No option label used in boolean selects in the server environment editor.'],
        'copy.l_url_etherpad_doit_etre_une_adresse_http_ou_https_valide' => ['text' => 'L’URL Etherpad doit être une adresse http ou https valide.', 'context' => 'Server setting validation in includes/server_env_admin.php'],
        'copy.l_url_ethercalc_doit_etre_une_adresse_http_ou_https_valide' => ['text' => 'L’URL EtherCalc doit être une adresse http ou https valide.', 'context' => 'Server setting validation in includes/server_env_admin.php'],
        'copy.l_url_spacedeck_doit_etre_une_adresse_http_ou_https_valide' => ['text' => 'L’URL SpaceDeck doit être une adresse http ou https valide.', 'context' => 'Server setting validation in includes/server_env_admin.php'],
        'copy.la_redirect_uri_patreon_doit_etre_une_url_absolue' => ['text' => 'La Redirect URI Patreon doit être une URL absolue.', 'context' => 'Server setting validation in includes/server_env_admin.php'],
        'copy.le_dossier_contenant_le_fichier_targetlabel_n_est_pas_accessible_en_ec' => ['text' => 'Le dossier contenant le fichier {targetLabel} n’est pas accessible en écriture.', 'context' => 'Server setting validation in includes/server_env_admin.php'],
        'copy.reponse_de_creation_invalide' => ['text' => 'réponse de création invalide', 'context' => 'Server setting validation in includes/server_env_admin.php'],
    ];

    $additionalFields = omoServerEnvAdditionalServiceFields();
    foreach (omoServerEnvAdditionalSections() as $sectionKey => $section) {
        $sourceLang['parameters.server_env.section.' . $sectionKey . '.title'] = ['text' => $section['title'], 'context' => 'Server configuration section title.'];
        $sourceLang['parameters.server_env.section.' . $sectionKey . '.intro'] = ['text' => $section['intro'], 'context' => 'Server configuration section description.'];
        $additionalFields[$sectionKey] = $section['fields'];
    }
    foreach ($additionalFields as $fields) {
        foreach ($fields as $key => $field) {
            foreach ($field['options'] ?? [] as $value => $label) {
                $sourceLang['parameters.server_env.field.' . $key . '.option.' . $value] = ['text' => $label, 'context' => 'Server environment choice for ' . $key];
            }
            $sourceLang['parameters.server_env.field.' . $key . '.label'] = ['text' => $field['label'], 'context' => 'Server environment field label: ' . $key];
            if (!empty($field['help'])) {
                $sourceLang['parameters.server_env.field.' . $key . '.help'] = ['text' => $field['help'], 'context' => 'Help explaining the server environment field: ' . $key];
            }
        }
    }

    return $sourceLang;
}

function omoServerEnvLang()
{
    static $lang = null;

    if ($lang === null) {
        $lang = omoLoadTranslationBundle('omo_parameters_server_env', omoServerEnvSourceLang());
    }

    return $lang;
}

function omoServerEnvT($key, array $replace = [])
{
    return t($key, $replace, omoServerEnvLang(), omoServerEnvSourceLang());
}

function omoSiteUpdateSourceLang()
{
    static $sourceLang = null;

    if (is_array($sourceLang)) {
        return $sourceLang;
    }

    $sourceLang = [
        'parameters.site_update.error.required' => ['text' => 'Connexion requise.', 'context' => 'JSON error returned when the current user is not connected to use the site update endpoints.'],
        'parameters.site_update.error.forbidden' => ['text' => "Accès réservé à l'admin du site.", 'context' => 'JSON error returned when the current user is not allowed to use the site update endpoints.'],
        'parameters.site_update.error.method_not_allowed' => ['text' => 'Méthode non autorisée.', 'context' => 'JSON error returned when the site update run endpoint is called with an unsupported HTTP method.'],
        'parameters.site_update.error.prepare_runtime' => ['text' => 'Impossible de préparer le dossier temporaire de mise à jour.', 'context' => 'Error returned when the site update runtime directory cannot be prepared.'],
        'parameters.site_update.error.exec_unavailable' => ['text' => 'Les commandes système sont indisponibles sur ce serveur.', 'context' => 'Error returned when the site update worker cannot use exec on the current server.'],
        'parameters.site_update.error.repo_access' => ['text' => "Impossible d'accéder au dossier du dépôt Git.", 'context' => 'Error returned when the site update worker cannot enter the Git repository.'],
        'parameters.site_update.status.already_running' => ['text' => 'Une mise à jour est déjà en cours.', 'context' => 'Message returned when a site update is already running.'],
        'parameters.site_update.error.remote_unreachable' => ['text' => 'Impossible de contacter le dépôt distant.', 'context' => 'Error returned when the site update worker cannot fetch the remote repository.'],
        'parameters.site_update.error.remote_commit' => ['text' => 'Impossible de déterminer le commit distant.', 'context' => 'Error returned when the site update worker cannot determine the remote commit.'],
        'parameters.site_update.status.available' => ['text' => 'Une mise à jour est disponible.', 'context' => 'Short message returned when a site update is available.'],
        'parameters.site_update.status.available_headline' => ['text' => 'Une mise à jour est disponible : {headline}', 'context' => 'Detailed message returned when a site update is available with a headline.'],
        'parameters.site_update.error.not_supported' => ['text' => "La mise à jour automatique n'est pas disponible sur ce serveur.", 'context' => 'Error returned when automatic site updates are not supported on the current server.'],
        'parameters.site_update.error.local_changes' => ['text' => 'Le dépôt contient des modifications locales. La mise à jour automatique est bloquée pour éviter un écrasement.', 'context' => 'Error returned when automatic site updates are blocked because the repository contains local changes.'],
        'parameters.site_update.status.running' => ['text' => 'Mise à jour en cours.', 'context' => 'Message returned when a site update has started.'],
        'parameters.site_update.status.already_current' => ['text' => 'Le site est déjà à jour.', 'context' => 'Message returned when the site is already up to date.'],
        'parameters.site_update.error.sync_failed' => ['text' => 'Impossible de synchroniser le code avec le dépôt distant.', 'context' => 'Error returned when Git reset failed during the site update.'],
        'parameters.site_update.status.migrations_running' => ['text' => 'Synchronisation du code terminée. Application des migrations en cours.', 'context' => 'Message returned after the code sync completed and SQL migrations are starting.'],
        'parameters.site_update.error.migrations_failed' => ['text' => 'Les migrations SQL ont échoué.', 'context' => 'Error returned when SQL migrations failed during the site update.'],
        'parameters.site_update.status.completed' => ['text' => 'La mise à jour du site est terminée.', 'context' => 'Message returned after the site update completed successfully.'],
        'parameters.site_update.banner.eyebrow' => ['text' => 'Admin du site', 'context' => 'Eyebrow shown in the site update banner.'],
        'parameters.site_update.banner.dismiss' => ['text' => 'Ignorer', 'context' => 'Dismiss button label used in the site update banner.'],
        'parameters.site_update.banner.install' => ['text' => 'Installer', 'context' => 'Primary action label used in the site update banner when an update is available.'],
        'parameters.site_update.banner.installing' => ['text' => 'Installation...', 'context' => 'Primary action label used in the site update banner while an update is being installed.'],
        'parameters.site_update.banner.retry' => ['text' => 'Réessayer', 'context' => 'Primary action label used in the site update banner after a failed installation attempt.'],
        'parameters.site_update.banner.running_title' => ['text' => 'Mise à jour en cours', 'context' => 'Banner title shown while a site update is running.'],
        'parameters.site_update.banner.running_message' => ['text' => 'Un autre admin est en train de synchroniser le site.', 'context' => 'Banner message shown when another admin is already running a site update.'],
        'parameters.site_update.banner.available_title_one' => ['text' => 'Nouvelle version disponible', 'context' => 'Banner title shown when a single site update is available.'],
        'parameters.site_update.banner.available_title_other' => ['text' => '{count} mises à jour disponibles', 'context' => 'Banner title shown when several site updates are available.'],
        'parameters.site_update.banner.available_message' => ['text' => 'Une version plus récente du site peut être installée maintenant.', 'context' => 'Fallback banner message shown when a site update is available.'],
        'parameters.site_update.banner.confirm' => ['text' => 'Installer la nouvelle version du site maintenant ?', 'context' => 'Confirmation message shown before launching the site update.'],
        'parameters.site_update.banner.install_message' => ['text' => 'Synchronisation du code et exécution des migrations SQL...', 'context' => 'Banner message shown while a site update is being installed.'],
        'parameters.site_update.banner.invalid_response' => ['text' => 'Réponse invalide.', 'context' => 'Error shown when the site update banner receives an invalid JSON response.'],
        'parameters.site_update.banner.failed' => ['text' => 'La mise à jour a échoué.', 'context' => 'Fallback error shown when launching the site update failed.'],
        'parameters.site_update.banner.completed_title' => ['text' => 'Mise à jour terminée', 'context' => 'Banner title shown after the site update completed successfully.'],
        'parameters.site_update.banner.already_current_title' => ['text' => 'Site déjà à jour', 'context' => 'Banner title shown when the site was already up to date.'],
        'parameters.site_update.banner.completed_message' => ['text' => 'La mise à jour du site est terminée.', 'context' => 'Fallback banner message shown after the site update completed successfully.'],
        'parameters.site_update.banner.failed_title' => ['text' => 'Mise à jour impossible', 'context' => 'Banner title shown after a failed site update attempt.'],
        'parameters.site_update.banner.failed_message' => ['text' => "La mise à jour du site a échoué.", 'context' => 'Fallback banner message shown after a failed site update attempt.'],
        'parameters.site_update.banner.meta.version_one' => ['text' => '1 version', 'context' => 'Meta pill shown in the site update banner when one remote version is pending.'],
        'parameters.site_update.banner.meta.version_other' => ['text' => '{count} versions', 'context' => 'Meta pill shown in the site update banner when several remote versions are pending.'],
        'parameters.site_update.banner.meta.remote_date' => ['text' => 'Dernière version : {date}', 'context' => 'Meta pill shown in the site update banner with the remote release date.'],
        'parameters.site_update.banner.meta.local_date' => ['text' => 'Version installée : {date}', 'context' => 'Meta pill shown in the site update banner with the installed local version date.'],

        'copy.php_cli_compatible_introuvable_configurez_site_update_php_binary_dans_' => ['text' => 'PHP CLI compatible introuvable. Configurez SITE_UPDATE_PHP_BINARY dans .env avec le chemin absolu du PHP CLI de même version que le site (pas php-fpm ni php-cgi).', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.impossible_d_acceder_au_dossier_du_depot_git' => ['text' => 'Impossible d’accéder au dossier du dépôt Git.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.impossible_de_lire_les_chemins_git_sans_alteration' => ['text' => 'Impossible de lire les chemins Git sans altération.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.lecture_incomplete_des_chemins_git' => ['text' => 'Lecture incomplète des chemins Git.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.behindcount_mises_a_jour_sont_disponibles' => ['text' => '{behindCount} mises à jour sont disponibles.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.behindcount_mises_a_jour_sont_disponibles_derniere_version_headline' => ['text' => '{behindCount} mises à jour sont disponibles. Dernière version : {headline}', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.impossible_de_verifier_les_fichiers_locaux_avant_la_mise_a_jour' => ['text' => 'Impossible de vérifier les fichiers locaux avant la mise à jour.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.caractere_de_controle_dans_le_nom' => ['text' => 'caractère de contrôle dans le nom', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.chemin_absolu_ou_segment_de_chemin_non_autorise' => ['text' => 'chemin absolu ou segment de chemin non autorisé', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.metadonnees_git_a_proteger_le_dossier_en_conflit_contient_peut_etre_un' => ['text' => 'métadonnées Git à protéger ; le dossier en conflit contient peut-être un dépôt imbriqué', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.chemin_refuse_context_displaypath_motif_reason_aucune_synchronisation_' => ['text' => 'Chemin refusé ({context}) : {displayPath}. Motif : {reason}. Aucune synchronisation lancée.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.mise_a_jour_refusee_le_depot_distant_contient_path_le_stockage_img_upl' => ['text' => 'Mise à jour refusée : le dépôt distant contient {path}. Le stockage img/upload doit rester hors de Git pour conserver les images et les liens vers le stockage partagé. Le mode force ne peut pas contourner cette protection.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.entree_git_distante_non_prise_en_charge_value' => ['text' => 'Entrée Git distante non prise en charge : {value}', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.lecture_incomplete_pendant_la_comparaison_locale' => ['text' => 'Lecture incomplète pendant la comparaison locale.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.un_lien_de_dossier_doit_etre_traite_manuellement_avant_la_mise_a_jour_' => ['text' => 'Un lien de dossier doit être traite manuellement avant la mise à jour : {relative}', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.un_sous_module_git_doit_etre_synchronise_manuellement_relative' => ['text' => 'Un sous-module Git doit être synchronise manuellement : {relative}', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.type_de_fichier_a_traiter_manuellement_relative' => ['text' => 'Type de fichier à traiter manuellement : {relative}', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.impossible_de_creer_le_dossier_de_sauvegarde_la_mise_a_jour_est_annule' => ['text' => 'Impossible de créer le dossier de sauvegarde. La mise à jour est annulée.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.configurez_runtime_log_dir_hors_de_la_racine_web_pour_les_sauvegardes_' => ['text' => 'Configurez RUNTIME_LOG_DIR hors de la racine web pour les sauvegardes de mise à jour.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.impossible_de_preparer_la_sauvegarde_la_mise_a_jour_est_annulee' => ['text' => 'Impossible de préparer la sauvegarde. La mise à jour est annulée.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.impossible_de_preparer_la_copie_de_sauvegarde_relative' => ['text' => 'Impossible de préparer la copie de sauvegarde : {relative}', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.impossible_de_sauvegarder_relative_aucune_synchronisation_lancee' => ['text' => 'Impossible de sauvegarder : {relative}. Aucune synchronisation lancée.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.la_sauvegarde_differe_du_fichier_local_relative_aucune_synchronisation' => ['text' => 'La sauvegarde diffère du fichier local : {relative}. Aucune synchronisation lancée.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.le_dossier_a_change_pendant_la_sauvegarde_relative_aucune_synchronisat' => ['text' => 'Le dossier a change pendant la sauvegarde : {relative}. Aucune synchronisation lancée.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.impossible_de_finaliser_la_sauvegarde_aucune_synchronisation_lancee' => ['text' => 'Impossible de finaliser la sauvegarde. Aucune synchronisation lancée.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.la_version_installee_ne_correspond_pas_aux_nouveautes_a_publier' => ['text' => 'La version installée ne correspond pas aux nouveautés a publier.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.la_mise_a_jour_automatique_n_est_pas_disponible_sur_ce_serveur' => ['text' => 'La mise à jour automatique n’est pas disponible sur ce serveur.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.la_version_installee_a_change_depuis_la_mise_a_jour_interrompue' => ['text' => 'La version installée a change depuis la mise à jour interrompue.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.des_fichiers_non_suivis_seraient_remplaces_vous_pouvez_forcer_la_mise_' => ['text' => 'Des fichiers non suivis seraient remplaces. Vous pouvez forcer la mise à jour : seuls les contenus différents de la version distante seront sauvegardes avant remplacement.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.synchronisation_du_code_terminee_installation_des_dependances_en_cours' => ['text' => 'Synchronisation du code terminée. Installation des dépendances en cours.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.l_installation_des_dependances_php_a_echoue' => ['text' => 'L’installation des dépendances PHP a échoué.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.installation_des_dependances_terminee_application_des_migrations_en_co' => ['text' => 'Installation des dépendances terminée. Application des migrations en cours.', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.la_mise_a_jour_du_site_est_terminee_value_value_2' => ['text' => 'La mise à jour du site est terminée.{value}{value_2}', 'context' => 'Interface text in includes/site_update_admin.php'],
        'copy.versions_de_mise_a_jour_invalides' => ['text' => 'Versions de mise à jour invalides.', 'context' => 'Interface text in includes/site_update_changelog.php'],
    ];

    return $sourceLang;
}

function omoSiteUpdateLang()
{
    static $lang = null;

    if ($lang === null) {
        $lang = omoLoadTranslationBundle('omo_parameters_site_update', omoSiteUpdateSourceLang());
    }

    return $lang;
}

function omoSiteUpdateT($key, array $replace = [])
{
    return t($key, $replace, omoSiteUpdateLang(), omoSiteUpdateSourceLang());
}

function omoHolonTemplateSourceLang()
{
    static $sourceLang = null;

    if (is_array($sourceLang)) {
        return $sourceLang;
    }

    $sourceLang = [
        'parameters.holon_templates.error.no_organization' => ['text' => "Aucune organisation n'est actuellement sélectionnée.", 'context' => 'Error shown when no organization is selected in the holon template editor.'],
        'parameters.holon_templates.error.organization_not_found' => ['text' => "L'organisation demandée est introuvable.", 'context' => 'Error shown when the selected organization cannot be loaded in the holon template editor.'],
            'parameters.holon_templates.error.structure_required' => ['text' => "Les modèles de structure sont disponibles uniquement lorsqu’une structure existe et que l’app Structure est activée.", 'context' => 'Error shown when the structure app is not available for the structural template editor.'],
        'parameters.holon_templates.error.admin_required' => ['text' => 'Cet éditeur est réservé aux admins de cette organisation.', 'context' => 'Error shown when a non-admin tries to access the holon template editor.'],
        'parameters.holon_templates.error.admin_mode_required' => ['text' => "Activez le mode Admin de l'organisation pour utiliser cet éditeur.", 'context' => 'Error shown when an organization admin has not enabled admin mode for the holon template editor.'],
            'parameters.holon_templates.error.discovery_mode' => ['text' => 'Les modèles de structure ne sont pas disponibles en mode découverte.', 'context' => 'Error shown when the structural template editor is unavailable in discovery mode.'],
        'parameters.holon_templates.header.organization_title' => ['text' => "Propriétés de l'organisation", 'context' => 'Header title shown in organization definition mode for the holon template editor.'],
            'parameters.holon_templates.header.organization_description' => ['text' => "Modifiez ici les propriétés, illustrations et réglages locaux de l’organisation, même sans modèle.", 'context' => 'Header description shown in organization definition mode for the structural template editor.'],
        'parameters.holon_templates.scope.aria' => ['text' => 'Portée des modèles', 'context' => 'ARIA label of the scope switch in the holon template editor.'],
        'parameters.holon_templates.scope.contextual' => ['text' => 'Local', 'context' => 'Contextual scope label in the holon template editor.'],
        'parameters.holon_templates.scope.children' => ['text' => 'Enfants directs', 'context' => 'Current holon and direct child scope label in the holon template editor.'],
        'parameters.holon_templates.scope.descendants' => ['text' => 'Descendants', 'context' => 'Descendant scope label in the holon template editor.'],
        'parameters.holon_templates.scope.note_contextual_prefix' => ['text' => 'Mode local :', 'context' => 'Prefix shown before the contextual scope note in the holon template editor.'],
        'parameters.holon_templates.scope.note_contextual' => ['text' => 'seuls les modèles utiles au contexte {contextName} sont affichés ici.', 'context' => 'Contextual scope note shown in the holon template editor.'],
        'parameters.holon_templates.scope.note_children_prefix' => ['text' => 'Mode enfants directs :', 'context' => 'Prefix shown before the direct child scope note in the holon template editor.'],
        'parameters.holon_templates.scope.note_children' => ['text' => 'les modèles définis dans {contextName} et ses enfants directs sont affichés ici.', 'context' => 'Direct child scope note shown in the holon template editor.'],
        'parameters.holon_templates.scope.note_descendants_prefix' => ['text' => 'Mode descendants :', 'context' => 'Prefix shown before the descendant scope note in the holon template editor.'],
        'parameters.holon_templates.scope.note_descendants' => ['text' => 'les modèles définis dans {contextName} et toute sa descendance sont affichés ici.', 'context' => 'Descendant scope note shown in the holon template editor.'],
        'parameters.holon_templates.scope.current_context_fallback' => ['text' => 'courant', 'context' => 'Fallback context name used in the contextual scope note of the holon template editor.'],
        'parameters.holon_templates.hero.current_context' => ['text' => 'Contexte actuel', 'context' => 'Eyebrow shown in the sidebar hero of the holon template editor.'],
            'parameters.holon_templates.hero.definition_mode' => ['text' => 'Ce panneau permet de modifier les définitions locales de cet élément existant.', 'context' => 'Sidebar description shown in organization definition mode for the structural template editor.'],
        'parameters.holon_templates.hero.template_mode' => ['text' => 'Créez une bibliothèque de modèles réutilisables pour les éléments de la structure.', 'context' => 'Sidebar description shown in template mode for the structural template editor.'],
        'parameters.holon_templates.action.new_model' => ['text' => 'Nouveau modèle', 'context' => 'Primary button label used to create a new root holon template.'],
        'parameters.holon_templates.action.new_submodel' => ['text' => 'Sous-modèle', 'context' => 'Secondary button label used to create a child holon template.'],
        'parameters.holon_templates.action.resize_columns' => ['text' => 'Ajuster la largeur des colonnes', 'context' => 'Accessible label for the draggable separator between the template tree and editor columns.'],
            'parameters.holon_templates.tree.current_holon' => ['text' => 'Élément édité', 'context' => 'Sidebar tree title shown in organization definition mode for the structural template editor.'],
        'parameters.holon_templates.tree.models' => ['text' => 'Arborescence des modèles', 'context' => 'Sidebar tree title shown in template mode for the holon template editor.'],
        'parameters.holon_templates.form.eyebrow' => ['text' => 'Édition', 'context' => 'Eyebrow shown above the form header in the holon template editor.'],
        'parameters.holon_templates.form.organization' => ['text' => 'Organisation', 'context' => 'Form title used in organization definition mode for the holon template editor.'],
        'parameters.holon_templates.form.new_model' => ['text' => 'Nouveau modèle', 'context' => 'Form title used when creating a new holon template.'],
        'parameters.holon_templates.form.organization_description' => ['text' => "Ajustez ici les propriétés locales de cette organisation.", 'context' => 'Form description shown in organization definition mode for the holon template editor.'],
        'parameters.holon_templates.form.new_model_description' => ['text' => "Choisissez un type de base, sa place dans l'arborescence et les propriétés qu'il transmettra.", 'context' => 'Form description shown when creating a new holon template.'],
            'parameters.holon_templates.section.holon' => ['text' => 'Élément', 'context' => 'Section title shown in organization definition mode for the structural template editor.'],
        'parameters.holon_templates.section.structure' => ['text' => 'Structure du modèle', 'context' => 'Section title shown in template mode for the holon template editor.'],
        'parameters.holon_templates.field.base_type' => ['text' => 'Type de base', 'context' => 'Label of the base type select in the holon template editor.'],
        'parameters.holon_templates.field.admin_min' => ['text' => 'Nombre minimum de {adminLabel}', 'context' => 'Label for the minimum number of administrators on a holon template.'],
        'parameters.holon_templates.field.admin_max' => ['text' => 'Nombre maximum de {adminLabel}', 'context' => 'Label for the maximum number of administrators on a holon template.'],
        'parameters.holon_templates.field.admin_max_placeholder' => ['text' => 'sans limite', 'context' => 'Placeholder for an unlimited administrator maximum.'],
        'parameters.holon_templates.field.admin_bound_inherited_placeholder' => ['text' => 'Hérité ({value})', 'context' => 'Placeholder showing an administrator bound inherited from a parent template.'],
		'parameters.holon_templates.field.lock_admin_min' => ['text' => 'Verrouiller le minimum', 'context' => 'Checkbox that prevents an instance from redefining the minimum number of administrators.'],
		'parameters.holon_templates.field.lock_admin_max' => ['text' => 'Verrouiller le maximum', 'context' => 'Checkbox that prevents an instance from redefining the maximum number of administrators.'],
        'parameters.holon_templates.field.inherits_from' => ['text' => 'Hérite de', 'context' => 'Label of the parent template select in the holon template editor.'],
            'parameters.holon_templates.field.associated_holon' => ['text' => 'Élément associé', 'context' => 'Label of the structural element a template is associated with in the structural template editor.'],
        'parameters.holon_templates.field.full_name' => ['text' => 'Nom complet', 'context' => 'Optional full display name of the organization holon.'],
        'parameters.holon_templates.field.full_name_help' => ['text' => 'Facultatif. Affiche dans la fiche contexte et les vues textuelles.', 'context' => 'Help for the organization holon full display name.'],
        'parameters.holon_templates.field.edit_denied' => ['text' => "Vous n'avez pas les droits de modification du holon.", 'context' => 'Tooltip on locked holon identity fields'],
        'parameters.holon_templates.field.name' => ['text' => 'Nom court', 'context' => 'Short display name of the organization holon, used in structure diagrams and navigation paths.'],
        'parameters.holon_templates.field.model_name' => ['text' => 'Nom du modèle', 'context' => 'Name label used in template mode for the holon template editor.'],
        'parameters.holon_templates.flag.visible' => ['text' => 'Visible', 'context' => 'Visibility checkbox label in the holon template editor.'],
        'parameters.holon_templates.flag.visible_help' => ['text' => 'Afficher ce modèle dans son contexte de définition.', 'context' => 'Visibility checkbox help in the structural template editor.'],
        'parameters.holon_templates.flag.mandatory' => ['text' => 'Obligatoire', 'context' => 'Mandatory checkbox label in the holon template editor.'],
        'parameters.holon_templates.flag.mandatory_help' => ['text' => 'Indique que les éléments enfants devront appliquer ce modèle.', 'context' => 'Mandatory checkbox help in the structural template editor.'],
        'parameters.holon_templates.flag.locked_name' => ['text' => 'Nom verrouillé', 'context' => 'Locked name checkbox label in the holon template editor.'],
        'parameters.holon_templates.flag.locked_name_help' => ['text' => 'Impose le même nom à toutes les instances de ce modèle.', 'context' => 'Locked name checkbox help in the holon template editor.'],
        'parameters.holon_templates.flag.unique' => ['text' => 'Unique', 'context' => 'Unique checkbox label in the holon template editor.'],
        'parameters.holon_templates.flag.unique_help' => ['text' => 'Limite à une seule application par élément parent.', 'context' => 'Unique checkbox help in the structural template editor.'],
        'parameters.holon_templates.flag.link' => ['text' => 'Lien', 'context' => 'Link checkbox label in the holon template editor.'],
        'parameters.holon_templates.flag.link_help' => ['text' => 'Associe cet élément au contexte parent.', 'context' => 'Link checkbox help in the structural template editor.'],
        'parameters.holon_templates.flag.admin_parent' => ['text' => '{adminLabel} parent', 'context' => 'Checkbox label for a role template whose administrators are administrators of the direct parent circle.'],
        'parameters.holon_templates.flag.admin_parent_help' => ['text' => 'Les {adminLabel} associés à cet élément sont aussi {adminLabel} du contexte parent.', 'context' => 'Help text for the parent administrator flag.'],
        'parameters.holon_templates.section.properties' => ['text' => 'Propriétés', 'context' => 'Properties section title in the holon template editor.'],
        'parameters.holon_templates.section.admin_bounds' => ['text' => '{adminLabel}', 'context' => 'Section title for administrator limits on a holon template.'],
        'parameters.holon_templates.section.admin_bounds_description' => ['text' => 'Le minimum est requis avant l’ajout d’un membre normal. Laissez le maximum vide pour ne pas limiter le nombre de {adminLabel}.', 'context' => 'Explanation for administrator limits on a holon template.'],
        'parameters.holon_templates.section.properties_description_organization' => ['text' => 'Ajoutez ici les propriétés directement portées par cette organisation.', 'context' => 'Properties section description shown in organization definition mode for the holon template editor.'],
        'parameters.holon_templates.section.properties_description_model' => ['text' => 'Ajoutez les propriétés visibles pour les éléments issus de ce modèle.', 'context' => 'Properties section description shown in template mode for the structural template editor.'],
        'parameters.holon_templates.action.add_property' => ['text' => 'Ajouter une propriété', 'context' => 'Button label used to add a property in the holon template editor.'],
        'parameters.holon_templates.section.permissions' => ['text' => 'Droits', 'context' => 'Permissions section title in the holon template editor.'],
        'parameters.holon_templates.section.permissions_description' => ['text' => 'Activez ici les droits portés par ce modèle et choisissez leurs portées.', 'context' => 'Permissions section description in the holon template editor.'],
        'parameters.holon_templates.section.appearance' => ['text' => 'Apparence', 'context' => 'Appearance section title in the holon template editor.'],
        'parameters.holon_templates.section.appearance_description' => ['text' => "La couleur et l'icône viennent après la définition des propriétés.", 'context' => 'Appearance section description in the holon template editor.'],
        'parameters.holon_templates.field.color' => ['text' => 'Couleur', 'context' => 'Color field label in the holon template editor.'],
        'parameters.holon_templates.field.unassigned_color' => ['text' => 'Si non attribué', 'context' => 'Unassigned role color field label in the holon template editor.'],
        'parameters.holon_templates.field.override' => ['text' => 'Redéfinir', 'context' => 'Checkbox label used to enable a local override in the holon template editor.'],
        'parameters.holon_templates.field.shared_media' => ['text' => 'Illustrations transmises', 'context' => 'Title shown above the transmitted media cards in the holon template editor.'],
        'parameters.holon_templates.field.icon' => ['text' => 'Icône', 'context' => 'Icon card title in the holon template editor.'],
        'parameters.holon_templates.field.locked_icon' => ['text' => 'Icône verrouillée', 'context' => 'Locked icon checkbox label in the holon template editor.'],
        'parameters.holon_templates.section.public_share' => ['text' => 'Partage public', 'context' => 'Public sharing section title shown in organization definition mode for the holon template editor.'],
        'parameters.holon_templates.section.public_share_description' => ['text' => "Ces champs servent uniquement quand l'organisation est partagée comme modèle réutilisable.", 'context' => 'Public sharing section description shown in organization definition mode for the holon template editor.'],
        'parameters.holon_templates.field.share_public' => ['text' => "Partager publiquement ce modèle d'organisation", 'context' => 'Public sharing checkbox label shown in organization definition mode for the holon template editor.'],
        'parameters.holon_templates.field.share_public_help' => ['text' => "Active un modèle d'organisation récupérable par d'autres personnes.", 'context' => 'Public sharing checkbox help shown in organization definition mode for the holon template editor.'],
        'parameters.holon_templates.field.public_model_name' => ['text' => 'Nom public du modèle', 'context' => 'Label of the public template name field in the holon template editor.'],
        'parameters.holon_templates.field.shared_model_media' => ['text' => 'Illustrations du modèle partagé', 'context' => 'Title shown above the public shared media cards in the holon template editor.'],
        'parameters.holon_templates.field.logo_icon' => ['text' => 'Logo / Icône', 'context' => 'Title of the public icon card in the holon template editor.'],
        'parameters.holon_templates.action.close' => ['text' => 'Fermer', 'context' => 'Close button label used in compact mode for the holon template editor.'],
        'parameters.holon_templates.action.save_organization' => ['text' => "Enregistrer l'organisation", 'context' => 'Submit button label used in organization definition mode for the holon template editor.'],
        'parameters.holon_templates.action.save_model' => ['text' => 'Enregistrer', 'context' => 'Submit button label used in template mode for the holon template editor.'],
        'parameters.holon_templates.action.delete_model' => ['text' => 'Effacer', 'context' => 'Destructive action used to delete the selected holon template.'],
        'parameters.holon_templates.confirm.delete_model' => ['text' => "Effacer le modèle {templateName} et ses sous-modèles ({deletedCount} éléments supprimés) ?\n\nCette action est définitive. Les holons concernés perdront les informations héritées de ces modèles, directement ou via les modèles dérivés.\nLe nombre de holons impactés est de {count}, archives comprises.\n\nPour confirmer, saisissez {count} dans le champ ci-dessous.", 'context' => 'Typed confirmation before deleting a template, with the number of removed nodes and the number of distinct surviving holons losing inherited data, including archived and indirectly inheriting holons.'],
        'parameters.holon_templates.error.confirmation_required' => ['text' => 'La suppression est annulée. Recopiez exactement le nombre de holons impactés pour confirmer.', 'context' => 'Deletion refused because the typed affected holon count is missing or incorrect.'],
        'parameters.holon_templates.error.impact_changed' => ['text' => 'Les holons concernés ont changé. Relancez la suppression pour vérifier le nouveau bilan et le confirmer.', 'context' => 'Deletion refused because the affected holons or deleted subtree changed after the preview.'],
        'parameters.holon_templates.permission.self' => ['text' => 'Élément courant', 'context' => 'Permission scope label used for the current holon in the holon template editor.'],
        'parameters.holon_templates.permission.members' => ['text' => 'Membres', 'context' => 'Permission profile tab for normal holon members.'],
        'parameters.holon_templates.permission.admins' => ['text' => '{adminLabel}', 'context' => 'Permission profile tab for holon administrators.'],
        'parameters.holon_templates.permission.collective' => ['text' => 'Collectif', 'context' => 'Permission profile tab for collectively granted permissions.'],
        'parameters.holon_templates.permission.children' => ['text' => 'Sous-éléments', 'context' => 'Permission scope label used for child holons in the holon template editor.'],
        'parameters.holon_templates.permission.direct_children' => ['text' => 'Éléments directs', 'context' => 'Permission scope label used for direct children of the current element in the structural template editor.'],
        'parameters.holon_templates.permission.parent_circle' => ['text' => 'Parent seul', 'context' => 'Permission scope targeting only the structural parent, ignoring groups.'],
        'parameters.holon_templates.permission.descendants' => ['text' => 'Descendants', 'context' => 'Permission scope targeting all descendants of the current element, excluding the current element itself.'],
        'parameters.holon_templates.permission.parent_circle_elements' => ['text' => 'Enfants direct du parent', 'context' => 'Permission scope targeting direct children of the parent, traversing groups but stopping at other elements.'],
        'parameters.holon_templates.permission.parent_circle_descendants' => ['text' => 'Descendants du parent', 'context' => 'Permission scope targeting every descendant of the parent, excluding the parent itself.'],
        'parameters.holon_templates.permission.organization_root' => ['text' => "L'organisation", 'context' => 'Permission scope label used only for the organization root holon in the holon template editor.'],
        'parameters.holon_templates.permission.organization' => ['text' => "Toute l'organisation", 'context' => 'Permission scope label used for organization-wide permissions in the holon template editor.'],
        'parameters.holon_templates.permission.none_available' => ['text' => "Aucun droit n'est disponible.", 'context' => 'Empty state shown when no permission can be configured in the holon template editor.'],
        'parameters.holon_templates.permission.add_range' => ['text' => 'Ajouter une portée...', 'context' => 'Placeholder option shown in the permission scope selector of the holon template editor.'],
        'parameters.holon_templates.permission.none_selected' => ['text' => 'Aucune portée sélectionnée.', 'context' => 'Empty state shown when no permission scope is selected in the holon template editor.'],
        'parameters.holon_templates.permission.remove_range' => ['text' => 'Retirer cette portée', 'context' => 'ARIA label used to remove a permission scope token in the holon template editor.'],
        'parameters.holon_templates.confirm.inheritance_change' => ['text' => "Changer l'héritage de ce modèle peut modifier ou masquer des propriétés et des valeurs sur ce modèle, ainsi que sur les modèles et éléments qui en héritent.\n\nConfirmer cette opération ?", 'context' => 'Confirmation shown before changing the inheritance of a structural template.'],
        'parameters.holon_templates.confirm.discard_changes' => ['text' => 'Des modifications ne sont pas enregistrées. Continuer cette action les abandonnera. Continuer et perdre ces modifications ?', 'context' => 'Confirmation before switching templates or leaving the holon template editor with unsaved changes. Cancel keeps the current editor and its changes.'],
        'parameters.holon_templates.summary.model_one' => ['text' => 'modèle', 'context' => 'Singular summary label for the number of models in the holon template editor.'],
        'parameters.holon_templates.summary.model_other' => ['text' => 'modèles', 'context' => 'Plural summary label for the number of models in the holon template editor.'],
        'parameters.holon_templates.summary.property_one' => ['text' => 'propriété', 'context' => 'Singular summary label for the number of properties in the holon template editor.'],
        'parameters.holon_templates.summary.property_other' => ['text' => 'propriétés', 'context' => 'Plural summary label for the number of properties in the holon template editor.'],
        'parameters.holon_templates.summary.submodel_one' => ['text' => 'sous-modèle', 'context' => 'Singular summary label for the number of child templates in the holon template editor tree.'],
        'parameters.holon_templates.summary.submodel_other' => ['text' => 'sous-modèles', 'context' => 'Plural summary label for the number of child templates in the holon template editor tree.'],
        'parameters.holon_templates.tree.empty' => ['text' => "Aucun modèle n'est encore défini.", 'context' => 'Empty state shown when the holon template tree has no templates yet.'],
        'parameters.holon_templates.tree.root' => ['text' => 'Racine des modèles', 'context' => 'Label used for the root option of the parent template selector in the holon template editor.'],
        'parameters.holon_templates.property.name' => ['text' => 'Nom', 'context' => 'Property field label used in dynamically rendered property rows of the holon template editor.'],
        'parameters.holon_templates.property.type' => ['text' => 'Type de propriété', 'context' => 'Property permission type selector in the template editor'],
        'parameters.holon_templates.property.format' => ['text' => 'Format', 'context' => 'Property format field label used in dynamically rendered property rows of the holon template editor.'],
        'parameters.holon_templates.property.value_default' => ['text' => 'Valeur héritée par défaut', 'context' => 'Title of the default inherited value editor in the holon template editor.'],
        'parameters.holon_templates.property.value_local_added' => ['text' => 'Valeur locale ajoutée', 'context' => 'Title of the local override value editor in the holon template editor.'],
        'parameters.holon_templates.property.value_inherited' => ['text' => 'Valeur héritée', 'context' => 'Label shown above the inherited value preview in the holon template editor.'],
        'parameters.holon_templates.property.origin_inherited' => ['text' => 'Héritée', 'context' => 'Badge shown on inherited properties in the holon template editor.'],
        'parameters.holon_templates.property.origin_local' => ['text' => 'Locale', 'context' => 'Badge shown on local properties in the holon template editor.'],
        'parameters.holon_templates.property.toggle_mandatory' => ['text' => 'Obligatoire', 'context' => 'Toggle label shown on property rows for mandatory inheritance in the holon template editor.'],
        'parameters.holon_templates.property.toggle_locked' => ['text' => 'Verrouillée', 'context' => 'Toggle label shown on property rows for locked inheritance in the holon template editor.'],
        'parameters.holon_templates.property.action.move_up' => ['text' => 'Monter', 'context' => 'Action label used to move a property or list item up in the holon template editor.'],
        'parameters.holon_templates.property.action.move_down' => ['text' => 'Descendre', 'context' => 'Action label used to move a property or list item down in the holon template editor.'],
        'parameters.holon_templates.property.action.remove' => ['text' => 'Retirer', 'context' => 'Action label used to remove a local property or list item in the holon template editor.'],
        'parameters.holon_templates.property.action.exclude' => ['text' => 'Exclure', 'context' => 'Action label used to exclude an inherited property in the holon template editor.'],
        'parameters.holon_templates.property.placeholder.reason' => ['text' => "Ex. : Raison d'être", 'context' => 'Placeholder used for the property name field in the first simple property editor.'],
        'parameters.holon_templates.property.placeholder.generic' => ['text' => 'Ex. : Propriété', 'context' => 'Generic placeholder used for property name fields in the holon template editor.'],
        'parameters.holon_templates.property.placeholder.title' => ['text' => 'Titre', 'context' => 'Placeholder used for the detailed list item title in the holon template editor.'],
        'parameters.holon_templates.property.placeholder.description' => ['text' => 'Description', 'context' => 'Placeholder used for the detailed list item description in the holon template editor.'],
        'parameters.holon_templates.property.placeholder.number' => ['text' => 'Ex. : 42', 'context' => 'Placeholder used for numeric property values in the holon template editor.'],
        'parameters.holon_templates.property.placeholder.empty' => ['text' => 'Laissez vide pour ne rien imposer.', 'context' => 'Placeholder used for free text property values in the holon template editor.'],
        'parameters.holon_templates.property.list_item_type' => ['text' => 'Type des éléments de liste', 'context' => 'Field label used to choose the item type of a list property in the holon template editor.'],
            'parameters.holon_templates.property.allowed_holon_types' => ['text' => 'Types d’éléments autorisés', 'context' => 'Field label used to restrict allowed structural types in a list property.'],
        'parameters.holon_templates.property.project_scope' => ['text' => 'Portée des projets', 'context' => 'Field label used to choose the holon scope of projects displayed in a project list property.'],
        'parameters.holon_templates.property.project_scope.local' => ['text' => 'Local', 'context' => 'Project list scope limited to the current holon.'],
        'parameters.holon_templates.property.project_scope.children' => ['text' => 'Enfants directs', 'context' => 'Project list scope limited to direct child holons.'],
        'parameters.holon_templates.property.project_scope.descendants' => ['text' => 'Descendants', 'context' => 'Project list scope including every descendant holon.'],
        'parameters.holon_templates.property.project_scope.global' => ['text' => 'Global', 'context' => 'Project list scope including the whole organization.'],
        'parameters.holon_templates.property.project_search' => ['text' => 'Rechercher un projet...', 'context' => 'Quick filter placeholder shown for long project lists.'],
        'parameters.holon_templates.property.project_empty' => ['text' => 'Aucun projet disponible.', 'context' => 'Empty state shown when no project matches the selected project list scope.'],
        'parameters.holon_templates.property.no_template_for_types' => ['text' => 'Aucun modèle disponible pour les types choisis.', 'context' => 'Empty state shown when no template matches the selected holon types in a list property.'],
        'parameters.holon_templates.property.empty' => ['text' => 'Aucune propriété pour ce modèle. Vous pouvez commencer par en ajouter une.', 'context' => 'Empty state shown when no property is defined yet in the holon template editor.'],
        'parameters.holon_templates.property.detail_fallback' => ['text' => 'Élément', 'context' => 'Fallback title used for a detailed list item preview in the holon template editor.'],
            'parameters.holon_templates.property.help.default' => ['text' => 'Si cette valeur reste vide, chaque élément issu de ce modèle pourra définir librement son contenu.', 'context' => 'Default help text shown under property value editors in the structural template editor.'],
        'parameters.holon_templates.property.help.number' => ['text' => 'Laissez vide pour ne rien imposer. Utilisez un nombre entier ou décimal.', 'context' => 'Help text shown under numeric property value editors in the holon template editor.'],
        'parameters.holon_templates.property.help.date' => ['text' => 'Laissez vide pour ne rien imposer. La date sera héritée au format AAAA-MM-JJ.', 'context' => 'Help text shown under date property value editors in the holon template editor.'],
        'parameters.holon_templates.property.help.html' => ['text' => 'Format HTML simple : gras, italique, listes et liens.', 'context' => 'Help text shown under HTML property value editors in the holon template editor.'],
        'parameters.holon_templates.property.help.list_text' => ['text' => 'Une ligne par élément. Laissez vide pour ne rien imposer.', 'context' => 'Help text shown for text list properties in the holon template editor.'],
        'parameters.holon_templates.property.help.list_number' => ['text' => 'Une ligne par nombre. Laissez vide pour ne rien imposer.', 'context' => 'Help text shown for number list properties in the holon template editor.'],
        'parameters.holon_templates.property.help.list_date' => ['text' => 'Une ligne par date au format AAAA-MM-JJ. Laissez vide pour ne rien imposer.', 'context' => 'Help text shown for date list properties in the holon template editor.'],
        'parameters.holon_templates.property.help.list_detail' => ['text' => 'Chaque ligne contient un titre et une description. Laissez vide pour ne rien imposer.', 'context' => 'Help text shown for detailed list properties in the holon template editor.'],
            'parameters.holon_templates.property.help.list_holon' => ['text' => 'Cochez les types d’éléments à inclure dans ce modèle. Les éléments qui en découlent pourront ensuite en ajouter.', 'context' => 'Help text shown for structural list properties in the structural template editor.'],
        'parameters.holon_templates.property.help.list_project' => ['text' => 'Cochez les projets à inclure dans cette liste.', 'context' => 'Help text shown for project list properties in the holon template editor.'],
            'parameters.holon_templates.property.help.list_authority' => ['text' => 'Les autorités locales définies ici sont créées automatiquement pour chaque élément utilisant ce modèle.', 'context' => 'Help text shown for authority list properties in the structural template editor.'],
        'parameters.holon_templates.status.close_message' => ['text' => 'Fermer le message', 'context' => 'ARIA label of the dismiss button shown on status messages in the holon template editor.'],
        'parameters.holon_templates.badge.active_inheritance' => ['text' => 'Héritage actif', 'context' => 'Badge shown when a template inherits from another one in the holon template editor.'],
        'parameters.holon_templates.form.selection_hint_definition' => ['text' => "Modification des propriétés locales de cette organisation.", 'context' => 'Selection hint shown in organization definition mode for the holon template editor.'],
        'parameters.holon_templates.form.selection_hint_existing' => ['text' => 'Modification du modèle sélectionné.', 'context' => 'Selection hint shown when editing an existing holon template.'],
        'parameters.holon_templates.form.selection_hint_new' => ['text' => 'Nouveau modèle non encore enregistré.', 'context' => 'Selection hint shown when editing a new unsaved holon template.'],
        'parameters.holon_templates.form.model_title' => ['text' => 'Modèle', 'context' => 'Fallback form title used when editing an existing holon template without a name yet.'],
        'parameters.holon_templates.form.existing_model_description' => ['text' => 'Ajustez ce modèle et ses propriétés héritables.', 'context' => 'Form description shown when editing an existing holon template.'],
        'parameters.holon_templates.form.new_model_description_short' => ['text' => 'Choisissez son type de base puis ajoutez les propriétés à transmettre.', 'context' => 'Short form description shown when editing a new holon template after selection changes.'],
            'parameters.holon_templates.form.welcome_title' => ['text' => 'Gérez les modèles de structure', 'context' => 'Welcome title shown before a template is selected in the structural template editor.'],
        'parameters.holon_templates.form.welcome_description' => ['text' => 'Sélectionnez un modèle dans la liste pour le modifier, ou créez-en un nouveau pour définir une structure réutilisable.', 'context' => 'Welcome description shown before a template is selected in the holon template editor.'],
        'parameters.holon_templates.form.welcome_action' => ['text' => 'Créer un nouveau modèle', 'context' => 'Welcome action that opens the new holon template form.'],
        'parameters.holon_templates.status.saved_organization' => ['text' => 'Organisation enregistrée.', 'context' => 'Fallback success message returned when saving the organization definition succeeded.'],
        'parameters.holon_templates.status.saved_model' => ['text' => 'Modèle enregistré.', 'context' => 'Fallback success message returned when saving a holon template succeeded.'],
        'parameters.holon_templates.status.deleted_model' => ['text' => 'Modèle supprimé.', 'context' => 'Success message returned when a holon template is deleted.'],
        'parameters.holon_templates.error.invalid_request' => ['text' => 'La requête envoyée est invalide.', 'context' => 'Error returned when the holon template save payload is invalid.'],
        'parameters.holon_templates.error.save_organization' => ['text' => "L'organisation n'a pas pu être enregistrée.", 'context' => 'Fallback error returned when saving the organization definition failed.'],
        'parameters.holon_templates.error.save_model' => ['text' => "Le modèle n'a pas pu être enregistré.", 'context' => 'Fallback error returned when saving a holon template failed.'],
        'parameters.holon_templates.error.delete_model' => ['text' => "Le modèle n'a pas pu être supprimé.", 'context' => 'Fallback error returned when deleting a holon template failed.'],
    ];

    return $sourceLang;
}

function omoHolonTemplateLang()
{
    static $lang = null;

    if ($lang === null) {
        $lang = omoLoadTranslationBundle('omo_parameters_holon_templates', omoHolonTemplateSourceLang());
    }

    return $lang;
}

function omoHolonTemplateT($key, array $replace = [])
{
    return t($key, $replace, omoHolonTemplateLang(), omoHolonTemplateSourceLang());
}

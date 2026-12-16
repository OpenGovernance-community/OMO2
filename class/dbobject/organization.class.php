<?php
	namespace dbObject;

	require_once dirname(__DIR__, 2) . '/common/environment_subdomains.php';
	require_once dirname(__DIR__, 2) . '/common/search_text.php';


	class Organization extends DbObject
	{
        protected static function uiMessageSourceLang(): array
        {
            return [
                'configuration_webdav_invalide' => ['text' => 'Configuration WebDAV invalide.', 'context' => 'Invalid generic WebDAV connection settings.'],
                'le_stockage_webdav_est_indisponible' => ['text' => 'Le stockage WebDAV est indisponible.', 'context' => 'Unavailable WebDAV storage.'],
                'reponse_webdav_invalide' => ['text' => 'La réponse WebDAV du dossier est invalide.', 'context' => 'Invalid WebDAV directory metadata.'],
                'chemin_webdav_invalide' => ['text' => 'Chemin WebDAV invalide.', 'context' => 'Invalid WebDAV path.'],
                'dossier_webdav_introuvable' => ['text' => 'Le dossier WebDAV est introuvable.', 'context' => 'Missing WebDAV directory.'],
                'requete_webdav_echouee' => ['text' => 'La requête WebDAV a échoué.', 'context' => 'WebDAV transport failure.'],
                'requete_webdav_refusee' => ['text' => 'Requête WebDAV refusée ({code}).', 'context' => 'WebDAV HTTP failure with status code.'],
                'envoi_webdav_echoue' => ['text' => 'Impossible d’envoyer le fichier vers le serveur WebDAV.', 'context' => 'WebDAV upload failure.'],
                'lecture_webdav_echouee' => ['text' => 'Impossible de récupérer le fichier distant.', 'context' => 'WebDAV download failure.'],
                'mise_a_jour_webdav_echouee' => ['text' => 'Impossible de mettre à jour le fichier distant.', 'context' => 'WebDAV update failure.'],
                'lecture_dossier_webdav_echouee' => ['text' => 'Impossible de lire le dossier WebDAV.', 'context' => 'WebDAV directory read failure.'],
                'curl_requis_pour_webdav' => ['text' => 'cURL est requis pour communiquer avec le serveur WebDAV.', 'context' => 'Missing cURL support for WebDAV.'],
                'connexion_webdav_reussie' => ['text' => 'Connexion WebDAV réussie. Le dossier configuré est accessible.', 'context' => 'Successful generic WebDAV connection test.'],
                'webdav_identifiants_refuses' => ['text' => 'Le serveur WebDAV refuse les identifiants ou le mot de passe.', 'context' => 'WebDAV authentication failure.'],
                'webdav_acces_refuse' => ['text' => 'Le serveur WebDAV refuse l’accès au dossier configuré.', 'context' => 'WebDAV forbidden response.'],
                'type_de_stockage_invalide' => ['text' => 'Type de stockage invalide.', 'context' => 'Validation or action feedback for organization.'],
                'curl_est_requis_pour_tester_la_connexion_kdrive' => ['text' => 'cURL est requis pour tester la connexion kDrive.', 'context' => 'Validation or action feedback for organization.'],
                'connexion_kdrive_reussie_le_compte_webdav_est_accessible' => ['text' => 'Connexion kDrive réussie. Le compte WebDAV est accessible.', 'context' => 'Validation or action feedback for organization.'],
                'kdrive_a_refuse_la_connexion_http_403_verifiez_votre_offre_l_acces_webdav_necessite_ksuite' => ['text' => 'kDrive a refusé la connexion (HTTP 403). Vérifiez votre offre : l’accès WebDAV nécessite kSuite Business ou supérieur ; kSuite Standard ne le permet pas.', 'context' => 'Validation or action feedback for organization.'],
                'kdrive_refuse_les_identifiants_ou_le_mot_de_passe_d_application' => ['text' => 'kDrive refuse les identifiants ou le mot de passe d’application.', 'context' => 'Validation or action feedback for organization.'],
                'configuration_kdrive_invalide' => ['text' => 'Configuration kDrive invalide.', 'context' => 'Validation or action feedback for organization.'],
                'le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation' => ['text' => 'Le stockage de documents n’est pas configuré pour cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'aucun_fichier_valide_n_a_ete_televerse' => ['text' => 'Aucun fichier valide n’a été téléversé.', 'context' => 'Validation or action feedback for organization.'],
                'impossible_de_lire_le_fichier_a_envoyer' => ['text' => 'Impossible de lire le fichier à envoyer.', 'context' => 'Validation or action feedback for organization.'],
                'chemin_de_fichier_distant_invalide' => ['text' => 'Chemin de fichier distant invalide.', 'context' => 'Validation or action feedback for organization.'],
                'le_stockage_kdrive_est_indisponible' => ['text' => 'Le stockage kDrive est indisponible.', 'context' => 'Validation or action feedback for organization.'],
                'la_reponse_webdav_du_dossier_kdrive_est_invalide' => ['text' => 'La réponse WebDAV du dossier kDrive est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'chemin_kdrive_invalide' => ['text' => 'Chemin kDrive invalide.', 'context' => 'Validation or action feedback for organization.'],
                'le_dossier_kdrive_est_introuvable' => ['text' => 'Le dossier kDrive est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'renseignez_une_url_un_utilisateur_et_un_mot_de_passe_applicatif_nextcloud_valides' => ['text' => 'Renseignez une URL, un utilisateur et un mot de passe applicatif Nextcloud valides.', 'context' => 'Validation or action feedback for organization.'],
                'curl_est_requis_pour_tester_la_connexion_nextcloud' => ['text' => 'cURL est requis pour tester la connexion Nextcloud.', 'context' => 'Validation or action feedback for organization.'],
                'connexion_nextcloud_reussie_le_compte_webdav_est_accessible' => ['text' => 'Connexion Nextcloud réussie. Le compte WebDAV est accessible.', 'context' => 'Validation or action feedback for organization.'],
                'nextcloud_refuse_les_identifiants_ou_le_mot_de_passe_applicatif' => ['text' => 'Nextcloud refuse les identifiants ou le mot de passe applicatif.', 'context' => 'Validation or action feedback for organization.'],
                'le_stockage_nextcloud_n_est_pas_configure_pour_cette_organisation' => ['text' => 'Le stockage Nextcloud n’est pas configuré pour cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'curl_est_requis_pour_communiquer_avec_nextcloud' => ['text' => 'cURL est requis pour communiquer avec Nextcloud.', 'context' => 'Validation or action feedback for organization.'],
                'url_nextcloud_invalide' => ['text' => 'URL Nextcloud invalide.', 'context' => 'Validation or action feedback for organization.'],
                'impossible_de_creer_le_dossier_distant' => ['text' => 'Impossible de créer le dossier distant.', 'context' => 'Validation or action feedback for organization.'],
                'document_invalide_pour_le_stockage_distant' => ['text' => 'Document invalide pour le stockage distant.', 'context' => 'Validation or action feedback for organization.'],
                'impossible_de_lire_le_fichier_a_envoyer_2' => ['text' => 'Impossible de lire le fichier à envoyer.', 'context' => 'Validation or action feedback for organization.'],
                'impossible_de_supprimer_le_fichier_distant' => ['text' => 'Impossible de supprimer le fichier distant.', 'context' => 'Validation or action feedback for organization.'],
                'la_reponse_webdav_du_dossier_nextcloud_est_invalide' => ['text' => 'La réponse WebDAV du dossier NextCloud est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'chemin_nextcloud_invalide' => ['text' => 'Chemin NextCloud invalide.', 'context' => 'Validation or action feedback for organization.'],
                'le_dossier_nextcloud_est_introuvable' => ['text' => 'Le dossier NextCloud est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'les_informations_du_dossier_nextcloud_sont_indisponibles' => ['text' => 'Les informations du dossier NextCloud sont indisponibles.', 'context' => 'Validation or action feedback for organization.'],
                'identifiant_nextcloud_invalide' => ['text' => 'Identifiant NextCloud invalide.', 'context' => 'Validation or action feedback for organization.'],
                'configuration_nextcloud_invalide' => ['text' => 'Configuration NextCloud invalide.', 'context' => 'Validation or action feedback for organization.'],
                'la_reponse_de_recherche_nextcloud_est_invalide' => ['text' => 'La réponse de recherche NextCloud est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'le_chemin_du_dossier_nextcloud_est_introuvable' => ['text' => 'Le chemin du dossier NextCloud est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'l_identifiant_url_ne_peut_contenir_que_des_lettres_chiffres_tirets_et_underscores' => ['text' => 'L’identifiant URL ne peut contenir que des lettres, chiffres, tirets et underscores.', 'context' => 'Validation or action feedback for organization.'],
                'cet_identifiant_url_est_deja_utilise_par_une_autre_organisation_choisissez_en_un_autre' => ['text' => 'Cet identifiant URL est déjà utilisé par une autre organisation. Choisissez-en un autre.', 'context' => 'Validation or action feedback for organization.'],
                'l_url_doit_etre_une_adresse_http_ou_https_valide_2048_caracteres_maximum' => ['text' => 'L’URL doit être une adresse HTTP ou HTTPS valide (2048 caractères maximum).', 'context' => 'Validation or action feedback for organization.'],
                'l_identifiant_url_de_l_organisation_est_invalide' => ['text' => 'L’identifiant URL de l\'organisation est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'organisation_invalide' => ['text' => 'Organisation invalide.', 'context' => 'Validation or action feedback for organization.'],
                'impossible_d_initialiser_les_applications_de_l_organisation' => ['text' => 'Impossible d’initialiser les applications de l’organisation.', 'context' => 'Validation or action feedback for organization.'],
                'impossible_de_configurer_les_applications_de_l_organisation_importee' => ['text' => 'Impossible de configurer les applications de l’organisation importée.', 'context' => 'Validation or action feedback for organization.'],
                'membre_ou_organisation_invalide' => ['text' => 'Membre ou organisation invalide.', 'context' => 'Validation or action feedback for organization.'],
                'le_compte_a_retirer_est_introuvable' => ['text' => 'Le compte à retirer est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'le_dernier_superadmin_ne_peut_pas_quitter_l_organisation_de_base' => ['text' => 'Le dernier superadmin ne peut pas quitter l\'organisation de base.', 'context' => 'Validation or action feedback for organization.'],
                'connexion_base_de_donnees_indisponible' => ['text' => 'Connexion base de données indisponible.', 'context' => 'Validation or action feedback for organization.'],
                'ce_membre_n_est_pas_actif_dans_cette_organisation' => ['text' => 'Ce membre n\'est pas actif dans cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'le_dernier_membre_ne_peut_pas_quitter_l_organisation_de_base' => ['text' => 'Le dernier membre ne peut pas quitter l\'organisation de base.', 'context' => 'Validation or action feedback for organization.'],
                'vous_n_avez_pas_le_droit_de_modifier_cette_organisation' => ['text' => 'Vous n\'avez pas le droit de modifier cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'le_dernier_admin_ne_peut_pas_quitter_l_organisation_nommez_un_autre_admin_ou_supprimez_l_o' => ['text' => 'Le dernier admin ne peut pas quitter l\'organisation. Nommez un autre admin ou supprimez l\'organisation.', 'context' => 'Validation or action feedback for organization.'],
                'l_organisation_cible_est_invalide' => ['text' => 'L\'organisation cible est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'l_organisation_demandee_est_invalide' => ['text' => 'L\'organisation demandée est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'vous_ne_pouvez_demander_cet_acces_que_pour_votre_propre_compte' => ['text' => 'Vous ne pouvez demander cet accès que pour votre propre compte.', 'context' => 'Validation or action feedback for organization.'],
                'votre_profil_utilisateur_est_introuvable' => ['text' => 'Votre profil utilisateur est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'votre_compte_a_deja_acces_a_cette_organisation' => ['text' => 'Votre compte a déjà accès à cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'votre_compte_doit_disposer_d_une_adresse_e_mail_valide_pour_envoyer_cette_demande' => ['text' => 'Votre compte doit disposer d\'une adresse e-mail valide pour envoyer cette demande.', 'context' => 'Validation or action feedback for organization.'],
                'une_invitation_est_deja_en_attente_pour_cette_organisation' => ['text' => 'Une invitation est déjà en attente pour cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'le_fichier_d_import_ne_contient_pas_d_espaces_valides' => ['text' => 'Le fichier d’import ne contient pas d’espaces valides.', 'context' => 'Validation or action feedback for organization.'],
                'impossible_d_identifier_la_racine_de_l_organisation_dans_le_fichier_compact' => ['text' => 'Impossible d\'identifier la racine de l\'organisation dans le fichier compact.', 'context' => 'Validation or action feedback for organization.'],
                'la_connexion_a_la_base_de_donnees_est_indisponible' => ['text' => 'La connexion à la base de données est indisponible.', 'context' => 'Validation or action feedback for organization.'],
                'l_organisation_a_ete_importee_depuis_le_format_compact' => ['text' => 'L\'organisation a été importée depuis le format compact.', 'context' => 'Validation or action feedback for organization.'],
                'connexion_requise' => ['text' => 'Connexion requise.', 'context' => 'Validation or action feedback for organization.'],
                'choisissez_explicitement_si_les_e_mails_d_invitation_aux_membres_doivent_etre_envoyes' => ['text' => 'Choisissez explicitement si les e-mails d’invitation aux membres doivent être envoyés.', 'context' => 'Validation or action feedback for organization.'],
                'le_fichier_doit_etre_un_export_omo_compact_version_4' => ['text' => 'Le fichier doit être un export OMO compact version 4.', 'context' => 'Validation or action feedback for organization.'],
                'les_proces_verbaux_omo_1_necessitent_aussi_la_section_calendrier' => ['text' => 'Les procès-verbaux OMO 1 nécessitent aussi la section calendrier.', 'context' => 'Validation or action feedback for organization.'],
                'la_structure_doit_etre_selectionnee_pour_creer_une_organisation_importee' => ['text' => 'La structure doit être sélectionnée pour créer une organisation importée.', 'context' => 'Validation or action feedback for organization.'],
                'le_nom_de_la_nouvelle_organisation_est_obligatoire' => ['text' => 'Le nom de la nouvelle organisation est obligatoire.', 'context' => 'Validation or action feedback for organization.'],
                'la_nouvelle_organisation_n_a_pas_pu_etre_creee' => ['text' => 'La nouvelle organisation n’a pas pu être créée.', 'context' => 'Validation or action feedback for organization.'],
                'la_nouvelle_organisation_a_ete_importee' => ['text' => 'La nouvelle organisation a été importée.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_public_selectionne_est_introuvable' => ['text' => 'Le modèle public sélectionné est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'le_nom_de_l_organisation_est_obligatoire' => ['text' => 'Le nom de l’organisation est obligatoire.', 'context' => 'Validation or action feedback for organization.'],
                'configuration_de_modele_invalide' => ['text' => 'Configuration de modèle invalide.', 'context' => 'Validation or action feedback for organization.'],
                'l_organisation_demandee_est_introuvable' => ['text' => 'L\'organisation demandée est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'cette_organisation_a_deja_une_structure' => ['text' => 'Cette organisation a déjà une structure.', 'context' => 'Validation or action feedback for organization.'],
                'le_fichier_d_import_doit_etre_un_export_omo_au_format_compact_version_4' => ['text' => 'Le fichier d\'import doit être un export OMO au format compact version 4.', 'context' => 'Validation or action feedback for organization.'],
                'le_fichier_d_import_ne_contient_pas_d_espaces_dans_le_format_compact_attendu' => ['text' => 'Le fichier d’import ne contient pas d’espaces dans le format compact attendu.', 'context' => 'Validation or action feedback for organization.'],
                'impossible_de_copier_les_types_de_proprietes_du_modele' => ['text' => 'Impossible de copier les types de propriétés du modèle.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_racine_n_a_pas_pu_etre_cree' => ['text' => 'L’espace racine n’a pas pu être créé.', 'context' => 'Validation or action feedback for organization.'],
                'les_droits_du_modele_n_ont_pas_pu_etre_dupliques' => ['text' => 'Les droits du modèle n\'ont pas pu être dupliques.', 'context' => 'Validation or action feedback for organization.'],
                'organisation_initialisee_depuis_le_modele_selectionne' => ['text' => 'Organisation initialisée depuis le modèle sélectionné.', 'context' => 'Validation or action feedback for organization.'],
                'choisissez_un_modele_predefini_pour_initialiser_cette_organisation' => ['text' => 'Choisissez un modèle prédéfini pour initialiser cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'organisation_creee' => ['text' => 'Organisation créée.', 'context' => 'Validation or action feedback for organization.'],
                'type_ou_definition_de_propriete_invalide' => ['text' => 'Type ou définition de propriété invalide.', 'context' => 'Validation or action feedback for organization.'],
                'cette_propriete_heritee_est_verrouillee' => ['text' => 'Cette propriété héritée est verrouillée.', 'context' => 'Validation or action feedback for organization.'],
                'vous_n_avez_pas_les_droits_pour_modifier_cet_espace' => ['text' => 'Vous n’avez pas les droits pour modifier cet espace.', 'context' => 'Validation or action feedback for organization.'],
                'une_autorite_existante_ne_peut_pas_etre_ajoutee_a_cette_propriete' => ['text' => 'Une autorité existante ne peut pas être ajoutée à cette propriété.', 'context' => 'Validation or action feedback for organization.'],
                'cette_autorite_ne_peut_pas_etre_modifiee_depuis_cet_espace' => ['text' => 'Cette autorité ne peut pas être modifiée depuis cet espace.', 'context' => 'Validation or action feedback for organization.'],
                'cette_autorite_est_geree_par_son_modele_et_ne_peut_pas_etre_modifiee_ici' => ['text' => 'Cette autorité est gérée par son modèle et ne peut pas être modifiée ici.', 'context' => 'Validation or action feedback for organization.'],
                'l_autorite_parente_doit_etre_confiee_au_premier_cercle_parent' => ['text' => 'L’autorité parente doit être confiée au premier cercle parent.', 'context' => 'Validation or action feedback for organization.'],
                'cette_autorite_n_a_pas_pu_etre_modifiee' => ['text' => 'Cette autorité n’a pas pu être modifiée.', 'context' => 'Validation or action feedback for organization.'],
                'l_autorite_parente_est_introuvable' => ['text' => 'L’autorité parente est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'une_coquille_de_delegation_complete_ne_peut_pas_etre_la_source_d_une_delegation_partielle' => ['text' => 'Une coquille de délégation complète ne peut pas être la source d’une délégation partielle.', 'context' => 'Validation or action feedback for organization.'],
                'la_nouvelle_autorite_n_a_pas_pu_etre_creee' => ['text' => 'La nouvelle autorité n’a pas pu être créée.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_a_modifier_est_introuvable' => ['text' => 'L’espace à modifier est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'les_modeles_d_espaces_ne_sont_pas_disponibles_en_mode_decouverte' => ['text' => 'Les modèles d’espaces ne sont pas disponibles en mode découverte.', 'context' => 'Validation or action feedback for organization.'],
                'aucun_espace_racine_n_a_ete_trouve_pour_cette_organisation' => ['text' => 'Aucun espace racine n’a été trouvé pour cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_parent_selectionne_n_est_pas_disponible_ici' => ['text' => 'Le modèle parent sélectionné n\'est pas disponible ici.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_parent_doit_etre_du_meme_type_que_cet_espace_modele' => ['text' => 'Le modèle parent doit être du même type que cet espace modèle.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_parent_choisi_creerait_une_boucle' => ['text' => 'Le modèle parent choisi créerait une boucle.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_de_reference_est_obligatoire' => ['text' => 'Le modèle de référence est obligatoire.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_selectionne_n_est_pas_disponible_ici' => ['text' => 'Le modèle sélectionné n\'est pas disponible ici.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_choisi_ne_peut_pas_etre_instancie_ici' => ['text' => 'Le modèle choisi ne peut pas être instancie ici.', 'context' => 'Validation or action feedback for organization.'],
                'le_nombre_maximum_d_admins_doit_etre_superieur_ou_egal_au_minimum' => ['text' => 'Le nombre maximum d’admins doit être supérieur ou égal au minimum.', 'context' => 'Validation or action feedback for organization.'],
                'le_nom_de_l_espace_est_obligatoire' => ['text' => 'Le nom de l’espace est obligatoire.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_n_a_pas_pu_etre_enregistre' => ['text' => 'L’espace n’a pas pu être enregistré.', 'context' => 'Validation or action feedback for organization.'],
                'les_droits_de_l_espace_n_ont_pas_pu_etre_enregistres' => ['text' => 'Les droits de l’espace n’ont pas pu être enregistrés.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_a_supprimer_est_invalide' => ['text' => 'L’espace à supprimer est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_a_supprimer_est_introuvable' => ['text' => 'L’espace à supprimer est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'vous_n_avez_pas_les_droits_pour_supprimer_cet_espace' => ['text' => 'Vous n’avez pas les droits pour supprimer cet espace.', 'context' => 'Validation or action feedback for organization.'],
                'le_parent_de_cet_espace_est_introuvable' => ['text' => 'Le parent de cet espace est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'choisissez_le_traitement_des_autorites' => ['text' => 'Choisissez le traitement des autorités.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_et_ses_autorites_n_ont_pas_pu_etre_supprimes' => ['text' => 'L’espace et ses autorités n’ont pas pu être supprimés.', 'context' => 'Validation or action feedback for organization.'],
                'espace_supprime' => ['text' => 'Espace supprimé.', 'context' => 'Validation or action feedback for organization.'],
                'cross_link.invalid' => ['text' => 'Impossible de créer ce lien transverse dans cet espace. Vérifiez la destination et vos droits.', 'context' => 'Invalid or unauthorized cross-link source or destination.'],
                'cross_link.duplicate' => ['text' => 'Un lien transverse représente déjà cet espace à cet endroit.', 'context' => 'Duplicate representation in the selected destination.'],
                'cross_link.failed' => ['text' => 'Impossible de créer le lien transverse.', 'context' => 'Cross-link transaction failed.'],
                'cross_link.in_use' => ['text' => 'Un lien transverse dans « {circle} » représente encore cet espace ou l’un de ses descendants. Supprimez d’abord ce lien, en le restaurant si nécessaire.', 'context' => 'A cross-link outside the deleted branch would lose its source.'],
                'cross_link.fixed_source' => ['text' => 'Le rôle ou le cercle représenté par ce lien transverse ne peut pas être remplacé.', 'context' => 'A cross-link was edited with a different source.'],
                'cross_link.history' => ['text' => 'Création du lien transverse {link} représentant {source} dans {circle}.', 'context' => 'History references to the role and source. The circle placeholder names the receiving organization, circle or group.'],
                'le_deplacement_demande_est_invalide' => ['text' => 'Le déplacement demandé est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_a_deplacer_est_introuvable' => ['text' => 'L’espace à déplacer est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'le_parent_actuel_de_cet_espace_est_introuvable' => ['text' => 'Le parent actuel de cet espace est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'le_parent_cible_est_introuvable' => ['text' => 'Le parent cible est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'cet_espace_est_deja_rattache_a_cet_emplacement' => ['text' => 'Cet espace est déjà rattaché à cet emplacement.', 'context' => 'Validation or action feedback for organization.'],
                'vous_n_avez_pas_les_droits_pour_deplacer_cet_espace' => ['text' => 'Vous n’avez pas les droits pour déplacer cet espace.', 'context' => 'Validation or action feedback for organization.'],
                'le_parent_cible_n_est_pas_compatible_avec_ce_deplacement' => ['text' => 'Le parent cible n\'est pas compatible avec ce déplacement.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_n_a_pas_pu_etre_deplace' => ['text' => 'L’espace n’a pas pu être déplacé.', 'context' => 'Validation or action feedback for organization.'],
                'espace_deplace' => ['text' => 'Espace déplacé.', 'context' => 'Validation or action feedback for organization.'],
                'le_contexte_de_definition_du_modele_est_invalide' => ['text' => 'Le contexte de définition du modèle est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'le_nom_du_modele_est_obligatoire' => ['text' => 'Le nom du modèle est obligatoire.', 'context' => 'Validation or action feedback for organization.'],
                'le_type_de_base_est_obligatoire' => ['text' => 'Le type de base est obligatoire.', 'context' => 'Validation or action feedback for organization.'],
                'le_type_d_espace_demande_est_introuvable' => ['text' => 'Le type d’espace demandé est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_a_modifier_est_introuvable' => ['text' => 'Le modèle à modifier est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'vous_n_avez_pas_les_droits_pour_modifier_ce_modele' => ['text' => 'Vous n\'avez pas les droits pour modifier ce modèle.', 'context' => 'Validation or action feedback for organization.'],
                'ce_modele_n_appartient_pas_a_cette_organisation' => ['text' => 'Ce modèle n\'appartient pas à cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_choisi_ne_peut_pas_accueillir_ce_modele_sans_depasser_une_instance_existante' => ['text' => 'L’espace choisi ne peut pas accueillir ce modèle sans dépasser une instance existante.', 'context' => 'Validation or action feedback for organization.'],
                'vous_n_avez_pas_les_droits_pour_modifier_les_modeles_de_cet_espace' => ['text' => 'Vous n’avez pas les droits pour modifier les modèles de cet espace.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_d_heritage_choisi_est_invalide' => ['text' => 'Le modèle d\'héritage choisi est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_d_heritage_choisi_creerait_une_boucle' => ['text' => 'Le modèle d\'héritage choisi créerait une boucle.', 'context' => 'Validation or action feedback for organization.'],
                'un_modele_ne_peut_pas_heriter_de_lui_meme' => ['text' => 'Un modèle ne peut pas hériter de lui-même.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_n_a_pas_pu_etre_enregistre' => ['text' => 'Le modèle n\'a pas pu être enregistré.', 'context' => 'Validation or action feedback for organization.'],
                'les_droits_du_modele_n_ont_pas_pu_etre_enregistres' => ['text' => 'Les droits du modèle n\'ont pas pu être enregistrés.', 'context' => 'Validation or action feedback for organization.'],
                'modele_enregistre' => ['text' => 'Modèle enregistré.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_a_supprimer_est_invalide' => ['text' => 'Le modèle à supprimer est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_a_supprimer_est_introuvable' => ['text' => 'Le modèle à supprimer est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'vous_n_avez_pas_les_droits_pour_supprimer_ce_modele' => ['text' => 'Vous n\'avez pas les droits pour supprimer ce modèle.', 'context' => 'Validation or action feedback for organization.'],
                'le_modele_n_a_pas_pu_etre_supprime' => ['text' => 'Le modèle n\'a pas pu être supprimé.', 'context' => 'Validation or action feedback for organization.'],
                'modele_supprime' => ['text' => 'Modèle supprimé.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_d_organisation_a_modifier_est_invalide' => ['text' => 'L’espace d’organisation à modifier est invalide.', 'context' => 'Validation or action feedback for organization.'],
                'l_espace_d_organisation_a_modifier_est_introuvable' => ['text' => 'L’espace d’organisation à modifier est introuvable.', 'context' => 'Validation or action feedback for organization.'],
                'vous_n_avez_pas_les_droits_pour_modifier_cette_organisation' => ['text' => 'Vous n\'avez pas les droits pour modifier cette organisation.', 'context' => 'Validation or action feedback for organization.'],
                'le_nom_de_l_organisation_est_obligatoire_2' => ['text' => 'Le nom de l\'organisation est obligatoire.', 'context' => 'Validation or action feedback for organization.'],
                'l_organisation_n_a_pas_pu_etre_enregistree' => ['text' => 'L\'organisation n\'a pas pu être enregistrée.', 'context' => 'Validation or action feedback for organization.'],
                'les_droits_de_l_organisation_n_ont_pas_pu_etre_enregistres' => ['text' => 'Les droits de l\'organisation n\'ont pas pu être enregistrés.', 'context' => 'Validation or action feedback for organization.'],
                'organisation_enregistree' => ['text' => 'Organisation enregistrée.', 'context' => 'Validation or action feedback for organization.'],

                'copy.la_connexion_nextcloud_a_echoue' => ['text' => 'La connexion Nextcloud a échoué.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_requete_nextcloud_a_echoue' => ['text' => 'La requête Nextcloud a échoué.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.requete_nextcloud_refusee_httpcode_value' => ['text' => 'Requête Nextcloud refusée ({httpCode}){value}.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.impossible_de_preparer_le_dossier_distant' => ['text' => 'Impossible de préparer le dossier distant.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.impossible_d_envoyer_le_fichier_vers_nextcloud' => ['text' => 'Impossible d’envoyer le fichier vers Nextcloud.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.impossible_de_recuperer_le_fichier_distant' => ['text' => 'Impossible de récupérer le fichier distant.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.impossible_de_mettre_a_jour_le_fichier_distant' => ['text' => 'Impossible de mettre à jour le fichier distant.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_retrait_du_membre_n_a_pas_pu_etre_finalise' => ['text' => 'Le retrait du membre n’a pas pu être finalisé.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_membre_a_ete_retire_de_l_organisation' => ['text' => 'Le membre a été retiré de l\'organisation.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.l_ajout_en_attente_n_a_pas_pu_etre_finalise' => ['text' => 'L\'ajout en attente n\'a pas pu être finalisé.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.invitation_envoyee_email' => ['text' => 'Invitation envoyée : {email}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.votre_demande_a_ete_envoyee_aux_administrateurs' => ['text' => 'Votre demande a été envoyée aux administrateurs.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_demande_est_deja_en_attente_pour_cette_organisation' => ['text' => 'Une demande est déjà en attente pour cette organisation.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.l_organisation_ne_peut_pas_etre_supprimee_avec_ce_profil' => ['text' => 'L\'organisation ne peut pas être supprimée avec ce profil.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.l_organisation_doit_avoir_exactement_un_membre_actif_pour_etre_supprim' => ['text' => 'L\'organisation doit avoir exactement un membre actif pour être supprimée avec ce profil.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_connexion_a_la_base_de_donnees_n_est_pas_disponible' => ['text' => 'La connexion à la base de données n\'est pas disponible.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_documents_de_l_organisation_n_ont_pas_pu_etre_supprimes' => ['text' => 'Les documents de l\'organisation n\'ont pas pu être supprimés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_processus_de_l_organisation_n_ont_pas_pu_etre_supprimes' => ['text' => 'Les processus de l\'organisation n\'ont pas pu être supprimés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_liens_de_partage_n_ont_pas_pu_etre_supprimes' => ['text' => 'Les liens de partage n\'ont pas pu être supprimés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_invitations_n_ont_pas_pu_etre_supprimees' => ['text' => 'Les invitations n\'ont pas pu être supprimées.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.l_historique_n_a_pas_pu_etre_supprime' => ['text' => 'L\'historique n\'a pas pu être supprimé.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_applications_d_organisation_n_ont_pas_pu_etre_supprimees' => ['text' => 'Les applications d\'organisation n\'ont pas pu être supprimées.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_parcours_d_organisation_n_ont_pas_pu_etre_supprimes' => ['text' => 'Les parcours d\'organisation n\'ont pas pu être supprimés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_regles_d_autorite_n_ont_pas_pu_etre_supprimees' => ['text' => 'Les règles d\'autorité n\'ont pas pu être supprimées.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_liens_entre_domaines_d_autorite_n_ont_pas_pu_etre_supprimes' => ['text' => 'Les liens entre domaines d\'autorité n\'ont pas pu être supprimés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_domaines_d_autorite_n_ont_pas_pu_etre_supprimes' => ['text' => 'Les domaines d\'autorité n\'ont pas pu être supprimés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_definitions_de_proprietes_n_ont_pas_pu_etre_supprimees' => ['text' => 'Les définitions de propriétés n\'ont pas pu être supprimées.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_structure_de_l_organisation_n_a_pas_pu_etre_supprimee' => ['text' => 'La structure de l\'organisation n\'a pas pu être supprimée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_membres_de_l_organisation_n_ont_pas_pu_etre_supprimes' => ['text' => 'Les membres de l\'organisation n\'ont pas pu être supprimés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.l_organisation_n_a_pas_pu_etre_supprimee' => ['text' => 'L\'organisation n\'a pas pu être supprimée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.impossible_d_attacher_cette_personne_a_l_organisation' => ['text' => 'Impossible d\'attacher cette personne à l\'organisation.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.impossible_de_mettre_a_jour_les_documents_de_cette_personne' => ['text' => 'Impossible de mettre à jour les documents de cette personne.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_personne_selectionnee_est_introuvable' => ['text' => 'La personne sélectionnée est introuvable.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.selectionnez_une_personne_ou_saisissez_une_adresse_e_mail' => ['text' => 'Sélectionnez une personne ou saisissez une adresse e-mail.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_profil_n_a_pas_pu_etre_cree' => ['text' => 'Le profil n\'a pas pu être créé.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_liste_de_projets_n_a_pas_pu_etre_restauree' => ['text' => 'Une liste de projets n’a pas pu être restaurée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_autorite_du_modele_n_a_pas_pu_etre_copiee' => ['text' => 'Une autorité du modèle n’a pas pu être copiée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_hierarchie_des_autorites_du_modele_n_a_pas_pu_etre_copiee' => ['text' => 'La hiérarchie des autorités du modèle n’a pas pu être copiée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.discardedcount_image_s_indisponible_s_sur_ce_serveur_ont_ete_ignorees' => ['text' => '{discardedCount} image(s) indisponible(s) sur ce serveur ont été ignorées.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_autorite_exportee_sans_libelle_a_ete_ignoree' => ['text' => 'Une autorité exportée sans libellé a été ignorée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_autorite_exportee_n_a_pas_pu_etre_importee' => ['text' => 'Une autorité exportée n’a pas pu être importée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_autorite_importee_a_perdu_son_rattachement_parent_hors_du_perimetr' => ['text' => 'Une autorité importée a perdu son rattachement parent hors du périmètre exporte.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_autorite_importee_a_perdu_son_lien_vers_son_autorite_source_de_mod' => ['text' => 'Une autorité importée a perdu son lien vers son autorité source de modèle.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_liens_entre_les_autorites_importees_n_ont_pas_pu_etre_restaures' => ['text' => 'Les liens entre les autorités importées n’ont pas pu être restaurés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_regle_exportee_a_ete_ignoree_car_son_autorite_est_absente_de_l_imp' => ['text' => 'Une règle exportée a été ignorée car son autorité est absente de l’import.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_regle_exportee_incomplete_a_ete_ignoree' => ['text' => 'Une règle exportée incomplète a été ignorée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_regle_exportee_n_a_pas_pu_etre_importee' => ['text' => 'Une règle exportée n’a pas pu être importée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_template_du_modele_selectionne_n_a_pas_pu_etre_copie' => ['text' => 'Un template du modèle sélectionné n\'a pas pu être copie.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_droits_d_un_template_du_modele_n_ont_pas_pu_etre_copies' => ['text' => 'Les droits d\'un template du modèle n\'ont pas pu être copies.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_modele_d_organisation_selectionne_est_introuvable' => ['text' => 'Le modèle d\'organisation sélectionné est introuvable.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_configuration_du_modele_est_introuvable' => ['text' => 'La configuration du modèle est introuvable.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.impossible_de_copier_les_affichages_du_modele' => ['text' => 'Impossible de copier les affichages du modèle.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_template_importe_ne_peut_pas_etre_a_la_fois_remplace_et_exclu' => ['text' => 'Un template importe ne peut pas être à la fois remplace et exclu.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_template_du_modele_ne_peut_etre_associe_qu_a_un_seul_template_impor' => ['text' => 'Un template du modèle ne peut être associé qu à un seul template importe.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_correspondance_de_propriete_est_invalide_pour_le_template_selectio' => ['text' => 'Une correspondance de propriété est invalide pour le template sélectionné.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_propriete_du_modele_ne_peut_remplacer_qu_une_seule_propriete_impor' => ['text' => 'Une propriété du modèle ne peut remplacer qu’une seule propriété importée dans un même template.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_propriete_name_conserve_le_format_du_modele_applique' => ['text' => 'La propriété {name} conserve le format du modèle applique.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.impossible_d_importer_les_types_de_proprietes' => ['text' => 'Impossible d’importer les types de propriétés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_graphe_compact_contient_des_dependances_de_parent_invalides' => ['text' => 'Le graphe compact contient des dépendances de parent invalides.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.document_n_a_pas_pu_etre_importe_car_son_holon_a_ete_supprime_il_exist' => ['text' => ' document n’a pas pu être importé car son holon a été supprimé. Il existe dans l’archive mais n’a pas été importé.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.documents_n_ont_pas_pu_etre_importes_car_leur_holon_a_ete_supprime_ils' => ['text' => ' documents n’ont pas pu être importés car leur holon a été supprimé. Ils existent dans l’archive mais n’ont pas été importés.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_espace_importe_n_a_pas_pu_etre_archive' => ['text' => 'Un espace importé n’a pas pu être archive.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_espace_importe_n_a_pas_pu_etre_archive_7caebe' => ['text' => 'Un espace importé n’a pas pu être archive', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_lien_membre_n_a_pas_pu_etre_cree' => ['text' => 'Le lien membre n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_membre_sans_adresse_e_mail_n_a_pas_pu_etre_importe' => ['text' => 'Un membre sans adresse e-mail n’a pas pu être importé.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_membre_email_n_a_pas_ete_importe_car_plusieurs_comptes_existants_ut' => ['text' => 'Le membre {email} n’a pas été importé car plusieurs comptes existants utilisent déjà cette adresse e-mail.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_compte_membre_n_a_pas_pu_etre_cree' => ['text' => 'Le compte membre n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_propriete_des_domaines_n_a_pas_pu_etre_convertie_en_liste_d_autorit' => ['text' => 'La propriété des domaines n’a pas pu être convertie en liste d’autorités', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.unmatchedcount_domaine_s_omo_1_n_ont_pas_pu_etre_reconnus_dans_les_pro' => ['text' => '{unmatchedCount} domaine(s) OMO 1 n’ont pas pu être reconnus dans les propriétés d’autorité.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_domaine_omo_1_n_a_pas_pu_etre_converti_en_autorite' => ['text' => 'Le domaine OMO 1 n’a pas pu être converti en autorité', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_rattachement_parent_de_l_autorite_omo_1_n_a_pas_pu_etre_cree' => ['text' => 'Le rattachement parent de l’autorité OMO 1 n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_marquage_de_l_autorite_omo_1_a_rattacher_n_a_pas_pu_etre_enregistre' => ['text' => 'Le marquage de l’autorité OMO 1 a rattacher n’a pas pu être enregistré', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_domaine_omo_1_sourceid_value' => ['text' => 'Le domaine OMO 1 {sourceId}{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.unmatchedtemplatedomaincount_domaine_s_des_templates_omo_1_n_ont_pas_d' => ['text' => '{unmatchedTemplateDomainCount} domaine(s) des templates OMO 1 n’ont pas d’équivalence dans les autorités du modèle applique.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.manualparentcount_autorite_s_omo_1_restent_sans_parent_et_sont_signale' => ['text' => '{manualParentCount} autorité(s) OMO 1 restent sans parent et sont signalées en rouge pour rattachement manuel.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_regle_sourceid_value' => ['text' => 'La règle {sourceId}{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.regle_omo_1_sourceid' => ['text' => 'Règle OMO 1 #{sourceId}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_regle_sourceid_conserve_un_rattachement_local_car_son_domaine_omo_1' => ['text' => 'La règle {sourceId} conserve un rattachement local car son domaine OMO 1 n’a pas pu être converti en autorité.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_regle_n_a_pas_pu_etre_importee' => ['text' => 'Une règle n’a pas pu être importée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_attribution_de_role_n_a_pas_pu_etre_creee' => ['text' => 'Une attribution de rôle n’a pas pu être créée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_statut_admin_de_contexte_n_a_pas_pu_etre_importe_value' => ['text' => 'Le statut admin de contexte n’a pas pu être importé{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.value_fichier_omo_1_a_transferer_manuellement_value_2' => ['text' => '{value}Fichier OMO 1 à transférer manuellement{value_2}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_document_n_a_pas_pu_etre_cree' => ['text' => 'Un document n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_projet_n_a_pas_pu_etre_cree' => ['text' => 'Un projet n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_hierarchie_des_projets_n_a_pas_pu_etre_recreee' => ['text' => 'La hiérarchie des projets n’a pas pu être recréée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_membre_de_projet_n_a_pas_pu_etre_importe' => ['text' => 'Un membre de projet n’a pas pu être importé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_suivi_de_projet_n_a_pas_pu_etre_importe' => ['text' => 'Un suivi de projet n’a pas pu être importé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_suivi_de_skippedsourceuserids_membre_s_n_a_pas_pu_etre_importe_car_' => ['text' => 'Le suivi de {skippedSourceUserIds} membre(s) n’a pas pu être importé car ces membres ne figurent pas dans l’import.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_tache_omo_1_sourcetaskid_a_ete_importee_sans_parent_car_son_projet_' => ['text' => 'La tâche OMO 1 #{sourceTaskId} a été importée sans parent car son projet parent est introuvable.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_tache_omo_1_sourcetaskid_au_statut_someday_a_ete_importee_sans_pare' => ['text' => 'La tâche OMO 1 #{sourceTaskId} au statut someday a été importée sans parent date.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_date_de_fin_de_la_tache_omo_1_sourcetaskid_a_ete_ramenee_a_celle_de' => ['text' => 'La date de fin de la tâche OMO 1 #{sourceTaskId} a été ramenée a celle de son projet parent.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_tache_omo_1_sourceid_etait_rattachee_a_un_projet_inaccessible_et_n_' => ['text' => 'La tâche OMO 1 #{sourceId} était rattachée à un projet inaccessible et n’a pas été importée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_tache_source_sourceid_n_a_pas_pu_etre_importee' => ['text' => 'La tâche source #{sourceId} n’a pas pu être importée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_hierarchie_des_sous_projets_n_a_pas_pu_etre_recreee' => ['text' => 'La hiérarchie des sous-projets n’a pas pu être recréée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_lien_projet_document_n_a_pas_pu_etre_cree' => ['text' => 'Un lien projet-document n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_hierarchie_des_documents_n_a_pas_pu_etre_recreee' => ['text' => 'La hiérarchie des documents n’a pas pu être recréée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.activite_omo_1_value' => ['text' => 'Activité OMO 1 #{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_activite_recurrente_n_a_pas_pu_etre_creee' => ['text' => 'Une activité récurrente n’a pas pu être créée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_validation_de_tache_recurrente_n_a_pas_pu_etre_importee' => ['text' => 'Une validation de tâche récurrente n’a pas pu être importée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_projet_modele_d_un_processus_n_a_pas_pu_etre_cree' => ['text' => 'Le projet modèle d’un processus n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_processus_n_a_pas_pu_etre_cree' => ['text' => 'Un processus n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_declenchement_d_un_processus_n_a_pas_pu_etre_cree' => ['text' => 'Le déclenchement d’un processus n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_modele_d_une_etape_de_processus_n_a_pas_pu_etre_cree' => ['text' => 'Le modèle d’une étape de processus n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_etape_de_processus_n_a_pas_pu_etre_creee' => ['text' => 'Une étape de processus n’a pas pu être créée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_recurrence_d_une_activite_de_processus_n_a_pas_pu_etre_creee' => ['text' => 'La récurrence d’une activité de processus n’a pas pu être créée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_hierarchie_des_etapes_de_processus_n_a_pas_pu_etre_recreee' => ['text' => 'La hiérarchie des étapes de processus n’a pas pu être recréée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_dependance_de_processus_n_a_pas_pu_etre_creee' => ['text' => 'Une dépendance de processus n’a pas pu être créée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_execution_de_processus_n_a_pas_pu_etre_importee' => ['text' => 'Une exécution de processus n’a pas pu être importée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_etape_d_execution_de_processus_n_a_pas_pu_etre_importee' => ['text' => 'Une étape d’exécution de processus n’a pas pu être importée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_indicateur_n_a_pas_pu_etre_cree' => ['text' => 'Un indicateur n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_valeur_d_indicateur_n_a_pas_pu_etre_creee' => ['text' => 'Une valeur d’indicateur n’a pas pu être créée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.reunion_omo_1' => ['text' => 'Réunion OMO 1', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_visibilite_omo_1_du_document_documentlabel_est_inconnue_le_document' => ['text' => 'La visibilité OMO 1 du document{documentLabel} est inconnue : le document est restreint à son propriétaire.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_visibilite_omo_1_du_document_documentlabel_value' => ['text' => 'La visibilité OMO 1 du document{documentLabel}{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_visibilite_du_document_n_a_pas_pu_etre_creee_value' => ['text' => 'La visibilité du document n’a pas pu être créée{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_portee_du_document_importe_n_a_pas_pu_etre_creee_value' => ['text' => 'La portée du document importé n’a pas pu être créée : {value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_portee_value_du_document_title_est_invalide_ou_sans_cible_importee_' => ['text' => 'La portée {value} du document "{title}" est invalide ou sans cible importée : accès restreint au propriétaire.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_proces_verbal_n_a_pas_pu_etre_cree' => ['text' => 'Un procès-verbal n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_point_de_proces_verbal_n_a_pas_pu_etre_cree' => ['text' => 'Un point de procès-verbal n’a pas pu être créé', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_hierarchie_des_points_de_proces_verbal_n_a_pas_pu_etre_recreee' => ['text' => 'La hiérarchie des points de procès-verbal n’a pas pu être recréée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.reunion_de_gouvernance' => ['text' => 'Réunion de gouvernance', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.reunion_operationnelle' => ['text' => 'Réunion opérationnelle', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.reunion_mixte' => ['text' => 'Réunion mixte', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.reunion_de_strategie' => ['text' => 'Réunion de stratégie', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.reunion_de_travail' => ['text' => 'Réunion de travail', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.reunion_de_regulation' => ['text' => 'Réunion de régulation', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.reunion_informelle' => ['text' => 'Réunion informelle', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.reunion_legacymeetingtypelabel' => ['text' => 'Réunion {legacyMeetingTypeLabel}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.une_reunion_du_calendrier_n_a_pas_pu_etre_creee' => ['text' => 'Une réunion du calendrier n’a pas pu être créée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_structure_n_a_pas_pu_etre_importee' => ['text' => 'La structure n’a pas pu être importée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_applications_de_l_organisation_n_ont_pas_pu_etre_configurees' => ['text' => 'Les applications de l’organisation n’ont pas pu être configurées.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_tutoriels_de_base_n_ont_pas_pu_etre_rattaches_a_l_organisation_imp' => ['text' => 'Les tutoriels de base n’ont pas pu être rattachés à l’organisation importée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.l_invitation_pour_email_n_a_pas_pu_etre_envoyee' => ['text' => 'L’invitation pour {email} n’a pas pu être envoyée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.impossible_de_copier_les_reglages_du_modele' => ['text' => 'Impossible de copier les réglages du modèle.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.un_parcours_du_modele_n_a_pas_pu_etre_rattache' => ['text' => 'Un parcours du modèle n’a pas pu être rattaché.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_modele_d_organisation_demande_est_introuvable' => ['text' => 'Le modèle d\'organisation demande est introuvable.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.le_modele_n_a_pas_pu_etre_duplique' => ['text' => 'Le modèle n\'a pas pu être duplique.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.cette_autorite_ne_peut_pas_etre_traitee' => ['text' => 'Cette autorité ne peut pas être traitée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.annulation_de_la_delegation_complete_de_l_autorite_label_l_autorite_so' => ['text' => 'Annulation de la délégation complète de l’autorité "{label}" : l’autorité source a été réactivée.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.remontee_de_l_autorite_label_value' => ['text' => 'Remontée de l’autorité "{label}{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.suppression_de_l_autorite_label' => ['text' => 'Suppression de l’autorité "{label}".', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.propertyreferencecount_rattachement_value_de_propriete_remonte_value_2' => ['text' => ' {propertyReferenceCount} rattachement{value} de propriété remonte{value_2}{value_3}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.chaque_autorite_doit_avoir_un_nom' => ['text' => 'Chaque autorité doit avoir un nom.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.chaque_autorite_doit_avoir_un_nom_et_une_autorite_parente' => ['text' => 'Chaque autorité doit avoir un nom et une autorité parente.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.l_autorite_parente_est_maintenant_value' => ['text' => 'l’autorité parente est maintenant "{value}"', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_description_a_ete_modifiee' => ['text' => 'la description a été modifiée', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.modification_de_l_autorite_label_value' => ['text' => 'Modification de l’autorité "{label}" : {value}.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.chaque_nouvelle_autorite_doit_avoir_un_nom' => ['text' => 'Chaque nouvelle autorité doit avoir un nom.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.chaque_nouvelle_autorite_doit_avoir_un_nom_et_une_autorite_parente' => ['text' => 'Chaque nouvelle autorité doit avoir un nom et une autorité parente.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_delegation_complete_a_echoue' => ['text' => 'La délégation complète a échoué.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.delegation_complete_de_l_autorite_label_value' => ['text' => 'Délégation complète de l’autorité "{label}".{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.la_propriete_value_est_obligatoire' => ['text' => 'La propriété "{value}" est obligatoire.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_autorites_n_ont_pas_pu_etre_enregistrees' => ['text' => 'Les autorités n’ont pas pu être enregistrées.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.les_autorites_du_modele_n_ont_pas_pu_etre_enregistrees' => ['text' => 'Les autorités du modèle n’ont pas pu être enregistrées.', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.role' => ['text' => 'Rôle', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.generique' => ['text' => 'Générique', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.regles' => ['text' => 'Règles', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.regle_value' => ['text' => 'Règle #{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.decisions' => ['text' => 'Décisions', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.taches_recurrentes' => ['text' => 'Tâches récurrentes', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.tache_recurrente_id' => ['text' => 'Tâche récurrente #{id}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
                'copy.evenement_value' => ['text' => 'Événement #{value}', 'context' => 'Interface text in class/dbobject/organization.class.php'],
    ];
        }

		public const SYSTEM_ORGANIZATION_ID = 1;
		public const INTERFACE_LEVEL_DISCOVERY = 1;
		public const INTERFACE_LEVEL_AUTONOMOUS = 2;
		public const INTERFACE_LEVEL_EXPERT = 3;
		public const STRUCTURE_DISPLAY_SETTINGS_PARAMETER = 'structureDisplay';
		public const CALENDAR_SETTINGS_PARAMETER = 'calendar';
		public const DEFAULT_CALENDAR_SETTINGS = ['dayStart' => '09:00', 'dayEnd' => '17:00'];
		public const TUTORIAL_SETTINGS_PARAMETER = 'tutorials';
		public const DEFAULT_TUTORIAL_SETTINGS = ['customVideoLayout' => false, 'videoMask' => '/omo/api/lms/branding-client.png'];
		protected $lastDeleteError = '';
		protected static $omo1ImportJournal = null;

	    public static function tableName()
		{
			return 'organization'; // Nom de la table correspondante
		}	

		// Defini le contenu de la table
		public static function rules()
		{
			return [
				[['name'], 'required'],								// Champs obligatoires
				[['id'], 'integer'],								// Nombres entiers
				[['datecreation'], 'datetime'],
				[['name','shortname','domain','url'], 'string'],	// Chaines de caractere
				[['description'], 'text'],
				[['interface_level'], 'integer'],
				[['isModel'], 'boolean'],
				[['latlong'], 'latlong'],
				[['parameters'], 'parameters'],
				[['shortname'], 'unique'],
				[['logo','banner'], 'sizedimage'],	
				[['color'],'color'],				// Images
				[['id'], 'safe'],									// Champs proteges
			];
		}

		// Defini les labels standards pour cet objet, affiches dans les formulaires automatiques
		public static function attributeLabels()
		{
			return [
				'id' => 'ID',
				'name' => 'Nom',
				'description' => 'Description',
				'url' => 'URL pour en savoir plus',
				'shortname' => 'Identifiant URL',
				'domain' => 'Domaine',
				'interface_level' => 'Niveau d’utilisation',
				'isModel' => 'Modèle public',
				'latlong' => 'Position géographique',
				'logo' => 'Logo',
				'banner' => 'Bannière',
				'color' => 'Couleur',
				'datecreation' => 'Date de création',
			];
		}

		public static function attributeDescriptions() {
			return [
				'name' => 'Nom complet de l\'organisation',
				'description' => 'Présentation libre en texte simple, affichée dans les fiches de modèles.',
				'url' => 'Adresse HTTP ou HTTPS du lien En savoir plus dans les fiches de modèles.',
				'shortname' => 'Identifiant utilisé dans l\'URL de l\'organisation',
				'domain' => 'Nom de domaine principal de l\'organisation',
				'interface_level' => 'Niveau global de complexité de l’interface, utilisé pour afficher progressivement les options du logiciel.',
				'latlong' => 'Position géographique facultative de l’organisation pour l’affichage sur une carte.',
				'logo' => 'Logo de l\'organisation',
				'banner' => 'Image de bannière de l\'organisation',
				'color' => 'Couleur principale au format hexadécimal ou texte court',
			];
		}

		public static function attributeLength() {
			return [
				'name' => 100,
				'description' => 16000,
				'url' => 2048,
				'shortname' => 50,
				'domain' => 100,
				'interface_level' => 1,
				'latlong' => 100,
				'logo' => [[320, 320],[160,160]],
				'banner' => [[960, 540],[480, 270]],
				'color' => 10,
			];
		}

		public static function interfaceLevelCatalog(): array
		{
			return array(
				self::INTERFACE_LEVEL_DISCOVERY => array(
					'label' => 'Découverte',
					'description' => 'Les fonctions essentielles sont mises en avant.',
				),
				self::INTERFACE_LEVEL_AUTONOMOUS => array(
					'label' => 'Autonome',
					'description' => 'Les fonctions courantes et de configuration sont accessibles.',
				),
				self::INTERFACE_LEVEL_EXPERT => array(
					'label' => 'Expert',
					'description' => 'Toutes les fonctions et options disponibles sont proposées.',
				),
			);
		}

		public static function attributeValues()
		{
			$values = array();
			foreach (self::interfaceLevelCatalog() as $level => $catalog) {
				$values[] = array($level, $catalog['label']);
			}

			return array(
				'interface_level' => $values,
			);
		}

		public static function normalizeInterfaceLevel($value): int
		{
			$value = (int)$value;
			return array_key_exists($value, self::interfaceLevelCatalog())
				? $value
				: self::INTERFACE_LEVEL_DISCOVERY;
		}

		public function getInterfaceLevel(): int
		{
			return self::normalizeInterfaceLevel($this->get('interface_level'));
		}

		public function isDiscoveryMode(): bool
		{
			return $this->getInterfaceLevel() === self::INTERFACE_LEVEL_DISCOVERY;
		}

		public function canManagePermissionAssignments(): bool
		{
			return !$this->isDiscoveryMode();
		}

		public function canManageHolonPermissionAssignments($isTemplate = false): bool
		{
			return $this->canManagePermissionAssignments()
				&& ($isTemplate || $this->getInterfaceLevel() >= self::INTERFACE_LEVEL_EXPERT);
		}

		public static function publicReadableFields()
		{
			return array(
				'id',
				'isModel',
				'interface_level',
				'name',
				'description',
				'url',
				'shortname',
				'domain',
				'logo',
				'banner',
				'color',
				'latlong',
			);
		}

		public static function fetchPublicMapRows($limit = null): array
		{
			$publicFields = array_values(array_intersect(
				static::publicReadableFields(),
				array('id', 'name', 'description', 'url', 'shortname', 'domain', 'logo', 'banner', 'color', 'latlong')
			));
			if (count($publicFields) === 0) {
				return array();
			}

			$query = "
				SELECT " . implode(', ', $publicFields) . "
				FROM organization
				WHERE latlong IS NOT NULL
				  AND latlong <> ''
				ORDER BY name ASC";
			if ($limit !== null && (int)$limit > 0) {
				$query .= "
				LIMIT " . (int)$limit;
			}

			$rows = self::fetchAll($query);
			if ($rows === false) {
				return array();
			}

			$result = array();
			foreach ($rows as $row) {
				$organizationId = (int)($row['id'] ?? 0);
				if ($organizationId <= 0) {
					continue;
				}

				$organization = new self();
				$organization->loadFromArray($row);

				$latlong = $organization->get('latlong');
				$latitude = is_object($latlong) ? ($latlong->lat ?? null) : null;
				$longitude = is_object($latlong) ? ($latlong->long ?? null) : null;
				if (!is_numeric($latitude) || !is_numeric($longitude)) {
					continue;
				}

				$description = trim(preg_replace('/\s+/u', ' ', (string)$organization->get('description')) ?? '');
				if (mb_strlen($description, 'UTF-8') > 240) {
					$description = rtrim(mb_substr($description, 0, 237, 'UTF-8')) . '...';
				}
				$url = trim((string)$organization->get('url'));
				$result[] = array(
					'id' => $organizationId,
					'name' => trim((string)$organization->get('name')),
					'description' => $description,
					'url' => self::isValidInformationUrl($url) ? $url : '',
					'logo' => trim((string)$organization->get('logo')),
					'color' => trim((string)$organization->get('color')),
					'latlong' => array(
						'lat' => (float)$latitude,
						'long' => (float)$longitude,
					),
				);
			}

			$maturitySummaries = OrganizationalMaturityAssessment::getOrganizationScoreSummaries(array_column($result, 'id'));
			foreach ($result as $index => $row) {
				$result[$index]['maturity'] = $maturitySummaries[$row['id']] ?? null;
			}
			return $result;
		}

		/**
		 * Returns public organization branding ordered by the latest activity in
		 * each organization. History is preferred, with member sign-in activity
		 * used as a fallback. An optional cutoff excludes missing or old activity.
		 */
		public static function fetchPublicLogoRowsByLastConnection(?\DateTimeInterface $activeSince = null): array
		{
			$params = $activeSince === null ? array() : array('active_since' => $activeSince->format('Y-m-d H:i:s'));
			$rows = self::fetchAll(
				"SELECT
					o.id,
					o.name,
					o.shortname,
					o.logo,
					COALESCE(history_activity.last_activity, member_activity.last_connection) AS last_activity
				FROM organization o
				LEFT JOIN (
					SELECT IDorganization, MAX(datecreation) AS last_activity
					FROM history
					WHERE active = 1
					GROUP BY IDorganization
				) history_activity ON history_activity.IDorganization = o.id
				LEFT JOIN (
					SELECT IDorganization, MAX(dateconnexion) AS last_connection
					FROM user_organization
					WHERE active = 1
					GROUP BY IDorganization
				) member_activity ON member_activity.IDorganization = o.id
				WHERE o.logo IS NOT NULL
					AND TRIM(o.logo) <> ''" . ($activeSince === null ? '' : "
				HAVING last_activity >= :active_since") . "
				ORDER BY
					last_activity IS NULL ASC,
					last_activity DESC,
					o.name ASC,
					o.id ASC",
				$params
			);

			if (!is_array($rows)) {
				return array();
			}

			$result = array();
			foreach ($rows as $row) {
				$organization = new self();
				$organization->loadFromArray($row);

				$organizationId = (int)$organization->getId();
				$logo = trim((string)$organization->get('logo'));
				if ($organizationId <= 0 || $logo === '') {
					continue;
				}

				$result[] = array(
					'id' => $organizationId,
					'name' => trim((string)$organization->get('name')),
					'shortname' => trim((string)$organization->get('shortname')),
					'logo' => $logo,
				);
			}

			return $result;
		}

		public function getParametersArray(): array
		{
			$parameters = json_decode((string)$this->get('parameters'), true);
			return is_array($parameters) ? $parameters : array();
		}

        public const MCP_ENABLED_PARAMETER = 'mcp_enabled';
        public const API_ENABLED_PARAMETER = 'api_enabled';
        public const AI_BLOCKED_PARAMETER = 'ai_blocked';

        public function isAiBlocked(): bool
        {
            return in_array($this->getLexiconParameters()[self::AI_BLOCKED_PARAMETER] ?? false, [true, 1, '1'], true);
        }

        public function setAiBlocked(bool $blocked): void
        {
            $parameters = $this->getLexiconParameters();
            $parameters[self::AI_BLOCKED_PARAMETER] = $blocked;
            $this->setParametersArray($parameters);
        }

        public static function allowsInternalAi(int $organizationId): bool
        {
            $organization = new self();
            return $organizationId > 0 && $organization->load($organizationId, true) && !$organization->isAiBlocked();
        }

        public function isApiEnabled(): bool
        {
            return in_array($this->getLexiconParameters()[self::API_ENABLED_PARAMETER] ?? false, [true, 1, '1'], true);
        }

        public function setApiEnabled(bool $enabled): void
        {
            $parameters = $this->getLexiconParameters();
            $parameters[self::API_ENABLED_PARAMETER] = $enabled;
            $this->setParametersArray($parameters);
        }

        public function isMcpEnabled(): bool
        {
            $value = $this->getLexiconParameters()[self::MCP_ENABLED_PARAMETER] ?? false;
            return in_array($value, [true, 1, '1'], true);
        }

        public function setMcpEnabled(bool $enabled): void
        {
            $parameters = $this->getLexiconParameters();
            $parameters[self::MCP_ENABLED_PARAMETER] = $enabled;
            $this->setParametersArray($parameters);
        }

        /** No cache: disabling integrations must reject the next authenticated request. */
        public static function allowsExternalIntegration(int $organizationId, ?string $transport = null): bool
        {
            $organization = new self();
            if ($organizationId <= 0 || !$organization->load($organizationId, true)) return false;
            return match ($transport) {
                'api' => $organization->isApiEnabled(),
                'mcp' => $organization->isMcpEnabled(),
                null => $organization->isApiEnabled() || $organization->isMcpEnabled(),
                default => false,
            };
        }

		public function setParametersArray(array $parameters): void
		{
			$this->set('parameters', $parameters);
		}

		public function getTransferConfigurationParameters(): array
		{
			return array_intersect_key($this->getLexiconParameters(), array_flip(OrganizationTransferConfiguration::ORGANIZATION_KEYS));
		}

		public static function validateTutorialSettings(array $settings): array
		{
			$custom = filter_var($settings['customVideoLayout'] ?? false, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
			$mask = $settings['videoMask'] ?? self::DEFAULT_TUTORIAL_SETTINGS['videoMask'];
			if ($custom === null || !is_string($mask)) {
				throw new \InvalidArgumentException('Invalid tutorial video settings.');
			}
			$mask = trim($mask);
			if ($mask === '') $mask = self::DEFAULT_TUTORIAL_SETTINGS['videoMask'];
			$isLocal = str_starts_with($mask, '/') && !str_starts_with($mask, '//') && !str_contains($mask, '..');
			$isHttps = filter_var($mask, FILTER_VALIDATE_URL) && strtolower((string)parse_url($mask, PHP_URL_SCHEME)) === 'https';
			if (strlen($mask) > 2048 || preg_match('/[\x00-\x20\\\\]/', $mask) || (!$isLocal && !$isHttps)) {
				throw new \InvalidArgumentException('Invalid tutorial video mask URL.');
			}
			return ['customVideoLayout' => $custom, 'videoMask' => $mask];
		}

		public function getTutorialSettings(): array
		{
			$settings = $this->getLexiconParameters()[self::TUTORIAL_SETTINGS_PARAMETER] ?? [];
			try {
				return is_array($settings) ? self::validateTutorialSettings($settings) : self::DEFAULT_TUTORIAL_SETTINGS;
			} catch (\InvalidArgumentException $exception) {
				return self::DEFAULT_TUTORIAL_SETTINGS;
			}
		}

		public function setTutorialSettings(array $settings): void
		{
			$settings = self::validateTutorialSettings($settings);
			$parameters = $this->getLexiconParameters();
			$parameters[self::TUTORIAL_SETTINGS_PARAMETER] = $settings;
			$this->setParametersArray($parameters);
		}

		public static function validateCalendarSettings(array $settings): array
		{
			$start = $settings['dayStart'] ?? null;
			$end = $settings['dayEnd'] ?? null;
			$timePattern = '/^(?:[01][0-9]|2[0-3]):(?:00|30)$/D';
			if (!is_string($start) || !is_string($end) || !preg_match($timePattern, $start)
				|| ($end !== '24:00' && !preg_match($timePattern, $end)) || $start >= $end) {
				throw new \InvalidArgumentException('Invalid calendar hours.');
			}
			return ['dayStart' => $start, 'dayEnd' => $end];
		}

		public function getCalendarSettings(): array
		{
			// Return only calendar defaults, also for background checks without a viewer session.
			$settings = $this->getLexiconParameters()[self::CALENDAR_SETTINGS_PARAMETER] ?? null;
			try {
				return is_array($settings) ? self::validateCalendarSettings($settings) : self::DEFAULT_CALENDAR_SETTINGS;
			} catch (\InvalidArgumentException $exception) {
				return self::DEFAULT_CALENDAR_SETTINGS;
			}
		}

		public function setCalendarSettings(array $settings): void
		{
			$settings = self::validateCalendarSettings($settings);
			$parameters = $this->getLexiconParameters();
			$parameters[self::CALENDAR_SETTINGS_PARAMETER] = $settings;
			$this->setParametersArray($parameters);
		}

		public function getCalendarAvailabilityHours(): array
		{
			$settings = $this->getCalendarSettings();
			$days = MeetingProfile::defaultHours();
			foreach ($days as &$day) {
				$day['open'] = true;
				$day['start'] = $settings['dayStart'];
				$day['end'] = $settings['dayEnd'];
				$day['pause'] = false;
			}
			return $days;
		}

		public function getApplicationViewBaseTypeDefault($applicationKey, $typeId): ?array
		{
			$parameters = $this->getParametersArray();
			$views = UserHolon::normalizeApplicationViewBaseTypeDefaults($parameters[UserHolon::APPLICATION_VIEW_BASE_TYPE_DEFAULTS_PARAMETER] ?? []);
			return $views[UserHolon::makeDashboardBaseTypeKey($typeId)][UserHolon::normalizeApplicationViewKey($applicationKey)] ?? null;
		}

		public function getDashboardBaseTypeDefaultLayout($typeId): ?array
		{
			$parameters = $this->getParametersArray();
			$layouts = UserHolon::normalizeDashboardTemplateLayouts($parameters[UserHolon::DASHBOARD_BASE_TYPE_LAYOUTS_PARAMETER] ?? []);
			return $layouts[UserHolon::makeDashboardBaseTypeKey($typeId)] ?? null;
		}

		public static function getDefaultStructureDisplaySettings(): array
		{
			return array(
				'fadeOpacityStep' => 0.18,
				'maxDescendantDepth' => 0,
				'labelAutoMinRadius' => 18,
				'labelHoverMinRadius' => 18,
				'labelMinFontSize' => 0,
				'textOutlineEnabled' => true,
				'showTerminalMembers' => false,
			);
		}

		public static function normalizeStructureDisplaySettings($settings): array
		{
			$defaults = self::getDefaultStructureDisplaySettings();
			$settings = is_array($settings) ? $settings : array();
			$normalized = $defaults;

			if (isset($settings['fadeOpacityStep']) && is_numeric($settings['fadeOpacityStep'])) {
				$normalized['fadeOpacityStep'] = max(0, min(1, round((float)$settings['fadeOpacityStep'], 3)));
			}

			if (isset($settings['maxDescendantDepth']) && is_numeric($settings['maxDescendantDepth'])) {
				$normalized['maxDescendantDepth'] = max(0, min(20, (int)$settings['maxDescendantDepth']));
			}

			$legacyLabelMinRadius = isset($settings['labelMinRadius']) && is_numeric($settings['labelMinRadius'])
				? max(3, min(200, (int)$settings['labelMinRadius']))
				: null;
			if (isset($settings['labelAutoMinRadius']) && is_numeric($settings['labelAutoMinRadius'])) {
				$normalized['labelAutoMinRadius'] = max(3, min(200, (int)$settings['labelAutoMinRadius']));
			} elseif ($legacyLabelMinRadius !== null) {
				$normalized['labelAutoMinRadius'] = $legacyLabelMinRadius;
			}
			if (isset($settings['labelHoverMinRadius']) && is_numeric($settings['labelHoverMinRadius'])) {
				$normalized['labelHoverMinRadius'] = max(3, min(200, (int)$settings['labelHoverMinRadius']));
			} elseif ($legacyLabelMinRadius !== null) {
				$normalized['labelHoverMinRadius'] = $legacyLabelMinRadius;
			}
			if (isset($settings['labelMinFontSize']) && is_numeric($settings['labelMinFontSize'])) {
				$normalized['labelMinFontSize'] = max(0, min(30, (float)$settings['labelMinFontSize']));
			}

			if (array_key_exists('textOutlineEnabled', $settings)) {
				$value = $settings['textOutlineEnabled'];
				$normalized['textOutlineEnabled'] = !in_array($value, array(false, 0, '0', 'false', 'off', 'no'), true);
			}

			if (array_key_exists('showTerminalMembers', $settings)) {
				$value = $settings['showTerminalMembers'];
				$normalized['showTerminalMembers'] = !in_array($value, array(false, 0, '0', 'false', 'off', 'no'), true);
			}

			return $normalized;
		}

		public function getStructureDisplaySettings(): array
		{
			$parameters = $this->getParametersArray();
			return self::normalizeStructureDisplaySettings(
				$parameters[self::STRUCTURE_DISPLAY_SETTINGS_PARAMETER] ?? array()
			);
		}

		public function setStructureDisplaySettings(array $settings): void
		{
			$parameters = $this->getParametersArray();
			$parameters[self::STRUCTURE_DISPLAY_SETTINGS_PARAMETER] = self::normalizeStructureDisplaySettings($settings);
			$this->setParametersArray($parameters);
		}

		public function getApplicationViewTemplateDefault($applicationKey, $templateKey): ?array
		{
			$applicationKey = UserHolon::normalizeApplicationViewKey($applicationKey);
			$templateKey = UserHolon::normalizeDashboardTemplateKey($templateKey);
			if ($applicationKey === '' || $templateKey === '') {
				return null;
			}
			$parameters = $this->getParametersArray();
			$views = UserHolon::normalizeApplicationViewTemplateDefaults(
				$parameters[UserHolon::APPLICATION_VIEW_TEMPLATE_DEFAULTS_PARAMETER] ?? array()
			);
			return $views[$templateKey][$applicationKey] ?? null;
		}

		public function getApplicationViewDefault($applicationKey): ?array
		{
			$applicationKey = UserHolon::normalizeApplicationViewKey($applicationKey);
			if ($applicationKey === '') {
				return null;
			}

			$parameters = $this->getParametersArray();
			$views = UserHolon::normalizeApplicationViewDefaults(
				$parameters[UserHolon::APPLICATION_VIEW_ORGANIZATION_DEFAULTS_PARAMETER] ?? array()
			);
			return $views[$applicationKey] ?? null;
		}

		public function setApplicationViewDefault($applicationKey, array $view): bool
		{
			$applicationKey = UserHolon::normalizeApplicationViewKey($applicationKey);
			if ($applicationKey === '') {
				return false;
			}

			$parameters = $this->getParametersArray();
			$views = UserHolon::normalizeApplicationViewDefaults(
				$parameters[UserHolon::APPLICATION_VIEW_ORGANIZATION_DEFAULTS_PARAMETER] ?? array()
			);
			$views[$applicationKey] = UserHolon::normalizeApplicationView($view);
			$parameters[UserHolon::APPLICATION_VIEW_ORGANIZATION_DEFAULTS_PARAMETER] = $views;
			$this->setParametersArray($parameters);
			return true;
		}

		public function clearApplicationViewDefault($applicationKey): bool
		{
			$applicationKey = UserHolon::normalizeApplicationViewKey($applicationKey);
			if ($applicationKey === '') {
				return false;
			}

			$parameters = $this->getParametersArray();
			$views = UserHolon::normalizeApplicationViewDefaults(
				$parameters[UserHolon::APPLICATION_VIEW_ORGANIZATION_DEFAULTS_PARAMETER] ?? array()
			);
			unset($views[$applicationKey]);
			if ($views === array()) {
				unset($parameters[UserHolon::APPLICATION_VIEW_ORGANIZATION_DEFAULTS_PARAMETER]);
			} else {
				$parameters[UserHolon::APPLICATION_VIEW_ORGANIZATION_DEFAULTS_PARAMETER] = $views;
			}
			$this->setParametersArray($parameters);
			return true;
		}

		public function getApplicationViewTemplateDefaultForHolon(\dbObject\Holon $holon, $applicationKey): ?array
		{
			return $this->getApplicationViewTemplateDefault($applicationKey, $holon->getDashboardDirectTemplateLayoutKey());
		}

		public function setApplicationViewTemplateDefault($applicationKey, $templateKey, array $view): bool
		{
			$applicationKey = UserHolon::normalizeApplicationViewKey($applicationKey);
			$templateKey = UserHolon::normalizeDashboardTemplateKey($templateKey);
			if ($applicationKey === '' || $templateKey === '') {
				return false;
			}
			$parameters = $this->getParametersArray();
			$views = UserHolon::normalizeApplicationViewTemplateDefaults(
				$parameters[UserHolon::APPLICATION_VIEW_TEMPLATE_DEFAULTS_PARAMETER] ?? array()
			);
			if (!isset($views[$templateKey]) || !is_array($views[$templateKey])) {
				$views[$templateKey] = array();
			}
			$views[$templateKey][$applicationKey] = UserHolon::normalizeApplicationView($view);
			$parameters[UserHolon::APPLICATION_VIEW_TEMPLATE_DEFAULTS_PARAMETER] = $views;
			$this->setParametersArray($parameters);
			return true;
		}

		public function clearApplicationViewTemplateDefault($applicationKey, $templateKey): bool
		{
			$applicationKey = UserHolon::normalizeApplicationViewKey($applicationKey);
			$templateKey = UserHolon::normalizeDashboardTemplateKey($templateKey);
			if ($applicationKey === '' || $templateKey === '') {
				return false;
			}
			$parameters = $this->getParametersArray();
			$views = UserHolon::normalizeApplicationViewTemplateDefaults(
				$parameters[UserHolon::APPLICATION_VIEW_TEMPLATE_DEFAULTS_PARAMETER] ?? array()
			);
			if (isset($views[$templateKey])) {
				unset($views[$templateKey][$applicationKey]);
				if ($views[$templateKey] === array()) {
					unset($views[$templateKey]);
				}
			}
			if ($views === array()) {
				unset($parameters[UserHolon::APPLICATION_VIEW_TEMPLATE_DEFAULTS_PARAMETER]);
			} else {
				$parameters[UserHolon::APPLICATION_VIEW_TEMPLATE_DEFAULTS_PARAMETER] = $views;
			}
			$this->setParametersArray($parameters);
			return true;
		}

		public function getDashboardTemplateDefaultLayout($templateKey): ?array
		{
			$templateKey = UserHolon::normalizeDashboardTemplateKey($templateKey);
			if ($templateKey === '') {
				return null;
			}

			$parameters = $this->getParametersArray();
			$templateLayouts = UserHolon::normalizeDashboardTemplateLayouts(
				$parameters[UserHolon::DASHBOARD_TEMPLATE_LAYOUTS_PARAMETER] ?? array()
			);
			return array_key_exists($templateKey, $templateLayouts) ? $templateLayouts[$templateKey] : null;
		}

		public function getDashboardTemplateDefaultLayoutForHolon(\dbObject\Holon $holon): ?array
		{
			// Nearest configured template wins; an explicitly empty layout stops inheritance.
			foreach ($holon->getDashboardTemplateLayoutKeys(false) as $templateKey) {
				$layout = $this->getDashboardTemplateDefaultLayout($templateKey);
				if ($layout !== null) {
					return $layout;
				}
			}
			return null;
		}

		public function setDashboardTemplateDefaultLayout($templateKey, array $layout): bool
		{
			$templateKey = UserHolon::normalizeDashboardTemplateKey($templateKey);
			if ($templateKey === '') {
				return false;
			}

			$parameters = $this->getParametersArray();
			$templateLayouts = UserHolon::normalizeDashboardTemplateLayouts(
				$parameters[UserHolon::DASHBOARD_TEMPLATE_LAYOUTS_PARAMETER] ?? array()
			);
			$templateLayouts[$templateKey] = UserHolon::normalizeDashboardLayout($layout);
			$parameters[UserHolon::DASHBOARD_TEMPLATE_LAYOUTS_PARAMETER] = $templateLayouts;
			$this->setParametersArray($parameters);
			return true;
		}

		public function clearDashboardTemplateDefaultLayout($templateKey): bool
		{
			$templateKey = UserHolon::normalizeDashboardTemplateKey($templateKey);
			if ($templateKey === '') {
				return false;
			}

			$parameters = $this->getParametersArray();
			$layouts = UserHolon::normalizeDashboardTemplateLayouts(
				$parameters[UserHolon::DASHBOARD_TEMPLATE_LAYOUTS_PARAMETER] ?? array()
			);
			unset($layouts[$templateKey]);
			if ($layouts === array()) {
				unset($parameters[UserHolon::DASHBOARD_TEMPLATE_LAYOUTS_PARAMETER]);
			} else {
				$parameters[UserHolon::DASHBOARD_TEMPLATE_LAYOUTS_PARAMETER] = $layouts;
			}
			$this->setParametersArray($parameters);
			return true;
		}

		public function getDashboardOrganizationDefaultLayout(): ?array
		{
			$parameters = $this->getParametersArray();
			if (!array_key_exists(UserHolon::DASHBOARD_ORGANIZATION_DEFAULT_LAYOUT_PARAMETER, $parameters)) {
				return null;
			}

			return UserHolon::normalizeDashboardLayout(
				$parameters[UserHolon::DASHBOARD_ORGANIZATION_DEFAULT_LAYOUT_PARAMETER]
			);
		}

		public function setDashboardOrganizationDefaultLayout(array $layout): void
		{
			$parameters = $this->getParametersArray();
			$parameters[UserHolon::DASHBOARD_ORGANIZATION_DEFAULT_LAYOUT_PARAMETER] = UserHolon::normalizeDashboardLayout($layout);
			$this->setParametersArray($parameters);
		}

		public function clearDashboardOrganizationDefaultLayout(): void
		{
			$parameters = $this->getParametersArray();
			unset($parameters[UserHolon::DASHBOARD_ORGANIZATION_DEFAULT_LAYOUT_PARAMETER]);
			$this->setParametersArray($parameters);
		}


		public static function getDefaultLexicon(): array
		{
			return array(
				'type1' => ['label' => 'Type 1', 'enabled' => true],
				'type2' => ['label' => 'Type 2', 'enabled' => true],
				'type3' => ['label' => 'Type 3', 'enabled' => true],
				'type4' => ['label' => 'Type 4', 'enabled' => false],
				'type5' => ['label' => 'Type 5', 'enabled' => false],
				'space' => array(
					'label' => 'Espace',
				),
				'circle' => array(
					'label' => 'Cercle',
				),
				'role' => array(
					'label' => 'Rôle',
				),
				'group' => array(
					'label' => 'Groupe',
				),
				'tension' => array(
					'label' => 'Tension',
					'article' => 'une',
				),
				'admin' => array(
					'label' => 'Admin',
				),
				'governance' => array(
					'label' => 'Hors réorg',
				),
			);
		}

		public static function getInitialLexicon(): array
		{
			$lexicon = self::getDefaultLexicon();
			foreach (Property::TYPES as $type) $lexicon[$type]['enabled'] = $type === 'type1';
			$lexicon['type1']['label'] = "d\u{00e9}fini par le parent";
			return $lexicon;
		}

		public function getPropertyTypeSettings(): array
		{
			return array_intersect_key($this->getLexicon(), array_flip(Property::TYPES));
		}

		public function setPropertyTypeSettings(array $settings): void
		{
			$this->setLexicon(array_replace($this->getLexicon(), array_intersect_key($settings, array_flip(Property::TYPES))));
		}

		public static function normalizeLexicon(array $lexicon): array
		{
			$defaults = self::getDefaultLexicon();
			$normalized = $defaults;

			foreach ($defaults as $key => $defaultTerm) {
				$value = $lexicon[$key] ?? array();
				if (is_string($value)) {
					$value = array('label' => $value);
				}
				if (!is_array($value)) {
					$value = array();
				}

				if (array_key_exists('enabled', $defaultTerm) && array_key_exists('enabled', $value)) {
					$normalized[$key]['enabled'] = filter_var($value['enabled'], FILTER_VALIDATE_BOOLEAN);
				}

				$label = trim((string)($value['label'] ?? ''));
				if ($label !== '') {
					$normalized[$key]['label'] = function_exists('mb_substr')
						? mb_substr($label, 0, 80, 'UTF-8')
						: substr($label, 0, 80);
				}

				if (array_key_exists('article', $defaultTerm)) {
					$article = trim((string)($value['article'] ?? ''));
					if ($article !== '') {
						$normalized[$key]['article'] = function_exists('mb_substr')
							? mb_substr($article, 0, 20, 'UTF-8')
							: substr($article, 0, 20);
					}
				}
			}

			return $normalized;
		}

		public function getLexicon(): array
		{
			$parameters = $this->getLexiconParameters();
			$lexicon = $parameters['lexicon'] ?? array();

			return self::normalizeLexicon(is_array($lexicon) ? $lexicon : array());
		}

		protected function getLexiconParameters(): array
		{
			// Public labels and type visibility must not depend on access to private parameters.
			if ($this->needsFullLoadForField('parameters')) $this->load($this->getId());
			$parameters = json_decode((string)($this->_fields['parameters'] ?? ''), true);
			return is_array($parameters) ? $parameters : [];
		}

		protected function getHolonTypeLabelForEditor(int $typeId): string
		{
			if ($typeId === 4) {
				return 'Organisation';
			}

			switch ($typeId) {
				case 3:
					$lexiconKey = 'group';
					break;
				case 2:
					$lexiconKey = 'circle';
					break;
				case 1:
					$lexiconKey = 'role';
					break;
				default:
					$lexiconKey = 'space';
					break;
			}

			return self::getLexiconLabel($this->getLexicon(), $lexiconKey);
		}

		public function setLexicon(array $lexicon): void
		{
			$parameters = $this->getLexiconParameters();
			$parameters['lexicon'] = self::normalizeLexicon($lexicon);
			$this->setParametersArray($parameters);
		}

		public static function getLexiconForOrganizationId($organizationId): array
		{
			$organizationId = (int)$organizationId;
			return self::memoizeRead([__FUNCTION__, $organizationId], static function () use ($organizationId) {
				$organization = new self();
				return $organizationId > 0 && $organization->load($organizationId) ? $organization->getLexicon() : self::getDefaultLexicon();
			});
		}

		public static function getLexiconLabel(array $lexicon, string $key, bool $plural = false): string
		{
			$defaults = self::getDefaultLexicon();
			$defaultLabel = (string)($defaults[$key]['label'] ?? '');
			$label = trim((string)($lexicon[$key]['label'] ?? $defaultLabel));
			if ($label === '') {
				$label = $defaultLabel;
			}

			if ($plural && $label !== '' && !preg_match('/[sxz]$/iu', $label)) {
				$label .= 's';
			}

			return $label;
		}

		/** Adapt application copy only, before interpolation and HTML escaping. */
		public static function formatLexiconText(string $text, ?array $lexicon = null): string
		{
			$pattern = '~(?<![\pL\pN_/{.\\\\|-])(?:(?:(le|du|au|ce|de)\s+)?(holons?)|(hors\s+r[ée]org(?:anisation)?))(?![\pL\pN_}/\\\\|-]|\.[\pL\pN_])~iu';
			if (!preg_match($pattern, $text)) return $text;
			$lexicon ??= self::getLexiconForOrganizationId((int)($_SESSION['currentOrganization'] ?? 0));
			return preg_replace_callback($pattern, static function (array $match) use ($lexicon): string {
				if (!empty($match[3])) {
					$label = self::getLexiconLabel($lexicon, 'governance');
					if ($label === self::getDefaultLexicon()['governance']['label']) return $match[0];
					$upper = $match[3][0] === 'H';
					return ($upper ? mb_strtoupper(mb_substr($label, 0, 1)) : mb_strtolower(mb_substr($label, 0, 1))) . mb_substr($label, 1);
				}
				$plural = strtolower($match[2]) === 'holons';
				$label = self::getLexiconLabel($lexicon, 'space', $plural);
				$upper = $match[2][0] === 'H';
				$label = ($upper ? mb_strtoupper(mb_substr($label, 0, 1)) : mb_strtolower(mb_substr($label, 0, 1))) . mb_substr($label, 1);
				$prefix = $match[1] ?? '';
				if ($prefix === '') return $label;
				if (!$plural && preg_match('/^[aeiouy\x{00e0}\x{00e2}\x{00e4}\x{00e9}\x{00e8}\x{00ea}\x{00eb}\x{00ee}\x{00ef}\x{00f4}\x{00f6}\x{00f9}\x{00fb}\x{00fc}]/iu', $label)) {
					$elisions = ['le' => "l'", 'du' => "de l'", 'au' => "\u{00e0} l'", 'ce' => 'cet ', 'de' => "d'"];
					$replacement = $elisions[strtolower($prefix)];
					if ($prefix[0] !== strtolower($prefix[0])) $replacement = mb_strtoupper(mb_substr($replacement, 0, 1)) . mb_substr($replacement, 1);
					return $replacement . $label;
				}
				return $prefix . ' ' . $label;
			}, $text) ?? $text;
		}

		public function getApplicationLinkByDirectory(string $directory, bool $activeOnly = false): ?\dbObject\OrganizationApplication
		{
			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				return null;
			}

			return \dbObject\OrganizationApplication::loadByOrganizationAndDirectory($organizationId, $directory, $activeOnly);
		}

		public function ensureApplicationLinkByDirectory(string $directory): ?\dbObject\OrganizationApplication
		{
			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				return null;
			}

			return \dbObject\OrganizationApplication::ensureByOrganizationAndDirectory($organizationId, $directory);
		}

		public function getApplicationParametersByDirectory(string $directory, bool $activeOnly = false): array
		{
			$link = $this->getApplicationLinkByDirectory($directory, $activeOnly);
			return $link ? $link->getParametersArray() : array();
		}

		public static function normalizePvPriorityLabels(array $labels): array
		{
			$normalized = array();
			for ($priority = 1; $priority <= 5; $priority++) {
				$label = trim((string)($labels[$priority] ?? $labels[(string)$priority] ?? ''));
				$label = preg_replace('/\s+/u', ' ', $label) ?? '';
				$normalized[$priority] = $label !== ''
					? mb_substr($label, 0, 60, 'UTF-8')
					: 'P' . $priority;
			}

			return $normalized;
		}

		public function getPvDocumentSettings(): array
		{
			$parameters = $this->getApplicationParametersByDirectory('documents');
			$pvSettings = isset($parameters['pv']) && is_array($parameters['pv'])
				? $parameters['pv']
				: array();

			return array(
				'enabled' => !array_key_exists('enabled', $pvSettings) || !empty($pvSettings['enabled']),
				'reviewDays' => self::normalizePvReviewDays($pvSettings['reviewDays'] ?? null),
				'priorityLabels' => self::normalizePvPriorityLabels(
					isset($pvSettings['priorityLabels']) && is_array($pvSettings['priorityLabels'])
						? $pvSettings['priorityLabels']
						: array()
				),
			);
		}

		public function isPvDocumentEnabled(): bool
		{
			return !empty($this->getPvDocumentSettings()['enabled']);
		}

		public static function normalizePvReviewDays($value): int
		{
			$days = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 365]]);
			return $days !== false ? $days : 5;
		}

		public function getPvPriorityLabels(): array
		{
			return $this->getPvDocumentSettings()['priorityLabels'];
		}

		public function getNextcloudDocumentsConfig(): array
		{
			require_once dirname(__DIR__, 2) . '/omo/api/documents/params/shared.php';

			if (\function_exists('omoDocumentsParamsGetNextcloudConfig')) {
				return \omoDocumentsParamsGetNextcloudConfig($this);
			}

			return array(
				'baseUrl' => '',
				'username' => '',
				'appPassword' => '',
				'folder' => '',
			);
		}

		public function hasNextcloudDocumentStorage(): bool
		{
			require_once dirname(__DIR__, 2) . '/omo/api/documents/params/shared.php';

			if (\function_exists('omoDocumentsParamsHasNextcloudConfig')) {
				return \omoDocumentsParamsHasNextcloudConfig($this->getNextcloudDocumentsConfig());
			}

			$config = $this->getNextcloudDocumentsConfig();
			return $config['baseUrl'] !== ''
				&& $config['username'] !== ''
				&& $config['appPassword'] !== '';
		}

		public function getDocumentStorageConfig(): array
		{
			require_once dirname(__DIR__, 2) . '/omo/api/documents/params/shared.php';

			if (function_exists('omoDocumentsParamsGetDocumentStorageConfig')) {
				return omoDocumentsParamsGetDocumentStorageConfig($this);
			}

			return array(
				'type' => '',
				'baseUrl' => '',
				'driveId' => '',
				'username' => '',
				'appPassword' => '',
				'folder' => '',
			);
		}

		public function hasDocumentStorage(): bool
		{
			require_once dirname(__DIR__, 2) . '/omo/api/documents/params/shared.php';

			if (function_exists('omoDocumentsParamsHasDocumentStorageConfig')) {
				return omoDocumentsParamsHasDocumentStorageConfig($this->getDocumentStorageConfig());
			}

			return false;
		}

		public function isKdriveDocumentStorage(): bool
		{
			return ($this->getDocumentStorageConfig()['type'] ?? '') === 'kdrive' && $this->hasDocumentStorage();
		}

		// Both connectors use paths relative to their configured WebDAV root.
		public function isWebdavDocumentStorage(): bool
		{
			return in_array($this->getDocumentStorageConfig()['type'] ?? '', array('kdrive', 'webdav'), true)
				&& $this->hasDocumentStorage();
		}

		public function getDocumentStorageLabel(): string
		{
			return match ($this->getDocumentStorageConfig()['type'] ?? '') {
				'kdrive' => 'kDrive',
				'webdav' => 'WebDAV',
				default => 'Nextcloud',
			};
		}

		public function testDocumentStorageConnection(array $config): array
		{
			require_once dirname(__DIR__, 2) . '/omo/api/documents/params/shared.php';
			$config = function_exists('omoDocumentsParamsNormalizeDocumentStorageConfig')
				? omoDocumentsParamsNormalizeDocumentStorageConfig($config)
				: $config;

			if (($config['type'] ?? '') === 'nextcloud') {
				return $this->testNextcloudDocumentStorageConnection($config);
			}

			if (($config['type'] ?? '') === 'webdav') {
				$result = $this->executeWebdavDocumentsRequest('PROPFIND', '', $config, array(
					'timeout' => 30,
					'headers' => array('Depth: 0', 'Content-Length: 0'),
				));
				if (!empty($result['status'])) {
					$entries = $this->parseWebdavDocumentsEntries((string)($result['body'] ?? ''), '', $config);
					foreach ($entries ?? array() as $entry) {
						if ($entry['path'] === '' && $entry['isFolder']) {
							return array('status' => true, 'text' => self::uiMessage('connexion_webdav_reussie'));
						}
					}
					return array('status' => false, 'text' => self::uiMessage('reponse_webdav_invalide'));
				}
				$key = match ((int)($result['httpCode'] ?? 0)) {
					401 => 'webdav_identifiants_refuses',
					403 => 'webdav_acces_refuse',
					default => '',
				};
				return array('status' => false, 'text' => $key !== '' ? self::uiMessage($key) : $result['text']);
			}

			if (($config['type'] ?? '') !== 'kdrive') {
				return array('status' => false, 'text' => self::uiMessage('type_de_stockage_invalide'));
			}

			if (!function_exists('curl_init')) {
				return array('status' => false, 'text' => self::uiMessage('curl_est_requis_pour_tester_la_connexion_kdrive'));
			}

			$testConfig = $config;
			$testConfig['folder'] = '';
			$result = $this->executeWebdavDocumentsRequest('PROPFIND', '', $testConfig, array(
				'timeout' => 30,
				'headers' => array('Depth: 0', 'Content-Length: 0'),
			));
			if (is_array($result) && !empty($result['status'])) {
				return array('status' => true, 'text' => self::uiMessage('connexion_kdrive_reussie_le_compte_webdav_est_accessible'));
			}

			$httpCode = (int)($result['httpCode'] ?? 0);
			if ($httpCode === 403) {
				return array('status' => false, 'text' => self::uiMessage('kdrive_a_refuse_la_connexion_http_403_verifiez_votre_offre_l_acces_webdav_necessite_ksuite'));
			}
			if ($httpCode === 401) {
				return array('status' => false, 'text' => self::uiMessage('kdrive_refuse_les_identifiants_ou_le_mot_de_passe_d_application'));
			}

			return array('status' => false, 'text' => trim((string)($result['text'] ?? 'La connexion kDrive a échoué.')));
		}

		protected function buildWebdavDocumentsDavUrl(array $config, string $relativePath = ''): string
		{
			$isGeneric = ($config['type'] ?? '') === 'webdav';
			if ($isGeneric) {
				require_once dirname(__DIR__, 2) . '/omo/api/documents/params/shared.php';
				$config = \omoDocumentsParamsNormalizeWebdavConfig($config);
				$baseUrl = $config['baseUrl'];
			} else {
				$driveId = preg_replace('/[^0-9]/', '', trim((string)($config['driveId'] ?? '')));
				$baseUrl = $driveId !== '' ? 'https://' . $driveId . '.connect.kdrive.infomaniak.com' : '';
			}
			if ($baseUrl === '') {
				return '';
			}
			$relativePath = str_replace('\\', '/', $relativePath);
			if (preg_match('#(?:^|/)\.{1,2}(?:/|$)|[\x00-\x1f\x7f]#', $relativePath)) {
				return '';
			}

			$segments = array_filter(
				explode('/', trim((string)($config['folder'] ?? '') . '/' . trim($relativePath, '/'), '/')),
				static function ($segment) {
					return $segment !== '';
				}
			);

			$encodedPath = count($segments) > 0
				? '/' . implode('/', array_map('rawurlencode', $segments))
				: '';
			return $baseUrl . $encodedPath;
		}

		protected function executeWebdavDocumentsRequest(string $method, string $relativePath, array $config, array $options = array()): array
		{
			if (!function_exists('curl_init')) {
				return array('status' => false, 'text' => self::uiMessage('curl_requis_pour_webdav'));
			}
			$url = $this->buildWebdavDocumentsDavUrl($config, $relativePath);
			$username = trim((string)($config['username'] ?? ''));
			$appPassword = (string)($config['appPassword'] ?? '');
			if ($url === '' || $username === '' || $appPassword === '') {
				return array('status' => false, 'text' => self::uiMessage('configuration_webdav_invalide'));
			}

			if (($config['type'] ?? '') === 'webdav' && in_array(strtoupper($method), array('PROPFIND', 'MKCOL'), true)) {
				$url = rtrim($url, '/') . '/';
			}
			$curl = curl_init($url);
			$body = array_key_exists('body', $options) ? $options['body'] : null;
			$headers = !empty($options['headers']) && is_array($options['headers']) ? array_values($options['headers']) : array();
			$timeout = isset($options['timeout']) ? max(5, (int)$options['timeout']) : 120;
			curl_setopt_array($curl, array(
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_FOLLOWLOCATION => false,
				CURLOPT_CUSTOMREQUEST => strtoupper($method),
				CURLOPT_HTTPAUTH => ($config['type'] ?? '') === 'webdav' ? (CURLAUTH_BASIC | CURLAUTH_DIGEST) : CURLAUTH_BASIC,
				CURLOPT_USERPWD => $username . ':' . $appPassword,
				CURLOPT_TIMEOUT => $timeout,
				CURLOPT_HEADER => true,
				CURLOPT_HTTPHEADER => $headers,
				(defined('CURLOPT_PROTOCOLS_STR') ? constant('CURLOPT_PROTOCOLS_STR') : CURLOPT_PROTOCOLS)
					=> defined('CURLOPT_PROTOCOLS_STR') ? 'http,https' : (CURLPROTO_HTTP | CURLPROTO_HTTPS),
			));
			if ($body !== null) {
				curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
			}

			$response = curl_exec($curl);
			$curlError = trim((string)curl_error($curl));
			$httpCode = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
			$headerSize = (int)curl_getinfo($curl, CURLINFO_HEADER_SIZE);
			if ($response === false) {
				return array('status' => false, 'httpCode' => $httpCode, 'text' => $curlError !== '' ? $curlError : self::uiMessage('requete_webdav_echouee'));
			}

			$rawHeaders = substr((string)$response, 0, max(0, $headerSize));
			$responseBody = substr((string)$response, max(0, $headerSize));
			$headerMap = array();
			foreach (preg_split("/\r\n|\n|\r/", $rawHeaders) as $headerLine) {
				$separatorPosition = strpos($headerLine, ':');
				if ($separatorPosition === false) {
					continue;
				}
				$headerName = strtolower(trim(substr($headerLine, 0, $separatorPosition)));
				if ($headerName !== '') {
					$headerMap[$headerName] = trim(substr($headerLine, $separatorPosition + 1));
				}
			}

			return array(
				'status' => $httpCode >= 200 && $httpCode < 300,
				'httpCode' => $httpCode,
				'headers' => $headerMap,
				'body' => $responseBody,
				'text' => $httpCode >= 200 && $httpCode < 300 ? 'OK' : self::uiMessage('requete_webdav_refusee', array('code' => $httpCode)),
			);
		}

		protected function ensureWebdavDocumentsFolder(string $relativeFolder, array $config): array
		{
			$normalizedFolder = trim(str_replace('\\', '/', $relativeFolder), '/');
			if ($normalizedFolder === '') {
				return array('status' => true);
			}

			$currentPath = '';
			foreach (array_filter(explode('/', $normalizedFolder), static function ($segment) { return trim((string)$segment) !== ''; }) as $segment) {
				$currentPath = $currentPath === '' ? $segment : $currentPath . '/' . $segment;
				$result = $this->executeWebdavDocumentsRequest('MKCOL', $currentPath, $config, array('timeout' => 30));
				$httpCode = (int)($result['httpCode'] ?? 0);
				if (!is_array($result) || (!empty($result['status']) ? false : !in_array($httpCode, array(201, 405), true))) {
					return array('status' => false, 'text' => trim((string)($result['text'] ?? self::uiMessage('impossible_de_creer_le_dossier_distant'))));
				}
			}

			return array('status' => true);
		}

		protected function buildWebdavDocumentStorageRoot(array $config): string
		{
			return 'omo-documents';
		}

		public function uploadDocumentFileToStorage(int $documentId, array $uploadedFile): array
		{
			$config = $this->getDocumentStorageConfig();
			if (!in_array($config['type'] ?? '', array('kdrive', 'webdav'), true)) {
				if (($config['type'] ?? '') !== 'nextcloud' || !$this->hasDocumentStorage()) {
					return array('status' => false, 'text' => self::uiMessage('le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation'));
				}
				return $this->uploadDocumentFileToNextcloud($documentId, $uploadedFile);
			}

			$documentId = (int)$documentId;
			$tmpName = trim((string)($uploadedFile['tmp_name'] ?? ''));
			$errorCode = (int)($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE);
			if ($documentId <= 0 || $errorCode !== UPLOAD_ERR_OK || $tmpName === '' || !is_file($tmpName)) {
				return array('status' => false, 'text' => self::uiMessage('aucun_fichier_valide_n_a_ete_televerse'));
			}

			$originalName = trim((string)($uploadedFile['name'] ?? ''));
			$mimeType = trim((string)($uploadedFile['type'] ?? ''));
			if ($mimeType === '' && function_exists('mime_content_type')) {
				$mimeType = trim((string)mime_content_type($tmpName));
			}
			$mimeType = $mimeType !== '' ? $mimeType : 'application/octet-stream';
			$fileSize = isset($uploadedFile['size']) ? (int)$uploadedFile['size'] : (int)filesize($tmpName);
			$remoteFilename = self::sanitizeNextcloudRemoteFilename($originalName !== '' ? $originalName : ('document-' . $documentId));
			$storageDirectory = $this->buildWebdavDocumentStorageRoot($config) . '/' . $documentId;
			$directoryResult = $this->ensureWebdavDocumentsFolder($storageDirectory, $config);
			if (!is_array($directoryResult) || empty($directoryResult['status'])) {
				return $directoryResult;
			}

			$fileContent = file_get_contents($tmpName);
			if ($fileContent === false) {
				return array('status' => false, 'text' => self::uiMessage('impossible_de_lire_le_fichier_a_envoyer'));
			}
			$relativePath = $storageDirectory . '/' . $remoteFilename;
			$uploadResult = $this->executeWebdavDocumentsRequest('PUT', $relativePath, $config, array(
				'body' => $fileContent,
				'timeout' => 300,
				'headers' => array('Content-Type: ' . $mimeType, 'Content-Length: ' . strlen($fileContent)),
			));
			if (!is_array($uploadResult) || empty($uploadResult['status'])) {
				return array('status' => false, 'text' => trim((string)($uploadResult['text'] ?? self::uiMessage('envoi_webdav_echoue'))));
			}

			return array(
				'status' => true,
				'relativePath' => $relativePath,
				'originalName' => $originalName !== '' ? $originalName : $remoteFilename,
				'mimeType' => $mimeType,
				'size' => max(0, $fileSize),
			);
		}

		public function deleteDocumentFileFromStorage(string $relativePath, ?array $storageConfig = null): array
		{
			$config = $storageConfig ?: $this->getDocumentStorageConfig();
			if (!in_array($config['type'] ?? '', array('kdrive', 'webdav'), true)) {
				if (($config['type'] ?? '') !== 'nextcloud' || !$this->hasDocumentStorage()) {
					return array('status' => false, 'text' => self::uiMessage('le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation'));
				}
				return $this->deleteDocumentFileFromNextcloud($relativePath);
			}

			$normalizedPath = trim(str_replace('\\', '/', $relativePath), '/');
			if ($normalizedPath === '') {
				return array('status' => true);
			}
			$result = $this->executeWebdavDocumentsRequest('DELETE', $normalizedPath, $config, array('timeout' => 120));
			$httpCode = (int)($result['httpCode'] ?? 0);
			return in_array($httpCode, array(204, 404), true) || !empty($result['status'])
				? array('status' => true)
				: array('status' => false, 'text' => trim((string)($result['text'] ?? self::uiMessage('impossible_de_supprimer_le_fichier_distant'))));
		}

		public function downloadDocumentFileFromStorage(string $relativePath): array
		{
			$config = $this->getDocumentStorageConfig();
			if (!in_array($config['type'] ?? '', array('kdrive', 'webdav'), true)) {
				if (($config['type'] ?? '') !== 'nextcloud' || !$this->hasDocumentStorage()) {
					return array('status' => false, 'text' => self::uiMessage('le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation'));
				}
				return $this->downloadDocumentFileFromNextcloud($relativePath);
			}

			$normalizedPath = trim(str_replace('\\', '/', $relativePath), '/');
			if ($normalizedPath === '') {
				return array('status' => false, 'text' => self::uiMessage('chemin_de_fichier_distant_invalide'));
			}
			$result = $this->executeWebdavDocumentsRequest('GET', $normalizedPath, $config, array('timeout' => 300, 'headers' => array('Accept: */*')));
			if (!is_array($result) || empty($result['status'])) {
				return array('status' => false, 'text' => trim((string)($result['text'] ?? self::uiMessage('lecture_webdav_echouee'))));
			}

			return array(
				'status' => true,
				'body' => (string)($result['body'] ?? ''),
				'contentType' => trim((string)($result['headers']['content-type'] ?? 'application/octet-stream')),
				'contentLength' => isset($result['headers']['content-length']) ? (int)$result['headers']['content-length'] : strlen((string)($result['body'] ?? '')),
			);
		}

		public function updateDocumentFileContentsOnStorage(string $relativePath, string $contents, string $mimeType = 'application/octet-stream'): array
		{
			$config = $this->getDocumentStorageConfig();
			if (!in_array($config['type'] ?? '', array('kdrive', 'webdav'), true)) {
				if (($config['type'] ?? '') !== 'nextcloud' || !$this->hasDocumentStorage()) {
					return array('status' => false, 'text' => self::uiMessage('le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation'));
				}
				return $this->updateDocumentFileContentsOnNextcloud($relativePath, $contents, $mimeType);
			}

			$normalizedPath = trim(str_replace('\\', '/', $relativePath), '/');
			if ($normalizedPath === '') {
				return array('status' => false, 'text' => self::uiMessage('chemin_de_fichier_distant_invalide'));
			}
			$result = $this->executeWebdavDocumentsRequest('PUT', $normalizedPath, $config, array(
				'body' => $contents,
				'timeout' => 300,
				'headers' => array('Content-Type: ' . ($mimeType !== '' ? $mimeType : 'application/octet-stream'), 'Content-Length: ' . strlen($contents)),
			));
			return !is_array($result) || empty($result['status'])
				? array('status' => false, 'text' => trim((string)($result['text'] ?? self::uiMessage('mise_a_jour_webdav_echouee'))))
				: array('status' => true, 'size' => strlen($contents));
		}

		protected function parseWebdavDocumentsEntries(string $body, string $relativePath, array $config): ?array
		{
			$xml = @simplexml_load_string($body, \SimpleXMLElement::class, LIBXML_NONET);
			if (!($xml instanceof \SimpleXMLElement)) {
				return null;
			}
			$xml->registerXPathNamespace('d', 'DAV:');
			$responses = $xml->xpath('/d:multistatus/d:response');
			if (!is_array($responses) || count($responses) === 0) {
				return null;
			}
			$rootUrl = $this->buildWebdavDocumentsDavUrl($config);
			$root = trim(rawurldecode((string)parse_url($rootUrl, PHP_URL_PATH)), '/');
			$requestPath = rtrim((string)parse_url($this->buildWebdavDocumentsDavUrl($config, $relativePath), PHP_URL_PATH), '/') . '/';
			$entries = array();
			foreach ($responses as $response) {
				$response->registerXPathNamespace('d', 'DAV:');
				$properties = $response->xpath('./d:propstat[contains(d:status, " 200 ")]/d:prop');
				$property = $properties[0] ?? null;
				$hrefs = $response->xpath('./d:href');
				$href = (string)($hrefs[0] ?? '');
				if (!($property instanceof \SimpleXMLElement) || $href === '') {
					continue;
				}
				$hrefUrl = parse_url($href);
				if (!is_array($hrefUrl)) {
					continue;
				}
				if (isset($hrefUrl['host'])) {
					$origin = parse_url($rootUrl);
					if (strtolower($hrefUrl['host']) !== strtolower($origin['host'])
						|| strtolower($hrefUrl['scheme'] ?? $origin['scheme']) !== strtolower($origin['scheme'])
						|| ($hrefUrl['port'] ?? null) !== ($origin['port'] ?? null)) {
						continue;
					}
				}
				$path = (string)($hrefUrl['path'] ?? '');
				if (!str_starts_with($path, '/')) {
					$path = $requestPath . $path;
				}
				$path = trim(rawurldecode($path), '/');
				if (preg_match('#(?:^|/)\.{1,2}(?:/|$)|[\\\\\x00-\x1f\x7f]#', $path)) {
					continue;
				}
				if ($root !== '') {
					if ($path !== $root && !str_starts_with($path, $root . '/')) {
						continue;
					}
					$path = $path === $root ? '' : substr($path, strlen($root) + 1);
				}
				$property->registerXPathNamespace('d', 'DAV:');
				$collections = $property->xpath('./d:resourcetype/d:collection');
				$names = $property->xpath('./d:displayname');
				$types = $property->xpath('./d:getcontenttype');
				$sizes = $property->xpath('./d:getcontentlength');
				$modified = $property->xpath('./d:getlastmodified');
				$entries[] = array(
					'path' => $path,
					'name' => trim((string)($names[0] ?? '')) ?: basename($path),
					'isFolder' => !empty($collections),
					'mimeType' => trim((string)($types[0] ?? '')),
					'size' => max(0, (int)($sizes[0] ?? 0)),
					'modifiedAt' => trim((string)($modified[0] ?? '')),
				);
			}
			return $entries;
		}

		public function listWebdavDocumentsDirectory(string $relativePath): array
		{
			if (!$this->isWebdavDocumentStorage()) {
				return array('status' => false, 'text' => self::uiMessage('le_stockage_webdav_est_indisponible'));
			}
			$config = $this->getDocumentStorageConfig();
			$relativePath = trim(str_replace('\\', '/', $relativePath), '/');
			$result = $this->executeWebdavDocumentsRequest('PROPFIND', $relativePath, $config, array(
				'timeout' => 60,
				'headers' => array('Depth: 1', 'Content-Length: 0'),
			));
			if (empty($result['status'])) {
				return $result;
			}
			$entries = $this->parseWebdavDocumentsEntries((string)($result['body'] ?? ''), $relativePath, $config);
			if ($entries === null) {
				return array('status' => false, 'text' => self::uiMessage('reponse_webdav_invalide'));
			}
			$entries = array_values(array_filter($entries, static function (array $entry) use ($relativePath): bool {
				$parent = dirname($entry['path']);
				return $entry['path'] !== '' && $entry['path'] !== $relativePath
					&& ($parent === '.' ? '' : $parent) === $relativePath;
			}));
			usort($entries, static function (array $left, array $right): int {
				return $left['isFolder'] !== $right['isFolder']
					? ($left['isFolder'] ? -1 : 1)
					: strnatcasecmp($left['name'], $right['name']);
			});
			return array('status' => true, 'entries' => $entries);
		}

		public function getWebdavDocumentsDirectoryInfo(string $relativePath): array
		{
			if (!$this->isWebdavDocumentStorage()) {
				return array('status' => false, 'text' => self::uiMessage('le_stockage_webdav_est_indisponible'));
			}
			$config = $this->getDocumentStorageConfig();
			$relativePath = trim(str_replace('\\', '/', $relativePath), '/');
			$result = $this->executeWebdavDocumentsRequest('PROPFIND', $relativePath, $config, array(
				'timeout' => 60,
				'headers' => array('Depth: 0', 'Content-Length: 0'),
			));
			if (empty($result['status'])) {
				return $result;
			}
			$entries = $this->parseWebdavDocumentsEntries((string)($result['body'] ?? ''), $relativePath, $config);
			if ($entries === null) {
				return array('status' => false, 'text' => self::uiMessage('reponse_webdav_invalide'));
			}
			foreach ($entries as $entry) {
				if ($entry['path'] === $relativePath) {
					return array('status' => true, 'path' => $relativePath, 'fileId' => '', 'isFolder' => $entry['isFolder']);
				}
			}
			return array('status' => false, 'text' => self::uiMessage('dossier_webdav_introuvable'));
		}

		// Keep the existing public entry points for callers using the kDrive API.
		public function listKdriveDocumentsDirectory(string $relativePath): array
		{
			return $this->listWebdavDocumentsDirectory($relativePath);
		}

		public function getKdriveDocumentsDirectoryInfo(string $relativePath): array
		{
			return $this->getWebdavDocumentsDirectoryInfo($relativePath);
		}

		public function listDocumentStorageDirectory(string $relativePath): array
		{
			return $this->isWebdavDocumentStorage()
				? $this->listWebdavDocumentsDirectory($relativePath)
				: $this->listNextcloudDocumentsDirectory($relativePath);
		}

		public function getDocumentStorageDirectoryInfo(string $relativePath): array
		{
			return $this->isWebdavDocumentStorage()
				? $this->getWebdavDocumentsDirectoryInfo($relativePath)
				: $this->getNextcloudDocumentsDirectoryInfo($relativePath);
		}

		public function testNextcloudDocumentStorageConnection(array $config): array
		{
			$baseUrl = rtrim(trim((string)($config['baseUrl'] ?? '')), '/');
			$username = trim((string)($config['username'] ?? ''));
			$appPassword = trim((string)($config['appPassword'] ?? ''));
			$parsedUrl = parse_url($baseUrl);
			if (
				$baseUrl === ''
				|| !is_array($parsedUrl)
				|| !in_array(strtolower((string)($parsedUrl['scheme'] ?? '')), array('http', 'https'), true)
				|| trim((string)($parsedUrl['host'] ?? '')) === ''
				|| $username === ''
				|| $appPassword === ''
			) {
				return array('status' => false, 'text' => self::uiMessage('renseignez_une_url_un_utilisateur_et_un_mot_de_passe_applicatif_nextcloud_valides'));
			}

			if (!function_exists('curl_init')) {
				return array('status' => false, 'text' => self::uiMessage('curl_est_requis_pour_tester_la_connexion_nextcloud'));
			}

			$url = $baseUrl . '/remote.php/dav/files/' . rawurlencode($username) . '/';
			$curl = curl_init($url);
			curl_setopt_array($curl, array(
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_HEADER => true,
				CURLOPT_CUSTOMREQUEST => 'PROPFIND',
				CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
				CURLOPT_USERPWD => $username . ':' . $appPassword,
				CURLOPT_HTTPHEADER => array(
					'Depth: 0',
					'Content-Length: 0',
				),
				CURLOPT_CONNECTTIMEOUT => 10,
				CURLOPT_TIMEOUT => 30,
				CURLOPT_FOLLOWLOCATION => false,
				CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
			));

			$host = strtolower(trim((string)($parsedUrl['host'] ?? '')));
			$localCertificate = '/etc/apache2/ssl/dev-localhost.crt';
			if ($host !== '' && ($host === 'localtest.me' || str_ends_with($host, '.localtest.me')) && is_file($localCertificate)) {
				curl_setopt($curl, CURLOPT_CAINFO, $localCertificate);
			}

			$response = curl_exec($curl);
			$curlError = trim((string)curl_error($curl));
			$httpCode = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
			if ($response === false) {
				return array('status' => false, 'text' => $curlError !== '' ? $curlError : self::uiMessage('copy.la_connexion_nextcloud_a_echoue'));
			}

			if ($httpCode >= 200 && $httpCode < 300) {
				return array('status' => true, 'text' => self::uiMessage('connexion_nextcloud_reussie_le_compte_webdav_est_accessible'));
			}

			if (in_array($httpCode, array(401, 403), true)) {
				return array('status' => false, 'text' => self::uiMessage('nextcloud_refuse_les_identifiants_ou_le_mot_de_passe_applicatif'));
			}

			return array('status' => false, 'text' => 'Nextcloud a répondu avec le code HTTP ' . $httpCode . '.');
		}

		protected function buildNextcloudDocumentsDavUrl(string $relativePath = ''): string
		{
			$config = $this->getNextcloudDocumentsConfig();
			if (!$this->hasNextcloudDocumentStorage()) {
				return '';
			}

			$segments = array_filter(
				array_map('trim', explode('/', trim($relativePath, '/'))),
				static function ($segment) {
					return $segment !== '';
				}
			);

			$encodedPath = '';
			if (count($segments) > 0) {
				$encodedPath = '/' . implode('/', array_map('rawurlencode', $segments));
			}

			return $config['baseUrl']
				. '/remote.php/dav/files/'
				. rawurlencode($config['username'])
				. $encodedPath;
		}

		protected function executeNextcloudDocumentsRequest(string $method, string $relativePath = '', array $options = array()): array
		{
			if (!$this->hasNextcloudDocumentStorage()) {
				return array(
					'status' => false,
					'text' => self::uiMessage('le_stockage_nextcloud_n_est_pas_configure_pour_cette_organisation'),
				);
			}

			if (!function_exists('curl_init')) {
				return array(
					'status' => false,
					'text' => self::uiMessage('curl_est_requis_pour_communiquer_avec_nextcloud'),
				);
			}

			$config = $this->getNextcloudDocumentsConfig();
			$url = !empty($options['davRoot'])
				? rtrim((string)$config['baseUrl'], '/') . '/remote.php/dav/'
				: $this->buildNextcloudDocumentsDavUrl($relativePath);
			if ($url === '') {
				return array(
					'status' => false,
					'text' => self::uiMessage('url_nextcloud_invalide'),
				);
			}

			$headers = array();
			if (!empty($options['headers']) && is_array($options['headers'])) {
				$headers = array_values($options['headers']);
			}

			$curl = curl_init($url);
			$body = array_key_exists('body', $options) ? $options['body'] : null;
			$timeout = isset($options['timeout']) ? max(5, (int)$options['timeout']) : 120;

			curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($curl, CURLOPT_FOLLOWLOCATION, false);
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, strtoupper($method));
			curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
			curl_setopt($curl, CURLOPT_USERPWD, $config['username'] . ':' . $config['appPassword']);
			curl_setopt($curl, CURLOPT_TIMEOUT, $timeout);
			curl_setopt($curl, CURLOPT_HEADER, true);
			curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

			$nextcloudHost = strtolower(trim((string)parse_url($url, PHP_URL_HOST)));
			$localCertificate = '/etc/apache2/ssl/dev-localhost.crt';
			if ($nextcloudHost !== '' && ($nextcloudHost === 'localtest.me' || str_ends_with($nextcloudHost, '.localtest.me')) && is_file($localCertificate)) {
				curl_setopt($curl, CURLOPT_CAINFO, $localCertificate);
			}

			if ($body !== null) {
				curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
			}

			$response = curl_exec($curl);
			$curlError = curl_error($curl);
			$httpCode = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
			$headerSize = (int)curl_getinfo($curl, CURLINFO_HEADER_SIZE);

			if ($response === false) {
				return array(
					'status' => false,
					'text' => $curlError !== '' ? $curlError : self::uiMessage('copy.la_requete_nextcloud_a_echoue'),
				);
			}

			$rawHeaders = substr((string)$response, 0, max(0, $headerSize));
			$responseBody = substr((string)$response, max(0, $headerSize));
			$headerMap = array();
			foreach (preg_split("/\r\n|\n|\r/", $rawHeaders) as $headerLine) {
				$separatorPosition = strpos($headerLine, ':');
				if ($separatorPosition === false) {
					continue;
				}

				$headerName = strtolower(trim(substr($headerLine, 0, $separatorPosition)));
				$headerValue = trim(substr($headerLine, $separatorPosition + 1));
				if ($headerName !== '') {
					$headerMap[$headerName] = $headerValue;
				}
			}

			return array(
				'status' => $httpCode >= 200 && $httpCode < 300,
				'httpCode' => $httpCode,
				'headers' => $headerMap,
				'body' => $responseBody,
				'url' => $url,
				'text' => ($httpCode >= 200 && $httpCode < 300)
					? 'OK'
					: (
						self::uiMessage('copy.requete_nextcloud_refusee_httpcode_value', ['httpCode' => $httpCode, 'value' => trim((string)parse_url($url, PHP_URL_PATH)) !== ''
								? ' pour ' . trim((string)parse_url($url, PHP_URL_PATH))
								: ''])
					),
			);
		}

		protected function ensureNextcloudDocumentsFolder(string $relativeFolder): array
		{
			$normalizedFolder = trim(str_replace('\\', '/', $relativeFolder), '/');
			if ($normalizedFolder === '') {
				return array('status' => true);
			}

			$segments = array_filter(explode('/', $normalizedFolder), static function ($segment) {
				return trim((string)$segment) !== '';
			});
			$currentPath = '';

			foreach ($segments as $segment) {
				$currentPath = $currentPath === '' ? $segment : ($currentPath . '/' . $segment);
				$result = $this->executeNextcloudDocumentsRequest('MKCOL', $currentPath, array(
					'timeout' => 30,
				));

				if (!is_array($result)) {
					return array(
						'status' => false,
						'text' => self::uiMessage('impossible_de_creer_le_dossier_distant'),
					);
				}

				$httpCode = (int)($result['httpCode'] ?? 0);
				if (!in_array($httpCode, array(201, 405), true) && empty($result['status'])) {
					return array(
						'status' => false,
						'text' => trim((string)($result['text'] ?? self::uiMessage('copy.impossible_de_preparer_le_dossier_distant'))),
					);
				}
			}

			return array('status' => true);
		}

		protected function buildNextcloudDocumentStorageRoot(): string
		{
			$config = $this->getNextcloudDocumentsConfig();
			$parts = array();
			if ($config['folder'] !== '') {
				$parts[] = trim($config['folder'], '/');
			}

			$parts[] = 'omo-documents';

			return implode('/', $parts);
		}

		protected static function sanitizeNextcloudRemoteFilename(string $filename): string
		{
			$filename = basename(trim($filename));
			$filename = preg_replace('/[^\pL\pN._-]+/u', '-', $filename);
			$filename = trim((string)$filename, '.-');
			return $filename !== '' ? $filename : ('document-' . date('Ymd-His'));
		}

		public function uploadDocumentFileToNextcloud(int $documentId, array $uploadedFile): array
		{
			$documentId = (int)$documentId;
			if ($documentId <= 0) {
				return array(
					'status' => false,
					'text' => self::uiMessage('document_invalide_pour_le_stockage_distant'),
				);
			}

			$tmpName = trim((string)($uploadedFile['tmp_name'] ?? ''));
			$errorCode = (int)($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE);
			if ($errorCode !== UPLOAD_ERR_OK || $tmpName === '' || !is_file($tmpName)) {
				return array(
					'status' => false,
					'text' => self::uiMessage('aucun_fichier_valide_n_a_ete_televerse'),
				);
			}

			$originalName = trim((string)($uploadedFile['name'] ?? ''));
			$mimeType = trim((string)($uploadedFile['type'] ?? ''));
			if ($mimeType === '' && function_exists('mime_content_type')) {
				$mimeType = trim((string)mime_content_type($tmpName));
			}
			if ($mimeType === '') {
				$mimeType = 'application/octet-stream';
			}

			$fileSize = isset($uploadedFile['size']) ? (int)$uploadedFile['size'] : (int)filesize($tmpName);
			$remoteFilename = self::sanitizeNextcloudRemoteFilename($originalName !== '' ? $originalName : ('document-' . $documentId));
			$storageDirectory = $this->buildNextcloudDocumentStorageRoot() . '/' . $documentId;

			$directoryResult = $this->ensureNextcloudDocumentsFolder($storageDirectory);
			if (!is_array($directoryResult) || empty($directoryResult['status'])) {
				return $directoryResult;
			}

			$fileContent = file_get_contents($tmpName);
			if ($fileContent === false) {
				return array(
					'status' => false,
					'text' => self::uiMessage('impossible_de_lire_le_fichier_a_envoyer_2'),
				);
			}

			$relativePath = $storageDirectory . '/' . $remoteFilename;
			$uploadResult = $this->executeNextcloudDocumentsRequest('PUT', $relativePath, array(
				'body' => $fileContent,
				'timeout' => 300,
				'headers' => array(
					'Content-Type: ' . $mimeType,
					'Content-Length: ' . strlen($fileContent),
				),
			));

			if (!is_array($uploadResult) || empty($uploadResult['status'])) {
				return array(
					'status' => false,
					'text' => trim((string)($uploadResult['text'] ?? self::uiMessage('copy.impossible_d_envoyer_le_fichier_vers_nextcloud'))),
				);
			}

			return array(
				'status' => true,
				'relativePath' => $relativePath,
				'originalName' => $originalName !== '' ? $originalName : $remoteFilename,
				'mimeType' => $mimeType,
				'size' => max(0, $fileSize),
			);
		}

		public function deleteDocumentFileFromNextcloud(string $relativePath): array
		{
			$normalizedPath = trim(str_replace('\\', '/', $relativePath), '/');
			if ($normalizedPath === '') {
				return array('status' => true);
			}

			$result = $this->executeNextcloudDocumentsRequest('DELETE', $normalizedPath, array(
				'timeout' => 120,
			));
			if (!is_array($result)) {
				return array(
					'status' => false,
					'text' => self::uiMessage('impossible_de_supprimer_le_fichier_distant'),
				);
			}

			$httpCode = (int)($result['httpCode'] ?? 0);
			if (in_array($httpCode, array(204, 404), true) || !empty($result['status'])) {
				return array('status' => true);
			}

			return array(
				'status' => false,
				'text' => trim((string)($result['text'] ?? 'Impossible de supprimer le fichier distant.')),
			);
		}

		public function downloadDocumentFileFromNextcloud(string $relativePath): array
		{
			$normalizedPath = trim(str_replace('\\', '/', $relativePath), '/');
			if ($normalizedPath === '') {
				return array(
					'status' => false,
					'text' => self::uiMessage('chemin_de_fichier_distant_invalide'),
				);
			}

			$result = $this->executeNextcloudDocumentsRequest('GET', $normalizedPath, array(
				'timeout' => 300,
				'headers' => array(
					'Accept: */*',
				),
			));
			if (!is_array($result) || empty($result['status'])) {
				return array(
					'status' => false,
					'text' => trim((string)($result['text'] ?? self::uiMessage('copy.impossible_de_recuperer_le_fichier_distant'))),
				);
			}

			return array(
				'status' => true,
				'body' => (string)($result['body'] ?? ''),
				'contentType' => trim((string)(($result['headers']['content-type'] ?? 'application/octet-stream'))),
				'contentLength' => isset($result['headers']['content-length']) ? (int)$result['headers']['content-length'] : strlen((string)($result['body'] ?? '')),
			);
		}

		public function listNextcloudDocumentsDirectory(string $relativePath): array
		{
			$relativePath = trim(str_replace('\\', '/', $relativePath), '/');
			$result = $this->executeNextcloudDocumentsRequest('PROPFIND', $relativePath, array(
				'timeout' => 60,
				'headers' => array('Depth: 1', 'Content-Length: 0'),
			));
			if (!is_array($result) || empty($result['status'])) {
				return array(
					'status' => false,
					'text' => trim((string)($result['text'] ?? 'Impossible de lire le dossier NextCloud.')),
				);
			}

			$xml = @simplexml_load_string((string)($result['body'] ?? ''));
			if (!($xml instanceof \SimpleXMLElement)) {
				return array('status' => false, 'text' => self::uiMessage('la_reponse_webdav_du_dossier_nextcloud_est_invalide'));
			}

			$xml->registerXPathNamespace('d', 'DAV:');
			$responses = $xml->xpath('//d:response');
			if (!is_array($responses)) {
				return array('status' => true, 'entries' => array());
			}

			$config = $this->getNextcloudDocumentsConfig();
			$davPrefix = '/remote.php/dav/files/' . rawurlencode((string)$config['username']) . '/';
			$currentPath = trim($relativePath, '/');
			$entries = array();
			foreach ($responses as $response) {
				$hrefNodes = $response->xpath('./d:href');
				$href = is_array($hrefNodes) && isset($hrefNodes[0]) ? (string)$hrefNodes[0] : '';
				$hrefPath = (string)parse_url($href, PHP_URL_PATH);
				$relativeHref = trim(rawurldecode(str_starts_with($hrefPath, $davPrefix) ? substr($hrefPath, strlen($davPrefix)) : $hrefPath), '/');
				if ($relativeHref === '' || $relativeHref === $currentPath) {
					continue;
				}

				$propertyNodes = $response->xpath('./d:propstat/d:prop');
				$property = is_array($propertyNodes) && isset($propertyNodes[0]) ? $propertyNodes[0] : null;
				if (!($property instanceof \SimpleXMLElement)) {
					continue;
				}
				$collectionNodes = $property->xpath('./d:resourcetype/d:collection');
				$isFolder = is_array($collectionNodes) && count($collectionNodes) > 0;
				$nameNodes = $property->xpath('./d:displayname');
				$name = is_array($nameNodes) && isset($nameNodes[0]) ? trim((string)$nameNodes[0]) : '';
				if ($name === '') {
					$name = basename($relativeHref);
				}
				$typeNodes = $property->xpath('./d:getcontenttype');
				$sizeNodes = $property->xpath('./d:getcontentlength');
				$modifiedNodes = $property->xpath('./d:getlastmodified');
				$entries[] = array(
					'path' => $relativeHref,
					'name' => $name,
					'isFolder' => $isFolder,
					'mimeType' => is_array($typeNodes) && isset($typeNodes[0]) ? trim((string)$typeNodes[0]) : '',
					'size' => is_array($sizeNodes) && isset($sizeNodes[0]) ? max(0, (int)$sizeNodes[0]) : 0,
					'modifiedAt' => is_array($modifiedNodes) && isset($modifiedNodes[0]) ? trim((string)$modifiedNodes[0]) : '',
				);
			}

			usort($entries, static function (array $left, array $right): int {
				if ((bool)$left['isFolder'] !== (bool)$right['isFolder']) {
					return (bool)$left['isFolder'] ? -1 : 1;
				}
				return strnatcasecmp((string)$left['name'], (string)$right['name']);
			});

			return array('status' => true, 'entries' => $entries);
		}

		public function getNextcloudDocumentsDirectoryInfo(string $relativePath): array
		{
			$relativePath = trim(str_replace('\\', '/', $relativePath), '/');
			if ($relativePath === '') {
				return array('status' => false, 'text' => self::uiMessage('chemin_nextcloud_invalide'));
			}

			$result = $this->executeNextcloudDocumentsRequest('PROPFIND', $relativePath, array(
				'timeout' => 60,
				'headers' => array('Depth: 0', 'Content-Length: 0'),
			));
			if (!is_array($result) || empty($result['status'])) {
				return array('status' => false, 'text' => trim((string)($result['text'] ?? 'Impossible de lire le dossier NextCloud.')));
			}

			$xml = @simplexml_load_string((string)($result['body'] ?? ''));
			if (!($xml instanceof \SimpleXMLElement)) {
				return array('status' => false, 'text' => self::uiMessage('la_reponse_webdav_du_dossier_nextcloud_est_invalide'));
			}
			$xml->registerXPathNamespace('d', 'DAV:');
			$xml->registerXPathNamespace('oc', 'http://owncloud.org/ns');
			$responses = $xml->xpath('//d:response');
			$response = is_array($responses) && isset($responses[0]) ? $responses[0] : null;
			if (!($response instanceof \SimpleXMLElement)) {
				return array('status' => false, 'text' => self::uiMessage('le_dossier_nextcloud_est_introuvable'));
			}

			$propertyNodes = $response->xpath('./d:propstat/d:prop');
			$property = is_array($propertyNodes) && isset($propertyNodes[0]) ? $propertyNodes[0] : null;
			if (!($property instanceof \SimpleXMLElement)) {
				return array('status' => false, 'text' => self::uiMessage('les_informations_du_dossier_nextcloud_sont_indisponibles'));
			}
			$property->registerXPathNamespace('d', 'DAV:');
			$property->registerXPathNamespace('oc', 'http://owncloud.org/ns');
			$fileIdNodes = $property->xpath('./oc:fileid');
			$collectionNodes = $property->xpath('./d:resourcetype/d:collection');
			return array(
				'status' => true,
				'path' => $relativePath,
				'fileId' => is_array($fileIdNodes) && isset($fileIdNodes[0]) ? trim((string)$fileIdNodes[0]) : '',
				'isFolder' => is_array($collectionNodes) && count($collectionNodes) > 0,
			);
		}

		public function findNextcloudDocumentsPathByFileId(string $fileId): array
		{
			$fileId = trim($fileId);
			if ($fileId === '' || !preg_match('/^[0-9]+$/', $fileId)) {
				return array('status' => false, 'text' => self::uiMessage('identifiant_nextcloud_invalide'));
			}

			$config = $this->getNextcloudDocumentsConfig();
			$username = trim((string)($config['username'] ?? ''));
			if ($username === '') {
				return array('status' => false, 'text' => self::uiMessage('configuration_nextcloud_invalide'));
			}
			$escapedUsername = htmlspecialchars($username, ENT_XML1 | ENT_QUOTES, 'UTF-8');
			$searchBody = '<?xml version="1.0" encoding="UTF-8"?>'
				. '<d:searchrequest xmlns:d="DAV:" xmlns:oc="http://owncloud.org/ns"><d:basicsearch><d:select><d:prop><d:resourcetype/><oc:fileid/></d:prop></d:select><d:from><d:scope><d:href>/files/' . $escapedUsername . '</d:href><d:depth>infinity</d:depth></d:scope></d:from><d:where><d:eq><d:prop><oc:fileid/></d:prop><d:literal>' . $fileId . '</d:literal></d:eq></d:where><d:orderby/></d:basicsearch></d:searchrequest>';
			$result = $this->executeNextcloudDocumentsRequest('SEARCH', '', array(
				'davRoot' => true,
				'timeout' => 60,
				'body' => $searchBody,
				'headers' => array('Content-Type: text/xml; charset=UTF-8', 'Content-Length: ' . strlen($searchBody)),
			));
			if (!is_array($result) || empty($result['status'])) {
				return array('status' => false, 'text' => trim((string)($result['text'] ?? 'Impossible de rechercher le dossier NextCloud.')));
			}

			$xml = @simplexml_load_string((string)($result['body'] ?? ''));
			if (!($xml instanceof \SimpleXMLElement)) {
				return array('status' => false, 'text' => self::uiMessage('la_reponse_de_recherche_nextcloud_est_invalide'));
			}
			$xml->registerXPathNamespace('d', 'DAV:');
			$xml->registerXPathNamespace('oc', 'http://owncloud.org/ns');
			$responses = $xml->xpath('//d:response');
			$response = is_array($responses) && isset($responses[0]) ? $responses[0] : null;
			if (!($response instanceof \SimpleXMLElement)) {
				return array('status' => false, 'text' => self::uiMessage('le_dossier_nextcloud_est_introuvable'));
			}

			$hrefNodes = $response->xpath('./d:href');
			$hrefPath = is_array($hrefNodes) && isset($hrefNodes[0]) ? (string)parse_url((string)$hrefNodes[0], PHP_URL_PATH) : '';
			$davPrefix = '/remote.php/dav/files/' . rawurlencode($username) . '/';
			$relativePath = trim(rawurldecode(str_starts_with($hrefPath, $davPrefix) ? substr($hrefPath, strlen($davPrefix)) : $hrefPath), '/');
			$propertyNodes = $response->xpath('./d:propstat/d:prop');
			$property = is_array($propertyNodes) && isset($propertyNodes[0]) ? $propertyNodes[0] : null;
			if ($property instanceof \SimpleXMLElement) {
				$property->registerXPathNamespace('d', 'DAV:');
			}
			$collectionNodes = $property instanceof \SimpleXMLElement ? $property->xpath('./d:resourcetype/d:collection') : array();
			return $relativePath === ''
				? array('status' => false, 'text' => self::uiMessage('le_chemin_du_dossier_nextcloud_est_introuvable'))
				: array('status' => true, 'path' => $relativePath, 'isFolder' => is_array($collectionNodes) && count($collectionNodes) > 0);
		}

		public function updateDocumentFileContentsOnNextcloud(string $relativePath, string $contents, string $mimeType = 'application/octet-stream'): array
		{
			$relativePath = trim(str_replace('\\', '/', $relativePath), '/');
			if ($relativePath === '') {
				return array('status' => false, 'text' => self::uiMessage('chemin_de_fichier_distant_invalide'));
			}

			$mimeType = trim($mimeType) !== '' ? trim($mimeType) : 'application/octet-stream';
			$result = $this->executeNextcloudDocumentsRequest('PUT', $relativePath, array(
				'body' => $contents,
				'timeout' => 300,
				'headers' => array(
					'Content-Type: ' . $mimeType,
					'Content-Length: ' . strlen($contents),
				),
			));
			if (!is_array($result) || empty($result['status'])) {
				return array(
					'status' => false,
					'text' => trim((string)($result['text'] ?? self::uiMessage('copy.impossible_de_mettre_a_jour_le_fichier_distant'))),
				);
			}

			return array('status' => true, 'size' => strlen($contents));
		}

		public static function attributePattern()
		{
			return [
				'shortname' => [
					'/^[A-Za-z0-9_-]+$/',
					'use only letters, digits, "-" and "_"'
				],
			];
		}

		protected function normalizeShortname($value)
		{
			$value = is_scalar($value) ? trim((string)$value) : '';
			if ($value === '') {
				return null;
			}

			return strtolower($value);
		}

		protected function validateShortnameValue($value)
		{
			$value = is_scalar($value) ? trim((string)$value) : '';
			if ($value === '') {
				return array(
					'status' => true,
				);
			}

			if (!preg_match('/^[A-Za-z0-9_-]+$/', $value)) {
				return array(
					'status' => false,
					'text' => self::uiMessage('l_identifiant_url_ne_peut_contenir_que_des_lettres_chiffres_tirets_et_underscores'),
				);
			}

			$params = array(
				'shortname' => $value,
			);
			$query = "SELECT id
				FROM organization
				WHERE LOWER(shortname) = :shortname";
			if ((int)$this->getId() > 0) {
				$query .= " AND id != :current_id";
				$params['current_id'] = (int)$this->getId();
			}
			$query .= " LIMIT 1";

			$existing = self::fetchRow($query, $params);
			if ($existing !== false) {
				return array(
					'status' => false,
					'text' => self::uiMessage('cet_identifiant_url_est_deja_utilise_par_une_autre_organisation_choisissez_en_un_autre'),
				);
			}

			return array(
				'status' => true,
			);
		}

		public function set($field, $value)
		{
			if ($field === 'url') {
				$value = is_scalar($value) ? trim((string)$value) : '';
			}
			if ($field === 'shortname') {
				$value = $this->normalizeShortname($value);
			}
			if ($field === 'interface_level') {
				$value = self::normalizeInterfaceLevel($value);
			}

			parent::set($field, $value);
		}

		// Retourne la valeur de base pour le tri
		public static function getOrder() {
			return "name";
		}

		public function save()
		{
			if (!self::isValidInformationUrl((string)$this->get('url'))) {
				return array('status' => false, 'text' => self::uiMessage('l_url_doit_etre_une_adresse_http_ou_https_valide_2048_caracteres_maximum'));
			}
			if ((int)$this->getId() <= 0 && !isset($this->getLexiconParameters()['lexicon'])) {
				$this->setLexicon(self::getInitialLexicon());
			}
			$shortnameValidation = $this->validateShortnameValue($this->get('shortname'));
			if (!is_array($shortnameValidation) || empty($shortnameValidation['status'])) {
				return is_array($shortnameValidation)
					? $shortnameValidation
					: array(
						'status' => false,
						'text' => self::uiMessage('l_identifiant_url_de_l_organisation_est_invalide'),
					);
			}

			return parent::save();
		}

		public static function isValidInformationUrl(string $url): bool
		{
			return $url === '' || (strlen($url) <= 2048
				&& preg_match('~^https?://~i', $url) === 1
				&& filter_var($url, FILTER_VALIDATE_URL) !== false);
		}

		public function instantiateBasicParcours()
		{
			return \dbObject\Parcours::instantiateBasicForOrganization((int)$this->getId());
		}

		public function canView()
		{
			return $this->canViewDetail();
		}

		public function canViewDetail()
		{
			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				return false;
			}

			$currentUserId = function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0);

			if (function_exists('commonUserHasOrganizationMembership') && \commonUserHasOrganizationMembership($currentUserId, $organizationId)) {
				return true;
			}

			if (function_exists('commonCurrentShareCanViewOrganization')) {
				return \commonCurrentShareCanViewOrganization($organizationId);
			}

			return false;
		}

		protected function resolveCurrentUserId()
		{
			return function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0);
		}

		public function getMembership($userId, $activeOnly = false)
		{
			$userId = (int)$userId;
			if ((int)$this->getId() <= 0 || $userId <= 0) {
				return null;
			}

			$membership = new \dbObject\UserOrganization();
			if (!$membership->load(array(
				array('IDuser', $userId),
				array('IDorganization', (int)$this->getId()),
			))) {
				return null;
			}

			if ($activeOnly && !(bool)$membership->get('active')) {
				return null;
			}

			return $membership;
		}

		public function isUserOrganizationAdmin($userId)
		{
			if (function_exists('commonUserHasAdminOverride') && \commonUserHasAdminOverride($userId, (int)$this->getId())) {
				return true;
			}

			if ($userId === $this->resolveCurrentUserId()) {
				return false;
			}

			$membership = $this->getMembership($userId, true);
			return $membership ? $membership->isOrganizationAdmin() : false;
		}

		public function canEdit()
		{
			return $this->isUserOrganizationAdmin($this->resolveCurrentUserId());
		}

		public function canDelete()
		{
			return !$this->isSystemOrganization() && $this->canEdit();
		}

		public function isSystemOrganization()
		{
			return (int)$this->getId() === self::SYSTEM_ORGANIZATION_ID;
		}

		public function countActiveAdminMemberships($excludeUserId = 0)
		{
			$organizationId = (int)$this->getId();
			$excludeUserId = (int)$excludeUserId;
			if ($organizationId <= 0) {
				return 0;
			}

			$query = "
				SELECT parameters
				FROM user_organization
				WHERE IDorganization = :organization_id
				  AND active = 1
			";
			$params = array(
				'organization_id' => $organizationId,
			);

			if ($excludeUserId > 0) {
				$query .= "
				  AND IDuser != :exclude_user_id";
				$params['exclude_user_id'] = $excludeUserId;
			}

			$rows = self::fetchAll($query, $params);
			if ($rows === false) {
				return 0;
			}

			$count = 0;
			foreach ($rows as $row) {
				$parameters = json_decode((string)($row['parameters'] ?? ''), true);
				if (is_array($parameters) && !empty($parameters['isAdmin'])) {
					$count += 1;
				}
			}

			return $count;
		}

		public function ensureDefaultApplicationLinks(): array
		{
			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('organisation_invalide'),
				);
			}

			$result = self::execute(
				"INSERT IGNORE INTO organization_application (IDorganization, IDapplication, position, active)
				SELECT :organization_id, a.id, a.position, 1
				FROM application a",
				array(
					'organization_id' => $organizationId,
				)
			);

			if (!$result) {
				return array(
					'status' => false,
					'message' => self::uiMessage('impossible_d_initialiser_les_applications_de_l_organisation'),
				);
			}

			return array(
				'status' => true,
			);
		}

		public function synchronizeOmo1ImportedApplicationLinks(array $selectedModules, array $sourceModules): array
		{
			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('organisation_invalide'),
				);
			}

			$activeApplicationKeys = array(
				'structure' => true,
			);
			$moduleApplicationMap = array(
				'rules' => array('policy'),
				'members' => array('team'),
				'documents' => array('documents'),
				'projects' => array('projects'),
				'tasks' => array('projects'),
				'checklists' => array('activities'),
				'indicators' => array('stats'),
				'calendar' => array('calendar'),
				'pv' => array('calendar'),
			);
			foreach ($moduleApplicationMap as $module => $applicationKeys) {
				if (empty($selectedModules[$module])) {
					continue;
				}
				foreach ($applicationKeys as $applicationKey) {
					$activeApplicationKeys[$applicationKey] = true;
				}
			}

			$importedAllAvailableModules = true;
			foreach (array_keys($moduleApplicationMap) as $module) {
				if (empty($sourceModules[$module]['selected']) || empty($selectedModules[$module])) {
					$importedAllAvailableModules = false;
					break;
				}
			}

			$applications = new \dbObject\ArrayApplication();
			$applications->load(array(
				'orderBy' => array(
					array('field' => 'position', 'dir' => 'ASC'),
					array('field' => 'id', 'dir' => 'ASC'),
				),
			));
			$links = new \dbObject\ArrayOrganizationApplication();
			$links->load(array(
				'where' => array(
					array('field' => 'IDorganization', 'value' => $organizationId),
				),
			));
			$linksByApplicationId = array();
			foreach ($links as $link) {
				$linksByApplicationId[(int)$link->get('IDapplication')] = $link;
			}

			$activeDirectories = array();
			foreach ($applications as $application) {
				$applicationId = (int)$application->getId();
				if ($applicationId <= 0) {
					continue;
				}

				$directory = strtolower(trim((string)$application->get('directory')));
				$hash = strtolower(trim((string)$application->get('hash')));
				$applicationKey = $directory !== '' ? $directory : $hash;
				$shouldBeActive = $importedAllAvailableModules
					|| ($applicationKey !== '' && isset($activeApplicationKeys[$applicationKey]));
				$link = $linksByApplicationId[$applicationId] ?? null;
				if (!($link instanceof \dbObject\OrganizationApplication)) {
					$link = new \dbObject\OrganizationApplication();
					$link->set('IDorganization', $organizationId);
					$link->set('IDapplication', $applicationId);
					$link->set('position', (int)$application->get('position'));
				}
				$link->set('active', $shouldBeActive ? 1 : 0);
				$saveResult = $link->save();
				if (!is_array($saveResult) || empty($saveResult['status'])) {
					return array(
						'status' => false,
						'message' => self::uiMessage('impossible_de_configurer_les_applications_de_l_organisation_importee'),
					);
				}

				if ($shouldBeActive && $applicationKey !== '') {
					$activeDirectories[] = $applicationKey;
				}
			}

			return array(
				'status' => true,
				'activeApplications' => array_values(array_unique($activeDirectories)),
				'importedAllAvailableModules' => $importedAllAvailableModules,
			);
		}

		protected static function buildIntPlaceholders(array $ids, $prefix, array &$params)
		{
			$placeholders = array();
			foreach (array_values($ids) as $index => $id) {
				$key = $prefix . '_' . $index;
				$placeholders[] = ':' . $key;
				$params[$key] = (int)$id;
			}

			return $placeholders;
		}

		protected function getOrganizationRootHolonIds()
		{
			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				return array();
			}

			$rows = self::fetchAll(
				"SELECT id
				FROM holon
				WHERE IDorganization = :organization_id
				ORDER BY id ASC",
				array(
					'organization_id' => $organizationId,
				)
			);

			if ($rows === false) {
				return array();
			}

			$rootIds = array();
			foreach ($rows as $row) {
				$rootId = (int)($row['id'] ?? 0);
				if ($rootId > 0) {
					$rootIds[$rootId] = $rootId;
				}
			}

			return array_values($rootIds);
		}

		protected function getOrganizationHolonIds()
		{
			$rootIds = $this->getOrganizationRootHolonIds();
			if (count($rootIds) === 0) {
				return array();
			}

			$params = array();
			$idPlaceholders = self::buildIntPlaceholders($rootIds, 'root_holon_id', $params);
			$organizationRootPlaceholders = self::buildIntPlaceholders($rootIds, 'root_holon_org', $params);
			$rows = self::fetchAll(
				"SELECT id
				FROM holon
				WHERE id IN (" . implode(', ', $idPlaceholders) . ")
				   OR IDholon_org IN (" . implode(', ', $organizationRootPlaceholders) . ")
				ORDER BY id ASC",
				$params
			);

			if ($rows === false) {
				return $rootIds;
			}

			$holonIds = array();
			foreach ($rows as $row) {
				$holonId = (int)($row['id'] ?? 0);
				if ($holonId > 0) {
					$holonIds[$holonId] = $holonId;
				}
			}

			return array_values($holonIds);
		}

		protected function deactivateUserHolonLinks($userId, array $holonIds)
		{
			$userId = (int)$userId;
			$holonIds = array_values(array_unique(array_filter(array_map('intval', $holonIds), function ($holonId) {
				return $holonId > 0;
			})));

			if ($userId <= 0 || count($holonIds) === 0) {
				return true;
			}

			$params = array(
				'user_id' => $userId,
			);
			$placeholders = self::buildIntPlaceholders($holonIds, 'holon', $params);
			$rows = self::fetchAll(
				"SELECT id
				FROM user_holon
				WHERE IDuser = :user_id
				  AND is_membership = 1
				  AND IDholon IN (" . implode(', ', $placeholders) . ")",
				$params
			);

			if ($rows === false) {
				return false;
			}

			foreach ($rows as $row) {
				$linkId = (int)($row['id'] ?? 0);
				if ($linkId <= 0) {
					continue;
				}

				$link = new \dbObject\UserHolon();
				if (!$link->load($linkId)) {
					continue;
				}

				$link->set('active', false);
				$saveResult = $link->setHolonAdmin(false);
				if (!is_array($saveResult) || empty($saveResult['status'])) {
					return false;
				}
			}

			return true;
		}

		protected function removeUserHolonLinks($userId, array $holonIds)
		{
			$holonIds = array_values(array_unique(array_filter(array_map('intval', $holonIds))));
			if (count($holonIds) === 0) {
				return true;
			}
			$params = array('user_id' => (int)$userId);
			$placeholders = self::buildIntPlaceholders($holonIds, 'holon', $params);
			$rows = self::fetchAll("SELECT id FROM user_holon WHERE IDuser = :user_id AND IDholon IN (" . implode(', ', $placeholders) . ')', $params);
			if ($rows === false) {
				return false;
			}
			foreach ($rows as $row) {
				$link = new \dbObject\UserHolon();
				if ($link->load((int)($row['id'] ?? 0)) && !$link->delete()) {
					return false;
				}
			}

			return true;
		}

		public function disconnectUserPreservingHistory($userId)
		{
			$organizationId = (int)$this->getId();
			$userId = (int)$userId;
			if ($organizationId <= 0 || $userId <= 0) {
				return array('status' => false, 'message' => self::uiMessage('membre_ou_organisation_invalide'));
			}
			$user = new \dbObject\User();
			if (!$user->load($userId) || $user->isHistoricalPlaceholder()) {
				return array('status' => false, 'message' => self::uiMessage('le_compte_a_retirer_est_introuvable'));
			}
			if ($this->isSystemOrganization()
				&& $this->getMembership($userId, true)
				&& $user->isSiteAdmin()
				&& \dbObject\User::countOtherActiveSiteAdminsInBaseOrganization($userId) === 0) {
				return array('status' => false, 'message' => self::uiMessage('le_dernier_superadmin_ne_peut_pas_quitter_l_organisation_de_base'));
			}
			$pdo = \dbObject\DbObject::getPdo();
			if (!$pdo) {
				return array('status' => false, 'message' => self::uiMessage('connexion_base_de_donnees_indisponible'));
			}

			try {
				$ownsTransaction = !$pdo->inTransaction();
				if ($ownsTransaction) {
					$pdo->beginTransaction();
				}
				$ghostUser = \dbObject\User::getOrCreateHistoricalPlaceholder($organizationId, $user);
				$scopeUpdateResult = \dbObject\Document::normalizeSelfScopedDocumentsForAuthorContext($organizationId, $userId);
				if (!is_array($scopeUpdateResult) || empty($scopeUpdateResult['status'])) {
					throw new \RuntimeException('Les portées des documents lies à ce membre n’ont pas pu être mises à jour.');
				}
				$handlers = array('Holon', 'Rule', 'Project', 'ProjectUser', 'ProjectFollower', 'StatIndicator', 'StatIndicatorValue', 'Checklist', 'ControlActivity', 'Document', 'DocumentPvPoint', 'Event', 'History', 'Tension', 'DecisionProcess', 'DecisionParticipant', 'DecisionProposal', 'ChatThread', 'ChatMessage', 'DeferredProposal', 'UserCompetenceValidation');
				foreach ($handlers as $handler) {
					$className = '\\dbObject\\' . $handler;
					if (!$className::handleUserDeparture($organizationId, $userId, (int)$ghostUser->getId())) {
						throw new \RuntimeException('Les références de ' . $handler . ' n’ont pas pu être mises à jour.');
					}
				}
				if (!$this->removeUserHolonLinks($userId, $this->getOrganizationHolonIds())) {
					throw new \RuntimeException(self::formatLexiconText('Les liens aux holons n’ont pas pu être retirés.', $this->getLexicon()));
				}
				$membership = $this->getMembership($userId);
				if ($membership && !$membership->delete()) {
					throw new \RuntimeException('L’adhésion à l’organisation n’a pas pu être retirée.');
				}
				if ($ownsTransaction && $pdo->inTransaction()) {
					$pdo->commit();
				}
				return array('status' => true, 'ghostUserId' => (int)$ghostUser->getId());
			} catch (\Throwable $exception) {
				if (isset($ownsTransaction) && $ownsTransaction && $pdo->inTransaction()) {
					$pdo->rollBack();
				}
				return array('status' => false, 'message' => $exception->getMessage());
			}
		}

		protected function deleteOrganizationDocuments(array $holonIds)
		{
			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				return true;
			}

			$params = array(
				'organization_id' => $organizationId,
			);
			$query = "
				SELECT id
				FROM document
				WHERE IDorganization = :organization_id
			";

			$holonIds = array_values(array_unique(array_filter(array_map('intval', $holonIds), function ($holonId) {
				return $holonId > 0;
			})));
			if (count($holonIds) > 0) {
				$placeholders = self::buildIntPlaceholders($holonIds, 'document_holon', $params);
				$query .= "
				   OR IDholon IN (" . implode(', ', $placeholders) . ")";
			}

			$rows = self::fetchAll($query, $params);
			if ($rows === false) {
				return false;
			}

			$documentIds = array();
			foreach ($rows as $row) {
				$documentId = (int)($row['id'] ?? 0);
				if ($documentId > 0) {
					$documentIds[$documentId] = $documentId;
				}
			}

			if (count($documentIds) === 0) {
				return true;
			}

			$documentParams = array();
			$documentPlaceholders = self::buildIntPlaceholders(array_values($documentIds), 'document', $documentParams);

			if (!self::execute(
				"DELETE FROM alttext
				WHERE IDdocument IN (" . implode(', ', $documentPlaceholders) . ")",
				$documentParams
			)) {
				return false;
			}

			if (!self::execute(
				"DELETE FROM media
				WHERE IDdocument IN (" . implode(', ', $documentPlaceholders) . ")",
				$documentParams
			)) {
				return false;
			}

			return self::execute(
				"DELETE FROM document
				WHERE id IN (" . implode(', ', $documentPlaceholders) . ")",
				$documentParams
			);
		}

		protected function deleteOrganizationChecklists()
		{
			$organizationId = (int)$this->getId();
			if ($organizationId <= 0 || !self::tableExists('checklist')) {
				return true;
			}

			$params = array('organization_id' => $organizationId);

			if (self::tableExists('checklist_run_item') && self::tableExists('checklist_run')) {
				$runItemParams = array(
					'run_organization_id' => $organizationId,
					'checklist_organization_id' => $organizationId,
				);
				if (!self::execute(
					"DELETE run_item
					FROM process_run_item run_item
					INNER JOIN process_run run ON run.id = run_item.IDchecklistrun
					LEFT JOIN process checklist ON checklist.id = run.IDchecklist
					WHERE run.IDorganization = :run_organization_id
					   OR checklist.IDorganization = :checklist_organization_id",
					$runItemParams
				)) {
					return false;
				}
			}

			if (self::tableExists('checklist_item_occurrence') && self::tableExists('checklist_item')) {
				if (!self::execute(
					"DELETE occurrence
					FROM process_item_occurrence occurrence
					INNER JOIN process_item item ON item.id = occurrence.IDchecklistitem
					INNER JOIN process checklist ON checklist.id = item.IDchecklist
					WHERE checklist.IDorganization = :organization_id",
					$params
				)) {
					return false;
				}
			}

			if (self::tableExists('checklist_run')) {
				$runParams = array(
					'run_organization_id' => $organizationId,
					'checklist_organization_id' => $organizationId,
				);
				if (!self::execute(
					"DELETE run
					FROM process_run run
					LEFT JOIN process checklist ON checklist.id = run.IDchecklist
					WHERE run.IDorganization = :run_organization_id
					   OR checklist.IDorganization = :checklist_organization_id",
					$runParams
				)) {
					return false;
				}
			}

			if (!self::execute(
				"UPDATE process current_checklist
				INNER JOIN process previous_checklist ON previous_checklist.id = current_checklist.IDchecklist_previous
				SET current_checklist.IDchecklist_previous = NULL
				WHERE previous_checklist.IDorganization = :organization_id",
				$params
			)) {
				return false;
			}

			return self::execute(
				"DELETE FROM process
				WHERE IDorganization = :organization_id",
				$params
			);
		}

		public function removeMember($userId, array $options = array())
		{
			$organizationId = (int)$this->getId();
			$userId = (int)$userId;
			$actorUserId = isset($options['actorUserId']) ? (int)$options['actorUserId'] : $this->resolveCurrentUserId();

			if ($organizationId <= 0 || $userId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('membre_ou_organisation_invalide'),
				);
			}

			$membership = $this->getMembership($userId);
			if (!$membership || !(bool)$membership->get('active')) {
				return array(
					'status' => false,
					'message' => self::uiMessage('ce_membre_n_est_pas_actif_dans_cette_organisation'),
				);
			}

			$isSelfRemoval = $actorUserId > 0 && $actorUserId === $userId;
			if ($isSelfRemoval && $this->isSystemOrganization()) {
				$activeMemberCount = (int)self::fetchValue(
					'SELECT COUNT(*) FROM user_organization WHERE IDorganization = :organization_id AND active = 1',
					array('organization_id' => $organizationId)
				);
				if ($activeMemberCount <= 1) {
					return array(
						'status' => false,
						'message' => self::uiMessage('le_dernier_membre_ne_peut_pas_quitter_l_organisation_de_base'),
					);
				}
			}
			$actorIsAdmin = $this->isUserOrganizationAdmin($actorUserId);
			if (!$isSelfRemoval && !$actorIsAdmin) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_n_avez_pas_le_droit_de_modifier_cette_organisation'),
				);
			}

			if ($membership->isOrganizationAdmin() && $this->countActiveAdminMemberships($userId) === 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_dernier_admin_ne_peut_pas_quitter_l_organisation_nommez_un_autre_admin_ou_supprimez_l_o'),
				);
			}

			$pdo = \dbObject\DbObject::getPdo();
			if (!$pdo) {
				return array(
					'status' => false,
					'message' => self::uiMessage('connexion_base_de_donnees_indisponible'),
				);
			}

			try {
				$pdo->beginTransaction();

				$departureResult = $this->disconnectUserPreservingHistory($userId);
				if (empty($departureResult['status'])) {
					throw new \RuntimeException((string)($departureResult['message'] ?? self::uiMessage('copy.le_retrait_du_membre_n_a_pas_pu_etre_finalise')));
				}

				$pdo->commit();

				return array(
					'status' => true,
					'message' => $isSelfRemoval
						? "Vous avez quitte l'organisation."
						: self::uiMessage('copy.le_membre_a_ete_retire_de_l_organisation'),
				);
			} catch (\Throwable $exception) {
				if ($pdo->inTransaction()) {
					$pdo->rollBack();
				}

				return array(
					'status' => false,
					'message' => $exception->getMessage(),
				);
			}
		}

		public function addMember($userId = 0, $email = '')
		{
			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('l_organisation_cible_est_invalide'),
				);
			}

			if (!$this->canEdit()) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_n_avez_pas_le_droit_de_modifier_cette_organisation'),
				);
			}

			$pdo = \dbObject\DbObject::getPdo();
			if (!$pdo) {
				return array(
					'status' => false,
					'message' => self::uiMessage('connexion_base_de_donnees_indisponible'),
				);
			}

			try {
				$pdo->beginTransaction();

				$user = $this->resolveMemberUser($userId, $email);
				$invitationIssue = array();
				$pendingInvitation = \dbObject\Invitation::findPendingForOrganizationUser($organizationId, (int)$user->getId());
				$hasActiveMembership = $this->hasActiveMembershipForUser($user, $organizationId);
				$requiresInvitation = !$hasActiveMembership && !($pendingInvitation instanceof \dbObject\Invitation);
				$canApprovePendingRequest = $pendingInvitation instanceof \dbObject\Invitation && $pendingInvitation->isMemberInitiatedRequest();
				$keepsPendingInvitation = $pendingInvitation instanceof \dbObject\Invitation
					&& !$hasActiveMembership
					&& !$canApprovePendingRequest;
				$isPendingAdd = $requiresInvitation || $keepsPendingInvitation;

				if ($canApprovePendingRequest) {
					$approvalResult = $pendingInvitation->approveByAdmin([
						'approvedByUserId' => (int)$this->resolveCurrentUserId(),
						'sendConfirmationEmail' => false,
					]);
					if (!($approvalResult['status'] ?? false)) {
						throw new \RuntimeException((string)($approvalResult['message'] ?? self::uiMessage('copy.l_ajout_en_attente_n_a_pas_pu_etre_finalise')));
					}
				} elseif ($keepsPendingInvitation) {
					$this->ensureOrganizationMembershipState($user, $organizationId, false);
				} elseif ($requiresInvitation) {
					$this->ensureOrganizationMembershipState($user, $organizationId, false);
					$invitationIssue = \dbObject\Invitation::issue(
						$organizationId,
						(int)$user->getId(),
						(int)$this->resolveCurrentUserId(),
						trim((string)$user->get('email'))
					);

					if (!empty($invitationIssue['created']) && isset($invitationIssue['invitation'])) {
						$invitationIssue['invitation']->sendEmail();
					}
				} else {
					$this->ensureOrganizationMembershipState($user, $organizationId, true);
				}

				$this->recordMemberAddedHistory($user, $organizationId);

				$pdo->commit();

				return array(
					'status' => true,
					'message' => $isPendingAdd
						? (
							!empty($invitationIssue['created'])
								? self::uiMessage('copy.invitation_envoyee_email', ['email' => trim((string)$user->get('email'))])
								: 'Ajout en attente de confirmation : ' . trim((string)$user->get('email'))
						)
						: (
							trim((string)$user->get('email')) !== ''
								? 'Membre ajoute : ' . trim((string)$user->get('email'))
								: 'Membre ajoute.'
						),
					'userId' => (int)$user->getId(),
					'pending' => $isPendingAdd,
				);
			} catch (\Throwable $exception) {
				if ($pdo->inTransaction()) {
					$pdo->rollBack();
				}

				return array(
					'status' => false,
					'message' => $exception->getMessage(),
				);
			}
		}

		public function requestAccess($userId, $message = '')
		{
			$organizationId = (int)$this->getId();
			$userId = (int)$userId;
			$message = trim((string)$message);

			if ($organizationId <= 0 || $userId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('l_organisation_demandee_est_invalide'),
				);
			}

			if ($this->resolveCurrentUserId() !== $userId) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_ne_pouvez_demander_cet_acces_que_pour_votre_propre_compte'),
				);
			}

			$user = new \dbObject\User();
			if (!$user->load($userId)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('votre_profil_utilisateur_est_introuvable'),
				);
			}

			if ($this->hasActiveMembershipForUser($user, $organizationId)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('votre_compte_a_deja_acces_a_cette_organisation'),
				);
			}

			$email = trim(mb_strtolower((string)$user->getScopedEmail($organizationId), 'UTF-8'));
			if ($email === '') {
				$email = trim(mb_strtolower((string)$user->get('email'), 'UTF-8'));
			}

			if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('votre_compte_doit_disposer_d_une_adresse_e_mail_valide_pour_envoyer_cette_demande'),
				);
			}

			$pdo = \dbObject\DbObject::getPdo();
			if (!$pdo) {
				return array(
					'status' => false,
					'message' => self::uiMessage('connexion_base_de_donnees_indisponible'),
				);
			}

			try {
				$pdo->beginTransaction();

				$this->ensureOrganizationMembershipState($user, $organizationId, false);
				$invitationIssue = \dbObject\Invitation::issue(
					$organizationId,
					$userId,
					$userId,
					$email,
					[
						'requestOrigin' => \dbObject\Invitation::REQUEST_ORIGIN_MEMBER,
						'requestMessage' => $message,
					]
				);

				if (!empty($invitationIssue['created']) && isset($invitationIssue['invitation'])) {
					$invitationIssue['invitation']->sendEmail();
				}

				$pdo->commit();

				$existingInvitation = $invitationIssue['invitation'] ?? null;
				if ($existingInvitation instanceof \dbObject\Invitation && !$existingInvitation->isMemberInitiatedRequest()) {
					return array(
						'status' => true,
						'created' => false,
						'message' => self::uiMessage('une_invitation_est_deja_en_attente_pour_cette_organisation'),
					);
				}

				return array(
					'status' => true,
					'created' => !empty($invitationIssue['created']),
					'message' => !empty($invitationIssue['created'])
						? self::uiMessage('copy.votre_demande_a_ete_envoyee_aux_administrateurs')
						: self::uiMessage('copy.une_demande_est_deja_en_attente_pour_cette_organisation'),
				);
			} catch (\Throwable $exception) {
				if ($pdo->inTransaction()) {
					$pdo->rollBack();
				}

				return array(
					'status' => false,
					'message' => $exception->getMessage(),
				);
			}
		}

		public function delete()
		{
			return $this->deleteInternal(true);
		}

		/**
		 * Delete an organization as part of the deletion of its sole active member.
		 * The caller has already established the account-deletion constraints; this
		 * deliberately does not rely on the current session's organization rights.
		 */
		public function deleteForAccountDeletion($userId)
		{
			$userId = (int)$userId;
			if ($userId <= 0 || $this->isSystemOrganization()) {
				$this->lastDeleteError = self::uiMessage('copy.l_organisation_ne_peut_pas_etre_supprimee_avec_ce_profil');
				return false;
			}

			$activeMemberCount = (int)self::fetchValue(
				"SELECT COUNT(*) FROM user_organization WHERE IDorganization = :organization_id AND active = 1",
				array('organization_id' => (int)$this->getId())
			);
			$membership = $this->getMembership($userId, true);
			if (!$membership || $activeMemberCount !== 1) {
				$this->lastDeleteError = self::uiMessage('copy.l_organisation_doit_avoir_exactement_un_membre_actif_pour_etre_supprim');
				return false;
			}

			return $this->deleteInternal(false);
		}

		protected function deleteInternal($requirePermission)
		{
			$this->lastDeleteError = '';

			if ($requirePermission && !$this->canDelete()) {
				$this->lastDeleteError = "Vous n'avez pas le droit de supprimer cette organisation.";
				return false;
			}

			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				$this->lastDeleteError = "L'organisation est invalide.";
				return false;
			}

			$pdo = \dbObject\DbObject::getPdo();
			if (!$pdo) {
				$this->lastDeleteError = self::uiMessage('copy.la_connexion_a_la_base_de_donnees_n_est_pas_disponible');
				return false;
			}

			try {
				$ownsTransaction = !$pdo->inTransaction();
				if ($ownsTransaction) {
					$pdo->beginTransaction();
				}

				$rootHolonIds = $this->getOrganizationRootHolonIds();
				$holonIds = $this->getOrganizationHolonIds();

				if (!$this->deleteOrganizationDocuments($holonIds)) {
					throw new \RuntimeException(self::uiMessage('copy.les_documents_de_l_organisation_n_ont_pas_pu_etre_supprimes'));
				}

				if (!$this->deleteOrganizationChecklists()) {
					throw new \RuntimeException(self::uiMessage('copy.les_processus_de_l_organisation_n_ont_pas_pu_etre_supprimes'));
				}

				if (!self::execute(
					"DELETE FROM holon_share_link
					WHERE IDorganization = :organization_id",
					array('organization_id' => $organizationId)
				)) {
					throw new \RuntimeException(self::uiMessage('copy.les_liens_de_partage_n_ont_pas_pu_etre_supprimes'));
				}

				if (!self::execute(
					"DELETE FROM invitation
					WHERE IDorganization = :organization_id",
					array('organization_id' => $organizationId)
				)) {
					throw new \RuntimeException(self::uiMessage('copy.les_invitations_n_ont_pas_pu_etre_supprimees'));
				}

				if (!self::execute(
					"DELETE FROM history
					WHERE IDorganization = :organization_id",
					array('organization_id' => $organizationId)
				)) {
					throw new \RuntimeException(self::uiMessage('copy.l_historique_n_a_pas_pu_etre_supprime'));
				}

				if (!self::execute(
					"DELETE FROM organization_application
					WHERE IDorganization = :organization_id",
					array('organization_id' => $organizationId)
				)) {
					throw new \RuntimeException(self::uiMessage('copy.les_applications_d_organisation_n_ont_pas_pu_etre_supprimees'));
				}

				if (!self::execute(
					"DELETE FROM organization_parcours
					WHERE IDorganization = :organization_id",
					array('organization_id' => $organizationId)
				)) {
					throw new \RuntimeException(self::uiMessage('copy.les_parcours_d_organisation_n_ont_pas_pu_etre_supprimes'));
				}

				if (count($holonIds) > 0) {
					$holonParams = array();
					$holonPlaceholders = self::buildIntPlaceholders($holonIds, 'delete_holon', $holonParams);

					if (!self::execute(
						"DELETE FROM user_holon
						WHERE IDholon IN (" . implode(', ', $holonPlaceholders) . ")",
						$holonParams
					)) {
						throw new \RuntimeException(self::formatLexiconText("Les liens membres des holons n'ont pas pu être supprimés.", $this->getLexicon()));
					}

					// Les regles rattachees a une autorite bloquent sa suppression (FK restrictive).
					// Nettoyer ces regles et les autorites avant la suppression recursive des holons.
					if (!self::execute(
						"DELETE FROM rule
						WHERE IDauthority IN (
							SELECT id FROM authority
							WHERE IDholon IN (" . implode(', ', $holonPlaceholders) . ")
						)",
						$holonParams
					)) {
						throw new \RuntimeException(self::uiMessage('copy.les_regles_d_autorite_n_ont_pas_pu_etre_supprimees'));
					}

					if (!self::execute(
						"UPDATE authority
						SET IDauthority_parent = NULL
						WHERE IDholon IN (" . implode(', ', $holonPlaceholders) . ")",
						$holonParams
					)) {
						throw new \RuntimeException(self::uiMessage('copy.les_liens_entre_domaines_d_autorite_n_ont_pas_pu_etre_supprimes'));
					}

					if (!self::execute(
						"DELETE FROM authority
						WHERE IDholon IN (" . implode(', ', $holonPlaceholders) . ")",
						$holonParams
					)) {
						throw new \RuntimeException(self::uiMessage('copy.les_domaines_d_autorite_n_ont_pas_pu_etre_supprimes'));
					}
				}

				if (count($rootHolonIds) > 0) {
					$rootParams = array();
					$rootPlaceholders = self::buildIntPlaceholders($rootHolonIds, 'root_delete', $rootParams);

					if (!self::execute(
						"DELETE FROM property
						WHERE IDholon_organization IN (" . implode(', ', $rootPlaceholders) . ")",
						$rootParams
					)) {
						throw new \RuntimeException(self::uiMessage('copy.les_definitions_de_proprietes_n_ont_pas_pu_etre_supprimees'));
					}

					foreach ($rootHolonIds as $rootHolonId) {
						$rootHolon = new \dbObject\Holon();
						if ($rootHolon->load((int)$rootHolonId) && !$rootHolon->delete()) {
							throw new \RuntimeException(self::uiMessage('copy.la_structure_de_l_organisation_n_a_pas_pu_etre_supprimee'));
						}
					}
				}

				if (!self::execute(
					"DELETE FROM user_organization
					WHERE IDorganization = :organization_id",
					array('organization_id' => $organizationId)
				)) {
					throw new \RuntimeException(self::uiMessage('copy.les_membres_de_l_organisation_n_ont_pas_pu_etre_supprimes'));
				}

				if (!parent::delete()) {
					throw new \RuntimeException(self::uiMessage('copy.l_organisation_n_a_pas_pu_etre_supprimee'));
				}

				if ($ownsTransaction && $pdo->inTransaction()) {
					$pdo->commit();
				}
				return true;
			} catch (\Throwable $exception) {
				if (isset($ownsTransaction) && $ownsTransaction && $pdo->inTransaction()) {
					$pdo->rollBack();
				}

				$this->lastDeleteError = trim((string)$exception->getMessage());
				if ($this->lastDeleteError === '') {
					$this->lastDeleteError = self::uiMessage('copy.l_organisation_n_a_pas_pu_etre_supprimee');
				}
				\dbObject\DbObject::registerDbError(
					'organization_delete',
					array('organization_id' => $organizationId),
					$exception
				);

				return false;
			}
		}

		public function getLastDeleteError()
		{
			return (string)$this->lastDeleteError;
		}

		public static function resolveFromHost($host, $defaultId = 1) {
			$host = is_string($host) ? trim($host) : "";
			if ($host === "") {
				return false;
			}

			$host = preg_replace('/:\d+$/', '', $host);
			$parts = array_values(array_filter(explode(".", $host)));
			$rootPartCount = commonGetHostRootPartCount($parts);

			$organization = new self();
			if (count($parts) <= $rootPartCount) {
				return $organization->load((int)$defaultId) ? $organization : false;
			}

			return $organization->load(['shortname', $parts[0]]) ? $organization : false;
		}

		public function getStructuralRootHolon()
		{
			$rootId = self::memoizeRead([__FUNCTION__, (int)$this->getId()],
				fn () => (int)($this->loadStructuralRootHolon()?->getId() ?? 0));
			if ($rootId <= 0) {
				return null;
			}
			$holon = new \dbObject\Holon();
			$holon->setId($rootId);
			return $holon;
		}

		protected function loadStructuralRootHolon()
		{
			if ((int)$this->getId() <= 0) {
				return null;
			}

			$holons = new \dbObject\ArrayHolon();
			$holons->load(array(
				'where' => array(
					array('field' => 'IDorganization', 'value' => (int)$this->getId()),
					array('field' => 'active', 'value' => 1),
					array('field' => 'visible', 'value' => 1),
				),
				'whereAny' => array(
					array('field' => 'IDholon_parent', 'op' => 'is null'),
					array('field' => 'IDholon_parent', 'value' => 0),
				),
				'orderBy' => array(
					array('field' => 'id', 'dir' => 'ASC'),
				),
				'limit' => 1,
			));

			foreach ($holons as $holon) {
				return $holon;
			}

			return null;
		}

		protected function getStructuralInitializationTemplateName(\dbObject\Holon $holon)
		{
			$templateName = trim((string)$holon->get('templatename'));
			if ($templateName !== '') {
				return $templateName;
			}

			return $holon->getDisplayName();
		}

		protected function getHolonMediaFieldData(\dbObject\Holon $holon, $field, $lockField)
		{
			$field = (string)$field;
			$lockField = (string)$lockField;
			$template = $holon->getTemplateHolon();
			$localValue = trim((string)$holon->get($field));
			$inheritedValue = '';
			$effectiveValue = '';
			$localLocked = (bool)$holon->get($lockField);
			$inheritedLocked = false;

			if ($template) {
				$inheritedLocked = $template->getEffectiveTemplateBooleanField($lockField);
				if ($field === 'icon') {
					$inheritedValue = $template->getEffectiveIcon();
				}
			}

			if ($field === 'icon') {
				$effectiveValue = $holon->getEffectiveIcon();
			}

			return array(
				'value' => $localValue,
				'inheritedValue' => $inheritedValue,
				'effectiveValue' => $effectiveValue,
				'locked' => $localLocked,
				'inheritedLocked' => $inheritedLocked,
				'effectiveLocked' => $localLocked || $inheritedLocked,
			);
		}

		protected function getHolonIllustrationData(\dbObject\Holon $holon)
		{
			$icon = $this->getHolonMediaFieldData($holon, 'icon', 'lockedicon');

			return array(
				'icon' => $icon['value'],
				'inheritedIcon' => $icon['inheritedValue'],
				'effectiveIcon' => $icon['effectiveValue'],
				'lockedIcon' => $icon['locked'],
				'inheritedLockedIcon' => $icon['inheritedLocked'],
				'effectiveLockedIcon' => $icon['effectiveLocked'],
			);
		}

		public function getStructuralInitializationTemplates()
		{
			$templates = array();
			foreach (self::getPublicModelCatalog() as $model) {
				$templates[] = array(
					'id' => (int)$model['rootHolonId'],
					'name' => (string)$model['name'],
					'sourceOrganizationId' => (int)$model['id'],
					'sourceOrganizationName' => (string)$model['name'],
					'color' => (string)$model['color'],
					'icon' => (string)$model['logo'],
					'banner' => (string)$model['banner'],
				);
			}

			return $templates;
		}

		public static function getPublicModelCatalog(): array
		{
			$rows = self::fetchAll(
				"SELECT o.id, o.name, o.description, o.url, o.color, o.logo, o.banner, h.id AS root_holon_id
				FROM organization o
				INNER JOIN holon h ON h.IDorganization = o.id
					AND h.IDtypeholon = 4
					AND h.active = 1
					AND h.visible = 1
					AND (h.IDholon_parent IS NULL OR h.IDholon_parent = 0)
				WHERE o.isModel = 1
				ORDER BY o.name ASC, o.id ASC"
			);
			if (!is_array($rows)) {
				return array();
			}

			return array_map(static function (array $row): array {
				return array(
					'id' => (int)($row['id'] ?? 0),
					'name' => trim((string)($row['name'] ?? '')),
					'description' => trim((string)($row['description'] ?? '')),
					'url' => self::isValidInformationUrl(trim((string)($row['url'] ?? ''))) ? trim((string)($row['url'] ?? '')) : '',
					'color' => trim((string)($row['color'] ?? '')),
					'logo' => trim((string)($row['logo'] ?? '')),
					'banner' => trim((string)($row['banner'] ?? '')),
					'rootHolonId' => (int)($row['root_holon_id'] ?? 0),
				);
			}, $rows);
		}

		public static function isPublicModelRootHolon(\dbObject\Holon $holon): bool
		{
			if ((int)$holon->get('IDtypeholon') !== 4 || !(bool)$holon->get('active')) {
				return false;
			}
			$organization = new self();
			return $organization->load((int)$holon->get('IDorganization'))
				&& $organization->isSharedAsTemplate()
				&& (int)($organization->getSharedTemplateRootHolon() ? $organization->getSharedTemplateRootHolon()->getId() : 0) === (int)$holon->getId();
		}

		public function getStructuralInitializationData()
		{
			return array(
				'organizationId' => (int)$this->getId(),
				'organizationName' => trim((string)$this->get('name')),
				'hasStructure' => $this->getStructuralRootHolon() !== null,
				'templates' => $this->getStructuralInitializationTemplates(),
			);
		}

		public function getSharedTemplateRootHolon()
		{
			static $cache = array();

			$organizationId = (int)$this->getId();
			if ($organizationId <= 0) {
				return null;
			}

			if (array_key_exists($organizationId, $cache)) {
				return $cache[$organizationId] ?: null;
			}

			if (!(bool)$this->get('isModel')) {
				$cache[$organizationId] = false;
				return null;
			}

			$row = self::fetchRow(
				"SELECT id FROM holon WHERE IDorganization = :organization_id AND IDtypeholon = 4 AND active = 1 AND visible = 1 AND (IDholon_parent IS NULL OR IDholon_parent = 0) ORDER BY id ASC LIMIT 1",
				array('organization_id' => $organizationId)
			);

			$holonId = $row !== false ? (int)($row['id'] ?? 0) : 0;
			if ($holonId <= 0) {
				$cache[$organizationId] = false;
				return null;
			}

			$holon = new \dbObject\Holon();
			$cache[$organizationId] = $holon->load($holonId) ? $holon : false;

			return $cache[$organizationId] ?: null;
		}

		public function isSharedAsTemplate()
		{
			return (bool)$this->get('isModel') && $this->getSharedTemplateRootHolon() !== null;
		}

		public function getSharedTemplateName()
		{
			return $this->isSharedAsTemplate() ? trim((string)$this->get('name')) : '';
		}

		protected function createStructuralRootHolon($userId = 0, ?\dbObject\Holon $sourceTemplate = null)
		{
			$organizationName = trim((string)$this->get('name'));
			if ($organizationName === '') {
				$organizationName = 'Organisation ' . (int)$this->getId();
			}

			$rootHolon = new \dbObject\Holon();
			$rootHolon->set('name', $organizationName);
			$rootHolon->set('templatename', null);
			$rootHolon->set('IDtypeholon', 4);
			$rootHolon->set('IDholon_parent', null);
			$rootHolon->set('IDholon_template', null);
			$rootHolon->set('IDholon_org', null);
			$rootHolon->set('IDorganization', (int)$this->getId());
			$rootHolon->set('IDuser', (int)$userId > 0
				? (int)$userId
				: ($sourceTemplate ? (int)$sourceTemplate->get('IDuser') : 0));
			$rootHolon->set('active', true);
			$rootHolon->set('visible', true);
			$rootHolon->set('mandatory', false);
			$rootHolon->set('lockedname', false);
			$rootHolon->set('lockedicon', false);
			$rootHolon->set('unique', false);
			$rootHolon->set('link', false);
			$rootHolon->set('color', $sourceTemplate ? ($sourceTemplate->getEffectiveColor() ?: null) : null);
			$rootHolon->set('color_unassigned', $sourceTemplate ? ($sourceTemplate->getEffectiveUnassignedColor() ?: null) : null);
			$rootHolon->set('icon', null);
			$rootHolon->set('accesskey', null);
			$rootHolon->save();

			if ((int)$rootHolon->getId() <= 0) {
				return null;
			}

			$rootHolon->set('IDholon_org', (int)$rootHolon->getId());
			$rootHolon->save();

			if ((int)$userId > 0 && !$this->ensureActiveMembershipForUser((int)$userId)) {
				return null;
			}

			return $rootHolon;
		}

		protected function ensureActiveMembershipForUser($userId)
		{
			$userId = (int)$userId;
			$organizationId = (int)$this->getId();
			if ($userId <= 0 || $organizationId <= 0) {
				return false;
			}

			$membership = new \dbObject\UserOrganization();
			if (!$membership->load(array(
				array('IDuser', $userId),
				array('IDorganization', $organizationId),
			))) {
				$membership->set('IDuser', $userId);
				$membership->set('IDorganization', $organizationId);
			}

			$user = new \dbObject\User();
			if ($user->load($userId)) {
				if (trim((string)$membership->get('email')) === '' && trim((string)$user->get('email')) !== '') {
					$membership->set('email', trim((string)$user->get('email')));
				}

				if (trim((string)$membership->get('username')) === '' && trim((string)$user->get('username')) !== '') {
					$membership->set('username', trim((string)$user->get('username')));
				}
			}

			$membership->set('active', true);
			$saveResult = $membership->save();

			return is_array($saveResult) && !empty($saveResult['status']);
		}

		protected function ensureOrganizationMembershipState(\dbObject\User $user, $organizationId, $isActive = true)
		{
			$organizationId = (int)$organizationId;
			if ((int)$user->getId() <= 0 || $organizationId <= 0) {
				throw new \RuntimeException("L'organisation cible est invalide.");
			}

			$membership = new \dbObject\UserOrganization();
			if (!$membership->load(array(
				array('IDuser', (int)$user->getId()),
				array('IDorganization', $organizationId),
			))) {
				$membership->set('IDuser', (int)$user->getId());
				$membership->set('IDorganization', $organizationId);
			}

			if (trim((string)$membership->get('email')) === '' && trim((string)$user->get('email')) !== '') {
				$membership->set('email', trim((string)$user->get('email')));
			}

			if (trim((string)$membership->get('username')) === '' && trim((string)$user->get('username')) !== '') {
				$membership->set('username', trim((string)$user->get('username')));
			}

			$membership->set('active', (bool)$isActive);
			$saveResult = $membership->save();
			if (!is_array($saveResult) || empty($saveResult['status'])) {
				throw new \RuntimeException(self::uiMessage('copy.impossible_d_attacher_cette_personne_a_l_organisation'));
			}

			if (!$isActive) {
				$scopeUpdateResult = \dbObject\Document::normalizeSelfScopedDocumentsForAuthorContext($organizationId, (int)$user->getId());
				if (!is_array($scopeUpdateResult) || empty($scopeUpdateResult['status'])) {
					throw new \RuntimeException(self::uiMessage('copy.impossible_de_mettre_a_jour_les_documents_de_cette_personne'));
				}
			}

			return $membership;
		}

		protected function hasActiveMembershipForUser(\dbObject\User $user, $organizationId)
		{
			$membership = new \dbObject\UserOrganization();
			return $membership->load(array(
				array('IDuser', (int)$user->getId()),
				array('IDorganization', (int)$organizationId),
			)) && (bool)$membership->get('active');
		}

		protected function recordMemberAddedHistory(\dbObject\User $memberUser, $organizationId)
		{
			$organizationId = (int)$organizationId;
			$authorUserId = (int)$this->resolveCurrentUserId();
			$authorLabel = 'Utilisateur';

			if ($authorUserId > 0) {
				$author = new \dbObject\User();
				if ($author->load($authorUserId)) {
					$authorLabel = trim((string)$author->getScopedDisplayName($organizationId));
				}
			}

			if ($authorLabel === '') {
				$authorLabel = 'Utilisateur ' . $authorUserId;
			}

			$memberLabel = trim((string)$memberUser->getScopedDisplayName($organizationId));
			if ($memberLabel === '') {
				$memberLabel = trim((string)$memberUser->get('email'));
			}
			if ($memberLabel === '') {
				$memberLabel = 'Utilisateur ' . (int)$memberUser->getId();
			}

			$organizationLabel = trim((string)$this->get('name'));
			if ($organizationLabel === '') {
				$organizationLabel = 'organisation';
			}

			$content = \dbObject\History::buildReferenceToken('user', (int)$memberUser->getId(), $memberLabel)
				. ' a été ajoute a '
				. \dbObject\History::buildReferenceToken('organization', $organizationId, $organizationLabel)
				. ' par '
				. \dbObject\History::buildReferenceToken('user', $authorUserId, $authorLabel)
				. '.';

			$saveResult = \dbObject\History::createEntry(
				$organizationId,
				$authorUserId,
				'holon_member_added',
				$content,
				array(
					'IDtargetuser' => (int)$memberUser->getId(),
					'IDorganization' => $organizationId,
					'authorUserId' => $authorUserId,
				),
				'organization',
				$organizationId
			);

			if (!is_array($saveResult) || empty($saveResult['status'])) {
				throw new \RuntimeException("L'historique de l'ajout n'a pas pu être enregistré.");
			}
		}

		protected function resolveMemberUser($userId = 0, $email = '')
		{
			$userId = (int)$userId;
			$email = trim(mb_strtolower((string)$email, 'UTF-8'));

			if ($userId > 0) {
				$user = new \dbObject\User();
				if (!$user->load($userId)) {
					throw new \RuntimeException(self::uiMessage('copy.la_personne_selectionnee_est_introuvable'));
				}

				return $user;
			}

			if ($email === '') {
				throw new \RuntimeException(self::uiMessage('copy.selectionnez_une_personne_ou_saisissez_une_adresse_e_mail'));
			}

			if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				throw new \RuntimeException("L'adresse e-mail saisie n'est pas valide.");
			}

			$user = new \dbObject\User();
			if ($user->load(array('email', $email))) {
				return $user;
			}

			$user->set('email', $email);
			$user->set('active', false);
			$saveResult = $user->save();
			if (!is_array($saveResult) || empty($saveResult['status']) || (int)$user->getId() <= 0) {
				throw new \RuntimeException(self::uiMessage('copy.le_profil_n_a_pas_pu_etre_cree'));
			}

			return $user;
		}

		protected function getStructuralInitializationChildren(\dbObject\Holon $holon)
		{
			$children = new \dbObject\ArrayHolon();
			$children->load(array(
				'where' => array(
					array('field' => 'IDholon_parent', 'value' => (int)$holon->getId()),
					array('field' => 'active', 'value' => 1),
				),
				'orderBy' => array(
					array('field' => 'IDtypeholon', 'dir' => 'ASC'),
					array('field' => 'name', 'dir' => 'ASC'),
					array('field' => 'templatename', 'dir' => 'ASC'),
					array('field' => 'id', 'dir' => 'ASC'),
				),
			));

			return $children;
		}

		protected function remapHolonReferenceValueByListType($listItemType, $rawValue, array $holonIdMap)
		{
			if ((string)$listItemType !== \dbObject\Property::LIST_ITEM_HOLON) {
				return $rawValue;
			}

			$rawValue = is_scalar($rawValue) || $rawValue === null ? (string)$rawValue : '';
			$trimmedValue = trim($rawValue);
			if ($trimmedValue === '') {
				return $rawValue;
			}

			$decoded = json_decode($trimmedValue, true);
			if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
				$converted = array();
				foreach ($decoded as $item) {
					if (is_array($item)) {
						$itemId = (int)($item['id'] ?? 0);
						if ($itemId > 0 && isset($holonIdMap[$itemId])) {
							$item['id'] = (int)$holonIdMap[$itemId];
						}
						$converted[] = $item;
						continue;
					}

					$itemId = (int)$item;
					$converted[] = isset($holonIdMap[$itemId]) ? (int)$holonIdMap[$itemId] : $item;
				}

				return json_encode($converted, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
			}

			$singleHolonId = (int)$trimmedValue;
			if ($singleHolonId > 0 && isset($holonIdMap[$singleHolonId])) {
				return (string)$holonIdMap[$singleHolonId];
			}

			if (strpos($trimmedValue, '|') !== false || preg_match('/\r\n|\r|\n/', $trimmedValue)) {
				$separator = strpos($trimmedValue, '|') !== false ? '|' : "\n";
				$items = strpos($trimmedValue, '|') !== false
					? explode('|', $trimmedValue)
					: preg_split('/\r\n|\r|\n/', $trimmedValue);
				$converted = array();

				foreach ($items as $item) {
					$item = trim((string)$item);
					if ($item === '') {
						continue;
					}

					$itemId = (int)$item;
					$converted[] = isset($holonIdMap[$itemId]) ? (string)$holonIdMap[$itemId] : $item;
				}

				return implode($separator, $converted);
			}

			return $rawValue;
		}

		protected function remapProjectReferenceItems($items, array $projectIdMap)
		{
			if (!is_array($items)) {
				return $items;
			}

			$remapped = array();
			foreach ($items as $item) {
				if (is_array($item) && array_key_exists('id', $item)) {
					$sourceProjectId = (int)$item['id'];
					if ($sourceProjectId > 0 && !isset($projectIdMap[$sourceProjectId])) {
						continue;
					}
					if ($sourceProjectId > 0) {
						$item['id'] = (int)$projectIdMap[$sourceProjectId];
					}
					$remapped[] = $item;
					continue;
				}

				if (is_scalar($item)) {
					$sourceProjectId = (int)$item;
					if ($sourceProjectId > 0) {
						if (isset($projectIdMap[$sourceProjectId])) {
							$remapped[] = (int)$projectIdMap[$sourceProjectId];
						}
						continue;
					}
				}

				$remapped[] = $item;
			}

			return array_values($remapped);
		}

		protected function remapProjectReferenceValue($rawValue, array $projectIdMap)
		{
			$rawValue = is_scalar($rawValue) || $rawValue === null ? (string)$rawValue : '';
			$trimmedValue = trim($rawValue);
			if ($trimmedValue === '') {
				return $rawValue;
			}

			$decoded = json_decode($trimmedValue, true);
			if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
				$sourceProjectId = (int)$trimmedValue;
				return $sourceProjectId > 0 && isset($projectIdMap[$sourceProjectId])
					? (string)$projectIdMap[$sourceProjectId]
					: $rawValue;
			}

			if (array_key_exists('items', $decoded) && is_array($decoded['items'])) {
				$decoded['items'] = $this->remapProjectReferenceItems($decoded['items'], $projectIdMap);
			} elseif (array_is_list($decoded)) {
				$decoded = $this->remapProjectReferenceItems($decoded, $projectIdMap);
			} elseif (array_key_exists('id', $decoded)) {
				$remapped = $this->remapProjectReferenceItems(array($decoded), $projectIdMap);
				$decoded = $remapped[0] ?? array();
			}

			return json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
		}

		protected function remapImportedProjectPropertyValues(array $projectIdMap, array $taskIdMap)
		{
			$projectIdMap = $projectIdMap + $taskIdMap;

			$rootHolon = $this->getStructuralRootHolon();
			if (!($rootHolon instanceof \dbObject\Holon)) {
				return;
			}

			$holons = new \dbObject\ArrayHolon();
			$holons->load(array(
				'whereAny' => array(
					array('field' => 'IDorganization', 'value' => (int)$this->getId()),
					array('field' => 'IDholon_org', 'value' => (int)$rootHolon->getId()),
				),
				'orderBy' => array(
					array('field' => 'id', 'dir' => 'ASC'),
				),
			));

			foreach ($holons as $holon) {
				if (!($holon instanceof \dbObject\Holon)) {
					continue;
				}

				foreach ($holon->getHolonProperties() as $holonProperty) {
					$property = new \dbObject\Property();
					if (!$property->load((int)$holonProperty->get('IDproperty'))
						|| (string)$property->get('listitemtype') !== \dbObject\Property::LIST_ITEM_PROJECT) {
						continue;
					}

					$currentValue = $holonProperty->get('value');
					$remappedValue = $this->remapProjectReferenceValue($currentValue, $projectIdMap);
					if ((string)$remappedValue === (string)$currentValue) {
						continue;
					}

					$holonProperty->set('value', $remappedValue);
					self::omo1ImportSave($holonProperty, self::uiMessage('copy.une_liste_de_projets_n_a_pas_pu_etre_restauree'));
				}
			}
		}

		protected function remapAuthorityReferenceValueByListType($listItemType, $rawValue, array $authorityIdMap)
		{
			if ((string)$listItemType !== \dbObject\Property::LIST_ITEM_AUTHORITY) {
				return $rawValue;
			}

			$rawValue = is_scalar($rawValue) || $rawValue === null ? (string)$rawValue : '';
			$decoded = json_decode(trim($rawValue), true);
			if (!is_array($decoded) || count($authorityIdMap) === 0) {
				return $rawValue;
			}

			$items = isset($decoded['items']) && is_array($decoded['items']) ? $decoded['items'] : $decoded;
			if (!is_array($items)) {
				return $rawValue;
			}

			foreach ($items as $index => $item) {
				$sourceAuthorityId = is_array($item) ? (int)($item['id'] ?? 0) : (int)$item;
				if ($sourceAuthorityId <= 0 || !isset($authorityIdMap[$sourceAuthorityId])) {
					continue;
				}
				if (is_array($item)) {
					$items[$index]['id'] = (int)$authorityIdMap[$sourceAuthorityId];
				} else {
					$items[$index] = (int)$authorityIdMap[$sourceAuthorityId];
				}
			}

			if (isset($decoded['items']) && is_array($decoded['items'])) {
				$decoded['items'] = array_values($items);
			} else {
				$decoded = array_values($items);
			}

			return json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
		}

		protected function cloneStructuralPropertyValue(\dbObject\Property $property, $rawValue, array $holonIdMap, array $authorityIdMap = array())
		{
			$value = $this->remapHolonReferenceValueByListType($property->get('listitemtype'), $rawValue, $holonIdMap);
			$value = $this->remapAuthorityReferenceValueByListType($property->get('listitemtype'), $value, $authorityIdMap);
			if (\dbObject\PropertyFormat::isHtmlFormat((int)$property->get('IDpropertyformat'))) {
				return \dbObject\PropertyFormat::normalizeValueForStorage((int)$property->get('IDpropertyformat'), $value);
			}

			return $value;
		}

		protected function cloneStructuralProperty(\dbObject\Property $sourceProperty, $sourceRootHolonId, $targetRootHolonId, array &$propertyIdMap)
		{
			$sourcePropertyId = (int)$sourceProperty->getId();
			if ($sourcePropertyId <= 0) {
				return 0;
			}

			if (isset($propertyIdMap[$sourcePropertyId])) {
				return (int)$propertyIdMap[$sourcePropertyId];
			}

			if ((int)$sourceProperty->get('IDholon_organization') !== (int)$sourceRootHolonId) {
				$propertyIdMap[$sourcePropertyId] = $sourcePropertyId;
				return $sourcePropertyId;
			}

			$targetProperty = new \dbObject\Property();
			$targetProperty->set('name', $sourceProperty->get('name'));
			$targetProperty->set('shortname', $sourceProperty->get('shortname'));
			$targetProperty->set('IDpropertyformat', (int)$sourceProperty->get('IDpropertyformat'));
			$targetProperty->set('type', Property::normalizeType($sourceProperty->get('type')));
			$targetProperty->set('listitemtype', $sourceProperty->get('listitemtype'));
			$targetProperty->set('listholontypeids', $sourceProperty->get('listholontypeids'));
			$targetProperty->set('IDholon_organization', (int)$targetRootHolonId);
			$targetProperty->set('position', (int)$sourceProperty->get('position'));
			$targetProperty->set('active', (bool)$sourceProperty->get('active'));
			$targetProperty->save();

			$propertyIdMap[$sourcePropertyId] = (int)$targetProperty->getId();
			return (int)$targetProperty->getId();
		}

		protected function cloneStructuralHolonProperties(\dbObject\Holon $sourceHolon, \dbObject\Holon $targetHolon, $sourceRootHolonId, $targetRootHolonId, array $holonIdMap, array &$propertyIdMap, array $authorityIdMap = array())
		{
			foreach ($sourceHolon->getHolonProperties() as $sourceHolonProperty) {
				$sourceProperty = new \dbObject\Property();
				if (!$sourceProperty->load((int)$sourceHolonProperty->get('IDproperty'))) {
					continue;
				}

				$targetPropertyId = $this->cloneStructuralProperty(
					$sourceProperty,
					(int)$sourceRootHolonId,
					(int)$targetRootHolonId,
					$propertyIdMap
				);
				if ($targetPropertyId <= 0) {
					continue;
				}

				$targetHolonProperty = new \dbObject\HolonProperty();
				$targetHolonProperty->set('IDholon', (int)$targetHolon->getId());
				$targetHolonProperty->set('IDproperty', $targetPropertyId);
				$targetHolonProperty->set('value', $this->cloneStructuralPropertyValue($sourceProperty, $sourceHolonProperty->get('value'), $holonIdMap, $authorityIdMap));
				$targetHolonProperty->set('position', (int)$sourceHolonProperty->get('position'));
				$targetHolonProperty->set('mandatory', (bool)$sourceHolonProperty->get('mandatory'));
				$targetHolonProperty->set('locked', (bool)$sourceHolonProperty->get('locked'));
				$targetHolonProperty->set('active', (bool)$sourceHolonProperty->get('active'));
				$targetHolonProperty->save();
			}
		}

		protected function cloneStructuralAuthorities(array $sourceHolonsById, array $targetHolonsBySourceId)
		{
			$authorityIdMap = array();
			$copiedAuthorities = array();

			foreach ($sourceHolonsById as $sourceHolonId => $sourceHolon) {
				$targetHolon = $targetHolonsBySourceId[(int)$sourceHolonId] ?? null;
				if (!($sourceHolon instanceof \dbObject\Holon) || !($targetHolon instanceof \dbObject\Holon)) {
					continue;
				}

				$sourceAuthorities = new \dbObject\ArrayAuthority();
				$sourceAuthorities->loadForHolon((int)$sourceHolon->getId());
				foreach ($sourceAuthorities as $sourceAuthority) {
					$sourceAuthorityId = (int)$sourceAuthority->getId();
					if ($sourceAuthorityId <= 0) {
						continue;
					}

					$targetAuthority = new \dbObject\Authority();
					$targetAuthority->set('IDholon', (int)$targetHolon->getId());
					$targetAuthority->set('IDauthority_parent', null);
					$targetAuthority->set('IDauthority_template', null);
					$targetAuthority->set('label', $sourceAuthority->get('label'));
					$targetAuthority->set('description', $sourceAuthority->get('description'));
					$targetAuthority->set('is_shell', (bool)$sourceAuthority->get('is_shell'));
					$targetAuthority->set(
						'is_local',
						(bool)$sourceAuthority->get('is_local')
							|| ($sourceHolon->isTemplateNode() && (int)$sourceAuthority->get('IDauthority_parent') <= 0)
					);
					$targetAuthority->set('template_origin_lost', false);
					$saveResult = $targetAuthority->save();
					if (!is_array($saveResult) || empty($saveResult['status']) || (int)$targetAuthority->getId() <= 0) {
						throw new \RuntimeException(self::uiMessage('copy.une_autorite_du_modele_n_a_pas_pu_etre_copiee'));
					}

					$authorityIdMap[$sourceAuthorityId] = (int)$targetAuthority->getId();
					$copiedAuthorities[$sourceAuthorityId] = array(
						'source' => $sourceAuthority,
						'target' => $targetAuthority,
					);
				}
			}

			foreach ($copiedAuthorities as $sourceAuthorityId => $copiedAuthority) {
				$targetAuthority = $copiedAuthority['target'];
				$sourceParentId = (int)$copiedAuthority['source']->get('IDauthority_parent');
				$sourceTemplateAuthorityId = (int)$copiedAuthority['source']->get('IDauthority_template');
				$targetParentId = isset($authorityIdMap[$sourceParentId]) ? (int)$authorityIdMap[$sourceParentId] : 0;
				$targetTemplateAuthorityId = isset($authorityIdMap[$sourceTemplateAuthorityId])
					? (int)$authorityIdMap[$sourceTemplateAuthorityId]
					: 0;
				if ($targetParentId <= 0 && $targetTemplateAuthorityId <= 0) {
					continue;
				}
				$targetAuthority->set('IDauthority_parent', $targetParentId > 0 ? $targetParentId : null);
				$targetAuthority->set('IDauthority_template', $targetTemplateAuthorityId > 0 ? $targetTemplateAuthorityId : null);
				$saveResult = $targetAuthority->save();
				if (!is_array($saveResult) || empty($saveResult['status'])) {
					throw new \RuntimeException(self::uiMessage('copy.la_hierarchie_des_autorites_du_modele_n_a_pas_pu_etre_copiee'));
				}
			}

			return $authorityIdMap;
		}

		protected function cloneStructuralHolonPermissions(\dbObject\Holon $sourceHolon, \dbObject\Holon $targetHolon)
		{
			$sourceHolonId = (int)$sourceHolon->getId();
			$targetHolonId = (int)$targetHolon->getId();
			if ($sourceHolonId <= 0 || $targetHolonId <= 0) {
				return false;
			}

			$assignments = \dbObject\HolonPermission::getAssignmentKeyMapForHolon($sourceHolonId);
			return \dbObject\HolonPermission::syncAssignmentsForHolon($targetHolonId, $assignments);
		}

		protected function getImportedHolonRecords(array $payload)
		{
			$holons = $payload['holons'] ?? array();
			if (!is_array($holons)) {
				return array();
			}

			$flattened = array();
			$flattenNodes = function (array $nodes, $parentId = 0) use (&$flattenNodes, &$flattened) {
				foreach ($nodes as $node) {
					if (!is_array($node)) {
						continue;
					}

					$record = $node;
					$children = $record['children'] ?? array();
					unset($record['children']);

					if ($parentId > 0 && !array_key_exists('parentId', $record)) {
						$record['parentId'] = (int)$parentId;
					}

					$flattened[] = $record;

					$currentId = (int)($record['id'] ?? 0);
					if ($currentId > 0 && is_array($children) && count($children) > 0) {
						$flattenNodes($children, $currentId);
					}
				}
			};

			$flattenNodes(array_values(array_filter($holons, 'is_array')));

			return $flattened;
		}

		protected function getImportedCompactPropertyDefinitions(array $payload)
		{
			$definitions = $payload['propertyDefinitions'] ?? array();
			return is_array($definitions) ? array_values(array_filter($definitions, 'is_array')) : array();
		}

		protected function createImportedPropertiesFromCompactDefinitions(array $definitions, $targetRootHolonId, array &$propertyIdMap)
		{
			foreach ($definitions as $definition) {
				$sourcePropertyId = (int)($definition['id'] ?? 0);
				if ($sourcePropertyId <= 0) {
					continue;
				}

				$formatId = (int)($definition['formatId'] ?? 0);
				if (strtolower(trim((string)($definition['shortname'] ?? ''))) === 'strategie' && $formatId <= 0) {
					$formatId = ($definition['listItemType'] ?? '') === \dbObject\Property::LIST_ITEM_PROJECT
						? \dbObject\PropertyFormat::FORMAT_HTML_LIST
						: \dbObject\PropertyFormat::FORMAT_HTML;
				}
				$property = new \dbObject\Property();
				$property->set('name', trim((string)($definition['name'] ?? '')) !== '' ? $definition['name'] : 'Propriété');
				$property->set('shortname', trim((string)($definition['shortname'] ?? '')) !== '' ? $definition['shortname'] : \dbObject\Property::buildShortnameFromName((string)($definition['name'] ?? 'Propriété')));
				$property->set('IDpropertyformat', $formatId);
				$property->set('type', Property::normalizeType($definition['type'] ?? null));
				$property->set('listitemtype', \dbObject\Property::normalizeListItemType($definition['listItemType'] ?? null));
				$property->set('listholontypeids', \dbObject\Property::serializeHolonTypeIds($definition['listHolonTypeIds'] ?? array()));
				$property->set('IDholon_organization', (int)$targetRootHolonId);
				$property->set('position', (int)($definition['position'] ?? 0));
				$property->set('active', !array_key_exists('active', $definition) || (bool)$definition['active']);
				$property->save();

				$propertyIdMap[$sourcePropertyId] = (int)$property->getId();
			}
		}

		protected function applyImportedCompactRecordToHolon(\dbObject\Holon $targetHolon, array $record, $userId = 0, $preserveName = false, $isOrganizationRoot = false)
		{
			$name = trim((string)($record['name'] ?? ''));
			$fullName = trim((string)($record['fullName'] ?? ''));
			$templateName = trim((string)($record['templateName'] ?? ''));
			if ($name === '' && $templateName === '') {
				$name = self::formatLexiconText('Holon', $this->getLexicon());
			}

			if (!$preserveName) {
				$targetHolon->set('name', $name !== '' ? $name : null);
			}

			$targetHolon->set('nomcomplet', $fullName !== '' ? $fullName : null);
			$targetHolon->set('templatename', $isOrganizationRoot ? null : ($templateName !== '' ? $templateName : null));
			$targetHolon->set('IDtypeholon', $isOrganizationRoot ? 4 : max(1, (int)($record['typeId'] ?? 1)));
			$targetHolon->set('IDuser', (int)$userId > 0 ? (int)$userId : (int)$targetHolon->get('IDuser'));
			$targetHolon->set('active', true);
			$targetHolon->set('visible', !array_key_exists('visible', $record) || (bool)$record['visible']);
			$targetHolon->set('mandatory', !empty($record['mandatory']));
			$targetHolon->set('lockedname', !empty($record['lockedName']));
			$targetHolon->set('lockedicon', !empty($record['lockedIcon']));
			$targetHolon->set('unique', !empty($record['unique']));
			$targetHolon->set('link', !empty($record['link']));
			$targetHolon->set('adminparent', !empty($record['adminParent']) && (int)$targetHolon->get('IDtypeholon') === 1);
			$targetHolon->set('admin_min', array_key_exists('adminMin', $record) && trim((string)$record['adminMin']) !== ''
				? max(0, (int)$record['adminMin'])
				: null);
			$targetHolon->set('admin_max', array_key_exists('adminMax', $record) && trim((string)$record['adminMax']) !== ''
				? max(0, (int)$record['adminMax'])
				: null);
			$targetHolon->set('lockedadminmin', !empty($record['lockedAdminMin']));
			$targetHolon->set('lockedadminmax', !empty($record['lockedAdminMax']));
			$targetHolon->set('adminminoverride', !empty($record['adminMinOverride']));
			$targetHolon->set('adminmaxoverride', !empty($record['adminMaxOverride']));
			$targetHolon->set('color', trim((string)($record['color'] ?? '')) !== '' ? $record['color'] : null);
			$targetHolon->set('color_unassigned', trim((string)($record['unassignedColor'] ?? '')) !== '' ? $record['unassignedColor'] : null);
			$targetHolon->set('icon', trim((string)($record['icon'] ?? '')) !== '' ? $record['icon'] : null);
			$targetHolon->set('accesskey', trim((string)($record['accessKey'] ?? '')) !== '' ? $record['accessKey'] : null);
			if (is_array($record['viewDefaults'] ?? null)) {
				OrganizationTransferConfiguration::setHolonDefaults($targetHolon, $record['viewDefaults']);
			}

			if ($isOrganizationRoot) {
				$targetHolon->set('IDholon_parent', null);
				$targetHolon->set('IDholon_template', null);
				$targetHolon->set('IDorganization', (int)$this->getId());
			}

			$targetHolon->save();
		}

		protected static function omo1ImportExistingImagePath($value): ?string
		{
			$path = trim((string)$value);
			if (
				$path === ''
				|| strpos($path, "\0") !== false
				|| $path[0] !== '/'
				|| preg_match('/^(?:[a-z][a-z0-9+.-]*:|\/\/)/i', $path)
			) {
				return null;
			}

			$documentRoot = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? ''));
			if (!is_string($documentRoot) || $documentRoot === '') {
				return null;
			}

			$absolutePath = OrganizationArchive::localImageFile($path, $documentRoot);
			if ($absolutePath === null) {
				return null;
			}

			// A shared upload directory can live outside DOCUMENT_ROOT; keep its public URL.
			return @getimagesize($absolutePath) === false
				? null
				: $path;
		}

		protected static function sanitizeOmo1ImportedMediaReferences(array $payload, array &$warnings): array
		{
			$discardedCount = 0;
			$sanitizeRecord = function (array &$record, array $fields) use (&$discardedCount) {
				foreach ($fields as $field) {
					$value = trim((string)($record[$field] ?? ''));
					if ($value === '') {
						continue;
					}

					$imagePath = self::omo1ImportExistingImagePath($value);
					if ($imagePath === null) {
						$record[$field] = null;
						$discardedCount += 1;
						continue;
					}

					$record[$field] = $imagePath;
				}
			};

			if (isset($payload['organization']) && is_array($payload['organization'])) {
				$sanitizeRecord($payload['organization'], array('logo', 'banner'));
			}
			foreach ($payload['modules']['members']['records'] ?? [] as $index => $member) {
				if (!is_array($member)) { continue; }
				$sanitizeRecord($member, ['image']);
				$payload['modules']['members']['records'][$index] = $member;
			}

			$sanitizeHolons = null;
			$sanitizeHolons = function (array &$nodes) use (&$sanitizeHolons, $sanitizeRecord) {
				foreach ($nodes as &$node) {
					if (!is_array($node)) {
						continue;
					}
					$sanitizeRecord($node, array('icon'));
					if (isset($node['children']) && is_array($node['children'])) {
						$sanitizeHolons($node['children']);
					}
				}
				unset($node);
			};
			if (isset($payload['holons']) && is_array($payload['holons'])) {
				$sanitizeHolons($payload['holons']);
			}

			if ($discardedCount > 0) {
				$warnings[] = self::uiMessage('copy.discardedcount_image_s_indisponible_s_sur_ce_serveur_ont_ete_ignorees', ['discardedCount' => $discardedCount]);
			}

			return $payload;
		}

		protected function createImportedHolonFromCompactRecord(array $record, $targetParentId, $targetRootHolonId, $userId = 0)
		{
			$targetHolon = new \dbObject\Holon();
			$targetHolon->set('IDholon_parent', (int)$targetParentId > 0 ? (int)$targetParentId : null);
			$targetHolon->set('IDholon_template', null);
			$targetHolon->set('IDholon_org', (int)$targetRootHolonId);
			$targetHolon->set('IDorganization', null);
			$this->applyImportedCompactRecordToHolon($targetHolon, $record, $userId, false, false);

			return $targetHolon;
		}

		protected function resolveImportedCompactEffectivePropertyValues($sourceHolonId, array $recordsBySourceId, array $propertyDefinitionsById, array &$cache, array $resolving = array())
		{
			$sourceHolonId = (int)$sourceHolonId;
			if ($sourceHolonId <= 0 || !isset($recordsBySourceId[$sourceHolonId])) {
				return array();
			}
			if (isset($cache[$sourceHolonId])) {
				return $cache[$sourceHolonId];
			}
			if (isset($resolving[$sourceHolonId])) {
				return array();
			}

			$resolving[$sourceHolonId] = true;
			$record = $recordsBySourceId[$sourceHolonId];
			$templateSourceId = (int)($record['templateId'] ?? 0);
			$valuesByPropertyId = $templateSourceId > 0
				? $this->resolveImportedCompactEffectivePropertyValues(
					$templateSourceId,
					$recordsBySourceId,
					$propertyDefinitionsById,
					$cache,
					$resolving
				)
				: array();

			foreach (is_array($record['properties'] ?? null) ? $record['properties'] : array() as $row) {
				if (!is_array($row) || !array_key_exists('value', $row)) {
					continue;
				}

				$propertyId = (int)($row['propertyId'] ?? 0);
				if ($propertyId <= 0) {
					continue;
				}

				$formatId = (int)($propertyDefinitionsById[$propertyId]['formatId'] ?? 0);
				$currentValue = \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $row['value']);
				if ($formatId === \dbObject\PropertyFormat::FORMAT_LIST) {
					$currentValue = $this->mergeHolonHistoryListValues(
						$valuesByPropertyId[$propertyId] ?? '',
						$currentValue
					);
				}

				if (!\dbObject\PropertyFormat::isHtmlFormat($formatId)) {
					$currentValue = trim((string)$currentValue);
				}
				if ($currentValue !== '') {
					$valuesByPropertyId[$propertyId] = $currentValue;
				}
			}

			$cache[$sourceHolonId] = $valuesByPropertyId;
			return $valuesByPropertyId;
		}

		protected function getImportedCompactListItemComparisonKey($item)
		{
			if (is_array($item)) {
				return 'array:' . (string)json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
			}

			return 'value:' . trim((string)$item);
		}

		protected function subtractImportedCompactInheritedListValue($value, $inheritedValue, $formatId)
		{
			$formatId = (int)$formatId;
			$currentParts = $formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST
				? \dbObject\PropertyFormat::getHtmlListParts($value)
				: array('before' => '', 'items' => $this->parseHolonHistoryListValue($value), 'after' => '');
			$inheritedParts = $formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST
				? \dbObject\PropertyFormat::getHtmlListParts($inheritedValue)
				: array('before' => '', 'items' => $this->parseHolonHistoryListValue($inheritedValue), 'after' => '');

			$inheritedItemKeys = array();
			foreach ($inheritedParts['items'] as $item) {
				$inheritedItemKeys[$this->getImportedCompactListItemComparisonKey($item)] = true;
			}

			$localItems = array();
			foreach ($currentParts['items'] as $item) {
				if (isset($inheritedItemKeys[$this->getImportedCompactListItemComparisonKey($item)])) {
					continue;
				}
				$localItems[] = $item;
			}

			if ($formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST) {
				$currentParts['before'] = trim((string)$currentParts['before']) === trim((string)$inheritedParts['before'])
					? ''
					: $currentParts['before'];
				$currentParts['after'] = trim((string)$currentParts['after']) === trim((string)$inheritedParts['after'])
					? ''
					: $currentParts['after'];
				$currentParts['items'] = $localItems;
				$localValue = \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $currentParts);

				return \dbObject\PropertyFormat::isEmptyValue($formatId, $localValue) ? null : $localValue;
			}

			return count($localItems) > 0
				? json_encode(array_values($localItems), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
				: null;
		}

		protected function getImportedCompactLocalPropertyRowsForMappedTemplate(array $record, array $recordsBySourceId, array $propertyDefinitionsById, array &$effectiveValueCache)
		{
			$rows = is_array($record['properties'] ?? null) ? $record['properties'] : array();
			$templateSourceId = (int)($record['templateId'] ?? 0);
			$inheritedValuesByPropertyId = $templateSourceId > 0
				? $this->resolveImportedCompactEffectivePropertyValues(
					$templateSourceId,
					$recordsBySourceId,
					$propertyDefinitionsById,
					$effectiveValueCache
				)
				: array();
			$localRows = array();

			foreach ($rows as $row) {
				if (!is_array($row)) {
					continue;
				}

				$valueOrigin = strtolower(trim((string)($row['valueOrigin'] ?? '')));
				if ($valueOrigin !== '') {
					if ($valueOrigin === 'local') {
						$localRows[] = $row;
					}
					continue;
				}

				$propertyId = (int)($row['propertyId'] ?? 0);
				if ($propertyId <= 0 || !array_key_exists('value', $row)) {
					continue;
				}
				if (!array_key_exists($propertyId, $inheritedValuesByPropertyId)) {
					$localRows[] = $row;
					continue;
				}

				$formatId = (int)($propertyDefinitionsById[$propertyId]['formatId'] ?? 0);
				$currentValue = \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $row['value']);
				$inheritedValue = \dbObject\PropertyFormat::normalizeValueForStorage(
					$formatId,
					$inheritedValuesByPropertyId[$propertyId]
				);

				if (\dbObject\PropertyFormat::isListFormat($formatId)) {
					$localValue = $this->subtractImportedCompactInheritedListValue(
						$currentValue,
						$inheritedValue,
						$formatId
					);
					if ($localValue === null) {
						continue;
					}
					$row['value'] = $localValue;
					$localRows[] = $row;
					continue;
				}

				if (!\dbObject\PropertyFormat::isHtmlFormat($formatId)) {
					$currentValue = trim((string)$currentValue);
					$inheritedValue = trim((string)$inheritedValue);
				}
				if ((string)$currentValue !== (string)$inheritedValue) {
					$localRows[] = $row;
				}
			}

			return $localRows;
		}

		protected function importCompactHolonPropertyRows(array $record, \dbObject\Holon $targetHolon, array $propertyIdMap, array $holonIdMap, array $authorityIdMap = array())
		{
			$rows = $record['properties'] ?? array();
			if (!is_array($rows)) {
				return;
			}

			foreach ($rows as $row) {
				if (!is_array($row)) {
					continue;
				}

				$sourcePropertyId = (int)($row['propertyId'] ?? 0);
				if ($sourcePropertyId <= 0 || !isset($propertyIdMap[$sourcePropertyId])) {
					continue;
				}

				$targetProperty = new \dbObject\Property();
				if (!$targetProperty->load((int)$propertyIdMap[$sourcePropertyId])) {
					continue;
				}

				$value = array_key_exists('value', $row)
					? $this->cloneStructuralPropertyValue($targetProperty, $row['value'], $holonIdMap, $authorityIdMap)
					: null;

				$holonProperty = new \dbObject\HolonProperty();
				$holonProperty->set('IDholon', (int)$targetHolon->getId());
				$holonProperty->set('IDproperty', (int)$targetProperty->getId());
				$holonProperty->set('value', $value);
				$holonProperty->set('position', (int)($row['position'] ?? 0));
				$holonProperty->set('mandatory', !empty($row['mandatory']));
				$holonProperty->set('locked', !empty($row['locked']));
				$holonProperty->set('active', !array_key_exists('active', $row) || (bool)$row['active']);
				$holonProperty->save();
			}
		}

		protected function importCompactAuthorityRecords(array $payload, array $targetHolonsBySourceId, array $ignoredSourceHolonIds = array())
		{
			$records = isset($payload['authorities']) && is_array($payload['authorities'])
				? $payload['authorities']
				: array();
			$authorityIdMap = array();
			$createdAuthorities = array();
			$warnings = array();

			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}

				$sourceAuthorityId = (int)($record['id'] ?? $record['sourceId'] ?? 0);
				$sourceHolonId = (int)($record['holonId'] ?? $record['sourceHolonId'] ?? 0);
				$targetHolon = $targetHolonsBySourceId[$sourceHolonId] ?? null;
				if ($sourceAuthorityId <= 0 || !($targetHolon instanceof \dbObject\Holon)) {
					if ($sourceAuthorityId > 0 && empty($ignoredSourceHolonIds[$sourceHolonId])) {
						$warnings[] = self::formatLexiconText('Une autorité exportée n’a pas pu être rattachée à son holon importé.', $this->getLexicon());
					}
					continue;
				}

				$label = trim((string)($record['label'] ?? ''));
				if ($label === '') {
					$warnings[] = self::uiMessage('copy.une_autorite_exportee_sans_libelle_a_ete_ignoree');
					continue;
				}

				$authority = new \dbObject\Authority();
				$authority->set('IDholon', (int)$targetHolon->getId());
				$authority->set('IDauthority_parent', null);
				$authority->set('IDauthority_template', null);
				$authority->set('label', $label);
				$authority->set('description', trim((string)($record['description'] ?? '')) ?: null);
				$authority->set('is_shell', !empty($record['isShell']));
				$authority->set('is_local', !empty($record['isLocal']));
				$authority->set('template_origin_lost', !empty($record['templateOriginLost']));
				$saveResult = $authority->save();
				if (!is_array($saveResult) || empty($saveResult['status']) || (int)$authority->getId() <= 0) {
					throw new \RuntimeException(self::uiMessage('copy.une_autorite_exportee_n_a_pas_pu_etre_importee'));
				}

				$authorityIdMap[$sourceAuthorityId] = (int)$authority->getId();
				$createdAuthorities[$sourceAuthorityId] = array(
					'authority' => $authority,
					'record' => $record,
				);
			}

			foreach ($createdAuthorities as $sourceAuthorityId => $entry) {
				$authority = $entry['authority'];
				$record = $entry['record'];
				$sourceParentId = (int)($record['parentAuthorityId'] ?? $record['parentId'] ?? 0);
				$sourceTemplateAuthorityId = (int)($record['templateAuthorityId'] ?? 0);
				$targetParentId = $authorityIdMap[$sourceParentId] ?? 0;
				$targetTemplateAuthorityId = $authorityIdMap[$sourceTemplateAuthorityId] ?? 0;
				$templateOriginLost = !empty($record['templateOriginLost']);

				if ($sourceParentId > 0 && $targetParentId <= 0) {
					$warnings[] = self::uiMessage('copy.une_autorite_importee_a_perdu_son_rattachement_parent_hors_du_perimetr');
				}
				if ($sourceTemplateAuthorityId > 0 && $targetTemplateAuthorityId <= 0) {
					$templateOriginLost = true;
					$warnings[] = self::uiMessage('copy.une_autorite_importee_a_perdu_son_lien_vers_son_autorite_source_de_mod');
				}

				$authority->set('IDauthority_parent', $targetParentId > 0 ? $targetParentId : null);
				$authority->set('IDauthority_template', $targetTemplateAuthorityId > 0 ? $targetTemplateAuthorityId : null);
				$authority->set('template_origin_lost', $templateOriginLost);
				$saveResult = $authority->save();
				if (!is_array($saveResult) || empty($saveResult['status'])) {
					throw new \RuntimeException(self::uiMessage('copy.les_liens_entre_les_autorites_importees_n_ont_pas_pu_etre_restaures'));
				}
			}

			return array(
				'authorityIdMap' => $authorityIdMap,
				'warnings' => array_values(array_unique($warnings)),
			);
		}

		protected function importCompactRuleRecords(array $payload, array $authorityIdMap, array $targetHolonsBySourceId, $userId = 0)
		{
			$records = isset($payload['rules']) && is_array($payload['rules'])
				? $payload['rules']
				: array();
			$warnings = array();

			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}

				$sourceAuthorityId = (int)($record['authorityId'] ?? $record['sourceAuthorityId'] ?? 0);
				$sourceHolonId = (int)($record['holonId'] ?? $record['sourceHolonId'] ?? 0);
				$targetAuthorityId = $authorityIdMap[$sourceAuthorityId] ?? 0;
				$targetHolon = $targetHolonsBySourceId[$sourceHolonId] ?? null;
				if ($sourceAuthorityId > 0 && $targetAuthorityId <= 0) {
					$warnings[] = self::uiMessage('copy.une_regle_exportee_a_ete_ignoree_car_son_autorite_est_absente_de_l_imp');
					continue;
				}
				if ($sourceAuthorityId <= 0 && !($targetHolon instanceof \dbObject\Holon)) {
					$warnings[] = self::formatLexiconText('Une règle locale exportée a été ignorée car son holon est absent de l’import.', $this->getLexicon());
					continue;
				}

				$title = trim((string)($record['title'] ?? ''));
				$description = trim((string)($record['description'] ?? ''));
				$reviewDate = trim((string)($record['reviewDate'] ?? ''));
				$expirationDate = trim((string)($record['expirationDate'] ?? ''));
				if ($title === '' || $description === '' || $reviewDate === '' || $expirationDate === '') {
					$warnings[] = self::uiMessage('copy.une_regle_exportee_incomplete_a_ete_ignoree');
					continue;
				}

				$rule = new \dbObject\Rule();
				$rule->set('IDauthority', $targetAuthorityId > 0 ? $targetAuthorityId : null);
				$rule->set('IDholon', $targetAuthorityId > 0 ? null : (int)$targetHolon->getId());
				$rule->set('title', $title);
				$rule->set('intention', trim((string)($record['intention'] ?? '')) ?: null);
				$rule->set('description', $description);
				$rule->set('scope', \dbObject\Rule::normalizeScope($record['scope'] ?? null));
				$rule->set('review_date', $reviewDate);
				$rule->set('expiration_date', $expirationDate);
				$saveResult = $rule->save();
				if (!is_array($saveResult) || empty($saveResult['status'])) {
					throw new \RuntimeException(self::uiMessage('copy.une_regle_exportee_n_a_pas_pu_etre_importee'));
				}
			}

			return array_values(array_unique($warnings));
		}

		protected function alignImportedHolonPropertyPositionsWithTemplate(\dbObject\Holon $targetHolon, \dbObject\Holon $templateHolon)
		{
			$positionsByPropertyId = array();
			$lastPosition = 0;
			foreach ($templateHolon->getTemplatePropertyDefinitions() as $definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId <= 0 || isset($positionsByPropertyId[$propertyId])) {
					continue;
				}

				$position = (int)($definition['position'] ?? 0);
				if ($position <= 0) {
					$position = $lastPosition + 1;
				}
				$positionsByPropertyId[$propertyId] = $position;
				$lastPosition = max($lastPosition, $position);
			}

			$extraProperties = array();
			foreach ($targetHolon->getHolonProperties() as $holonProperty) {
				$propertyId = (int)$holonProperty->get('IDproperty');
				if (isset($positionsByPropertyId[$propertyId])) {
					$holonProperty->set('position', (int)$positionsByPropertyId[$propertyId]);
					$holonProperty->save();
					continue;
				}
				$extraProperties[] = $holonProperty;
			}

			usort($extraProperties, static function ($left, $right) {
				$positionComparison = (int)$left->get('position') <=> (int)$right->get('position');
				return $positionComparison !== 0
					? $positionComparison
					: ((int)$left->getId() <=> (int)$right->getId());
			});
			foreach ($extraProperties as $holonProperty) {
				$lastPosition += 1;
				$holonProperty->set('position', $lastPosition);
				$holonProperty->save();
			}
		}

		protected function importCompactHolonPermissionRows(array $record, \dbObject\Holon $targetHolon)
		{
			$targetHolonId = (int)$targetHolon->getId();
			if ($targetHolonId <= 0) {
				return false;
			}

			$rows = $record['permissions'] ?? array();
			$assignmentsByPermissionKey = array(
				\dbObject\HolonPermission::MEMBER_TYPE_MEMBER => array(),
				\dbObject\HolonPermission::MEMBER_TYPE_ADMIN => array(),
				\dbObject\HolonPermission::MEMBER_TYPE_COLLECTIVE => array(),
			);

			if (is_array($rows)) {
				foreach ($rows as $row) {
					if (!is_array($row)) {
						continue;
					}

					$permissionKey = trim((string)($row['permissionKey'] ?? ''));
					$range = trim((string)($row['range'] ?? ''));
					$memberType = \dbObject\HolonPermission::normalizeMemberType($row['memberType'] ?? \dbObject\HolonPermission::MEMBER_TYPE_MEMBER);
					if ($permissionKey === '' || $range === '') {
						continue;
					}

					if (!isset($assignmentsByPermissionKey[$memberType][$permissionKey])) {
						$assignmentsByPermissionKey[$memberType][$permissionKey] = array();
					}

					$assignmentsByPermissionKey[$memberType][$permissionKey][] = !empty($row['is_extended'])
						? ['range' => $range, 'is_extended' => true] : $range;
				}
			}

			return \dbObject\HolonPermission::syncAssignmentsForHolon($targetHolonId, $assignmentsByPermissionKey);
		}

		protected static function normalizeImportTemplateKey($value)
		{
			$value = trim((string)$value);
			if ($value === '') {
				return '';
			}

			$value = function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
			$asciiValue = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
			if (is_string($asciiValue) && $asciiValue !== '') {
				$value = $asciiValue;
			}

			return trim((string)preg_replace('/[^a-z0-9]+/', '', $value));
		}

		protected static function getImportPropertyMatchKeys($shortname, $name)
		{
			$keys = array();
			foreach (array($shortname, $name) as $value) {
				$key = self::normalizeImportTemplateKey($value);
				if ($key !== '') {
					$keys[$key] = true;
				}
			}

			$rdeKeys = array('rde', 'raisonetre', 'raisondetre', 'purpose');
			foreach ($rdeKeys as $rdeKey) {
				if (isset($keys[$rdeKey])) {
					foreach ($rdeKeys as $aliasKey) {
						$keys[$aliasKey] = true;
					}
					break;
				}
			}

			$authorityKeys = array('autorite', 'autorites', 'domainedautorite', 'domainesdautorite', 'domainautorite', 'domainesautorite', 'authority', 'authorities', 'authoritydomain', 'authoritydomains');
			foreach ($authorityKeys as $authorityKey) {
				if (isset($keys[$authorityKey])) {
					foreach ($authorityKeys as $aliasKey) {
						$keys[$aliasKey] = true;
					}
					break;
				}
			}

			return array_keys($keys);
		}

		protected static function isImportedTemplateRecord(array $record)
		{
			return trim((string)($record['templateName'] ?? '')) !== ''
				|| (array_key_exists('visible', $record) && !(bool)$record['visible']);
		}

		protected function getImportTemplateNodes(\dbObject\Holon $templateRootHolon)
		{
			$nodes = array();
			$visitedHolonIds = array();
			$templateRootHolonId = (int)$templateRootHolon->getId();
			$collectNodes = function (\dbObject\Holon $parentHolon) use (&$collectNodes, &$nodes, &$visitedHolonIds, $templateRootHolonId) {
				$parentHolonId = (int)$parentHolon->getId();
				if ($parentHolonId <= 0 || isset($visitedHolonIds[$parentHolonId])) {
					return;
				}
				$visitedHolonIds[$parentHolonId] = true;

				$children = new \dbObject\ArrayHolon();
				$children->load(array(
					'where' => array(
						array('field' => 'IDholon_parent', 'value' => $parentHolonId),
						array('field' => 'active', 'value' => 1),
					),
					'orderBy' => array(
						array('field' => 'IDtypeholon', 'dir' => 'ASC'),
						array('field' => 'name', 'dir' => 'ASC'),
						array('field' => 'templatename', 'dir' => 'ASC'),
						array('field' => 'id', 'dir' => 'ASC'),
					),
				));
				foreach ($children as $childHolon) {
					if ($childHolon->isTemplateNode()) {
						$nodes[(int)$childHolon->getId()] = $childHolon;
					}
					$collectNodes($childHolon);
				}
			};

			$collectNodes($templateRootHolon);
			return $nodes;
		}

		protected function getImportTemplateNodePath(\dbObject\Holon $nodeHolon, $templateRootHolonId)
		{
			$templateRootHolonId = (int)$templateRootHolonId;
			$labels = array();
			$currentHolon = $nodeHolon;
			$visitedHolonIds = array();

			while ($currentHolon instanceof \dbObject\Holon) {
				$currentHolonId = (int)$currentHolon->getId();
				if ($currentHolonId <= 0 || isset($visitedHolonIds[$currentHolonId])) {
					break;
				}
				$visitedHolonIds[$currentHolonId] = true;
				if ($currentHolonId === $templateRootHolonId) {
					break;
				}

				$label = $currentHolon->isTemplateNode()
					? $this->getStructuralInitializationTemplateName($currentHolon)
					: $currentHolon->getDisplayName();
				if (trim((string)$label) !== '') {
					$labels[] = trim((string)$label);
				}

				$parentHolonId = (int)$currentHolon->get('IDholon_parent');
				if ($parentHolonId <= 0) {
					break;
				}
				$parentHolon = new \dbObject\Holon();
				$currentHolon = $parentHolon->load($parentHolonId) ? $parentHolon : null;
			}

			return implode(' > ', array_reverse($labels));
		}

		public function getStructuralImportTemplateCatalog()
		{
			$catalog = array();
			foreach ($this->getStructuralInitializationTemplates() as $template) {
				$templateRootHolonId = (int)($template['id'] ?? 0);
				if ($templateRootHolonId <= 0) {
					continue;
				}

				$templateRootHolon = new \dbObject\Holon();
				if (!$templateRootHolon->load($templateRootHolonId)) {
					continue;
				}

				$nodes = array();
				foreach ($this->getImportTemplateNodes($templateRootHolon) as $nodeHolon) {
					$properties = array();
					foreach ($nodeHolon->getTemplatePropertyDefinitions() as $definition) {
						$propertyId = (int)($definition['id'] ?? 0);
						if ($propertyId <= 0) {
							continue;
						}
						$properties[] = array(
							'id' => $propertyId,
							'type' => Property::normalizeType($definition['type'] ?? null),
							'name' => (string)($definition['name'] ?? ''),
							'shortname' => (string)($definition['shortname'] ?? ''),
							'formatId' => (int)($definition['formatId'] ?? 0),
							'formatName' => (string)($definition['formatName'] ?? ''),
							'listItemType' => (string)($definition['listItemType'] ?? ''),
							'position' => (int)($definition['position'] ?? 0),
						);
					}
					$nodes[] = array(
						'id' => (int)$nodeHolon->getId(),
						'name' => $this->getStructuralInitializationTemplateName($nodeHolon),
						'path' => $this->getImportTemplateNodePath($nodeHolon, $templateRootHolonId),
						'typeId' => (int)$nodeHolon->get('IDtypeholon'),
						'parentId' => (int)$nodeHolon->get('IDholon_parent'),
						'properties' => $properties,
					);
				}

				$template['nodes'] = $nodes;
				$catalog[] = $template;
			}

			return $catalog;
		}

		protected function cloneImportTemplateNodes(\dbObject\Holon $sourceTemplateRoot, \dbObject\Holon $targetRootHolon, $userId = 0)
		{
			$this->setPropertyTypeSettings($sourceTemplateRoot->getPropertyTypeLexicon());
			if (empty($this->save()['status'])) throw new \RuntimeException(self::uiMessage('impossible_de_copier_les_types_de_proprietes_du_modele'));
			$sourceNodesById = $this->getImportTemplateNodes($sourceTemplateRoot);
			$targetNodesBySourceId = array();
			$targetNodeIdMap = array();
			$propertyIdMap = array();
			$sourceRootHolonId = (int)$sourceTemplateRoot->getId();
			$targetRootHolonId = (int)$targetRootHolon->getId();

			foreach ($sourceNodesById as $sourceNodeId => $sourceNode) {
				$sourceParentId = (int)$sourceNode->get('IDholon_parent');
				$targetParentId = isset($targetNodeIdMap[$sourceParentId])
					? (int)$targetNodeIdMap[$sourceParentId]
					: $targetRootHolonId;

				$targetNode = new \dbObject\Holon();
				$targetNode->set('name', $sourceNode->get('name'));
				$targetNode->set('nomcomplet', trim((string)$sourceNode->get('nomcomplet')) !== '' ? $sourceNode->get('nomcomplet') : null);
				$targetNode->set('templatename', $sourceNode->get('templatename'));
				$targetNode->set('IDtypeholon', (int)$sourceNode->get('IDtypeholon'));
				$targetNode->set('IDholon_parent', $targetParentId);
				$targetNode->set('IDholon_template', null);
				$targetNode->set('IDholon_org', $targetRootHolonId);
				$targetNode->set('IDorganization', null);
				$targetNode->set('IDuser', (int)$userId > 0 ? (int)$userId : (int)$sourceNode->get('IDuser'));
				$targetNode->set('active', (bool)$sourceNode->get('active'));
				$targetNode->set('visible', false);
				$targetNode->set('mandatory', (bool)$sourceNode->get('mandatory'));
				$targetNode->set('lockedname', (bool)$sourceNode->get('lockedname'));
				$targetNode->set('lockedicon', (bool)$sourceNode->get('lockedicon'));
				$targetNode->set('unique', (bool)$sourceNode->get('unique'));
				$targetNode->set('link', (bool)$sourceNode->get('link'));
				$targetNode->set('adminparent', (bool)$sourceNode->get('adminparent'));
				$targetNode->set('admin_min', max(0, (int)$sourceNode->get('admin_min')));
				$targetNode->set('admin_max', $sourceNode->get('admin_max') === null ? null : (int)$sourceNode->get('admin_max'));
				$targetNode->set('lockedadminmin', (bool)$sourceNode->get('lockedadminmin'));
				$targetNode->set('lockedadminmax', (bool)$sourceNode->get('lockedadminmax'));
				$targetNode->set('adminminoverride', (bool)$sourceNode->get('adminminoverride'));
				$targetNode->set('adminmaxoverride', (bool)$sourceNode->get('adminmaxoverride'));
				$targetNode->set('color', $sourceNode->get('color') ?: null);
				$targetNode->set('color_unassigned', $sourceNode->get('color_unassigned') ?: null);
				$targetNode->set('icon', null);
				$targetNode->set('accesskey', $sourceNode->get('accesskey') ?: null);
				OrganizationTransferConfiguration::setHolonDefaults($targetNode, OrganizationTransferConfiguration::holonDefaults($sourceNode));
				$targetNode->save();
				if ((int)$targetNode->getId() <= 0) {
					throw new \RuntimeException(self::uiMessage('copy.un_template_du_modele_selectionne_n_a_pas_pu_etre_copie'));
				}

				$targetNodesBySourceId[(int)$sourceNodeId] = $targetNode;
				$targetNodeIdMap[(int)$sourceNodeId] = (int)$targetNode->getId();
			}

			foreach ($sourceNodesById as $sourceNodeId => $sourceNode) {
				$targetNode = $targetNodesBySourceId[(int)$sourceNodeId];
				$sourceTemplateId = (int)$sourceNode->get('IDholon_template');
				$targetNode->set(
					'IDholon_template',
					isset($targetNodeIdMap[$sourceTemplateId]) ? (int)$targetNodeIdMap[$sourceTemplateId] : null
				);
				$targetNode->save();
			}

			$authorityIdMap = $this->cloneStructuralAuthorities($sourceNodesById, $targetNodesBySourceId);

			foreach ($sourceNodesById as $sourceNodeId => $sourceNode) {
				$targetNode = $targetNodesBySourceId[(int)$sourceNodeId];
				$this->cloneStructuralHolonProperties(
					$sourceNode,
					$targetNode,
					$sourceRootHolonId,
					$targetRootHolonId,
					$targetNodeIdMap,
					$propertyIdMap,
					$authorityIdMap
				);
				if (!$this->cloneStructuralHolonPermissions($sourceNode, $targetNode)) {
					throw new \RuntimeException(self::uiMessage('copy.les_droits_d_un_template_du_modele_n_ont_pas_pu_etre_copies'));
				}
			}

			return array(
				'sourceNodesById' => $sourceNodesById,
				'targetNodesBySourceId' => $targetNodesBySourceId,
				'targetNodeIdMap' => $targetNodeIdMap,
				'propertyIdMap' => $propertyIdMap,
			);
		}

		protected function applyImportTemplateCalibration(array $recordsBySourceId, array $propertyDefinitions, \dbObject\Holon $targetRootHolon, array &$holonIdMap, array &$targetHolonsBySourceId, array &$propertyIdMap, array $calibration, $userId = 0)
		{
			$templateRootHolonId = (int)($calibration['templateRootHolonId'] ?? 0);
			$mappings = isset($calibration['mappings']) && is_array($calibration['mappings']) ? $calibration['mappings'] : array();
			$excludedTemplateIds = isset($calibration['excludedTemplateIds']) && is_array($calibration['excludedTemplateIds'])
				? $calibration['excludedTemplateIds']
				: array();
			$propertyMappings = isset($calibration['propertyMappings']) && is_array($calibration['propertyMappings'])
				? $calibration['propertyMappings']
				: array();
			$templatePropertyMappings = isset($calibration['templatePropertyMappings']) && is_array($calibration['templatePropertyMappings'])
				? $calibration['templatePropertyMappings']
				: array();
			if ($templateRootHolonId <= 0 || (count($mappings) === 0 && count($excludedTemplateIds) === 0)) {
				return array(
					'mappedSourceTemplateIds' => array(),
					'excludedSourceTemplateIds' => array(),
					'excludedSourceHolonIds' => array(),
					'templatePropertyIdMaps' => array(),
					'templateExcludedPropertyIds' => array(),
					'warnings' => array(),
					'authorityTemplateApplied' => false,
					'targetTemplateNodes' => array(),
				);
			}

			$templateRootHolon = new \dbObject\Holon();
			if (
				!$templateRootHolon->load($templateRootHolonId)
				|| (int)$templateRootHolon->get('IDtypeholon') !== 4
				|| !(bool)$templateRootHolon->get('active')
				|| !self::isPublicModelRootHolon($templateRootHolon)
			) {
				throw new \RuntimeException(self::uiMessage('copy.le_modele_d_organisation_selectionne_est_introuvable'));
			}
			$authorityTemplateApplied = count($mappings) > 0
				? $this->templateTreeUsesAuthorityProperties($templateRootHolon)
				: false;

			$clonedTemplates = count($mappings) > 0
				? $this->cloneImportTemplateNodes($templateRootHolon, $targetRootHolon, $userId)
				: array('targetNodesBySourceId' => array(), 'propertyIdMap' => array());
			if (count($mappings) > 0) {
				$model = new self();
				if (!$model->load((int)$templateRootHolon->get('IDorganization'))) {
					throw new \RuntimeException(self::uiMessage('copy.la_configuration_du_modele_est_introuvable'));
				}
				OrganizationTransferConfiguration::apply($this, OrganizationTransferConfiguration::capture($model));
				OrganizationTransferConfiguration::setHolonDefaults($targetRootHolon, OrganizationTransferConfiguration::holonDefaults($templateRootHolon));
				if (empty($targetRootHolon->save()['status'])) {
					throw new \RuntimeException(self::uiMessage('copy.impossible_de_copier_les_affichages_du_modele'));
				}
			}
			$targetTemplateNodes = $clonedTemplates['targetNodesBySourceId'];
			$clonedPropertyIdMap = isset($clonedTemplates['propertyIdMap']) && is_array($clonedTemplates['propertyIdMap'])
				? $clonedTemplates['propertyIdMap']
				: array();
			$mappedSourceTemplateIds = array();
			$excludedSourceTemplateIds = array();
			$excludedSourceHolonIds = array();
			$templatePropertyIdMaps = array();
			$templateExcludedPropertyIds = array();
			$mappedTargetTemplateIds = array();
			$warnings = array();
			$propertyDefinitionsById = array();
			foreach ($propertyDefinitions as $definition) {
				$propertyDefinitionsById[(int)($definition['id'] ?? 0)] = $definition;
			}
			foreach ($excludedTemplateIds as $sourceTemplateId => $isExcluded) {
				$sourceTemplateId = (int)$sourceTemplateId;
				if ($sourceTemplateId <= 0) {
					$sourceTemplateId = (int)$isExcluded;
				}
				$sourceRecord = $recordsBySourceId[$sourceTemplateId] ?? null;
				if ($sourceTemplateId <= 0 || !is_array($sourceRecord) || !self::isImportedTemplateRecord($sourceRecord)) {
					throw new \RuntimeException('Un template a exclure est invalide.');
				}
				if (isset($mappings[$sourceTemplateId])) {
					throw new \RuntimeException(self::uiMessage('copy.un_template_importe_ne_peut_pas_etre_a_la_fois_remplace_et_exclu'));
				}
				$excludedSourceTemplateIds[$sourceTemplateId] = true;
			}
			$excludedSourceHolonIds = $excludedSourceTemplateIds;
			do {
				$exclusionAdded = false;
				foreach ($recordsBySourceId as $sourceHolonId => $sourceRecord) {
					$sourceHolonId = (int)$sourceHolonId;
					if ($sourceHolonId <= 0 || isset($excludedSourceHolonIds[$sourceHolonId])) {
						continue;
					}

					$parentSourceId = (int)($sourceRecord['parentId'] ?? 0);
					if ($parentSourceId > 0 && isset($excludedSourceHolonIds[$parentSourceId])) {
						$excludedSourceHolonIds[$sourceHolonId] = true;
						$exclusionAdded = true;
						continue;
					}

					$templateSourceId = (int)($sourceRecord['templateId'] ?? 0);
					if ($templateSourceId <= 0 || !isset($excludedSourceHolonIds[$templateSourceId])) {
						continue;
					}
					if (self::isImportedTemplateRecord($sourceRecord) && isset($mappings[$sourceHolonId])) {
						continue;
					}

					$excludedSourceHolonIds[$sourceHolonId] = true;
					$exclusionAdded = true;
				}
			} while ($exclusionAdded);

			foreach ($mappings as $sourceTemplateId => $targetTemplateSourceId) {
				$sourceTemplateId = (int)$sourceTemplateId;
				$targetTemplateSourceId = (int)$targetTemplateSourceId;
				$sourceRecord = $recordsBySourceId[$sourceTemplateId] ?? null;
				$targetTemplate = $targetTemplateNodes[$targetTemplateSourceId] ?? null;
				if (!is_array($sourceRecord) || !self::isImportedTemplateRecord($sourceRecord) || !($targetTemplate instanceof \dbObject\Holon)) {
					throw new \RuntimeException('Une correspondance de template est invalide.');
				}
				if ((int)($sourceRecord['typeId'] ?? 0) !== (int)$targetTemplate->get('IDtypeholon')) {
					throw new \RuntimeException(self::formatLexiconText('Les templates associés doivent être du même type de holon.', $this->getLexicon()));
				}
				if (isset($mappedTargetTemplateIds[$targetTemplateSourceId])) {
					throw new \RuntimeException(self::uiMessage('copy.un_template_du_modele_ne_peut_etre_associe_qu_a_un_seul_template_impor'));
				}

				$holonIdMap[$sourceTemplateId] = (int)$targetTemplate->getId();
				$targetHolonsBySourceId[$sourceTemplateId] = $targetTemplate;
				$mappedSourceTemplateIds[$sourceTemplateId] = true;
				$mappedTargetTemplateIds[$targetTemplateSourceId] = true;

				$targetPropertiesByKey = array();
				$targetPropertyIds = array();
				$mappedTargetPropertyIds = array();
				foreach ($targetTemplate->getTemplatePropertyDefinitions() as $targetDefinition) {
					$targetPropertyId = (int)($targetDefinition['id'] ?? 0);
					if ($targetPropertyId <= 0) {
						continue;
					}
					$targetPropertyIds[$targetPropertyId] = true;
					foreach (self::getImportPropertyMatchKeys($targetDefinition['shortname'] ?? '', $targetDefinition['name'] ?? '') as $targetPropertyKey) {
						$targetPropertiesByKey[$targetPropertyKey] = isset($targetPropertiesByKey[$targetPropertyKey])
							? 0
							: $targetPropertyId;
					}
				}

				$sourcePropertyIds = array();
				$currentSourceTemplateRecord = $sourceRecord;
				$visitedSourceTemplateIds = array();
				while (is_array($currentSourceTemplateRecord)) {
					$currentSourceTemplateId = (int)($currentSourceTemplateRecord['id'] ?? 0);
					if ($currentSourceTemplateId <= 0 || isset($visitedSourceTemplateIds[$currentSourceTemplateId])) {
						break;
					}
					$visitedSourceTemplateIds[$currentSourceTemplateId] = true;
					foreach (($currentSourceTemplateRecord['properties'] ?? array()) as $sourcePropertyRow) {
						$sourcePropertyId = (int)($sourcePropertyRow['propertyId'] ?? 0);
						if ($sourcePropertyId > 0) {
							$sourcePropertyIds[$sourcePropertyId] = true;
						}
					}
					$currentSourceTemplateRecord = $recordsBySourceId[(int)($currentSourceTemplateRecord['templateId'] ?? 0)] ?? null;
				}

				foreach (array_keys($sourcePropertyIds) as $sourcePropertyId) {
					$sourcePropertyId = (int)$sourcePropertyId;
					$sourceDefinition = $propertyDefinitionsById[$sourcePropertyId] ?? null;
					if (!is_array($sourceDefinition)) {
						continue;
					}

					$currentTemplatePropertyMappings = isset($templatePropertyMappings[$sourceTemplateId])
						&& is_array($templatePropertyMappings[$sourceTemplateId])
						? $templatePropertyMappings[$sourceTemplateId]
						: array();
					$hasExplicitMapping = array_key_exists($sourcePropertyId, $currentTemplatePropertyMappings)
						|| array_key_exists((string)$sourcePropertyId, $currentTemplatePropertyMappings);
					$explicitTargetSourcePropertyId = $hasExplicitMapping
						? (int)($currentTemplatePropertyMappings[$sourcePropertyId] ?? $currentTemplatePropertyMappings[(string)$sourcePropertyId])
						: 0;
					if (!$hasExplicitMapping && array_key_exists($sourcePropertyId, $propertyMappings)) {
						$hasExplicitMapping = true;
						$explicitTargetSourcePropertyId = (int)$propertyMappings[$sourcePropertyId];
					}

					$targetPropertyId = 0;
					if ($hasExplicitMapping && $explicitTargetSourcePropertyId === -1) {
						$templateExcludedPropertyIds[$sourceTemplateId][$sourcePropertyId] = true;
						continue;
					}
					if ($hasExplicitMapping && $explicitTargetSourcePropertyId <= 0) {
						continue;
					}
					if ($hasExplicitMapping) {
						$explicitTargetPropertyId = isset($clonedPropertyIdMap[$explicitTargetSourcePropertyId])
							? (int)$clonedPropertyIdMap[$explicitTargetSourcePropertyId]
							: $explicitTargetSourcePropertyId;
						if (isset($targetPropertyIds[$explicitTargetPropertyId])) {
							$targetPropertyId = $explicitTargetPropertyId;
						}
					} else {
						$sameIdentifierPropertyId = isset($clonedPropertyIdMap[$sourcePropertyId])
							? (int)$clonedPropertyIdMap[$sourcePropertyId]
							: $sourcePropertyId;
						if (isset($targetPropertyIds[$sameIdentifierPropertyId])) {
							$targetPropertyId = $sameIdentifierPropertyId;
						} else {
							foreach (self::getImportPropertyMatchKeys($sourceDefinition['shortname'] ?? '', $sourceDefinition['name'] ?? '') as $sourcePropertyKey) {
								if (!empty($targetPropertiesByKey[$sourcePropertyKey])) {
									$targetPropertyId = (int)$targetPropertiesByKey[$sourcePropertyKey];
									break;
								}
							}
						}
					}
					if ($targetPropertyId <= 0) {
						if ($hasExplicitMapping) {
							throw new \RuntimeException(self::uiMessage('copy.une_correspondance_de_propriete_est_invalide_pour_le_template_selectio'));
						}
						continue;
					}
					if (isset($mappedTargetPropertyIds[$targetPropertyId])) {
						throw new \RuntimeException(self::uiMessage('copy.une_propriete_du_modele_ne_peut_remplacer_qu_une_seule_propriete_impor'));
					}
					$mappedTargetPropertyIds[$targetPropertyId] = true;

					$targetProperty = new \dbObject\Property();
					if (!$targetProperty->load($targetPropertyId)) {
						continue;
					}

					$sourceFormatId = (int)($sourceDefinition['formatId'] ?? 0);
					$sourceListItemType = \dbObject\PropertyFormat::isListFormat($sourceFormatId)
						? \dbObject\Property::normalizeListItemType($sourceDefinition['listItemType'] ?? null)
						: null;
					$sourceListHolonTypeIds = \dbObject\PropertyFormat::isListFormat($sourceFormatId)
						? \dbObject\Property::serializeHolonTypeIds($sourceDefinition['listHolonTypeIds'] ?? array())
						: null;
					if (
						$sourceFormatId > 0
						&& (
							(int)$targetProperty->get('IDpropertyformat') !== $sourceFormatId
							|| (string)$targetProperty->get('listitemtype') !== (string)$sourceListItemType
							|| (string)$targetProperty->get('listholontypeids') !== (string)$sourceListHolonTypeIds
						)
					) {
						$warnings[] = self::uiMessage('copy.la_propriete_name_conserve_le_format_du_modele_applique', ['name' => trim((string)$targetProperty->get('name'))]);
					}

					$templatePropertyIdMaps[$sourceTemplateId][$sourcePropertyId] = $targetPropertyId;
				}
			}

			return array(
				'mappedSourceTemplateIds' => $mappedSourceTemplateIds,
				'excludedSourceTemplateIds' => $excludedSourceTemplateIds,
				'excludedSourceHolonIds' => $excludedSourceHolonIds,
				'templatePropertyIdMaps' => $templatePropertyIdMaps,
				'templateExcludedPropertyIds' => $templateExcludedPropertyIds,
				'warnings' => array_values(array_unique($warnings)),
				'authorityTemplateApplied' => $authorityTemplateApplied,
				'targetTemplateNodes' => $targetTemplateNodes,
			);
		}

		protected function templateTreeUsesAuthorityProperties(\dbObject\Holon $templateRootHolon)
		{
			$templatesToVisit = array_merge(
				array($templateRootHolon),
				array_values($this->getImportTemplateNodes($templateRootHolon))
			);
			$visited = array();
			while (count($templatesToVisit) > 0) {
				$template = array_pop($templatesToVisit);
				$templateId = (int)$template->getId();
				if ($templateId <= 0 || isset($visited[$templateId])) {
					continue;
				}
				$visited[$templateId] = true;

				foreach ($template->getTemplatePropertyDefinitions() as $definition) {
					if (
						\dbObject\PropertyFormat::isListFormat((int)($definition['formatId'] ?? 0))
						&& \dbObject\Property::normalizeListItemType($definition['listItemType'] ?? null) === \dbObject\Property::LIST_ITEM_AUTHORITY
					) {
						return true;
					}
				}
			}

			return false;
		}

		protected function importStructureFromCompactGraph(array $payload, $userId = 0, array $calibration = array())
		{
			$records = $this->getImportedHolonRecords($payload);
			$propertyDefinitions = $this->getImportedCompactPropertyDefinitions($payload);
			if (count($records) === 0) {
				return array(
					'status' => false,
'message' => self::uiMessage('le_fichier_d_import_ne_contient_pas_d_espaces_valides'),
				);
			}

			$recordsBySourceId = array();
			foreach ($records as $record) {
				$sourceId = (int)($record['id'] ?? 0);
				if ($sourceId > 0) {
					$recordsBySourceId[$sourceId] = $record;
				}
			}

			$scope = isset($payload['scope']) && is_array($payload['scope']) ? $payload['scope'] : array();
			$sourceRootId = (int)($scope['organizationRootHolonId'] ?? 0);
			if ($sourceRootId <= 0 || !isset($recordsBySourceId[$sourceRootId])) {
				foreach ($recordsBySourceId as $candidateId => $record) {
					if ((string)($record['role'] ?? '') === 'organization_root') {
						$sourceRootId = (int)$candidateId;
						break;
					}
				}
			}

			if ($sourceRootId <= 0 || !isset($recordsBySourceId[$sourceRootId])) {
				return array(
					'status' => false,
					'message' => self::uiMessage('impossible_d_identifier_la_racine_de_l_organisation_dans_le_fichier_compact'),
				);
			}

			$pdo = \dbObject\DbObject::getPdo();
			if (!$pdo) {
				return array(
					'status' => false,
					'message' => self::uiMessage('la_connexion_a_la_base_de_donnees_est_indisponible'),
				);
			}

			try {
				$pdo->beginTransaction();
				$settings = is_array($payload['propertyTypes'] ?? null) ? $payload['propertyTypes'] : array_intersect_key(self::getDefaultLexicon(), array_flip(Property::TYPES));
				$this->setPropertyTypeSettings($settings);
				if (is_array($payload['configuration'] ?? null)) {
					OrganizationTransferConfiguration::apply($this, $payload['configuration']);
				}
				if (empty($this->save()['status'])) throw new \RuntimeException(self::uiMessage('copy.impossible_d_importer_les_types_de_proprietes'));

				$targetRootHolon = $this->createStructuralRootHolon($userId);
				if (!$targetRootHolon) {
					throw new \RuntimeException(self::formatLexiconText("Le holon racine n'a pas pu être créé.", $this->getLexicon()));
				}

				$targetRootHolonId = (int)$targetRootHolon->getId();
				$this->applyImportedCompactRecordToHolon($targetRootHolon, $recordsBySourceId[$sourceRootId], $userId, true, true);

				$propertyIdMap = array();
				$this->createImportedPropertiesFromCompactDefinitions($propertyDefinitions, $targetRootHolonId, $propertyIdMap);

				$holonIdMap = array(
					$sourceRootId => $targetRootHolonId,
				);
				$targetHolonsBySourceId = array(
					$sourceRootId => $targetRootHolon,
				);
				$calibrationResult = $this->applyImportTemplateCalibration(
					$recordsBySourceId,
					$propertyDefinitions,
					$targetRootHolon,
					$holonIdMap,
					$targetHolonsBySourceId,
					$propertyIdMap,
					$calibration,
					$userId
				);
				$mappedSourceTemplateIds = $calibrationResult['mappedSourceTemplateIds'] ?? array();
				$excludedSourceTemplateIds = $calibrationResult['excludedSourceTemplateIds'] ?? array();
				$excludedSourceHolonIds = $calibrationResult['excludedSourceHolonIds'] ?? $excludedSourceTemplateIds;
				$templatePropertyIdMaps = $calibrationResult['templatePropertyIdMaps'] ?? array();
				$templateExcludedPropertyIds = $calibrationResult['templateExcludedPropertyIds'] ?? array();
				$calibrationWarnings = $calibrationResult['warnings'] ?? array();

				$pending = $recordsBySourceId;
				unset($pending[$sourceRootId]);
				foreach ($mappedSourceTemplateIds as $mappedSourceTemplateId => $isMapped) {
					if ($isMapped) {
						unset($pending[(int)$mappedSourceTemplateId]);
					}
				}
				foreach ($excludedSourceHolonIds as $excludedSourceHolonId => $isExcluded) {
					if ($isExcluded) {
						unset($pending[(int)$excludedSourceHolonId]);
					}
				}

				$guard = 0;
				while (count($pending) > 0 && $guard < 1000) {
					$progress = false;

					foreach ($pending as $sourceId => $record) {
						$parentSourceId = (int)($record['parentId'] ?? 0);
						if ($parentSourceId > 0 && !isset($holonIdMap[$parentSourceId])) {
							continue;
						}

						$targetParentId = $parentSourceId > 0 ? (int)$holonIdMap[$parentSourceId] : $targetRootHolonId;
						$targetHolon = $this->createImportedHolonFromCompactRecord($record, $targetParentId, $targetRootHolonId, $userId);
						if ((int)$targetHolon->getId() <= 0) {
							throw new \RuntimeException(self::formatLexiconText("Un holon du fichier compact n'a pas pu être créé.", $this->getLexicon()));
						}

						$holonIdMap[$sourceId] = (int)$targetHolon->getId();
						$targetHolonsBySourceId[$sourceId] = $targetHolon;
						unset($pending[$sourceId]);
						$progress = true;
					}

					if (!$progress) {
						throw new \RuntimeException(self::uiMessage('copy.le_graphe_compact_contient_des_dependances_de_parent_invalides'));
					}

					$guard += 1;
				}

				foreach ($recordsBySourceId as $sourceId => $record) {
					if (!isset($targetHolonsBySourceId[$sourceId])) {
						continue;
					}
					if (!empty($mappedSourceTemplateIds[(int)$sourceId])) {
						continue;
					}
					if (!empty($excludedSourceHolonIds[(int)$sourceId])) {
						continue;
					}

					$templateSourceId = (int)($record['templateId'] ?? 0);
					$targetHolon = $targetHolonsBySourceId[$sourceId];
					$targetHolon->set(
						'IDholon_template',
						($templateSourceId > 0 && isset($holonIdMap[$templateSourceId]))
							? (int)$holonIdMap[$templateSourceId]
							: null
					);
					if ($templateSourceId > 0 && !empty($mappedSourceTemplateIds[$templateSourceId])) {
						$mappedTemplate = $targetHolonsBySourceId[$templateSourceId] ?? null;
						if ($mappedTemplate instanceof \dbObject\Holon) {
							// Local archive defaults must not hide the newly selected model.
							OrganizationTransferConfiguration::setHolonDefaults($targetHolon, []);
							$mappedTemplateName = trim((string)$mappedTemplate->getDisplayName());
							if ($mappedTemplateName !== '' && (bool)$mappedTemplate->getEffectiveTemplateBooleanField('lockedname')) {
								$targetHolon->set('name', $mappedTemplateName);
							}
							$targetHolon->set('color', null);
							$targetHolon->set('icon', null);
							$targetHolon->set('mandatory', false);
							$targetHolon->set('lockedname', false);
							$targetHolon->set('lockedicon', false);
							$targetHolon->set('unique', false);
							$targetHolon->set('link', false);
							$targetHolon->set('adminparent', false);
							$targetHolon->set('admin_min', 0);
							$targetHolon->set('admin_max', null);
							$targetHolon->set('lockedadminmin', false);
							$targetHolon->set('lockedadminmax', false);
							$targetHolon->set('adminminoverride', false);
							$targetHolon->set('adminmaxoverride', false);
						}
					}
					$targetHolon->save();
				}

				if (count($mappedSourceTemplateIds) > 0) {
					foreach ($targetHolonsBySourceId as $targetHolon) {
						if (
							!($targetHolon instanceof \dbObject\Holon)
							|| (int)$targetHolon->get('IDtypeholon') !== 2
							|| $targetHolon->isTemplateNode($targetRootHolonId)
						) {
							continue;
						}

						$this->createMandatoryChildrenForCircle($targetHolon, $targetRootHolonId, $userId);
					}
				}

				$authorityImportResult = $this->importCompactAuthorityRecords(
					$payload,
					$targetHolonsBySourceId,
					$excludedSourceHolonIds
				);
				$authorityIdMap = $authorityImportResult['authorityIdMap'] ?? array();
				$calibrationWarnings = array_merge(
					$calibrationWarnings,
					is_array($authorityImportResult['warnings'] ?? null) ? $authorityImportResult['warnings'] : array()
				);

				$propertyDefinitionsById = array();
				foreach ($propertyDefinitions as $propertyDefinition) {
					$sourcePropertyId = (int)($propertyDefinition['id'] ?? 0);
					if ($sourcePropertyId > 0) {
						$propertyDefinitionsById[$sourcePropertyId] = $propertyDefinition;
					}
				}
				$sourceEffectivePropertyValueCache = array();
				foreach ($recordsBySourceId as $sourceId => $record) {
					if (!isset($targetHolonsBySourceId[$sourceId])) {
						continue;
					}
					if (!empty($mappedSourceTemplateIds[(int)$sourceId])) {
						continue;
					}
					if (!empty($excludedSourceHolonIds[(int)$sourceId])) {
						continue;
					}

					$propertyRecord = $record;
					$templateSourceId = (int)($record['templateId'] ?? 0);
					if (!empty($mappedSourceTemplateIds[$templateSourceId])) {
						$propertyRecord['properties'] = $this->getImportedCompactLocalPropertyRowsForMappedTemplate(
							$record,
							$recordsBySourceId,
							$propertyDefinitionsById,
							$sourceEffectivePropertyValueCache
						);
						if (isset($templateExcludedPropertyIds[$templateSourceId]) && is_array($templateExcludedPropertyIds[$templateSourceId])) {
							$excludedPropertyIds = $templateExcludedPropertyIds[$templateSourceId];
							$propertyRecord['properties'] = array_values(array_filter(
								$propertyRecord['properties'],
								static function ($propertyRow) use ($excludedPropertyIds) {
									return !is_array($propertyRow) || empty($excludedPropertyIds[(int)($propertyRow['propertyId'] ?? 0)]);
								}
							));
						}
					}
					$effectivePropertyIdMap = $propertyIdMap;
					if (!empty($mappedSourceTemplateIds[$templateSourceId]) && isset($templatePropertyIdMaps[$templateSourceId])) {
						$effectivePropertyIdMap = array_replace($effectivePropertyIdMap, $templatePropertyIdMaps[$templateSourceId]);
					}
					$this->importCompactHolonPropertyRows(
						$propertyRecord,
						$targetHolonsBySourceId[$sourceId],
						$effectivePropertyIdMap,
						$holonIdMap,
						$authorityIdMap
					);

					if (!empty($mappedSourceTemplateIds[$templateSourceId])) {
						$mappedTemplate = $targetHolonsBySourceId[$templateSourceId] ?? null;
						if ($mappedTemplate instanceof \dbObject\Holon) {
							$this->alignImportedHolonPropertyPositionsWithTemplate(
								$targetHolonsBySourceId[$sourceId],
								$mappedTemplate
							);
						}
					}
					if (
						empty($mappedSourceTemplateIds[$templateSourceId])
						&& !$this->importCompactHolonPermissionRows($record, $targetHolonsBySourceId[$sourceId])
					) {
						throw new \RuntimeException(self::formatLexiconText("Les droits d'un holon importé n'ont pas pu être recrees.", $this->getLexicon()));
					}
				}

				$calibrationWarnings = array_merge(
					$calibrationWarnings,
					$this->importCompactRuleRecords($payload, $authorityIdMap, $targetHolonsBySourceId, $userId)
				);

				foreach (($calibrationResult['targetTemplateNodes'] ?? array()) as $template) {
					if ($template instanceof \dbObject\Holon) {
						$this->normalizeTemplateLocalAuthorities($template);
						$this->syncTemplateAuthorityInstances($template);
					}
				}

				$pdo->commit();

				return array(
					'status' => true,
					'message' => self::uiMessage('l_organisation_a_ete_importee_depuis_le_format_compact'),
					'rootHolon' => $targetRootHolon,
					'holonIdMap' => $holonIdMap,
					'propertyIdMap' => $propertyIdMap,
					'mappedSourceTemplateIds' => $mappedSourceTemplateIds,
					'excludedSourceTemplateIds' => $excludedSourceTemplateIds,
					'excludedSourceHolonIds' => $excludedSourceHolonIds,
					'templatePropertyIdMaps' => $templatePropertyIdMaps,
					'templateExcludedPropertyIds' => $templateExcludedPropertyIds,
					'authorityTemplateApplied' => !empty($calibrationResult['authorityTemplateApplied']),
					'applicationConfigurationImported' => is_array($payload['configuration']['applications'] ?? null)
						|| count($mappedSourceTemplateIds) > 0,
					'warnings' => $calibrationWarnings,
				);
			} catch (\Throwable $exception) {
				if ($pdo->inTransaction()) {
					$pdo->rollBack();
				}

				return array(
					'status' => false,
					'message' => $exception->getMessage(),
				);
			}
		}

		/** Missing legacy spaces must not turn their documents into unrelated private records. */
		protected function omo1ImportFilterUnavailableDocuments(array $payload, array $selectedModules, array &$warnings): array
		{
			if (($payload['source']['system'] ?? '') !== 'omo1') {
				return $payload;
			}
			$holonIds = $holonIdsByRole = array();
			foreach ($this->getImportedHolonRecords($payload) as $record) {
				$id = (int)($record['id'] ?? 0);
				if ($id <= 0) continue;
				$holonIds[$id] = true;
				if ((int)($record['sourceRoleId'] ?? 0) > 0) {
					$holonIdsByRole[(int)$record['sourceRoleId']] = $id;
				}
			}
			$skipped = 0;
			foreach (['documents', 'pv'] as $module) {
				if (empty($selectedModules[$module])) continue;
				$records = array();
				foreach (self::omo1ImportModuleRecords($payload, $module) as $record) {
					if (!is_array($record)) continue;
					$sourceId = (int)($record['sourceHolonId'] ?? 0);
					$roleId = (int)($record['sourceRoleId'] ?? 0);
					if ($sourceId <= 0 && isset($holonIdsByRole[$roleId])) {
						$sourceId = $record['sourceHolonId'] = $holonIdsByRole[$roleId];
					}
					if (($sourceId > 0 || $roleId > 0) && !isset($holonIds[$sourceId])) {
						$skipped++;
						continue;
					}
					$records[] = $record;
				}
				$payload['modules'][$module]['records'] = $records;
			}
			if ($skipped > 0) {
				$warnings[] = $skipped . ($skipped === 1
					? self::uiMessage('copy.document_n_a_pas_pu_etre_importe_car_son_holon_a_ete_supprime_il_exist')
					: self::uiMessage('copy.documents_n_ont_pas_pu_etre_importes_car_leur_holon_a_ete_supprime_ils'));
			}
			return $payload;
		}

		/** Restore archive batches only after scopes and content have been validated against the imported tree. */
		protected function omo1ImportRestoreArchivedHolons(array $payload, array $holonIdMap, array $mappedSourceTemplateIds = array()): int
		{
			$records = array();
			foreach ($this->getImportedHolonRecords($payload) as $record) {
				$records[(int)($record['id'] ?? 0)] = $record;
			}
			$states = array();
			$count = 0;
			$restore = function (int $sourceId) use (&$restore, &$states, &$count, $records, $holonIdMap, $mappedSourceTemplateIds, $payload) {
				if (array_key_exists($sourceId, $states)) return $states[$sourceId];
				$states[$sourceId] = null; // Also guards malformed parent cycles.
				if (!isset($records[$sourceId], $holonIdMap[$sourceId]) || !empty($mappedSourceTemplateIds[$sourceId])) return null;
				$record = $records[$sourceId];
				if ((int)($record['typeId'] ?? 0) === 4) return null;
				$parentState = $restore((int)($record['parentId'] ?? 0));
				$archivedAt = self::omo1ImportDate($record['archivedAt'] ?? null);
				$isArchived = !empty($record['archived']) || $archivedAt
					|| (array_key_exists('active', $record) && !$record['active']);
				if (!$parentState && !$isArchived) return null;
				$state = $parentState ?: array(
					'root_id' => (int)$holonIdMap[$sourceId],
					'batch' => bin2hex(random_bytes(16)),
					'date' => $archivedAt ?: self::omo1ImportDate($payload['exportedAt'] ?? null) ?: new \DateTimeImmutable(),
				);
				$holon = new \dbObject\Holon();
				if (!$holon->load((int)$holonIdMap[$sourceId], true)) {
					throw new \RuntimeException(self::uiMessage('copy.un_espace_importe_n_a_pas_pu_etre_archive'));
				}
				$parameters = $holon->getParametersArray();
				$parameters['holon_archive'] = array('root_id' => $state['root_id'], 'batch' => $state['batch']);
				$holon->setParametersArray($parameters);
				$holon->set('active', false);
				$holon->set('archived_at', $archivedAt ?: $state['date']);
				self::omo1ImportSave($holon, self::uiMessage('copy.un_espace_importe_n_a_pas_pu_etre_archive_7caebe'));
				$count++;
				return $states[$sourceId] = $state;
			};
			foreach (array_keys($records) as $sourceId) $restore($sourceId);
			return $count;
		}

		protected static function omo1ImportModuleRecords(array $payload, $module)
		{
			$modules = isset($payload['modules']) && is_array($payload['modules']) ? $payload['modules'] : array();
			$moduleData = isset($modules[$module]) && is_array($modules[$module]) ? $modules[$module] : array();
			return isset($moduleData['records']) && is_array($moduleData['records']) ? array_values($moduleData['records']) : array();
		}

		protected static function omo1ImportEarliestImportedDate(array $payload, array $selectedModules)
		{
			$dateFields = array_flip(array('createdAt', 'measuredAt', 'scheduledAt', 'openedAt', 'closedAt', 'archivedAt', 'checkedAt', 'scratchpadAt', 'completedAt', 'deletedAt'));
			$earliestDate = null;
			$scanValue = null;
			$scanValue = function ($value) use (&$scanValue, &$earliestDate, $dateFields) {
				if (!is_array($value)) {
					return;
				}

				foreach ($value as $field => $fieldValue) {
					if (isset($dateFields[$field])) {
						$date = self::omo1ImportDate($fieldValue);
						if ($date && (!$earliestDate || $date < $earliestDate)) {
							$earliestDate = $date;
						}
					}
					if (is_array($fieldValue)) {
						$scanValue($fieldValue);
					}
				}
			};

			foreach ($selectedModules as $module => $isSelected) {
				if (!$isSelected) {
					continue;
				}
				$scanValue(self::omo1ImportModuleRecords($payload, $module));
			}

			return $earliestDate;
		}

		protected static function omo1ImportDate($value)
		{
			if ($value instanceof \DateTimeInterface) {
				return \DateTimeImmutable::createFromInterface($value);
			}

			$value = trim((string)$value);
			if ($value === '' || strpos($value, '0000-00-00') === 0) {
				return null;
			}

			try {
				return new \DateTimeImmutable($value, new \DateTimeZone('Europe/Zurich'));
			} catch (\Throwable $exception) {
				return null;
			}
		}

		protected static function omo1ImportScheduledDate($dateValue, $timeValue)
		{
			$date = self::omo1ImportDate($dateValue);
			if (!$date) {
				return null;
			}

			$timeValue = trim((string)$timeValue);
			if (!preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9](?::[0-5][0-9])?$/', $timeValue)) {
				return $date;
			}

			try {
				return new \DateTimeImmutable($date->format('Y-m-d') . ' ' . $timeValue, new \DateTimeZone('Europe/Zurich'));
			} catch (\Throwable $exception) {
				return $date;
			}
		}

		protected static function omo1ImportSave($object, $label)
		{
			$result = $object instanceof \dbObject\Project ? $object->saveForImport() : $object->save();
			if (!is_array($result) || empty($result['status']) || (int)$object->getId() <= 0) {
				$message = is_array($result) ? trim((string)($result['text'] ?? '')) : '';
				if ($message === '' && is_array($result)) {
					$message = trim((string)($result['errorCode'] ?? ''));
				}
				throw new \RuntimeException($label . ($message !== '' ? ': ' . $message : '.'));
			}
		}

		protected static function omo1ImportLimitText($value, $length)
		{
			$value = trim((string)$value);
			if ($value === '') {
				return '';
			}

			return function_exists('mb_substr') ? mb_substr($value, 0, (int)$length, 'UTF-8') : substr($value, 0, (int)$length);
		}

		protected static function omo1ImportUseTextListsForAuthorityDomains(array $payload): array
		{
			if (!isset($payload['propertyDefinitions']) || !is_array($payload['propertyDefinitions'])) {
				return $payload;
			}

			foreach ($payload['propertyDefinitions'] as &$definition) {
				if (!is_array($definition)) {
					continue;
				}
				$propertyKey = self::normalizeImportTemplateKey($definition['shortname'] ?? ($definition['name'] ?? ''));
				if (!in_array($propertyKey, array('domainesautorite', 'domainautorite', 'authoritydomains'), true)) {
					continue;
				}

				$definition['formatId'] = \dbObject\PropertyFormat::FORMAT_LIST;
				$definition['listItemType'] = \dbObject\Property::LIST_ITEM_TEXT;
				unset($definition['listHolonTypeIds']);
			}
			unset($definition);

			return $payload;
		}

		protected static function omo1ImportProjectStatus($legacyStatusId, $completedAt = null, $deletedAt = null)
		{
			if (self::omo1ImportDate($completedAt) || self::omo1ImportDate($deletedAt)) {
				return \dbObject\Project::STATUS_DONE;
			}

			$legacyStatusId = (int)$legacyStatusId;
			$statusMap = array(
				1 => \dbObject\Project::STATUS_IN_PROGRESS,
				2 => \dbObject\Project::STATUS_BLOCKED,
				4 => \dbObject\Project::STATUS_DONE,
				8 => \dbObject\Project::STATUS_SOMEDAY,
				16 => \dbObject\Project::STATUS_SOMEDAY,
				32 => \dbObject\Project::STATUS_SOMEDAY,
				64 => \dbObject\Project::STATUS_DONE,
			);

			return isset($statusMap[$legacyStatusId]) ? $statusMap[$legacyStatusId] : \dbObject\Project::STATUS_SOMEDAY;
		}

		protected static function omo1ImportUserMembership(\dbObject\Organization $organization, $userId, $isAdmin, array $record = array(), $isActive = true)
		{
			$userId = (int)$userId;
			if ($userId <= 0) {
				return;
			}

			$membership = new \dbObject\UserOrganization();
			if (!$membership->load(array(array('IDuser', $userId), array('IDorganization', (int)$organization->getId())))) {
				$membership->set('IDuser', $userId);
				$membership->set('IDorganization', (int)$organization->getId());
			}

			$membership->set('active', (bool)$isActive);
			if (!empty($record['username'])) {
				$membership->set('username', self::omo1ImportLimitText($record['username'], 250));
			}
			if (!empty($record['email'])) {
				$membership->set('email', self::omo1ImportLimitText($record['email'], 250));
			}
			if (!empty($record['presentation'])) {
				$membership->set('presentation', $record['presentation']);
			}
			$createdAt = self::omo1ImportDate($record['createdAt'] ?? null);
			if ($createdAt) {
				$membership->set('datecreation', $createdAt);
			}
			$lastConnectionAt = self::omo1ImportDate($record['lastConnectionAt'] ?? null);
			if ($lastConnectionAt) {
				$membership->set('dateconnexion', $lastConnectionAt);
			}

			$parameters = json_decode((string)$membership->get('parameters'), true);
			if (!is_array($parameters)) {
				$parameters = array();
			}
			$parameters['isAdmin'] = (bool)$isAdmin;
			$membership->set('parameters', $parameters);
			self::omo1ImportSave($membership, self::uiMessage('copy.le_lien_membre_n_a_pas_pu_etre_cree'));
		}

		protected static function omo1ImportMembers(\dbObject\Organization $organization, array $records, $actorUserId, array &$userIdMap, array &$pendingUserIds, array &$pendingInvitations, array &$stats, array &$warnings, $createMemberInvitations = true, bool $roleplay = false)
		{
			$createMemberInvitations = (bool)$createMemberInvitations;
			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}

				$sourceId = (int)($record['sourceId'] ?? 0);
				$email = trim((string)($record['email'] ?? ''));
				$isCharacter = $roleplay || !empty($record['roleplayCharacter']);
				if ($isCharacter) { $email = $record['email'] = OrganizationRoleplay::invalidEmail($email, $sourceId); }
				if ($sourceId <= 0 || $email === '') {
					$warnings[] = self::uiMessage('copy.un_membre_sans_adresse_e_mail_n_a_pas_pu_etre_importe');
					continue;
				}

				$user = $isCharacter ? null : \dbObject\User::findByLoginIdentifier($email);
				if (!($user instanceof \dbObject\User)) {
					$emailMatchSummary = $isCharacter ? [] : \dbObject\User::debugLoginIdentifierMatchSummary($email);
					if ((int)($emailMatchSummary['globalEmailMatches'] ?? 0) > 0) {
						$warnings[] = self::uiMessage('copy.le_membre_email_n_a_pas_ete_importe_car_plusieurs_comptes_existants_ut', ['email' => $email]);
						continue;
					}

					$user = new \dbObject\User();
					// Keep login identities unique across imports; the membership holds the visible email.
					$user->set('email', $isCharacter ? 'r-' . substr(hash('sha256', (int)$organization->getId() . ':' . $sourceId), 0, 16) . '@invalid' : self::omo1ImportLimitText($email, 250));
					if ($isCharacter) {
						$user->set('parameters', ['roleplay_character' => true, 'roleplay_organization_id' => (int)$organization->getId()]);
						$user->set('allow_password_login', false);
						$user->set('activation_pending', false);
					}
					$user->set('firstname', self::omo1ImportLimitText($record['firstname'] ?? '', 25));
					$user->set('lastname', self::omo1ImportLimitText($record['lastname'] ?? '', 25));
					$user->set('username', self::omo1ImportLimitText($record['username'] ?? '', 30));
					$user->set('presentation', $record['presentation'] ?? null);
					$user->set('active', $isCharacter || !array_key_exists('active', $record) || !empty($record['active']));
					$createdAt = self::omo1ImportDate($record['createdAt'] ?? null);
					if ($createdAt) {
						$user->set('datecreation', $createdAt);
					}
					$lastConnectionAt = self::omo1ImportDate($record['lastConnectionAt'] ?? null);
					if ($lastConnectionAt) {
						$user->set('dateconnexion', $lastConnectionAt);
					}
					self::omo1ImportSave($user, self::uiMessage('copy.le_compte_membre_n_a_pas_pu_etre_cree'));
				}

				$targetUserId = (int)$user->getId();
				$userIdMap[$sourceId] = $targetUserId;
				$isAdmin = !$isCharacter && !empty($record['organizationMembership']['isAdmin']);
				$isActor = $targetUserId === (int)$actorUserId;
				self::omo1ImportUserMembership($organization, $targetUserId, $isAdmin, $record, $isCharacter || $isActor);
				if (!$isActor && !$isCharacter) {
					$pendingUserIds[$targetUserId] = true;
					if ($createMemberInvitations) {
						$invitationIssue = \dbObject\Invitation::issue(
							(int)$organization->getId(),
							$targetUserId,
							(int)$actorUserId,
							trim((string)$user->get('email'))
						);
						if (!empty($invitationIssue['created']) && isset($invitationIssue['invitation'])) {
							$pendingInvitations[(int)$invitationIssue['invitation']->getId()] = $invitationIssue['invitation'];
						}
					}
				}
				$stats['members'] += 1;
			}

			self::omo1ImportUserMembership($organization, (int)$actorUserId, true);
		}

		protected function omo1ImportConvertAuthorityPropertyValues(array $payload, array $domainRecords, array $authorityIdMap, array $authorityIdsByHolonId, array $holonIdMap, array $propertyIdMap, array $templatePropertyIdMaps, array $templateExcludedPropertyIds, array $mappedSourceTemplateIds, array &$warnings, $allowSchemaConversion = true)
		{
			if (count($domainRecords) === 0 || (count($propertyIdMap) === 0 && count($templatePropertyIdMaps) === 0)) {
				return;
			}

			$sourceDomainPropertyId = 0;
			$propertyDefinitions = $this->getImportedCompactPropertyDefinitions($payload);
			foreach ($propertyDefinitions as $definition) {
				$propertyKey = self::normalizeImportTemplateKey($definition['shortname'] ?? ($definition['name'] ?? ''));
				if (in_array($propertyKey, array('domainesautorite', 'domainautorite', 'authoritydomains'), true)) {
					$sourceDomainPropertyId = (int)($definition['id'] ?? 0);
					break;
				}
			}
			if ($sourceDomainPropertyId <= 0) {
				return;
			}
			$recordsBySourceId = array();
			foreach ($this->getImportedHolonRecords($payload) as $record) {
				$sourceHolonId = (int)($record['id'] ?? 0);
				if ($sourceHolonId > 0) {
					$recordsBySourceId[$sourceHolonId] = $record;
				}
			}
			$targetDomainPropertiesById = array();

			$normalizeValueKey = static function ($value) {
				$value = html_entity_decode(strip_tags(preg_replace('~<[^>]+>~u', ' ', (string)$value)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
				$value = preg_replace('/\s+/u', ' ', trim($value));
				return function_exists('mb_strtolower') ? mb_strtolower((string)$value, 'UTF-8') : strtolower((string)$value);
			};
			$authoritySourceIdByValue = array();
			$authoritySourceIdsBySourceHolonId = array();
			$sourceIdsByTargetAuthorityId = array();
			$authorityLabelsBySourceId = array();
			foreach ($domainRecords as $domain) {
				if (!is_array($domain)) {
					continue;
				}
				$sourceDomainId = (int)($domain['sourceId'] ?? 0);
				if ($sourceDomainId <= 0) {
					continue;
				}
				if (isset($authorityIdMap[$sourceDomainId])) {
					$targetAuthorityId = (int)$authorityIdMap[$sourceDomainId];
					if (!isset($sourceIdsByTargetAuthorityId[$targetAuthorityId])) {
						$sourceIdsByTargetAuthorityId[$targetAuthorityId] = array();
					}
					$sourceIdsByTargetAuthorityId[$targetAuthorityId][$sourceDomainId] = $sourceDomainId;
				}
				$sourceHolonIds = array(
					(int)($domain['sourceHolonId'] ?? 0),
					(int)($domain['sourceRoleId'] ?? 0),
				);
				foreach (array_values(array_unique($sourceHolonIds)) as $sourceHolonId) {
					if ($sourceHolonId <= 0) {
						continue;
					}
					if (!isset($authoritySourceIdsBySourceHolonId[$sourceHolonId])) {
						$authoritySourceIdsBySourceHolonId[$sourceHolonId] = array();
					}
					$authoritySourceIdsBySourceHolonId[$sourceHolonId][$sourceDomainId] = $sourceDomainId;
				}
				$label = trim((string)($domain['label'] ?? ($domain['sourceScopeLabel'] ?? '')));
				$description = trim((string)($domain['description'] ?? ($domain['sourceScopeDescription'] ?? '')));
				if ($label !== '') {
					$authorityLabelsBySourceId[$sourceDomainId] = $label;
				}
				$candidates = array($label, $description);
				if ($label !== '' && $description !== '') {
					$candidates[] = $label . "\nPolitiques: " . $description;
				}
				foreach ($candidates as $candidate) {
					$key = $normalizeValueKey($candidate);
					if ($key !== '') {
						$authoritySourceIdByValue[$key] = $sourceDomainId;
					}
				}
			}

			$unmatchedCount = 0;
			foreach ($holonIdMap as $sourceHolonId => $targetHolonId) {
				if (!empty($mappedSourceTemplateIds[(int)$sourceHolonId])) {
					continue;
				}
				$targetHolon = new \dbObject\Holon();
				if (!$targetHolon->load((int)$targetHolonId)) {
					continue;
				}
				$templateSourceId = (int)($recordsBySourceId[(int)$sourceHolonId]['templateId'] ?? 0);
				if (
					$templateSourceId > 0
					&& isset($templateExcludedPropertyIds[$templateSourceId])
					&& !empty($templateExcludedPropertyIds[$templateSourceId][$sourceDomainPropertyId])
				) {
					continue;
				}
				$targetDomainPropertyId = isset($propertyIdMap[$sourceDomainPropertyId])
					? (int)$propertyIdMap[$sourceDomainPropertyId]
					: 0;
				if (
					$templateSourceId > 0
					&& isset($templatePropertyIdMaps[$templateSourceId])
					&& is_array($templatePropertyIdMaps[$templateSourceId])
					&& isset($templatePropertyIdMaps[$templateSourceId][$sourceDomainPropertyId])
				) {
					$targetDomainPropertyId = (int)$templatePropertyIdMaps[$templateSourceId][$sourceDomainPropertyId];
				}
				if ($targetDomainPropertyId <= 0) {
					continue;
				}
				if (!array_key_exists($targetDomainPropertyId, $targetDomainPropertiesById)) {
					$targetDomainProperty = new \dbObject\Property();
					if (!$targetDomainProperty->load($targetDomainPropertyId)) {
						$targetDomainPropertiesById[$targetDomainPropertyId] = null;
					} else {
						$isListFormat = \dbObject\PropertyFormat::isListFormat((int)$targetDomainProperty->get('IDpropertyformat'));
						$listItemType = \dbObject\Property::normalizeListItemType($targetDomainProperty->get('listitemtype'));
						$isAuthorityList = $isListFormat && $listItemType === \dbObject\Property::LIST_ITEM_AUTHORITY;
						$isTextList = $isListFormat && $listItemType === \dbObject\Property::LIST_ITEM_TEXT;
						if (!$isAuthorityList && !$isTextList && !$allowSchemaConversion) {
							$targetDomainPropertiesById[$targetDomainPropertyId] = null;
						} else {
							if (!$isAuthorityList && !$isTextList) {
								$targetDomainProperty->set('IDpropertyformat', \dbObject\PropertyFormat::FORMAT_LIST);
								$targetDomainProperty->set('listitemtype', \dbObject\Property::LIST_ITEM_AUTHORITY);
								$targetDomainProperty->set('listholontypeids', null);
								self::omo1ImportSave($targetDomainProperty, self::uiMessage('copy.la_propriete_des_domaines_n_a_pas_pu_etre_convertie_en_liste_d_autorit'));
							}
							$targetDomainPropertiesById[$targetDomainPropertyId] = $targetDomainProperty;
						}
					}
				}
				$targetDomainProperty = $targetDomainPropertiesById[$targetDomainPropertyId];
				if (!($targetDomainProperty instanceof \dbObject\Property)) {
					continue;
				}

				$resolveAuthorityId = static function ($sourceDomainId) use ($targetHolonId, $authorityIdMap, $authorityIdsByHolonId) {
					$sourceDomainId = (int)$sourceDomainId;
					if (
						$sourceDomainId > 0
						&& isset($authorityIdsByHolonId[(int)$targetHolonId][$sourceDomainId])
					) {
						return (int)$authorityIdsByHolonId[(int)$targetHolonId][$sourceDomainId];
					}
					return $sourceDomainId > 0 && isset($authorityIdMap[$sourceDomainId])
						? (int)$authorityIdMap[$sourceDomainId]
						: 0;
				};
				$sourceDomainIds = array_values($authoritySourceIdsBySourceHolonId[(int)$sourceHolonId] ?? array());
				$sourceAuthorityIds = array();
				foreach ($sourceDomainIds as $sourceDomainId) {
					$resolvedAuthorityId = $resolveAuthorityId($sourceDomainId);
					if ($resolvedAuthorityId > 0) {
						$sourceAuthorityIds[$resolvedAuthorityId] = $resolvedAuthorityId;
					}
				}
				$sourceAuthorityIds = array_values($sourceAuthorityIds);
				$targetDomainHolonProperty = null;
				foreach ($targetHolon->getHolonProperties() as $holonProperty) {
					if ((int)$holonProperty->get('IDproperty') !== $targetDomainPropertyId) {
						continue;
					}
					$targetDomainHolonProperty = $holonProperty;

					$formatId = (int)$targetDomainProperty->get('IDpropertyformat');
					$rawValue = $holonProperty->get('value');
					$items = $formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST
						? \dbObject\PropertyFormat::getHtmlListParts($rawValue)['items']
						: json_decode((string)$rawValue, true);
					if (!is_array($items)) {
						$items = array();
					}
					$isTextList = \dbObject\PropertyFormat::isListFormat($formatId)
						&& \dbObject\Property::normalizeListItemType($targetDomainProperty->get('listitemtype')) === \dbObject\Property::LIST_ITEM_TEXT;
					if ($isTextList) {
						$convertedTextItems = array();
						$convertedTextItemKeys = array();
						$appendTextItem = function ($label) use (&$convertedTextItems, &$convertedTextItemKeys, $normalizeValueKey) {
							$label = trim((string)$label);
							$key = $normalizeValueKey($label);
							if ($key === '' || isset($convertedTextItemKeys[$key])) {
								return;
							}
							$convertedTextItemKeys[$key] = true;
							$convertedTextItems[] = $label;
						};

						foreach ($items as $item) {
							$itemId = is_array($item) ? (int)($item['id'] ?? 0) : (int)$item;
							$sourceDomainId = isset($authorityLabelsBySourceId[$itemId]) ? $itemId : 0;
							if ($sourceDomainId <= 0 && isset($sourceIdsByTargetAuthorityId[$itemId])) {
								foreach ($sourceIdsByTargetAuthorityId[$itemId] as $candidateSourceDomainId) {
									if (isset($authorityLabelsBySourceId[(int)$candidateSourceDomainId])) {
										$sourceDomainId = (int)$candidateSourceDomainId;
										break;
									}
								}
							}
							if ($sourceDomainId > 0) {
								$appendTextItem($authorityLabelsBySourceId[$sourceDomainId]);
								continue;
							}

							$itemValue = is_array($item)
								? ($item['label'] ?? ($item['title'] ?? ($item['value'] ?? ($item['text'] ?? ''))))
								: $item;
							if (!is_array($item) && is_numeric((string)$itemValue)) {
								$unmatchedCount += 1;
								continue;
							}
							$appendTextItem($itemValue);
						}
						foreach ($sourceDomainIds as $sourceDomainId) {
							if (isset($authorityLabelsBySourceId[(int)$sourceDomainId])) {
								$appendTextItem($authorityLabelsBySourceId[(int)$sourceDomainId]);
							}
						}

						if ($formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST) {
							$htmlList = \dbObject\PropertyFormat::getHtmlListParts($rawValue);
							$htmlList['items'] = $convertedTextItems;
							$holonProperty->set('value', \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $htmlList));
						} else {
							$holonProperty->set('value', json_encode($convertedTextItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
						}
						$holonProperty->set('active', true);
						self::omo1ImportSave($holonProperty, self::formatLexiconText('Les domaines d’un holon n’ont pas pu être convertis en textes', $this->getLexicon()));
						continue;
					}

					$convertedItems = array();
					foreach ($items as $item) {
						$itemId = is_array($item) ? (int)($item['id'] ?? 0) : (int)$item;
						$targetAuthorityId = $resolveAuthorityId($itemId);
						if ($targetAuthorityId <= 0 && isset($sourceIdsByTargetAuthorityId[$itemId])) {
							foreach ($sourceIdsByTargetAuthorityId[$itemId] as $sourceDomainId) {
								$targetAuthorityId = $resolveAuthorityId($sourceDomainId);
								if ($targetAuthorityId > 0) {
									break;
								}
							}
						}
						if ($targetAuthorityId <= 0) {
							$itemValue = is_array($item)
								? ($item['label'] ?? ($item['title'] ?? ($item['value'] ?? ($item['text'] ?? ''))))
								: $item;
							$key = $normalizeValueKey($itemValue);
							$targetAuthorityId = $key !== '' && isset($authoritySourceIdByValue[$key])
								? $resolveAuthorityId($authoritySourceIdByValue[$key])
								: 0;
						}
						if ($targetAuthorityId <= 0) {
							$unmatchedCount += 1;
							continue;
						}
						$convertedItems[] = is_array($item) ? array_merge($item, array('id' => $targetAuthorityId)) : $targetAuthorityId;
					}
					if (count($sourceAuthorityIds) > 0) {
						$convertedAuthorityIds = array();
						foreach ($convertedItems as $convertedItem) {
							$convertedItemId = is_array($convertedItem)
								? (int)($convertedItem['id'] ?? 0)
								: (int)$convertedItem;
							if ($convertedItemId > 0) {
								$convertedAuthorityIds[$convertedItemId] = true;
							}
						}
						foreach ($sourceAuthorityIds as $sourceAuthorityId) {
							if (!isset($convertedAuthorityIds[(int)$sourceAuthorityId])) {
								$convertedItems[] = (int)$sourceAuthorityId;
								$convertedAuthorityIds[(int)$sourceAuthorityId] = true;
							}
						}
					}

					if ($formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST) {
						$htmlList = \dbObject\PropertyFormat::getHtmlListParts($rawValue);
						$htmlList['items'] = $convertedItems;
						$holonProperty->set('value', \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $htmlList));
					} else {
						$holonProperty->set('value', json_encode($convertedItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
					}
					$holonProperty->set('active', true);
					self::omo1ImportSave($holonProperty, self::formatLexiconText('Les domaines d’un holon n’ont pas pu être rattachés aux autorités', $this->getLexicon()));
				}

				if ($targetDomainHolonProperty === null && count($sourceAuthorityIds) > 0) {
					$targetDomainHolonProperty = new \dbObject\HolonProperty();
					$targetDomainHolonProperty->set('IDholon', (int)$targetHolon->getId());
					$targetDomainHolonProperty->set('IDproperty', $targetDomainPropertyId);
					$isTextList = \dbObject\PropertyFormat::isListFormat((int)$targetDomainProperty->get('IDpropertyformat'))
						&& \dbObject\Property::normalizeListItemType($targetDomainProperty->get('listitemtype')) === \dbObject\Property::LIST_ITEM_TEXT;
					if ($isTextList) {
						$textItems = array();
						foreach ($sourceDomainIds as $sourceDomainId) {
							if (isset($authorityLabelsBySourceId[(int)$sourceDomainId])) {
								$textItems[] = $authorityLabelsBySourceId[(int)$sourceDomainId];
							}
						}
						$targetDomainHolonProperty->set('value', json_encode(array_values(array_unique($textItems)), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
					} else {
						$targetDomainHolonProperty->set('value', json_encode($sourceAuthorityIds, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
					}
					$targetDomainHolonProperty->set('position', (int)$targetDomainProperty->get('position'));
					$targetDomainHolonProperty->set('mandatory', false);
					$targetDomainHolonProperty->set('locked', false);
					$targetDomainHolonProperty->set('active', true);
					self::omo1ImportSave($targetDomainHolonProperty, self::formatLexiconText('La liste des domaines d’un holon n’a pas pu être créée', $this->getLexicon()));
				}
			}

			if ($unmatchedCount > 0) {
				$warnings[] = self::uiMessage('copy.unmatchedcount_domaine_s_omo_1_n_ont_pas_pu_etre_reconnus_dans_les_pro', ['unmatchedCount' => $unmatchedCount]);
			}
		}

		protected static function omo1ImportRuleDomains(array $payload, array $ruleRecords)
		{
			$modules = isset($payload['modules']) && is_array($payload['modules']) ? $payload['modules'] : array();
			$rulesModule = isset($modules['rules']) && is_array($modules['rules']) ? $modules['rules'] : array();
			$domains = isset($rulesModule['domains']) && is_array($rulesModule['domains']) ? $rulesModule['domains'] : array();
			$domainsById = array();

			foreach ($domains as $domain) {
				if (!is_array($domain) || (int)($domain['sourceId'] ?? 0) <= 0) {
					continue;
				}
				$domainsById[(int)$domain['sourceId']] = $domain;
			}

			// Compatibilite avec les anciens exports qui ne contenaient que les regles.
			foreach ($ruleRecords as $record) {
				$sourceId = (int)($record['sourceScopeId'] ?? 0);
				if ($sourceId <= 0 || isset($domainsById[$sourceId])) {
					continue;
				}

				$domainsById[$sourceId] = array(
					'sourceId' => $sourceId,
					'label' => $record['sourceScopeLabel'] ?? '',
					'description' => $record['sourceScopeDescription'] ?? '',
					'sourceRoleId' => $record['sourceScopeRoleId'] ?? 0,
					'sourceHolonId' => $record['sourceScopeHolonId'] ?? 0,
					'sourceParentScopeId' => $record['sourceParentScopeId'] ?? 0,
				);
			}

			return array_values($domainsById);
		}

		protected static function omo1ImportAuthorityMatchKey($value)
		{
			$value = html_entity_decode(strip_tags((string)$value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
			$value = preg_replace('/\s+/u', ' ', trim($value));
			return function_exists('mb_strtolower') ? mb_strtolower((string)$value, 'UTF-8') : strtolower((string)$value);
		}

		protected static function omo1ImportHolonUsesAuthorityDomains(\dbObject\Holon $holon)
		{
			foreach ($holon->getHolonEditorPropertyDefinitions() as $definition) {
				if (
					\dbObject\PropertyFormat::isListFormat((int)($definition['formatId'] ?? 0))
					&& \dbObject\Property::normalizeListItemType($definition['listItemType'] ?? null) === \dbObject\Property::LIST_ITEM_AUTHORITY
				) {
					return true;
				}
			}

			return false;
		}

		protected static function omo1ImportFindMatchingAuthority(\dbObject\Holon $holon, $label, $description)
		{
			$labelKey = self::omo1ImportAuthorityMatchKey($label);
			$descriptionKey = self::omo1ImportAuthorityMatchKey($description);
			$authorities = new \dbObject\ArrayAuthority();
			$authorities->loadForHolon((int)$holon->getId());

			foreach ($authorities as $authority) {
				if (!($authority instanceof \dbObject\Authority)) {
					continue;
				}
				if ($labelKey !== '' && self::omo1ImportAuthorityMatchKey($authority->get('label')) === $labelKey) {
					return $authority;
				}
				if ($descriptionKey !== '' && self::omo1ImportAuthorityMatchKey($authority->get('description')) === $descriptionKey) {
					return $authority;
				}
			}

			return null;
		}

		protected static function omo1ImportCreateAuthority(\dbObject\Holon $holon, array $record, $isLocal, array &$stats)
		{
			$sourceId = (int)($record['sourceId'] ?? 0);
			$label = self::omo1ImportLimitText($record['label'] ?? ($record['sourceScopeLabel'] ?? ''), 255);
			if ($label === '') {
				$label = 'Domaine OMO 1 #' . $sourceId;
			}
			$description = trim((string)($record['description'] ?? ($record['sourceScopeDescription'] ?? '')));
			$authority = new \dbObject\Authority();
			$authority->set('IDholon', (int)$holon->getId());
			$authority->set('IDauthority_parent', null);
			$authority->set('label', $label);
			$authority->set('description', $description !== '' ? $description : null);
			$authority->set('is_local', $isLocal);
			$authority->set('is_shell', false);
			self::omo1ImportSave($authority, self::uiMessage('copy.le_domaine_omo_1_n_a_pas_pu_etre_converti_en_autorite'));
			$stats['authorities'] += 1;

			return $authority;
		}

		protected static function omo1ImportAttachCreatedAuthorityParents(array $createdAuthoritiesBySourceId, array $authorityIdMap, $rootHolonId)
		{
			$manualParentCount = 0;
			$rootHolonId = (int)$rootHolonId;
			foreach ($createdAuthoritiesBySourceId as $createdEntry) {
				$authority = $createdEntry['authority'] ?? null;
				$entry = $createdEntry['entry'] ?? null;
				if (!($authority instanceof \dbObject\Authority) || !is_array($entry)) {
					continue;
				}
				$record = isset($entry['record']) && is_array($entry['record']) ? $entry['record'] : array();
				if (!empty($entry['isTemplate']) || (int)$authority->get('IDholon') === $rootHolonId) {
					continue;
				}

				$parentAuthorityId = 0;
				$sourceParentScopeId = (int)($record['sourceParentScopeId'] ?? 0);
				if ($sourceParentScopeId > 0 && isset($authorityIdMap[$sourceParentScopeId])) {
					$parentAuthorityId = (int)$authorityIdMap[$sourceParentScopeId];
				}
				if ($parentAuthorityId <= 0) {
					$holon = $entry['holon'] ?? null;
					$parentHolon = $holon instanceof \dbObject\Holon ? $holon->getAuthorityParentHolon() : null;
					if ($parentHolon instanceof \dbObject\Holon) {
						$parentAuthorities = new \dbObject\ArrayAuthority();
						$parentAuthorities->loadForHolon((int)$parentHolon->getId());
						if (count($parentAuthorities) === 1) {
							$parentAuthority = $parentAuthorities[0] ?? null;
							if ($parentAuthority instanceof \dbObject\Authority) {
								$parentAuthorityId = (int)$parentAuthority->getId();
							}
						}
					}
				}
				if ($parentAuthorityId > 0) {
					$authority->set('IDauthority_parent', $parentAuthorityId);
					self::omo1ImportSave($authority, self::uiMessage('copy.le_rattachement_parent_de_l_autorite_omo_1_n_a_pas_pu_etre_cree'));
					continue;
				}

				$description = trim((string)$authority->get('description'));
				$authority->set('description', \dbObject\Authority::IMPORT_NEEDS_PARENT_MARKER . ($description !== '' ? "\n\n" . $description : ''));
				self::omo1ImportSave($authority, self::uiMessage('copy.le_marquage_de_l_autorite_omo_1_a_rattacher_n_a_pas_pu_etre_enregistre'));
				$manualParentCount += 1;
			}

			return $manualParentCount;
		}

		protected static function omo1ImportBuildAuthorityIdsByHolon(\dbObject\Organization $organization, array $authorityIdMap)
		{
			$sourceIdsByAuthorityId = array();
			foreach ($authorityIdMap as $sourceId => $authorityId) {
				$sourceId = (int)$sourceId;
				$authorityId = (int)$authorityId;
				if ($sourceId <= 0 || $authorityId <= 0) {
					continue;
				}
				if (!isset($sourceIdsByAuthorityId[$authorityId])) {
					$sourceIdsByAuthorityId[$authorityId] = array();
				}
				$sourceIdsByAuthorityId[$authorityId][$sourceId] = $sourceId;
			}

			$authorityIdsByHolonId = array();
			foreach ($organization->getOrganizationHolonIds() as $holonId) {
				$authorities = new \dbObject\ArrayAuthority();
				$authorities->loadForHolon((int)$holonId);
				foreach ($authorities as $authority) {
					if (!($authority instanceof \dbObject\Authority)) {
						continue;
					}
					$authorityId = (int)$authority->getId();
					$templateAuthorityId = (int)$authority->get('IDauthority_template');
					$sourceIds = array();
					if (isset($sourceIdsByAuthorityId[$authorityId])) {
						$sourceIds += $sourceIdsByAuthorityId[$authorityId];
					}
					if ($templateAuthorityId > 0 && isset($sourceIdsByAuthorityId[$templateAuthorityId])) {
						$sourceIds += $sourceIdsByAuthorityId[$templateAuthorityId];
					}
					foreach ($sourceIds as $sourceId) {
						$authorityIdsByHolonId[(int)$holonId][(int)$sourceId] = $authorityId;
					}
				}
			}

			return $authorityIdsByHolonId;
		}

		protected static function omo1ImportAuthorities(\dbObject\Organization $organization, array $records, array $holonIdMap, array &$stats, array &$warnings, array $options = array())
		{
			$hasAppliedOrganizationModel = !empty($options['hasAppliedOrganizationModel']);
			if (!$hasAppliedOrganizationModel) {
				return array(
					'authorityIdMap' => array(),
					'authorityIdsByHolonId' => array(),
				);
			}

			$authorityIdMap = array();
			$createdAuthoritiesBySourceId = array();
			$entriesBySourceId = array();
			$rootHolon = $organization->getStructuralRootHolon();
			$rootHolonId = $rootHolon instanceof \dbObject\Holon ? (int)$rootHolon->getId() : 0;

			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}
				$sourceId = (int)($record['sourceId'] ?? 0);
				if ($sourceId <= 0 || isset($entriesBySourceId[$sourceId])) {
					continue;
				}
				$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
				$sourceRoleId = (int)($record['sourceRoleId'] ?? 0);
				$targetHolonId = $sourceHolonId > 0 && isset($holonIdMap[$sourceHolonId])
					? (int)$holonIdMap[$sourceHolonId]
					: (isset($holonIdMap[$sourceRoleId]) ? (int)$holonIdMap[$sourceRoleId] : 0);
				$targetHolon = new \dbObject\Holon();
				if ($targetHolonId <= 0 || !$targetHolon->load($targetHolonId)) {
					$warnings[] = self::uiMessage('copy.le_domaine_omo_1_sourceid_value', ['sourceId' => $sourceId, 'value' => self::formatLexiconText(' n’a pas pu être transforme car son holon est absent.', $organization->getLexicon())]);
					continue;
				}
				$entriesBySourceId[$sourceId] = array(
					'record' => $record,
					'holon' => $targetHolon,
					'isTemplate' => $rootHolonId > 0 && $targetHolon->isTemplateNode($rootHolonId),
				);
			}

			if ($hasAppliedOrganizationModel) {
				$textDomainCount = 0;
				$unmatchedTemplateDomainCount = 0;
				$templatesToSync = array();
				foreach ($entriesBySourceId as $sourceId => $entry) {
					$holon = $entry['holon'];
					if (!self::omo1ImportHolonUsesAuthorityDomains($holon)) {
						$textDomainCount += 1;
						continue;
					}
					$record = $entry['record'];
					$authority = self::omo1ImportFindMatchingAuthority(
						$holon,
						$record['label'] ?? ($record['sourceScopeLabel'] ?? ''),
						$record['description'] ?? ($record['sourceScopeDescription'] ?? '')
					);
					if ($authority instanceof \dbObject\Authority) {
						$authorityIdMap[$sourceId] = (int)$authority->getId();
						if (!empty($entry['isTemplate'])) {
							$templatesToSync[(int)$holon->getId()] = $holon;
						}
						continue;
					}
					if (!empty($entry['isTemplate'])) {
						$unmatchedTemplateDomainCount += 1;
						continue;
					}

					$authority = self::omo1ImportCreateAuthority($holon, $record, false, $stats);
					$createdAuthoritiesBySourceId[$sourceId] = array('authority' => $authority, 'entry' => $entry);
					$authorityIdMap[$sourceId] = (int)$authority->getId();
				}
				foreach ($templatesToSync as $template) {
					$organization->normalizeTemplateLocalAuthorities($template);
					$organization->syncTemplateAuthorityInstances($template);
				}
				$manualParentCount = self::omo1ImportAttachCreatedAuthorityParents(
					$createdAuthoritiesBySourceId,
					$authorityIdMap,
					$rootHolonId
				);
				if ($textDomainCount > 0) {
					$warnings[] = $textDomainCount . self::formatLexiconText(' domaine(s) OMO 1 correspondent à un format texte du modèle : leurs règles restent rattachées aux holons.', $organization->getLexicon());
				}
				if ($unmatchedTemplateDomainCount > 0) {
					$warnings[] = self::uiMessage('copy.unmatchedtemplatedomaincount_domaine_s_des_templates_omo_1_n_ont_pas_d', ['unmatchedTemplateDomainCount' => $unmatchedTemplateDomainCount]);
				}
				if ($manualParentCount > 0) {
					$warnings[] = self::uiMessage('copy.manualparentcount_autorite_s_omo_1_restent_sans_parent_et_sont_signale', ['manualParentCount' => $manualParentCount]);
				}
				return array(
					'authorityIdMap' => $authorityIdMap,
					'authorityIdsByHolonId' => self::omo1ImportBuildAuthorityIdsByHolon($organization, $authorityIdMap),
				);
			}

		}

		protected static function omo1ImportRules(\dbObject\Organization $organization, array $records, $actorUserId, array $userIdMap, array $holonIdMap, array $authorityIdMap, array $authorityIdsByHolonId, array &$stats, array &$warnings, $authorityConversionExpected = false)
		{
			$reviewStartDate = new \DateTimeImmutable('today');
			$importedRuleIndex = 0;
			foreach ($records as $record) {
				if (!is_array($record) || (int)($record['sourceId'] ?? 0) <= 0) {
					continue;
				}

				$sourceScopeRoleId = (int)($record['sourceScopeRoleId'] ?? 0);
				$sourceRoleId = $sourceScopeRoleId > 0
					? $sourceScopeRoleId
					: (int)($record['sourceRoleId'] ?? 0);
				$sourceHolonId = $sourceScopeRoleId > 0
					? (int)($record['sourceScopeHolonId'] ?? 0)
					: (int)($record['sourceHolonId'] ?? 0);
				$targetHolonId = $sourceHolonId > 0 && isset($holonIdMap[$sourceHolonId])
					? (int)$holonIdMap[$sourceHolonId]
					: (isset($holonIdMap[$sourceRoleId]) ? (int)$holonIdMap[$sourceRoleId] : 0);
				if ($targetHolonId <= 0) {
					$warnings[] = self::uiMessage('copy.la_regle_sourceid_value', ['sourceId' => (int)$record['sourceId'], 'value' => self::formatLexiconText(' n’a pas pu être rattachée à un holon importé.', $organization->getLexicon())]);
					continue;
				}

				$title = self::omo1ImportLimitText($record['title'] ?? '', 255);
				if ($title === '') {
					$title = self::uiMessage('copy.regle_omo_1_sourceid', ['sourceId' => (int)$record['sourceId']]);
				}
				$description = \dbObject\Rule::sanitizeContentHtml((string)($record['description'] ?? ''));
				if (trim(strip_tags($description)) === '') {
					$description = '<p>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</p>';
				}
				$intention = \dbObject\Rule::sanitizeContentHtml((string)($record['intention'] ?? ''));

				$sourceScopeId = (int)($record['sourceScopeId'] ?? 0);
				$targetAuthorityId = $sourceScopeId > 0 && isset($authorityIdsByHolonId[$targetHolonId][$sourceScopeId])
					? (int)$authorityIdsByHolonId[$targetHolonId][$sourceScopeId]
					: ($sourceScopeId > 0 && isset($authorityIdMap[$sourceScopeId]) ? (int)$authorityIdMap[$sourceScopeId] : 0);
				if ($authorityConversionExpected && $sourceScopeId > 0 && $targetAuthorityId <= 0) {
					$warnings[] = self::uiMessage('copy.la_regle_sourceid_conserve_un_rattachement_local_car_son_domaine_omo_1', ['sourceId' => (int)$record['sourceId']]);
				}

				$rule = new \dbObject\Rule();
				$rule->set('IDholon', $targetAuthorityId > 0 ? null : $targetHolonId);
				$rule->set('IDauthority', $targetAuthorityId > 0 ? $targetAuthorityId : null);
				$rule->set('title', $title);
				$rule->set('intention', $intention !== '' ? $intention : null);
				$rule->set('description', $description);
				$rule->set('scope', \dbObject\Rule::SCOPE_LOCAL);
				$reviewDate = $reviewStartDate->modify('+' . $importedRuleIndex . ' weeks');
				$rule->set('review_date', $reviewDate->format('Y-m-d'));
				$rule->set('expiration_date', $reviewDate->modify('+6 months')->format('Y-m-d'));

				$createdAt = self::omo1ImportDate($record['createdAt'] ?? null);
				$updatedAt = self::omo1ImportDate($record['updatedAt'] ?? null);
				$createdAt = $createdAt ?: $updatedAt ?: new \DateTimeImmutable();
				if ($createdAt) {
					$rule->set('created_at', $createdAt);
				}
				$sourceCreatorId = (int)($record['sourceCreatorId'] ?? 0);
				if ($sourceCreatorId > 0 && isset($userIdMap[$sourceCreatorId])) {
					$rule->set('IDuser_creation', (int)$userIdMap[$sourceCreatorId]);
				}
				$updatedAt = $updatedAt ?: $createdAt;
				if ($updatedAt) {
					$rule->set('updated_at', $updatedAt);
				}
				$sourceModifierId = (int)($record['sourceModifierId'] ?? 0);
				if ($sourceModifierId > 0 && isset($userIdMap[$sourceModifierId])) {
					$rule->set('IDuser_modification', (int)$userIdMap[$sourceModifierId]);
				}
				$rule->preserveImportedAuditMetadata();
				self::omo1ImportSave($rule, self::uiMessage('copy.une_regle_n_a_pas_pu_etre_importee'));
				$stats['rules'] += 1;
				$importedRuleIndex += 1;
			}
		}

		protected static function omo1ImportRoleAssignments(array $records, array $userIdMap, array $holonIdMap, array $pendingUserIds, array &$stats)
		{
			$focusMaximumLength = (int)(\dbObject\UserHolon::attributeLength()['focus'] ?? 250);
			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}
				$sourceUserId = (int)($record['sourceId'] ?? 0);
				$targetUserId = isset($userIdMap[$sourceUserId]) ? (int)$userIdMap[$sourceUserId] : 0;
				if ($targetUserId <= 0 || empty($record['roleAssignments']) || !is_array($record['roleAssignments'])) {
					continue;
				}
				$assignedUser = new \dbObject\User();
				$isCharacter = $assignedUser->load($targetUserId) && $assignedUser->isRoleplayCharacter();

				foreach ($record['roleAssignments'] as $assignment) {
					$sourceHolonId = (int)($assignment['sourceHolonId'] ?? 0);
					$targetHolonId = isset($holonIdMap[$sourceHolonId]) ? (int)$holonIdMap[$sourceHolonId] : 0;
					if ($targetHolonId <= 0) {
						continue;
					}

					$link = new \dbObject\UserHolon();
					if (!$link->load(array(array('IDuser', $targetUserId), array('IDholon', $targetHolonId)))) {
						$link->set('IDuser', $targetUserId);
						$link->set('IDholon', $targetHolonId);
					}
					$importedFocus = self::omo1ImportLimitText($assignment['focus'] ?? '', $focusMaximumLength);
					$currentFocus = trim((string)$link->get('focus'));
					if ($importedFocus !== '' && $currentFocus === '') {
						$link->set('focus', $importedFocus);
					} elseif ($importedFocus !== '' && $currentFocus !== $importedFocus) {
						$link->set(
							'focus',
							self::omo1ImportLimitText($currentFocus . ' ; ' . $importedFocus, $focusMaximumLength)
						);
					}
					$link->set('active', !isset($pendingUserIds[$targetUserId]));
					self::omo1ImportSave($link, self::uiMessage('copy.une_attribution_de_role_n_a_pas_pu_etre_creee'));

					$isContextAdmin = !$isCharacter && (!empty($assignment['isContextAdmin'])
						|| (isset($assignment['kind']) && $assignment['kind'] === 'role_owner'));
					if ($isContextAdmin && !$link->isHolonAdmin()) {
						$adminSaveResult = $link->setHolonAdmin(true);
						if (!is_array($adminSaveResult) || empty($adminSaveResult['status'])) {
							$message = is_array($adminSaveResult) ? trim((string)($adminSaveResult['text'] ?? '')) : '';
							throw new \RuntimeException(self::uiMessage('copy.le_statut_admin_de_contexte_n_a_pas_pu_etre_importe_value', ['value' => $message !== '' ? ': ' . $message : '.']));
						}
					}
					$stats['roleAssignments'] += 1;
				}
			}
		}

		protected static function omo1ImportDocuments(\dbObject\Organization $organization, array $records, $actorUserId, array $userIdMap, array $holonIdMap, array &$documentIdMap, array &$documentProjectSourceMap, array &$documentParentSourceMap, array &$stats, array &$warnings)
		{
			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}
				$sourceId = (int)($record['sourceId'] ?? 0);
				if ($sourceId <= 0) {
					continue;
				}
				$title = self::omo1ImportLimitText($record['title'] ?? '', 100);
				if ($title === '') {
					$title = 'Document OMO 1 #' . $sourceId;
				}
				$sourceUserId = (int)($record['sourceUserId'] ?? 0);
				$targetUserId = isset($userIdMap[$sourceUserId]) ? (int)$userIdMap[$sourceUserId] : (int)$actorUserId;
				$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
				$sourceProjectIds = isset($record['sourceProjectIds']) && is_array($record['sourceProjectIds'])
					? array_values(array_unique(array_filter(array_map('intval', $record['sourceProjectIds']))))
					: array();
				$sourceProjectId = (int)($sourceProjectIds[0] ?? ($record['sourceProjectId'] ?? 0));
				$targetHolonId = $sourceProjectId > 0
					? null
					: (isset($holonIdMap[$sourceHolonId]) ? (int)$holonIdMap[$sourceHolonId] : null);
				$content = (string)($record['content'] ?? '');
				$legacyFilePath = trim((string)($record['legacyFilePath'] ?? ''));
				$fileReference = is_array($record['fileReference'] ?? null) ? $record['fileReference'] : null;
				$isLegacyUploadedFile = $fileReference === null && (!empty($record['fileTransferRequired']) || $legacyFilePath !== '');
				$description = trim((string)($record['description'] ?? ''));
				$legacyFilename = self::omo1ImportLimitText($record['filename'] ?? '', 255);
				if ($legacyFilename === '' && $legacyFilePath !== '') {
					$legacyFilename = self::omo1ImportLimitText(basename($legacyFilePath), 255);
				}
				if ($isLegacyUploadedFile) {
					$description .= (self::uiMessage('copy.value_fichier_omo_1_a_transferer_manuellement_value_2', ['value' => $description !== '' ? "\n\n" : '', 'value_2' => $legacyFilePath !== '' ? ' : ' . $legacyFilePath : '.']));
					$warnings[] = 'Les fichiers joints OMO 1 ne sont pas copies automatiquement.';
				}

				$documentType = trim((string)($record['documentType'] ?? ''));
				$allowedDocumentTypes = array(
					\dbObject\Document::TYPE_HTML,
					\dbObject\Document::TYPE_EXTERNAL_LINK,
					\dbObject\Document::TYPE_FOLDER,
				);
				if ($fileReference !== null) {
					$allowedDocumentTypes = array_merge($allowedDocumentTypes, [
						\dbObject\Document::TYPE_UPLOADED_FILE, \dbObject\Document::TYPE_NEXTCLOUD_FOLDER,
						\dbObject\Document::TYPE_ETHERPAD, \dbObject\Document::TYPE_ETHERCALC,
						\dbObject\Document::TYPE_COLLABORA_DOCUMENT, \dbObject\Document::TYPE_COLLABORA_SPREADSHEET,
						\dbObject\Document::TYPE_COLLABORA_PRESENTATION, \dbObject\Document::TYPE_COLLABORA_DRAWING,
						\dbObject\Document::TYPE_WHITEBOARD,
					]);
				}
				if (!in_array($documentType, $allowedDocumentTypes, true)) {
					$documentType = $isLegacyUploadedFile
						? \dbObject\Document::TYPE_UPLOADED_FILE
						: (trim((string)($record['externalUrl'] ?? '')) !== '' ? \dbObject\Document::TYPE_EXTERNAL_LINK : \dbObject\Document::TYPE_HTML);
				}
				$document = new \dbObject\Document();
				$document->set('title', $title);
				$document->set('description', $description !== '' ? $description : null);
				$document->set('content', $content !== '' ? $content : null);
				$document->set('documenttype', $documentType);
				if ($fileReference !== null) {
					foreach (['storedfilepath', 'storedfilename', 'storedfilemime', 'storedfilesize', 'nextcloudfolderpath', 'nextcloudfolderfileid', 'etherpadpadid', 'ethercalcroomid', 'spacedeckspaceid'] as $field) {
						$value = $fileReference[$field] ?? null;
						$document->set($field, $field === 'storedfilesize' ? max(0, (int)$value) : (self::omo1ImportLimitText($value ?? '', \dbObject\Document::attributeLength()[$field]) ?: null));
					}
					$warnings[] = 'Les références aux fichiers ont été restaurées sans leur contenu. Reconfigurez les serveurs de documents.';
				}
				$document->set('externalurl', $record['externalUrl'] ?? null);
				$document->set('keywords', self::omo1ImportLimitText($record['keywords'] ?? '', 250) ?: null);
				$document->set('is_template', !empty($record['isTemplate']) ? 1 : 0);
				$document->set('openinnewwindow', !empty($record['openInNewWindow']) ? 1 : 0);
				$document->set('project_visible_in_holon', !empty($record['projectVisibleInHolon']) ? 1 : 0);
				if ($isLegacyUploadedFile && $legacyFilename !== '') {
					$document->set('storedfilename', $legacyFilename);
				}
				$document->set('IDorganization', (int)$organization->getId());
				$document->set('IDholon', $targetHolonId);
				$document->set('IDuser', $targetUserId);
				$document->set('IDusercreation', $targetUserId);
				$createdAt = self::omo1ImportDate($record['createdAt'] ?? null);
				if ($createdAt) {
					$document->set('datecreation', $createdAt);
				}
				$updatedAt = self::omo1ImportDate($record['updatedAt'] ?? null);
				if ($updatedAt) {
					$document->set('datemodification', $updatedAt);
				}
				$document->set('active', !array_key_exists('active', $record) || (bool)$record['active']);
				self::omo1ImportSave($document, self::uiMessage('copy.un_document_n_a_pas_pu_etre_cree'));
				self::omo1ImportSaveDocumentVisibilityRules($document, $record, $holonIdMap, $warnings);
				$documentIdMap[$sourceId] = (int)$document->getId();
				$documentProjectSourceMap[$sourceId] = $sourceProjectIds !== array() ? $sourceProjectIds : array($sourceProjectId);
				$documentParentSourceMap[$sourceId] = (int)($record['sourceParentDocumentId'] ?? 0);
				$stats['documents'] += 1;
			}
		}

		protected static function omo1ImportProjects(\dbObject\Organization $organization, array $records, $actorUserId, array $userIdMap, array $holonIdMap, array $documentIdMap, array $documentProjectSourceMap, array &$projectIdMap, array &$stats)
		{
			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}
				$sourceId = (int)($record['sourceId'] ?? 0);
				if ($sourceId <= 0) {
					continue;
				}
				$sourceUserId = (int)($record['sourceUserId'] ?? 0);
				$targetUserId = isset($userIdMap[$sourceUserId]) ? (int)$userIdMap[$sourceUserId] : (int)$actorUserId;
				$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
				$targetHolonId = isset($holonIdMap[$sourceHolonId]) ? (int)$holonIdMap[$sourceHolonId] : null;
				$title = self::omo1ImportLimitText($record['title'] ?? '', 255);
				$project = new \dbObject\Project();
				$project->set('IDorganization', (int)$organization->getId());
				$project->set('IDholon', $targetHolonId);
				$project->set('IDuser', $targetUserId);
				$sourceCreatorUserId = (int)($record['sourceCreatorUserId'] ?? 0);
				$project->set('IDusercreation', $userIdMap[$sourceCreatorUserId] ?? (int)$actorUserId);
				$project->set('visibility_type', \dbObject\ObjectVisibility::normalizeVisibilityType($record['visibilityType'] ?? null));
				$sourceProposerUserId = (int)($record['sourceProposerUserId'] ?? 0);
				$project->set('IDuser_proposed', isset($userIdMap[$sourceProposerUserId]) ? (int)$userIdMap[$sourceProposerUserId] : null);
				$project->set('title', $title !== '' ? $title : 'Projet OMO 1 #' . $sourceId);
				$project->set('description', $record['description'] ?? null);
				$projectStatus = array_key_exists('legacyStatusId', $record)
					? self::omo1ImportProjectStatus($record['legacyStatusId'])
					: \dbObject\Project::normalizeStatus($record['status'] ?? \dbObject\Project::STATUS_SOMEDAY);
				$project->set('status', $projectStatus);
				$project->set('planned_start_date', self::omo1ImportDate($record['plannedStartAt'] ?? null));
				$project->set('planned_end_date', self::omo1ImportDate($record['plannedEndAt'] ?? null));
				$project->set('priority', \dbObject\Project::normalizeLevel($record['priority'] ?? null));
				$project->set('importance', \dbObject\Project::normalizeLevel($record['importance'] ?? null));
				$project->set('calculated_importance', (float)($record['calculatedImportance'] ?? 0));
				$project->set('capture_mode', \dbObject\Project::normalizeCaptureMode($record['captureMode'] ?? null));
				$project->set('project_size', \dbObject\Project::normalizeSize($record['projectSize'] ?? \dbObject\Project::SIZE_M));
				$project->set('project_kind', \dbObject\Project::KIND_STANDARD);
				$project->set('proposal_status', trim((string)($record['proposalStatus'] ?? '')) ?: \dbObject\Project::PROPOSAL_NONE);
				$project->set('proposed_at', self::omo1ImportDate($record['proposedAt'] ?? null));
				$project->set('proposal_decided_at', self::omo1ImportDate($record['proposalDecidedAt'] ?? null));
				$createdAt = self::omo1ImportDate($record['createdAt'] ?? null);
				if ($createdAt) {
					$project->set('created_at', $createdAt);
				}
				$projectIsActive = array_key_exists('active', $record)
					? (bool)$record['active']
					: true;
				$project->set('active', $projectIsActive);
				$statusAt = self::omo1ImportDate($record['statusAt'] ?? null);
				if ($projectStatus === \dbObject\Project::STATUS_BLOCKED) {
					$blockedReason = self::omo1ImportLimitText($record['blockedReason'] ?? '', 4000);
					$project->set(
						'blocked_reason',
						$blockedReason !== ''
							? $blockedReason
							: 'Projet importé d’OMO 1 avec le statut bloque.'
					);
					$project->set(
						'blocked_until',
						self::omo1ImportDate($record['blockedUntil'] ?? null)
							?: $statusAt
							?: self::omo1ImportDate($record['plannedEndAt'] ?? null)
							?: $createdAt
							?: new \DateTimeImmutable('today', new \DateTimeZone('Europe/Zurich'))
					);
					$project->set('blocked_auto_reactivate', !empty($record['blockedAutoReactivate']) ? 1 : 0);
					$project->set('blocked_reactivate_status', trim((string)($record['blockedReactivateStatus'] ?? '')) ?: null);
				}
				$closedAt = self::omo1ImportDate($record['closedAt'] ?? null);
				if (!$closedAt && $projectStatus === \dbObject\Project::STATUS_DONE) {
					$closedAt = $statusAt;
				}
				if ($closedAt) {
					$project->set('closed_at', $closedAt);
				}
				$archivedAt = self::omo1ImportDate($record['archivedAt'] ?? null);
				if (!$archivedAt && !$projectIsActive) {
					$archivedAt = $statusAt;
				}
				if ($archivedAt) {
					$project->set('archived_at', $archivedAt);
				}
				self::omo1ImportSave($project, self::uiMessage('copy.un_projet_n_a_pas_pu_etre_cree'));
				$projectIdMap[$sourceId] = (int)$project->getId();
				$stats['projects'] += 1;
			}

			foreach ($records as $record) {
				$sourceId = (int)($record['sourceId'] ?? 0);
				$targetProjectId = isset($projectIdMap[$sourceId]) ? (int)$projectIdMap[$sourceId] : 0;
				if ($targetProjectId <= 0) {
					continue;
				}
				$project = new \dbObject\Project();
				if (!$project->load($targetProjectId)) {
					continue;
				}
				$sourceParentId = (int)($record['sourceParentProjectId'] ?? 0);
				$project->set('IDproject_parent', isset($projectIdMap[$sourceParentId]) ? (int)$projectIdMap[$sourceParentId] : null);
				$sourceJournalDocumentId = (int)($record['sourceJournalDocumentId'] ?? 0);
				$project->set('IDdocument_journal', isset($documentIdMap[$sourceJournalDocumentId]) ? (int)$documentIdMap[$sourceJournalDocumentId] : null);
				self::omo1ImportSave($project, self::uiMessage('copy.la_hierarchie_des_projets_n_a_pas_pu_etre_recreee'));
			}

		}

		protected static function omo1ImportProjectUsers(array $records, array $projectIdMap, array $userIdMap)
		{
			foreach ($records as $record) {
				$targetProjectId = (int)($projectIdMap[(int)($record['sourceId'] ?? 0)] ?? 0);
				if ($targetProjectId <= 0 || !isset($record['teamMembers']) || !is_array($record['teamMembers'])) {
					continue;
				}
				foreach ($record['teamMembers'] as $memberRecord) {
					if (!is_array($memberRecord)) {
						continue;
					}
					$sourceUserId = (int)($memberRecord['sourceUserId'] ?? 0);
					$targetUserId = (int)($userIdMap[$sourceUserId] ?? 0);
					if ($targetUserId <= 0) {
						continue;
					}
					$member = new \dbObject\ProjectUser();
					if (!$member->load(array(array('IDproject', $targetProjectId), array('IDuser', $targetUserId)))) {
						$member->set('IDproject', $targetProjectId);
						$member->set('IDuser', $targetUserId);
					}
					$createdAt = self::omo1ImportDate($memberRecord['createdAt'] ?? null);
					if ($createdAt) {
						$member->set('datecreation', $createdAt);
					}
					$member->set('active', !array_key_exists('active', $memberRecord) || (bool)$memberRecord['active']);
					self::omo1ImportSave($member, self::uiMessage('copy.un_membre_de_projet_n_a_pas_pu_etre_importe'));
				}
			}
		}

		protected static function omo1ImportProjectFollowers(array $records, array $projectIdMap, array $userIdMap, array &$stats, array &$warnings)
		{
			$skippedSourceUserIds = array();
			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}
				$sourceProjectId = (int)($record['sourceId'] ?? 0);
				$targetProjectId = isset($projectIdMap[$sourceProjectId]) ? (int)$projectIdMap[$sourceProjectId] : 0;
				if ($sourceProjectId <= 0 || $targetProjectId <= 0 || empty($record['followerSourceUserIds']) || !is_array($record['followerSourceUserIds'])) {
					continue;
				}

				$processedSourceUserIds = array();
				foreach ($record['followerSourceUserIds'] as $sourceUserId) {
					$sourceUserId = (int)$sourceUserId;
					if ($sourceUserId <= 0 || isset($processedSourceUserIds[$sourceUserId])) {
						continue;
					}
					$processedSourceUserIds[$sourceUserId] = true;
					if (!isset($userIdMap[$sourceUserId])) {
						$skippedSourceUserIds[$sourceUserId] = true;
						continue;
					}
					$targetUserId = (int)$userIdMap[$sourceUserId];
					if ($targetUserId <= 0) {
						continue;
					}

					$follower = new \dbObject\ProjectFollower();
					if (!$follower->load(array(array('IDproject', $targetProjectId), array('IDuser', $targetUserId)))) {
						$follower->set('IDproject', $targetProjectId);
						$follower->set('IDuser', $targetUserId);
					}
					$follower->set('active', true);
					self::omo1ImportSave($follower, self::uiMessage('copy.un_suivi_de_projet_n_a_pas_pu_etre_importe'));
					$stats['projectFollowers'] += 1;
				}
			}
			if (count($skippedSourceUserIds) > 0) {
				$warnings[] = self::uiMessage('copy.le_suivi_de_skippedsourceuserids_membre_s_n_a_pas_pu_etre_importe_car_', ['skippedSourceUserIds' => count($skippedSourceUserIds)]);
			}
		}

		protected static function omo1ImportPrepareTaskParent(\dbObject\Project $task, $parentProjectId, $sourceTaskId, array &$warnings)
		{
			$parentProjectId = (int)$parentProjectId;
			if ($parentProjectId <= 0) {
				$task->set('IDproject_parent', null);
				return;
			}

			$parent = new \dbObject\Project();
			if (!$parent->load($parentProjectId)) {
				$task->set('IDproject_parent', null);
				$warnings[] = self::uiMessage('copy.la_tache_omo_1_sourcetaskid_a_ete_importee_sans_parent_car_son_projet_', ['sourceTaskId' => (int)$sourceTaskId]);
				return;
			}
			$parentStatus = \dbObject\Project::normalizeStatus($parent->get('status'));
			if (!$parent->get('active')) {
				$task->set('active', false);
			}
			if ($parentStatus === \dbObject\Project::STATUS_DONE) {
				$task->set('status', \dbObject\Project::STATUS_DONE);
			}

			$parentEndDate = $parent->get('planned_end_date');
			$status = \dbObject\Project::normalizeStatus($task->get('status'));
			if ($parentEndDate instanceof \DateTimeInterface) {
				if ($status === \dbObject\Project::STATUS_SOMEDAY) {
					$task->set('IDproject_parent', null);
					$warnings[] = self::uiMessage('copy.la_tache_omo_1_sourcetaskid_au_statut_someday_a_ete_importee_sans_pare', ['sourceTaskId' => (int)$sourceTaskId]);
					return;
				}

				$taskEndDate = $task->get('planned_end_date');
				if ($taskEndDate instanceof \DateTimeInterface && $taskEndDate > $parentEndDate) {
					$task->set('planned_end_date', $parentEndDate->format('Y-m-d'));
					$warnings[] = self::uiMessage('copy.la_date_de_fin_de_la_tache_omo_1_sourcetaskid_a_ete_ramenee_a_celle_de', ['sourceTaskId' => (int)$sourceTaskId]);
				}
			}

			$task->set('IDproject_parent', $parentProjectId);
		}

		protected static function omo1ImportTasks(\dbObject\Organization $organization, array $records, $actorUserId, array $userIdMap, array $holonIdMap, array $projectIdMap, array &$taskIdMap, array &$stats, array &$warnings)
		{
			$sourceTaskIds = array();
			foreach ($records as $record) {
				$sourceTaskId = is_array($record) ? (int)($record['sourceId'] ?? 0) : 0;
				if ($sourceTaskId > 0) {
					$sourceTaskIds[$sourceTaskId] = true;
				}
			}

			$discardedTaskIds = array();
			do {
				$discardedCountBefore = count($discardedTaskIds);
				foreach ($records as $record) {
					if (!is_array($record)) {
						continue;
					}
					$sourceTaskId = (int)($record['sourceId'] ?? 0);
					$sourceParentId = (int)($record['sourceParentProjectId'] ?? ($record['sourceProjectId'] ?? 0));
					if ($sourceTaskId <= 0 || $sourceParentId <= 0 || isset($discardedTaskIds[$sourceTaskId])) {
						continue;
					}
					if (isset($projectIdMap[$sourceParentId])) {
						continue;
					}
					if (isset($sourceTaskIds[$sourceParentId]) && !isset($discardedTaskIds[$sourceParentId])) {
						continue;
					}

					$discardedTaskIds[$sourceTaskId] = true;
				}
			} while (count($discardedTaskIds) > $discardedCountBefore);

			foreach ($records as $record) {
				if (!is_array($record) || (int)($record['sourceId'] ?? 0) <= 0) {
					continue;
				}
				if (isset($discardedTaskIds[(int)$record['sourceId']])) {
					$warnings[] = self::uiMessage('copy.la_tache_omo_1_sourceid_etait_rattachee_a_un_projet_inaccessible_et_n_', ['sourceId' => (int)$record['sourceId']]);
					continue;
				}
				$sourceUserId = (int)($record['sourceUserId'] ?? 0);
				$targetUserId = isset($userIdMap[$sourceUserId]) ? (int)$userIdMap[$sourceUserId] : (int)$actorUserId;
				$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
				$targetHolonId = isset($holonIdMap[$sourceHolonId]) ? (int)$holonIdMap[$sourceHolonId] : null;
				$sourceProjectId = (int)($record['sourceParentProjectId'] ?? ($record['sourceProjectId'] ?? 0));
				$title = self::omo1ImportLimitText($record['title'] ?? '', 255);
				$completedAt = $record['completedAt'] ?? null;
				if (!self::omo1ImportDate($completedAt) && !empty($record['checks']) && is_array($record['checks'])) {
					foreach ($record['checks'] as $check) {
						if (is_array($check) && self::omo1ImportDate($check['checkedAt'] ?? null)) {
							$completedAt = $check['checkedAt'];
							break;
						}
					}
				}
				$task = new \dbObject\Project();
				$task->set('IDorganization', (int)$organization->getId());
				$task->set('IDholon', $targetHolonId);
				$task->set('IDuser', $targetUserId);
				$sourceProposerUserId = (int)($record['sourceProposerUserId'] ?? 0);
				$task->set('IDuser_proposed', isset($userIdMap[$sourceProposerUserId]) ? (int)$userIdMap[$sourceProposerUserId] : null);
				$sourceCreatorUserId = (int)($record['sourceCreatorUserId'] ?? 0);
				$task->set('IDusercreation', $userIdMap[$sourceCreatorUserId] ?? (int)$actorUserId);
				$task->set('visibility_type', \dbObject\ObjectVisibility::normalizeVisibilityType($record['visibilityType'] ?? null));
				$task->set('title', $title !== '' ? $title : 'Tâche OMO 1 #' . (int)$record['sourceId']);
				$task->set('description', $record['description'] ?? null);
				$task->set('status', array_key_exists('status', $record)
					? \dbObject\Project::normalizeStatus($record['status'])
					: self::omo1ImportProjectStatus(0, $completedAt, $record['deletedAt'] ?? null));
				$task->set('planned_start_date', self::omo1ImportDate($record['plannedStartAt'] ?? null));
				$task->set('planned_end_date', self::omo1ImportDate($record['plannedEndAt'] ?? null));
				$task->set('priority', \dbObject\Project::normalizeLevel($record['priority'] ?? null));
				$task->set('importance', \dbObject\Project::normalizeLevel($record['importance'] ?? null));
				$task->set('calculated_importance', (float)($record['calculatedImportance'] ?? 0));
				$task->set('capture_mode', \dbObject\Project::normalizeCaptureMode($record['captureMode'] ?? null));
				$task->set('project_size', \dbObject\Project::normalizeSize($record['projectSize'] ?? \dbObject\Project::SIZE_S));
				$task->set('project_kind', \dbObject\Project::KIND_STANDARD);
				$task->set('proposal_status', trim((string)($record['proposalStatus'] ?? '')) ?: \dbObject\Project::PROPOSAL_NONE);
				$task->set('proposed_at', self::omo1ImportDate($record['proposedAt'] ?? null));
				$task->set('proposal_decided_at', self::omo1ImportDate($record['proposalDecidedAt'] ?? null));
				$createdAt = self::omo1ImportDate($record['createdAt'] ?? null);
				if ($createdAt) {
					$task->set('created_at', $createdAt);
				}
				$task->set('active', array_key_exists('active', $record) ? (bool)$record['active'] : true);
				if (\dbObject\Project::normalizeStatus($task->get('status')) === \dbObject\Project::STATUS_BLOCKED) {
					$blockedReason = self::omo1ImportLimitText($record['blockedReason'] ?? '', 4000);
					$task->set('blocked_reason', $blockedReason !== '' ? $blockedReason : 'Tâche importée avec le statut bloque.');
					$task->set('blocked_until', self::omo1ImportDate($record['blockedUntil'] ?? null)
						?: $createdAt
						?: new \DateTimeImmutable('today', new \DateTimeZone('Europe/Zurich')));
					$task->set('blocked_auto_reactivate', !empty($record['blockedAutoReactivate']) ? 1 : 0);
					$task->set('blocked_reactivate_status', trim((string)($record['blockedReactivateStatus'] ?? '')) ?: null);
				}
				$closedAt = self::omo1ImportDate($record['closedAt'] ?? null);
				if ($closedAt) {
					$task->set('closed_at', $closedAt);
				}
				$archivedAt = self::omo1ImportDate($record['archivedAt'] ?? null);
				if ($archivedAt) {
					$task->set('archived_at', $archivedAt);
				}
				self::omo1ImportPrepareTaskParent(
					$task,
					isset($projectIdMap[$sourceProjectId]) ? (int)$projectIdMap[$sourceProjectId] : null,
					(int)$record['sourceId'],
					$warnings
				);
				self::omo1ImportSave($task, self::uiMessage('copy.la_tache_source_sourceid_n_a_pas_pu_etre_importee', ['sourceId' => (int)$record['sourceId']]));
				$taskIdMap[(int)$record['sourceId']] = (int)$task->getId();
				$stats['tasks'] += 1;
			}

			foreach ($records as $record) {
				$sourceId = (int)($record['sourceId'] ?? 0);
				if (isset($discardedTaskIds[$sourceId])) {
					continue;
				}
				$targetTaskId = isset($taskIdMap[$sourceId]) ? (int)$taskIdMap[$sourceId] : 0;
				$sourceParentId = (int)($record['sourceParentProjectId'] ?? ($record['sourceProjectId'] ?? 0));
				if ($targetTaskId <= 0 || $sourceParentId <= 0 || !isset($taskIdMap[$sourceParentId])) {
					continue;
				}
				$task = new \dbObject\Project();
				if (!$task->load($targetTaskId)) {
					continue;
				}
				self::omo1ImportPrepareTaskParent($task, (int)$taskIdMap[$sourceParentId], $sourceId, $warnings);
				self::omo1ImportSave($task, self::uiMessage('copy.la_hierarchie_des_sous_projets_n_a_pas_pu_etre_recreee'));
			}
		}

		protected static function omo1ImportLinkDocumentsToProjects(array $documentIdMap, array $documentProjectSourceMap, array $projectIdMap, array $taskIdMap)
		{
			foreach ($documentIdMap as $sourceDocumentId => $targetDocumentId) {
				$sourceProjectIds = $documentProjectSourceMap[$sourceDocumentId] ?? array();
				if (!is_array($sourceProjectIds)) {
					$sourceProjectIds = array($sourceProjectIds);
				}
				foreach (array_values(array_unique(array_filter(array_map('intval', $sourceProjectIds)))) as $sourceProjectId) {
					$targetProjectId = (int)($projectIdMap[$sourceProjectId] ?? ($taskIdMap[$sourceProjectId] ?? 0));
					if ($targetProjectId <= 0 || (int)$targetDocumentId <= 0) {
						continue;
					}
					$link = new \dbObject\ProjectDocument();
					if ($link->load([['IDproject', $targetProjectId], ['IDdocument', (int)$targetDocumentId]])) {
						continue;
					}
					$link->set('IDproject', $targetProjectId);
					$link->set('IDdocument', (int)$targetDocumentId);
					self::omo1ImportSave($link, self::uiMessage('copy.un_lien_projet_document_n_a_pas_pu_etre_cree'));
				}
			}
		}

		protected static function omo1ImportDocumentParents(array $documentIdMap, array $documentParentSourceMap)
		{
			foreach ($documentParentSourceMap as $sourceDocumentId => $sourceParentDocumentId) {
				$targetDocumentId = (int)($documentIdMap[(int)$sourceDocumentId] ?? 0);
				$targetParentDocumentId = (int)($documentIdMap[(int)$sourceParentDocumentId] ?? 0);
				if ($targetDocumentId <= 0 || $targetParentDocumentId <= 0 || $targetDocumentId === $targetParentDocumentId) {
					continue;
				}
				$document = new \dbObject\Document();
				if (!$document->load($targetDocumentId)) {
					continue;
				}
				$document->set('IDdocument_parent', $targetParentDocumentId);
				self::omo1ImportSave($document, self::uiMessage('copy.la_hierarchie_des_documents_n_a_pas_pu_etre_recreee'));
			}
		}

		protected static function omo1ImportActivityRecurrence(array $record)
		{
			$frequency = \dbObject\RecurrenceSchedule::normalizeFrequency($record['frequency'] ?? null);
			$schedule = \dbObject\RecurrenceSchedule::normalizeSchedule($frequency, $record['schedule'] ?? null);
			return array($frequency, $schedule);
		}

		protected static function omo1ImportActivities(\dbObject\Organization $organization, array $records, array $userIdMap, array $holonIdMap, array &$stats)
		{
			$positionsByHolonId = array();
			foreach ($records as $recordIndex => $record) {
				if (!is_array($record)) {
					continue;
				}
				$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
				$targetHolonId = isset($holonIdMap[$sourceHolonId]) ? (int)$holonIdMap[$sourceHolonId] : 0;
				if ($targetHolonId <= 0) {
					continue;
				}
				$recordActive = !array_key_exists('active', $record) || (bool)$record['active'];
				$items = isset($record['items']) && is_array($record['items']) ? $record['items'] : array();
				foreach ($items as $itemIndex => $itemRecord) {
					if (!is_array($itemRecord)) {
						continue;
					}
					$itemTitle = self::omo1ImportLimitText($itemRecord['title'] ?? '', 255);
					if ($itemTitle === '') {
						$itemTitle = self::uiMessage('copy.activite_omo_1_value', ['value' => (int)($itemRecord['sourceId'] ?? ($itemIndex + 1))]);
					}
					$itemActive = $recordActive && (!array_key_exists('active', $itemRecord) || (bool)$itemRecord['active']);
					$recurrenceData = isset($itemRecord['recurrence']) && is_array($itemRecord['recurrence']) ? $itemRecord['recurrence'] : array();
					list($frequency, $schedule) = self::omo1ImportActivityRecurrence($recurrenceData);
					if ($frequency === null || $schedule === null) {
						$stats['skippedActivities'] += 1;
						continue;
					}

					$positionsByHolonId[$targetHolonId] = (int)($positionsByHolonId[$targetHolonId] ?? 0) + 1;
					$activity = new \dbObject\ControlActivity();
					$activity->set('IDorganization', (int)$organization->getId());
					$activity->set('IDholon', $targetHolonId);
					$sourceResponsibleUserId = (int)($record['sourceResponsibleUserId'] ?? 0);
					$activity->set('IDuser_responsible', (int)($userIdMap[$sourceResponsibleUserId] ?? 0) ?: null);
					$activity->set('title', $itemTitle);
					$activity->set('description', $itemRecord['description'] ?? null);
					$activity->set('frequency', $frequency);
					$activity->set('schedule', $schedule);
					$activity->set('display_lead_value', max(0, (int)($recurrenceData['displayLeadValue'] ?? 0)));
					$activity->set('display_lead_unit', \dbObject\ControlActivity::normalizeDelayUnit($recurrenceData['displayLeadUnit'] ?? null));
					$activity->set('execution_duration_value', max(1, (int)($recurrenceData['executionDurationValue'] ?? 1)));
					$activity->set('execution_duration_unit', \dbObject\ControlActivity::normalizeDelayUnit($recurrenceData['executionDurationUnit'] ?? null));
					$activity->set('position', (int)($record['position'] ?? $positionsByHolonId[$targetHolonId]));
					$activity->set('active', $itemActive);
					$activity->set('archived_at', self::omo1ImportDate($record['archivedAt'] ?? null));
					$createdAt = self::omo1ImportDate($record['createdAt'] ?? null);
					if ($createdAt) {
						$activity->set('created_at', $createdAt);
					}
					$updatedAt = self::omo1ImportDate($record['updatedAt'] ?? null);
					if ($updatedAt) {
						$activity->set('updated_at', $updatedAt);
					}
					self::omo1ImportSave($activity, self::uiMessage('copy.une_activite_recurrente_n_a_pas_pu_etre_creee'));
					foreach ((array)($itemRecord['checks'] ?? array()) as $checkRecord) {
						if (!is_array($checkRecord)) {
							continue;
						}
						$sourceCheckUserId = (int)($checkRecord['sourceUserId'] ?? 0);
						$targetCheckUserId = (int)($userIdMap[$sourceCheckUserId] ?? 0);
						$scheduledFor = self::omo1ImportDate($checkRecord['scheduledFor'] ?? null);
						$checkedAt = self::omo1ImportDate($checkRecord['checkedAt'] ?? null);
						if ($targetCheckUserId <= 0 || !$scheduledFor || !$checkedAt) {
							continue;
						}
						$check = new \dbObject\ControlTaskCheck();
						$check->set('IDcontroltask', (int)$activity->getId());
						$check->set('IDuser', $targetCheckUserId);
						$check->set('scheduled_for', $scheduledFor);
						$check->set('checked_at', $checkedAt);
						$checkCreatedAt = self::omo1ImportDate($checkRecord['createdAt'] ?? null);
						if ($checkCreatedAt) {
							$check->set('created_at', $checkCreatedAt);
						}
						self::omo1ImportSave($check, self::uiMessage('copy.une_validation_de_tache_recurrente_n_a_pas_pu_etre_importee'));
					}
					$stats['activities'] += 1;
				}
			}
		}

		protected static function omo1ImportProcesses(\dbObject\Organization $organization, array $records, array $userIdMap, array $holonIdMap, array &$stats, array &$processImportMaps)
		{
			foreach ($records as $record) {
				if (!is_array($record) || (int)($record['sourceId'] ?? 0) <= 0) {
					continue;
				}
				$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
				$targetHolonId = (int)($holonIdMap[$sourceHolonId] ?? 0);
				if ($targetHolonId <= 0) {
					continue;
				}

				$rootProject = new \dbObject\Project();
				$rootProject->set('IDorganization', (int)$organization->getId());
				$rootProject->set('IDholon', $targetHolonId);
				$rootProject->set('IDuser', null);
				$rootProject->set('IDproject_parent', null);
				$rootProject->set('title', self::omo1ImportLimitText($record['title'] ?? '', 255) ?: ('Processus #' . (int)$record['sourceId']));
				$rootProject->set('description', $record['description'] ?? null);
				$rootProject->set('status', \dbObject\Project::STATUS_SOMEDAY);
				$rootProject->set('capture_mode', \dbObject\Project::CAPTURE_MULTIPLE_DOCUMENTS);
				$rootProject->set('project_size', \dbObject\Project::SIZE_M);
				$rootProject->set('project_kind', \dbObject\Project::KIND_CHECKLIST_TEMPLATE);
				$rootProject->set('IDproject_template', null);
				$rootProject->set('active', !array_key_exists('active', $record) || (bool)$record['active']);
				self::omo1ImportSave($rootProject, self::uiMessage('copy.le_projet_modele_d_un_processus_n_a_pas_pu_etre_cree'));

				$checklist = new \dbObject\Checklist();
				$checklist->set('IDorganization', (int)$organization->getId());
				$sourceResponsibleUserId = (int)($record['sourceResponsibleUserId'] ?? 0);
				$checklist->set('IDuser_responsible', (int)($userIdMap[$sourceResponsibleUserId] ?? 0) ?: null);
				$checklist->set('IDchecklist_previous', null);
				$checklist->set('IDproject_template_root', (int)$rootProject->getId());
				$checklist->set('IDdocument', null);
				$checklist->set('status', \dbObject\Checklist::normalizeStatus($record['status'] ?? \dbObject\Checklist::STATUS_DRAFT));
				$checklist->set('revision_note', self::omo1ImportLimitText($record['revisionNote'] ?? '', 4000) ?: null);
				$checklist->set('active', !array_key_exists('active', $record) || (bool)$record['active']);
				self::omo1ImportSave($checklist, self::uiMessage('copy.un_processus_n_a_pas_pu_etre_cree'));

				$triggerData = is_array($record['trigger'] ?? null) ? $record['trigger'] : array();
				$triggerType = \dbObject\ChecklistTrigger::normalizeTriggerType($triggerData['type'] ?? \dbObject\ChecklistTrigger::TYPE_CONTAINER);
				$frequency = $triggerType === \dbObject\ChecklistTrigger::TYPE_SCHEDULED
					? \dbObject\RecurrenceSchedule::normalizeFrequency($triggerData['frequency'] ?? null)
					: null;
				$schedule = $triggerType === \dbObject\ChecklistTrigger::TYPE_SCHEDULED
					? \dbObject\RecurrenceSchedule::normalizeSchedule($frequency, $triggerData['schedule'] ?? null)
					: null;
				if ($triggerType === \dbObject\ChecklistTrigger::TYPE_SCHEDULED && ($frequency === null || $schedule === null)) {
					$triggerType = \dbObject\ChecklistTrigger::TYPE_MANUAL;
					$frequency = null;
					$schedule = null;
				}
				$trigger = new \dbObject\ChecklistTrigger();
				$trigger->set('IDchecklist', (int)$checklist->getId());
				$trigger->set('stable_key', self::omo1ImportLimitText($triggerData['stableKey'] ?? 'primary', 64) ?: 'primary');
				$trigger->set('trigger_type', $triggerType);
				$trigger->set('frequency', $frequency);
				$trigger->set('schedule', $schedule);
				$trigger->set('overlap_policy', \dbObject\ChecklistTrigger::normalizeOverlapPolicy($triggerData['overlapPolicy'] ?? null));
				$trigger->set('enabled', $triggerType !== \dbObject\ChecklistTrigger::TYPE_CONTAINER && (!array_key_exists('enabled', $triggerData) || (bool)$triggerData['enabled']));
				$trigger->set('next_trigger_at', $triggerType === \dbObject\ChecklistTrigger::TYPE_SCHEDULED
					? \dbObject\RecurrenceSchedule::getNextOccurrence($frequency, $schedule, new \DateTimeImmutable())
					: null);
				self::omo1ImportSave($trigger, self::uiMessage('copy.le_declenchement_d_un_processus_n_a_pas_pu_etre_cree'));

				$itemIdMap = array();
				$projectIdMap = array((int)($record['sourceRootProjectId'] ?? 0) => (int)$rootProject->getId());
				$items = is_array($record['items'] ?? null) ? $record['items'] : array();
				foreach ($items as $itemIndex => $itemRecord) {
					if (!is_array($itemRecord) || (int)($itemRecord['sourceId'] ?? 0) <= 0) {
						continue;
					}
					$sourceItemId = (int)$itemRecord['sourceId'];
					$itemHolonId = (int)($holonIdMap[(int)($itemRecord['sourceHolonId'] ?? 0)] ?? $targetHolonId);
					if ($itemHolonId <= 0) {
						$itemHolonId = $targetHolonId;
					}
					$template = new \dbObject\Project();
					$template->set('IDorganization', (int)$organization->getId());
					$template->set('IDholon', $itemHolonId);
					$template->set('IDuser', null);
					$template->set('IDproject_parent', (int)$rootProject->getId());
					$template->set('title', self::omo1ImportLimitText($itemRecord['title'] ?? '', 255) ?: ('Étape #' . $sourceItemId));
					$template->set('description', $itemRecord['description'] ?? null);
					$template->set('status', \dbObject\Project::STATUS_SOMEDAY);
					$template->set('capture_mode', \dbObject\Project::CAPTURE_MULTIPLE_DOCUMENTS);
					$template->set('project_size', \dbObject\Project::SIZE_M);
					$template->set('project_kind', \dbObject\Project::KIND_CHECKLIST_TEMPLATE);
					$template->set('IDproject_template', null);
					$template->set('active', !array_key_exists('active', $itemRecord) || (bool)$itemRecord['active']);
					self::omo1ImportSave($template, self::uiMessage('copy.le_modele_d_une_etape_de_processus_n_a_pas_pu_etre_cree'));

					$activation = is_array($itemRecord['activation'] ?? null) ? $itemRecord['activation'] : array();
					$item = new \dbObject\ChecklistItem();
					$item->set('IDchecklist', (int)$checklist->getId());
					$item->set('IDproject_template', (int)$template->getId());
					$item->set('stable_key', self::omo1ImportLimitText($itemRecord['stableKey'] ?? ('item_' . $sourceItemId), 64) ?: ('item_' . $sourceItemId));
					$item->set('activation_type', \dbObject\ChecklistItem::normalizeActivationType($activation['type'] ?? null));
					$item->set('delay_value', (int)($activation['delayValue'] ?? 0));
					$item->set('delay_unit', \dbObject\ChecklistItem::normalizeDelayUnit($activation['delayUnit'] ?? null));
					$item->set('display_lead_value', max(0, (int)($activation['displayLeadValue'] ?? 0)));
					$item->set('display_lead_unit', \dbObject\ChecklistItem::normalizeDelayUnit($activation['displayLeadUnit'] ?? null));
					$item->set('execution_duration_value', max(0, (int)($activation['executionDurationValue'] ?? 0)));
					$item->set('execution_duration_unit', \dbObject\ChecklistItem::normalizeDelayUnit($activation['executionDurationUnit'] ?? null));
					$item->set('position', max(0, (int)($itemRecord['position'] ?? $itemIndex)));
					$item->set('active', !array_key_exists('active', $itemRecord) || (bool)$itemRecord['active']);
					self::omo1ImportSave($item, self::uiMessage('copy.une_etape_de_processus_n_a_pas_pu_etre_creee'));
					$itemIdMap[$sourceItemId] = (int)$item->getId();
					$projectIdMap[(int)($itemRecord['sourceProjectId'] ?? 0)] = (int)$template->getId();

					$recurrenceData = is_array($itemRecord['recurrence'] ?? null) ? $itemRecord['recurrence'] : null;
					if ($recurrenceData !== null) {
						$recurrenceFrequency = \dbObject\RecurrenceSchedule::normalizeFrequency($recurrenceData['frequency'] ?? null);
						$recurrenceSchedule = \dbObject\RecurrenceSchedule::normalizeSchedule($recurrenceFrequency, $recurrenceData['schedule'] ?? null);
						if ($recurrenceFrequency !== null && $recurrenceSchedule !== null) {
							$recurrence = new \dbObject\ChecklistItemRecurrence();
							$recurrence->set('IDchecklistitem', (int)$item->getId());
							$recurrence->set('frequency', $recurrenceFrequency);
							$recurrence->set('schedule', $recurrenceSchedule);
							$recurrence->set('display_lead_value', max(0, (int)($recurrenceData['displayLeadValue'] ?? 0)));
							$recurrence->set('display_lead_unit', \dbObject\ChecklistItem::normalizeDelayUnit($recurrenceData['displayLeadUnit'] ?? null));
							$recurrence->set('execution_duration_value', max(0, (int)($recurrenceData['executionDurationValue'] ?? 0)));
							$recurrence->set('execution_duration_unit', \dbObject\ChecklistItem::normalizeDelayUnit($recurrenceData['executionDurationUnit'] ?? null));
							$recurrence->set('enabled', 1);
							$nextOccurrence = \dbObject\RecurrenceSchedule::getNextOccurrence($recurrenceFrequency, $recurrenceSchedule, new \DateTimeImmutable());
							$recurrence->set('next_trigger_at', $nextOccurrence instanceof \DateTimeImmutable ? $recurrence->getDisplayTriggerAt($nextOccurrence) : null);
							self::omo1ImportSave($recurrence, self::uiMessage('copy.la_recurrence_d_une_activite_de_processus_n_a_pas_pu_etre_creee'));
						}
					}
				}

				foreach ($items as $itemRecord) {
					if (!is_array($itemRecord)) {
						continue;
					}
					$sourceItemId = (int)($itemRecord['sourceId'] ?? 0);
					$itemId = (int)($itemIdMap[$sourceItemId] ?? 0);
					if ($itemId <= 0) {
						continue;
					}
					$template = new \dbObject\Project();
					$sourceProjectId = (int)($itemRecord['sourceProjectId'] ?? 0);
					if ($template->load((int)($projectIdMap[$sourceProjectId] ?? 0))) {
						$sourceParentProjectId = (int)($itemRecord['sourceParentProjectId'] ?? 0);
						$template->set('IDproject_parent', (int)($projectIdMap[$sourceParentProjectId] ?? $rootProject->getId()));
						self::omo1ImportSave($template, self::uiMessage('copy.la_hierarchie_des_etapes_de_processus_n_a_pas_pu_etre_recreee'));
					}
					foreach ((array)($itemRecord['dependencies'] ?? array()) as $dependencyRecord) {
						if (!is_array($dependencyRecord)) {
							continue;
						}
						$requiredItemId = (int)($itemIdMap[(int)($dependencyRecord['sourceRequiredItemId'] ?? 0)] ?? 0);
						if ($requiredItemId <= 0 || $requiredItemId === $itemId) {
							continue;
						}
						$dependency = new \dbObject\ChecklistItemDependency();
						$dependency->set('IDchecklistitem', $itemId);
						$dependency->set('IDchecklistitem_required', $requiredItemId);
						$dependency->set('delay_value', max(0, (int)($dependencyRecord['delayValue'] ?? 0)));
						$dependency->set('delay_unit', \dbObject\ChecklistItem::normalizeDelayUnit($dependencyRecord['delayUnit'] ?? null));
						self::omo1ImportSave($dependency, self::uiMessage('copy.une_dependance_de_processus_n_a_pas_pu_etre_creee'));
					}
				}

				$stats['processes'] = (int)($stats['processes'] ?? 0) + 1;
				$stats['processItems'] = (int)($stats['processItems'] ?? 0) + count($itemIdMap);
				$processImportMaps[(int)$record['sourceId']] = array(
					'checklistId' => (int)$checklist->getId(),
					'triggerIds' => array((int)($triggerData['sourceId'] ?? 0) => (int)$trigger->getId()),
					'itemIds' => $itemIdMap,
				);
			}
		}

		protected static function omo1ImportProcessRuns(\dbObject\Organization $organization, array $records, array $processImportMaps, array $projectIdMap, array $taskIdMap, array $userIdMap, array $holonIdMap)
		{
			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}
				$processMap = $processImportMaps[(int)($record['sourceId'] ?? 0)] ?? null;
				if (!is_array($processMap) || empty($record['runs']) || !is_array($record['runs'])) {
					continue;
				}
				foreach ($record['runs'] as $runRecord) {
					if (!is_array($runRecord)) {
						continue;
					}
					$run = new \dbObject\ChecklistRun();
					$run->set('IDchecklist', (int)$processMap['checklistId']);
					$sourceTriggerId = (int)($runRecord['sourceTriggerId'] ?? 0);
					$run->set('IDchecklisttrigger', (int)($processMap['triggerIds'][$sourceTriggerId] ?? 0) ?: null);
					$run->set('IDorganization', (int)$organization->getId());
					$sourceHolonId = (int)($runRecord['sourceHolonId'] ?? 0);
					$run->set('IDholon', (int)($holonIdMap[$sourceHolonId] ?? 0) ?: null);
					$sourceRootProjectId = (int)($runRecord['sourceRootProjectId'] ?? 0);
					$run->set('IDproject_root', (int)($projectIdMap[$sourceRootProjectId] ?? ($taskIdMap[$sourceRootProjectId] ?? 0)) ?: null);
					$sourceCreatorUserId = (int)($runRecord['sourceCreatorUserId'] ?? 0);
					$run->set('IDuser_created', (int)($userIdMap[$sourceCreatorUserId] ?? 0) ?: null);
					$run->set('status', \dbObject\ChecklistRun::normalizeStatus($runRecord['status'] ?? null));
					$run->set('scheduled_for', self::omo1ImportDate($runRecord['scheduledFor'] ?? null));
					$createdAt = self::omo1ImportDate($runRecord['createdAt'] ?? null);
					if ($createdAt) {
						$run->set('created_at', $createdAt);
					}
					$completedAt = self::omo1ImportDate($runRecord['completedAt'] ?? null);
					if ($completedAt) {
						$run->set('completed_at', $completedAt);
					}
					self::omo1ImportSave($run, self::uiMessage('copy.une_execution_de_processus_n_a_pas_pu_etre_importee'));

					foreach ((array)($runRecord['items'] ?? array()) as $runItemRecord) {
						if (!is_array($runItemRecord)) {
							continue;
						}
						$sourceChecklistItemId = (int)($runItemRecord['sourceChecklistItemId'] ?? 0);
						$targetChecklistItemId = (int)($processMap['itemIds'][$sourceChecklistItemId] ?? 0);
						if ($targetChecklistItemId <= 0) {
							continue;
						}
						$runItem = new \dbObject\ChecklistRunItem();
						$runItem->set('IDchecklistrun', (int)$run->getId());
						$runItem->set('IDchecklistitem', $targetChecklistItemId);
						$sourceProjectId = (int)($runItemRecord['sourceProjectId'] ?? 0);
						$runItem->set('IDproject', (int)($projectIdMap[$sourceProjectId] ?? ($taskIdMap[$sourceProjectId] ?? 0)) ?: null);
						$runItem->set('state', \dbObject\ChecklistRunItem::normalizeState($runItemRecord['state'] ?? null));
						$runItem->set('activation_at', self::omo1ImportDate($runItemRecord['activationAt'] ?? null));
						foreach (array('createdAt' => 'created_at', 'activatedAt' => 'activated_at', 'completedAt' => 'completed_at') as $sourceField => $targetField) {
							$date = self::omo1ImportDate($runItemRecord[$sourceField] ?? null);
							if ($date) {
								$runItem->set($targetField, $date);
							}
						}
						self::omo1ImportSave($runItem, self::uiMessage('copy.une_etape_d_execution_de_processus_n_a_pas_pu_etre_importee'));
					}
				}
			}
		}

		protected static function omo1ImportIndicatorRecurrence(array $record)
		{
			if (array_key_exists('measurementFrequency', $record)) {
				$frequency = \dbObject\StatIndicator::normalizeMeasurementFrequency($record['measurementFrequency']);
				return [$frequency, \dbObject\StatIndicator::normalizeMeasurementSchedule($frequency, $record['measurementSchedule'] ?? null)];
			}
			$legacyRecurrence = isset($record['legacyRecurrence']) && is_array($record['legacyRecurrence'])
				? $record['legacyRecurrence']
				: array();
			$legacyRecurrenceId = (int)($legacyRecurrence['id'] ?? ($record['legacyRecurrenceId'] ?? 0));
			$frequencyMap = array(
				1 => \dbObject\StatIndicator::FREQUENCY_WEEKLY,
				2 => \dbObject\StatIndicator::FREQUENCY_MONTHLY,
				3 => \dbObject\StatIndicator::FREQUENCY_QUARTERLY,
				4 => \dbObject\StatIndicator::FREQUENCY_SEMIANNUAL,
				5 => \dbObject\StatIndicator::FREQUENCY_DAILY,
				6 => \dbObject\StatIndicator::FREQUENCY_YEARLY,
			);
			$frequency = $frequencyMap[$legacyRecurrenceId] ?? null;
			if ($frequency === null) {
				$legacyLabel = mb_strtolower(trim((string)($legacyRecurrence['label'] ?? '')), 'UTF-8');
				$labelMap = array(
					'quotidiennement' => \dbObject\StatIndicator::FREQUENCY_DAILY,
					'hebdomadaire' => \dbObject\StatIndicator::FREQUENCY_WEEKLY,
					'mensuel' => \dbObject\StatIndicator::FREQUENCY_MONTHLY,
					'trimestriel' => \dbObject\StatIndicator::FREQUENCY_QUARTERLY,
					'semestriel' => \dbObject\StatIndicator::FREQUENCY_SEMIANNUAL,
					'annuel' => \dbObject\StatIndicator::FREQUENCY_YEARLY,
				);
				$frequency = $labelMap[$legacyLabel] ?? null;
			}

			$legacyTrigger = $record['legacyTrigger'] ?? null;
			if ($legacyTrigger === null && array_key_exists('trigger', $legacyRecurrence)) {
				$legacyTrigger = $legacyRecurrence['trigger'];
			}
			$schedule = \dbObject\StatIndicator::normalizeMeasurementSchedule($frequency, $legacyTrigger);

			return array($frequency, $schedule);
		}

		protected static function omo1ImportIndicators(\dbObject\Organization $organization, array $records, $actorUserId, array $userIdMap, array $holonIdMap, array &$stats, array &$indicatorIdMap = [])
		{
			foreach ($records as $record) {
				if (!is_array($record) || (int)($record['sourceId'] ?? 0) <= 0) {
					continue;
				}
				$sourceUserId = (int)($record['sourceUserId'] ?? 0);
				$targetUserId = isset($userIdMap[$sourceUserId]) ? (int)$userIdMap[$sourceUserId] : (int)$actorUserId;
				$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
				$targetHolonId = isset($holonIdMap[$sourceHolonId]) ? (int)$holonIdMap[$sourceHolonId] : null;
				$name = self::omo1ImportLimitText($record['name'] ?? '', 190);
				if ($name === '') {
					$name = self::omo1ImportLimitText(strip_tags((string)($record['description'] ?? '')), 190);
				}
				$indicator = new \dbObject\StatIndicator();
				$indicator->set('IDorganization', (int)$organization->getId());
				$indicator->set('IDholon', $targetHolonId);
				$indicator->set('IDuser', $targetUserId);
				$indicator->set('name', $name !== '' ? $name : 'Indicateur OMO 1 #' . (int)$record['sourceId']);
				$indicator->set('description', $record['description'] ?? null);
				$indicator->set('reference_type', \dbObject\StatIndicator::REFERENCE_NONE);
				foreach (['sourceUrl' => 'source_url', 'referenceType' => 'reference_type', 'referenceScale' => 'reference_scale', 'chartMinValue' => 'chart_min_value', 'showCumulative' => 'show_cumulative'] as $source => $field) {
					if (array_key_exists($source, $record)) { $indicator->set($field, $record[$source]); }
				}
				$indicator->set('IDuser_responsible', (int)($userIdMap[(int)($record['sourceResponsibleUserId'] ?? 0)] ?? 0) ?: null);
				list($measurementFrequency, $measurementSchedule) = self::omo1ImportIndicatorRecurrence($record);
				$indicator->set('measurement_frequency', $measurementFrequency);
				$indicator->set('measurement_schedule', $measurementSchedule);
				$createdAt = self::omo1ImportDate($record['createdAt'] ?? null);
				if ($createdAt) {
					$indicator->set('created_at', $createdAt);
				}
				$indicator->set('active', !array_key_exists('active', $record) || (bool)$record['active']);
				$indicator->set('archived_at', self::omo1ImportDate($record['archivedAt'] ?? null));
				self::omo1ImportSave($indicator, self::uiMessage('copy.un_indicateur_n_a_pas_pu_etre_cree'));
				$indicatorIdMap[(int)$record['sourceId']] = (int)$indicator->getId();
				OrganizationTransferContent::restorePoints($record['referencePoints'] ?? [], (int)$indicator->getId());
				$stats['indicators'] += 1;

				$values = isset($record['values']) && is_array($record['values']) ? $record['values'] : array();
				foreach ($values as $valueRecord) {
					if (!is_array($valueRecord) || !is_numeric($valueRecord['value'] ?? null)) {
						continue;
					}
					$measuredAt = self::omo1ImportDate($valueRecord['measuredAt'] ?? null);
					if (!$measuredAt) {
						continue;
					}
					$value = new \dbObject\StatIndicatorValue();
					$value->set('IDstatindicator', (int)$indicator->getId());
					$value->set('IDuser', (int)($userIdMap[(int)($valueRecord['sourceUserId'] ?? 0)] ?? $targetUserId));
					$value->set('value', (float)$valueRecord['value']);
					$value->set('measured_at', $measuredAt);
					self::omo1ImportSave($value, self::uiMessage('copy.une_valeur_d_indicateur_n_a_pas_pu_etre_creee'));
					$stats['indicatorValues'] += 1;
				}
			}
		}

		protected static function omo1ImportPvStage(array $record): string
		{
			if (self::omo1ImportDate($record['closedAt'] ?? null)) {
				return \dbObject\Document::PV_STAGE_VALIDATED;
			}
			if (self::omo1ImportDate($record['openedAt'] ?? null)) {
				return \dbObject\Document::PV_STAGE_MEETING;
			}

			return \dbObject\Document::PV_STAGE_PREPARATION;
		}

		protected static function omo1ImportPlainText($value, $length = 0): string
		{
			$value = preg_replace('#<\s*/?\s*(br|p|div|li|h[1-6])\b[^>]*>#i', ' ', (string)$value);
			$value = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
			$value = preg_replace('/\s+/u', ' ', trim($value));
			if ($value === '') {
				return '';
			}

			return $length > 0 ? self::omo1ImportLimitText($value, $length) : $value;
		}

		protected static function omo1ImportPvDocumentTitle($meetingTitle, $scheduledAt, $sourceMeetingId): string
		{
			$meetingTitle = self::omo1ImportPlainText($meetingTitle, 120);
			if ($meetingTitle === '') {
				$meetingTitle = self::uiMessage('copy.reunion_omo_1');
			}

			$scheduledAt = self::omo1ImportDate($scheduledAt);
			if (!$scheduledAt) {
				return 'PV ' . $meetingTitle . ' #' . (int)$sourceMeetingId;
			}

			$months = array('', 'janvier', 'fevrier', 'mars', 'avril', 'mai', 'juin', 'juillet', 'aout', 'septembre', 'octobre', 'novembre', 'decembre');
			return 'PV ' . $meetingTitle . ' du ' . $scheduledAt->format('j') . ' ' . $months[(int)$scheduledAt->format('n')] . ' ' . $scheduledAt->format('Y');
		}

		protected static function omo1ImportPvPointContent(array $record, $includeTitle = true): string
		{
			$content = '';
			$title = \dbObject\PropertyFormat::sanitizeHtml($record['title'] ?? '');
			if ($includeTitle && $title !== '') {
				$content .= '<p>' . $title . '</p>';
			}
			$description = trim((string)($record['description'] ?? ''));
			if ($description !== '') {
				$content .= '<p>' . nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) . '</p>';
			}
			$externalUrl = trim((string)($record['externalUrl'] ?? ''));
			if ($externalUrl !== '' && filter_var($externalUrl, FILTER_VALIDATE_URL)) {
				$content .= '<p><a href="' . htmlspecialchars($externalUrl, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">Lien OMO 1</a></p>';
			}

			return $content;
		}

		protected static function omo1ImportLegacyDocumentVisibilityType($legacyVisibility): ?string
		{
			$legacyVisibility = is_numeric($legacyVisibility) ? (int)$legacyVisibility : 0;
			$visibilityMap = array(
				1 => \dbObject\ObjectVisibility::TYPE_EVERYONE,
				2 => \dbObject\ObjectVisibility::TYPE_ORGANIZATION,
				3 => \dbObject\ObjectVisibility::TYPE_CIRCLE,
				4 => \dbObject\ObjectVisibility::TYPE_ROLE,
				5 => \dbObject\ObjectVisibility::TYPE_SELF,
			);

			return isset($visibilityMap[$legacyVisibility]) ? $visibilityMap[$legacyVisibility] : null;
		}

		protected static function omo1ImportSaveDocumentVisibility(\dbObject\Document $document, $legacyVisibility, array &$warnings): void
		{
			$visibilityType = self::omo1ImportLegacyDocumentVisibilityType($legacyVisibility);
			$documentTitle = trim((string)$document->get('title'));
			$documentLabel = $documentTitle !== '' ? ' "' . $documentTitle . '"' : '';

			if ($visibilityType === null) {
				$visibilityType = \dbObject\ObjectVisibility::TYPE_SELF;
				$warnings[] = self::uiMessage('copy.la_visibilite_omo_1_du_document_documentlabel_est_inconnue_le_document', ['documentLabel' => $documentLabel]);
			}

			$visibilitySaveResult = $document->saveVisibilityRule($visibilityType);
			if (is_array($visibilitySaveResult) && !empty($visibilitySaveResult['status'])) {
				return;
			}

			if ($visibilityType !== \dbObject\ObjectVisibility::TYPE_SELF) {
				$fallbackSaveResult = $document->saveVisibilityRule(\dbObject\ObjectVisibility::TYPE_SELF);
				if (is_array($fallbackSaveResult) && !empty($fallbackSaveResult['status'])) {
					$warnings[] = self::uiMessage('copy.la_visibilite_omo_1_du_document_documentlabel_value', ['documentLabel' => $documentLabel, 'value' => self::formatLexiconText(' n’a pas pu être rattachée à son holon : le document est restreint à son propriétaire.', self::getLexiconForOrganizationId((int)$document->get('IDorganization')))]);
					return;
				}
			}

			$message = is_array($visibilitySaveResult)
				? trim((string)($visibilitySaveResult['text'] ?? ''))
				: '';
			throw new \RuntimeException(self::uiMessage('copy.la_visibilite_du_document_n_a_pas_pu_etre_creee_value', ['value' => $message !== '' ? ': ' . $message : '.']));
		}

		protected static function omo1ImportSaveDocumentVisibilityRules(\dbObject\Document $document, array $record, array $holonIdMap, array &$warnings): void
		{
			// A project document has no direct location. Legacy scopes still refer to its original space.
			$legacyContext = clone $document;
			$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
			if (isset($holonIdMap[$sourceHolonId])) {
				$legacyContext->set('IDholon', (int)$holonIdMap[$sourceHolonId]);
			}
			foreach (['visibility', 'editVisibility'] as $field) {
				$scope = $record[$field] ?? null;
				$missing = $scope === null || (is_array($scope) && !isset($scope['type']))
					|| (is_array($scope) && ($scope['type'] ?? null) === '');
				if ($missing && $field === 'visibility' && isset($record['legacyVisibility'])) {
					self::omo1ImportSaveDocumentVisibility($legacyContext, $record['legacyVisibility'], $warnings);
					continue;
				}

				$targetHolonId = null;
				$fallback = false;
				if ($missing) {
					// Old exports have no scope: prefer the attached role, or its circle.
					$type = \dbObject\Document::resolveCompatibleScopeTypeForHolonId(
						\dbObject\ObjectVisibility::TYPE_ROLE,
						(int)$document->get('IDorganization'),
						(int)$legacyContext->get('IDholon'),
						\dbObject\ObjectVisibility::TYPE_SELF
					);
					$fallback = $type === \dbObject\ObjectVisibility::TYPE_SELF;
				} else {
					$type = is_array($scope) && is_string($scope['type'] ?? null) ? $scope['type'] : '';
					if (!array_key_exists($type, \dbObject\ObjectVisibility::getVisibilityTypeOptions())) {
						$fallback = true;
					} elseif (\dbObject\ObjectVisibility::requiresHolonTarget($type)) {
						// The scope target can differ from the document's own location.
						$targetHolonId = (int)($holonIdMap[(int)($scope['sourceHolonId'] ?? 0)] ?? 0);
						$fallback = $targetHolonId <= 0;
					}
				}
				$saveMethod = $field === 'visibility' ? 'saveVisibilityRule' : 'saveEditVisibilityRule';
				$scopeDocument = $missing ? $legacyContext : $document;
				$result = $scopeDocument->$saveMethod($fallback ? \dbObject\ObjectVisibility::TYPE_SELF : $type, $fallback ? null : $targetHolonId);
				if (empty($result['status']) && !$fallback) {
					$fallback = true;
					$result = $document->$saveMethod(\dbObject\ObjectVisibility::TYPE_SELF);
				}
				if (empty($result['status'])) {
					throw new \RuntimeException(self::uiMessage('copy.la_portee_du_document_importe_n_a_pas_pu_etre_creee_value', ['value' => (string)($result['text'] ?? $field)]));
				}
				if ($fallback) {
					$warnings[] = self::uiMessage('copy.la_portee_value_du_document_title_est_invalide_ou_sans_cible_importee_', ['value' => $field === 'visibility' ? 'de lecture' : 'd’édition', 'title' => (string)$document->get('title')]);
				}
			}
		}

		protected static function omo1ImportPvs(\dbObject\Organization $organization, array $records, $actorUserId, array $userIdMap, array $holonIdMap, array $eventIdMap, array &$stats, array &$warnings)
		{
			foreach ($records as $record) {
				if (!is_array($record)) {
					continue;
				}
				$sourceMeetingId = (int)($record['sourceMeetingId'] ?? ($record['sourceId'] ?? 0));
				$eventId = isset($eventIdMap[$sourceMeetingId]) ? (int)$eventIdMap[$sourceMeetingId] : 0;
				if ($sourceMeetingId <= 0 || $eventId <= 0) {
					continue;
				}
				$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
				$targetHolonId = isset($holonIdMap[$sourceHolonId]) ? (int)$holonIdMap[$sourceHolonId] : null;
				$sourceUserId = (int)($record['sourceUserId'] ?? ($record['sourceSecretaryUserId'] ?? 0));
				$targetUserId = isset($userIdMap[$sourceUserId]) ? (int)$userIdMap[$sourceUserId] : (int)$actorUserId;
				$event = new \dbObject\Event();
				$eventTitle = $event->load($eventId) ? $event->get('title') : ($record['meetingTitle'] ?? '');
				$document = new \dbObject\Document();
				$document->set('title', self::omo1ImportPvDocumentTitle($eventTitle, $record['scheduledAt'] ?? null, $sourceMeetingId));
				$document->set('description', trim((string)($record['meetingScratchpad'] ?? '')) ?: null);
				$document->set('documenttype', \dbObject\Document::TYPE_PV);
				$document->set('pvstage', self::omo1ImportPvStage($record));
				$document->set('IDorganization', (int)$organization->getId());
				$document->set('IDholon', $targetHolonId);
				$document->set('IDevent', $eventId);
				$document->set('IDuser', $targetUserId);
				$document->set('IDusercreation', $targetUserId);
				$document->set('IDusermodification', $targetUserId);
				$createdAt = self::omo1ImportDate($record['scheduledAt'] ?? null);
				if ($createdAt) {
					$document->set('datecreation', $createdAt);
				}
				$updatedAt = self::omo1ImportDate($record['closedAt'] ?? null) ?: $createdAt;
				if ($updatedAt) {
					$document->set('datemodification', $updatedAt);
				}
				$document->set('active', true);
				self::omo1ImportSave($document, self::uiMessage('copy.un_proces_verbal_n_a_pas_pu_etre_cree'));
				self::omo1ImportSaveDocumentVisibilityRules($document, $record, $holonIdMap, $warnings);
				$stats['pv'] += 1;

				$historyRecords = isset($record['history']) && is_array($record['history']) ? $record['history'] : array();
				$historyById = array();
				$historyChildrenByParent = array();
				foreach ($historyRecords as $historyRecord) {
					if (!is_array($historyRecord)) {
						continue;
					}
					$sourceHistoryId = (int)($historyRecord['sourceId'] ?? 0);
					if ($sourceHistoryId <= 0) {
						continue;
					}
					$historyById[$sourceHistoryId] = $historyRecord;
					$sourceParentId = (int)($historyRecord['sourceParentHistoryId'] ?? 0);
					if ($sourceParentId > 0) {
						$historyChildrenByParent[$sourceParentId][] = $sourceHistoryId;
					}
				}

				$collectHistory = null;
				$collectHistory = function ($sourceHistoryId, array &$collectedIds) use (&$collectHistory, $historyChildrenByParent) {
					$sourceHistoryId = (int)$sourceHistoryId;
					if ($sourceHistoryId <= 0 || isset($collectedIds[$sourceHistoryId])) {
						return;
					}
					$collectedIds[$sourceHistoryId] = $sourceHistoryId;
					foreach ($historyChildrenByParent[$sourceHistoryId] ?? array() as $childHistoryId) {
						$collectHistory($childHistoryId, $collectedIds);
					}
				};

				$processedHistoryIds = array();
				$nativePointIdMap = array();
				$nativePointParentSourceMap = array();
				$pointGroups = array();
				foreach ($historyById as $sourceHistoryId => $historyRecord) {
					if ((int)($historyRecord['sourceTensionId'] ?? 0) <= 0 || isset($processedHistoryIds[$sourceHistoryId])) {
						continue;
					}
					$groupHistoryIds = array();
					$collectHistory($sourceHistoryId, $groupHistoryIds);
					foreach ($groupHistoryIds as $groupHistoryId) {
						$processedHistoryIds[$groupHistoryId] = true;
					}
					$pointGroups[] = array('rootId' => $sourceHistoryId, 'historyIds' => array_values($groupHistoryIds), 'isTension' => true);
				}
				foreach ($historyById as $sourceHistoryId => $historyRecord) {
					if (isset($processedHistoryIds[$sourceHistoryId])) {
						continue;
					}
					$groupHistoryIds = array();
					$collectHistory($sourceHistoryId, $groupHistoryIds);
					foreach ($groupHistoryIds as $groupHistoryId) {
						$processedHistoryIds[$groupHistoryId] = true;
					}
					$pointGroups[] = array('rootId' => $sourceHistoryId, 'historyIds' => array_values($groupHistoryIds), 'isTension' => false);
				}

				foreach ($pointGroups as $pointGroup) {
					$sourceHistoryId = (int)$pointGroup['rootId'];
					$historyRecord = $historyById[$sourceHistoryId];
					$pointHolonSourceId = (int)($historyRecord['sourceHolonId'] ?? 0);
					$pointHolonId = isset($holonIdMap[$pointHolonSourceId]) ? (int)$holonIdMap[$pointHolonSourceId] : null;
					$pointSourceUserId = !empty($pointGroup['isTension'])
						? (int)($historyRecord['sourceTensionUserId'] ?? 0)
						: (int)($historyRecord['sourceUserId'] ?? 0);
					if ($pointSourceUserId <= 0 && !empty($pointGroup['isTension'])) {
						$pointSourceUserId = (int)($historyRecord['sourceUserId'] ?? 0);
					}
					$pointUserId = isset($userIdMap[$pointSourceUserId]) ? (int)$userIdMap[$pointSourceUserId] : null;
					$title = !empty($pointGroup['isTension'])
						? self::omo1ImportPlainText($historyRecord['tensionTitle'] ?? '', 120)
						: self::omo1ImportPlainText($historyRecord['title'] ?? '', 120);
					if ($title === '') {
						$title = 'Point OMO 1 #' . $sourceHistoryId;
					}
					$content = '';
					foreach ($pointGroup['historyIds'] as $groupHistoryId) {
						$groupHistoryRecord = $historyById[(int)$groupHistoryId];
						$content .= self::omo1ImportPvPointContent($groupHistoryRecord, (int)$groupHistoryId !== $sourceHistoryId);
					}
					$point = new \dbObject\DocumentPvPoint();
					$point->set('IDdocument', (int)$document->getId());
					$point->set('item_type', isset($historyRecord['itemType'])
						? \dbObject\DocumentPvPoint::normalizeItemType($historyRecord['itemType'])
						: \dbObject\DocumentPvPoint::ITEM_TYPE_POINT);
					$point->set('title', $title);
					$point->set('content', $content);
					$point->set(
						'pointtype',
						isset($historyRecord['pointtype'])
							? \dbObject\DocumentPvPoint::normalizePointType($historyRecord['pointtype'])
							: (($historyRecord['legacyPointType'] ?? '') === 'information'
								? \dbObject\DocumentPvPoint::TYPE_INFORMATION
								: \dbObject\DocumentPvPoint::TYPE_CONSULTATION)
					);
					$point->set('position', max(1, (int)($historyRecord['position'] ?? 1)));
					$point->set('author_email', self::omo1ImportLimitText($historyRecord['authorEmail'] ?? '', 250) ?: null);
					$point->set('priority', \dbObject\DocumentPvPoint::normalizePriority($historyRecord['priority'] ?? 3));
					$point->set('desired_duration_minutes', max(0, (int)($historyRecord['desiredDurationMinutes'] ?? 0)));
					$point->set('actual_duration_minutes', max(0, (int)($historyRecord['actualDurationMinutes'] ?? 0)));
					$point->set('IDuser_author', $pointUserId);
					$pointModificationSourceUserId = (int)($historyRecord['sourceModificationUserId'] ?? 0);
					$point->set('IDuser_modification', (int)($userIdMap[$pointModificationSourceUserId] ?? 0) ?: $targetUserId);
					$point->set('IDholon_concerned', $pointHolonId);
					$point->set('is_handled', array_key_exists('isHandled', $historyRecord) ? (bool)$historyRecord['isHandled'] : true);
					$point->set('is_confidential', !empty($historyRecord['isConfidential']) ? 1 : 0);
					$point->set('active', true);
					$pointCreatedAt = self::omo1ImportDate($historyRecord['createdAt'] ?? null);
					if ($pointCreatedAt) {
						$point->set('datecreation', $pointCreatedAt);
						$point->set('datemodification', $pointCreatedAt);
					}
					$pointUpdatedAt = self::omo1ImportDate($historyRecord['updatedAt'] ?? null);
					if ($pointUpdatedAt) {
						$point->set('datemodification', $pointUpdatedAt);
					}
					self::omo1ImportSave($point, self::uiMessage('copy.un_point_de_proces_verbal_n_a_pas_pu_etre_cree'));
					if (isset($historyRecord['itemType'])) {
						$nativePointIdMap[$sourceHistoryId] = (int)$point->getId();
						$nativePointParentSourceMap[$sourceHistoryId] = (int)($historyRecord['sourceParentId'] ?? 0);
					}
					$stats['pvPoints'] += 1;
				}

				foreach ($nativePointParentSourceMap as $sourcePointId => $sourceParentId) {
					$targetPointId = (int)($nativePointIdMap[$sourcePointId] ?? 0);
					$targetParentId = (int)($nativePointIdMap[$sourceParentId] ?? 0);
					if ($targetPointId <= 0 || $targetParentId <= 0 || $targetPointId === $targetParentId) {
						continue;
					}
					$point = new \dbObject\DocumentPvPoint();
					if (!$point->load($targetPointId)) {
						continue;
					}
					$point->set('IDparent', $targetParentId);
					self::omo1ImportSave($point, self::uiMessage('copy.la_hierarchie_des_points_de_proces_verbal_n_a_pas_pu_etre_recreee'));
				}
			}
		}

		protected static function omo1ImportCalendar(\dbObject\Organization $organization, array $records, $actorUserId, array $userIdMap, array $holonIdMap, array &$eventIdMap, array &$stats)
		{
			foreach ($records as $record) {
				if (!is_array($record) || (int)($record['sourceId'] ?? 0) <= 0) {
					continue;
				}
				$sourceHolonId = (int)($record['sourceHolonId'] ?? 0);
				$targetHolonId = isset($holonIdMap[$sourceHolonId]) ? (int)$holonIdMap[$sourceHolonId] : null;
				$startAt = self::omo1ImportDate($record['openedAt'] ?? null) ?: self::omo1ImportScheduledDate($record['scheduledAt'] ?? null, $record['startTime'] ?? null);
				$endAt = self::omo1ImportDate($record['closedAt'] ?? null) ?: self::omo1ImportScheduledDate($record['scheduledAt'] ?? null, $record['endTime'] ?? null);
				if (!$startAt) {
					continue;
				}
				if (!$endAt || $endAt < $startAt) {
					$endAt = $startAt->modify('+1 hour');
				}
				$title = self::omo1ImportLimitText($record['title'] ?? '', 190);
				if ($title === '') {
					$meetingTypeTitles = array(
						1 => self::uiMessage('copy.reunion_de_gouvernance'),
						2 => self::uiMessage('copy.reunion_operationnelle'),
						3 => self::uiMessage('copy.reunion_mixte'),
						4 => self::uiMessage('copy.reunion_de_strategie'),
						5 => self::uiMessage('copy.reunion_de_travail'),
						6 => self::uiMessage('copy.reunion_de_regulation'),
						7 => self::uiMessage('copy.reunion_informelle'),
					);
					$legacyMeetingTypeId = (int)($record['legacyMeetingTypeId'] ?? 0);
					$legacyMeetingTypeLabel = self::omo1ImportLimitText($record['legacyMeetingTypeLabel'] ?? '', 160);
					$title = $meetingTypeTitles[$legacyMeetingTypeId]
						?? ($legacyMeetingTypeLabel !== '' ? self::uiMessage('copy.reunion_legacymeetingtypelabel', ['legacyMeetingTypeLabel' => $legacyMeetingTypeLabel]) : self::uiMessage('copy.reunion_omo_1'));
				}
				$event = new \dbObject\Event();
				$event->set('IDorganization', (int)$organization->getId());
				$event->set('IDholon', $targetHolonId);
				$sourceUserId = (int)($record['sourceUserId'] ?? 0);
				$event->set('IDuser', isset($userIdMap[$sourceUserId]) ? (int)$userIdMap[$sourceUserId] : (int)$actorUserId);
				$event->set('title', $title);
				$event->set('description', $record['scratchpad'] ?? null);
				$event->set('status', \dbObject\Event::STATUS_CONFIRMED);
				$event->set('timezone', 'Europe/Zurich');
				$event->set('locationaddress', $record['location'] ?? null);
				$event->set('start_at', $startAt);
				$event->set('end_at', $endAt);
				$event->set('is_all_day', false);
				$event->set('active', !array_key_exists('active', $record) || (bool)$record['active']);
				$createdAt = self::omo1ImportDate($record['createdAt'] ?? null);
				if ($createdAt) {
					$event->set('created_at', $createdAt);
				}
				$updatedAt = self::omo1ImportDate($record['updatedAt'] ?? null);
				if ($updatedAt) {
					$event->set('updated_at', $updatedAt);
				}
				self::omo1ImportSave($event, self::uiMessage('copy.une_reunion_du_calendrier_n_a_pas_pu_etre_creee'));
				$eventIdMap[(int)$record['sourceId']] = (int)$event->getId();
				$stats['calendar'] += 1;
			}
		}

		protected static function omo1ImportJournalTrim($value, $maximumLength = 12000)
		{
			$value = (string)$value;
			$maximumLength = max(1, (int)$maximumLength);
			if (function_exists('mb_strlen') && function_exists('mb_substr')) {
				return mb_strlen($value, 'UTF-8') > $maximumLength
					? mb_substr($value, 0, $maximumLength, 'UTF-8') . '...'
					: $value;
			}

			return strlen($value) > $maximumLength ? substr($value, 0, $maximumLength) . '...' : $value;
		}

		protected static function omo1ImportJournalWrite($event, array $details = array())
		{
			if (!is_array(self::$omo1ImportJournal) || empty(self::$omo1ImportJournal['path'])) {
				return;
			}

			$startedAt = isset(self::$omo1ImportJournal['startedAt']) ? (float)self::$omo1ImportJournal['startedAt'] : microtime(true);
			$entry = array_merge(array(
				'time' => date('c'),
				'reference' => (string)(self::$omo1ImportJournal['reference'] ?? ''),
				'event' => trim((string)$event),
				'elapsedMs' => (int)round((microtime(true) - $startedAt) * 1000),
				'memoryMiB' => round(memory_get_usage(true) / 1024 / 1024, 1),
			), $details);
			$encodedDetails = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
			if (!is_string($encodedDetails)) {
				$encodedDetails = '{"event":"journal_encoding_failed"}';
			}

			$line = '[' . date('c') . '] ' . trim((string)$event) . ' ' . $encodedDetails . PHP_EOL;
			if (@file_put_contents((string)self::$omo1ImportJournal['path'], $line, FILE_APPEND | LOCK_EX) === false) {
				error_log('OMO1 import journal write failed for ' . (string)(self::$omo1ImportJournal['reference'] ?? 'unknown'));
			}
		}

		protected static function omo1ImportJournalStart(array $payload, array $selectedModules, array $templateCalibration, $actorUserId)
		{
			try {
				$randomPart = bin2hex(random_bytes(8));
			} catch (\Throwable $exception) {
				$randomPart = str_replace('.', '', uniqid('', true));
			}
			$reference = 'omo1-' . date('Ymd-His') . '-' . $randomPart;
			$directory = \commonRuntimeLogPath('omo1-import-failures');
			if (!is_dir($directory) && !@mkdir($directory, 0770, true)) {
				error_log('OMO1 import journal directory could not be created for ' . $reference);
				return '';
			}

			self::$omo1ImportJournal = array(
				'reference' => $reference,
				'path' => $directory . DIRECTORY_SEPARATOR . $reference . '.log',
				'startedAt' => microtime(true),
			);
			$moduleSummary = array();
			$sourceModules = isset($payload['modules']) && is_array($payload['modules']) ? $payload['modules'] : array();
			foreach ($selectedModules as $module => $selected) {
				$moduleData = isset($sourceModules[$module]) && is_array($sourceModules[$module]) ? $sourceModules[$module] : array();
				$moduleSummary[$module] = array(
					'selected' => (bool)$selected,
					'recordCount' => isset($moduleData['records']) && is_array($moduleData['records']) ? count($moduleData['records']) : 0,
				);
			}
			self::omo1ImportJournalWrite('import_started', array(
				'actorUserId' => (int)$actorUserId,
				'sourceOrganizationId' => (int)($payload['organization']['sourceId'] ?? 0),
				'modules' => $moduleSummary,
				'templateRootHolonId' => (int)($templateCalibration['templateRootHolonId'] ?? 0),
				'templateMappingCount' => isset($templateCalibration['mappings']) && is_array($templateCalibration['mappings']) ? count($templateCalibration['mappings']) : 0,
				'excludedTemplateCount' => isset($templateCalibration['excludedTemplateIds']) && is_array($templateCalibration['excludedTemplateIds']) ? count($templateCalibration['excludedTemplateIds']) : 0,
			));
			register_shutdown_function(function () use ($reference) {
				self::omo1ImportJournalHandleShutdown($reference);
			});

			return $reference;
		}

		protected static function omo1ImportJournalLastDbError()
		{
			$lastDbError = self::getLastDbError();
			if (!is_array($lastDbError)) {
				return null;
			}

			$params = isset($lastDbError['params']) && is_array($lastDbError['params']) ? $lastDbError['params'] : array();
			return array(
				'query' => self::omo1ImportJournalTrim($lastDbError['query'] ?? '', 5000),
				'parameterKeys' => array_values(array_map('strval', array_keys($params))),
				'message' => self::omo1ImportJournalTrim($lastDbError['message'] ?? '', 3000),
				'code' => (int)($lastDbError['code'] ?? 0),
				'time' => (string)($lastDbError['time'] ?? ''),
			);
		}

		protected static function omo1ImportJournalHandleShutdown($reference)
		{
			if (!is_array(self::$omo1ImportJournal) || (string)(self::$omo1ImportJournal['reference'] ?? '') !== (string)$reference) {
				return;
			}

			$lastError = error_get_last();
			$fatalErrorTypes = array(E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR, E_RECOVERABLE_ERROR);
			if (is_array($lastError) && in_array((int)($lastError['type'] ?? 0), $fatalErrorTypes, true)) {
				self::omo1ImportJournalWrite('fatal_error', array(
					'errorType' => (int)($lastError['type'] ?? 0),
					'message' => self::omo1ImportJournalTrim($lastError['message'] ?? '', 5000),
					'file' => (string)($lastError['file'] ?? ''),
					'line' => (int)($lastError['line'] ?? 0),
				));
			} else {
				self::omo1ImportJournalWrite('request_interrupted_before_completion');
			}
		}

		protected static function omo1ImportJournalFinish($success, array $details = array())
		{
			if (!is_array(self::$omo1ImportJournal)) {
				return '';
			}

			$reference = (string)(self::$omo1ImportJournal['reference'] ?? '');
			$path = (string)(self::$omo1ImportJournal['path'] ?? '');
			self::omo1ImportJournalWrite($success ? 'import_completed' : 'import_failed', $details);
			if ($success) {
				if ($path !== '' && is_file($path) && !@unlink($path)) {
					error_log('OMO1 import journal cleanup failed for ' . $reference);
				}
			} else {
				error_log('OMO1 import failed. Journal reference: ' . $reference);
			}

			self::$omo1ImportJournal = null;
			return $reference;
		}

		public static function importOmo1ExportAsNewOrganization(array $payload, array $requestedModules, $actorUserId, $organizationName = '', array $templateCalibration = array(), array $importOptions = array())
		{
			$roleplay = !empty($importOptions['roleplay']);
			try { if (!empty($importOptions['roleplay'])) { $payload = OrganizationTransferDates::shift($payload); } }
			catch (\Throwable $e) { return ['status' => false, 'message' => $e->getMessage()]; }
			$actorUserId = (int)$actorUserId;
			if ($actorUserId <= 0) {
				return array('status' => false, 'message' => self::uiMessage('connexion_requise'));
			}
			if (!$roleplay && (!array_key_exists('sendMemberInvitationEmails', $importOptions) || !is_bool($importOptions['sendMemberInvitationEmails']))) {
				return array('status' => false, 'message' => self::uiMessage('choisissez_explicitement_si_les_e_mails_d_invitation_aux_membres_doivent_etre_envoyes'));
			}
			$sendMemberInvitationEmails = !$roleplay && $importOptions['sendMemberInvitationEmails'];
			if ((string)($payload['format'] ?? '') !== 'openmyorganization-structure-export' || (int)($payload['version'] ?? 0) !== 4) {
				return array('status' => false, 'message' => self::uiMessage('le_fichier_doit_etre_un_export_omo_compact_version_4'));
			}
			$mediaWarnings = array_values(array_filter((array)($payload['source']['mediaWarnings'] ?? []), 'is_string'));
			$payload = self::sanitizeOmo1ImportedMediaReferences($payload, $mediaWarnings);
			if ($roleplay) { $payload = OrganizationRoleplay::preparePayload($payload); }

			$availableModules = array('structure', 'rules', 'members', 'documents', 'projects', 'tasks', 'checklists', 'indicators', 'calendar', 'pv');
			$sourceModules = isset($payload['modules']) && is_array($payload['modules']) ? $payload['modules'] : array();
			$isOmo2Export = (string)($payload['source']['system'] ?? '') === 'omo2';
			if ($isOmo2Export && !isset($sourceModules['rules']) && isset($payload['rules']) && is_array($payload['rules'])) {
				$sourceModules['rules'] = array('selected' => true, 'count' => count($payload['rules']), 'records' => array());
				$payload['modules']['rules'] = $sourceModules['rules'];
			}
			$selectedModules = array();
			foreach ($availableModules as $module) {
				$selectedModules[$module] = !empty($requestedModules[$module]) && !empty($sourceModules[$module]['selected']);
			}
			if ($selectedModules['tasks']) {
				$selectedModules['projects'] = !empty($sourceModules['projects']['selected']);
			}
			if ($selectedModules['pv']) {
				if (empty($sourceModules['calendar']['selected'])) {
					return array('status' => false, 'message' => self::uiMessage('les_proces_verbaux_omo_1_necessitent_aussi_la_section_calendrier'));
				}
				$selectedModules['calendar'] = true;
			}
			if (!$selectedModules['structure']) {
				return array('status' => false, 'message' => self::uiMessage('la_structure_doit_etre_selectionnee_pour_creer_une_organisation_importee'));
			}

			$sourceOrganization = isset($payload['organization']) && is_array($payload['organization']) ? $payload['organization'] : array();
			$name = trim((string)$organizationName);
			if ($name === '') {
				$name = trim((string)($sourceOrganization['name'] ?? ''));
			}
			if ($name === '') {
				return array('status' => false, 'message' => self::uiMessage('le_nom_de_la_nouvelle_organisation_est_obligatoire'));
			}
			$hasAppliedOrganizationModel = (int)($templateCalibration['templateRootHolonId'] ?? 0) > 0
				&& isset($templateCalibration['mappings'])
				&& is_array($templateCalibration['mappings'])
				&& count($templateCalibration['mappings']) > 0;
			$authorityObjectModelApplied = false;
			if ($hasAppliedOrganizationModel) {
				$templateRootHolon = new \dbObject\Holon();
				if ($templateRootHolon->load((int)$templateCalibration['templateRootHolonId'])) {
					$authorityObjectModelApplied = (new self())->templateTreeUsesAuthorityProperties($templateRootHolon);
				}
			}
			if (!$authorityObjectModelApplied) {
				$payload = self::omo1ImportUseTextListsForAuthorityDomains($payload);
			}

			$importJournalReference = self::omo1ImportJournalStart($payload, $selectedModules, $templateCalibration, $actorUserId);
			self::omo1ImportJournalWrite('organization_creation_started');
			$organization = new self();
			if ($roleplay) { $organization->setParametersArray(['roleplay' => true]); }
			$organization->set('name', self::omo1ImportLimitText($name, 100));
			$organization->set('description', (string)($sourceOrganization['description'] ?? ''));
			$organization->set('url', (string)($sourceOrganization['url'] ?? ''));
			$organization->set('interface_level', self::INTERFACE_LEVEL_AUTONOMOUS);
			$organization->set('color', trim((string)($sourceOrganization['color'] ?? '')) ?: null);
			$organization->set('logo', $sourceOrganization['logo'] ?? null);
			$organization->set('banner', $sourceOrganization['banner'] ?? null);
			$earliestImportDate = self::omo1ImportEarliestImportedDate($payload, $selectedModules);
			if ($earliestImportDate) {
				$organization->set('datecreation', $earliestImportDate);
			}
			$organizationSave = $organization->save();
			if (!is_array($organizationSave) || empty($organizationSave['status']) || (int)$organization->getId() <= 0) {
				$importJournalReference = self::omo1ImportJournalFinish(false, array(
					'errorClass' => 'OrganizationSaveFailure',
					'message' => self::uiMessage('la_nouvelle_organisation_n_a_pas_pu_etre_creee'),
					'lastDbError' => self::omo1ImportJournalLastDbError(),
				));
				return array(
					'status' => false,
					'message' => self::uiMessage('la_nouvelle_organisation_n_a_pas_pu_etre_creee'),
					'importJournalReference' => $importJournalReference,
				);
			}
			self::omo1ImportJournalWrite('organization_created', array(
				'organizationId' => (int)$organization->getId(),
			));

			try {
				self::omo1ImportJournalWrite('organization_membership_started');
				self::omo1ImportUserMembership($organization, $actorUserId, true);
				self::omo1ImportJournalWrite('organization_membership_completed');
				self::omo1ImportJournalWrite('structure_import_started');
				$structurePayload = $payload;
				if (!$selectedModules['rules']) {
					$structurePayload['rules'] = array();
				}
				$structureResult = $organization->importStructure($structurePayload, $actorUserId, $templateCalibration);
				if (empty($structureResult['status']) || !($structureResult['rootHolon'] ?? null) instanceof \dbObject\Holon) {
					throw new \RuntimeException((string)($structureResult['message'] ?? self::uiMessage('copy.la_structure_n_a_pas_pu_etre_importee')));
				}
				self::omo1ImportJournalWrite('structure_import_completed', array(
					'holonCount' => isset($structureResult['holonIdMap']) && is_array($structureResult['holonIdMap']) ? count($structureResult['holonIdMap']) : 0,
					'warningCount' => isset($structureResult['warnings']) && is_array($structureResult['warnings']) ? count($structureResult['warnings']) : 0,
				));

				self::omo1ImportJournalWrite('application_configuration_started');
				$organization->ensureDefaultApplicationLinks();
				$pdo = \dbObject\DbObject::getPdo();
				if (!$pdo) {
					throw new \RuntimeException(self::uiMessage('la_connexion_a_la_base_de_donnees_est_indisponible'));
				}
				$pdo->beginTransaction();
				self::omo1ImportJournalWrite('content_transaction_started');
				$applicationSync = !empty($structureResult['applicationConfigurationImported'])
					? array('status' => true)
					: $organization->synchronizeOmo1ImportedApplicationLinks($selectedModules, $sourceModules);
				if (empty($applicationSync['status'])) {
					throw new \RuntimeException((string)($applicationSync['message'] ?? self::uiMessage('copy.les_applications_de_l_organisation_n_ont_pas_pu_etre_configurees')));
				}
				self::omo1ImportJournalWrite('application_configuration_completed', array(
					'activeApplications' => isset($applicationSync['activeApplications']) && is_array($applicationSync['activeApplications']) ? $applicationSync['activeApplications'] : array(),
				));
				$holonIdMap = isset($structureResult['holonIdMap']) && is_array($structureResult['holonIdMap']) ? $structureResult['holonIdMap'] : array();
				$rulesRecords = $selectedModules['rules'] && !$isOmo2Export ? self::omo1ImportModuleRecords($payload, 'rules') : array();
				$ruleDomainRecords = $selectedModules['rules'] && !$isOmo2Export ? self::omo1ImportRuleDomains($payload, $rulesRecords) : array();
				// Legacy structural roles can be represented by a template only in the domain inventory.
				$domainHolonIds = array_column($ruleDomainRecords, 'sourceHolonId', 'sourceId');
				foreach ($rulesRecords as &$ruleRecord) {
					$domainHolonId = (int)($domainHolonIds[(int)($ruleRecord['sourceScopeId'] ?? 0)] ?? 0);
					if (empty($ruleRecord['sourceScopeHolonId']) && $domainHolonId > 0) {
						$ruleRecord['sourceScopeHolonId'] = $domainHolonId;
					}
				}
				unset($ruleRecord);
				$userIdMap = array();
				$documentIdMap = array();
				$documentProjectSourceMap = array();
				$documentParentSourceMap = array();
				$projectIdMap = array();
				$taskIdMap = array();
				$eventIdMap = array();
				$pendingUserIds = array();
				$pendingInvitations = array();
				$stats = array('members' => 0, 'invitations' => 0, 'roleAssignments' => 0, 'authorities' => 0, 'rules' => 0, 'documents' => 0, 'projects' => 0, 'projectFollowers' => 0, 'tasks' => 0, 'activities' => 0, 'skippedActivities' => 0, 'processes' => 0, 'processItems' => 0, 'indicators' => 0, 'indicatorValues' => 0, 'calendar' => 0, 'pv' => 0, 'pvPoints' => 0);
				if ($isOmo2Export && $selectedModules['rules']) {
					$importedRules = new \dbObject\ArrayRule();
					$importedRules->loadForPolicyContexts((int)$organization->getId(), array(), false, 'global');
					$stats['rules'] = count($importedRules);
				}
				$warnings = array_merge(
					$mediaWarnings,
					isset($structureResult['warnings']) && is_array($structureResult['warnings'])
						? $structureResult['warnings']
						: array()
				);
				$payload = $organization->omo1ImportFilterUnavailableDocuments($payload, $selectedModules, $warnings);

				if ($selectedModules['members']) {
					self::omo1ImportJournalWrite('module_members_started', array(
						'recordCount' => count(self::omo1ImportModuleRecords($payload, 'members')),
					));
					$memberRecords = self::omo1ImportModuleRecords($payload, 'members');
					self::omo1ImportMembers($organization, $memberRecords, $actorUserId, $userIdMap, $pendingUserIds, $pendingInvitations, $stats, $warnings, $sendMemberInvitationEmails, $roleplay);
					self::omo1ImportRoleAssignments($memberRecords, $userIdMap, $holonIdMap, $pendingUserIds, $stats);
					if ($isOmo2Export) { OrganizationTransferContent::restoreMembers($organization, $memberRecords, $userIdMap, $holonIdMap); }
					self::omo1ImportJournalWrite('module_members_completed', array(
						'members' => (int)$stats['members'],
						'roleAssignments' => (int)$stats['roleAssignments'],
						'pendingInvitations' => count($pendingInvitations),
					));
				}
				if ($selectedModules['rules'] && !$isOmo2Export) {
					self::omo1ImportJournalWrite('module_rules_started', array(
						'ruleCount' => count($rulesRecords),
						'authorityCount' => count($ruleDomainRecords),
					));
					$authorityImportResult = self::omo1ImportAuthorities(
						$organization,
						$ruleDomainRecords,
						$holonIdMap,
						$stats,
						$warnings,
						array('hasAppliedOrganizationModel' => $authorityObjectModelApplied)
					);
					$authorityIdMap = isset($authorityImportResult['authorityIdMap']) && is_array($authorityImportResult['authorityIdMap'])
						? $authorityImportResult['authorityIdMap']
						: array();
					$authorityIdsByHolonId = isset($authorityImportResult['authorityIdsByHolonId']) && is_array($authorityImportResult['authorityIdsByHolonId'])
						? $authorityImportResult['authorityIdsByHolonId']
						: array();
					$organization->omo1ImportConvertAuthorityPropertyValues(
						$payload,
						$ruleDomainRecords,
						$authorityIdMap,
						$authorityIdsByHolonId,
						$holonIdMap,
						isset($structureResult['propertyIdMap']) && is_array($structureResult['propertyIdMap']) ? $structureResult['propertyIdMap'] : array(),
						isset($structureResult['templatePropertyIdMaps']) && is_array($structureResult['templatePropertyIdMaps']) ? $structureResult['templatePropertyIdMaps'] : array(),
						isset($structureResult['templateExcludedPropertyIds']) && is_array($structureResult['templateExcludedPropertyIds']) ? $structureResult['templateExcludedPropertyIds'] : array(),
						isset($structureResult['mappedSourceTemplateIds']) && is_array($structureResult['mappedSourceTemplateIds']) ? $structureResult['mappedSourceTemplateIds'] : array(),
						$warnings,
						false
					);
					self::omo1ImportRules($organization, $rulesRecords, $actorUserId, $userIdMap, $holonIdMap, $authorityIdMap, $authorityIdsByHolonId, $stats, $warnings, $authorityObjectModelApplied);
					self::omo1ImportJournalWrite('module_rules_completed', array(
						'authorities' => (int)$stats['authorities'],
						'rules' => (int)$stats['rules'],
					));
				}
				if ($selectedModules['documents']) {
					self::omo1ImportJournalWrite('module_documents_started');
					self::omo1ImportDocuments($organization, self::omo1ImportModuleRecords($payload, 'documents'), $actorUserId, $userIdMap, $holonIdMap, $documentIdMap, $documentProjectSourceMap, $documentParentSourceMap, $stats, $warnings);
					self::omo1ImportDocumentParents($documentIdMap, $documentParentSourceMap);
					self::omo1ImportJournalWrite('module_documents_completed', array('documents' => (int)$stats['documents']));
				}
				if ($selectedModules['projects']) {
					self::omo1ImportJournalWrite('module_projects_started');
					$projectRecords = self::omo1ImportModuleRecords($payload, 'projects');
					self::omo1ImportProjects($organization, $projectRecords, $actorUserId, $userIdMap, $holonIdMap, $documentIdMap, $documentProjectSourceMap, $projectIdMap, $stats);
					self::omo1ImportProjectUsers($projectRecords, $projectIdMap, $userIdMap);
					self::omo1ImportProjectFollowers($projectRecords, $projectIdMap, $userIdMap, $stats, $warnings);
					self::omo1ImportJournalWrite('module_projects_completed', array(
						'projects' => (int)$stats['projects'],
						'projectFollowers' => (int)$stats['projectFollowers'],
					));
				}
				if ($selectedModules['tasks']) {
					self::omo1ImportJournalWrite('module_tasks_started');
					self::omo1ImportTasks($organization, self::omo1ImportModuleRecords($payload, 'tasks'), $actorUserId, $userIdMap, $holonIdMap, $projectIdMap, $taskIdMap, $stats, $warnings);
					if ($isOmo2Export) {
						$taskRecords = self::omo1ImportModuleRecords($payload, 'tasks');
						self::omo1ImportProjectUsers($taskRecords, $taskIdMap, $userIdMap);
						self::omo1ImportProjectFollowers($taskRecords, $taskIdMap, $userIdMap, $stats, $warnings);
					}
					self::omo1ImportJournalWrite('module_tasks_completed', array('tasks' => (int)$stats['tasks']));
				}
				if ($selectedModules['documents'] && ($selectedModules['projects'] || $selectedModules['tasks'])) {
					self::omo1ImportJournalWrite('project_document_links_started');
					self::omo1ImportLinkDocumentsToProjects($documentIdMap, $documentProjectSourceMap, $projectIdMap, $taskIdMap);
					self::omo1ImportJournalWrite('project_document_links_completed');
				}
				$organization->remapImportedProjectPropertyValues($projectIdMap, $taskIdMap);
				if ($selectedModules['checklists']) {
					self::omo1ImportJournalWrite('module_activities_started');
					$checklistRecords = self::omo1ImportModuleRecords($payload, 'checklists');
					$processRecords = array();
					$legacyActivityRecords = array();
					foreach ($checklistRecords as $checklistRecord) {
						if (is_array($checklistRecord) && (($checklistRecord['recordType'] ?? '') === 'process' || isset($checklistRecord['kind'], $checklistRecord['trigger']))) {
							$processRecords[] = $checklistRecord;
						} else {
							$legacyActivityRecords[] = $checklistRecord;
						}
					}
					$processImportMaps = array();
					self::omo1ImportProcesses($organization, $processRecords, $userIdMap, $holonIdMap, $stats, $processImportMaps);
					self::omo1ImportProcessRuns($organization, $processRecords, $processImportMaps, $projectIdMap, $taskIdMap, $userIdMap, $holonIdMap);
					self::omo1ImportActivities($organization, $legacyActivityRecords, $userIdMap, $holonIdMap, $stats);
					self::omo1ImportJournalWrite('module_activities_completed', array(
						'activities' => (int)$stats['activities'],
						'skippedActivities' => (int)$stats['skippedActivities'],
						'processes' => (int)$stats['processes'],
						'processItems' => (int)$stats['processItems'],
					));
				}
				if ($selectedModules['indicators']) {
					self::omo1ImportJournalWrite('module_indicators_started');
					$indicatorIdMap = [];
					self::omo1ImportIndicators($organization, self::omo1ImportModuleRecords($payload, 'indicators'), $actorUserId, $userIdMap, $holonIdMap, $stats, $indicatorIdMap);
					if ($isOmo2Export) { OrganizationTransferContent::restoreIndicatorViews($organization, $payload['modules']['indicators'], $indicatorIdMap, $holonIdMap, $userIdMap); }
					self::omo1ImportJournalWrite('module_indicators_completed', array('indicators' => (int)$stats['indicators']));
				}
				if ($selectedModules['calendar']) {
					self::omo1ImportJournalWrite('module_calendar_started');
					self::omo1ImportCalendar($organization, self::omo1ImportModuleRecords($payload, 'calendar'), $actorUserId, $userIdMap, $holonIdMap, $eventIdMap, $stats);
					self::omo1ImportJournalWrite('module_calendar_completed', array('calendar' => (int)$stats['calendar']));
				}
				if ($selectedModules['pv']) {
					self::omo1ImportJournalWrite('module_pv_started');
					self::omo1ImportPvs($organization, self::omo1ImportModuleRecords($payload, 'pv'), $actorUserId, $userIdMap, $holonIdMap, $eventIdMap, $stats, $warnings);
					self::omo1ImportJournalWrite('module_pv_completed', array(
						'pv' => (int)$stats['pv'],
						'pvPoints' => (int)$stats['pvPoints'],
					));
				}
				$stats['archivedHolons'] = $organization->omo1ImportRestoreArchivedHolons(
					$payload, $holonIdMap, (array)($structureResult['mappedSourceTemplateIds'] ?? array())
				);
				$pdo->commit();
				self::omo1ImportJournalWrite('content_transaction_completed');
				self::omo1ImportJournalWrite('basic_parcours_started');
				$basicParcoursResult = $organization->instantiateBasicParcours();
				if (is_array($basicParcoursResult) && empty($basicParcoursResult['status'])) {
					$warnings[] = self::uiMessage('copy.les_tutoriels_de_base_n_ont_pas_pu_etre_rattaches_a_l_organisation_imp');
					error_log('organization basic parcours init failed for OMO 1 import org ' . (int)$organization->getId());
				}
				self::omo1ImportJournalWrite('basic_parcours_completed', array(
					'status' => !is_array($basicParcoursResult) || !empty($basicParcoursResult['status']),
				));
				if ($sendMemberInvitationEmails) {
					self::omo1ImportJournalWrite('member_invitations_started', array('count' => count($pendingInvitations)));
					foreach ($pendingInvitations as $pendingInvitation) {
						try {
							$pendingInvitation->sendEmail();
							$stats['invitations'] += 1;
						} catch (\Throwable $exception) {
							$warnings[] = self::uiMessage('copy.l_invitation_pour_email_n_a_pas_pu_etre_envoyee', ['email' => trim((string)$pendingInvitation->get('email'))]);
						}
					}
					self::omo1ImportJournalWrite('member_invitations_completed', array('sent' => (int)$stats['invitations']));
				}
				self::omo1ImportJournalFinish(true, array(
					'organizationId' => (int)$organization->getId(),
					'stats' => $stats,
					'warningCount' => count(array_unique($warnings)),
				));

				return array(
					'status' => true,
					'message' => self::uiMessage('la_nouvelle_organisation_a_ete_importee'),
					'organization' => $organization,
					'rootHolon' => $structureResult['rootHolon'],
					'holonIdMap' => $holonIdMap,
					'stats' => $stats,
					'warnings' => array_values(array_unique($warnings)),
					'applications' => $applicationSync['activeApplications'] ?? array(),
				);
			} catch (\Throwable $exception) {
				$pdo = \dbObject\DbObject::getPdo();
				if ($pdo && $pdo->inTransaction()) {
					$pdo->rollBack();
				}
				$importJournalReference = self::omo1ImportJournalFinish(false, array(
					'organizationId' => (int)$organization->getId(),
					'errorClass' => get_class($exception),
					'message' => self::omo1ImportJournalTrim($exception->getMessage(), 5000),
					'file' => $exception->getFile(),
					'line' => (int)$exception->getLine(),
					'trace' => self::omo1ImportJournalTrim($exception->getTraceAsString(), 12000),
					'lastDbError' => self::omo1ImportJournalLastDbError(),
				));
				return array(
					'status' => false,
					'message' => $exception->getMessage(),
					'organization' => $organization,
					'importJournalReference' => $importJournalReference,
				);
			}
		}

		/**
		 * Creates a private organization from a public model. The model is read on
		 * the server only: a browser can never supply an arbitrary export payload.
		 */
		public static function createFromPublicModel($modelOrganizationId, $actorUserId, $organizationName = '', array $definitionOverrides = array())
		{
			$modelOrganizationId = (int)$modelOrganizationId;
			$actorUserId = (int)$actorUserId;
			$organizationName = trim((string)$organizationName);
			$definitionOverrides = array_intersect_key($definitionOverrides, array_flip(array(
				'name',
				'description',
				'url',
				'shortname',
				'domain',
				'color',
				'latlong',
				'interface_level',
				'logo',
				'banner',
			)));
			if (!self::isValidInformationUrl(trim((string)($definitionOverrides['url'] ?? '')))) {
				return array('status' => false, 'message' => self::uiMessage('l_url_doit_etre_une_adresse_http_ou_https_valide_2048_caracteres_maximum'));
			}
			$model = new self();
			if ($modelOrganizationId <= 0 || !$model->load($modelOrganizationId) || !$model->isSharedAsTemplate()) {
				return array('status' => false, 'message' => self::uiMessage('le_modele_public_selectionne_est_introuvable'));
			}
			if ($actorUserId <= 0) {
				return array('status' => false, 'message' => self::uiMessage('connexion_requise'));
			}
			if ($organizationName === '') {
				return array('status' => false, 'message' => self::uiMessage('le_nom_de_l_organisation_est_obligatoire'));
			}

			$selectedModules = array(
				'structure' => true,
				'rules' => false,
				'members' => false,
				'documents' => true,
				'projects' => true,
				'tasks' => true,
				'checklists' => true,
				'indicators' => true,
				'calendar' => false,
				'pv' => false,
			);
			$payload = \dbObject\OrganizationExport::build($model, $selectedModules);
			// New organizations start with their own public information and visual identity.
			$payload['organization']['description'] = null;
			$payload['organization']['url'] = null;
			$payload['organization']['logo'] = null;
			$payload['organization']['banner'] = null;
			array_walk_recursive($payload['holons'], static function (&$value, $key) {
				if ($key === 'icon') {
					$value = null;
				}
			});
			// Ignore inherited paths submitted by a creation form opened before this change.
			foreach (array('logo', 'banner') as $field) {
				if (isset($definitionOverrides[$field]) && $definitionOverrides[$field] === $model->get($field)) {
					unset($definitionOverrides[$field]);
				}
			}
			// A model contains definitions, never its temporal observations.
			foreach ((array)($payload['modules']['indicators']['records'] ?? array()) as $index => $indicator) {
				$payload['modules']['indicators']['records'][$index]['values'] = array();
			}

			$result = self::importOmo1ExportAsNewOrganization(
				$payload,
				$selectedModules,
				$actorUserId,
				$organizationName,
				array(),
				array('sendMemberInvitationEmails' => false)
			);
			if (empty($result['status']) || !($result['organization'] ?? null) instanceof self) {
				return $result;
			}

			$copyResult = self::copyPublicModelConfiguration(
				$model,
				$result['organization'],
				is_array($result['holonIdMap'] ?? null) ? $result['holonIdMap'] : array()
			);
			if (empty($copyResult['status'])) {
				return array('status' => false, 'message' => (string)$copyResult['message'], 'organization' => $result['organization']);
			}

			if (count($definitionOverrides) > 0) {
				$target = $result['organization'];
				$target->loadFromArray($definitionOverrides);
				$target->set('isModel', false);
				if (trim((string)$target->get('name')) === '') {
					return array('status' => false, 'message' => self::uiMessage('le_nom_de_l_organisation_est_obligatoire'), 'organization' => $target);
				}
				$definitionSave = $target->save();
				if (!is_array($definitionSave) || empty($definitionSave['status'])) {
					return array(
						'status' => false,
						'message' => (string)($definitionSave['text'] ?? 'La définition de l’organisation n’a pas pu être enregistrée.'),
						'organization' => $target,
					);
				}
			}

			$result['message'] = 'Organisation créée depuis le modèle public.';
			return $result;
		}

		protected static function copyPublicModelConfiguration(self $source, self $target, array $holonIdMap): array
		{
			$sourceId = (int)$source->getId();
			$targetId = (int)$target->getId();
			if ($sourceId <= 0 || $targetId <= 0) {
				return array('status' => false, 'message' => self::uiMessage('configuration_de_modele_invalide'));
			}
			$pdo = \dbObject\DbObject::getPdo();
			if (!$pdo) {
				return array('status' => false, 'message' => self::uiMessage('la_connexion_a_la_base_de_donnees_est_indisponible'));
			}

			try {
				$pdo->beginTransaction();
				OrganizationTransferConfiguration::apply($target, OrganizationTransferConfiguration::capture($source));
				if (!TensionSettings::initializeFromModel($sourceId, $targetId)) {
					throw new \RuntimeException(self::uiMessage('copy.impossible_de_copier_les_reglages_du_modele'));
				}
				$target->set('isModel', false);
				if (empty($target->save()['status'])) {
					throw new \RuntimeException(self::uiMessage('copy.impossible_de_copier_les_reglages_du_modele'));
				}

				$sourceParcours = new \dbObject\ArrayOrganizationParcours();
				$sourceParcours->load(array('where' => array(array('field' => 'IDorganization', 'value' => $sourceId))));
				foreach ($sourceParcours as $sourceParcoursLink) {
					$attached = \dbObject\OrganizationParcours::attachParcoursToOrganization($targetId, (int)$sourceParcoursLink->get('IDparcours'), array(
						'position' => (int)$sourceParcoursLink->get('position'),
						'everybody' => (bool)$sourceParcoursLink->get('everybody'),
						'anonymous' => (bool)$sourceParcoursLink->get('anonymous'),
					));
					if (empty($attached['status'])) {
						throw new \RuntimeException(self::uiMessage('copy.un_parcours_du_modele_n_a_pas_pu_etre_rattache'));
					}
				}

				if (\dbObject\FAQ::hasFaqTable()) {
					$faqs = new \dbObject\ArrayFAQ();
					$faqs->load(array('where' => array(array('field' => 'IDorganization', 'value' => $sourceId))));
					foreach ($faqs as $sourceFaq) {
						$faq = new \dbObject\FAQ();
						$sourceHolonId = (int)$sourceFaq->get('IDholon');
						$faq->set('IDorganization', $targetId);
						$faq->set('IDholon', $sourceHolonId > 0 && isset($holonIdMap[$sourceHolonId]) ? (int)$holonIdMap[$sourceHolonId] : null);
						$faq->set('IDparcours', $sourceFaq->get('IDparcours'));
						$faq->set('IDapplication', $sourceFaq->get('IDapplication'));
						$faq->set('question', $sourceFaq->get('question'));
						$faq->set('answer', $sourceFaq->get('answer'));
						$faq->set('detail', $sourceFaq->get('detail'));
						$faq->set('image', $sourceFaq->get('image'));
						$faq->set('video', $sourceFaq->get('video'));
						$faq->set('displayorder', $sourceFaq->get('displayorder'));
						$faq->set('isactive', (bool)$sourceFaq->get('isactive'));
						$faq->save();
					}
				}
				$pdo->commit();
				return array('status' => true);
			} catch (\Throwable $exception) {
				if ($pdo->inTransaction()) {
					$pdo->rollBack();
				}
				return array('status' => false, 'message' => $exception->getMessage());
			}
		}

		public function importStructure(array $payload, $userId = 0, array $templateCalibration = array())
		{
			if ((int)$this->getId() <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('l_organisation_demandee_est_introuvable'),
				);
			}

			if ($this->getStructuralRootHolon()) {
				return array(
					'status' => false,
					'message' => self::uiMessage('cette_organisation_a_deja_une_structure'),
				);
			}

			$format = (string)($payload['format'] ?? '');
			$version = (int)($payload['version'] ?? 0);
			if ($format !== 'openmyorganization-structure-export' || $version !== 4) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_fichier_d_import_doit_etre_un_export_omo_au_format_compact_version_4'),
				);
			}

			$importedHolonRecords = $this->getImportedHolonRecords($payload);
			if (count($importedHolonRecords) === 0) {
				return array(
					'status' => false,
'message' => self::uiMessage('le_fichier_d_import_ne_contient_pas_d_espaces_dans_le_format_compact_attendu'),
				);
			}

			return $this->importStructureFromCompactGraph($payload, $userId, $templateCalibration);
		}

		protected function cloneStructuralChildrenRecursively(\dbObject\Holon $sourceParent, $targetParentId, $targetRootHolonId, $userId, array &$sourceHolonsById, array &$targetHolonsBySourceId, array &$holonIdMap)
		{
			foreach ($this->getStructuralInitializationChildren($sourceParent) as $sourceChild) {
				$targetChild = new \dbObject\Holon();
				$targetChild->set('name', $sourceChild->get('name'));
				$targetChild->set('nomcomplet', trim((string)$sourceChild->get('nomcomplet')) !== '' ? $sourceChild->get('nomcomplet') : null);
				$targetChild->set('templatename', $sourceChild->get('templatename'));
				$targetChild->set('IDtypeholon', (int)$sourceChild->get('IDtypeholon'));
				$targetChild->set('IDholon_parent', (int)$targetParentId);
				$targetChild->set('IDholon_template', null);
				$targetChild->set('IDholon_org', (int)$targetRootHolonId);
				$targetChild->set('IDorganization', null);
				$targetChild->set('IDuser', (int)$userId > 0 ? (int)$userId : (int)$sourceChild->get('IDuser'));
				$targetChild->set('active', (bool)$sourceChild->get('active'));
				$targetChild->set('visible', (bool)$sourceChild->get('visible'));
				$targetChild->set('mandatory', (bool)$sourceChild->get('mandatory'));
				$targetChild->set('lockedname', (bool)$sourceChild->get('lockedname'));
				$targetChild->set('lockedicon', (bool)$sourceChild->get('lockedicon'));
				$targetChild->set('unique', (bool)$sourceChild->get('unique'));
				$targetChild->set('link', (bool)$sourceChild->get('link'));
				$targetChild->set('admin_min', max(0, (int)$sourceChild->get('admin_min')));
				$targetChild->set('admin_max', $sourceChild->get('admin_max') === null ? null : (int)$sourceChild->get('admin_max'));
				$targetChild->set('lockedadminmin', (bool)$sourceChild->get('lockedadminmin'));
				$targetChild->set('lockedadminmax', (bool)$sourceChild->get('lockedadminmax'));
				$targetChild->set('adminminoverride', (bool)$sourceChild->get('adminminoverride'));
				$targetChild->set('adminmaxoverride', (bool)$sourceChild->get('adminmaxoverride'));
				$targetChild->set('color', $sourceChild->get('color') ?: null);
				$targetChild->set('color_unassigned', $sourceChild->get('color_unassigned') ?: null);
				$targetChild->set('icon', null);
				$targetChild->set('accesskey', $sourceChild->get('accesskey') ?: null);
				$targetChild->save();

				$sourceChildId = (int)$sourceChild->getId();
				$sourceHolonsById[$sourceChildId] = $sourceChild;
				$targetHolonsBySourceId[$sourceChildId] = $targetChild;
				$holonIdMap[$sourceChildId] = (int)$targetChild->getId();

				$this->cloneStructuralChildrenRecursively(
					$sourceChild,
					(int)$targetChild->getId(),
					(int)$targetRootHolonId,
					(int)$userId,
					$sourceHolonsById,
					$targetHolonsBySourceId,
					$holonIdMap
				);
			}
		}

		protected function initializeStructureFromTemplate(\dbObject\Holon $sourceRootHolon, $userId = 0)
		{
			$source = new self();
			if ($source->load((int)$sourceRootHolon->get('IDorganization'))) {
				$this->setPropertyTypeSettings($source->getPropertyTypeSettings());
				if (empty($this->save()['status'])) return ['status' => false, 'message' => self::uiMessage('impossible_de_copier_les_types_de_proprietes_du_modele')];
				if (!TensionSettings::initializeFromModel((int)$source->getId(), (int)$this->getId())) {
					return ['status' => false, 'message' => self::uiMessage('copy.impossible_de_copier_les_reglages_du_modele')];
				}
			}
			$targetRootHolon = $this->createStructuralRootHolon($userId, $sourceRootHolon);
			if (!$targetRootHolon) {
				return array(
					'status' => false,
'message' => self::uiMessage('l_espace_racine_n_a_pas_pu_etre_cree'),
				);
			}

			$sourceRootHolonId = (int)$sourceRootHolon->getId();
			$targetRootHolonId = (int)$targetRootHolon->getId();
			$sourceHolonsById = array(
				$sourceRootHolonId => $sourceRootHolon,
			);
			$targetHolonsBySourceId = array(
				$sourceRootHolonId => $targetRootHolon,
			);
			$holonIdMap = array(
				$sourceRootHolonId => $targetRootHolonId,
			);
			$propertyIdMap = array();

			$this->cloneStructuralChildrenRecursively(
				$sourceRootHolon,
				$targetRootHolonId,
				$targetRootHolonId,
				(int)$userId,
				$sourceHolonsById,
				$targetHolonsBySourceId,
				$holonIdMap
			);

			foreach ($sourceHolonsById as $sourceHolonId => $sourceHolon) {
				$targetHolon = $targetHolonsBySourceId[$sourceHolonId] ?? null;
				if (!$targetHolon) {
					continue;
				}

				$sourceTemplateId = (int)$sourceHolon->get('IDholon_template');
				$targetTemplateId = 0;
				if ($sourceTemplateId > 0) {
					$targetTemplateId = isset($holonIdMap[$sourceTemplateId])
						? (int)$holonIdMap[$sourceTemplateId]
						: $sourceTemplateId;
				}

				$targetHolon->set('IDholon_template', $targetTemplateId > 0 ? $targetTemplateId : null);
				$targetHolon->save();
			}

			$authorityIdMap = $this->cloneStructuralAuthorities($sourceHolonsById, $targetHolonsBySourceId);

			foreach ($sourceHolonsById as $sourceHolonId => $sourceHolon) {
				$targetHolon = $targetHolonsBySourceId[$sourceHolonId] ?? null;
				if (!$targetHolon) {
					continue;
				}

				$this->cloneStructuralHolonProperties(
					$sourceHolon,
					$targetHolon,
					$sourceRootHolonId,
					$targetRootHolonId,
					$holonIdMap,
					$propertyIdMap,
					$authorityIdMap
				);

				if (!$this->cloneStructuralHolonPermissions($sourceHolon, $targetHolon)) {
					return array(
						'status' => false,
						'message' => self::uiMessage('les_droits_du_modele_n_ont_pas_pu_etre_dupliques'),
					);
				}
			}

			foreach ($targetHolonsBySourceId as $targetHolon) {
				if ($targetHolon instanceof \dbObject\Holon && $targetHolon->isTemplateNode($targetRootHolonId)) {
					$this->normalizeTemplateLocalAuthorities($targetHolon);
					$this->syncTemplateAuthorityInstances($targetHolon);
				}
			}

			return array(
				'status' => true,
				'message' => self::uiMessage('organisation_initialisee_depuis_le_modele_selectionne'),
				'rootHolon' => $targetRootHolon,
			);
		}

		public function initializeStructure($userId = 0, $templateRootHolonId = 0)
		{
			if ((int)$this->getId() <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('l_organisation_demandee_est_introuvable'),
				);
			}

			if ($this->getStructuralRootHolon()) {
				return array(
					'status' => false,
					'message' => self::uiMessage('cette_organisation_a_deja_une_structure'),
				);
			}

			$templateRootHolonId = (int)$templateRootHolonId;
			if (
				$templateRootHolonId <= 0
				&& $this->isDiscoveryMode()
				&& count($this->getStructuralInitializationTemplates()) > 0
			) {
				return array(
					'status' => false,
					'message' => self::uiMessage('choisissez_un_modele_predefini_pour_initialiser_cette_organisation'),
				);
			}

			$pdo = \dbObject\DbObject::getPdo();
			if (!$pdo) {
				return array(
					'status' => false,
					'message' => self::uiMessage('la_connexion_a_la_base_de_donnees_est_indisponible'),
				);
			}

			try {
				$pdo->beginTransaction();

				if ($templateRootHolonId <= 0) {
					$rootHolon = $this->createStructuralRootHolon($userId);
					if (!$rootHolon) {
						throw new \RuntimeException(self::formatLexiconText("Le holon racine n'a pas pu être créé.", $this->getLexicon()));
					}

					$result = array(
						'status' => true,
						'message' => self::uiMessage('organisation_creee'),
						'rootHolon' => $rootHolon,
					);
				} else {
					$templateRootHolon = new \dbObject\Holon();
					if (
						!$templateRootHolon->load($templateRootHolonId)
						|| (int)$templateRootHolon->get('IDtypeholon') !== 4
						|| !(bool)$templateRootHolon->get('active')
						|| !self::isPublicModelRootHolon($templateRootHolon)
					) {
						throw new \RuntimeException(self::uiMessage('copy.le_modele_d_organisation_demande_est_introuvable'));
					}

					$result = $this->initializeStructureFromTemplate($templateRootHolon, $userId);
					if (!($result['status'] ?? false)) {
						throw new \RuntimeException((string)($result['message'] ?? self::uiMessage('copy.le_modele_n_a_pas_pu_etre_duplique')));
					}
				}

				$pdo->commit();
				return $result;
			} catch (\Throwable $exception) {
				if ($pdo->inTransaction()) {
					$pdo->rollBack();
				}

				return array(
					'status' => false,
					'message' => $exception->getMessage(),
				);
			}
		}

		public function containsHolon($holon): bool
		{
			$holonObject = $holon instanceof \dbObject\Holon ? $holon : new \dbObject\Holon();
			if (!($holon instanceof \dbObject\Holon) && !$holonObject->load((int)$holon)) {
				return false;
			}

			if (!(bool)$holonObject->get('active') || !(bool)$holonObject->get('visible')) {
				return false;
			}

			$rootHolon = $this->getEnabledStructuralRootHolon();
			if (!$rootHolon) {
				return false;
			}

			if ((int)$holonObject->get('IDorganization') === (int)$this->getId()) {
				return true;
			}

			return $holonObject->isDescendantOf($rootHolon, true);
		}

		public function getTemplateContextHolon($contextHolonId = 0)
		{
			$rootHolon = $this->getEnabledStructuralRootHolon();
			if (!$rootHolon) {
				return null;
			}

			$contextHolonId = (int)$contextHolonId;
			if ($contextHolonId <= 0 || $contextHolonId === (int)$rootHolon->getId()) {
				return $rootHolon;
			}

			$contextHolon = new \dbObject\Holon();
			if (!$contextHolon->load($contextHolonId) || !$this->containsHolon($contextHolon)) {
				return $rootHolon;
			}

			return $contextHolon;
		}

		public function getTemplateContextPathHolons($contextHolonId = 0)
		{
			$contextHolon = $this->getTemplateContextHolon($contextHolonId);
			if (!$contextHolon) {
				return array();
			}

			return $contextHolon->getPathHolons(true);
		}

		public function getAllTemplateDefinitionHolons()
		{
			$rootHolon = $this->getStructuralRootHolon();
			$templates = array();

			if (!$rootHolon) {
				return $templates;
			}

			$templateCollection = new \dbObject\ArrayHolon();
			$templateCollection->load(array(
				'filter' => 'active = 1'
					. ' and id != ' . (int)$rootHolon->getId()
					. ' and IDholon_org = ' . (int)$rootHolon->getId(),
				'orderBy' => array(
					array('field' => 'IDholon_parent', 'dir' => 'ASC'),
					array('field' => 'IDtypeholon', 'dir' => 'ASC'),
					array('field' => 'templatename', 'dir' => 'ASC'),
					array('field' => 'name', 'dir' => 'ASC'),
					array('field' => 'id', 'dir' => 'ASC'),
				),
			));

			foreach ($templateCollection as $template) {
				if (!$template->isTemplateNode((int)$rootHolon->getId())) {
					continue;
				}

				$templates[] = $template;
			}

			return $templates;
		}

		public function getTemplateDefinitionHolons($contextHolonId = 0)
		{
			$contextHolon = $this->getTemplateContextHolon($contextHolonId);
			if (!$contextHolon) {
				return array();
			}

			$contextId = (int)$contextHolon->getId();
			return array_values(array_filter($this->getAllTemplateDefinitionHolons(), function ($template) use ($contextId) {
				return (int)$template->get('IDholon_parent') === $contextId;
			}));
		}

		public function getAvailableTemplateDefinitionHolons($contextHolonId = 0)
		{
			$pathIds = array_map(function ($holon) {
				return (int)$holon->getId();
			}, $this->getTemplateContextPathHolons($contextHolonId));

			if (count($pathIds) === 0) {
				return array();
			}

			return array_values(array_filter($this->getAllTemplateDefinitionHolons(), function ($template) use ($pathIds) {
				$parent = $template->getParentHolonThroughGroups();
				return $parent instanceof Holon && in_array((int)$parent->getId(), $pathIds, true);
			}));
		}

		protected function collectExportScopeHolonIds(\dbObject\Holon $holon, array &$ids, bool $includeHidden = false)
		{
			$holonId = (int)$holon->getId();
			if ($holonId <= 0 || isset($ids[$holonId])) {
				return;
			}

			$ids[$holonId] = $holonId;
			foreach ($holon->getChildren($includeHidden) as $child) {
				$this->collectExportScopeHolonIds($child, $ids, $includeHidden);
			}
		}

		protected function loadExportHolonById($holonId, array &$cache)
		{
			$holonId = (int)$holonId;
			if ($holonId <= 0) {
				return null;
			}

			if (isset($cache[$holonId])) {
				return $cache[$holonId];
			}

			$holon = new \dbObject\Holon();
			if (!$holon->load($holonId)) {
				$cache[$holonId] = null;
				return null;
			}

			$cache[$holonId] = $holon;
			return $holon;
		}

		protected function addExportHolonIdWithAncestors($holonId, array &$selectedHolonIds, array &$holonCache)
		{
			$current = $this->loadExportHolonById((int)$holonId, $holonCache);
			$guard = 0;

			while ($current instanceof \dbObject\Holon && $guard < 100) {
				$currentId = (int)$current->getId();
				if ($currentId <= 0) {
					break;
				}

				$selectedHolonIds[$currentId] = $currentId;

				$parentId = (int)$current->get('IDholon_parent');
				if ($parentId <= 0) {
					break;
				}

				$current = $this->loadExportHolonById($parentId, $holonCache);
				$guard += 1;
			}
		}

		protected function getStructureCompactExportHolons(\dbObject\Holon $exportRoot, bool $includeHidden = false)
		{
			$rootHolon = $this->getStructuralRootHolon();
			if (!$rootHolon || (int)$exportRoot->getId() <= 0) {
				return array();
			}

			$visibleScopeIds = array();
			$this->collectExportScopeHolonIds($exportRoot, $visibleScopeIds, $includeHidden);

			$pathIds = array_map(function ($holon) {
				return (int)$holon->getId();
			}, $exportRoot->getPathHolons(true));

			$eligibleTemplateContextIds = array();
			foreach (array_merge(array_values($visibleScopeIds), $pathIds) as $holonId) {
				$holonId = (int)$holonId;
				if ($holonId > 0) {
					$eligibleTemplateContextIds[$holonId] = $holonId;
				}
			}

			$selectedHolonIds = array();
			$holonCache = array();

			foreach (array_values($eligibleTemplateContextIds) as $holonId) {
				$this->addExportHolonIdWithAncestors($holonId, $selectedHolonIds, $holonCache);
			}

			$templateById = array();
			foreach ($this->getAllTemplateDefinitionHolons() as $template) {
				$templateById[(int)$template->getId()] = $template;
				$holonCache[(int)$template->getId()] = $template;
			}

			$selectedTemplateIds = array();
			$appendTemplateChain = function ($templateId) use (&$appendTemplateChain, &$selectedTemplateIds, &$selectedHolonIds, &$holonCache, $templateById) {
				$templateId = (int)$templateId;
				if ($templateId <= 0 || isset($selectedTemplateIds[$templateId]) || !isset($templateById[$templateId])) {
					return;
				}

				$template = $templateById[$templateId];
				$selectedTemplateIds[$templateId] = $templateId;
				$selectedHolonIds[$templateId] = $templateId;
				$holonCache[$templateId] = $template;

				$contextHolonId = (int)$template->get('IDholon_parent');
				if ($contextHolonId > 0) {
					$this->addExportHolonIdWithAncestors($contextHolonId, $selectedHolonIds, $holonCache);
				}

				$inheritsFromId = (int)$template->get('IDholon_template');
				if ($inheritsFromId > 0) {
					$appendTemplateChain($inheritsFromId);
				}
			};

			foreach (array_values($eligibleTemplateContextIds) as $holonId) {
				$holon = $this->loadExportHolonById($holonId, $holonCache);
				if (!$holon instanceof \dbObject\Holon) {
					continue;
				}

				$templateId = (int)$holon->get('IDholon_template');
				if ($templateId > 0) {
					$appendTemplateChain($templateId);
				}
			}

			foreach ($templateById as $templateId => $template) {
				$parent = $template->getParentHolonThroughGroups();
				if (isset($eligibleTemplateContextIds[(int)$template->get('IDholon_parent')])
					|| ($parent instanceof Holon && isset($eligibleTemplateContextIds[(int)$parent->getId()]))) {
					$appendTemplateChain($templateId);
				}
			}

			$items = array();
			$organizationRootId = (int)$rootHolon->getId();
			$exportRootId = (int)$exportRoot->getId();

			foreach (array_values($selectedHolonIds) as $holonId) {
				$holon = $this->loadExportHolonById($holonId, $holonCache);
				if (!$holon instanceof \dbObject\Holon) {
					continue;
				}

				$role = 'context_support';
				if ($holonId === $organizationRootId) {
					$role = 'organization_root';
				} elseif (isset($visibleScopeIds[$holonId])) {
					$role = $holonId === $exportRootId ? 'export_root' : 'structure';
				} elseif ($holon->isTemplateNode($organizationRootId)) {
					$role = 'template';
				}

				$items[] = array(
					'holon' => $holon,
					'role' => $role,
					'isScopeRoot' => $holonId === $exportRootId,
				);
			}

			usort($items, function ($left, $right) {
				$leftParentId = (int)$left['holon']->get('IDholon_parent');
				$rightParentId = (int)$right['holon']->get('IDholon_parent');
				if ($leftParentId === $rightParentId) {
					return (int)$left['holon']->getId() <=> (int)$right['holon']->getId();
				}

				return $leftParentId <=> $rightParentId;
			});

			return $items;
		}

		public function getStructureCompactExportData(\dbObject\Holon $exportRoot, bool $includeHidden = false)
		{
			$items = $this->getStructureCompactExportHolons($exportRoot, $includeHidden);
			$rootHolon = $this->getStructuralRootHolon();
			$rootHolonId = $rootHolon ? (int)$rootHolon->getId() : 0;
			$holonRows = array();
			$propertyDefinitionIds = array();
			$authorityRows = array();
			$ruleRows = array();
			$exportedRuleIds = array();

			foreach ($items as $item) {
				$holon = $item['holon'] ?? null;
				if (!$holon instanceof \dbObject\Holon || (int)$holon->getId() <= 0) {
					continue;
				}

				$holonRows[] = $holon->toCompactExportRecord($rootHolonId, array(
					'role' => (string)($item['role'] ?? 'structure'),
					'isScopeRoot' => !empty($item['isScopeRoot']),
				));

				foreach ($holon->getHolonProperties() as $holonProperty) {
					$propertyId = (int)$holonProperty->get('IDproperty');
					if ($propertyId > 0) {
						$propertyDefinitionIds[$propertyId] = $propertyId;
					}
				}

				$authorities = new \dbObject\ArrayAuthority();
				$authorities->loadForHolon((int)$holon->getId());
				foreach ($authorities as $authority) {
					$authorityId = (int)$authority->getId();
					if ($authorityId <= 0) {
						continue;
					}
					$authorityRows[] = array(
						'id' => $authorityId,
						'holonId' => (int)$holon->getId(),
						'parentAuthorityId' => (int)$authority->get('IDauthority_parent'),
						'templateAuthorityId' => (int)$authority->get('IDauthority_template'),
						'label' => (string)$authority->get('label'),
						'description' => (string)$authority->get('description'),
						'isShell' => (bool)$authority->get('is_shell'),
						'isLocal' => (bool)$authority->get('is_local'),
						'templateOriginLost' => (bool)$authority->get('template_origin_lost'),
					);

					$authorityRules = new \dbObject\ArrayRule();
					$authorityRules->loadForAuthority($authorityId);
					foreach ($authorityRules as $rule) {
						$ruleId = (int)$rule->getId();
						if ($ruleId <= 0 || isset($exportedRuleIds[$ruleId])) {
							continue;
						}
						$exportedRuleIds[$ruleId] = true;
						$ruleRows[] = array(
							'id' => $ruleId,
							'authorityId' => $authorityId,
							'title' => (string)$rule->get('title'),
							'intention' => (string)$rule->get('intention'),
							'description' => (string)$rule->get('description'),
							'scope' => (string)$rule->get('scope'),
							'reviewDate' => $rule->get('review_date') instanceof \DateTimeInterface ? $rule->get('review_date')->format('Y-m-d') : (string)$rule->get('review_date'),
							'expirationDate' => $rule->get('expiration_date') instanceof \DateTimeInterface ? $rule->get('expiration_date')->format('Y-m-d') : (string)$rule->get('expiration_date'),
						);
					}
				}

				$localRules = new \dbObject\ArrayRule();
				$localRules->loadForHolon((int)$holon->getId());
				foreach ($localRules as $rule) {
					$ruleId = (int)$rule->getId();
					if ($ruleId <= 0 || isset($exportedRuleIds[$ruleId])) {
						continue;
					}
					$exportedRuleIds[$ruleId] = true;
					$ruleRows[] = array(
						'id' => $ruleId,
						'holonId' => (int)$holon->getId(),
						'title' => (string)$rule->get('title'),
						'intention' => (string)$rule->get('intention'),
						'description' => (string)$rule->get('description'),
						'scope' => \dbObject\Rule::normalizeScope($rule->get('scope')),
						'reviewDate' => $rule->get('review_date') instanceof \DateTimeInterface ? $rule->get('review_date')->format('Y-m-d') : (string)$rule->get('review_date'),
						'expirationDate' => $rule->get('expiration_date') instanceof \DateTimeInterface ? $rule->get('expiration_date')->format('Y-m-d') : (string)$rule->get('expiration_date'),
					);
				}
			}

			$propertyDefinitions = array();
			foreach (array_values($propertyDefinitionIds) as $propertyId) {
				$property = new \dbObject\Property();
				if (!$property->load($propertyId)) {
					continue;
				}

				$definition = array(
					'id' => (int)$property->getId(),
					'name' => (string)$property->get('name'),
					'shortname' => (string)$property->get('shortname'),
					'formatId' => (int)$property->get('IDpropertyformat'),
				);

				$definition['type'] = Property::normalizeType($property->get('type'));
				if (trim((string)$property->get('listitemtype')) !== '') {
					$definition['listItemType'] = (string)$property->get('listitemtype');
				}

				$listHolonTypeIds = \dbObject\Property::parseHolonTypeIds($property->get('listholontypeids'));
				if (count($listHolonTypeIds) > 0) {
					$definition['listHolonTypeIds'] = $listHolonTypeIds;
				}

				if ((int)$property->get('position') > 0) {
					$definition['position'] = (int)$property->get('position');
				}

				if (!(bool)$property->get('active')) {
					$definition['active'] = false;
				}

				$propertyDefinitions[] = $definition;
			}

			usort($holonRows, function ($left, $right) {
				$leftParentId = (int)($left['parentId'] ?? 0);
				$rightParentId = (int)($right['parentId'] ?? 0);
				if ($leftParentId === $rightParentId) {
					return (int)($left['id'] ?? 0) <=> (int)($right['id'] ?? 0);
				}

				return $leftParentId <=> $rightParentId;
			});

			usort($propertyDefinitions, function ($left, $right) {
				return (int)($left['id'] ?? 0) <=> (int)($right['id'] ?? 0);
			});

			$holonRowsById = array();
			foreach ($holonRows as $row) {
				$holonRowsById[(int)$row['id']] = $row;
			}

			$childrenByParentId = array();
			foreach ($holonRows as $row) {
				$parentId = (int)($row['parentId'] ?? 0);
				if ($parentId <= 0 || !isset($holonRowsById[$parentId])) {
					continue;
				}

				if (!isset($childrenByParentId[$parentId])) {
					$childrenByParentId[$parentId] = array();
				}

				$childrenByParentId[$parentId][] = (int)$row['id'];
			}

			$buildNode = function ($holonId) use (&$buildNode, $holonRowsById, $childrenByParentId) {
				if (!isset($holonRowsById[$holonId])) {
					return null;
				}

				$node = $holonRowsById[$holonId];
				unset($node['parentId']);

				if (isset($childrenByParentId[$holonId])) {
					$children = array();
					foreach ($childrenByParentId[$holonId] as $childId) {
						$childNode = $buildNode((int)$childId);
						if (is_array($childNode)) {
							$children[] = $childNode;
						}
					}

					if (count($children) > 0) {
						$node['children'] = $children;
					}
				}

				return $node;
			};

			$holonTree = array();
			foreach ($holonRows as $row) {
				$holonId = (int)($row['id'] ?? 0);
				$parentId = (int)($row['parentId'] ?? 0);
				if ($holonId <= 0) {
					continue;
				}

				if ($parentId > 0 && isset($holonRowsById[$parentId])) {
					continue;
				}

				$node = $buildNode($holonId);
				if (is_array($node)) {
					$holonTree[] = $node;
				}
			}

			return array(
				'holons' => $holonTree,
				'propertyDefinitions' => $propertyDefinitions,
				'propertyTypes' => $this->getPropertyTypeSettings(),
				'authorities' => $authorityRows,
				'rules' => $ruleRows,
			);
		}

		public function isTemplateAvailableInContext(\dbObject\Holon $template, $contextHolonId = 0)
		{
			$rootHolon = $this->getStructuralRootHolon();
			if (!$rootHolon || !$template->isTemplateNode((int)$rootHolon->getId())) {
				return false;
			}

			$pathIds = array_map(function ($holon) {
				return (int)$holon->getId();
			}, $this->getTemplateContextPathHolons($contextHolonId));

			$parent = $template->getParentHolonThroughGroups();
			return $parent instanceof Holon && in_array((int)$parent->getId(), $pathIds, true);
		}

		protected function holonUsesTemplateDefinition(\dbObject\Holon $holon, $templateId)
		{
			return in_array((int)$templateId, $holon->getTemplateLineageIds(), true);
		}

		protected function getTemplateDefinitionInstanceHolons(\dbObject\Holon $template)
		{
			$rootHolon = $this->getStructuralRootHolon();
			$templateId = (int)$template->getId();
			$instances = array();
			if (!$rootHolon || $templateId <= 0) {
				return $instances;
			}

			$holons = new \dbObject\ArrayHolon();
			$holons->load(array(
				'where' => array(
					array('field' => 'active', 'value' => 1),
					array('field' => 'IDholon_org', 'value' => (int)$rootHolon->getId()),
				),
			));

			foreach ($holons as $holon) {
				if (
					$holon->isTemplateNode((int)$rootHolon->getId())
					|| !$this->holonUsesTemplateDefinition($holon, $templateId)
				) {
					continue;
				}

				$instances[] = $holon;
			}

			return $instances;
		}

		public function getTemplateDefinitionDestinationCatalog(?\dbObject\Holon $template = null)
		{
			$rootHolon = $this->getStructuralRootHolon();
			if (!$rootHolon) {
				return array();
			}

			$allowedDestinationIds = null;
			if ($template instanceof \dbObject\Holon && (int)$template->getId() > 0) {
				foreach ($this->getTemplateDefinitionInstanceHolons($template) as $instance) {
					$instancePathIds = array();
					foreach ($instance->getPathHolons(true) as $pathHolon) {
						if (!$pathHolon->isTemplateNode((int)$rootHolon->getId())) {
							$instancePathIds[(int)$pathHolon->getId()] = true;
						}
					}

					if ($allowedDestinationIds === null) {
						$allowedDestinationIds = $instancePathIds;
					} else {
						$allowedDestinationIds = array_intersect_key($allowedDestinationIds, $instancePathIds);
					}
				}
			}

			$destinations = array();
			$collectDestinations = function (\dbObject\Holon $holon, array $pathLabels) use (&$collectDestinations, &$destinations, $allowedDestinationIds, $rootHolon) {
				if ($holon->isTemplateNode((int)$rootHolon->getId())) {
					return;
				}

				$holonId = (int)$holon->getId();
				$isTemplateDestination = in_array((int)$holon->get('IDtypeholon'), array(2, 4), true);
				$holonName = trim((string)$holon->getDisplayName());
				if ($holonName !== '') {
					$pathLabels[] = $holonName;
				}

				if ($isTemplateDestination && ($allowedDestinationIds === null || isset($allowedDestinationIds[$holonId])) && $holon->canEdit()) {
					$destinations[] = array(
						'id' => $holonId,
						'parentId' => (int)$holon->get('IDholon_parent'),
						'name' => $holonName,
						'label' => $holon->getTemplateLabel(),
						'pathLabel' => implode(' > ', $pathLabels),
					);
				}

				foreach ($holon->getChildren() as $childHolon) {
					$collectDestinations($childHolon, $pathLabels);
				}
			};
			$collectDestinations($rootHolon, array());

			usort($destinations, static function (array $left, array $right) {
				return strcasecmp((string)$left['pathLabel'], (string)$right['pathLabel']);
			});

			return $destinations;
		}

		protected function buildEditorPropertyFormats($formats)
		{
			$formatMap = array();

			if ($formats) {
				foreach ($formats as $format) {
					$formatId = (int)$format->getId();
					if ($formatId <= 0) {
						continue;
					}

					$formatMap[$formatId] = array(
						'id' => $formatId,
						'name' => (string)$format->get('name'),
					);
				}
			}

			foreach (\dbObject\PropertyFormat::getBuiltinFormats() as $builtinFormat) {
				$formatId = (int)$builtinFormat['id'];
				if ($formatId <= 0) {
					continue;
				}

				if (!isset($formatMap[$formatId]) || trim((string)$formatMap[$formatId]['name']) === '') {
					$formatMap[$formatId] = array(
						'id' => $formatId,
						'name' => (string)$builtinFormat['name'],
					);
				}
			}

			ksort($formatMap);
			return array_values($formatMap);
		}

		protected function normalizeTemplateEditorScope($scope = 'contextual')
		{
			$scope = strtolower(trim((string)$scope));
			if ($scope === 'global') {
				$scope = 'descendants';
			}
			return in_array($scope, array('contextual', 'children', 'descendants'), true) ? $scope : 'contextual';
		}

		protected function filterPropertyTypesForEditor(array $data): array
		{
			foreach ($data as $key => $value) {
				if (!is_array($value)) continue;
				$data[$key] = $key === 'properties'
					? Property::filterEnabledDefinitions($value, $this->getLexicon())
					: $this->filterPropertyTypesForEditor($value);
			}
			return $data;
		}

		public function getPermissionEditorCatalog()
		{
			return \dbObject\Permission::getEditorCatalog(
				$this->getLexicon(),
				$this->getEnabledApplicationHashes(null, true)
			);
		}

		protected function syncEditorPermissionAssignments(int $holonId, array $payload): bool
		{
			$editableKeys = array_column($this->getPermissionEditorCatalog(), 'key');
			if (isset($payload['editablePermissionKeys']) && is_array($payload['editablePermissionKeys'])) {
				// An application may have been reactivated since this editor was opened.
				$editableKeys = array_values(array_intersect($editableKeys, array_filter($payload['editablePermissionKeys'], 'is_string')));
			}
			return \dbObject\HolonPermission::syncAssignmentsForHolon(
				$holonId,
				is_array($payload['permissions'] ?? null) ? $payload['permissions'] : array(),
				null,
				$editableKeys
			);
		}

		public function getHolonTemplateEditorData($contextHolonId = 0, $scope = 'contextual')
		{
			$scope = $this->normalizeTemplateEditorScope($scope);
			$rootHolon = $this->getStructuralRootHolon();
			$contextHolon = $this->getTemplateContextHolon($contextHolonId);
			if (!$rootHolon) {
				return array(
					'organizationId' => (int)$this->getId(),
					'organizationName' => (string)$this->get('name'),
					'scope' => $scope,
					'rootHolonId' => 0,
					'contextHolonId' => 0,
					'contextHolonName' => '',
					'contextHolonLabel' => '',
					'types' => array(),
					'formats' => array(),
					'listItemTypes' => \dbObject\Property::getTemplateListItemTypeOptions(),
					'permissionCatalog' => $this->getPermissionEditorCatalog(),
					'permissionRanges' => \dbObject\HolonPermission::getEditorRangeCatalog(),
					'templateCatalog' => array(),
					'definitionHolonCatalog' => array(),
					'projectCatalog' => array(),
					'projectCatalogs' => array(),
					'authorityCatalog' => array(),
					'authorityParentCatalog' => array(),
					'authorityCanCreateRoot' => true,
					'templates' => array(),
				);
			}

			$types = new \dbObject\ArrayTypeHolon();
			$types->load(array(
				'orderBy' => array(
					array('field' => 'id', 'dir' => 'ASC'),
				),
			));

			$formats = new \dbObject\ArrayPropertyFormat();
			$formats->load(array(
				'orderBy' => array(
					array('field' => 'id', 'dir' => 'ASC'),
				),
			));

			$data = array(
				'organizationId' => (int)$this->getId(),
				'organizationName' => (string)$this->get('name'),
				'scope' => $scope,
				'rootHolonId' => (int)$rootHolon->getId(),
				'contextHolonId' => $contextHolon ? (int)$contextHolon->getId() : 0,
				'contextHolonName' => $contextHolon ? $contextHolon->getDisplayName() : '',
				'contextHolonLabel' => $contextHolon ? $contextHolon->getTemplateLabel() : '',
				'types' => array(),
				'formats' => array(),
				'listItemTypes' => \dbObject\Property::getTemplateListItemTypeOptions(),
				'permissionCatalog' => $this->canManagePermissionAssignments() ? $this->getPermissionEditorCatalog() : array(),
				'permissionRanges' => $this->canManagePermissionAssignments() ? \dbObject\HolonPermission::getEditorRangeCatalog() : array(),
				'templateCatalog' => array(),
				'definitionHolonCatalog' => $this->getTemplateDefinitionDestinationCatalog(),
				'projectCatalog' => $this->getProjectListEditorCatalog($contextHolon),
				'projectCatalogs' => $this->getProjectListEditorCatalogs($contextHolon),
				'authorityCatalog' => $this->getAuthorityListEditorCatalog(),
				'authorityParentCatalog' => array(),
				'authorityCanCreateRoot' => true,
				'templates' => array(),
				'propertyTypes' => Property::getTypeOptions($this->getLexicon(), $contextHolon),
				'canAddTemplateProperties' => $contextHolon ? Property::canCreateAnyType($contextHolon) : false,
			);
			foreach ($data['definitionHolonCatalog'] as &$destination) {
				$destinationHolon = new Holon();
				$destination['propertyTypes'] = $destinationHolon->load((int)$destination['id'])
					? Property::getTypeOptions($this->getLexicon(), $destinationHolon)
					: [];
			}
			unset($destination);

			foreach ($types as $type) {
				$typeId = (int)$type->getId();
				$data['types'][] = array(
					'id' => $typeId,
					'name' => $this->getHolonTypeLabelForEditor($typeId),
					'hasTemplate' => (bool)$type->get('hastemplate'),
					'hasChild' => (bool)$type->get('haschild'),
				);
			}

			$data['formats'] = $this->buildEditorPropertyFormats($formats);

			$templateCatalogSource = $scope === 'descendants'
				? $this->getAllTemplateDefinitionHolons()
				: $this->getAvailableTemplateDefinitionHolons($contextHolon ? (int)$contextHolon->getId() : 0);
			$scopeContextHolonIds = $contextHolon ? array((int)$contextHolon->getId()) : array();
			if ($scope === 'children' && $contextHolon) {
				$scopeContextHolonIds = array((int)$contextHolon->getId());
				foreach ($contextHolon->getChildren() as $childHolon) {
					if (!$childHolon->isTemplateNode((int)$rootHolon->getId())) {
						$scopeContextHolonIds[] = (int)$childHolon->getId();
					}
				}
			} elseif ($scope === 'descendants' && $contextHolon) {
				$scopeContextHolonIds = array();
				$collectStructuralHolonIds = function ($holon) use (&$collectStructuralHolonIds, &$scopeContextHolonIds, $rootHolon) {
					$holonId = (int)$holon->getId();
					if ($holonId <= 0 || in_array($holonId, $scopeContextHolonIds, true)) {
						return;
					}
					$scopeContextHolonIds[] = $holonId;
					foreach ($holon->getChildren() as $childHolon) {
						if (!$childHolon->isTemplateNode((int)$rootHolon->getId())) {
							$collectStructuralHolonIds($childHolon);
						}
					}
				};
				$collectStructuralHolonIds($contextHolon);
			}
			$scopeContextHolonIdMap = count($scopeContextHolonIds) > 0
				? array_fill_keys(array_map('intval', $scopeContextHolonIds), true)
				: array();
			$templateTreeSource = array_values(array_filter($this->getAllTemplateDefinitionHolons(), function ($template) use ($scopeContextHolonIdMap) {
				foreach (array_keys($scopeContextHolonIdMap) as $contextId) {
					if ($template->isChildOfThroughGroups($contextId)) return true;
				}
				return false;
			}));
			$definitionHolonMetaCache = array();

			$resolveDefinitionHolonMeta = function ($definitionHolonId) use (&$definitionHolonMetaCache) {
				$definitionHolonId = (int)$definitionHolonId;
				if ($definitionHolonId <= 0) {
					return array(
						'id' => 0,
						'name' => '',
						'label' => '',
					);
				}

				if (isset($definitionHolonMetaCache[$definitionHolonId])) {
					return $definitionHolonMetaCache[$definitionHolonId];
				}

				$definitionHolon = new \dbObject\Holon();
				if (!$definitionHolon->load($definitionHolonId)) {
					$definitionHolonMetaCache[$definitionHolonId] = array(
						'id' => $definitionHolonId,
						'name' => '',
						'label' => '',
					);
					return $definitionHolonMetaCache[$definitionHolonId];
				}

				$definitionHolonMetaCache[$definitionHolonId] = array(
					'id' => $definitionHolonId,
					'name' => $definitionHolon->getDisplayName(),
					'label' => $definitionHolon->getTemplateLabel(),
				);
				return $definitionHolonMetaCache[$definitionHolonId];
			};

			$templateNodes = array();
			$childrenByParent = array();
			foreach ($templateCatalogSource as $template) {
				$definitionHolonMeta = $resolveDefinitionHolonMeta((int)$template->get('IDholon_parent'));
				$templateAdminBounds = $template->getEffectiveTemplateAdminBounds();
				$definitionHolonIds = array_map(function (array $destination) {
					return (int)$destination['id'];
				}, $this->getTemplateDefinitionDestinationCatalog($template));

				$data['templateCatalog'][] = array_merge(array(
					'id' => (int)$template->getId(),
					'name' => $template->getDisplayName(),
					'typeId' => (int)$template->get('IDtypeholon'),
					'typeLabel' => $template->getTypeLabel(),
					'color' => (string)$template->get('color'),
					'unassignedColor' => (string)$template->get('color_unassigned'),
					'visible' => (bool)$template->get('visible'),
					'mandatory' => (bool)$template->get('mandatory'),
					'lockedName' => (bool)$template->get('lockedname'),
					'unique' => (bool)$template->get('unique'),
					'link' => (bool)$template->get('link'),
					'adminParent' => (bool)$template->get('adminparent'),
					'adminMin' => $templateAdminBounds['min'],
					'adminMax' => $templateAdminBounds['max'],
					'lockedAdminMin' => !empty($templateAdminBounds['minLocked']),
					'lockedAdminMax' => !empty($templateAdminBounds['maxLocked']),
					'inheritsFromId' => (int)$template->get('IDholon_template'),
					'definedInId' => (int)$definitionHolonMeta['id'],
					'definedInName' => (string)$definitionHolonMeta['name'],
					'definedInLabel' => (string)$definitionHolonMeta['label'],
					'definitionHolonIds' => $definitionHolonIds,
					'properties' => $template->getTemplatePropertyDefinitions(),
				), $this->getHolonIllustrationData($template));
			}

			foreach ($templateTreeSource as $template) {
				$templateNode = $template->toTemplateEditorNodeArray((int)$rootHolon->getId());
				$templateNode['canAddProperties'] = Property::canCreateAnyType($template);
				$templateNode['propertyTypes'] = Property::getTypeOptions($this->getLexicon(), $template);
				$templateNode['definitionHolonIds'] = array_map(function (array $destination) use ($template) {
					return (int)$destination['id'];
				}, $this->getTemplateDefinitionDestinationCatalog($template));
				$definitionHolonMeta = $resolveDefinitionHolonMeta((int)$template->get('IDholon_parent'));
				$templateNode['definedInId'] = (int)$definitionHolonMeta['id'];
				$templateNode['definedInName'] = (string)$definitionHolonMeta['name'];
				$templateNode['definedInLabel'] = (string)$definitionHolonMeta['label'];
				$templateNodes[(int)$template->getId()] = $templateNode;
				$parentId = (int)$templateNode['inheritsFromId'];

				if (!isset($childrenByParent[$parentId])) {
					$childrenByParent[$parentId] = array();
				}

				$childrenByParent[$parentId][] = (int)$template->getId();
			}

			$buildTemplateBranch = function ($parentId) use (&$buildTemplateBranch, $childrenByParent, $templateNodes) {
				$branch = array();
				if (!isset($childrenByParent[$parentId])) {
					return $branch;
				}

				foreach ($childrenByParent[$parentId] as $childId) {
					if (!isset($templateNodes[$childId])) {
						continue;
					}

					$node = $templateNodes[$childId];
					$node['children'] = $buildTemplateBranch($childId);
					$branch[] = $node;
				}

				return $branch;
			};

			$data['templates'] = $buildTemplateBranch(0);

			foreach ($templateNodes as $templateId => $templateNode) {
				$parentId = (int)$templateNode['inheritsFromId'];
				if ($parentId === 0 || isset($templateNodes[$parentId])) {
					continue;
				}

				$templateNode['children'] = $buildTemplateBranch((int)$templateId);
				$data['templates'][] = $templateNode;
			}

			return $this->filterPropertyTypesForEditor($data);
		}

		protected function buildHolonDefinitionEditorNode(\dbObject\Holon $holon, $rootHolonId)
		{
			$node = $holon->toTemplateEditorNodeArray((int)$rootHolonId);
			$node['fullName'] = (string)$holon->get('nomcomplet');
			$node['properties'] = array_map(function ($property) use ($holon) {
				$property['canEditValue'] = empty($property['effectiveLocked'])
					&& $holon->isAllowed(Property::permissionKey('EDIT', $property['type'] ?? null), false);
				$property['canDelete'] = empty($property['inheritedMandatory'])
					&& $holon->isAllowed(Property::permissionKey('DELETE', $property['type'] ?? null), false);
				return $property;
			}, $holon->getTemplatePropertyDefinitions());
			$node['children'] = array();
			$node['canAddProperties'] = Property::canCreateAnyType($holon);
			$node['propertyTypes'] = Property::getTypeOptions($this->getLexicon(), $holon);

			return $node;
		}

		protected function normalizePropertyDefinitionForPermission(array $definition, $position)
		{
			$formatId = (int)($definition['formatId'] ?? 0);
			$value = \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $definition['value'] ?? '');
			if (!\dbObject\PropertyFormat::isHtmlFormat($formatId)) {
				$value = trim((string)$value);
			}

			$listHolonTypeIds = \dbObject\Property::parseHolonTypeIds($definition['listHolonTypeIds'] ?? array());
			sort($listHolonTypeIds);

			return array(
				'type' => Property::normalizeType($definition['type'] ?? null),
				'name' => trim((string)($definition['name'] ?? '')),
				'shortname' => (string)($definition['shortname'] ?? ''),
				'formatId' => $formatId,
				'listItemType' => \dbObject\Property::normalizeTemplateListItemType($definition['listItemType'] ?? ''),
				'listHolonTypeIds' => $listHolonTypeIds,
				'mandatory' => !empty($definition['mandatory']),
				'locked' => !empty($definition['locked']),
				'value' => $value,
				'position' => (int)$position,
			);
		}

		protected function getPropertyDefinitionPermissionOperations(array $existingDefinitions, array $submittedDefinitions, array $inheritedDefinitions = [])
		{
			$existingIds = array_column($existingDefinitions, 'id');
			foreach ($inheritedDefinitions as $definition) {
				if (!in_array($definition['id'], $existingIds)) {
					$definition['isInherited'] = true;
					$definition['isLocal'] = false;
					$existingDefinitions[] = $definition;
				}
			}
			$lexicon = $this->getLexicon();
			$disabledIds = [];
			foreach ($existingDefinitions as $definition) {
				if (!Property::isTypeEnabled($definition['type'] ?? null, $lexicon)) $disabledIds[(int)$definition['id']] = true;
			}
			$submittedDefinitions = array_values(array_filter($submittedDefinitions, static fn($definition) => !isset($disabledIds[(int)($definition['id'] ?? 0)])));
			foreach ($submittedDefinitions as $definition) {
				if (!in_array($definition['type'] ?? 'type1', Property::TYPES, true) || !Property::isTypeEnabled($definition['type'] ?? null, $lexicon)) return ['INVALID_PROPERTY_TYPE'];
			}
			$existingDefinitions = Property::filterEnabledDefinitions($existingDefinitions, $lexicon);
			$submittedOrder = [];
			foreach ($submittedDefinitions as $definition) {
				if (!is_array($definition) || !in_array($definition['type'] ?? 'type1', Property::TYPES, true)) {
					return ['INVALID_PROPERTY_TYPE'];
				}
				$id = (int)($definition['id'] ?? 0);
				if ($id > 0) {
					if (isset($submittedOrder[$id])) { return ['INVALID_PROPERTY_DEFINITION']; }
					$submittedOrder[$id] = count($submittedOrder);
				}
			}
			$existingById = array();
			foreach (array_values($existingDefinitions) as $position => $definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId > 0) {
					$existingById[$propertyId] = array(
						'definition' => $definition,
						'position' => count(array_intersect_key($existingById, $submittedOrder)),
					);
				}
			}

			$operations = array();
			$submittedIds = array();
			$retainedPosition = 0;
			foreach (array_values($submittedDefinitions) as $position => $definition) {
				if (!is_array($definition) || trim((string)($definition['name'] ?? '')) === '') {
					continue;
				}

				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId <= 0 || !isset($existingById[$propertyId])) {
					if ($propertyId > 0) { return ['INVALID_PROPERTY_DEFINITION']; }
					$operations[Property::permissionKey('CREATE', $definition['type'] ?? null)] = true;
					continue;
				}

				$submittedIds[$propertyId] = true;
				$previous = $existingById[$propertyId]['definition'];
				// Older editors omit the internal name; omission preserves it.
				$definition['shortname'] = $definition['shortname'] ?? ($previous['shortname'] ?? '');
				if (!empty($previous['isInherited'])) {
					$before = $this->normalizePropertyDefinitionForPermission($previous, 0);
					$after = $this->normalizePropertyDefinitionForPermission($definition, 0);
					foreach (['type', 'name', 'shortname', 'formatId', 'listItemType', 'listHolonTypeIds'] as $field) {
						if ($before[$field] !== $after[$field]) { return ['INVALID_PROPERTY_DEFINITION']; }
					}
				}
				if (!empty($previous['inheritedLocked']) && (string)($previous['value'] ?? '') !== (string)($definition['value'] ?? '')) {
					return ['INVALID_PROPERTY_DEFINITION'];
				}
				$before = $this->normalizePropertyDefinitionForPermission($previous, $existingById[$propertyId]['position']);
				$after = $this->normalizePropertyDefinitionForPermission($definition, $retainedPosition);
				// Compare content in the original format: changing format is a structure operation.
				$submittedContent = $this->normalizePropertyDefinitionForPermission(array_replace($definition, ['formatId' => $previous['formatId'] ?? 0]), 0);
				if ($before['value'] !== $submittedContent['value']) {
					$operations[Property::permissionKey('EDIT', $previous['type'] ?? null)] = true;
				}
				unset($before['value'], $after['value']);
				if ($before !== $after) {
					$operations[Property::permissionKey('CREATE', $previous['type'] ?? null)] = true;
					if (Property::normalizeType($previous['type'] ?? null) !== Property::normalizeType($definition['type'] ?? null)) {
						$operations[Property::permissionKey('CREATE', $definition['type'] ?? null)] = true;
					}
				}
				$retainedPosition++;
			}

			foreach ($existingById as $propertyId => $existing) {
				if (!isset($submittedIds[$propertyId])) {
					if (!empty($existing['definition']['inheritedMandatory'])) { return ['INVALID_PROPERTY_DEFINITION']; }
					$operations[Property::permissionKey('DELETE', $existing['definition']['type'] ?? null)] = true;
				}
			}

			return array_keys($operations);
		}

		protected function getRemovedPropertyDefinitionIds(array $payload)
		{
			$removedPropertyIds = array();
			foreach (is_array($payload['removedPropertyIds'] ?? null) ? $payload['removedPropertyIds'] : array() as $propertyId) {
				$propertyId = (int)$propertyId;
				if ($propertyId > 0) {
					$removedPropertyIds[$propertyId] = true;
				}
			}

			return $removedPropertyIds;
		}

		protected function excludeRemovedPropertyDefinitions(array $definitions, array $removedPropertyIds)
		{
			if (count($removedPropertyIds) === 0) {
				return array_values($definitions);
			}

			return array_values(array_filter($definitions, function ($definition) use ($removedPropertyIds) {
				return !is_array($definition) || !isset($removedPropertyIds[(int)($definition['id'] ?? 0)]);
			}));
		}

		protected function canUsePropertyPermission(Holon $context, string $permissionKey, int $collectiveHolonId = 0, bool $creatingHolon = false): bool
		{
			if (preg_match('/_TYPE([1-5])_PROPERTIES$/', $permissionKey, $matches) && !Property::isTypeEnabled('type' . $matches[1], $this->getLexicon())) return false;
			if ($collectiveHolonId === 0 && $creatingHolon && preg_match('/^CAN_(CREATE|EDIT|DELETE)_(TYPE[1-9][0-9]*)_PROPERTIES$/', $permissionKey, $matches)) {
				return $context->canUsePropertyPermission($matches[1], strtolower($matches[2]), true);
			}
			return $collectiveHolonId === 0
				? $context->isAllowed($permissionKey, false)
				: ($collectiveHolonId > 0 && HolonPermission::holonHasCollectivePermissionForHolonContext((int)$this->getId(), $collectiveHolonId, $permissionKey, (int)$context->getId(), $creatingHolon));
		}

		protected function canApplyPropertyDefinitionChanges(\dbObject\Holon $permissionHolon, array $operations, $propertyScope, int $collectiveHolonId = 0, bool $creatingHolon = false)
		{
			foreach ($operations as $permissionKey) {
				if (str_starts_with($permissionKey, 'INVALID_')) {
					return ['status' => false, 'message' => self::uiMessage('type_ou_definition_de_propriete_invalide')];
				}
				if (!$this->canUsePropertyPermission($permissionHolon, $permissionKey, $collectiveHolonId, $creatingHolon)) {
					return ['status' => false, 'message' => 'Droit requis : ' . $permissionKey . '.'];
				}
			}

			return array('status' => true);
		}

		protected function canEditSubmittedTemplatePropertyValues(\dbObject\Holon $holon, \dbObject\Holon $permissionHolon, array $submittedValuesByPropertyId, array $propertyDefinitions, $permissionKey = 'CAN_EDIT_HOLON', int $collectiveHolonId = 0)
		{
			$existingValuesByPropertyId = array();
			if ((int)$holon->getId() > 0) {
				foreach ($holon->getHolonProperties() as $holonProperty) {
					$existingValuesByPropertyId[(int)$holonProperty->get('IDproperty')] = $holonProperty->get('value');
				}
			}

			foreach ($propertyDefinitions as $definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				$formatId = (int)($definition['formatId'] ?? 0);
				if ($propertyId <= 0 || !array_key_exists($propertyId, $submittedValuesByPropertyId)) {
					continue;
				}

				$submittedValue = \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $submittedValuesByPropertyId[$propertyId]);
				$existingValue = \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $existingValuesByPropertyId[$propertyId] ?? '');
				if (!\dbObject\PropertyFormat::isHtmlFormat($formatId)) {
					$submittedValue = trim((string)$submittedValue);
					$existingValue = trim((string)$existingValue);
				}

				if ($submittedValue === $existingValue) {
					continue;
				}

				if (!empty($definition['effectiveLocked'])) {
					return array(
						'status' => false,
						'message' => self::uiMessage('cette_propriete_heritee_est_verrouillee'),
					);
				}

				// Les valeurs locales utilisent le type de la definition persistee.
				if ($this->canUsePropertyPermission($permissionHolon, Property::permissionKey('EDIT', $definition['type'] ?? null), $collectiveHolonId, $permissionKey === 'CAN_ADD_HOLON')) {
					continue;
				}

				return array(
					'status' => false,
'message' => self::uiMessage('vous_n_avez_pas_les_droits_pour_modifier_cet_espace'),
				);
			}

			return array('status' => true);
		}

		public function getHolonDefinitionEditorData($holonId = 0)
		{
			$rootHolon = $this->getStructuralRootHolon();
			$holonId = (int)$holonId;

			if (!$rootHolon || $holonId <= 0) {
				return null;
			}

			$holon = new \dbObject\Holon();
			if (
				!$holon->load($holonId)
				|| !$this->containsHolon($holon)
				|| (int)$holon->getId() !== (int)$rootHolon->getId()
				|| (int)$holon->get('IDtypeholon') !== 4
			) {
				return null;
			}

			$types = new \dbObject\ArrayTypeHolon();
			$types->load(array(
				'orderBy' => array(
					array('field' => 'id', 'dir' => 'ASC'),
				),
			));

			$formats = new \dbObject\ArrayPropertyFormat();
			$formats->load(array(
				'orderBy' => array(
					array('field' => 'id', 'dir' => 'ASC'),
				),
			));

			$data = array(
				'organizationId' => (int)$this->getId(),
				'organizationName' => (string)$this->get('name'),
				'rootHolonId' => (int)$rootHolon->getId(),
				'contextHolonId' => (int)$holon->getId(),
				'contextHolonName' => $holon->getDisplayName(),
				'contextHolonLabel' => $holon->getTypeLabel(),
				'editorMode' => 'holon-definition',
				'canEditHolonFields' => $holon->isAllowed('CAN_EDIT_HOLON', false),
				'targetHolonId' => (int)$holon->getId(),
				'types' => array(),
				'formats' => array(),
				'listItemTypes' => \dbObject\Property::getTemplateListItemTypeOptions(),
				'permissionCatalog' => $this->canManagePermissionAssignments() ? $this->getPermissionEditorCatalog() : array(),
				'permissionRanges' => $this->canManagePermissionAssignments() ? \dbObject\HolonPermission::getEditorRangeCatalog() : array(),
				'templateCatalog' => array(),
				'projectCatalog' => $this->getProjectListEditorCatalog($holon),
				'projectCatalogs' => $this->getProjectListEditorCatalogs($holon),
				'authorityCatalog' => $this->getAuthorityListEditorCatalog(),
				'authorityParentCatalog' => array(),
				'authorityCanCreateRoot' => true,
				'templates' => array(
					$this->buildHolonDefinitionEditorNode($holon, (int)$rootHolon->getId()),
				),
			);

			foreach ($types as $type) {
				$typeId = (int)$type->getId();
				$data['types'][] = array(
					'id' => $typeId,
					'name' => $this->getHolonTypeLabelForEditor($typeId),
					'hasTemplate' => (bool)$type->get('hastemplate'),
					'hasChild' => (bool)$type->get('haschild'),
				);
			}

			$data['formats'] = $this->buildEditorPropertyFormats($formats);

			return $this->filterPropertyTypesForEditor($data);
		}

		// Construit liste holons
		protected function buildSelectableHolonCatalog(\dbObject\Holon $holon, array &$catalog, $rootHolonId, array $path = array())
		{
			$rootHolonId = (int)$rootHolonId;
			if ((int)$holon->getId() !== $rootHolonId && $holon->isTemplateNode($rootHolonId)) {
				return;
			}

			$currentPath = $path;
			$currentPath[] = $holon->getDisplayName();

			$catalog[] = array(
				'id' => (int)$holon->getId(),
				'name' => $holon->getDisplayName(),
				'typeId' => (int)$holon->get('IDtypeholon'),
				'typeLabel' => $holon->getTypeLabel(),
				'pathLabel' => implode(' > ', $currentPath),
			);

			foreach ($holon->getChildren() as $child) {
				$this->buildSelectableHolonCatalog($child, $catalog, $rootHolonId, $currentPath);
			}
		}

		protected function getProjectListEditorCatalog(?\dbObject\Holon $holon = null)
		{
			$rootHolon = $this->getEnabledStructuralRootHolon();
			$includeOrganizationProjects = $holon instanceof \dbObject\Holon && $rootHolon instanceof \dbObject\Holon
				&& (int)$holon->getId() === (int)$rootHolon->getId();
			$projects = new \dbObject\ArrayProject();
			$projects->loadForContext(
				(int)$this->getId(),
				$holon instanceof \dbObject\Holon ? (int)$holon->getId() : 0,
				'contextual',
				[],
				$includeOrganizationProjects,
				true
			);
			return $this->formatProjectListEditorCatalog($projects);
		}

		protected function formatProjectListEditorCatalog(iterable $projects)
		{
			$catalog = array();

			foreach ($projects as $project) {
				if (!$project->currentViewerCanAccessVisibility()) continue;
				$projectId = (int)$project->getId();
				if ($projectId <= 0) {
					continue;
				}

				$holon = $project->getHolon();
				$catalog[] = array(
					'id' => $projectId,
					'title' => trim((string)$project->get('title')),
					'holonId' => $holon ? (int)$holon->getId() : 0,
					'holonLabel' => $holon ? $holon->getFullDisplayName() : '',
					'calculatedImportance' => max(0.0, min(1.0, (float)$project->get('calculated_importance'))),
					'priority' => \dbObject\Project::normalizeLevel($project->get('priority')),
				);
			}

			usort($catalog, function ($left, $right) {
				$leftImportance = (float)$left['calculatedImportance'];
				$rightImportance = (float)$right['calculatedImportance'];
				if ($leftImportance !== $rightImportance) {
					return $rightImportance <=> $leftImportance;
				}

				$leftPriority = $left['priority'] === null ? PHP_INT_MAX : (int)$left['priority'];
				$rightPriority = $right['priority'] === null ? PHP_INT_MAX : (int)$right['priority'];
				if ($leftPriority !== $rightPriority) {
					return $leftPriority <=> $rightPriority;
				}

				return strcasecmp((string)$left['title'], (string)$right['title']);
			});

			return $catalog;
		}

		protected function getProjectListEditorCatalogs(?\dbObject\Holon $holon = null)
		{
			$catalogs = array(
				'local' => $this->getProjectListEditorCatalog($holon),
				'children' => array(),
				'descendants' => array(),
				'global' => array(),
			);

			$projects = new \dbObject\ArrayProject();
			$holonId = $holon instanceof \dbObject\Holon ? (int)$holon->getId() : 0;
			$rootHolon = $this->getEnabledStructuralRootHolon();
			$includeOrganizationProjects = $rootHolon instanceof \dbObject\Holon
				&& $holonId === (int)$rootHolon->getId();
			if ($holonId > 0) {
				$directChildIds = array();
				$visitedGroupIds = array();
				$appendDirectScopeHolonIds = function (\dbObject\Holon $parentHolon) use (&$appendDirectScopeHolonIds, &$directChildIds, &$visitedGroupIds): void {
					foreach ($parentHolon->getChildren() as $childHolon) {
						if (!($childHolon instanceof \dbObject\Holon) || (int)$childHolon->getId() <= 0) {
							continue;
						}

						$childHolonId = (int)$childHolon->getId();
						if ((int)$childHolon->get('IDtypeholon') === 3) {
							if (isset($visitedGroupIds[$childHolonId])) {
								continue;
							}

							$visitedGroupIds[$childHolonId] = true;
							$appendDirectScopeHolonIds($childHolon);
							continue;
						}

						$directChildIds[] = $childHolonId;
					}
				};
				$appendDirectScopeHolonIds($holon);
				$directChildIds = array_values(array_unique($directChildIds));
				$descendantIds = array();
				$visitedDescendantIds = array();
				$appendDescendantScopeHolonIds = function (\dbObject\Holon $parentHolon) use (&$appendDescendantScopeHolonIds, &$descendantIds, &$visitedDescendantIds): void {
					foreach ($parentHolon->getChildren() as $childHolon) {
						if (!($childHolon instanceof \dbObject\Holon) || (int)$childHolon->getId() <= 0) {
							continue;
						}

						$childHolonId = (int)$childHolon->getId();
						if (isset($visitedDescendantIds[$childHolonId])) {
							continue;
						}

						$visitedDescendantIds[$childHolonId] = true;
						if ((int)$childHolon->get('IDtypeholon') !== 3) {
							$descendantIds[] = $childHolonId;
						}
						$appendDescendantScopeHolonIds($childHolon);
					}
				};
				$appendDescendantScopeHolonIds($holon);

				$projects->loadForContext((int)$this->getId(), $holonId, 'children', $directChildIds, $includeOrganizationProjects, true);
				$catalogs['children'] = $this->formatProjectListEditorCatalog($projects);
				$projects->loadForContext((int)$this->getId(), $holonId, 'descendants', $descendantIds, $includeOrganizationProjects, true);
				$catalogs['descendants'] = $this->formatProjectListEditorCatalog($projects);
			}

			$projects->loadForOrganization((int)$this->getId(), true, Project::KIND_STANDARD, true);
			$catalogs['global'] = $this->formatProjectListEditorCatalog($projects);

			return $catalogs;
		}

		protected function getAuthorityListEditorCatalog()
		{
			return \dbObject\Authority::getEditorCatalogForOrganization((int)$this->getId());
		}

		protected function getAuthorityParentEditorCatalog(?\dbObject\Holon $parentHolon = null)
		{
			$authorityParentHolon = $parentHolon instanceof \dbObject\Holon
				? $parentHolon->getAuthorityParentHolon(true)
				: null;
			if ($authorityParentHolon instanceof \dbObject\Holon) {
				$this->ensureTemplateAuthorityInstancesForHolon($authorityParentHolon);
			}
			$parentHolonId = $authorityParentHolon instanceof \dbObject\Holon
				? (int)$authorityParentHolon->getId()
				: 0;
			if ($parentHolonId <= 0) {
				return array();
			}

			return array_values(array_filter($this->getAuthorityListEditorCatalog(), function ($authority) use ($parentHolonId) {
				return (int)($authority['holonId'] ?? 0) === $parentHolonId;
			}));
		}

		private function isCrossLinkDestination(Holon $destination, int $sourceId, int $containingCircleId): bool
		{
			return in_array((int)$destination->get('IDtypeholon'), [2, 3, 4], true)
				&& $destination->get('active') && !$destination->get('archived_at') && !$destination->isTemplateNode()
				&& (int)$destination->getId() !== $sourceId && (int)$destination->getId() !== $containingCircleId;
		}

		public function getCrossLinkDestinations(Holon $source, int $userId): array
		{
			if ($userId <= 0 || !$this->containsHolon($source) || !$source->canCreateCrossLink($userId)) return [];

			$sourceId = (int)$source->getId();
			$containingCircleId = $source->getContainingCircleId();
			$nodes = new ArrayHolon();
			$nodes->loadSubtreeHydrated((int)$this->getEnabledStructuralRootHolon()->getId());
			$represented = [];
			$paths = [];
			$typeLabels = [];
			$destinations = [];
			foreach ($nodes as $node) {
				$id = (int)$node->getId();
				$parentId = (int)$node->get('IDholon_parent');
				if ((int)$node->get('IDholon_template') === $sourceId) {
					$represented[$parentId] = true;
				}
				$paths[$id] = (isset($paths[$parentId]) ? $paths[$parentId] . ' › ' : '') . $node->getDisplayName();
				if ($this->isCrossLinkDestination($node, $sourceId, $containingCircleId)) {
					$typeId = (int)$node->get('IDtypeholon');
					$typeLabels[$typeId] ??= $this->getHolonTypeLabelForEditor($typeId);
					$destinations[$id] = $paths[$id] . ' (' . $typeLabels[$typeId] . ')';
				}
			}

			$destinations = array_diff_key($destinations, $represented);
			if (!\commonUserHasAdminOverride($userId, (int)$this->getId())) {
				$allowed = HolonPermission::filterUserAllowedHolonIds($userId, (int)$this->getId(), 'CAN_ADD_HOLON', array_keys($destinations));
				$destinations = array_intersect_key($destinations, array_flip($allowed));
			}
			natcasesort($destinations);
			return $destinations;
		}

		public function createCrossLink(int $sourceId, int $circleId, int $userId): array
		{
			$pdo = self::getPdo();
			$ownsTransaction = !$pdo->inTransaction();
			$savepoint = 'cross_link_' . bin2hex(random_bytes(6));
			try {
				if ($ownsTransaction) $pdo->beginTransaction();
				else $pdo->exec('SAVEPOINT ' . $savepoint);

				// Lock in the same order as archiving and deletion, including on concurrent submissions.
				$rows = self::fetchAll('SELECT * FROM holon WHERE id IN (:source, :circle) ORDER BY id FOR UPDATE',
					['source' => $sourceId, 'circle' => $circleId]);
				if ($rows === false) throw new \RuntimeException('Cannot lock cross-link endpoints');
				$nodes = [];
				foreach ($rows as $row) {
					$node = new Holon();
					$node->hydrateFromDatabaseRow($row, true);
					$nodes[(int)$node->getId()] = $node;
				}
				$source = $nodes[$sourceId] ?? null;
				$destination = $nodes[$circleId] ?? null;
				$root = $this->getEnabledStructuralRootHolon();
				if (!$root || !$source || !$destination || $userId <= 0
					|| !$this->containsHolon($source) || !$this->containsHolon($destination)
					|| !$source->canCreateCrossLink($userId)
					|| !$this->isCrossLinkDestination($destination, $sourceId, $source->getContainingCircleId())
					|| !$destination->isAllowed('CAN_ADD_HOLON', false, $userId)) {
					throw new \DomainException('cross_link.invalid');
				}
				$existing = self::fetchAll('SELECT id FROM holon WHERE IDholon_parent = :circle AND IDholon_template = :source AND active = 1 FOR UPDATE',
					['circle' => $circleId, 'source' => $sourceId]);
				if ($existing === false) throw new \RuntimeException('Cannot check existing cross-links');
				if ($existing) throw new \DomainException('cross_link.duplicate');

				$role = $this->createChildFromSource($destination, $source, (int)$root->getId(), $userId, 1);
				if (!$role) throw new \RuntimeException('Cannot save representation role');
				$snapshot = $this->buildHolonHistorySnapshot($role, ['includePermissions' => true]);
				$content = self::uiMessage('cross_link.history', [
					'link' => $this->buildHolonHistoryHolonToken($snapshot['holon']),
					'source' => History::buildReferenceToken('holon', $sourceId, $source->getDisplayName()),
					'circle' => History::buildReferenceToken('holon', $circleId, $destination->getDisplayName()),
				]);
				$result = $this->recordHolonCreatedHistory($role, $userId, $snapshot, $content);
				if (empty($result['status'])) throw new \RuntimeException('Cannot record cross-link history');
				if ($ownsTransaction) $pdo->commit();
				else $pdo->exec('RELEASE SAVEPOINT ' . $savepoint);
				return ['status' => true, 'targetId' => (int)$role->getId()];
			} catch (\Throwable $error) {
				if ($pdo->inTransaction()) {
					if ($ownsTransaction) $pdo->rollBack();
					else {
						$pdo->exec('ROLLBACK TO SAVEPOINT ' . $savepoint);
						$pdo->exec('RELEASE SAVEPOINT ' . $savepoint);
					}
				}
				self::$preload = [];
				if (!$error instanceof \DomainException) {
					self::registerDbError('create_cross_link', ['source' => $sourceId, 'circle' => $circleId], $error);
				}
				return ['status' => false, 'message' => self::uiMessage($error instanceof \DomainException ? $error->getMessage() : 'cross_link.failed')];
			}
		}

		protected function hasHolonMovePermission(\dbObject\Holon $holon, int $collectiveHolonId = 0, int $userId = 0): bool
		{
			return $collectiveHolonId > 0
				? HolonPermission::holonHasCollectivePermissionForHolonContext((int)$this->getId(), $collectiveHolonId, 'CAN_MOVE_HOLON', (int)$holon->getId())
				: $holon->isAllowed('CAN_MOVE_HOLON', false, $userId);
		}

		public function canMoveHolonToParent(\dbObject\Holon $holon, \dbObject\Holon $targetParent, ?\dbObject\Holon $rootHolon = null, int $collectiveHolonId = 0, int $userId = 0)
		{
			$rootHolon = $rootHolon ?: $this->getStructuralRootHolon();
			if (!$rootHolon || !$this->containsHolon($holon)
				|| !in_array((int)$holon->get('IDtypeholon'), [1, 2, 3], true)
				|| $holon->isTemplateNode((int)$rootHolon->getId())
				|| !$this->hasHolonMovePermission($holon, $collectiveHolonId, $userId)) {
				return false;
			}
			$targetTypeId = (int)$targetParent->get('IDtypeholon');
			if (!in_array($targetTypeId, array(2, 3, 4), true)) {
				return false;
			}

			if (!$this->containsHolon($targetParent)) {
				return false;
			}

			if (!$this->hasHolonMovePermission($targetParent, $collectiveHolonId, $userId)) {
				return false;
			}

			if ($targetParent->isDescendantOf((int)$holon->getId(), true)) {
				return false;
			}

			$rootHolon = $rootHolon ?: $this->getStructuralRootHolon();
			if (
				$rootHolon
				&& (int)$targetParent->getId() !== (int)$rootHolon->getId()
				&& $targetParent->isTemplateNode((int)$rootHolon->getId())
			) {
				return false;
			}
			if ($this->hasMandatoryCircleInPath($targetParent)
				&& $this->hasMandatoryCircleInSubtree($holon, (int)$rootHolon->getId())) {
				return false;
			}

			$templateId = (int)$holon->get('IDholon_template');
			if ($templateId <= 0) {
				return true;
			}

			$template = new \dbObject\Holon();
			if (!$template->load($templateId)) {
				return false;
			}

			if (
				$rootHolon
				&& !$this->isTemplateAvailableInContext($template, (int)$targetParent->getId())
			) {
				return false;
			}

			return $this->isTemplateAvailableForHolonCreation($template, $targetParent, (int)$holon->getId());
		}

		protected function buildMovableHolonDestinationCatalog(\dbObject\Holon $candidate, array &$catalog, $rootHolonId, \dbObject\Holon $movingHolon, array $path = array(), int $collectiveHolonId = 0)
		{
			$rootHolonId = (int)$rootHolonId;
			if ((int)$candidate->getId() !== $rootHolonId && $candidate->isTemplateNode($rootHolonId)) {
				return;
			}

			if ($candidate->isDescendantOf((int)$movingHolon->getId(), true)) {
				return;
			}

			$currentPath = $path;
			$currentPath[] = $candidate->getDisplayName();

			if ($this->canMoveHolonToParent($movingHolon, $candidate, null, $collectiveHolonId)) {
				$catalog[] = array(
					'id' => (int)$candidate->getId(),
					'name' => $candidate->getDisplayName(),
					'typeId' => (int)$candidate->get('IDtypeholon'),
					'typeLabel' => $candidate->getTypeLabel(),
					'pathLabel' => implode(' > ', $currentPath),
					'isCurrentParent' => (int)$candidate->getId() === (int)$movingHolon->get('IDholon_parent'),
				);
			}

			foreach ($candidate->getChildren() as $child) {
				$this->buildMovableHolonDestinationCatalog($child, $catalog, $rootHolonId, $movingHolon, $currentPath, $collectiveHolonId);
			}
		}

		protected function buildDocumentDestinationCatalog(\dbObject\Holon $candidate, array &$catalog, array $path = array(), int $currentUserId = 0)
		{
			if (!(bool)$candidate->get('active') || !(bool)$candidate->get('visible')) {
				return;
			}

			$typeId = (int)$candidate->get('IDtypeholon');
			$currentPath = $path;
			$displayName = trim((string)$candidate->getDisplayName());

			if ($typeId !== 4 && $displayName !== '') {
				$currentPath[] = $displayName;

				if (
					$currentUserId > 0
					&& in_array($typeId, array(1, 2, 3), true)
					&& \dbObject\Document::canCreateInOrganizationContext(
						(int)$this->getId(),
						(int)$candidate->getId(),
						$currentUserId,
						0,
						true
					)
				) {
					$catalog[] = array(
						'key' => 'holon-' . (int)$candidate->getId(),
						'holonId' => (int)$candidate->getId(),
						'name' => $displayName,
						'typeId' => $typeId,
						'typeLabel' => $candidate->getTypeLabel(),
						'pathLabel' => implode(' > ', $currentPath),
					);
				}
			}

			foreach ($candidate->getChildren() as $child) {
				$this->buildDocumentDestinationCatalog($child, $catalog, $currentPath, $currentUserId);
			}
		}

		public function getHolonMoveEditorData($holonId = 0, int $collectiveHolonId = 0)
		{
			$rootHolon = $this->getStructuralRootHolon();
			$holonId = (int)$holonId;
			$holon = null;
			$currentParent = null;

			$data = array(
				'organizationId' => (int)$this->getId(),
				'organizationName' => (string)$this->get('name'),
				'rootHolonId' => $rootHolon ? (int)$rootHolon->getId() : 0,
				'holonId' => 0,
				'canMove' => false,
				'holon' => null,
				'currentParent' => null,
				'destinations' => array(),
			);

			if (!$rootHolon || $holonId <= 0) {
				return $data;
			}

			$holon = new \dbObject\Holon();
			if (
				!$holon->load($holonId)
				|| !$this->containsHolon($holon)
				|| $holon->isTemplateNode((int)$rootHolon->getId())
				|| !in_array((int)$holon->get('IDtypeholon'), array(1, 2, 3), true)
			) {
				return $data;
			}

			$currentParent = $holon->getParentHolon();
			$data['holonId'] = (int)$holon->getId();
			$data['holon'] = array(
				'id' => (int)$holon->getId(),
				'name' => $holon->getDisplayName(),
				'typeId' => (int)$holon->get('IDtypeholon'),
				'typeLabel' => $holon->getTemplateLabel(),
				'parentId' => (int)$holon->get('IDholon_parent'),
				'templateId' => (int)$holon->get('IDholon_template'),
			);

			if ($currentParent) {
				$data['currentParent'] = array(
					'id' => (int)$currentParent->getId(),
					'name' => $currentParent->getDisplayName(),
					'typeId' => (int)$currentParent->get('IDtypeholon'),
					'typeLabel' => $currentParent->getTemplateLabel(),
					'pathLabel' => implode(' > ', array_map(function ($pathHolon) {
						return $pathHolon->getDisplayName();
					}, $currentParent->getPathHolons())),
				);
			}

			$data['canMove'] = $currentParent && $this->hasHolonMovePermission($holon, $collectiveHolonId);
			if (!$data['canMove']) {
				return $data;
			}

			$this->buildMovableHolonDestinationCatalog($rootHolon, $data['destinations'], (int)$rootHolon->getId(), $holon, [], $collectiveHolonId);

			return $data;
		}

		protected function sortDocumentMoveDestinations(array &$destinations)
		{
			usort($destinations, function ($left, $right) {
				$leftKey = (string)($left['key'] ?? '');
				$rightKey = (string)($right['key'] ?? '');
				if ($leftKey === 'organization' || $rightKey === 'organization') {
					if ($leftKey === $rightKey) {
						return 0;
					}

					return $leftKey === 'organization' ? -1 : 1;
				}

				$leftPath = trim((string)($left['pathLabel'] ?? $left['name'] ?? ''));
				$rightPath = trim((string)($right['pathLabel'] ?? $right['name'] ?? ''));
				$comparison = strnatcasecmp($leftPath, $rightPath);
				if ($comparison !== 0) {
					return $comparison;
				}

				$leftTypeId = (int)($left['typeId'] ?? 0);
				$rightTypeId = (int)($right['typeId'] ?? 0);
				if ($leftTypeId !== $rightTypeId) {
					return $leftTypeId <=> $rightTypeId;
				}

				return strnatcasecmp(
					trim((string)($left['name'] ?? '')),
					trim((string)($right['name'] ?? ''))
				);
			});
		}

		protected function buildDecisionMoveDestinationCatalog(\dbObject\Holon $candidate, array &$catalog, array $path = array(), int $currentUserId = 0)
		{
			if (!(bool)$candidate->get('active') || !(bool)$candidate->get('visible')) {
				return;
			}

			$currentPath = $path;
			$displayName = trim((string)$candidate->getDisplayName());
			$isOrganizationRoot = (int)$candidate->get('IDtypeholon') === 4;
			if ($displayName !== '' && !$isOrganizationRoot) {
				$currentPath[] = $displayName;
			}

			if (
				$currentUserId > 0
				&& $displayName !== ''
				&& $candidate->isAllowed('CAN_CREATE_DECISION', false, $currentUserId)
			) {
				$catalog[] = array(
					'key' => 'holon-' . (int)$candidate->getId(),
					'holonId' => (int)$candidate->getId(),
					'name' => $displayName,
					'typeId' => (int)$candidate->get('IDtypeholon'),
					'typeLabel' => $candidate->getTypeLabel(),
					'pathLabel' => implode(' > ', $currentPath),
				);
			}

			foreach ($candidate->getChildren() as $child) {
				$this->buildDecisionMoveDestinationCatalog($child, $catalog, $currentPath, $currentUserId);
			}
		}

		public function getDecisionMoveEditorData($decisionId = 0)
		{
			$rootHolon = $this->getEnabledStructuralRootHolon();
			$currentUserId = function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0);
			$decisionId = (int)$decisionId;
			$decision = new \dbObject\DecisionProcess();
			$organizationLabel = trim((string)$this->get('name'));

			$data = array(
				'organizationId' => (int)$this->getId(),
				'organizationName' => $organizationLabel,
				'decisionId' => 0,
				'canMove' => false,
				'decision' => null,
				'currentDestination' => null,
				'destinations' => array(),
			);

			if (
				$decisionId <= 0
				|| !$decision->load($decisionId)
				|| (int)$decision->get('IDorganization') !== (int)$this->getId()
			) {
				return $data;
			}

			$currentHolonId = (int)$decision->get('IDholon');
			$data['decisionId'] = (int)$decision->getId();
			$data['decision'] = array(
				'id' => (int)$decision->getId(),
				'title' => (string)$decision->get('title'),
				'holonId' => $currentHolonId,
			);
			$data['currentDestination'] = array(
				'key' => $currentHolonId > 0 ? 'holon-' . $currentHolonId : '',
				'holonId' => $currentHolonId,
				'pathLabel' => $currentHolonId > 0 ? '' : $organizationLabel,
			);
			$data['canMove'] = $decision->canMoveInOrganizationContext((int)$this->getId(), $currentUserId);

			if (!$data['canMove'] || !($rootHolon instanceof \dbObject\Holon)) {
				return $data;
			}

			$this->buildDecisionMoveDestinationCatalog(
				$rootHolon,
				$data['destinations'],
				$organizationLabel !== '' ? array($organizationLabel) : array('Organisation'),
				$currentUserId
			);

			foreach ($data['destinations'] as $index => $destination) {
				$data['destinations'][$index]['isCurrentDestination'] = (
					(int)($destination['holonId'] ?? 0) === $currentHolonId
				);
				if (!empty($data['destinations'][$index]['isCurrentDestination'])) {
					$data['currentDestination']['pathLabel'] = (string)($destination['pathLabel'] ?? '');
				}
			}

			$this->sortDocumentMoveDestinations($data['destinations']);
			return $data;
		}

		public function getDocumentMoveEditorData($documentId = 0)
		{
			$rootHolon = $this->getEnabledStructuralRootHolon();
			$currentUserId = function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0);
			$documentId = (int)$documentId;
			$document = new \dbObject\Document();
			$organizationLabel = trim((string)$this->get('name'));

			$data = array(
				'organizationId' => (int)$this->getId(),
				'organizationName' => $organizationLabel,
				'documentId' => 0,
				'canMove' => false,
				'document' => null,
				'currentDestination' => null,
				'destinations' => array(),
			);

			if ($documentId <= 0) {
				return $data;
			}

			if (
				!$document->load($documentId)
				|| (int)$document->get('IDorganization') !== (int)$this->getId()
			) {
				return $data;
			}

			$currentHolonId = (int)$document->get('IDholon');
			$currentParentDocumentId = (int)$document->get('IDdocument_parent');
			$currentDestinationKey = $currentParentDocumentId > 0
				? 'folder-' . $currentParentDocumentId
				: ($currentHolonId > 0 ? 'holon-' . $currentHolonId : 'organization');
			$currentPathLabel = $document->getOrganizationContextLabel();
			if ($currentPathLabel === '') {
				$currentPathLabel = $organizationLabel;
			}

			$data['documentId'] = (int)$document->getId();
			$data['document'] = array(
				'id' => (int)$document->getId(),
				'title' => (string)$document->get('title'),
				'holonId' => $currentHolonId,
				'isFolder' => $document->isFolder(),
				'parentDocumentId' => $currentParentDocumentId,
			);
			$data['currentDestination'] = array(
				'key' => $currentDestinationKey,
				'holonId' => $currentHolonId,
				'parentDocumentId' => $currentParentDocumentId,
				'pathLabel' => $currentPathLabel,
			);
			$data['canMove'] = $document->canMoveInOrganizationContext((int)$this->getId(), $currentUserId);

			if (!$data['canMove']) {
				return $data;
			}

			if (
				$currentUserId > 0
				&& \dbObject\Document::canCreateInOrganizationContext(
					(int)$this->getId(),
					null,
					$currentUserId,
					0,
					true
				)
			) {
				$data['destinations'][] = array(
					'key' => 'organization',
					'holonId' => 0,
					'name' => $organizationLabel !== '' ? $organizationLabel : 'Organisation',
					'typeId' => 0,
					'typeLabel' => 'Organisation',
					'pathLabel' => $organizationLabel !== '' ? $organizationLabel : 'Organisation',
					'isCurrentDestination' => $currentHolonId <= 0,
				);
			}

			if ($rootHolon) {
				$this->buildDocumentDestinationCatalog(
					$rootHolon,
					$data['destinations'],
					$organizationLabel !== '' ? array($organizationLabel) : array('Organisation'),
					$currentUserId
				);
			}

			$folderDocuments = new \dbObject\ArrayDocument();
			$folderDocuments->loadVisibleForOrganization((int)$this->getId());
			foreach ($folderDocuments as $folderDocument) {
				if (
					!($folderDocument instanceof \dbObject\Document)
					|| !$folderDocument->isFolder()
				) {
					continue;
				}

				$folderId = (int)$folderDocument->getId();
				if ($folderId <= 0 || $folderId === (int)$document->getId()) {
					continue;
				}

				if (
					$currentUserId <= 0
					|| !\dbObject\Document::canCreateInOrganizationContext(
						(int)$this->getId(),
						(int)$folderDocument->get('IDholon') > 0 ? (int)$folderDocument->get('IDholon') : null,
						$currentUserId,
						$folderId,
						true
					)
				) {
					continue;
				}

				if ($document->isFolder() && $folderDocument->isDescendantOfDocument((int)$document->getId(), false)) {
					continue;
				}

				$folderPathLabel = $folderDocument->getOrganizationContextLabel();
				$folderName = trim((string)$folderDocument->get('title'));
				if ($folderName !== '') {
					$folderPathLabel = $folderPathLabel !== ''
						? ($folderPathLabel . ' > ' . $folderName)
						: $folderName;
				}

				$data['destinations'][] = array(
					'key' => 'folder-' . $folderId,
					'holonId' => (int)$folderDocument->get('IDholon'),
					'parentDocumentId' => $folderId,
					'folderParentDocumentId' => (int)$folderDocument->get('IDdocument_parent'),
					'name' => $folderName !== '' ? $folderName : ('Dossier #' . $folderId),
					'typeId' => -1,
					'typeLabel' => 'Dossier',
					'pathLabel' => $folderPathLabel,
					'isCurrentDestination' => $folderId === $currentParentDocumentId,
				);
			}

			foreach ($data['destinations'] as $index => $destination) {
				$data['destinations'][$index]['isCurrentDestination'] = (
					(string)($destination['key'] ?? '') === $currentDestinationKey
				);
			}

			$this->sortDocumentMoveDestinations($data['destinations']);

			return $data;
		}

		// Resout scope unique
		protected function resolveUniqueTemplateScopeHolon(\dbObject\Holon $contextHolon)
		{
			$current = $contextHolon;
			$guard = 0;

			while ($current && $guard < 100) {
				$typeId = (int)$current->get('IDtypeholon');
				if (in_array($typeId, array(2, 4), true)) {
					return $current;
				}

				$current = $current->getParentHolon();
				$guard += 1;
			}

			return $contextHolon;
		}

		// Liste heritage template
		protected function getTemplateLineageIds(\dbObject\Holon $template)
		{
			$lineageIds = array();
			$current = $template;
			$guard = 0;

			while ($current && (int)$current->getId() > 0 && $guard < 100) {
				$currentId = (int)$current->getId();
				if (in_array($currentId, $lineageIds, true)) {
					break;
				}

				$lineageIds[] = $currentId;

				$parentTemplateId = (int)$current->get('IDholon_template');
				if ($parentTemplateId <= 0) {
					break;
				}

				$parentTemplate = new \dbObject\Holon();
				if (!$parentTemplate->load($parentTemplateId)) {
					break;
				}

				$current = $parentTemplate;
				$guard += 1;
			}

			return $lineageIds;
		}

		// Compare famille template
		protected function templateMatchesUniqueFamily(\dbObject\Holon $selectedTemplate, \dbObject\Holon $instanceTemplate)
		{
			$resolveUniqueFamilyId = function (\dbObject\Holon $template) {
				$lineageIds = $this->getTemplateLineageIds($template);
				$uniqueFamilyId = 0;

				foreach ($lineageIds as $templateId) {
					$currentTemplate = new \dbObject\Holon();
					if (!$currentTemplate->load((int)$templateId)) {
						continue;
					}

					if ((bool)$currentTemplate->get('unique')) {
						$uniqueFamilyId = (int)$currentTemplate->getId();
					}
				}

				return $uniqueFamilyId;
			};

			$selectedFamilyId = (int)$resolveUniqueFamilyId($selectedTemplate);
			$instanceFamilyId = (int)$resolveUniqueFamilyId($instanceTemplate);

			if ($selectedFamilyId <= 0 || $instanceFamilyId <= 0) {
				return false;
			}

			return $selectedFamilyId === $instanceFamilyId;
		}

		// Parcourt scope unique
		protected function scopeHasTemplateInstance(\dbObject\Holon $scopeHolon, $templateId, $excludedHolonId = 0)
		{
			$templateId = (int)$templateId;
			$excludedHolonId = (int)$excludedHolonId;
			if ($templateId <= 0) {
				return false;
			}

			$selectedTemplate = new \dbObject\Holon();
			if (!$selectedTemplate->load($templateId)) {
				return false;
			}

			foreach ($scopeHolon->getChildren() as $child) {
				$childTemplateId = (int)$child->get('IDholon_template');
				$isVisibleTemplateOriginal = (bool)$child->get('visible')
					&& trim((string)$child->get('templatename')) !== '';
				if (
					(int)$child->getId() !== $excludedHolonId
					&& ($childTemplateId > 0 || $isVisibleTemplateOriginal)
				) {
					if ($childTemplateId === $templateId || ($isVisibleTemplateOriginal && (int)$child->getId() === $templateId)) {
						return true;
					}

					$instanceTemplate = new \dbObject\Holon();
					if (
						$instanceTemplate->load($isVisibleTemplateOriginal ? (int)$child->getId() : $childTemplateId)
						&& $instanceTemplate->isTemplateNode()
						&& $this->templateMatchesUniqueFamily($selectedTemplate, $instanceTemplate)
					) {
						return true;
					}
				}

				if (
					(int)$child->get('IDtypeholon') === 3
					&& $this->scopeHasTemplateInstance($child, $templateId, $excludedHolonId)
				) {
					return true;
				}
			}

			return false;
		}

		// Filtre template unique
		public function isHolonTemplateAvailableForRestore(\dbObject\Holon $holon): bool
		{
			$template = $holon->getTemplateHolon();
			$parent = $holon->getParentHolon();
			$source = $holon->getCrossLinkSource();
			if ($source) {
				if (!$this->containsHolon($source) || !$parent
					|| !$this->isCrossLinkDestination($parent, (int)$source->getId(), $source->getContainingCircleId())) return false;
				foreach ($parent->getChildren() as $sibling) {
					if ((int)$sibling->getId() !== (int)$holon->getId()
						&& (int)$sibling->get('IDholon_template') === (int)$source->getId()) return false;
				}
				return true;
			}
			return !$template || ($parent && $this->isTemplateAvailableForHolonCreation($template, $parent, (int)$holon->getId()));
		}

		protected function isTemplateAvailableForHolonCreation(\dbObject\Holon $template, \dbObject\Holon $contextHolon, $excludedHolonId = 0)
		{
			if ((int)$template->get('IDtypeholon') === 2
				&& ((bool)$template->get('mandatory') || count($template->getMandatoryTemplateAncestorIds()) > 0)
				&& $this->hasMandatoryCircleInPath($contextHolon)) {
				$existingHolon = new \dbObject\Holon();
				if ((int)$excludedHolonId <= 0
					|| !$existingHolon->load((int)$excludedHolonId)
					|| (int)$existingHolon->get('IDholon_parent') !== (int)$contextHolon->getId()
					|| (int)$existingHolon->get('IDholon_template') !== (int)$template->getId()) {
					return false;
				}
			}

			if (!(bool)$template->get('unique')) {
				return true;
			}

			$scopeHolon = $this->resolveUniqueTemplateScopeHolon($contextHolon);
			return !$this->scopeHasTemplateInstance($scopeHolon, (int)$template->getId(), $excludedHolonId);
		}

		protected function hasMandatoryCircleInPath(\dbObject\Holon $holon)
		{
			$current = $holon;
			$visited = array();
			while ($current && (int)$current->getId() > 0) {
				$currentId = (int)$current->getId();
				if (isset($visited[$currentId])) {
					break;
				}
				$visited[$currentId] = true;
				if ((int)$current->get('IDtypeholon') === 2 && $current->isMandatoryTemplateInstance()) {
					return true;
				}
				$current = $current->getParentHolon();
			}
			return false;
		}

		protected function hasMandatoryCircleInSubtree(\dbObject\Holon $holon, $rootHolonId)
		{
			$pending = array($holon);
			$visited = array();
			while (count($pending) > 0) {
				$current = array_pop($pending);
				$currentId = (int)$current->getId();
				if ($currentId <= 0 || isset($visited[$currentId]) || $current->isTemplateNode((int)$rootHolonId)) {
					continue;
				}
				$visited[$currentId] = true;
				if ((int)$current->get('IDtypeholon') === 2 && $current->isMandatoryTemplateInstance()) {
					return true;
				}
				foreach ($current->getChildren(true) as $child) {
					$pending[] = $child;
				}
			}
			return false;
		}

		// Prepare donnees editeur
		// Cherche enfant template
		protected function circleHasTemplateChild(\dbObject\Holon $parentHolon, $templateId)
		{
			$templateId = (int)$templateId;
			if ($templateId <= 0) {
				return false;
			}

			foreach ($parentHolon->getChildrenThroughGroups(true, true) as $child) {
				if (trim((string)$child->get('templatename')) === ''
					&& (int)$child->get('IDholon_template') === $templateId) {
					return true;
				}
			}

			return false;
		}

		protected function createChildFromSource(Holon $parentHolon, Holon $template, int $rootHolonId, int $userId, int $typeId): ?Holon
		{
			$child = new \dbObject\Holon();
			$child->set('name', $template->getDisplayName());
			$child->set('templatename', null);
			$child->set('IDtypeholon', $typeId);
			$child->set('IDholon_parent', (int)$parentHolon->getId());
			$child->set('IDholon_template', (int)$template->getId());
			$child->set('IDholon_org', (int)$rootHolonId);
			$child->set('IDorganization', null);
			$child->set('IDuser', (int)$userId > 0 ? (int)$userId : (int)$template->get('IDuser'));
			$child->set('active', true);
			$child->set('visible', true);
			$child->set('mandatory', false);
			$child->set('lockedname', false);
			$child->set('lockedicon', false);
			$child->set('unique', false);
			$child->set('link', false);
			$child->set('color', null);
			$child->set('icon', null);
			return !empty($child->save()['status']) && $child->getId() > 0 ? $child : null;
		}

		protected function createMandatoryTemplateChild(\dbObject\Holon $parentHolon, \dbObject\Holon $template, $rootHolonId, $userId = 0)
		{
			$child = $this->createChildFromSource($parentHolon, $template, (int)$rootHolonId, (int)$userId, (int)$template->get('IDtypeholon'));
			$child?->syncEditorPropertyValues(array(), $template->getHolonCreationPropertyDefinitions());
			return $child;
		}

		// Ajoute enfants obligatoires
		protected function createMandatoryChildrenForCircle(\dbObject\Holon $circleHolon, $rootHolonId, $userId = 0, array $excludedTemplateIds = array())
		{
			if ((int)$circleHolon->get('IDtypeholon') !== 2) {
				return;
			}

			$excludedTemplateIds = array_map('intval', $excludedTemplateIds);
			$insideMandatoryCircle = $this->hasMandatoryCircleInPath($circleHolon);

			foreach ($this->getAvailableTemplateDefinitionHolons((int)$circleHolon->getId()) as $template) {
				$templateId = (int)$template->getId();
				if ($templateId <= 0 || !$template->get('mandatory')) {
					continue;
				}

				if (in_array($templateId, $excludedTemplateIds, true)) {
					continue;
				}

				$typeId = (int)$template->get('IDtypeholon');
				if (!in_array($typeId, array(1, 2, 3), true)) {
					continue;
				}
				if ($insideMandatoryCircle && $typeId === 2) {
					continue;
				}

				if ($this->circleHasTemplateChild($circleHolon, $templateId)) {
					continue;
				}

				$this->createMandatoryTemplateChild($circleHolon, $template, $rootHolonId, $userId);
			}
		}

		/** Read the editable state without building unrelated picker catalogs. */
		public function getHolonEditorState(int $contextHolonId, int $holonId, bool $collectiveGovernance = false, int $collectiveHolonId = 0): array
		{
			$data = $this->getHolonCreationEditorData($contextHolonId, $holonId, $collectiveGovernance, $collectiveHolonId, false);
			return is_array($data['holon'] ?? null) ? $data['holon'] : [];
		}

		public function getHolonCreationEditorData($contextHolonId = 0, $holonId = 0, $collectiveGovernance = false, int $collectiveHolonId = 0, bool $includeCatalogs = true)
		{
			$rootHolon = $this->getStructuralRootHolon();
			$holonId = (int)$holonId;
			$editingHolon = null;
			$isTemplateEditing = false;
			if ($holonId > 0) {
				$editingHolon = new \dbObject\Holon();
				if (
					!$editingHolon->load($holonId)
					|| !$this->containsHolon($editingHolon)
				) {
					$editingHolon = null;
				} else {
					$isTemplateEditing = $editingHolon->isTemplateNode($rootHolon ? (int)$rootHolon->getId() : 0);
				}
			}

			$contextHolon = $editingHolon ? $editingHolon->getParentHolon() : $this->getTemplateContextHolon($contextHolonId);
			$crossLinkSource = $editingHolon?->getCrossLinkSource();

			$data = array(
				'organizationId' => (int)$this->getId(),
				'organizationName' => (string)$this->get('name'),
				'rootHolonId' => $rootHolon ? (int)$rootHolon->getId() : 0,
				'mode' => $editingHolon ? 'edit' : 'create',
				'editorType' => $isTemplateEditing ? 'template' : 'holon',
				'isCrossLink' => $crossLinkSource !== null,
				'holonId' => $editingHolon ? (int)$editingHolon->getId() : 0,
				'contextHolonId' => $contextHolon ? (int)$contextHolon->getId() : 0,
				'contextHolonName' => $contextHolon ? $contextHolon->getDisplayName() : '',
				'contextHolonLabel' => $contextHolon ? $contextHolon->getTemplateLabel() : '',
				'contextHolonTypeId' => $contextHolon ? (int)$contextHolon->get('IDtypeholon') : 0,
				'contextHolonTypeLabel' => $contextHolon ? $contextHolon->getTypeLabel() : '',
				'canCreate' => false,
				'canEdit' => false,
				'types' => array(),
				'formats' => array(),
				'listItemTypes' => \dbObject\Property::getTemplateListItemTypeOptions(),
				'propertyTypes' => Property::getTypeOptions($this->getLexicon(), $editingHolon ?: $contextHolon, !$editingHolon),
				'canAddHolonProperties' => $editingHolon
					? Property::canCreateAnyType($editingHolon)
					: ($contextHolon ? Property::canCreateAnyType($contextHolon) : false),
				'permissionCatalog' => $includeCatalogs && $this->canManageHolonPermissionAssignments($isTemplateEditing) ? $this->getPermissionEditorCatalog() : array(),
				'permissionRanges' => $includeCatalogs && $this->canManageHolonPermissionAssignments($isTemplateEditing) ? \dbObject\HolonPermission::getEditorRangeCatalog() : array(),
				'templateCatalog' => array(),
				'holonCatalog' => array(),
				'projectCatalog' => array(),
				'projectCatalogs' => array(),
				'authorityCatalog' => array(),
				'authorityParentCatalog' => array(),
				'authorityCanCreateRoot' => $editingHolon && (int)$editingHolon->get('IDtypeholon') === 4,
				'holon' => null,
			);

			if (!$rootHolon || !$contextHolon) {
				return $this->filterPropertyTypesForEditor($data);
			}

			$data['canCreate'] = !$isTemplateEditing
				&& ($collectiveGovernance || $contextHolon->isAllowed('CAN_ADD_HOLON'))
				&& in_array((int)$contextHolon->get('IDtypeholon'), array(2, 3, 4), true);
			$data['canEditHolonFields'] = !$editingHolon || $collectiveGovernance || $editingHolon->isAllowed('CAN_EDIT_HOLON', false);
			$data['canEdit'] = $editingHolon
				&& ($data['canEditHolonFields'] || Property::canActOnAnyType($editingHolon))
				&& (!$isTemplateEditing || !$this->isDiscoveryMode())
				&& in_array((int)$editingHolon->get('IDtypeholon'), array(1, 2, 3), true);

			if ($includeCatalogs) {
				$templateContextPathRank = array_flip(array_map(static function ($pathHolon) {
					return (int)$pathHolon->getId();
				}, $contextHolon->getPathHolons(true)));
				$typeLabelsById = array();
				if ($crossLinkSource) {
					foreach ([1, 2, 3] as $typeId) {
						$typeLabelsById[$typeId] = $this->getHolonTypeLabelForEditor($typeId);
					}
				}
				$availableTemplates = $crossLinkSource ? [] : $this->getAvailableTemplateDefinitionHolons((int)$contextHolon->getId());
				foreach ($availableTemplates as $template) {
					$typeId = (int)$template->get('IDtypeholon');
					if ($typeId <= 0 || $typeId === 4) {
						continue;
					}

					if ($isTemplateEditing) {
						if ((int)$template->getId() === (int)$editingHolon->getId()) {
							continue;
						}

						if ((int)$editingHolon->get('IDtypeholon') !== $typeId) {
							continue;
						}
					}

					if (
						!$isTemplateEditing
						&& !$this->isTemplateAvailableForHolonCreation($template, $contextHolon, $editingHolon ? (int)$editingHolon->getId() : 0)
					) {
						continue;
					}

					$definitionHolon = new \dbObject\Holon();
					$definitionHolonName = '';
					$definitionHolonLabel = '';
					if ($definitionHolon->load((int)$template->get('IDholon_parent'))) {
						$definitionHolonName = $definitionHolon->getDisplayName();
						$definitionHolonLabel = $definitionHolon->getTemplateLabel();
					}
					$templateAdminBounds = $template->getEffectiveTemplateAdminBounds();

					$data['templateCatalog'][] = array_merge(array(
						'id' => (int)$template->getId(),
						'name' => $template->getDisplayName(),
						'typeId' => $typeId,
						'typeLabel' => $template->getTypeLabel(),
						'color' => (string)$template->get('color'),
						'unassignedColor' => (string)$template->get('color_unassigned'),
						'visible' => (bool)$template->get('visible'),
						'mandatory' => (bool)$template->get('mandatory'),
						'lockedName' => (bool)$template->get('lockedname'),
						'inheritsFromId' => (int)$template->get('IDholon_template'),
						'unique' => (bool)$template->get('unique'),
						'link' => (bool)$template->get('link'),
						'adminParent' => (bool)$template->get('adminparent'),
						'adminMin' => $templateAdminBounds['min'],
						'adminMax' => $templateAdminBounds['max'],
						'lockedAdminMin' => !empty($templateAdminBounds['minLocked']),
						'lockedAdminMax' => !empty($templateAdminBounds['maxLocked']),
						'definedInId' => (int)$template->get('IDholon_parent'),
						'definedInName' => $definitionHolonName,
						'definedInLabel' => $definitionHolonLabel,
						'properties' => $isTemplateEditing
							? $template->getTemplatePropertyDefinitions()
							: array_map(static function (array $definition) use ($editingHolon, $contextHolon) {
								$definition['canEditValue'] = empty($definition['effectiveLocked'])
									&& ($editingHolon ?: $contextHolon)->canEditPropertyValue($definition['type'] ?? null, !$editingHolon);
								return $definition;
							}, $template->getHolonCreationPropertyDefinitions()),
					), $this->getHolonIllustrationData($template));

					$typeLabelsById[$typeId] = $template->getTypeLabel();
				}

				usort($data['templateCatalog'], static function (array $left, array $right) use ($templateContextPathRank) {
					$leftRank = $templateContextPathRank[(int)($left['definedInId'] ?? 0)] ?? PHP_INT_MAX;
					$rightRank = $templateContextPathRank[(int)($right['definedInId'] ?? 0)] ?? PHP_INT_MAX;
					if ($leftRank !== $rightRank) {
						return $leftRank <=> $rightRank;
					}

					$leftTypeId = (int)($left['typeId'] ?? 0);
					$rightTypeId = (int)($right['typeId'] ?? 0);
					if ($leftTypeId !== $rightTypeId) {
						return $leftTypeId <=> $rightTypeId;
					}

					$byName = strcasecmp((string)($left['name'] ?? ''), (string)($right['name'] ?? ''));
					if ($byName !== 0) {
						return $byName;
					}

					return (int)($left['id'] ?? 0) <=> (int)($right['id'] ?? 0);
				});

				ksort($typeLabelsById);
				foreach ($typeLabelsById as $typeId => $typeLabel) {
					$data['types'][] = array(
						'id' => (int)$typeId,
						'name' => (string)$typeLabel,
					);
				}

				$formats = new \dbObject\ArrayPropertyFormat();
				$formats->load(array(
					'orderBy' => array(
						array('field' => 'id', 'dir' => 'ASC'),
					),
				));
				$data['formats'] = $this->buildEditorPropertyFormats($formats);

				$this->buildSelectableHolonCatalog($rootHolon, $data['holonCatalog'], (int)$rootHolon->getId());
				$projectCatalogHolon = $editingHolon ?: $contextHolon;
				$data['projectCatalog'] = $this->getProjectListEditorCatalog($projectCatalogHolon);
				$data['projectCatalogs'] = $this->getProjectListEditorCatalogs($projectCatalogHolon);
				$data['authorityCatalog'] = $this->getAuthorityListEditorCatalog();
				$data['authorityParentCatalog'] = $this->getAuthorityParentEditorCatalog($contextHolon);
			}

			if ($editingHolon && $data['canEdit']) {
				$editingAdminBounds = $editingHolon->getAdminMemberBounds();
				$data['holon'] = array_merge(array(
					'id' => (int)$editingHolon->getId(),
					'name' => $editingHolon->getDisplayName(),
					'fullName' => trim((string)$editingHolon->get('nomcomplet')),
					'color' => (string)$editingHolon->get('color'),
					'templateId' => (int)$editingHolon->get('IDholon_template'),
					'typeId' => (int)$editingHolon->get('IDtypeholon'),
					'typeLabel' => $editingHolon->getTemplateLabel(),
					'isTemplate' => $isTemplateEditing,
					'visible' => (bool)$editingHolon->get('visible'),
					'mandatory' => (bool)$editingHolon->get('mandatory'),
					'nameLocked' => $isTemplateEditing ? (bool)$editingHolon->get('lockedname') : $editingHolon->isNameLockedByTemplate(),
					'unique' => (bool)$editingHolon->get('unique'),
					'link' => (bool)$editingHolon->get('link'),
					'adminParent' => (bool)$editingHolon->get('adminparent'),
					'adminMin' => $editingAdminBounds['min'],
					'adminMax' => $editingAdminBounds['max'],
					'lockedAdminMin' => $editingAdminBounds['minLocked'],
					'lockedAdminMax' => $editingAdminBounds['maxLocked'],
					'adminMinOverride' => $editingAdminBounds['minOverridden'],
					'adminMaxOverride' => $editingAdminBounds['maxOverridden'],
					'inheritedPermissions' => $this->canManageHolonPermissionAssignments($isTemplateEditing)
						? $this->buildHolonInheritedPermissionSnapshot($editingHolon)
						: array(),
					'permissionAssignments' => $this->canManageHolonPermissionAssignments($isTemplateEditing)
						? \dbObject\HolonPermission::getAssignmentKeyMapForHolon((int)$editingHolon->getId())
						: array(),
					'properties' => $isTemplateEditing
						? $editingHolon->getTemplatePropertyDefinitions()
						: $editingHolon->getHolonEditorPropertyDefinitions(),
				), $this->getHolonIllustrationData($editingHolon));
				if ($crossLinkSource && $includeCatalogs) {
					// The source is fixed and is only offered in the editor for its own representation.
					$data['templateCatalog'][] = [
						'id' => (int)$crossLinkSource->getId(),
						'name' => $crossLinkSource->getFullDisplayName(),
						'typeId' => 1,
						'properties' => array_values(array_filter($data['holon']['properties'],
							static fn(array $property): bool => !empty($property['isTemplateProperty']))),
					];
				}
			}

			$data = $this->filterPropertyTypesForEditor($data);
			$data['canAddHolonProperties'] = in_array(true, array_column($data['propertyTypes'], 'canCreate'), true);
			if ($collectiveGovernance) {
				$permissionContext = $editingHolon ?: $contextHolon;
				$collectiveId = $collectiveHolonId > 0 ? $collectiveHolonId : -1;
				foreach ($data['propertyTypes'] as &$type) {
					foreach (['Create' => 'CREATE', 'Edit' => 'EDIT', 'Delete' => 'DELETE'] as $flag => $operation) {
						$type['can' . $flag] = $this->canUsePropertyPermission($permissionContext, Property::permissionKey($operation, $type['id']), $collectiveId, !$editingHolon);
					}
				}
				unset($type);
				$data['canAddHolonProperties'] = in_array(true, array_column($data['propertyTypes'], 'canCreate'), true);
				$permissions = array_column($data['propertyTypes'], null, 'id');
				$applyPermissions = static function (array $definition) use ($permissions): array {
					$permission = $permissions[Property::normalizeType($definition['type'] ?? null)];
					$definition['canEditValue'] = empty($definition['effectiveLocked']) && $permission['canEdit'];
					$definition['canEditDefinition'] = !empty($definition['isDirectProperty']) && $permission['canCreate'];
					$definition['canDelete'] = !empty($definition['isDirectProperty']) && $permission['canDelete'];
					return $definition;
				};
				foreach ($data['templateCatalog'] as &$templateEntry) {
					$templateEntry['properties'] = array_map($applyPermissions, $templateEntry['properties']);
				}
				unset($templateEntry);
				if ($data['holon']) {
					$data['holon']['properties'] = array_map($applyPermissions, $data['holon']['properties']);
				}
			}

			return $this->filterPropertyTypesForEditor($data);
		}

		protected function getSubmittedDirectHolonPropertyDefinitions(array $submittedDefinitions, array $templateDefinitions)
		{
			$templatePropertyIds = array();
			foreach ($templateDefinitions as $definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId > 0) {
					$templatePropertyIds[$propertyId] = true;
				}
			}

			$directDefinitions = array();
			foreach ($submittedDefinitions as $position => $definition) {
				if (!is_array($definition)) {
					continue;
				}
				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId > 0 && isset($templatePropertyIds[$propertyId])) {
					continue;
				}
				if (trim((string)($definition['name'] ?? '')) === '') {
					continue;
				}
				$definition['position'] = (int)$position + 1;
				$definition['isDirectProperty'] = true;
				$definition['isTemplateProperty'] = false;
				$directDefinitions[] = $definition;
			}

			return $directDefinitions;
		}

		// Enregistre holon edite
		protected function parseHolonHistoryListValue($rawValue)
		{
			$rawValue = trim((string)$rawValue);
			if ($rawValue === '') {
				return array();
			}

			$decoded = json_decode($rawValue, true);
			if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
				return array_values($decoded);
			}

			$items = preg_split('/\r\n|\r|\n|\|/', $rawValue);
			return array_values(array_filter(array_map('trim', $items), function ($item) {
				return $item !== '';
			}));
		}

		protected function parseHolonHistoryListItems($rawValue, $formatId)
		{
			if ((int)$formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST) {
				$parts = \dbObject\PropertyFormat::getHtmlListParts($rawValue);
				return array_values($parts['items']);
			}

			return $this->parseHolonHistoryListValue($rawValue);
		}

		protected function buildHolonHistoryListDisplayItem($item, $listItemType)
		{
			$listItemType = trim((string)$listItemType);
			$itemId = is_array($item) ? (int)($item['id'] ?? 0) : (int)$item;
			$label = '';

			if ($itemId > 0 && $listItemType === \dbObject\Property::LIST_ITEM_HOLON) {
				$linkedHolon = new \dbObject\Holon();
				if ($linkedHolon->load($itemId) && $this->containsHolon($linkedHolon)) {
					$label = trim((string)$linkedHolon->getDisplayName());
				}
			}

			if ($itemId > 0 && $listItemType === \dbObject\Property::LIST_ITEM_PROJECT) {
				$project = new \dbObject\Project();
				if ($project->load($itemId) && (int)$project->get('IDorganization') === (int)$this->getId()) {
					$label = trim((string)$project->get('title'));
				}
			}

			if ($itemId > 0 && $listItemType === \dbObject\Property::LIST_ITEM_AUTHORITY) {
				$authority = new \dbObject\Authority();
				if ($authority->load($itemId) && (int)$authority->getOrganizationId() === (int)$this->getId()) {
					$label = trim((string)$authority->get('label'));
				}
			}

			if ($itemId > 0 && $label !== '') {
				return array(
					'id' => $itemId,
					'label' => $label,
				);
			}

			return $item;
		}

		protected function buildHolonHistoryListDisplayItems(array $items, $listItemType)
		{
			return array_map(function ($item) use ($listItemType) {
				return $this->buildHolonHistoryListDisplayItem($item, $listItemType);
			}, array_values($items));
		}

		public function getHolonEditorListDisplayItems($value, $formatId, $listItemType): array
		{
			if (!\dbObject\PropertyFormat::isListFormat((int)$formatId)) return array();
			$items = $this->parseHolonHistoryListItems($value, (int)$formatId);
			$visible = array_values(array_filter($items, static function ($item) {
				return !is_array($item) || empty($item['delete']);
			}));
			return array_map(function ($item) use ($listItemType) {
				if ((string)$listItemType === \dbObject\Property::LIST_ITEM_AUTHORITY
					&& is_array($item) && trim((string)($item['label'] ?? '')) !== '') {
					return ['id' => (int)($item['id'] ?? 0), 'label' => trim((string)$item['label'])];
				}
				if ((string)$listItemType === \dbObject\Property::LIST_ITEM_AUTHORITY
					&& is_array($item) && (string)($item['delegationMode'] ?? '') === 'complete'
					&& (int)($item['parentId'] ?? 0) > 0) {
					$parent = $this->buildHolonHistoryListDisplayItem((int)$item['parentId'], $listItemType);
					$parentLabel = is_array($parent) ? (string)($parent['label'] ?? '') : 'Autorité #' . (int)$item['parentId'];
					return ['id' => 0, 'label' => $parentLabel];
				}
				$display = $this->buildHolonHistoryListDisplayItem($item, $listItemType);
				$itemId = is_array($item) ? (int)($item['id'] ?? 0) : (int)$item;
				if ($itemId > 0 && !is_array($display)) {
					$typeLabel = [
						\dbObject\Property::LIST_ITEM_HOLON => self::formatLexiconText('Holon', $this->getLexicon()),
						\dbObject\Property::LIST_ITEM_PROJECT => 'Projet',
						\dbObject\Property::LIST_ITEM_AUTHORITY => 'Autorité',
					][(string)$listItemType] ?? '';
					if ($typeLabel !== '') return ['id' => $itemId, 'label' => $typeLabel . ' #' . $itemId];
				}
				return $display;
			}, $visible);
		}

		protected function mergeHolonHistoryListValues($ancestorValue, $currentValue)
		{
			$merged = array();
			$seen = array();

			foreach (array_merge($this->parseHolonHistoryListValue($ancestorValue), $this->parseHolonHistoryListValue($currentValue)) as $item) {
				$key = is_array($item)
					? json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
					: trim((string)$item);
				if ($key === '' || isset($seen[$key])) {
					continue;
				}

				$seen[$key] = true;
				$merged[] = $item;
			}

			return count($merged) > 0
				? json_encode(array_values($merged), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
				: '';
		}

		protected function buildHolonHistoryVisibleValue(array $definition)
		{
			$formatId = (int)($definition['formatId'] ?? 0);
			$localValue = \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $definition['value'] ?? '');
			$inheritedValue = \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $definition['inheritedValue'] ?? '');

			if ($formatId === \dbObject\PropertyFormat::FORMAT_LIST) {
				if (!empty($definition['effectiveLocked'])) {
					return $inheritedValue;
				}

				return $this->mergeHolonHistoryListValues($inheritedValue, $localValue);
			}

			if (!\dbObject\PropertyFormat::isHtmlFormat($formatId)) {
				$localValue = trim((string)$localValue);
				$inheritedValue = trim((string)$inheritedValue);
			}

			if (!empty($definition['effectiveLocked'])) {
				return $inheritedValue;
			}

			return !\dbObject\PropertyFormat::isEmptyValue($formatId, $localValue)
				? $localValue
				: $inheritedValue;
		}

		protected function buildPermissionSnapshotFromAssignmentMap(array $assignments)
		{
			$rangeLabels = \dbObject\HolonPermission::getRangeLabels();
			$permissions = array();

			foreach ($assignments as $permissionKey => $ranges) {
				$permissionKey = trim((string)$permissionKey);
				if ($permissionKey === '') {
					continue;
				}

				$permission = \dbObject\Permission::findByKey($permissionKey);
				$title = $permission ? trim((string)$permission->get('title')) : $permissionKey;
				$description = $permission ? trim((string)$permission->get('description')) : '';
				$permissionId = $permission ? (int)$permission->getId() : 0;
				$visibleItems = array();

				foreach ((array)$ranges as $assignment) {
					$range = HolonPermission::getAssignmentRange($assignment);
					if ($range === '') {
						continue;
					}

					$visibleItems[] = array(
						'id' => $range . (HolonPermission::isExtendedAssignment($assignment) ? ':extended' : ''),
						'label' => (string)($rangeLabels[$range] ?? $range) . (HolonPermission::isExtendedAssignment($assignment) ? ' (Autorité étendue)' : ''),
					);
				}

				usort($visibleItems, function ($left, $right) {
					return strcmp(
						mb_strtolower(trim((string)($left['label'] ?? '')), 'UTF-8'),
						mb_strtolower(trim((string)($right['label'] ?? '')), 'UTF-8')
					);
				});

				$permissions[$permissionKey] = array(
					'id' => $permissionId,
					'key' => $permissionKey,
					'name' => $title !== '' ? $title : $permissionKey,
					'shortname' => $permissionKey,
					'description' => $description,
					'visibleItems' => array_values($visibleItems),
					'visibleValue' => implode('; ', array_map(function ($item) {
						return trim((string)($item['label'] ?? ''));
					}, $visibleItems)),
				);
			}

			ksort($permissions);
			return $permissions;
		}

		protected function buildHolonInheritedPermissionSnapshot(\dbObject\Holon $holon)
		{
			$collectedAssignments = array(
				\dbObject\HolonPermission::MEMBER_TYPE_MEMBER => array(),
				\dbObject\HolonPermission::MEMBER_TYPE_ADMIN => array(),
				\dbObject\HolonPermission::MEMBER_TYPE_COLLECTIVE => array(),
			);
			$visitedTemplateIds = array();
			$currentTemplateId = (int)$holon->getTemplateHolon()?->getId();
			$guard = 0;

			while ($currentTemplateId > 0 && $guard < 30) {
				if (isset($visitedTemplateIds[$currentTemplateId])) {
					break;
				}

				$visitedTemplateIds[$currentTemplateId] = true;
				$template = new \dbObject\Holon();
				if (!$template->load($currentTemplateId)) {
					break;
				}

				foreach (\dbObject\HolonPermission::getAssignmentKeyMapForHolon($currentTemplateId) as $memberType => $profileAssignments) {
					$memberType = \dbObject\HolonPermission::normalizeMemberType($memberType);
					foreach ((array)$profileAssignments as $permissionKey => $ranges) {
						$permissionKey = trim((string)$permissionKey);
						if ($permissionKey === '') {
							continue;
						}

						if (!isset($collectedAssignments[$memberType][$permissionKey])) {
							$collectedAssignments[$memberType][$permissionKey] = array();
						}

						foreach ((array)$ranges as $assignment) {
							$range = HolonPermission::getAssignmentRange($assignment);
							if ($range === '') {
								continue;
							}

							$assignmentKey = $range . (HolonPermission::isExtendedAssignment($assignment) ? ':extended' : '');
							$collectedAssignments[$memberType][$permissionKey][$assignmentKey] = $assignment;
						}
					}
				}

				$currentTemplateId = (int)$template->get('IDholon_template');
				$guard++;
			}

			$snapshot = array();
			foreach ($collectedAssignments as $memberType => $profileAssignments) {
				foreach ($profileAssignments as $permissionKey => $ranges) {
					$collectedAssignments[$memberType][$permissionKey] = array_values($ranges);
				}
				$snapshot[$memberType] = $this->buildPermissionSnapshotFromAssignmentMap($collectedAssignments[$memberType]);
			}

			return $snapshot;
		}

		protected function buildHolonHistoryPermissionSnapshot(\dbObject\Holon $holon)
		{
			$holonId = (int)$holon->getId();
			if ($holonId <= 0) {
				return array();
			}

			$assignments = \dbObject\HolonPermission::getAssignmentKeyMapForHolon($holonId);
			$snapshot = array();
			foreach ($assignments as $memberType => $profileAssignments) {
				$profileSnapshot = $this->buildPermissionSnapshotFromAssignmentMap((array)$profileAssignments);
				foreach ($profileSnapshot as $permissionKey => $permissionSnapshot) {
					$historyKey = $memberType . ':' . $permissionKey;
					$permissionSnapshot['memberType'] = $memberType;
					$profileLabel = \dbObject\HolonPermission::getMemberTypeLabels()[$memberType] ?? 'Membre';
					$permissionSnapshot['name'] = $profileLabel . ' - ' . (string)($permissionSnapshot['name'] ?? $permissionKey);
					$snapshot[$historyKey] = $permissionSnapshot;
				}
			}

			return $snapshot;
		}

		protected function buildHolonHistorySnapshot(\dbObject\Holon $holon, array $options = array())
		{
			$options = array_merge(array(
				'propertyMode' => 'editor',
				'includePermissions' => false,
			), $options);

			$propertyDefinitions = $options['propertyMode'] === 'template'
				? $holon->getTemplatePropertyDefinitions()
				: $holon->getHolonEditorPropertyDefinitions();
			$isCrossLink = $holon->isCrossLink();
			$properties = array();

			foreach ($propertyDefinitions as $definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId <= 0) {
					continue;
				}

				$formatId = (int)($definition['formatId'] ?? 0);
				$visibleValue = $isCrossLink
					? PropertyFormat::combineValues($formatId, [$definition['inheritedValue'], $definition['value']])
					: $this->buildHolonHistoryVisibleValue($definition);
				$properties[$propertyId] = array(
					'id' => $propertyId,
					'type' => Property::normalizeType($definition['type'] ?? null),
					'name' => trim((string)($definition['name'] ?? ('Propriété ' . $propertyId))),
					'shortname' => trim((string)($definition['shortname'] ?? '')),
					'formatId' => $formatId,
					'formatName' => (string)($definition['formatName'] ?? ''),
					'listItemType' => (string)($definition['listItemType'] ?? ''),
					'localValue' => (string)($definition['value'] ?? ''),
					'inheritedValue' => (string)($definition['inheritedValue'] ?? ''),
					'visibleValue' => (string)$visibleValue,
					'visibleItems' => \dbObject\PropertyFormat::isListFormat($formatId)
						? $this->buildHolonHistoryListDisplayItems(
							$this->parseHolonHistoryListItems($visibleValue, $formatId),
							(string)($definition['listItemType'] ?? '')
						)
						: array(),
				);
			}

			$parentTemplateName = '';
			$parentTemplateId = (int)$holon->get('IDholon_template');
			if ($parentTemplateId > 0) {
				$parentTemplate = new \dbObject\Holon();
				if ($parentTemplate->load($parentTemplateId)) {
					$parentTemplateName = trim((string)$parentTemplate->getDisplayName());
				}
			}

			return array(
				'holon' => array(
					'id' => (int)$holon->getId(),
					'name' => trim((string)$holon->getDisplayName()),
					'fullName' => trim((string)$holon->get('nomcomplet')),
					'typeId' => (int)$holon->get('IDtypeholon'),
					'typeLabel' => trim((string)$holon->getTypeLabel()),
					'parentId' => (int)$holon->get('IDholon_parent'),
					'templateId' => (int)$holon->get('IDholon_template'),
					'inheritsFromName' => $parentTemplateName,
					'color' => trim((string)$holon->get('color')),
					'icon' => trim((string)$holon->get('icon')),
					'visible' => (bool)$holon->get('visible'),
					'mandatory' => (bool)$holon->get('mandatory'),
					'lockedName' => (bool)$holon->get('lockedname'),
					'lockedIcon' => (bool)$holon->get('lockedicon'),
					'unique' => (bool)$holon->get('unique'),
					'link' => (bool)$holon->get('link'),
					'adminParent' => (bool)$holon->get('adminparent'),
					'adminMin' => max(0, (int)$holon->get('admin_min')),
					'adminMax' => $holon->get('admin_max') === null ? null : (int)$holon->get('admin_max'),
					'lockedAdminMin' => (bool)$holon->get('lockedadminmin'),
					'lockedAdminMax' => (bool)$holon->get('lockedadminmax'),
					'adminMinOverride' => (bool)$holon->get('adminminoverride'),
					'adminMaxOverride' => (bool)$holon->get('adminmaxoverride'),
				),
				'properties' => $properties,
				'permissions' => !empty($options['includePermissions'])
					? $this->buildHolonHistoryPermissionSnapshot($holon)
					: array(),
			);
		}

		protected function buildHolonHistoryPermissionPreview(array $permissionSnapshot)
		{
			$labels = array();
			foreach (($permissionSnapshot['visibleItems'] ?? array()) as $item) {
				$label = trim((string)($item['label'] ?? ''));
				if ($label !== '') {
					$labels[] = $label;
				}
			}

			if (count($labels) === 0) {
				return '';
			}

			return implode('; ', array_slice($labels, 0, 3))
				. (count($labels) > 3 ? '; +' . (count($labels) - 3) . ' autre(s)' : '');
		}

		protected function buildHolonHistoryListItemKey($item)
		{
			return is_array($item)
				? json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
				: trim((string)$item);
		}

		protected function buildHolonHistoryListItemComparableText($item)
		{
			if (is_array($item)) {
				return trim(implode(' ', array_filter(array(
					(string)($item['title'] ?? ''),
					(string)($item['label'] ?? ''),
					(string)($item['value'] ?? ''),
					(string)($item['description'] ?? ''),
					(string)($item['text'] ?? ''),
					(string)($item['id'] ?? ''),
				), function ($value) {
					return trim((string)$value) !== '';
				})));
			}

			return trim((string)$item);
		}

		protected function buildHolonHistoryListItemIdentity($item)
		{
			if (!is_array($item)) {
				return '';
			}

			$id = trim((string)($item['id'] ?? ''));
			if ($id !== '') {
				return 'id:' . mb_strtolower($id, 'UTF-8');
			}

			$title = trim((string)($item['title'] ?? ''));
			if ($title !== '') {
				return 'title:' . mb_strtolower($title, 'UTF-8');
			}

			$label = trim((string)($item['label'] ?? ''));
			if ($label !== '') {
				return 'label:' . mb_strtolower($label, 'UTF-8');
			}

			$value = trim((string)($item['value'] ?? ''));
			$description = trim((string)($item['description'] ?? $item['text'] ?? ''));
			if ($value !== '' && $description === '') {
				return 'value:' . mb_strtolower($value, 'UTF-8');
			}

			return '';
		}

		protected function tokenizeHolonHistoryComparableText($text)
		{
			$text = mb_strtolower(trim((string)$text), 'UTF-8');
			if ($text === '') {
				return array();
			}

			preg_match_all('/[\p{L}\p{N}]+/u', $text, $matches);
			$tokens = array_values(array_unique($matches[0] ?? array()));

			return $tokens;
		}

		protected function computeHolonHistoryListItemSimilarity($beforeItem, $afterItem, $beforeIndex = 0, $afterIndex = 0)
		{
			$beforeIdentity = $this->buildHolonHistoryListItemIdentity($beforeItem);
			$afterIdentity = $this->buildHolonHistoryListItemIdentity($afterItem);
			if ($beforeIdentity !== '' && $beforeIdentity === $afterIdentity) {
				return 2.0;
			}

			$beforeTokens = $this->tokenizeHolonHistoryComparableText($this->buildHolonHistoryListItemComparableText($beforeItem));
			$afterTokens = $this->tokenizeHolonHistoryComparableText($this->buildHolonHistoryListItemComparableText($afterItem));
			$tokenSet = array();
			$sharedCount = 0;

			foreach ($beforeTokens as $token) {
				$tokenSet[$token] = true;
			}
			foreach ($afterTokens as $token) {
				if (isset($tokenSet[$token])) {
					$sharedCount++;
				}
				$tokenSet[$token] = true;
			}

			$unionCount = count($tokenSet);
			$score = $unionCount > 0 ? ($sharedCount / $unionCount) : 0.0;

			$beforeLabel = '';
			$afterLabel = '';
			if (is_array($beforeItem)) {
				$beforeLabel = trim((string)($beforeItem['title'] ?? $beforeItem['label'] ?? ''));
			}
			if (is_array($afterItem)) {
				$afterLabel = trim((string)($afterItem['title'] ?? $afterItem['label'] ?? ''));
			}

			if ($beforeLabel !== '' && $beforeLabel === $afterLabel) {
				$score += 0.9;
			}

			$distance = abs((int)$beforeIndex - (int)$afterIndex);
			if ($distance === 0) {
				$score += 0.15;
			} elseif ($distance === 1) {
				$score += 0.05;
			}

			return $score;
		}

		protected function pairHolonHistoryModifiedListItems(array $removedItems, array $addedItems)
		{
			$removedEntries = array();
			$addedEntries = array();
			$candidates = array();

			foreach (array_values($removedItems) as $index => $item) {
				$removedEntries[] = array(
					'index' => $index,
					'item' => $item,
				);
			}
			foreach (array_values($addedItems) as $index => $item) {
				$addedEntries[] = array(
					'index' => $index,
					'item' => $item,
				);
			}

			foreach ($removedEntries as $removedEntry) {
				foreach ($addedEntries as $addedEntry) {
					$score = $this->computeHolonHistoryListItemSimilarity(
						$removedEntry['item'],
						$addedEntry['item'],
						$removedEntry['index'],
						$addedEntry['index']
					);
					if ($score >= 0.6) {
						$candidates[] = array(
							'before' => $removedEntry,
							'after' => $addedEntry,
							'score' => $score,
							'distance' => abs((int)$removedEntry['index'] - (int)$addedEntry['index']),
						);
					}
				}
			}

			usort($candidates, function ($left, $right) {
				if ((float)$left['score'] === (float)$right['score']) {
					return (int)$left['distance'] <=> (int)$right['distance'];
				}

				return (float)$right['score'] <=> (float)$left['score'];
			});

			$matchedRemovedIndexes = array();
			$matchedAddedIndexes = array();
			$matches = array();

			foreach ($candidates as $candidate) {
				$removedIndex = (int)($candidate['before']['index'] ?? -1);
				$addedIndex = (int)($candidate['after']['index'] ?? -1);
				if (isset($matchedRemovedIndexes[$removedIndex]) || isset($matchedAddedIndexes[$addedIndex])) {
					continue;
				}

				$matchedRemovedIndexes[$removedIndex] = true;
				$matchedAddedIndexes[$addedIndex] = true;
				$matches[] = array(
					'beforeIndex' => $removedIndex,
					'afterIndex' => $addedIndex,
					'before' => $candidate['before']['item'],
					'after' => $candidate['after']['item'],
				);
			}

			return array(
				'matches' => $matches,
				'removed' => array_values(array_filter($removedEntries, function ($entry) use ($matchedRemovedIndexes) {
					return !isset($matchedRemovedIndexes[(int)($entry['index'] ?? -1)]);
				})),
				'added' => array_values(array_filter($addedEntries, function ($entry) use ($matchedAddedIndexes) {
					return !isset($matchedAddedIndexes[(int)($entry['index'] ?? -1)]);
				})),
			);
		}

		protected function buildHolonHistoryListOrderSignature(array $items, array $modifiedItems, $side = 'before')
		{
			$side = $side === 'after' ? 'after' : 'before';
			$pairTokens = array();

			foreach (array_values($modifiedItems) as $pairIndex => $pair) {
				$item = $pair[$side] ?? null;
				$key = $this->buildHolonHistoryListItemKey($item);
				if ($key === '') {
					continue;
				}

				$pairTokens[$key] = '__pair_' . $pairIndex . '__';
			}

			$signature = array();
			foreach ($items as $item) {
				$key = $this->buildHolonHistoryListItemKey($item);
				if ($key === '') {
					continue;
				}

				$signature[] = $pairTokens[$key] ?? '__item_' . $key . '__';
			}

			return $signature;
		}

		protected function limitHolonHistoryText($text, $maxLength = 180)
		{
			$text = trim((string)$text);
			if ($text === '') {
				return '';
			}

			$text = preg_replace('/\s+/u', ' ', $text);
			if (function_exists('mb_strlen') && function_exists('mb_substr')) {
				if (mb_strlen($text, 'UTF-8') <= $maxLength) {
					return $text;
				}

				return rtrim(mb_substr($text, 0, max(1, $maxLength - 5), 'UTF-8')) . '[...]';
			}

			if (strlen($text) <= $maxLength) {
				return $text;
			}

			return rtrim(substr($text, 0, max(1, $maxLength - 5))) . '[...]';
		}

		protected function tokenizeHolonHistoryTextWords($text)
		{
			$text = trim((string)$text);
			if ($text === '') {
				return array();
			}

			$tokens = preg_split('/\s+/u', $text);
			if (!is_array($tokens)) {
				return array();
			}

			return array_values(array_filter(array_map('trim', $tokens), function ($token) {
				return $token !== '';
			}));
		}

		protected function buildHolonHistoryTextDiffOperations($beforeText, $afterText, $maxCells = 40000)
		{
			$beforeTokens = $this->tokenizeHolonHistoryTextWords($beforeText);
			$afterTokens = $this->tokenizeHolonHistoryTextWords($afterText);
			if (count($beforeTokens) === 0 || count($afterTokens) === 0) {
				return null;
			}

			if ((count($beforeTokens) + 1) * (count($afterTokens) + 1) > $maxCells) {
				return null;
			}

			$matrix = array();
			for ($i = 0; $i <= count($beforeTokens); $i++) {
				$matrix[$i] = array_fill(0, count($afterTokens) + 1, 0);
			}

			for ($i = 1; $i <= count($beforeTokens); $i++) {
				for ($j = 1; $j <= count($afterTokens); $j++) {
					if ($beforeTokens[$i - 1] === $afterTokens[$j - 1]) {
						$matrix[$i][$j] = $matrix[$i - 1][$j - 1] + 1;
					} else {
						$matrix[$i][$j] = max($matrix[$i - 1][$j], $matrix[$i][$j - 1]);
					}
				}
			}

			$operations = array();
			$i = count($beforeTokens);
			$j = count($afterTokens);

			while ($i > 0 || $j > 0) {
				if ($i > 0 && $j > 0 && $beforeTokens[$i - 1] === $afterTokens[$j - 1]) {
					$operations[] = array(
						'type' => 'equal',
						'value' => $beforeTokens[$i - 1],
					);
					$i--;
					$j--;
				} elseif ($j > 0 && ($i === 0 || $matrix[$i][$j - 1] > $matrix[$i - 1][$j])) {
					$operations[] = array(
						'type' => 'added',
						'value' => $afterTokens[$j - 1],
					);
					$j--;
				} else {
					$operations[] = array(
						'type' => 'removed',
						'value' => $beforeTokens[$i - 1],
					);
					$i--;
				}
			}

			$operations = array_reverse($operations);
			$merged = array();
			foreach ($operations as $operation) {
				$lastIndex = count($merged) - 1;
				if ($lastIndex >= 0 && $merged[$lastIndex]['type'] === $operation['type']) {
					$merged[$lastIndex]['values'][] = $operation['value'];
					continue;
				}

				$merged[] = array(
					'type' => $operation['type'],
					'values' => array($operation['value']),
				);
			}

			return array(
				'beforeTokens' => $beforeTokens,
				'afterTokens' => $afterTokens,
				'operations' => $merged,
			);
		}

		protected function buildHolonHistoryChangedTextSnippet($beforeText, $afterText, $maxLength = 180, $contextWords = 4)
		{
			$beforeText = preg_replace('/\s+/u', ' ', trim((string)$beforeText));
			$afterText = preg_replace('/\s+/u', ' ', trim((string)$afterText));
			if ($afterText === '') {
				return '';
			}

			$diff = $this->buildHolonHistoryTextDiffOperations($beforeText, $afterText);
			if (!is_array($diff)) {
				return $this->limitHolonHistoryText($afterText, $maxLength);
			}

			$afterTokens = $diff['afterTokens'] ?? array();
			$operations = $diff['operations'] ?? array();
			if (count($afterTokens) === 0 || count($operations) === 0) {
				return $this->limitHolonHistoryText($afterText, $maxLength);
			}

			$segments = array();
			$afterCursor = 0;
			$currentSegmentStart = null;
			$currentSegmentHasAfterTokens = false;

			foreach ($operations as $operation) {
				$type = (string)($operation['type'] ?? '');
				$values = is_array($operation['values'] ?? null) ? $operation['values'] : array();
				$valueCount = count($values);

				if ($type === 'equal') {
					if (!is_null($currentSegmentStart)) {
						$segments[] = array(
							'start' => $currentSegmentStart,
							'end' => $currentSegmentHasAfterTokens ? max($currentSegmentStart, $afterCursor - 1) : max(0, $currentSegmentStart - 1),
						);
						$currentSegmentStart = null;
						$currentSegmentHasAfterTokens = false;
					}

					$afterCursor += $valueCount;
					continue;
				}

				if (is_null($currentSegmentStart)) {
					$currentSegmentStart = $afterCursor;
				}

				if ($type === 'added') {
					$currentSegmentHasAfterTokens = true;
					$afterCursor += $valueCount;
				}
			}

			if (!is_null($currentSegmentStart)) {
				$segments[] = array(
					'start' => $currentSegmentStart,
					'end' => $currentSegmentHasAfterTokens ? max($currentSegmentStart, $afterCursor - 1) : max(0, $currentSegmentStart - 1),
				);
			}

			if (count($segments) === 0) {
				return $this->limitHolonHistoryText($afterText, $maxLength);
			}

			$startIndex = max(0, (int)$segments[0]['start'] - (int)$contextWords);
			$endIndex = min(count($afterTokens) - 1, (int)$segments[count($segments) - 1]['end'] + (int)$contextWords);
			if ($endIndex < $startIndex) {
				$endIndex = min(count($afterTokens) - 1, $startIndex + (int)$contextWords);
			}

			$ellipsisLength = 10;
			while ($startIndex > 0 || $endIndex < count($afterTokens) - 1) {
				$currentTokens = array_slice($afterTokens, $startIndex, $endIndex - $startIndex + 1);
				$currentText = implode(' ', $currentTokens);
				$currentLength = function_exists('mb_strlen')
					? mb_strlen($currentText, 'UTF-8')
					: strlen($currentText);
				$currentLength += $startIndex > 0 ? $ellipsisLength : 0;
				$currentLength += $endIndex < count($afterTokens) - 1 ? $ellipsisLength : 0;

				if ($currentLength >= $maxLength) {
					break;
				}

				$expanded = false;
				if ($startIndex > 0) {
					$candidateTokens = array_slice($afterTokens, $startIndex - 1, $endIndex - $startIndex + 2);
					$candidateText = implode(' ', $candidateTokens);
					$candidateLength = function_exists('mb_strlen')
						? mb_strlen($candidateText, 'UTF-8')
						: strlen($candidateText);
					$candidateLength += ($startIndex - 1) > 0 ? $ellipsisLength : 0;
					$candidateLength += $endIndex < count($afterTokens) - 1 ? $ellipsisLength : 0;
					if ($candidateLength <= $maxLength) {
						$startIndex--;
						$expanded = true;
					}
				}

				if ($endIndex < count($afterTokens) - 1) {
					$candidateTokens = array_slice($afterTokens, $startIndex, $endIndex - $startIndex + 2);
					$candidateText = implode(' ', $candidateTokens);
					$candidateLength = function_exists('mb_strlen')
						? mb_strlen($candidateText, 'UTF-8')
						: strlen($candidateText);
					$candidateLength += $startIndex > 0 ? $ellipsisLength : 0;
					$candidateLength += ($endIndex + 1) < count($afterTokens) - 1 ? $ellipsisLength : 0;
					if ($candidateLength <= $maxLength) {
						$endIndex++;
						$expanded = true;
					}
				}

				if (!$expanded) {
					break;
				}
			}

			$snippetTokens = array_slice($afterTokens, $startIndex, $endIndex - $startIndex + 1);
			$snippet = implode(' ', $snippetTokens);
			if ($startIndex > 0) {
				$snippet = '[...] ' . ltrim($snippet);
			}
			if ($endIndex < count($afterTokens) - 1) {
				$snippet = rtrim($snippet) . ' [...]';
			}

			return trim($snippet);
		}

		protected function formatHolonHistoryDateValue($value)
		{
			$value = trim((string)$value);
			if ($value === '') {
				return '';
			}

			try {
				return (new \DateTime($value))->format('d.m.Y');
			} catch (\Exception $exception) {
				return $value;
			}
		}

		protected function buildHolonHistoryListItemPreview($item, $listItemType = '')
		{
			$listItemType = trim((string)$listItemType);

			if ($listItemType === \dbObject\Property::LIST_ITEM_VALUE) {
				return $this->limitHolonHistoryText(is_array($item) ? trim((string)($item['title'] ?? '')) . ' - ' . strip_tags((string)($item['principle'] ?? '')) : (string)$item);
			}

			if ($listItemType === \dbObject\Property::LIST_ITEM_DETAIL) {
				$title = trim((string)($item['title'] ?? $item['label'] ?? $item['value'] ?? ''));
				$description = trim((string)($item['description'] ?? $item['text'] ?? ''));
				$summary = $title;
				if ($description !== '') {
					$summary .= ($summary !== '' ? ' - ' : '') . $description;
				}

				return $this->limitHolonHistoryText($summary);
			}

			if ($listItemType === \dbObject\Property::LIST_ITEM_DATE) {
				return $this->formatHolonHistoryDateValue($item);
			}

			if ($listItemType === \dbObject\Property::LIST_ITEM_HOLON) {
				$holonId = is_array($item) ? (int)($item['id'] ?? 0) : (int)$item;
				if ($holonId > 0) {
					$holon = new \dbObject\Holon();
					if ($holon->load($holonId)) {
						return $this->limitHolonHistoryText($holon->getDisplayName());
					}
				}
			}

			if ($listItemType === \dbObject\Property::LIST_ITEM_PROJECT) {
				$projectId = is_array($item) ? (int)($item['id'] ?? 0) : (int)$item;
				if ($projectId > 0) {
					$project = new \dbObject\Project();
					if (
						$project->load($projectId)
						&& (int)$project->get('IDorganization') === (int)$this->getId()
					) {
						return $this->limitHolonHistoryText((string)$project->get('title'));
					}
				}
			}

			if ($listItemType === \dbObject\Property::LIST_ITEM_AUTHORITY) {
				$authorityId = is_array($item) ? (int)($item['id'] ?? 0) : (int)$item;
				if ($authorityId > 0) {
					$authority = new \dbObject\Authority();
					if (
						$authority->load($authorityId)
						&& (int)$authority->getOrganizationId() === (int)$this->getId()
					) {
						return $this->limitHolonHistoryText((string)$authority->get('label'));
					}
				}
			}

			if (is_array($item)) {
				return $this->limitHolonHistoryText((string)($item['label'] ?? $item['value'] ?? ''));
			}

			return $this->limitHolonHistoryText((string)$item);
		}

		protected function buildHolonHistoryHtmlTextPreview($html)
		{
			$html = html_entity_decode(
				strip_tags(str_ireplace(array('<br>', '<br/>', '<br />'), ' ', (string)$html)),
				ENT_QUOTES | ENT_HTML5,
				'UTF-8'
			);

			return $this->limitHolonHistoryText($html);
		}

		protected function buildHolonHistoryValuePreview(array $propertySnapshot, array $beforePropertySnapshot = array())
		{
			$formatId = (int)($propertySnapshot['formatId'] ?? 0);
			$value = (string)($propertySnapshot['visibleValue'] ?? '');
			$beforeValue = (string)($beforePropertySnapshot['visibleValue'] ?? '');

			if (\dbObject\PropertyFormat::isListFormat($formatId)) {
				$previews = array();
				foreach (array_slice($propertySnapshot['visibleItems'] ?? array(), 0, 3) as $item) {
					$preview = $this->buildHolonHistoryListItemPreview($item, $propertySnapshot['listItemType'] ?? '');
					if ($preview !== '') {
						$previews[] = $preview;
					}
				}

				$remainingCount = max(0, count($propertySnapshot['visibleItems'] ?? array()) - count($previews));
				if ($remainingCount > 0) {
					$previews[] = '+' . $remainingCount . ' autre(s)';
				}

				return implode('; ', $previews);
			}

			if ($formatId === \dbObject\PropertyFormat::FORMAT_DATE) {
				return $this->formatHolonHistoryDateValue($value);
			}

			if ($formatId === \dbObject\PropertyFormat::FORMAT_HTML) {
				$value = $this->buildHolonHistoryHtmlTextPreview($value);
				$beforeValue = $this->buildHolonHistoryHtmlTextPreview($beforeValue);
			}

			if ($formatId === \dbObject\PropertyFormat::FORMAT_TEXT_HTML) {
				$parts = \dbObject\PropertyFormat::getTextHtmlParts($value);
				$previewParts = array_filter(array(
					trim((string)$parts['text']),
					$this->buildHolonHistoryHtmlTextPreview($parts['detail']),
				), function ($part) {
					return trim((string)$part) !== '';
				});
				return implode(' - ', $previewParts);
			}

			if (
				in_array($formatId, array(\dbObject\PropertyFormat::FORMAT_TEXT, \dbObject\PropertyFormat::FORMAT_HTML), true)
				&& trim($beforeValue) !== ''
				&& trim($value) !== ''
				&& trim($beforeValue) !== trim($value)
			) {
				return $this->buildHolonHistoryChangedTextSnippet($beforeValue, $value);
			}

			return $this->limitHolonHistoryText($value);
		}

		protected function buildHolonHistoryPropertyToken(array $propertySnapshot)
		{
			$propertyId = (int)($propertySnapshot['id'] ?? 0);
			$propertyLabel = trim((string)($propertySnapshot['name'] ?? ('Propriété ' . $propertyId)));

			return \dbObject\History::buildReferenceToken('property', $propertyId, $propertyLabel);
		}

		protected function buildHolonHistoryHolonToken(array $holonSnapshot)
		{
			$holonId = (int)($holonSnapshot['id'] ?? 0);
			$holonName = trim((string)($holonSnapshot['name'] ?? ''));
			$holonTypeId = (int)($holonSnapshot['typeId'] ?? 0);
			$holonTypeLabel = trim((string)($holonSnapshot['typeLabel'] ?? ''));
			$holonLabel = \dbObject\History::formatHolonReferenceLabel($holonName, $holonTypeId, $holonTypeLabel);
			if ($holonLabel === '') {
				$holonLabel = self::formatLexiconText('Holon ', $this->getLexicon()) . $holonId;
			}

			return \dbObject\History::buildReferenceToken('holon', $holonId, $holonLabel);
		}

		protected function buildHolonHistoryPermissionLabel(array $permissionSnapshot, $permissionKey = '')
		{
			$permissionKey = trim((string)$permissionKey);
			$label = trim((string)($permissionSnapshot['name'] ?? $permissionSnapshot['shortname'] ?? ''));
			if ($label !== '') {
				return $label;
			}

			return $permissionKey !== '' ? $permissionKey : 'Droit';
		}

		protected function buildHolonHistoryDiff(array $beforeSnapshot, array $afterSnapshot)
		{
			$messages = array();
			$changes = array();
			$beforeHolon = is_array($beforeSnapshot['holon'] ?? null) ? $beforeSnapshot['holon'] : array();
			$afterHolon = is_array($afterSnapshot['holon'] ?? null) ? $afterSnapshot['holon'] : array();

			if ((string)($beforeHolon['name'] ?? '') !== (string)($afterHolon['name'] ?? '')) {
				$messages[] = 'le nom a été modifié en "' . $this->limitHolonHistoryText((string)($afterHolon['name'] ?? '')) . '"';
				$changes[] = array(
					'type' => 'field_changed',
					'field' => 'name',
					'before' => (string)($beforeHolon['name'] ?? ''),
					'after' => (string)($afterHolon['name'] ?? ''),
				);
			}

			if ((string)($beforeHolon['fullName'] ?? '') !== (string)($afterHolon['fullName'] ?? '')) {
				$messages[] = (string)($afterHolon['fullName'] ?? '') !== ''
					? 'le nom complet a été modifié en "' . $this->limitHolonHistoryText((string)($afterHolon['fullName'] ?? '')) . '"'
					: 'le nom complet a été vide';
				$changes[] = array(
					'type' => 'field_changed',
					'field' => 'fullName',
					'before' => (string)($beforeHolon['fullName'] ?? ''),
					'after' => (string)($afterHolon['fullName'] ?? ''),
				);
			}

			$mediaFields = array(
				'color' => 'la couleur a été modifiée',
				'icon' => "l'icône a été modifiée",
			);
			foreach ($mediaFields as $field => $message) {
				if ((string)($beforeHolon[$field] ?? '') === (string)($afterHolon[$field] ?? '')) {
					continue;
				}

				$messages[] = $message;
				$changes[] = array(
					'type' => 'field_changed',
					'field' => $field,
					'before' => (string)($beforeHolon[$field] ?? ''),
					'after' => (string)($afterHolon[$field] ?? ''),
				);
			}

			$templateBooleanFields = array(
				'visible' => 'visible',
				'mandatory' => 'obligatoire',
				'lockedName' => 'nom verrouille',
				'lockedIcon' => 'icône verrouillée',
				'lockedAdminMin' => 'minimum d’admins verrouille',
				'lockedAdminMax' => 'maximum d’admins verrouille',
				'adminMinOverride' => 'minimum d’admins redéfini',
				'adminMaxOverride' => 'maximum d’admins redéfini',
				'unique' => 'unique',
				'link' => 'lien',
				'adminParent' => 'admin parent',
			);
			foreach ($templateBooleanFields as $field => $label) {
				if ((bool)($beforeHolon[$field] ?? false) === (bool)($afterHolon[$field] ?? false)) {
					continue;
				}

				$messages[] = 'le paramètre "' . $label . '" a été '
					. ((bool)($afterHolon[$field] ?? false) ? 'active' : 'desactive');
				$changes[] = array(
					'type' => 'field_changed',
					'field' => $field,
					'before' => (bool)($beforeHolon[$field] ?? false),
					'after' => (bool)($afterHolon[$field] ?? false),
				);
			}

			$templateIntegerFields = array(
				'adminMin' => 'nombre minimum d’admins',
				'adminMax' => 'nombre maximum d’admins',
			);
			foreach ($templateIntegerFields as $field => $label) {
				if (($beforeHolon[$field] ?? null) === ($afterHolon[$field] ?? null)) {
					continue;
				}

				$messages[] = 'le paramètre "' . $label . '" a été modifié';
				$changes[] = array(
					'type' => 'field_changed',
					'field' => $field,
					'before' => $beforeHolon[$field] ?? null,
					'after' => $afterHolon[$field] ?? null,
				);
			}

			if ((string)($beforeHolon['inheritsFromName'] ?? '') !== (string)($afterHolon['inheritsFromName'] ?? '')) {
				$afterTemplateName = trim((string)($afterHolon['inheritsFromName'] ?? ''));
				if ((string)($beforeHolon['inheritsFromName'] ?? '') === '' && $afterTemplateName !== '') {
					$messages[] = 'le modèle parent a été défini sur "' . $this->limitHolonHistoryText($afterTemplateName) . '"';
				} elseif ((string)($beforeHolon['inheritsFromName'] ?? '') !== '' && $afterTemplateName === '') {
					$messages[] = 'le modèle parent a été retiré';
				} else {
					$messages[] = 'le modèle parent a été modifié en "' . $this->limitHolonHistoryText($afterTemplateName) . '"';
				}

				$changes[] = array(
					'type' => 'field_changed',
					'field' => 'inheritsFromName',
					'before' => (string)($beforeHolon['inheritsFromName'] ?? ''),
					'after' => (string)($afterHolon['inheritsFromName'] ?? ''),
				);
			}

			$beforeProperties = is_array($beforeSnapshot['properties'] ?? null) ? $beforeSnapshot['properties'] : array();
			$afterProperties = is_array($afterSnapshot['properties'] ?? null) ? $afterSnapshot['properties'] : array();
			$propertyIds = array_unique(array_merge(array_keys($beforeProperties), array_keys($afterProperties)));
			sort($propertyIds);

			foreach ($propertyIds as $propertyId) {
				$beforeProperty = $beforeProperties[$propertyId] ?? null;
				$afterProperty = $afterProperties[$propertyId] ?? null;

				if (!is_array($beforeProperty) && !is_array($afterProperty)) {
					continue;
				}

				$propertySnapshot = is_array($afterProperty) ? $afterProperty : $beforeProperty;
				$propertyToken = $this->buildHolonHistoryPropertyToken($propertySnapshot);
				$formatId = (int)($propertySnapshot['formatId'] ?? 0);

				if (!is_array($beforeProperty)) {
					$messages[] = 'la propriété ' . $propertyToken . ' a été ajoutée';
					$changes[] = array(
						'type' => 'property_added',
						'propertyId' => (int)$propertyId,
						'after' => $afterProperty,
					);
					continue;
				}

				if (!is_array($afterProperty)) {
					$messages[] = 'la propriété ' . $propertyToken . ' a été retirée';
					$changes[] = array(
						'type' => 'property_removed',
						'propertyId' => (int)$propertyId,
						'before' => $beforeProperty,
					);
					continue;
				}

				if (($beforeProperty['type'] ?? 'type1') !== ($afterProperty['type'] ?? 'type1')) {
					$messages[] = 'le type de la propriété ' . $propertyToken . ' a été modifié';
					$changes[] = [
						'type' => 'property_type_changed',
						'propertyId' => (int)$propertyId,
						'before' => $beforeProperty['type'] ?? 'type1',
						'after' => $afterProperty['type'] ?? 'type1',
					];
				}

				if (\dbObject\PropertyFormat::isListFormat($formatId)) {
					if ($formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST) {
						$beforeParts = \dbObject\PropertyFormat::getHtmlListParts((string)($beforeProperty['visibleValue'] ?? ''));
						$afterParts = \dbObject\PropertyFormat::getHtmlListParts((string)($afterProperty['visibleValue'] ?? ''));
						$beforeHtml = $this->buildHolonHistoryHtmlTextPreview($beforeParts['before'])
							. ' ' . $this->buildHolonHistoryHtmlTextPreview($beforeParts['after']);
						$afterHtml = $this->buildHolonHistoryHtmlTextPreview($afterParts['before'])
							. ' ' . $this->buildHolonHistoryHtmlTextPreview($afterParts['after']);
						if (trim($beforeHtml) !== trim($afterHtml)) {
							$messages[] = 'le contenu HTML de ' . $propertyToken . ' a été modifié'
								. (($preview = $this->buildHolonHistoryChangedTextSnippet($beforeHtml, $afterHtml)) !== '' ? ' : ' . $preview : '');
							$changes[] = array(
								'type' => 'property_html_changed',
								'propertyId' => (int)$propertyId,
								'before' => $beforeParts,
								'after' => $afterParts,
							);
						}
					}
					$beforeItemsByKey = array();
					foreach ($beforeProperty['visibleItems'] ?? array() as $item) {
						$key = $this->buildHolonHistoryListItemKey($item);
						if ($key !== '') {
							$beforeItemsByKey[$key] = $item;
						}
					}

					$afterItemsByKey = array();
					foreach ($afterProperty['visibleItems'] ?? array() as $item) {
						$key = $this->buildHolonHistoryListItemKey($item);
						if ($key !== '') {
							$afterItemsByKey[$key] = $item;
						}
					}

					$addedItems = array_values(array_diff_key($afterItemsByKey, $beforeItemsByKey));
					$removedItems = array_values(array_diff_key($beforeItemsByKey, $afterItemsByKey));
					$pairing = $this->pairHolonHistoryModifiedListItems($removedItems, $addedItems);
					$modifiedItems = array_values($pairing['matches'] ?? array());
					$removedItems = array_map(function ($entry) {
						return $entry['item'] ?? null;
					}, $pairing['removed'] ?? array());
					$removedItems = array_values(array_filter($removedItems, function ($item) {
						return !is_null($item);
					}));
					$addedItems = array_map(function ($entry) {
						return $entry['item'] ?? null;
					}, $pairing['added'] ?? array());
					$addedItems = array_values(array_filter($addedItems, function ($item) {
						return !is_null($item);
					}));

					if (count($modifiedItems) > 0) {
						$itemPreviews = array();
						foreach (array_slice($modifiedItems, 0, 3) as $itemPair) {
							$beforePreview = $this->buildHolonHistoryListItemPreview($itemPair['before'] ?? null, $beforeProperty['listItemType'] ?? '');
							$afterPreview = $this->buildHolonHistoryListItemPreview($itemPair['after'] ?? null, $afterProperty['listItemType'] ?? '');
							if ($beforePreview !== '' && $afterPreview !== '' && $beforePreview !== $afterPreview) {
								$itemPreviews[] = $beforePreview . ' -> ' . $afterPreview;
							} elseif ($afterPreview !== '') {
								$itemPreviews[] = $afterPreview;
							} elseif ($beforePreview !== '') {
								$itemPreviews[] = $beforePreview;
							}
						}

						$modifiedCount = count($modifiedItems);
						$messages[] = $modifiedCount . ' ' . ($modifiedCount > 1 ? 'éléments ont été modifiés dans ' : 'élément a été modifié dans ') . $propertyToken
							. (count($itemPreviews) > 0 ? ' : ' . implode('; ', $itemPreviews) : '');
						$changes[] = array(
							'type' => 'property_list_changed',
							'propertyId' => (int)$propertyId,
							'items' => $modifiedItems,
						);
					}

					if (count($addedItems) > 0) {
						$itemPreviews = array();
						foreach (array_slice($addedItems, 0, 3) as $item) {
							$preview = $this->buildHolonHistoryListItemPreview($item, $afterProperty['listItemType'] ?? '');
							if ($preview !== '') {
								$itemPreviews[] = $preview;
							}
						}

						$addedCount = count($addedItems);
						$messages[] = $addedCount . ' ' . ($addedCount > 1 ? 'éléments ont été ajoutes a ' : 'élément a été ajoute a ') . $propertyToken
							. (count($itemPreviews) > 0 ? ' : ' . implode('; ', $itemPreviews) : '');
						$changes[] = array(
							'type' => 'property_list_added',
							'propertyId' => (int)$propertyId,
							'items' => $addedItems,
						);
					}

					if (count($removedItems) > 0) {
						$itemPreviews = array();
						foreach (array_slice($removedItems, 0, 3) as $item) {
							$preview = $this->buildHolonHistoryListItemPreview($item, $beforeProperty['listItemType'] ?? '');
							if ($preview !== '') {
								$itemPreviews[] = $preview;
							}
						}

						$removedCount = count($removedItems);
						$messages[] = $removedCount . ' ' . ($removedCount > 1 ? 'éléments ont été retirés de ' : 'élément a été retiré de ') . $propertyToken
							. (count($itemPreviews) > 0 ? ' : ' . implode('; ', $itemPreviews) : '');
						$changes[] = array(
							'type' => 'property_list_removed',
							'propertyId' => (int)$propertyId,
							'items' => $removedItems,
						);
					}

					$beforeOrderSignature = $this->buildHolonHistoryListOrderSignature(
						array_values($beforeProperty['visibleItems'] ?? array()),
						$modifiedItems,
						'before'
					);
					$afterOrderSignature = $this->buildHolonHistoryListOrderSignature(
						array_values($afterProperty['visibleItems'] ?? array()),
						$modifiedItems,
						'after'
					);

					if (
						count($addedItems) === 0
						&& count($removedItems) === 0
						&& $beforeOrderSignature !== $afterOrderSignature
					) {
						$messages[] = 'les éléments de ' . $propertyToken . ' ont été reordonnes';
						$changes[] = array(
							'type' => 'property_list_reordered',
							'propertyId' => (int)$propertyId,
							'before' => array_values($beforeProperty['visibleItems'] ?? array()),
							'after' => array_values($afterProperty['visibleItems'] ?? array()),
						);
					}

					continue;
				}

				$beforeValue = (string)($beforeProperty['visibleValue'] ?? '');
				$afterValue = (string)($afterProperty['visibleValue'] ?? '');
				if ($beforeValue === $afterValue) {
					continue;
				}

				$afterPreview = $this->buildHolonHistoryValuePreview($afterProperty, $beforeProperty);
				if ($beforeValue === '' && $afterValue !== '') {
					$messages[] = 'la propriété ' . $propertyToken . ' a été renseignée'
						. ($afterPreview !== '' ? ' : ' . $afterPreview : '');
				} elseif ($beforeValue !== '' && $afterValue === '') {
					$messages[] = 'la propriété ' . $propertyToken . ' a été vidée';
				} else {
					$messages[] = 'la propriété ' . $propertyToken . ' a été modifiée'
						. ($afterPreview !== '' ? ' : ' . $afterPreview : '');
				}

				$changes[] = array(
					'type' => 'property_value_changed',
					'propertyId' => (int)$propertyId,
					'before' => $beforeProperty,
					'after' => $afterProperty,
				);
			}

			$beforePermissions = is_array($beforeSnapshot['permissions'] ?? null) ? $beforeSnapshot['permissions'] : array();
			$afterPermissions = is_array($afterSnapshot['permissions'] ?? null) ? $afterSnapshot['permissions'] : array();
			$permissionKeys = array_unique(array_merge(array_keys($beforePermissions), array_keys($afterPermissions)));
			sort($permissionKeys);

			foreach ($permissionKeys as $permissionKey) {
				$beforePermission = $beforePermissions[$permissionKey] ?? null;
				$afterPermission = $afterPermissions[$permissionKey] ?? null;
				$permissionSnapshot = is_array($afterPermission) ? $afterPermission : $beforePermission;
				$permissionLabel = $this->buildHolonHistoryPermissionLabel(is_array($permissionSnapshot) ? $permissionSnapshot : array(), $permissionKey);

				if (!is_array($beforePermission) && is_array($afterPermission)) {
					$messages[] = 'le droit "' . $permissionLabel . '" a été ajoute'
						. (($preview = $this->buildHolonHistoryPermissionPreview($afterPermission)) !== '' ? ' : ' . $preview : '');
					$changes[] = array(
						'type' => 'permission_added',
						'permissionKey' => $permissionKey,
						'after' => $afterPermission,
					);
					continue;
				}

				if (is_array($beforePermission) && !is_array($afterPermission)) {
					$messages[] = 'le droit "' . $permissionLabel . '" a été retiré';
					$changes[] = array(
						'type' => 'permission_removed',
						'permissionKey' => $permissionKey,
						'before' => $beforePermission,
					);
					continue;
				}

				if (!is_array($beforePermission) || !is_array($afterPermission)) {
					continue;
				}

				$beforeItems = array_values($beforePermission['visibleItems'] ?? array());
				$afterItems = array_values($afterPermission['visibleItems'] ?? array());
				if (json_encode($beforeItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) === json_encode($afterItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) {
					continue;
				}

				$addedItems = array_values(array_udiff($afterItems, $beforeItems, function ($left, $right) {
					return strcmp((string)($left['id'] ?? ''), (string)($right['id'] ?? ''));
				}));
				$removedItems = array_values(array_udiff($beforeItems, $afterItems, function ($left, $right) {
					return strcmp((string)($left['id'] ?? ''), (string)($right['id'] ?? ''));
				}));

				$message = 'les portées du droit "' . $permissionLabel . '" ont été modifiées';
				$messageParts = array();
				if (count($addedItems) > 0) {
					$messageParts[] = '+ ' . implode(', ', array_map(function ($item) {
						return trim((string)($item['label'] ?? ''));
					}, $addedItems));
				}
				if (count($removedItems) > 0) {
					$messageParts[] = '- ' . implode(', ', array_map(function ($item) {
						return trim((string)($item['label'] ?? ''));
					}, $removedItems));
				}
				if (count($messageParts) > 0) {
					$message .= ' : ' . implode(' ; ', $messageParts);
				}

				$messages[] = $message;
				$changes[] = array(
					'type' => 'permission_changed',
					'permissionKey' => $permissionKey,
					'before' => $beforePermission,
					'after' => $afterPermission,
					'added' => $addedItems,
					'removed' => $removedItems,
				);
			}

			return array(
				'messages' => $messages,
				'changes' => $changes,
			);
		}

		protected function recordHolonUpdateHistory(\dbObject\Holon $holon, $authorUserId, array $beforeSnapshot, array $afterSnapshot)
		{
			$diff = $this->buildHolonHistoryDiff($beforeSnapshot, $afterSnapshot);
			if (count($diff['changes']) === 0) {
				return;
			}

			$messageLines = array();
			foreach ($diff['messages'] as $message) {
				$message = trim((string)$message);
				if ($message === '') {
					continue;
				}

				$messageLines[] = '- ' . rtrim($message, ". \t\n\r\0\x0B") . '.';
			}

			$content = 'Modification de ' . $this->buildHolonHistoryHolonToken($afterSnapshot['holon'] ?? array()) . ' :';
			if (count($messageLines) > 0) {
				$content .= "\n" . implode("\n", $messageLines);
			}

			\dbObject\History::createEntry(
				(int)$this->getId(),
				(int)$authorUserId,
				'holon_updated',
				$content,
				array(
					'IDholon' => (int)$holon->getId(),
					'before' => $beforeSnapshot,
					'after' => $afterSnapshot,
					'changes' => $diff['changes'],
				),
				'holon',
				(int)$holon->getId()
			);
		}

		protected function recordHolonCreatedHistory(\dbObject\Holon $holon, $authorUserId, array $afterSnapshot, ?string $content = null)
		{
			$content ??= 'Création de ' . $this->buildHolonHistoryHolonToken($afterSnapshot['holon'] ?? array()) . '.';

			return \dbObject\History::createEntry(
				(int)$this->getId(),
				(int)$authorUserId,
				'holon_created',
				$content,
				array(
					'IDholon' => (int)$holon->getId(),
					'after' => $afterSnapshot,
				),
				'holon',
				(int)$holon->getId()
			);
		}

		protected function recordAuthorityHistory(\dbObject\Holon $holon, $authorUserId, $action, $content, array $parameters = array())
		{
			$holonId = (int)$holon->getId();
			$holonToken = \dbObject\History::buildReferenceToken(
				'holon',
				$holonId,
				$holon->getDisplayName()
			);
			$content = trim((string)$content);
			if ($holonId > 0 && strpos($content, \dbObject\History::buildHolonSearchNeedle($holonId)) === false) {
				$content .= ' Autorité confiée a ' . $holonToken . '.';
			}
			$parameters['IDholon'] = $holonId;

			\dbObject\History::createEntry(
				(int)$this->getId(),
				(int)$authorUserId,
				(string)$action,
				(string)$content,
				$parameters,
				'holon',
				$holonId
			);
		}

		protected function getAuthorityHistoryLabel($authorityId)
		{
			$authorityId = (int)$authorityId;
			if ($authorityId <= 0) {
				return 'aucune autorité parente';
			}

			$authority = new \dbObject\Authority();
			if (!$authority->load($authorityId)) {
				return 'autorité #' . $authorityId;
			}

			$label = trim((string)$authority->get('label'));
			return $label !== '' ? $label : 'autorité #' . $authorityId;
		}

		protected function syncTemplateAuthorityInstances(\dbObject\Holon $template)
		{
			$rootHolon = $this->getStructuralRootHolon();
			$templateId = (int)$template->getId();
			if (!$rootHolon || $templateId <= 0) {
				return array();
			}

			$sourceAuthorities = new \dbObject\ArrayAuthority();
			$sourceAuthorities->loadForHolon($templateId);
			$sourceById = array();
			foreach ($sourceAuthorities as $sourceAuthority) {
				$sourceId = (int)$sourceAuthority->getId();
				if ($sourceId > 0 && (int)$sourceAuthority->get('IDauthority_template') <= 0 && !empty($sourceAuthority->get('is_local'))) {
					$sourceById[$sourceId] = $sourceAuthority;
				}
			}
			if (count($sourceById) === 0) {
				return array();
			}

			$instancesByHolonId = array();
			foreach ($this->getOrganizationHolonIds() as $holonId) {
				$holon = new \dbObject\Holon();
				if (!$holon->load((int)$holonId) || $holon->isTemplateNode((int)$rootHolon->getId())) {
					continue;
				}
				if (!in_array($templateId, $holon->getTemplateLineageIds(), true)) {
					continue;
				}

				$instancesBySourceId = array();
				$existingAuthorities = new \dbObject\ArrayAuthority();
				$existingAuthorities->loadForHolon((int)$holon->getId());
				foreach ($existingAuthorities as $existingAuthority) {
					$sourceId = (int)$existingAuthority->get('IDauthority_template');
					if ($sourceId > 0 && isset($sourceById[$sourceId])) {
						$instancesBySourceId[$sourceId] = $existingAuthority;
					}
				}

				foreach ($sourceById as $sourceId => $sourceAuthority) {
					$instance = $instancesBySourceId[$sourceId] ?? new \dbObject\Authority();
					$instance->set('IDholon', (int)$holon->getId());
					$instance->set('IDauthority_template', $sourceId);
					$instance->set('IDauthority_parent', null);
					$instance->set('label', (string)$sourceAuthority->get('label'));
					$instance->set('description', $sourceAuthority->get('description'));
					$instance->set('is_local', true);
					$instance->set('template_origin_lost', false);
					$instance->set('is_shell', false);
					$saveResult = $instance->save();
					if (!is_array($saveResult) || empty($saveResult['status'])) {
						continue;
					}
					$instancesByHolonId[(int)$holon->getId()][$sourceId] = (int)$instance->getId();
				}
			}

			return $instancesByHolonId;
		}

		public function ensureTemplateAuthorityInstancesForHolon(\dbObject\Holon $holon)
		{
			$rootHolon = $this->getStructuralRootHolon();
			if (!($rootHolon instanceof \dbObject\Holon) || !$this->containsHolon($holon)) {
				return;
			}

			foreach ($holon->getTemplateLineageIds() as $templateId) {
				$template = new \dbObject\Holon();
				if (!$template->load((int)$templateId) || !$template->isTemplateNode((int)$rootHolon->getId())) {
					continue;
				}
				$this->normalizeTemplateLocalAuthorities($template);
				$this->syncTemplateAuthorityInstances($template);
			}
		}

		protected function normalizeTemplateLocalAuthorities(\dbObject\Holon $template)
		{
			$authorities = new \dbObject\ArrayAuthority();
			$authorities->loadForHolon((int)$template->getId());
			foreach ($authorities as $authority) {
				if ((int)$authority->get('IDauthority_template') > 0 || (int)$authority->get('IDauthority_parent') > 0 || !empty($authority->get('is_local'))) {
					continue;
				}
				$authority->set('is_local', true);
				$authority->save();
			}
		}

		protected function remapTemplateAuthorityListValue($rawValue, $formatId, array $authorityIdMap)
		{
			return \dbObject\PropertyFormat::remapListReferenceIds($rawValue, $formatId, $authorityIdMap);
		}

		protected function remapTemplateAuthorityPropertyValues(\dbObject\Holon $holon, array &$submittedValuesByPropertyId, array &$propertyDefinitions)
		{
			$authorityIdMap = array();
			$authorities = new \dbObject\ArrayAuthority();
			$authorities->loadForHolon((int)$holon->getId());
			foreach ($authorities as $authority) {
				$sourceId = (int)$authority->get('IDauthority_template');
				if ($sourceId > 0) {
					$authorityIdMap[$sourceId] = (int)$authority->getId();
				}
			}
			if (count($authorityIdMap) === 0) {
				return;
			}

			foreach ($propertyDefinitions as &$definition) {
				if (
					(string)($definition['listItemType'] ?? '') !== \dbObject\Property::LIST_ITEM_AUTHORITY
					|| !\dbObject\PropertyFormat::isListFormat((int)($definition['formatId'] ?? 0))
				) {
					continue;
				}
				$propertyId = (int)($definition['id'] ?? 0);
				$formatId = (int)($definition['formatId'] ?? 0);
				$definition['inheritedValue'] = $this->remapTemplateAuthorityListValue($definition['inheritedValue'] ?? '', $formatId, $authorityIdMap);
				if ($propertyId > 0 && array_key_exists($propertyId, $submittedValuesByPropertyId)) {
					$submittedValuesByPropertyId[$propertyId] = $this->remapTemplateAuthorityListValue($submittedValuesByPropertyId[$propertyId], $formatId, $authorityIdMap);
				}
			}
			unset($definition);
		}

		protected function syncSubmittedAuthorityPropertyValues(\dbObject\Holon $holon, array &$submittedValuesByPropertyId, array $propertyDefinitions, $authorUserId = 0, array $options = array())
		{
			$allowLocalRoot = !empty($options['allowLocalRoot']);
			$isTemplateSource = !empty($options['isTemplateSource']);
			$parseItems = static function ($rawValue, $formatId) {
				$rawValue = trim((string)$rawValue);
				if ($rawValue === '') {
					return array();
				}

				$decoded = json_decode($rawValue, true);
				if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
					return array();
				}

				if ((int)$formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST) {
					return is_array($decoded['items'] ?? null) ? array_values($decoded['items']) : array();
				}

				return array_values($decoded);
			};

			$serializeItems = static function ($rawValue, $formatId, array $items) {
				if ((int)$formatId === \dbObject\PropertyFormat::FORMAT_HTML_LIST) {
					$parts = json_decode(trim((string)$rawValue), true);
					if (!is_array($parts)) {
						$parts = array();
					}
					$parts['items'] = array_values($items);
					return json_encode($parts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
				}

				return count($items) > 0
					? json_encode(array_values($items), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
					: '';
			};

			$removedAuthorityIds = array();
			$existingValuesByPropertyId = array();
			foreach ($holon->getHolonProperties() as $holonProperty) {
				$existingValuesByPropertyId[(int)$holonProperty->get('IDproperty')] = (string)$holonProperty->get('value');
			}

			$parentAuthorityIds = array();
			$parentHolon = $holon->getAuthorityParentHolon();
			if ($parentHolon instanceof \dbObject\Holon) {
				$parentAuthorities = new \dbObject\ArrayAuthority();
				$parentAuthorities->loadForHolon((int)$parentHolon->getId());
				foreach ($parentAuthorities as $parentAuthority) {
					$parentAuthorityId = (int)$parentAuthority->getId();
					if ($parentAuthorityId > 0) {
						$parentAuthorityIds[$parentAuthorityId] = true;
					}
				}
			}

			foreach ($propertyDefinitions as $definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if (!$holon->isPropertyEnabled($propertyId)) continue;
				$formatId = (int)($definition['formatId'] ?? 0);
				if (
					$propertyId <= 0
					|| (string)($definition['listItemType'] ?? '') !== \dbObject\Property::LIST_ITEM_AUTHORITY
					|| !\dbObject\PropertyFormat::isListFormat($formatId)
					|| (!$isTemplateSource && !empty($definition['effectiveLocked']))
				) {
					continue;
				}

				$currentItems = $parseItems($existingValuesByPropertyId[$propertyId] ?? '', $formatId);
				$allowedExistingIds = array();
				foreach ($currentItems as $currentItem) {
					$currentId = is_array($currentItem) ? (int)($currentItem['id'] ?? 0) : (int)$currentItem;
					if ($currentId > 0) {
						$allowedExistingIds[$currentId] = true;
					}
				}
				if (!empty($options['allowTemplateInstances'])) {
					$templateAuthorities = new \dbObject\ArrayAuthority();
					$templateAuthorities->loadForHolon((int)$holon->getId());
					foreach ($templateAuthorities as $templateAuthority) {
						if ($templateAuthority->isTemplateInstance()) {
							$allowedExistingIds[(int)$templateAuthority->getId()] = true;
						}
					}
				}

				$rawValue = (string)($submittedValuesByPropertyId[$propertyId] ?? '');
				$submittedItems = $parseItems($rawValue, $formatId);
				$resolvedIds = array();
				$seenIds = array();

				foreach ($submittedItems as $submittedItem) {
					$existingId = is_array($submittedItem) ? (int)($submittedItem['id'] ?? 0) : (int)$submittedItem;
					if ($existingId > 0) {
						if (isset($removedAuthorityIds[$existingId])) {
							continue;
						}
						if (!isset($allowedExistingIds[$existingId])) {
							return array(
								'status' => false,
								'message' => self::uiMessage('une_autorite_existante_ne_peut_pas_etre_ajoutee_a_cette_propriete'),
							);
						}

						$authority = new \dbObject\Authority();
						$isDeletion = is_array($submittedItem) && !empty($submittedItem['delete']);
						if (
							!$authority->load($existingId)
							|| (int)$authority->get('IDholon') !== (int)$holon->getId()
						) {
							if ($isDeletion) {
								// The stored list can still reference a missing or foreign authority.
								// Remove only this reference; never delete an authority owned elsewhere.
								continue;
							}
							return array(
								'status' => false,
'message' => self::uiMessage('cette_autorite_ne_peut_pas_etre_modifiee_depuis_cet_espace'),
							);
						}

						$before = array(
							'label' => trim((string)$authority->get('label')),
							'description' => trim((string)$authority->get('description')),
							'parentId' => (int)$authority->get('IDauthority_parent'),
							'parentLabel' => $this->getAuthorityHistoryLabel((int)$authority->get('IDauthority_parent')),
						);
						if ($isDeletion) {
							if ($authority->isTemplateInstance()) {
								return array(
									'status' => false,
									'message' => self::uiMessage('cette_autorite_est_geree_par_son_modele_et_ne_peut_pas_etre_modifiee_ici'),
								);
							}
							$deletionPlan = is_array($submittedItem['deletionPlan'] ?? null)
								? $submittedItem['deletionPlan']
								: array();
							$deletionResult = $authority->applyDeletionPlan($deletionPlan);
							if (empty($deletionResult['status'])) {
								return array(
									'status' => false,
									'message' => (string)($deletionResult['text'] ?? self::uiMessage('copy.cette_autorite_ne_peut_pas_etre_traitee')),
								);
							}
							foreach (array_merge($deletionResult['deletedAuthorityIds'] ?? array(), $deletionResult['movedAuthorityIds'] ?? array()) as $removedId) {
								$removedAuthorityIds[(int)$removedId] = true;
							}

							$authorityRetained = !empty($deletionResult['authorityRetained']);
							$reactivatedShellId = (int)($deletionResult['reactivatedShellId'] ?? 0);
							$historyAction = $reactivatedShellId > 0
								? 'authority_complete_delegation_reversed'
								: ($authorityRetained ? 'authority_reassigned' : 'authority_deleted');
							$historyContent = $reactivatedShellId > 0
								? self::uiMessage('copy.annulation_de_la_delegation_complete_de_l_autorite_label_l_autorite_so', ['label' => $before['label']])
								: ($authorityRetained
									? self::uiMessage('copy.remontee_de_l_autorite_label_value', ['label' => $before['label'], 'value' => self::formatLexiconText('" au holon parent.', $this->getLexicon())])
									: self::uiMessage('copy.suppression_de_l_autorite_label', ['label' => $before['label']]));
							$propertyReferenceCount = (int)($deletionResult['movedPropertyReferenceCount'] ?? 0);
							if ($propertyReferenceCount > 0) {
								$historyContent .= self::uiMessage('copy.propertyreferencecount_rattachement_value_de_propriete_remonte_value_2', ['propertyReferenceCount' => $propertyReferenceCount, 'value' => $propertyReferenceCount > 1 ? 's' : '', 'value_2' => $propertyReferenceCount > 1 ? 's' : '', 'value_3' => self::formatLexiconText(' au holon parent.', $this->getLexicon())]);
							}
							$removedReferenceCount = (int)($deletionResult['removedPropertyReferenceCount'] ?? 0);
							if ($removedReferenceCount > 0) {
								$historyContent .= ' ' . $removedReferenceCount . ' reference' . ($removedReferenceCount > 1 ? 's' : '') . ' retiree' . ($removedReferenceCount > 1 ? 's' : '') . ' des listes.';
							}
							$this->recordAuthorityHistory(
								$holon,
								$authorUserId,
								$historyAction,
								$historyContent,
								array(
									'IDauthority' => $existingId,
									'before' => $before,
									'deletionPlan' => $deletionResult['plan'] ?? array(),
									'deletedAuthorityIds' => $deletionResult['deletedAuthorityIds'] ?? array(),
									'movedAuthorityIds' => $deletionResult['movedAuthorityIds'] ?? array(),
									'deletedRuleIds' => $deletionResult['deletedRuleIds'] ?? array(),
									'movedRuleIds' => $deletionResult['movedRuleIds'] ?? array(),
									'movedPropertyReferenceCount' => $propertyReferenceCount,
									'removedPropertyReferenceCount' => $removedReferenceCount,
									'reactivatedShellId' => $reactivatedShellId,
								)
							);
							continue;
						}

						if (is_array($submittedItem) && (
							array_key_exists('label', $submittedItem)
							|| array_key_exists('parentId', $submittedItem)
							|| array_key_exists('description', $submittedItem)
						)) {
							if ($authority->isTemplateInstance()) {
								return array(
									'status' => false,
									'message' => self::uiMessage('cette_autorite_est_geree_par_son_modele_et_ne_peut_pas_etre_modifiee_ici'),
								);
							}
							$label = trim((string)($submittedItem['label'] ?? $before['label']));
							$parentId = array_key_exists('parentId', $submittedItem)
								? (int)$submittedItem['parentId']
								: $before['parentId'];
							$description = trim((string)($submittedItem['description'] ?? $before['description']));
							$isLocal = array_key_exists('isLocal', $submittedItem)
								? !empty($submittedItem['isLocal'])
								: !empty($authority->get('is_local'));
							$canCreateRootAuthority = (int)$holon->get('IDtypeholon') === 4 || ($allowLocalRoot && $isLocal);
							if ($label === '' || ($parentId <= 0 && !$canCreateRootAuthority)) {
								return array(
									'status' => false,
									'message' => $canCreateRootAuthority
										? self::uiMessage('copy.chaque_autorite_doit_avoir_un_nom')
										: self::uiMessage('copy.chaque_autorite_doit_avoir_un_nom_et_une_autorite_parente'),
								);
							}
							if ($parentId > 0 && !isset($parentAuthorityIds[$parentId])) {
								return array(
									'status' => false,
									'message' => self::uiMessage('l_autorite_parente_doit_etre_confiee_au_premier_cercle_parent'),
								);
							}

							$authority->set('label', $label);
							$authority->set('IDauthority_parent', $parentId > 0 ? $parentId : null);
							$authority->set('description', $description !== '' ? $description : null);
							$authority->set('is_local', $isLocal);
							$saveResult = $authority->save();
							if (empty($saveResult['status'])) {
								return array(
									'status' => false,
									'message' => self::uiMessage('cette_autorite_n_a_pas_pu_etre_modifiee'),
								);
							}

							$changes = array();
							if ($before['label'] !== $label) {
								$changes[] = 'le nom est passe de "' . $before['label'] . '" a "' . $label . '"';
							}
							if ($before['parentId'] !== $parentId) {
								$changes[] = self::uiMessage('copy.l_autorite_parente_est_maintenant_value', ['value' => $this->getAuthorityHistoryLabel($parentId)]);
							}
							if ($before['description'] !== $description) {
								$changes[] = self::uiMessage('copy.la_description_a_ete_modifiee');
							}
							if (count($changes) > 0) {
								$this->recordAuthorityHistory(
									$holon,
									$authorUserId,
									'authority_updated',
									self::uiMessage('copy.modification_de_l_autorite_label_value', ['label' => $label, 'value' => implode('; ', $changes)]),
									array('IDauthority' => $existingId, 'before' => $before, 'after' => array(
										'label' => $label,
										'description' => $description,
										'parentId' => $parentId,
										'parentLabel' => $this->getAuthorityHistoryLabel($parentId),
									))
								);
							}
						}

						if (!isset($seenIds[$existingId])) {
							$seenIds[$existingId] = true;
							$resolvedIds[] = $existingId;
						}
						continue;
					}

					if (!is_array($submittedItem)) {
						continue;
					}

					$label = trim((string)($submittedItem['label'] ?? ''));
					$parentId = (int)($submittedItem['parentId'] ?? 0);
					$description = trim((string)($submittedItem['description'] ?? ''));
					$isLocal = !empty($submittedItem['isLocal']);
					$delegationMode = (string)($submittedItem['delegationMode'] ?? 'partial');
					$delegationMode = $delegationMode === 'complete' ? 'complete' : 'partial';
					if ($delegationMode === 'partial' && $label === '' && $parentId <= 0 && $description === '') {
						continue;
					}
					$canCreateRootAuthority = (int)$holon->get('IDtypeholon') === 4 || ($allowLocalRoot && $isLocal);
					if (($delegationMode === 'partial' && $label === '') || ($delegationMode === 'complete' && $parentId <= 0) || ($parentId <= 0 && !$canCreateRootAuthority)) {
						return array(
							'status' => false,
							'message' => $canCreateRootAuthority
								? self::uiMessage('copy.chaque_nouvelle_autorite_doit_avoir_un_nom')
								: self::uiMessage('copy.chaque_nouvelle_autorite_doit_avoir_un_nom_et_une_autorite_parente'),
						);
					}
					if ($parentId > 0 && !isset($parentAuthorityIds[$parentId])) {
						return array(
							'status' => false,
							'message' => self::uiMessage('l_autorite_parente_doit_etre_confiee_au_premier_cercle_parent'),
						);
					}
					$parentAuthority = null;
					if ($parentId > 0) {
						$parentAuthority = new \dbObject\Authority();
						if (!$parentAuthority->load($parentId)) {
							return array('status' => false, 'message' => self::uiMessage('l_autorite_parente_est_introuvable'));
						}
					}

					if ($delegationMode === 'complete') {
						$delegationResult = $parentAuthority->delegateCompletelyToHolon($holon);
						if (empty($delegationResult['status'])) {
							return array('status' => false, 'message' => (string)($delegationResult['text'] ?? self::uiMessage('copy.la_delegation_complete_a_echoue')));
						}
						$authorityId = (int)($delegationResult['authorityId'] ?? 0);
						$delegatedAuthorityIds = is_array($delegationResult['authorityIds'] ?? null)
							? $delegationResult['authorityIds']
							: array($authorityId);
						foreach ($delegatedAuthorityIds as $delegatedAuthorityId) {
							$delegatedAuthorityId = (int)$delegatedAuthorityId;
							if ($delegatedAuthorityId > 0 && !isset($seenIds[$delegatedAuthorityId])) {
								$seenIds[$delegatedAuthorityId] = true;
								$resolvedIds[] = $delegatedAuthorityId;
							}
						}
						$this->recordAuthorityHistory(
							$holon,
							$authorUserId,
							'authority_complete_delegated',
							self::uiMessage('copy.delegation_complete_de_l_autorite_label_value', ['label' => trim((string)$parentAuthority->get('label')), 'value' => !empty($delegationResult['createdShell']) ? self::formatLexiconText(' Une coquille a été conservée dans le holon parent.', $this->getLexicon()) : '']),
							array(
								'IDauthority' => $authorityId,
								'sourceAuthorityId' => $parentId,
								'createdShell' => !empty($delegationResult['createdShell']),
								'movedRuleIds' => $delegationResult['movedRuleIds'] ?? array(),
							)
						);
						continue;
					}

					if ($parentAuthority instanceof \dbObject\Authority && $parentAuthority->isShell()) {
						return array('status' => false, 'message' => self::uiMessage('une_coquille_de_delegation_complete_ne_peut_pas_etre_la_source_d_une_delegation_partielle'));
					}

					$authority = new \dbObject\Authority();
					$authority->set('IDholon', (int)$holon->getId());
					$authority->set('IDauthority_parent', $parentId > 0 ? $parentId : null);
					$authority->set('label', $label);
					$authority->set('description', $description !== '' ? $description : null);
					$authority->set('is_local', $isLocal);
					$saveResult = $authority->save();
					if (empty($saveResult['status']) || (int)$authority->getId() <= 0) {
						return array(
							'status' => false,
							'message' => self::uiMessage('la_nouvelle_autorite_n_a_pas_pu_etre_creee'),
						);
					}

					$authorityId = (int)$authority->getId();
					if (!isset($seenIds[$authorityId])) {
						$seenIds[$authorityId] = true;
						$resolvedIds[] = $authorityId;
					}
				}

				$submittedValuesByPropertyId[$propertyId] = $serializeItems($rawValue, $formatId, $resolvedIds);
			}
			if (!empty($removedAuthorityIds)) {
				foreach ($propertyDefinitions as $definition) {
					$propertyId = (int)($definition['id'] ?? 0);
					$formatId = (int)($definition['formatId'] ?? 0);
					if (
						$propertyId <= 0
						|| (string)($definition['listItemType'] ?? '') !== \dbObject\Property::LIST_ITEM_AUTHORITY
						|| !\dbObject\PropertyFormat::isListFormat($formatId)
						|| !isset($submittedValuesByPropertyId[$propertyId])
					) {
						continue;
					}
					$rawValue = (string)$submittedValuesByPropertyId[$propertyId];
					$items = array_values(array_filter($parseItems($rawValue, $formatId), static function ($item) use ($removedAuthorityIds) {
						$itemId = is_array($item) ? (int)($item['id'] ?? 0) : (int)$item;
						return !isset($removedAuthorityIds[$itemId]);
					}));
					$submittedValuesByPropertyId[$propertyId] = $serializeItems($rawValue, $formatId, $items);
				}
			}

			return array('status' => true);
		}

		protected function saveValuePropertyEditor(array $payload, callable $save, bool $requireTransaction = false): array
		{
			$hasValues = false;
			array_walk_recursive($payload, static function ($value, $key) use (&$hasValues) {
				if ($key === 'listItemType' && $value === Property::LIST_ITEM_VALUE) $hasValues = true;
			});
			if (!$hasValues && !$requireTransaction) return $save();
			$pdo = self::getPdo();
			$ownsTransaction = !$pdo->inTransaction();
			try {
				if ($ownsTransaction) $pdo->beginTransaction();
				else $pdo->exec('SAVEPOINT value_property_editor');
				$result = $save();
				if (empty($result['status'])) throw new \RuntimeException($result['message'] ?? 'Enregistrement des valeurs impossible.');
				if ($ownsTransaction) $pdo->commit();
				else $pdo->exec('RELEASE SAVEPOINT value_property_editor');
				return $result;
			} catch (\Throwable $error) {
				if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
				elseif (!$ownsTransaction) $pdo->exec('ROLLBACK TO SAVEPOINT value_property_editor');
				self::$preload = [];
				return ['status' => false, 'message' => $error->getMessage()];
			}
		}

		public function saveHolonEditorDefinition(array $payload, $userId = 0, $contextHolonId = 0, $holonId = 0, $collectiveGovernance = false, int $collectiveHolonId = 0)
		{
			$holon = (int)$holonId > 0 ? new Holon() : null;
			if ($holon && !$holon->load((int)$holonId)) {
				return ['status' => false, 'message' => self::uiMessage('l_espace_a_modifier_est_introuvable')];
			}
			return $this->saveValuePropertyEditor($payload, fn() => $this->saveHolonEditorDefinitionContent(
				$payload, $userId, $contextHolonId, $holon, $collectiveGovernance, $collectiveHolonId
			), $holon && $holon->isCrossLink());
		}

		protected function saveHolonEditorDefinitionContent(array $payload, $userId, $contextHolonId, ?Holon $holon, $collectiveGovernance, int $collectiveHolonId)
		{
			$propertyCollectiveId = $collectiveGovernance ? ($collectiveHolonId > 0 ? $collectiveHolonId : -1) : 0;
			$rootHolon = $this->getStructuralRootHolon();
			$isEditing = $holon !== null;
			$isTemplateEditing = false;
			$contextHolon = null;
			$historyBeforeSnapshot = null;
			$propertiesOnly = false;

			if ($isEditing) {
				if (
					!$this->containsHolon($holon)
					|| !in_array((int)$holon->get('IDtypeholon'), array(1, 2, 3), true)
				) {
					return array(
						'status' => false,
'message' => self::uiMessage('l_espace_a_modifier_est_introuvable'),
					);
				}

				$isTemplateEditing = $holon->isTemplateNode($rootHolon ? (int)$rootHolon->getId() : 0);
				if ($isTemplateEditing && $this->isDiscoveryMode()) {
					return array(
						'status' => false,
'message' => self::uiMessage('les_modeles_d_espaces_ne_sont_pas_disponibles_en_mode_decouverte'),
					);
				}

				$propertiesOnly = !$collectiveGovernance && !$holon->isAllowed('CAN_EDIT_HOLON', false);
				if ($propertiesOnly && !Property::canActOnAnyType($holon)) {
					return array(
						'status' => false,
'message' => self::uiMessage('vous_n_avez_pas_les_droits_pour_modifier_cet_espace'),
					);
				}

				if (!$collectiveGovernance && !$propertiesOnly && $isTemplateEditing && !$holon->canEdit()) {
					return array(
						'status' => false,
						'message' => self::formatLexiconText("Vous n'avez pas les droits pour modifier ce holon.", $this->getLexicon()),
					);
				}

				$contextHolon = $holon->getParentHolon();
				if (!$isTemplateEditing) {
					$historyBeforeSnapshot = $this->buildHolonHistorySnapshot($holon, array(
						'includePermissions' => true,
					));
				}
			} else {
				$contextHolon = $this->getTemplateContextHolon($contextHolonId);
			}

			if (!$rootHolon) {
				return array(
					'status' => false,
'message' => self::uiMessage('aucun_espace_racine_n_a_ete_trouve_pour_cette_organisation'),
				);
			}

			if (!$contextHolon || (!$isEditing && !in_array((int)$contextHolon->get('IDtypeholon'), array(2, 3, 4), true))) {
				return array(
					'status' => false,
					'message' => $isEditing
						? self::formatLexiconText("Le contexte d'édition de ce holon est invalide.", $this->getLexicon())
						: self::formatLexiconText("Le holon courant n'autorise pas l'ajout d'enfant.", $this->getLexicon()),
				);
			}

			$canSaveInContext = false;
			if ($contextHolon) {
				$canSaveInContext = $collectiveGovernance
					|| ($isEditing
						? ($propertiesOnly || !$isTemplateEditing || $contextHolon->canEdit())
						: $contextHolon->isAllowed('CAN_ADD_HOLON'));
			}
			if (!$canSaveInContext) {
				return array(
					'status' => false,
					'message' => $isEditing
						? self::formatLexiconText("Vous n'avez pas les droits pour modifier ce holon.", $this->getLexicon())
						: self::formatLexiconText("Vous n'avez pas les droits pour créer un holon ici.", $this->getLexicon()),
				);
			}

			if ($propertiesOnly) {
				// Only properties are accepted in this mode; all holon data comes from storage.
				$payload = [
					'properties' => is_array($payload['properties'] ?? null) ? $payload['properties'] : [],
					'templateId' => (int)$holon->get('IDholon_template'),
					'name' => $holon->getDisplayName(),
					'fullName' => (string)$holon->get('nomcomplet'),
					'adminMin' => $holon->get('admin_min'),
					'adminMax' => $holon->get('admin_max'),
					'adminMinOverride' => (bool)$holon->get('adminminoverride'),
					'adminMaxOverride' => (bool)$holon->get('adminmaxoverride'),
					'lockedAdminMin' => (bool)$holon->get('lockedadminmin'),
					'lockedAdminMax' => (bool)$holon->get('lockedadminmax'),
				];
			}

			$name = trim((string)($payload['name'] ?? ''));
			$fullName = trim((string)($payload['fullName'] ?? ''));
			$iconValue = is_scalar($payload['icon'] ?? null) ? trim((string)$payload['icon']) : '';

			$submittedValuesByPropertyId = array();
			if (is_array($payload['properties'] ?? null)) {
				foreach ($payload['properties'] as $propertyPayload) {
					$propertyId = (int)($propertyPayload['id'] ?? 0);
					if ($propertyId <= 0) {
						continue;
					}

					$submittedValuesByPropertyId[$propertyId] = array_key_exists('value', $propertyPayload)
						? $propertyPayload['value']
						: '';
				}
			}

			$parseListValue = function ($rawValue) {
				$rawValue = trim((string)$rawValue);
				if ($rawValue === '') {
					return array();
				}

				$decoded = json_decode($rawValue, true);
				if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
					return array_values($decoded);
				}

				$items = preg_split('/\r\n|\r|\n|\|/', $rawValue);
				return array_values(array_filter(array_map('trim', $items), function ($item) {
					return $item !== '';
				}));
			};

			$template = null;
			$templateDefinitions = array();
			$typeId = 0;
			$templateId = (int)($payload['templateId'] ?? 0);
			$crossLinkSource = $holon?->getCrossLinkSource();
			$editorDefinitions = null;

			if ($isTemplateEditing) {
				$typeId = (int)$holon->get('IDtypeholon');

				if ($templateId > 0) {
					$template = new \dbObject\Holon();
					if (
						!$template->load($templateId)
						|| (int)$template->getId() === (int)$holon->getId()
						|| !$this->isTemplateAvailableInContext($template, (int)$contextHolon->getId())
					) {
						return array(
							'status' => false,
							'message' => self::uiMessage('le_modele_parent_selectionne_n_est_pas_disponible_ici'),
						);
					}

					if ((int)$template->get('IDtypeholon') !== $typeId) {
						return array(
							'status' => false,
'message' => self::uiMessage('le_modele_parent_doit_etre_du_meme_type_que_cet_espace_modele'),
						);
					}

					$currentInheritance = $template;
					$guard = 0;
					while ($currentInheritance && $guard < 100) {
						if ((int)$currentInheritance->getId() === (int)$holon->getId()) {
							return array(
								'status' => false,
								'message' => self::uiMessage('le_modele_parent_choisi_creerait_une_boucle'),
							);
						}

						$nextInheritanceId = (int)$currentInheritance->get('IDholon_template');
						if ($nextInheritanceId <= 0) {
							break;
						}

						$nextInheritance = new \dbObject\Holon();
						if (!$nextInheritance->load($nextInheritanceId)) {
							break;
						}

						$currentInheritance = $nextInheritance;
						$guard += 1;
					}
				}

				$templateDefinitions = is_array($payload['properties'] ?? null)
					? array_values($payload['properties'])
					: array();
			} elseif ($crossLinkSource) {
				if ($templateId !== (int)$crossLinkSource->getId() || !$this->containsHolon($crossLinkSource)) {
					return ['status' => false, 'message' => self::uiMessage('cross_link.fixed_source')];
				}
				// The represented holon may be a circle. Its representation is always a role.
				$typeId = 1;
				$editorDefinitions = $holon->getHolonEditorPropertyDefinitions();
				$templateDefinitions = Property::filterEnabledDefinitions(array_filter(
					$editorDefinitions,
					static fn(array $definition): bool => !empty($definition['isTemplateProperty'])
				), $this->getLexicon());
				foreach ($templateDefinitions as $definition) {
					$submittedValuesByPropertyId[$definition['id']] ??= $definition['value'];
				}
			} else {
				if ($templateId <= 0) {
					return array(
						'status' => false,
						'message' => self::uiMessage('le_modele_de_reference_est_obligatoire'),
					);
				}

				$template = new \dbObject\Holon();
				if (
					!$template->load($templateId)
					|| !$this->isTemplateAvailableInContext($template, (int)$contextHolon->getId())
				) {
					return array(
						'status' => false,
						'message' => self::uiMessage('le_modele_selectionne_n_est_pas_disponible_ici'),
					);
				}

				$typeId = (int)$template->get('IDtypeholon');
				if ($typeId <= 0 || $typeId === 4) {
					return array(
						'status' => false,
						'message' => self::uiMessage('le_modele_choisi_ne_peut_pas_etre_instancie_ici'),
					);
				}

				if (
					!$this->isTemplateAvailableForHolonCreation($template, $contextHolon, $isEditing ? (int)$holon->getId() : 0)
				) {
					return array(
						'status' => false,
						'message' => self::uiMessage('le_modele_selectionne_n_est_pas_disponible_ici'),
					);
				}

				if ((bool)$template->get('lockedname')) {
					$name = trim((string)$template->getDisplayName());
				} elseif ((bool)$template->get('unique') && $name === '') {
					$name = trim((string)$template->getDisplayName());
				}

				$templateDefinitions = Property::filterEnabledDefinitions($template->getHolonCreationPropertyDefinitions(), $this->getLexicon());
				foreach ($templateDefinitions as $definition) {
					$propertyId = (int)($definition['id'] ?? 0);
					if ($propertyId <= 0) {
						continue;
					}

					$formatId = (int)($definition['formatId'] ?? 0);
					$localValue = \dbObject\PropertyFormat::normalizeValueForStorage(
						$formatId,
						$submittedValuesByPropertyId[$propertyId] ?? ''
					);
					$inheritedValue = \dbObject\PropertyFormat::normalizeValueForStorage(
						$formatId,
						(string)($definition['inheritedValue'] ?? '')
					);
					$effectiveValue = '';

					if (\dbObject\PropertyFormat::isListFormat($formatId)) {
						$effectiveItems = !empty($definition['effectiveLocked'])
							? $parseListValue($inheritedValue)
							: array_values(array_unique(array_merge($parseListValue($inheritedValue), $parseListValue($localValue)), SORT_REGULAR));
						$effectiveValue = count($effectiveItems) > 0 ? json_encode($effectiveItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';
					} elseif (!empty($definition['effectiveLocked'])) {
						$effectiveValue = \dbObject\PropertyFormat::isHtmlFormat($formatId)
							? $inheritedValue
							: trim((string)$inheritedValue);
					} else {
						if (!\dbObject\PropertyFormat::isHtmlFormat($formatId)) {
							$localValue = trim((string)$localValue);
							$inheritedValue = trim((string)$inheritedValue);
						}

						$effectiveValue = !\dbObject\PropertyFormat::isEmptyValue($formatId, $localValue)
							? $localValue
							: $inheritedValue;
					}

					if (!empty($definition['effectiveMandatory']) && \dbObject\PropertyFormat::isEmptyValue($formatId, $effectiveValue)) {
						return array(
							'status' => false,
							'message' => self::uiMessage('copy.la_propriete_value_est_obligatoire', ['value' => (string)($definition['name'] ?? ('#' . $propertyId))]),
						);
					}
				}
			}

			$submittedAdminMin = max(0, (int)($payload['adminMin'] ?? 0));
			$submittedAdminMaxValue = $payload['adminMax'] ?? null;
			$submittedAdminMax = $submittedAdminMaxValue === null || trim((string)$submittedAdminMaxValue) === ''
				? null
				: max(0, (int)$submittedAdminMaxValue);
			$lockedAdminMin = $isTemplateEditing ? !empty($payload['lockedAdminMin']) : false;
			$lockedAdminMax = $isTemplateEditing ? !empty($payload['lockedAdminMax']) : false;
			$adminMinOverride = false;
			$adminMaxOverride = false;
			$effectiveAdminMin = $submittedAdminMin;
			$effectiveAdminMax = $submittedAdminMax;
			if ($crossLinkSource) {
				$adminMinOverride = !empty($payload['adminMinOverride']);
				$adminMaxOverride = !empty($payload['adminMaxOverride']);
				$effectiveAdminMin = $adminMinOverride ? $submittedAdminMin : 0;
				$effectiveAdminMax = $adminMaxOverride ? $submittedAdminMax : null;
			} elseif (!$isTemplateEditing && $template instanceof \dbObject\Holon) {
				$templateAdminBounds = $template->getEffectiveTemplateAdminBounds();
				$adminMinOverride = !empty($payload['adminMinOverride']) && empty($templateAdminBounds['minLocked']);
				$adminMaxOverride = !empty($payload['adminMaxOverride']) && empty($templateAdminBounds['maxLocked']);
				$effectiveAdminMin = $adminMinOverride ? $submittedAdminMin : (int)$templateAdminBounds['min'];
				$effectiveAdminMax = $adminMaxOverride ? $submittedAdminMax : $templateAdminBounds['max'];
			}

			if ($effectiveAdminMax !== null && $effectiveAdminMax < $effectiveAdminMin) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_nombre_maximum_d_admins_doit_etre_superieur_ou_egal_au_minimum'),
				);
			}

			if ($isTemplateEditing) {
				$result = $this->canApplyPropertyDefinitionChanges($holon, $this->getPropertyDefinitionPermissionOperations($holon->getTemplatePropertyDefinitions(), $templateDefinitions, $template ? $template->getHolonCreationPropertyDefinitions() : []), 'TEMPLATE', $propertyCollectiveId);
				if (empty($result['status'])) { return $result; }
			}
			$submittedDirectDefinitions = array();
			if (!$isTemplateEditing) {
				$submittedDirectDefinitions = $this->getSubmittedDirectHolonPropertyDefinitions(
					is_array($payload['properties'] ?? null) ? array_values($payload['properties']) : array(),
					$templateDefinitions
				);
				$existingDirectDefinitions = $isEditing
					? array_values(array_filter($editorDefinitions ?? $holon->getHolonEditorPropertyDefinitions(), function ($definition) {
						return !empty($definition['isDirectProperty']);
					}))
					: array();
				if ($crossLinkSource) {
					$directIds = array_column($existingDirectDefinitions, null, 'id');
					foreach ($submittedDirectDefinitions as $definition) {
						$id = (int)($definition['id'] ?? 0);
						if ($id > 0 && !isset($directIds[$id])) {
							return ['status' => false, 'message' => self::uiMessage('l_espace_n_a_pas_pu_etre_enregistre')];
						}
					}
				}
				$propertyPermissionHolon = $holon ?: $contextHolon;
				$propertyPermissionResult = $this->canApplyPropertyDefinitionChanges(
					$propertyPermissionHolon,
					$this->getPropertyDefinitionPermissionOperations($existingDirectDefinitions, $submittedDirectDefinitions),
					'HOLON', $propertyCollectiveId, !$isEditing
				);
				if (empty($propertyPermissionResult['status'])) {
					return $propertyPermissionResult;
				}
			}

			if ($name === '') {
				return array(
					'status' => false,
'message' => self::uiMessage('le_nom_de_l_espace_est_obligatoire'),
				);
			}

			if (!$isTemplateEditing && ($template || $crossLinkSource)) {
				$templatePropertyPermissionResult = $this->canEditSubmittedTemplatePropertyValues(
					$holon ?: new \dbObject\Holon(),
					$holon ?: $contextHolon,
					$submittedValuesByPropertyId,
					$templateDefinitions,
					$isEditing ? 'CAN_EDIT_HOLON' : 'CAN_ADD_HOLON', $propertyCollectiveId
				);
				if (empty($templatePropertyPermissionResult['status'])) {
					return $templatePropertyPermissionResult;
				}
			}

			if (!$holon) {
				$holon = new \dbObject\Holon();
			}

			if (!$propertiesOnly) {
				$holon->set('name', $name);
				$holon->set('nomcomplet', $fullName !== '' ? $fullName : null);
				$holon->set('templatename', $isTemplateEditing ? $name : null);
				$holon->set('IDtypeholon', $typeId);
				$holon->set('IDholon_parent', (int)$contextHolon->getId());
				$holon->set('IDholon_template', $templateId > 0 ? $templateId : null);
				$holon->set('IDholon_org', (int)$rootHolon->getId());
				$holon->set('IDorganization', null);
				$holon->set('IDuser', (int)$userId > 0 ? (int)$userId : (int)($holon->get('IDuser') ?: ($template ? $template->get('IDuser') : 0)));
				$holon->set('active', true);
				$holon->set('visible', $isTemplateEditing ? !empty($payload['visible']) : true);
				$holon->set('mandatory', $isTemplateEditing ? !empty($payload['mandatory']) : false);
				$holon->set('lockedname', $isTemplateEditing ? !empty($payload['lockedName']) : false);
				$holon->set('lockedicon', $isTemplateEditing ? !empty($payload['lockedIcon']) : false);
				$holon->set('unique', $isTemplateEditing ? !empty($payload['unique']) : false);
				$holon->set('link', $isTemplateEditing ? !empty($payload['link']) : false);
				$holon->set(
					'adminparent',
					$isTemplateEditing
					&& $typeId === 1
					&& (array_key_exists('adminParent', $payload) ? !empty($payload['adminParent']) : (bool)$holon->get('adminparent'))
				);
				$holon->set('admin_min', $isTemplateEditing || $adminMinOverride ? $submittedAdminMin : $effectiveAdminMin);
				$holon->set('admin_max', $isTemplateEditing || $adminMaxOverride ? $submittedAdminMax : $effectiveAdminMax);
				$holon->set('lockedadminmin', $lockedAdminMin);
				$holon->set('lockedadminmax', $lockedAdminMax);
				$holon->set('adminminoverride', $adminMinOverride);
				$holon->set('adminmaxoverride', $adminMaxOverride);
				$color = trim((string)($payload['color'] ?? ''));
				$holon->set('color', $color !== '' ? $color : null);
				$holon->set(
					'icon',
					(!$isTemplateEditing && $template && $template->getEffectiveTemplateBooleanField('lockedicon'))
						? null
						: ($iconValue !== '' ? $iconValue : null)
				);
				if (empty($holon->save()['status'])) {
					return ['status' => false, 'message' => self::uiMessage('l_espace_n_a_pas_pu_etre_enregistre')];
				}
			}

			if ((int)$holon->getId() <= 0) {
				return array(
					'status' => false,
'message' => self::uiMessage('l_espace_n_a_pas_pu_etre_enregistre'),
				);
			}

			if (!$isTemplateEditing && $template instanceof \dbObject\Holon) {
				$this->syncTemplateAuthorityInstances($template);
				$this->remapTemplateAuthorityPropertyValues($holon, $submittedValuesByPropertyId, $templateDefinitions);
			}

			if ($isTemplateEditing) {
				$holon->syncTemplateProperties($templateDefinitions, (int)$rootHolon->getId(), true);
			} else {
				$conversionResult = \dbObject\Property::convertListDefinitions($holon, $submittedDirectDefinitions);
				if (empty($conversionResult['status'])) { return $conversionResult; }
				$resolvedDirectDefinitions = $holon->syncDirectEditorPropertyDefinitions(
					$submittedDirectDefinitions,
					(int)$rootHolon->getId(), true
				);
				$templateDefinitions = array_merge($templateDefinitions, $resolvedDirectDefinitions);
				foreach ($resolvedDirectDefinitions as $definition) {
					$propertyId = (int)($definition['id'] ?? 0);
					if ($propertyId > 0) {
						$submittedValuesByPropertyId[$propertyId] = $definition['value'] ?? '';
					}
				}

				$authoritySyncResult = $this->syncSubmittedAuthorityPropertyValues(
					$holon,
					$submittedValuesByPropertyId,
					$templateDefinitions,
					$userId,
					array('allowTemplateInstances' => !$crossLinkSource)
				);
				if (empty($authoritySyncResult['status'])) {
					return array(
						'status' => false,
						'message' => (string)($authoritySyncResult['message'] ?? self::uiMessage('copy.les_autorites_n_ont_pas_pu_etre_enregistrees')),
					);
				}

				$holon->syncEditorPropertyValues($submittedValuesByPropertyId, $templateDefinitions, true);
				if (!$propertiesOnly && $this->canManageHolonPermissionAssignments(false) && !$this->syncEditorPermissionAssignments(
					(int)$holon->getId(),
					$payload
				)) {
					return array(
						'status' => false,
'message' => self::uiMessage('les_droits_de_l_espace_n_ont_pas_pu_etre_enregistres'),
					);
				}

				if (!$isEditing && (int)$holon->get('IDtypeholon') === 2) {
					$excludedTemplateIds = array();
					if ($templateId > 0) {
						$excludedTemplateIds[] = $templateId;
					}

						$this->createMandatoryChildrenForCircle($holon, (int)$rootHolon->getId(), $userId, $excludedTemplateIds);
				}

				$holon->load((int)$holon->getId(), true);
				$historyAfterSnapshot = $this->buildHolonHistorySnapshot($holon, array(
					'includePermissions' => true,
				));
				if ($isEditing && is_array($historyBeforeSnapshot)) {
					$this->recordHolonUpdateHistory($holon, $userId, $historyBeforeSnapshot, $historyAfterSnapshot);
				} elseif (!$isEditing) {
					$this->recordHolonCreatedHistory($holon, $userId, $historyAfterSnapshot);
				}
			}

			return array(
				'status' => true,
'message' => $isEditing ? 'Espace enregistré.' : 'Espace créé.',
				'holon' => array(
					'id' => (int)$holon->getId(),
					'name' => $holon->getDisplayName(),
					'typeId' => (int)$holon->get('IDtypeholon'),
					'typeLabel' => $holon->getTemplateLabel(),
					'parentId' => (int)$contextHolon->getId(),
				),
				'data' => $this->getHolonCreationEditorData((int)$contextHolon->getId(), (int)$holon->getId()),
			);
		}

		// Supprime holon cible
		public function deleteHolonDefinition($holonId = 0, $userId = 0, $collectiveGovernance = false, string $authorityChoice = '')
		{
			$rootHolon = $this->getStructuralRootHolon();
			$holonId = (int)$holonId;

			if (!$rootHolon || $holonId <= 0) {
				return array(
					'status' => false,
'message' => self::uiMessage('l_espace_a_supprimer_est_invalide'),
				);
			}

			$holon = new \dbObject\Holon();
			if (
				!$holon->load($holonId)
				|| !$this->containsHolon($holon)
				|| $holon->isTemplateNode((int)$rootHolon->getId())
				|| !in_array((int)$holon->get('IDtypeholon'), array(1, 2, 3), true)
			) {
				return array(
					'status' => false,
'message' => self::uiMessage('l_espace_a_supprimer_est_introuvable'),
				);
			}

			if (!$holon->canDeletePreservingMandatoryTemplates()
				|| (!$collectiveGovernance && (!$holon->isAllowed('CAN_DELETE_HOLON') || !$holon->canDelete()))) {
				return array(
					'status' => false,
'message' => self::uiMessage('vous_n_avez_pas_les_droits_pour_supprimer_cet_espace'),
				);
			}

			$parentHolon = $holon->getParentHolon();
			if (!$parentHolon) {
				return array(
					'status' => false,
'message' => self::uiMessage('le_parent_de_cet_espace_est_introuvable'),
				);
			}

			if (!Authority::validateHolonRemovalChoice($authorityChoice)) {
				return ['status' => false, 'message' => self::uiMessage('choisissez_le_traitement_des_autorites')];
			}
			$descendantCount = $holon->countVisibleDescendants();
			$holonName = $holon->getDisplayName();
			$holonTypeId = (int)$holon->get('IDtypeholon');
			$pdo = self::getPdo();
			$ownsTransaction = !$pdo->inTransaction();
			$savepoint = 'holon_delete_' . bin2hex(random_bytes(6));
			try {
				if ($ownsTransaction) $pdo->beginTransaction();
				else $pdo->exec('SAVEPOINT ' . $savepoint);
				$locked = self::fetchAll('SELECT id, IDholon_parent, IDholon_template, IDtypeholon, name, templatename, active, visible, archived_at
					FROM holon WHERE id = :root OR IDholon_org = :org_root ORDER BY id FOR UPDATE',
					['root' => (int)$rootHolon->getId(), 'org_root' => (int)$rootHolon->getId()]);
				if (!is_array($locked)) throw new \RuntimeException('Unable to lock holon branch');
				$nodes = $holon->getArchiveSubtree();
				$blockingCircle = Holon::externalCrossLinkCircle($locked, $nodes, true);
				if ($blockingCircle !== null) throw new \DomainException('cross_link.in_use');
				$authorityResult = Authority::applyHolonRemovalChoice($nodes, $authorityChoice, false);
				if (!$holon->delete()) throw new \RuntimeException('Unable to delete holon');
				$history = History::createEntry((int)$this->getId(), (int)$userId, 'holon_deleted', 'Suppression de ' . $holonName,
					['IDholon' => $holonId, 'parentId' => (int)$parentHolon->getId(), 'authorities' => $authorityResult], 'holon', $holonId);
				if (empty($history['status'])) throw new \RuntimeException('Unable to record holon deletion');
				if ($ownsTransaction) $pdo->commit();
				else $pdo->exec('RELEASE SAVEPOINT ' . $savepoint);
			} catch (\Throwable $exception) {
				if ($ownsTransaction) $pdo->rollBack();
				else { $pdo->exec('ROLLBACK TO SAVEPOINT ' . $savepoint); $pdo->exec('RELEASE SAVEPOINT ' . $savepoint); }
				if (isset($blockingCircle)) {
					return ['status' => false, 'message' => self::uiMessage('cross_link.in_use', ['circle' => $blockingCircle])];
				}
				self::registerDbError('holon_delete_authorities', ['holon_id' => $holonId], $exception);
				return ['status' => false, 'message' => self::uiMessage('l_espace_et_ses_autorites_n_ont_pas_pu_etre_supprimes')];
			}

			return array(
				'status' => true,
'message' => self::uiMessage('espace_supprime'),
				'holon' => array(
					'id' => $holonId,
					'name' => $holonName,
					'typeId' => $holonTypeId,
					'descendantCount' => $descendantCount,
				),
				'parent' => array(
					'id' => (int)$parentHolon->getId(),
					'isRoot' => (int)$parentHolon->get('IDtypeholon') === 4,
				),
			);
		}

		public function moveHolonDefinition($holonId = 0, $targetParentId = 0, $userId = 0, int $collectiveHolonId = 0)
		{
			$rootHolon = $this->getStructuralRootHolon();
			$holonId = (int)$holonId;
			$targetParentId = (int)$targetParentId;

			if (!$rootHolon || $holonId <= 0 || $targetParentId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_deplacement_demande_est_invalide'),
				);
			}

			$holon = new \dbObject\Holon();
			if (
				!$holon->load($holonId)
				|| !$this->containsHolon($holon)
				|| $holon->isTemplateNode((int)$rootHolon->getId())
				|| !in_array((int)$holon->get('IDtypeholon'), array(1, 2, 3), true)
			) {
				return array(
					'status' => false,
'message' => self::uiMessage('l_espace_a_deplacer_est_introuvable'),
				);
			}

			$currentParent = $holon->getParentHolon();
			if (!$currentParent) {
				return array(
					'status' => false,
'message' => self::uiMessage('le_parent_actuel_de_cet_espace_est_introuvable'),
				);
			}

			$targetParent = new \dbObject\Holon();
			if (
				!$targetParent->load($targetParentId)
				|| !$this->containsHolon($targetParent)
			) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_parent_cible_est_introuvable'),
				);
			}

			if ((int)$currentParent->getId() === $targetParentId) {
				return array(
					'status' => false,
'message' => self::uiMessage('cet_espace_est_deja_rattache_a_cet_emplacement'),
				);
			}

			if (!$this->hasHolonMovePermission($holon, $collectiveHolonId, (int)$userId) || !$this->hasHolonMovePermission($targetParent, $collectiveHolonId, (int)$userId)) {
				return array(
					'status' => false,
'message' => self::uiMessage('vous_n_avez_pas_les_droits_pour_deplacer_cet_espace'),
				);
			}

			if (!$this->canMoveHolonToParent($holon, $targetParent, $rootHolon, $collectiveHolonId, (int)$userId)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_parent_cible_n_est_pas_compatible_avec_ce_deplacement'),
				);
			}

			$previousParentId = (int)$currentParent->getId();
			$holon->set('IDholon_parent', $targetParentId);
			$saveResult = $holon->save();

			if (!is_array($saveResult) || empty($saveResult['status'])) {
				return array(
					'status' => false,
'message' => self::uiMessage('l_espace_n_a_pas_pu_etre_deplace'),
				);
			}

			$previousScope = (int)$currentParent->get('IDtypeholon') === 3
				? $currentParent->getParentHolonThroughGroups() : $currentParent;
			if ($previousScope instanceof Holon && (int)$previousScope->get('IDtypeholon') === 2) {
				$this->createMandatoryChildrenForCircle($previousScope, (int)$rootHolon->getId(), $userId);
			}

			if ((int)$holon->get('IDtypeholon') === 2) {
				$this->createMandatoryChildrenForCircle($holon, (int)$rootHolon->getId(), $userId);
			}

			\dbObject\ProjectImportanceCalculator::recalculateForHolonHierarchyChange((int)$this->getId());

			return array(
				'status' => true,
'message' => self::uiMessage('espace_deplace'),
				'holon' => array(
					'id' => (int)$holon->getId(),
					'name' => $holon->getDisplayName(),
					'typeId' => (int)$holon->get('IDtypeholon'),
					'typeLabel' => $holon->getTemplateLabel(),
					'parentId' => $targetParentId,
				),
				'previousParent' => array(
					'id' => $previousParentId,
					'isRoot' => (int)$currentParent->get('IDtypeholon') === 4,
				),
				'parent' => array(
					'id' => (int)$targetParent->getId(),
					'name' => $targetParent->getDisplayName(),
					'typeId' => (int)$targetParent->get('IDtypeholon'),
					'typeLabel' => $targetParent->getTemplateLabel(),
					'isRoot' => (int)$targetParent->get('IDtypeholon') === 4,
				),
			);
		}

		public function saveHolonTemplateDefinition(array $payload, $userId = 0, $contextHolonId = 0, $scope = 'contextual')
		{
			return $this->saveValuePropertyEditor($payload, fn() => $this->saveHolonTemplateDefinitionContent($payload, $userId, $contextHolonId, $scope));
		}

		protected function saveHolonTemplateDefinitionContent(array $payload, $userId = 0, $contextHolonId = 0, $scope = 'contextual')
		{
			if ($this->isDiscoveryMode()) {
				return array(
					'status' => false,
					'message' => self::formatLexiconText('Les modèles de holons ne sont pas disponibles en mode découverte.', $this->getLexicon()),
				);
			}

			$rootHolon = $this->getStructuralRootHolon();
			$contextHolon = $this->getTemplateContextHolon($contextHolonId);
			$scope = $this->normalizeTemplateEditorScope($scope);
			$historyBeforeSnapshot = null;
			if (!$rootHolon) {
				return array(
					'status' => false,
					'message' => self::formatLexiconText("Aucun holon racine n'a été trouve pour cette organisation.", $this->getLexicon()),
				);
			}

			if (!$contextHolon) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_contexte_de_definition_du_modele_est_invalide'),
				);
			}

			$templateName = trim((string)($payload['name'] ?? ''));
			$iconValue = is_scalar($payload['icon'] ?? null) ? trim((string)$payload['icon']) : '';
			$typeId = (int)($payload['typeId'] ?? 0);
			if ($templateName === '') {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_nom_du_modele_est_obligatoire'),
				);
			}

			if ($typeId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_type_de_base_est_obligatoire'),
				);
			}

			$type = new \dbObject\TypeHolon();
			if (!$type->load($typeId)) {
				return array(
					'status' => false,
'message' => self::uiMessage('le_type_d_espace_demande_est_introuvable'),
				);
			}

			$template = new \dbObject\Holon();
			$templateId = (int)($payload['id'] ?? 0);
			if ($templateId > 0 && !$template->load($templateId)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_modele_a_modifier_est_introuvable'),
				);
			}

			if ($templateId > 0 && !$template->canEdit()) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_n_avez_pas_les_droits_pour_modifier_ce_modele'),
				);
			}

			if ($template->getId() > 0 && !$template->isTemplateNode((int)$rootHolon->getId())) {
				return array(
					'status' => false,
					'message' => self::uiMessage('ce_modele_n_appartient_pas_a_cette_organisation'),
				);
			}

			if ($template->getId() > 0) {
				$templateContextHolon = $template->getParentHolon();
				if (!$templateContextHolon || !$this->containsHolon($templateContextHolon)) {
					return array(
						'status' => false,
						'message' => self::uiMessage('le_contexte_de_definition_du_modele_est_invalide'),
					);
				}

				$definitionHolonId = (int)($payload['definitionHolonId'] ?? $templateContextHolon->getId());
				$availableDestinationIds = array_fill_keys(array_map(function (array $destination) {
					return (int)$destination['id'];
				}, $this->getTemplateDefinitionDestinationCatalog($template)), true);
				if ($definitionHolonId <= 0 || !isset($availableDestinationIds[$definitionHolonId])) {
					return array(
						'status' => false,
'message' => self::uiMessage('l_espace_choisi_ne_peut_pas_accueillir_ce_modele_sans_depasser_une_instance_existante'),
					);
				}

				$definitionHolon = new \dbObject\Holon();
				if (!$definitionHolon->load($definitionHolonId) || !$this->containsHolon($definitionHolon) || !$definitionHolon->canEdit()) {
					return array(
						'status' => false,
'message' => self::uiMessage('vous_n_avez_pas_les_droits_pour_modifier_les_modeles_de_cet_espace'),
					);
				}

				$contextHolon = $definitionHolon;
			} else {
				$definitionHolonId = (int)($payload['definitionHolonId'] ?? (int)$rootHolon->getId());
				$availableDestinationIds = array_fill_keys(array_map(function (array $destination) {
					return (int)$destination['id'];
				}, $this->getTemplateDefinitionDestinationCatalog()), true);
				if ($definitionHolonId <= 0 || !isset($availableDestinationIds[$definitionHolonId])) {
					return array(
						'status' => false,
						'message' => self::uiMessage('le_contexte_de_definition_du_modele_est_invalide'),
					);
				}

				$definitionHolon = new \dbObject\Holon();
				if (!$definitionHolon->load($definitionHolonId) || !$this->containsHolon($definitionHolon) || !$definitionHolon->canEdit()) {
					return array(
						'status' => false,
						'message' => self::formatLexiconText("Vous n'avez pas les droits pour modifier les modèles de ce holon.", $this->getLexicon()),
					);
				}
				$contextHolon = $definitionHolon;
			}

			if (!$contextHolon->canEdit()) {
				return array(
					'status' => false,
					'message' => self::formatLexiconText("Vous n'avez pas les droits pour modifier les modèles de ce holon.", $this->getLexicon()),
				);
			}

			$submittedProperties = is_array($payload['properties'] ?? null)
				? array_values($payload['properties'])
				: array();
			$submittedProperties = $this->excludeRemovedPropertyDefinitions(
				$submittedProperties,
				$this->getRemovedPropertyDefinitionIds($payload)
			);


			if ($template->getId() > 0) {
				$historyBeforeSnapshot = $this->buildHolonHistorySnapshot($template, array(
					'propertyMode' => 'template',
					'includePermissions' => true,
				));
			}

			$inheritsFromId = (int)($payload['inheritsFromId'] ?? 0);
			$inheritsTemplate = null;
			if ($inheritsFromId > 0) {
				$inheritsTemplate = new \dbObject\Holon();
				if (
					!$inheritsTemplate->load($inheritsFromId)
					|| !$this->isTemplateAvailableInContext($inheritsTemplate, (int)$contextHolon->getId())
				) {
					return array(
						'status' => false,
						'message' => self::uiMessage('le_modele_d_heritage_choisi_est_invalide'),
					);
				}

				if ($template->getId() > 0) {
					$currentInheritance = $inheritsTemplate;
					$guard = 0;
					while ($currentInheritance && $guard < 100) {
						if ((int)$currentInheritance->getId() === (int)$template->getId()) {
							return array(
								'status' => false,
								'message' => self::uiMessage('le_modele_d_heritage_choisi_creerait_une_boucle'),
							);
						}

						$nextInheritanceId = (int)$currentInheritance->get('IDholon_template');
						if ($nextInheritanceId <= 0) {
							break;
						}

						$nextInheritance = new \dbObject\Holon();
						if (!$nextInheritance->load($nextInheritanceId)) {
							break;
						}

						$currentInheritance = $nextInheritance;
						$guard += 1;
					}
				}
			}

			$propertyPermissionHolon = $template->getId() > 0 ? $template : $contextHolon;
			$propertyPermissionResult = $this->canApplyPropertyDefinitionChanges(
				$propertyPermissionHolon,
				$this->getPropertyDefinitionPermissionOperations(
					$template->getId() > 0 ? $template->getTemplatePropertyDefinitions() : array(),
					$submittedProperties,
					$inheritsTemplate ? $inheritsTemplate->getHolonCreationPropertyDefinitions() : []
				),
				'TEMPLATE'
			);
			if (empty($propertyPermissionResult['status'])) {
				return $propertyPermissionResult;
			}

			if ($inheritsTemplate && (int)$inheritsTemplate->get('IDtypeholon') > 0) {
				$typeId = (int)$inheritsTemplate->get('IDtypeholon');
				$type = new \dbObject\TypeHolon();
				$type->load($typeId);
			}

			if ($template->getId() > 0) {
				if ($inheritsFromId > 0 && $inheritsFromId === (int)$template->getId()) {
					return array(
						'status' => false,
						'message' => self::uiMessage('un_modele_ne_peut_pas_heriter_de_lui_meme'),
					);
				}
			}

			$adminMinValue = $payload['adminMin'] ?? null;
			$adminMin = $adminMinValue === null || trim((string)$adminMinValue) === ''
				? null
				: max(0, (int)$adminMinValue);
			$adminMaxValue = $payload['adminMax'] ?? null;
			$adminMax = $adminMaxValue === null || trim((string)$adminMaxValue) === ''
				? null
				: max(0, (int)$adminMaxValue);
			$inheritedAdminBounds = $inheritsTemplate
				? $inheritsTemplate->getEffectiveTemplateAdminBounds()
				: array('min' => 0, 'max' => null, 'minLocked' => false, 'maxLocked' => false);
			$inheritedAdminMinimumLocked = !empty($inheritedAdminBounds['minLocked']);
			$inheritedAdminMaximumLocked = !empty($inheritedAdminBounds['maxLocked']);
			$lockedAdminMin = !$inheritedAdminMinimumLocked && !empty($payload['lockedAdminMin']);
			$lockedAdminMax = !$inheritedAdminMaximumLocked && !empty($payload['lockedAdminMax']);
			if ($inheritedAdminMinimumLocked) {
				$adminMin = null;
			}
			if ($inheritedAdminMaximumLocked) {
				$adminMax = null;
			}
			$effectiveAdminMin = $adminMin === null
				? (int)$inheritedAdminBounds['min']
				: $adminMin;
			$effectiveAdminMax = $adminMax === null
				? $inheritedAdminBounds['max']
				: $adminMax;
			if ($effectiveAdminMax !== null && $effectiveAdminMax < $effectiveAdminMin) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_nombre_maximum_d_admins_doit_etre_superieur_ou_egal_au_minimum'),
				);
			}

			$template->set('name', $templateName);
			$template->set('templatename', $templateName);
			$template->set('IDtypeholon', $typeId);
			$template->set('IDholon_parent', (int)$contextHolon->getId());
			$template->set('IDholon_template', $inheritsFromId > 0 ? $inheritsFromId : null);
			$template->set('IDholon_org', (int)$rootHolon->getId());
			$template->set('IDorganization', null);
			$template->set('IDuser', (int)$userId > 0 ? (int)$userId : (int)$template->get('IDuser'));
			$template->set('active', true);
			$template->set('color', trim((string)($payload['color'] ?? '')) !== '' ? trim((string)$payload['color']) : null);
			$template->set('color_unassigned', trim((string)($payload['unassignedColor'] ?? '')) !== '' ? trim((string)$payload['unassignedColor']) : null);
			// The editor no longer exposes visibility. New templates remain hidden by default,
			// while the optional payload field preserves the mechanism for future use.
			if ((int)$template->getId() <= 0 || array_key_exists('visible', $payload)) {
				$template->set('visible', !empty($payload['visible']));
			}
			$template->set('mandatory', !empty($payload['mandatory']));
			$template->set('lockedname', !empty($payload['lockedName']));
			$template->set('lockedicon', !empty($payload['lockedIcon']));
			$template->set('unique', !empty($payload['unique']));
			$template->set('link', !empty($payload['link']));
			$template->set('adminparent', $typeId === 1 && !empty($payload['adminParent']));
			$template->set('admin_min', $adminMin);
			$template->set('admin_max', $adminMax);
			$template->set('lockedadminmin', $lockedAdminMin);
			$template->set('lockedadminmax', $lockedAdminMax);
			$template->set('adminminoverride', false);
			$template->set('adminmaxoverride', false);
			$template->set('icon', $iconValue !== '' ? $iconValue : null);
			$template->save();

			if ((int)$template->getId() <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_modele_n_a_pas_pu_etre_enregistre'),
				);
			}

			$conversionResult = \dbObject\Property::convertListDefinitions($template, $submittedProperties);
			if (empty($conversionResult['status'])) { return $conversionResult; }

			$template->syncTemplateProperties(
				$submittedProperties,
				(int)$rootHolon->getId(), true
			);

			$persistedTemplateDefinitions = $template->getTemplatePropertyDefinitions();
			$templateAuthorityValues = array();
			$templateAuthorityDefinitions = array();
			foreach ($persistedTemplateDefinitions as $definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if (
					$propertyId > 0
					&& !empty($definition['isLocal'])
					&& (string)($definition['listItemType'] ?? '') === \dbObject\Property::LIST_ITEM_AUTHORITY
					&& \dbObject\PropertyFormat::isListFormat((int)($definition['formatId'] ?? 0))
				) {
					$templateAuthorityValues[$propertyId] = $definition['value'] ?? '';
					$templateAuthorityDefinitions[] = $definition;
				}
			}
			if (count($templateAuthorityDefinitions) > 0) {
				$templateAuthoritySyncResult = $this->syncSubmittedAuthorityPropertyValues(
					$template,
					$templateAuthorityValues,
					$templateAuthorityDefinitions,
					$userId,
					array(
						'allowLocalRoot' => true,
						'isTemplateSource' => true,
					)
				);
				if (empty($templateAuthoritySyncResult['status'])) {
					return array(
						'status' => false,
						'message' => (string)($templateAuthoritySyncResult['message'] ?? self::uiMessage('copy.les_autorites_du_modele_n_ont_pas_pu_etre_enregistrees')),
					);
				}
			}
			foreach ($persistedTemplateDefinitions as &$definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId > 0 && array_key_exists($propertyId, $templateAuthorityValues)) {
					$definition['value'] = $templateAuthorityValues[$propertyId];
				}
			}
			unset($definition);
			$template->syncTemplateProperties($persistedTemplateDefinitions, (int)$rootHolon->getId(), true);
			$this->normalizeTemplateLocalAuthorities($template);
			$this->syncTemplateAuthorityInstances($template);

			if (!$this->syncEditorPermissionAssignments(
				(int)$template->getId(),
				$payload
			)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('les_droits_du_modele_n_ont_pas_pu_etre_enregistres'),
				);
			}

			$template->load((int)$template->getId(), true);
			$historyAfterSnapshot = $this->buildHolonHistorySnapshot($template, array(
				'propertyMode' => 'template',
				'includePermissions' => true,
			));
			if (is_array($historyBeforeSnapshot)) {
				$this->recordHolonUpdateHistory($template, $userId, $historyBeforeSnapshot, $historyAfterSnapshot);
			} else {
				$this->recordHolonCreatedHistory($template, $userId, $historyAfterSnapshot);
			}

			return array(
				'status' => true,
				'message' => self::uiMessage('modele_enregistre'),
				'template' => $template->toTemplateEditorArray((int)$rootHolon->getId()),
				'data' => $this->getHolonTemplateEditorData(
					$scope === 'descendants' ? (int)$rootHolon->getId() : (int)$contextHolon->getId(),
					$scope
				),
			);
		}

		public function deleteHolonTemplateDefinition($templateId = 0, $userId = 0, $contextHolonId = 0, $scope = 'contextual', ?array $confirmation = null, bool $preview = false)
		{
			if ($this->isDiscoveryMode()) {
				return array(
					'status' => false,
					'message' => self::formatLexiconText('Les modèles de holons ne sont pas disponibles en mode découverte.', $this->getLexicon()),
				);
			}

			$rootHolon = $this->getStructuralRootHolon();
			$contextHolon = $this->getTemplateContextHolon($contextHolonId);
			$templateId = (int)$templateId;
			$scope = $this->normalizeTemplateEditorScope($scope);

			if (!$rootHolon || !$contextHolon || $templateId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_modele_a_supprimer_est_invalide'),
				);
			}

			$template = new \dbObject\Holon();
			if (
				!$template->load($templateId)
				|| !$template->isTemplateNode((int)$rootHolon->getId())
			) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_modele_a_supprimer_est_introuvable'),
				);
			}

			$templateContextHolon = $template->getParentHolon();
			if (!$templateContextHolon || !$this->containsHolon($templateContextHolon)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_modele_a_supprimer_est_introuvable'),
				);
			}
			$contextHolon = $templateContextHolon;

			if (!$contextHolon->canEdit()) {
				return array(
					'status' => false,
					'message' => self::formatLexiconText("Vous n'avez pas les droits pour modifier les modèles de ce holon.", $this->getLexicon()),
				);
			}

			if (!$template->canDelete()) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_n_avez_pas_les_droits_pour_supprimer_ce_modele'),
				);
			}

			$templateName = $template->getDisplayName();
			$pdo = self::getPdo();
			$ownsTransaction = !$pdo->inTransaction();
			$savepoint = 'template_delete_' . bin2hex(random_bytes(6));
			try {
				if ($ownsTransaction) $pdo->beginTransaction();
				else $pdo->exec('SAVEPOINT ' . $savepoint);
				// Lock the structure before counting, so new children or instances cannot enter during deletion.
				$locked = self::fetchAll('SELECT id FROM holon WHERE id = :root OR IDholon_org = :org_root ORDER BY id FOR UPDATE',
					['root' => (int)$rootHolon->getId(), 'org_root' => (int)$rootHolon->getId()]);
				if (!is_array($locked)) throw new \RuntimeException('Unable to lock template structure');
				$impact = $template->getTemplateDeletionImpact();
				if (!$preview) {
					if (!is_string($confirmation['count'] ?? null)) {
						throw new \DomainException('confirmation_required');
					}
					if (!is_string($confirmation['signature'] ?? null)
						|| !hash_equals($impact['signature'], $confirmation['signature'])) {
						throw new \DomainException('impact_changed');
					}
					if ($confirmation['count'] !== (string)$impact['count']) {
						throw new \DomainException('confirmation_required');
					}
					if (!$template->delete()) throw new \RuntimeException('Unable to delete template');
				}
				if ($ownsTransaction) $pdo->commit();
				else $pdo->exec('RELEASE SAVEPOINT ' . $savepoint);
			} catch (\Throwable $exception) {
				if ($pdo->inTransaction()) {
					if ($ownsTransaction) $pdo->rollBack();
					else { $pdo->exec('ROLLBACK TO SAVEPOINT ' . $savepoint); $pdo->exec('RELEASE SAVEPOINT ' . $savepoint); }
				}
				if (!($exception instanceof \DomainException)) {
					self::registerDbError('template_delete', ['template_id' => $templateId], $exception);
				}
				return ['status' => false,
					'reason' => $exception instanceof \DomainException ? $exception->getMessage() : 'failed',
					'message' => self::uiMessage('le_modele_n_a_pas_pu_etre_supprime')];
			}
			if ($preview) {
				return ['status' => true, 'impact' => $impact, 'template' => ['id' => $templateId, 'name' => $templateName]];
			}

			return array(
				'status' => true,
				'message' => self::uiMessage('modele_supprime'),
				'template' => array(
					'id' => $templateId,
					'name' => $templateName,
				),
				'data' => $this->getHolonTemplateEditorData(
					$scope === 'descendants' ? (int)$rootHolon->getId() : (int)$contextHolon->getId(),
					$scope
				),
			);
		}

		public function saveHolonDefinitionEditor(array $payload, $userId = 0, $holonId = 0)
		{
			return $this->saveValuePropertyEditor($payload, fn() => $this->saveHolonDefinitionEditorContent($payload, $userId, $holonId));
		}

		protected function saveHolonDefinitionEditorContent(array $payload, $userId = 0, $holonId = 0)
		{
			$rootHolon = $this->getStructuralRootHolon();
			$holonId = (int)$holonId;

			if (!$rootHolon || $holonId <= 0) {
				return array(
					'status' => false,
'message' => self::uiMessage('l_espace_d_organisation_a_modifier_est_invalide'),
				);
			}

			$holon = new \dbObject\Holon();
			if (
				!$holon->load($holonId)
				|| !$this->containsHolon($holon)
				|| (int)$holon->getId() !== (int)$rootHolon->getId()
				|| (int)$holon->get('IDtypeholon') !== 4
			) {
				return array(
					'status' => false,
'message' => self::uiMessage('l_espace_d_organisation_a_modifier_est_introuvable'),
				);
			}

			$propertiesOnly = !$holon->isAllowed('CAN_EDIT_HOLON', false);
			if ((!$propertiesOnly && !$holon->canEdit()) || ($propertiesOnly && !Property::canActOnAnyType($holon))) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_n_avez_pas_les_droits_pour_modifier_cette_organisation'),
				);
			}

			$historyBeforeSnapshot = $this->buildHolonHistorySnapshot($holon, array(
				'propertyMode' => 'template',
				'includePermissions' => true,
			));

			$name = trim((string)($payload['name'] ?? ''));
			if ($name === '') {
				$name = $holon->getDisplayName();
			}

			if ($name === '') {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_nom_de_l_organisation_est_obligatoire_2'),
				);
			}

			$color = trim((string)($payload['color'] ?? ''));
			$definitions = is_array($payload['properties'] ?? null)
				? array_map(function ($definition) {
					if (!is_array($definition)) {
						return array();
					}

					$definition['mandatory'] = false;
					$definition['locked'] = false;
					$definition['inheritedMandatory'] = false;
					$definition['inheritedLocked'] = false;
					$definition['effectiveMandatory'] = false;
					$definition['effectiveLocked'] = false;

					return $definition;
				}, array_values($payload['properties']))
				: array();
			$definitions = $this->excludeRemovedPropertyDefinitions(
				$definitions,
				$this->getRemovedPropertyDefinitionIds($payload)
			);

			$propertyPermissionResult = $this->canApplyPropertyDefinitionChanges(
				$holon,
				$this->getPropertyDefinitionPermissionOperations($holon->getTemplatePropertyDefinitions(), $definitions),
				'HOLON'
			);
			if (empty($propertyPermissionResult['status'])) {
				return $propertyPermissionResult;
			}

			if (!$propertiesOnly) {
				$holon->set('name', $name);
				if (array_key_exists('fullName', $payload)) {
					$fullName = trim((string)$payload['fullName']);
					$holon->set('nomcomplet', $fullName !== '' ? $fullName : null);
				}
				$holon->set('color', $color !== '' ? $color : null);
				$holon->save();

				if ((int)$holon->getId() <= 0) {
					return array(
						'status' => false,
						'message' => self::uiMessage('l_organisation_n_a_pas_pu_etre_enregistree'),
					);
				}

				$organizationId = (int)$holon->get('IDorganization');
				if ($organizationId > 0) {
					$linkedOrganization = new self();
					if ($linkedOrganization->load($organizationId)) {
						$linkedOrganization->set('name', $name);
						$linkedOrganization->save();
					}
				}

			}

			$submittedValuesByPropertyId = array();
			foreach ($definitions as $definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId > 0) {
					$submittedValuesByPropertyId[$propertyId] = $definition['value'] ?? '';
				}
			}

			$conversionResult = \dbObject\Property::convertListDefinitions($holon, $definitions);
			if (empty($conversionResult['status'])) { return $conversionResult; }
			foreach ($definitions as $definition) {
				$submittedValuesByPropertyId[(int)($definition['id'] ?? 0)] = $definition['value'] ?? '';
			}

			$authoritySyncResult = $this->syncSubmittedAuthorityPropertyValues($holon, $submittedValuesByPropertyId, $definitions, $userId);
			if (empty($authoritySyncResult['status'])) {
				return array(
					'status' => false,
					'message' => (string)($authoritySyncResult['message'] ?? self::uiMessage('copy.les_autorites_n_ont_pas_pu_etre_enregistrees')),
				);
			}
			foreach ($definitions as &$definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId > 0 && array_key_exists($propertyId, $submittedValuesByPropertyId)) {
					$definition['value'] = $submittedValuesByPropertyId[$propertyId];
				}
			}
			unset($definition);

			$holon->syncTemplateProperties($definitions, (int)$rootHolon->getId(), true);

			$requiresAuthorityPostSync = false;
			foreach ($definitions as $definition) {
				if (
					(int)($definition['id'] ?? 0) <= 0
					&& (string)($definition['listItemType'] ?? '') === \dbObject\Property::LIST_ITEM_AUTHORITY
					&& \dbObject\PropertyFormat::isListFormat((int)($definition['formatId'] ?? 0))
				) {
					$requiresAuthorityPostSync = true;
					break;
				}
			}

			if ($requiresAuthorityPostSync) {
				$persistedDefinitions = $holon->getTemplatePropertyDefinitions();
				$postSyncSubmittedValues = array();
				foreach ($definitions as $index => $definition) {
					$propertyId = (int)($definition['id'] ?? 0);
					if ($propertyId <= 0) {
						$propertyId = (int)($persistedDefinitions[$index]['id'] ?? 0);
					}
					if ($propertyId > 0) {
						$postSyncSubmittedValues[$propertyId] = ($definition['listItemType'] ?? '') === Property::LIST_ITEM_VALUE
							? ($persistedDefinitions[$index]['value'] ?? '') : ($definition['value'] ?? '');
					}
				}

				$authorityPostSyncResult = $this->syncSubmittedAuthorityPropertyValues($holon, $postSyncSubmittedValues, $persistedDefinitions, $userId);
				if (empty($authorityPostSyncResult['status'])) {
					return array(
						'status' => false,
						'message' => (string)($authorityPostSyncResult['message'] ?? self::uiMessage('copy.les_autorites_n_ont_pas_pu_etre_enregistrees')),
					);
				}

				$holon->syncEditorPropertyValues($postSyncSubmittedValues, $persistedDefinitions, true);
			}

			if (!$propertiesOnly && $this->canManagePermissionAssignments()) {
				if (!$this->syncEditorPermissionAssignments(
					(int)$holon->getId(),
					$payload
				)) {
					return array(
						'status' => false,
						'message' => self::uiMessage('les_droits_de_l_organisation_n_ont_pas_pu_etre_enregistres'),
					);
				}
			}

			$holon->load((int)$holon->getId(), true);
			$historyAfterSnapshot = $this->buildHolonHistorySnapshot($holon, array(
				'propertyMode' => 'template',
				'includePermissions' => true,
			));
			$this->recordHolonUpdateHistory($holon, $userId, $historyBeforeSnapshot, $historyAfterSnapshot);

			return array(
				'status' => true,
				'message' => self::uiMessage('organisation_enregistree'),
				'template' => $this->buildHolonDefinitionEditorNode($holon, (int)$rootHolon->getId()),
				'data' => $this->getHolonDefinitionEditorData((int)$holon->getId()),
			);
		}

		public function getApplications($userId = null, bool $ignoreLoginRequirement = false)
		{
			$applications = new \dbObject\ArrayApplication();
			$applications->loadEnabledForOrganization((int)$this->getId(), $userId !== null ? (int)$userId : 0, $ignoreLoginRequirement);
			return $applications;
		}

		public function isApplicationEnabled($hash, $userId = null)
		{
			$hash = trim(mb_strtolower((string)$hash, 'UTF-8'));
			if ((int)$this->getId() <= 0 || $hash === '') { return false; }
			$userId = $userId !== null ? (int)$userId : (int)(function_exists('commonGetCurrentUserId') ? \commonGetCurrentUserId() : ($_SESSION['currentUser'] ?? 0));
			$matches = array_values(array_filter(Application::loadOrganizationCatalog((int)$this->getId()),
				static fn(array $row): bool => rtrim(mb_strtolower((string)$row['hash'], 'UTF-8')) === $hash));
			if (!$matches) { return true; } // Preserve support for modules absent from the catalog.
			usort($matches, static fn(array $a, array $b): int => (int)$a['id'] <=> (int)$b['id']);
			$row = $matches[0];
			$application = new Application();
			$application->hydrateFromDatabaseRow($row, true);
			return (int)$row['active'] === 1 && trim((string)$row['navigationmode']) !== 'panel'
				&& (!(int)$row['requires_login'] || $userId > 0) && (int)$row['organization_active'] === 1
				&& $application->hasResolvedEntryPoint();
		}

		public function isStructureApplicationEnabled($userId = null)
		{
			return $this->isApplicationEnabled('structure', $userId);
		}

		public function getEnabledStructuralRootHolon($userId = null)
		{
			if (!$this->isStructureApplicationEnabled($userId)) {
				return null;
			}

			return $this->getStructuralRootHolon();
		}

		public function getEnabledApplicationHashes($userId = null, bool $ignoreLoginRequirement = false)
		{
			$hashes = array();

			foreach ($this->getApplications($userId, $ignoreLoginRequirement) as $application) {
				if (!($application instanceof \dbObject\Application)) {
					continue;
				}

				$hash = trim(mb_strtolower((string)$application->getRouteHash(), 'UTF-8'));
				if ($hash === '') {
					continue;
				}

				$hashes[$hash] = $hash;
			}

			return array_values($hashes);
		}

		protected static function normalizeTopbarSearchText($value)
		{
			$value = trim((string)$value);
			if ($value === '') {
				return '';
			}

			if (function_exists('mb_strtolower')) {
				$value = mb_strtolower($value, 'UTF-8');
			} else {
				$value = strtolower($value);
			}

			$value = preg_replace('/\s+/u', ' ', $value);
			return trim((string)$value);
		}

		protected static function buildTopbarSearchTerms($query)
		{
			return \commonSearchQueryTerms((string)$query);
		}

		protected static function normalizeTopbarSearchDateRange(array $dateRange = array())
		{
			$result = array('startDate' => '', 'endDate' => '');
			foreach (array('startDate', 'endDate') as $key) {
				$value = trim((string)($dateRange[$key] ?? ''));
				$date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
				$errors = \DateTimeImmutable::getLastErrors();
				if ($date instanceof \DateTimeImmutable && ($errors === false || ((int)$errors['warning_count'] === 0 && (int)$errors['error_count'] === 0)) && $date->format('Y-m-d') === $value) {
					$result[$key] = $value;
				}
			}
			if ($result['startDate'] !== '' && $result['endDate'] !== '' && $result['startDate'] > $result['endDate']) {
				$result['endDate'] = $result['startDate'];
			}
			return $result;
		}

		protected static function filterTopbarSearchResultsByDateRange(array $results, array $dateRange, $limit)
		{
			$startDate = (string)($dateRange['startDate'] ?? '');
			$endDate = (string)($dateRange['endDate'] ?? '');
			$filtered = array();
			foreach ($results as $result) {
				$resultDate = substr(trim((string)($result['_searchDate'] ?? '')), 0, 10);
				if (($startDate !== '' || $endDate !== '') && ($resultDate === '' || ($startDate !== '' && $resultDate < $startDate) || ($endDate !== '' && $resultDate > $endDate))) {
					continue;
				}
				unset($result['_searchDate']);
				$filtered[] = $result;
			}
			return array_slice($filtered, 0, max(1, (int)$limit));
		}

		/** Candidate selection only; the common PHP ranker computes displayed scores. */
		protected static function buildTopbarSearchScoreSql($expression, array $terms, array &$params, $prefix, array $weights = array())
		{
			$weight = (int)($weights['exact'] ?? 60);
			$chunks = [];
			$text = "TRIM(REGEXP_REPLACE(CAST(" . $expression . " AS CHAR), '<[^>]*>', ' '))";
			foreach (array_values($terms) as $index => $term) {
				$base = $prefix . '_' . $index;
				$exact = \commonBuildSearchTermPattern($term);
				$variants = implode('|', array_map('commonBuildSearchTermPattern', \commonSearchTermVariants($term)));
				$params[$base . '_whole'] = '^' . $exact . '$';
				$params[$base . '_whole_plural'] = '^(?:' . $variants . ')$';
				$params[$base . '_word'] = '(^|[^[:alnum:]])' . $exact . '($|[^[:alnum:]])';
				$params[$base . '_plural'] = '(^|[^[:alnum:]])(?:' . $variants . ')($|[^[:alnum:]])';
				$chunk = '(CASE WHEN ' . $text . ' REGEXP :' . $base . '_whole THEN ' . (int)round($weight * 1.5)
					. ' WHEN ' . $text . ' REGEXP :' . $base . '_whole_plural THEN ' . (int)round($weight * 1.5 * 0.94)
					. ' WHEN ' . $text . ' REGEXP :' . $base . '_word THEN ' . $weight
					. ' WHEN ' . $text . ' REGEXP :' . $base . '_plural THEN ' . (int)round($weight * 0.94);
				$stem = \commonSearchSingular($term);
				if (!ctype_digit($stem) && mb_strlen($stem, 'UTF-8') >= 4) {
					$params[$base . '_prefix'] = '(^|[^[:alnum:]])' . \commonBuildSearchTermPattern($stem);
					$chunk .= ' WHEN ' . $text . ' REGEXP :' . $base . '_prefix THEN ' . (int)round($weight * 0.5);
					if (mb_strlen($stem, 'UTF-8') >= 5) {
						$params[$base . '_fragment'] = \commonBuildSearchTermPattern($stem);
						$chunk .= ' WHEN ' . $text . ' REGEXP :' . $base . '_fragment THEN ' . (int)round($weight * 0.12);
					}
				}
				$chunks[] = $chunk . ' ELSE 0 END)';
			}
			return $chunks ? implode(' + ', $chunks) : '0';
		}

		protected static function buildTopbarSearchTagScoreSql($expression, array $terms, array &$params, $prefix, array $weights = array())
		{
			return self::buildTopbarSearchScoreSql($expression, $terms, $params, $prefix, $weights);
		}

		protected static function buildTopbarSearchAnyMatchSql(array $expressions, array $terms, array &$params, $prefix)
		{
			$chunks = [];
			foreach (array_values($expressions) as $expressionIndex => $expression) {
				foreach (array_values($terms) as $termIndex => $term) {
					$name = $prefix . '_' . $expressionIndex . '_' . $termIndex;
					// Broad retrieval, including both directions of regular plurals.
					$params[$name] = implode('|', array_map('commonBuildSearchTermPattern', \commonSearchTermVariants($term)));
					$chunks[] = 'CAST(' . $expression . ' AS CHAR) REGEXP :' . $name;
				}
			}
			return $chunks ? '(' . implode(' OR ', $chunks) . ')' : '1 = 0';
		}

		protected static function getTopbarSearchTextScore($value, array $terms, array $weights = array())
		{
			$score = 0.0;
			foreach ($terms as $term) {
				$score += \commonSearchTextQuality((string)$value, $term) * (int)($weights['exact'] ?? 60);
			}
			return (int)round($score);
		}

		protected static function rankTopbarSearchResults(array $results, string $query): array
		{
			$ranked = [];
			foreach ($results as $result) {
				$fields = $result['_searchFields'] ?? [];
				if (TopbarSearchRanker::score($fields, $query) <= 0) { continue; }
				// A request such as "processus de validation des factures" also names a type.
				// It corroborates an existing text match with the low context weight.
				$rankFields = $fields;
				$rankFields['context'] = array_merge((array)($fields['context'] ?? []), [(string)($result['moduleLabel'] ?? '')]);
				$score = TopbarSearchRanker::score($rankFields, $query);
				if ($score <= 0) { continue; }
				$result['relevance'] = $score;
				$bestSource = '';
				$bestScore = 0;
				foreach (['summary', 'body', 'tags', 'context'] as $field) {
					foreach ((array)($fields[$field] ?? []) as $source) {
						$sourceScore = TopbarSearchRanker::score(['summary' => (string)$source], $query);
						if ($sourceScore > $bestScore) {
							$bestScore = $sourceScore;
							$bestSource = (string)$source;
						}
					}
				}
				if ($bestSource !== '') {
					$result['excerpt'] = self::buildTopbarSearchSnippet($bestSource, $query, 100, 220);
				}
				unset($result['_searchFields']);
				$ranked[] = $result;
			}
			usort($ranked, static fn($left, $right) => $right['relevance'] <=> $left['relevance']);
			return $ranked;
		}

		protected static function chooseTopbarSearchSnippetSource(array $candidates, array $terms)
		{
			$bestValue = '';
			$bestScore = 0;
			$fallback = '';
			foreach ($candidates as $candidate) {
				$value = self::cleanTopbarSearchTextValue($candidate);
				if ($value === '') {
					continue;
				}
				if ($fallback === '') {
					$fallback = $value;
				}
				$score = self::getTopbarSearchTextScore($value, $terms);
				if ($score > $bestScore) {
					$bestScore = $score;
					$bestValue = $value;
				}
			}

			return $bestValue !== '' ? $bestValue : $fallback;
		}

		protected static function buildTopbarStructurePropertySearchValue(\dbObject\HolonProperty $property)
		{
			$parts = array();
			$value = self::cleanTopbarSearchTextValue((string)$property->get('value'));
			$ancestorValue = self::cleanTopbarSearchTextValue(str_replace('|', ' | ', (string)$property->get('value_parents')));

			if ($value !== '') {
				$parts[] = $value;
			}
			if ($ancestorValue !== '') {
				$parts[] = $ancestorValue;
			}

			return implode(' | ', $parts);
		}

		protected static function normalizeTopbarSearchViewerContext(array $options = array())
		{
			$viewerContext = isset($options['viewerContext']) && is_array($options['viewerContext'])
				? $options['viewerContext']
				: array();
			$type = trim((string)($viewerContext['type'] ?? ''));

			if ($type === '') {
				if (function_exists('commonGetCurrentShareLink')) {
					$shareLink = \commonGetCurrentShareLink();
					if ($shareLink instanceof \dbObject\HolonShareLink) {
						return array(
							'type' => 'share',
							'organizationId' => (int)$shareLink->get('IDorganization'),
							'shareLinkId' => (int)$shareLink->getId(),
							'shareHolonId' => (int)$shareLink->get('IDholon'),
							'allowStructure' => $shareLink->allowsStructure(),
							'allowPeople' => $shareLink->allowsPeople(),
							'allowPeopleDetail' => $shareLink->allowsPeopleDetail(),
							'shareLink' => $shareLink,
						);
					}
				}

				$currentUserId = function_exists('commonGetCurrentUserId')
					? (int)\commonGetCurrentUserId()
					: (int)($_SESSION['currentUser'] ?? 0);

				if ($currentUserId > 0) {
					return array(
						'type' => 'user',
						'organizationId' => (int)($viewerContext['organizationId'] ?? ($options['organizationId'] ?? ($_SESSION['currentOrganization'] ?? 0))),
						'currentHolonId' => (int)($viewerContext['currentHolonId'] ?? 0),
						'userId' => $currentUserId,
					);
				}

				return array(
					'type' => 'public',
					'organizationId' => (int)($viewerContext['organizationId'] ?? ($options['organizationId'] ?? ($_SESSION['currentOrganization'] ?? 0))),
					'currentHolonId' => (int)($viewerContext['currentHolonId'] ?? 0),
				);
			}

			$normalized = array(
				'type' => $type,
				'organizationId' => (int)($viewerContext['organizationId'] ?? ($options['organizationId'] ?? 0)),
				'currentHolonId' => (int)($viewerContext['currentHolonId'] ?? 0),
			);

			if ($type === 'user') {
				$normalized['userId'] = (int)($viewerContext['userId'] ?? 0);
				return $normalized;
			}

			if ($type === 'share') {
				$normalized['shareLinkId'] = (int)($viewerContext['shareLinkId'] ?? 0);
				$normalized['shareHolonId'] = (int)($viewerContext['shareHolonId'] ?? 0);
				$normalized['allowStructure'] = !empty($viewerContext['allowStructure']);
				$normalized['allowPeople'] = !empty($viewerContext['allowPeople']);
				$normalized['allowPeopleDetail'] = !empty($viewerContext['allowPeopleDetail']);
				if (!empty($viewerContext['shareLink']) && $viewerContext['shareLink'] instanceof \dbObject\HolonShareLink) {
					$normalized['shareLink'] = $viewerContext['shareLink'];
				}
			}

			return $normalized;
		}

		protected static function getTopbarSearchViewerShareLink(array &$viewerContext)
		{
			if (($viewerContext['type'] ?? '') !== 'share') {
				return null;
			}

			if (!empty($viewerContext['shareLink']) && $viewerContext['shareLink'] instanceof \dbObject\HolonShareLink) {
				return $viewerContext['shareLink'];
			}

			$shareLinkId = (int)($viewerContext['shareLinkId'] ?? 0);
			$organizationId = (int)($viewerContext['organizationId'] ?? 0);
			$shareHolonId = (int)($viewerContext['shareHolonId'] ?? 0);
			if ($shareLinkId <= 0 || $organizationId <= 0 || $shareHolonId <= 0) {
				return null;
			}

			$shareLink = \dbObject\HolonShareLink::findByIdForContext($shareLinkId, $organizationId, $shareHolonId, true);
			if (
				!$shareLink
				|| !(bool)$shareLink->get('active')
				|| $shareLink->isExpired()
			) {
				return null;
			}

			$viewerContext['shareLink'] = $shareLink;
			$viewerContext['allowStructure'] = $shareLink->allowsStructure();
			$viewerContext['allowPeople'] = $shareLink->allowsPeople();
			$viewerContext['allowPeopleDetail'] = $shareLink->allowsPeopleDetail();

			return $shareLink;
		}

		protected static function topbarSearchViewerHasOrganizationAccess(array &$viewerContext, $organizationId)
		{
			$organizationId = (int)$organizationId;
			if ($organizationId <= 0) {
				return false;
			}

			$type = (string)($viewerContext['type'] ?? '');
			if ($type === 'share') {
				$shareLink = self::getTopbarSearchViewerShareLink($viewerContext);
				return $shareLink ? $shareLink->canViewOrganization($organizationId) : false;
			}

			if ($type === 'user') {
				$userId = (int)($viewerContext['userId'] ?? 0);
				return $userId > 0 && function_exists('commonUserHasOrganizationMembership')
					? \commonUserHasOrganizationMembership($userId, $organizationId)
					: false;
			}

			return $type === 'public';
		}

		protected static function topbarSearchViewerCanSearchPeople(array &$viewerContext, $organizationId)
		{
			if (!self::topbarSearchViewerHasOrganizationAccess($viewerContext, $organizationId)) {
				return false;
			}

			$type = (string)($viewerContext['type'] ?? '');
			if ($type === 'share') {
				return !empty($viewerContext['allowPeople']);
			}

			return $type === 'user';
		}

		/** Partition before LIMIT, so hidden archive rows cannot crowd out active results. */
		protected static function topbarSearchArchiveCondition(string $module, bool $archived): string
		{
			if ($module === 'structure') return $archived ? 'h.archived_at IS NOT NULL' : '(h.active = 1 AND h.archived_at IS NULL)';
			$definitions = [
				'documents' => ['d.IDholon', 'd.active = 0', '1 = 1'],
				'projects' => ['p.IDholon', 'p.active = 0 AND p.archived_at IS NOT NULL', '(p.active = 1 OR p.archived_at IS NOT NULL)'],
				'processus' => ['p.IDholon', 'p.active = 0 AND p.archived_at IS NOT NULL', 'pr.active = 1 AND (p.active = 1 OR p.archived_at IS NOT NULL)'],
				'activities' => ['rt.IDholon', 'rt.active = 0 AND rt.archived_at IS NOT NULL', '(rt.active = 1 OR rt.archived_at IS NOT NULL)'],
				'stats' => ['si.IDholon', 'si.active = 0 AND si.archived_at IS NOT NULL', '(si.active = 1 OR si.archived_at IS NOT NULL)'],
				'decision' => ['dp.IDholon', "dp.status = 'archived'", '1 = 1'],
				'calendar' => ['e.IDholon', '1 = 0', 'e.active = 1'],
			];
			if (!isset($definitions[$module])) return $archived ? '1 = 0' : '1 = 1';
			[$holonColumn, $ownArchive, $eligible] = $definitions[$module];
			$predicate = '((' . $ownArchive . ') OR ' . Holon::archivedContextSql($holonColumn) . ')';
			return '(' . $eligible . ' AND ' . ($archived ? '' : 'NOT ') . $predicate . ')';
		}

		protected static function topbarSearchViewerCanViewHolon(\dbObject\Holon $holon, array &$viewerContext)
		{
			if ($holon->get('archived_at') instanceof \DateTimeInterface
				&& (empty($viewerContext['archived']) || ($viewerContext['type'] ?? '') !== 'user')) return false;
			$type = (string)($viewerContext['type'] ?? '');
			if ($type === 'share') {
				$shareLink = self::getTopbarSearchViewerShareLink($viewerContext);
				return $shareLink ? $shareLink->canViewHolon($holon) : false;
			}

			return self::topbarSearchViewerHasOrganizationAccess($viewerContext, (int)$holon->get('IDorganization') ?: (int)($viewerContext['organizationId'] ?? 0));
		}

		protected static function topbarSearchViewerCanViewUser(\dbObject\User $user, array &$viewerContext, $requireDetail = false)
		{
			$type = (string)($viewerContext['type'] ?? '');
			if ($type === 'share') {
				$shareLink = self::getTopbarSearchViewerShareLink($viewerContext);
				return $shareLink ? $shareLink->canViewUser($user, $requireDetail) : false;
			}

			if ($type === 'user') {
				return self::topbarSearchViewerHasOrganizationAccess($viewerContext, (int)($viewerContext['organizationId'] ?? 0));
			}

			return false;
		}

		protected static function topbarSearchViewerCanViewDocument(\dbObject\Document $document, array &$viewerContext, $organizationId)
		{
			$organizationId = (int)$organizationId;
			if (
				$organizationId <= 0
				|| (int)$document->getId() <= 0
				|| (int)$document->get('IDorganization') !== $organizationId
				|| !self::topbarSearchViewerHasOrganizationAccess($viewerContext, $organizationId)
			) {
				return false;
			}

			if (!array_key_exists('roleHolonIds', $viewerContext)) {
				$viewerContext['roleHolonIds'] = null;
			}

			if (!array_key_exists('circleHolonIds', $viewerContext)) {
				$viewerContext['circleHolonIds'] = null;
			}

			$viewerContext['organizationId'] = $organizationId;
			if ((int)$document->get('IDholon') > 0) {
				$holon = new Holon();
				if (!$holon->load((int)$document->get('IDholon')) || !self::topbarSearchViewerCanViewHolon($holon, $viewerContext)) return false;
			}
			if (!$document->canUserPassPvMeetingVisibilityGate((int)($viewerContext['userId'] ?? 0), $organizationId)) return false;
			foreach ($document->getParentFolderChain() as $folder) {
				$folderRule = ObjectVisibility::loadActiveRuleRow(Document::getVisibilityObjectType(), (int)$folder->getId(), $organizationId);
				if (!ObjectVisibility::viewerCanAccessRule($folderRule, $viewerContext, [
					'organizationId' => $organizationId, 'ownerUserId' => (int)$folder->get('IDuser'),
				])) return false;
			}

			$ruleRow = \dbObject\ObjectVisibility::loadActiveRuleRow(
				\dbObject\Document::getVisibilityObjectType(),
				(int)$document->getId(),
				$organizationId
			);

			return \dbObject\ObjectVisibility::viewerCanAccessRule(
				$ruleRow,
				$viewerContext,
				array(
					'organizationId' => $organizationId,
					'ownerUserId' => (int)$document->get('IDuser'),
				)
			);
		}

		protected static function getTopbarSearchViewerScopedEmail(array &$viewerContext, $organizationId)
		{
			if ((string)($viewerContext['type'] ?? '') !== 'user') {
				return '';
			}

			if (array_key_exists('scopedEmail', $viewerContext)) {
				return trim((string)$viewerContext['scopedEmail']);
			}

			$userId = (int)($viewerContext['userId'] ?? 0);
			if ($userId <= 0) {
				$viewerContext['scopedEmail'] = '';
				return '';
			}

			$user = new \dbObject\User();
			if (!$user->load($userId)) {
				$viewerContext['scopedEmail'] = '';
				return '';
			}

			$viewerContext['scopedEmail'] = trim(mb_strtolower((string)$user->getScopedEmail((int)$organizationId), 'UTF-8'));
			return (string)$viewerContext['scopedEmail'];
		}

		protected static function topbarSearchResolveDecisionAccess(\dbObject\DecisionProcess $decision, array &$viewerContext, $organizationId)
		{
			$organizationId = (int)$organizationId;
			if (
				$organizationId <= 0
				|| (int)$decision->getId() <= 0
				|| (int)$decision->get('IDorganization') !== $organizationId
				|| !self::topbarSearchViewerHasOrganizationAccess($viewerContext, $organizationId)
			) {
				return false;
			}

			$participant = null;
			$hasParticipation = false;
			$isOwner = false;
			$status = \dbObject\DecisionProcess::normalizeStatus($decision->get('status'));
			$visibilityAccess = $decision->currentViewerCanAccessVisibility($organizationId);

			if ((string)($viewerContext['type'] ?? '') === 'user') {
				$userId = (int)($viewerContext['userId'] ?? 0);
				if ($userId > 0) {
					$participant = \dbObject\DecisionParticipant::findByDecisionAndUser((int)$decision->getId(), $userId);
				}

				if (!$participant || (int)$participant->get('active') !== 1) {
					$scopedEmail = self::getTopbarSearchViewerScopedEmail($viewerContext, $organizationId);
					if ($scopedEmail !== '') {
						$participant = \dbObject\DecisionParticipant::findByDecisionAndEmail((int)$decision->getId(), $scopedEmail);
					}
				}

				if ($participant instanceof \dbObject\DecisionParticipant) {
					$participantStatus = \dbObject\DecisionParticipant::normalizeStatus($participant->get('status'));
					$hasParticipation = (int)$participant->get('active') === 1
						&& !in_array($participantStatus, array(
							\dbObject\DecisionParticipant::STATUS_DECLINED,
							\dbObject\DecisionParticipant::STATUS_REVOKED,
						), true);
					$isOwner = $userId > 0 && (
						(int)$decision->get('IDuser') === $userId
						|| \dbObject\DecisionParticipant::normalizeRole($participant->get('role')) === \dbObject\DecisionParticipant::ROLE_OWNER
					);
				} elseif ($userId > 0) {
					$isOwner = (int)$decision->get('IDuser') === $userId;
				}
			}

			$canManage = (string)($viewerContext['type'] ?? '') === 'user'
				&& $decision->canUseManagementPermission('CAN_EDIT_DECISION', (int)($viewerContext['userId'] ?? 0));
			$canParticipate = ($isOwner || $hasParticipation) && $decision->isParticipationInterfaceOpen();
			$canView = $canManage
				|| $hasParticipation
				|| ($status !== \dbObject\DecisionProcess::STATUS_DRAFT && $visibilityAccess);

			if (!$canView && !$canParticipate) {
				return false;
			}

			$intent = 'view';
			if ($canManage) {
				$intent = 'manage';
			} elseif ($canParticipate) {
				$intent = 'participate';
			}

			return array(
				'intent' => $intent,
				'canManage' => $canManage,
				'canParticipate' => $canParticipate,
				'canView' => $canView,
			);
		}

		protected static function topbarSearchViewerCanViewEvent(\dbObject\Event $event, array &$viewerContext, $organizationId)
		{
			$organizationId = (int)$organizationId;
			if (
				$organizationId <= 0
				|| (int)$event->getId() <= 0
				|| (int)$event->get('IDorganization') !== $organizationId
				|| !self::topbarSearchViewerHasOrganizationAccess($viewerContext, $organizationId)
			) {
				return false;
			}

			$eventHolonId = (int)$event->get('IDholon');
			if ($eventHolonId > 0) {
				$eventHolon = new \dbObject\Holon();
				if (
					!$eventHolon->load($eventHolonId)
					|| !self::topbarSearchViewerCanViewHolon($eventHolon, $viewerContext)
				) {
					return false;
				}
			}

			return (int)$event->get('active') === 1
				&& $event->isDraftVisibleToViewer((int)($viewerContext['userId'] ?? 0))
				&& \dbObject\Event::normalizeStatus($event->get('status')) !== \dbObject\Event::STATUS_CANCELLED;
		}

		protected static function topbarSearchResolveAccessibleTutorialRows(array &$viewerContext, $organizationId)
		{
			if (array_key_exists('topbarTutorialRows', $viewerContext)) {
				return is_array($viewerContext['topbarTutorialRows'])
					? $viewerContext['topbarTutorialRows']
					: array();
			}

			$organizationId = (int)$organizationId;
			if (
				$organizationId <= 0
				|| !self::topbarSearchViewerHasOrganizationAccess($viewerContext, $organizationId)
			) {
				$viewerContext['topbarTutorialRows'] = array();
				return array();
			}

			$type = (string)($viewerContext['type'] ?? '');
			$userId = $type === 'user'
				? (int)($viewerContext['userId'] ?? 0)
				: 0;

			if ($type === 'user') {
				$rows = \dbObject\Parcours::fetchForOrganizationWithProgress($organizationId, $userId, true, false);
			} else {
				$rows = \dbObject\Parcours::fetchPublicForOrganizationWithProgress($organizationId, $userId);
			}

			$visibleRows = array();
			foreach ((array)$rows as $row) {
				$parcoursId = (int)($row['id'] ?? 0);
				if ($parcoursId <= 0) {
					continue;
				}

				$visibleRows[$parcoursId] = $row;
			}

			$viewerContext['topbarTutorialRows'] = $visibleRows;
			return $visibleRows;
		}

		protected static function topbarSearchViewerCanViewParcours($parcoursId, array &$viewerContext, $organizationId)
		{
			$parcoursId = (int)$parcoursId;
			if ($parcoursId <= 0) {
				return false;
			}

			$visibleRows = self::topbarSearchResolveAccessibleTutorialRows($viewerContext, $organizationId);
			return !empty($visibleRows[$parcoursId]);
		}

		protected static function topbarSearchViewerCanViewFaq(\dbObject\FAQ $faq, \dbObject\Organization $organization, array &$viewerContext)
		{
			$organizationId = (int)$organization->getId();
			if (
				$organizationId <= 0
				|| (int)$faq->getId() <= 0
				|| !self::topbarSearchViewerHasOrganizationAccess($viewerContext, $organizationId)
				|| (int)$faq->get('isactive') !== 1
			) {
				return false;
			}

			if (!$faq->isLinkedApplicationVisibleInOrganization($organizationId)) {
				return false;
			}
			if (!empty($viewerContext['archived'])) {
				$holon = $faq->getContextHolon();
				return $faq->getResolvedOrganizationId() === $organizationId
					&& $holon && $holon->get('archived_at') instanceof \DateTimeInterface
					&& self::topbarSearchViewerCanViewHolon($holon, $viewerContext);
			}

			if ($faq->isGeneric()) {
				return true;
			}

			$parcoursId = \dbObject\FAQ::hasParcoursColumn()
				? (int)$faq->get('IDparcours')
				: 0;
			if ($parcoursId > 0) {
				return self::topbarSearchViewerCanViewParcours($parcoursId, $viewerContext, $organizationId);
			}

			$faqHolon = $faq->getContextHolon();
			if ($faqHolon instanceof \dbObject\Holon) {
				return $faq->getResolvedOrganizationId() === $organizationId
					&& self::topbarSearchViewerCanViewHolon($faqHolon, $viewerContext);
			}

			return $faq->getResolvedOrganizationId() === $organizationId;
		}

		/** Load a search preview with current permissions, independently of cached search results. */
		public function loadTopbarSearchPreviewObject(string $module, int $id, array $viewerContext)
		{
			$archived = !empty($viewerContext['archived']);
			if ($archived && ($viewerContext['type'] ?? '') !== 'user') return null;
			$organizationId = (int)$this->getId();
			$classes = [
				'structure' => Holon::class, 'team' => User::class, 'calendar' => Event::class,
				'documents' => Document::class, 'pv' => Document::class, 'rules' => Rule::class,
				'decision' => DecisionProcess::class, 'projects' => Project::class,
				'stats' => StatIndicator::class, 'processus' => Checklist::class,
				'activities' => ControlActivity::class, 'faq' => FAQ::class, 'tutorials' => Parcours::class,
			];
			if ($id <= 0 || !isset($classes[$module]) || !self::topbarSearchViewerHasOrganizationAccess($viewerContext, $organizationId)) {
				return null;
			}
			$appHash = ['pv' => 'documents', 'rules' => 'policy'][$module] ?? $module;
			if (!in_array($module, ['faq', 'tutorials'], true) && !$this->isApplicationEnabled($appHash)) {
				return null;
			}
			$object = new $classes[$module]();
			if (!$object->load($id)) {
				return null;
			}
			$searchModule = $module === 'pv' ? 'documents' : $module;
			$sources = [
				'structure' => ['holon h', 'h'], 'documents' => ['document d', 'd'],
				'projects' => ['project p', 'p'], 'activities' => ['recurring_task rt', 'rt'],
				'stats' => ['stat_indicator si', 'si'], 'calendar' => ['event e', 'e'],
				'decision' => ['decision_process dp', 'dp'],
				'processus' => ['process pr INNER JOIN project p ON p.id = pr.IDproject_template_root AND p.IDorganization = pr.IDorganization', 'pr'],
			];
			if (isset($sources[$searchModule])) {
				[$source, $alias] = $sources[$searchModule];
				$matches = self::fetchAll('SELECT ' . $alias . '.id FROM ' . $source . ' WHERE ' . $alias . '.id = :id AND '
					. self::topbarSearchArchiveCondition($searchModule, $archived), ['id' => $id]);
				if (!$matches) return null;
			} elseif ($archived && in_array($module, ['team', 'tutorials'], true)) {
				return null;
			}
			if ($module === 'faq') {
				return self::topbarSearchViewerCanViewFaq($object, $this, $viewerContext) ? $object : null;
			}
			if ($module === 'tutorials') {
				return self::topbarSearchViewerCanViewParcours($id, $viewerContext, $organizationId) ? $object : null;
			}
			if ($module === 'team') {
				return $object->getOrganizationMembership($organizationId)
					&& self::topbarSearchViewerCanViewUser($object, $viewerContext, true) ? $object : null;
			}
			if ($module === 'rules') {
				$rules = new ArrayRule();
				$rules->loadForPolicyContexts($organizationId, [], false, 'global', null, $archived);
				foreach ($rules as $rule) {
					$holon = $rule->getHolon() ?? $this->getStructuralRootHolon();
					if ((int)$rule->getId() === $id && $holon && self::topbarSearchViewerCanViewHolon($holon, $viewerContext)) {
						return $rule;
					}
				}
				return null;
			}
			if ($module === 'structure') {
				$root = $this->getStructuralRootHolon();
				return $root && (int)$object->get('visible') === 1
					&& $object->isDescendantOf((int)$root->getId(), true)
					&& ($archived || $object->canViewDetail()) && self::topbarSearchViewerCanViewHolon($object, $viewerContext) ? $object : null;
			}
			if ((int)$object->get('IDorganization') !== $organizationId) {
				return null;
			}
			if (in_array($module, ['documents', 'pv'], true)) {
				$userId = (int)($viewerContext['userId'] ?? 0);
				$invited = $object->isPvDocument() && !$object->isPvValidated()
					&& $object->canUserAccessPvBeforeValidation($userId, $organizationId);
				return $object->canUserPassPvMeetingVisibilityGate($userId, $organizationId)
					&& ($invited || $object->canViewInOrganizationContext($organizationId, (int)($viewerContext['currentHolonId'] ?? 0))
						|| $object->canViewDirectlyInOrganization($organizationId)) ? $object : null;
			}
			if ($module === 'decision') {
				return self::topbarSearchResolveDecisionAccess($object, $viewerContext, $organizationId) ? $object : null;
			}
			if ($module === 'projects' && !$object->currentViewerCanAccessVisibility((int)($viewerContext['userId'] ?? 0))) {
				return null;
			}
			if (!$archived && (int)$object->get('active') !== 1) {
				return null;
			}
			if ($module === 'calendar') {
				return self::topbarSearchViewerCanViewEvent($object, $viewerContext, $organizationId) ? $object : null;
			}
			$holon = $object->getHolon();
			if ($holon) {
				$root = $this->getStructuralRootHolon();
				if (!$root || !$holon->isDescendantOf((int)$root->getId(), true)
					|| (!$archived && !$holon->canViewDetail()) || !self::topbarSearchViewerCanViewHolon($holon, $viewerContext)) {
					return null;
				}
			}
			if ($module === 'stats' && !$archived && !$object->canView()) {
				return null;
			}
			return $object;
		}

		protected static function cleanTopbarSearchTextValue($value, $limit = 0)
		{
			$value = html_entity_decode(strip_tags((string)$value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
			$value = \commonSearchNormalizeWhitespace($value);
			$value = preg_replace('/\s+/u', ' ', $value);
			$value = trim((string)$value);

			if ($limit > 0) {
				if (function_exists('mb_substr')) {
					if (mb_strlen($value, 'UTF-8') > $limit) {
						$value = rtrim((string)mb_substr($value, 0, $limit, 'UTF-8')) . '...';
					}
				} elseif (strlen($value) > $limit) {
					$value = rtrim(substr($value, 0, $limit)) . '...';
				}
			}

			return $value;
		}

		protected static function buildTopbarSearchSnippet($value, $query, $radius = 90, $fallbackLimit = 220)
		{
			$text = self::cleanTopbarSearchTextValue($value);
			if ($text === '') {
				return '';
			}
			$terms = self::buildTopbarSearchTerms($query);
			if (count($terms) === 0) {
				return self::cleanTopbarSearchTextValue($text, $fallbackLimit);
			}
			$textLength = function_exists('mb_strlen')
				? (int)mb_strlen($text, 'UTF-8')
				: (int)strlen($text);
			$radius = max(0, (int)$radius);
			$bestPosition = null;
			$bestScore = 0;
			$longestTermLength = 0;
			$termPatterns = array();
			foreach ($terms as $term) {
				$longestTermLength = max($longestTermLength, function_exists('mb_strlen') ? (int)mb_strlen($term, 'UTF-8') : (int)strlen($term));
				$termPatterns[] = '/' . \commonBuildSearchMatchPattern($term) . '/iu';
			}

			foreach ($termPatterns as $termPattern) {
				$offset = 0;
				for ($index = 0; $index < 20; $index++) {
					if (preg_match($termPattern, $text, $match, PREG_OFFSET_CAPTURE, $offset) !== 1) {
						break;
					}
					$bytePosition = (int)$match[0][1];
					$position = function_exists('mb_strlen')
						? (int)mb_strlen(substr($text, 0, $bytePosition), 'UTF-8')
						: $bytePosition;
					$start = max(0, (int)$position - $radius);
					$length = min($textLength - $start, ($radius * 2) + $longestTermLength);
					$window = function_exists('mb_substr')
						? (string)mb_substr($text, $start, $length, 'UTF-8')
						: (string)substr($text, $start, $length);
					$score = 0;
					foreach ($termPatterns as $termIndex => $windowPattern) {
						if (preg_match($windowPattern, $window) === 1) {
							$score += (int)round(100 * \commonSearchTextQuality($window, $terms[$termIndex]));
						}
					}
					if ($score > $bestScore) {
						$bestScore = $score;
						$bestPosition = (int)$position;
					}
					$offset = $bytePosition + max(1, strlen((string)$match[0][0]));
				}
			}

			if ($bestPosition === null) {
				return self::cleanTopbarSearchTextValue($text, $fallbackLimit);
			}

			$start = max(0, $bestPosition - $radius);
			$length = min($textLength - $start, ($radius * 2) + $longestTermLength);
			$snippet = function_exists('mb_substr')
				? (string)mb_substr($text, $start, $length, 'UTF-8')
				: (string)substr($text, $start, $length);

			if ($start > 0) {
				$snippet = (string)preg_replace('/^\S+\s+/u', '', $snippet);
				$snippet = '... ' . ltrim($snippet);
			}

			if ($start + $length < $textLength) {
				$snippet = (string)preg_replace('/\s+\S*$/u', '', $snippet);
				$snippet = rtrim($snippet) . ' ...';
			}

			return trim($snippet);
		}

		protected static function getTopbarSearchHolonTypeLabel($typeId)
		{
			switch ((int)$typeId) {
				case 1:
					return self::uiMessage('copy.role');
				case 2:
					return 'Cercle';
				case 3:
					return 'Groupe';
				case 4:
					return 'Organisation';
				default:
					return \dbObject\Organization::formatLexiconText('Holon');
			}
		}

		protected function searchTopbarFaqResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			if (
				(int)$this->getId() <= 0
				|| count($terms) === 0
				|| !\dbObject\FAQ::hasFaqTable()
			) {
				return array();
			}

			$faqCollection = new \dbObject\ArrayFAQ();
			$faqCollection->load(array(
				'orderBy' => \dbObject\FAQ::getPopupOrderBy(),
			));

			$results = array();

			foreach ($faqCollection as $faq) {
				if (
					!($faq instanceof \dbObject\FAQ)
					|| !self::topbarSearchViewerCanViewFaq($faq, $this, $viewerContext)
				) {
					continue;
				}

				$question = trim((string)$faq->get('question'));
				$answer = self::cleanTopbarSearchTextValue((string)$faq->get('answer'));
				$detail = self::cleanTopbarSearchTextValue((string)$faq->get('detail'));
				$questionScore = self::getTopbarSearchTextScore($question, $terms, array(
					'exact' => 110,
					'prefix' => 70,
					'like' => 36,
				));
				$answerScore = self::getTopbarSearchTextScore($answer, $terms, array(
					'exact' => 34,
					'prefix' => 20,
					'like' => 12,
				));
				$detailScore = self::getTopbarSearchTextScore($detail, $terms, array(
					'exact' => 24,
					'prefix' => 14,
					'like' => 8,
				));

				$subtitleParts = array();
				$contextCandidates = array();
				$parcours = $faq->getContextParcours();
				$holon = $faq->getContextHolon();

				if ($parcours instanceof \dbObject\Parcours) {
					$parcoursTitle = trim((string)$parcours->get('title'));
					if ($parcoursTitle !== '') {
						$subtitleParts[] = 'Tutoriel';
						$subtitleParts[] = $parcoursTitle;
						$contextCandidates[] = $parcoursTitle;
					}
				} elseif ($holon instanceof \dbObject\Holon) {
					$holonLabel = trim((string)$holon->getDisplayName());
					if ($holonLabel !== '') {
						$subtitleParts[] = self::getTopbarSearchHolonTypeLabel((int)$holon->get('IDtypeholon'));
						$subtitleParts[] = $holonLabel;
						$contextCandidates[] = $holonLabel;
					}
				} elseif ($faq->getResolvedOrganizationId() === (int)$this->getId()) {
					$organizationLabel = trim((string)$this->get('name'));
					if ($organizationLabel !== '') {
						$subtitleParts[] = $organizationLabel;
						$contextCandidates[] = $organizationLabel;
					}
				} else {
					$subtitleParts[] = self::uiMessage('copy.generique');
				}

				$contextScore = 0;
				foreach ($contextCandidates as $contextCandidate) {
					$contextScore += self::getTopbarSearchTextScore($contextCandidate, $terms, array(
						'exact' => 14,
						'prefix' => 8,
						'like' => 4,
					));
				}

				$totalScore = $questionScore + $answerScore + $detailScore + $contextScore;
				if ($totalScore <= 0) {
					continue;
				}

				$snippetCandidates = array(
					$answer,
					$detail,
					$question,
				);
				$snippetSource = '';
				$snippetScore = -1;
				foreach ($snippetCandidates as $candidate) {
					$candidate = trim((string)$candidate);
					if ($candidate === '') {
						continue;
					}

					$candidateScore = self::getTopbarSearchTextScore($candidate, $terms);
					if ($candidateScore <= $snippetScore) {
						continue;
					}

					$snippetScore = $candidateScore;
					$snippetSource = $candidate;
				}
				$createdAt = $faq->get('created');

				$results[] = array(
					'module' => 'faq',
					'moduleLabel' => 'FAQ',
					'title' => $question !== '' ? $question : ('FAQ #' . (int)$faq->getId()),
					'subtitle' => implode(' | ', array_values(array_filter($subtitleParts, function ($part) {
						return trim((string)$part) !== '';
					}))),
					'excerpt' => self::buildTopbarSearchSnippet($snippetSource, $query, 100, 220),
					'_searchFields' => ['title' => $question, 'summary' => $answer, 'body' => $detail, 'context' => $contextCandidates],
					'relevance' => $totalScore,
					'_searchDate' => $createdAt instanceof \DateTimeInterface ? $createdAt->format('Y-m-d H:i:s') : '',
					'action' => array(
						'type' => 'faq',
						'faqId' => (int)$faq->getId(),
					),
				);
			}

			$results = self::rankTopbarSearchResults($results, $query);
			usort($results, function ($left, $right) {
				$leftScore = (int)($left['relevance'] ?? 0);
				$rightScore = (int)($right['relevance'] ?? 0);
				if ($leftScore !== $rightScore) {
					return $rightScore <=> $leftScore;
				}

				$leftId = (int)($left['action']['faqId'] ?? 0);
				$rightId = (int)($right['action']['faqId'] ?? 0);
				return $rightId <=> $leftId;
			});

			return array_slice($results, 0, max(1, (int)$limit));
		}

		protected function searchTopbarRuleResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			$organizationId = (int)$this->getId();
			if (
				$organizationId <= 0
				|| count($terms) === 0
				|| !self::topbarSearchViewerHasOrganizationAccess($viewerContext, $organizationId)
			) {
				return array();
			}

			$rules = new \dbObject\ArrayRule();
			// Global search covers every rule; applicability only filters the policy views.
			$rules->loadForPolicyContexts($organizationId, [], false, 'global', null, !empty($viewerContext['archived']));
			$results = array();

			foreach ($rules as $rule) {
				if (!($rule instanceof \dbObject\Rule) || (int)$rule->getId() <= 0) {
					continue;
				}

				$ruleHolon = $rule->getHolon() ?? $this->getStructuralRootHolon();
				if (
					!($ruleHolon instanceof \dbObject\Holon)
					|| !self::topbarSearchViewerCanViewHolon($ruleHolon, $viewerContext)
				) {
					continue;
				}

				$title = trim((string)$rule->get('title'));
				$description = self::cleanTopbarSearchTextValue((string)$rule->get('description'));
				$intention = self::cleanTopbarSearchTextValue((string)$rule->get('intention'));
				$holonLabel = trim((string)$ruleHolon->getFullDisplayName());
				$authority = $rule->getAuthority();
				$authorityLabel = $authority instanceof \dbObject\Authority
					? trim((string)$authority->get('label'))
					: '';

				$titleScore = self::getTopbarSearchTextScore($title, $terms, array(
					'exact' => 120,
					'prefix' => 78,
					'like' => 40,
				));
				$descriptionScore = self::getTopbarSearchTextScore($description, $terms, array(
					'exact' => 42,
					'prefix' => 26,
					'like' => 14,
				));
				$intentionScore = self::getTopbarSearchTextScore($intention, $terms, array(
					'exact' => 30,
					'prefix' => 18,
					'like' => 10,
				));
				$contextScore = self::getTopbarSearchTextScore($holonLabel, $terms, array(
					'exact' => 20,
					'prefix' => 12,
					'like' => 6,
				)) + self::getTopbarSearchTextScore($authorityLabel, $terms, array(
					'exact' => 18,
					'prefix' => 10,
					'like' => 5,
				));

				$totalScore = $titleScore + $descriptionScore + $intentionScore + $contextScore;
				if ($totalScore <= 0) {
					continue;
				}

				$snippetCandidates = array($description, $intention, $title);
				$snippetSource = '';
				$snippetScore = -1;
				foreach ($snippetCandidates as $candidate) {
					$candidate = trim((string)$candidate);
					if ($candidate === '') {
						continue;
					}

					$candidateScore = self::getTopbarSearchTextScore($candidate, $terms);
					if ($candidateScore <= $snippetScore) {
						continue;
					}

					$snippetScore = $candidateScore;
					$snippetSource = $candidate;
				}

				$updatedAt = $rule->get('updated_at');
				$createdAt = $rule->get('created_at');
				$searchDate = $updatedAt instanceof \DateTimeInterface
					? $updatedAt->format('Y-m-d H:i:s')
					: ($createdAt instanceof \DateTimeInterface ? $createdAt->format('Y-m-d H:i:s') : '');

				$subtitleParts = array_filter(array($holonLabel, $authorityLabel), function ($part) {
					return trim((string)$part) !== '';
				});
				$results[] = array(
					'module' => 'rules',
					'moduleLabel' => self::uiMessage('copy.regles'),
					'title' => $title !== '' ? $title : (self::uiMessage('copy.regle_value', ['value' => (int)$rule->getId()])),
					'subtitle' => implode(' | ', array_values($subtitleParts)),
					'excerpt' => self::buildTopbarSearchSnippet($snippetSource, $query, 100, 220),
					'_searchFields' => ['title' => $title, 'summary' => [$description, $intention], 'context' => [$holonLabel, $authorityLabel]],
					'relevance' => $totalScore,
					'_searchDate' => $searchDate,
					'action' => array(
						'type' => 'rule',
						'ruleId' => (int)$rule->getId(),
						'holonId' => (int)$ruleHolon->getId(),
					),
				);
			}

			$results = self::rankTopbarSearchResults($results, $query);
			usort($results, function ($left, $right) {
				$leftScore = (int)($left['relevance'] ?? 0);
				$rightScore = (int)($right['relevance'] ?? 0);
				if ($leftScore !== $rightScore) {
					return $rightScore <=> $leftScore;
				}

				return strcmp((string)($left['title'] ?? ''), (string)($right['title'] ?? ''));
			});

			return array_slice($results, 0, max(1, (int)$limit));
		}

		protected function searchTopbarTutorialResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			if (!empty($viewerContext['archived'])) return [];
			$organizationId = (int)$this->getId();
			if (
				$organizationId <= 0
				|| count($terms) === 0
				|| !self::topbarSearchViewerHasOrganizationAccess($viewerContext, $organizationId)
			) {
				return array();
			}

			$visibleParcoursRows = self::topbarSearchResolveAccessibleTutorialRows($viewerContext, $organizationId);
			if (count($visibleParcoursRows) === 0) {
				return array();
			}

			$results = array();

			foreach ($visibleParcoursRows as $parcoursId => $parcoursRow) {
				$title = trim((string)($parcoursRow['title'] ?? ''));
				$description = self::cleanTopbarSearchTextValue((string)($parcoursRow['description'] ?? ''));
				$titleScore = self::getTopbarSearchTextScore($title, $terms, array(
					'exact' => 104,
					'prefix' => 64,
					'like' => 34,
				));
				$descriptionScore = self::getTopbarSearchTextScore($description, $terms, array(
					'exact' => 34,
					'prefix' => 20,
					'like' => 12,
				));
				$totalScore = $titleScore + $descriptionScore;
				if ($totalScore <= 0) {
					continue;
				}

				$isPack = !empty($parcoursRow['ispack']);
				$results[] = array(
					'module' => 'tutorials',
					'moduleLabel' => 'Tutoriels',
					'title' => $title !== '' ? $title : ('Parcours #' . (int)$parcoursId),
					'subtitle' => $isPack ? 'Pack' : 'Parcours',
					'excerpt' => self::buildTopbarSearchSnippet(self::chooseTopbarSearchSnippetSource(array($description, $title), $terms), $query, 100, 220),
					'_searchFields' => ['title' => $title, 'summary' => $description],
					'relevance' => $totalScore,
					'_searchDate' => (string)($parcoursRow['datecreation'] ?? ''),
					'_sortKind' => 1,
					'action' => array(
						'type' => 'tutorial',
						'parcoursId' => (int)$parcoursId,
						'missionId' => 0,
					),
				);
			}

			$missionParcoursIds = array();
			foreach ($visibleParcoursRows as $parcoursId => $parcoursRow) {
				if (!empty($parcoursRow['ispack'])) {
					continue;
				}

				$missionParcoursIds[] = (int)$parcoursId;
			}

			if (count($missionParcoursIds) > 0) {
				$missionParams = array();
				$missionPlaceholders = self::buildIntPlaceholders($missionParcoursIds, 'tutorial_parcours', $missionParams);
				$missionRows = self::fetchAll(
					"SELECT
						m.id,
						m.title,
						m.resume,
						m.html,
						m.datecreation,
						pm.IDparcours,
						pm.branch
					FROM mission m
					INNER JOIN parcours_mission pm
						ON pm.IDmission = m.id
					WHERE pm.IDparcours IN (" . implode(', ', $missionPlaceholders) . ")
					ORDER BY pm.IDparcours ASC, COALESCE(pm.position, m.position, m.id) ASC, pm.id ASC",
					$missionParams
				);

				foreach ((array)$missionRows as $missionRow) {
					$parcoursId = (int)($missionRow['IDparcours'] ?? 0);
					$parcoursRow = $visibleParcoursRows[$parcoursId] ?? null;
					if (!is_array($parcoursRow)) {
						continue;
					}

					$missionTitle = trim((string)($missionRow['title'] ?? ''));
					$missionResume = self::cleanTopbarSearchTextValue((string)($missionRow['resume'] ?? ''));
					$missionHtml = self::cleanTopbarSearchTextValue((string)($missionRow['html'] ?? ''));
					$parcoursTitle = trim((string)($parcoursRow['title'] ?? ''));
					$branchLabel = trim((string)($missionRow['branch'] ?? ''));
					$missionScore =
						self::getTopbarSearchTextScore($missionTitle, $terms, array(
							'exact' => 98,
							'prefix' => 62,
							'like' => 32,
						))
						+ self::getTopbarSearchTextScore($missionResume, $terms, array(
							'exact' => 34,
							'prefix' => 20,
							'like' => 12,
						))
						+ self::getTopbarSearchTextScore($missionHtml, $terms, array(
							'exact' => 22,
							'prefix' => 14,
							'like' => 8,
						))
						+ self::getTopbarSearchTextScore($parcoursTitle, $terms, array(
							'exact' => 16,
							'prefix' => 10,
							'like' => 6,
						))
						+ self::getTopbarSearchTextScore($branchLabel, $terms, array(
							'exact' => 10,
							'prefix' => 6,
							'like' => 4,
						));

					if ($missionScore <= 0) {
						continue;
					}

					$subtitleParts = array('Mission');
					if ($parcoursTitle !== '') {
						$subtitleParts[] = $parcoursTitle;
					}
					if ($branchLabel !== '') {
						$subtitleParts[] = $branchLabel;
					}

					$snippetCandidates = array(
						$missionResume,
						$missionHtml,
						$parcoursTitle,
						$missionTitle,
						$branchLabel,
					);
					$snippetSource = self::chooseTopbarSearchSnippetSource($snippetCandidates, $terms);

					$results[] = array(
						'module' => 'tutorials',
						'moduleLabel' => 'Tutoriels',
						'title' => $missionTitle !== '' ? $missionTitle : ('Mission #' . (int)($missionRow['id'] ?? 0)),
						'subtitle' => implode(' | ', $subtitleParts),
						'excerpt' => self::buildTopbarSearchSnippet($snippetSource, $query, 100, 220),
						'_searchFields' => ['title' => $missionTitle, 'summary' => $missionResume, 'body' => $missionHtml, 'context' => [$parcoursTitle, $branchLabel]],
						'relevance' => $missionScore,
						'_searchDate' => (string)($missionRow['datecreation'] ?? ''),
						'_sortKind' => 2,
						'action' => array(
							'type' => 'tutorial',
							'parcoursId' => $parcoursId,
							'missionId' => (int)($missionRow['id'] ?? 0),
						),
					);
				}
			}

			$results = self::rankTopbarSearchResults($results, $query);
			usort($results, function ($left, $right) {
				$leftScore = (int)($left['relevance'] ?? 0);
				$rightScore = (int)($right['relevance'] ?? 0);
				if ($leftScore !== $rightScore) {
					return $rightScore <=> $leftScore;
				}

				$leftKind = (int)($left['_sortKind'] ?? 99);
				$rightKind = (int)($right['_sortKind'] ?? 99);
				if ($leftKind !== $rightKind) {
					return $leftKind <=> $rightKind;
				}

				return strcmp((string)($left['title'] ?? ''), (string)($right['title'] ?? ''));
			});

			$results = array_slice($results, 0, max(1, (int)$limit));
			foreach ($results as &$result) {
				unset($result['_sortKind']);
			}
			unset($result);

			return $results;
		}

		protected function searchTopbarStructureResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			$rootHolon = $this->getEnabledStructuralRootHolon(isset($viewerContext['userId']) ? (int)$viewerContext['userId'] : null);
			if (!$rootHolon || (int)$rootHolon->getId() <= 0 || count($terms) === 0) {
				return array();
			}

			$rows = self::fetchAll(
				"SELECT
					h.id,
					h.name,
					h.templatename,
					h.IDtypeholon,
					h.datecreation,
					h.datemodification
				FROM holon h
				WHERE h.IDholon_org = :root_holon_id
				  AND " . self::topbarSearchArchiveCondition('structure', !empty($viewerContext['archived'])) . "
				  AND h.visible = 1
				  AND h.IDtypeholon IN (1, 2, 3)
				ORDER BY h.datemodification DESC, h.id DESC",
				array(
					'root_holon_id' => (int)$rootHolon->getId(),
				)
			);

			if ($rows === false) {
				return array();
			}

			$results = array();

			foreach ($rows as $row) {
				$holon = new \dbObject\Holon();
				if (
					!$holon->load((int)($row['id'] ?? 0))
					|| !self::topbarSearchViewerCanViewHolon($holon, $viewerContext)
				) {
					continue;
				}

				$nameScore = self::getTopbarSearchTextScore(
					trim((string)$holon->getDisplayName() . ' ' . (string)$holon->get('templatename')),
					$terms,
					array(
						'exact' => 90,
						'prefix' => 55,
						'like' => 28,
					)
				);

				$searchFields = ['title' => $holon->getDisplayName(), 'summary' => [], 'body' => [], 'context' => [$holon->get('templatename')]];
				$propertyScore = 0;
				$matchedExcerpt = '';
				$matchedExcerptScore = 0;

				foreach ($holon->getPropertiesValue() as $property) {
					if (!Property::isTypeEnabled($property->get('type'), $this->getLexicon())) continue;
					$propertyLabel = trim((string)$property->get('name') . ' ' . (string)$property->get('shortname'));
					$propertyValue = self::buildTopbarStructurePropertySearchValue($property);
					$searchFields['summary'][] = (string)$property->get('value');
					$searchFields['body'][] = (string)$property->get('value_parents');
					$searchFields['context'][] = $propertyLabel;
					$propertyRowScore =
						self::getTopbarSearchTextScore($propertyLabel, $terms, array(
							'exact' => 26,
							'prefix' => 16,
							'like' => 10,
						))
						+ self::getTopbarSearchTextScore($propertyValue, $terms, array(
							'exact' => 18,
							'prefix' => 10,
							'like' => 6,
						));

					if ($propertyRowScore <= 0) {
						continue;
					}

					$propertyScore += $propertyRowScore;

					if ($propertyRowScore > $matchedExcerptScore) {
						$matchedExcerptScore = $propertyRowScore;
						$matchedExcerpt = trim($propertyLabel);
						if ($propertyValue !== '') {
							$matchedExcerpt .= ($matchedExcerpt !== '' ? ': ' : '') . $propertyValue;
						}
					}
				}

				$totalScore = $nameScore + $propertyScore;
				if ($totalScore <= 0) {
					continue;
				}

				$pathLabels = array();
				foreach ($holon->getPathHolons() as $pathHolon) {
					if ((int)$pathHolon->get('IDtypeholon') === 4 || (int)$pathHolon->getId() === (int)$holon->getId()) {
						continue;
					}

					$pathLabels[] = trim((string)$pathHolon->getDisplayName());
				}

				if ($matchedExcerpt === '' && $nameScore > 0) {
					$matchedExcerpt = $holon->getDisplayName();
				}

				$matchedExcerpt = self::buildTopbarSearchSnippet($matchedExcerpt, $query, 80, 180);
				$subtitle = self::getTopbarSearchHolonTypeLabel((int)($row['IDtypeholon'] ?? 0));
				if (count($pathLabels) > 0) {
					$subtitle .= ' - ' . implode(' > ', $pathLabels);
				}

				$results[] = array(
					'module' => 'structure',
					'moduleLabel' => 'Structure',
					'title' => $holon->getDisplayName(),
					'subtitle' => $subtitle,
					'excerpt' => $matchedExcerpt,
					'_searchFields' => $searchFields,
					'relevance' => $totalScore,
					'_searchDate' => (string)($row['datecreation'] ?? ''),
					'datemodification' => (string)($row['datemodification'] ?? ''),
					'action' => array(
						'type' => 'structure',
						'holonId' => (int)$holon->getId(),
					),
				);
			}

			$results = self::rankTopbarSearchResults($results, $query);
			usort($results, function ($left, $right) {
				$leftScore = (int)($left['relevance'] ?? 0);
				$rightScore = (int)($right['relevance'] ?? 0);
				if ($leftScore !== $rightScore) {
					return $rightScore <=> $leftScore;
				}

				$leftDate = (string)($left['datemodification'] ?? '');
				$rightDate = (string)($right['datemodification'] ?? '');
				if ($leftDate !== $rightDate) {
					return strcmp($rightDate, $leftDate);
				}

				$leftId = (int)($left['action']['holonId'] ?? 0);
				$rightId = (int)($right['action']['holonId'] ?? 0);
				return $rightId <=> $leftId;
			});

			$results = array_slice($results, 0, max(1, (int)$limit));
			foreach ($results as &$result) {
				unset($result['datemodification']);
			}
			unset($result);

			return $results;
		}

		protected function searchTopbarTeamResults($query, array $terms, $limit = 10, array $viewerContext = array())
		{
			if (!empty($viewerContext['archived'])) return [];
			if ((int)$this->getId() <= 0 || count($terms) === 0) {
				return array();
			}

			$params = array(
				'organization_id' => (int)$this->getId(),
				'team_competence_scope_org' => (int)$this->getId(),
			);

			$identityExpr = "LOWER(CONCAT_WS(' ', COALESCE(u.firstname, ''), COALESCE(u.lastname, ''), COALESCE(NULLIF(uo.username, ''), u.username, ''), COALESCE(NULLIF(uo.email, ''), u.email, '')))";
			$parameterExpr = "LOWER(CONCAT_WS(' ', COALESCE(u.parameters, ''), COALESCE(uo.parameters, ''), COALESCE(NULLIF(TRIM(uo.presentation), ''), u.presentation, '')))";
			$competenceNameExpr = "LOWER(COALESCE(c_skill.name, ''))";
			$competenceDescriptionExpr = "LOWER(COALESCE(uc_skill.description, ''))";

			$identityScoreSql = self::buildTopbarSearchScoreSql($identityExpr, $terms, $params, 'team_identity', array(
				'exact' => 80,
				'prefix' => 48,
				'like' => 24,
			));
			$parameterScoreSql = self::buildTopbarSearchScoreSql($parameterExpr, $terms, $params, 'team_parameters', array(
				'exact' => 16,
				'prefix' => 10,
				'like' => 5,
			));
			$competenceNameScoreSql = self::buildTopbarSearchScoreSql($competenceNameExpr, $terms, $params, 'team_competence_name', array(
				'exact' => 54,
				'prefix' => 32,
				'like' => 16,
			));
			$competenceDescriptionScoreSql = self::buildTopbarSearchScoreSql($competenceDescriptionExpr, $terms, $params, 'team_competence_description', array(
				'exact' => 28,
				'prefix' => 16,
				'like' => 8,
			));
			$competenceNameRelevanceSql = self::buildTopbarSearchScoreSql($competenceNameExpr, $terms, $params, 'team_competence_name_relevance', array(
				'exact' => 54,
				'prefix' => 32,
				'like' => 16,
			));
			$competenceDescriptionRelevanceSql = self::buildTopbarSearchScoreSql($competenceDescriptionExpr, $terms, $params, 'team_competence_description_relevance', array(
				'exact' => 28,
				'prefix' => 16,
				'like' => 8,
			));
			$preFilterSql = self::buildTopbarSearchAnyMatchSql(
				array($identityExpr, $parameterExpr, $competenceNameExpr, $competenceDescriptionExpr),
				$terms,
				$params,
				'team_prefilter'
			);
			$limitSql = max(1, (int)$limit);

			$rows = self::fetchAll(
				"SELECT
					u.id,
					u.firstname,
					u.lastname,
					COALESCE(NULLIF(uo.username, ''), u.username, '') AS scoped_username,
					COALESCE(NULLIF(uo.email, ''), u.email, '') AS scoped_email,
					MAX(uo.active) AS membership_active,
					MAX(uo.dateconnexion) AS membership_last_connection,
					MAX(uo.datecreation) AS membership_created_at,
					GROUP_CONCAT(
						DISTINCT NULLIF(
							CONCAT(
								COALESCE(c_skill.name, ''),
								CASE
									WHEN TRIM(COALESCE(uc_skill.description, '')) <> '' THEN ': '
									ELSE ''
								END,
								COALESCE(uc_skill.description, '')
							),
							''
						)
						SEPARATOR ' || '
					) AS competence_excerpt_source,
					COALESCE(MAX(" . $competenceNameScoreSql . " + " . $competenceDescriptionScoreSql . "), 0) AS competence_relevance,
					(
						MAX(" . $identityScoreSql . ")
						+ MAX(" . $parameterScoreSql . ")
						+ COALESCE(MAX(" . $competenceNameRelevanceSql . " + " . $competenceDescriptionRelevanceSql . "), 0)
					) AS relevance
				FROM user_organization uo
				INNER JOIN user u
					ON u.id = uo.IDuser
				LEFT JOIN user_competence uc_skill
					ON uc_skill.IDuser = u.id
					AND (
						uc_skill.IDorganization IS NULL
						OR uc_skill.IDorganization = :team_competence_scope_org
					)
				LEFT JOIN competence c_skill
					ON c_skill.id = uc_skill.IDcompetence
				WHERE uo.IDorganization = :organization_id
				  AND " . $preFilterSql . "
				GROUP BY
					u.id,
					u.firstname,
					u.lastname,
					uo.username,
					u.username,
					uo.email,
					u.email
				HAVING relevance > 0
				ORDER BY relevance DESC, membership_last_connection DESC, membership_created_at DESC, u.id DESC
				LIMIT " . $limitSql,
				$params
			);

			if ($rows === false) {
				return array();
			}

			$results = array();

			foreach ($rows as $row) {
				$user = new \dbObject\User();
				if (
					!$user->load((int)($row['id'] ?? 0))
					|| !self::topbarSearchViewerCanViewUser($user, $viewerContext, false)
				) {
					continue;
				}

				$fullName = trim((string)($row['firstname'] ?? '') . ' ' . (string)($row['lastname'] ?? ''));
				$scopedUsername = trim((string)($row['scoped_username'] ?? ''));
				$scopedEmail = trim((string)($row['scoped_email'] ?? ''));
				$title = $fullName !== '' ? $fullName : ($scopedUsername !== '' ? $scopedUsername : $scopedEmail);
				if ($title === '') {
					$title = 'Membre #' . (int)($row['id'] ?? 0);
				}

				$subtitleParts = array();
				if ($scopedUsername !== '') {
					$subtitleParts[] = '@' . $scopedUsername;
				}
				if ($scopedEmail !== '') {
					$subtitleParts[] = $scopedEmail;
				}

				$visibleCompetences = [];
				foreach ($user->getVisibleCompetenceRows((int)$this->getId(), (int)($viewerContext['userId'] ?? 0)) as $skill) {
					$visibleCompetences[] = trim((string)($skill['name'] ?? '') . ' ' . (string)($skill['description'] ?? ''));
				}
				$presentation = $user->getScopedPresentation((int)$this->getId());
				$profileTexts = array_merge([$presentation], $visibleCompetences);
				$excerpt = self::buildTopbarSearchSnippet(self::chooseTopbarSearchSnippetSource($profileTexts, $terms), $query, 90, 220);
				if ($excerpt === '' && (int)($row['membership_active'] ?? 0) !== 1) {
					$excerpt = 'Membre en attente ou inactif.';
				}

				$results[] = array(
					'module' => 'team',
					'moduleLabel' => 'Team',
					'title' => $title,
					'subtitle' => implode(' - ', $subtitleParts),
					'excerpt' => $excerpt,
					'_searchFields' => ['title' => [$fullName, $scopedUsername], 'tags' => [$scopedEmail], 'summary' => $profileTexts],
					'relevance' => (int)($row['relevance'] ?? 0),
					'_searchDate' => (string)($row['membership_created_at'] ?? ''),
					'action' => array(
						'type' => 'user',
						'userId' => (int)($row['id'] ?? 0),
					),
				);
			}

			return self::rankTopbarSearchResults($results, $query);
		}

		protected function searchTopbarDocumentResults($query, array $terms, $limit = 12, array $viewerContext = array(), $documentType = null)
		{
			if ((int)$this->getId() <= 0 || count($terms) === 0) {
				return array();
			}

			$params = array(
				'organization_id' => (int)$this->getId(),
			);
			$isPvSearch = $documentType === \dbObject\Document::TYPE_PV;
			$params['document_type_pv'] = \dbObject\Document::TYPE_PV;

			$titleExpr = "LOWER(COALESCE(d.title, ''))";
			$descriptionExpr = "LOWER(COALESCE(d.description, ''))";
			$keywordsExpr = "LOWER(COALESCE(d.keywords, ''))";
			$contentExpr = "LOWER(COALESCE(d.content, ''))";
			$pvPointTitleExpr = $isPvSearch ? "LOWER(COALESCE(pv_search.point_titles, ''))" : "''";
			$pvPointContentExpr = $isPvSearch ? "LOWER(COALESCE(pv_search.point_contents, ''))" : "''";

			$titleScoreSql = self::buildTopbarSearchScoreSql($titleExpr, $terms, $params, 'document_title', array(
				'exact' => 100,
				'prefix' => 65,
				'like' => 34,
			));
			$descriptionScoreSql = self::buildTopbarSearchScoreSql($descriptionExpr, $terms, $params, 'document_description', array(
				'exact' => 30,
				'prefix' => 18,
				'like' => 10,
			));
			$keywordsScoreSql = self::buildTopbarSearchTagScoreSql($keywordsExpr, $terms, $params, 'document_keywords', array(
				'exact' => 100,
				'prefix' => 72,
				'like' => 24,
			));
			$contentScoreSql = self::buildTopbarSearchScoreSql($contentExpr, $terms, $params, 'document_content', array(
				'exact' => 18,
				'prefix' => 12,
				'like' => 6,
			));
			$pvPointTitleScoreSql = self::buildTopbarSearchScoreSql($pvPointTitleExpr, $terms, $params, 'document_pv_point_title', array(
				'exact' => 44,
				'prefix' => 28,
				'like' => 14,
			));
			$pvPointContentScoreSql = self::buildTopbarSearchScoreSql($pvPointContentExpr, $terms, $params, 'document_pv_point_content', array(
				'exact' => 30,
				'prefix' => 18,
				'like' => 9,
			));
			$preFilterSql = self::buildTopbarSearchAnyMatchSql(
				array($titleExpr, $descriptionExpr, $keywordsExpr, $contentExpr, $pvPointTitleExpr, $pvPointContentExpr),
				$terms,
				$params,
				'document_prefilter'
			);
			$limitSql = max(1, (int)$limit);

			$documentTypeSql = $isPvSearch
				? 'AND d.documenttype = :document_type_pv'
				: 'AND COALESCE(d.documenttype, \'\') <> :document_type_pv';
			$pvJoinSql = $isPvSearch
				? "LEFT JOIN (\n\t\t\t\t\tSELECT IDdocument, GROUP_CONCAT(COALESCE(title, '') SEPARATOR ' ') AS point_titles, GROUP_CONCAT(COALESCE(content, '') SEPARATOR ' ') AS point_contents\n\t\t\t\t\tFROM document_pv_point\n\t\t\t\t\tWHERE item_type = 'point' AND COALESCE(is_confidential, 0) = 0\n\t\t\t\t\tGROUP BY IDdocument\n\t\t\t\t) pv_search ON pv_search.IDdocument = d.id"
				: '';
			$pvSelectSql = $isPvSearch
				? 'pv_search.point_titles, pv_search.point_contents'
				: "'' AS point_titles, '' AS point_contents";

			$rows = self::fetchAll(
				"SELECT
					d.id,
					d.title,
					d.description,
					d.keywords,
					d.content,
					d.IDholon,
					d.datecreation,
					d.datemodification,
					(" . $titleScoreSql . " + " . $descriptionScoreSql . " + " . $keywordsScoreSql . " + " . $contentScoreSql . " + " . $pvPointTitleScoreSql . " + " . $pvPointContentScoreSql . ") AS relevance,
					" . $pvSelectSql . "
				FROM document d
				" . $pvJoinSql . "
				WHERE d.IDorganization = :organization_id
				  AND " . self::topbarSearchArchiveCondition('documents', !empty($viewerContext['archived'])) . "
				  " . $documentTypeSql . "
				  AND " . $preFilterSql . "
				HAVING relevance > 0
				ORDER BY relevance DESC, d.datemodification DESC, d.datecreation DESC, d.id DESC
				LIMIT " . $limitSql,
				$params
			);

			if ($rows === false) {
				return array();
			}

			$results = array();

			foreach ($rows as $row) {
				$document = new \dbObject\Document();
				if (!$document->load((int)($row['id'] ?? 0))) {
					continue;
				}

				if (!self::topbarSearchViewerCanViewDocument($document, $viewerContext, (int)$this->getId())) {
					continue;
				}

				$subtitle = $document->getOrganizationContextLabel();
				$snippetSource = self::chooseTopbarSearchSnippetSource(array_merge(
					$isPvSearch ? array((string)($row['point_titles'] ?? ''), (string)($row['point_contents'] ?? '')) : array(),
					array((string)($row['description'] ?? ''), (string)($row['keywords'] ?? ''), (string)($row['content'] ?? ''), (string)($row['title'] ?? ''))
				), $terms);
				$detailUrl = '/omo/api/documents/detail.php?id=' . (int)$document->getId() . '&oid=' . (int)$this->getId();
				if ((int)$document->get('IDholon') > 0) {
					$detailUrl .= '&cid=' . (int)$document->get('IDholon');
				}

				$results[] = array(
					'module' => $isPvSearch ? 'pv' : 'documents',
					'moduleLabel' => $isPvSearch ? 'PV' : 'Documents',
					'title' => trim((string)$document->get('title')) !== '' ? (string)$document->get('title') : ('Document #' . (int)$document->getId()),
					'subtitle' => $subtitle,
					'excerpt' => self::buildTopbarSearchSnippet($snippetSource, $query, 100, 220),
					'_searchFields' => ['title' => $row['title'], 'tags' => explode(',', (string)$row['keywords']), 'summary' => [$row['description'], $row['point_titles']], 'body' => [$row['content'], $row['point_contents']], 'context' => $subtitle],
					'relevance' => (int)($row['relevance'] ?? 0),
					'_searchDate' => (string)($row['datecreation'] ?? ''),
					'action' => array(
						'type' => 'document',
						'documentId' => (int)$document->getId(),
						'documentUrl' => $detailUrl,
					),
				);
			}

			return self::rankTopbarSearchResults($results, $query);
		}

		protected function searchTopbarDecisionResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			if ((int)$this->getId() <= 0 || count($terms) === 0) {
				return array();
			}

			$params = array(
				'organization_id' => (int)$this->getId(),
			);

			$processTitleExpr = "LOWER(COALESCE(search_rows.process_title, ''))";
			$processDescriptionExpr = "LOWER(COALESCE(search_rows.process_description, ''))";
			$groupTitleExpr = "LOWER(COALESCE(search_rows.group_titles, ''))";
			$groupDescriptionExpr = "LOWER(COALESCE(search_rows.group_descriptions, ''))";
			$proposalTitleExpr = "LOWER(COALESCE(search_rows.proposal_titles, ''))";
			$proposalDescriptionExpr = "LOWER(COALESCE(search_rows.proposal_descriptions, ''))";

			$processTitleScoreSql = self::buildTopbarSearchScoreSql($processTitleExpr, $terms, $params, 'decision_process_title', array(
				'exact' => 110,
				'prefix' => 72,
				'like' => 38,
			));
			$processDescriptionScoreSql = self::buildTopbarSearchScoreSql($processDescriptionExpr, $terms, $params, 'decision_process_description', array(
				'exact' => 34,
				'prefix' => 22,
				'like' => 12,
			));
			$groupTitleScoreSql = self::buildTopbarSearchScoreSql($groupTitleExpr, $terms, $params, 'decision_group_title', array(
				'exact' => 92,
				'prefix' => 58,
				'like' => 30,
			));
			$groupDescriptionScoreSql = self::buildTopbarSearchScoreSql($groupDescriptionExpr, $terms, $params, 'decision_group_description', array(
				'exact' => 42,
				'prefix' => 28,
				'like' => 16,
			));
			$proposalTitleScoreSql = self::buildTopbarSearchScoreSql($proposalTitleExpr, $terms, $params, 'decision_proposal_title', array(
				'exact' => 76,
				'prefix' => 48,
				'like' => 26,
			));
			$proposalDescriptionScoreSql = self::buildTopbarSearchScoreSql($proposalDescriptionExpr, $terms, $params, 'decision_proposal_description', array(
				'exact' => 28,
				'prefix' => 18,
				'like' => 10,
			));
			$preFilterSql = self::buildTopbarSearchAnyMatchSql(
				array(
					$processTitleExpr,
					$processDescriptionExpr,
					$groupTitleExpr,
					$groupDescriptionExpr,
					$proposalTitleExpr,
					$proposalDescriptionExpr,
				),
				$terms,
				$params,
				'decision_prefilter'
			);
			$limitSql = max(1, (int)$limit);

			$rows = self::fetchAll(
				"SELECT
					search_rows.*,
					(" . $processTitleScoreSql . " + " . $processDescriptionScoreSql . " + " . $groupTitleScoreSql . " + " . $groupDescriptionScoreSql . " + " . $proposalTitleScoreSql . " + " . $proposalDescriptionScoreSql . ") AS relevance
				FROM (
					SELECT
						dp.`id`,
						dp.`title` AS `process_title`,
						dp.`description` AS `process_description`,
						dp.`IDholon`,
						dp.`IDuser`,
						dp.`status`,
						dp.`evaluation_method`,
						dp.`created_at`,
						dp.`updated_at`,
						h.`name` AS `holon_name`,
						COALESCE(GROUP_CONCAT(DISTINCT NULLIF(dg.`title`, '') ORDER BY dg.`position` ASC, dg.`id` ASC SEPARATOR ' | '), '') AS `group_titles`,
						COALESCE(GROUP_CONCAT(DISTINCT NULLIF(dg.`description`, '') ORDER BY dg.`position` ASC, dg.`id` ASC SEPARATOR ' | '), '') AS `group_descriptions`,
						COALESCE(GROUP_CONCAT(DISTINCT NULLIF(proposal.`title`, '') ORDER BY proposal.`position` ASC, proposal.`id` ASC SEPARATOR ' | '), '') AS `proposal_titles`,
						COALESCE(GROUP_CONCAT(DISTINCT NULLIF(proposal.`description`, '') ORDER BY proposal.`position` ASC, proposal.`id` ASC SEPARATOR ' | '), '') AS `proposal_descriptions`
					FROM `decision_process` dp
					LEFT JOIN `holon` h
						ON h.`id` = dp.`IDholon`
					LEFT JOIN `decision_group` dg
						ON dg.`IDdecision_process` = dp.`id`
					   AND dg.`active` = 1
					LEFT JOIN `decision_proposal` proposal
						ON proposal.`IDdecision_process` = dp.`id`
					   AND proposal.`active` = 1
					WHERE dp.`IDorganization` = :organization_id
				  AND " . self::topbarSearchArchiveCondition('decision', !empty($viewerContext['archived'])) . "
					GROUP BY
						dp.`id`,
						dp.`title`,
						dp.`description`,
						dp.`IDholon`,
						dp.`IDuser`,
						dp.`status`,
						dp.`evaluation_method`,
						dp.`created_at`,
						dp.`updated_at`,
						h.`name`
				) search_rows
				WHERE " . $preFilterSql . "
				HAVING relevance > 0
				ORDER BY relevance DESC, search_rows.`updated_at` DESC, search_rows.`created_at` DESC, search_rows.`id` DESC
				LIMIT " . $limitSql,
				$params
			);

			if ($rows === false) {
				return array();
			}

			$results = array();

			foreach ($rows as $row) {
				$decision = new \dbObject\DecisionProcess();
				if (!$decision->load((int)($row['id'] ?? 0))) {
					continue;
				}

				$decision->syncLifecycleStatus();
				$decisionAccess = self::topbarSearchResolveDecisionAccess($decision, $viewerContext, (int)$this->getId());
				if ($decisionAccess === false) {
					continue;
				}

				$bestGroupTitle = '';
				$bestGroupDescription = '';
				$bestProposalTitle = '';
				$bestProposalDescription = '';
				$bestGroupScore = 0;

				foreach ($decision->getDecisionGroups(false) as $group) {
					if (!($group instanceof \dbObject\DecisionGroup) || (int)$group->get('active') !== 1) {
						continue;
					}

					$groupTitle = trim((string)$group->get('title'));
					$groupDescription = trim((string)$group->get('description'));
					$groupScore = self::getTopbarSearchTextScore($groupTitle, $terms, array(
						'exact' => 92,
						'prefix' => 58,
						'like' => 30,
					)) + self::getTopbarSearchTextScore($groupDescription, $terms, array(
						'exact' => 42,
						'prefix' => 28,
						'like' => 16,
					));

					$matchedProposalTitle = '';
					$matchedProposalDescription = '';
					foreach ($group->getProposals(true) as $proposal) {
						if (!($proposal instanceof \dbObject\DecisionProposal)) {
							continue;
						}

						$proposalTitle = trim((string)$proposal->get('title'));
						$proposalDescription = trim((string)$proposal->get('description'));
						$proposalScore = self::getTopbarSearchTextScore($proposalTitle, $terms, array(
							'exact' => 76,
							'prefix' => 48,
							'like' => 26,
						)) + self::getTopbarSearchTextScore($proposalDescription, $terms, array(
							'exact' => 28,
							'prefix' => 18,
							'like' => 10,
						));

						if ($proposalScore <= 0) {
							continue;
						}

						$groupScore += $proposalScore;
						if ($matchedProposalTitle === '') {
							$matchedProposalTitle = $proposalTitle;
							$matchedProposalDescription = $proposalDescription;
						}
					}

					if ($groupScore <= $bestGroupScore) {
						continue;
					}

					$bestGroupScore = $groupScore;
					$bestGroupTitle = $groupTitle;
					$bestGroupDescription = $groupDescription;
					$bestProposalTitle = $matchedProposalTitle;
					$bestProposalDescription = $matchedProposalDescription;
				}

				$processTitle = trim((string)($row['process_title'] ?? ''));
				$processDescription = trim((string)($row['process_description'] ?? ''));
				$holonName = trim((string)($row['holon_name'] ?? ''));
				$resultTitle = $processTitle !== '' ? $processTitle : ($bestGroupTitle !== '' ? $bestGroupTitle : ('Decision #' . (int)$decision->getId()));

				$subtitleParts = array();
				if ($holonName !== '') {
					$subtitleParts[] = $holonName;
				}
				if ($bestGroupTitle !== '' && $bestGroupTitle !== $resultTitle) {
					$subtitleParts[] = $bestGroupTitle;
				}
				$subtitle = implode(' | ', $subtitleParts);

				$snippetCandidates = array(
					$processDescription,
					$bestGroupDescription,
					$bestProposalDescription,
					$bestProposalTitle,
					$bestGroupTitle,
					$processTitle,
				);
				$snippetSource = '';
				$snippetScore = -1;
				foreach ($snippetCandidates as $candidate) {
					$candidate = trim((string)$candidate);
					if ($candidate === '') {
						continue;
					}

					$candidateScore = self::getTopbarSearchTextScore($candidate, $terms);
					if ($candidateScore <= $snippetScore) {
						continue;
					}

					$snippetScore = $candidateScore;
					$snippetSource = $candidate;
				}

				if ($snippetSource === '') {
					$snippetSource = trim((string)($row['group_descriptions'] ?? ''));
				}
				if ($snippetSource === '') {
					$snippetSource = trim((string)($row['proposal_descriptions'] ?? ''));
				}
				if ($snippetSource === '') {
					$snippetSource = trim((string)($row['group_titles'] ?? ''));
				}
				if ($snippetSource === '') {
					$snippetSource = trim((string)($row['proposal_titles'] ?? ''));
				}

				$results[] = array(
					'module' => 'decision',
					'moduleLabel' => self::uiMessage('copy.decisions'),
					'title' => $resultTitle,
					'subtitle' => $subtitle,
					'excerpt' => self::buildTopbarSearchSnippet($snippetSource, $query, 100, 220),
					'_searchFields' => ['title' => $row['process_title'], 'summary' => [$row['process_description'], $row['group_titles'], $row['proposal_titles']], 'body' => [$row['group_descriptions'], $row['proposal_descriptions']], 'context' => $row['holon_name']],
					'relevance' => (int)($row['relevance'] ?? 0),
					'_searchDate' => (string)($row['created_at'] ?? ''),
					'action' => array(
						'type' => 'decision',
						'decisionId' => (int)$decision->getId(),
						'holonId' => (int)$decision->get('IDholon'),
					),
				);
			}

			return self::rankTopbarSearchResults($results, $query);
		}

		protected function searchTopbarProjectResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			if ((int)$this->getId() <= 0 || count($terms) === 0) {
				return array();
			}

			$organizationId = (int)$this->getId();
			$params = array(
				'organization_id' => $organizationId,
				'project_kind' => \dbObject\Project::KIND_STANDARD,
			);
			$titleExpr = "LOWER(COALESCE(p.title, ''))";
			$descriptionExpr = "LOWER(COALESCE(p.description, ''))";
			$titleScoreSql = self::buildTopbarSearchScoreSql($titleExpr, $terms, $params, 'project_title', array(
				'exact' => 108,
				'prefix' => 68,
				'like' => 36,
			));
			$descriptionScoreSql = self::buildTopbarSearchScoreSql($descriptionExpr, $terms, $params, 'project_description', array(
				'exact' => 34,
				'prefix' => 22,
				'like' => 12,
			));
			$preFilterSql = self::buildTopbarSearchAnyMatchSql(array($titleExpr, $descriptionExpr), $terms, $params, 'project_prefilter');
			$rows = self::fetchAll(
				"SELECT
					p.id,
					p.title,
					p.description,
					p.status,
					p.priority,
					p.IDholon,
					p.created_at,
					(" . $titleScoreSql . " + " . $descriptionScoreSql . ") AS relevance
				FROM project p
				WHERE p.IDorganization = :organization_id
				  AND " . self::topbarSearchArchiveCondition('projects', !empty($viewerContext['archived'])) . "
				  AND p.project_kind = :project_kind
				  AND " . $preFilterSql . "
				HAVING relevance > 0
				ORDER BY relevance DESC, p.created_at DESC, p.id DESC
				LIMIT " . max(1, (int)$limit),
				$params
			);
			if ($rows === false) {
				return array();
			}

			$results = array();
			foreach ($rows as $row) {
				$project = new \dbObject\Project();
				if (!$project->load((int)$row['id']) || !$project->currentViewerCanAccessVisibility((int)($viewerContext['userId'] ?? 0))) {
					continue;
				}
				$holonId = (int)($row['IDholon'] ?? 0);
				$subtitleParts = array();
				if ($holonId > 0) {
					$holon = new \dbObject\Holon();
					if (!$holon->load($holonId) || !self::topbarSearchViewerCanViewHolon($holon, $viewerContext)) {
						continue;
					}
					$subtitleParts[] = trim((string)$holon->getDisplayName());
				}
				$status = \dbObject\Project::normalizeStatus($row['status'] ?? '');
				$subtitleParts[] = \dbObject\Project::getOrganizationStatusLabel($organizationId, $status);
				if ((int)($row['priority'] ?? 0) > 0) {
					$subtitleParts[] = 'P' . (int)$row['priority'];
				}

				$title = trim((string)($row['title'] ?? ''));
				$description = self::cleanTopbarSearchTextValue((string)($row['description'] ?? ''));
				$excerptSource = self::chooseTopbarSearchSnippetSource(array($description, $title), $terms);
				$results[] = array(
					'module' => 'projects',
					'moduleLabel' => 'Projets',
					'title' => $title !== '' ? $title : ('Projet #' . (int)($row['id'] ?? 0)),
					'subtitle' => implode(' | ', array_filter($subtitleParts)),
					'excerpt' => self::buildTopbarSearchSnippet($excerptSource, $query, 100, 220),
					'_searchFields' => ['title' => $title, 'summary' => $description],
					'relevance' => (int)($row['relevance'] ?? 0),
					'_searchDate' => (string)($row['created_at'] ?? ''),
					'action' => array(
						'type' => 'project',
						'projectId' => (int)($row['id'] ?? 0),
						'holonId' => $holonId,
					),
				);
			}

			return self::rankTopbarSearchResults($results, $query);
		}

		protected function searchTopbarProcessResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			if ((int)$this->getId() <= 0 || count($terms) === 0) {
				return array();
			}

			$params = array('organization_id' => (int)$this->getId());
			$titleExpr = "LOWER(COALESCE(p.title, ''))";
			$descriptionExpr = "LOWER(COALESCE(p.description, ''))";
			$titleScoreSql = self::buildTopbarSearchScoreSql($titleExpr, $terms, $params, 'process_title', array('exact' => 108, 'prefix' => 68, 'like' => 36));
			$descriptionScoreSql = self::buildTopbarSearchScoreSql($descriptionExpr, $terms, $params, 'process_description', array('exact' => 34, 'prefix' => 22, 'like' => 12));
			$preFilterSql = self::buildTopbarSearchAnyMatchSql(array($titleExpr, $descriptionExpr), $terms, $params, 'process_prefilter');
			$rows = self::fetchAll(
				"SELECT
					pr.id,
					p.title,
					p.description,
					p.IDholon,
					pr.created_at,
					(" . $titleScoreSql . " + " . $descriptionScoreSql . ") AS relevance
				FROM process pr
				INNER JOIN project p ON p.id = pr.IDproject_template_root AND p.IDorganization = pr.IDorganization
				WHERE pr.IDorganization = :organization_id
				  AND " . self::topbarSearchArchiveCondition('processus', !empty($viewerContext['archived'])) . "
				  AND " . $preFilterSql . "
				HAVING relevance > 0
				ORDER BY relevance DESC, pr.created_at DESC, pr.id DESC
				LIMIT " . max(1, (int)$limit),
				$params
			);
			if ($rows === false) {
				return array();
			}

			$results = array();
			foreach ($rows as $row) {
				$holonId = (int)($row['IDholon'] ?? 0);
				$subtitle = trim((string)$this->get('name'));
				if ($holonId > 0) {
					$holon = new \dbObject\Holon();
					if (!$holon->load($holonId) || !self::topbarSearchViewerCanViewHolon($holon, $viewerContext)) {
						continue;
					}
					$subtitle = trim((string)$holon->getDisplayName());
				}
				$title = trim((string)($row['title'] ?? ''));
				$description = self::cleanTopbarSearchTextValue((string)($row['description'] ?? ''));
				$results[] = array(
					'module' => 'processus',
					'moduleLabel' => 'Processus',
					'title' => $title !== '' ? $title : ('Processus #' . (int)$row['id']),
					'subtitle' => $subtitle,
					'excerpt' => self::buildTopbarSearchSnippet(self::chooseTopbarSearchSnippetSource(array($description, $title), $terms), $query, 100, 220),
					'_searchFields' => ['title' => $title, 'summary' => $description],
					'relevance' => (int)($row['relevance'] ?? 0),
					'_searchDate' => (string)($row['created_at'] ?? ''),
					'action' => array('type' => 'checklist', 'checklistId' => (int)$row['id'], 'holonId' => $holonId),
				);
			}

			return self::rankTopbarSearchResults($results, $query);
		}

		protected function searchTopbarRecurringTaskResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			if ((int)$this->getId() <= 0 || count($terms) === 0) {
				return array();
			}

			$params = array('organization_id' => (int)$this->getId());
			$titleExpr = "LOWER(COALESCE(rt.title, ''))";
			$descriptionExpr = "LOWER(COALESCE(rt.description, ''))";
			$titleScoreSql = self::buildTopbarSearchScoreSql($titleExpr, $terms, $params, 'activity_title', array('exact' => 108, 'prefix' => 68, 'like' => 36));
			$descriptionScoreSql = self::buildTopbarSearchScoreSql($descriptionExpr, $terms, $params, 'activity_description', array('exact' => 34, 'prefix' => 22, 'like' => 12));
			$preFilterSql = self::buildTopbarSearchAnyMatchSql(array($titleExpr, $descriptionExpr), $terms, $params, 'activity_prefilter');
			$rows = self::fetchAll(
				"SELECT
					rt.id,
					rt.title,
					rt.description,
					rt.IDholon,
					rt.created_at,
					(" . $titleScoreSql . " + " . $descriptionScoreSql . ") AS relevance
				FROM recurring_task rt
				WHERE rt.IDorganization = :organization_id
				  AND " . self::topbarSearchArchiveCondition('activities', !empty($viewerContext['archived'])) . "
				  AND " . $preFilterSql . "
				HAVING relevance > 0
				ORDER BY relevance DESC, rt.created_at DESC, rt.id DESC
				LIMIT " . max(1, (int)$limit),
				$params
			);
			if ($rows === false) {
				return array();
			}

			$results = array();
			foreach ($rows as $row) {
				$holonId = (int)($row['IDholon'] ?? 0);
				$subtitle = trim((string)$this->get('name'));
				if ($holonId > 0) {
					$holon = new \dbObject\Holon();
					if (!$holon->load($holonId) || !self::topbarSearchViewerCanViewHolon($holon, $viewerContext)) {
						continue;
					}
					$subtitle = trim((string)$holon->getDisplayName());
				}
				$title = trim((string)($row['title'] ?? ''));
				$description = self::cleanTopbarSearchTextValue((string)($row['description'] ?? ''));
				$results[] = array(
					'module' => 'activities',
					'moduleLabel' => self::uiMessage('copy.taches_recurrentes'),
					'title' => $title !== '' ? $title : (self::uiMessage('copy.tache_recurrente_id', ['id' => (int)$row['id']])),
					'subtitle' => $subtitle,
					'excerpt' => self::buildTopbarSearchSnippet(self::chooseTopbarSearchSnippetSource(array($description, $title), $terms), $query, 100, 220),
					'_searchFields' => ['title' => $title, 'summary' => $description],
					'relevance' => (int)($row['relevance'] ?? 0),
					'_searchDate' => (string)($row['created_at'] ?? ''),
					'action' => array('type' => 'activity', 'activityId' => (int)$row['id'], 'holonId' => $holonId),
				);
			}

			return self::rankTopbarSearchResults($results, $query);
		}

		protected function searchTopbarStatIndicatorResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			if ((int)$this->getId() <= 0 || count($terms) === 0) {
				return array();
			}

			$params = array('organization_id' => (int)$this->getId());
			$nameExpr = "LOWER(COALESCE(si.name, ''))";
			$descriptionExpr = "LOWER(COALESCE(si.description, ''))";
			$sourceExpr = "LOWER(COALESCE(si.source_url, ''))";
			$nameScoreSql = self::buildTopbarSearchScoreSql($nameExpr, $terms, $params, 'stats_name', array('exact' => 108, 'prefix' => 68, 'like' => 36));
			$descriptionScoreSql = self::buildTopbarSearchScoreSql($descriptionExpr, $terms, $params, 'stats_description', array('exact' => 34, 'prefix' => 22, 'like' => 12));
			$sourceScoreSql = self::buildTopbarSearchScoreSql($sourceExpr, $terms, $params, 'stats_source', array('exact' => 20, 'prefix' => 12, 'like' => 6));
			$preFilterSql = self::buildTopbarSearchAnyMatchSql(array($nameExpr, $descriptionExpr, $sourceExpr), $terms, $params, 'stats_prefilter');
			$rows = self::fetchAll(
				"SELECT
					si.id,
					si.name,
					si.description,
					si.source_url,
					si.measurement_frequency,
					si.IDholon,
					si.created_at,
					(" . $nameScoreSql . " + " . $descriptionScoreSql . " + " . $sourceScoreSql . ") AS relevance
				FROM stat_indicator si
				WHERE si.IDorganization = :organization_id
				  AND " . self::topbarSearchArchiveCondition('stats', !empty($viewerContext['archived'])) . "
				  AND " . $preFilterSql . "
				HAVING relevance > 0
				ORDER BY relevance DESC, si.created_at DESC, si.id DESC
				LIMIT " . max(1, (int)$limit),
				$params
			);
			if ($rows === false) {
				return array();
			}

			$results = array();
			foreach ($rows as $row) {
				$holonId = (int)($row['IDholon'] ?? 0);
				$subtitleParts = array();
				if ($holonId > 0) {
					$holon = new \dbObject\Holon();
					if (!$holon->load($holonId) || !self::topbarSearchViewerCanViewHolon($holon, $viewerContext)) {
						continue;
					}
					$subtitleParts[] = trim((string)$holon->getDisplayName());
				}
				$frequency = trim((string)($row['measurement_frequency'] ?? ''));

				$name = trim((string)($row['name'] ?? ''));
				$description = self::cleanTopbarSearchTextValue((string)($row['description'] ?? ''));
				$sourceUrl = trim((string)($row['source_url'] ?? ''));
				$excerptSource = self::chooseTopbarSearchSnippetSource(array($description, $sourceUrl, $name), $terms);
				$results[] = array(
					'module' => 'stats',
					'moduleLabel' => 'Indicateurs',
					'title' => $name !== '' ? $name : ('Indicateur #' . (int)($row['id'] ?? 0)),
					'subtitle' => implode(' | ', array_filter($subtitleParts)),
					'excerpt' => self::buildTopbarSearchSnippet($excerptSource, $query, 100, 220),
					'_searchFields' => ['title' => $name, 'summary' => $description, 'context' => $sourceUrl],
					'relevance' => (int)($row['relevance'] ?? 0),
					'_searchDate' => (string)($row['created_at'] ?? ''),
					'action' => array(
						'type' => 'stat_indicator',
						'indicatorId' => (int)($row['id'] ?? 0),
						'holonId' => $holonId,
						'measurementFrequency' => $frequency,
					),
				);
			}

			return self::rankTopbarSearchResults($results, $query);
		}

		protected function searchTopbarCalendarResults($query, array $terms, $limit = 12, array $viewerContext = array())
		{
			if ((int)$this->getId() <= 0 || count($terms) === 0) {
				return array();
			}

			$params = array(
				'organization_id' => (int)$this->getId(),
				'cancelled_status' => \dbObject\Event::STATUS_CANCELLED,
			);

			$titleExpr = "LOWER(COALESCE(search_rows.title, ''))";
			$descriptionExpr = "LOWER(COALESCE(search_rows.description, ''))";
			$holonExpr = "LOWER(COALESCE(search_rows.holon_name, ''))";
			$statusExpr = "LOWER(COALESCE(search_rows.status, ''))";

			$titleScoreSql = self::buildTopbarSearchScoreSql($titleExpr, $terms, $params, 'calendar_title', array(
				'exact' => 108,
				'prefix' => 68,
				'like' => 36,
			));
			$descriptionScoreSql = self::buildTopbarSearchScoreSql($descriptionExpr, $terms, $params, 'calendar_description', array(
				'exact' => 34,
				'prefix' => 22,
				'like' => 12,
			));
			$holonScoreSql = self::buildTopbarSearchScoreSql($holonExpr, $terms, $params, 'calendar_holon', array(
				'exact' => 46,
				'prefix' => 30,
				'like' => 16,
			));
			$statusScoreSql = self::buildTopbarSearchScoreSql($statusExpr, $terms, $params, 'calendar_status', array(
				'exact' => 16,
				'prefix' => 10,
				'like' => 6,
			));
			$preFilterSql = self::buildTopbarSearchAnyMatchSql(
				array($titleExpr, $descriptionExpr, $holonExpr, $statusExpr),
				$terms,
				$params,
				'calendar_prefilter'
			);
			$limitSql = max(1, (int)$limit);

			$rows = self::fetchAll(
				"SELECT
					search_rows.*,
					(" . $titleScoreSql . " + " . $descriptionScoreSql . " + " . $holonScoreSql . " + " . $statusScoreSql . ") AS relevance
				FROM (
					SELECT
						e.`id`,
						e.`title`,
						e.`description`,
						e.`IDholon`,
						e.`IDuser`,
						e.`status`,
						e.`start_at`,
						e.`end_at`,
						e.`updated_at`,
						h.`name` AS `holon_name`
					FROM `event` e
					LEFT JOIN `holon` h
						ON h.`id` = e.`IDholon`
					WHERE e.`IDorganization` = :organization_id
					  AND " . self::topbarSearchArchiveCondition('calendar', !empty($viewerContext['archived'])) . "
					  AND e.`status` <> :cancelled_status
				) search_rows
				WHERE " . $preFilterSql . "
				HAVING relevance > 0
				ORDER BY relevance DESC, search_rows.`start_at` ASC, search_rows.`updated_at` DESC, search_rows.`id` DESC
				LIMIT " . $limitSql,
				$params
			);

			if ($rows === false) {
				return array();
			}

			$results = array();

			foreach ($rows as $row) {
				$event = new \dbObject\Event();
				if (!$event->load((int)($row['id'] ?? 0))) {
					continue;
				}

				if (!self::topbarSearchViewerCanViewEvent($event, $viewerContext, (int)$this->getId())) {
					continue;
				}

				$eventTitle = trim((string)$event->get('title'));
				$holonName = trim((string)($row['holon_name'] ?? ''));
				$subtitleParts = array();
				if ($holonName !== '') {
					$subtitleParts[] = $holonName;
				} else {
					$subtitleParts[] = trim((string)$this->get('name'));
				}

				$startAt = $event->get('start_at');
				$endAt = $event->get('end_at');
				if ($startAt instanceof \DateTimeInterface && $endAt instanceof \DateTimeInterface) {
					if ((int)$event->get('is_all_day') === 1) {
						$subtitleParts[] = $startAt->format('d.m.Y');
					} elseif ($startAt->format('Y-m-d') === $endAt->format('Y-m-d')) {
						$subtitleParts[] = $startAt->format('d.m.Y H:i') . ' - ' . $endAt->format('H:i');
					} else {
						$subtitleParts[] = $startAt->format('d.m.Y H:i') . ' -> ' . $endAt->format('d.m.Y H:i');
					}
				}

				$snippetSource = self::chooseTopbarSearchSnippetSource(array(
					(string)$event->get('description'),
					$holonName,
					(string)$event->get('status'),
					$eventTitle,
				), $terms);

				$results[] = array(
					'module' => 'calendar',
					'moduleLabel' => 'Calendrier',
					'title' => $eventTitle !== '' ? $eventTitle : (self::uiMessage('copy.evenement_value', ['value' => (int)$event->getId()])),
					'subtitle' => implode(' | ', array_values(array_filter($subtitleParts, function ($part) {
						return trim((string)$part) !== '';
					}))),
					'excerpt' => self::buildTopbarSearchSnippet($snippetSource, $query, 100, 220),
					'_searchFields' => ['title' => $eventTitle, 'summary' => $event->get('description'), 'context' => $holonName],
					'relevance' => (int)($row['relevance'] ?? 0),
					'_searchDate' => (string)($row['start_at'] ?? ''),
					'action' => array(
						'type' => 'calendar_event',
						'eventId' => (int)$event->getId(),
						'holonId' => (int)$event->get('IDholon'),
					),
				);
			}

			return self::rankTopbarSearchResults($results, $query);
		}

		public function searchTopbarResults($query, array $scopes = array(), array $options = array())
		{
			$query = trim((string)$query);
			$requestedUserId = isset($options['viewerContext']['userId']) && is_numeric($options['viewerContext']['userId'])
				? (int)$options['viewerContext']['userId']
				: null;
			$scopeAppHashes = array(
				'structure' => 'structure',
				'team' => 'team',
				'calendar' => 'calendar',
				'rules' => 'policy',
				'documents' => 'documents',
				'pv' => 'documents',
				'decision' => 'decision',
				'projects' => 'projects',
				'stats' => 'stats',
				'processus' => 'processus',
				'activities' => 'activities',
			);
			$enabledScopes = array();
			foreach ($scopeAppHashes as $scopeId => $hash) {
				if ($this->isApplicationEnabled($hash, $requestedUserId)) {
					$enabledScopes[$scopeId] = $scopeId;
				}
			}
			$enabledScopes['faq'] = 'faq';
			$enabledScopes['tutorials'] = 'tutorials';
			$normalizedScopes = array();

			foreach ($scopes as $scope) {
				$scope = trim((string)$scope);
				if ($scope === '__structure__') {
					$scope = 'structure';
				}

				if (isset($enabledScopes[$scope])) {
					$normalizedScopes[$scope] = $scope;
				}
			}

			if (count($normalizedScopes) === 0) {
				$normalizedScopes = $enabledScopes;
			}

			$viewerContext = self::normalizeTopbarSearchViewerContext(array(
				'viewerContext' => isset($options['viewerContext']) && is_array($options['viewerContext'])
					? $options['viewerContext']
					: array(),
				'organizationId' => (int)$this->getId(),
			));

			$viewerContext['archived'] = !empty($options['archived']) || !empty($options['viewerContext']['archived']);
			if ($viewerContext['archived'] && ($viewerContext['type'] ?? '') !== 'user') {
				return ['results' => [], 'counts' => array_fill_keys($enabledScopes, 0)];
			}

			$terms = self::buildTopbarSearchTerms($query);
			$limit = isset($options['limit']) ? max(1, (int)$options['limit']) : 30;
			$perScopeLimit = isset($options['perScopeLimit']) ? max(1, (int)$options['perScopeLimit']) : 12;
			$expandedPerScopeLimit = $perScopeLimit * 8;
			$dateRange = self::normalizeTopbarSearchDateRange(is_array($options['dateRange'] ?? null) ? $options['dateRange'] : array());
			$canSearchPeople = array_key_exists('canSearchPeople', $options)
				? (bool)$options['canSearchPeople']
				: self::topbarSearchViewerCanSearchPeople($viewerContext, (int)$this->getId());

			$counts = array(
				'structure' => 0,
				'team' => 0,
				'calendar' => 0,
				'rules' => 0,
				'documents' => 0,
				'pv' => 0,
				'decision' => 0,
				'faq' => 0,
				'tutorials' => 0,
				'projects' => 0,
				'stats' => 0,
				'processus' => 0,
				'activities' => 0,
			);
			$results = array();

			if (
				$query !== ''
				&& count($terms) > 0
				&& self::topbarSearchViewerHasOrganizationAccess($viewerContext, (int)$this->getId())
			) {
				if (isset($normalizedScopes['structure'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarStructureResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['structure'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if ($canSearchPeople && isset($normalizedScopes['team'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarTeamResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['team'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['calendar'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarCalendarResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['calendar'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['rules'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarRuleResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['rules'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['documents'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarDocumentResults($query, $terms, $expandedPerScopeLimit, $viewerContext, 'non_pv'), $dateRange, $perScopeLimit);
					$counts['documents'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['pv'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarDocumentResults($query, $terms, $expandedPerScopeLimit, $viewerContext, \dbObject\Document::TYPE_PV), $dateRange, $perScopeLimit);
					$counts['pv'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['decision'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarDecisionResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['decision'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['faq'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarFaqResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['faq'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['tutorials'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarTutorialResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['tutorials'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['projects'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarProjectResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['projects'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['stats'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarStatIndicatorResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['stats'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['processus'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarProcessResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['processus'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}

				if (isset($normalizedScopes['activities'])) {
					$scopeResults = self::filterTopbarSearchResultsByDateRange($this->searchTopbarRecurringTaskResults($query, $terms, $expandedPerScopeLimit, $viewerContext), $dateRange, $perScopeLimit);
					$counts['activities'] = count($scopeResults);
					$results = array_merge($results, $scopeResults);
				}
			}


			usort($results, function ($left, $right) {
				$leftScore = (int)($left['relevance'] ?? 0);
				$rightScore = (int)($right['relevance'] ?? 0);
				if ($leftScore !== $rightScore) {
					return $rightScore <=> $leftScore;
				}


				return strcmp((string)($left['title'] ?? ''), (string)($right['title'] ?? ''));
			});

			// Module filters need the complete per-scope selection, including lower-ranked modules.
			if (empty($options['retainAllScopes']) && count($results) > $limit) {
				$results = array_slice($results, 0, $limit);
			}
			$counts = array_fill_keys(array_keys($counts), 0);
			foreach ($results as $result) {
				$counts[$result['module']]++;
			}

			return array(
				'query' => $query,
				'scopes' => array_values($normalizedScopes),
				'counts' => $counts,
				'total' => count($results),
				'results' => $results,
			);
		}

	}

?>

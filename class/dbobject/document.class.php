<?php
	namespace dbObject;

	class document extends DbObject
	{
        protected static function uiMessageSourceLang(): array
        {
            return [
                'history_archive_failed' => ['text' => 'Impossible d’archiver cette version. Le fichier actuel a été conservé.', 'context' => 'Document version snapshot failure.'],
                'history_unavailable' => ['text' => 'L’historisation est désactivée ou indisponible pour ce document.', 'context' => 'Document snapshot unavailable.'],
                'document_introuvable' => ['text' => 'Document introuvable.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_modifier_la_visibilite_du_document' => ['text' => 'Impossible de modifier la visibilité du document.', 'context' => 'Validation or action feedback for document.'],
                'acces_refuse' => ['text' => 'Accès refusé.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_mettre_a_jour_la_visibilite_du_document' => ['text' => 'Impossible de mettre à jour la visibilité du document.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_mettre_a_jour_la_portee_d_edition_du_document' => ['text' => 'Impossible de mettre à jour la portée d’édition du document.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_charger_les_documents_a_verifier' => ['text' => 'Impossible de charger les documents à vérifier.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_verifier_la_portee_des_documents' => ['text' => 'Impossible de vérifier la portée des documents.', 'context' => 'Validation or action feedback for document.'],
                'selection_invalide' => ['text' => 'Sélection invalide.', 'context' => 'Validation or action feedback for document.'],
                'seuls_les_memos_peuvent_etre_fusionnes' => ['text' => 'Seuls les Mémos peuvent être fusionnés.', 'context' => 'Validation or action feedback for document.'],
                'le_titre_est_obligatoire' => ['text' => 'Le titre est obligatoire.', 'context' => 'Validation or action feedback for document.'],
                'un_ou_plusieurs_documents_source_ne_peuvent_pas_etre_supprimes' => ['text' => 'Un ou plusieurs documents source ne peuvent pas être supprimés.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_finaliser_la_fusion_des_documents' => ['text' => 'Impossible de finaliser la fusion des documents.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_devenir_editeur_du_pv' => ['text' => 'Impossible de devenir éditeur du PV.', 'context' => 'Validation or action feedback for document.'],
                'le_pv_est_deja_attribue_a_une_autre_personne' => ['text' => 'Le PV est déjà attribué à une autre personne.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_passer_la_main_pour_ce_pv' => ['text' => 'Impossible de passer la main pour ce PV.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_remplacer_l_editeur_du_pv' => ['text' => 'Impossible de remplacer l’éditeur du PV.', 'context' => 'Validation or action feedback for document.'],
                'participant_introuvable' => ['text' => 'Participant introuvable.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_conserver_les_participants_de_la_reunion' => ['text' => 'Impossible de conserver les participants de la réunion.', 'context' => 'Validation or action feedback for document.'],
                'document_pv_introuvable' => ['text' => 'Document PV introuvable.', 'context' => 'Validation or action feedback for document.'],
                'base_de_donnees_indisponible' => ['text' => 'Base de données indisponible.', 'context' => 'Validation or action feedback for document.'],
                'le_dossier_nextcloud_est_indisponible' => ['text' => 'Le dossier NextCloud est indisponible.', 'context' => 'Validation or action feedback for document.'],
                'chemin_nextcloud_invalide' => ['text' => 'Chemin NextCloud invalide.', 'context' => 'Validation or action feedback for document.'],
                'le_stockage_de_dossiers_distants_est_indisponible' => ['text' => 'Le stockage de dossiers distants est indisponible.', 'context' => 'Validation or action feedback for document.'],
                'chemin_kdrive_invalide' => ['text' => 'Chemin kDrive invalide.', 'context' => 'Validation or action feedback for document.'],
                'chemin_distant_invalide' => ['text' => 'Chemin distant invalide.', 'context' => 'Invalid path for a root-relative WebDAV folder.'],
                'dossier_distant_introuvable' => ['text' => 'Le dossier distant est introuvable.', 'context' => 'Missing root-relative WebDAV folder.'],
                'organisation_invalide' => ['text' => 'Organisation invalide.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_mettre_a_jour_un_document_apres_suppression_de_son_fichier' => ['text' => 'Impossible de mettre à jour un document après suppression de son fichier.', 'context' => 'Validation or action feedback for document.'],
                'modele_de_pv_invalide_pour_les_applications_de_reunion' => ['text' => 'Modèle de PV invalide pour les applications de réunion.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_copier_une_application_du_modele_de_pv' => ['text' => 'Impossible de copier une application du modèle de PV.', 'context' => 'Validation or action feedback for document.'],
                'modele_de_pv_invalide_ou_inaccessible' => ['text' => 'Modèle de PV invalide ou inaccessible.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_copier_un_element_du_modele' => ['text' => 'Impossible de copier un élément du modèle.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_verrouiller_ce_document_pour_l_edition' => ['text' => 'Impossible de verrouiller ce document pour l’édition.', 'context' => 'Validation or action feedback for document.'],
                'verrou_d_edition_actif' => ['text' => 'Verrou d’édition actif.', 'context' => 'Validation or action feedback for document.'],
                'verrou_introuvable' => ['text' => 'Verrou introuvable.', 'context' => 'Validation or action feedback for document.'],
                'aucun_verrou_a_liberer' => ['text' => 'Aucun verrou a libérer.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_liberer_le_verrou_d_edition' => ['text' => 'Impossible de libérer le verrou d’édition.', 'context' => 'Validation or action feedback for document.'],
                'verrou_d_edition_libere' => ['text' => 'Verrou d’édition libéré.', 'context' => 'Validation or action feedback for document.'],
                'dossier_parent_introuvable' => ['text' => 'Dossier parent introuvable.', 'context' => 'Validation or action feedback for document.'],
                'le_dossier_cible_est_invalide' => ['text' => 'Le dossier cible est invalide.', 'context' => 'Validation or action feedback for document.'],
                'organisation_introuvable' => ['text' => 'Organisation introuvable.', 'context' => 'Validation or action feedback for document.'],
                'contexte_de_visibilite_du_document_invalide' => ['text' => 'Contexte de visibilité du document invalide.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_creer_la_visibilite_du_document' => ['text' => 'Impossible de créer la visibilité du document.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_creer_la_portee_d_edition_du_document' => ['text' => 'Impossible de créer la portée d’édition du document.', 'context' => 'Validation or action feedback for document.'],
                'utilisateur_invalide' => ['text' => 'Utilisateur invalide.', 'context' => 'Validation or action feedback for document.'],
                'l_url_externe_est_obligatoire' => ['text' => 'L’URL externe est obligatoire.', 'context' => 'Validation or action feedback for document.'],
                'un_fichier_est_obligatoire_pour_ce_type_de_document' => ['text' => 'Un fichier est obligatoire pour ce type de document.', 'context' => 'Validation or action feedback for document.'],
                'le_chemin_du_dossier_nextcloud_est_obligatoire_et_ne_peut_pas_contenir_de_remontee_de_doss' => ['text' => 'Le chemin du dossier distant est obligatoire et ne peut pas contenir de remontée de dossier.', 'context' => 'Validation or action feedback for document.'],
                'le_format_pv_n_est_pas_active_pour_cette_organisation' => ['text' => 'Le format PV n’est pas active pour cette organisation.', 'context' => 'Validation or action feedback for document.'],
                'evenement_associe_introuvable' => ['text' => 'Événement associé introuvable.', 'context' => 'Validation or action feedback for document.'],
                'le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation' => ['text' => 'Le stockage de documents n’est pas configuré pour cette organisation.', 'context' => 'Validation or action feedback for document.'],
                'un_stockage_de_documents_doit_etre_configure_avant_collabora' => ['text' => 'Un stockage de documents doit être configuré avant Collabora.', 'context' => 'Validation or action feedback for document.'],
                'le_serveur_collabora_n_est_pas_configure_pour_cette_organisation' => ['text' => 'Le serveur Collabora n’est pas configuré pour cette organisation.', 'context' => 'Validation or action feedback for document.'],
                'le_serveur_spacedeck_n_est_pas_configure_pour_cette_organisation' => ['text' => 'Le serveur SpaceDeck n’est pas configuré pour cette organisation.', 'context' => 'Validation or action feedback for document.'],
                'le_serveur_etherpad_ou_son_domaine_de_session_n_est_pas_configure_pour_cette_organisation' => ['text' => 'Le serveur Etherpad ou son domaine de session n’est pas configuré pour cette organisation.', 'context' => 'Validation or action feedback for document.'],
                'le_serveur_ethercalc_n_est_pas_configure' => ['text' => 'Le serveur EtherCalc n’est pas configuré.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_creer_le_fichier_collabora' => ['text' => 'Impossible de créer le fichier Collabora.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_creer_le_tableau_blanc_spacedeck' => ['text' => 'Impossible de créer le tableau blanc SpaceDeck.', 'context' => 'Validation or action feedback for document.'],
                'modele_de_pv_introuvable' => ['text' => 'Modèle de PV introuvable.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_copier_le_modele_de_pv' => ['text' => 'Impossible de copier le modèle de PV.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_creer_le_pad_etherpad' => ['text' => 'Impossible de créer le pad Etherpad.', 'context' => 'Validation or action feedback for document.'],
                'impossible_d_enregistrer_le_pad_etherpad' => ['text' => 'Impossible d’enregistrer le pad Etherpad.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_creer_le_tableur_ethercalc' => ['text' => 'Impossible de créer le tableur EtherCalc.', 'context' => 'Validation or action feedback for document.'],
                'impossible_d_enregistrer_le_tableur_ethercalc' => ['text' => 'Impossible d’enregistrer le tableur EtherCalc.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_creer_ce_document' => ['text' => 'Impossible de créer ce document.', 'context' => 'Validation or action feedback for document.'],
                'document_de_reference_indisponible' => ['text' => 'Document de référence indisponible.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_preparer_le_fichier_de_la_reunion' => ['text' => 'Impossible de préparer le fichier de la réunion.', 'context' => 'Validation or action feedback for document.'],
                'structure_du_pv_de_reference_invalide' => ['text' => 'Structure du PV de référence invalide.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_conserver_le_nom_automatique_du_document' => ['text' => 'Impossible de conserver le nom automatique du document.', 'context' => 'Validation or action feedback for document.'],
                'modele_de_document_invalide_ou_inaccessible' => ['text' => 'Modèle de document invalide ou inaccessible.', 'context' => 'Validation or action feedback for document.'],
                'la_structure_du_dossier_modele_est_invalide' => ['text' => 'La structure du dossier modèle est invalide.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_recuperer_le_fichier_du_modele' => ['text' => 'Impossible de récupérer le fichier du modèle.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_preparer_le_fichier_du_modele' => ['text' => 'Impossible de préparer le fichier du modèle.', 'context' => 'Validation or action feedback for document.'],
                'ce_type_de_document_ne_peut_pas_etre_utilise_comme_modele' => ['text' => 'Ce type de document ne peut pas être utilisé comme modèle.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_copier_le_contenu_du_dossier_modele' => ['text' => 'Impossible de copier le contenu du dossier modèle.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_copier_le_contenu_du_modele' => ['text' => 'Impossible de copier le contenu du modèle.', 'context' => 'Validation or action feedback for document.'],
                'aucun_fichier_n_est_actuellement_associe_a_ce_document' => ['text' => 'Aucun fichier n’est actuellement associé à ce document.', 'context' => 'Validation or action feedback for document.'],
                'les_fichiers_sans_contexte_ne_peuvent_pas_etre_modifies_depuis_cet_editeur' => ['text' => 'Les fichiers sans contexte ne peuvent pas être modifiés depuis cet éditeur.', 'context' => 'Validation or action feedback for document.'],
                'l_etape_du_pv_a_change_rechargez_le_document_avant_de_continuer' => ['text' => 'L’étape du PV a changé. Rechargez le document avant de continuer.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_mettre_a_jour_ce_document' => ['text' => 'Impossible de mettre à jour ce document.', 'context' => 'Validation or action feedback for document.'],
                'destination_invalide' => ['text' => 'Destination invalide.', 'context' => 'Validation or action feedback for document.'],
                'acces_refuse_pour_cette_destination' => ['text' => 'Accès refusé pour cette destination.', 'context' => 'Validation or action feedback for document.'],
                'le_document_est_deja_dans_cette_destination' => ['text' => 'Le document est déjà dans cette destination.', 'context' => 'Validation or action feedback for document.'],
                'impossible_de_deplacer_ce_document' => ['text' => 'Impossible de déplacer ce document.', 'context' => 'Validation or action feedback for document.'],
                'la_visibilite_role_demande_un_document_lie_a_un_role' => ['text' => 'La visibilité rôle demande un document lié à un rôle.', 'context' => 'Validation or action feedback for document.'],
                'la_visibilite_cercle_demande_un_document_place_dans_un_cercle_ou_dans_un_role_de_cercle' => ['text' => 'La visibilité cercle demande un document placé dans un cercle ou dans un rôle de cercle.', 'context' => 'Validation or action feedback for document.'],
                'contexte_de_visibilite_invalide' => ['text' => 'Contexte de visibilité invalide.', 'context' => 'Validation or action feedback for document.'],
                'contexte_d_edition_invalide' => ['text' => 'Contexte d’édition invalide.', 'context' => 'Validation or action feedback for document.'],

                'copy.preparation' => ['text' => 'Préparation', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.reunion' => ['text' => 'Réunion', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.memo' => ['text' => 'Mémo', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.telechargement' => ['text' => 'Téléchargement', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.le_dossier_nextcloud_est_introuvable_ou_a_quitte_le_dossier_configure' => ['text' => 'Le dossier NextCloud est introuvable ou a quitte le dossier configuré.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.texte_importe_depuis_sourcetitle' => ['text' => 'Texte importé depuis : {sourceTitle}', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.ouvrir_dans_une_nouvelle_fenetre' => ['text' => 'Ouvrir dans une nouvelle fenêtre', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.evenement_eventid' => ['text' => 'Événement #{eventId}', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.etat_des_sous_projets_value' => ['text' => 'État des sous-projets: {value}', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.ouvrir_le_projet_dans_une_nouvelle_fenetre' => ['text' => 'Ouvrir le projet dans une nouvelle fenêtre', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.taches_recurrentes' => ['text' => 'Tâches récurrentes', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.aucune_url_n_est_encore_definie_pour_ce_document' => ['text' => 'Aucune URL n’est encore définie pour ce document.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.ce_document_ouvre_un_site_externe_dans_une_nouvelle_fenetre' => ['text' => 'Ce document ouvre un site externe dans une nouvelle fenêtre.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.site_externe_affiche_dans_omo' => ['text' => 'Site externe affiche dans OMO.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.si_le_site_refuse_l_affichage_en_iframe_utilisez_le_bouton_pour_l_ouvr' => ['text' => 'Si le site refuse l’affichage en iframe, utilisez le bouton pour l’ouvrir directement.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.aucun_pad_etherpad_n_est_associe_a_ce_document' => ['text' => 'Aucun pad Etherpad n’est associé à ce document.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.le_serveur_etherpad_n_est_pas_disponible' => ['text' => 'Le serveur Etherpad n’est pas disponible.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.aucun_tableur_collaboratif_n_est_associe_a_ce_document' => ['text' => 'Aucun tableur collaboratif n’est associé à ce document.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.tableur_collaboratif_a_consulter_dans_omo' => ['text' => 'Tableur collaboratif à consulter dans OMO.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.aucun_fichier_n_est_actuellement_televerse_pour_ce_document' => ['text' => 'Aucun fichier n’est actuellement televerse pour ce document.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.telecharger_le_fichier' => ['text' => 'Télécharger le fichier', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.reference_circulaire_detectee' => ['text' => 'Référence circulaire détectée.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.ce_type_de_document_ne_peut_pas_etre_integre_ici' => ['text' => 'Ce type de document ne peut pas être intégré ici.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.le_tableau_blanc_collaboratif_n_est_pas_disponible' => ['text' => 'Le tableau blanc collaboratif n’est pas disponible.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.tableau_blanc_collaboratif_a_consulter_dans_omo' => ['text' => 'Tableau blanc collaboratif à consulter dans OMO.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.la_structure_pv_n_est_pas_encore_disponible_dans_cette_base' => ['text' => 'La structure PV n’est pas encore disponible dans cette base.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.reel_totalactualminutes_min' => ['text' => 'Réel {totalActualMinutes} min', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.aucun_point_a_l_ordre_du_jour_pour_ce_pv' => ['text' => 'Aucun point à l’ordre du jour pour ce PV.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.ce_document_est_deja_en_cours_d_edition_dans_votre_session' => ['text' => 'Ce document est déjà en cours d’édition dans votre session.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.ce_document_est_deja_en_cours_d_edition' => ['text' => 'Ce document est déjà en cours d’édition.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.reessayez_dans_quelques_minutes' => ['text' => ' Réessayez dans quelques minutes.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.impossible_de_conserver_le_fichier_de_reference' => ['text' => 'Impossible de conserver le fichier de référence.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.impossible_de_conserver_le_pad_de_reference' => ['text' => 'Impossible de conserver le pad de référence.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.impossible_de_conserver_le_tableur_de_reference' => ['text' => 'Impossible de conserver le tableur de référence.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.document_deplace' => ['text' => 'Document déplacé.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.document_deplace_la_visibilite_a_ete_adaptee' => ['text' => 'Document déplacé. La visibilité a été adaptée.', 'context' => 'Interface text in class/dbobject/document.class.php'],
                'copy.la_visibilite_cercle_demande_un_document_lie_a_un_cercle_ou_a_un_role' => ['text' => 'La visibilité cercle demande un document lié à un cercle ou à un rôle.', 'context' => 'Interface text in class/dbobject/document.class.php'],

                'option.relecture' => ['text' => 'Relecture', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.valide' => ['text' => 'Valide', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.lien_externe' => ['text' => 'Lien externe', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.dossier' => ['text' => 'Dossier', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.dossier_nextcloud' => ['text' => 'Dossier distant', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.pv' => ['text' => 'PV', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.pad_cooperatif' => ['text' => 'Pad coopératif', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.tableur_collaboratif' => ['text' => 'Tableur collaboratif', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.document_cooperatif' => ['text' => 'Document Coopératif', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.classeur_collaboratif' => ['text' => 'Classeur collaboratif', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.presentation_collaborative' => ['text' => 'Présentation collaborative', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.dessin_collaboratif' => ['text' => 'Dessin collaboratif', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.tableau_blanc_collaboratif' => ['text' => 'Tableau blanc collaboratif', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
        ];
        }

		public const TYPE_HTML = 'html';
		public const TYPE_EXTERNAL_LINK = 'external_link';
		public const TYPE_UPLOADED_FILE = 'uploaded_file';
		public const TYPE_FOLDER = 'folder';
		public const TYPE_NEXTCLOUD_FOLDER = 'nextcloud_folder';
		public const TYPE_PV = 'pv';
		public const TYPE_ETHERPAD = 'etherpad';
		public const TYPE_ETHERCALC = 'ethercalc';
		public const TYPE_COLLABORA_DOCUMENT = 'collabora_document';
		public const TYPE_COLLABORA_SPREADSHEET = 'collabora_spreadsheet';
		public const TYPE_COLLABORA_PRESENTATION = 'collabora_presentation';
		public const TYPE_COLLABORA_DRAWING = 'collabora_drawing';
		public const TYPE_WHITEBOARD = 'whiteboard';
		public const PV_STAGE_PREPARATION = 'preparation';
		public const PV_STAGE_MEETING = 'meeting';
		public const PV_STAGE_REVIEW = 'review';
		public const PV_STAGE_VALIDATED = 'validated';
		public const EDIT_VISIBILITY_OBJECT_TYPE = 'document_edit';
		public const DEFAULT_EDIT_VISIBILITY_TYPE = \dbObject\ObjectVisibility::TYPE_ROLE;

	    public static function tableName()
		{
			return 'document'; // Nom de la table correspondante
		}

		// Defini le contenu de la table
		public static function rules()
		{
			return [
				[['readercode'], 'string'],
				[['title'], 'required'],						// Champs obligatoires
				[['id', 'version', 'estDossier', 'active', 'is_template', 'pv_editor_handover_open', 'openinnewwindow', 'project_visible_in_holon', 'storedfilesize', 'history_enabled'], 'integer'],				// Nombres entiers
				[['title', 'codeview', 'codeedit', 'keywords', 'documenttype', 'pvstage', 'externalurl', 'storedfilepath', 'storedfilename', 'storedfilemime', 'nextcloudfolderpath', 'nextcloudfolderfileid', 'etherpadpadid', 'ethercalcroomid', 'spacedeckspaceid'], 'string'],	// Chaines de caractere
				[['description', 'content', 'contentedition', 'pv_timer'], 'text'],			// Textes libres
				[['datecreation', 'datemodification', 'dateconsultation', 'dateedition', 'datecontentedition', 'pv_review_started_at'], 'datetime'],	// Date avec precision des heures
				[['IDuser', 'IDusercreation', 'IDusermodification', 'IDuseredition', 'IDuser_pv_editor', 'IDuser_pv_official_editor', 'IDorganization', 'IDholon', 'IDdocument_parent', 'IDevent'], 'fk'],	// Cles etrangeres
				[['id'], 'safe'],								// Champs proteges
			];
		}

		// Defini les labels standards pour cet objet, affiches dans les formulaires automatiques
		public static function attributeLabels()
		{
			return [
				'id' => 'ID',
				'active' => 'Actif',
				'title' => 'Titre',
				'description' => 'Résumé',
				'content' => 'Contenu',
				'contentedition' => 'Contenu temporaire en édition',
				'keywords' => 'Mots clés',
				'IDuser' => 'Auteur',
				'IDusercreation' => 'Créateur',
				'IDusermodification' => 'Utilisateur de modification',
				'IDuseredition' => 'Utilisateur en cours d’édition',
				'IDorganization' => 'Organisation',
				'IDholon' => 'Holon',
				'IDevent' => 'Événement associé',
				'IDuser_pv_editor' => 'Secrétaire du PV',
				'IDuser_pv_official_editor' => 'Dernier secrétaire officiel du PV',
				'pv_editor_handover_open' => 'Passation du secrétaire ouverte',
				'pv_timer' => 'Chronomètre du PV',
				'estDossier' => 'Dossier',
				'IDdocument_parent' => 'Dossier parent',
				'datecreation' => 'Date de création',
				'datemodification' => 'Date de modification',
				'dateconsultation' => 'Date de consultation',
				'dateedition' => 'Date d’édition en cours',
				'datecontentedition' => 'Date du brouillon en édition',
				'version' => 'Version',
				'codeview' => 'Code d’affichage',
				'readercode' => 'Code de consultation',
				'codeedit' => 'Code d’édition',
				'documenttype' => 'Type de document',
				'pvstage' => 'Étape du PV',
				'pv_review_started_at' => 'Début de la relecture',
				'is_template' => 'Modèle de document',
				'externalurl' => 'URL externe',
				'openinnewwindow' => 'Ouvrir dans une nouvelle fenêtre',
				'project_visible_in_holon' => 'Afficher dans le holon si le document est lié à un projet ou événement',
				'storedfilepath' => 'Chemin distant du fichier',
				'storedfilename' => 'Nom original du fichier',
				'storedfilemime' => 'Type MIME du fichier',
				'storedfilesize' => 'Taille du fichier',
				'history_enabled' => 'Activer l’historisation',
				'nextcloudfolderpath' => 'Chemin du dossier NextCloud',
				'nextcloudfolderfileid' => 'Identifiant NextCloud du dossier',
				'etherpadpadid' => 'Identifiant du pad Etherpad',
				'ethercalcroomid' => 'Identifiant du tableur EtherCalc',
				'spacedeckspaceid' => 'Identifiant du tableau SpaceDeck',
			];
		}

		// Ajoute un champ description, qui peut apparaitre sous forme de bulle d’information ou en sous-titre
		public static function attributeDescriptions()
		{
			return [
				'title' => 'Titre affiché dans une liste de fichiers',
				'description' => 'Abstract du contenu du document',
				'content' => 'Formaté en texte libre ou en HTML',
				'contentedition' => 'Brouillon HTML temporaire pendant l’édition',
				'IDuser' => 'Créateur du document',
				'IDusercreation' => 'Utilisateur qui a créé le document',
				'IDusermodification' => 'Utilisateur qui a réalisé la dernière modification',
				'IDuseredition' => 'Utilisateur qui édite actuellement le document',
				'IDorganization' => 'Organisation à laquelle le document est rattaché',
				'IDholon' => 'Holon concerné si le document est spécifique à un contexte local',
				'IDevent' => 'Événement auquel ce document est rattaché si le fichier provient de l’agenda',
				'estDossier' => 'Permet de traiter cette entrée comme un dossier',
				'IDdocument_parent' => 'Dossier qui contient ce document',
				'dateconsultation' => 'Dernière fois que le document a été affiché dans son détail',
				'dateedition' => 'Date du dernier signal de présence pendant l’édition',
				'datecontentedition' => 'Date de mise à jour du brouillon temporaire',
				'documenttype' => 'Permet de distinguer les Mémos, les liens externes, les téléchargements, les documents collaboratifs, les tableurs collaboratifs, les PV et les dossiers',
				'pvstage' => 'Étape actuelle du flux d’un document PV: préparation, réunion, relecture ou valide',
				'is_template' => 'Permet d’utiliser le contenu de ce document lors d’une nouvelle création',
				'IDuser_pv_editor' => 'Personne qui tient le PV pendant la réunion et peut modifier tous les points.',
				'IDuser_pv_official_editor' => 'Dernière personne officielle a tenir le PV, utilisée pour le retour en relecture.',
				'pv_editor_handover_open' => 'Indique que le secrétaire actuel autorise un invité à reprendre son rôle.',
				'pv_timer' => 'État partagé du chronomètre et référence de temps du serveur.',
				'externalurl' => 'Adresse du site a ouvrir pour un document de type lien externe',
				'openinnewwindow' => 'Ouvre le lien externe directement dans une autre fenêtre',
				'project_visible_in_holon' => 'Autorise l’affichage dans la liste du holon pour un document lié à un projet ou événement',
				'storedfilepath' => 'Chemin du fichier sur le stockage de documents de l’organisation',
				'storedfilename' => 'Nom du fichier téléversé par l’utilisateur',
				'storedfilemime' => 'Type MIME détecté pour le fichier distant',
				'storedfilesize' => 'Taille du fichier distant en octets',
				'history_enabled' => 'Conserver une copie des anciennes versions lors du remplacement du fichier.',
				'nextcloudfolderpath' => 'Chemin du dossier NextCloud, relatif au dossier configuré pour les documents',
				'nextcloudfolderfileid' => 'Identifiant stable NextCloud utilisé pour retrouver un dossier renommé ou déplacé',
				'etherpadpadid' => 'Identifiant technique du pad associe à ce document',
				'ethercalcroomid' => 'Identifiant technique du tableur associe à ce document',
				'spacedeckspaceid' => 'Identifiant technique du tableau blanc SpaceDeck associe à ce document',
			];
		}

		// Defini les informations de taille pour le champ
		public static function attributeLength()
		{
			return [
				'readercode' => 48,
				'title' => 100,									// Nombre de caracteres maximum
				'pvstage' => 30,
				'externalurl' => 2000,
				'storedfilepath' => 1000,
				'storedfilename' => 255,
				'storedfilemime' => 255,
				'nextcloudfolderpath' => 1000,
				'nextcloudfolderfileid' => 64,
				'etherpadpadid' => 255,
				'ethercalcroomid' => 255,
				'spacedeckspaceid' => 255,
			];
		}

		// Retourne la valeur de base pour le tri
		public static function getOrder()
		{
			return "datecreation";
		}

		public function markConsulted(): bool
		{
			$documentId = (int)$this->getId();
			if ($documentId <= 0) {
				return false;
			}

			$consultedAt = new \DateTimeImmutable('now');
			$saved = self::execute(
				"UPDATE `document` SET `dateconsultation` = CURRENT_TIMESTAMP() WHERE `id` = :document_id",
				array('document_id' => $documentId)
			);

			if ($saved) {
				$this->set('dateconsultation', $consultedAt);
			}

			return $saved;
		}

		public static function getCollectionHydrationFields(): array
		{
			return array(
				'title',
				'description',
				'keywords',
				'IDuser',
				'IDusercreation',
				'IDusermodification',
				'IDuseredition',
				'IDuser_pv_editor',
				'IDuser_pv_official_editor',
				'IDorganization',
				'IDholon',
				'IDdocument_parent',
				'IDevent',
				'estDossier',
				'active',
				'documenttype',
				'pvstage',
				'pv_review_started_at',
				'is_template',
				'pv_editor_handover_open',
				'externalurl',
				'openinnewwindow',
				'project_visible_in_holon',
				'history_enabled',
				'storedfilepath',
				'storedfilename',
				'storedfilemime',
				'storedfilesize',
				'nextcloudfolderpath',
				'nextcloudfolderfileid',
				'etherpadpadid',
				'ethercalcroomid',
				'spacedeckspaceid',
				'datecreation',
				'datemodification',
				'dateconsultation',
				'dateedition',
				'datecontentedition',
				'version',
				'codeview',
				'readercode',
				'codeedit',
			);
		}

		public static function handleUserDeparture($organizationId, $userId, $ghostUserId)
		{
			$params = array(
				'organization_id' => (int)$organizationId,
				'source_creation' => (int)$userId,
				'source_owner' => (int)$userId,
				'source_modification' => (int)$userId,
				'source_edition' => (int)$userId,
				'source_pv_editor' => (int)$userId,
				'source_pv_official_editor' => (int)$userId,
				'ghost_creation' => (int)$ghostUserId,
				'ghost_owner' => (int)$ghostUserId,
				'ghost_modification' => (int)$ghostUserId,
			);
			return self::execute("UPDATE document SET IDusercreation = CASE WHEN IDusercreation = :source_creation THEN :ghost_creation ELSE IDusercreation END, IDuser = CASE WHEN IDuser = :source_owner THEN CASE WHEN active = 0 THEN :ghost_owner ELSE NULL END ELSE IDuser END, IDusermodification = CASE WHEN IDusermodification = :source_modification THEN CASE WHEN active = 0 THEN :ghost_modification ELSE NULL END ELSE IDusermodification END, IDuseredition = CASE WHEN IDuseredition = :source_edition THEN NULL ELSE IDuseredition END, IDuser_pv_editor = CASE WHEN IDuser_pv_editor = :source_pv_editor THEN NULL ELSE IDuser_pv_editor END, IDuser_pv_official_editor = CASE WHEN IDuser_pv_official_editor = :source_pv_official_editor THEN NULL ELSE IDuser_pv_official_editor END WHERE IDorganization = :organization_id", $params);
		}

		public function isArchived(): bool
		{
			return (int)$this->get('active') !== 1;
		}

		public function isVisibleInHolonWhenProjectDocument(): bool
		{
			return (int)$this->get('project_visible_in_holon') === 1 || $this->hasMultipleProjectAssociations();
		}

		public function hasMultipleProjectAssociations(): bool
		{
			if ((int)$this->getId() <= 0) return false;
			$links = new ArrayProjectDocument();
			$links->load(['where' => [['field' => 'IDdocument', 'value' => (int)$this->getId()]], 'limit' => 2]);
			return count($links) > 1;
		}

		public function hasProjectAssociation(): bool
		{
			if ((int)$this->getId() <= 0) {
				return false;
			}

			$projectDocuments = new \dbObject\ArrayProjectDocument();
			$projectDocuments->loadForDocument((int)$this->getId());
			return count($projectDocuments) > 0;
		}

		public function hasEventAssociation(): bool
		{
			return (int)$this->get('IDevent') > 0
				|| EventSharedDocument::eventsForDocument((int)$this->getId(), (int)$this->get('IDorganization')) !== [];
		}

		public function saveProjectHolonVisibility(bool $visible): array
		{
			if ((int)$this->getId() <= 0) {
				return array('status' => false, 'text' => self::uiMessage('document_introuvable'));
			}

			$this->set('project_visible_in_holon', $visible || $this->hasMultipleProjectAssociations() ? 1 : 0);
			$result = $this->save();
			return is_array($result)
				? $result
				: array('status' => false, 'text' => self::uiMessage('impossible_de_modifier_la_visibilite_du_document'));
		}

		public function isDocumentTemplate(): bool
		{
			return (int)$this->getId() > 0
				&& !$this->isArchived()
				&& (int)$this->get('is_template') === 1
				&& $this->isTemplateEligible();
		}

		public function isTemplateEligible(): bool
		{
			return $this->isPvDocument()
				|| $this->supportsHtmlContent()
				|| $this->isExternalLink()
				|| ($this->isFolder() && !$this->isNextcloudFolder())
				|| ($this->isUploadedFile() && $this->hasStoredFile())
				|| ($this->isEtherpadDocument() && $this->getEtherpadPadId() !== '')
				|| ($this->isEthercalcDocument() && $this->getEthercalcRoomId() !== '');
		}

		public function isPvTemplate(): bool
		{
			return $this->isPvDocument() && $this->isDocumentTemplate();
		}

		public function canUseAsPvTemplate(int $organizationId): bool
		{
			return $this->isPvTemplate() && $this->canUseAsDocumentTemplate($organizationId);
		}

		public function canUseAsDocumentTemplate(int $organizationId): bool
		{
			return $this->isDocumentTemplate()
				&& (int)$this->get('IDorganization') === (int)$organizationId;
		}

		/**
		 * A PV template is selected for the target of the new event, not for the
		 * current viewer. Its availability is governed by the target context: a
		 * circle template can therefore be reused by every descendant circle or
		 * role, while a role template remains local to that exact role.
		 */
		public function canUseAsPvTemplateInOrganizationContext(int $organizationId, ?int $contextHolonId): bool
		{
			return $this->isPvTemplate()
				&& $this->canUseAsDocumentTemplateInOrganizationContext($organizationId, $contextHolonId);
		}

		public function canUseAsDocumentTemplateInOrganizationContext(int $organizationId, ?int $contextHolonId): bool
		{
			$organizationId = (int)$organizationId;
			$contextHolonId = $contextHolonId !== null ? (int)$contextHolonId : 0;
			if (
				(int)$this->getId() <= 0
				|| $this->isArchived()
				|| !$this->isDocumentTemplate()
				|| (int)$this->get('IDorganization') !== $organizationId
			) {
				return false;
			}

			$visibilityRule = $this->getPrimaryVisibilityRuleRow();
			$visibilityType = \dbObject\ObjectVisibility::normalizeVisibilityType(
				(string)($visibilityRule['visibility_type'] ?? \dbObject\ObjectVisibility::TYPE_ORGANIZATION)
			);
			$targetHolonId = (int)($visibilityRule['IDholon'] ?? 0);

			if (in_array($visibilityType, [
				\dbObject\ObjectVisibility::TYPE_EVERYONE,
				\dbObject\ObjectVisibility::TYPE_ORGANIZATION,
			], true)) {
				return true;
			}

			if ($contextHolonId <= 0 || $targetHolonId <= 0) {
				return false;
			}

			$contextHolon = new \dbObject\Holon();
			if (
				!$contextHolon->load($contextHolonId)
				|| !(bool)$contextHolon->get('active')
				|| !(bool)$contextHolon->get('visible')
			) {
				return false;
			}
			$organization = new \dbObject\Organization();
			if (!$organization->load($organizationId) || !$organization->containsHolon($contextHolon)) {
				return false;
			}

			if ($visibilityType === \dbObject\ObjectVisibility::TYPE_CIRCLE) {
				return $contextHolon->isDescendantOf($targetHolonId, true);
			}

			return $visibilityType === \dbObject\ObjectVisibility::TYPE_ROLE
				&& (int)$contextHolon->getId() === $targetHolonId;
		}

		public function updatePvTemplateState(int $organizationId, int $userId, bool $isTemplate): array
		{
			return $this->updateDocumentTemplateState($organizationId, $userId, $isTemplate);
		}

		public function updateDocumentTemplateState(int $organizationId, int $userId, bool $isTemplate): array
		{
			if (
				(int)$this->getId() <= 0
				|| (int)$this->get('IDorganization') !== (int)$organizationId
				|| !$this->isTemplateEligible()
				|| ($this->isPvDocument()
					? !$this->canUserManagePvStructure($organizationId, $userId)
					: !$this->canManageInOrganizationContext($organizationId, $userId, false))
			) {
				return array('status' => false, 'text' => self::uiMessage('acces_refuse'));
			}

			$this->set('is_template', $isTemplate ? 1 : 0);
			$this->set('IDusermodification', $userId);
			$this->set('datemodification', new \DateTimeImmutable());

			return $this->save();
		}

		public function hasObjectPermission(string $permissionKey, int $userId, bool $useSessionCache = false): bool
		{
			$organizationId = (int)$this->get('IDorganization');
			if ($userId <= 0) return false;
			if (function_exists('commonUserHasAdminOverride') && \commonUserHasAdminOverride($userId, $organizationId)) return true;
			if ($organizationId <= 0) return $userId === (int)$this->get('IDuser');
			$holonId = $this->isPvDocument() ? $this->getPvContextHolonId() : (int)$this->get('IDholon');
			$holon = self::resolveCreationPermissionHolon($organizationId, $holonId ?: null, (int)$this->get('IDdocument_parent'));
			if ($holon instanceof Holon) return $holon->isAllowed($permissionKey, $useSessionCache, $userId);
			return $holonId <= 0 && (int)$this->get('IDdocument_parent') <= 0
				&& Permission::userCanInOrganization($permissionKey, $organizationId, $userId);
		}

		public function canDeleteInOrganizationContext(int $organizationId, int $userId): bool
		{
			$viewerContext = ObjectVisibility::buildCurrentViewerContext($organizationId, $userId);
			return $organizationId === (int)$this->get('IDorganization')
				&& (!$this->isPvEditor($userId) || $this->canUserManagePvStructure($organizationId, $userId))
				&& $this->hasObjectPermission('CAN_DELETE_DOCUMENT', $userId)
				&& ((function_exists('commonUserHasAdminOverride') && \commonUserHasAdminOverride($userId, $organizationId))
					|| ObjectVisibility::viewerCanAccessRule($this->getPrimaryVisibilityRuleRow(), $viewerContext,
						['organizationId' => $organizationId, 'ownerUserId' => (int)$this->get('IDuser')]));
		}

		public function canManageLifecycle(int $organizationId, int $userId): bool
		{
			$organizationId = (int)$organizationId;
			$userId = (int)$userId;
			if ($organizationId <= 0 || $userId <= 0 || (int)$this->get('IDorganization') !== $organizationId) {
				return false;
			}

			if ($this->isPvDocument()) {
				return $this->hasObjectPermission('CAN_EDIT_DOCUMENT', $userId)
					&& (!$this->isPvEditor($userId) || $this->canUserManagePvStructure($organizationId, $userId))
					&& ($this->isPvCreatorOrEditor($userId) || \commonUserHasAdminOverride($userId, $organizationId));
			}

			return $this->canManageInOrganizationContext($organizationId, $userId, false);
		}

		public function canDeleteDocument(bool $allowEventDocument = false): bool
		{
			if (!$allowEventDocument && (int)$this->get('IDevent') > 0) {
				return false;
			}

			$child = self::fetchRow(
				'select `id` from `document` where `IDdocument_parent` = :document_id limit 1',
				['document_id' => (int)$this->getId()]
			);

			return $child === false;
		}

		protected function deleteResourceRows(): bool
		{
			$invitations = new \dbObject\ArrayDocumentInvitation();
			$invitations->load([
				'where' => [
					['field' => 'resource_type', 'value' => \dbObject\DocumentInvitation::resourceType()],
					['field' => 'resource_id', 'value' => (int)$this->getId()],
				],
			]);

			foreach ($invitations as $invitation) {
				if (!$invitation->delete()) {
					return false;
				}
			}

			$attendance = new \dbObject\ArrayDocumentAttendance();
			$attendance->load([
				'where' => [
					['field' => 'resource_type', 'value' => \dbObject\DocumentAttendance::resourceType()],
					['field' => 'resource_id', 'value' => (int)$this->getId()],
				],
			]);

			foreach ($attendance as $attendanceRow) {
				if (!$attendanceRow->delete()) {
					return false;
				}
			}

			return true;
		}

		public function delete()
		{
			$pdo = self::getPdo();
			$startedTransaction = $pdo instanceof \PDO && !$pdo->inTransaction();
			$organization = null;

			try {
				if ($startedTransaction) {
					$pdo->beginTransaction();
				}
				if ((int)$this->getId() > 0) {
					$this->lockStoredFileState();
				}

				if ($this->isEtherpadDocument() && $this->getEtherpadPadId() !== '') {
					require_once dirname(__DIR__, 2) . '/common/etherpad.php';
					$organization = new \dbObject\Organization();
					$organizationId = (int)$this->get('IDorganization');
					if ($organizationId <= 0 || !$organization->load($organizationId)) {
						throw new \RuntimeException('etherpad_organization_missing');
					}

					$etherpadDeleteResult = omoEtherpadDeleteDocumentPad($organization, $this->getEtherpadPadId());
					if (!is_array($etherpadDeleteResult) || empty($etherpadDeleteResult['status'])) {
						throw new \RuntimeException('etherpad_delete_failed');
					}
				}

				if ($this->isEthercalcDocument() && $this->getEthercalcRoomId() !== '') {
					require_once dirname(__DIR__, 2) . '/common/ethercalc.php';
					$ethercalcDeleteResult = omoEthercalcDeleteDocumentSheet($this->getEthercalcRoomId());
					if (!is_array($ethercalcDeleteResult) || empty($ethercalcDeleteResult['status'])) {
						throw new \RuntimeException('ethercalc_delete_failed');
					}
				}

				if ($this->isWhiteboardDocument() && $this->getSpaceDeckSpaceId() !== '') {
					require_once dirname(__DIR__, 2) . '/common/spacedeck.php';
					$spaceDeckDeleteResult = omoSpacedeckDeleteSpace($this->getSpaceDeckSpaceId());
					if (!is_array($spaceDeckDeleteResult) || empty($spaceDeckDeleteResult['status'])) {
						throw new \RuntimeException('spacedeck_delete_failed');
					}
				}

				if ($this->isUploadedFile() && $this->hasStoredFile()) {
					$organization = new \dbObject\Organization();
					$organizationId = (int)$this->get('IDorganization');
					if ($organizationId <= 0 || !$organization->load($organizationId)) {
						throw new \RuntimeException('uploaded_file_organization_missing');
					}

					$deleteResult = $organization->deleteDocumentFileFromStorage((string)$this->get('storedfilepath'));
					if (!is_array($deleteResult) || empty($deleteResult['status'])) {
						throw new \RuntimeException('uploaded_file_delete_failed');
					}
				}

				$versions = $this->getArchivedVersions();
				if (count($versions) > 0) {
					$organization ??= new Organization();
					if (!$organization->load((int)$this->get('IDorganization')) || !$this->deleteArchivedVersionFiles($organization)) {
						throw new \RuntimeException('document_version_delete_failed');
					}
				}

				if (!$this->deleteResourceRows() || !parent::delete()) {
					throw new \RuntimeException('document_delete_failed');
				}

				if ($startedTransaction && $pdo->inTransaction()) {
					$pdo->commit();
				}

				return true;
			} catch (\Throwable $exception) {
				if ($startedTransaction && $pdo->inTransaction()) {
					$pdo->rollBack();
				}

				return false;
			}
		}

		public static function getVisibilityObjectType(): string
		{
			return \dbObject\ObjectVisibility::OBJECT_TYPE_DOCUMENT;
		}

		public static function getEditVisibilityObjectType(): string
		{
			return self::EDIT_VISIBILITY_OBJECT_TYPE;
		}

		public static function getDefaultEditVisibilityType(): string
		{
			return self::DEFAULT_EDIT_VISIBILITY_TYPE;
		}

		public static function getApplicationDefaultScopeTypes(int $organizationId): array
		{
			$organizationId = (int)$organizationId;
			$defaults = array(
				'visibilityType' => \dbObject\ObjectVisibility::TYPE_ORGANIZATION,
				'editVisibilityType' => self::getDefaultEditVisibilityType(),
			);

			if ($organizationId <= 0) {
				return $defaults;
			}

			$organizationApplication = \dbObject\OrganizationApplication::loadByOrganizationAndDirectory(
				$organizationId,
				'documents',
				false
			);
			if (!($organizationApplication instanceof \dbObject\OrganizationApplication)) {
				return $defaults;
			}

			$parameters = $organizationApplication->getParametersArray();
			$storedDefaults = is_array($parameters['documentDefaults'] ?? null)
				? $parameters['documentDefaults']
				: array();

			$defaults['visibilityType'] = \dbObject\ObjectVisibility::normalizeVisibilityType(
				(string)($storedDefaults['visibilityType'] ?? $defaults['visibilityType'])
			);
			$defaults['editVisibilityType'] = \dbObject\ObjectVisibility::normalizeVisibilityType(
				(string)($storedDefaults['editVisibilityType'] ?? $defaults['editVisibilityType'])
			);

			return $defaults;
		}

		public static function getDefaultVisibilityTypeForOrganization(int $organizationId): string
		{
			$defaults = self::getApplicationDefaultScopeTypes($organizationId);
			return (string)($defaults['visibilityType'] ?? \dbObject\ObjectVisibility::TYPE_ORGANIZATION);
		}

		public static function getDefaultEditVisibilityTypeForOrganization(int $organizationId): string
		{
			$defaults = self::getApplicationDefaultScopeTypes($organizationId);
			return (string)($defaults['editVisibilityType'] ?? self::getDefaultEditVisibilityType());
		}

		public static function resolveCompatibleScopeTypeForHolonId(string $visibilityType, int $organizationId, ?int $holonId, string $fallbackType): string
		{
			$resolvedType = \dbObject\ObjectVisibility::normalizeVisibilityType($visibilityType);
			$fallbackType = \dbObject\ObjectVisibility::normalizeVisibilityType($fallbackType);
			$holonId = $holonId !== null ? (int)$holonId : 0;
			$unscopedFallbackType = \dbObject\ObjectVisibility::requiresHolonTarget($fallbackType)
				? \dbObject\ObjectVisibility::TYPE_SELF
				: $fallbackType;

			if (!\dbObject\ObjectVisibility::requiresHolonTarget($resolvedType)) {
				return $resolvedType;
			}

			if ($holonId <= 0) {
				return $unscopedFallbackType;
			}

			$holon = new \dbObject\Holon();
			if (
				!$holon->load($holonId)
				|| !(bool)$holon->get('active')
				|| !(bool)$holon->get('visible')
				|| ($organizationId > 0 && (int)$holon->get('IDorganization') > 0 && (int)$holon->get('IDorganization') !== $organizationId)
			) {
				return $unscopedFallbackType;
			}

			$holonTypeId = (int)$holon->get('IDtypeholon');
			$circleId = $holonTypeId === 2
				? (int)$holon->getId()
				: (int)$holon->getContainingCircleId(false);

			// A contextual fallback must itself be usable at this destination.
			if ($fallbackType === \dbObject\ObjectVisibility::TYPE_ROLE && $holonTypeId !== 1) {
				$fallbackType = $circleId > 0 ? \dbObject\ObjectVisibility::TYPE_CIRCLE : $unscopedFallbackType;
			} elseif ($fallbackType === \dbObject\ObjectVisibility::TYPE_CIRCLE && $circleId <= 0) {
				$fallbackType = $unscopedFallbackType;
			}

			if ($resolvedType === \dbObject\ObjectVisibility::TYPE_ROLE) {
				if ($holonTypeId === 1) {
					return \dbObject\ObjectVisibility::TYPE_ROLE;
				}

				if ($circleId > 0) {
					return \dbObject\ObjectVisibility::TYPE_CIRCLE;
				}

				return $fallbackType;
			}

			if ($resolvedType === \dbObject\ObjectVisibility::TYPE_CIRCLE) {
				return $circleId > 0
					? \dbObject\ObjectVisibility::TYPE_CIRCLE
					: $fallbackType;
			}

			return $resolvedType;
		}

		protected function getOwnerDepartureFallbackScopeData(): array
		{
			$organizationId = (int)$this->get('IDorganization');
			$documentHolonId = (int)$this->get('IDholon');

			if ($documentHolonId <= 0) {
				return array(
					'type' => \dbObject\ObjectVisibility::TYPE_ORGANIZATION,
					'holonId' => null,
				);
			}

			$holon = new \dbObject\Holon();
			if (
				!$holon->load($documentHolonId)
				|| !(bool)$holon->get('active')
				|| !(bool)$holon->get('visible')
			) {
				return array(
					'type' => \dbObject\ObjectVisibility::TYPE_ORGANIZATION,
					'holonId' => null,
				);
			}

			if ((int)$holon->get('IDtypeholon') === 1) {
				return array(
					'type' => \dbObject\ObjectVisibility::TYPE_ROLE,
					'holonId' => (int)$holon->getId(),
				);
			}

			$circleId = (int)$holon->getContainingCircleId(true);
			if ($circleId > 0) {
				return array(
					'type' => \dbObject\ObjectVisibility::TYPE_CIRCLE,
					'holonId' => $circleId,
				);
			}

			return array(
				'type' => \dbObject\ObjectVisibility::TYPE_ORGANIZATION,
				'holonId' => null,
			);
		}

		protected function ownerStillBelongsToFallbackContext(array $fallbackScope): bool
		{
			$organizationId = (int)$this->get('IDorganization');
			$ownerUserId = (int)$this->get('IDuser');
			$fallbackType = \dbObject\ObjectVisibility::normalizeVisibilityType((string)($fallbackScope['type'] ?? ''));
			$fallbackHolonId = (int)($fallbackScope['holonId'] ?? 0);

			if ($organizationId <= 0 || $ownerUserId <= 0) {
				return false;
			}

			if ($fallbackType === \dbObject\ObjectVisibility::TYPE_ROLE && $fallbackHolonId > 0) {
				$membershipCount = self::fetchValue(
					"
						SELECT COUNT(*)
						FROM `user_holon`
						WHERE `IDuser` = :user_id
						  AND `IDholon` = :holon_id
						  AND `active` = 1
						  AND `is_membership` = 1
					",
					array(
						'user_id' => $ownerUserId,
						'holon_id' => $fallbackHolonId,
					)
				);

				return (int)$membershipCount > 0;
			}

			if ($fallbackType === \dbObject\ObjectVisibility::TYPE_CIRCLE && $fallbackHolonId > 0) {
				$circle = new \dbObject\Holon();
				if (
					!$circle->load($fallbackHolonId)
					|| !(bool)$circle->get('active')
					|| !(bool)$circle->get('visible')
				) {
					return false;
				}

				$memberUserIds = $circle->getAssociatedMemberUserIds(array(
					'organizationId' => $organizationId,
					'includeDescendants' => true,
					'skipPermissionFilter' => true,
				));

				return in_array($ownerUserId, array_map('intval', $memberUserIds), true);
			}

			if (function_exists('commonUserHasOrganizationAccess')) {
				return \commonUserHasOrganizationAccess($ownerUserId, $organizationId);
			}

			$membershipCount = self::fetchValue(
				"
					SELECT COUNT(*)
					FROM `user_organization`
					WHERE `IDuser` = :user_id
					  AND `IDorganization` = :organization_id
					  AND `active` = 1
				",
				array(
					'user_id' => $ownerUserId,
					'organization_id' => $organizationId,
				)
			);

			return (int)$membershipCount > 0;
		}

		public function normalizeSelfScopedRulesAfterOwnerDeparture(): array
		{
			$organizationId = (int)$this->get('IDorganization');
			if ((int)$this->getId() <= 0 || $organizationId <= 0) {
				return array(
					'status' => true,
					'changed' => false,
				);
			}

			$visibilityRule = $this->getPrimaryVisibilityRuleRow();
			$editVisibilityRule = $this->getPrimaryEditVisibilityRuleRow();
			$hasSelfVisibility = \dbObject\ObjectVisibility::normalizeVisibilityType((string)($visibilityRule['visibility_type'] ?? ''))
				=== \dbObject\ObjectVisibility::TYPE_SELF;
			$hasSelfEditVisibility = \dbObject\ObjectVisibility::normalizeVisibilityType((string)($editVisibilityRule['visibility_type'] ?? ''))
				=== \dbObject\ObjectVisibility::TYPE_SELF;

			if (!$hasSelfVisibility && !$hasSelfEditVisibility) {
				return array(
					'status' => true,
					'changed' => false,
				);
			}

			$fallbackScope = $this->getOwnerDepartureFallbackScopeData();
			if ($this->ownerStillBelongsToFallbackContext($fallbackScope)) {
				return array(
					'status' => true,
					'changed' => false,
				);
			}

			$fallbackType = \dbObject\ObjectVisibility::normalizeVisibilityType((string)($fallbackScope['type'] ?? \dbObject\ObjectVisibility::TYPE_ORGANIZATION));
			if ($fallbackType === \dbObject\ObjectVisibility::TYPE_SELF) {
				$fallbackType = \dbObject\ObjectVisibility::TYPE_ORGANIZATION;
			}

			$changed = false;

			if ($hasSelfVisibility) {
				$saveVisibilityResult = $this->saveVisibilityRule($fallbackType);
				if (!is_array($saveVisibilityResult) || ($saveVisibilityResult['status'] ?? false) !== true) {
					return is_array($saveVisibilityResult)
						? $saveVisibilityResult
						: array(
							'status' => false,
							'text' => self::uiMessage('impossible_de_mettre_a_jour_la_visibilite_du_document'),
						);
				}

				$changed = true;
			}

			if ($hasSelfEditVisibility) {
				$saveEditVisibilityResult = $this->saveEditVisibilityRule($fallbackType);
				if (!is_array($saveEditVisibilityResult) || ($saveEditVisibilityResult['status'] ?? false) !== true) {
					return is_array($saveEditVisibilityResult)
						? $saveEditVisibilityResult
						: array(
							'status' => false,
							'text' => self::uiMessage('impossible_de_mettre_a_jour_la_portee_d_edition_du_document'),
						);
				}

				$changed = true;
			}

			return array(
				'status' => true,
				'changed' => $changed,
				'fallbackType' => $fallbackType,
			);
		}

		public static function normalizeSelfScopedDocumentsForAuthorContext(int $organizationId, int $userId): array
		{
			$organizationId = (int)$organizationId;
			$userId = (int)$userId;

			if ($organizationId <= 0 || $userId <= 0) {
				return array(
					'status' => true,
					'changed' => 0,
				);
			}

			$rows = self::fetchAll(
				"
					SELECT `id`
					FROM `" . self::tableName() . "`
					WHERE `IDorganization` = :organization_id
					  AND `IDuser` = :user_id
					ORDER BY `id` ASC
				",
				array(
					'organization_id' => $organizationId,
					'user_id' => $userId,
				)
			);

			if ($rows === false) {
				return array(
					'status' => false,
					'text' => self::uiMessage('impossible_de_charger_les_documents_a_verifier'),
				);
			}

			$changedCount = 0;
			foreach ($rows as $row) {
				$documentId = (int)($row['id'] ?? 0);
				if ($documentId <= 0) {
					continue;
				}

				$document = new \dbObject\Document();
				if (!$document->load($documentId)) {
					continue;
				}

				$normalizeResult = $document->normalizeSelfScopedRulesAfterOwnerDeparture();
				if (!is_array($normalizeResult) || ($normalizeResult['status'] ?? false) !== true) {
					return is_array($normalizeResult)
						? $normalizeResult
						: array(
							'status' => false,
							'text' => self::uiMessage('impossible_de_verifier_la_portee_des_documents'),
						);
				}

				if (!empty($normalizeResult['changed'])) {
					$changedCount += 1;
				}
			}

			return array(
				'status' => true,
				'changed' => $changedCount,
			);
		}

		// Retourne l'ensemble des medias attaches a un document
		public function getMedias()
		{
			$medias = new \dbobject\ArrayMedia();
			$medias->load([
				"where" => [
					["field" => "IDdocument", "value" => $this->get("id")],
				],
			]);
			return $medias;
		}

		// Retourne l'ensemble des alternatives textuelles attachees a un document
		public function getAltText()
		{
			$medias = new \dbobject\ArrayAltText();
			$medias->load([
				"where" => [
					["field" => "IDdocument", "value" => $this->get("id")],
				],
			]);
			return $medias;
		}

		public function buildReaderUrl(): string
		{
			return '/doc/' . (int)$this->getId() . '/' . $this->getReaderAccessCode();
		}

		public function getReaderAccessCode(): string
		{
			return str_pad(base_convert(substr((string)$this->get('readercode'), 0, 10), 16, 36), 8, '0', STR_PAD_LEFT);
		}

		public function save()
		{
			if ((int)$this->getId() <= 0 || trim((string)$this->get('readercode')) === '') {
				$this->set('readercode', bin2hex(random_bytes(24)));
			}
			return parent::save();
		}

		public static function findByReaderCode(string $code, int $documentId = 0): ?self
		{
			if ($documentId > 0 && preg_match('/^[a-z0-9]{8}$/iD', $code)) {
				$document = new self();
				return $document->load($documentId) && hash_equals($document->getReaderAccessCode(), strtolower($code))
					? $document : null;
			}
			if (!preg_match('/^[a-f0-9]{48}$/D', $code)) {
				return null;
			}
			$document = new self();
			return $document->load(['readercode', $code]) && ($documentId <= 0 || (int)$document->getId() === $documentId)
				? $document : null;
		}

		public function getCollaboraSigningSecret(): string
		{
			$secret = trim((string)$this->get('codeedit'));
			if ($secret === '' && (int)$this->getId() > 0) {
				self::execute("UPDATE document SET codeedit = :secret WHERE id = :id AND (codeedit IS NULL OR codeedit = '')",
					['secret' => bin2hex(random_bytes(24)), 'id' => (int)$this->getId()]);
				$row = self::fetchRow('SELECT codeedit FROM document WHERE id = :id', ['id' => (int)$this->getId()]);
				$secret = trim((string)($row['codeedit'] ?? ''));
				$this->set('codeedit', $secret);
			}
			return $secret;
		}

		public function buildOmoDocumentUrl(): string
		{
			return '/omo/o/' . (int)$this->get('IDorganization') . '#documents-d' . (int)$this->getId();
		}

		public function isPubliclyReadable(): bool
		{
			$organizationId = (int)$this->get('IDorganization');
			if ($organizationId <= 0 || $this->isArchived()) {
				return false;
			}
			foreach (array_merge([$this], $this->getParentFolderChain()) as $document) {
				$rule = $document->getPrimaryVisibilityRuleRow();
				if ($document->isArchived()
					|| (int)$document->get('IDorganization') !== $organizationId
					|| ($document !== $this && !$document->isFolder())
					|| ($rule['visibility_type'] ?? '') !== ObjectVisibility::TYPE_EVERYONE) {
					return false;
				}
			}
			return true;
		}

		public function canReadFromLink(int $userId): bool
		{
			$organizationId = (int)$this->get('IDorganization');
			if ($this->isFolder() || $this->isNextcloudFolder() || $this->isArchived() || $organizationId <= 0
				|| !$this->canUserPassPvMeetingVisibilityGate($userId, $organizationId)) {
				return false;
			}
			return $this->isPubliclyReadable()
				|| ($userId > 0 && $this->canViewDirectlyInOrganization($organizationId, $userId));
		}

		public function getReaderContent(?int $viewerUserId = null, bool $allowDraft = false): string
		{
			$options = ['readOnlyLink' => true, 'compactEmbeds' => true];
			if ($viewerUserId !== null) $options['viewerUserId'] = $viewerUserId;
			if ($this->isPvDocument()) {
				return $this->renderPvForViewer($options);
			}
			if ($this->isEtherpadDocument()) {
				return $this->renderEtherpadSnapshotForViewer();
			}
			if ($this->isEthercalcDocument()) {
				return $this->renderEthercalcSnapshotForViewer();
			}
			if ($this->isWhiteboardDocument()) {
				return '<p>' . self::uiMessage('copy.tableau_blanc_collaboratif_a_consulter_dans_omo') . '</p>';
			}
			if ($this->isExternalLink()) {
				$url = htmlspecialchars($this->getExternalUrl(), ENT_QUOTES, 'UTF-8');
				return $url !== '' ? '<p><a href="' . $url . '" target="_blank" rel="noopener noreferrer">' . $url . '</a></p>' : '';
			}
			$snapshot = $this->getLiveContentSnapshot($allowDraft && $this->supportsHtmlContent());
			return $this->renderResolvedHtmlForViewer((string)($snapshot['content'] ?? ''), $this->get('IDorganization'), $options);
		}

		public function supportsSharedEditing(): bool
		{
			return !$this->isPvDocument() && ($this->canOpenWithCollabora() || $this->isEtherpadDocument()
				|| $this->isEthercalcDocument() || $this->isWhiteboardDocument());
		}

		public function canManageShareLinks(int $userId): bool
		{
			$organizationId = (int)$this->get('IDorganization');
			return $userId > 0 && !$this->isArchived() && !$this->isFolder() && !$this->isNextcloudFolder()
				&& $this->canReadFromLink($userId) && ($this->isPvDocument()
					? $this->canUserManagePvStructure($organizationId, $userId)
					: $this->canManageInOrganizationContext($organizationId, $userId, false));
		}

		public function canView()
		{
			$organizationId = (int)$this->get('IDorganization');
			if ($organizationId > 0) {
				return $this->currentViewerCanAccessVisibility($organizationId);
			}

			return (isset($_SESSION["currentUser"]) && (int)$_SESSION["currentUser"] === (int)$this->get("IDuser"));
		}

		public function isAvailableInDocumentsList(?\DateTimeInterface $referenceDate = null): bool
		{
			if ($this->isPvDocument()) {
				$userId = function_exists('commonGetCurrentUserId')
					? (int)\commonGetCurrentUserId()
					: (int)($_SESSION['currentUser'] ?? 0);
				return $this->isVisibleInDocumentsListForUser($userId, $referenceDate);
			}

			$referenceDate = $referenceDate ?: new \DateTimeImmutable();
			$createdAt = $this->get('datecreation');
			if (!($createdAt instanceof \DateTimeInterface)) {
				return true;
			}

			return $createdAt->getTimestamp() <= $referenceDate->getTimestamp();
		}

		public function canEdit()
		{
			$organizationId = (int)$this->get('IDorganization');
			if (function_exists('commonUserHasAdminOverride') && \commonUserHasAdminOverride((int)($_SESSION['currentUser'] ?? 0), $organizationId)) return true;
			return $organizationId > 0
				? $this->canEditInOrganizationContext($organizationId, null, false)
				: (
					isset($_SESSION["currentUser"])
					&& (int)$_SESSION["currentUser"] === (int)$this->get("IDuser")
				);
		}

		public function canEditInOrganizationContext(int $organizationId, ?int $userId = null, bool $useSessionCache = true): bool
		{
			$documentOrganizationId = (int)$this->get('IDorganization');
			$organizationId = (int)$organizationId;
			$userId = $userId !== null
				? (int)$userId
				: (
					function_exists('commonGetCurrentUserId')
						? (int)\commonGetCurrentUserId()
						: (int)($_SESSION['currentUser'] ?? 0)
				);

			if ($userId <= 0) {
				return false;
			}

			if ($documentOrganizationId <= 0) {
				return $organizationId <= 0 && $userId === (int)$this->get('IDuser');
			}

			if (
				function_exists('commonUserHasOrganizationAccess')
				&& !\commonUserHasOrganizationAccess($userId, $documentOrganizationId)
			) {
				return false;
			}

			if (!$this->currentViewerCanAccessVisibility($documentOrganizationId, null, $userId)) {
				return false;
			}

			return $this->currentViewerCanAccessEditVisibility($documentOrganizationId, null, $userId);
		}

		public function canManageInOrganizationContext(int $organizationId, ?int $userId = null, bool $useSessionCache = true): bool
		{
			$documentOrganizationId = (int)$this->get('IDorganization');
			$organizationId = (int)$organizationId;
			$userId = $userId !== null
				? (int)$userId
				: (
					function_exists('commonGetCurrentUserId')
						? (int)\commonGetCurrentUserId()
						: (int)($_SESSION['currentUser'] ?? 0)
				);

			if ($userId <= 0) {
				return false;
			}

			if ($documentOrganizationId <= 0) {
				return $organizationId <= 0 && $userId === (int)$this->get('IDuser');
			}

			$viewerContext = ObjectVisibility::buildCurrentViewerContext($documentOrganizationId, $userId);
			return $this->canManageInOrganizationContextWithVisibilityRule(
				$organizationId, $userId, $this->getPrimaryVisibilityRuleRow(), $viewerContext, $useSessionCache
			);
		}

		public function canManageInOrganizationContextWithVisibilityRule(int $organizationId, int $userId, ?array $visibilityRule, array &$viewerContext, bool $useSessionCache = true): bool
		{
			$documentOrganizationId = (int)$this->get('IDorganization');
			if (
				$userId <= 0
				|| $organizationId !== $documentOrganizationId
				|| (function_exists('commonUserHasOrganizationAccess') && !\commonUserHasOrganizationAccess($userId, $documentOrganizationId))
				|| !\dbObject\ObjectVisibility::viewerCanAccessRule(
					$visibilityRule,
					$viewerContext,
					array(
						'organizationId' => $documentOrganizationId,
						'ownerUserId' => (int)$this->get('IDuser'),
					)
				)
			) {
				return false;
			}

			return $this->hasObjectPermission('CAN_EDIT_DOCUMENT', $userId, $useSessionCache);
		}

		public function canEditInOrganizationContextWithVisibilityRules(int $organizationId, int $userId, ?array $visibilityRule, ?array $editVisibilityRule, array &$viewerContext): bool
		{
			if ($this->canUserAccessCooperativeDocumentThroughMeeting($userId, $organizationId)) {
				return true;
			}

			$documentOrganizationId = (int)$this->get('IDorganization');
			if (
				$userId <= 0
				|| (function_exists('commonUserHasOrganizationAccess') && !\commonUserHasOrganizationAccess($userId, $documentOrganizationId))
				|| !\dbObject\ObjectVisibility::viewerCanAccessRule(
					$visibilityRule,
					$viewerContext,
					array(
						'organizationId' => $documentOrganizationId,
						'ownerUserId' => (int)$this->get('IDuser'),
					)
				)
			) {
				return false;
			}

			return \dbObject\ObjectVisibility::viewerCanAccessRule(
				$editVisibilityRule,
				$viewerContext,
				array(
					'organizationId' => $organizationId > 0 ? $organizationId : $documentOrganizationId,
					'ownerUserId' => (int)$this->get('IDuser'),
				)
			);
		}

		public function canMoveInOrganizationContext(int $organizationId, int $userId): bool
		{
			$organizationId = (int)$organizationId;
			$userId = (int)$userId;

			if ($organizationId <= 0 || $userId <= 0 || (int)$this->get('IDorganization') !== $organizationId) {
				return false;
			}
			if ($this->isPvEditor($userId) && !$this->canUserManagePvStructure($organizationId, $userId)) {
				return false;
			}

			return ($this->isPvDocument() && $this->canUserManagePvStructure($organizationId, $userId))
				|| $this->canManageInOrganizationContext($organizationId, $userId, false);
		}

		public static function getHtmlMergeEditorData(array $documentIds, int $userId, int $contextDocumentId = 0): array
		{
			$documentIds = array_values(array_unique(array_filter(array_map('intval', $documentIds), static function (int $documentId): bool {
				return $documentId > 0;
			})));
			if (count($documentIds) < 2 || $userId <= 0) {
				return array('status' => false, 'text' => self::uiMessage('selection_invalide'));
			}

			$documents = array();
			$organizationId = 0;
			$keywords = array();
			$keywordKeys = array();
			$descriptions = array();
			$visibilityRanks = array(
				\dbObject\ObjectVisibility::TYPE_EVERYONE => 0,
				\dbObject\ObjectVisibility::TYPE_ORGANIZATION => 1,
				\dbObject\ObjectVisibility::TYPE_CIRCLE => 2,
				\dbObject\ObjectVisibility::TYPE_ROLE => 3,
				\dbObject\ObjectVisibility::TYPE_SELF => 4,
			);
			$visibilityType = \dbObject\ObjectVisibility::TYPE_EVERYONE;
			$visibilityRank = $visibilityRanks[$visibilityType];
			$editVisibilityType = \dbObject\ObjectVisibility::TYPE_EVERYONE;
			$editVisibilityRank = $visibilityRanks[$editVisibilityType];
			$canDeleteSources = true;

			foreach ($documentIds as $documentId) {
				$document = new self();
				if (!$document->load($documentId) || $document->getDocumentType() !== self::TYPE_HTML) {
					return array('status' => false, 'text' => self::uiMessage('seuls_les_memos_peuvent_etre_fusionnes'));
				}

				$documentOrganizationId = (int)$document->get('IDorganization');
				if (
					$documentOrganizationId <= 0
					|| ($organizationId > 0 && $organizationId !== $documentOrganizationId)
					|| !$document->canEditInOrganizationContext($documentOrganizationId, $userId, false)
				) {
					return array('status' => false, 'text' => self::uiMessage('acces_refuse'));
				}

				$organizationId = $documentOrganizationId;
				$documents[] = $document;
				$documentVisibilityRule = $document->getPrimaryVisibilityRuleRow();
				$documentVisibilityType = \dbObject\ObjectVisibility::normalizeVisibilityType(
					(string)($documentVisibilityRule['visibility_type'] ?? \dbObject\ObjectVisibility::TYPE_ORGANIZATION)
				);
				$documentVisibilityRank = (int)($visibilityRanks[$documentVisibilityType] ?? $visibilityRanks[\dbObject\ObjectVisibility::TYPE_ORGANIZATION]);
				if ($documentVisibilityRank > $visibilityRank) {
					$visibilityRank = $documentVisibilityRank;
					$visibilityType = $documentVisibilityType;
				}
				$documentEditVisibilityRule = $document->getPrimaryEditVisibilityRuleRow();
				$documentEditVisibilityType = \dbObject\ObjectVisibility::normalizeVisibilityType(
					(string)($documentEditVisibilityRule['visibility_type'] ?? self::getDefaultEditVisibilityType())
				);
				$documentEditVisibilityRank = (int)($visibilityRanks[$documentEditVisibilityType] ?? $visibilityRanks[self::getDefaultEditVisibilityType()]);
				if ($documentEditVisibilityRank > $editVisibilityRank) {
					$editVisibilityRank = $documentEditVisibilityRank;
					$editVisibilityType = $documentEditVisibilityType;
				}
				if (!$document->canDeleteInOrganizationContext($documentOrganizationId, $userId) || !$document->canDeleteDocument(false)) {
					$canDeleteSources = false;
				}
				$description = trim((string)$document->get('description'));
				if ($description !== '') {
					$descriptions[] = $description;
				}
				foreach (preg_split('/[,;]+/', (string)$document->get('keywords')) as $keyword) {
					$keyword = trim($keyword);
					$keywordKey = mb_strtolower($keyword, 'UTF-8');
					if ($keyword !== '' && !isset($keywordKeys[$keywordKey])) {
						$keywordKeys[$keywordKey] = true;
						$keywords[] = $keyword;
					}
				}
			}

			$firstDocument = $documents[0];
			if ($contextDocumentId > 0) {
				foreach ($documents as $document) {
					if ((int)$document->getId() === $contextDocumentId) {
						$firstDocument = $document;
						break;
					}
				}
			}
			$compatibleVisibilityType = self::resolveCompatibleScopeTypeForHolonId(
				$visibilityType,
				$organizationId,
				(int)$firstDocument->get('IDholon') > 0 ? (int)$firstDocument->get('IDholon') : null,
				\dbObject\ObjectVisibility::TYPE_SELF
			);
			if ($compatibleVisibilityType !== $visibilityType) {
				$visibilityType = \dbObject\ObjectVisibility::TYPE_SELF;
			}
			$compatibleEditVisibilityType = self::resolveCompatibleScopeTypeForHolonId(
				$editVisibilityType,
				$organizationId,
				(int)$firstDocument->get('IDholon') > 0 ? (int)$firstDocument->get('IDholon') : null,
				\dbObject\ObjectVisibility::TYPE_SELF
			);
			if ($compatibleEditVisibilityType !== $editVisibilityType) {
				$editVisibilityType = \dbObject\ObjectVisibility::TYPE_SELF;
			}
			if (!self::canCreateInOrganizationContext(
				$organizationId,
				(int)$firstDocument->get('IDholon') > 0 ? (int)$firstDocument->get('IDholon') : null,
				$userId,
				(int)$firstDocument->get('IDdocument_parent'),
				false
			)) {
				return array('status' => false, 'text' => self::uiMessage('acces_refuse'));
			}

			$items = array();
			foreach ($documents as $document) {
				$items[] = array(
					'id' => (int)$document->getId(),
					'title' => trim((string)$document->get('title')),
					'description' => trim((string)$document->get('description')),
					'content' => (string)$document->get('content'),
				);
			}
			$titleSuffix = ' (' . count($documents) . ' documents fusionnés)';
			$firstTitle = trim((string)$firstDocument->get('title'));
			$mergedTitle = mb_substr($firstTitle, 0, max(1, 100 - mb_strlen($titleSuffix, 'UTF-8')), 'UTF-8') . $titleSuffix;

			return array(
				'status' => true,
				'organizationId' => $organizationId,
				'contextDocumentId' => (int)$firstDocument->getId(),
				'holonId' => (int)$firstDocument->get('IDholon'),
				'parentDocumentId' => (int)$firstDocument->get('IDdocument_parent'),
				'title' => $mergedTitle,
				'description' => implode("\n\n", $descriptions),
				'keywords' => $keywords,
				'visibilityType' => $visibilityType,
				'editVisibilityType' => $editVisibilityType,
				'canDeleteSources' => $canDeleteSources,
				'documents' => $items,
			);
		}

		public static function mergeHtmlDocumentsInOrganizationContext(
			array $documentIds,
			int $userId,
			string $title,
			array $keywords,
			int $contextDocumentId = 0,
			string $visibilityType = '',
			string $editVisibilityType = '',
			bool $keepSources = true
		): array
		{
			$mergeData = self::getHtmlMergeEditorData($documentIds, $userId, $contextDocumentId);
			if (($mergeData['status'] ?? false) !== true) {
				return $mergeData;
			}

			$title = trim($title);
			if ($title === '') {
				return array('status' => false, 'text' => self::uiMessage('le_titre_est_obligatoire'));
			}
			if (!$keepSources && empty($mergeData['canDeleteSources'])) {
				return array('status' => false, 'text' => self::uiMessage('un_ou_plusieurs_documents_source_ne_peuvent_pas_etre_supprimes'));
			}
			$visibilityType = trim($visibilityType) !== ''
				? \dbObject\ObjectVisibility::normalizeVisibilityType($visibilityType)
				: (string)$mergeData['visibilityType'];
			$editVisibilityType = trim($editVisibilityType) !== ''
				? \dbObject\ObjectVisibility::normalizeVisibilityType($editVisibilityType)
				: (string)$mergeData['editVisibilityType'];

			$normalizedKeywords = array();
			$keywordKeys = array();
			foreach ($keywords as $keyword) {
				$keyword = trim((string)$keyword);
				$keywordKey = mb_strtolower($keyword, 'UTF-8');
				if ($keyword !== '' && !isset($keywordKeys[$keywordKey])) {
					$keywordKeys[$keywordKey] = true;
					$normalizedKeywords[] = $keyword;
				}
			}

			$contentParts = array();
			foreach ($mergeData['documents'] as $document) {
				$contentParts[] = (string)($document['content'] ?? '');
			}

			$pdo = self::getPdo();
			$startedTransaction = $pdo instanceof \PDO && !$pdo->inTransaction();
			try {
				if ($startedTransaction) {
					$pdo->beginTransaction();
				}
				$mergedDocument = new self();
				$result = $mergedDocument->createInOrganizationContext(
					(int)$mergeData['organizationId'],
					(int)$mergeData['holonId'] > 0 ? (int)$mergeData['holonId'] : null,
					$userId,
					array(
						'title' => $title,
						'description' => (string)$mergeData['description'],
						'keywords' => implode(',', $normalizedKeywords),
						'content' => implode("\n<hr>\n", $contentParts),
						'document_type' => self::TYPE_HTML,
						'parent_document_id' => (int)$mergeData['parentDocumentId'],
						'visibility_type' => $visibilityType,
						'edit_visibility_type' => $editVisibilityType,
					)
				);
				if (!is_array($result) || ($result['status'] ?? false) !== true) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}
					return $result;
				}

				if (!$keepSources) {
					foreach ($mergeData['documents'] as $sourceData) {
						$sourceDocument = new self();
						if (
							!$sourceDocument->load((int)($sourceData['id'] ?? 0))
							|| !$sourceDocument->canDeleteInOrganizationContext((int)$mergeData['organizationId'], $userId)
							|| !$sourceDocument->canDeleteDocument(false)
							|| !$sourceDocument->delete()
						) {
							throw new \RuntimeException('document_merge_source_delete_failed');
						}
					}
				}

				if ($startedTransaction && $pdo->inTransaction()) {
					$pdo->commit();
				}
				$result['document'] = $mergedDocument;
				$result['sourcesDeleted'] = !$keepSources;
				return $result;
			} catch (\Throwable $exception) {
				if ($startedTransaction && $pdo instanceof \PDO && $pdo->inTransaction()) {
					$pdo->rollBack();
				}
				return array('status' => false, 'text' => self::uiMessage('impossible_de_finaliser_la_fusion_des_documents'));
			}
		}

		protected function normalizeScopeTypeForCurrentContext(string $visibilityType, string $fallbackType): string
		{
			return self::resolveCompatibleScopeTypeForHolonId(
				$visibilityType,
				(int)$this->get('IDorganization'),
				(int)$this->get('IDholon') > 0 ? (int)$this->get('IDholon') : null,
				$fallbackType
			);
		}

		protected function resolveScopeTypeInput(array $values, string $inputKey, string $fallbackType, bool $isCreate): string
		{
			$hasExplicitValue = array_key_exists($inputKey, $values)
				&& trim((string)$values[$inputKey]) !== '';
			if ($hasExplicitValue) {
				return \dbObject\ObjectVisibility::normalizeVisibilityType((string)$values[$inputKey]);
			}

			if ($isCreate) {
				// Creation resolves the final holon (including the parent folder) later.
				return \dbObject\ObjectVisibility::normalizeVisibilityType($fallbackType);
			}

			$currentRule = $inputKey === 'edit_visibility_type'
				? $this->getPrimaryEditVisibilityRuleRow()
				: $this->getPrimaryVisibilityRuleRow();

			return \dbObject\ObjectVisibility::normalizeVisibilityType(
				(string)($currentRule['visibility_type'] ?? $fallbackType)
			);
		}

		public function canViewInMemoContext(int $userId = 0, ?string $accessCode = null): bool
		{
			$userId = (int)$userId;
			$accessCode = trim((string)$accessCode);

			if ($userId > 0 && $userId === (int)$this->get('IDuser')) {
				return true;
			}

			$codeView = trim((string)$this->get('codeview'));
			if ($accessCode !== '' && $codeView !== '' && hash_equals($codeView, $accessCode)) {
				return true;
			}

			return false;
		}

		public function getAssociatedEvent()
		{
			$eventId = (int)$this->get('IDevent');
			if ($eventId <= 0) {
				return null;
			}

			$event = new \dbObject\Event();
			if (!$event->load($eventId)) {
				return null;
			}

			return $event;
		}

		/** Meeting participation grants content access, without changing document management rights. */
		public function canUserAccessCooperativeDocumentThroughMeeting(int $userId, int $organizationId): bool
		{
			if ($userId <= 0 || $organizationId <= 0 || (int)$this->get('IDorganization') !== $organizationId
				|| (int)$this->getId() <= 0 || $this->isArchived()) {
				return false;
			}
			if (!in_array($this->getDocumentType(), [
				self::TYPE_ETHERPAD, self::TYPE_ETHERCALC, self::TYPE_WHITEBOARD,
				self::TYPE_COLLABORA_DOCUMENT, self::TYPE_COLLABORA_SPREADSHEET,
				self::TYPE_COLLABORA_PRESENTATION, self::TYPE_COLLABORA_DRAWING,
			], true) && !$this->canOpenWithCollabora()) {
				return false;
			}

			$viewerContext = ObjectVisibility::buildCurrentViewerContext($organizationId, $userId);
			if ($viewerContext['type'] !== 'user' || !ObjectVisibility::viewerCanAccessRule(
				['visibility_type' => ObjectVisibility::TYPE_ORGANIZATION],
				$viewerContext,
				['organizationId' => $organizationId]
			)) {
				return false;
			}

			$event = $this->getAssociatedEvent();
			if ($event instanceof Event && $event->isVisibleToInvitationViewer($userId, $organizationId)) {
				return true;
			}
			foreach (EventSharedDocument::eventsForDocument((int)$this->getId(), $organizationId) as $event) {
				if ($event->isVisibleToInvitationViewer($userId, $organizationId)) {
					return true;
				}
			}
			return false;
		}

		public function getPvEditorPollingRevision(int $organizationId = 0): string
		{
			$documentId = (int)$this->getId();
			$organizationId = $organizationId > 0
				? $organizationId
				: (int)$this->get('IDorganization');
			if ($documentId <= 0 || $organizationId <= 0 || !$this->isPvDocument()) {
				return '';
			}

			$pointRows = self::fetchAll(
				"SELECT
					id,
					SHA2(CONCAT_WS(CHAR(31),
						COALESCE(item_type, ''),
						COALESCE(IDparent, 0),
						COALESCE(position, 0),
						COALESCE(title, ''),
						COALESCE(IDuser_author, 0),
						COALESCE(author_email, ''),
						COALESCE(IDholon_concerned, 0),
						COALESCE(content, ''),
						COALESCE(desired_duration_minutes, 0),
						COALESCE(actual_duration_minutes, 0),
						COALESCE(pointtype, ''),
						COALESCE(is_handled, 0),
						COALESCE(handled_at, ''),
						COALESCE(IDpoint_moved_to, 0),
						COALESCE(date_moved, ''),
						COALESCE(date_abandoned, ''),
						COALESCE((SELECT CONCAT_WS(CHAR(30), target.IDdocument, destination.title, COALESCE(meeting.start_at, destination.datecreation))
							FROM document_pv_point target
							INNER JOIN document destination ON destination.id = target.IDdocument
							LEFT JOIN event meeting ON meeting.id = destination.IDevent
							WHERE target.id = document_pv_point.IDpoint_moved_to AND target.active = 1
								AND destination.active = 1 AND destination.documenttype = 'pv'
								AND destination.IDorganization = :movement_organization_id), ''),
						COALESCE(is_confidential, 0),
						COALESCE(active, 1),
						COALESCE(IDuser_modification, 0)
					), 256) AS row_version,
					COALESCE(IDuser_editing, 0) AS editing_user_id,
					COALESCE(edit_lock_token, '') AS edit_lock_token,
					dateedition,
					COALESCE(IDuser_edit_takeover_request, 0) AS takeover_user_id,
					COALESCE(edit_takeover_request_token, '') AS takeover_request_token,
					COALESCE(edit_takeover_target_token, '') AS takeover_target_token,
					date_edit_takeover_request
				FROM document_pv_point
				WHERE IDdocument = :document_id
				ORDER BY id ASC",
				['document_id' => $documentId, 'movement_organization_id' => $organizationId]
			);

			$lockCutoff = time() - \dbObject\DocumentPvPoint::getEditLockTimeoutSeconds();
			foreach (is_array($pointRows) ? $pointRows : [] as &$pointRow) {
				$editingTimestamp = strtotime((string)($pointRow['dateedition'] ?? ''));
				$lockActive = (int)($pointRow['editing_user_id'] ?? 0) > 0
					&& trim((string)($pointRow['edit_lock_token'] ?? '')) !== ''
					&& $editingTimestamp !== false
					&& $editingTimestamp >= $lockCutoff;
				$pointRow['lock_user_id'] = $lockActive ? (int)$pointRow['editing_user_id'] : 0;
				$pointRow['lock_token'] = $lockActive
					? hash('sha256', (string)$pointRow['edit_lock_token'])
					: '';
				$takeoverTimestamp = strtotime((string)($pointRow['date_edit_takeover_request'] ?? ''));
				$takeoverActive = (int)($pointRow['takeover_user_id'] ?? 0) > 0
					&& trim((string)($pointRow['takeover_request_token'] ?? '')) !== ''
					&& trim((string)($pointRow['takeover_target_token'] ?? '')) !== ''
					&& $takeoverTimestamp !== false
					&& ($takeoverTimestamp + \dbObject\DocumentPvPoint::EDIT_TAKEOVER_REQUEST_TIMEOUT_SECONDS) >= time();
				$pointRow['takeover_user_id'] = $takeoverActive ? (int)$pointRow['takeover_user_id'] : 0;
				$pointRow['takeover_request'] = $takeoverActive
					? hash('sha256', (string)$pointRow['takeover_request_token'])
					: '';
				$pointRow['takeover_target'] = $takeoverActive
					? hash('sha256', (string)$pointRow['takeover_target_token'])
					: '';
				unset(
					$pointRow['editing_user_id'],
					$pointRow['edit_lock_token'],
					$pointRow['dateedition'],
					$pointRow['takeover_request_token'],
					$pointRow['takeover_target_token'],
					$pointRow['date_edit_takeover_request']
				);
			}
			unset($pointRow);

			$linkRows = self::fetchAll(
				"SELECT 'holon' AS link_type, link.IDdocument_pv_point AS point_id, link.IDholon AS target_id, COALESCE(link.position, 0) AS position
				FROM document_pv_point_holon link
				INNER JOIN document_pv_point point ON point.id = link.IDdocument_pv_point
				WHERE point.IDdocument = :document_id_holon
				UNION ALL
				SELECT 'tension' AS link_type, link.IDdocument_pv_point AS point_id, link.IDtension AS target_id, COALESCE(link.position, 0) AS position
				FROM document_pv_point_tension link
				INNER JOIN document_pv_point point ON point.id = link.IDdocument_pv_point
				WHERE point.IDdocument = :document_id_tension
				ORDER BY link_type ASC, point_id ASC, position ASC, target_id ASC",
				[
					'document_id_holon' => $documentId,
					'document_id_tension' => $documentId,
				]
			);
			$linkRows = is_array($linkRows) ? $linkRows : [];
			$tensionViewer = null;
			foreach ($linkRows as $index => $linkRow) {
				if ($linkRow['link_type'] !== 'tension') {
					continue;
				}
				$tensionViewer ??= ObjectVisibility::buildCurrentViewerContext($organizationId);
				$tension = new Tension();
				if (!$tension->load((int)$linkRow['target_id']) || !$tension->viewerCanSee($tensionViewer)) {
					unset($linkRows[$index]);
					continue;
				}
				$linkRows[$index]['title'] = (string)$tension->get('title');
			}

			$resourceType = (int)$this->get('IDevent') > 0 ? 'event' : 'document';
			$resourceId = (int)$this->get('IDevent') > 0 ? (int)$this->get('IDevent') : $documentId;
			$attendanceRows = self::fetchAll(
				"SELECT 'invitation' AS row_type, id,
					SHA2(CONCAT_WS(CHAR(31), COALESCE(invitation_type, ''), COALESCE(IDholon, 0), COALESCE(IDuser, 0), COALESCE(email, ''), COALESCE(display_name, ''), COALESCE(status, ''), COALESCE(accepted, 0), COALESCE(parameters, ''), COALESCE(active, 1)), 256) AS row_version
				FROM resource_invitation
				WHERE resource_type = :invitation_resource_type
				  AND resource_id = :invitation_resource_id
				UNION ALL
				SELECT 'attendance' AS row_type, id,
					SHA2(CONCAT_WS(CHAR(31), COALESCE(IDuser, 0), COALESCE(email, ''), COALESCE(display_name, ''), COALESCE(is_present, 0), COALESCE(active, 1)), 256) AS row_version
				FROM resource_attendance
				WHERE resource_type = :attendance_resource_type
				  AND resource_id = :attendance_resource_id
				ORDER BY row_type ASC, id ASC",
				[
					'invitation_resource_type' => $resourceType,
					'invitation_resource_id' => $resourceId,
					'attendance_resource_type' => $resourceType,
					'attendance_resource_id' => $resourceId,
				]
			);

			$discussionRows = self::fetchAll(
				"SELECT thread.subject_id,
					COALESCE(thread.active, 1) AS active,
					COUNT(message.id) AS message_count,
					COALESCE(MAX(message.id), 0) AS last_message_id
				FROM chat_thread thread
				INNER JOIN document_pv_point point
					ON point.id = thread.subject_id
				LEFT JOIN chat_message message
					ON message.IDchat_thread = thread.id
				WHERE thread.IDorganization = :organization_id
				  AND thread.subject_type = :subject_type
				  AND point.IDdocument = :document_id
				GROUP BY thread.id, thread.subject_id, thread.active
				ORDER BY thread.subject_id ASC, thread.id ASC",
				[
					'organization_id' => $organizationId,
					'subject_type' => \dbObject\ChatThread::SUBJECT_DOCUMENT_PV_POINT,
					'document_id' => $documentId,
				]
			);

			$modifiedAt = $this->get('datemodification');
			$documentState = [
				'id' => $documentId,
				'event_id' => (int)$this->get('IDevent'),
				'title' => trim((string)$this->get('title')),
				'description' => trim((string)$this->get('description')),
				'pv_stage' => $this->getPvStage(),
				'pv_editor_user_id' => $this->getPvEditorUserId(),
				'pv_editor_handover_open' => $this->isPvEditorHandoverOpen() ? 1 : 0,
				'pv_timer' => (string)$this->get('pv_timer'),
				'is_template' => $this->isPvTemplate() ? 1 : 0,
				'active' => !empty($this->get('active')) ? 1 : 0,
				'modified_at' => $modifiedAt instanceof \DateTimeInterface
					? $modifiedAt->format('Y-m-d H:i:s.u')
					: trim((string)$modifiedAt),
			];

			return hash('sha256', (string)json_encode([
				'document' => $documentState,
				'points' => is_array($pointRows) ? $pointRows : [],
				'links' => array_values($linkRows),
				'attendance' => is_array($attendanceRows) ? $attendanceRows : [],
				'discussions' => is_array($discussionRows) ? $discussionRows : [],
				'organization_history_id' => \dbObject\History::getLatestOrganizationEntryId($organizationId),
			], JSON_UNESCAPED_SLASHES));
		}

		public function getPvTimerState(): array
		{
			$state = json_decode((string)$this->get('pv_timer'), true);
			return is_array($state) ? $state : [
				'status' => 'stopped', 'mode' => 'stopwatch', 'milliseconds' => 0,
				'anchor' => 0, 'revision' => '', 'runId' => '',
			];
		}

		public function updatePvTimer(int $userId, string $command, string $revision, ?int $seconds = null, string $mode = 'countdown'): bool
		{
			if (!$this->isPvDocument() || !$this->isPvEditor($userId) || $this->isPvValidated()
				|| !in_array($command, ['play', 'pause', 'stop', 'edit'], true)
				|| ($seconds !== null && ($seconds < 0 || $seconds > 359999))
				|| !in_array($mode, ['stopwatch', 'countdown'], true)) {
				return false;
			}
			$rawState = (string)$this->get('pv_timer');
			$state = $this->getPvTimerState();
			if ($revision !== (string)$state['revision']) return false;
			$now = (int)floor(microtime(true) * 1000);
			$milliseconds = (int)$state['milliseconds'];
			if ($state['status'] === 'playing') {
				$elapsed = max(0, $now - (int)$state['anchor']);
				$milliseconds = $state['mode'] === 'countdown'
					? max(0, $milliseconds - $elapsed) : $milliseconds + $elapsed;
			}
			if ($command === 'stop') {
				$state['status'] = 'stopped';
				$state['mode'] = 'stopwatch';
				$milliseconds = 0;
			} elseif ($command === 'edit') {
				if ($seconds === null) return false;
				$milliseconds = $seconds * 1000;
				$state['mode'] = 'countdown';
				$state['runId'] = bin2hex(random_bytes(12));
			} elseif ($command === 'play') {
				if ($state['status'] === 'playing') return false;
				if ($state['status'] === 'stopped') {
					$milliseconds = ($seconds ?? 0) * 1000;
					$state['mode'] = $mode;
					$state['runId'] = bin2hex(random_bytes(12));
				}
				$state['status'] = 'playing';
			} else {
				if ($state['status'] !== 'playing') return false;
				$state['status'] = 'paused';
			}
			$state['milliseconds'] = $milliseconds;
			$state['anchor'] = $now;
			$state['revision'] = bin2hex(random_bytes(12));
			$encoded = json_encode($state, JSON_UNESCAPED_SLASHES);
			// Compare both the current editor and revision atomically: a former editor
			// or an older tab must never overwrite a handover or a newer timer action.
			if (!self::execute(
				"UPDATE document SET pv_timer = :timer WHERE id = :id AND IDuser_pv_editor = :editor
				 AND COALESCE(pv_timer, '') = COALESCE(:previous, '') AND active = 1",
				['timer' => $encoded, 'id' => (int)$this->getId(), 'editor' => $userId, 'previous' => $rawState]
			)) return false;
			$this->load((int)$this->getId(), true);
			return (string)$this->get('pv_timer') === $encoded;
		}

		public function getPvEditorUserId(): int
		{
			return $this->isPvDocument() ? (int)$this->get('IDuser_pv_editor') : 0;
		}

		public function getLastOfficialPvEditorUserId(): int
		{
			return $this->isPvDocument() ? (int)$this->get('IDuser_pv_official_editor') : 0;
		}

		public function getPvReviewEditorUserId(): int
		{
			$officialEditorUserId = $this->getLastOfficialPvEditorUserId();
			return $officialEditorUserId > 0 ? $officialEditorUserId : $this->getCreatedByUserId();
		}

		public function getPvDiscussionThread(bool $create = false, int $creatorUserId = 0)
		{
			if (!$this->isPvDocument() || (int)$this->getId() <= 0) {
				return null;
			}

			$organizationId = (int)$this->get('IDorganization');
			return $create
				? \dbObject\ChatThread::getOrCreateForSubject($organizationId, \dbObject\ChatThread::SUBJECT_DOCUMENT_PV, (int)$this->getId(), $creatorUserId, trim((string)$this->get('title')))
				: \dbObject\ChatThread::findBySubject($organizationId, \dbObject\ChatThread::SUBJECT_DOCUMENT_PV, (int)$this->getId());
		}

		public function isPvEditor(int $userId): bool
		{
			return $userId > 0 && $userId === $this->getPvEditorUserId();
		}

		public function isPvEditorHandoverOpen(): bool
		{
			return $this->isPvDocument() && (int)$this->get('pv_editor_handover_open') === 1;
		}

		public function isPvCreatorOrEditor(int $userId): bool
		{
			return $this->isPvDocument()
				&& $userId > 0
				&& ($userId === $this->getCreatedByUserId() || $this->isPvEditor($userId));
		}

		public function canUserManagePvDocument(int $userId): bool
		{
			if (!$this->isPvDocument() || $this->isPvValidated() || $userId <= 0) {
				return false;
			}
			if ($this->isPvEditor($userId)) {
				return true;
			}
			if (!$this->hasObjectPermission('CAN_EDIT_DOCUMENT', $userId)) {
				return false;
			}

			return \commonUserHasAdminOverride($userId, (int)$this->get('IDorganization'))
				|| ($this->getPvEditorUserId() <= 0 && $userId === $this->getCreatedByUserId());
		}

		public function isVisibleInDocumentsListForUser(int $userId, ?\DateTimeInterface $referenceDate = null): bool
		{
			if (!$this->isPvDocument()) {
				return true;
			}

			if ($this->isPvCreatorOrEditor($userId)) {
				return true;
			}

			$stage = $this->getPvStage();
			if (in_array($stage, [self::PV_STAGE_PREPARATION, self::PV_STAGE_MEETING], true)) {
				return $this->canUserAccessPvBeforeValidation($userId);
			}

			if (!($this->getAssociatedEvent() instanceof \dbObject\Event)) {
				return true;
			}

			if ($stage === self::PV_STAGE_REVIEW) {
				return true;
			}

			if ($this->canUserAccessPvBeforeValidation($userId)) {
				$stage = $this->getPvStage();
				return $stage === self::PV_STAGE_REVIEW || $stage === self::PV_STAGE_VALIDATED;
			}

			return $this->isPvValidated()
				&& $this->hasAssociatedEventStarted($referenceDate);
		}

		public function hasAssociatedEventStarted(?\DateTimeInterface $referenceDate = null): bool
		{
			$event = $this->getAssociatedEvent();
			$startAt = $event instanceof \dbObject\Event ? $event->get('start_at') : null;
			if (!($startAt instanceof \DateTimeInterface)) {
				return false;
			}

			if (!($referenceDate instanceof \DateTimeInterface)) {
				$timezone = $startAt->getTimezone();
				$referenceDate = $timezone instanceof \DateTimeZone
					? new \DateTimeImmutable('now', $timezone)
					: new \DateTimeImmutable('now');
			}

			return $startAt <= $referenceDate;
		}

		public function canUserPassPvMeetingVisibilityGate(int $userId, int $organizationId = 0, ?\DateTimeInterface $referenceDate = null): bool
		{
			if (!$this->isPvDocument()) {
				return true;
			}

			$organizationId = $organizationId > 0 ? (int)$organizationId : (int)$this->get('IDorganization');
			if ($organizationId <= 0 || (int)$this->get('IDorganization') !== $organizationId) {
				return false;
			}

			$stage = $this->getPvStage();
			if (in_array($stage, [self::PV_STAGE_PREPARATION, self::PV_STAGE_MEETING], true)) {
				return $this->canUserAccessPvBeforeValidation($userId, $organizationId);
			}

			if ($stage === self::PV_STAGE_REVIEW) {
				return true;
			}

			if (!($this->getAssociatedEvent() instanceof \dbObject\Event)) {
				return true;
			}

			return $this->canUserAccessPvBeforeValidation($userId, $organizationId)
				|| ($this->isPvValidated() && $this->hasAssociatedEventStarted($referenceDate));
		}

		public function canUserViewPvReadOnly(int $userId, int $organizationId = 0, ?int $holonId = null): bool
		{
			$organizationId = $organizationId > 0 ? (int)$organizationId : (int)$this->get('IDorganization');
			if (
				!$this->isPvDocument()
				|| $userId <= 0
				|| $organizationId <= 0
				|| (int)$this->get('IDorganization') !== $organizationId
				|| !in_array($this->getPvStage(), [self::PV_STAGE_REVIEW, self::PV_STAGE_VALIDATED], true)
			) {
				return false;
			}

			return $this->canUserPassPvMeetingVisibilityGate($userId, $organizationId)
				&& (
					$this->canViewInOrganizationContext($organizationId, $holonId)
					|| $this->canViewDirectlyInOrganization($organizationId)
				);
		}

		public function canUserAccessPvBeforeValidation(int $userId, int $organizationId = 0): bool
		{
			$organizationId = $organizationId > 0 ? (int)$organizationId : (int)$this->get('IDorganization');
			if (
				!$this->isPvDocument()
				|| $userId <= 0
				|| $organizationId <= 0
				|| (int)$this->get('IDorganization') !== $organizationId
			) {
				return false;
			}

			if ($this->isPvCreatorOrEditor($userId)) {
				return true;
			}

			$event = $this->getAssociatedEvent();
			if ($event instanceof \dbObject\Event) {
				return $event->isVisibleToInvitationViewer($userId, $organizationId);
			}
			if ($this->hasExplicitInvitations()) {
				return $this->isUserInvited($userId, $organizationId);
			}

			return false;
		}

		public function canUserAccessPvReview(int $userId, int $organizationId = 0): bool
		{
			$organizationId = $organizationId > 0 ? (int)$organizationId : (int)$this->get('IDorganization');
			if (
				!$this->isPvDocument()
				|| $this->getPvStage() !== self::PV_STAGE_REVIEW
				|| $userId <= 0
				|| $organizationId <= 0
				|| (int)$this->get('IDorganization') !== $organizationId
			) {
				return false;
			}

			if ($this->isPvCreatorOrEditor($userId)) {
				return true;
			}

			$event = $this->getAssociatedEvent();
			if ($event instanceof \dbObject\Event) {
				return $event->isVisibleToInvitationViewer($userId, $organizationId);
			}

			return $this->hasExplicitInvitations()
				&& $this->isUserInvited($userId, $organizationId);
		}

		public function getPvPermissionHolon(int $organizationId = 0)
		{
			$organizationId = $organizationId > 0 ? (int)$organizationId : (int)$this->get('IDorganization');
			if ($organizationId <= 0 || (int)$this->get('IDorganization') !== $organizationId) {
				return null;
			}

			$holonId = $this->getPvContextHolonId();

			return self::resolveCreationPermissionHolon($organizationId, $holonId > 0 ? $holonId : null);
		}

		public function getPvContextHolonId(): int
		{
			if (!$this->isPvDocument()) {
				return 0;
			}

			$holonId = (int)$this->get('IDholon');
			if ($holonId > 0) {
				return $holonId;
			}

			$event = $this->getAssociatedEvent();
			return $event instanceof \dbObject\Event ? (int)$event->get('IDholon') : 0;
		}

		public function canUserClaimPvEditor(int $organizationId, int $userId): bool
		{
			if (!$this->isPvDocument() || $this->isPvValidated() || $userId <= 0) {
				return false;
			}
			if ($this->getPvStage() === self::PV_STAGE_REVIEW) {
				return false;
			}

			if ($this->getPvContextHolonId() <= 0 && $userId === $this->getCreatedByUserId()) {
				return true;
			}

			$permissionHolon = $this->getPvPermissionHolon($organizationId);
			if (!($permissionHolon instanceof \dbObject\Holon)) {
				return false;
			}

			return (int)$permissionHolon->getId() > 0
				&& $permissionHolon->isAllowed('CAN_CLAIM_PV', false, $userId);
		}

		public function canUserManagePvStructure(int $organizationId, int $userId): bool
		{
			// Older PVs may not have an official editor until their first handover.
			return $this->canUserManagePvDocument($userId)
				&& (!$this->isPvEditor($userId)
					|| $this->getLastOfficialPvEditorUserId() <= 0
					|| $userId === $this->getLastOfficialPvEditorUserId()
					|| $this->canUserClaimPvEditor($organizationId, $userId));
		}

		public function canUserSendPvInvitations(int $organizationId, int $userId): bool
		{
			return $organizationId > 0
				&& (int)$this->get('IDorganization') === $organizationId
				&& in_array($this->getPvStage(), [self::PV_STAGE_PREPARATION, self::PV_STAGE_MEETING, self::PV_STAGE_REVIEW], true)
				&& $this->canUserManagePvStructure($organizationId, $userId);
		}

		public function canUserReplacePvEditor(int $organizationId, int $userId): bool
		{
			if (
				!$this->isPvDocument()
				|| $this->isPvValidated()
				|| $userId <= 0
				|| $this->getPvEditorUserId() <= 0
				|| $this->isPvEditor($userId)
				|| !$this->isPvEditorHandoverOpen()
			) {
				return false;
			}

			if ($this->canUserClaimPvEditor($organizationId, $userId)) {
				return false;
			}

			$event = $this->getAssociatedEvent();
			if ($event instanceof \dbObject\Event) {
				return $event->isVisibleToInvitationViewer($userId, $organizationId);
			}

			return $this->hasExplicitInvitations() && $this->isUserInvited($userId, $organizationId);
		}

		public function claimPvEditor(int $organizationId, int $userId): array
		{
			if (!$this->canUserClaimPvEditor($organizationId, $userId)) {
				return array('status' => false, 'text' => self::uiMessage('acces_refuse'));
			}

			$this->set('IDuser_pv_editor', $userId);
			$this->set('IDuser_pv_official_editor', $userId);
			$this->set('pv_editor_handover_open', 0);
			$this->set('IDusermodification', $userId);
			$this->set('datemodification', new \DateTimeImmutable());
			$saveResult = $this->save();
			if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
				return array('status' => false, 'text' => self::uiMessage('impossible_de_devenir_editeur_du_pv'));
			}

			$this->load((int)$this->getId());
			if (!$this->isPvEditor($userId)) {
				return array('status' => false, 'text' => self::uiMessage('le_pv_est_deja_attribue_a_une_autre_personne'));
			}

			return array('status' => true);
		}

		public function openPvEditorHandover(int $userId): array
		{
			if (!$this->isPvEditor($userId) || $this->isPvValidated() || $this->getPvStage() === self::PV_STAGE_REVIEW) {
				return array('status' => false, 'text' => self::uiMessage('acces_refuse'));
			}

			$this->set('pv_editor_handover_open', 1);
			if ($this->getLastOfficialPvEditorUserId() <= 0) {
				$this->set('IDuser_pv_official_editor', $userId);
			}
			$this->set('IDusermodification', $userId);
			$this->set('datemodification', new \DateTimeImmutable());
			$saveResult = $this->save();
			if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
				return array('status' => false, 'text' => self::uiMessage('impossible_de_passer_la_main_pour_ce_pv'));
			}

			$this->load((int)$this->getId());
			return array('status' => $this->isPvEditorHandoverOpen());
		}

		public function replacePvEditor(int $organizationId, int $userId): array
		{
			if (!$this->canUserReplacePvEditor($organizationId, $userId)) {
				return array('status' => false, 'text' => self::uiMessage('acces_refuse'));
			}

			if ($this->getLastOfficialPvEditorUserId() <= 0) {
				$this->set('IDuser_pv_official_editor', $this->getPvEditorUserId());
			}
			$this->set('IDuser_pv_editor', $userId);
			$this->set('pv_editor_handover_open', 0);
			$this->set('IDusermodification', $userId);
			$this->set('datemodification', new \DateTimeImmutable());
			$saveResult = $this->save();
			if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
				return array('status' => false, 'text' => self::uiMessage('impossible_de_remplacer_l_editeur_du_pv'));
			}

			$this->load((int)$this->getId());
			return array('status' => $this->isPvEditor($userId));
		}

		public function canUserEditPvPoint(\dbObject\DocumentPvPoint $point, int $userId): bool
		{
			if ($point->isMoved() || $point->isAbandoned()) return false;
			if (!$this->isPvDocument() || $this->isPvValidated() || (int)$point->get('IDdocument') !== (int)$this->getId()) {
				return false;
			}

			if ($this->getPvStage() === self::PV_STAGE_REVIEW) {
				return $this->canUserManagePvDocument($userId);
			}
			if ($point->isHandled()) {
				return false;
			}

			return $this->canUserManagePvDocument($userId) || $point->isEditableByUser($userId);
		}

		public function canUserProposePvPointChange(\dbObject\DocumentPvPoint $point, int $userId): bool
		{
			return $this->getPvStage() !== self::PV_STAGE_REVIEW
				&& !$point->isHandled()
				&& $this->canUserEditPvPoint($point, $userId);
		}

		public function canUserReorderPvPoints(int $userId): bool
		{
			return $this->isPvDocument() && !$this->isPvValidated() && $this->getPvStage() !== self::PV_STAGE_REVIEW && (
				$this->canUserManagePvStructure((int)$this->get('IDorganization'), $userId)
				|| ($this->getPvStage() === self::PV_STAGE_PREPARATION && !$this->isPvEditor($userId))
			);
		}

		public function canUserReorderPvItem(\dbObject\DocumentPvPoint $item, int $userId): bool
		{
			if ($item->isMoved() || $item->isAbandoned()) return false;
			if (!$this->canUserReorderPvPoints($userId) || (int)$item->get('IDdocument') !== (int)$this->getId()) {
				return false;
			}

			return $this->canUserManagePvStructure((int)$this->get('IDorganization'), $userId)
				|| (!$this->isPvEditor($userId) && !$item->isGroup() && $this->getPvStage() === self::PV_STAGE_PREPARATION && $item->isEditableByUser($userId));
		}

		public function canUserCreatePvGroups(int $userId): bool
		{
			return !$this->isPvValidated()
				&& $this->getPvStage() !== self::PV_STAGE_REVIEW
				&& $this->canUserManagePvStructure((int)$this->get('IDorganization'), $userId);
		}

		public function getInvitations(bool $activeOnly = false)
		{
			$items = new \dbObject\ArrayDocumentInvitation();
			$params = ['where' => [
				['field' => 'resource_type', 'value' => \dbObject\DocumentInvitation::resourceType()],
				['field' => 'resource_id', 'value' => (int)$this->getId()],
			]];
			if ($activeOnly) {
				$params['where'][] = ['field' => 'active', 'value' => 1];
			}
			$items->load($params);
			return $items;
		}

		public function getInvitationEntries(int $organizationId = 0): array
		{
			$organizationId = $organizationId > 0 ? $organizationId : (int)$this->get('IDorganization');
			$entries = [];
			foreach ($this->getInvitations(true) as $invitation) {
				if (!($invitation instanceof \dbObject\DocumentInvitation) || \dbObject\DocumentInvitation::normalizeStatus($invitation->get('status')) === \dbObject\DocumentInvitation::STATUS_REVOKED) {
					continue;
				}
				$type = \dbObject\DocumentInvitation::normalizeType($invitation->get('invitation_type'));
				if ($type === \dbObject\DocumentInvitation::TYPE_HOLON) {
					$holon = new \dbObject\Holon();
					if ($holon->load((int)$invitation->get('IDholon'))) {
						foreach ($holon->getAssociatedMemberUserIds(['organizationId' => $organizationId, 'skipPermissionFilter' => true]) as $userId) {
							$entries['user:' . (int)$userId] = ['userId' => (int)$userId, 'email' => '', 'displayLabel' => '', 'identityKey' => 'user:' . (int)$userId, 'accepted' => $invitation->get('accepted')];
						}
					}
					continue;
				}
				if ($type === \dbObject\DocumentInvitation::TYPE_USER) {
					$userId = (int)$invitation->get('IDuser');
					if ($userId > 0) {
						$entries['user:' . $userId] = ['userId' => $userId, 'email' => '', 'displayLabel' => trim((string)$invitation->get('display_name')), 'identityKey' => 'user:' . $userId, 'accepted' => $invitation->get('accepted')];
					}
					continue;
				}
				$email = trim(mb_strtolower((string)$invitation->get('email'), 'UTF-8'));
				if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
					$entries['email:' . $email] = ['userId' => 0, 'email' => $email, 'displayLabel' => trim((string)$invitation->get('display_name')), 'identityKey' => 'email:' . $email, 'accepted' => $invitation->get('accepted')];
				}
			}
			foreach ($entries as &$entry) {
				if ((int)$entry['userId'] > 0 && trim((string)$entry['displayLabel']) === '') {
					$entry['displayLabel'] = \dbObject\DocumentPvPoint::getUserDisplayNameForOrganization((int)$entry['userId'], $organizationId);
				}
				if (trim((string)$entry['displayLabel']) === '') {
					$entry['displayLabel'] = (string)$entry['email'];
				}
			}
			unset($entry);
			return array_values($entries);
		}

		public function getInvitationEmailRecipients(int $organizationId = 0): array
		{
			$organizationId = $organizationId > 0 ? $organizationId : (int)$this->get('IDorganization');
			$recipients = array();
			foreach ($this->getInvitationEntries($organizationId) as $entry) {
				$userId = (int)($entry['userId'] ?? 0);
				$email = trim(mb_strtolower((string)($entry['email'] ?? ''), 'UTF-8'));
				if ($userId > 0) {
					$user = new \dbObject\User();
					if ($user->load($userId)) {
						$email = trim(mb_strtolower((string)$user->getScopedEmail($organizationId), 'UTF-8'));
					}
				}

				if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
					continue;
				}

				$recipients[$email] = array(
					'email' => $email,
					'display_name' => trim((string)($entry['displayLabel'] ?? '')),
					'user_id' => $userId,
				);
			}

			return array_values($recipients);
		}

		public function hasExplicitInvitations(): bool
		{
			foreach ($this->getInvitations(true) as $invitation) {
				if (
					$invitation instanceof \dbObject\DocumentInvitation
					&& \dbObject\DocumentInvitation::normalizeStatus($invitation->get('status')) !== \dbObject\DocumentInvitation::STATUS_REVOKED
				) {
					return true;
				}
			}
			return false;
		}

		public function isUserInvited(int $userId, int $organizationId = 0): bool
		{
			if ($userId <= 0) {
				return false;
			}
			$organizationId = $organizationId > 0 ? $organizationId : (int)$this->get('IDorganization');
			$userEmails = array();
			$user = new \dbObject\User();
			if ($user->load($userId)) {
				$email = trim(mb_strtolower((string)$user->get('email'), 'UTF-8'));
				if ($email !== '') {
					$userEmails[$email] = true;
				}
			}
			$membership = new \dbObject\UserOrganization();
			if ($membership->load([['IDorganization', $organizationId], ['IDuser', $userId]])) {
				$email = trim(mb_strtolower((string)$membership->get('email'), 'UTF-8'));
				if ($email !== '') {
					$userEmails[$email] = true;
				}
			}
			foreach ($this->getInvitationEntries($organizationId) as $entry) {
				if ((int)($entry['userId'] ?? 0) === $userId) {
					return true;
				}
				$email = trim(mb_strtolower((string)($entry['email'] ?? ''), 'UTF-8'));
				if ($email !== '' && isset($userEmails[$email])) {
					return true;
				}
			}
			return false;
		}

		public function getInvitationAttendanceEntries(int $organizationId = 0): array
		{
			$entries = $this->getInvitationEntries($organizationId);
			foreach ($entries as &$entry) {
				$attendance = new \dbObject\DocumentAttendance();
				$conditions = [
					['resource_type', \dbObject\DocumentAttendance::resourceType()],
					['resource_id', (int)$this->getId()],
				];
				$conditions[] = (int)($entry['userId'] ?? 0) > 0
					? ['IDuser', (int)$entry['userId']]
					: ['email', (string)($entry['email'] ?? '')];
				$loaded = $attendance->load($conditions);
				$entry['isPresent'] = $loaded ? !empty($attendance->get('is_present')) : $entry['accepted'] === 1 || $entry['accepted'] === '1';
			}
			unset($entry);
			return $entries;
		}

		public function setInvitationAttendance(int $organizationId, int $checkedByUserId, string $identityKey, bool $isPresent): array
		{
			foreach ($this->getInvitationEntries($organizationId) as $entry) {
				if ((string)($entry['identityKey'] ?? '') !== $identityKey) {
					continue;
				}
				$userId = (int)($entry['userId'] ?? 0);
				$attendance = new \dbObject\DocumentAttendance();
				$conditions = [
					['resource_type', \dbObject\DocumentAttendance::resourceType()],
					['resource_id', (int)$this->getId()],
					$userId > 0 ? ['IDuser', $userId] : ['email', (string)($entry['email'] ?? '')],
				];
				if (!$attendance->load($conditions)) {
					$attendance->set('IDdocument', (int)$this->getId());
					$attendance->set('IDuser', $userId > 0 ? $userId : null);
					$attendance->set('email', $userId > 0 ? null : (string)($entry['email'] ?? ''));
				}
				$attendance->set('display_name', (string)($entry['displayLabel'] ?? ''));
				$attendance->set('is_present', $isPresent ? 1 : 0);
				$attendance->set('IDuser_checked_by', $checkedByUserId);
				$attendance->set('checked_at', new \DateTimeImmutable());
				$attendance->set('active', 1);
				$saveResult = $attendance->save();
				if (is_array($saveResult) && !empty($saveResult['status'])) {
					foreach ($this->getInvitations(true) as $invitation) {
						if ($invitation instanceof \dbObject\DocumentInvitation && $invitation->getIdentityKey() === $identityKey) {
							$invitation->set('accepted', $isPresent ? 1 : 0);
							$invitation->save();
							break;
						}
					}
				}
				return $saveResult;
			}
			return ['status' => false, 'text' => self::uiMessage('participant_introuvable')];
		}

		public function getPvReferenceIdentities(int $viewerUserId, array $additionalUserIds = []): array
		{
			if (!$this->isPvDocument() || $viewerUserId <= 0) return [];
			$organizationId = (int)$this->get('IDorganization');
			$event = $this->getAssociatedEvent();
			$entries = $event instanceof Event
				? $event->getAttendanceEntries($organizationId)
				: $this->getInvitationEntries($organizationId);
			$userIds = [$viewerUserId => $viewerUserId];
			foreach ($additionalUserIds as $userId) {
				if ((int)$userId > 0) $userIds[(int)$userId] = (int)$userId;
			}
			$identities = [];
			foreach ($entries as $index => $entry) {
				$userId = (int)($entry['userId'] ?? 0);
				if ($userId > 0) {
					$userIds[$userId] = $userId;
					continue;
				}
				$label = trim((string)($entry['displayLabel'] ?? ''));
				if ($label !== '' && !str_contains($label, '@')) {
					$identities[] = ['key' => 'external:' . $index, 'fullName' => $label];
				}
			}
			foreach ($userIds as $userId) {
				$user = new User();
				if (!$user->load($userId)) continue;
				$firstname = trim((string)$user->get('firstname'));
				$lastname = trim((string)$user->get('lastname'));
				$identities[] = [
					'key' => 'user:' . $userId,
					'firstname' => $firstname,
					'fullName' => $firstname !== '' && $lastname !== '' ? $firstname . ' ' . $lastname : '',
					'username' => $user->getScopedUsername($organizationId),
				];
			}
			return $identities;
		}

		private static function normalizePvReferenceAlias(string $value): string
		{
			if (class_exists(\Normalizer::class)) $value = \Normalizer::normalize($value, \Normalizer::FORM_C);
			return trim((string)preg_replace('/\s+/u', ' ', mb_strtolower($value, 'UTF-8')));
		}

		/** Keep inline formatting continuous without joining distinct paragraphs. */
		private static function getPvReferenceNodeText(\Dom\Node $node): string
		{
			if ($node instanceof \Dom\Text) return $node->textContent;
			if (!($node instanceof \Dom\Element)) return '';
			$tag = strtolower($node->localName);
			$style = (string)$node->getAttribute('style');
			if (in_array($tag, ['script', 'style', 'template', 'textarea', 'input', 'select'], true)
				|| $node->hasAttribute('hidden') || $node->getAttribute('aria-hidden') === 'true'
				|| preg_match('/(?:^|;)\s*(?:display\s*:\s*none|visibility\s*:\s*(?:hidden|collapse)|opacity\s*:\s*0(?:\.0*)?)\s*(?:!important\s*)?(?:;|$)/i', $style)) return "\0";
			$block = in_array($tag, ['p', 'div', 'li', 'br', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'tr', 'td', 'th', 'section', 'article', 'blockquote'], true);
			$text = $block ? "\0" : '';
			foreach ($node->childNodes as $child) $text .= self::getPvReferenceNodeText($child);
			return $text . ($block ? "\0" : '');
		}

		/** Resolve references in each recipient's readable report, using the navigator's alias precedence. */
		public function getPvReferencedUserIds(array $userIds): array
		{
			$userIds = array_values(array_unique(array_filter(array_map('intval', $userIds), static fn(int $id): bool => $id > 0)));
			if (!$this->isPvDocument() || !$userIds) return [];
			$aliases = [];
			foreach ($this->getPvReferenceIdentities($userIds[0], $userIds) as $identity) {
				foreach (['username', 'fullName', 'firstname'] as $field) {
					$key = self::normalizePvReferenceAlias((string)($identity[$field] ?? ''));
					if ($key === '') continue;
					$aliases[$key][$field === 'firstname' ? 'firstnames' : 'strong'][$identity['key']] = true;
				}
			}
			if (!$aliases) return [];
			uksort($aliases, static fn(string $left, string $right): int => mb_strlen($right, 'UTF-8') <=> mb_strlen($left, 'UTF-8'));
			$choices = array_map(static fn(string $alias): string => str_replace(' ', '\s+', preg_quote($alias, '~')), array_keys($aliases));
			$pattern = '~(?<![\p{L}\p{M}\p{N}_.+@-])@(' . implode('|', $choices) . ')(?![\p{L}\p{M}\p{N}_@-]|\.[\p{L}\p{N}])~iu';
			$fieldClasses = ['omo-document-pv__point-title', 'omo-document-pv__point-content', 'omo-document-pv__group-title', 'common-pv-report__title'];
			$query = '//*[' . implode(' or ', array_map(static fn(string $class): string =>
				'contains(concat(" ", normalize-space(@class), " "), " ' . $class . ' ")', $fieldClasses)) . ']';
			$referencedUserIds = [];
			foreach ($userIds as $userId) {
				$html = $this->getReaderContent($userId);
				$dom = \Dom\HTMLDocument::createFromString('<!doctype html><html><body>' . $html . '</body></html>', LIBXML_NOERROR, 'UTF-8');
				$xpath = new \Dom\XPath($dom);
				$text = (string)$this->get('title') . "\0" . (string)$this->get('description');
				foreach ($xpath->query($query) as $field) $text .= "\0" . self::getPvReferenceNodeText($field);
				if (class_exists(\Normalizer::class)) $text = \Normalizer::normalize($text, \Normalizer::FORM_C);
				preg_match_all($pattern, $text, $matches);
				foreach ($matches[1] as $match) {
					$alias = $aliases[self::normalizePvReferenceAlias($match)] ?? [];
					$recipients = $alias['strong'] ?? ($alias['firstnames'] ?? []);
					if (isset($recipients['user:' . $userId])) {
						$referencedUserIds[] = $userId;
						break;
					}
				}
			}
			return $referencedUserIds;
		}

		public function getPvPointAuthorOptions(int $organizationId = 0): array
		{
			$organizationId = $organizationId > 0 ? (int)$organizationId : (int)$this->get('IDorganization');
			if (!$this->isPvDocument() || $organizationId <= 0) {
				return array();
			}

			$userIds = array();
			$externalAuthors = array();
			$event = $this->getAssociatedEvent();
			if ($event instanceof \dbObject\Event) {
				foreach ($event->getAttendanceEntries($organizationId) as $entry) {
					$userId = (int)($entry['userId'] ?? 0);
					if ($userId > 0) {
						$userIds[$userId] = $userId;
						continue;
					}

					$email = trim(mb_strtolower((string)($entry['email'] ?? ''), 'UTF-8'));
					if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
						$label = trim((string)($entry['displayLabel'] ?? ''));
						$externalAuthors[$email] = $label !== '' && $label !== $email
							? ($label . ' (' . $email . ')')
							: $email;
					}
				}
			} elseif (count($this->getInvitationEntries($organizationId)) > 0) {
				foreach ($this->getInvitationEntries($organizationId) as $entry) {
					$userId = (int)($entry['userId'] ?? 0);
					if ($userId > 0) {
						$userIds[$userId] = $userId;
						continue;
					}
					$email = trim(mb_strtolower((string)($entry['email'] ?? ''), 'UTF-8'));
					if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
						$externalAuthors[$email] = trim((string)($entry['displayLabel'] ?? '')) ?: $email;
					}
				}
			} else {
				$memberships = new \dbObject\ArrayUserOrganization();
				$memberships->loadActiveForOrganization($organizationId);
				foreach ($memberships as $membership) {
					if ($membership instanceof \dbObject\UserOrganization) {
						$userId = (int)$membership->get('IDuser');
						if ($userId > 0) {
							$userIds[$userId] = $userId;
						}
					}
				}
			}

			$authorRows = self::fetchAll(
				'SELECT DISTINCT IDuser_author, author_email FROM document_pv_point WHERE IDdocument = :document_id',
				array('document_id' => (int)$this->getId())
			);
			foreach ((array)$authorRows as $row) {
				$userId = (int)($row['IDuser_author'] ?? 0);
				if ($userId > 0) {
					$userIds[$userId] = $userId;
				}

				$email = trim(mb_strtolower((string)($row['author_email'] ?? ''), 'UTF-8'));
				if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && !isset($externalAuthors[$email])) {
					$externalAuthors[$email] = $email;
				}
			}

			$creatorId = (int)$this->get('IDuser');
			if ($creatorId > 0) {
				$userIds[$creatorId] = $creatorId;
			}

			$options = array();
			foreach ($userIds as $userId) {
				$label = \dbObject\DocumentPvPoint::getUserDisplayNameForOrganization($userId, $organizationId);
				if ($label !== '') {
					$options[] = array(
						'value' => 'user:' . $userId,
						'userId' => $userId,
						'email' => '',
						'label' => $label,
					);
				}
			}

			foreach ($externalAuthors as $email => $label) {
				$options[] = array(
					'value' => 'email:' . $email,
					'userId' => 0,
					'email' => $email,
					'label' => $label,
				);
			}

			usort($options, static function (array $left, array $right): int {
				return strcasecmp((string)$left['label'], (string)$right['label']);
			});
			return $options;
		}

		public function canUserPrepareUpcomingPv(int $userId = 0, int $organizationId = 0): bool
		{
			$userId = (int)$userId;
			$organizationId = $organizationId > 0
				? (int)$organizationId
				: (int)$this->get('IDorganization');

			if (
				!$this->isPvDocument()
				|| $userId <= 0
				|| $organizationId <= 0
				|| (int)$this->get('IDorganization') !== $organizationId
			) {
				return false;
			}

			$event = $this->getAssociatedEvent();
			if (!($event instanceof \dbObject\Event) || !$event->isUpcoming()) {
				return false;
			}

			if ($this->canEditInOrganizationContext($organizationId, $userId, false)) {
				return true;
			}

			return $event->canUserPrepareUpcomingPv($userId, $organizationId);
		}

		public function canUserOpenPvEditor(int $userId = 0, int $organizationId = 0): bool
		{
			$userId = (int)$userId;
			$organizationId = $organizationId > 0
				? (int)$organizationId
				: (int)$this->get('IDorganization');

			if (
				!$this->isPvDocument()
				|| $userId <= 0
				|| $organizationId <= 0
				|| (int)$this->get('IDorganization') !== $organizationId
			) {
				return false;
			}

			if ($this->isPvValidated()) {
				return false;
			}

			$stage = $this->getPvStage();
			if (in_array($stage, [self::PV_STAGE_PREPARATION, self::PV_STAGE_MEETING], true)
				&& !$this->canUserAccessPvBeforeValidation($userId, $organizationId)) {
				return false;
			}

			if ($stage === self::PV_STAGE_REVIEW
				&& !$this->canUserAccessPvReview($userId, $organizationId)) {
				return false;
			}

			$event = $this->getAssociatedEvent();
			if ($event instanceof \dbObject\Event && !$this->canUserAccessPvBeforeValidation($userId, $organizationId)) {
				return false;
			}

			if ($this->canUserManagePvDocument($userId) || $this->canEditInOrganizationContext($organizationId, $userId, false)) {
				return true;
			}

			if ($event instanceof \dbObject\Event) {
				return $this->canUserAccessPvBeforeValidation($userId, $organizationId);
			}
			if ($this->hasExplicitInvitations()) {
				return $this->isUserInvited($userId, $organizationId);
			}

			return $this->canViewDirectlyInOrganization($organizationId);
		}

		public function hasUpcomingAssociatedEvent(): bool
		{
			if (!$this->isPvDocument()) {
				return false;
			}

			$event = $this->getAssociatedEvent();
			return $event instanceof \dbObject\Event && $event->isUpcoming();
		}

		public function buildPvEditorUrl(int $organizationId = 0): string
		{
			$organizationId = $organizationId > 0
				? (int)$organizationId
				: (int)$this->get('IDorganization');

			if (!$this->isPvDocument() || (int)$this->getId() <= 0 || $organizationId <= 0) {
				return '';
			}

			return '/omo/api/documents/pv/editor.php?id='
				. rawurlencode((string)(int)$this->getId())
				. '&oid='
				. rawurlencode((string)$organizationId);
		}

		public function buildUpcomingPvEditorUrl(int $organizationId = 0): string
		{
			return $this->buildPvEditorUrl($organizationId);
		}

		public function isFolder(): bool
		{
			return (bool)$this->get('estDossier');
		}

		public static function normalizeDocumentType($rawType, bool $isFolder = false): string
		{
			$documentType = trim(mb_strtolower((string)$rawType, 'UTF-8'));
			if ($isFolder && $documentType !== self::TYPE_NEXTCLOUD_FOLDER) {
				return self::TYPE_FOLDER;
			}

			if ($documentType === self::TYPE_NEXTCLOUD_FOLDER) {
				return self::TYPE_NEXTCLOUD_FOLDER;
			}
			if ($documentType === self::TYPE_EXTERNAL_LINK) {
				return self::TYPE_EXTERNAL_LINK;
			}

			if ($documentType === self::TYPE_UPLOADED_FILE) {
				return self::TYPE_UPLOADED_FILE;
			}

			if ($documentType === self::TYPE_PV) {
				return self::TYPE_PV;
			}

			if ($documentType === self::TYPE_ETHERPAD) {
				return self::TYPE_ETHERPAD;
			}

			if ($documentType === self::TYPE_ETHERCALC) {
				return self::TYPE_ETHERCALC;
			}

			if ($documentType === self::TYPE_COLLABORA_DOCUMENT) {
				return self::TYPE_COLLABORA_DOCUMENT;
			}

			if ($documentType === self::TYPE_COLLABORA_SPREADSHEET) {
				return self::TYPE_COLLABORA_SPREADSHEET;
			}

			if ($documentType === self::TYPE_COLLABORA_PRESENTATION) {
				return self::TYPE_COLLABORA_PRESENTATION;
			}

			if ($documentType === self::TYPE_COLLABORA_DRAWING) {
				return self::TYPE_COLLABORA_DRAWING;
			}

			if ($documentType === self::TYPE_WHITEBOARD) {
				return self::TYPE_WHITEBOARD;
			}

			return self::TYPE_HTML;
		}

		public static function getPvStageOptions(): array
		{
			return [
				self::PV_STAGE_PREPARATION => self::uiMessage('copy.preparation'),
				self::PV_STAGE_MEETING => self::uiMessage('copy.reunion'),
				self::PV_STAGE_REVIEW => self::uiMessage('option.relecture'),
				self::PV_STAGE_VALIDATED => self::uiMessage('option.valide'),
			];
		}

		public static function normalizePvStage($rawStage): string
		{
			$stage = trim(mb_strtolower((string)$rawStage, 'UTF-8'));
			$options = self::getPvStageOptions();
			if (isset($options[$stage])) {
				return $stage;
			}

			return self::PV_STAGE_PREPARATION;
		}

		public function getPvStage(): string
		{
			if (!$this->isPvDocument()) {
				return '';
			}

			return self::normalizePvStage($this->get('pvstage'));
		}

		public function getPvStageLabel(): string
		{
			$stage = $this->getPvStage();
			$options = self::getPvStageOptions();
			return (string)($options[$stage] ?? $options[self::PV_STAGE_PREPARATION]);
		}

		public function isPvValidated(): bool
		{
			return $this->isPvDocument() && $this->getPvStage() === self::PV_STAGE_VALIDATED;
		}

		public function getPvReviewDeadline(): ?\DateTimeImmutable
		{
			if (!$this->isPvDocument() || $this->getPvStage() !== self::PV_STAGE_REVIEW) return null;
			$startedAt = $this->get('pv_review_started_at');
			if (!($startedAt instanceof \DateTimeInterface)) {
				$event = $this->getAssociatedEvent();
				$startedAt = $event instanceof Event && (int)$event->get('IDorganization') === (int)$this->get('IDorganization')
					? $event->get('end_at') : null;
			}
			if (!($startedAt instanceof \DateTimeInterface)) return null;
			$organization = new Organization();
			if (!$organization->load((int)$this->get('IDorganization'))) return null;
			return \DateTimeImmutable::createFromInterface($startedAt)->modify('+' . $organization->getPvDocumentSettings()['reviewDays'] . ' days');
		}

		/** Include absent invitees when preparing reference-aware review recipients. */
		public function getPvStageNotificationAudience(string $stage, bool $includeAbsent = false): array
		{
			$oid = (int)$this->get('IDorganization');
			$event = $this->getAssociatedEvent();
			if ($event instanceof Event && (int)$event->get('IDorganization') !== $oid) return [];
			$entries = $event instanceof Event ? $event->getAttendanceEntries($oid) : $this->getInvitationAttendanceEntries($oid);
			return array_values(array_filter($entries, static fn(array $entry): bool =>
				$includeAbsent || $stage === self::PV_STAGE_VALIDATED || !empty($entry['isPresent'])));
		}

		private function persistPvStage(string $nextStage, int $userId, \DateTimeImmutable $now): array
		{
			if ($this->getPvStage() === $nextStage) return ['status' => true, 'id' => $this->getId()];
			if (in_array($nextStage, [self::PV_STAGE_REVIEW, self::PV_STAGE_VALIDATED], true)) {
				$event = $this->getAssociatedEvent();
				if ($event instanceof Event && (int)$event->get('IDeventrecurrence') > 0 && !$event->freezeInvitationParticipants()) {
					return ['status' => false, 'text' => self::uiMessage('impossible_de_conserver_les_participants_de_la_reunion')];
				}
				DocumentPvPoint::reorderByHandledTimeForDocument((int)$this->getId(), $userId);
			}
			if ($nextStage === self::PV_STAGE_REVIEW) {
				$reviewEditorUserId = $this->getPvReviewEditorUserId();
				if ($reviewEditorUserId > 0) $this->set('IDuser_pv_editor', $reviewEditorUserId);
				$this->set('pv_editor_handover_open', 0);
				$this->set('pv_review_started_at', $now);
			} elseif ($nextStage !== self::PV_STAGE_VALIDATED) {
				$this->set('pv_review_started_at', null);
			}
			$this->set('pvstage', $nextStage);
			$this->set('IDusermodification', $userId > 0 ? $userId : null);
			$this->set('datemodification', $now);
			$result = $this->save();
			if (!empty($result['status']) && in_array($nextStage, [self::PV_STAGE_REVIEW, self::PV_STAGE_VALIDATED], true)) {
				DocumentPvNotification::enqueue($this, $nextStage, $now, $userId === 0);
			}
			return $result;
		}

		public static function closeDuePvReviewsBatch(int $limit = 200, ?\DateTimeImmutable $now = null, int $organizationId = 0): int
		{
			$now ??= new \DateTimeImmutable();
			$pdo = self::getPdo();
			$closed = 0;
			// Process only committed documents; notification delivery runs after these transactions.
			if ($pdo->inTransaction()) return 0;
			$params = ['type' => self::TYPE_PV, 'stage' => self::PV_STAGE_REVIEW, 'earliest' => $now->modify('-1 day')->format('Y-m-d H:i:s')];
			$organizationFilter = '';
			if ($organizationId > 0) { $organizationFilter = ' AND d.IDorganization = :oid'; $params['oid'] = $organizationId; }
			$rows = self::fetchAll('SELECT d.id FROM document d
				LEFT JOIN event e ON e.id = d.IDevent AND e.IDorganization = d.IDorganization
				WHERE d.documenttype = :type AND d.pvstage = :stage AND d.active = 1 AND COALESCE(d.is_template, 0) = 0
				AND COALESCE(d.pv_review_started_at, e.end_at) <= :earliest
				AND NOT ' . Holon::archivedContextSql('d.IDholon') . $organizationFilter . '
				ORDER BY COALESCE(d.pv_review_started_at, e.end_at), d.id', $params);
			foreach ($rows ?: [] as $row) {
				if ($closed >= max(1, $limit)) break;
				try {
					$pdo->beginTransaction();
					$locked = self::fetchRow('SELECT * FROM document WHERE id = :id FOR UPDATE', ['id' => (int)$row['id']]);
					$document = new self();
					if (!$locked || !$document->hydrateFromDatabaseRow($locked, true) || $document->isArchived()) { $pdo->rollBack(); continue; }
					$deadline = $document->getPvReviewDeadline();
					if (!$deadline || $deadline > $now || $document->isDocumentTemplate()) { $pdo->rollBack(); continue; }
					$result = $document->persistPvStage(self::PV_STAGE_VALIDATED, 0, $now);
					if (empty($result['status'])) throw new \RuntimeException((string)($result['text'] ?? 'PV closure failed'));
					$pdo->commit();
					$closed++;
				} catch (\Throwable $exception) {
					if ($pdo->inTransaction()) $pdo->rollBack();
					error_log('OMO PV automatic closure ' . (int)$row['id'] . ' failed: ' . $exception->getMessage());
				}
			}
			return $closed;
		}

		public function canManagePvStage(int $organizationId = 0, ?int $userId = null): bool
		{
			if (!$this->isPvDocument() || $this->isPvValidated()) {
				return false;
			}

			$organizationId = $organizationId > 0
				? (int)$organizationId
				: (int)$this->get('IDorganization');

			if ($organizationId <= 0 || (int)$this->get('IDorganization') !== $organizationId) {
				return false;
			}

			$resolvedUserId = $userId !== null
				? (int)$userId
				: (
					function_exists('commonGetCurrentUserId')
						? (int)\commonGetCurrentUserId()
						: (int)($_SESSION['currentUser'] ?? 0)
				);

			return $this->canUserManagePvStructure($organizationId, $resolvedUserId);
		}

		public function updatePvStageInOrganizationContext(int $organizationId, int $userId, string $stage): array
		{
			$organizationId = (int)$organizationId;
			$userId = (int)$userId;

			if ((int)$this->getId() <= 0 || !$this->isPvDocument()) {
				return [
					'status' => false,
					'text' => self::uiMessage('document_pv_introuvable'),
				];
			}

			if (!$this->canManagePvStage($organizationId, $userId)) {
				return [
					'status' => false,
					'text' => self::uiMessage('acces_refuse'),
				];
			}

			$pdo = self::getPdo();
			if (!$pdo) return ['status' => false, 'text' => self::uiMessage('base_de_donnees_indisponible')];
			$ownsTransaction = !$pdo->inTransaction();
			try {
				if ($ownsTransaction) $pdo->beginTransaction();
				$row = self::fetchRow('SELECT * FROM document WHERE id = :id FOR UPDATE', ['id' => (int)$this->getId()]);
				if (!$row || !$this->hydrateFromDatabaseRow($row, true) || !$this->canManagePvStage($organizationId, $userId)) {
					if ($ownsTransaction) $pdo->rollBack();
					return ['status' => false, 'text' => self::uiMessage('acces_refuse')];
				}
				$result = $this->persistPvStage(self::normalizePvStage($stage), $userId, new \DateTimeImmutable());
				if ($ownsTransaction) {
					if (!empty($result['status'])) $pdo->commit();
					else $pdo->rollBack();
				}
				if ($ownsTransaction && !empty($result['status'])) {
					try { DocumentPvNotification::processPending(20, (int)$this->getId()); }
					catch (\Throwable $exception) { error_log('OMO PV notification dispatch failed: ' . $exception->getMessage()); }
				}
				return $result;
			} catch (\Throwable $exception) {
				if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
				throw $exception;
			}
		}

		public static function getDocumentTypeCatalog(): array
		{
			return array(
				self::TYPE_HTML => self::uiMessage('copy.memo'),
				self::TYPE_EXTERNAL_LINK => self::uiMessage('option.lien_externe'),
				self::TYPE_UPLOADED_FILE => self::uiMessage('copy.telechargement'),
				self::TYPE_FOLDER => self::uiMessage('option.dossier'),
				self::TYPE_NEXTCLOUD_FOLDER => self::uiMessage('option.dossier_nextcloud'),
				self::TYPE_PV => self::uiMessage('option.pv'),
				self::TYPE_ETHERPAD => self::uiMessage('option.pad_cooperatif'),
				self::TYPE_ETHERCALC => self::uiMessage('option.tableur_collaboratif'),
				self::TYPE_COLLABORA_DOCUMENT => self::uiMessage('option.document_cooperatif'),
				self::TYPE_COLLABORA_SPREADSHEET => self::uiMessage('option.classeur_collaboratif'),
				self::TYPE_COLLABORA_PRESENTATION => self::uiMessage('option.presentation_collaborative'),
				self::TYPE_COLLABORA_DRAWING => self::uiMessage('option.dessin_collaboratif'),
				self::TYPE_WHITEBOARD => self::uiMessage('option.tableau_blanc_collaboratif'),
			);
		}

		public function getDocumentType(): string
		{
			return self::normalizeDocumentType($this->get('documenttype'), $this->isFolder());
		}

		public function getDocumentTypeLabel(): string
		{
			$catalog = self::getDocumentTypeCatalog();
			$documentType = $this->getDocumentType();
			return (string)($catalog[$documentType] ?? $catalog[self::TYPE_HTML]);
		}

		public function isExternalLink(): bool
		{
			return $this->getDocumentType() === self::TYPE_EXTERNAL_LINK;
		}

		public function isNextcloudFolder(): bool
		{
			return $this->isFolder() && $this->getDocumentType() === self::TYPE_NEXTCLOUD_FOLDER;
		}

		public static function normalizeNextcloudFolderPath($path): string
		{
			$path = trim(str_replace('\\', '/', (string)$path));
			if ($path === '') {
				return '';
			}

			$segments = array();
			foreach (explode('/', trim($path, '/')) as $segment) {
				$segment = trim(rawurldecode($segment));
				if ($segment === '' || $segment === '.') {
					continue;
				}
				if ($segment === '..' || str_contains($segment, "\0")) {
					return '';
				}
				$segments[] = $segment;
			}

			return implode('/', $segments);
		}

		public function getNextcloudFolderPath(): string
		{
			return $this->isNextcloudFolder()
				? self::normalizeNextcloudFolderPath($this->get('nextcloudfolderpath'))
				: '';
		}

		public function getNextcloudFolderFileId(): string
		{
			return $this->isNextcloudFolder()
				? trim((string)$this->get('nextcloudfolderfileid'))
				: '';
		}

		public function buildNextcloudFolderRemotePath(\dbObject\Organization $organization, string $childPath = ''): string
		{
			if (!$this->isNextcloudFolder()) {
				return '';
			}

			$config = $organization->getNextcloudDocumentsConfig();
			$baseParts = array_filter(array(
				self::normalizeNextcloudFolderPath($config['folder'] ?? ''),
				$this->getNextcloudFolderPath(),
				self::normalizeNextcloudFolderPath($childPath),
			), static function ($part): bool {
				return $part !== '';
			});

			return implode('/', $baseParts);
		}

		public function isNextcloudFolderRemotePathAllowed(\dbObject\Organization $organization, string $remotePath): bool
		{
			$remotePath = self::normalizeNextcloudFolderPath($remotePath);
			$basePath = $this->buildNextcloudFolderRemotePath($organization);
			return $remotePath !== ''
				&& $basePath !== ''
				&& ($remotePath === $basePath || str_starts_with($remotePath, $basePath . '/'));
		}

		public function resolveNextcloudFolderLocation(\dbObject\Organization $organization): array
		{
			if (!$this->isNextcloudFolder() || !$organization->hasNextcloudDocumentStorage()) {
				return array('status' => false, 'text' => self::uiMessage('le_dossier_nextcloud_est_indisponible'));
			}

			$currentRelativePath = $this->getNextcloudFolderPath();
			$currentRemotePath = $this->buildNextcloudFolderRemotePath($organization);
			$storedFileId = $this->getNextcloudFolderFileId();
			$currentLocation = $currentRemotePath !== ''
				? $organization->getNextcloudDocumentsDirectoryInfo($currentRemotePath)
				: array('status' => false, 'text' => self::uiMessage('chemin_nextcloud_invalide'));

			if (
				!empty($currentLocation['status'])
				&& !empty($currentLocation['isFolder'])
				&& (
					$storedFileId === ''
					|| trim((string)($currentLocation['fileId'] ?? '')) === ''
					|| (string)($currentLocation['fileId'] ?? '') === $storedFileId
				)
			) {
				return array(
					'status' => true,
					'relativePath' => $currentRelativePath,
					'remotePath' => $currentRemotePath,
					'fileId' => trim((string)($currentLocation['fileId'] ?? '')),
				);
			}

			if ($storedFileId === '') {
				return array(
					'status' => false,
					'text' => trim((string)($currentLocation['text'] ?? 'Le dossier NextCloud est introuvable.')),
				);
			}

			$locatedFolder = $organization->findNextcloudDocumentsPathByFileId($storedFileId);
			$locatedRemotePath = self::normalizeNextcloudFolderPath($locatedFolder['path'] ?? '');
			$configFolder = self::normalizeNextcloudFolderPath(($organization->getNextcloudDocumentsConfig()['folder'] ?? ''));
			$relativePath = $configFolder === ''
				? $locatedRemotePath
				: (
					str_starts_with($locatedRemotePath, $configFolder . '/')
						? substr($locatedRemotePath, strlen($configFolder) + 1)
						: ''
				);
			if (empty($locatedFolder['status']) || empty($locatedFolder['isFolder']) || $relativePath === '') {
				return array(
					'status' => false,
					'text' => trim((string)($locatedFolder['text'] ?? self::uiMessage('copy.le_dossier_nextcloud_est_introuvable_ou_a_quitte_le_dossier_configure'))),
				);
			}

			return array(
				'status' => true,
				'relativePath' => $relativePath,
				'remotePath' => $locatedRemotePath,
				'fileId' => $storedFileId,
				'wasRelocated' => $relativePath !== $currentRelativePath,
			);
		}

		public function buildRemoteFolderStoragePath(\dbObject\Organization $organization, string $childPath = ''): string
		{
			if (!$this->isNextcloudFolder()) {
				return '';
			}
			if (!$organization->isWebdavDocumentStorage()) {
				return $this->buildNextcloudFolderRemotePath($organization, $childPath);
			}
			return implode('/', array_filter(array(
				$this->getNextcloudFolderPath(),
				self::normalizeNextcloudFolderPath($childPath),
			), static function ($part): bool {
				return $part !== '';
			}));
		}

		public function isRemoteFolderStoragePathAllowed(\dbObject\Organization $organization, string $remotePath): bool
		{
			$remotePath = self::normalizeNextcloudFolderPath($remotePath);
			$basePath = $this->buildRemoteFolderStoragePath($organization);
			return $remotePath !== ''
				&& $basePath !== ''
				&& ($remotePath === $basePath || str_starts_with($remotePath, $basePath . '/'));
		}

		public function resolveRemoteFolderStorageLocation(\dbObject\Organization $organization): array
		{
			if (!$this->isNextcloudFolder() || !$organization->hasDocumentStorage()) {
				return array('status' => false, 'text' => self::uiMessage('le_stockage_de_dossiers_distants_est_indisponible'));
			}
			if (!$organization->isWebdavDocumentStorage()) {
				return $this->resolveNextcloudFolderLocation($organization);
			}
			$relativePath = $this->getNextcloudFolderPath();
			$remotePath = $this->buildRemoteFolderStoragePath($organization);
			$location = $remotePath !== ''
				? $organization->getDocumentStorageDirectoryInfo($remotePath)
				: array('status' => false, 'text' => self::uiMessage('chemin_distant_invalide'));
			if (empty($location['status']) || empty($location['isFolder'])) {
				return array('status' => false, 'text' => trim((string)($location['text'] ?? self::uiMessage('dossier_distant_introuvable'))));
			}
			return array('status' => true, 'relativePath' => $relativePath, 'remotePath' => $remotePath, 'fileId' => '');
		}

		public function supportsHtmlContent(): bool
		{
			return $this->getDocumentType() === self::TYPE_HTML;
		}

		public function isUploadedFile(): bool
		{
			return $this->getDocumentType() === self::TYPE_UPLOADED_FILE;
		}

		public function isPvDocument(): bool
		{
			return $this->getDocumentType() === self::TYPE_PV;
		}

		public function isEtherpadDocument(): bool
		{
			return $this->getDocumentType() === self::TYPE_ETHERPAD;
		}

		public function getEtherpadPadId(): string
		{
			return $this->isEtherpadDocument() ? trim((string)$this->get('etherpadpadid')) : '';
		}

		public function isEthercalcDocument(): bool
		{
			return $this->getDocumentType() === self::TYPE_ETHERCALC;
		}

		public function isWhiteboardDocument(): bool
		{
			return $this->getDocumentType() === self::TYPE_WHITEBOARD;
		}

		public function getSpaceDeckSpaceId(): string
		{
			return $this->isWhiteboardDocument() ? trim((string)$this->get('spacedeckspaceid')) : '';
		}

		public function buildSpaceDeckOpenUrl(int $userId = 0): string
		{
			if (!$this->isWhiteboardDocument()) {
				return '';
			}

			require_once dirname(__DIR__, 2) . '/common/spacedeck.php';
			$resolvedUserId = $userId > 0
				? $userId
				: (function_exists('commonGetCurrentUserId') ? (int)commonGetCurrentUserId() : 0);
			return omoSpacedeckBuildDocumentOpenUrl($this, $resolvedUserId);
		}

		public function canOpenWithCollabora(): bool
		{
			if (!$this->isUploadedFile() || !$this->hasStoredFile()) {
				return false;
			}

			require_once dirname(__DIR__, 2) . '/common/collabora.php';
			return omoCollaboraSupportsFilename($this->getStoredFileDownloadName());
		}

		public static function organizationHasStoredDocumentFiles(int $organizationId): bool
		{
			$organizationId = (int)$organizationId;
			if ($organizationId <= 0) {
				return false;
			}

			return self::fetchRow(
				'select d.id from document d where d.IDorganization = :organization_id and ((d.documenttype = :uploaded_type and d.storedfilepath is not null and d.storedfilepath <> :empty_path) or exists (select v.id from document_version v where v.IDdocument = d.id)) limit 1',
				array(
					'organization_id' => $organizationId,
					'uploaded_type' => self::TYPE_UPLOADED_FILE,
					'empty_path' => '',
				)
			) !== false;
		}

		public static function deleteOrganizationStoredFiles(int $organizationId, \dbObject\Organization $organization, array $storageConfig): array
		{
			$organizationId = (int)$organizationId;
			if ($organizationId <= 0) {
				return array('status' => false, 'text' => self::uiMessage('organisation_invalide'));
			}

			$documents = new \dbObject\ArrayDocument();
			$documents->load(array(
				'where' => array(
					array('field' => 'IDorganization', 'value' => $organizationId),
				),
			));

			$deletedCount = 0;
			foreach ($documents as $document) {
				if (!$document->deleteArchivedVersionFiles($organization, $storageConfig)) {
					return ['status' => false, 'text' => self::uiMessage('impossible_de_mettre_a_jour_un_document_apres_suppression_de_son_fichier')];
				}
				if (!$document instanceof self || $document->getDocumentType() !== self::TYPE_UPLOADED_FILE) {
					continue;
				}

				$storedPath = trim((string)$document->get('storedfilepath'));
				if ($storedPath === '') {
					continue;
				}

				$deleteResult = $organization->deleteDocumentFileFromStorage($storedPath, $storageConfig);
				if (!is_array($deleteResult) || empty($deleteResult['status'])) {
					return array('status' => false, 'text' => trim((string)($deleteResult['text'] ?? 'Impossible de supprimer un fichier distant.')));
				}

				$document->clearStoredFileState();
				$saveResult = $document->save();
				if (!is_array($saveResult) || empty($saveResult['status'])) {
					return array('status' => false, 'text' => self::uiMessage('impossible_de_mettre_a_jour_un_document_apres_suppression_de_son_fichier'));
				}

				$deletedCount++;
			}

			return array('status' => true, 'deletedCount' => $deletedCount);
		}

		public function buildCollaboraOpenUrl(): string
		{
			if (!$this->canOpenWithCollabora() || (int)$this->getId() <= 0) {
				return '';
			}

			return '/omo/api/documents/collabora/open.php?id='
				. rawurlencode((string)(int)$this->getId());
		}

		public function getEthercalcRoomId(): string
		{
			return $this->isEthercalcDocument() ? trim((string)$this->get('ethercalcroomid')) : '';
		}

		public static function organizationHasEtherpadDocuments(int $organizationId): bool
		{
			$organizationId = (int)$organizationId;
			if ($organizationId <= 0) {
				return false;
			}

			return self::fetchRow(
				'select `id` from `document` where `IDorganization` = :organization_id and `documenttype` = :document_type and `etherpadpadid` is not null and `etherpadpadid` <> :empty_pad_id limit 1',
				array(
					'organization_id' => $organizationId,
					'document_type' => self::TYPE_ETHERPAD,
					'empty_pad_id' => '',
				)
			) !== false;
		}

		public function buildEtherpadOpenUrl(): string
		{
			if (!$this->isEtherpadDocument() || (int)$this->getId() <= 0) {
				return '';
			}

			return '/omo/api/documents/etherpad/open.php?id='
				. rawurlencode((string)(int)$this->getId());
		}

		public function buildEthercalcOpenUrl(): string
		{
			if (!$this->isEthercalcDocument() || (int)$this->getId() <= 0) {
				return '';
			}

			return '/omo/api/documents/ethercalc/open.php?id='
				. rawurlencode((string)(int)$this->getId());
		}

		public function canBeEmbedded(): bool
		{
			// References can link to every document type; visibility is checked by the caller.
			return array_key_exists($this->getDocumentType(), self::getDocumentTypeCatalog());
		}

		public static function sanitizeExternalUrl($url): string
		{
			$url = trim((string)$url);
			if ($url === '') {
				return '';
			}

			if (!preg_match('/^https?:\/\//i', $url)) {
				return '';
			}

			return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
		}

		public function getExternalUrl(): string
		{
			return self::sanitizeExternalUrl($this->get('externalurl'));
		}

		public function shouldOpenExternalLinkInNewWindow(): bool
		{
			return $this->isExternalLink() && (bool)$this->get('openinnewwindow');
		}

		public function isFramapadExternalLink(): bool
		{
			$host = strtolower((string)parse_url($this->getExternalUrl(), PHP_URL_HOST));
			return $this->isExternalLink() && ($host === 'framapad.org' || str_ends_with($host, '.framapad.org'));
		}

		public function supportsVersionHistory(): bool
		{
			// Extend this capability and the snapshot adapter when adding another document type.
			return $this->isUploadedFile();
		}

		public function isVersionHistoryEnabled(): bool
		{
			return $this->supportsVersionHistory() && (bool)$this->get('history_enabled');
		}

		public function getArchivedVersions(): ArrayDocumentVersion
		{
			$versions = new ArrayDocumentVersion();
			$versions->loadForDocument((int)$this->getId());
			return $versions;
		}

		protected function deleteArchivedVersionFiles(Organization $organization, ?array $storageConfig = null): bool
		{
			foreach ($this->getArchivedVersions() as $version) {
				$result = $organization->deleteDocumentFileFromStorage((string)$version->get('storedfilepath'), $storageConfig);
				if (empty($result['status']) || !$version->delete()) return false;
			}
			return true;
		}

		protected function lockStoredFileState(): void
		{
			$row = self::fetchRow('SELECT storedfilepath, storedfilename, storedfilemime, storedfilesize, history_enabled FROM document WHERE id = :id FOR UPDATE', ['id' => (int)$this->getId()]);
			if (!$row) {
				throw new \RuntimeException('document_file_missing');
			}
			foreach ($row as $field => $value) {
				$this->set($field, $value);
			}
		}

		public function archiveCurrentVersion(int $userId): array
		{
			$organizationId = (int)$this->get('IDorganization');
			if ($userId <= 0 || !$this->canEditInOrganizationContext($organizationId, $userId, false)) {
				return ['status' => false, 'text' => self::uiMessage('acces_refuse')];
			}
			$pdo = self::getPdo();
			$ownsTransaction = !$pdo->inTransaction();
			$organization = new Organization();
			$archivePath = '';
			try {
				if ($ownsTransaction) $pdo->beginTransaction();
				$this->lockStoredFileState();
				if (!$this->isVersionHistoryEnabled() || !$this->hasStoredFile()) {
					if ($ownsTransaction) $pdo->rollBack();
					return ['status' => false, 'text' => self::uiMessage('history_unavailable')];
				}
				if (!$organization->load($organizationId) || !$organization->hasDocumentStorage()) {
					throw new \RuntimeException('document_storage_missing');
				}
				$result = DocumentVersion::createFileSnapshot($this, $organization, $userId, 'manual');
				if (empty($result['status'])) {
					throw new \RuntimeException('document_snapshot_failed');
				}
				$archivePath = (string)$result['version']->get('storedfilepath');
				if ($ownsTransaction) $pdo->commit();
				return $result;
			} catch (\Throwable $exception) {
				if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
				if ($archivePath !== '') $organization->deleteDocumentFileFromStorage($archivePath);
				error_log('Document archive failed: ' . $exception->getMessage());
				return ['status' => false, 'text' => self::uiMessage('history_archive_failed')];
			}
		}

		public function saveCollaboraFileContents(Organization $organization, int $userId, string $contents, string $mimeType, ?DocumentShareLink $shareLink = null): array
		{
			if (!$this->canOpenWithCollabora() || (int)$organization->getId() !== (int)$this->get('IDorganization')
				|| ($shareLink !== null ? !self::resolveSharedFileEditingGrant($shareLink, $this)
					: !$this->canEditInOrganizationContext((int)$organization->getId(), $userId, false))) {
				return ['status' => false];
			}
			$pdo = self::getPdo();
			$ownsTransaction = !$pdo->inTransaction();
			$expectedPath = (string)$this->get('storedfilepath');
			try {
				if ($ownsTransaction) $pdo->beginTransaction();
				$this->lockStoredFileState();
				// Serialize saves with snapshots and reject a replacement made during this request.
				if ((string)$this->get('storedfilepath') !== $expectedPath) {
					throw new \RuntimeException('document_file_replaced');
				}
				$this->load($this->getId(), true);
				$result = $organization->updateDocumentFileContentsOnStorage($expectedPath, $contents, $mimeType);
				if (empty($result['status'])) throw new \RuntimeException('document_file_save_failed');
				$this->set('storedfilesize', strlen($contents));
				$this->set('IDusermodification', $userId > 0 ? $userId : null);
				$this->set('datemodification', new \DateTimeImmutable());
				$result = $this->save();
				if (empty($result['status'])) throw new \RuntimeException('document_file_metadata_failed');
				if ($ownsTransaction) $pdo->commit();
				return $result;
			} catch (\Throwable $exception) {
				if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
				error_log('Collabora document save failed: ' . $exception->getMessage());
				return ['status' => false];
			}
		}

		private static function resolveSharedFileEditingGrant(DocumentShareLink $link, Document $document): bool
		{
			$current = DocumentShareLink::resolveServiceGrant((int)$link->getId(), $link->getAccessFingerprint(), $document);
			return $current !== null && $current->allowsDocumentEditing($document);
		}

		public function hasStoredFile(): bool
		{
			return $this->isUploadedFile()
				&& trim((string)$this->get('storedfilepath')) !== '';
		}

		public function hasMissingUploadedFile(): bool
		{
			return $this->isUploadedFile() && !$this->hasStoredFile();
		}

		public function getStoredFileDownloadName(): string
		{
			$filename = trim((string)$this->get('storedfilename'));
			if ($filename !== '') {
				return $filename;
			}

			$title = trim((string)$this->get('title'));
			return $title !== '' ? $title : ('document-' . (int)$this->getId());
		}

		public function getStoredFileMimeType(): string
		{
			$mimeType = trim((string)$this->get('storedfilemime'));
			return $mimeType !== '' ? $mimeType : 'application/octet-stream';
		}

		public function isStoredPdfFile(): bool
		{
			if (!$this->isUploadedFile() || !$this->hasStoredFile()) {
				return false;
			}

			$mimeType = strtolower(trim($this->getStoredFileMimeType()));
			if (in_array($mimeType, array('application/pdf', 'application/x-pdf'), true)) {
				return true;
			}

			return strtolower((string)pathinfo($this->getStoredFileDownloadName(), PATHINFO_EXTENSION)) === 'pdf';
		}

		public function getStoredPdfDownloadName(): string
		{
			$filename = $this->getStoredFileDownloadName();
			if (strtolower((string)pathinfo($filename, PATHINFO_EXTENSION)) !== 'pdf') {
				$filename .= '.pdf';
			}

			return $filename;
		}

		public function buildStoredFileDownloadUrl(bool $inline = false, int $organizationId = 0, int $holonId = 0): string
		{
			if (!$this->isUploadedFile() || !$this->hasStoredFile() || (int)$this->getId() <= 0) {
				return '';
			}

			$url = '/omo/api/documents/upload/download.php';
			if ($this->isStoredPdfFile()) {
				$previewFilename = str_replace(array('/', '\\'), '-', $this->getStoredPdfDownloadName());
				$url .= '/' . rawurlencode($previewFilename);
			}

			$query = array('id=' . rawurlencode((string)(int)$this->getId()));
			if ($organizationId > 0) {
				$query[] = 'oid=' . rawurlencode((string)$organizationId);
			}
			if ($holonId > 0) {
				$query[] = 'cid=' . rawurlencode((string)$holonId);
			}
			if ($inline) {
				$query[] = 'inline=1';
			}

			return $url . '?' . implode('&', $query);
		}

		public function getStoredFileSize(): int
		{
			return max(0, (int)$this->get('storedfilesize'));
		}

		public function getStoredFileKind(): string
		{
			$filename = strtolower($this->getStoredFileDownloadName());
			$extension = strtolower((string)pathinfo($filename, PATHINFO_EXTENSION));
			$mimeType = strtolower($this->getStoredFileMimeType());

			if (str_starts_with($mimeType, 'image/') || in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'avif', 'heic', 'heif', 'svg'], true)) {
				return 'image';
			}

			if (str_starts_with($mimeType, 'video/') || in_array($extension, ['mp4', 'webm', 'mov', 'avi', 'mkv', 'm4v'], true)) {
				return 'video';
			}

			if (str_starts_with($mimeType, 'audio/') || in_array($extension, ['mp3', 'wav', 'ogg', 'oga', 'm4a', 'aac', 'flac', 'opus', 'wma', 'aif', 'aiff', 'alac'], true)) {
				return 'audio';
			}

			if (in_array($extension, ['ods', 'fods', 'ots', 'xls', 'xlsx', 'xlsb', 'xlsm', 'xltx', 'xltm', 'csv', 'tsv'], true) || str_contains($mimeType, 'spreadsheet') || str_contains($mimeType, 'excel')) {
				return 'spreadsheet';
			}

			if (in_array($extension, ['odp', 'fodp', 'otp', 'ppt', 'pptx', 'pptm', 'potx', 'potm', 'ppsx'], true) || str_contains($mimeType, 'presentation')) {
				return 'presentation';
			}

			if (in_array($extension, ['odg', 'fodg', 'otg', 'vsd', 'vsdx', 'vss', 'pub', 'dxf', 'emf', 'wmf'], true) || str_contains($mimeType, 'graphics') || str_contains($mimeType, 'drawing')) {
				return 'drawing';
			}

			if (str_starts_with($mimeType, 'text/') || in_array($extension, ['odt', 'fodt', 'ott', 'doc', 'docx', 'docm', 'dotx', 'dotm', 'rtf', 'txt', 'md', 'pdf', 'xml', 'json'], true) || str_contains($mimeType, 'word') || str_contains($mimeType, 'opendocument.text') || $mimeType === 'application/pdf') {
				return 'text';
			}

			return 'file';
		}

		protected function clearStoredFileState(): void
		{
			$this->set('storedfilepath', null);
			$this->set('storedfilename', null);
			$this->set('storedfilemime', null);
			$this->set('storedfilesize', null);
		}

		protected static function resolveUserDisplayNameById(int $userId): string
		{
			static $cache = array();

			$userId = (int)$userId;
			if ($userId <= 0) {
				return '';
			}

			if (array_key_exists($userId, $cache)) {
				return $cache[$userId];
			}

			$user = new \dbObject\User();
			if (!$user->load($userId)) {
				$cache[$userId] = '';
				return '';
			}

			$displayName = trim((string)$user->get('username'));
			if ($displayName === '') {
				$displayName = trim((string)$user->get('firstname') . ' ' . (string)$user->get('lastname'));
			}

			$cache[$userId] = $displayName;
			return $cache[$userId];
		}

		protected static function resolveOwnerDisplayNameById(int $userId, int $organizationId = 0): string
		{
			static $cache = array();

			$userId = (int)$userId;
			$organizationId = (int)$organizationId;
			if ($userId <= 0) {
				return '';
			}

			$cacheKey = $userId . ':' . $organizationId;
			if (array_key_exists($cacheKey, $cache)) {
				return $cache[$cacheKey];
			}

			$user = new \dbObject\User();
			if (!$user->load($userId)) {
				$cache[$cacheKey] = '';
				return '';
			}

			$cache[$cacheKey] = trim((string)$user->getScopedDisplayName($organizationId));
			return $cache[$cacheKey];
		}

		public function getCreatedByUserId(): int
		{
			$userId = (int)$this->get('IDusercreation');
			if ($userId > 0) {
				return $userId;
			}

			return (int)$this->get('IDuser');
		}

		public function getUpdatedByUserId(): int
		{
			$userId = (int)$this->get('IDusermodification');
			if ($userId > 0) {
				return $userId;
			}

			return $this->getCreatedByUserId();
		}

		public function getCreatedByDisplayName(): string
		{
			return self::resolveUserDisplayNameById($this->getCreatedByUserId());
		}

		public function getExternalParticipantDisplayName(string $email): string
		{
			$email = trim(mb_strtolower($email, 'UTF-8'));
			$eventId = (int)$this->get('IDevent');
			$registration = $eventId > 0 && $email !== '' ? EventPublicRegistration::forEmail($eventId, $email) : null;
			return $registration && $registration->get('confirmed_at') ? $registration->getParticipantDisplayName() : $email;
		}

		public function getUpdatedByDisplayName(): string
		{
			return self::resolveUserDisplayNameById($this->getUpdatedByUserId());
		}

		public static function getEditLockTimeoutSeconds(): int
		{
			return 300;
		}

		public static function getDraftHeartbeatIntervalSeconds(): int
		{
			return 15;
		}

		public function getEditingUserId(): int
		{
			return (int)$this->get('IDuseredition');
		}

		public function getEditingUserDisplayName(): string
		{
			return self::resolveUserDisplayNameById($this->getEditingUserId());
		}

		public function hasRecentDraft(?\DateTimeInterface $referenceDate = null): bool
		{
			$draftDate = $this->get('datecontentedition');
			if (!($draftDate instanceof \DateTimeInterface)) {
				return false;
			}

			$referenceTimestamp = $referenceDate instanceof \DateTimeInterface
				? (int)$referenceDate->getTimestamp()
				: time();

			return ((int)$draftDate->getTimestamp() + self::getEditLockTimeoutSeconds()) >= $referenceTimestamp;
		}

		public function getEffectiveEditingContentForUser(int $userId): string
		{
			if (!$this->supportsHtmlContent()) {
				return '';
			}

			$userId = (int)$userId;
			if (
				$userId > 0
				&& $this->getEditingUserId() === $userId
				&& $this->hasRecentDraft()
			) {
				return (string)$this->get('contentedition');
			}

			return (string)$this->get('content');
		}

		protected function clearDraftContentState(): void
		{
			$this->set('contentedition', null);
			$this->set('datecontentedition', null);
		}

		public function getLiveContentSnapshot(bool $allowDraft = false): array
		{
			$editingUserId = $this->getEditingUserId();
			$editingUserName = $this->getEditingUserDisplayName();
			$draftIsActive = $allowDraft
				&& $this->supportsHtmlContent()
				&& $editingUserId > 0
				&& $this->hasRecentDraft()
				&& trim((string)$this->get('contentedition')) !== '';

			$content = !$this->supportsHtmlContent()
				? ''
				: ($draftIsActive
					? (string)$this->get('contentedition')
					: (string)$this->get('content'));
			$dateValue = $draftIsActive
				? $this->get('datecontentedition')
				: $this->get('datemodification');

			return array(
				'content' => $content,
				'date' => $dateValue instanceof \DateTimeInterface ? $dateValue : null,
				'isDraft' => $draftIsActive,
				'editingUserId' => $editingUserId,
				'editingUserName' => $editingUserName,
			);
		}

		public static function getEmbeddedDocumentIds(string $content): array
		{
			$html = new \DOMDocument('1.0', 'UTF-8');
			$previous = libxml_use_internal_errors(true);
			$html->loadHTML('<?xml encoding="utf-8" ?><div>' . $content . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
			libxml_clear_errors();
			libxml_use_internal_errors($previous);
			$ids = [];
			foreach ((new \DOMXPath($html))->query('//*[@data-omo-embed-type="document"]') as $element) {
				if (self::isDocumentEmbedElement($element)) $ids[] = (int)$element->getAttribute('data-omo-document-id');
			}
			return array_values(array_unique($ids));
		}

		protected static function getDocumentEmbedAttributeValue(\DOMElement $element, string $attributeName): string
		{
			return $element->hasAttribute($attributeName)
				? (string)$element->getAttribute($attributeName)
				: '';
		}

		protected static function isDocumentEmbedElement(\DOMElement $element): bool
		{
			if (trim((string)$element->getAttribute('data-omo-embed-type')) !== 'document') {
				return false;
			}

			return (int)trim((string)$element->getAttribute('data-omo-document-id')) > 0;
		}

		protected static function isDecisionEmbedElement(\DOMElement $element): bool
		{
			if (trim((string)$element->getAttribute('data-omo-embed-type')) !== 'decision') {
				return false;
			}

			return (int)trim((string)$element->getAttribute('data-omo-decision-id')) > 0;
		}

		protected static function isEventEmbedElement(\DOMElement $element): bool
		{
			if (trim((string)$element->getAttribute('data-omo-embed-type')) !== 'event') {
				return false;
			}

			return (int)trim((string)$element->getAttribute('data-omo-event-id')) > 0;
		}

		protected static function isProjectEmbedElement(\DOMElement $element): bool
		{
			if (trim((string)$element->getAttribute('data-omo-embed-type')) !== 'project') {
				return false;
			}

			return (int)trim((string)$element->getAttribute('data-omo-project-id')) > 0;
		}

		protected static function isChecklistEmbedElement(\DOMElement $element): bool
		{
			return trim((string)$element->getAttribute('data-omo-embed-type')) === 'checklist'
				&& (int)$element->getAttribute('data-omo-checklist-id') > 0;
		}

		protected static function isIndicatorEmbedElement(\DOMElement $element): bool
		{
			if (trim((string)$element->getAttribute('data-omo-embed-type')) !== 'indicator') {
				return false;
			}

			return (int)trim((string)$element->getAttribute('data-omo-indicator-id')) > 0;
		}

		protected static function buildDocumentEmbedDisplayHtml(
			int $documentId,
			string $title,
			string $description = '',
			string $bodyHtml = '',
			string $variant = 'reference',
			string $message = ''
		): string {
			$variantClass = preg_replace('/[^a-z0-9_-]+/i', '-', trim((string)$variant));
			if ($variantClass === '') {
				$variantClass = 'reference';
			}

			if ($variantClass === 'resolved') {
				$sourceTitle = trim($title) !== '' ? trim($title) : ('Document #' . (int)$documentId);
				$sourceLabel = self::uiMessage('copy.texte_importe_depuis_sourcetitle', ['sourceTitle' => $sourceTitle]);
				return '<div class="omo-document-embed omo-document-embed--resolved"'
					. ' data-omo-embed-type="document"'
					. ' data-omo-document-id="' . (int)$documentId . '"'
					. ' title="' . htmlspecialchars($sourceLabel, ENT_QUOTES, 'UTF-8') . '">'
					. $bodyHtml
					. '</div>';
			}

			$html = '<div class="omo-document-embed omo-document-embed--' . htmlspecialchars($variantClass, ENT_QUOTES, 'UTF-8') . '"'
				. ' data-omo-embed-type="document"'
				. ' data-omo-document-id="' . (int)$documentId . '">';

			if (trim($title) !== '') {
				$titleHtml = htmlspecialchars(trim($title), ENT_QUOTES, 'UTF-8');
				if ($variantClass === 'forbidden') {
					$html .= '<div class="omo-document-embed__title-wrap">'
						. '<span class="omo-document-embed__title">' . $titleHtml . '</span>'
						. '</div>';
				} else {
					$documentUrl = '#documents-d' . (int)$documentId;
					$html .= ('<div class="omo-document-embed__title-wrap">' . '<a class="omo-document-embed__title" href="' . htmlspecialchars($documentUrl, ENT_QUOTES, 'UTF-8') . '">' . $titleHtml . '</a>' . '<a class="omo-document-embed__external" href="' . htmlspecialchars($documentUrl, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer" title="' . htmlspecialchars(self::uiMessage('copy.ouvrir_dans_une_nouvelle_fenetre'), ENT_QUOTES, 'UTF-8') . '" aria-label="' . htmlspecialchars(self::uiMessage('copy.ouvrir_dans_une_nouvelle_fenetre'), ENT_QUOTES, 'UTF-8') . '">' . '&#8599;' . '</a>' . '</div>');
				}
			}

			if (trim($description) !== '') {
				$html .= '<div class="omo-document-embed__description">' . htmlspecialchars(trim($description), ENT_QUOTES, 'UTF-8') . '</div>';
			}

			if (trim($message) !== '') {
				$html .= '<div class="omo-document-embed__message">' . htmlspecialchars(trim($message), ENT_QUOTES, 'UTF-8') . '</div>';
			}

			if (trim($bodyHtml) !== '') {
				$html .= '<div class="omo-document-embed__body">' . $bodyHtml . '</div>';
			}

			$html .= '</div>';

			return $html;
		}

		protected static function truncateEmbeddedReferenceSummary(string $value, int $maximumLength = 420, int $maximumSentences = 3): string
		{
			$value = trim(strip_tags($value));
			$value = preg_replace('/\s+/u', ' ', $value);
			$value = trim(is_string($value) ? $value : '');
			if ($value === '') {
				return '';
			}

			$sentences = preg_split('/(?<=[.!?])\s+/u', $value) ?: array($value);
			if (count($sentences) > $maximumSentences) {
				$value = trim(implode(' ', array_slice($sentences, 0, $maximumSentences))) . '...';
			}

			if (function_exists('mb_strlen') && function_exists('mb_substr')) {
				if (mb_strlen($value, 'UTF-8') > $maximumLength) {
					return rtrim(mb_substr($value, 0, max(1, $maximumLength - 3), 'UTF-8')) . '...';
				}
			} elseif (strlen($value) > $maximumLength) {
				return rtrim(substr($value, 0, max(1, $maximumLength - 3))) . '...';
			}

			return $value;
		}

		protected static function buildDecisionEmbedDisplayHtml(int $decisionId, string $title, string $type, string $summary = ''): string
		{
			$decisionUrl = '#decision-d' . $decisionId;
			$summary = trim(implode(' - ', array_filter(array(trim($type), trim($summary)))));
			$html = '<div class="omo-decision-embed" data-omo-embed-type="decision" data-omo-decision-id="' . $decisionId . '">';
			$html .= '<a class="omo-decision-embed__title" href="' . htmlspecialchars($decisionUrl, ENT_QUOTES, 'UTF-8') . '">'
				. htmlspecialchars($title !== '' ? $title : ('Decision #' . $decisionId), ENT_QUOTES, 'UTF-8')
				. '</a>';
			if ($summary !== '') {
				$html .= '<div class="omo-decision-embed__summary">' . htmlspecialchars($summary, ENT_QUOTES, 'UTF-8') . '</div>';
			}
			return $html . '</div>';
		}

		protected static function buildEventEmbedDisplayHtml(int $eventId, string $title, string $schedule, string $location): string
		{
			$eventUrl = '#calendar-e' . $eventId;
			$summary = trim(implode(' - ', array_filter(array(trim($schedule), trim($location)))));
			$html = '<div class="omo-event-embed" data-omo-embed-type="event" data-omo-event-id="' . $eventId . '">';
			$html .= '<a class="omo-event-embed__title" href="' . htmlspecialchars($eventUrl, ENT_QUOTES, 'UTF-8') . '">'
				. htmlspecialchars($title !== '' ? $title : (self::uiMessage('copy.evenement_eventid', ['eventId' => $eventId])), ENT_QUOTES, 'UTF-8')
				. '</a>';
			if ($summary !== '') {
				$html .= '<div class="omo-event-embed__summary">' . htmlspecialchars($summary, ENT_QUOTES, 'UTF-8') . '</div>';
			}
			return $html . '</div>';
		}

		protected static function getProjectEmbedTree(int $organizationId): array
		{
			static $trees = array();
			if (isset($trees[$organizationId])) {
				return $trees[$organizationId];
			}

			$tree = array(
				'projectsById' => array(),
				'childrenByParent' => array(),
			);
			if ($organizationId <= 0) {
				$trees[$organizationId] = $tree;
				return $tree;
			}

			$projects = new \dbObject\ArrayProject();
			$projects->loadForOrganization($organizationId);
			foreach ($projects as $project) {
				if (!($project instanceof \dbObject\Project) || (int)$project->getId() <= 0) {
					continue;
				}

				$projectId = (int)$project->getId();
				$tree['projectsById'][$projectId] = $project;
				$parentId = (int)$project->get('IDproject_parent');
				if ($parentId > 0) {
					$tree['childrenByParent'][$parentId][] = $project;
				}
			}

			$trees[$organizationId] = $tree;
			return $tree;
		}

		protected static function getProjectStatusDisplayOrder(): array
		{
			return array(
				\dbObject\Project::STATUS_READY,
				\dbObject\Project::STATUS_IN_PROGRESS,
				\dbObject\Project::STATUS_BLOCKED,
				\dbObject\Project::STATUS_REVIEW,
				\dbObject\Project::STATUS_DONE,
				\dbObject\Project::STATUS_SOMEDAY,
			);
		}

		protected static function buildProjectStatusBarDisplayHtml(array $summary, int $organizationId = 0): string
		{
			if ((int)($summary['total'] ?? 0) <= 0 || empty($summary['leaves'])) {
				return '';
			}

			$weightsByStatus = array_fill_keys(self::getProjectStatusDisplayOrder(), 0.0);
			foreach ($summary['leaves'] as $leaf) {
				$status = \dbObject\Project::normalizeStatus($leaf['status'] ?? '');
				if (array_key_exists($status, $weightsByStatus)) {
					$weightsByStatus[$status] += max(0, (float)($leaf['weight'] ?? 0));
				}
			}

			$labelParts = array();
			$html = '<span class="omo-project-status-bar" role="img"';
			foreach (self::getProjectStatusDisplayOrder() as $status) {
				$count = (int)($summary['counts'][$status] ?? 0);
				if ($count > 0) {
					$percentage = rtrim(rtrim(number_format($weightsByStatus[$status] * 100, 1, '.', ''), '0'), '.');
					$labelParts[] = \dbObject\Project::getOrganizationStatusLabel($organizationId, $status) . ': ' . $count . ' (' . $percentage . '%)';
				}
			}
			$label = self::uiMessage('copy.etat_des_sous_projets_value', ['value' => implode(', ', $labelParts)]);
			$html .= ' aria-label="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '">';
			foreach (self::getProjectStatusDisplayOrder() as $status) {
				$segmentWidth = max(0, min(100, $weightsByStatus[$status] * 100));
				if ($segmentWidth <= 0) {
					continue;
				}
				$html .= '<span class="omo-project-status-bar__segment omo-project-status-bar__segment--'
					. htmlspecialchars($status, ENT_QUOTES, 'UTF-8')
					. '" style="flex:0 0 ' . htmlspecialchars(number_format($segmentWidth, 6, '.', ''), ENT_QUOTES, 'UTF-8')
					. '%;width:' . htmlspecialchars(number_format($segmentWidth, 6, '.', ''), ENT_QUOTES, 'UTF-8')
					. '%;" aria-hidden="true"></span>';
			}
			return $html . '</span>';
		}

		protected static function buildProjectEmbedDisplayHtml(\dbObject\Project $project, array $summary, bool $hasDirectChildren, string $fallbackTitle = ''): string
		{
			$projectId = (int)$project->getId();
			$title = trim((string)$project->get('title'));
			$title = $title !== '' ? $title : ($fallbackTitle !== '' ? $fallbackTitle : ('Projet #' . $projectId));
			$projectUrl = '#projects-d' . $projectId;
			$status = \dbObject\Project::normalizeStatus($project->get('status'));
			$organizationId = (int)$project->get('IDorganization');
			$projectHolon = $project->getHolon();
			$contextLabel = $projectHolon instanceof \dbObject\Holon
				? trim((string)$projectHolon->getDisplayName())
				: '';
			$responsible = $project->getResponsible();
			$responsibleLabel = '';
			if (is_object($responsible)) {
				$responsibleLabel = trim(trim((string)$responsible->get('firstname')) . ' ' . trim((string)$responsible->get('lastname')));
				if ($responsibleLabel === '') {
					$responsibleLabel = trim((string)$responsible->get('username'));
				}
				if ($responsibleLabel === '') {
					$responsibleLabel = trim((string)$responsible->get('email'));
				}
			}
			$priority = \dbObject\Project::normalizeLevel($project->get('priority'));
			$size = \dbObject\Project::normalizeSize($project->get('project_size'));
			$metadata = array_filter(array(
				$contextLabel,
				$responsibleLabel,
			));

			$html = '<div class="omo-project-embed omo-project-embed--resolved" data-omo-project-node data-omo-embed-type="project" data-omo-project-id="' . $projectId
				. '" data-omo-project-children-loading="Chargement des sous-projets..." data-omo-project-children-empty="Aucun sous-projet direct." data-omo-project-children-error="Impossible de charger les sous-projets.">';
			$html .= '<div class="omo-project-embed__head"><a class="omo-project-embed__title" href="'
				. htmlspecialchars($projectUrl, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</a>';
			$html .= ('<a class="omo-project-embed__external" href="' . htmlspecialchars($projectUrl, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer" aria-label="' . htmlspecialchars(self::uiMessage('copy.ouvrir_le_projet_dans_une_nouvelle_fenetre'), ENT_QUOTES, 'UTF-8') . '" title="' . htmlspecialchars(self::uiMessage('copy.ouvrir_le_projet_dans_une_nouvelle_fenetre'), ENT_QUOTES, 'UTF-8') . '">' . '&#8599;' . '</a>');
			$html .= '<span class="omo-project-embed__status omo-project-embed__status--' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '">'
				. htmlspecialchars(\dbObject\Project::getOrganizationStatusLabel($organizationId, $status), ENT_QUOTES, 'UTF-8') . '</span>';
			if ($priority !== null) {
				$html .= '<span class="omo-project-embed__priority">P' . (int)$priority . '</span>';
			}
			if ($size !== '') {
				$html .= '<span class="omo-project-embed__size">' . htmlspecialchars($size, ENT_QUOTES, 'UTF-8') . '</span>';
			}
			$html .= '</div>';
			if (count($metadata) > 0) {
				$html .= '<span class="omo-project-embed__meta">' . htmlspecialchars(implode(' - ', $metadata), ENT_QUOTES, 'UTF-8') . '</span>';
			}
			if ($hasDirectChildren) {
				$html .= '<button type="button" class="omo-project-embed__toggle" data-omo-project-embed-toggle aria-expanded="false" aria-label="Afficher les sous-projets de '
					. htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '"><span class="omo-project-embed__toggle-label">Sous-projets</span>'
					. self::buildProjectStatusBarDisplayHtml($summary, $organizationId) . '</button>';
				$html .= '<div class="omo-project-embed__children" data-omo-project-embed-children hidden></div>';
			}
			return $html . '</div>';
		}

		protected static function renderEmbeddedProjectReference(\DOMElement $element, int $organizationId): string
		{
			$projectId = (int)$element->getAttribute('data-omo-project-id');
			$fallbackTitle = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-project-title'));
			$tree = self::getProjectEmbedTree($organizationId);
			$project = $tree['projectsById'][$projectId] ?? null;
			if (!($project instanceof \dbObject\Project)) {
				return '<span class="omo-project-embed" data-omo-embed-type="project" data-omo-project-id="' . $projectId . '">'
					. htmlspecialchars($fallbackTitle !== '' ? $fallbackTitle : ('Projet #' . $projectId), ENT_QUOTES, 'UTF-8') . '</span>';
			}

			$statusSummaryMemo = array();
			$childrenByParent = (array)($tree['childrenByParent'] ?? array());
			$summary = \dbObject\Project::buildChildrenStatusSummary($project, $childrenByParent, $statusSummaryMemo);
			return self::buildProjectEmbedDisplayHtml($project, $summary, !empty($childrenByParent[$projectId]), $fallbackTitle);
		}

		protected static function renderEmbeddedChecklistReference(\DOMElement $element, int $organizationId): string
		{
			$checklistId = (int)$element->getAttribute('data-omo-checklist-id');
			$fallbackTitle = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-checklist-title'));
			$checklist = new \dbObject\Checklist();
			if ($checklistId <= 0 || !$checklist->load($checklistId) || (int)$checklist->get('IDorganization') !== $organizationId || (int)$checklist->get('active') !== 1) {
				return '<span class="omo-checklist-embed" data-omo-embed-type="checklist">' . htmlspecialchars($fallbackTitle !== '' ? $fallbackTitle : 'Processus', ENT_QUOTES, 'UTF-8') . '</span>';
			}
			$summary = $checklist->getPvReviewSummary();
			$title = trim((string)($summary['title'] ?? '')) ?: $fallbackTitle;
			$title = $title !== '' ? $title : ('Processus #' . $checklistId);
			$total = (int)($summary['total'] ?? 0);
			$counts = (array)($summary['counts'] ?? []);
			$html = '<div class="omo-checklist-embed omo-checklist-embed--resolved" data-omo-embed-type="checklist" data-omo-checklist-id="' . $checklistId . '">';
			$html .= '<div class="omo-project-embed__head"><a class="omo-project-embed__title" href="#processus-c' . $checklistId . '">' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</a></div>';
			$html .= '<span class="omo-checklist-embed__review-label">' . (!empty($summary['isContainer']) ? self::uiMessage('copy.taches_recurrentes') : 'Instances en cours') . ((int)($summary['overdueCount'] ?? 0) > 0 ? ' &#9888;' : '') . '</span>';
			if ($total > 0) {
				$html .= '<span class="omo-project-status-bar">';
				foreach (self::getProjectStatusDisplayOrder() as $status) { $count = (int)($counts[$status] ?? 0); if ($count > 0) { $width = ($count / $total) * 100; $html .= '<span class="omo-project-status-bar__segment omo-project-status-bar__segment--' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '" style="flex-basis:' . number_format($width, 4, '.', '') . '%"></span>'; } }
				$html .= '</span>';
			}
			return $html . '</div>';
		}

		protected static function renderIndicatorEmbedChart(\DOMElement $element): string
		{
			$sourceCharts = $element->getElementsByTagName('svg');
			$sourceChart = $sourceCharts->length > 0 ? $sourceCharts->item(0) : null;
			if (!($sourceChart instanceof \DOMElement) || strpos(' ' . $sourceChart->getAttribute('class') . ' ', ' omo-stats-chart ') === false) {
				return '';
			}

			$shapes = '';
			$hasScaleLine = false;
			$hasScaleLabel = false;
			foreach (array('polyline', 'circle', 'line', 'text') as $tagName) {
				foreach (iterator_to_array($sourceChart->getElementsByTagName($tagName)) as $sourceShape) {
					if (!($sourceShape instanceof \DOMElement)) {
						continue;
					}

					$className = trim((string)$sourceShape->getAttribute('class'));
					if ($tagName === 'polyline' && $className !== 'omo-stats-chart__reference' && !preg_match('/^omo-stats-chart__line(?: omo-stats-chart__line--(?:background|sum))?$/', $className)) {
						continue;
					}
					if ($tagName === 'circle' && $className !== 'omo-stats-chart__point') {
						continue;
					}
					if ($tagName === 'line' && !in_array($className, array(
						'omo-stats-chart__scale-line',
						'omo-stats-chart__reference omo-stats-chart__reference--ceiling',
						'omo-stats-chart__baseline',
					), true)) {
						continue;
					}
					if ($tagName === 'text' && $className !== 'omo-stats-chart__scale-label') {
						continue;
					}
					if ($tagName === 'line') {
						$hasScaleLine = true;
					}
					if ($tagName === 'text') {
						$hasScaleLabel = true;
					}

					if ($tagName === 'polyline') {
						$points = trim((string)$sourceShape->getAttribute('points'));
						if (strlen($points) > 4000 || !preg_match('/^-?[0-9.]+,-?[0-9.]+(?:\s+-?[0-9.]+,-?[0-9.]+)*$/', $points)) {
							continue;
						}
						$style = trim((string)$sourceShape->getAttribute('style'));
						$styleAttribute = preg_match('/^stroke:\s*#[0-9a-f]{6};?$/i', $style)
							? ' style="' . htmlspecialchars($style, ENT_QUOTES, 'UTF-8') . '"'
							: '';
						$shapes .= '<polyline class="' . htmlspecialchars($className, ENT_QUOTES, 'UTF-8') . '" points="' . htmlspecialchars($points, ENT_QUOTES, 'UTF-8') . '"' . $styleAttribute . '></polyline>';
						continue;
					}

					if ($tagName === 'circle') {
						$cx = trim((string)$sourceShape->getAttribute('cx'));
						$cy = trim((string)$sourceShape->getAttribute('cy'));
						$radius = trim((string)$sourceShape->getAttribute('r'));
						if (!preg_match('/^-?[0-9.]+$/', $cx) || !preg_match('/^-?[0-9.]+$/', $cy) || !preg_match('/^-?[0-9.]+$/', $radius)) {
							continue;
						}
						$shapes .= '<circle class="' . htmlspecialchars($className, ENT_QUOTES, 'UTF-8') . '" cx="' . htmlspecialchars($cx, ENT_QUOTES, 'UTF-8') . '" cy="' . htmlspecialchars($cy, ENT_QUOTES, 'UTF-8') . '" r="' . htmlspecialchars($radius, ENT_QUOTES, 'UTF-8') . '"></circle>';
						continue;
					}

					if ($tagName === 'line') {
						$x1 = trim((string)$sourceShape->getAttribute('x1'));
						$y1 = trim((string)$sourceShape->getAttribute('y1'));
						$x2 = trim((string)$sourceShape->getAttribute('x2'));
						$y2 = trim((string)$sourceShape->getAttribute('y2'));
						if (!preg_match('/^-?[0-9.]+$/', $x1) || !preg_match('/^-?[0-9.]+$/', $y1) || !preg_match('/^-?[0-9.]+$/', $x2) || !preg_match('/^-?[0-9.]+$/', $y2)) {
							continue;
						}
						$shapes .= '<line class="' . htmlspecialchars($className, ENT_QUOTES, 'UTF-8') . '" x1="' . htmlspecialchars($x1, ENT_QUOTES, 'UTF-8') . '" y1="' . htmlspecialchars($y1, ENT_QUOTES, 'UTF-8') . '" x2="' . htmlspecialchars($x2, ENT_QUOTES, 'UTF-8') . '" y2="' . htmlspecialchars($y2, ENT_QUOTES, 'UTF-8') . '"></line>';
						continue;
					}

					$x = trim((string)$sourceShape->getAttribute('x'));
					$y = trim((string)$sourceShape->getAttribute('y'));
					$label = trim((string)$sourceShape->textContent);
					if (!preg_match('/^-?[0-9.]+$/', $x) || !preg_match('/^-?[0-9.]+$/', $y) || !preg_match('/^-?[0-9.,\s]+$/', $label)) {
						continue;
					}
					$shapes .= '<text class="' . htmlspecialchars($className, ENT_QUOTES, 'UTF-8') . '" x="' . htmlspecialchars($x, ENT_QUOTES, 'UTF-8') . '" y="' . htmlspecialchars($y, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</text>';
				}
			}

			if ($shapes === '') {
				return '';
			}

			$chartMin = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-chart-min'));
			$chartMax = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-chart-max'));
			if (!$hasScaleLine && $chartMin !== '' && $chartMax !== '') {
				$shapes .= '<line class="omo-stats-chart__scale-line" x1="20" y1="2" x2="178" y2="2"></line><line class="omo-stats-chart__scale-line" x1="20" y1="52" x2="178" y2="52"></line>';
			}
			if (!$hasScaleLabel && $chartMin !== '' && $chartMax !== '') {
				$shapes .= '<text class="omo-stats-chart__scale-label" x="0" y="6">' . htmlspecialchars($chartMax, ENT_QUOTES, 'UTF-8') . '</text><text class="omo-stats-chart__scale-label" x="0" y="52">' . htmlspecialchars($chartMin, ENT_QUOTES, 'UTF-8') . '</text>';
			}
			$indicatorKind = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-kind')) === 'group' ? 'group' : 'indicator';
			$chartClass = 'omo-stats-chart omo-stats-chart--compact' . ($indicatorKind === 'group' ? ' omo-stats-chart--group' : '');
			$chartHtml = '<span class="omo-indicator-embed__chart"><span class="omo-indicator-embed__chart-plot">';
			$chartHtml .= '<span class="omo-indicator-embed__chart-svg"><svg xmlns="http://www.w3.org/2000/svg" class="' . htmlspecialchars($chartClass, ENT_QUOTES, 'UTF-8') . '" width="180" height="54" viewBox="0 0 180 54" aria-hidden="true">' . $shapes . '</svg></span>';
			return $chartHtml . '</span></span>';
		}

		protected static function buildIndicatorEmbedDisplayHtml(\DOMElement $element): string
		{
			$indicatorId = (int)$element->getAttribute('data-omo-indicator-id');
			$indicatorKind = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-kind')) === 'group' ? 'group' : 'indicator';
			$rawSourceStatus = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-source-status'));
			$sourceStatus = in_array($rawSourceStatus, array('archived', 'unavailable'), true) ? $rawSourceStatus : '';
			$isOverdue = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-overdue')) === '1';
			if ($sourceStatus !== '') {
				$isOverdue = false;
			}
			$overdueSeverity = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-overdue-severity')) === 'warning' ? 'warning' : 'error';
			$title = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-title'));
			$value = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-value'));
			$date = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-date'));
			$status = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-status'));
			$description = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-indicator-description'));
			$title = $title !== '' ? $title : ('Indicateur #' . $indicatorId);
			$targetUrl = $indicatorKind === 'group' ? '#stats' : ('#stats-i' . $indicatorId);

			$html = '<span class="omo-indicator-embed' . ($sourceStatus !== '' ? ' omo-indicator-embed--unavailable' : ($isOverdue ? ($overdueSeverity === 'warning' ? ' omo-indicator-embed--warning' : ' omo-indicator-embed--overdue') : ($status !== '' ? ' omo-indicator-embed--current' : ''))) . '"'
				. ' data-omo-embed-type="indicator"'
				. ' data-omo-indicator-id="' . $indicatorId . '"'
				. ($sourceStatus !== '' ? ' data-omo-indicator-source-status="' . $sourceStatus . '"' : '')
				. ' data-omo-indicator-kind="' . $indicatorKind . '">';
			$statusDotClass = $sourceStatus !== '' ? ' omo-indicator-embed__status-dot--unknown' : ($isOverdue ? ($overdueSeverity === 'warning' ? ' omo-indicator-embed__status-dot--warning' : ' omo-indicator-embed__status-dot--overdue') : ($status !== '' ? ' omo-indicator-embed__status-dot--current' : ' omo-indicator-embed__status-dot--unknown'));
			$html .= '<span class="omo-indicator-embed__main">' . self::renderIndicatorEmbedChart($element) . '<span class="omo-indicator-embed__copy">';
			$html .= '<strong><a class="omo-indicator-embed__title" href="' . htmlspecialchars($targetUrl, ENT_QUOTES, 'UTF-8') . '">'
				. '<span class="omo-indicator-embed__status-dot' . $statusDotClass . '" aria-hidden="true"></span><span>'
				. htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
				. '</span></a></strong>';
			if ($description !== '') {
				$html .= '<span class="omo-indicator-embed__description">' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '</span>';
			}
			$html .= '</span><span class="omo-indicator-embed__values">';
			if ($value !== '') {
				$html .= '<b>' . htmlspecialchars($value, ENT_QUOTES, 'UTF-8') . '</b>';
			}
			if ($date !== '') {
				$html .= '<time>' . htmlspecialchars($date, ENT_QUOTES, 'UTF-8') . '</time>';
			}
			if ($status !== '') {
				$html .= '<em>' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '</em>';
			}
			return $html . '</span></span></span></span>';
		}

		protected function renderExternalLinkForViewer(): string
		{
			$externalUrl = $this->getExternalUrl();
			if ($externalUrl === '') {
				return ('<div class="omo-document-external omo-document-external--invalid">' . self::uiMessage('copy.aucune_url_n_est_encore_definie_pour_ce_document') . '</div>');
			}

			$escapedUrl = htmlspecialchars($externalUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
			$linkHtml = '<a class="generic-action-button generic-action-button--secondary omo-document-external__link" href="'
				. $escapedUrl
				. '" target="_blank" rel="noopener noreferrer">Ouvrir le site</a>';

			if ($this->shouldOpenExternalLinkInNewWindow()) {
				return ('<div class="omo-document-external omo-document-external--window">' . '<p>' . self::uiMessage('copy.ce_document_ouvre_un_site_externe_dans_une_nouvelle_fenetre') . '</p>' . $linkHtml . '</div>');
			}

			return ('<div class="omo-document-external omo-document-external--iframe">' . '<div class="omo-document-external__toolbar">' . '<span class="omo-document-external__hint">' . self::uiMessage('copy.site_externe_affiche_dans_omo') . '</span>' . $linkHtml . '</div>' . '<iframe class="omo-document-external__frame" src="' . $escapedUrl . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade">' . '</iframe>' . '<p class="omo-document-external__fallback">' . self::uiMessage('copy.si_le_site_refuse_l_affichage_en_iframe_utilisez_le_bouton_pour_l_ouvr') . '</p>' . '</div>');
		}

		protected function renderEtherpadForViewer(): string
		{
			$openUrl = $this->buildEtherpadOpenUrl();
			if ($openUrl === '' || $this->getEtherpadPadId() === '') {
				return ('<div class="omo-document-etherpad omo-document-etherpad--empty">' . self::uiMessage('copy.aucun_pad_etherpad_n_est_associe_a_ce_document') . '</div>');
			}

			require_once dirname(__DIR__, 2) . '/common/etherpad.php';
			$organization = new \dbObject\Organization();
			$etherpadOrigin = $organization->load((int)$this->get('IDorganization'))
				? omoEtherpadGetOrigin($organization)
				: '';
			$themeOriginAttribute = $etherpadOrigin !== ''
				? ' data-omo-theme-message-origin="' . htmlspecialchars($etherpadOrigin, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"'
				: '';

			return '<div class="omo-document-etherpad">'
				. '<iframe class="omo-document-etherpad__frame" src="'
				. htmlspecialchars($openUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
				. '"' . $themeOriginAttribute . ' loading="lazy" allow="clipboard-read; clipboard-write; fullscreen" allowfullscreen referrerpolicy="same-origin"></iframe>'
				. '</div>';
		}

		protected function renderEtherpadSnapshotForViewer(): string
		{
			$padId = $this->getEtherpadPadId();
			$organizationId = (int)$this->get('IDorganization');
			if ($padId === '' || $organizationId <= 0) {
				return ('<div class="omo-document-etherpad omo-document-etherpad--empty">' . self::uiMessage('copy.aucun_pad_etherpad_n_est_associe_a_ce_document') . '</div>');
			}

			require_once dirname(__DIR__, 2) . '/common/etherpad.php';
			$organization = new \dbObject\Organization();
			if (!$organization->load($organizationId) || !omoEtherpadHasConfig($organization)) {
				return ('<div class="omo-document-etherpad omo-document-etherpad--empty">' . self::uiMessage('copy.le_serveur_etherpad_n_est_pas_disponible') . '</div>');
			}

			$htmlResult = omoEtherpadGetReadOnlyContent($organization, $padId);
			if (!($htmlResult['status'] ?? false)) {
				return '<div class="omo-document-etherpad omo-document-etherpad--empty">Impossible de charger le contenu Etherpad.</div>';
			}

			return '<div class="omo-document-etherpad-snapshot">'
				. (string)$htmlResult['html']
				. '</div>';
		}

		protected function renderEthercalcForViewer(): string
		{
			$openUrl = $this->buildEthercalcOpenUrl();
			if ($openUrl === '' || $this->getEthercalcRoomId() === '') {
				return ('<div class="omo-document-ethercalc omo-document-ethercalc--empty">' . self::uiMessage('copy.aucun_tableur_collaboratif_n_est_associe_a_ce_document') . '</div>');
			}

			return '<iframe class="omo-document-ethercalc__frame" src="'
				. htmlspecialchars($openUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
				. '" loading="lazy" scrolling="no" allow="clipboard-read; clipboard-write; fullscreen" allowfullscreen referrerpolicy="no-referrer"></iframe>';
		}

		protected function renderEthercalcSnapshotForViewer(): string
		{
			return ('<div class="omo-document-ethercalc-snapshot">' . self::uiMessage('copy.tableur_collaboratif_a_consulter_dans_omo') . '</div>');
		}

		protected function renderSpaceDeckFrameForViewer(string $openUrl): string
		{
			return '<div class="omo-document-spacedeck">'
				. '<iframe class="omo-document-spacedeck__frame" src="'
				. htmlspecialchars($openUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
				. '" loading="lazy" allow="clipboard-read; clipboard-write; fullscreen" allowfullscreen referrerpolicy="same-origin"></iframe>'
				. '</div>';
		}

		protected function renderCollaboraFrameForViewer(string $openUrl): string
		{
			return '<div class="omo-document-collabora">'
				. '<iframe class="omo-document-collabora__frame" src="'
				. htmlspecialchars($openUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
				. '" data-omo-collabora-document-id="' . (int)$this->getId()
				. '" loading="lazy" allow="clipboard-read *; clipboard-write *; fullscreen" allowfullscreen referrerpolicy="same-origin"></iframe>'
				. '</div>';
		}

		protected function renderUploadedFileForViewer(): string
		{
			if (!$this->hasStoredFile()) {
				return ('<div class="omo-document-file omo-document-file--empty">' . self::uiMessage('copy.aucun_fichier_n_est_actuellement_televerse_pour_ce_document') . '</div>');
			}

			$isStoredPdf = $this->isStoredPdfFile();
			$collaboraOpenUrl = $isStoredPdf ? '' : $this->buildCollaboraOpenUrl();
			if ($collaboraOpenUrl !== '') {
				require_once dirname(__DIR__, 2) . '/common/collabora.php';
				$organization = new \dbObject\Organization();
				if (
					$organization->load((int)$this->get('IDorganization'))
					&& $organization->hasDocumentStorage()
					&& omoCollaboraHasConfig($organization)
				) {
					return $this->renderCollaboraFrameForViewer($collaboraOpenUrl);
				}
			}

			$downloadUrl = $this->buildStoredFileDownloadUrl();
			$inlineMediaUrl = $this->buildStoredFileDownloadUrl(true);
			$storedFileKind = $this->getStoredFileKind();
			if ($isStoredPdf) {
				return '<div class="omo-document-file__media omo-document-file__media--pdf">'
					. '<iframe class="omo-document-file__pdf-frame" src="'
					. htmlspecialchars($inlineMediaUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
					. '" title="' . htmlspecialchars($this->getStoredFileDownloadName(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
					. '" loading="lazy" allow="fullscreen" allowfullscreen></iframe>'
					. '</div>';
			}
			$fileSize = $this->getStoredFileSize();
			$fileMeta = array();
			if ($this->getStoredFileMimeType() !== '') {
				$fileMeta[] = htmlspecialchars($this->getStoredFileMimeType(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
			}
			if ($fileSize > 0) {
				$fileMeta[] = number_format($fileSize, 0, '.', '\'') . ' octets';
			}

			$mediaHtml = '';
			if ($storedFileKind === 'image') {
				$mediaHtml = '<div class="omo-document-file__media omo-document-file__media--image">'
					. '<img src="' . htmlspecialchars($inlineMediaUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" alt="'
					. htmlspecialchars($this->getStoredFileDownloadName(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" loading="lazy">'
					. '</div>';
			} elseif ($storedFileKind === 'audio') {
				$mediaHtml = '<div class="omo-document-file__media omo-document-file__media--audio">'
					. '<audio controls preload="metadata" src="' . htmlspecialchars($inlineMediaUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">'
					. 'Votre navigateur ne peut pas lire ce fichier audio.'
					. '</audio>'
					. '</div>';
			}

			return ('<div class="omo-document-file omo-document-file--' . htmlspecialchars($storedFileKind, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">' . '<div class="omo-document-file__title">' . htmlspecialchars($this->getStoredFileDownloadName(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</div>' . $mediaHtml . count($fileMeta) > 0
					? '<div class="omo-document-file__meta">' . implode(' · ', $fileMeta) . '</div>'
					: '' . '<a class="generic-action-button generic-action-button--main omo-document-file__download" href="' . htmlspecialchars($downloadUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">' . self::uiMessage('copy.telecharger_le_fichier') . '</a>' . '</div>');
		}

		protected function renderResolvedHtmlNode(\DOMNode $node, int $organizationId, array $options = array()): string
		{
			if ($node->nodeType === XML_TEXT_NODE) {
				return htmlspecialchars((string)($node->nodeValue ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
			}

			if ($node->nodeType !== XML_ELEMENT_NODE || !($node instanceof \DOMElement)) {
				return '';
			}

			if (self::isDocumentEmbedElement($node)) {
				return $this->renderEmbeddedDocumentReference($node, $organizationId, $options);
			}

			if (self::isDecisionEmbedElement($node)) {
				return self::buildDecisionEmbedDisplayHtml(
					(int)$node->getAttribute('data-omo-decision-id'),
					trim((string)self::getDocumentEmbedAttributeValue($node, 'data-omo-decision-title')),
					trim((string)self::getDocumentEmbedAttributeValue($node, 'data-omo-decision-type')),
					trim((string)self::getDocumentEmbedAttributeValue($node, 'data-omo-decision-summary'))
				);
			}

			if (self::isEventEmbedElement($node)) {
				return self::buildEventEmbedDisplayHtml(
					(int)$node->getAttribute('data-omo-event-id'),
					trim((string)self::getDocumentEmbedAttributeValue($node, 'data-omo-event-title')),
					trim((string)self::getDocumentEmbedAttributeValue($node, 'data-omo-event-schedule')),
					trim((string)self::getDocumentEmbedAttributeValue($node, 'data-omo-event-location'))
					?: trim((string)self::getDocumentEmbedAttributeValue($node, 'data-omo-event-description'))
				);
			}

			if (self::isProjectEmbedElement($node)) {
				if (isset($options['pvParticipationLink'])) return htmlspecialchars($node->getAttribute('data-omo-project-title'), ENT_QUOTES, 'UTF-8');
				return self::renderEmbeddedProjectReference($node, $organizationId);
			}

			if (self::isChecklistEmbedElement($node)) {
				if (isset($options['pvParticipationLink'])) return htmlspecialchars($node->getAttribute('data-omo-checklist-title'), ENT_QUOTES, 'UTF-8');
				return self::renderEmbeddedChecklistReference($node, $organizationId);
			}

			if (self::isIndicatorEmbedElement($node)) {
				return self::buildIndicatorEmbedDisplayHtml($node);
			}

			$tagName = strtolower((string)$node->tagName);
			if ($tagName === '') {
				return '';
			}

			if ($tagName === 'br') {
				return '<br>';
			}

			$attributes = '';
			if ($tagName === 'a') {
				$href = trim((string)$node->getAttribute('href'));
				if ($href !== '') {
					$attributes .= ' href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '"';
				}

				$target = trim((string)$node->getAttribute('target'));
				if ($target !== '') {
					$attributes .= ' target="' . htmlspecialchars($target, ENT_QUOTES, 'UTF-8') . '"';
				}

				$rel = trim((string)$node->getAttribute('rel'));
				if ($rel !== '') {
					$attributes .= ' rel="' . htmlspecialchars($rel, ENT_QUOTES, 'UTF-8') . '"';
				}
			}

			$backgroundColorStyle = \dbObject\PropertyFormat::sanitizeBackgroundColorStyle($node->getAttribute('style'));
			if ($backgroundColorStyle !== '') {
				$attributes .= ' style="' . htmlspecialchars($backgroundColorStyle, ENT_QUOTES, 'UTF-8') . '"';
			}

			$childrenHtml = '';
			foreach ($node->childNodes as $childNode) {
				$childrenHtml .= $this->renderResolvedHtmlNode($childNode, $organizationId, $options);
			}

			return '<' . $tagName . $attributes . '>' . $childrenHtml . '</' . $tagName . '>';
		}

		protected function renderEmbeddedDocumentReference(\DOMElement $element, int $organizationId, array $options = array()): string
		{
			$targetDocumentId = (int)trim((string)$element->getAttribute('data-omo-document-id'));
			$fallbackTitle = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-document-title'));
			$fallbackDescription = trim((string)self::getDocumentEmbedAttributeValue($element, 'data-omo-document-description'));
			$isCompactEmbed = !empty($options['compactEmbeds']);
			if ($isCompactEmbed) {
				$fallbackDescription = self::truncateEmbeddedReferenceSummary($fallbackDescription);
			}

			if ($targetDocumentId <= 0) {
				return self::buildDocumentEmbedDisplayHtml(0, $fallbackTitle, $fallbackDescription, '', 'unresolved', 'Reference invalide.');
			}

			$visitedIds = isset($options['visitedIds']) && is_array($options['visitedIds'])
				? $options['visitedIds']
				: array();
			$currentDocumentId = (int)$this->getId();
			if ($currentDocumentId > 0) {
				$visitedIds[$currentDocumentId] = true;
			}

			if (!empty($visitedIds[$targetDocumentId])) {
				return self::buildDocumentEmbedDisplayHtml($targetDocumentId, $fallbackTitle, $fallbackDescription, '', 'cycle', self::uiMessage('copy.reference_circulaire_detectee'));
			}

			$remainingDepth = isset($options['maxDepth']) ? max(0, (int)$options['maxDepth']) : 4;
			if ($remainingDepth <= 0) {
				return self::buildDocumentEmbedDisplayHtml($targetDocumentId, $fallbackTitle, $fallbackDescription, '', 'depth-limit', 'Profondeur maximale atteinte.');
			}

			$targetDocument = new \dbObject\Document();
			if (!$targetDocument->load($targetDocumentId)) {
				return self::buildDocumentEmbedDisplayHtml($targetDocumentId, $fallbackTitle, $fallbackDescription, '', 'missing', 'Document introuvable.');
			}

			if (!$targetDocument->canBeEmbedded()) {
				return self::buildDocumentEmbedDisplayHtml($targetDocumentId, $fallbackTitle, $fallbackDescription, '', 'unsupported', self::uiMessage('copy.ce_type_de_document_ne_peut_pas_etre_integre_ici'));
			}

			$targetOrganizationId = (int)$targetDocument->get('IDorganization');
			$targetHolonId = (int)$targetDocument->get('IDholon');
			if (!empty($options['readOnlyLink'])) {
				$canViewTarget = $targetDocument->canReadFromLink((int)($options['viewerUserId'] ?? \commonGetCurrentUserId()));
			} elseif (isset($options['pvParticipationLink'])) {
				$canViewTarget = $options['pvParticipationLink'] instanceof DocumentShareLink
					&& $options['pvParticipationLink']->getReadablePvEmbeddedDocument($targetDocumentId) !== null;
			} else {
				$canViewTarget = $targetOrganizationId > 0
					&& $targetDocument->canViewInOrganizationContext(
						$targetOrganizationId,
						$targetHolonId > 0 ? $targetHolonId : null
					);
			}

			$targetTitle = trim((string)$targetDocument->get('title'));
			$targetDescription = trim((string)$targetDocument->get('description'));
			if (!$canViewTarget) {
				return self::buildDocumentEmbedDisplayHtml(
					$targetDocumentId,
					$fallbackTitle,
					$fallbackDescription,
					'',
					'forbidden',
					'Document non accessible dans ce contexte.'
				);
			}

			$sourceTitle = $targetTitle !== ''
				? $targetTitle
				: ($fallbackTitle !== '' ? $fallbackTitle : ('Document #' . $targetDocumentId));
			$sourceHolonLabel = '';
			if ($targetHolonId > 0) {
				$sourceHolon = new \dbObject\Holon();
				if ($sourceHolon->load($targetHolonId)) {
					$sourceHolonLabel = trim((string)$sourceHolon->getDisplayName());
				}
			}
			if ($sourceHolonLabel !== '') {
				$sourceTitle .= ' (' . $sourceHolonLabel . ')';
			}

			if ($isCompactEmbed || !$targetDocument->supportsHtmlContent()) {
				$html = self::buildDocumentEmbedDisplayHtml(
					$targetDocumentId,
					$targetTitle !== '' ? $targetTitle : $fallbackTitle,
					self::truncateEmbeddedReferenceSummary(
						$targetDescription !== '' ? $targetDescription : $fallbackDescription
					),
					'',
					'compact'
				);
				return !empty($options['readOnlyLink'])
					? str_replace('#documents-d' . $targetDocumentId . '"', htmlspecialchars($targetDocument->buildReaderUrl(), ENT_QUOTES, 'UTF-8') . '"', $html)
					: $html;
			}

			$childOptions = $options;
			$childOptions['visitedIds'] = $visitedIds;
			$childOptions['visitedIds'][$targetDocumentId] = true;
			$childOptions['maxDepth'] = $remainingDepth - 1;

			$bodyHtml = $targetDocument->renderResolvedHtmlForViewer(
				(string)$targetDocument->get('content'),
				$targetOrganizationId,
				$childOptions
			);

			return self::buildDocumentEmbedDisplayHtml(
				$targetDocumentId,
				$sourceTitle,
				$targetDescription !== '' ? $targetDescription : $fallbackDescription,
				$bodyHtml,
				'resolved'
			);
		}

		public function renderResolvedHtmlForViewer(string $contentHtml, int $organizationId, array $options = array()): string
		{
			$contentHtml = trim($contentHtml);
			$organizationId = (int)$organizationId;
			if ($contentHtml === '' || $organizationId <= 0) {
				return $contentHtml;
			}

			if (!class_exists('\DOMDocument')) {
				return $contentHtml;
			}

			$document = new \DOMDocument('1.0', 'UTF-8');
			$previousState = libxml_use_internal_errors(true);
			$document->loadHTML(
				'<?xml encoding="utf-8" ?><div>' . $contentHtml . '</div>',
				LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
			);
			libxml_clear_errors();
			libxml_use_internal_errors($previousState);

			$root = $document->documentElement;
			if (!$root) {
				return $contentHtml;
			}

			$html = '';
			foreach ($root->childNodes as $childNode) {
				$html .= $this->renderResolvedHtmlNode($childNode, $organizationId, $options);
			}

			return $html;
		}

		public function getRenderedContentForCurrentViewer(array $renderOptions = array()): string
		{
			if ($this->isPvDocument()) {
				return $this->renderPvForViewer($renderOptions);
			}

			if ($this->isExternalLink()) {
				return $this->renderExternalLinkForViewer();
			}

			if ($this->isUploadedFile()) {
				return $this->renderUploadedFileForViewer();
			}

			if ($this->isEtherpadDocument()) {
				return $this->renderEtherpadForViewer();
			}

			if ($this->isEthercalcDocument()) {
				return $this->renderEthercalcForViewer();
			}

			if ($this->isWhiteboardDocument()) {
				$openUrl = $this->buildSpaceDeckOpenUrl();
				return $openUrl !== ''
					? $this->renderSpaceDeckFrameForViewer($openUrl)
					: ('<div class="omo-document-spacedeck omo-document-spacedeck--empty">' . self::uiMessage('copy.le_tableau_blanc_collaboratif_n_est_pas_disponible') . '</div>');
			}

			return $this->renderResolvedHtmlForViewer(
				(string)$this->get('content'),
				(int)$this->get('IDorganization')
			);
		}

		protected static function buildLiveShareStateHash(array $payload): string
		{
			$hashSource = array(
				'title' => trim((string)($payload['title'] ?? '')),
				'description' => trim((string)($payload['description'] ?? '')),
				'updatedAt' => trim((string)($payload['updatedAt'] ?? '')),
				'isDraft' => !empty($payload['isDraft']) ? 1 : 0,
				'editingUserName' => trim((string)($payload['editingUserName'] ?? '')),
				'contentHash' => trim((string)($payload['contentHash'] ?? '')),
			);

			$encoded = json_encode($hashSource, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

			return sha1($encoded === false ? serialize($hashSource) : $encoded);
		}

		public function buildLiveSharePayload(bool $allowDraft = false, array $renderOptions = []): array
		{
			$snapshot = $this->getLiveContentSnapshot($allowDraft);
			$dateValue = $snapshot['date'] ?? null;
			$content = (string)($snapshot['content'] ?? '');
			$updatedAt = $dateValue instanceof \DateTimeInterface
				? $dateValue->format(\DateTimeInterface::ATOM)
				: null;
			$renderedContent = '';
			$contentHashSource = '';

			if ($this->isPvDocument()) {
				$renderedContent = $this->renderPvForViewer($renderOptions);
				$contentHashSource = $renderedContent;
			} elseif ($this->isExternalLink()) {
				$renderedContent = $this->renderExternalLinkForViewer();
				$contentHashSource = implode('|', array(
					$this->getExternalUrl(),
					$this->shouldOpenExternalLinkInNewWindow() ? '1' : '0',
				));
			} elseif ($this->isUploadedFile()) {
				$renderedContent = $this->renderUploadedFileForViewer();
				$contentHashSource = implode('|', array(
					trim((string)$this->get('storedfilepath')),
					$this->getStoredFileDownloadName(),
					$this->getStoredFileMimeType(),
					(string)$this->getStoredFileSize(),
				));
			} elseif ($this->isEtherpadDocument()) {
				$renderedContent = $this->renderEtherpadSnapshotForViewer();
				$contentHashSource = $renderedContent;
			} elseif ($this->isEthercalcDocument()) {
				$renderedContent = $this->renderEthercalcSnapshotForViewer();
				$contentHashSource = $renderedContent;
			} elseif ($this->isWhiteboardDocument()) {
					$renderedContent = ('<div class="omo-document-spacedeck-snapshot">' . self::uiMessage('copy.tableau_blanc_collaboratif_a_consulter_dans_omo') . '</div>');
				$contentHashSource = $renderedContent;
			} else {
				$renderedContent = $this->renderResolvedHtmlForViewer($content, (int)$this->get('IDorganization'), $renderOptions);
				$contentHashSource = $content;
			}

			$payload = array(
				'title' => trim((string)$this->get('title')),
				'description' => trim((string)$this->get('description')),
				'content' => $renderedContent,
				'isDraft' => !empty($snapshot['isDraft']),
				'editingUserName' => trim((string)($snapshot['editingUserName'] ?? '')),
				'updatedAt' => $updatedAt,
			);

			$payload['contentHash'] = sha1($contentHashSource);
			$payload['stateHash'] = self::buildLiveShareStateHash($payload);

			return $payload;
		}

		public function getPvPoints(bool $activeOnly = true)
		{
			$points = new \dbObject\ArrayDocumentPvPoint();
			$points->loadForDocument((int)$this->getId(), $activeOnly, true);
			return $points;
		}

		public function isUserPresentAtPvMeeting(int $userId, int $organizationId = 0): bool
		{
			$userId = (int)$userId;
			$organizationId = $organizationId > 0 ? (int)$organizationId : (int)$this->get('IDorganization');
			if (!$this->isPvDocument() || $userId <= 0 || $organizationId <= 0) {
				return false;
			}

			$event = $this->getAssociatedEvent();
			$attendanceEntries = $event instanceof \dbObject\Event
				? $event->getAttendanceEntries($organizationId)
				: $this->getInvitationAttendanceEntries($organizationId);
			foreach ($attendanceEntries as $attendanceEntry) {
				if (
					is_array($attendanceEntry)
					&& (int)($attendanceEntry['userId'] ?? 0) === $userId
					&& !empty($attendanceEntry['isPresent'])
				) {
					return true;
				}
			}

			return false;
		}

		public function canUserViewPvPoint(\dbObject\DocumentPvPoint $point, int $userId): bool
		{
			return (int)$point->get('IDdocument') === (int)$this->getId()
				&& (!$point->isConfidential()
					|| $this->isUserPresentAtPvMeeting($userId)
					|| $this->isPvEditor($userId)
					|| $point->isEditableByUser($userId));
		}

		public function getVisiblePvPointsForUser(int $userId, bool $activeOnly = true)
		{
			$points = $this->getPvPoints($activeOnly);
			if (!$this->isPvDocument()) {
				return $points;
			}

			$itemsById = array();
			$visibleIds = array();
			$isUserPresent = $this->isUserPresentAtPvMeeting($userId);
			$isUserPvEditor = $this->isPvEditor($userId);
			foreach ($points as $point) {
				if (!($point instanceof \dbObject\DocumentPvPoint) || (int)$point->getId() <= 0) {
					continue;
				}
				$itemsById[(int)$point->getId()] = $point;
				if ($point->isGroup()) {
					$visibleIds[(int)$point->getId()] = true;
					continue;
				}
				if (!$point->isConfidential()
					|| $isUserPresent
					|| $isUserPvEditor
					|| $point->isEditableByUser($userId)) {
					$visibleIds[(int)$point->getId()] = true;
				}
			}

			foreach (array_keys($visibleIds) as $pointId) {
				$parentId = (int)($itemsById[$pointId]->get('IDparent') ?? 0);
				$visitedParentIds = array();
				while ($parentId > 0 && isset($itemsById[$parentId]) && !isset($visitedParentIds[$parentId])) {
					$visitedParentIds[$parentId] = true;
					$parent = $itemsById[$parentId];
					if (!$parent->isGroup()) {
						break;
					}
					$visibleIds[$parentId] = true;
					$parentId = (int)$parent->get('IDparent');
				}
			}

			$points->exchangeArray(array_values(array_filter($points->getArrayCopy(), static function ($point) use ($visibleIds): bool {
				return $point instanceof \dbObject\DocumentPvPoint && isset($visibleIds[(int)$point->getId()]);
			})));
			return $points;
		}

		public function getPvApplicationTabs(bool $hydrate = false)
		{
			$tabs = new \dbObject\ArrayDocumentApplicationTab();
			$tabs->loadForDocument((int)$this->getId(), $hydrate);
			return $tabs;
		}

		public function copyPvApplicationTabsFromTemplate(\dbObject\Document $template): array
		{
			if (
				(int)$this->getId() <= 0
				|| !$this->isPvDocument()
				|| !$template->isPvTemplate()
				|| (int)$this->get('IDorganization') !== (int)$template->get('IDorganization')
			) {
				return array('status' => false, 'text' => self::uiMessage('modele_de_pv_invalide_pour_les_applications_de_reunion'));
			}

			$copiedCount = 0;
			foreach ($template->getPvApplicationTabs(true) as $sourceTab) {
				if (!($sourceTab instanceof \dbObject\DocumentApplicationTab)) {
					continue;
				}

				$targetTab = new \dbObject\DocumentApplicationTab();
				$targetTab->set('IDdocument', (int)$this->getId());
				$targetTab->set('IDapplication', (int)$sourceTab->get('IDapplication'));
				$targetTab->set('position', (int)$sourceTab->get('position'));
				$targetTab->setViewParametersArray($sourceTab->getViewParametersArray());
				$targetTab->set('datecreation', new \DateTimeImmutable());

				$saveResult = $targetTab->save();
				if (!is_array($saveResult) || empty($saveResult['status'])) {
					return is_array($saveResult)
						? $saveResult
						: array('status' => false, 'text' => self::uiMessage('impossible_de_copier_une_application_du_modele_de_pv'));
				}
				$copiedCount++;
			}

			return array('status' => true, 'copiedCount' => $copiedCount);
		}

		public function copyPvAgendaFromTemplate(\dbObject\Document $template, int $organizationId, int $userId, ?int $contextHolonId = null): array
		{
			if (
				(int)$this->getId() <= 0
				|| !$this->isPvDocument()
				|| (int)$this->get('IDorganization') !== $organizationId
				|| !$template->canUseAsPvTemplateInOrganizationContext($organizationId, $contextHolonId)
			) {
				return array('status' => false, 'text' => self::uiMessage('modele_de_pv_invalide_ou_inaccessible'));
			}

			$sourceItems = $template->getPvPoints(true);
			$childrenByParent = array();
			foreach ($sourceItems as $sourceItem) {
				if (!($sourceItem instanceof \dbObject\DocumentPvPoint) || (int)$sourceItem->getId() <= 0) {
					continue;
				}
				$childrenByParent[max(0, (int)$sourceItem->get('IDparent'))][] = $sourceItem;
			}

			foreach ($childrenByParent as &$siblings) {
				usort($siblings, static function ($left, $right): int {
					$positionComparison = (int)$left->get('position') <=> (int)$right->get('position');
					return $positionComparison !== 0
						? $positionComparison
						: (int)$left->getId() <=> (int)$right->getId();
				});
			}
			unset($siblings);

			$copiedIds = array();
			$visitedIds = array();
			$copyChildren = function (int $sourceParentId, int $targetParentId = 0) use (&$copyChildren, &$copiedIds, &$visitedIds, &$childrenByParent, $userId): array {
				foreach ($childrenByParent[$sourceParentId] ?? array() as $sourceItem) {
					$sourceItemId = (int)$sourceItem->getId();
					if ($sourceItemId <= 0 || isset($visitedIds[$sourceItemId])) {
						continue;
					}
					$visitedIds[$sourceItemId] = true;

					$targetItem = new \dbObject\DocumentPvPoint();
					$targetItem->set('IDdocument', (int)$this->getId());
					$targetItem->set('item_type', $sourceItem->get('item_type'));
					$targetItem->set('IDparent', $targetParentId > 0 ? $targetParentId : null);
					$targetItem->set('title', $sourceItem->get('title'));
					$targetItem->set('content', $sourceItem->isGroup() ? '' : $sourceItem->get('content'));
					$targetItem->set('position', (int)$sourceItem->get('position'));
					$targetItem->set('desired_duration_minutes', $sourceItem->isGroup() ? null : $sourceItem->get('desired_duration_minutes'));
					$targetItem->set('actual_duration_minutes', null);
					$targetItem->set('pointtype', $sourceItem->get('pointtype'));
					$targetItem->set('IDuser_author', null);
					$targetItem->set('author_email', null);
					$targetItem->set('IDholon_concerned', null);
					$targetItem->set('IDuser_modification', $userId > 0 ? $userId : null);
					$targetItem->set('IDuser_editing', null);
					$targetItem->set('edit_lock_token', null);
					$targetItem->set('dateedition', null);
					$targetItem->set('is_handled', 0);
					$targetItem->set('is_confidential', $sourceItem->isGroup() ? 0 : $sourceItem->isConfidential());
					$targetItem->set('active', 1);

					$saveResult = $targetItem->save();
					if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
						return is_array($saveResult)
							? $saveResult
							: array('status' => false, 'text' => self::uiMessage('impossible_de_copier_un_element_du_modele'));
					}

					$copiedIds[$sourceItemId] = (int)$targetItem->getId();
					if ($sourceItem->isGroup()) {
						$childrenResult = $copyChildren($sourceItemId, (int)$targetItem->getId());
						if (($childrenResult['status'] ?? false) !== true) {
							return $childrenResult;
						}
					}
				}

				return array('status' => true);
			};

			$copyResult = $copyChildren(0, 0);
			if (($copyResult['status'] ?? false) !== true) {
				return $copyResult;
			}

			// Invalid legacy parent links must not make an otherwise usable template fail.
			foreach ($sourceItems as $sourceItem) {
				if (!($sourceItem instanceof \dbObject\DocumentPvPoint) || isset($visitedIds[(int)$sourceItem->getId()])) {
					continue;
				}
				$childrenByParent[0] = array($sourceItem);
				$copyResult = $copyChildren(0, 0);
				if (($copyResult['status'] ?? false) !== true) {
					return $copyResult;
				}
			}

			$applicationTabsResult = $this->copyPvApplicationTabsFromTemplate($template);
			if (($applicationTabsResult['status'] ?? false) !== true) {
				return $applicationTabsResult;
			}

			return array(
				'status' => true,
				'copiedCount' => count($copiedIds),
				'copiedApplicationTabCount' => (int)($applicationTabsResult['copiedCount'] ?? 0),
			);
		}

		protected static function escapeViewerText($value): string
		{
			return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
		}

		protected static function buildPvSummaryPill(string $label): string
		{
			$label = trim($label);
			if ($label === '') {
				return '';
			}

			return '<span class="omo-pill">' . self::escapeViewerText($label) . '</span>';
		}

		protected static function buildPvFieldHtml(string $label, string $value): string
		{
			$label = trim($label);
			$value = trim($value);
			if ($label === '' || $value === '') {
				return '';
			}

			return '<span class="omo-document-pv__field">'
				. '<strong>' . self::escapeViewerText($label) . '</strong>'
				. '<span>' . self::escapeViewerText($value) . '</span>'
				. '</span>';
		}

		protected static function buildPvChipGroupHtml(string $label, array $items, string $modifier = ''): string
		{
			$cleanItems = array();
			foreach ($items as $item) {
				if (!is_array($item)) {
					continue;
				}

				$itemLabel = trim((string)($item['label'] ?? ''));
				if ($itemLabel === '') {
					continue;
				}

				$cleanItems[] = $itemLabel;
			}

			if (count($cleanItems) === 0) {
				return '';
			}

			$modifierClass = trim($modifier) !== ''
				? ' omo-document-pv__chip-group--' . preg_replace('/[^a-z0-9_-]+/i', '-', trim($modifier))
				: '';
			$html = '<div class="omo-document-pv__chip-group' . $modifierClass . '">';
			$html .= '<span class="omo-document-pv__chip-group-label">' . self::escapeViewerText($label) . '</span>';
			$html .= '<div class="omo-document-pv__chip-list">';

			foreach ($cleanItems as $itemLabel) {
				$html .= '<span class="omo-document-pv__chip">' . self::escapeViewerText($itemLabel) . '</span>';
			}

			$html .= '</div></div>';

			return $html;
		}

		protected static function formatPvDurationLabel($minutes, string $suffix): string
		{
			if ($minutes === null || $minutes === '') {
				return '';
			}

			return max(0, (int)$minutes) . ' min ' . trim($suffix);
		}

		public function getPvReportUnhandledItems(?int $viewerUserId = null): array
		{
			if (!in_array($this->getPvStage(), [self::PV_STAGE_REVIEW, self::PV_STAGE_VALIDATED], true)) return [];
			$userId = $viewerUserId ?? (function_exists('commonGetCurrentUserId') ? (int)\commonGetCurrentUserId() : (int)($_SESSION['currentUser'] ?? 0));
			$points = $this->getVisiblePvPointsForUser($userId, true);
			$byId = [];
			foreach ($points as $point) {
				if ($point instanceof \dbObject\DocumentPvPoint) $byId[(int)$point->getId()] = $point;
			}
			$items = [];
			foreach (\dbObject\DocumentPvPoint::buildHierarchyPositionLabels($points) as $pointId => $label) {
				$point = $byId[$pointId];
				if ($point->isGroup() || $point->isHandled() || $point->isConfidential()) continue;
				$organizationId = (int)$this->get('IDorganization');
				$movementDestination = $point->getMovementDestinationData($organizationId);
				$items[] = [
					'title' => (string)$point->get('title'),
					'url' => $movementDestination['url'] ?? '',
					'movementDestinationLabel' => $movementDestination['label'] ?? '',
					'isAbandoned' => $point->isAbandoned(),
					'authorLabel' => $point->getAuthorDisplayName($organizationId),
					'desiredDurationMinutes' => $point->getDurationMinutesValue('desired_duration_minutes'),
					'priority' => \dbObject\DocumentPvPoint::normalizePriority($point->get('priority')),
					'pointType' => \dbObject\DocumentPvPoint::normalizePointType($point->get('pointtype')),
				];
			}
			return $items;
		}

		public function renderPvUnhandledPointsForViewer(?int $viewerUserId = null): string
		{
			$items = $this->getPvReportUnhandledItems($viewerUserId);
			if (!$items) return '';
			require_once dirname(__DIR__, 2) . '/common/document/pv-report.php';
			return \commonPvReportRenderUnhandledPoints($items);
		}

		protected function renderPvForViewer(array $renderOptions = array()): string
		{
			if (!\dbObject\DocumentPvPoint::hasPointTable()) {
				return ('<div class="omo-document-pv omo-document-pv--empty">' . '<p class="omo-document-pv__empty">' . self::uiMessage('copy.la_structure_pv_n_est_pas_encore_disponible_dans_cette_base') . '</p>' . '</div>');
			}

			$organizationId = (int)$this->get('IDorganization');
			$currentUserId = $renderOptions['viewerUserId'] ?? (function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0));
			$points = $this->getVisiblePvPointsForUser($currentUserId, true);
			$isReport = in_array($this->getPvStage(), [self::PV_STAGE_REVIEW, self::PV_STAGE_VALIDATED], true);
			$reportPositions = $isReport ? DocumentPvPoint::buildReportPositionMap($points) : [];
			$unhandledHtml = $isReport ? $this->renderPvUnhandledPointsForViewer($currentUserId) : '';
			$includeDiscussionLinks = !empty($renderOptions['includePvDiscussionLinks']);
			$discussionLabels = is_array($renderOptions['pvDiscussionLabels'] ?? null)
				? $renderOptions['pvDiscussionLabels']
				: array();
			$discussionSummaries = array();
			if ($includeDiscussionLinks && in_array($this->getPvStage(), [self::PV_STAGE_REVIEW, self::PV_STAGE_VALIDATED], true)) {
				$discussionPointIds = array();
				foreach ($points as $discussionPoint) {
					if ($discussionPoint instanceof \dbObject\DocumentPvPoint && !$discussionPoint->isGroup()
						&& (!$isReport || $discussionPoint->isHandled())) {
						$discussionPointIds[] = (int)$discussionPoint->getId();
					}
				}
				if (count($discussionPointIds) > 0) {
					$discussionSummaries = \dbObject\ChatThread::getSubjectDiscussionSummaries(
						$organizationId,
						\dbObject\ChatThread::SUBJECT_DOCUMENT_PV_POINT,
						$discussionPointIds,
						$currentUserId
					);
				}
			}
			$positionLabels = \dbObject\DocumentPvPoint::buildHierarchyPositionLabels($points, $reportPositions);
			$itemsByParent = array();
			foreach ($points as $item) {
				if (!($item instanceof \dbObject\DocumentPvPoint)) {
					continue;
				}
				$itemsByParent[max(0, (int)$item->get('IDparent'))][] = $item;
			}
			foreach ($itemsByParent as &$siblings) {
				usort($siblings, static function ($left, $right) use ($reportPositions): int {
					$positionComparison = ($reportPositions[$left->getId()] ?? (int)$left->get('position'))
						<=> ($reportPositions[$right->getId()] ?? (int)$right->get('position'));
					return $positionComparison !== 0 ? $positionComparison : (int)$left->getId() <=> (int)$right->getId();
				});
			}
			unset($siblings);
			$orderedItems = array();
			$visitedItemIds = array();
			$appendItems = function (int $parentId, int $depth) use (&$appendItems, &$orderedItems, &$visitedItemIds, $itemsByParent): void {
				foreach ($itemsByParent[$parentId] ?? array() as $item) {
					$itemId = (int)$item->getId();
					if ($itemId <= 0 || isset($visitedItemIds[$itemId])) {
						continue;
					}
					$visitedItemIds[$itemId] = true;
					$orderedItems[] = array('item' => $item, 'depth' => $depth);
					if ($item->isGroup()) {
						$appendItems($itemId, $depth + 1);
					}
				}
			};
			$appendItems(0, 0);
			if ($isReport) {
				$bodyIds = [];
				foreach (array_reverse($orderedItems) as $orderedItem) {
					$item = $orderedItem['item'];
					if ($item->isGroup() ? isset($bodyIds[(int)$item->getId()]) : $item->isHandled()) {
						$bodyIds[(int)$item->getId()] = true;
						$bodyIds[(int)$item->get('IDparent')] = true;
					}
				}
				$orderedItems = array_filter($orderedItems, static fn($entry): bool => isset($bodyIds[(int)$entry['item']->getId()]));
			}
			$proposalsByPoint = DeferredProposal::getReportDataForPvPoints($this,
				array_map(static fn($entry) => $entry['item'], $orderedItems));
			$includeProposalDetails = !array_key_exists('includePvProposalDetails', $renderOptions) || !empty($renderOptions['includePvProposalDetails']);
			$pointCount = 0;
			$totalDesiredMinutes = 0;
			$totalActualMinutes = 0;
			$hasDesiredMinutes = false;
			$hasActualMinutes = false;

			foreach ($points as $point) {
				if (!($point instanceof \dbObject\DocumentPvPoint)) {
					continue;
				}
				if ($point->isGroup() || ($isReport && !$point->isHandled())) {
					continue;
				}
				$pointCount += 1;

				$desiredMinutes = $point->getDurationMinutesValue('desired_duration_minutes');
				if ($desiredMinutes !== null) {
					$totalDesiredMinutes += $desiredMinutes;
					$hasDesiredMinutes = true;
				}

				$actualMinutes = $point->getDurationMinutesValue('actual_duration_minutes');
				if ($actualMinutes !== null) {
					$totalActualMinutes += $actualMinutes;
					$hasActualMinutes = true;
				}
			}

			$html = '<div class="omo-document-pv">';
			$html .= '<section class="omo-document-pv__summary">';
			$html .= '<div class="omo-document-pv__summary-pills">';
			$html .= self::buildPvSummaryPill($pointCount . ' point' . ($pointCount > 1 ? 's' : ''));

			if ($hasDesiredMinutes) {
				$html .= self::buildPvSummaryPill('Souhaite ' . $totalDesiredMinutes . ' min');
			}

			if ($hasActualMinutes) {
				$html .= self::buildPvSummaryPill(self::uiMessage('copy.reel_totalactualminutes_min', ['totalActualMinutes' => $totalActualMinutes]));
			}

			$html .= '</div>';
			$html .= '</section>';

			if ($pointCount === 0) {
				if ($unhandledHtml !== '') {
					$html .= $unhandledHtml;
				} elseif ($isReport) {
					require_once dirname(__DIR__, 2) . '/common/document/pv-report.php';
					$html .= '<p class="omo-document-pv__empty">' . self::escapeViewerText(\commonPvReportT('pv.report.empty')) . '</p>';
				} else {
					$html .= ('<p class="omo-document-pv__empty">' . self::uiMessage('copy.aucun_point_a_l_ordre_du_jour_pour_ce_pv') . '</p>');
				}
				$html .= '</div>';
				return $html;
			}

			$html .= '<div class="omo-document-pv__points">';

			foreach ($orderedItems as $orderedItem) {
				$point = $orderedItem['item'] ?? null;
				$depth = max(0, (int)($orderedItem['depth'] ?? 0));
				if (!($point instanceof \dbObject\DocumentPvPoint)) {
					continue;
				}

				if ($point->isGroup()) {
					$html .= '<section class="omo-document-pv__group" style="margin-left:' . min(120, $depth * 18) . 'px">'
						. '<h3 class="omo-document-pv__group-title"><span class="omo-document-pv__group-order">' . self::escapeViewerText((string)($positionLabels[(int)$point->getId()] ?? '')) . '</span>'
						. self::escapeViewerText((string)$point->get('title')) . '</h3>'
						. '</section>';
					continue;
				}

				$pointData = $point->buildViewerData($organizationId, 0, '', $renderOptions);
				$pointData['positionLabel'] = (string)($positionLabels[(int)$point->getId()] ?? '');
				$pointTypeClass = preg_replace('/[^a-z0-9_-]+/i', '-', (string)($pointData['pointType'] ?? 'information'));
				$pointTypeIconMap = array(
					'information' => '/omo/assets/images/documents/pv-point-type/information.png',
					'consultation' => '/omo/assets/images/documents/pv-point-type/consultation.png',
					'decision' => '/omo/assets/images/documents/pv-point-type/decision.png',
				);
				$pointTypeIcon = isset($pointTypeIconMap[$pointTypeClass])
					? $pointTypeIconMap[$pointTypeClass]
					: $pointTypeIconMap['information'];
				$pointFields = '';
				$pointFields .= self::buildPvFieldHtml('Auteur', (string)($pointData['authorLabel'] ?? ''));
				$pointFields .= self::buildPvFieldHtml(Organization::formatLexiconText('Holon concerné', Organization::getLexiconForOrganizationId($organizationId)), (string)($pointData['concernedHolonLabel'] ?? ''));
				$pointChips = '';
				$pointChips .= self::buildPvChipGroupHtml(Organization::formatLexiconText('Holons adresses', Organization::getLexiconForOrganizationId($organizationId)), (array)($pointData['addressedHolons'] ?? array()), 'holons');
				$pointChips .= self::buildPvChipGroupHtml('Tensions', (array)($pointData['tensions'] ?? array()), 'tensions');
				$desiredLabel = self::formatPvDurationLabel($pointData['desiredDurationMinutes'] ?? null, 'souhaites');
				$actualLabel = self::formatPvDurationLabel($pointData['actualDurationMinutes'] ?? null, 'reelles');

				$html .= '<article class="omo-document-pv__point" style="margin-left:' . min(120, $depth * 18) . 'px">';
				$html .= '<header class="omo-document-pv__point-head">';
				$html .= '<div class="omo-document-pv__point-order">' . self::escapeViewerText((string)($pointData['positionLabel'] ?? '')) . '</div>';
				$html .= '<div class="omo-document-pv__point-main">';
				$html .= '<div class="omo-document-pv__point-topline">';
				$html .= '<span class="omo-document-pv__point-type omo-document-pv__point-type--' . self::escapeViewerText($pointTypeClass) . '">'
					. '<img src="' . self::escapeViewerText($pointTypeIcon) . '" alt="" aria-hidden="true" class="omo-document-pv__point-type-icon">'
					. self::escapeViewerText((string)($pointData['pointTypeLabel'] ?? 'Information'))
					. '</span>';

				if ($desiredLabel !== '') {
					$html .= '<span class="omo-document-pv__point-duration">' . self::escapeViewerText($desiredLabel) . '</span>';
				}

				if ($actualLabel !== '') {
					$html .= '<span class="omo-document-pv__point-duration omo-document-pv__point-duration--actual">' . self::escapeViewerText($actualLabel) . '</span>';
				}

				$html .= '</div>';
				$html .= '<h3 class="omo-document-pv__point-title">' . self::escapeViewerText((string)($pointData['title'] ?? '')) . '</h3>';

				if ($pointFields !== '') {
					$html .= '<div class="omo-document-pv__point-fields">' . $pointFields . '</div>';
				}

				$html .= '</div>';
				$html .= '</header>';

				if ($pointChips !== '') {
					$html .= '<div class="omo-document-pv__point-chips">' . $pointChips . '</div>';
				}

				if (!empty($pointData['contentHtml'])) {
					$html .= '<div class="omo-document-pv__point-content prose">' . (string)$pointData['contentHtml'] . '</div>';
				}
				if (!empty($proposalsByPoint[(int)$point->getId()])) {
					require_once dirname(__DIR__, 2) . '/common/document/pv-report.php';
					$html .= \commonPvReportRenderProposals($proposalsByPoint[(int)$point->getId()], $includeProposalDetails);
				}

				$discussionSummary = $discussionSummaries[(int)$point->getId()] ?? array();
				if ($includeDiscussionLinks && (int)($discussionSummary['total_messages'] ?? 0) > 0) {
					$chatContext = json_encode(array(
						'oid' => $organizationId,
						'document_id' => (int)$this->getId(),
						'point_id' => (int)$point->getId(),
						'cid' => max(0, (int)($renderOptions['pvDiscussionContextHolonId'] ?? 0)),
					), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
					$chatLabels = json_encode(array(
						'loading' => (string)($discussionLabels['loading'] ?? 'Chargement de la discussion...'),
						'empty' => (string)($discussionLabels['empty'] ?? 'Aucun message pour le moment.'),
						'placeholder' => (string)($discussionLabels['placeholder'] ?? 'Lecture seule'),
						'send' => (string)($discussionLabels['send'] ?? 'Envoyer'),
						'changeDetails' => (string)($discussionLabels['changeDetails'] ?? 'Voir les modifications'),
						'contentExcerpt' => (string)($discussionLabels['contentExcerpt'] ?? 'Contenu (extrait)'),
					), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
					$html .= '<div class="omo-document-pv__point-discussion">'
						. '<a href="#" class="omo-document-pv__point-discussion-link" data-omo-chat-open data-omo-chat-readonly="1"'
						. ' data-omo-chat-endpoint="/omo/api/documents/pv/discussion.php"'
						. ' data-omo-chat-context="' . self::escapeViewerText($chatContext === false ? '{}' : $chatContext) . '"'
						. ' data-omo-chat-title="' . self::escapeViewerText((string)($discussionLabels['title'] ?? 'Discussion de relecture')) . '"'
						. ' data-omo-chat-point-title="' . self::escapeViewerText((string)($pointData['title'] ?? '')) . '"'
						. ' data-omo-chat-labels="' . self::escapeViewerText($chatLabels === false ? '{}' : $chatLabels) . '"'
						. '>' . self::escapeViewerText((string)($discussionLabels['link'] ?? 'Voir les corrections effectuées')) . '</a>'
						. '</div>';
				}

				if ($isReport && $point->isHandled()) {
					require_once dirname(__DIR__, 2) . '/common/document/pv-report.php';
					$html .= \commonPvReportRenderHandledAt($point->get('handled_at'));
				}
				$html .= '</article>';
			}

			$html .= '</div>';
			$html .= $unhandledHtml;
			$html .= '</div>';

			return $html;
		}

		public function isEditLockActive(?\DateTimeInterface $referenceDate = null): bool
		{
			$editingUserId = $this->getEditingUserId();
			$editingDate = $this->get('dateedition');
			if ($editingUserId <= 0 || !($editingDate instanceof \DateTimeInterface)) {
				return false;
			}

			$referenceTimestamp = $referenceDate instanceof \DateTimeInterface
				? (int)$referenceDate->getTimestamp()
				: time();

			return ((int)$editingDate->getTimestamp() + self::getEditLockTimeoutSeconds()) >= $referenceTimestamp;
		}

		protected function buildEditLockConflictResult(int $currentUserId = 0): array
		{
			$editingUserId = $this->getEditingUserId();
			$editingDate = $this->get('dateedition');
			$editingUserName = $this->getEditingUserDisplayName();
			$isOwnedByCurrentUser = $currentUserId > 0 && $editingUserId === $currentUserId;
			$message = $isOwnedByCurrentUser
				? self::uiMessage('copy.ce_document_est_deja_en_cours_d_edition_dans_votre_session')
				: self::uiMessage('copy.ce_document_est_deja_en_cours_d_edition');

			if (!$isOwnedByCurrentUser && $editingUserName !== '') {
				$message .= ' Utilisateur: ' . $editingUserName . '.';
			}

			$message .= self::uiMessage('copy.reessayez_dans_quelques_minutes');

			return array(
				'status' => false,
				'text' => $message,
				'lock' => array(
					'userId' => $editingUserId,
					'userName' => $editingUserName,
					'date' => $editingDate instanceof \DateTimeInterface ? $editingDate : null,
					'isOwnedByCurrentUser' => $isOwnedByCurrentUser,
					'timeoutSeconds' => self::getEditLockTimeoutSeconds(),
				),
			);
		}

		public function touchEditLock(int $organizationId, int $userId, $draftContent = null)
		{
			$organizationId = (int)$organizationId;
			$userId = (int)$userId;

			if (
				(int)$this->getId() <= 0
				|| (int)$this->get('IDorganization') !== $organizationId
				|| $userId <= 0
				|| !$this->canEditInOrganizationContext($organizationId, $userId, false)
			) {
				return array(
					'status' => false,
					'text' => self::uiMessage('acces_refuse'),
				);
			}

			$now = new \DateTimeImmutable();
			if ($this->isEditLockActive($now) && $this->getEditingUserId() !== $userId) {
				return $this->buildEditLockConflictResult($userId);
			}

			$this->set('IDuseredition', $userId);
			$this->set('dateedition', $now);
			if ($draftContent !== null) {
				$sanitizedDraftContent = !$this->supportsHtmlContent()
					? null
					: \dbObject\PropertyFormat::sanitizeHtml((string)$draftContent);
				$currentDraftContent = $this->supportsHtmlContent() ? (string)$this->get('contentedition') : null;

				$this->set('contentedition', $sanitizedDraftContent);
				if (!$this->supportsHtmlContent()) {
					$this->set('datecontentedition', null);
				} elseif ((string)$sanitizedDraftContent !== (string)$currentDraftContent) {
					$this->set('datecontentedition', $now);
				}
			}

			$saveResult = $this->save();
			if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
				return array(
					'status' => false,
					'text' => self::uiMessage('impossible_de_verrouiller_ce_document_pour_l_edition'),
				);
			}

			return array(
				'status' => true,
				'text' => self::uiMessage('verrou_d_edition_actif'),
				'lock' => array(
					'userId' => $userId,
					'userName' => $this->getEditingUserDisplayName(),
					'date' => $now,
					'timeoutSeconds' => self::getEditLockTimeoutSeconds(),
				),
			);
		}

		public function releaseEditLock(int $userId, $clearDraft = false)
		{
			$userId = (int)$userId;
			if ((int)$this->getId() <= 0 || $userId <= 0) {
				return array(
					'status' => false,
					'text' => self::uiMessage('verrou_introuvable'),
				);
			}

			if ($this->getEditingUserId() !== $userId) {
				return array(
					'status' => true,
					'text' => self::uiMessage('aucun_verrou_a_liberer'),
				);
			}

			$this->set('IDuseredition', null);
			$this->set('dateedition', null);
			if ($clearDraft) {
				$this->clearDraftContentState();
			}

			$saveResult = $this->save();
			if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
				return array(
					'status' => false,
					'text' => self::uiMessage('impossible_de_liberer_le_verrou_d_edition'),
				);
			}

			return array(
				'status' => true,
				'text' => self::uiMessage('verrou_d_edition_libere'),
			);
		}

		public function getParentDocument()
		{
			$parentDocumentId = (int)$this->get('IDdocument_parent');
			if ($parentDocumentId <= 0) {
				return null;
			}

			$parentDocument = new \dbObject\Document();
			return $parentDocument->load($parentDocumentId) ? $parentDocument : null;
		}

		public function getDirectChildren()
		{
			$children = new \dbObject\ArrayDocument();
			if ((int)$this->getId() <= 0) {
				return $children;
			}

			$children->load(array(
				'where' => array(
					array('field' => 'IDorganization', 'value' => (int)$this->get('IDorganization')),
					array('field' => 'IDdocument_parent', 'value' => (int)$this->getId()),
				),
				'orderBy' => array(
					array('field' => 'datemodification', 'dir' => 'DESC'),
					array('field' => 'id', 'dir' => 'DESC'),
				),
			));

			return $children;
		}

		public function getParentFolderChain(): array
		{
			$chain = array();
			$current = $this->getParentDocument();
			$visitedIds = array();

			while ($current instanceof \dbObject\Document && (int)$current->getId() > 0) {
				$currentId = (int)$current->getId();
				if (isset($visitedIds[$currentId])) {
					break;
				}

				$visitedIds[$currentId] = true;
				array_unshift($chain, $current);
				$current = $current->getParentDocument();
			}

			return $chain;
		}

		public function isDescendantOfDocument($documentId, $includeSelf = false): bool
		{
			$documentId = (int)$documentId;
			if ($documentId <= 0 || (int)$this->getId() <= 0) {
				return false;
			}

			if ($includeSelf && (int)$this->getId() === $documentId) {
				return true;
			}

			$current = $this->getParentDocument();
			$visitedIds = array();

			while ($current instanceof \dbObject\Document && (int)$current->getId() > 0) {
				$currentId = (int)$current->getId();
				if (isset($visitedIds[$currentId])) {
					break;
				}

				if ($currentId === $documentId) {
					return true;
				}

				$visitedIds[$currentId] = true;
				$current = $current->getParentDocument();
			}

			return false;
		}

		protected function resolveParentDocumentForContext(int $organizationId, ?int $parentDocumentId, $excludedDocumentId = 0): array
		{
			$organizationId = (int)$organizationId;
			$parentDocumentId = $parentDocumentId !== null ? (int)$parentDocumentId : 0;
			$excludedDocumentId = (int)$excludedDocumentId;

			if ($parentDocumentId <= 0) {
				return array(
					'status' => true,
					'parentDocument' => null,
					'holonId' => null,
				);
			}

			$parentDocument = new \dbObject\Document();
			if (
				!$parentDocument->load($parentDocumentId)
				|| (int)$parentDocument->get('IDorganization') !== $organizationId
				|| !$parentDocument->isFolder()
			) {
				return array(
					'status' => false,
					'text' => self::uiMessage('dossier_parent_introuvable'),
				);
			}

			if (
				$excludedDocumentId > 0
				&& (
					(int)$parentDocument->getId() === $excludedDocumentId
					|| $parentDocument->isDescendantOfDocument($excludedDocumentId, false)
				)
			) {
				return array(
					'status' => false,
					'text' => self::uiMessage('le_dossier_cible_est_invalide'),
				);
			}

			return array(
				'status' => true,
				'parentDocument' => $parentDocument,
				'holonId' => (int)$parentDocument->get('IDholon') > 0
					? (int)$parentDocument->get('IDholon')
					: null,
			);
		}

		protected function getOwnActivityDate()
		{
			$updatedAt = $this->get('datemodification');
			if ($updatedAt instanceof \DateTimeInterface) {
				return $updatedAt;
			}

			$createdAt = $this->get('datecreation');
			return $createdAt instanceof \DateTimeInterface ? $createdAt : null;
		}

		protected function getOwnActivityUserId(): int
		{
			$userId = (int)$this->get('IDusermodification');
			if ($userId > 0) {
				return $userId;
			}

			$userId = (int)$this->get('IDusercreation');
			if ($userId > 0) {
				return $userId;
			}

			return (int)$this->get('IDuser');
		}

		public function getActivityMetadata(array &$visited = array()): array
		{
			$documentId = (int)$this->getId();
			if ($documentId > 0 && isset($visited[$documentId])) {
				return array(
					'date' => $this->getOwnActivityDate(),
					'userId' => $this->getOwnActivityUserId(),
				);
			}

			if ($documentId > 0) {
				$visited[$documentId] = true;
			}

			$latestDate = $this->isFolder()
				? null
				: $this->getOwnActivityDate();
			$latestUserId = $this->getOwnActivityUserId();

			if ($this->isFolder()) {
				foreach ($this->getDirectChildren() as $childDocument) {
					if (!($childDocument instanceof \dbObject\Document)) {
						continue;
					}

					$childActivity = $childDocument->getActivityMetadata($visited);
					$childDate = $childActivity['date'] ?? null;
					if (
						$childDate instanceof \DateTimeInterface
						&& (
							!($latestDate instanceof \DateTimeInterface)
							|| $childDate->getTimestamp() > $latestDate->getTimestamp()
						)
					) {
						$latestDate = $childDate;
						$latestUserId = (int)($childActivity['userId'] ?? 0);
					}
				}

				if (!($latestDate instanceof \DateTimeInterface)) {
					$latestDate = $this->getOwnActivityDate();
					$latestUserId = $this->getOwnActivityUserId();
				}
			}

			return array(
				'date' => $latestDate,
				'userId' => $latestUserId,
			);
		}

		public function getActivityDate(array &$visited = array())
		{
			$activityMetadata = $this->getActivityMetadata($visited);
			return $activityMetadata['date'] ?? null;
		}

		public function refreshFolderActivity(array &$visited = array())
		{
			if (!$this->isFolder() || (int)$this->getId() <= 0) {
				return array(
					'status' => true,
					'date' => $this->getOwnActivityDate(),
				);
			}

			$activityMetadata = $this->getActivityMetadata($visited);
			$activityDate = $activityMetadata['date'] ?? null;
			$activityUserId = (int)($activityMetadata['userId'] ?? 0);
			if (!($activityDate instanceof \DateTimeInterface)) {
				$activityDate = new \DateTimeImmutable();
			}

			$currentDate = $this->get('datemodification');
			$currentComparable = $currentDate instanceof \DateTimeInterface
				? $currentDate->format('Y-m-d H:i:s')
				: '';
			$nextComparable = $activityDate->format('Y-m-d H:i:s');
			$currentUserId = (int)$this->get('IDusermodification');

			if ($currentComparable === $nextComparable && $currentUserId === $activityUserId) {
				return array(
					'status' => true,
					'date' => $activityDate,
				);
			}

			$this->set('datemodification', $activityDate);
			$this->set('IDusermodification', $activityUserId > 0 ? $activityUserId : null);
			$saveResult = $this->save();
			if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
				return $saveResult;
			}

			return array(
				'status' => true,
				'date' => $activityDate,
			);
		}

		public function refreshAncestorFolderActivity($parentDocumentId = null, array &$visited = array())
		{
			$nextParentId = $parentDocumentId !== null
				? (int)$parentDocumentId
				: (int)$this->get('IDdocument_parent');
			$visitedParentIds = array();

			while ($nextParentId > 0) {
				if (isset($visitedParentIds[$nextParentId])) {
					break;
				}

				$visitedParentIds[$nextParentId] = true;
				$parentDocument = new \dbObject\Document();
				if (!$parentDocument->load($nextParentId)) {
					break;
				}

				if ($parentDocument->isFolder()) {
					$refreshResult = $parentDocument->refreshFolderActivity($visited);
					if (!is_array($refreshResult) || ($refreshResult['status'] ?? false) !== true) {
						return $refreshResult;
					}
				}

				$nextParentId = (int)$parentDocument->get('IDdocument_parent');
			}

			return array('status' => true);
		}

		public function matchesOrganizationContext(int $organizationId, ?int $holonId = null): bool
		{
			$organizationId = (int)$organizationId;
			$holonId = $holonId !== null ? (int)$holonId : 0;

			if ($organizationId <= 0) {
				return false;
			}

			$documentOrganizationId = (int)$this->get('IDorganization');
			$documentHolonId = (int)$this->get('IDholon');

			if ($documentOrganizationId !== $organizationId) {
				return false;
			}

			if ($holonId > 0) {
				return $documentHolonId === $holonId;
			}

			return $documentHolonId === 0;
		}

		public function canViewInOrganizationContext(int $organizationId, ?int $holonId = null, ?int $userId = null): bool
		{
			if ($this->isArchived()) {
				return false;
			}
			$viewerUserId = $userId ?? (function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId() : (int)($_SESSION['currentUser'] ?? 0));
			if ($this->matchesOrganizationContext($organizationId, $holonId)
				&& $this->canUserAccessCooperativeDocumentThroughMeeting($viewerUserId, $organizationId)) {
				return true;
			}

			if (
				!$this->matchesOrganizationContext($organizationId, $holonId)
				|| !$this->currentViewerCanAccessVisibility($organizationId, null, $userId)
			) {
				return false;
			}

			foreach ($this->getParentFolderChain() as $parentFolder) {
				if (
					!($parentFolder instanceof \dbObject\Document)
					|| !$parentFolder->isFolder()
					|| $parentFolder->isArchived()
					|| (int)$parentFolder->get('IDorganization') !== $organizationId
					|| !$parentFolder->currentViewerCanAccessVisibility($organizationId, null, $userId)
				) {
					return false;
				}
			}

			return true;
		}

		public function canViewDirectlyInOrganization(int $organizationId, ?int $userId = null): bool
		{
			$organizationId = (int)$organizationId;
			if ($organizationId <= 0 || (int)$this->get('IDorganization') !== $organizationId || $this->isArchived()) {
				return false;
			}

			$currentUserId = $userId ?? (function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0));
			if ($this->isPvDocument() && $this->isPvCreatorOrEditor($currentUserId)) {
				return true;
			}

			return $this->canViewInOrganizationContext($organizationId, (int)$this->get('IDholon') ?: null, $currentUserId);
		}

		public function assignOrganizationContext(int $organizationId, ?int $holonId = null)
		{
			$organizationId = (int)$organizationId;
			$holonId = $holonId !== null ? (int)$holonId : 0;

			if ($organizationId <= 0) {
				return array(
					'status' => false,
					'text' => self::uiMessage('organisation_invalide'),
				);
			}

			$organization = new \dbObject\Organization();
			if (!$organization->load($organizationId)) {
				return array(
					'status' => false,
					'text' => self::uiMessage('organisation_introuvable'),
				);
			}

			$resolvedHolonId = null;
			if ($holonId > 0) {
				$holon = new \dbObject\Holon();
				if (
					!$holon->load($holonId)
					|| !(bool)$holon->get('active')
					|| !(bool)$holon->get('visible')
					|| !$organization->containsHolon($holon)
				) {
					return array(
						'status' => false,
						'text' => \dbObject\Organization::formatLexiconText("Holon introuvable pour cette organisation."),
					);
				}

				$resolvedHolonId = $holon->getId();
			}

			$this->set('IDorganization', $organizationId);
			$this->set('IDholon', $resolvedHolonId);

			$saveResult = $this->save();
			if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
				return $saveResult;
			}

			return $this->ensureOrganizationVisibilityRules();
		}

		/**
		 * Add the default visibility rules required by a document that entered an
		 * organization outside the regular document editor, for example Telegram.
		 * Existing rules are intentionally left unchanged.
		 */
		public function ensureOrganizationVisibilityRules(): array
		{
			$documentId = (int)$this->getId();
			$organizationId = (int)$this->get('IDorganization');
			if ($documentId <= 0 || $organizationId <= 0) {
				return array(
					'status' => false,
					'text' => self::uiMessage('contexte_de_visibilite_du_document_invalide'),
				);
			}

			$visibilityRule = \dbObject\ObjectVisibility::loadActiveRuleRow(
				self::getVisibilityObjectType(),
				$documentId,
				$organizationId
			);
			if (!is_array($visibilityRule)) {
				$visibilityType = $this->normalizeScopeTypeForCurrentContext(
					self::getDefaultVisibilityTypeForOrganization($organizationId),
					\dbObject\ObjectVisibility::TYPE_ORGANIZATION
				);
				$visibilitySaveResult = $this->saveVisibilityRule($visibilityType);
				if (!is_array($visibilitySaveResult) || ($visibilitySaveResult['status'] ?? false) !== true) {
					return is_array($visibilitySaveResult)
						? $visibilitySaveResult
						: array('status' => false, 'text' => self::uiMessage('impossible_de_creer_la_visibilite_du_document'));
				}
			}

			$editVisibilityRule = \dbObject\ObjectVisibility::loadActiveRuleRow(
				self::getEditVisibilityObjectType(),
				$documentId,
				$organizationId
			);
			if (!is_array($editVisibilityRule)) {
				$editVisibilityType = $this->normalizeScopeTypeForCurrentContext(
					self::getDefaultEditVisibilityTypeForOrganization($organizationId),
					self::getDefaultEditVisibilityType()
				);
				$editVisibilitySaveResult = $this->saveEditVisibilityRule($editVisibilityType);
				if (!is_array($editVisibilitySaveResult) || ($editVisibilitySaveResult['status'] ?? false) !== true) {
					return is_array($editVisibilitySaveResult)
						? $editVisibilitySaveResult
						: array('status' => false, 'text' => self::uiMessage('impossible_de_creer_la_portee_d_edition_du_document'));
				}
			}

			return array('status' => true);
		}

		public static function resolveCreationPermissionHolon(int $organizationId, ?int $requestedHolonId = null, int $parentDocumentId = 0)
		{
			$organizationId = (int)$organizationId;
			$requestedHolonId = $requestedHolonId !== null ? (int)$requestedHolonId : 0;
			$parentDocumentId = (int)$parentDocumentId;

			if ($organizationId <= 0) {
				return null;
			}

			$organization = new \dbObject\Organization();
			if (!$organization->load($organizationId)) {
				return null;
			}

			$rootHolon = $organization->getEnabledStructuralRootHolon();
			$resolvedHolonId = 0;

			if ($parentDocumentId > 0) {
				$document = new self();
				$resolvedParent = $document->resolveParentDocumentForContext($organizationId, $parentDocumentId);
				if (($resolvedParent['status'] ?? false) !== true) {
					return null;
				}

				$resolvedHolonId = (int)($resolvedParent['holonId'] ?? 0);
			} elseif ($requestedHolonId > 0) {
				$resolvedHolonId = $requestedHolonId;
			}

			if ($resolvedHolonId <= 0) {
				return $rootHolon instanceof \dbObject\Holon && (int)$rootHolon->getId() > 0
					? $rootHolon
					: null;
			}

			$holon = new \dbObject\Holon();
			if (
				!$holon->load($resolvedHolonId)
				|| !(bool)$holon->get('active')
				|| !(bool)$holon->get('visible')
				|| !$organization->containsHolon($holon)
			) {
				return null;
			}

			return $holon;
		}

		public static function canCreateInOrganizationContext(int $organizationId, ?int $requestedHolonId, int $userId, int $parentDocumentId = 0, bool $useSessionCache = true): bool
		{
			$organizationId = (int)$organizationId;
			$requestedHolonId = $requestedHolonId !== null ? (int)$requestedHolonId : 0;
			$userId = (int)$userId;
			$parentDocumentId = (int)$parentDocumentId;

			if ($organizationId <= 0 || $userId <= 0) {
				return false;
			}

			$permissionHolon = self::resolveCreationPermissionHolon($organizationId, $requestedHolonId, $parentDocumentId);
			if ($permissionHolon instanceof \dbObject\Holon && (int)$permissionHolon->getId() > 0) {
				return $permissionHolon->isAllowed('CAN_CREATE_DOCUMENT', $useSessionCache, $userId);
			}

			if ($requestedHolonId > 0 || $parentDocumentId > 0) {
				return false;
			}

			return Permission::userCanInOrganization('CAN_CREATE_DOCUMENT', $organizationId, $userId);
		}

		protected static function extractValidUploadedFile($uploadedFile): ?array
		{
			if (!is_array($uploadedFile)) {
				return null;
			}

			$errorCode = (int)($uploadedFile['error'] ?? UPLOAD_ERR_NO_FILE);
			$tmpName = trim((string)($uploadedFile['tmp_name'] ?? ''));
			if ($errorCode !== UPLOAD_ERR_OK || $tmpName === '' || !is_file($tmpName)) {
				return null;
			}

			return $uploadedFile;
		}

		protected function deleteStoredFileFromOrganizationStorage(\dbObject\Organization $organization): array
		{
			$storedPath = trim((string)$this->get('storedfilepath'));
			if ($storedPath === '') {
				$this->clearStoredFileState();
				return array('status' => true);
			}

			$deleteResult = $organization->deleteDocumentFileFromStorage($storedPath);
			if (!is_array($deleteResult) || empty($deleteResult['status'])) {
				return $deleteResult;
			}

			$this->clearStoredFileState();
			return array('status' => true);
		}

		protected function applyUploadedFileToOrganizationStorage(\dbObject\Organization $organization, array $uploadedFile): array
		{
			// A new path prevents same-name replacements from destroying the current file before commit.
			$originalName = trim((string)($uploadedFile['name'] ?? '')) ?: ('document-' . (int)$this->getId());
			$extension = pathinfo($originalName, PATHINFO_EXTENSION);
			$uploadedFile['name'] = 'file-' . bin2hex(random_bytes(16)) . ($extension !== '' ? '.' . $extension : '');
			$uploadResult = $organization->uploadDocumentFileToStorage((int)$this->getId(), $uploadedFile);
			if (!is_array($uploadResult) || empty($uploadResult['status'])) {
				return $uploadResult;
			}

			$this->set('storedfilepath', (string)($uploadResult['relativePath'] ?? ''));
			$this->set('storedfilename', $originalName);
			$this->set('storedfilemime', (string)($uploadResult['mimeType'] ?? 'application/octet-stream'));
			$this->set('storedfilesize', (int)($uploadResult['size'] ?? 0));

			return array(
				'status' => true,
				'uploadedPath' => (string)($uploadResult['relativePath'] ?? ''),
			);
		}

		public function createInOrganizationContext(int $organizationId, ?int $holonId, int $userId, array $values = array())
		{
			$userId = (int)$userId;
			if ($userId <= 0) {
				return array(
					'status' => false,
					'text' => self::uiMessage('utilisateur_invalide'),
				);
			}

			$title = trim((string)($values['title'] ?? ''));
			if ($title === '') {
				return array(
					'status' => false,
					'text' => self::uiMessage('le_titre_est_obligatoire'),
				);
			}

			$description = trim((string)($values['description'] ?? ''));
			$requestedDocumentType = (string)($values['document_type'] ?? '');
			$isNextcloudFolder = trim(mb_strtolower($requestedDocumentType, 'UTF-8')) === self::TYPE_NEXTCLOUD_FOLDER;
			$isFolder = !empty($values['is_folder']) || trim(mb_strtolower($requestedDocumentType, 'UTF-8')) === self::TYPE_FOLDER || $isNextcloudFolder;
			$normalizedRequestedDocumentType = self::normalizeDocumentType($requestedDocumentType, $isFolder);
			$nextcloudFolderPath = $isNextcloudFolder
				? self::normalizeNextcloudFolderPath($values['nextcloud_folder_path'] ?? '')
				: '';
			$isCollaboraTemplate = in_array($normalizedRequestedDocumentType, [self::TYPE_COLLABORA_DOCUMENT, self::TYPE_COLLABORA_SPREADSHEET, self::TYPE_COLLABORA_PRESENTATION, self::TYPE_COLLABORA_DRAWING], true);
			$isWhiteboard = $normalizedRequestedDocumentType === self::TYPE_WHITEBOARD;
			$collaboraTemplateKind = $normalizedRequestedDocumentType === self::TYPE_COLLABORA_SPREADSHEET
				? 'spreadsheet'
				: ($normalizedRequestedDocumentType === self::TYPE_COLLABORA_PRESENTATION
				? 'presentation'
				: ($normalizedRequestedDocumentType === self::TYPE_COLLABORA_DRAWING ? 'drawing' : 'document'));
			$documentType = $isCollaboraTemplate ? self::TYPE_UPLOADED_FILE : $normalizedRequestedDocumentType;
			$allowEmptyTypePayload = !empty($values['allow_empty_type_payload']);
			$eventId = isset($values['event_id']) ? (int)$values['event_id'] : 0;
			$pvTemplateId = $documentType === self::TYPE_PV && isset($values['pv_template_id'])
				? max(0, (int)$values['pv_template_id'])
				: 0;
			$uploadedFile = $documentType === self::TYPE_UPLOADED_FILE && !$isCollaboraTemplate
				? self::extractValidUploadedFile($values['uploaded_file'] ?? null)
				: null;
			$parentDocumentId = isset($values['parent_document_id']) ? (int)$values['parent_document_id'] : 0;
			$content = $documentType === self::TYPE_HTML
				? \dbObject\PropertyFormat::sanitizeHtml((string)($values['content'] ?? ''))
				: '';
			$externalUrl = $documentType === self::TYPE_EXTERNAL_LINK
				? self::sanitizeExternalUrl($values['external_url'] ?? '')
				: '';
			$openInNewWindow = $documentType === self::TYPE_EXTERNAL_LINK && !empty($values['open_in_new_window']);
			if ($documentType === self::TYPE_EXTERNAL_LINK && $externalUrl === '' && !$allowEmptyTypePayload) {
				return array(
					'status' => false,
					'text' => self::uiMessage('l_url_externe_est_obligatoire'),
				);
			}
			if ($documentType === self::TYPE_UPLOADED_FILE && !$isCollaboraTemplate && $uploadedFile === null && !$allowEmptyTypePayload) {
				return array(
					'status' => false,
					'text' => self::uiMessage('un_fichier_est_obligatoire_pour_ce_type_de_document'),
				);
			}
			if ($documentType === self::TYPE_NEXTCLOUD_FOLDER && $nextcloudFolderPath === '') {
				return array(
					'status' => false,
					'text' => self::uiMessage('le_chemin_du_dossier_nextcloud_est_obligatoire_et_ne_peut_pas_contenir_de_remontee_de_doss'),
				);
			}
			$keywords = trim((string)($values['keywords'] ?? ''));
			$visibilityType = $this->resolveScopeTypeInput(
				$values,
				'visibility_type',
				self::getDefaultVisibilityTypeForOrganization($organizationId),
				true
			);
			$editVisibilityType = $this->resolveScopeTypeInput(
				$values,
				'edit_visibility_type',
				self::getDefaultEditVisibilityTypeForOrganization($organizationId),
				true
			);
			$now = new \DateTimeImmutable();

			$this->set('title', $title);
			$this->set('description', $description);
			$this->set('content', $content);
			$this->set('contentedition', null);
			$this->set('datecontentedition', null);
			$this->set('keywords', $keywords);
			$this->set('estDossier', $isFolder ? 1 : 0);
			$this->set('documenttype', $documentType);
			$this->set('pvstage', $documentType === self::TYPE_PV ? self::normalizePvStage($values['pv_stage'] ?? null) : null);
			$this->set('is_template', 0);
			$this->set('history_enabled', $this->supportsVersionHistory() && !empty($values['history_enabled']) ? 1 : 0);
			$this->set('externalurl', $externalUrl !== '' ? $externalUrl : null);
			$this->set('openinnewwindow', $openInNewWindow ? 1 : 0);
			$previousNextcloudFolderPath = $this->getNextcloudFolderPath();
			$this->set('nextcloudfolderpath', $nextcloudFolderPath !== '' ? $nextcloudFolderPath : null);
			if ($documentType === self::TYPE_NEXTCLOUD_FOLDER && $nextcloudFolderPath !== $previousNextcloudFolderPath) {
				$this->set('nextcloudfolderfileid', null);
			}
			$this->set('IDevent', $eventId > 0 ? $eventId : null);
			$this->set('IDuser', $userId);
			$this->set('IDusercreation', $userId);
			$this->set('IDusermodification', $userId);
			$this->set('datecreation', $now);
			$this->set('datemodification', $now);

			if (trim((string)$this->get('codeview')) === '') {
				$this->set('codeview', bin2hex(random_bytes(10)));
			}

			if (trim((string)$this->get('codeedit')) === '') {
				$this->set('codeedit', bin2hex(random_bytes(10)));
			}

			$pdo = self::getPdo();
			$startedTransaction = $pdo instanceof \PDO && !$pdo->inTransaction();
			$organization = new \dbObject\Organization();
			$createdEtherpadPadId = '';
			$createdEthercalcRoomId = '';
			$createdCollaboraPath = '';
			$createdSpaceDeckSpaceId = '';
			$cleanupCreatedCollaboraFile = static function () use (&$createdCollaboraPath, $organization): void {
				if ($createdCollaboraPath !== '' && $organization instanceof \dbObject\Organization && (int)$organization->getId() > 0) {
					$organization->deleteDocumentFileFromStorage($createdCollaboraPath);
					$createdCollaboraPath = '';
				}
			};
			$cleanupCreatedSpaceDeckSpace = static function () use (&$createdSpaceDeckSpaceId): void {
				if ($createdSpaceDeckSpaceId !== '') {
					require_once dirname(__DIR__, 2) . '/common/spacedeck.php';
					omoSpacedeckDeleteSpace($createdSpaceDeckSpaceId);
					$createdSpaceDeckSpaceId = '';
				}
			};
			if ($documentType === self::TYPE_ETHERPAD) {
				require_once dirname(__DIR__, 2) . '/common/etherpad.php';
			}
			if ($documentType === self::TYPE_ETHERCALC) {
				require_once dirname(__DIR__, 2) . '/common/ethercalc.php';
			}
			if ($isCollaboraTemplate) {
				require_once dirname(__DIR__, 2) . '/common/collabora.php';
			}
			if ($isWhiteboard) {
				require_once dirname(__DIR__, 2) . '/common/spacedeck.php';
			}

			try {
				if ($startedTransaction) {
					$pdo->beginTransaction();
				}

				if (!$organization->load($organizationId)) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
						'text' => self::uiMessage('organisation_introuvable'),
					);
				}

				if ($documentType === self::TYPE_PV && !$organization->isPvDocumentEnabled()) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
						'text' => self::uiMessage('le_format_pv_n_est_pas_active_pour_cette_organisation'),
					);
				}

				if ($eventId > 0) {
					$event = new \dbObject\Event();
					if (
						!$event->load($eventId)
						|| (int)$event->get('IDorganization') !== $organizationId
					) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return array(
							'status' => false,
							'text' => self::uiMessage('evenement_associe_introuvable'),
						);
					}
				}

				if ($documentType === self::TYPE_UPLOADED_FILE && !$organization->hasDocumentStorage()) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
						'text' => self::uiMessage('le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation'),
					);
				}

				if ($documentType === self::TYPE_NEXTCLOUD_FOLDER && !$organization->hasDocumentStorage()) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
					'text' => self::uiMessage('le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation'),
					);
				}

				if ($documentType === self::TYPE_NEXTCLOUD_FOLDER) {
					$nextcloudFolderLocation = $this->resolveRemoteFolderStorageLocation($organization);
					if (empty($nextcloudFolderLocation['status'])) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}
						return array('status' => false, 'text' => trim((string)($nextcloudFolderLocation['text'] ?? self::uiMessage('dossier_distant_introuvable'))));
					}
					$this->set('nextcloudfolderfileid', trim((string)($nextcloudFolderLocation['fileId'] ?? '')) ?: null);
				}

				if ($isCollaboraTemplate) {
					require_once dirname(__DIR__, 2) . '/common/collabora.php';
					if (!$organization->hasDocumentStorage()) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return array('status' => false, 'text' => self::uiMessage('un_stockage_de_documents_doit_etre_configure_avant_collabora'));
					}

					if (!omoCollaboraHasConfig($organization)) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return array('status' => false, 'text' => self::uiMessage('le_serveur_collabora_n_est_pas_configure_pour_cette_organisation'));
					}
				}

				if ($isWhiteboard && !omoSpacedeckHasConfig()) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array('status' => false, 'text' => self::uiMessage('le_serveur_spacedeck_n_est_pas_configure_pour_cette_organisation'));
				}

				if ($documentType === self::TYPE_ETHERPAD && !omoEtherpadCanUseEditingSessions($organization)) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
						'text' => self::uiMessage('le_serveur_etherpad_ou_son_domaine_de_session_n_est_pas_configure_pour_cette_organisation'),
					);
				}

				if ($documentType === self::TYPE_ETHERCALC && !omoEthercalcHasConfig()) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
						'text' => self::uiMessage('le_serveur_ethercalc_n_est_pas_configure'),
					);
				}

				$resolvedParent = $this->resolveParentDocumentForContext($organizationId, $parentDocumentId);
				if (($resolvedParent['status'] ?? false) !== true) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return $resolvedParent;
				}

				$resolvedParentDocument = $resolvedParent['parentDocument'] ?? null;
				$resolvedHolonId = $resolvedParentDocument instanceof \dbObject\Document
					? (($resolvedParent['holonId'] ?? null) !== null ? (int)$resolvedParent['holonId'] : null)
					: $holonId;

				$this->set('IDdocument_parent', $resolvedParentDocument instanceof \dbObject\Document
					? (int)$resolvedParentDocument->getId()
					: null);

				$contextSaveResult = $this->assignOrganizationContext($organizationId, $resolvedHolonId);
				if (!is_array($contextSaveResult) || ($contextSaveResult['status'] ?? false) !== true) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return $contextSaveResult;
				}

				if ($documentType === self::TYPE_PV && $this->canUserClaimPvEditor($organizationId, $userId)) {
					$this->set('IDuser_pv_editor', $userId);
					$this->set('IDuser_pv_official_editor', $userId);
					$pvEditorSaveResult = $this->save();
					if (!is_array($pvEditorSaveResult) || ($pvEditorSaveResult['status'] ?? false) !== true) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}
						return $pvEditorSaveResult;
					}
				}

				if ($isCollaboraTemplate) {
					$blankFileResult = omoCollaboraBuildBlankDocumentFile($title, $collaboraTemplateKind);
					if (!is_array($blankFileResult) || empty($blankFileResult['status'])) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return is_array($blankFileResult)
							? $blankFileResult
							: array('status' => false, 'text' => self::uiMessage('impossible_de_creer_le_fichier_collabora'));
					}

					$uploadedFile = array(
						'error' => UPLOAD_ERR_OK,
						'tmp_name' => (string)$blankFileResult['tmpName'],
						'name' => (string)$blankFileResult['name'],
						'type' => (string)$blankFileResult['type'],
						'size' => (int)$blankFileResult['size'],
					);
					$fileStorageResult = $this->applyUploadedFileToOrganizationStorage($organization, $uploadedFile);
					@unlink((string)$blankFileResult['tmpName']);
					if (!is_array($fileStorageResult) || empty($fileStorageResult['status'])) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return $fileStorageResult;
					}

					$createdCollaboraPath = trim((string)($fileStorageResult['uploadedPath'] ?? ''));
					$collaboraFileSaveResult = $this->save();
					if (!is_array($collaboraFileSaveResult) || ($collaboraFileSaveResult['status'] ?? false) !== true) {
						if ($createdCollaboraPath !== '') {
						$organization->deleteDocumentFileFromStorage($createdCollaboraPath);
						}
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return $collaboraFileSaveResult;
					}
				}

				if ($isWhiteboard) {
					$spaceDeckResult = omoSpacedeckProvisionSpace($title);
					$createdSpaceDeckSpaceId = trim((string)($spaceDeckResult['data']['id'] ?? ''));
					if (!is_array($spaceDeckResult) || empty($spaceDeckResult['status']) || $createdSpaceDeckSpaceId === '') {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return array('status' => false, 'text' => self::uiMessage('impossible_de_creer_le_tableau_blanc_spacedeck'));
					}

					$this->set('spacedeckspaceid', $createdSpaceDeckSpaceId);
					$spaceDeckSaveResult = $this->save();
					if (!is_array($spaceDeckSaveResult) || ($spaceDeckSaveResult['status'] ?? false) !== true) {
						$cleanupCreatedSpaceDeckSpace();
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return $spaceDeckSaveResult;
					}
				}

				$visibilityType = $this->normalizeScopeTypeForCurrentContext(
					$visibilityType,
					\dbObject\ObjectVisibility::TYPE_ORGANIZATION
				);
				$editVisibilityType = $this->normalizeScopeTypeForCurrentContext(
					$editVisibilityType,
					self::getDefaultEditVisibilityType()
				);

				if ($documentType === self::TYPE_UPLOADED_FILE && !$isCollaboraTemplate && $uploadedFile !== null) {
					$fileStorageResult = $this->applyUploadedFileToOrganizationStorage($organization, $uploadedFile);
					if (!is_array($fileStorageResult) || empty($fileStorageResult['status'])) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return $fileStorageResult;
					}

					$fileMetadataSaveResult = $this->save();
					if (!is_array($fileMetadataSaveResult) || ($fileMetadataSaveResult['status'] ?? false) !== true) {
						$uploadedPath = trim((string)($fileStorageResult['uploadedPath'] ?? ''));
						if ($uploadedPath !== '') {
						$organization->deleteDocumentFileFromStorage($uploadedPath);
						}
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return $fileMetadataSaveResult;
					}
				}

				$visibilitySaveResult = $this->saveVisibilityRule($visibilityType);
				if (!is_array($visibilitySaveResult) || ($visibilitySaveResult['status'] ?? false) !== true) {
					$cleanupCreatedCollaboraFile();
					$cleanupCreatedSpaceDeckSpace();
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return $visibilitySaveResult;
				}

				$editVisibilitySaveResult = $this->saveEditVisibilityRule($editVisibilityType);
				if (!is_array($editVisibilitySaveResult) || ($editVisibilitySaveResult['status'] ?? false) !== true) {
					$cleanupCreatedCollaboraFile();
					$cleanupCreatedSpaceDeckSpace();
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return $editVisibilitySaveResult;
				}

				if ($pvTemplateId > 0) {
					$pvTemplate = new self();
					if (!$pvTemplate->load($pvTemplateId)) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}
						return array('status' => false, 'text' => self::uiMessage('modele_de_pv_introuvable'));
					}

					$templateCopyResult = $this->copyPvAgendaFromTemplate($pvTemplate, $organizationId, $userId, $resolvedHolonId);
					if (!is_array($templateCopyResult) || ($templateCopyResult['status'] ?? false) !== true) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}
						return is_array($templateCopyResult)
							? $templateCopyResult
							: array('status' => false, 'text' => self::uiMessage('impossible_de_copier_le_modele_de_pv'));
					}
				}

				if ($documentType === self::TYPE_ETHERPAD) {
					$etherpadResult = omoEtherpadCreateDocumentPad(
						$organization,
						$organizationId,
						$userId,
						$this->getCreatedByDisplayName(),
						''
					);
					if (!is_array($etherpadResult) || empty($etherpadResult['status'])) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return is_array($etherpadResult)
							? $etherpadResult
							: array('status' => false, 'text' => self::uiMessage('impossible_de_creer_le_pad_etherpad'));
					}

					$createdEtherpadPadId = trim((string)($etherpadResult['padId'] ?? ''));
					$this->set('etherpadpadid', $createdEtherpadPadId !== '' ? $createdEtherpadPadId : null);
					$etherpadSaveResult = $this->save();
					if (!is_array($etherpadSaveResult) || ($etherpadSaveResult['status'] ?? false) !== true) {
						if ($createdEtherpadPadId !== '') {
							omoEtherpadDeleteDocumentPad($organization, $createdEtherpadPadId);
						}
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return is_array($etherpadSaveResult)
							? $etherpadSaveResult
							: array('status' => false, 'text' => self::uiMessage('impossible_d_enregistrer_le_pad_etherpad'));
					}
				}

				if ($documentType === self::TYPE_ETHERCALC) {
					$ethercalcResult = omoEthercalcCreateDocumentSheet($organizationId);
					if (!is_array($ethercalcResult) || empty($ethercalcResult['status'])) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return is_array($ethercalcResult)
							? $ethercalcResult
							: array('status' => false, 'text' => self::uiMessage('impossible_de_creer_le_tableur_ethercalc'));
					}

					$createdEthercalcRoomId = trim((string)($ethercalcResult['roomId'] ?? ''));
					$this->set('ethercalcroomid', $createdEthercalcRoomId !== '' ? $createdEthercalcRoomId : null);
					$ethercalcSaveResult = $this->save();
					if (!is_array($ethercalcSaveResult) || ($ethercalcSaveResult['status'] ?? false) !== true) {
						if ($createdEthercalcRoomId !== '') {
							omoEthercalcDeleteDocumentSheet($createdEthercalcRoomId);
						}
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return is_array($ethercalcSaveResult)
							? $ethercalcSaveResult
							: array('status' => false, 'text' => self::uiMessage('impossible_d_enregistrer_le_tableur_ethercalc'));
					}
				}

				if ($startedTransaction && $pdo->inTransaction()) {
					$pdo->commit();
				}

				if ($createdEtherpadPadId !== '') {
					$contextSaveResult['etherpadPadId'] = $createdEtherpadPadId;
				}
				if ($createdEthercalcRoomId !== '') {
					$contextSaveResult['ethercalcRoomId'] = $createdEthercalcRoomId;
				}

				if ($resolvedParentDocument instanceof \dbObject\Document) {
					$this->refreshAncestorFolderActivity((int)$resolvedParentDocument->getId());
				}

				return $contextSaveResult;
			} catch (\Throwable $exception) {
				if ($createdEtherpadPadId !== '' && $organization instanceof \dbObject\Organization && (int)$organization->getId() > 0) {
					omoEtherpadDeleteDocumentPad($organization, $createdEtherpadPadId);
				}
				if ($createdEthercalcRoomId !== '') {
					omoEthercalcDeleteDocumentSheet($createdEthercalcRoomId);
				}
				if ($createdCollaboraPath !== '' && $organization instanceof \dbObject\Organization && (int)$organization->getId() > 0) {
					$organization->deleteDocumentFileFromStorage($createdCollaboraPath);
				}
				if ($createdSpaceDeckSpaceId !== '') {
					omoSpacedeckDeleteSpace($createdSpaceDeckSpaceId);
				}
				if ($startedTransaction && $pdo instanceof \PDO && $pdo->inTransaction()) {
					$pdo->rollBack();
				}

				return array(
					'status' => false,
					'text' => self::uiMessage('impossible_de_creer_ce_document'),
				);
			}
		}

		public function syncDefaultEventTitle(Event $event, ?\DateTimeInterface $previousStart = null): array
		{
			$entry = $event->getParameter('default_document_titles')[(int)$this->getId()] ?? null;
			$currentTitle = (string)$this->get('title');
			if ($previousStart) {
				$nextTitle = Event::replaceMeetingDateInTitle($currentTitle, $previousStart, $event->get('start_at'));
				if ($nextTitle !== $currentTitle) {
					$saved = self::execute('UPDATE document SET title = :next_title WHERE id = :id AND IDevent = :event AND title = :previous_title',
						['next_title' => $nextTitle, 'id' => $this->getId(), 'event' => $event->getId(), 'previous_title' => $currentTitle]);
					if (!$saved || !$this->load((int)$this->getId(), true)) { return ['status' => false]; }
					if ((string)$this->get('title') === $nextTitle && is_array($entry) && $currentTitle === $entry['last_title']) {
						$pattern = $entry['pattern'];
						foreach (['before', 'after'] as $part) { $pattern[$part] = Event::replaceMeetingDateInTitle($pattern[$part], $previousStart, $event->get('start_at')); }
						return ['status' => $event->registerDefaultDocumentTitle($this, $pattern)];
					}
					return ['status' => true];
				}
			}
			if (!is_array($entry) || (string)$this->get('title') !== $entry['last_title']) { return ['status' => true]; }
			$pattern = $entry['pattern'];
			$title = $pattern['before'] . $event->get('start_at')->format('d.m.Y H:i') . $pattern['after'];
			if ($title === (string)$this->get('title')) { return ['status' => true]; }
			// Update only the generated title, preserving concurrent PV edits and renames.
			$saved = self::execute('UPDATE document SET title = :next_title WHERE id = :id AND IDevent = :event AND title = :previous_title',
				['next_title' => $title, 'id' => $this->getId(), 'event' => $event->getId(), 'previous_title' => $entry['last_title']]);
			if (!$saved || !$this->load((int)$this->getId(), true)) { return ['status' => false]; }
			if ((string)$this->get('title') !== $title) { return ['status' => true]; }
			return ['status' => $event->registerDefaultDocumentTitle($this, $pattern)];
		}

		/** Capture the preparation framework once; generated PVs never inherit attendance or decisions. */
		public function exportEventRecurrenceBlueprint(?Event $event = null): array
		{
			$blueprint = ['source_id' => (int)$this->getId(), 'values' => [
				'title' => (string)$this->get('title'), 'description' => (string)$this->get('description'),
				'keywords' => (string)$this->get('keywords'), 'document_type' => $this->getDocumentType(),
				'content' => (string)$this->get('content'), 'external_url' => $this->getExternalUrl(),
				'open_in_new_window' => $this->shouldOpenExternalLinkInNewWindow(), 'allow_empty_type_payload' => 1,
				'visibility_type' => $this->getPrimaryVisibilityRuleRow()['visibility_type'] ?? self::getDefaultVisibilityTypeForOrganization((int)$this->get('IDorganization')),
				'edit_visibility_type' => $this->getPrimaryEditVisibilityRuleRow()['visibility_type'] ?? self::getDefaultEditVisibilityTypeForOrganization((int)$this->get('IDorganization')),
			], 'points' => [], 'tabs' => []];
			$entry = $event?->getParameter('default_document_titles')[(int)$this->getId()] ?? null;
			if ($event) { $blueprint['source_start'] = $event->get('start_at')->format('c'); }
			if (is_array($entry) && (string)$this->get('title') === $entry['last_title']) {
				$blueprint['title_date_pattern'] = $entry['pattern'];
			}
			$organization = new Organization();
			if ($this->isUploadedFile() && $this->hasStoredFile()) {
				if (!$organization->load((int)$this->get('IDorganization'))) { throw new \RuntimeException('Organisation introuvable.'); }
				$result = $organization->downloadDocumentFileFromStorage((string)$this->get('storedfilepath'));
				if (empty($result['status'])) { throw new \RuntimeException(self::uiMessage('copy.impossible_de_conserver_le_fichier_de_reference')); }
				$blueprint['file'] = ['body' => base64_encode((string)$result['body']), 'name' => $this->getStoredFileDownloadName(), 'type' => $this->getStoredFileMimeType()];
			} elseif ($this->isEtherpadDocument() && $this->getEtherpadPadId() !== '') {
				require_once dirname(__DIR__, 2) . '/common/etherpad.php';
				$organization->load((int)$this->get('IDorganization'));
				$result = omoEtherpadApiRequest($organization, 'getHTML', ['padID' => $this->getEtherpadPadId()]);
				if (empty($result['status'])) { throw new \RuntimeException(self::uiMessage('copy.impossible_de_conserver_le_pad_de_reference')); }
				$blueprint['etherpad_html'] = (string)($result['data']['html'] ?? '');
			} elseif ($this->isEthercalcDocument() && $this->getEthercalcRoomId() !== '') {
				require_once dirname(__DIR__, 2) . '/common/ethercalc.php';
				$result = omoEthercalcRequest('GET', '/_/' . rawurlencode($this->getEthercalcRoomId()));
				if (empty($result['status'])) { throw new \RuntimeException(self::uiMessage('copy.impossible_de_conserver_le_tableur_de_reference')); }
				$blueprint['ethercalc_snapshot'] = (string)($result['body'] ?? '');
			}
			if ($this->isPvDocument()) {
				foreach ($this->getPvPoints(true) as $point) {
					$data = [];
					foreach (['id', 'IDparent', 'IDholon_concerned', 'item_type', 'title', 'content', 'position', 'desired_duration_minutes', 'pointtype', 'is_confidential'] as $field) {
						$data[$field] = $point->get($field);
					}
					$blueprint['points'][] = $data;
				}
				foreach ($this->getPvApplicationTabs(true) as $tab) {
					$blueprint['tabs'][] = ['IDapplication' => (int)$tab->get('IDapplication'),
						'position' => (int)$tab->get('position'), 'view_parameters' => $tab->getViewParametersArray()];
				}
			}
			return $blueprint;
		}

		public function createFromEventRecurrenceBlueprint(Event $event, array $blueprint): array
		{
			$organizationId = (int)$event->get('IDorganization');
			$holonId = (int)$event->get('IDholon') ?: null;
			$userId = (int)$event->get('IDuser');
			$values = $blueprint['values']; $values['event_id'] = (int)$event->getId();
			if (!empty($blueprint['source_start'])) {
				$sourceStart = new \DateTimeImmutable($blueprint['source_start']);
				$values['title'] = Event::replaceMeetingDateInTitle((string)$values['title'], $sourceStart, $event->get('start_at'));
				if (isset($blueprint['title_date_pattern'])) {
					foreach (['before', 'after'] as $part) {
						$blueprint['title_date_pattern'][$part] = Event::replaceMeetingDateInTitle($blueprint['title_date_pattern'][$part], $sourceStart, $event->get('start_at'));
					}
				}
			}
			if (isset($blueprint['title_date_pattern'])) {
				$pattern = $blueprint['title_date_pattern'];
				$values['title'] = $pattern['before'] . $event->get('start_at')->format('d.m.Y H:i') . $pattern['after'];
			}
			if (!in_array($values['document_type'], [self::TYPE_PV, self::TYPE_HTML, self::TYPE_EXTERNAL_LINK, self::TYPE_UPLOADED_FILE, self::TYPE_ETHERPAD, self::TYPE_ETHERCALC], true)) {
				$source = new self();
				if (!$source->load((int)$blueprint['source_id']) || (int)$source->get('IDorganization') !== $organizationId) {
					return ['status' => false, 'text' => self::uiMessage('document_de_reference_indisponible')];
				}
				$visited = [];
				return $this->copyDocumentTemplateInOrganizationContext($source, $organizationId, $holonId, $userId, $values, $visited);
			}
			$temporaryFile = '';
			if (isset($blueprint['file'])) {
				$body = base64_decode($blueprint['file']['body'], true);
				$temporaryFile = tempnam(sys_get_temp_dir(), 'omo-recurrence-');
				if ($body === false || $temporaryFile === false || file_put_contents($temporaryFile, $body) !== strlen($body)) {
					if ($temporaryFile) { @unlink($temporaryFile); }
					return ['status' => false, 'text' => self::uiMessage('impossible_de_preparer_le_fichier_de_la_reunion')];
				}
				$values['uploaded_file'] = ['error' => UPLOAD_ERR_OK, 'tmp_name' => $temporaryFile,
					'name' => $blueprint['file']['name'], 'type' => $blueprint['file']['type'], 'size' => strlen($body)];
			}
			try { $result = $this->createInOrganizationContext($organizationId, $holonId, $userId, $values); }
			finally { if ($temporaryFile !== '') { @unlink($temporaryFile); } }
			if (empty($result['status'])) { return $result; }
			if (isset($blueprint['etherpad_html'])) {
				$organization = new Organization(); $organization->load($organizationId);
				require_once dirname(__DIR__, 2) . '/common/etherpad.php';
				$copied = omoEtherpadApiRequest($organization, 'setHTML', ['padID' => $this->getEtherpadPadId(), 'html' => $blueprint['etherpad_html']]);
				if (empty($copied['status'])) { $this->delete(); return $copied; }
			}
			if (isset($blueprint['ethercalc_snapshot'])) {
				require_once dirname(__DIR__, 2) . '/common/ethercalc.php';
				$copied = omoEthercalcRequest('PUT', '/_/' . rawurlencode($this->getEthercalcRoomId()), [], json_encode(['snapshot' => $blueprint['ethercalc_snapshot']], JSON_THROW_ON_ERROR));
				if (empty($copied['status'])) { $this->delete(); return $copied; }
			}
			$copied = [];
			$pending = $blueprint['points'];
			while ($pending) {
				$progress = false;
				foreach ($pending as $index => $data) {
					$parentId = (int)$data['IDparent'];
					if ($parentId > 0 && !isset($copied[$parentId])) { continue; }
					$point = new DocumentPvPoint();
					foreach ($data as $field => $value) {
						if ($field !== 'id' && $field !== 'IDparent') { $point->set($field, $value); }
					}
					$point->set('IDdocument', $this->getId()); $point->set('IDparent', $copied[$parentId] ?? null);
					$point->set('IDuser_modification', $userId); $point->set('is_handled', 0); $point->set('active', 1);
					$saved = $point->save(); if (empty($saved['status'])) { return $saved; }
					$copied[(int)$data['id']] = (int)$point->getId(); unset($pending[$index]); $progress = true;
				}
				if (!$progress) { return ['status' => false, 'text' => self::uiMessage('structure_du_pv_de_reference_invalide')]; }
			}
			foreach ($blueprint['tabs'] as $data) {
				$tab = new DocumentApplicationTab(); $tab->set('IDdocument', $this->getId());
				$tab->set('IDapplication', $data['IDapplication']); $tab->set('position', $data['position']);
				$tab->setViewParametersArray($data['view_parameters']); $tab->set('datecreation', new \DateTimeImmutable());
				$saved = $tab->save(); if (empty($saved['status'])) { return $saved; }
			}
			if (isset($blueprint['title_date_pattern']) && !$event->registerDefaultDocumentTitle($this, $blueprint['title_date_pattern'])) {
				return ['status' => false, 'text' => self::uiMessage('impossible_de_conserver_le_nom_automatique_du_document')];
			}
			$synced = $event->syncAssociatedDocumentEventDate();
			if (empty($synced['status'])) { return $synced; }
			return $result;
		}

		public function createFromDocumentTemplateInOrganizationContext(
			\dbObject\Document $template,
			int $organizationId,
			?int $holonId,
			int $userId,
			array $overrides = array()
		): array {
			if (!$template->canUseAsDocumentTemplateInOrganizationContext($organizationId, $holonId)) {
				return array('status' => false, 'text' => self::uiMessage('modele_de_document_invalide_ou_inaccessible'));
			}

			$sourceDocumentIds = array();
			return $this->copyDocumentTemplateInOrganizationContext($template, $organizationId, $holonId, $userId, $overrides, $sourceDocumentIds);
		}

		protected function copyDocumentTemplateInOrganizationContext(
			\dbObject\Document $template,
			int $organizationId,
			?int $holonId,
			int $userId,
			array $overrides,
			array &$sourceDocumentIds
		): array {
			$templateId = (int)$template->getId();
			if ($templateId <= 0 || isset($sourceDocumentIds[$templateId])) {
				return array('status' => false, 'text' => self::uiMessage('la_structure_du_dossier_modele_est_invalide'));
			}
			$sourceDocumentIds[$templateId] = true;

			$templateType = $template->getDocumentType();
			$values = array(
				'title' => trim((string)($overrides['title'] ?? $template->get('title'))),
				'description' => trim((string)($overrides['description'] ?? $template->get('description'))),
				'keywords' => trim((string)($overrides['keywords'] ?? $template->get('keywords'))),
				'document_type' => $templateType,
			);
			foreach (array('event_id', 'allow_empty_type_payload', 'parent_document_id', 'visibility_type', 'edit_visibility_type') as $overrideKey) {
				if (array_key_exists($overrideKey, $overrides)) {
					$values[$overrideKey] = $overrides[$overrideKey];
				}
			}

			$temporaryFile = '';
			if ($template->isFolder() && !$template->isNextcloudFolder()) {
				$values['document_type'] = self::TYPE_FOLDER;
				$values['is_folder'] = true;
			} elseif ($templateType === self::TYPE_PV) {
				$values['pv_template_id'] = (int)$template->getId();
			} elseif ($templateType === self::TYPE_HTML) {
				$values['content'] = (string)$template->get('content');
			} elseif ($templateType === self::TYPE_EXTERNAL_LINK) {
				$values['external_url'] = $template->getExternalUrl();
				$values['open_in_new_window'] = $template->shouldOpenExternalLinkInNewWindow();
			} elseif ($templateType === self::TYPE_UPLOADED_FILE && $template->hasStoredFile()) {
				$organization = new \dbObject\Organization();
				if (!$organization->load($organizationId)) {
					return array('status' => false, 'text' => self::uiMessage('organisation_introuvable'));
				}
				$downloadResult = $organization->downloadDocumentFileFromStorage((string)$template->get('storedfilepath'));
				if (!is_array($downloadResult) || empty($downloadResult['status'])) {
					return is_array($downloadResult)
						? $downloadResult
						: array('status' => false, 'text' => self::uiMessage('impossible_de_recuperer_le_fichier_du_modele'));
				}

				$temporaryFile = tempnam(sys_get_temp_dir(), 'omo-document-template-');
				$fileContents = (string)($downloadResult['body'] ?? '');
				if ($temporaryFile === false || file_put_contents($temporaryFile, $fileContents) !== strlen($fileContents)) {
					if (is_string($temporaryFile) && $temporaryFile !== '') {
						@unlink($temporaryFile);
					}
					return array('status' => false, 'text' => self::uiMessage('impossible_de_preparer_le_fichier_du_modele'));
				}

				$values['uploaded_file'] = array(
					'error' => UPLOAD_ERR_OK,
					'tmp_name' => $temporaryFile,
					'name' => $template->getStoredFileDownloadName(),
					'type' => $template->getStoredFileMimeType(),
					'size' => strlen($fileContents),
				);
			} elseif ($templateType !== self::TYPE_ETHERPAD && $templateType !== self::TYPE_ETHERCALC) {
				return array('status' => false, 'text' => self::uiMessage('ce_type_de_document_ne_peut_pas_etre_utilise_comme_modele'));
			}

			try {
				$createResult = $this->createInOrganizationContext($organizationId, $holonId, $userId, $values);
			} finally {
				if ($temporaryFile !== '') {
					@unlink($temporaryFile);
				}
			}
			if (!is_array($createResult) || empty($createResult['status'])) {
				return $createResult;
			}

			if ($template->isFolder()) {
				$visibilityRule = $this->getPrimaryVisibilityRuleRow();
				$editVisibilityRule = $this->getPrimaryEditVisibilityRuleRow();
				$childOverrides = array(
					'parent_document_id' => (int)$this->getId(),
					'visibility_type' => (string)($visibilityRule['visibility_type'] ?? self::getDefaultVisibilityTypeForOrganization($organizationId)),
					'edit_visibility_type' => (string)($editVisibilityRule['visibility_type'] ?? self::getDefaultEditVisibilityTypeForOrganization($organizationId)),
				);
				foreach ($template->getDirectChildren() as $templateChild) {
					if (!($templateChild instanceof \dbObject\Document) || $templateChild->isArchived()) {
						continue;
					}

					$childCopy = new \dbObject\Document();
					$childCopyResult = $childCopy->copyDocumentTemplateInOrganizationContext(
						$templateChild,
						$organizationId,
						$holonId,
						$userId,
						$childOverrides,
						$sourceDocumentIds
					);
					if (!is_array($childCopyResult) || empty($childCopyResult['status'])) {
						$this->deleteDocumentTree();
						return is_array($childCopyResult)
							? $childCopyResult
							: array('status' => false, 'text' => self::uiMessage('impossible_de_copier_le_contenu_du_dossier_modele'));
					}
				}

				return $createResult;
			}

			if ($templateType === self::TYPE_ETHERPAD) {
				require_once dirname(__DIR__, 2) . '/common/etherpad.php';
				$organization = new \dbObject\Organization();
				$copyResult = $organization->load($organizationId)
					? omoEtherpadCopyDocumentPadContents($organization, $template->getEtherpadPadId(), $this->getEtherpadPadId())
					: array('status' => false, 'text' => self::uiMessage('organisation_introuvable'));
			} elseif ($templateType === self::TYPE_ETHERCALC) {
				require_once dirname(__DIR__, 2) . '/common/ethercalc.php';
				$copyResult = omoEthercalcCopyDocumentSheetContents($template->getEthercalcRoomId(), $this->getEthercalcRoomId());
			} else {
				return $createResult;
			}

			if (is_array($copyResult) && !empty($copyResult['status'])) {
				return $createResult;
			}

			$this->delete();
			return is_array($copyResult)
				? $copyResult
				: array('status' => false, 'text' => self::uiMessage('impossible_de_copier_le_contenu_du_modele'));
		}

		protected function deleteDocumentTree(): bool
		{
			foreach ($this->getDirectChildren() as $child) {
				if ($child instanceof \dbObject\Document && !$child->deleteDocumentTree()) {
					return false;
				}
			}

			return (bool)$this->delete();
		}

		public function updateInOrganizationContext(int $organizationId, int $userId, array $values = array())
		{
			$organizationId = (int)$organizationId;
			$userId = (int)$userId;
			$isWithoutContext = $organizationId <= 0;

			if ((int)$this->getId() <= 0 || (int)$this->get('IDorganization') !== $organizationId) {
				return array(
					'status' => false,
					'text' => self::uiMessage('document_introuvable'),
				);
			}

			$canManagePvDocument = $this->isPvDocument() && $this->canUserManagePvStructure($organizationId, $userId);
			$canManageDocument = !$this->isPvDocument()
				&& $this->canManageInOrganizationContext($organizationId, $userId, false);
			$canEditContent = !$this->isPvDocument()
				&& $this->canEditInOrganizationContext($organizationId, $userId, false);
			if (
				$userId <= 0
				|| ($this->isPvDocument() && !$canManagePvDocument)
				|| (!$this->isPvDocument() && !$canManageDocument && !$canEditContent)
			) {
				return array(
					'status' => false,
					'text' => self::uiMessage('acces_refuse'),
				);
			}

			$usesEditLock = $canEditContent && $this->supportsHtmlContent();
			if ($usesEditLock) {
				$lockResult = $this->touchEditLock($organizationId, $userId);
				if (!is_array($lockResult) || ($lockResult['status'] ?? false) !== true) {
					return $lockResult;
				}
			}

			$title = $canManageDocument || $canManagePvDocument
				? trim((string)($values['title'] ?? ''))
				: trim((string)$this->get('title'));
			if ($title === '') {
				return array(
					'status' => false,
					'text' => self::uiMessage('le_titre_est_obligatoire'),
				);
			}

			$description = $canManageDocument || $canManagePvDocument
				? trim((string)($values['description'] ?? ''))
				: trim((string)$this->get('description'));
			$documentType = $this->getDocumentType();
			$nextcloudFolderPath = $documentType === self::TYPE_NEXTCLOUD_FOLDER
				? ($canManageDocument
					? self::normalizeNextcloudFolderPath($values['nextcloud_folder_path'] ?? '')
					: $this->getNextcloudFolderPath())
				: '';
			if ($documentType === self::TYPE_NEXTCLOUD_FOLDER && $nextcloudFolderPath === '') {
				return array(
					'status' => false,
					'text' => self::uiMessage('le_chemin_du_dossier_nextcloud_est_obligatoire_et_ne_peut_pas_contenir_de_remontee_de_doss'),
				);
			}
			$uploadedFile = $canEditContent && $documentType === self::TYPE_UPLOADED_FILE
				? self::extractValidUploadedFile($values['uploaded_file'] ?? null)
				: null;
			$removeUploadedFile = $canEditContent && $documentType === self::TYPE_UPLOADED_FILE && !empty($values['remove_uploaded_file']);
			$content = $documentType === self::TYPE_HTML
				? ($canEditContent
					? \dbObject\PropertyFormat::sanitizeHtml((string)($values['content'] ?? ''))
					: (string)$this->get('content'))
				: '';
			$externalUrl = $documentType === self::TYPE_EXTERNAL_LINK
				? ($canEditContent
					? self::sanitizeExternalUrl($values['external_url'] ?? '')
					: $this->getExternalUrl())
				: '';
			$openInNewWindow = $documentType === self::TYPE_EXTERNAL_LINK
				&& ($canEditContent ? !empty($values['open_in_new_window']) : $this->shouldOpenExternalLinkInNewWindow());
			if ($documentType === self::TYPE_EXTERNAL_LINK && $externalUrl === '') {
				return array(
					'status' => false,
					'text' => self::uiMessage('l_url_externe_est_obligatoire'),
				);
			}
			if ($documentType === self::TYPE_UPLOADED_FILE && $uploadedFile === null && $removeUploadedFile && !$this->hasStoredFile()) {
				return array(
					'status' => false,
					'text' => self::uiMessage('aucun_fichier_n_est_actuellement_associe_a_ce_document'),
				);
			}
			$keywords = $canManageDocument || $canManagePvDocument
				? trim((string)($values['keywords'] ?? ''))
				: trim((string)$this->get('keywords'));
			$visibilityType = $canManageDocument || $canManagePvDocument
				? $this->resolveScopeTypeInput(
					$values,
					'visibility_type',
					self::getDefaultVisibilityTypeForOrganization($organizationId),
					false
				)
				: '';
			$editVisibilityType = $canManageDocument || $canManagePvDocument
				? $this->resolveScopeTypeInput(
					$values,
					'edit_visibility_type',
					self::getDefaultEditVisibilityTypeForOrganization($organizationId),
					false
				)
				: '';
			$now = new \DateTimeImmutable();
			$this->set('title', $title);
			$this->set('description', $description);
			$this->set('content', $content);
			$this->set('keywords', $keywords);
			$this->set('documenttype', $documentType);
			if ($documentType === self::TYPE_PV) {
				$this->set('pvstage', self::normalizePvStage($values['pv_stage'] ?? $this->get('pvstage')));
			} else {
				$this->set('pvstage', null);
			}
			$this->set('externalurl', $externalUrl !== '' ? $externalUrl : null);
			$this->set('openinnewwindow', $openInNewWindow ? 1 : 0);
			$previousNextcloudFolderPath = $this->getNextcloudFolderPath();
			$this->set('nextcloudfolderpath', $nextcloudFolderPath !== '' ? $nextcloudFolderPath : null);
			if ($documentType === self::TYPE_NEXTCLOUD_FOLDER && $nextcloudFolderPath !== $previousNextcloudFolderPath) {
				$this->set('nextcloudfolderfileid', null);
			}
			if ($documentType !== self::TYPE_HTML) {
				$this->clearDraftContentState();
			}
			$this->set('IDusermodification', $userId);
			$this->set('datemodification', $now);

			$pdo = self::getPdo();
			$startedTransaction = $pdo instanceof \PDO && !$pdo->inTransaction();
			$organization = new \dbObject\Organization();
			$createdFilePaths = [];
			$previousStoredPath = '';
			$updateSucceeded = false;

			try {
				if ($startedTransaction) {
					$pdo->beginTransaction();
				}

				if (!$isWithoutContext && !$organization->load($organizationId)) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
						'text' => self::uiMessage('organisation_introuvable'),
					);
				}

				if (
					$isWithoutContext
					&& $documentType === self::TYPE_UPLOADED_FILE
					&& ($uploadedFile !== null || $removeUploadedFile)
				) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
						'text' => self::uiMessage('les_fichiers_sans_contexte_ne_peuvent_pas_etre_modifies_depuis_cet_editeur'),
					);
				}

				if (
					!$isWithoutContext
					&& $documentType === self::TYPE_UPLOADED_FILE
					&& ($uploadedFile !== null || $removeUploadedFile)
					&& !$organization->hasDocumentStorage()
				) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
						'text' => self::uiMessage('le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation'),
					);
				}

				if (
					!$isWithoutContext
					&& $documentType === self::TYPE_NEXTCLOUD_FOLDER
					&& !$organization->hasDocumentStorage()
				) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return array(
						'status' => false,
					'text' => self::uiMessage('le_stockage_de_documents_n_est_pas_configure_pour_cette_organisation'),
					);
				}

				if (!$isWithoutContext && $documentType === self::TYPE_NEXTCLOUD_FOLDER) {
					$nextcloudFolderLocation = $this->resolveRemoteFolderStorageLocation($organization);
					if (empty($nextcloudFolderLocation['status'])) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}
						return array('status' => false, 'text' => trim((string)($nextcloudFolderLocation['text'] ?? self::uiMessage('dossier_distant_introuvable'))));
					}
					$this->set('nextcloudfolderpath', (string)$nextcloudFolderLocation['relativePath']);
					$this->set('nextcloudfolderfileid', trim((string)($nextcloudFolderLocation['fileId'] ?? '')) ?: null);
				}

				if ($documentType === self::TYPE_UPLOADED_FILE) {
					$this->lockStoredFileState();
					if ($canEditContent && array_key_exists('history_enabled', $values)) {
						$this->set('history_enabled', !empty($values['history_enabled']) ? 1 : 0);
					}
				}

				if ($canManagePvDocument) {
					// A concurrent cron/manual closure must not be undone by an older metadata form.
					$currentPv = self::fetchRow('SELECT pvstage, pv_review_started_at FROM document WHERE id = :id FOR UPDATE', ['id' => (int)$this->getId()]);
					if (!$currentPv || self::normalizePvStage($currentPv['pvstage']) !== $this->getPvStage()
						|| self::normalizePvStage($currentPv['pvstage']) === self::PV_STAGE_VALIDATED) {
						if ($startedTransaction && $pdo->inTransaction()) $pdo->rollBack();
						return ['status' => false, 'text' => self::uiMessage('l_etape_du_pv_a_change_rechargez_le_document_avant_de_continuer')];
					}
					$this->set('pv_review_started_at', $currentPv['pv_review_started_at']);
				}
				$saveResult = $this->save();
				if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return $saveResult;
				}

				if (!$isWithoutContext && $documentType === self::TYPE_UPLOADED_FILE) {
					$previousStoredPath = trim((string)$this->get('storedfilepath'));
					if (($uploadedFile !== null || $removeUploadedFile) && $this->hasStoredFile() && $this->isVersionHistoryEnabled()) {
						$archiveResult = DocumentVersion::createFileSnapshot($this, $organization, $userId, $uploadedFile !== null ? 'replacement' : 'removal');
						if (empty($archiveResult['status'])) {
							if ($startedTransaction && $pdo->inTransaction()) {
								$pdo->rollBack();
							}
							return ['status' => false, 'text' => self::uiMessage('history_archive_failed')];
						}
						$createdFilePaths[] = (string)$archiveResult['version']->get('storedfilepath');
					}
					if ($removeUploadedFile) {
						$this->clearStoredFileState();
					}

					if ($uploadedFile !== null) {
						$fileStorageResult = $this->applyUploadedFileToOrganizationStorage($organization, $uploadedFile);
						if (!is_array($fileStorageResult) || empty($fileStorageResult['status'])) {
							if ($startedTransaction && $pdo->inTransaction()) {
								$pdo->rollBack();
							}

							return $fileStorageResult;
						}

						$newStoredPath = trim((string)($fileStorageResult['uploadedPath'] ?? ''));
						$createdFilePaths[] = $newStoredPath;
					}

					if ($removeUploadedFile || $uploadedFile !== null) {
						$fileMetadataSaveResult = $this->save();
						if (!is_array($fileMetadataSaveResult) || ($fileMetadataSaveResult['status'] ?? false) !== true) {
							if ($startedTransaction && $pdo->inTransaction()) {
								$pdo->rollBack();
							}

							return $fileMetadataSaveResult;
						}
					}
				}

				if (!$isWithoutContext && ($canManageDocument || $canManagePvDocument)) {
					$visibilitySaveResult = $this->saveVisibilityRule($visibilityType);
					if (!is_array($visibilitySaveResult) || ($visibilitySaveResult['status'] ?? false) !== true) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return $visibilitySaveResult;
					}

					$editVisibilitySaveResult = $this->saveEditVisibilityRule($editVisibilityType);
					if (!is_array($editVisibilitySaveResult) || ($editVisibilitySaveResult['status'] ?? false) !== true) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return $editVisibilitySaveResult;
					}
				}

				if ($startedTransaction && $pdo->inTransaction()) {
					$pdo->commit();
				}
				$updateSucceeded = true;
				// With an outer transaction, keep the old remote file until its owner commits.
				if ($startedTransaction && ($uploadedFile !== null || $removeUploadedFile) && $previousStoredPath !== '') {
					$cleanup = $organization->deleteDocumentFileFromStorage($previousStoredPath);
					if (empty($cleanup['status'])) error_log('Previous document file cleanup failed for document ' . (int)$this->getId());
				}

				if ((int)$this->get('IDdocument_parent') > 0) {
					$this->refreshAncestorFolderActivity();
				}

				if ($usesEditLock) {
					$this->releaseEditLock($userId, true);
				}

				return $saveResult;
			} catch (\Throwable $exception) {
				if ($startedTransaction && $pdo instanceof \PDO && $pdo->inTransaction()) {
					$pdo->rollBack();
				}

				return array(
					'status' => false,
					'text' => self::uiMessage('impossible_de_mettre_a_jour_ce_document'),
				);
			} finally {
				if (!$updateSucceeded) {
					foreach ($createdFilePaths as $createdFilePath) {
						$organization->deleteDocumentFileFromStorage($createdFilePath);
					}
				}
			}
		}

		protected function saveMoveContextAndVisibility(int $organizationId, ?int $targetHolonId, ?int $targetParentDocumentId, int $userId, \DateTimeImmutable $now)
		{
			$organizationId = (int)$organizationId;
			$targetHolonId = $targetHolonId !== null ? (int)$targetHolonId : 0;
			$targetParentDocumentId = $targetParentDocumentId !== null ? (int)$targetParentDocumentId : 0;
			$userId = (int)$userId;
			$visibilityRule = $this->getPrimaryVisibilityRuleRow();
			$visibilityType = \dbObject\ObjectVisibility::normalizeVisibilityType(
				$visibilityRule['visibility_type'] ?? \dbObject\ObjectVisibility::TYPE_ORGANIZATION
			);
			$visibilityNeedsHolonTarget = \dbObject\ObjectVisibility::requiresHolonTarget($visibilityType);
			$finalVisibilityType = $visibilityType;
			$editVisibilityRule = $this->getPrimaryEditVisibilityRuleRow();
			$editVisibilityType = \dbObject\ObjectVisibility::normalizeVisibilityType(
				$editVisibilityRule['visibility_type'] ?? self::getDefaultEditVisibilityType()
			);
			$editVisibilityNeedsHolonTarget = \dbObject\ObjectVisibility::requiresHolonTarget($editVisibilityType);
			$finalEditVisibilityType = $editVisibilityType;

			$this->set('IDorganization', $organizationId);
			$this->set('IDholon', $targetHolonId > 0 ? $targetHolonId : null);
			$this->set('IDdocument_parent', $targetParentDocumentId > 0 ? $targetParentDocumentId : null);
			$this->set('IDusermodification', $userId > 0 ? $userId : null);
			$this->set('datemodification', $now);

			$saveResult = $this->save();
			if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
				return $saveResult;
			}

			if ($visibilityNeedsHolonTarget) {
				$visibilitySaveResult = $this->saveVisibilityRule($visibilityType);
				if (!is_array($visibilitySaveResult) || ($visibilitySaveResult['status'] ?? false) !== true) {
					if (
						$visibilityType === \dbObject\ObjectVisibility::TYPE_ROLE
						&& $targetHolonId > 0
					) {
						$visibilitySaveResult = $this->saveVisibilityRule(\dbObject\ObjectVisibility::TYPE_CIRCLE);
						if (is_array($visibilitySaveResult) && ($visibilitySaveResult['status'] ?? false) === true) {
							$finalVisibilityType = \dbObject\ObjectVisibility::TYPE_CIRCLE;
						}
					}

					if (!is_array($visibilitySaveResult) || ($visibilitySaveResult['status'] ?? false) !== true) {
						$visibilitySaveResult = $this->saveVisibilityRule(\dbObject\ObjectVisibility::TYPE_ORGANIZATION);
						$finalVisibilityType = \dbObject\ObjectVisibility::TYPE_ORGANIZATION;
					}
				}

				if (!is_array($visibilitySaveResult) || ($visibilitySaveResult['status'] ?? false) !== true) {
					return $visibilitySaveResult;
				}
			}

			if ($editVisibilityNeedsHolonTarget) {
				$editVisibilitySaveResult = $this->saveEditVisibilityRule($editVisibilityType);
				if (!is_array($editVisibilitySaveResult) || ($editVisibilitySaveResult['status'] ?? false) !== true) {
					if (
						$editVisibilityType === \dbObject\ObjectVisibility::TYPE_ROLE
						&& $targetHolonId > 0
					) {
						$editVisibilitySaveResult = $this->saveEditVisibilityRule(\dbObject\ObjectVisibility::TYPE_CIRCLE);
						if (is_array($editVisibilitySaveResult) && ($editVisibilitySaveResult['status'] ?? false) === true) {
							$finalEditVisibilityType = \dbObject\ObjectVisibility::TYPE_CIRCLE;
						}
					}

					if (!is_array($editVisibilitySaveResult) || ($editVisibilitySaveResult['status'] ?? false) !== true) {
						$editVisibilitySaveResult = $this->saveEditVisibilityRule(self::getDefaultEditVisibilityType());
						$finalEditVisibilityType = self::getDefaultEditVisibilityType();
					}
				}

				if (!is_array($editVisibilitySaveResult) || ($editVisibilitySaveResult['status'] ?? false) !== true) {
					return $editVisibilitySaveResult;
				}
			}

			return array(
				'status' => true,
				'visibilityType' => $finalVisibilityType,
				'editVisibilityType' => $finalEditVisibilityType,
			);
		}

		protected function moveDescendantsToContext(int $organizationId, ?int $targetHolonId, int $userId, \DateTimeImmutable $now)
		{
			foreach ($this->getDirectChildren() as $childDocument) {
				if (!($childDocument instanceof \dbObject\Document) || (int)$childDocument->getId() <= 0) {
					continue;
				}

				$childMoveResult = $childDocument->saveMoveContextAndVisibility(
					$organizationId,
					$targetHolonId,
					(int)$childDocument->get('IDdocument_parent') > 0 ? (int)$childDocument->get('IDdocument_parent') : null,
					$userId,
					$now
				);
				if (!is_array($childMoveResult) || ($childMoveResult['status'] ?? false) !== true) {
					return $childMoveResult;
				}

				if ($childDocument->isFolder()) {
					$descendantMoveResult = $childDocument->moveDescendantsToContext($organizationId, $targetHolonId, $userId, $now);
					if (!is_array($descendantMoveResult) || ($descendantMoveResult['status'] ?? false) !== true) {
						return $descendantMoveResult;
					}
				}
			}

			return array('status' => true);
		}

		public function moveToOrganizationContext(int $organizationId, ?int $targetHolonId, ?int $targetParentDocumentId, int $userId)
		{
			$organizationId = (int)$organizationId;
			$userId = (int)$userId;
			$targetHolonId = $targetHolonId !== null ? (int)$targetHolonId : 0;
			$targetParentDocumentId = $targetParentDocumentId !== null ? (int)$targetParentDocumentId : 0;

			if ($targetHolonId < 0 || $targetParentDocumentId < 0) {
				return array(
					'status' => false,
					'text' => self::uiMessage('destination_invalide'),
				);
			}

			if ((int)$this->getId() <= 0 || (int)$this->get('IDorganization') !== $organizationId) {
				return array(
					'status' => false,
					'text' => self::uiMessage('document_introuvable'),
				);
			}

			if ($userId <= 0 || !$this->canMoveInOrganizationContext($organizationId, $userId)) {
				return array(
					'status' => false,
					'text' => self::uiMessage('acces_refuse'),
				);
			}

			$organization = new \dbObject\Organization();
			if (!$organization->load($organizationId)) {
				return array(
					'status' => false,
					'text' => self::uiMessage('organisation_introuvable'),
				);
			}

			$currentHolonId = (int)$this->get('IDholon');
			$currentParentDocumentId = (int)$this->get('IDdocument_parent');
			$resolvedParent = $this->resolveParentDocumentForContext(
				$organizationId,
				$targetParentDocumentId,
				(int)$this->getId()
			);
			if (($resolvedParent['status'] ?? false) !== true) {
				return array(
					'status' => false,
					'text' => (string)($resolvedParent['text'] ?? 'Destination invalide.'),
				);
			}

			$targetParentDocument = $resolvedParent['parentDocument'] ?? null;
			if ($targetParentDocument instanceof \dbObject\Document) {
				$targetHolonId = ($resolvedParent['holonId'] ?? null) !== null
					? (int)$resolvedParent['holonId']
					: 0;
			}

			$targetHolon = null;
			if (!($targetParentDocument instanceof \dbObject\Document) && $targetHolonId > 0) {
				$targetHolon = new \dbObject\Holon();
				if (
					!$targetHolon->load($targetHolonId)
					|| !(bool)$targetHolon->get('active')
					|| !(bool)$targetHolon->get('visible')
					|| !$organization->containsHolon($targetHolon)
				) {
					return array(
						'status' => false,
						'text' => self::uiMessage('destination_invalide'),
					);
				}
			}

			$resolvedTargetHolonId = $targetHolonId > 0 ? $targetHolonId : 0;
			$resolvedTargetParentDocumentId = $targetParentDocument instanceof \dbObject\Document
				? (int)$targetParentDocument->getId()
				: 0;

			if (
				!self::canCreateInOrganizationContext(
					$organizationId,
					$resolvedTargetHolonId > 0 ? $resolvedTargetHolonId : null,
					$userId,
					$resolvedTargetParentDocumentId,
					false
				)
			) {
				return array(
					'status' => false,
					'text' => self::uiMessage('acces_refuse_pour_cette_destination'),
				);
			}

			if (
				$currentHolonId === $resolvedTargetHolonId
				&& $currentParentDocumentId === $resolvedTargetParentDocumentId
			) {
				return array(
					'status' => false,
					'text' => self::uiMessage('le_document_est_deja_dans_cette_destination'),
				);
			}

			$oldParentDocumentId = $currentParentDocumentId;
			$oldParentRefreshIds = array();
			foreach ($this->getParentFolderChain() as $parentFolder) {
				if ($parentFolder instanceof \dbObject\Document && $parentFolder->isFolder()) {
					$oldParentRefreshIds[(int)$parentFolder->getId()] = (int)$parentFolder->getId();
				}
			}

			$previousVisibilityRule = $this->getPrimaryVisibilityRuleRow();
			$previousVisibilityType = \dbObject\ObjectVisibility::normalizeVisibilityType(
				$previousVisibilityRule['visibility_type'] ?? \dbObject\ObjectVisibility::TYPE_ORGANIZATION
			);
			$pdo = self::getPdo();
			$startedTransaction = $pdo instanceof \PDO && !$pdo->inTransaction();
			$now = new \DateTimeImmutable();
			$finalVisibilityType = \dbObject\ObjectVisibility::TYPE_ORGANIZATION;

			try {
				if ($startedTransaction) {
					$pdo->beginTransaction();
				}

				$moveResult = $this->saveMoveContextAndVisibility(
					$organizationId,
					$resolvedTargetHolonId > 0 ? $resolvedTargetHolonId : null,
					$resolvedTargetParentDocumentId > 0 ? $resolvedTargetParentDocumentId : null,
					$userId,
					$now
				);
				if (!is_array($moveResult) || ($moveResult['status'] ?? false) !== true) {
					if ($startedTransaction && $pdo->inTransaction()) {
						$pdo->rollBack();
					}

					return $moveResult;
				}

				$finalVisibilityType = (string)($moveResult['visibilityType'] ?? \dbObject\ObjectVisibility::TYPE_ORGANIZATION);

				if ($this->isFolder()) {
					$descendantMoveResult = $this->moveDescendantsToContext(
						$organizationId,
						$resolvedTargetHolonId > 0 ? $resolvedTargetHolonId : null,
						$userId,
						$now
					);
					if (!is_array($descendantMoveResult) || ($descendantMoveResult['status'] ?? false) !== true) {
						if ($startedTransaction && $pdo->inTransaction()) {
							$pdo->rollBack();
						}

						return $descendantMoveResult;
					}
				}

				$refreshVisited = array();
				if ($this->isFolder()) {
					$this->refreshFolderActivity($refreshVisited);
				}

				if ($oldParentDocumentId > 0) {
					$this->refreshAncestorFolderActivity($oldParentDocumentId, $refreshVisited);
				}

				if ($resolvedTargetParentDocumentId > 0) {
					$this->refreshAncestorFolderActivity($resolvedTargetParentDocumentId, $refreshVisited);
				}

				foreach ($oldParentRefreshIds as $refreshFolderId) {
					if ($refreshFolderId === $oldParentDocumentId) {
						continue;
					}

					$this->refreshAncestorFolderActivity($refreshFolderId, $refreshVisited);
				}

				if ($startedTransaction && $pdo->inTransaction()) {
					$pdo->commit();
				}

				$message = self::uiMessage('copy.document_deplace');
				if ($finalVisibilityType !== $previousVisibilityType) {
					$message = self::uiMessage('copy.document_deplace_la_visibilite_a_ete_adaptee');
				}

				return array(
					'status' => true,
					'text' => $message,
					'document' => array(
						'id' => (int)$this->getId(),
						'title' => (string)$this->get('title'),
						'organizationId' => $organizationId,
						'holonId' => $resolvedTargetHolonId,
						'parentDocumentId' => $resolvedTargetParentDocumentId,
					),
					'previousHolonId' => $currentHolonId,
					'previousParentDocumentId' => $currentParentDocumentId,
					'targetHolonId' => $resolvedTargetHolonId,
					'targetParentDocumentId' => $resolvedTargetParentDocumentId,
					'visibilityType' => $finalVisibilityType,
				);
			} catch (\Throwable $exception) {
				if ($startedTransaction && $pdo instanceof \PDO && $pdo->inTransaction()) {
					$pdo->rollBack();
				}

				return array(
					'status' => false,
					'text' => self::uiMessage('impossible_de_deplacer_ce_document'),
				);
			}
		}

		public function getPrimaryVisibilityRuleRow()
		{
			$organizationId = (int)$this->get('IDorganization');
			if ((int)$this->getId() <= 0 || $organizationId <= 0) {
				return \dbObject\ObjectVisibility::buildFallbackRuleData($organizationId);
			}

			$ruleRow = \dbObject\ObjectVisibility::loadActiveRuleRow(
				self::getVisibilityObjectType(),
				(int)$this->getId(),
				$organizationId
			);

			return is_array($ruleRow)
				? $ruleRow
				: \dbObject\ObjectVisibility::buildFallbackRuleData($organizationId);
		}

		public function getPrimaryEditVisibilityRuleRow()
		{
			$organizationId = (int)$this->get('IDorganization');
			if ((int)$this->getId() <= 0 || $organizationId <= 0) {
				return \dbObject\ObjectVisibility::buildFallbackRuleData(
					$organizationId,
					self::getDefaultEditVisibilityType()
				);
			}

			$ruleRow = \dbObject\ObjectVisibility::loadActiveRuleRow(
				self::getEditVisibilityObjectType(),
				(int)$this->getId(),
				$organizationId
			);

			return is_array($ruleRow)
				? $ruleRow
				: \dbObject\ObjectVisibility::buildFallbackRuleData(
					$organizationId,
					self::getDefaultEditVisibilityType()
				);
		}

		protected function resolveVisibilityTargetHolonId($visibilityType): array
		{
			$visibilityType = \dbObject\ObjectVisibility::normalizeVisibilityType($visibilityType);
			if (!\dbObject\ObjectVisibility::requiresHolonTarget($visibilityType)) {
				return array(
					'status' => true,
					'holonId' => null,
				);
			}

			$documentHolonId = (int)$this->get('IDholon');
			if ($documentHolonId <= 0) {
				return array(
					'status' => false,
					'text' => $visibilityType === \dbObject\ObjectVisibility::TYPE_ROLE
                        ? self::uiMessage('la_visibilite_role_demande_un_document_lie_a_un_role')
                        : self::uiMessage('copy.la_visibilite_cercle_demande_un_document_lie_a_un_cercle_ou_a_un_role'),
				);
			}

			$holon = new \dbObject\Holon();
			if (
				!$holon->load($documentHolonId)
				|| !(bool)$holon->get('active')
				|| !(bool)$holon->get('visible')
			) {
				return array(
					'status' => false,
					'text' => \dbObject\Organization::formatLexiconText('Holon du document introuvable.'),
				);
			}

			if ($visibilityType === \dbObject\ObjectVisibility::TYPE_ROLE) {
				if ((int)$holon->get('IDtypeholon') !== 1) {
					return array(
						'status' => false,
                        'text' => self::uiMessage('la_visibilite_role_demande_un_document_lie_a_un_role'),
					);
				}

				return array(
					'status' => true,
					'holonId' => (int)$holon->getId(),
				);
			}

			if ((int)$holon->get('IDtypeholon') === 2) {
				return array(
					'status' => true,
					'holonId' => (int)$holon->getId(),
				);
			}

			$circleId = (int)$holon->getContainingCircleId(false);
			if ($circleId <= 0) {
				return array(
					'status' => false,
                    'text' => self::uiMessage('la_visibilite_cercle_demande_un_document_place_dans_un_cercle_ou_dans_un_role_de_cercle'),
				);
			}

			return array(
				'status' => true,
				'holonId' => $circleId,
			);
		}

		public function saveVisibilityRule($visibilityType, $targetHolonId = null)
		{
			$organizationId = (int)$this->get('IDorganization');
			if ((int)$this->getId() <= 0 || $organizationId <= 0) {
				return array(
					'status' => false,
					'text' => self::uiMessage('contexte_de_visibilite_invalide'),
				);
			}

			$resolvedTarget = $targetHolonId !== null
				? array('status' => true, 'holonId' => (int)$targetHolonId)
				: $this->resolveVisibilityTargetHolonId($visibilityType);
			if (($resolvedTarget['status'] ?? false) !== true) {
				return $resolvedTarget;
			}

			return \dbObject\ObjectVisibility::saveSingleRule(
				self::getVisibilityObjectType(),
				(int)$this->getId(),
				$organizationId,
				$visibilityType,
				$resolvedTarget['holonId'] ?? null
			);
		}

		public function saveEditVisibilityRule($visibilityType, $targetHolonId = null)
		{
			$organizationId = (int)$this->get('IDorganization');
			if ((int)$this->getId() <= 0 || $organizationId <= 0) {
				return array(
					'status' => false,
					'text' => self::uiMessage('contexte_d_edition_invalide'),
				);
			}

			$resolvedTarget = $targetHolonId !== null
				? array('status' => true, 'holonId' => (int)$targetHolonId)
				: $this->resolveVisibilityTargetHolonId($visibilityType);
			if (($resolvedTarget['status'] ?? false) !== true) {
				return $resolvedTarget;
			}

			return \dbObject\ObjectVisibility::saveSingleRule(
				self::getEditVisibilityObjectType(),
				(int)$this->getId(),
				$organizationId,
				$visibilityType,
				$resolvedTarget['holonId'] ?? null
			);
		}

		public function currentViewerCanAccessVisibility($organizationId = 0, $ruleRow = null, ?int $viewerUserId = null): bool
		{
			$organizationId = (int)$organizationId > 0
				? (int)$organizationId
				: (int)$this->get('IDorganization');
			if ($organizationId <= 0) {
				return false;
			}

			$viewerContext = \dbObject\ObjectVisibility::buildCurrentViewerContext($organizationId, $viewerUserId);
			if ($this->canUserAccessCooperativeDocumentThroughMeeting((int)$viewerContext['userId'], $organizationId)) {
				return true;
			}
			return \dbObject\ObjectVisibility::viewerCanAccessRule(
				is_array($ruleRow) ? $ruleRow : $this->getPrimaryVisibilityRuleRow(),
				$viewerContext,
				array(
					'organizationId' => $organizationId,
					'ownerUserId' => (int)$this->get('IDuser'),
				)
			);
		}

		public function getVisibilityDisplayData($organizationId = 0, $ruleRow = null): array
		{
			$organizationId = (int)$organizationId > 0
				? (int)$organizationId
				: (int)$this->get('IDorganization');
			$ownerUserId = (int)$this->get('IDuser');

			return \dbObject\ObjectVisibility::buildDisplayData(
				is_array($ruleRow) ? $ruleRow : $this->getPrimaryVisibilityRuleRow(),
				$organizationId,
				array(
					'ownerUserId' => $ownerUserId,
					'ownerLabel' => self::resolveOwnerDisplayNameById($ownerUserId, $organizationId),
				)
			);
		}

		public function currentViewerCanAccessEditVisibility($organizationId = 0, $ruleRow = null, ?int $viewerUserId = null): bool
		{
			$organizationId = (int)$organizationId > 0
				? (int)$organizationId
				: (int)$this->get('IDorganization');
			if ($organizationId <= 0) {
				return false;
			}

			$viewerContext = \dbObject\ObjectVisibility::buildCurrentViewerContext($organizationId, $viewerUserId);
			if ($this->canUserAccessCooperativeDocumentThroughMeeting((int)$viewerContext['userId'], $organizationId)) {
				return true;
			}
			return \dbObject\ObjectVisibility::viewerCanAccessRule(
				is_array($ruleRow) ? $ruleRow : $this->getPrimaryEditVisibilityRuleRow(),
				$viewerContext,
				array(
					'organizationId' => $organizationId,
					'ownerUserId' => (int)$this->get('IDuser'),
				)
			);
		}

		public function getEditVisibilityDisplayData($organizationId = 0, $ruleRow = null): array
		{
			$organizationId = (int)$organizationId > 0
				? (int)$organizationId
				: (int)$this->get('IDorganization');
			$ownerUserId = (int)$this->get('IDuser');

			return \dbObject\ObjectVisibility::buildDisplayData(
				is_array($ruleRow) ? $ruleRow : $this->getPrimaryEditVisibilityRuleRow(),
				$organizationId,
				array(
					'ownerUserId' => $ownerUserId,
					'ownerLabel' => self::resolveOwnerDisplayNameById($ownerUserId, $organizationId),
				)
			);
		}

		public function getOrganizationContextBreadcrumbItems(): array
		{
			$organizationId = (int)$this->get('IDorganization');
			if ($organizationId <= 0) {
				return [];
			}

			$organization = new \dbObject\Organization();
			if (!$organization->load($organizationId)) {
				return [];
			}

			$items = array();
			$organizationLabel = trim((string)$organization->get('name'));
			if ($organizationLabel !== '') {
				$items[] = array(
					'label' => $organizationLabel,
					'organizationId' => $organizationId,
					'holonId' => 0,
				);
			}

			$holonId = (int)$this->get('IDholon');
			if ($holonId <= 0) {
				return $items;
			}

			$holon = new \dbObject\Holon();
			if (!$holon->load($holonId)) {
				return $items;
			}

			foreach ($holon->getPathHolons() as $pathHolon) {
				if ((int)$pathHolon->get('IDtypeholon') === 4) {
					continue;
				}

				$name = trim((string)$pathHolon->get('name'));
				if ($name === '') {
					continue;
				}

				$items[] = array(
					'label' => $name,
					'organizationId' => $organizationId,
					'holonId' => (int)$pathHolon->getId(),
				);
			}

			foreach ($this->getParentFolderChain() as $parentFolder) {
				if (!($parentFolder instanceof \dbObject\Document) || !$parentFolder->isFolder()) {
					continue;
				}

				$folderName = trim((string)$parentFolder->get('title'));
				if ($folderName === '') {
					continue;
				}

				$items[] = array(
					'label' => $folderName,
					'organizationId' => $organizationId,
					'holonId' => $holonId,
				);
			}

			return $items;
		}

		public function getOrganizationContextLabel(): string
		{
			$labels = array();
			foreach ($this->getOrganizationContextBreadcrumbItems() as $item) {
				$label = trim((string)($item['label'] ?? ''));
				if ($label !== '') {
					$labels[] = $label;
				}
			}

			return count($labels) > 0 ? implode(" > ", $labels) : '';
		}

		public function getTemplateGroupLabel(): string
		{
			static $labels = array();

			$organizationId = (int)$this->get('IDorganization');
			$holonId = (int)$this->get('IDholon');
			$cacheKey = $organizationId . ':' . $holonId;
			if (array_key_exists($cacheKey, $labels)) {
				return $labels[$cacheKey];
			}

			if ($holonId > 0) {
				$holon = new \dbObject\Holon();
				if ($holon->load($holonId)) {
					$label = trim((string)$holon->get('name'));
					if ($label !== '') {
						return $labels[$cacheKey] = $label;
					}
				}
			}

			$organization = new \dbObject\Organization();
			$labels[$cacheKey] = $organizationId > 0 && $organization->load($organizationId)
				? trim((string)$organization->get('name'))
				: '';
			return $labels[$cacheKey];
		}
	}

?>

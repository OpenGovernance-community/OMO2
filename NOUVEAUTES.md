# Journal des nouveautés

Ce fichier garde une vue d'ensemble courte des évolutions récentes, avec un angle plus fonctionnel que technique.

Les dates déjà indiquées sont conservées. Les dates manquantes sont reconstituées à partir de la première apparition des entrées dans l'historique GitHub, en heure Europe/Zurich ; elles correspondent à leur ajout au journal, pas nécessairement à leur mise en production.

## 2026-12-21

- Décisions. Décocher une phase d’élaboration ou d’évaluation efface ses dates de début et de fin à l’enregistrement, sans modifier les dates de l’autre phase.
- Décisions. Lorsqu’une date d’évaluation est définie mais que le scrutin reste en préparation faute de propositions, un avertissement signale les blocs à compléter. La liste des scrutins affiche aussi un symbole d’alerte.
- Décisions. La liste se met à jour après chaque enregistrement. Une proposition par bloc suffit pour lancer un scrutin.
- Jugement majoritaire. Un bloc décisionnaire peut autoriser la proposition classée première à être retenue malgré une mention négative. Les participants voient la règle choisie dans les informations du scrutin. Par défaut, une mention positive reste nécessaire.
- Décisions. Un scrutin peut être enregistré sans proposition. Si un bloc ne contient aucune proposition, le scrutin reste modifiable en préparation, sauf si une phase d’élaboration en cours ou à venir permet encore d’en ajouter.

- Décisions. Pendant l’élaboration, chaque proposition est enregistrée dans le bloc choisi. L’ordre des propositions et la détection des doublons sont désormais propres à chaque bloc.

## 2026-12-16

- Structure. Le menu « Créer un lien transverse » permet de représenter un cercle ou un rôle à la racine de l’organisation, dans un cercle ou dans un groupe. Le rôle créé reprend les propriétés de la source et conserve ses propres compléments, affectations et droits. Les hachures gardent la même épaisseur et le même espacement sur la grande carte, la mini-carte et le sélecteur, y compris sur les écrans haute résolution.
- Liens transverses. Dans le panneau de gauche, les propriétés de même nom partagent une seule rubrique. La raison d’être du cercle reste visible avec les compléments du rôle, même après le retrait d’un ancien complément.

## 2026-12-10

- Tensions. Une organisation créée à partir d’un modèle récupère son catalogue de types de tensions personnalisé, avec les champs et les types désactivés. Ce catalogue peut aussi servir de réglage initial lorsqu’une structure est mise en place depuis un modèle.

- Tensions. Chaque organisation peut configurer ses types de tensions et leurs champs de texte ou de date dans les paramètres. Le statut « Traité » demande de renseigner tous les champs de suivi du type choisi. La mention « n/a » est acceptée pour un champ sans objet.

- Tensions. Depuis la barre supérieure, choisissez un type et complétez les champs de suivi au fil du traitement. À la création, les tensions personnelles et interpersonnelles ont une visibilité personnelle par défaut. Les tensions existantes restent personnelles. Pour retrouver les fiches visibles à l’échelle d’un rôle, d’un cercle ou de l’organisation, ouvrez « Tensions partagées ».

- Meeting. Les e-mails destinés aux visiteurs externes envoient une invitation calendrier dès la confirmation et une mise à jour du même événement à chaque déplacement.

- Meeting. Après un déplacement, un récapitulatif confirme le nouvel horaire et permet de télécharger la fiche calendrier.

- Meeting. Le déplacement d’un rendez-vous reprend le calendrier mensuel de la réservation, avec la charge de chaque jour et le choix des créneaux selon la durée du rendez-vous.

- Meeting. L’hôte et le visiteur peuvent déplacer un rendez-vous à venir depuis OMO2 ou depuis le lien privé de confirmation. Le nouveau créneau est vérifié avant la mise à jour de l’agenda. Les deux parties reçoivent l’ancien et le nouvel horaire par notification OMO2 ou par e-mail. Les visiteurs peuvent retrouver le lien des réservations existantes par e-mail.

## 2026-11-30

- Visioconférence. La transcription originale peut être utilisée seule sur la page hôte. Le compteur affiche son tarif dès la sélection de cette option.

- Visioconférence. Le tarif estimé par minute s’affiche avant le démarrage du micro et se recalcule dès qu’une langue ou l’option de transcription originale change.

- Visioconférence. La transcription originale devient facultative. Le compteur ajoute son tarif pour les périodes où elle est activée.

- Visioconférence. Les fragments traduits sont de nouveau assemblés avec les espaces et la ponctuation fournis par OpenAI, y compris lorsqu’un mot arrive en plusieurs fragments.

- Visioconférence. La page hôte affiche la durée du micro, le tarif par minute et le coût OpenAI estimé, transcription originale comprise.

- Visioconférence. Le code QR de traduction est conservé dans l’onglet après un rechargement. Les lecteurs reprennent au même endroit quand l’hôte redémarre le micro.

- Visioconférence. Les sous-titres en direct rétablissent certains espaces manquants entre les mots en français, sur la page hôte et dans le lecteur QR.

- Visioconférence. Un seul micro alimente les traductions Realtime en parallèle. Chaque langue reçoit ses sous-titres directement et peut rester silencieuse pour les passages déjà prononcés dans cette langue. La page hôte affiche aussi la transcription originale.

- Visioconférence. La traduction en direct retire les reprises de contexte confirmées par la transcription et conserve les répétitions réellement prononcées.

- Visioconférence. La transcription suit le micro en continu. La traduction reçoit le texte au fil de la parole, par phrases ou par groupes de mots, et la fin est récupérée à l’arrêt.

- Visioconférence. La page hôte affiche la transcription originale du micro à côté du texte traduit pour faciliter la comparaison en direct.

- Visioconférence. Le texte traduit apparaît dès la première version. À l’arrivée du fragment suivant, la traduction du précédent est révisée avec la suite de la phrase et corrigée directement sur les écrans de lecture.

- Visioconférence. La traduction en direct privilégie les pauses de la parole. Elle utilise les derniers passages pour raccorder les phrases et réduire les répétitions et les majuscules dues au découpage.

- Visioconférence. Un seul micro alimente plusieurs langues de traduction en direct. Les participants peuvent scanner un code QR pour lire le texte sans compte, changer de langue ou de taille de texte et garder leur écran allumé. Le lien reste valable 24 heures pour la relecture.

## 2026-11-27

- Visioconférence. Après l’arrêt de la traduction, le bouton « Copier » récupère tout le texte traduit pour le coller dans un procès-verbal ou un autre document.

- Visioconférence. Au démarrage de la traduction directe, Jitsi annonce la transcription sans proposer d’enregistrer la réunion.

- Visioconférence. « Son de Jitsi » traduit directement l’audio de la réunion avec un casque. Jitsi passe par le pont vidéo pendant la traduction et peut revenir en pair-à-pair au dernier arrêt. Le site OMO2 garde la clé OpenAI et délivre un jeton temporaire au relais, installé sur le VPS Jitsi.

- Visioconférence. Le texte traduit défile plus lentement et sans à-coups lorsque plusieurs fragments arrivent d’un coup.

- Visioconférence. Une ligne au-dessus de la vidéo affiche les sous-titres traduits avec défilement progressif. On choisit la langue cible et la source audio. Le partage du son de l’onglet permet de traduire la réunion avec un casque et le micro reste disponible comme source.

- Visioconférence. L’en-tête de permissions du navigateur bloque de nouveau l’accès à la caméra pour les groupes concernés, dès l’ouverture de la salle.

- Visioconférence. La page de test `/visio/traduction.php` utilise le micro pour afficher en direct le texte traduit par OpenAI. La langue parlée est détectée automatiquement et la langue cible se choisit sur la page.

## 2026-11-26

- Dans les scrutins, le menu « ... » des propositions retrouve l’action « Détails » pour modifier la description, le lien ou le créneau selon les champs activés.

- Dans les scrutins, « Inviter » rouvre directement la liste des invités externes enregistrés. Le format `Nom Prénom <adresse@exemple.ch>` conserve le nom avec l’adresse. Lors de la création d’un scrutin à partir d’un duplicata, les sélections faites dans « Inviter » sont enregistrées avec le scrutin.

## 2026-11-18

- Sécurité : les POST du navigateur vérifient la même origine, y compris avant connexion. Les retours de connexion refusent les chemins pouvant rediriger vers un autre domaine. Les fichiers HTML, SVG et autres formats actifs sont téléchargés au lieu de s’exécuter dans le navigateur sur le domaine du site. Mise à jour ciblée des dépendances de lecture des tableurs et de Symfony.

## 2026-11-17

- Statistiques du site : l’utilisation de l’IA et des intégrations est regroupée sur une ligne par personne, toutes fonctions, organisations, origines et tous modèles confondus. La synthèse affiche les personnes, les appels, les jetons et les échecs ; les filtres restent disponibles et le tableau présente tous les comptes de la période.

- Les notifications des PV disposent de quatre réglages complets pour choisir les canaux du passage en relecture et de la validation, avec ou sans références à son compte. En relecture, les personnes invitées et citées sont notifiées même si elles étaient absentes. La détection respecte les noms, les usernames et les passages accessibles au destinataire. Les nouvelles lignes reprennent les préférences existantes jusqu’à leur personnalisation. Les libellés de validation sont simplifiés.

- Dans l’éditeur des PV en relecture, le navigateur de références prend la place du chronomètre dans la barre supérieure. Il repère aussi les mentions dans les champs éditables et propose directement le compteur et les flèches de navigation.

- Le navigateur de références des PV dispose d’une poignée à droite pour déplacer le panneau à la souris ou au doigt. Un clic réduit le panneau à sa poignée, un second le déploie. Le panneau reste accessible dans les limites de l’écran.

- Lors du passage d’un PV en relecture, la confirmation avertit désormais si des points non cochés comme traités contiennent du texte, des images ou des éléments intégrés.

- Les PV en relecture et validés repèrent les mentions du compte connecté sans distinction de casse. Un panneau fixe affiche « Référence 1 sur 3 » et actualise la position sélectionnée avec les flèches. Les références sont surlignées dans une teinte pâle, plus saturée pour celle sélectionnée. La première référence est sélectionnée dès l’ouverture. Les noms complets et les usernames des invités ont priorité sur les prénoms, tandis qu’un prénom seul peut concerner plusieurs homonymes.

## 2026-11-16

- Sélecteurs d’espaces / lisibilité : les rôles directs du cercle ou du groupe affiché portent leur libellé dès la navigation dans leur parent, y compris dans les sélecteurs de destination limités par les droits.

- Tâches récurrentes / menus : les menus d’actions des lignes restent au-dessus des en-têtes de récurrence, y compris entre deux groupes.

- Profil / connexion : changement de l’adresse principale depuis le profil général, avec un bouton directement sous l’adresse e-mail et un formulaire qui se déplie en dessous. Deux codes distincts sont envoyés à l’ancienne et à la nouvelle adresse. Le changement est effectué après validation des deux codes, valables 10 minutes, avec limitation des tentatives et des renvois.

- Profil / position : rétablissement de la carte et de la sélection des coordonnées par clic. Le changement de position est pris en compte dans les modifications à enregistrer.

- MCP / compatibilité : les URL publiques sont servies par des scripts internes pour éviter la redirection automatique du dossier `/mcp` sur les hébergements mutualisés. L’échange et le renouvellement des jetons acceptent l’absence de `resource` en utilisant l’unique ressource configurée, toujours vérifiée contre l’autorisation enregistrée.

- MCP / reconnexion : les nouveaux clients demandent par défaut les accès de lecture et d’action disponibles, présentés au consentement. Le choix d’organisation respecte le transport demandé et les contributions Patreon individuelles ou organisationnelles. Les formulaires de consentement et de révocation sont compatibles avec la protection CSRF commune. Routage sans barre finale renforcé et journalisation de l’initialisation et de la découverte. Le déploiement Beta vérifie désormais l’échange OAuth et la découverte sur les deux formes de l’adresse MCP.

- Lexique / décisions : le terme « Hors Réorg » peut être personnalisé par organisation depuis les paramètres du lexique. Le libellé choisi est repris dans les titres, boutons, aides et paramètres des décisions.

- Décisions / paramètres : le décochage de « Consultation seule » est conservé après enregistrement et réouverture des paramètres du module.

- MCP / connexion : les adresses `/mcp` et `/mcp/` acceptent directement les requêtes et les autorisations OAuth, y compris lorsque l’assistant retire la barre oblique finale. Les réponses `ping` ne provoquent plus d’erreur serveur lors de l’enregistrement des statistiques.

- Tâches récurrentes / édition : sélection de l’espace associé dans la vue en cercles et rôles, avec le contexte comme valeur initiale à la création. Le déplacement exige le droit de modifier la tâche et de créer des tâches récurrentes dans l’espace de destination. Le titre occupe une ligne complète, puis l’espace et la personne en charge se partagent la ligne suivante, dans cet ordre.
- Partage / boutons : les actions de modification et de suppression des liens adoptent le format carré à coins arrondis des boutons standards, dans les popups des documents et de la structure.
- Documents / présentation : la popup de partage identifie le document avec son icône, son titre et sa description sur une ligne tronquée. Le menu d’actions est regroupé avec le téléchargement et le plein écran sur la fiche du document.

## 2026-11-15

- Partage / ergonomie : popups des documents et de la structure allégées, titre unique, formulaires compacts et actions regroupées. Chaque lien indique la protection par mot de passe, la date d’expiration ou son absence, la lecture seule ou l’édition et les autorisations spécifiques.

## 2026-11-14

- Documents / EtherCalc : les liens en lecture seule affichent la feuille et actualisent son contenu.

- Documents / EtherCalc : les modifications sont enregistrees apres l'ouverture d'une feuille dans le navigateur, y compris depuis un lien de partage avec edition.

- Documents / partage : les liens copiés incluent le nom du serveur. L’écran de saisie du mot de passe charge le thème partagé et affiche un bouton d’ouverture contrasté ; la couleur de secours des boutons d’authentification est également corrigée.
- Documents / partage : liens externes multiples pour tous les formats, avec expiration, mot de passe et révocation, dans la même interface que le partage de structure. Option d’édition pour Collabora, Etherpad, EtherCalc et les tableaux blancs ; les PV et les autres formats restent en lecture seule. Le lien court conserve les droits OMO. Le lecteur commun affiche les formats compatibles et propose le téléchargement des fichiers sans aperçu.
- Partage / technique : socle commun des liens et styles de gestion mutualisés. Les autorisations des outils collaboratifs sont limitées au document et à la durée du partage ; EtherCalc nécessite la mise à jour du service et de son URL de contrôle d’accès.

## 2026-11-13

- Scrutins / participation : les listes OMO et Choice comptent les répondants distincts et précisent les participations incomplètes (par exemple « 5, dont 1 incomplet »). Le total des invités reste affiché séparément ; seuls les blocs d’évaluation actifs et les réponses soumises sont pris en compte.

- Holons / modèles — avant un effacement, le serveur calcule les sous-modèles supprimés et les holons impactés par la perte d’héritage, archives comprises. Il faut recopier ce nombre pour confirmer. Un bilan devenu obsolète bloque la suppression et l’opération est transactionnelle.

- Holons / éditeurs : les modèles sont répartis en quatre groupes triés alphabétiquement dans l’éditeur de holon et de holon template : « Modèles de base · nom libre », « Modèles dérivés · nom libre », « Modèles de base · nom fixe » et « Modèles dérivés · nom fixe ».

- Documents / consultation : liens courts `/doc/identifiant/code` avec huit caractères alphanumériques, compatibles avec les anciens liens. Le document occupe directement la fenêtre sous la barre OMO, avec le logo de l’organisation, le titre du document et un menu Info regroupant les métadonnées, le téléchargement et l’accès à OMO. Le bouton Info reprend l’icône d’information et le séparateur vertical de la topbar OMO.

## 2026-11-12

- Évaluation organisationnelle / dispersion : sous les pastilles d’aujourd’hui et de demain, un segment de la même couleur indique la note minimale et la note maximale réellement données. Le survol précise les deux extrêmes.

- Documents / consultation : bouton de plein écran déplacé dans l’en-tête, à côté du téléchargement. Collabora reçoit désormais un mode de lecture seule strict qui bloque le passage en édition dans l’interface, en plus du refus d’enregistrement déjà appliqué côté serveur, y compris pour l’auteur.

- Évaluation organisationnelle / résultats : échelle horizontale fixe de 1 à 5 pour comparer aujourd’hui et demain. Les pastilles suivent les valeurs réelles, y compris les moyennes décimales, avec un trait proportionnel à leur écart ; les valeurs proches ou identiques restent lisibles sur mobile.

- Documents / consultation : bouton « Plein écran » pour agrandir Collabora, les PDF, les images et les textes dans la fenêtre du navigateur. Retour par le bouton ou la touche Échap, sans rechargement du document et avec restauration de la position de lecture.

- Documents / formulaire : retrait de l’aperçu Collabora pendant l’édition des paramètres, suppression du fichier distant à côté du sélecteur de remplacement et option d’historisation au-dessus de la liste des anciennes versions, désormais consultable dans le formulaire.

- Documents / consultation : liens avec code aléatoire au lieu de l’identifiant du document, y compris pour les fichiers et documents intégrés. Aperçu Collabora des fichiers bureautiques en lecture seule, accessible sans compte pour les documents tout public ; l’écriture reste bloquée côté serveur, même pour le propriétaire.

- Documents / tests MCP : vérification du libellé traduit indépendamment du type technique `html`, qui reste inchangé en base. Les accents des textes affichés ne font plus échouer les tests de création.

- Documents / partage : lien permanent de consultation en lecture seule, accessible depuis « Partager ». Les documents tout public s’ouvrent directement ; les autres demandent une connexion et conservent leurs droits d’accès. Bouton « Voir dans OMO » pour retrouver les fonctions habituelles. Les fichiers peuvent être téléchargés, avec aperçu des PDF, images et fichiers audio.

- Documents / historisation : option pour les fichiers téléversés et Collabora, conservation d’une copie avant chaque remplacement ou retrait, et bouton « Archiver maintenant ». Les anciennes versions restent téléchargeables depuis la fiche, même après désactivation de l’option. Les sauvegardes automatiques de Collabora ne créent pas d’archives.

- Scrutins / invitations : les dates du mail suivent les phases prévues. Une phase seule affiche son début et sa fin ; avec élaboration puis évaluation, le mail précise les étapes jusqu’aux résultats. Une transition à la même date apparaît uniquement comme « Début évaluation ».

- Évaluation organisationnelle / invitations : chaque envoi apparaît dans la boîte d’envoi OMO de son expéditeur pour l’organisation choisie, avec la date, l’objet, le texte et les destinataires. Le statut de chaque destinataire permet de retrouver les envois réussis, échoués ou incertains, y compris en cas d’échec partiel.

- Scrutins / questions : la description d’une question laissée vide ne reprend plus automatiquement la description du scrutin, à la création comme lors des enregistrements suivants.

- Évaluation organisationnelle / invitations : choix explicite de l’organisation lorsque plusieurs sont disponibles, avec « Choisissez votre organisation... » en première ligne. Les onglets et les boutons d’envoi restent grisés jusqu’au choix ; une organisation unique est sélectionnée automatiquement.

- Évaluation organisationnelle / invitations : sélection du cercle organisation pour inviter ses membres actifs, bouton Envoyer compact à droite et menu pour cibler les personnes sans participation ou sans questionnaire terminé. Chaque option affiche le nombre de destinataires, actualisé selon la sélection et dédupliqué par adresse. Le texte du message peut être personnalisé avec l’éditeur HTML partagé avant l’envoi, avec conservation du lien personnel de participation.

- Éditeur HTML partagé : les fenêtres Summernote restent accessibles lorsqu’un champ est ouvert dans une boîte de dialogue native.

## 2026-11-11

- Documents / stockage : ajout d’un serveur WebDAV générique, avec URL complète, identifiant, mot de passe, dossier racine facultatif et test de connexion. Envoi, téléchargement, suppression, navigation dans les dossiers et accès par Collabora réutilisent le connecteur partagé avec kDrive.

- PV / éditeur : chronomètre partagé en haut à gauche, avec démarrage, pause, arrêt et remise à zéro. Une durée saisie ou reprise du point sélectionné prépare un compte à rebours, affiché en rouge sous une minute avec un signal sonore à zéro. Commandes réservées à la personne qui tient le PV et transférées lors de la passation ; les autres écrans voient le compteur en marche ou en pause.

- PV / chronomètre : correction du premier démarrage lorsque le compteur ne possède encore aucun état enregistré, en tenant compte de la conversion des chaînes vides en `NULL` par dbObject.

- PV / décisions hors réorg : choix de la personne en charge d’un projet créé, proposé ou modifié, juste avant le statut sur la même ligne. Liste regroupée sans doublons : personnes du rôle, autres membres du cercle, puis de l’organisation ; attribution conservée et visible dans le détail de la proposition.

- Telegram / mémos vocaux : génération structurée du titre, des mots-clés et d’un résumé en une ou deux phrases, conservé dans le mémo et affiché au-dessus de son lien. Les échecs de résumé sont signalés et journalisés sans exposer le contenu vocal.

- IA / Infomaniak : adaptation au format `json_schema` pour rétablir la réécriture et les résumés des mémos et PV. Même correction pour les résumés de décisions et l’aide FAQ ; schémas adaptés aux réponses attendues et formats des autres fournisseurs conservés.

- PV / éditeur : bouton IA dans les champs Summernote des points, avec dictée au microphone, transcription, résumé et réécriture de la sélection, comme dans les mémos. Outils partagés avec les mémos, droits IA conservés et arrêt du micro à la fermeture ; le résultat reste attaché au point et à la sélection d’origine.

- PV / décisions hors réorg : comparaison des autorités par identifiant pour éviter qu’une autorité importée, affichée par son numéro puis par son libellé, apparaisse comme supprimée et ajoutée. Les véritables renommages restent présentés comme une modification.

- PV / décisions hors réorg : les propositions de modification d’un holon conservent ses listes héritées dans la comparaison. L’ajout ou la suppression d’une propriété locale ne signale plus de faux effacements dans les propriétés du modèle, y compris les listes d’autorités et les listes avec texte HTML.

- PV / éditeur : correction de la liste vide du bouton d’insertion de projets dans Summernote. Le chargement des projets, la recherche et l’insertion fonctionnent à nouveau ; le cache du sélecteur partagé suit ses mises à jour.

- Documents / aperçus : bouton Télécharger à côté de Plein écran pour les fichiers ouverts avec Collabora. Le plein écran des aperçus remplit la fenêtre sans masquer les onglets du navigateur ; le bouton de retour reste accessible et le document conserve sa session.

- Documents / Collabora : autorisation WOPI étendue à tous les sous-domaines de `omo2.org`, notamment `instantz.omo2.org`, en conservant le domaine principal. Autorisation d’affichage dans une iframe adaptée au même périmètre sur le VPS.

## 2026-11-10

- Processus / étapes : affichage des branches immédiatement visibles en premier ; chaque étape dépendante suit son étape de référence, avec une indentation progressive pour les dépendances en chaîne. L’ordre chronologique des étapes liées à la date de référence est conservé.

- Recherche globale / règles et FAQ : recherche dans tous les espaces de l’organisation accessibles, indépendamment de l’espace sélectionné et de la portée d’application des règles. Les aperçus suivent le même périmètre ; les droits d’accès et le filtre des archives sont conservés.

- Scrutins / enregistrement des réponses : sur la page de participation, confirmation par notification sans recharger le questionnaire ni ouvrir un tiroir « Prises de décision ». Les réponses en cours dans les autres blocs sont conservées ; le bloc enregistré reste modifiable ou se verrouille selon les paramètres du scrutin.

- Scrutins / participation par lien personnel : les réponses sont validées et enregistrées dans le bloc choisi. Correction du message « Veuillez attribuer une mention à chaque proposition » qui pouvait apparaître en jugement majoritaire sur un bloc entièrement rempli, car le serveur vérifiait les propositions du premier bloc.

- Décisions hors réorg : seuil facultatif de participation dans les paramètres de Décisions, avec un champ numérique suivi du choix « Nombre minimum » ou « Pourcentage minimum » des invités (arrondi au supérieur), et une aide accessible par la capsule « ? ». Les réponses « Pas d’objection » comptent ; les absences de réponse et les brouillons ne comptent pas. À la clôture, un quota insuffisant empêche la validation et l’application des modifications, en vote simple comme en consentement ; le résultat conserve le seuil et les effectifs de clôture.

- Règles / MCP, API et assistant : consignes communes pour lire le texte complet et l’intention avant d’interpréter une règle, avec suivi de la pagination et recherche dans le contenu. Les listes de règles fournissent un appel direct vers leur détail ; les titres seuls ne suffisent pas à répondre sur les obligations ou les exceptions.

## 2026-11-09

- Évaluation organisationnelle : les capsules colorées de convergence pour « Aujourd’hui », « Demain » et l’adhésion au principe ouvrent la même fenêtre par dimension, au clic ou au clavier. Trois répartitions des notes de 1 à 5, avec effectifs, pourcentages, moyenne et explication de l’alignement, de la dispersion ou de la polarisation ; seules les évaluations terminées de l’organisation sont agrégées.

- Scrutins / clôture anticipée : bouton « Clôturer maintenant » à côté du choix de l’étape lorsque chaque participant actif a terminé tous les blocs à voter. La date de fin d’évaluation est fixée à maintenant et les résultats deviennent disponibles ; contrôle serveur des réponses et des droits de gestion. Le bouton d’interruption sans réponse est rapproché du même sélecteur.

- Scrutins / anonymat : passage en vote nominatif possible avant l’évaluation, même après une élaboration à plusieurs. Les anciennes propositions gardent leur auteur anonyme et les anciens messages conservent leur anonymat, y compris dans les résumés des discussions. Les nouvelles propositions et les nouveaux messages suivent le réglage courant ; l’anonymat des évaluations reste verrouillé dès leur démarrage.

- Connexion / envoi des codes : affichage du délai restant en secondes ou en minutes en cas de limite atteinte. Les demandes refusées pendant l’attente n’envoient aucun e-mail, ne consomment aucun autre quota et ne prolongent plus le délai ; le renvoi reste espacé d’au moins une minute. Même correction pour les demandes de réinitialisation du mot de passe.

- Scrutins / suppression des questions : menu « ⋮ » dans l’onglet sélectionné pour éditer son nom ou supprimer la question et toutes ses propositions après confirmation. Suppression appliquée avec l’enregistrement du scrutin ; dernière question protégée dans l’interface et sur le serveur, suppression bloquée après le début de l’évaluation et nettoyage des événements associés aux propositions supprimées.

- Scrutins / paramètres des questions : flèche à côté de « Configurer » pour copier les réglages d’un autre bloc du même type de scrutin, y compris les mentions personnalisées et la pondération. Les noms, textes et propositions restent propres à chaque bloc ; la copie est prise en compte lors de l’enregistrement du scrutin et reste verrouillée après le début de l’évaluation.

- Scrutins / blocs : nom court distinct du texte de la question, modifiable dans les onglets par double-clic ou avec le crayon de l’onglet sélectionné. Champ ajusté à son contenu et onglets sans défilement vertical. Entrée valide, Échap annule ; le nom est sauvegardé avec le scrutin et affiché dans la table des matières publique. Sans nom court, l’onglet affiche « Bloc 1 », « Bloc 2 », etc. Renommage verrouillé après le début de l’évaluation ; noms conservés dans les duplications et les exports/imports.

- Scrutins / navigation publique : table des matières sous la description dans la colonne de gauche, uniquement pour les questionnaires à plusieurs blocs, avec un espace sous son titre. Liens directs vers chaque bloc et coche identique à celle du jugement majoritaire lorsque toutes ses réponses nécessaires sont renseignées, y compris pendant la prévisualisation locale.

- Scrutins / prévisualisation : bouton gris « Prévisualiser » dans l’en-tête de gestion, à côté du bouton de couleur « Enregistrer ». Il ouvre le questionnaire enregistré dans une fenêtre séparée, avec le rendu public et une évaluation simulée quel que soit le statut réel. Choix et navigation restent locaux, sans sauvegarde ni brouillon automatique ; accès réservé aux gestionnaires, connexion SQL en lecture seule, soumissions et requêtes d’enregistrement bloquées dans cette fenêtre.

- Scrutins / dates et interruption : le démarrage de l’évaluation ne remplit plus une fin d’élaboration sans début d’élaboration. Depuis la gestion, un scrutin en évaluation sans aucune réponse, même partielle, peut revenir en préparation ; seule sa date de début d’évaluation est effacée, la fin reste conservée sans redémarrage automatique. Contrôle serveur des droits et protection contre une réponse simultanée.

- Scrutins : sélecteurs de visibilité et d’édition identiques à ceux des documents, avec une capsule commune à deux icônes dans les listes et les cartes. Lecture par l’organisation et édition par l’auteur par défaut ; les invitations conservent l’accès, les autres lecteurs consultent sans participer et plusieurs personnes peuvent gérer le scrutin selon la portée choisie. Le contexte reste verrouillé après le début du vote. Lecture publique des scrutins ouverts à tout le monde et conservation des droits dans les exports et imports.

- OMO / traductions : raccordement des textes corrigés aux bundles des modules et des composants communs, avec paramètres nommés et pluriels. Libellés des choix traduits sans changer les valeurs SQL ; sources françaises d'adminEdit préservées quelle que soit la langue affichée.

- Telegram / assistant : questions textuelles en privé avec le même moteur de consultation que le chat interne, les droits du compte lié et les contrôles IA de l’organisation. Choix par /organization, historique isolé par compte et organisation, remise à zéro par /new. Réponses sans tableaux, liens vers OMO et découpage des messages longs. Dans un groupe, seuls une mention du bot, une réponse à l’un de ses messages ou une commande explicitement adressée à son nom déclenchent le traitement ; les réponses de l’assistant restent privées et les échanges ordinaires sont ignorés.

- Textes français : correction des accents, apostrophes, fautes et accords dans les libellés, aides et messages des différents modules. Consignes AGENTS.md clarifiées pour imposer un français correctement orthographié et préserver l'UTF-8.

- Paramètres / suivi des sauvegardes : suppression des fausses alertes de perte de données après enregistrement des notifications, du dictionnaire, de l’affichage de la structure, des trucs et astuces et des réglages Projets, Décisions et Documents. Les échecs de sauvegarde et les modifications suivantes restent protégés.

## 2026-11-08

- Securite / indexation : reglage propre a chaque installation dans les parametres du serveur, accessible depuis Securite. Choix explicite dans le .env : SEARCH_ENGINE_INDEXING=allow (par defaut) ou block, sans detection du domaine. Consigne HTTP noindex et maintien des exclusions propres aux pages. Le retrait des resultats existants depend du prochain passage des moteurs.

- Statistiques / trafic visio quotidien (2026-11-08) : graphique des volumes recus et envoyes par jour UTC, toutes organisations confondues et salles sans organisation comprises. Periode choisie conservee, jours sans trafic enregistre a zero et valeurs en Mo avec decimales ; le filtre Organisation continue de s appliquer au tableau, mais pas au graphique global.

- Statistiques / tendance STL (2026-11-08) : courbes de tendance robustes superposees aux graphiques quotidiens, avec separation du cycle hebdomadaire et option pour les masquer. Calcul sur au moins 21 jours complets, sans le jour UTC en cours ni les profils horaires ; regroupement des tendances quotidiennes sur les semaines completes dans la vue annuelle. Aucune projection future.

- Visio / collecte du trafic VPS (2026-11-08) : collecteur autonome toutes les 30 secondes et reception HTTPS signee dans la base OMO commune aux trois domaines. Comptage sans duplication lors des retransmissions, file locale pour les envois en attente et diagnostic des echecs ; aucun acces SQL distant ni API JVB publique. Dates des tentatives affichees en cas d erreur. Les appels P2P et le trafic anterieur a l activation restent exclus.

## 2026-11-07

- OMO / retour par le logo (2026-11-07) : premier clic vers l accueil de l organisation ; sur cet accueil, l icone catalogue fournie recouvre toute la taille du logo uniquement au survol, en blanc sur un fond de la couleur de l organisation, pour indiquer le retour au catalogue. Les webapps installees sur une organisation restent dans celle-ci ; celles installees sur le catalogue conservent ce retour. Origine de lancement conservee par fenetre, sans melanger les installations.

- Visio / compatibilite des sondes (2026-11-07) : selection de l option de protocoles selon les capacites PHP/cURL de l hebergement pour eviter un faux etat indisponible de tous les composants Jitsi. Echecs HTTP et codes cURL journalises cote serveur sans exposer de diagnostics dans le JSON public.

- Technologies et visio (2026-11-07) : hebergement Infomaniak complete et fiche AI Services ajoutee pour l assistance, la traduction et la transcription. Controle public /visio/health.php compatible UptimeRobot (HTTP 200/503), vue manuelle /visio/status.php et sondes Jitsi limitees a la sante de Jicofo et du pont audio/video. Verification de la base OMO, des ressources web et d une session de signalisation sans creer de salle ; limites du controle et configuration de la surveillance documentees. Sondes deployees sur le VPS et verifiees depuis Internet en GET/HEAD, avec sauvegarde et retour arriere disponibles.

- OMO / cache des icones (2026-11-07) : variantes conservees par organisation, taille et usage, avec cache navigateur sur les URL versionnees. La version suit le logo, son contenu et la couleur ; les URL sans organisation explicite sont revalidees pour conserver la bonne icone selon le contexte.

- Telegram / transcription et Patreon (2026-11-07) : /connect reste disponible sans abonnement pour les destinations OMO autorisees. Un abonnement personnel finance les propres vocaux de l expediteur ; une organisation abonnee finance les messages de tous les participants des groupes ou sujets relies a ses roles et projets. L abonnement personnel de la personne ayant configure le groupe ne finance plus les autres expediteurs. Droits du compte de connexion reverifies, financement conserve pour les metadonnees et blocage IA de l organisation prioritaire.

- Organisations / lisibilite des preferences de securite (2026-11-07) : capsules ? placees juste a cote des libelles et etendues aux explications des sauvegardes. Espacement augmente entre les reglages, les liens et les endpoints ; dates de suivi conservees directement a l ecran.

## 2026-11-06

- Organisations / aides IA et acces externes (2026-11-06) : explications regroupees dans des capsules ?. Lorsqu un acces API ou MCP est autorise, sa documentation et son endpoint configure apparaissent sous le selecteur. Guide de connexion MCP ajoute a la documentation publique.

- Organisations / enregistrement de la securite (2026-11-06) : un seul bouton Enregistrer conserve ensemble les preferences IA, API, MCP et sauvegardes. Suppression du bouton propre aux acces externes ; validation commune et enregistrement en une transaction, sans fausse alerte de modifications non enregistrees apres succes.

- Organisations / blocage IA (2026-11-06) : option Bloquer les fonctions IA dans Parametres > Securite, applicable meme aux membres avec abonnement personnel et aux administrateurs. Chat, resumes, reformulation, transcription et memos Telegram destines a l organisation sont controles cote serveur avant tout nouvel appel IA. Aucune nouvelle traduction IA n est declenchee depuis une organisation bloquee ; les traductions deja disponibles restent lisibles. Par defaut, IA interne autorisee et acces API/MCP bloques ; trois choix independants, configurables sans lien Patreon.

- Organisations / securite des integrations (2026-11-06) : deux reglages independants API REST et serveur MCP dans Parametres > Securite, tous deux bloques par defaut et configurables sans lien Patreon de l organisation ou de son administrateur. Le blocage s impose aussi aux membres abonnes individuellement. Controle a chaque acces et autorisation d ecriture, y compris pour les jetons existants ; nouvelles connexions et renouvellements refuses si les deux sont bloques. Le chat integre reste independant. Reglages stockes dans les parametres existants de chaque organisation, sans changement de schema SQL.

- Confidentialite / services IA (2026-11-06) : politique completee avec les fournisseurs et modeles courants des fonctions IA, de la traduction et de la transcription, lus dans les parametres de chaque instance sans exposer tokens, Product ID ou URL completes. Precision des textes et enregistrements audio transmis, des fonctions desactivees et du cas des assistants externes par API ou MCP.

- IA / transcription Infomaniak (2026-11-06) : service audio Whisper V3 ajoute aux reglages, modele whisper propose automatiquement, Product ID audio facultatif et reprise du token et du produit texte quand les deux services utilisent Infomaniak. Envoi de l audio puis suivi borne de la tache asynchrone et recuperation de son resultat pour les dictees et memos vocaux.

- Reglages serveur / sauvegarde et token Infomaniak (2026-11-06) : fermeture sans fausse alerte de perte de donnees apres sauvegarde reussie ; les modifications ulterieures restent protegees. L actualisation des modeles relit le token Infomaniak dans la configuration enregistree lorsque le champ est vide, sans le renvoyer au navigateur.

- IA / Product ID Infomaniak (2026-11-06) : champ numerique editable pour definir le produit AI Services commun aux modeles de la connexion. L actualisation utilise directement ce produit sans imposer l acces a la liste des produits du compte ; detection et suggestions facultatives si le champ reste vide.

- IA / chargement Infomaniak (2026-11-06) : bouton Actualiser place directement sous le token, utilisable avant toute sauvegarde, avec consigne visible et etat de chargement. Erreurs distinctes pour token refuse, droits insuffisants, delai depasse ou reponse invalide ; expiration du deverrouillage signalee sans effacer le token saisi et validation de sauvegarde sans doublon. Prefixe Bearer accepte, controle du format explicite et token normalise a l enregistrement.

- IA / Infomaniak (2026-11-06) : fournisseur dedie dans les reglages du serveur, chargement des produits accessibles par token et choix des modeles principal et de traduction dans des listes. Produit unique choisi automatiquement, URL construite et choix conserves ; decouverte reservee aux administrateurs avec validation du token et des selections, sans exposer la cle enregistree.

- Visioconférence / libellé du lobby Jitsi (2026-11-06) : l’action de retour à la demande d’admission indique « Je n’ai pas de mot de passe, je vais simplement attendre… », traduit dans les huit langues OMO et leurs variantes Jitsi, pour éviter de laisser croire qu’aucun mot de passe n’est défini dans la salle. Traductions natives conservées dans l’image du frontal local et du VPS.

- Visioconférence / entrée des invités (2026-11-06) : un bouton ouvre la réunion sans demander le nom dans OMO ; le nom est saisi directement dans Jitsi. L’identité des comptes OMO connectés reste préremplie.

- Visioconférence / mot de passe Jitsi (2026-11-06) : mot de passe facultatif dans les réglages d’une salle pour contourner le lobby via le champ natif Jitsi, même sans animateur présent. Bouton de saisie masqué sans mot de passe défini. Mot de passe chiffré, jamais réaffiché, conservé si le champ reste vide et supprimable explicitement ; aucun formulaire de mot de passe extérieur et aucun changement des autres droits. Les mots de passe du premier prototype doivent être redéfinis une fois après migration.

- Formulaires / sélecteurs de relations (2026-11-06) : libellés des options échappés dans adminEdit pour afficher les caractères spéciaux comme du texte, notamment les noms d’organisations proposés dans les réglages des salles.

- Visioconférence / réglages des salles (2026-11-06) : édition du nom et association facultative à une organisation sans changer le lien d’invitation. Options distinctes pour les membres actifs de l’organisation (ou tous les comptes OMO sans organisation) et les invités : micro/caméra coupés au démarrage, caméra bloquée, partage d’écran libre ou sur autorisation individuelle et salle d’attente facultative. Propriétaire toujours animateur. Réglages signés et versionnés côté Jitsi ; caméra bloquée dès la préparation et le lobby, avec contrôle à l’entrée, sans bloquer le microphone.

- PV / verification des autres propositions (2026-11-06) : tests de conservation du contenu propose a la reouverture pour les projets, taches recurrentes, indicateurs, roles, cercles et groupes, en creation et modification. Verification des champs volontairement vides dans les propositions de structure.

- PV / edition des propositions de regle (2026-11-06) : la reouverture charge le contenu enregistre de la proposition, sans le remplacer par la regle actuelle. Les nouvelles propositions de modification restent initialisees avec la regle existante.

- Visioconférence / activation sur le VPS (2026-11-06) : passerelle JWT OMO2 activée après publication sur bêta, avec identité et rôle signés, invités en salle d’attente et accueil meet.opengov.tools renvoyé vers beta.opengov.tools/visio/. Sauvegarde de la configuration précédente et commande de gestion conservant le profil OMO ; droits et audio/vidéo à trois participants simulés vérifiés sur le serveur public.

- Scrutins / tests des resumes de gouvernance (2026-11-06) : attentes des tests alignees sur le message francais avec accents. La generation du resume compact et la conservation du texte complet restent inchangees.

- Notifications / connexion personnelle (2026-11-06) : reglages communs aux organisations pour les connexions sur un nouvel appareil ou un navigateur deja identifie, avec choix des canaux OMO, e-mail, navigateur et Telegram si disponibles. Reconnaissance du navigateur pendant un an, conservee apres deconnexion ; restauration automatique par "se souvenir de moi" silencieuse. Migration des empreintes de reconnaissance, sans pouvoir d'authentification.

- Scrutins / ordre des dates (2026-11-06) : en consultation et en vote, les propositions sont affichees par date et heure de debut si le champ date est actif et l'ordre aleatoire desactive. Les propositions sans date viennent a la fin ; l'ordre d'edition et le classement des resultats sont conserves.

- Decisions / journal des e-mails (2026-11-06) : les prochains envois depuis un scrutin apparaissent dans le bouton mail de la topbar, avec le texte personnalise, les destinataires et le resultat individuel. Les liens personnels ajoutes aux messages ne sont pas archives ; conservation et acces prives identiques aux invitations PV, sans reprise des anciens envois.

- Visioconférence / Docker local (2026-11-06) : Jitsi intégré au démarrage Docker sur meet.localtest.me avec HTTPS et WebSockets via Apache. Configuration locale automatique, détection IPv4 pour les médias et clés privées distinctes de la production ; réglages dans la configuration générale du serveur, rubrique Visioconférence Jitsi. Protection de formulaire partagée réutilisée. Création de salles, identités, droits et lobby testés depuis /visio/ avec audio/vidéo réellement reçus à trois participants simulés, sans publication d’OMO2.

- Visioconférence / passerelle OMO2 (2026-11-06) : page /visio/ pour créer une salle avec son identité OMO, lien participant sans jeton et rôle animateur réservé au créateur. Invités en salle d’attente, paramètres Jitsi au niveau serveur, migration des salles et profil JWT séparé à activer sur le VPS après publication OMO2. Accès Jitsi provisoire conservé pendant la préparation.

## 2026-11-05

- Documents / creation dans une organisation minimale (2026-11-05) : correction de la portee d edition par defaut lorsqu il n existe qu un holon organisation, avec repli sur le proprietaire et conservation des portees cercle et role lorsqu elles sont disponibles. Erreur serveur precise affichee a l enregistrement ; le glisser-deplacer indique le stockage manquant au lieu d un refus de droits.

- Accueil OMO2 / technologies et remerciements (2026-11-05) : nouvelle page publique accessible en popup depuis le footer, avec illustrations carrees locales, liens officiels et code source. Presentation du role des applications collaboratives, bibliotheques, services connectes et outils d hebergement ; inventaire detaille des dependances PHP et de leurs licences depuis composer.lock.

- Visioconference / installation Jitsi VPS (2026-11-05) : installation Docker officielle epinglee, configuration separee des autres services et HTTPS actif sur meet.opengov.tools via Caddy. Compte organisateur, invites et salle d attente disponibles sans integration OMO2 a cette etape ; secrets prives et limites memoire pour le VPS partage. Port UDP 10000 et appel a trois participants simules verifies : audio/video recus et decodes, droits moderateur/participant et admission depuis la salle d attente controles dans Chromium.

- Navigation / logo de l organisation (2026-11-05) : retour a /omo/ sur le meme hote pour les URL personnalisees, sans renvoi au catalogue. Detection de la racine partagee avec le routage et basee sur COOKIE_ROOT_HOST du .env, avec conservation des racines beta, dev et deploy.

- Organisations / identifiant URL et domaine (2026-11-05) : modification reservee a l abonnement Patreon actif de l organisation, selon la verification deja utilisee pour ses fonctions IA, au lieu du soutien personnel de la personne qui edite. Verrouillage actualise apres connexion, synchronisation ou deconnexion ; controle identique a l enregistrement et valeurs existantes conservees sans abonnement.

- Journal des nouveautes (2026-11-05) : regroupement des entrees sous des sous-titres par date, de la plus recente a la plus ancienne, avec conservation des dates et du contenu.

- Accueil OMO2 / galerie des soutiens (2026-11-05) : lien dans le footer ouvrant les organisations abonnees a Patreon des 40 euros en cartes, puis les soutiens individuels en portraits ronds. Listes melangees jusqu a 10 entrees, puis regroupees separement par palier Patreon ; abonnements inactifs ou deconnectes exclus. Rubriques masquees lorsqu elles ne contiennent aucun soutien. Popup partagee avec les graphiques de la carte publique.

## 2026-11-04

- Journal des nouveautes (2026-11-04) : dates manquantes completees depuis l historique GitHub, avec conservation des dates explicites et des sections historiques. Contenu et ordre des entrees conserves.

- Decisions / chargements repetes (2026-11-04) : restauration des filtres limitee aux perimetres disponibles dans l espace courant et demande explicite du perimetre Local, pour eviter les boucles de rechargement lorsque les preferences du navigateur different de la vue renvoyee par le serveur.

- Organisations / informations publiques depuis un modele (2026-11-04) : description et URL laissees vides dans le formulaire et lors de la creation, pour renseigner les informations propres a la nouvelle organisation sur la carte. Les valeurs saisies manuellement sont conservees.

- Carte publique / radar de maturite (2026-11-04) : retrait de l avertissement rouge sur la couronne 5 dans la popup publique afin de ne pas orienter les personnes avant leur participation au questionnaire.

- Carte publique / superposition (2026-11-04) : couches, points et commandes Leaflet confines au panneau de la carte pour que l entete et le menu restent visibles et cliquables au defilement, y compris sur mobile.

- Accueil OMO2 / carte des organisations (2026-11-04) : retrait du titre et de la description repetes au-dessus de la carte. La carte occupe toute la largeur du panneau, sous le titre Des collectifs en action deja present.

- Carte publique / participation a la maturite (2026-11-04) : nombre de membres distincts ayant termine une evaluation et pourcentage des membres actifs affiches sous le radar, avant l avertissement sur la couronne 5. Calcul de participation existant reutilise, sans compter plusieurs fois une personne ; pourcentage omis en l absence de membres.

- Synchronisation / notifications des versions (2026-11-04) : notification uniquement lorsqu un texte de presentation a ete prepare dans le merge ou la pull request. Les mises a jour avec seulement le journal technique conservent leur news sans notifier les utilisateurs ; une reprise ne cree pas de notification tardive.

- Organisations / creation depuis un modele (2026-11-04) : logo, banniere et icones des holons laisses vides pour eviter de partager les fichiers du modele. Le formulaire permet toujours de choisir de nouvelles images ; les imports d archives conservent leurs images.

- Carte publique / presentation (2026-11-04) : texte de description des organisations plus petit dans les bulles. Fond blanc pour la popup du radar, y compris son entete et le contenu du graphique.

- Carte publique / regroupement des organisations (2026-11-04) : points proches regroupes dans un cercle indiquant leur nombre. Clic pour zoomer sur la zone ; les organisations au meme emplacement peuvent se deployer pour rester accessibles individuellement. Comportement partage par index.php et index2.php, avec les bulles existantes.

- Carte publique / fermeture de la popup (2026-11-04) : bouton rond avec croix utilisant le composant et les styles partages des popups OMO, avec libelle accessible et infobulle Fermer.

- Carte publique / maturite organisationnelle (2026-11-04) : titre Maturite organisationnelle et moyennes Etat actuel vers Ambition dans les bulles des organisations ayant des evaluations terminees. Valeurs sans /5 pour ne pas presenter le niveau 5 comme un objectif. Clic sur les notes pour ouvrir le radar collectif et sa legende dans une popup, avec le calcul et le graphique existants du questionnaire ; brouillons exclus, aucune note affichee sans resultat complet. Vue compacte avec legende Aujourd hui / Demain a droite du titre, sans phrase explicative et radar reduit pour tenir dans la popup sur ordinateur.

- Survey / notifications des invitations (2026-11-04) : messages de succes et d erreur affiches dans la couche de la popup, au-dessus du fond floute, en conservant leur position en haut de l ecran et leur fermeture automatique.

- Carte publique / organisations (2026-11-04) : bulles enrichies avec une description limitee a 240 caracteres, suivie de ... si tronquee, et l URL du site lorsqu elle est renseignee. Lien ouvert dans un nouvel onglet ; affichage partage par index.php et index2.php.

- Accueil OMO2 / organisations (2026-11-04) : defilement limite aux organisations actives ces 30 derniers jours selon le calcul d activite existant. Bouton Voir la carte pour afficher leur repartition geographique lorsqu une localisation est renseignee ; carte et styles partages avec index.php. Bouton bleu compact centre sous le defilement des logos, avec une hauteur et un padding vertical reduits.

- OMO / popup des tensions (2026-11-04) : entete compacte et onglets pour creer une tension ou consulter Mes tensions, limite aux tensions personnelles dans l organisation courante, y compris en mode administrateur. Progression d enregistrement dans le bouton, liste actualisee apres sauvegarde et suppression depuis le menu de chaque ligne ; les liens des PV sont conserves.

## 2026-11-03

- Synchronisation / textes des merges (2026-11-03) : lecture des presentations preparees dans le message du commit de merge, meme avec un titre personnalise sans numero de pull request ou une description GitHub vide. Reprise du texte local pour les news anciennes ne contenant que le journal, sans modifier les notifications ; les simples titres automatiques restent exclus.

- Tutoriels / français et traductions (2026-11-03) : relecture des catalogues publics et OMO, des parcours, missions, devoirs, quiz, formulaires et réglages vidéo. Accents, apostrophes, ponctuation et pluriels corrigés ; boutons anglais et messages non traduisibles raccordés aux traductions partagées. Langue conservée dans la navigation et les appels des tutoriels ; suppression du double chargement du script partagé sur les pages publiques.

- PV / synchronisation en arriere-plan (2026-11-03) : suspension des verifications serveur lorsque l onglet est masque, la fenetre perd le focus ou le PV est replie dans OMO. Verification immediate au retour, sans perdre les modifications locales ni multiplier les appels lors des evenements de reprise.

- Tutoriels / titre du catalogue (2026-11-03) : suppression de l entete en double dans le catalogue integre. Le nom de l organisation figure dans le titre du drawer OMO, sous la forme Tutoriels suivi du nom ; le grand titre centre du catalogue est conserve.

- Tutoriels / retour au pack (2026-11-03) : un parcours ouvert depuis un pack affiche Retour au catalogue puis Retour au pack, sans soulignement sur les deux liens. Le lien conserve le contexte public ou organisation et le mode integre ; il apparait uniquement pour un pack lie au parcours et accessible.

- Tutoriels / icones des missions (2026-11-03) : indicateurs video, devoirs et quiz alignes a gauche du pied des cartes de missions disponibles, terminees et verrouillees, avec le bouton a droite. Sur les parcours et les packs, icones blanches en bas a gauche de l image, avec un bandeau compact si aucune image n est definie.

- Tutoriels / contenu des parcours (2026-11-03) : icones video, devoirs et quiz a cote du bouton Ouvrir dans les catalogues et les packs. Noir si le contenu est present, gris tres clair sinon, avec une infobulle descriptive. Les packs regroupent le contenu de leurs parcours.

- Tutoriels / retour au catalogue (2026-11-03) : lien Retour au catalogue au-dessus du titre du parcours, sur les pages publiques et dans les iframes. Le contexte public ou organisation, le mode integre et les prerequis termines sont conserves ; le lien est masque en l absence de catalogue accessible.

- Tutoriels / notifications en iframe (2026-11-03) : chargement des notifications partagees dans le document du tutoriel, meme sans topbar. Les mauvaises reponses et les erreurs du quiz s affichent au-dessus du panneau, avec fermeture automatique et sans dependance a la page parente.

- Tutoriels / confirmation de lecture (2026-11-03) : le bouton Marquer comme lu est active une fois le bas du contenu de la mission atteint. Les contenus entierement visibles restent validables directement ; le chargement tardif des images et les devoirs requis sont pris en compte.

- Tutoriels / complements pedagogiques (2026-11-03) : apres une bonne reponse au quiz, affichage de Bien joue et du champ reponse si renseigne. Bouton Suivant pour continuer ou Fermer pour terminer et memoriser la mission apres lecture de la derniere explication.

- Synchronisation / presentation des versions (2026-11-03) : texte Markdown prepare dans la pull request affiche en priorite et conserve sans reecriture, avec le journal dans un accordeon discret ferme par defaut. Sans presentation preparee, affichage direct du journal ; les titres et messages techniques des merges ne sont plus presentes. Presentation et journal conserves separement dans les news.

- Tutoriels / quiz publics (2026-11-03) : validation des reponses sans connexion avec conservation du contexte public, controle du lien entre parcours, mission et question, et progression finale memorisee sur cet appareil. Les erreurs de verification permettent de reessayer sans perdre la reponse selectionnee.

- Tutoriels / prerequis de mission (2026-11-03) : ajout et retrait d un prerequis avec mise a jour du seul bloc concerne ; les champs non enregistres, les editeurs HTML et les autres blocs du formulaire restent conserves.

- Tutoriels / options video (2026-11-03) : nouvelle carte Tutoriels dans les parametres d organisation. Lecteur natif par defaut ; layout Vimeo personnalise activable avec masque configurable et commandes aux couleurs de l organisation. Reglages du proprietaire pour les liens publics et retour au lecteur natif si les commandes personnalisees ne sont pas disponibles.

- Synchronisation / affichage des news (2026-11-03) : suppression des modifications et titres repetes entre journal, descriptions GitHub et commits, y compris dans les news deja enregistrees. Retablissement des puces des entrees de journal copiees dans les descriptions et titre de news conserve uniquement dans l entete de la popup.

- Tutoriels publics (2026-11-03) : styles des missions isoles du reste de la page, entete compacte aux couleurs de l organisation proprietaire et pourcentage visible a cote de la barre de progression. Pour les visiteurs deconnectes, logo et nom de l organisation proprietaire dans la topbar, y compris sur mobile.

- Synchronisation / nouveautes (2026-11-03) : capsule ? pour consulter les descriptions des pull requests GitHub, les ajouts du journal des nouveautes et les messages Git des modifications a installer. Apres installation et migrations reussies, publication automatique d une news et notification personnelle pour chaque compte actif reel ; ouverture en popup et protection contre les doublons lors des reprises, y compris au premier deploiement.

## 2026-11-02

- Profils / presentations (2026-11-02) : presentations generales et propres aux organisations en HTML simple, avec Summernote via adminEdit et affichage mis en forme dans les fiches membres. Les anciens textes conservent leurs retours a la ligne ; contenu HTML nettoye et notes CardDAV conservees en texte lisible.

- Import / jeu de role (2026-11-02) : membres importes comme personnages actifs et distincts des comptes reels, avec adresses affichees suffixees par .invalid, sans invitation ni connexion directe. Les e-mails des personnages sont rediriges vers les administrateurs reels de leur organisation, y compris dans les traitements differes. Les statuts admin du fichier sont ignores et la personne qui importe devient administrateur, meme si elle ne figure pas dans le fichier.

- Import / images des organisations (2026-11-02) : conservation des images lorsque img ou img/upload pointe vers un dossier partage hors de la racine du site. Les URL publiques sont preservees a l import et les images restent exportables ; les chemins sortant du stockage autorise sont refuses.

- Tensions / choix des holons (2026-11-02) : correction du filtre et du controle d enregistrement pour les holons dont l organisation est deduite de la racine via IDholon_org. Ces espaces sont proposes selon les memes droits que les holons portant directement IDorganization.

- Tensions / droits de creation (2026-11-02) : droit contextuel CAN_CREATE_TENSION configurable dans les editeurs de holons et de modeles, avec profils, portees et heritage existants. Sans attribution dans l organisation, creation ouverte a tous les membres dans tous les espaces ; des la premiere attribution, seules les portees accordees s appliquent. Espaces proposes selon les droits et controle a l enregistrement, y compris pour une tension rattachee a toute l organisation.

- Topbar / tensions (2026-11-02) : bouton de declaration reactive pour les utilisateurs connectes dans une organisation active, avec le formulaire et l enregistrement existants.

- Tableau de bord / texte HTML (2026-11-02) : nouveau module autonome, configurable comme le module video, pour afficher un encart de texte mis en forme. Editeur HTML partage, nettoyage du contenu et enregistrement avec les vues personnelles ou par defaut existantes.

## 2026-10-31

- Survey / reglages video (2026-10-31) : volume initial a 80 % et sous-titres desactives a chaque ouverture du drawer via le SDK Vimeo. Chargement asynchrone et liberation du lecteur a la fermeture ; reglages ensuite modifiables par le visiteur.

- Survey / presentation des principes (2026-10-31) : video Vimeo dans le drawer En savoir plus, a droite du texte sur ordinateur et avant le texte sur telephone. Les dix principes disposent chacun de leur video specifique, configurable dans survey/manifest.php ; lecture arretee a la fermeture.

- Accueil / survey (2026-10-31) : le lien du test de maturite organisationnelle utilise /survey/ sur le serveur courant au lieu du domaine local de developpement.

- Calendrier / rendez-vous et CalDAV (2026-10-31) : correction de la plage demandee par /meeting/ en fin de mois ; les jours passes ne bloquent plus l affichage le 31 lorsque le cache couvre trente jours, avec conservation des temps personnels. Limite de decouverte CalDAV ramenee de quinze a dix minutes. Tests HTTP des imports, dates deplacees, disponibilites, cache, ecritures et refus 429 ; les transferts REPORT continuent pendant la limitation de decouverte.

## 2026-10-30

- PV / synchronisation et reponses des actions (2026-10-30) : reutilisation des lectures de hierarchie et de droits pendant le polling et la construction des reponses apres sauvegarde. Traductions chargees a la demande et session liberee avant les reponses completes. Sur un PV local de cinq points, synchronisation complete de 1 338 a 213 requetes, mediane HTTP de 1 339 a 185 ms ; JSON identique. Tests HTTPS des sauvegardes, verrous, liens publics, droits et revisions passes sous PHP 8.5.

- Performance / pages courantes (2026-10-30) : lectures groupees des recurrences, invitations et temps personnels du calendrier, reutilisation des documents deja charges et hydratation directe des enfants des holons. Diagnostic SQL formate uniquement pour les requetes journalisees. En local, calendrier de 370 a 129 requetes et mediane de 294 a 164 ms ; scrutins de 142 a 78 requetes. Contenu, droits, sauvegardes et invalidation des caches verifies sous PHP 8.5 ; rapport global dans docs/performance/.

## 2026-10-29

- OMO / traductions (2026-10-29) : correction du français dans les écrans, les notifications et les formulaires ; raccordement des libellés et messages d’API manquants, des choix adminEdit et des outils JavaScript. Catalogues partagés, variables et pluriels traduisibles, langue des dates, de l’éditeur HTML et de la page hors ligne adaptée. Grands catalogues traduits par lots pour éviter les réponses tronquées. Contrôles sur la conservation des valeurs techniques et l’échappement HTML.

- MCP / API / valeurs (2026-10-29) : catalogue de l organisation et filtre par holon (valeurs locales et heritees), lecture du principe actuel, navigation vers les regles associees et lecture de la valeur incarnee par une regle. Proprietes des holons resolues depuis les valeurs en base ; pagination, droits et isolation des organisations communs aux deux transports. Routes et schemas OpenAPI mis a jour ; tests HTTP REST/MCP, contrats et lectures existantes verifies.

- Holons / principes des valeurs (2026-10-29) : retrait de generic-form-stack du conteneur du principe ; paragraphes en flux normal avec une demi-ligne d espacement.

- Connexion / renvoi de code (2026-10-29) : bouton desactive pendant 60 secondes apres chaque envoi, avec decompte visible et reprise du temps restant apres rechargement de la page.

- Holons / presentation des regles associees (2026-10-29) : compteur integre sous forme de capsule arrondie compacte (padding reduit, hauteur 26 px) avec survol discret, masque en l absence de regles ; marges uniformes et espacement resserre des cartes dans la popup.

- Holons / regles associees aux valeurs (2026-10-29) : listes sans puces, compteur de regles dans le principe et popup reutilisant les cartes du reglement, avec regle puis intention depliables. Champs des editeurs de regles ordonnes regle, intention, valeur incarnee. Acces et compteurs verifies par HTTP, affichage teste sur ordinateur et mobile.

- Holons / valeurs (2026-10-29) : nouveau type de liste Valeur, avec titre et principe HTML dans un objet de base de donnees dedie. Creation dans les holons et modeles, principe depliable dans la structure, et lien facultatif entre une regle et une valeur affiche dans son intention. Propositions de regles et droits existants pris en compte ; sauvegardes annulees en cas d erreur. Tests PHP 8.5 et JavaScript.

## 2026-10-28

- Calendrier / horaires de l organisation (2026-10-28) : rubrique Calendrier dans les parametres Admin pour definir le debut et la fin de journee par defaut (09:00-17:00 initialement). Utilises pour les disponibilites individuelles, communes et via MCP en absence d horaires personnels actifs ; niveau de disponibilite calcule sur cette plage. Jours personnels, pauses et agendas existants conserves.

- OMO / mini-carte de navigation (2026-10-28) : clic sur le fond gris pour revenir a la racine de l organisation, avec curseur et libelle de survol adaptes. Selection des cercles conservee.

- Scrutins / suivi de participation (2026-10-28) : pastille pres du statut en vues compacte et detaillee, jaune en elaboration et rouge lorsqu une reponse reste attendue en evaluation. Pastille verte fixe apres envoi de toutes les reponses ; invitations actives et groupes de scrutin pris en compte. LeftBar inchangee.

- Migration OMO1 / droits (2026-10-28) : export du projet adjacent DevOMO aligne sur les templates de l organisation Docker 2384 (Demarche Z), avec les correspondances pilotage/Premier lien, representation/Second lien et Memoire/Secretaire. Conservation des droits collectifs, des portees et des autorites etendues ; aucune modification de l organisation de reference.

- PV / e-mails en revision (2026-10-28) : action Envoyer un e-mail aux participants disponible pendant la reunion et en revision, avec choix des destinataires et message personnalisable. Objet et texte proposes adaptes a la relecture ; acces conserve pour les gestionnaires autorises, sans rouvrir la modification des invites. Controle de l historique aligne sur ces droits pour permettre l enregistrement avant envoi ; test reel en base en preparation, reunion et revision.

## 2026-10-27

- Reunions / invites et presence (2026-10-27) : collage d adresses au format Prenom Nom <adresse@exemple.ch>, seules ou en liste. Noms conserves dans les invitations et a la reouverture du formulaire, puis affiches dans la liste de presence des reunions et des PV ; adresses seules toujours acceptees et doublons regroupes par e-mail. Placeholder avec exemples des deux formats acceptes.

- PV / prolongation et horaires (2026-10-27) : le bouton + reste utilisable en preparation et en reunion, meme apres la fin prevue d une reunion recurrente. Le passage en relecture ou la cloture verrouille les horaires dans le PV et le calendrier, avec controle a la sauvegarde. Tests des prolongations, des dates synchronisees et des refus apres cloture.

## 2026-10-23

- Tableaux blancs / publication VPS (2026-10-23) : SpaceDeck sous Node 24 publie sur board.opengov.tools, avec les correctifs des outils et de sauvegarde. Configuration OMO et volumes existants conserves ; sauvegarde coherente, validation d une copie restauree et comparaison de tous les enregistrements. Douze tests executes sur le VPS et controles publics HTTPS/WebSocket reussis. Modele Compose et consignes de maintenance ajoutes.

- Tableaux blancs / outils de creation (2026-10-23) : correction des identifiants techniques traduits par erreur dans les classes et les bibliotheques de selection de texte. Retablissement des outils de creation et des etats actifs, avec tests de regression et verification dans Chromium ; droits de lecture seule conserves. Correction du suivi des sauvegardes simultanees pour vider correctement la file des changements enregistres.

- Tableaux blancs / connexion locale (2026-10-23) : controle d acces SpaceDeck dirige vers l API Documents plutot que l ancien endpoint sous /test/, bloque par Apache. Exemple de configuration et documentation corriges ; test de la liaison HTTP reelle avec OMO, des droits et de l identite sans rouvrir le repertoire de test. Instance locale habituelle reconstruite sous Node 24 apres sauvegarde des tableaux et medias ; VPS inchange.

- Tableaux blancs / adaptation locale Node 24 (2026-10-23) : image Docker actualisee, Sequelize 6 et pilote SQLite Microsoft, dependances serveur modernisees et compilation Sass retablie. Tests HTTP/WebSocket sur une base de l ancienne image Node 14, droits, identite, images et persistance ; diffusion des mises a jour limitee au tableau autorise. Apercu local isole et guide de migration, sans deploiement sur le VPS.

## 2026-10-22

- Indicateurs / selection par le cron (2026-10-22) : le filtre PHP detecte les cellules marquees synchronisees sans mesure correspondante. Elles sont relues et une mesure datee est enregistree sans attendre le mois suivant, independamment de la migration de reprise. Les imports de tableaux conservent leur frequence habituelle.

- Indicateurs / reprise des anciennes cellules (2026-10-22) : migration des synchronisations marquees reussies sans mesure correspondante par l ancien filtre des valeurs identiques. Ces cellules sont relues au prochain passage du cron, avec une nouvelle mesure a la date de lecture ; les imports de tableaux et les synchronisations disposant deja d une mesure sont conserves.

## 2026-10-21

- Indicateurs / mesures des cellules (2026-10-21) : chaque synchronisation d une cellule de tableur ou EtherCalc enregistre une nouvelle mesure datee, meme si la valeur est identique a la precedente. Les echeances automatiques alimentent ainsi l historique et evitent un retard artificiel lorsque la valeur reste stable.

## 2026-10-20

- PV / annulation des projets (2026-10-20) : le bouton Annuler ferme le formulaire apres confirmation de la perte des modifications, comme la croix. Un refus conserve le formulaire ; une popup precedente est restauree si elle existe.

- PV / proposer un projet (2026-10-20) : action Proposer distincte de Creer, avec destinations filtrees uniquement par la portee collective de CAN_PROPOSE_PROJECT. Meme formulaire, bouton Proposer, puis projet en attente d acceptation dans l espace destinataire apres validation collective. Le choix de l espace passe en premiere position sur la ligne des dates. Separation des deux actions egalement dans les scrutins utilisant les memes propositions differees.

- Documents / fiches des dossiers (2026-10-20) : en vue fiches, les dossiers gardent une hauteur compacte avec le meme contour que les documents. Descriptif tronque sur une ligne lorsque le dossier est replie, puis affiche integralement a son ouverture, sans deplier celui des sous-dossiers fermes.

- Tests / fond de l editeur de holons (2026-10-20) : controle des propositions adapte a la regle de surface commune a tous les editeurs de holons. Verification de la couleur dans cette regle precise, au lieu d exiger l ancien selecteur reserve au mode proposition.

- PV / espace des creations proposees (2026-10-20) : choix de l espace directement dans les formulaires de creation de projets, indicateurs et taches recurrentes, avec le champ non editable et le bouton de selection partage. Destinations limitees aux droits collectifs du holon du PV, conservees a la reouverture et controlees a nouveau lors de l enregistrement ; espace choisi respecte a la validation.

- PV / droits collectifs des onglets (2026-10-20) : conservation du contexte de reunion lors des changements de vue, de l ouverture des formulaires de projets et d indicateurs, et de la navigation des taches recurrentes. Le kanban conserve les droits collectifs de l editeur pour changer le statut et deplacer les projets dans les espaces autorises, y compris apres actualisation.

- Trucs et astuces / reprise le lendemain (2026-10-20) : actualisation des donnees expirees lorsqu un onglet reste ouvert apres minuit, avant tout nouvel affichage. Memorisation locale de l astuce vue pour eviter les reouvertures en boucle si le cookie expire ou ne peut pas etre enregistre.

- Calendrier / resume des documents lies (2026-10-20) : resume automatique avec nom de l evenement, date et heure, et mention Compte rendu pour les PV. Heure omise pour les evenements sur toute la journee ; descriptions renseignees conservees. Migration ciblee pour retirer l antislash parasite et enrichir les anciens resumes automatiques lorsque l evenement existe toujours.

- Documents / descriptif compact (2026-10-20) : debut du descriptif affiche en texte normal apres le titre en gras et un tiret long, sur une seule ligne tronquee avec points de suspension. Texte complet conserve au survol ; aucun separateur ajoute sans descriptif.

- Documents / selection multiple (2026-10-20) : case toujours affichee pour aligner les elements, grisee si aucune action groupee n est autorisee. Ctrl/Cmd + clic bascule la selection sans ouvrir le document ; Maj + clic ajoute la plage visible depuis le dernier element clique, en ignorant les cases desactivees et le contenu des dossiers replies. Actions groupees proposees selon les droits de toute la selection.

- Documents / presentation ordinateur (2026-10-20) : lignes compactes limitees a un titre et une ligne de contexte, avec titre complet au survol. Fiches organisees par titre, contexte, description puis metadonnees ; dossiers presentes avec le meme rendu compact dans les deux modes.

- Documents / menu mobile (2026-10-20) : le bouton Nouveau reste un bouton complet dans le menu d actions, sans ancien positionnement en petit bouton +. Le choix d un modele garde le menu parent ouvert et se ferme avec Echap. Le menu Plein ecran ne reutilise plus les sous-menus de creation, dont le selecteur de modeles.

- Documents / affichage mobile (2026-10-20) : fiches avec titre et description sur toute la largeur, icone et selection regroupees avec les metadonnees. Mode compact avec tags et date sur une meme ligne, menu en haut et retraits des dossiers reduits.

## 2026-10-19

- Patreon / popup de soutien (2026-10-19) : la popup Soutenir le projet ne s affiche plus lorsque l organisation courante est connectee a Patreon, meme sans connexion Patreon personnelle.

- Import / fin de traitement (2026-10-19) : apres une reussite, y compris avec avertissements, la fenetre quitte l attente et le formulaire est marque comme enregistre. Un ecran de fin conserve les avertissements avec les actions Ouvrir l organisation et Fermer, sans confirmation de perte de donnees ni redirection automatique. Un espacement separe le bloc d information des boutons.

- Import OMO1 / espaces archives et documents (2026-10-19) : restauration des roles et cercles archives fournis par DevOMO, avec leurs contenus et les metadonnees de restauration. Les documents lies a un projet conservent leurs portees depuis leur espace d origine. Les documents et PV dont l espace est absent du fichier restent dans l archive sans etre importes, avec un seul avertissement recapitulatif. Les regles peuvent retrouver leur espace depuis le domaine exporte lorsque leur reference directe manque.

- Import OMO1 / proposant des projets (2026-10-19) : conservation du proposant historique des projets et des taches meme si son adhesion est en attente, sans activer son acces. Un proposant absent ou non importe reste vide, y compris pour une proposition en attente. Les suivis sont restaures depuis le fichier sans abonnement automatique ; les creations ordinaires gardent leur validation de membre actif.

- FAQ / lien hors organisation (2026-10-19) : un super administrateur peut ouvrir et traiter une demande depuis son lien FAQ sans etre membre de l organisation ni activer son mode admin. La page Acces interdit reste en arriere-plan ; seule la demande autorisee est chargee. Apres la reponse, une confirmation permet de fermer la popup sans charger la FAQ ou les donnees de l organisation.

- Notifications / date (2026-10-19) : date et heure de creation affichees en petit en bas a droite de chaque notification du menu, selon le format regional et le fuseau horaire du navigateur de l utilisateur.

- FAQ / classement des reponses (2026-10-19) : Attachement et Application sur une premiere ligne, Organisation et Espace sur la suivante. Le choix d attachement est libelle Organisation. La racine de l organisation est presentee comme Toute l'organisation dans les demandes, avec possibilite d enregistrer la FAQ pour toute l organisation sans choisir d espace particulier.

- FAQ / confirmation d envoi (2026-10-19) : apres envoi d une question a un administrateur, le formulaire est remplace par la question et sa description en lecture seule, avec une confirmation persistante dans la popup. Le formulaire est marque comme enregistre pour fermer la popup sans avertissement de perte de donnees.

- FAQ / affichage des reponses (2026-10-19) : les informations de la demande d origine (auteur, e-mail et description du probleme) sont masquees apres traitement, y compris dans l edition de la FAQ. Elles restent visibles pour traiter une demande en attente.

- FAQ / reponses aux demandes (2026-10-19) : traitement accessible aux administrateurs d organisation et super administrateurs sans activer leur mode admin. Reponse detaillee avec l editeur HTML partage et mise en forme conservee dans l e-mail. Bouton Repondre pour un envoi prive ; case Enregistrer dans la FAQ pour choisir une destination autorisee (generique, organisation, espace et application) et Repondre et enregistrer. En cas d echec de l e-mail, la demande reste en attente sans publication.

- FAQ / recherche IA (2026-10-19) : recherche dans les FAQ publiees et accessibles du contexte choisi, puis dans NOUVEAUTES.md si aucune reponse n est trouvee. Reponse accompagnee des liens vers les FAQ utilisees ou d une reference non cliquable au journal. Envoi aux administrateurs uniquement sans reponse, sans acces IA, ou sur demande avec le bouton Envoyer a un administrateur.

- Documents / visibilite et PAD (2026-10-19) : lecture des PAD prives dans une vue OMO actualisee toutes les 10 secondes, sans session d edition accordee aux lecteurs. Edition collaborative conservee pour les personnes autorisees. Controles harmonises entre ouverture, listes et liens des evenements pour les documents archives et les dossiers parents inaccessibles. Tests de regression en base, HTTP avec Etherpad et JavaScript, dont le renommage avec accents simples et combines, sans modification des droits ni de l identifiant du PAD.

## 2026-10-17

- Securite / historique Git (2026-10-17) : retrait des anciennes cles OpenRouter et Afforai de l historique des neuf branches publiques, en conservant les fichiers applicatifs courants de Beta.

- Securite / FAQ (2026-10-17) : attribution explicite et controles distincts CAN_CREATE_FAQ, CAN_EDIT_FAQ et CAN_DELETE_FAQ cote serveur, y compris pour les parcours et les changements d emplacement. Contournement administrateur limite au mode admin actif ; creation, modification et suppression reservees a POST avec protection CSRF commune. Champs des formulaires limites au contenu editable ; metadonnees des demandes et scores proteges.

- Securite / migration OMO1 (2026-10-17) : suppression de l ancien exporteur MySQL devenu inutile dans OMO2 et de sa reecriture /omo1_export.php. Documentation actualisee ; import des fichiers JSON et ZIP conserve.

## 2026-10-16

- Accueil OMO2 / footer (2026-10-16) : ajout du lien API Developpeur vers la page publique de presentation et de documentation de l API (/developer/).

- PV / relecture et cloture (2026-10-16) : delai de relecture configurable dans les parametres Documents de chaque organisation, 5 jours par defaut. Date de passage conservee et cloture automatique par le cron ; fin de reunion utilisee pour les anciennes relectures sans date. Notifications aux presents lors de la relecture, puis a tous les invites lors de la cloture manuelle ou automatique, avec deux reglages de canaux distincts. Invites par email inclus, notifications mises en file avec reprise et protection des formulaires ouverts avant la cloture. Migration SQL et tests PHP 8.5 inclus.

- PV / timer en relecture (2026-10-16) : timer et poignee de redimensionnement masques des l ouverture et au passage en relecture ; espace libere pour la navigation des points.

- Propositions et historiques / comparaison compacte (2026-10-16) : colonne d absence reduite a un quart lors des creations et suppressions, proprietes separees par des lignes horizontales, valeurs courtes sur la ligne du libelle et espacement reduit pour les contenus longs. Rendu partage entre PV, decisions et historiques, avec empilement sur mobile et surlignage avant/apres conserve.

- PV / prolongation apres prise de main (2026-10-16) : le bouton + et la prolongation de la reunion sont aussi accessibles a l editeur remplacant actif, sans lui ouvrir les droits de modification de la structure du PV. Affichage actualise des la prise de main, limite a la phase Reunion et aux sessions authentifiees.

- PV / contraste du compteur de points (2026-10-16) : compteur au centre du gestionnaire de temps en noir a 70 % d opacite, pour foncer le fond gris ou rouge du graphique.

- Calendrier / corbeille des reunions passees (2026-10-16) : la liste et la fiche utilisent le meme controle de suppression que le serveur. Corbeille masquee pour les occurrences recurrentes deja terminees, dont les reunions avec PV valide, tout en conservant les actions autorisees sur les evenements a venir.

- PV / marge et depassement reels (2026-10-16) : avant l heure de debut, comparaison entre la duree totale des points et celle de la reunion. Des le debut, comparaison entre la duree des points non traites et le temps reel restant jusqu a la fin prevue. Depassement actualise avec l horloge, les points coches et les prolongations ; retard deja ecoule inclus apres l heure de fin.

- PV / progression dans le gestionnaire de temps (2026-10-16) : compteur points traites / total au centre du graphique, sous le temps restant. Inclut les points hors ecran et sans duree, respecte les droits de visibilite et exclut les groupes ainsi que les points deplaces ou abandonnes ; actualisation au cochage et lors des mises a jour du PV.

- PV / points traites (2026-10-16) : fond gris leger des points traites dans l editeur et la navigation, avec teinte adaptee au theme sombre. Distinction retiree en relecture. Capsule Traite conservee ; retour au fond habituel lorsque le point est decoche.

- PV / titre des groupes (2026-10-16) : bouton de sauvegarde inactif et libelle Sauvegarde lorsque le titre est inchange, actif et mis en evidence apres modification, puis Enregistrement pendant la requete. Validation possible par Entree ; brouillons conserves pendant les actualisations de navigation et erreurs signalees par notification.

- PV / ordre de traitement (2026-10-16) : date et heure enregistrees lorsque le point est coche, conservees pendant les corrections et remplacees apres decochage puis recochage. Passage en relecture avec tri chronologique des points au sein de chaque groupe, groupes conserves dans leur ordre. Heure de traitement au bas des points en relecture, dans le PV valide et en PDF. Anciens points sans date conserves dans leur ordre ; migration SQL et seed Docker actualises.

- PV / propositions en lecture seule (2026-10-16) : les propositions validees ou appliquees apparaissent dans leur point avec le type de modification et le titre. Bouton Detail depliant les changements lorsque l objet reste accessible ; titres conserves sans contenu prive ni bouton pour les objets supprimes ou inaccessibles. Export PDF avec les titres des propositions, sans controle interactif.

- Projets / origine collective (2026-10-16) : contexte de creation conserve pour les propositions validees en PV ou en decision collective, ainsi que les creations directes depuis l editeur de PV. Affichage du proposeur ou createur, du titre de la source et de la date, avec lien vers le PV ou la decision selon les droits. Origine preservee lors des modifications et apres suppression de la source ; migration de reprise des origines historiques retrouvables, seed Docker actualise et mecanisme partage avec les regles.

- Projets / origine dans la fiche (2026-10-16) : affichage de Cree par sous la description lorsque Propose par n est pas renseigne, a partir du createur enregistre sur le projet.

- Propositions de projets / statut et dimensions (2026-10-16) : taille, priorite et importance strategique sur trois colonnes egales. Date de deblocage et motif visibles uniquement au statut bloque, sur la ligne du statut avec une repartition 1/4, 1/4 et 1/2, dans les PV et les decisions collectives.

- Propositions de projets / formulaire (2026-10-16) : titre et select du proposeur reunis sur une ligne, avec une repartition 3/4 et 1/4 dans les PV et les decisions collectives ; champs empiles sur petit ecran.

- Projets / propose par (2026-10-16) : auteur renseigne automatiquement pour une proposition individuelle et laisse vide pour une creation directe. Select des membres dans les propositions de decisions collectives et de PV, avec le membre courant preselectionne ; information conservee et visible apres validation. Suivi ajoute automatiquement au demandeur lors de la creation effective du projet, sans le retablir lors des modifications suivantes.

- Documents / PV des reunions (2026-10-16) : correction du filtre des pieces jointes qui masquait aussi les PV dans la liste et les dossiers. Affichage retabli avec les controles de visibilite, d invitation, d etape et d archivage existants ; regression couverte par un test en base.

- PV / explorateur de documents (2026-10-16) : tous les types de documents proposes, dont EtherCalc et Etherpad, avec dossiers selectionnables et fichiers classes dans leur hierarchie. Recherche dans les chemins des dossiers ; liens vers les dossiers ouvrant leurs ancetres et leur contenu dans l explorateur. Droits de visibilite conserves, y compris pour les sous-dossiers.

- Indicateurs / tableurs dans les dossiers (2026-10-16) : sources EtherCalc et Collabora accessibles dans les dossiers et sous-dossiers, y compris apres deplacement d un document deja lie a un indicateur. Controle de visibilite sur toute la hierarchie conserve ; dossiers prives ou archives exclus.

- Discussions / reactions sur ses propres messages (2026-10-16) : choix desactive pour l auteur et refus cote serveur, y compris en mode anonyme ou via un lien invite. Reactions recues toujours visibles ; migration de retrait des anciens votes personnels avec recalcul des compteurs.

- Discussions / icones des reactions (2026-10-16) : images fournies pour les pouces et applaudissements ; pouce baisse par retournement vertical et poignets alignes en remontant le pouce leve et en descendant le pouce baisse. Contraste adapte aux boutons du menu en theme clair/sombre, icones noires conservees sur les bulles claires.

- Discussions / presentation des reactions (2026-10-16) : trois icones toujours visibles, attenuees sans vote et opaques avec leur compteur. Choix dans un petit menu flottant, sans deplacer le message ; aucun soulignement et reaction personnelle distinguee par sa couleur et sa graisse.

- Discussions / reactions (2026-10-16) : pouce leve, pouce baisse et applaudissements au clic sur un message dans les PV, projets et decisions. Une reaction par personne, modifiable ou retirable ; compteurs a cote de la date et actualisation des messages deja affiches. Totaux JSON et detail unique proteges par transaction, controles d acces conserves et migration SQL incluse. Tests PHP 8.5, votes simultanes, liens invites et navigateur ordinateur/mobile.

## 2026-10-15

- Rendez-vous / changement d’identité (2026-10-15) : « Ce n’est pas moi » affiche immédiatement les champs nom et e-mail sans rechargement ni vérification des disponibilités ; motif conservé, choix mémorisé pour cet agenda et ce compte.

- Rendez-vous / formulaire compact (2026-10-15) : identité sur une seule ligne avec lien discret « Ce n’est pas moi » ; date et horaire réunis sur la même ligne, lien de changement de créneau en dessous.

- Rendez-vous / visiteur connecté (2026-10-15) : identification par le compte OMO, avec retour au formulaire libre via « Ce n’est pas moi » sans déconnexion. Sélecteur des agendas CalDAV personnels, avec l’agenda de destination présélectionné et possibilité de ne pas ajouter de copie ; confirmation chez l’hôte préservée en cas d’échec, nouvelle tentative sans doublon et mise à jour du calendrier local. Migration dédiée incluse.

- Rendez-vous / notifications et synchronisation (2026-10-15) : notification personnelle au propriétaire après confirmation, dans OMO et par e-mail par défaut ; canaux désactivables ou modifiables dans Paramètres > Notifications, avec un réglage commun aux organisations et sans doublon lors des nouvelles tentatives. Le contrôle CalDAV à la réservation actualise toute la plage habituelle du calendrier local et sa date de synchronisation, même si le créneau est refusé ; événements supprimés ou déplacés pris en compte, annotations locales conservées. Migration des notifications personnelles incluse.

- CGU / relecture du français (2026-10-15) : accents et apostrophes rétablis dans les clauses sur les contributions et l’IA ; formulations et terminologie harmonisées.

- Structure / commutateur de vue (2026-10-15) : bouton cercles/liste deplace en bas a gauche pour laisser la place a l assistant en bas a droite.

- CGU / IA, MCP et API (2026-10-15) : acces des contributeurs individuels et des membres d organisations contributrices, sans extension des droits sur les donnees. Absence actuelle de quota de consommation distinguee des protections techniques ; evolution possible vers des plafonds ou abonnements specifiques avec information prealable. Precision du suivi de consommation et de la verification des reponses IA, harmonisation des clauses sur les contributions et date de version fixe.

- IA / compte createur Patreon (2026-10-15) : PATREON_CREATOR_USER_ID ouvre aussi l acces IA et MCP de son organisation sans contribution ni abonnement a sa propre campagne. Connexion OAuth obligatoire ; limite conservee a une personne et une organisation, avec preservation des doublons individuels historiques.

- IA / abonnements et consommation (2026-10-15) : connexion Patreon dans la configuration d organisation, seuil nominal configurable (PATREON_ORGANIZATION_MINIMUM_AMOUNT=40), acces IA et MCP pour ses membres. Nouveaux partages de compte Patreon refuses entre personnes ou entre organisations ; doublons individuels existants conserves et une connexion individuelle plus une organisation autorisees. Compteurs par personne, organisation, fonction et origine (site, API, MCP, Telegram, traitements automatiques), avec jetons des modeles separes des echanges API/MCP et suivi dans les statistiques globales du site, avec filtres de periode, organisation et origine. Aucun contenu de conversation conserve dans ces compteurs.

- OMO / titres dans le chat (2026-10-15) : les titres Markdown de # a ###### deviennent des titres compacts propres aux reponses, sans reprendre les styles h1-h6 du site. Gras et liens controles conserves, y compris lors de la restauration de la discussion.

- OMO / nouvelle discussion (2026-10-15) : remplacement du + par le crayon fourni, avec infobulle, libelle accessible et adaptation au theme sombre.

- OMO / reprise de discussion (2026-10-15) : historique du chat conserve dans la session serveur ; rechargement avec messages, tableaux, liens, brouillon et etat ouvert/ferme du meme onglet. Reprise des reponses en cours sans renvoi automatique. Nouvelle discussion efface l historique correspondant ; isolation par compte, organisation et contexte de droits. Bouton CSV en surimpression dans le coin inferieur droit du tableau.

- OMO / copie des tableaux du chat (2026-10-15) : icone Copier en bas a droite au survol ou au focus, toujours disponible sur ecran tactile. Copie CSV des en-tetes et cellules affichees, avec echappement des virgules, guillemets et retours a la ligne ; confirmation ou erreur via les notifications partagees.

- OMO / confort du chat (2026-10-15) : reponses avec tableaux Markdown, listes et gras, texte plus compact et questions en bulles teintees. Poignee gauche utilisable a la souris, au toucher et au clavier ; largeur memorisee et limitee a l ecran. Tableaux defilables sur mobile, contenu HTML inerte et liens toujours controles.

- OMO / presentation assistant (2026-10-15) : bouton d envoi en couleur primaire et nouvelle mascotte carree avec son fond et ses coins arrondis, a gauche du titre et de l organisation.

- OMO / interface assistant (2026-10-15) : aide regroupee dans une capsule ?, tete de la mascotte dans l entete, champ avec placeholder et bouton d envoi avec l avion fourni a sa droite. Libelles accessibles conserves et icone adaptee au theme.

- OMO / acces a l assistant (2026-10-15) : bouton flottant et chat affiches uniquement si le compte peut utiliser l IA, selon le controle partage incluant les conditions Patreon. Aucun chargement des assets du chat ni creation de son contexte sans autorisation ; controle serveur conserve a chaque question.

- Calendrier / export ICS (2026-10-15) : les liens de partage exportent uniquement les evenements OMO. Les rendez-vous et plages de disponibilite des agendas externes (ICS, Google ou CalDAV) restent exclus, avec ou sans details, pour eviter leur reimportation en double. Liens existants, identifiants OMO et rappels conserves ; aucune migration SQL.

- OMO / assistant conversationnel (2026-10-15) : bouton flottant et chat dans l organisation courante, avec l IA configuree et les conditions d acces IA existantes. Consultation des roles, membres, reunions, contenus et droits via les operations partagees du MCP ; liste fermee d outils en lecture seule, sans envoi d e-mails ni modification. Liens controles vers les pages pour agir, conversations limitees a la session et a l organisation, protection CSRF et limites de requetes. Tests PHP 8.5 des droits et des quatre adaptateurs IA, navigateur ordinateur/mobile et essai reel OpenAI sur un role et une reunion de test. Aucun serveur MCP public ni migration SQL necessaire.

- API / MCP / droits herites (2026-10-15) : correction des droits omis lorsque le modele source est absent de l organigramme (visible = 0). Les recherches par personne et par holon conservent ces droits et leur source, avec les controles existants d organisation, d activite et de lecture. Les espaces cibles et les attributions restent limites aux holons visibles. Tests PHP 8.5 du chemin membre / role Memoire / modele / parent seul pour creer, modifier et supprimer des dates, des chaines de modeles et de la separation normal / exceptionnel ; aucune migration SQL.

- API / MCP / droits par holon (2026-10-15) : nouvelle entree omo_get_holon_permissions et GET /api/v1/structure/{holon_id}/permissions pour lister les droits et les roles dont la portee couvre l espace cible, meme sans titulaire. Sources heritees, portees hors du cercle et profils membre/admin conserves ; navigation vers les personnes concernees. Les consignes donnent priorite aux droits logiciels sur les descriptions des holons et relient la creation de reunions a CAN_CREATE_EVENT. Droits normaux par defaut, visibilite et consentement de lecture existants conserves. Tests PHP 8.5 des portees, des titulaires, des roles vacants et des acces HTTP REST/MCP ; aucune migration SQL.

- API / MCP / consultation des droits (2026-10-15) : catalogue des droits et recherche par personne, espace cible ou droit, avec filtres combinables. Chaque resultat indique le role ou l appartenance, la source heritee et l espace concerne. Droits normaux par defaut ; autorites etendues uniquement sur demande explicite, sans activation ni modification. Prise en compte des droits ouverts par defaut, des replis, des profils admin de role et des limites de visibilite ; droits collectifs et derogations administrateur exclus. Pagination, contrats OpenAPI et tests cibles PHP 8.5 en base et HTTP REST/MCP. Aucune migration SQL.

- PV / envoi des invitations (2026-10-15) : apres un envoi reussi, le formulaire est marque comme enregistre pour fermer sans fausse alerte de perte de donnees. Les echecs et les modifications faites pendant ou apres l envoi restent proteges.

- Calendrier / inscriptions tout public (2026-10-15) : meme onglet d inscription publique dans le detail, le PV et l editeur de l evenement, avec activation, lien et liste des inscrits partages. Sauvegarde avec l evenement et conservation du choix meme sans ouvrir les invites. Tests PHP 8.5 des trois acces, des droits et de la sauvegarde ; tests JavaScript du chargement differe. Aucune migration SQL.

## 2026-10-14

- Projets / documents des evenements (2026-10-14) : l onglet Documents reprend aussi les liens externes, fichiers et autres documents des evenements du projet, en plus des PV. Documents partages inclus, doublons evites et droits conserves ; archives et evenements annules, inactifs ou brouillons inaccessibles exclus. La meme case Afficher dans le holon est disponible pour les documents lies a un evenement : masques par defaut dans la liste du holon, ils restent accessibles depuis la reunion et le projet. Tests PHP 8.5 et verification du cas local ; sans migration SQL.

- Calendrier / documents du detail (2026-10-14) : affichage de tous les documents associes a une reunion, dont les liens externes et fichiers aux cotes du PV, avec un bouton propre a chacun. Documents partages inclus sans doublon ; droits de consultation conserves et archives exclus. Tests PHP 8.5 du rendu, des permissions et du remplacement d un document supprime par un lien ; verification ordinateur/mobile, sans migration SQL.

- Calendrier / invites du detail (2026-10-14) : chargement du script des invitations depuis le calendrier pour activer l accordeon des invites dans les details ouverts dynamiquement. Verification du contenu serveur et de l ouverture sur ordinateur/mobile, avec nouvelle tentative apres erreur ; sans migration SQL.

- Calendrier / pieces jointes (2026-10-14) : activation des champs de lien et de fichier lors de l ouverture du formulaire depuis le calendrier ou un projet. Ajout du selecteur de fichier, transmission au stockage et validation avant creation ; les modeles fournissent leur propre contenu. Tests de sauvegarde HTTP multipart, d echec du stockage et du formulaire dynamique sur ordinateur/mobile ; sans migration SQL.

- Calendrier / liens externes (2026-10-14) : ajout du champ URL lors de la creation d un lien associe a une reunion, dans le calendrier comme depuis un projet. Adresse HTTP/HTTPS valide obligatoire avant toute sauvegarde ; transmission au document, reprise a la duplication et conservation du lien fourni par un modele. Champ masque et desactive pour les autres types ou un modele. Tests PHP 8.5 de sauvegarde et de validation, controles navigateur ordinateur/mobile ; sans migration SQL.

- Projets / PV des evenements (2026-10-14) : les PV des reunions rattachees au projet apparaissent automatiquement dans sa liste de documents, sans doublon avec les associations directes. La liste suit le changement ou le retrait du projet de la reunion, respecte les droits et les etapes du PV et exclut les reunions annulees ou inactives. Les PV ajoutes via une reunion ne proposent pas de detachement direct. Tests de regression PHP 8.5 ; sans migration SQL.

- Reunions / documents cooperatifs (2026-10-14) : acces en lecture et en edition aux PAD, tableurs, tableaux blancs et fichiers Collabora pour les participants, par invitation individuelle, e-mail ou cercle. Prise en compte des documents propres a une reunion et de ceux partages entre plusieurs reunions, sans modifier leurs portees generales ni accorder de droits de gestion ou de suppression. Acces au document partage meme dans un dossier prive, sans ouvrir le dossier ni ses autres contenus. Tests de permissions et de retrait des acces sous PHP 8.5 ; sans migration SQL.

- Tableaux de pilotage / ouverture des applications (2026-10-14) : reprise de la racine, de la portee et du public configures dans chaque bloc, y compris depuis une application deja ouverte. Les anciennes preferences de filtre ne remplacent plus ce contexte au chargement. Transmission de la portee aux Processus et au Reglement, du public aux Processus, Projets, Indicateurs et Activites. Repli sur Local selon les enfants de la racine choisie. Structure centree sur cette racine. Tests de navigation, preferences, sauvegarde, rendu PHP 8.5 et configuration ordinateur/mobile ; sans migration SQL.

- Tableaux de pilotage / entetes compacts (2026-10-14) : capsules de racine, portee et public reduites avec le composant partage de badges compacts. Bouton Ouvrir remplace par l icone fournie, avec infobulle, libelle accessible et adaptation au theme sombre.

- Tableaux de pilotage / heritage des modeles (2026-10-14) : recherche du tableau dans le modele direct puis ses modeles parents, du plus proche au plus ancien, avant le repli sur le type de holon et le modele global. Un tableau explicitement vide arrete l heritage ; une reinitialisation du modele direct retrouve celui du parent. Pas de bouton de reinitialisation local pour une configuration uniquement heritee. Tests PHP 8.5 de priorite, chaines, cycles, tableaux vides et rendu avec modeles en base ; sans migration SQL.

- Tableaux de pilotage / selecteur Racine (2026-10-14) : chargement du script avec la version automatique commune pour remplacer les anciennes copies en cache qui laissaient le libelle Racine sans boutons. Verification du chargement normal du script, sans injection dans le test navigateur.

- Tableaux de pilotage / racine des modules (2026-10-14) : choix independants Organisation, Parent ou espace courant (lexique de l organisation), puis Local, Enfants directs ou Descendants pour tous les modules de donnees. Racine relative conservee dans les modeles et preferences ; configurations existantes rattachees a l espace courant. Ouverture des apps dans la racine choisie, droits conserves. Filtres locaux de l equipe et de l historique corriges, module Processus reconnecte a son nom actuel. Tests PHP 8.5 des neuf combinaisons, sauvegarde, rendu de tous les modules et interface ordinateur/mobile ; sans migration SQL.

- Projets / choix du parent (2026-10-14) : bouton fusee accole au champ du projet parent, comme pour l espace associe. Libelle conserve dans l infobulle et pour les lecteurs d ecran ; presentation compacte aussi sur mobile.

- Projets / indicateur de visibilite (2026-10-14) : petite icone avant la personne en charge dans les cartes, listes et Gantt, avec une infobulle explicative. Dans le detail, icone et libelle integres a la ligne des indicateurs strategiques, priorite et taille, y compris lorsque ces indicateurs sont desactives.

- Projets / visibilite (2026-10-14) : selecteur glissant Personnel, Role / holon, Cercle, Organisation et Tout public dans l editeur. Le createur reste soumis a la portee choisie ; apres son depart, un projet personnel devient visible aux membres du holon. La personne en charge conserve l acces ; un admin d organisation avec son mode admin actif voit tous les projets. Filtres appliques aux listes, details, actions, recherche et selecteurs ; portee conservee a l export/import et historisee. Migration pour les projets existants, visibles dans l organisation par defaut.

- Organisations / rechargement apres sauvegarde (2026-10-14) : le formulaire est marque comme enregistre dans la protection commune avant de proposer le rechargement. Suppression du faux avertissement de perte des modifications ; une sauvegarde en erreur conserve la protection.

- Organisations / choix d un modele public (2026-10-14) : fiches selectionnables avec banniere, logo, couleur et description libre en texte simple. La mention Partage par est retiree ; un champ URL facultatif fournit le lien En savoir plus. Champs disponibles a la creation et a l edition, conserves a l export/import ; URL HTTP/HTTPS validee, texte echappe et retours a la ligne preserves. Migration description/url et tests PHP 8.5.

- Structure / bouton de creation (2026-10-14) : le libelle utilise le nom du modele de holon selectionne, par exemple Fonction, plutot que son type de base Role. Mise a jour lors du changement de modele.

- Organisations / panneau initial (2026-10-14) : correction de la reference a la classe Organization dans le panneau sans structure. getOrg.php rend maintenant les informations completes des nouvelles organisations sans modele. Test de regression du endpoint sous PHP 8.5, sans migration SQL.

- Decisions / sauvegarde de gouvernance (2026-10-14) : suppression du chargement inutilise des regles et des editeurs de tous les roles du cercle. Seuls les objets des modifications sont prepares et controles. Test HTTP avec 20 roles non concernes : 2236 a 484 requetes SQL ; controles des cibles hors contexte et des droits retires conserves.

## 2026-10-13

- Structure / menu des holons (2026-10-13) : actions regroupees avec des separateurs ; Archiver et Supprimer places avant Historique et Voir les archives, en fin de menu.

- Structure / apercu des archives (2026-10-13) : attendus affiches en listes avec titres et details, valeurs heritees conservees ; autorites presentees par leur nom, description et autorite parente, avec indication des autorites locales et delegations completes. Meme rendu a la confirmation et a la consultation des archives, sans afficher les identifiants bruts.

- Structure / sort des autorites (2026-10-13) : choix obligatoire sans valeur par defaut a la suppression ou a l archivage : supprimer autorites et regles, supprimer les autorites en remontant les regles, ou remonter les autorites au holon de leur parente. Autorites locales archivees ou supprimees avec leur espace, sans destination artificielle. Choix conserve et affiche dans les propositions des PV et decisions, applique uniquement a leur validation. Traitement transactionnel de toute la branche, references et delegations completes ; restauration sans annuler les transferts ou suppressions. Tests PHP 8.5, HTTP et navigateur.

- Recherche / choix des archives (2026-10-13) : le switch Archive prepare le mode de la prochaine recherche sans la relancer. Validation par le bouton de recherche ou la touche Entree ; resultats courants conserves jusque-la.

- Structure / archivage depuis le navigateur (2026-10-13) : correction de l adresse d envoi du formulaire, masquee par le champ action. Archivage et restauration envoient leur requete au bon endpoint ; les reponses non JSON affichent le message d erreur traduit. Test navigateur du formulaire et des erreurs serveur.

- Recherche / switch Archive (2026-10-13) : controle contraste sur le fond du menu, place a cote du titre Chercher dans pour reduire la hauteur du formulaire, y compris dans la fenetre de recherche.

- API REST / MCP / archives (2026-10-13) : parametre archived sur la recherche et la lecture des fiches, actif uniquement par defaut, archives uniquement avec true. Mode conserve dans les resultats, la pagination et les liens sources ; droits de lecture inchanges. Contrats MCP, OpenAPI et documentation actualises. Tests cibles PHP 8.5 et HTTP REST/MCP (isolation, confidentialite, pagination et lecture).

- Sous-drawers / position au retour sur une edition (2026-10-13) : defilement vers le formulaire limite au sous-drawer pour conserver la position des colonnes pendant l animation de reouverture. Sur mobile, retour dans la vue des applications avant le calcul de position. Test navigateur avec les styles reels, sur ordinateur et mobile, sans recharger le formulaire.

- Recherche / Archive (2026-10-13) : switch exclusif entre contenus actifs et archives, conserve dans les recherches memorisees et les traitements en arriere-plan. Les archives comprennent les objets archives individuellement et les contenus des cercles ou roles archives. Apercus en lecture seule avec verification des droits ; exclusion des espaces archives dans les catalogues courants et personnels. La restauration du cercle rend ses contenus visibles sans reactiver leurs anciennes archives individuelles. Tests PHP 8.5, HTTP et navigateur.

- Sous-drawers / retrouver l edition bloquante (2026-10-13) : apres refus d abandonner des donnees non enregistrees, retour automatique vers l app et le sous-drawer concernes, avec focus et defilement vers le formulaire. Contenu conserve sans rechargement, autres editions gardees en cache ; retour egalement visible apres annulation de l avertissement de rechargement du navigateur.

- Structure / archives (2026-10-13) : archivage et restauration des cercles et roles avec le droit de suppression existant. La branche disparait des vues courantes, des selecteurs et des liens partages ; consultation en lecture seule depuis le menu des archives. Donnees et affectations conservees, anciennes archives independantes preservees a la restauration, suppression definitive avec le parent. Controles des modeles utilises et uniques, historique et invalidation des caches. Migration archived_at ; tests PHP 8.5, HTTP et JavaScript.

- Sous-drawers / navigation et rechargement (2026-10-13) : changement d app et masquage des drawers sans alerte lorsque leur contenu est conserve. Les editions masquees restent detectees au changement de holon, au remplacement ou a la suppression du contenu et au rechargement ou a la fermeture de page. Refuser conserve la route et les formulaires ; une seule confirmation par navigation. Le nettoyage des caches conserve les editions en cours.

- Decisions / lien de lecture (2026-10-13) : Afficher la suite et Afficher moins adoptent un controle plus petit et discret, avec fond leger arrondi et chevron qui accompagne le depliage. Style partage, focus clavier conserve ; verification navigateur ordinateur/mobile.

- Decisions / resumes de regles (2026-10-13) : les descriptions generees automatiquement renvoient au detail complet lorsque le texte d une regle depasse 600 caracteres, ou lorsque l ancien et le nouveau texte reunis depassent ce seuil. Metadonnees et textes courts conserves, paragraphes courts mieux separes ; descriptions saisies manuellement conservees. Contenu integral des modifications preserve. Tests PHP 8.5 du seuil, des entites HTML et de la sauvegarde HTTP. Sans migration SQL.

- Decisions / descriptions longues (2026-10-13) : apercu des descriptions de propositions limite a cinq lignes, avec Afficher la suite puis Afficher moins. Contenu HTML integral conserve, quelle que soit son origine ; descriptions courtes affichees directement. Affichage partage entre les modes de scrutin, adapte a la largeur et aux mises a jour sans rechargement. Contenu complet a l impression ; tests navigateur ordinateur/mobile et PHP 8.5. Sans migration SQL.

- Decisions / notifications a la creation (2026-10-13) : les propositions initiales ne declenchent plus de notifications individuelles. Une notification du scrutin est envoyee aux invites a l ouverture de l elaboration, des la premiere sauvegarde si elle demarre immediatement. Traitement apres validation complete des questions et des invitations, sans doublon ; ajouts ulterieurs toujours notifies. Modes de scrutin, questions multiples, gouvernance et creation API couverts par les tests PHP 8.5. Correction de l ajout de questions multiples. Sans migration SQL.

- Sous-drawers / protection des saisies (2026-10-13) : confirmation commune avant Fermer, Annuler ou un clic sur le fond si un formulaire contient des donnees non enregistrees. Annuler la confirmation conserve le contenu et les verrous d edition. Controle des champs HTML, fichiers et formulaires imbriques, y compris les decisions a plusieurs questions ; fermeture automatique apres sauvegarde conservee.

- CalDAV / limitation des lectures (2026-10-13) : refus 429 avec Retry-After des OPTIONS et PROPFIND identiques deja verifies, avant verification du mot de passe. Fenetre initiale de 30 secondes puis delai jusqu a 15 minutes apres le premier succes, configurable et desactivable ; ecritures et transferts d evenements inchanges. Empreintes HMAC, stockage prive sans SQL, echeance non prolongee par les refus et reouverture des lectures de calendrier apres changement de revision. Attribution des 429 au suivi CalDAV, nettoyage par le cron et tests HTTP PHP 8.5. Sans migration SQL.

- Statistiques / suivi CalDAV (2026-10-13) : graphiques dedies aux appels et au CPU, detail horaire avec la periode Aujourd hui, classement des 25 comptes par duree, volume ou CPU avec nom, ID et e-mail de contact. Detail PROPFIND/PROPPATCH, SQL et erreurs HTTP ; donnees live et historiques existantes, acces super administrateur conserve. Tests PHP 8.5 de comptage, agregation, tris, contacts et rendu ; controle ordinateur/mobile. Sans migration SQL.

- CalDAV / decouverte des calendriers (2026-10-13) : cache ajoute a PROPFIND /calendars/{utilisateur}/, route repetee par macOS et jusque-la hors cache. Adhesions et applications revalidees avant lecture, cle dependante de toutes les organisations visibles et chargement groupe des adhesions. Test HTTP : liste de 70 a 7 requetes SQL avec 12 evenements, invalidation multi-organisation, retraits d acces et Depth verifies. Sans migration SQL.

- CalDAV / cout des preferences et diagnostic (2026-10-13) : PROPPATCH ne charge plus les evenements des calendriers par organisation ou des groupes scoped. Tests HTTP de cout SQL constant avec 0 ou 12 evenements, persistance, cache et revocation. Trace temporaire CALDAV_DIAGNOSTICS_ENABLED dans le journal PHP : logiciel client, compte, route, cache, temps d authentification, SQL et refus par propriete, sans valeurs ni contenu des evenements. Sans migration SQL.

## 2026-10-12

- Calendriers / lectures repetees (2026-10-12) : cache de reponses CalDAV etendu aux routes par organisation, avec controle des droits avant reutilisation. Chargement limite au calendrier demande. Les abonnements ICS lies a une organisation reutilisent aussi le contenu et son ETag ; changements et revocations verifies par tests HTTP. Mesure locale avec 12 evenements : 70 requetes SQL a froid, 7 en cache. Attribution des lectures validees a leur organisation dans les nouvelles statistiques, sans migration SQL.

- CalDAV / PROPPATCH (2026-10-12) : nom, couleur et ordre des calendriers conserves par utilisateur dans les parametres de son adhesion a l organisation, y compris pour les calendriers d evenements en lecture seule. Reponses 207 par propriete, refus des proprietes techniques et sauvegarde atomique avec verrou ; suppression des preferences et invalidation du cache de decouverte. Privileges annonces ajustes. Tests HTTP PHP 8.5 de persistance, isolation, erreurs et cache ; sans migration SQL.

- FAQ / requetes de lecture (2026-10-12) : chargement groupe des questions et reutilisation des caches de lecture et de permissions existants pour la liste et le detail. Liste locale de 401 a 23 requetes SQL ; ajouter 20 questions dans le meme contexte ne multiplie plus les lectures. Tests de conservation du contenu et des droits pour membres et administrateurs ; affichage de 0 ou 10 000 votes sans requete supplementaire. Sans migration SQL.

- FAQ / ouverture directe (2026-10-12) : les liens En savoir plus des tooltips et astuces ouvrent uniquement la question demandee. La liste et le formulaire de creation sont charges au retour a la FAQ ; edition et navigation entre questions restent disponibles sans chargement du catalogue. Tests navigateur du retour, de l edition et des erreurs reseau ; rendu PHP 8.5 mesure a 6 requetes pour la popup directe contre 401 pour la liste, avant le chargement du detail.

- Diagnostic des logs / PHP 8.5 (2026-10-12) : expiration des astuces sans constante obsolete DATE_RFC7231. Journal SQL redirige vers le fichier quotidien commun si un dossier est configure a la place d un fichier ; aide des parametres precisee. Statut HTTP ajoute aux resumes pour distinguer les reponses 4xx/5xx des erreurs SQL.

- Trucs et astuces / contenu utilisateur (2026-10-12) : 143 accroches courtes issues des usages ajoutes de juin a octobre, notamment les gestes moins connus et les raccourcis utiles. Chaque astuce conduit vers une FAQ avec resume et explications ; les marches a suivre restent dans la FAQ. Migration par titre de question et portee generique, sans ID predefini, avec creation des reponses manquantes et conservation des contenus et publications existants. Relance sans doublons ; tests des liens, des titres homonymes, des FAQ masquees et de la preservation des contenus.

- Trucs et astuces / separateur (2026-10-12) : le trait au-dessus des parametres accompagne maintenant l apparition et le retrait de l ampoule, sur ordinateur et mobile.

- Trucs et astuces (2026-10-12) : ampoule au-dessus des parametres, apparition quotidienne d une astuce aleatoire avec lien et image facultative. Fenetre de 10 secondes, decompte suspendu au survol et au clavier, fermeture progressive, rappel par survol et bouton Suivant. Cookie journalier propre au compte pour retrouver l astuce apres rechargement. Catalogue commun editable via adminEdit dans les parametres en mode super administrateur ; migration SQL et premieres astuces incluses.

- Performances / editeurs et concurrence (2026-10-12) : caches de lecture actives dans les modeles de holons, propositions differees, formulaires structurels, indicateurs et lectures CalDAV. Sessions liberees avant les rendus et les attentes Git ou push ; traductions des actions de vue reutilisables cinq minutes par langue explicite. Projets et permissions des catalogues charges par lot dans dbObject, y compris apres sauvegarde. Mesures Docker : modeles 1643 -> 241 requetes SQL, formulaire holon 441 -> 182, rendus identiques. Tests PHP 8.5 de droits, sauvegarde, sessions, isolation et hydratation ; sans migration SQL.

- Projets / blocage configurable (2026-10-12) : deux cases cochées par défaut dans les paramètres de l’application permettent de rendre le motif et la date de réexamen obligatoires indépendamment. Validation alignée dans la popup, les formulaires, les propositions et l’API ; valeurs facultatives vides stockées en `NULL` et affichées explicitement dans les vues. Réactivation automatique désactivée sans date. Textes relus avec accents, apostrophes et ponctuation. Tests des quatre combinaisons et de l’isolation entre organisations, sans migration SQL.

- Structure / groupes traversants (2026-10-12) : revue des parents et enfants directs ; helpers partagés pour les portées à travers les groupes, administrateurs hérités, affectations, règles, FAQ et délégations d’autorité. Modèles définis dans un groupe disponibles dans tout leur cercle, y compris les exports. Dernière instance obligatoire protégée dans les groupes et lors de leur suppression collective ; déplacement et création automatique alignés pour conserver l’obligation sans doublon. Groupes ignorés dans la profondeur des projets, avec recalcul automatique des anciens scores. Tests PHP 8.5 de portées, droits, modèles, déplacements et intégrité des autorités. Textes des modifications relus : accents, apostrophes et ponctuation.

- Décisions / descriptions de propositions (2026-10-12) : éditeur HTML partagé dans les décisions hors réorganisation, libellés des domaines d’autorité dans les résumés et mention « vide » en italique pour les valeurs absentes. Conversion lisible des descriptions dans les exports CSV, notifications et événements associés ; HTML conservé dans les vues et exports JSON.

- Décisions hors réorganisation / rôles dans les groupes (2026-10-12) : validation de sauvegarde et préparation des déplacements alignées sur le sélecteur structurel partagé. Les rôles placés dans des groupes, y compris imbriqués, sont acceptés dans leur cercle ; les droits collectifs et les limites entre cercles restent contrôlés.

- PV / correction de la poubelle d’import (2026-10-12) : le contrôle général des points du PV ouvert ne bloque plus la clôture du suivi d’un point provenant d’un autre PV. Les droits, le jeton de session et les verrous du point source restent vérifiés. Test HTTP du parcours réel depuis la popup, notamment avec un PV source déjà validé.

- Règlement / liens directs (2026-10-12) : les liens vers une règle déplacent aussi la vue lorsque le panneau est déjà ouvert ou en cache. La règle est dépliée, ses détails ouverts et la recherche effacée ; chargement du périmètre global si elle manque dans la vue courante. Test de régression de navigation.

- PV / fin du suivi des anciens points (2026-10-12) : icône poubelle dans la popup d’import pour signaler qu’un point ne nécessite plus de traitement supplémentaire, après confirmation. Le point reste actif et non traité dans son PV d’origine, avec son contenu conservé et une mention d’abandon ou de résolution par une autre voie, y compris dans les PV validés et les exports. Exclusion des imports suivants, contrôle des droits et verrous, protection contre les anciennes sessions. Textes français corrigés : accents, apostrophes et ponctuation. Migration SQL et tests PHP 8.5 / JavaScript.

- Décisions / provenance des règles et historique (2026-10-12) : correction du fond clair des résultats de consentement et des détails en thème sombre. Les règles conservent leur contexte de création (décision collective, événement ou PV), avec lien et auteur de la proposition ; la dernière modification n’est affichée que pour un auteur différent. Migration pour les créations collectives existantes. Historique de fin de décision sans doublon, résultat des propositions et modifications appliquées, refusées ou en conflit, avec liens vers les règles créées ou modifiées. Accès direct à une règle depuis un lien, tests PHP 8.5 et intégration Docker.

## 2026-10-11

- Décisions / invités dynamiques (2026-10-11) : recalcul automatique des participants des scrutins encore ouverts lors de la consultation de la liste ou du scrutin, y compris pour les décisions existantes. Ajouts et retraits directs ou via rôles, rôles de liaison et modèles pris en compte ; bulletins, identifiants et liens personnels conservés. Les scrutins terminés, archivés ou arrivés à échéance gardent leur liste historique et son résumé. Lectures inchangées sans réécriture des participants, recalculs sérialisés et tests de régression. Sans migration SQL.

- Décisions / droits de gestion (2026-10-11) : l’auteur conserve le droit de modifier, supprimer et archiver son scrutin. Pour les autres membres, modification et suppression exigent les droits explicites correspondants ; créer ne donne aucun de ces droits et archiver utilise le droit de suppression. Boutons, formulaire hors réorganisation et actions serveur alignés, avec invalidation du cache de permissions. Tests auteur, membre, gestionnaire et rôle mémoire. Sans migration SQL.

- Décisions / invitations par cercle (2026-10-11) : participants et compteur d’invités prennent en compte les membres des rôles du cercle et les appartenances calculées par les rôles de liaison, avec déduplication et exclusion des affectations ou adhésions inactives. Les invitations à un rôle restent limitées à ce rôle. Contrôle des réunions et documents/PV, qui utilisent déjà les membres effectifs ; tests de participation, de conservation des bulletins et de périmètre. Sans migration SQL.

- Statistiques / tableau de bord de performance (2026-10-11) : graphiques compacts sur deux colonnes sur ordinateur, suivi des durees, CPU PHP, SQL, erreurs, utilisateurs actifs et charge par page, organisation, jour et heure. Collecte continue dans performance_request, agregats horaires dans performance_hourly via le cron existant, retention de 30 jours et 13 mois. Cron et taches mesures separement, distinction entre pages sans cron, cron ignore et cron execute. Acces au role super administrateur sans activer son mode. Migration SQL et controles de non-duplication, retention et acces.

- Performances / caches partages (2026-10-11) : activation commune des caches de lecture et de permissions pour les ecrans de consultation, notamment equipe, projets, politiques, activites, checklists, decisions et espace personnel. Catalogue des applications reutilise aussi pour la liste des applications disponibles et conserve avant la fermeture de session. Les requetes de modification restent hors du cache de lecture. Sur huit ecrans locaux, rendu identique et moins de SQL : politiques 694 -> 178, activites 126 -> 52, equipe 105 -> 74, projets 71 -> 44. Tests de persistance, isolation et invalidation des caches ; SQL dans dbObject, sans migration.

- Calendrier / chargement a la demande et caches (2026-10-11) : reutilisation du cache de permissions en session pour les lectures, invitations chargees a l ouverture de leur onglet ou section, destinataires du mail prepares a l ouverture du formulaire. Les selections restent presentes lors des sauvegardes et apercus de disponibilites sans ouvrir l onglet. Catalogue des applications partage en session, controle de version groupe par requete et invalidation des modifications, y compris depuis une autre session. Mesure locale : detail 117 -> 40 requetes a froid, 26 avec cache de session ; formulaire de creation 203 -> 31 a froid, 17 avec cache. SQL dans dbObject, sans migration.

- Calendrier / detail et disponibilites (2026-10-11) : session liberee avant le rendu du detail, lectures de permissions reutilisees pendant la requete et proprietes des permissions chargees par lot dans dbObject. Mesure locale : detail de 176 a 117 requetes SQL. Tests du chargement des disponibilites au premier clic sur leur onglet et de la sauvegarde : controle des conflits en cas de changement des dates, horaires, journee entiere ou temps personnels, sans recalcul pour une modification du titre seul.

- Calendrier / performances SQL (2026-10-11) : permissions du selecteur d espaces calculees par lot, arborescence et membres charges en groupe. Disponibilites : lecture complete des evenements et regroupement des invitations et inscriptions confirmees, en conservant les droits, les participants historiques et les temps personnels. Mesure locale : formulaire de 1193 a 203 requetes, occupations de 55 a 40 avec les memes resultats. SQL centralise dans dbObject, sans migration ; tests de regression sur les permissions, les invitations et les disponibilites.

- Calendrier / hauteur des invites (2026-10-11) : les sous-onglets occupent toute la hauteur disponible du formulaire. Chaque sous-onglet possede une seule zone de defilement pour son contenu, sans barre verticale supplementaire autour de l arbre ou de la liste.

- Calendrier / disponibilites (2026-10-11) : explication des creneaux communs placee sous le cadre des jours, a l exterieur de celui-ci dans la meme colonne. Les horaires defilent vers le creneau preselectionne, y compris occupe ou entre deux demi-heures, ou vers 8h00 par defaut.

- Calendrier / onglet invites (2026-10-11) : espacement reduit entre les deux niveaux d onglets, sans cumul des styles du premier niveau sur le second. Marge interieure ajoutee aux sous-onglets et explications placees dans des capsules ?. L arbre ouvre les branches menant aux choix sans deplier les roles du cercle selectionne ; a la premiere ouverture, il defile jusqu au premier espace coche.

- Calendrier / document associe (2026-10-11) : type et modele places sur la meme ligne, avec retour en colonne sur mobile. Les explications sur la copie du modele et la creation du document sont regroupees dans une capsule ?.

## 2026-10-10

- Calendrier / aide a la recurrence (2026-10-10) : textes explicatifs regroupes dans des capsules ? pres des reglages concernes, accessibles au survol et au clic. Les explications suivent la frequence et la strategie choisies.

- Calendrier / activation de la recurrence (2026-10-10) : case Reunion recurrente placee sous Journee entiere, avec un espacement vertical resserre entre les deux cases. Elle affiche ou masque le cadre de reglage a son emplacement habituel, au-dessus des temps personnels et de la description.

- Calendrier / formulaire d evenement (2026-10-10) : reunions recurrentes et temps personnels de preparation/cloture places au-dessus de la description. Les temps personnels utilisent le meme cadre partage que la recurrence, avec leur explication dans une capsule d aide ? a cote de la case a cocher. Cocher remplace le libelle par les deux champs a cote de la case ; decocher retablit le libelle, en conservant les durees saisies. La case reste alignee en haut pour ne pas bouger lors du changement.

- Calendrier / autres organisations (2026-10-10) : blocs affiches en gris dans les vues mois et liste, avec le meme style discret que dans les vues semaine et jour.

- Calendrier / compteur mensuel (2026-10-10) : nombre d evenements affiche dans une bulle a cote du nom du mois, comme en vue semaine, a la place du sous-titre. Le libelle complet reste disponible au survol et pour les lecteurs d ecran.

- Calendrier / densite mensuelle (2026-10-10) : marges interieures des jours et des evenements legerement reduites, ainsi que les espacements entre les blocs et leurs informations, pour laisser davantage de place au contenu sur ordinateur et mobile.

- Calendrier / apercu mensuel (2026-10-10) : evenements tries par horaire, avec au maximum les trois premiers en cours ou a venir pour aujourd hui et actualisation automatique. Les autres restent accessibles au clic sur le compteur ; leur horaire et leur titre sont listes au survol ou au focus clavier, en tenant compte des calendriers masques.

- Calendrier / sources affichees (2026-10-10) : capsules avec cases a cocher sous la periode pour afficher ou masquer l organisation courante, les autres organisations et chaque agenda externe sans rechargement dans les quatre vues, y compris mois et liste. Choix conserves pendant la navigation de la session, recherche et evenements replies compatibles. Les autres organisations conservent leurs libelles sans exposer de details supplementaires.

- Deploiement / migrations (2026-10-10) : une variable DB_MIGRATION_DATABASES vide utilise correctement DB_NAME, comme une variable absente. Les listes de bases et les options CLI explicites restent prioritaires.

- Disponibilités / thème sombre (2026-10-10) : les couleurs des jours, créneaux, légendes et avertissements suivent la palette active dans le profil, la création d’événements, le choix de la prochaine réunion et la prise de rendez-vous publique. Sélections et contrastes harmonisés en thèmes clair et sombre.

- Calendrier / textes de récurrence (2026-10-10) : français corrigé dans les formulaires, aides, résumés, confirmations, navigation et notifications, avec accents, apostrophes et ponctuation. Textes centralisés dans les blocs de traduction ; jours de la grille traduisibles et dates affichées dans la langue choisie.

- Calendrier / planification a la cloture (2026-10-10) : la grille se positionne sur l horaire propose apres affichage, meme si le creneau est occupe. Apres creation de la prochaine reunion depuis un PV, l agenda deja ouvert est actualise automatiquement.

- Calendrier / prochaine date (2026-10-10) : suppression de la ligne affichant la duree du modele et la fin prevue. Le calcul du creneau conserve la duree du modele.

- Calendrier / prochaine date indicative (2026-10-10) : le mode de planification a la cloture propose un delai indicatif en jours, stocke dans le champ interval_days existant. La date suggeree suit ce delai depuis la reunion concernee (7 jours par defaut), reste modifiable et conserve la duree du modele. Delai affiche dans le resume de recurrence et explique dans une capsule d aide.

- Calendrier / choix de la prochaine date (2026-10-10) : explications regroupees dans les capsules d aide, espace interieur ajoute et bouton d actualisation retire. Choisir un autre jour conserve l heure saisie et la duree du modele, et reselectionne les creneaux correspondants en les rendant visibles dans la liste. Lisibilite des horaires corrigee en theme sombre.

- Documents / ouverture successive des PAD (2026-10-10) : correction d un appel de fonction inexistant lors du chargement d un document absent de la liste en cache. Apres fermeture d un PAD et retour au calendrier, un autre PAD ouvre maintenant son sous-panneau sans recharger la page. Test de regression sur plusieurs documents absents de la liste.

- Calendrier / horizon des recurrences (2026-10-10) : une serie commencant dans le futur est planifiee pour la duree choisie a partir de son depart, puis l horizon avance avec la date courante. Cela evite les series limitees a quelques occurrences, parfois juste avant un week-end. Les reports au vendredi ou au lundi conservent leur cadence et le cron complete les series existantes sans doublons. Explication ajoutee au formulaire.

- Documents / navigation depuis le calendrier (2026-10-10) : les liens vers un document ciblent le panneau principal, meme apres ouverture et fermeture d un PV contenant un onglet Documents. Les panneaux conserves dans un PV ferme ou replie ne captent plus ces ouvertures ; la navigation locale dans un PV reste independante. Test navigateur couvrant les reouvertures, les liens globaux et l edition.

- Calendrier / prochaine reunion (2026-10-10) : la planification a la cloture du PV et depuis la fiche affiche la meme grille de disponibilites que la creation d evenements. Les membres actuels des espaces invites, agendas OMO, agendas externes et pauses sont pris en compte. Le choix du creneau ou la saisie manuelle fixe le debut ; la duree du modele reste constante, meme avec Maj + clic, et la fin calculee est affichee. Navigation mensuelle, filtre des participants et actualisation disponibles ; affichage et calcul mutualises avec le formulaire existant.

- Calendrier / documents recurrents (2026-10-10) : choix entre de nouveaux documents par occurrence et la reutilisation des memes documents, applique aux prochaines creations. Les PV restent obligatoirement individuels. Les documents partages gardent leur nom, leurs dates et survivent a la suppression des reunions. La recurrence a la cloture exige un PV ; la prochaine date est demandee en relecture et, si elle a ete reportee, a la validation. Controles serveur avec message explicite et migration des liens partages inclus.

- Calendrier / titres dates (2026-10-10) : les dates numeriques correspondant a la reunion source dans son titre et les noms de ses documents sont adaptees a chaque occurrence, y compris a la cloture et lors des deplacements. Formats europeens avec points, barres ou tirets et ISO, annees a deux ou quatre chiffres et heures associees. Les autres dates restent intactes ; un titre de reunion explicitement modifie reste prioritaire.

- Calendrier / navigation recurrente (2026-10-10) : boutons precedent et suivant avant le libelle de recurrence pour parcourir les reunions existantes de la serie par date, y compris les occurrences personnalisees. Les reunions supprimees, annulees ou non accessibles sont ignorees ; les boutons sont desactives aux extremites.

- Calendrier / notifications recurrentes (2026-10-10) : le createur invite recoit aussi les notifications des nouvelles occurrences selon ses preferences, meme si la creation indique explicitement son identite. L exclusion de l auteur reste appliquee aux invitations classiques.

- Calendrier / notifications recurrentes (2026-10-10) : preference par organisation pour les nouvelles occurrences, avec les canaux OMO, notification navigateur, Telegram et e-mail, desactives par defaut. Les invitations indiquent la recurrence. Les creations automatiques et les prochaines dates choisies a la cloture mettent leurs invitations en attente ; le cron les traite selon les preferences, apres validation de la creation et sans doublon lors des passages suivants. Les occurrences creees lors de l enregistrement initial sont traitees apres la sauvegarde.

- Calendrier / enregistrement (2026-10-10) : suppression du doublon Enregistrer cette reunion dans le menu de la fleche. Le bouton principal assure la sauvegarde individuelle ; le menu propose uniquement l action collective.

- Calendrier / occurrences personnalisees (2026-10-10) : libelle clarifie en Occurrence personnalisee de la serie. Enregistrer une reunion seule sans changer son contenu, ses horaires, ses invitations ou ses documents ne la marque plus comme personnalisee et conserve sa reference dans la serie. Les temps personnels de preparation et de cloture ne declenchent pas cette personnalisation.

- Calendrier / recurrence (2026-10-10) : regle affichee en texte dans l edition, avec un bouton Modifier et quatre strategies : replanifier les suivantes, appliquer apres la derniere date planifiee, arreter en conservant les dates ou arreter et supprimer les suivantes en gardant la reunion ouverte. L option collective d enregistrement applique la strategie ; enregistrer cette reunion seule demande confirmation que les changements de recurrence seront ignores. Report du week-end disponible pour tous les X jours, sans doublons en cas de report sur le meme jour. Derniere occurrence : action Supprimer et mettre fin a la recurrence.

- Calendrier / suppression (2026-10-10) : la suppression de cette reunion et des suivantes utilise aussi une confirmation classique du navigateur, avec le rappel de sa portee. La question sur les documents utilise le meme format : OK les supprime aussi, Annuler les conserve.

- Calendrier / detail (2026-10-10) : resume de la recurrence sur une ligne pleine largeur sous l horaire, avec la cadence, les reports de week-end et les indications de reunion personnalisee ou de generation arretee.

- Calendrier / recurrence (2026-10-10) : boutons Enregistrer et Supprimer avec une fleche proposant l action sur cette reunion et les suivantes et expliquant son effet. Une nouvelle cadence replanifie les suivantes deja creees en conservant les precedentes et les exceptions. Decocher la recurrence propose d arreter la generation en conservant les rendez-vous existants. La suppression individuelle utilise une confirmation standard ; la suppression collective inclut les suivantes personnalisees, propose de conserver ou supprimer leurs documents et arrete la generation. Annuler une confirmation ne supprime rien. Le choix de sauvegarde reste conserve apres une alerte de disponibilite.

## 2026-10-09

- Calendrier / recurrence (2026-10-09) : les occurrences et leurs documents sont crees dans l horizon choisi des la premiere sauvegarde ou activation de la recurrence. Plus besoin d une seconde edition ni d attendre le prochain cron ; les passages suivants conservent la protection contre les doublons.

- Calendrier / documents recurrents (2026-10-09) : les noms automatiques des PV utilisent la date et l heure de leur propre reunion, y compris apres un deplacement. Correction des anciens noms encore identiques a celui de la reference, sans modifier les noms personnalises ni le contenu des documents. La planification a la cloture suit la meme regle.

- Calendrier / recurrence (2026-10-09) : correction des horaires d une reunion encore modifiable, meme si sa nouvelle heure de fin est passee. Le lien de recurrence est enregistre sans sauvegarder une seconde fois les horaires ; la protection des reunions deja passees avant la modification reste active.

- Calendrier / reunions recurrentes (2026-10-09) : case de recurrence dans la reunion, cadences hebdomadaire, tous les X jours ou mensuelle avec report du week-end, et creation progressive selon l horizon choisi. Chaque seance dispose de ses propres documents et PV, issus du cadre de reference, avec invitations adaptees aux membres des espaces. Les modifications individuelles restent des exceptions ; une modification collective actualise les suivantes sans ecraser leurs documents prepares. Historique des participants conserve et reunions passees protegees. Autre pratique : demander la prochaine date a la cloture du PV, ou la planifier depuis la reunion. Generation et cloture protegees contre les doublons ; migration et seed Docker inclus.

- Organisations (2026-10-09) : correction du depart d un membre bloque par la mise a jour des references DeferredProposal, meme lorsqu un autre admin reste present. Parametres SQL distincts pour conserver les auteurs, validateurs et executants dans l historique ; protection du dernier admin conservee.

- Calendrier / disponibilites (2026-10-09) : seuls les evenements auxquels la personne est invitee directement, par e-mail, par cercle invite ou inscrite occupent sa disponibilite. Creer un evenement ou appartenir a son cercle de classement ne suffit plus. Les autres evenements restent visibles en plus clair dans leurs cercles, sans remonter dans les autres organisations ni dans les exports personnels ICS / CalDAV. Les agendas CalDAV existants sont resynchronises pour retirer les anciens elements non invites.

- Calendrier / exports (2026-10-09) : CalDAV, abonnements ICS et reservations exportent les horaires reels des rendez-vous, sans etendre leur duree aux temps avant/apres. Rappels personnels au debut de la preparation puis 5 minutes avant ; un seul rappel a 5 minutes si la preparation est absente ou plus courte. Les fichiers remis aux visiteurs ont un rappel a 5 minutes, sans les temps personnels de l organisateur. Les plages de disponibilite ne declenchent pas de rappel. Le cache et les jetons CalDAV sont renouveles pour actualiser les agendas deja synchronises.

- Calendrier (2026-10-09) : les temps de preparation et de cloture sont propres a chaque personne et evenement, y compris les invitations par espace. Les invites sans droit de modification disposent d un formulaire limite a leurs temps personnels, avec un recapitulatif en lecture seule. Disponibilites, reservations publiques et exports personnels utilisent ces durees individuelles. Migration des anciennes durees vers le createur de l evenement ; les invites choisissent leurs propres temps.

- Editeurs HTML / dictee (2026-10-09) : le placeholder disparait immediatement apres l insertion d une transcription ou de HTML, sans frappe supplementaire. Les insertions directes signalent aussi leur changement a la sauvegarde, une seule fois.

- Memos / audio OpenAI (2026-10-09) : retrait du vidage anticipe de MediaRecorder avant son arret, qui laissait les fichiers WebM sans taille ni duree finales et provoquait le refus Audio file might be corrupted or unsupported. Validation avec un vrai enregistrement navigateur et le service OpenAI. Detection du format compatible PHP 8.5 sans finfo_close deprecie.

- Super admin (2026-10-09) : le mode super admin actif leve les restrictions Patreon pour l IA, les domaines d organisation et le signalement de bugs, meme sans configuration Patreon locale. La desactivation du mode retablit les controles habituels ; les services IA et GitHub doivent toujours etre configures.

- Memos / dictee IA (2026-10-09) : les actions IA conservent le focus dans Summernote lorsque leurs boutons se desactivent ; leurs infobulles ne bloquent plus les clics. Les erreurs de transcription affichent le message precis du serveur, meme sur une reponse HTTP en erreur. Progression conservee dans le formulaire, resultat dans les notifications partagees.

- IA (2026-10-09) : Mistral rejoint les fournisseurs de texte ; Groq et Mistral rejoignent la transcription audio avec leurs propres adresses, modeles par defaut et format de requete adapte. Le choix Desactive pour le texte retire les outils correspondants et suspend les nouvelles traductions automatiques, en conservant les reglages et les traductions existantes. La transcription conserve son interrupteur independant. Un changement de service exige de saisir explicitement sa cle API.

- IA (2026-10-09) : ajout du choix API compatible avec OpenRouter par defaut et une adresse de base HTTPS modifiable. Le champ apparait uniquement pour ce choix. Les requetes texte et traduction conservent le format Chat Completions et leurs modeles distincts ; une nouvelle destination demande de remplacer explicitement la cle API, sans reutiliser cette cle pour la transcription audio.

- IA (2026-10-09) : onglet separe en Texte et traduction, puis Transcription audio, avec aides ? sur tous les champs. Choix du fournisseur de texte OpenAI ou Claude (Anthropic), modele principal et modele de traduction distincts. La dictee et les memos Telegram utilisent leur propre cle et modele de transcription, avec possibilite de desactivation. Compatibilite avec les anciennes cles conservee, remplacement explicite de la cle lors d un changement de fournisseur, et respect du modele choisi sans substitution automatique.

- Configuration Push (2026-10-09) : retrait du chemin PHP des notifications de l interface. Ce reglage avance reste documente dans .env.example, avec detection automatique par defaut et conservation des valeurs existantes lors des sauvegardes.

- Configuration MCP (2026-10-09) : seule l adresse publique reste dans l interface, avec une aide precisant que la laisser vide desactive MCP et l API REST associee. Les options HTTP local et origines navigateur restent documentees dans .env.example pour les usages avances ; les valeurs configurees sont conservees lors des sauvegardes.

- Configuration serveur (2026-10-09) : SpaceDeck rejoint EtherCalc et Etherpad dans l onglet Documents. Accordeon technique principal encadre avec toute la barre de titre cliquable. Dans les rubriques, fleche avant le titre et aide ? juste apres, avec ouverture au clavier conservee.

- Configuration technique (2026-10-09) : rangement en six rubriques repliees (hebergement, MySQL, connexions et alertes, cles de protection, maintenance, journaux), avec aides ? pour chaque rubrique et chaque champ. Retrait de l import automatique des variables inconnues et des anciens parametres GitHub Projects inutilises ; conservation des autres variables propres a l hebergement. Le chemin PHP des notifications rejoint Push. Les acces MySQL restent verrouilles par defaut.

- Projets (2026-10-09) : un document, indicateur ou tache recurrente lie a plusieurs projets reste obligatoirement visible dans l espace. La case est cochee et verrouillee avec une explication ; les sauvegardes et les listes appliquent aussi cette regle, y compris pour les liaisons existantes. Avec un seul projet, la visibilite redevient modifiable.

- Installation / configuration (2026-10-09) : assistant limite a l adresse publique du site, aux acces MySQL, au compte administrateur et au SMTP de verification. Les integrations se completent ensuite dans l administration du serveur. Le .env initial reprend tous les champs du modele, avec generation des secrets de protection et de chiffrement. Sous les onglets, un accordeon Reglages techniques ferme au depart signale les risques de coupure et de perte d acces aux donnees chiffrees ; les acces MySQL demandent une activation explicite avant modification. Reglages de securite, journaux, push, MCP et variables propres a l hebergement accessibles ensuite, sans exposer les secrets.

- Projets (2026-10-09) : la case Afficher dans l espace utilise le meme affichage en haut a droite des formulaires Documents, Indicateurs et Taches recurrentes, avec une aide partagee et une ligne de separation uniquement quand la case est presente. Le formulaire des indicateurs reprend les sous-titres d identite et de Recurrence des taches recurrentes. Les champs caches ne creent plus de separateur avant la premiere section visible d un formulaire.

- Projets (2026-10-09) : indicateurs et taches recurrentes reprennent la case Afficher dans l espace des documents. Un element lie a un projet est masque dans les listes de l espace par defaut, y compris apres import ; la case reste modifiable dans son formulaire pour l afficher aux deux endroits. Les alertes et les acces depuis le projet sont conserves.

- Parametres serveur (2026-10-09) : reglages generaux toujours visibles au-dessus des onglets GitHub, Patreon, Telegram, Documents (EtherCalc et Etherpad), SpaceDeck, E-mail, IA et Cartographie. Retrait des cadres imbriques et de leur marge. Bulles d aide conservees, secret du webhook Telegram editable sans exposer sa valeur, tests de connexion conserves. Nextcloud et Collabora restent dans les reglages d organisation.

- Soutien (2026-10-09) : retrait de l integration PayPal, des boutons d abonnement et de don, des scripts charges sur chaque page et des champs de configuration et d installation. Le soutien passe par Patreon ; les anciennes cles d environnement sont retirees lors du prochain enregistrement de la configuration serveur.

- IA / Patreon (2026-10-09) : exception pour le createur via PATREON_CREATOR_USER_ID dans la configuration serveur. Un compte Patreon relie dont l identite OAuth correspond exactement peut utiliser l IA sans contribution. Aucun droit Patreon supplementaire demande ; restrictions des autres comptes et des autres avantages conservees.

- Parametres serveur / Patreon (2026-10-09) : aides dans des bulles ? partagees, avec les indications pour retrouver les identifiants et les liens de documentation. L ID utilisateur Patreon du compte relie est affiche en lecture seule dans Mon profil > Patreon pour faciliter la configuration de l acces IA du createur.

- Projets (2026-10-09) : les taches recurrentes utilisent aussi le bouton Creer avec formulaire complet dans un drawer, et la fleche Importer pour le selecteur partage. La creation enregistre la liaison au projet ; la recurrence et la description reutilisent les memes controles que l application Taches recurrentes.

- Projets (2026-10-09) : l onglet Indicateurs propose Creer un indicateur dans le drawer du formulaire complet, et Importer un indicateur via la fleche accolee. L import utilise le selecteur partage sans formulaire reduit ; la creation enregistre aussi la liaison au projet.

- Projets (2026-10-09) : l onglet Documents reprend les actions des evenements. Creer un document ouvre le formulaire complet dans un drawer ; la fleche accolee propose Importer un document dans le selecteur partage, avec recherche et navigation dans la structure, sans onglet de creation.

- Popups (2026-10-09) : aide optionnelle dans une pastille a cote du titre. L explication du selecteur d import d evenements est deplacee dans cette aide pour liberer de la place. Les deux onglets de sources sont conserves et utilisent le style generique des onglets, avec un petit espace au-dessus. Le selecteur espace aussi la liste, l apercu et les boutons avec les composants generiques de formulaire.

- Projets (2026-10-09) : menu Importer un evenement a cote de Creer un evenement. Selection des evenements OMO dans la structure ou des rendez-vous des calendriers externes synchronises, liaison et retrait du projet. Les modifications externes sont suivies ; les rendez-vous a venir disparus sont retires apres une synchronisation reussie. Les evenements deja passes restent documentes localement, meme si le flux ICS ne les fournit plus.

- Decisions (2026-10-09) : revenir au contexte organisation recharge ses decisions locales, sans reprendre le dernier cercle selectionne dans la vue Structure.

- Taches recurrentes (2026-10-09) : fermer la fiche ouverte via la pastille conserve le drawer de l application et revient a la liste, sans rechargement du panneau principal.

- OMO (2026-10-09) : verification periodique des pastilles espacee a 15 minutes pour limiter les requetes serveur. Rafraichissements immediats conserves apres les actions et au retour sur un onglet masque.

- OMO (2026-10-09) : pastille rouge sur Taches recurrentes pour les taches encore non faites en retard et nommement attribuees a la personne connectee. Premiere echeance en retard prioritaire, titre et espace dans l infobulle, decompte des autres taches et de leurs espaces, lien direct vers la premiere fiche. Calcul asynchrone commun aux decisions, actualise apres validation, modification ou archivage.

- Projets (2026-10-09) : les evenements passes restent consultables dans la fiche du projet, sous les evenements planifies, du plus recent au plus ancien, avec les liens et actions habituels.

- OMO (2026-10-09) : calcul asynchrone des decisions invitees encore sans reponse soumise dans tous les espaces de l organisation. Pastille rouge animee directement sur le bouton de l application Decision, y compris dans le menu mobile et apres rechargement de la barre. Infobulle avec le contexte et le nombre d autres decisions, acces direct a la participation. Actualisation apres un vote et en arriere-plan, sans calcul dans le chargement initial ni verrouillage de la session pendant la recherche.

## 2026-10-08

- PV (2026-10-08) : les comparaisons de contenu du chat de relecture separent les paragraphes, listes, cellules et retours a la ligne par des espaces, pour eviter les mots colles et limiter le surlignage au texte modifie. Correction aussi appliquee a l affichage des anciennes entrees.

- Installation OMO (2026-10-08) : detection de l application de l organisation deja installee via getInstalledRelatedApps avant d afficher le bandeau, sans memoire locale de l installation. Apres desinstallation, la proposition peut revenir ; comportement habituel conserve si le navigateur ne prend pas en charge la detection.

- Editeurs HTML (2026-10-08) : les six couleurs de surlignage de la palette commune s adaptent au theme sombre en edition, en lecture et dans la palette. Les anciens contenus sont aussi adaptes a l affichage ; les couleurs enregistrees, les exports et l impression restent conserves.

- Calendrier (2026-10-08) : en vue mensuelle, les evenements avec un document joint restent dans la largeur de leur jour, y compris avec des titres ou des noms de contexte longs. Le raccourci du document reste accessible.

- PV (2026-10-08) : mise en page mobile commune au lien de participation et au volet ouvert depuis le calendrier ou les documents. Ordre du jour complet, points en dessous, timer masque et titre sur toute la largeur ; suppression des defilements internes de l ordre du jour.

- Notifications (2026-10-08) : nom de la personne dans les invitations, changements d horaire ou de lieu, nouvelles propositions, refus et changements de statut des projets. Organisateur indique si l invitation est envoyee par un autre membre ; nouvelle fin et lieu precises. Repli sur l auteur du commentaire si son nom manque, anonymat conserve et changements automatiques de statut identifies.

- PV (2026-10-08) : en relecture, priorite, type, auteur, espace concerne, duree et confidentialite des points sont figes, y compris lors de la sauvegarde. Les corrections du titre et du contenu restent possibles pour l editeur. Onglets d applications masques et ajout ou retrait refuses, y compris lors du passage en relecture sans rechargement.

- Evenements (2026-10-08) : case Journee entiere placee a cote de Debut et Fin. Les deux champs sont grises et non modifiables quand elle est cochee, avec leurs valeurs conservees pour l enregistrement et retablies en decochant.

- PV (2026-10-08) : ajout et import de points masques en relecture. La bulle du nombre de messages ouvre les signalements sur tous les ecrans ; sur mobile, le bouton Signaler des erreurs reste visible sauf lorsque Enregistrer et Annuler sont affiches sur le point en cours d edition.

- Chargements (2026-10-08) : affichage commun centre avec petit indicateur anime, sans cadre arrondi, dans les fiches projets, evenements, documents, processus, indicateurs, taches recurrentes, parametres et fenetres partagees. Les editeurs de documents, decisions et parametres utilisent aussi cet affichage quand les squelettes generaux sont disponibles.

- Projets (2026-10-08) : correction de l ajout d evenement, dont l initialisation echouait avec le nouveau selecteur de contexte et affichait a tort le titre Documents. Filtrage des modeles conserve et message d attente commun Chargement... pour les fiches et leurs contenus.

- Projets (2026-10-08) : indicateur de chargement discret sans cadre et bouton Actualiser en cas d erreur pour relancer le chargement de la fiche ouverte.

- E-mails (2026-10-08) : logo et banniere de l organisation convertis en URL completes dans les invitations aux PV et les e-mails de decision, pour permettre leur chargement depuis les lecteurs de messagerie.

- PV (2026-10-08) : apres un envoi d invitations reussi, le bouton Envoyer est grise avec une infobulle indiquant que le message a deja ete envoye. Modifier le texte ou les destinataires permet un nouvel envoi.

- PV (2026-10-08) : le bouton Ajouter un point conserve ses quatre coins arrondis lorsqu aucun menu ne lui est accole.

- PV (2026-10-08) : correction du bouton Ajouter un point masque pour l editeur utilisant son lien individuel sans connexion, y compris apres actualisation et reprise de la main.

- PV (2026-10-08) : le lien individuel d un editeur autorise aussi le tri, le deplacement des points et la creation, le renommage et la suppression des groupes sans connexion au compte. Les commandes Passer la main, Prendre la main et Reprendre la main utilisent les droits actuels du destinataire sur ce PV ; les options restent disponibles apres actualisation.

- PV (2026-10-08) : le lien de participation conserve les outils habituels de l editeur connecte a son compte OMO. Sans connexion, les commandes disponibles sont limitees aux droits du destinataire sur la reunion.

- PV (2026-10-08) : page publique de participation adaptee au mobile, avec ordre du jour complet en haut, points en dessous et defilement de toute la page. Timer masque sur petit ecran et titre de reunion sur toute la largeur ; fonctions d edition conservees.

- PV (2026-10-08) : les documents inseres dans les points visibles s ouvrent en lecture seule depuis le lien public de participation, y compris avec un lien direct #documents-d. Cet acces reste limite a la reunion sans rendre les documents publics ; les liens expires et les documents indisponibles affichent une explication. Les fichiers joints peuvent etre telecharges via le meme acces. Le clic sur une reference ouvre directement le document sans activer l editeur du point pour son auteur.

- PV (2026-10-08) : les invitations figurent desormais dans les messages envoyes de la topbar, avec le sujet, le texte, les destinataires selectionnes et le resultat individuel. L historique est cree avant l envoi ; les echecs et resultats incertains sont conserves sans relance automatique.

- PV (2026-10-08) : le nombre de destinataires des invitations se deplie pour afficher les noms et adresses avec des cases cochees par defaut. Seules les personnes selectionnees recoivent le message et leur lien individuel ; le compteur suit la selection et un envoi sans destinataire est refuse.

- Calendrier (2026-10-08) : les invitations externes par e-mail sans agenda accessible ne produisent plus de ligne A verifier lors de la sauvegarde. Les conflits des membres et les problemes de lecture de leurs calendriers restent signales.

- Mise a jour (2026-10-08) : la sauvegarde de transition vers le stockage partage conserve le lien img/upload sans traverser ses fichiers, meme si une ancienne version suivait encore son .htaccess. Git ignore desormais aussi le lien lui-meme. La liste des problemes masque les fichiers non suivis sans conflit et compte uniquement les fichiers affiches.

- PV (2026-10-08) : boutons Enregistrer et Annuler des la premiere modification d un point. Annuler restaure le contenu et les champs du debut de l edition. Le passage dans un autre point sauvegarde les modifications ; les popups et les pertes de focus hors des points ne declenchent pas de sauvegarde. Un echec conserve le brouillon et affiche une notification.

## 2026-10-07

- Mise a jour (2026-10-07) : retrait du fichier versionne img/upload/.htaccess, qui pouvait remplacer un lien vers le stockage partage lors d une mise a jour forcee. Les protections des images restent dans le .htaccess racine. Les mises a jour suivantes refusent tout fichier distant sous img/upload, meme en mode force.

- Connexion (2026-10-07) : verification de AUTH_PUBLIC_URL avant la creation et l envoi d un code. Une configuration absente ou invalide produit un message explicite et un diagnostic serveur, au lieu d une erreur 500 sans explication. Chaque environnement heberge doit definir son origine HTTPS publique dans son .env.

- Team (2026-10-07) : textes d aide au remplacement admin, obligatoire ou facultatif, regroupes dans une capsule ? a cote du select. Case du pilote de contexte alignee en haut pour rester stable quand le choix du successeur apparait.

- Contexte (2026-10-07) : action Plein ecran dans le menu de GetOrg pour toute la zone au-dessus du navigateur miniature, centree sur 1200 px maximum. Menu harmonise avec les autres applications, accessible sur mobile et en lecture seule ; retour par le menu, Echap ou la croix.

- Team (2026-10-07) : choix du remplacement admin sur la meme ligne dans un select, avec les membres du contexte en premier puis les autres membres de l organisation. Un successeur externe au contexte y est affecte comme admin a la sauvegarde. Le dernier admin doit etre remplace si d autres membres restent ; sans autre membre, le remplacement reste facultatif meme si l organisation propose des candidats.

- Team (2026-10-07) : statut admin des roles et cercles gere dans l edition de l affectation, avec case masquee si le maximum est zero. Choix des admins a remplacer au maximum, ou des successeurs au minimum ; les personnes remplacees restent membres. Sans successeur disponible, le poste peut rester vacant. Sauvegarde des affectations et remplacements en une seule operation.

- Team (2026-10-07) : action Editer l affectation visible pour les membres issus des roles d un cercle quand leurs affectations sont modifiables, notamment en mode admin d organisation. Le droit d edition seul suffit a afficher le menu, sans accorder les actions de suppression ou de gestion des admins.

- Proprietes (2026-10-07) : icone Plein ecran compacte et sans fond au repos en fin de ligne de mise a jour dans GetOrg, avec fond gris au survol. Affichage de la propriete seule, centre et limite a 1200 px avec fond lateral discret et ombre legere ; pleine largeur sur mobile, defilement, retour par Echap et croix de fermeture. Liens et details interactifs conserves.

- Team (2026-10-07) : edition des affectations des membres de cercle issus de roles corrigee. Le formulaire propose les roles modifiables au lieu de chercher un lien direct inexistant ; retour a la vue Team du cercle apres sauvegarde.

- Team (2026-10-07) : menu des actions disponible en bout de ligne dans la vue compacte, avec les memes actions et droits que sur les fiches. Confirmations avec le nom du membre dans les deux vues.

- Team (2026-10-07) : fiches de largeur souple entre 220 et 320 px, identique sur toutes les lignes, y compris la derniere ligne incomplete. Adaptation a la largeur disponible sans etirement au-dela du maximum.

- E-mails (2026-10-07) : liste des destinataires en superposition sous le champ A, sans deplacer le libelle, l objet ni le message. Fermeture par clic exterieur ou touche Echap.

- E-mails (2026-10-07) : champs De et A cote a cote dans la popup de redaction, avec retour automatique sur deux lignes sur les petits ecrans.

- Profils (2026-10-07) : listes des roles enrichies du statut admin selon le lexique de l organisation et du focus de chaque affectation, sur la meme ligne avec des tirets longs.

- E-mails (2026-10-07) : corps du message sur toute la hauteur disponible, avec defilement interne et taille stable au focus. Expediteur et adresse de reponse regroupes au-dessus des destinataires ; champ Objet avec le style classique des formulaires.

- E-mails (2026-10-07) : expediteur technique configurable via MAIL_FROM, avec noreply sur le domaine SMTP par defaut. Plus de repli sur l adresse personnelle du membre ; Reply-To conserve pour lui adresser les reponses, y compris via MCP et les envois en arriere-plan.

- E-mails (2026-10-07) : popups repensees comme un espace e-mail, avec dossier Envoyes compact, apercu du texte, lecture du message et suivi detaille repliable. Redaction avec Summernote au focus ; mise en forme conservee dans les envois et l historique, avec version texte pour les clients e-mail.

- Import et modeles (2026-10-07) : reprise du lexique, des applications (activation, ordre et parametres), des vues et tableaux de bord par modele et type de holon. Sans mapping, restauration des reglages enregistres dans l archive ; avec mapping, priorite au modele choisi. Les nouveaux exports incluent ces reglages.

- E-mails (2026-10-07) : envoi accessible a tout membre actif de l organisation, sans role administrateur ni appartenance au contexte. Meme controle dans le formulaire, MCP et le traitement des envois ; acces aux objets et controles des destinataires conserves. Separations gris clair entre Aide, Mail et Notifications dans la barre du haut.

- Indicateurs (2026-10-07) : vue compacte mobile avec contexte sur une ligne, derniere valeur mise en avant a cote de sa date, graphiques de hauteur limitee et menu en haut a droite. Presentation commune aux indicateurs simples et groupes.

- E-mails (2026-10-07) : icone Mail a cote de la cloche et popup des 30 derniers envois du compte dans l organisation courante. Origine Agent IA (MCP) ou OMO, sujet, contenu, destinataires et statuts consultables ; acces limite a l expediteur membre actif. Les traces dont le contenu a ete nettoye apres 30 jours sont signalees comme expirees.

- Taches recurrentes (2026-10-07) : presentation mobile compacte avec titre lisible, responsable et recurrence regroupes, etat et validation sur une meme ligne, menu en haut a droite. Description complete accessible dans la fiche.

- Listes (2026-10-07) : marges laterales communes de 12 px pour les indicateurs, taches recurrentes et autres listes des applications, sur ordinateur et mobile. Bandeaux de groupe conserves sur toute la largeur, sans cumul de marges dans les listes integrees aux fiches.

- Sous-drawers (2026-10-07) : fermeture par une croix commune dans toutes les applications, apercus et editeurs imbriques, y compris les documents EasyMEMO. Libelles accessibles, infobulles et traductions conserves.

- Projets (2026-10-07) : action Envoyer un e-mail deplacee dans le menu vertical de la fiche, bouton Discussion raccourci en Chat et fermeture par une croix tout a droite, avec libelle accessible et infobulle.

- Activites (2026-10-07) : bandeaux de frequence sur toute la largeur de la vue, avec marges laterales conservees pour les fiches. Parametre commun pour les marges des tableaux de listes structurees.

- Structure (2026-10-07) : listes de projets des proprietes triees par importance strategique calculee decroissante, puis par priorite decroissante, y compris les projets herites et les sous-projets deployes.

- Documents (2026-10-07) : le bouton Nouveau conserve ses arrondis a droite lorsqu aucun bouton de modeles ne lui est accole.

- Regles (2026-10-07) : les dates de requestionnement et d echeance utilisent le format natif du navigateur dans les formulaires de creation, de modification et les propositions. Saisie au clavier, calendrier et stockage des dates conserves.

- Team et e-mails (2026-10-07) : action Envoyer un e-mail integree au menu vertical des actions. Liste compacte de destinataires cochables, nom et adresse sur une ligne ; Tout cocher / Tout decocher a cote du compteur dynamique. Selection vide bloquee et destinataires controles cote serveur ; droits, anti-doublons et suivi d envoi conserves.

- Menu responsive (2026-10-07) : les taches recurrentes regroupent Ajouter, Plein ecran et Voir les archives dans un seul menu vertical. Les groupes d actions suivent le seuil du menu de leur en-tete, sans second bouton imbrique.

- Taches recurrentes (2026-10-07) : menu des actions ancre sous son bouton, avec un ecart de 6 px et un alignement a droite conserve dans la vue responsive.

- Archives (2026-10-07) : entree Voir les archives dans les menus des indicateurs et des taches recurrentes. Classement par date d archivage, respect de la portee, de l attribution et de la recherche ; consultation des fiches, valeurs et historiques en lecture seule.

- Applications (2026-10-07) : menu vertical commun avec Plein ecran sur les vues des applications et le tableau de pilotage, y compris sans droits de modification. Action integree aux menus existants des projets, du calendrier, des indicateurs et de la structure. Echap et Quitter le plein ecran restaurent la vue ; filtres, sous-fiches, fenetres et notifications restent utilisables.

- Actions des applications (2026-10-07) : menu vertical place en dernier, tout a droite des boutons, avec un espacement commun de 12 px et le meme ordre dans les menus responsive.

- Projets (2026-10-07) : option Plein ecran dans le menu de la vue, sortie avec Echap ou le menu. Mode conserve lors des changements de filtres et de vue ; details, fenetres et notifications restent accessibles.

- Organisations (2026-10-07) : les erreurs des actions Quitter, Supprimer et Partager comme modele sont affichees dans la notification commune de l annuaire, notamment le refus de depart du dernier administrateur.

- Organisation de demo (2026-10-07) : migrations et scripts de creation de La Passerelle retires des fichiers a publier. Transfert par export/import uniquement ; organisation locale et archives ZIP conservees.

- Import ZIP (2026-10-07) : droits du repertoire local des images corriges pour le compte du serveur web. Diagnostic explicite si le stockage est inaccessible ; test complet d import protege contre une execution root qui rendrait les imports web impossibles.

- Reglement (2026-10-07) : reference de chaque regle calculee sur l arborescence globale des holons, avec ordre alphabetique et sans doublons entre regles et sections. Meme reference dans tous les contextes, tris, regroupements et sur le tableau de bord ; recalcul sans trous apres suppression. Les sections par autorite affichent leur nom seul.

- Export/import (2026-10-07) : ZIP avec JSON, photos de profil, images des holons, logo et banniere de l organisation. Images locales verifiees et dedupliquees ; anciens JSON toujours acceptes. Competences, equipes et suivis des projets, parametres et groupes d indicateurs preserves. Option Importer comme jeu de role : decalage commun des dates selon le nombre de jours depuis l export, sans modifier les dates du fichier exporte.

- Indicateurs (2026-10-07) : colonne En charge avec espace puis personne ; imports avec la mention Importe puis l origine ; groupes avec leurs origines sans doublons. Nombre de valeurs retire de la liste et des cartes. Cartes avec les deux lignes d attribution en haut, puis le titre sur toute la largeur sous le menu d actions.

- Taches recurrentes (2026-10-07) : description sur toute la largeur des quatre colonnes, limitee a une ligne avec points de suspension et espacement resserre. Jour de recurrence au-dessus de l echeance ; colonne En charge avec l espace en premiere ligne et la personne en dessous, sans repetition sous le titre.

- Organisation (2026-10-07) : nom court et nom complet facultatif editables sur le holon Organisation, avec sauvegarde et suivi des modifications non enregistrees. Le champ shortname des parametres est affiche comme Identifiant URL pour le distinguer du nom court du holon.

- La Passerelle (2026-10-07) : dates de debut et de fin pour les 181 projets, sur une saison de demonstration de septembre 2026 a juin 2027. Concert en novembre, portes ouvertes fin novembre, camp en fevrier et chantiers de fond au printemps. Les 18 projets Un jour passent en Pret pour permettre leur planification ; les autres statuts sont conserves. Periodes enfants incluses dans celles des parents, echeances apres reexamen des blocages, historique natif et migration rejouable verifies.

- Navigation OMO (2026-10-07) : le fil d'Ariane de getOrg.php affiche les noms courts des holons. Capsule du numero de holon deplacee en bas de la fiche, apres les espaces rattaches, avec copie du lien conservee.

- 2026-10-07 : Scrutins : les deux boutons Confirmer et Annuler d une date deviennent inaccessibles une fois le choix enregistre, immediatement et apres rechargement. Les dates encore en option restent disponibles.

## 2026-10-06

- La Passerelle (2026-10-06) : missions et contributions clarifiees pour les 60 roles et 9 cercles, avec une mission globale explicite. 271 attendus formules comme livrables ou services avec leurs destinataires ; noms courts et noms longs pour les fiches. Valeurs effectives des roles herites verifiees, hierarchie, modeles, autorites et autres proprietes preserves. Migration 14 ciblee, historique et rejeu sans duplication controles.

- La Passerelle (2026-10-06) : revue de coherence de l organisation 828. Parcours fictifs concrets pour 69 competences de 20 membres ; 55 routines precisees et 9 archives ; 62 indicateurs avec consignes de collecte et 3 archives. Intentions et consignes des 54 regles clarifiees, 15 portees adaptees. Revue de 46 projets dont 23 liens parent corriges, criteres de fin et etude d opportunite du label ; 181 projets conserves. Historique et donnees fictives preserves, migration 13 ciblee et rejouable verifiee.

- La Passerelle (2026-10-06) : quatre projets strategiques au niveau d Ancrage pour la participation des publics, l autonomie et les liens entre generations, la qualite de l accueil et la perennite du centre. Douze strategies de cercle et l etude energetique rattachees, soit 13 liens directs et 163 contributions en cascade. Responsabilite confiee aux Operations, importance maximale et aucun calendrier impose ; hierarchie existante conservee, historique, calcul d importance, affichage natif et migration ciblee et rejouable verifies.

- La Passerelle (2026-10-06) : 12 projets strategiques rattaches aux sept cercles sous Ancrage, avec responsables, descriptions des resultats et importance maximale. 162 projets contribuent aux axes par 73 rattachements de tetes de chaine et 89 contributions en cascade ; tous les liens existants entre roles et cercles conserves. Trois projets sans contribution concrete restent hors des axes. Historique, importance calculee, affichage natif et migration ciblee et rejouable verifies.

- La Passerelle (2026-10-06) : selection de 5 ou 6 indicateurs existants dans chacun des sept cercles sous Ancrage, visibles dans 4 ou 5 vues locales. 22 imports directs et 8 graphiques a courbes superposees, avec unites et periodes compatibles ; 40 sources au total, sans nouveau releve ni nouvel indicateur. Sources des roles conservees, affichage et permissions verifies, migration ciblee et rejouable.

- La Passerelle (2026-10-06) : 65 indicateurs dans 31 roles des cercles sous Ancrage, avec une repartition de 0 a 5 selon les missions. Sources, calculs, unites, frequences et limites documentes dans chaque fiche ; questionnaire d accueil des artistes et taux de reponse. Responsables issus des roles, 390 releves fictifs et reperes de demonstration, graphiques natifs verifies et migration ciblee et rejouable.

- La Passerelle (2026-10-06) : historique fictif de 5 ou 6 occurrences passees pour chacune des 64 taches recurrentes, soit 352 occurrences (260 faites a temps, 40 en retard et 52 manquees). Dates de creation reculees selon les frequences, validations attribuees aux responsables des roles, affichage natif de la regularite et migration ciblee et rejouable.

- La Passerelle (2026-10-06) : 64 taches recurrentes dans les roles des cercles sous Ancrage, de 0 a 5 par role avec une moyenne de 2. Frequences hebdomadaires, mensuelles, trimestrielles, semestrielles et annuelles, responsables issus des roles et fenetres d anticipation adaptees. Migration ciblee et rejouable ; projets et controles existants conserves.

- La Passerelle (2026-10-06) : 20 prochaines actions ajoutees comme sous-projets dans le meme role que leur parent, sans dates de planification supplementaires. Les 165 projets sont confies a 19 membres actifs selon leurs roles, puis leurs competences, specialites et affinites declarees. Maximum de 10 projets par role conserve ; historique des responsabilites et migrations ciblees et rejouables.

- La Passerelle (2026-10-06) : 70 rattachements entre projets pour relier les activites et leurs contributions, dont 16 entre cercles differents. Chaines de concert, portes ouvertes, camp, cuisine, maintenance, communication et finances ; roles, statuts et dates conserves, importance calculee mise a jour et historique du rattachement. Migration ciblee et rejouable pour l organisation 828.

- La Passerelle (2026-10-06) : 145 projets fictifs dans les 32 roles des cercles sous Ancrage, avec 1 a 10 projets par role, tailles et niveaux varies, cinq statuts et motifs de blocage. Titres et descriptions reutilisables sans dates precises ; seuls les debuts, clotures et reexamens requis sont dates. Migration ciblee et rejouable pour l organisation 828, sans projets pour les roles structurels, le CA ou les roles directs d Ancrage.

- Securite (2026-10-06) : recuperation de compte a jeton hache, expire et usage unique ; profils limites aux champs autorises ; controle CSRF partage et isolation de l ancienne route Circle ; uploads image reencodes ; webhook Telegram authentifie ; injections de scripts et textarea corrigees ; revocation des acces apres changement de mot de passe ou TOTP ; services Docker auxiliaires limites a la machine locale. Migrations SQL et reglages avant publication documentes dans docs/SECURITY-HARDENING-2026-10-06.txt.

- 2026-10-06 : Surveillance : endpoint public /omo/health.php pour verifier la connexion et une requete de lecture MySQL, sans session ni maintenance. Reponse JSON minimale, HTTP 200 si la base repond ou 503 en cas d echec, sans cache ni details techniques publics.

- 2026-10-06 : Accueil OMO2 (index2.php) : lien Disponibilite du service dans le footer vers le suivi public UptimeRobot, ouvert dans un nouvel onglet.

- 2026-10-06 : Calendrier : sauvegarde sans nouvelle verification des conflits si les dates, le mode journee entiere et les temps de preparation/cloture sont inchanges. Actualisation des agendas limitee a trois secondes pour la sauvegarde ; un cache incomplet n impose plus de confirmation et signale les donnees disponibles par un avertissement dans la topbar. Les conflits detectes restent soumis a confirmation.

- 2026-10-06 : Profils : bouton Prendre rendez-vous dans l onglet Disponibilites lorsque la reservation est active, ouvrant la page publique dans une nouvelle fenetre.

- 2026-10-06 : Documents : le formulaire ouvert depuis le module Documents garde aussi un seul bouton Annuler dans l entete, a la place de Fermer, meme quand la liste initialise le panneau avant l editeur. Annuler une modification recharge correctement la fiche et ses actions.

- 2026-10-06 : FAQ : rattachement affiche comme Espace, avec tous les espaces autorises a la creation et controle des droits sur la destination lors de l enregistrement. Champs et boutons de structure correctement accoles dans adminEdit. Projets : une seule action Annuler dans l entete des formulaires, a la place de Fermer, y compris pour les documents crees depuis un projet.

- 2026-10-06 : Espaces : meme selecteur avec nom seul et bouton de structure pour les tensions, les etapes/activites de checklist et le rattachement des FAQ. Regles de selection propres a chaque action conservees ; dans les FAQ, un changement d organisation renouvelle les destinations proposees et efface une selection devenue incompatible.

- 2026-10-06 : Calendrier : le champ de l espace associe affiche uniquement son nom des l ouverture du formulaire, sans le chemin des espaces englobants.

- 2026-10-06 : Evenements et projets : choix de l espace associe via un petit bouton avec l icone de structure accole au champ, ouvrant la carte partagee en popup avec uniquement les destinations autorisees a la creation selectionnables. Les espaces englobants restent cliquables pour le zoom sans changer la selection. Conservation de l espace actuel en edition et controle frais des droits cote serveur lors d un changement d espace, meme pour le proprietaire d un projet.

- 2026-10-06 : Calendrier : raccourci vers le document associe place en haut a droite dans les vues mois, semaine, jour et liste, visible sur la premiere ligne meme pour un rendez-vous de 30 minutes.

- 2026-10-06 : Prise de rendez-vous : les temps de preparation et de cloture peuvent deborder sur les pauses et hors des horaires d ouverture ; le rendez-vous reste dans les horaires autorises et les conflits reels restent bloquants sur toute la duree occupee. Sur mobile, choisir un jour amene le focus et fait defiler vers les creneaux horaires.

- 2026-10-06 : Calendrier : bouton Editer pour les evenements importes CalDAV et ICS, limite aux temps de preparation et de cloture. Durees locales conservees lors des synchronisations, y compris une remise a zero, et prises en compte dans les disponibilites et la prise de rendez-vous sans modifier l agenda source.

- 2026-10-06 : Calendrier : temps de preparation et de cloture lies aux rendez-vous et deduits des disponibilites. Activation dans le formulaire de date, durees predefinies de 15 minutes a 4h et valeurs par defaut pour la prise de rendez-vous ; conservation des durees existantes et de la synchronisation des agendas externes. Plages hachurees sans texte en semaine/jour, rendez-vous avec coins droits et arrondis uniquement aux bords exterieurs des plages avant/apres.

- 2026-10-06 : Calendrier : les plages de 15 minutes gardent leur hauteur reelle, bordures comprises, sans recouvrir le texte du rendez-vous adjacent.

## 2026-10-05

- 2026-10-05 : Documents : la portee d edition du document autorise son contenu independamment du droit de modifier ses informations. Le bouton Editer reste disponible avec titre, description, tags et portees grises sans droit de gestion. Meme separation pour Memo, PAD, tableur, tableau blanc et Collabora ; les informations sont preservees cote serveur, meme dans une requete modifiee.

- 2026-10-05 : Export-import d organisation : conservation des visibilites de lecture et d edition des documents et PV, avec remappage de leurs cibles et du proprietaire des PV. Une portee absente utilise le role du document (ou son cercle) ; une cible invalide reste privee avec avertissement. Compatibilite conservee avec les anciennes visibilites numeriques OMO 1.

- 2026-10-05 : Calendrier : les evenements importes marques libres et les plages des calendriers de disponibilite se distinguent par de larges hachures diagonales semi-transparentes dans les vues mois, semaine, jour et liste. Une infobulle indique qu ils ne bloquent pas les disponibilites.

- 2026-10-05 : Scrutins : passer en elaboration ou en evaluation sans date planifiee demarre la phase immediatement, sans demande de confirmation. La confirmation reste reservee aux dates de debut futures.

- 2026-10-05 : Droits : les membres de roles places dans des groupes, meme imbriques, recoivent les permissions de membre du cercle contenant et de ses modeles. Les roles admin du parent traversent aussi les groupes transparents ; les profils admin, collectif et pouvoirs etendus restent distincts. Le cache des droits est renouvele pour les sessions existantes.

- 2026-10-05 : Scrutins : visibilite et statut restent visibles ; deux cases permettent d ouvrir les dates des phases d elaboration et d evaluation, avec une aide explicative. Les dates s affichent a cote sur ordinateur et en dessous sur telephone. Correction de l initialisation des composants dans les panneaux charges dynamiquement ; les dates saisies sont conservees quand on replie une phase. Le helper de planification est charge aussi avant le choix de la methode pour eviter une erreur fatale a la creation.

- 2026-10-05 : API REST et MCP : creation et modification partielle de projets, decouverte des espaces autorises, lecture structuree et consentement projects:write. Les agents demandent les choix manquants (parent, responsable, statut, importance, priorite, dates) ; un blocage exige motif et date de reexamen. Regles natives de planification, historique et notifications conserves, protection contre doublons et modifications concurrentes. Formats et parcours dans OpenAPI et /developer/.

- 2026-10-05 : Consignes e-mail REST/MCP : presenter les destinataires, leur nombre, le sujet et le message integral pour validation explicite avant tout envoi ou mise en file. Adapter le texte au public ; faire revalider une version modifiee. La validation deja obtenue reste valable pour un envoi inchange et ses reessais. Consigne partagee entre les instructions MCP, les descriptions des outils et OpenAPI.

- 2026-10-05 : Consignes API/MCP aux agents : demander la destination d une creation et la methode du scrutin lorsqu elles ne sont pas specifiees, ainsi que les autres informations necessaires ou ambigues. Aucun choix implicite base sur la page ouverte ou le premier espace autorise. Consigne commune aux instructions MCP et aux descriptions des outils REST/MCP.

- 2026-10-05 : Memos : selecteur de documents partage avec les PV, navigation par cercles de holons, portees Local / Enfants directs / Descendants et recherche textuelle combinee. Seuls les Memos visibles sont proposes, en excluant le document en cours ; insertion et modification des references conservent le curseur.

- 2026-10-05 : Memos : les blocs documents integres affichent le meme bouton + au survol que les PV pour creer une ligne editable avant, apres ou entre deux blocs colles. Le curseur rejoint la nouvelle ligne pour continuer la saisie, y compris au debut et a la fin du document.

- 2026-10-05 : Fonctions IA : controle commun dans les documents, les PV, la gouvernance, la FAQ et Telegram. Configuration IA requise ; si Patreon est configure, compte connecte avec abonnement actif et montant strictement superieur a zero, y compris pour les administrateurs. Une configuration Patreon incomplete ne contourne plus ce controle. Les traductions automatiques de l interface restent independantes de Patreon.

- 2026-10-05 : Champs HTML : ouvrir puis quitter Summernote sans modifier le contenu ne declenche plus de notification de changement et laisse Enregistrer inactif. La saisie et la mise en forme restent detectees, sans notification repetee a la perte de focus ; les rafraichissements silencieux des ressources restent silencieux.

- 2026-10-05 : Champs HTML : au clic dans la div editable, Summernote conserve le curseur au caractere choisi, y compris apres chargement de l editeur et dans le texte mis en forme, sans modifier le defilement.

- 2026-10-05 : Champs HTML : passage entre div editable et Summernote sans saut de defilement de la page ou des panneaux. La hauteur est limitee des la creation de l editeur ; le defilement du contenu et le bloc insere restent en place au retour du focus.

- 2026-10-05 : Champs HTML : les espaces de la barre d outils conservent le focus et le curseur. Apres insertion d une ressource (document, projet, decision, etc.), retour du focus juste apres le bloc, avec un paragraphe editable cree si necessaire pour continuer la saisie.

- 2026-10-05 : API REST et MCP : lien public personnel de prise de rendez-vous disponible dans user.meeting_booking_url a la connexion et dans les fiches, listes et lectures de membres. Valeur null pour un profil absent, desactive ou sans calendrier de destination valide ; aucune configuration privee exposee. Descriptions et schemas expliquant comment partager le lien par e-mail via le module existant.

- 2026-10-05 : API REST et MCP : creation atomique de scrutins (vote, jugement majoritaire, consentement), question, propositions texte ou date, periodes d elaboration et d evaluation et invitations natives. Les propositions datees reservent des evenements provisoires. Decouverte des espaces autorises, consentement decisions:create, protection contre les doublons et liens interne/public pour l envoi aux participants avec le module e-mail existant. Formats de retour disponibles dans OpenAPI et /developer/.

- 2026-10-05 : Champs HTML vides : le placeholder et les infobulles Summernote laissent passer les clics vers le contenu editable, pour conserver le focus et eviter un retour intempestif a la div.

- 2026-10-05 : Champs HTML partages : div editable par defaut, Summernote au focus puis retour a la div en quittant le champ, dans OMO et adminEdit. Hauteur minimale commune de trois lignes, adaptation au contenu et plafond de 70 % de l ecran avec defilement. Les profils de barre d outils, le mode source, les insertions asynchrones des PV et la sauvegarde des formulaires sont conserves.

- 2026-10-05 : Propositions de dates : champs plus compacts et case "Sur plusieurs jours" alignee avec la saisie dans les deux modes sur ordinateur ; disposition empilee sur mobile.

- 2026-10-05 : Propositions de dates : option desactivee par defaut, saisie d une date avec deux heures et case "Sur plusieurs jours" pour un debut et une fin complets. Affichage adapte aux creneaux sur un ou plusieurs jours, sans changement du stockage en base.

- 2026-10-05 : Decisions : les descriptions des propositions dans Gerer restent des blocs editables legers. Summernote est initialise au focus, puis detruit quand on quitte le champ ; sa barre d outils, ses dialogues et le surlignage restent utilisables. La mise en forme et les valeurs non ouvertes sont conservees a la sauvegarde.

## 2026-10-04

- 2026-10-04 : Performances Structure, PV et gouvernance : suppression du diagnostic de permissions inutilise, catalogues de ressources charges a l ouverture de leur selecteur, lecture des arbres par lots avec objets hydrates et mutualisation des calculs de droits pendant le rendu. Les instantanes de holons evitent les catalogues inutiles. Les lectures de proprietes heritees conservent le cache de lecture ; les ecritures et lectures verrouillantes l invalident. Tests de parite des donnees, droits et chargement asynchrone inclus.

- 2026-10-04 : API REST : formats de retour documentés pour les 17 opérations, avec champs imbriqués, types, valeurs nulles, variantes et exemples JSON fictifs. Contrats communs à OpenAPI et /developer/ ; la page présente les données retournées et les cas métier particuliers plutôt qu’une liste de codes HTTP standards. Vérification des contrats sur les réponses réelles des tests.

- 2026-10-04 : Documentation développeurs : un clic dans l’index conserve la fonction choisie sélectionnée pendant le défilement vers sa section. La synchronisation reprend à la fin du défilement, avec une détection de secours pour les navigateurs sans événement scrollend.

- 2026-10-04 : Documentation développeurs publique sous /developer/ : référence des routes REST générée depuis OpenAPI, connexion OAuth, schémas, index filtrable et navigation par fonction, adaptés au mobile. L’index de gauche défile indépendamment et garde automatiquement la fonction sélectionnée visible, avec un défilement fluide qui respecte la préférence de réduction des animations. Accents, apostrophes et ponctuation française corrigés. Aucun registre de fonctions dupliqué.

- 2026-10-04 : API REST v1 : les 17 operations MCP sont accessibles sous /api/v1 avec les memes jetons OAuth, permissions et cles de reessai. Registre, validation et execution mutualises ; specification OpenAPI generee et tests HTTP de parite, creation et isolation.

## 2026-10-03

- 2026-10-03 : E-mails MCP : envoi direct a un ou plusieurs membres choisis de l organisation, ou a tous ses membres actifs, sans reunion ni holon requis. Selection par user_ids dans la previsualisation et l envoi, adresses propres a l organisation, deduplication et verification de l adhesion avant livraison. Consentement mail:send et suivi existants reutilises.

- 2026-10-03 : Propositions : option "Date et horaire" dans les parametres du vote, du consentement et du jugement majoritaire, au meme niveau que titre, description et URL. Desactiver les dates annule leurs reservations. Saisie compacte du creneau et cartes de dates avec jour, horaires, fuseau, statut et actions de confirmation/annulation.

- 2026-10-03 : Sondages de dates : plages horaires facultatives par proposition, evenements en option avec les invites de la decision et synchronisation ICS/CalDAV. Les bulletins soumis liberent les dates refusees. Une decision confirme la date gagnante et annule les autres ; les egalites restent en option. Apres une consultation, le gestionnaire peut confirmer ou annuler chaque date depuis les propositions.

- 2026-10-03 : Calendrier MCP : disponibilites des membres et creneaux communs calcules comme dans le profil, avec evenements OMO, calendriers importes, plages d ouverture et horaires personnels. Aucun titre prive n est expose ; les donnees externes incompletes sont signalees. Creation d evenements dans les holons autorises, consentement events:create, invites par defaut ou explicites, avertissement avant creation en cas de conflit, reessais sans doublons et migration SQL/Docker.

- 2026-10-03 : Identite MCP : nom OpenMyOrganization, description, site omo2.org et logo fournis aux clients lors de la connexion. Logo optimise en 256 x 256 pixels ; nom harmonise dans les metadonnees OAuth.

- 2026-10-03 : Invites MCP : les listes, recherches et fiches de reunions incluent effective_invitees, les personnes invitees directement ou via un holon, sans doublons. Statuts et eligibilite e-mail restent distincts ; les grandes listes fournissent une suite paginee. Les droits de consultation sont conserves.

- 2026-10-03 : Adhesions en attente : vignettes en noir et blanc et contour pointille dans getOrg, les listes Team et la carte. La transparence supplementaire a ete retiree pour garder une bonne lisibilite. La presentation suit l adhesion et les affectations dans l organisation affichee, independamment du compte global et des autres organisations. Le statut "a inviter" est egalement signale dans la barre de structure. Les filtres d envoi d e-mails sont conserves.

- 2026-10-03 : Memos MCP : installation des dependances Composer lors du deploiement Dev, erreur explicite si le convertisseur Markdown manque et verification de la creation/relecture des Memos texte, HTML et Markdown. L agent doit confirmer le contenu sauvegarde et fournir le lien du document.

- 2026-10-03 : Invites MCP : l enumeration des reunions reprend le perimetre natif OMO, independamment des cases de presence. Rafraichir les appartenances ne change plus ce perimetre ; les contacts references et les destinataires autorises sont distingues par mail_eligible.

- 2026-10-03 : Documentation MCP : acces direct a la fonction e-mail, exemples de demandes et parcours complet pour envoyer un rappel aux invites d une reunion, avec consentement requis, suivi et limites de selection des destinataires.

- 2026-10-03 : Popup e-mail OMO : formulaire compact aligne sur les nouveaux indicateurs, destinataires reels dans une liste repliable, champs pleine largeur et actions en bas. Suppression du titre en double et des explications techniques ; suivi limite aux compteurs utiles.

- 2026-10-03 : MCP : nouvelle fiche membre avec roles, types de holons et navigation vers ses projets, documents, reunions et autres objets accessibles. Recherche des noms dans les deux ordres, appartenances effectives aux holons et filtres par invitation/participation. Les prochaines reunions incluent les invitations de groupe et excluent les refus. Correction du controle des brouillons prives dans les apercus et listes de reunions.

- 2026-10-03 : Memos MCP : un contenu devenu vide apres nettoyage est refuse sans creer de document ni consommer la cle de reessai. La conversion precede le verrou SQL, les controles ne chargent plus les autres modules et le contexte de reponse est reutilise.

- 2026-10-03 : OMO et MCP : listes completes des membres effectifs d un holon et des invites d une reunion, d un projet ou d une decision, avec coordonnees propres a l organisation. Formulaire d e-mail dans la popup OMO et trois nouveaux outils MCP : consultation des destinataires, envoi et suivi. Destinataires deduits de l objet, compte membre actif obligatoire, consentement mail:send pour l assistant, quotas et protection contre les doublons. Jusqu a cinq destinataires, envoi direct ; au-dela, traitement automatique en arriere-plan et maintenance en secours. Expediteur et adresse de reponse resolus depuis la configuration OMO et le profil, sans exiger une adresse MAIL_USER. Droits et invitations recontroles avant chaque livraison ; aucun reessai automatique apres un resultat incertain. Migration object_mail et tests SMTP locaux inclus.

- 2026-10-03 : Documents et MCP : le type Document HTML devient Memo dans les formulaires, listes, fusion et export. Un texte saisi ou dicte, du HTML ou du Markdown devient un Memo par defaut ; l assistant doit demander si le choix avec un fichier original est ambigu. Le Markdown (markdown ou md) utilise le meme nettoyage que Summernote, et les URL HTTP/HTTPS deviennent des liens externes. Les fichiers originaux restent importables ; droits, visibilite privee et deduplication sont conserves.

- 2026-10-03 : MCP : connexion et consentement OAuth harmonises avec les pages Meeting (fond bleu clair, logo OMO, cartes arrondies et mise en page mobile). Le compte, les droits demandes et le choix de l organisation sont mieux distingues ; les connexions aux assistants reprennent la meme presentation.

- 2026-10-03 : MCP : creation de textes et import de fichiers originaux dans les espaces autorises (organisation, roles, cercles et dossiers natifs), avec decouverte des destinations, consentement OAuth documents:create distinct de la lecture, visibilite privee par defaut et droits OMO recontroles. Les reessais sont dedupliques, les telechargements HTTPS limites a 20 Mio et les echecs annules ; dix outils disponibles.

- 2026-10-03 : Recherche : apercus centres sur les passages correspondants, titres et textes surlignes, contenu des Memos et FAQ, points pertinents des PV avec contexte de reunion, sous-projets et compteurs de documents et dates accessibles. Les competences pertinentes remontent dans la fiche Team, la bio devient recherchable et seules les competences visibles contribuent au classement final. Les autres apercus beneficient aussi des extraits et du surlignage ; le graphique des indicateurs est conserve.

- 2026-10-03 : Documents : un Memo, un lien externe, un PV, un fichier (dont ODT), un Etherpad/EtherCalc ou un dossier peut maintenant etre ajoute ou retire de la liste des modeles. Une etoile identifie les modeles, la fleche a cote de Nouveau cree un duplicata visible dans le contexte courant, et les reunions ainsi que les projets proposent les modeles compatibles avec le type et la portee du contexte choisi. Les modeles sont regroupes par espace et affichent leur icone de type pour les retrouver plus facilement. Les fichiers et les outils collaboratifs recopient leur contenu dans une ressource independante ; un dossier reprend aussi toute son arborescence.

## 2026-10-02

- 2026-10-02 : MCP : huit outils de lecture, avec catalogue des modules et filtres, listes completes paginees par module, filtres par personne et relation (auteur, responsable, affectation...), statut, dates, contexte et parent, ainsi que parcours des affectations aux roles. Les lectures renvoient aussi des identifiants de navigation. Les listes conservent les droits du compte connecte et continuent au-dela des pages sans resultat visible ; la recherche plein texte reste une selection bornee.

- 2026-10-02 : MCP : URL canonique Dev avec slash final (`https://dev.opengov.tools/mcp/`) pour eviter la redirection 301 de l hebergement pendant la decouverte des actions. L URL de ressource OAuth conserve exactement ce slash ; recreer les connexions configurees avec l ancienne URL.

- 2026-10-02 : Publication Dev : controle MCP authentifie apres deploiement, avec fixtures temporaires supprimees, pour verifier l echange OAuth, le routage HTTP, la decouverte des cinq outils et un appel reel sur l hebergement.

- 2026-10-02 : MCP : correction du retour vers l assistant apres acceptation ou refus du consentement. La politique CSP autorise l origine du callback OAuth valide pour cette demande ; test navigateur des redirections et du blocage des autres destinations.

- 2026-10-02 : Publication Dev : configuration automatique de l URL publique MCP sur dev.opengov.tools et arret du deploiement si une etape echoue.

- 2026-10-02 : MCP : premier serveur de consultation en lecture seule, avec login OMO, consentement pour une organisation, OAuth avec PKCE S256, renouvellement et revocation des acces. Cinq outils permettent de verifier la connexion, parcourir la structure, rechercher dans les modules et lire les fiches accessibles avec les droits du compte, y compris proprietes, documents, points de PV visibles et mesures des indicateurs. Textes longs pages et selection de recherche explicitement non exhaustive. Migration, seed Docker, tests PHP 8.5 et guide de connexion disponibles dans docs/MCP.md.

- 2026-10-02 : Notifications : harmonisation des confirmations et erreurs dans les paramètres, les profils et compétences, les calendriers, les projets et budgets, les indicateurs, les PV, la FAQ, les formations, les partages, les affectations et le minuteur. Les messages utilisent les notifications fixes et temporaires de la topbar ; les états de progression, validations de champs et résultats détaillés restent dans leur écran. Le questionnaire utilise également cette API pour les invitations. Cette convention est documentée dans AGENTS.md pour les futurs développements.

- 2026-10-02 : Sécurité : les confirmations et les erreurs de sauvegarde utilisent les notifications fixes de la topbar, avec disparition automatique après 5 secondes pour les confirmations et 7 secondes pour les erreurs.

- 2026-10-02 : Sécurité : correction de l’enregistrement des sauvegardes sans adresse e-mail complémentaire. Le champ est explicitement facultatif ; la migration SQL accepte sa valeur vide et les administrateurs restent destinataires.

- 2026-10-02 : Propositions de creation de holons : les differences affichent les textes herites du modele au-dessus des valeurs locales, dans le meme bloc de propriete. Les formats texte, HTML et texte avec detail sont pris en charge ; les proprietes verrouillees affichent uniquement la valeur heritee. Le script partage utilise une version basee sur son contenu pour eviter le maintien de l ancien rendu dans le cache du navigateur.

- 2026-10-02 : Editeur de structure : une propriete non editable sans valeur locale affiche un message expliquant l absence de droits sous Valeur locale.

- 2026-10-02 : Structure et propositions de PV : les droits sur les proprietes d un nouvel element sont evalues dans son futur emplacement, et non sur son parent. Les portees enfants et descendants sont respectees avant sauvegarde, sans transmettre les droits reserves au parent ; le formulaire et le controle serveur suivent la meme regle.

- 2026-10-02 : Editeur de PV : l ajout, l edition et la suppression d une proposition actualisent uniquement la zone des propositions. Le contenu Summernote et les champs non sauvegardes du point sont conserves ; l actualisation est aussi permise aux auteurs autorises a proposer une modification.

- 2026-10-02 : Sécurité : la carte affiche « Mode Admin requis » avec le même style que les cartes voisines lorsque le mode Admin est désactivé.

- 2026-10-02 : Sécurité : textes de l’écran, des messages de confirmation et de l’e-mail de sauvegarde révisés en français, avec les accents et la ponctuation appropriés.

- 2026-10-02 : Securite : drawer avec marges interieures, formulaire compact et champs e-mail / frequence sur deux colonnes comme l editeur d indicateur. Les dates d envoi sont regroupees dans un panneau discret, le contenu du backup dans un accordeon, et les actions dans un pied de drawer fixe. adminEdit permet aussi ces dispositions avec ses champs dbObject habituels.

- 2026-10-02 : Securite : ajout du bouton Sauvegarder immediatement. Il enregistre les parametres affiches et envoie le JSON par e-mail, meme lorsque la sauvegarde automatique est desactivee. L envoi partage le verrou du cron et actualise la date de derniere sauvegarde uniquement en cas de succes.

- 2026-10-02 : Securite : nouvel ecran administrateur pour activer les sauvegardes JSON automatiques par organisation, choisir une frequence et une adresse e-mail complementaire. Le cron envoie la structure et tous les modules exportables aux administrateurs actifs, conserve les references aux fichiers externes sans leur contenu ni les configurations des serveurs, et suit les envois reussis. L import restaure aussi ces references ; les serveurs doivent etre reconfigures.

- 2026-10-02 : Calendriers externes : une case transforme leurs événements en plages de disponibilité. Les plages s’additionnent et les événements occupés restent prioritaires, dans le profil, la recherche de date des invités et la réservation. Les horaires hebdomadaires et la pause s’appliquent lorsque la prise de rendez-vous est activée. Le contrôle des invités signale les horaires hors des plages ; le partage ICS exporte ces plages comme libres. Un calendrier de disponibilité ne peut pas recevoir les réservations.

- 2026-10-02 : Editeur de PV : import des points non traites avec cartes arrondies qui s illuminent a la selection, commutateur local/global et actions toujours visibles sous la liste defilante. Depuis un PV en preparation ou en reunion, le point est deplace directement avec ses liens et discussions ; a partir de la relecture, une copie est creee et le vieux PV conserve la trace du deplacement. Le transfert du lot reste atomique.

- 2026-10-02 : Editeur de PV : les points a importer reprennent les icones et les couleurs de priorite de l ordre du jour, avec un apercu de la premiere ligne du contenu coupe si necessaire. La popup adapte sa hauteur aux listes courtes et conserve ses actions visibles pour les longues listes.

- 2026-10-02 : Editeur de PV : ajout du filtre Moi / Tous les membres dans la popup d import, avec Moi par defaut. L option Tous les membres est reservee a l editeur du PV ; le serveur verifie aussi cette restriction lors du chargement et du transfert.

- 2026-10-02 : Editeur de PV : ajout du filtre Avant / Apres pour reprendre aussi des points de reunions futures. Les filtres de portee et d auteur se combinent ; les reunions en preparation ou en cours permettent un deplacement direct, tandis que les PV en relecture ou valides gardent la trace du transfert.

- 2026-10-02 : Editeur de PV : les liens de deplacement suivent la reunion actuelle du point cible lorsqu il est deplace sans trace. Chaque PV cloture conserve toutefois son etape : A pointe vers B si B garde une trace vers C ; si le point quitte B avant sa cloture, A pointe directement vers C. Les traces existantes profitent aussi de cet affichage dynamique.

- 2026-10-02 : Comptes rendus de PV : des la relecture, seuls les points traites affichent leur contenu. Les points non traites non confidentiels sont regroupes en fin de PV dans des cartes compactes avec titre, auteur, duree prevue si definie, icone du type et priorite coloree, dans l editeur, le compte rendu et le PDF. Leur contenu est exclu du resume automatique. Les points deplaces affichent le nom et la date du PV destination dans une ligne cliquable, actualisee lors des deplacements sans trace ou du renommage de la reunion. Le PDF resserre cette liste avec des titres a 8.5 pt, des details a 7.5 pt et des espacements reduits. Les points et leurs contenus restent en base pour une reprise ulterieure.

- 2026-10-02 : Tableau de pilotage : ajout du module Decisions avec la liste des decisions actives, les compteurs en elaboration et a me prononcer, et un perimetre configurable (local, enfants directs, descendants). Le filtre En elaboration correspond a la phase de consultation avant le vote.

- 2026-10-02 : FAQ : correction du refus de creation ou de modification dans un espace qui herite de l organisation de sa racine ; le controle accepte ce rattachement et refuse toujours les espaces d une autre organisation.

- 2026-10-02 : Regles : saisie au clavier des dates de requestionnement et d echeance au format AAAA-MM-JJ, avec validation et calendrier conserve, y compris dans les propositions de modification.

- 2026-10-02 : Structure : le menu Historique, Ajouter et les autres actions reste au-dessus des capsules des membres, y compris en affichage compact.

- 2026-10-02 : Propositions de holons : les détails des créations et suppressions affichent les valeurs effectives héritées de leur modèle.

## 2026-10-01

- 2026-10-01 : Projets : correction du chargement en boucle et de la page blanche en choisissant Tout le monde face a une vue enregistree differente. Les choix Kanban et Importance sont aussi conserves lors des rafraichissements et de la restauration de la vue temporaire.

- 2026-10-01 : Propositions de holons : les sélecteurs de décisions et de points de PV explorent aussi les enfants placés dans des groupes.

- 2026-10-01 : Propositions de holons : les choix sont affichés par ordre alphabétique, avec les cercles séparés des rôles par une ligne horizontale.

- 2026-10-01 : Points de PV : les auteurs peuvent proposer des modifications depuis leurs propres points sans avoir le droit de gérer la structure du PV.

- 2026-10-01 : Partage de structure : la popup de gestion charge correctement les liens existants.

- 2026-10-01 : Connexion : le logo de l organisation s affiche dans un cadre carre aux coins arrondis, avec un halo sombre ; l image complete reste visible.

- 2026-10-01 : Pads : chaque ouverture selectionne la session de l identite courante pour le document et retire du cookie les sessions concurrentes du meme pad. Un acces public ne prend plus le pas sur le compte utilise ensuite dans OMO.

- 2026-10-01 : Participants externes : les pads et les auteurs de points de PV affichent le nom suivi de l e-mail confirme ; les membres de l organisation gardent leur nom seul. Le plugin Etherpad OMO empeche les sessions authentifiees de renommer leur auteur depuis le navigateur ; les Framapad externes recoivent ce nom en valeur initiale.

- 2026-10-01 : Inscriptions publiques : apres confirmation, les pads associes s ouvrent en edition dans un volet lateral et les PV non valides donnent acces a la page individuelle de participation a la reunion. L acces est limite aux documents de l evenement et aux inscriptions confirmees.

- 2026-10-01 : Agenda : les disponibilites sont actualisees avant l'affichage des conflits, avec repli sur les evenements en cache en cas d'erreur ou de timeout. La confirmation enregistre directement l'evenement sans nouveau controle de disponibilite ni synchronisation. Les membres invites sont valides avant toute actualisation et leurs details prives restent masques.

- 2026-10-01 : Calendrier : les erreurs d analyse ICS renvoient maintenant le type d exception et sa cause, limitee a 400 caracteres, pour faciliter le diagnostic sur le serveur.

- 2026-10-01 : Rangement : guides dans docs/, rapports dans docs/performance/, pages publiques OMO2 dans views/, exports EasyPV dans pv/export.php, export OMO1 dans tools/migration/ et pages transversales dans common/. Les anciennes URL restent accessibles par reecriture interne, avec conservation des parametres et des donnees POST.

- 2026-10-01 : Mise a jour du site : recherche de Composer 2 et de PHP CLI avant synchronisation, prise en charge de composer.phar configure dans .env et reprise des dependances et migrations apres une interruption, sans nouvelle synchronisation Git.

- 2026-10-01 : Mise a jour du site : lecture des chemins Git sans alteration ni melange avec les avertissements, prise en charge des dossiers non suivis avec slash final et des noms propres a Linux. Les refus indiquent desormais le chemin exact, l etape et le motif.

- 2026-10-01 : Mise a jour du site : les conflits dossier/fichier, notamment docker/etherpad/APIKEY.txt sur un hebergement sans Docker, sont traites en mode force apres inventaire et sauvegarde du contenu du dossier. Les liens ne sont pas suivis et une sauvegarde incomplete bloque le remplacement.

- 2026-10-01 : Mise a jour du site : la synchronisation forcee accepte les fichiers non suivis en conflit apres un envoi FTP. Seuls les contenus differents du commit distant sont sauvegardes hors du dossier public ; les contenus identiques ne sont pas copies et les fichiers non suivis sans conflit restent en place.

- 2026-10-01 : EasyPV : les boutons de fermeture des panneaux lateraux conservent une icone de 18 px, alignee avec le libelle ; les styles sont limites a la page /pv/.

- 2026-10-01 : EasyPV : suppression des anciens modeles et de la configuration PHPDocX ; les exports utilisent PHPWord et Dompdf, sans dependance PHPDocX restante.

- 2026-10-01 : Structure : un modele de cercle obligatoire ne peut plus creer un cercle obligatoire sous un cercle deja issu d un modele obligatoire, meme avec des espaces intermediaires. La creation et le deplacement manuels respectent aussi cette limite.

- 2026-10-01 : EasyPV : les exports Word, ODT et PDF reprennent les blocs Decision et Action, avec leurs icones integrees, un fond vert ou jaune sur le paragraphe et une taille de texte coherente avec le PV.

- 2026-10-01 : EasyPV : amelioration des exports ODT avec conservation du surlignage, styles de titres explicites, espacements, separateurs et listes sans retours a la ligne parasites entre les textes en gras, en italique ou les liens.

- 2026-10-01 : EasyPV : correction du XHTML transmis a PHPWord (balises fermees, entites et accents) ; les erreurs de generation sont journalisees sans corrompre les fichiers telecharges.

- 2026-10-01 : EasyPV : les exports transmettent le contenu courant au moment du telechargement, y compris les points en cours d edition, sans dependre de la sauvegarde locale ni du script de la popup.

- 2026-10-01 : Organisations : les avatars des admins ont la meme presentation que ceux des membres sur le holon organisation ; les vues Equipe conservent les badges admin d organisation et un marqueur distinct sur la carte, sans les presenter comme pilotes.

- 2026-10-01 : EasyPV : correction de l adresse des exports Word, OpenDocument et PDF depuis /pv/ pour utiliser /genWord.php et eviter une erreur 404.

- 2026-10-01 : Menu Aide : regroupement de deux admins au maximum sous le libelle « Admins : », avec un lien individuel vers leur e-mail d organisation et un separateur entre les liens du bas du menu.

- 2026-10-01 : Licence : ajout du texte AGPL-3.0-only, mise a jour des metadonnees Composer et du plugin Etherpad, lien vers le code source de l instance dans le menu Aide et clarification des CGU.

- 2026-10-01 : PV : remplacement de la génération PHPDocX par PHPWord pour les exports Word et OpenDocument ; l impression PDF continue par Dompdf.

- 2026-10-01 : Organisations : correction du depart d un membre lorsque des regles conservent ses references de creation ou de modification.

- 2026-10-01 : Conditions generales : remplacement du texte provisoire par des conditions adaptees au logiciel libre, a l instance hebergee et aux installations auto-hebergees, couvrant les dons, les mises a jour, les sauvegardes, les signalements et les limites de responsabilite.

## 2026-09-30

- 2026-09-30 : Inscriptions publiques : les e-mails de confirmation affichent le createur et son organisation comme expediteur, presentent ses coordonnees et dirigent les reponses vers son adresse e-mail dans cette organisation.

- 2026-09-30 : Inscriptions publiques : ajout des etapes Vos informations, Envoi e-mail et Confirmation en haut des ecrans, avec le meme composant de progression que /meeting/.

- 2026-09-30 : Inscriptions publiques : ajout du pied de page Powered by OMO2 et OpenMyOrganization avec les memes liens et styles que /meeting/.

- 2026-09-30 : Rendez-vous : /meeting/ reprend le logo officiel et la palette bleu glacier des inscriptions publiques. Les deux pages utilisent maintenant une feuille de style commune dans /common/meeting/public.css.

- 2026-09-30 : Inscriptions publiques : la fiche adopte une palette bleu glacier et le logo officiel OMO, y compris sur la confirmation et le recapitulatif.

- 2026-09-30 : Inscriptions publiques : rouvrir le lien recu par e-mail apres confirmation conduit directement au recapitulatif, sans demander de confirmer a nouveau.

- 2026-09-30 : Inscriptions publiques : l URL de visioconference reste masquee jusqu a la confirmation de l inscription et apparait uniquement sur le recapitulatif confirme.

- 2026-09-30 : Accueil OMO2 : le rendez-vous des usagers du 15 octobre propose maintenant un lien d'inscription propre a cette rencontre ; la presentation du 1er octobre conserve son lien de visioconference.

- 2026-09-30 : Agenda : la date de l evenement affiche le jour de la semaine avec une majuscule et la date sur une ligne, puis les horaires ou la mention Toute la journee sur la suivante.

- 2026-09-30 : Agenda : la ligne des dates de reference est centree et affiche le nom du createur lorsqu il est disponible. L auteur de la derniere modification n est pas enregistre pour les evenements.

- 2026-09-30 : Agenda : les groupes et les decomptes d invites du detail d un evenement sont presentes en liste a puces.

- 2026-09-30 : Agenda : le detail d un evenement presente le document associe puis la description a gauche, et le lieu puis les invites a droite.

- 2026-09-30 : Agenda : le detail des evenements retire le sous-titre et le bloc Informations rapides ; les dates de creation et de modification disponibles figurent en bas, sans cadre et en italique.

- 2026-09-30 : Agenda : l explication du decompte des invites est accessible dans une infobulle via le point d interrogation place a cote du total.

- 2026-09-30 : Agenda : le detail d un evenement defile verticalement lorsque son contenu depasse la hauteur du panneau, en gardant les actions de l en-tete accessibles.

- 2026-09-30 : Agenda : le recapitulatif des invites masque les categories a zero et indique le contexte courant directement apres son nom, avec son nombre de personnes.

- 2026-09-30 : PV : correction du chargement des traductions sur la page publique de participation, qui provoquait une erreur fatale a l ouverture du lien d invitation.

- 2026-09-30 : PV : le resultat de l envoi des invitations utilise les notifications fixes de la topbar, pendant 5 secondes pour un succes et 7 secondes pour une erreur.

- 2026-09-30 : Agenda : les inscriptions publiques confirmees rejoignent les listes de presence et les destinataires des invitations a la reunion, avec leur nom et sans doublon avec les membres ou les e-mails deja invites. Les demandes en attente restent exclues.

- 2026-09-30 : Agenda : la confirmation et les erreurs d enregistrement des invites utilisent les notifications fixes de la topbar, pendant 5 secondes pour un succes et 7 secondes pour une erreur.

- 2026-09-30 : Agenda : le detail des evenements affiche le total des personnes invitees ou inscrites sans doublons, les espaces selectionnes, les membres individuels et les inscriptions par e-mail. Un onglet dedie Inscriptions tout public regroupe l activation, le lien a diffuser et la liste des noms, e-mails et statuts des inscriptions publiques, y compris celles en attente de confirmation.

- 2026-09-30 : Relecture des textes français de l’application : correction des accents, de la grammaire et de la ponctuation dans les traductions et les libellés visibles.

- 2026-09-30 : Interface OMO : les icones des applications dans la barre laterale sont legerement reduites pour mieux correspondre a la taille des emplacements.

- 2026-09-30 : Agenda : les evenements peuvent ouvrir une inscription publique depuis l onglet Inscriptions tout public. Un lien partageable recueille le nom et l e-mail, exige une confirmation par e-mail, puis donne un recapitulatif prive avec les nombres de personnes inscrites et presentes et les documents associes.

- 2026-09-30 : Interface OMO : les icones des Regles et du tableau de bord utilisent les nouvelles illustrations fournies.

- 2026-09-30 : Accueil OMO2 : affichage des rendez-vous en visioconférence des 1er et 15 octobre 2026, avec leur programme et un bouton pour rejoindre chaque événement.

- 2026-09-30 : Indicateurs : la vue detaillee affiche un onglet Description lorsque l indicateur en possede une, y compris pour les indicateurs importes. Les retours a la ligne sont conserves.

- 2026-09-30 : Indicateurs : le menu d un indicateur propose son deplacement vers un autre espace via la carte des cercles imbriques. L action exige le droit de supprimer dans l espace actuel et celui de creer des indicateurs dans la destination ; seuls les emplacements autorises sont selectionnables.

- 2026-09-30 : Droits : dans les editeurs de holons et de modeles, cocher Membres coche et grise Admin pour montrer les droits deja inclus. Decocher Membres rend Admin modifiable et conserve son eventuelle attribution explicite.

- 2026-09-30 : Indicateurs combines : un cumul ou un graphique multi-courbes passe en gris si une source est archivee, supprimee ou inaccessible. Le nom et l etat de chaque source concernee sont affiches, les alertes de retard cessent et l edition du groupe reste disponible. Une archive fige les courbes historiques a la date d archivage ; une source supprimee ou inaccessible rend le calcul et le graphique indisponibles. Les apercus dans l editeur de PV reprennent cet etat.

- 2026-09-30 : Profil membre : en mode super admin, le bouton "Prendre l'identite" permet d'ouvrir l'organisation courante avec les droits du membre choisi. La personne recoit une notification dans OMO et l'action figure dans l'historique de l'organisation. Ces deux enregistrements sont obligatoires avant le changement de session ; les modes admin et les donnees de session precedentes sont ensuite effaces, et l'action est aussi journalisee dans le journal de securite.

- 2026-09-30 : Indicateurs : un import dont la source est archivee reste visible en gris dans les vues cartes et compacte. Il signale que la source doit etre remplacee, conserve l acces aux valeurs historiques et ne passe plus en retard. Son import peut toujours etre modifie ou detache. Le tableau de bord des retards exclut cette source ; les autres indicateurs et les taches recurrentes archives ou supprimes disparaissent au retour au tableau de bord.

- 2026-09-30 : Proprietes : sans droit de modification configure pour un type dans l'organisation, les valeurs suivent le droit de creer le holon lors de sa creation, puis le droit de modifier le holon lors de son edition. Les attributions explicites et les verrouillages restent prioritaires ; la structure et la suppression des proprietes gardent leurs droits propres.

- 2026-09-30 : Agenda : les calendriers connectes apparaissent avant les formulaires d'ajout. Choix ICS / CalDAV par boutons radio, champs compacts et aides en capsules « ? ». Chaque calendrier dispose d'un bouton Modifier pour changer son nom, sa couleur et ses parametres de connexion ; les secrets laisses vides sont conserves et un changement de connexion relance la synchronisation.

- 2026-09-30 : Agenda : les imports ICS et CalDAV couvrent maintenant trois mois a venir et trente jours passes. La fenetre avance a chaque synchronisation ; les anciennes occurrences hors fenetre sont desactivees et les disponibilites hors couverture restent non verifiees.

- 2026-09-30 : Agenda : correction de la lecture des series ICS sur journee entiere avec une date de fin UNTIL, en conservant le fuseau horaire et le dernier jour inclus.

- 2026-09-30 : Agenda : correction de l'ajout ICS qui envoyait un formulaire vide apres la desactivation des champs et affichait « Action inconnue ».

- 2026-09-30 : Agenda : abonnement en lecture seule aux flux ICS prives, y compris Google Calendar, avec recurrence RRULE, dates exclues et occurrences annulees ou deplacees. La synchronisation CalDAV et ICS est maintenant declenchee a la consultation (cache de 5 heures) ou pour les controles de disponibilite et reservations (1 heure maximum) ; la tache periodique a ete retiree.

- 2026-09-30 : Propositions de modifications dans les PV et les decisions collectives : les champs HTML des regles (intention et contenu) et des projets (description) utilisent l'editeur Summernote commun, avec conservation de la mise en forme lors du chargement et de l'enregistrement.

- 2026-09-30 : Profil : sur téléphone, sélectionner un jour dans les disponibilités fait défiler la vue vers les créneaux, avec respect de la préférence de réduction des animations.

- 2026-09-30 : Disponibilités : le titre du calendrier affiche uniquement le mois et l’année (par exemple « Novembre 2026 »), sans le premier jour du mois.

- 2026-09-30 : Structure : le deplacement d'un role hors d'un groupe ne cree plus de holons issus de modeles obligatoires dans ce groupe. La creation automatique de ces enfants est maintenant limitee aux cercles, y compris lors du deplacement d'un groupe. Les instances obligatoires creees par erreur dans un groupe peuvent etre supprimees avec les droits habituels, tandis que la derniere instance dans un cercle reste protegee.

- 2026-09-30 : Réservation : la légende en dégradé prend la forme d’une barre à extrémités arrondies, plutôt que d’une ellipse.

- 2026-09-30 : Réservation : les demi-heures libres mais trop courtes pour la durée choisie apparaissent en teinte claire avec un curseur interdit et une aide invitant à réduire la durée. Le gris est réservé aux créneaux réellement indisponibles.

- 2026-09-30 : Réservation : suppression de la mention « Toutes les 30 min » dans l’en-tête.

- 2026-09-30 : Réservation : les paramètres permettent d’ajouter et supprimer des moyens de rencontre (adresse, visioconférence, téléphone). Le visiteur choisit à côté de la durée ; ce choix est conservé dans le récapitulatif, le lieu de l’événement CalDAV/ICS et l’e-mail. Les rendez-vous confirmés conservent leurs coordonnées même si les paramètres changent ensuite. Migration et schéma Docker mis à jour.

- 2026-09-30 : Réservation : durée maximale configurable par pas de 30 minutes, avec 30 minutes sélectionnées par défaut dans l’en-tête public. Les créneaux ne pouvant accueillir la durée choisie sont grisés, tout en conservant le repli vers l’arrière lorsqu’il est possible. Les erreurs utilisent les notifications temporaires communes, même sans topbar. La durée choisie est vérifiée côté serveur et conservée dans le récapitulatif, l’événement et l’e-mail. Migration et schéma Docker mis à jour.

- 2026-09-30 : Disponibilités : le profil et la réservation chargent les disponibilités par mois et changent de jour dans le navigateur, avec navigation et coloration partagées. La réservation utilise aussi le dégradé jaune-rouge et des cases de 30 minutes. Un clic sélectionne une plage de la durée prévue, d’abord vers l’avant puis vers l’arrière si nécessaire ; si aucune plage consécutive ne convient, la sélection est vidée et une erreur est affichée. Les réservations restent vérifiées côté serveur avant confirmation.

- 2026-09-30 : Profil : le calendrier des disponibilités individuelles utilise le même dégradé jaune-rouge selon la proportion de créneaux occupés, hors pauses. Les journées entièrement libres restent vertes et le survol indique le nombre de demi-heures libres.

- 2026-09-30 : Disponibilités des invités : la confirmation de mise à jour des horaires utilise désormais la notification temporaire de la topbar, au lieu d’un message dans le calendrier.

- 2026-09-30 : Disponibilités des invités : les jours du calendrier utilisent aussi un dégradé jaune-rouge selon la proportion de demi-heures occupées pour le groupe sélectionné. Les journées entièrement libres restent vertes ; les pauses sont exclues du calcul et le survol indique le nombre de créneaux libres en commun.

- 2026-09-30 : Disponibilités des invités : les créneaux vont du vert (tous libres) au jaune puis au rouge selon la proportion de personnes occupées, avec leurs noms au survol précédés de « Occupé: ». Des cases à cocher permettent de les exclure du calcul sans modifier les invitations ; le mois chargé est recalculé dans le navigateur, sans nouvelle requête lors du filtrage. L’aide au filtrage se trouve dans une bulle à côté du compteur et l’explication des agendas sous le calendrier.

## 2026-09-29

- 2026-09-29 : Editeur de PV : pendant la reunion, les onglets Projets, Indicateurs et Taches recurrentes utilisent les droits collectifs du holon porteur du PV pour leurs actions de creation, de modification et de deplacement disponibles dans la portee autorisee. Le contexte est retire des onglets des que la reunion ou la responsabilite d edition change.

- 2026-09-29 : Editeur de PV : un remplacant invite sans `CAN_CLAIM_PV` peut poursuivre le texte des points et les marquer termines, mais ne peut plus modifier la structure de l ordre du jour. Le tri, les poignees de deplacement et les autres commandes de structure suivent les droits apres chaque passation.

- 2026-09-29 : Le formulaire d’administration Etherpad accepte maintenant plusieurs adresses séparées par des virgules ; la validation et le bouton « Tester la connexion » vérifient chacune d’elles.

- 2026-09-29 : Le proxy du VPS expose `pad.omo2.org` vers l’instance Etherpad existante sur `doc.opengov.tools`, afin de conserver les pads et d’utiliser un cookie propre à `omo2.org`.

- 2026-09-29 : Etherpad accepte désormais plusieurs URLs publiques séparées par des virgules. OMO choisit automatiquement celle dont le domaine parent correspond au site ouvert et limite le cookie de session à ce domaine.

- 2026-09-29 : Collabora sur le VPS autorise désormais `omo2.org` et `www.omo2.org` comme hôtes WOPI et origines d’iframe, en plus des domaines OpenGov existants.

- 2026-09-29 : Historique des holons : l archivage et la suppression des indicateurs et des taches recurrentes sont inscrits dans le flux du holon avec leur nom et leur auteur, sans invalider le cache de structure. L action est annulee si son entree d historique ne peut pas etre enregistree.

- 2026-09-29 : Indicateurs et taches recurrentes : une action Archiver dans le menu conserve les valeurs et les validations tout en retirant l element des vues actives. La date d archivage est enregistree pour une future consultation des archives.

- 2026-09-29 : Agenda : l'éditeur d'événement propose un onglet Disponibilités chargé à la demande, qui croise les créneaux des invités et de l'organisateur, affiche les personnes prises en compte et se recalcule après modification des invitations. Un clic sur un créneau libre, puis Maj + clic, définit les horaires de l'événement sans traverser une plage occupée ou une pause. Les demi-heures consécutives de pause n'affichent qu'un seul séparateur.

- 2026-09-29 : Autorites : la delegation complete est refusee lorsqu'une branche de l'autorite est deja confiee a un autre espace, meme a plusieurs niveaux de profondeur. Elle reste possible si toutes les sous-autorites sont dans l'espace source ; les editeurs desactivent le choix indisponible.

- 2026-09-29 : Autorites : la suppression nettoie les references dans les listes actives et inactives, ainsi que les liens des instances de modele. Les sous-autorites et les regles sont conservees et rattachees a l'autorite parente lorsque c'est possible. Les editeurs ne proposent plus de supprimer les branches ou les regles.

- 2026-09-29 : Projets : l historique enregistre les ajouts et retraits de documents, indicateurs et taches recurrentes, ainsi que la creation et la suppression des evenements lies au projet. Chaque entree conserve le nom de l element et son auteur.

- 2026-09-29 : Projets : les indicateurs lies utilisent leur vue compacte avec valeur recente et mini graphique. Les taches recurrentes liees affichent leur prochaine echeance et leur badge d etat, comme dans leur application.

- 2026-09-29 : Autorites : une reference residuelle dans la liste d'un espace peut etre retiree depuis l'editeur, meme si l'autorite n'existe plus ou appartient a un autre espace. La suppression ne touche pas l'objet d'un autre espace.

- 2026-09-29 : Projets : les selecteurs d indicateurs et de taches recurrentes reprennent la navigation par espace et la recherche du selecteur de documents. La navigation reste accessible sur mobile.

- 2026-09-29 : Documents des projets : le selecteur et la creation acceptent maintenant les projets sans espace propre, conformement au droit de creation deja affiche sur leur onglet Documents.

- 2026-09-29 : Projets : les onglets Documents et Evenements sont plus courts. Si les applications sont actives, des onglets Indicateurs et Taches recurrentes permettent de consulter, creer, selectionner et lier ces elements au projet.

- 2026-09-29 : Profils : l’onglet Disponibilités évite désormais de répéter son titre et suit la présentation générique des onglets intégrés.

- 2026-09-29 : Import/export d'organisation OMO2 : les regles sont maintenant selectionnables et detectees, y compris dans les exports precedents ou elles figurent uniquement a la racine du JSON. L'import restaure les details des taches bloquees et indique leur identifiant source en cas d'erreur.

- 2026-09-29 : Profils : un onglet Disponibilités affiche un mois coloré selon les créneaux libres, partiellement occupés ou occupés. Un clic sur un jour affiche ses horaires sans révéler les titres des événements.

- 2026-09-29 : Projets : le tri Espace devient selectionnable apres passage de Local a Enfants directs ou Descendants dans le selecteur de portee.

- 2026-09-29 : Docker : seed SQL reconstruit avec le schema et les migrations du 28 septembre, les catalogues systeme et une demo minimale Org1/Org2. Les anciennes donnees de travail ne sont plus reinjectees lors du reset. La premiere initialisation cree aussi la base Etherpad et son utilisateur depuis la configuration locale privee.

## 2026-09-28

- 2026-09-28 : Notifications navigateur : la souscription active est maintenant resynchronisee silencieusement a chaque ouverture authentifiee d OMO, sans nouvelle demande de permission. Une cle VAPID remplacee declenche aussi le renouvellement de la souscription ; le service worker est controle dans la PWA installee comme dans le navigateur.

- 2026-09-28 : Creation depuis un modele public : le formulaire accepte les modeles affiches dans le catalogue meme sans appartenance au modele source. Le statut public et le niveau d interface restent lisibles, et les reglages du modele sont copies sans ouvrir les parametres prives des autres organisations.

- 2026-09-28 : Creation depuis un modele : le catalogue et la validation du nouveau modele sont accessibles depuis le repertoire des organisations, y compris sans acces a l organisation courante, pour les utilisateurs connectes.

- 2026-09-28 : Organisation : la position geographique se trouve apres l identite visuelle. Une recherche d adresse OpenStreetMap/Nominatim renseigne latitude et longitude, avec verification possible sur la carte avant enregistrement. Le lien d attribution suit le resultat de recherche sur la meme ligne ; les textes de l ecran ont retrouve leurs accents et leur ponctuation.

- 2026-09-28 : Modeles d organisation : la duplication conserve le minimum d admins indefini, distinct de zero, et le nom affiche des modeles dont seul le nom de modele est renseigne, comme Groupe. Correction commune aux exports et imports de structure.

- 2026-09-28 : Droits : nouvelle portee Descendants, disponible dans les editeurs et la matrice. Elle couvre tous les niveaux sous l element courant, groupes compris, sans inclure cet element, son parent ni ses voisins.

- 2026-09-28 : Modeles de holon : les autorites associees affichent leur libelle une seule fois, sans repetition du chemin hierarchique ; l avertissement de rattachement manuel reste visible.

- 2026-09-28 : Navigation mobile : la pastille du niveau Expert, Autonome ou Decouverte est masquee dans la barre de l'application.

- 2026-09-28 : Structure : le selecteur de vue en bas a droite montre un cercle et trois lignes plutot que des lettres ; son libelle reste accessible au clavier et aux lecteurs d'ecran.

- 2026-09-28 : Navigation mobile : fond et separateurs du menu sur toute la largeur, bande des icones reduite a 75 %, boutons et icones plus petits. Le menu Parametres reste visible en bas pour acceder aux notifications ; la liste des applications defile si la hauteur manque.

- 2026-09-28 : Structure : le titre Dependances devient Espaces rattaches, avec le terme pluriel du lexique de l organisation et une traduction dediee.

- 2026-09-28 : Structure : blocs de proprietes compacts et bord a bord dans le panneau du holon, avec un simple separateur gris en bas, sans cadre ni coins arrondis.

- 2026-09-28 : Droits : portees renommees Parent seul, Enfants direct du parent et Descendants du parent. Les groupes sont transparents pour le parent et ses enfants directs. Les descendants couvrent toutes les profondeurs, sans inclure le parent.

- 2026-09-28 : Lexique : les libelles Holon et Holons suivent le terme Espace de chaque organisation dans les droits, invitations, FAQ, documents, imports et messages. Adaptation au singulier et au pluriel, sans modifier les codes techniques ni les noms saisis.

- 2026-09-28 : Lexique : marges et espacements harmonises, sections coherentes avec leurs explications visibles, types de proprietes alignes avec leur case d activation et leur nom, actions accessibles pendant le defilement et disposition adaptee aux petits ecrans.

- 2026-09-28 : Proprietes : cinq types configurables dans le lexique, chacun avec une case d activation. Les types desactives sont masques dans les choix, les ecrans et les droits, sans perdre leurs donnees ni leurs autorisations. Les organisations existantes conservent leurs trois types ; les types 4 et 5 restent desactives. Une organisation vierge active uniquement le type 1, nomme defini par le parent. Les modeles et exports de structure transmettent les libelles et activations.

- 2026-09-28 : Parcours : droit explicite Supprimer un parcours, distinct de Creer, applique au menu et aux endpoints. Un parcours encore utilise (organisations, packs, progressions ou prerequis) est retire du partage et conserve en lecture seule pour les utilisateurs existants ; les nouveaux imports et acces sont bloques. Suppression definitive uniquement sans usage. Migration ajoutee.

- 2026-09-28 : Connexion : champs de code completes pour la saisie automatique (one-time-code, nom, libelle accessible, corrections desactivees). Le mail affiche le code dans son objet et fournit une version texte brut avec un code clairement identifie, pour faciliter sa detection par les messageries compatibles.

- 2026-09-28 : Droits : les editeurs masquent les droits des applications desactivees (y compris holons et proprietes sans Structure). Les droits masques restent intacts en base lors des sauvegardes et reapparaissent a la reactivation. Organisation et Aide restent visibles.

- 2026-09-28 : Droits : dans chaque categorie, les actions sont regroupees par objet puis ordonnees Creer, Modifier, Supprimer (FAQ puis Parcours, proprietes type1 puis type2 puis type3).

- 2026-09-28 : Droits : groupes reordonnes dans les editeurs de holons et de modeles selon l ordre Organisation, Holons, Proprietes, Membres, Calendrier, Reglement, Documents et PV, Projets, Indicateurs, Taches recurrentes, Processus, Decisions, Budget et Aide. Aide regroupe FAQ et Parcours ; une migration retablit les deux droits Parcours s ils sont absents.

- 2026-09-28 : Holons : boutons d'ajout des valeurs, autorites, projets et proprietes dans la couleur principale, alignes a gauche et sans etirement sur toute la largeur.

- 2026-09-28 : Holons : fond de l'editeur aligne sur la surface blanche des autres formulaires, avec adaptation au theme sombre.

- 2026-09-28 : Modeles de holon : les retours a la ligne du message de confirmation de suppression s affichent correctement.

- 2026-09-28 : Holons : le menu Modifier et les editeurs sont accessibles avec un droit de creation, modification ou suppression de proprietes, y compris sur le holon racine. Sans CAN_EDIT_HOLON, le nom et le nom complet restent visibles avec un cadenas, et seules les proprietes sont modifiables ; les autres caracteristiques et les droits du holon sont preserves cote serveur.

- 2026-09-28 : Modeles de holon : confirmation avant de perdre des modifications en changeant de modele, en ouvrant un nouveau modele ou en quittant l editeur (navigation, fermeture du panneau, rechargement ou fermeture de la page). Annuler conserve la saisie.

- 2026-09-28 : Proprietes : le droit Creer couvre la creation et la structure (nom, format, type, configuration) ; Modifier couvre uniquement les valeurs. Separation appliquee dans les editeurs, les sauvegardes et les decisions collectives. Le changement de type exige Creer sur les deux types.

- 2026-09-28 : Holons : un petit cadenas a cote du nom des proprietes non modifiables remplace le message permanent ; le motif reste disponible au survol.

- 2026-09-28 : Partage de structure : retrait de la mini-navigation en bas a gauche et de sa barre de redimensionnement dans la vue de partage.

- 2026-09-28 : Structure : la capacite de la pile des membres est recalculee pendant le redimensionnement du panneau gauche. Sur un ordinateur tactile, reduire la largeur replie maintenant la liste lorsqu'elle ne tient plus sur une ligne.

- 2026-09-28 : Partage de structure : correction du rechargement en boucle sans connexion. Les liens publics ne lancent plus la maintenance reservee aux sessions connectees.

- 2026-09-28 : Structure : les membres ordinaires restent cote a cote lorsqu'ils tiennent avec le bouton d'ajout sur une ligne. La pile et son depliage au survol ou au toucher ne s'activent que si la largeur manque ; la limite de trois lignes et le bouton "..." restent en place.

- 2026-09-28 : Proprietes : ajout des types type1, type2 et type3, avec libelles personnalisables dans le lexique et droits contextuels de creation, modification et suppression par type. Les editeurs filtrent les choix autorises et le serveur controle aussi les valeurs heritees et les changements de type. Les proprietes existantes passent en type1 ; les nouveaux droits doivent etre attribues explicitement.

## 2026-09-26

- 2026-09-26 : Regles : correction des rechargements en boucle au passage au tri alphabetique ou au regroupement par holon lorsqu une autre vue est enregistree. Les filtres sont transmis explicitement au serveur, y compris leurs valeurs par defaut.

- 2026-09-26 : Recherche : nettoyage des retours a la ligne encodes (comme &#13;) dans les resumes et apercus, y compris les anciennes recherches memorisees. Les paragraphes sont conserves et les lignes vides repetitives sont reduites.

- 2026-09-26 : Recherche : les filtres de modules conservent tous les resultats annonces par leurs compteurs. Suppression de la coupe globale a 36 resultats dans le worker, qui pouvait faire disparaitre entierement certains modules ; les compteurs refletent aussi la liste disponible lors de la restauration d une ancienne recherche.

## 2026-09-25

- 2026-09-25 : Regles : les filtres Local, Contextuelles et Global remplacent Local, Enfants directs et Descendants. Local liste les regles definies dans le holon, Contextuelles rassemble ses regles applicables (cercle proche, ascendants et globales), Global affiche tout le reglement de l organisation. Les anciens filtres enregistres reviennent sur Contextuelles.

- 2026-09-25 : Regles : l aide du selecteur de portee affiche uniquement l explication du choix actuel et se met a jour au clic.

- 2026-09-25 : Regles : choix de portee locale, cercle, descendante ou globale avec le selecteur des vues. Pour un role, le cercle inclut son cercle parent et ses enfants directs. Si les domaines d autorite sont utilises, une autorite associee est exigee pour les portees globale, descendante et cercle depuis un role. Controle partage avec les PV et decisions, affichage des changements de portee et conservation dans les exports. Migration SQL ajoutee.

- 2026-09-25 : Regles : affichage en accordeons fermes par defaut, y compris pendant la recherche. Les correspondances sont surlignees dans les titres et contenus, sans distinction de casse ou d accents et en conservant la mise en forme.

- 2026-09-25 : Autorites : les noms acceptent maintenant les textes longs, sans limite de 255 caracteres ni troncature lors de la conversion des listes. Migration SQL ajoutee et aller-retour texte / autorite teste avec des libelles longs en UTF-8.

- 2026-09-25 : Holons : la conversion des listes d autorites vers du texte conserve aussi les textes anciens restes dans ces listes. Les erreurs distinguent une autorite supprimee d une autorite d une autre organisation, avec la liste, le holon et l identifiant concernes.

- 2026-09-25 : Droits : chaque portee peut etre marquee comme Autorite etendue pour les membres et admins (libelle harmonise dans les editeurs de holons et de modeles). Ces autorites etendues restent inactives par defaut ; les personnes concernees peuvent les activer dans leur profil apres un rappel de leur usage temporaire au service de l organisation. Activation et desactivation recalculent les droits, et le marquage est conserve dans les modeles et exports.

- 2026-09-25 : Holons : le passage d une liste texte a une liste d autorites, et inversement, demande confirmation puis convertit les valeurs lors de l enregistrement, y compris dans les holons partageant la definition. Le retour au texte conserve les noms, supprime les autorites et leurs instances de modele, conserve les regles dans leur holon et detache les sous-autorites. La conversion est annulee en cas d erreur ou de reference dans une autre liste.

- 2026-09-25 : Indicateurs : un indicateur importe ouvre un sous-drawer lie a son import, avec une action Detacher qui retire uniquement cet import. Le contexte est transmis lors du detachement et l'indicateur original ainsi que ses valeurs sont conserves. Le texte explicatif du detachement est retire du sous-drawer.

- 2026-09-25 : Structure : nouveau droit CAN_MOVE_HOLON pour deplacer les holons dans son perimetre, avec menu et destinations filtres et controle serveur. Les PV et decisions hors reorganisation peuvent proposer un deplacement differe, afficher le parent avant/apres et verifier a nouveau les droits et la structure lors de la validation.

- 2026-09-25 : Recherche : nom du fichier TopbarSearchRanker corrige en minuscules pour le chargement automatique sur Linux ; test de casse ajoute pour detecter aussi ce probleme sous Windows.

- 2026-09-25 : Structure : les membres ordinaires restent empiles meme quand ils tiennent sur une ligne. La souris les deploie au survol, y compris sur un ordinateur a ecran tactile ; le doigt les deploie au toucher. L'apercu utilise trois lignes au maximum selon la largeur, avec "..." en derniere position si necessaire. Les administrateurs restent visibles a cote.

- 2026-09-25 : Recherche : synthese des compteurs sans cadre englobant, modules contenant des resultats mis en evidence et filtre actif distingue par un contour renforce.

- 2026-09-25 : Recherche : suppression du rappel du titre, de la requete et des modules au-dessus des resultats, deja presents dans l en-tete.

- 2026-09-25 : Menu FAQ : recherche JavaScript sur les reponses completes, avec priorite a la question et aux mots entiers, pluriels proches, cinq mots significatifs les plus longs et bonus de couverture. Les boutons et notes ne polluent plus le score ; les resumes montrent le passage pertinent et le surlignage respecte le texte.

- 2026-09-25 : Recherche : classement harmonise entre modules, avec les cinq mots significatifs les plus longs, priorite aux mots entiers et pluriels reguliers presque equivalents. La couverture de plusieurs mots et les titres sont favorises ; les fragments internes et le contexte pesent moins, les repetitions sont plafonnees. Correction des points artificiels attribues aux documents hors PV et alignement des extraits et du surlignage sur ces correspondances.

- 2026-09-25 : Recherche : chaque resultat propose un apercu dans un drawer interne, avec une vue condensee propre au module (metadonnees des documents et PV, note FAQ, graphique d indicateur, texte et intention des regles, etapes des processus, etc.). Fermer l apercu conserve les resultats ; le bouton Ouvrir en pied de vue reprend la navigation par hash. Les droits d acces sont verifies au chargement de l apercu.

- 2026-09-25 : Site public : la page de migration OMO1 vers OMO2 compare maintenant les captures de structure, projets, reunions, documents et indicateurs. Seul le choix Decisions reste en attente. Le titre compact laisse davantage de place au comparateur et la consigne se trouve sous les images. L'espace de la video explicative reste reserve et la page est accessible depuis l'accueil OMO2.

- 2026-09-25 : Recherche : les extraits se concentrent sur le passage qui contient le plus de termes recherches. Les correspondances sont surlignees dans le titre, le contexte et le resume des resultats, avec ou sans accent.

- 2026-09-25 : Recherche : correction de la date des resultats FAQ pour eviter une erreur DateTime pendant une recherche globale.

- 2026-09-25 : Recherche : la topbar propose maintenant les processus et les taches recurrentes. Les resultats cherchent dans leurs titres et descriptions et ouvrent directement la fiche correspondante.

- 2026-09-25 : Structure : l’estompage selon la profondeur ne touche que les éléments situés sous le niveau courant ; le holon d’organisation reste donc pleinement visible pendant la navigation.

- 2026-09-25 : Mini structure : les éléments situés au-dessus du niveau courant, dont le holon d’organisation, ne s’estompent plus pendant la navigation.

## 2026-09-24

- 2026-09-24 : Affichage : les pages et fenêtres chargées à la demande attendent leurs feuilles de style et l’initialisation de leurs scripts avant de montrer leur contenu, ce qui évite l’apparition fugace d’une mise en page brute lors de la première visite. Un délai de secours évite de bloquer l’écran si une ressource ne répond pas.

- 2026-09-24 : Profil : les formulaires général et d’organisation utilisent les sections et champs communs d’édition, avec une présentation plus aérée, une photo mieux placée et des actions alignées. L’onglet de prévisualisation et son rendu ont été retirés.

- 2026-09-24 : Styles et scripts : les ressources propres à un écran sont rapprochées de sa page PHP, celles partagées dans OMO sont rangées sous `omo/assets/`, et les composants utilisables par plusieurs applications restent sous `common/`. Les références gardent leur version automatique liée au contenu.

- 2026-09-24 : JavaScript : les gros scripts de 79 pages et composants sont déplacés dans des fichiers mis en cache et versionnés automatiquement. Les fenêtres et panneaux partagent leur chargement ordonné ; les outils d’édition, de recadrage, de cartes, de décisions et de vidéo réutilisent des scripts communs. Le JavaScript intégré aux sources PHP d’OMO et des vues partagées diminue d’environ 97,6 %. Un inventaire et une documentation accompagnent cette organisation.

- 2026-09-24 : Styles : les formulaires réutilisent davantage les composants communs, avec les indicateurs et les tâches récurrentes comme référence. Les styles statiques de 52 vues sont externalisés et mis en cache avec une version liée à leur contenu ; le CSS intégré aux vues inventoriées diminue de 90 %. Les panneaux attendent leurs styles avant leur initialisation. Les doublons de la barre supérieure, des invitations, des cartes de détails et des éditeurs LMS sont regroupés. La page de référence et un outil d’inventaire documentent cette base commune.

- 2026-09-24 : FAQ : le titre de chaque écran est intégré à l’en-tête général de la fenêtre. Le retour devient une flèche de navigation en haut à gauche du contenu, sans second bandeau.

- 2026-09-24 : FAQ : consultation, création, édition et envoi de questions harmonisés avec les formulaires d’indicateurs. Les champs sont regroupés en sections, les médias sont repliables et les actions de sauvegarde sont espacées dans un pied de formulaire. La demande d’origine et son relais restent accessibles pendant la rédaction. Les aperçus d’images ciblent le bon formulaire et leur cadre reste masqué tant qu’aucune image n’est choisie.

- 2026-09-24 : FAQ : les ébauches de l’IA privilégient un vocabulaire utilisateur et les fonctionnalités visibles, sans mentionner les sources consultées ni les détails d’architecture. Le message d’accompagnement est affiché en dehors du bloc qui contient la réponse.

- 2026-09-24 : FAQ : si une IA est configurée, une première réponse est proposée à partir de la question, de sa description et du journal des nouveautés. L’ébauche est affichée à l’auteur et enregistrée dans la réponse courte, avec un marquage IA. La demande reste masquée, à traiter et relayable jusqu’à la réponse de l’administrateur. En cas d’absence de réponse pertinente ou d’échec de l’IA, la demande suit le circuit habituel.

- 2026-09-24 : FAQ : les droits des super admins et des admins d’organisation reposent sur leurs rôles, sans activation du mode admin. Le relais est accessible depuis la fiche et l’éditeur ; un message explique s’il a déjà eu lieu ou si la migration de suivi manque. La lecture des dates de réponse et de relais accepte les objets DateTime des dbObject.

- 2026-09-24 : Organisation : correction d’une faute de frappe dans le déplacement des décisions qui empêchait le chargement de la classe.

- 2026-09-24 : FAQ : les nouvelles demandes vont d’abord aux super admins. Ils peuvent les sauver comme FAQ générique, comme FAQ d’organisation, ou les relayer aux administrateurs de l’organisation concernée. Les admins de l’organisation peuvent aussi transmettre la demande à leurs autres admins. Le relais est enregistré et les destinataires reçoivent un lien direct vers la demande.

- 2026-09-24 : FAQ : les e-mails de nouvelle question et de réponse utilisent le gabarit commun avec les couleurs et les visuels de l’organisation. La question, la description et la réponse sont présentées dans des blocs lisibles, même lorsque la réponse n’est pas publiée dans la FAQ.

- 2026-09-24 : FAQ : les utilisateurs connectés peuvent envoyer une question sans réponse depuis les résultats de recherche. Elle reste masquée au public, apparaît dans la liste de l’administration avec son auteur et sa description, et l’administrateur peut y répondre puis choisir de la publier. La notification part aux comptes administrateurs du site actifs avec un lien direct `#|faq-ID` qui ouvre l’édition tant que la demande est sans réponse ; ensuite, le même lien ouvre sa fiche avec un bouton d’édition selon les droits. L’auteur reçoit la réponse. Migrations SQL ajoutées pour les demandes et les réponses nulles en attente.

- 2026-09-24 : Traductions : les textes du signalement GitHub partagent maintenant un bloc de traduction pour le formulaire, les retours JavaScript et les réponses de l’API.

- 2026-09-24 : Regles : l enregistrement, la suppression et les erreurs utilisent les alertes temporaires de la topbar. Seuls le compteur et la liste des regles sont actualises apres une modification, sans recharger la page.

- 2026-09-24 : Regles : les organisations sans structure peuvent afficher, creer et gerer des regles liees directement a leur organisation. Ces regles restent visibles a la racine apres l ajout d une structure. Le choix d autorite n apparait que si des autorites existent dans l espace courant.

- 2026-09-24 : Projets : le champ Espace associe disparait et l espace devient facultatif dans une organisation sans structure. Les documents, indicateurs, taches recurrentes, processus et projets rattaches a l organisation restent visibles depuis la racine si une structure est ajoutee.

- 2026-09-24 : Processus : une organisation sans structure peut creer et executer des processus selon ses droits. Les projets modeles et les projets generes restent rattaches a l organisation sans holon, et le choix d espace disparait des etapes quand aucune structure n existe.

- 2026-09-24 : Taches recurrentes : une organisation sans structure peut afficher, creer, modifier, valider et supprimer des taches rattachees directement a l organisation, selon ses droits. La liste et le detail affichent le nom de l organisation pour ces taches.

- 2026-09-24 : Onglets : les composants partages affichent un menu deroulant sur mobile, avec le nom complet de l onglet actif. La selection conserve les chargements et actions existants ; les onglets cote a cote restent disponibles sur grand ecran.

- 2026-09-24 : Navigation mobile : l onglet du tableau de bord s appelle maintenant Pilotage.

- 2026-09-24 : Mobile : titres de pages et de sous-drawers plus compacts, marges reduites et boutons d en-tete repartis selon la largeur disponible. Les cartes des parametres occupent moins de hauteur et la prise de focus dans un panneau ne decale plus horizontalement le cadre de l application.

- 2026-09-24 : Profil : les outils de fusion et de suppression utilisent des cartes harmonisees avec leur bouton d action a droite et un formulaire repliable. La fusion conserve le statut de superadmin et les roles d admin d organisation ou de holon possedes par l un ou l autre des profils.

- 2026-09-24 : Profil : l onglet Outils regroupe maintenant des actions repliables pour fusionner des comptes ou supprimer definitivement son profil. La suppression affiche d abord les organisations conservees, celles qui seront supprimees avec leur historique lorsque le profil en est le seul membre, et les blocages de dernier administrateur. Un superadmin peut supprimer son profil si un autre superadmin actif reste membre de l organisation de base. Une confirmation textuelle est obligatoire. Les organisations conservees reutilisent ou creent leur profil historique technique afin de garder les references utiles apres la suppression. Un admin peut quitter l organisation de base si un autre admin y reste et, s il est aussi superadmin, si un autre superadmin y reste ; elle ne peut jamais etre supprimee.

- 2026-09-24 : Détail des modifications : les indicateurs affichent aussi les changements de personne en charge, de source et de fréquence de mise à jour ou de synchronisation. Les listes de propriétés des holons, notamment les autorités et les projets, présentent leurs libellés plutôt que leurs identifiants dans les comparaisons avant/après des PV et décisions.

- 2026-09-24 : Patreon : la liaison de compte passe maintenant par un point OAuth central configurable (`PATREON_CONNECT_URL`). Une transaction temporaire en base transmet l’utilisateur et le domaine d’origine au serveur central, qui notifie ensuite la fenêtre d’origine après la connexion. Les domaines de retour peuvent être autorisés avec un motif `*.domaine` pour les sous-domaines. Migration SQL ajoutée pour les transactions OAuth.

- 2026-09-24 : Modifications différées : les indicateurs et les tâches récurrentes rejoignent les règles, rôles, cercles et projets dans le premier menu de sélection. Leur création, modification ou suppression utilise les droits collectifs du contexte, peut être préparée depuis un PV ou une décision hors réorg, puis est appliquée après validation. Leurs formulaires de création et de modification réutilisent désormais les éditeurs standard, y compris les réglages de source et de référence des indicateurs. Une modification d’indicateur issue d’un tableau porte sur une seule colonne de valeurs.

## 2026-09-23

- 2026-09-23 : Résultats des décisions : le message de chaque modification reflète son état réel (appliquée, non retenue, en attente ou en échec), au lieu d’annoncer systématiquement une application future.

- 2026-09-23 : Décisions : formulaires harmonisés avec les tâches récurrentes, sections allégées, libellés et champs compacts, dates adaptées à la largeur disponible. Les propositions hors réorg sont mieux séparées, l’ajout de modification suit directement leur liste et l’enregistrement est accessible dans l’en-tête.

- 2026-09-23 : Décisions hors réorg : l’IA rédige le résumé dans la langue d’interface de l’utilisateur et présente les modifications comme des actions proposées, en attente de validation, et non comme déjà réalisées.

- 2026-09-23 : Décisions hors réorg : la confirmation, les avertissements et les erreurs du résumé rédigé par l’IA apparaissent dans des notifications de la topbar qui disparaissent automatiquement.

- 2026-09-23 : Décisions hors réorg : le champ facultatif « Intention et contexte » apparaît sur demande. Une proposition peut faire rédiger sa description par l’IA, à partir des modifications déjà préparées, puis être retouchée avant enregistrement.

- 2026-09-23 : Vocabulaire : une proposition de scrutin regroupe un titre, une description et plusieurs modifications. Les changements individuels sont désormais nommés « modifications » dans les boutons, éditeurs, détails et messages, également dans les PV.

- 2026-09-23 : Scrutins hors réorg : le menu « … » des propositions reste fixe à l’ouverture ; le bouton « Retirer la proposition » est placé en bas à droite de sa carte.

- 2026-09-23 : Propositions différées : formulaires de règles et de projets partagés entre PV et scrutins hors réorg, espacement harmonisé et détails disponibles dès le chargement dynamique. Les créations et suppressions affichent un seul bloc neutre pour le côté absent, sans répéter des champs vides ; le comparatif des modifications est conservé.

- 2026-09-23 : Export OMO 2 : les suivis et équipes de projets, les validations de tâches récurrentes, les exécutions de processus et les types de points de PV sont préservés à l’import. Les fichiers téléversés et documents reliés à des services externes restent volontairement exclus et la popup d’export le signale clairement.

- 2026-09-23 : Migration OMO 1 : les membres qui avaient active le suivi d un projet sont maintenant exportes puis recrees comme abonnés au projet dans OMO2.

- 2026-09-23 : Autorités : les sélecteurs d’autorité parente affichent maintenant le nom de l’autorité suivi du holon source, afin de distinguer les autorités homonymes.

- 2026-09-23 : Calendrier : les vues mois, semaine, jour et liste sont construites dans le navigateur a la premiere utilisation de chaque portee, puis reutilisees. Le JavaScript est extrait et son URL porte une empreinte automatique du fichier pour renouveler le cache a chaque modification. Les donnees communes sont dedupliquees et les controles de droits restent cote serveur.

- 2026-09-23 : Droits : la légende sticky M, A, C suit désormais précisément les colonnes des cases, y compris après redimensionnement. Les repères teintés et les zones de clic sont harmonisés entre les deux éditeurs.

- 2026-09-23 : Restauration des vues : Documents et Calendrier transmettent les preferences du navigateur des la premiere requete. La portee et la periode memorisees sont rendues directement, sans chargement intermediaire ; les liens directs, les vues PV et la priorite des preferences restent preserves.

- 2026-09-23 : Documents : correction de l initialisation de la liste progressive lors du rechargement de la page avec le drawer ouvert, sans dependance a l ordre de chargement des scripts externes.

- 2026-09-23 : Droits : les éditeurs de modèles d’espaces et d’espaces regroupent maintenant chaque droit sur une seule ligne. Chaque portée ajoutée affiche directement les cases Membres, Admins et Collectif, ce qui donne une vue d’ensemble sans changer les données enregistrées. La légende sticky M, A, C laisse maintenant les trois cases compactes et alignées.

- 2026-09-23 : Documents : les fiches sont construites par lots de 30, puis ajoutees au defilement sans reconstruire les fiches deja affichees. Le tri et la recherche restent appliques a toute la liste chargee ; les dossiers et le HTML initial suivent aussi cette limite. Un bouton permet egalement d afficher la suite au clavier.

- 2026-09-23 : Acces aux donnees : Documents et Calendrier reutilisent leurs calculs de droits et de contexte pendant une meme consultation, sans cache entre requetes et avec abandon du cache en cas d ecriture. Documents reutilise les regles de visibilite chargees en lot ; Calendrier charge completement les evenements et evite les recherches SQL sur les evenements externes virtuels. Comparaison et controles de droits documentes dans PERFORMANCE-DATA-2026-09-23.md.

- 2026-09-23 : Décisions hors réorg : chaque option du scrutin peut maintenant regrouper plusieurs propositions différées de règle, de structure ou de projet. Le parcours, la navigation par holon, les droits collectifs, la liste compacte en accordéon et les éditeurs sont alignés sur ceux des points de PV ; seules les propositions de l’option retenue sont appliquées à la clôture.

## 2026-09-22

- 2026-09-22 : Performances OMO : maintenance retiree du chargement PHP initial, secours navigateur differe et verrou commun aux crons ; chargement groupe des utilisateurs et affiliations de Team ; sessions liberees apres les jetons sur les principaux ecrans de consultation pour limiter les attentes entre appels paralleles. Tests de non-regression ajoutes et comparaison locale documentee.

- 2026-09-22 : Diagnostic local : journalisation SQL activee dans le .env Docker, journal conserve dans tmp/sql-performance et reference de navigation du 22 septembre documentee dans PERFORMANCE-BASELINE-2026-09-22.md pour comparer les futures optimisations.

- 2026-09-22 : Decisions : choisir manuellement les statuts En elaboration ou En evaluation avant leur date de debut demande confirmation et recale les dates des phases a maintenant. Un statut incoherent ne peut plus ouvrir la contribution ni le vote.

- 2026-09-22 : Decisions : pendant la phase d elaboration, les interfaces de vote simple et de consentement n affichent plus de choix ni de bouton de vote. Seules les contributions autorisees restent visibles jusqu au debut effectif du vote.

- 2026-09-22 : Propositions différées : les projets peuvent maintenant être créés, modifiés ou supprimés depuis un point de PV. Ils suivent le même choix d’objet, d’action et de contexte que les règles et les éléments de structure, en vérifiant les droits collectifs du PV avant leur application. Le droit collectif de proposition de projet ouvre aussi la création, explicitement libellée « Proposer un projet ».

- 2026-09-22 : Propriétés de structure : les listes de projets, y compris dans le format « HTML + liste », affichent seulement les projets retenus et les classent alphabétiquement. Le bouton « Ajouter » ouvre désormais le sélecteur des éditeurs Summernote dans la popup de la topbar, avec navigation circulaire et portée Local / Enfants / Descendants, puis restaure l’éditeur, ses valeurs et sa position de défilement.

- 2026-09-22 : Propositions différées : l’éditeur de règle permet maintenant de choisir un autre espace dans la navigation circulaire de la structure. Les espaces sans droit collectif du holon porteur du PV sont visibles mais désactivés, et chaque proposition conserve son propre espace cible jusqu’à son application.

- 2026-09-22 : Propositions différées : règles et éléments de structure suivent désormais le même parcours dans une popup unique : choix compact du type, de l’action et du contexte, sélection éventuelle de l’élément, puis remplacement du contenu par l’éditeur sans rechargement. Le menu Éditer ouvre directement cet éditeur, les résumés structurels précisent le type concret de l’élément et le formulaire de structure conserve le fond de la popup. Lors d’une modification, les données actuelles du rôle ou du cercle initialisent correctement les champs. Le registre de types permet d’ajouter ensuite d’autres objets sans multiplier les écrans.

- 2026-09-22 : Propositions différées : un point de PV affiche maintenant les propositions qui lui sont liées sur des lignes compactes, avec résumé, statut, détail avant/après en accordéon et menu pour éditer ou retirer les propositions en attente. L’édition d’une règle initialise désormais aussi tous ses champs depuis la règle choisie.

- 2026-09-22 : Socle des propositions différées : un nouvel objet `DeferredProposal` conserve une modification avant son application collective et peut être lié à une alternative de décision ou à un point de PV.

- 2026-09-22 : Dans les projets intégrés aux PV, la vue est maintenant exclusivement celle enregistrée par l’éditeur : les préférences locales, temporaires et les paramètres d’URL ne peuvent plus la remplacer. Le bouton « Appliquer » est retiré ; l’éditeur conserve « Enregistrer la vue » pour mettre à jour la vue commune.

- 2026-09-22 : Propositions différées : les points de PV peuvent maintenant préparer la création, la modification ou la suppression de rôles et de cercles avec l’éditeur structure habituel. Le sélecteur applique exclusivement les droits collectifs du holon porteur du PV, et l’espace reste inchangé jusqu’à la validation du point.

## 2026-09-21

- 2026-09-21 : Le menu Connecter du Calendrier propose maintenant un lien ICS dédié au contexte courant, copiable et compatible avec un abonnement Google Calendar. Il ne contient que les événements OMO visibles dans la portée choisie.

- 2026-09-21 : Le contexte et la visibilité choisis dans ce menu sont maintenant regroupés dans un panneau teinté.

- 2026-09-21 : Le choix de couleur CalDAV est maintenant placé directement avant son adresse, dans un carré à la hauteur du champ. Les boutons Copier ICS et CalDAV sont plus grands ; celui de CalDAV utilise la couleur principale.

- 2026-09-21 : Les liens ICS et CalDAV proposent chacun une marche à suivre détaillée dans un accordéon placé sous leur adresse.

- 2026-09-21 : Les consignes de contribution précisent maintenant la gestion UTF-8 des accents français et les précautions de lecture sous Windows PowerShell.

- 2026-09-21 : Modeles d organisation : les processus et les taches recurrentes sont maintenant recrees separement lors de la creation d une organisation depuis un modele.

- 2026-09-21 : Tableau de pilotage : en mode Decouverte, un admin d organisation peut maintenant enregistrer ou effacer un defaut sous le modele Organisation. Il sert uniquement au tableau du holon racine.

- 2026-09-21 : Indicateurs : les erreurs d enregistrement d un indicateur, d un groupe ou d une valeur sont maintenant relayees vers les alertes de la topbar, sans doublon local.

- 2026-09-21 : Taches recurrentes : une mise a niveau de la table conserve maintenant la personne responsable apres le renommage. Les erreurs d enregistrement sont aussi affichees dans la topbar.

- 2026-09-21 : Droits : les codes des droits de processus et de taches recurrentes suivent maintenant le vocabulaire actuel. Les attributions existantes sont conservees pendant la migration.

- 2026-09-21 : Taches recurrentes : les boutons de creation, modification et suppression verifient maintenant les droits a jour, comme l enregistrement, pour ne plus proposer une action qui serait refusee apres une modification de droits.

- 2026-09-21 : Organisations : une organisation structuree peut maintenant etre partagee comme modele public. Un nouvel espace peut etre cree a partir de ce modele, sans membres, historique, rendez-vous, valeurs d indicateurs ni donnees budgetaires historiques. Les applications conservent aussi leur etat d activation et leurs reglages.

- 2026-09-21 : Modèles d’organisation : la création depuis un modèle reprend maintenant le formulaire complet de définition de l’organisation. Le nom, les images, la couleur, la position et les réglages choisis remplacent ceux du modèle ; les routes restent à définir pour la nouvelle organisation.

- 2026-09-21 : Projets : les barres d etat des sous-projets affichent leur nombre dans une capsule, y compris dans les listes de la structure, et utilisent un curseur d aide pour signaler le detail disponible au survol.

- 2026-09-21 : Les FAQ rattachees a un parcours sont maintenant aussi accessibles lorsqu il est fourni par un pack de parcours de l organisation.

- 2026-09-21 : Lexique : les noms affichés pour les espaces, cercles, rôles et groupes peuvent désormais être personnalisés par organisation.

- 2026-09-21 : Lexique : l’éditeur adopte un formulaire compact, avec des sections séparées par des traits légers et des aides accessibles par « ? ».

- 2026-09-21 : Modèles de structure : les types affichés suivent le lexique de l’organisation et les aides utilisent des formulations neutres.

- 2026-09-21 : Paramètres : les cartes Notifications et Affichage de la structure utilisent maintenant leurs icônes dédiées.

## 2026-09-19

- 2026-09-19 : Indicateurs : formulaire compact, choix sans encadrement et explications accessibles via les icones d aide au survol ou au clic.

- 2026-09-19 : Indicateurs : l edition des groupes adopte le meme formulaire compact, avec aides contextuelles et reglages regroupes.

- 2026-09-19 : Taches recurrentes : formulaire de creation et d edition aligne sur les indicateurs, avec champs compacts, aides contextuelles et en-tete epure.

- 2026-09-19 : Documents : formulaire de creation et d edition compacte, avec aides contextuelles pour les reglages secondaires.

- 2026-09-19 : Documents : type, visibilite et edition sont regroupes sur une ligne ; le titre et les tags partagent une ligne 60/40, tandis que le resume occupe toute la largeur.

- 2026-09-19 : Documents et processus : les explications secondaires des formulaires sont maintenant rassemblees dans des aides `?`, pour laisser les champs utiles visibles en premier.

- 2026-09-19 : Projets et evenements : les formulaires de creation et de modification utilisent a leur tour une mise en page compacte et des sections partagees avec les taches recurrentes.

- 2026-09-19 : Processus : le routeur utilise maintenant l entree technique checklist pendant le chargement initial, meme si la route publique est nommee processus.

- 2026-09-19 : Technique : les tables des processus et des taches recurrentes portent maintenant des noms distincts (`process*` et `recurring_task*`). Les nouveaux dbObjects `Process` et `RecurringTask` sont disponibles pour les futurs developpements.

- 2026-09-19 : Tableau de pilotage : projets, indicateurs et checklists peuvent etre limites a Moi, Mes espaces ou Tous dans la configuration de chaque module.

- 2026-09-19 : Projets : le libelle Cercle ou role associe devient Espace associe.

- 2026-09-19 : Interface : les libelles de rattachement et les aides de travail parlent maintenant d espaces plutot que de cercles ou roles.

- 2026-09-19 : Indicateurs : nouvel ecran d edition organise en identite, source des mesures et graphique. Les reglages conditionnels sont regroupes, les choix d echelle sont illustres et les points de reference s adaptent aux petits ecrans.

- 2026-09-19 : Les libellés, formulaires et messages visibles remplacent maintenant le terme `holon` par `espace`, tout en conservant les identifiants techniques et la structure SQL existants.

## 2026-09-18

- 2026-09-18 : Indicateurs : en affichage cumule, chaque plafond ou courbe de reference peut maintenant etre place sur l echelle des valeurs ou sur celle du cumul. Les references existantes restent sur l echelle du cumul.

- 2026-09-18 : Indicateurs : le filtre de l application et le module du tableau de pilotage proposent maintenant Moi, Mes espaces et Tous. Moi combine l affectation nominative avec les espaces non attribues ; Mes espaces conserve aussi les indicateurs attribues a une autre personne.

- 2026-09-18 : Projets : le filtre Attribution propose maintenant Moi, Mes espaces, Suivi et Tous. Moi inclut les projets nommement attribues et ceux non attribues de vos espaces ; Mes espaces conserve aussi ceux attribues a une autre personne.

- 2026-09-18 : Taches recurrentes : le filtre Attribution propose maintenant Moi, Mes espaces et Tous. Moi inclut les taches nommement attribuees et celles non attribuees de vos espaces ; Mes espaces conserve aussi celles attribuees a une autre personne. L application Activites porte desormais le nom Taches recurrentes dans l interface.

- 2026-09-18 : Calendrier : les jours charges de la vue mois peuvent afficher leurs rendez-vous supplementaires a la demande. Les titres des blocs sont limites a deux lignes.

- 2026-09-18 : Calendrier : un double-clic sur un rendez-vous issu d un agenda connecte ouvre ses informations importees dans un drawer en lecture seule, avec horaire, agenda externe, lieu et description lorsqu ils sont disponibles.

- 2026-09-18 : Calendrier : les cartes de detail des rendez-vous OMO conservent leur hauteur naturelle dans le drawer, sans grands espaces etires.

- 2026-09-18 : Calendrier : la vue liste ne contient que les rendez-vous OMO du perimetre selectionne ; les agendas externes restent visibles dans les autres vues.

- 2026-09-18 : Listes : les entetes temporels sticky restent dans leur propre plan d empilement et ne peuvent plus recouvrir les menus.

- 2026-09-18 : Calendrier : l enregistrement d une vue applique maintenant les choix en attente dans le filtre pour tous les niveaux, y compris le holon de base de type organisation.

- 2026-09-18 : Calendrier : une ancienne position temporaire ne peut plus remplacer une preference durable de l appareil ou un defaut enregistre au rechargement.

- 2026-09-18 : Calendrier : Appliquer garde une vue temporaire pendant la session, tandis que Enregistrer cree une preference durable sur l appareil. Les defaults de holon et d organisation restent fournis par le serveur.

- 2026-09-18 : Calendrier : les vues semaine et jour affichent maintenant en gris les rendez-vous personnels situes hors du perimetre selectionne. Les vues mois et planning restent limitees au perimetre choisi, et les agendas externes conservent leur apparence.

- 2026-09-18 : Calendrier : les modeles de PV proposes lors de la creation d un evenement suivent maintenant la portee du rendez-vous. Les modeles d organisation sont disponibles partout, ceux d un cercle dans ce cercle et ses enfants, et ceux d un role uniquement dans ce role.

- 2026-09-18 : Projets : les nouveaux evenements preselectionnent desormais le responsable du projet comme invite, plutot que le holon rattache au projet.

- 2026-09-18 : Documents : les dossiers internes sont maintenant charges a la demande. La liste initiale ne contient que les documents a la racine et chaque dossier recupere son contenu uniquement lorsqu il est ouvert, y compris les dossiers Nextcloud reouverts dans cette arborescence.

- 2026-09-18 : Vues : le perimetre Local est maintenant transmis explicitement lors des rafraichissements des Documents, Activites, Checklists, Projets, Indicateurs, Equipe et Reglement. Cela evite une boucle de chargement lorsqu une vue par defaut choisit les enfants directs.

- 2026-09-18 : Rendez-vous : le partage d un lien public affiche maintenant un apercu explicite avec le nom complet de la personne, sa photo lorsqu elle est definie et un resume de la prise de rendez-vous. Le nom court reste reserve a l adresse publique.

- 2026-09-18 : Projets : chaque personne peut suivre ou ne plus suivre un projet depuis son menu. Une etoile plus visible devant le holon indique le suivi, en jaune pour la personne courante et en gris pour les autres, avec la liste des personnes au survol.

- 2026-09-18 : Projets : les personnes qui suivent un projet recoivent une notification lorsque son statut change. Le canal de reception se choisit dans Parametres > Notifications.

- 2026-09-18 : Projets : une personne directement responsable peut maintenant modifier son projet, y compris le glisser-deposer dans le Kanban, meme sans droit d edition sur le holon associe.

- 2026-09-18 : Projets : le filtre Suivi affiche les projets suivis par au moins une personne, dans les vues Projets et dans le selecteur de projets des proces-verbaux.

- 2026-09-18 : Projets : les liens de suivi sont maintenant supprimes lorsqu un projet est archive ou efface, apres que son traitement a ete enregistre.

- 2026-09-18 : Les preferences de notifications proposent maintenant le canal Dans OMO, actif par defaut. Lorsqu il est desactive mais qu un canal externe reste actif, la notification est conservee comme lue afin de ne pas alimenter le compteur de la cloche ; desactiver tous les canaux ne cree aucune notification.

- 2026-09-18 : Decisions : les reglages enregistres dans chaque question, dont l autorisation de proposer pendant la consultation, les discussions et l anonymat, sont a nouveau configures et sauvegardes depuis cette question. Les parametres generaux ne conservent que les reglages communs au scrutin.

## 2026-09-17

- 2026-09-17 : Structure : les vignettes des personnes sont maintenant reparties en rangees decalees adaptees a chaque demi-cercle, avec un calcul qui garantit qu elles restent entierement dans le holon.

- 2026-09-17 : Decisions : les menus d actions des propositions s affichent maintenant au-dessus des barres d outils Summernote.

- 2026-09-17 : Decisions : une consultation deja utilisee peut de nouveau etre modifiee, par exemple pour corriger son titre. Sa valeur de confidentialite existante est conservee et ne peut plus etre confondue avec l activation d un vote nominatif.

- 2026-09-17 : Decisions : les erreurs de sauvegarde de l editeur multi-questions, notamment l activation tardive du vote nominatif, s affichent maintenant dans la notification temporaire de la topbar.

- 2026-09-17 : Editeur de PV : correction du faux refus de verrou au premier clic, notamment apres une sauvegarde. La verification relit maintenant le verrou en base au lieu de son ancien etat en cache, pour eviter le remplacement du champ et la perte de selection et de focus.

- 2026-09-17 : Editeur de PV : reprendre un point demande maintenant a la session qui le verrouille d enregistrer, attend brievement sa reponse, puis transfere le verrou meme si cette session ne repond plus. Une sauvegarde tardive de l ancienne session ne peut plus ecraser le point. Si un brouillon local doit malgre tout etre ecarte, son titre et son contenu sont copies dans le presse-papiers, avec une copie manuelle proposee si le navigateur refuse cet acces. Le bouton conserve son etat d attente pendant toute la reprise. Le premier clic et une saisie commencee pendant le chargement de Summernote conservent maintenant le focus et le contenu local.

- 2026-09-17 : Editeur de PV : les messages en lecture seule distinguent maintenant clairement un point appartenant a un autre auteur, un point traite, un verrou pose par une autre personne ou un verrou conserve dans une autre session du meme compte. La mention trompeuse avant la reunion a ete retiree.

- 2026-09-17 : Documents : les fichiers peuvent maintenant etre deposes depuis l explorateur directement sur la liste, ou sur un dossier local. Les documents de la liste peuvent aussi etre glisses dans un dossier ou remis a la racine du contexte. Une bande sticky verte confirme la destination disponible ; une bande rouge explique le manque de droit de creation ou de deplacement. Les controles serveur habituels restent appliques.

- 2026-09-17 : Editeur de PV : l insertion d un bloc provenant d une application fonctionne maintenant des la premiere action dans un nouveau point vide, meme si le marqueur de curseur initial a ete perdu lors de l ouverture du selecteur.

- 2026-09-17 : Editeur de PV : la sauvegarde automatique est supprimee pour les points et les titres. Les modifications sont maintenant conservees uniquement apres une action explicite sur Enregistrer.

- 2026-09-17 : Editeur de PV : terminer un point sauvegarde d abord ses modifications. Un point verrouille par une autre session ne peut pas etre termine, y compris depuis un autre navigateur du meme utilisateur.

- 2026-09-17 : Editeur de PV : la personne qui reprend temporairement la main dispose maintenant immediatement des droits de modification des points, meme si elle n est pas l editeur original du document.

- 2026-09-17 : Processus : le choix lorsqu une execution est encore ouverte comporte maintenant trois comportements explicites : creer une instance en parallele, bloquer jusqu a la fin de l instance ouverte, ou archiver les projets de ces instances puis recommencer. Les anciennes executions restent tracees comme annulees.

- 2026-09-17 : Activités : le module historique de listes de contrôle a été retiré. Les Activités récurrentes et les Processus restent distincts ; les anciennes tâches sont conservées comme Activités avec leur contexte direct.

- 2026-09-17 : Filtres des applications OMO : les vues suivent maintenant la priorite temporaire de session, personnelle, holon, modele de holon, organisation, type de holon puis globale. Chaque niveau autorise peut enregistrer et effacer son propre defaut. En mode Decouverte, les membres et admins de holon restent sur une vue temporaire, sans preference persistante, tandis que les admins d organisation et super admins conservent leurs portees administratives.

- 2026-09-17 : Activités : une personne en charge peut maintenant être attribuée en complément du rôle. Les vues compacte, fiche et détail affichent En charge : Rôle (personne ou Non attribué), et le filtre Moi du tableau de pilotage tient compte de cette attribution.

- 2026-09-17 : Indicateurs et processus : les vues compactes, les fiches et les details affichent maintenant la responsabilite sous la forme En charge : Role (personne ou Non attribue).

- 2026-09-17 : Tableau de pilotage : un module Video autonome peut maintenant etre place dans les vues par defaut d un type, d un modele, d un holon ou d une organisation. Sa configuration accepte les liens Vimeo, YouTube et Infomaniak, affiches dans un lecteur integre sans activer une application.

- 2026-09-17 : Tableau de pilotage : les vues suivent maintenant la priorite temporaire de session, personnelle, holon, modele d organisation, type de holon puis defaut global. Le super admin peut enregistrer ou effacer le defaut global meme sans structure ; le repli integre est vide. En mode Decouverte, membres et admins de holon ne conservent qu une vue temporaire de session, tandis que les niveaux administratifs superieurs gardent leurs options de modele, type et global.

- 2026-09-17 : Modèles de holons : les bannières propres aux holons ont été retirées. Les modèles publics reprennent maintenant le logo et la bannière de leur organisation source.

- 2026-09-17 : Modèles de holons : une couleur facultative peut maintenant être définie pour les rôles non attribués. Lorsqu elle reste vide, la structure conserve le gris calculé depuis la couleur principale ; la valeur peut être héritée par les modèles enfants.

- 2026-09-17 : Droits : ajout des permissions de modification et suppression manquantes pour les projets, regles, indicateurs, documents, membres, decisions et FAQ. Les controles serveur distinguent les operations ; seuls les modes admin actives donnent une derogation. Les editeurs de holons et de templates regroupent les droits par application, avec recherche, filtres, groupes repliables et distinction des portees locales et heritees.

- 2026-09-17 : Indicateurs et processus : une personne en charge peut maintenant etre choisie en complement du role ou holon responsable. Le tableau de pilotage propose aussi le module Processus et les modules Indicateurs et Processus peuvent etre regles sur Tous ou Moi. Moi affiche les elements attribues a la personne, ainsi que ceux sans attribution individuelle pour lesquels elle fait partie du role.

- 2026-09-17 : Structure : une option d affichage permet maintenant de montrer les personnes des cercles, roles et elements de liaison terminaux selectionnes. Les admins occupent le demi-cercle superieur et les autres membres le demi-cercle inferieur, avec photo ou initiales et un espacement adapte ; les membres simples ne depassent pas 80 % de la taille des admins. Leur survol affiche le nom et le focus eventuel ; un element sans personne affiche Non attribué. Les roles selectionnes utilisent aussi un libelle en arc lorsque cette option est activee. Le menu Actions propose Rafraichir pour vider les caches puis recharger la structure. Les donnees personnes ne sont chargees que lorsque cette option est activee.

- 2026-09-17 : Paramètres Projets : fieldsets harmonisés avec OMO et documentés dans le guide de styles partagé. Calcul de l’importance stratégique réorganisé autour de deux réglages expliqués — le poids local et la pénalité de profondeur —, avec un exemple sur trois niveaux actualisé pendant la saisie, des règles de calcul dépliables et une sauvegarde sans quitter le tiroir.

- 2026-09-17 : Projets : les colonnes du Kanban peuvent maintenant recevoir un libelle propre a chaque organisation. Dans les parametres de l application, chaque statut conserve son nom par defaut en placeholder ; un champ renseigne le remplace dans le Kanban, les formulaires, les details, les recherches, les projets integres aux PV et les processus relies. La sauvegarde reste dans le panneau des parametres et affiche son retour sans ouvrir la reponse JSON.

- 2026-09-17 : Interface : survol harmonise des boutons d action et des menus avec un deplacement de 1 px et un halo discret, au lieu d une ombre portee. Les actions mobiles utilisent aussi cet effet partage ; le mouvement est desactive si les animations reduites sont preferees.

- 2026-09-17 : Interface : les boutons d action standards adoptent la hauteur compacte de 34 px des menus a trois points, avec moins de marge verticale. Les boutons a icone et les boutons d ajout des entetes mobiles sont harmonises au meme format.

- 2026-09-17 : Structure : en mode Decouverte, une organisation vide masque la creation a partir de rien lorsqu un modele predefini est disponible. Cette creation reste disponible uniquement si aucun modele ne peut etre propose.

- 2026-09-17 : Projets : le detail rassemble maintenant les indicateurs d attention au-dessus de la description, avec leurs libelles sur ordinateur et une version compacte sur mobile. L importance strategique reste toujours visible : elle affiche la valeur calculee seule ou 0 sans donnee, et ajoute la valeur definie lorsqu elle existe. Le fil des projets parents suit le titre Description, puis la personne en charge avec son cercle ou role. Une personne sans attribution est affichee comme Non attribue. Un bloc rouge Bloque par presente aussi le motif et les informations de reactivation. Les dates de creation, debut et fin sont sur une ligne. Les contenus courts restent maintenant groupes en haut du panneau, sans blancs verticaux.

- 2026-09-17 : Projets : les onglets du detail affichent leurs pictogrammes et conservent leur libelle sur ordinateur. Sur petit ecran mobile, les quatre icones restent sur une seule ligne et les noms restent disponibles aux lecteurs d ecran. Les pictogrammes monochromes reutilisent maintenant une classe generique qui les inverse en blanc sur fond sombre et les attenue dans les onglets inactifs.

- 2026-09-17 : Menus Actions mobiles : hauteur compacte commune de 34 px pour les boutons et les sous-actions de toutes les apps, y compris Aujourd hui. Le format est defini dans les composants generiques.

- 2026-09-17 : OMO mobile : le tableau de bord reste charge et a jour dans Resume meme lorsqu une application est ouverte, y compris apres un changement de contexte ou un passage du mode ordinateur au mode mobile. Le chargement reste differe derriere les applications sur ordinateur.

- 2026-09-17 : Calendrier : action renommee Nouvel evenement et menu Actions mobile legerement elargi pour conserver le libelle sur une ligne. Le bouton Aujourd hui occupe toute la largeur du menu.

- 2026-09-17 : Navigation : les vues mois, semaine et jour du calendrier reprennent les fleches rondes de Projets. Dimensions, bordure, couleur et chevrons reposent sur les styles generiques existants ; les surcharges locales du calendrier sont retirees.

- 2026-09-17 : Projets : les archives sont directement accessibles dans le menu Actions sur mobile, sans second menu a ouvrir. Le comportement adaptatif est partage avec le calendrier.

- 2026-09-17 : Projets : sur mobile uniquement, les fleches de navigation du kanban sont integrees aux entetes de chaque colonne, avec ou sans regroupement, et le compteur reste accole au titre. La ligne de navigation et le titre en double au-dessus du tableau sont supprimes. Versions des fichiers CSS et JavaScript renouvelees pour eviter de conserver les anciens boutons et comportements en cache.

- 2026-09-17 : Calendrier : menu Actions plus lisible avec descriptions et navigation au clavier, directement deplie dans le menu Actions sur mobile ; fenetres Connecter, Partager et Prise de rendez-vous allegees. Horaires compacts avec petits champs et pause de midi entre debut et fin, bouton Enregistrer toujours accessible. Navigation mensuelle harmonisee et styles du calendrier externalises.

- 2026-09-17 : OMO mobile : le changement d ecran par swipe demande maintenant un geste horizontal ample et rapide (au moins 120 px, en 350 ms maximum, avec une vitesse minimale de 0.6 px/ms). Un geste de defilement ou le scroll d un bloc annule la navigation.

- 2026-09-17 : Tableau de bord : compteurs presentes comme des filtres discrets, chiffre en pastille a cote du libelle, selection visible et annoncee aux lecteurs d ecran. Les compteurs En retard des projets et activites deviennent rouges uniquement au-dessus de zero. Espacement de 16 px entre les titres, les compteurs et les listes, conserve lors du chargement des feuilles partagees.

- 2026-09-17 : OMO : harmonisation des boutons des tiroirs, du tableau de bord, des checklists, des activites et des parametres. Les formulaires Holons, Documents, Agenda, Activites, Checklists, Regles et Indicateurs utilisent des sections avec separateurs au lieu de cadres imbriques. Tableau de bord allege avec compteurs generiques et moins de cadres internes. Fonds secondaires nettement eclaircis dans les palettes claires et textes secondaires plus lisibles en mode sombre. Champs Holons et focus clavier mutualises, ombres des boutons allegees, quatre feuilles CSS externalisees et surcharges redondantes retirees.

## 2026-09-16

- 2026-09-16 : Agenda : les entetes des vues semaine et jour sont plus compactes. Les jours n y repetent plus le mois, les nombres d evenements apparaissent dans de petites bulles a cote des titres, et les phrases de synthese ont disparu. Les boutons de navigation utilisent des chevrons arrondis mieux espaces, tandis que les titres des evenements horaires sont limites a deux lignes avec une ellipse.

- 2026-09-16 : Agenda : les vues semaine et jour affichent maintenant une ligne mobile a l heure courante dans la colonne d aujourd hui. A leur ouverture, la grille se centre verticalement sur cette ligne ; lorsqu aujourd hui n est pas affiche, elle conserve son ouverture vers 7 h.

- 2026-09-16 : Agenda : nouvelle action Partager pour creer plusieurs liens d abonnement ICS personnels, regroupant les evenements OMO de toutes les organisations et les agendas externes connectes. Chaque lien propose une fenetre glissante de 1 a 12 mois, un mode en clair ou Occupe, une expiration facultative et une revocation independante. Les flux utilisent le cache synchronise des agendas externes et ne contiennent ni identifiants de connexion ni listes d invites. Migration calendar_share ajoutee ; pliage ICS/vCard corrige pour respecter 75 octets sur les lignes de continuation.

- 2026-09-16 : Agenda : les avertissements de disponibilite montrent chaque rendez-vous en conflit sur une seule ligne compacte : petite icone d avertissement et mention Conflit, invite, organisation / cercle / role, date courte et horaires complets. Les occupations externes portent uniquement la mention Agenda externe, sans titre ni detail prive. Les longues lignes restent accessibles par defilement horizontal sur petit ecran.

- 2026-09-16 : Agenda : verification des invites avec actualisation automatique des agendas externes anciens et indicateur anime. Les conflits sont presentes dans des cartes par personne, avec dates lisibles, horaires distincts et actions pour modifier ou confirmer. En cas d echec de synchronisation, la confirmation reste possible apres avertissement.

- 2026-09-16 : Vues des applications : en mode Admin d organisation, Enregistrer reste une sauvegarde personnelle, y compris en Decouverte. L action de modele applique maintenant les choix en attente, efface l ancienne preference personnelle puis enregistre le nouveau defaut pour tous les holons concernes et ferme son menu. Dans Projets, l ouverture de cette action conserve maintenant tous les choix en attente du filtre.

- 2026-09-16 : Activites : leur description accepte maintenant le HTML nettoye et les formulaires de creation ou modification utilisent Summernote. Les descriptions des activites de processus restent en texte simple.

- 2026-09-16 : Documents : les dossiers n affichent plus de chevron a cote de la selection. Leur icone, agrandie par rapport aux fichiers et sans cadre colore, indique maintenant directement si leur contenu est ouvert ou ferme.

- 2026-09-16 : Agenda : les vues semaine et jour montrent les occupations des autres organisations en gris, en italique et avec uniquement leur nom. Avant de creer ou modifier un evenement, les recouvrements de l organisateur et des invites sont signales sans divulguer les details de leurs agendas. Confirmation possible malgre les conflits ; agendas externes verifies sur le cache synchronise, invitations par e-mail signalees comme non verifiables.

- 2026-09-16 : Profils et images redimensionnees : un serveur GD sans decodeur WebP ne provoque plus d erreur fatale lors de l enregistrement. Les JPEG recadres sont transmis en JPEG, au lieu d etre convertis automatiquement en WebP par le navigateur.

- 2026-09-16 : Rendez-vous : les derniers horaires qui depassent l heure de fermeture ne sont plus affiches comme indisponibles.

- 2026-09-16 : Rendez-vous : les reglages detailles restent masques tant que la prise de rendez-vous n est pas explicitement activee, afin de rendre cette activation incontournable.

- 2026-09-16 : Rendez-vous : nouvelle presentation publique, cartes claires, couleurs de disponibilite adoucies et legende sans libelles dans les jours. Photo du profil OMO (ou initiales), parcours par etapes, recapitulatif et confirmation revisites. Affichage compact sur ordinateur portable, adaptation mobile et horaires sans libelles redondants, avec contraste renforce entre disponibles et indisponibles. La pause de midi devient un separateur unique et le pied de page relie OMO2 et OpenMyOrganization a la racine de l instance courante.

- 2026-09-16 : Rendez-vous : les confirmations utilisent maintenant le modele d e-mail partage d OMO, avec son bandeau, un recapitulatif des informations et la fiche calendrier ICS en piece jointe.

- 2026-09-16 : Rendez-vous : les confirmations par e-mail fonctionnent aussi avec un relais SMTP sans identifiant, notamment Mailpit en local. L adresse d expediteur ne depend plus de la presence de MAIL_USER.

- 2026-09-16 : Rendez-vous : nouvelle page publique /meeting/nom avec disponibilites mensuelles, departs toutes les demi-heures et reservations d une heure dans un agenda CalDAV. Activation, nom unique, agenda de destination et horaires avec pause par jour se reglent depuis le menu de l agenda. Confirmation avec fichier ICS, verification des conflits et protection contre les doubles reservations OMO.

- 2026-09-16 : Agenda : le connecteur CalDAV recherche maintenant les agendas Nextcloud et Infomaniak depuis l adresse du serveur. Selection multiple, noms et couleurs personnalisables, detection des agendas deja connectes et resultats de synchronisation individuels.

- 2026-09-16 : Documents : une selection de Memos peut etre fusionnee dans un nouveau document. Le titre, les tags et l ordre des contenus sont preparables avant la creation, sans modifier les documents source.

- 2026-09-16 : Documents : le document fusionne reprend la visibilite la plus restrictive de ses sources. L ecran de preparation affiche cette portee, utilise l icone de fusion dediee et allege les tags ainsi que les controles de tri.

- 2026-09-16 : Documents : avant une fusion, les portees de lecture et de modification peuvent etre ajustees avec le meme selecteur que dans l editeur. Une case permet aussi de conserver les sources ou de les supprimer apres une fusion reussie.

- 2026-09-16 : Documents : les selecteurs Lecture et Modification de la fusion sont affiches cote a cote sur grand ecran, sans aide redondante sur le holon.

- 2026-09-16 : Documents : le menu des actions place maintenant Editer en tete, groupe les actions de cycle de vie en bas apres un separateur, et met Supprimer en rouge.

- 2026-09-16 : Documents : le deplacement groupe utilise maintenant le meme point d entree partage que le deplacement individuel, ce qui permet a nouveau de deplacer une selection.

- 2026-09-16 : Structure : la grande carte et la mini-carte partagent leur cache de donnees et de reglages par organisation. Les rafraichissements protegent les nouveaux reglages contre les anciennes reponses, et la mini-carte evite des traitements repetes pendant le rendu.

- 2026-09-16 : Structure : les admins peuvent maintenant regler par organisation l estompage, la profondeur affichee, les seuils des libelles automatiques et au survol (jusqu a 3 px), leur taille minimale de police et le contour des textes, pour la grande vue comme pour la mini-carte, sans modifier le calcul des positions.

- 2026-09-16 : Team : les membres peuvent maintenant enregistrer un numero de telephone general ou propre a chaque organisation. La vue compacte l affiche, tandis que les fiches regroupent telephone et e-mail sous Contact avec leurs icones.

- 2026-09-16 : Team : les numeros de telephone sont cliquables dans les fiches et la vue compacte pour lancer un appel depuis un appareil compatible.

- 2026-09-16 : Team : les adresses e-mail sont aussi cliquables dans les fiches et la vue compacte pour ouvrir un nouveau message.

- 2026-09-16 : Team : les fiches de la carte geographique affichent aussi les contacts cliquables, et la vue compacte permet de copier une adresse e-mail.

- 2026-09-16 : Team : le bouton de copie d une adresse e-mail confirme maintenant l action par Copié avant de retrouver son icone.

- 2026-09-16 : Import OMO 1 : sans modele d organisation utilisant les objets Autorite, les domaines importes restent des listes de textes comme dans OMO 1. Un modele cible utilisant ces objets declenche toujours leur conversion.

- 2026-09-16 : Import OMO 1 : les organisations importees commencent maintenant en mode Autonome. Les projets bloques sans motif ni date de relance dans OMO 1 sont egalement importes avec des valeurs de reprise compatibles.

- 2026-09-16 : Holons : le holon racine de type organisation reste editable en mode decouverte, tandis que les autres modeles de holons demeurent proteges. Ses droits existants sont preserves lors de l enregistrement.

- 2026-09-16 : Holons : nettoyage de l editeur apres les evolutions d interface : les rendus de synthese et les styles devenus inutiles ont ete retires, y compris les anciennes fonctions de resume des droits en doublon. Les libelles visibles concernes utilisent maintenant les accents francais.

- 2026-09-16 : Holons : le resume des droits ne repose plus sur un panneau gris, afin d alleger le bloc et de mieux distinguer son bouton Editer.

- 2026-09-16 : Holons : les sections Proprietes, Droits et Equipe sont separees par le meme espacement vertical que la section Apparence.

- 2026-09-16 : Holons : le bloc Droits devient repliable et s ouvre lorsqu il porte des droits directs. Le bouton Editer est place a cote des droits directs, nommes droits associes au modele dans un holon template.

- 2026-09-16 : Holons : le bloc Admin est renomme Equipe et devient repliable sans texte explicatif. Il est ouvert lorsqu une limite locale est redefinie, et les en-tetes Equipe et Apparence sont cliquables en entier.

- 2026-09-16 : Holons : le bloc Admin est maintenant place apres le bloc Droits dans l editeur.

- 2026-09-16 : Holons : les champs Nom et Modele sont regroupes sur une ligne lorsque la largeur le permet, tandis que Nom complet reste en pleine largeur en dessous.

- 2026-09-16 : Holons : le panneau Apparence presente maintenant Couleur et Illustrations comme deux rubriques, sans texte descriptif supplementaire.

- 2026-09-16 : Holons : le choix de couleur tient maintenant sur une seule ligne. Cocher la redefinition remplace son libelle par le selecteur de couleur.

- 2026-09-16 : Droits : dans les holons standards, leur bloc d edition est reserve au mode expert. Les droits des holons template restent accessibles dans les autres modes hors decouverte.

- 2026-09-16 : Holons : les reglages d apparence sont replies par defaut et se deploient automatiquement lorsqu une couleur, une icone ou une banniere est deja definie sur le holon.

- 2026-09-16 : Holons : le bouton d ajout de propriete est affiche uniquement aux personnes ayant `CAN_ADD_HOLON_PROPERTIES` et conserve une largeur adaptee a son libelle.

- 2026-09-16 : Holons : `CAN_EDIT_HOLON` autorise maintenant aussi la modification des valeurs heritees du modele. Les droits `CAN_ADD_HOLON_PROPERTIES`, `CAN_EDIT_HOLON_PROPERTIES` et `CAN_DELETE_HOLON_PROPERTIES` sont reserves aux proprietes supplementaires attachees directement au holon.

- 2026-09-16 : Mode découverte : les droits ne sont plus affichés ni modifiables dans les fiches de holon et de membre. L éditeur de modèles de holons est grisé et refusé, afin de conserver les droits éventuels provenant d un template sans pouvoir les changer. Les réglages visuels locaux, y compris icône et bannière, restent aussi masqués.

- 2026-09-16 : Structure : le titre des éditeurs de holon est maintenant porté par la barre du sous-drawer et ne se répète plus dans le formulaire. Les limites Admin et le texte d aide du modèle sont aussi masqués en mode découverte, comme la synthèse de type et de propriétés.

- 2026-09-16 : L agenda OMO peut maintenant importer en lecture seule un agenda Nextcloud CalDAV personnel depuis le menu Connecter, avec couleur propre, synchronisation manuelle et synchronisation periodique securisee.

- 2026-09-16 : Les synchronisations automatiques des agendas Nextcloud utilisent maintenant leur version CalDAV et ne rechargent les evenements qu apres un changement ; leur cadence normale est de deux heures.

## 2026-09-15

- 2026-09-15 : Team : les cartes privilegient maintenant prenom et nom, puis le nom d utilisateur lorsqu il est renseigne. Les adresses e-mail longues sont tronquees avec leur valeur complete au survol, et l adresse de la rubrique E-mail peut etre copiee depuis son icone au survol.

- 2026-09-15 : Projets : apres un retour depuis un document associe, l ouverture dun autre document recharge maintenant son propre contexte au lieu de reutiliser le document precedent, y compris lorsqu il nest pas visible dans le holon.

- 2026-09-15 : Projets : le sous-drawer de detail utilise maintenant la meme largeur que les sous-drawers Documents et Decisions.

- 2026-09-15 : Documents : les iframes Collabora autorisent explicitement la lecture et l ecriture du presse-papiers, pour permettre les copier-coller dans les documents.

- 2026-09-15 : Survey : ajout d’un mode « Tout public » avec lien de campagne, accès par e-mail/code sans création de compte OMO et rattachement automatique des réponses à l’organisation.

- 2026-09-15 : Survey : les questionnaires liés à une organisation enregistrent maintenant les réponses au fil de la saisie et reprennent à la première étape incomplète.

- 2026-09-15 : Les participants a un scrutin public disposent maintenant d un bouton de deconnexion. Il revoque leur lien personnel recu par e-mail et renvoie vers la demande d acces, y compris apres un retour arriere du navigateur. Un ancien lien affiche clairement qu il est invalide.

- 2026-09-15 : Les resultats intermediaires des scrutins sont maintenant regles separement pour l organisateur et pour les participants. Les participants ne les voient qu apres une reponse complete, et les resultats restent caches partout lorsque les deux options sont desactivees.

- 2026-09-15 : Les organisateurs peuvent maintenant autoriser ou verrouiller la modification des reponses deja soumises. Lorsqu elles sont verrouillees, les choix du participant restent visibles mais ne peuvent plus etre modifies.

- 2026-09-15 : Les reglages de visibilite des resultats intermediaires et de modification des reponses sont disponibles dans le panneau Configurer pour le jugement majoritaire, le vote et le consentement.

- 2026-09-15 : Dans l editeur multi-questions, les parametres generaux du scrutin sont maintenant regroupes sous les dates, avant les invitations, tandis que chaque question ne conserve que ses reglages propres.

- 2026-09-15 : Le menu des scrutins permet maintenant de dupliquer un scrutin dans un editeur pre-rempli. Aucun nouveau scrutin n est cree avant le premier enregistrement et les dates restent vides dans la copie.

- 2026-09-15 : La synchronisation CalDAV conserve maintenant un journal des changements et des suppressions de reunions, afin que les agendas connectes retirent les evenements supprimes dans OMO. Les suppressions depuis un client CalDAV respectent separement le droit `CAN_DELETE_EVENT`.

## 2026-09-14

- 2026-09-14 : Les auteurs de scrutins en cours voient maintenant, dans Gérer et sous chaque proposition verrouillée, les résultats intermédiaires : la répartition des mentions pour le jugement majoritaire, et le nombre de réponses pour le vote et le consentement.

- 2026-09-14 : Les principes de maturite organisationnelle de `index2.php` acceptent maintenant le gras Markdown limite a `**texte**`, y compris dans les traductions. Les appels Patreon et d evaluation de la maturite sont presentes comme des boutons, avec un espacement au-dessus du bouton de soutien.

- 2026-09-14 : Les sous-domaines des organisations ouvrent maintenant directement l application OMO sous `/omo/`, au lieu de l application de tutoriels.

- 2026-09-14 : Dans les votes anonymes, les propositions ne montrent plus leur auteur ni leur date de proposition. L echelle de jugement majoritaire est maintenant centree et limitee a 400 px de large.

- 2026-09-14 : Quitter une organisation met a nouveau a jour les references des Documents, y compris les champs de secretaire de proces-verbal, sans echec de requete preparee PDO.

- 2026-09-14 : La rubrique Decider presente une vue illustree de la collecte des avis et de la construction d un choix commun.

- 2026-09-14 : Le favicon de la page publique reprend maintenant le visuel iceberg d OMO.

- 2026-09-14 : La rubrique Communaute est illustree par une scene de construction collective.

- 2026-09-14 : Le parcours Du role a l action utilise cinq illustrations de manchots integrees sur fond bleu, avec des reperes numerotes et un affichage adapte au mobile.

- 2026-09-14 : Le bloc final d invitation a cooperer utilise le panorama iceberg fourni, sans les cercles ni les traits decoratifs precedents.

- 2026-09-14 : La page publique affiche maintenant les organisations ayant defini un logo, classees par leur derniere activite dans OMO et defilant en boucle lorsqu elles depassent la largeur disponible, dans une bande compacte de logos carres aux coins arrondis et nommes, avec une boucle de defilement sans blanc.

## 2026-09-13

- 2026-09-13 : Le domaine `omo2.org` sert maintenant `index2.php` a sa racine, tandis que les autres domaines continuent de servir `index.php`.

- 2026-09-13 : La section Du role a l action de la homepage presente maintenant cinq etapes reliees, avec pictogrammes, questions concretes et une boucle d apprentissage. Le parcours devient vertical sur mobile.

- 2026-09-13 : La homepage index2.php conserve maintenant les proportions des images, affiche les vues illustrees en entier et met davantage en valeur le logo OMO. La partie Documenter integre une illustration de l edition collaborative. Les textes soulignent la communaute et le portage du commun OpenMyOrganization par l association OpenGouvernance. Les appels d inscription attendent une date et un lien configures.

- 2026-09-13 : Une nouvelle homepage publique OMO2 est disponible dans `index2.php` : elle presente les quatre dimensions Structurer, Partager, Decider et Documenter, les valeurs du manifeste, la communaute, le modele open source, le soutien, la video de presentation avec chargement apres action, le prochain evenement configurable et les liens legaux existants. Les visuels et la feuille de styles dedies sont regroupes sous `img/omo2/` et `assets/omo2-home.*`.

- 2026-09-13 : Le module Evenements du tableau de pilotage affiche maintenant une vignette calendrier avec le mois en lettres, rassemble le holon et l horaire sur une ligne, et tronque proprement les titres, lieux et liens de visio. Les liens de reunion restent ouvrables directement. Dans toutes les cartes doubles du tableau, la carte est bornee par sa cellule de grille et sa liste flex utilise la hauteur complete disponible, alignee avec les deux cartes voisines. La feuille de styles OMO est versionnee pour que ce correctif soit recharge sans cache ancien.

- 2026-09-13 : La rubrique Partager affiche maintenant ses vues calendrier et projets dans un carrousel avec des commandes accessibles et des légendes synchronisées, plus concises sur une ligne.

## 2026-09-12

- 2026-09-12 : Le passage dun PV en relecture demande maintenant une confirmation explicite : cette etape empeche tout retour en preparation ou en reunion.

- 2026-09-12 : Les boutons de reordonnancement des points de PV conservent maintenant le focus sur la fleche utilisee apres chaque reconstruction de la liste, y compris apres la confirmation serveur, et recentrent les zones de navigation et de contenu sur le point deplace.

- 2026-09-12 : Les controles clavier de l ordre du jour des PV permettent maintenant de modifier la priorite avec les fleches haut et bas, ou de deplacer un point dans la liste lorsque ses fleches de reordre ont le focus. Les metadonnees des points affichent aussi des separateurs visuels.

- 2026-09-12 : Les editeurs Summernote gardent maintenant leur barre d outils visible en permanence, avec un debordement autorise pour que les menus de styles, de liens et de couleurs restent entierement accessibles.

- 2026-09-12 : Les points confidentiels restent maintenant visibles par l editeur du PV et la personne qui les porte, meme lorsque ces personnes ne sont pas marquees presentes. La liste ne peut donc plus les faire disparaitre pour leurs responsables.

- 2026-09-12 : Lorsqu un point de PV est marque traite, son champ Porté par est maintenant verrouille comme les autres champs, avec une protection equivalente cote serveur.

- 2026-09-12 : La barre Summernote du PV separe maintenant le surlignage des boutons d integration par un trait vertical discret. Les icones Document, Decision, Projet, Liste, Evenement et Indicateur utilisent une couleur neutre adaptee au theme, sans fond de survol distinct.

- 2026-09-12 : Les actions Sauvegarder et Effacer dun point de PV sont maintenant alignees a droite des parametres Porté par et Confidentiel, au lieu de la barre d outils de mise en forme.

- 2026-09-12 : La barre d outils des editeurs Summernote partages reste masquee au repos et apparait uniquement lorsque le champ est actif, sans disparaitre pendant l utilisation de ses commandes.

- 2026-09-12 : Les editeurs Summernote partages reprennent un style plus epure : barre d outils et contenu continus sur la meme surface, avec des commandes reduites a leurs icones et des etats de survol discrets.

- 2026-09-12 : La hauteur maximale du compteur de temps du PV est maintenant calculee selon la taille maximale utile de son cercle et la largeur de la colonne. Le reste de la hauteur reste disponible pour l ordre du jour.

- 2026-09-12 : Le cercle du compteur de temps du PV suit maintenant la hauteur de sa zone : il diminue dans une zone reduite et augmente dans une zone plus grande, avec une limite qui preserve la legende.

- 2026-09-12 : Le compteur de temps du PV peut etre redimensionne verticalement depuis sa poignee. Sa hauteur est bornee, son reglage est memorise dans le navigateur et il peut etre replie completement.

- 2026-09-12 : En affichage compact, les groupes de l ordre du jour des PV cachent aussi leur resume et affichent leur nombre de points dans un petit badge rond.

- 2026-09-12 : Le menu de classement des points de PV propose un affichage compact memorise dans le navigateur : apres application, seule la premiere ligne de chaque point reste affichee dans l ordre du jour.

- 2026-09-12 : La liste de presence du PV utilise une icone de groupe, adaptee automatiquement au mode sombre.

- 2026-09-12 : L auteur initial et l editeur du PV sont identifies par une icone de cle et une plume, adaptees automatiquement au mode sombre.

- 2026-09-12 : Les boutons scindes utilisent desormais une fleche a la meme hauteur que leur action principale. Les icones des informations d evenement de PV conservent aussi un contraste lisible en mode sombre.

- 2026-09-12 : Le bouton de classement de l ordre du jour des PV utilise maintenant une icone explicite. Les icones de classement et d ajout de dossier gardent un contraste adapte en mode sombre, comme celle d ajout de point.

- 2026-09-12 : Les rôles liés à un cercle englobant sont maintenant inclus dans les rôles du contexte courant, dans les points de PV comme dans la fiche de profil, avec leur libellé complet « Rôle (cercle source) » et un ordre alphabétique. La fiche de profil limite ce contexte aux rôles directs et liés ; les rôles des descendants restent dans l onglet de l organisation.

- 2026-09-12 : Les notifications standard restent maintenant visibles cinq secondes et affichent une fine barre de progression en bas, qui se met en pause au survol.

- 2026-09-12 : Les liens publics de partage de structure n ouvrent plus l application Projets ni les projets associes ; les listes de projets restent lisibles avec leur seul titre, sans detail, statut ni navigation. Cette restriction est egalement appliquee aux appels directs vers son API.

## 2026-09-11

- 2026-09-11 : L ordre du jour des PV propose un menu de classement sans tri, par priorite, date de creation, personne, role ou duree. La duree est croissante et les points sans duree restent a la fin. Une option separee melange les elements a egalite, puis les points peuvent etre regroupes par type et places en dernier lorsqu ils sont traites, tout en preservant l ordre obtenu. Les reglages sont memorises dans le navigateur et le menu reste visible au-dessus des panneaux, quelle que soit la largeur reglee de la colonne.

- 2026-09-11 : Les points a l ordre du jour des PV ont maintenant une priorite P1 a P5. La couleur est visible dans la liste de gauche et le cercle du point permet de la modifier directement.

- 2026-09-11 : Dans l ordre du jour du PV, la barre de priorite est plus large pour les points crees avant le debut de l evenement; les points ajoutes pendant la reunion gardent la barre fine.

- 2026-09-11 : Les parametres Documents permettent maintenant d activer ou retirer le format PV. Un bloc visible dans le meme ecran permet de renommer les libelles P1 a P5 pour chaque organisation.

- 2026-09-11 : Les nouveaux projets demarrent desormais en cours a la date du jour; le changement de statut reste un choix explicite. Lorsqu un projet est cree depuis un point de PV, il reprend aussi sa priorite.

## 2026-09-10

- 2026-09-10 : Dans l editeur de PV, selectionner du texte puis utiliser Projet ouvre directement la creation d un projet avec ce texte comme titre, la personne du point comme responsable et son role concerne comme contexte. Le texte reste en place en cas d annulation et nest remplace qu apres insertion du projet, meme lorsque le contenu etait encore du texte sans paragraphe.

- 2026-09-10 : Pendant l etape Reunion d un PV, son editeur peut utiliser les droits Collectif de ses propres roles et cercles dans les onglets Projets, Activites et Indicateurs. Ces droits respectent leurs portees, s ajoutent aux droits personnels habituels et cessent immediatement lors dune passation, dun changement detape ou sans le jeton de lediteur.

- 2026-09-10 : Les dossiers distants des Documents fonctionnent aussi avec le kDrive configure dans l organisation. Ils se parcourent et se rafraichissent comme les dossiers NextCloud, leurs fichiers gardent les droits du dossier et peuvent etre previsualises, telecharges ou ouverts dans Collabora selon leur format.

- 2026-09-10 : Les dossiers associes a un projet, y compris les dossiers NextCloud, se deplient directement dans la liste avec un retrait. Leurs sous-dossiers restent eux aussi deployables, tandis que les fichiers conservant une fiche ouvrent leur detail habituel.

- 2026-09-10 : Les menus des documents associes a un projet passent maintenant au-dessus des lignes suivantes lorsqu ils sont ouverts.

- 2026-09-10 : Les actions des evenements associes a un projet sont integrees a leur carte, et les dossiers associes ne proposent plus d ouverture dans un nouvel onglet.

- 2026-09-10 : Les dossiers NextCloud existants restent consultables lorsque leur reponse WebDAV ne fournit pas d identifiant de fichier : leur chemin reste prioritaire, et l identifiant ne sert de secours que lorsque ce chemin ne permet plus de retrouver le dossier.

- 2026-09-10 : Les événements associés à un projet disposent maintenant d un menu pour les modifier, les supprimer ou les dupliquer. La duplication ouvre uniquement un nouvel éditeur prérempli, conserve notamment les invités et le lieu, mais laisse les dates vides tant que le nouvel événement n est pas enregistré.

- 2026-09-10 : Les PDF issus dun dossier NextCloud utilisent maintenant le meme cadre de previsualisation en pleine hauteur que les fichiers televerses; les documents Collabora distants reprennent aussi leur cadre standard.

- 2026-09-10 : Les Documents peuvent maintenant contenir un dossier NextCloud reference par son chemin ou choisi dans larborescence distante. Son contenu est relu a chaque ouverture, applique les droits du dossier OMO et permet la previsualisation PDF, le telechargement et louverture Collabora des fichiers compatibles. Leur identifiant NextCloud est conserve et permet de retrouver puis mettre a jour le chemin apres un renommage ou un deplacement dans le dossier configure.

- 2026-09-10 : Les fichiers PDF televerses sont maintenant affiches directement dans le detail du document, sans carte ni titre interieurs. Leur URL d apercu porte le nom du fichier, ce que les lecteurs PDF de navigateur affichent correctement; les boutons Telecharger et Plein ecran sont disponibles cote a cote.

- 2026-09-10 : L ouverture directe dun document associe a un projet ouvre maintenant systematiquement son detail, y compris lorsque ce document nest pas affiche dans la liste courante ou que le drawer Documents etait deja charge.

- 2026-09-10 : Chaque projet dispose maintenant de sa discussion partagee, y compris lorsqu il est encore en proposition. Toute personne qui peut voir le projet peut y ecrire, sans devoir en etre responsable. Le detail affiche le total de messages dans son entete et, apres une intervention personnelle, le nombre de messages recus depuis celle-ci, sans compter ses propres messages ni afficher un compteur nul. Les actions de l entete restent alignees en haut.

- 2026-09-10 : Les reglages de notifications des Projets permettent maintenant de choisir les canaux pour les commentaires sur ses projets ou propositions et pour les discussions auxquelles on participe. Les notifications ouvrent directement le projet concerne.

- 2026-09-10 : Les indicateurs automatiques issus de tableurs et de Framacalc proposent maintenant les rythmes mensuel, trimestriel, semestriel et annuel, en plus des rythmes existants. Leur unique frequence de lecture sert aussi au classement et aux alertes des indicateurs, sans dupliquer une frequence de mesure classique. La creation et l edition utilisent maintenant le meme formulaire de source pour modifier le document, la feuille, la cellule ou la plage, sans recharger le drawer au changement de type. Le type de source peut aussi etre change lors de l edition, sans supprimer l historique des valeurs.

- 2026-09-10 : Les indicateurs relies a une cellule de Framacalc ou d un document tableur ne memorisent plus une nouvelle valeur identique a chaque synchronisation ; leur frequence configuree continue de declencher les lectures suivantes.

- 2026-09-10 : Le graphique d un indicateur automatique peut maintenant afficher son document source dans l application, avec une ouverture dans un nouvel onglet en secours.

## 2026-09-09

- 2026-09-09 : Chaque organisation concernee par une fusion de profils recoit maintenant une entree d historique nommant les deux profils. Cette entree invalide aussi le cache de structure de l organisation afin que ses membres et roles soient recalcules immediatement.

- 2026-09-09 : Lors d une fusion de profils, un compte superadmin est maintenant toujours conserve, meme si l autre profil avait ete choisi. L adresse principale du compte supprime devient aussi l adresse du profil d organisation sur ses anciennes appartenances lorsqu aucune adresse locale n y etait deja definie.

- 2026-09-09 : La connexion ne propose plus de creer un nouveau compte lorsqu une adresse est deja enregistree comme adresse secondaire d un profil dans une organisation. Elle demande alors d utiliser l adresse principale du profil existant, sans connecter automatiquement ce dernier.

- 2026-09-09 : L editeur de profil propose maintenant un onglet Outils pour fusionner deux comptes apres verification complete du second profil par code e-mail ou mot de passe, puis double authentification si elle est active. La personne choisit le profil conserve; les appartenances, roles, objets, auteurs, validations et historiques sont regroupes dans une transaction avant la suppression du compte en trop et le rafraichissement de la session.

- 2026-09-09 : Le droit contextuel `CAN_PROPOSE_PROJECT` permet maintenant de proposer un projet lorsqu il n est pas permis de le creer directement. La proposition reste grisee et privee entre son auteur et le role ou la personne cible; l auteur peut la completer ou la supprimer, tandis que le destinataire peut seulement l accepter ou la refuser. Un refus archive le projet et notifie son auteur avec un lien direct vers la proposition.

- 2026-09-09 : Le panneau d une proposition en attente precise maintenant le droit effectif de la personne connectee : edition et complement pour le proposeur, ou lecture seule et decision pour le destinataire.

- 2026-09-09 : Une personne qui devient membre du role cible peut immediatement accepter ou refuser sa propre proposition ; le parcours de decision masque alors les options de modification.

- 2026-09-09 : Les actions Accepter et Refuser sont aussi affichees directement dans le panneau de la proposition en attente, afin de rester visibles lorsque les actions de l entete du drawer ne sont pas rendues.

- 2026-09-09 : La creation dun sous-projet est maintenant accessible avec le meme droit de modification que son rattachement ; la sauvegarde applique ensuite le droit de creation ou de proposition du holon choisi.

- 2026-09-09 : Les sous-projets proposes restent affiches en gris dans le detail de leur parent, avec leur etat en attente ou refuse ; une proposition refusee ne disparait donc pas de cette liste pour son proposeur.

- 2026-09-09 : Le changement de statut dun sous-projet est maintenant soumis au droit de gestion sur son propre holon, cote interface comme cote serveur.

- 2026-09-09 : Les projets normaux enregistrent maintenant un etat explicite, ce qui retablit leur creation apres l ajout du cycle de propositions ; les erreurs de sauvegarde sont affichees dans la notification visible de la barre superieure.

- 2026-09-09 : L editeur d affectation de Team propose maintenant un bouton Annuler a droite du bouton Enregistrer ; depuis une fiche utilisateur, il revient a la fiche sans sauvegarder.

- 2026-09-09 : Les roles affiches dans la popup utilisateur proposent maintenant un menu d actions pour editer leur affectation avec le formulaire Team existant, puis rouvrent la fiche actualisee apres enregistrement.

- 2026-09-09 : La popup utilisateur affiche maintenant les budgets temps et argent de chaque affectation de role sur la ligne du titre, uniquement lorsque l application Budget est activee.

- 2026-09-09 : Les Memos classes depuis Telegram initialisent maintenant leur portee d edition dans le role ou le cercle cible, ce qui rend leur contenu editable dans OMO pour les membres autorises. Une migration repare aussi les documents deja classes sans regle d edition.

- 2026-09-09 : L ouverture dun evenement depuis le tableau de pilotage conserve maintenant la vue calendrier et le scope enregistres au lieu de forcer la vue locale du jour.

- 2026-09-09 : La reouverture du meme evenement apres un retour sur l ancrage resynchronise maintenant le drawer Calendrier et son sous-drawer Evenement, sans laisser le tableau de pilotage visible derriere le detail.

- 2026-09-09 : Les evenements affichent maintenant une icone document ouvrable lorsqu un PV ou un autre document y est associe, dans le calendrier comme dans le tableau de pilotage.

- 2026-09-09 : Le detail d un evenement propose maintenant la suppression du document associe avec confirmation, lorsque l utilisateur dispose des droits necessaires.

- 2026-09-09 : L ouverture d un document associe rejoue maintenant la route du sous-drawer et le rend visible sans recharger son contenu lorsqu il est deja disponible.

- 2026-09-09 : Le detail d un document permet maintenant aussi de supprimer un document lie a un evenement depuis le bouton poubelle de l en-tete, apres confirmation.

- 2026-09-09 : Le statut des evenements est maintenant editable avec les etats Brouillon, Option et Confirme. Les brouillons restent visibles uniquement par leur createur, tandis que les options et les dates confirmees sont marquees par une barre jaune ou verte.

- 2026-09-09 : Les notifications de nouvelles propositions utilisent maintenant le titre ou, a defaut, un extrait de leur description, et indiquent le scrutin concerne.

## 2026-09-08

- 2026-09-08 : Le graphique Budget distingue maintenant, dans chaque barre quotidienne, le temps pointe sur un projet, directement sur un role, ou directement sur un cercle, groupe ou organisation. La courbe de cumul et les references de budget continuent de porter sur le total.

- 2026-09-08 : Le libelle des projets bloques avec reactivation automatique indique maintenant directement la date et l etat de reactivation.

- 2026-09-08 : Un blocage manuel dont la date est depassee est maintenant signale visuellement comme un retard d attention, sans le confondre avec le retard de fin de projet.

- 2026-09-08 : Les projets disposent maintenant d un onglet Historique. Il retrace les changements d intitule, de statut, de dates et de blocage, y compris les reactivations automatiques et leur motif. L historique generique est desormais rattache a une cible de type et d identifiant indexes.

- 2026-09-08 : L historique de structure est maintenant lui aussi cible directement par type et identifiant. Les anciennes entrees ont ete rattachees a leur holon et le champ de cercle devenu redondant a ete retire.

- 2026-09-08 : Les messages d historique des projets precisent maintenant le statut, l intitule ou la date effectivement modifies, et l onglet Historique conserve une liste compacte.

- 2026-09-08 : Le nom du projet est maintenant mis en evidence dans chaque message de son historique.

- 2026-09-08 : Le cache de la representation de structure ne se reconstruit desormais que lorsqu une entree d historique cible un holon.

- 2026-09-08 : Les projets bloques enregistrent maintenant le motif d attente, une date de reexamen, et peuvent se reactiver automatiquement a cette date dans l etat Pret ou En cours. Le Kanban ouvre une popup pour ces informations, le formulaire de projet affiche un bloc conditionnel, et le motif apparait dans les vues Kanban, Liste et Gantt.

- 2026-09-08 : Le detail d un document propose maintenant un bouton Effacer avec une icone poubelle dans l entete du drawer, coherent avec les autres applications, avec confirmation puis rafraichissement de la liste.

- 2026-09-08 : Le bouton Fermer et le clic sur le fond du sous-drawer des Activites ferment a nouveau le detail, y compris dans le contexte des onglets PV.

- 2026-09-08 : L editeur de PV rafraichit maintenant la liste de presence apres une reprise de main ou un changement d etape, afin que ses cases refletent immediatement le droit d edition courant.

- 2026-09-08 : Le bouton d ajout de minutes de l evenement associe apparait maintenant des le passage du PV en etape Reunion, sans rechargement de la page.

## 2026-09-07

- 2026-09-07 : Les droits contextuels `CAN_EDIT_HOLON_BUDGET` et `CAN_EDIT_AFFECTATION_BUDGET` permettent maintenant de distinguer l edition des budgets propres aux holons de celle des budgets de leurs affectations. Ils sont regroupes dans la rubrique Budget de l editeur de droits et respectent les portees existantes, par exemple les elements directs d un cercle.

- 2026-09-07 : La nouvelle application Budget rejoint maintenant simplement le catalogue des applications disponibles : elle n est plus activee automatiquement dans chaque organisation et peut etre ajoutee explicitement depuis le selecteur d applications.

- 2026-09-07 : Le Timer propose maintenant sous son bouton une legende de travail sur une a trois lignes. Elle est enregistree uniquement apres modification sur la ligne active, puis conservee lors d un changement de holon ou de projet afin de nommer directement la nouvelle ligne.

- 2026-09-07 : La carte des holons du Timer recalcule maintenant son canvas apres chaque changement de place disponible, notamment lorsque la legende de travail s agrandit, afin de conserver des cercles ronds et centres.

- 2026-09-07 : Un glissement vertical du controle du Timer ouvre maintenant une feuille de pointages recents. Le compteur rejoint le haut de l ecran et les entrees terminees de la personne connectee peuvent etre consultees, corrigees (dates et legende) ou supprimees.

- 2026-09-07 : Lors d un switch, une ligne de moins de dix secondes est absorbee par la ligne precedente uniquement si celle-ci se terminait aussi par un switch et que les deux lignes sont separees de moins de cinq minutes. Sinon, la micro-ligne est retiree sans modifier l historique precedent.

- 2026-09-07 : Un suivi encore ouvert mais sans signal depuis plus de huit heures est clos automatiquement sans ajouter de temps, avec la raison Interrompu. Le Timer revient pret a demarrer et la timesheet signale cette ligne afin qu elle puisse etre verifiee.

- 2026-09-07 : Les pointages recents du Timer regroupent maintenant sur une seule ligne leur organisation, holon, projet eventuel et legende. Le holon est mis en gras pour rester rapidement identifiable.

- 2026-09-07 : Le retour du Timer sous la legende ne reserve plus de ligne vide. La timesheet est rechargee a chaque ouverture et accepte un geste de tirage vers le bas, depuis le haut de la liste, pour actualiser les pointages.

- 2026-09-07 : La timesheet affiche le chemin organisation, holon et projet une seule fois sur les pointages normaux; le rappel distinct reste disponible pendant leur modification.

- 2026-09-07 : Les modifications de pointage acceptent maintenant les valeurs `datetime-local` des navigateurs avec ou sans secondes. Une entree devenue indisponible est signalee comme telle au lieu d etre confondue avec une erreur de date.

- 2026-09-07 : Le Timer appelle maintenant son API par l URL neutre `/timer/api/worktime.php`, ce qui evite que les bloqueurs de suivi assimilent son demarrage a un traceur publicitaire.

- 2026-09-07 : La timesheet du Timer propose un bouton `+` pour ajouter manuellement un pointage oublie sur le holon actuellement selectionne, avec le projet courant lorsqu il est choisi. Le formulaire propose une heure de fin courante et un debut une heure plus tot, qui restent entierement modifiables.

- 2026-09-07 : Le segment de phase d elaboration du graphique de scrutin utilise maintenant le meme libelle Elaboration que le reste de l interface.

- 2026-09-07 : Les participants identifies par un lien public utilisent maintenant un pseudonyme stable dans les propositions anonymes et leurs discussions, meme lorsqu ils disposent aussi d un compte.

- 2026-09-07 : La signature d une proposition est alignee a gauche des actions de discussion et de modification, sur la meme ligne lorsque l espace le permet.

- 2026-09-07 : Les propositions d une consultation seule sont maintenant affichees sur le fond de page, separees par des traits gris clairs, tandis que leur formulaire d ajout reste dans son propre panneau.

- 2026-09-07 : Les propositions de scrutin peuvent maintenant ne comporter qu un descriptif, sans titre enregistre artificiellement.

- 2026-09-07 : Les informations publiques d une consultation seule indiquent maintenant que le mode de scrutin sera defini apres la consultation, sans afficher de messages sur des reponses ou resultats qui n existent pas encore.

- 2026-09-07 : La nouvelle application Budget, identifiee par une icone tirelire, affiche dans le contexte OMO courant le temps mesure par le timer sur les 30 derniers jours. Un role montre son temps direct, tandis qu un cercle, un groupe ou la racine cumule son sous-arbre. Le graphique horizontal reprend la representation des indicateurs cumules, avec les temps quotidiens en barres, la progression du cumul en courbe et leurs deux echelles. Les budgets temps des affectations actives ayant la meme recurrence sont additionnes dans une trajectoire de reference grise commune, qui repart de zero au debut de chaque jour, semaine, mois ou annee. Seules les durees effectivement confirmees par le timer sont comptees.

- 2026-09-07 : Les graduations temporelles du graphique Budget utilisent maintenant des pas lisibles et reguliers, par exemple 30 min, 1 h ou 1 h 30, sur quatre intervalles communs aux deux axes.

- 2026-09-07 : Chaque holon peut maintenant porter directement un budget temps et un budget argent, chacun avec sa propre recurrence journaliere, hebdomadaire, mensuelle ou annuelle. Ces valeurs sont stockees dans des colonnes SQL dediees afin de permettre leur aggregation future par cercle ou organisation, sans les confondre avec les budgets des affectations.

- 2026-09-07 : Le budget temps direct du holon apparait comme une reference distincte sur le graphique Budget. Lorsqu il existe, sa recurrence pilote les remises a zero du temps cumule ; le premier segment visible inclut aussi le temps mesure depuis le debut reel de la periode.

- 2026-09-07 : Les budgets temps et argent des affectations sont masques dans les formulaires et les cartes Team lorsque l application Budget n est pas active dans l organisation. Les valeurs stockees restent conservees et accessibles aux objets ou a une future API, tandis que le Timer demeure independant.

- 2026-09-07 : Les menus des processus et de leurs activites recurrentes permettent maintenant de les passer en checklist directe. La conversion conserve leur holon, titre, description, recurrence et delais, arrete la creation de nouveaux projets et conserve les projets deja generes comme historique.

- 2026-09-07 : L ouverture d un projet depuis une activite de processus bascule maintenant directement dans le holon rattache au projet.

- 2026-09-07 : Les elements ouverts directement depuis le tableau de pilotage basculent maintenant dans leur holon, notamment les projets, activites et indicateurs.

- 2026-09-07 : Les modules Projets, Activites et Indicateurs du tableau de pilotage peuvent maintenant afficher Tous les elements ou seulement Moi. Cette preference est enregistree avec la portee du module, apparait dans une capsule sur la fiche et filtre les elements selon leur responsable ou leur holon d attribution.

- 2026-09-07 : Les capsules de portee et d audience des modules du tableau de pilotage sont plus compactes.

## 2026-09-06

- 2026-09-06 : Les paramètres de l application Projets permettent maintenant de choisir les colonnes Kanban visibles et d activer ou masquer la priorité et l importance stratégique. Les valeurs masquées restent conservées afin de réapparaître si l option est réactivée.

- 2026-09-06 : La largeur du Kanban Projets suit maintenant le nombre de colonnes activées.

- 2026-09-06 : Les projets sans parent et sans rattachement à une propriété de type Projet sont maintenant signalés par une bordure gauche renforcée dans les vues Kanban, Liste et Gantt.

- 2026-09-06 : La taille des projets rejoint les classifications activables dans les paramètres de l application Projets, sans modifier les valeurs déjà enregistrées.

- 2026-09-06 : Les contenus de popup de la topbar qui n avaient pas leur propre espacement utilisent maintenant le conteneur sans bord partage, y compris les selecteurs et dialogues internes des editeurs de PV, Projets, Processus et Calendrier. Les entetes sticky et les contenus a defilement restent affleurants, tandis que les formulaires et retours simples gagnent un retrait interieur lisible.

- 2026-09-06 : Dans l editeur de PV, un bouton `+` a cote de l horaire permet aux personnes autorisees a modifier l evenement de prolonger la reunion de 5, 10, 15 ou 30 minutes. La nouvelle heure de fin et le minuteur sont mis a jour immediatement, les autres editeurs se resynchronisent, et les notifications de changement d horaire habituelles sont envoyees.

- 2026-09-06 : Depuis les onglets d applications d un PV, les fiches de detail s ouvrent maintenant dans les sous-drawers internes de l editeur sans modifier le hash global. Les applications remplacent uniquement la partie droite de l editeur afin de garder l ordre du jour, le minuteur et la barre de redimensionnement visibles. Tous les drawers internes des applications, notamment Documents, utilisent automatiquement une largeur limitee et une ouverture animee depuis la droite ; leur entete et leur bouton Fermer restent disponibles et un clic sur l arriere-plan les referme.

- 2026-09-06 : Dans l onglet Documents d une reunion, seuls les PV valides peuvent maintenant etre ouverts comme des documents ordinaires. Les PV en preparation, en cours ou en validation restent visibles pour le classement, mais leurs cartes ne declenchent plus l editeur d un second PV et ne peuvent donc plus remplacer ou fermer le drawer de la reunion courante.

## 2026-09-05

- 2026-09-05 : L editeur de PV propose maintenant des onglets d applications pour consulter Projets, Indicateurs, Processus et les autres apps actives sans quitter la reunion. Le bouton `+` permet d en ajouter plusieurs dans le contexte du holon associe au PV, chaque vue conserve en base sa propre portee, son tri et son mode d affichage, et les modeles de PV recopient ces onglets avec leur configuration. Ces vues restent absentes des invitations publiques, impressions et exports PDF.

- 2026-09-05 : La popup des applications de reunion affiche maintenant toute la selection courante : cocher ajoute un onglet et decocher le retire lors de l enregistrement. Les croix de suppression directe ont ete retirees pour eviter une suppression accidentelle.

- 2026-09-05 : Les onglets de reunion sont maintenant davantage espaces et separes verticalement pour mieux distinguer le PV, chaque application et le bouton de gestion, avec un defilement horizontal lorsque la place manque. L onglet PV reprend son icone Documents et les zones reagissent plus clairement au survol et a la selection grace a un fond colore et un contour renforce.

- 2026-09-05 : Le drawer plein ecran de l editeur de PV n affiche plus l en-tete superieur qui repetait le nom du document et l action Fermer deja disponibles dans son contenu.

- 2026-09-05 : Les groupes vides de l ordre du jour restent visibles lors des mises a jour automatiques, y compris pour les autres participants afin qu ils puissent y classer leurs points.

## 2026-09-04

- 2026-09-04 : Le bouton `Inviter` de l editeur de PV devient un bouton avec menu : sa fleche ouvre l envoi des invitations. Les membres et adresses e-mail externes invites recoivent un lien public unique qui affiche le PV et suit automatiquement les mises a jour tant que la reunion est en cours.

- 2026-09-04 : L envoi d invitations de PV distingue maintenant un echec de creation du lien public d un rejet SMTP et affiche le detail SMTP au responsable qui lance l envoi.

- 2026-09-04 : Le seed de la base Docker inclut maintenant la table `document_share_link`, deja declaree comme migree dans son historique SQL.

- 2026-09-04 : Les invitations de reunion utilisent maintenant un lien individuel qui ouvre le meme editeur de PV que l application, avec toutes ses dependances. Les invites, y compris externes, peuvent ajouter, modifier ou supprimer leurs propres points avant la validation, avec synchronisation et verrous partages.

- 2026-09-04 : Les informations de lecture seule et de derniere mise a jour d un point de PV sont maintenant affichees apres son contenu.

- 2026-09-04 : Les liens publics de reunion affichent maintenant la liste de presence avec les seuls noms des invites, ou leur e-mail lorsqu aucun nom n est disponible.

- 2026-09-04 : Lorsqu un lien public identifie un membre actif de l organisation, ce membre peut choisir le role concerne par ses propres points de PV. Les invites externes ne voient pas ce selecteur.

- 2026-09-04 : Les droits de changement d etape sont aussi reconnus sur un lien de reunion lorsqu il identifie le createur ou une personne autorisee du PV.

- 2026-09-04 : En relecture, les points de PV indiquent maintenant qu ils sont verrouilles et orientent les participants vers la discussion. Le chat de chaque point fonctionne aussi depuis un lien public de reunion, avec une attribution fiable aux invites externes comme aux membres.

- 2026-09-04 : Le passage d un PV en relecture conserve maintenant le drawer de preparation ouvert et recharge son contenu verrouille. Seule la validation ferme cet editeur pour ouvrir la vue normale du PV.

- 2026-09-04 : Les libelles, messages, invitations et dialogues de l editeur de PV et de sa page publique sont maintenant relus en francais et centralises dans leurs bundles de traduction, avec les accents, contractions et pluriels corrects.

- 2026-09-04 : Les editeurs Summernote du PV, des discussions et des formulaires partages proposent maintenant le meme surligneur a palette predeterminee. La palette permet aussi d effacer le surlignage de la selection.

- 2026-09-04 : Dans l editeur de PV, les roles proposes pour la personne en charge sont maintenant tries alphabetiquement en placant d abord ceux du cercle du document ou de son evenement. Les autres roles apparaissent apres une separation et precisent leur cercle entre parentheses.

- 2026-09-04 : La navigation depuis un projet vers un document resynchronise maintenant toujours le sous-drawer Documents avec le hash, meme lorsque le drawer principal avait deja ete affiche. Une ouverture locale qui echoue retombe aussi sur le rechargement cible du document au lieu de considerer silencieusement la route comme traitee.

- 2026-09-04 : L ancien endpoint IA experimental a ete retire avec sa cle tierce codee en dur. Le proxy d images historique ne transmet plus les cookies des visiteurs, refuse par defaut les sources distantes, bloque les adresses privees et reservees, limite les formats, tailles et delais, et n autorise une source HTTPS distante que si son domaine figure explicitement dans `GETIMG_ALLOWED_HOSTS`.

- 2026-09-04 : Les sessions PHP imposent maintenant des cookies Secure, HttpOnly et SameSite Lax, refusent les identifiants de session non initialises par le serveur et utilisent uniquement les cookies. Les erreurs PHP restent journalisees mais ne sont plus affichees aux visiteurs, y compris pendant le demarrage. Le fichier de configuration correspondant est explicitement inaccessible par HTTP.

- 2026-09-04 : Les journaux PHP et applicatifs sont maintenant ecrits par defaut dans `../log/`, hors de la racine publique. Les anciens emplacements `tmp/` et `telegram/data/` sont aussi bloques par Apache, et la redirection HTTPS tient compte du proxy d Infomaniak sans produire d URL mal formee.

- 2026-09-04 : Tous les champs declares comme HTML dans les objets metier sont maintenant nettoyes automatiquement a l ecriture et au chargement. Les titres, paragraphes, emphases, listes, tableaux, liens et couleurs de fond simples sont conserves, tandis que les scripts, contenus actifs, attributs evenementiels, protocoles dangereux et styles non autorises sont retires.

- 2026-09-04 : Les connexions par mot de passe, codes e-mail et demandes de reinitialisation sont maintenant limitees par compte et par adresse reseau avec des blocages temporaires persistants. Les anciens cookies contenant le hash du mot de passe ne sont plus acceptes. Les succes, echecs et limitations sont journalises sous `../log/auth/authentication.jsonl`, avec les adresses e-mail et IP remplacees par des empreintes HMAC.

- 2026-09-04 : Lorsqu une limite de connexion est atteinte, une alerte peut maintenant etre envoyee a l adresse d administration configuree. Elle est regroupee par evenement pendant une heure par defaut, afin de signaler une activite anormale sans notifier chaque demande normale de mot de passe oublie.

- 2026-09-04 : Un mot de passe peut maintenant etre reserve a CalDAV et CardDAV. La connexion web par mot de passe doit etre autorisee explicitement dans le profil ; sans cette autorisation, le code recu par e-mail reste le seul moyen de connexion au site.

- 2026-09-04 : La double authentification TOTP peut etre activee depuis le profil avec une application de validation et un QR code. Elle est requise pour chaque nouvelle connexion web, sauf sur les appareils explicitement memorises.

- 2026-09-04 : Pendant la validation TOTP, les champs de connexion de premiere etape sont maintenant masques : l ecran ne montre que le code de l application de validation et ne suggere plus, apres une redirection, que l adresse ou le choix de memorisation ont ete reinitialises.

- 2026-09-04 : La case Se souvenir de moi est placee directement sous le champ d identifiant, avant le choix d utiliser une autre adresse de l organisation.

- 2026-09-04 : L etape de double authentification porte un titre explicite, utilise le champ Code à 6 chiffres et un bouton Valider plus compact.

- 2026-09-04 : Les etapes de connexion par code e-mail et par double authentification expirent aussi dans le navigateur apres cinq minutes. Un ancien onglet restaure donc l ecran de connexion normal au lieu de demander un code TOTP deja invalide.

- 2026-09-04 : L image Docker prepare maintenant le repertoire prive `../log/` avec les droits du processus PHP, afin que les journaux d erreurs SQL et d authentification restent disponibles hors de la racine publique.

## 2026-09-03

- 2026-09-03 : Un timer mobile, concu comme une app plein ecran compacte, permet maintenant de choisir une organisation dans une liste verticale, puis un holon et un projet par trois vues navigables au swipe tactile, directement attachees a chaque panneau et tolerantes aux gestes diagonaux courts, y compris depuis la carte des holons. Son conteneur principal, ainsi que la carte des holons, sont bord a bord et sans libelle redondant ; les noms d organisations trop longs sont tronques sans defilement horizontal et la marque de la topbar suit l organisation choisie. Le picker partage affiche maintenant, comme la mini-navigation OMO, les libelles des holons contenus dans la cible plutot que son propre libelle, y compris apres son survol. Sa bulle courante reste visible, avec son libelle seulement lorsqu il s agit d un role, et les seuils de libelles sont abaisses a 9 px sur telephone. Un selecteur affiche par defaut les projets en cours, avec les statuts Pret, Bloque et A verifier disponibles ; leurs priorites utilisent les couleurs partagees, sont placees a gauche, trient la liste de P1 a P5 et leurs titres sont limites a deux lignes. Le panneau Projets reste vide avant la selection d un holon. Le retour qui demande de choisir un holon disparait des cette selection et toute erreur s efface automatiquement apres dix secondes. Le timer lance ou arrete le suivi du temps, change de cible sans perdre la ligne precedente, sauvegarde son avancement toutes les 30 secondes et reprend un suivi encore ouvert apres une interruption du telephone ou du navigateur.

## 2026-09-02

- 2026-09-02 : Les documents ouverts dans Collabora renouvellent maintenant leur jeton WOPI automatiquement vingt minutes apres leur chargement, puis quinze minutes avant chaque nouvelle echeance. Le renouvellement est signe, respecte les droits actuels et ne recharge pas l editeur.

- 2026-09-02 : Les tableaux blancs collaboratifs reprennent maintenant la langue choisie dans OMO par chaque utilisateur a leur ouverture. La langue reste incluse dans le jeton d acces signe et ne peut donc pas etre modifiee par le navigateur.

- 2026-09-02 : Les boutons d insertion de blocs placent maintenant automatiquement le focus et le curseur dans leur editeur Summernote avant d ouvrir le selecteur.

- 2026-09-02 : Les documents enregistrent maintenant la derniere date a laquelle leur detail a ete affiche, sans considerer les listes comme une consultation. Cette information pourra servir a reperer les documents inutilises lors d un futur archivage.

- 2026-09-02 : Les collections dbObject peuvent maintenant hydrater directement tous les objets, ou seulement les champs demandes. La lecture ulterieure d un champ absent recharge uniquement l objet concerne, ce qui evite le schema une requete pour les IDs puis une requete par element dans les ecrans qui parcourent une collection complete.

- 2026-09-02 : Les listes Calendrier, CalDAV, Documents, Projets, PV, Checklists, Indicateurs et Decisions utilisent cette hydratation lorsqu elles parcourent tous leurs elements. Les documents evitent en plus de transferer leurs contenus HTML et brouillons pour une simple liste, tout en les rechargeant seulement a l ouverture d un document.

- 2026-09-02 : La liste Projets precharge aussi les holons et responsables distincts en deux lots. Les fiches Kanban, liste et Gantt ne relisent donc plus un holon et un utilisateur par projet; les responsables recoivent uniquement leurs quatre champs d affichage.

- 2026-09-02 : Les listes Documents, Calendrier, Decisions, Regles, Statistiques, Equipe et Projets remplacent maintenant leur contenu par un squelette scintillant pendant les rechargements distants declenches par les filtres ou la portee. La liste Documents calcule aussi l activite des dossiers et la presence d enfants en memoire apres une seule lecture de metadonnees, au lieu de refaire une requete par dossier et par document supprimable. Les evenements lies aux PV sont egalement charges par lot.

- 2026-09-02 : Les calendriers CalDAV contextuels utilisent maintenant un cache fichier par organisation, revision, utilisateur et requete. Toute sauvegarde ou suppression d evenement ou d invitation change immediatement de revision; les anciennes revisions deviennent inaccessibles sans attendre, puis le cron les supprime apres une heure. Un verrou evite aussi plusieurs reconstructions simultanees du meme calendrier.

- 2026-09-02 : Les verrous de l editeur de PV sont maintenant renouveles en une seule requete legere pour tous les points detenus par la session, sans reconstruire le document, ses auteurs, sa structure et ses discussions. La fermeture libere egalement tous les verrous en un seul appel, et une acquisition reussie ne regenere plus le contenu complet du point.

- 2026-09-02 : Les boutons de sauvegarde des evenements, documents, indicateurs, activites, processus, anciennes checklists, regles et editeurs de gouvernance sont maintenant grises pendant toute la requete. Une seconde soumission est ignoree jusqu au retour du serveur, puis les actions sont reactivees si la sauvegarde echoue. Les formulaires Calendrier et Projets utilisent aussi des identifiants distincts et un verrou de soumission local pour eviter qu un drawer cache ou un second gestionnaire ne cree un doublon.

- 2026-09-02 : Les en-tetes des applications Activites, Checklists, Calendrier, Documents, Regles, Projets, Team, Indicateurs et Decisions proposent maintenant une fleche accolee a Enregistrer pour les admins. Les vues de portee, tri et presentation peuvent etre sauvegardees en base pour l organisation ou son type de holon; le super admin peut aussi definir les memes defauts pour toutes les organisations. Les vues personnelles locales restent prioritaires.

- 2026-09-02 : En mode Decouverte, les utilisateurs non administrateurs ne voient plus Enregistrer la vue dans les applications : Appliquer conserve uniquement un changement temporaire, tandis que les admins enregistrent toujours les valeurs par defaut collectives.

- 2026-09-02 : En modes Autonome et Expert, Restaurer la vue par defaut efface la preference locale de l utilisateur et reapplique immediatement le defaut enregistre pour l organisation, le type de holon ou l application.

- 2026-09-02 : Les vues des applications suivent maintenant trois niveaux persistants : chaque utilisateur garde sa vue par holon dans `user_holon`, l admin d organisation definit un defaut pour le modele directement herite, et le super admin definit les valeurs globales par type de holon. L effacement d une vue personnelle ou de modele laisse automatiquement place au niveau precedent.

- 2026-09-02 : La fleche accolee a Enregistrer forme maintenant un groupe compact sans arrondi interieur. Son menu rassemble les enregistrements, puis les restaurations et suppressions de defauts sous un separateur.

- 2026-09-02 : Dans l editeur du tableau de pilotage, les actions Enregistrer et Restaurer sont maintenant regroupees : la fleche du bouton Enregistrer ouvre un seul menu, avec les sauvegardes puis les restaurations separees visuellement.

- 2026-09-02 : Les droits et les defauts du tableau de pilotage sont simplifies : le super admin agit par type de holon, l admin d organisation par modele directement herite, l admin de holon par holon en Autonome et Expert, et chaque membre conserve sa propre vue en Expert. Chaque niveau peut effacer sa valeur pour laisser reprendre le niveau suivant.

- 2026-09-02 : La detection des admins de holon s appuie sur leur affectation active et son marqueur admin, sans dependre du marqueur technique d appartenance, afin que leurs defauts de tableau restent modifiables en Autonome et Expert.

- 2026-09-02 : La sauvegarde des defauts de tableau utilise maintenant exactement le meme calcul d admin de contexte que le panneau de structure : un membre admin d un role de pilotage est reconnu administrateur de son holon parent.

- 2026-09-02 : Les vues sauvegardees des applications sont maintenant relues par toutes les applications a leur ouverture. Les changements temporaires de session restent prioritaires, puis viennent la vue personnelle en base et les defauts serveur; les anciennes vues du navigateur ne masquent plus ces defauts.

- 2026-09-02 : Le stockage des vues valide maintenant les champs propres a chaque application, y compris les filtres Type et Methode de Decisions. Les acces personnels sont reserves aux membres actifs de l organisation ou au super admin.

- 2026-09-02 : Les droits du tableau de pilotage sont calcules par un helper partage entre son rendu et son API. Les anciens niveaux de defauts globaux par organisation et templates globaux, devenus inaccessibles, ont ete retires du code tout en laissant les anciennes clefs JSON sans effet.

- 2026-09-02 : Les modules de listes du tableau plafonnent maintenant leur hauteur a deux fois leur largeur ou 80 % de la fenetre, avec un defilement interne. Les listes tronquees indiquent aussi combien d elements restent a consulter.

- 2026-09-02 : La limite de hauteur des listes du tableau est maintenant de 40 % de la fenetre pour une fiche simple et de 80 % pour une fiche double, tout en restant plafonnee par deux fois la largeur du module.

- 2026-09-02 : Les listes filtrees du tableau de pilotage affichent maintenant les 20 premiers elements du filtre selectionne et recalculent le nombre restant. Les projets indiquent aussi leur statut par une barre laterale coloree et affichent le responsable a cote du holon lorsqu il est defini.

- 2026-09-02 : Les lignes des listes du tableau de pilotage conservent maintenant leur hauteur naturelle, avec le defilement interne qui prend le relais lorsque la fiche atteint sa limite.

- 2026-09-02 : Le filtre Pour moi du module Evenements applique maintenant exactement la meme pertinence personnelle que le calendrier, afin de ne pas inclure les reunions grisées. Le lieu est affiche avec son mode (virtuel, presentiel ou mixte) et ses details lorsqu ils sont disponibles.

- 2026-09-02 : L editeur des holons masque la couleur hors mode Expert et retire l edition des droits en mode Decouverte, sans effacer les valeurs deja enregistrees.

## 2026-09-01

- 2026-09-01 : La leftbar masque et rouvre maintenant un drawer d application avec son sous-drawer en un seul clic. Le repli decoche l application et restaure le tableau de pilotage, tandis que la derniere fiche projet, document ou autre vue detaillee reste disponible lors d un passage temporaire vers une autre application du meme holon. La reouverture reutilise le contenu deja charge lorsque l application et le holon sont identiques, sans nouvel appel inutile; le passage d une fiche a une autre recharge uniquement le sous-drawer concerne.

- 2026-09-01 : Les activites et les elements de processus acceptent maintenant les heures comme unite pour l affichage anticipe, le passage en retard et les autres delais relatifs.

- 2026-09-01 : Le tableau de pilotage propose maintenant un module Activites. Ses compteurs filtrent les activites bientot a faire, a faire et en retard selon leur fenetre d anticipation et leur occurrence manquee, sans les confondre avec les processus qui creent des projets.

- 2026-09-01 : Chaque fiche du tableau de pilotage peut maintenant etre configuree individuellement. Sa portee Local, Enfants directs ou Descendants est enregistree dans la disposition et s affiche discretement dans son en-tete; les portees qui ne sont pas pertinentes pour un holon, notamment un role sans enfant, reviennent automatiquement a Local. Le filtre global et sa recherche rapide ont ete retires du tableau.

- 2026-09-01 : Les sauvegardes du tableau distinguent maintenant les preferences personnelles en Expert, les vues propres aux holons, les templates directement herites et les quatre types de base Organisation, Cercle, Role et Groupe. Les admins d organisation gerent ces valeurs pour leur organisation; le super admin peut en plus definir le defaut global et les variantes globales par type, sans tenter de partager les templates propres a une organisation.

- 2026-09-01 : Le bouton de retour aux valeurs par defaut du tableau peut maintenant effacer la vue personnelle, puis via sa fleche les valeurs par defaut du holon, du template direct ou des types de base autorises. Le defaut global pour toutes les organisations reste volontairement protege de cette suppression.

- 2026-09-01 : Les actions de sauvegarde, de suppression et de fermeture de l editeur du tableau sont maintenant compactes et les deux actions principales peuvent tenir cote a cote sans etirer excessivement son en-tete.

- 2026-09-01 : La fiche Evenements compte maintenant les rendez-vous planifies sur les trente prochains jours, pour tous puis pour l utilisateur courant. Ses compteurs basculent la liste sans rechargement, et une liste simple ou double reste bornee avec defilement lorsqu elle contient davantage d elements.

- 2026-09-01 : Une activite affichee en avance reste libellee `Bientot a faire` en bleu. Des son heure attendue, elle devient `A faire` avec la meme couleur, avant de passer au rouge uniquement lorsqu une occurrence complete est manquee.

- 2026-09-01 : Le resume d une activite conserve maintenant le resultat de sa derniere occurrence, faite dans les temps ou en retard. La frise de regularite ajoute separement la prochaine occurrence a venir, et une occurrence precedente sans validation bascule en manque des l ouverture de la fenetre d anticipation suivante.

- 2026-09-01 : L import OMO 1 convertit maintenant les anciennes listes recurrentes en activites directes sur leurs holons, sans creer de processus, de projet ni de conteneur intermediaire. L application Activites est activee automatiquement lors de cet import.

- 2026-09-01 : L état des activités récurrentes repose maintenant sur la date réelle du dernier contrôle et sur des fenêtres entre deux occurrences. Un contrôle tardif reste attribué à l occurrence précédente et apparaît en jaune; un intervalle complet sans contrôle apparaît en rouge. La période d anticipation permet de valider l occurrence suivante en avance, tandis que les activités bientôt attendues apparaissent en bleu et les suivantes en gris.

- 2026-09-01 : La date de création d une activité borne désormais son historique : aucune occurrence ni aucun état antérieur ne sont affichés, ce qui évite de présenter une nouvelle activité comme déjà en retard.

- 2026-09-01 : La frise de régularité s adapte maintenant à toute la largeur du sous-drawer, sans ascenseur horizontal lorsqu il y a peu d occurrences.

## 2026-08-31

- 2026-08-31 : Une application Activités est disponible par holon. Ses activités récurrentes ne créent pas de projet et se valident par un clic directement dans la liste. La vue regroupe les activités par récurrence avec des titres collants, une recherche et des filtres de portée et d état; le retard est exprimé en jours. Chaque validation garde l occurrence attendue, l heure et la personne, avec une frise de régularité positionnée sur les dates réelles dans le détail de l activité.

- 2026-08-31 : L ancienne application de listes d actions est maintenant presentee comme Processus dans toute l interface. Ses composants sont nommes etapes lorsqu ils progressent autour d une date de reference, et activites lorsqu ils suivent une planification independante. Les nouvelles routes utilisent `#processus` et les anciens liens restent compatibles.

- 2026-08-31 : Le tableau de pilotage OMO devient configurable par utilisateur et par holon. Un editeur en sous-drawer permet de selectionner une ou deux cases voisines dans une grille a deux colonnes, puis d inserer, remplacer ou supprimer des modules simples, doubles horizontaux ou doubles verticaux.

- 2026-08-31 : Sept modules initiaux sont disponibles : regles a surveiller, projets et priorites, anniversaires Team, documents crees ou modifies sur sept jours, prochains evenements, historique de structure et indicateurs en retard. Les compteurs des regles, projets et documents filtrent leur liste au clic.

- 2026-08-31 : Les modules du tableau possedent maintenant un registre extensible, un chargeur de donnees et un gabarit propres sous `/omo/api/dashboard/modules/`. Cette structure prepare plusieurs variantes pour une meme application, notamment de futures fiches Decision.

- 2026-08-31 : La disposition est stockee dans les parametres de `user_holon`. Une ligne technique peut conserver ces preferences sans compter comme appartenance au holon, grace au nouveau marqueur `is_membership`.

- 2026-08-31 : Les fiches du tableau alignent maintenant leur contenu en haut, adaptent leur hauteur minimale aux listes disponibles et compactent leurs compteurs. Elles passent aussi sur une seule colonne selon la largeur reelle du panneau, meme sur un ecran large.

- 2026-08-31 : Les admins d organisation peuvent enregistrer une disposition comme defaut du holon courant ou de toute l organisation depuis la fleche du bouton Enregistrer. Lorsqu aucune preference personnelle n existe, le tableau applique successivement le defaut du holon, celui de l organisation, puis la disposition standard.

- 2026-08-31 : Le menu de sauvegarde distingue maintenant les droits d admin du holon, d organisation et de site. Le super admin active peut aussi definir une disposition globale, appliquee aux organisations qui n ont pas encore choisi leur propre defaut.

- 2026-08-31 : Une fiche de tableau de pilotage qui occupe deux lignes verticales attribue maintenant toute sa hauteur supplementaire a sa liste, pour les sept modules; sur une colonne, la hauteur compacte est conservee.

- 2026-08-31 : Les droits du tableau de pilotage suivent maintenant le niveau d interface : en Decouverte, seuls les admins d organisation ou de site definissent les modeles generiques; en Autonome, les admins de holon definissent leur vue par defaut; en Expert, chaque membre peut enregistrer ou reinitialiser sa vue personnelle.

- 2026-08-31 : En modes Autonome et Expert, un admin d organisation peut enregistrer un tableau de pilotage pour le modele dont herite le holon affiche, par exemple Cercle, Role ou Facilitation. Ces variantes sont resolues avant les defauts generiques de l organisation et du serveur; un super admin peut egalement definir leur equivalent global.

- 2026-08-31 : Apres une sauvegarde ou un retour aux valeurs par defaut du tableau de pilotage, le panneau est maintenant recharge de force afin d afficher immediatement la nouvelle disposition.

- 2026-08-31 : Le menu de sauvegarde etendu du tableau de pilotage occupe maintenant jusqu a 480 px et reste aligne a droite sur sa fleche, afin de se deployer vers la gauche.

## 2026-08-28

- 2026-08-28 : Les popups reposent maintenant sur une zone interne bornee plutot que sur un calcul entre hauteur dynamique et marges. Une tolerance basse de deux pixels evite les arrondis qui declenchaient des barres de defilement pour quelques pixels de depassement, tandis que les tableaux larges peuvent garder leur propre zone horizontale.

- 2026-08-28 : Dans Team, le menu d un membre permet maintenant d editer son affectation : focus, budget temps et budget argent, avec une recurrence par jour, semaine, mois ou annee, ainsi qu une date limite de reconfirmation ou d arret. Les budgets sont affiches l un sous l autre dans les fiches de membres, tandis que la popup aligne Focus et date limite sur une ligne. Dans les fiches, la date limite reste sous la date d affectation et la colonne des dates laisse davantage de place aux mois longs. Les affectations en retard sont reperees par un rouge discret en fiches et en vue compacte. Le bloc Focus conserve ses retours a la ligne sans en ajouter avant sa valeur. La popup reutilise directement le cadre de la modale pour eviter une bordure interne et un defilement superflu.

- 2026-08-28 : Dans le panneau de structure, les vignettes des membres d un role affichent maintenant une ligne Focus dans leur infobulle lorsqu il est renseigne.

- 2026-08-28 : Dans Team, les membres d un role affichent leur focus a la place de l e-mail deja visible sous leur nom. La colonne Telephone de la vue compacte devient egalement Focus dans ce contexte.

- 2026-08-28 : Un prototype autonome de test de maturite organisationnelle est disponible dans `/survey/`. Il presente les 10 principes un par un, distingue l affinite, les perceptions d aujourd hui et les aspirations pour demain, puis les compare dans un radar interactif a 10 axes. La zone 5 signale le risque d aller trop loin et le parcours avance automatiquement. Apres un retour en arriere, le bouton Suivant reste disponible uniquement sur les etapes deja remplies, puis l automatisme reprend des la premiere etape incomplete. Les choix sont presentes directement par leur intitule, sans libelle Situation suivi d un numero.

- 2026-08-28 : Les resultats du questionnaire proposent maintenant trois axes OMO a fort potentiel. Pour chacun des dix principes, le parcours associe des capacites concretes d OMO a cinq niveaux et n affiche que les etapes situees entre le niveau actuel et le niveau vise. Le cinquieme niveau garde un rappel de vigilance.

- 2026-08-28 : Dans le questionnaire, le passage d Aujourd hui a Demain devient visible meme apres un choix bas dans la liste : la page remonte les deux reperes et active clairement Demain. Sur ecran large, ces reperes restent visibles pendant la lecture des propositions.

- 2026-08-28 : Le questionnaire de maturite peut maintenant etre enregistre. Il genere un lien public court limite a la situation actuelle et un lien prive qui ouvre directement le rapport final ; le bouton de relecture permet ensuite de modifier les reponses avant de sauvegarder le meme resultat. Sur un resultat deja enregistre, Sauver les modifications reste desactive tant qu aucune reponse ne change, tandis que Obtenir mes liens reste disponible. Un resultat peut aussi etre associe a un compte puis a une organisation OMO avec le flux de connexion par code e-mail existant. Les reponses sont stockees une par principe et par score, ce qui prepare les moyennes et comparaisons entre membres.

- 2026-08-28 : La vue publique ajoute la legende des dix principes a cote du radar. Chaque element de cette legende ouvre directement le detail correspondant plus bas dans la page. Le radar et les details montrent maintenant la situation actuelle et la situation souhaitee afin de rendre l ambition visible ; les reperes Aujourd hui et Demain sont places sous le radar.

- 2026-08-28 : Le survol ou le focus d un principe dans la legende publique met en evidence ses deux points Aujourd hui et Demain sur le radar, tout en attenuant les autres reperes.

- 2026-08-28 : Apres l association d un resultat de maturite a une organisation OMO, la page revient directement au rapport prive. L organisation deja associee est preselectionnee lors d une nouvelle ouverture.

- 2026-08-28 : Le questionnaire peut maintenant etre envoye aux membres, holons et parties prenantes externes d une organisation. Chaque lien recu fixe l organisation evaluee, cree ou retrouve le compte associe a l e-mail lors de la sauvegarde, et permet ensuite au repondant de mettre a jour sa propre perception sans devenir membre de l organisation. Les reponses liees a ces invitations ne produisent pas de lien public.

- 2026-08-28 : Seuls les admins d une organisation peuvent maintenant lancer une campagne d evaluation : les autres organisations ne sont pas proposees dans le selecteur et l API applique la meme verification.

- 2026-08-28 : Une premiere evaluation ouverte depuis une invitation est maintenant enregistree automatiquement des l affichage du rapport final. Si le reseau empeche cet enregistrement, les reponses restent sur l appareil et le bouton de sauvegarde reste disponible.

- 2026-08-28 : Dans le rapport du questionnaire, les actions de sauvegarde et de relecture sont placees directement apres le radar ; les pistes OMO et le redemarrage restent a la fin des resultats.

- 2026-08-28 : Une page publique par organisation est disponible dans `/survey/organization.php?id=...`. Elle utilise la banniere, le logo et la couleur de l organisation, puis affiche les moyennes Aujourd hui et Demain, la participation des membres et la dispersion de l affinite pour chaque principe.

- 2026-08-28 : La presentation publique compacte maintenant l identite de l organisation au-dessus du radar, avec la participation, le graphique et sa legende dans une seule carte visible des le premier ecran sur ordinateur. Les compteurs de membres et d evaluations ne sont plus affiches.

- 2026-08-28 : Le radar de cette carte utilise maintenant presque toute la surface disponible : son rayon est augmente, il est aligne en haut et la legende passe sur deux colonnes afin de supprimer le grand vide vertical provoque par sa hauteur. Seule la legende conserve un fond discret pour rester lisible sur la banniere.

- 2026-08-28 : La page publique d organisation adopte une carte d identite complete inspiree de la maquette : bandeau avec logo et participation, radar et synthese dans une carte a gauche, puis liste illustree et cliquable des dix dimensions a droite. La courbe bleue pointillee represente Aujourd hui et la zone turquoise Demain ; les fiches detaillees restent disponibles sous la carte.

- 2026-08-28 : Les fiches detaillees du rapport collectif indiquent maintenant, pour chaque principe, si les reponses sont alignees, dispersees ou polarisees pour Aujourd hui, Demain et l adhesion au principe. L adhesion reste affichee sur 5, mais son diagnostic de convergence remplace l ecart type. Une cartographie exploratoire rapproche aussi les profils complets selon leurs 30 reponses, retient de deux a cinq groupes selon leur separation statistique et resume les dimensions qui caracterisent chaque groupe avec leur score moyen, sans exposer l identite des participants.

- 2026-08-28 : Sous les groupes, le rapport fait emerger deux terrains communs distincts : les quatre constats d aujourd hui et les quatre destinations de demain les plus partages. Chaque liste possede son propre classement par un indice d alignement de 0 a 100 fonde sur la variance : 100 lorsque toutes les personnes choisissent le meme niveau, 0 pour une repartition uniforme entre les cinq niveaux ou une dispersion encore plus forte.

- 2026-08-28 : Les formulations courtes des situations dans le terrain commun et les fiches detaillees donnent acces au texte complet de la proposition dans une infobulle, au survol comme au focus clavier.

- 2026-08-28 : Lors du passage automatique d Aujourd hui a Demain, le defilement cible maintenant la barre des periodes elle-meme afin que sa marge sticky protege aussi la premiere proposition contre un masquage sous la barre.

- 2026-08-28 : Les infobulles des diagnostics d alignement, de dispersion et de polarisation indiquent maintenant la taille de l echantillon et l ecart type utilises pour la lecture. Le meme detail statistique est disponible sur les indices d alignement du terrain commun.

- 2026-08-28 : Dans le questionnaire, le resume de chaque principe propose maintenant un lien En savoir plus. Il ouvre un drawer depuis le bas de l ecran avec le texte complet du principe tel qu il figure dans le manifeste.

- 2026-08-28 : Le bouton de fermeture du drawer reste maintenant ancre en haut a droite sur les petits ecrans, meme lorsque le titre du principe se replie sur plusieurs lignes.

- 2026-08-28 : La note sous les reponses indique maintenant que le questionnaire est anonyme et donne acces directement a la politique de confidentialite d OMO.

- 2026-08-28 : La politique de confidentialite s ouvre maintenant dans un drawer depuis le bas de l ecran, avec sa version integree pour rester lisible sur mobile sans quitter le questionnaire.

- 2026-08-28 : La politique de confidentialite identifie maintenant OpenMyOrganization et sa gamme de logiciels derives (EasyPV, EasyCIRCLE, EasyMEMO et toute la gamme Easy). Elle precise aussi que des donnees peuvent etre anonymisees et agregees pour des statistiques et des etudes academiques sur l impact des modes de gouvernance, sans vente ni usage commercial.

- 2026-08-28 : Le layout du questionnaire utilise maintenant un shell responsive et des cartes de choix generiques partagees. La progression, les surfaces et les gouttieres mobiles ont ete retravaillees pour garder davantage de largeur utile sur telephone.

- 2026-08-28 : La progression du questionnaire propose maintenant vingt etapes visuelles. Les etapes deja remplies servent de raccourcis, tandis que les etapes non encore parcourues restent inactives.

- 2026-08-28 : Sur telephone, le rapport compile par organisation supprime le cadre exterieur de son en-tete afin de liberer davantage la largeur utile.

- 2026-08-28 : Le rapport compile par organisation propose maintenant un bouton d'impression avec une mise en page papier dediee, un graphique compact, des cartes de listes stables, des fonds sobres et sans cadre exterieur superflu.

- 2026-08-28 : Les groupes de perceptions du rapport d'organisation permettent maintenant de filtrer le radar et de revenir a la vue globale en cliquant une seconde fois sur le groupe actif.

- 2026-08-28 : Le pourcentage de progression commence maintenant a 0 % et reserve les derniers 5 % a l affichage du rapport final, au lieu d afficher 5 % avant toute reponse.

- 2026-08-28 : Le sous-titre d introduction du questionnaire parle maintenant de la culture de l organisation plutot que de sa maturite.

- 2026-08-28 : La duree indicative du questionnaire est maintenant estimee a environ 15 minutes.

- 2026-08-28 : La page de titre ne mentionne plus le stockage local des reponses et affiche son lien vers la politique de confidentialite en bas de page, avec ouverture dans le drawer.

- 2026-08-28 : Le titre du questionnaire est maintenant « Votre culture organisationnelle en perspective ». Lorsqu il est associe a une organisation, le sous-titre nomme cette organisation avec une formulation neutre qui evite les contractions variables de et du.

## 2026-08-27

- 2026-08-27 : Un service Docker local SpaceDeck Open est disponible sur `https://whiteboard.localtest.me`, avec proxy HTTPS/WebSocket, stockage persistant et configuration prete pour un futur controle d acces OMO.

- 2026-08-27 : Une page de test locale ouvre maintenant un tableau blanc SpaceDeck dans une iframe avec un acces invite, sans creation prealable de compte.

- 2026-08-27 : Le fork local de SpaceDeck peut maintenant deleguer son controle d acces a OMO : chaque jeton court est lie au tableau, a l utilisateur et au droit lecture/ecriture. Le nom OMO verifie est utilise pour l interface, les curseurs et les metadonnees, sans faire confiance au nom envoye par le navigateur.

- 2026-08-27 : La page de test SpaceDeck utilise desormais l utilisateur OMO connecte et permet de verifier les modes edition, lecture seule et acces refuse.

- 2026-08-27 : Les Documents peuvent maintenant creer un type `Whiteboard collaboratif` : un tableau SpaceDeck est provisionne automatiquement, ouvert dans une iframe avec les droits OMO, puis supprime avec le document.

- 2026-08-27 : Le fork SpaceDeck propose maintenant un objet Post-it base sur une forme carree, avec ombre et reduction automatique de la taille du texte pour le maintenir dans ses limites.

- 2026-08-27 : Le Post-it est maintenant accessible comme outil autonome dans la barre d outils et se place au prochain clic dans le tableau blanc.

- 2026-08-27 : Le texte des Post-it ne se dedouble plus et sa taille se reduit desormais dans une zone de texte contrainte.

- 2026-08-27 : L ajustement de texte des Post-it est declenche pendant la saisie, le collage et la suppression, puis conserve la meme taille apres la fin de l edition.

- 2026-08-27 : Le calage d un import OMO 1 sur un modele propose maintenant de ne pas importer une propriete source, sans recreer sa valeur sur les instances associees.

- 2026-08-27 : La configuration globale de SpaceDeck est maintenant disponible dans Admin du serveur : URL publique, URL interne optionnelle, jeton de provisioning et cle de signature des acces, avec un test qui cree puis supprime un tableau temporaire.

- 2026-08-27 : Le menu de creation des Documents est maintenant groupe par familles, avec le dossier en tete, des separateurs visuels et le tableau blanc collaboratif a la fin. Un classeur collaboratif cree desormais un fichier ODS directement editable dans Collabora.

## 2026-08-26

- 2026-08-26 : L editeur de PV suspend maintenant sa synchronisation lorsque son panneau est ferme, replie ou masque. Lorsqu il est visible, une empreinte legere evite de reconstruire les points, presences et discussions tant que leurs donnees n ont pas change, avec une frequence reduite hors edition active.

- 2026-08-26 : Un journal SQL optionnel mesure maintenant la duree complete des requetes, y compris la lecture des resultats, et produit un resume par requete HTTP pour faciliter l identification des acces couteux sans enregistrer les valeurs sensibles.

- 2026-08-26 : Les appels de maintenance OMO sont maintenant consignes dans un journal unique et compact avec leur origine, leur statut et leur duree totale afin de mesurer leur frequence en utilisation reelle.

- 2026-08-26 : Les images statiques surdimensionnees ont ete allegees, les icones d interface sont ramenees a une definition adaptee a leur affichage et les nouvelles photos de profil sont stockees en WebP 320 x 320 sans apparition temporaire en plein ecran.

- 2026-08-26 : Le chargement de la structure OMO est maintenant asynchrone et partage entre la mini-carte, le panneau complet et les selecteurs de portee. La representation reste en cache pendant toute la session tant que l historique de l organisation ne change pas, et sa construction regroupe les holons, proprietes et membres en quelques requetes au lieu de les charger noeud par noeud.

- 2026-08-26 : Le module Indicateurs utilise maintenant des textes français corrigés, avec accents et ponctuation harmonisée dans les écrans, les erreurs API, les graphiques et les éditeurs.

- 2026-08-26 : Les nouveaux messages liés aux sources Framacalc et aux documents tableurs sont traduits en anglais dans le bundle de production.

## 2026-08-25

- 2026-08-25 : Les textes de l’application Décisions ont été revus : libellés français corrigés, ponctuation harmonisée et éléments partagés des propositions raccordés aux traductions.

- 2026-08-25 : Les écrans de scrutin réutilisent davantage les composants CSS génériques pour les réglages, ce qui réduit les styles locaux redondants.

- 2026-08-25 : Les parametres des scrutins proposent maintenant un ordre aleatoire stable des propositions pour chaque participant pendant le vote, avec un resume dans la console de gestion. La Consultation seule affiche de nouveau son choix de participation anonyme ou nominative.

- 2026-08-25 : Les parametres des scrutins sont regroupes par usage dans la fenetre de configuration et le resume. Le bouton Configurer reste dans l en-tete, sans prendre de place dans les reglages.

- 2026-08-25 : Les scrutins peuvent afficher une seule proposition a la fois pendant le vote. Les participants naviguent entre les propositions, voient les reponses deja renseignees et reprennent sur la premiere proposition restante.

- 2026-08-25 : Les propositions composees uniquement d une description HTML sont envoyees explicitement lors de la creation ou de l edition d une Consultation seule. Ce mode ne presente plus le choix entre prise de decision indicative ou decisionnaire.

- 2026-08-25 : La creation d une Consultation seule depuis le drawer reste maintenant dans le drawer apres enregistrement. Les descriptions HTML des propositions sans titre sont synchronisees avant la sauvegarde, afin que les propositions soient bien creees.

- 2026-08-25 : Une proposition peut maintenant etre enregistree sans titre lorsqu au moins une description ou une URL est presente. Son titre ne reprend plus automatiquement le texte de sa description.

- 2026-08-25 : Un nouveau mode Consultation seule permet de recueillir, discuter et enrichir des propositions sans annoncer ni planifier de vote. Apres la fin de cette phase, il peut etre converti vers le vote simple, le jugement majoritaire ou le consentement afin de planifier le scrutin et d en regler les parametres.

- 2026-08-25 : Les libelles des prises de decision distinguent maintenant une decision indicative de la phase d elaboration des propositions, pour ne plus confondre cette phase avec le mode Consultation seule.

- 2026-08-25 : Apres une phase d elaboration terminee sans vote planifie, le statut revient a En preparation. Un vote planifie reste Planifie et un vote termine conserve son statut de fin de scrutin.

- 2026-08-25 : L aide de l option de vote anonyme individuel reste alignee a la fin de son libelle et s ouvre a cote du bouton d aide.

- 2026-08-25 : Le passage d un scrutin anonyme a un scrutin nominatif est bloque des qu une personne externe a propose, discute ou vote. Le retour au vote anonyme reste possible avant le debut du vote ; ces conditions sont ensuite gelees.

- 2026-08-25 : Les nouveaux scrutins sont anonymes par defaut. L option Vote nominatif revele a present le choix permettant a chaque participant de rester anonyme individuellement, avec une aide expliquant que son nom ne sera jamais affiche dans les resultats.

- 2026-08-25 : Les erreurs de creation ou d enregistrement d un scrutin sont maintenant affichees dans la notification de la topbar, plutot qu en bas du formulaire.

- 2026-08-25 : Les proprietaires de prises de decision peuvent maintenant les deplacer depuis le menu d actions. Le selecteur affiche les destinations autorisees en couleur et les autres holons en gris, selon le droit `CAN_CREATE_DECISION`.

- 2026-08-25 : Les documents collaboratifs, presentations collaboratives et dessins collaboratifs sont maintenant crees comme de vrais fichiers ODT, ODP ou ODG stockes avec les fichiers telecharges. Ils peuvent donc etre modifies, remplaces et supprimes selon le meme cycle de vie.

- 2026-08-25 : Les fichiers telecharges compatibles avec Collabora utilisent maintenant une icone adaptee a leur nature : image, video, document texte, tableur, presentation ou dessin. Le remplacement d un fichier existant demande une confirmation et supprime l ancienne version du stockage.

- 2026-08-25 : Les modeles collaboratifs sont stockes directement comme des fichiers televerses ; le type Collabora historique n est plus gere. La creation d un modele ne tente plus de televerser deux fois son fichier temporaire.

- 2026-08-25 : Les images telechargees sont maintenant affichees directement dans la fiche Document, et les fichiers audio reconnus utilisent une icone dediee avec un lecteur integre.

- 2026-08-25 : La liste Documents reserve maintenant la largeur de la case de selection sur toutes les cartes, y compris lorsque le document ne peut pas etre selectionne, afin de garder les contenus alignes.

- 2026-08-25 : Les actions groupees de la liste Documents proposent maintenant le deplacement de plusieurs holons et/ou dossiers avec le meme selecteur de destination que le deplacement individuel.

- 2026-08-25 : Les textes de l’application Documents ont été relus et harmonisés : traductions complétées, accents, apostrophes et ponctuation corrigés dans les écrans, messages et éditeur de PV.

- 2026-08-25 : Les styles de l’application Documents réutilisent davantage les primitives génériques pour les listes, formulaires, panneaux et empilements, avec les règles locales limitées aux comportements réellement spécifiques.

## 2026-08-24

- 2026-08-24 : Pendant la consultation d un jugement majoritaire, les mentions et les autres controles de vote sont masques. L action Participer ouvre directement cette interface de consultation, y compris depuis les liens personnels ; les participants peuvent uniquement lire les propositions, les discuter et, si autorise, en ajouter.

- 2026-08-24 : Les prises de decision permettent maintenant de choisir depuis la fenetre de parametres du scrutin si les propositions utilisent un titre, une description et/ou une URL. Le resume et la liste des propositions se mettent a jour immediatement, la description devient le champ HTML principal sans titre et n est alors plus dupliquee dans Details, et le bouton Details est masque lorsque les URL sont desactivees.

- 2026-08-24 : Les panneaux de configuration des sources statistiques sont correctement masques selon le mode choisi, et les indicateurs crees depuis un tableau utilisent les entetes de colonnes comme libelles lorsqu une ligne d entete est detectee.

- 2026-08-24 : Les indicateurs provenant d une cellule affichent uniquement leur rythme de mesure, tandis que les indicateurs provenant d une plage affichent uniquement leur frequence de synchronisation.

- 2026-08-24 : Les indicateurs peuvent maintenant lire une cellule ou un tableau dans les documents tableurs stockes sur Nextcloud ou kDrive, avec une synchronisation periodique executee par le cron.

- 2026-08-24 : Les checklists sont maintenant presentees comme des processus, avec une nouvelle icone et des libelles adaptes dans les applications, formulaires, droits et PV.

- 2026-08-24 : L icone partagee des indicateurs utilise maintenant le visuel compteur de vitesse dans les applications et les blocs d indicateurs integres.

- 2026-08-24 : L icone partagee des projets utilise maintenant le visuel fusee dans les applications et les blocs de projets integres.

- 2026-08-24 : Le Collabora du VPS autorise maintenant Nextcloud `cloud.instantz.org` comme hote WOPI et comme origine d integration, en plus des domaines `*.opengov.tools`.

- 2026-08-24 : Les documents associes a un projet sont masques par defaut dans la liste du holon, avec une case dans leur edition pour les rendre visibles, et l onglet Documents des projets propose maintenant un selecteur a deux onglets pour associer un document existant ou ouvrir le formulaire complet de creation de document. Chaque ligne affiche aussi son icone de type et un menu permettant de l ouvrir dans un nouvel onglet, de le detacher ou, lorsqu il n est ni visible dans le holon ni associe a un autre projet, de le supprimer definitivement.

## 2026-08-23

- 2026-08-23 : L export CalDAV conserve maintenant le fuseau horaire des evenements avec `TZID` et `X-WR-TIMEZONE`, afin que leur edition sur un telephone reste a l heure locale.

- 2026-08-23 : Le droit d edition des evenements CalDAV reutilise maintenant directement le moteur de permissions OMO, y compris les membres lorsque le droit n est pas configure et les overrides administrateur.

- 2026-08-23 : Les refus de modification CalDAV exposes sur beta indiquent maintenant le compte et les holons effectivement evalues, afin de diagnostiquer un droit ou une identite incoherente sans consulter les logs serveur.

- 2026-08-23 : Un lien CalDAV cible publie maintenant deux agendas avec le meme filtre de holons : `Modifiables` pour les evenements autorises par `CAN_EDIT_EVENT` et `Lecture seule` pour les autres evenements visibles.

- 2026-08-23 : Un lien CalDAV cible annonce maintenant un principal et un accueil de calendrier limites a sa portee, afin que les clients ne decouvrent pas les autres organisations du compte.

- 2026-08-23 : Les evenements CalDAV existants peuvent maintenant etre modifies depuis un client calendrier compatible. La collection annonce sa capacite d ecriture, tandis que les droits `CAN_EDIT_EVENT` et les ETags sont verifies; la creation et les evenements recurrents restent volontairement refuses.

- 2026-08-23 : Le Calendrier propose maintenant, depuis une popup de la topbar, un menu Connecter qui fournit une URL CalDAV limitee au holon et a la portee actuellement affiches. La couleur choisie est incluse dans cette URL et transmise aux clients compatibles; les comptes sans mot de passe sont guides vers le menu Profil avant toute connexion.

- 2026-08-23 : Les utilisateurs disposant de `CAN_CREATE_PARCOURS` ou `CAN_EDIT_PARCOURS` peuvent maintenant creer et modifier depuis la FAQ une question rattachee aux parcours dont leur organisation est proprietaire, avec le meme controle applique lors de la sauvegarde.

- 2026-08-23 : Le formulaire d edition des FAQ preserve maintenant le choix `FAQ generique` pour les super admins et affiche effectivement la liste des parcours autorises lorsque le rattachement a un parcours est permis.

- 2026-08-23 : Depuis une FAQ generique, le passage vers un rattachement de parcours selectionne et conserve le filtre des parcours de l organisation courante.

- 2026-08-23 : La sauvegarde d une FAQ reapplique maintenant la synchronisation de son attachement juste avant l envoi, afin que le passage de FAQ generique a organisation courante enregistre bien l organisation selectionnee.

- 2026-08-23 : Les actions Retour, Annuler et Enregistrer de l edition d une FAQ reutilisent les boutons generiques, comme le formulaire de creation.

- 2026-08-23 : Les FAQ peuvent maintenant etre supprimees depuis leur detail apres confirmation, via un bouton poubelle. La suppression retire aussi leurs choix et leurs liens de missions ou de reponses devenus orphelins.

## 2026-08-22

- 2026-08-22 : Le compose Docker local inclut maintenant un conteneur Collabora CODE, proxifie en HTTPS via `document.localtest.me` et autorise dans les iframes de `localtest.me` et `*.localtest.me`, pour preparer l edition de documents bureautiques.

- 2026-08-22 : La page de test Collabora transmet maintenant explicitement la permission `edit`, afin que le document TXT s ouvre en mode edition avec un curseur actif.

- 2026-08-22 : Le proxy Apache preserve maintenant les URL WOPI encodees et transmet les routes WebSocket `/cool/.../ws` de Collabora, afin de conserver la connexion de l editeur ouverte.

- 2026-08-22 : Le mode local Collabora active maintenant `home_mode` pour masquer l ecran de presentation et les fenetres de feedback ; ce mode reste limite a 20 connexions et 10 documents ouverts.

- 2026-08-22 : Une page de test sous `/test/collabora.php` ouvre maintenant un document TXT dans une iframe Collabora, avec un hote WOPI local capable de lire, verrouiller et sauvegarder le fichier.

- 2026-08-22 : L application Documents peut maintenant activer Collabora par organisation, uniquement avec un stockage Nextcloud configure, puis creer des documents cooperatifs DOCX ouverts selon les memes droits que les pads Etherpad.

- 2026-08-22 : La configuration Nextcloud de Documents propose maintenant un test WebDAV immediat des valeurs saisies, sans devoir enregistrer les parametres au prealable.

- 2026-08-22 : La creation des documents Collabora n essaie plus de charger une classe ZipArchive absente lorsque l extension PHP ZIP n est pas installee ; elle utilise directement son generateur DOCX autonome.

- 2026-08-22 : Les URLs WOPI utilisent maintenant un identifiant dans le chemin plutot qu une query string, afin d eviter que le jeton Collabora soit concatene a l identifiant ; les sous-domaines `*.localtest.me` sont pris en charge.

- 2026-08-22 : En Docker local, les documents Collabora utilisent le nom de service interne `app` pour joindre WOPI, ce qui evite que `*.localtest.me` resolve vers le conteneur Collabora lui-meme.

- 2026-08-22 : L acces WOPI Collabora ne depend plus de la session web OMO : il est authentifie uniquement par son jeton signe, puis soumis aux droits du document.

- 2026-08-22 : Le point d acces WOPI reconnait maintenant le chemin standard `/contents` de Collabora et retourne bien le DOCX, au lieu des metadonnees JSON du document.

- 2026-08-22 : Les documents Collabora reprennent maintenant automatiquement la couleur de leur organisation, le mode d interface a onglets et le theme clair ou sombre actif de leur utilisateur.

- 2026-08-22 : Le theme Collabora est maintenant transmis dans les parametres de son editeur avec `UITheme`, afin de forcer correctement le mode clair ou sombre meme si Collabora possede un etat d interface memorise.

- 2026-08-22 : La palette de l organisation est prioritaire sur la feuille de style de marque integree a Collabora, y compris en mode sombre.

- 2026-08-22 : En theme sombre, Collabora conserve maintenant le fond du document en clair, pour garder un rendu adapte a l impression tout en laissant les outils en sombre.

- 2026-08-22 : La couleur d organisation est maintenant appliquee aussi a la palette primaire de l editeur Collabora, et pas uniquement a ses anciennes variables de marque.

- 2026-08-22 : Le theme et le fond du document sont maintenant confirmes par les preferences WOPI finales, tandis que l image CODE locale reapplique la palette OMO apres l initialisation complete de Collabora via une ressource versionnee qui evite de conserver l ancien bleu en cache.

- 2026-08-22 : L application Documents peut maintenant choisir un stockage distant par organisation entre Nextcloud et kDrive Infomaniak via WebDAV, tester la connexion du serveur choisi et activer Collabora avec l un ou l autre stockage.

- 2026-08-22 : Lorsqu un serveur de stockage ou son dossier change, Documents demande confirmation puis supprime les fichiers distants des documents televerses et Collabora avant d enregistrer la nouvelle configuration.

- 2026-08-22 : La configuration Etherpad est maintenant centralisee au niveau du serveur; les organisations utilisent le domaine et les identifiants Etherpad globaux.

- 2026-08-22 : La configuration kDrive rappelle maintenant que WebDAV necessite kSuite Business ou une offre superieure, et le test signale explicitement cette cause en cas de reponse HTTP 403.

- 2026-08-22 : Une configuration de deploiement VPS est maintenant fournie pour Collabora CODE 25.04 avec Caddy, HTTPS automatique et relais WebSocket pour `collabora.opengov.tools`.

- 2026-08-22 : Le deploiement VPS Collabora autorise maintenant explicitement les hotes WOPI `*.opengov.tools`, y compris lorsque les alias groupes sont actives.

## 2026-08-21

- 2026-08-21 : Le panneau de notifications propose maintenant l action Tout marquer comme lu, qui actualise aussi immediatement la cloche et l affichage des notifications.

- 2026-08-21 : La phase de relecture des PV attribue automatiquement la main au dernier editeur officiel, ou au createur si aucun n est disponible. Seul cet editeur peut modifier le contenu des points ; ordre du jour, passation, ajout, suppression et autres metadonnees restent verrouilles.

- 2026-08-21 : Chaque point de PV dispose maintenant de sa propre discussion, ouverte par une bulle dans une popup commune reutilisable. Les discussions restent consultables, sans ecriture, apres validation du PV.

- 2026-08-21 : En relecture, chaque point affiche le nombre de signalements et un bouton `Signaler des erreurs`, afin de concentrer les echanges sur les erreurs de transcription et les fautes d orthographe.

- 2026-08-21 : En phase de relecture, l option de sauvegarde automatique est retiree : les changements de points sont conserves uniquement apres un clic explicite sur `Enregistrer`.

- 2026-08-21 : Les blocs de projets integres a un PV conservent maintenant le statut comme une donnee structuree lors du nettoyage HTML et le reconstruisent en une capsule unique, sans cumul a chaque sauvegarde.

- 2026-08-21 : Les modifications de points durant la relecture affichent maintenant un detail Avant/Apres ouvrable depuis leur entree de journal ; pour un contenu long, le detail conserve environ 20 caracteres autour de chaque zone modifiee et separe les extraits eloignes par des points de suspension.

- 2026-08-21 : Dans ces extraits Avant/Apres, le contenu des blocs integres (projet, document, decision, evenement, checklist ou indicateur) est maintenant entoure de crochets pour rester identifiable.

- 2026-08-21 : En phase validee, les corrections et discussions sont accessibles sous le point concerne via un lien discret, uniquement lorsqu il existe ; la discussion s ouvre en lecture seule pour les personnes autorisees a consulter le PV.

- 2026-08-21 : L export PDF affiche maintenant un etat d attente pendant sa generation, avec une notification topbar et prevention des doubles clics ; les points sont separes par des lignes horizontales plutot qu encadres.

- 2026-08-21 : Le menu d export PDF se referme automatiquement apres le telechargement reussi du fichier.

- 2026-08-21 : En phase de relecture, les PV apparaissent maintenant dans la liste des documents selon leur visibilite ; les membres non invites autorises a lire le document accedent a une vue lecture seule, tandis que les discussions de corrections restent reservees aux invites.

- 2026-08-21 : En relecture, seuls les invites conservent l acces a l editeur et aux discussions de corrections ; les autres membres autorises restent en consultation seule sur le contenu du PV.

- 2026-08-21 : Les droits de relecture distinguent maintenant la visibilite du document des droits d edition et de discussion, y compris pour les PV sans evenement associe.

- 2026-08-21 : Les ressources JavaScript et CSS utilisees par les PV portent maintenant une nouvelle version d URL afin de forcer leur rechargement apres publication.

- 2026-08-21 : La modification d un evenement depend maintenant toujours de `CAN_EDIT_EVENT` ; son createur ne conserve plus automatiquement ce droit s il perd le role ou la permission correspondante.

- 2026-08-21 : Le formulaire d evenement ne propose maintenant la creation d un document lie que si `CAN_CREATE_DOCUMENT` est autorise dans le contexte selectionne ; la verification serveur reste active a l enregistrement.

- 2026-08-21 : Les PV en preparation ou en reunion ne contournent plus la barriere des invites via leur visibilite documentaire : ils restent absents des listes et inaccessibles en construction pour les personnes non invitees.

- 2026-08-21 : L insertion d un bloc dans un Summernote vide cree maintenant sa premiere ligne et sa selection avant insertion, afin qu un document, evenement ou projet soit ajoute des le premier clic.

- 2026-08-21 : La nouvelle version du composant Summernote est maintenant chargee dans tous les editeurs qui l utilisent, et pas seulement dans les PV.

- 2026-08-21 : La base visuelle de la popup de discussion est maintenant partagee avec le chat des decisions : avatars et messages recus a gauche, messages personnels a droite, meme zone de saisie et bouton Envoyer.

- 2026-08-21 : L ordre du jour des PV affiche maintenant l icone Information, Consultation ou Decision devant chaque point et la met a jour immediatement lors du changement de type.

- 2026-08-21 : Les points de PV sont maintenant verrouilles des leur prise de focus, restent verrouilles tant que des modifications ne sont pas sauvees, puis sont liberes juste apres la sauvegarde lorsque le focus a quitte le point.

- 2026-08-21 : Les dependances PHP, dont DOMpdf, sont maintenant verrouillees par Composer et installees lors des mises a jour automatiques du site, y compris durant la premiere bascule depuis l ancien deploiement.

- 2026-08-21 : Lorsqu un PV est valide et passe en lecture seule, ses sauvegardes automatiques, sa synchronisation et ses battements de verrou sont immediatement arretes.

- 2026-08-21 : L export PDF des PV renvoie maintenant une erreur explicite et journalisee si la preparation du contenu echoue, au lieu de telecharger un fichier vide.

- 2026-08-21 : Les lignes vides ne sont plus ajoutees automatiquement apres les blocs de ressources : le bouton `+` permet de les creer a la demande entre deux blocs ou apres le dernier.

## 2026-08-20

- 2026-08-20 : La sauvegarde automatique des points de PV envoie maintenant les modifications sans reconstruire l editeur Summernote, ce qui preserve le curseur, le focus et les insertions en cours.

- 2026-08-20 : Les droits contextuels d ajout, de modification et de suppression de holons sont disponibles dans les editeurs de droits et controlent les actions Ajouter, Modifier et Supprimer du menu de chaque holon.

- 2026-08-20 : Les portees distinguent les enfants directs du cercle courant de ceux du cercle englobant ; les premiers ne sont proposes que pour les cercles.

- 2026-08-20 : Les listes d autorites des proprietes de holon synchronisent maintenant les instances heritees du modele du cercle parent avant de les proposer comme autorites parentes.

- 2026-08-20 : L editeur de proprietes applique les droits du holon edite aussi aux proprietes seulement heritees, y compris lorsque le role cible est place dans un groupe.

- 2026-08-20 : Le droit CAN_EDIT_EVENT permet de modifier les evenements rattaches au contexte autorise, en plus de leur createur.

- 2026-08-20 : Les portees de droits distinguent maintenant le holon de l organisation de toute son arborescence ; les enfants directs sont egalement identifies clairement et ignorent les groupes purement graphiques.

- 2026-08-20 : Les droits peuvent désormais être enregistrés pour le collectif dans les éditeurs de holons et de modèles de holon, via un troisième onglet, sans effet sur le calcul actuel des autorisations.

## 2026-08-19

- 2026-08-19 : Les collages dans les editeurs Summernote sont maintenant nettoyes immediatement selon la liste blanche HTML commune, afin de retirer les styles et balises non pris en charge avant leur insertion.

- 2026-08-19 : Le bouton de creation ou d enregistrement d un scrutin place dans l entete du sous-drawer declenche maintenant explicitement le formulaire correspondant, pour tous les modes de prise de decision.

- 2026-08-19 : Lors d un import cale sur un modele, les templates supplementaires du modele restent disponibles mais caches ; seuls les enfants obligatoires absents du fichier sont ajoutes aux cercles importes. Les correspondances de templates identiques par identifiant ou libelle sont proposees automatiquement.

- 2026-08-19 : Les personnes explicitement en charge d un role dans OMO1 sont maintenant importees comme admin de contexte du holon correspondant dans OMO2.

- 2026-08-19 : Chaque import OMO1 conserve maintenant un journal detaille en cas d echec, avec les etapes executees, les erreurs et une reference affichee dans la popup. Le journal est supprime automatiquement lorsque l import reussit.

- 2026-08-19 : Lorsqu un droit d edition de document OMO1 ne peut pas etre rattache a son holon importe, le document est conserve avec une edition reservee a son proprietaire et un avertissement unique.

- 2026-08-19 : La recherche de la topbar peut maintenant chercher dans les regles accessibles du contexte courant et ouvrir directement le reglement concerne.

- 2026-08-19 : Le parametrage d une organisation permet maintenant de definir un niveau d utilisation progressif : Decouverte, Autonome ou Expert.

- 2026-08-19 : Le choix du niveau d utilisation de l organisation reprend les capsules de filtre OMO et propose directement Decouverte, Autonome et Expert.

- 2026-08-19 : La configuration d organisation utilise maintenant son propre formulaire, plus adapte a ses champs et a ses images, au lieu du tableau generique d administration.

- 2026-08-19 : Le formulaire d organisation conserve la carte de choix geographique ainsi que le recadrage, le zoom et le deplacement des illustrations avant leur enregistrement.

- 2026-08-19 : La banniere de l organisation se recadre maintenant dans un apercu compact, sans modifier sa resolution finale enregistree.

- 2026-08-19 : Le drawer de configuration d organisation se ferme desormais sans recharger l application lorsqu aucune modification n est a enregistrer ou lorsqu une modification ne change pas son affichage courant ; apres une modification visible, le rechargement est propose mais reste facultatif.

- 2026-08-19 : En mode Decouverte, l application Decisions masque les parametres et les prises de decision Hors Reorg, tout en conservant leur configuration pour un retour ulterieur en mode Autonome ou Expert.

- 2026-08-19 : La carte de configuration de l organisation est maintenant grisee et non cliquable tant que son admin n a pas active le Mode Admin.

- 2026-08-19 : La configuration de l organisation s ouvre maintenant dans le sous-drawer des Parametres, avec un formulaire allege des introductions redondantes.

- 2026-08-19 : Les admins d organisation disposent dans la topbar d une capsule indiquant le niveau Decouverte, Autonome ou Expert et ouvrant directement les Parametres.

- 2026-08-19 : Les capsules de filtres OMO sont maintenant definies comme primitives `generic-filter-*` dans les styles partages, les classes historiques restant compatibles.

- 2026-08-19 : Lorsqu un modele cible conserve les domaines d autorite sous forme de liste de textes, l import OMO 1 inscrit maintenant les libelles des domaines au lieu de leurs identifiants.

## 2026-08-18

- 2026-08-18 : Les responsables de scrutins peuvent maintenant choisir une notification lorsque la consultation ou le vote est effectivement termine, afin de ne pas oublier les actions de suivi comme le traitement des propositions ou la publication de la suite.

- 2026-08-18 : Les propositions Hors reorg sont maintenant verrouillees des la fin de la consultation, y compris pendant un eventuel intervalle avant le debut du vote.

- 2026-08-18 : Le profil d un membre invite peut maintenant lister ses rattachements en attente sans produire d avertissement lorsque l invitation provient d un import.

- 2026-08-18 : La liste des membres dans le volet d organisation affiche maintenant tous les admins et adapte dynamiquement les membres standard a la largeur disponible, avec des vignettes naturellement chevauchees, un deploiement sur trois lignes au survol ou au toucher, ainsi qu une vignette d action `+` ou `...` integree a la pile selon les droits et la capacite visible. La pile reste deployee tant que tout tient sur une seule ligne.

- 2026-08-18 : L application Team conserve maintenant aussi les rattachements de personnes sans compte actif ou sans invitation envoyee. Ils restent visibles avec l etat `A inviter`, tandis que les invitations deja envoyees affichent `Invitation envoyee`.

- 2026-08-18 : Depuis Team, un membre rattache via un role ou un groupe peut maintenant etre retire du contexte, y compris lorsqu il s agit d un profil technique en attente d invitation. La confirmation indique le nombre de roles concernes et les groupes sont traverses comme des conteneurs transparents pour calculer puis appliquer le retrait.

- 2026-08-18 : Les fiches Team conservent les dates de connexion et de creation au niveau organisation ; dans un role, cercle ou groupe, elles affichent maintenant la date d affectation au contexte. Pour un cercle, une affectation indirecte indique aussi le nombre de roles concernes et reprend la plus ancienne date de ces roles.

- 2026-08-18 : Les fiches Team d un role affichent maintenant le focus importe sur le lien de chaque personne, sous son adresse e-mail.

- 2026-08-18 : Les exports OMO 1 recuperent maintenant aussi les projets de la table historique t_projectbackup. Les dates de changement de statut des projets archives et termines sont importees comme dates d archivage et de cloture, afin de conserver leur historique plutot que de les dater du jour de l import.

## 2026-08-17

- 2026-08-17 : L application Projets propose maintenant un menu d actions dans son en-tete avec une popup generique affichant les projets archives qui correspondent au contexte, a l attribution et a la recherche courante. Les projets sont regroupes par date de cloture ou d archivage, avec des separateurs relatifs comme aujourd hui, hier et la semaine passee.

- 2026-08-17 : Les noms des projets archives sont maintenant des liens vers leur sous-drawer de detail via le hash projects-d{id}. Le detail reste consultable en lecture seule, avec ses documents et evenements visibles sans actions de creation.

- 2026-08-17 : Les comparaisons de modifications de gouvernance sont maintenant calculees par un seul composant partage, utilise aussi bien par l editeur Hors reorg que par sa consultation. Les actions de formulaires de la discussion reutilisent egalement les styles generiques.

- 2026-08-17 : La carte Lexique des parametres est maintenant reservee aux admins de l organisation : elle reste grisee tant que le mode Admin n est pas activee et ne devient interactive qu apres son activation.

## 2026-08-16

- 2026-08-16 : Les propositions hors reorg affichent maintenant leur champ Description, conserve la saisie du proposeur et le restitue lors de la reouverture du scrutin.

- 2026-08-16 : La question Hors reorg est maintenant toujours editable pendant la consultation et pre-remplie avec sa valeur configuree ou la question par defaut. Son libelle indique clairement si elle est soumise au consentement ou au vote simple.

- 2026-08-16 : Les sous-drawers disposent maintenant d une aide contextuelle generique dans leur en-tete. Une vue peut fournir un texte d aide via son API et afficher automatiquement le bouton ?, comme l editeur Hors reorg dont le titre quitte le contenu pour rejoindre l en-tete.

- 2026-08-16 : Les bulles d aide des en-tetes de sous-drawers passent maintenant au-dessus du contenu du tiroir et ne sont plus coupees par sa zone de defilement.

- 2026-08-16 : Les propositions Hors reorg affichent maintenant directement les modifications proposees. Le bloc technique Application des modifications et ses statuts internes a ete retire de la consultation et du vote. Le detail reprend les blocs Avant et Apres, champ par champ, avec les differences mises en evidence et les listes comparees element par element.

- 2026-08-16 : Les notifications du Calendrier peuvent etre activees par organisation pour les nouveaux evenements et invitations, les changements de lieu ou d horaire, ainsi que pour un rappel avant le debut. Le rappel se choisit dans une liste allant de 1 heure a 5 jours et est traite aussi bien par le faux cron que par le cron serveur.

- 2026-08-16 : Les modifications utilisent maintenant une presentation commune dans l historique, le chat des propositions et les propositions hors reorg : un resume court reste visible, tandis qu un bouton Detail ouvre deux blocs Avant/Apres avec les mots retires en rouge et les mots ajoutes en vert. Le detail preserve aussi les listes et la mise en forme simple des contenus HTML.

- 2026-08-16 : Les details distinguent maintenant explicitement les modifications, ajouts et suppressions. Les proprietes sous forme de listes sont comparees element par element et affichees avec de vrais elements LI : les valeurs inchangees sont ignorees et les nouveaux elements sont presentes comme de vrais ajouts, sans afficher le tableau JSON.

- 2026-08-16 : Lorsqu une ancienne valeur importee est encore stockee comme un texte simple dans une propriete devenue une liste, elle est maintenant comparee comme un premier element de cette liste. Les virgules presentes dans la phrase ne la decoupent pas artificiellement.

- 2026-08-16 : La comparaison des proprietes de roles rapproche aussi les champs par leur nom stable, meme si leur identifiant technique a change lors d un import ou d une evolution de modele.

## 2026-08-14

- 2026-08-14 : Les decisions hors reorg peuvent maintenant proposer la creation, la modification ou la suppression d un role du cercle courant. L edition reutilise la fiche complete des roles (modele, proprietes, droits, limites d admins, apparence et medias) et les changements restent en attente jusqu a la validation collective. Le choix et l edition des regles comme des roles utilisent desormais la popup standard de la topbar.

- 2026-08-14 : La selection des roles d une decision hors reorg inclut aussi les roles ranges dans les groupes du cercle courant, avec le chemin du groupe dans leur libelle, sans inclure les roles des sous-cercles.

- 2026-08-14 : Les resumes des modifications hors reorg mettent maintenant en evidence, mot par mot, les contenus retires en rouge et les contenus ajoutes en vert en reutilisant le diff des discussions de propositions.

- 2026-08-14 : Les proprietes de type autorite sont memorisees et comparees avec leurs libelles lisibles dans les resumes hors reorg, sans exposer leurs identifiants techniques.

- 2026-08-14 : Le bouton Nouvelle prise de decision de l application Decisions est maintenant libelle Nouveau scrutin.

- 2026-08-14 : Dans les trois modes de scrutin, le titre Parametres du scrutin est maintenant place au-dessus du recapitulatif a lisere vert, comme les autres titres de section.

- 2026-08-14 : Les aides contextuelles ouvertes avec un bouton ? se repositionnent maintenant automatiquement pour rester dans la fenetre, y compris pres des bords et en bas de page. Ce comportement est disponible comme composant generique.

- 2026-08-14 : Les aides contextuelles tiennent aussi compte des panneaux defilants qui les contiennent, afin de ne plus etre coupees par le bord d un tiroir.

- 2026-08-14 : Le bouton Enregistrer le scrutin est maintenant fourni au sous-tiroir par la meme API partagee que Documents, puis place dans l en-tete a cote de Fermer avec son etat d enregistrement.

- 2026-08-14 : La creation d un scrutin reprend maintenant les deux blocs visuels Parametres generaux du scrutin et Questions, et place l action Creer le scrutin dans l en-tete du sous-tiroir.

- 2026-08-14 : A la creation d un scrutin, les invitations sont maintenant presentees sous forme de resume compact indiquant le holon courant et se configurent dans une popup; le holon courant est selectionne par defaut.

- 2026-08-14 : La popup de selection des invites d un scrutin conserve maintenant une largeur et une hauteur stables, y compris au survol de ses onglets et de ses actions.

## 2026-08-13

- 2026-08-13 : Les messages de discussion signalant une modification de proposition affichent maintenant les descriptions HTML avec leur mise en page et mettent en evidence les mots ajoutes ou retires tout en preservant les listes et les textes en gras.

- 2026-08-13 : Dans les scrutins par consentement, le coeur represente maintenant Pour et le petit vu Pas d objection.

- 2026-08-13 : La carte Parametres Decisions permet maintenant d activer les decisions hors reorg, de definir leurs delais, leur question et l affichage des votes, ainsi que de masquer les autres modes de scrutin non souhaites.

- 2026-08-13 : Les modes de scrutin decoches dans Parametres Decisions restent maintenant effectivement masques apres enregistrement.

- 2026-08-13 : Les parametres Decisions permettent de choisir si les nouvelles decisions hors reorg se valident par vote simple ou par consentement.

- 2026-08-13 : Chaque scrutin peut maintenant afficher un recapitulatif intermediaire anonyme ou nominatif pendant le vote, selon le niveau d influence souhaite.

- 2026-08-13 : L application Decisions adopte une presentation plus legere : choix de methode compact, reglages de scrutin sans cadres imbriques, actions uniformisees et explications secondaires accessibles par des boutons d aide. Les elements hidden restent masques quel que soit leur mode de mise en page.

- 2026-08-13 : Sur la page de gestion d un scrutin, les parametres sont maintenant reunis dans un seul recapitulatif compact a deux colonnes, separe entre deroulement et confidentialite-resultats, sans encadrer chaque valeur.

- 2026-08-13 : Les formulaires de gestion des scrutins alignent maintenant visibilite et statut sur une premiere ligne, puis regroupent les quatre dates de consultation et de vote sur la ligne suivante.

- 2026-08-13 : La navigation entre les groupes d un scrutin devient une barre compacte Question 1, Question 2, etc., avec la question courante soulignee et l ajout d une question accessible au bout de la meme ligne.

- 2026-08-13 : Le bloc des invites est maintenant place avant la navigation entre les questions, afin de montrer clairement qu il s applique a l ensemble du scrutin.

- 2026-08-13 : Le formulaire de chaque question ne repete plus les titres Question de ce groupe et Question : un seul libelle Question est affiche.

- 2026-08-13 : Chaque question rappelle maintenant son mode de decision dans un selecteur verrouille place a cote de son type. Les bandeaux superieurs propres a un mode ont ete retires, puisqu un meme scrutin peut reunir plusieurs methodes.

- 2026-08-13 : Dans chaque question, le rappel du mode de decision est maintenant affiche avant le type consultatif ou decisionnaire.

- 2026-08-13 : Les parametres communs du scrutin et les questions sont maintenant separes. Toutes les questions sont chargees ensemble : changer d onglet ne recharge ni n enregistre rien, une nouvelle question reste locale jusqu au clic sur Enregistrer, et la sauvegarde globale applique toutes les questions dans une seule transaction.

- 2026-08-13 : Les trois modes de scrutin utilisent maintenant la meme presentation pour les listes de propositions, leurs poignees de reorganisation et le bouton de configuration des parametres.

## 2026-08-12

- 2026-08-12 : Les points de PV peuvent maintenant etre marques confidentiels: ils ne sont affiches qu aux personnes declarees presentes a la reunion.

- 2026-08-12 : Le module Decisions propose maintenant un parcours hors reorg fonde sur le consentement. Une proposition peut regrouper plusieurs creations, modifications et suppressions atomiques de regles, rester discutable et modifiable par son auteur pendant la consultation, puis etre appliquee automatiquement sans ecraser une regle modifiee entre-temps.

- 2026-08-12 : Les primitives de formulaire en grille respectent maintenant leur attribut hidden, y compris lorsqu elles definissent elles-memes un affichage grid.

- 2026-08-12 : Le bouton Tension est temporairement masque dans la topbar OMO, sans retirer son implementation pour pouvoir le reactiver plus tard.

## 2026-08-11

- 2026-08-11 : Les focus des attributions de roles OMO 1 sont maintenant repris dans les liens membre-holon lors de l import. Une attribution proprietaire sans focus ne peut plus effacer le focus exporte pour la meme personne et le meme role.

- 2026-08-11 : La carte geographique de l application Team reste maintenant sous le panneau de portee et de type d affichage, qui peut donc toujours etre ouvert pour changer de vue.

- 2026-08-11 : La fenetre d ajout de membre a un holon place les choix de personne et d e-mail cote a cote, aligne aussi admin et focus, permet de renseigner un focus sur le lien, et applique directement les limites minimale et maximale du statut admin.

- 2026-08-11 : Le calage des imports OMO 1 propose maintenant tous les templates du modele d organisation, y compris ceux places dans des cercles. Chaque template importe peut etre conserve, remplace ou exclu avec ses instances et leurs descendants, avec une correspondance de proprietes propre au template choisi.

- 2026-08-11 : Le terme personnalise du lexique est maintenant reserve aux administrateurs de contexte des holons. Les libelles d administrateur d organisation et de super administrateur conservent le terme Admin.

- 2026-08-11 : Les projets OMO 1 utilisent maintenant directement les quatre statuts OMO 2 : En cours, Bloque, Termine et Un jour peut-etre. Le statut historique 8 est exporte en someday, et les anciens exports ou il etait transforme en Bloque restent corriges a l import.

- 2026-08-11 : La liste des documents permet maintenant de cocher plusieurs elements, y compris dans les dossiers et en affichage compact, puis de les archiver ou de les supprimer ensemble selon les droits disponibles.

## 2026-08-09

- 2026-08-09 : La liste des documents utilise maintenant des icones dediees pour les documents collaboratifs Etherpad et les tableurs collaboratifs EtherCalc.

- 2026-08-09 : Les reglages super-admin du fichier .env permettent maintenant de tester sans enregistrement la connexion Etherpad et EtherCalc, y compris avec les valeurs encore saisies dans le formulaire.

- 2026-08-09 : L action Importer un indicateur propose maintenant un prototype a onglets : indicateurs existants ou Framacalc. Le second onglet liste les tableurs collaboratifs visibles et permet de preparer une lecture de cellule planifiee ou l import d une plage datee a plusieurs valeurs.

- 2026-08-09 : Les panneaux masques du prototype Framacalc restent correctement invisibles, y compris lorsqu ils utilisent une mise en page en grille.

- 2026-08-09 : Le serveur EtherCalc autonome bloque maintenant ses pages publiques de creation ; les tableurs sont accessibles uniquement depuis OMO.

- 2026-08-09 : Le lanceur EtherCalc autonome reconnait aussi les icones SocialCalc demandees avec un nom de feuille dans leur chemin, afin qu elles se chargent correctement sur les hebergements Node.js publics.

- 2026-08-09 : Le panneau super-admin de configuration du serveur permet maintenant de renseigner la connexion EtherCalc globale : URL publique, URL interne optionnelle et cle secrete masquee.

- 2026-08-09 : Les documents peuvent maintenant etre des tableurs collaboratifs EtherCalc. OMO cree puis supprime automatiquement la feuille, transmet le nom OMO de la personne et applique separement les droits de lecture et d edition du contenu. Docker fournit un EtherCalc local via `https://calc.localtest.me`.

- 2026-08-09 : Le proxy EtherCalc local remappe les icones de barre d outils SocialCalc, y compris les chemins relatifs au nom du tableur, afin qu elles soient correctement chargees dans les feuilles affichees par OMO.

- 2026-08-09 : Les documents collaboratifs et les tableurs collaboratifs disposent maintenant d un bouton plein ecran. Les tags sont compacts et les informations du fichier sont regroupees en bas de la fiche document.

- 2026-08-09 : Le passage en plein ecran d un tableur collaboratif demande maintenant a EtherCalc de recalculer sa mise en page, afin que la grille occupe toute la surface disponible.

- 2026-08-09 : La barre d outils EtherCalc ne revient plus a la ligne dans les iframes OMO et peut defiler horizontalement uniquement en cas de vrai depassement ; la marge negative de `SocialCalc-edittools` est neutralisee pour eviter un faux depassement, le defilement ne recouvre alors pas les icones, et le champ de formule utilise automatiquement la largeur restante.

- 2026-08-09 : Les iframes des tableurs collaboratifs ne creent plus de barre de defilement externe pour quelques pixels de depassement.

- 2026-08-09 : Le conteneur HTML inutile autour des iframes de tableur collaboratif a ete retire, sans modifier le cadre de l iframe.

- 2026-08-09 : Le contenu principal des fiches document n est plus place dans un panneau `omo-card`, ce qui evite une marge inutile autour des contenus embarques.

- 2026-08-09 : EtherCalc dispose aussi d un lanceur autonome pour hebergement Node.js sans Docker, base sur le runtime `workerd` precompile et un repertoire de donnees persistant separe.

## 2026-08-07

- 2026-08-07 : Le libelle Contenu est retire au-dessus des editeurs HTML des points du PV, afin d eviter une ligne repetitive avant chaque zone d edition.

- 2026-08-07 : La comparaison du titre et de la description du PV normalise maintenant les retours a la ligne, afin qu un texte long ne soit pas considere a tort comme modifie.

- 2026-08-07 : Les boutons d enregistrement des points et du titre-description indiquent maintenant directement Sauvegardé, Enregistrer ou Enregistrement, sans afficher le message de modification a cote; le bouton du titre-description reste toujours visible en format compact de 28 pixels.

- 2026-08-07 : Le champ de description du PV s agrandit sans barre de defilement jusqu a 150 pixels, puis devient defilant uniquement lorsque cette hauteur est depassee, y compris apres le redimensionnement automatique.

- 2026-08-07 : L entete du PV n affiche plus la ligne de description inutile lorsqu aucune reunion a venir n est associee.

- 2026-08-07 : Les etapes Preparation, Reunion, Relecture et Validees de l editeur de PV utilisent maintenant les memes pastilles a bascule que le selecteur de visibilite.

- 2026-08-07 : Lors d un rafraichissement de l editeur de PV, les cartes dont le contenu reste equivalent sont conservees dans le DOM afin d eviter un scintillement inutile.

- 2026-08-07 : L option Sauver automatiquement est placee sous les actions Passer la main et Inviter de l editeur de PV, et enregistre aussi le titre et le resume apres dix secondes sans nouvelle saisie.

- 2026-08-07 : Lors de l edition du titre ou du resume d un PV, la synchronisation memorise le champ actif et sa selection avant le rafraichissement, puis les restaure apres le rendu.

- 2026-08-07 : Le bouton Resume auto est masque, et non grise, lorsque les fonctions IA ne sont pas disponibles pour le compte ou la configuration du serveur.

- 2026-08-07 : Dans la creation rapide de dates d un PV, le choix du debut ou de la fin pre-remplit l autre borne a une heure d ecart et empeche une plage invalide.

- 2026-08-07 : Les blocs de ressources inseres ou remplaces dans Summernote sont maintenant toujours places dans leur propre paragraphe, avec le curseur place dans un paragraphe editable juste apres.

- 2026-08-07 : Le selecteur de dates de l editeur de PV propose maintenant les onglets Dates existantes et Nouvelle date : une date peut etre creee, rattachee au holon choisi dans le selecteur adjacent, puis inseree directement dans le point.

- 2026-08-07 : L editeur du PV peut reprendre explicitement le verrou d un point bloque chez un autre membre, afin de poursuivre l edition sans attendre l expiration du verrou; le navigateur du membre repasse alors en lecture seule si son point est deja sauve.

- 2026-08-07 : L editeur de PV propose un enregistrement automatique active par defaut: chaque point modifie est sauve apres dix secondes sans nouvelle saisie, sans requete pour les points inchanges.

- 2026-08-07 : Dans l editeur de PV, le choix du role d une personne affiche toutes ses affectations actives et visibles dans l organisation, y compris celles ou elle est simple membre.

- 2026-08-07 : Le passage d un plafond a une trajectoire dans le formulaire d indicateur cree maintenant automatiquement deux extremites datees, initialisees avec la valeur du plafond, afin que la nouvelle courbe puisse etre enregistree immediatement.

- 2026-08-07 : Dans le selecteur de periode des indicateurs, la borne de debut reste accessible lorsque les deux poignees se rejoignent. Les poignees proches sont legerement decalees verticalement pour pouvoir les saisir independamment.

- 2026-08-07 : Les listes de projets de l editeur de holon proposent les portees local, enfants directs, descendants et globale, avec une recherche rapide pour les longues listes et un affichage compact defilant.

- 2026-08-07 : Le formulaire d edition et de creation de holon reprend aussi le selecteur de portee des listes de projets.

- 2026-08-07 : Les portees de listes de projets utilisent desormais les capsules segmentees communes de l interface.

- 2026-08-07 : Les portees de projets enfants directs et descendants incluent desormais aussi le holon courant.

- 2026-08-07 : Les projets sont maintenant classes par defaut selon leur importance strategique calculee.

- 2026-08-07 : La recherche rapide dans les listes de projets masque correctement les projets qui ne correspondent pas.

- 2026-08-07 : Les listes de projets regroupent maintenant leur portee et leur recherche dans une barre compacte avec icone de loupe.

- 2026-08-07 : Les champs de recherche de projets restent visibles et utilisent maintenant le style compact sans fond ni hauteur imposee.

- 2026-08-07 : La barre de projets reutilise le composant de filtres des apps afin de garder une recherche transparente et compacte.

- 2026-08-07 : Les groupes de holons sont traverses transparents dans la portee des projets enfants directs.

- 2026-08-07 : Les portees enfants directs et descendants des documents, indicateurs, checklistes, decisions et autres objets utilisent maintenant la meme hierarchie transparente des groupes, holon courant inclus.

- 2026-08-07 : Le chargement des portees de projets accepte correctement les collections de holons utilisees par l editeur.

- 2026-08-07 : L editeur de holon limite les choix d une liste de projets aux projets rattaches au holon courant.

- 2026-08-07 : Le droit CAN_EDIT_HOLON_PROPERTIES permet maintenant de renseigner les valeurs locales des proprietes heritees d un modele, sans autoriser la modification de leur definition ni des proprietes verrouillees.

- 2026-08-07 : La suppression de projets, seule ou en selection, exige maintenant le droit contextuel CAN_DELETE_PROJECT ; la creation reste soumise a CAN_CREATE_PROJECT.

- 2026-08-07 : Les actions de selection de projets sont correctement masquees lorsqu aucun projet n est coche.

- 2026-08-07 : Les actions d archivage et de suppression de projets selectionnes utilisent maintenant des icones avec une infobulle accessible.

- 2026-08-07 : Les rafraichissements de l application Projets conservent maintenant les positions de defilement horizontale et verticale des vues et des colonnes apres les actions sur les projets.

- 2026-08-07 : L export OMO 1 vers OMO 2 ecarte les projets refuses et les taches residuelles sans projet exporte, propage les etats termine et archive des projets parents aux taches, et preserve les elements desactives, archives ou proposes comme inactifs dans OMO 2.

- 2026-08-07 : Les indicateurs exportes depuis OMO 1 conservent les indicateurs des roles actifs, mais ecarte les residus attaches directement a un cercle sans contexte d affichage dans OMO 1.

- 2026-08-07 : L export OMO 1 ecarte maintenant les anciennes actions terminees sans projet parent, masquees par l interface OMO 1 et sans emplacement historique coherent dans OMO 2.

- 2026-08-07 : Les regles importees depuis OMO 1 sont maintenant reparties a raison d une revision hebdomadaire, avec une echeance fixee six mois apres chaque date de revision.

- 2026-08-07 : L import OMO 1 demande maintenant un choix explicite avant d envoyer ou non les e-mails d invitation aux membres importes.

## 2026-08-06

- 2026-08-06 : L application Projets permet maintenant de selectionner plusieurs projets dans les vues Kanban, liste et Gantt, puis de les archiver ou les supprimer en une seule operation depuis l entete.

- 2026-08-06 : L import OMO 1 ignore maintenant les taches rattachees a un projet inaccessible, ainsi que leurs sous-taches, au lieu de les afficher comme projets racines dans OMO 2.

- 2026-08-06 : Lors de l import OMO 1, les taches rattachees a un projet archive sont maintenant archivees elles aussi, y compris dans les hierarchies de sous-taches.

- 2026-08-06 : L import OMO 1 vers OMO 2 ne bloque plus lorsqu une tache someday depend d un projet date ou lorsqu elle depasse sa date de fin : elle est importee avec un avertissement et sa date ou son rattachement est adapte.

- 2026-08-06 : OMO peut maintenant etre autorise a envoyer des notifications push depuis une carte personnelle dans les parametres. La souscription est liee a chaque navigateur ou appareil et peut etre retiree a tout moment.

- 2026-08-06 : Le service worker OMO peut afficher les notifications systeme et ouvrir la prise de decision concernee. Pour le premier test, chaque nouveau message dans une discussion de proposition notifie uniquement l auteur de cette proposition, y compris lorsqu il publie lui-meme le message.

- 2026-08-06 : L activation des notifications attend maintenant que le service worker soit pret avant de creer la souscription du navigateur.

- 2026-08-06 : Le cache statique ne peut plus empecher l installation du service worker utilise pour les notifications.

- 2026-08-06 : Docker peut utiliser un certificat de developpement local signe par `mkcert`, afin de permettre les service workers et les notifications sur `localtest.me` et ses sous-domaines.

- 2026-08-06 : Les champs de dates des scrutins se rechargent correctement apres enregistrement dans l editeur de consentement.

- 2026-08-06 : Une souscription de notification deja presente dans le navigateur est maintenant synchronisee automatiquement avec le serveur a l ouverture des reglages.

- 2026-08-06 : En cas d echec du service Push dans Brave, les reglages indiquent le parametre Brave necessaire pour autoriser les messages Push.

- 2026-08-06 : Sur telephone, le menu Parametres reste visible au-dessus de la barre de navigation mobile.

- 2026-08-06 : Les reglages de notifications expliquent maintenant un echec de demarrage du service worker au lieu de laisser la case grisee indefiniment.

- 2026-08-06 : Les notifications sont maintenant organisees par organisation : chaque personne peut choisir, pour les propositions et les discussions de scrutins, les canaux navigateur, Telegram et e-mail. Chaque evenement est aussi conserve dans une cloche OMO, qui marque les elements lus a l ouverture de leur lien.

- 2026-08-06 : Les reglages de notifications sont presentes par groupes d applications actives, avec un tableau compact des evenements et de leurs canaux.

- 2026-08-06 : Une notification non lue regroupe maintenant les evenements repetes de la meme discussion ou proposition, afin d eviter les alertes en double et les rafales de messages.

- 2026-08-06 : Les notifications de discussion indiquent maintenant le scrutin et l auteur du commentaire.

- 2026-08-06 : L auteur d une proposition ou d un commentaire ne recoit plus de notification pour sa propre action.

- 2026-08-06 : Les liens de notification utilisent maintenant un identifiant court et demandent une connexion avant de marquer la notification comme lue puis d ouvrir sa page cible.

- 2026-08-06 : L envoi Push est compatible avec PHP 8.5 sans afficher de message de depreciation OpenSSL dans les reponses de discussion.

- 2026-08-06 : Les details avant et apres des modifications de proposition affichent a nouveau correctement les retours a la ligne encodes.

- 2026-08-06 : Les canaux indisponibles ne sont plus affiches dans les reglages de notifications, tandis que les administrateurs d organisation voient un avertissement de configuration adapte.

- 2026-08-06 : Les scrutins invites peuvent maintenant notifier leur passage en consultation ou en vote, ainsi que leurs fins imminentes selon les delais choisis (1, 2, 3 ou 5 jours).

- 2026-08-06 : La maintenance OMO peut maintenant etre appelee toutes les quinze minutes par une URL securisee, tout en conservant le faux cron lors des visites.

- 2026-08-06 : Les reglages de notifications attendent maintenant que le service worker soit actif avant de creer une souscription navigateur.

- 2026-08-06 : Les notifications lues sont maintenant visuellement distinguees dans la cloche, et les liens Push, Telegram et e-mail passent par une redirection dediee qui marque la notification comme lue.

- 2026-08-06 : Les indicateurs peuvent maintenant conserver une source EtherCalc, soit une cellule lue periodiquement, soit une colonne issue d un tableau synchronise.

- 2026-08-06 : L edition d un indicateur EtherCalc remplace maintenant le champ URL par son document source et ses reglages de cellule ou de plage.

- 2026-08-06 : L edition d une source tableau EtherCalc accepte maintenant plusieurs colonnes de valeurs et cree les courbes manquantes sans dupliquer celles deja configurees.

- 2026-08-06 : Les groupes peuvent maintenant masquer leurs indicateurs sources appartenant au meme holon, sans retirer les sources des autres holons de leur catalogue.

- 2026-08-06 : Deplacer ou modifier un groupe recalcule immediatement la visibilite de ses sources selon son holon courant.

- 2026-08-06 : Les legendes des groupes ouvrent maintenant leurs indicateurs via le hash de navigation, afin que le bouton Retour retrouve le groupe.

- 2026-08-06 : Le rechargement des indicateurs conserve maintenant la position de defilement de leur liste.

- 2026-08-06 : Les indicateurs sans frequence de mesure ne declenchent plus d avertissement de compatibilite PHP lors du calcul de leur plage d affichage.

- 2026-08-06 : Les tableurs EtherCalc ouverts sans droit d edition sont maintenant affiches en mode lecture seule, sans saisie possible dans les cellules.

## 2026-08-05

- 2026-08-05 : Ajout de la maquette publique `index3.php` pour OMO : une page d accueil independante, centree sur le cap, le cadre et le pilotage des collectifs, avec les valeurs de maturite organisationnelle et les fondations techniques du projet.

- 2026-08-05 : L option de visibilite a ete retiree de l editeur des holon templates. Les nouveaux modeles restent invisibles par defaut, sans modifier le statut des modeles existants.

- 2026-08-05 : Les droits des checklists sont maintenant regroupes dans leur propre section, avec les actions creer, modifier puis supprimer, appliquees a leur editeur.

- 2026-08-05 : Une checklist peut maintenant etre supprimee depuis son menu d actions, uniquement avec le droit de suppression correspondant.

- 2026-08-05 : Le resume des participants d un scrutin affiche maintenant le total en evidence, la repartition des holons, membres et invites, ainsi que la liste des personnes au survol.

- 2026-08-05 : Le resume des parametres de scrutin utilise maintenant les surfaces du theme, pour garder ses libelles lisibles en mode sombre.

- 2026-08-05 : L onglet du navigateur de l espace OMO affiche maintenant le nom de l organisation ouverte.

- 2026-08-05 : L ouverture d un tutoriel depuis un pack de parcours OMO fonctionne a nouveau.

- 2026-08-05 : Dans la vue liste de Structure, les listes d autorites affichent desormais leurs libelles au lieu de leurs identifiants techniques.

- 2026-08-05 : Les autorites heritees par plusieurs niveaux de modeles dans la vue liste de Structure resolvent aussi leur libelle, au lieu d afficher les blocs JSON concatenes.

- 2026-08-05 : L editeur de holon templates affiche maintenant le libelle des autorites heritees, y compris lorsque plusieurs niveaux de templates contribuent a la liste.

- 2026-08-05 : Le deplacement de documents propose maintenant une selection visuelle du holon, avec la carte des cercles et roles utilisee dans les selecteurs des PV, puis les dossiers compatibles du holon choisi.

- 2026-08-05 : La popup de deplacement de document affiche son chemin final, un arbre de dossiers et un titre simplifie; son indication de destination est alignee avec ses actions.

- 2026-08-05 : Les lignes de l arbre de dossiers du deplacement de document ont une hauteur fixe et la liste defile lorsqu elle est longue.

- 2026-08-05 : Le champ de recherche du deplacement de document affiche une loupe et le choix des dossiers utilise un libelle plus explicite.

- 2026-08-05 : La carte des holons du deplacement de document utilise une zone carree lorsque la hauteur disponible le permet.

- 2026-08-05 : La carte des holons du deplacement de document distingue les destinations autorisees en couleur des destinations sans droit de depot en gris, tout en laissant tous les holons navigables.

- 2026-08-05 : Dans cette carte de deplacement, les roles sans personne attribuee conservent leur couleur; le gris indique uniquement une destination non autorisee.

- 2026-08-05 : La carte des holons affiche le nom du role selectionne uniquement dans sa capsule de contexte pour rester lisible.

- 2026-08-05 : Les libelles de la carte des holons s adaptent maintenant au type selectionne : roles et sous-cercles immediats d un cercle, role et voisins, et libelle au survol.

- 2026-08-05 : Les libelles des cercles au survol sont dessines au-dessus des libelles de roles dans la carte des holons.

- 2026-08-05 : Les cartes des cercles et roles restent stables dans les fenetres de selection de ressources : le canvas est retire du flux de mise en page, les popups reservent la largeur de leur scrollbar et la popup de deplacement masque tout depassement horizontal residuel.

- 2026-08-05 : Les evenements existants sans document associe proposent maintenant les modeles de PV disponibles lors de l ajout ulterieur d un PV.

- 2026-08-05 : Les organisations creees par import OMO 1 recoivent maintenant elles aussi les tutoriels de base, comme les organisations creees directement.

### Stabilite Generale

- 2026-08-05 : L editeur de modeles de holons permet maintenant de changer le holon auquel un modele est associe, sans pouvoir le deplacer au-dela de ses instances existantes, avec une liste de destinations compactement indentee a l ouverture et un libelle simple une fois choisie. Seuls les cercles et la racine de l organisation sont proposes.

## 2026-08-04

- 2026-08-04 : Dans les editeurs Summernote de documents et de PV, les ressources integrees sont maintenant placees dans leur propre paragraphe. Le curseur se place directement dans une ligne normale apres l insertion, un clic ne place plus le focus dans l embed, Entree depuis un embed cree toujours une ligne de texte normale, et sa suppression retire aussi ce paragraphe.

- 2026-08-04 : Les pickers de cercles et roles ouverts depuis Summernote filtrent maintenant Local par defaut; les portees Enfants directs et Descendants restent disponibles a la demande.

- 2026-08-04 : Le bouton Checklist de Summernote utilise maintenant l icone officielle deja configuree pour cette application.

- 2026-08-04 : Le bouton de suppression d un point de PV garde maintenant un espace avec le bord droit de la barre Summernote.

- 2026-08-04 : Les groupes d indicateurs inseres dans Summernote utilisent maintenant une route numerotee et ouvrent leur detail, comme les indicateurs simples.

- 2026-08-04 : La suppression d une organisation retire maintenant ses checklists, leurs executions et leurs occurrences avant les projets et la structure auxquels elles sont liees.

- 2026-08-04 : Les liens de projets affiches dans les proprietes de la structure conservent maintenant le contexte d organisation des installations beta utilisant le routage par chemin.

- 2026-08-04 : Le routeur OMO et le cache du service worker utilisent de nouvelles versions afin que les navigateurs beta recuperent les correctifs de navigation, notamment l ouverture des projets depuis la liste de structure.

- 2026-08-04 : Sur telephone, les actions de proposition affichent maintenant les libelles courts Discuter et Modifier, avec des boutons et un menu d actions plus compacts.

- 2026-08-04 : Les personnes invitees par e-mail a un scrutin peuvent maintenant modifier ou retirer leurs propres propositions et participer aux discussions associees, sans devoir creer de compte. Les discussions et les metadonnees associees disparaissent a la fin de la consultation; les propositions ne sont alors plus modifiables, ni des le debut du vote.

- 2026-08-04 : Les evenements peuvent maintenant etre associes directement a un projet. L onglet Evenements associes affiche leur liste, permet d ouvrir chaque detail dans le calendrier et conserve un bouton compact pour ouvrir l editeur complet dans un sous-drawer; apres enregistrement, la liste se recharge. Dans le calendrier, ces evenements restent visibles et sont grises pour les personnes qui ne figurent pas parmi les participants, y compris leur createur. Les indications de creation des etats vides Documents et Evenements ne sont affichees que lorsque la creation est autorisee.

- 2026-08-04 : Les formulaires de creation et d edition des evenements gardent maintenant leurs onglets visibles en haut du drawer; seul le contenu de l onglet actif defile sur toute la hauteur disponible, sans reserve vide sous les onglets.

- 2026-08-04 : Les evenements associes a un projet sont regroupes comme dans la vue liste du calendrier : aujourd hui, demain, cette semaine, la semaine prochaine, puis les mois suivants.

- 2026-08-04 : Les projets qui passent En cours recoivent la date du jour lorsqu aucun debut n est planifie; ceux qui passent Termines recoivent de meme une date de fin. Le statut Un jour peut-etre efface les deux dates planifiees.

- 2026-08-04 : Un sous-projet rattache a un projet dont la fin est planifiee herite de cette date si la sienne est vide et ne peut pas la depasser; il ne peut pas etre place dans le statut Un jour peut-etre.

- 2026-08-04 : Le detail d'un projet garde ses onglets visibles, sans espace residuel en bas, avec un contenu defilant et un espacement generique propre a chaque onglet.

- 2026-08-04 : L onglet Documents associes des projets affiche un etat vide leger, conserve une action de creation compacte meme avec des fichiers, et ouvre un sous-drawer; le fichier cree est associe au projet sans etre rattache a un holon, puis la liste se recharge.

- 2026-08-04 : Les primitives CSS distinguent maintenant le socle partage `generic-*` de leurs parametres configurables `--param-*`, afin d eviter les surcharges locales fragiles.

- 2026-08-04 : Dans le calendrier, les filtres de portee et de vue restent au-dessus des entetes fixes de la vue liste; le sous-drawer passe aussi devant ces entetes tout en restant sous la topbar. Le lieu des nouveaux evenements est desormais A definir par defaut. Les libelles et messages des evenements sont maintenant corriges en francais, avec leurs accents et leur ponctuation. Apres ajout ou modification, la vue courante se recharge puis rouvre le detail. La position temporaire du calendrier (mois, semaine ou jour) est aussi restauree apres un rafraichissement de page.

- 2026-08-04 : La popup FAQ ouverte depuis le menu Aide de la topbar garde une marge interne generique dans son contenu defilant, tandis que sa barre de defilement reste au bord de la fenetre.

- 2026-08-04 : Les cartes de reponses de la FAQ utilisent maintenant la primitive generique `generic-soft-panel`, sans ombre, avec un format plus compact pour afficher davantage de questions.

- 2026-08-04 : La FAQ compacte davantage ses questions et aligne son bouton Ajouter, sa recherche et son selecteur de contexte sur les composants generiques et le selecteur OMO des documents.

- 2026-08-04 : Le champ de recherche de la FAQ reprend l icone commune de la topbar, ancree a gauche avec un retrait interieur generique du texte.

- 2026-08-04 : Les questions de la FAQ utilisent maintenant un chevron pour indiquer clairement l ouverture et la fermeture de leur reponse.

- 2026-08-04 : Les styles de la FAQ ont ete simplifies en reutilisant les sections, piles, panneaux, titres, descriptions, formulaires et actions generiques; les regles specifiques restantes couvrent uniquement son mecanisme d ouverture, ses medias et son vote.

- 2026-08-04 : Le retour au listing de la FAQ utilise maintenant le bouton secondaire generique et reste aligne a droite dans le detail.

- 2026-08-04 : L entete du detail FAQ rapproche la capsule de contexte et le titre du haut de la fenetre, sans eloigner les actions standard.

- 2026-08-04 : Les panneaux generiques respectent maintenant l attribut `hidden`, ce qui masque correctement le message de recherche FAQ hors des recherches sans resultat.

- 2026-08-04 : Les portees des apps OMO et de la FAQ utilisent desormais les libelles coherents Local, Enfants directs et Descendants; les identifiants techniques existants restent inchanges.

## 2026-08-03

- 2026-08-03 : Apres la modification d un document URL configure pour s ouvrir dans une nouvelle fenetre, le drawer se ferme maintenant au lieu de rouvrir le detail qui declencherait cette nouvelle fenetre.

- 2026-08-03 : Les couleurs de fond HTML autorisees a la sauvegarde sont maintenant conservees lors de l affichage des documents et de leurs contenus integres.

- 2026-08-03 : Les textes de documents integres indiquent maintenant aussi leur holon source dans le title et font apparaitre une surface gris tres legere au survol, adaptee au theme clair ou sombre; dans les imbrications, seul le niveau survole est mis en evidence.

- 2026-08-03 : Les documents integres mais inaccessibles affichent maintenant leur titre sans lien inutile vers le document protege.

- 2026-08-03 : Les documents integres dans le detail d un document affichent maintenant directement leur contenu, sans cadre, titre ni liens de navigation; leur source reste disponible au survol.

- 2026-08-03 : Le resume de l espace OMO devient un Tableau de pilotage avec les perimetres Local, Enfants directs et Descendants, des vues memorisables par holon, et les projets ainsi que les indicateurs en retard en tete.

- 2026-08-03 : Les actions de vue du Tableau de pilotage et son empilement avec les drawers sont fiabilises.

- 2026-08-03 : Les alertes de projets et d indicateurs en retard ne sont affichees que lorsqu elles sont utiles, avec une presentation en deux colonnes sur grand ecran.

- 2026-08-03 : Les elements de checklist disposent maintenant d un menu pour les supprimer, les deplacer vers une autre checklist via le selecteur de cercles, ou extraire une recurrence de conteneur dans sa propre checklist recurrente.

- 2026-08-03 : Les propositions ajoutees par des personnes invitees uniquement par e-mail affichent maintenant le nom local de leur adresse, sans exposer le domaine; le lien vers le participant deja memorise est reutilise.

- 2026-08-03 : L import d une organisation permet maintenant d importer les membres sans creer ni envoyer leurs invitations. L envoi reste active par defaut et peut etre reporte depuis une case de la fenetre d import.

- 2026-08-03 : Les membres importes sans invitation restent visibles comme comptes a inviter, y compris dans leurs roles. L invitation est creee au premier envoi, et une enveloppe distingue les invitations deja envoyees dans la structure.

- 2026-08-03 : L import OMO 1 des documents reprend maintenant leur visibilite publique, organisation, cercle, role ou proprietaire. Une portee impossible a reconstruire est restreinte au proprietaire, jamais elargie a l organisation.

- 2026-08-03 : Dans la mini structure, le nom du cercle survole reste maintenant lisible au-dessus des noms de roles.

- 2026-08-03 : Les descriptions des checklists utilisent maintenant un editeur HTML Summernote et conservent leur mise en page dans les vues de liste et de detail.

- 2026-08-03 : Les descriptions des propositions de scrutin utilisent maintenant un editeur HTML Summernote avec un bouton de surlignage, et sont affichees avec un HTML filtre dans les cartes, la page publique et les popups d edition.

- 2026-08-03 : Le bouton de surlignage reprend maintenant l icone dediee et ouvre une petite palette de six couleurs douces predefinies.

- 2026-08-03 : Le compteur de messages des discussions est maintenant aligne verticalement avec son bouton et rapproche de celui-ci.

- 2026-08-03 : L auteur d une proposition peut maintenant la retirer depuis un menu d actions, avant le debut du scrutin, avec une suppression logique qui preserve les donnees associees.

- 2026-08-03 : Le panneau du menu d actions des propositions respecte maintenant correctement son etat masque au chargement.

- 2026-08-03 : Le menu d actions des propositions reprend maintenant les composants generiques utilises par les menus des indicateurs.

- 2026-08-03 : Les boutons d actions des propositions utilisent maintenant la meme hauteur compacte que le bouton de menu `...`.

## 2026-08-02

- 2026-08-02 : Le panneau super-admin Admin du serveur permet maintenant de renseigner la connexion Etherpad globale directement dans le fichier .env protege : URL, cle API masquee, version d API et domaine de partage des cookies.

- 2026-08-02 : Docker lance maintenant aussi un Etherpad local accessible par `https://doc.localtest.me`, avec un domaine de cookies commun a OMO pour tester les documents collaboratifs sans serveur externe.

- 2026-08-02 : Les appels API Etherpad utilisent maintenant la methode GET documentee, compatible avec Etherpad 2.6.1 et les serveurs qui refusent les appels POST.

- 2026-08-02 : Etherpad local est maintenant publie en HTTPS par le proxy Apache de developpement, avec WebSocket, afin que les documents collaboratifs restent utilisables lorsque le navigateur force HTTPS.

- 2026-08-02 : La connexion Etherpad ne demande a nouveau qu une seule URL publique; Docker reconnait automatiquement son certificat local pour les appels API HTTPS d OMO.

- 2026-08-02 : Les sessions Etherpad sont transmises avec le format requis par son client Web, ce qui retablit l ouverture des pads prives dans l iframe OMO.

- 2026-08-02 : Etherpad local suit maintenant le choix de theme clair, sombre ou systeme defini dans OMO, y compris lorsque ce choix differe de celui du navigateur.

- 2026-08-02 : Etherpad local utilise maintenant une base MariaDB dediee sur le serveur de base de donnees OMO, au lieu du fichier DirtyDB local.

- 2026-08-02 : Les droits des documents distinguent maintenant la gestion du document et l edition de son contenu : CAN_CREATE_DOCUMENT protege les metadonnees et les actions structurelles, tandis que la portee d edition propre au document autorise le contenu HTML, les liens, les fichiers et les pads Etherpad.

- 2026-08-02 : Les icones de visibilite et d edition de la liste des documents restent maintenant lisibles en mode sombre.

- 2026-08-02 : Le formulaire des documents distingue visuellement les metadonnees non modifiables, avec des controles grises et un curseur d interdiction.

- 2026-08-02 : Le type de document Etherpad est presente comme un document collaboratif dans les interfaces destinees aux utilisateurs.

## 2026-08-01

- 2026-08-01 : Les documents peuvent maintenant etre de type Etherpad. OMO cree le pad sur le serveur configure, transmet l identite OMO, respecte les droits de lecture et d edition, conserve les sessions de plusieurs pads et supprime le pad lors de la suppression definitive du document. Chaque organisation peut definir son propre serveur et sa propre cle API dans les parametres de l application Documents, avec repli securise sur les secrets serveur.

- 2026-08-01 : Le bot Telegram peut maintenant etre connecte depuis un groupe a un role ou a un projet. Une personne doit d abord avoir relie son compte Telegram en prive; elle navigue ensuite parmi ses organisations, cercles, roles et projets autorises. Les vocaux du groupe sont alors ajoutes au contexte choisi et lies au projet lorsque celui-ci est selectionne.

- 2026-08-01 : La navigation Telegram des destinations de groupe inclut les groupes et les cercles. L ouverture d un role propose maintenant explicitement sa selection ou les projets rattaches a ce role, et les erreurs d enregistrement conservent leur detail SQL dans les journaux.

- 2026-08-01 : Les groupes Telegram sans sujet utilisent maintenant une destination principale explicite, ce qui evite une erreur SQL lors de leur connexion.

- 2026-08-01 : Un vocal Telegram ignore parce que la transcription est arretee ou parce qu il dure moins de dix secondes recoit maintenant une explication dans la discussion.

- 2026-08-01 : Dans un groupe Telegram non connecte, un membre deja reconnu recoit une transcription resumee sans creation de document; les membres non reconnus ne declenchent aucune action. La configuration d un role ou projet conserve la creation des documents OMO.

- 2026-08-01 : La FAQ explique maintenant comment synchroniser les contacts et les reunions OMO sur un telephone ou un ordinateur avec CardDAV et CalDAV.

- 2026-08-01 : Un indicateur peut maintenant afficher ses mesures sous forme de barres et leur cumul sous forme de courbe, avec une echelle propre de chaque cote. Le cumul conserve son historique quelle que soit la periode affichee : une trajectoire datee fixe son debut, tandis qu un indicateur sans trajectoire datee repart de sa premiere mesure.

- 2026-08-01 : Apres la sauvegarde d un document existant, le sous-drawer reste ouvert sur le meme document en mode vue.

### Stabilite Generale

- 2026-08-01 : Le glisser-deposer inter-lignes du Kanban peut maintenant changer le holon ou la priorite; les lignes d importance calculee refusent ces depots.

- 2026-08-01 : Le tri Holon reste visible mais grise et indisponible en portee Locale.

- 2026-08-01 : Le Kanban conserve maintenant ses scrolls horizontal et vertical apres un deplacement, puis recentre la carte deplacee si elle a quitte la zone visible.

- 2026-08-01 : Le menu contextuel des cartes Projet propose maintenant Modifier et ouvre l editeur via la navigation hash.

- 2026-08-01 : Les options d affichage des Projets gerent maintenant une vue par defaut et des surcharges par holon, avec les actions Appliquer partout, Definir comme vue par defaut et Restaurer la vue par defaut dans un menu dedie.

- 2026-08-01 : Les boutons des options d affichage sont maintenant alignes sur la hauteur du menu a trois points.

- 2026-08-01 : Le Calendrier reprend les memes actions de vue temporaire, par holon ou par defaut que les Projets.

- 2026-08-01 : Les Indicateurs reprennent les memes actions de vue temporaire, par holon ou par defaut que les Projets.

- 2026-08-01 : Les Documents reprennent les memes actions de vue temporaire, par holon ou par defaut que les Projets, et leur menu de vue passe au-dessus des separateurs temporels sticky.

- 2026-08-01 : Les Decisions reprennent les memes actions de vue temporaire, par holon ou par defaut que les Projets, pour tous leurs filtres et modes de presentation.

- 2026-08-01 : Team reprend les memes actions de vue temporaire, par holon ou par defaut que les Projets.

- 2026-08-01 : Les Regles reprennent les memes actions de vue temporaire, par holon ou par defaut que les Projets.

- 2026-08-01 : Definir comme vue par defaut applique maintenant immediatement cette vue et retire la surcharge du holon courant dans toutes les applications concernees.

## 2026-07-31

- 2026-07-31 : L espacement entre le logo et le nom de l organisation dans la barre superieure est maintenant retabli apres la separation de leurs liens.

- 2026-07-31 : Dans la barre superieure des scrutins publics, le logo renvoie vers le site de base et le nom de l organisation utilise maintenant son shortname lorsque le routage par sous-domaine est disponible, afin de conserver le bon contexte local.

- 2026-07-31 : Dans l interface publique des scrutins, la description precede maintenant le contexte de vote et la colonne de contexte elle-meme peut defiler sur toute sa hauteur sans etirer artificiellement ses blocs.

- 2026-07-31 : Le message generique indiquant qu un scrutin public peut etre consulte est retire de son en-tete.

- 2026-07-31 : Toutes les etiquettes temporelles de la frise publique utilisent maintenant une taille plus discrete, et leurs cartes s ajustent au texte sans retour a la ligne.

- 2026-07-31 : La barre de la frise publique est remontee pour rapprocher ses marqueurs des etiquettes temporelles.

- 2026-07-31 : Le titre principal des scrutins publics utilise de nouveau la taille standard d un H1.

- 2026-07-31 : Le recapitulatif public des options indique maintenant lorsque les propositions et leurs discussions sont ouvertes pendant la consultation, avec la precision sur l anonymat des discussions.

- 2026-07-31 : Le contenu des cartes Organisateur, Methode, Invites et Options de la page publique est affiche dans une taille plus discrete, sans modifier leurs titres.

- 2026-07-31 : La carte Organisateur regroupe maintenant le nom en gras et son contexte sur une seule ligne.

- 2026-07-31 : Les metadonnees des propositions regroupent maintenant leur auteur et leur date de creation ou modification dans une phrase plus concise.

- 2026-07-31 : Les acces publics par code e-mail reutilisent maintenant le nom du compte reconnu lorsqu un participant lie a un utilisateur n a pas encore de nom affiche.

- 2026-07-31 : La resolution des acces publics privilegie maintenant le participant lie au membre de l organisation et rattache les anciens participants e-mail au compte reconnu, y compris lorsque l organisation utilise une adresse e-mail distincte.

- 2026-07-31 : Les parametres de gestion affichent maintenant chaque option sur une seule ligne. Les trois methodes de scrutin proposent aussi l option "Autoriser les votes anonymes" : lorsqu elle est activee, chaque participant peut choisir un vote anonyme; sinon la case reste desactivee et reflete le vote anonyme impose par le scrutin.

- 2026-07-31 : Les propositions de decision disposent maintenant d une discussion reservee aux participants lies a un compte, avec messages en bulles, photos ou initiales et notifications systeme. L auteur peut modifier sa proposition depuis une action distincte sur la carte; chaque modification est signalee dans la discussion et l identite reste attachee a la bonne proposition lors des reordonnancements.

- 2026-07-31 : Une discussion de proposition ouverte recherche maintenant les nouveaux messages toutes les dix secondes et les ajoute sans interrompre la lecture; cette actualisation s arrete avec la fermeture de la popup.

- 2026-07-31 : Les notifications de modification d une proposition proposent maintenant un detail avant/apres, avec les mots retires et ajoutes mis en evidence comme dans l historique des holons.

- 2026-07-31 : Les messages des discussions de proposition signalent maintenant l administrateur du scrutin et l auteur de la proposition, y compris lorsqu une personne cumule les deux roles.

- 2026-07-31 : Les popups de discussion et de modification des propositions sont maintenant centrees et disposent d un espacement interieur regulier sur ordinateur comme sur mobile.

- 2026-07-31 : Les cartes de proposition affichent maintenant leur auteur, leur date de creation ou de derniere modification et un resume de leur discussion adapte a la derniere intervention du participant.

- 2026-07-31 : Les trois methodes de scrutin proposent maintenant un reglage pour autoriser ou masquer les discussions de proposition; l API applique egalement cette restriction et les scrutins existants restent autorises par defaut.

- 2026-07-31 : Dans un scrutin anonyme, les participants aux discussions utilisent maintenant un pseudonyme stable derive du scrutin et du compte; l auteur de la proposition reste signale sans etre identifie et l administrateur conserve son nom.

- 2026-07-31 : Les fenetres de parametrage des trois methodes de scrutin disposent maintenant d une marge interne uniforme et de boutons d action compacts places cote a cote.

- 2026-07-31 : Le contenu d une popup topbar peut maintenant demander sa propre largeur maximale; les parametres de scrutin, le chat et l edition des propositions utilisent des largeurs adaptees sans marges laterales artificielles.

- 2026-07-31 : Pendant la consultation, le titre, la description, les propositions, les questions et les parametres du scrutin restent modifiables jusqu au debut effectif de l evaluation; ils sont ensuite verrouilles cote interface et cote sauvegarde.

- 2026-07-31 : La sauvegarde des scrutins conserve maintenant les identifiants des propositions existantes, ce qui evite de les recreer et preserve leurs discussions associees; une migration rattache aussi les fils orphelins aux propositions actives correspondantes.

- 2026-07-31 : Chaque message de discussion conserve desormais son propre statut anonyme. Les messages deja publies dans les discussions actuellement anonymes sont proteges lors de la migration, et un participant peut choisir de publier anonymement dans une discussion nominative.

- 2026-07-31 : La case de publication anonyme des discussions est maintenant transmise au serveur afin d afficher le pseudonyme du participant.

- 2026-07-31 : Le choix personnel de publier anonymement est memorise localement pour chaque compte et scrutin, puis expire au debut de l evaluation ou a la fin de la consultation.

- 2026-07-31 : Dans les scrutins publics, chaque proposition est maintenant presentee dans une carte generique blanche, clairement separee du panneau gris reserve a l ajout de proposition.

- 2026-07-31 : Les retours de soumission de propositions depuis un scrutin public utilisent maintenant les notifications de la topbar pour les succes, avertissements et erreurs, avec un panneau local uniquement en repli.

- 2026-07-31 : L interface publique des scrutins dispose maintenant d un bundle de traduction dedie couvrant la frise, le contexte, les options, l acces par e-mail, les messages JavaScript et les libelles de navigation.

- 2026-07-31 : Les textes sources des invitations, des courriels d acces et des trois methodes de scrutin ont ete relus et harmonises en francais avec accents, apostrophes et ponctuation.

- 2026-07-31 : Le resume des invitations dans la gestion indique maintenant le nombre total de personnes representees par les holons et les invitations individuelles, en supprimant les doublons.

- 2026-07-31 : Les scrutins a vote simple ou jugement majoritaire peuvent maintenant etre crees sans proposition lorsque les participants sont autorises a en ajouter pendant une periode de consultation complete; une ou plusieurs propositions initiales continuent d exiger au moins deux choix.

- 2026-07-31 : Sur mobile, les actions des headers d application sont maintenant regroupees dans un menu hamburger en haut a droite, sans modifier les actions disponibles.

- 2026-07-31 : Sur mobile, le hamburger reste maintenant sur la meme ligne que le titre et s aligne a droite.

- 2026-07-31 : Sur mobile, le menu des Indicateurs affiche directement les actions Importer et Grouper, sans sous-menu « ... ».

- 2026-07-31 : La phrase d introduction des Checklistes a été retirée du header pour laisser davantage de place aux filtres.

- 2026-07-31 : Le retrait horizontal du filtre Calendrier utilise maintenant le même composant de header que les autres applications.

- 2026-07-31 : Les boutons d action des headers ont maintenant la meme hauteur que les boutons de menu « ... », tandis que le bouton mobile d ajout conserve son format carré.

- 2026-07-31 : Les headers des pages d application OMO reutilisent maintenant les images officielles de la leftbar dans un carre noir plus grand, colle en haut a gauche, avec le compteur sur la meme ligne que le titre; les filtres gardent leur retrait et leurs espacements sont ajustes pour ce format.

- 2026-07-31 : Les erreurs de chargement des drawers sont maintenant presentees dans un panneau plus lisible avec un bouton « Reessayer » qui relance uniquement le contenu du drawer, sans recharger la page.

### Stabilite Generale

- 2026-07-31 : Le Kanban groupe est maintenant organise en lignes completes: chaque holon, priorite ou niveau d importance dispose de son propre Kanban horizontal, aligne sur toutes les colonnes de statut.

- 2026-07-31 : Les libelles des groupes du Kanban restent visibles sous les colonnes de statut pendant le defilement vertical.

- 2026-07-31 : Les separations de groupes du Kanban sont maintenant des barres completes sticky, avec leur libelle conserve a gauche.

- 2026-07-31 : Les barres de separation du Kanban reutilisent maintenant le style generique de la vue Liste.

- 2026-07-31 : Le libelle d une barre de separation Kanban reste ancre a gauche pendant le defilement horizontal.

- 2026-07-31 : Les entetes Kanban affichent uniquement le statut, et les separateurs sticky touchent directement l entete des colonnes.

- 2026-07-31 : Les groupes d importance strategique du Kanban affichent maintenant leur niveau calcule sous forme d etoiles.

- 2026-07-31 : Les separateurs sticky du Kanban mesurent maintenant automatiquement la hauteur reelle de l entete des colonnes.

- 2026-07-31 : Les groupes d importance strategique du Kanban utilisent l importance calculee, arrondie au niveau entier le plus proche.

- 2026-07-31 : Le formulaire public d ajout de propositions utilise maintenant un bundle de traduction dedie et ses textes francais ont ete corriges (accents, apostrophes et ponctuation), y compris le message de lien invalide.

- 2026-07-31 : La legende du jugement majoritaire affiche desormais des reperes courts (1, 2, 3, -, 4, 5, 6) sur les petits ecrans, tout en conservant les libelles complets sur ordinateur.

- 2026-07-31 : Le contexte de l organisateur n affiche plus deux fois l organisation lorsque le holon racine est utilise ; les roles, groupes et cercles restent precises.

- 2026-07-31 : Le menu Aide des pages publiques explique maintenant ce qu est OpenMyOrganization et le role de la page courante. La version Decision detaille le contexte du scrutin, les acces, les propositions, les discussions et les resultats.

- 2026-07-31 : Les contenus d aide de la topbar utilisent maintenant un fond blanc de popup, coherent avec les autres fenetres de l interface.

- 2026-07-31 : Les cartes de contenu du menu Aide ne repetent plus le titre deja present dans l entete de la popup et les explications d OMO et de la page publique de decision ont ete completees.

- 2026-07-31 : La presentation d OpenMyOrganization dans le menu Aide est maintenant centree sur la cooperation, la clarification des roles, la prise de decision et la documentation des regles, processus et projets.

- 2026-07-31 : La politique de confidentialite est maintenant un document complet : projet non lucratif et open source, absence de revente ou de profilage commercial, hebergement Infomaniak, auto-hebergement, donnees traitees, conservation, securite et droits des personnes. Son affichage en popup dispose aussi d un retrait interieur.

- 2026-07-31 : Le menu Aide affiche maintenant sous ses blocs l adresse e-mail de l administrateur du serveur avec le libelle Webmaster.

- 2026-07-31 : La page publique des scrutins affiche elle aussi l adresse e-mail du webmaster sous les blocs du menu Aide.

- 2026-07-31 : Le lien Webmaster des pages publiques utilise aussi l adresse MAIL_USER comme repli lorsque l adresse d administrateur dediee n est pas definie.

## 2026-07-30

- 2026-07-30 : L import OMO1 avec modele permet maintenant de faire correspondre explicitement les proprietes dont les noms different. Les listes d autorites compatibles sont preselectionnees, les domaines locaux sont convertis en vrais objets Autorite et les regles importees peuvent ainsi leur etre rattachees.

- 2026-07-30 : L export OMO1 distingue maintenant les valeurs locales des valeurs heritees pour les instances de holon. Lorsqu un nouveau modele est applique a l import, seules les raisons d etre, attendus et autorites reellement propres a l instance sont conserves en surcharge; les anciens exports sans ce marquage sont aussi nettoyes par comparaison avec leur template source.

- 2026-07-30 : Le menu d actions des cartes d organisation dans OMO est maintenant detache de la carte et se positionne automatiquement au-dessus ou au-dessous du bouton selon l espace disponible, sans etre coupe par le debordement de la carte.

- 2026-07-30 : Les images WebP choisies pour le logo ou la banniere sont maintenant recadrees puis envoyees en JPEG depuis l editeur d organisation. Cela evite l erreur de sauvegarde lorsque le serveur PHP ne dispose pas du support GD WebP.

- 2026-07-30 : Le menu d actions des regles permet maintenant de supprimer une regle apres confirmation, avec controle des droits cote serveur et rechargement de la liste apres succes.

- 2026-07-30 : L edition d un holon affiche maintenant en lecture seule les valeurs locales et heritees meme lorsque le champ n est pas modifiable, et indique simplement l absence de droits de modification au lieu de presenter cela comme un verrou du modele.

- 2026-07-30 : L export OMO1 force maintenant l ecriture de la propriete Attendus sur les templates structurels depuis le contenu resolu du role source traduit. La revision du generateur passe a v7 pour identifier ce format.

- 2026-07-30 : L export OMO1 normalise maintenant les textes des listes avant leur serialisation JSON. Un attendu contenant un ancien encodage ne fait ainsi plus disparaitre silencieusement toute la propriete Attendus; la revision du generateur passe a v8 et expose aussi la valeur de propriete calculee dans le diagnostic structurel.

- 2026-07-30 : L import OMO1 ne reutilise plus la premiere autorite d un holon pour tous les domaines suivants lorsque leurs libelles ne correspondent pas. Chaque domaine distinct conserve ainsi son propre identifiant et son propre libelle.

- 2026-07-30 : Les autorites locales des templates importes depuis OMO1 sont maintenant resolues vers une copie propre a chaque holon utilisateur. Les regles ciblent cette copie liee au template, et les listes d autorites heritees acceptent aussi les valeurs agregees de plusieurs niveaux afin que getOrg affiche les identifiants locaux.

- 2026-07-30 : L import OMO1 des regles exporte maintenant aussi les domaines disponibles. Sans modele, ou avec un modele qui utilise des proprietes de type autorite, les domaines sont crees comme autorites et les regles y sont rattachees. Les parenthes disponibles sont reprises automatiquement lorsqu elles sont non ambigues; les autorites sans parent sont signalees en rouge pour un rattachement manuel.

- 2026-07-30 : La propriete OMO1 des domaines est maintenant exportee et importee comme une liste d autorites, avec conversion des valeurs vers les autorites creees. Les modeles de base des roles n affichent plus la propriete Strategie.

- 2026-07-30 : Les groupes sont maintenant transparents pour la recherche des autorites parentes : l editeur, la validation des proprietes et l import remontent jusqu au premier cercle contenant.

- 2026-07-30 : Les autorites deja rattachees a une propriete restent affichees meme lorsqu aucune nouvelle autorite ne peut etre creee; le bouton d ajout est alors retire et le controle serveur reste actif.

- 2026-07-30 : Le marquage interne des autorites OMO 1 sans parent ne rajoute plus de texte parasite dans leur description.

- 2026-07-30 : Les regles echues sont maintenant signalees en rouge comme obsoletes, et celles dont la date de revue est atteinte en jaune comme a verifier.

- 2026-07-30 : Le cache de la feuille de styles OMO est invalide apres l ajout des marquages visuels des regles, afin que les couleurs apparaissent immediatement.

- 2026-07-30 : Le marquage des regles utilise maintenant les variables du composant generique omo-card avec une priorite suffisante pour conserver le fond et la bordure d alerte.

- 2026-07-30 : Les regles modifiables disposent maintenant d un menu « ... » ouvrant leur formulaire d edition dans le drawer habituel.

- 2026-07-30 : L edition des regles utilise maintenant l editeur HTML simple pour le gras, l italique, les listes et les liens. Le mode regle filtre aussi les tableaux, images et elements complexes colles, tandis que Rule applique la meme protection lors des sauvegardes et des imports, sans changer le format HTML des exports simples.

- 2026-07-30 : L intention des regles est maintenant facultative: l import OMO1 conserve celle qui existe et laisse le champ a NULL lorsqu elle est absente, sans ajouter de texte generique.

- 2026-07-30 : Les regles peuvent maintenant etre affichees sans regroupement, dans une liste plate; ce mode se combine avec le tri par date de creation ou de modification pour reperer rapidement les regles recentes, anciennes ou delaissees.

- 2026-07-30 : Les autorites locales definies dans un modele de holon sont maintenant instanciees sur les holons utilisant ce modele. Leur libelle et leur description restent synchronises; les copies sont en italique et non editables. Une suppression de l autorite source conserve les copies en signalant la perte de leur origine.

- 2026-07-30 : Le mode administrateur d organisation donne aussi l acces general d edition aux holons et modeles, utilise notamment lors de la suppression ou de la modification de leurs proprietes.

- 2026-07-30 : Le retrait d une propriete dans un editeur de modele est maintenant transmis explicitement a la sauvegarde, y compris lorsque plusieurs proprietes ont le meme libelle.

- 2026-07-30 : Les autorites du holon Organisation peuvent maintenant servir de parent aux autorites des cercles de premier niveau, meme a travers des groupes transparents.

- 2026-07-30 : La creation d une organisation depuis un modele instancie aussi les autorites locales des templates sur leurs holons structurels. Le formulaire de regles rattrape les instances manquantes sur les structures deja creees.

- 2026-07-30 : La sauvegarde d une autorite locale dans un modele relit maintenant la valeur qui vient d etre enregistree : les ajouts et modifications sont bien appliques a l autorite source puis a toutes les instances de cercle existantes.

- 2026-07-30 : Les exports OMO2 incluent maintenant les autorites et les regles. L import recree les hierarchies d autorite, les liens vers leurs sources de modele, les proprietes qui les referencent et les regles locales ou rattachees a un domaine.

- 2026-07-30 : L import OMO1 choisit maintenant le traitement des domaines par holon. Sans modele applique, les domaines portes par un template deviennent des autorites locales puis sont instancies sur ses roles structurels; les domaines ordinaires se rattachent a l unique autorite disponible du parent quand cela est possible, sinon restent visibles en rouge. Avec un modele applique, le format du modele est conserve: un domaine n est lie a une autorite que si le holon cible propose une liste d autorites et qu une correspondance non ambigue est trouvee; sinon ses regles restent locales au holon.

- 2026-07-30 : L export OMO1 suit maintenant les roles source et cercles source references par les roles structurels, y compris les identifiants resolus par la traduction de la forme de gouvernance OMO1. Ces roles internes a l application ne deviennent jamais des holons exportes: leur definition complete et leurs heritages sont materialises dans les templates et roles structurels de l organisation. Les attendus et domaines propres a une instance restent sur cette instance et ne sont donc plus recopies sur les autres roles structurels. Les domaines communs sont rattaches au template exporte pour pouvoir devenir des autorites locales a l import.

- 2026-07-30 : L exporteur OMO1 expose temporairement une revision de generateur et un diagnostic des sources structurelles dans les metadonnees techniques du fichier. Cela permet d identifier le stockage historique reel des attendus sans exporter les roles internes de l application comme holons.

- 2026-07-30 : La definition des roles structurels OMO1 est maintenant lue directement par les objets de l application: le type de gouvernance est traduit par Organisation, puis les attendus et domaines visibles sont obtenus par les methodes du role source. Le fichier 3.php sert de repli lorsque la traduction de l organisation est indisponible.

- 2026-07-30 : Les codes structurels 2, 4, 8 et 16 ne sont plus traites comme des identifiants de roles ou de types SQL. Ils servent uniquement de cles de traduction vers les vrais roles source de la gouvernance.

- 2026-07-30 : L export OMO1 reste compatible avec les anciennes versions de PHP lors du traitement du POST: les appels de compatibilite n utilisent plus de fonctions ou types recents et les parcours des objets sources sont proteges lorsque les listes sont absentes.

- 2026-07-30 : Un POST d export sans case cochee ne relance plus l export Structure par defaut: le formulaire affiche correctement le message demandant de selectionner au moins un element.

### Stabilite Generale

- 2026-07-30 : L export d organisation accepte aussi les admins sans activation du mode admin.

- 2026-07-30 : La suppression d une organisation nettoie maintenant les regles et domaines d autorite importes avant les holons, et l API conserve le motif d un echec de suppression.

- 2026-07-30 : La collecte des holons descendants utilise maintenant des parametres SQL distincts pour chaque occurrence du filtre, afin que la suppression couvre bien toute la structure importee avec PDO MySQL.

- 2026-07-30 : L import des domaines d autorite peut maintenant reconstruire la liste sur un holon lorsque l export OMO 1 contient les domaines dans le module Regles mais pas dans les proprietes du holon.

- 2026-07-30 : L export OMO 1 reprend maintenant le format de proprietes et les profils de droits des templates structurels OMO 2 : droits des roles, liens Pilotage, Memoire et Representation, avec strategie HTML-liste et domaines exportes comme texte avant conversion en autorites.

- 2026-07-30 : Les domaines d autorite de l export OMO 1 sont maintenant declares directement comme une liste d objets authority, avec remappage de leurs identifiants lors de l import.

## 2026-07-29

- 2026-07-29 : Les ecrans de creation et d edition des applications OMO partagent maintenant les memes espacements de drawer, sections de formulaire, libelles, grilles et rangees d actions. Le rendu automatique adminEdit, les editeurs Calendrier, Documents, Projets, Checklists, Regles, Indicateurs, Decisions, Holons et LMS suivent ainsi une mise en page commune.

- 2026-07-29 : Les titres, descriptions, informations secondaires, libelles et textes d aide d OMO reposent maintenant sur un socle typographique partage, avec des densites distinctes pour les fiches et les listes compactes. Documents, Projets, Decisions, Calendrier, Team, LMS, les checklists, les templates, les indicateurs et les popups reutilisent ces variantes au lieu de redefinir localement leur couleur, taille, graisse et interligne.

- 2026-07-29 : Le socle visuel OMO partage maintenant une echelle globale pour les espacements, retraits, surfaces et rayons. Les popups, formulaires de parametres, templates de holons et cartes de propositions reutilisent les memes conteneurs generiques, sans modifier sensiblement leur mise en page.

- 2026-07-29 : Les etats vides de Reglement et Indicateurs reprennent maintenant le panneau accentue des Decisions, avec un retrait genere par le nouveau composant partage generic-empty-hero.

- 2026-07-29 : Le panneau des Indicateurs distingue maintenant ses attributs internes des boutons de filtre, ce qui retablit les choix de classement et de representation.

- 2026-07-29 : La liste des Checklists reprend maintenant la presentation compacte des Documents, avec un retrait lateral base sur les variables generiques de liste.

- 2026-07-29 : Checklists et Decisions utilisent maintenant le filtre compact partage, avec recherche rapide, application temporaire et vue enregistree par contexte; les etats des Decisions restent visibles sous le champ, et Type et Methode se choisissent en capsules.

- 2026-07-29 : Le menu de filtres du Calendrier passe au-dessus de ses entetes fixes, et le champ partage est plus compact avec une zone de capsules plus legere.

- 2026-07-29 : Calendrier, Indicateurs et Documents utilisent maintenant le filtre compact partage: selections en capsules, recherche rapide, panneau de choix, application temporaire pour la session et enregistrement de la vue par contexte.

- 2026-07-29 : Les filtres compacts de Projets, TEAM et Regles partagent maintenant un champ plus arrondi, avec une zone de selections grise et des capsules blanches legerement ombrees.

- 2026-07-29 : TEAM dispose maintenant du meme filtre compact que Projets: le perimetre et la representation apparaissent en capsules, une recherche rapide filtre les membres, et la vue peut etre appliquee temporairement pour la session ou enregistree pour le contexte courant.

- 2026-07-29 : Les fiches des membres de Team utilisent maintenant ce terme plutot que Cartes, remplissent l espace photo avec les initiales et affichent separement les connexions a l organisation, au site et la date de creation, avec des mois localises.

- 2026-07-29 : Le titre Applications de la leftbar conserve le meme positionnement et la meme transition que les entrees d applications lors du repli du menu.

- 2026-07-29 : L export et l import OMO1 prennent maintenant en charge les regles: elles sont choisissables dans les formulaires, rattachees au bon holon a la migration et visibles dans l application Reglement. Les regles de domaine restent temporairement locales au holon porteur, dans l attente de l import des autorites; les dates de validite absentes d OMO1 recoivent des valeurs techniques signalees dans les avertissements.

- 2026-07-29 : Le rattachement des regles OMO1 utilise maintenant l identifiant de holon exporte, distinct de l identifiant de role source. Les avertissements restent affiches cinq secondes avant la redirection apres une importation.

- 2026-07-29 : L import OMO1 conserve les logos, icones et bannieres seulement lorsque leur fichier image est bien present sur le serveur courant; les references absentes ou externes sont remplacees par une valeur vide et signalees dans les avertissements. La fenetre d import affiche maintenant un ecran d attente avec indicateur graphique pendant le traitement.

### Stabilite Generale

- 2026-07-29 : Les invitations peuvent a nouveau verifier les contraintes d administration d une organisation sans appeler une methode protegee du holon.

- 2026-07-29 : Les bornes minimum et maximum d administrateurs indiquent maintenant clairement leur valeur heritee dans l editeur de modeles de holons.

- 2026-07-29 : L editeur de modeles de holons ouvre maintenant sur un ecran d accueil, au lieu d afficher directement un formulaire de nouveau modele.

- 2026-07-29 : L ecran d accueil de l editeur de modeles disparait correctement des l ouverture du formulaire de creation.

- 2026-07-29 : Les cartes de parametres sont maintenant visibles pour les admins sans activer leur mode admin; seul l editeur de modeles de holons demande encore cette activation explicite.

- 2026-07-29 : La carte Lexique utilise maintenant son icone de dictionnaire dediee.

- 2026-07-29 : La liste des modeles lors de l ajout d un holon suit maintenant le chemin des espaces de la racine vers l espace courant, avec un groupe nomme pour chaque espace hebergeur.

- 2026-07-29 : Le contenu de Reglement n est plus entoure d un cadre blanc ; seules ses sections conservent leur presentation propre.

- 2026-07-29 : Le sous-drawer de Reglement passe maintenant au-dessus de l entete fixe de son drawer parent.

- 2026-07-29 : Les entetes des groupes de Reglement occupent toute la largeur, tandis que les regles restent lisibles sur une surface blanche sans cadre ni libelle de description redondant.

- 2026-07-29 : Les fiches de Reglement mettent davantage en avant leur titre et leur enonce ; l intention et les metadonnees sont regroupees dans Informations et tracabilite.

- 2026-07-29 : Le libelle Intention des Reglements est a nouveau traduit correctement, et l enonce reprend la typographie generique de l interface.

## 2026-07-28

- 2026-07-28 : L editeur de templates de holons est maintenant global depuis la racine: il affiche toutes les declinaisons et heritages sans choix de contexte, la navigation ne recharge plus les parametres, et ses deux colonnes defilent independamment.

- 2026-07-28 : L editeur de templates de holons utilise maintenant toute la surface du panneau et permet d ajuster la largeur de ses deux colonnes avec un separateur vertical. Les barres de defilement fines sont maintenant appliquees dans toute l interface OMO.

- 2026-07-28 : Les apercus d icone et de banniere de l editeur de templates suivent maintenant le modele selectionne et rechargent correctement les illustrations enregistrees.

- 2026-07-28 : L icone effective d un holon est maintenant affichee devant son nom dans le panneau de contexte lorsqu elle est definie, dans un cadre blanc de 38 pixels avec une bordure de 2 pixels qui reste lisible sur les themes sombres; le fil d ariane precede maintenant le type de holon et son titre.

- 2026-07-28 : Les personnes en charge affichees dans le panneau de contexte sont maintenant mises en evidence par un contour blanc et un halo sombre discret.

- 2026-07-28 : L editeur de template ouvert depuis le panneau de contexte utilise maintenant toute la largeur disponible en mode compact.

- 2026-07-28 : Les verrous d icone et de banniere d un template restent des regles pour ses instances sans bloquer l edition des illustrations du template lui-meme.

- 2026-07-28 : Le seed Docker a ete regenere depuis la base locale actuelle apres reinitialisation. Il contient les donnees courantes et les 137 migrations enregistrees dans `sql_migration`, avec le nom actuel de la migration d heritage des admins.

- 2026-07-28 : Les applications actives d une organisation creee depuis un import OMO1 suivent maintenant les sections choisies: Structure reste active, puis Team, Documents, Projets, Checklist, Indicateurs et Calendrier sont actives seulement lorsque leurs donnees sont importees. Quand toutes les sections importables sont reprises, toutes les applications sont activees.

- 2026-07-28 : L import d une organisation OMO1 peut maintenant etre cale sur un modele d organisation: chaque template structurel importe peut etre associe manuellement a son equivalent du modele, y compris lorsqu il est defini plus bas dans la holarchie. Les roles associes reprennent alors ses droits et sa definition, tout en conservant leur nom importe lorsque le nom du template cible n est pas verrouille; les proprietes suivent l ordre et le format du template cible, y compris dans la leftbar, et les alias RDE et Raison d etre sont reconnus comme une meme propriete. Les templates non associes restent importes tels quels.

- 2026-07-28 : Dans l editeur de templates de holons, l entete des droits et les onglets Membres et Admins restent visibles en haut de la zone de defilement de la liste des permissions.

- 2026-07-28 : Les droits sont maintenant classes par themes dans les editeurs de templates et de holons. Les titres de groupes restent visibles pendant le defilement de chaque liste.

- 2026-07-28 : Les bornes minimum et maximum d admins des templates peuvent maintenant rester vides pour heriter de leur ancetre. Un verrou pose sur une borne est applique a toute la descendance.

- 2026-07-28 : Les checkbox et boutons radio des champs de l editeur de templates ne recoivent plus le style reserve aux champs texte, afin de conserver une taille normale.

## 2026-07-27

- 2026-07-27 : Correction du chargement des traductions du panneau Lexique afin de respecter la signature du chargeur de bundles OMO.

- 2026-07-27 : Un lexique propre a chaque organisation permet maintenant de personnaliser les termes Tension et Admin. Il est editable depuis une nouvelle carte des parametres; le menu de profil conserve le libelle fixe Admin d organisation.

- 2026-07-27 : La popup d ajout d une personne a un holon permet maintenant de la definir comme admin. Le droit est applique immediatement pour un membre actif ou memorise dans l invitation jusqu a sa validation.

- 2026-07-27 : Les permissions des holons peuvent maintenant etre definies separement pour les membres et les admins. Un membre admin cumule les droits generaux et les droits admin de son contexte, tandis qu un membre normal ne recoit que les droits generaux.

- 2026-07-27 : Les templates de holons peuvent maintenant definir un nombre minimum et maximum d admins, chacun verrouillable ou redefinissable par une instance. Le minimum est requis avant l ajout d un membre normal; le dernier admin peut toutefois etre retire lorsque le role devient vide.

- 2026-07-27 : Les admins directs du holon courant sont maintenant places en tete de sa liste de membres et leur vignette est mise en evidence, sans confondre les admins d un role enfant ou de l organisation.

- 2026-07-27 : Un template de role peut maintenant etre marque Admin parent: les admins de ses instances, y compris les roles templates specialises, deviennent aussi admins du cercle parent, pour les droits et la liste de membres.

- 2026-07-27 : Le terme Admin du lexique est maintenant repris dans la liste des membres et les ecrans de configuration des holons.

- 2026-07-27 : TEAM reprend aussi ce terme dans les badges, les actions et les confirmations lies au statut de membre admin.

- 2026-07-27 : L editeur de holon permet maintenant d ajouter, modifier et retirer des proprietes locales, avec nom, format, type de liste et valeur. Ces actions utilisent les droits de proprietes de holon et restent distinctes des proprietes heritees du template.

- 2026-07-27 : La fenetre Inserer un lien de Summernote adopte maintenant le theme sombre, y compris ses champs et ses actions espacees du bord, afin de conserver un contraste lisible.

- 2026-07-27 : Les droits distinguent maintenant les proprietes definies par un template de celles ajoutees directement sur un holon: ajout, modification et retrait disposent chacun de leur droit contextuel.

- 2026-07-27 : Une nouvelle page publique `index2.php` presente Open My Organization 2 sous l angle de la maturite organisationnelle. Elle detaille les principes, fonctionnalites, usages, possibilites de contribution et parcours de demonstration dans une mise en page responsive et accessible.

- 2026-07-27 : Les proprietes de type liste peuvent maintenant utiliser le type Autorite. Depuis la fiche d un holon, ce champ cree exclusivement de nouvelles autorites, rattachees au holon et a une autorite parente existante; le holon Organisation peut aussi creer les autorites racines sans parent. Le detail du holon les affiche ensuite sous forme de liste.

- 2026-07-27 : Les autorites affichees dans le detail d un holon indiquent maintenant leur nombre de delegations directes. Un clic sur leur nom affiche uniquement cette premiere liste d autorites deleguees.

- 2026-07-27 : La liste deroulee des delegations d autorite indique aussi le holon responsable de chaque autorite deleguee.

- 2026-07-27 : Le formulaire Nouvelle regle permet maintenant de rattacher la regle a une autorite directement confiee au holon courant, ou de la conserver locale a ce holon.

- 2026-07-27 : Les autorites disposent maintenant d une description facultative, renseignee a leur creation. Leur detail affiche l autorite dont elles heritent, leur description et leurs delegations directes.

- 2026-07-27 : L historique des proprietes remplace maintenant les identifiants bruts des projets et autorites par leurs libelles, et produit des apercus lisibles pour les listes et contenus HTML.

- 2026-07-27 : Dans les editeurs de proprietes, une autorite existante peut maintenant etre ouverte par un clic sur son nom, modifiee puis enregistree. La croix la supprime au prochain enregistrement; les delegations et regles restent rattachees a son parent lorsque cela est possible. Les modifications et suppressions disposent d entrees d historique explicites.

- 2026-07-27 : L editeur de holon utilise maintenant les notifications centralisees de l application pour signaler ses erreurs d enregistrement, avec son message local uniquement comme solution de repli hors de l interface OMO.

- 2026-07-27 : Les evenements d historique lies aux autorites sont maintenant rattaches explicitement au holon responsable, afin qu ils apparaissent dans l historique de sa fiche.

- 2026-07-27 : Les horodatages de l historique sont enregistres explicitement en UTC puis affiches dans le fuseau horaire detecte dans le navigateur de chaque utilisateur.

- 2026-07-27 : La suppression d une autorite dans les editeurs reste desormais visible avant enregistrement : la ligne est grisee et barree, et la meme croix permet d annuler cette suppression.

- 2026-07-27 : Les details des historiques de listes conservent maintenant les libelles des projets, holons et autorites au moment de la modification, au lieu d afficher leurs identifiants techniques.

- 2026-07-27 : Le detail d une modification d autorite affiche maintenant explicitement les anciennes et nouvelles valeurs du libelle, de la description et de l autorite parente.

- 2026-07-27 : Le choix d une autorite parente est maintenant limite aux autorites directement confiees au holon parent, avec une liste reduite a leurs seuls libelles.

- 2026-07-27 : La suppression d une autorite demande maintenant explicitement le devenir de l autorite, de ses sous-autorites et des regles attachees. Les elements conserves remontent au holon parent et a l autorite survivante la plus proche; les regles ainsi deplacees sont immediatement a revoir et expirent au plus tard deux mois plus tard.

- 2026-07-27 : Les choix de suppression affichent entre parentheses le nombre de sous-autorites et de regles effectivement concernees, recalcule selon les options selectionnees; les blocs sans element concerne ne sont pas affiches.

- 2026-07-27 : Lors du retrait d une autorite, la remontee au holon parent est maintenant le choix par defaut afin de privilegier la conservation des delegations.

- 2026-07-27 : La remontee d une autorite deplace aussi sa reference de la propriete Autorite vers le holon parent, afin que son affichage et son rattachement de donnees restent coherents.

- 2026-07-27 : La creation d une autorite commence maintenant par le choix de son parent et distingue delegation partielle et complete. Une delegation complete transmet toute la branche; une coquille en italique conserve le chemin lorsque le deplacement direct creerait un saut dans l arbre.

- 2026-07-27 : Les autorites et sous-autorites transmises par delegation complete restent toutes referencees dans la propriete du holon receveur apres l enregistrement du formulaire.

- 2026-07-27 : Lorsqu une delegation complete cree une coquille, ses regles sont transferees vers l autorite active. La coquille apparait en italique avec le statut deleguee, sans compteur de delegation.

- 2026-07-27 : Dans le detail d un holon, une branche d autorites detenue par ce meme holon est compacte en une seule autorite racine. Un clic affiche ensuite la hierarchie interne apres la description et avant les delegations vers d autres holons.

- 2026-07-27 : La liste du reglement affiche maintenant le holon, l autorite eventuelle, ainsi que les dates et personnes de creation et de derniere modification des regles. Ces personnes sont desormais enregistrees directement sur chaque nouvelle regle et modification.

- 2026-07-27 : Les cartes du reglement mettent maintenant le contenu normatif de la regle au premier plan, puis son intention. Les informations de suivi et de tracabilite sont repliees dans un volet discret.

- 2026-07-27 : Le Reglement propose maintenant le meme filtre compact de perimetre que les Projets : une barre pleine largeur sous le titre reunit la capsule de vue active, une recherche rapide et le menu Local, Enfants directs ou Descendants, avec les actions Appliquer et Enregistrer cette vue. Il affiche les regles effectivement applicables a au moins un holon du perimetre choisi.

- 2026-07-27 : Le Reglement propose maintenant aussi les capsules Ordre et Regroupement, memorisables avec le perimetre. Les regles peuvent etre ordonnees alphabetiquement, par creation ou par modification, puis presentees dans l arbre des holons ou des autorites avec des titres numerotes et sticky.

- 2026-07-27 : Les groupes imbriques du Reglement sont maintenant sans bordure. Le decalage de leurs titres sticky est calcule dans le navigateur selon la hauteur reelle de chaque titre parent, y compris lorsqu un libelle revient sur plusieurs lignes, et prime correctement sur le positionnement generique des listes.

- 2026-07-27 : Le menu des options d affichage du Reglement reste maintenant au-dessus des titres de rubrique sticky lorsqu il est ouvert.

- 2026-07-27 : Le regroupement du Reglement par autorite ignore maintenant les coquilles des delegations completes. Les autorites actives sont raccordees visuellement a leur premier ancetre actif, sans niveau de titre artificiel.

- 2026-07-27 : L editeur d autorites de l Organisation propose maintenant Sans racine. Ce choix affiche directement les champs de libelle et description pour creer ou modifier une autorite racine, meme lorsqu aucune autorite parente n existe encore.

- 2026-07-27 : La suppression d une autorite issue d une delegation complete annule maintenant cette delegation : la coquille source est reactivee et recueille les sous-autorites ou regles conservees, au lieu de rester inactive.

- 2026-07-27 : Lors de la suppression d un holon, ses autorites sont maintenant rattachees a son holon parent avec leurs branches et leurs references de proprietes. Les regles locales sont elles aussi conservees sur le parent; une delegation complete est annulee en reactivant sa coquille source.

- 2026-07-27 : L application Projets regroupe maintenant ses filtres de contexte, attribution, ordre et representation dans un champ compact : les choix actifs apparaissent en capsules et ouvrent un panneau commun vertical. Appliquer modifie la vue courante sans la memoriser, tandis que Enregistrer cette vue en fait la vue de base du holon pour la prochaine ouverture. Le champ propose aussi une recherche rapide locale qui masque correctement les projets sans correspondance.

- 2026-07-27 : L application Projets propose une premiere vue Gantt. Elle affiche les projets du perimetre sous forme d arbre, avec les sous-projets immediatement apres leur parent. Chaque borne de planification absente peut heriter de celle du parent ; les projets sans date effective restent visibles sans barre.

- 2026-07-27 : La vue Gantt garde maintenant les libelles de projets sur un fond opaque pendant le defilement. Le libelle compact de date reste dans sa barre, se fixe a cote de la colonne projet tant que la barre le permet, puis repart avec sa date de fin. La vue se positionne aussi automatiquement autour de la date du jour a l ouverture.

- 2026-07-27 : Les plages de dates du Gantt utilisent maintenant un format compact qui ne repete pas inutilement le mois ou l annee. Leur libelle reste limite a la largeur reelle de la barre et se termine par des points de suspension quand l espace manque.

- 2026-07-27 : L echelle du Gantt conserve maintenant au minimum 16 pixels par jour. Une barre d une seule journee occupe ainsi exactement la largeur d un jour, sans largeur minimale arbitraire.

- 2026-07-27 : Dans le Gantt, un clic sur la zone vide d une ligne recentre sa barre lorsqu elle est hors ecran. Les clics sur la barre datee ou sur la cellule gauche continuent d ouvrir le detail du projet.

- 2026-07-27 : Le Gantt met maintenant en evidence en rouge la cellule gauche des projets non termines dont la date de fin effective, propre ou heritee, est deja passee.

- 2026-07-27 : Dans la vue en liste triee par planification, les projets termines ne sont plus classes en retard lorsque leur date de fin est passee. Ils sont regroupes dans une section Termines placee tout en bas.

- 2026-07-27 : Le bouton Appliquer des filtres Projets conserve maintenant une vue temporaire prioritaire pendant toute la session de l onglet, y compris lors de la navigation. Enregistrer cette vue reste le seul moyen de remplacer la vue durable du holon et efface alors la variante temporaire.

### Stabilite Generale

- 2026-07-27 : Les documents associes depuis le detail d un projet utilisent maintenant la navigation hash de l application.

- 2026-07-27 : Les documents associes d un projet sont maintenant charges uniquement a l ouverture de leur onglet.

- 2026-07-27 : L onglet Documents affiche un cadre d etat vide avec une action Ajouter un fichier lorsqu aucun document n est associe.

- 2026-07-27 : Le menu contextuel des cartes Projet reste maintenant au-dessus des cartes voisines lorsqu il est ouvert.

- 2026-07-27 : Les taches du detail Projet peuvent maintenant etre archivees ou supprimees depuis leur selecteur de statut, avec confirmation avant suppression.

- 2026-07-27 : L archivage ou la suppression d une tache retire maintenant directement sa ligne du detail Projet, sans recharger le drawer.

- 2026-07-27 : Les taches sans holon propre heritent maintenant des droits de gestion de leur projet parent pour le statut, l archivage et la suppression.

- 2026-07-27 : Le detail d un projet affiche maintenant un lien texte vers ses sous-projets archives, avec leur nombre et une popup chargee a la demande.

- 2026-07-27 : Le lien des archives est maintenant presente dans une capsule grise avec le nombre dans un rond blanc.

## 2026-07-26

2026-07-26 : La recherche globale peut maintenant inclure les applications Projets et Indicateurs lorsqu elles sont actives. Leurs resultats respectent la periode et la visibilite du contexte, affichent un extrait contenant le terme trouve, puis ouvrent directement le detail correspondant par navigation hash. La frequence des indicateurs est traduite dans la langue de l interface.

- 2026-07-26 : Le menu Parametres propose maintenant un export JSON complet de l organisation, avec selection des modules, conservation de la structure et compatibilite avec l import OMO 2.

- 2026-07-26 : L import d organisation restaure maintenant les liens des proprietes de type liste de projets vers les projets et sous-projets importes.

- 2026-07-26 : Les proprietes `Strategie` de type HTML et liste conservent maintenant leur format composite lors de l import, au lieu d etre forcees en HTML simple.

- 2026-07-26 : L import d organisation repare maintenant les bases ou la migration des invitations etait enregistree sans avoir ajoute la colonne `request_origin`; les erreurs et avertissements de la popup passent aussi par les notifications centralisees.

- 2026-07-26 : L import d organisation declenche maintenant la maintenance cron simulee afin d activer immediatement les projets dus des checklistes importees.

- 2026-07-26 : Le seed Docker a ete regenere depuis la base MariaDB actuelle du conteneur. Il contient maintenant l etat courant des donnees ainsi que les 129 migrations enregistrees comme appliquees, pour permettre une restauration fidele apres recreation du volume.

- 2026-07-26 : Les FAQ peuvent maintenant etre liees de facon optionnelle a une application OMO. Le choix est regroupe dans le bloc Attachement et reserve aux administrateurs FAQ, comme le rattachement a un parcours; la base stocke ce lien, et les FAQ ainsi rattachees sont masquees quand l application correspondante n est pas activee dans l organisation courante.

- 2026-07-26 : La migration des FAQ repare aussi les bases dont `IDparcours` avait ete enregistree sans etre creee. Le seed Docker contient desormais ce schema et son historique de migration coherents.

## 2026-07-25

- 2026-07-25 : Les libellés français des indicateurs utilisent maintenant les apostrophes et accents manquants dans les actions, formulaires, messages d erreur et états vides.

- 2026-07-25 : Le module Projets utilise maintenant son bundle de traduction pour les vues, les formulaires, les reponses JSON et les libelles d accessibilite; ses textes francais ont aussi ete corriges avec les accents et la ponctuation attendus.

- 2026-07-25 : Un systeme generique de notifications est maintenant utilise par OMO et ses drawers : les sauvegardes des parametres et plusieurs erreurs d action remontent en rouge ou en vert, restent affichees 10 secondes, se mettent en pause au survol, s empilent et peuvent etre fermees individuellement.

- 2026-07-25 : Dans la creation d un indicateur, le choix de la frequence remplit maintenant immediatement le selecteur du moment attendu, par exemple les jours du mois pour une frequence mensuelle.

- 2026-07-25 : Le logo de l organisation systeme #1 utilise maintenant l image PNG versionnee dans `/img`, avec une migration SQL reproductible.

- 2026-07-25 : La banniere de l organisation systeme #1 utilise maintenant l image PNG versionnee dans `/img`, redimensionnee a 1024 pixels de large.

- 2026-07-25 : Le contour du holon actuellement selectionne dans la mini-navigation de la structure est maintenant limite a 2 pixels.

- 2026-07-25 : La banniere de l organisation exemple #2 utilise maintenant l image PNG fournie, versionnee dans `/img` et redimensionnee a 1024 pixels de large.

- 2026-07-25 : Le logo de l organisation exemple #2 utilise maintenant l image PNG fournie, versionnee dans `/img`.

- 2026-07-25 : Une première maquette de statistiques globales est disponible dans le fichier racine `stats.php`, volontairement non référencé depuis l application.

- 2026-07-25 : Les dates de connexion sont maintenant séparées : la date globale est actualisée à la création ou à la restauration d une session, tandis que la date du rattachement est actualisée à l ouverture effective d une organisation.

- 2026-07-25 : La page racine `stats.php` affiche maintenant aussi le total des holons, les holons modifiés récemment et un graphique double des créations et modifications de holons.

## 2026-07-24

- 2026-07-24 : La mise a jour automatique du site detaille maintenant les fichiers modifies localement, signale ceux egalement modifies par le patch distant et permet a l admin de lancer explicitement une synchronisation forcee. Cette action remplace les modifications locales suivies par Git, tandis que les fichiers non suivis sont conserves.

- 2026-07-24 : Les controles de validite et de revision des rules declarent maintenant explicitement leur date nullable, ce qui elimine leurs avertissements de depreciation sous PHP 8.5.

- 2026-07-24 : Le compte administrateur de demonstration de la base Docker utilise maintenant le mot de passe `1234`. L assistant d installation serveur continue de definir le mot de passe choisi lors de sa configuration.

- 2026-07-24 : Le seed de base de donnees a ete regenere depuis la base locale de demonstration. Les reinitialisations Docker et les premieres installations serveur importent le meme snapshot complet, avec les nouvelles donnees de demo.

- 2026-07-24 : Le seed Docker embarque maintenant aussi l historique `sql_migration` correspondant a son schema. Une nouvelle installation ne tente donc plus de rejouer des migrations deja presentes dans le snapshot.

- 2026-07-24 : L organisation systeme #1 est maintenant protegee contre toute suppression. Ses administrateurs ne peuvent pas non plus la quitter; sa carte OMO remplace ces actions par une information sur son usage pour les messages et les tutoriels de base.

- 2026-07-24 : Les modeles de holons visibles et uniques comptent maintenant comme leur propre instance dans leur cercle. Ils ne peuvent donc plus etre proposes une seconde fois, et les controles de suppression obligatoire reconnaissent aussi cette instance originale. Le selecteur de creation affiche uniquement le nom du modele, avec le nom du holon parent entre parentheses seulement lorsque plusieurs modeles portent le meme nom.

- 2026-07-24 : La page d accueil presente maintenant la video Vimeo du projet juste sous le lien de decouverte de la nouvelle version.

- 2026-07-24 : Les cartes Kanban et les lignes de la vue Liste des projets affichent maintenant leur pastille P1 a P5 juste a cote de la taille S a XXL. Ces pastilles reutilisent le code couleur de priorite deja present dans les sous-projets et les vues Structure.

- 2026-07-24 : Le curseur de priorite suit maintenant l ordre operationnel 0, P5, P4, P3, P2, P1. La priorite est affichee uniformement sous la forme P1 a P5, sans notation sur cinq.

- 2026-07-24 : L ancienne notion d importance est renommee Importance strategique dans les projets, leurs reglages et les elements de checklist, afin de la distinguer clairement de la priorite.

- 2026-07-24 : Une importance strategique vide herite maintenant de la derniere valeur renseignee dans la chaine de projets. Si aucune valeur n est renseignee dans cette chaine, le score est 0. La valeur neutre configurable des projets racines a ete supprimee.

- 2026-07-24 : La penalite de profondeur holarchique est maintenant appliquee une seule fois au projet racine d une chaine. Les descendants conservent donc le score de leur parent lorsqu ils ont la meme importance strategique.

- 2026-07-24 : Le classement Planification separe maintenant les projets en retard uniquement lorsque leur fin est depassee, les projets en cours lorsque leur debut est atteint et leur fin encore ouverte, les echeances futures (demain, apres-demain, semaines suivantes) et les projets sans planification.

- 2026-07-24 : Le detail d un projet ne repete plus l entete du drawer. Lorsqu il appartient a une hierarchie, un fil d Ariane cliquable permet maintenant de remonter vers ses projets parents; les longues chaines sont compactees entre le premier et le dernier projet, puis peuvent etre depliees.

- 2026-07-24 : L option de tri Importance des projets utilise maintenant l importance calculee, de la plus elevee a la plus faible. Les tris Priorite, Planification et Holon conservent leur comportement propre.

- 2026-07-24 : Les projets disposent maintenant d une importance calculee, persistante et non editable. Le score normalise combine l importance declaree, la chaine de projets et la profondeur holarchique; une branche rattachee a un projet du holon racine reste exempte de penalite de profondeur. Toute modification d importance, de parent ou de holon recalcule seulement le projet concerne et ses descendants, tandis que les deplacements de holons et les reglages globaux recalculent les branches concernees. Les projets existants sont initialises une seule fois de facon idempotente a la premiere ouverture de l application apres la migration.

- 2026-07-24 : L application Projets possede maintenant son panneau Parametres, accessible dans les Parametres de l organisation pour les administrateurs. Il permet de regler le poids du parent et la penalite de profondeur; un vrai changement recalcule tous les projets de l organisation.

- 2026-07-24 : La mini-vue de structure sous le panneau de contexte peut maintenant etre repliee entierement. Son separateur reste accessible en bas et la rouvre directement a sa hauteur minimale apres le franchissement du seuil.

- 2026-07-24 : Les listes de projets associees aux proprietes affichent maintenant la pastille du statut propre a chaque projet. Seuls les projets ayant des enfants affichent une barre de repartition; cette barre charge et deploie recursivement chaque niveau de sous-projets a la demande.

- 2026-07-24 : Les checklists de processus inserees dans un point de PV remplacent le libelle Instances en cours par une indication en italique lorsqu aucune instance n est en cours.

- 2026-07-24 : Les groupes d indicateurs inseres dans un point de PV conservent maintenant leur rendu graphique et leur statut apres la sauvegarde du point.

- 2026-07-24 : Le type Normal a ete retire des points de PV. Les imports OMO1 et les anciennes donnees le convertissent maintenant en Consultation.

- 2026-07-24 : Le seed Docker integre maintenant le suivi et les verrous d edition des points de PV. La creation et la sauvegarde des points utilisent a nouveau les colonnes attendues par l editeur.

- 2026-07-24 : Le seed Docker inclut desormais les regles de visibilite des objets. La creation d un evenement avec document associe enregistre a nouveau les deux regles de visibilite du document.

- 2026-07-24 : L editeur de projet permet maintenant de choisir le cercle ou le role auquel le projet est confie, avec le selecteur circulaire partage et le holon courant preselectionne.

- 2026-07-24 : Le detail d un projet permet maintenant de creer directement un sous-projet avec son parent deja choisi, ou d attacher un projet sans parent via le selecteur circulaire de structure.

- 2026-07-24 : L editeur de projet affiche a nouveau directement le choix de taille S, M, L, XL ou XXL dans sa section Planification.

- 2026-07-24 : Les plafonds d indicateur se definissent maintenant par une valeur unique, sans dates ni points de trajectoire. Leur ligne couvre toute la periode effectivement affichee par le graphique; une trajectoire horizontale sur une periode reste disponible via le mode Objectif ou trajectoire.

- 2026-07-24 : Chaque indicateur peut definir une valeur basse facultative pour son echelle. Cette valeur est incluse dans les bornes du graphique et devient un repere discret lorsqu elle se trouve entre les mesures visibles.

- 2026-07-24 : Les groupes d indicateurs reprennent ces deux reglages : plafond unique sans dates et valeur basse facultative pour l echelle et son repere visuel.

- 2026-07-24 : Les echelles des indicateurs et de leurs groupes prennent leur point de depart sur la plus petite valeur visible, avec une graduation arrondie et lisible. Une valeur basse definie sert de borne inferieure, sauf lorsqu une mesure ou une reference est plus basse.

- 2026-07-24 : Les miniatures et les graphiques de detail etendent a nouveau leurs mesures sur toute la largeur utile lorsqu aucune trajectoire de reference ne fixe une periode explicite.

## 2026-07-23

- 2026-07-23 : L initialisation Docker applique maintenant les evolutions Document et Evenement dans le meme ordre que les migrations versionnees : les types et les colonnes d edition sont crees avant le workflow de PV, et les evenements avant leurs invitations. Une base locale vierge peut ainsi etre recreee depuis le seed sans erreur de colonne manquante ou de cle etrangere.

- 2026-07-23 : Le seed Docker est maintenant autonome : il contient le schema et les donnees de demonstration complets, y compris les evolutions Document, PV, indicateurs, projets, checklistes et reglements. Une nouvelle instance ne depend plus d un rejeu de migrations separe.

- 2026-07-23 : Chaque element de checklist, y compris dans un processus lance a la demande, peut maintenant definir son affichage anticipe et son delai de realisation. L instance cree un projet planifie a la date de reference, le rend visible a la date calculee et lui attribue sa date limite. Les elements recurrents conservent les memes valeurs dans leur planification existante.

- 2026-07-23 : L editeur des modeles de holons permet maintenant d effacer un modele existant depuis son formulaire. Le bouton rouge reprend l icone corbeille de l application, demande confirmation et supprime aussi les sous-modeles rattaches.

- 2026-07-23 : L application Reglement affiche les rules applicables au contexte courant et permet d en creer une locale avec son intention, son contenu, sa date de requestionnement et son echeance.

- 2026-07-23 : Les autorites et les rules disposent maintenant de leurs objets de donnees et de leur schema. Une autorite forme un arbre, est confiee a un holon et peut etre declinee vers des domaines plus precis; une rule porte un titre, une intention, un contenu HTML, une date de requestionnement, une date d echeance et une portee globale, descendante ou locale. Elle est rattachee soit a une autorite, soit directement a un holon. La suppression d une autorite rebranche ses enfants et ses rules sur son parent afin de ne perdre aucune rule.

## 2026-07-22

- 2026-07-22 : Le formulaire Projet a ete refait sans editeur generique : les membres proposes comme responsables sont limites aux personnes actives de l organisation, le projet parent se choisit avec la navigation circulaire partagee de la structure et une recherche, et la saisie regroupe clairement planification, niveaux d attention et options secondaires.

- 2026-07-22 : L import OMO 1 prend maintenant les proces-verbaux : chaque reunion exportee avec son historique devient un document PV lie a l evenement cree. Le titre du PV reprend la reunion et sa date; les mises en forme HTML des titres historiques sont conservees dans le contenu. Les entrees associees a une meme tension sont rassemblees dans un point unique portant le titre de la tension, avec les textes et actions lies dans son contenu. Les points d information OMO 1 restent identifies; les autres deviennent des points normaux.

- 2026-07-22 : Les points de PV issus d une tension reprennent maintenant l auteur de la tension OMO 1. Lorsque cette personne n est pas importee, le point reste sans auteur au lieu d etre attribue par erreur a la personne qui lance l import.

- 2026-07-22 : Les projets archives dans OMO 1 sont maintenant importes termines et inactifs dans OMO 2. Ils restent donc conserves dans les donnees, sans apparaitre dans les listes de projets actives.

- 2026-07-22 : Les checklistes OMO 1 sont maintenant exportees dans le format de containers OMO 2 et importees avec leurs projets modeles. Les checklistes a recurrence sont regroupees dans un container par role, avec une recurrence propre a chaque element; les checklistes sans declencheur temporel deviennent des checklistes individuelles a la demande. Leur historique de validation OMO 1 n est pas repris.

- 2026-07-22 : Une organisation creee par import OMO 1 reprend desormais la date de sa donnee historique la plus ancienne parmi les modules selectionnes. La recherche peut donc proposer toute la periode importee, au lieu d etre limitee a la date du jour de l import.

- 2026-07-22 : La propriete `Strategie` des structures OMO 1 est maintenant creee au format HTML. L import reconnait aussi ce champ dans les exports deja produits et assainit son contenu HTML avant enregistrement.

- 2026-07-22 : La carte `Importer une organisation` utilise maintenant son illustration dediee de chantier, dans le meme format que la carte de creation.

- 2026-07-22 : La popup d import d organisation est accessible depuis le repertoire, y compris lorsqu aucune organisation courante n est encore ouverte. Ses endpoints restent proteges par la connexion utilisateur.

- 2026-07-22 : L export OMO 1 vers OMO 2 exige maintenant que l utilisateur connecte soit membre de l organisation demandee.

- 2026-07-22 : Lors d un import OMO 1, les membres ajoutes recoivent maintenant une invitation par e-mail et restent inactifs dans la nouvelle organisation jusqu a leur acceptation. Leurs roles et les references vers les projets, documents et autres objets sont deja conserves, puis leurs roles sont actives avec l invitation.

- 2026-07-22 : Le refus d une invitation ou le retrait d un membre dissocie maintenant son vrai compte de l organisation concernee. Un compte historique local, inactif et non consultable conserve son nom pour les projets termines, valeurs d indicateur, evenements passes, documents archives, PV, tensions et historique; les responsabilites encore actives sont retirees.

- 2026-07-22 : Les nouveaux documents recoivent par defaut un droit d edition limite au role de leur contexte. Sans role cible, le droit reste reserve au proprietaire pour eviter une regle de role sans cible. L import OMO 1 enregistre aussi explicitement ce droit sur chaque document importe et reutilise les comptes existants par adresse e-mail, sans en creer un nouveau en cas d ambiguite.

- 2026-07-22 : Les documents OMO 1 lies a un projet ne recoivent plus de holon lors de l import. Leur lien `project_document` est conserve, ce qui les reserve au projet au lieu de les afficher aussi dans le contexte de structure.

- 2026-07-22 : L import des indicateurs OMO 1 reprend maintenant leur recurrence exploitable : quotidien, hebdomadaire, mensuel, trimestriel, semestriel ou annuel. Quand OMO 1 definissait un declencheur, le jour attendu est aussi conserve; sinon OMO2 conserve la cadence relative a la derniere mesure, comme OMO 1.

- 2026-07-22 : Les fichiers joints issus d OMO 1 sont maintenant importes comme des telechargements sans fichier distant. Documents les signale par une carte et une capsule rouges `Fichier absent`, afin de reperer clairement les fichiers a transferer manuellement.

- 2026-07-22 : Les reunions OMO 1 sans titre reprennent maintenant un nom derive de leur type lors de l import, par exemple `Reunion operationnelle` ou `Reunion de gouvernance`. La portee `Enfants directs` traverse aussi les groupes purement visuels : leurs contenus sont donc traites comme des enfants directs du contexte qui les englobe.

- 2026-07-22 : La page d accueil OMO propose maintenant une carte `Importer une organisation`. Elle ouvre un assistant qui cree une nouvelle organisation depuis un export JSON OMO 1 et laisse choisir les membres, documents, projets, taches, indicateurs et calendrier a reprendre. La structure reste obligatoire; les taches OMO 1 sont converties en projets enfants. Les fichiers binaires historiques ne sont pas recopies automatiquement et sont signales dans les documents importes.

- 2026-07-22 : Les checklists Conteneur peuvent maintenant porter une recurrence sur chacun de leurs elements independants. Chaque echeance cree directement un projet simple affecte au role de l element, sans creer de projet parent de conteneur; les occurrences sont conservees pour empecher les doublons. Les frequences et les moments sont identiques a ceux des indicateurs et le traitement est integre a la maintenance OMO lors du retour au premier plan.

- 2026-07-22 : Les projets generes par ces occurrences ajoutent maintenant leur periode au titre (par exemple `Cloture comptable - 1er trimestre 2026` ou `Salaires - 25 juillet 2026`) afin de distinguer les echeances successives.

- 2026-07-22 : Les elements recurrents permettent maintenant d indiquer une anticipation d affichage et un delai de realisation. Le projet peut ainsi apparaitre avant sa date planifiee et recevoir automatiquement une date limite.

- 2026-07-22 : Les projets issus des elements de checklist, y compris dans les checklists lancees a la demande et les projets termines non archives, sont maintenant representes directement dans chaque bloc par des barres colorees selon leur statut. Leur infobulle indique les dates planifiee et limite; le nombre d occurrences de conteneur actives apparait aussi dans la liste principale.

- 2026-07-22 : Chaque barre d occurrence est limitee a 100 pixels et se reduit avec les autres barres lorsque l espace disponible manque.

- 2026-07-22 : Les couleurs des statuts de projet sont maintenant declarees comme variables partagees; les barres Checklist et les vues Projets utilisent la meme palette, avec le statut A verifier en violet.

- 2026-07-22 : Cliquer une barre d occurrence active ouvre maintenant le projet associe dans l application Projets via la navigation par hash.

- 2026-07-22 : Les infobulles des barres de projet indiquent maintenant aussi le libelle du statut, en plus des dates planifiee et limite.

- 2026-07-22 : Les projets en retard affichent maintenant une icone d alerte superposee au debut de leur barre, tout en conservant la couleur de leur statut.

- 2026-07-22 : Le detail d une checklist utilise maintenant une route hash `checklist-c<ID>`. Apres l ouverture d un projet lie, le bouton precedent du navigateur revient donc directement a la checklist ouverte.

- 2026-07-22 : Le sous-drawer Checklist reprend maintenant la largeur partagee des autres applications OMO, sans largeur locale qui pouvait depasser son panneau parent.

- 2026-07-22 : L activation manuelle d une checklist permet maintenant de nommer son instance. Le nom est pre-rempli avec celui du processus et devient le titre modifiable du projet racine cree.

- 2026-07-22 : Les PV proposent maintenant un bloc Checklist. Le selecteur contextuel permet de choisir les processus a suivre, puis le bloc affiche une barre de statuts pour leurs elements recurrents ou leurs instances ouvertes, avec un avertissement en cas de retard. Chaque instance est affichee par son nom, sa capsule et sa barre ponderee par la taille de ses elements, chargee automatiquement. Un clic revele la liste : une tache simple garde sa capsule, tandis qu un element compose de sous-projets affiche leur barre de statut partagee. Les checklists Conteneur offrent le meme depliage sur leur barre permanente d elements recurrents.

- 2026-07-22 : Le resume PV reconnait aussi les declencheurs Conteneur volontairement desactives : leurs elements recurrents ne sont donc plus confondus avec une checklist sans instance.

- 2026-07-22 : La revue PV d une checklist Conteneur affiche maintenant toutes les occurrences encore actives de chaque element recurrent, y compris les echeances en retard, et non plus seulement la plus recente.

- 2026-07-22 : Les lignes detaillees de revue Checklist dans un PV indiquent maintenant aussi le role ou contexte de chaque element et la personne responsable lorsqu elle est definie.

- 2026-07-22 : Les metadonnees role et responsable des lignes Checklist reprennent la presentation compacte des sous-projets, a cote du titre lorsque la largeur le permet.

- 2026-07-22 : L editeur du PV peut maintenant valider et archiver directement un projet de checklist depuis sa ligne de revue. Le projet et tous ses sous-projets actifs passent a Termine puis sont archives; la revue et le tableau Projects se rafraichissent, sans conserver les projets archives dans le detail ni refermer la liste alors deployee. Cette action reste absente pour les auteurs de points et les autres participants.

- 2026-07-22 : Lorsqu un projet de checklist passe a Termine, les dependances de son instance sont recalculees. Les etapes jusque-la bloquees sont alors activees des que leurs conditions et leur eventuel delai le permettent; la maintenance reguliere applique la meme regle aux projets termines depuis leur tableau.

- 2026-07-22 : Les blocs Checklist des PV ne conservent plus leur ancien libelle dynamique dans le contenu enregistre. Le contexte reste affiche une seule fois, et le libelle Instances ou Elements recurrents vient exclusivement de la revue chargee.

- 2026-07-22 : La sauvegarde d un point de PV retire maintenant toute la revue dynamique d un bloc Checklist, y compris son texte lorsqu il venait deja d etre aplati. Le bloc conserve uniquement sa reference et son contexte; les barres et instances sont toujours rechargees a l affichage.

- 2026-07-22 : Le bloc Instances en cours est masque pour les checklists Conteneur, dont le suivi passe entierement par les barres de leurs elements.

- 2026-07-22 : Les conteneurs ne proposent plus les options de parent, de visibilite, de dependance ou de delai des checklists de processus; leurs elements restent des taches simples pilotees uniquement par leur recurrence eventuelle.

- 2026-07-22 : Lorsque OMO revient au premier plan, retrouve le reseau ou restaure une page conservee par le navigateur, il relance maintenant sa maintenance legere sans recharger toute l application. Les projets de checklist arrives a echeance sont alors generes; une session expiree provoque un rechargement pour reprendre le parcours de connexion. Les vues Projets et Checklist se rafraichissent sans interrompre un sous-drawer ouvert.

## 2026-07-21

- 2026-07-21 : Les projets inseres dans les PV affichent maintenant une barre recursive dynamique de repartition des statuts de leurs sous-projets. Chaque barre peut etre deployee a son tour et charge seulement ses enfants directs; les lignes indiquent leur contexte et leur responsable. Le statut, la priorite et la taille du projet sont affiches dans des capsules dans l entete, avec un fond clair et un texte fonce derives de leur couleur, y compris pour les blocs deja inseres lors de leur reouverture. Le rendu lecture seule reserve aussi un retrait pour l icone projet. Dans Summernote, cette revue est integree temporairement a la carte projet sans etre enregistree dans le contenu du PV; en lecture seule, le controle Sous-projets est masque pour garder la carte compacte. Le rendu reste a jour dans le lecteur et dans l export PDF. Les titres des sous-projets ouvrent leur detail par la navigation interne, en repliant la reunion sans recharger la page.

- 2026-07-21 : Les checklists disponibles a la demande peuvent maintenant etre activees avec une date de reference. Chaque activation cree une instance et son projet racine, planifie les etapes autour de cette date y compris avant celle-ci avec des delais negatifs, cree les projets deja exigibles et conserve les suivants en attente jusqu a leur echeance. Les instances ouvertes apparaissent dans le detail et leur nombre dans la liste principale; une instance est terminee lorsque son projet racine passe au statut Termine.

- 2026-07-21 : Les checklists proposent maintenant un troisieme mode de declenchement, Conteneur. Ce mode regroupe des elements sans pouvoir lancer la checklist elle-meme et efface toute planification residuelle lors de son enregistrement.

- 2026-07-21 : Les etapes d une checklist sont maintenant presentees selon leur ordre probable d apparition : elements immediats, delais croissants et dependances placees apres les elements requis. Le delai d une chaine de dependances est cumule pour conserver un deroulement coherent, tandis que l ordre de creation ne sert plus que de departage.

- 2026-07-21 : Les boutons d enregistrement des formulaires Checklist et des editeurs generiques sont maintenant grises pendant la sauvegarde afin d eviter les doubles creations. Le verrou couvre aussi les actions placees dans l entete d un drawer et se libere apres une erreur pour permettre de reessayer; le partage de documents a ete aligne sur cette mecanique.

- 2026-07-21 : L application Checklist propose un premier flux complet : liste par contexte, enfants directs ou descendants, creation progressive des informations generales puis ajout et edition des etapes une par une depuis la vue de detail. Les projets-modeles gardent leur hierarchie, leur affectation par holon, leurs delais, dependances et recurrence. Le module utilise le nom `checklist` de bout en bout et reste accessible directement avec la route `#checklist`.

- 2026-07-21 : Les projets distinguent maintenant les projets operationnels des modeles de checklist, qui restent hors des vues Projet ordinaires et conservent leur affectation par holon.

- 2026-07-21 : Les indicateurs et les futurs declencheurs de checklist utilisent desormais le meme contrat de recurrence pour les frequences et les moments attendus.

- 2026-07-21 : Les selecteurs de portee des apps utilisent maintenant Local, Enfants directs et Descendants. Enfants directs inclut le contexte courant et ses enfants immediats. La portee Global a ete retiree; depuis la racine de l organisation, Descendants couvre toute la structure.

- 2026-07-21 : Les apps Calendrier et Documents reconnaissent maintenant le holon racine comme contexte courant lorsque l organisation est ouverte sans `cid`, ce qui affiche aussi Enfants directs et Descendants.

- 2026-07-21 : Les proprietes de type liste peuvent maintenant referencer des projets. Les editeurs de definitions, de templates et de holons proposent les projets actifs de l organisation, stockent leurs identifiants et affichent ensuite leurs titres dans les details et la vue Structure.

- 2026-07-21 : Les listes de projets presentent d abord les projets les plus importants, puis les priorites les plus urgentes (P1 avant P5).

- 2026-07-21 : Les projets affiches dans les proprietes de holon montrent maintenant leur priorite dans une pastille et une barre recursive de repartition des statuts de leurs sous-projets.

- 2026-07-21 : Le titre d un projet reference dans les proprietes de holon ouvre maintenant son detail dans le panneau droit via la route hash Projets.

- 2026-07-21 : Les cartes de projets referencees dans les proprietes de holon peuvent maintenant etre deployees pour charger a la demande leurs sous-projets directs.

- 2026-07-21 : Les proprietes proposent maintenant un texte avec detail HTML repliable, ainsi qu un format HTML avant et apres une liste.

- 2026-07-21 : Le format HTML et liste propose le meme choix de type d elements que les listes standard.

- 2026-07-21 : Les deux editeurs HTML du format composite utilisent maintenant le composant Summernote partage et conservent leurs valeurs a la sauvegarde.

- 2026-07-21 : La serialisation du format HTML et liste conserve maintenant toute sa structure JSON, y compris les deux blocs HTML et les elements de liste.

- 2026-07-21 : Les tableaux ne sont plus proposes dans le toolbar Summernote des proprietes HTML.

- 2026-07-21 : Le format HTML et liste n imbrique plus ses deux Summernotes et ses controles dans un label unique; les styles de libelle ne ciblent plus les elements internes de l editeur.

- 2026-07-21 : Tous les champs Summernote des editeurs de holons et de templates utilisent maintenant un conteneur de formulaire neutre au lieu d un label englobant.

- 2026-07-21 : L editeur de projet ne recharge plus la feuille des composants generiques dans son sous-drawer; les cartes Kanban utilisent maintenant les variables de generic-section sans changer d apparence a l ouverture du formulaire.

- 2026-07-21 : Les proprietes HTML et liste vides ne produisent plus de section vide dans le detail d un holon.

- 2026-07-21 : Les blocs HTML et les listes de projets des proprietes HTML et liste sont maintenant separes par un espacement regulier.

- 2026-07-21 : Les proprietes texte avec detail HTML sont maintenant affichees sans bordure, avec leur texte en gras et le controle de deplie place en bas a droite.

- 2026-07-21 : Le controle des proprietes texte avec detail HTML affiche maintenant le libelle Voir détail et utilise une fleche plus grande qui pivote de 90 degrés.

- 2026-07-21 : Un double-clic dans une colonne du Kanban Projets ouvre maintenant la creation d un projet avec le statut de la colonne deja selectionne.

- 2026-07-21 : Le formulaire de projet place maintenant l action principale avant Annuler et ne repete plus le titre ni le texte d introduction sous l entete.

- 2026-07-21 : Les droits contextuels CAN_CREATE_PROJECT et CAN_CREATE_INDICATOR sont maintenant disponibles et protegent la creation des projets et des indicateurs.

- 2026-07-21 : Le detail des projets propose maintenant un onglet Informations et un onglet Documents associes, avec ouverture des documents via leur route hash.

### Stabilite Generale

- 2026-07-21 : Le changement de statut d'une tache depuis sa fiche recharge le detail et les barres recursives concernees ; le kanban est actualise a la fermeture du drawer.

- 2026-07-21 : Les details, editions et creations de projets utilisent maintenant des routes hash distinctes (`projects-d`, `projects-e`, `projects-new`) pour permettre la navigation avec les boutons precedent et suivant.

- 2026-07-21 : Les changements de route entre detail et edition des projets reutilisent maintenant le drawer interne sans recharger le drawer principal, ce qui preserve le kanban et sa position de defilement.

- 2026-07-21 : Les barres d'avancement des sous-projets affichent maintenant leurs segments dans un ordre stable : pret, en cours, bloque, a verifier, termine, puis un jour peut-etre.

- 2026-07-21 : Le menu contextuel des cartes projet permet maintenant de deplacer un projet avec la carte graphique des holons, d'archiver son arborescence et de supprimer definitivement un projet avec ses sous-projets.

- 2026-07-21 : Le deplacement de projet reconnait correctement les holons rattaches a une organisation par leur ancetre structurel.

- 2026-07-21 : Les lignes de sous-projets indiquent maintenant le holon concerne avant le responsable.

- 2026-07-21 : Une tache sans sous-projet reste visible dans son contexte lorsque son projet parent est hors du perimetre kanban courant.

- 2026-07-21 : Le survol d'une carte projet met maintenant en evidence ses enfants directs visibles dans le kanban.

- 2026-07-21 : La creation rapide d un projet depuis un PV actualise immediatement le drawer Projects ouvert; lorsqu il est ferme, son contenu en cache est vide pour etre recharge a la prochaine ouverture.

- 2026-07-21 : Les blocs Projet inseres dans un PV sont maintenant reconnus par le sanitiseur serveur et conservent leur mise en page, leurs liens et leurs metadonnees apres sauvegarde.

- 2026-07-21 : Un lien direct vers le detail d un projet ouvre maintenant aussi son sous-drawer lorsque les preferences locales Projects remplacent la vue initiale.

- 2026-07-21 : L ouverture d un projet depuis un bloc lie dans un PV relit maintenant le hash apres le chargement du drawer principal, afin d ouvrir de facon fiable son sous-drawer de detail.

- 2026-07-21 : Depuis une reunion ouverte dans la fenetre courante, un lien Projet relance aussi explicitement son detail apres le repli du drawer de reunion.

- 2026-07-21 : La fermeture du detail Projet depuis une reunion ne tente plus de charger un projet sans identifiant lorsque le hash revient a la vue Projects.

- 2026-07-21 : Les indicateurs a completer utilisent maintenant un avertissement jaune pendant un delai de grace adapte a leur frequence. Le retard devient rouge uniquement apres ce delai et affiche alors son nombre de jours.

- 2026-07-21 : Les graphiques combines reprennent maintenant la severite de leurs indicateurs : jaune quand ils sont seulement a completer, rouge uniquement lorsqu au moins un indicateur est reellement en retard.

- 2026-07-21 : L editeur de FAQ nettoie maintenant ses instances Summernote avant chaque remplacement de popup ou de vue. La creation reste disponible lors des ouvertures successives, et le formulaire d edition initialise explicitement son editeur riche apres son chargement asynchrone.

## 2026-07-20

- 2026-07-20 : L application Projets propose maintenant une vue Liste, en plus du Kanban. Elle affiche tous les projets du contexte choisi, y compris les taches, et les regroupe par echeances relatives ou par priorites P1 a P5.

- 2026-07-20 : Le survol ou le focus d un projet dans la vue Liste met en evidence ses sous-projets directs visibles.

- 2026-07-20 : La sauvegarde d un projet actualise immediatement le Kanban ou la Liste en cours, tout en conservant leur position de defilement.

- 2026-07-20 : Le filtre Projets propose maintenant les enfants directs du holon courant, et la vue Liste peut regrouper les projets par holon dans les perimetres multi-holons.

- 2026-07-20 : Les choix de perimetre, de vue et de tri de l application Projets sont maintenant conserves localement pour chaque utilisateur de ce navigateur.

- 2026-07-20 : La restauration locale des choix de Projets masque l etat par defaut pendant le chargement afin d eviter un changement visuel tardif.

- 2026-07-20 : Les preferences de perimetre se replient temporairement sur Global depuis l organisation pour Descendants, et sur Local depuis un role sans enfant pour Enfants ou Descendants. Un cercle qui a des enfants conserve la preference enregistree.

- 2026-07-20 : Les tris par planification, priorite et holon restent aussi disponibles dans le Kanban et ordonnent les cartes au sein de chaque colonne.

- 2026-07-20 : Apres un changement de statut, le Kanban reapplique son tri tout en conservant son defilement horizontal.

- 2026-07-20 : Les actions Annuler et Enregistrer des formulaires projet sont maintenant placees dans l entete du sous-drawer, a cote de Fermer.

- 2026-07-20 : L editeur de PV peut maintenant inserer un bloc projet lie, avec son resume et un lien vers son detail. Le bouton et la carte compacte reprennent l icone Projets comme les autres inclusions; la carte affiche aussi priorite, taille, holon, responsable, statut et dates de planification.

- 2026-07-20 : Les actions Enregistrer et Supprimer d un point de PV sont maintenant placees a droite de la barre Summernote persistante, pour rester accessibles pendant l edition.

- 2026-07-20 : Les actions fixes de la barre Summernote des points de PV utilisent un format compact, pour ne pas augmenter inutilement la hauteur de la barre.

- 2026-07-20 : Le selecteur de projet d un point de PV propose maintenant deux onglets : choisir un projet existant ou en creer un rapidement puis l inserer directement.

- 2026-07-20 : La creation rapide de projet depuis un PV permet maintenant de choisir son holon sur la carte graphique et son responsable parmi les membres actifs de ce holon.

- 2026-07-20 : Le selecteur graphique de holon du selecteur de projet PV reste maintenant fixe a gauche, quel que soit l onglet choisi.

- 2026-07-20 : Le selecteur de holon du dialogue projet PV est aligne a gauche comme les autres selecteurs, et les actions de creation ou insertion restent visibles en bas du dialogue.

- 2026-07-20 : Le filtre de projets du dialogue PV inclut explicitement les projets locaux du role selectionne, y compris pendant l initialisation de sa portee.

- 2026-07-20 : Le selecteur de projets d un PV ne retire plus un projet selon la visibilite individuelle de son holon apres le chargement organisationnel, ce qui conserve les projets locaux de tous les roles accessibles dans le PV.

- 2026-07-20 : Les portees Local, Enfants, Descendants et Global de l app Projets utilisent maintenant la meme comparaison explicite apres chargement organisationnel, afin de rendre les projets locaux de chaque role de facon coherente.

- 2026-07-20 : La creation rapide de projet PV reconnait maintenant le holon organisationnel sans appeler de methode protegee, ce qui retablit la creation avec responsable.

- 2026-07-20 : Les cartes du Kanban affichent maintenant une barre coloree recursive indiquant l etat des feuilles de leur arborescence de sous-projets, avec une ponderation qui respecte la repartition de chaque niveau.

- 2026-07-20 : Les projets disposent maintenant d une taille S, M, L, XL ou XXL, utilisee comme coefficient de ponderation dans les barres de synthese. La taille M est appliquee par defaut.

- 2026-07-20 : Les projets existants peuvent maintenant etre modifies depuis le bouton d action de leur entete de detail, avec le meme formulaire que pour leur creation.

- 2026-07-20 : Le detail d un projet affiche maintenant sa barre recursive en pleine largeur, puis la liste de ses sous-projets avec leur propre barre de synthese.

- 2026-07-20 : Les feuilles rattachees a un projet dans le meme holon sont maintenant traitees comme des taches : elles restent visibles dans le detail du projet mais ne surchargent plus le Kanban. Elles redeviennent visibles si elles changent de contexte ou recoivent des sous-projets.

- 2026-07-20 : Les couleurs du Kanban sont maintenant plus douces mais plus lisibles, avec une barre verticale de statut sur chaque projet et des compteurs de colonnes colores selon leur etape.

- 2026-07-20 : La liste des sous-projets distingue maintenant visuellement les projets et les taches avec leurs icones respectives, en reutilisant l asset product de l application Projets.

- 2026-07-20 : Les sous-projets affichent maintenant leur responsable, leur statut et leur taille ; les taches peuvent changer de statut directement, et un clic ouvre le detail du sous-projet.

## 2026-07-19

- 2026-07-19 : Le modele initial des projets est maintenant disponible avec titre, description HTML simple, statut, dates planifiees, priorite, importance, hierarchie parent-enfant, responsable, equipe et references vers plusieurs documents de l organisation. Le mode de capture futur pour Telegram distingue aussi les documents multiples du journal unique.

- 2026-07-19 : L application Projets affiche maintenant les vrais projets dans un Kanban filtrable par contexte local, descendants ou organisation. Les changements de statut se font par glisser-deposer ou selecteur mobile, et le detail ainsi que la creation s ouvrent dans un sous-drawer.

- 2026-07-19 : Le Kanban Projets utilise maintenant toute la hauteur disponible, sans laisser de zone vide sous les colonnes.

## 2026-07-18

- 2026-07-18 : Le menu des groupes propose maintenant lui aussi un acces distinct au detail et a la modification.

- 2026-07-18 : Le menu des indicateurs distingue maintenant l ouverture du detail et l acces direct au formulaire de modification.

- 2026-07-18 : Le compteur d indicateurs des cartes de groupe laisse maintenant lui aussi la place au menu d actions.

- 2026-07-18 : La date de la derniere valeur est maintenant directement placee sous la valeur sur les cartes d indicateurs en retard.

- 2026-07-18 : Les cartes d indicateurs en retard indiquent maintenant le nombre de jours de retard sous leur derniere valeur, et leur compteur de valeurs laisse la place au menu d actions.

- 2026-07-18 : Les groupes en somme affichent maintenant leur derniere valeur agregee, sa date et son pourcentage par rapport a leur reference.

- 2026-07-18 : Les courbes de reference des indicateurs et des groupes utilisent maintenant le meme gris.

- 2026-07-18 : Les groupes peuvent maintenant recevoir une courbe de reference avec le meme editeur interactif que les indicateurs; les points sont stockes dans la table de references partagee.

- 2026-07-18 : La date de la derniere valeur occupe maintenant une ligne distincte dans la vue compacte des indicateurs, y compris face aux styles generiques des listes.

- 2026-07-18 : Les valeurs actuelles des indicateurs avec courbe de reference affichent maintenant leur rapport a la reference interpolee a la meme date, sous la forme valeur (pourcentage).

- 2026-07-18 : Les dates des points intermediaires de la courbe de reference sont calculees automatiquement selon leur position entre les deux extremites. Ces points peuvent aussi etre deplaces directement sur la ligne de la courbe.

- 2026-07-18 : Le deplacement et la saisie des positions des points de reference utilisent maintenant un pas de 0,2 %.

- 2026-07-18 : Le deplacement des points sur la ligne de reference ne reagit maintenant qu a un appui maintenu, avec des poignees plus faciles a attraper.

- 2026-07-18 : Les poignees de deplacement des points intermediaires reprennent maintenant le meme aspect que les points d extremite.

- 2026-07-18 : Les poignees de la courbe utilisent maintenant des elements neutres plutot que des boutons, afin d eviter les styles globaux des actions.

- 2026-07-18 : Le deplacement d une poignee de courbe continue maintenant a etre suivi meme lorsque le pointeur sort legerement du rail ou de la poignee.

- 2026-07-18 : Les poignees du rail sont maintenant correctement reliees aux lignes de formulaire correspondantes, afin que leur deplacement modifie bien le pourcentage et la date.

- 2026-07-18 : Les graphiques des indicateurs avec courbe de reference utilisent maintenant la duree de cette courbe dans les petits affichages. Dans le detail, le curseur s ouvre par defaut sur cette meme periode tout en laissant l historique accessible.

- 2026-07-18 : Les petits graphiques interpolent maintenant aussi la mesure au debut et a la fin de la periode de reference lorsque des valeurs existent de part et d autre.

- 2026-07-18 : Les petits graphiques des indicateurs sans reference sont maintenant limites aux douze dernieres periodes de leur frequence de mesure. Les vues grandes continuent d afficher tout l historique.

- 2026-07-18 : Les petits graphiques des groupes combines appliquent maintenant eux aussi cette fenetre de douze periodes, en retenant la duree necessaire la plus large lorsque les frequences different.

- 2026-07-18 : L ouverture du detail des indicateurs et groupes preselectionne maintenant elle aussi les douze dernieres periodes, tout en conservant la possibilite d afficher l historique complet.

- 2026-07-18 : Pour les indicateurs avec courbe de reference, la selection initiale du detail revient prioritairement aux dates de cette courbe ; les douze periodes restent la regle pour les autres.

- 2026-07-18 : Lorsqu une integration Patreon est configuree, les fonctions IA sont reservees aux contributeurs actifs avec une contribution courante strictement positive. Sans Patreon configure, elles restent ouvertes si OpenAI est disponible. Les super-admins conservent cet acces. Le bot Telegram informe les personnes non contributrices avant toute transcription audio.

- 2026-07-18 : Le bot Telegram accueille maintenant les utilisateurs avec /start, indique le compte relie et permet a /cancel de supprimer effectivement cette liaison.

- 2026-07-18 : EasyMEMO utilise maintenant le scroll de la page pour la liste des documents. Son entete defile d abord avec le contenu, puis reste colle avec un decalage negatif : le resume sort de l ecran, tandis que l icone, le titre, son compteur compact et les selecteurs d affichage restent accessibles en haut, y compris sur telephone.

- 2026-07-18 : La visualisation d un document EasyMEMO s ouvre dans un drawer fixe a la fenetre. Son contenu repart en haut a chaque ouverture et son entete conserve le bouton Fermer pendant le scroll.

- 2026-07-18 : EasyMEMO charge aussi les styles des indicateurs pour afficher correctement leurs graphiques dans les PV.

- 2026-07-18 : Les liens d acces directs EasyMEMO affichent maintenant le titre du document et permettent de faire defiler tout son contenu.

- 2026-07-18 : Les indicateurs inseres dans les points de PV affichent maintenant clairement leur statut A jour ou En retard. Dans l editeur Summernote, les personnes autorisees sur l indicateur et l editeur du PV peuvent aussi ajouter directement une valeur datee du moment, avec un controle serveur dedie au contexte de la reunion.

- 2026-07-18 : L affichage des indicateurs dans les points de PV est maintenant plus compact : le graphique est place a gauche dans une petite carte en degrade, avec bornes arrondies, nom et pastille de statut a cote, puis une saisie de valeur reduite sous la mesure actuelle avec un bouton +.

- 2026-07-18 : Les indicateurs de PV ont maintenant une saisie placee directement sous la valeur et une description affichee sur trois lignes maximum sous leur titre.

- 2026-07-18 : Le cadre general des indicateurs de PV est conserve comme celui des cartes Documents et Decisions, avec un second cadre reserve au graphique dans un format proche du 16:9.

- 2026-07-18 : La sauvegarde de l editeur normal des indicateurs fonctionne maintenant aussi lorsque ses boutons sont places dans l entete du drawer.

- 2026-07-18 : Le bloc indicateur des PV repartit maintenant le graphique, le texte et les valeurs en trois zones : graphique plafonne a 210 px, texte sur une ligne de titre et trois lignes de description, puis colonne de valeurs fixe.

- 2026-07-18 : L ordre des deux colonnes de droite est maintenant force : texte au centre et valeurs a droite.

- 2026-07-18 : Les reperes haut et bas du graphique sont maintenant alignes sur la zone utile de la courbe, avec la marge interne du SVG.

- 2026-07-18 : Les reperes du graphique suivent maintenant directement la zone compacte du SVG, centree dans le cadre 16:9, sans modifier les proportions de la courbe.

- 2026-07-18 : L echelle min/max des graphiques compacts est maintenant integree directement au SVG, avec les memes coordonnees que la courbe.

- 2026-07-18 : Les styles de l echelle integree sont conserves dans les graphiques exportes en PDF.

- 2026-07-18 : Les indicateurs en retard affichent maintenant le nombre de jours de retard ; les retards inferieurs ou egaux a 10 % de la periode restent en jaune avant de passer au rouge.

- 2026-07-18 : Les graphiques des indicateurs dans Stats affichent maintenant une echelle min/max simple et homogene dans les cartes comme dans la vue compacte.

- 2026-07-18 : Les libelles d echelle des cartes Stats disposent maintenant d une marge interne de 5 px a gauche.

- 2026-07-18 : La phrase descriptive sous le titre de la page Stats a ete retiree pour alleger l en-tete.

- 2026-07-18 : Les entetes de drawers avec selecteurs d affichage utilisent maintenant un espacement uniforme de 5 px entre le titre et la seconde ligne de controles.

- 2026-07-18 : La vue compacte de Stats reserve maintenant la place du menu d actions a droite sur toutes les lignes, y compris celles qui n ont pas de menu.

- 2026-07-18 : Les menus d actions des indicateurs et groupes Stats sont maintenant flottants et se repositionnent automatiquement pour eviter les recouvrements et les sorties de l ecran.

- 2026-07-18 : Les menus d actions des Documents, Decisions et Stats, y compris la liste Memo, partagent maintenant les memes primitives generiques de bouton, panneau et action.

- 2026-07-18 : Les panneaux de menus generiques respectent maintenant toujours l attribut hidden, meme lorsqu une page leur applique un affichage local.

- 2026-07-18 : Les menus generiques utilisent maintenant une typographie legerement plus compacte.

- 2026-07-18 : La vue compacte du Calendrier propose maintenant l edition directe des evenements dont l utilisateur est le createur.

- 2026-07-18 : Le menu compact du Calendrier propose aussi la suppression des evenements lorsque le droit CAN_DELETE_EVENT est accorde, avec confirmation et gestion des documents associes.

- 2026-07-18 : La vue compacte du Calendrier affiche maintenant les colonnes dans l ordre date, evenement, horaire puis contexte.

- 2026-07-18 : Le badge EV sans signification a ete retire de la vue compacte du Calendrier.

## 2026-07-17

- 2026-07-17 : Les droits sont maintenant autorises par defaut pour les membres d une organisation tant qu aucun holon ne les configure. Des qu un droit est attribue quelque part dans l organisation, il doit etre accorde explicitement selon l arbre des droits.

- 2026-07-17 : L affichage compact des indicateurs repete maintenant l entete de colonnes dans chaque bloc temporel ou alphabetique, tandis que le separateur de bloc reste colle aux bords et la liste conserve la marge interne de Documents.

- 2026-07-17 : La mini-navigation et les boutons conservent maintenant la couleur definie par l organisation, independamment de la couleur propre aux applications ouvertes, notamment Calendrier et Decisions. Les modules utilisent des variables d accent locales et ne redéfinissent plus `--color-primary`.

- 2026-07-17 : Les indicateurs des PV sont maintenant styles dans l export PDF avec une mise en page compatible Dompdf, incluant la courbe SVG, les points, la valeur et la date.

- 2026-07-17 : Les courbes SVG des indicateurs sont maintenant converties en images SVG embarquees pour l export PDF, car Dompdf gere ces SVG via les images mais pas de maniere fiable lorsqu ils sont directement integres dans le HTML.

- 2026-07-17 : L export PDF des PV utilise de nouveau une valeur CSS compatible avec Dompdf; les variables CSS du navigateur ne sont plus injectees dans la feuille de style PDF.

- 2026-07-17 : Les styles des indicateurs integres aux PV valides sont maintenant charges des l ouverture de l application, y compris en lecture seule; l affichage ne depend plus d un passage prealable par l editeur.

- 2026-07-17 : La suppression definitive d un document nettoie maintenant explicitement ses invitations et presences associees, en plus des points de PV deja supprimes par cascade.

- 2026-07-17 : La suppression d un evenement propose maintenant de supprimer aussi ses documents associes avec un choix Oui/Non; les documents sont traites dans la meme transaction et les PV orphelins peuvent ensuite etre supprimes depuis Documents.

- 2026-07-17 : Ajout du droit contextuel `CAN_DELETE_EVENT` pour separer la creation d evenements de leur suppression; le bouton et l endpoint de suppression verifient maintenant ce droit dans le contexte de l evenement.

- 2026-07-17 : Ajout d une suppression d evenement depuis son detail, avec confirmation, bouton poubelle dans l entete et controle d autorisation cote serveur.

2026-07-17 : Les details des indicateurs proposent maintenant un curseur a deux poignées pour limiter la periode visible. Le graphique est redessine localement avec ses dates et son echelle verticale recalculees selon la selection; le chargement du script necessaire au redessin est aussi correctement initialise dans le sous-drawer. Les cartes et mini-graphiques restent inchanges.

2026-07-17 : Lorsque la selection commence ou se termine entre deux mesures, les graphiques ajoutent maintenant une valeur interpolee sur la borne du slider afin de conserver la portion de courbe visible, meme en presence d un grand intervalle entre les mesures.

2026-07-17 : Les points des graphiques de detail affichent maintenant une infobulle native avec leur valeur et leur date de mesure exactes, y compris apres une selection temporelle et son redessin.

2026-07-17 : Cette infobulle est maintenant remplacee par une fenetre maison qui apparait immediatement au survol du point, se repositionne pour rester visible dans la fenetre et reprend le style des infobulles de Structure.

2026-07-17 : Les details des indicateurs et des groupes ne repetent plus leur grand panneau de titre dans le contenu. Le nom reste dans l entete du sous-drawer, dont le sous-titre indique maintenant la methode de suivi; le gain de hauteur rend le graphique et sa legende plus accessibles sur petit ecran.

2026-07-17 : Les graphiques des indicateurs utilisent maintenant une echelle verticale arrondie sur des pas lisibles (1, 2, 5 puis dizaines, centaines, etc.), avec des bornes alignees sur ces graduations.

## 2026-07-16

2026-07-16 : Les selecteurs Documents, Decisions, Evenements et Indicateurs des points de PV proposent maintenant une navigation holarchique graphique sur canvas et une portee locale, descendants ou globale. La liste se filtre selon le holon et la portee choisis, par defaut sur les descendants du contexte; un clic zoome la carte sur le holon choisi. La colonne de navigation conserve une hauteur stable, affiche le holon selectionne ou survole dans la carte, et la recherche rapide avec icone remplace les anciens libelles. Sur petit ecran, la navigation est masquee et la recherche globale reste disponible.

2026-07-16 : Le detail des evenements est maintenant organise en une carte de synthese (horaire, contexte, statut et lieu), puis en deux colonnes adaptees au sous-drawer : description, lieu et invites a gauche; document associe et informations rapides a droite. L entete du sous-drawer recoit directement le titre, le sous-titre et les actions du contenu charge. Il expose aussi une petite API JavaScript pour les prochains contenus qui devront les modifier ou y ajouter des boutons. Le bouton Fermer utilise le bouton generique et l action d enregistrement des formulaires de creation ou de modification est placee dans cet entete. Pendant une modification, Annuler revient au detail sans enregistrer et le bouton principal est simplement nomme Enregistrer.

2026-07-16 : Les sous-drawers Documents, Decisions et Indicateurs reposent maintenant sur le meme controleur partage. Il normalise le bouton de fermeture et expose dans chaque application une API pour definir titre, sous-titre et boutons d entete; un contenu charge peut aussi declarer ces informations et deplacer ses actions dans l entete.

2026-07-16 : Les actions principales sont aussi remontees dans les entetes lorsque le formulaire le permet : Modifier n apparait dans le detail d un document que pour une personne qui possede effectivement le droit d edition, et les formulaires Documents et Indicateurs placent Annuler et Enregistrer dans le sous-drawer tout en restant rattaches a leur formulaire.

2026-07-16 : Les boutons Fermer et Annuler du formulaire Documents utilisent maintenant la meme fermeture du sous-drawer : nettoyage du brouillon et du verrou, puis retour au detail du document sans enregistrer. L action Annuler est aussi captee directement par le conteneur, y compris apres son deplacement dans l entete.

2026-07-16 : Le detail d un groupe d indicateurs affiche maintenant le bouton Modifier le groupe dans son entete, lorsque les droits sur le contexte du groupe le permettent.

2026-07-16 : Le detail et l edition des Documents partagent maintenant un seul sous-drawer. Modifier remplace son contenu sans superposer un second panneau, Fermer ferme toujours ce panneau, et Annuler revient au detail du document sans enregistrer.

2026-07-16 : La creation et la modification des groupes d indicateurs utilisent maintenant le sous-drawer Indicateurs au lieu d une popup. La recherche, la selection multiple et le choix du mode restent disponibles, avec Annuler et Enregistrer dans l entete.

2026-07-16 : Les droits de visualisation et d edition des documents indiquent maintenant directement le nom du proprietaire lorsqu ils lui sont reserves.

2026-07-16 : Les liens vers des documents, decisions et evenements inclus dans les points de PV sont maintenant compacts. Ils conservent leur titre cliquable et un resume borne, les informations de participation ou de resultat pour une decision, et les horaires avec le lieu pour un evenement.

2026-07-16 : L ouverture directe d un document depuis un lien avec hash attend maintenant que son panneau soit pret avant de consommer la demande. Un chargement initial un peu plus lent n ouvre donc plus seulement le holon.

2026-07-16 : Le reordonnancement des points d ordre du jour conserve maintenant la nouvelle position d un point en cours d edition, sans ecraser son brouillon local.

2026-07-16 : Les points de PV peuvent maintenant integrer un indicateur ou un groupe visible, cumule ou superpose. Le bloc conserve un lien, le mini graphique de suivi, la derniere valeur ou le nombre de membres, sa date et un signalement de retard, y compris lorsqu il est affiche en lecture seule. Le renderer du viewer reconstruit aussi les attributs du bloc securise, afin qu ils ne soient pas perdus lors de l affichage. Un clic replit le volet de reunion et utilise la navigation hash interne vers Stats, sans rechargement de page.

2026-07-16 : Le statut `Vous etes editeur du PV.` respecte maintenant aussi l attribut `hidden` apres une passation. Il n apparait que pour la personne qui tient effectivement le PV.

2026-07-16 : La liste de presence des PV affiche maintenant seulement le nom ou username de chaque invite. Son adresse e-mail reste disponible au survol et devient le libelle visible uniquement lorsqu aucun autre nom n est connu.

2026-07-16 : Les cadres rectangulaires partages utilisent maintenant le token unique `--radius-md` defini dans les composants communs. Les anciennes valeurs fixes, ainsi que les anciens aliases `--radius-sm` et `--radius-lg`, ont ete migres ou retires dans les applications OMO, Memo, Circle et les ecrans partages; seuls les cercles, pastilles et formes volontairement asymetriques gardent leur rayon propre.

## 2026-07-15

2026-07-15 : L editeur de PV propose maintenant un bouton de resume automatique: le titre, la description, l evenement et les points sont transmis a l IA, puis le resultat remplace localement la description et reste a enregistrer.

2026-07-15 : Le resume automatique des PV respecte maintenant la configuration de l instance: Patreon limite l acces lorsqu il est configure, tandis qu une instance sans Patreon autorise l IA avec une cle OpenAI disponible.

2026-07-15 : Le resume automatique des PV produit maintenant un paragraphe unique mettant en avant les themes, sujets et resultats principaux, avec une formulation concise et attractive.

2026-07-15 : Le bouton de resume automatique est maintenant disponible uniquement pendant la phase de relecture.

2026-07-15 : La visibilite du bouton de resume se synchronise maintenant immediatement lorsque l etape du PV change, sans rechargement de l editeur.

2026-07-15 : Le helper OpenAI n appelle plus `curl_close`, desormais deprecie en PHP 8.5.

2026-07-15 : La recherche globale de la topbar et sa popup proposent maintenant une periode ajustable entre la creation de l organisation et aujourd hui. Dans la topbar, elle est placee sous les modules coches. Les champs date compacts encadrent un curseur aligne en bas, a deux poignees superposees au rail avec des reperes annuels discrets; ils restent synchronises avec le slider. Le filtre est applique cote serveur aux resultats de chaque module puis conserve pendant le traitement asynchrone et la restauration de la recherche.

2026-07-15 : La mise a jour du profil rafraichit maintenant le contexte `getOrg.php`, le drawer actif et le menu `Profil` des l enregistrement ou la fermeture du formulaire. Les drawers fermes sont vides afin de recharger leurs donnees a leur prochaine ouverture.

2026-07-15 : Les libelles visibles de compte utilisent maintenant uniformement `Nom d'utilisateur` pour designer le nom de connexion.

2026-07-15 : Le menu `Profil` avertit aussi avant la fermeture ou le changement d onglet lorsqu un formulaire contient des donnees non sauvegardees.

2026-07-15 : L application contextuelle Indicateurs dispose maintenant de ses fondations completes: affichages en cartes ou en liste compacte, portees contextuelle, descendante et globale, graphiques historiques, ouverture par navigation hash dans un sous-drawer et formulaire de creation ou de modification reutilisant `adminEdit`.

2026-07-15 : Les mesures et la reference sont volontairement separees. Une mesure reste un simple couple valeur/date, ajoutable rapidement et supprimable depuis l historique. La courbe de reference possede ses propres extremites datees et peut recevoir autant de points intermediaires positionnes en pourcentage que necessaire, sur le modele des stops d un degrade. Les plafonds restent horizontaux tandis que les objectifs peuvent suivre une trajectoire personnalisee.

2026-07-15 : Les indicateurs, leurs mesures et leurs points de reference reposent sur trois `dbObject` normalises et une migration ordonnee. Cette structure laisse la place aux futurs imports entre cercles, indicateurs composes et series issues automatiquement des donnees du logiciel sans les confondre avec les saisies manuelles actuelles.

2026-07-15 : Chaque indicateur simple peut maintenant definir un rythme de mesure attendu: jour, semaine, mois, trimestre, semestre ou annee. Le moment associe est adapte a la cadence (heure, jour, cycle de mois) et reste facultatif, afin de pouvoir plus tard estimer le respect du rythme a partir de l historique lorsqu aucune echeance precise n est fixee.

2026-07-15 : Les indicateurs dont la derniere valeur n est plus dans les temps sont maintenant signales par un degrade rouge et une courbe rouge. Le statut utilise l echeance configuree ou, a defaut de moment, la periode choisie depuis la derniere mesure. Les imports et groupes heritent automatiquement du statut depasse de leurs sources.

2026-07-15 : Les Indicateurs peuvent maintenant etre importes dans un autre contexte via le menu `...`, sans dupliquer leur historique ni leur source. La recherche rapide ne propose que les indicateurs visibles de l organisation. En portee descendante ou globale, une serie importee n apparait pas deux fois lorsque son contexte d origine est deja inclus.

2026-07-15 : Le meme menu permet de composer un groupe d indicateurs selectionnes. Un groupe peut afficher les courbes de chaque serie superposees ou additionner les valeurs mesurees a la meme date; il reste une composition de references et ne modifie jamais les donnees sources.

2026-07-15 : Le calcul des groupes en mode somme interpole maintenant lineairement chaque serie aux dates des autres mesures avant de les additionner. Une valeur intermediaire est donc correctement prise en compte au lieu de ne sommer que les points strictement synchrones; hors de la periode connue d une serie, sa contribution est simplement nulle.

2026-07-15 : Les groupes additionnes normalisent aussi leurs dates avant le calcul: heure pour une periode courte, jour pour plusieurs semaines ou mois, puis semaine pour les historiques longs. Une serie plus frequente conserve une precision adaptee a sa cadence mediane, tandis que plusieurs saisies dans le meme creneau n engendrent plus de points distincts.

2026-07-15 : Les imports et cumuls peuvent maintenant etre modifies depuis leur menu d actions: la source d un import peut etre remplacee, et un groupe peut etre renomme, changer de mode ou de sources. Ils peuvent aussi etre retires du contexte courant sans supprimer les indicateurs d origine.

2026-07-15 : La page des indicateurs propose maintenant un classement alphabetique ou par temporalite de mesure. Les resultats sont regroupes par separateur, comme les documents; un cumul reprend la frequence la plus rapprochee de ses indicateurs sources.

2026-07-15 : Les selecteurs de classement et de densite sont maintenant regroupes sur une seule ligne dans l entete des indicateurs.

2026-07-15 : Les fenetres de selection Summernote dans l editeur de PV passent maintenant au-dessus du drawer au lieu d etre masquees derriere lui.

2026-07-15 : Le choix de modele PV dans la creation de documents est maintenant masque pour les types URL, HTML, fichier et dossier; il apparait uniquement pour les PV.

2026-07-15 : Les cartes et lignes compactes des groupes d indicateurs ouvrent maintenant un detail grand format dans le drawer. Le graphique reprend les axes et la periode complete, avec une legende qui identifie chaque indicateur source et son contexte.

2026-07-15 : Dans le detail grand format d un groupe additionne, les courbes sources restent visibles en transparence derriere la somme principale. Les cartes et lignes compactes conservent uniquement la courbe additionnee. La legende du detail reprend les couleurs des sources avec un segment explicite et distingue la courbe calculee des indicateurs qui la composent.

2026-07-15 : Le changement de vue masque maintenant explicitement le panneau inactif, y compris lorsque les styles generiques de liste imposent leur propre mode d affichage.

2026-07-15 : Le bouton d enregistrement des indicateurs est maintenant desactive des le premier clic pour eviter les creations en double, tout en restant reutilisable si le serveur renvoie une erreur. Les cartes et la vue compacte proposent aussi un menu `...` pour modifier ou masquer un indicateur; ses valeurs historiques sont conservees.

### Stabilite Generale

- 2026-07-15 : Les groupes de la mini structure OMO utilisent maintenant un pointille plus fin et plus court, avec un trace a `1px`, pour alleger leur rendu dans la homepage.

- 2026-07-15 : L ajout ou l edition d un holon depuis le menu contextuel `getOrg.php` relance maintenant aussi le vrai refresh partage des vues Structure. La mini structure de la homepage se recharge donc en meme temps que le drawer Structure, au lieu de rester sur un etat visuel stale.

- 2026-07-15 : Dans la mini structure OMO, la selection d un role affiche maintenant aussi le nom du role courant et les libelles de ses elements freres dans le meme cercle, au lieu de se limiter aux enfants du noeud courant.

- 2026-07-15 : L action `Supprimer` n apparait plus dans `getOrg.php` pour la derniere instance d un role obligatoire. Le controle regarde maintenant toute la chaine de templates heritee afin de bloquer aussi les roles derives d un modele obligatoire.

## 2026-07-14

2026-07-14 : Les auteurs et editeurs autorises peuvent maintenant supprimer un point PV directement depuis son editeur avec un bouton rouge de confirmation. Les points traites, les groupes et les points auxquels l utilisateur n a pas acces restent proteges.

2026-07-14 : L API Documents est maintenant organisee par type sans casser les anciennes URL: le module complet des PV vit sous `omo/api/documents/pv`, les outils de contenu HTML sous `html`, et le telechargement des fichiers stockes sous `upload`. Les anciens points d entree restent de simples relais de compatibilite. La construction des donnees d un point PV est partagee entre le premier rendu, les sauvegardes et la synchronisation, avec un seul calcul des roles disponibles par reponse. L endpoint d actions PV refuse desormais les mutations par URL et accepte uniquement les requetes `POST`.

2026-07-14 : Le secretaire officiel d un PV peut maintenant passer la main sans perdre immediatement son attribution. Cette passation demande d abord que les modifications locales soient enregistrees, puis affiche une attente animee et ouvre le bouton de remplacement aux personnes invitees. Une personne disposant de `CAN_CLAIM_PV` peut a tout moment reprendre la responsabilite; un remplacant conserve la possibilite de sauvegarder un brouillon deja verrouille par sa session. Ces droits sont controles cote serveur et se synchronisent entre les editeurs ouverts.

2026-07-14 : L entete de l editeur de PV a ete reorganise en une interface plus visuelle: identite du document et informations de reunion, processus en quatre etapes, auteur et secretaire, actions de gestion puis liste de presence dans une carte distincte. Lorsqu un evenement est associe, son nom, son horaire et son lieu occupent une ligne complete avec leurs pictogrammes. Le selecteur de visibilite compact surplombe maintenant les etapes, les horaires d une reunion tenue sur une seule journee ne repetent plus sa date de fin, et le bouton d enregistrement apparait sous la description uniquement lorsqu une modification doit etre sauvee. La composition reste compacte et s adapte aux ecrans etroits sans changer les mecanismes de sauvegarde ou de synchronisation.

2026-07-14 : Les menus compacts de l editeur de PV, de la liste Documents et de la consultation en lecture seule proposent maintenant un export PDF telechargeable. Il reutilise le rendu de consultation et ses controles d acces pour produire un document A4 avec le titre, la description, les informations de reunion, les groupes imbriques et le contenu enregistre des points.

2026-07-14 : Les images statiques locales des PV sont maintenant embarquees dans leur export PDF avec leur type MIME reel. Les chemins web relatifs, notamment les icones PNG des types de points, ne produisent plus d erreur d image introuvable dans DomPDF; les icones ont une taille explicite et les images de contenu conservent leurs proportions dans une zone limitee.

2026-07-14 : Les PV peuvent maintenant etre enregistres comme modeles reutilisables depuis le menu compact de leur editeur. Lors de la creation d un PV depuis Documents ou depuis un evenement, les modeles visibles selon les droits d organisation, cercle ou role sont proposes; leur arborescence, leurs points, leurs durees et leurs contenus sont dupliques sans conserver de lien au modele, d invitations, d auteurs, de roles, de statut traite ni de verrou d edition.

2026-07-14 : Les ordres du jour des PV peuvent maintenant etre structures en groupes imbriques. Le secretaire cree et renomme les groupes, chacun peut les ouvrir ou les replier, et les points se deplacent visuellement entre leurs niveaux par glisser-deposer ou avec les fleches, qui permettent aussi d entrer dans un groupe voisin et d en sortir. Un indicateur flottant stable distingue clairement l insertion entre deux elements du depot dans un groupe, sans deplacer la liste sous le curseur. Leur numerotation suit l arborescence (`4`, `4.1`, `4.2`, etc.). Pendant la preparation, un participant peut reclasser uniquement ses propres points sans modifier l ordre relatif des autres; le secretaire conserve la gestion complete de l arborescence.

2026-07-14 : Les groupes affichent maintenant sous leur titre le nombre total de points qu ils contiennent et la duree cumulee de ces points, y compris dans les groupes imbriques. Ces indicateurs restent synchronises apres une modification, un deplacement ou une actualisation du PV.

2026-07-14 : Le numero des groupes reste maintenant sur la ligne du titre, comme celui des points, tandis que le recapitulatif commence sous le numero sur la ligne inferieure. La fleche d ouverture ou de fermeture conserve sa place en premier.

2026-07-14 : Les actions d ajout d un point ou d un groupe dans l editeur utilisent maintenant des boutons carres avec leurs pictogrammes, tout en conservant les libelles accessibles et les infobulles.

2026-07-14 : La poignee de groupe couvre explicitement les deux lignes de son en-tete dans la grille, afin de rester etiree sur toute sa hauteur.

2026-07-14 : L icone du bouton sombre d ajout de point est maintenant automatiquement inversee en blanc pour rester lisible sur son fond.

2026-07-14 : Une zone poubelle apparait maintenant a gauche des actions pendant le deplacement d un point ou d un groupe. Un depot confirme supprime l element; les points contenus dans un groupe supprime sont conserves et remontent au niveau superieur.

2026-07-14 : Le message indiquant que l utilisateur est editeur du PV est maintenant affiche uniquement lorsque son identifiant correspond effectivement a l editeur officiel courant, y compris apres une synchronisation ou une passation.

2026-07-14 : La recherche globale propose maintenant une rubrique PV distincte lorsque l application Documents est active. Elle recherche dans les titres et le contenu des points d ordre du jour, sans melanger les PV avec les autres documents et en conservant leurs controles de visibilite.

2026-07-14 : Les resultats PV de cette rubrique utilisent maintenant le meme bouton Ouvrir que les documents et conduisent vers le document trouve.

2026-07-14 : Les blocs de reference inseres dans les PV peuvent maintenant cibler les Memos, les liens URL et les fichiers televerses. Les dossiers et les PV restent exclus de ce selecteur.

### Stabilite Generale

- 2026-07-14 : L editeur Summernote des points de PV peut maintenant inserer un document visible via un bouton dedie. Le selecteur reprend la mecanique Documents et produit un bloc de document lie dans le contenu; il n est propose que lorsque l application `DOCUMENTS` est activee.

- 2026-07-14 : Les blocs Documents inseres dans un point de PV utilisent maintenant une structure HTML valide et preservee par le sanitiseur serveur. Leur lien et leur cadre restent donc presents apres enregistrement et rechargement du point; le bouton Summernote affiche aussi l icone Documents de facon fiable.

- 2026-07-14 : Les inclusions de documents conservees dans un point de PV utilisent aussi le rendu HTML partage hors edition. Leur cadre reste donc visible apres une sauvegarde, y compris lorsque le point est reaffiche en lecture seule.

- 2026-07-14 : Les points de PV peuvent maintenant aussi inclure une decision visible via un bouton Summernote carre. Le bloc conserve le titre et le type de la decision apres sauvegarde, avec le meme mecanisme de sanitation partage que les inclusions de documents.

- 2026-07-14 : Le type d une decision integree est maintenant affiche dans une capsule au sein de son bloc, en edition comme en lecture seule, afin de preparer des variantes visuelles selon les futures phases de decision.

- 2026-07-14 : Les inclusions de documents et decisions dans les points de PV peuvent maintenant etre modifiees par double-clic. Le chargement du champ HTML est aussi versionne pour que les navigateurs recents recoivent bien le sanitiseur qui conserve les nouveaux blocs de decisions.

- 2026-07-14 : Les documents inclus dans un point de PV ouvrent desormais leur detail par hash sans navigation complete. Une action secondaire permet aussi de les ouvrir dans un nouvel onglet.

- 2026-07-14 : L ouverture interne d un document depuis un point de PV conserve maintenant le drawer de reunion. Le PV se replie automatiquement dans sa languette persistante pendant que le detail du document s ouvre, au lieu d etre ferme et de perdre son contexte de travail.

- 2026-07-14 : Les blocs de documents gardent maintenant leur cadre `Document lie` dans tous les etats de rendu de l editeur PV. Les blocs de scrutins utilisent aussi la navigation interne par hash et replient le PV sans le fermer, comme les documents lies.

- 2026-07-14 : Les documents et scrutins inseres dans les points de PV sont maintenant presentes sous forme de cartes compactes : vignette a gauche, titre sur une ligne et resume limite a deux lignes pour les documents.

- 2026-07-14 : Les cartes de documents et scrutins des PV ne repetent plus leur libelle `lie`. Les marges de paragraphes Summernote sont aussi neutralisees autour de ces inclusions pour rapprocher titre, resume et cartes successives.

- 2026-07-14 : Les points de PV peuvent maintenant referencer une date deja programmee via un bloc Calendrier compact. Le selecteur ne s affiche que si Calendar est actif, conserve le bloc a la sauvegarde et ouvre l evenement par son hash tout en repliant le PV.

- 2026-07-14 : Les selecteurs de documents, decisions et dates integres aux points de PV permettent maintenant aussi de supprimer un bloc existant. Les popups recoivent egalement une marge interne pour mieux respirer.

## 2026-07-13

2026-07-13 : Les documents disposent maintenant d une action `Archiver` et d une action `Supprimer` protegee: les PV, les documents lies a un evenement et les dossiers encore utilises sont uniquement archivables.

2026-07-13 : Le menu `Deplacer` des documents reconnait maintenant l auteur initial ou le secretaire d un PV comme gestionnaire autorise, avec la meme verification appliquee par l API de deplacement.

2026-07-13 : Un auteur initial sans secretaire dispose maintenant des memes droits complets que le secretaire du PV: reordonner, attribuer et editer les points, sous reserve des points deja traites.

2026-07-13 : La prise du role de secretaire rafraichit maintenant immediatement les droits d edition de tous les points du PV, sans ecraser un brouillon local en cours.

2026-07-13 : Le graphique de timing des PV sans evenement n affiche plus de zone de marge artificielle ni de ligne de marge dans sa legende, y compris lorsque la mise en page en grille est active.

2026-07-13 : La visibilite du document PV se choisit maintenant avec le switch graphique commun et ses icones de portee, tout en conservant les infobulles et la sauvegarde des metadonnees.

2026-07-13 : L auteur initial d un PV est maintenant affiche dans l editeur et conserve ses droits de gestion tant qu aucun secretaire n est affecte. Pour un PV sans holon de contexte, il devient le secretaire par defaut, independamment de `CAN_CLAIM_PV`; les PV rattaches a un holon continuent d appliquer cette permission.

2026-07-13 : Les invitations des evenements, prises de decision, documents et futures ressources reposent maintenant sur un modele generique unique. Les adaptateurs metier existants restent compatibles, les anciennes invitations sont reprises par migration, et un PV sans evenement peut gerer directement ses propres holons, membres et adresses e-mail invites. La popup conserve correctement l identifiant du document lors de son enregistrement, y compris quand ce PV autonome ne possede aucun holon.

2026-07-13 : Les modales communes de la topbar apparaissent maintenant au-dessus du drawer d edition des PV, afin que la popup `Inviter` reste accessible lorsqu elle est ouverte depuis cet editeur.

2026-07-13 : Les invitations disposent maintenant d un champ de reponse `accepted`, distinct du statut technique de l invitation. Il est repris dans la liste de presence et synchronise avec les coches de presence, pour les evenements comme pour les PV autonomes.

2026-07-13 : Un point de PV traite n affiche plus l aide indiquant que son auteur peut encore le modifier; il affiche directement son etat verrouille.

2026-07-13 : Pendant la phase `Preparation`, le secretaire d un PV, ou son createur tant qu aucun secretaire n est attribue, peut maintenant ouvrir le bouton `Inviter` directement depuis l editeur. Il reutilise la liste d invitations du Calendrier et la mise a jour est reprise dans l editeur sans recharger la page.

2026-07-13 : Les fonctions PV et Calendrier ne dependent plus implicitement de toutes les applications: sans `TEAM`, la liste de presence disparait de l editeur et son endpoint ne peut plus etre utilise. Sans `structure`, les evenements n affichent plus de rattachement ni d onglet holons; les membres actifs de l organisation constituent alors la liste d invites par defaut, y compris pour la liste de presence quand `TEAM` reste actif.

2026-07-13 : La creation ou la simple edition d une organisation n active plus automatiquement toutes les applications OMO disponibles. Une nouvelle organisation demarre maintenant sans application connectee, puis la barre de gauche permet d ajouter seulement celles souhaitees.

2026-07-13 : La popup `profil_scope.php` recharge maintenant explicitement les helpers partages du profil utilisateur avant de calculer l anniversaire et la date de naissance. Cela evite un fatal error en production quand le fragment `current` tente d appeler `commonUserProfileBuildBirthdaySummary()`.

2026-07-13 : L etape d un PV est maintenant representee dans son editeur par une barre de processus compacte, composee de fleches colorees. L etape courante apparait en couleur pleine, les autres restent attenuees et les personnes autorisees peuvent changer d etape directement en cliquant sur le segment correspondant, avec confirmation conservee pour la validation irreversible.

2026-07-13 : Les segments de cette barre de processus s imbriquent maintenant visuellement sans espace parasite: chaque etape recoit exactement la pointe de la precedente dans son encoche gauche et se termine elle-meme en fleche vers l etape suivante.

2026-07-13 : La liste Documents affiche maintenant l etape des PV non valides a toute personne qui peut consulter le document, et non plus uniquement a son createur ou son secretaire. L etape finale `Valide` reste volontairement implicite.

2026-07-13 : Pour une personne non invitee a une reunion, un PV associe ne devient visible qu une fois les deux conditions reunies: il est `Valide` et l heure de debut de la reunion est atteinte. Cette meme regle protege aussi les ouvertures directes par URL; les invites, le createur et le secretaire gardent leur acces de travail habituel.

2026-07-13 : Le selecteur `Information` / `Consultation` / `Decision` des points de PV suit maintenant la navigation clavier d un groupe radio: `Tab` atteint uniquement le choix actif, puis les fleches gauche et droite changent de type.

2026-07-13 : Lorsqu un PV est valide, son editeur se ferme automatiquement apres la sauvegarde de l etape et ouvre le viewer en lecture seule via sa route hash Documents. Un brouillon local encore non enregistre demande confirmation avant cette transition finale.

### Calendrier, CardDAV Et CalDAV

- 2026-07-13 : Les points des PV peuvent maintenant etre portes soit par un membre de l organisation, soit par une adresse e-mail externe issue des invites de la reunion. Les auteurs externes restent disponibles dans le selecteur et ne recoivent pas de role ou holon concerne.

- 2026-07-13 : Le rafraichissement automatique de l editeur de PV compare maintenant une empreinte du vrai contenu des points. Les pulsations de verrou locales et une liste de presence inchangee ne reconstruisent plus les cartes, ce qui preserve la saisie, les menus ouverts et la position de scroll.

### Stabilite Generale

- 2026-07-13 : Les verrous d edition des points de PV sont maintenant aussi liberes lors d une vraie sortie de page, y compris apres confirmation d un rechargement ou d une navigation navigateur. Un fallback `fetch` avec `keepalive` complete le beacon; les verrous actifs restent renouvelles toutes les 30 secondes et un verrou sans signal devient automatiquement inactif apres 120 secondes.

## 2026-07-12

2026-07-12 : L editeur PV affiche maintenant aussi une vraie liste de presence dans l entete de droite quand le document est lie a une reunion du calendrier. Les personnes invitees y apparaissent avec une case a cocher pour signaler leur presence, y compris quand l invitation vient d un holon et doit donc etre deduite a partir de ses membres actuels.

2026-07-12 : Les PV peuvent maintenant avoir un secretaire, enregistre directement sur le document. Le droit contextuel `CAN_CLAIM_PV` permet de prendre ce role; lorsqu il cree un PV, son createur le recoit automatiquement s il possede ce droit. Le secretaire peut reordonner les points, modifier tous leurs contenus et attribuer un point a une autre personne invitee avec les roles correspondants. Les autres auteurs gardent la modification de leurs propres points. Un PV passe en etape `Valide` devient entierement non modifiable.

2026-07-12 : L ouverture d un PV suit maintenant son etape de travail, aussi bien depuis Documents que depuis le bouton `Voir le document` du Calendrier: les PV restent editables en `Preparation` et `Reunion`; en `Relecture`, seul le secretaire ouvre l editeur; et un PV `Valide` ouvre toujours le viewer en lecture seule.

2026-07-12 : La liste Documents ne montre desormais un PV lie a une reunion qu en `Relecture` ou `Valide`, sauf pour son createur et son secretaire qui le retrouvent toujours. Leur ligne indique son etape entre parentheses, hors `Valide`. Le secretaire, ou le createur tant qu aucun secretaire n est designe, gere les metadonnees, l ordre, la presence et les etapes; les auteurs restent limites a leurs propres points. Valider un PV demande maintenant une confirmation explicite et verrouille irreversiblement toute modification.

2026-07-12 : L entete de l editeur PV permet maintenant au secretaire, ou au createur sans secretaire, de modifier directement le titre, la description et la portee de visualisation du document. Ces champs restent discrets, se sauvegardent sans ouvrir l editeur generique et participent a la protection contre une fermeture avec des modifications non enregistrees.

2026-07-12 : La synchronisation distante de l editeur PV inclut maintenant aussi son entete. Une empreinte basee sur la date de modification du document, son titre, sa description, son etape, son secretaire et sa visibilite evite tout rerendu inutile; les changements recents d un autre poste sont repris, tandis qu un brouillon local de metadonnees reste protege.

2026-07-12 : Les invites qui consultent le PV dans l editeur voient maintenant aussi le titre et la description de l entete se mettre a jour a distance. Les libelles en lecture seule utilisent le meme payload synchronise que les champs editables du secretaire.

2026-07-12 : Les titres des points a l ordre du jour ne sont plus limites a trois mots. Cette ancienne recommandation ne bloque plus ni la saisie ni les sauvegardes des PV.

2026-07-12 : Avant sa validation, un PV lie a une reunion n est plus accessible qu a ses invites, son createur et son secretaire, y compris par URL directe. Le bouton `Consulter le document` dans le detail Calendrier suit cette restriction; apres `Valide`, la visibilite normale du document est a nouveau appliquee.

2026-07-12 : Seul le secretaire peut maintenant marquer un point comme traite. Cet etat place immediatement le point en lecture seule pour tout le monde, y compris le secretaire, jusqu a ce qu il le decoche.

2026-07-12 : Les synchronisations distantes de l editeur PV ne remplacent plus une carte qui contient un brouillon, une sauvegarde active ou le focus courant. Elles conservent aussi la position de la carte active, ou de la carte centrale, lorsque des contenus ou l entete changent a distance.

2026-07-12 : Le rerendu selectif ne deplace plus inutilement les cartes quand leur ordre reste identique. L element qui avait le focus, avec sa position de curseur ou sa selection, est restaure apres une synchronisation distante afin de maintenir la frappe continue.

## 2026-07-10

2026-07-10 : Le module Documents peut maintenant creer des PV meme sans activer l Agenda. Le type `PV` apparait dans le formulaire de creation standard, la creation passe par le flux document habituel avec date de creation immediate, et l action `Editer` d un PV autonome ouvre ensuite directement le drawer PV special en pleine page au lieu de l ancien editeur generique.

2026-07-10 : Les documents PV portent maintenant aussi une premiere notion d etape de workflow: `Preparation`, `Reunion`, `Relecture` et `Valide`. Cette etape est stockee en base sur le document, alignee dans le schema Docker, et un premier selecteur apparait dans l entete de l editeur PV pour preparer les futurs comportements specifiques a chaque phase.

2026-07-10 : La liste des documents affiche maintenant aussi une icone dediee pour les PV, distincte des fichiers generiques, afin de les reperer plus vite visuellement.

2026-07-10 : L editeur PV optimise encore l espace de preparation: l entete du document est maintenant place dans la colonne d edition a droite, la colonne d ordre du jour prend toute la hauteur, et le recapitulatif temporel combine maintenant un anneau d agenda avec points traites, points restants et marge ou depassement, plus un Time Timer interieur pour le temps reel restant.

2026-07-10 : La liste d ordre du jour de l editeur PV est plus compacte: les points restent colles en haut, chaque ligne a un seul cadre commun avec poignee a gauche et case traitee a droite, tandis que les boutons monter/descendre sont maintenant dans les cartes editables. Le glisser-deposer affiche aussi un repere d insertion plus explicite.

2026-07-10 : Les cartes editables des points de PV gagnent encore en densite: le numero, le titre et la duree estimee tiennent sur une meme ligne, la duree se modifie inline, et l auteur peut associer son point a un role concerne parmi les roles qui lui sont attribues dans le contexte du PV. L entete generale du PV defile maintenant avec la zone de contenu plutot que de rester figee au-dessus des points.

2026-07-10 : Les editeurs HTML simples bases sur Summernote n affichent plus la phrase technique d aide sous le champ. Leur zone de saisie grandit maintenant avec le contenu au lieu d ajouter un ascenseur interne, ce qui rend notamment l edition des points de PV plus naturelle.

2026-07-10 : La barre d outils des editeurs HTML simples reste maintenant sticky en haut de l editeur pendant le defilement. Les points de PV tres longs gardent donc les actions de mise en forme accessibles sans devoir remonter au debut du point.

2026-07-10 : Les types de points de PV utilisent maintenant des icones dediees pour `information`, `consultation` et `decision`. Dans l editeur, les points modifiables affichent un switch compact a icones seules pres de la duree; en lecture seule, la capsule coloree conserve son libelle et ajoute l icone.

2026-07-10 : L editeur PV protege maintenant les brouillons locaux: le bouton `Enregistrer` reste grise tant qu aucun changement n est present, devient une action principale des qu un point est modifie, signale les modifications non enregistrees et demande confirmation avant une fermeture ou un rafraichissement navigateur.

2026-07-10 : Le verrouillage des points de PV evite maintenant les faux blocages par soi-meme apres rechargement ou fermeture. Le jeton d edition reste stable pour le document dans la session courante, les verrous du meme utilisateur peuvent etre repris proprement, et les locks actifs sont liberes quand l editeur est ferme.

2026-07-10 : L annulation d une fermeture de l editeur PV conserve maintenant correctement les boutons `Enregistrer` actifs sur les points qui ont encore des modifications locales.

2026-07-10 : La protection de fermeture de l editeur PV est maintenant volontairement simple: elle demande confirmation uniquement si au moins un bouton `Enregistrer` est actif, sans recalculer ni modifier l etat des points pendant la fermeture.

2026-07-10 : Lorsqu un point de PV est rerendu pendant un brouillon local, l etat du bouton `Enregistrer` actif est maintenant capture et restaure explicitement. Un refresh distant du point ne peut donc plus desactiver le bouton alors que le contenu local est encore modifie.

2026-07-10 : La liste des roles concernes dans l editeur PV est plus fiable: elle reutilise maintenant la mecanique d affectations visibles du contexte courant, comme les vues de profil/contexte, en partant du cercle d ancrage du document ou de l evenement associe et en retombant sur la structure de l organisation si necessaire.

### Stabilite Generale

- 2026-07-10 : Depuis le detail d un evenement, le bouton d ouverture du document associe passe maintenant par la navigation hash de l app OMO au lieu de charger le document dans le drawer calendrier. Le retour navigateur permet donc de revenir plus naturellement a l evenement precedent.

- 2026-07-10 : Le panneau Documents continue de cacher les documents dates dans le futur dans sa liste, mais une ouverture directe par hash ou URL peut maintenant tout de meme afficher leur detail si les droits le permettent. En cas d acces refuse ou de document introuvable, le drawer affiche desormais explicitement le message de refus au lieu de rester silencieux.

- 2026-07-10 : Les routes hash directes de type `#documents-d...` ou `#documents-de...` rebasculent maintenant correctement le drawer Documents en portee `global` quand le document vise n appartient pas a la liste deja chargee. Coller une URL directe vers un document pendant que le module Documents est deja ouvert recharge donc bien le bon contenu au lieu de rester sur la vue courante.

- 2026-07-10 : Les changements de hash internes au module Documents, y compris via `back` navigateur ou collage direct d une URL `#documents-d...`, sont maintenant appliques aussi par un helper global du module. Le sous-drawer du document cible se rouvre donc meme quand on reste deja dans le drawer Documents.

- 2026-07-10 : Le reroutage interne du module Documents tolere maintenant aussi un echec du helper global et retombe proprement sur son evenement de route habituel. Une erreur JS locale dans ce helper ne bloque donc plus l ouverture d un document au clic ni via changement de hash.

- 2026-07-10 : Le viewer direct des Documents ne depend plus de la presence du document dans la liste courante. Un document masque de la liste parce qu il est date dans le futur peut maintenant quand meme s ouvrir par hash ou URL si ses droits de visibilite le permettent dans l organisation, y compris pour les PV consultes avant la reunion.

- 2026-07-10 : Le contenu detail d un document peut maintenant piloter lui-meme l entete du sous-drawer Documents. Le vrai nom du fichier ou du document remonte donc depuis la vue detail apres chargement, y compris pour les ouvertures directes hors liste.

- 2026-07-10 : Les PV associes a une reunion future s ouvrent maintenant dans un drawer horizontal dedie en haut de page, inspire d EasyPV. Les invites de la reunion peuvent y preparer le PV avant le debut, voir tous les points, ajouter les leurs et n editer que les points dont ils sont auteurs, sans perdre le contenu charge quand ils ferment puis rouvrent ce drawer.

- 2026-07-10 : Le drawer special de preparation des PV avant reunion s ouvre maintenant en vrai plein ecran sur OMO, pleine largeur et pleine hauteur du viewport, au lieu de rester contraint a la zone de contenu laterale.

- 2026-07-10 : Ce drawer plein ecran de preparation des PV se comporte maintenant comme un vrai panneau de reunion. Il descend plus visiblement depuis le haut, passe au-dessus de toute l interface OMO, et peut se replier en laissant une languette centrale avec le nom du document pour rouvrir rapidement la reunion pendant la navigation.

- 2026-07-10 : La languette centrale des PV est maintenant vraiment placee sous le panneau de reunion ouvert. Le top drawer reserve une bande basse pour cette poignee, et en mode replie le panneau peut remonter completement hors ecran tant que la languette reste disponible pour le rouvrir.

- 2026-07-10 : La poignee des PV suit maintenant visuellement le mouvement du top drawer au lieu de sauter entre le bas et le haut. Elle reste centree et collee au bord du panneau, ce qui renforce l effet d onglet attache au drawer.

- 2026-07-10 : La languette de reunion des PV garde maintenant en permanence des angles arrondis uniquement en bas, sans espace avec le drawer quand il est ouvert. Sa hauteur a aussi ete reduite pour rester legerement inferieure a celle de la topbar OMO.

- 2026-07-10 : Le top drawer de preparation des PV laisse maintenant passer les clics sur le reste de l interface OMO. Seuls son contenu interactif et sa languette de reunion capturent encore les interactions, ce qui facilite la navigation pendant la preparation.

- 2026-07-10 : La languette de reunion des PV propose maintenant aussi une petite croix de fermeture definitive. Elle masque completement la reunion ouverte, vide son etat conserve et retire sa route hash, de sorte qu il faut repasser par le calendrier pour la rouvrir.

- 2026-07-10 : L editeur de PV avant reunion n a plus besoin d une route hash dediee pour s ouvrir. Depuis le calendrier et depuis la liste Documents, un PV preparable s ouvre maintenant directement dans son top drawer sans modifier l URL, et il disparait naturellement au rechargement de page.

- 2026-07-10 : La fermeture ou la suppression de ce top drawer PV ne modifie plus non plus le hash courant. L editeur reste donc totalement independant de la navigation par URL, aussi bien a l ouverture qu a la fermeture.

- 2026-07-10 : Une ouverture de document via hash `#documents-d...` repasse maintenant toujours par le viewer normal, y compris pour les PV. L editeur de preparation PV n est plus declenche que par des clics directs qui le demandent explicitement, ce qui retablit l affichage correct des PV deja passes.

- 2026-07-10 : Depuis la liste Documents elle-meme, un clic sur un document n ouvre plus jamais l editeur PV avant reunion. Le module Documents repasse systematiquement par son hash et par le viewer normal, tandis que l ouverture directe de l editeur reste reservee aux boutons du calendrier.

- 2026-07-10 : L editeur de preparation des PV propose maintenant aussi un separateur vertical draggable entre la liste des points et la zone de contenu. Chaque colonne possede son propre scroll, et leur largeur peut etre ajustee a la souris comme dans l ecran principal OMO.

- 2026-07-10 : Les drawers internes OMO ne sont plus bloques a une largeur fixe sur grand ecran. Ils occupent maintenant toute la largeur disponible moins une bande de 50px, tout en gardant le comportement plein ecran des qu il n y a plus assez de place.

- 2026-07-10 : Le detail d un document suit maintenant aussi cette largeur et ne recentre plus son article a `920px` quand il est affiche dans un sous-drawer OMO. Hors overlay, sa presentation centree reste inchangee.

## 2026-07-09

2026-07-09 : L editeur plein ecran des PV a ete compacte pour mieux preparer une reunion: le titre du document, le nom de la rencontre, l horaire et le lieu ne s affichent plus qu une seule fois en tete, la colonne de gauche montre une liste d ordre du jour plus dense avec sujet, auteur, duree estimee et case `traite`, et les points peuvent maintenant etre reordonnes par glisser-deposer avec synchronisation immediate de la colonne d edition. Le statut `traite` est aussi persiste en base avec migration SQL et alignement Docker.

2026-07-09 : L editeur PV avant reunion sait maintenant aussi suivre les changements distants: les points embarquent une vraie date de modification et un dernier modificateur, la page poll regulierement les mises a jour des autres participants, et un verrou temporaire par point s active des qu on commence a editer pour limiter les collisions. Les brouillons locaux sont conserves pendant les rerendus et pendant les reordonnancements.

2026-07-09 : La colonne de gauche de l editeur PV reprend maintenant aussi l esprit du module historique `/pv/` avec un recapitulatif de timing colle en bas. On y voit la duree de la reunion, le temps restant pendant la reunion, la somme des durees prevues et celle des points encore non traites, plus un petit graphique circulaire distinguant les points traites, les points restants et la marge ou le depassement.

2026-07-09 : Le menu `Export` du panneau Structure propose maintenant `JSON`, `XML` et `CSV`. Les trois sorties embarquent aussi les droits des holons et des holon templates, avec le format compact complet en `JSON`, une variante structuree en `XML`, et une vue a plat en `CSV` ou les permissions sont listees par code et portee dans une cellule.

2026-07-09 : Le panneau Structure ne cumule plus ses handlers d export au fil des rechargements partiels. Le choix de format reutilise maintenant un declenchement plus robuste pour eviter les faux telechargements locaux du type `exportStructure.php` sans vraie requete reseau.

2026-07-09 : Le module Documents sait maintenant afficher un nouveau type `pv` en lecture seule. Un document PV ouvre un viewer dedie qui liste les points a l ordre du jour, leur type, leurs durees, leur auteur, le holon concerne, les holons adresses, les tensions liees et leur contenu HTML.

2026-07-09 : La base SQL a recu une nouvelle structure pour stocker ces points de PV et leurs liaisons vers plusieurs holons et plusieurs tensions, sans reutiliser l ancienne table `pv` historique. Un jeu de demo separe a aussi ete ajoute pour charger un premier PV testable, et le seed Docker local embarque maintenant ce cas de test avec le schema document attendu par le module.

2026-07-09 : Le module Agenda sait maintenant decrire le lieu d un evenement en `presentiel`, `virtuel` ou `mixte`, avec une adresse, un lien de visio, ou les deux. Le detail de l evenement les affiche, l export calendrier reprend aussi le lieu et la visio, et un evenement peut desormais porter un document associe unique de type lien, HTML, telechargement ou PV.

2026-07-09 : Quand un document est lie a un evenement depuis le formulaire Agenda, sa date de creation est alignee sur la date de l evenement pour le retrouver plus facilement dans les documents. Cette date suit aussi automatiquement les deplacements ulterieurs de l evenement, avec migration SQL et schema Docker alignes pour les nouveaux champs `event`.

2026-07-09 : Les documents lies a un evenement ne remontent plus dans la liste Documents tant que l evenement n est pas termine. Leur `datecreation` est maintenant synchronisee sur la fin de l evenement, et la liste masque automatiquement les documents dont cette date est encore dans le futur, tout en laissant l acces direct via le module Agenda.

2026-07-09 : Le rattachement Agenda/Documents a ete inverse: c est maintenant le document qui garde la reference vers l evenement. Cela prepare l ouverture vers plusieurs documents sur une meme rencontre et permet deja d afficher, dans le detail d un document lie, un resume de la rencontre associee avec son horaire, son lieu et son contexte.

2026-07-09 : Le formulaire Agenda ne tente plus d embarquer l editeur complet du document associe. Il se contente maintenant de choisir un type, puis de creer un document vide avec des metadonnees par defaut modifiables ensuite dans le module Documents, y compris pour les types `lien externe` et `telechargement` qui peuvent donc exister sans URL ni fichier tant qu ils ne sont pas completes.

2026-07-09 : Dans ce flux Agenda, le document peut a nouveau recevoir un nom saisi manuellement avant creation. Si le type choisi est `PV` et que ce nom est laisse vide, un titre par defaut du style `PV Nom evenement du date evenement` est genere, avec un mot-cle `PV` passe par la couche de traduction, et la visibilite par defaut du document cree est maintenant `organisation`.

2026-07-09 : Les documents gerent maintenant une deuxieme portee, dediee a l edition. On peut donc definir separement qui voit un document et qui peut le modifier, avec les memes niveaux `public`, `organisation`, `cercle`, `role` et `moi`. Les nouveaux documents reprennent par defaut ces deux valeurs depuis les parametres de l application Documents, aux cotes de la configuration Nextcloud.

2026-07-09 : Quand un document reste en portee `moi` pour la vue ou l edition, `moi` designe bien son auteur. Si cette personne quitte ensuite le role, le cercle ou l organisation qui porte le document, les portees `moi` restantes sont maintenant remplacees automatiquement par une portee de releve plus durable, prioritairement `role`, sinon `cercle`, sinon `organisation`.

2026-07-09 : Le module Calendrier peut maintenant memoriser des invites explicites sur les evenements, en invitant des holons, des membres individuels ou des adresses e-mail externes. La creation et l edition d un evenement passent par un nouvel onglet `Invites`, pre-cochent le contexte courant pour limiter les oublis, et la fiche detail affiche ensuite un resume de cette liste avec un bouton `Edit` ouvrant une popup dediee.

### Stabilite Generale

- 2026-07-09 : Les invitations d evenements pilotent maintenant aussi la visibilite des reunions dans le resume personnel OMO et dans l export CalDAV. Sans invitation explicite, l evenement reste visible aux membres du holon rattache, ou a toute l organisation s il n a pas de holon. Avec une liste d invites, seuls les holons, membres ou e-mails invites continuent d y acceder.

- 2026-07-09 : Les onglets generiques ignorent maintenant correctement les jeux d onglets imbriques. Dans l editeur d evenement, cela retablit notamment la selection normale du premier onglet d invitations quand le panneau `Invites` contient lui-meme des sous-onglets.

- 2026-07-09 : L editeur d invites des evenements propose maintenant un filtre rapide dans les onglets `Holons` et `Membres`. Le filtrage garde visibles les elements deja coches, ainsi que les branches parentes utiles dans l arbre des holons, pour faciliter les selections sans perdre le contexte.

- 2026-07-09 : Le filtre rapide des invites force maintenant aussi le rendu CSS des elements `hidden` dans l editeur calendrier, pour eviter que des `display: grid` ou `display: flex` locaux empechent visuellement la disparition des lignes filtrees.

- 2026-07-09 : Dans le resume personnel OMO, une invitation explicite a un evenement prime maintenant sur le simple filtre de contexte courant. Une reunion rattachee a un autre cercle reste donc visible a la personne explicitement invitee, meme si elle n appartient pas a ce cercle.

- 2026-07-09 : La mini structure de la homepage OMO garde maintenant le nom de l element courant uniquement dans la capsule basse, et affiche les libelles de ses sous-cercles ou roles directs seulement quand leur taille a l ecran le permet.

## 2026-07-08

2026-07-08 : Le repertoire local `tmp/` n est plus synchronise avec GitHub. Il est maintenant ignore par le depot, et les fichiers temporaires qui y etaient deja suivis ont ete retires de l index sans etre supprimes localement.

2026-07-08 : Le choix explicite de langue dans le profil reprend maintenant bien la main sur l affichage. Si un compte gardait encore une ancienne preference en base, le cookie mis a jour par le selecteur etait auparavant ignore au profit de cette valeur stale, ce qui pouvait laisser l interface en anglais meme apres avoir choisi `Francais`.

2026-07-08 : Une regression de resolution d URL a aussi ete corrigee pour les acces sous `.../omo/`. Les chargements relatifs comme `api/getOrg.php` ou `api/getStructure.php` etaient resolves a tort depuis la racine du domaine, ce qui envoyait certaines requetes vers `/api/...` au lieu de `/omo/api/...` et provoquait des `404`.

2026-07-08 : Le chargeur de traductions traite maintenant la langue source comme un affichage direct, sans creer de bundle `fr` vide marque `outdated`. Pour les autres langues, le comportement reste non bloquant: la page affiche tout de suite les textes deja disponibles, lance le refresh en arriere-plan si le bundle est manquant ou obsolete, puis la traduction complete est utilisee au chargement suivant.

2026-07-08 : Les textes source francais des bundles ont ete relus et corriges sur les parcours Documents et sur l authentification partagee. Les accents, apostrophes, libelles de boutons et quelques formulations trop bancales ou trop brutes ont ete remis dans un francais plus propre, avec aussi un meilleur singulier/pluriel sur certains messages.

2026-07-08 : Le module Team a recu la meme passe de relecture sur ses textes source francais. Les vues cartes, compacte et carte geo, la popup d actions membre et les messages de retour API affichent maintenant des accents corrects et des libelles plus naturels, y compris pour les textes autour de la geolocalisation.

2026-07-08 : Le libelle `Systeme (...)` des selecteurs de langue n affiche plus la langue forcee par une preference utilisateur. Il montre maintenant uniquement la langue detectee par le navigateur ou le poste, meme si l interface affiche temporairement une autre langue choisie explicitement.

2026-07-08 : Le moteur de bundles relance a nouveau une traduction asynchrone quand une langue explicite comme `en` ou `de` est choisie mais que le bundle correspondant a ete vide ou supprime. Un ancien job `completed` pour le meme hash ne bloque plus la recreation effective du contenu traduit.

2026-07-08 : Les appels d apps OMO transportent maintenant explicitement la locale resolue de la page via `lang`, y compris pour les drawers et modales charges en `fetch` ou en `iframe`. Cela evite qu un module recharge son contenu avec un fallback serveur different de la langue deja affichee. Le module Team a aussi ete rebranche sur son propre bundle de traduction pour que son drawer puisse a nouveau demander des jobs asynchrones dans les langues non source.

## 2026-07-07

2026-07-07 : Dans le menu `Deplacer` des documents OMO, la liste des destinations tient maintenant compte du droit reel `CAN_CREATE_DOCUMENT`. Les holons et dossiers proposes sont filtres selon les permissions effectives de la personne connectee, et l action serveur refuse aussi un deplacement manuel vers une destination non autorisee.

2026-07-07 : Le deplacement d un document n emet plus de warning PHP en production quand le message de retour verifie si la visibilite a ete adaptee. Le code compare maintenant le type de visibilite final au type initial reel du document, au lieu de lire une variable inexistante.

2026-07-07 : Quand la preference de langue utilisateur reste sur `system`, les selecteurs partages affichent maintenant partout un code court coherent comme `FR`, `EN` ou `DE` au lieu de variantes melangees, et les bundles OMO seeds pour le topbar, l ecran d accueil et le panneau `Structure` ont ete completes pour eviter les retours ponctuels en francais au milieu d une interface anglaise ou allemande.

2026-07-07 : Dans OMO, le volet gauche peut maintenant se decouper entre le contexte `getOrg` en haut et une mini vue Structure vivante en bas. Cette carte compacte reste visible hors drawer, suit la navigation courante, accepte les clics pour changer de holon, se redimensionne avec un separateur horizontal memorise localement, et les refresh structure existants se propagent maintenant aussi a cette vue persistante. Son rendu reprend aussi mieux le comportement de la vue principale, avec zoom de focus lors de la navigation, tri D3 aligne pour rapprocher le placement des noeuds, contour actif recale sur le disque reel, et repli automatique quand l application `Structure` est desactivee pour l organisation.

2026-07-07 : Dans la structure OMO, les holons peuvent maintenant stocker un `nom complet` facultatif, distinct du nom court. La vue graphique, les chemins et les selects de contexte gardent le nom court, tandis que la vue liste de `Structure` et la fiche `getOrg` affichent le nom complet quand il est renseigne, avec migration SQL et schema Docker alignes.

2026-07-07 : Dans OMO, cliquer sur une vignette membre encore invitee n ouvre plus un simple refus de profil. La fiche membre detecte maintenant l invitation en attente, explique clairement pourquoi le profil detaille reste indisponible, liste les acces en attente, et permet aux responsables du contexte de renvoyer l e-mail sans exposer le lien d invitation ni le profil complet avant acceptation, y compris en mode admin d organisation.

2026-07-07 : Quand une personne est retiree d un holon dans OMO, une entree d historique est maintenant enregistree comme pour l ajout. Si le retrait coupe aussi des rattachements en cascade, l historique liste tous les holons effectivement desactives afin que chaque contexte retire garde une trace lisible de l operation.

2026-07-07 : Dans les editeurs de proprietes de holon et de holon template, le collage dans une liste de texte decoupe maintenant automatiquement les elements multi-lignes. Un collage venant d un texte brut ou d un HTML avec des blocs comme `p`, `div` ou `li` cree des lignes distinctes au lieu de tout concatener dans le meme champ, et les prefixes de liste les plus courants comme `-`, `*`, `•`, `1.` ou `a)` sont retires au passage.

2026-07-07 : Dans TEAM, les cartes membres en attente proposent maintenant une action `Annuler l invitation` dans le menu `...`. L annulation supprime les rattachements inactifs prepares pour cette invitation et conserve le lien recu dans un etat explicite, avec un message du type `Desole, cette invitation a ete annulee.` si quelqu un essaie encore de l ouvrir ensuite.

2026-07-07 : Dans OMO, ajouter une personne deja invitee a un holon ou la re-rattacher a l organisation ne valide plus implicitement son adhesion. Les rattachements supplementaires restent maintenant inactifs tant que l invitation admin d origine n a pas ete acceptee, ce qui conserve bien l etat `pending` tout en preparant les acces de holon a activer plus tard.

2026-07-07 : Dans le LMS OMO embarque, le catalogue public hors organisation affiche maintenant uniquement les parcours vraiment accessibles. Les cartes `public` et `basic` visibles ne ressortent plus grisees par erreur, les parcours lies a une application restent masques tant qu aucune organisation n est selectionnee, et les prerequis anonymes deja completes via le suivi local peuvent aussi etre pris en compte dans le filtrage du catalogue.

### Stabilite Generale

- 2026-07-07 : La mini-carte de structure du volet gauche se met maintenant a jour automatiquement apres une modification de la liste des applications OMO. Elle se masque si l application `STRUCTURE` n est plus disponible, reapparait quand elle revient, et reste desactivee sur mobile pour ne pas reserver de place inutile.

## 2026-07-06

2026-07-06 : Le detail de mission du LMS embarque retrouve maintenant un vrai retrait interne dans le drawer OMO. Le contenu repasse par une variante partagee de `generic-section` sans bord ni arrondi, ce qui remet de l air autour de la mission sans casser les headers pleine largeur.

2026-07-06 : Le bouton `Lancer` du moteur de recherche dans la topbar et dans la popup OMO reutilise maintenant la primitive partagee `generic-action-button--main`, et le champ associe passe aussi par `generic-form-control`. La recherche s aligne ainsi sur le look des boutons generiques du site au lieu de conserver une variante locale.

2026-07-06 : La popup de resultats de recherche OMO aligne maintenant aussi ses cartes d etat, ses badges de resume, ses compteurs de modules et son champ de saisie sur les variables de theme partagees. En mode sombre, le resume, le bloc `Recherche en attente` et l input n imposent donc plus de fonds clairs ou gris.

### Stabilite Generale

- 2026-07-06 : Les parametres specifiques aux applications OMO peuvent maintenant etre stockes dans `organization_application.parameters`. Le hub `Parametres` detecte les ecrans `/omo/api/<app>/params/index.php`, et l application Documents gere desormais sa configuration Nextcloud dans son propre panneau reserve au mode admin d organisation.

- 2026-07-06 : La resolution de la configuration Nextcloud de Documents accepte maintenant aussi une URL WebDAV complete collee dans les parametres applicatifs et relit plus robustement le JSON stocke sur `organization_application.parameters`, afin d eviter des `404` lies a une URL dupliquee ou a un format de config intermediaire.

## 2026-07-05

2026-07-05 : Le chargement des proprietes de holon heritees releve maintenant explicitement la limite de `GROUP_CONCAT` avant de reconstruire les valeurs ancetres. Les longues listes JSON, comme certaines `Missions attendues`, ne sont ainsi plus coupees au milieu dans `getOrg` ou dans l editeur compact. Une migration SQL explicite aligne aussi `holonproperty.value` en `mediumtext` pour rattraper les environnements restes sur un schema plus ancien.

2026-07-05 : Dans la vue compacte des `Documents` OMO, la colonne `Type` disparait maintenant au profit d une colonne `Nom` plus confortable, la colonne de date est resserree pour mieux coller a son contenu, le bouton `...` de fin de ligne reserve moins de largeur, et les actions du menu flottant (`Editer`, `Deplacer`, `Partager`) passent maintenant par un dispatch de clic unifie. L edition de document routee par hash s aligne aussi davantage sur le schema deja utilise dans `Decisions` et `Calendrier`, avec une ouverture partagee par identifiant et un fallback direct vers l URL d edition du contexte courant. Les helpers JS reutilises par les clics de detail et d edition ont aussi ete recadres dans le bon scope pour eviter les `ReferenceError` lors de la navigation, les liens documentaires ouverts directement dans une fenetre externe ne changent plus le hash OMO, les actions `Editer` ou `Deplacer` ne restent visibles que si la personne a bien `CAN_CREATE_DOCUMENT` sur l emplacement reel du document, y compris dans les vues globales ou descendantes, tandis que `Partager` reste disponible pour les Memos deja visibles.

2026-07-05 : Dans l editeur de document OMO, les champs `Type` et `Visibilite` partagent maintenant une meme ligne en deux colonnes sur ecran large, tout en revenant en pile sur mobile.

2026-07-05 : Ce meme editeur expose maintenant aussi un vrai champ de tags a capsules, relie au stockage existant des `keywords` en chaine separee par virgules. La saisie transforme un tag en capsule sur `TAB` ou `,`, et la sauvegarde conserve le format courant du type `atelier,benevoles,association`.

2026-07-05 : La recherche OMO de documents ne traite plus non plus ces `keywords` comme un simple bloc de texte. Les tags separes par virgules sont maintenant scores comme de vrais tags individuels, avec un poids nettement plus fort quand la recherche correspond exactement a un tag ou a son debut.

2026-07-05 : Depuis la popup de recherche OMO, l ouverture d un resultat `Document` ne passe plus par une modale de detail isolee quand la route peut etre resolue. Le clic reconstruit maintenant la navigation OMO normale vers le hash du document pour l ouvrir dans son drawer `Documents`.

2026-07-05 : La recherche de la topbar OMO propose maintenant aussi les scopes `FAQ` et `Tutoriels`. Les resultats FAQ interrogent les contenus question/reponse/detail selon le contexte courant, et les resultats tutoriels couvrent a la fois les parcours LMS visibles et le texte des missions associees.

2026-07-05 : L ouverture des resultats d aide passe maintenant aussi par le hash OMO pour les FAQ et les tutoriels. Une FAQ trouvee peut ouvrir directement son detail, et un tutoriel peut ouvrir le LMS embarque sur le bon parcours, voire directement sur la mission cible quand la recherche remonte une mission.

2026-07-05 : Le resume des resultats de recherche OMO en tete de popup devient aussi interactif. Un clic sur une tuile comme `FAQ` ou `Tutoriels` filtre maintenant en pur JS les cartes deja chargees pour ne montrer que ce module, et un second clic sur la tuile deja active restaure toute la liste sans relancer la recherche.

2026-07-05 : La popup de recherche OMO utilise maintenant un bandeau de recherche compact borde a borde en haut, aligne sur le style des entetes de drawer partages, sans textes d introduction ni fond parasite autour du conteneur principal.

2026-07-05 : La popup de recherche OMO passe maintenant aussi par le hash applicatif avec memorisation d etat par onglet. Quand un resultat ouvre un drawer ou une autre popup, le retour navigateur peut rouvrir la recherche precedente avec son `SearchJob` et ses resultats deja retrouves, sans relancer manuellement la requete.

2026-07-05 : Les popups topbar qui dependaient du padding global de la modale reprennent maintenant leur propre structure interne. Les formulaires et panneaux principaux utilisent des shells locaux avec padding neutre, et plusieurs popups comme recherche, partages, tensions, bug report, applications et invitations exposent maintenant un vrai bandeau borde a borde base sur `generic-drawer-header`.

2026-07-05 : Les popups de profil membre `popup/user.php` et d edition de profil `popup/profil.php` s alignent elles aussi sur ce schema, avec un header borde a borde en tete puis un shell interne pour les onglets et contenus.

2026-07-05 : La popup de profil personnel charge maintenant ses onglets principaux a la demande. Les contenus `Previsualisation`, `Profil general`, `Profil specifique`, `Competences` et `Patreon` ne sont calcules et injectes qu au moment ou l onglet correspondant est ouvert.

2026-07-05 : La fiche membre contextuelle charge maintenant aussi son onglet `Droits` a la demande. Cet onglet liste, pour l utilisateur consulte dans l organisation de contexte, les droits effectifs calcules avec leur portee et le holon source quand cette origine peut etre determinee.

2026-07-05 : La fiche membre contextuelle a aussi ete recomposee avec un bandeau pleine largeur en tete pour la photo, le nom et l e-mail, puis un systeme d onglets en dessous dont `Infos` arrive en premiere position pour regrouper presentation, dates, identifiant et apercu.

### LMS Et Parcours

2026-07-05 : Les popups OMO continuent d etre reajustees apres la suppression du padding global du body modal, avec un espacement local rajoute dans l editeur de templates de holons pour garder un contenu moins colle aux bords.

2026-07-05 : La popup de creation et d edition d organisation reprend elle aussi un padding local quand elle est ouverte dans la modale topbar, pour conserver ses cartes et actions avec un peu d air autour.

2026-07-05 : La meme popup `organization_create` expose maintenant aussi un vrai header de drawer borde a borde dans la topbar, avec le formulaire repousse dans un shell interne comme les autres popups harmonisees.

2026-07-05 : Depuis le hub OMO, l ouverture de creation d organisation repasse maintenant aussi par une route OMO dediee qui reouvre la modale topbar au chargement si besoin, au lieu de basculer directement sur la page popup en fallback.

2026-07-05 : Le header de `organization_create` remonte maintenant au-dessus des couches de carte geographique type Strada ou Leaflet, pour eviter qu une carte embarquee passe visuellement devant le bandeau.

2026-07-05 : Les controles Leaflet de cette meme popup, comme le zoom `+/-` et le footer d attribution, sont aussi explicitement rabaisses pour rester sous le header au scroll.

2026-07-05 : La popup de profil applique maintenant la meme protection sur ses cartes embarquees: le header sticky remonte au-dessus, et les couches Leaflet comme zoom et attribution restent sous le bandeau.

2026-07-05 : Dans l editeur de templates de holons, la barre sticky de sauvegarde vient maintenant jusqu au bord bas du panneau de formulaire, au lieu de rester visuellement prisonniere de la zone de marge interne.

## 2026-07-04

2026-07-04 : Dans OMO, la gestion des applications de la barre de gauche repose maintenant aussi sur un nouveau droit de holon `CAN_ADD_APP`. Le bouton `+` apparait desormais soit quand le mode admin d organisation est actif, soit quand ce droit est accorde a la personne via ses holons.

2026-07-04 : Le calcul des droits de holon ne traite plus un droit simplement "existant" comme s il etait accorde. Les droits globaux d organisation comme `CAN_ADD_APP`, `CAN_CREATE_PARCOURS` et `CAN_EDIT_PARCOURS` ne sont maintenant accordes qu aux personnes effectivement liees aux holons porteurs de ces droits, avec invalidation du cache de permissions de session.

2026-07-04 : La construction de l arbre des droits ne remonte plus automatiquement les droits poses sur les holons ancetres d un holon utilisateur. Un membre recupere maintenant les droits de ses holons lies et de leurs templates, mais plus ceux des parents structurels si aucun lien direct ne l y rattache.

2026-07-04 : Le calcul des droits ne confond plus non plus appartenance a l organisation et appartenance au holon racine de cette organisation. Un droit confie a un holon avec une portee `Toute l organisation` reste maintenant reserve aux membres de ce holon porteur, meme si son effet s applique ensuite partout dans l organisation.

2026-07-04 : Une page temporaire `omo/api/debug_permissions.php` permet maintenant d inspecter, pour l organisation de contexte, les holons effectifs de l utilisateur connecte, les holons sources pris en compte pour ses droits, l arbre des droits definis et le resultat final calcule.

2026-07-04 : Dans l editeur de holon, le resume des droits affiche maintenant separement les droits herites depuis la chaine de templates, puis les droits directement associes au holon courant.

2026-07-04 : Les menus de la topbar commune passent maintenant au-dessus des drawers OMO, y compris pendant l edition d un holon, tout en gardant les modales et drawers propres a la topbar encore au-dessus de ces menus.

## 2026-07-02

2026-07-02 : Le lien `Tutoriels` de la topbar OMO ouvre maintenant le LMS embarque sur le host courant plutot que force sur le host racine. Quand OMO tourne sur un sous-domaine d organisation, l iframe LMS peut ainsi relire directement les preferences locales de theme et de palette du navigateur.

2026-07-02 : Les pages LMS ouvertes en iframe recopient maintenant explicitement le theme et la variante de couleur de la page parente OMO, puis se resynchronisent quand l utilisateur change de mode clair/sombre ou de palette pendant la session.

2026-07-02 : Dans le drawer LMS, chaque vue reinitialise maintenant proprement son scroll interne, et le retour depuis l editeur d une mission vers l editeur de parcours restaure la position precedente au lieu de reutiliser ou perdre le scroll de l autre vue.

2026-07-02 : Le LMS charge maintenant aussi les feuilles de theme communes, ce qui permet aux pages catalogue et parcours de respecter la preference visuelle deja choisie par l utilisateur, y compris hors du shell OMO principal.

2026-07-02 : Dans l editeur de parcours du LMS, le bandeau sticky du drawer est maintenant vraiment colle en haut de la zone scrollable, sans jour visible au-dessus pendant le scroll.

2026-07-02 : Les drawers OMO, Memo et le drawer principal de la topbar reutilisent maintenant un bandeau commun `generic-drawer-header`, ce qui harmonise partout l entete pleine largeur avec degrade leger et permet aussi un mode sticky partage pour les editeurs qui en ont besoin.

2026-07-02 : Dans l editeur de parcours du LMS, l entete du drawer reprend maintenant le look standard OMO en bandeau pleine largeur non arrondi, colle en haut de la zone et garde les actions `Annuler` et `Enregistrer` toujours visibles pendant le scroll.

2026-07-02 : Dans le LMS, l ouverture du drawer d edition verrouille maintenant le scroll de la page en arriere-plan, ce qui supprime le double ascenseur visible a droite et laisse uniquement le scroll interne de l editeur.

2026-07-02 : Dans le LMS, l affichage des cartes de parcours masquees en grise pour les admins d organisation depend maintenant du vrai mode admin explicitement active depuis le menu profil, et non plus du simple statut admin permanent. Les anciens flags de session legacy ne sont plus repris automatiquement comme si ce mode avait ete active.

2026-07-02 : Dans le LMS, le champ `detail` des devoirs passe maintenant en vrai HTML via `adminEdit`, avec un editeur volontairement simple limite au formatage de base et aux listes. Le detail des devoirs est aussi rendu comme HTML dans la vue mission, pour afficher correctement ces contenus enrichis.

2026-07-02 : `adminEdit.php` reutilise maintenant plus directement les primitives visuelles partagees du site pour ses champs, panneaux et boutons, afin d aligner le rendu des formulaires d edition sur le reste de l interface.

2026-07-02 : Dans l editeur de mission OMO du LMS, le formulaire specifique des devoirs a aussi ete aligne sur ce rendu partage et branche au meme editeur HTML simple, car cette zone n utilisait pas `adminEdit.php` mais un formulaire custom.

2026-07-02 : Les devoirs LMS peuvent maintenant etre marques `admins uniquement` via un flag `onlyAdmin`. Ce nouveau champ est stocke en base, editable dans le formulaire de devoir, et les vues ainsi que la validation des missions ignorent automatiquement ces devoirs pour les membres non admins de l organisation.

2026-07-02 : Une nouvelle primitive partagee `generic-drag-handle` est disponible dans `components.css` pour les poignees de reordonnancement. Les questions LMS, les devoirs et les missions de l editeur de parcours reutilisent maintenant cette meme base, documentee aussi dans le styleguide.

2026-07-02 : Dans la popup de profil personnel, le bloc de changement de mot de passe est maintenant replie par defaut derriere une case `Modifier le mot de passe`. Le formulaire ne s affiche qu au besoin, ce qui allegre l editeur au quotidien.

2026-07-02 : Quand Patreon est active sur le serveur, ses informations de connexion et ses actions de synchronisation sont maintenant affichees dans un onglet dedie de l editeur de profil, au meme niveau que les autres sections.

### Stabilite Generale

- 2026-07-02 : LMS missions acceptent maintenant Vimeo, YouTube et les URLs/player iframe Infomaniak VOD, y compris les liens `share` et les iframes `embed`, via un helper commun de conversion en embed. Le champ `mission.video` passe a 1000 caracteres pour accepter aussi des URLs longues ou un code iframe colle.

## 2026-07-01

2026-07-01 : Le hub `Parametres` de OMO affiche maintenant des cartes mieux alignees pour `Profil`, `Organisation` et `Modeles de holons`, avec meme hauteur, entete plus lisible et petit visuel dedie pour mieux reperer chaque entree.

2026-07-01 : La popup de profil personnel a ete redecoupee en vrais onglets reutilisant le composant generique commun, avec un panneau `Profil actuel`, un formulaire `Profil specifique`, un formulaire `Profil general`, puis un onglet dedie a l edition des competences. Cet onglet affiche maintenant une liste compacte avec bouton `Editer` sur chaque competence et un unique editeur partage ouvert au besoin pour modifier ou ajouter une competence.

2026-07-01 : Le profil d organisation personnel est maintenant protege par un garde-fou SQL supplementaire pour la colonne `user_organization.image`, avec mise a jour du bootstrap Docker et un message d erreur AJAX un peu plus explicite si un enregistrement echoue encore.

2026-07-01 : Les dumps Docker de base `user_organization` ont aussi ete remis a niveau pour inclure directement `username`, `image`, `email`, `presentation` et `latlong`, afin qu un refresh complet reconstruise une base compatible sans dependre d un rattrapage ulterieur.

2026-07-01 : `adminEdit.php` sait maintenant generer un bundle de traduction a partir des labels, descriptions et placeholders declares dans les `dbObject`, puis les traduire au rendu sans deplacer la logique de langue dans les classes metier elles-memes.

2026-07-01 : Le centre de parametres OMO ouvert depuis la barre de gauche, ainsi que les ecrans `Admin du serveur` et `Modeles de holons`, reutilisent maintenant des bundles de traduction dedies avec helpers partages pour leurs titres, actions, etats vides, messages JS et retours JSON principaux.

2026-07-01 : Dans OMO, les ecrans principaux encore en dur du LMS et de l app `Documents` sont maintenant branches au mecanisme de traduction via des blocs `sourceLang` locaux et des helpers `t(...)` dedies par vue ou sous-panneau.

2026-07-01 : Les drawers et panneaux `Documents` couvrent maintenant aussi la traduction de l index, du detail, du deplacement, du partage et de l editeur de creation pour les principaux libelles, boutons, etats de chargement et messages visibles.

2026-07-01 : Dans le LMS OMO, les ecrans `creer / editer un parcours`, `editer une mission`, les gestionnaires de prerequis, missions, questions, devoirs et l affichage des packs utilisent maintenant le meme schema de bundle de traduction que les autres apps recentes.

2026-07-01 : Les endpoints secondaires `Documents` relies a la reecriture, la transcription, le resume et le deplacement, ainsi que les vues LMS `index` et `getMissionDetail`, ont ete completes pour reutiliser eux aussi des bundles de traduction locaux sur leurs messages, drawers et actions visibles.

2026-07-01 : Le mecanisme commun de traduction tient maintenant compte du parametre d URL `lang` avant de retomber sur le cookie ou la langue navigateur. Cela permet de recreer correctement les bundles manquants d une page lors d un test direct en `?lang=en` ou autre locale supportee.

2026-07-01 : La langue choisie depuis la topbar est maintenant aussi memorisee sur le compte utilisateur connecte via `user.parameters`, puis relue cote serveur avant le cookie navigateur. Les vues OMO, dont l index LMS, utilisent ainsi la langue du membre connecte meme sans parametre `lang`.

### Stabilite Generale

- 2026-07-01 : L editeur de mission permet maintenant de modifier aussi le nom du groupe stocke sur le lien parcours mission.

## 2026-06-30

2026-06-30 : La topBar OMO propose maintenant un bouton `Tension` avec un pictogramme eclair, a cote du bouton bug. Il ouvre une popup de saisie rapide pour enregistrer une tension de gouvernance partagee avec titre court, description libre et contexte holon modifiable.

2026-06-30 : Une nouvelle table `tension` et son `dbObject` associe ont ete ajoutes pour stocker ces besoins ouverts avec auteur, organisation, holon, dates et statut actif, de facon compatible avec le flux de migration SQL du projet.

2026-06-30 : La construction de l arborescence de holons pour les selects contextuels s appuie maintenant sur un cache de session par organisation, invalide automatiquement des qu une nouvelle entree apparait dans l historique de l organisation. Cette premiere mecanique est posee dans le helper commun des tensions pour pouvoir etre generalisee ensuite.

2026-06-30 : Dans la popup de creation de tension, le select de contexte n affiche maintenant que les holons utiles au membre courant: ses propres holons restent selectionnables, leurs ancetres restent visibles mais grises, et les autres branches sont masquees.

2026-06-30 : Dans l editeur LMS des missions, le champ `Nom du groupe` devient un `select editable`: il reste libre a la saisie, mais un bouton propose maintenant les noms de groupes deja utilises dans le parcours courant pour eviter les fautes de frappe. Le composant est partage dans la bibliotheque commune et documente dans la page de styleguide pour pouvoir etre reutilise ailleurs.

### Stabilite Generale

- 2026-06-30 : L editeur de mission permet maintenant de definir des prerequis entre missions d un meme parcours, avec ajout et retrait depuis l interface LMS.

- 2026-06-30 : Le bloc des prerequis dans l editeur de mission reprend maintenant la presentation visuelle de l editeur de parcours, avec cartes et picker harmonises.

- 2026-06-30 : L ouverture d un pack dans le LMS affiche maintenant ses parcours avec les memes cartes visuelles que la page d accueil, incluant image et progression.

- 2026-06-30 : La vue detail d un pack reutilise maintenant le meme ratio d image et le meme cercle de progression chiffre que les cartes du catalogue LMS.

## 2026-06-29

2026-06-29 : Le bootstrap PWA de OMO ne force plus une mise a jour du service worker a chaque rechargement, et ignore maintenant une seconde initialisation du meme script sur la page. Cela evite les boucles de rechargement observees en debug navigateur quand l option DevTools `Update on reload` est active.

2026-06-29 : Dans l interface de decision par consentement, les boutons de position sont maintenant presentes dans l ordre `Objection`, `Pas d objection`, `Pour`, avec une palette rouge, jaune-orange et verte, ainsi que les pictos `Faux`, `Amour` et `Vrai` pour rendre le choix plus lisible au premier coup d oeil.

2026-06-29 : La zone de parametrage du module de consentement reprend maintenant la meme presentation compacte que les modules `vote` et `jugement majoritaire`, avec un resume inline des reglages et un bouton d ouverture harmonise.

2026-06-29 : Les blocs `sourceLang` definis en tete des pages OMO, Choice, Calendrier, Documents, Decisions et popup profil ont ete relus pour remettre les accents, corriger plusieurs formulations francaises et supprimer quelques textes encore mal encodes.

2026-06-29 : Les droits de holon ne sont plus reserves aux seuls holons templates. L editeur classique des holons affiche maintenant un resume compact des droits deja attaches, avec un bouton `Editer` qui deploie le meme type de selection de portees pour attribuer ou retirer des permissions directement sur n importe quel holon modifiable.

2026-06-29 : Depuis le panneau `getOrg`, l action `Modifier` sur un template visible reouvre maintenant bien le template courant dans l editeur compact, au lieu de tomber sur un nouveau modele vide.

2026-06-29 : Les parcours LMS peuvent maintenant definir des prerequis vers d autres parcours simples de la meme organisation. Tant que ces prerequis ne sont pas termines a 100%, le parcours cible reste masque dans le catalogue et bloque en acces direct.

### LMS Et Parcours

2026-06-29 : Les prerequis LMS bloquent desormais l'ouverture du contenu sans vider la liste des parcours. Cela evite qu'un prerequis mal renseigne ou encore incomplet masque toute la vue, tout en gardant le controle d'acces au moment d'ouvrir le parcours.

2026-06-29 : Les parcours actuellement apportes par un pack rattache a l'organisation ne proposent plus d'action de detachement ou de suppression sur leur propre carte. L'interface et le backend demandent maintenant de detacher d'abord le pack parent pour eviter les incoherences.

2026-06-29 : Les editeurs de parcours voient maintenant aussi les parcours temporairement masques par des prerequis ou par une application desactivee. Ces cartes restent visibles en grise avec un indicateur de masquage, tandis que les utilisateurs standard continuent a ne voir que les parcours effectivement accessibles.

2026-06-29 : Les packs de parcours basculent maintenant vers un modele dynamique cote LMS: les parcours enfants ne sont plus materialises comme des rattachements directs a l'installation, mais resolus a la volee a partir des packs attaches. Les modifications d'un pack se repercutent ainsi automatiquement dans les organisations qui l'utilisent.

2026-06-29 : Dans le LMS, le mode admin d'organisation donne maintenant aussi les droits de creation et d'edition des parcours, meme si aucune structure de holons n'est encore en place pour porter explicitement ces permissions.

2026-06-29 : L'editeur de packs permet maintenant aussi de retirer un parcours deja ajoute depuis le menu `...`, et l'ordre defini dans le pack est mieux repris dans les affichages dynamiques du LMS.

2026-06-29 : L'editeur de parcours permet maintenant aussi de retirer une mission deja rattachee depuis le menu `...`, sans passer uniquement par le reordonnancement ou l'ajout.

### Stabilite Generale

- 2026-06-29 : Le retrait d un parcours depuis un pack nettoie maintenant aussi les anciens liens directs herites dans les autres organisations, pour eviter qu un enfant supprime du pack reste visible apres import.

- 2026-06-29 : Le catalogue d import LMS masque maintenant les parcours et packs dont l organisation proprietaire s est detachee, afin de ne plus proposer des contenus non maintenus.

- 2026-06-29 : Le catalogue d import LMS distingue maintenant visuellement les packs des parcours simples et affiche pour les packs leur nombre de parcours au lieu du nombre de missions.

## 2026-06-26

2026-06-26 : Dans le LMS integre de OMO, deux nouveaux droits de holon `CAN_CREATE_PARCOURS` et `CAN_EDIT_PARCOURS` pilotent maintenant la creation, l import, la suppression-detachement et l edition des parcours selon le contexte courant. Sans `edit`, les parcours importes de type pack sont masques et seuls les packs proprietaires restent visibles.

2026-06-26 : Le catalogue de droits sait maintenant distinguer les permissions `contextuelles` de celles purement `organisation`. Dans l editeur de holon, un droit non contextuel ne propose plus que `Toute l organisation`, et son calcul ne depend plus de l heritage par holon.

2026-06-26 : Dans l entree directe `/lms/`, les packs de parcours ne sont maintenant plus affiches du tout, ni dans le catalogue ni via une ouverture directe. Ils restent reserves a l interface LMS integree de OMO.

2026-06-26 : Le point d entree direct `/lms/` reprend maintenant beaucoup plus fidèlement la presentation de `/omo/api/lms/`: sections separees, packs de parcours, progression locale des visiteurs, et ouverture des packs vers leurs sous-parcours visibles. Il reste accessible hors OMO tout en affichant seulement les elements publics aux visiteurs ou aux non-membres, et tous les parcours aux membres de l organisation.

2026-06-26 : La topbar du `/lms/` direct propose maintenant aussi une connexion meme en visite publique, sans forcer un ecran de login tant qu au moins un contenu public peut etre affiche.

2026-06-26 : Le LMS sait maintenant creer des `packs` de parcours via le nouveau flag `ispack`. Un pack ne contient pas de missions mais d autres parcours simples appartenant a la meme organisation, et son editeur remplace donc la gestion des missions par une gestion de sous-parcours reordonnables.

2026-06-26 : Quand une organisation ajoute un pack a son LMS, les parcours qu il contient sont maintenant attaches automatiquement a cette organisation, meme s ils ne sont pas publics individuellement. Les parcours masques par une application desactivee restent invisibles, tandis que le pack lui-meme peut rester importable et servir de point d installation unique.

2026-06-26 : Dans la liste LMS, les parcours simples restent affiches en premier, puis les packs apparaissent dans une section separee plus bas. Ouvrir un pack affiche directement les parcours visibles qu il contient au lieu d une liste de missions.

2026-06-26 : L editeur LMS des parcours sait maintenant retrouver correctement l organisation proprietaire meme sur d anciens parcours dont `parcours.IDorganization` etait reste vide. Ces parcours redeviennent donc modifiables par leur organisation proprietaire, au lieu d etre bloques a tort comme imports externes.

2026-06-26 : La popup FAQ OMO sait maintenant rattacher une entree soit a l organisation courante via un holon, soit a un parcours LMS disponible dans cette organisation, avec une option `FAQ generique` reservee au mode super admin. L aide d une organisation peut ainsi melanger FAQ generiques, FAQ de holons et FAQ de parcours publics ou partages.

2026-06-26 : Les FAQ rattachees a un parcours LMS restent maintenant editables seulement par l organisation proprietaire du parcours, mais elles sont bien visibles dans toutes les organisations qui ont lie ce parcours dans leur LMS.

2026-06-26 : Les parcours LMS peuvent maintenant etre lies a une application OMO. Quand cette application est desactivee dans une organisation, le parcours et les FAQ rattachees a ce parcours disparaissent automatiquement dans cette organisation, y compris via un lien direct.

2026-06-26 : Dans l app `Calendrier` de OMO, l effet visuel estompe ne sert plus a opposer `holon courant` et `autre holon`: il distingue maintenant les reunions ou la personne courante est reellement concernee via son appartenance de contexte de celles qui restent seulement informatives.

2026-06-26 : Dans le resume personnel OMO, le bloc `Calendrier` s intitule maintenant `Mes prochaines reunions`, pour mieux refleter qu il liste avant tout les dates a venir de la personne courante.

2026-06-26 : La popup de recherche OMO declare maintenant explicitement son parametre `Organization` nullable dans `search_popup.php`, ce qui supprime l avertissement deprecation remonte par les versions recentes de PHP.

2026-06-26 : Les hash OMO des objets embarquent maintenant aussi leur mode d ouverture quand c est necessaire: `Documents` distingue la lecture `#documents-d12` de l edition `#documents-de12`, et `Decisions` distingue `voir`, `gerer` et `participer` avec des routes dediees. Un lien direct ou un retour navigateur reouvre donc bien la meme vue, sans retomber sur un drawer par defaut.

2026-06-26 : Le cache session des droits par organisation ne reste plus fige jusqu a reouverture: avant de reutiliser `permissionCacheByOrganization`, OMO compare maintenant son marqueur au dernier `history.id` actif de l organisation courante. Les droits ne sont recalcules que si une nouvelle entree d historique est apparue pour cette organisation, y compris apres une action d un autre utilisateur.

2026-06-26 : Dans la parametrisation OMO du `Vote simple`, le recap des reglages reprend maintenant une presentation plus proche du `Jugement majoritaire`: les options s affichent en lignes pleine largeur, le rappel `Autoriser les propositions pendant la consultation` y apparait aussi, et le bloc de ponderation occupe bien toute la largeur dans la popup de configuration.

2026-06-26 : Dans ce meme recap du `Vote simple`, le `mode de choix` est maintenant plus compact: au lieu d une ligne separee pour le maximum, il affiche directement `Une seule reponse` ou `Plusieurs reponses (max N)`.

2026-06-26 : Dans le resume personnel a droite de OMO, l app `Calendrier` remonte maintenant aussi les prochaines dates liees a la personne courante: dates d organisation, dates du holon d organisation, et dates des cercles ou roles ou cette personne est active, avec ouverture directe vers l evenement cible.

2026-06-26 : Le recap personnel de droite est maintenant invalide puis recharge correctement apres l enregistrement d un evenement dans l app `Calendrier`, ce qui evite de conserver un ancien cache apres creation ou modification.

2026-06-26 : Le filtre de ces dates reutilise maintenant directement la logique d appartenance des holons OMO, y compris pour les membres herites ou calcules dans les cercles, au lieu de reposer sur une deduction SQL plus limitee.

2026-06-26 : Dans ce meme recap, le bloc `Calendrier` suit maintenant aussi le contexte courant de l holarchie: au niveau organisation il reste global, mais dans un cercle, groupe ou role il se limite aux dates du holon courant et de ses descendants visibles.

2026-06-26 : La resolution du holon courant dans ce recap reutilise maintenant la meme verification que l app `Calendrier` via la racine structurelle, ce qui evite de perdre le contexte sur des holons derives qui ne portent pas directement `IDorganization`.

2026-06-26 : Dans le bloc `Team` du recap personnel, les celebrations sont maintenant limitees a trois cas ordonnes de facon previsible: nouveaux collaborateurs pendant 7 jours apres l arrivee, anniversaires professionnels pendant les 7 jours avant la date, et anniversaires personnels pendant les 7 jours avant la date.

2026-06-26 : Ce bloc `Team` suit maintenant aussi le contexte courant: dans un cercle, groupe ou role, il limite les anniversaires aux personnes visibles de ce contexte, au lieu de remonter tous les membres de l organisation.

2026-06-26 : L historique structurel OMO affiche maintenant les references de holons avec leur nom courant et leur type, par exemple `Tresorier (role)`, meme si le holon a ete renomme depuis l enregistrement. Les references de holons restent stockees sous forme de token type/id/libelle et deviennent cliquables dans le recap personnel et dans la popup d historique.

2026-06-26 : Dans cet historique, les references de holons templates invisibles restent affichees mais ne sont plus rendues cliquables, pour eviter des liens vers des elements non navigables.

2026-06-26 : Quand une reference d historique n est pas cliquable, elle n emprunte plus non plus le style visuel d un lien: elle reste simplement en gras.

2026-06-26 : Les references de holons dans l historique savent maintenant comparer le nom stocke a l epoque avec le nom actuel: elles peuvent afficher `anciennement ...` en cas de renommage, ou `supprime depuis` quand le holon n existe plus. Dans ce dernier cas, aucun lien n est propose.

2026-06-26 : Dans le resume `Decisions` de l espace personnel OMO, les lignes a `0` ne sont plus affichees. Le tri entre `consultations en cours` et `decisions a prendre` suit maintenant le statut reel du processus: `consultation` reste dans les consultations, et seule la phase `evaluation` remonte dans les decisions a prendre.

2026-06-26 : Les boutons `Ouvrir` des blocs de resume OMO peuvent maintenant forcer un scope de drawer a l ouverture. Depuis un cercle, groupe ou role, les blocs `Decisions`, `Documents`, `Calendrier` et `Team` ouvrent directement leur panneau en scope `descendants`, pour retrouver les elements listes dans le resume sans tomber sur une vue contextuelle vide.

2026-06-26 : Le bloc `Documents` du resume personnel reutilise maintenant la meme logique de chargement que l app `Documents` pour le scope `descendants`. Dans un holon non racine, il remonte donc aussi les documents visibles du holon courant et de ses descendants, y compris ceux partages a l organisation ou en public.

2026-06-26 : Dans l app `Documents` de OMO, le selecteur de tri distingue maintenant `Modification`, `Creation` et `Alphabetique`. On peut donc alterner entre un ordre chronologique par derniere activite et un ordre chronologique par date de creation, au lieu d un seul mode `Date`.

2026-06-26 : Quand le drawer `Documents` est deja ouvert dans OMO, un clic `Ouvrir` depuis le resume personnel avec un scope force ne recharge plus tout le drawer. L app bascule maintenant directement sa vue locale vers le scope demande, par exemple `descendants`, y compris en revenant d un hash detail vers `#documents`.

2026-06-26 : Dans le resume personnel OMO, le bloc `Documents - dernieres modifications` devient plus compact: chaque ligne affiche la date courte et le titre sur une meme ligne, avec une icone de visibilite a la place du libelle complet.

2026-06-26 : Dans l app `Decisions` de OMO, le filtre `Actif` ne remonte plus toutes les decisions simplement visibles. Il liste maintenant seulement les prises de decision non archivees ou la personne courante est reellement impliquee, comme auteur ou invite.

2026-06-26 : Depuis la racine organisationnelle de OMO, les boutons `Ouvrir` du resume personnel ne forcent plus un scope `descendants` inexistant. Ils basculent maintenant en `global`, qui y est equivalent, pour ouvrir correctement `Decisions`, `Documents`, `Calendrier` et `Team`.

2026-06-26 : Dans `Decisions`, un sous-holon n affiche plus les decisions purement rattachees a l organisation quand on est en scope `contextuel` ou `descendants`. Ces decisions sans holon restent reservees a la vue organisationnelle ou au scope `global`.

## 2026-06-25

2026-06-25 : Tous les e-mails systeme peuvent maintenant ajouter automatiquement un footer `Soutenir le projet sur Patreon` sur les instances ou Patreon est configure, mais ce rappel est omis des qu un compte Patreon connecte est implique comme expediteur logique ou destinataire du message.

2026-06-25 : Dans OMO, la leftbar et la popup `Gerer les applications` masquent maintenant automatiquement les apps dont la page cible n existe pas sur l instance courante, ce qui evite d afficher en prod des modules encore actifs seulement en test.

2026-06-25 : Dans OMO, les ouvertures de detail dans `Documents`, `Calendrier` et `Decisions` repoussent maintenant aussi un hash dedie par objet, avec support du format court `#documents-d12`, `#calendar-e12` et `#decision-d12`: un lien direct peut rouvrir l objet si l acces est autorise, et `back` ou `Fermer` reviennent a la liste de l app au lieu de laisser un drawer detail orphelin.

2026-06-25 : Dans l app `Equipe` de OMO, la liste contextuelle des membres d un cercle se base maintenant sur le meme helper que `getOrg.php`: elle re-affiche donc aussi les personnes remontees via les roles du cercle et via les liens de cercles specifiques, au lieu de se limiter aux seuls liens directs du cercle.

2026-06-25 : Dans la liste OMO des prises de decision, le menu `...` des cartes reste maintenant present apres avoir ouvert puis referme un scrutin: le rerendu via le composant partage rebranche aussi correctement les actions detaillees apres refresh.

2026-06-25 : Les exports OMO de prises de decision sans `gid` explicite n emportent maintenant plus seulement le bloc principal: les formats `CSV`, `JSON` et `XML` regroupent correctement tous les blocs actifs d un meme scrutin quand ils utilisent la meme methode.

2026-06-25 : Dans les parametres de bloc des scrutins OMO `Vote`, `Jugement majoritaire` et `Consentement`, une ponderation optionnelle des votes peut maintenant etre definie de facon generique avec une question et un petit editeur a lignes `coefficient + libelle`, incluant une base `1x` verrouillee, puis resumee dans le recapitulatif du bloc.

2026-06-25 : Dans les parcours de participation `Vote simple` et `Jugement majoritaire`, les participants peuvent maintenant choisir leur coefficient de ponderation via un selecteur segmente. Les resultats s affichent par defaut en version ponderee, avec une case a cocher par bloc pour reveler en dessous la comparaison non ponderee.

2026-06-25 : Un script SQL de demo local permet maintenant d injecter deux scrutins termines dedies aux tests de ponderation, l un en `Vote simple` et l autre en `Jugement majoritaire`, avec des participants de poids differents pour verifier visuellement les ecarts entre resultats ponderes et non ponderes.

2026-06-25 : Dans les resultats OMO de `Jugement majoritaire`, la comparaison `non ponderee` recompte maintenant bien une reponse pour une reponse, sans reutiliser par erreur l echelle interne de ponderation. Le script SQL de demo associe montre aussi une palette de mentions plus variee pour mieux lire les barres.

2026-06-25 : Dans les resultats OMO `Vote simple`, la vue principale applique maintenant bien les poids quand la ponderation est active. Dans `Jugement majoritaire`, les cartes separent aussi desormais le nombre brut de mentions et leur poids cumule, pour eviter de confondre `6 votes` avec un total pondere comme `2.5`.

2026-06-25 : Les blocs de comparaison `resultat non pondere` dans `Vote simple` et `Jugement majoritaire` restent maintenant vraiment masques tant que leur case n est pas cochee, y compris apres rerendu dynamique.

2026-06-25 : Dans l editeur de ponderation des votes, la ligne fixe `1x` reste verrouillee mais le badge visuel `Base 1x` a ete retire pour alleger l interface.

2026-06-25 : Dans ce meme editeur, le premier champ numerique verrouille de la ligne `1x` affiche maintenant `Reference` au lieu de `Coefficient`, pour mieux distinguer la base neutre des autres valeurs.

2026-06-25 : Les reglages de ponderation des votes se replient maintenant comme un petit accordion: seule la case d activation reste visible tant que la ponderation est desactivee. Dans le `Jugement majoritaire`, une case `Redefinir les mentions` masque ou revele de la meme facon l edition avancee de l echelle.

2026-06-25 : Dans cette edition des mentions du `Jugement majoritaire`, les libelles techniques `Mention 1`, `Mention 2`, etc. sont maintenant remplaces visuellement par `Mention` suivi d un petit rond colore reprenant la palette de la mention.

2026-06-25 : Dans les scrutins OMO deja prets mais pas encore termines, le menu `...` propose maintenant `Imprimer les codes QR`, avec une page imprimable qui genere un QR individuel par participant a partir du meme lien direct que celui envoye par e-mail.

2026-06-25 : Cette planche QR de scrutin met maintenant aussi le titre du scrutin, l organisation, l auteur et les dates utiles directement sur chaque carte, tout en forcant une vraie grille compacte d impression pour tenir au moins quatre QR sur une page A4.

2026-06-25 : Les fiches QR de scrutin adoptent maintenant une composition verticale type `A6`: QR en haut, informations participant en dessous, puis un bloc unique `Organisateur` qui regroupe organisation, contexte et auteur, sans afficher le statut temporaire du scrutin.

2026-06-25 : Quand un scrutin QR utilise le holon racine de type `organisation`, le bloc `Organisateur` masque maintenant aussi ce contexte s il reprend deja le meme libelle que l organisation, pour eviter tout doublon visuel.

### Decisions OMO

2026-06-25 : Le menu `...` des scrutins proposes aux gestionnaires offre maintenant un export par mode de prise de decision. Une popup permet de choisir entre `CSV`, `JSON` et `XML`, avec une entree `PDF` deja visible mais laissee inactive pour la suite. Chaque mode (`vote`, `majority_judgment`, `consent`) genere son propre contenu d export dans son dossier de module, avec un `CSV` enrichi pour la reimportation minimale, et des `JSON/XML` resserres autour d un blueprint du scrutin et de ses resultats.

2026-06-25 : La creation d une nouvelle prise de decision peut maintenant repartir d un fichier d export `CSV`, `JSON` ou `XML`. L import reconstruit la structure globale du processus et de ses blocs en dispatchant chaque bloc vers le module cible (`vote`, `majority_judgment`, `consent`), sans jamais reimporter les participants, invitations, reponses ou resultats.

### LMS Et Parcours

2026-06-25 : Dans le LMS integre a OMO, les cartes de parcours proposent maintenant une action de suppression ou de detachement selon le contexte. Une previsualisation annonce d'abord si l'action va seulement detacher le parcours ou le supprimer definitivement. Un parcours importe depuis une autre organisation ne peut jamais etre supprime par l'organisation courante: il est seulement detache. La suppression retire d'abord le rattachement a l'organisation courante, puis efface vraiment le parcours et ses missions, questions et devoirs devenus orphelins; si le parcours est encore utilise ailleurs, il est seulement detache sans casser les autres organisations qui l'ont importe.

## 2026-06-24

2026-06-24 : Avant connexion, la popup FAQ bascule maintenant automatiquement sur la portee `Global` quand aucun contexte organisation/holon n est disponible, ce qui re-affiche bien les FAQ generiques non rattachees a une organisation ou a un holon.

2026-06-24 : Depuis la topbar OMO sans contexte d organisation, le lien `Tutoriels` ouvre maintenant un catalogue public de parcours `isbasic`. Les cartes LMS et le viewer associe conservent ce mode `basic` sur leurs appels AJAX pour permettre aussi l ouverture des tutos hors orga.

2026-06-24 : Dans ce catalogue public LMS, la liste des missions anonymes recalcule maintenant correctement les dependances sans erreur SQL, y compris quand aucune mission n a encore ete terminee puis apres les premieres progressions locales.

## 2026-06-23

2026-06-23 : Le stockage LMS des `Questions` est maintenant explicitement separe du stockage `FAQ`: les migrations et le seed Docker creent des tables dediees `question`, `question_choice`, `mission_question` et `user_question_response` sans jamais renommer ni recycler les tables `faq*`.

2026-06-23 : L ancienne migration `2026-05-01-lms-questions.sql` est maintenant neutralisee: elle ne renomme plus `faq`, `faq_choice`, `mission_faq` ni `user_faq_response` vers les tables LMS `question*`, ce qui protege les bases DEV/PROF ou la FAQ reste stockee separement.

2026-06-23 : Une migration de rattrapage recree maintenant la table `faq` si une ancienne base locale n a garde que `question`, puis recopie automatiquement les entrees non rattachees aux missions LMS pour restaurer le contenu FAQ perdu apres l ancien renommage.

2026-06-23 : La popup FAQ ne plante plus si la base cible n a pas encore de table `faq`: elle s ouvre avec un message explicite, masque l ajout impossible, et attend simplement que les migrations soient appliquees.

2026-06-23 : La classe `FAQ` degrade maintenant proprement son tri sur les bases plus anciennes: si les colonnes `displayorder` ou `updated` manquent encore, les listes FAQ utilisent un ordre compatible au lieu de provoquer une erreur SQL.

2026-06-23 : Dans le LMS OMO, un parcours importe depuis une autre organisation n expose plus l action `Editer` et toute tentative directe d ouverture ou de sauvegarde est maintenant refusee cote serveur: seule l organisation proprietaire peut modifier son parcours.

2026-06-23 : Les editeurs OMO qui utilisent les widgets `sized-image-field` et `simple-html-field` attendent maintenant explicitement que leurs scripts AJAX soient prets avant le premier rendu. Les loaders d image de logo et de banniere apparaissent donc correctement des la premiere ouverture du panneau.

2026-06-23 : Dans l editeur OMO des holons de type organisation, la reouverture d un holon existant recharge maintenant correctement son nom, ses proprietes locales et son statut de partage comme modele, au lieu d afficher un formulaire vide de type `Nouveau`.

2026-06-23 : Les champs image recadrables de l editeur OMO attendent maintenant la fin effective du recadrage avant l envoi du formulaire. Les illustrations de holons et de modeles d organisation ne se perdent plus quand on valide juste apres avoir choisi ou ajuste une image.

2026-06-23 : Dans la grille LMS OMO, la carte d ajout de parcours propose maintenant deux entrees distinctes `Nouveau` et `Importer`, avec un drawer de catalogue pour rattacher rapidement a l organisation courante un parcours deja marque `public` ou `basic`.

2026-06-23 : La classe `DecisionProcess` expose maintenant correctement sa couche de visibilite partagee, avec compatibilite sur le champ legacy `visibility_type`, ce qui evite les fatals sur l espace personnel et re-aligne les ecrans `Decisions` avec les helpers de visibilite attendus.

2026-06-23 : Dans l editeur interne des missions du LMS OMO, les listes de devoirs et de questions peuvent maintenant etre reordonnees en glisser-deposer, avec sauvegarde immediate de l ordre dans `mission_homework.position` et `mission_question.position`.

2026-06-23 : Les formulaires rendus par `adminEdit.php` initialisent maintenant correctement les champs `html` avec un vrai editeur HTML Summernote Lite, y compris dans les drawers LMS charges dynamiquement, au lieu d afficher un simple textarea brut.

2026-06-23 : Dans la grille LMS OMO, la carte `Nouveau parcours` est maintenant rendue apres les parcours existants, pour garder d abord la liste du contenu deja disponible.

2026-06-23 : Cette meme grille separe maintenant les parcours a faire et les parcours termines: les elements a 100% passent sous une ligne de separation dans une section dediee `Parcours termines`, avec un rerangement JS complementaire pour les progressions anonymes stockees localement.

2026-06-23 : Le drawer global de la topbar traite maintenant explicitement le mode `iframe` sans scroll vertical parasite: le body du drawer passe en overflow masque dans ce cas, et l iframe remplit la zone utile sans declencher d ascenseur inutile.

2026-06-23 : Dans l editeur de parcours LMS OMO, le champ `Public` n apparait maintenant que si le mode admin d organisation est effectivement active, tandis que `Basic` reste reserve au mode super admin actif, avec controle miroir cote sauvegarde pour ignorer tout POST forge sans droit ni mode ouvert.

### Recherche, FAQ Et Outils Transverses

2026-06-23 : La recherche de topbar couvre mieux plusieurs applications et repose sur une base plus solide. La FAQ prend mieux en charge les votes, la mise en valeur des questions utiles, et un triple filtre `contextuel` / `descendants` / `global` aligne sur les autres visibilites OMO. Les icones de scope ont aussi ete remplacees dans les toggles partages et etendues au mode `descendants`. Les FAQ restent maintenant consultables meme quand une organisation n'a pas de holarchie, en retombant proprement sur les FAQ portees par l'organisation. L'app `Team` reprend maintenant le meme selecteur pour naviguer entre membres du holon courant, du sous-arbre, ou de toute l'organisation, avec une transition de curseur plus fluide comme dans `Calendrier` et `Decisions`, ainsi qu'une vue compacte pour balayer rapidement `nom / prenom / telephone / e-mail`. Plusieurs elements partages ont aussi ete harmonises pour limiter les incoherences entre modules.

## 2026-06-22

2026-06-22 : Dans l editeur OMO des templates de holons, la zone d edition des proprietes replie maintenant correctement `Nom` et `Format` l un sous l autre quand le panneau devient etroit sur mobile ou petit ecran.

2026-06-22 : Dans la popup `Signaler un bug` de OMO, la connexion Patreon recharge maintenant automatiquement le contenu du formulaire des la fin du parcours OAuth, sans devoir fermer puis rouvrir la fenetre.

2026-06-22 : Les apps OMO `Calendrier`, `Decisions` et `Documents` proposent maintenant aussi une portee intermediaire `Descendants`, entre `Contextuel` et `Global`, pour afficher le holon courant avec tout son sous-arbre sans remonter a toute l organisation.

2026-06-22 : Les prises de decision disposent maintenant elles aussi d une visibilite explicite dans `decision_process`, editable dans les ecrans de creation et de modification, appliquee aux acces app, et affichee dans la liste OMO par une petite icone a cote du titre.

2026-06-22 : Dans l app `Equipe` de OMO, le resume statistique du header laisse maintenant place a un bouton `Ajouter un membre` quand le contexte courant autorise bien la permission de holon `CAN_ADD_MEMBER`, avec ouverture de la meme popup que depuis la leftbar et rafraichissement du drawer apres ajout.

2026-06-22 : Dans l app Calendrier OMO, un double-clic sur un jour ou sur une plage horaire en vue semaine/jour ouvre maintenant directement le drawer de creation d evenement, pre-rempli a la date ou a l heure visee, tout en restant desactive sans permission de creation.

2026-06-22 : Dans la liste `Documents` de OMO, la visibilite de chaque element s affiche maintenant par une petite icone inline a cote du titre, avec le libelle complet conserve en tooltip.

2026-06-22 : La FAQ globale embarque maintenant une vingtaine d entrees utilisateur pretes a l emploi, centrees sur l aide, la recherche, les drawers OMO, les documents, Memo, les decisions, le calendrier, les permissions de creation et la carte publique des organisations.

## 2026-06-21

2026-06-21 : L ancien listing racine `memo.php` est maintenant remplace par une vraie app `/memo/` avec authentification partagee, liste de tous les documents dont l utilisateur est l auteur, tous holons confondus, et ouverture du detail dans un drawer interne de style OMO. Les liens Telegram historiques avec code d acces restent servis via une vue detail dediee.

2026-06-21 : Cette nouvelle app `/memo/` reprend maintenant aussi les controles visuels de l app `Documents` de OMO pour basculer entre tri `Date / Alphabetique` et densite `Detail / Compact`, avec un rerendu local de la liste dans le meme esprit.

2026-06-21 : Les documents affiches dans `/memo/` proposent maintenant aussi une action `Editer` via un menu `...`, avec ouverture du formulaire OMO dans un drawer interne pour retrouver un parcours proche du module `Documents`.

2026-06-21 : Le bot Telegram de memo envoie maintenant ses messages et boutons via des requetes JSON explicites en `UTF-8`, ce qui fiabilise l affichage des accents et limite les problemes de mojibake dans les conversations.

2026-06-21 : Les documents `memo` sans contexte d organisation peuvent maintenant etre re-edites par leur auteur depuis `/memo/`, tandis que les documents deja classes continuent d appliquer les droits de leur contexte d organisation habituel.

## 2026-06-20

2026-06-20 : Le bot Telegram de memo filtre maintenant les destinations de classement selon la permission de holon `CAN_CREATE_DOCUMENT`: le bouton `Terminer ici` disparait sans droit, seuls les roles et sous-niveaux qui menent recursivement vers une destination autorisee restent proposes, et le callback de classement refuse aussi un emplacement forge sans autorisation.

2026-06-20 : Dans ce meme parcours Telegram, les boutons de suppression passent en `danger`, `Terminer ici` en `success` et les destinations de classement en `primary` quand le client Telegram supporte ces styles.

## 2026-06-19

2026-06-19 : Les modifications de templates de holons alimentent maintenant aussi l historique `dbObject history`, avec le detail des champs modifies, des proprietes et des changements de droits associes.

2026-06-19 : Les templates de holons peuvent maintenant recevoir quatre nouveaux droits de creation dans leur catalogue de permissions: fichiers, prises de decision, dates et FAQ. La base de donnees, le seed Docker et l editeur OMO des templates restent synchronises sur ce nouveau catalogue.

2026-06-19 : La popup FAQ OMO utilise maintenant aussi la permission de holon `CAN_CREATE_FAQ` pour afficher ou non l action `Ajouter une question`, avec le meme controle cote sauvegarde pour empecher un POST direct sans droit.

2026-06-19 : Les actions de creation `Document`, `Evenement` et `Prise de decision` suivent maintenant aussi leurs permissions de holon dediees dans les boutons d interface et dans les points d entree serveur de creation.

## 2026-06-18

2026-06-18 : La homepage racine peut maintenant afficher une carte publique des organisations OMO, alimentee uniquement par les champs explicitement exposes comme lisibles sans connexion dans les `dbObject`.

2026-06-18 : Les organisations OMO peuvent maintenant enregistrer un emplacement geographique facultatif dans leurs parametres, y compris des la creation, avec stockage en base et saisie latitude/longitude reutilisant le champ cartographique partage.

2026-06-18 : Dans les drawers OMO qui proposent le switch `Contextuel / Global`, le libelle passe maintenant a deux icones plus compactes sur mobile, tout en gardant le texte complet sur les largeurs plus confortables.

2026-06-18 : Dans les drawers OMO, les boutons de tri `Temporel / Alphabetique` utilisent aussi des icones dediees sur mobile, pour alleger les entetes sans changer le rendu desktop.

2026-06-18 : Dans ces memes drawers OMO, les bascules `Detail / Compact` affichent maintenant aussi des icones `cartes / liste` sur mobile pour compacter encore l entete.

2026-06-18 : Sur mobile, les switches `Contextuel / Global`, tri et densite restent maintenant regroupes sur une meme ligne dans les entetes de drawers OMO quand la largeur reduite le permet, au lieu de passer systematiquement l un au dessus de l autre.

2026-06-18 : Le calendrier OMO suit maintenant la meme logique sur mobile: le switch `Contextuel / Global` reste sur la meme ligne que le selecteur de vue quand la largeur le permet, sans changer le segmented `Jour / Semaine / Mois / Liste`.

2026-06-18 : Sur mobile, les actions de creation dans `Documents`, `Decisions` et `Calendrier` sont maintenant reduites a un bouton icone ancre dans le coin haut droit du header, au lieu d occuper une ligne complete.

2026-06-18 : Dans le calendrier OMO, le selecteur `Mois / Semaine / Jour / Liste` est maintenant remplace sur mobile par des icones `31 / 7 / 1 / liste`, pour reduire encore sa largeur sans changer le comportement du segmented.

2026-06-18 : Le bouton mobile de creation ancre en haut a droite utilise maintenant une forme dediee plus propre, avec seul l angle bas gauche arrondi et sans les effets visuels trop generiques du bouton principal classique.

2026-06-18 : Dans `Documents` et `Decisions`, ce bouton mobile de creation force maintenant explicitement sa largeur et sa forme dediee pour ne plus recuperer l apparence pleine largeur des boutons responsives du header.

2026-06-18 : Le meme bouton mobile de creation s ancre maintenant sur le meme repere de header dans `Documents`, `Decisions` et `Calendrier`, avec rayon force uniquement en bas a gauche pour un rendu uniforme.

2026-06-18 : Sur mobile, les fleches de navigation `precedent / suivant` du calendrier restent maintenant sur la meme ligne que le titre de periode, avec une largeur tres compacte centree sur la fleche pour eviter une ligne supplementaire.

2026-06-18 : En dessous d une faible hauteur d ecran, par exemple sur telephone en paysage, les effets `sticky` des drawers OMO sont maintenant desactives pour laisser plus de place au contenu et eviter qu une entete occupe presque toute la hauteur utile.

2026-06-18 : Les variantes compactes a icones dans les entetes de drawers OMO s activent maintenant des `1024px` de largeur et pas seulement sur tres petit mobile, afin de mieux convenir aux vues en colonnes plus etroites.

2026-06-18 : Dans OMO, les drawers ouverts depuis la leftbar laissent maintenant un petit espace libre au niveau du separateur entre panneaux, ce qui permet de garder la barre de redimensionnement accessible meme quand un module est ouvert.

2026-06-18 : La page publique `decision/access` utilise maintenant toute la hauteur disponible sur mobile, ce qui recolle bien la navigation `Infos / Scrutin` en bas de l ecran sans bande vide residuelle.

2026-06-18 : L ecran public `Recevoir mon acces personnel` du module `Decisions` est maintenant presente dans une carte centree avec largeur limitee, pour un rendu plus propre et plus lisible dans la zone principale.

2026-06-18 : Sur ce meme ecran public, le bloc `Contacter l organisateur` est maintenant compact et pousse en bas du panneau principal tout en restant visible sans scroll supplementaire quand la hauteur disponible le permet.

2026-06-18 : Sur le hub OMO, la carte de creation d organisation est maintenant reservee aux profils ayant connecte Patreon. Les autres profils voient a la place une carte de connexion Patreon avec visuel dedie en pleine largeur, applique directement en fond CSS sur le bandeau de la carte d action, puis le hub se recharge automatiquement une fois la connexion terminee.

2026-06-18 : Le formulaire de creation d organisation masque maintenant le bloc de stockage documentaire Nextcloud tant que l organisation n existe pas encore. Ce parametrage reste visible uniquement en mode modification.

2026-06-18 : Le nom court et le domaine d une organisation sont maintenant reserves aux profils Patreon eligibles cote interface et cote sauvegarde. Sans ce niveau d acces, les champs restent visibles mais grises avec un message indiquant que cette option est reservee aux associations et aux organisations.

### Interface Et Theme

2026-06-18 : L apparence du site a ete unifiee autour d une palette OMO commune, avec gestion plus claire du mode clair, du mode sombre et de plusieurs variantes de couleur comme `turquoise` et `Ocean Blue`. Le menu profil propose maintenant des reglages plus compacts pour la langue et le theme, tandis que les entetes, panneaux, avatars et composants partages sont plus coherents d une page a l autre.

2026-06-18 : Les listes structurees reutilisent aussi mieux leur composant commun, avec des titres de groupe plus discrets et une separation visuelle plus legere entre les sections.

2026-06-18 : Les palettes de couleur sont maintenant mieux separees, avec un fichier CSS dedie par variante, pour faciliter l ajout de futurs themes sans alourdir un seul gros fichier central.

### Decisions OMO

2026-06-18 : Les entetes de regroupement par date y sont aussi desormais plus coherents entre les differents modes d affichage, avec un rendu partage base sur le composant generique.

## 2026-06-17

### Decisions OMO

2026-06-17 : Le module `Decisions` a ete fortement enrichi. La navigation est plus souple, les listes sont plus lisibles, les vues memorisent mieux les preferences de consultation, et les resultats de vote sont plus clairs. Le `Jugement majoritaire` est aussi devenu plus parametrable, avec une echelle plus flexible et une presentation plus homogene.

### Invitations Et Participation

2026-06-17 : La gestion des invitations a ete simplifiee et rendue plus robuste. Il est maintenant plus facile d ouvrir un scrutin a la participation sans invitation, de suivre les personnes ajoutees via un lien public, de gerer les acces par code ou par lien personnel, et de retrouver clairement qui participe vraiment au scrutin.

### Pages Publiques Et Partagees

2026-06-17 : Les pages publiques de participation et de partage ont ete harmonisees avec le reste d OMO. Elles reprennent une topbar commune, une aide mieux structuree, une navigation mobile plus propre, et des panneaux d information plus lisibles. Les comportements d accordeon, les entetes et les liens publics ont aussi ete affines pour etre plus naturels a utiliser.

### Documents Et Espace Personnel

2026-06-17 : Le module `Documents` a gagne en lisibilite et en souplesse, autant pour le rangement que pour l edition et le partage. En parallele, la page d accueil OMO peut maintenant afficher un espace personnel plus utile, adapte aux applications actives de l organisation.

### Acces, Authentification Et Admin

2026-06-17 : La gestion des acces a ete amelioree a plusieurs niveaux: demandes d acces a une organisation, modes admin, connexions plus souples selon le contexte, reinitialisation et gestion du mot de passe, ainsi qu un environnement local plus simple a administrer pour les tests et la configuration.

### Calendrier, CardDAV Et CalDAV

2026-06-17 : Le calendrier OMO devient plus exploitable au quotidien avec plusieurs vues, une edition plus simple et un comportement plus stable. En complement, des points d entree CardDAV et CalDAV ont ete poses pour preparer les usages de synchronisation avec des outils externes.

### Stabilite Generale

2026-06-17 : Une partie importante du travail a aussi porte sur la fiabilite: meilleurs comportements apres recharge, correction de blocages silencieux, meilleure compatibilite des pages selon le contexte, et remise en coherence de certaines bases locales ou de demonstration pour eviter des erreurs au redemarrage.

## 2026-06 Vue D Ensemble

Le projet a avance sur quatre grands axes: une interface plus coherente, un module `Decisions` beaucoup plus abouti, un meilleur confort sur les pages publiques et partagees, et une base plus solide pour les outils transverses comme l authentification, le calendrier, la FAQ ou la recherche.

- Visio : suppression des reunions par leur proprietaire et reglages par icones dans deux blocs membres et invites.

- Visio : icones compactes, blocs de largeur naturelle empiles sur mobile, cadenas commun aux deux groupes et infobulles explicitant chaque statut.

- Visio : actions alignees aux reglages, capsule organisation coloree et description des salles (apercu tronque dans la liste et texte complet a la connexion). Migration 2026-11-06-06 requise.

- Visio : nom et organisation sur une ligne en proportions 2/3 et 1/3 dans le formulaire, description en dessous sur toute la largeur.

- Visio : connexion OMO2 et acces invite regroupes sur une ligne, avec le libelle Rejoindre comme invite.

- Visio : connexion sur URL de base avec adresse e-mail complete, sans suffixe de domaine de l organisation par defaut.

- Visio : titre de la salle transmis a Jitsi des l ouverture pour remplacer l identifiant technique sur l accueil.

- Visio : titre et bouton de creation de reunion alignes sur une meme ligne.

- Visio : hauteur du bouton de creation harmonisee avec le champ du titre.

- Visio : bouton de creation mis en valeur avec la couleur principale.

- Visio : la video grandit avec le defilement jusqu a remplir la fenetre ; les informations sont placees avant la video.

- Visio : apercu initial ajuste a la place disponible en bas de fenetre, au ratio de l ecran, puis agrandissement proportionnel au defilement.

- Visio : hauteur minimale de la video fixee a 360 pixels pendant l agrandissement.

- Visio : retrait du message de chargement persistant et reduction de l espace avant la video ; les erreurs et la fin d appel restent visibles.

- Visio : bouton pour recharger la page et rejoindre de nouveau apres la fin d appel.

- Visio : bouton de reconnexion aligne sur la meme ligne que le message de fin d appel.

- Visio : invitations copiees dans Jitsi dirigees directement vers /visio/ grace au domaine d invitation personnalise et au code public de la salle. Reconstruction du frontend Jitsi requise.

- Visio : versionnement de la configuration Jitsi pour renouveler le cache des liens d invitation.

- Visio : prototype local de suivi du trafic JVB par createur et organisation dans common/admin/stats.php, avec periode, regroupement et etat de collecte. Releves toutes les 30 secondes, volumes minimaux observes (hors P2P et fins de connexion non observees). Migration 2026-11-07-01 et collecteur prive documentes dans docker/jitsi/TRAFFIC-MONITORING.md.

- Conditions generales (07.11.2026) : ajout de la politique de consommation visio sans quota actuel, evolution selon les ressources avec information prealable, et suivi du trafic attribue au createur et a l organisation de la salle.

- Visio : creation reservee aux contributions Patreon personnelles ou organisations eligibles ; choix organisation obligatoire et filtre sans contribution personnelle. Les salles devenues ineligibles sont grisees et leurs anciens liens affichent un message explicite pour tous, sans acces Jitsi. Les invites restent admis dans les salles actives sans contribution. Verification aux nouvelles connexions selon le statut Patreon synchronise.

- VPS Jitsi (07.11.2026) : frontal reconstruit et deploye avec domaine d invitation direct beta.opengov.tools/visio et URL de configuration versionnee. Sondes Jicofo et Videobridge controlees ; publication OMO et collecteur de trafic distincts.

- Visio : les controles de contribution sont desactives lorsque Patreon est entierement non configure sur le serveur ; organisation facultative, toutes les organisations membres disponibles et anciennes salles actives. Une configuration partielle conserve les controles.

- Visio : correction de la detection Patreon en local ; les adresses de connexion et autres valeurs de routage seules n activent plus les controles sans identifiant client ni secret OAuth.

- Visio : retrait du lien Etat du service de la page des reunions.

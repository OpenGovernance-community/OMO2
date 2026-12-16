<?php
	namespace dbObject;


	class Holon extends DbObject
	{
        protected static function uiMessageSourceLang(): array
        {
            return [
                'vous_n_avez_pas_le_droit_de_gerer_le_statut_admin_dans_ce_contexte' => ['text' => 'Vous n\'avez pas le droit de gérer le statut admin dans ce contexte.', 'context' => 'Validation or action feedback for holon.'],
                'le_membre_ou_le_contexte_est_invalide' => ['text' => 'Le membre ou le contexte est invalide.', 'context' => 'Validation or action feedback for holon.'],
                'le_dernier_admin_de_l_organisation_ne_peut_pas_etre_retire' => ['text' => 'Le dernier admin de l\'organisation ne peut pas être retiré.', 'context' => 'Validation or action feedback for holon.'],
                'la_connexion_a_la_base_de_donnees_est_indisponible' => ['text' => 'La connexion à la base de données est indisponible.', 'context' => 'Validation or action feedback for holon.'],
                'aucune_mise_a_jour_necessaire' => ['text' => 'Aucune mise à jour nécessaire.', 'context' => 'Validation or action feedback for holon.'],
                'vous_n_avez_pas_le_droit_de_modifier_ce_contexte' => ['text' => 'Vous n\'avez pas le droit de modifier ce contexte.', 'context' => 'Validation or action feedback for holon.'],
                'droit_de_retrait_insuffisant_dans_un_contexte_descendant' => ['text' => 'Droit de retrait insuffisant dans un contexte descendant.', 'context' => 'Validation or action feedback for holon.'],
                'vous_n_avez_pas_le_droit_d_ajouter_un_membre_dans_ce_contexte' => ['text' => 'Vous n\'avez pas le droit d\'ajouter un membre dans ce contexte.', 'context' => 'Validation or action feedback for holon.'],
                'l_organisation_liee_a_cet_espace_est_introuvable' => ['text' => 'L\'organisation liée à cet espace est introuvable.', 'context' => 'Validation or action feedback for holon.'],
        'admin_maximum' => ['text' => 'Ce rôle ne peut pas avoir plus de {count} administrateur(s).', 'context' => 'Translated interface feedback with named interpolation variables.'],
        'admin_minimum' => ['text' => 'Ce rôle exige au moins {count} administrateur(s) avant de pouvoir ajouter un membre.', 'context' => 'Translated interface feedback with named interpolation variables.'],
        'admin_minimum_denied' => ['text' => 'Ce rôle exige au moins {count} administrateur(s) avant de pouvoir ajouter un membre, et vous ne pouvez pas désigner cet administrateur.', 'context' => 'Translated interface feedback with named interpolation variables.'],
        'admin_member_minimum' => ['text' => 'Cet administrateur ne peut pas devenir membre tant que le rôle ne compte pas au moins {count} administrateur(s).', 'context' => 'Translated interface feedback with named interpolation variables.'],
        'admin_removal_minimum' => ['text' => 'Ce retrait laisserait moins de {count} administrateur(s) alors que ce rôle compte encore des membres. Nommez ou conservez un administrateur avant ce retrait.', 'context' => 'Translated interface feedback with named interpolation variables.'],

                'copy.le_membre_ne_peut_pas_etre_retire_de_ce_contexte' => ['text' => 'Le membre ne peut pas être retiré de ce contexte.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
                'copy.les_liens_du_membre_ne_peuvent_pas_etre_verifies' => ['text' => 'Les liens du membre ne peuvent pas être vérifiés.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
                'copy.le_membre_ne_peut_pas_etre_retire_de_l_organisation' => ['text' => 'Le membre ne peut pas être retiré de l’organisation.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
                'copy.l_invitation_ne_peut_pas_etre_annulee' => ['text' => 'L’invitation ne peut pas être annulée.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
                'copy.les_portees_des_documents_lies_a_ce_membre_n_ont_pas_pu_etre_mises_a_j' => ['text' => 'Les portées des documents lies à ce membre n\'ont pas pu être mises à jour.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
                'copy.impossible_de_mettre_a_jour_les_documents_de_cette_personne' => ['text' => 'Impossible de mettre à jour les documents de cette personne.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
                'copy.les_contraintes_d_admins_ne_sont_pas_respectees' => ['text' => 'Les contraintes d’admins ne sont pas respectées.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
                'copy.le_statut_admin_demande_n_a_pas_pu_etre_memorise' => ['text' => 'Le statut admin demande n\'a pas pu être mémorisé.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
                'copy.l_ajout_en_attente_n_a_pas_pu_etre_finalise' => ['text' => 'L\'ajout en attente n\'a pas pu être finalisé.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
                'copy.le_statut_admin_n_a_pas_pu_etre_enregistre' => ['text' => 'Le statut admin n\'a pas pu être enregistré.', 'context' => 'Interface text in class/dbobject/holon.class.php'],
    ];
        }

	    public static function tableName()
		{
			return 'holon'; // Nom de la table correspondante
		}	

		public static function handleUserDeparture($organizationId, $userId, $ghostUserId)
		{
			return self::execute(
				'UPDATE holon SET IDuser = :ghost_user_id WHERE IDorganization = :organization_id AND IDuser = :user_id',
				array('ghost_user_id' => (int)$ghostUserId, 'organization_id' => (int)$organizationId, 'user_id' => (int)$userId)
			);
		}

		// Defini le contenu de la table
		public static function rules()
		{
			return [
				[['id'], 'required'],				// Champs obligatoires
				[['id', 'admin_min', 'admin_max'], 'integer'],
				[['name','nomcomplet','templatename','accesskey','time_budget_recurrence','money_budget_recurrence'], 'string'],			// Texte libre
				[['time_budget_hours','money_budget'], 'float'],
				[['icon'], 'sizedimage'],			// Images illustratives
				[['datecreation','datemodification','archived_at'], 'datetime'],	// Date avec precision des heures
				[['IDuser','IDtypeholon','IDholon_parent','IDholon_template','IDorganization','IDholon_org'], 'fk'],				// Cle etrangeres
				[['lockedname','lockedicon','lockedadminmin','lockedadminmax','adminminoverride','adminmaxoverride','active','visible','mandatory','unique','link','adminparent'], 'boolean'],				// Cle etrangeres
				[['color', 'color_unassigned'], 'color'],				// Couleur au format hexadecimal
				[['parameters'], 'parameters'],
				[['id'], 'safe'],								// Champs proteges (n'apparaissent pas dans les formulaires)
			];
		}

		// Defini les labels standarts pour cet objet, affiches dans les formulaires automatiques
		public static function attributeLabels()
		{
			return [
				'id' => 'ID',
				'name' => 'Nom',
				'nomcomplet' => 'Nom complet',
				'IDholon_org' => 'Organisation',
				'IDuser' => 'Créateur et administrateur',
				'datecreation' => 'Date de création',
				'datemodification' => 'Date de modification',
				'active' => 'Actif ?',
				'archived_at' => 'Date d’archivage',
				'visible' => 'Visible ?',
				'color' => 'Couleur',
				'color_unassigned' => 'Couleur non attribuée',
				'templatename' => 'Nom de template',
				'IDorganization' => 'Organisation',
				'IDtypeholon' => 'Type d’espace',
				'IDholon_parent' => 'Parent',
				'IDholon_template' => 'Template',
				'icon' => 'Icône',
				'accesskey' => 'Clé accès',
				'time_budget_hours' => 'Budget temps',
				'time_budget_recurrence' => 'Récurrence du budget temps',
				'money_budget' => 'Budget argent',
				'money_budget_recurrence' => 'Récurrence du budget argent',
				'parameters' => 'Paramètres',
				'mandatory' => 'Obligatoire ?',
				'lockedname' => 'Nom verrouillé ?',
				'lockedicon' => 'Icône verrouillée ?',
				'unique' => 'Unique ?',
				'link' => 'Lien ?',
				'adminparent' => 'Admin parent ?',
				'admin_min' => 'Nombre minimum d’admins',
				'admin_max' => 'Nombre maximum d’admins',
				'lockedadminmin' => 'Minimum d’admins verrouillé ?',
				'lockedadminmax' => 'Maximum d’admins verrouillé ?',
			];
		}

		public static function attributeDescriptions()
		{
			return [
				'name' => 'Nom court utilisé dans la représentation graphique, les chemins et les choix de contexte.',
				'nomcomplet' => 'Nom complet facultatif utilisé dans les vues textuelles.',
				'time_budget_hours' => 'Temps prévu directement pour cet espace, exprimé en heures.',
				'money_budget' => 'Montant prévu directement pour cet espace.',
				'parameters' => 'Paramètres techniques de l’espace.',
			];
		}

		public static function attributeLength()
		{
			return [
				'nomcomplet' => 255,
				'time_budget_recurrence' => 10,
				'money_budget_recurrence' => 10,
				'icon' => [[320, 320], [160, 160]],
			];
		}

		// Retourne la valeur de base pour le tri
		public static function getOrder() {
			return "name";
		}

		public static function normalizeBudgetDetails(array $details): array
		{
			$timeBudget = UserHolon::parseBudgetAmount($details['time_budget_hours'] ?? '');
			if (!$timeBudget['valid']) {
				return array('status' => false, 'reason' => 'invalid_time_budget');
			}

			$moneyBudget = UserHolon::parseBudgetAmount($details['money_budget'] ?? '');
			if (!$moneyBudget['valid']) {
				return array('status' => false, 'reason' => 'invalid_money_budget');
			}

			$timeRecurrence = UserHolon::normalizeBudgetRecurrence($details['time_budget_recurrence'] ?? '');
			if ($timeBudget['value'] !== null && $timeRecurrence === '') {
				return array('status' => false, 'reason' => 'invalid_time_recurrence');
			}

			$moneyRecurrence = UserHolon::normalizeBudgetRecurrence($details['money_budget_recurrence'] ?? '');
			if ($moneyBudget['value'] !== null && $moneyRecurrence === '') {
				return array('status' => false, 'reason' => 'invalid_money_recurrence');
			}

			return array(
				'status' => true,
				'values' => array(
					'time_budget_hours' => $timeBudget['value'],
					'time_budget_recurrence' => $timeBudget['value'] !== null ? $timeRecurrence : null,
					'money_budget' => $moneyBudget['value'],
					'money_budget_recurrence' => $moneyBudget['value'] !== null ? $moneyRecurrence : null,
				),
			);
		}

		public function updateBudgetDetails(array $details): array
		{
			$normalized = self::normalizeBudgetDetails($details);
			if (empty($normalized['status'])) {
				return $normalized;
			}

			foreach ($normalized['values'] as $field => $value) {
				$this->set($field, $value);
			}

			$saveResult = $this->save();
			if (!is_array($saveResult) || empty($saveResult['status'])) {
				return array('status' => false, 'reason' => 'save_failed');
			}

			return array('status' => true, 'values' => $normalized['values']);
		}

		public static function getActiveTimeBudgetsForHolons(array $holonIds): array
		{
			$holonIds = array_values(array_unique(array_filter(array_map('intval', $holonIds), static function ($holonId) {
				return $holonId > 0;
			})));
			if (count($holonIds) === 0) {
				return array();
			}

			$params = array();
			$placeholders = array();
			foreach ($holonIds as $index => $holonId) {
				$parameterName = 'budget_holon_' . $index;
				$placeholders[] = ':' . $parameterName;
				$params[$parameterName] = $holonId;
			}

			$rows = self::fetchAll(
				"SELECT `id`, `time_budget_hours`, `time_budget_recurrence`
				 FROM `holon`
				 WHERE `active` = 1
				   AND `time_budget_hours` IS NOT NULL
				   AND `time_budget_hours` > 0
				   AND `id` IN (" . implode(', ', $placeholders) . ")
				 ORDER BY `id` ASC",
				$params
			);

			$budgets = array();
			foreach (is_array($rows) ? $rows : array() as $row) {
				$recurrence = UserHolon::normalizeBudgetRecurrence($row['time_budget_recurrence'] ?? '');
				$hours = is_numeric($row['time_budget_hours'] ?? null)
					? max(0.0, (float)$row['time_budget_hours'])
					: 0.0;
				if ($recurrence === '' || $hours <= 0) {
					continue;
				}

				$budgets[] = array(
					'holonId' => (int)($row['id'] ?? 0),
					'hours' => $hours,
					'recurrence' => $recurrence,
				);
			}

			return $budgets;
		}

		public function getParametersArray(): array
		{
			$parameters = json_decode((string)$this->get('parameters'), true);
			return is_array($parameters) ? $parameters : array();
		}

		public function setParametersArray(array $parameters): void
		{
			$this->set('parameters', $parameters);
		}

		public function getDashboardDefaultLayout(): ?array
		{
			$parameters = $this->getParametersArray();
			if (!array_key_exists(UserHolon::DASHBOARD_DEFAULT_LAYOUT_PARAMETER, $parameters)) {
				return null;
			}

			return UserHolon::normalizeDashboardLayout($parameters[UserHolon::DASHBOARD_DEFAULT_LAYOUT_PARAMETER]);
		}

		public function setDashboardDefaultLayout(array $layout): void
		{
			$parameters = $this->getParametersArray();
			$parameters[UserHolon::DASHBOARD_DEFAULT_LAYOUT_PARAMETER] = UserHolon::normalizeDashboardLayout($layout);
			$this->setParametersArray($parameters);
		}

		public function clearDashboardDefaultLayout(): void
		{
			$parameters = $this->getParametersArray();
			unset($parameters[UserHolon::DASHBOARD_DEFAULT_LAYOUT_PARAMETER]);
			$this->setParametersArray($parameters);
		}

		public function getApplicationViewDefault($applicationKey): ?array
		{
			$applicationKey = UserHolon::normalizeApplicationViewKey($applicationKey);
			if ($applicationKey === '') {
				return null;
			}

			$parameters = $this->getParametersArray();
			$views = UserHolon::normalizeApplicationViewDefaults(
				$parameters[UserHolon::APPLICATION_VIEW_HOLON_DEFAULTS_PARAMETER] ?? array()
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
				$parameters[UserHolon::APPLICATION_VIEW_HOLON_DEFAULTS_PARAMETER] ?? array()
			);
			$views[$applicationKey] = UserHolon::normalizeApplicationView($view);
			$parameters[UserHolon::APPLICATION_VIEW_HOLON_DEFAULTS_PARAMETER] = $views;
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
				$parameters[UserHolon::APPLICATION_VIEW_HOLON_DEFAULTS_PARAMETER] ?? array()
			);
			unset($views[$applicationKey]);
			if ($views === array()) {
				unset($parameters[UserHolon::APPLICATION_VIEW_HOLON_DEFAULTS_PARAMETER]);
			} else {
				$parameters[UserHolon::APPLICATION_VIEW_HOLON_DEFAULTS_PARAMETER] = $views;
			}
			$this->setParametersArray($parameters);
			return true;
		}

		public function getDashboardTemplateLayoutKeys(bool $includeBaseType = true): array
		{
			$keys = array();
			foreach ($this->getTemplateLineageHolons() as $template) {
				if (!$template instanceof self) {
					continue;
				}
				$key = UserHolon::makeDashboardTemplateKey(
					(int)$template->get('IDtypeholon'),
					(string)$template->get('templatename')
				);
				$keys[$key] = $key;
			}

			if ($includeBaseType) {
				$typeKey = UserHolon::makeDashboardTemplateKey((int)$this->get('IDtypeholon'));
				$keys[$typeKey] = $typeKey;
			}
			return array_values($keys);
		}

		public function getDashboardDirectTemplateLayoutKey(): string
		{
			$template = $this->getTemplateHolon();
			if (!$template instanceof self) {
				return '';
			}

			return UserHolon::makeDashboardTemplateKey(
				(int)$template->get('IDtypeholon'),
				(string)$template->get('templatename')
			);
		}

		public function getDashboardBaseTypeLayoutKey(): string
		{
			return UserHolon::makeDashboardBaseTypeKey((int)$this->get('IDtypeholon'));
		}

		public function getDashboardTemplateLayoutLabel(): string
		{
			$template = $this->getTemplateHolon();
			if ($template instanceof self) {
				$templateName = trim((string)$template->get('templatename'));
				if ($templateName !== '') {
					return $templateName;
				}
			}

			return $this->getTypeLabel();
		}

		// Resout organisation liee
		public function getPropertyTypeLexicon(): array
		{
			return Organization::getLexiconForOrganizationId($this->resolveOrganizationId());
		}

		public function isPropertyEnabled(int $propertyId): bool
		{
			if ($propertyId <= 0) return true;
			$property = new Property();
			return $property->load($propertyId) && Property::isTypeEnabled($property->get('type'), $this->getPropertyTypeLexicon());
		}

		public function resolveOrganizationId()
		{
			$organizationId = (int)$this->get('IDorganization');
			if ($organizationId > 0) {
				return $organizationId;
			}

			$rootHolonId = (int)$this->get('IDholon_org');
			if ($rootHolonId <= 0) {
				return 0;
			}

			$rootHolon = new self();
			if (!$rootHolon->load($rootHolonId)) {
				return 0;
			}

			return (int)$rootHolon->get('IDorganization');
		}

		public function canView()
		{
			return $this->canViewDetail();
		}

		public function canViewDetail()
		{
			if ($this->get('archived_at') instanceof \DateTimeInterface) return false;
			$organizationId = $this->resolveOrganizationId();
			if ($organizationId <= 0) {
				return false;
			}

			$currentUserId = function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0);

			if (function_exists('commonUserHasOrganizationMembership') && \commonUserHasOrganizationMembership($currentUserId, $organizationId)) {
				return true;
			}

			if (function_exists('commonCurrentShareCanViewHolon')) {
				return \commonCurrentShareCanViewHolon($this);
			}

			return false;
		}

		public function canEdit() {
			if ($this->get('archived_at') instanceof \DateTimeInterface) return false;
			$currentUserId = (int)\commonGetCurrentUserId();
			if ($currentUserId <= 0) {
				return false;
			}

			$organizationId = $this->resolveOrganizationId();
			if ($organizationId <= 0) {
				return false;
			}

			if (function_exists('commonUserHasAdminOverride') && \commonUserHasAdminOverride($currentUserId, $organizationId)) {
				return true;
			}

			if (function_exists('commonUserHasOrganizationMembership')) {
				return \commonUserHasOrganizationMembership($currentUserId, $organizationId);
			}

			$user = new \dbObject\User();
			return $user->load($currentUserId) && $user->hasOrganizationAccess($organizationId);
		}

		protected function userIsAllowed($userId, $permissionKey, $useSessionCache = false)
		{
			$userId = (int)$userId;
			$permissionKey = trim((string)$permissionKey);
			$organizationId = $this->resolveOrganizationId();

			if ($userId <= 0 || $organizationId <= 0 || $permissionKey === '') {
				return false;
			}

			if (function_exists('commonUserHasAdminOverride') && \commonUserHasAdminOverride($userId, $organizationId)) {
				return true;
			}

			$currentUserId = function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0);
			if (
				$useSessionCache
				&& $currentUserId > 0
				&& $currentUserId === $userId
				&& function_exists('commonCurrentUserHasPermission')
			) {
				return \commonCurrentUserHasPermission($permissionKey, $this, $organizationId);
			}

			return \dbObject\HolonPermission::userHasPermissionForHolonContext(
				$userId,
				$organizationId,
				$permissionKey,
				(int)$this->getId()
			);
		}

		public function isAllowed($permissionKey, $useSessionCache = true, $userId = 0)
		{
			$userId = (int)$userId;
			if ($userId <= 0) {
				$userId = function_exists('commonGetCurrentUserId')
					? (int)\commonGetCurrentUserId()
					: (int)($_SESSION['currentUser'] ?? 0);
			}

			return $this->userIsAllowed($userId, $permissionKey, $useSessionCache);
		}

		public function canEditPropertyValue($type, bool $creatingHolon = false): bool
		{
			return $this->canUsePropertyPermission('EDIT', $type, $creatingHolon);
		}

		public function canUsePropertyPermission(string $operation, $type, bool $creatingHolon = false): bool
		{
			$key = Property::permissionKey($operation, $type);
			if (!$creatingHolon) {
				return $this->isAllowed($key, false);
			}
			$userId = function_exists('commonGetCurrentUserId') ? (int)\commonGetCurrentUserId() : (int)($_SESSION['currentUser'] ?? 0);
			return HolonPermission::userHasPermissionForHolonContext($userId, $this->resolveOrganizationId(), $key, (int)$this->getId(), true);
		}

		// Properties can come from a model or from a represented role or circle.
		public function getPropertySourceHolon(): ?self
		{
			$templateId = (int)$this->get('IDholon_template');
			if ($templateId <= 0) {
				return null;
			}

			$template = new self();
			return $template->load($templateId) ? $template : null;
		}

		/** Also recognises archived links, whose source may be archived itself. */
		public static function isCrossLinkRow(array $role, array $source): bool
		{
			return (int)($role['IDtypeholon'] ?? 0) === 1
				&& !empty($role['visible']) && trim((string)($role['templatename'] ?? '')) === ''
				&& in_array((int)($source['IDtypeholon'] ?? 0), [1, 2], true)
				&& !empty($source['visible']) && trim((string)($source['templatename'] ?? '')) === '';
		}

		public function getCrossLinkSource(): ?self
		{
			if ((int)$this->get('IDtypeholon') !== 1) return null;
			$source = $this->getPropertySourceHolon();
			return $source && self::isCrossLinkRow($this->_fields, $source->_fields) ? $source : null;
		}

		public function isCrossLink(): bool
		{
			return $this->getCrossLinkSource() !== null;
		}

		public function canCreateCrossLink(int $userId = 0): bool
		{
			return in_array((int)$this->get('IDtypeholon'), [1, 2], true)
				&& $this->get('active') && !$this->get('archived_at')
				&& !$this->isTemplateNode() && !$this->isCrossLink()
				&& $this->isAllowed('CAN_EDIT_HOLON', false, $userId);
		}

		// A representation inherits properties only. Model privileges and constraints stop here.
		public function getTemplateHolon()
		{
			$source = $this->getPropertySourceHolon();
			return $source && !self::isCrossLinkRow($this->_fields, $source->_fields) ? $source : null;
		}

		protected function getTemplateLineageHolons()
		{
			$lineage = array();
			$current = $this->getTemplateHolon();
			$guard = 0;

			while ($current && (int)$current->getId() > 0 && $guard < 100) {
				$currentId = (int)$current->getId();
				if (isset($lineage[$currentId])) {
					break;
				}

				$lineage[$currentId] = $current;
				$current = $current->getTemplateHolon();
				$guard += 1;
			}

			return array_values($lineage);
		}

		public function getTemplateLineageIds()
		{
			return array_values(array_map(function ($template) {
				return (int)$template->getId();
			}, $this->getTemplateLineageHolons()));
		}

		public function getMandatoryTemplateAncestorIds()
		{
			$mandatoryTemplateIds = array();

			foreach ($this->getTemplateLineageHolons() as $template) {
				$templateId = (int)$template->getId();
				if ($templateId <= 0 || !(bool)$template->get('mandatory')) {
					continue;
				}

				$mandatoryTemplateIds[$templateId] = $templateId;
			}

			return array_values($mandatoryTemplateIds);
		}

		// Verifie template obligatoire
		public function isMandatoryTemplateInstance()
		{
			return count($this->getMandatoryTemplateAncestorIds()) > 0;
		}

		public function isMandatoryVisibleTemplateOriginal()
		{
			return (bool)$this->get('visible')
				&& (bool)$this->get('mandatory')
				&& trim((string)$this->get('templatename')) !== '';
		}

		// Verifie nom verrouille
		public function isNameLockedByTemplate()
		{
			$template = $this->getTemplateHolon();
			return $template ? (bool)$template->get('lockedname') : false;
		}

		protected function getInheritedTemplateStringField($field, $guard = 0)
		{
			if ($guard >= 20) {
				return '';
			}

			$template = $this->getTemplateHolon();
			if (!$template) {
				return '';
			}

			$value = trim((string)$template->get($field));
			if ($value !== '') {
				return $value;
			}

			return $template->getInheritedTemplateStringField($field, $guard + 1);
		}

		public function getEffectiveTemplateStringField($field, $guard = 0)
		{
			$value = trim((string)$this->get($field));
			if ($value !== '') {
				return $value;
			}

			return $this->getInheritedTemplateStringField($field, $guard);
		}

		protected function getInheritedTemplateBooleanField($field, $guard = 0)
		{
			if ($guard >= 20) {
				return false;
			}

			$template = $this->getTemplateHolon();
			if (!$template) {
				return false;
			}

			if ((bool)$template->get($field)) {
				return true;
			}

			return $template->getInheritedTemplateBooleanField($field, $guard + 1);
		}

		public function getEffectiveTemplateBooleanField($field, $guard = 0)
		{
			if ((bool)$this->get($field)) {
				return true;
			}

			return $this->getInheritedTemplateBooleanField($field, $guard);
		}

		public function getInheritedIcon()
		{
			return $this->getInheritedTemplateStringField('icon');
		}

		public function getEffectiveIcon()
		{
			return $this->getEffectiveTemplateStringField('icon');
		}

		public function isIconLockedByTemplate()
		{
			return $this->getInheritedTemplateBooleanField('lockedicon');
		}

		// Compte instances soeurs
		public function countSiblingTemplateInstances($excludedSubtreeId = 0)
		{
			$templateId = (int)$this->get('IDholon_template');
			$parentHolon = $this->getParentHolonThroughGroups();
			if ($templateId <= 0 || !$parentHolon) {
				return 0;
			}

			$mandatoryTemplateIds = $this->getMandatoryTemplateAncestorIds();
			$mandatoryTemplateIdMap = array_fill_keys(array_map('intval', $mandatoryTemplateIds), true);
			$count = 0;
			foreach ($parentHolon->getChildrenThroughGroups(false, true) as $child) {
				if ((int)$child->getId() === (int)$this->getId()) {
					continue;
				}
				if ((int)$excludedSubtreeId > 0 && $child->isDescendantOf((int)$excludedSubtreeId)) {
					continue;
				}

				$childTemplateId = (int)$child->get('IDholon_template');
				$isVisibleTemplateOriginal = (bool)$child->get('visible')
					&& trim((string)$child->get('templatename')) !== '';
				if ($childTemplateId <= 0 && !$isVisibleTemplateOriginal) {
					continue;
				}

				if (count($mandatoryTemplateIdMap) > 0) {
					$childLineageIds = $child->getTemplateLineageIds();
					if ($isVisibleTemplateOriginal) {
						$childLineageIds[] = (int)$child->getId();
					}
					$matchesMandatoryConstraints = true;

					foreach ($mandatoryTemplateIdMap as $mandatoryTemplateId => $unused) {
						if (!in_array((int)$mandatoryTemplateId, $childLineageIds, true)) {
							$matchesMandatoryConstraints = false;
							break;
						}
					}

					if (!$matchesMandatoryConstraints) {
						continue;
					}
				} elseif ($childTemplateId !== $templateId && (int)$child->getId() !== $templateId) {
					continue;
				}

				$count += 1;
			}

			return $count;
		}

		public function isLastMandatoryTemplateInstance()
		{
			return $this->isMandatoryTemplateInstance() && $this->countSiblingTemplateInstances() === 0;
		}

		// Controle suppression noeud
		public function canDelete()
		{
			return $this->canEdit() && $this->canDeletePreservingMandatoryTemplates();
		}

		public function canDeletePreservingMandatoryTemplates(): bool
		{
			if ($this->isLastMandatoryTemplateInstance()) {
				$parentHolon = $this->getParentHolonThroughGroups();
				if ($parentHolon instanceof self && (int)$parentHolon->get('IDtypeholon') === 2) {
					return false;
				}
			}

			if ($this->isMandatoryVisibleTemplateOriginal()) {
				return false;
			}
			// Removing a group also removes its contents, including sibling copies.
			if ((int)$this->get('IDtypeholon') === 3) {
				foreach ($this->getChildrenThroughGroups(false, true) as $child) {
					if ($child->isMandatoryVisibleTemplateOriginal()) return false;
					$parent = $child->getParentHolonThroughGroups();
					if ($child->isMandatoryTemplateInstance() && $parent instanceof self
						&& (int)$parent->get('IDtypeholon') === 2
						&& $child->countSiblingTemplateInstances((int)$this->getId()) === 0) {
						return false;
					}
				}
			}

			return true;
		}

		// Retourne tous les enfants (uniquement pour les orga
		public function getAllChildren() {
			if ($this->get("IDtypeholon")==4) {
				$children=new \dbObject\ArrayHolon();
				$children->load([
					"where" => [
						["field" => "active", "value" => 1],
						["field" => "visible", "value" => 1],
						["field" => "IDholon_org", "value" => $this->get("id")],
					],
				]);
				return $children;	
			} else return null;		
		}

		public function setPropertyValue($key,$value) {
			// Charge la propriete avec cette cle et cette reference au noeud
			$property=new \dbObject\HolonProperty();
			$property->load([['IDholon',$this->getId()],['IDproperty',$key]]);
			$rawValue = isset($value["value"]) ? $value["value"] : null;
			if (is_array($rawValue)) {
				$rawValue = json_encode(array_values($rawValue), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
			}
			// Si trouve, la reactive et la met a jour
			if ($property->getId()>0) {
				$property->set("value",$rawValue);
				$property->set("active",true);
			} else {

				// Si pas trouve, la cree et l'initialise
				$property->set("IDholon",$this->getId());
				$property->set("IDproperty",$key);
				$property->set("value",$rawValue);
			}
			// Sauve la valeur
			$property->save();

		}

		// Retourne les proprietes de l'objet, incluant celles associees a l'objet et celles associees a ses templates
		// Pour l'instant, uniquement celles de l'objet
		public function getProperties() {
			// Recupere la liste des proprietes specifiques au noeud
			$properties=new \dbObject\ArrayProperty();
			$properties->load([
				"joins" => ["holonproperty"],
				"where" => [
					["field" => "holonproperty.IDholon", "value" => $this->getId()],
				],
				"orderBy" => [
					["field" => "holonproperty.position", "dir" => "ASC"],
				],
			]);
			return $properties;	

		}

		public function getHolonProperties() {
			// Recupere la liste des proprietes specifiques au noeud
			$properties=new \dbObject\ArrayHolonProperty();
			$properties->load([
				"where" => [
					["field" => "IDholon", "value" => $this->getId()],
				],
				"orderBy" => [
					["field" => "position", "dir" => "ASC"],
				],
			]);
			return $properties;	

		}

		public function getPropertiesValue() {
			// Recupere l'ensemble des proprietes et leurs valeurs
			$values=new \dbObject\ArrayHolonProperty();
			$values->loadAllValues($this);
			return $values;

		}

		protected function propertyHasInheritedDefinition(\dbObject\HolonProperty $property)
		{
			return trim((string)$property->get('list_parent')) !== ''
				|| trim((string)$property->get('value_parents')) !== '';
		}

		protected function shouldHideLocalPropertyValue(\dbObject\HolonProperty $property)
		{
			return false;
		}

		private static function effectivePropertyValue(int $formatId, $ancestor, $value, bool $isCrossLink): string
		{
			if ($isCrossLink && $ancestor !== null) {
				return PropertyFormat::combineValues($formatId, [$ancestor, $value]);
			}
			if (trim((string)$value) !== '') return (string)$value;
			return trim((string)$ancestor) !== '' ? (string)$ancestor : '';
		}

		public function getRepresentationData(array $options = array()) {
			$keyPrefix = isset($options['propertyKeyPrefix']) ? (string)$options['propertyKeyPrefix'] : 'd';
			$includeAncestors = !isset($options['includePropertyAncestors']) || $options['includePropertyAncestors'];
			$isCrossLink = $this->isCrossLink();
			$data = array();

			foreach ($this->getPropertiesValue() as $property) {
				if (!Property::isTypeEnabled($property->get('type'), $this->getPropertyTypeLexicon())) continue;
				$value = $this->shouldHideLocalPropertyValue($property) ? null : $property->get('value');
				$ancestor = $property->get('value_parents');

				if ($value === null && $ancestor === null) {
					continue;
				}

 				$item = array(
					'name' => (string)$property->get('name'),
					'shortname' => (string)$property->get('shortname'),
					'type' => Property::normalizeType($property->get('type')),
					'position' => (int)($property->get('effective_position') ?: $property->get('position') ?: 0),
  					'value' => $value !== null ? (string)$value : '',
  					'formatId' => (int)$property->get('IDpropertyformat'),
  					'formatName' => (string)$property->get('propertyformat_name'),
					'listItemType' => (string)$property->get('listitemtype'),
					'listHolonTypeIds' => \dbObject\Property::parseHolonTypeIds($property->get('listholontypeids')),
					'mandatory' => (bool)$property->get('mandatory'),
					'locked' => (bool)$property->get('locked'),
  				);

				if ($includeAncestors) {
					$item['ancestor'] = $ancestor !== null ? (string)$ancestor : '';
				}

				$item['effectiveValue'] = self::effectivePropertyValue($item['formatId'], $ancestor, $value, $isCrossLink);

				$data[$keyPrefix . $property->get('IDproperty')] = $item;
			}

			return $data;
		}

		public function toRepresentationArray(array $options = array()) {
			$options = array_merge(array(
				'representation' => 'default',
				'includeRepresentation' => false,
				'includeDbId' => true,
				'includeProperties' => true,
				'includeChildren' => null,
				'includeSize' => true,
				'childrenField' => 'children',
				'childrenMethod' => 'getChildren',
				'idField' => 'ID',
				'dbIdField' => 'IDdb',
				'nameField' => 'name',
				'typeField' => 'type',
				'leafSize' => 10,
				'containerSize' => 20,
				'maxDepth' => null,
				'currentDepth' => 0,
			), $options);

			$type = (int)$this->get('IDtypeholon');
			$nameField = $options['nameField'];
			$idField = $options['idField'];
			$typeField = $options['typeField'];
			$dbIdField = $options['dbIdField'];
			$childrenField = $options['childrenField'];
			$currentDepth = (int)$options['currentDepth'];
			$maxDepth = isset($options['maxDepth']) ? $options['maxDepth'] : null;

			$node = array(
				$nameField => (string)$this->get('name'),
				$idField => (string)$this->getId(),
				$typeField => (string)$type,
			);

			$fullName = trim((string)$this->get('nomcomplet'));
			if ($fullName !== '') {
				$node['fullName'] = $fullName;
			}

			$color = $this->getEffectiveColor();
			if ($color !== '') {
				$node['mycolor'] = $color;
			}

			$unassignedColor = $this->getEffectiveUnassignedColor();
			if ($unassignedColor !== '') {
				$node['unassignedColor'] = $unassignedColor;
			}

			$visibleTemplateAncestorId = $this->getVisibleTemplateAncestorId();
			if ($visibleTemplateAncestorId > 0) {
				$node['visibleTemplateAncestorId'] = (string)$visibleTemplateAncestorId;
				$node['isVisibleTemplateInstance'] = true;
			}
			if ($this->isCrossLink()) $node['isCrossLink'] = true;

			if (!empty($options['includeDbId'])) {
				$node[$dbIdField] = (string)$this->getId();
			}

			if (!empty($options['includeRepresentation'])) {
				$node['representation'] = (string)$options['representation'];
			}

			if (!empty($options['includeMemberUserIds'])) {
				$memberUserIds = $this->getDirectMemberUserIds(isset($options['organizationId']) ? (int)$options['organizationId'] : 0);
				if (count($memberUserIds) > 0) {
					$node['userIds'] = array_values(array_map('intval', $memberUserIds));
				}
			}

			if (!empty($options['includeProperties'])) {
				$data = $this->getRepresentationData($options);
				if (count($data) > 0) {
					$node['data'] = $data;
				}
			}

			$shouldIncludeChildren = is_null($options['includeChildren'])
				? ($type > 1)
				: (bool)$options['includeChildren'];
			$canTraverseChildren = is_null($maxDepth) || $currentDepth < (int)$maxDepth;

			if ($shouldIncludeChildren && $canTraverseChildren && method_exists($this, $options['childrenMethod'])) {
				$children = array();
				$childrenOptions = $options;
				$childrenOptions['currentDepth'] = $currentDepth + 1;
				$childCollection = $this->{$options['childrenMethod']}();

				if ($childCollection) {
					foreach ($childCollection as $child) {
						$children[] = $child->toRepresentationArray($childrenOptions);
					}
				}

				$node[$childrenField] = $children;
			}

			if (!empty($options['includeSize'])) {
				$node['size'] = $shouldIncludeChildren ? (int)$options['containerSize'] : (int)$options['leafSize'];
			}

			return $node;
		}

		public function toBulkStructureRepresentationArray(array $options = array())
		{
			$options = array_merge(array(
				'representation' => 'circle',
				'includeMemberUserIds' => false,
				'includeMemberCards' => false,
				'organizationId' => 0,
				'organizationRootHolonId' => 0,
			), $options);

			$navigationRootId = (int)$this->getId();
			$organizationRootHolonId = (int)$options['organizationRootHolonId'];
			if ($navigationRootId <= 0 || $organizationRootHolonId <= 0) {
				return array();
			}

			$holonRows = \dbObject\ArrayHolon::fetchStructureRows($organizationRootHolonId);
			$structureHolonIds = self::collectBulkStructureHolonIds($holonRows, $navigationRootId);
			if (count($structureHolonIds) === 0) {
				return array();
			}

			$propertyRowsByHolonId = \dbObject\ArrayHolonProperty::fetchAllValuesByHolonIds($structureHolonIds);
			$organizationRoot = new self();
			$lexicon = $organizationRoot->load($organizationRootHolonId) ? $organizationRoot->getPropertyTypeLexicon() : Organization::getDefaultLexicon();
			foreach ($propertyRowsByHolonId as &$propertyRows) $propertyRows = Property::filterEnabledDefinitions($propertyRows, $lexicon);
			unset($propertyRows);
			$memberRows = array();
			$organizationMemberUserIds = array();
			if (!empty($options['includeMemberUserIds'])) {
				$memberRows = \dbObject\UserHolon::fetchStructureRowsForHolonIds(
					(int)$options['organizationId'],
					$structureHolonIds
				);
				$organizationMemberUserIds = \dbObject\UserOrganization::fetchStructureUserIds((int)$options['organizationId']);
			}

			if (!empty($options['includeMemberCards'])) {
				$terminalHolonIds = self::collectBulkStructureTerminalHolonIds($holonRows, $structureHolonIds);
				$options['memberCardsByHolonId'] = \dbObject\UserHolon::fetchStructureMemberCardsForHolonIds(
					(int)$options['organizationId'],
					$terminalHolonIds
				);
			}

			return self::buildBulkStructureRepresentationFromRows(
				$holonRows,
				$navigationRootId,
				$propertyRowsByHolonId,
				$memberRows,
				$organizationMemberUserIds,
				$options
			);
		}

		protected static function collectBulkStructureHolonIds(array $holonRows, $navigationRootId)
		{
			$navigationRootId = (int)$navigationRootId;
			$rowsById = array();
			$childrenByParentId = array();

			foreach ($holonRows as $row) {
				$holonId = (int)($row['id'] ?? 0);
				if ($holonId <= 0) {
					continue;
				}

				$rowsById[$holonId] = $row;
				if (!(bool)($row['active'] ?? false) || !(bool)($row['visible'] ?? false)) {
					continue;
				}

				$parentId = (int)($row['IDholon_parent'] ?? 0);
				if (!isset($childrenByParentId[$parentId])) {
					$childrenByParentId[$parentId] = array();
				}
				$childrenByParentId[$parentId][] = $holonId;
			}

			if (!isset($rowsById[$navigationRootId])) {
				return array();
			}

			$ids = array();
			$append = function ($holonId) use (&$append, &$ids, $rowsById, $childrenByParentId) {
				$holonId = (int)$holonId;
				if ($holonId <= 0 || isset($ids[$holonId]) || !isset($rowsById[$holonId])) {
					return;
				}

				$ids[$holonId] = true;
				if ((int)($rowsById[$holonId]['IDtypeholon'] ?? 0) <= 1) {
					return;
				}

				foreach ($childrenByParentId[$holonId] ?? array() as $childId) {
					$append($childId);
				}
			};
			$append($navigationRootId);

			return array_values(array_map('intval', array_keys($ids)));
		}

		protected static function collectBulkStructureTerminalHolonIds(array $holonRows, array $structureHolonIds): array
		{
			$structureHolonIdMap = array_fill_keys(array_map('intval', $structureHolonIds), true);
			$childrenByParentId = array();
			$rowsById = array();
			foreach ($holonRows as $row) {
				$holonId = (int)($row['id'] ?? 0);
				if ($holonId <= 0 || !isset($structureHolonIdMap[$holonId])) {
					continue;
				}

				$rowsById[$holonId] = $row;
				if (!(bool)($row['active'] ?? false) || !(bool)($row['visible'] ?? false)) {
					continue;
				}

				$parentId = (int)($row['IDholon_parent'] ?? 0);
				if ($parentId > 0 && isset($structureHolonIdMap[$parentId])) {
					$childrenByParentId[$parentId][] = $holonId;
				}
			}

			$terminalIds = array();
			foreach ($rowsById as $holonId => $row) {
				$typeId = (int)($row['IDtypeholon'] ?? 0);
				if (!in_array($typeId, array(1, 2, 3), true)) {
					continue;
				}

				if ($typeId === 1 || empty($childrenByParentId[$holonId])) {
					$terminalIds[] = (int)$holonId;
				}
			}

			return $terminalIds;
		}

		public static function buildBulkStructureRepresentationFromRows(
			array $holonRows,
			$navigationRootId,
			array $propertyRowsByHolonId = array(),
			array $memberRows = array(),
			array $organizationMemberUserIds = array(),
			array $options = array()
		) {
			$options = array_merge(array(
				'representation' => 'circle',
				'includeMemberUserIds' => false,
				'includeMemberCards' => false,
				'memberCardsByHolonId' => array(),
				'leafSize' => 10,
				'containerSize' => 20,
			), $options);

			$navigationRootId = (int)$navigationRootId;
			$rowsById = array();
			$childrenByParentId = array();
			foreach ($holonRows as $row) {
				$holonId = (int)($row['id'] ?? 0);
				if ($holonId <= 0) {
					continue;
				}

				$rowsById[$holonId] = $row;
				if (!(bool)($row['active'] ?? false) || !(bool)($row['visible'] ?? false)) {
					continue;
				}

				$parentId = (int)($row['IDholon_parent'] ?? 0);
				if (!isset($childrenByParentId[$parentId])) {
					$childrenByParentId[$parentId] = array();
				}
				$childrenByParentId[$parentId][] = $holonId;
			}

			if (!isset($rowsById[$navigationRootId])) {
				return array();
			}

			// Cross-links inherit property values only, never the source's membership or styling.
			foreach ($rowsById as $id => $row) {
				$source = $rowsById[(int)($row['IDholon_template'] ?? 0)] ?? null;
				if ($source && self::isCrossLinkRow($row, $source)) {
					$rowsById[$id]['isCrossLink'] = true;
					$rowsById[$id]['IDholon_template'] = null;
				}
			}
			$effectiveStringCache = array();
			$resolveEffectiveString = function ($holonId, $field) use (&$resolveEffectiveString, &$effectiveStringCache, $rowsById) {
				$cacheKey = (int)$holonId . ':' . (string)$field;
				if (array_key_exists($cacheKey, $effectiveStringCache)) {
					return $effectiveStringCache[$cacheKey];
				}

				$currentId = (int)$holonId;
				$visited = array();
				for ($depth = 0; $depth < 20 && $currentId > 0 && isset($rowsById[$currentId]); $depth += 1) {
					if (isset($visited[$currentId])) {
						break;
					}
					$visited[$currentId] = true;
					$value = trim((string)($rowsById[$currentId][$field] ?? ''));
					if ($value !== '') {
						$effectiveStringCache[$cacheKey] = $value;
						return $value;
					}
					$currentId = (int)($rowsById[$currentId]['IDholon_template'] ?? 0);
				}

				$effectiveStringCache[$cacheKey] = '';
				return '';
			};

			$effectiveBooleanCache = array();
			$resolveEffectiveBoolean = function ($holonId, $field) use (&$resolveEffectiveBoolean, &$effectiveBooleanCache, $rowsById) {
				$cacheKey = (int)$holonId . ':' . (string)$field;
				if (array_key_exists($cacheKey, $effectiveBooleanCache)) {
					return $effectiveBooleanCache[$cacheKey];
				}

				$currentId = (int)$holonId;
				$visited = array();
				for ($depth = 0; $depth < 20 && $currentId > 0 && isset($rowsById[$currentId]); $depth += 1) {
					if (isset($visited[$currentId])) {
						break;
					}
					$visited[$currentId] = true;
					if ((bool)($rowsById[$currentId][$field] ?? false)) {
						$effectiveBooleanCache[$cacheKey] = true;
						return true;
					}
					$currentId = (int)($rowsById[$currentId]['IDholon_template'] ?? 0);
				}

				$effectiveBooleanCache[$cacheKey] = false;
				return false;
			};

			$visibleTemplateAncestorCache = array();
			$resolveVisibleTemplateAncestorId = function ($holonId) use (&$resolveVisibleTemplateAncestorId, &$visibleTemplateAncestorCache, $rowsById) {
				$holonId = (int)$holonId;
				if (array_key_exists($holonId, $visibleTemplateAncestorCache)) {
					return $visibleTemplateAncestorCache[$holonId];
				}

				$currentId = isset($rowsById[$holonId]) ? (int)($rowsById[$holonId]['IDholon_template'] ?? 0) : 0;
				$visited = array();
				for ($depth = 0; $depth < 20 && $currentId > 0 && isset($rowsById[$currentId]); $depth += 1) {
					if (isset($visited[$currentId])) {
						break;
					}
					$visited[$currentId] = true;
					$templateRow = $rowsById[$currentId];
					if ((bool)($templateRow['visible'] ?? false) && trim((string)($templateRow['templatename'] ?? '')) !== '') {
						$visibleTemplateAncestorCache[$holonId] = $currentId;
						return $currentId;
					}
					$currentId = (int)($templateRow['IDholon_template'] ?? 0);
				}

				$visibleTemplateAncestorCache[$holonId] = 0;
				return 0;
			};

			$memberUserIdsByHolonId = array();
			$memberCardsByHolonId = is_array($options['memberCardsByHolonId'])
				? $options['memberCardsByHolonId']
				: array();
			if (!empty($options['includeMemberUserIds'])) {
				foreach ($memberRows as $memberRow) {
					$holonId = (int)($memberRow['IDholon'] ?? 0);
					$userId = (int)($memberRow['IDuser'] ?? 0);
					if ($holonId <= 0 || $userId <= 0) {
						continue;
					}

					if (!isset($memberUserIdsByHolonId[$holonId])) {
						$memberUserIdsByHolonId[$holonId] = array();
					}
					$memberUserIdsByHolonId[$holonId][$userId] = $userId;
				}

				$findContainingCircleId = static function ($holonId) use ($rowsById) {
					$currentId = isset($rowsById[(int)$holonId])
						? (int)($rowsById[(int)$holonId]['IDholon_parent'] ?? 0)
						: 0;
					$visited = array();
					for ($depth = 0; $depth < 100 && $currentId > 0 && isset($rowsById[$currentId]); $depth += 1) {
						if (isset($visited[$currentId])) {
							break;
						}
						$visited[$currentId] = true;
						if ((int)($rowsById[$currentId]['IDtypeholon'] ?? 0) === 2) {
							return $currentId;
						}
						$currentId = (int)($rowsById[$currentId]['IDholon_parent'] ?? 0);
					}
					return 0;
				};

				foreach ($memberRows as $memberRow) {
					$roleHolonId = (int)($memberRow['IDholon'] ?? 0);
					$userId = (int)($memberRow['IDuser'] ?? 0);
					if (
						$roleHolonId <= 0
						|| $userId <= 0
						|| !(bool)($memberRow['active'] ?? false)
						|| (int)($rowsById[$roleHolonId]['IDtypeholon'] ?? 0) !== 1
						|| !$resolveEffectiveBoolean($roleHolonId, 'link')
					) {
						continue;
					}

					$parameters = json_decode((string)($memberRow['parameters'] ?? ''), true);
					if (!is_array($parameters) || empty($parameters['isAdmin'])) {
						continue;
					}

					$containingCircleId = $findContainingCircleId($roleHolonId);
					$englobingCircleId = $findContainingCircleId($containingCircleId);
					if ($englobingCircleId <= 0) {
						continue;
					}

					if (!isset($memberUserIdsByHolonId[$englobingCircleId])) {
						$memberUserIdsByHolonId[$englobingCircleId] = array();
					}
					$memberUserIdsByHolonId[$englobingCircleId][$userId] = $userId;
				}

				foreach ($rowsById as $holonId => $row) {
					if ((int)($row['IDtypeholon'] ?? 0) === 4) {
						$memberUserIdsByHolonId[$holonId] = array();
						foreach ($organizationMemberUserIds as $userId) {
							$userId = (int)$userId;
							if ($userId > 0) {
								$memberUserIdsByHolonId[$holonId][$userId] = $userId;
							}
						}
					}
				}
			}

			$buildNode = function ($holonId) use (
				&$buildNode,
				$rowsById,
				$childrenByParentId,
				$propertyRowsByHolonId,
				$memberUserIdsByHolonId,
				$memberCardsByHolonId,
				$resolveEffectiveString,
				$resolveVisibleTemplateAncestorId,
				$options
			) {
				$holonId = (int)$holonId;
				if (!isset($rowsById[$holonId])) {
					return null;
				}

				$row = $rowsById[$holonId];
				$typeId = (int)($row['IDtypeholon'] ?? 0);
				$node = array(
					'name' => (string)($row['name'] ?? ''),
					'ID' => (string)$holonId,
					'type' => (string)$typeId,
					'IDdb' => (string)$holonId,
				);

				$fullName = trim((string)($row['nomcomplet'] ?? ''));
				if ($fullName !== '') {
					$node['fullName'] = $fullName;
				}

				$color = $resolveEffectiveString($holonId, 'color');
				if ($color !== '') {
					$node['mycolor'] = $color;
				}

				$unassignedColor = $resolveEffectiveString($holonId, 'color_unassigned');
				if ($unassignedColor !== '') {
					$node['unassignedColor'] = $unassignedColor;
				}

				$visibleTemplateAncestorId = $resolveVisibleTemplateAncestorId($holonId);
				if ($visibleTemplateAncestorId > 0) {
					$node['visibleTemplateAncestorId'] = (string)$visibleTemplateAncestorId;
					$node['isVisibleTemplateInstance'] = true;
				}
				if (!empty($row['isCrossLink'])) $node['isCrossLink'] = true;

				if (!empty($options['includeMemberUserIds']) && !empty($memberUserIdsByHolonId[$holonId])) {
					$node['userIds'] = array_values(array_map('intval', $memberUserIdsByHolonId[$holonId]));
				}

				if (
					!empty($options['includeMemberCards'])
					&& in_array($typeId, array(1, 2, 3), true)
					&& ($typeId === 1 || empty($childrenByParentId[$holonId]))
					&& !empty($memberCardsByHolonId[$holonId])
				) {
					$node['memberCards'] = array_values($memberCardsByHolonId[$holonId]);
				}

				$data = array();
				foreach ($propertyRowsByHolonId[$holonId] ?? array() as $propertyRow) {
					$value = $propertyRow['value'] ?? null;
					$ancestor = $propertyRow['value_parents'] ?? null;
					if ($value === null && $ancestor === null) {
						continue;
					}

					$propertyId = (int)($propertyRow['IDproperty'] ?? 0);
					if ($propertyId <= 0) {
						continue;
					}

					$data['d' . $propertyId] = array(
						'name' => (string)($propertyRow['name'] ?? ''),
						'shortname' => (string)($propertyRow['shortname'] ?? ''),
						'position' => (int)($propertyRow['effective_position'] ?? 0),
						'value' => $value !== null ? (string)$value : '',
						'formatId' => (int)($propertyRow['IDpropertyformat'] ?? 0),
						'formatName' => (string)($propertyRow['propertyformat_name'] ?? ''),
						'listItemType' => (string)($propertyRow['listitemtype'] ?? ''),
						'listHolonTypeIds' => \dbObject\Property::parseHolonTypeIds($propertyRow['listholontypeids'] ?? ''),
						'mandatory' => (bool)($propertyRow['mandatory'] ?? false),
						'locked' => (bool)($propertyRow['locked'] ?? false),
						'ancestor' => $ancestor !== null ? (string)$ancestor : '',
						'effectiveValue' => self::effectivePropertyValue(
							(int)($propertyRow['IDpropertyformat'] ?? 0), $ancestor, $value, !empty($row['isCrossLink'])
						),
					);
				}
				if (count($data) > 0) {
					$node['data'] = $data;
				}

				$shouldIncludeChildren = $typeId > 1;
				if ($shouldIncludeChildren) {
					$node['children'] = array();
					foreach ($childrenByParentId[$holonId] ?? array() as $childId) {
						$childNode = $buildNode($childId);
						if (is_array($childNode)) {
							$node['children'][] = $childNode;
						}
					}
				}

				$node['size'] = $shouldIncludeChildren
					? (int)$options['containerSize']
					: (int)$options['leafSize'];

				return $node;
			};

			return $buildNode($navigationRootId) ?: array();
		}

		public function toRepresentationJson(array $options = array()) {
			$jsonFlags = isset($options['jsonFlags'])
				? (int)$options['jsonFlags']
				: JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

			unset($options['jsonFlags']);

			return json_encode($this->toRepresentationArray($options), $jsonFlags);
		}

		/** Physical parent, including groups: tree layout, editing and moves. */
		public function getParentHolon() {
			$parentId = (int)$this->get('IDholon_parent');
			if ($parentId <= 0) {
				return null;
			}

			$parent = new self();
			return $parent->load($parentId) ? $parent : null;
		}

		/** Nearest parent that is not a display group; roles/circles remain boundaries. */
		public function getParentHolonThroughGroups(): ?self
		{
			$parent = $this->getParentHolon();
			$visited = [];
			while ($parent instanceof self && (int)$parent->get('IDtypeholon') === 3) {
				$id = (int)$parent->getId();
				if (isset($visited[$id])) return null;
				$visited[$id] = true;
				$parent = $parent->getParentHolon();
			}
			return $parent;
		}

		/** Resolve a relative dashboard root without leaving the current organization. */
		public function getDashboardScopeRoot($scopeRoot, ?self $organizationRoot): ?self
		{
			if (!$organizationRoot || (int)$organizationRoot->getId() <= 0) return null;
			$rootId = (int)$organizationRoot->getId();
			if ((int)$this->getId() !== $rootId && (int)$this->get('IDholon_org') !== $rootId) return null;
			$scopeRoot = UserHolon::normalizeDashboardModuleScopeRoot($scopeRoot);
			if ($scopeRoot === 'organization') return $organizationRoot;
			if ($scopeRoot !== 'parent' || (int)$this->getId() === $rootId) return $this;
			$parent = $this->getParentHolonThroughGroups();
			return $parent && ((int)$parent->getId() === $rootId || (int)$parent->get('IDholon_org') === $rootId)
				? $parent : null;
		}

		/** Match a parent across groups without crossing another role or circle. */
		public function isChildOfThroughGroups($parent): bool
		{
			$parentId = $parent instanceof self ? (int)$parent->getId() : (int)$parent;
			if ($parentId <= 0) return false;
			$current = $this->getParentHolon();
			$visited = [];
			while ($current instanceof self) {
				$id = (int)$current->getId();
				if (isset($visited[$id])) return false;
				$visited[$id] = true;
				if ($id === $parentId) return true;
				if ((int)$current->get('IDtypeholon') !== 3) return false;
				$current = $current->getParentHolon();
			}
			return false;
		}

		/** Next semantic level; optionally retain the traversed group nodes too. */
		public function getChildrenThroughGroups($includeHidden = false, $includeGroups = false): array
		{
			$children = [];
			$visited = [];
			$append = static function (self $parent) use (&$append, &$children, &$visited, $includeHidden, $includeGroups): void {
				foreach ($parent->getChildren($includeHidden) as $child) {
					$id = (int)$child->getId();
					if ($id <= 0 || isset($visited[$id])) continue;
					$visited[$id] = true;
					$isGroup = (int)$child->get('IDtypeholon') === 3;
					if (!$isGroup || $includeGroups) $children[] = $child;
					if ($isGroup) $append($child);
				}
			};
			$append($this);
			return $children;
		}

		public function getContainingCircle($includeSelf = false)
		{
			$current = $includeSelf ? $this : $this->getParentHolon();
			$guard = 0;

			while ($current !== null && $guard < 100) {
				if ((int)$current->get('IDtypeholon') === 2) {
					return $current;
				}

				$current = $current->getParentHolon();
				$guard += 1;
			}

			return null;
		}

		public function getContainingCircleId($includeSelf = false)
		{
			$circle = $this->getContainingCircle($includeSelf);

			return $circle ? (int)$circle->getId() : 0;
		}

		public function getAuthorityParentHolon($includeSelf = false)
		{
			$current = $includeSelf ? $this : $this->getParentHolon();
			$guard = 0;

			while ($current !== null && $guard < 100) {
				if (in_array((int)$current->get('IDtypeholon'), array(2, 4), true)) {
					return $current;
				}

				$current = $current->getParentHolon();
				$guard += 1;
			}

			return null;
		}

		public function getPathHolons($includeSelf = true) {
			$path = array();
			$current = $includeSelf ? $this : $this->getParentHolon();
			$guard = 0;

			while ($current !== null && $guard < 100) {
				$path[] = $current;
				$current = $current->getParentHolon();
				$guard += 1;
			}

			return array_reverse($path);
		}

		public function getTypeLexiconKey(): string
		{
			switch ((int)$this->get('IDtypeholon')) {
				case 3:
					return 'group';
				case 2:
					return 'circle';
				case 1:
					return 'role';
				default:
					return 'space';
			}
		}

		public function getTypeLabel() {
			if ((int)$this->get('IDtypeholon') === 4) {
				return 'Organisation';
			}

			$lexicon = Organization::getLexiconForOrganizationId($this->resolveOrganizationId());
			return Organization::getLexiconLabel($lexicon, $this->getTypeLexiconKey());
		}

		public function getTemplateLabel($fallbackToType = true)
		{
			$template = $this->getTemplateHolon();
			if ($template) return $template->getDisplayName();

			return $fallbackToType ? $this->getTypeLabel() : '';
		}

		public function getEffectiveColor($guard = 0)
		{
			$color = trim((string)$this->get('color'));
			if ($color !== '') {
				return $color;
			}

			if ($guard >= 20) {
				return '';
			}

			return $this->getTemplateHolon()?->getEffectiveColor($guard + 1) ?? '';
		}

		public function getEffectiveUnassignedColor($guard = 0)
		{
			$color = trim((string)$this->get('color_unassigned'));
			if ($color !== '') {
				return $color;
			}

			if ($guard >= 20) {
				return '';
			}

			return $this->getTemplateHolon()?->getEffectiveUnassignedColor($guard + 1) ?? '';
		}

		public function getVisibleTemplateAncestorId($guard = 0)
		{
			if ($guard >= 20) {
				return 0;
			}

			$template = $this->getTemplateHolon();
			if (!$template) return 0;

			if ((bool)$template->get('visible') && trim((string)$template->get('templatename')) !== '') {
				return (int)$template->getId();
			}

			return $template->getVisibleTemplateAncestorId($guard + 1);
		}

		public function isDescendantOf($ancestor, $includeSelf = true) {
			$ancestorId = is_object($ancestor) ? (int)$ancestor->getId() : (int)$ancestor;
			if ($ancestorId <= 0) {
				return false;
			}

			$current = $includeSelf ? $this : $this->getParentHolon();
			$guard = 0;

			while ($current !== null && $guard < 100) {
				if ((int)$current->getId() === $ancestorId) {
					return true;
				}

				$current = $current->getParentHolon();
				$guard += 1;
			}

			return false;
		}

		protected function getTemplateAuthorityInstanceIdMap()
		{
			$map = array();
			$authorities = new \dbObject\ArrayAuthority();
			$authorities->loadForHolon((int)$this->getId());
			foreach ($authorities as $authority) {
				$sourceAuthorityId = (int)$authority->get('IDauthority_template');
				if ($sourceAuthorityId > 0) {
					$map[$sourceAuthorityId] = (int)$authority->getId();
				}
			}
			return $map;
		}

		protected function remapTemplateAuthorityListValue($value, $formatId, array $authorityIdMap)
		{
			return \dbObject\PropertyFormat::remapListReferenceIds($value, $formatId, $authorityIdMap);
		}

		public function getPropertyEntries(array $options = array()) {
			$keyPrefix = isset($options['propertyKeyPrefix']) ? (string)$options['propertyKeyPrefix'] : 'd';
			$entries = array();
			$templatePositionsByPropertyId = array();
			$templateLastPosition = 0;
			$template = $this->getPropertySourceHolon();
			$isCrossLink = $this->isCrossLink();
			if ($template instanceof self) {
				foreach ($template->getTemplatePropertyDefinitions() as $templateDefinition) {
					$propertyId = (int)($templateDefinition['id'] ?? 0);
					$position = (int)($templateDefinition['position'] ?? 0);
					if ($propertyId <= 0 || $position <= 0) {
						continue;
					}
					$templatePositionsByPropertyId[$propertyId] = $position;
					$templateLastPosition = max($templateLastPosition, $position);
				}
			}

			$templateAuthorityIdMap = $this->getTemplateAuthorityInstanceIdMap();
			foreach ($this->getPropertiesValue() as $property) {
				if (!Property::isTypeEnabled($property->get('type'), $this->getPropertyTypeLexicon())) continue;
				$propertyId = (int)$property->get('IDproperty');
				$propertyPosition = (int)($property->get('effective_position') ?: $property->get('position') ?: 0);
				if (isset($templatePositionsByPropertyId[$propertyId])) {
					$propertyPosition = (int)$templatePositionsByPropertyId[$propertyId];
				} elseif ($templateLastPosition > 0) {
					$propertyPosition = $templateLastPosition + max(1, $propertyPosition);
				}

				$value = $this->shouldHideLocalPropertyValue($property) ? null : $property->get('value');
				$ancestor = $property->get('value_parents');
				$effectiveValue = self::effectivePropertyValue((int)$property->get('IDpropertyformat'), $ancestor, $value, $isCrossLink);
				if ((string)$property->get('listitemtype') === \dbObject\Property::LIST_ITEM_AUTHORITY && \dbObject\PropertyFormat::isListFormat((int)$property->get('IDpropertyformat'))) {
					$formatId = (int)$property->get('IDpropertyformat');
					$value = $this->remapTemplateAuthorityListValue($value, $formatId, $templateAuthorityIdMap);
					$ancestor = $this->remapTemplateAuthorityListValue($ancestor, $formatId, $templateAuthorityIdMap);
					$effectiveValue = $this->remapTemplateAuthorityListValue($effectiveValue, $formatId, $templateAuthorityIdMap);
				}

				$entries[] = array(
					'id' => $propertyId,
					'key' => $keyPrefix . $property->get('IDproperty'),
					'shortname' => (string)$property->get('shortname'),
					'type' => Property::normalizeType($property->get('type')),
					'name' => (string)$property->get('name'),
					'position' => $propertyPosition,
					'formatId' => (int)$property->get('IDpropertyformat'),
					'formatName' => (string)$property->get('propertyformat_name'),
					'listItemType' => (string)$property->get('listitemtype'),
					'listHolonTypeIds' => \dbObject\Property::parseHolonTypeIds($property->get('listholontypeids')),
					'mandatory' => (bool)$property->get('mandatory'),
					'locked' => (bool)$property->get('locked'),
					'value' => $value !== null ? (string)$value : '',
					'ancestor' => $ancestor !== null ? (string)$ancestor : '',
					'effectiveValue' => $effectiveValue !== null ? $effectiveValue : '',
					'updatedAt' => $property->get('datemodification'),
					'updatedByUserId' => (int)$property->get('IDusermodification'),
				);
			}

			usort($entries, static function ($left, $right) {
				$positionComparison = (int)($left['position'] ?? 0) <=> (int)($right['position'] ?? 0);
				return $positionComparison !== 0
					? $positionComparison
					: ((int)($left['id'] ?? 0) <=> (int)($right['id'] ?? 0));
			});

			return $entries;
		}

		public function getCompactExportPropertyRows()
		{
			$rows = array();

			foreach ($this->getHolonProperties() as $holonProperty) {
				$row = array(
					'propertyId' => (int)$holonProperty->get('IDproperty'),
				);

				if ($holonProperty->get('value') !== null && trim((string)$holonProperty->get('value')) !== '') {
					$row['value'] = (string)$holonProperty->get('value');
				}

				if ((int)$holonProperty->get('position') > 0) {
					$row['position'] = (int)$holonProperty->get('position');
				}

				if ((bool)$holonProperty->get('mandatory')) {
					$row['mandatory'] = true;
				}

				if ((bool)$holonProperty->get('locked')) {
					$row['locked'] = true;
				}

				if (!(bool)$holonProperty->get('active')) {
					$row['active'] = false;
				}

				$rows[] = $row;
			}

			return $rows;
		}

		public function getCompactExportPermissionRows()
		{
			$assignmentsByMemberType = \dbObject\HolonPermission::getAssignmentKeyMapForHolon((int)$this->getId());
			if (!is_array($assignmentsByMemberType) || count($assignmentsByMemberType) === 0) {
				return array();
			}

			$rows = array();
			ksort($assignmentsByMemberType);

			foreach ($assignmentsByMemberType as $memberType => $assignmentsByPermissionKey) {
				$memberType = \dbObject\HolonPermission::normalizeMemberType($memberType);
				ksort($assignmentsByPermissionKey);
				foreach ($assignmentsByPermissionKey as $permissionKey => $ranges) {
					$permissionKey = trim((string)$permissionKey);
					if ($permissionKey === '') {
						continue;
					}

					$ranges = is_array($ranges) ? array_values($ranges) : array();
					usort($ranges, static fn ($a, $b) => strcmp(HolonPermission::getAssignmentRange($a), HolonPermission::getAssignmentRange($b)));

					foreach ($ranges as $assignment) {
						$range = HolonPermission::getAssignmentRange($assignment);
						if ($range === '') {
							continue;
						}

						$rows[] = array(
							'permissionKey' => $permissionKey,
							'range' => $range,
							'memberType' => $memberType,
							'is_extended' => HolonPermission::isExtendedAssignment($assignment),
						);
					}
				}
			}

			return $rows;
		}

		public function toCompactExportRecord($rootHolonId = 0, array $options = array())
		{
			$options = array_merge(array(
				'role' => 'structure',
				'isScopeRoot' => false,
			), $options);

			$record = array(
				'id' => (int)$this->getId(),
				'typeId' => (int)$this->get('IDtypeholon'),
				'name' => (string)$this->get('name'),
			);
			$viewDefaults = OrganizationTransferConfiguration::holonDefaults($this);
			if ($viewDefaults !== []) {
				$record['viewDefaults'] = $viewDefaults;
			}

			if (trim((string)$this->get('nomcomplet')) !== '') {
				$record['fullName'] = (string)$this->get('nomcomplet');
			}

			if (!empty($options['role']) && (string)$options['role'] !== 'structure') {
				$record['role'] = (string)$options['role'];
			}

			if (!empty($options['isScopeRoot'])) {
				$record['scopeRoot'] = true;
			}

			if ($this->isTemplateNode((int)$rootHolonId)) {
				$record['templateNode'] = true;
			}

			if (trim((string)$this->get('templatename')) !== '') {
				$record['templateName'] = (string)$this->get('templatename');
			}

			if ((int)$this->get('IDholon_parent') > 0) {
				$record['parentId'] = (int)$this->get('IDholon_parent');
			}

			if ((int)$this->get('IDholon_template') > 0) {
				$record['templateId'] = (int)$this->get('IDholon_template');
			}

			if (!(bool)$this->get('visible')) {
				$record['visible'] = false;
			}

			if ((bool)$this->get('mandatory')) {
				$record['mandatory'] = true;
			}

			if ((bool)$this->get('lockedname')) {
				$record['lockedName'] = true;
			}

			if ((bool)$this->get('lockedicon')) {
				$record['lockedIcon'] = true;
			}

			if ((bool)$this->get('unique')) {
				$record['unique'] = true;
			}

			if ((bool)$this->get('link')) {
				$record['link'] = true;
			}

			if ((bool)$this->get('adminparent')) {
				$record['adminParent'] = true;
			}

			if ($this->get('admin_min') !== null && trim((string)$this->get('admin_min')) !== '') {
				$record['adminMin'] = (int)$this->get('admin_min');
			}

			if ($this->get('admin_max') !== null) {
				$record['adminMax'] = (int)$this->get('admin_max');
			}

			if ((bool)$this->get('lockedadminmin')) {
				$record['lockedAdminMin'] = true;
			}

			if ((bool)$this->get('lockedadminmax')) {
				$record['lockedAdminMax'] = true;
			}

			if ((bool)$this->get('adminminoverride')) {
				$record['adminMinOverride'] = true;
			}

			if ((bool)$this->get('adminmaxoverride')) {
				$record['adminMaxOverride'] = true;
			}

			if (trim((string)$this->get('color')) !== '') {
				$record['color'] = (string)$this->get('color');
			}

			if (trim((string)$this->get('color_unassigned')) !== '') {
				$record['unassignedColor'] = (string)$this->get('color_unassigned');
			}

			if (trim((string)$this->get('icon')) !== '') {
				$record['icon'] = (string)$this->get('icon');
			}

			if (trim((string)$this->get('accesskey')) !== '') {
				$record['accessKey'] = (string)$this->get('accesskey');
			}

			$propertyRows = $this->getCompactExportPropertyRows();
			if (count($propertyRows) > 0) {
				$record['properties'] = $propertyRows;
			}

			$permissionRows = $this->getCompactExportPermissionRows();
			if (count($permissionRows) > 0) {
				$record['permissions'] = $permissionRows;
			}

			return $record;
		}

		public function getDisplayName()
		{
			$name = trim((string)$this->get('name'));
			if ($name !== '') {
				return $name;
			}

			$templateName = trim((string)$this->get('templatename'));
			if ($templateName !== '') {
				return $templateName;
			}

			return 'Espace ' . (int)$this->getId();
		}

		public function getFullDisplayName()
		{
			$fullName = trim((string)$this->get('nomcomplet'));
			if ($fullName !== '') {
				return $fullName;
			}

			return $this->getDisplayName();
		}

		protected static function buildMemberSortKey($value)
		{
			$value = trim(mb_strtolower((string)$value, 'UTF-8'));
			$transliterated = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
			if (is_string($transliterated) && $transliterated !== '') {
				$value = $transliterated;
			}

			return preg_replace('/[^a-z0-9]+/', ' ', $value);
		}

		public function isOrganizationHolon()
		{
			return (int)$this->get('IDtypeholon') === 4;
		}

		protected static function resolveMemberPermission($userId, $skipPermissionFilter = false, $organizationId = 0)
		{
			static $cache = array();

			$userId = (int)$userId;
			$organizationId = (int)$organizationId;
			if ($userId <= 0) {
				return array(
					'canView' => false,
					'canViewDetail' => false,
				);
			}

			if ($skipPermissionFilter) {
				return array(
					'canView' => true,
					'canViewDetail' => true,
				);
			}

			$currentUserId = function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0);
			$shareToken = function_exists('commonGetCurrentShareToken')
				? (string)\commonGetCurrentShareToken()
				: '';
			$cacheKey = $userId . ':' . $organizationId . ':' . $currentUserId . ':' . $shareToken;

			if (isset($cache[$cacheKey])) {
				return $cache[$cacheKey];
			}

			if (
				$organizationId > 0
				&& $currentUserId > 0
				&& function_exists('commonUserHasOrganizationMembership')
				&& \commonUserHasOrganizationMembership($currentUserId, $organizationId)
			) {
				$cache[$cacheKey] = array(
					'canView' => true,
					'canViewDetail' => true,
				);
				return $cache[$cacheKey];
			}

			if (
				$organizationId > 0
				&& $shareToken !== ''
				&& function_exists('commonCurrentShareCanViewOrganization')
				&& \commonCurrentShareCanViewOrganization($organizationId)
			) {
				$cache[$cacheKey] = array(
					'canView' => function_exists('commonCurrentShareAllowsPeople') ? \commonCurrentShareAllowsPeople() : false,
					'canViewDetail' => function_exists('commonCurrentShareAllowsPeopleDetail') ? \commonCurrentShareAllowsPeopleDetail() : false,
				);
				return $cache[$cacheKey];
			}

			$user = new \dbObject\User();
			if (!$user->load($userId)) {
				$cache[$cacheKey] = array(
					'canView' => false,
					'canViewDetail' => false,
				);
				return $cache[$cacheKey];
			}

			$cache[$cacheKey] = array(
				'canView' => $user->canView(),
				'canViewDetail' => $user->canViewDetail(),
			);

			return $cache[$cacheKey];
		}

		protected function getOrganizationMemberCards($organizationId)
		{
			$organizationId = (int)$organizationId;
			if ($organizationId <= 0) {
				return array();
			}

			$memberships = new \dbObject\ArrayUserOrganization();
			$memberships->loadVisibleForOrganization($organizationId, true);
			$pendingInvitationUserIds = \dbObject\Invitation::getPendingAdminUserIdsForOrganization($organizationId);

			$cardsByUserId = array();
			foreach ($memberships as $membership) {
				$userId = (int)$membership->get('IDuser');
				if ($userId <= 0) {
					continue;
				}

				$isPending = !(bool)$membership->get('active');
				$hasPendingInvitation = isset($pendingInvitationUserIds[$userId]);

				$permission = self::resolveMemberPermission($userId, false, $organizationId);
				if (!$permission['canView']) {
					continue;
				}

				if (!isset($cardsByUserId[$userId])) {
					$cardsByUserId[$userId] = array(
						'userId' => $userId,
						'displayName' => $membership->getUserDisplayName(),
						'photoUrl' => $membership->getProfilePhotoUrl(),
						'initials' => $membership->getUserInitials(),
						'avatarSeed' => $membership->getAvatarSeedLabel(),
						'holonIds' => array((int)$this->getId()),
						'isPending' => $isPending,
						'hasPendingInvitation' => $hasPendingInvitation,
						'isAdmin' => $membership->isOrganizationAdmin(),
						'canViewDetail' => $permission['canViewDetail'],
					);
					continue;
				}

				if (!$isPending) {
					$cardsByUserId[$userId]['displayName'] = $membership->getUserDisplayName();
					$cardsByUserId[$userId]['photoUrl'] = $membership->getProfilePhotoUrl();
					$cardsByUserId[$userId]['initials'] = $membership->getUserInitials();
					$cardsByUserId[$userId]['avatarSeed'] = $membership->getAvatarSeedLabel();
					$cardsByUserId[$userId]['isPending'] = false;
					$cardsByUserId[$userId]['hasPendingInvitation'] = false;
					$cardsByUserId[$userId]['isAdmin'] = $membership->isOrganizationAdmin();
					$cardsByUserId[$userId]['canViewDetail'] = $permission['canViewDetail'];
				}
			}

			$cards = array_values($cardsByUserId);

			usort($cards, static function (array $left, array $right) {
				if ((bool)($left['isAdmin'] ?? false) !== (bool)($right['isAdmin'] ?? false)) {
					return !empty($left['isAdmin']) ? -1 : 1;
				}

				return strcmp(
					self::buildMemberSortKey($left['displayName'] ?? ''),
					self::buildMemberSortKey($right['displayName'] ?? '')
				);
			});

			return $cards;
		}

		protected function getOrganizationMemberUserIds($organizationId)
		{
			$userIds = array();
			foreach ($this->getOrganizationMemberCards($organizationId) as $card) {
				$userId = (int)($card['userId'] ?? 0);
				if ($userId <= 0 || isset($userIds[$userId])) {
					continue;
				}

				$userIds[$userId] = $userId;
			}

			return array_values($userIds);
		}

		protected function collectMemberScopeHolonIds($includeDescendants = true, &$bucket = array(), &$visited = array())
		{
			$holonId = (int)$this->getId();
			if ($holonId <= 0 || isset($visited[$holonId])) {
				return;
			}

			$visited[$holonId] = true;
			$bucket[] = $holonId;

			if (!$includeDescendants) {
				return;
			}

			foreach ($this->getChildren() as $child) {
				$childTypeId = (int)$child->get('IDtypeholon');
				if ($childTypeId === 1 || $childTypeId === 3) {
					$child->collectMemberScopeHolonIds(true, $bucket, $visited);
					continue;
				}

				if ((int)$this->get('IDtypeholon') === 4) {
					$child->collectMemberScopeHolonIds(true, $bucket, $visited);
				}
			}
		}

		protected function collectRoleScopeHolonIds($includeDescendants = true, &$bucket = array(), &$visited = array())
		{
			$holonId = (int)$this->getId();
			if ($holonId <= 0 || isset($visited[$holonId])) {
				return;
			}

			$visited[$holonId] = true;
			if ((int)$this->get('IDtypeholon') === 1) {
				$bucket[$holonId] = $holonId;
			}

			if (!$includeDescendants) {
				return;
			}

			foreach ($this->getChildren() as $child) {
				$child->collectRoleScopeHolonIds(true, $bucket, $visited);
			}
		}

		protected function collectLinkRoleIdsForEnglobingCircleMembership($targetCircleId, &$bucket = array(), &$visited = array())
		{
			$targetCircleId = (int)$targetCircleId;
			$holonId = (int)$this->getId();
			if ($targetCircleId <= 0 || $holonId <= 0 || isset($visited[$holonId])) {
				return;
			}

			$visited[$holonId] = true;

			foreach ($this->getChildren() as $child) {
				$childId = (int)$child->getId();
				if ($childId <= 0) {
					continue;
				}

				$childTypeId = (int)$child->get('IDtypeholon');
				if ($childTypeId === 1) {
					if (!(bool)$child->getEffectiveTemplateBooleanField('link')) {
						continue;
					}

					$containingCircle = $child->getContainingCircle();
					$englobingCircle = $containingCircle ? $containingCircle->getContainingCircle() : null;
					if ($englobingCircle && (int)$englobingCircle->getId() === $targetCircleId) {
						$bucket[$childId] = $childId;
					}

					continue;
				}

				if (in_array($childTypeId, array(2, 3), true)) {
					$child->collectLinkRoleIdsForEnglobingCircleMembership($targetCircleId, $bucket, $visited);
				}
			}
		}

		protected function loadCalculatedCircleMemberLinkRows($organizationId)
		{
			$organizationId = (int)$organizationId;
			if ($organizationId <= 0 || (int)$this->get('IDtypeholon') !== 2) {
				return array();
			}

			$linkRoleIds = array();
			$visitedHolonIds = array();
			$this->collectLinkRoleIdsForEnglobingCircleMembership((int)$this->getId(), $linkRoleIds, $visitedHolonIds);
			$linkRoleIds = array_values(array_unique(array_filter(array_map('intval', $linkRoleIds), function ($holonId) {
				return $holonId > 0;
			})));

			if (count($linkRoleIds) === 0) {
				return array();
			}

			$adminLinks = new \dbObject\ArrayUserHolon();
			$adminLinks->loadActiveForHolonIds($linkRoleIds);
			$adminMapByHolonId = array();

			foreach ($adminLinks as $link) {
				$roleHolonId = (int)$link->get('IDholon');
				$userId = (int)$link->get('IDuser');
				if ($roleHolonId <= 0 || $userId <= 0 || !$link->isHolonAdmin()) {
					continue;
				}

				if (!isset($adminMapByHolonId[$roleHolonId])) {
					$adminMapByHolonId[$roleHolonId] = array();
				}

				$adminMapByHolonId[$roleHolonId][$userId] = true;
			}

			if (count($adminMapByHolonId) === 0) {
				return array();
			}

			$candidateRows = $this->loadVisibleMemberLinkRows($linkRoleIds, $organizationId, false);
			$rows = array();

			foreach ($candidateRows as $row) {
				$roleHolonId = (int)($row['holon_id'] ?? 0);
				$userId = (int)($row['user_id'] ?? 0);
				if ($roleHolonId <= 0 || $userId <= 0 || empty($adminMapByHolonId[$roleHolonId][$userId])) {
					continue;
				}

				$rows[] = $row;
			}

			return $rows;
		}

		protected function loadVisibleMemberLinkRows(array $holonIds, $organizationId, $includeCalculatedMembers = true)
		{
			$organizationId = (int)$organizationId;
			$holonIds = array_values(array_unique(array_filter(array_map('intval', $holonIds), function ($holonId) {
				return $holonId > 0;
			})));

			if ($organizationId <= 0 || count($holonIds) === 0) {
				return array();
			}

			$placeholders = array();
			$params = array(
				'uo_organization_id' => $organizationId,
				'inv_pending_organization_id' => $organizationId,
				'inv_request_origin_member' => \dbObject\Invitation::REQUEST_ORIGIN_MEMBER,
			);

			foreach ($holonIds as $index => $holonId) {
				$placeholder = 'holon_' . $index;
				$placeholders[] = ':' . $placeholder;
				$params[$placeholder] = $holonId;
			}

			$query = "
				SELECT DISTINCT
					uh.IDuser AS user_id,
					uh.IDholon AS holon_id,
					h.IDtypeholon AS holon_type_id,
					uh.active AS holon_active,
					uh.active AS holon_effective_active,
					uh.parameters AS holon_parameters,
					uh.datecreation AS holon_assigned_at,
					uh.focus AS holon_focus,
					uh.time_budget_hours AS holon_time_budget_hours,
					uh.time_budget_recurrence AS holon_time_budget_recurrence,
					uh.money_budget AS holon_money_budget,
					uh.money_budget_recurrence AS holon_money_budget_recurrence,
					uh.assignment_review_date AS holon_assignment_review_date,
					COALESCE(uo.active, 0) AS organization_active,
					CASE
						WHEN inv.id IS NULL THEN 0
						ELSE 1
					END AS has_pending_invitation,
					CASE
						WHEN inv.id IS NULL OR inv.request_origin = :inv_request_origin_member THEN 0
						ELSE 1
					END AS has_pending_admin_invitation,
					0 AS has_accepted_invitation
				FROM user_holon uh
				INNER JOIN `user` u ON u.id = uh.IDuser
				INNER JOIN holon h ON h.id = uh.IDholon
				LEFT JOIN user_organization uo
					ON uo.IDuser = uh.IDuser
					AND uo.IDorganization = :uo_organization_id
				LEFT JOIN invitation inv
					ON inv.IDorganization = :inv_pending_organization_id
					AND inv.IDuser = uh.IDuser
					AND inv.status = 'pending'
					AND inv.active = 1
					AND (inv.dateexpiration IS NULL OR inv.dateexpiration > NOW())
				WHERE uh.IDholon IN (" . implode(', ', $placeholders) . ")
				  AND uh.is_membership = 1
				  AND (
					uh.active = 1
					OR inv.id IS NOT NULL
					OR (uo.id IS NOT NULL AND uo.active = 0)
				  )
				ORDER BY
					COALESCE(NULLIF(u.lastname, ''), NULLIF(u.firstname, ''), NULLIF(u.username, ''), u.email) ASC,
					COALESCE(NULLIF(u.firstname, ''), NULLIF(u.username, ''), u.email) ASC,
					u.id ASC,
					uh.IDholon ASC
			";

			$rows = \dbObject\DbObject::fetchAll($query, $params);
			if ($rows === false) {
				$rows = null;
			}

			if ($rows === null) {
				$fallbackQuery = "
					SELECT DISTINCT
						uh.IDuser AS user_id,
						uh.IDholon AS holon_id,
						h.IDtypeholon AS holon_type_id,
						uh.active AS holon_active,
						uh.active AS holon_effective_active,
					uh.parameters AS holon_parameters,
					uh.datecreation AS holon_assigned_at,
					uh.focus AS holon_focus,
					uh.time_budget_hours AS holon_time_budget_hours,
					uh.time_budget_recurrence AS holon_time_budget_recurrence,
					uh.money_budget AS holon_money_budget,
					uh.money_budget_recurrence AS holon_money_budget_recurrence,
					uh.assignment_review_date AS holon_assignment_review_date,
					1 AS organization_active,
						0 AS has_pending_invitation,
						0 AS has_pending_admin_invitation,
						0 AS has_accepted_invitation
					FROM user_holon uh
					INNER JOIN `user` u ON u.id = uh.IDuser
					INNER JOIN holon h ON h.id = uh.IDholon
					WHERE uh.IDholon IN (" . implode(', ', $placeholders) . ")
					  AND uh.active = 1
					  AND uh.is_membership = 1
					ORDER BY
						COALESCE(NULLIF(u.lastname, ''), NULLIF(u.firstname, ''), NULLIF(u.username, ''), u.email) ASC,
						COALESCE(NULLIF(u.firstname, ''), NULLIF(u.username, ''), u.email) ASC,
						u.id ASC,
						uh.IDholon ASC
				";

				$fallbackParams = array();
				foreach ($holonIds as $index => $holonId) {
					$fallbackParams['holon_' . $index] = $holonId;
				}

				$rows = \dbObject\DbObject::fetchAll($fallbackQuery, $fallbackParams);
				$rows = $rows !== false ? $rows : array();
			}

			if (!$includeCalculatedMembers) {
				return $rows;
			}

			$calculatedRows = $this->loadCalculatedCircleMemberLinkRows($organizationId);
			if (count($calculatedRows) === 0) {
				return $rows;
			}

			$mergedRows = array();
			$rowKeys = array();
			foreach (array_merge($rows, $calculatedRows) as $row) {
				$rowKey = (int)($row['user_id'] ?? 0) . ':' . (int)($row['holon_id'] ?? 0);
				if ($rowKey === '0:0' || isset($rowKeys[$rowKey])) {
					continue;
				}

				$rowKeys[$rowKey] = true;
				$mergedRows[] = $row;
			}

			return $mergedRows;
		}

		public function getAssociatedMemberCards(array $options = array())
		{
			$options = array_merge(array(
				'organizationId' => $this->resolveOrganizationId(),
				'includeDescendants' => ((int)$this->get('IDtypeholon') !== 1),
				'skipPermissionFilter' => false,
			), $options);

			if ($this->isOrganizationHolon()) {
				return $this->getOrganizationMemberCards((int)$options['organizationId']);
			}

			$scopeHolonIds = array();
			$visitedHolonIds = array();
			$this->collectMemberScopeHolonIds((bool)$options['includeDescendants'], $scopeHolonIds, $visitedHolonIds);

			$linkRows = $this->loadVisibleMemberLinkRows($scopeHolonIds, (int)$options['organizationId']);

			$cardsByUserId = array();
			foreach ($linkRows as $row) {
				$userId = (int)($row['user_id'] ?? 0);
				if ($userId <= 0) {
					continue;
				}

				$permission = self::resolveMemberPermission($userId, !empty($options['skipPermissionFilter']), (int)$options['organizationId']);
				if (!$permission['canView']) {
					continue;
				}

				if (!isset($cardsByUserId[$userId])) {
					$link = new \dbObject\UserHolon();
					$link->set('IDuser', $userId);
					$cardsByUserId[$userId] = array(
						'userId' => $userId,
						'displayName' => $link->getUserDisplayName((int)$options['organizationId']),
						'photoUrl' => $link->getProfilePhotoUrl((int)$options['organizationId']),
						'initials' => $link->getUserInitials((int)$options['organizationId']),
						'avatarSeed' => $link->getAvatarSeedLabel((int)$options['organizationId']),
						'holonIds' => array(),
						'assignmentLinks' => array(),
						'isPending' => false,
						'hasPendingInvitation' => false,
						'isAdmin' => false,
						'canViewDetail' => $permission['canViewDetail'],
					);
				}

				$linkedHolonId = (int)($row['holon_id'] ?? 0);
				if ($linkedHolonId > 0 && !in_array($linkedHolonId, $cardsByUserId[$userId]['holonIds'], true)) {
					$cardsByUserId[$userId]['holonIds'][] = $linkedHolonId;
				}
				if ($linkedHolonId > 0) {
					$cardsByUserId[$userId]['assignmentLinks'][$linkedHolonId] = array(
						'holonId' => $linkedHolonId,
						'holonTypeId' => (int)($row['holon_type_id'] ?? 0),
						'assignedAt' => $row['holon_assigned_at'] ?? null,
						'focus' => trim((string)($row['holon_focus'] ?? '')),
						'timeBudgetHours' => $row['holon_time_budget_hours'] ?? null,
						'timeBudgetRecurrence' => trim((string)($row['holon_time_budget_recurrence'] ?? '')),
						'moneyBudget' => $row['holon_money_budget'] ?? null,
						'moneyBudgetRecurrence' => trim((string)($row['holon_money_budget_recurrence'] ?? '')),
						'assignmentReviewDate' => $row['holon_assignment_review_date'] ?? null,
					);
				}

				if (
					!(bool)($row['holon_effective_active'] ?? ($row['holon_active'] ?? false))
					|| !(bool)($row['organization_active'] ?? false)
					|| (bool)($row['has_pending_invitation'] ?? false)
				) {
					$cardsByUserId[$userId]['isPending'] = true;
				}
				if ((bool)($row['has_pending_admin_invitation'] ?? false)) {
					$cardsByUserId[$userId]['hasPendingInvitation'] = true;
				}

				$holonParameters = json_decode((string)($row['holon_parameters'] ?? ''), true);
				if (is_array($holonParameters) && !empty($holonParameters['isAdmin'])) {
					$cardsByUserId[$userId]['isAdmin'] = true;
				}
			}

			$cards = array_values($cardsByUserId);
			foreach ($cards as &$card) {
				$card['assignmentLinks'] = array_values($card['assignmentLinks']);
			}
			unset($card);
			usort($cards, static function (array $left, array $right) {
				if ((bool)($left['isAdmin'] ?? false) !== (bool)($right['isAdmin'] ?? false)) {
					return !empty($left['isAdmin']) ? -1 : 1;
				}

				return strcmp(
					self::buildMemberSortKey($left['displayName'] ?? ''),
					self::buildMemberSortKey($right['displayName'] ?? '')
				);
			});

			return $cards;
		}

		public function getAssociatedMemberUserIds(array $options = array())
		{
			$options = array_merge(array(
				'organizationId' => $this->resolveOrganizationId(),
				'includeDescendants' => ((int)$this->get('IDtypeholon') !== 1),
				'skipPermissionFilter' => false,
			), $options);

			if ($this->isOrganizationHolon()) {
				if (!empty($options['skipPermissionFilter'])) {
					$memberships = new \dbObject\ArrayUserOrganization();
					$memberships->loadVisibleForOrganization((int)$options['organizationId']);
					$userIds = array();
					foreach ($memberships as $membership) {
						$userId = (int)$membership->get('IDuser');
						if ($userId > 0) {
							$userIds[$userId] = $userId;
						}
					}
					return array_values($userIds);
				}

				return $this->getOrganizationMemberUserIds((int)$options['organizationId']);
			}

			$scopeHolonIds = array();
			$visitedHolonIds = array();
			$this->collectMemberScopeHolonIds((bool)$options['includeDescendants'], $scopeHolonIds, $visitedHolonIds);

			$linkRows = $this->loadVisibleMemberLinkRows($scopeHolonIds, (int)$options['organizationId']);
			$userIds = array();
			foreach ($linkRows as $row) {
				$userId = (int)($row['user_id'] ?? 0);
				if (!empty($options['activeOnly']) && (!(bool)($row['holon_effective_active'] ?? $row['holon_active'] ?? false)
					|| !(bool)($row['organization_active'] ?? false))) continue;
				if ($userId <= 0 || isset($userIds[$userId])) {
					continue;
				}

				$permission = self::resolveMemberPermission($userId, !empty($options['skipPermissionFilter']), (int)$options['organizationId']);
				if (!$permission['canView']) {
					continue;
				}

				$userIds[$userId] = $userId;
			}

			return array_values($userIds);
		}

		public function getDirectMemberCards($organizationId = 0)
		{
			return $this->getAssociatedMemberCards(array(
				'organizationId' => (int)$organizationId > 0 ? (int)$organizationId : $this->resolveOrganizationId(),
				'includeDescendants' => false,
			));
		}

		public function getDirectMemberUserIds($organizationId = 0)
		{
			if ($this->isOrganizationHolon()) {
				return $this->getOrganizationMemberUserIds((int)$organizationId > 0 ? (int)$organizationId : $this->resolveOrganizationId());
			}

			$linkRows = $this->loadVisibleMemberLinkRows(
				array((int)$this->getId()),
				(int)$organizationId > 0 ? (int)$organizationId : $this->resolveOrganizationId()
			);

			$userIds = array();
			foreach ($linkRows as $row) {
				$userId = (int)($row['user_id'] ?? 0);
				if ($userId <= 0 || isset($userIds[$userId])) {
					continue;
				}

				$userIds[$userId] = $userId;
			}

			return array_values($userIds);
		}

		public function getMemberRemovalSummary($userId, array $options = array())
		{
			$userId = (int)$userId;
			$options = array_merge(array(
				'organizationId' => $this->resolveOrganizationId(),
				'includeDescendants' => ((int)$this->get('IDtypeholon') !== 1),
			), $options);
			$organizationId = (int)$options['organizationId'];

			if ($userId <= 0 || $organizationId <= 0) {
				return array(
					'holonCount' => 0,
					'roleCount' => 0,
				);
			}

			$scopeHolonIds = array();
			$visitedHolonIds = array();
			$this->collectMemberScopeHolonIds((bool)$options['includeDescendants'], $scopeHolonIds, $visitedHolonIds);
			$scopeHolonIds = array_values(array_unique(array_filter(array_map('intval', $scopeHolonIds), function ($holonId) {
				return $holonId > 0;
			})));

			if (count($scopeHolonIds) === 0) {
				return array(
					'holonCount' => 0,
					'roleCount' => 0,
				);
			}

			$placeholders = array();
			$params = array('user_id' => $userId);
			foreach ($scopeHolonIds as $index => $holonId) {
				$placeholder = 'holon_' . $index;
				$placeholders[] = ':' . $placeholder;
				$params[$placeholder] = $holonId;
			}

			$rows = self::fetchAll(
				"SELECT DISTINCT uh.IDholon AS holon_id, h.IDtypeholon AS holon_type
				 FROM user_holon uh
     INNER JOIN holon h ON h.id = uh.IDholon
				 WHERE uh.IDuser = :user_id
				   AND uh.IDholon IN (" . implode(', ', $placeholders) . ")
				   AND uh.is_membership = 1",
				$params
			);

			if (!is_array($rows)) {
				$rows = array();
			}

			$holonIds = array();
			$roleIds = array();
			foreach ($rows as $row) {
				$holonId = (int)($row['holon_id'] ?? 0);
				if ($holonId <= 0) {
					continue;
				}

				$holonIds[$holonId] = $holonId;
				if ((int)($row['holon_type'] ?? 0) === 1) {
					$roleIds[$holonId] = $holonId;
				}
			}

			return array(
				'holonCount' => count($holonIds),
				'roleCount' => count($roleIds),
			);
		}

		public function getVisibleRoleAssignmentsForUser($userId, array $options = array())
		{
			$userId = (int)$userId;
			if ($userId <= 0 || (int)$this->getId() <= 0) {
				return array();
			}

			$options = array_merge(array(
				'organizationId' => $this->resolveOrganizationId(),
				'includeDescendants' => ((int)$this->get('IDtypeholon') !== 1),
			), $options);

			$scopeHolonIds = array();
			$visitedHolonIds = array();
			$this->collectRoleScopeHolonIds((bool)$options['includeDescendants'], $scopeHolonIds, $visitedHolonIds);
			if (!(bool)$options['includeDescendants'] && (int)$this->get('IDtypeholon') !== 1) {
				foreach ($this->getChildrenThroughGroups() as $child) {
					if ((int)$child->get('IDtypeholon') === 1) {
						$scopeHolonIds[(int)$child->getId()] = (int)$child->getId();
					}
				}
			}

			$contextCircleId = (int)($options['contextCircleId'] ?? 0);
			if ($contextCircleId <= 0 && (int)$this->get('IDtypeholon') === 2) {
				$contextCircleId = (int)$this->getId();
			}
			$linkedRoleIds = array();
			$contextCircle = null;
			if ($contextCircleId > 0) {
				if ($contextCircleId === (int)$this->getId()) {
					$contextCircle = $this;
				} else {
					$contextCircle = new self();
					if (!$contextCircle->load($contextCircleId)) {
						$contextCircle = null;
					}
				}
			}
			if ($contextCircle instanceof self && (int)$contextCircle->get('IDtypeholon') === 2) {
				$visitedLinkHolonIds = array();
				$contextCircle->collectLinkRoleIdsForEnglobingCircleMembership($contextCircleId, $linkedRoleIds, $visitedLinkHolonIds);
				foreach ($linkedRoleIds as $linkedRoleId) {
					$scopeHolonIds[] = (int)$linkedRoleId;
				}
			}
			$scopeHolonIds = array_values($scopeHolonIds);

			$linkRows = $this->loadVisibleMemberLinkRows($scopeHolonIds, (int)$options['organizationId']);
			$assignmentsByHolonId = array();

			foreach ($linkRows as $row) {
				if ((int)($row['user_id'] ?? 0) !== $userId) {
					continue;
				}

				$roleHolonId = (int)($row['holon_id'] ?? 0);
				if ($roleHolonId <= 0 || isset($assignmentsByHolonId[$roleHolonId])) {
					continue;
				}

				$roleHolon = new self();
				if (
					!$roleHolon->load($roleHolonId)
					|| !(bool)$roleHolon->get('active')
					|| !(bool)$roleHolon->get('visible')
					|| (int)$roleHolon->get('IDtypeholon') !== 1
				) {
					continue;
				}

				$pathLabels = array();
				$containingCircle = null;
				foreach ($roleHolon->getPathHolons() as $pathHolon) {
					$pathLabel = trim((string)$pathHolon->getDisplayName());
					if ($pathLabel === '') {
						continue;
					}

					$pathLabels[] = $pathLabel;
					if ((int)$pathHolon->get('IDtypeholon') === 2) {
						$containingCircle = $pathHolon;
					}
				}

				$parentHolon = $roleHolon->getParentHolon();
				$isLinkedToContext = isset($linkedRoleIds[$roleHolonId]);
				$assignmentName = trim((string)$roleHolon->getDisplayName());
				$assignmentCircle = $containingCircle;
				$assignmentCircleLabel = $assignmentCircle ? trim((string)$assignmentCircle->getDisplayName()) : '';
				$displayName = $assignmentName;
				if ($isLinkedToContext && $assignmentCircleLabel !== '') {
					$displayName .= ' (' . $assignmentCircleLabel . ')';
				}
				$assignmentsByHolonId[$roleHolonId] = array(
					'holonId' => $roleHolonId,
					'name' => $assignmentName,
					'displayName' => $displayName,
					'focus' => trim((string)($row['holon_focus'] ?? '')),
					'isAdmin' => !empty(json_decode((string)($row['holon_parameters'] ?? ''), true)['isAdmin']),
					'timeBudgetHours' => $row['holon_time_budget_hours'] ?? null,
					'timeBudgetRecurrence' => trim((string)($row['holon_time_budget_recurrence'] ?? '')),
					'moneyBudget' => $row['holon_money_budget'] ?? null,
					'moneyBudgetRecurrence' => trim((string)($row['holon_money_budget_recurrence'] ?? '')),
					'canEditAssignment' => $roleHolon->isAllowed('CAN_EDIT_MEMBER_ASSIGNMENT') || $roleHolon->isAllowed('CAN_EDIT_AFFECTATION_BUDGET') || $roleHolon->isAllowed('CAN_ADD_ADMIN'),
					'parentLabel' => $parentHolon ? trim((string)$parentHolon->getDisplayName()) : '',
					'circleId' => $assignmentCircle ? (int)$assignmentCircle->getId() : 0,
					'circleLabel' => $assignmentCircleLabel,
					'isLinkedToContext' => $isLinkedToContext,
					'contextCircleId' => $isLinkedToContext ? $contextCircleId : 0,
					'pathLabel' => implode(' > ', $pathLabels),
					'isPending' => (
						!(bool)($row['holon_effective_active'] ?? ($row['holon_active'] ?? false))
						|| !(bool)($row['organization_active'] ?? false)
						|| (bool)($row['has_pending_invitation'] ?? false)
					),
				);
			}

			$assignments = array_values($assignmentsByHolonId);
			usort($assignments, static function (array $left, array $right) {
				$comparison = strnatcasecmp(
					self::buildMemberSortKey($left['displayName'] ?? $left['name'] ?? ''),
					self::buildMemberSortKey($right['displayName'] ?? $right['name'] ?? '')
				);
				if ($comparison !== 0) {
					return $comparison;
				}

				if ($left['isPending'] !== $right['isPending']) {
					return $left['isPending'] ? 1 : -1;
				}

				return (int)($left['holonId'] ?? 0) <=> (int)($right['holonId'] ?? 0);
			});

			return $assignments;
		}

		public function getDirectContextAdminUserIds($organizationId = 0)
		{
			$organizationId = (int)$organizationId > 0 ? (int)$organizationId : $this->resolveOrganizationId();
			$userIds = array();

			if ($this->isOrganizationHolon()) {
				$memberships = new \dbObject\ArrayUserOrganization();
				$memberships->loadVisibleForOrganization($organizationId);

				foreach ($memberships as $membership) {
					$userId = (int)$membership->get('IDuser');
					if ($userId <= 0 || !(bool)$membership->get('active') || !$membership->isOrganizationAdmin()) {
						continue;
					}

					$userIds[$userId] = $userId;
				}

				return array_values($userIds);
			}

			$links = new \dbObject\ArrayUserHolon();
			$links->loadActiveForHolonIds(array((int)$this->getId()));

			foreach ($links as $link) {
				$userId = (int)$link->get('IDuser');
				if ($userId <= 0 || !$link->isHolonAdmin()) {
					continue;
				}

				$userIds[$userId] = $userId;
			}

			return array_values(array_unique(array_merge(array_values($userIds), $this->getInheritedContextAdminUserIds())));
		}

		public function getInheritedContextAdminUserIds(): array
		{
			$userIds = array();
			if ((int)$this->get('IDtypeholon') === 2) {
				foreach ($this->getChildrenThroughGroups() as $child) {
					if (!$child->isParentAdminRole()) {
						continue;
					}

					$roleLinks = new \dbObject\ArrayUserHolon();
					$roleLinks->loadActiveForHolonIds(array((int)$child->getId()));
					foreach ($roleLinks as $roleLink) {
						$userId = (int)$roleLink->get('IDuser');
						if ($userId > 0 && $roleLink->isHolonAdmin()) {
							$userIds[$userId] = $userId;
						}
					}
				}
			}

			return array_values($userIds);
		}

		public function isParentAdminRole()
		{
			if ((int)$this->get('IDtypeholon') !== 1) {
				return false;
			}

			if (trim((string)$this->get('templatename')) !== '') {
				return $this->getEffectiveTemplateBooleanField('adminparent');
			}

			$template = $this->getTemplateHolon();
			if ($template) {
				return $template->getEffectiveTemplateBooleanField('adminparent');
			}

			return false;
		}

		public function getEffectiveTemplateAdminBounds()
		{
			$parentTemplate = $this->getTemplateHolon();
			$parentBounds = $parentTemplate
				? $parentTemplate->getEffectiveTemplateAdminBounds()
				: array(
					'min' => 0,
					'max' => null,
					'minLocked' => false,
					'maxLocked' => false,
				);
			$hasParentTemplate = $parentTemplate instanceof self;
			$rawMinimum = $this->get('admin_min');
			$rawMaximum = $this->get('admin_max');
			$hasLocalMinimum = $rawMinimum !== null && trim((string)$rawMinimum) !== '';
			$hasLocalMaximum = $rawMaximum !== null && trim((string)$rawMaximum) !== '';
			$minimum = $hasParentTemplate && (!$hasLocalMinimum || !empty($parentBounds['minLocked']))
				? (int)$parentBounds['min']
				: ($hasLocalMinimum ? max(0, (int)$rawMinimum) : 0);
			$maximum = $hasParentTemplate && (!$hasLocalMaximum || !empty($parentBounds['maxLocked']))
				? $parentBounds['max']
				: ($hasLocalMaximum ? max(0, (int)$rawMaximum) : null);
			if ($maximum !== null && $maximum < $minimum) {
				$maximum = $minimum;
			}

			return array(
				'min' => $minimum,
				'max' => $maximum,
				'minLocked' => !empty($parentBounds['minLocked']) || (bool)$this->get('lockedadminmin'),
				'maxLocked' => !empty($parentBounds['maxLocked']) || (bool)$this->get('lockedadminmax'),
			);
		}

		public function getAdminMemberBounds()
		{
			$template = $this->getTemplateHolon();
			if (!$template && $this->isTemplateNode()) {
				$template = $this;
			}

			if (!$template && $this->isCrossLink()) {
				return $this->getEffectiveTemplateAdminBounds() + [
					'templateId' => 0,
					'minOverridden' => (bool)$this->get('adminminoverride'),
					'maxOverridden' => (bool)$this->get('adminmaxoverride'),
				];
			}

			if (!$template) {
				return array(
					'min' => 0,
					'max' => null,
					'templateId' => 0,
					'minLocked' => false,
					'maxLocked' => false,
					'minOverridden' => false,
					'maxOverridden' => false,
				);
			}

			$templateBounds = $template->getEffectiveTemplateAdminBounds();
			$isTemplate = (int)$template->getId() === (int)$this->getId();
			$minimumLocked = !empty($templateBounds['minLocked']);
			$maximumLocked = !empty($templateBounds['maxLocked']);
			$minimumOverridden = !$isTemplate && !$minimumLocked && (bool)$this->get('adminminoverride');
			$maximumOverridden = !$isTemplate && !$maximumLocked && (bool)$this->get('adminmaxoverride');
			$minimum = $minimumOverridden
				? max(0, (int)$this->get('admin_min'))
				: (int)$templateBounds['min'];
			$rawMaximum = $maximumOverridden ? $this->get('admin_max') : $templateBounds['max'];
			$maximum = $rawMaximum === null || trim((string)$rawMaximum) === ''
				? null
				: max(0, (int)$rawMaximum);
			if ($maximum !== null && $maximum < $minimum) {
				$maximum = $minimum;
			}

			return array(
				'min' => $minimum,
				'max' => $maximum,
				'templateId' => (int)$template->getId(),
				'minLocked' => $minimumLocked,
				'maxLocked' => $maximumLocked,
				'minOverridden' => $minimumOverridden,
				'maxOverridden' => $maximumOverridden,
			);
		}

		public function getDirectActiveMemberUserIds($organizationId = 0)
		{
			$organizationId = (int)$organizationId > 0 ? (int)$organizationId : $this->resolveOrganizationId();
			if ($organizationId <= 0) {
				return array();
			}

			if ($this->isOrganizationHolon()) {
				return $this->getOrganizationMemberUserIds($organizationId);
			}

			$rows = self::fetchAll(
				'SELECT DISTINCT `IDuser` FROM `user_holon` WHERE `IDholon` = :holon_id AND `active` = 1 AND `is_membership` = 1',
				array('holon_id' => (int)$this->getId())
			);
			if ($rows === false) {
				return array();
			}

			$userIds = array();
			foreach ($rows as $row) {
				$userId = (int)($row['IDuser'] ?? 0);
				if ($userId > 0) {
					$userIds[$userId] = $userId;
				}
			}

			return array_values($userIds);
		}

		public function getAdminMemberConstraintState($organizationId = 0)
		{
			$organizationId = (int)$organizationId > 0 ? (int)$organizationId : $this->resolveOrganizationId();
			$bounds = $this->getAdminMemberBounds();
			$adminUserIds = $this->getDirectContextAdminUserIds($organizationId);
			$memberUserIds = $this->getDirectActiveMemberUserIds($organizationId);

			return array_merge($bounds, array(
				'adminCount' => count($adminUserIds),
				'memberCount' => count($memberUserIds),
				'adminUserIds' => array_values(array_map('intval', $adminUserIds)),
				'memberUserIds' => array_values(array_map('intval', $memberUserIds)),
			));
		}

		public function validateMemberAdditionAdminBounds($userId, $isAdmin, array $options = array())
		{
			$userId = (int)$userId;
			$isAdmin = (bool)$isAdmin;
			$options = array_merge(array(
				'organizationId' => $this->resolveOrganizationId(),
				'canAssignAdmin' => true,
				'includePendingAdmins' => true,
			), $options);
			$state = $this->getAdminMemberConstraintState((int)$options['organizationId']);
			$adminUserIds = array_fill_keys(array_map('intval', $state['adminUserIds']), true);

			if ($isAdmin) {
				if (!isset($adminUserIds[$userId]) && $state['max'] !== null) {
					$pendingAdminCount = 0;
					if (!empty($options['includePendingAdmins'])) {
						$pendingAdminCount = \dbObject\Invitation::countPendingRequestedHolonAdmins(
							(int)$options['organizationId'],
							(int)$this->getId(),
							$userId
						);
					}

					if ((int)$state['adminCount'] + $pendingAdminCount >= (int)$state['max']) {
						return array(
							'status' => false,
							'message' => self::uiMessage('admin_maximum', ['count' => (int)$state['max']]),
						);
					}
				}

				return array('status' => true);
			}

			if ((int)$state['min'] > 0 && (int)$state['adminCount'] < (int)$state['min']) {
				return array(
					'status' => false,
					'message' => !empty($options['canAssignAdmin'])
						? self::uiMessage('admin_minimum', ['count' => (int)$state['min']])
						: self::uiMessage('admin_minimum_denied', ['count' => (int)$state['min']]),
				);
			}

			return array('status' => true);
		}

		public function validateMemberAdminStatusChange($userId, $isAdmin, $organizationId = 0)
		{
			$userId = (int)$userId;
			$isAdmin = (bool)$isAdmin;
			$state = $this->getAdminMemberConstraintState($organizationId);
			$adminUserIds = array_fill_keys(array_map('intval', $state['adminUserIds']), true);

			if ($isAdmin) {
				return $this->validateMemberAdditionAdminBounds($userId, true, array(
					'organizationId' => $organizationId,
				));
			}

			if (!isset($adminUserIds[$userId])) {
				return array('status' => true);
			}

			if ((int)$state['adminCount'] - 1 < (int)$state['min']) {
				return array(
					'status' => false,
					'message' => self::uiMessage('admin_member_minimum', ['count' => (int)$state['min']]),
				);
			}

			return array('status' => true);
		}

		public function validateDirectMemberRemovalAdminBounds($userId, $organizationId = 0)
		{
			$userId = (int)$userId;
			$state = $this->getAdminMemberConstraintState($organizationId);
			$adminUserIds = array_fill_keys(array_map('intval', $state['adminUserIds']), true);
			$memberUserIds = array_fill_keys(array_map('intval', $state['memberUserIds']), true);
			if (!isset($adminUserIds[$userId]) || !isset($memberUserIds[$userId])) {
				return array('status' => true);
			}

			$remainingMemberCount = max(0, (int)$state['memberCount'] - 1);
			$remainingAdminCount = max(0, (int)$state['adminCount'] - 1);
			if ($remainingMemberCount > 0 && $remainingAdminCount < (int)$state['min']) {
				return array(
					'status' => false,
					'message' => self::uiMessage('admin_removal_minimum', ['count' => (int)$state['min']]),
				);
			}

			return array('status' => true);
		}

		public function setMemberContextAdmin($userId, $isAdmin, $organizationId = 0)
		{
			$userId = (int)$userId;
			$isAdmin = (bool)$isAdmin;
			$organizationId = (int)$organizationId > 0 ? (int)$organizationId : $this->resolveOrganizationId();
			$currentUserId = function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0);

			if (!$this->userIsAllowed($currentUserId, 'CAN_ADD_ADMIN', false)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_n_avez_pas_le_droit_de_gerer_le_statut_admin_dans_ce_contexte'),
				);
			}

			if ($userId <= 0 || $organizationId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_membre_ou_le_contexte_est_invalide'),
				);
			}

			$adminConstraintResult = $this->validateMemberAdminStatusChange($userId, $isAdmin, $organizationId);
			if (empty($adminConstraintResult['status'])) {
				return $adminConstraintResult;
			}

			if ($this->isOrganizationHolon()) {
				$organization = new \dbObject\Organization();
				$membership = new \dbObject\UserOrganization();
				if (
					$organization->load($organizationId)
					&& $membership->load(array(
						array('IDuser', $userId),
						array('IDorganization', $organizationId),
					))
					&& (bool)$membership->get('active')
					&& $membership->isOrganizationAdmin()
					&& $organization->countActiveAdminMemberships($userId) === 0
				) {
					return array(
						'status' => false,
						'message' => self::uiMessage('le_dernier_admin_de_l_organisation_ne_peut_pas_etre_retire'),
					);
				}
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

				if ($this->isOrganizationHolon()) {
					$organization = new \dbObject\Organization();
					if (!$organization->load($organizationId)) {
						throw new \RuntimeException("L'organisation est introuvable.");
					}

					$membership = new \dbObject\UserOrganization();
					if (!$membership->load(array(
						array('IDuser', $userId),
						array('IDorganization', $organizationId),
					))) {
						throw new \RuntimeException("Cette personne n'est pas membre de l'organisation.");
					}

					if (!(bool)$membership->get('active')) {
						throw new \RuntimeException("Le statut admin ne peut être modifié que pour un membre actif de l'organisation.");
					}

					if (!$isAdmin && $membership->isOrganizationAdmin() && $organization->countActiveAdminMemberships($userId) === 0) {
						throw new \RuntimeException("Le dernier admin de l'organisation ne peut pas perdre ses droits.");
					}

					$saveResult = $membership->setOrganizationAdmin($isAdmin);
					if (!is_array($saveResult) || empty($saveResult['status'])) {
						throw new \RuntimeException("Le statut admin n'a pas pu être enregistré.");
					}
				} else {
					$link = new \dbObject\UserHolon();
					if (!$link->load(array(
						array('IDuser', $userId),
						array('IDholon', (int)$this->getId()),
					))) {
						if (!$isAdmin) {
							$pdo->commit();
							return array(
								'status' => true,
								'message' => self::uiMessage('aucune_mise_a_jour_necessaire'),
							);
						}

						$link->set('IDuser', $userId);
						$link->set('IDholon', (int)$this->getId());
						$link->set('active', true);
					} elseif (!(bool)$link->get('active')) {
						$link->set('active', true);
					}

					$saveResult = $link->setHolonAdmin($isAdmin);
					if (!is_array($saveResult) || empty($saveResult['status'])) {
						throw new \RuntimeException("Le statut admin n'a pas pu être enregistré.");
					}
				}
				$pdo->commit();
				return array(
					'status' => true,
					'message' => $isAdmin
						? 'Le statut admin a été accordé pour ce contexte.'
						: 'Le statut admin a été retiré pour ce contexte.',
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

		public function removeMember($userId, array $options = array())
		{
			$userId = (int)$userId;
			$options = array_merge(array(
				'organizationId' => $this->resolveOrganizationId(),
				'includeDescendants' => ((int)$this->get('IDtypeholon') !== 1),
			), $options);
			$organizationId = (int)$options['organizationId'];

			if (!$this->isAllowed('CAN_DELETE_MEMBER', false)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_n_avez_pas_le_droit_de_modifier_ce_contexte'),
				);
			}

			if ($userId <= 0 || $organizationId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('le_membre_ou_le_contexte_est_invalide'),
				);
			}

			$scopeHolonIdsForConstraintCheck = array();
			$visitedHolonIdsForConstraintCheck = array();
			$this->collectMemberScopeHolonIds((bool)$options['includeDescendants'], $scopeHolonIdsForConstraintCheck, $visitedHolonIdsForConstraintCheck);
			foreach (array_values(array_unique(array_map('intval', $scopeHolonIdsForConstraintCheck))) as $scopeHolonId) {
				if ($scopeHolonId <= 0) {
					continue;
				}

				$scopeHolon = (int)$this->getId() === $scopeHolonId ? $this : new self();
				if ($scopeHolon !== $this && !$scopeHolon->load($scopeHolonId)) {
					continue;
				}

				$affectedMembership = new \dbObject\UserHolon();
				if ($affectedMembership->load(array(
					array('IDuser', $userId),
					array('IDholon', $scopeHolonId),
					array('is_membership', 1),
				)) && !$scopeHolon->isAllowed('CAN_DELETE_MEMBER', false)) {
					return array('status' => false, 'message' => self::uiMessage('droit_de_retrait_insuffisant_dans_un_contexte_descendant'));
				}

				$adminConstraintResult = $scopeHolon->validateDirectMemberRemovalAdminBounds($userId, $organizationId);
				if (empty($adminConstraintResult['status'])) {
					return $adminConstraintResult;
				}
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

				$memberUser = new \dbObject\User();
				if (!$memberUser->load($userId)) {
					$memberUser->setId($userId);
				}

				$organizationMembership = new \dbObject\UserOrganization();
				$hasPendingOrganizationMembership = $organizationMembership->load(array(
					array('IDuser', $userId),
					array('IDorganization', $organizationId),
				)) && !(bool)$organizationMembership->get('active');

				$updatedLinkCount = 0;
				$removedHolonIds = array();
				$scopeHolonIds = array();
				$visitedHolonIds = array();
				$this->collectMemberScopeHolonIds((bool)$options['includeDescendants'], $scopeHolonIds, $visitedHolonIds);
				$scopeHolonIds = array_values(array_unique(array_filter(array_map('intval', $scopeHolonIds), function ($holonId) {
					return $holonId > 0;
				})));

				if (count($scopeHolonIds) > 0) {
					$placeholders = array();
					$params = array('user_id' => $userId);
					foreach ($scopeHolonIds as $index => $holonId) {
						$placeholder = 'holon_' . $index;
						$placeholders[] = ':' . $placeholder;
						$params[$placeholder] = $holonId;
					}

					$linkRows = \dbObject\DbObject::fetchAll(
						"SELECT id FROM user_holon WHERE IDuser = :user_id AND is_membership = 1 AND IDholon IN (" . implode(', ', $placeholders) . ")",
						$params
					);

					if ($linkRows !== false) {
						foreach ($linkRows as $row) {
							$linkId = (int)($row['id'] ?? 0);
							if ($linkId <= 0) {
								continue;
							}

							$link = new \dbObject\UserHolon();
							if (!$link->load($linkId)) {
								continue;
							}

							if ($hasPendingOrganizationMembership) {
								$removedHolonId = (int)$link->get('IDholon');
								if (!$link->delete()) {
									throw new \RuntimeException(self::uiMessage('copy.le_membre_ne_peut_pas_etre_retire_de_ce_contexte'));
								}

								$updatedLinkCount += 1;
								if ($removedHolonId > 0) {
									$removedHolonIds[$removedHolonId] = $removedHolonId;
								}
								continue;
							}

							$link->set('active', false);
							$saveResult = $link->setHolonAdmin(false);
							if (!is_array($saveResult) || empty($saveResult['status'])) {
								throw new \RuntimeException("Le membre n'a pas pu être retiré de ce contexte.");
							}

							$updatedLinkCount += 1;
							$removedHolonId = (int)$link->get('IDholon');
							if ($removedHolonId > 0) {
								$removedHolonIds[$removedHolonId] = $removedHolonId;
							}
						}
					}
				}

				$membershipUpdated = false;
				if ($hasPendingOrganizationMembership) {
					$remainingLinkCount = self::fetchValue(
						"SELECT COUNT(*)
						 FROM user_holon uh
         INNER JOIN holon h ON h.id = uh.IDholon
						 WHERE uh.IDuser = :user_id
						   AND uh.is_membership = 1
						   AND h.IDorganization = :organization_id",
						array(
							'user_id' => $userId,
							'organization_id' => $organizationId,
						)
					);
					if ($remainingLinkCount === false) {
						throw new \RuntimeException(self::uiMessage('copy.les_liens_du_membre_ne_peuvent_pas_etre_verifies'));
					}
					$remainingLinkCount = (int)$remainingLinkCount;

					if ($remainingLinkCount === 0) {
						if (!$organizationMembership->delete()) {
							throw new \RuntimeException(self::uiMessage('copy.le_membre_ne_peut_pas_etre_retire_de_l_organisation'));
						}

						$pendingInvitation = \dbObject\Invitation::findPendingForOrganizationUser($organizationId, $userId);
						if ($pendingInvitation instanceof \dbObject\Invitation && $pendingInvitation->isAdminInitiatedInvitation()) {
							$pendingInvitation->set('status', 'canceled');
							$pendingInvitation->set('dateresponse', new \DateTime());
							$pendingInvitation->set('active', false);
							$invitationSaveResult = $pendingInvitation->save();
							if (!is_array($invitationSaveResult) || empty($invitationSaveResult['status'])) {
								throw new \RuntimeException(self::uiMessage('copy.l_invitation_ne_peut_pas_etre_annulee'));
							}
						}

						$membershipUpdated = true;
					}
				}

				if ($this->isOrganizationHolon() && $hasPendingOrganizationMembership && !$membershipUpdated) {
					if (!$organizationMembership->delete()) {
						throw new \RuntimeException(self::uiMessage('copy.le_membre_ne_peut_pas_etre_retire_de_l_organisation'));
					}

					$membershipUpdated = true;
				} elseif ($this->isOrganizationHolon()) {
					$membership = new \dbObject\UserOrganization();
					if ($membership->load(array(
						array('IDuser', $userId),
						array('IDorganization', $organizationId),
					))) {
						$membership->set('active', false);
						$saveResult = $membership->setOrganizationAdmin(false);
						if (!is_array($saveResult) || empty($saveResult['status'])) {
							throw new \RuntimeException("Le membre n'a pas pu être retiré de l'organisation.");
						}

						$membershipUpdated = true;
					}
				}

				if ($updatedLinkCount === 0 && !$membershipUpdated) {
					throw new \RuntimeException("Aucun lien membre actif n'a été trouvé dans ce contexte.");
				}

				$scopeUpdateResult = \dbObject\Document::normalizeSelfScopedDocumentsForAuthorContext($organizationId, $userId);
				if (!is_array($scopeUpdateResult) || empty($scopeUpdateResult['status'])) {
					throw new \RuntimeException(self::uiMessage('copy.les_portees_des_documents_lies_a_ce_membre_n_ont_pas_pu_etre_mises_a_j'));
				}

				$this->recordMemberRemovedHistory($memberUser, $organizationId, array_values($removedHolonIds), $membershipUpdated);

				$pdo->commit();
				return array(
					'status' => true,
					'message' => $this->isOrganizationHolon()
						? "Le membre a été retiré de l'organisation."
						: 'Le membre a été retiré de ce contexte.',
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

		protected function ensureOrganizationMembership(\dbObject\User $user, $organizationId, $isActive = true)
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

			$membership->set('active', (bool)$isActive);
			$saveResult = $membership->save();
			if (!is_array($saveResult) || empty($saveResult['status'])) {
				throw new \RuntimeException("Impossible d'attacher cette personne à l'organisation.");
			}

			return $membership;
		}

		protected function ensureHolonMembership(\dbObject\User $user, $isActive = true, $focus = '')
		{
			if ((int)$user->getId() <= 0 || (int)$this->getId() <= 0) {
				throw new \RuntimeException('Le lien vers cet espace est invalide.');
			}

			$link = new \dbObject\UserHolon();
			if (!$link->load(array(
				array('IDuser', (int)$user->getId()),
				array('IDholon', (int)$this->getId()),
			))) {
				$link->set('IDuser', (int)$user->getId());
				$link->set('IDholon', (int)$this->getId());
			}

			$link->set('focus', trim((string)$focus));
			$link->set('active', (bool)$isActive);
			$saveResult = $link->save();
			if (!is_array($saveResult) || empty($saveResult['status'])) {
				throw new \RuntimeException("Impossible d'attacher cette personne à cet espace.");
			}

			if (!$isActive) {
				$scopeUpdateResult = \dbObject\Document::normalizeSelfScopedDocumentsForAuthorContext($this->resolveOrganizationId(), (int)$user->getId());
				if (!is_array($scopeUpdateResult) || empty($scopeUpdateResult['status'])) {
					throw new \RuntimeException(self::uiMessage('copy.impossible_de_mettre_a_jour_les_documents_de_cette_personne'));
				}
			}

			return $link;
		}

		protected function requiresInvitationForUser(\dbObject\User $user, $organizationId)
		{
			$membership = new \dbObject\UserOrganization();
			if ($membership->load(array(
				array('IDuser', (int)$user->getId()),
				array('IDorganization', (int)$organizationId),
			))) {
				return !(bool)$membership->get('active');
			}

			return true;
		}

		protected function hasActiveOrganizationMembership(\dbObject\User $user, $organizationId)
		{
			$membership = new \dbObject\UserOrganization();
			return $membership->load(array(
				array('IDuser', (int)$user->getId()),
				array('IDorganization', (int)$organizationId),
			)) && (bool)$membership->get('active');
		}

		protected function getHistoryTypeLabel()
		{
			$label = $this->getTypeLabel();
			return function_exists('mb_strtolower')
				? mb_strtolower($label, 'UTF-8')
				: strtolower($label);
		}

		protected function getHistoryReferenceLabel()
		{
			$name = trim((string)$this->getDisplayName());
			$typeLabel = $this->getHistoryTypeLabel();

			if ($name === '') {
				return $typeLabel;
			}

			return $typeLabel . ' ' . $name;
		}

		protected function buildMemberHistoryAuthorData($organizationId)
		{
			$organizationId = (int)$organizationId;
			$authorUserId = (int)\commonGetCurrentUserId();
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

			return array(
				'userId' => $authorUserId,
				'label' => $authorLabel,
			);
		}

		protected function buildMemberHistoryUserLabel(\dbObject\User $memberUser, $organizationId)
		{
			$organizationId = (int)$organizationId;
			$memberLabel = trim((string)$memberUser->getScopedDisplayName($organizationId));
			if ($memberLabel === '') {
				$memberLabel = trim((string)$memberUser->get('email'));
			}
			if ($memberLabel === '') {
				$memberLabel = 'Utilisateur ' . (int)$memberUser->getId();
			}

			return $memberLabel;
		}

		protected function buildHistoryHolonReferenceToken($holonId)
		{
			$holonId = (int)$holonId;
			if ($holonId <= 0) {
				return '';
			}

			if ($holonId === (int)$this->getId()) {
				return \dbObject\History::buildReferenceToken('holon', $holonId, $this->getHistoryReferenceLabel());
			}

			$holon = new \dbObject\Holon();
			$holonLabel = 'Espace ' . $holonId;
			if ($holon->load($holonId)) {
				$holonLabel = $holon->getHistoryReferenceLabel();
			}

			return \dbObject\History::buildReferenceToken('holon', $holonId, $holonLabel);
		}

		protected function buildHistoryHolonReferenceList(array $holonIds)
		{
			$tokens = array();
			$seenHolonIds = array();

			foreach ($holonIds as $holonId) {
				$holonId = (int)$holonId;
				if ($holonId <= 0 || isset($seenHolonIds[$holonId])) {
					continue;
				}

				$seenHolonIds[$holonId] = true;
				$token = $this->buildHistoryHolonReferenceToken($holonId);
				if ($token !== '') {
					$tokens[] = $token;
				}
			}

			return $tokens;
		}

		protected function recordMemberAddedHistory(\dbObject\User $memberUser, $organizationId)
		{
			$organizationId = (int)$organizationId;
			$authorUserId = (int)\commonGetCurrentUserId();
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

			$content = \dbObject\History::buildReferenceToken('user', (int)$memberUser->getId(), $memberLabel)
				. ' a été ajouté au '
				. \dbObject\History::buildReferenceToken('holon', (int)$this->getId(), $this->getHistoryReferenceLabel())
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
					'IDholon' => (int)$this->getId(),
					'authorUserId' => $authorUserId,
				),
				'holon',
				(int)$this->getId()
			);

			if (!is_array($saveResult) || empty($saveResult['status'])) {
				throw new \RuntimeException("L'historique de l'ajout n'a pas pu être enregistré.");
			}
		}

		protected function recordMemberRemovedHistory(\dbObject\User $memberUser, $organizationId, array $removedHolonIds = array(), $membershipUpdated = false)
		{
			$organizationId = (int)$organizationId;
			$authorData = $this->buildMemberHistoryAuthorData($organizationId);
			$authorUserId = (int)($authorData['userId'] ?? 0);
			$authorLabel = (string)($authorData['label'] ?? 'Utilisateur');
			$memberLabel = $this->buildMemberHistoryUserLabel($memberUser, $organizationId);
			$holonTokens = $this->buildHistoryHolonReferenceList($removedHolonIds);

			if (count($holonTokens) === 0) {
				$holonTokens[] = \dbObject\History::buildReferenceToken('holon', (int)$this->getId(), $this->getHistoryReferenceLabel());
			}

			if (count($holonTokens) === 1) {
				$content = \dbObject\History::buildReferenceToken('user', (int)$memberUser->getId(), $memberLabel)
					. ' a été retiré du '
					. $holonTokens[0]
					. ' par '
					. \dbObject\History::buildReferenceToken('user', $authorUserId, $authorLabel)
					. '.';
			} else {
				$content = \dbObject\History::buildReferenceToken('user', (int)$memberUser->getId(), $memberLabel)
					. ' a été retiré des espaces suivants par '
					. \dbObject\History::buildReferenceToken('user', $authorUserId, $authorLabel)
					. ' : '
					. implode(', ', $holonTokens)
					. '.';
			}

			if (!empty($membershipUpdated) && $this->isOrganizationHolon()) {
				$content .= ' Son adhésion a aussi été retirée de l’organisation.';
			}

			$saveResult = \dbObject\History::createEntry(
				$organizationId,
				$authorUserId,
				'holon_member_removed',
				$content,
				array(
					'IDtargetuser' => (int)$memberUser->getId(),
					'IDholon' => (int)$this->getId(),
					'authorUserId' => $authorUserId,
					'removedHolonIds' => array_values(array_map('intval', $removedHolonIds)),
					'membershipUpdated' => !empty($membershipUpdated),
				),
				'holon',
				(int)$this->getId()
			);

			if (!is_array($saveResult) || empty($saveResult['status'])) {
				throw new \RuntimeException("L'historique du retrait n'a pas pu être enregistré.");
			}
		}

		protected function resolveMemberUser($userId = 0, $email = '')
		{
			$userId = (int)$userId;
			$email = trim(mb_strtolower((string)$email, 'UTF-8'));

			if ($userId > 0) {
				$user = new \dbObject\User();
				if (!$user->load($userId)) {
					throw new \RuntimeException('La personne sélectionnée est introuvable.');
				}

				return $user;
			}

			if ($email === '') {
				throw new \RuntimeException('Sélectionnez une personne ou saisissez une adresse e-mail.');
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
				throw new \RuntimeException("Le profil n'a pas pu être créé.");
			}

			return $user;
		}

		public function addMember($userId = 0, $email = '', array $options = array())
		{
			$isAdmin = !empty($options['isAdmin']);
			$focus = trim((string)($options['focus'] ?? ''));
			$currentUserId = function_exists('commonGetCurrentUserId')
				? (int)\commonGetCurrentUserId()
				: (int)($_SESSION['currentUser'] ?? 0);
			if (!$this->userIsAllowed($currentUserId, 'CAN_ADD_MEMBER', false)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_n_avez_pas_le_droit_d_ajouter_un_membre_dans_ce_contexte'),
				);
			}
			if ($isAdmin && !$this->userIsAllowed($currentUserId, 'CAN_ADD_ADMIN', false)) {
				return array(
					'status' => false,
					'message' => self::uiMessage('vous_n_avez_pas_le_droit_de_gerer_le_statut_admin_dans_ce_contexte'),
				);
			}

			$organizationId = $this->resolveOrganizationId();
			if ($organizationId <= 0) {
				return array(
					'status' => false,
					'message' => self::uiMessage('l_organisation_liee_a_cet_espace_est_introuvable'),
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

				$user = $this->resolveMemberUser($userId, $email);
				$adminConstraintResult = $this->validateMemberAdditionAdminBounds(
					(int)$user->getId(),
					$isAdmin,
					array(
						'organizationId' => $organizationId,
						'canAssignAdmin' => $this->userIsAllowed($currentUserId, 'CAN_ADD_ADMIN', false),
					)
				);
				if (empty($adminConstraintResult['status'])) {
					throw new \RuntimeException((string)($adminConstraintResult['message'] ?? self::uiMessage('copy.les_contraintes_d_admins_ne_sont_pas_respectees')));
				}

				$invitationIssue = array();
				$pendingInvitation = \dbObject\Invitation::findPendingForOrganizationUser($organizationId, (int)$user->getId());
				if ($isAdmin && $pendingInvitation instanceof \dbObject\Invitation) {
					$requestedAdminResult = $pendingInvitation->addRequestedHolonAdmin((int)$this->getId());
					if (!is_array($requestedAdminResult) || empty($requestedAdminResult['status'])) {
						throw new \RuntimeException(self::uiMessage('copy.le_statut_admin_demande_n_a_pas_pu_etre_memorise'));
					}
				}
				$hasActiveOrganizationMembership = $this->hasActiveOrganizationMembership($user, $organizationId);
				$requiresInvitation = !$hasActiveOrganizationMembership && !($pendingInvitation instanceof \dbObject\Invitation);
				$canApprovePendingRequest = $pendingInvitation instanceof \dbObject\Invitation && $pendingInvitation->isMemberInitiatedRequest();
				$keepsPendingInvitation = $pendingInvitation instanceof \dbObject\Invitation
					&& !$hasActiveOrganizationMembership
					&& !$canApprovePendingRequest;
				$isPendingAdd = $requiresInvitation || $keepsPendingInvitation;
				$organizationMembership = null;
				$holonMembership = null;

				if ($canApprovePendingRequest) {
					$approvalResult = $pendingInvitation->approveByAdmin([
						'approvedByUserId' => $currentUserId,
						'sendConfirmationEmail' => false,
					]);
					if (!($approvalResult['status'] ?? false)) {
						throw new \RuntimeException((string)($approvalResult['message'] ?? self::uiMessage('copy.l_ajout_en_attente_n_a_pas_pu_etre_finalise')));
					}

					$this->ensureOrganizationMembership($user, $organizationId, true);
					$this->ensureHolonMembership($user, true, $focus);
				} elseif ($keepsPendingInvitation) {
					$this->ensureOrganizationMembership($user, $organizationId, false);
					$this->ensureHolonMembership($user, false, $focus);
				} elseif ($requiresInvitation) {
					$organizationMembership = $this->ensureOrganizationMembership($user, $organizationId, false);
					$holonMembership = $this->ensureHolonMembership($user, false, $focus);

					$invitationIssue = \dbObject\Invitation::issue(
						$organizationId,
						(int)$user->getId(),
						(int)\commonGetCurrentUserId(),
						trim((string)$user->get('email')),
						array(
							'holonAdminId' => $isAdmin ? (int)$this->getId() : 0,
						)
					);

					if (!empty($invitationIssue['created']) && isset($invitationIssue['invitation'])) {
						$invitationIssue['invitation']->sendEmail();
					}
				} else {
					$organizationMembership = $this->ensureOrganizationMembership($user, $organizationId, true);
					$holonMembership = $this->ensureHolonMembership($user, true, $focus);

					if ($isAdmin) {
						$saveResult = $this->isOrganizationHolon()
							? $organizationMembership->setOrganizationAdmin(true)
							: $holonMembership->setHolonAdmin(true);
						if (!is_array($saveResult) || empty($saveResult['status'])) {
							throw new \RuntimeException(self::uiMessage('copy.le_statut_admin_n_a_pas_pu_etre_enregistre'));
						}
					}
				}

				$this->recordMemberAddedHistory($user, $organizationId);

				$pdo->commit();

				return array(
					'status' => true,
					'message' => $isPendingAdd
						? (
							!empty($invitationIssue['created'])
								? 'Invitation envoyée : ' . trim((string)$user->get('email'))
								: 'Ajout en attente de confirmation : ' . trim((string)$user->get('email'))
						)
						: (
							trim((string)$user->get('email')) !== ''
								? 'Membre ajouté : ' . trim((string)$user->get('email'))
								: 'Membre ajouté.'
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

		public function isTemplateNode($rootHolonId = 0)
		{
			$rootHolonId = (int)$rootHolonId;
			if ($rootHolonId > 0 && (int)$this->get('IDholon_org') !== $rootHolonId) {
				return false;
			}

			if (!(bool)$this->get('active')) {
				return false;
			}

			if (!(bool)$this->get('visible')) {
				return true;
			}

			return trim((string)$this->get('templatename')) !== '';
		}

		public function getTemplateChildren()
		{
			$children = new \dbObject\ArrayHolon();
			$children->load([
				"filter" => 'active = 1'
					. ' and IDholon_parent = ' . (int)$this->get("id")
					. ' and (visible = 0 or (templatename is not null and templatename != ""))',
				"orderBy" => [
					["field" => "IDtypeholon", "dir" => "ASC"],
					["field" => "templatename", "dir" => "ASC"],
					["field" => "name", "dir" => "ASC"],
					["field" => "id", "dir" => "ASC"],
				],
			]);

			return $children;
		}

		protected function finalizeTemplatePropertyDefinition(array $definition)
		{
			$definition['mandatory'] = !empty($definition['mandatory']);
			$definition['locked'] = !empty($definition['locked']);
			$definition['inheritedMandatory'] = !empty($definition['inheritedMandatory']);
			$definition['inheritedLocked'] = !empty($definition['inheritedLocked']);
			$definition['effectiveMandatory'] = $definition['inheritedMandatory'] || $definition['mandatory'];
			$definition['effectiveLocked'] = $definition['inheritedLocked'] || $definition['locked'];
			$definition['canDelete'] = !$definition['inheritedMandatory']
				&& $this->isAllowed(Property::permissionKey('DELETE', $definition['type'] ?? null), false);
			$definition['canEditValue'] = !$definition['inheritedLocked']
				&& $this->isAllowed(Property::permissionKey('EDIT', $definition['type'] ?? null), false);

			return $definition;
		}

		// Resout valeur visible
		protected function getTemplateDefinitionVisibleValue(array $definition)
		{
			$localValue = isset($definition['value']) ? (string)$definition['value'] : '';
			$inheritedValue = isset($definition['inheritedValue']) ? (string)$definition['inheritedValue'] : '';
			$isList = \dbObject\PropertyFormat::isListFormat((int)($definition['formatId'] ?? 0));
			$isLockedByAncestor = !empty($definition['inheritedLocked']);

			if ($isLockedByAncestor) {
				return $inheritedValue;
			}

			if ($isList) {
				return PropertyFormat::combineValues((int)$definition['formatId'], [$inheritedValue, $localValue]);
			}

			$localValue = trim($localValue);
			if ($localValue !== '') {
				return $localValue;
			}

			return $inheritedValue;
		}

		// Construit definition propriete
		protected function buildTemplatePropertyDefinition(\dbObject\Property $property, ?\dbObject\HolonProperty $holonProperty = null, array $overrides = array())
		{
			$format = new \dbObject\PropertyFormat();
			$formatName = \dbObject\PropertyFormat::getBuiltinFormatName((int)$property->get('IDpropertyformat'));
			if ((int)$property->get('IDpropertyformat') > 0 && $format->load((int)$property->get('IDpropertyformat'))) {
				$formatName = (string)$format->get('name');
			}

			$localMandatory = $holonProperty ? (bool)$holonProperty->get('mandatory') : false;
			$localLocked = $holonProperty ? (bool)$holonProperty->get('locked') : false;

			$definition = array(
				'holonPropertyId' => $holonProperty ? (int)$holonProperty->getId() : 0,
				'id' => (int)$property->getId(),
				'name' => (string)$property->get('name'),
				'shortname' => (string)$property->get('shortname'),
				'type' => Property::normalizeType($property->get('type')),
				'formatId' => (int)$property->get('IDpropertyformat'),
				'formatName' => $formatName,
				'listItemType' => (string)$property->get('listitemtype'),
				'listHolonTypeIds' => \dbObject\Property::parseHolonTypeIds($property->get('listholontypeids')),
				'mandatory' => $localMandatory,
				'locked' => $localLocked,
				'inheritedMandatory' => false,
				'inheritedLocked' => false,
				'effectiveMandatory' => $localMandatory,
				'effectiveLocked' => $localLocked,
				'position' => (int)($holonProperty ? ($holonProperty->get('position') ?: $property->get('position') ?: 0) : ($property->get('position') ?: 0)),
				'value' => $holonProperty && $holonProperty->get('value') !== null ? (string)$holonProperty->get('value') : '',
				'inheritedValue' => '',
				'isInherited' => false,
				'isLocal' => true,
			);

			return $this->finalizeTemplatePropertyDefinition(array_merge($definition, $overrides));
		}

		// Charge proprietes locales
		protected function getLocalTemplateHolonProperties()
		{
			$holonProperties = new \dbObject\ArrayHolonProperty();
			$holonProperties->load([
				"where" => [
					["field" => "IDholon", "value" => $this->getId()],
				],
				"orderBy" => [
					["field" => "position", "dir" => "ASC"],
					["field" => "id", "dir" => "ASC"],
				],
			]);

			return $holonProperties;
		}

		// Agrege proprietes template
		public function getTemplatePropertyDefinitions()
		{
			$definitionsByPropertyId = array();
			$inheritedOrder = 0;

			$parentTemplateId = (int)$this->get('IDholon_template');
			if ($parentTemplateId > 0) {
				$parentTemplate = new self();
				if ($parentTemplate->load($parentTemplateId)) {
					foreach ($parentTemplate->getTemplatePropertyDefinitions() as $parentDefinition) {
						$propertyId = (int)($parentDefinition['id'] ?? 0);
						if ($propertyId <= 0) {
							continue;
						}

						$parentVisibleValue = $this->getTemplateDefinitionVisibleValue($parentDefinition);
						$parentDefinition['holonPropertyId'] = 0;
						$parentDefinition['inheritedValue'] = $parentVisibleValue;
						$parentDefinition['value'] = '';
						$parentDefinition['mandatory'] = false;
						$parentDefinition['locked'] = false;
						$parentDefinition['inheritedMandatory'] = !empty($parentDefinition['effectiveMandatory']);
						$parentDefinition['inheritedLocked'] = !empty($parentDefinition['effectiveLocked']);
						$parentDefinition['isInherited'] = true;
						$parentDefinition['isLocal'] = false;
						$parentDefinition['position'] = (int)($parentDefinition['position'] ?? (++$inheritedOrder));
						$definitionsByPropertyId[$propertyId] = $this->finalizeTemplatePropertyDefinition($parentDefinition);
						$inheritedOrder += 1;
					}
				}
			}

			foreach ($this->getLocalTemplateHolonProperties() as $holonProperty) {
				$property = new \dbObject\Property();
				if (!$property->load((int)$holonProperty->get('IDproperty'))) {
					continue;
				}

				$propertyId = (int)$property->getId();
				$isActive = (bool)$holonProperty->get('active');

				if (!$isActive) {
					unset($definitionsByPropertyId[$propertyId]);
					continue;
				}

				$isInherited = isset($definitionsByPropertyId[$propertyId]);
				$definition = $this->buildTemplatePropertyDefinition(
					$property,
					$holonProperty,
					array(
						'isInherited' => $isInherited,
						'isLocal' => true,
					)
				);

				if ($isInherited && isset($definitionsByPropertyId[$propertyId])) {
					$definition['inheritedValue'] = (string)($definitionsByPropertyId[$propertyId]['inheritedValue'] ?? $definitionsByPropertyId[$propertyId]['value'] ?? '');
					$definition['inheritedMandatory'] = !empty($definitionsByPropertyId[$propertyId]['effectiveMandatory']);
					$definition['inheritedLocked'] = !empty($definitionsByPropertyId[$propertyId]['effectiveLocked']);
					$definition['position'] = (int)($holonProperty->get('position') ?: $definitionsByPropertyId[$propertyId]['position'] ?: $property->get('position') ?: 0);
					$definition = $this->finalizeTemplatePropertyDefinition($definition);
				}

				$definitionsByPropertyId[$propertyId] = $definition;
			}

			$definitions = array_values($definitionsByPropertyId);
			usort($definitions, function ($left, $right) {
				$leftPosition = (int)($left['position'] ?? 0);
				$rightPosition = (int)($right['position'] ?? 0);
				if ($leftPosition === $rightPosition) {
					return (int)($left['id'] ?? 0) <=> (int)($right['id'] ?? 0);
				}

				return $leftPosition <=> $rightPosition;
			});

			return $definitions;
		}

		// Prepare proprietes creation
		public function getHolonCreationPropertyDefinitions()
		{
			$definitions = array();

			foreach ($this->getTemplatePropertyDefinitions() as $definition) {
				$effectiveMandatory = !empty($definition['effectiveMandatory']);
				$effectiveLocked = !empty($definition['effectiveLocked']);

				$definitions[] = array(
					'id' => (int)($definition['id'] ?? 0),
					'name' => (string)($definition['name'] ?? ''),
					'shortname' => (string)($definition['shortname'] ?? ''),
					'type' => Property::normalizeType($definition['type'] ?? null),
					'formatId' => (int)($definition['formatId'] ?? 0),
					'formatName' => (string)($definition['formatName'] ?? ''),
					'position' => (int)($definition['position'] ?? 0),
					'listItemType' => (string)($definition['listItemType'] ?? ''),
					'listHolonTypeIds' => \dbObject\Property::parseHolonTypeIds($definition['listHolonTypeIds'] ?? array()),
					'value' => '',
					'inheritedValue' => (string)$this->getTemplateDefinitionVisibleValue($definition),
					'inheritedMandatory' => $effectiveMandatory,
					'inheritedLocked' => $effectiveLocked,
					'effectiveMandatory' => $effectiveMandatory,
					'effectiveLocked' => $effectiveLocked,
					'canEditValue' => !empty($definition['canEditValue']),
				);
			}

			return $definitions;
		}

		// Prepare proprietes edition
		public function getHolonEditorPropertyDefinitions()
		{
			$definitionsByPropertyId = array();
			$templatePropertyIds = array();
			$templateAuthorityIdMap = $this->getTemplateAuthorityInstanceIdMap();

			if ($this->isCrossLink()) {
				// Local additions can outlive a source property or a change of model.
				// A shared definition must never become editable through the link.
				$shared = self::fetchAll('SELECT hp.IDproperty FROM holonproperty hp
					WHERE hp.IDholon = :role AND EXISTS (SELECT 1 FROM holonproperty other
						WHERE other.IDproperty = hp.IDproperty AND other.IDholon <> hp.IDholon)',
					['role' => (int)$this->getId()]);
				if ($shared === false) throw new \RuntimeException('Unable to check cross-link properties');
				$templatePropertyIds = array_fill_keys(array_column($shared, 'IDproperty'), true);
			}

			$templateId = (int)$this->get('IDholon_template');
			if ($templateId > 0) {
				$template = new self();
				if ($template->load($templateId)) {
					foreach ($template->getHolonCreationPropertyDefinitions() as $definition) {
						$propertyId = (int)($definition['id'] ?? 0);
						if ($propertyId > 0) {
							// Le type herite determine le droit de modifier la valeur locale.
							$definition['canEditValue'] = empty($definition['effectiveLocked'])
								&& $this->isAllowed(Property::permissionKey('EDIT', $definition['type']), false);
							$definition['isTemplateProperty'] = true;
							$definition['isDirectProperty'] = false;
							$definition['canEditDefinition'] = false;
							$definition['canDelete'] = false;
							$definitionsByPropertyId[$propertyId] = $definition;
							$templatePropertyIds[$propertyId] = true;
						}
					}
				}
			}

			foreach ($this->getPropertiesValue() as $property) {
				$propertyId = (int)$property->get('IDproperty');
				if ($propertyId <= 0) {
					continue;
				}

				$localValue = $property->get('value');
				$inheritedValue = $property->get('value_parents');

				$definition = isset($definitionsByPropertyId[$propertyId]) ? $definitionsByPropertyId[$propertyId] : array(
					'id' => $propertyId,
					'name' => (string)$property->get('name'),
					'shortname' => (string)$property->get('shortname'),
					'type' => Property::normalizeType($property->get('type')),
					'formatId' => (int)$property->get('IDpropertyformat'),
					'formatName' => (string)$property->get('propertyformat_name'),
					'position' => (int)($property->get('effective_position') ?: 0),
					'listItemType' => (string)$property->get('listitemtype'),
					'listHolonTypeIds' => \dbObject\Property::parseHolonTypeIds($property->get('listholontypeids')),
					'value' => '',
					'inheritedValue' => '',
					'inheritedMandatory' => false,
					'inheritedLocked' => false,
					'effectiveMandatory' => false,
					'effectiveLocked' => false,
					'canEditValue' => false,
					'isTemplateProperty' => false,
					'isDirectProperty' => true,
					'canEditDefinition' => $this->isAllowed(Property::permissionKey('CREATE', $property->get('type')), false),
					'canDelete' => $this->isAllowed(Property::permissionKey('DELETE', $property->get('type')), false),
				);

				$definition['value'] = $localValue !== null ? (string)$localValue : '';
				$definition['inheritedValue'] = $inheritedValue !== null ? (string)$inheritedValue : (string)($definition['inheritedValue'] ?? '');
				if ((string)($definition['listItemType'] ?? '') === \dbObject\Property::LIST_ITEM_AUTHORITY && \dbObject\PropertyFormat::isListFormat((int)($definition['formatId'] ?? 0))) {
					$definition['inheritedValue'] = $this->remapTemplateAuthorityListValue(
						$definition['inheritedValue'],
						(int)$definition['formatId'],
						$templateAuthorityIdMap
					);
				}
				$definition['effectiveMandatory'] = (bool)$property->get('mandatory');
				$definition['effectiveLocked'] = (bool)$property->get('locked');
				$isTemplateProperty = isset($templatePropertyIds[$propertyId]);
				// Meme controle de type pour les valeurs locales et heritees.
				$definition['canEditValue'] = !((bool)$property->get('locked'))
					&& $this->isAllowed(Property::permissionKey('EDIT', $definition['type']), false);
				$definition['isTemplateProperty'] = $isTemplateProperty;
				$definition['isDirectProperty'] = !$isTemplateProperty;
				$definition['canEditDefinition'] = !$isTemplateProperty
					&& $this->isAllowed(Property::permissionKey('CREATE', $property->get('type')), false);
				$definition['canDelete'] = !$isTemplateProperty
					&& $this->isAllowed(Property::permissionKey('DELETE', $property->get('type')), false);
				$definition['position'] = (int)($property->get('effective_position') ?: ($definition['position'] ?? 0));

				$definitionsByPropertyId[$propertyId] = $definition;
			}

			$definitions = array_values($definitionsByPropertyId);
			usort($definitions, function ($left, $right) {
				$leftPosition = (int)($left['position'] ?? 0);
				$rightPosition = (int)($right['position'] ?? 0);
				if ($leftPosition === $rightPosition) {
					return (int)($left['id'] ?? 0) <=> (int)($right['id'] ?? 0);
				}

				return $leftPosition <=> $rightPosition;
			});

			return $definitions;
		}

		public function syncDirectEditorPropertyDefinitions(array $definitions, $organizationRootId, bool $preserveDisabled = false)
		{
			$organizationRootId = (int)$organizationRootId;
			$templatePropertyIds = array();
			$template = $this->getPropertySourceHolon();
			if ($template instanceof self) {
				foreach ($template->getHolonCreationPropertyDefinitions() as $templateDefinition) {
					$templatePropertyId = (int)($templateDefinition['id'] ?? 0);
					if ($templatePropertyId > 0) {
						$templatePropertyIds[$templatePropertyId] = true;
					}
				}
			}

			$resolvedDefinitions = array();
			foreach ($definitions as $definition) {
				if (!is_array($definition)) {
					continue;
				}

				$propertyId = (int)($definition['id'] ?? 0);
				if ($preserveDisabled && (!$this->isPropertyEnabled($propertyId) || !Property::isTypeEnabled($definition['type'] ?? null, $this->getPropertyTypeLexicon()))) continue;
				if ($propertyId > 0 && isset($templatePropertyIds[$propertyId])) {
					continue;
				}

				$propertyName = trim((string)($definition['name'] ?? ''));
				$formatId = (int)($definition['formatId'] ?? 0);
				if ($propertyName === '' || $formatId <= 0) {
					continue;
				}

				$property = new \dbObject\Property();
				if ($propertyId > 0) {
					$existingHolonProperty = new \dbObject\HolonProperty();
					if (!$existingHolonProperty->load(array(
						array('IDholon', $this->getId()),
						array('IDproperty', $propertyId),
					))) {
						continue;
					}
					$property->load($propertyId);
				}
				if ($property->getId() > 0 && (int)$property->get('IDholon_organization') !== $organizationRootId) {
					continue;
				}
				if ($property->getId() <= 0) {
					$property->set('IDholon_organization', $organizationRootId);
				}

				$property->set('name', $propertyName);
				$property->set('type', Property::normalizeType($definition['type'] ?? $property->get('type')));
				$property->set('shortname', trim((string)($definition['shortname'] ?? '')) !== '' ? $definition['shortname'] : ($property->getId() > 0 ? $property->get('shortname') : \dbObject\Property::buildShortnameFromName($propertyName)));
				$property->set('IDpropertyformat', $formatId);
				$listItemType = null;
				$listHolonTypeIds = null;
				if (\dbObject\PropertyFormat::isListFormat($formatId)) {
					$listItemType = \dbObject\Property::normalizeTemplateListItemType($definition['listItemType'] ?? '');
					if ($listItemType === \dbObject\Property::LIST_ITEM_HOLON) {
						$listHolonTypeIds = \dbObject\Property::serializeHolonTypeIds($definition['listHolonTypeIds'] ?? array());
					}
				}
				$property->set('listitemtype', $listItemType);
				$property->set('listholontypeids', $listHolonTypeIds);
				$property->set('position', (int)($definition['position'] ?? count($resolvedDefinitions) + 1));
				$property->set('active', true);
				$property->save();

				if ((int)$property->getId() <= 0) {
					continue;
				}

				$holonProperty = new \dbObject\HolonProperty();
				$holonProperty->load(array(
					array('IDholon', $this->getId()),
					array('IDproperty', $property->getId()),
				));
				$holonProperty->set('IDholon', $this->getId());
				$holonProperty->set('IDproperty', $property->getId());
				$holonProperty->set('position', (int)($definition['position'] ?? count($resolvedDefinitions) + 1));
				$holonProperty->set('mandatory', false);
				$holonProperty->set('locked', false);
				$holonProperty->set('active', true);
				$result = $holonProperty->save();
				if (empty($result['status']) && ($definition['listItemType'] ?? '') === Property::LIST_ITEM_VALUE) {
					throw new \RuntimeException($result['text'] ?? 'Enregistrement des valeurs impossible.');
				}

				$definition['id'] = (int)$property->getId();
				$definition['isTemplateProperty'] = false;
				$definition['isDirectProperty'] = true;
				$resolvedDefinitions[] = $definition;
			}

			return $resolvedDefinitions;
		}

		// Synchronise valeurs locales
		public function syncEditorPropertyValues(array $submittedValuesByPropertyId, array $propertyDefinitions, bool $preserveDisabled = false)
		{
			$definitionsByPropertyId = array();
			foreach ($propertyDefinitions as $definition) {
				$propertyId = (int)($definition['id'] ?? 0);
				if ($propertyId > 0) {
					$definitionsByPropertyId[$propertyId] = $definition;
				}
			}

			$existingByPropertyId = array();
			foreach ($this->getHolonProperties() as $holonProperty) {
				$existingByPropertyId[(int)$holonProperty->get('IDproperty')] = $holonProperty;
			}

			foreach ($definitionsByPropertyId as $propertyId => $definition) {
				if ($preserveDisabled && !$this->isPropertyEnabled((int)$propertyId)) continue;
				if (!empty($definition['effectiveLocked'])) {
					continue;
				}

				$formatId = (int)($definition['formatId'] ?? 0);
				$localValue = $submittedValuesByPropertyId[$propertyId] ?? '';
				$localValue = \dbObject\PropertyFormat::normalizeValueForStorage($formatId, $localValue);
				if (!\dbObject\PropertyFormat::isHtmlFormat($formatId)) {
					$localValue = trim((string)$localValue);
				}
				$holonProperty = isset($existingByPropertyId[$propertyId]) ? $existingByPropertyId[$propertyId] : new \dbObject\HolonProperty();

				if (\dbObject\PropertyFormat::isEmptyValue($formatId, $localValue)) {
					if (!empty($definition['isDirectProperty'])) {
						$holonProperty->set('IDholon', $this->getId());
						$holonProperty->set('IDproperty', $propertyId);
						$holonProperty->set('position', (int)($definition['position'] ?? 0));
						$holonProperty->set('mandatory', false);
						$holonProperty->set('locked', false);
						$holonProperty->set('active', true);
						$holonProperty->set('value', null);
						$holonProperty->save();
						continue;
					}
					if ($holonProperty->getId() > 0) {
						// An inactive definition masks its ancestors. Clearing a local addition must reveal them.
						$holonProperty->set('active', $this->isCrossLink());
						$holonProperty->set('value', null);
						$holonProperty->save();
					}
					continue;
				}

				$holonProperty->set('IDholon', $this->getId());
				$holonProperty->set('IDproperty', $propertyId);
				$holonProperty->set('value', $localValue);
				$holonProperty->set('position', (int)($definition['position'] ?? 0));
				$holonProperty->set('mandatory', false);
				$holonProperty->set('locked', false);
				$holonProperty->set('active', true);
				$result = $holonProperty->save();
				if (empty($result['status']) && ($definition['listItemType'] ?? '') === Property::LIST_ITEM_VALUE) {
					throw new \RuntimeException($result['text'] ?? 'Enregistrement des valeurs impossible.');
				}
			}

			foreach ($existingByPropertyId as $propertyId => $holonProperty) {
				if ($preserveDisabled && !$this->isPropertyEnabled((int)$propertyId)) continue;
				if (isset($definitionsByPropertyId[$propertyId])) {
					continue;
				}

				$holonProperty->set('active', false);
				$holonProperty->set('value', null);
				$holonProperty->save();
			}
		}

		public function toTemplateEditorArray($rootHolonId = 0)
		{
			$children = array();
			$inheritedAdminTemplate = $this->getTemplateHolon();
			$inheritedAdminBounds = $inheritedAdminTemplate
				? $inheritedAdminTemplate->getEffectiveTemplateAdminBounds()
				: array('min' => 0, 'max' => null, 'minLocked' => false, 'maxLocked' => false);
			$effectiveAdminBounds = $this->getEffectiveTemplateAdminBounds();
			foreach ($this->getTemplateChildren() as $child) {
				$children[] = $child->toTemplateEditorArray($rootHolonId);
			}

			return array(
				'id' => (int)$this->getId(),
				'name' => $this->getDisplayName(),
				'typeId' => (int)$this->get('IDtypeholon'),
				'typeLabel' => $this->getTypeLabel(),
				'color' => (string)$this->get('color'),
				'unassignedColor' => (string)$this->get('color_unassigned'),
				'icon' => (string)$this->get('icon'),
				'inheritedIcon' => $this->getInheritedIcon(),
				'effectiveIcon' => $this->getEffectiveIcon(),
				'visible' => (bool)$this->get('visible'),
				'mandatory' => (bool)$this->get('mandatory'),
				'lockedName' => (bool)$this->get('lockedname'),
				'lockedIcon' => (bool)$this->get('lockedicon'),
				'inheritedLockedIcon' => $this->isIconLockedByTemplate(),
				'effectiveLockedIcon' => (bool)$this->get('lockedicon') || $this->isIconLockedByTemplate(),
				'unique' => (bool)$this->get('unique'),
				'link' => (bool)$this->get('link'),
				'adminParent' => (bool)$this->get('adminparent'),
				'adminMin' => $this->get('admin_min') === null ? null : max(0, (int)$this->get('admin_min')),
				'adminMax' => $this->get('admin_max') === null ? null : (int)$this->get('admin_max'),
				'lockedAdminMin' => (bool)$this->get('lockedadminmin'),
				'lockedAdminMax' => (bool)$this->get('lockedadminmax'),
				'inheritedAdminMin' => $inheritedAdminBounds['min'],
				'inheritedAdminMax' => $inheritedAdminBounds['max'],
				'inheritedLockedAdminMin' => !empty($inheritedAdminBounds['minLocked']),
				'inheritedLockedAdminMax' => !empty($inheritedAdminBounds['maxLocked']),
				'effectiveAdminMin' => $effectiveAdminBounds['min'],
				'effectiveAdminMax' => $effectiveAdminBounds['max'],
				'effectiveLockedAdminMin' => !empty($effectiveAdminBounds['minLocked']),
				'effectiveLockedAdminMax' => !empty($effectiveAdminBounds['maxLocked']),
				'adminMinOverride' => (bool)$this->get('adminminoverride'),
				'adminMaxOverride' => (bool)$this->get('adminmaxoverride'),
				'parentId' => (int)$this->get('IDholon_parent'),
				'inheritsFromId' => (int)$this->get('IDholon_template'),
				'rootHolonId' => (int)$rootHolonId,
				'permissionAssignments' => \dbObject\HolonPermission::getAssignmentKeyMapForHolon((int)$this->getId()),
				'properties' => $this->getTemplatePropertyDefinitions(),
				'children' => $children,
			);
		}

		public function toTemplateEditorNodeArray($rootHolonId = 0)
		{
			$inheritedAdminTemplate = $this->getTemplateHolon();
			$inheritedAdminBounds = $inheritedAdminTemplate
				? $inheritedAdminTemplate->getEffectiveTemplateAdminBounds()
				: array('min' => 0, 'max' => null, 'minLocked' => false, 'maxLocked' => false);
			$effectiveAdminBounds = $this->getEffectiveTemplateAdminBounds();

			return array(
				'id' => (int)$this->getId(),
				'name' => $this->getDisplayName(),
				'typeId' => (int)$this->get('IDtypeholon'),
				'typeLabel' => $this->getTypeLabel(),
				'color' => (string)$this->get('color'),
				'unassignedColor' => (string)$this->get('color_unassigned'),
				'icon' => (string)$this->get('icon'),
				'inheritedIcon' => $this->getInheritedIcon(),
				'effectiveIcon' => $this->getEffectiveIcon(),
				'visible' => (bool)$this->get('visible'),
				'mandatory' => (bool)$this->get('mandatory'),
				'lockedName' => (bool)$this->get('lockedname'),
				'lockedIcon' => (bool)$this->get('lockedicon'),
				'inheritedLockedIcon' => $this->isIconLockedByTemplate(),
				'effectiveLockedIcon' => (bool)$this->get('lockedicon') || $this->isIconLockedByTemplate(),
				'unique' => (bool)$this->get('unique'),
				'link' => (bool)$this->get('link'),
				'adminParent' => (bool)$this->get('adminparent'),
				'adminMin' => $this->get('admin_min') === null ? null : max(0, (int)$this->get('admin_min')),
				'adminMax' => $this->get('admin_max') === null ? null : (int)$this->get('admin_max'),
				'lockedAdminMin' => (bool)$this->get('lockedadminmin'),
				'lockedAdminMax' => (bool)$this->get('lockedadminmax'),
				'inheritedAdminMin' => $inheritedAdminBounds['min'],
				'inheritedAdminMax' => $inheritedAdminBounds['max'],
				'inheritedLockedAdminMin' => !empty($inheritedAdminBounds['minLocked']),
				'inheritedLockedAdminMax' => !empty($inheritedAdminBounds['maxLocked']),
				'effectiveAdminMin' => $effectiveAdminBounds['min'],
				'effectiveAdminMax' => $effectiveAdminBounds['max'],
				'effectiveLockedAdminMin' => !empty($effectiveAdminBounds['minLocked']),
				'effectiveLockedAdminMax' => !empty($effectiveAdminBounds['maxLocked']),
				'adminMinOverride' => (bool)$this->get('adminminoverride'),
				'adminMaxOverride' => (bool)$this->get('adminmaxoverride'),
				'parentId' => (int)$this->get('IDholon_parent'),
				'inheritsFromId' => (int)$this->get('IDholon_template'),
				'rootHolonId' => (int)$rootHolonId,
				'permissionAssignments' => \dbObject\HolonPermission::getAssignmentKeyMapForHolon((int)$this->getId()),
				'properties' => $this->getTemplatePropertyDefinitions(),
				'children' => array(),
			);
		}

		public function syncTemplateProperties(array $definitions, $organizationRootId, bool $preserveDisabled = false)
		{
			$organizationRootId = (int)$organizationRootId;
			$retainedHolonPropertyIds = array();
			$submittedPropertyIds = array();
			$inheritedDefinitionsById = array();

			$parentTemplateId = (int)$this->get('IDholon_template');
			if ($parentTemplateId > 0) {
				$parentTemplate = new self();
				if ($parentTemplate->load($parentTemplateId)) {
					foreach ($parentTemplate->getTemplatePropertyDefinitions() as $parentDefinition) {
						$parentPropertyId = (int)($parentDefinition['id'] ?? 0);
						if ($parentPropertyId > 0) {
							$inheritedDefinitionsById[$parentPropertyId] = $parentDefinition;
						}
					}
				}
			}

			foreach (array_values($definitions) as $index => $definition) {
				$propertyName = trim((string)($definition['name'] ?? ''));
				$propertyFormatId = (int)($definition['formatId'] ?? 0);
				if ($propertyName === '' || $propertyFormatId <= 0) {
					continue;
				}

				$propertyId = (int)($definition['id'] ?? 0);
				if ($preserveDisabled && (!$this->isPropertyEnabled($propertyId) || !Property::isTypeEnabled($definition['type'] ?? null, $this->getPropertyTypeLexicon()))) continue;
				$isInheritedDefinition = $propertyId > 0 && isset($inheritedDefinitionsById[$propertyId]);
				$submittedPropertyIds[$propertyId] = true;

				if ($isInheritedDefinition) {
					$inheritedDefinition = $inheritedDefinitionsById[$propertyId];
					$holonProperty = new \dbObject\HolonProperty();

					if ($holonProperty->getId() <= 0) {
						$holonProperty->load([
							['IDholon', $this->getId()],
							['IDproperty', $propertyId],
						]);
					}

					$definitionValue = \dbObject\PropertyFormat::normalizeValueForStorage(
						$propertyFormatId,
						array_key_exists('value', $definition) ? $definition['value'] : ''
					);
					$inheritedValue = \dbObject\PropertyFormat::normalizeValueForStorage(
						$propertyFormatId,
						(string)($inheritedDefinition['value'] ?? '')
					);
					$inheritedLocked = !empty($inheritedDefinition['effectiveLocked']);
					$localMandatory = !empty($definition['mandatory']);
					$localLocked = !empty($definition['locked']);
					$canEditValue = !$inheritedLocked;

					if (!$canEditValue) {
						$definitionValue = $inheritedValue;
					}

					if (!\dbObject\PropertyFormat::isHtmlFormat($propertyFormatId)) {
						$definitionValue = trim((string)$definitionValue);
						$inheritedValue = trim((string)$inheritedValue);
					}

					$normalizedValue = \dbObject\PropertyFormat::isEmptyValue($propertyFormatId, $definitionValue)
						? null
						: $definitionValue;
					$hasLocalOverride = $canEditValue && $normalizedValue !== null;

					$holonProperty->set('IDholon', $this->getId());
					$holonProperty->set('IDproperty', $propertyId);
					$holonProperty->set('value', $hasLocalOverride ? $normalizedValue : null);
					$holonProperty->set('position', $index + 1);
					$holonProperty->set('mandatory', $localMandatory);
					$holonProperty->set('locked', $localLocked);
					$holonProperty->set('active', true);
					$result = $holonProperty->save();
					if (empty($result['status']) && ($definition['listItemType'] ?? '') === Property::LIST_ITEM_VALUE) {
						throw new \RuntimeException($result['text'] ?? 'Enregistrement des valeurs impossible.');
					}

					if ($holonProperty->getId() > 0) {
						$retainedHolonPropertyIds[$holonProperty->getId()] = true;
					}

					continue;
				}

				$property = new \dbObject\Property();
				if ($propertyId > 0) {
					$property->load($propertyId);
				}

				if ($property->getId() > 0 && (int)$property->get('IDholon_organization') !== $organizationRootId) {
					$property = new \dbObject\Property();
				}

				if ($property->getId() <= 0) {
					$property->set('IDholon_organization', $organizationRootId);
				}

				$property->set('name', $propertyName);
				$property->set('type', Property::normalizeType($definition['type'] ?? $property->get('type')));
				$property->set('shortname', trim((string)($definition['shortname'] ?? '')) !== '' ? $definition['shortname'] : ($property->getId() > 0 ? $property->get('shortname') : \dbObject\Property::buildShortnameFromName($propertyName)));
				$property->set('IDpropertyformat', $propertyFormatId);
				$listItemType = null;
				$listHolonTypeIds = null;
				if (\dbObject\PropertyFormat::isListFormat($propertyFormatId)) {
					$listItemType = \dbObject\Property::normalizeTemplateListItemType($definition['listItemType'] ?? '');
					if ($listItemType === \dbObject\Property::LIST_ITEM_HOLON) {
						$listHolonTypeIds = \dbObject\Property::serializeHolonTypeIds($definition['listHolonTypeIds'] ?? array());
					}
				}
				$property->set('listitemtype', $listItemType);
				$property->set('listholontypeids', $listHolonTypeIds);
				$property->set('position', $index + 1);
				$property->set('active', true);
				$property->save();

				$holonProperty = new \dbObject\HolonProperty();

				if ($holonProperty->getId() <= 0 && $property->getId() > 0) {
					$holonProperty->load([
						['IDholon', $this->getId()],
						['IDproperty', $property->getId()],
					]);
				}

				$definitionValue = \dbObject\PropertyFormat::normalizeValueForStorage(
					$propertyFormatId,
					array_key_exists('value', $definition) ? $definition['value'] : ''
				);
				if (!\dbObject\PropertyFormat::isHtmlFormat($propertyFormatId)) {
					$definitionValue = trim((string)$definitionValue);
				}

				$normalizedValue = \dbObject\PropertyFormat::isEmptyValue($propertyFormatId, $definitionValue)
					? null
					: $definitionValue;
				$localMandatory = !empty($definition['mandatory']);
				$localLocked = !empty($definition['locked']);
				$holonProperty->set('IDholon', $this->getId());
				$holonProperty->set('IDproperty', $property->getId());
				$holonProperty->set('value', $normalizedValue);
				$holonProperty->set('position', $index + 1);
				$holonProperty->set('mandatory', $localMandatory);
				$holonProperty->set('locked', $localLocked);
				$holonProperty->set('active', true);
				$result = $holonProperty->save();
				if (empty($result['status']) && ($definition['listItemType'] ?? '') === Property::LIST_ITEM_VALUE) {
					throw new \RuntimeException($result['text'] ?? 'Enregistrement des valeurs impossible.');
				}

				if ($holonProperty->getId() > 0) {
					$retainedHolonPropertyIds[$holonProperty->getId()] = true;
				}
			}

			foreach ($inheritedDefinitionsById as $propertyId => $inheritedDefinition) {
				if ($preserveDisabled && !$this->isPropertyEnabled((int)$propertyId)) continue;
				if (isset($submittedPropertyIds[$propertyId])) {
					continue;
				}

				if (!empty($inheritedDefinition['effectiveMandatory'])) {
					continue;
				}

				$suppression = new \dbObject\HolonProperty();
				$suppression->load([
					['IDholon', $this->getId()],
					['IDproperty', $propertyId],
				]);
				$suppression->set('IDholon', $this->getId());
				$suppression->set('IDproperty', $propertyId);
				$suppression->set('value', null);
				$suppression->set('position', (int)($inheritedDefinition['position'] ?? 0));
				$suppression->set('mandatory', false);
				$suppression->set('locked', false);
				$suppression->set('active', false);
				$suppression->save();
			}

			$existingHolonProperties = new \dbObject\ArrayHolonProperty();
			$existingHolonProperties->load([
				"where" => [
					["field" => "IDholon", "value" => $this->getId()],
				],
			]);

			foreach ($existingHolonProperties as $existingHolonProperty) {
				if (isset($retainedHolonPropertyIds[$existingHolonProperty->getId()])) {
					continue;
				}

				$propertyId = (int)$existingHolonProperty->get('IDproperty');
				if ($preserveDisabled && !$this->isPropertyEnabled($propertyId)) continue;
				if (isset($inheritedDefinitionsById[$propertyId]) && !isset($submittedPropertyIds[$propertyId])) {
					continue;
				}

				$existingHolonProperty->set('active', false);
				$existingHolonProperty->save();
			}
		}

		// Physical children. Use getChildrenThroughGroups() for semantic scopes.
		public function getChildren($includeHidden = false) {
			$parentId = (int)$this->getId();
			$includeHidden = (bool)$includeHidden;
			// A separate collection protects the cached membership from callers
			// adding/removing entries. Objects follow the existing preload lifecycle.
			return clone self::memoizeRead([__FUNCTION__, $parentId, $includeHidden], static function () use ($parentId, $includeHidden) {
				$children = new \dbObject\ArrayHolon();
				$where = [
					['field' => 'active', 'value' => 1],
					['field' => 'IDholon_parent', 'value' => $parentId],
				];
				if (!$includeHidden) $where[] = ['field' => 'visible', 'value' => 1];
				$children->loadHydrated(['where' => $where]);
				return $children;
			});
		}

		// Charge enfants suppression
		protected function getDeletionChildren()
		{
			$children = new \dbObject\ArrayHolon();
			$children->load([
				'includeArchived' => true,
				"where" => [
					["field" => "IDholon_parent", "value" => $this->get("id")],
				],
				"orderBy" => [
					["field" => "id", "dir" => "ASC"],
				],
			]);

			return $children;
		}

		/** Only archive roots with a live parent can be restored independently. */
		/** SQL predicate shared by normal catalogs and the archive search. */
		public static function archivedContextSql(string $holonColumn): string
		{
			if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*\.[a-zA-Z_][a-zA-Z0-9_]*$/D', $holonColumn)) {
				throw new \InvalidArgumentException('Invalid holon column');
			}
			return 'EXISTS (SELECT 1 FROM holon archive_context WHERE archive_context.id = ' . $holonColumn . ' AND archive_context.archived_at IS NOT NULL)';
		}

		public function canViewArchive(): bool
		{
			$archive = $this->getParametersArray()['holon_archive'] ?? [];
			$parent = $this->getParentHolon();
			return !(bool)$this->get('active') && $this->get('archived_at') instanceof \DateTimeInterface
				&& in_array((int)$this->get('IDtypeholon'), [1, 2], true) && (bool)$this->get('visible')
				&& (int)($archive['root_id'] ?? 0) === (int)$this->getId() && !empty($archive['batch'])
				&& $parent && (bool)$parent->get('active') && $parent->canViewDetail()
				&& \commonUserHasOrganizationMembership((int)\commonGetCurrentUserId(), $this->resolveOrganizationId());
		}

		public function canManageArchive(bool $restore = false): bool
		{
			$parent = $this->getParentHolon();
			if (!in_array((int)$this->get('IDtypeholon'), [1, 2], true)
				|| !$this->get('visible') || trim((string)$this->get('templatename')) !== ''
				|| !$parent || !(bool)$parent->get('active') || !$parent->canViewDetail()) return false;
			if (!$restore) return (bool)$this->get('active') && $this->canDelete() && $this->isAllowed('CAN_DELETE_HOLON', false);
			// Resolve the original location as a prospective child: archived IDs are
			// deliberately absent from active direct-child/descendant permission sets.
			if (!HolonPermission::userHasPermissionForHolonContext((int)\commonGetCurrentUserId(),
				$this->resolveOrganizationId(), 'CAN_DELETE_HOLON', (int)$parent->getId(), true)) return false;
			return $this->canViewArchive();
		}

		/** Physical descendants, including hidden templates and older archives. */
		public function getArchiveSubtree(): array
		{
			$nodes = [$this];
			$seen = [(int)$this->getId() => true];
			for ($i = 0; $i < count($nodes); $i++) {
				foreach ($nodes[$i]->getDeletionChildren() as $child) {
					$id = (int)$child->getId();
					if (isset($seen[$id])) throw new \RuntimeException('Invalid holon tree');
					$seen[$id] = true;
					$nodes[] = $child;
				}
			}
			return $nodes;
		}

		/** A link removed with its source does not block the operation. */
		public static function externalCrossLinkCircle(array $rows, array $nodes, bool $includeArchived): ?string
		{
			$byId = array_column($rows, null, 'id');
			$branch = [];
			foreach ($nodes as $node) $branch[(int)$node->getId()] = true;
			foreach ($rows as $row) {
				$sourceId = (int)$row['IDholon_template'];
				if (!isset($branch[$sourceId]) || isset($branch[(int)$row['id']])) continue;
				if (empty($row['active']) && (!$includeArchived || empty($row['archived_at']))) continue;
				if (self::isCrossLinkRow($row, $byId[$sourceId] ?? [])) {
					return (string)($byId[(int)$row['IDholon_parent']]['name'] ?? $row['name']);
				}
			}
			return null;
		}

		/** Archive the branch after applying the explicitly selected authority disposition. */
		public function changeArchiveState(int $organizationId, bool $restore = false, string $authorityChoice = ''): array
		{
			$pdo = self::getPdo();
			$ownsTransaction = !$pdo->inTransaction();
			$savepoint = 'holon_archive_' . bin2hex(random_bytes(6));
			try {
				if ($ownsTransaction) $pdo->beginTransaction();
				else $pdo->exec('SAVEPOINT ' . $savepoint);
				// Serialize lifecycle operations and lock descendants before taking the snapshot.
				$organization = new Organization();
				if (!$organization->load($organizationId) || !($root = $organization->getEnabledStructuralRootHolon())) {
					throw new \DomainException('unavailable');
				}
				$rows = self::fetchAll('SELECT * FROM holon WHERE id = :root OR IDholon_org = :organization_root ORDER BY id FOR UPDATE',
					['root' => (int)$root->getId(), 'organization_root' => (int)$root->getId()]);
				if ($rows === false) throw new \RuntimeException('Unable to lock holons');
				$byId = [];
				$children = [];
				foreach ($rows as $row) {
					$loaded = new self(); $loaded->hydrateFromDatabaseRow($row, true);
					$byId[(int)$row['id']] = $loaded;
					$children[(int)($row['IDholon_parent'] ?? 0)][] = $loaded;
				}
				if (!isset($byId[(int)$this->getId()]) || !$this->load((int)$this->getId()) || $this->resolveOrganizationId() !== $organizationId
					|| !$this->isDescendantOf($root, false) || !$this->canManageArchive($restore)) {
					throw new \DomainException('forbidden');
				}
				$nodes = [$this];
				$visited = [(int)$this->getId() => true];
				for ($i = 0; $i < count($nodes); $i++) {
					foreach ($children[(int)$nodes[$i]->getId()] ?? [] as $child) {
						if (isset($visited[(int)$child->getId()])) throw new \RuntimeException('Invalid holon tree');
						$visited[(int)$child->getId()] = true;
						$nodes[] = $child;
					}
				}
				$ids = array_fill_keys(array_map(static fn(self $node): int => (int)$node->getId(), $nodes), true);
				if (!$restore) {
					$blockingCircle = self::externalCrossLinkCircle($rows, $nodes, false);
					if ($blockingCircle !== null) throw new \DomainException('cross_link_in_use');
					foreach ($rows as $row) {
						if (!empty($row['active']) && !isset($ids[(int)$row['id']]) && isset($ids[(int)($row['IDholon_template'] ?? 0)])) {
							throw new \DomainException('template_in_use');
						}
					}
				}
				$authorityResult = $restore ? [] : Authority::applyHolonRemovalChoice($nodes, $authorityChoice, true);
				$batch = $restore ? $this->getParametersArray()['holon_archive']['batch'] : bin2hex(random_bytes(16));
				$now = new \DateTimeImmutable();
				$count = 0;
				foreach ($nodes as $node) {
					$parameters = $node->getParametersArray();
					if ($restore) {
						if (($parameters['holon_archive']['batch'] ?? '') !== $batch) continue;
						unset($parameters['holon_archive']);
					} else {
						// A previously inactive or independently archived child stays that way on restore.
						if (!(bool)$node->get('active')) continue;
						$parameters['holon_archive'] = ['root_id' => (int)$this->getId(), 'batch' => $batch];
					}
					$node->set('active', $restore);
					$node->set('archived_at', $restore ? null : $now);
					$node->set('datemodification', $now);
					$node->setParametersArray($parameters);
					if (empty($node->save()['status'])) throw new \RuntimeException('Unable to save holon archive');
					$count++;
				}
				if ($restore) {
					foreach ($nodes as $node) {
						if ($node->get('active') && $node->get('visible') && !$organization->isHolonTemplateAvailableForRestore($node)) {
							throw new \DomainException('template_conflict');
						}
					}
				}
				$parent = $this->getParentHolon();
				$result = History::createEntry($organizationId, (int)\commonGetCurrentUserId(), $restore ? 'holon_restored' : 'holon_archived',
					($restore ? 'Restauration de ' : 'Archivage de ') . History::buildReferenceToken('holon', (int)$this->getId(), $this->getDisplayName()),
					['IDholon' => (int)$this->getId(), 'parentId' => (int)$parent->getId(), 'count' => $count, 'authorities' => $authorityResult], 'holon', (int)$this->getId());
				if (empty($result['status'])) throw new \RuntimeException('Unable to record holon archive history');
				if ($ownsTransaction) $pdo->commit();
				else $pdo->exec('RELEASE SAVEPOINT ' . $savepoint);
				if (function_exists('commonClearCurrentUserPermissionCache')) \commonClearCurrentUserPermissionCache();
				return ['status' => true, 'count' => $count, 'targetId' => $restore ? (int)$this->getId() : (int)$parent->getId()];
			} catch (\Throwable $exception) {
				if ($pdo->inTransaction()) {
					if ($ownsTransaction) $pdo->rollBack();
					else { $pdo->exec('ROLLBACK TO SAVEPOINT ' . $savepoint); $pdo->exec('RELEASE SAVEPOINT ' . $savepoint); }
				}
				self::$preload = [];
				if ((int)$this->getId() > 0) $this->load((int)$this->getId(), true);
				if (!($exception instanceof \DomainException)) error_log('Holon archive failed: ' . $exception->getMessage());
				if (isset($blockingCircle)) return ['status' => false, 'reason' => 'cross_link_in_use', 'circle' => $blockingCircle];
				return ['status' => false, 'reason' => $exception instanceof \DomainException ? $exception->getMessage() : 'failed'];
			}
		}

		// Compte enfants visibles
		public function countVisibleDescendants()
		{
			$count = 0;

			foreach ($this->getChildren() as $child) {
				$count += 1;
				$count += $child->countVisibleDescendants();
			}

			return $count;
		}

		public function getVisibleDescendantIds($includeSelf = true)
		{
			$ids = array();

			if ($includeSelf) {
				$ids[] = (int)$this->getId();
			}

			foreach ($this->getChildren() as $child) {
				$ids = array_merge($ids, $child->getVisibleDescendantIds(true));
			}

			return array_values(array_unique(array_map('intval', $ids)));
		}

		/** Include archived nodes and indirect inheritance, with each affected holon counted once. */
		public function getTemplateDeletionImpact(): array
		{
			$rows = self::fetchAll('WITH RECURSIVE deleted_nodes (id) AS (
				SELECT id FROM holon WHERE id = :template_id
				UNION DISTINCT
				SELECT h.id FROM holon h JOIN deleted_nodes d ON h.IDholon_parent = d.id
			), affected_nodes (id) AS (
				SELECT id FROM deleted_nodes
				UNION DISTINCT
				SELECT h.id FROM holon h JOIN affected_nodes a ON h.IDholon_template = a.id
			)
			SELECT h.id, h.IDholon_parent, h.IDholon_template, (d.id IS NOT NULL) AS deleted
			FROM affected_nodes a JOIN holon h ON h.id = a.id
			LEFT JOIN deleted_nodes d ON d.id = h.id ORDER BY h.id',
				['template_id' => (int)$this->getId()]);
			if (!is_array($rows) || !$rows) {
				throw new \RuntimeException('Unable to compute template deletion impact');
			}
			$deletedCount = count(array_filter($rows, static fn(array $row): bool => (bool)$row['deleted']));
			return [
				'count' => count($rows) - $deletedCount,
				'deletedCount' => $deletedCount,
				'signature' => hash('sha256', json_encode($rows, JSON_THROW_ON_ERROR)),
			];
		}

		// Supprime holon r?cursif
		public function delete()
		{
			foreach ($this->getDeletionChildren() as $child) {
				if (!$child->delete()) {
					return false;
				}
			}

			$parentHolon = $this->getParentHolonThroughGroups();
			if ($parentHolon instanceof self) {
				$authorityTransfer = Authority::reassignForHolonDeletion($this, $parentHolon);
				if (empty($authorityTransfer['status'])) {
					return false;
				}
			}

			foreach ($this->getHolonProperties() as $property) {
				if (!$property->delete()) {
					return false;
				}
			}

			return parent::delete();
		}

		/** Legacy Circle writes are limited to private structures owned by the actor. */
		public static function validateLegacyCircleInput(array $data, int $userId): bool
		{
			if ($userId <= 0 || (string)($data['type'] ?? '') !== '4') return false;
			$rootId = (int)($data['IDdb'] ?? 0);
			$owned = static function (int $id) use ($userId): ?self {
				$object = new self();
				return $id > 0 && $object->load($id, true) && (int)$object->get('IDuser') === $userId
					&& $object->resolveOrganizationId() === 0 ? $object : null;
			};
			if ($rootId > 0) {
				$root = $owned($rootId);
				if (!$root || (int)$root->get('IDtypeholon') !== 4) return false;
			}
			$queue = [];
			$seen = [];
			$count = 0;
			$propertyAllowed = static function ($id, $value) use ($owned, &$queue): bool {
				if (!ctype_digit((string)$id)) return false;
				$property = new Property();
				if (!$property->load((int)$id, true) || !$owned((int)$property->get('IDholon_organization'))) return false;
				if ((int)$property->get('IDpropertyformat') === PropertyFormat::FORMAT_LIST
					&& Property::normalizeListItemType($property->get('listitemtype')) === Property::LIST_ITEM_HOLON) {
					$items = is_string($value) ? json_decode($value, true) : $value;
					if ($items !== null && !is_array($items)) return false;
					foreach ($items ?? [] as $item) $queue[] = (int)(is_array($item) ? ($item['id'] ?? 0) : $item);
				}
				return true;
			};
			$visit = function ($node, int $depth, bool $isRoot = false) use (&$visit, &$count, &$queue, $rootId, $owned, $propertyAllowed): bool {
				if (!is_array($node) || ++$count > 1000 || $depth > 40 || !is_string($node['name'] ?? null)
					|| !is_array($node['children'] ?? []) || !is_array($node['data'] ?? [])) return false;
				if (isset($node['IDdb'])) {
					if (!ctype_digit((string)$node['IDdb'])) return false;
					$existing = $owned((int)$node['IDdb']);
					if (!$existing || (!$isRoot && ($existing->getId() === $rootId || (int)$existing->get('IDholon_org') !== $rootId))) return false;
				}
				foreach (['ID', 't'] as $key) {
					if (isset($node[$key]) && is_numeric($node[$key])) $queue[] = (int)$node[$key];
				}
				foreach ($node['data'] ?? [] as $key => $value) {
					if (!is_string($key) || !str_starts_with($key, 'd') || !$propertyAllowed(substr($key, 1), $value)) return false;
				}
				foreach ($node['children'] ?? [] as $child) if (!$visit($child, $depth + 1)) return false;
				return true;
			};
			if (!$visit($data, 0, true)) return false;
			while ($queue) {
				$id = array_pop($queue);
				if ($id <= 0 || isset($seen[$id])) continue;
				if (count($seen) >= 1000 || !($source = $owned($id))) return false;
				$seen[$id] = true;
				foreach (['IDholon_template', 'IDholon_parent'] as $key) $queue[] = (int)$source->get($key);
				foreach ($source->getHolonProperties() as $propertyValue) {
					if (!$propertyAllowed($propertyValue->get('IDproperty'), $propertyValue->get('value'))) return false;
				}
			}
			return true;
		}

		public function disableAllProperty() {
			$query="update holonproperty set active=0 where IDholon=0".$this->get("id");
			$this->executeSQL($query);
		}

		// Desactive tous les enfants
		public function disableAllChildren() {
			foreach ($this->getAllChildren() as $children) {
				$children->set("active",false);
				$children->save();
			}					

		}

	}

?>

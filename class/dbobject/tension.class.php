<?php

namespace dbObject;

class Tension extends DbObject
{
    public const TYPE_GENERAL = 'general';
    public const TYPE_PERSONAL = 'personal';
    public const TYPE_INTERPERSONAL = 'interpersonal';
    private const TYPES = [self::TYPE_GENERAL, 'non_conformity', 'dysfunction', 'improvement', self::TYPE_INTERPERSONAL, 'structure', self::TYPE_PERSONAL];
    private const VISIBILITY_TYPES = [ObjectVisibility::TYPE_SELF, ObjectVisibility::TYPE_ROLE, ObjectVisibility::TYPE_CIRCLE, ObjectVisibility::TYPE_ORGANIZATION];
    public const FOLLOW_UP_LENGTH = 4000;
    private const FOLLOW_UP_LABELS = [
        'expected' => 'Attendu ou objectif',
        'impact' => 'Impact ou bénéfice attendu',
        'immediate_measure' => 'Mesure immédiate',
        'causes' => 'Causes et faits observés',
        'personal_need' => 'Besoin exprimé',
        'governance_context' => 'Rôles, règles ou structure concernés',
        'next_step' => 'Action ou prochaine étape',
        'verification' => 'Critère et date de vérification',
        'outcome' => 'Résultat observé et suite',
    ];

        protected static function uiMessageSourceLang(): array
        {
            $sourceLang = [
                'vous_ne_pouvez_pas_creer_de_tension_dans_ce_contexte' => ['text' => 'Vous ne pouvez pas créer de tension dans ce contexte.', 'context' => 'Validation or action feedback for tension.'],
                'le_titre_est_obligatoire' => ['text' => 'Le titre est obligatoire.', 'context' => 'Validation or action feedback for tension.'],
                'le_titre_doit_contenir_au_maximum_3_mots' => ['text' => 'Le titre doit contenir au maximum 3 mots.', 'context' => 'Validation or action feedback for tension.'],
                'la_description_est_obligatoire' => ['text' => 'La description est obligatoire.', 'context' => 'Validation or action feedback for tension.'],
                'une_tension_doit_etre_rattachee_a_une_organisation' => ['text' => 'Une tension doit être rattachée à une organisation.', 'context' => 'Validation or action feedback for tension.'],
                'une_tension_doit_avoir_un_auteur' => ['text' => 'Une tension doit avoir un auteur.', 'context' => 'Validation or action feedback for tension.'],
                'type.general' => ['text' => 'Non classée', 'context' => 'Tension without a classification.'],
                'type.non_conformity' => ['text' => 'Non-conformité', 'context' => 'Tension about a deviation from an explicit requirement.'],
                'type.dysfunction' => ['text' => 'Dysfonctionnement ou gaspillage', 'context' => 'Tension about operational difficulty or waste.'],
                'type.improvement' => ['text' => 'Opportunité d’amélioration', 'context' => 'Tension about a possible improvement.'],
                'type.interpersonal' => ['text' => 'Interpersonnelle', 'context' => 'Tension about a relationship between people.'],
                'type.structure' => ['text' => 'Structure et gouvernance', 'context' => 'Tension about roles, rules or shared governance structure.'],
                'type.personal' => ['text' => 'Personnelle', 'context' => 'Tension about a personal need.'],
                'visibility.self' => ['text' => 'Personnelle', 'context' => 'Tension visibility restricted to its author.'],
                'visibility.role_target' => ['text' => 'Choisissez le rôle concerné pour utiliser la visibilité « Rôle ».', 'context' => 'A role visibility needs a role attachment.'],
                'visibility.circle_target' => ['text' => 'Choisissez un cercle ou un rôle rattaché à un cercle.', 'context' => 'A circle visibility needs a circle or a role within one.'],
                'invalid_input' => ['text' => 'Les données de la tension sont invalides.', 'context' => 'Invalid type, visibility or form values.'],
                'title_length' => ['text' => 'Le titre est trop long.', 'context' => 'Tension title exceeds its storage length.'],
                'follow_up_length' => ['text' => 'Chaque champ de suivi peut contenir au maximum {limit} caractères.', 'context' => 'Tension follow-up field length limit.'],
                'invalid_date' => ['text' => 'Pour « {field} », indiquez une date au format AAAA-MM-JJ ou saisissez n/a.', 'context' => 'Invalid date in a configurable tension follow-up field.'],
                'complete_follow_up' => ['text' => 'Renseignez tous les champs de suivi avant de marquer la tension comme traitée. Saisissez n/a pour les champs sans objet.', 'context' => 'A tension cannot be marked handled with incomplete follow-up fields.'],
            ];
            foreach (self::FOLLOW_UP_LABELS as $field => $label) {
                $sourceLang['field.' . $field] = ['text' => $label, 'context' => 'Label for an optional tension follow-up field.'];
            }
            return $sourceLang;
        }

    public static function tableName()
    {
        return 'tension';
    }

    public static function rules()
    {
        return [
            [['IDorganization', 'IDuser', 'title', 'description'], 'required'],
            [['id', 'revision'], 'integer'],
            [['IDorganization', 'IDholon', 'IDuser'], 'fk'],
            [['title', 'tension_type', 'visibility_type'], 'string'],
            [['description', 'follow_up', ...array_keys(self::FOLLOW_UP_LABELS)], 'text'],
            [['active'], 'boolean'],
            [['datecreation', 'datemodification', 'handled_at'], 'datetime'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDorganization' => 'Organisation',
            'IDholon' => 'Holon',
            'IDuser' => 'Auteur',
            'title' => 'Titre',
            'description' => 'Description',
            'tension_type' => 'Type de tension',
            'visibility_type' => 'Visibilité',
            'revision' => 'Révision',
            'follow_up' => 'Réponses aux champs personnalisés',
            'handled_at' => 'Date de traitement',
            'datecreation' => 'Création',
            'datemodification' => 'Modification',
            'active' => 'Active',
        ] + self::FOLLOW_UP_LABELS;
    }

    public static function attributeDescriptions()
    {
        return [
            'IDholon' => 'Holon de contexte dans lequel la tension est exprimée.',
            'title' => 'Titre court de trois mots maximum.',
            'description' => 'Description libre en texte simple.',
        ];
    }

    public static function attributeLength()
    {
        return ['title' => 80, 'tension_type' => 30, 'visibility_type' => 30]
            + array_fill_keys(array_keys(self::FOLLOW_UP_LABELS), self::FOLLOW_UP_LENGTH);
    }

    public static function typeOptions(): array
    {
        $options = [];
        foreach (self::TYPES as $type) {
            $options[$type] = self::uiMessage('type.' . $type);
        }
        return $options;
    }

    public static function visibilityOptions(): array
    {
        return [ObjectVisibility::TYPE_SELF => self::uiMessage('visibility.self')]
            + array_intersect_key(ObjectVisibility::getVisibilityTypeOptions(), array_fill_keys(self::VISIBILITY_TYPES, true));
    }

    public static function defaultVisibility(string $type): string
    {
        return match ($type) {
            self::TYPE_PERSONAL, self::TYPE_INTERPERSONAL => ObjectVisibility::TYPE_SELF,
            default => ObjectVisibility::TYPE_ORGANIZATION,
        };
    }

    public static function followUpFieldsByType(): array
    {
        $resolution = ['expected', 'impact', 'immediate_measure', 'causes', 'next_step', 'verification', 'outcome'];
        return [
            self::TYPE_GENERAL => ['next_step', 'outcome'],
            'non_conformity' => $resolution,
            'dysfunction' => $resolution,
            'improvement' => ['expected', 'impact', 'next_step', 'verification', 'outcome'],
            self::TYPE_INTERPERSONAL => ['personal_need', 'impact', 'next_step', 'outcome'],
            'structure' => ['governance_context', 'expected', 'impact', 'next_step', 'outcome'],
            self::TYPE_PERSONAL => ['personal_need', 'next_step', 'outcome'],
        ];
    }

    public static function followUpLabels(): array
    {
        $labels = [];
        foreach (array_keys(self::FOLLOW_UP_LABELS) as $field) {
            $labels[$field] = self::uiMessage('field.' . $field);
        }
        return $labels;
    }

    public function getFollowUp(): array
    {
        $values = [];
        foreach (array_keys(self::FOLLOW_UP_LABELS) as $field) {
            $value = (string)$this->get($field);
            if ($value !== '') {
                $values[$field] = $value;
            }
        }
        $custom = json_decode((string)$this->get('follow_up'), true);
        return $values + (is_array($custom) ? array_filter($custom, 'is_string') : []);
    }

    public function isHandled(): bool
    {
        return $this->get('handled_at') instanceof \DateTimeInterface;
    }

    public static function getOrder()
    {
        return 'datecreation DESC, id DESC';
    }

    public static function handleUserDeparture($organizationId, $userId, $ghostUserId)
    {
        return self::execute("UPDATE tension SET IDuser = :ghost_user_id WHERE IDorganization = :organization_id AND IDuser = :user_id", array('ghost_user_id' => (int)$ghostUserId, 'organization_id' => (int)$organizationId, 'user_id' => (int)$userId));
    }

    public static function countTitleWords($title)
    {
        $title = trim((string)$title);
        if ($title === '') {
            return 0;
        }

        $parts = preg_split('/\s+/u', $title);
        if (!is_array($parts)) {
            return 0;
        }

        $parts = array_values(array_filter($parts, static function ($part) {
            return trim((string)$part) !== '';
        }));

        return count($parts);
    }

    protected static function normalizePlainText($value)
    {
        $value = strip_tags((string)$value);
        $value = str_replace(["\r\n", "\r"], "\n", $value);

        return preg_replace('/\A[\p{Z}\s]+|[\p{Z}\s]+\z/u', '', $value) ?? trim($value);
    }

    protected function resolveOrganizationIdFromHolon()
    {
        $holonId = (int)$this->get('IDholon');
        if ($holonId <= 0) {
            return 0;
        }

        $holon = new Holon();
        if (!$holon->load($holonId)) {
            return 0;
        }

        return $holon->resolveOrganizationId();
    }

    public static function canCreateInOrganizationContext(int $organizationId, ?int $requestedHolonId, int $userId): bool
    {
        $organizationId = (int)$organizationId;
        $requestedHolonId = $requestedHolonId !== null ? (int)$requestedHolonId : 0;
        $userId = (int)$userId;

        if ($organizationId <= 0 || $userId <= 0
            || !function_exists('commonUserHasOrganizationAccess')
            || !\commonUserHasOrganizationAccess($userId, $organizationId)) {
            return false;
        }

        $organization = new Organization();
        if (!$organization->load($organizationId)) {
            return false;
        }
        $rootHolon = $organization->getEnabledStructuralRootHolon();
        if (!$rootHolon instanceof Holon) {
            return false;
        }
        $holon = $rootHolon;
        if ($requestedHolonId > 0) {
            $holon = new Holon();
            if (!$holon->load($requestedHolonId)) {
                return false;
            }
        }

        return self::isCreationTarget($holon, $organizationId, (int)$rootHolon->getId())
            && $holon->isAllowed('CAN_CREATE_TENSION', false, $userId);
    }

    protected static function isCreationTarget(Holon $holon, int $organizationId, int $rootHolonId): bool
    {
        return $holon->resolveOrganizationId() === $organizationId
            && (int)$holon->get('IDholon_org') === $rootHolonId
            && (bool)$holon->get('active')
            && (bool)$holon->get('visible')
            && !$holon->get('archived_at')
            && !$holon->isTemplateNode($rootHolonId)
            && ((int)$holon->getId() === $rootHolonId || in_array((int)$holon->get('IDtypeholon'), [1, 2], true));
    }

    public static function loadCreationTargets(int $organizationId, int $userId): ArrayHolon
    {
        $targets = new ArrayHolon();
        $organization = new Organization();
        if ($userId <= 0 || !function_exists('commonUserHasOrganizationAccess')
            || !\commonUserHasOrganizationAccess($userId, $organizationId)
            || !$organization->load($organizationId)) {
            return $targets;
        }
        $rootHolon = $organization->getEnabledStructuralRootHolon();
        if (!$rootHolon instanceof Holon) {
            return $targets;
        }

        $candidates = new ArrayHolon();
        $candidates->loadVisibilityTargetsForOrganization($organizationId);
        $candidates->append($rootHolon);
        $seen = [];
        foreach ($candidates as $holon) {
            $id = (int)$holon->getId();
            if (!isset($seen[$id]) && self::isCreationTarget($holon, $organizationId, (int)$rootHolon->getId())
                && $holon->isAllowed('CAN_CREATE_TENSION', false, $userId)) {
                $targets->append($holon);
                $seen[$id] = true;
            }
        }
        return $targets;
    }

    public function getVisibilityHolon(): ?Holon
    {
        $visibility = (string)$this->get('visibility_type');
        if (!in_array($visibility, [ObjectVisibility::TYPE_ROLE, ObjectVisibility::TYPE_CIRCLE], true)) {
            return null;
        }

        $holon = new Holon();
        if (!$holon->load((int)$this->get('IDholon')) || !$this->isAvailableVisibilityHolon($holon)) {
            return null;
        }
        $holonType = (int)$holon->get('IDtypeholon');
        if ($visibility === ObjectVisibility::TYPE_ROLE) {
            return $holonType === 1 ? $holon : null;
        }
        if (!in_array($holonType, [1, 2], true)) {
            return null;
        }

        $circle = $holon->getContainingCircle(true);
        return $circle instanceof Holon && $this->isAvailableVisibilityHolon($circle) ? $circle : null;
    }

    private function isAvailableVisibilityHolon(Holon $holon): bool
    {
        return $holon->resolveOrganizationId() === (int)$this->get('IDorganization')
            && (bool)$holon->get('active') && (bool)$holon->get('visible') && !$holon->get('archived_at');
    }

    public function viewerCanSee(array &$viewer): bool
    {
        $organizationId = (int)$this->get('IDorganization');
        $userId = (int)($viewer['userId'] ?? 0);
        if (($viewer['type'] ?? '') !== 'user' || (int)($viewer['organizationId'] ?? 0) !== $organizationId
            || !$this->isAccessibleOrganizationRecord($organizationId, $userId)) {
            return false;
        }
        if ((int)$this->get('IDuser') === $userId) {
            return true;
        }

        $visibility = (string)$this->get('visibility_type');
        if (!in_array($visibility, self::VISIBILITY_TYPES, true) || $visibility === ObjectVisibility::TYPE_SELF
            || !\commonUserHasOrganizationMembership($userId, $organizationId)) {
            return false;
        }
        $target = $this->getVisibilityHolon();
        if (ObjectVisibility::requiresHolonTarget($visibility) && !$target) {
            return false;
        }

        return ObjectVisibility::viewerCanAccessRule([
            'visibility_type' => $visibility,
            'IDholon' => $target?->getId(),
        ], $viewer);
    }

    private function isAccessibleOrganizationRecord(int $organizationId, int $userId): bool
    {
        return $organizationId > 0 && $userId > 0 && (int)$this->getId() > 0
            && (int)$this->get('IDorganization') === $organizationId
            && (bool)$this->get('active')
            && function_exists('commonUserHasOrganizationAccess')
            && \commonUserHasOrganizationAccess($userId, $organizationId);
    }

    public function canEditInOrganizationContext(int $organizationId, int $userId): bool
    {
        return $this->isAccessibleOrganizationRecord($organizationId, $userId) && (int)$this->get('IDuser') === $userId;
    }

    public function canDeleteInOrganizationContext(int $organizationId, int $userId): bool
    {
        if ($this->canEditInOrganizationContext($organizationId, $userId)) {
            return true;
        }
        $viewer = ObjectVisibility::buildCurrentViewerContext($organizationId, $userId);
        return $viewer['hasAdminOverride'] && $this->viewerCanSee($viewer);
    }

    public function deleteInOrganizationContext(int $organizationId, int $userId): bool
    {
        $result = $this->withLockedRecord($organizationId, function () use ($organizationId, $userId): array {
            if (!$this->canDeleteInOrganizationContext($organizationId, $userId)) {
                return ['status' => false, 'reason' => 'forbidden'];
            }

            // Keep references from meeting minutes intact when removing a tension from active lists.
            $this->set('active', 0);
            $this->set('datemodification', date('Y-m-d H:i:s'));
            return parent::save();
        });
        return !empty($result['status']);
    }

    public function createInOrganizationContext(int $organizationId, ?int $holonId, int $userId, array $values = [])
    {
        $organizationId = (int)$organizationId;
        $holonId = $holonId !== null ? (int)$holonId : 0;
        $userId = (int)$userId;

        if (!self::canCreateInOrganizationContext($organizationId, $holonId, $userId)) {
            return [
                'status' => false,
                'text' => self::uiMessage('vous_ne_pouvez_pas_creer_de_tension_dans_ce_contexte'),
            ];
        }

        $this->set('IDorganization', $organizationId);
        $this->set('IDholon', $holonId > 0 ? $holonId : null);
        $this->set('IDuser', $userId);
        $this->set('active', 1);

        return $this->saveEditableValues($values);
    }

    public function updateInOrganizationContext(int $organizationId, ?int $holonId, int $userId, int $revision, array $values): array
    {
        return $this->withLockedRecord($organizationId, function () use ($organizationId, $holonId, $userId, $revision, $values): array {
            $viewer = ObjectVisibility::buildCurrentViewerContext($organizationId, $userId);
            if (!$this->viewerCanSee($viewer)) {
                return ['status' => false, 'reason' => 'not_found'];
            }
            if (!$this->canEditInOrganizationContext($organizationId, $userId)) {
                return ['status' => false, 'reason' => 'edit_forbidden'];
            }
            if ($revision !== (int)$this->get('revision')) {
                return ['status' => false, 'reason' => 'stale'];
            }
            if ($holonId !== null && (int)$this->get('IDholon') !== $holonId) {
                if (!self::canCreateInOrganizationContext($organizationId, $holonId, $userId)) {
                    return ['status' => false, 'text' => self::uiMessage('vous_ne_pouvez_pas_creer_de_tension_dans_ce_contexte')];
                }
                $this->set('IDholon', $holonId > 0 ? $holonId : null);
            }

            return $this->saveEditableValues($values);
        });
    }

    private function withLockedRecord(int $organizationId, callable $change): array
    {
        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        if ($ownsTransaction) {
            $pdo->beginTransaction();
        }
        $row = false;
        $saved = false;
        try {
            $row = self::fetchRow(
                'SELECT * FROM tension WHERE id = :id AND IDorganization = :organization_id AND active = 1 FOR UPDATE',
                ['id' => (int)$this->getId(), 'organization_id' => $organizationId]
            );
            if (!$row || !$this->hydrateFromDatabaseRow($row, true)) {
                return ['status' => false, 'reason' => 'not_found'];
            }
            $result = $change();
            if (!empty($result['status'])) {
                if ($ownsTransaction) {
                    $pdo->commit();
                }
                $saved = true;
            }
            return $result;
        } finally {
            if ($ownsTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if (!$saved && $row) {
                $this->hydrateFromDatabaseRow($row, true);
            }
        }
    }

    private function saveEditableValues(array $values): array
    {
        $settings = TensionSettings::forOrganization((int)$this->get('IDorganization'));
        if (array_key_exists('catalog_revision', $values)
            && filter_var($values['catalog_revision'], FILTER_VALIDATE_INT) !== (int)$settings->get('revision')) {
            return ['status' => false, 'reason' => 'catalog_stale'];
        }

        $fields = ['title', 'description', 'tension_type', 'visibility_type'];
        $input = array_intersect_key($values, array_fill_keys($fields, true));
        foreach ($input as $field => $value) {
            if (!is_string($value) || ($field === 'visibility_type' && !in_array($value, self::VISIBILITY_TYPES, true))) {
                return ['status' => false, 'text' => self::uiMessage('invalid_input')];
            }
        }

        $types = $settings->getTypes();
        $originalType = (string)$this->get('tension_type');
        $selectedType = ($input['tension_type'] ?? $originalType) ?: TensionSettings::defaultType($types);
        if (!isset($types[$selectedType]) || (!$types[$selectedType]['active'] && $selectedType !== $originalType)) {
            return ['status' => false, 'text' => self::uiMessage('invalid_input')];
        }
        $input['tension_type'] = $selectedType;

        $submitted = $values['follow_up'] ?? [];
        if (!is_array($submitted)) {
            return ['status' => false, 'text' => self::uiMessage('invalid_input')];
        }
        $submitted += array_intersect_key($values, self::FOLLOW_UP_LABELS);
        $existing = $this->getFollowUp();
        $known = self::FOLLOW_UP_LABELS + $existing;
        foreach ($types as $definition) {
            $known += $definition['fields'];
        }
        foreach ($submitted as $field => $value) {
            if (!array_key_exists($field, $known) || !is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
                return ['status' => false, 'text' => self::uiMessage('invalid_input')];
            }
        }
        $handled = $values['is_handled'] ?? null;
        if ($handled !== null && !in_array($handled, ['0', '1', 0, 1, false, true], true)) {
            return ['status' => false, 'text' => self::uiMessage('invalid_input')];
        }
        $this->loadFromArray($input);
        return $this->saveWithSettings($settings, $submitted + $existing, $handled === null ? null : (bool)$handled);
    }

    public function save()
    {
        return $this->saveWithSettings();
    }

    private function saveWithSettings(?TensionSettings $settings = null, ?array $followUp = null, ?bool $handled = null): array
    {
        $title = trim((string)$this->get('title'));
        $description = self::normalizePlainText($this->get('description'));

        $this->set('title', $title);
        $this->set('description', $description);

        if ($title === '') {
            return [
                'status' => false,
                'text' => self::uiMessage('le_titre_est_obligatoire'),
            ];
        }

        if (self::countTitleWords($title) > 3) {
            return [
                'status' => false,
                'text' => self::uiMessage('le_titre_doit_contenir_au_maximum_3_mots'),
            ];
        }

        if (mb_strlen($title, 'UTF-8') > self::attributeLength()['title']) {
            return ['status' => false, 'text' => self::uiMessage('title_length')];
        }

        if ($description === '') {
            return [
                'status' => false,
                'text' => self::uiMessage('la_description_est_obligatoire'),
            ];
        }

        $organizationId = (int)$this->get('IDorganization');
        if ($organizationId <= 0) {
            $organizationId = $this->resolveOrganizationIdFromHolon();
            if ($organizationId > 0) {
                $this->set('IDorganization', $organizationId);
            }
        }

        if ((int)$this->get('IDorganization') <= 0) {
            return [
                'status' => false,
                'text' => self::uiMessage('une_tension_doit_etre_rattachee_a_une_organisation'),
            ];
        }

        if ((int)$this->get('IDuser') <= 0) {
            return [
                'status' => false,
                'text' => self::uiMessage('une_tension_doit_avoir_un_auteur'),
            ];
        }

        $settings ??= TensionSettings::forOrganization($organizationId);
        $types = $settings->getTypes();
        $type = (string)$this->get('tension_type') ?: TensionSettings::defaultType($types);
        $visibility = (string)$this->get('visibility_type') ?: self::defaultVisibility($type);
        if (!isset($types[$type]) || (!$types[$type]['active'] && (int)$this->getId() <= 0)
            || !in_array($visibility, self::VISIBILITY_TYPES, true)) {
            return ['status' => false, 'text' => self::uiMessage('invalid_input')];
        }
        $this->set('tension_type', $type);
        $this->set('visibility_type', $visibility);
        if (ObjectVisibility::requiresHolonTarget($visibility) && !$this->getVisibilityHolon()) {
            $key = $visibility === ObjectVisibility::TYPE_ROLE ? 'visibility.role_target' : 'visibility.circle_target';
            return ['status' => false, 'text' => self::uiMessage($key)];
        }

        $normalized = [];
        foreach ($followUp ?? $this->getFollowUp() as $field => $value) {
            $value = self::normalizePlainText($value);
            if (mb_strlen($value, 'UTF-8') > self::FOLLOW_UP_LENGTH) {
                return ['status' => false, 'text' => self::uiMessage('follow_up_length', ['limit' => self::FOLLOW_UP_LENGTH])];
            }
            if ($value !== '') {
                $normalized[$field] = $value;
            }
        }

        $handled ??= $this->isHandled();
        foreach ($types[$type]['fields'] as $field => $definition) {
            if (!$definition['active']) {
                continue;
            }
            $value = $normalized[$field] ?? '';
            if ($handled && $value === '') {
                return ['status' => false, 'text' => self::uiMessage('complete_follow_up')];
            }
            if ($value !== '' && $definition['format'] === TensionSettings::FORMAT_DATE && !self::isFollowUpDate($value)) {
                return ['status' => false, 'text' => self::uiMessage('invalid_date', ['field' => $settings->getResolvedTypes()[$type]['fields'][$field]['label']])];
            }
        }

        foreach (array_keys(self::FOLLOW_UP_LABELS) as $field) {
            $this->set($field, $normalized[$field] ?? null);
        }
        $custom = array_diff_key($normalized, self::FOLLOW_UP_LABELS);
        $this->set('follow_up', $custom === [] ? null : json_encode($custom, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));

        $now = date('Y-m-d H:i:s');
        if ((int)$this->getId() <= 0 && !$this->get('datecreation')) {
            $this->set('datecreation', $now);
        }
        $this->set('handled_at', $handled ? ($this->get('handled_at') ?: $now) : null);
        $this->set('datemodification', $now);
        $this->set('revision', (int)$this->get('revision') + 1);

        return parent::save();
    }

    private static function isFollowUpDate(string $value): bool
    {
        return strcasecmp($value, 'n/a') === 0 || (preg_match('/\A([0-9]{4})-([0-9]{2})-([0-9]{2})\z/', $value, $parts) === 1
            && checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]));
    }
}

?>

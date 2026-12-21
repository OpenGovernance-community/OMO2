<?php

namespace dbObject;

final class TensionSettings extends DbObject
{
    public const FORMAT_TEXT = 'text';
    public const FORMAT_DATE = 'date';
    public const LABEL_LENGTH = 120;
    public const MAX_TYPES = 40;
    public const MAX_FIELDS = 24;

    public static function tableName()
    {
        return 'tension_settings';
    }

    public static function rules()
    {
        return [
            [['IDorganization', 'configuration', 'revision'], 'required'],
            [['id', 'revision'], 'integer'],
            [['IDorganization'], 'fk'],
            [['configuration'], 'text'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDorganization' => 'Organisation',
            'revision' => 'Révision',
            'configuration' => 'Types de tensions et champs de suivi',
        ];
    }

    public static function defaultTypes(): array
    {
        $types = [];
        foreach (Tension::followUpFieldsByType() as $type => $fields) {
            $types[$type] = [
                'label' => '',
                'active' => true,
                'fields' => array_fill_keys($fields, ['label' => '', 'format' => self::FORMAT_TEXT, 'active' => true]),
            ];
        }
        return $types;
    }

    public static function forOrganization(int $organizationId): self
    {
        $settings = new self();
        if ($organizationId > 0) {
            $settings->load(['IDorganization', $organizationId]);
        }
        return $settings;
    }

    public function getTypes(): array
    {
        $types = json_decode((string)$this->get('configuration'), true);
        return is_array($types) && $types !== [] ? $types : self::defaultTypes();
    }

    public function getResolvedTypes(): array
    {
        $types = $this->getTypes();
        $defaultTypeLabels = Tension::typeOptions();
        $defaultFieldLabels = Tension::followUpLabels();
        foreach ($types as $type => &$definition) {
            if ($definition['label'] === '') {
                $definition['label'] = $defaultTypeLabels[$type] ?? $type;
            }
            foreach ($definition['fields'] as $key => &$field) {
                if ($field['label'] === '') {
                    $field['label'] = $defaultFieldLabels[$key] ?? $key;
                }
            }
            unset($field);
        }
        unset($definition);
        return $types;
    }

    public static function defaultType(array $types): string
    {
        if (!empty($types[Tension::TYPE_GENERAL]['active'])) {
            return Tension::TYPE_GENERAL;
        }
        foreach ($types as $type => $definition) {
            if ($definition['active']) {
                return $type;
            }
        }
        return Tension::TYPE_GENERAL;
    }

    public static function initializeFromModel(int $modelOrganizationId, int $organizationId): bool
    {
        $types = self::forOrganization($modelOrganizationId)->getTypes();
        if ($types === self::defaultTypes()) {
            return true;
        }

        // Revision zero allows initialization only before the destination has saved its own catalog.
        $result = self::saveForOrganization($organizationId, 0, $types);
        return $result['status'] || ($result['reason'] ?? '') === 'stale';
    }

    public static function saveForOrganization(int $organizationId, int $revision, array $types): array
    {
        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        if ($ownsTransaction) {
            $pdo->beginTransaction();
        }
        try {
            // Lock the organization even before its first catalog has been saved.
            if (!self::fetchValue('SELECT id FROM organization WHERE id = :id FOR UPDATE', ['id' => $organizationId])) {
                return ['status' => false, 'reason' => 'organization'];
            }
            $settings = self::forOrganization($organizationId);
            if ((int)$settings->get('revision') !== $revision) {
                return ['status' => false, 'reason' => 'stale'];
            }
            try {
                $types = self::normalizeTypes($types, $settings->getTypes());
            } catch (\InvalidArgumentException $exception) {
                return ['status' => false, 'reason' => $exception->getMessage()];
            }
            $settings->set('IDorganization', $organizationId);
            $settings->set('configuration', json_encode($types, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
            $settings->set('revision', $revision + 1);
            if (empty($settings->save()['status'])) {
                return ['status' => false, 'reason' => 'error'];
            }
            if ($ownsTransaction) {
                $pdo->commit();
            }
            return ['status' => true, 'revision' => $revision + 1];
        } finally {
            if ($ownsTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }

    private static function normalizeTypes(array $types, array $previous): array
    {
        if (count($types) > self::MAX_TYPES || array_diff_key($previous, $types) !== []) {
            throw new \InvalidArgumentException('invalid');
        }
        $defaults = self::defaultTypes();
        $builtInFields = array_fill_keys(array_keys(Tension::followUpLabels()), true);
        $normalized = [];
        $customFieldKeys = [];
        foreach ($types as $key => $definition) {
            $builtIn = isset($defaults[$key]);
            if ((!$builtIn && !self::isCustomKey($key, 'type')) || !is_array($definition)
                || !is_bool($definition['active'] ?? null) || !is_array($definition['fields'] ?? null)) {
                throw new \InvalidArgumentException('invalid');
            }
            $fields = $definition['fields'];
            if (count($fields) > self::MAX_FIELDS || array_diff_key($previous[$key]['fields'] ?? [], $fields) !== []) {
                throw new \InvalidArgumentException('invalid');
            }
            $normalized[$key] = [
                'label' => self::normalizeLabel($definition['label'] ?? null, $builtIn),
                'active' => $definition['active'],
                'fields' => [],
            ];
            foreach ($fields as $fieldKey => $field) {
                $builtInField = isset($builtInFields[$fieldKey]);
                if ((!$builtInField && (!self::isCustomKey($fieldKey, 'field') || isset($customFieldKeys[$fieldKey])))
                    || !is_array($field) || !is_bool($field['active'] ?? null)
                    || !in_array($field['format'] ?? null, [self::FORMAT_TEXT, self::FORMAT_DATE], true)) {
                    throw new \InvalidArgumentException('invalid');
                }
                if (!$builtInField) {
                    $customFieldKeys[$fieldKey] = true;
                }
                $normalized[$key]['fields'][$fieldKey] = [
                    'label' => self::normalizeLabel($field['label'] ?? null, $builtInField),
                    'format' => $field['format'],
                    'active' => $field['active'],
                ];
            }
        }
        if (!in_array(true, array_column($normalized, 'active'), true)) {
            throw new \InvalidArgumentException('type_required');
        }
        return $normalized;
    }

    private static function isCustomKey($key, string $prefix): bool
    {
        return is_string($key) && preg_match('/\A' . $prefix . '_[a-f0-9]{16}\z/', $key) === 1;
    }

    private static function normalizeLabel($label, bool $allowDefault): string
    {
        if (!is_string($label)) {
            throw new \InvalidArgumentException('invalid_label');
        }
        $label = trim($label);
        if ((!$allowDefault && $label === '') || mb_strlen($label, 'UTF-8') > self::LABEL_LENGTH || preg_match('/\p{C}/u', $label)) {
            throw new \InvalidArgumentException('invalid_label');
        }
        return $label;
    }
}

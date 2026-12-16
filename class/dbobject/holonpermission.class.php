<?php
namespace dbObject;

class HolonPermission extends DbObject
{
    protected static function uiMessageSourceLang(): array
    {
        return parent::uiMessageSourceLang() + [
            'copy.element_courant' => ['text' => 'Élément courant', 'context' => 'Interface text in class/dbobject/holonpermission.class.php'],

            'option.enfants_directs' => ['text' => 'Enfants directs', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
            'option.descendants' => ['text' => 'Descendants', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
            'option.parent_seul' => ['text' => 'Parent seul', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
            'option.enfants_direct_du_parent' => ['text' => 'Enfants direct du parent', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
            'option.descendants_du_parent' => ['text' => 'Descendants du parent', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
            'option.l_organisation' => ['text' => 'L\'organisation', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
            'option.toute_l_organisation' => ['text' => 'Toute l\'organisation', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
        ];
    }

    const PERMISSION_CACHE_VERSION = 30;
    const MEMBER_TYPE_MEMBER = 'member';
    const MEMBER_TYPE_ADMIN = 'admin';
    const MEMBER_TYPE_COLLECTIVE = 'collective';
    const RANGE_SELF = 'self';
    const RANGE_DIRECT_CHILDREN = 'direct_children';
    const RANGE_DESCENDANTS = 'descendants';
    const RANGE_PARENT_CIRCLE = 'parent_circle';
    const RANGE_PARENT_CIRCLE_ELEMENTS = 'parent_circle_elements';
    const RANGE_PARENT_CIRCLE_DESCENDANTS = 'parent_circle_descendants';
    const RANGE_ORGANIZATION_ROOT = 'organization_root';
    const RANGE_ORGANIZATION = 'organization';

    public static function tableName()
    {
        return 'holon_permission';
    }

    public static function rules()
    {
        return [
            [['IDholon', 'IDpermission', 'range', 'member_type'], 'required'],
            [['id'], 'integer'],
            [['IDholon', 'IDpermission'], 'fk'],
            [['range'], 'string'],
            [['member_type'], 'string'],
            [['is_extended'], 'boolean'],
            [['created_at', 'updated_at'], 'datetime'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDholon' => 'Holon',
            'IDpermission' => 'Droit',
            'range' => 'Portée',
            'member_type' => 'Profil membre',
            'is_extended' => 'Autorité étendue',
            'created_at' => 'Création',
            'updated_at' => 'Mise à jour',
        ];
    }

    public static function attributeDescriptions()
    {
        return [
            'IDholon' => 'Holon auquel le droit est attribué.',
            'IDpermission' => 'Droit accorde à ce holon.',
            'range' => 'Zone sur laquelle le droit peut être exerce.',
            'member_type' => 'Indique si le droit concerne les membres, les admins ou le collectif.',
            'is_extended' => 'Droit personnel disponible uniquement après activation des autorités étendues.',
        ];
    }

    public static function attributeLength()
    {
        return [
            'range' => 40,
            'member_type' => 20,
        ];
    }

    public static function getOrder()
    {
        return 'IDholon ASC, member_type ASC, IDpermission ASC';
    }

    public static function normalizeMemberType($memberType)
    {
        $memberType = trim((string)$memberType);
        return in_array($memberType, [self::MEMBER_TYPE_MEMBER, self::MEMBER_TYPE_ADMIN, self::MEMBER_TYPE_COLLECTIVE], true)
            ? $memberType
            : self::MEMBER_TYPE_MEMBER;
    }

    public static function getMemberTypeLabels()
    {
        return [
            self::MEMBER_TYPE_MEMBER => 'Membres',
            self::MEMBER_TYPE_ADMIN => 'Admins',
            self::MEMBER_TYPE_COLLECTIVE => 'Collectif',
        ];
    }

    public static function getRangeLabels()
    {
        return [
            self::RANGE_SELF => self::uiMessage('copy.element_courant'),
            self::RANGE_DIRECT_CHILDREN => self::uiMessage('option.enfants_directs'),
            self::RANGE_DESCENDANTS => self::uiMessage('option.descendants'),
            self::RANGE_PARENT_CIRCLE => self::uiMessage('option.parent_seul'),
            self::RANGE_PARENT_CIRCLE_ELEMENTS => self::uiMessage('option.enfants_direct_du_parent'),
            self::RANGE_PARENT_CIRCLE_DESCENDANTS => self::uiMessage('option.descendants_du_parent'),
            self::RANGE_ORGANIZATION_ROOT => self::uiMessage('option.l_organisation'),
            self::RANGE_ORGANIZATION => self::uiMessage('option.toute_l_organisation'),
        ];
    }

    public static function getEditorRangeCatalog()
    {
        $catalog = [];
        foreach (self::getRangeLabels() as $key => $label) {
            $catalog[] = [
                'key' => (string)$key,
                'label' => (string)$label,
            ];
        }

        return $catalog;
    }

    public static function getEditorRangeCatalogForPermission($permissionKey = '', $isContextual = null)
    {
        $isContextual = $isContextual === null ? true : (bool)$isContextual;
        $rangeLabels = $isContextual
            ? self::getRangeLabels()
            : [self::RANGE_ORGANIZATION => self::getRangeLabels()[self::RANGE_ORGANIZATION]];

        $catalog = [];
        foreach ($rangeLabels as $key => $label) {
            $catalog[] = [
                'key' => (string)$key,
                'label' => (string)$label,
            ];
        }

        return $catalog;
    }

    protected static function normalizeAssignmentRangesForPermission($permissionKey, $ranges)
    {
        $normalized = self::normalizeAssignmentRanges($ranges);
        $isContextual = \dbObject\Permission::isPermissionContextual($permissionKey, true);
        if (!$isContextual) {
            return $normalized ? [self::RANGE_ORGANIZATION => !in_array(false, $normalized, true)] : [];
        }
        return $normalized;
    }

    public static function getAssignmentRange($assignment): string
    {
        return trim((string)(is_array($assignment) ? ($assignment['range'] ?? '') : $assignment));
    }

    public static function isExtendedAssignment($assignment): bool
    {
        return is_array($assignment) && !empty($assignment['is_extended']);
    }

    public static function isValidRange($range)
    {
        return array_key_exists((string)$range, self::getRangeLabels());
    }

    public static function normalizeRange($range)
    {
        $range = trim((string)$range);
        return self::isValidRange($range) ? $range : self::RANGE_SELF;
    }

    public static function findByHolonAndPermission($holonId, $permissionId, $range = null, $memberType = self::MEMBER_TYPE_MEMBER)
    {
        $memberType = self::normalizeMemberType($memberType);
        $params = [
            'holon_id' => (int)$holonId,
            'permission_id' => (int)$permissionId,
            'member_type' => $memberType,
        ];
        $sql = 'SELECT * FROM `holon_permission` WHERE `IDholon` = :holon_id AND `IDpermission` = :permission_id AND `member_type` = :member_type';
        if ($range !== null && trim((string)$range) !== '') {
            $sql .= ' AND `range` = :range';
            $params['range'] = self::normalizeRange($range);
        }
        $sql .= ' ORDER BY `id` ASC LIMIT 1';

        $row = self::fetchRow($sql, $params);

        if (!is_array($row) || !isset($row['id'])) {
            return null;
        }

        $item = new self();
        $item->loadFromArray($row);
        $item->setId((int)$row['id']);
        return $item;
    }

    public static function getAssignmentKeyMapForHolon($holonId, $memberType = null)
    {
        $rows = self::fetchAll(
            'SELECT hp.`range`, hp.`member_type`, hp.`is_extended`, p.`permission_key`
             FROM `holon_permission` hp
             INNER JOIN `permission` p ON p.`id` = hp.`IDpermission`
             WHERE hp.`IDholon` = :holon_id',
            [
                'holon_id' => (int)$holonId,
            ]
        );

        if (!is_array($rows)) {
            return [];
        }

        $assignments = [];
        $memberType = $memberType === null ? null : self::normalizeMemberType($memberType);
        foreach ($rows as $row) {
            $permissionKey = trim((string)($row['permission_key'] ?? ''));
            if ($permissionKey === '') {
                continue;
            }

            $rowMemberType = self::normalizeMemberType($row['member_type'] ?? self::MEMBER_TYPE_MEMBER);
            if ($memberType !== null && $rowMemberType !== $memberType) {
                continue;
            }

            $assignmentKey = $memberType === null ? $rowMemberType : $permissionKey;
            if (!isset($assignments[$assignmentKey])) {
                $assignments[$assignmentKey] = [];
            }

            if ($memberType === null && !isset($assignments[$assignmentKey][$permissionKey])) {
                $assignments[$assignmentKey][$permissionKey] = [];
            }

            $normalizedRange = self::normalizeRange($row['range'] ?? '');
            $value = !empty($row['is_extended']) && $rowMemberType !== self::MEMBER_TYPE_COLLECTIVE
                ? ['range' => $normalizedRange, 'is_extended' => true] : $normalizedRange;
            if ($memberType === null) {
                $assignments[$assignmentKey][$permissionKey][$normalizedRange] = $value;
            } else {
                $assignments[$assignmentKey][$normalizedRange] = $value;
            }
        }

        if ($memberType === null) {
            foreach ($assignments as $profile => $profileAssignments) {
                foreach ($profileAssignments as $permissionKey => $ranges) {
                    $assignments[$profile][$permissionKey] = array_values($ranges);
                }
            }
        } else {
            foreach ($assignments as $permissionKey => $ranges) {
                $assignments[$permissionKey] = array_values($ranges);
            }
        }

        return $assignments;
    }

    protected static function normalizeAssignmentRanges($ranges)
    {
        if (!is_array($ranges)) {
            $ranges = trim((string)$ranges) !== '' ? [$ranges] : [];
        }

        $normalizedRanges = [];
        foreach ($ranges as $assignment) {
            $range = self::getAssignmentRange($assignment);
            if ($range === '' || !self::isValidRange($range)) {
                continue;
            }

            $normalizedRange = self::normalizeRange($range);
            $extended = self::isExtendedAssignment($assignment);
            $normalizedRanges[$normalizedRange] = ($normalizedRanges[$normalizedRange] ?? true) && $extended;
        }

        return $normalizedRanges;
    }

    public static function syncAssignmentsForHolon($holonId, array $assignmentsByPermissionKey, $memberType = null, ?array $editablePermissionKeys = null)
    {
        $holonId = (int)$holonId;
        if ($holonId <= 0) {
            return false;
        }

        // Editors can submit only the displayed rights; imports still sync the full set.
        $editableKeys = $editablePermissionKeys === null ? null : array_fill_keys($editablePermissionKeys, true);
        $profileMap = $memberType === null
            && (count($assignmentsByPermissionKey) === 0
                || array_key_exists(self::MEMBER_TYPE_MEMBER, $assignmentsByPermissionKey)
                || array_key_exists(self::MEMBER_TYPE_ADMIN, $assignmentsByPermissionKey)
                || array_key_exists(self::MEMBER_TYPE_COLLECTIVE, $assignmentsByPermissionKey));
        $memberTypes = $memberType === null
            ? ($profileMap ? [self::MEMBER_TYPE_MEMBER, self::MEMBER_TYPE_ADMIN, self::MEMBER_TYPE_COLLECTIVE] : [self::MEMBER_TYPE_MEMBER])
            : [self::normalizeMemberType($memberType)];
        $normalizedAssignments = [];
        foreach ($memberTypes as $currentMemberType) {
            $sourceAssignments = $profileMap
                ? (is_array($assignmentsByPermissionKey[$currentMemberType] ?? null) ? $assignmentsByPermissionKey[$currentMemberType] : [])
                : $assignmentsByPermissionKey;
            foreach ($sourceAssignments as $permissionKey => $ranges) {
                $permissionKey = trim((string)$permissionKey);
                if ($permissionKey === '' || ($editableKeys !== null && !isset($editableKeys[$permissionKey]))) {
                    continue;
                }

                $normalizedRanges = self::normalizeAssignmentRangesForPermission($permissionKey, $ranges);
                if (count($normalizedRanges) === 0) {
                    continue;
                }

                $normalizedAssignments[$currentMemberType][$permissionKey] = $normalizedRanges;
            }
        }

        $existingRows = self::fetchAll(
            'SELECT hp.`id`, hp.`IDpermission`, hp.`range`, hp.`member_type`, p.`permission_key`
             FROM `holon_permission` hp
             INNER JOIN `permission` p ON p.`id` = hp.`IDpermission`
             WHERE hp.`IDholon` = :holon_id',
            [
                'holon_id' => $holonId,
            ]
        );

        $existingByKey = [];
        if (is_array($existingRows)) {
            foreach ($existingRows as $row) {
                $permissionKey = trim((string)($row['permission_key'] ?? ''));
                if ($permissionKey === '' || ($editableKeys !== null && !isset($editableKeys[$permissionKey]))) {
                    continue;
                }

                $currentMemberType = self::normalizeMemberType($row['member_type'] ?? self::MEMBER_TYPE_MEMBER);
                $range = self::normalizeRange($row['range'] ?? '');
                if (!isset($existingByKey[$currentMemberType])) {
                    $existingByKey[$currentMemberType] = [];
                }
                if (!isset($existingByKey[$currentMemberType][$permissionKey])) {
                    $existingByKey[$currentMemberType][$permissionKey] = [];
                }

                $existingByKey[$currentMemberType][$permissionKey][$range] = [
                    'id' => (int)($row['id'] ?? 0),
                ];
            }
        }

        foreach ($existingByKey as $currentMemberType => $existingAssignments) {
            if (!in_array($currentMemberType, $memberTypes, true)) {
                continue;
            }
            foreach ($existingAssignments as $permissionKey => $existingRanges) {
                foreach ($existingRanges as $range => $existingRow) {
                if (
                    isset($normalizedAssignments[$currentMemberType][$permissionKey])
                    && array_key_exists($range, $normalizedAssignments[$currentMemberType][$permissionKey])
                ) {
                    continue;
                }

                if ((int)$existingRow['id'] <= 0) {
                    continue;
                }

                $item = new self();
                $item->setId((int)$existingRow['id']);
                if ($item->delete() === false) {
                    return false;
                }
                }
            }
        }

        foreach ($normalizedAssignments as $currentMemberType => $profileAssignments) {
            foreach ($profileAssignments as $permissionKey => $ranges) {
                $permission = \dbObject\Permission::findByKey($permissionKey);
                if (!$permission || (int)$permission->getId() <= 0) {
                    continue;
                }

                foreach ($ranges as $range => $extended) {
                    $item = self::findByHolonAndPermission($holonId, (int)$permission->getId(), $range, $currentMemberType);
                    if (!$item) {
                        $item = new self();
                    }

                    $item->set('IDholon', $holonId);
                    $item->set('IDpermission', (int)$permission->getId());
                    $item->set('range', self::normalizeRange($range));
                    $item->set('member_type', $currentMemberType);
                    $item->set('is_extended', $currentMemberType !== self::MEMBER_TYPE_COLLECTIVE && $extended);
                    $saveResult = $item->save();
                    if (empty($saveResult['status'])) {
                        return false;
                    }
                }
            }
        }

        return true;
    }

    protected static function resolveOrganizationRootHolonId($organizationId)
    {
        return self::memoizeRead([__FUNCTION__, (int)$organizationId], static function () use ($organizationId) {
            return (int)self::fetchValue(
                'SELECT `id`
                 FROM `holon`
                 WHERE `IDorganization` = :organization_id
                   AND `active` = 1
                   AND `visible` = 1
                   AND (`IDholon_parent` IS NULL OR `IDholon_parent` = 0)
                 ORDER BY `id` ASC
                 LIMIT 1',
                [
                    'organization_id' => (int)$organizationId,
                ]
            );
        });
    }

    protected static function loadOrganizationHolonRows($organizationRootHolonId)
    {
        return self::memoizeRead([__FUNCTION__, (int)$organizationRootHolonId], static function () use ($organizationRootHolonId) {
            $organizationRootHolonId = (int)$organizationRootHolonId;
            if ($organizationRootHolonId <= 0) {
                return [];
            }

            $rootRow = self::fetchRow(
                'SELECT `id`, `name`, `visible`, `templatename`, `adminparent`, `IDtypeholon`, `IDholon_parent`, `IDholon_template`, `IDorganization`, `IDholon_org`, `active`
                 FROM `holon`
                 WHERE `id` = :root_holon_id
                   AND `active` = 1
                 LIMIT 1',
                [
                    'root_holon_id' => $organizationRootHolonId,
                ]
            );

            if (!is_array($rootRow) || (int)($rootRow['id'] ?? 0) <= 0) {
                return [];
            }

            $indexedRows = [];
            $rows = [$rootRow];

            while (count($rows) > 0) {
                $nextFrontierHolonIds = [];

                foreach ($rows as $row) {
                    $holonId = (int)($row['id'] ?? 0);
                    if ($holonId <= 0 || isset($indexedRows[$holonId])) {
                        continue;
                    }

                    $indexedRows[$holonId] = [
                        'id' => $holonId,
                        'name' => (string)($row['name'] ?? ''),
                        'visible' => !empty($row['visible']),
                        'templatename' => (string)($row['templatename'] ?? ''),
                        'adminparent' => !empty($row['adminparent']),
                        'IDtypeholon' => (int)($row['IDtypeholon'] ?? 0),
                        'IDholon_parent' => (int)($row['IDholon_parent'] ?? 0),
                        'IDholon_template' => (int)($row['IDholon_template'] ?? 0),
                        'IDorganization' => (int)($row['IDorganization'] ?? 0),
                        'IDholon_org' => (int)($row['IDholon_org'] ?? 0),
                        'active' => !empty($row['active']),
                    ];

                    $nextFrontierHolonIds[] = $holonId;
                }

                if (count($nextFrontierHolonIds) === 0) {
                    break;
                }

                $params = [];
                $parentPlaceholders = self::buildIntegerInClauseSql($nextFrontierHolonIds, 'parent_holon_id', $params);
                if ($parentPlaceholders === '') {
                    break;
                }

                $rows = self::fetchAll(
                    'SELECT `id`, `name`, `visible`, `templatename`, `adminparent`, `IDtypeholon`, `IDholon_parent`, `IDholon_template`, `IDorganization`, `IDholon_org`, `active`
                     FROM `holon`
                     WHERE `active` = 1
                       AND `IDholon_parent` IN (' . $parentPlaceholders . ')',
                    $params
                );

                if (!is_array($rows)) {
                    break;
                }
            }

            $organizationRows = self::fetchAll(
                'SELECT `id`, `name`, `visible`, `templatename`, `adminparent`, `IDtypeholon`, `IDholon_parent`, `IDholon_template`, `IDorganization`, `IDholon_org`, `active`
                 FROM `holon`
                 WHERE `active` = 1
                   AND (`id` = :root_holon_id_self OR `IDholon_org` = :root_holon_id_org)',
                [
                    'root_holon_id_self' => $organizationRootHolonId,
                    'root_holon_id_org' => $organizationRootHolonId,
                ]
            );

            if (is_array($organizationRows)) {
                foreach ($organizationRows as $row) {
                    $holonId = (int)($row['id'] ?? 0);
                    if ($holonId <= 0 || isset($indexedRows[$holonId])) {
                        continue;
                    }

                    $indexedRows[$holonId] = [
                        'id' => $holonId,
                        'name' => (string)($row['name'] ?? ''),
                        'visible' => !empty($row['visible']),
                        'templatename' => (string)($row['templatename'] ?? ''),
                        'adminparent' => !empty($row['adminparent']),
                        'IDtypeholon' => (int)($row['IDtypeholon'] ?? 0),
                        'IDholon_parent' => (int)($row['IDholon_parent'] ?? 0),
                        'IDholon_template' => (int)($row['IDholon_template'] ?? 0),
                        'IDorganization' => (int)($row['IDorganization'] ?? 0),
                        'IDholon_org' => (int)($row['IDholon_org'] ?? 0),
                        'active' => !empty($row['active']),
                    ];
                }
            }

            // Only model definitions can supply inherited grants, including parent administration.
            foreach ($indexedRows as $id => $row) {
                $template = $indexedRows[$row['IDholon_template']] ?? null;
                if (!empty($template['visible']) && trim($template['templatename']) === '') {
                    $indexedRows[$id]['IDholon_template'] = 0;
                }
            }
            return $indexedRows;
        });
    }

    protected static function buildIntegerInClauseSql(array $values, $paramPrefix, array &$params)
    {
        $values = array_values(array_unique(array_filter(array_map('intval', $values), static function ($value) {
            return $value > 0;
        })));

        if (count($values) === 0) {
            return '';
        }

        $placeholders = [];
        foreach ($values as $index => $value) {
            $paramName = $paramPrefix . '_' . $index;
            $params[$paramName] = $value;
            $placeholders[] = ':' . $paramName;
        }

        return implode(', ', $placeholders);
    }

    protected static function buildPermissionKeyFilterSql(array $permissionKeys, array &$params)
    {
        $permissionKeys = array_values(array_filter(array_map('strval', $permissionKeys), static function ($value) {
            return trim($value) !== '';
        }));

        if (count($permissionKeys) === 0) {
            return '';
        }

        $placeholders = [];
        foreach ($permissionKeys as $index => $permissionKey) {
            $paramName = 'permission_key_' . $index;
            $params[$paramName] = trim($permissionKey);
            $placeholders[] = ':' . $paramName;
        }

        return ' AND p.`permission_key` IN (' . implode(', ', $placeholders) . ')';
    }

    protected static function hasActiveUserOrganizationMembership($userId, $organizationId)
    {
        return (bool)self::fetchValue(
            'SELECT 1
             FROM `user_organization`
             WHERE `IDuser` = :user_id
               AND `IDorganization` = :organization_id
               AND `active` = 1
             LIMIT 1',
            [
                'user_id' => (int)$userId,
                'organization_id' => (int)$organizationId,
            ]
        );
    }

    protected static function loadActiveUserHolonRowsForOrganization($userId, array $organizationHolonIds, $organizationId = 0, $organizationRootHolonId = 0, array $holonsById = [])
    {
        $userId = (int)$userId;
        if ($userId <= 0 || count($organizationHolonIds) === 0) {
            return [];
        }

        $rows = \dbObject\UserHolon::fetchEffectiveRowsForUserAndHolonIds($userId, $organizationHolonIds);
        if (!is_array($rows)) {
            $rows = [];
        }

        $rootHolonId = (int)$organizationRootHolonId;
        if ($rootHolonId > 0 && in_array($rootHolonId, array_map('intval', $organizationHolonIds), true)
            && self::hasActiveUserOrganizationMembership($userId, $organizationId)) {
            $isOrganizationAdmin = false;
            $organizationMembershipId = (int)self::fetchValue(
                'SELECT `id` FROM `user_organization`
                 WHERE `IDuser` = :user_id
                   AND `IDorganization` = :organization_id
                 ORDER BY `id` ASC LIMIT 1',
                [
                    'user_id' => (int)$userId,
                    'organization_id' => (int)$organizationId,
                ]
            );
            if ($organizationMembershipId > 0) {
                $organizationMembership = new \dbObject\UserOrganization();
                if ($organizationMembership->load($organizationMembershipId)) {
                    $isOrganizationAdmin = $organizationMembership->isOrganizationAdmin();
                }
            }

            $hasRootMembership = false;
            foreach ($rows as &$row) {
                if ((int)($row['IDholon'] ?? 0) === $rootHolonId) {
                    $hasRootMembership = true;
                    $row['is_admin'] = !empty($row['is_admin']) || $isOrganizationAdmin;
                    break;
                }
            }
            unset($row);

            if (!$hasRootMembership) {
                $rows[] = [
                    'IDholon' => $rootHolonId,
                    'holon_active' => 1,
                    'holon_effective_active' => 1,
                    'is_admin' => $isOrganizationAdmin,
                ];
            }
        }

        return self::appendCircleMembershipRows($rows, $holonsById);
    }

    protected static function roleGrantsParentAdminFromRows($roleHolonId, array $holonsById)
    {
        $roleHolonId = (int)$roleHolonId;
        if ($roleHolonId <= 0 || empty($holonsById[$roleHolonId]) || (int)($holonsById[$roleHolonId]['IDtypeholon'] ?? 0) !== 1) {
            return false;
        }

        $templateHolonId = trim((string)($holonsById[$roleHolonId]['templatename'] ?? '')) !== ''
            ? $roleHolonId
            : (int)($holonsById[$roleHolonId]['IDholon_template'] ?? 0);
        if ($templateHolonId <= 0) {
            return false;
        }

        $visited = [];
        while ($templateHolonId > 0 && isset($holonsById[$templateHolonId]) && !isset($visited[$templateHolonId])) {
            $visited[$templateHolonId] = true;
            if (!empty($holonsById[$templateHolonId]['adminparent'])) {
                return true;
            }

            $templateHolonId = (int)($holonsById[$templateHolonId]['IDholon_template'] ?? 0);
        }

        return false;
    }

    protected static function appendCircleMembershipRows(array $rows, array $holonsById)
    {
        if (count($holonsById) === 0) {
            return $rows;
        }

        $rowIndexByHolonId = [];
        foreach ($rows as $index => $row) {
            $holonId = (int)($row['IDholon'] ?? 0);
            if ($holonId > 0) {
                $rowIndexByHolonId[$holonId] = $index;
            }
        }

        foreach ($rows as $row) {
            $assignedHolonId = (int)($row['IDholon'] ?? 0);
            $currentHolonId = $assignedHolonId;
            $visited = [];
            // Roles and groups contribute members to their containing circle.
            // A circle membership never bubbles into its englobing circle.
            while (isset($holonsById[$currentHolonId]) && !isset($visited[$currentHolonId])
                && in_array((int)$holonsById[$currentHolonId]['IDtypeholon'], [1, 3], true)) {
                $visited[$currentHolonId] = true;
                $currentHolonId = (int)($holonsById[$currentHolonId]['IDholon_parent'] ?? 0);
            }
            $parentHolonId = $currentHolonId;
            if ($parentHolonId <= 0 || (int)($holonsById[$parentHolonId]['IDtypeholon'] ?? 0) !== 2) {
                continue;
            }

            $isParentAdmin = !empty($row['is_admin'])
                && self::roleGrantsParentAdminFromRows($assignedHolonId, $holonsById)
                && self::resolveScopeParentIdFromRows($assignedHolonId, $holonsById) === $parentHolonId;
            if (isset($rowIndexByHolonId[$parentHolonId])) {
                $parentIndex = $rowIndexByHolonId[$parentHolonId];
                $rows[$parentIndex]['is_admin'] = !empty($rows[$parentIndex]['is_admin']) || $isParentAdmin;
                continue;
            }

            $rowIndexByHolonId[$parentHolonId] = count($rows);
            $rows[] = [
                'IDholon' => $parentHolonId,
                'holon_active' => 1,
                'holon_effective_active' => 1,
                'is_admin' => $isParentAdmin,
            ];
        }

        return $rows;
    }

    protected static function loadPermissionAssignmentsForOrganization(array $organizationHolonIds, array $permissionKeys = [])
    {
        if (count($organizationHolonIds) === 0) {
            return [];
        }

        $params = [];
        $holonPlaceholders = self::buildIntegerInClauseSql($organizationHolonIds, 'permission_holon_id', $params);
        if ($holonPlaceholders === '') {
            return [];
        }

        $permissionFilterSql = self::buildPermissionKeyFilterSql($permissionKeys, $params);

        $rows = self::fetchAll(
            'SELECT hp.`IDholon`, hp.`range`, hp.`member_type`, hp.`is_extended`, p.`permission_key`
             FROM `holon_permission` hp
             INNER JOIN `permission` p ON p.`id` = hp.`IDpermission`
             INNER JOIN `holon` h ON h.`id` = hp.`IDholon`
             WHERE h.`active` = 1
               AND h.`id` IN (' . $holonPlaceholders . ')' . $permissionFilterSql,
            $params
        );

        return is_array($rows) ? $rows : [];
    }

    protected static function collectTemplateChainHolonIds($holonId, array $holonsById)
    {
        $holonId = (int)$holonId;
        if ($holonId <= 0 || !isset($holonsById[$holonId])) {
            return [];
        }

        $collected = [];
        $visited = [];
        $currentHolonId = $holonId;
        $guard = 0;

        while ($currentHolonId > 0 && isset($holonsById[$currentHolonId]) && $guard < 50) {
            if (isset($visited[$currentHolonId])) {
                break;
            }

            $visited[$currentHolonId] = true;
            $collected[$currentHolonId] = $currentHolonId;
            $currentHolonId = (int)($holonsById[$currentHolonId]['IDholon_template'] ?? 0);
            $guard += 1;
        }

        return array_values($collected);
    }

    protected static function collectAncestorChainHolonIds($holonId, array $holonsById)
    {
        $holonId = (int)$holonId;
        if ($holonId <= 0 || !isset($holonsById[$holonId])) {
            return [];
        }

        $collected = [];
        $visited = [];
        $currentHolonId = $holonId;
        $guard = 0;

        while ($currentHolonId > 0 && isset($holonsById[$currentHolonId]) && $guard < 100) {
            if (isset($visited[$currentHolonId])) {
                break;
            }

            $visited[$currentHolonId] = true;
            $collected[$currentHolonId] = $currentHolonId;
            $currentHolonId = (int)($holonsById[$currentHolonId]['IDholon_parent'] ?? 0);
            $guard += 1;
        }

        return array_values($collected);
    }

    protected static function collectPermissionSourceHolonIds($assignedHolonId, array $holonsById)
    {
        $collected = [];
        $assignedHolonId = (int)$assignedHolonId;
        if ($assignedHolonId > 0) {
            $collected[$assignedHolonId] = $assignedHolonId;
        }

        foreach (self::collectTemplateChainHolonIds($assignedHolonId, $holonsById) as $holonId) {
            $collected[(int)$holonId] = (int)$holonId;
        }

        return array_values($collected);
    }

    protected static function resolveScopeParentIdFromRows($holonId, array $holonsById)
    {
        $currentHolonId = (int)($holonsById[(int)$holonId]['IDholon_parent'] ?? 0);
        $guard = 0;

        while ($currentHolonId > 0 && isset($holonsById[$currentHolonId]) && $guard < 100) {
            // Groups do not create an extra structural level.
            if ((int)($holonsById[$currentHolonId]['IDtypeholon'] ?? 0) !== 3) {
                return $currentHolonId;
            }

            $currentHolonId = (int)($holonsById[$currentHolonId]['IDholon_parent'] ?? 0);
            $guard += 1;
        }

        return 0;
    }

    protected static function collectCircleElementHolonIdsFromRows($circleHolonId, array $holonsById, bool $includeGroups = false)
    {
        $circleHolonId = (int)$circleHolonId;
        if ($circleHolonId <= 0 || !isset($holonsById[$circleHolonId])) {
            return [];
        }

        $collectedHolonIds = [];
        $visited = [];
        $appendGroupElements = function ($parentHolonId) use (&$appendGroupElements, &$collectedHolonIds, &$visited, $holonsById, $includeGroups) {
            if (isset($visited[$parentHolonId])) return;
            $visited[$parentHolonId] = true;
            foreach ($holonsById as $holonId => $row) {
                if ((int)($row['IDholon_parent'] ?? 0) !== (int)$parentHolonId) {
                    continue;
                }

                $holonId = (int)$holonId;
                if ($holonId <= 0) {
                    continue;
                }

                if (!$includeGroups && (int)($row['IDtypeholon'] ?? 0) === 3) {
                    $appendGroupElements($holonId);
                    continue;
                }

                $collectedHolonIds[$holonId] = $holonId;
            }
        };

        $appendGroupElements($circleHolonId);

        return array_values($collectedHolonIds);
    }

    protected static function applyResolvedScopeToPermissionSet(array &$permissionSet, $permissionKey, array $resolvedScope)
    {
        $permissionKey = trim((string)$permissionKey);
        if ($permissionKey === '') {
            return;
        }

        if (!isset($permissionSet['permissions'][$permissionKey])) {
            $permissionSet['permissions'][$permissionKey] = [
                'exact' => [],
                'subtree' => [],
                'organization' => false,
            ];
        }

        $scopeType = (string)($resolvedScope['type'] ?? '');
        $targetHolonId = (int)($resolvedScope['holonId'] ?? 0);
        $targetHolonIds = [];
        foreach (($resolvedScope['holonIds'] ?? []) as $holonId) {
            $holonId = (int)$holonId;
            if ($holonId > 0) {
                $targetHolonIds[$holonId] = $holonId;
            }
        }

        if ($scopeType === 'organization') {
            $permissionSet['permissions'][$permissionKey]['organization'] = true;
            return;
        }

        if (count($targetHolonIds) === 0 && $targetHolonId > 0) {
            $targetHolonIds[$targetHolonId] = $targetHolonId;
        }

        if (count($targetHolonIds) === 0) {
            return;
        }

        if ($scopeType === 'subtree') {
            foreach ($targetHolonIds as $holonId) {
                $permissionSet['permissions'][$permissionKey]['subtree'][$holonId] = true;
            }
            return;
        }

        if ($scopeType === 'exact') {
            foreach ($targetHolonIds as $holonId) {
                $permissionSet['permissions'][$permissionKey]['exact'][$holonId] = true;
            }
        }
    }

    protected static function resolveRangeScopeForAssignedHolon($assignedHolonId, $range, array $holonsById, $organizationRootHolonId)
    {
        $assignedHolonId = (int)$assignedHolonId;
        $organizationRootHolonId = (int)$organizationRootHolonId;
        $range = self::normalizeRange($range);

        if ($assignedHolonId <= 0 || !isset($holonsById[$assignedHolonId])) {
            return ['type' => 'none', 'holonId' => 0];
        }

        switch ($range) {
            case self::RANGE_ORGANIZATION:
                return ['type' => 'organization', 'holonId' => 0];

            case self::RANGE_ORGANIZATION_ROOT:
                return $organizationRootHolonId > 0
                    ? ['type' => 'exact', 'holonId' => $organizationRootHolonId]
                    : ['type' => 'none', 'holonId' => 0];

            case self::RANGE_DIRECT_CHILDREN:
                if ((int)($holonsById[$assignedHolonId]['IDtypeholon'] ?? 0) !== 2) {
                    return ['type' => 'none', 'holonId' => 0];
                }
                return [
                    'type' => 'exact',
                    'holonIds' => self::collectCircleElementHolonIdsFromRows($assignedHolonId, $holonsById),
                ];

            case self::RANGE_DESCENDANTS:
                return [
                    'type' => 'subtree',
                    // Each child starts a subtree; the assigned element is excluded.
                    'holonIds' => self::collectCircleElementHolonIdsFromRows($assignedHolonId, $holonsById, true),
                ];

            case self::RANGE_PARENT_CIRCLE_DESCENDANTS:
            case self::RANGE_PARENT_CIRCLE_ELEMENTS:
                $parentId = self::resolveScopeParentIdFromRows($assignedHolonId, $holonsById) ?: $organizationRootHolonId;
                if ($parentId > 0) {
                    $includeDescendants = $range === self::RANGE_PARENT_CIRCLE_DESCENDANTS;
                    return [
                        'type' => $includeDescendants ? 'subtree' : 'exact',
                        // Start below the parent so it never receives descendant rights.
                        'holonIds' => self::collectCircleElementHolonIdsFromRows($parentId, $holonsById, $includeDescendants),
                    ];
                }
                return ['type' => 'none', 'holonId' => 0];

            case self::RANGE_PARENT_CIRCLE:
                $parentId = self::resolveScopeParentIdFromRows($assignedHolonId, $holonsById);
                if ($parentId > 0) {
                    return ['type' => 'exact', 'holonId' => $parentId];
                }
                return ['type' => 'exact', 'holonId' => $organizationRootHolonId];

            case self::RANGE_SELF:
            default:
                return ['type' => 'exact', 'holonId' => $assignedHolonId];
        }
    }

    public static function buildPermissionDebugForOrganization($userId, $organizationId, array $permissionKeys = [])
    {
        $userId = (int)$userId;
        $organizationId = (int)$organizationId;
        $debug = [
            'userId' => $userId,
            'organizationId' => $organizationId,
            'organizationRootHolonId' => 0,
            'organizationHolonIds' => [],
            'hasActiveOrganizationMembership' => false,
            'rawUserHolonRows' => [],
            'activeUserHolonRows' => [],
            'permissionAssignments' => [],
            'permissionSourceHolonIdsByAssignedHolonId' => [],
            'permissionSet' => [
                'cacheVersion' => self::PERMISSION_CACHE_VERSION,
                'userId' => $userId,
                'organizationId' => $organizationId,
                'definedPermissionKeys' => [],
                'permissions' => [],
            ],
        ];

        if ($userId <= 0 || $organizationId <= 0) {
            return $debug;
        }

        $organizationRootHolonId = self::resolveOrganizationRootHolonId($organizationId);
        $debug['organizationRootHolonId'] = $organizationRootHolonId;
        if ($organizationRootHolonId <= 0) {
            return $debug;
        }

        $holonsById = self::loadOrganizationHolonRows($organizationRootHolonId);
        $organizationHolonIds = array_keys($holonsById);
        $debug['organizationHolonIds'] = $organizationHolonIds;
        $debug['hasActiveOrganizationMembership'] = self::hasActiveUserOrganizationMembership($userId, $organizationId);

        $debug['rawUserHolonRows'] = \dbObject\UserHolon::fetchRawRowsForUserAndHolonIds($userId, $organizationHolonIds);
        $activeUserHolonRows = self::loadActiveUserHolonRowsForOrganization($userId, $organizationHolonIds, $organizationId, $organizationRootHolonId, $holonsById);
        $debug['activeUserHolonRows'] = $activeUserHolonRows;

        $permissionAssignments = self::loadPermissionAssignmentsForOrganization($organizationHolonIds, $permissionKeys);
        $debug['permissionAssignments'] = $permissionAssignments;

        foreach ($activeUserHolonRows as $membershipRow) {
            $assignedHolonId = (int)($membershipRow['IDholon'] ?? 0);
            if ($assignedHolonId <= 0) {
                continue;
            }

            $debug['permissionSourceHolonIdsByAssignedHolonId'][$assignedHolonId] = self::collectPermissionSourceHolonIds($assignedHolonId, $holonsById);
        }

        $debug['permissionSet'] = self::buildUserPermissionSetForOrganization($userId, $organizationId, $permissionKeys);
        return $debug;
    }

    public static function buildEffectivePermissionDetailsForOrganization($userId, $organizationId, array $permissionKeys = [], bool $extendedOnly = false, ?string $inspectionMode = null)
    {
        if ($inspectionMode !== null && !in_array($inspectionMode, ['normal', 'extended', 'all'], true)) {
            throw new \InvalidArgumentException('Invalid permission inspection mode.');
        }
        $userId = (int)$userId;
        $organizationId = (int)$organizationId;
        $details = [
            'cacheVersion' => self::PERMISSION_CACHE_VERSION,
            'userId' => $userId,
            'organizationId' => $organizationId,
            'adminOverrideActive' => false,
            'rows' => [],
        ];

        if ($userId <= 0 || $organizationId <= 0) {
            return $details;
        }

        if ($inspectionMode === null && !$extendedOnly && function_exists('commonUserHasAdminOverride') && \commonUserHasAdminOverride($userId, $organizationId)) {
            $details['adminOverrideActive'] = true;
            foreach (\dbObject\Permission::getEditorCatalog() as $permissionEntry) {
                $permissionKey = trim((string)($permissionEntry['key'] ?? ''));
                if ($permissionKey === '') {
                    continue;
                }

                if (count($permissionKeys) > 0 && !in_array($permissionKey, $permissionKeys, true)) {
                    continue;
                }

                $dedupeKey = implode('|', [$permissionKey, 'organization', '0', '0', '0', self::RANGE_ORGANIZATION]);
                $details['rows'][$dedupeKey] = [
                    'permissionKey' => $permissionKey,
                    'isContextual' => (bool)($permissionEntry['isContextual'] ?? true),
                    'scopeType' => 'organization',
                    'scopeHolonId' => 0,
                    'assignedHolonId' => 0,
                    'sourceHolonId' => 0,
                    'range' => self::RANGE_ORGANIZATION,
                ];
            }

            $details['rows'] = array_values($details['rows']);
            return $details;
        }

        $organizationRootHolonId = self::resolveOrganizationRootHolonId($organizationId);
        if ($organizationRootHolonId <= 0) {
            return $details;
        }

        $holonsById = self::loadOrganizationHolonRows($organizationRootHolonId);
        if (count($holonsById) === 0) {
            return $details;
        }

        $organizationHolonIds = array_keys($holonsById);
        $permissionAssignments = self::loadPermissionAssignmentsForOrganization($organizationHolonIds, $permissionKeys);
        if (count($permissionAssignments) === 0) {
            return $details;
        }

        $permissionContextualMap = \dbObject\Permission::getContextualMap(array_values(array_unique(array_map(static function ($assignmentRow) {
            return trim((string)($assignmentRow['permission_key'] ?? ''));
        }, $permissionAssignments))));
        $assignmentsByHolonId = [];
        foreach ($permissionAssignments as $assignmentRow) {
            $permissionHolonId = (int)($assignmentRow['IDholon'] ?? 0);
            $permissionKey = trim((string)($assignmentRow['permission_key'] ?? ''));
            if ($permissionHolonId <= 0 || $permissionKey === '') {
                continue;
            }

            if (!isset($assignmentsByHolonId[$permissionHolonId])) {
                $assignmentsByHolonId[$permissionHolonId] = [];
            }

            $assignmentsByHolonId[$permissionHolonId][] = [
                'permission_key' => $permissionKey,
                'range' => self::normalizeRange($assignmentRow['range'] ?? ''),
                'member_type' => self::normalizeMemberType($assignmentRow['member_type'] ?? self::MEMBER_TYPE_MEMBER),
                'is_contextual' => (bool)($permissionContextualMap[$permissionKey] ?? true),
                'is_extended' => !empty($assignmentRow['is_extended']),
            ];
        }

        if (count($assignmentsByHolonId) === 0) {
            return $details;
        }

        $activeUserHolonRows = self::loadActiveUserHolonRowsForOrganization($userId, $organizationHolonIds, $organizationId, $organizationRootHolonId, $holonsById);
        foreach ($activeUserHolonRows as $membershipRow) {
            $assignedHolonId = (int)($membershipRow['IDholon'] ?? 0);
            if ($assignedHolonId <= 0 || !isset($holonsById[$assignedHolonId])) {
                continue;
            }

            $permissionSourceHolonIds = self::collectPermissionSourceHolonIds($assignedHolonId, $holonsById);
            foreach ($permissionSourceHolonIds as $permissionSourceHolonId) {
                if (empty($assignmentsByHolonId[$permissionSourceHolonId])) {
                    continue;
                }

                foreach ($assignmentsByHolonId[$permissionSourceHolonId] as $assignment) {
                    if ($assignment['member_type'] === self::MEMBER_TYPE_COLLECTIVE) {
                        continue;
                    }
                    if ($assignment['member_type'] === self::MEMBER_TYPE_ADMIN && empty($membershipRow['is_admin'])) {
                        continue;
                    }

                    if ($inspectionMode !== null) {
                        if (($inspectionMode === 'normal' && !empty($assignment['is_extended']))
                            || ($inspectionMode === 'extended' && empty($assignment['is_extended']))) continue;
                    } elseif ($extendedOnly ? empty($assignment['is_extended'])
                        : (!empty($assignment['is_extended']) && !self::extendedAuthoritiesActive($userId, $organizationId))) continue;

                    $permissionKey = trim((string)($assignment['permission_key'] ?? ''));
                    if ($permissionKey === '') {
                        continue;
                    }

                    if (!empty($permissionKeys) && !in_array($permissionKey, $permissionKeys, true)) {
                        continue;
                    }

                    if (!empty($assignment['is_contextual'])) {
                        $resolvedScope = self::resolveRangeScopeForAssignedHolon(
                            $assignedHolonId,
                            $assignment['range'] ?? self::RANGE_SELF,
                            $holonsById,
                            $organizationRootHolonId
                        );
                    } else {
                        $resolvedScope = [
                            'type' => 'organization',
                            'holonId' => 0,
                        ];
                    }

                    $scopeType = (string)($resolvedScope['type'] ?? 'none');
                    if ($scopeType === 'none') {
                        continue;
                    }
                    $scopeHolonIds = $scopeType === 'organization'
                        ? [0]
                        : array_values(array_filter(array_map('intval', $resolvedScope['holonIds'] ?? [$resolvedScope['holonId'] ?? 0])));
                    foreach ($scopeHolonIds as $scopeHolonId) {
                        $dedupeKey = implode('|', [
                            $permissionKey,
                            $scopeType,
                            (string)$scopeHolonId,
                            (string)$assignedHolonId,
                            (string)$permissionSourceHolonId,
                            (string)($assignment['range'] ?? self::RANGE_SELF),
                        ]);
                        if ($inspectionMode !== null) {
                            $dedupeKey .= '|' . $assignment['member_type'] . '|' . (int)$assignment['is_extended'];
                        }
                        $details['rows'][$dedupeKey] = [
                            'permissionKey' => $permissionKey,
                            'isContextual' => !empty($assignment['is_contextual']),
                            'scopeType' => $scopeType,
                            'scopeHolonId' => $scopeHolonId,
                            'assignedHolonId' => $assignedHolonId,
                            'sourceHolonId' => (int)$permissionSourceHolonId,
                            'range' => (string)($assignment['range'] ?? self::RANGE_SELF),
                        ];
                        if ($inspectionMode !== null) {
                            $details['rows'][$dedupeKey] += [
                                'memberType' => $assignment['member_type'],
                                'isExtended' => (bool)$assignment['is_extended'],
                                'origin' => 'assignment',
                                'fallbackPermissionKey' => null,
                            ];
                        }
                    }
                }
            }
        }

        $details['rows'] = array_values($details['rows']);
        return $details;
    }

    /** Explain configured rights without activating a mode or impersonating the subject.
     * Unconfigured keys follow the same defaults as userHasPermissionForHolonContext().
     * A configured collective/extended-only right is NOT an unconfigured right.
     */
    public static function inspectUserPermissionsForOrganization(int $userId, int $organizationId, array $permissionKeys, string $mode = 'normal'): array
    {
        if (!in_array($mode, ['normal', 'extended', 'all'], true)) {
            throw new \InvalidArgumentException('Invalid permission inspection mode.');
        }
        if (!self::hasActiveUserOrganizationMembership($userId, $organizationId)) return [];
        $rootId = self::resolveOrganizationRootHolonId($organizationId);
        $holons = $rootId > 0 ? self::loadOrganizationHolonRows($rootId) : [];
        if (!$holons) return [];
        $keys = self::inspectionPermissionKeys($permissionKeys);
        $configured = array_fill_keys(array_column(self::loadPermissionAssignmentsForOrganization(array_keys($holons), $keys), 'permission_key'), true);
        $rows = self::buildEffectivePermissionDetailsForOrganization($userId, $organizationId, $keys, false, $mode)['rows'];
        return self::completeInspectionRows($permissionKeys, $mode, $configured, $rows);
    }

    private static function inspectionPermissionKeys(array $permissionKeys): array
    {
        $keys = $permissionKeys;
        foreach ($permissionKeys as $key) {
            $fallback = Permission::getUnconfiguredFallbackPermissionKey($key);
            if ($fallback !== null) $keys[] = $fallback;
        }
        return array_values(array_unique($keys));
    }

    /** Shared defaults and fallback explanations for person and target-space inspection. */
    private static function completeInspectionRows(array $permissionKeys, string $mode, array $configured, array $rows): array
    {
        $keys = self::inspectionPermissionKeys($permissionKeys);
        $byKey = [];
        foreach ($rows as $row) $byKey[$row['permissionKey']][] = $row;
        $contextual = Permission::getContextualMap($keys);
        foreach ($keys as $key) {
            if (isset($configured[$key]) || Permission::getUnconfiguredFallbackPermissionKey($key) !== null
                || Permission::requiresExplicitAssignment($key) || $mode === 'extended') continue;
            $byKey[$key][] = ['permissionKey' => $key, 'isContextual' => (bool)($contextual[$key] ?? true),
                'scopeType' => 'organization', 'scopeHolonId' => 0, 'assignedHolonId' => 0, 'sourceHolonId' => 0,
                'range' => self::RANGE_ORGANIZATION, 'memberType' => self::MEMBER_TYPE_MEMBER,
                'isExtended' => false, 'origin' => 'default_membership', 'fallbackPermissionKey' => null];
        }
        $result = [];
        foreach ($permissionKeys as $key) {
            $fallback = Permission::getUnconfiguredFallbackPermissionKey($key);
            if (!isset($configured[$key]) && $fallback !== null) {
                foreach ($byKey[$fallback] ?? [] as $row) {
                    $row['permissionKey'] = $key;
                    $row['fallbackPermissionKey'] = $fallback;
                    $result[] = $row;
                }
            } else {
                array_push($result, ...($byKey[$key] ?? []));
            }
        }
        usort($result, static fn(array $a, array $b): int =>
            [$a['permissionKey'], $a['assignedHolonId'], $a['sourceHolonId'], $a['memberType'], $a['isExtended'], $a['range'], $a['scopeType'], $a['scopeHolonId']]
            <=> [$b['permissionKey'], $b['assignedHolonId'], $b['sourceHolonId'], $b['memberType'], $b['isExtended'], $b['range'], $b['scopeType'], $b['scopeHolonId']]);
        return $result;
    }

    /** Find configurations whose resolved range covers the target, independently of role occupancy.
     * Member/admin are eligibility profiles here, not evidence that a person holds the right.
     * Callers must check visibility of the target, assigned holon and configuration source.
     */
    public static function inspectPermissionsForHolonContext(int $organizationId, int $contextId, array $permissionKeys, string $mode = 'normal'): array
    {
        if (!in_array($mode, ['normal', 'extended', 'all'], true)) throw new \InvalidArgumentException('Invalid permission inspection mode.');
        $rootId = self::resolveOrganizationRootHolonId($organizationId);
        $holons = $rootId > 0 ? self::loadOrganizationHolonRows($rootId) : [];
        if (!$holons || $contextId < 0 || ($contextId > 0 && !isset($holons[$contextId]))) return [];
        $keys = self::inspectionPermissionKeys($permissionKeys);
        $assignments = self::loadPermissionAssignmentsForOrganization(array_keys($holons), $keys);
        $configured = array_fill_keys(array_column($assignments, 'permission_key'), true);
        $contextual = Permission::getContextualMap($keys);
        $bySource = [];
        foreach ($assignments as $assignment) $bySource[(int)$assignment['IDholon']][] = $assignment;
        $ancestors = $contextId > 0 ? self::collectAncestorChainHolonIds($contextId, $holons) : [];
        $rows = [];
        foreach ($holons as $assignedId => $holon) {
            // Templates supply configuration through their instances, not fictitious role holders.
            if ($assignedId !== $rootId && trim((string)$holon['templatename']) !== '') continue;
            foreach (self::collectPermissionSourceHolonIds($assignedId, $holons) as $sourceId) {
                foreach ($bySource[$sourceId] ?? [] as $assignment) {
                    $profile = self::normalizeMemberType($assignment['member_type'] ?? '');
                    $extended = !empty($assignment['is_extended']);
                    if ($profile === self::MEMBER_TYPE_COLLECTIVE || ($mode === 'normal' && $extended)
                        || ($mode === 'extended' && !$extended)) continue;
                    $key = $assignment['permission_key'];
                    $isContextual = (bool)($contextual[$key] ?? true);
                    $range = self::normalizeRange($assignment['range']);
                    $scope = $isContextual ? self::resolveRangeScopeForAssignedHolon($assignedId, $range, $holons, $rootId)
                        : ['type' => 'organization', 'holonId' => 0];
                    $scopeIds = $scope['holonIds'] ?? [$scope['holonId'] ?? 0];
                    $covers = $scope['type'] === 'organization'
                        || ($scope['type'] === 'exact' && in_array($contextId, $scopeIds, true))
                        || ($scope['type'] === 'subtree' && array_intersect($ancestors, $scopeIds));
                    if (!$covers) continue;
                    $rows[] = ['permissionKey' => $key, 'isContextual' => $isContextual,
                        'scopeType' => $scope['type'] === 'organization' ? 'organization' : 'exact', 'scopeHolonId' => $contextId,
                        'assignedHolonId' => $assignedId, 'sourceHolonId' => $sourceId, 'range' => $range,
                        'memberType' => $profile, 'isExtended' => $extended, 'origin' => 'assignment', 'fallbackPermissionKey' => null];
                }
            }
        }
        return self::completeInspectionRows($permissionKeys, $mode, $configured, $rows);
    }

    /** Internal identifiers only: callers must apply viewer access checks before serialization. */
    public static function permissionInspectionContextIds(int $organizationId, array $row, ?int $contextId = null): array
    {
        $rootId = self::resolveOrganizationRootHolonId($organizationId);
        $holons = $rootId > 0 ? self::loadOrganizationHolonRows($rootId) : [];
        $candidates = $contextId !== null ? [$contextId] : [0, ...array_keys($holons)];
        $ids = [];
        foreach ($candidates as $id) {
            if ($id !== 0 && !isset($holons[$id])) continue;
            if ($row['scopeType'] === 'organization'
                || ($row['scopeType'] === 'exact' && $id === (int)$row['scopeHolonId'])
                || ($row['scopeType'] === 'subtree' && $id > 0
                    && in_array((int)$row['scopeHolonId'], self::collectAncestorChainHolonIds($id, $holons), true))) {
                $ids[] = $id;
            }
        }
        sort($ids, SORT_NUMERIC);
        return $ids;
    }

    protected static function extendedAuthoritiesActive(int $userId, int $organizationId): bool
    {
        return function_exists('commonCurrentUserIsExtendedAuthoritiesEnabled')
            && $userId === (int)\commonGetCurrentUserId()
            && \commonCurrentUserIsExtendedAuthoritiesEnabled($organizationId);
    }

    public static function userHasExtendedAuthorities(int $userId, int $organizationId): bool
    {
        return self::memoizeRead([__FUNCTION__, $userId, $organizationId], static function () use ($userId, $organizationId) {
            $details = self::buildEffectivePermissionDetailsForOrganization($userId, $organizationId, [], true);
            return !empty($details['rows']);
        });
    }

    protected static function addProspectiveChild(array &$holonsById, int $parentHolonId): void
    {
        // This row exists only in the local scope resolver, never in persistence.
        if (isset($holonsById[$parentHolonId])) {
            $holonsById[PHP_INT_MAX] = [
                'id' => PHP_INT_MAX,
                'IDholon_parent' => $parentHolonId,
                'IDtypeholon' => 1,
                'IDholon_template' => 0,
                'active' => true,
            ];
        }
    }

    public static function buildUserPermissionSetForOrganization($userId, $organizationId, array $permissionKeys = [], int $creationParentHolonId = 0)
    {
        // Keep keys, user and organization isolated; bypass the cross-request session cache.
        $permissionKeys = array_values(array_unique(array_map('strval', $permissionKeys)));
        sort($permissionKeys);
        $adminOverride = function_exists('commonUserHasAdminOverride')
            && \commonUserHasAdminOverride((int)$userId, (int)$organizationId);
        return self::memoizeRead([__FUNCTION__, (int)$userId, (int)$organizationId, $permissionKeys, $adminOverride, self::extendedAuthoritiesActive((int)$userId, (int)$organizationId), $creationParentHolonId],
            static fn () => self::loadUserPermissionSetForOrganization($userId, $organizationId, $permissionKeys, $creationParentHolonId));
    }

    protected static function loadUserPermissionSetForOrganization($userId, $organizationId, array $permissionKeys = [], int $creationParentHolonId = 0)
    {
        $userId = (int)$userId;
        $organizationId = (int)$organizationId;
        $permissionSet = [
            'cacheVersion' => self::PERMISSION_CACHE_VERSION,
            'extendedAuthoritiesActive' => self::extendedAuthoritiesActive($userId, $organizationId),
            'userId' => $userId,
            'organizationId' => $organizationId,
            'definedPermissionKeys' => [],
            'permissions' => [],
        ];

        if ($userId <= 0 || $organizationId <= 0) {
            return $permissionSet;
        }

        if (function_exists('commonUserHasAdminOverride') && \commonUserHasAdminOverride($userId, $organizationId)) {
            foreach ($permissionKeys as $permissionKey) {
                $permissionKey = trim((string)$permissionKey);
                if ($permissionKey === '') {
                    continue;
                }
                $permissionSet['definedPermissionKeys'][$permissionKey] = true;
                $permissionSet['permissions'][$permissionKey] = [
                    'exact' => [],
                    'subtree' => [],
                    'organization' => true,
                ];
            }
            return $permissionSet;
        }

        $organizationRootHolonId = self::resolveOrganizationRootHolonId($organizationId);
        if ($organizationRootHolonId <= 0) {
            return $permissionSet;
        }

        $holonsById = self::loadOrganizationHolonRows($organizationRootHolonId);
        if (count($holonsById) === 0) {
            return $permissionSet;
        }

        $organizationHolonIds = array_keys($holonsById);

        $permissionAssignments = self::loadPermissionAssignmentsForOrganization($organizationHolonIds, $permissionKeys);
        if (count($permissionAssignments) === 0) {
            return $permissionSet;
        }

        $assignmentsByHolonId = [];
        $definedPermissionKeys = [];
        $permissionContextualMap = \dbObject\Permission::getContextualMap(array_values(array_unique(array_map(static function ($assignmentRow) {
            return trim((string)($assignmentRow['permission_key'] ?? ''));
        }, $permissionAssignments))));
        foreach ($permissionAssignments as $assignmentRow) {
            $permissionHolonId = (int)($assignmentRow['IDholon'] ?? 0);
            $permissionKey = trim((string)($assignmentRow['permission_key'] ?? ''));
            if ($permissionHolonId <= 0 || $permissionKey === '') {
                continue;
            }

            $definedPermissionKeys[$permissionKey] = true;

            if (!isset($assignmentsByHolonId[$permissionHolonId])) {
                $assignmentsByHolonId[$permissionHolonId] = [];
            }

            $assignmentsByHolonId[$permissionHolonId][] = [
                'permission_key' => $permissionKey,
                'range' => self::normalizeRange($assignmentRow['range'] ?? ''),
                'member_type' => self::normalizeMemberType($assignmentRow['member_type'] ?? self::MEMBER_TYPE_MEMBER),
                'is_contextual' => (bool)($permissionContextualMap[$permissionKey] ?? true),
                'is_extended' => !empty($assignmentRow['is_extended']),
            ];
        }

        if (count($assignmentsByHolonId) === 0) {
            return $permissionSet;
        }

        $permissionSet['definedPermissionKeys'] = $definedPermissionKeys;

        $activeUserHolonRows = self::loadActiveUserHolonRowsForOrganization($userId, $organizationHolonIds, $organizationId, $organizationRootHolonId, $holonsById);
        self::addProspectiveChild($holonsById, $creationParentHolonId);
        foreach ($activeUserHolonRows as $membershipRow) {
            $assignedHolonId = (int)($membershipRow['IDholon'] ?? 0);
            if ($assignedHolonId <= 0 || !isset($holonsById[$assignedHolonId])) {
                continue;
            }

            $permissionSourceHolonIds = self::collectPermissionSourceHolonIds($assignedHolonId, $holonsById);
            foreach ($permissionSourceHolonIds as $permissionSourceHolonId) {
                if (empty($assignmentsByHolonId[$permissionSourceHolonId])) {
                    continue;
                }

                foreach ($assignmentsByHolonId[$permissionSourceHolonId] as $assignment) {
                    if ($assignment['member_type'] === self::MEMBER_TYPE_COLLECTIVE) {
                        continue;
                    }
                    if ($assignment['member_type'] === self::MEMBER_TYPE_ADMIN && empty($membershipRow['is_admin'])) {
                        continue;
                    }

                    if (!empty($assignment['is_extended']) && !$permissionSet['extendedAuthoritiesActive']) continue;

                    $permissionKey = trim((string)($assignment['permission_key'] ?? ''));
                    if ($permissionKey === '') {
                        continue;
                    }

                    if (empty($assignment['is_contextual'])) {
                        if (!isset($permissionSet['permissions'][$permissionKey])) {
                            $permissionSet['permissions'][$permissionKey] = [
                                'exact' => [],
                                'subtree' => [],
                                'organization' => false,
                            ];
                        }

                        $permissionSet['permissions'][$permissionKey]['organization'] = true;
                        continue;
                    }

                    $resolvedScope = self::resolveRangeScopeForAssignedHolon(
                        $assignedHolonId,
                        $assignment['range'] ?? self::RANGE_SELF,
                        $holonsById,
                        $organizationRootHolonId
                    );
                    self::applyResolvedScopeToPermissionSet(
                        $permissionSet,
                        $permissionKey,
                        $resolvedScope
                    );
                }
            }
        }

        return $permissionSet;
    }

    /**
     * Builds the permissions held by a collective itself. This is distinct
     * from the permissions a person receives through their memberships.
     */
    public static function buildHolonCollectivePermissionSetForOrganization($organizationId, $collectiveHolonId, array $permissionKeys = [], int $creationParentHolonId = 0)
    {
        return self::memoizeRead([__FUNCTION__, (int)$organizationId, (int)$collectiveHolonId, $permissionKeys, $creationParentHolonId], static function () use ($organizationId, $collectiveHolonId, $permissionKeys, $creationParentHolonId) {
            $organizationId = (int)$organizationId;
            $collectiveHolonId = (int)$collectiveHolonId;
            $permissionSet = [
                'cacheVersion' => self::PERMISSION_CACHE_VERSION,
                'organizationId' => $organizationId,
                'collectiveHolonId' => $collectiveHolonId,
                'definedPermissionKeys' => [],
                'permissions' => [],
            ];

            if ($organizationId <= 0 || $collectiveHolonId <= 0) {
                return $permissionSet;
            }

            $organizationRootHolonId = self::resolveOrganizationRootHolonId($organizationId);
            if ($organizationRootHolonId <= 0) {
                return $permissionSet;
            }

            $holonsById = self::loadOrganizationHolonRows($organizationRootHolonId);
            if (!isset($holonsById[$collectiveHolonId])) {
                return $permissionSet;
            }

            $permissionAssignments = self::loadPermissionAssignmentsForOrganization(
                array_keys($holonsById),
                $permissionKeys
            );
            if (!is_array($permissionAssignments) || count($permissionAssignments) === 0) {
                return $permissionSet;
            }

            $permissionContextualMap = \dbObject\Permission::getContextualMap(array_values(array_unique(array_filter(array_map(static function ($assignmentRow) {
                return trim((string)($assignmentRow['permission_key'] ?? ''));
            }, $permissionAssignments)))));
            $sourceHolonIds = array_fill_keys(
                self::collectPermissionSourceHolonIds($collectiveHolonId, $holonsById),
                true
            );
            self::addProspectiveChild($holonsById, $creationParentHolonId);

            foreach ($permissionAssignments as $assignmentRow) {
                $permissionSourceHolonId = (int)($assignmentRow['IDholon'] ?? 0);
                $permissionKey = trim((string)($assignmentRow['permission_key'] ?? ''));
                if ($permissionKey === ''
                    || !isset($sourceHolonIds[$permissionSourceHolonId])
                    || self::normalizeMemberType($assignmentRow['member_type'] ?? '') !== self::MEMBER_TYPE_COLLECTIVE) {
                    continue;
                }

                $permissionSet['definedPermissionKeys'][$permissionKey] = true;
                if (empty($permissionContextualMap[$permissionKey])) {
                    if (!isset($permissionSet['permissions'][$permissionKey])) {
                        $permissionSet['permissions'][$permissionKey] = [
                            'exact' => [],
                            'subtree' => [],
                            'organization' => false,
                        ];
                    }
                    $permissionSet['permissions'][$permissionKey]['organization'] = true;
                    continue;
                }

                self::applyResolvedScopeToPermissionSet(
                    $permissionSet,
                    $permissionKey,
                    self::resolveRangeScopeForAssignedHolon(
                        $collectiveHolonId,
                        $assignmentRow['range'] ?? self::RANGE_SELF,
                        $holonsById,
                        $organizationRootHolonId
                    )
                );
            }

            return $permissionSet;
        });
    }

    public static function isPermissionConfiguredForOrganization(int $organizationId, string $permissionKey): bool
    {
        $rootId = self::resolveOrganizationRootHolonId($organizationId);
        $holons = $rootId > 0 ? self::loadOrganizationHolonRows($rootId) : [];
        return $holons && count(self::loadPermissionAssignmentsForOrganization(array_keys($holons), [$permissionKey])) > 0;
    }

    public static function holonHasCollectivePermissionForHolonContext($organizationId, $collectiveHolonId, $permissionKey, $contextHolonId, bool $creatingHolon = false)
    {
        $organizationId = (int)$organizationId;
        $collectiveHolonId = (int)$collectiveHolonId;
        $contextHolonId = (int)$contextHolonId;
        $permissionKey = trim((string)$permissionKey);
        if ($organizationId <= 0 || $collectiveHolonId <= 0 || $contextHolonId <= 0 || $permissionKey === '') {
            return false;
        }

        $fallback = Permission::getUnconfiguredFallbackPermissionKey($permissionKey, $creatingHolon);
        if ($fallback !== null && !self::isPermissionConfiguredForOrganization($organizationId, $permissionKey)) {
            return self::holonHasCollectivePermissionForHolonContext($organizationId, $collectiveHolonId, $fallback, $contextHolonId);
        }

        $permissionSet = self::buildHolonCollectivePermissionSetForOrganization(
            $organizationId,
            $collectiveHolonId,
            [$permissionKey],
            $creatingHolon ? $contextHolonId : 0
        );
        $scope = $permissionSet['permissions'][$permissionKey] ?? null;
        if (!is_array($scope)) {
            return false;
        }
        $targetHolonId = $creatingHolon ? PHP_INT_MAX : $contextHolonId;
        if (!empty($scope['organization']) || !empty($scope['exact'][$targetHolonId]) || !empty($scope['subtree'][$targetHolonId])) {
            return true;
        }
        if (empty($scope['subtree'])) {
            return false;
        }

        $organizationRootHolonId = self::resolveOrganizationRootHolonId($organizationId);
        $holonsById = $organizationRootHolonId > 0
            ? self::loadOrganizationHolonRows($organizationRootHolonId)
            : [];
        if (!isset($holonsById[$contextHolonId])) {
            return false;
        }
        foreach (self::collectAncestorChainHolonIds($contextHolonId, $holonsById) as $ancestorHolonId) {
            if (!empty($scope['subtree'][$ancestorHolonId])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Builds the collective permissions reachable through a user's active
     * holon memberships. These grants must only be consumed by a trusted,
     * short-lived execution context (such as a meeting secretary).
     */
    public static function buildUserCollectivePermissionSetForOrganization($userId, $organizationId, array $permissionKeys = [])
    {
        $userId = (int)$userId;
        $organizationId = (int)$organizationId;
        $permissionSet = [
            'cacheVersion' => self::PERMISSION_CACHE_VERSION,
            'userId' => $userId,
            'organizationId' => $organizationId,
            'definedPermissionKeys' => [],
            'permissions' => [],
        ];

        if ($userId <= 0 || $organizationId <= 0) {
            return $permissionSet;
        }

        $organizationRootHolonId = self::resolveOrganizationRootHolonId($organizationId);
        if ($organizationRootHolonId <= 0) {
            return $permissionSet;
        }

        $holonsById = self::loadOrganizationHolonRows($organizationRootHolonId);
        if (count($holonsById) === 0) {
            return $permissionSet;
        }

        $permissionAssignments = self::loadPermissionAssignmentsForOrganization(array_keys($holonsById), $permissionKeys);
        if (count($permissionAssignments) === 0) {
            return $permissionSet;
        }

        $permissionContextualMap = \dbObject\Permission::getContextualMap(array_values(array_unique(array_filter(array_map(static function ($assignmentRow) {
            return trim((string)($assignmentRow['permission_key'] ?? ''));
        }, $permissionAssignments)))));

        $assignmentsByHolonId = [];
        foreach ($permissionAssignments as $assignmentRow) {
            $permissionKey = trim((string)($assignmentRow['permission_key'] ?? ''));
            $sourceHolonId = (int)($assignmentRow['IDholon'] ?? 0);
            if ($permissionKey === '' || $sourceHolonId <= 0 || !isset($holonsById[$sourceHolonId])) {
                continue;
            }

            if (!isset($assignmentsByHolonId[$sourceHolonId])) {
                $assignmentsByHolonId[$sourceHolonId] = [];
            }
            $assignmentsByHolonId[$sourceHolonId][] = [
                'permission_key' => $permissionKey,
                'range' => self::normalizeRange($assignmentRow['range'] ?? ''),
                'member_type' => self::normalizeMemberType($assignmentRow['member_type'] ?? ''),
                'is_contextual' => (bool)($permissionContextualMap[$permissionKey] ?? true),
            ];
        }

        $activeUserHolonRows = self::loadActiveUserHolonRowsForOrganization(
            $userId,
            array_keys($holonsById),
            $organizationId,
            $organizationRootHolonId,
            $holonsById
        );
        foreach ($activeUserHolonRows as $membershipRow) {
            $assignedHolonId = (int)($membershipRow['IDholon'] ?? 0);
            if ($assignedHolonId <= 0 || !isset($holonsById[$assignedHolonId])) {
                continue;
            }

            foreach (self::collectPermissionSourceHolonIds($assignedHolonId, $holonsById) as $sourceHolonId) {
                foreach ($assignmentsByHolonId[$sourceHolonId] ?? [] as $assignment) {
                    if ($assignment['member_type'] !== self::MEMBER_TYPE_COLLECTIVE) {
                        continue;
                    }

                    $permissionKey = (string)$assignment['permission_key'];
                    if (!empty($permissionKeys) && !in_array($permissionKey, $permissionKeys, true)) {
                        continue;
                    }

                    $permissionSet['definedPermissionKeys'][$permissionKey] = true;
                    if (empty($assignment['is_contextual'])) {
                        if (!isset($permissionSet['permissions'][$permissionKey])) {
                            $permissionSet['permissions'][$permissionKey] = [
                                'exact' => [],
                                'subtree' => [],
                                'organization' => false,
                            ];
                        }
                        $permissionSet['permissions'][$permissionKey]['organization'] = true;
                        continue;
                    }

                    $resolvedScope = self::resolveRangeScopeForAssignedHolon(
                        $assignedHolonId,
                        $assignment['range'],
                        $holonsById,
                        $organizationRootHolonId
                    );
                    self::applyResolvedScopeToPermissionSet($permissionSet, $permissionKey, $resolvedScope);
                }
            }
        }

        return $permissionSet;
    }

    public static function userHasCollectivePermissionForHolonContext($userId, $organizationId, $permissionKey, $contextHolonId)
    {
        $userId = (int)$userId;
        $organizationId = (int)$organizationId;
        $permissionKey = trim((string)$permissionKey);
        $contextHolonId = (int)$contextHolonId;
        if ($userId <= 0 || $organizationId <= 0 || $permissionKey === '' || $contextHolonId <= 0) {
            return false;
        }

        $fallback = Permission::getUnconfiguredFallbackPermissionKey($permissionKey);
        if ($fallback !== null && !self::isPermissionConfiguredForOrganization($organizationId, $permissionKey)) {
            return self::userHasCollectivePermissionForHolonContext($userId, $organizationId, $fallback, $contextHolonId);
        }

        $permissionSet = self::buildUserCollectivePermissionSetForOrganization($userId, $organizationId, [$permissionKey]);
        $scope = $permissionSet['permissions'][$permissionKey] ?? null;
        if (!is_array($scope)) {
            return false;
        }
        if (!empty($scope['organization']) || !empty($scope['exact'][$contextHolonId])) {
            return true;
        }
        if (empty($scope['subtree'])) {
            return false;
        }

        $contextHolon = new \dbObject\Holon();
        if (!$contextHolon->load($contextHolonId)) {
            return false;
        }
        $contextOrganizationId = (int)$contextHolon->get('IDorganization');
        if ($contextOrganizationId <= 0) {
            $rootHolon = new \dbObject\Holon();
            if ($rootHolon->load((int)$contextHolon->get('IDholon_org'))) {
                $contextOrganizationId = (int)$rootHolon->get('IDorganization');
            }
        }
        if ($contextOrganizationId !== $organizationId) {
            return false;
        }

        foreach (array_keys($scope['subtree']) as $rootHolonId) {
            if ($contextHolon->isDescendantOf((int)$rootHolonId, true)) {
                return true;
            }
        }

        return false;
    }

    public static function userHasPermissionForHolonContext($userId, $organizationId, $permissionKey, $contextHolonId, bool $creatingHolon = false)
    {
        $userId = (int)$userId;
        $organizationId = (int)$organizationId;
        $permissionKey = trim((string)$permissionKey);
        $contextHolonId = (int)$contextHolonId;

        if ($userId <= 0 || $organizationId <= 0 || $permissionKey === '') {
            return false;
        }

        // Rendering may reuse the validated session set. Writes and prospective child checks stay fresh.
        if (!$creatingHolon && self::isReadOnlyMemoizationEnabled() && function_exists('commonCurrentUserHasPermission')
            && $userId === (int)\commonGetCurrentUserId()) {
            return \commonCurrentUserHasPermission($permissionKey, $contextHolonId > 0 ? $contextHolonId : null, $organizationId);
        }
        $permissionSet = self::buildUserPermissionSetForOrganization($userId, $organizationId, [$permissionKey], $creatingHolon ? $contextHolonId : 0);
        if (empty($permissionSet['definedPermissionKeys'][$permissionKey])) {
            $fallback = Permission::getUnconfiguredFallbackPermissionKey($permissionKey, $creatingHolon);
            if ($fallback !== null) {
                return self::userHasPermissionForHolonContext($userId, $organizationId, $fallback, $contextHolonId);
            }
            if (Permission::requiresExplicitAssignment($permissionKey)) {
                return false;
            }
            // An unconfigured permission is open to organization members.
            return self::hasActiveUserOrganizationMembership($userId, $organizationId);
        }

        return self::userPermissionSetAllowsContext($permissionSet, $organizationId, $permissionKey, $contextHolonId, $creatingHolon);
    }

    /** Read-only pickers may reuse the current user's validated session snapshot. */
    public static function filterUserAllowedHolonIds(int $userId, int $organizationId, string $permissionKey, array $holonIds, bool $useSessionCache = false): array
    {
        $permissionKey = trim($permissionKey);
        $holonIds = array_values(array_unique(array_filter(array_map('intval', $holonIds), static fn(int $id): bool => $id > 0)));
        if ($userId <= 0 || $organizationId <= 0 || $permissionKey === '' || !$holonIds) { return []; }
        $permissionSet = $useSessionCache && function_exists('commonGetCurrentUserOrganizationPermissionSet')
            && $userId === (int)\commonGetCurrentUserId()
            ? \commonGetCurrentUserOrganizationPermissionSet($organizationId)
            : self::buildUserPermissionSetForOrganization($userId, $organizationId, [$permissionKey]);
        if (empty($permissionSet['definedPermissionKeys'][$permissionKey])) {
            $fallback = Permission::getUnconfiguredFallbackPermissionKey($permissionKey);
            if ($fallback !== null) {
                return self::filterUserAllowedHolonIds($userId, $organizationId, $fallback, $holonIds, $useSessionCache);
            }
            return !Permission::requiresExplicitAssignment($permissionKey) && self::hasActiveUserOrganizationMembership($userId, $organizationId)
                ? $holonIds : [];
        }
        return array_values(array_filter($holonIds, static fn(int $id): bool =>
            self::userPermissionSetAllowsContext($permissionSet, $organizationId, $permissionKey, $id)));
    }

    private static function userPermissionSetAllowsContext(array $permissionSet, int $organizationId, string $permissionKey, int $contextHolonId, bool $creatingHolon = false): bool
    {
        $scope = $permissionSet['permissions'][$permissionKey] ?? null;
        if (!is_array($scope)) { return false; }
        if (!empty($scope['organization'])) {
            return true;
        }

        if ($contextHolonId <= 0) {
            return false;
        }

        $targetHolonId = $creatingHolon ? PHP_INT_MAX : $contextHolonId;
        if (!empty($scope['exact'][$targetHolonId]) || !empty($scope['subtree'][$targetHolonId])) {
            return true;
        }

        if (empty($scope['subtree'])) {
            return false;
        }

        $contextHolon = new \dbObject\Holon();
        if (!$contextHolon->load($contextHolonId)) {
            return false;
        }

        $contextOrganizationId = (int)$contextHolon->get('IDorganization');
        if ($contextOrganizationId <= 0) {
            $rootHolonId = (int)$contextHolon->get('IDholon_org');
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

        foreach (array_keys($scope['subtree']) as $rootHolonId) {
            if ($contextHolon->isDescendantOf((int)$rootHolonId, true)) {
                return true;
            }
        }

        return false;
    }

    public static function saveAssignment($holonId, $permissionId, $range)
    {
        $holonId = (int)$holonId;
        $permissionId = (int)$permissionId;

        if ($holonId <= 0 || $permissionId <= 0) {
            return false;
        }

        $permission = new \dbObject\Permission();
        if ($permission->load($permissionId) && !$permission->isContextual()) {
            $range = self::RANGE_ORGANIZATION;
        } else {
            $range = self::normalizeRange($range);
        }

        $existing = self::findByHolonAndPermission($holonId, $permissionId, $range);
        $item = $existing instanceof self ? $existing : new self();
        $item->set('IDholon', $holonId);
        $item->set('IDpermission', $permissionId);
        $item->set('range', $range);
        $result = $item->save();

        return !empty($result['status']) ? $item : false;
    }

    public function getNormalizedRange()
    {
        return self::normalizeRange($this->get('range'));
    }

    public function getRangeLabel()
    {
        $labels = self::getRangeLabels();
        $range = $this->getNormalizedRange();
        return $labels[$range] ?? $labels[self::RANGE_SELF];
    }
}

?>

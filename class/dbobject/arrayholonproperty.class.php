<?php
	namespace dbObject;

	class ArrayHolonProperty extends ArrayDbObject
	{
		protected const GROUP_CONCAT_MAX_LEN = 16777215;
		// Same distinction as Holon::isCrossLinkRow, with r the role and s its source.
		private const CROSS_LINK_CONDITION = "r.IDtypeholon = 1 AND r.visible = 1 AND TRIM(COALESCE(r.templatename, '')) = ''
			AND s.IDtypeholon IN (1, 2) AND s.visible = 1 AND TRIM(COALESCE(s.templatename, '')) = ''";
		private static ?\WeakMap $configuredConnections = null;
		
		public static function objectName() {
			return "\dbObject\HolonProperty";
		}

		protected function ensureSessionGroupConcatCapacity()
		{
			$pdo = DbObject::getPdo();
			if (!$pdo instanceof \PDO) return;
			self::$configuredConnections ??= new \WeakMap();
			if (isset(self::$configuredConnections[$pdo])) return;
			// The inherited property chain can contain long JSON lists.
			// Raise the session cap so GROUP_CONCAT does not cut values mid-string.
			if (\dbObject\DbObject::execute(
				"SET SESSION group_concat_max_len = " . (int)self::GROUP_CONCAT_MAX_LEN
			) !== false) {
				self::$configuredConnections[$pdo] = true;
			}
		}

		public static function fetchAllValuesByHolonIds(array $holonIds)
		{
			$holonIds = array_values(array_unique(array_filter(array_map('intval', $holonIds), static function ($holonId) {
				return $holonId > 0;
			})));

			if (count($holonIds) === 0) {
				return array();
			}

			$instance = new self();
			$instance->ensureSessionGroupConcatCapacity();

			$params = array();
			$placeholders = array();
			foreach ($holonIds as $index => $holonId) {
				$key = 'structure_holon_' . $index;
				$params[$key] = $holonId;
				$placeholders[] = ':' . $key;
			}

			$query = "WITH RECURSIVE ParentTree AS (
					SELECT
						h.id AS source_holon_id,
						h.id AS IDholon,
						h.IDholon_template,
						0 AS depth
					FROM holon h
					WHERE h.id IN (" . implode(', ', $placeholders) . ")

					UNION ALL

					SELECT
						pt.source_holon_id,
						h.id AS IDholon,
						h.IDholon_template,
						pt.depth + 1 AS depth
					FROM ParentTree pt
					INNER JOIN holon h ON h.id = pt.IDholon_template
					WHERE pt.depth < 20
				),
				RankedDefinitions AS (
					SELECT
						pt.source_holon_id,
						hp.id,
						hp.IDholon,
						hp.IDproperty,
						hp.value,
						hp.position,
						hp.datemodification,
						hp.IDusermodification,
						hp.mandatory,
						hp.locked,
						hp.active,
						pt.depth,
						ROW_NUMBER() OVER (
							PARTITION BY pt.source_holon_id, hp.IDproperty
							ORDER BY pt.depth ASC, hp.id DESC
						) AS definition_rank
					FROM ParentTree pt
					INNER JOIN holonproperty hp ON hp.IDholon = pt.IDholon
					-- A cleared addition on a representation cannot disable the source field.
					WHERE hp.active = 1 OR pt.depth > 0 OR NOT EXISTS (
						SELECT 1 FROM holon r JOIN holon s ON s.id = r.IDholon_template
						WHERE r.id = pt.IDholon AND " . self::CROSS_LINK_CONDITION . "
					)
				),
				PropertyLocks AS (
					SELECT
						rd.source_holon_id,
						rd.IDproperty,
						MIN(CASE WHEN rd.active = 1 AND rd.locked = 1 THEN rd.depth ELSE NULL END) AS locked_depth
					FROM RankedDefinitions rd
					GROUP BY rd.source_holon_id, rd.IDproperty
				)

				SELECT
					rd.source_holon_id,
					MAX(CASE WHEN rd.depth = 0 AND rd.active = 1 THEN rd.id ELSE NULL END) AS id,
					MAX(CASE WHEN rd.depth = 0 AND rd.active = 1 THEN rd.datemodification END) AS datemodification,
					MAX(CASE WHEN rd.depth = 0 AND rd.active = 1 THEN rd.IDusermodification END) AS IDusermodification,
					p.id AS IDproperty,
					p.shortname,
					p.name,
					MAX(p.IDpropertyformat) AS IDpropertyformat,
					MAX(p.type) AS type,
					MAX(pf.name) AS propertyformat_name,
					MAX(p.listitemtype) AS listitemtype,
					MAX(p.listholontypeids) AS listholontypeids,
					MAX(CASE WHEN rd.active = 1 THEN rd.mandatory ELSE 0 END) AS mandatory,
					MAX(CASE WHEN rd.active = 1 THEN rd.locked ELSE 0 END) AS locked,
					COALESCE(
						MAX(CASE WHEN rd.depth = 0 AND rd.active = 1 THEN rd.position ELSE NULL END),
						CAST(
							SUBSTRING_INDEX(
								GROUP_CONCAT(CASE WHEN rd.active = 1 AND rd.position IS NOT NULL THEN rd.position END ORDER BY rd.depth ASC SEPARATOR ','),
								',',
								1
							) AS UNSIGNED
						),
						p.position,
						p.id
					) AS effective_position,
					MAX(
						CASE
							WHEN rd.depth = 0
								AND rd.active = 1
								AND (pl.locked_depth IS NULL OR pl.locked_depth = 0)
							THEN rd.value
							ELSE NULL
						END
					) AS value,
					GROUP_CONCAT(
						CASE WHEN rd.depth > 0 AND rd.active = 1
							AND (pl.locked_depth IS NULL OR rd.depth >= pl.locked_depth)
							THEN rd.IDholon END
						ORDER BY rd.depth ASC SEPARATOR ','
					) AS list_parent,
					GROUP_CONCAT(
						CASE
							WHEN rd.depth > 0
								AND rd.active = 1
								AND rd.value IS NOT NULL
								AND TRIM(rd.value) <> ''
								AND (pl.locked_depth IS NULL OR rd.depth >= pl.locked_depth)
							THEN JSON_QUOTE(rd.value)
							ELSE NULL
						END
						ORDER BY rd.depth ASC SEPARATOR ','
					) AS value_parents
				FROM RankedDefinitions rd
				INNER JOIN property p ON p.id = rd.IDproperty
				LEFT JOIN propertyformat pf ON pf.id = p.IDpropertyformat
				LEFT JOIN PropertyLocks pl
					ON pl.source_holon_id = rd.source_holon_id
					AND pl.IDproperty = rd.IDproperty
				WHERE EXISTS (
					SELECT 1
					FROM RankedDefinitions nearest
					WHERE nearest.source_holon_id = rd.source_holon_id
					  AND nearest.IDproperty = rd.IDproperty
					  AND nearest.definition_rank = 1
					  AND nearest.active = 1
				)
				GROUP BY rd.source_holon_id, p.id
				ORDER BY rd.source_holon_id ASC, effective_position ASC, p.position ASC, p.id ASC";

			$rows = \dbObject\DbObject::fetchAll($query, $params);
			if (!is_array($rows)) {
				return array();
			}

			// The source can itself inherit domains. Resolve its own instances without
			// copying or delegating authorities to the representation role.
			$authorityMaps = [];
			if (in_array(Property::LIST_ITEM_AUTHORITY, array_column($rows, 'listitemtype'), true)) {
				$instances = DbObject::fetchAll(
					"SELECT r.id AS role_id, a.IDauthority_template, a.id
					FROM holon r
					JOIN holon s ON s.id = r.IDholon_template
					JOIN authority a ON a.IDholon = s.id AND a.IDauthority_template IS NOT NULL
					WHERE r.id IN (" . implode(', ', $placeholders) . ")
						AND " . self::CROSS_LINK_CONDITION,
					$params
				);
				foreach ($instances ?: [] as $instance) {
					$authorityMaps[(int)$instance['role_id']][(int)$instance['IDauthority_template']] = (int)$instance['id'];
				}
			}

			$rowsByHolonId = array();
			foreach ($rows as $row) {
				$holonId = (int)($row['source_holon_id'] ?? 0);
				if ($holonId <= 0) {
					continue;
				}

				if ($row['value_parents'] !== null) {
					// A represented holon can itself have a model. Never concatenate JSON lists as text.
					$values = json_decode('[' . $row['value_parents'] . ']', true, 512, JSON_THROW_ON_ERROR);
					$formatId = (int)$row['IDpropertyformat'];
					$row['value_parents'] = count($values) > 1 && (PropertyFormat::isListFormat($formatId)
						|| in_array($formatId, [PropertyFormat::FORMAT_TEXT_HTML, PropertyFormat::FORMAT_HTML], true))
						? PropertyFormat::combineValues($formatId, array_reverse($values))
						: implode('|', $values);
					if ($row['listitemtype'] === Property::LIST_ITEM_AUTHORITY && isset($authorityMaps[$holonId])) {
						$row['value_parents'] = PropertyFormat::remapListReferenceIds(
							$row['value_parents'], $formatId, $authorityMaps[$holonId]
						);
					}
				}
				$rowsByHolonId[$holonId][] = $row;
			}

			return $rowsByHolonId;
		}
		
		public function loadAllValues($node) {
			$id = (int)(is_numeric($node) ? $node : $node->getId());
			$rows = self::fetchAllValuesByHolonIds([$id]);
			foreach ($rows[$id] ?? [] as $row) {
				$property = new HolonProperty();
				$property->setId($row['id']);
				foreach ($row as $key => $value) {
					$property->set($key, $value);
				}
				$this[] = $property;
			}
		}
	}

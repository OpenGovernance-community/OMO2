<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/mcp_test_helpers.php';

use dbObject\{Application, ArrayAuthority, Authority, DbObject, History, Holon, HolonPermission, HolonProperty,
    Organization, OrganizationApplication, Permission, Property, User, UserHolon, UserOrganization};

$pdo = DbObject::getPdo();
$before = $_SESSION;
$pdo->beginTransaction();
try {
    $nonce = bin2hex(random_bytes(5));
    $org = mcpFixture(Organization::class, ['name' => 'Cross-link test', 'shortname' => 'representation-' . $nonce]);
    $oid = (int)$org->getId();
    $app = new Application();
    mcpCheck((bool)$app->load(['hash', 'structure']), 'Structure application');
    mcpFixture(OrganizationApplication::class, ['IDorganization' => $oid, 'IDapplication' => $app->getId(), 'active' => 1]);
    $admin = mcpFixture(User::class, ['email' => 'admin-' . $nonce . '@example.invalid', 'active' => 1]);
    $uid = (int)$admin->getId();
    mcpFixture(UserOrganization::class, ['IDorganization' => $oid, 'IDuser' => $uid, 'active' => 1, 'parameters' => ['isAdmin' => true]]);
    $member = mcpFixture(User::class, ['email' => 'member-' . $nonce . '@example.invalid', 'active' => 1]);
    mcpFixture(UserOrganization::class, ['IDorganization' => $oid, 'IDuser' => $member->getId(), 'active' => 1]);
    $_SESSION['currentUser'] = $uid;
    $_SESSION['currentOrganization'] = $oid;
    mcpCheck(commonSetCurrentUserAdminMode(true, $oid), 'Admin fixture');
    $root = mcpFixture(Holon::class, ['name' => 'Root', 'IDorganization' => $oid, 'IDtypeholon' => 4, 'active' => 1, 'visible' => 1]);
    $root->set('IDholon_org', $root->getId());
    $root->save();
    $make = static fn(string $name, int $type, Holon $parent, array $extra = []): Holon => mcpFixture(Holon::class,
        $extra + ['name' => $name, 'IDholon_org' => $root->getId(), 'IDholon_parent' => $parent->getId(),
            'IDtypeholon' => $type, 'active' => 1, 'visible' => 1]);
    $model = $make('Circle model', 2, $root, ['visible' => 0, 'templatename' => 'Circle model', 'mandatory' => 1]);
    $source = $make('Product', 2, $root, ['IDholon_template' => $model->getId()]);
    $target = $make('Operations', 2, $root);
    $group = $make('Group', 3, $source);
    $receivingGroup = $make('Service', 3, $target);
    $rootId = (int)$root->getId();
    $groupId = (int)$receivingGroup->getId();
    $foreignOrganization = mcpFixture(Organization::class, ['name' => 'Other organization', 'shortname' => 'foreign-' . $nonce]);
    $foreignRoot = mcpFixture(Holon::class, ['name' => 'Other root', 'IDorganization' => $foreignOrganization->getId(),
        'IDtypeholon' => 4, 'active' => 1, 'visible' => 1]);
    $roleModel = $make('Role model', 1, $root, ['templatename' => 'Role model', 'adminparent' => 1, 'link' => 1]);
    $role = $make('Support', 1, $group, ['IDholon_template' => $roleModel->getId()]);
    $sid = (int)$source->getId();
    $tid = (int)$target->getId();
    $rid = (int)$role->getId();
    $property = static fn(string $name, int $format, ?string $itemType = null): Property => mcpFixture(Property::class,
        ['name' => $name, 'shortname' => $name, 'IDholon_organization' => $root->getId(), 'IDpropertyformat' => $format,
            'type' => 'type1', 'listitemtype' => $itemType, 'active' => 1]);
    $add = static fn(Holon $owner, Property $field, string $value): HolonProperty => mcpFixture(HolonProperty::class,
        ['IDholon' => $owner->getId(), 'IDproperty' => $field->getId(), 'value' => $value, 'active' => 1]);
    $purpose = $property('Purpose', 1);
    $tasks = $property('Accountabilities', 2, 'text');
    $domains = $property('Domains', 2, 'authority');
    $add($roleModel, $property('Role only', 1), 'Role default');
    $circleOnly = $property('Circle only', 1);
    $add($model, $circleOnly, 'Circle default');
    $sourcePurpose = $add($source, $purpose, 'Source purpose');
    $add($model, $tasks, '["Model task"]');
    $sourceTasks = $add($source, $tasks, '["Source task | details"]');
    $domain = mcpFixture(Authority::class, ['IDholon' => $sid, 'label' => 'Product domain', 'is_local' => 1]);
    $modelDomain = mcpFixture(Authority::class, ['IDholon' => $model->getId(), 'label' => 'Standard domain', 'is_local' => 1]);
    $sourceDomain = mcpFixture(Authority::class, ['IDholon' => $sid, 'IDauthority_template' => $modelDomain->getId(),
        'label' => 'Standard domain', 'is_local' => 1]);
    $targetDomain = mcpFixture(Authority::class, ['IDholon' => $tid, 'label' => 'Operations domain', 'is_local' => 1]);
    $expectedDomainIds = [(int)$sourceDomain->getId(), (int)$domain->getId()];
    $add($model, $domains, json_encode([(int)$modelDomain->getId()]));
    $add($source, $domains, json_encode([(int)$domain->getId()]));
    $htmlList = $property('Guidelines', 7, 'text');
    $add($model, $htmlList, '{"before":"<p>Intro</p>","items":["One"]}');
    $add($source, $htmlList, '{"items":["Two"]}');
    mcpFixture(HolonPermission::class, ['IDholon' => $rid, 'IDpermission' => Permission::findByKey('CAN_EDIT_HOLON')->getId(),
        'range' => HolonPermission::RANGE_SELF, 'member_type' => 'member']);
    mcpFixture(HolonPermission::class, ['IDholon' => $sid, 'IDpermission' => Permission::findByKey('CAN_ADD_HOLON')->getId(),
        'range' => HolonPermission::RANGE_SELF, 'member_type' => 'member']);

    $destinations = $org->getCrossLinkDestinations($role, $uid);
    mcpCheck(isset($destinations[$rootId], $destinations[$tid], $destinations[$groupId]), 'Organization, circle and group are selectable');
    mcpCheck(str_contains($destinations[$groupId], 'Root › Operations › Service') && str_contains($destinations[$rootId], 'Organisation'), 'Picker labels show destination path and type');
    mcpCheck(!isset($destinations[$sid]) && !isset($destinations[$rid]), 'Picker excludes roles and the containing circle through groups');
    foreach ([[$sid, $sid], [$sid, $rid], [$rid, $sid], [$group->getId(), $tid], [$rootId, $tid],
        [$model->getId(), $tid], [$sid, $foreignRoot->getId()], [$sid, $model->getId()]] as [$from, $to]) {
        mcpCheck(empty($org->createCrossLink((int)$from, (int)$to, $uid)['status']), 'Invalid source or destination');
    }
    $mid = (int)$member->getId();
    mcpCheck(empty($org->createCrossLink($sid, $tid, $mid)['status']), 'Missing source permission');
    $assignment = mcpFixture(UserHolon::class, ['IDuser' => $mid, 'IDholon' => $rid, 'active' => 1, 'is_membership' => 1]);
    mcpCheck($role->canCreateCrossLink($mid) && !$org->getCrossLinkDestinations($role, $mid), 'Each destination requires its own permission');
    foreach ([$tid, $rootId, $groupId] as $destinationId) {
        mcpCheck(empty($org->createCrossLink($rid, $destinationId, $mid)['status']), 'Missing destination permission');
    }
    $assignment->delete();
    mcpCheck(empty($org->saveHolonEditorDefinition(['name' => 'Invalid', 'templateId' => $sid], $uid, $tid)['status']), 'Ordinary creation cannot bypass checks');
    $previousHistory = History::getLatestOrganizationEntryId($oid);
    $created = $org->createCrossLink($sid, $tid, $uid);
    mcpCheck(!empty($created['status']), 'Circle representation: ' . json_encode($created));
    $id = (int)$created['targetId'];
    $link = new Holon();
    mcpCheck($link->load($id, true) && $link->isCrossLink() && (int)$link->get('IDtypeholon') === 1, 'A circle is represented by a role');
    mcpCheck((int)$link->get('IDholon_parent') === $tid && (int)$link->get('IDholon_template') === $sid, 'Role location and source');
    mcpCheck(count($link->getChildren()) === 0 && count($link->getHolonProperties()) === 0, 'No child tree or property copies');
    mcpCheck(!$link->isMandatoryTemplateInstance() && History::getLatestOrganizationEntryId($oid) > $previousHistory, 'Independent creation with history');
    mcpCheck(empty($org->createCrossLink($sid, $tid, $uid)['status']), 'Duplicate rejected');
    mcpCheck(empty($org->createCrossLink($id, $sid, $uid)['status']), 'No representation chains');
    foreach ([$rootId, $groupId] as $destinationId) {
        mcpCheck(isset($org->getCrossLinkDestinations($source, $uid)[$destinationId]), 'Each destination is independent of its parent circle');
        $additional = $org->createCrossLink($sid, $destinationId, $uid);
        mcpCheck(!empty($additional['status']), 'Create a representation at the organization root or in a group');
        $additionalId = (int)$additional['targetId'];
        $representation = new Holon();
        mcpCheck($representation->load($additionalId, true) && (int)$representation->get('IDholon_parent') === $destinationId
            && (int)$representation->get('IDtypeholon') === 1 && $representation->isCrossLink(), 'Role is attached to the selected destination');
        mcpCheck(array_column($representation->getPropertyEntries(), 'effectiveValue', 'name')['Purpose'] === 'Source purpose', 'Properties inherited in every destination');
        mcpCheck(!isset($org->getCrossLinkDestinations($source, $uid)[$destinationId])
            && empty($org->createCrossLink($sid, $destinationId, $uid)['status']), 'Same destination cannot be selected twice');
        mcpCheck(!empty($representation->changeArchiveState($oid, false, 'reassign')['status']), 'Archive representation');
        mcpCheck(!empty($representation->changeArchiveState($oid, true)['status']), 'Restore representation in original destination');
        mcpCheck(!empty($org->deleteHolonDefinition($additionalId, $uid, false, 'reassign')['status']), 'Remove representation');
    }
    // A cleared local field on an existing representation must not hide the circle's definition.
    $cleared = $add($link, $circleOnly, 'Old addition');
    $cleared->set('active', false);
    $cleared->save();
    $panel = array_column($link->getPropertyEntries(), null, 'name');
    mcpCheck(($panel['Circle only']['effectiveValue'] ?? '') === 'Circle default' && !isset($panel['Role only']),
        'The left panel keeps the circle model, even with an inactive local field');
    mcpCheck($panel['Circle only']['value'] === '' && $panel['Purpose']['ancestor'] === 'Source purpose',
        'Source properties are inherited, never local copies');
    $data = $org->getHolonCreationEditorData($tid, $id);
    mcpCheck($data['isCrossLink'] && array_column($data['templateCatalog'], 'id') === [$sid], 'Only the represented holon in editor');
    $fields = array_column($data['holon']['properties'], null, 'name');
    mcpCheck($fields['Circle only']['inheritedValue'] === 'Circle default' && !$fields['Circle only']['canEditDefinition']
        && !isset($fields['Role only']), 'Only the circle definition is inherited in the role editor');
    mcpCheck($fields['Purpose']['inheritedValue'] === 'Source purpose' && !$fields['Purpose']['canDelete'], 'Read-only purpose');
    mcpCheck(json_decode($fields['Accountabilities']['inheritedValue'], true) === ['Model task', 'Source task | details'], 'Combined model and source list');
    mcpCheck(json_decode($fields['Domains']['inheritedValue'], true) === $expectedDomainIds, 'Reference source domains, including model instances');
    $forged = $fields;
    $forged['Domains']['value'] = json_encode([['id' => $domain->getId(), 'delete' => true]]);
    $invalid = ['name' => 'Must roll back', 'templateId' => $sid, 'properties' => array_values($forged)];
    mcpCheck(empty($org->saveHolonEditorDefinition($invalid, $uid, $tid, $id)['status']), 'Cannot remove the original domain through the link');
    mcpCheck($link->load($id, true) && $link->get('name') === 'Product' && $domain->load($domain->getId(), true), 'Invalid edits are atomic');
    $fields['Purpose']['name'] = 'Forbidden rename';
    $fields['Purpose']['isDirectProperty'] = true;
    $fields['Purpose']['value'] = 'Local addition';
    $fields['Accountabilities']['value'] = '["Local task"]';
    $fields['Guidelines']['value'] = '{"items":["Three"],"after":"<p>End</p>"}';
    $fields[] = ['name' => 'Local property', 'formatId' => 1, 'type' => 'type1', 'value' => 'Specific to Operations'];
    $payload = ['name' => 'Product representative', 'templateId' => $sid, 'properties' => array_values($fields)];
    mcpCheck(empty($org->saveHolonEditorDefinition(['templateId' => $model->getId()] + $payload, $uid, $tid, $id)['status']), 'Cannot replace the source');
    $saved = $org->saveHolonEditorDefinition($payload, $uid, $tid, $id);
    mcpCheck(!empty($saved['status']), 'Edit link: ' . ($saved['message'] ?? ''));
    mcpCheck($link->load($id, true) && (int)$link->get('IDtypeholon') === 1 && $link->isCrossLink(), 'Editing keeps a role');
    $authorities = new ArrayAuthority();
    $authorities->loadForHolon($id);
    mcpCheck(count($authorities) === 0, 'No automatic delegation of domains');
    $sourceTasks->load($sourceTasks->getId(), true);
    mcpCheck($sourceTasks->get('value') === '["Source task | details"]', 'Source unchanged by local edit');
    $sourceTasks->set('value', '["Updated task"]');
    $sourceTasks->save();
    $entries = array_column($link->getPropertyEntries(), null, 'name');
    mcpCheck(json_decode($entries['Accountabilities']['effectiveValue'], true) === ['Model task', 'Updated task', 'Local task'], 'Live inheritance with local additions');
    mcpCheck($entries['Purpose']['ancestor'] === 'Source purpose' && $entries['Purpose']['value'] === 'Local addition', 'Both purpose values preserved');
    $guidelines = json_decode($entries['Guidelines']['effectiveValue'], true);
    mcpCheck($guidelines['items'] === ['One', 'Two', 'Three'] && $guidelines['before'] === '<p>Intro</p>' && $guidelines['after'] === '<p>End</p>', 'Structured list and HTML preserved');
    $bulk = $link->toBulkStructureRepresentationArray(['organizationRootHolonId' => (int)$root->getId()]);
    mcpCheck(!empty($bulk['isCrossLink']) && empty($bulk['isVisibleTemplateInstance']) && $bulk['type'] === '1', 'Map marks circle representations as cross-link roles');
    mcpCheck(!empty($link->toRepresentationArray()['isCrossLink']) && empty($source->toRepresentationArray()['isCrossLink']), 'Only the representation gets the cross-link marker');
    $bulkFields = array_column($bulk['data'], null, 'name');
    mcpCheck($bulkFields['Accountabilities']['effectiveValue'] === $entries['Accountabilities']['effectiveValue']
        && json_decode($bulkFields['Domains']['effectiveValue'], true) === $expectedDomainIds, 'Structure and individual views agree');
    mcpCheck($entries['Local property']['value'] === 'Specific to Operations', 'Local property persisted');
    $sourcePurpose->set('active', false);
    $sourcePurpose->save();
    $retired = array_column($link->getHolonEditorPropertyDefinitions(), null, 'name')['Purpose'];
    mcpCheck(!$retired['canEditDefinition'] && $retired['value'] === 'Local addition', 'Source removal does not transfer ownership of a shared definition');
    $sourcePurpose->set('active', true);
    $sourcePurpose->save();
    $updated = $org->getHolonEditorState($tid, $id);
    $fields = array_column($updated['properties'], null, 'name');
    $fields['Purpose']['value'] = '';
    $fields['Domains']['value'] = json_encode([['label' => 'Local delegation', 'parentId' => $targetDomain->getId()]]);
    $payload['properties'] = array_values($fields);
    mcpCheck(!empty($org->saveHolonEditorDefinition($payload, $uid, $tid, $id)['status']), 'Clear local addition');
    mcpCheck(array_column($link->getPropertyEntries(), 'effectiveValue', 'name')['Purpose'] === 'Source purpose', 'Original purpose remains visible');
    $localAuthorities = new ArrayAuthority();
    $localAuthorities->loadForHolon($id);
    mcpCheck(count($localAuthorities) === 1 && (int)$localAuthorities[0]->get('IDauthority_parent') === (int)$targetDomain->getId(),
        'Explicit delegation belongs to the receiving circle');

    // Reproduce the left panel with separate circle and role fields bearing the same title.
    $alias = $property('Role purpose', 1);
    $alias->set('name', 'Purpose');
    $alias->save();
    $localPurpose = $add($link, $alias, '...');
    $_GET = $_REQUEST = ['oid' => $oid, 'cid' => $id];
    $_SERVER['REQUEST_URI'] = '/omo/api/getOrg.php?' . http_build_query($_GET);
    $html = (static function (): string {
        ob_start();
        require dirname(__DIR__) . '/omo/api/getOrg.php';
        return (string)ob_get_clean();
    })();
    mcpCheck(substr_count($html, '>Purpose</span>') === 1 && str_contains($html, '>Source purpose</div>')
        && !str_contains($html, '>...</div>'), 'One purpose heading, with the circle text instead of a duplicate placeholder');
    $localPurpose->set('value', 'Local context');
    $localPurpose->save();
    $purposes = array_column(omoBuildSections($link, true), 'entries', 'title')['Purpose'];
    mcpCheck(array_column($purposes, 'effectiveValue') === ['Source purpose', 'Local context'],
        'A real complement remains visible under the same heading');

    $roleLink = $org->createCrossLink($rid, $tid, $uid);
    mcpCheck(!empty($roleLink['status']), 'Represent a role');
    $other = new Holon();
    $other->load($roleLink['targetId']);
    $rolePanel = array_column($other->getPropertyEntries(), 'effectiveValue', 'name');
    mcpCheck(($rolePanel['Role only'] ?? '') === 'Role default' && !isset($rolePanel['Circle only']), 'A role source keeps its own model');
    mcpCheck(!empty($other->toRepresentationArray()['isCrossLink']) && empty($role->toRepresentationArray()['isCrossLink']), 'Map marks role representations too');
    mcpCheck(!$other->isParentAdminRole() && !$other->getEffectiveTemplateBooleanField('link'), 'No parent administration or automatic membership');
    mcpFixture(UserHolon::class, ['IDuser' => $member->getId(), 'IDholon' => $other->getId(), 'active' => 1, 'is_membership' => 1]);
    mcpCheck(!$other->isAllowed('CAN_EDIT_HOLON', false, (int)$member->getId()), 'Source permissions are isolated');
    mcpCheck(($source->changeArchiveState($oid, false, 'reassign')['reason'] ?? '') === 'cross_link_in_use', 'Block source archive');
    mcpCheck(!empty($link->changeArchiveState($oid, false, 'reassign')['status']), 'Archive link');
    mcpCheck(empty($org->deleteHolonDefinition($sid, $uid, false, 'reassign')['status']), 'Block deletion with external link');
    mcpCheck(!empty($link->changeArchiveState($oid, true)['status']), 'Restore representation');
    mcpCheck(!empty($org->deleteHolonDefinition($id, $uid, false, 'reassign')['status']), 'Remove only the link');
    mcpCheck($source->load($sid, true) && (int)$source->get('IDtypeholon') === 2 && $domain->load($domain->getId(), true), 'Source circle and authority survive removal');
    echo "holon_cross_link_integration_test: OK\n";
} finally {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $_SESSION = $before;
}

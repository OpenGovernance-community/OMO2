<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/shared_functions.php';

use dbObject\{Application, ArrayTension, DbObject, Holon, ObjectVisibility, Organization, OrganizationApplication, Permission, Tension, TensionSettings, User, UserHolon, UserOrganization};

function tensionExpect(bool $condition, string $message): void
{
    if (!$condition) { throw new RuntimeException($message); }
}

function tensionFixture(string $class, array $fields): DbObject
{
    $object = new $class();
    foreach ($fields as $field => $value) { $object->set($field, $value); }
    $result = $object->save();
    tensionExpect(!empty($result['status']), $class . ': ' . json_encode($result));
    return $object;
}

final class TensionPermissionOrganization extends Organization
{
    public function saveEditorPermissions(int $holonId, array $permissions): bool
    {
        return $this->syncEditorPermissionAssignments($holonId, ['permissions' => $permissions]);
    }
}

$pdo = DbObject::getPdo();
$pdo->beginTransaction();
try {
    $nonce = bin2hex(random_bytes(6));
    $user = tensionFixture(User::class, ['email' => 'tension-' . $nonce . '@example.invalid', 'firstname' => 'Member', 'active' => 1]);
    $organization = tensionFixture(TensionPermissionOrganization::class, ['name' => 'Tension rights', 'shortname' => 'tension-' . $nonce,
        'interface_level' => Organization::INTERFACE_LEVEL_EXPERT]);
    $uid = (int)$user->getId(); $oid = (int)$organization->getId();
    $_SESSION = ['currentUser' => $uid, 'currentOrganization' => $oid];
    $_SERVER['HTTP_HOST'] = 'omo.localtest.me';
    tensionFixture(UserOrganization::class, ['IDorganization' => $oid, 'IDuser' => $uid, 'active' => 1]);
    $unassignedUser = tensionFixture(User::class, ['email' => 'tension-unassigned-' . $nonce . '@example.invalid', 'firstname' => 'Unassigned', 'active' => 1]);
    $unassignedUid = (int)$unassignedUser->getId();
    tensionFixture(UserOrganization::class, ['IDorganization' => $oid, 'IDuser' => $unassignedUid, 'active' => 1]);
    $app = new Application();
    tensionExpect((bool)$app->load([['hash', 'structure']]), 'Structure application is required.');
    tensionFixture(OrganizationApplication::class, ['IDorganization' => $oid, 'IDapplication' => $app->getId(), 'active' => 1]);
    $root = tensionFixture(Holon::class, ['IDorganization' => $oid, 'name' => 'Root', 'IDtypeholon' => 4, 'active' => 1, 'visible' => 1]);
    $root->set('IDholon_org', $root->getId()); $root->save();
    $makeSpace = static fn(array $fields): Holon => tensionFixture(Holon::class, array_merge([
        'IDorganization' => null, 'IDholon_org' => $root->getId(), 'IDholon_parent' => $root->getId(),
        'name' => 'Space', 'IDtypeholon' => 2, 'active' => 1, 'visible' => 1,
    ], $fields));
    $source = $makeSpace(['name' => 'Source']);
    $child = $makeSpace(['name' => 'Child', 'IDholon_parent' => $source->getId()]);
    $other = $makeSpace(['name' => 'Other']);
    $template = $makeSpace(['name' => 'Template', 'templatename' => 'Tension template', 'visible' => 0, 'IDtypeholon' => 1]);
    $instance = $makeSpace(['name' => 'Instance', 'IDholon_template' => $template->getId(), 'IDtypeholon' => 1]);
    tensionFixture(UserHolon::class, ['IDuser' => $uid, 'IDholon' => $source->getId(), 'active' => 1, 'is_membership' => 1]);
    tensionFixture(UserHolon::class, ['IDuser' => $uid, 'IDholon' => $instance->getId(), 'active' => 1, 'is_membership' => 1]);
    $can = static fn(?int $id): bool => Tension::canCreateInOrganizationContext($oid, $id, $uid);
    $keys = static fn(array $data): array => array_column($data['permissionCatalog'], 'key');
    tensionExpect(in_array('CAN_CREATE_TENSION', $keys($organization->getHolonCreationEditorData((int)$root->getId(), (int)$source->getId())), true), 'Holon editor must expose tension rights.');
    tensionExpect(in_array('CAN_CREATE_TENSION', $keys($organization->getHolonTemplateEditorData((int)$root->getId())), true), 'Template editor must expose tension rights.');
    $catalog = array_column(Permission::getEditorCatalog([], []), null, 'key');
    tensionExpect(!empty($catalog['CAN_CREATE_TENSION']['isContextual']) && $catalog['CAN_CREATE_TENSION']['group'] === 'tensions', 'Tension rights stay contextual and available without an optional app.');
    tensionExpect($can((int)$source->getId()) && $can((int)$other->getId()) && $can(null)
        && count(Tension::loadCreationTargets($oid, $uid)) === 5, 'An unconfigured right must allow all valid destinations.');
    tensionExpect(Tension::canCreateInOrganizationContext($oid, (int)$other->getId(), $unassignedUid), 'Default access must include organization members without any holon assignment.');

    tensionExpect($organization->saveEditorPermissions((int)$source->getId(), ['member' => ['CAN_CREATE_TENSION' => ['self']]]), 'Save local tension rights through the shared editor path.');
    tensionExpect($can((int)$source->getId()) && !$can((int)$child->getId()) && !$can((int)$other->getId()) && !$can(null), 'Self scope must stay local and must not allow organization scope.');
    tensionExpect(!Tension::canCreateInOrganizationContext($oid, (int)$source->getId(), $unassignedUid)
        && count(Tension::loadCreationTargets($oid, $unassignedUid)) === 0, 'The first assignment must remove default access from members without a grant.');
    tensionExpect($organization->saveEditorPermissions((int)$source->getId(), ['member' => ['CAN_CREATE_TENSION' => ['self', 'descendants']]]), 'Save descendant scope.');
    tensionExpect($can((int)$child->getId()) && !$can((int)$other->getId()), 'Descendant permission must allow a space without direct membership.');
    tensionExpect($organization->saveEditorPermissions((int)$template->getId(), ['member' => ['CAN_CREATE_TENSION' => ['self']]]), 'Save template tension rights through the shared editor path.');
    tensionExpect($can((int)$instance->getId()) && !$can((int)$template->getId()), 'Template rights must apply to instances; templates are not creation destinations.');
    $targetIds = [];
    foreach (Tension::loadCreationTargets($oid, $uid) as $target) { $targetIds[] = (int)$target->getId(); }
    tensionExpect(in_array((int)$child->getId(), $targetIds, true) && in_array((int)$instance->getId(), $targetIds, true)
        && !in_array((int)$other->getId(), $targetIds, true) && !in_array((int)$template->getId(), $targetIds, true), 'Selector targets must agree with effective permissions.');

    tensionExpect($organization->saveEditorPermissions((int)$source->getId(), ['collective' => ['CAN_CREATE_TENSION' => ['organization']]]), 'Save collective-only tension rights.');
    tensionExpect(!$can((int)$source->getId()) && !$can((int)$other->getId()), 'Collective-only rights must not grant personal creation.');
    tensionExpect($organization->saveEditorPermissions((int)$source->getId(), ['member' => ['CAN_CREATE_TENSION' => ['organization_root']]]), 'Save organization root scope.');
    tensionExpect($can(null) && $can((int)$root->getId()) && !$can((int)$other->getId()), 'Organization root scope must authorize only the organization target.');
    tensionExpect($organization->saveEditorPermissions((int)$source->getId(), ['member' => ['CAN_CREATE_TENSION' => ['organization']]]), 'Save organization scope.');
    tensionExpect($can(null) && $can((int)$other->getId()), 'Organization scope must allow both organization and holon targets.');
    $tension = new Tension();
    tensionExpect(!empty($tension->createInOrganizationContext($oid, null, $uid, ['title' => 'Organization tension', 'description' => 'Permitted organization target.'])['status']), 'Authorized organization-wide tension must save.');
    tensionExpect((int)$tension->get('IDholon') === 0 && (int)$tension->get('IDorganization') === $oid, 'Organization scope must retain its attachment.');
    $foreign = tensionFixture(Organization::class, ['name' => 'Foreign organization', 'shortname' => 'foreign-' . $nonce]);
    foreach ([['visible' => 0], ['active' => 0], ['archived_at' => '2026-11-02 12:00:00'], ['IDtypeholon' => 3], ['IDorganization' => $foreign->getId()]] as $fields) {
        $invalid = $makeSpace($fields);
        tensionExpect(!$can((int)$invalid->getId()), 'Organization permission cannot authorize an invalid destination.');
    }
    tensionExpect(!Tension::canCreateInOrganizationContext($oid, (int)$other->getId(), 0), 'Anonymous creation must fail.');
    tensionExpect($organization->saveEditorPermissions((int)$source->getId(), []), 'Remove local rights.');
    tensionExpect(!$can((int)$other->getId()), 'A remaining template assignment must keep default access restricted.');
    tensionExpect($organization->saveEditorPermissions((int)$template->getId(), []), 'Remove the final template assignment.');
    tensionExpect($can((int)$other->getId()) && $can(null)
        && Tension::canCreateInOrganizationContext($oid, (int)$source->getId(), $unassignedUid), 'Removing the last assignment must restore default access for all members.');
    $create = static function (array $values, ?int $holonId = null) use ($oid, $unassignedUid): Tension {
        $record = new Tension();
        $result = $record->createInOrganizationContext($oid, $holonId, $unassignedUid, $values + [
            'title' => 'Tension fixture', 'description' => 'Recorded for follow-up.',
        ]);
        tensionExpect(!empty($result['status']), 'Tension creation must succeed: ' . json_encode($result));
        return $record;
    };
    $personal = $create(['tension_type' => 'personal', 'personal_need' => 'A private need.']);
    $interpersonal = $create(['tension_type' => 'interpersonal']);
    $sharedInterpersonal = $create(['tension_type' => 'interpersonal', 'visibility_type' => 'organization']);
    $organizationWide = $create(['tension_type' => 'dysfunction']);
    $roleWide = $create(['tension_type' => 'improvement', 'visibility_type' => 'role'], (int)$instance->getId());
    $roleInSource = $makeSpace(['name' => 'Circle role', 'IDtypeholon' => 1, 'IDholon_parent' => $source->getId()]);
    $otherRole = $create(['visibility_type' => 'role'], (int)$roleInSource->getId());
    $circleWide = $create(['tension_type' => 'structure', 'visibility_type' => 'circle'], (int)$roleInSource->getId());
    $otherCircle = $create(['visibility_type' => 'circle'], (int)$other->getId());
    $viewer = ObjectVisibility::buildCurrentViewerContext($oid, $uid);
    tensionExpect($personal->get('visibility_type') === 'self' && !$personal->viewerCanSee($viewer), 'Personal tensions are private by default.');
    tensionExpect($interpersonal->get('visibility_type') === 'self' && !$interpersonal->viewerCanSee($viewer), 'Interpersonal tensions are private by default.');
    tensionExpect($sharedInterpersonal->viewerCanSee($viewer), 'The author can explicitly share an interpersonal tension.');
    tensionExpect($organizationWide->get('visibility_type') === 'organization' && $organizationWide->viewerCanSee($viewer), 'Other types default to organization visibility.');
    tensionExpect($roleWide->viewerCanSee($viewer) && !$otherRole->viewerCanSee($viewer), 'A role scope is limited to members of the attached role.');
    tensionExpect($circleWide->viewerCanSee($viewer) && !$otherCircle->viewerCanSee($viewer), 'A circle scope follows the circle of the attached role.');
    $viewer['hasAdminOverride'] = true;
    tensionExpect(!$personal->viewerCanSee($viewer), 'Private tensions stay with their author in admin mode.');

    $shared = new ArrayTension();
    $shared->loadForViewer($oid, $uid, true);
    $ids = array_map(static fn($item): int => (int)$item->getId(), iterator_to_array($shared));
    tensionExpect(in_array((int)$roleWide->getId(), $ids, true) && in_array((int)$circleWide->getId(), $ids, true)
        && in_array((int)$sharedInterpersonal->getId(), $ids, true) && !in_array((int)$interpersonal->getId(), $ids, true)
        && !in_array((int)$personal->getId(), $ids, true) && !in_array((int)$otherRole->getId(), $ids, true), 'The shared list follows effective visibility.');

    $invalid = new Tension();
    tensionExpect(empty($invalid->createInOrganizationContext($oid, (int)$source->getId(), $uid, [
        'title' => 'Invalid role scope', 'description' => 'The destination is a circle.', 'visibility_type' => 'role',
    ])['status']), 'A role scope cannot be saved on a circle.');
    tensionExpect(($organizationWide->updateInOrganizationContext($oid, null, $uid, 1, ['title' => 'Unauthorized edit'])['reason'] ?? '') === 'edit_forbidden', 'Shared tensions are editable by their author only.');
    $revision = (int)$personal->get('revision');
    tensionExpect(!empty($personal->updateInOrganizationContext($oid, null, $unassignedUid, $revision, [
        'tension_type' => 'improvement', 'outcome' => 'Measured <b>result</b>.', 'IDuser' => (string)$uid,
    ])['status']), 'An author can add follow-up information after the initial save.');
    $reloaded = new Tension();
    tensionExpect($reloaded->load($personal->getId(), true) && $reloaded->get('visibility_type') === 'self'
        && (int)$reloaded->get('IDuser') === $unassignedUid
        && $reloaded->getFollowUp() === ['personal_need' => 'A private need.', 'outcome' => 'Measured result.'], 'Reclassification preserves visibility, authorship and previous notes.');
    tensionExpect(($reloaded->updateInOrganizationContext($oid, null, $unassignedUid, $revision, ['visibility_type' => 'organization'])['reason'] ?? '') === 'stale', 'A stale version cannot change the audience.');
    tensionExpect(!$reloaded->viewerCanSee($viewer), 'The rejected audience change preserves privacy.');

    $catalog = TensionSettings::forOrganization($oid)->getTypes();
    $customType = 'type_0000000000000001';
    $lesson = 'field_0000000000000001';
    $reviewDate = 'field_0000000000000002';
    $catalog[$customType] = ['label' => 'Amélioration du service', 'active' => true, 'fields' => [
        $lesson => ['label' => 'Apprentissage', 'format' => 'text', 'active' => true],
        $reviewDate => ['label' => 'Date de bilan', 'format' => 'date', 'active' => true],
    ]];
    $savedCatalog = TensionSettings::saveForOrganization($oid, 0, $catalog);
    tensionExpect($savedCatalog === ['status' => true, 'revision' => 1], 'A custom tension catalog can be saved.');
    tensionExpect(TensionSettings::saveForOrganization($oid, 0, $catalog)['reason'] === 'stale', 'Concurrent settings edits require the latest revision.');
    tensionExpect(!isset(TensionSettings::forOrganization((int)$foreign->getId())->getTypes()[$customType]), 'Custom types belong to one organization.');

    $custom = $create(['tension_type' => $customType, 'follow_up' => [$reviewDate => '2026-12-22'], 'catalog_revision' => 1]);
    $customRevision = (int)$custom->get('revision');
    tensionExpect(!$custom->isHandled(), 'A draft with incomplete follow-up can be saved.');
    tensionExpect(empty($custom->updateInOrganizationContext($oid, null, $unassignedUid, $customRevision, [
        'is_handled' => '1', 'follow_up' => [$lesson => '<p> </p>'],
    ])['status']) && !$custom->isHandled(), 'Blank or markup-only fields block completion on the server.');
    tensionExpect(empty($custom->updateInOrganizationContext($oid, null, $unassignedUid, $customRevision, [
        'is_handled' => '1', 'follow_up' => [$lesson => 'Un retour utile.', $reviewDate => '2026-02-31'],
    ])['status']), 'An invalid date does not satisfy a required date field.');
    tensionExpect(!empty($custom->updateInOrganizationContext($oid, null, $unassignedUid, $customRevision, [
        'is_handled' => '1', 'follow_up' => [$lesson => 'Un retour utile.', $reviewDate => 'n/a'],
    ])['status']) && $custom->isHandled(), 'A completed record accepts n/a in a date field.');
    $customRevision = (int)$custom->get('revision');
    tensionExpect(empty($custom->updateInOrganizationContext($oid, null, $unassignedUid, $customRevision, [
        'follow_up' => [$lesson => ''],
    ])['status']) && $custom->getFollowUp()[$lesson] === 'Un retour utile.', 'An edit cannot leave a handled record incomplete.');

    $catalog[$customType]['fields'][$reviewDate]['active'] = false;
    tensionExpect(TensionSettings::saveForOrganization($oid, 1, $catalog)['status'], 'An unused field can be disabled.');
    tensionExpect(($custom->updateInOrganizationContext($oid, null, $unassignedUid, $customRevision, [
        'catalog_revision' => 1, 'is_handled' => '0',
    ])['reason'] ?? '') === 'catalog_stale', 'A stale form cannot save against a changed catalog.');
    tensionExpect(!empty($custom->updateInOrganizationContext($oid, null, $unassignedUid, $customRevision, [
        'catalog_revision' => 2, 'is_handled' => '0',
    ])['status']) && !$custom->isHandled() && $custom->getFollowUp()[$reviewDate] === 'n/a', 'Reopening preserves answers to disabled fields.');

    tensionExpect($tension->canDeleteInOrganizationContext($oid, $uid), 'The author can remove their tension.');
    tensionExpect(!$tension->canDeleteInOrganizationContext($oid, $unassignedUid), 'Another member cannot remove someone else s tension.');
    tensionExpect(!$tension->deleteInOrganizationContext((int)$foreign->getId(), $uid)
        && !$tension->deleteInOrganizationContext($oid, 0)
        && !$tension->deleteInOrganizationContext($oid, $unassignedUid), 'Wrong organization, anonymous and unauthorized removals must fail.');
    tensionExpect($tension->deleteInOrganizationContext($oid, $uid), 'Authorized removal must succeed.');
    $removed = new Tension();
    tensionExpect($removed->load($tension->getId()) && !(bool)$removed->get('active'), 'Removal must preserve the record for meeting minute references.');
    $activeTensions = new ArrayTension();
    $activeTensions->loadForOrganization($oid);
    tensionExpect(!in_array((int)$tension->getId(), array_map(static fn($item): int => (int)$item->getId(), iterator_to_array($activeTensions)), true), 'Removed tensions must disappear from active organization lists.');
    tensionExpect(!$removed->deleteInOrganizationContext($oid, $uid), 'Already removed tensions cannot be removed again.');
    echo "tension_permissions_test: OK (creation scopes, visibility, organization catalogs, handled validation, removal, rollback)\n";
} finally {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    DbObject::$preload = [];
}

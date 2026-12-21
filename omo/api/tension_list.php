<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/tension_translations.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

$userId = (int)commonGetCurrentUserId();
$organizationId = filter_var($_GET['oid'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
if ($userId <= 0 || $organizationId <= 0 || !commonCurrentUserHasOrganizationAccess($organizationId)) {
    http_response_code($userId <= 0 ? 401 : 403);
    echo json_encode(['status' => false, 'message' => omoInterfaceUiT('organisation_invalide')]);
    exit;
}

$tensions = new \dbObject\ArrayTension();
$tensions->loadForViewer($organizationId, $userId, ($_GET['view'] ?? '') === 'shared');
$settings = \dbObject\TensionSettings::forOrganization($organizationId);
$types = $settings->getResolvedTypes();
$fieldLabels = \dbObject\Tension::followUpLabels();
foreach ($types as $definition) {
    $fieldLabels += array_map(static fn($field) => $field['label'], $definition['fields']);
}
$items = [];
foreach ($tensions as $tension) {
    $holon = new \dbObject\Holon();
    $author = new \dbObject\User();
    $createdAt = $tension->get('datecreation');
    $holonId = (int)$tension->get('IDholon');
    $visibilityHolon = $tension->getVisibilityHolon();
    $type = (string)$tension->get('tension_type');
    $followUp = $tension->getFollowUp();
    $labels = array_map(static fn($field) => $field['label'], $types[$type]['fields'] ?? []) + $fieldLabels;
    $items[] = [
        'id' => (int)$tension->getId(),
        'title' => (string)$tension->get('title'),
        'description' => (string)$tension->get('description'),
        'date' => $createdAt instanceof \DateTimeInterface ? $createdAt->format('Y-m-d') : '',
        'holon' => $holonId > 0 && $holon->load($holonId) && $holon->resolveOrganizationId() === $organizationId ? (string)$holon->getDisplayName() : '',
        'holonId' => $holonId,
        'author' => $author->load((int)$tension->get('IDuser')) ? (string)$author->getScopedDisplayName($organizationId) : '',
        'type' => $type,
        'typeLabel' => $types[$type]['label'] ?? '',
        'visibility' => (string)$tension->get('visibility_type'),
        'visibilityTarget' => $visibilityHolon ? (string)$visibilityHolon->getDisplayName() : '',
        'followUp' => $followUp,
        'followUpLabels' => array_intersect_key($labels, $followUp),
        'handled' => $tension->isHandled(),
        'revision' => (int)$tension->get('revision'),
        'canEdit' => $tension->canEditInOrganizationContext($organizationId, $userId),
        'canDelete' => $tension->canDeleteInOrganizationContext($organizationId, $userId),
    ];
}
echo json_encode(['status' => true, 'catalogRevision' => (int)$settings->get('revision'), 'items' => $items], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/tension_translations.php';

header('Content-Type: application/json; charset=UTF-8');

function omoTensionSaveError(int $code, string $message): never
{
    http_response_code($code);
    echo json_encode(['status' => false, 'message' => $message], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    omoTensionSaveError(405, omoInterfaceUiT('impossible_d_enregistrer_la_tension'));
}

$currentUserId = (int)commonGetCurrentUserId();
$organizationId = filter_var($_POST['oid'] ?? $_GET['oid'] ?? ($_SESSION['currentOrganization'] ?? 0), FILTER_VALIDATE_INT) ?: 0;

if ($currentUserId <= 0) {
    omoTensionSaveError(401, omoInterfaceUiT('connexion_requise_2'));
}

if ($organizationId <= 0 || !commonCurrentUserHasOrganizationAccess($organizationId)) {
    omoTensionSaveError(403, omoInterfaceUiT('organisation_invalide'));
}

$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
$holonId = array_key_exists('IDholon', $_POST) ? filter_var($_POST['IDholon'], FILTER_VALIDATE_INT) : null;
$revision = filter_var($_POST['revision'] ?? 0, FILTER_VALIDATE_INT);
if ($id === false || $id < 0 || $holonId === false || ($holonId !== null && $holonId < 0)
    || ($id > 0 && ($revision === false || $revision <= 0))) {
    omoTensionSaveError(422, omoInterfaceUiT('impossible_d_enregistrer_la_tension'));
}

$tension = new \dbObject\Tension();
if ($id > 0) {
    $tension->setId($id);
    $saveResult = $tension->updateInOrganizationContext($organizationId, $holonId, $currentUserId, $revision, $_POST);
} else {
    $saveResult = $tension->createInOrganizationContext($organizationId, $holonId, $currentUserId, $_POST);
}

if (empty($saveResult['status'])) {
    $reason = $saveResult['reason'] ?? '';
    $code = match ($reason) {
        'not_found' => 404,
        'edit_forbidden' => 403,
        'stale', 'catalog_stale' => 409,
        default => 422,
    };
    $message = $reason !== '' ? omoTensionT($reason) : ($saveResult['text'] ?? omoInterfaceUiT('impossible_d_enregistrer_la_tension'));
    omoTensionSaveError($code, $message);
}

echo json_encode([
    'status' => true,
    'message' => omoInterfaceUiT('tension_enregistree'),
    'id' => (int)$tension->getId(),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

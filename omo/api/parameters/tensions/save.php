<?php
require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once __DIR__ . '/shared.php';

header('Content-Type: application/json; charset=UTF-8');

$respond = static function (int $code, string $key, array $data = []): never {
    http_response_code($code);
    echo json_encode(['status' => $code === 200, 'message' => omoTensionSettingsT($key)] + $data, JSON_UNESCAPED_UNICODE);
    exit;
};

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    $respond(405, 'error');
}
$organizationId = (int)($_SESSION['currentOrganization'] ?? 0);
if (!omoTensionSettingsCanManage($organizationId)) {
    $respond(403, 'forbidden');
}
$csrf = $_POST['_csrf'] ?? null;
if (!is_string($csrf) || !hash_equals(commonCsrfToken(), $csrf)
    || filter_var($_POST['organization_id'] ?? null, FILTER_VALIDATE_INT) !== $organizationId) {
    $respond(403, 'csrf');
}
$revision = filter_var($_POST['revision'] ?? null, FILTER_VALIDATE_INT);
$configuration = $_POST['configuration'] ?? null;
if ($revision === false || $revision < 0 || !is_string($configuration) || strlen($configuration) > 1000000) {
    $respond(422, 'invalid');
}
$types = json_decode($configuration, true, 8);
if (!is_array($types)) {
    $respond(422, 'invalid');
}

$result = \dbObject\TensionSettings::saveForOrganization($organizationId, $revision, $types);
if ($result['status']) {
    $respond(200, 'saved', ['revision' => $result['revision']]);
}
$reason = $result['reason'];
$respond(match ($reason) {
    'stale' => 409,
    'organization' => 404,
    'error' => 500,
    default => 422,
}, $reason);

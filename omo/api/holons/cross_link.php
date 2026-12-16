<?php
require_once dirname(__DIR__) . '/bootstrap.php';

use dbObject\{Holon, Organization};

$sourceLang = [
    'intro' => ['text' => 'Un rôle représentera « {name} » dans l’espace choisi. Vous pourrez y ajouter des informations et affecter des personnes.', 'context' => 'Explain cross-link creation before choosing a destination.'],
    'circle' => ['text' => 'Espace d’accueil', 'context' => 'Cross-link destination selector label.'],
    'choose' => ['text' => 'Choisir l’organisation, un cercle ou un groupe', 'context' => 'Empty initial selection.'],
    'empty' => ['text' => 'Aucun espace d’accueil disponible pour ce lien transverse.', 'context' => 'No eligible destination.'],
    'denied' => ['text' => 'Vous ne pouvez pas créer de lien transverse depuis cet espace.', 'context' => 'Invalid or inaccessible source.'],
    'cancel' => ['text' => 'Annuler', 'context' => 'Dismiss the destination picker.'],
    'create' => ['text' => 'Créer le lien transverse', 'context' => 'Confirm representation in the selected circle.'],
    'success' => ['text' => 'Lien transverse créé.', 'context' => 'Creation confirmation.'],
    'error' => ['text' => 'Impossible de créer le lien transverse.', 'context' => 'Network failure during creation.'],
];
$lang = omoLoadTranslationBundle('omo_holon_cross_link', $sourceLang);
$tr = static fn(string $key, array $values = []): string => t($key, $values, $lang, $sourceLang);
$organization = new Organization();
$organizationId = (int)($_SESSION['currentOrganization'] ?? 0);
$userId = (int)commonGetCurrentUserId();
$sourceId = (int)($_POST['hid'] ?? $_GET['hid'] ?? 0);
$available = $organizationId > 0 && $userId > 0 && $sourceId > 0 && $organization->load($organizationId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=UTF-8');
    $result = $available
        ? $organization->createCrossLink($sourceId, (int)($_POST['circle'] ?? 0), $userId)
        : ['status' => false, 'message' => $tr('denied')];
    if (!empty($result['status'])) $result['message'] = $tr('success');
    else http_response_code(422);
    echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$source = new Holon();
if (!$available || !$source->load($sourceId) || !$organization->containsHolon($source) || !$source->canCreateCrossLink($userId)) {
    http_response_code(403);
    echo '<p class="generic-description">' . omoApiEscape($tr('denied')) . '</p>';
    exit;
}
$destinations = $organization->getCrossLinkDestinations($source, $userId);
?>
<?php if (!$destinations): ?>
    <p class="generic-drawer-content generic-description"><?= omoApiEscape($tr('empty')) ?></p>
<?php else: ?>
    <form data-holon-cross-link class="generic-drawer-content generic-form-stack" action="/omo/api/holons/cross_link.php" method="post">
        <input type="hidden" name="hid" value="<?= $sourceId ?>">
        <input type="hidden" name="_csrf" value="<?= omoApiEscape(commonCsrfToken()) ?>">
        <p class="generic-description"><?= omoApiEscape($tr('intro', ['name' => $source->getFullDisplayName()])) ?></p>
        <div data-circle-map></div>
        <label class="generic-form-field">
            <span class="generic-form-label"><?= omoApiEscape($tr('circle')) ?></span>
            <select name="circle" class="generic-form-control" required>
                <option value=""><?= omoApiEscape($tr('choose')) ?></option>
                <?php foreach ($destinations as $id => $label): ?>
                    <option value="<?= (int)$id ?>"><?= omoApiEscape($label) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="generic-action-row">
            <button type="button" class="generic-action-button generic-action-button--secondary" data-cancel><?= omoApiEscape($tr('cancel')) ?></button>
            <button type="submit" class="generic-action-button generic-action-button--main" disabled><?= omoApiEscape($tr('create')) ?></button>
        </div>
    </form>
    <?= commonPageScriptTags('/omo/api/holons/cross_link.js', ['organizationId' => $organizationId, 'error' => $tr('error')]) ?>
<?php endif; ?>

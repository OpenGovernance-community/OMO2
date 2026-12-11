<?php
require_once __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__, 2) . '/common/holon_scope_helper.php';
require_once __DIR__ . '/tension_translations.php';

use dbObject\{ObjectVisibility, Tension, TensionSettings};

$currentUserId = (int)commonGetCurrentUserId();
$organizationId = (int)($_GET['oid'] ?? $_POST['oid'] ?? ($_SESSION['currentOrganization'] ?? 0));
$requestedHolonId = (int)($_GET['cid'] ?? $_POST['cid'] ?? 0);
$organization = new \dbObject\Organization();
$contextHolon = null;
$selectableHolonIds = [];
$rootHolon = null;
$defaultTitle = trim((string)($_POST['title'] ?? ''));
$defaultDescription = trim((string)($_POST['description'] ?? ''));
$locale = translationBundleResolveRequestLocale('lang', translationBundleGetSupportedLocales(), 'fr');
$contextQuery = '?oid=' . $organizationId . '&lang=' . rawurlencode($locale);
$formAction = '/omo/api/tension_save.php' . $contextQuery;

$hasOrganizationAccess = $currentUserId > 0 && $organizationId > 0 && $organization->load($organizationId)
    && commonCurrentUserHasOrganizationAccess($organizationId);
if ($hasOrganizationAccess) {
    $contextHolon = commonHolonScopeResolveOrganizationHolon($organization, $requestedHolonId);
    $rootHolon = $organization->getStructuralRootHolon();
    foreach (Tension::loadCreationTargets($organizationId, $currentUserId) as $targetHolon) {
        $selectableHolonIds[] = (int)$targetHolon->getId();
    }
}
$contextHolonId = $contextHolon instanceof \dbObject\Holon ? (int)$contextHolon->getId() : 0;
$selectedHolonId = in_array($contextHolonId, $selectableHolonIds, true) ? $contextHolonId : ($selectableHolonIds[0] ?? 0);
$organizationOptionSelectable = $rootHolon instanceof \dbObject\Holon && in_array((int)$rootHolon->getId(), $selectableHolonIds, true);
$selectorLabels = commonHolonScopeTargetLabels(omoTensionT('space_hint'));
$selectedHolon = new \dbObject\Holon();
$selectedHolonLabel = $selectedHolonId > 0 && $selectedHolon->load($selectedHolonId) ? trim((string)$selectedHolon->getDisplayName()) : $selectorLabels['none'];
$holonSelectorConfig = ['organizationId' => $organizationId, 'selectableHolonIds' => array_values($selectableHolonIds),
    'allowOrganization' => $organizationOptionSelectable, 'organizationLabel' => $selectorLabels['none'], 'labels' => $selectorLabels];
$listTexts = [];
foreach (array_keys(omoTensionSourceLang()) as $key) {
    $listTexts[$key] = omoTensionT($key);
}
$settings = $hasOrganizationAccess ? TensionSettings::forOrganization($organizationId) : new TensionSettings();
$types = $settings->getResolvedTypes();
$defaultType = TensionSettings::defaultType($types);
$visibilityOptions = Tension::visibilityOptions();
$fieldLengths = Tension::attributeLength();
$formConfig = [
    'types' => $types,
    'catalogRevision' => (int)$settings->get('revision'),
    'visibilityOptions' => $visibilityOptions,
    'visibilityHelp' => array_replace(ObjectVisibility::getVisibilityTypeDescriptions(), [
        ObjectVisibility::TYPE_ROLE => omoTensionT('visibility_role'),
        ObjectVisibility::TYPE_CIRCLE => omoTensionT('visibility_circle'),
    ]),
    'defaultVisibility' => [],
    'followUpLength' => Tension::FOLLOW_UP_LENGTH,
    'followUpHelp' => [
        'non_conformity' => $listTexts['follow_up_lean'],
        'dysfunction' => $listTexts['follow_up_lean'],
        'improvement' => $listTexts['follow_up_lean'],
        Tension::TYPE_INTERPERSONAL => $listTexts['follow_up_interpersonal'],
        'structure' => $listTexts['follow_up_structure'],
    ],
    'canCreate' => $selectableHolonIds !== [],
    'organizationLabel' => $selectorLabels['none'],
];
$defaultTypes = TensionSettings::defaultTypes();
foreach ($settings->getTypes() as $type => $definition) {
    $formConfig['defaultVisibility'][$type] = Tension::defaultVisibility($type);
    if (($defaultTypes[$type]['fields'] ?? []) !== $definition['fields']) {
        unset($formConfig['followUpHelp'][$type]);
    }
}
$listViews = [
    'mine' => ['id' => 'omoTensionListPanel', 'label' => 'existing', 'listId' => 'omoTensionList'],
    'shared' => ['id' => 'omoTensionSharedPanel', 'label' => 'shared', 'listId' => 'omoTensionSharedList'],
];
?>
<div
    class="omo-tension-popup generic-stack generic-stack--flush"
    id="omoTensionPopup"
    data-submit-url="<?= htmlspecialchars($formAction, ENT_QUOTES, 'UTF-8') ?>"
    data-default-oid="<?= (int)$organizationId ?>"
    data-list-url="<?= omoApiEscape('/omo/api/tension_list.php' . $contextQuery) ?>"
    data-delete-url="<?= omoApiEscape('/omo/api/tension_delete.php' . $contextQuery) ?>"
    data-csrf="<?= omoApiEscape(commonCsrfToken()) ?>"
    data-texts="<?= omoApiEscape(json_encode($listTexts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>"
    data-form-config="<?= omoApiEscape(json_encode($formConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) ?>"
>
    <link rel="stylesheet" href="<?= commonAssetUrl('/omo/api/tension_popup.css') ?>">

    <?php if ($currentUserId <= 0): ?>
        <div class="omo-tension-popup__error generic-section generic-section--stack">
            <h3 class="generic-card-title generic-card-title--medium"><?= htmlspecialchars(omoInterfaceUiT('connexion_requise'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars(omoInterfaceUiT('vous_devez_etre_connecte_pour_declarer_une_tension'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php elseif (!$hasOrganizationAccess): ?>
        <div class="omo-tension-popup__error generic-section generic-section--stack">
            <h3 class="generic-card-title generic-card-title--medium"><?= htmlspecialchars(omoInterfaceUiT('contexte_indisponible'), ENT_QUOTES, 'UTF-8') ?></h3>
            <p><?= htmlspecialchars(omoInterfaceUiT('impossible_de_retrouver_l_organisation_courante_pour_enregistrer_la_tension'), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
    <?php else: ?>
        <div class="generic-drawer-header">
            <div class="generic-drawer-header__copy">
                <p class="generic-description generic-description--small"><?= omoApiEscape(omoTensionT('organization_header', ['name' => (string)$organization->getLabel()])) ?></p>
            </div>
        </div>
        <div class="omo-tension-popup__shell generic-drawer-content">
        <div class="generic-tabs generic-tabs--embedded generic-tabs--no-lift" data-generic-tabs>
            <div class="generic-tabs__list" aria-label="<?= omoApiEscape(omoTensionT('tabs')) ?>">
                <button type="button" class="generic-tabs__tab is-active" data-generic-tab data-generic-tab-target="omoTensionCreatePanel"><?= omoApiEscape(omoInterfaceUiT('nouvelle_tension')) ?></button>
                <?php foreach ($listViews as $view): ?>
                    <button type="button" class="generic-tabs__tab" data-generic-tab data-generic-tab-target="<?= omoApiEscape($view['id']) ?>"><?= omoApiEscape(omoTensionT($view['label'])) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="generic-tabs__panels">
        <div class="generic-tabs__panel generic-section generic-section--stack" id="omoTensionCreatePanel" data-generic-tab-panel>
            <p class="generic-help-text" data-omo-tension-no-target<?= $formConfig['canCreate'] ? ' hidden' : '' ?>><?= omoApiEscape(omoTensionT('no_target')) ?></p>

            <form class="omo-tension-popup__form generic-stack generic-stack--compact" id="omoTensionForm" method="post" action="<?= omoApiEscape($formAction) ?>"<?= $formConfig['canCreate'] ? '' : ' hidden' ?>>
                <input type="hidden" name="oid" value="<?= (int)$organizationId ?>">
                <input type="hidden" name="_csrf" value="<?= omoApiEscape(commonCsrfToken()) ?>">
                <input type="hidden" name="id" value="0">
                <input type="hidden" name="revision" value="0">
                <input type="hidden" name="catalog_revision" value="<?= (int)$settings->get('revision') ?>">

                <div class="omo-tension-popup__field generic-form-field">
                    <label for="omoTensionTitle"><?= htmlspecialchars(omoInterfaceUiT('titre'), ENT_QUOTES, 'UTF-8') ?></label>
                    <input
                        type="text"
                        class="generic-form-control"
                        id="omoTensionTitle"
                        name="title"
                        maxlength="<?= (int)$fieldLengths['title'] ?>"
                        value="<?= htmlspecialchars($defaultTitle, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="<?= htmlspecialchars(omoInterfaceUiT('ex_roles_flous'), ENT_QUOTES, 'UTF-8') ?>"
                        required
                    >
                    <small class="omo-tension-popup__hint generic-help-text" data-omo-tension-title-hint><?= htmlspecialchars(omoInterfaceUiT('3_mots_maximum'), ENT_QUOTES, 'UTF-8') ?></small>
                </div>

                <div class="generic-form-grid generic-form-grid--pair generic-form-grid--compact">
                    <div class="omo-tension-popup__field generic-form-field">
                        <label for="omoTensionType"><?= omoApiEscape(omoTensionT('type')) ?></label>
                        <select class="generic-form-control" id="omoTensionType" name="tension_type">
                            <?php foreach ($types as $type => $definition): ?>
                                <option value="<?= omoApiEscape($type) ?>"<?= $type === $defaultType ? ' selected' : '' ?><?= $definition['active'] ? '' : ' hidden' ?>><?= omoApiEscape($definition['label']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="omo-tension-popup__field generic-form-field">
                        <label for="omoTensionVisibility"><?= omoApiEscape(omoTensionT('visibility')) ?></label>
                        <select class="generic-form-control" id="omoTensionVisibility" name="visibility_type" aria-describedby="omoTensionVisibilityHelp">
                            <?php foreach ($visibilityOptions as $type => $label): ?>
                                <option value="<?= omoApiEscape($type) ?>"<?= $type === Tension::defaultVisibility($defaultType) ? ' selected' : '' ?>><?= omoApiEscape($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="generic-help-text" id="omoTensionVisibilityHelp"><?= omoApiEscape($formConfig['visibilityHelp'][Tension::defaultVisibility($defaultType)]) ?></small>
                    </div>
                </div>

                <div class="omo-tension-popup__field generic-form-field">
                    <label for="omoTensionHolonLabel"><?= htmlspecialchars(\dbObject\Organization::formatLexiconText('Holon', $organization->getLexicon()), ENT_QUOTES, 'UTF-8') ?></label>
                    <?php commonHolonScopeRenderTargetField('IDholon', $selectedHolonId, $selectedHolonLabel, $holonSelectorConfig, ['id' => 'omoTensionHolon']); ?>
                </div>

                <div class="omo-tension-popup__field generic-form-field">
                    <label for="omoTensionDescription"><?= htmlspecialchars(omoInterfaceUiT('description'), ENT_QUOTES, 'UTF-8') ?></label>
                    <textarea
                        class="generic-form-control generic-form-control--compact"
                        id="omoTensionDescription"
                        name="description"
                        rows="3"
                        placeholder="<?= htmlspecialchars(omoInterfaceUiT('decrire_le_besoin_la_situation_ou_la_question_ouverte'), ENT_QUOTES, 'UTF-8') ?>"
                        required
                    ><?= htmlspecialchars($defaultDescription, ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <details class="generic-accordion" data-omo-tension-follow-up>
                    <summary><?= omoApiEscape(omoTensionT('follow_up')) ?></summary>
                    <div class="generic-accordion__content generic-stack generic-stack--compact">
                        <p class="generic-help-text" data-omo-tension-follow-up-help><?= omoApiEscape($listTexts['follow_up_help']) ?></p>
                        <div class="generic-stack generic-stack--compact" data-omo-tension-follow-up-fields></div>
                    </div>
                </details>
                <template data-omo-tension-date-template>
                    <div class="generic-date-input" data-generic-date-input>
                        <input class="generic-form-control" type="text" data-generic-date-text placeholder="<?= omoApiEscape($listTexts['date_placeholder']) ?>">
                        <span class="generic-date-input__picker">
                            <img class="black-icon" width="16" height="16" src="/omo/images/tools/calendar.png" alt="">
                            <input type="date" data-generic-date-picker aria-label="<?= omoApiEscape($listTexts['open_calendar']) ?>">
                        </span>
                    </div>
                </template>

                <div class="generic-form-field">
                    <label class="generic-checkbox">
                        <input type="checkbox" name="is_handled" value="1" aria-describedby="omoTensionHandledHelp" disabled>
                        <span><?= omoApiEscape($listTexts['handled']) ?></span>
                    </label>
                    <small class="generic-help-text" id="omoTensionHandledHelp"><?= omoApiEscape($listTexts['handled_help']) ?></small>
                </div>

                <div class="omo-tension-popup__actions generic-action-row">
                    <button type="button" class="generic-action-button generic-action-button--secondary" data-omo-tension-cancel><?= htmlspecialchars(omoInterfaceUiT('annuler'), ENT_QUOTES, 'UTF-8') ?></button>
                    <button type="submit" class="generic-action-button generic-action-button--main" id="omoTensionSubmit"><?= htmlspecialchars(omoInterfaceUiT('enregistrer'), ENT_QUOTES, 'UTF-8') ?></button>
                </div>
            </form>
        </div>
        <?php foreach ($listViews as $name => $view): ?>
            <div class="generic-tabs__panel generic-section generic-section--stack" id="<?= omoApiEscape($view['id']) ?>" data-generic-tab-panel data-omo-tension-list-view="<?= omoApiEscape($name) ?>" hidden>
                <div class="generic-action-row">
                    <button type="button" class="generic-action-button generic-action-button--secondary" data-omo-tension-refresh><?= omoApiEscape(omoTensionT('refresh')) ?></button>
                </div>
                <p class="generic-help-text" data-omo-tension-list-status role="status"></p>
                <div class="generic-stack generic-stack--compact" id="<?= omoApiEscape($view['listId']) ?>" data-omo-tension-list></div>
            </div>
        <?php endforeach; ?>
            </div>
        </div>
        <div class="generic-feedback" id="omoTensionFeedback" aria-live="polite" hidden></div>
        </div>
    <?php endif; ?>
</div>
<script src="<?= commonAssetUrl('/omo/api/tension_popup.js') ?>"></script>

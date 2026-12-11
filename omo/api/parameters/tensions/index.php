<?php
require_once dirname(__DIR__, 2) . '/bootstrap.php';
require_once __DIR__ . '/shared.php';

use dbObject\{Tension, TensionSettings};

$organizationId = (int)($_SESSION['currentOrganization'] ?? 0);
if (!omoTensionSettingsCanManage($organizationId)) {
    http_response_code(403);
    echo '<p class="generic-drawer-content">' . omoApiEscape(omoTensionSettingsT('forbidden')) . '</p>';
    return;
}
$settings = TensionSettings::forOrganization($organizationId);
?>
<form class="generic-drawer-content generic-form-stack" data-omo-tension-settings method="post" action="/omo/api/parameters/tensions/save.php">
    <input type="hidden" name="organization_id" value="<?= $organizationId ?>">
    <input type="hidden" name="_csrf" value="<?= omoApiEscape(commonCsrfToken()) ?>">
    <input type="hidden" name="revision" value="<?= (int)$settings->get('revision') ?>">

    <p class="generic-description"><?= omoApiEscape(omoTensionSettingsT('description')) ?></p>
    <div class="generic-form-stack" data-tension-settings-types></div>
    <div class="generic-action-row">
        <button type="button" class="generic-action-button generic-action-button--secondary" data-tension-add-type><?= omoApiEscape(omoTensionSettingsT('add_type')) ?></button>
    </div>

    <template data-tension-type-template>
        <details class="generic-accordion generic-accordion--inset" data-tension-settings-type>
            <summary data-tension-type-heading></summary>
            <div class="generic-drawer-content generic-form-stack generic-form-stack--compact">
                <label class="generic-form-field">
                    <span class="generic-form-label"><?= omoApiEscape(omoTensionSettingsT('type_label')) ?></span>
                    <input class="generic-form-control" type="text" maxlength="<?= TensionSettings::LABEL_LENGTH ?>" data-tension-type-label>
                </label>
                <label class="generic-checkbox">
                    <input type="checkbox" value="1" data-tension-type-active>
                    <span><?= omoApiEscape(omoTensionSettingsT('type_active')) ?></span>
                </label>
                <div class="generic-form-stack generic-form-stack--compact" data-tension-settings-fields></div>
                <div class="generic-action-row">
                    <button type="button" class="generic-action-button generic-action-button--secondary" data-tension-remove-type hidden><?= omoApiEscape(omoTensionSettingsT('remove_new_type')) ?></button>
                    <button type="button" class="generic-action-button generic-action-button--secondary" data-tension-add-field><?= omoApiEscape(omoTensionSettingsT('add_field')) ?></button>
                </div>
            </div>
        </details>
    </template>

    <template data-tension-field-template>
        <div class="generic-soft-panel generic-form-stack generic-form-stack--compact" data-tension-settings-field>
            <div class="generic-form-grid generic-form-grid--pair generic-form-grid--compact">
                <label class="generic-form-field">
                    <span class="generic-form-label"><?= omoApiEscape(omoTensionSettingsT('field_label')) ?></span>
                    <input class="generic-form-control" type="text" maxlength="<?= TensionSettings::LABEL_LENGTH ?>" data-tension-field-label>
                </label>
                <label class="generic-form-field">
                    <span class="generic-form-label"><?= omoApiEscape(omoTensionSettingsT('field_format')) ?></span>
                    <select class="generic-form-control" data-tension-field-format>
                        <option value="<?= TensionSettings::FORMAT_TEXT ?>"><?= omoApiEscape(omoTensionSettingsT('text')) ?></option>
                        <option value="<?= TensionSettings::FORMAT_DATE ?>"><?= omoApiEscape(omoTensionSettingsT('date')) ?></option>
                    </select>
                </label>
            </div>
            <label class="generic-checkbox">
                <input type="checkbox" value="1" data-tension-field-active>
                <span><?= omoApiEscape(omoTensionSettingsT('field_active')) ?></span>
            </label>
            <button type="button" class="generic-action-button generic-action-button--secondary" data-tension-remove-field hidden><?= omoApiEscape(omoTensionSettingsT('remove_new_field')) ?></button>
        </div>
    </template>

    <p class="generic-feedback generic-feedback--collapse-empty" role="status" aria-live="polite" data-tension-settings-feedback></p>
    <div class="generic-drawer-footer generic-drawer-footer--sticky">
        <button type="submit" class="generic-action-button generic-action-button--main"><?= omoApiEscape(omoTensionSettingsT('save')) ?></button>
    </div>
</form>
<?= commonPageScriptTags('/omo/api/parameters/tensions/index.js', [
    'types' => $settings->getTypes(),
    'typeLabels' => Tension::typeOptions(),
    'fieldLabels' => Tension::followUpLabels(),
    'maxTypes' => TensionSettings::MAX_TYPES,
    'maxFields' => TensionSettings::MAX_FIELDS,
    'newType' => omoTensionSettingsT('new_type'),
    'error' => omoTensionSettingsT('error'),
    'saving' => omoTensionSettingsT('saving'),
]) ?>

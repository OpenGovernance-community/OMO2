window.commonPageScripts = window.commonPageScripts || {};
window.commonPageScripts['/omo/api/parameters/tensions/index.js'] = function (config, pageScript) {
    const form = pageScript.previousElementSibling;
    if (!form?.matches('[data-omo-tension-settings]') || form.dataset.tensionSettingsReady) { return; }
    form.dataset.tensionSettingsReady = '1';

    const types = form.querySelector('[data-tension-settings-types]');
    const addTypeButton = form.querySelector('[data-tension-add-type]');
    const typeTemplate = form.querySelector('[data-tension-type-template]');
    const fieldTemplate = form.querySelector('[data-tension-field-template]');
    const feedback = form.querySelector('[data-tension-settings-feedback]');
    const save = form.querySelector('[type="submit"]');
    const saveLabel = save.textContent;

    function newKey(prefix) {
        const bytes = window.crypto.getRandomValues(new Uint8Array(8));
        return prefix + '_' + Array.from(bytes, byte => byte.toString(16).padStart(2, '0')).join('');
    }

    function addField(typeKey, container, key, field, isNew) {
        const row = fieldTemplate.content.firstElementChild.cloneNode(true);
        row.dataset.tensionSettingsField = key;
        const label = row.querySelector('[data-tension-field-label]');
        label.name = typeKey + '[' + key + '][label]';
        label.placeholder = config.fieldLabels[key] || '';
        label.required = !label.placeholder;
        label.value = field.label;
        const format = row.querySelector('[data-tension-field-format]');
        format.name = typeKey + '[' + key + '][format]';
        format.value = field.format;
        const active = row.querySelector('[data-tension-field-active]');
        active.name = typeKey + '[' + key + '][active]';
        active.checked = field.active;
        const remove = row.querySelector('[data-tension-remove-field]');
        remove.hidden = !isNew;
        remove.addEventListener('click', () => {
            row.remove();
            container.closest('[data-tension-settings-type]').querySelector('[data-tension-add-field]').disabled = false;
        });
        container.appendChild(row);
        if (isNew) { label.focus(); }
    }

    function addType(key, definition, isNew) {
        const card = typeTemplate.content.firstElementChild.cloneNode(true);
        card.dataset.tensionSettingsType = key;
        const heading = card.querySelector('[data-tension-type-heading]');
        const label = card.querySelector('[data-tension-type-label]');
        label.name = key + '[label]';
        label.placeholder = config.typeLabels[key] || '';
        label.required = !label.placeholder;
        label.value = definition.label;
        const syncHeading = () => { heading.textContent = label.value.trim() || label.placeholder || config.newType; };
        label.addEventListener('input', syncHeading);
        syncHeading();
        const active = card.querySelector('[data-tension-type-active]');
        active.name = key + '[active]';
        active.checked = definition.active;
        const fields = card.querySelector('[data-tension-settings-fields]');
        Object.entries(definition.fields).forEach(([fieldKey, field]) => addField(key, fields, fieldKey, field, false));
        const add = card.querySelector('[data-tension-add-field]');
        add.disabled = fields.children.length >= config.maxFields;
        add.addEventListener('click', () => {
            addField(key, fields, newKey('field'), { label: '', format: 'text', active: true }, true);
            add.disabled = fields.children.length >= config.maxFields;
        });
        const remove = card.querySelector('[data-tension-remove-type]');
        remove.hidden = !isNew;
        remove.addEventListener('click', () => {
            card.remove();
            addTypeButton.disabled = false;
            addTypeButton.focus();
        });
        types.appendChild(card);
        if (isNew) {
            card.open = true;
            label.focus();
        }
        addTypeButton.disabled = types.children.length >= config.maxTypes;
    }

    function readConfiguration() {
        const catalog = {};
        for (const card of types.children) {
            const fields = {};
            for (const row of card.querySelectorAll('[data-tension-settings-field]')) {
                fields[row.dataset.tensionSettingsField] = {
                    label: row.querySelector('[data-tension-field-label]').value,
                    format: row.querySelector('[data-tension-field-format]').value,
                    active: row.querySelector('[data-tension-field-active]').checked
                };
            }
            catalog[card.dataset.tensionSettingsType] = {
                label: card.querySelector('[data-tension-type-label]').value,
                active: card.querySelector('[data-tension-type-active]').checked,
                fields
            };
        }
        return catalog;
    }

    Object.entries(config.types).forEach(([key, definition]) => addType(key, definition, false));
    window.commonDrawerMarkSaved?.(form);
    addTypeButton.addEventListener('click', () => addType(newKey('type'), { label: '', active: true, fields: {} }, true));
    form.addEventListener('invalid', event => {
        const card = event.target.closest('[data-tension-settings-type]');
        if (card) { card.open = true; }
    }, true);

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (save.disabled) { return; }
        feedback.textContent = '';
        const body = new FormData();
        ['_csrf', 'organization_id', 'revision'].forEach(name => body.set(name, form.elements.namedItem(name).value));
        body.set('configuration', JSON.stringify(readConfiguration()));
        save.disabled = true;
        save.textContent = config.saving;
        addTypeButton.disabled = true;
        types.inert = true;
        try {
            const response = await fetch(form.action, { method: 'POST', credentials: 'same-origin', body, headers: { Accept: 'application/json' } });
            const result = await response.json();
            if (response.status === 422 || response.status === 409) {
                feedback.textContent = result.message;
                return;
            }
            if (!response.ok || !result.status) { throw new Error(result.message || config.error); }
            form.elements.revision.value = result.revision;
            form.querySelectorAll('[data-tension-remove-type], [data-tension-remove-field]').forEach(button => { button.hidden = true; });
            window.commonDrawerMarkSaved?.(form);
            if (window.commonNotify) { window.commonNotify(result.message, 'success'); }
            else { feedback.textContent = result.message; }
        } catch (error) {
            if (window.commonNotify) { window.commonNotify(error.message, 'error'); }
            else { feedback.textContent = error.message; }
        } finally {
            types.inert = false;
            addTypeButton.disabled = types.children.length >= config.maxTypes;
            save.disabled = false;
            save.textContent = saveLabel;
        }
    });
};

var omoUiText = window.omoUiText || function (key, fallback) { return fallback; };
(function () {
    if (typeof window.__omoPopupCleanup === 'function') {
        window.__omoPopupCleanup();
    }

    const root = document.getElementById('omoTensionPopup');
    if (!root) { return; }

    const form = document.getElementById('omoTensionForm');
    const feedback = document.getElementById('omoTensionFeedback');
    const titleInput = document.getElementById('omoTensionTitle');
    const titleHint = root.querySelector('[data-omo-tension-title-hint]');
    const submitButton = document.getElementById('omoTensionSubmit');
    const cancelButton = root.querySelector('[data-omo-tension-cancel]');
    const texts = JSON.parse(root.dataset.texts || '{}');
    const config = JSON.parse(root.dataset.formConfig || '{}');
    const createTab = root.querySelector('[data-generic-tab-target="omoTensionCreatePanel"]');
    const createLabel = createTab?.textContent;
    const noTarget = root.querySelector('[data-omo-tension-no-target]');
    const followUp = root.querySelector('[data-omo-tension-follow-up]');
    const followUpFields = root.querySelector('[data-omo-tension-follow-up-fields]');
    const followUpHelp = root.querySelector('[data-omo-tension-follow-up-help]');
    const dateTemplate = root.querySelector('[data-omo-tension-date-template]');
    const handled = form?.elements.namedItem('is_handled');
    const handledHelp = root.querySelector('#omoTensionHandledHelp');
    const targetLabel = form?.querySelector('[data-holon-target-label]');
    const targetButton = form?.querySelector('[data-holon-target-selector]');
    const views = Array.from(root.querySelectorAll('[data-omo-tension-list-view]'), panel => ({
        name: panel.dataset.omoTensionListView,
        panel,
        tab: root.querySelector('[data-generic-tab-target="' + panel.id + '"]'),
        list: panel.querySelector('[data-omo-tension-list]'),
        status: panel.querySelector('[data-omo-tension-list-status]'),
        refresh: panel.querySelector('[data-omo-tension-refresh]'),
        items: new Map(),
        loaded: false,
        loading: false,
        reloadRequested: false
    }));
    const requests = new AbortController();
    let disposed = false;
    let saving = false;
    let openMenu = null;
    let editView = null;
    let creationTarget = null;
    let visibilityChanged = false;
    let followUpValues = {};
    let previousLabels = {};

    function text(key, params) {
        let value = texts[key] || key;
        Object.keys(params || {}).forEach(function (name) {
            value = value.replace('{' + name + '}', String(params[name]));
        });
        return value;
    }

    function setFeedback(message, type) {
        if (disposed) { return; }
        if (feedback) {
            feedback.textContent = '';
            feedback.hidden = true;
        }
        const notify = window.commonNotify || window.omoNotify;
        if (message && typeof notify === 'function') {
            notify(String(message), type);
        } else if (feedback && message) {
            feedback.hidden = false;
            feedback.textContent = message;
            feedback.classList.toggle('is-error', type === 'error');
            feedback.classList.toggle('is-success', type === 'success');
        }
    }

    async function request(url, options) {
        const response = await fetch(url, Object.assign({
            credentials: 'same-origin',
            signal: requests.signal,
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }, options));
        const data = await response.json().catch(function () { return null; });
        if (!response.ok || !data || !data.status) {
            const error = new Error(data && data.message ? data.message : 'request_failed');
            error.status = response.status;
            throw error;
        }
        return data;
    }

    function errorMessage(error, fallback) {
        return error && error.message && error.message !== 'request_failed' ? error.message : fallback;
    }

    function refreshTitleHint() {
        if (!titleInput || !titleHint) { return true; }
        const value = titleInput.value.trim();
        const wordCount = value ? value.split(/\s+/).filter(Boolean).length : 0;
        const isValid = wordCount <= 3;
        titleHint.textContent = wordCount > 0
            ? wordCount + omoUiText('3_mots', ' / 3 mots')
            : omoUiText('3_mots_maximum', '3 mots maximum.');
        titleHint.style.color = isValid ? '' : '#b91c1c';
        return isValid;
    }

    function refreshForm() {
        const type = form.elements.tension_type.value;
        const visibility = form.elements.visibility_type.value;
        root.querySelector('#omoTensionVisibilityHelp').textContent = config.visibilityHelp[visibility] || '';
        form.hidden = !editView && !config.canCreate;
        noTarget.hidden = !form.hidden;
        targetButton.hidden = !config.canCreate;
        followUpHelp.textContent = config.followUpHelp[type] || text('follow_up_help');
        for (const option of form.elements.tension_type.options) {
            option.hidden = !config.types[option.value].active && option.value !== type;
        }
        refreshHandledState();
        refreshTitleHint();
    }

    function rememberFollowUp() {
        for (const input of followUpFields.querySelectorAll('[data-omo-tension-answer]')) {
            followUpValues[input.dataset.omoTensionAnswer] = input.value;
        }
    }

    function renderFollowUp() {
        const fields = config.types[form.elements.tension_type.value]?.fields || {};
        followUpFields.replaceChildren();
        for (const [key, field] of Object.entries(fields)) {
            if (field.active) { appendFollowUpField(key, field.label, field.format, true); }
        }
        for (const [key, value] of Object.entries(followUpValues)) {
            if (!fields[key]?.active && value.trim()) {
                const label = fields[key]?.label || previousLabels[key] || Object.values(config.types)
                    .find(definition => definition.fields[key])?.fields[key].label;
                appendFollowUpField(key, label || text('previous_field'), 'text', false);
            }
        }
        followUp.hidden = !followUpFields.childElementCount;
    }

    function appendFollowUpField(key, label, format, configured) {
        const row = element('div', 'omo-tension-popup__field generic-form-field');
        const caption = element('label', '', label);
        row.appendChild(caption);
        let input;
        if (format === 'date') {
            const date = dateTemplate.content.firstElementChild.cloneNode(true);
            input = date.querySelector('[data-generic-date-text]');
            input.maxLength = 16;
            row.appendChild(date);
        } else {
            input = element('textarea', 'generic-form-control generic-form-control--compact');
            input.rows = 2;
            input.maxLength = config.followUpLength;
            row.appendChild(input);
        }
        input.id = caption.htmlFor = 'omoTension-' + key;
        input.name = 'follow_up[' + key + ']';
        input.value = followUpValues[key] || '';
        input.dataset.omoTensionAnswer = key;
        if (configured) { input.dataset.omoTensionRequiredForHandled = ''; }
        followUpFields.appendChild(row);
    }

    function firstIncompleteField() {
        const fields = [titleInput, form.elements.description, ...followUpFields.querySelectorAll('[data-omo-tension-required-for-handled]')];
        return fields.find(input => {
            const value = input.value.trim();
            if (!value) { return true; }
            if (!input.hasAttribute('data-generic-date-text') || value.toLowerCase() === 'n/a') { return false; }
            if (!/^\d{4}-\d{2}-\d{2}$/.test(value)) { return true; }
            const date = new Date(value);
            return !Number.isFinite(date.getTime()) || date.getUTCFullYear() < 1 || date.toISOString().slice(0, 10) !== value;
        });
    }

    function refreshHandledState() {
        const incomplete = Boolean(firstIncompleteField());
        handled.disabled = incomplete && !handled.checked;
        handledHelp.hidden = !incomplete;
    }

    function openEditor(item, view) {
        if (!form || saving) { return; }
        if (config.catalogRevision !== view.catalogRevision || !config.types[item.type]) {
            setFeedback(text('catalog_stale'), 'error');
            return;
        }
        if (window.commonDrawerConfirmDiscard?.(form) === false) { return; }
        if (!editView) {
            creationTarget = { id: form.elements.IDholon.value, label: targetLabel.value };
        }
        editView = view;
        form.elements.id.value = item.id;
        form.elements.revision.value = item.revision;
        form.elements.title.value = item.title;
        form.elements.description.value = item.description;
        form.elements.tension_type.value = item.type;
        form.elements.visibility_type.value = item.visibility;
        form.elements.IDholon.value = item.holonId;
        targetLabel.value = item.holon || config.organizationLabel;
        followUpValues = Object.assign({}, item.followUp);
        previousLabels = item.followUpLabels || {};
        handled.checked = item.handled;
        renderFollowUp();
        followUp.open = Object.keys(followUpValues).length > 0;
        createTab.textContent = text('edit_title');
        refreshForm();
        window.commonDrawerMarkSaved?.(form);
        createTab.click();
        titleInput.focus();
    }

    function resetForm(target) {
        form.reset();
        form.elements.id.value = '0';
        form.elements.revision.value = '0';
        form.elements.IDholon.value = target.id;
        targetLabel.value = target.label;
        titleInput.value = '';
        form.elements.description.value = '';
        followUpValues = {};
        previousLabels = {};
        renderFollowUp();
        followUp.open = false;
        visibilityChanged = false;
        refreshForm();
        window.commonDrawerMarkSaved?.(form);
    }

    function closeEditor() {
        const view = editView;
        editView = null;
        resetForm(creationTarget);
        creationTarget = null;
        createTab.textContent = createLabel;
        view.tab.click();
        view.refresh.focus();
    }

    function closeMenu(restoreFocus) {
        if (!openMenu) { return; }
        const toggle = openMenu.querySelector('[data-omo-tension-menu]');
        openMenu.querySelector('[role="menu"]').hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        if (restoreFocus) { toggle.focus(); }
        openMenu = null;
    }

    function element(tag, className, value) {
        const node = document.createElement(tag);
        node.className = className;
        if (value !== undefined) { node.textContent = value; }
        return node;
    }

    function renderList(view) {
        if (openMenu && view.list.contains(openMenu)) { closeMenu(false); }
        view.list.replaceChildren();
        view.items.forEach(function (item) {
            const row = element('article', 'omo-tension-popup__entry generic-soft-panel');
            row.dataset.tensionId = String(item.id);
            const copy = element('div', 'omo-tension-popup__entry-copy generic-stack generic-stack--compact');
            copy.appendChild(element('h3', 'generic-card-title generic-card-title--medium', item.title));
            const date = /^\d{4}-\d{2}-\d{2}/.test(item.date || '')
                ? item.date.slice(0, 10).split('-').reverse().join('.') : '';
            copy.appendChild(element('p', 'generic-help-text', [item.holon, item.author, date].filter(Boolean).join(' · ')));
            const audience = [config.visibilityOptions[item.visibility], item.visibilityTarget].filter(Boolean).join(' – ');
            copy.appendChild(element('p', 'generic-help-text', [item.typeLabel, audience, text(item.handled ? 'handled' : 'open')].filter(Boolean).join(' · ')));
            copy.appendChild(element('p', 'omo-tension-popup__entry-description generic-description generic-description--small', item.description));
            const followUpItems = Object.entries(item.followUp || {});
            if (followUpItems.length) {
                const details = element('details', 'generic-accordion');
                const fields = element('dl', 'generic-accordion__content generic-stack generic-stack--compact');
                for (const [field, value] of followUpItems) {
                    const pair = element('div', 'generic-stack generic-stack--flush');
                    pair.append(element('dt', 'generic-help-text', item.followUpLabels[field] || text('previous_field')),
                        element('dd', 'omo-tension-popup__entry-description generic-description generic-description--small', value));
                    fields.appendChild(pair);
                }
                details.append(element('summary', '', text('follow_up')), fields);
                copy.appendChild(details);
            }
            row.appendChild(copy);
            if (item.canEdit || item.canDelete) {
                const menu = element('div', 'omo-tension-popup__menu generic-menu');
                const toggle = element('button', 'generic-menu-toggle', '...');
                toggle.type = 'button';
                toggle.dataset.omoTensionMenu = '';
                toggle.setAttribute('aria-label', text('actions', { title: item.title }));
                toggle.setAttribute('aria-haspopup', 'menu');
                toggle.setAttribute('aria-expanded', 'false');
                const panel = element('div', 'generic-menu-panel generic-menu-panel--anchored');
                panel.id = 'omoTensionMenu-' + view.name + '-' + item.id;
                panel.setAttribute('role', 'menu');
                toggle.setAttribute('aria-controls', panel.id);
                panel.hidden = true;
                if (item.canEdit) {
                    const edit = element('button', 'generic-menu-item', text('edit'));
                    edit.type = 'button';
                    edit.setAttribute('role', 'menuitem');
                    edit.dataset.omoTensionEdit = String(item.id);
                    panel.appendChild(edit);
                }
                if (item.canDelete) {
                    const remove = element('button', 'generic-menu-item generic-menu-item--danger', text('delete'));
                    remove.type = 'button';
                    remove.setAttribute('role', 'menuitem');
                    remove.dataset.omoTensionDelete = String(item.id);
                    remove.dataset.tensionTitle = item.title;
                    panel.appendChild(remove);
                }
                menu.append(toggle, panel);
                row.appendChild(menu);
            }
            view.list.appendChild(row);
        });
        view.status.textContent = view.items.size ? '' : text(view.name === 'shared' ? 'empty_shared' : 'empty');
        view.status.hidden = view.items.size > 0;
    }

    async function loadList(view) {
        if (disposed) { return; }
        if (view.loading) {
            view.reloadRequested = true;
            return;
        }
        view.loaded = true;
        view.loading = true;
        view.refresh.disabled = true;
        view.list.setAttribute('aria-busy', 'true');
        view.status.hidden = false;
        view.status.textContent = text('loading');
        try {
            const url = new URL(root.dataset.listUrl, window.location.origin);
            url.searchParams.set('view', view.name);
            const data = await request(url.toString());
            if (!disposed && !view.reloadRequested) {
                view.catalogRevision = data.catalogRevision;
                view.items = new Map((data.items || []).map(item => [String(item.id), item]));
                renderList(view);
            }
        } catch (error) {
            if (!disposed) {
                view.items.clear();
                renderList(view);
                view.status.textContent = errorMessage(error, text('load_failed'));
            }
        } finally {
            view.loading = false;
            if (!disposed) {
                view.refresh.disabled = false;
                view.list.removeAttribute('aria-busy');
                if (view.reloadRequested) {
                    view.reloadRequested = false;
                    loadList(view);
                }
            }
        }
    }

    async function deleteTension(button, sourceView) {
        if (button.disabled || !window.confirm(text('confirm_delete', { title: button.dataset.tensionTitle }))) { return; }
        button.disabled = true;
        button.textContent = text('deleting');
        const data = new FormData();
        data.set('oid', root.dataset.defaultOid);
        data.set('id', button.dataset.omoTensionDelete);
        data.set('_csrf', root.dataset.csrf);
        try {
            const result = await request(root.dataset.deleteUrl, { method: 'POST', body: data });
            if (disposed) { return; }
            closeMenu(false);
            for (const view of views) {
                if (view.items.delete(button.dataset.omoTensionDelete)) { renderList(view); }
                if (view.loading) { view.reloadRequested = true; }
            }
            sourceView.refresh.focus();
            setFeedback(result.message || text('deleted'), 'success');
        } catch (error) {
            setFeedback(errorMessage(error, text('delete_failed')), 'error');
        } finally {
            if (!disposed) {
                button.disabled = false;
                button.textContent = text('delete');
            }
        }
    }

    function onDocumentClick(event) {
        if (openMenu && !openMenu.contains(event.target)) { closeMenu(false); }
    }

    function onKeydown(event) {
        if (event.key === 'Escape' && openMenu) {
            event.preventDefault();
            event.stopPropagation();
            closeMenu(true);
        }
    }

    const tabObserver = new MutationObserver(function () {
        views.forEach(view => {
            if (!view.panel.hidden && !view.loaded) { loadList(view); }
        });
    });
    for (const view of views) {
        tabObserver.observe(view.panel, { attributes: true, attributeFilter: ['hidden'] });
        view.list.addEventListener('click', function (event) {
            const toggle = event.target.closest('[data-omo-tension-menu]');
            if (toggle) {
                const menu = toggle.parentElement;
                const wasOpen = openMenu === menu;
                closeMenu(false);
                if (!wasOpen) {
                    openMenu = menu;
                    menu.querySelector('[role="menu"]').hidden = false;
                    toggle.setAttribute('aria-expanded', 'true');
                    menu.querySelector('[role="menuitem"]').focus();
                }
            }
            const edit = event.target.closest('[data-omo-tension-edit]');
            if (edit) {
                const item = view.items.get(edit.dataset.omoTensionEdit);
                closeMenu(false);
                if (item) { openEditor(item, view); }
            }
            const remove = event.target.closest('[data-omo-tension-delete]');
            if (remove) { deleteTension(remove, view); }
        });
        view.refresh.addEventListener('click', () => loadList(view));
    }
    if (views.length) {
        document.addEventListener('click', onDocumentClick);
        root.addEventListener('keydown', onKeydown);
        loadList(views[0]);
    }

    if (form) {
        titleInput.addEventListener('input', refreshTitleHint);
        form.addEventListener('input', refreshHandledState);
        handled.addEventListener('change', refreshHandledState);
        form.elements.tension_type.addEventListener('change', function () {
            rememberFollowUp();
            if (!editView && !visibilityChanged) {
                form.elements.visibility_type.value = config.defaultVisibility[form.elements.tension_type.value];
            }
            renderFollowUp();
            refreshForm();
        });
        form.elements.visibility_type.addEventListener('change', function () {
            visibilityChanged = true;
            refreshForm();
        });
        cancelButton.addEventListener('click', function () {
            if (saving || window.commonDrawerConfirmDiscard?.(form) === false) { return; }
            if (editView) { closeEditor(); }
            else if (typeof window.commonTopbarCloseModal === 'function') { window.commonTopbarCloseModal(); }
        });
        renderFollowUp();
        refreshForm();
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            if (saving) { return; }
            if (!refreshTitleHint()) {
                setFeedback(omoUiText('le_titre_doit_contenir_au_maximum_3_mots', 'Le titre doit contenir au maximum 3 mots.'), 'error');
                titleInput.focus();
                return;
            }
            const incomplete = handled.checked ? firstIncompleteField() : null;
            if (incomplete) {
                followUp.open = true;
                incomplete.focus();
                return;
            }
            const label = submitButton.textContent;
            const body = new FormData(form);
            rememberFollowUp();
            Object.entries(followUpValues).forEach(([key, value]) => body.set('follow_up[' + key + ']', value));
            body.set('is_handled', handled.checked ? '1' : '0');
            saving = true;
            setFeedback('', '');
            submitButton.disabled = true;
            submitButton.textContent = omoUiText('enregistrement', 'Enregistrement...');
            form.inert = true;
            form.setAttribute('aria-busy', 'true');
            try {
                const result = await request(root.dataset.submitUrl, { method: 'POST', body });
                if (disposed) { return; }
                form.inert = false;
                setFeedback(result.message || omoUiText('tension_enregistree', 'Tension enregistrée.'), 'success');
                if (editView) {
                    closeEditor();
                } else {
                    resetForm({ id: form.elements.IDholon.value, label: targetLabel.value });
                    titleInput.focus();
                }
                views.forEach(view => { if (view.loaded) { loadList(view); } });
            } catch (error) {
                setFeedback(errorMessage(error, omoUiText('impossible_d_enregistrer_la_tension', 'Impossible d’enregistrer la tension.')), 'error');
                if (editView && error.status === 409) { loadList(editView); }
            } finally {
                saving = false;
                if (!disposed) {
                    submitButton.disabled = false;
                    submitButton.textContent = label;
                    form.inert = false;
                    form.removeAttribute('aria-busy');
                }
            }
        });
    }

    window.__omoPopupCleanup = function () {
        disposed = true;
        requests.abort();
        tabObserver.disconnect();
        document.removeEventListener('click', onDocumentClick);
        closeMenu(false);
    };
})();

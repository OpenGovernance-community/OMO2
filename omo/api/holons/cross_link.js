window.commonPageScripts = window.commonPageScripts || {};
window.commonPageScripts['/omo/api/holons/cross_link.js'] = function (config) {
    const form = document.querySelector('[data-holon-cross-link]');
    if (!form) return;
    const circle = form.elements.circle;
    const submit = form.querySelector('[type="submit"]');
    const circleIds = Array.from(circle.options, option => Number(option.value)).filter(id => id > 0);
    let saving = false;

    function selectCircle(id) {
        if (saving) return;
        circle.value = circleIds.includes(id) ? String(id) : '';
        submit.disabled = !circle.value;
    }

    const picker = window.omoMountHolonScopePicker?.({
        host: form.querySelector('[data-circle-map]'),
        organizationId: config.organizationId,
        selectableHolonIds: circleIds,
        showModes: false,
        initialScope: 'local',
        allowEmptySelection: true,
        ignoreHolonAssignments: true,
        labelMode: 'context',
        onChange: selectCircle
    });
    window.__omoPopupCleanup = () => picker?.destroy();
    circle.addEventListener('change', () => {
        const id = Number(circle.value);
        selectCircle(id);
        picker?.setSelectedHolonId(id);
    });
    form.querySelector('[data-cancel]').addEventListener('click', () => window.commonTopbarCloseModal());
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (saving || !circleIds.includes(Number(circle.value))) return;
        saving = true;
        submit.disabled = true;
        const data = new FormData(form);
        circle.disabled = true;
        let result;
        try {
            const response = await fetch(form.action, {method: 'POST', body: data, credentials: 'same-origin'});
            result = await response.json().catch(() => null);
            if (!response.ok || !result?.status) throw new Error(result?.message || config.error);
        } catch (error) {
            window.omoNotify(error instanceof TypeError ? config.error : error.message || config.error, 'error');
            saving = false;
            circle.disabled = false;
            selectCircle(Number(circle.value));
            return;
        }
        const cid = Number(result.targetId);
        window.omoNotify(result.message, 'success');
        if (form.isConnected) {
            window.commonTopbarCloseModal();
            if (typeof navigate === 'function') navigate(config.organizationId, cid, null);
        }
        if (window.omoReloadStructureAndFocus) window.omoReloadStructureAndFocus(cid, {quickZoom: true});
        else window.dispatchEvent(new CustomEvent('omo-structure-refresh', {detail: {cid}}));
    });
};

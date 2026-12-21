(function () {
    'use strict';

    if (window.omoDecisionEnsureLifecycleStatusConsistency) {
        return;
    }

    function formatDateTimeLocal(date) {
        const pad = function (value) { return String(value).padStart(2, '0'); };
        return date.getFullYear()
            + '-' + pad(date.getMonth() + 1)
            + '-' + pad(date.getDate())
            + 'T' + pad(date.getHours())
            + ':' + pad(date.getMinutes());
    }

    function formatDateLabel(value) {
        const date = new Date(value);
        if (Number.isNaN(date.getTime())) {
            return value || '';
        }

        return new Intl.DateTimeFormat(document.documentElement.lang || 'fr-CH', {
            dateStyle: 'short',
            timeStyle: 'short'
        }).format(date);
    }

    function getScope(select) {
        return select.closest('[data-omo-decision-lifecycle-confirm-template]');
    }

    function getInput(scope, name) {
        return scope ? scope.querySelector('input[name="' + name + '"]') : null;
    }

    function clearPhase(toggle) {
        const section = toggle.closest('[data-omo-decision-schedule-phase]');
        if (!section || toggle.checked || toggle.disabled) return;

        const phase = section.dataset.omoDecisionSchedulePhase;
        const form = toggle.form;
        section.querySelectorAll('input[type="datetime-local"]').forEach(function (input) {
            input.value = '';
        });
        if (!form) return;
        if (phase === 'evaluation') {
            const warning = form.querySelector('[data-omo-decision-evaluation-warning]');
            if (warning) warning.hidden = true;
        }

        // A selected phase would otherwise recreate its start date on submit.
        const status = form.querySelector('select[name="status"]');
        if (!status || (status.value !== phase && status.value !== 'scheduled')) return;
        const otherStart = getInput(form, phase === 'evaluation' ? 'consultation_start_at' : 'evaluation_start_at');
        status.value = otherStart && otherStart.value ? 'scheduled' : 'draft';
        status.dataset.omoDecisionLifecyclePreviousStatus = status.value;
    }

    function adjustDates(scope, now) {
        const nowValue = formatDateTimeLocal(now);
        const consultationStart = getInput(scope, 'consultation_start_at');
        const consultationEnd = getInput(scope, 'consultation_end_at');
        const evaluationStart = getInput(scope, 'evaluation_start_at');

        if (consultationStart && consultationStart.value && new Date(consultationStart.value) > now) {
            consultationStart.value = nowValue;
        }
        if (consultationStart && consultationStart.value && consultationEnd && (!consultationEnd.value || new Date(consultationEnd.value) > now)) {
            consultationEnd.value = nowValue;
        }
        if (evaluationStart) {
            evaluationStart.value = nowValue;
        }
    }

    function adjustConsultationStart(scope, now) {
        const consultationStart = getInput(scope, 'consultation_start_at');
        if (consultationStart) {
            consultationStart.value = formatDateTimeLocal(now);
        }
    }

    function ensure(select) {
        const scope = getScope(select);
        if (!scope || !['consultation', 'evaluation'].includes(select.value)) {
            select.dataset.omoDecisionLifecyclePreviousStatus = select.value;
            return true;
        }

        const isConsultation = select.value === 'consultation';
        const startInput = getInput(scope, isConsultation ? 'consultation_start_at' : 'evaluation_start_at');
        if (!startInput) {
            return true;
        }

        const now = new Date();
        // An unscheduled phase starts immediately when its status is selected.
        // Record that start silently so the existing save validation stays consistent.
        if (!startInput.value) {
            const toggle = startInput.closest('[data-omo-decision-schedule-phase]')?.querySelector('[data-generic-accordion-toggle]');
            if (toggle && !toggle.checked && !toggle.disabled) toggle.click();
            if (isConsultation) {
                adjustConsultationStart(scope, now);
            } else {
                adjustDates(scope, now);
            }
            select.dataset.omoDecisionLifecyclePreviousStatus = select.value;
            return true;
        }
        const startDate = new Date(startInput.value);
        if (!Number.isNaN(startDate.getTime()) && startDate <= now) {
            select.dataset.omoDecisionLifecyclePreviousStatus = select.value;
            return true;
        }

        const template = scope.getAttribute(isConsultation
            ? 'data-omo-decision-lifecycle-consultation-confirm-template'
            : 'data-omo-decision-lifecycle-confirm-template') || '';
        const message = template.replace('{date}', formatDateLabel(startInput.value));
        if (window.confirm(message)) {
            if (isConsultation) {
                adjustConsultationStart(scope, now);
            } else {
                adjustDates(scope, now);
            }
            select.dataset.omoDecisionLifecyclePreviousStatus = select.value;
            return true;
        }

        select.value = select.dataset.omoDecisionLifecyclePreviousStatus || 'scheduled';
        return false;
    }

    window.omoDecisionEnsureLifecycleStatusConsistency = function (scope) {
        const select = scope ? scope.querySelector('select[name="status"]') : null;
        return !select || ensure(select);
    };

    document.addEventListener('focusin', function (event) {
        const select = event.target.closest('select[name="status"]');
        if (select && !select.dataset.omoDecisionLifecyclePreviousStatus) {
            select.dataset.omoDecisionLifecyclePreviousStatus = select.value;
        }
    });

    document.addEventListener('change', function (event) {
        if (event.target.matches('input[type="checkbox"][data-generic-accordion-toggle]')) {
            clearPhase(event.target);
            return;
        }
        const select = event.target.closest('select[name="status"]');
        if (select && getScope(select)) {
            ensure(select);
        }
    });

    document.addEventListener('submit', function (event) {
        const form = event.target.closest('form[data-omo-decision-lifecycle-confirm-template]');
        if (form && !window.omoDecisionEnsureLifecycleStatusConsistency(form)) {
            event.preventDefault();
            event.stopImmediatePropagation();
        }
    }, true);
}());

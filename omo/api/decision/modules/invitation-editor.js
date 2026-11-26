(function () {
    'use strict';

    if (typeof window.omoDecisionInitInvitationEditors !== 'function') {
        window.omoDecisionInitInvitationEditors = function (root) {
            var scope = root && root.querySelectorAll ? root : document;
            if (typeof window.initGenericComponents === 'function') {
                window.initGenericComponents(scope);
            }

            scope.querySelectorAll('[data-omo-decision-invitations-editor]').forEach(function (editor) {
                if (editor.dataset.omoDecisionInvitationsReady === '1') {
                    return;
                }

                editor.dataset.omoDecisionInvitationsReady = '1';
                editor.querySelectorAll('[data-omo-decision-holon-toggle]').forEach(function (toggle) {
                    if (toggle.dataset.omoDecisionBound === '1') {
                        return;
                    }

                    toggle.dataset.omoDecisionBound = '1';
                    toggle.addEventListener('click', function (event) {
                        event.preventDefault();
                        event.stopPropagation();
                        var node = toggle.closest('[data-omo-decision-holon-node]');
                        var children = node ? node.querySelector('[data-omo-decision-holon-children]') : null;
                        if (children) {
                            var expanded = toggle.getAttribute('aria-expanded') === 'true';
                            toggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
                            children.hidden = expanded;
                        }
                    });
                });
            });
        };

        document.addEventListener('click', function (event) {
            var button = event.target instanceof Element && event.target.closest('[data-omo-decision-invitations-open]');
            if (!button || button.disabled) {
                return;
            }

            var url = button.getAttribute('data-omo-decision-invitations-url');
            var draft = button.getAttribute('data-omo-decision-invitations-draft') === '1';
            var form = button.closest('form');
            var openModal = button.closest('#commonTopbarModalBody') && typeof window.commonTopbarPushModal === 'function'
                ? window.commonTopbarPushModal
                : window.commonTopbarOpenModal;
            if (!url || (draft && !form) || typeof openModal !== 'function') {
                return;
            }

            if (draft && form.id !== '') {
                var draftUrl = new URL(url, window.location.origin);
                draftUrl.searchParams.set('draft_form_id', form.id);
                url = draftUrl.toString();
            }
            window.omoDecisionInvitationDraftTargetForm = draft ? form : null;
            event.preventDefault();
            openModal(button.getAttribute('data-omo-decision-invitations-title') || button.textContent.trim(), url, 'fetch', {
                keepDrawerOpen: Boolean(button.closest('#commonTopbarDrawerBody'))
            });
        });
    }

    window.omoDecisionInitInvitationEditors(document);
})();

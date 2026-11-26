'use strict';

// Run with Playwright on NODE_PATH and local Edge.
const assert = require('node:assert/strict');
const path = require('node:path');
const {chromium} = require('playwright');
const root = path.join(__dirname, '..');
const popupScript = '/omo/api/decision/invitations_popup.js';
const popup = `<form id="omoDecisionInvitationsPopupForm" data-omo-decision-invitations-draft="1">
    <div data-generic-tabs>
        <div class="generic-tabs__list">
            <button type="button" data-generic-tab data-generic-tab-target="omoDecisionInvitationsTabMembers">Membres</button>
            <button type="button" data-generic-tab data-generic-tab-target="omoDecisionInvitationsTabGuests">Invités</button>
        </div>
        <div id="omoDecisionInvitationsTabMembers" data-generic-tab-panel>
            <label><input type="checkbox" name="user_ids[]" value="10"><strong>Premier membre</strong></label>
            <label><input type="checkbox" name="user_ids[]" value="11"><strong>Deuxième membre</strong></label>
        </div>
        <div id="omoDecisionInvitationsTabGuests" data-generic-tab-panel hidden>
            <textarea name="emails"></textarea>
        </div>
    </div>
    <div id="omoDecisionInvitationsPopupFeedback"></div>
    <button type="submit" id="omoDecisionInvitationsPopupSubmit">Appliquer</button>
</form>
<script src="${popupScript}"></script>
<script>window.commonPageScripts[${JSON.stringify(popupScript)}]({guestsLabel: 'Invités'});</script>`;
const editor = `<div data-omo-decision-multi-editor>
    <form data-omo-decision-process-form>
        <div data-omo-decision-invitations-draft-fields hidden>
            <input type="hidden" name="invitation_inline_enabled" value="1">
        </div>
        <button type="button" data-omo-decision-invitations-open data-omo-decision-invitations-draft="1"
            data-omo-decision-invitations-url="/omo/api/decision/invitations_popup.php?draft=1">Inviter</button>
    </form>
    <div data-omo-decision-question-panel data-question-key="first">
        <form data-omo-decision-vote-form><input name="method" value="simple_vote"></form>
    </div>
    <div data-omo-decision-question-panel data-question-key="second" hidden>
        <form data-omo-decision-consent-form><input name="method" value="consent"></form>
    </div>
    <button type="button" data-omo-decision-multi-save>Enregistrer</button>
</div>`;

(async () => {
    const browser = await chromium.launch({channel: 'msedge', headless: true});
    try {
        for (const host of ['Drawer', 'Modal']) {
            const page = await browser.newPage();
            page.setDefaultTimeout(5000);
            const errors = [];
            page.on('pageerror', error => errors.push(error.message));
            await page.route('https://decision.test/**', route => {
                const pathname = new URL(route.request().url()).pathname;
                if (pathname === popupScript) {
                    return route.fulfill({contentType: 'text/javascript', path: path.join(root, popupScript.slice(1))});
                }
                return route.fulfill({contentType: 'text/html', body: pathname.endsWith('/invitations_popup.php') ? popup : ''});
            });
            await page.goto('https://decision.test');
            await page.setContent(`
                <div id="commonTopbarModal" hidden><h2 id="commonTopbarModalTitle"></h2><div id="commonTopbarModalBody"></div></div>
                <div id="commonTopbarDrawer" hidden><h2 id="commonTopbarDrawerTitle"></h2><div id="commonTopbarDrawerBody"></div></div>`);
            for (const file of ['common/assets/components.js', 'common/assets/topbar.js',
                'omo/api/decision/modules/invitation-editor.js', 'omo/api/decision/edit_shared.js']) {
                await page.addScriptTag({path: path.join(root, file)});
            }
            await page.evaluate(({host, editor}) => {
                window['commonTopbarOpen' + host]('Scrutin', editor, 'html');
                window.commonPageScripts['/omo/api/decision/edit_shared.js']({});
            }, {host, editor});

            const input = 'Alice Émond <alice@example.invalid>; "Dupont, Marie; équipe" <marie@example.invalid>';
            const modal = page.locator('#omoDecisionInvitationsPopupForm');
            const invite = page.getByRole('button', {name: 'Inviter', exact: true});
            await invite.click();
            for (const id of [10, 11]) {
                await modal.locator('input[value="' + id + '"]').check();
            }
            await modal.getByRole('tab', {name: 'Invités'}).click();
            await modal.locator('textarea').fill(input);
            await modal.getByRole('button', {name: 'Appliquer'}).click();

            await invite.click();
            assert.equal(await modal.locator('textarea:visible').inputValue(), input);
            await modal.getByRole('tab', {name: 'Membres'}).click();
            assert.equal(await modal.locator('input:checked').count(), 2);
            await modal.getByRole('button', {name: 'Appliquer'}).click();

            await page.evaluate(() => {
                window.fetch = async (_url, options) => {
                    window.savedGroups = options.body.getAll('groups[]');
                    return {ok: true, json: async () => ({status: true, results: []})};
                };
                window.commonNotify = () => {};
            });
            await page.getByRole('button', {name: 'Enregistrer', exact: true}).click();
            await page.waitForFunction(() => window.savedGroups?.length === 2);
            for (const group of await page.evaluate(() => window.savedGroups)) {
                const payload = new URLSearchParams(group);
                assert.equal(payload.get('invitation_emails'), input);
                assert.deepEqual(payload.getAll('invitation_user_ids[]'), ['10', '11']);
            }
            assert.deepEqual(errors, []);
            await page.close();
        }
        console.log('decision_invitation_draft_browser_test: OK');
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });

'use strict';

// Run with Playwright on NODE_PATH, local Edge and the PHP 8.5 Docker image.
const assert = require('node:assert/strict');
const path = require('node:path');
const {execFileSync} = require('node:child_process');
const {chromium} = require('playwright');
const root = path.join(__dirname, '..');
const fixtures = JSON.parse(execFileSync('docker', [
    'run', '--rm', '-i', '--network', 'none',
    '--mount', 'type=bind,source=' + root + ',target=/var/www/html,readonly',
    '--mount', 'type=bind,source=' + path.join(root, 'docker/app/.env') + ',target=/var/www/html/.env,readonly',
    '--workdir', '/var/www/html', '--entrypoint', 'php', 'openmyorganization-app:latest', '-d', 'display_errors=stderr',
], {
    cwd: root,
    encoding: 'utf8',
    input: `<?php
require 'shared_functions.php';
require 'common/translation_bundles.php';
require 'omo/translations.php';
require 'omo/api/decision/modules/context.php';
require 'omo/api/decision/modules/common.php';
class SourceLanguageCatalog {
    public static function isStorageAvailable(): bool { return false; }
}
class_alias(SourceLanguageCatalog::class, 'dbObject\\TranslationLanguage');
$escape = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$proposal = new dbObject\\DecisionProposal();
$proposal->set('title', 'Existing proposal');
$proposal->set('description', '<p>Existing description</p>');
$proposal->set('start_at', new DateTimeImmutable('2030-03-04 09:00 Europe/Zurich'));
$proposal->set('end_at', new DateTimeImmutable('2030-03-04 11:00 Europe/Zurich'));
$proposal->set('timezone', 'Europe/Zurich');
$group = new class extends dbObject\\DecisionGroup {
    public array $proposals;
    public function getProposals($activeOnly = false) { return $this->proposals; }
};
$group->proposals = [$proposal];
omoDecisionRenderProposalDiscussionAssets();
$fixtures = ['dates' => '<template data-omo-proposal-dates-template>' . omoDecisionRenderProposalDates([], $escape) . '</template>'];
foreach (['vote' => 'Vote', 'consent' => 'Consent', 'majority_judgment' => 'MajorityJudgment'] as $module => $name) {
    require_once 'omo/api/decision/modules/' . $module . '/module.php';
    $method = $module === 'vote' ? 'simple_vote' : $module;
    $group->set('evaluation_method', $method);
    $group->set('parameters', [$method => ['proposal_content' => ['title' => true, 'description' => true, 'date' => true]]]);
    $source = 'omoDecision' . $name . 'ModuleGetSourceLang';
    $render = 'omoDecision' . $name . 'ModuleRender';
    ob_start();
    $render([
        'context' => ['intent' => 'manage', 'canManage' => true, 'organizationId' => 0, 'targetHolonId' => 0, 'decisionGroup' => $group],
        'decision' => null, 'includeAssets' => false, 'lang' => [], 'sourceLang' => $source(), 'escape' => $escape,
    ]);
    $fixtures[$module] = ob_get_clean();
}
echo json_encode($fixtures, JSON_THROW_ON_ERROR);
`,
}));

(async () => {
    const browser = await chromium.launch({channel: 'msedge', headless: true});
    try {
        for (const [module, prefix] of [['vote', 'vote'], ['consent', 'consent'], ['majority_judgment', 'mj']]) {
            const page = await browser.newPage();
            page.setDefaultTimeout(5000);
            const errors = [];
            page.on('pageerror', error => errors.push(error.message));
            await page.setContent(fixtures.dates + fixtures[module]
                + '<div id="commonTopbarModal" hidden><h2 id="commonTopbarModalTitle"></h2><div id="commonTopbarModalBody"></div></div>'
                + '<div id="commonTopbarDrawer" hidden><h2 id="commonTopbarDrawerTitle"></h2><div id="commonTopbarDrawerBody"></div></div>');
            for (const file of ['common/assets/components.css', 'common/choice/proposal-dates.css', 'common/choice/decision_cards.css',
                'omo/api/decision/modules/' + module + '/module.css']) {
                await page.addStyleTag({path: path.join(root, file)});
            }
            for (const file of ['common/assets/topbar.js', 'omo/assets/js/simple-html-field.js', 'common/choice/proposal-dates.js',
                'common/choice/proposal-html.js', 'omo/api/decision/modules/vote-weight-editor.js', 'omo/api/decision/modules/' + module + '/module.js']) {
                await page.addScriptTag({path: path.join(root, file)});
            }
            await page.evaluate(method => {
                if (method === 'vote') {
                    window.commonPageScripts['/omo/api/decision/modules/vote/module.js']({isConsultationOnly: false});
                } else {
                    const init = method === 'consent' ? window.omoDecisionConsentInit : window.omoDecisionMajorityJudgmentInit;
                    init(document.body);
                }
            }, module);

            const selector = key => '[data-omo-decision-' + prefix + '-' + key + ']';
            const card = page.locator(selector('proposal-card')).first();
            const modal = page.locator('#commonTopbarModalBody');
            const openDetails = async (proposal = card) => {
                await proposal.locator(selector('proposal-menu-toggle')).click();
                await proposal.locator(selector('proposal-settings')).click();
            };
            const apply = () => modal.locator('[data-proposal-details-apply]').click();
            const dateField = key => '[data-omo-proposal-date-' + key + ']';
            await openDetails();
            assert.equal(await modal.locator('input[type="url"]').count(), 0);
            assert.equal(await modal.locator('[contenteditable="true"]').textContent(), 'Existing description');
            assert.equal(await modal.locator(dateField('day')).inputValue(), '2030-03-04');
            await modal.locator(dateField('day')).fill('2030-03-05');
            await modal.locator('[data-proposal-details-close]').click();
            assert.equal(await card.locator(dateField('day')).inputValue(), '2030-03-04', 'Closing discards the popup draft.');

            await openDetails();
            await modal.locator('[data-omo-proposal-html-editor]').evaluate(editor =>
                window.omoProposalHtml.setValue(editor, '<p>Updated <strong>description</strong></p>'));
            await modal.locator(dateField('multiple')).check();
            await modal.locator(dateField('end')).fill('2030-03-05T11:00');
            await apply();
            assert.equal(await card.locator(dateField('multiple')).isChecked(), true);
            const submittedFields = await card.evaluate(node => {
                const data = new FormData(node.closest('form'));
                return ['proposal_descriptions[]', 'proposal_start_at[]', 'proposal_end_at[]'].map(name => data.getAll(name)[0]);
            });
            assert.deepEqual(submittedFields, ['<p>Updated <strong>description</strong></p>', '2030-03-04T09:00', '2030-03-05T11:00']);

            const configure = async ({title, description, date, url}) => {
                await page.locator(selector('settings-open')).click();
                for (const [field, enabled] of Object.entries({title, description, date, url})) {
                    await modal.locator('[data-omo-decision-proposal-content-popup-' + field + ']').setChecked(enabled);
                }
                await modal.locator(selector('popup-apply')).click();
            };
            await configure({title: true, description: false, date: false, url: false});
            await card.locator(selector('proposal-menu-toggle')).click();
            assert.equal(await card.locator(selector('proposal-settings')).isVisible(), false, 'A title-only proposal is editable directly.');
            await configure({title: false, description: false, date: true, url: false});
            await page.locator(selector('proposal-add')).click();
            const newCard = page.locator(selector('proposal-card')).last();
            await openDetails(newCard);
            assert.equal(await modal.locator(dateField('day')).isVisible(), true, 'Date-only proposals also have details.');
            assert.equal(await modal.locator('[data-omo-proposal-html-editor], input[type="url"]').count(), 0);
            await modal.locator('[data-proposal-details-close]').click();

            await configure({title: false, description: true, date: false, url: false});
            const inlineDescription = card.locator('[contenteditable="true"]');
            assert.equal(await inlineDescription.textContent(), 'Updated description');
            await configure({title: true, description: true, date: false, url: false});
            await openDetails();
            assert.equal(await modal.locator('input[type="url"], [data-omo-proposal-dates]').count(), 0);
            await modal.locator('[data-omo-proposal-html-editor]').evaluate(editor =>
                window.omoProposalHtml.setValue(editor, '<p>Description only in this popup</p>'));
            await apply();
            await configure({title: false, description: true, date: false, url: false});
            assert.equal(await inlineDescription.textContent(), 'Description only in this popup');

            await configure({title: true, description: true, date: false, url: true});
            await openDetails();
            await modal.locator('input[type="url"]').fill('https://example.com/details');
            await apply();
            assert.equal(await card.locator('[name="proposal_info_urls[]"]').inputValue(), 'https://example.com/details');
            if (module === 'vote') {
                await configure({title: true, description: true, date: true, url: true});
                for (const host of ['Drawer', 'Modal']) {
                    await page.evaluate(host => {
                        const editor = document.querySelector('.omo-decision-vote');
                        window['commonTopbarOpen' + host]('Scrutin', '', 'html');
                        document.getElementById('commonTopbar' + host + 'Body').appendChild(editor);
                    }, host);
                    await openDetails();
                    const multiple = host === 'Drawer';
                    await modal.locator(dateField('multiple')).setChecked(multiple);
                    await apply();
                    assert.equal(await page.locator('#commonTopbar' + host).isVisible(), true);
                    assert.equal(await card.locator(dateField('range')).isVisible(), multiple);
                    await page.evaluate(host => {
                        document.body.appendChild(document.querySelector('.omo-decision-vote'));
                        window['commonTopbarClose' + host]();
                    }, host);
                }
            }
            assert.deepEqual(errors, [], module);
            await page.close();
        }
        console.log('Decision proposal details: passed (vote, consent, majority judgment).');
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });

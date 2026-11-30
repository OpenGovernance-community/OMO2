'use strict';

const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const window = {};
vm.runInNewContext(fs.readFileSync(path.join(__dirname, '../visio/traduction-texte.js'), 'utf8'), {
    window,
    document: {documentElement: {lang: 'fr'}},
    navigator: {languages: ['fr']},
    Option: class {
        constructor(text, value) {
            this.textContent = text;
            this.value = value;
        }
    },
});

const language = new EventTarget();
language.replaceChildren = () => {};
const transcript = {value: '', scrollTop: 0, scrollHeight: 10, clientHeight: 10};
const text = window.visioTranslationText(language, transcript, {});

text.setLanguages(['fr', 'de'], true);
text.update(1, [{fr: 'J’estime précisé'}, {fr: 'ment'}, {fr: 'que c’est possible. On doit obtenir', de: 'Das ist'}, {fr: 'la'}]);
assert.equal(transcript.value, 'J’estime précisément que c’est possible. On doit obtenir la');
text.update(6, [{fr: ' pièce. L'}, {fr: '’équipe propose une formule', de: ' möglich.'}, {fr: 'qui donne les résultats attend'}, {fr: 'us.'}]);
assert.equal(transcript.value, 'J’estime précisément que c’est possible. On doit obtenir la pièce. L’équipe propose une formule qui donne les résultats attendus.');

language.value = 'de';
language.dispatchEvent(new Event('change'));
assert.equal(transcript.value, 'Das ist möglich.');
language.value = 'fr';
language.dispatchEvent(new Event('change'));
assert.match(transcript.value, /une formule qui donne les résultats attendus\.$/u);

text.setLanguages(['fr'], true);
text.update(1, [{fr: 'Puis'}, {fr: 'que c’est une questionqu’on pose, voici la réponse : obtenir'}, {fr: 'l’attestation politique.'}]);
assert.equal(transcript.value, 'Puisque c’est une question qu’on pose, voici la réponse : obtenir l’attestation politique.');

text.setLanguages(['fr'], true);
text.update(1, [{fr: 'La phrasequi suit a déjà un  double espace. Envoyer à formulequi@example.org.'}]);
assert.equal(transcript.value, 'La phrase qui suit a déjà un  double espace. Envoyer à formulequi@example.org.');

text.setLanguages(['fr'], true);
text.update(1, ['Bon', 'jour', ',', ' tout', ' le', ' monde', '.'].map(fragment => ({fr: fragment})));
assert.equal(transcript.value, 'Bonjour, tout le monde.');

text.setLanguages(['fr']);
text.update(1, [{fr: 'Début.'}, {fr: 'Suite.'}]);
assert.equal(transcript.value, 'Début. Suite.');

console.log('OK visio translation text');

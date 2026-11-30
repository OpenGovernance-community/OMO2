(() => {
    'use strict';

    // Match common French word pairs in the assembled text. A delta can end inside a word.
    const wordCharacters = String.raw`\p{L}\p{M}\p{N}_@/-`;
    const frenchNouns = [
        'chose', 'expression', 'formule', 'idée', 'manière', 'méthode', 'personne',
        'phrase', 'proposition', 'question', 'raison', 'réponse', 'solution', 'texte',
    ].join('|');
    const frenchInfinitives = [
        'avoir', 'choisir', 'comprendre', 'demander', 'dire', 'donner', 'expliquer', 'faire',
        'lire', 'mettre', 'montrer', 'obtenir', 'prendre', 'préparer', 'présenter', 'proposer',
        'reconnaître', 'retrouver', 'trouver', 'utiliser', 'vérifier', 'voir',
    ].join('|');
    const frenchAttachedRelative = new RegExp(
        String.raw`(^|[^${wordCharacters}])(?:[\p{L}\p{M}]+ment|(?:${frenchNouns})s?)`
        + `(?=qu(?:['’]|[ei](?![${wordCharacters}])))`, 'giu',
    );
    const frenchAttachedArticle = new RegExp(
        `(^|[^${wordCharacters}])(?:${frenchInfinitives})`
        + `(?=l['’]|(?:la|les?|une?|des)(?![${wordCharacters}]))`, 'giu',
    );

    function atEnd(field) {
        return field.scrollHeight - field.clientHeight - field.scrollTop <= 4;
    }

    function updateTranscript(field, value) {
        if (value === field.value) return;
        const follow = atEnd(field);
        const top = field.scrollTop;
        const {selectionStart, selectionEnd, selectionDirection} = field;
        field.value = value;
        if (selectionStart !== selectionEnd) {
            field.setSelectionRange(selectionStart, selectionEnd, selectionDirection);
        }
        field.scrollTop = follow ? field.scrollHeight : top;
    }

    window.visioUpdateTranscript = updateTranscript;
    window.visioTranslationText = (language, transcript, labels) => {
        const channels = new Map();
        let displayed = '';
        let continuous = false;

        function displayedText() {
            const value = channels.get(displayed).fragments.filter(Boolean).join(continuous ? '' : ' ');
            if (continuous && displayed === 'fr') {
                return value.replace(frenchAttachedRelative, '$& ').replace(frenchAttachedArticle, '$& ');
            }
            return value;
        }

        function showLanguage() {
            if (displayed) channels.get(displayed).scroll = atEnd(transcript) ? null : transcript.scrollTop;
            displayed = language.value;
            const channel = channels.get(displayed);
            transcript.lang = displayed;
            transcript.value = displayedText();
            transcript.scrollTop = channel.scroll ?? transcript.scrollHeight;
        }

        function setFragment(sequence, translations) {
            for (const [code, text] of Object.entries(translations)) {
                const channel = channels.get(code);
                if (channel && typeof text === 'string') channel.fragments[sequence - 1] = text;
            }
        }

        language.addEventListener('change', showLanguage);

        return {
            setLanguages(codes, continuousStream = false) {
                channels.clear();
                displayed = '';
                continuous = continuousStream;
                const options = codes.map(code => {
                    channels.set(code, {fragments: [], scroll: null});
                    const option = new Option(labels[code] || code, code);
                    if (typeof Intl.DisplayNames === 'function') {
                        option.textContent = new Intl.DisplayNames([code], {type: 'language'}).of(code);
                        option.lang = code;
                    }
                    return option;
                });
                language.replaceChildren(...options);
                const preferred = [...(navigator.languages || []), document.documentElement.lang]
                    .map(locale => locale.split('-')[0]);
                language.value = preferred.find(code => channels.has(code)) || codes[0];
                showLanguage();
            },
            update(sequence, chunks, previous) {
                if (chunks.length === 0) return;
                if (sequence > 1 && previous) setFragment(sequence - 1, previous);
                chunks.forEach((chunk, index) => setFragment(sequence + index, chunk));
                updateTranscript(transcript, displayedText());
            },
            setSize(size) {
                const follow = atEnd(transcript);
                transcript.dataset.size = size;
                if (follow) transcript.scrollTop = transcript.scrollHeight;
            }
        };
    };
})();

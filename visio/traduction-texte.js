(() => {
    'use strict';

    window.visioTranslationText = (language, transcript, labels) => {
        const channels = new Map();
        let displayed = '';

        function atEnd() {
            return transcript.scrollHeight - transcript.clientHeight - transcript.scrollTop <= 4;
        }

        function showLanguage() {
            if (displayed) channels.get(displayed).scroll = atEnd() ? null : transcript.scrollTop;
            displayed = language.value;
            const channel = channels.get(displayed);
            transcript.lang = displayed;
            transcript.value = channel.text;
            transcript.scrollTop = channel.scroll ?? transcript.scrollHeight;
        }

        language.addEventListener('change', showLanguage);

        return {
            setLanguages(codes) {
                channels.clear();
                displayed = '';
                const options = codes.map(code => {
                    channels.set(code, {text: '', scroll: null});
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
            append(chunks) {
                const channel = channels.get(displayed);
                const oldText = channel.text;
                for (const chunk of chunks) {
                    for (const [code, text] of Object.entries(chunk)) {
                        const target = channels.get(code);
                        if (!target || typeof text !== 'string' || !text) continue;
                        target.text += (target.text ? ' ' : '') + text;
                    }
                }
                if (channel.text === oldText) return;

                const follow = atEnd();
                const top = transcript.scrollTop;
                const {selectionStart, selectionEnd, selectionDirection} = transcript;
                transcript.value = channel.text;
                if (selectionStart !== selectionEnd) {
                    transcript.setSelectionRange(selectionStart, selectionEnd, selectionDirection);
                }
                transcript.scrollTop = follow ? transcript.scrollHeight : top;
            },
            setSize(size) {
                const follow = atEnd();
                transcript.dataset.size = size;
                if (follow) transcript.scrollTop = transcript.scrollHeight;
            }
        };
    };
})();

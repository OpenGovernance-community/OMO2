(() => {
    'use strict';

    const labels = JSON.parse(document.getElementById('visio-translation-messages').textContent);
    const status = document.querySelector('[data-reader-status]');
    const output = document.querySelector('[data-translation-output]');
    const wake = document.querySelector('[data-reader-wake]');
    const wakeStatus = document.querySelector('[data-reader-wake-status]');
    const text = window.visioTranslationText(document.getElementById('translation-language'),
        document.getElementById('translation-text'), labels);
    const token = location.hash.slice(1);
    let after = 0;
    let loaded = false;
    let done = false;
    let polling = false;
    let pollTimer = 0;
    let lock = null;
    let requestingLock = false;

    function showStatus(message) {
        if (status.textContent !== message) status.textContent = message;
        status.hidden = !message;
    }

    function shouldKeepAwake() {
        return loaded && wake.checked && document.visibilityState === 'visible';
    }

    async function updateWakeLock() {
        if (!shouldKeepAwake()) {
            if (lock && !lock.released) await lock.release().catch(() => {});
            wakeStatus.hidden = true;
            return;
        }
        if (requestingLock || (lock && !lock.released)) return;
        if (!navigator.wakeLock) {
            wake.disabled = true;
            wake.checked = false;
            wakeStatus.hidden = false;
            return;
        }

        requestingLock = true;
        try {
            const acquired = await navigator.wakeLock.request('screen');
            if (!shouldKeepAwake()) {
                await acquired.release();
                return;
            }
            lock = acquired;
            wakeStatus.hidden = true;
            acquired.addEventListener('release', () => {
                if (lock !== acquired) return;
                lock = null;
                wakeStatus.hidden = !shouldKeepAwake();
            }, {once: true});
        } catch {
            wakeStatus.hidden = !shouldKeepAwake();
        } finally {
            requestingLock = false;
        }
    }

    async function poll() {
        if (polling || done || document.visibilityState !== 'visible') return;
        polling = true;
        let delay = 1000;
        try {
            const response = await fetch('?stream=1&after=' + after, {
                headers: {Authorization: 'Bearer ' + token},
                cache: 'no-store',
                signal: AbortSignal.timeout?.(8000),
            });
            if (response.status === 404) {
                done = true;
                showStatus(labels.reader_unavailable);
                return;
            }
            if (!response.ok) throw new Error();
            const stream = await response.json();
            if (!loaded) {
                text.setLanguages(stream.languages, stream.continuous);
                output.hidden = false;
                loaded = true;
                void updateWakeLock();
            }
            text.update(after + 1, stream.chunks, stream.previous);
            after = stream.after;
            done = !stream.active && !stream.more && !stream.resumable;
            delay = stream.more ? 0 : stream.active ? 1000 : 3000;
            showStatus(stream.active ? labels.reader_live : stream.resumable ? labels.reader_paused : labels.reader_ended);
        } catch {
            showStatus(labels.reader_reconnecting);
            delay = 3000;
        } finally {
            polling = false;
            if (!done && document.visibilityState === 'visible') pollTimer = setTimeout(poll, delay);
        }
    }

    if (!/^[A-Za-z0-9_-]{43}$/.test(token)) {
        showStatus(labels.reader_unavailable);
        return;
    }

    wakeStatus.textContent = labels.reader_awake_unavailable;
    wake.addEventListener('change', updateWakeLock);
    document.getElementById('translation-size').addEventListener('change', event => text.setSize(event.target.value));
    document.addEventListener('visibilitychange', () => {
        clearTimeout(pollTimer);
        void updateWakeLock();
        void poll();
    });
    showStatus(labels.reader_connecting);
    void poll();
})();

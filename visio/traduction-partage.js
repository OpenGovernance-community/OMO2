(() => {
    'use strict';

    const form = document.getElementById('visio-translation-broadcast');
    const labels = JSON.parse(document.getElementById('visio-translation-messages').textContent);
    const status = form.querySelector('[data-translation-status]');
    const startButton = form.querySelector('button[type="submit"]');
    const stopButton = form.querySelector('[data-translation-stop]');
    const languageOptions = Array.from(form.querySelectorAll('input[name="languages[]"]'));
    const originalOption = form.querySelector('[name="transcribe_original"]');
    const copyButton = form.querySelector('[data-translation-copy]');
    const newLinkButton = form.querySelector('[data-translation-new-link]');
    const sharePanel = form.querySelector('[data-translation-share]');
    const link = form.querySelector('[data-translation-share-link]');
    const qr = sharePanel.querySelector('img');
    const output = form.querySelector('[data-translation-output]');
    const originalPanel = output.querySelector('[data-translation-original]');
    const translatedPanel = output.querySelector('[data-translation-translated]');
    const readerLanguage = output.querySelector('[data-translation-reader-language]');
    const textGrid = output.querySelector('[data-translation-text-grid]');
    const meter = form.querySelector('[data-translation-meter]');
    const costValue = meter.querySelector('[data-translation-cost]');
    const durationValue = meter.querySelector('[data-translation-duration]');
    const channelValue = meter.querySelector('[data-translation-channels]');
    const perMinuteValue = meter.querySelector('[data-translation-per-minute]');
    const translationRate = Number(meter.dataset.translationRate);
    const transcriptionRate = Number(meter.dataset.transcriptionRate);
    const usd = new Intl.NumberFormat(document.documentElement.lang || 'fr', {
        style: 'currency', currency: 'USD', currencyDisplay: 'code', minimumFractionDigits: 3, maximumFractionDigits: 3,
    });
    const language = document.getElementById('translation-language');
    const original = document.getElementById('translation-original');
    const transcript = document.getElementById('translation-text');
    const text = window.visioTranslationText(language, transcript, labels);
    const shareStorageKey = form.dataset.translationStorageKey;
    const debugDeltas = new URLSearchParams(location.search).get('debug-deltas') === '1';
    let savedShare = null;
    let shareExpiryTimer;
    let active = null;

    function showStatus(message = '') {
        status.textContent = message;
        status.hidden = !message;
    }

    function notify(message, type) {
        if (typeof window.commonNotify === 'function') window.commonNotify(message, type);
        else showStatus(message);
    }

    function setCapturing(capturing) {
        form.querySelector('fieldset').disabled = capturing;
        originalOption.disabled = capturing;
        startButton.disabled = capturing;
        newLinkButton.disabled = capturing;
        stopButton.disabled = !capturing;
        copyButton.hidden = capturing || transcript.value.trim() === '';
    }

    function showRate() {
        const channels = languageOptions.filter(option => option.checked).length;
        channelValue.textContent = channels;
        perMinuteValue.textContent = usd.format(channels * translationRate + (originalOption.checked ? transcriptionRate : 0));
        if (!active) sharePanel.hidden = !savedShare || channels === 0;
    }

    function showMeter(share, currentAudioMs = 0) {
        const audioMs = (share?.audioMs ?? 0) + currentAudioMs;
        const originalAudioMs = (share?.originalAudioMs ?? 0) + (share?.transcribeOriginal ? currentAudioMs : 0);
        const seconds = Math.floor(audioMs / 1000);
        const translationPerMinute = (share?.languages.length ?? 0) * translationRate;
        costValue.textContent = usd.format((translationPerMinute * audioMs + transcriptionRate * originalAudioMs) / 60000);
        durationValue.textContent = [Math.floor(seconds / 3600), Math.floor(seconds / 60) % 60, seconds % 60]
            .map(value => String(value).padStart(2, '0')).join(':');
    }

    function storeShare() {
        try {
            if (savedShare) sessionStorage.setItem(shareStorageKey, JSON.stringify(savedShare));
            else sessionStorage.removeItem(shareStorageKey);
        } catch {
            // Storage may be disabled. The current page can still share a link.
        }
    }

    function setShare(share) {
        savedShare = share;
        clearTimeout(shareExpiryTimer);
        storeShare();
        sharePanel.hidden = !share;
        if (!share) return;

        link.href = share.url;
        qr.hidden = !share.qr;
        if (share.qr) qr.src = share.qr;
        shareExpiryTimer = setTimeout(() => setShare(null), Math.max(0, share.expiresAt * 1000 - Date.now()));
        showMeter(share);
    }

    function restoreShare() {
        let share = null;
        try {
            const cached = JSON.parse(sessionStorage.getItem(shareStorageKey));
            if (Number.isFinite(cached?.expiresAt) && cached.expiresAt * 1000 > Date.now() && Array.isArray(cached.languages)) {
                const url = new URL(cached.url, location.href);
                if (url.origin === location.origin && url.pathname === '/visio/suivre.php'
                    && /^[A-Za-z0-9_-]{43}$/.test(url.hash.slice(1))) {
                    const audioMs = Number.isFinite(cached.audioMs) ? Math.max(0, cached.audioMs) : 0;
                    // Older saved shares transcribed the original for their entire duration.
                    const originalAudioMs = Number.isFinite(cached.originalAudioMs)
                        ? Math.min(audioMs, Math.max(0, cached.originalAudioMs)) : audioMs;
                    share = {...cached, audioMs, originalAudioMs, transcribeOriginal: cached.transcribeOriginal === true};
                }
            }
        } catch {
            // Ignore unavailable or unusable storage.
        }
        if (share) {
            originalOption.checked = share.transcribeOriginal;
            for (const checkbox of languageOptions) {
                checkbox.checked = share.languages.includes(checkbox.value);
            }
        }
        setShare(share);
    }

    function formData(action, session, fields) {
        return new URLSearchParams({
            _csrf: form.elements._csrf.value,
            broadcast: action,
            ...(session ? {id: session.id, generation: session.generation} : {}),
            ...fields,
        });
    }

    async function post(body, signal, keepalive = false) {
        const response = await fetch(form.action, {method: 'POST', body, signal, keepalive});
        const result = await response.json().catch(() => null);
        if (!response.ok || !result) {
            const error = new Error(result?.message || labels.service_error);
            error.retryable = response.status === 429 || response.status >= 500;
            throw error;
        }
        return result;
    }

    async function publishPending(session) {
        try {
            while (active === session && Object.keys(session.pending).length) {
                const batch = {};
                for (const [code, pending] of Object.entries(session.pending)) {
                    // 600 Unicode scalars fit in the server's 2400-byte limit per language.
                    const delta = pending.match(/^[\s\S]{1,600}/u)[0];
                    batch[code] = delta;
                    if (delta.length < pending.length) session.pending[code] = pending.slice(delta.length);
                    else delete session.pending[code];
                }
                const body = formData('publish', session, {
                    sequence: session.sequence, translations: JSON.stringify(batch),
                });
                let result;
                for (let attempt = 0; attempt < 3; attempt++) {
                    try {
                        const signal = AbortSignal.any([session.abort.signal, AbortSignal.timeout(8000)]);
                        result = await post(body, signal);
                        break;
                    } catch (error) {
                        if (error.retryable === false || attempt === 2 || session.abort.signal.aborted) throw error;
                        await new Promise(resolve => setTimeout(resolve, 700 * (attempt + 1)));
                    }
                }
                if (active !== session) return;
                session.lastContact = Date.now();
                text.update(session.sequence, [result.translations]);
                session.sequence += 1;
            }
        } catch {
            if (active === session) {
                session.deliveryFailed = true;
                void stop(session, labels.share_delivery_failed);
            }
        }
    }

    function flushPending(session) {
        if (!session.publishing && !session.deliveryFailed && Object.keys(session.pending).length) {
            session.publishing = publishPending(session).finally(() => { session.publishing = null; });
        }
        return session.publishing;
    }

    function receiveTranslation(session, channel, data) {
        if (active !== session) return;
        let event;
        try { event = JSON.parse(data); }
        catch { return; }
        const transcriptionOnly = channel.code === null;
        const sourceDelta = transcriptionOnly ? 'conversation.item.input_audio_transcription.delta' : 'session.input_transcript.delta';
        if (debugDeltas && event.type === 'session.output_transcript.delta') {
            console.log('Realtime', channel.code, JSON.stringify(event.delta));
        }
        if (event.type === 'session.closed') {
            channel.finish?.();
            if (!session.stopping) void stop(session, labels.connection_lost);
        } else if (event.type === 'error' || (transcriptionOnly && event.type === 'conversation.item.input_audio_transcription.failed')) {
            channel.finish?.();
            if (!(transcriptionOnly && session.stopping && event.error?.code === 'input_audio_buffer_commit_empty')) {
                void stop(session, labels.service_error);
            }
        } else if (transcriptionOnly && event.type === 'conversation.item.input_audio_transcription.completed') {
            if (session.ready && typeof event.transcript === 'string' && event.transcript !== '') {
                window.visioUpdateTranscript(original, event.transcript);
            }
            channel.finish?.();
        } else if (session.ready && typeof event.delta === 'string' && event.delta !== '') {
            if (!transcriptionOnly && event.type === 'session.output_transcript.delta') {
                const {code} = channel;
                // A restarted microphone opens a new stream after any previously published text.
                const separator = channel.needsSessionSeparator && !/^\s/u.test(event.delta) ? ' ' : '';
                session.pending[code] = (session.pending[code] || '') + separator + event.delta;
                channel.needsSessionSeparator = false;
            } else if (channel.source && event.type === sourceDelta) {
                window.visioUpdateTranscript(original, original.value + event.delta);
            }
        }
    }

    function finishChannel(channel) {
        if (channel.events.readyState !== 'open') return;
        return new Promise(resolve => {
            const timer = setTimeout(() => channel.finish(), 6000);
            channel.finish = () => {
                clearTimeout(timer);
                channel.finish = null;
                resolve();
            };
            try {
                const type = channel.code === null ? 'input_audio_buffer.commit' : 'session.close';
                channel.events.send(JSON.stringify({type}));
            } catch {
                channel.finish();
            }
        });
    }

    async function renew(session) {
        try {
            await post(formData('keepalive', session), AbortSignal.any([session.abort.signal, AbortSignal.timeout(8000)]));
            session.lastContact = Date.now();
        } catch (error) {
            if (active === session && (error.retryable === false || Date.now() - session.lastContact >= 110000)) {
                void stop(session, labels.connection_lost);
            }
        }
    }

    function stopCapture(session) {
        session.stream?.getTracks().forEach(track => track.stop());
        clearTimeout(session.connectionTimer);
        clearInterval(session.publishTimer);
        clearInterval(session.heartbeat);
        clearInterval(session.meterTimer);
        for (const channel of session.channels) clearTimeout(channel.disconnectTimer);
        if (session.micStartedAt !== undefined) {
            const elapsedMs = performance.now() - session.micStartedAt;
            session.share.audioMs += elapsedMs;
            if (session.share.transcribeOriginal) session.share.originalAudioMs += elapsedMs;
            session.micStartedAt = undefined;
            if (session.share === savedShare) storeShare();
            showMeter(session.share);
        }
    }

    function closeConnections(session) {
        for (const channel of session.channels) {
            channel.finish?.();
            channel.peer.close();
        }
    }

    async function stop(session, error = '') {
        if (active !== session) return;
        session.failure ||= error;
        if (session.stopping) return;
        session.stopping = true;
        stopButton.disabled = true;
        stopCapture(session);
        if (session.ready && !error) {
            showStatus(labels.share_finishing);
            await Promise.all(session.channels.map(finishChannel));
        }
        closeConnections(session);
        if (session.ready) await flushPending(session);
        if (active !== session) return;

        session.abort.abort();
        if (session.id) {
            try {
                await post(formData('stop', session), AbortSignal.timeout(4000), true);
            } catch {
                session.failure ||= labels.connection_lost;
            }
        }
        if (active !== session) return;
        active = null;
        setCapturing(false);
        showStatus(session.failure ? '' : labels.stopped);
        if (session.failure) notify(session.failure, 'error');
    }

    function startBroadcast(session, languages, track) {
        clearTimeout(session.connectionTimer);
        const translating = languages.length > 0;
        output.hidden = false;
        originalPanel.hidden = !session.share.transcribeOriginal;
        translatedPanel.hidden = !translating;
        readerLanguage.hidden = !translating;
        textGrid.classList.toggle('generic-form-grid--pair', translating && session.share.transcribeOriginal);
        original.value = '';
        if (translating) {
            text.setLanguages(languages, true);
            session.lastContact = Date.now();
            session.publishTimer = setInterval(() => flushPending(session), 500);
            session.heartbeat = setInterval(() => renew(session), 25000);
        } else {
            sharePanel.hidden = true;
            transcript.value = '';
            showMeter(session.share);
        }
        session.ready = true;
        track.enabled = true;
        session.micStartedAt = performance.now();
        session.meterTimer = setInterval(() => showMeter(session.share, performance.now() - session.micStartedAt), 1000);
        showStatus(labels.listening);
    }

    async function connectChannel(session, track, code, secret, source) {
        const signal = session.abort.signal;
        const peer = new RTCPeerConnection();
        const events = peer.createDataChannel('oai-events');
        const channel = {code, peer, events, source, needsSessionSeparator: session.sequence > 1};
        session.channels.push(channel);
        peer.addTrack(track, session.stream);

        const connectionLost = () => {
            channel.finish?.();
            if (!session.stopping) void stop(session, labels.connection_lost);
        };
        events.addEventListener('message', ({data}) => receiveTranslation(session, channel, data));
        events.addEventListener('close', connectionLost);
        events.addEventListener('error', connectionLost);
        peer.addEventListener('connectionstatechange', () => {
            if (active !== session || session.stopping) return;
            clearTimeout(channel.disconnectTimer);
            if (peer.connectionState === 'disconnected') {
                showStatus(labels.reconnecting);
                channel.disconnectTimer = setTimeout(connectionLost, 8000);
            } else if (peer.connectionState === 'failed' || peer.connectionState === 'closed') {
                connectionLost();
            } else if (session.ready && session.channels.every(({peer}) => peer.connectionState === 'connected')) {
                showStatus(labels.listening);
            }
        });

        const offer = await peer.createOffer();
        await peer.setLocalDescription(offer);
        const endpoint = code === null ? 'realtime/calls' : 'realtime/translations/calls';
        const answer = await fetch('https://api.openai.com/v1/' + endpoint, {
            method: 'POST',
            headers: {Authorization: 'Bearer ' + secret, 'Content-Type': 'application/sdp'},
            body: offer.sdp,
            signal,
        });
        if (!answer.ok) throw new Error(labels.service_error);
        const sdp = await answer.text();
        await peer.setRemoteDescription({type: 'answer', sdp});
        signal.throwIfAborted();
        if (events.readyState !== 'open') {
            await new Promise((resolve, reject) => {
                const onAbort = () => {
                    events.removeEventListener('open', onOpen);
                    reject(signal.reason);
                };
                const onOpen = () => {
                    signal.removeEventListener('abort', onAbort);
                    resolve();
                };
                events.addEventListener('open', onOpen, {once: true});
                signal.addEventListener('abort', onAbort, {once: true});
            });
        }
    }

    async function connect(session, track, languages, resumeToken) {
        const fields = formData('start', null, {
            continuous: '1', resume_token: resumeToken, transcribe_original: session.transcribeOriginal ? '1' : '0',
        });
        for (const code of languages) fields.append('languages[]', code);
        const share = await post(fields, session.abort.signal);
        session.id = share.id;
        session.generation = share.generation;
        session.sequence = share.sequence;
        if (active !== session || session.stopping) return;
        if (languages.length === 0) {
            if (typeof share.value !== 'string' || share.value === '') throw new Error(labels.service_error);
            session.share = {languages, audioMs: 0, originalAudioMs: 0, transcribeOriginal: true};
            await connectChannel(session, track, null, share.value, true);
        } else {
            if (languages.some(code => typeof share.secrets?.[code] !== 'string')) throw new Error(labels.service_error);
            const previousShare = savedShare?.url === share.url ? savedShare : null;
            const transcribeOriginal = share.transcribeOriginal !== false;
            session.share = {
                url: share.url, qr: previousShare?.qr ?? share.qr, expiresAt: share.expiresAt,
                languages, audioMs: previousShare?.audioMs ?? 0, originalAudioMs: previousShare?.originalAudioMs ?? 0,
                transcribeOriginal,
            };
            originalOption.checked = transcribeOriginal;
            setShare(session.share);
            showRate();
            await Promise.all(languages.map((code, index) =>
                connectChannel(session, track, code, share.secrets[code], transcribeOriginal && index === 0)));
        }
        if (active === session && !session.stopping) startBroadcast(session, languages, track);
    }

    if (!window.isSecureContext || !window.RTCPeerConnection || !navigator.mediaDevices?.getUserMedia) {
        showStatus(window.isSecureContext ? labels.unsupported : labels.https_required);
        return;
    }

    meter.querySelector('[data-translation-cost-rates]').textContent = labels.cost_rates
        .replace('{translation}', usd.format(translationRate)).replace('{transcription}', usd.format(transcriptionRate));
    showMeter(null);
    restoreShare();
    setCapturing(false);
    showRate();
    meter.hidden = false;
    form.addEventListener('change', ({target}) => {
        if (active) return;
        if (target === originalOption && savedShare) {
            savedShare.transcribeOriginal = originalOption.checked;
            storeShare();
        }
        if (target === originalOption || languageOptions.includes(target)) showRate();
    });
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (active) return;
        const options = new FormData(form);
        const languages = options.getAll('languages[]');
        const transcribeOriginal = options.has('transcribe_original');
        if (!languages.length && !transcribeOriginal) {
            showStatus(labels.targets_required);
            return;
        }
        const resumeToken = languages.length && event.submitter !== newLinkButton && savedShare
            ? new URL(savedShare.url, location.href).hash.slice(1) : '';
        const session = {
            abort: new AbortController(), channels: [], pending: {}, transcribeOriginal,
        };
        active = session;
        setCapturing(true);
        showStatus(labels.permission);
        let stream;
        try {
            stream = await navigator.mediaDevices.getUserMedia({audio: {channelCount: 1}});
        } catch (error) {
            if (!session.stopping) {
                void stop(session, error.name === 'NotAllowedError' ? labels.microphone_denied : labels.microphone_unavailable);
            }
            return;
        }
        if (active !== session || session.stopping) {
            stream.getTracks().forEach(track => track.stop());
            return;
        }
        session.stream = stream;
        const track = stream.getAudioTracks()[0];
        if (!track) {
            void stop(session, labels.microphone_unavailable);
            return;
        }
        track.enabled = false;
        track.addEventListener('ended', () => stop(session, labels.microphone_ended), {once: true});
        showStatus(labels.connecting);
        session.connectionTimer = setTimeout(() => stop(session, labels.connection_timeout), 30000);
        try {
            await connect(session, track, languages, resumeToken);
        } catch (error) {
            if (!session.stopping) void stop(session, error.retryable !== undefined ? error.message : labels.service_error);
        }
    });

    stopButton.addEventListener('click', () => { if (active) void stop(active); });
    copyButton.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(transcript.value);
            notify(labels.transcript_copied, 'success');
        } catch {
            notify(labels.transcript_copy_failed, 'error');
        }
    });
    form.querySelector('[data-translation-copy-link]').addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(link.href);
            notify(labels.share_copied, 'success');
        } catch {
            notify(labels.share_copy_failed, 'error');
        }
    });
    window.addEventListener('pagehide', () => {
        const session = active;
        if (!session) return;
        active = null;
        stopCapture(session);
        session.abort.abort();
        closeConnections(session);
        if (session.id) {
            const body = formData('stop', session);
            if (!navigator.sendBeacon(form.action, body)) void post(body, undefined, true).catch(() => {});
        }
        setCapturing(false);
        showStatus(labels.stopped);
    });
})();

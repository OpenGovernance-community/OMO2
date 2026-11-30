(() => {
    'use strict';

    const form = document.getElementById('visio-translation-broadcast');
    const labels = JSON.parse(document.getElementById('visio-translation-messages').textContent);
    const status = form.querySelector('[data-translation-status]');
    const startButton = form.querySelector('button[type="submit"]');
    const stopButton = form.querySelector('[data-translation-stop]');
    const copyButton = form.querySelector('[data-translation-copy]');
    const sharePanel = form.querySelector('[data-translation-share]');
    const link = form.querySelector('[data-translation-share-link]');
    const qr = sharePanel.querySelector('img');
    const output = form.querySelector('[data-translation-output]');
    const language = document.getElementById('translation-language');
    const original = document.getElementById('translation-original');
    const transcript = document.getElementById('translation-text');
    const text = window.visioTranslationText(language, transcript, labels);
    const encoder = new TextEncoder();
    const wordSegmenter = typeof Intl.Segmenter === 'function' ? new Intl.Segmenter(undefined, {granularity: 'word'}) : null;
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
        startButton.disabled = capturing;
        stopButton.disabled = !capturing;
        copyButton.hidden = capturing || transcript.value.trim() === '';
    }

    function formData(action, fields) {
        return new URLSearchParams({
            _csrf: form.elements._csrf.value,
            broadcast: action,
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

    function publishTranscript(session, transcriptText) {
        if (transcriptText.trim() === '') return;
        // 600 Unicode scalars fit in the server's 2400-byte fragment limit.
        for (const fragment of transcriptText.match(/[\s\S]{1,600}(?!\S)|[\s\S]{1,600}/gu) || []) {
            const part = fragment.trim();
            if (part) session.queue.push(part);
        }
        if (session.queue.length && !session.publishing) {
            session.publishing = publishPending(session).finally(() => { session.publishing = null; });
        }
    }

    async function publishPending(session) {
        try {
            while (active === session && session.queue.length) {
                let fragment = session.queue[0];
                let count = 1;
                while (count < session.queue.length) {
                    const combined = fragment + ' ' + session.queue[count];
                    if (encoder.encode(combined).length > 2400) break;
                    fragment = combined;
                    count += 1;
                }
                const body = formData('publish', {
                    id: session.id, sequence: session.sequence, text: fragment,
                    previous_text: session.previous.at(-1) ?? '',
                    context: session.previous.slice(0, -1).join('\n'),
                });
                let result;
                for (let attempt = 0; attempt < 3; attempt++) {
                    try {
                        const signal = AbortSignal.any([session.abort.signal, AbortSignal.timeout(18000)]);
                        result = await post(body, signal);
                        break;
                    } catch (error) {
                        if (error.retryable === false || attempt === 2 || session.abort.signal.aborted) throw error;
                        await new Promise(resolve => setTimeout(resolve, 700 * (attempt + 1)));
                    }
                }
                if (active !== session) return;
                session.lastContact = Date.now();
                session.queue.splice(0, count);
                session.previous.push(fragment);
                if (session.previous.length > 3) session.previous.shift();
                while (encoder.encode(session.previous.slice(0, -1).join('\n')).length > 2400) session.previous.shift();
                text.update(session.sequence, [result.translations], result.previous);
                session.sequence += 1;
            }
        } catch {
            if (active === session) void stop(session, labels.share_delivery_failed);
        }
    }

    function getTurn(session, id) {
        if (!session.turns.has(id)) {
            session.turns.set(id, {text: '', published: 0, firstPending: 0, lastDelta: 0, final: null});
        }
        return session.turns.get(id);
    }

    function showOriginal(session) {
        const live = Array.from(session.turns.values(), turn => (turn.final ?? turn.text).trim());
        window.visioUpdateTranscript(original, [session.original, ...live].filter(Boolean).join(' '));
    }

    function publishAvailableText(session) {
        const turn = session.turns.values().next().value;
        if (!turn) return;
        const pending = turn.text.slice(turn.published);
        if (pending.trim() === '') return;

        const now = performance.now();
        let end = 0;
        // Publish complete sentences or the text already received at a pause.
        for (const match of pending.matchAll(/[.!?…]+[)"»”’]*(?=\s|$)|[。！？]/gu)) end = match.index + match[0].length;
        if (now - turn.lastDelta >= 1400) {
            end = pending.length;
        } else if (end === 0 && now - turn.firstPending >= 3500) {
            // The final token may be only the first part of a word.
            end = /\S+\s*$/u.exec(pending)?.index ?? 0;
            if (pending.slice(0, end).trim() === '' && wordSegmenter && /\p{Script=Han}|\p{Script=Hiragana}|\p{Script=Katakana}/u.test(pending)) {
                for (const part of wordSegmenter.segment(pending.trimEnd())) end = part.index;
            }
        }
        const ready = pending.slice(0, end);
        if (ready.trim() === '') return;
        turn.published += end;
        turn.firstPending = now;
        publishTranscript(session, ready);
    }

    function finishTranscribedTurns(session) {
        for (const [id, turn] of session.turns) {
            if (turn.final === null) break;
            const finalText = turn.final || turn.text.trim();
            const published = turn.text.slice(0, turn.published);
            // If the final version changes earlier words, continue from the live text already used.
            const samePrefix = finalText.slice(0, published.length).toLowerCase() === published.toLowerCase();
            const remaining = samePrefix ? finalText.slice(published.length) : turn.text.slice(turn.published);
            publishTranscript(session, remaining);
            session.original = [session.original, finalText].filter(Boolean).join(' ');
            session.turns.delete(id);
            session.completedTurns.add(id);
        }
        showOriginal(session);
    }

    function completeCommit(session) {
        if (!session.commit) return;
        const {resolve, timeout} = session.commit;
        session.commit = null;
        clearTimeout(timeout);
        resolve();
    }

    function commitAudio(session) {
        if (session.commit) return session.commit.done;
        if (session.events?.readyState !== 'open') return;

        let resolve;
        const done = new Promise(finish => { resolve = finish; });
        session.commit = {done, resolve, item: '', timeout: setTimeout(() => {
            void stop(session, labels.connection_lost);
        }, 8000)};
        try {
            session.events.send(JSON.stringify({type: 'input_audio_buffer.commit'}));
        } catch {
            void stop(session, labels.connection_lost);
        }
        return done;
    }

    function receiveTranscription(session, data) {
        if (active !== session) return;
        let event;
        try { event = JSON.parse(data); }
        catch { return; }
        const commit = session.commit;
        if (event.type === 'input_audio_buffer.committed' && commit) {
            commit.item = event.item_id;
            if (session.completedTurns.has(commit.item)) completeCommit(session);
        } else if (event.type === 'conversation.item.input_audio_transcription.delta'
            && typeof event.item_id === 'string' && typeof event.delta === 'string' && !session.completedTurns.has(event.item_id)) {
            const turn = getTurn(session, event.item_id);
            const now = performance.now();
            if (turn.text.slice(turn.published).trim() === '') turn.firstPending = now;
            turn.text = (turn.text + event.delta).trimStart();
            turn.lastDelta = now;
            showOriginal(session);
        } else if (event.type === 'conversation.item.input_audio_transcription.completed') {
            if (!session.completedTurns.has(event.item_id)) {
                const turn = getTurn(session, event.item_id);
                turn.final = typeof event.transcript === 'string' ? event.transcript.trim() : '';
                finishTranscribedTurns(session);
            }
            if (commit?.item && commit.item === event.item_id) completeCommit(session);
        } else if (event.type === 'error' && event.error?.code === 'input_audio_buffer_commit_empty') {
            completeCommit(session);
        } else if (event.type === 'error' || event.type === 'conversation.item.input_audio_transcription.failed') {
            void stop(session, labels.service_error);
        }
    }

    async function renew(session) {
        try {
            await post(formData('keepalive', {id: session.id}), AbortSignal.any([session.abort.signal, AbortSignal.timeout(8000)]));
            session.lastContact = Date.now();
        } catch (error) {
            if (active === session && (error.retryable === false || Date.now() - session.lastContact >= 110000)) {
                void stop(session, labels.connection_lost);
            }
        }
    }

    function clearTimers(session) {
        clearTimeout(session.connectionTimer);
        clearTimeout(session.disconnectTimer);
        clearInterval(session.textTimer);
        clearInterval(session.heartbeat);
    }

    async function stop(session, error = '') {
        if (active !== session) return;
        session.failure ||= error;
        if (error) completeCommit(session);
        if (session.stopping) return;
        session.stopping = true;
        stopButton.disabled = true;
        session.stream?.getTracks().forEach(track => track.stop());
        clearTimers(session);
        if (session.ready && !error) {
            showStatus(labels.share_finishing);
            await commitAudio(session);
            for (const turn of session.turns.values()) publishTranscript(session, turn.text.slice(turn.published));
        }
        await session.publishing;
        if (active !== session) return;

        session.abort.abort();
        session.peer?.close();
        if (session.id) {
            try {
                await post(formData('stop', {id: session.id}), AbortSignal.timeout(4000), true);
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

    function startBroadcast(session, share, languages) {
        if (active !== session || session.stopping) return;
        clearTimeout(session.connectionTimer);
        link.href = share.url;
        qr.hidden = !share.qr;
        if (share.qr) qr.src = share.qr;
        sharePanel.hidden = false;
        output.hidden = false;
        original.value = '';
        text.setLanguages(languages);
        session.ready = true;
        session.lastContact = Date.now();
        session.textTimer = setInterval(() => publishAvailableText(session), 100);
        session.heartbeat = setInterval(() => renew(session), 25000);
        showStatus(labels.listening);
    }

    async function connect(session, track, languages) {
        const fields = formData('start');
        for (const code of languages) fields.append('languages[]', code);
        const peer = new RTCPeerConnection();
        session.peer = peer;
        peer.addTrack(track, session.stream);
        const events = peer.createDataChannel('oai-events');
        session.events = events;
        events.addEventListener('message', ({data}) => receiveTranscription(session, data));
        events.addEventListener('close', () => {
            if (!session.stopping) void stop(session, labels.connection_lost);
            else completeCommit(session);
        });
        events.addEventListener('error', () => { if (!session.stopping) void stop(session, labels.connection_lost); });
        peer.addEventListener('connectionstatechange', () => {
            if (active !== session || session.stopping) return;
            clearTimeout(session.disconnectTimer);
            if (peer.connectionState === 'disconnected') {
                showStatus(labels.reconnecting);
                session.disconnectTimer = setTimeout(() => stop(session, labels.connection_lost), 8000);
            } else if (peer.connectionState === 'failed' || peer.connectionState === 'closed') {
                void stop(session, labels.connection_lost);
            } else if (peer.connectionState === 'connected' && session.ready) {
                showStatus(labels.listening);
            }
        });

        const offer = await peer.createOffer();
        await peer.setLocalDescription(offer);
        if (session.stopping) return;
        const signal = session.abort.signal;
        const share = await post(fields, signal);
        session.id = share.id;
        if (active !== session || session.stopping) return;
        events.addEventListener('open', () => startBroadcast(session, share, languages), {once: true});
        const answer = await fetch('https://api.openai.com/v1/realtime/calls', {
            method: 'POST',
            headers: {Authorization: 'Bearer ' + share.value, 'Content-Type': 'application/sdp'},
            body: offer.sdp,
            signal,
        });
        if (!answer.ok) throw new Error(labels.service_error);
        const sdp = await answer.text();
        if (active === session && !session.stopping) await peer.setRemoteDescription({type: 'answer', sdp});
    }

    if (!window.isSecureContext || !window.RTCPeerConnection || !navigator.mediaDevices?.getUserMedia) {
        showStatus(window.isSecureContext ? labels.unsupported : labels.https_required);
        return;
    }

    setCapturing(false);
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (active) return;
        const languages = new FormData(form).getAll('languages[]');
        if (!languages.length) {
            showStatus(labels.targets_required);
            return;
        }
        const session = {
            abort: new AbortController(), queue: [], sequence: 1, previous: [],
            original: '', turns: new Map(), completedTurns: new Set(),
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
        track.addEventListener('ended', () => stop(session, labels.microphone_ended), {once: true});
        showStatus(labels.connecting);
        session.connectionTimer = setTimeout(() => stop(session, labels.connection_timeout), 30000);
        try {
            await connect(session, track, languages);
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
        clearTimers(session);
        completeCommit(session);
        session.abort.abort();
        session.stream?.getTracks().forEach(track => track.stop());
        session.peer?.close();
        if (session.id) {
            const body = formData('stop', {id: session.id});
            if (!navigator.sendBeacon(form.action, body)) void post(body, undefined, true).catch(() => {});
        }
        setCapturing(false);
        showStatus(labels.stopped);
    });
})();

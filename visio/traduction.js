(() => {
    'use strict';

    const form = document.getElementById('visio-translation');
    const messages = JSON.parse(document.getElementById('visio-translation-messages').textContent);
    const inRoom = form.hasAttribute('data-translation-room');
    const language = form.elements.language;
    const source = form.elements.namedItem('source');
    const startButton = form.querySelector('button[type="submit"]');
    const stopButton = form.querySelector('[data-translation-stop]');
    const copyButton = form.querySelector('[data-translation-copy]');
    const status = form.querySelector('[data-translation-status]');
    const transcript = document.getElementById('translation-text');
    const media = navigator.mediaDevices;
    const tabAvailable = !!source?.querySelector('[value="tab"]') && !!window.RTCPeerConnection && typeof media?.getDisplayMedia === 'function';
    const microphoneAvailable = (!inRoom || !!source?.querySelector('[value="microphone"]')) && !!window.RTCPeerConnection && typeof media?.getUserMedia === 'function';
    const jitsiAvailable = !!source?.querySelector('[value="jitsi"]') && !!window.WebSocket;
    const listeningMessage = inRoom ? messages.room_listening : messages.listening;
    const stoppedMessage = inRoom ? messages.room_stopped : messages.stopped;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const captionScroll = {frame: 0, position: 0, speed: 0, time: 0};
    let active = null;

    function cancelCaptionScroll() {
        cancelAnimationFrame(captionScroll.frame);
        captionScroll.frame = 0;
    }

    function advanceCaptionScroll(time) {
        const end = transcript.scrollWidth - transcript.clientWidth;
        const visiblePosition = transcript.scrollLeft;
        if (Math.abs(visiblePosition - captionScroll.position) > 1) {
            captionScroll.position = visiblePosition;
        }
        const remaining = end - captionScroll.position;
        if (remaining <= 1 || reducedMotion.matches) {
            transcript.scrollLeft = end;
            captionScroll.frame = 0;
            return;
        }

        // Cap the speed during bursts and ease into the final few pixels.
        const elapsed = Math.max(0, Math.min(time - captionScroll.time, 50)) / 1000;
        const targetSpeed = Math.min(120, remaining * 5);
        captionScroll.speed += (targetSpeed - captionScroll.speed) * elapsed * 8;
        captionScroll.position += Math.min(remaining, captionScroll.speed * elapsed);
        transcript.scrollLeft = captionScroll.position;
        captionScroll.time = time;
        captionScroll.frame = requestAnimationFrame(advanceCaptionScroll);
    }

    function followCaption() {
        if (captionScroll.frame) return;
        captionScroll.position = transcript.scrollLeft;
        captionScroll.speed = 0;
        captionScroll.time = performance.now();
        captionScroll.frame = requestAnimationFrame(advanceCaptionScroll);
    }

    function showStatus(message = '') {
        status.textContent = message;
        status.hidden = message === '';
    }

    function notify(message, type) {
        if (typeof window.commonNotify === 'function') {
            window.commonNotify(message, type);
        } else {
            showStatus(message);
        }
    }

    function stop(session, message = '') {
        if (active !== session) return;
        active = null;
        clearTimeout(session.connectionTimer);
        clearTimeout(session.disconnectTimer);
        session.abort.abort();
        session.stream?.getTracks().forEach(track => track.stop());
        session.peer?.close();
        session.socket?.close();
        setCapturing(false);
        showStatus(message);
    }

    function fail(session, message) {
        if (active !== session) return;
        stop(session);
        notify(message, 'error');
    }

    function readTranscript() {
        return inRoom ? transcript.textContent : transcript.value;
    }

    function setCapturing(capturing) {
        startButton.disabled = capturing;
        stopButton.disabled = !capturing;
        copyButton.hidden = capturing || readTranscript().trim() === '';
        language.disabled = capturing;
        if (source) source.disabled = capturing;
        if (inRoom) {
            startButton.hidden = capturing;
            stopButton.hidden = !capturing;
        }
    }

    function translationReady(session, languageCode) {
        if (active !== session) return;
        clearTimeout(session.connectionTimer);
        if (inRoom) {
            cancelCaptionScroll();
            transcript.textContent = '';
            transcript.scrollLeft = 0;
        } else {
            transcript.value = '';
        }
        transcript.lang = languageCode;
        showStatus(listeningMessage);
    }

    function receiveTranslation(session, languageCode, data) {
        if (active !== session) return;
        let update;
        try {
            update = JSON.parse(data);
        } catch {
            return;
        }
        if (update?.type === 'session.ready') {
            translationReady(session, languageCode);
        } else if (update?.type === 'session.output_transcript.delta' && typeof update.delta === 'string') {
            if (inRoom) {
                transcript.append(update.delta);
                followCaption();
            } else {
                const follow = transcript.scrollHeight - transcript.clientHeight - transcript.scrollTop <= 4;
                transcript.value += update.delta;
                if (follow) transcript.scrollTop = transcript.scrollHeight;
            }
        } else if (update?.type === 'session.closed') {
            stop(session, inRoom ? messages.room_stopped : messages.session_closed);
        } else if (update?.type === 'error') {
            fail(session, messages[{not_in_room: 'jitsi_join_first', connection_lost: 'connection_lost'}[update.code]]
                || messages.service_error);
        }
    }

    async function requestConnection(session, fields) {
        const response = await fetch(form.action, {method: 'POST', body: fields, signal: session.abort.signal});
        const token = await response.json();
        if (!response.ok || typeof token?.value !== 'string' || !token.value) {
            fail(session, typeof token?.message === 'string' ? token.message : messages.service_error);
            return null;
        }
        return token;
    }

    async function connectToJitsi(session, fields) {
        if (!form.dataset.participant) {
            fail(session, messages.jitsi_join_first);
            return;
        }
        fields.set('participant', form.dataset.participant);
        showStatus(messages.jitsi_connecting);
        session.connectionTimer = setTimeout(() => fail(session, messages.connection_timeout), 30000);
        try {
            const token = await requestConnection(session, fields);
            if (!token || active !== session) return;
            const socket = new WebSocket(token.url);
            session.socket = socket;
            socket.addEventListener('open', () => socket.send(JSON.stringify({token: token.value})));
            socket.addEventListener('message', ({data}) => receiveTranslation(session, fields.get('language'), data));
            socket.addEventListener('error', () => fail(session, messages.connection_lost));
            socket.addEventListener('close', () => fail(session, messages.connection_lost));
        } catch {
            fail(session, messages.service_error);
        }
    }

    if (!window.isSecureContext || (!tabAvailable && !microphoneAvailable && !jitsiAvailable)) {
        showStatus(window.isSecureContext ? messages.unsupported : messages.https_required);
        return;
    }

    if (source) {
        const supported = {jitsi: jitsiAvailable, tab: tabAvailable, microphone: microphoneAvailable};
        for (const option of source.options) option.disabled = !supported[option.value];
        if (!supported[source.value]) source.value = Array.from(source.options).find(option => !option.disabled).value;
    }

    setCapturing(false);
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (active) return;

        const fields = new FormData(form);
        const useTab = source?.value === 'tab';
        const session = {abort: new AbortController()};
        active = session;
        setCapturing(true);
        if (source?.value === 'jitsi') {
            await connectToJitsi(session, fields);
            return;
        }
        showStatus(useTab ? messages.tab_permission : messages.permission);

        let tabHandle = '';
        try {
            if (useTab && typeof media.setCaptureHandleConfig === 'function' && window.MediaStreamTrack?.prototype.getCaptureHandle) {
                // Only the current meeting tab gets this handle, even with multiple tabs on the same site.
                tabHandle = crypto.randomUUID();
                media.setCaptureHandleConfig({handle: tabHandle, permittedOrigins: [location.origin]});
            }
            const stream = await (useTab ? media.getDisplayMedia({
                video: {displaySurface: 'browser'},
                audio: {suppressLocalAudioPlayback: false},
                preferCurrentTab: true,
                selfBrowserSurface: 'include',
                surfaceSwitching: 'exclude',
                monitorTypeSurfaces: 'exclude',
                systemAudio: 'exclude',
                windowAudio: 'exclude',
            }) : media.getUserMedia({audio: true}));
            if (active !== session) {
                stream.getTracks().forEach(track => track.stop());
                return;
            }
            session.stream = stream;
        } catch (error) {
            const message = error.name === 'NotAllowedError' ? messages.microphone_denied : messages.microphone_unavailable;
            fail(session, useTab ? messages.tab_required : message);
            return;
        }

        const track = session.stream.getAudioTracks()[0];
        const screen = session.stream.getVideoTracks()[0];
        const validTab = !useTab || (screen?.getSettings().displaySurface === 'browser'
            && (!tabHandle || screen.getCaptureHandle()?.handle === tabHandle));
        if (!track || !validTab) {
            fail(session, useTab ? messages.tab_required : messages.microphone_unavailable);
            return;
        }
        // The browser picker requests video alongside audio. Only the audio track is used.
        screen?.stop();
        track.addEventListener('ended', () => {
            if (useTab) stop(session, messages.tab_ended);
            else fail(session, messages.microphone_ended);
        });
        showStatus(messages.connecting);
        session.connectionTimer = setTimeout(() => fail(session, messages.connection_timeout), 30000);

        try {
            const peer = new RTCPeerConnection();
            session.peer = peer;
            peer.addTrack(track, session.stream);
            const events = peer.createDataChannel('oai-events');
            events.addEventListener('open', () => translationReady(session, fields.get('language')));
            events.addEventListener('message', ({data}) => receiveTranslation(session, fields.get('language'), data));
            events.addEventListener('close', () => fail(session, messages.connection_lost));
            events.addEventListener('error', () => fail(session, messages.connection_lost));

            peer.addEventListener('connectionstatechange', () => {
                if (active !== session) return;
                clearTimeout(session.disconnectTimer);
                if (peer.connectionState === 'disconnected') {
                    showStatus(messages.reconnecting);
                    session.disconnectTimer = setTimeout(() => fail(session, messages.connection_lost), 8000);
                } else if (peer.connectionState === 'failed' || peer.connectionState === 'closed') {
                    fail(session, messages.connection_lost);
                } else if (peer.connectionState === 'connected' && events.readyState === 'open') {
                    showStatus(listeningMessage);
                }
            });

            const offer = await peer.createOffer();
            await peer.setLocalDescription(offer);
            if (active !== session) return;
            const signal = session.abort.signal;
            const token = await requestConnection(session, fields);
            if (!token || active !== session) return;

            const answer = await fetch('https://api.openai.com/v1/realtime/translations/calls', {
                method: 'POST',
                headers: {Authorization: `Bearer ${token.value}`, 'Content-Type': 'application/sdp'},
                body: offer.sdp,
                signal,
            });
            if (!answer.ok) {
                fail(session, messages.service_error);
                return;
            }
            const sdp = await answer.text();
            if (active === session) await peer.setRemoteDescription({type: 'answer', sdp});
        } catch {
            fail(session, messages.service_error);
        }
    });

    stopButton.addEventListener('click', () => {
        if (active) stop(active, stoppedMessage);
    });
    copyButton.addEventListener('click', async () => {
        const text = readTranscript();
        if (active || text.trim() === '') return;
        try {
            await navigator.clipboard.writeText(text);
        } catch {
            notify(messages.transcript_copy_failed, 'error');
            return;
        }
        notify(messages.transcript_copied, 'success');
    });
    window.addEventListener('pagehide', () => {
        cancelCaptionScroll();
        if (active) stop(active, stoppedMessage);
    });
})();

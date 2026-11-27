(() => {
    'use strict';

    const form = document.getElementById('visio-translation');
    const messages = JSON.parse(document.getElementById('visio-translation-messages').textContent);
    const inRoom = form.hasAttribute('data-translation-room');
    const language = form.elements.language;
    const source = form.elements.namedItem('source');
    const startButton = form.querySelector('button[type="submit"]');
    const stopButton = form.querySelector('[data-translation-stop]');
    const status = form.querySelector('[data-translation-status]');
    const transcript = document.getElementById('translation-text');
    const media = navigator.mediaDevices;
    const tabAvailable = !!source && typeof media?.getDisplayMedia === 'function';
    const microphoneAvailable = typeof media?.getUserMedia === 'function';
    const listeningMessage = inRoom ? messages.room_listening : messages.listening;
    const stoppedMessage = inRoom ? messages.room_stopped : messages.stopped;
    let active = null;

    function showStatus(message = '') {
        status.textContent = message;
        status.hidden = message === '';
    }

    function stop(session, message = '') {
        if (active !== session) return;
        active = null;
        clearTimeout(session.connectionTimer);
        clearTimeout(session.disconnectTimer);
        session.abort.abort();
        session.stream?.getTracks().forEach(track => track.stop());
        session.peer?.close();
        setCapturing(false);
        showStatus(message);
    }

    function fail(session, message) {
        if (active !== session) return;
        stop(session);
        if (typeof window.commonNotify === 'function') {
            window.commonNotify(message, 'error');
        } else {
            showStatus(message);
        }
    }

    function setCapturing(capturing) {
        startButton.disabled = capturing;
        stopButton.disabled = !capturing;
        language.disabled = capturing;
        if (source) source.disabled = capturing;
        if (inRoom) {
            startButton.hidden = capturing;
            stopButton.hidden = !capturing;
        }
    }

    if (!window.isSecureContext || (!tabAvailable && !microphoneAvailable) || !window.RTCPeerConnection) {
        showStatus(window.isSecureContext ? messages.unsupported : messages.https_required);
        return;
    }

    if (source) {
        source.querySelector('[value="tab"]').disabled = !tabAvailable;
        source.querySelector('[value="microphone"]').disabled = !microphoneAvailable;
        if (!tabAvailable) source.value = 'microphone';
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
            events.addEventListener('open', () => {
                if (active !== session) return;
                clearTimeout(session.connectionTimer);
                if (inRoom) transcript.textContent = '';
                else transcript.value = '';
                transcript.lang = fields.get('language');
                showStatus(listeningMessage);
            });
            events.addEventListener('message', ({data}) => {
                if (active !== session) return;
                let update;
                try {
                    update = JSON.parse(data);
                } catch {
                    return;
                }
                if (update?.type === 'session.output_transcript.delta' && typeof update.delta === 'string') {
                    if (inRoom) {
                        transcript.append(update.delta);
                        transcript.scrollTo({left: transcript.scrollWidth});
                    } else {
                        const follow = transcript.scrollHeight - transcript.clientHeight - transcript.scrollTop <= 4;
                        transcript.value += update.delta;
                        if (follow) transcript.scrollTop = transcript.scrollHeight;
                    }
                } else if (update?.type === 'session.closed') {
                    stop(session, messages.session_closed);
                } else if (update?.type === 'error') {
                    fail(session, messages.service_error);
                }
            });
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
            const tokenResponse = await fetch(form.action, {method: 'POST', body: fields, signal});
            const token = await tokenResponse.json();
            if (!tokenResponse.ok || typeof token.value !== 'string' || !token.value) {
                fail(session, typeof token.message === 'string' ? token.message : messages.service_error);
                return;
            }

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
    window.addEventListener('pagehide', () => {
        if (active) stop(active, stoppedMessage);
    });
})();

(() => {
    'use strict';

    const form = document.getElementById('visio-translation');
    const messages = JSON.parse(document.getElementById('visio-translation-messages').textContent);
    const language = form.elements.language;
    const startButton = form.querySelector('button[type="submit"]');
    const stopButton = form.querySelector('[data-translation-stop]');
    const status = form.querySelector('[data-translation-status]');
    const transcript = document.getElementById('translation-text');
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
        startButton.disabled = false;
        stopButton.disabled = true;
        language.disabled = false;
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

    if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia || !window.RTCPeerConnection) {
        showStatus(window.isSecureContext ? messages.unsupported : messages.https_required);
        return;
    }

    startButton.disabled = false;
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (active) return;

        const fields = new FormData(form);
        const session = {abort: new AbortController()};
        active = session;
        startButton.disabled = true;
        stopButton.disabled = false;
        language.disabled = true;
        showStatus(messages.permission);

        try {
            const stream = await navigator.mediaDevices.getUserMedia({audio: true});
            if (active !== session) {
                stream.getTracks().forEach(track => track.stop());
                return;
            }
            session.stream = stream;
        } catch (error) {
            fail(session, error.name === 'NotAllowedError' ? messages.microphone_denied : messages.microphone_unavailable);
            return;
        }

        const track = session.stream.getAudioTracks()[0];
        if (!track) {
            fail(session, messages.microphone_unavailable);
            return;
        }
        track.addEventListener('ended', () => fail(session, messages.microphone_ended));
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
                transcript.value = '';
                transcript.lang = fields.get('language');
                showStatus(messages.listening);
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
                    const follow = transcript.scrollHeight - transcript.clientHeight - transcript.scrollTop <= 4;
                    transcript.value += update.delta;
                    if (follow) transcript.scrollTop = transcript.scrollHeight;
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
                    showStatus(messages.listening);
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
        if (active) stop(active, messages.stopped);
    });
    window.addEventListener('pagehide', () => {
        if (active) stop(active, messages.stopped);
    });
})();

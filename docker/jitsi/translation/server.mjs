import {createDecipheriv, createHmac, randomUUID, timingSafeEqual} from 'node:crypto';
import {createServer, request} from 'node:http';
import {WebSocket, WebSocketServer} from 'ws';
import {MeetingAudio, chunkMilliseconds} from './audio.mjs';

const secret = process.env.JWT_APP_SECRET ?? '';
const bridgeKey = process.env.JITSI_TRANSLATION_BRIDGE_KEY ?? '';
const ready = secret.length >= 32 && bridgeKey.length >= 32;
const ticketKey = createHmac('sha256', secret).update('omo-translation-ticket-v2').digest();
const controlUrl = process.env.OMO_TRANSLATION_PROSODY_URL ?? 'http://xmpp.meet.jitsi:5280/omo-translation';
const controlHost = process.env.XMPP_MUC_DOMAIN ?? 'muc.meet.jitsi';
const controlAuthorization = 'Bearer ' + createHmac('sha256', secret).update('omo-translation-control-v1').digest('hex');
const meetings = new Map();
const viewerServer = new WebSocketServer({noServer: true, maxPayload: 8192});
const bridgeServer = new WebSocketServer({noServer: true, maxPayload: 256 * 1024});

function equal(left, right) {
    const leftBytes = Buffer.from(left);
    const rightBytes = Buffer.from(right);
    return leftBytes.length === rightBytes.length && timingSafeEqual(leftBytes, rightBytes);
}

function parseJson(data) {
    try { return JSON.parse(data.toString()); } catch { return null; }
}

function send(socket, message) {
    if (socket.readyState === WebSocket.OPEN) socket.send(JSON.stringify(message));
}

function finish(socket, type, code) {
    send(socket, {type, code});
    socket.close();
}

function claimsFromToken(token) {
    if (typeof token !== 'string' || !/^v2\.[\w-]{39,6144}$/.test(token)) return null;
    const payload = Buffer.from(token.slice(3), 'base64url');
    let claims;
    try {
        const decipher = createDecipheriv('aes-256-gcm', ticketKey, payload.subarray(0, 12), {authTagLength: 16});
        decipher.setAuthTag(payload.subarray(12, 28));
        claims = parseJson(Buffer.concat([decipher.update(payload.subarray(28)), decipher.final()]));
    } catch {
        return null;
    }
    const now = Math.floor(Date.now() / 1000);
    if (!claims || !Number.isInteger(claims.expires) || claims.expires <= now || claims.expires > now + 35
        || !/^omo-[a-f0-9]{32}$/.test(claims.room) || !/^user-[a-f0-9]{64}$/.test(claims.user)
        || !/^[a-f0-9]{8}$/.test(claims.participant) || !/^[a-z]{2}$/.test(claims.language)
        || typeof claims.clientSecret !== 'string' || !/^[!-~]{1,3072}$/.test(claims.clientSecret)) return null;
    return claims;
}

function control(viewer, action) {
    const body = JSON.stringify({action, lease: viewer.lease, meeting: viewer.meetingId,
        room: viewer.room, user: viewer.user, participant: viewer.participant});
    return new Promise((resolve, reject) => {
        const req = request(controlUrl, {
            method: 'POST',
            headers: {authorization: controlAuthorization, host: controlHost,
                'content-type': 'application/json', 'content-length': Buffer.byteLength(body)},
            signal: AbortSignal.timeout(2200),
        }, response => {
            response.on('error', reject);
            if (response.statusCode !== 200) {
                response.resume();
                resolve({status: response.statusCode});
                return;
            }
            let result = '';
            response.setEncoding('utf8');
            response.on('data', chunk => { result += chunk; });
            response.on('end', () => resolve(parseJson(result) ?? {status: 502}));
        });
        req.on('error', reject);
        req.end(body);
    });
}

class Meeting {
    constructor(id) {
        this.id = id;
        this.audio = new MeetingAudio();
        this.languages = new Map();
        this.bridge = null;
        this.bridgeLostAt = 0;
        this.timer = setInterval(() => this.forwardAudio(), chunkMilliseconds);
    }

    collect() {
        if (this.bridge || this.languages.size) return;
        clearInterval(this.timer);
        this.audio.reset();
        meetings.delete(this.id);
    }

    addViewer(viewer, clientSecret) {
        let direction = this.languages.get(viewer.language);
        if (!direction) {
            direction = {viewers: new Set(), clientSecret, socket: null, ready: false};
            this.languages.set(viewer.language, direction);
        }
        direction.viewers.add(viewer);
        if (direction.ready) send(viewer.socket, {type: 'session.ready'});
    }

    removeViewer(viewer) {
        const direction = this.languages.get(viewer.language);
        if (!direction) return;
        direction.viewers.delete(viewer);
        if (direction.viewers.size) return;
        this.languages.delete(viewer.language);
        direction.socket?.close();
        this.collect();
    }

    attachBridge(socket) {
        this.bridge?.close();
        this.audio.reset();
        this.bridge = socket;
        this.bridgeLostAt = 0;
        socket.on('message', data => {
            if (this.bridge !== socket) return;
            const message = parseJson(data);
            if (message?.event === 'ping') {
                send(socket, {event: 'pong', id: message.id});
            } else if (message?.event === 'start' || message?.event === 'stop') {
                this.audio.remove(message[message.event]?.tag);
            } else if (message?.event === 'media' && message.media && this.languages.size) {
                this.audio.append(message.media);
            }
        });
        socket.on('close', () => {
            if (this.bridge !== socket) return;
            this.bridge = null;
            this.bridgeLostAt = performance.now();
            this.audio.reset();
            this.collect();
        });
    }

    openTranslation(language, direction) {
        const socket = new WebSocket('wss://api.openai.com/v1/realtime/translations?model=gpt-realtime-translate', {
            headers: {Authorization: 'Bearer ' + direction.clientSecret},
            handshakeTimeout: 10000,
        });
        direction.clientSecret = null;
        direction.socket = socket;
        const fail = (type = 'error') => {
            if (this.languages.get(language) !== direction) return;
            // Prevent a new OpenAI session while the viewers are closing.
            this.languages.delete(language);
            for (const viewer of direction.viewers) finish(viewer.socket, type);
            this.collect();
        };
        socket.on('open', () => send(socket, {type: 'session.update', session: {audio: {output: {language}}}}));
        socket.on('message', data => {
            const update = parseJson(data);
            if (update?.type === 'session.updated' && !direction.ready) {
                direction.ready = true;
                for (const viewer of direction.viewers) send(viewer.socket, {type: 'session.ready'});
            } else if (update?.type === 'session.output_transcript.delta' && typeof update.delta === 'string') {
                for (const viewer of direction.viewers) send(viewer.socket, {type: update.type, delta: update.delta});
            } else if (update?.type === 'error') {
                console.error('Translation rejected by OpenAI:', update.error?.code ?? 'unknown');
                fail();
                socket.close();
            } else if (update?.type === 'session.closed') {
                fail('session.closed');
                socket.close();
            }
        });
        socket.on('error', () => {
            console.error('OpenAI translation connection failed.');
            fail();
        });
        socket.on('close', () => fail());
    }

    forwardAudio() {
        if (!this.languages.size) return;
        if (!this.bridge) {
            if (this.bridgeLostAt && performance.now() - this.bridgeLostAt > 8000) {
                for (const direction of this.languages.values()) {
                    for (const viewer of direction.viewers) finish(viewer.socket, 'error', 'connection_lost');
                }
                this.bridgeLostAt = 0;
            }
            return;
        }
        const audio = this.audio.mix().toString('base64');
        for (const [language, direction] of this.languages) {
            if (!direction.socket) this.openTranslation(language, direction);
            if (direction.ready) {
                if (direction.socket.bufferedAmount > 256 * 1024) {
                    direction.socket.terminate();
                } else {
                    send(direction.socket, {type: 'session.input_audio_buffer.append', audio});
                }
            }
        }
    }
}

function meetingFor(id) {
    if (!meetings.has(id)) meetings.set(id, new Meeting(id));
    return meetings.get(id);
}

viewerServer.on('connection', socket => {
    socket.on('error', () => socket.terminate());
    const handshake = setTimeout(() => socket.close(), 5000);
    socket.once('close', () => clearTimeout(handshake));
    socket.once('message', async data => {
        clearTimeout(handshake);
        const claims = claimsFromToken(parseJson(data)?.token);
        if (!claims) return finish(socket, 'error', 'unauthorized');

        const {room, user, participant, language, clientSecret} = claims;
        const viewer = {room, user, participant, language, socket, lease: randomUUID()};
        let result;
        try {
            result = await control(viewer, 'start');
        } catch (error) {
            console.error('Jitsi translation control failed:', error.message);
            return finish(socket, 'error');
        }
        if (!result.meeting) {
            if (result.status !== 403 && result.status !== 404) console.error('Jitsi translation control HTTP', result.status);
            return finish(socket, 'error', result.status === 403 || result.status === 404 ? 'not_in_room' : 'unavailable');
        }
        viewer.meetingId = result.meeting;
        const release = () => control(viewer, 'stop').catch(() => {});
        if (socket.readyState !== WebSocket.OPEN) return release();
        const meeting = meetingFor(viewer.meetingId);
        let alive = true;
        socket.on('pong', () => { alive = true; });
        const heartbeat = setInterval(async () => {
            if (socket.readyState !== WebSocket.OPEN) return;
            if (!alive) return socket.terminate();
            alive = false;
            socket.ping();
            try {
                const renewed = await control(viewer, 'renew');
                if (!renewed.meeting) finish(socket, 'session.closed');
            } catch {
                finish(socket, 'error');
            }
        }, 3000);
        socket.once('close', () => {
            clearInterval(heartbeat);
            meeting.removeViewer(viewer);
            release();
        });
        meeting.addViewer(viewer, clientSecret);
    });
});

const server = createServer((request, response) => {
    response.writeHead(request.url === '/health' ? (ready ? 200 : 503) : 404).end();
});
server.on('upgrade', (request, socket, head) => {
    if (!ready) return socket.destroy();
    let url;
    try { url = new URL(request.url, 'http://jitsi-translation'); } catch { return socket.destroy(); }
    if (url.pathname === '/omo-translation') {
        viewerServer.handleUpgrade(request, socket, head, client => viewerServer.emit('connection', client));
    } else if (url.pathname === '/bridge') {
        const id = url.searchParams.get('meeting');
        const key = request.headers['x-omo-bridge-key'];
        if (!/^[a-f0-9-]{36}$/.test(id) || typeof key !== 'string' || !equal(key, bridgeKey)) return socket.destroy();
        bridgeServer.handleUpgrade(request, socket, head, client => {
            client.on('error', () => client.terminate());
            meetingFor(id).attachBridge(client);
        });
    } else {
        socket.destroy();
    }
});
server.listen(8080, '0.0.0.0', () => {
    console.log(ready ? 'Jitsi translation relay listening.' : 'Jitsi translation relay is missing its server credentials.');
});

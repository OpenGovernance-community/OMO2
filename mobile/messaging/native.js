import { KeychainAccess, SecureStorage } from '@aparajita/capacitor-secure-storage';
import { App } from '@capacitor/app';
import { Browser } from '@capacitor/browser';
import { Capacitor, CapacitorHttp } from '@capacitor/core';
import { sha256 } from '@noble/hashes/sha2.js';
import { MessagingError, readResponse, requestData } from '../../omo/messages/api.js';
import { MessagingApp } from '../../omo/messages/app.js';

const callbackUrl = 'org.omo2.messaging://login/callback';
const sessionKey = 'omo-messaging-session';
const pendingKey = 'omo-messaging-authorization';
const historyKey = 'omo-messaging-last-server';
const endpoint = '/omo/api/messaging/mobile.php';

function serverAddress(input) {
    const address = (typeof input === 'string' ? input : '').trim();
    try {
        const url = new URL(/^[a-z][a-z0-9+.-]*:\/\//i.test(address) ? address : 'https://' + address);
        if (url.protocol === 'https:' && url.hostname && !url.username && !url.password
            && (url.pathname === '/' || /^\/omo(?:\/|$)/.test(url.pathname))) {
            return url.origin;
        }
    } catch {
        // Validation below also covers malformed URLs.
    }
    throw new MessagingError('Saisissez l’adresse HTTPS de votre serveur OMO.');
}

function base64url(bytes) {
    return btoa(String.fromCharCode(...bytes)).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
}

async function request(server, token, action, fields, method = 'GET', timeout = 12000) {
    const { query, body } = requestData(action, fields, method);
    const headers = { Accept: 'application/json' };
    if (body) headers['Content-Type'] = 'application/json';
    if (token) headers.Authorization = 'Bearer ' + token;
    let response;
    try {
        response = await CapacitorHttp.request({
            url: server + endpoint + query,
            method,
            headers,
            data: body,
            connectTimeout: timeout,
            readTimeout: timeout,
            disableRedirects: true,
        });
    } catch {
        throw new MessagingError('Impossible de joindre le serveur OMO. Vérifiez l’adresse et votre connexion.');
    }
    return readResponse(response.status, response.data);
}

class NativeMessaging {
    native = true;
    foreground = true;
    connection = null;
    server = '';

    get active() {
        return this.connection !== null;
    }

    async initialize(callbacks) {
        this.callbacks = callbacks;
        this.server = localStorage.getItem(historyKey) ?? '';
        const saved = await SecureStorage.get(sessionKey, false, false);
        if (saved && typeof saved === 'object' && /^[a-f0-9]{64}$/.test(saved.token)
            && saved.server === serverAddress(saved.server)) {
            this.connection = saved;
            this.server = saved.server;
        }
        await App.addListener('appUrlOpen', ({ url }) => void this.finishSignIn(url));
        await App.addListener('appStateChange', ({ isActive }) => {
            this.foreground = isActive;
            if (isActive) void callbacks.resume();
        });
        if (Capacitor.getPlatform() === 'android') {
            await App.addListener('backButton', () => {
                if (!callbacks.back()) void App.minimizeApp();
            });
        }
        const launched = await App.getLaunchUrl();
        if (launched?.url) await this.finishSignIn(launched.url, false);
    }

    request(action, fields, method) {
        if (!this.connection) throw new MessagingError('Connectez-vous à votre compte OMO.', 401);
        return request(this.connection.server, this.connection.token, action, fields, method);
    }

    async signIn(address) {
        const server = serverAddress(address);
        let info;
        try {
            info = await request(server, '', 'server', {});
        } catch (error) {
            if (error.status) throw new MessagingError('Cette adresse ne propose pas la messagerie OMO. Vérifiez que le serveur est à jour.');
            throw error;
        }
        if (info.protocol !== 1) {
            throw new MessagingError('La version de la messagerie sur ce serveur est incompatible avec cette app.');
        }
        if (this.connection) await this.signOut();
        this.server = server;
        localStorage.setItem(historyKey, server);
        const state = base64url(crypto.getRandomValues(new Uint8Array(32)));
        const verifier = base64url(crypto.getRandomValues(new Uint8Array(32)));
        const challenge = base64url(sha256(new TextEncoder().encode(verifier)));
        await SecureStorage.set(pendingKey, { server, verifier, state, expires: Date.now() + 900000 },
            false, false, KeychainAccess.whenUnlockedThisDeviceOnly);
        const query = new URLSearchParams({ state, challenge });
        await Browser.open({ url: server + '/omo/api/messaging/authorize.php?' + query });
    }

    async finishSignIn(rawUrl, notify = true) {
        if (this.connection || this.finishing) return;
        let url;
        try {
            url = new URL(rawUrl);
        } catch {
            return;
        }
        if (url.protocol + '//' + url.host + url.pathname !== callbackUrl || url.username || url.password || url.hash) return;
        this.finishing = true;
        try {
            const pending = await SecureStorage.get(pendingKey, false, false);
            if (!pending || pending.expires < Date.now() || pending.state !== url.searchParams.get('state')) return;
            if (url.searchParams.get('error') === 'access_denied') {
                await SecureStorage.remove(pendingKey, false);
                this.callbacks.status('Connexion annulée.');
                await Browser.close().catch(() => {});
                return;
            }
            const code = url.searchParams.get('code') ?? '';
            if (!/^[a-f0-9]{64}$/.test(code)) return;
            this.callbacks.status('Validation de la connexion…');
            const server = serverAddress(pending.server);
            const result = await request(server, '', 'exchange', { code, verifier: pending.verifier }, 'POST');
            if (typeof result.token !== 'string' || !/^[a-f0-9]{64}$/.test(result.token)) {
                throw new MessagingError('Le serveur OMO n’a pas renvoyé de session valide.');
            }
            const session = { server, token: result.token };
            await SecureStorage.set(sessionKey, session, false, false, KeychainAccess.whenUnlockedThisDeviceOnly);
            this.connection = session;
            this.server = server;
            await SecureStorage.remove(pendingKey, false);
            await Browser.close().catch(() => {});
            if (notify) await this.callbacks.connected();
        } catch (error) {
            this.callbacks.status(error.message || 'Relancez la connexion depuis la messagerie.');
            await Browser.close().catch(() => {});
        } finally {
            this.finishing = false;
        }
    }

    async clearSession() {
        await SecureStorage.remove(sessionKey, false);
        this.connection = null;
    }

    async signOut() {
        const connection = this.connection;
        if (connection) {
            await request(connection.server, connection.token, 'logout', {}, 'POST', 4500).catch(() => {});
        }
        await this.clearSession();
        await SecureStorage.remove(pendingKey, false);
    }
}

new MessagingApp(new NativeMessaging()).start();

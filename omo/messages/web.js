import { MessagingError, readResponse, requestData } from './api.js';
import { MessagingApp } from './app.js';

const browser = {
    native: false,
    active: true,
    async request(action, fields = {}, method = 'GET') {
        const { query, body } = requestData(action, fields, method);
        let response;
        try {
            response = await fetch('/omo/api/messaging/index.php' + query, {
                method,
                credentials: 'same-origin',
                cache: 'no-store',
                headers: body ? { 'Content-Type': 'application/json' } : {},
                body: body ? JSON.stringify(body) : undefined,
                signal: AbortSignal.timeout(12000),
            });
        } catch {
            throw new MessagingError('La connexion au serveur OMO a été interrompue.');
        }
        return readResponse(response.status, await response.json().catch(() => null));
    },
};

new MessagingApp(browser).start();

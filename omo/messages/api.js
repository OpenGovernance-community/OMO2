export class MessagingError extends Error {
    constructor(message, status = 0, code = '') {
        super(message);
        this.status = status;
        this.code = code;
    }
}

export function requestData(action, fields, method) {
    const values = { ...fields, action };
    return method === 'GET'
        ? { query: '?' + new URLSearchParams(values), body: undefined }
        : { query: '', body: values };
}

export function readResponse(status, body) {
    const hasPayload = body && typeof body === 'object' && !Array.isArray(body);
    if (status < 200 || status >= 300 || !hasPayload) {
        throw new MessagingError(
            hasPayload && typeof body.message === 'string' ? body.message : 'Le serveur OMO n’a pas répondu comme attendu.',
            status,
            hasPayload && typeof body.error === 'string' ? body.error : '',
        );
    }
    return body;
}

export function newClientKey() {
    return Array.from(crypto.getRandomValues(new Uint8Array(16)), byte => byte.toString(16).padStart(2, '0')).join('');
}

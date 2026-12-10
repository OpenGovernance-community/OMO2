import { newClientKey } from './api.js';

const text = {
    connecting: 'Connexion au serveur OMO…',
    browserOpened: 'Terminez la connexion dans le navigateur, puis ouvrez la messagerie.',
    expired: 'Votre session a expiré. Reconnectez-vous à OMO.',
    genericError: 'La messagerie n’est pas disponible pour le moment.',
    networkError: 'Connexion interrompue. La messagerie réessaie automatiquement.',
    emptyOrganizations: 'Votre compte n’est affilié à aucune organisation.',
    emptyChannels: 'Aucun canal ne correspond à vos affiliations dans cette organisation.',
    noChannels: 'Aucun canal visible dans cette organisation.',
    noThreads: 'Aucun fil dans ce canal. Créez un fil pour lancer la discussion.',
    noMessages: 'Aucun message',
    restricted: 'Réservé aux membres du canal',
    archiveLabel: 'Archivé',
    you: 'Vous',
};

const clock = new Intl.DateTimeFormat('fr-CH', { dateStyle: 'short', timeStyle: 'short' });
const elements = new Map(Array.from(document.querySelectorAll('[id]'), node => [node.id, node]));
const ui = id => elements.get(id);

function node(tag, className, label) {
    const element = document.createElement(tag);
    if (className) element.className = className;
    if (label !== undefined) element.textContent = label;
    return element;
}

function initials(name) {
    return name.trim().split(/\s+/u, 2).map(word => Array.from(word)[0] ?? '').join('').toUpperCase() || '•';
}

function empty(label) {
    return node('p', 'messaging-empty', label);
}

function itemRow({ label, detail, id, kind, unread, accessible = true }, open) {
    const item = node('li');
    const row = node(accessible ? 'button' : 'div', 'messaging-row');
    if (accessible) {
        row.type = 'button';
        row.dataset.itemId = String(id);
        row.addEventListener('click', open);
    }
    const avatar = node('span', 'messaging-avatar' + (kind === 'role' ? ' messaging-avatar--role' : ''), initials(label));
    avatar.setAttribute('aria-hidden', 'true');
    const copy = node('span', 'messaging-row-copy');
    copy.append(node('strong', '', label));
    if (detail) copy.append(node('span', 'messaging-muted', detail));
    row.append(avatar, copy);
    if (unread > 0) {
        const badge = node('span', 'messaging-unread', String(unread));
        badge.setAttribute('aria-label', unread + (unread === 1 ? ' message non lu' : ' messages non lus'));
        row.append(badge);
    }
    if (accessible) {
        const arrow = node('span', 'messaging-chevron', '›');
        arrow.setAttribute('aria-hidden', 'true');
        row.append(arrow);
    }
    item.append(row);
    return item;
}

function messageRow(message) {
    const item = node('li', 'messaging-message' + (message.own ? ' messaging-message--own' : ''));
    const metadata = node('div', 'messaging-message-meta');
    metadata.append(node('strong', '', message.own ? text.you : message.author));
    const date = new Date(message.createdAt ?? '');
    if (Number.isFinite(date.getTime())) {
        const time = node('time', '', clock.format(date));
        time.dateTime = message.createdAt;
        metadata.append(time);
    }
    item.append(metadata, node('p', '', message.text));
    return item;
}

export class MessagingApp {
    constructor(transport) {
        this.transport = transport;
        this.organizations = [];
        this.organizationId = 0;
        this.channel = null;
        this.topic = null;
        this.revision = 0;
        this.online = true;
        this.onlyMine = true;
        this.workspace = false;
        this.reading = false;
        this.refreshing = null;
        this.lastRefresh = 0;
    }

    async start() {
        ui('server-form').addEventListener('submit', event => {
            event.preventDefault();
            void this.signIn();
        });
        ui('retry-bootstrap').addEventListener('click', () => void this.connect());
        ui('change-server').addEventListener('click', () => ui('server-dialog').showModal());
        ui('confirm-server-change').addEventListener('click', () => void this.switchServer());
        document.querySelectorAll('[data-close]').forEach(button => {
            button.addEventListener('click', () => button.closest('dialog').close());
        });
        document.querySelectorAll('[data-back]').forEach(button => button.addEventListener('click', () => this.back()));
        ui('toggle-channels').addEventListener('click', () => {
            this.onlyMine = !this.onlyMine;
            this.renderChannels();
        });
        ui('new-thread').addEventListener('click', () => this.openTopicDialog('create'));
        ui('manage-thread').addEventListener('click', () => this.openTopicDialog('rename'));
        ui('topic-archive').addEventListener('click', () => this.openTopicDialog('archive'));
        ui('topic-form').addEventListener('submit', event => {
            event.preventDefault();
            void this.saveTopic();
        });
        ui('message-form').addEventListener('submit', event => {
            event.preventDefault();
            void this.send();
        });
        ui('older-messages').addEventListener('click', () => void this.loadOlder());
        ui('latest-messages').addEventListener('click', () => {
            this.scrollToLatest();
            void this.markRead();
        });
        ui('history').addEventListener('scroll', () => {
            if (this.topic && this.atLatest()) void this.markRead();
        }, { passive: true });
        window.addEventListener('online', () => void this.refresh(true));
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) void this.refresh(true);
        });
        window.setInterval(() => void this.refresh(), 2500);

        try {
            await this.transport.initialize?.({
                connected: () => this.connect(),
                status: message => this.showLoginStatus(message),
                resume: () => this.refresh(true),
                back: () => this.back(),
            });
            if (this.transport.active) await this.connect();
            else this.showLogin();
        } catch (error) {
            this.showLogin(error.message || text.genericError, true);
        }
    }

    showLogin(message = '', retry = false) {
        this.workspace = false;
        this.revision++;
        this.online = true;
        this.organizations = [];
        this.organizationId = 0;
        this.channel = null;
        this.topic = null;
        this.channelItems = [];
        this.messageAttempt = null;
        this.topicAttempt = null;
        for (const id of ['topic-dialog', 'server-dialog']) ui(id).close();
        ui('message-list').replaceChildren();
        ui('thread-list').replaceChildren();
        ui('channel-list').replaceChildren();
        ui('conversation-title').textContent = '';
        ui('conversation-channel').textContent = '';
        ui('threads-title').textContent = '';
        ui('organizations').replaceChildren();
        ui('message-text').value = '';
        ui('topic-title').value = '';
        ui('server-name').textContent = '';
        ui('startup').hidden = true;
        ui('workspace').hidden = true;
        ui('login-screen').hidden = false;
        ui('server-form').hidden = !this.transport.native;
        ui('web-sign-in').hidden = this.transport.native || retry;
        ui('retry-bootstrap').hidden = !retry;
        if (this.transport.native) ui('server-address').value = this.transport.server ?? '';
        this.showLoginStatus(message);
    }

    showLoginStatus(message) {
        ui('login-status').textContent = message;
        ui('login-status').hidden = message === '';
    }

    async signIn() {
        const button = ui('server-form').querySelector('button');
        if (button.disabled) return;
        button.disabled = true;
        this.showLoginStatus(text.connecting);
        try {
            await this.transport.signIn(ui('server-address').value);
            this.showLoginStatus(text.browserOpened);
        } catch (error) {
            this.showLoginStatus(error.message || text.genericError);
        } finally {
            button.disabled = false;
        }
    }

    async connect() {
        if (this.connecting) return;
        this.connecting = true;
        this.showLoginStatus(text.connecting);
        try {
            const data = await this.transport.request('bootstrap');
            this.organizations = data.organizations;
            this.workspace = true;
            ui('startup').hidden = true;
            ui('login-screen').hidden = true;
            ui('workspace').hidden = false;
            ui('server-name').textContent = this.transport.server ?? '';
            ui('server-name').hidden = !this.transport.native;
            ui('change-server').hidden = !this.transport.native;
            this.selectOrganization(this.organizations[0]?.id ?? 0);
        } catch (error) {
            if (error.status === 401) await this.sessionExpired();
            else this.showLogin(error.message || text.genericError, true);
        } finally {
            this.connecting = false;
        }
    }

    async sessionExpired() {
        await this.transport.clearSession?.();
        this.showLogin(text.expired);
    }

    async switchServer() {
        const button = ui('confirm-server-change');
        if (button.disabled) return;
        button.disabled = true;
        try {
            await this.transport.signOut();
            this.showLogin();
            ui('server-address').focus();
            ui('server-address').select();
        } catch (error) {
            this.notify(error.message || text.genericError, 'error');
        } finally {
            button.disabled = false;
        }
    }

    selectOrganization(organizationId) {
        this.organizationId = organizationId;
        this.onlyMine = true;
        const tabs = this.organizations.map(organization => {
            const selected = organization.id === organizationId;
            const tab = node('button', 'generic-action-button ' + (selected
                ? 'generic-action-button--main' : 'generic-action-button--secondary'), organization.name);
            tab.type = 'button';
            tab.setAttribute('aria-pressed', String(selected));
            tab.addEventListener('click', () => {
                this.selectOrganization(organization.id);
                ui('organizations').querySelector('[aria-pressed="true"]')?.focus();
            });
            return tab;
        });
        ui('organizations').replaceChildren(...tabs);
        this.navigate();
    }

    navigate(channel = null, topic = null) {
        this.revision++;
        this.channel = channel;
        this.topic = topic;
        this.channelItems = [];
        this.listSignature = '';
        this.newest = 0;
        this.oldest = 0;
        this.lastRead = 0;
        this.sending = false;
        this.messageAttempt = null;
        this.topicAttempt = null;
        ui('message-text').value = '';
        ui('message-form').querySelector('button').disabled = false;
        ui('older-messages').disabled = false;
        ui('latest-messages').hidden = true;
        ui('older-messages').hidden = true;
        ui('empty-conversation').hidden = true;
        ui('message-list').replaceChildren();
        ui('thread-list').replaceChildren();
        ui('channel-list').replaceChildren();
        ui('channels-view').hidden = Boolean(channel);
        ui('threads-view').hidden = !channel || Boolean(topic);
        ui('conversation-view').hidden = !topic;
        ui('threads-title').textContent = channel?.name ?? '';
        ui('conversation-title').textContent = '';
        ui('conversation-channel').textContent = '';
        this.hideNetworkStatus();
        if (!channel) this.renderChannels(!this.organizationId ? text.emptyOrganizations : '');
        else if (topic) this.renderConversation();
        if (this.organizationId) void this.refresh(true);
    }

    back() {
        const dialog = document.querySelector('dialog[open]');
        if (dialog) {
            dialog.close();
            return true;
        }
        if (this.topic) this.navigate(this.channel);
        else if (this.channel) this.navigate();
        else return false;
        return true;
    }

    context() {
        const query = { organizationId: this.organizationId };
        if (this.channel) query.channelId = this.channel.id;
        if (this.topic) query.topicId = this.topic.id;
        return query;
    }

    async refresh(force = false) {
        if (!this.workspace || !this.organizationId || document.hidden || this.transport.foreground === false) return;
        const revision = this.revision;
        if (this.refreshing === revision) {
            if (force) this.refreshAgain = revision;
            return;
        }
        if (!force && !this.topic && Date.now() - this.lastRefresh < 10000) return;
        this.refreshing = revision;
        this.lastRefresh = Date.now();
        const query = this.context();
        try {
            if (this.topic) {
                const firstLoad = this.newest === 0;
                const data = await this.transport.request('messages', { ...query, after: this.newest });
                if (revision !== this.revision) return;
                this.topic = data.topic;
                this.channel = data.channel;
                this.renderConversation();
                if (firstLoad) ui('older-messages').hidden = !data.hasMore;
                this.addMessages(data.messages, false, firstLoad);
                if (!firstLoad && data.hasMore) this.refreshAgain = revision;
                void this.markRead();
            } else if (this.channel) {
                const data = await this.transport.request('threads', query);
                if (revision !== this.revision) return;
                this.channel = data.channel;
                ui('threads-title').textContent = this.channel.name;
                const signature = JSON.stringify(data.threads);
                if (signature !== this.listSignature) {
                    this.listSignature = signature;
                    this.renderThreads(data.threads);
                }
            } else {
                const data = await this.transport.request('channels', query);
                if (revision !== this.revision) return;
                const signature = JSON.stringify(data.channels);
                if (signature !== this.listSignature) {
                    this.listSignature = signature;
                    this.channelItems = data.channels;
                    this.renderChannels();
                }
            }
            this.hideNetworkStatus();
        } catch (error) {
            if (revision === this.revision) await this.handleRefreshError(error);
        } finally {
            if (this.refreshing === revision) this.refreshing = null;
            if (this.refreshAgain === revision) {
                this.refreshAgain = null;
                if (revision === this.revision) void this.refresh(true);
            }
        }
    }

    async handleRefreshError(error) {
        if (error.status === 401) {
            await this.sessionExpired();
        } else if (error.code === 'organization_unavailable') {
            this.notify(error.message, 'error');
            await this.connect();
        } else if (['channel_unavailable', 'thread_unavailable'].includes(error.code)) {
            if (ui('topic-dialog').open) ui('topic-dialog').close();
            this.notify(error.message, 'error');
            this.navigate(error.code === 'thread_unavailable' ? this.channel : null);
        } else {
            this.online = false;
            ui('network-status').textContent = error.status ? (error.message || text.genericError) : text.networkError;
            ui('network-status').hidden = false;
        }
    }

    hideNetworkStatus() {
        this.online = true;
        ui('network-status').hidden = true;
    }

    renderChannels(initial = null) {
        const target = ui('channel-list');
        ui('channels-title').textContent = this.onlyMine ? 'Mes canaux' : 'Tous les canaux';
        ui('toggle-channels').textContent = this.onlyMine ? 'Tous les canaux' : 'Mes canaux';
        ui('toggle-channels').hidden = !this.organizationId;
        const focused = target.contains(document.activeElement) ? document.activeElement.dataset.itemId : null;
        target.replaceChildren();
        const channels = this.channelItems.filter(channel => !this.onlyMine || channel.affiliated);
        if (!channels.length) {
            if (initial !== '') target.append(empty(initial ?? (this.onlyMine ? text.emptyChannels : text.noChannels)));
            return;
        }
        for (const [type, title] of [['circle', 'Cercles'], ['role', 'Rôles']]) {
            const group = channels.filter(channel => channel.type === type);
            if (!group.length) continue;
            const rows = node('ul', 'messaging-rows');
            target.append(node('h2', 'messaging-group-heading', title), rows);
            for (const channel of group) {
                rows.append(itemRow({
                    label: channel.name,
                    detail: channel.canAccess ? '' : text.restricted,
                    id: channel.id,
                    kind: type,
                    unread: channel.unread,
                    accessible: channel.canAccess,
                }, () => this.navigate(channel)));
            }
        }
        if (focused) target.querySelector('[data-item-id="' + focused + '"]')?.focus({ preventScroll: true });
    }

    renderThreads(threads) {
        const target = ui('thread-list');
        const focused = target.contains(document.activeElement) ? document.activeElement.dataset.itemId : null;
        target.replaceChildren();
        if (!threads.length) {
            target.append(empty(text.noThreads));
            return;
        }
        const rows = node('ul', 'messaging-rows');
        for (const topic of threads) {
            const preview = topic.preview || text.noMessages;
            rows.append(itemRow({
                label: topic.title,
                detail: topic.active ? preview : text.archiveLabel + ' · ' + preview,
                id: topic.id,
                unread: topic.unread,
            }, () => this.navigate(this.channel, topic)));
        }
        target.append(rows);
        if (focused) target.querySelector('[data-item-id="' + focused + '"]')?.focus({ preventScroll: true });
    }

    renderConversation() {
        ui('conversation-title').textContent = this.topic.title;
        ui('conversation-channel').textContent = this.channel.name;
        ui('manage-thread').hidden = !this.topic.canManage;
        ui('message-form').hidden = !this.topic.canPost;
        ui('archive-note').hidden = this.topic.active !== false;
    }

    atLatest() {
        const history = ui('history');
        return history.scrollHeight - history.scrollTop - history.clientHeight < 40;
    }

    scrollToLatest() {
        ui('history').scrollTop = ui('history').scrollHeight;
        ui('latest-messages').hidden = true;
    }

    addMessages(messages, older, initial = false) {
        const history = ui('history');
        const height = history.scrollHeight;
        const offset = history.scrollTop;
        const follow = initial || this.atLatest();
        const different = messages.filter(message => !this.newest || (older ? message.id < this.oldest : message.id > this.newest));
        const list = ui('message-list');
        const rows = different.map(messageRow);
        if (older) list.prepend(...rows);
        else list.append(...rows);
        if (different.length) {
            this.oldest = this.oldest ? Math.min(this.oldest, different[0].id) : different[0].id;
            this.newest = Math.max(this.newest, different.at(-1).id);
            if (older) history.scrollTop = offset + history.scrollHeight - height;
            else if (follow) this.scrollToLatest();
            else ui('latest-messages').hidden = false;
        }
        ui('empty-conversation').hidden = this.newest > 0;
    }

    async loadOlder() {
        const button = ui('older-messages');
        const revision = this.revision;
        if (!this.oldest || button.disabled) return;
        button.disabled = true;
        try {
            const data = await this.transport.request('messages', { ...this.context(), before: this.oldest });
            if (revision !== this.revision) return;
            this.addMessages(data.messages, true);
            button.hidden = !data.hasMore;
        } catch (error) {
            if (revision === this.revision) await this.handleRefreshError(error);
        } finally {
            if (revision === this.revision) button.disabled = false;
        }
    }

    async markRead() {
        const revision = this.revision;
        if (!this.topic || !this.newest || this.newest <= this.lastRead || this.reading || !this.online
            || document.hidden || this.transport.foreground === false || !this.atLatest()) return;
        const messageId = this.newest;
        this.reading = true;
        try {
            await this.transport.request('read', { ...this.context(), messageId }, 'POST');
            if (revision === this.revision) this.lastRead = messageId;
        } catch {
            // A transient failure is retried by the next foreground sync.
        } finally {
            this.reading = false;
        }
    }

    async send() {
        const input = ui('message-text');
        const value = input.value.trim();
        if (!this.topic?.canPost || !value || this.sending) return;
        const button = ui('message-form').querySelector('button');
        const revision = this.revision;
        this.sending = true;
        button.disabled = true;
        if (this.messageAttempt?.value !== value) this.messageAttempt = { value, key: newClientKey() };
        try {
            await this.transport.request('send', { ...this.context(), text: value, clientKey: this.messageAttempt.key }, 'POST');
            if (revision !== this.revision) return;
            if (input.value.trim() === value) input.value = '';
            this.messageAttempt = null;
            void this.refresh(true);
        } catch (error) {
            if (revision === this.revision) await this.handleActionError(error);
        } finally {
            if (revision === this.revision) {
                this.sending = false;
                button.disabled = false;
            }
        }
    }

    openTopicDialog(mode) {
        const dialog = ui('topic-dialog');
        const form = ui('topic-form');
        const field = ui('topic-title');
        form.dataset.mode = mode;
        form.dataset.revision = String(this.revision);
        const archiving = mode === 'archive';
        const active = this.topic?.active;
        form.dataset.reopen = String(active === false);
        ui('topic-form-heading').textContent = mode === 'create' ? 'Nouveau fil'
            : (archiving ? (active ? 'Archiver ce fil' : 'Rouvrir ce fil') : 'Renommer le fil');
        ui('topic-title-group').hidden = archiving;
        ui('topic-confirmation').hidden = !archiving;
        ui('topic-confirmation').textContent = active ? 'Les messages resteront consultables après l’archivage.' : 'Les membres pourront à nouveau publier des messages.';
        ui('topic-error').hidden = true;
        ui('topic-archive').hidden = mode !== 'rename';
        ui('topic-archive').textContent = active ? 'Archiver' : 'Rouvrir';
        ui('topic-submit').textContent = mode === 'create' ? 'Créer' : (archiving ? (active ? 'Archiver' : 'Rouvrir') : 'Enregistrer');
        field.required = !archiving;
        field.value = mode === 'rename' ? this.topic.title : '';
        if (mode === 'create') this.topicAttempt = null;
        if (!dialog.open) dialog.showModal();
        if (!archiving) field.focus();
    }

    async saveTopic() {
        const form = ui('topic-form');
        const submit = ui('topic-submit');
        const revision = this.revision;
        if (submit.disabled || Number(form.dataset.revision) !== revision || !this.channel) return;
        const mode = form.dataset.mode;
        const title = ui('topic-title').value.trim();
        if (mode !== 'archive' && !title) {
            ui('topic-error').textContent = 'Saisissez un titre pour le fil.';
            ui('topic-error').hidden = false;
            return;
        }
        submit.disabled = true;
        ui('topic-archive').disabled = true;
        ui('topic-error').hidden = true;
        const query = this.context();
        try {
            if (mode === 'create') {
                if (this.topicAttempt?.title !== title) this.topicAttempt = { title, key: newClientKey() };
                const result = await this.transport.request('create', { ...query, title, clientKey: this.topicAttempt.key }, 'POST');
                if (revision !== this.revision) return;
                ui('topic-dialog').close();
                this.navigate(this.channel, result.topic);
                this.notify('Fil créé.', 'success');
            } else {
                const result = await this.transport.request('update', {
                    ...query,
                    ...(mode === 'archive' ? { active: form.dataset.reopen === 'true' } : { title }),
                }, 'POST');
                if (revision !== this.revision) return;
                this.topic = result.topic;
                ui('topic-dialog').close();
                this.renderConversation();
                this.notify(mode === 'rename' ? 'Fil renommé.' : (this.topic.active ? 'Fil rouvert.' : 'Fil archivé.'), 'success');
            }
        } catch (error) {
            if (revision !== this.revision) return;
            if (error.status === 401 || ['organization_unavailable', 'channel_unavailable', 'thread_unavailable'].includes(error.code)) {
                await this.handleRefreshError(error);
            } else {
                ui('topic-error').textContent = error.message || text.genericError;
                ui('topic-error').hidden = false;
            }
        } finally {
            submit.disabled = false;
            ui('topic-archive').disabled = false;
        }
    }

    async handleActionError(error) {
        if (error.status === 401 || ['organization_unavailable', 'channel_unavailable', 'thread_unavailable'].includes(error.code)) {
            await this.handleRefreshError(error);
        } else {
            this.notify(error.message || text.genericError, 'error');
            if (error.code === 'thread_archived') void this.refresh(true);
        }
    }

    notify(message, type) {
        if (typeof window.commonNotify === 'function') window.commonNotify(message, type);
        else {
            ui('network-status').textContent = message;
            ui('network-status').hidden = false;
        }
    }
}

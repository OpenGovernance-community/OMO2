<?php
require_once dirname(__DIR__, 3) . '/shared_functions.php';
require_once dirname(__DIR__, 3) . '/common/auth.php';
require_once __DIR__ . '/translations.php';

use dbObject\ArrayHolon;
use dbObject\ArrayOrganization;
use dbObject\ChatMessage;
use dbObject\ChatTopic;
use dbObject\ChatTopicRead;
use dbObject\Holon;
use dbObject\Organization;
use dbObject\User;
use dbObject\UserHolon;
use dbObject\UserOrganization;

const OMO_MESSAGING_CALLBACK = 'org.omo2.messaging://login/callback';
const OMO_MESSAGING_PROTOCOL = 1;

function omoMessagingRespond(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function omoMessagingError(string $error, int $status): never
{
    omoMessagingRespond(['error' => $error, 'message' => omoMessagingT($error)], $status);
}

function omoMessagingInput(): array
{
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        return $_GET;
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: GET, POST');
        omoMessagingError('invalid_request', 405);
    }
    if (strtolower(trim(explode(';', (string)($_SERVER['CONTENT_TYPE'] ?? ''), 2)[0])) !== 'application/json') {
        omoMessagingError('invalid_request', 415);
    }
    $body = file_get_contents('php://input', false, null, 0, 32769);
    if (!is_string($body) || strlen($body) > 32768) {
        omoMessagingError('invalid_request', 413);
    }
    $input = json_decode($body, true);
    if (!is_array($input) || array_is_list($input)) {
        omoMessagingError('invalid_request', 400);
    }
    return $input;
}

function omoMessagingId(array $input, string $key): int
{
    $value = $input[$key] ?? null;
    if (!is_int($value) && !is_string($value)) {
        return 0;
    }
    return (int)(filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]) ?: 0);
}

function omoMessagingText(array $input, string $key, int $limit, string $error): string
{
    $value = $input[$key] ?? '';
    $value = is_string($value) ? trim($value) : '';
    if ($value === '' || !mb_check_encoding($value, 'UTF-8') || mb_strlen($value, 'UTF-8') > $limit) {
        omoMessagingError($error, 422);
    }
    return $value;
}

function omoMessagingRequestKey(array $input, int $userId): string
{
    $key = $input['clientKey'] ?? '';
    if (!is_string($key) || !preg_match('/\A[a-f0-9]{32}\z/', $key)) {
        omoMessagingError('invalid_request', 422);
    }
    // Keep requests under distinct author identities even if accounts are later merged.
    return substr(hash('sha256', $userId . ':' . $key), 0, 32);
}

function omoMessagingChannelIsAvailable(Holon $channel, int $rootId, int $organizationId): bool
{
    return (int)$channel->get('IDholon_org') === $rootId
        && (int)$channel->getId() !== $rootId
        && $channel->resolveOrganizationId() === $organizationId
        && in_array((int)$channel->get('IDtypeholon'), [1, 2], true)
        && (bool)$channel->get('active') && (bool)$channel->get('visible')
        && !($channel->get('archived_at') instanceof DateTimeInterface);
}

function omoMessagingChannelRights(?array $membership, bool $organizationAdmin): array
{
    return [
        'affiliated' => $membership !== null,
        'canAccess' => $membership !== null || $organizationAdmin,
        'canModerate' => $organizationAdmin || !empty($membership['is_admin']),
    ];
}

function omoMessagingChannelPayload(Holon $channel, array $rights, int $unread = 0): array
{
    return [
        'id' => (int)$channel->getId(),
        'name' => (string)$channel->get('name'),
        'type' => (int)$channel->get('IDtypeholon') === 2 ? 'circle' : 'role',
        'affiliated' => $rights['affiliated'],
        'canAccess' => $rights['canAccess'],
        'unread' => $unread,
    ];
}

function omoMessagingTopicPayload(ChatTopic $topic, int $userId, array $rights): array
{
    $active = (bool)$topic->get('active');
    return [
        'id' => (int)$topic->getId(),
        'title' => (string)$topic->get('title'),
        'active' => $active,
        'canPost' => $active && $rights['canAccess'],
        'canManage' => $rights['canModerate'] || (int)$topic->get('IDuser_created') === $userId,
    ];
}

function omoMessagingMessagePayload(ChatMessage $message, int $userId): array
{
    $date = $message->get('created_at');
    $client = $message->toClientArray($userId);
    return [
        'id' => (int)$message->getId(),
        'text' => (string)$message->get('content'),
        'author' => $client['authorName'],
        'own' => $client['isOwn'],
        'createdAt' => $date instanceof DateTimeInterface ? $date->format(DATE_ATOM) : null,
    ];
}

function omoMessagingDispatch(int $userId, array $input): never
{
    $action = $input['action'] ?? '';
    $actions = $_SERVER['REQUEST_METHOD'] === 'GET'
        ? ['bootstrap', 'channels', 'threads', 'messages']
        : ['create', 'update', 'send', 'read'];
    if (!in_array($action, $actions, true)) {
        omoMessagingError('invalid_request', 400);
    }
    $user = new User();
    if ($userId <= 0 || !$user->load($userId) || !(bool)$user->get('active')) {
        omoMessagingError('sign_in', 401);
    }

    // Each request carries its organization. Browser tabs and native devices may select different ones.
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_write_close();
    }
    try {
        if ($action === 'bootstrap') {
            $organizations = new ArrayOrganization();
            $organizations->loadAccessibleForUser($userId);
            $items = [];
            foreach ($organizations as $organization) {
                $id = (int)$organization->getId();
                if (!isset($items[$id]) && UserOrganization::hasActiveMembership($userId, $id)) {
                    $items[$id] = ['id' => $id, 'name' => (string)$organization->get('name')];
                }
            }
            omoMessagingRespond(['organizations' => array_values($items)]);
        }

        $organizationId = omoMessagingId($input, 'organizationId');
        $membership = new UserOrganization();
        $organization = new Organization();
        if ($organizationId <= 0 || !$membership->load([['IDorganization', $organizationId], ['IDuser', $userId], ['active', 1]])
            || !$organization->load($organizationId)) {
            omoMessagingError('organization_unavailable', 403);
        }
        $organizationAdmin = $membership->isOrganizationAdmin();
        $root = $organization->getEnabledStructuralRootHolon($userId);
        $rootId = $root ? (int)$root->getId() : 0;

        if ($action === 'channels') {
            $holons = new ArrayHolon();
            if ($rootId > 0) {
                $holons->loadVisibilityTargetsForOrganization($organizationId, [1, 2], $userId);
            }
            $channels = [];
            foreach ($holons as $holon) {
                if (omoMessagingChannelIsAvailable($holon, $rootId, $organizationId)) {
                    $channels[(int)$holon->getId()] = $holon;
                }
            }
            $affiliations = array_column(UserHolon::fetchEffectiveRowsForUserAndHolonIds($userId, array_keys($channels)), null, 'IDholon');
            $accessibleIds = $organizationAdmin ? array_keys($channels) : array_keys($affiliations);
            $unread = ChatTopic::unreadByChannel($organizationId, $accessibleIds, $userId);
            $items = [];
            foreach ($channels as $id => $channel) {
                $rights = omoMessagingChannelRights($affiliations[$id] ?? null, $organizationAdmin);
                $items[] = omoMessagingChannelPayload($channel, $rights, (int)($unread[$id] ?? 0));
            }
            omoMessagingRespond(['channels' => $items]);
        }

        $channelId = omoMessagingId($input, 'channelId');
        $channel = new Holon();
        if ($channelId <= 0 || $rootId <= 0 || !$channel->load($channelId)
            || !omoMessagingChannelIsAvailable($channel, $rootId, $organizationId)) {
            omoMessagingError('channel_unavailable', 403);
        }
        $affiliation = UserHolon::fetchEffectiveRowsForUserAndHolonIds($userId, [$channelId])[0] ?? null;
        $rights = omoMessagingChannelRights($affiliation, $organizationAdmin);
        if (!$rights['canAccess']) {
            omoMessagingError('channel_unavailable', 403);
        }

        if ($action === 'threads') {
            $threads = [];
            foreach (ChatTopic::listForChannel($organizationId, $channelId, $userId) as $row) {
                $threads[] = [
                    'id' => (int)$row['id'],
                    'title' => (string)$row['title'],
                    'active' => (bool)$row['active'],
                    'unread' => (int)$row['unread'],
                    'preview' => (string)($row['preview'] ?? ''),
                ];
            }
            omoMessagingRespond(['channel' => omoMessagingChannelPayload($channel, $rights), 'threads' => $threads]);
        }
        if ($action === 'create') {
            $title = omoMessagingText($input, 'title', 120, 'invalid_title');
            $topic = ChatTopic::createForChannel($channel, $userId, $title, omoMessagingRequestKey($input, $userId));
            omoMessagingRespond(['topic' => omoMessagingTopicPayload($topic, $userId, $rights)], 201);
        }

        $topic = new ChatTopic();
        $topicId = omoMessagingId($input, 'topicId');
        if ($topicId <= 0 || !$topic->load($topicId)
            || (int)$topic->get('IDorganization') !== $organizationId || (int)$topic->get('IDholon') !== $channelId) {
            omoMessagingError('thread_unavailable', 404);
        }
        $topicPayload = omoMessagingTopicPayload($topic, $userId, $rights);
        if ($action === 'update') {
            if (!$topicPayload['canManage']) {
                omoMessagingError('manage_forbidden', 403);
            }
            $title = array_key_exists('title', $input) ? omoMessagingText($input, 'title', 120, 'invalid_title') : null;
            $active = $input['active'] ?? null;
            if (($title === null && !is_bool($active)) || ($title !== null && $active !== null)) {
                omoMessagingError('invalid_request', 422);
            }
            if (!$topic->updateDetails($title, $active)) {
                omoMessagingError('save_failed', 500);
            }
            omoMessagingRespond(['topic' => omoMessagingTopicPayload($topic, $userId, $rights)]);
        }
        if ($action === 'send') {
            $text = omoMessagingText($input, 'text', 4000, 'invalid_message');
            $message = $topic->postFrom($userId, $text, omoMessagingRequestKey($input, $userId));
            omoMessagingRespond(['message' => omoMessagingMessagePayload($message, $userId)], 201);
        }
        if ($action === 'read') {
            $messageId = omoMessagingId($input, 'messageId');
            if ($messageId <= 0 || !ChatTopicRead::mark($topic, $userId, $messageId)) {
                omoMessagingError('invalid_request', 422);
            }
            omoMessagingRespond(['ok' => true]);
        }
        $thread = $topic->getThread();
        if (!$thread) {
            omoMessagingError('thread_unavailable', 404);
        }
        $after = omoMessagingId($input, 'after');
        $before = omoMessagingId($input, 'before');
        $limit = 50;
        $messages = $thread->getMessages($limit + 1, $after, $before);
        $hasMore = count($messages) > $limit;
        $messages = $after > 0 ? array_slice($messages, 0, $limit) : array_slice($messages, -$limit);
        omoMessagingRespond([
            'topic' => $topicPayload,
            'channel' => omoMessagingChannelPayload($channel, $rights),
            'messages' => array_map(static fn (ChatMessage $message) => omoMessagingMessagePayload($message, $userId), $messages),
            'hasMore' => $hasMore,
        ]);
    } catch (DomainException $error) {
        omoMessagingError($error->getMessage(), 409);
    } catch (Throwable $error) {
        error_log('OMO messaging request failed (' . $action . '): ' . get_class($error));
        omoMessagingError('save_failed', 500);
    }
}

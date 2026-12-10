<?php
namespace dbObject;

class ChatTopic extends DbObject
{
    public static function tableName()
    {
        return 'chat_topic';
    }

    public static function rules()
    {
        return [
            [['IDorganization', 'IDholon', 'title', 'client_key'], 'required'],
            [['IDorganization', 'IDholon', 'IDuser_created'], 'fk'],
            [['id'], 'integer'],
            [['title', 'client_key'], 'string'],
            [['active'], 'boolean'],
            [['created_at', 'updated_at'], 'datetime'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDorganization' => 'Organisation',
            'IDholon' => 'Canal',
            'IDuser_created' => 'Créateur',
            'title' => 'Titre',
            'active' => 'Ouvert',
            'client_key' => 'Clé de requête',
            'created_at' => 'Création',
            'updated_at' => 'Mise à jour',
        ];
    }

    public static function attributeLength()
    {
        return ['title' => 120, 'client_key' => 32];
    }

    public static function handleUserDeparture($organizationId, $userId, $ghostUserId): bool
    {
        return self::execute(
            'UPDATE chat_topic SET IDuser_created = :ghost_id, updated_at = updated_at
             WHERE IDorganization = :organization_id AND IDuser_created = :user_id',
            ['ghost_id' => (int)$ghostUserId, 'organization_id' => (int)$organizationId, 'user_id' => (int)$userId]
        ) && ChatTopicRead::removeForOrganization((int)$organizationId, (int)$userId);
    }

    public function getThread(): ?ChatThread
    {
        $topicId = (int)$this->getId();
        $thread = ChatThread::findBySubject((int)$this->get('IDorganization'), ChatThread::SUBJECT_HOLON_TOPIC, $topicId);
        return $thread && (int)$thread->get('IDchat_topic') === $topicId ? $thread : null;
    }

    public function updateDetails(?string $title, ?bool $active): bool
    {
        $id = (int)$this->getId();
        if ($title !== null) {
            $saved = self::execute('UPDATE chat_topic SET title = :title WHERE id = :id', ['title' => $title, 'id' => $id]);
        } else {
            $saved = self::execute('UPDATE chat_topic SET active = :active WHERE id = :id', ['active' => (int)$active, 'id' => $id]);
        }
        return $saved && $this->load($id, true);
    }

    public static function createForChannel(Holon $channel, int $userId, string $title, string $key): self
    {
        $channelId = (int)$channel->getId();
        $organizationId = $channel->resolveOrganizationId();
        $pdo = self::getPdo();
        $pdo->beginTransaction();
        try {
            // Serialize creation in this channel so resending the same request returns its original topic.
            $row = self::fetchRow(
                'SELECT id FROM holon WHERE id = :id AND active = 1 AND archived_at IS NULL FOR UPDATE',
                ['id' => $channelId]
            );
            if (!$row) {
                throw new \DomainException('channel_unavailable');
            }

            $topic = new self();
            if (!$topic->load([['IDholon', $channelId], ['IDuser_created', $userId], ['client_key', $key]])) {
                $topic->set('IDorganization', $organizationId);
                $topic->set('IDholon', $channelId);
                $topic->set('IDuser_created', $userId);
                $topic->set('title', $title);
                $topic->set('active', 1);
                $topic->set('client_key', $key);
                if (empty($topic->save()['status'])
                    || !ChatThread::getOrCreateForSubject($organizationId, ChatThread::SUBJECT_HOLON_TOPIC, (int)$topic->getId(), $userId)) {
                    throw new \RuntimeException('Unable to create topic and thread.');
                }
            }
            $pdo->commit();
            return $topic;
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }

    public function postFrom(int $userId, string $content, string $key): ChatMessage
    {
        $pdo = self::getPdo();
        $pdo->beginTransaction();
        try {
            // Serialize sends with archive/restore and keep message IDs in delivery order within a thread.
            $row = self::fetchRow('SELECT active FROM chat_topic WHERE id = :id FOR UPDATE', ['id' => (int)$this->getId()]);
            $thread = $row ? $this->getThread() : null;
            if (!$thread) {
                throw new \DomainException('thread_unavailable');
            }

            $message = ChatMessage::findByClientKey((int)$thread->getId(), $userId, $key);
            if (!$message) {
                if (!(bool)$row['active']) {
                    throw new \DomainException('thread_archived');
                }
                $message = ChatMessage::createUserMessage($thread, $userId, $content, clientKey: $key);
                if (!$message) {
                    throw new \RuntimeException('Unable to save chat message.');
                }
            }
            $pdo->commit();
            return $message;
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }

    public static function listForChannel(int $organizationId, int $channelId, int $userId): array
    {
        $rows = self::fetchAll(
            'SELECT topic.id, topic.title, topic.active,
                LEFT(last_message.content, 180) AS preview,
                GREATEST(topic.updated_at, COALESCE(last_message.created_at, topic.updated_at)) AS activity_at,
                (SELECT COUNT(*) FROM chat_message unread
                    WHERE unread.IDchat_thread = thread.id AND unread.IDorganization = topic.IDorganization
                      AND unread.id > COALESCE(read_state.IDchat_message, 0)
                      AND COALESCE(unread.IDuser, 0) <> :author_id) AS unread
             FROM chat_topic topic
             INNER JOIN chat_thread thread ON thread.IDchat_topic = topic.id AND thread.IDorganization = topic.IDorganization
             LEFT JOIN chat_topic_read read_state ON read_state.IDchat_topic = topic.id AND read_state.IDuser = :reader_id
             LEFT JOIN chat_message last_message ON last_message.id = (
                 SELECT MAX(message.id) FROM chat_message message
                 WHERE message.IDchat_thread = thread.id AND message.IDorganization = topic.IDorganization
             )
             WHERE topic.IDorganization = :organization_id AND topic.IDholon = :channel_id
             ORDER BY topic.active DESC, activity_at DESC, topic.id DESC',
            ['organization_id' => $organizationId, 'channel_id' => $channelId, 'reader_id' => $userId, 'author_id' => $userId]
        );
        if ($rows === false) {
            throw new \RuntimeException('Unable to list chat topics.');
        }
        return $rows;
    }

    public static function unreadByChannel(int $organizationId, array $channelIds, int $userId): array
    {
        if ($channelIds === []) {
            return [];
        }
        $parameters = ['organization_id' => $organizationId, 'reader_id' => $userId, 'author_id' => $userId];
        $placeholders = [];
        foreach (array_values($channelIds) as $index => $channelId) {
            $key = 'channel_' . $index;
            $placeholders[] = ':' . $key;
            $parameters[$key] = (int)$channelId;
        }
        $rows = self::fetchAll(
            'SELECT topic.IDholon, COUNT(message.id) AS unread
             FROM chat_topic topic
             INNER JOIN chat_thread thread ON thread.IDchat_topic = topic.id AND thread.IDorganization = topic.IDorganization
             LEFT JOIN chat_topic_read read_state ON read_state.IDchat_topic = topic.id AND read_state.IDuser = :reader_id
             INNER JOIN chat_message message ON message.IDchat_thread = thread.id AND message.IDorganization = topic.IDorganization
                 AND message.id > COALESCE(read_state.IDchat_message, 0)
                 AND COALESCE(message.IDuser, 0) <> :author_id
             WHERE topic.IDorganization = :organization_id AND topic.active = 1
               AND topic.IDholon IN (' . implode(', ', $placeholders) . ')
             GROUP BY topic.IDholon',
            $parameters
        );
        if ($rows === false) {
            throw new \RuntimeException('Unable to count unread chat messages.');
        }
        return array_column($rows, 'unread', 'IDholon');
    }
}

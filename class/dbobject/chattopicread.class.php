<?php
namespace dbObject;

class ChatTopicRead extends DbObject
{
    public static function tableName()
    {
        return 'chat_topic_read';
    }

    public static function rules()
    {
        return [
            [['IDchat_topic', 'IDuser', 'IDchat_message'], 'required'],
            [['IDchat_topic', 'IDuser', 'IDchat_message'], 'fk'],
            [['id'], 'integer'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDchat_topic' => 'Sujet de discussion',
            'IDuser' => 'Lecteur',
            'IDchat_message' => 'Dernier message lu',
        ];
    }

    public static function removeForOrganization(int $organizationId, int $userId): bool
    {
        return self::execute(
            'DELETE read_state FROM chat_topic_read read_state
             INNER JOIN chat_topic topic ON topic.id = read_state.IDchat_topic
             WHERE topic.IDorganization = :organization_id AND read_state.IDuser = :user_id',
            ['organization_id' => $organizationId, 'user_id' => $userId]
        );
    }

    public static function mark(ChatTopic $topic, int $userId, int $messageId): bool
    {
        $message = new ChatMessage();
        $thread = $topic->getThread();
        if (!$thread || !$message->load($messageId)
            || (int)$message->get('IDchat_thread') !== (int)$thread->getId()
            || (int)$message->get('IDorganization') !== (int)$topic->get('IDorganization')) {
            return false;
        }

        return self::execute(
            'INSERT INTO chat_topic_read (IDchat_topic, IDuser, IDchat_message)
             VALUES (:topic_id, :user_id, :message_id)
             ON DUPLICATE KEY UPDATE IDchat_message = GREATEST(IDchat_message, VALUES(IDchat_message))',
            ['topic_id' => (int)$topic->getId(), 'user_id' => $userId, 'message_id' => $messageId]
        );
    }
}

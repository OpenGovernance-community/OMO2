<?php
namespace dbObject;

class ChatMessage extends DbObject
{
    protected static function uiMessageSourceLang(): array
    {
        return parent::uiMessageSourceLang() + [
            'copy.decision' => ['text' => 'Décision', 'context' => 'Interface text in class/dbobject/chatmessage.class.php'],
        ];
    }

    const TYPE_USER = 'user';
    const TYPE_SYSTEM = 'system';

    public static function tableName()
    {
        return 'chat_message';
    }

    public static function rules()
    {
        return [
            [['IDchat_thread', 'IDorganization', 'message_type', 'content'], 'required'],
            [['id'], 'integer'],
            [['IDchat_thread', 'IDorganization', 'IDuser', 'IDdecision_participant', 'IDdocument_share_link'], 'fk'],
            [['message_type', 'author_name', 'client_key'], 'string'],
            [['content'], 'text'],
            [['parameters', 'reactions'], 'parameters'],
            [['created_at', 'updated_at'], 'datetime'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDchat_thread' => 'Discussion',
            'IDorganization' => 'Organisation',
            'IDuser' => 'Auteur',
            'IDdecision_participant' => 'Participant au scrutin',
            'IDdocument_share_link' => 'Lien de participation au PV',
            'message_type' => 'Type',
            'content' => 'Message',
            'author_name' => 'Nom de l’auteur',
            'client_key' => 'Clé de requête',
            'parameters' => 'Paramètres',
            'reactions' => 'Réactions',
            'created_at' => 'Création',
            'updated_at' => 'Mise à jour',
        ];
    }

    public static function attributeDescriptions()
    {
        return [
            'author_name' => 'Copie du nom affiché au moment de l’envoi.',
            'parameters' => 'Métadonnées du message système ou de son objet source.',
        ];
    }

    public static function attributeLength()
    {
        return [
            'message_type' => 20,
            'author_name' => 190,
            'client_key' => 32,
        ];
    }

    public static function getOrder()
    {
        return 'id ASC';
    }

    public static function handleUserDeparture($organizationId, $userId, $ghostUserId)
    {
        return self::execute(
            'UPDATE chat_message SET IDuser = :ghost_user_id WHERE IDorganization = :organization_id AND IDuser = :user_id',
            array('ghost_user_id' => (int)$ghostUserId, 'organization_id' => (int)$organizationId, 'user_id' => (int)$userId)
        );
    }

    public static function normalizeMessageType($messageType)
    {
        return (string)$messageType === self::TYPE_SYSTEM ? self::TYPE_SYSTEM : self::TYPE_USER;
    }

    /** Called with the message row locked by ChatMessageReaction's transaction. */
    public static function saveReactionCounts(int $messageId, array $counts): bool
    {
        return self::execute('UPDATE chat_message SET reactions = :counts WHERE id = :id',
            ['id' => $messageId, 'counts' => json_encode($counts, JSON_THROW_ON_ERROR)]);
    }

    public static function findByThreadId($threadId, $limit = 200, $afterMessageId = 0, $beforeMessageId = 0)
    {
        $threadId = (int)$threadId;
        $limit = max(1, min(500, (int)$limit));
        $afterMessageId = max(0, (int)$afterMessageId);
        if ($threadId <= 0) {
            return [];
        }

        $query = 'SELECT * FROM `chat_message` WHERE `IDchat_thread` = :thread_id';
        $parameters = ['thread_id' => $threadId];
        if ($afterMessageId > 0) {
            $query .= ' AND `id` > :cursor';
            $parameters['cursor'] = $afterMessageId;
        } elseif ((int)$beforeMessageId > 0) {
            $query .= ' AND `id` < :cursor';
            $parameters['cursor'] = (int)$beforeMessageId;
        }
        $query .= ' ORDER BY `id` ' . ($afterMessageId > 0 ? 'ASC' : 'DESC') . ' LIMIT ' . $limit;
        $rows = self::fetchAll($query, $parameters);
        if (!is_array($rows)) {
            return [];
        }
        if ($afterMessageId === 0) {
            $rows = array_reverse($rows);
        }

        $messages = [];
        foreach ($rows as $row) {
            if (!isset($row['id'])) {
                continue;
            }
            $message = new self();
            $message->loadFromArray($row);
            $message->setId((int)$row['id']);
            $messages[] = $message;
        }
        return $messages;
    }

    public static function getParticipantUserIdsForThread($threadId)
    {
        $rows = self::fetchAll(
            'SELECT DISTINCT `IDuser` FROM `chat_message`
             WHERE `IDchat_thread` = :thread_id
               AND `message_type` = :message_type
               AND `IDuser` IS NOT NULL
               AND `IDuser` > 0',
            [
                'thread_id' => (int)$threadId,
                'message_type' => self::TYPE_USER,
            ]
        );
        return array_values(array_unique(array_filter(array_map(static function ($row) {
            return is_array($row) ? (int)($row['IDuser'] ?? 0) : 0;
        }, is_array($rows) ? $rows : []), static function ($userId) {
            return $userId > 0;
        })));
    }

    public static function findByClientKey(int $threadId, int $userId, string $key): ?self
    {
        $message = new self();
        return $message->load([['IDchat_thread', $threadId], ['IDuser', $userId], ['client_key', $key]]) ? $message : null;
    }

    public static function createUserMessage(ChatThread $thread, $userId, $content, $isAnonymous = false, $anonymousByAuthor = false, $participantId = 0, $documentShareLinkId = 0, ?string $clientKey = null)
    {
        $message = new self();
        $message->set('IDchat_thread', (int)$thread->getId());
        $message->set('IDorganization', (int)$thread->get('IDorganization'));
        $message->set('IDuser', (int)$userId > 0 ? (int)$userId : null);
        $message->set('IDdecision_participant', (int)$participantId > 0 ? (int)$participantId : null);
        $message->set('IDdocument_share_link', (int)$documentShareLinkId > 0 ? (int)$documentShareLinkId : null);
        $message->set('message_type', self::TYPE_USER);
        $message->set('content', trim((string)$content));
        if ($clientKey !== null) {
            $message->set('client_key', $clientKey);
        }
        $message->set('parameters', [
            'is_anonymous' => !empty($isAnonymous) ? 1 : 0,
            'anonymous_by_author' => !empty($anonymousByAuthor) ? 1 : 0,
        ]);
        return $message->saveAndReload() ? $message : null;
    }

    public static function createSystemMessage(ChatThread $thread, $content, $userId = 0, array $parameters = [], $participantId = 0)
    {
        $message = new self();
        $message->set('IDchat_thread', (int)$thread->getId());
        $message->set('IDorganization', (int)$thread->get('IDorganization'));
        $message->set('IDuser', (int)$userId > 0 ? (int)$userId : null);
        $message->set('IDdecision_participant', (int)$participantId > 0 ? (int)$participantId : null);
        $message->set('message_type', self::TYPE_SYSTEM);
        $message->set('content', trim((string)$content));
        $message->set('parameters', $parameters);
        return $message->saveAndReload() ? $message : null;
    }

    protected function saveAndReload()
    {
        $saveResult = $this->save();
        if (!is_array($saveResult) || empty($saveResult['status'])) {
            return false;
        }

        return $this->load((int)$this->getId(), true);
    }

    public function save()
    {
        $threadId = (int)$this->get('IDchat_thread');
        $organizationId = (int)$this->get('IDorganization');
        $messageType = self::normalizeMessageType($this->get('message_type'));
        $content = trim((string)$this->get('content'));
        $userId = (int)$this->get('IDuser');
        $participantId = (int)$this->get('IDdecision_participant');
        $documentShareLinkId = (int)$this->get('IDdocument_share_link');

        $thread = new ChatThread();
        if ($threadId <= 0 || !$thread->load($threadId) || (int)$thread->get('IDorganization') !== $organizationId) {
            return [
                'status' => false,
                'text' => 'The chat message organization does not match its thread.',
            ];
        }
        if ($content === '' || mb_strlen($content, 'UTF-8') > 4000) {
            return [
                'status' => false,
                'text' => 'A chat message must contain between 1 and 4000 characters.',
            ];
        }
        if ($messageType === self::TYPE_USER && $userId <= 0 && $participantId <= 0 && $documentShareLinkId <= 0) {
            return [
                'status' => false,
                'text' => 'A user chat message needs an account, a decision participant, or a PV participation link.',
            ];
        }

        $this->set('message_type', $messageType);
        $this->set('content', $content);
        if ($userId > 0) {
            $user = new User();
            if (!$user->load($userId)) {
                return [
                    'status' => false,
                    'text' => 'The chat message author could not be found.',
                ];
            }
            if (trim((string)$this->get('author_name')) === '') {
                $this->set('author_name', trim((string)$user->getScopedDisplayName($organizationId)));
            }
        } else {
            $this->set('IDuser', null);
        }
        if ($participantId > 0) {
            $participant = new DecisionParticipant();
            $participantDecision = null;
            if (
                !$participant->load($participantId)
                || !(($participantDecision = $participant->getDecisionProcess()) instanceof DecisionProcess)
                || (int)$participantDecision->get('IDorganization') !== $organizationId
            ) {
                return [
                    'status' => false,
                    'text' => 'The chat message participant does not match its organization.',
                ];
            }
            if (trim((string)$this->get('author_name')) === '') {
                $authorName = trim((string)$participant->get('display_name'));
                if ($authorName === '') {
                    $authorName = trim((string)$participant->get('email'));
                    $atPosition = strrpos($authorName, '@');
                    if ($atPosition !== false) {
                        $authorName = substr($authorName, 0, $atPosition);
                    }
                }
                $this->set('author_name', $authorName);
            }
        } else {
            $this->set('IDdecision_participant', null);
        }
        if ($documentShareLinkId > 0) {
            $shareLink = new DocumentShareLink();
            if (
                !$shareLink->load($documentShareLinkId)
                || (int)$shareLink->get('IDorganization') !== $organizationId
            ) {
                return [
                    'status' => false,
                    'text' => 'The PV participation link does not match the message organization.',
                ];
            }
            if (trim((string)$this->get('author_name')) === '') {
                $authorName = '';
                $recipientUserId = $shareLink->getRecipientUserId();
                if ($recipientUserId > 0) {
                    $recipient = new User();
                    if ($recipient->load($recipientUserId)) {
                        $authorName = trim((string)$recipient->getScopedDisplayName($organizationId));
                    }
                }
                if ($authorName === '') {
                    $authorName = trim((string)$shareLink->getRecipientEmail());
                }
                $this->set('author_name', $authorName);
            }
        } else {
            $this->set('IDdocument_share_link', null);
        }

        // Totals are maintained only while holding the reaction transaction's row lock.
        // Saving a previously loaded message must not overwrite more recent reactions.
        unset($this->_fields['reactions']);
        return parent::save();
    }

    protected function getParametersArray()
    {
        $parameters = $this->get('parameters');
        if (is_array($parameters)) {
            return $parameters;
        }

        $decoded = json_decode((string)$parameters, true);
        return is_array($decoded) ? $decoded : [];
    }

    public function isAnonymous()
    {
        return !empty($this->getParametersArray()['is_anonymous']) || $this->hasPreservedAnonymity();
    }

    public function hasPreservedAnonymity(): bool
    {
        return !empty($this->getParametersArray()['anonymity_preserved']);
    }

    public static function preserveDecisionDiscussionAnonymityForGroup(int $groupId): bool
    {
        return self::execute(
            'UPDATE chat_message message
             INNER JOIN chat_thread thread ON thread.id = message.IDchat_thread
             INNER JOIN decision_proposal proposal ON proposal.id = thread.subject_id
             SET message.parameters = JSON_SET(
                 CASE WHEN JSON_VALID(message.parameters) AND JSON_TYPE(message.parameters) = \'OBJECT\'
                      THEN message.parameters ELSE JSON_OBJECT() END,
                 \'$.anonymity_preserved\', 1)
             WHERE proposal.IDdecision_group = :group_id
               AND thread.subject_type = :subject_type',
            ['group_id' => $groupId, 'subject_type' => ChatThread::SUBJECT_DECISION_PROPOSAL]
        );
    }

    public function isAnonymousByAuthor()
    {
        return !empty($this->getParametersArray()['anonymous_by_author']);
    }

    public static function normalizeProposalUpdateValue($value)
    {
        $value = preg_replace('/&#(?:0*13|x0*d);/i', "\r", (string)$value);
        $value = html_entity_decode((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return str_replace(["\r\n", "\r"], "\n", $value);
    }

    public function getProposalUpdateChanges()
    {
        if (self::normalizeMessageType($this->get('message_type')) !== self::TYPE_SYSTEM) {
            return [];
        }

        $parameters = $this->getParametersArray();
        if ((string)($parameters['action'] ?? '') !== 'decision_proposal_updated') {
            return [];
        }

        $beforeValues = is_array($parameters['old'] ?? null) ? $parameters['old'] : [];
        $afterValues = is_array($parameters['new'] ?? null) ? $parameters['new'] : [];
        $fieldLabels = [
            'title' => 'Titre',
            'description' => 'Description',
            'info_url' => 'Lien d’information',
        ];
        $changes = [];
        foreach ($fieldLabels as $field => $label) {
            $before = trim(self::normalizeProposalUpdateValue($beforeValues[$field] ?? ''));
            $after = trim(self::normalizeProposalUpdateValue($afterValues[$field] ?? ''));
            if ($before === $after) {
                continue;
            }

            $changes[] = [
                'field' => $field,
                'label' => $label,
                'before' => $before,
                'after' => $after,
                'status' => $before === '' ? 'added' : ($after === '' ? 'removed' : 'changed'),
            ];
        }

        return $changes;
    }

    public function getPvPointUpdateChanges()
    {
        if (self::normalizeMessageType($this->get('message_type')) !== self::TYPE_SYSTEM) {
            return [];
        }

        $parameters = $this->getParametersArray();
        if ((string)($parameters['action'] ?? '') !== 'pv_point_saved') {
            return [];
        }

        $beforeValues = is_array($parameters['old'] ?? null) ? $parameters['old'] : [];
        $afterValues = is_array($parameters['new'] ?? null) ? $parameters['new'] : [];
        $organizationId = (int)$this->get('IDorganization');
        $pointTypeLabels = [
            'information' => 'Information',
            'consultation' => 'Consultation',
            'decision' => self::uiMessage('copy.decision'),
        ];
        $userLabel = static function ($userId) use ($organizationId): string {
            $userId = (int)$userId;
            if ($userId <= 0) {
                return '';
            }
            $user = new User();
            if ($user->load($userId)) {
                $label = trim((string)$user->getScopedDisplayName($organizationId));
                if ($label !== '') {
                    return $label;
                }
            }
            return 'Utilisateur #' . $userId;
        };
        $holonLabel = static function ($holonId): string {
            $holonId = (int)$holonId;
            if ($holonId <= 0) {
                return '';
            }
            $holon = new Holon();
            if ($holon->load($holonId)) {
                $label = trim((string)$holon->getLabel());
                if ($label !== '') {
                    return $label;
                }
            }
            return 'Espace #' . $holonId;
        };
        $authorLabel = static function (array $values) use ($userLabel): string {
            $user = $userLabel($values['author_user_id'] ?? 0);
            if ($user !== '') {
                return $user;
            }
            return trim((string)($values['author_email'] ?? ''));
        };
        $fields = [
            'title' => [
                'label' => 'Titre',
                'value' => static function (array $values): string {
                    return trim(self::normalizeProposalUpdateValue($values['title'] ?? ''));
                },
            ],
            'point_type' => [
                'label' => 'Type de point',
                'value' => static function (array $values) use ($pointTypeLabels): string {
                    $value = trim((string)($values['point_type'] ?? ''));
                    return (string)($pointTypeLabels[$value] ?? $value);
                },
            ],
            'content' => [
                'label' => 'Contenu',
                'value' => static function (array $values): string {
                    return self::normalizeProposalUpdateValue($values['content'] ?? '');
                },
            ],
            'author' => [
                'label' => 'Porte par',
                'value' => $authorLabel,
            ],
            'concerned_holon_id' => [
                'label' => \dbObject\Organization::formatLexiconText('Holon concerné'),
                'value' => static function (array $values) use ($holonLabel): string {
                    return $holonLabel($values['concerned_holon_id'] ?? 0);
                },
            ],
        ];
        $changes = [];
        foreach ($fields as $field => $definition) {
            $before = (string)$definition['value']($beforeValues);
            $after = (string)$definition['value']($afterValues);
            if ($before === $after) {
                continue;
            }
            $changes[] = [
                'field' => $field,
                'label' => (string)$definition['label'],
                'before' => $before,
                'after' => $after,
                'status' => $before === '' ? 'added' : ($after === '' ? 'removed' : 'changed'),
            ];
        }

        return $changes;
    }

    public function toClientArray($viewerUserId, $viewerParticipantId = 0, $viewerDocumentShareLinkId = 0)
    {
        $organizationId = (int)$this->get('IDorganization');
        $authorUserId = (int)$this->get('IDuser');
        $authorParticipantId = (int)$this->get('IDdecision_participant');
        $authorDocumentShareLinkId = (int)$this->get('IDdocument_share_link');
        $authorName = trim((string)$this->get('author_name'));
        $photoUrl = '';
        $initials = '';

        if ($authorUserId > 0) {
            $user = new User();
            if ($user->load($authorUserId)) {
                $currentName = trim((string)$user->getScopedDisplayName($organizationId));
                if ($currentName !== '') {
                    $authorName = $currentName;
                }
                $photoUrl = trim((string)$user->getScopedProfilePhotoUrl($organizationId));
                $initials = trim((string)$user->getScopedInitials($organizationId));
            }
        }
        if ($initials === '' && $authorName !== '') {
            $initials = User::buildInitials($authorName);
        }

        $createdAtValue = $this->get('created_at');
        $createdAt = $createdAtValue instanceof \DateTimeInterface
            ? $createdAtValue->format('Y-m-d H:i:s')
            : trim((string)$createdAtValue);
        $createdAtLabel = $createdAt;
        if ($createdAt !== '') {
            try {
                $createdAtLabel = (new \DateTimeImmutable($createdAt))->format('d.m.Y H:i');
            } catch (\Throwable $exception) {
                $createdAtLabel = $createdAt;
            }
        }

        return [
            'id' => (int)$this->getId(),
            'type' => self::normalizeMessageType($this->get('message_type')),
            'content' => (string)$this->get('content'),
            'authorUserId' => $authorUserId,
            'authorParticipantId' => $authorParticipantId,
            'authorDocumentShareLinkId' => $authorDocumentShareLinkId,
            'authorName' => $authorName,
            'photoUrl' => $photoUrl,
            'initials' => $initials,
            'isOwn' => ($authorUserId > 0 && $authorUserId === (int)$viewerUserId)
                || ($authorParticipantId > 0 && $authorParticipantId === (int)$viewerParticipantId)
                || ($authorDocumentShareLinkId > 0 && $authorDocumentShareLinkId === (int)$viewerDocumentShareLinkId),
            'createdAt' => $createdAt,
            'createdAtLabel' => $createdAtLabel,
            'changes' => array_merge($this->getProposalUpdateChanges(), $this->getPvPointUpdateChanges()),
        ];
    }
}

?>

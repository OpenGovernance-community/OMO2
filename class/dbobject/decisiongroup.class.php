<?php
namespace dbObject;

class DecisionGroup extends DbObject
{
    public static function tableName()
    {
        return 'decision_group';
    }

    public static function rules()
    {
        return [
            [['IDdecision_process', 'decision_type', 'evaluation_method', 'title'], 'required'],
            [['id', 'position'], 'integer'],
            [['IDdecision_process'], 'fk'],
            [['decision_type', 'evaluation_method', 'title', 'short_title'], 'string'],
            [['description'], 'text'],
            [['parameters'], 'parameters'],
            [['active'], 'boolean'],
            [['created_at', 'updated_at'], 'datetime'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDdecision_process' => 'Prise de décision',
            'decision_type' => 'Type',
            'evaluation_method' => 'Méthode',
            'title' => 'Titre',
            'short_title' => 'Nom court du bloc',
            'description' => 'Description',
            'parameters' => 'Paramètres',
            'position' => 'Ordre',
            'active' => 'Actif',
            'created_at' => 'Création',
            'updated_at' => 'Mise à jour',
        ];
    }

    public static function attributeDescriptions()
    {
        return [
            'decision_type' => 'Nature du groupe: décision engageante ou consultation.',
            'evaluation_method' => 'Méthode de participation utilisée par ce groupe.',
            'short_title' => 'Nom court affiché dans les onglets et la table des matières, indépendant de la question.',
            'parameters' => 'Configuration propre à ce groupe et à sa méthode.',
        ];
    }

    public static function attributeLength()
    {
        return [
            'decision_type' => 20,
            'evaluation_method' => 40,
            'title' => 190,
            'short_title' => 190,
        ];
    }

    public static function getOrder()
    {
        return 'position ASC, id ASC';
    }

    public static function findPrimaryByDecisionProcessId($decisionProcessId)
    {
        $row = self::fetchRow(
            'SELECT * FROM `decision_group`
             WHERE `IDdecision_process` = :decision_process_id
             ORDER BY `position` ASC, `id` ASC
             LIMIT 1',
            [
                'decision_process_id' => (int)$decisionProcessId,
            ]
        );

        if (!is_array($row) || !isset($row['id'])) {
            return null;
        }

        $item = new self();
        $item->loadFromArray($row);
        $item->setId((int)$row['id']);
        return $item;
    }

    public function save()
    {
        $this->set('decision_type', DecisionProcess::normalizeDecisionType($this->get('decision_type')));
        $this->set('evaluation_method', DecisionProcess::normalizeEvaluationMethod($this->get('evaluation_method')));

        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            if ((int)$this->getId() > 0) {
                $previous = self::fetchRow('SELECT evaluation_method, parameters FROM decision_group WHERE id = :id FOR UPDATE',
                    ['id' => (int)$this->getId()]);
                if (!is_array($previous)) throw new \RuntimeException('decision_group_load_failed');
                $previousConfig = self::methodParameters($previous['parameters'] ?? [], $previous['evaluation_method'] ?? '');
                $nextConfig = self::methodParameters($this->get('parameters'), $this->get('evaluation_method'));
                $wasAnonymous = !array_key_exists('is_anonymous', $previousConfig) || !empty($previousConfig['is_anonymous']);
                $willBeNamed = array_key_exists('is_anonymous', $nextConfig) && empty($nextConfig['is_anonymous']);
                if ($wasAnonymous && $willBeNamed) {
                    if (!DecisionProposal::preserveAnonymousAuthorsForGroup((int)$this->getId())
                        || !ChatMessage::preserveDecisionDiscussionAnonymityForGroup((int)$this->getId())) {
                        throw new \RuntimeException('contribution_anonymity_preservation_failed');
                    }
                }
            }
            $result = parent::save();
            if (empty($result['status'])) {
                if ($ownsTransaction) $pdo->rollBack();
                return $result;
            }
            if ($ownsTransaction) $pdo->commit();
            return $result;
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            error_log('decision_group_save_failed: ' . $exception->getMessage());
            return ['status' => false];
        }
    }

    private static function methodParameters($parameters, $method): array
    {
        if (!is_array($parameters)) $parameters = json_decode((string)$parameters, true);
        $parameters = is_array($parameters) ? $parameters : [];
        $config = $parameters[$method] ?? $parameters;
        return is_array($config) ? $config : [];
    }

    public static function getGroupsMissingProposals(int $processId, bool $canCollect): array
    {
        $groups = self::fetchAll(
            'SELECT g.evaluation_method, g.parameters, g.title, g.short_title, g.position
             FROM decision_group g
             WHERE g.IDdecision_process = :process AND g.active = 1
               AND g.evaluation_method <> :consultation
               AND NOT EXISTS (SELECT 1 FROM decision_proposal p
                    WHERE p.IDdecision_group = g.id AND p.active = 1)
             ORDER BY g.position, g.id',
            ['process' => $processId, 'consultation' => DecisionProcess::METHOD_CONSULTATION_ONLY]
        );
        if ($groups === false) throw new \RuntimeException('decision_proposal_count_failed');
        $missing = [];
        foreach ($groups as $group) {
            $config = self::methodParameters($group['parameters'], $group['evaluation_method']);
            if ($canCollect && !empty($config['allow_consultation_proposals'])) continue;
            $missing[] = [
                'position' => (int)$group['position'],
                'title' => trim((string)$group['short_title']) ?: trim((string)$group['title']),
            ];
        }
        return $missing;
    }

    public function getDecisionProcess()
    {
        $decision = new \dbObject\DecisionProcess();
        return $decision->load((int)$this->get('IDdecision_process')) ? $decision : null;
    }

    public function areProposalDatesEnabled(): bool
    {
        $parameters = $this->get('parameters');
        if (!is_array($parameters)) $parameters = json_decode((string)$parameters, true) ?: [];
        $config = $parameters[$this->get('evaluation_method')] ?? $parameters;
        $content = $config['proposal_content'] ?? [];
        if (is_string($content)) $content = json_decode($content, true) ?: [];
        return is_array($content) && !empty($content['date']);
    }

    public function getMethodDefinition()
    {
        $catalog = DecisionProcess::getEvaluationMethodCatalog();
        $method = DecisionProcess::normalizeEvaluationMethod($this->get('evaluation_method'));
        return isset($catalog[$method]) ? $catalog[$method] : $catalog[DecisionProcess::METHOD_SIMPLE_VOTE];
    }

    public function getProposals($activeOnly = false)
    {
        $items = new \dbObject\ArrayDecisionProposal();
        $params = [
            'where' => [
                ['field' => 'IDdecision_group', 'value' => (int)$this->getId()],
            ],
            'orderBy' => [
                ['field' => 'position', 'dir' => 'ASC'],
                ['field' => 'id', 'dir' => 'ASC'],
            ],
        ];

        if ($activeOnly) {
            $params['where'][] = ['field' => 'active', 'value' => 1];
        }

        $items->load($params);
        return $items;
    }

    public function getResponses($status = '')
    {
        $items = new \dbObject\ArrayDecisionResponse();
        $params = [
            'where' => [
                ['field' => 'IDdecision_group', 'value' => (int)$this->getId()],
            ],
            'orderBy' => [
                ['field' => 'updated_at', 'dir' => 'DESC'],
                ['field' => 'id', 'dir' => 'DESC'],
            ],
        ];

        $status = trim((string)$status);
        if ($status !== '') {
            $params['where'][] = ['field' => 'status', 'value' => DecisionResponse::normalizeStatus($status)];
        }

        $items->load($params);
        return $items;
    }

    public function getResult()
    {
        return \dbObject\DecisionResult::findByDecisionGroupId((int)$this->getId());
    }
}

?>

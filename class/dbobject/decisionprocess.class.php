<?php
namespace dbObject;

class DecisionProcess extends DbObject
{
    private static bool $readOnlyEvaluationPreview = false;

    public static function beginReadOnlyEvaluationPreview(): void
    {
        $pdo = self::getPdo();
        if (!$pdo || $pdo->inTransaction()) throw new \RuntimeException('evaluation_preview_connection_unavailable');
        // Session-level protection also survives an accidental commit in a rendering helper.
        $pdo->exec('SET SESSION TRANSACTION READ ONLY');
        $pdo->beginTransaction();
        self::$readOnlyEvaluationPreview = true;
        register_shutdown_function(static function () use ($pdo): void {
            if ($pdo->inTransaction()) $pdo->rollBack();
        });
    }

    public static function isReadOnlyEvaluationPreview(): bool
    {
        return self::$readOnlyEvaluationPreview;
    }

        protected static function uiMessageSourceLang(): array
        {
            return [
                'impossible_de_synchroniser_les_dates_dans_l_agenda' => ['text' => 'Impossible de synchroniser les dates dans l’agenda.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'date_non_retenue' => ['text' => 'Le résultat du jugement majoritaire ne permet pas de confirmer cette date.', 'context' => 'Judgment required for calendar confirmation.'],
                'cette_date_ne_peut_pas_etre_confirmee_ou_annulee' => ['text' => 'Cette date ne peut pas être confirmée ou annulée.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'impossible_de_mettre_a_jour_les_agendas' => ['text' => 'Impossible de mettre à jour les agendas.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'impossible_de_sauvegarder_la_decision_et_son_agenda' => ['text' => 'Impossible de sauvegarder la décision et son agenda.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'destination_invalide' => ['text' => 'Destination invalide.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'acces_refuse' => ['text' => 'Accès refusé.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'evaluation_cloturee' => ['text' => 'Le scrutin est clôturé. Les résultats sont disponibles.', 'context' => 'Success after ending an evaluation early once everyone has answered.'],
                'evaluation_cloture_incomplete' => ['text' => 'La clôture anticipée est possible uniquement pendant l’évaluation, lorsque tous les participants ont répondu à tous les blocs à voter.', 'context' => 'Reject early completion when a participant still has pending answers or evaluation is not open.'],
                'evaluation_cloture_echec' => ['text' => 'Impossible de clôturer le scrutin pour le moment.', 'context' => 'Failure while ending an evaluation early.'],
                'questions_suppression_verrouillee' => ['text' => 'Les questions ne peuvent plus être supprimées après le début de l’évaluation.', 'context' => 'Question deletion rejected once evaluation has started.'],
                'question_suppression_invalide' => ['text' => 'La question à supprimer n’appartient pas à ce scrutin.', 'context' => 'Question deletion ownership validation.'],
                'governance_quota_not_met' => ['text' => 'Participation minimale non atteinte : {count} sur {required} (nombre d’invités : {invited}). Aucune modification n’est validée.', 'context' => 'Governance modifications rejected because the participation quota was not met.'],
                'derniere_question_protegee' => ['text' => 'Le scrutin doit conserver au moins une question.', 'context' => 'Reject deleting the last questionnaire block.'],
                'questions_suppression_echec' => ['text' => 'Impossible de supprimer les questions et leurs propositions.', 'context' => 'Question deletion transaction failure.'],
                'visibilite_invalide' => ['text' => 'Visibilité invalide pour ce scrutin.', 'context' => 'Invalid decision read or edit scope.'],
                'scrutin_interrompu' => ['text' => 'Scrutin interrompu. Il est de nouveau en préparation.', 'context' => 'Successful interruption before any evaluation response.'],
                'interruption_impossible' => ['text' => 'Le scrutin peut être interrompu uniquement pendant l’évaluation, tant qu’aucune réponse, même partielle, n’a été enregistrée.', 'context' => 'Refused interruption after a response or outside evaluation.'],
                'interruption_echec' => ['text' => 'Impossible d’interrompre le scrutin pour le moment.', 'context' => 'Failed interruption transaction.'],
                'acces_refuse_pour_cette_destination' => ['text' => 'Accès refusé pour cette destination.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'cette_prise_de_decision_est_deja_a_cette_destination' => ['text' => 'Cette prise de décision est déjà à cette destination.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'prise_de_decision_deplacee' => ['text' => 'Prise de décision déplacée.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'espace_de_la_decision_introuvable' => ['text' => 'Espace de la décision introuvable.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'la_visibilite_role_demande_une_decision_liee_a_un_role' => ['text' => 'La visibilité « rôle » demande une décision liée à un rôle.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'la_visibilite_cercle_demande_une_decision_placee_dans_un_cercle_ou_dans_un_role_de_cercle' => ['text' => 'La visibilité « cercle » demande une décision placée dans un cercle ou dans un rôle de cercle.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'prise_de_decision_introuvable' => ['text' => 'Prise de décision introuvable.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'connexion_a_la_base_impossible' => ['text' => 'Connexion à la base impossible.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'prise_de_decision_archivee' => ['text' => 'Prise de décision archivée.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'impossible_d_archiver_cette_prise_de_decision_pour_le_moment' => ['text' => 'Impossible d’archiver cette prise de décision pour le moment.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'prise_de_decision_supprimee' => ['text' => 'Prise de décision supprimée.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'impossible_de_supprimer_cette_prise_de_decision_pour_le_moment' => ['text' => 'Impossible de supprimer cette prise de décision pour le moment.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'la_prise_de_decision_doit_etre_enregistree_avant_de_synchroniser_les_participants' => ['text' => 'La prise de décision doit être enregistrée avant de synchroniser les participants.', 'context' => 'Validation or action feedback for decisionprocess.'],
                'impossible_de_synchroniser_les_participants_a_la_prise_de_decision' => ['text' => 'Impossible de synchroniser les participants à la prise de décision.', 'context' => 'Validation or action feedback for decisionprocess.'],

                'copy.resultats_disponibles' => ['text' => 'Résultats disponibles.', 'context' => 'Interface text in class/dbobject/decisionprocess.class.php'],
    ];
        }

    private bool $participantRefreshLocked = false;

    /** Synchronize through native events so ICS and CalDAV keep stable event identities. */
    public function syncProposalCalendarEvents(bool $cancelAll = false): array
    {
        $proposals = [];
        foreach ($this->getDecisionGroups(false) as $group) {
            foreach ($group->getProposals(false) as $proposal) {
                if ($proposal->get('start_at') || Event::findByDecisionProposal((int)$proposal->getId())) {
                    $proposals[] = [$group, $proposal];
                }
            }
        }
        if (!$proposals) return ['status' => true];

        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            self::fetchRow('SELECT id FROM decision_process WHERE id = :id FOR UPDATE', ['id' => (int)$this->getId()]);
            $participants = $this->getParticipants(true)->getArrayCopy();
            $groupData = [];
            foreach ($proposals as [$group, $proposal]) {
                // A concurrent ballot or manual choice may have changed the group while waiting for the lock.
                $group->load((int)$group->getId(), true);
                $proposal->load((int)$proposal->getId(), true);
                $groupId = (int)$group->getId();
                if (!isset($groupData[$groupId])) {
                    $responses = $this->getCalendarResponses($group, $participants);
                    $winner = null;
                    if ($group->get('decision_type') === DecisionProcess::TYPE_DECISION
                        && in_array($this->get('status'), [DecisionProcess::STATUS_RESULTS, DecisionProcess::STATUS_ARCHIVED], true)) {
                        $winner = $this->getCalendarWinningProposalId($group, array_values($responses));
                    }
                    $groupData[$groupId] = [$responses, $winner];
                }
                [$responses, $winner] = $groupData[$groupId];
                $cancel = $cancelAll || !$group->areProposalDatesEnabled() || !(int)$group->get('active') || !(int)$proposal->get('active') || !$proposal->get('start_at');
                $status = $cancel || ($winner !== null && $winner !== (int)$proposal->getId())
                    ? Event::STATUS_CANCELLED : ($winner !== null ? Event::STATUS_CONFIRMED : Event::STATUS_OPTION);
                $groupParameters = DecisionGovernanceAction::normalizeState($group->get('parameters'));
                $manualStatus = $groupParameters['calendar_statuses'][(int)$proposal->getId()] ?? null;
                if (!$cancel && in_array($this->get('status'), [DecisionProcess::STATUS_RESULTS, DecisionProcess::STATUS_ARCHIVED], true)
                    && in_array($manualStatus, [Event::STATUS_CONFIRMED, Event::STATUS_CANCELLED], true)) $status = $manualStatus;
                $event = Event::findByDecisionProposal((int)$proposal->getId());
                if (!$event && $cancel) continue;
                $event = $event ?: new Event();
                $values = [
                    'IDdecision_proposal' => (int)$proposal->getId(),
                    'IDorganization' => (int)$this->get('IDorganization'),
                    'IDholon' => $this->get('IDholon') ?: null,
                    'IDuser' => (int)$this->get('IDuser'),
                    'title' => trim((string)$proposal->get('title')) ?: (string)$this->get('title'),
                    'description' => trim(DecisionProposal::descriptionToPlainText((string)$proposal->get('description')) . "\n" . (string)$proposal->get('info_url')),
                    'status' => $status,
                    'active' => 1,
                ];
                if ($proposal->get('start_at')) {
                    $values['start_at'] = $proposal->get('start_at');
                    $values['end_at'] = $proposal->get('end_at');
                    $values['timezone'] = $proposal->get('timezone');
                }
                $changed = !(int)$event->getId();
                foreach ($values as $field => $value) {
                    $old = $event->get($field);
                    if ($old instanceof \DateTimeInterface) $old = $old->format('Y-m-d H:i:s');
                    $compare = $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i:s') : $value;
                    if ((string)$old !== (string)$compare) $changed = true;
                    $event->set($field, $value);
                }
                if ($changed) {
                    $eventResult = $event->save();
                    if (empty($eventResult['status'])) throw new \RuntimeException('Unable to save the proposal event: ' . ($eventResult['text'] ?? '') . ' ' . (self::getLastDbError()['message'] ?? ''));
                }

                $desired = [];
                foreach ($participants as $participant) {
                    if (in_array($participant->get('status'), [DecisionParticipant::STATUS_DECLINED, DecisionParticipant::STATUS_REVOKED], true)) continue;
                    $response = $responses[(int)$participant->getId()] ?? null;
                    if ($response && !$this->isCalendarProposalAvailable($group, $proposal, $response)) continue;
                    $userId = (int)$participant->get('IDuser');
                    $email = trim((string)$participant->get('email'));
                    if ($userId <= 0 && $email === '') continue;
                    $key = $userId > 0 ? 'user:' . $userId : 'email:' . mb_strtolower($email, 'UTF-8');
                    $desired[$key] = [
                        'invitation_type' => $userId > 0 ? EventInvitation::TYPE_USER : EventInvitation::TYPE_EMAIL,
                        'IDuser' => $userId > 0 ? $userId : null,
                        'email' => $userId > 0 ? null : $email,
                        'display_name' => $participant->get('display_name'),
                    ];
                }
                $existing = [];
                foreach ($event->getInvitations(false) as $invitation) $existing[$invitation->getIdentityKey()] = $invitation;
                foreach ($desired as $key => $fields) {
                    $invitation = $existing[$key] ?? new EventInvitation();
                    $invitationChanged = !(int)$invitation->getId() || !(int)$invitation->get('active') || $invitation->get('status') === EventInvitation::STATUS_REVOKED;
                    $invitation->set('IDevent', (int)$event->getId());
                    foreach ($fields as $field => $value) {
                        if ((string)$invitation->get($field) !== (string)$value) $invitationChanged = true;
                        $invitation->set($field, $value);
                    }
                    if ($invitationChanged) {
                        $invitation->set('active', 1);
                        $invitation->set('status', EventInvitation::STATUS_INVITED);
                        $invitation->set('accepted', null);
                        if (empty($invitation->save()['status'])) throw new \RuntimeException('Unable to save a proposal event invitation.');
                    }
                }
                foreach ($existing as $key => $invitation) {
                    if (!isset($desired[$key]) && ((int)$invitation->get('active') || $invitation->get('status') !== EventInvitation::STATUS_REVOKED)) {
                        $invitation->set('active', 0);
                        $invitation->set('status', EventInvitation::STATUS_REVOKED);
                        if (empty($invitation->save()['status'])) throw new \RuntimeException('Unable to revoke a proposal event invitation.');
                    }
                }
            }
            if ($ownsTransaction) $pdo->commit();
            return ['status' => true];
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            error_log('decision_calendar_sync_failed: ' . $exception->getMessage());
            return ['status' => false, 'text' => self::uiMessage('impossible_de_synchroniser_les_dates_dans_l_agenda')];
        }
    }

    protected function isCalendarProposalAvailable(DecisionGroup $group, DecisionProposal $proposal, DecisionResponse $response): bool
    {
        $method = $group->get('evaluation_method');
        $parameters = DecisionGovernanceAction::normalizeState($response->get('parameters'));
        $values = $parameters[$method] ?? $parameters;
        $id = (int)$proposal->getId();
        if ($method === DecisionProcess::METHOD_SIMPLE_VOTE) {
            return in_array($id, array_map('intval', $values['selected_proposal_ids'] ?? [$values['selected_proposal_id'] ?? 0]), true);
        }
        if ($method === DecisionProcess::METHOD_CONSENT) return ($values['choices'][$id] ?? '') !== 'objection';
        if ($method === DecisionProcess::METHOD_MAJORITY_JUDGMENT) {
            require_once dirname(__DIR__, 2) . '/omo/api/decision/modules/majority_judgment/shared.php';
            $config = \omoDecisionMajorityJudgmentBuildConfig($group);
            $counted = $config['counted_scores'];
            return !$counted || !isset($values['scores'][$id]) || (int)$values['scores'][$id] !== min($counted);
        }
        return true;
    }

    private function getCalendarResponses(DecisionGroup $group, array $participants): array
    {
        $responses = [];
        foreach ($group->getResponses(DecisionResponse::STATUS_SUBMITTED) as $response) {
            foreach ($participants as $participant) {
                if ((int)$participant->getId() === (int)$response->get('IDdecision_participant')
                    && !in_array($participant->get('status'), [DecisionParticipant::STATUS_DECLINED, DecisionParticipant::STATUS_REVOKED], true)) {
                    $responses[(int)$participant->getId()] = $response;
                    break;
                }
            }
        }
        return $responses;
    }

    /** null means no unique winner: keep every date tentative. */
    public function getCalendarWinningProposalId(DecisionGroup $group, array $responses): ?int
    {
        if (!$responses) return null;
        $allProposals = $group->getProposals(true)->getArrayCopy();
        $proposals = array_values(array_filter($allProposals, static fn($proposal) => (bool)$proposal->get('start_at')));
        if (!$proposals) return null;
        $method = $group->get('evaluation_method');
        $scores = [];
        if ($method === DecisionProcess::METHOD_SIMPLE_VOTE) {
            require_once dirname(__DIR__, 2) . '/omo/api/decision/modules/vote/shared.php';
            $tallies = \omoDecisionVoteBuildTallies($responses, $group);
            foreach ($proposals as $proposal) $scores[(int)$proposal->getId()] = [(int)($tallies['proposal_unweighted_counts'][(int)$proposal->getId()] ?? 0)];
            if (max(array_column($scores, 0)) === 0) return null;
        } elseif ($method === DecisionProcess::METHOD_CONSENT) {
            require_once dirname(__DIR__, 2) . '/omo/api/decision/modules/consent/shared.php';
            foreach (\omoDecisionConsentBuildStats($proposals, $responses) as $id => $stat) {
                if ($stat['count'] > 0) $scores[$id] = [-$stat['distribution']['objection'], $stat['distribution']['favor']];
            }
        } elseif ($method === DecisionProcess::METHOD_MAJORITY_JUDGMENT) {
            require_once dirname(__DIR__, 2) . '/omo/api/decision/modules/majority_judgment/shared.php';
            $stats = \omoDecisionMajorityJudgmentBuildStats($allProposals, $responses, $group);
            $leaders = array_keys(array_filter($stats, static fn($stat) => $stat['is_leading']));
            if (count($leaders) !== 1) return null;
            foreach ($proposals as $proposal) {
                if ((int)$proposal->getId() === $leaders[0]) return $leaders[0];
            }
            return null;
        }
        if (!$scores) return null;
        $best = max($scores);
        $winners = array_keys(array_filter($scores, static fn($score) => $score === $best));
        return count($winners) === 1 ? (int)$winners[0] : null;
    }

    public function setCalendarProposalStatus(DecisionProposal $proposal, string $status): array
    {
        if ((int)$proposal->get('IDdecision_process') !== (int)$this->getId() || !(int)$proposal->get('active') || !$proposal->get('start_at')
            || !in_array($this->get('status'), [DecisionProcess::STATUS_RESULTS, DecisionProcess::STATUS_ARCHIVED], true)
            || !in_array($status, [Event::STATUS_CONFIRMED, Event::STATUS_CANCELLED], true)) {
            return ['status' => false, 'message' => self::uiMessage('cette_date_ne_peut_pas_etre_confirmee_ou_annulee')];
        }
        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            self::fetchRow('SELECT id FROM decision_process WHERE id = :id FOR UPDATE', ['id' => (int)$this->getId()]);
            $group = $proposal->getDecisionGroup();
            if (!$group || !$group->areProposalDatesEnabled()) throw new \RuntimeException('proposal_dates_disabled');
            $parameters = DecisionGovernanceAction::normalizeState($group->get('parameters'));
            if ($status === Event::STATUS_CONFIRMED && $group->get('evaluation_method') === self::METHOD_MAJORITY_JUDGMENT) {
                require_once dirname(__DIR__, 2) . '/omo/api/decision/modules/majority_judgment/shared.php';
                $responses = $this->getCalendarResponses($group, $this->getParticipants(true)->getArrayCopy());
                $stats = \omoDecisionMajorityJudgmentBuildStats($group->getProposals(true)->getArrayCopy(), $responses, $group);
                if (empty($stats[(int)$proposal->getId()]['can_confirm'])) {
                    if ($ownsTransaction) $pdo->rollBack();
                    return ['status' => false, 'message' => self::uiMessage('date_non_retenue')];
                }
            }
            if ($group->get('decision_type') === DecisionProcess::TYPE_DECISION && $status === Event::STATUS_CONFIRMED) {
                foreach ($group->getProposals(true) as $other) {
                    if ($other->get('start_at')) $parameters['calendar_statuses'][(int)$other->getId()] = Event::STATUS_CANCELLED;
                }
            }
            $parameters['calendar_statuses'][(int)$proposal->getId()] = $status;
            $group->set('parameters', $parameters);
            if (empty($group->save()['status']) || empty($this->syncProposalCalendarEvents()['status'])) throw new \RuntimeException('calendar_status_save_failed');
            if ($ownsTransaction) $pdo->commit();
            return ['status' => true, 'message' => $status === Event::STATUS_CONFIRMED ? 'Date confirmée dans les agendas.' : 'Date annulée dans les agendas.'];
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            error_log('decision_calendar_status_failed: ' . $exception->getMessage());
            return ['status' => false, 'message' => self::uiMessage('impossible_de_mettre_a_jour_les_agendas')];
        }
    }

    public function canUseManagementPermission(string $permissionKey, int $userId): bool
    {
        if ($userId <= 0 || !in_array($permissionKey, ['CAN_EDIT_DECISION', 'CAN_DELETE_DECISION'], true)) {
            return false;
        }
        $organizationId = (int)$this->get('IDorganization');
        if ((int)$this->get('IDuser') === $userId) return true;
        if (function_exists('commonUserHasAdminOverride') && \commonUserHasAdminOverride($userId, $organizationId)) return true;
        if ($permissionKey === 'CAN_EDIT_DECISION') {
            $viewerContext = ObjectVisibility::buildCurrentViewerContext($organizationId, $userId);
            $objectContext = ['organizationId' => $organizationId, 'ownerUserId' => (int)$this->get('IDuser')];
            if (!ObjectVisibility::viewerCanAccessRule($this->getPrimaryVisibilityRuleRow(), $viewerContext, $objectContext)) {
                $participant = DecisionParticipant::findByDecisionAndUser((int)$this->getId(), $userId);
                if (!$participant || !(bool)$participant->get('active')) {
                    $user = new User();
                    $email = $user->load($userId) ? trim((string)$user->getScopedEmail($organizationId)) : '';
                    $participant = $email !== '' ? DecisionParticipant::findByDecisionAndEmail((int)$this->getId(), $email) : null;
                }
                if (!$participant || !(bool)$participant->get('active')
                    || in_array($participant->get('status'), [DecisionParticipant::STATUS_DECLINED, DecisionParticipant::STATUS_REVOKED], true)) return false;
            }
            return $viewerContext['type'] === 'user' && ObjectVisibility::viewerCanAccessRule(
                $this->getPrimaryEditVisibilityRuleRow(), $viewerContext,
                $objectContext
            );
        }
        if ($organizationId <= 0) {
            return (int)$this->get('IDuser') === $userId;
        }
        $organization = new Organization();
        if (!$organization->load($organizationId)
            || !\commonUserHasOrganizationAccess($userId, $organizationId)) {
            return false;
        }
        $holonId = (int)$this->get('IDholon');
        $holon = $holonId > 0 ? new Holon() : $organization->getEnabledStructuralRootHolon();
        if ($holonId > 0 && (!$holon->load($holonId) || !$organization->containsHolon($holon))) {
            return false;
        }
        if ((int)$this->get('IDuser') === $userId) {
            return true;
        }
        return $holon instanceof Holon
            ? $holon->isAllowed($permissionKey, false, $userId)
            : Permission::userCanInOrganization($permissionKey, $organizationId, $userId);
    }

    const WORKFLOW_GOVERNANCE = 'out_of_gouv';

    const TYPE_DECISION = 'decision';
    const TYPE_CONSULTATION = 'consultation';

    const STATUS_DRAFT = 'draft';
    const STATUS_SCHEDULED = 'scheduled';
    const STATUS_CONSULTATION = 'consultation';
    const STATUS_EVALUATION = 'evaluation';
    const STATUS_RESULTS = 'results';
    const STATUS_ARCHIVED = 'archived';

    const METHOD_SIMPLE_VOTE = 'simple_vote';
    const METHOD_MAJORITY_JUDGMENT = 'majority_judgment';
    const METHOD_CONSENT = 'consent';
    const METHOD_CONSULTATION_ONLY = 'consultation_only';

    public function getAnonymousPseudonymForUser($userId)
    {
        $userId = (int)$userId;
        if ($userId <= 0) {
            return 'Participant anonyme';
        }

        $animals = [
            'Renard', 'Lynx', 'Hibou', 'Faucon', 'Castor', 'Panda', 'Koala', 'Jaguar',
            'Bison', 'Dauphin', 'Gecko', 'Lama', 'Manchot', 'Pélican', 'Blaireau', 'Chamois',
            'Corbeau', 'Écureuil', 'Héron', 'Léopard', 'Morse', 'Orque', 'Puma', 'Toucan',
        ];
        $traits = [
            'serein', 'curieux', 'vaillant', 'patient', 'inventif', 'attentif', 'jovial', 'paisible',
            'audacieux', 'discret', 'solidaire', 'vif', 'réfléchi', 'créatif', 'tenace', 'chaleureux',
            'prudent', 'malicieux', 'loyal', 'agile', 'calme', 'brillant', 'franc', 'rêveur',
        ];
        $hash = hash('sha256', (int)$this->getId() . ':' . $userId);
        $animalIndex = (int)(hexdec(substr($hash, 0, 6)) % count($animals));
        $traitIndex = (int)(hexdec(substr($hash, 6, 6)) % count($traits));
        $suffix = strtoupper(substr($hash, 12, 3));

        return $animals[$animalIndex] . ' ' . $traits[$traitIndex] . ' · ' . $suffix;
    }

    public function getAnonymousPseudonymForParticipant($participantId)
    {
        $participantId = (int)$participantId;
        if ($participantId <= 0) {
            return 'Participant anonyme';
        }

        $animals = [
            'Renard', 'Lynx', 'Hibou', 'Faucon', 'Castor', 'Panda', 'Koala', 'Jaguar',
            'Bison', 'Dauphin', 'Gecko', 'Lama', 'Manchot', 'Pélican', 'Blaireau', 'Chamois',
            'Corbeau', 'Écureuil', 'Héron', 'Léopard', 'Morse', 'Orque', 'Puma', 'Toucan',
        ];
        $traits = [
            'serein', 'curieux', 'vaillant', 'patient', 'inventif', 'attentif', 'jovial', 'paisible',
            'audacieux', 'discret', 'solidaire', 'vif', 'reflechi', 'creatif', 'tenace', 'chaleureux',
            'prudent', 'malicieux', 'loyal', 'agile', 'calme', 'brillant', 'franc', 'reveur',
        ];
        $hash = hash('sha256', (int)$this->getId() . ':participant:' . $participantId);
        $animalIndex = (int)(hexdec(substr($hash, 0, 6)) % count($animals));
        $traitIndex = (int)(hexdec(substr($hash, 6, 6)) % count($traits));
        $suffix = strtoupper(substr($hash, 12, 3));

        return $animals[$animalIndex] . ' ' . $traits[$traitIndex] . ' - ' . $suffix;
    }

	public static function tableName()
	{
		return 'decision_process';
	}

	public static function handleUserDeparture($organizationId, $userId, $ghostUserId)
	{
		return self::execute(
			'UPDATE decision_process SET IDuser = :ghost_user_id WHERE IDorganization = :organization_id AND IDuser = :user_id',
			array('ghost_user_id' => (int)$ghostUserId, 'organization_id' => (int)$organizationId, 'user_id' => (int)$userId)
		);
	}

    public static function getVisibilityObjectType(): string
    {
        return self::tableName();
    }

    public static function getDefaultVisibilityType(): string
    {
        return \dbObject\ObjectVisibility::getDefaultVisibilityType();
    }

    public static function getDefaultEditVisibilityType(): string
    {
        return ObjectVisibility::TYPE_SELF;
    }

    public static function getEditVisibilityObjectType(): string
    {
        return 'decision_process_edit';
    }

    public function getPrimaryEditVisibilityRuleRow(): array
    {
        return ObjectVisibility::loadActiveRuleRow(self::getEditVisibilityObjectType(), (int)$this->getId(), (int)$this->get('IDorganization'))
            ?: array_replace(ObjectVisibility::buildFallbackRuleData((int)$this->get('IDorganization')),
                ['visibility_type' => self::getDefaultEditVisibilityType()]);
    }

    public function saveVisibilityRulesFromInput(array $input, bool $locked = false): array
    {
        if ($locked) return ['status' => true];
        $rules = [];
        foreach (['visibility_type' => self::getVisibilityObjectType(), 'edit_visibility_type' => self::getEditVisibilityObjectType()] as $key => $objectType) {
            if (!array_key_exists($key, $input)) continue;
            if (!is_string($input[$key]) || !array_key_exists($input[$key], self::getVisibilityTypeOptions())) {
                return ['status' => false, 'text' => self::uiMessage('visibilite_invalide')];
            }
            $resolved = $this->resolveVisibilityRuleInput($input[$key]);
            if (empty($resolved['status'])) return $resolved;
            $rules[$objectType] = $resolved;
        }
        if (!$rules) return ['status' => true];
        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            foreach ($rules as $objectType => $resolved) {
                $result = ObjectVisibility::saveSingleRule($objectType, (int)$this->getId(), (int)$this->get('IDorganization'), $resolved['type'], $resolved['holonId']);
                if (empty($result['status'])) throw new \RuntimeException('decision_visibility_save_failed');
            }
            if (isset($rules[self::getVisibilityObjectType()]) && $this->get('visibility_type') !== $input['visibility_type']) {
                $this->set('visibility_type', $input['visibility_type']);
                if (empty($this->save()['status'])) throw new \RuntimeException('decision_visibility_save_failed');
            }
            if ($ownsTransaction) $pdo->commit();
            return ['status' => true];
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            error_log('decision_visibility_save_failed: ' . $exception->getMessage());
            return ['status' => false, 'text' => self::uiMessage('visibilite_invalide')];
        }
    }

    public static function getVisibilityTypeOptions(): array
    {
        return \dbObject\ObjectVisibility::getVisibilityTypeOptions();
    }

    public static function normalizeVisibilityType($visibilityType): string
    {
        return \dbObject\ObjectVisibility::normalizeVisibilityType($visibilityType);
    }

    public static function rules()
    {
        return [
            [['title', 'decision_type', 'status', 'evaluation_method', 'visibility_type'], 'required'],
            [['id'], 'integer'],
            [['IDorganization', 'IDholon', 'IDuser'], 'fk'],
            [['title', 'decision_type', 'status', 'evaluation_method', 'visibility_type'], 'string'],
            [['description'], 'text'],
            [['parameters'], 'parameters'],
            [[
                'consultation_start_at',
                'consultation_end_at',
                'evaluation_start_at',
                'evaluation_end_at',
                'results_published_at',
                'archived_at',
                'created_at',
                'updated_at',
            ], 'datetime'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDorganization' => 'Organisation',
            'IDholon' => 'Holon',
            'IDuser' => 'Créateur',
            'title' => 'Titre',
            'description' => 'Description',
            'decision_type' => 'Type',
            'status' => 'Statut',
            'evaluation_method' => 'Méthode',
            'visibility_type' => 'Portée de visibilité',
            'parameters' => 'Paramètres',
            'consultation_start_at' => 'Début de consultation',
            'consultation_end_at' => 'Fin de consultation',
            'evaluation_start_at' => 'Début d’évaluation',
            'evaluation_end_at' => 'Fin d’évaluation',
            'results_published_at' => 'Publication des résultats',
            'archived_at' => 'Archivage',
            'created_at' => 'Création',
            'updated_at' => 'Mise à jour',
        ];
    }

    public static function attributeDescriptions()
    {
        return [
            'decision_type' => 'Distingue une prise de décision engageante d’une consultation.',
            'status' => 'Cycle de vie commun indépendant de la méthode d’évaluation.',
            'evaluation_method' => 'Clé technique de la méthode modulaire utilisée.',
            'visibility_type' => 'Contrôle qui peut voir la décision hors participants et propriétaires.',
            'parameters' => 'Configuration propre à la méthode et options complémentaires.',
            'IDholon' => 'Contexte espace optionnel si la prise de décision est rattachée à un groupe.',
        ];
    }

    public static function attributeLength()
    {
        return [
            'title' => 190,
            'decision_type' => 20,
            'status' => 20,
            'evaluation_method' => 40,
            'visibility_type' => 30,
        ];
    }

    public static function getOrder()
    {
        return 'created_at DESC, id DESC';
    }

    public static function getDecisionTypeCatalog()
    {
        return [
            self::TYPE_DECISION => [
                'label' => 'Décision',
                'description' => 'Le résultat produit une décision.',
            ],
            self::TYPE_CONSULTATION => [
                'label' => 'Consultation',
                'description' => 'Le résultat sert de base de consultation.',
            ],
        ];
    }

    public static function getStatusCatalog()
    {
        return [
            self::STATUS_DRAFT => [
                'label' => 'Préparation',
                'description' => 'La prise de décision est encore en brouillon.',
            ],
            self::STATUS_SCHEDULED => [
                'label' => 'Planifiée',
                'description' => 'La prise de décision est préparée et planifiée pour plus tard.',
            ],
            self::STATUS_CONSULTATION => [
                'label' => 'Consultation',
                'description' => 'Les participants peuvent consulter et préparer leurs réponses.',
            ],
            self::STATUS_EVALUATION => [
                'label' => 'Évaluation',
                'description' => 'Les réponses sont en cours de saisie ou de consolidation.',
            ],
            self::STATUS_RESULTS => [
                'label' => 'Résultats',
                'description' => 'Les résultats sont disponibles.',
            ],
            self::STATUS_ARCHIVED => [
                'label' => 'Archivé',
                'description' => 'La prise de décision est clôturée et archivée.',
            ],
        ];
    }

    public static function getEvaluationMethodCatalog()
    {
        return [
            self::METHOD_SIMPLE_VOTE => [
                'label' => 'Vote simple',
                'description' => 'Une personne choisit une proposition parmi N.',
                'response_shape' => 'single_selection',
                'supports_multiple_proposals' => true,
            ],
            self::METHOD_MAJORITY_JUDGMENT => [
                'label' => 'Jugement majoritaire',
                'description' => 'Chaque proposition reçoit une mention ou une valeur.',
                'response_shape' => 'per_proposal_scale',
                'supports_multiple_proposals' => true,
            ],
            self::METHOD_CONSENT => [
                'label' => 'Consentement',
                'description' => 'Une proposition est acceptée sauf objections bloquantes.',
                'response_shape' => 'consent_objection',
                'supports_multiple_proposals' => true,
            ],
            self::METHOD_CONSULTATION_ONLY => [
                'label' => 'Consultation seule',
                'description' => 'Les participants consultent, discutent et peuvent proposer sans phase de vote.',
                'response_shape' => 'none',
                'supports_multiple_proposals' => true,
            ],
        ];
    }

    public static function isValidDecisionType($decisionType)
    {
        return array_key_exists((string)$decisionType, self::getDecisionTypeCatalog());
    }

    public static function normalizeDecisionType($decisionType)
    {
        $decisionType = trim((string)$decisionType);
        return self::isValidDecisionType($decisionType) ? $decisionType : self::TYPE_DECISION;
    }

    public static function isValidStatus($status)
    {
        return array_key_exists((string)$status, self::getStatusCatalog());
    }

    public static function normalizeStatus($status)
    {
        $status = trim((string)$status);
        return self::isValidStatus($status) ? $status : self::STATUS_DRAFT;
    }

    public static function getStatusRank($status)
    {
        static $ranks = [
            self::STATUS_DRAFT => 10,
            self::STATUS_SCHEDULED => 20,
            self::STATUS_CONSULTATION => 30,
            self::STATUS_EVALUATION => 40,
            self::STATUS_RESULTS => 50,
            self::STATUS_ARCHIVED => 60,
        ];

        $status = self::normalizeStatus($status);
        return (int)($ranks[$status] ?? 0);
    }

    public static function isValidEvaluationMethod($method)
    {
        return array_key_exists((string)$method, self::getEvaluationMethodCatalog());
    }

    public static function normalizeEvaluationMethod($method)
    {
        $method = trim((string)$method);
        return self::isValidEvaluationMethod($method) ? $method : self::METHOD_SIMPLE_VOTE;
    }

    public function getWorkflowType()
    {
        $parameters = $this->get('parameters');
        if (!is_array($parameters)) {
            $parameters = json_decode(trim((string)$parameters), true);
        }
        return is_array($parameters) ? trim((string)($parameters['workflow_type'] ?? '')) : '';
    }

    public function isGovernanceWorkflow()
    {
        return $this->getWorkflowType() === self::WORKFLOW_GOVERNANCE;
    }

    public static function normalizeGovernanceMinimumParticipation($value): string
    {
        if (!is_scalar($value) && $value !== null) throw new \InvalidArgumentException('Invalid participation quota');
        $value = trim((string)$value);
        if ($value === '') return '';
        if (preg_match('/^[0-9]{1,10}$/D', $value) && (float)$value > 0 && (float)$value <= 2147483647) {
            return (string)(int)$value;
        }
        if (preg_match('/^([0-9]{1,3}(?:[.,][0-9]{1,2})?)\s*%$/D', $value, $matches)) {
            $percent = str_replace(',', '.', $matches[1]);
            if ((float)$percent > 0 && (float)$percent <= 100) return (string)(float)$percent . '%';
        }
        throw new \InvalidArgumentException('Invalid participation quota');
    }

    public function getGovernanceParticipationQuota(DecisionGroup $group, ?array $responses = null): array
    {
        $unrestricted = ['minimum' => '', 'required' => 0, 'participating' => 0, 'invited' => 0, 'met' => true];
        if (!$this->isGovernanceWorkflow() || (int)$group->get('IDdecision_process') !== (int)$this->getId()) return $unrestricted;
        $parameters = $this->getRootParametersArray();
        $saved = $parameters['governance_participation_results'][(int)$group->getId()] ?? null;
        if (is_array($saved)) return $saved;
        $application = OrganizationApplication::loadByOrganizationAndDirectory((int)$this->get('IDorganization'), 'decision');
        $settings = $application instanceof OrganizationApplication ? $application->getParametersArray() : [];
        $minimum = self::normalizeGovernanceMinimumParticipation($settings['decisionSettings']['governance']['minimum_participation'] ?? '');
        if ($minimum === '') return $unrestricted;
        $updatedAt = self::normalizeDateTimeValue($settings['decisionSettings']['governance']['minimum_participation_updated_at'] ?? null);
        $closedAt = self::normalizeDateTimeValue($this->get('results_published_at'))
            ?? self::normalizeDateTimeValue($this->get('evaluation_end_at'));
        // Existing completed decisions must not be reassessed against a newly configured quota.
        if ($updatedAt && $closedAt && $closedAt < $updatedAt
            && self::getStatusRank($this->get('status')) >= self::getStatusRank(self::STATUS_RESULTS)) return $unrestricted;
        $participants = [];
        foreach ($this->getParticipants(true) as $participant) {
            // Declining does not remove an invited person from the percentage denominator.
            if ($participant instanceof DecisionParticipant && $participant->get('status') !== DecisionParticipant::STATUS_REVOKED) {
                $participants[(int)$participant->getId()] = $participant->get('status') !== DecisionParticipant::STATUS_DECLINED;
            }
        }
        $proposalIds = [];
        foreach ($group->getProposals(true) as $proposal) $proposalIds[(int)$proposal->getId()] = true;
        $method = self::normalizeEvaluationMethod($group->get('evaluation_method'));
        $voters = [];
        foreach ($responses ?? $group->getResponses(DecisionResponse::STATUS_SUBMITTED)->getArrayCopy() as $response) {
            if (!$response instanceof DecisionResponse || $response->get('status') !== DecisionResponse::STATUS_SUBMITTED
                || (int)$response->get('IDdecision_process') !== (int)$this->getId()
                || (int)$response->get('IDdecision_group') !== (int)$group->getId()
                || empty($participants[(int)$response->get('IDdecision_participant')])) continue;
            $values = DecisionGovernanceAction::normalizeState($response->get('parameters'));
            $values = $values[$method] ?? $values;
            if (!is_array($values) || !$proposalIds) continue;
            if ($method === self::METHOD_CONSENT) {
                $choices = is_array($values['choices'] ?? null) ? $values['choices'] : [];
                foreach ($proposalIds as $id => $_) {
                    if (!in_array($choices[$id] ?? '', ['favor', 'no_objection', 'objection'], true)) continue 2;
                }
            } elseif ($method === self::METHOD_SIMPLE_VOTE) {
                $selected = is_array($values['selected_proposal_ids'] ?? null) ? $values['selected_proposal_ids'] : [$values['selected_proposal_id'] ?? 0];
                if (!array_intersect(array_keys($proposalIds), array_map('intval', $selected))) continue;
            } else {
                continue;
            }
            $voters[(int)$response->get('IDdecision_participant')] = true;
        }
        $invited = count($participants);
        // Integer hundredths avoid floating point rounding at exact percentage boundaries.
        $required = str_ends_with($minimum, '%')
            ? max(1, (int)ceil($invited * (int)round((float)$minimum * 100) / 10000))
            : (int)$minimum;
        return ['minimum' => $minimum, 'required' => $required, 'participating' => count($voters), 'invited' => $invited, 'met' => count($voters) >= $required];
    }

    public static function governanceParticipationQuotaFailureMessage(array $quota): string
    {
        return self::uiMessage('governance_quota_not_met', ['count' => $quota['participating'], 'required' => $quota['required'], 'invited' => $quota['invited']]);
    }

    public function save()
    {
        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            $result = $this->saveProcessContent();
            if (empty($result['status'])) {
                if ($ownsTransaction) $pdo->rollBack();
                return $result;
            }
            if ($ownsTransaction) $pdo->commit();
            return $result;
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            error_log('decision_process_save_failed: ' . $exception->getMessage());
            return ['status' => false, 'text' => self::uiMessage('impossible_de_sauvegarder_la_decision_et_son_agenda')];
        }
    }

    protected function saveProcessContent()
    {
        $this->set('decision_type', self::normalizeDecisionType($this->get('decision_type')));
        $this->set('status', self::normalizeStatus($this->get('status')));
        $this->set('evaluation_method', self::normalizeEvaluationMethod($this->get('evaluation_method')));
        $this->set('visibility_type', self::normalizeVisibilityType($this->get('visibility_type')));
        $parameters = $this->getRootParametersArray();
        if (isset($parameters['evaluation_interruption']) && !$this->isInterruptedEvaluationDraft()) {
            unset($parameters['evaluation_interruption']);
            $this->set('parameters', $parameters);
        }

        $saveResult = parent::save();
        if (empty($saveResult['status']) || (int)$this->getId() <= 0) {
            return $saveResult;
        }

        $storedRule = ObjectVisibility::loadActiveRuleRow(self::getVisibilityObjectType(), (int)$this->getId(), (int)$this->get('IDorganization'));
        if ($storedRule && $storedRule['visibility_type'] !== $this->get('visibility_type')) {
            $resolved = $this->resolveVisibilityRuleInput($this->get('visibility_type'));
            if (empty($resolved['status'])) return $resolved;
            $result = ObjectVisibility::saveSingleRule(self::getVisibilityObjectType(), (int)$this->getId(), (int)$this->get('IDorganization'), $resolved['type'], $resolved['holonId']);
            if (empty($result['status'])) return $result;
        }

        $groups = $this->getDecisionGroups(false);
        if (count($groups) <= 1) {
            $this->syncPrimaryGroupFromProcess();
        }

        $calendarResult = $this->syncProposalCalendarEvents();
        return empty($calendarResult['status']) ? $calendarResult : $saveResult;
    }

    public function canMoveInOrganizationContext(int $organizationId, int $userId): bool
    {
        $organizationId = (int)$organizationId;
        $userId = (int)$userId;

        if (
            $organizationId <= 0
            || $userId <= 0
            || (int)$this->getId() <= 0
            || (int)$this->get('IDorganization') !== $organizationId
        ) {
            return false;
        }

        return $this->canUseManagementPermission('CAN_EDIT_DECISION', $userId);
    }

    public function moveToHolonContext(int $organizationId, int $targetHolonId, int $userId): array
    {
        $organizationId = (int)$organizationId;
        $targetHolonId = (int)$targetHolonId;
        $userId = (int)$userId;

        if ($targetHolonId <= 0) {
            return [
                'status' => false,
                'text' => self::uiMessage('destination_invalide'),
            ];
        }

        if (!$this->canMoveInOrganizationContext($organizationId, $userId)) {
            return [
                'status' => false,
                'text' => self::uiMessage('acces_refuse'),
            ];
        }

        $organization = new \dbObject\Organization();
        $targetHolon = new \dbObject\Holon();
        if (
            !$organization->load($organizationId)
            || !$targetHolon->load($targetHolonId)
            || !(bool)$targetHolon->get('active')
            || !(bool)$targetHolon->get('visible')
            || !$organization->containsHolon($targetHolon)
            || !$targetHolon->isAllowed('CAN_CREATE_DECISION', false, $userId)
        ) {
            return [
                'status' => false,
                'text' => self::uiMessage('acces_refuse_pour_cette_destination'),
            ];
        }

        $currentHolonId = (int)$this->get('IDholon');
        if ($currentHolonId === $targetHolonId) {
            return [
                'status' => false,
                'text' => self::uiMessage('cette_prise_de_decision_est_deja_a_cette_destination'),
            ];
        }

        $previousVisibilityType = self::normalizeVisibilityType($this->get('visibility_type'));
        $previousEditVisibilityType = (string)$this->getPrimaryEditVisibilityRuleRow()['visibility_type'];
        $this->set('IDholon', $targetHolonId);
        $resolvedVisibility = $this->resolveVisibilityRuleInput($previousVisibilityType);
        if (($resolvedVisibility['status'] ?? false) !== true) {
            $resolvedVisibility = $this->resolveVisibilityRuleInput(self::getDefaultVisibilityType());
        }
        if (($resolvedVisibility['status'] ?? false) !== true) {
            $this->set('IDholon', $currentHolonId > 0 ? $currentHolonId : null);
            return [
                'status' => false,
                'text' => trim((string)($resolvedVisibility['text'] ?? 'Visibilité invalide pour cette destination.')),
            ];
        }

        $pdo = self::getPdo();
        $ownsTransaction = $pdo instanceof \PDO && !$pdo->inTransaction();
        try {
            if ($ownsTransaction) {
                $pdo->beginTransaction();
            }

            $this->set('visibility_type', (string)($resolvedVisibility['type'] ?? self::getDefaultVisibilityType()));
            $saveResult = $this->save();
            if (!is_array($saveResult) || empty($saveResult['status'])) {
                throw new \RuntimeException('decision_move_save_failed');
            }

            $visibilityResult = \dbObject\ObjectVisibility::saveSingleRule(
                self::getVisibilityObjectType(),
                (int)$this->getId(),
                $organizationId,
                (string)($resolvedVisibility['type'] ?? self::getDefaultVisibilityType()),
                $resolvedVisibility['holonId'] ?? null
            );
            if (!is_array($visibilityResult) || empty($visibilityResult['status'])) {
                throw new \RuntimeException(trim((string)($visibilityResult['text'] ?? 'decision_move_visibility_failed')));
            }

            $editScope = $this->resolveVisibilityRuleInput($previousEditVisibilityType);
            $editResult = $this->saveVisibilityRulesFromInput([
                'edit_visibility_type' => !empty($editScope['status']) ? $previousEditVisibilityType : self::getDefaultEditVisibilityType(),
            ]);
            if (empty($editResult['status'])) throw new \RuntimeException('decision_move_edit_visibility_failed');

            if ($ownsTransaction) {
                $pdo->commit();
            }
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo instanceof \PDO && $pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $this->set('IDholon', $currentHolonId > 0 ? $currentHolonId : null);
            $this->set('visibility_type', $previousVisibilityType);
            return [
                'status' => false,
                'text' => trim((string)$exception->getMessage()) !== ''
                    ? trim((string)$exception->getMessage())
                    : 'Impossible de déplacer cette prise de décision.',
            ];
        }

        return [
            'status' => true,
            'text' => self::uiMessage('prise_de_decision_deplacee'),
            'previousHolonId' => $currentHolonId,
            'targetHolonId' => $targetHolonId,
            'visibilityType' => (string)$this->get('visibility_type'),
        ];
    }

    private function getProposalBlockers(\DateTimeInterface $now, string $targetStatus): array
    {
        if ((int)$this->getId() <= 0 || $this->isGovernanceWorkflow()) return [];

        $start = self::normalizeDateTimeValue($this->get('consultation_start_at'));
        $end = self::normalizeDateTimeValue($this->get('consultation_end_at'));
        $evaluation = self::normalizeDateTimeValue($this->get('evaluation_start_at'));
        $canCollect = self::getStatusRank($targetStatus) < self::getStatusRank(self::STATUS_EVALUATION)
            && $start && (!$end || ($end > $now && $end > $start))
            && (!$evaluation || ($evaluation > $now && $evaluation > $start));

        return DecisionGroup::getGroupsMissingProposals((int)$this->getId(), $canCollect);
    }

    public function getBlockedEvaluationGroups(): array
    {
        if ($this->get('status') !== self::STATUS_DRAFT || !self::normalizeDateTimeValue($this->get('evaluation_start_at'))) {
            return [];
        }
        return $this->getProposalBlockers(new \DateTimeImmutable(), self::STATUS_DRAFT);
    }

    // Run once after all blocks, proposals and deletions have been saved.
    public function enforceProposalMinimum(?string $previousStatus): bool
    {
        $status = self::normalizeStatus($this->get('status'));
        if (self::getStatusRank($previousStatus ?? self::STATUS_DRAFT) >= self::getStatusRank(self::STATUS_EVALUATION)
            || !$this->getProposalBlockers(new \DateTimeImmutable(), $status)) {
            return false;
        }
        if ($status !== self::STATUS_DRAFT) {
            $this->set('status', self::STATUS_DRAFT);
            if (empty($this->save()['status'])) throw new \RuntimeException('decision_save_failed');
        }
        return true;
    }

    public function resolveAutomaticStatus($referenceDateTime = null)
    {
        if ($this->isInterruptedEvaluationDraft()) return self::STATUS_DRAFT;
        $currentStatus = self::normalizeStatus($this->get('status'));
        $derivedStatus = $currentStatus;
        $referenceDateTime = self::normalizeDateTimeValue($referenceDateTime);
        if (!$referenceDateTime instanceof \DateTimeInterface) {
            $referenceDateTime = new \DateTimeImmutable('now');
        }

        $consultationStart = self::normalizeDateTimeValue($this->get('consultation_start_at'));
        $consultationEnd = self::normalizeDateTimeValue($this->get('consultation_end_at'));
        $evaluationStart = self::normalizeDateTimeValue($this->get('evaluation_start_at'));
        $evaluationEnd = self::normalizeDateTimeValue($this->get('evaluation_end_at'));
        $resultsPublishedAt = self::normalizeDateTimeValue($this->get('results_published_at'));
        $archivedAt = self::normalizeDateTimeValue($this->get('archived_at'));

        $hasFutureOrCurrentSchedule = $consultationStart instanceof \DateTimeInterface
            || $evaluationStart instanceof \DateTimeInterface
            || $resultsPublishedAt instanceof \DateTimeInterface
            || $archivedAt instanceof \DateTimeInterface;

        if ($hasFutureOrCurrentSchedule) {
            $derivedStatus = self::STATUS_SCHEDULED;
        }

        if ($consultationStart instanceof \DateTimeInterface && $consultationStart <= $referenceDateTime) {
            $derivedStatus = self::STATUS_CONSULTATION;
        }

        if ($evaluationStart instanceof \DateTimeInterface && $evaluationStart <= $referenceDateTime) {
            $derivedStatus = self::STATUS_EVALUATION;
        }

        if (
            ($evaluationStart instanceof \DateTimeInterface && $evaluationEnd instanceof \DateTimeInterface && $evaluationEnd <= $referenceDateTime)
            || ($resultsPublishedAt instanceof \DateTimeInterface && $resultsPublishedAt <= $referenceDateTime)
        ) {
            $derivedStatus = self::STATUS_RESULTS;
        }

        if ($archivedAt instanceof \DateTimeInterface && $archivedAt <= $referenceDateTime) {
            $derivedStatus = self::STATUS_ARCHIVED;
        }

        $consultationEndedWithoutCurrentEvaluation = $consultationEnd instanceof \DateTimeInterface
            && $consultationEnd <= $referenceDateTime
            && (!$evaluationStart instanceof \DateTimeInterface || $evaluationStart > $referenceDateTime);
        if (
            $consultationEndedWithoutCurrentEvaluation
            && in_array($currentStatus, [self::STATUS_DRAFT, self::STATUS_SCHEDULED, self::STATUS_CONSULTATION], true)
        ) {
            $hasUpcomingEvaluation = $evaluationStart instanceof \DateTimeInterface && $evaluationStart > $referenceDateTime;
            $derivedStatus = $hasUpcomingEvaluation ? self::STATUS_SCHEDULED : self::STATUS_DRAFT;
        } elseif (self::getStatusRank($derivedStatus) < self::getStatusRank($currentStatus)) {
            $derivedStatus = $currentStatus;
        }

        if ($derivedStatus !== self::STATUS_DRAFT
            && self::getStatusRank($currentStatus) < self::getStatusRank(self::STATUS_EVALUATION)
            && $this->getProposalBlockers($referenceDateTime, $derivedStatus)) {
            return self::STATUS_DRAFT;
        }
        return $derivedStatus;
    }

    public function syncLifecycleStatus($referenceDateTime = null)
    {
        $referenceDateTime = self::normalizeDateTimeValue($referenceDateTime);
        if (!$referenceDateTime instanceof \DateTimeInterface) {
            $referenceDateTime = new \DateTimeImmutable('now');
        }

        $nextStatus = $this->resolveAutomaticStatus($referenceDateTime);
        $currentStatus = self::normalizeStatus($this->get('status'));
        if (!in_array($nextStatus, [self::STATUS_RESULTS, self::STATUS_ARCHIVED], true)) {
            $syncResult = $this->syncParticipantsFromInvitations(true);
            if (empty($syncResult['status'])) {
                error_log('decision_membership_sync_failed: ' . (int)$this->getId());
            }
        }
        if ($nextStatus === $currentStatus) {
            if ($currentStatus === self::STATUS_RESULTS) {
                $this->applyAcceptedGovernanceActions();
                $this->syncProposalCalendarEvents();
            }
            return false;
        }

        $this->set('status', $nextStatus);

        if ($nextStatus === self::STATUS_RESULTS && !($this->get('results_published_at') instanceof \DateTimeInterface)) {
            $this->set('results_published_at', $referenceDateTime);
        }

        if ($nextStatus === self::STATUS_ARCHIVED && !($this->get('archived_at') instanceof \DateTimeInterface)) {
            $this->set('archived_at', $referenceDateTime);
        }

        $saveResult = $this->save();
        $wasUpdated = !empty($saveResult['status']);
        if ($wasUpdated && $nextStatus === self::STATUS_RESULTS) {
            $this->applyAcceptedGovernanceActions();
        }
        if ($wasUpdated && function_exists('notificationCenterDispatchDecisionPhase')) {
            try {
                notificationCenterDispatchDecisionPhase($this, $nextStatus);
            } catch (\Throwable $exception) {
                error_log('decision_lifecycle_notification_failed: ' . $exception->getMessage());
            }
        }
        if ($wasUpdated && function_exists('notificationCenterDispatchDecisionPhaseFinished')) {
            try {
                notificationCenterDispatchDecisionPhaseFinished($this, $currentStatus, $nextStatus, $referenceDateTime);
            } catch (\Throwable $exception) {
                error_log('decision_lifecycle_completion_notification_failed: ' . $exception->getMessage());
            }
        }
        return $wasUpdated;
    }

    protected function applyAcceptedGovernanceActions()
    {
        if (!$this->isGovernanceWorkflow()) {
            History::recordDecisionCompletion($this);
            return;
        }
        try {
            $parameters = $this->getRootParametersArray();
            $changed = false;
            foreach ($this->getDecisionGroups(true) as $group) {
                if (isset($parameters['governance_participation_results'][(int)$group->getId()])) continue;
                $parameters['governance_participation_results'][(int)$group->getId()] = $this->getGovernanceParticipationQuota($group);
                $changed = true;
            }
            // Keep the closing quota and counts stable when organization settings change later.
            if ($changed && !$this->persistRootParametersArray($parameters)) throw new \RuntimeException('Unable to save participation quota results');
            \dbObject\DecisionGovernanceAction::applyAcceptedForDecision($this);
            \dbObject\DeferredProposal::applyAcceptedForDecision($this);
            History::recordDecisionCompletion($this);
        } catch (\Throwable $exception) {
            error_log('decision_governance_application_failed: ' . $exception->getMessage());
        }
    }

    public static function syncLifecycleStatusesForOrganization($organizationId, $referenceDateTime = null)
    {
        $organizationId = (int)$organizationId;
        if ($organizationId <= 0) {
            return 0;
        }

        $referenceDateTime = self::normalizeDateTimeValue($referenceDateTime);
        if (!$referenceDateTime instanceof \DateTimeInterface) {
            $referenceDateTime = new \DateTimeImmutable('now');
        }

        $rows = self::fetchAll(
            'SELECT *
             FROM `decision_process`
             WHERE `IDorganization` = :organization_id',
            [
                'organization_id' => $organizationId,
            ]
        );

        if (!is_array($rows) || count($rows) === 0) {
            return 0;
        }

        $updatedCount = 0;
        foreach ($rows as $row) {
            if (!is_array($row) || !isset($row['id'])) {
                continue;
            }

            $decision = new self();
            $decision->hydrateFromDatabaseRow($row, true);

            if ($decision->syncLifecycleStatus($referenceDateTime)) {
                $updatedCount++;
            }
        }

        return $updatedCount;
    }

    public static function getLifecycleNotificationCandidates($limit = 200)
    {
        $limit = max(1, min(1000, (int)$limit));
        $rows = self::fetchAll(
            'SELECT * FROM `decision_process`
             WHERE `status` IN (:scheduled_status, :consultation_status, :evaluation_status)
             ORDER BY `id` ASC
             LIMIT ' . $limit,
            [
                'scheduled_status' => self::STATUS_SCHEDULED,
                'consultation_status' => self::STATUS_CONSULTATION,
                'evaluation_status' => self::STATUS_EVALUATION,
            ]
        );
        $items = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            if (!is_array($row) || !isset($row['id'])) {
                continue;
            }
            $item = new self();
            $item->hydrateFromDatabaseRow($row, true);
            $items[] = $item;
        }
        return $items;
    }

    public function getMethodDefinition()
    {
        $primaryGroup = $this->getPrimaryGroup(false);
        if ($primaryGroup instanceof \dbObject\DecisionGroup) {
            return $primaryGroup->getMethodDefinition();
        }

        $catalog = self::getEvaluationMethodCatalog();
        $method = self::normalizeEvaluationMethod($this->get('evaluation_method'));
        return isset($catalog[$method]) ? $catalog[$method] : $catalog[self::METHOD_SIMPLE_VOTE];
    }

    public static function buildVisibilityEditorConfig($organizationId, $holonId = 0): array
    {
        $organizationId = (int)$organizationId;
        $holonId = (int)$holonId;
        $disabledTypes = array();
            $helpText = 'Les portées cercle et rôle suivent automatiquement l’espace de la décision.';

        if ($organizationId <= 0) {
            return array(
                'visibilityOptions' => self::getVisibilityTypeOptions(),
                'disabledTypes' => array(
                    \dbObject\ObjectVisibility::TYPE_ORGANIZATION => true,
                    \dbObject\ObjectVisibility::TYPE_CIRCLE => true,
                    \dbObject\ObjectVisibility::TYPE_ROLE => true,
                ),
                'helpText' => 'Contexte d’organisation manquant. Les portées d’organisation, cercle et rôle ne sont pas disponibles.',
            );
        }

        if ($holonId <= 0) {
            $disabledTypes[\dbObject\ObjectVisibility::TYPE_CIRCLE] = true;
            $disabledTypes[\dbObject\ObjectVisibility::TYPE_ROLE] = true;
            $helpText = 'Cette décision n’est pas liée à un espace. Les portées cercle et rôle ne sont pas disponibles.';
        } else {
            $holon = new \dbObject\Holon();
            if (
                !$holon->load($holonId)
                || !(bool)$holon->get('active')
                || !(bool)$holon->get('visible')
            ) {
                $disabledTypes[\dbObject\ObjectVisibility::TYPE_CIRCLE] = true;
                $disabledTypes[\dbObject\ObjectVisibility::TYPE_ROLE] = true;
            $helpText = 'L’espace de cette décision est introuvable. Les portées cercle et rôle ne sont pas disponibles.';
            } else {
                if ((int)$holon->get('IDtypeholon') !== 1) {
                    $disabledTypes[\dbObject\ObjectVisibility::TYPE_ROLE] = true;
                }

                if (
                    (int)$holon->get('IDtypeholon') !== 2
                    && (int)$holon->getContainingCircleId(false) <= 0
                ) {
                    $disabledTypes[\dbObject\ObjectVisibility::TYPE_CIRCLE] = true;
                }
            }
        }

        return array(
            'visibilityOptions' => self::getVisibilityTypeOptions(),
            'disabledTypes' => $disabledTypes,
            'helpText' => $helpText,
        );
    }

    protected function resolveVisibilityTargetHolonId($visibilityType): array
    {
        $visibilityType = self::normalizeVisibilityType($visibilityType);
        if (!\dbObject\ObjectVisibility::requiresHolonTarget($visibilityType)) {
            return array(
                'status' => true,
                'holonId' => null,
            );
        }

        $decisionHolonId = (int)$this->get('IDholon');
        if ($decisionHolonId <= 0) {
            return array(
                'status' => false,
                'text' => $visibilityType === \dbObject\ObjectVisibility::TYPE_ROLE
                    ? 'La visibilité « rôle » demande une décision liée à un rôle.'
                    : 'La visibilité « cercle » demande une décision liée à un cercle ou à un rôle.',
            );
        }

        $holon = new \dbObject\Holon();
        if (
            !$holon->load($decisionHolonId)
            || !(bool)$holon->get('active')
            || !(bool)$holon->get('visible')
        ) {
            return array(
                'status' => false,
                'text' => self::uiMessage('espace_de_la_decision_introuvable'),
            );
        }

        if ($visibilityType === \dbObject\ObjectVisibility::TYPE_ROLE) {
            if ((int)$holon->get('IDtypeholon') !== 1) {
                return array(
                    'status' => false,
                    'text' => self::uiMessage('la_visibilite_role_demande_une_decision_liee_a_un_role'),
                );
            }

            return array(
                'status' => true,
                'holonId' => (int)$holon->getId(),
            );
        }

        if ((int)$holon->get('IDtypeholon') === 2) {
            return array(
                'status' => true,
                'holonId' => (int)$holon->getId(),
            );
        }

        $circleId = (int)$holon->getContainingCircleId(false);
        if ($circleId <= 0) {
            return array(
                'status' => false,
                'text' => self::uiMessage('la_visibilite_cercle_demande_une_decision_placee_dans_un_cercle_ou_dans_un_role_de_cercle'),
            );
        }

        return array(
            'status' => true,
            'holonId' => $circleId,
        );
    }

    public function resolveVisibilityRuleInput($visibilityType): array
    {
        $organizationId = (int)$this->get('IDorganization');
        $visibilityType = self::normalizeVisibilityType($visibilityType);
        $editorConfig = self::buildVisibilityEditorConfig($organizationId, (int)$this->get('IDholon'));
        $disabledTypes = is_array($editorConfig['disabledTypes'] ?? null)
            ? $editorConfig['disabledTypes']
            : array();

        if (!empty($disabledTypes[$visibilityType])) {
            return array(
                'status' => false,
                'text' => trim((string)($editorConfig['helpText'] ?? 'Visibilité indisponible dans ce contexte.')),
            );
        }

        $targetHolonId = null;
        if (\dbObject\ObjectVisibility::requiresHolonTarget($visibilityType)) {
            $resolvedTarget = $this->resolveVisibilityTargetHolonId($visibilityType);
            if (($resolvedTarget['status'] ?? false) !== true) {
                return $resolvedTarget;
            }

            $targetHolonId = isset($resolvedTarget['holonId']) ? (int)$resolvedTarget['holonId'] : null;
        }

        return \dbObject\ObjectVisibility::resolveRuleInput($organizationId, $visibilityType, $targetHolonId);
    }

    public function getPrimaryVisibilityRuleRow()
    {
        $organizationId = (int)$this->get('IDorganization');
        $decisionId = (int)$this->getId();

        if ($decisionId > 0 && self::tableExists(\dbObject\ObjectVisibility::tableName())) {
            $ruleRow = \dbObject\ObjectVisibility::loadActiveRuleRow(
                self::getVisibilityObjectType(),
                $decisionId,
                $organizationId
            );
            if (is_array($ruleRow)) {
                return $ruleRow;
            }
        }

        $ruleRow = \dbObject\ObjectVisibility::buildFallbackRuleData($organizationId);
        $ruleRow['object_type'] = self::getVisibilityObjectType();
        $ruleRow['object_id'] = $decisionId;
        $ruleRow['visibility_type'] = self::normalizeVisibilityType($this->get('visibility_type'));

        if (\dbObject\ObjectVisibility::requiresHolonTarget($ruleRow['visibility_type'])) {
            $resolvedTarget = $this->resolveVisibilityTargetHolonId($ruleRow['visibility_type']);
            if (($resolvedTarget['status'] ?? false) === true) {
                $ruleRow['IDholon'] = isset($resolvedTarget['holonId']) ? (int)$resolvedTarget['holonId'] : null;
            }
        }

        return $ruleRow;
    }

    public function currentViewerCanAccessVisibility($organizationId = 0, $ruleRow = null): bool
    {
        $organizationId = (int)$organizationId > 0
            ? (int)$organizationId
            : (int)$this->get('IDorganization');
        if ($organizationId <= 0) {
            return false;
        }

        $viewerContext = \dbObject\ObjectVisibility::buildCurrentViewerContext($organizationId);
        return \dbObject\ObjectVisibility::viewerCanAccessRule(
            is_array($ruleRow) ? $ruleRow : $this->getPrimaryVisibilityRuleRow(),
            $viewerContext,
            array(
                'organizationId' => $organizationId,
                'ownerUserId' => (int)$this->get('IDuser'),
            )
        );
    }

    public function getVisibilityDisplayData($organizationId = 0, $ruleRow = null): array
    {
        $organizationId = (int)$organizationId > 0
            ? (int)$organizationId
            : (int)$this->get('IDorganization');
        $ruleRow = is_array($ruleRow) ? $ruleRow : $this->getPrimaryVisibilityRuleRow();
        $owner = new User();
        $ownerLabel = ($ruleRow['visibility_type'] ?? '') === ObjectVisibility::TYPE_SELF && $owner->load((int)$this->get('IDuser'))
            ? $owner->getScopedDisplayName($organizationId) : '';

        return \dbObject\ObjectVisibility::buildDisplayData(
            $ruleRow,
            $organizationId,
            ['ownerLabel' => $ownerLabel]
        );
    }

    public function getDecisionGroups($activeOnly = false)
    {
        $items = new \dbObject\ArrayDecisionGroup();
        $params = [
            'where' => [
                ['field' => 'IDdecision_process', 'value' => (int)$this->getId()],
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

    public function getPrimaryGroup($createIfMissing = false)
    {
        $group = \dbObject\DecisionGroup::findPrimaryByDecisionProcessId((int)$this->getId());
        if ($group instanceof \dbObject\DecisionGroup || !$createIfMissing) {
            return $group;
        }

        return $this->ensurePrimaryGroup();
    }

    protected function applyLegacyProcessFieldsToGroup(\dbObject\DecisionGroup $group, $preservePresentation = false)
    {
        $group->set('IDdecision_process', (int)$this->getId());
        $group->set('decision_type', self::normalizeDecisionType($this->get('decision_type')));
        $group->set('evaluation_method', self::normalizeEvaluationMethod($this->get('evaluation_method')));
        $currentGroupTitle = trim((string)$group->get('title'));
        if (!$preservePresentation || $currentGroupTitle === '') {
            $group->set('title', trim((string)$this->get('title')));
        }

        $groupParameters = DecisionGovernanceAction::normalizeState($group->get('parameters'));
        $processParameters = DecisionGovernanceAction::normalizeState($this->get('parameters'));
        if (isset($groupParameters['calendar_statuses'])) $processParameters['calendar_statuses'] = $groupParameters['calendar_statuses'];
        $group->set('parameters', $processParameters);
        $group->set('position', max(1, (int)$group->get('position')));
        $group->set('active', 1);
    }

    public function ensurePrimaryGroup()
    {
        if ((int)$this->getId() <= 0) {
            return null;
        }

        $group = $this->getPrimaryGroup(false);
        if ($group instanceof \dbObject\DecisionGroup) {
            return $group;
        }

        $group = new \dbObject\DecisionGroup();
        $group->set('position', 1);
        $this->applyLegacyProcessFieldsToGroup($group);
        $saveResult = $group->save();
        return !empty($saveResult['status']) ? $group : null;
    }

    public function deleteDecisionGroupsForManager(array $groupIds, int $userId): array
    {
        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            $row = self::fetchRow('SELECT * FROM decision_process WHERE id = :id FOR UPDATE', ['id' => (int)$this->getId()]);
            if (!$row) throw new \RuntimeException('decision_not_found');
            $this->hydrateFromDatabaseRow($row, true);
            $error = null;
            if (!$this->canUseManagementPermission('CAN_EDIT_DECISION', $userId)) {
                $error = ['status' => false, 'code' => 403, 'message' => self::uiMessage('acces_refuse')];
            } elseif ($this->hasEvaluationStarted() || $this->hasEvaluationResponses()) {
                $error = ['status' => false, 'code' => 409, 'message' => self::uiMessage('questions_suppression_verrouillee')];
            }
            $groups = $this->getDecisionGroups(false)->getArrayCopy();
            $groupIds = array_values(array_unique(array_map('intval', $groupIds)));
            $ownedIds = array_map(static fn($group) => (int)$group->getId(), $groups);
            $remaining = array_filter($groups, static fn($group) => !in_array((int)$group->getId(), $groupIds, true));
            if (!$error && array_diff($groupIds, $ownedIds)) {
                $error = ['status' => false, 'code' => 400, 'message' => self::uiMessage('question_suppression_invalide')];
            }
            if (!$error && !array_filter($remaining, static fn($group) => (int)$group->get('active') === 1)) {
                $error = ['status' => false, 'code' => 409, 'message' => self::uiMessage('derniere_question_protegee')];
            }
            if ($error) {
                if ($ownsTransaction) $pdo->rollBack();
                return $error;
            }
            foreach ($groups as $group) {
                if (!in_array((int)$group->getId(), $groupIds, true)) continue;
                foreach ($group->getProposals(false) as $proposal) {
                    $event = Event::findByDecisionProposal((int)$proposal->getId());
                    if ($event && !$event->delete()) throw new \RuntimeException('decision_question_calendar_delete_failed');
                }
                // Foreign keys remove every proposal, response and result belonging to this group.
                if (!$group->delete()) throw new \RuntimeException('decision_question_delete_failed');
            }
            $primary = $this->getPrimaryGroup(false);
            $parameters = $this->getRootParametersArray();
            $primaryParameters = DecisionGovernanceAction::normalizeState($primary->get('parameters'));
            $method = self::normalizeEvaluationMethod($primary->get('evaluation_method'));
            $parameters[$method] = $primaryParameters[$method] ?? [];
            $this->set('parameters', $parameters);
            $this->set('evaluation_method', $method);
            $this->set('decision_type', $primary->get('decision_type'));
            if (empty($this->save()['status'])) throw new \RuntimeException('decision_question_mirror_save_failed');
            if ($ownsTransaction) $pdo->commit();
            return ['status' => true];
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            error_log('decision_questions_delete_failed: ' . $exception->getMessage());
            return ['status' => false, 'code' => 500, 'message' => self::uiMessage('questions_suppression_echec')];
        }
    }

    public function buildNextDecisionGroupTitle()
    {
        $groups = $this->getDecisionGroups(false);
        return 'Bloc ' . (string)(count($groups) + 1);
    }

    public function addDecisionGroup($evaluationMethod, $decisionType = '', $title = '', $description = null)
    {
        if ((int)$this->getId() <= 0) {
            return null;
        }

        $group = new \dbObject\DecisionGroup();
        $group->set('IDdecision_process', (int)$this->getId());
        $group->set('decision_type', self::normalizeDecisionType($decisionType !== '' ? $decisionType : $this->get('decision_type')));
        $group->set('evaluation_method', self::normalizeEvaluationMethod($evaluationMethod));
        $group->set('title', trim((string)$title) !== '' ? trim((string)$title) : $this->buildNextDecisionGroupTitle());
        $group->set('description', $description);
        $group->set('parameters', []);
        $group->set('position', count($this->getDecisionGroups(false)) + 1);
        $group->set('active', 1);
        $saveResult = $group->save();
        return !empty($saveResult['status']) ? $group : null;
    }

    public function syncPrimaryGroupFromProcess()
    {
        if ((int)$this->getId() <= 0) {
            return false;
        }

        $group = $this->getPrimaryGroup(false);
        $preservePresentation = $group instanceof \dbObject\DecisionGroup;
        if (!$group instanceof \dbObject\DecisionGroup) {
            $group = new \dbObject\DecisionGroup();
            $group->set('position', 1);
            $preservePresentation = false;
        }

        $this->applyLegacyProcessFieldsToGroup($group, $preservePresentation);
        $saveResult = $group->save();
        return !empty($saveResult['status']);
    }

    public function getProposals($activeOnly = false)
    {
        $primaryGroup = $this->getPrimaryGroup(false);
        if ($primaryGroup instanceof \dbObject\DecisionGroup) {
            return $primaryGroup->getProposals($activeOnly);
        }

        $items = new \dbObject\ArrayDecisionProposal();
        $params = [
            'where' => [
                ['field' => 'IDdecision_process', 'value' => (int)$this->getId()],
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

    public function getParticipants($activeOnly = false)
    {
        $items = new \dbObject\ArrayDecisionParticipant();
        $params = [
            'where' => [
                ['field' => 'IDdecision_process', 'value' => (int)$this->getId()],
            ],
            'orderBy' => [
                ['field' => 'created_at', 'dir' => 'ASC'],
                ['field' => 'id', 'dir' => 'ASC'],
            ],
        ];

        if ($activeOnly) {
            $params['where'][] = ['field' => 'active', 'value' => 1];
        }

        $items->load($params);
        return $items;
    }

    public function getInvitations($activeOnly = false)
    {
        $items = new \dbObject\ArrayDecisionInvitation();
        $params = [
            'where' => [
                ['field' => 'resource_type', 'value' => \dbObject\DecisionInvitation::resourceType()],
                ['field' => 'resource_id', 'value' => (int)$this->getId()],
            ],
            'orderBy' => [
                ['field' => 'created_at', 'dir' => 'ASC'],
                ['field' => 'id', 'dir' => 'ASC'],
            ],
        ];

        if ($activeOnly) {
            $params['where'][] = ['field' => 'active', 'value' => 1];
        }

        $items->load($params);
        return $items;
    }

    public function getPublicSelfRegistrationParticipants($activeOnly = true)
    {
        $participants = [];
        foreach ($this->getParticipants((bool)$activeOnly) as $participant) {
            if (!($participant instanceof \dbObject\DecisionParticipant)) {
                continue;
            }

            $parameters = $participant->get('parameters');
            if (!is_array($parameters)) {
                $parameters = json_decode(trim((string)$parameters), true);
            }
            $parameters = is_array($parameters) ? $parameters : [];
            if (trim((string)($parameters['sync_source'] ?? '')) !== 'public_opt_in') {
                continue;
            }

            $participantStatus = \dbObject\DecisionParticipant::normalizeStatus($participant->get('status'));
            if (in_array($participantStatus, [
                \dbObject\DecisionParticipant::STATUS_DECLINED,
                \dbObject\DecisionParticipant::STATUS_REVOKED,
            ], true)) {
                continue;
            }

            if ($activeOnly && (int)$participant->get('active') !== 1) {
                continue;
            }

            $participants[] = $participant;
        }

        return $participants;
    }

    public function getResponses($status = '')
    {
        $primaryGroup = $this->getPrimaryGroup(false);
        if ($primaryGroup instanceof \dbObject\DecisionGroup) {
            return $primaryGroup->getResponses($status);
        }

        $items = new \dbObject\ArrayDecisionResponse();
        $params = [
            'where' => [
                ['field' => 'IDdecision_process', 'value' => (int)$this->getId()],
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

    public function getPendingEvaluationGroupIdForParticipant(DecisionParticipant $participant): ?int
    {
        if (
            (int)$participant->get('IDdecision_process') !== (int)$this->getId()
            || (int)$participant->get('active') !== 1
            || in_array(DecisionParticipant::normalizeStatus($participant->get('status')), [
                DecisionParticipant::STATUS_DECLINED,
                DecisionParticipant::STATUS_REVOKED,
            ], true)
            || self::normalizeStatus($this->get('status')) !== self::STATUS_EVALUATION
            || !$this->isParticipationOpen()
        ) {
            return null;
        }

        foreach ($this->getDecisionGroups(true) as $group) {
            if (!$group instanceof DecisionGroup || $group->get('evaluation_method') === self::METHOD_CONSULTATION_ONLY) {
                continue;
            }
            $hasSubmittedResponse = false;
            foreach ($group->getResponses() as $response) {
                if (
                    $response instanceof DecisionResponse
                    && (int)$response->get('IDdecision_participant') === (int)$participant->getId()
                    && DecisionResponse::normalizeStatus($response->get('status')) === DecisionResponse::STATUS_SUBMITTED
                ) {
                    $hasSubmittedResponse = true;
                    break;
                }
            }
            if (!$hasSubmittedResponse) {
                return (int)$group->getId();
            }
        }

        return null;
    }

    public function getParticipationIndicatorForUser(int $userId, string $email = ''): string
    {
        $status = $this->resolveAutomaticStatus();
        if ($userId <= 0 || !in_array($status, [self::STATUS_CONSULTATION, self::STATUS_EVALUATION], true)) {
            return '';
        }

        $participant = DecisionParticipant::findByDecisionAndUser((int)$this->getId(), $userId);
        if ((!$participant || (int)$participant->get('active') !== 1) && trim($email) !== '') {
            $participant = DecisionParticipant::findByDecisionAndEmail((int)$this->getId(), $email);
        }
        if (!$participant || (int)$participant->get('active') !== 1 || in_array(
            DecisionParticipant::normalizeStatus($participant->get('status')),
            [DecisionParticipant::STATUS_DECLINED, DecisionParticipant::STATUS_REVOKED],
            true
        )) {
            return '';
        }

        if ($status === self::STATUS_CONSULTATION) {
            return $this->isConsultationOpen() ? 'elaboration' : '';
        }

        if (!$this->isParticipationOpen()) {
            return '';
        }
        if ($this->getPendingEvaluationGroupIdForParticipant($participant) !== null) {
            return 'pending';
        }
        // A consultation-only group does not require a ballot and cannot be marked as answered.
        foreach ($this->getDecisionGroups(true) as $group) {
            if ($group instanceof DecisionGroup && $group->get('evaluation_method') !== self::METHOD_CONSULTATION_ONLY) {
                return 'submitted';
            }
        }
        return '';
    }

    public function getResult()
    {
        $primaryGroup = $this->getPrimaryGroup(false);
        if ($primaryGroup instanceof \dbObject\DecisionGroup) {
            return $primaryGroup->getResult();
        }

        return \dbObject\DecisionResult::findByDecisionProcessId((int)$this->getId());
    }

    public static function normalizeDateTimeValue($value)
    {
        if ($value instanceof \DateTimeInterface) {
            return $value;
        }

        $value = trim((string)$value);
        if ($value === '') {
            return null;
        }

        try {
            return new \DateTimeImmutable($value);
        } catch (\Throwable $exception) {
            return null;
        }
    }

    public static function getManualEvaluationStartConflict($status, $evaluationStartAt, $referenceDateTime = null)
    {
        if (self::normalizeStatus($status) !== self::STATUS_EVALUATION) {
            return null;
        }

        $referenceDateTime = self::normalizeDateTimeValue($referenceDateTime);
        if (!$referenceDateTime instanceof \DateTimeInterface) {
            $referenceDateTime = new \DateTimeImmutable('now');
        }

        $evaluationStartAt = self::normalizeDateTimeValue($evaluationStartAt);
        if (!$evaluationStartAt instanceof \DateTimeInterface || $evaluationStartAt > $referenceDateTime) {
            return $evaluationStartAt;
        }

        return null;
    }

    public static function getManualConsultationStartConflict($status, $consultationStartAt, $referenceDateTime = null)
    {
        if (self::normalizeStatus($status) !== self::STATUS_CONSULTATION) {
            return null;
        }

        $referenceDateTime = self::normalizeDateTimeValue($referenceDateTime);
        if (!$referenceDateTime instanceof \DateTimeInterface) {
            $referenceDateTime = new \DateTimeImmutable('now');
        }

        $consultationStartAt = self::normalizeDateTimeValue($consultationStartAt);
        if (!$consultationStartAt instanceof \DateTimeInterface || $consultationStartAt > $referenceDateTime) {
            return $consultationStartAt;
        }

        return null;
    }

    public function getSubmittedResponseCount()
    {
        return (int)self::fetchValue(
            'SELECT COUNT(*)
             FROM `decision_response`
             WHERE `IDdecision_process` = :decision_process_id
               AND (
                    `status` = :submitted_status
                    OR `submitted_at` IS NOT NULL
               )',
            [
                'decision_process_id' => (int)$this->getId(),
                'submitted_status' => \dbObject\DecisionResponse::STATUS_SUBMITTED,
            ]
        );
    }

    public function hasEvaluationResponses(): bool
    {
        return (int)self::fetchValue('SELECT COUNT(*) FROM `decision_response` WHERE `IDdecision_process` = :decision_id',
            ['decision_id' => (int)$this->getId()]) > 0;
    }

    public function canInterruptEvaluation(): bool
    {
        return (int)$this->getId() > 0 && $this->resolveAutomaticStatus() === self::STATUS_EVALUATION
            && !$this->hasEvaluationResponses();
    }

    public function canFinishEvaluationNow(): bool
    {
        if ((int)$this->getId() <= 0 || $this->resolveAutomaticStatus() !== self::STATUS_EVALUATION) return false;
        $required = [];
        foreach ($this->getParticipants(true) as $participant) {
            if (!in_array($participant->get('status'), [DecisionParticipant::STATUS_DECLINED, DecisionParticipant::STATUS_REVOKED], true)) {
                $required[(int)$participant->getId()] = true;
            }
        }
        if (!$required) return false;
        $hasVotingGroup = false;
        foreach ($this->getDecisionGroups(true) as $group) {
            if ($group->get('evaluation_method') === self::METHOD_CONSULTATION_ONLY) continue;
            $hasVotingGroup = true;
            $answered = [];
            foreach ($group->getResponses(DecisionResponse::STATUS_SUBMITTED) as $response) {
                $answered[(int)$response->get('IDdecision_participant')] = true;
            }
            if (array_diff_key($required, $answered)) return false;
        }
        return $hasVotingGroup;
    }

    public function finishEvaluationNowForManager(int $userId): array
    {
        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            $row = self::fetchRow('SELECT * FROM decision_process WHERE id = :id FOR UPDATE', ['id' => (int)$this->getId()]);
            if (!$row) throw new \RuntimeException('decision_not_found');
            $this->hydrateFromDatabaseRow($row, true);
            if (!$this->canUseManagementPermission('CAN_EDIT_DECISION', $userId)) {
                if ($ownsTransaction) $pdo->rollBack();
                return ['status' => false, 'code' => 403, 'message' => self::uiMessage('acces_refuse')];
            }
            if (empty($this->syncParticipantsFromInvitations(true)['status'])) throw new \RuntimeException('decision_participants_sync_failed');
            if (!$this->canFinishEvaluationNow()) {
                if ($ownsTransaction) $pdo->rollBack();
                return ['status' => false, 'code' => 409, 'message' => self::uiMessage('evaluation_cloture_incomplete')];
            }
            $now = new \DateTimeImmutable('now');
            $this->set('evaluation_end_at', $now);
            if (empty($this->save()['status']) || !$this->syncLifecycleStatus($now)) throw new \RuntimeException('decision_evaluation_finish_failed');
            if ($ownsTransaction) $pdo->commit();
            return ['status' => true, 'action' => 'finish_evaluation', 'message' => self::uiMessage('evaluation_cloturee')];
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            error_log('decision_evaluation_finish_failed: ' . $exception->getMessage());
            return ['status' => false, 'code' => 500, 'message' => self::uiMessage('evaluation_cloture_echec')];
        }
    }

    protected function isInterruptedEvaluationDraft(): bool
    {
        // Keep the old elaboration dates without reopening that phase after interruption.
        // A new start date or an explicit status change resumes normal scheduling.
        $interruption = $this->getRootParametersArray()['evaluation_interruption'] ?? null;
        $consultationStart = self::normalizeDateTimeValue($this->get('consultation_start_at'));
        return is_array($interruption) && self::normalizeStatus($this->get('status')) === self::STATUS_DRAFT
            && self::normalizeDateTimeValue($this->get('evaluation_start_at')) === null
            && ($interruption['consultation_start_at'] ?? '') === ($consultationStart ? $consultationStart->format('Y-m-d H:i:s') : '');
    }

    public function interruptEvaluationForManager(int $userId): array
    {
        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            // Ballot writes acquire this same lock before saving any partial or complete response.
            $row = self::fetchRow('SELECT * FROM `decision_process` WHERE `id` = :id FOR UPDATE', ['id' => (int)$this->getId()]);
            if (!$row) throw new \RuntimeException('decision_not_found');
            $this->hydrateFromDatabaseRow($row, true);
            if (!$this->canUseManagementPermission('CAN_EDIT_DECISION', $userId)) {
                if ($ownsTransaction) $pdo->rollBack();
                return ['status' => false, 'code' => 403, 'message' => self::uiMessage('acces_refuse')];
            }
            if (!$this->canInterruptEvaluation()) {
                if ($ownsTransaction) $pdo->rollBack();
                return ['status' => false, 'code' => 409, 'message' => self::uiMessage('interruption_impossible')];
            }
            $parameters = $this->getRootParametersArray();
            $consultationStart = self::normalizeDateTimeValue($this->get('consultation_start_at'));
            $parameters['evaluation_interruption'] = ['consultation_start_at' => $consultationStart ? $consultationStart->format('Y-m-d H:i:s') : ''];
            $this->set('parameters', $parameters);
            $this->set('evaluation_start_at', null);
            $this->set('status', self::STATUS_DRAFT);
            if (empty($this->save()['status'])) throw new \RuntimeException('decision_interruption_save_failed');
            if ($ownsTransaction) $pdo->commit();
            return ['status' => true, 'action' => 'interrupt', 'message' => self::uiMessage('scrutin_interrompu')];
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            error_log('decision_interruption_failed: ' . $exception->getMessage());
            return ['status' => false, 'code' => 500, 'message' => self::uiMessage('interruption_echec')];
        }
    }

    protected static function truncateCompactEmbedSummary(string $value, int $maximumLength = 420): string
    {
        $value = trim(strip_tags($value));
        $value = preg_replace('/\s+/u', ' ', $value);
        $value = trim(is_string($value) ? $value : '');
        if ($value === '') {
            return '';
        }

        $sentences = preg_split('/(?<=[.!?])\s+/u', $value) ?: array($value);
        if (count($sentences) > 3) {
            $value = trim(implode(' ', array_slice($sentences, 0, 3))) . '...';
        }

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($value, 'UTF-8') > $maximumLength) {
                return rtrim(mb_substr($value, 0, max(1, $maximumLength - 3), 'UTF-8')) . '...';
            }
        } elseif (strlen($value) > $maximumLength) {
            return rtrim(substr($value, 0, max(1, $maximumLength - 3))) . '...';
        }

        return $value;
    }

    protected static function normalizeCompactEmbedResponseParameters($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode(trim((string)$value), true);
        return is_array($decoded) ? $decoded : array();
    }

    protected function getCompactEmbedComputedResult(): string
    {
        $method = self::normalizeEvaluationMethod($this->get('evaluation_method'));
        $items = array();

        foreach ($this->getResponses(\dbObject\DecisionResponse::STATUS_SUBMITTED) as $response) {
            if (!($response instanceof \dbObject\DecisionResponse)) {
                continue;
            }

            $parameters = self::normalizeCompactEmbedResponseParameters($response->get('parameters'));
            $items[] = is_array($parameters[$method] ?? null) ? $parameters[$method] : array();
        }

        if (count($items) === 0) {
            return '';
        }

        if ($method === self::METHOD_SIMPLE_VOTE) {
            $votes = array();
            foreach ($items as $item) {
                $titles = is_array($item['selected_titles'] ?? null)
                    ? $item['selected_titles']
                    : array($item['selected_title'] ?? '');
                foreach ($titles as $title) {
                    $title = trim((string)$title);
                    if ($title !== '') {
                        $votes[$title] = (int)($votes[$title] ?? 0) + 1;
                    }
                }
            }

            arsort($votes, SORT_NUMERIC);
            $title = trim((string)array_key_first($votes));
            if ($title !== '') {
                return 'En tete : ' . $title . ' (' . (string)$votes[$title] . ' voix).';
            }
        }

        $firstProposalResults = array();
        foreach ($items as $item) {
            $details = is_array($item['details'] ?? null) ? $item['details'] : array();
            foreach ($details as $detail) {
                if (!is_array($detail)) {
                    continue;
                }

                $title = trim((string)($detail['title'] ?? ''));
                if ($title === '') {
                    continue;
                }

                if (!isset($firstProposalResults[$title])) {
                    $firstProposalResults[$title] = array();
                }

                $value = $method === self::METHOD_CONSENT
                    ? trim((string)($detail['choice'] ?? ''))
                    : trim((string)($detail['mention'] ?? ''));
                if ($value !== '') {
                    $firstProposalResults[$title][$value] = (int)($firstProposalResults[$title][$value] ?? 0) + 1;
                }
            }
        }

        $title = trim((string)array_key_first($firstProposalResults));
        $resultValues = is_array($firstProposalResults[$title] ?? null) ? $firstProposalResults[$title] : array();
        if ($title === '' || count($resultValues) === 0) {
            return '';
        }

        arsort($resultValues, SORT_NUMERIC);
        $value = trim((string)array_key_first($resultValues));
        if ($value === '') {
            return '';
        }

        if ($method === self::METHOD_CONSENT) {
            $labels = array(
                'favor' => 'pour',
                'no_objection' => 'sans objection',
                'objection' => 'objection',
            );
            return $title . ' : ' . (string)($resultValues[$value] ?? 0) . ' ' . (string)($labels[$value] ?? $value) . '.';
        }

        return $title . ' : ' . $value . '.';
    }

    public function getCompactEmbedSummary(): string
    {
        $status = $this->resolveAutomaticStatus();
        if (in_array($status, [self::STATUS_RESULTS, self::STATUS_ARCHIVED], true)) {
            $result = $this->getResult();
            $summary = $result instanceof \dbObject\DecisionResult
                ? self::truncateCompactEmbedSummary((string)$result->get('summary'))
                : '';

            if ($summary === '') {
                $summary = self::truncateCompactEmbedSummary($this->getCompactEmbedComputedResult());
            }

            return $summary !== '' ? $summary : self::uiMessage('copy.resultats_disponibles');
        }

        $participantCount = 0;
        foreach ($this->getParticipants(true) as $participant) {
            if (!($participant instanceof \dbObject\DecisionParticipant)) {
                continue;
            }

            $participantStatus = \dbObject\DecisionParticipant::normalizeStatus($participant->get('status'));
            if (in_array($participantStatus, [
                \dbObject\DecisionParticipant::STATUS_DECLINED,
                \dbObject\DecisionParticipant::STATUS_REVOKED,
            ], true)) {
                continue;
            }

            $participantCount++;
        }

        if ($participantCount <= 0) {
            return $this->isParticipationOpen()
                ? 'Participation ouverte.'
                : 'Participation a venir.';
        }

        $submittedParticipantCount = count($this->getSubmittedResponseParticipantIds());
        return (string)$submittedParticipantCount . '/' . (string)$participantCount . ' participations.';
    }

    public function hasSubmittedResponses()
    {
        return $this->getSubmittedResponseCount() > 0;
    }

    public function hasProposalsFromOtherPeople()
    {
        $decisionId = (int)$this->getId();
        $ownerUserId = (int)$this->get('IDuser');
        if ($decisionId <= 0) {
            return false;
        }

        return (int)self::fetchValue(
            'SELECT COUNT(*)
             FROM `decision_proposal`
             WHERE `IDdecision_process` = :decision_process_id
               AND (
                    `IDuser_author` IS NULL
                    OR `IDuser_author` != :owner_user_id
               )',
            [
                'decision_process_id' => $decisionId,
                'owner_user_id' => $ownerUserId,
            ]
        ) > 0;
    }

    public function hasProposalDiscussionMessages()
    {
        $decisionId = (int)$this->getId();
        $organizationId = (int)$this->get('IDorganization');
        if ($decisionId <= 0 || $organizationId <= 0) {
            return false;
        }

        return (int)self::fetchValue(
            'SELECT COUNT(*)
             FROM `chat_message` message
             INNER JOIN `chat_thread` thread ON thread.`id` = message.`IDchat_thread`
             INNER JOIN `decision_proposal` proposal ON proposal.`id` = thread.`subject_id`
             WHERE proposal.`IDdecision_process` = :decision_process_id
               AND thread.`IDorganization` = :organization_id
               AND thread.`subject_type` = :subject_type
               AND message.`message_type` = :message_type',
            [
                'decision_process_id' => $decisionId,
                'organization_id' => $organizationId,
                'subject_type' => \dbObject\ChatThread::SUBJECT_DECISION_PROPOSAL,
                'message_type' => \dbObject\ChatMessage::TYPE_USER,
            ]
        ) > 0;
    }

    public function hasParticipationPreventingNamedVote()
    {
        return $this->hasEvaluationResponses();
    }

    public function canEnableNamedVote($referenceDateTime = null)
    {
        if ((int)$this->getId() <= 0) {
            return true;
        }

        if ($this->hasEvaluationStarted($referenceDateTime)) {
            return false;
        }

        return !$this->hasParticipationPreventingNamedVote();
    }

    public function resolveManagerCloseAction()
    {
        return $this->hasSubmittedResponses() ? 'archive' : 'delete';
    }

    public function archiveForManager($referenceDateTime = null)
    {
        if ((int)$this->getId() <= 0) {
            return [
                'status' => false,
                'action' => 'archive',
                'message' => self::uiMessage('prise_de_decision_introuvable'),
            ];
        }

        $referenceDateTime = self::normalizeDateTimeValue($referenceDateTime);
        if (!$referenceDateTime instanceof \DateTimeInterface) {
            $referenceDateTime = new \DateTimeImmutable('now');
        }

        $pdo = self::getPdo();
        if (!$pdo) {
            return [
                'status' => false,
                'action' => 'archive',
                'message' => self::uiMessage('connexion_a_la_base_impossible'),
            ];
        }

        try {
            $startedTransaction = !$pdo->inTransaction();
            if ($startedTransaction) {
                $pdo->beginTransaction();
            }

            $this->set('status', self::STATUS_ARCHIVED);
            $this->set('archived_at', $referenceDateTime);
            $saveResult = $this->save();
            if (!is_array($saveResult) || empty($saveResult['status'])) {
                throw new \RuntimeException('decision_archive_save_failed');
            }

            $resultUpdate = self::execute(
                'UPDATE `decision_result`
                 SET `status` = :archived_status
                 WHERE `IDdecision_process` = :decision_process_id
                   AND `status` != :current_status',
                [
                    'archived_status' => \dbObject\DecisionResult::STATUS_ARCHIVED,
                    'current_status' => \dbObject\DecisionResult::STATUS_ARCHIVED,
                    'decision_process_id' => (int)$this->getId(),
                ]
            );
            if ($resultUpdate === false) {
                throw new \RuntimeException('decision_archive_result_update_failed');
            }

            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->commit();
            }

            return [
                'status' => true,
                'action' => 'archive',
                'message' => self::uiMessage('prise_de_decision_archivee'),
            ];
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return [
                'status' => false,
                'action' => 'archive',
                'message' => self::uiMessage('impossible_d_archiver_cette_prise_de_decision_pour_le_moment'),
            ];
        }
    }

    public function deleteWithRelations()
    {
        if ((int)$this->getId() <= 0) {
            return [
                'status' => false,
                'action' => 'delete',
                'message' => self::uiMessage('prise_de_decision_introuvable'),
            ];
        }

        $pdo = self::getPdo();
        if (!$pdo) {
            return [
                'status' => false,
                'action' => 'delete',
                'message' => self::uiMessage('connexion_a_la_base_impossible'),
            ];
        }

        $decisionId = (int)$this->getId();

        try {
            $startedTransaction = !$pdo->inTransaction();
            if ($startedTransaction) {
                $pdo->beginTransaction();
            }

            if (empty($this->syncProposalCalendarEvents(true)['status'])) {
                throw new \RuntimeException('decision_calendar_cancellation_failed');
            }
            $deleteQueries = [
                'DELETE FROM `decision_result` WHERE `IDdecision_process` = :decision_process_id',
                'DELETE FROM `decision_response` WHERE `IDdecision_process` = :decision_process_id',
                'DELETE FROM `decision_participant` WHERE `IDdecision_process` = :decision_process_id',
                "DELETE FROM `resource_invitation` WHERE `resource_type` = 'decision_process' AND `resource_id` = :decision_process_id",
                'DELETE FROM `decision_proposal` WHERE `IDdecision_process` = :decision_process_id',
                'DELETE FROM `decision_group` WHERE `IDdecision_process` = :decision_process_id',
                "DELETE FROM `object_visibility` WHERE `object_type` IN ('decision_process', 'decision_process_edit') AND `object_id` = :decision_process_id",
            ];

            foreach ($deleteQueries as $query) {
                $deleteResult = self::execute($query, [
                    'decision_process_id' => $decisionId,
                ]);
                if ($deleteResult === false) {
                    throw new \RuntimeException('decision_related_delete_failed');
                }
            }

            if (!parent::delete()) {
                throw new \RuntimeException('decision_delete_failed');
            }

            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->commit();
            }

            return [
                'status' => true,
                'action' => 'delete',
                'message' => self::uiMessage('prise_de_decision_supprimee'),
            ];
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return [
                'status' => false,
                'action' => 'delete',
                'message' => self::uiMessage('impossible_de_supprimer_cette_prise_de_decision_pour_le_moment'),
            ];
        }
    }

    public function closeForManager($referenceDateTime = null)
    {
        $action = $this->resolveManagerCloseAction();
        if ($action === 'archive') {
            return $this->archiveForManager($referenceDateTime);
        }

        return $this->deleteWithRelations();
    }

    public function hasExplicitInvitations()
    {
        return (int)self::fetchValue(
            'SELECT COUNT(*)
             FROM `resource_invitation`
             WHERE `resource_type` = :resource_type
               AND `resource_id` = :decision_process_id
               AND `active` = 1
               AND `status` != :revoked_status',
            [
                'decision_process_id' => (int)$this->getId(),
                'resource_type' => \dbObject\DecisionInvitation::resourceType(),
                'revoked_status' => \dbObject\DecisionInvitation::STATUS_REVOKED,
            ]
        ) > 0;
    }

    protected function getRootParametersArray()
    {
        $parameters = $this->get('parameters');
        if (is_array($parameters)) {
            return $parameters;
        }

        $parameters = trim((string)$parameters);
        if ($parameters === '') {
            return [];
        }

        $decoded = json_decode($parameters, true);
        return is_array($decoded) ? $decoded : [];
    }

    protected function persistRootParametersArray(array $parameters)
    {
        $this->set('parameters', $parameters);
        $saveResult = $this->save();
        return is_array($saveResult) && !empty($saveResult['status']);
    }

    public function hasOwnerIntermediateResultsAccess(): bool
    {
        $parameters = $this->getRootParametersArray();
        return !empty($parameters['owner_intermediate_results_access']);
    }

    public static function mergeOwnerIntermediateResultsAccessParameter($parameters, $enabled): array
    {
        if (!is_array($parameters)) {
            $decoded = json_decode(trim((string)$parameters), true);
            $parameters = is_array($decoded) ? $decoded : [];
        }

        $parameters['owner_intermediate_results_access'] = !empty($enabled) ? 1 : 0;
        return $parameters;
    }

    public function hasParticipantIntermediateResultsAccess(): bool
    {
        $parameters = $this->getRootParametersArray();
        return !empty($parameters['participant_intermediate_results_access']);
    }

    public static function mergeParticipantIntermediateResultsAccessParameter($parameters, $enabled): array
    {
        if (!is_array($parameters)) {
            $decoded = json_decode(trim((string)$parameters), true);
            $parameters = is_array($decoded) ? $decoded : [];
        }

        $parameters['participant_intermediate_results_access'] = !empty($enabled) ? 1 : 0;
        return $parameters;
    }

    public function areParticipantResponsesEditable(): bool
    {
        $parameters = $this->getRootParametersArray();
        return !array_key_exists('participant_responses_editable', $parameters)
            || !empty($parameters['participant_responses_editable']);
    }

    public static function mergeParticipantResponsesEditableParameter($parameters, $enabled): array
    {
        if (!is_array($parameters)) {
            $decoded = json_decode(trim((string)$parameters), true);
            $parameters = is_array($decoded) ? $decoded : [];
        }

        $parameters['participant_responses_editable'] = !empty($enabled) ? 1 : 0;
        return $parameters;
    }

    public function getPublicAccessSettings()
    {
        $parameters = $this->getRootParametersArray();
        $settings = $parameters['decision_public_access'] ?? [];
        if (!is_array($settings)) {
            $settings = [];
        }

        return [
            'allow_self_registration' => !empty($settings['allow_self_registration']),
        ];
    }

    public function isPublicSelfRegistrationEnabled()
    {
        $settings = $this->getPublicAccessSettings();
        return !empty($settings['allow_self_registration']);
    }

    public function savePublicAccessSettings(array $settings)
    {
        $parameters = $this->getRootParametersArray();
        $parameters['decision_public_access'] = [
            'allow_self_registration' => !empty($settings['allow_self_registration']) ? 1 : 0,
        ];

        return $this->persistRootParametersArray($parameters);
    }

    public function setPublicSelfRegistrationEnabled($enabled)
    {
        return $this->savePublicAccessSettings([
            'allow_self_registration' => !empty($enabled),
        ]);
    }

    protected function findActiveOrganizationMemberByEmail($email)
    {
        $organizationId = (int)$this->get('IDorganization');
        $email = trim(mb_strtolower((string)$email, 'UTF-8'));
        if ($organizationId <= 0 || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        $row = self::fetchRow(
            "SELECT
                uo.`IDuser` AS `user_id`,
                COALESCE(NULLIF(uo.`email`, ''), u.`email`) AS `scoped_email`,
                TRIM(CONCAT(COALESCE(u.`firstname`, ''), ' ', COALESCE(u.`lastname`, ''))) AS `display_name`,
                u.`username` AS `username`
             FROM `user_organization` uo
             INNER JOIN `user` u ON u.`id` = uo.`IDuser`
             WHERE uo.`IDorganization` = :organization_id
               AND uo.`active` = 1
               AND (
                    LOWER(NULLIF(uo.`email`, '')) = :scoped_email
                    OR LOWER(u.`email`) = :user_email
               )
             ORDER BY uo.`id` DESC
             LIMIT 1",
            [
                'organization_id' => $organizationId,
                'scoped_email' => $email,
                'user_email' => $email,
            ]
        );

        if (!is_array($row) || (int)($row['user_id'] ?? 0) <= 0) {
            return null;
        }

        $displayName = trim((string)($row['display_name'] ?? ''));
        if ($displayName === '') {
            $displayName = trim((string)($row['username'] ?? ''));
        }
        if ($displayName === '') {
            $displayName = trim((string)($row['scoped_email'] ?? ''));
        }

        return [
            'user_id' => (int)$row['user_id'],
            'email' => trim((string)($row['scoped_email'] ?? '')),
            'display_name' => $displayName,
        ];
    }

    public function getOrganizationObject()
    {
        $organizationId = (int)$this->get('IDorganization');
        if ($organizationId <= 0) {
            return null;
        }

        $organization = new \dbObject\Organization();
        return $organization->load($organizationId) ? $organization : null;
    }

    protected function getInvitationHolonMemberUserIds(array $holonIds): array
    {
        $organizationId = (int)$this->get('IDorganization');
        $organization = $this->getOrganizationObject();
        if ($organizationId <= 0 || !$organization) {
            return [];
        }

        $userIds = [];
        foreach (array_unique(array_map('intval', $holonIds)) as $holonId) {
            $holon = new \dbObject\Holon();
            if ($holonId <= 0 || !$holon->load($holonId) || !$organization->containsHolon($holon)
                || !(bool)$holon->get('active') || !(bool)$holon->get('visible')) {
                continue;
            }

            $memberIds = self::memoizeRead(['invitation_members', $organizationId, $holonId], static function () use ($holon, $organizationId) {
                if ($holon->isOrganizationHolon()) {
                    $memberships = new \dbObject\ArrayUserOrganization();
                    $memberships->loadActiveForOrganization($organizationId);
                    return array_map(static fn($membership) => (int)$membership->get('IDuser'), $memberships->getArrayCopy());
                }
                // Includes descendant roles and calculated link-role membership.
                return $holon->getAssociatedMemberUserIds([
                    'organizationId' => $organizationId,
                    'skipPermissionFilter' => true,
                    'activeOnly' => true,
                ]);
            });
            foreach ($memberIds as $userId) {
                if ((int)$userId > 0) $userIds[(int)$userId] = (int)$userId;
            }
        }
        return array_values($userIds);
    }

    public function getInvitationRecipientParticipants(bool $includeOwner = false): array
    {
        $participants = [];
        foreach ($this->getParticipants(true) as $participant) {
            $parameters = DecisionGovernanceAction::normalizeState($participant->get('parameters'));
            if (($parameters['sync_source'] ?? '') === 'public_opt_in') continue;
            if (!$includeOwner && (int)$this->get('IDuser') > 0 && (int)$participant->get('IDuser') === (int)$this->get('IDuser')) continue;
            $participants[] = $participant;
        }
        return $participants;
    }

    public function getInvitationRecipientCount($includeOwner = false)
    {
        if (in_array($this->resolveAutomaticStatus(), [self::STATUS_RESULTS, self::STATUS_ARCHIVED], true)) {
            return count($this->getInvitationRecipientParticipants((bool)$includeOwner));
        }
        $organizationId = (int)$this->get('IDorganization');
        $ownerUserId = (int)$this->get('IDuser');
        $userIds = [];
        $emails = [];
        $holonIds = [];
        $activeInvitations = [];

        foreach ($this->getInvitations(true) as $invitation) {
            if (!($invitation instanceof \dbObject\DecisionInvitation)) {
                continue;
            }

            if (\dbObject\DecisionInvitation::normalizeStatus($invitation->get('status')) === \dbObject\DecisionInvitation::STATUS_REVOKED) {
                continue;
            }

            $activeInvitations[] = $invitation;
        }

        if (count($activeInvitations) === 0) {
            $defaultHolonId = (int)$this->get('IDholon');
            if ($defaultHolonId > 0) {
                $holonIds[] = $defaultHolonId;
            }
        } else {
            foreach ($activeInvitations as $invitation) {
                $type = \dbObject\DecisionInvitation::normalizeType($invitation->get('invitation_type'));
                if ($type === \dbObject\DecisionInvitation::TYPE_HOLON) {
                    $holonId = (int)$invitation->get('IDholon');
                    if ($holonId > 0) {
                        $holonIds[] = $holonId;
                    }
                    continue;
                }

                if ($type === \dbObject\DecisionInvitation::TYPE_USER) {
                    $userId = (int)$invitation->get('IDuser');
                    if ($userId > 0) {
                        $userIds[$userId] = true;
                    }
                    continue;
                }

                $email = mb_strtolower(trim((string)$invitation->get('email')), 'UTF-8');
                if ($email !== '') {
                    $emails[$email] = true;
                }
            }
        }

        $holonIds = array_values(array_unique(array_filter(array_map('intval', $holonIds), static function ($holonId) {
            return $holonId > 0;
        })));

        if (count($holonIds) > 0) {
            foreach ($this->getInvitationHolonMemberUserIds($holonIds) as $userId) {
                $userIds[$userId] = true;
            }
        } elseif (count($activeInvitations) === 0 && $organizationId > 0) {
            $organizationMembers = new \dbObject\ArrayUserOrganization();
            $organizationMembers->loadActiveForOrganization($organizationId);
            foreach ($organizationMembers as $membership) {
                $userId = (int)$membership->get('IDuser');
                if ($userId > 0) {
                    $userIds[$userId] = true;
                }
            }
        }

        if (!$includeOwner && $ownerUserId > 0) {
            unset($userIds[$ownerUserId]);
        }

        return count($userIds) + count($emails);
    }

    public function getHolonObject()
    {
        $holonId = (int)$this->get('IDholon');
        if ($holonId <= 0) {
            return null;
        }

        $holon = new \dbObject\Holon();
        return $holon->load($holonId) ? $holon : null;
    }

    public function getAccessUrl($intent = 'view')
    {
        $organization = $this->getOrganizationObject();
        $organizationId = (int)$this->get('IDorganization');
        $path = '/omo/api/decision/edit.php?' . http_build_query([
            'oid' => $organizationId,
            'cid' => (int)$this->get('IDholon'),
            'id' => (int)$this->getId(),
            'method' => self::normalizeEvaluationMethod($this->get('evaluation_method')),
            'intent' => trim((string)$intent) !== '' ? trim((string)$intent) : 'view',
        ]);

        $targetHost = \commonGetRequestHost();
        if ($organization) {
            $shortname = trim((string)$organization->get('shortname'));
            if (\commonUseOrganizationSubdomains() && $shortname !== '') {
                $targetHost = \commonBuildOrganizationHost($shortname, \commonGetRootHost($targetHost));
            } else {
                $targetHost = \commonGetRootHost($targetHost);
            }
        }

        return \commonBuildUrl($path, $targetHost);
    }

    public static function buildGenericPublicAccessPath($organizationId, $decisionId, $holonId = 0, $intent = 'view')
    {
        $path = '/decision/public/' . (int)$organizationId . '/' . (int)$decisionId;
        $holonId = (int)$holonId;
        if ($holonId > 0) {
            $path .= '/c/' . $holonId;
        }

        $intent = trim((string)$intent);
        if ($intent === 'participate') {
            $path .= '/participate';
        }

        return $path;
    }

    public function getGenericPublicAccessUrl($intent = 'view')
    {
        $organization = $this->getOrganizationObject();
        $organizationId = (int)$this->get('IDorganization');
        $holonId = (int)$this->get('IDholon');
        $path = self::buildGenericPublicAccessPath($organizationId, (int)$this->getId(), $holonId, $intent);

        $targetHost = \commonGetRequestHost();
        if ($organization) {
            $shortname = trim((string)$organization->get('shortname'));
            if (\commonUseOrganizationSubdomains() && $shortname !== '') {
                $targetHost = \commonBuildOrganizationHost($shortname, \commonGetRootHost($targetHost));
            } else {
                $targetHost = \commonGetRootHost($targetHost);
            }
        }

        return \commonBuildUrl($path, $targetHost);
    }

    public function getInvitationEmailState()
    {
        $parameters = $this->getRootParametersArray();
        $state = $parameters['decision_invitation_mail'] ?? [];
        return is_array($state) ? $state : [];
    }

    public function saveInvitationEmailState(array $state)
    {
        $parameters = $this->getRootParametersArray();
        $parameters['decision_invitation_mail'] = $state;
        return $this->persistRootParametersArray($parameters);
    }

    public function buildDefaultInvitationEmailMessage()
    {
        $organization = $this->getOrganizationObject();
        $holon = $this->getHolonObject();
        $title = trim((string)$this->get('title'));
        $organizationName = $organization ? trim((string)$organization->get('name')) : 'cette organisation';
        $messageLines = [
            'Bonjour,',
            '',
            'Vous êtes invité à participer à la prise de décision « ' . ($title !== '' ? $title : 'sans titre') . ' » dans ' . $organizationName . '.',
        ];

        if ($holon) {
            $messageLines[] = 'Contexte : ' . trim((string)$holon->getTemplateLabel(true)) . ' ' . trim((string)$holon->getDisplayName()) . '.';
        }

        $consultationStart = self::normalizeDateTimeValue($this->get('consultation_start_at'));
        $consultationEnd = self::normalizeDateTimeValue($this->get('consultation_end_at'));

        if ($consultationStart instanceof \DateTimeInterface) {
            $messageLines[] = 'Début : ' . $consultationStart->format('d.m.Y H:i') . '.';
        }
        if ($consultationEnd instanceof \DateTimeInterface) {
            $messageLines[] = 'Fin : ' . $consultationEnd->format('d.m.Y H:i') . '.';
        }

        $messageLines[] = '';
        $messageLines[] = 'Vous pouvez consulter les détails du scrutin en ouvrant le lien ci-dessous.';
        $messageLines[] = '';
        $messageLines[] = 'À bientôt,';
        $messageLines[] = $organizationName;

        return implode("\n", $messageLines);
    }

    public function buildDefaultInvitationEmailSubject()
    {
        $title = trim((string)$this->get('title'));
        $subject = 'Accès à la prise de décision';
        if ($title !== '') {
            $subject .= ' : ' . $title;
        }

        return $subject;
    }

    public function getSubmittedResponseParticipantIds()
    {
        if ((int)$this->getId() <= 0) {
            return [];
        }

        $rows = self::fetchAll(
            'SELECT DISTINCT `IDdecision_participant`
             FROM `decision_response`
             WHERE `IDdecision_process` = :decision_process_id
               AND (
                    `status` = :submitted_status
                    OR `submitted_at` IS NOT NULL
               )',
            [
                'decision_process_id' => (int)$this->getId(),
                'submitted_status' => \dbObject\DecisionResponse::STATUS_SUBMITTED,
            ]
        );

        if (!is_array($rows)) {
            return [];
        }

        $participantIds = [];
        foreach ($rows as $row) {
            $participantId = (int)($row['IDdecision_participant'] ?? 0);
            if ($participantId > 0) {
                $participantIds[$participantId] = $participantId;
            }
        }

        return array_values($participantIds);
    }

    public function getInvitationEmailRecipients($includeOwner = false, $onlyPendingResponses = false)
    {
        $organizationId = (int)$this->get('IDorganization');
        $ownerUserId = (int)$this->get('IDuser');
        $includeOwner = (bool)$includeOwner;
        $onlyPendingResponses = (bool)$onlyPendingResponses;
        $recipients = [];
        $submittedParticipantIds = $onlyPendingResponses
            ? array_fill_keys($this->getSubmittedResponseParticipantIds(), true)
            : [];

        foreach ($this->getParticipants(true) as $participant) {
            if (!($participant instanceof \dbObject\DecisionParticipant)) {
                continue;
            }

            $participantStatus = \dbObject\DecisionParticipant::normalizeStatus($participant->get('status'));
            if (in_array($participantStatus, [
                \dbObject\DecisionParticipant::STATUS_DECLINED,
                \dbObject\DecisionParticipant::STATUS_REVOKED,
            ], true)) {
                continue;
            }

            $participantId = (int)$participant->getId();
            if ($onlyPendingResponses && isset($submittedParticipantIds[$participantId])) {
                continue;
            }

            $userId = (int)$participant->get('IDuser');
            if (!$includeOwner && $userId > 0 && $userId === $ownerUserId) {
                continue;
            }

            $email = '';
            $displayName = trim((string)$participant->get('display_name'));

            if ($userId > 0) {
                $user = null;
                $membership = new \dbObject\UserOrganization();
                if ($membership->load([
                    ['IDorganization', $organizationId],
                    ['IDuser', $userId],
                ]) && (bool)$membership->get('active')) {
                    $email = trim(mb_strtolower((string)$membership->getScopedEmail(), 'UTF-8'));
                    if ($displayName === '') {
                        $displayName = trim((string)$membership->getUserDisplayName());
                    }
                }

                if ($email === '' || $displayName === '') {
                    $user = new \dbObject\User();
                    if ($user->load($userId)) {
                        if ($email === '') {
                            $email = trim(mb_strtolower((string)$user->getScopedEmail($organizationId), 'UTF-8'));
                        }
                        if ($displayName === '') {
                            $firstname = trim((string)$user->get('firstname'));
                            $lastname = trim((string)$user->get('lastname'));
                            $displayName = trim($firstname . ' ' . $lastname);
                            if ($displayName === '') {
                                $displayName = trim((string)$user->get('username'));
                            }
                        }
                    }
                }
            } else {
                $email = trim(mb_strtolower((string)$participant->get('email'), 'UTF-8'));
            }

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            if ($displayName === '') {
                $displayName = $email;
            }

            if (!isset($recipients[$email])) {
                $recipients[$email] = [
                    'email' => $email,
                    'display_name' => $displayName,
                    'participant_ids' => [],
                ];
            }

            $recipients[$email]['participant_ids'][] = $participantId;
        }

        return array_values($recipients);
    }

    public function getParticipantInvitationRecipientData($participant)
    {
        if (!($participant instanceof \dbObject\DecisionParticipant) || (int)$participant->getId() <= 0) {
            return null;
        }

        foreach ($this->getInvitationEmailRecipients(true) as $recipient) {
            $participantIds = array_map('intval', (array)($recipient['participant_ids'] ?? []));
            if (!in_array((int)$participant->getId(), $participantIds, true)) {
                continue;
            }

            return [
                'email' => trim((string)($recipient['email'] ?? '')),
                'display_name' => trim((string)($recipient['display_name'] ?? '')),
                'participant_ids' => $participantIds,
            ];
        }

        $email = trim(mb_strtolower((string)$participant->get('email'), 'UTF-8'));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        return [
            'email' => $email,
            'display_name' => trim((string)$participant->get('display_name')),
            'participant_ids' => [(int)$participant->getId()],
        ];
    }

    public function findAccessibleParticipantByEmail($email)
    {
        $email = trim(mb_strtolower((string)$email, 'UTF-8'));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }

        $syncResult = $this->syncParticipantsFromInvitations(true);
        if (!is_array($syncResult) || empty($syncResult['status'])) {
            return null;
        }

        foreach ($this->getInvitationEmailRecipients(true) as $recipient) {
            if (trim(mb_strtolower((string)($recipient['email'] ?? ''), 'UTF-8')) !== $email) {
                continue;
            }

            foreach ((array)($recipient['participant_ids'] ?? []) as $participantId) {
                $participant = new \dbObject\DecisionParticipant();
                if (!$participant->load((int)$participantId) || (int)$participant->get('active') !== 1) {
                    continue;
                }

                $participantStatus = \dbObject\DecisionParticipant::normalizeStatus($participant->get('status'));
                if (in_array($participantStatus, [
                    \dbObject\DecisionParticipant::STATUS_DECLINED,
                    \dbObject\DecisionParticipant::STATUS_REVOKED,
                ], true)) {
                    continue;
                }

                return $participant;
            }
        }

        return null;
    }

    public function resolvePublicRequestParticipantByEmail($email, $allowCreateIfMissing = true)
    {
        $email = trim(mb_strtolower((string)$email, 'UTF-8'));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'status' => false,
                'reason' => 'invalid_email',
            ];
        }

        $syncResult = $this->syncParticipantsFromInvitations(true);
        if (!is_array($syncResult) || empty($syncResult['status'])) {
            return [
                'status' => false,
                'reason' => 'sync_failed',
            ];
        }

        $participantCandidates = [];
        $participantCandidateIds = [];
        $hasUnavailableExistingParticipant = false;
        $restoreParticipant = null;
        $buildPublicAccessParticipantParameters = static function ($identityMode) {
            return [
                'sync_source' => 'public_opt_in',
                'created_from' => 'public_request',
                'created_at' => (new \DateTimeImmutable('now'))->format('c'),
                'identity_mode' => $identityMode === 'user' ? 'user' : 'email',
            ];
        };
        $registerParticipantCandidate = static function ($participant) use (&$participantCandidates, &$participantCandidateIds) {
            if (!($participant instanceof \dbObject\DecisionParticipant)) {
                return;
            }

            $participantId = (int)$participant->getId();
            if ($participantId <= 0 || isset($participantCandidateIds[$participantId])) {
                return;
            }

            if ((int)$participant->get('active') !== 1) {
                return;
            }

            $participantStatus = \dbObject\DecisionParticipant::normalizeStatus($participant->get('status'));
            if (in_array($participantStatus, [
                \dbObject\DecisionParticipant::STATUS_DECLINED,
                \dbObject\DecisionParticipant::STATUS_REVOKED,
            ], true)) {
                return;
            }

            $participantCandidates[] = $participant;
            $participantCandidateIds[$participantId] = true;
        };

        foreach ($this->getInvitationEmailRecipients(true) as $recipient) {
            if (trim(mb_strtolower((string)($recipient['email'] ?? ''), 'UTF-8')) !== $email) {
                continue;
            }

            foreach ((array)($recipient['participant_ids'] ?? []) as $participantId) {
                $participant = new \dbObject\DecisionParticipant();
                if (!$participant->load((int)$participantId) || (int)$participant->get('active') !== 1) {
                    continue;
                }

                $registerParticipantCandidate($participant);
            }
        }

        $organizationMember = $this->findActiveOrganizationMemberByEmail($email);
        if (is_array($organizationMember)) {
            $userParticipant = \dbObject\DecisionParticipant::findByDecisionAndUser((int)$this->getId(), (int)$organizationMember['user_id']);
            if ($userParticipant instanceof \dbObject\DecisionParticipant) {
                $participantStatus = \dbObject\DecisionParticipant::normalizeStatus($userParticipant->get('status'));
                if ((int)$userParticipant->get('active') !== 1 || in_array($participantStatus, [
                    \dbObject\DecisionParticipant::STATUS_DECLINED,
                    \dbObject\DecisionParticipant::STATUS_REVOKED,
                ], true)) {
                    $hasUnavailableExistingParticipant = true;
                    if (!($restoreParticipant instanceof \dbObject\DecisionParticipant)) {
                        $restoreParticipant = $userParticipant;
                    }
                } else {
                    $registerParticipantCandidate($userParticipant);
                    $participantCandidates = array_values(array_filter($participantCandidates, static function ($candidate) use ($userParticipant) {
                        return (int)$candidate->getId() !== (int)$userParticipant->getId();
                    }));
                    array_unshift($participantCandidates, $userParticipant);
                }
            }
        }

        $emailParticipant = \dbObject\DecisionParticipant::findByDecisionAndEmail((int)$this->getId(), $email);
        if ($emailParticipant instanceof \dbObject\DecisionParticipant) {
            if (is_array($organizationMember) && (int)$emailParticipant->get('IDuser') <= 0) {
                $emailParticipant->set('IDuser', (int)$organizationMember['user_id']);
                $emailParticipant->set('email', null);
                $emailParticipant->set('display_name', trim((string)$organizationMember['display_name']) !== '' ? trim((string)$organizationMember['display_name']) : $email);
                $emailParticipant->set('parameters', $buildPublicAccessParticipantParameters('user'));
                $emailParticipant->save();
            }
            $participantStatus = \dbObject\DecisionParticipant::normalizeStatus($emailParticipant->get('status'));
            if ((int)$emailParticipant->get('active') !== 1 || in_array($participantStatus, [
                \dbObject\DecisionParticipant::STATUS_DECLINED,
                \dbObject\DecisionParticipant::STATUS_REVOKED,
            ], true)) {
                $hasUnavailableExistingParticipant = true;
                if (!($restoreParticipant instanceof \dbObject\DecisionParticipant)) {
                    $restoreParticipant = $emailParticipant;
                }
            } else {
                $registerParticipantCandidate($emailParticipant);
            }
        }

        if (count($participantCandidates) > 0) {
            if (!$allowCreateIfMissing) {
                foreach ($participantCandidates as $participantCandidate) {
                    if ($participantCandidate->hasPublicAccessCode(true)) {
                        return [
                            'status' => true,
                            'created' => false,
                            'participant' => $participantCandidate,
                        ];
                    }
                }

                foreach ($participantCandidates as $participantCandidate) {
                    if ($participantCandidate->hasPublicAccessCode(false)) {
                        return [
                            'status' => true,
                            'created' => false,
                            'participant' => $participantCandidate,
                        ];
                    }
                }
            }

            return [
                'status' => true,
                'created' => false,
                'participant' => $participantCandidates[0],
            ];
        }

        if (!$allowCreateIfMissing || !$this->isPublicSelfRegistrationEnabled()) {
            return [
                'status' => false,
                'reason' => $hasUnavailableExistingParticipant ? 'participant_unavailable' : 'not_allowed',
            ];
        }

        if ($restoreParticipant instanceof \dbObject\DecisionParticipant) {
            $restoreParticipant->set('IDdecision_process', (int)$this->getId());
            if (is_array($organizationMember)) {
                $restoreParticipant->set('IDuser', (int)$organizationMember['user_id']);
                $restoreParticipant->set('email', null);
                $restoreParticipant->set('display_name', trim((string)$organizationMember['display_name']) !== '' ? trim((string)$organizationMember['display_name']) : $email);
                $restoreParticipant->set('parameters', $buildPublicAccessParticipantParameters('user'));
            } else {
                $restoreParticipant->set('IDuser', null);
                $restoreParticipant->set('email', $email);
                $restoreParticipant->set('display_name', $email);
                $restoreParticipant->set('parameters', $buildPublicAccessParticipantParameters('email'));
            }
            $restoreParticipant->set('role', \dbObject\DecisionParticipant::ROLE_PARTICIPANT);
            $restoreParticipant->set('status', \dbObject\DecisionParticipant::STATUS_INVITED);
            $restoreParticipant->set('active', 1);

            $restoreResult = $restoreParticipant->save();
            if (is_array($restoreResult) && !empty($restoreResult['status'])) {
                return [
                    'status' => true,
                    'created' => false,
                    'participant' => $restoreParticipant,
                ];
            }
        }

        $participant = new \dbObject\DecisionParticipant();
        $participant->set('IDdecision_process', (int)$this->getId());
        if (is_array($organizationMember)) {
            $participant->set('IDuser', (int)$organizationMember['user_id']);
            $participant->set('email', null);
            $participant->set('display_name', trim((string)$organizationMember['display_name']) !== '' ? trim((string)$organizationMember['display_name']) : $email);
        } else {
            $participant->set('IDuser', null);
            $participant->set('email', $email);
            $participant->set('display_name', $email);
        }
        $participant->set('role', \dbObject\DecisionParticipant::ROLE_PARTICIPANT);
        $participant->set('status', \dbObject\DecisionParticipant::STATUS_INVITED);
        $participant->set('active', 1);
        $participant->set('parameters', $buildPublicAccessParticipantParameters(is_array($organizationMember) ? 'user' : 'email'));

        $saveResult = $participant->save();
        if (!is_array($saveResult) || empty($saveResult['status'])) {
            return [
                'status' => false,
                'reason' => 'create_failed',
            ];
        }

        return [
            'status' => true,
            'created' => true,
            'participant' => $participant,
        ];
    }

    public function buildPublicAccessRequestEmailMessage()
    {
        $organization = $this->getOrganizationObject();
        $organizationName = $organization ? trim((string)$organization->get('name')) : 'cette organisation';
        $title = trim((string)$this->get('title'));

        $messageLines = [
            'Bonjour,',
            '',
            'Vous avez demandé un accès à la prise de décision « ' . ($title !== '' ? $title : 'sans titre') . ' » dans ' . $organizationName . '.',
            'Utilisez le lien ci-dessous pour ouvrir directement la page de participation.',
            '',
            'À bientôt,',
            $organizationName,
        ];

        return implode("\n", $messageLines);
    }

    public function syncParticipantsFromInvitations(bool $automatic = false)
    {
        $decisionId = (int)$this->getId();
        $organizationId = (int)$this->get('IDorganization');
        if ($decisionId <= 0) {
            return [
                'status' => false,
                'message' => self::uiMessage('la_prise_de_decision_doit_etre_enregistree_avant_de_synchroniser_les_participants'),
            ];
        }
        // Membership remains dynamic until the effective end, including between cron runs.
        if ($automatic && in_array($this->resolveAutomaticStatus(), [self::STATUS_RESULTS, self::STATUS_ARCHIVED], true)) {
            return ['status' => true];
        }

        $desiredParticipants = [];
        $ownerUserId = (int)$this->get('IDuser');
        if ($ownerUserId > 0) {
            $desiredParticipants['user:' . $ownerUserId] = [
                'IDuser' => $ownerUserId,
                'email' => '',
                'display_name' => '',
                'role' => \dbObject\DecisionParticipant::ROLE_OWNER,
                'status' => \dbObject\DecisionParticipant::STATUS_ACTIVE,
                'active' => 1,
                'parameters' => [
                    'sync_source' => 'owner',
                ],
            ];
        }

        $activeInvitations = [];
        foreach ($this->getInvitations(true) as $invitation) {
            if (!($invitation instanceof \dbObject\DecisionInvitation)) {
                continue;
            }

            $invitationStatus = \dbObject\DecisionInvitation::normalizeStatus($invitation->get('status'));
            if ($invitationStatus === \dbObject\DecisionInvitation::STATUS_REVOKED) {
                continue;
            }

            $activeInvitations[] = $invitation;
        }

        $holonIds = [];
        if (count($activeInvitations) === 0) {
            $defaultHolonId = (int)$this->get('IDholon');
            if ($defaultHolonId > 0) {
                $holonIds[] = $defaultHolonId;
            }
        } else {
            foreach ($activeInvitations as $invitation) {
                $type = \dbObject\DecisionInvitation::normalizeType($invitation->get('invitation_type'));
                if ($type === \dbObject\DecisionInvitation::TYPE_HOLON) {
                    $holonId = (int)$invitation->get('IDholon');
                    if ($holonId > 0) {
                        $holonIds[] = $holonId;
                    }
                    continue;
                }

                if ($type === \dbObject\DecisionInvitation::TYPE_USER) {
                    $userId = (int)$invitation->get('IDuser');
                    if ($userId > 0) {
                        $desiredParticipants['user:' . $userId] = [
                            'IDuser' => $userId,
                            'email' => '',
                            'display_name' => trim((string)$invitation->get('display_name')),
                            'role' => \dbObject\DecisionParticipant::ROLE_PARTICIPANT,
                            'status' => \dbObject\DecisionParticipant::STATUS_ACTIVE,
                            'active' => 1,
                            'parameters' => [
                                'sync_source' => 'invited_user',
                                'invitation_id' => (int)$invitation->getId(),
                            ],
                        ];
                    }
                    continue;
                }

                $email = trim((string)$invitation->get('email'));
                if ($email !== '') {
                    $desiredParticipants['email:' . $email] = [
                        'IDuser' => 0,
                        'email' => $email,
                        'display_name' => trim((string)$invitation->get('display_name')),
                        'role' => \dbObject\DecisionParticipant::ROLE_PARTICIPANT,
                        'status' => \dbObject\DecisionParticipant::STATUS_INVITED,
                        'active' => 1,
                        'parameters' => [
                            'sync_source' => 'invited_email',
                            'invitation_id' => (int)$invitation->getId(),
                        ],
                    ];
                }
            }
        }

        $holonIds = array_values(array_unique(array_filter(array_map('intval', $holonIds), function ($holonId) {
            return $holonId > 0;
        })));

        if ($automatic && $activeInvitations && !$holonIds) return ['status' => true];

        $appendOrganizationMembers = function ($syncSource) use (&$desiredParticipants, $ownerUserId, $organizationId) {
            if ($organizationId <= 0) {
                return;
            }

            $organizationMembers = new \dbObject\ArrayUserOrganization();
            $organizationMembers->loadActiveForOrganization($organizationId);
            foreach ($organizationMembers as $membership) {
                $userId = (int)$membership->get('IDuser');
                if ($userId <= 0) {
                    continue;
                }

                $key = 'user:' . $userId;
                if (isset($desiredParticipants[$key]) && $desiredParticipants[$key]['role'] === \dbObject\DecisionParticipant::ROLE_OWNER) {
                    continue;
                }

                $desiredParticipants[$key] = [
                    'IDuser' => $userId,
                    'email' => '',
                    'display_name' => trim((string)$membership->getUserDisplayName()),
                    'role' => \dbObject\DecisionParticipant::ROLE_PARTICIPANT,
                    'status' => \dbObject\DecisionParticipant::STATUS_ACTIVE,
                    'active' => 1,
                    'parameters' => [
                        'sync_source' => (string)$syncSource,
                    ],
                ];
            }
        };

        if (count($holonIds) > 0) {
            foreach ($this->getInvitationHolonMemberUserIds($holonIds) as $userId) {
                $key = 'user:' . $userId;
                if (isset($desiredParticipants[$key]) && $desiredParticipants[$key]['role'] === \dbObject\DecisionParticipant::ROLE_OWNER) {
                    continue;
                }

                $user = new \dbObject\User();
                $desiredParticipants[$key] = [
                    'IDuser' => $userId,
                    'email' => '',
                    'display_name' => $user->load($userId) ? trim((string)$user->getScopedDisplayName($organizationId)) : '',
                    'role' => \dbObject\DecisionParticipant::ROLE_PARTICIPANT,
                    'status' => \dbObject\DecisionParticipant::STATUS_ACTIVE,
                    'active' => 1,
                    'parameters' => [
                        'sync_source' => count($activeInvitations) === 0 ? 'implicit_holon' : 'invited_holon',
                        'holon_ids' => $holonIds,
                    ],
                ];
            }
        } elseif (count($activeInvitations) === 0 && $organizationId > 0) {
            $appendOrganizationMembers('implicit_organization');
        }

        $existingByKey = [];
        foreach ($this->getParticipants(false) as $participant) {
            if (!($participant instanceof \dbObject\DecisionParticipant)) {
                continue;
            }

            $key = '';
            $userId = (int)$participant->get('IDuser');
            $email = trim((string)$participant->get('email'));
            if ($userId > 0) {
                $key = 'user:' . $userId;
            } elseif ($email !== '') {
                $key = 'email:' . mb_strtolower($email, 'UTF-8');
            }

            if ($key !== '') {
                $existingByKey[$key] = $participant;
            }
        }

        $pendingParticipants = [];
        $membershipSources = ['implicit_holon', 'invited_holon', 'implicit_organization'];
        foreach ($desiredParticipants as $key => $participantData) {
            $participant = isset($existingByKey[$key]) ? clone $existingByKey[$key] : new \dbObject\DecisionParticipant();
            $existingParameters = $participant->get('parameters');
            if (!is_array($existingParameters)) {
                $existingParameters = json_decode(trim((string)$existingParameters), true);
            }
            $existingParameters = is_array($existingParameters) ? $existingParameters : [];
            if ($automatic && (int)$participant->getId() > 0) {
                // Direct invitations, voluntary participation and personal refusals keep their state.
                if (!in_array($participantData['parameters']['sync_source'] ?? '', $membershipSources, true)
                    || ($existingParameters['sync_source'] ?? '') === 'public_opt_in'
                    || $participant->get('role') === DecisionParticipant::ROLE_OBSERVER
                    || $participant->get('status') === DecisionParticipant::STATUS_DECLINED
                    || (!in_array($existingParameters['sync_source'] ?? '', $membershipSources, true)
                        && (!(bool)$participant->get('active') || $participant->get('status') === DecisionParticipant::STATUS_REVOKED))) {
                    continue;
                }
            }
            $mergedParameters = is_array($participantData['parameters']) ? $participantData['parameters'] : [];
            if ($automatic) $mergedParameters = array_replace($existingParameters, $mergedParameters);
            if (isset($existingParameters['public_access_code']) && !isset($mergedParameters['public_access_code'])) {
                $mergedParameters['public_access_code'] = $existingParameters['public_access_code'];
            }

            $values = [
                'IDdecision_process' => $decisionId,
                'IDuser' => (int)$participantData['IDuser'] > 0 ? (int)$participantData['IDuser'] : null,
                'email' => trim((string)$participantData['email']) !== '' ? trim((string)$participantData['email']) : null,
                'display_name' => trim((string)$participantData['display_name']) !== '' ? trim((string)$participantData['display_name']) : null,
                'role' => (string)$participantData['role'],
                'status' => (string)$participantData['status'],
                'active' => (int)$participantData['active'],
            ];
            $changed = (int)$participant->getId() <= 0 || $existingParameters != $mergedParameters;
            foreach ($values as $field => $value) {
                if ((string)$participant->get($field) !== (string)$value) $changed = true;
                $participant->set($field, $value);
            }
            $participant->set('parameters', $mergedParameters);
            if ($changed) $pendingParticipants[] = $participant;
        }

        foreach ($existingByKey as $key => $participant) {
            if (isset($desiredParticipants[$key])) {
                continue;
            }

            if ((int)$participant->get('IDuser') === $ownerUserId) {
                continue;
            }

            $participantParameters = $participant->get('parameters');
            if (!is_array($participantParameters)) {
                $participantParameters = json_decode(trim((string)$participantParameters), true);
            }
            $participantParameters = is_array($participantParameters) ? $participantParameters : [];
            if (trim((string)($participantParameters['sync_source'] ?? '')) === 'public_opt_in') {
                continue;
            }
            if ($automatic && !in_array($participantParameters['sync_source'] ?? '', $membershipSources, true)) continue;
            if (!(int)$participant->get('active') && $participant->get('status') === DecisionParticipant::STATUS_REVOKED) continue;

            $participant = clone $participant;
            $participant->set('active', 0);
            $participant->set('status', \dbObject\DecisionParticipant::STATUS_REVOKED);
            $pendingParticipants[] = $participant;
        }

        // Ordinary reads do not rewrite every participant or touch the proposal agendas.
        if ($automatic && !$pendingParticipants) return ['status' => true, 'count' => count($desiredParticipants)];
        $pdo = self::getPdo();
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            if ($automatic && !$this->participantRefreshLocked) {
                $row = self::fetchRow('SELECT * FROM decision_process WHERE id = :id FOR UPDATE', ['id' => $decisionId]);
                if (!$row) throw new \RuntimeException('Decision process not found.');
                $current = new self();
                $current->hydrateFromDatabaseRow($row, true);
                if (in_array($current->resolveAutomaticStatus(), [self::STATUS_RESULTS, self::STATUS_ARCHIVED], true)) {
                    if ($ownsTransaction) $pdo->commit();
                    return ['status' => true];
                }
                // Recompute after the lock: a concurrent refresh or invitation edit may have won.
                $current->participantRefreshLocked = true;
                $result = $current->syncParticipantsFromInvitations(true);
                if (empty($result['status'])) throw new \RuntimeException('Unable to refresh decision participants.');
                if ($ownsTransaction) $pdo->commit();
                return $result;
            }
            foreach ($pendingParticipants as $participant) {
                if (empty($participant->save()['status'])) throw new \RuntimeException('Unable to sync decision participants.');
            }
            $calendarResult = $this->syncProposalCalendarEvents();
            if (empty($calendarResult['status'])) throw new \RuntimeException('Unable to sync proposal calendars.');
            if ($ownsTransaction) $pdo->commit();
            return ['status' => true, 'count' => count($desiredParticipants)];
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            error_log('decision_participant_sync_failed: ' . $exception->getMessage());
            return ['status' => false, 'message' => self::uiMessage('impossible_de_synchroniser_les_participants_a_la_prise_de_decision')];
        }
    }

    public function hasConsultationStarted($referenceDateTime = null)
    {
        if ($this->isInterruptedEvaluationDraft()) return false;
        $status = self::normalizeStatus($this->get('status'));
        if (in_array($status, [
            self::STATUS_EVALUATION,
            self::STATUS_RESULTS,
            self::STATUS_ARCHIVED,
        ], true)) {
            return true;
        }

        $consultationStart = self::normalizeDateTimeValue($this->get('consultation_start_at'));
        $referenceDateTime = self::normalizeDateTimeValue($referenceDateTime);
        if (!$referenceDateTime instanceof \DateTimeInterface) {
            $referenceDateTime = new \DateTimeImmutable('now');
        }

        return $consultationStart instanceof \DateTimeInterface && $consultationStart <= $referenceDateTime
            && ($status !== self::STATUS_DRAFT || $this->resolveAutomaticStatus($referenceDateTime) !== self::STATUS_DRAFT);
    }

    public function hasConsultationEnded($referenceDateTime = null)
    {
        if ($this->isInterruptedEvaluationDraft()) return false;
        $status = self::normalizeStatus($this->get('status'));
        if (in_array($status, [
            self::STATUS_EVALUATION,
            self::STATUS_RESULTS,
            self::STATUS_ARCHIVED,
        ], true)) {
            return true;
        }

        $consultationEnd = self::normalizeDateTimeValue($this->get('consultation_end_at'));
        if (!$consultationEnd instanceof \DateTimeInterface) {
            return false;
        }

        $referenceDateTime = self::normalizeDateTimeValue($referenceDateTime);
        if (!$referenceDateTime instanceof \DateTimeInterface) {
            $referenceDateTime = new \DateTimeImmutable('now');
        }

        return $consultationEnd <= $referenceDateTime;
    }

    public function isParticipationOpen($referenceDateTime = null)
    {
        $status = self::normalizeStatus($this->get('status'));
        if (in_array($status, [self::STATUS_RESULTS, self::STATUS_ARCHIVED], true)) {
            return false;
        }

        return $this->hasEvaluationStarted($referenceDateTime);
    }

    public function isConsultationOpen($referenceDateTime = null)
    {
        $status = self::normalizeStatus($this->get('status'));
        if (in_array($status, [self::STATUS_RESULTS, self::STATUS_ARCHIVED], true)) {
            return false;
        }

        return $this->hasConsultationStarted($referenceDateTime)
            && !$this->hasConsultationEnded($referenceDateTime)
            && !$this->hasEvaluationStarted($referenceDateTime);
    }

    public function isParticipationInterfaceOpen($referenceDateTime = null)
    {
        return $this->isConsultationOpen($referenceDateTime)
            || $this->isParticipationOpen($referenceDateTime);
    }

    public function hasEvaluationStarted($referenceDateTime = null)
    {
        $status = self::normalizeStatus($this->get('status'));
        if (in_array($status, [self::STATUS_RESULTS, self::STATUS_ARCHIVED], true)) {
            return true;
        }

        $evaluationStart = self::normalizeDateTimeValue($this->get('evaluation_start_at'));
        $referenceDateTime = self::normalizeDateTimeValue($referenceDateTime);
        if (!$referenceDateTime instanceof \DateTimeInterface) {
            $referenceDateTime = new \DateTimeImmutable('now');
        }

        return $evaluationStart instanceof \DateTimeInterface && $evaluationStart <= $referenceDateTime
            && ($status === self::STATUS_EVALUATION || $this->resolveAutomaticStatus($referenceDateTime) !== self::STATUS_DRAFT);
    }

    /** Count respondents once, and require a submitted ballot in every active evaluation block. */
    private static function addListParticipationCounts(array $rows): array
    {
        if (!$rows) return [];

        $parameters = [
            'submitted' => DecisionResponse::STATUS_SUBMITTED,
            'declined' => DecisionParticipant::STATUS_DECLINED,
            'revoked' => DecisionParticipant::STATUS_REVOKED,
            'consultation_only' => self::METHOD_CONSULTATION_ONLY,
        ];
        $placeholders = [];
        $counts = [];
        foreach ($rows as $row) {
            $id = (int)$row['id'];
            $parameters['decision_' . $id] = $id;
            $placeholders[$id] = ':decision_' . $id;
            $counts[$id] = ['response_count' => 0, 'incomplete_response_count' => 0];
        }

        // One query for the whole list, including blocks with no submitted responses yet.
        $participations = self::fetchAll(
            'SELECT grp.`IDdecision_process`, participant.`id` AS `participant_id`,
                    COUNT(DISTINCT grp.`id`) AS `required_count`,
                    COUNT(DISTINCT response.`IDdecision_group`) AS `submitted_count`
             FROM `decision_group` grp
             INNER JOIN `decision_participant` participant
                ON participant.`IDdecision_process` = grp.`IDdecision_process`
               AND participant.`active` = 1
               AND participant.`status` NOT IN (:declined, :revoked)
             LEFT JOIN `decision_response` response
                ON response.`IDdecision_group` = grp.`id`
               AND response.`IDdecision_participant` = participant.`id`
               AND response.`status` = :submitted
             WHERE grp.`IDdecision_process` IN (' . implode(', ', $placeholders) . ')
               AND grp.`active` = 1
               AND grp.`evaluation_method` <> :consultation_only
             GROUP BY grp.`IDdecision_process`, participant.`id`
             HAVING COUNT(response.`id`) > 0',
            $parameters
        );
        foreach ($participations as $participation) {
            $id = (int)$participation['IDdecision_process'];
            $counts[$id]['response_count']++;
            if ((int)$participation['submitted_count'] < (int)$participation['required_count']) {
                $counts[$id]['incomplete_response_count']++;
            }
        }
        foreach ($rows as &$row) {
            $row = array_merge($row, $counts[(int)$row['id']]);
        }
        unset($row);
        return $rows;
    }

    public static function fetchListRowsForOrganization($organizationId, $userId = 0, $userEmail = '')
    {
        $organizationId = (int)$organizationId;
        $userId = (int)$userId;
        $userEmail = trim(mb_strtolower((string)$userEmail, 'UTF-8'));

        if ($organizationId <= 0) {
            return [];
        }

        self::syncLifecycleStatusesForOrganization($organizationId);

        $rows = self::fetchAll(
            'SELECT
                dp.*,
                h.`name` AS `holon_name`,
                EXISTS(
                    SELECT 1
                    FROM `decision_participant` participant_user
                    WHERE participant_user.`IDdecision_process` = dp.`id`
                      AND participant_user.`active` = 1
                      AND participant_user.`IDuser` = :user_id
                ) AS `has_user_participation`,
                EXISTS(
                    SELECT 1
                    FROM `decision_participant` participant_email
                    WHERE participant_email.`IDdecision_process` = dp.`id`
                      AND participant_email.`active` = 1
                      AND participant_email.`email` = :user_email
                ) AS `has_email_participation`,
                (
                    SELECT COUNT(*)
                    FROM `decision_proposal` proposal
                    WHERE proposal.`IDdecision_process` = dp.`id`
                      AND proposal.`active` = 1
                ) AS `proposal_count`,
                (
                    SELECT COUNT(*)
                    FROM `decision_participant` participant_count
                    WHERE participant_count.`IDdecision_process` = dp.`id`
                      AND participant_count.`active` = 1
                      AND participant_count.`status` NOT IN (:declined_status_count, :revoked_status_count)
                ) AS `participant_count`,
                (
                    SELECT MAX(proposal_activity.`updated_at`)
                    FROM `decision_proposal` proposal_activity
                    WHERE proposal_activity.`IDdecision_process` = dp.`id`
                ) AS `proposals_updated_at`,
                (
                    SELECT MAX(participant_activity.`updated_at`)
                    FROM `decision_participant` participant_activity
                    WHERE participant_activity.`IDdecision_process` = dp.`id`
                ) AS `participants_updated_at`,
                (
                    SELECT MAX(response_activity.`updated_at`)
                    FROM `decision_response` response_activity
                    WHERE response_activity.`IDdecision_process` = dp.`id`
                ) AS `responses_updated_at`,
                (
                    SELECT MAX(response_submission.`submitted_at`)
                    FROM `decision_response` response_submission
                    WHERE response_submission.`IDdecision_process` = dp.`id`
                ) AS `responses_submitted_at`
            FROM `decision_process` dp
            LEFT JOIN `holon` h ON h.`id` = dp.`IDholon`
            WHERE dp.`IDorganization` = :organization_id AND h.archived_at IS NULL
            ORDER BY dp.`updated_at` DESC, dp.`id` DESC',
            [
                'organization_id' => $organizationId,
                'user_id' => $userId,
                'user_email' => $userEmail,
                'declined_status_count' => DecisionParticipant::STATUS_DECLINED,
                'revoked_status_count' => DecisionParticipant::STATUS_REVOKED,
            ]
        );

        return self::addListParticipationCounts(is_array($rows) ? $rows : []);
    }

    /** Invitations awaiting a submitted ballot, across every space in the organization. */
    public static function getPendingEvaluationsForUser(int $organizationId, int $userId): array
    {
        if ($organizationId <= 0 || $userId <= 0) return [];
        $user = new User();
        if (!$user->load($userId)) return [];
        $email = trim(mb_strtolower((string)$user->getScopedEmail($organizationId), 'UTF-8'));
        $rows = self::fetchAll(
            'SELECT process.* FROM decision_process process
             WHERE process.IDorganization = :organization_id
               AND process.status NOT IN (:results_status, :archived_status)
               AND EXISTS (
                   SELECT 1 FROM decision_participant participant
                   WHERE participant.IDdecision_process = process.id
                     AND participant.active = 1
                     AND participant.status NOT IN (:declined_status, :revoked_status)
                     AND (participant.IDuser = :user_id OR (:has_email = 1 AND participant.email = :email))
               )
             ORDER BY process.evaluation_end_at IS NULL, process.evaluation_end_at ASC, process.id ASC',
            [
                'organization_id' => $organizationId,
                'results_status' => self::STATUS_RESULTS,
                'archived_status' => self::STATUS_ARCHIVED,
                'declined_status' => DecisionParticipant::STATUS_DECLINED,
                'revoked_status' => DecisionParticipant::STATUS_REVOKED,
                'user_id' => $userId,
                'has_email' => $email !== '' ? 1 : 0,
                'email' => $email,
            ]
        );
        $pending = [];
        foreach ($rows ?: [] as $row) {
            $decision = new self();
            $decision->hydrateFromDatabaseRow($row, true);
            // Read the effective phase without triggering saves, mail or calendar work during polling.
            $decision->set('status', $decision->resolveAutomaticStatus());
            if ($decision->get('status') !== self::STATUS_EVALUATION) continue;
            $participant = DecisionParticipant::findByDecisionAndUser((int)$decision->getId(), $userId);
            if ((!$participant || (int)$participant->get('active') !== 1) && $email !== '') {
                $participant = DecisionParticipant::findByDecisionAndEmail((int)$decision->getId(), $email);
            }
            $groupId = $participant ? $decision->getPendingEvaluationGroupIdForParticipant($participant) : null;
            if ($groupId !== null) {
                $row['pending_group_id'] = $groupId;
                $pending[] = $row;
            }
        }
        return $pending;
    }

    public static function fetchRelevantRowsForUser($userId, $userEmail = '')
    {
        $userId = (int)$userId;
        $userEmail = trim(mb_strtolower((string)$userEmail, 'UTF-8'));

        if ($userId <= 0 && $userEmail === '') {
            return [];
        }
        // Refresh before filtering by participation, otherwise newly eligible members are invisible.
        if ($userId > 0) {
            $memberships = new ArrayUserOrganization();
            $memberships->loadActiveForUser($userId);
            foreach ($memberships as $membership) {
                self::syncLifecycleStatusesForOrganization((int)$membership->get('IDorganization'));
            }
        }

        $rows = self::fetchAll(
            'SELECT
                dp.*,
                o.`name` AS `organization_name`,
                o.`color` AS `organization_color`,
                h.`name` AS `holon_name`,
                COALESCE(
                    (
                        SELECT participant_user_match.`id`
                        FROM `decision_participant` participant_user_match
                        WHERE participant_user_match.`IDdecision_process` = dp.`id`
                          AND participant_user_match.`active` = 1
                          AND participant_user_match.`IDuser` = :user_id_participant_match
                          AND participant_user_match.`status` NOT IN (:declined_status_participant_match, :revoked_status_participant_match)
                        ORDER BY participant_user_match.`id` DESC
                        LIMIT 1
                    ),
                    (
                        SELECT participant_email_match.`id`
                        FROM `decision_participant` participant_email_match
                        WHERE participant_email_match.`IDdecision_process` = dp.`id`
                          AND participant_email_match.`active` = 1
                          AND participant_email_match.`email` = :user_email_participant_match
                          AND participant_email_match.`status` NOT IN (:declined_status_email_match, :revoked_status_email_match)
                        ORDER BY participant_email_match.`id` DESC
                        LIMIT 1
                    )
                ) AS `participant_id`,
                EXISTS(
                    SELECT 1
                    FROM `decision_participant` participant_user
                    WHERE participant_user.`IDdecision_process` = dp.`id`
                      AND participant_user.`active` = 1
                      AND participant_user.`IDuser` = :user_id_has_user
                      AND participant_user.`status` NOT IN (:declined_status_has_user, :revoked_status_has_user)
                ) AS `has_user_participation`,
                EXISTS(
                    SELECT 1
                    FROM `decision_participant` participant_email
                    WHERE participant_email.`IDdecision_process` = dp.`id`
                      AND participant_email.`active` = 1
                      AND participant_email.`email` = :user_email_has_email
                      AND participant_email.`status` NOT IN (:declined_status_has_email, :revoked_status_has_email)
                ) AS `has_email_participation`,
                (
                    SELECT COUNT(*)
                    FROM `decision_proposal` proposal
                    WHERE proposal.`IDdecision_process` = dp.`id`
                      AND proposal.`active` = 1
                ) AS `proposal_count`,
                (
                    SELECT COUNT(*)
                    FROM `decision_participant` participant_count
                    WHERE participant_count.`IDdecision_process` = dp.`id`
                      AND participant_count.`active` = 1
                      AND participant_count.`status` NOT IN (:declined_status_count, :revoked_status_count)
                ) AS `participant_count`,
                (
                    SELECT MAX(proposal_activity.`updated_at`)
                    FROM `decision_proposal` proposal_activity
                    WHERE proposal_activity.`IDdecision_process` = dp.`id`
                ) AS `proposals_updated_at`,
                (
                    SELECT MAX(participant_activity.`updated_at`)
                    FROM `decision_participant` participant_activity
                    WHERE participant_activity.`IDdecision_process` = dp.`id`
                ) AS `participants_updated_at`,
                (
                    SELECT MAX(response_activity.`updated_at`)
                    FROM `decision_response` response_activity
                    WHERE response_activity.`IDdecision_process` = dp.`id`
                ) AS `responses_updated_at`,
                (
                    SELECT MAX(response_submission.`submitted_at`)
                    FROM `decision_response` response_submission
                    WHERE response_submission.`IDdecision_process` = dp.`id`
                ) AS `responses_submitted_at`
            FROM `decision_process` dp
            LEFT JOIN `organization` o ON o.`id` = dp.`IDorganization`
            LEFT JOIN `holon` h ON h.`id` = dp.`IDholon`
            WHERE h.archived_at IS NULL AND (dp.`IDuser` = :user_id_owner
               OR EXISTS(
                    SELECT 1
                    FROM `decision_participant` participant_user
                    WHERE participant_user.`IDdecision_process` = dp.`id`
                      AND participant_user.`active` = 1
                      AND participant_user.`IDuser` = :user_id_access
                      AND participant_user.`status` NOT IN (:declined_status_access, :revoked_status_access)
                )
               OR EXISTS(
                    SELECT 1
                    FROM `decision_participant` participant_email
                    WHERE participant_email.`IDdecision_process` = dp.`id`
                      AND participant_email.`active` = 1
                      AND participant_email.`email` = :user_email_access
                      AND participant_email.`status` NOT IN (:declined_status_email_access, :revoked_status_email_access)
                ))
            ORDER BY dp.`updated_at` DESC, dp.`id` DESC',
            [
                'user_id_participant_match' => $userId,
                'declined_status_participant_match' => \dbObject\DecisionParticipant::STATUS_DECLINED,
                'revoked_status_participant_match' => \dbObject\DecisionParticipant::STATUS_REVOKED,
                'user_email_participant_match' => $userEmail,
                'declined_status_email_match' => \dbObject\DecisionParticipant::STATUS_DECLINED,
                'revoked_status_email_match' => \dbObject\DecisionParticipant::STATUS_REVOKED,
                'user_id_has_user' => $userId,
                'declined_status_has_user' => \dbObject\DecisionParticipant::STATUS_DECLINED,
                'revoked_status_has_user' => \dbObject\DecisionParticipant::STATUS_REVOKED,
                'user_email_has_email' => $userEmail,
                'declined_status_has_email' => \dbObject\DecisionParticipant::STATUS_DECLINED,
                'revoked_status_has_email' => \dbObject\DecisionParticipant::STATUS_REVOKED,
                'declined_status_count' => \dbObject\DecisionParticipant::STATUS_DECLINED,
                'revoked_status_count' => \dbObject\DecisionParticipant::STATUS_REVOKED,
                'user_id_owner' => $userId,
                'user_id_access' => $userId,
                'declined_status_access' => \dbObject\DecisionParticipant::STATUS_DECLINED,
                'revoked_status_access' => \dbObject\DecisionParticipant::STATUS_REVOKED,
                'user_email_access' => $userEmail,
                'declined_status_email_access' => \dbObject\DecisionParticipant::STATUS_DECLINED,
                'revoked_status_email_access' => \dbObject\DecisionParticipant::STATUS_REVOKED,
            ]
        );

        if (!is_array($rows) || count($rows) === 0) {
            return [];
        }

        foreach ($rows as $index => $row) {
            if (!is_array($row) || !isset($row['id'])) {
                continue;
            }

            $decision = new self();
            $decision->hydrateFromDatabaseRow($row, true);
            $decision->syncLifecycleStatus();

            $rows[$index]['status'] = (string)$decision->get('status');
            $rows[$index]['results_published_at'] = $decision->get('results_published_at');
            $rows[$index]['archived_at'] = $decision->get('archived_at');
        }

        return self::addListParticipationCounts($rows);
    }
}

?>

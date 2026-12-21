<?php
namespace dbObject;

class DocumentPvPoint extends DbObject
{
        protected static function uiMessageSourceLang(): array
        {
            return [
                'selectionnez_au_maximum_200_points_par_importation' => ['text' => 'Sélectionnez au maximum 200 points par importation.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'importation_refusee' => ['text' => 'Importation refusée.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'fin_du_suivi_refusee' => ['text' => 'Fin du suivi refusée.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'requete_de_verrou_invalide' => ['text' => 'Requête de verrou invalide.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'acces_refuse' => ['text' => 'Accès refusé.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'impossible_de_verrouiller_ce_point' => ['text' => 'Impossible de verrouiller ce point.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'verrou_d_edition_actif' => ['text' => 'Verrou d’édition actif.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'requete_de_reprise_de_verrou_invalide' => ['text' => 'Requête de reprise de verrou invalide.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'connexion_a_la_base_impossible' => ['text' => 'Connexion à la base impossible.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'demande_d_enregistrement_envoyee_a_la_session_actuelle' => ['text' => 'Demande d’enregistrement envoyée à la session actuelle.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'attente_de_la_sauvegarde_de_la_session_actuelle' => ['text' => 'Attente de la sauvegarde de la session actuelle.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'verrou_d_edition_repris' => ['text' => 'Verrou d’édition repris.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'impossible_de_reprendre_le_verrou_d_edition' => ['text' => 'Impossible de reprendre le verrou d’édition.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'verrou_d_edition_invalide' => ['text' => 'Verrou d’édition invalide.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'le_verrou_d_edition_a_ete_repris_par_une_autre_session' => ['text' => 'Le verrou d’édition a été repris par une autre session.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'impossible_de_sauvegarder_le_point' => ['text' => 'Impossible de sauvegarder le point.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'verrou_introuvable' => ['text' => 'Verrou introuvable.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'aucun_verrou_a_liberer' => ['text' => 'Aucun verrou a libérer.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'verrou_conserve_par_une_autre_session' => ['text' => 'Verrou conserve par une autre session.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'impossible_de_liberer_le_verrou_d_edition' => ['text' => 'Impossible de libérer le verrou d’édition.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'verrou_d_edition_libere' => ['text' => 'Verrou d’édition libéré.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'base_de_donnees_indisponible' => ['text' => 'Base de données indisponible.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'ce_point_est_indisponible_deplace_ou_sans_suivi_supplementaire' => ['text' => 'Ce point est indisponible, déplacé ou sans suivi supplémentaire.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'le_titre_du_point_est_obligatoire' => ['text' => 'Le titre du point est obligatoire.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'le_point_doit_etre_rattache_a_un_document_pv' => ['text' => 'Le point doit être rattaché à un document PV.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'le_document_cible_n_est_pas_un_pv_valide' => ['text' => 'Le document cible n’est pas un PV valide.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'l_adresse_e_mail_de_l_auteur_est_invalide' => ['text' => 'L’adresse e-mail de l’auteur est invalide.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'document_pv_invalide' => ['text' => 'Document PV invalide.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'impossible_de_charger_les_points_du_pv' => ['text' => 'Impossible de charger les points du PV.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'la_liste_des_points_a_reordonner_est_incomplete' => ['text' => 'La liste des points a réordonner est incomplète.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'impossible_de_reordonner_les_points_du_pv' => ['text' => 'Impossible de réordonner les points du PV.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'impossible_de_charger_l_ordre_du_jour' => ['text' => 'Impossible de charger l’ordre du jour.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'la_structure_de_l_ordre_du_jour_est_incomplete' => ['text' => 'La structure de l’ordre du jour est incomplète.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'le_groupe_cible_est_invalide' => ['text' => 'Le groupe cible est invalide.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'les_groupes_ne_peuvent_pas_former_une_boucle' => ['text' => 'Les groupes ne peuvent pas former une boucle.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'le_deplacement_des_points_personnels_est_limite_a_la_preparation' => ['text' => 'Le déplacement des points personnels est limité à la préparation.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'aucun_element_ne_peut_etre_deplace' => ['text' => 'Aucun élément ne peut être déplacé.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'vous_ne_pouvez_deplacer_que_vos_propres_points' => ['text' => 'Vous ne pouvez déplacer que vos propres points.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'impossible_de_sauver_la_structure_de_l_ordre_du_jour' => ['text' => 'Impossible de sauver la structure de l’ordre du jour.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'vous_ne_pouvez_pas_classer_cet_ordre_du_jour' => ['text' => 'Vous ne pouvez pas classer cet ordre du jour.', 'context' => 'Validation or action feedback for documentpvpoint.'],
                'impossible_de_classer_l_ordre_du_jour' => ['text' => 'Impossible de classer l’ordre du jour.', 'context' => 'Validation or action feedback for documentpvpoint.'],

                'copy.decision' => ['text' => 'Décision', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.reunion_destination_indisponible' => ['text' => 'Réunion destination indisponible.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.un_point_selectionne_est_indisponible' => ['text' => 'Un point sélectionné est indisponible.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.un_point_selectionne_a_change_ou_ne_peut_plus_etre_importe' => ['text' => 'Un point sélectionné a change ou ne peut plus être importé.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.un_point_selectionne_est_en_cours_d_edition' => ['text' => 'Un point sélectionné est en cours d’édition.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.impossible_de_deplacer_le_point' => ['text' => 'Impossible de déplacer le point.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.impossible_de_transferer_les_propositions_du_point' => ['text' => 'Impossible de transférer les propositions du point.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.impossible_de_signaler_le_deplacement_du_point' => ['text' => 'Impossible de signaler le déplacement du point.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.ce_point_est_deja_en_cours_d_edition_dans_une_autre_session' => ['text' => 'Ce point est déjà en cours d’édition dans une autre session.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.ce_point_est_deja_en_cours_d_edition' => ['text' => 'Ce point est déjà en cours d’édition.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.reessayez_dans_quelques_minutes' => ['text' => ' Réessayez dans quelques minutes.', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'copy.un_point_du_pv_a_ete_modifie_value' => ['text' => 'Un point du PV a été modifié : {value}', 'context' => 'Interface text in class/dbobject/documentpvpoint.class.php'],
                'option.information' => ['text' => 'Information', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
                'option.consultation' => ['text' => 'Consultation', 'context' => 'Display label or help in a model choice catalog. Stored option values stay unchanged.'],
        ];
        }

    public const TYPE_INFORMATION = 'information';
    public const TYPE_CONSULTATION = 'consultation';
    public const TYPE_DECISION = 'decision';
    public const ITEM_TYPE_POINT = 'point';
    public const ITEM_TYPE_GROUP = 'group';
    public const EDIT_LOCK_TIMEOUT_SECONDS = 120;
    public const EDIT_TAKEOVER_GRACE_SECONDS = 8;
    public const EDIT_TAKEOVER_REQUEST_TIMEOUT_SECONDS = 20;

    public static function tableName()
    {
        return 'document_pv_point';
    }

    public static function rules()
    {
        return [
            [['IDdocument', 'title', 'pointtype'], 'required'],
            [['id', 'position', 'priority', 'desired_duration_minutes', 'actual_duration_minutes'], 'integer'],
            [['IDdocument', 'IDparent', 'IDpoint_moved_to', 'IDuser_author', 'IDholon_concerned', 'IDuser_modification', 'IDuser_editing', 'IDuser_edit_takeover_request'], 'fk'],
            [['title', 'item_type', 'author_email', 'pointtype', 'edit_lock_token', 'edit_takeover_request_token', 'edit_takeover_target_token'], 'string'],
            [['content'], 'html'],
            [['active', 'is_handled', 'is_confidential'], 'boolean'],
            [['datecreation', 'datemodification', 'dateedition', 'date_edit_takeover_request', 'date_moved', 'date_abandoned', 'handled_at'], 'datetime'],
            [['id'], 'safe'],
        ];
    }

    public static function attributeLabels()
    {
        return [
            'id' => 'ID',
            'IDdocument' => 'Document PV',
            'item_type' => 'Type d’élément',
            'IDparent' => 'Groupe parent',
            'title' => 'Titre',
            'IDuser_author' => 'Auteur',
            'author_email' => 'E-mail auteur externe',
            'IDholon_concerned' => 'Holon concerné',
            'content' => 'Texte HTML',
            'position' => 'Ordre',
            'priority' => 'Priorité',
            'desired_duration_minutes' => 'Durée souhaitée',
            'actual_duration_minutes' => 'Durée réelle',
            'pointtype' => 'Type',
            'IDuser_modification' => 'Dernière modification',
            'IDuser_editing' => 'Édition en cours',
            'edit_lock_token' => 'Jeton de verrou',
            'IDuser_edit_takeover_request' => 'Demandeur de reprise du verrou',
            'edit_takeover_request_token' => 'Jeton de reprise du verrou',
            'edit_takeover_target_token' => 'Jeton du verrou à reprendre',
            'date_edit_takeover_request' => 'Date de demande de reprise',
            'is_handled' => 'Traite',
            'handled_at' => 'Date de traitement',
            'IDpoint_moved_to' => 'Point de destination',
            'date_moved' => 'Date de déplacement',
            'date_abandoned' => 'Fin du suivi',
            'is_confidential' => 'Confidentiel',
            'active' => 'Actif',
            'dateedition' => 'Date édition',
            'datecreation' => 'Création',
            'datemodification' => 'Mise à jour',
        ];
    }

    public static function attributeDescriptions()
    {
        return [
            'title' => 'Titre du point à l’ordre du jour.',
            'item_type' => 'Distingue un point de contenu d’un groupe de classement.',
            'IDparent' => 'Groupe parent direct dans l’ordre du jour.',
            'IDuser_author' => 'Membre qui porte ou présente ce point.',
            'author_email' => 'Adresse e-mail de la personne externe qui porte ce point.',
            'IDholon_concerned' => 'Holon principal directement concerné par ce point.',
            'content' => 'Contenu HTML formaté du point.',
            'position' => 'Ordre d’affichage dans le PV.',
            'priority' => 'Priorité du point, de P1 (la plus haute) a P5.',
            'desired_duration_minutes' => 'Durée visée en minutes.',
            'actual_duration_minutes' => 'Durée observée en minutes.',
            'pointtype' => 'Nature du point: information, normal, consultation ou décision.',
            'IDuser_modification' => 'Dernière personne ayant change ce point, son ordre ou son statut.',
            'IDuser_editing' => 'Personne qui détient actuellement le verrou d’édition.',
            'edit_lock_token' => 'Jeton technique de verrouillage d’une session d’édition.',
            'IDuser_edit_takeover_request' => 'Éditeur du PV qui demande le transfert du verrou.',
            'edit_takeover_request_token' => 'Session à laquelle le verrou doit être transféré.',
            'edit_takeover_target_token' => 'Session invitée a enregistrer avant le transfert.',
            'date_edit_takeover_request' => 'Début du délai laisse à la session actuelle pour enregistrer.',
            'is_handled' => 'Indique si le point a déjà été traité en réunion.',
            'handled_at' => 'Date et heure du dernier passage du point au statut traite.',
            'IDpoint_moved_to' => 'Point copie dans une réunion suivante ; le point source reste non traité et ne peut plus être importé.',
            'date_moved' => 'Conserve le déplacement même si le point de destination est supprimé.',
            'date_abandoned' => 'Point conservé dans son PV, sans traitement supplémentaire attendu.',
            'is_confidential' => 'Réserve ce point aux personnes présentes à la réunion, à l’éditeur du PV et à la personne qui le porte.',
        ];
    }

    public static function attributeLength()
    {
        return [
            'title' => 80,
            'item_type' => 20,
            'author_email' => 250,
            'pointtype' => 20,
            'edit_lock_token' => 80,
            'edit_takeover_request_token' => 80,
            'edit_takeover_target_token' => 80,
        ];
    }

    public static function attributeValues()
    {
        $priorityValues = [];
        for ($level = 1; $level <= 5; $level++) {
            $priorityValues[] = [(string)$level, 'P' . (string)$level];
        }

        return [
            'priority' => $priorityValues,
        ];
    }

    public static function getOrder()
    {
        return 'position ASC, id ASC';
    }

    public static function normalizePriority($value): int
    {
        $value = (int)$value;
        return $value >= 1 && $value <= 5 ? $value : 3;
    }

    public static function handleUserDeparture($organizationId, $userId, $ghostUserId)
    {
        return self::execute("UPDATE document_pv_point p INNER JOIN document d ON d.id = p.IDdocument SET p.IDuser_author = CASE WHEN p.IDuser_author = :source_author THEN CASE WHEN d.active = 0 OR d.pvstage = 'validated' THEN :ghost_author ELSE NULL END ELSE p.IDuser_author END, p.IDuser_modification = CASE WHEN p.IDuser_modification = :source_modification THEN NULL ELSE p.IDuser_modification END, p.IDuser_editing = CASE WHEN p.IDuser_editing = :source_editing THEN NULL ELSE p.IDuser_editing END WHERE d.IDorganization = :organization_id", array('source_author' => (int)$userId, 'source_modification' => (int)$userId, 'source_editing' => (int)$userId, 'ghost_author' => (int)$ghostUserId, 'organization_id' => (int)$organizationId));
    }

    public static function hasPointTable(): bool
    {
        return self::tableExists(self::tableName());
    }

    public static function getPointTypeCatalog(): array
    {
        return [
            self::TYPE_INFORMATION => self::uiMessage('option.information'),
            self::TYPE_CONSULTATION => self::uiMessage('option.consultation'),
            self::TYPE_DECISION => self::uiMessage('copy.decision'),
        ];
    }

    public static function normalizePointType($value): string
    {
        $value = trim(mb_strtolower((string)$value, 'UTF-8'));
        if ($value === 'normal') {
            return self::TYPE_CONSULTATION;
        }

        return array_key_exists($value, self::getPointTypeCatalog())
            ? $value
            : self::TYPE_INFORMATION;
    }

    public static function normalizeItemType($value): string
    {
        return trim(mb_strtolower((string)$value, 'UTF-8')) === self::ITEM_TYPE_GROUP
            ? self::ITEM_TYPE_GROUP
            : self::ITEM_TYPE_POINT;
    }

    public function isGroup(): bool
    {
        return self::normalizeItemType($this->get('item_type')) === self::ITEM_TYPE_GROUP;
    }

    public function isConfidential(): bool
    {
        return !$this->isGroup() && !empty($this->get('is_confidential'));
    }

    public static function buildReportPositionMap(iterable $items): array
    {
        $childrenByParent = [];
        foreach ($items as $item) {
            if ($item instanceof self && (int)$item->getId() > 0) {
                $childrenByParent[max(0, (int)$item->get('IDparent'))][] = $item;
            }
        }
        $positions = [];
        foreach ($childrenByParent as $siblings) {
            usort($siblings, static fn(self $left, self $right): int =>
                ((int)$left->get('position') <=> (int)$right->get('position')) ?: ((int)$left->getId() <=> (int)$right->getId()));
            $datedPoints = [];
            $datedSlots = [];
            foreach ($siblings as $index => $item) {
                $positions[(int)$item->getId()] = $index + 1;
                if (!$item->isGroup() && $item->isHandled() && $item->get('handled_at') instanceof \DateTimeInterface) {
                    $datedPoints[] = $item;
                    $datedSlots[] = $index + 1;
                }
            }
            // Stable sorting keeps the agenda order for simultaneous completions.
            // Groups, unfinished points and legacy undated points keep their slots.
            usort($datedPoints, static fn(self $left, self $right): int =>
                $left->get('handled_at')->getTimestamp() <=> $right->get('handled_at')->getTimestamp());
            foreach ($datedPoints as $index => $item) {
                $positions[(int)$item->getId()] = $datedSlots[$index];
            }
        }
        return $positions;
    }

    public static function reorderByHandledTimeForDocument(int $documentId, int $userId): void
    {
        $pdo = self::getPdo();
        if (!$pdo || !$pdo->inTransaction()) {
            throw new \LogicException('PV report ordering requires a transaction.');
        }
        $rows = self::fetchAll('SELECT * FROM document_pv_point WHERE IDdocument = :document AND active = 1 ORDER BY id FOR UPDATE', ['document' => $documentId]);
        $points = [];
        foreach ($rows as $row) {
            $point = new self();
            $point->hydrateFromDatabaseRow($row, true);
            $points[] = $point;
        }
        $positions = self::buildReportPositionMap($points);
        $statement = $pdo->prepare('UPDATE document_pv_point SET position = :position, IDuser_modification = :user, datemodification = :date WHERE id = :id AND IDdocument = :document');
        foreach ($points as $point) {
            $id = (int)$point->getId();
            if ((int)$point->get('position') === $positions[$id]) continue;
            $statement->execute(['position' => $positions[$id], 'user' => $userId > 0 ? $userId : null,
                'date' => date('Y-m-d H:i:s'), 'id' => $id, 'document' => $documentId]);
            unset(self::$preload['document_pv_point_' . $id]);
        }
    }

    public static function buildHierarchyPositionLabels(iterable $items, array $positionOverrides = []): array
    {
        $childrenByParent = [];
        foreach ($items as $item) {
            if (!($item instanceof self) || (int)$item->getId() <= 0) {
                continue;
            }
            $childrenByParent[max(0, (int)$item->get('IDparent'))][] = $item;
        }

        foreach ($childrenByParent as &$siblings) {
            usort($siblings, static function (self $left, self $right) use ($positionOverrides): int {
                $positionComparison = ($positionOverrides[$left->getId()] ?? (int)$left->get('position'))
                    <=> ($positionOverrides[$right->getId()] ?? (int)$right->get('position'));
                return $positionComparison !== 0
                    ? $positionComparison
                    : (int)$left->getId() <=> (int)$right->getId();
            });
        }
        unset($siblings);

        $labels = [];
        $visited = [];
        $appendLabels = function (int $parentId, string $prefix = '') use (&$appendLabels, &$labels, &$visited, $childrenByParent): void {
            $index = 0;
            foreach ($childrenByParent[$parentId] ?? [] as $item) {
                $itemId = (int)$item->getId();
                if ($itemId <= 0 || isset($visited[$itemId])) {
                    continue;
                }
                $visited[$itemId] = true;
                $index++;
                $label = $prefix === '' ? (string)$index : $prefix . '.' . $index;
                $labels[$itemId] = $label;
                if ($item->isGroup()) {
                    $appendLabels($itemId, $label);
                }
            }
        };
        $appendLabels(0);

        return $labels;
    }

    public static function buildHierarchyPositionLabelsForDocument(int $documentId): array
    {
        $items = new \dbObject\ArrayDocumentPvPoint();
        $items->loadForDocument($documentId, true);
        return self::buildHierarchyPositionLabels($items);
    }

    protected static function resolveNextPositionForDocument(int $documentId, int $parentId = 0): int
    {
        return max(
            1,
            (int)self::fetchValue(
                "SELECT COALESCE(MAX(position), 0) + 1
                FROM document_pv_point
                WHERE IDdocument = :document_id
                  AND COALESCE(IDparent, 0) = :parent_id",
                ['document_id' => $documentId, 'parent_id' => max(0, $parentId)]
            )
        );
    }

    protected static function resolveUserDisplayNameById(int $userId, int $organizationId = 0): string
    {
        $userId = (int)$userId;
        $organizationId = (int)$organizationId;
        if ($userId <= 0) {
            return '';
        }

        if ($organizationId > 0) {
            $membership = new \dbObject\UserOrganization();
            if ($membership->load([
                ['IDuser', $userId],
                ['IDorganization', $organizationId],
            ])) {
                return trim((string)$membership->getUserDisplayName());
            }
        }

        $user = new \dbObject\User();
        if (!$user->load($userId)) {
            return '';
        }

        $fullName = trim((string)$user->get('firstname') . ' ' . (string)$user->get('lastname'));
        if ($fullName !== '') {
            return $fullName;
        }

        $username = trim((string)$user->get('username'));
        if ($username !== '') {
            return $username;
        }

        return trim((string)$user->get('email'));
    }

    public static function getUserDisplayNameForOrganization(int $userId, int $organizationId = 0): string
    {
        return self::resolveUserDisplayNameById($userId, $organizationId);
    }

    protected static function resolveHolonLabelById(int $holonId): string
    {
        if ($holonId <= 0) {
            return '';
        }

        $holon = new \dbObject\Holon();
        if (!$holon->load($holonId)) {
            return '';
        }

        return trim((string)$holon->getFullDisplayName());
    }

    protected static function resolveDocumentContextCircleId(\dbObject\Document $document): int
    {
        $documentHolonId = (int)$document->get('IDholon');
        if ($documentHolonId <= 0 && method_exists($document, 'getAssociatedEvent')) {
            $event = $document->getAssociatedEvent();
            if ($event instanceof \dbObject\Event) {
                $documentHolonId = (int)$event->get('IDholon');
            }
        }

        if ($documentHolonId <= 0) {
            return 0;
        }

        $holon = new \dbObject\Holon();
        if (!$holon->load($documentHolonId)) {
            return 0;
        }

        $circle = $holon->getContainingCircle(true);
        return $circle instanceof \dbObject\Holon ? (int)$circle->getId() : 0;
    }

    protected static function buildConcernedHolonSortKey(string $value): string
    {
        $value = trim(mb_strtolower($value, 'UTF-8'));
        $transliterated = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        if (is_string($transliterated) && $transliterated !== '') {
            $value = $transliterated;
        }

        return preg_replace('/[^a-z0-9]+/', ' ', $value) ?? '';
    }

    public static function buildConcernedHolonOptionsForDocument(\dbObject\Document $document, int $userId): array
    {
        $userId = (int)$userId;
        $organizationId = (int)$document->get('IDorganization');
        if ($userId <= 0 || $organizationId <= 0) {
            return [];
        }

        $assignments = [];
        $contextCircleId = self::resolveDocumentContextCircleId($document);

        $rootHolon = null;
        $organization = new \dbObject\Organization();
        if ($organization->load($organizationId)) {
            $rootHolon = $organization->getEnabledStructuralRootHolon();
        }

        if ($rootHolon instanceof \dbObject\Holon) {
            $assignments = $rootHolon->getVisibleRoleAssignmentsForUser($userId, [
                'organizationId' => $organizationId,
                'includeDescendants' => true,
                'contextCircleId' => $contextCircleId,
            ]);
        }

        if (count($assignments) === 0) {
            $contextCircleId = self::resolveDocumentContextCircleId($document);
            $contextHolon = new \dbObject\Holon();
            if ($contextCircleId > 0 && $contextHolon->load($contextCircleId)) {
                $assignments = $contextHolon->getVisibleRoleAssignmentsForUser($userId, [
                    'organizationId' => $organizationId,
                    'includeDescendants' => true,
                ]);
            }
        }

        $options = [];
        foreach ($assignments as $assignment) {
            $holonId = (int)($assignment['holonId'] ?? 0);
            if ($holonId <= 0 || isset($options[$holonId])) {
                continue;
            }

            $label = trim((string)($assignment['displayName'] ?? ($assignment['name'] ?? '')));
            if ($label === '') {
                $label = self::resolveHolonLabelById($holonId);
            }
            if ($label === '') {
                $label = 'Role #' . $holonId;
            }

            $circleId = (int)($assignment['circleId'] ?? 0);
            $circleLabel = trim((string)($assignment['circleLabel'] ?? ''));
            $isLocal = $contextCircleId > 0 && (
                $circleId === $contextCircleId
                || (!empty($assignment['isLinkedToContext']) && (int)($assignment['contextCircleId'] ?? 0) === $contextCircleId)
            );
            $displayLabel = $label;
            if (!$isLocal && $circleLabel !== '') {
                $displayLabel .= ' (' . $circleLabel . ')';
            }

            $options[$holonId] = [
                'id' => $holonId,
                'label' => $displayLabel,
                'isLocal' => $isLocal,
                'circleId' => $circleId,
                'circleLabel' => $circleLabel,
                'sortLabel' => $label,
            ];
        }

        $options = array_values($options);
        usort($options, static function (array $left, array $right): int {
            $leftIsLocal = !empty($left['isLocal']);
            $rightIsLocal = !empty($right['isLocal']);
            if ($leftIsLocal !== $rightIsLocal) {
                return $leftIsLocal ? -1 : 1;
            }

            $comparison = strnatcasecmp(
                self::buildConcernedHolonSortKey((string)($left['sortLabel'] ?? $left['label'] ?? '')),
                self::buildConcernedHolonSortKey((string)($right['sortLabel'] ?? $right['label'] ?? ''))
            );
            if ($comparison !== 0) {
                return $comparison;
            }

            $comparison = strnatcasecmp(
                self::buildConcernedHolonSortKey((string)($left['circleLabel'] ?? '')),
                self::buildConcernedHolonSortKey((string)($right['circleLabel'] ?? ''))
            );
            if ($comparison !== 0) {
                return $comparison;
            }

            return (int)($left['id'] ?? 0) <=> (int)($right['id'] ?? 0);
        });

        foreach ($options as &$option) {
            unset($option['circleId'], $option['circleLabel'], $option['sortLabel']);
        }
        unset($option);

        return $options;
    }

    public static function concernedHolonIsAllowedForDocument(\dbObject\Document $document, int $userId, int $holonId): bool
    {
        $holonId = (int)$holonId;
        if ($holonId <= 0) {
            return true;
        }

        foreach (self::buildConcernedHolonOptionsForDocument($document, $userId) as $option) {
            if ((int)($option['id'] ?? 0) === $holonId) {
                return true;
            }
        }

        return false;
    }

    public function getPointTypeLabel(): string
    {
        $catalog = self::getPointTypeCatalog();
        $pointType = self::normalizePointType($this->get('pointtype'));
        return (string)($catalog[$pointType] ?? $catalog[self::TYPE_INFORMATION]);
    }

    public function getAuthorDisplayName(int $organizationId = 0): string
    {
        $userLabel = self::resolveUserDisplayNameById((int)$this->get('IDuser_author'), $organizationId);
        if ($userLabel !== '') {
            return $userLabel;
        }

        $email = trim((string)$this->get('author_email'));
        $document = new Document();
        return $email !== '' && $document->load((int)$this->get('IDdocument'))
            ? $document->getExternalParticipantDisplayName($email) : $email;
    }

    public function getConcernedHolonLabel(): string
    {
        return self::resolveHolonLabelById((int)$this->get('IDholon_concerned'));
    }

    public function getAddressedHolonItems(): array
    {
        if (!self::tableExists('document_pv_point_holon') || !self::tableExists('holon')) {
            return [];
        }

        $rows = self::fetchAll(
            "SELECT
                h.id,
                h.name,
                h.nomcomplet,
                l.position
            FROM document_pv_point_holon l
            INNER JOIN holon h
                ON h.id = l.IDholon
            WHERE l.IDdocument_pv_point = :point_id
              AND COALESCE(h.active, 1) = 1
              AND COALESCE(h.visible, 1) = 1
            ORDER BY COALESCE(l.position, 0) ASC, h.id ASC",
            ['point_id' => (int)$this->getId()]
        );

        if (!is_array($rows)) {
            return [];
        }

        $items = [];
        foreach ($rows as $row) {
            $label = trim((string)($row['nomcomplet'] ?? ''));
            if ($label === '') {
                $label = trim((string)($row['name'] ?? ''));
            }

            if ($label === '') {
                $label = \dbObject\Organization::formatLexiconText('Holon #') . (int)($row['id'] ?? 0);
            }

            $items[] = [
                'id' => (int)($row['id'] ?? 0),
                'label' => $label,
            ];
        }

        return $items;
    }

    public function getTensionItems(int $organizationId = 0, ?int $viewerUserId = null): array
    {
        if (!self::tableExists('document_pv_point_tension') || !self::tableExists('tension')) {
            return [];
        }
        if ($organizationId <= 0) {
            $document = new Document();
            if (!$document->load((int)$this->get('IDdocument'))) {
                return [];
            }
            $organizationId = (int)$document->get('IDorganization');
        }
        $viewer = ObjectVisibility::buildCurrentViewerContext($organizationId, $viewerUserId);
        if ($viewer['type'] !== 'user') {
            return [];
        }

        $rows = self::fetchAll(
            "SELECT t.*
            FROM document_pv_point_tension l
            INNER JOIN tension t
                ON t.id = l.IDtension
            WHERE l.IDdocument_pv_point = :point_id
              AND COALESCE(t.active, 1) = 1
            ORDER BY COALESCE(l.position, 0) ASC, t.id ASC",
            ['point_id' => (int)$this->getId()]
        );

        if (!is_array($rows)) {
            return [];
        }

        $items = [];
        foreach ($rows as $row) {
            $tension = new Tension();
            if (!$tension->hydrateFromDatabaseRow($row, true) || !$tension->viewerCanSee($viewer)) {
                continue;
            }
            $label = trim((string)$tension->get('title'));
            if ($label === '') {
                $label = 'Tension #' . (int)$tension->getId();
            }

            $items[] = [
                'id' => (int)$tension->getId(),
                'label' => $label,
            ];
        }

        return $items;
    }

    public function getDurationMinutesValue(string $field): ?int
    {
        $value = $this->get($field);
        if ($value === null || $value === '') {
            return null;
        }

        return max(0, (int)$value);
    }

    public function isHandled(): bool
    {
        return (int)$this->get('is_handled') === 1;
    }

    public function isMoved(): bool
    {
        return (int)$this->get('IDpoint_moved_to') > 0 || !empty($this->get('date_moved'));
    }

    public function isAbandoned(): bool
    {
        return !empty($this->get('date_abandoned'));
    }

    public static function canImportIntoDocument(Document $destination, int $userId): bool
    {
        return $userId > 0 && !empty($destination->get('active')) && !$destination->isPvTemplate()
            && $destination->canUserOpenPvEditor($userId, (int)$destination->get('IDorganization'))
            && in_array($destination->getPvStage(), [Document::PV_STAGE_PREPARATION, Document::PV_STAGE_MEETING], true)
            && (!$destination->isPvEditor($userId)
                || $destination->canUserManagePvStructure((int)$destination->get('IDorganization'), $userId));
    }

    private static function meetingDate(Document $document): \DateTimeInterface
    {
        $event = $document->getAssociatedEvent();
        $date = $event instanceof Event ? $event->get('start_at') : null;
        return $date instanceof \DateTimeInterface ? $date
            : ($document->get('datecreation') instanceof \DateTimeInterface ? $document->get('datecreation') : new \DateTimeImmutable());
    }

    private static function movementDestinationLink(Document $destination): string
    {
        $url = '/omo/?oid=' . (int)$destination->get('IDorganization') . '#documents-d' . (int)$destination->getId();
        $label = trim((string)$destination->get('title')) . ' (' . self::meetingDate($destination)->format('d.m.Y H:i') . ')';
        return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</a>';
    }

    /** Follow the immediate target's location, stopping at each retained source notice. */
    private function resolveMovementNotice(string $content, int $organizationId): string
    {
        $targetId = (int)$this->get('IDpoint_moved_to');
        if ($targetId <= 0 || $targetId === (int)$this->getId()) return $content;
        $source = new Document();
        if (!$source->load((int)$this->get('IDdocument'))) return $content;
        $sourceOrganizationId = (int)$source->get('IDorganization');
        if ($sourceOrganizationId <= 0 || ($organizationId > 0 && $organizationId !== $sourceOrganizationId)) return $content;
        $target = new self();
        $destination = new Document();
        if (!$target->load($targetId, true) || empty($target->get('active'))
            || !$destination->load((int)$target->get('IDdocument'), true)
            || empty($destination->get('active')) || !$destination->isPvDocument()
            || (int)$destination->get('IDorganization') !== $sourceOrganizationId) return $content;
        $link = self::movementDestinationLink($destination);
        // Existing notices contain this canonical link, so they also work without a migration.
        $pattern = '~<a\b[^>]*\bhref=(["\'])/omo/\?oid=' . $sourceOrganizationId . '#documents-d[0-9]+\1[^>]*>.*?</a>~is';
        return preg_replace_callback($pattern, static fn(): string => $link, $content, 1) ?? $content;
    }

    public function getMovementDestinationUrl(int $organizationId): string
    {
        return $this->getMovementDestinationData($organizationId)['url'] ?? '';
    }

    public function getMovementDestinationData(int $organizationId): array
    {
        if (!$this->isMoved() || $organizationId <= 0) return [];
        $notice = $this->resolveMovementNotice((string)$this->get('content'), $organizationId);
        $pattern = '~<a\b[^>]*\bhref=(["\'])(/omo/\?oid=' . $organizationId . '#documents-d[0-9]+)\1[^>]*>(.*?)</a>~is';
        if (!preg_match($pattern, $notice, $match)) return [];
        return [
            'url' => $match[2],
            'label' => trim(html_entity_decode(strip_tags($match[3]), ENT_QUOTES | ENT_HTML5, 'UTF-8')),
        ];
    }

    private function canMoveToDocument(Document $source, Document $destination, int $userId, string $scope, string $members, string $period): bool
    {
        $organizationId = (int)$destination->get('IDorganization');
        if (($members === 'all' ? !$destination->isPvEditor($userId) : !$this->isEditableByUser($userId))
            || $this->isGroup() || $this->isHandled() || $this->isMoved() || $this->isAbandoned() || empty($this->get('active'))
            || empty($source->get('active')) || $source->isPvTemplate()
            || (int)$source->getId() === (int)$destination->getId()
            || (int)$source->get('IDorganization') !== $organizationId
            || ($period === 'after'
                ? self::meetingDate($source) <= self::meetingDate($destination)
                : self::meetingDate($source) >= self::meetingDate($destination))
            || ($scope !== 'global' && $source->getPvContextHolonId() !== $destination->getPvContextHolonId())
            || !($source->canUserOpenPvEditor($userId, $organizationId) || $source->canUserViewPvReadOnly($userId, $organizationId))
            || !$source->canUserViewPvPoint($this, $userId)) {
            return false;
        }
        // Reading a PV alone does not authorize replacing its content.
        return $this->isEditableByUser($userId) || $source->isPvCreatorOrEditor($userId)
            || $source->hasObjectPermission('CAN_EDIT_DOCUMENT', $userId);
    }

    /** Keyset pagination also advances over candidates filtered out by access checks. */
    public static function getImportablePage(Document $destination, int $userId, string $scope = 'local', array $cursor = [], int $limit = 20, string $members = 'mine', string $period = 'before'): array
    {
        if (!self::canImportIntoDocument($destination, $userId) || ($members === 'all' && !$destination->isPvEditor($userId))) {
            return ['items' => [], 'cursor' => null, 'hasMore' => false];
        }
        $limit = max(1, min(50, $limit));
        $dateSql = 'COALESCE(e.start_at, d.datecreation)';
        $dateComparison = $period === 'after' ? '>' : '<';
        $where = "d.IDorganization = :organization_id AND d.id <> :destination_id
            AND d.documenttype = 'pv' AND d.active = 1 AND COALESCE(d.is_template, 0) = 0
            AND p.active = 1 AND COALESCE(p.item_type, 'point') = 'point'
            AND p.is_handled = 0 AND p.IDpoint_moved_to IS NULL AND p.date_moved IS NULL AND p.date_abandoned IS NULL
            AND $dateSql $dateComparison :destination_date";
        $params = ['organization_id' => (int)$destination->get('IDorganization'),
            'destination_id' => (int)$destination->getId(), 'destination_date' => self::meetingDate($destination)->format('Y-m-d H:i:s')];
        if ($members !== 'all') {
            $where .= ' AND p.IDuser_author = :author_user_id';
            $params['author_user_id'] = $userId;
        }
        if ($scope !== 'global') {
            $where .= ' AND COALESCE(NULLIF(d.IDholon, 0), e.IDholon, 0) = :holon_id';
            $params['holon_id'] = $destination->getPvContextHolonId();
        }
        $items = [];
        $documents = [];
        if (!is_string($cursor['date'] ?? null) || !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $cursor['date'])
            || !is_numeric($cursor['id'] ?? null) || (int)$cursor['id'] <= 0) {
            $cursor = [];
        }
        // Bound each response's work even when most candidates are inaccessible.
        for ($scanned = 0; $scanned < 400 && count($items) < $limit;) {
            $cursorWhere = '';
            $queryParams = $params;
            if (!empty($cursor['date']) && !empty($cursor['id'])) {
                $cursorWhere = " AND ($dateSql < :cursor_date OR ($dateSql = :cursor_tie_date AND p.id < :cursor_id))";
                $queryParams += ['cursor_date' => (string)$cursor['date'], 'cursor_tie_date' => (string)$cursor['date'], 'cursor_id' => (int)$cursor['id']];
            }
            $rows = self::fetchAll("SELECT p.id, p.IDdocument, p.title, LEFT(p.content, 4096) AS content_preview, p.item_type, p.active, p.is_handled,
                p.IDpoint_moved_to, p.date_moved, p.date_abandoned, p.IDuser_author, p.author_email, p.is_confidential, p.priority,
                p.pointtype, p.desired_duration_minutes, p.IDuser_editing, p.edit_lock_token, p.dateedition,
                $dateSql AS meeting_date FROM document_pv_point p
                INNER JOIN document d ON d.id = p.IDdocument LEFT JOIN event e ON e.id = d.IDevent
                WHERE $where $cursorWhere ORDER BY $dateSql DESC, p.id DESC LIMIT 50", $queryParams);
            if (!is_array($rows)) {
                throw new \RuntimeException('Impossible de charger les points.');
            }
            if (!$rows) {
                return ['items' => $items, 'cursor' => null, 'hasMore' => false];
            }
            foreach ($rows as $row) {
                $scanned++;
                $cursor = ['date' => (string)$row['meeting_date'], 'id' => (int)$row['id']];
                $sourceId = (int)$row['IDdocument'];
                if (!isset($documents[$sourceId])) {
                    $documents[$sourceId] = new Document();
                    $documents[$sourceId]->load($sourceId);
                }
                $source = $documents[$sourceId];
                $point = new self();
                $point->hydrateFromDatabaseRow($row, false);
                if ($point->canMoveToDocument($source, $destination, $userId, $scope, $members, $period)) {
                    $items[] = ['id' => (int)$point->getId(), 'title' => (string)$point->get('title'),
                        'contentPreview' => self::firstContentLine((string)($row['content_preview'] ?? '')),
                        'meetingTitle' => (string)$source->get('title'), 'meetingDate' => self::meetingDate($source)->format('d.m.Y H:i'),
                        'priority' => self::normalizePriority($point->get('priority')), 'pointType' => self::normalizePointType($point->get('pointtype')),
                        'duration' => $point->getDurationMinutesValue('desired_duration_minutes'),
                        'author' => $point->getAuthorDisplayName((int)$destination->get('IDorganization')),
                        'isLocked' => $point->isEditLockActive()];
                }
                if (count($items) >= $limit) {
                    return ['items' => $items, 'cursor' => $cursor, 'hasMore' => true];
                }
            }
            if (count($rows) < 50) {
                return ['items' => $items, 'cursor' => null, 'hasMore' => false];
            }
        }
        return ['items' => $items, 'cursor' => $cursor, 'hasMore' => true];
    }

    /** Plain first visible line, with bounded work and no rich content in the picker. */
    private static function firstContentLine(string $content): string
    {
        $content = preg_replace('~<(script|style)\b[^>]*>.*?(?:</\1\s*>|$)~is', '', $content);
        if (str_contains($content, '<')) {
            $content = preg_replace('/[\r\n]+/', ' ', $content);
            $content = preg_replace('~<br\b[^>]*>|</(?:p|div|li|h[1-6]|blockquote|pre|tr)\s*>~i', "\n", $content);
        }
        $text = html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        foreach (preg_split('/\R/u', $text) as $line) {
            $line = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $line));
            if ($line !== '') {
                return mb_strlen($line, 'UTF-8') > 500 ? mb_substr($line, 0, 500, 'UTF-8') . '...' : $line;
            }
        }
        return '';
    }

    /** Move open agenda points, or copy and annotate closed minutes, in one transaction. */
    public static function importIntoDocument(Document $destination, array $pointIds, int $userId, string $scope, string $notice, string $members = 'mine', string $period = 'before'): array
    {
        $pointIds = array_values(array_unique(array_filter(array_map('intval', $pointIds), static fn(int $id): bool => $id > 0)));
        if (count($pointIds) > 200) return ['status' => false, 'text' => self::uiMessage('selectionnez_au_maximum_200_points_par_importation')];
        $pdo = self::getPdo();
        if (!$pdo || !$pointIds || !self::canImportIntoDocument($destination, $userId)
            || ($members === 'all' && !$destination->isPvEditor($userId))) {
            return ['status' => false, 'text' => self::uiMessage('importation_refusee')];
        }
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            else $pdo->exec('SAVEPOINT pv_point_import');
            $destinationRow = self::fetchRow('SELECT * FROM document WHERE id = :id FOR UPDATE', ['id' => (int)$destination->getId()]);
            if (!$destinationRow) throw new \RuntimeException(self::uiMessage('copy.reunion_destination_indisponible'));
            $destination->hydrateFromDatabaseRow($destinationRow, true);
            if (!self::canImportIntoDocument($destination, $userId)
                || ($members === 'all' && !$destination->isPvEditor($userId))) throw new \RuntimeException(self::uiMessage('importation_refusee'));
            $placeholders = [];
            $params = [];
            foreach ($pointIds as $index => $id) {
                $placeholders[] = ':point_' . $index;
                $params['point_' . $index] = $id;
            }
            $rows = self::fetchAll('SELECT * FROM document_pv_point WHERE id IN (' . implode(',', $placeholders) . ') ORDER BY id FOR UPDATE', $params);
            if (!is_array($rows) || count($rows) !== count($pointIds)) throw new \RuntimeException(self::uiMessage('copy.un_point_selectionne_est_indisponible'));
            $sources = [];
            $sourceStages = [];
            foreach ($rows as $row) {
                $point = new self();
                $point->hydrateFromDatabaseRow($row, true);
                $source = new Document();
                $sourceRow = self::fetchRow('SELECT * FROM document WHERE id = :id FOR UPDATE', ['id' => (int)$point->get('IDdocument')]);
                if (!$sourceRow || !$source->hydrateFromDatabaseRow($sourceRow, true)
                    || !$point->canMoveToDocument($source, $destination, $userId, $scope, $members, $period)) {
                    throw new \RuntimeException(self::uiMessage('copy.un_point_selectionne_a_change_ou_ne_peut_plus_etre_importe'));
                }
                if ($point->isEditLockActive()) throw new \RuntimeException(self::uiMessage('copy.un_point_selectionne_est_en_cours_d_edition'));
                $sources[(int)$point->getId()] = $point;
                $sourceStages[(int)$point->getId()] = $source->getPvStage();
            }
            $importedIds = [];
            foreach ($pointIds as $id) {
                $sourcePoint = $sources[$id];
                if (in_array($sourceStages[$id], [Document::PV_STAGE_PREPARATION, Document::PV_STAGE_MEETING], true)) {
                    $sourcePoint->set('IDdocument', (int)$destination->getId());
                    $sourcePoint->set('IDparent', null);
                    $sourcePoint->set('position', 0);
                    $sourcePoint->set('IDuser_modification', $userId);
                    foreach (['IDuser_editing', 'edit_lock_token', 'dateedition', 'IDuser_edit_takeover_request', 'edit_takeover_request_token', 'edit_takeover_target_token', 'date_edit_takeover_request'] as $field) $sourcePoint->set($field, null);
                    // Both the source row and meeting stage are locked above.
                    if (empty($sourcePoint->savePointValues()['status'])) throw new \RuntimeException(self::uiMessage('copy.impossible_de_deplacer_le_point'));
                    $importedIds[] = $id;
                    continue;
                }
                $copy = new self();
                foreach (['title', 'content', 'priority', 'pointtype', 'desired_duration_minutes', 'IDuser_author', 'author_email', 'IDholon_concerned', 'is_confidential'] as $field) {
                    $copy->set($field, $sourcePoint->get($field));
                }
                $copy->set('IDdocument', (int)$destination->getId());
                $copy->set('item_type', self::ITEM_TYPE_POINT);
                $copy->set('IDuser_modification', $userId);
                $copy->set('is_handled', 0);
                $copy->set('active', 1);
                if (empty($copy->save()['status'])) throw new \RuntimeException('Impossible de copier un point.');
                foreach ([['ArrayDocumentPvPointHolon', 'DocumentPvPointHolon', 'IDholon'], ['ArrayDocumentPvPointTension', 'DocumentPvPointTension', 'IDtension']] as [$arrayClass, $linkClass, $field]) {
                    $arrayClass = __NAMESPACE__ . '\\' . $arrayClass;
                    $linkClass = __NAMESPACE__ . '\\' . $linkClass;
                    $links = new $arrayClass();
                    $links->load(['where' => [['field' => 'IDdocument_pv_point', 'value' => $id]]]);
                    foreach ($links as $link) {
                        $newLink = new $linkClass();
                        $newLink->set('IDdocument_pv_point', (int)$copy->getId());
                        $newLink->set($field, $link->get($field));
                        $newLink->set('position', $link->get('position'));
                        if (empty($newLink->save()['status'])) throw new \RuntimeException('Impossible de copier les liens du point.');
                    }
                }
                foreach (DeferredProposal::getForPvPoint($id, true) as $proposal) {
                    $proposal->set('IDdocument_pv_point', (int)$copy->getId());
                    if (empty($proposal->save()['status'])) throw new \RuntimeException(self::uiMessage('copy.impossible_de_transferer_les_propositions_du_point'));
                }
                $link = self::movementDestinationLink($destination);
                $sourcePoint->set('content', '<p>' . str_replace('{meeting}', $link, htmlspecialchars($notice, ENT_QUOTES, 'UTF-8')) . '</p>');
                $sourcePoint->set('IDpoint_moved_to', (int)$copy->getId());
                $sourcePoint->set('date_moved', new \DateTimeImmutable());
                $sourcePoint->set('IDuser_modification', $userId);
                foreach (['IDuser_editing', 'edit_lock_token', 'dateedition', 'IDuser_edit_takeover_request', 'edit_takeover_request_token', 'edit_takeover_target_token', 'date_edit_takeover_request'] as $field) $sourcePoint->set($field, null);
                if (empty($sourcePoint->save()['status'])) throw new \RuntimeException(self::uiMessage('copy.impossible_de_signaler_le_deplacement_du_point'));
                $importedIds[] = (int)$copy->getId();
            }
            if ($ownsTransaction) $pdo->commit();
            else $pdo->exec('RELEASE SAVEPOINT pv_point_import');
            return ['status' => true, 'pointIds' => $importedIds];
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                if ($ownsTransaction) $pdo->rollBack();
                else $pdo->exec('ROLLBACK TO SAVEPOINT pv_point_import');
            }
            return ['status' => false, 'text' => $exception->getMessage()];
        }
    }

    /** Close follow-up without deleting the source or marking it as handled in a meeting. */
    public static function abandonFromImport(Document $destination, int $pointId, int $userId, string $scope = 'local', string $members = 'mine', string $period = 'before'): array
    {
        $pdo = self::getPdo();
        if (!$pdo || $pointId <= 0 || !self::canImportIntoDocument($destination, $userId)
            || ($members === 'all' && !$destination->isPvEditor($userId))) {
            return ['status' => false, 'text' => self::uiMessage('fin_du_suivi_refusee')];
        }
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            else $pdo->exec('SAVEPOINT pv_point_abandon');
            // Use the same lock order and eligibility checks as imports.
            $destinationRow = self::fetchRow('SELECT * FROM document WHERE id = :id FOR UPDATE', ['id' => (int)$destination->getId()]);
            if (!$destinationRow) throw new \RuntimeException('Réunion de destination indisponible.');
            $destination->hydrateFromDatabaseRow($destinationRow, true);
            if (!self::canImportIntoDocument($destination, $userId)
                || ($members === 'all' && !$destination->isPvEditor($userId))) throw new \RuntimeException('Fin du suivi refusée.');
            $row = self::fetchRow('SELECT * FROM document_pv_point WHERE id = :id FOR UPDATE', ['id' => $pointId]);
            $point = new self();
            if (!$row || !$point->hydrateFromDatabaseRow($row, true)) throw new \RuntimeException('Point indisponible.');
            $source = new Document();
            $sourceRow = self::fetchRow('SELECT * FROM document WHERE id = :id FOR UPDATE', ['id' => (int)$point->get('IDdocument')]);
            if (!$sourceRow || !$source->hydrateFromDatabaseRow($sourceRow, true)
                || !$point->canMoveToDocument($source, $destination, $userId, $scope, $members, $period)) {
                throw new \RuntimeException('Ce point a changé ou ne peut plus être clôturé.');
            }
            if ($point->isEditLockActive()) throw new \RuntimeException('Ce point est en cours d’édition.');
            $point->set('date_abandoned', new \DateTimeImmutable());
            $point->set('IDuser_modification', $userId);
            if (empty($point->save()['status'])) throw new \RuntimeException('Impossible de terminer le suivi du point.');
            if ($ownsTransaction) $pdo->commit();
            else $pdo->exec('RELEASE SAVEPOINT pv_point_abandon');
            return ['status' => true];
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                if ($ownsTransaction) $pdo->rollBack();
                else $pdo->exec('ROLLBACK TO SAVEPOINT pv_point_abandon');
            }
            return ['status' => false, 'text' => $exception->getMessage()];
        }
    }

    public static function getEditLockTimeoutSeconds(): int
    {
        return self::EDIT_LOCK_TIMEOUT_SECONDS;
    }

    public static function refreshEditLocksForSession(
        int $documentId,
        int $organizationId,
        int $userId,
        string $lockToken,
        array $pointIds
    ): bool {
        $lockToken = trim($lockToken);
        $pointIds = array_values(array_unique(array_filter(array_map('intval', $pointIds), static function ($pointId) {
            return $pointId > 0;
        })));
        $pointIds = array_slice($pointIds, 0, 200);
        if ($documentId <= 0 || $organizationId <= 0 || $userId <= 0 || $lockToken === '' || count($pointIds) === 0) {
            return false;
        }

        $params = [
            'document_id' => $documentId,
            'organization_id' => $organizationId,
            'user_id' => $userId,
            'lock_token' => $lockToken,
            'editing_date' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
            'document_type' => \dbObject\Document::TYPE_PV,
            'validated_stage' => \dbObject\Document::PV_STAGE_VALIDATED,
        ];
        $pointPlaceholders = [];
        foreach ($pointIds as $index => $pointId) {
            $parameterName = 'point_id_' . $index;
            $pointPlaceholders[] = ':' . $parameterName;
            $params[$parameterName] = $pointId;
        }

        return self::execute(
            "UPDATE document_pv_point point
            INNER JOIN document document_record ON document_record.id = point.IDdocument
            SET point.dateedition = :editing_date
            WHERE point.IDdocument = :document_id
              AND document_record.IDorganization = :organization_id
              AND document_record.documenttype = :document_type
              AND COALESCE(document_record.pvstage, '') <> :validated_stage
              AND document_record.active = 1
              AND point.IDuser_editing = :user_id
              AND point.edit_lock_token = :lock_token
              AND point.id IN (" . implode(', ', $pointPlaceholders) . ")",
            $params
        );
    }

    public static function releaseEditLocksForSession(
        int $documentId,
        int $organizationId,
        int $userId,
        string $lockToken,
        array $pointIds
    ): bool {
        $lockToken = trim($lockToken);
        $pointIds = array_values(array_unique(array_filter(array_map('intval', $pointIds), static function ($pointId) {
            return $pointId > 0;
        })));
        $pointIds = array_slice($pointIds, 0, 200);
        if ($documentId <= 0 || $organizationId <= 0 || $userId <= 0 || $lockToken === '' || count($pointIds) === 0) {
            return false;
        }

        $params = [
            'document_id' => $documentId,
            'organization_id' => $organizationId,
            'user_id' => $userId,
            'lock_token' => $lockToken,
        ];
        $pointPlaceholders = [];
        foreach ($pointIds as $index => $pointId) {
            $parameterName = 'point_id_' . $index;
            $pointPlaceholders[] = ':' . $parameterName;
            $params[$parameterName] = $pointId;
        }

        return self::execute(
            "UPDATE document_pv_point point
            INNER JOIN document document_record ON document_record.id = point.IDdocument
            SET point.IDuser_editing = NULL,
                point.edit_lock_token = NULL,
                point.dateedition = NULL
            WHERE point.IDdocument = :document_id
              AND document_record.IDorganization = :organization_id
              AND point.IDuser_editing = :user_id
              AND point.edit_lock_token = :lock_token
              AND point.id IN (" . implode(', ', $pointPlaceholders) . ")",
            $params
        );
    }

    public static function refreshPublicEditLocksForSession(
        int $documentId,
        int $organizationId,
        string $lockToken,
        array $pointIds
    ): bool {
        $lockToken = trim($lockToken);
        $pointIds = array_values(array_unique(array_filter(array_map('intval', $pointIds), static function ($pointId) {
            return $pointId > 0;
        })));
        if ($documentId <= 0 || $organizationId <= 0 || $lockToken === '' || count($pointIds) === 0) {
            return false;
        }
        $params = [
            'document_id' => $documentId,
            'organization_id' => $organizationId,
            'lock_token' => $lockToken,
            'editing_date' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
        ];
        $placeholders = [];
        foreach (array_slice($pointIds, 0, 200) as $index => $pointId) {
            $name = 'point_id_' . $index;
            $placeholders[] = ':' . $name;
            $params[$name] = $pointId;
        }
        return self::execute(
            "UPDATE document_pv_point point
            INNER JOIN document document_record ON document_record.id = point.IDdocument
            SET point.dateedition = :editing_date
            WHERE point.IDdocument = :document_id
              AND document_record.IDorganization = :organization_id
              AND point.IDuser_editing IS NULL
              AND point.edit_lock_token = :lock_token
              AND point.id IN (" . implode(', ', $placeholders) . ")",
            $params
        );
    }

    public static function releasePublicEditLocksForSession(
        int $documentId,
        int $organizationId,
        string $lockToken,
        array $pointIds
    ): bool {
        $lockToken = trim($lockToken);
        $pointIds = array_values(array_unique(array_filter(array_map('intval', $pointIds), static function ($pointId) {
            return $pointId > 0;
        })));
        if ($documentId <= 0 || $organizationId <= 0 || $lockToken === '' || count($pointIds) === 0) {
            return false;
        }
        $params = [
            'document_id' => $documentId,
            'organization_id' => $organizationId,
            'lock_token' => $lockToken,
        ];
        $placeholders = [];
        foreach (array_slice($pointIds, 0, 200) as $index => $pointId) {
            $name = 'point_id_' . $index;
            $placeholders[] = ':' . $name;
            $params[$name] = $pointId;
        }
        return self::execute(
            "UPDATE document_pv_point point
            INNER JOIN document document_record ON document_record.id = point.IDdocument
            SET point.IDuser_editing = NULL,
                point.edit_lock_token = NULL,
                point.dateedition = NULL
            WHERE point.IDdocument = :document_id
              AND document_record.IDorganization = :organization_id
              AND point.IDuser_editing IS NULL
              AND point.edit_lock_token = :lock_token
              AND point.id IN (" . implode(', ', $placeholders) . ")",
            $params
        );
    }

    public function getEditingUserId(): int
    {
        return (int)$this->get('IDuser_editing');
    }

    public function getModificationUserId(): int
    {
        return (int)$this->get('IDuser_modification');
    }

    public function getEditingLockToken(): string
    {
        return trim((string)$this->get('edit_lock_token'));
    }

    public function getEditTakeoverRequestUserId(): int
    {
        return (int)$this->get('IDuser_edit_takeover_request');
    }

    public function getEditTakeoverRequestToken(): string
    {
        return trim((string)$this->get('edit_takeover_request_token'));
    }

    public function getEditTakeoverTargetToken(): string
    {
        return trim((string)$this->get('edit_takeover_target_token'));
    }

    public function isEditTakeoverRequestActive(?\DateTimeInterface $referenceDate = null): bool
    {
        $requestedAt = $this->get('date_edit_takeover_request');
        if (
            $this->getEditTakeoverRequestUserId() <= 0
            || $this->getEditTakeoverRequestToken() === ''
            || $this->getEditTakeoverTargetToken() === ''
            || !($requestedAt instanceof \DateTimeInterface)
        ) {
            return false;
        }

        $referenceTimestamp = $referenceDate instanceof \DateTimeInterface
            ? (int)$referenceDate->getTimestamp()
            : time();

        return ((int)$requestedAt->getTimestamp() + self::EDIT_TAKEOVER_REQUEST_TIMEOUT_SECONDS) >= $referenceTimestamp;
    }

    public function buildEditTakeoverData(int $currentUserId = 0, string $currentLockToken = ''): array
    {
        $currentLockToken = trim($currentLockToken);
        $requestedAt = $this->get('date_edit_takeover_request');
        $isActive = $this->isEditTakeoverRequestActive();
        $isRequestedByCurrentSession = $isActive
            && $currentUserId > 0
            && $currentUserId === $this->getEditTakeoverRequestUserId()
            && $currentLockToken !== ''
            && hash_equals($this->getEditTakeoverRequestToken(), $currentLockToken);
        $mustYield = $isActive
            && !$isRequestedByCurrentSession
            && $currentLockToken !== ''
            && hash_equals($this->getEditTakeoverTargetToken(), $currentLockToken);

        return [
            'isActive' => $isActive,
            'isRequestedByCurrentSession' => $isRequestedByCurrentSession,
            'mustYield' => $mustYield,
            'requestedAtIso' => $isActive && $requestedAt instanceof \DateTimeInterface ? $requestedAt->format(DATE_ATOM) : '',
            'graceSeconds' => self::EDIT_TAKEOVER_GRACE_SECONDS,
        ];
    }

    public function getEditingUserDisplayName(int $organizationId = 0): string
    {
        return self::resolveUserDisplayNameById($this->getEditingUserId(), $organizationId);
    }

    public function getModificationUserDisplayName(int $organizationId = 0): string
    {
        return self::resolveUserDisplayNameById($this->getModificationUserId(), $organizationId);
    }

    public function isEditLockActive(?\DateTimeInterface $referenceDate = null): bool
    {
        $editingUserId = $this->getEditingUserId();
        $editingDate = $this->get('dateedition');
        if (($editingUserId <= 0 && $this->getEditingLockToken() === '') || !($editingDate instanceof \DateTimeInterface)) {
            return false;
        }

        $referenceTimestamp = $referenceDate instanceof \DateTimeInterface
            ? (int)$referenceDate->getTimestamp()
            : time();

        return ((int)$editingDate->getTimestamp() + self::getEditLockTimeoutSeconds()) >= $referenceTimestamp;
    }

    public function isLockedByOtherSession(int $userId = 0, string $lockToken = ''): bool
    {
        if (!$this->isEditLockActive()) {
            return false;
        }

        $lockToken = trim($lockToken);
        if ($lockToken !== '' && $this->getEditingLockToken() === $lockToken) {
            return false;
        }

        return true;
    }

    public function isEditLockOwnedByUserSession(int $userId, string $lockToken): bool
    {
        $lockToken = trim($lockToken);
        return $userId > 0
            && $lockToken !== ''
            && $this->isEditLockActive()
            && $this->getEditingUserId() === (int)$userId
            && hash_equals($this->getEditingLockToken(), $lockToken);
    }

    protected function buildEditLockConflictResult(int $currentUserId = 0, string $currentLockToken = '', int $organizationId = 0): array
    {
        $editingUserId = $this->getEditingUserId();
        $editingDate = $this->get('dateedition');
        $editingUserName = $this->getEditingUserDisplayName($organizationId);
        $isOwnedByCurrentUser = $currentUserId > 0 && $editingUserId === $currentUserId;
        $isOwnedByCurrentSession = $currentLockToken !== '' && $this->getEditingLockToken() === trim($currentLockToken);
        $message = $isOwnedByCurrentUser
            ? self::uiMessage('copy.ce_point_est_deja_en_cours_d_edition_dans_une_autre_session')
            : self::uiMessage('copy.ce_point_est_deja_en_cours_d_edition');

        if (!$isOwnedByCurrentUser && $editingUserName !== '') {
            $message .= ' Utilisateur: ' . $editingUserName . '.';
        }

        $message .= self::uiMessage('copy.reessayez_dans_quelques_minutes');

        return [
            'status' => false,
            'text' => $message,
            'lock' => [
                'userId' => $editingUserId,
                'userName' => $editingUserName,
                'date' => $editingDate instanceof \DateTimeInterface ? $editingDate : null,
                'isOwnedByCurrentUser' => $isOwnedByCurrentUser,
                'isOwnedByCurrentSession' => $isOwnedByCurrentSession,
                'timeoutSeconds' => self::getEditLockTimeoutSeconds(),
            ],
        ];
    }

    public function touchEditLock(int $organizationId, int $userId, string $lockToken): array
    {
        $organizationId = (int)$organizationId;
        $userId = (int)$userId;
        $lockToken = trim($lockToken);

        if ((int)$this->getId() <= 0 || $organizationId <= 0 || $userId <= 0 || $lockToken === '') {
            return [
                'status' => false,
                'text' => self::uiMessage('requete_de_verrou_invalide'),
            ];
        }

        $document = new \dbObject\Document();
        if (
            !$document->load((int)$this->get('IDdocument'))
            || (int)$document->get('IDorganization') !== $organizationId
            || !$document->canUserOpenPvEditor($userId, $organizationId)
        ) {
            return [
                'status' => false,
                'text' => self::uiMessage('acces_refuse'),
            ];
        }

        $now = new \DateTimeImmutable();
        if (
            $this->isEditLockActive($now)
            && $this->getEditingLockToken() !== $lockToken
        ) {
            return $this->buildEditLockConflictResult($userId, $lockToken, $organizationId);
        }

        $result = self::execute(
            "UPDATE document_pv_point
            SET IDuser_edit_takeover_request = CASE WHEN edit_lock_token = :takeover_lock_token_1 THEN IDuser_edit_takeover_request ELSE NULL END,
                edit_takeover_request_token = CASE WHEN edit_lock_token = :takeover_lock_token_2 THEN edit_takeover_request_token ELSE NULL END,
                edit_takeover_target_token = CASE WHEN edit_lock_token = :takeover_lock_token_3 THEN edit_takeover_target_token ELSE NULL END,
                date_edit_takeover_request = CASE WHEN edit_lock_token = :takeover_lock_token_4 THEN date_edit_takeover_request ELSE NULL END,
                IDuser_editing = :user_id,
                edit_lock_token = :lock_token,
                dateedition = :editing_date
            WHERE id = :point_id
              AND (
                  edit_lock_token = :current_lock_token
                  OR edit_lock_token IS NULL
                  OR edit_lock_token = ''
                  OR dateedition IS NULL
                  OR dateedition < :expired_before
              )",
            [
                'user_id' => $userId,
                'lock_token' => $lockToken,
                'takeover_lock_token_1' => $lockToken,
                'takeover_lock_token_2' => $lockToken,
                'takeover_lock_token_3' => $lockToken,
                'takeover_lock_token_4' => $lockToken,
                'current_lock_token' => $lockToken,
                'editing_date' => $now->format('Y-m-d H:i:s'),
                'expired_before' => $now->modify('-' . self::EDIT_LOCK_TIMEOUT_SECONDS . ' seconds')->format('Y-m-d H:i:s'),
                'point_id' => (int)$this->getId(),
            ]
        );
        if (!$result) {
            return [
                'status' => false,
                'text' => self::uiMessage('impossible_de_verrouiller_ce_point'),
            ];
        }
        // The conditional UPDATE bypasses the object cache; verify its database result.
        $this->load((int)$this->getId(), true);
        if (!$this->isEditLockOwnedByUserSession($userId, $lockToken)) {
            return $this->buildEditLockConflictResult($userId, $lockToken, $organizationId);
        }
        $this->set('IDuser_editing', $userId);
        $this->set('edit_lock_token', $lockToken);
        $this->set('dateedition', $now);

        return [
            'status' => true,
            'text' => self::uiMessage('verrou_d_edition_actif'),
            'lock' => [
                'userId' => $userId,
                'userName' => $this->getEditingUserDisplayName($organizationId),
                'date' => $now,
                'isOwnedByCurrentUser' => true,
                'isOwnedByCurrentSession' => true,
                'timeoutSeconds' => self::getEditLockTimeoutSeconds(),
            ],
        ];
    }

    public function touchPublicEditLock(int $organizationId, string $lockToken): array
    {
        $organizationId = (int)$organizationId;
        $lockToken = trim($lockToken);
        if ((int)$this->getId() <= 0 || $organizationId <= 0 || $lockToken === '') {
            return ['status' => false, 'text' => self::uiMessage('requete_de_verrou_invalide')];
        }
        $now = new \DateTimeImmutable();
        if ($this->isEditLockActive($now) && $this->getEditingLockToken() !== $lockToken) {
            return $this->buildEditLockConflictResult(0, $lockToken, $organizationId);
        }
        $result = self::execute(
            "UPDATE document_pv_point
            SET IDuser_edit_takeover_request = CASE WHEN edit_lock_token = :takeover_lock_token_1 THEN IDuser_edit_takeover_request ELSE NULL END,
                edit_takeover_request_token = CASE WHEN edit_lock_token = :takeover_lock_token_2 THEN edit_takeover_request_token ELSE NULL END,
                edit_takeover_target_token = CASE WHEN edit_lock_token = :takeover_lock_token_3 THEN edit_takeover_target_token ELSE NULL END,
                date_edit_takeover_request = CASE WHEN edit_lock_token = :takeover_lock_token_4 THEN date_edit_takeover_request ELSE NULL END,
                IDuser_editing = NULL,
                edit_lock_token = :lock_token,
                dateedition = :editing_date
            WHERE id = :point_id
              AND (
                  edit_lock_token = :current_lock_token
                  OR edit_lock_token IS NULL
                  OR edit_lock_token = ''
                  OR dateedition IS NULL
                  OR dateedition < :expired_before
              )",
            [
                'lock_token' => $lockToken,
                'takeover_lock_token_1' => $lockToken,
                'takeover_lock_token_2' => $lockToken,
                'takeover_lock_token_3' => $lockToken,
                'takeover_lock_token_4' => $lockToken,
                'current_lock_token' => $lockToken,
                'editing_date' => $now->format('Y-m-d H:i:s'),
                'expired_before' => $now->modify('-' . self::EDIT_LOCK_TIMEOUT_SECONDS . ' seconds')->format('Y-m-d H:i:s'),
                'point_id' => (int)$this->getId(),
            ]
        );
        if (!$result) {
            return ['status' => false, 'text' => self::uiMessage('impossible_de_verrouiller_ce_point')];
        }
        // The conditional UPDATE bypasses the object cache; verify its database result.
        $this->load((int)$this->getId(), true);
        if (
            !$this->isEditLockActive()
            || $this->getEditingUserId() > 0
            || !hash_equals($this->getEditingLockToken(), $lockToken)
        ) {
            return $this->buildEditLockConflictResult(0, $lockToken, $organizationId);
        }
        $this->set('IDuser_editing', null);
        $this->set('edit_lock_token', $lockToken);
        $this->set('dateedition', $now);
        return [
            'status' => true,
            'text' => self::uiMessage('verrou_d_edition_actif'),
            'lock' => [
                'userId' => 0,
                'userName' => '',
                'date' => $now,
                'isOwnedByCurrentUser' => false,
                'isOwnedByCurrentSession' => true,
                'timeoutSeconds' => self::getEditLockTimeoutSeconds(),
            ],
        ];
    }

    public function takeOverEditLockAsPvEditor(int $organizationId, int $userId, string $lockToken): array
    {
        $organizationId = (int)$organizationId;
        $userId = (int)$userId;
        $lockToken = trim($lockToken);

        if ((int)$this->getId() <= 0 || $organizationId <= 0 || $userId <= 0 || $lockToken === '') {
            return [
                'status' => false,
                'text' => self::uiMessage('requete_de_reprise_de_verrou_invalide'),
            ];
        }

        $document = new \dbObject\Document();
        if (
            !$document->load((int)$this->get('IDdocument'))
            || (int)$document->get('IDorganization') !== $organizationId
            || !$document->isPvEditor($userId)
            || !$document->canUserManagePvDocument($userId)
            || !$document->canUserEditPvPoint($this, $userId)
        ) {
            return [
                'status' => false,
                'text' => self::uiMessage('acces_refuse'),
            ];
        }

        $pdo = self::getPdo();
        if (!$pdo) {
            return ['status' => false, 'text' => self::uiMessage('connexion_a_la_base_impossible')];
        }

        $startedTransaction = false;
        try {
            $startedTransaction = !$pdo->inTransaction();
            if ($startedTransaction) {
                $pdo->beginTransaction();
            }

            $row = self::fetchRow(
                "SELECT IDuser_editing, edit_lock_token, dateedition,
                        IDuser_edit_takeover_request, edit_takeover_request_token,
                        edit_takeover_target_token, date_edit_takeover_request
                 FROM document_pv_point
                 WHERE id = :point_id
                 FOR UPDATE",
                ['point_id' => (int)$this->getId()]
            );
            if (!is_array($row)) {
                throw new \RuntimeException('pv_point_takeover_target_missing');
            }

            $now = new \DateTimeImmutable();
            $currentLockToken = trim((string)($row['edit_lock_token'] ?? ''));
            $editingTimestamp = strtotime((string)($row['dateedition'] ?? ''));
            $lockIsActive = $currentLockToken !== ''
                && $editingTimestamp !== false
                && ($editingTimestamp + self::EDIT_LOCK_TIMEOUT_SECONDS) >= $now->getTimestamp();
            $requestTimestamp = strtotime((string)($row['date_edit_takeover_request'] ?? ''));
            $requestMatches = (int)($row['IDuser_edit_takeover_request'] ?? 0) === $userId
                && trim((string)($row['edit_takeover_request_token'] ?? '')) !== ''
                && hash_equals(trim((string)$row['edit_takeover_request_token']), $lockToken)
                && trim((string)($row['edit_takeover_target_token'] ?? '')) !== ''
                && hash_equals(trim((string)$row['edit_takeover_target_token']), $currentLockToken)
                && $requestTimestamp !== false
                && ($requestTimestamp + self::EDIT_TAKEOVER_REQUEST_TIMEOUT_SECONDS) >= $now->getTimestamp();

            if ($lockIsActive && !hash_equals($currentLockToken, $lockToken) && !$requestMatches) {
                $result = self::execute(
                    "UPDATE document_pv_point
                     SET IDuser_edit_takeover_request = :user_id,
                         edit_takeover_request_token = :request_token,
                         edit_takeover_target_token = :target_token,
                         date_edit_takeover_request = :requested_at
                     WHERE id = :point_id",
                    [
                        'user_id' => $userId,
                        'request_token' => $lockToken,
                        'target_token' => $currentLockToken,
                        'requested_at' => $now->format('Y-m-d H:i:s'),
                        'point_id' => (int)$this->getId(),
                    ]
                );
                if (!$result) {
                    throw new \RuntimeException('pv_point_takeover_request_failed');
                }

                if ($startedTransaction && $pdo->inTransaction()) {
                    $pdo->commit();
                }
                $this->set('IDuser_edit_takeover_request', $userId);
                $this->set('edit_takeover_request_token', $lockToken);
                $this->set('edit_takeover_target_token', $currentLockToken);
                $this->set('date_edit_takeover_request', $now);
                return [
                    'status' => true,
                    'pending' => true,
                    'retryAfterMs' => 600,
                    'text' => self::uiMessage('demande_d_enregistrement_envoyee_a_la_session_actuelle'),
                ];
            }

            if ($lockIsActive && !hash_equals($currentLockToken, $lockToken) && $requestMatches) {
                $elapsedSeconds = max(0, $now->getTimestamp() - (int)$requestTimestamp);
                if ($elapsedSeconds < self::EDIT_TAKEOVER_GRACE_SECONDS) {
                    if ($startedTransaction && $pdo->inTransaction()) {
                        $pdo->commit();
                    }
                    return [
                        'status' => true,
                        'pending' => true,
                        'retryAfterMs' => min(1000, max(250, (self::EDIT_TAKEOVER_GRACE_SECONDS - $elapsedSeconds) * 1000)),
                        'text' => self::uiMessage('attente_de_la_sauvegarde_de_la_session_actuelle'),
                    ];
                }
            }

            $result = self::execute(
                "UPDATE document_pv_point
                 SET IDuser_editing = :user_id,
                     edit_lock_token = :lock_token,
                     dateedition = :editing_date,
                     IDuser_edit_takeover_request = NULL,
                     edit_takeover_request_token = NULL,
                     edit_takeover_target_token = NULL,
                     date_edit_takeover_request = NULL
                 WHERE id = :point_id",
                [
                    'user_id' => $userId,
                    'lock_token' => $lockToken,
                    'editing_date' => $now->format('Y-m-d H:i:s'),
                    'point_id' => (int)$this->getId(),
                ]
            );
            if (!$result) {
                throw new \RuntimeException('pv_point_takeover_failed');
            }

            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->commit();
            }
            $this->set('IDuser_editing', $userId);
            $this->set('edit_lock_token', $lockToken);
            $this->set('dateedition', $now);
            $this->set('IDuser_edit_takeover_request', null);
            $this->set('edit_takeover_request_token', null);
            $this->set('edit_takeover_target_token', null);
            $this->set('date_edit_takeover_request', null);

            return [
                'status' => true,
                'pending' => false,
                'text' => self::uiMessage('verrou_d_edition_repris'),
                'lock' => [
                    'userId' => $userId,
                    'userName' => $this->getEditingUserDisplayName($organizationId),
                    'date' => $now,
                    'isOwnedByCurrentUser' => true,
                    'isOwnedByCurrentSession' => true,
                    'timeoutSeconds' => self::getEditLockTimeoutSeconds(),
                ],
            ];
        } catch (\Throwable $exception) {
            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['status' => false, 'text' => self::uiMessage('impossible_de_reprendre_le_verrou_d_edition')];
        }
    }

    public function saveForEditSession(int $userId, string $lockToken, bool $isPublicParticipation = false): array
    {
        $userId = (int)$userId;
        $lockToken = trim($lockToken);
        if ((int)$this->getId() <= 0 || $lockToken === '' || (!$isPublicParticipation && $userId <= 0)) {
            return ['status' => false, 'lockLost' => true, 'text' => self::uiMessage('verrou_d_edition_invalide')];
        }

        $pdo = self::getPdo();
        if (!$pdo) {
            return ['status' => false, 'text' => self::uiMessage('connexion_a_la_base_impossible')];
        }

        $startedTransaction = false;
        try {
            $startedTransaction = !$pdo->inTransaction();
            if ($startedTransaction) {
                $pdo->beginTransaction();
            }

            $lockRow = self::fetchRow(
                "SELECT IDuser_editing, edit_lock_token, dateedition,
                        IDuser_edit_takeover_request, edit_takeover_request_token,
                        edit_takeover_target_token, date_edit_takeover_request
                 FROM document_pv_point
                 WHERE id = :point_id
                 FOR UPDATE",
                ['point_id' => (int)$this->getId()]
            );
            if (!is_array($lockRow)) {
                throw new \RuntimeException('pv_point_save_target_missing');
            }
            $now = new \DateTimeImmutable();
            $currentLockToken = trim((string)($lockRow['edit_lock_token'] ?? ''));
            $editingTimestamp = strtotime((string)($lockRow['dateedition'] ?? ''));
            $lockIsActive = $currentLockToken !== ''
                && $editingTimestamp !== false
                && ($editingTimestamp + self::EDIT_LOCK_TIMEOUT_SECONDS) >= $now->getTimestamp();
            $ownsLock = $lockIsActive
                && hash_equals($currentLockToken, $lockToken)
                && ($isPublicParticipation
                    ? (int)($lockRow['IDuser_editing'] ?? 0) <= 0
                    : (int)($lockRow['IDuser_editing'] ?? 0) === $userId);
            if (!$lockIsActive) {
                $ownsLock = true;
                $lockRow['IDuser_editing'] = $isPublicParticipation ? null : $userId;
                $lockRow['edit_lock_token'] = $lockToken;
                $lockRow['dateedition'] = $now->format('Y-m-d H:i:s');
                $lockRow['IDuser_edit_takeover_request'] = null;
                $lockRow['edit_takeover_request_token'] = null;
                $lockRow['edit_takeover_target_token'] = null;
                $lockRow['date_edit_takeover_request'] = null;
            }
            if (!$ownsLock) {
                if ($startedTransaction && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                return [
                    'status' => false,
                    'lockLost' => true,
                    'text' => self::uiMessage('le_verrou_d_edition_a_ete_repris_par_une_autre_session'),
                ];
            }

            foreach ([
                'IDuser_editing',
                'edit_lock_token',
                'dateedition',
                'IDuser_edit_takeover_request',
                'edit_takeover_request_token',
                'edit_takeover_target_token',
                'date_edit_takeover_request',
            ] as $field) {
                $this->set($field, $lockRow[$field] ?? null);
            }

            $saveResult = $this->save();
            if (!is_array($saveResult) || ($saveResult['status'] ?? false) !== true) {
                if ($startedTransaction && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                return is_array($saveResult)
                    ? $saveResult
                    : ['status' => false, 'text' => self::uiMessage('impossible_de_sauvegarder_le_point')];
            }

            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->commit();
            }
            return $saveResult;
        } catch (\Throwable $exception) {
            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['status' => false, 'text' => self::uiMessage('impossible_de_sauvegarder_le_point')];
        }
    }

    public function releaseEditLock(int $userId, string $lockToken = ''): array
    {
        $userId = (int)$userId;
        $lockToken = trim($lockToken);
        if ((int)$this->getId() <= 0 || $userId <= 0) {
            return [
                'status' => false,
                'text' => self::uiMessage('verrou_introuvable'),
            ];
        }

        if (!$this->isEditLockActive()) {
            return [
                'status' => true,
                'text' => self::uiMessage('aucun_verrou_a_liberer'),
            ];
        }

        if ($this->getEditingUserId() !== $userId) {
            return [
                'status' => true,
                'text' => self::uiMessage('aucun_verrou_a_liberer'),
            ];
        }

        if ($lockToken !== '' && $this->getEditingLockToken() !== '' && $this->getEditingLockToken() !== $lockToken) {
            return [
                'status' => true,
                'text' => self::uiMessage('verrou_conserve_par_une_autre_session'),
            ];
        }

        $result = self::execute(
            "UPDATE document_pv_point
            SET IDuser_editing = NULL,
                edit_lock_token = NULL,
                dateedition = NULL
            WHERE id = :point_id
              AND IDuser_editing = :user_id
              AND edit_lock_token = :lock_token",
            [
                'point_id' => (int)$this->getId(),
                'user_id' => $userId,
                'lock_token' => $lockToken,
            ]
        );
        if (!$result) {
            return [
                'status' => false,
                'text' => self::uiMessage('impossible_de_liberer_le_verrou_d_edition'),
            ];
        }
        $this->set('IDuser_editing', null);
        $this->set('edit_lock_token', null);
        $this->set('dateedition', null);

        return [
            'status' => true,
            'text' => self::uiMessage('verrou_d_edition_libere'),
        ];
    }

    public function releasePublicEditLock(string $lockToken): array
    {
        $lockToken = trim($lockToken);
        if ((int)$this->getId() <= 0 || $lockToken === '' || !$this->isEditLockActive() || $this->getEditingUserId() > 0 || $this->getEditingLockToken() !== $lockToken) {
            return ['status' => true, 'text' => self::uiMessage('aucun_verrou_a_liberer')];
        }
        $result = self::execute(
            "UPDATE document_pv_point
            SET IDuser_editing = NULL,
                edit_lock_token = NULL,
                dateedition = NULL
            WHERE id = :point_id
              AND IDuser_editing IS NULL
              AND edit_lock_token = :lock_token",
            [
                'point_id' => (int)$this->getId(),
                'lock_token' => $lockToken,
            ]
        );
        if (!$result) {
            return ['status' => false, 'text' => self::uiMessage('impossible_de_liberer_le_verrou_d_edition')];
        }
        $this->set('IDuser_editing', null);
        $this->set('edit_lock_token', null);
        $this->set('dateedition', null);
        return ['status' => true, 'text' => self::uiMessage('verrou_d_edition_libere')];
    }

    public function getRenderedContentForViewer(int $organizationId = 0, array $renderOptions = []): string
    {
        $content = trim((string)$this->get('content'));
        if ($this->isAbandoned()) {
            require_once dirname(__DIR__, 2) . '/common/document/pv-report.php';
            $content .= '<p>' . htmlspecialchars(\commonPvReportT('pv.report.abandoned'), ENT_QUOTES, 'UTF-8') . '</p>';
        }
        if ($content === '') {
            return '';
        }
        $content = $this->resolveMovementNotice($content, $organizationId);

        $renderer = new \dbObject\Document();
        return $renderer->renderResolvedHtmlForViewer($content, max(0, $organizationId), array_merge($renderOptions, array(
            'compactEmbeds' => true,
        )));
    }

    public function buildViewerData(int $organizationId = 0, int $currentUserId = 0, string $currentLockToken = '', array $renderOptions = []): array
    {
        $position = (int)$this->get('position');
        $editingDate = $this->get('dateedition');
        $modificationDate = $this->get('datemodification');
        $isLockActive = $this->isEditLockActive();
        $isLockedByOther = $this->isLockedByOtherSession($currentUserId, $currentLockToken);
        $isLockOwnedByCurrentSession = $isLockActive
            && $currentLockToken !== ''
            && $this->getEditingLockToken() === $currentLockToken;
        $isLockOwnedByCurrentUser = $isLockActive
            && $currentUserId > 0
            && $this->getEditingUserId() === $currentUserId;
        $takeoverData = $this->buildEditTakeoverData($currentUserId, $currentLockToken);
        $contentHtml = $this->getRenderedContentForViewer($organizationId, $renderOptions);
        $tensions = $this->getTensionItems($organizationId, $currentUserId > 0 ? $currentUserId : null);
        $syncVersion = hash('sha256', (string)json_encode([
            'item_type' => self::normalizeItemType($this->get('item_type')),
            'parent_id' => (int)$this->get('IDparent'),
            'position' => $position,
            'priority' => self::normalizePriority($this->get('priority')),
            'title' => trim((string)$this->get('title')),
            'author_user_id' => (int)$this->get('IDuser_author'),
            'author_email' => trim((string)$this->get('author_email')),
            'concerned_holon_id' => (int)$this->get('IDholon_concerned'),
            'content' => (string)$this->get('content'),
            'tensions' => $tensions,
            'desired_duration_minutes' => $this->getDurationMinutesValue('desired_duration_minutes'),
            'actual_duration_minutes' => $this->getDurationMinutesValue('actual_duration_minutes'),
            'pointtype' => self::normalizePointType($this->get('pointtype')),
            'is_handled' => $this->isHandled(),
            'handled_at' => ($this->get('handled_at') instanceof \DateTimeInterface) ? $this->get('handled_at')->format(DATE_ATOM) : '',
            'moved_to_point_id' => (int)$this->get('IDpoint_moved_to'),
            'is_moved' => $this->isMoved(),
            'is_abandoned' => $this->isAbandoned(),
            'movement_notice' => $this->isMoved() ? $contentHtml : '',
            'is_confidential' => $this->isConfidential(),
            'active' => !empty($this->get('active')),
            'modification_user_id' => $this->getModificationUserId(),
        ], JSON_UNESCAPED_SLASHES));

        return [
            'id' => (int)$this->getId(),
            'itemType' => self::normalizeItemType($this->get('item_type')),
            'isGroup' => $this->isGroup(),
            'parentId' => (int)$this->get('IDparent'),
            'position' => $position,
            'priority' => self::normalizePriority($this->get('priority')),
            'positionLabel' => $position > 0 ? str_pad((string)$position, 2, '0', STR_PAD_LEFT) : '--',
            'title' => trim((string)$this->get('title')),
            'pointType' => self::normalizePointType($this->get('pointtype')),
            'pointTypeLabel' => $this->getPointTypeLabel(),
            'authorLabel' => $this->getAuthorDisplayName($organizationId),
            'authorEmail' => trim((string)$this->get('author_email')),
            'concernedHolonId' => (int)$this->get('IDholon_concerned'),
            'concernedHolonLabel' => $this->getConcernedHolonLabel(),
            'addressedHolons' => $this->getAddressedHolonItems(),
            'tensions' => $tensions,
            'desiredDurationMinutes' => $this->getDurationMinutesValue('desired_duration_minutes'),
            'actualDurationMinutes' => $this->getDurationMinutesValue('actual_duration_minutes'),
            'isHandled' => $this->isHandled(),
            'handledAt' => ($this->get('handled_at') instanceof \DateTimeInterface) ? $this->get('handled_at')->format(DATE_ATOM) : '',
            'isMoved' => $this->isMoved(),
            'isAbandoned' => $this->isAbandoned(),
            'movedToPointId' => (int)$this->get('IDpoint_moved_to'),
            'isConfidential' => $this->isConfidential(),
            'lastModifiedByUserId' => $this->getModificationUserId(),
            'lastModifiedByLabel' => $this->getModificationUserDisplayName($organizationId),
            'lastModifiedAtIso' => $modificationDate instanceof \DateTimeInterface ? $modificationDate->format(DATE_ATOM) : '',
            'lastModifiedAtTimestamp' => $modificationDate instanceof \DateTimeInterface ? (int)$modificationDate->getTimestamp() : 0,
            'syncVersion' => $syncVersion,
            'lock' => [
                'isActive' => $isLockActive,
                'isLockedByOther' => $isLockedByOther,
                'isOwnedByCurrentUser' => $isLockOwnedByCurrentUser,
                'isOwnedByCurrentSession' => $isLockOwnedByCurrentSession,
                'userId' => $this->getEditingUserId(),
                'userLabel' => $this->getEditingUserDisplayName($organizationId),
                'token' => $this->getEditingLockToken(),
                'dateIso' => $editingDate instanceof \DateTimeInterface ? $editingDate->format(DATE_ATOM) : '',
                'timestamp' => $editingDate instanceof \DateTimeInterface ? (int)$editingDate->getTimestamp() : 0,
            ],
            'takeover' => $takeoverData,
            'contentHtml' => $contentHtml,
        ];
    }

    public function isEditableByUser(int $userId): bool
    {
        $userId = (int)$userId;
        return !$this->isGroup() && $userId > 0 && $userId === (int)$this->get('IDuser_author');
    }

    public function buildEditorData(int $organizationId = 0, int $currentUserId = 0, string $currentLockToken = ''): array
    {
        $data = $this->buildViewerData($organizationId, $currentUserId, $currentLockToken);
        $data['authorUserId'] = (int)$this->get('IDuser_author');
        $data['authorValue'] = (int)$this->get('IDuser_author') > 0
            ? 'user:' . (int)$this->get('IDuser_author')
            : (trim((string)$this->get('author_email')) !== '' ? 'email:' . trim((string)$this->get('author_email')) : '');
        $data['contentRaw'] = trim((string)$this->get('content'));
        $data['isEditable'] = !$this->isMoved() && !$this->isAbandoned() && $this->isEditableByUser($currentUserId);
        $data['isLockedByOther'] = !empty($data['lock']['isLockedByOther']);
        $data['canEditNow'] = $data['isEditable'] && !$data['isLockedByOther'];

        return $data;
    }

    public function delete()
    {
        // A stale source editor must not delete a point now owned by another meeting.
        return self::execute('DELETE FROM document_pv_point WHERE id = :id AND IDdocument = :document_id
            AND IDpoint_moved_to IS NULL AND date_moved IS NULL AND date_abandoned IS NULL',
            ['id' => (int)$this->getId(), 'document_id' => (int)$this->get('IDdocument')]);
    }

    public function save()
    {
        if ((int)$this->getId() <= 0) return $this->savePointValues();
        $pdo = self::getPdo();
        if (!$pdo) return ['status' => false, 'text' => self::uiMessage('base_de_donnees_indisponible')];
        $ownsTransaction = !$pdo->inTransaction();
        try {
            if ($ownsTransaction) $pdo->beginTransaction();
            // Fence every write, including status changes, against a concurrent transfer.
            $row = self::fetchRow('SELECT IDdocument, IDpoint_moved_to, date_moved, date_abandoned, is_handled, handled_at FROM document_pv_point WHERE id = :id FOR UPDATE', ['id' => (int)$this->getId()]);
            if (!$row || (int)$row['IDdocument'] !== (int)$this->get('IDdocument') || !empty($row['IDpoint_moved_to']) || !empty($row['date_moved']) || !empty($row['date_abandoned'])) {
                if ($ownsTransaction) $pdo->rollBack();
                return ['status' => false, 'text' => self::uiMessage('ce_point_est_indisponible_deplace_ou_sans_suivi_supplementaire')];
            }
            $result = $this->savePointValues($row);
            if ($ownsTransaction) {
                if (!empty($result['status'])) $pdo->commit();
                else $pdo->rollBack();
            }
            return $result;
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $pdo->inTransaction()) $pdo->rollBack();
            throw $exception;
        }
    }

    private function savePointValues(?array $storedHandling = null)
    {
        $previousValues = null;
        if ((int)$this->getId() > 0) {
            $previousPoint = new self();
            if ($previousPoint->load((int)$this->getId(), true)) {
                $previousValues = $previousPoint->getReviewDiscussionValues();
            }
        }
        $title = trim((string)$this->get('title'));
        $content = \dbObject\PropertyFormat::sanitizeHtml((string)$this->get('content'));
        $documentId = (int)$this->get('IDdocument');
        $position = (int)$this->get('position');
        $desiredDuration = $this->getDurationMinutesValue('desired_duration_minutes');
        $actualDuration = $this->getDurationMinutesValue('actual_duration_minutes');
        $priority = self::normalizePriority($this->get('priority'));

        $this->set('title', $title);
        $this->set('item_type', self::normalizeItemType($this->get('item_type')));
        $this->set('content', $content);
        $this->set('pointtype', self::normalizePointType($this->get('pointtype')));
        $this->set('desired_duration_minutes', $desiredDuration);
        $this->set('actual_duration_minutes', $actualDuration);
        $this->set('priority', $priority);
        $this->set('is_handled', $this->isHandled());
        $this->set('is_confidential', $this->isConfidential());

        if ($title === '') {
            return [
                'status' => false,
                'text' => self::uiMessage('le_titre_du_point_est_obligatoire'),
            ];
        }

        if ($documentId <= 0) {
            return [
                'status' => false,
                'text' => self::uiMessage('le_point_doit_etre_rattache_a_un_document_pv'),
            ];
        }

        $document = new \dbObject\Document();
        if (!$document->load($documentId) || !$document->isPvDocument()) {
            return [
                'status' => false,
                'text' => self::uiMessage('le_document_cible_n_est_pas_un_pv_valide'),
            ];
        }

        $parentId = (int)$this->get('IDparent');
        if ($parentId > 0) {
            $parent = new self();
            if (!$parent->load($parentId) || !$parent->isGroup() || (int)$parent->get('IDdocument') !== $documentId || $parentId === (int)$this->getId()) {
                $parentId = 0;
            }
        }
        $this->set('IDparent', $parentId > 0 ? $parentId : null);

        if ($position <= 0) {
            $position = self::resolveNextPositionForDocument($documentId, $parentId);
            $this->set('position', $position);
        }

        if ($this->isGroup()) {
            $this->set('IDuser_author', null);
            $this->set('author_email', null);
            $this->set('IDholon_concerned', null);
            $this->set('content', '');
            $this->set('desired_duration_minutes', null);
            $this->set('actual_duration_minutes', null);
            $this->set('priority', null);
            $this->set('pointtype', self::TYPE_INFORMATION);
            $this->set('is_handled', false);
            $this->set('is_confidential', false);
            $this->set('IDuser_editing', null);
            $this->set('edit_lock_token', null);
            $this->set('dateedition', null);
            $this->set('IDuser_edit_takeover_request', null);
            $this->set('edit_takeover_request_token', null);
            $this->set('edit_takeover_target_token', null);
            $this->set('date_edit_takeover_request', null);
        }

        if ((int)$this->get('IDuser_author') <= 0) {
            $this->set('IDuser_author', null);
        }

        $authorEmail = trim(mb_strtolower((string)$this->get('author_email'), 'UTF-8'));
        if ($authorEmail !== '' && !filter_var($authorEmail, FILTER_VALIDATE_EMAIL)) {
            return [
                'status' => false,
                'text' => self::uiMessage('l_adresse_e_mail_de_l_auteur_est_invalide'),
            ];
        }
        $this->set('author_email', $authorEmail !== '' ? $authorEmail : null);
        if ($authorEmail !== '') {
            $this->set('IDuser_author', null);
            $this->set('IDholon_concerned', null);
        }

        if ((int)$this->get('IDuser_modification') <= 0) {
            $this->set('IDuser_modification', null);
        }

        if ((int)$this->get('IDuser_editing') <= 0) {
            $this->set('IDuser_editing', null);
        }

        if (trim((string)$this->get('edit_lock_token')) === '') {
            $this->set('edit_lock_token', null);
        }

        if ((int)$this->get('IDuser_edit_takeover_request') <= 0) {
            $this->set('IDuser_edit_takeover_request', null);
        }
        if (trim((string)$this->get('edit_takeover_request_token')) === '') {
            $this->set('edit_takeover_request_token', null);
        }
        if (trim((string)$this->get('edit_takeover_target_token')) === '') {
            $this->set('edit_takeover_target_token', null);
        }

        if ((int)$this->get('IDholon_concerned') <= 0) {
            $this->set('IDholon_concerned', null);
        }

        if ($this->get('active') === null || $this->get('active') === '') {
            $this->set('active', true);
        }

        $now = date('Y-m-d H:i:s');
        $createdAt = $this->get('datecreation');
        if (
            (int)$this->getId() <= 0
            && !($createdAt instanceof \DateTimeInterface)
            && trim((string)$createdAt) === ''
        ) {
            $this->set('datecreation', $now);
        }
        $this->set('datemodification', $now);

        // Server-owned timestamp: ordinary edits never rewrite a completion time.
        // Historical handled points without a timestamp remain undated.
        $this->set('handled_at', !$this->isHandled() || $this->isGroup() ? null
            : (!empty($storedHandling['is_handled']) ? $storedHandling['handled_at'] : $now));

        $saveResult = parent::save();
        $currentValues = $this->getReviewDiscussionValues();
        if (
            is_array($saveResult)
            && !empty($saveResult['status'])
            && $document->getPvStage() === \dbObject\Document::PV_STAGE_REVIEW
            && $previousValues !== $currentValues
        ) {
            $thread = \dbObject\ChatThread::getOrCreateForSubject(
                (int)$document->get('IDorganization'),
                \dbObject\ChatThread::SUBJECT_DOCUMENT_PV_POINT,
                (int)$this->getId(),
                (int)$this->get('IDuser_modification'),
                $title
            );
            if ($thread instanceof \dbObject\ChatThread) {
                \dbObject\ChatMessage::createSystemMessage(
                    $thread,
                    self::uiMessage('copy.un_point_du_pv_a_ete_modifie_value', ['value' => $title !== '' ? $title : 'Point sans titre']),
                    (int)$this->get('IDuser_modification'),
                    [
                        'action' => 'pv_point_saved',
                        'point_id' => (int)$this->getId(),
                        'old' => $previousValues,
                        'new' => $currentValues,
                    ]
                );
            }
        }

        return $saveResult;
    }

    private function getReviewDiscussionValues(): array
    {
        return [
            'item_type' => self::normalizeItemType($this->get('item_type')),
            'parent_id' => (int)$this->get('IDparent'),
            'position' => (int)$this->get('position'),
            'priority' => self::normalizePriority($this->get('priority')),
            'title' => trim((string)$this->get('title')),
            'point_type' => self::normalizePointType($this->get('pointtype')),
            'content' => (string)$this->get('content'),
            'desired_duration_minutes' => $this->getDurationMinutesValue('desired_duration_minutes'),
            'actual_duration_minutes' => $this->getDurationMinutesValue('actual_duration_minutes'),
            'author_user_id' => (int)$this->get('IDuser_author'),
            'author_email' => trim((string)$this->get('author_email')),
            'concerned_holon_id' => (int)$this->get('IDholon_concerned'),
            'is_handled' => $this->isHandled() ? 1 : 0,
            'is_confidential' => $this->isConfidential() ? 1 : 0,
            'active' => !empty($this->get('active')) ? 1 : 0,
        ];
    }

    public static function reorderForDocument(int $documentId, array $pointIds): array
    {
        $documentId = (int)$documentId;
        if ($documentId <= 0) {
            return [
                'status' => false,
                'message' => self::uiMessage('document_pv_invalide'),
            ];
        }

        $normalizedPointIds = [];
        foreach ($pointIds as $pointId) {
            $pointId = (int)$pointId;
            if ($pointId > 0) {
                $normalizedPointIds[$pointId] = $pointId;
            }
        }
        $normalizedPointIds = array_values($normalizedPointIds);

        $currentRows = self::fetchAll(
            "SELECT id
            FROM document_pv_point
            WHERE IDdocument = :document_id
              AND COALESCE(active, 1) = 1",
            ['document_id' => $documentId]
        );
        if (!is_array($currentRows)) {
            return [
                'status' => false,
                'message' => self::uiMessage('impossible_de_charger_les_points_du_pv'),
            ];
        }

        $currentPointIds = [];
        foreach ($currentRows as $row) {
            $pointId = (int)($row['id'] ?? 0);
            if ($pointId > 0) {
                $currentPointIds[$pointId] = $pointId;
            }
        }
        $currentPointIds = array_values($currentPointIds);
        sort($currentPointIds);

        $comparisonPointIds = $normalizedPointIds;
        sort($comparisonPointIds);
        if ($comparisonPointIds !== $currentPointIds) {
            return [
                'status' => false,
                'message' => self::uiMessage('la_liste_des_points_a_reordonner_est_incomplete'),
            ];
        }

        foreach ($normalizedPointIds as $index => $pointId) {
            $result = self::execute(
                "UPDATE document_pv_point
                SET position = :position,
                    datemodification = :updated_at
                WHERE IDdocument = :document_id
                  AND id = :point_id",
                [
                    'position' => $index + 1,
                    'updated_at' => date('Y-m-d H:i:s'),
                    'document_id' => $documentId,
                    'point_id' => $pointId,
                ]
            );
            if (!$result) {
                return [
                    'status' => false,
                    'message' => self::uiMessage('impossible_de_reordonner_les_points_du_pv'),
                ];
            }
        }

        return [
            'status' => true,
        ];
    }

    public static function reorderForDocumentByUser(int $documentId, array $pointIds, int $userId = 0): array
    {
        $userId = (int)$userId;
        $documentId = (int)$documentId;
        if ($documentId <= 0) {
            return [
                'status' => false,
                'message' => self::uiMessage('document_pv_invalide'),
            ];
        }

        $normalizedPointIds = [];
        foreach ($pointIds as $pointId) {
            $pointId = (int)$pointId;
            if ($pointId > 0) {
                $normalizedPointIds[$pointId] = $pointId;
            }
        }
        $normalizedPointIds = array_values($normalizedPointIds);

        $currentRows = self::fetchAll(
            "SELECT id
            FROM document_pv_point
            WHERE IDdocument = :document_id
              AND COALESCE(active, 1) = 1",
            ['document_id' => $documentId]
        );
        if (!is_array($currentRows)) {
            return [
                'status' => false,
                'message' => self::uiMessage('impossible_de_charger_les_points_du_pv'),
            ];
        }

        $currentPointIds = [];
        foreach ($currentRows as $row) {
            $pointId = (int)($row['id'] ?? 0);
            if ($pointId > 0) {
                $currentPointIds[$pointId] = $pointId;
            }
        }
        $currentPointIds = array_values($currentPointIds);
        sort($currentPointIds);

        $comparisonPointIds = $normalizedPointIds;
        sort($comparisonPointIds);
        if ($comparisonPointIds !== $currentPointIds) {
            return [
                'status' => false,
                'message' => self::uiMessage('la_liste_des_points_a_reordonner_est_incomplete'),
            ];
        }

        $updatedAt = date('Y-m-d H:i:s');
        foreach ($normalizedPointIds as $index => $pointId) {
            $parameters = [
                'position' => $index + 1,
                'updated_at' => $updatedAt,
                'document_id' => $documentId,
                'point_id' => $pointId,
            ];
            $sql = "UPDATE document_pv_point
                SET position = :position,
                    datemodification = :updated_at";
            if ($userId > 0) {
                $sql .= ",
                    IDuser_modification = :user_id";
                $parameters['user_id'] = $userId;
            }
            $sql .= "
                WHERE IDdocument = :document_id
                  AND id = :point_id";

            $result = self::execute($sql, $parameters);
            if (!$result) {
                return [
                    'status' => false,
                    'message' => self::uiMessage('impossible_de_reordonner_les_points_du_pv'),
                ];
            }
        }

        return [
            'status' => true,
        ];
    }

    public static function reorderHierarchyForDocumentByUser(int $documentId, array $layout, int $userId): array
    {
        $documentId = (int)$documentId;
        $userId = (int)$userId;
        $document = new \dbObject\Document();
        if ($documentId <= 0 || $userId <= 0 || !$document->load($documentId) || !$document->isPvDocument() || $document->isPvValidated()) {
            return ['status' => false, 'message' => self::uiMessage('document_pv_invalide')];
        }

        $rows = self::fetchAll(
            "SELECT id, COALESCE(IDparent, 0) AS parent_id, position, item_type, IDuser_author
             FROM document_pv_point
             WHERE IDdocument = :document_id
               AND COALESCE(active, 1) = 1
             ORDER BY COALESCE(IDparent, 0) ASC, position ASC, id ASC",
            ['document_id' => $documentId]
        );
        if (!is_array($rows)) {
            return ['status' => false, 'message' => self::uiMessage('impossible_de_charger_l_ordre_du_jour')];
        }

        $currentById = [];
        $currentChildren = [];
        foreach ($rows as $row) {
            $id = (int)($row['id'] ?? 0);
            $parentId = (int)($row['parent_id'] ?? 0);
            if ($id <= 0) {
                continue;
            }
            $currentById[$id] = [
                'id' => $id,
                'parentId' => $parentId,
                'position' => (int)($row['position'] ?? 0),
                'itemType' => self::normalizeItemType($row['item_type'] ?? ''),
                'authorUserId' => (int)($row['IDuser_author'] ?? 0),
            ];
            $currentChildren[$parentId][] = $id;
        }

        $submittedById = [];
        $submittedChildren = [];
        foreach ($layout as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $id = (int)($entry['id'] ?? 0);
            $parentId = max(0, (int)($entry['parentId'] ?? 0));
            if ($id <= 0 || isset($submittedById[$id])) {
                continue;
            }
            $submittedById[$id] = ['id' => $id, 'parentId' => $parentId];
            $submittedChildren[$parentId][] = $id;
        }

        $currentIds = array_keys($currentById);
        $submittedIds = array_keys($submittedById);
        sort($currentIds);
        sort($submittedIds);
        if ($currentIds !== $submittedIds) {
            return ['status' => false, 'message' => self::uiMessage('la_structure_de_l_ordre_du_jour_est_incomplete')];
        }

        foreach ($submittedById as $id => $entry) {
            $parentId = (int)$entry['parentId'];
            if ($parentId === $id || ($parentId > 0 && (!isset($currentById[$parentId]) || $currentById[$parentId]['itemType'] !== self::ITEM_TYPE_GROUP))) {
                return ['status' => false, 'message' => self::uiMessage('le_groupe_cible_est_invalide')];
            }

            $visited = [$id => true];
            $ancestorId = $parentId;
            while ($ancestorId > 0) {
                if (isset($visited[$ancestorId]) || !isset($submittedById[$ancestorId])) {
                    return ['status' => false, 'message' => self::uiMessage('les_groupes_ne_peuvent_pas_former_une_boucle')];
                }
                $visited[$ancestorId] = true;
                $ancestorId = (int)$submittedById[$ancestorId]['parentId'];
            }
        }

        if (!$document->canUserReorderPvPoints($userId)) {
            return ['status' => false, 'message' => self::uiMessage('acces_refuse')];
        }
        $canManage = $document->canUserManagePvStructure((int)$document->get('IDorganization'), $userId);
        if (!$canManage && $document->getPvStage() !== \dbObject\Document::PV_STAGE_PREPARATION) {
            return ['status' => false, 'message' => self::uiMessage('le_deplacement_des_points_personnels_est_limite_a_la_preparation')];
        }

        $movableIds = [];
        foreach ($currentById as $id => $item) {
            if ($canManage || ($item['itemType'] === self::ITEM_TYPE_POINT && $item['authorUserId'] === $userId)) {
                $movableIds[$id] = true;
            }
        }
        if (count($movableIds) === 0) {
            return ['status' => false, 'message' => self::uiMessage('aucun_element_ne_peut_etre_deplace')];
        }

        if (!$canManage) {
            $parentIds = array_unique(array_merge(array_keys($currentChildren), array_keys($submittedChildren)));
            foreach ($parentIds as $parentId) {
                $before = array_values(array_filter($currentChildren[$parentId] ?? [], static function (int $id) use ($movableIds): bool {
                    return !isset($movableIds[$id]);
                }));
                $after = array_values(array_filter($submittedChildren[$parentId] ?? [], static function (int $id) use ($movableIds): bool {
                    return !isset($movableIds[$id]);
                }));
                if ($before !== $after) {
                    return ['status' => false, 'message' => self::uiMessage('vous_ne_pouvez_deplacer_que_vos_propres_points')];
                }
            }
        }

        $pdo = self::getPdo();
        if (!$pdo) {
            return ['status' => false, 'message' => self::uiMessage('connexion_a_la_base_impossible')];
        }

        $startedTransaction = false;
        try {
            $startedTransaction = !$pdo->inTransaction();
            if ($startedTransaction) {
                $pdo->beginTransaction();
            }

            $updatedAt = date('Y-m-d H:i:s');
            foreach ($submittedChildren as $parentId => $childIds) {
                foreach (array_values($childIds) as $index => $id) {
                    $nextParentId = (int)$parentId;
                    $nextPosition = $index + 1;
                    if (
                        (int)$currentById[$id]['parentId'] === $nextParentId
                        && (int)$currentById[$id]['position'] === $nextPosition
                    ) {
                        continue;
                    }

                    $result = self::execute(
                        "UPDATE document_pv_point
                         SET IDparent = :parent_id,
                             position = :position,
                             IDuser_modification = :user_id,
                             datemodification = :updated_at
                         WHERE IDdocument = :document_id
                           AND id = :item_id",
                        [
                            'parent_id' => $nextParentId > 0 ? $nextParentId : null,
                            'position' => $nextPosition,
                            'user_id' => $userId,
                            'updated_at' => $updatedAt,
                            'document_id' => $documentId,
                            'item_id' => $id,
                        ]
                    );
                    if ($result === false) {
                        throw new \RuntimeException('pv_agenda_hierarchy_update_failed');
                    }
                }
            }

            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->commit();
            }
        } catch (\Throwable $exception) {
            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['status' => false, 'message' => self::uiMessage('impossible_de_sauver_la_structure_de_l_ordre_du_jour')];
        }

        return ['status' => true];
    }

    public static function normalizeAgendaSortMode($value): string
    {
        $value = trim(mb_strtolower((string)$value, 'UTF-8'));
        return in_array($value, ['none', 'priority', 'creation', 'person', 'role', 'duration'], true)
            ? $value
            : 'none';
    }

    public static function sortAgendaForDocumentByUser(
        int $documentId,
        int $userId,
        $sortMode,
        bool $handledLast,
        bool $groupByType,
        bool $randomizeTies
    ): array {
        $documentId = (int)$documentId;
        $userId = (int)$userId;
        $document = new \dbObject\Document();
        if ($documentId <= 0 || $userId <= 0 || !$document->load($documentId) || !$document->isPvDocument() || $document->isPvValidated()) {
            return ['status' => false, 'message' => self::uiMessage('document_pv_invalide')];
        }
        if (!$document->isPvEditor($userId)
            || !$document->canUserManagePvStructure((int)$document->get('IDorganization'), $userId)
            || $document->getPvStage() === \dbObject\Document::PV_STAGE_REVIEW) {
            return ['status' => false, 'message' => self::uiMessage('vous_ne_pouvez_pas_classer_cet_ordre_du_jour')];
        }

        $rows = self::fetchAll(
            "SELECT id, COALESCE(IDparent, 0) AS parent_id, position, item_type, priority,
                    pointtype, is_handled, datecreation, IDuser_author,
                    IDholon_concerned, desired_duration_minutes
             FROM document_pv_point
             WHERE IDdocument = :document_id
               AND COALESCE(active, 1) = 1
             ORDER BY COALESCE(IDparent, 0) ASC, position ASC, id ASC",
            ['document_id' => $documentId]
        );
        if (!is_array($rows)) {
            return ['status' => false, 'message' => self::uiMessage('impossible_de_charger_l_ordre_du_jour')];
        }

        $sortMode = self::normalizeAgendaSortMode($sortMode);
        $organizationId = (int)$document->get('IDorganization');
        $childrenByParent = [];
        $roleLabels = [];
        foreach ($rows as $row) {
            $id = (int)($row['id'] ?? 0);
            if ($id <= 0) {
                continue;
            }

            $authorUserId = (int)($row['IDuser_author'] ?? 0);
            $concernedHolonId = (int)($row['IDholon_concerned'] ?? 0);
            if ($concernedHolonId > 0 && !array_key_exists($concernedHolonId, $roleLabels)) {
                $roleLabels[$concernedHolonId] = mb_strtolower(self::resolveHolonLabelById($concernedHolonId), 'UTF-8');
            }
            $duration = (int)($row['desired_duration_minutes'] ?? 0);
            $childrenByParent[max(0, (int)($row['parent_id'] ?? 0))][] = [
                'id' => $id,
                'position' => (int)($row['position'] ?? 0),
                'itemType' => self::normalizeItemType($row['item_type'] ?? ''),
                'priority' => self::normalizePriority($row['priority'] ?? 0),
                'pointType' => self::normalizePointType($row['pointtype'] ?? ''),
                'handled' => !empty($row['is_handled']),
                'creation' => strtotime((string)($row['datecreation'] ?? '')) ?: PHP_INT_MAX,
                'author' => $authorUserId > 0
                    ? mb_strtolower(trim(self::getUserDisplayNameForOrganization($authorUserId, $organizationId)), 'UTF-8')
                    : '',
                'roleId' => $concernedHolonId,
                'role' => $concernedHolonId > 0 ? ($roleLabels[$concernedHolonId] ?? '') : '',
                'duration' => $duration > 0 ? $duration : null,
            ];
        }

        $pdo = self::getPdo();
        if (!$pdo) {
            return ['status' => false, 'message' => self::uiMessage('connexion_a_la_base_impossible')];
        }

        $sortRun = static function (array $items) use ($sortMode, $handledLast, $groupByType, $randomizeTies): array {
            foreach ($items as $index => &$item) {
                $item['stableIndex'] = $index;
                $item['randomOrder'] = $randomizeTies ? random_int(0, PHP_INT_MAX) : 0;
            }
            unset($item);

            usort($items, static function (array $left, array $right) use ($sortMode, $randomizeTies): int {
                if ($sortMode === 'priority') {
                    $comparison = $left['priority'] <=> $right['priority'];
                } elseif ($sortMode === 'creation') {
                    $comparison = $left['creation'] <=> $right['creation'];
                } elseif ($sortMode === 'person') {
                    $leftAuthor = $left['author'] === '' ? "\xFF" : $left['author'];
                    $rightAuthor = $right['author'] === '' ? "\xFF" : $right['author'];
                    $comparison = $leftAuthor <=> $rightAuthor;
                } elseif ($sortMode === 'role') {
                    if ($left['role'] === '' && $right['role'] !== '') {
                        $comparison = 1;
                    } elseif ($left['role'] !== '' && $right['role'] === '') {
                        $comparison = -1;
                    } else {
                        $comparison = $left['role'] <=> $right['role'];
                        if ($comparison === 0) {
                            $comparison = $left['roleId'] <=> $right['roleId'];
                        }
                    }
                } elseif ($sortMode === 'duration') {
                    if ($left['duration'] === null && $right['duration'] !== null) {
                        $comparison = 1;
                    } elseif ($left['duration'] !== null && $right['duration'] === null) {
                        $comparison = -1;
                    } elseif ($left['duration'] === null) {
                        $comparison = 0;
                    } else {
                        $comparison = $left['duration'] <=> $right['duration'];
                    }
                } else {
                    $comparison = 0;
                }
                if ($comparison === 0 && $randomizeTies) {
                    $comparison = $left['randomOrder'] <=> $right['randomOrder'];
                }

                return $comparison !== 0
                    ? $comparison
                    : $left['stableIndex'] <=> $right['stableIndex'];
            });
            foreach ($items as $index => &$item) {
                $item['orderIndex'] = $index;
            }
            unset($item);

            if ($groupByType) {
                $typeOrder = [
                    self::TYPE_INFORMATION => 0,
                    self::TYPE_CONSULTATION => 1,
                    self::TYPE_DECISION => 2,
                ];
                usort($items, static function (array $left, array $right) use ($typeOrder): int {
                    $comparison = ($typeOrder[$left['pointType']] ?? 99) <=> ($typeOrder[$right['pointType']] ?? 99);
                    return $comparison !== 0
                        ? $comparison
                        : $left['orderIndex'] <=> $right['orderIndex'];
                });
                foreach ($items as $index => &$item) {
                    $item['orderIndex'] = $index;
                }
                unset($item);
            }

            if ($handledLast) {
                usort($items, static function (array $left, array $right): int {
                    $comparison = (int)$left['handled'] <=> (int)$right['handled'];
                    return $comparison !== 0
                        ? $comparison
                        : $left['orderIndex'] <=> $right['orderIndex'];
                });
            }

            return $items;
        };

        $startedTransaction = false;
        try {
            $startedTransaction = !$pdo->inTransaction();
            if ($startedTransaction) {
                $pdo->beginTransaction();
            }

            $updatedAt = date('Y-m-d H:i:s');
            foreach ($childrenByParent as $children) {
                $nextChildren = [];
                $pointRun = [];
                foreach ($children as $child) {
                    if ($child['itemType'] === self::ITEM_TYPE_GROUP) {
                        $nextChildren = array_merge($nextChildren, $sortRun($pointRun));
                        $pointRun = [];
                        $nextChildren[] = $child;
                        continue;
                    }
                    $pointRun[] = $child;
                }
                $nextChildren = array_merge($nextChildren, $sortRun($pointRun));

                foreach ($nextChildren as $index => $child) {
                    $nextPosition = $index + 1;
                    if ((int)$child['position'] === $nextPosition) {
                        continue;
                    }
                    $result = self::execute(
                        "UPDATE document_pv_point
                         SET position = :position,
                             IDuser_modification = :user_id,
                             datemodification = :updated_at
                         WHERE IDdocument = :document_id
                           AND id = :item_id",
                        [
                            'position' => $nextPosition,
                            'user_id' => $userId,
                            'updated_at' => $updatedAt,
                            'document_id' => $documentId,
                            'item_id' => (int)$child['id'],
                        ]
                    );
                    if ($result === false) {
                        throw new \RuntimeException('pv_agenda_sort_update_failed');
                    }
                }
            }

            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->commit();
            }
        } catch (\Throwable $exception) {
            if ($startedTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['status' => false, 'message' => self::uiMessage('impossible_de_classer_l_ordre_du_jour')];
        }

        return ['status' => true];
    }
}

?>

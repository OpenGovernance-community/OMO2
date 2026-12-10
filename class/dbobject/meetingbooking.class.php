<?php
namespace dbObject;

class MeetingBooking extends DbObject
{
    use CalendarTimeBuffer;
    public static function tableName() { return 'meeting_booking'; }
    public function canView() { return (int)$this->get('IDuser') > 0 && (int)$this->get('IDuser') === (int)($_SESSION['currentUser'] ?? 0); }
    public function canViewDetail() { return $this->canView(); }
    public static function rules()
    {
        return [[['IDuser', 'token', 'guest_name', 'guest_email', 'start_at', 'end_at'], 'required'],
            [['id', 'preparation_minutes', 'closing_minutes', 'schedule_revision'], 'integer'], [['id'], 'safe'],
            [['IDuser', 'IDexternalcalendar', 'IDuser_guest', 'IDexternalcalendar_guest'], 'fk'],
            [['token', 'manage_token', 'status', 'guest_name', 'guest_email', 'resource_url', 'guest_resource_url', 'guest_calendar_status'], 'string'],
            [['reason', 'calendar_data', 'meeting_method', 'reschedule_delivery'], 'text'],
            [['start_at', 'end_at', 'created_at', 'email_sent_at', 'pending_start_at', 'pending_end_at'], 'datetime']];
    }
    public static function attributeLength()
    {
        return ['token' => 64, 'manage_token' => 64, 'status' => 16, 'guest_name' => 190, 'guest_email' => 254, 'resource_url' => 2100,
            'guest_resource_url' => 2100, 'guest_calendar_status' => 16];
    }
    public static function attributeLabels()
    {
        return ['IDuser' => 'Utilisateur', 'IDexternalcalendar' => 'Calendrier', 'token' => 'Référence',
            'IDuser_guest' => 'Visiteur identifié', 'IDexternalcalendar_guest' => 'Calendrier du visiteur',
            'guest_resource_url' => 'Ressource CalDAV du visiteur', 'guest_calendar_status' => 'Ajout dans le calendrier du visiteur',
            'status' => 'État', 'guest_name' => 'Nom', 'guest_email' => 'E-mail', 'reason' => 'Motif',
            'preparation_minutes' => 'Préparation (minutes)', 'closing_minutes' => 'Clôture (minutes)',
            'start_at' => 'Début', 'end_at' => 'Fin', 'resource_url' => 'Ressource CalDAV',
            'calendar_data' => 'Événement', 'created_at' => 'Création', 'email_sent_at' => 'E-mail envoyé', 'meeting_method' => 'Moyen de rencontre',
            'manage_token' => 'Clé de gestion', 'schedule_revision' => 'Version de l’horaire', 'pending_start_at' => 'Début en attente',
            'pending_end_at' => 'Fin en attente', 'reschedule_delivery' => 'Suivi du changement d’horaire'];
    }
    public function meetingMethod(): ?array { return json_decode((string)$this->get('meeting_method'), true) ?: null; }

    public function canManage(int $userId, string $key = ''): bool
    {
        return $this->get('status') === 'confirmed' && (
            ($userId > 0 && in_array($userId, [(int)$this->get('IDuser'), (int)$this->get('IDuser_guest')], true))
            || (preg_match('/^[a-f0-9]{64}$/D', $key) && hash_equals((string)$this->get('manage_token'), $key))
        );
    }

    public function managePath(bool $guest = false): string
    {
        $path = '/meeting/manage.php?id=' . (int)$this->getId();
        return $guest ? $path . '&key=' . rawurlencode((string)$this->get('manage_token')) : $path;
    }

    public function ensureManageToken(): void
    {
        if ($this->get('manage_token')) { return; }
        $id = (int)$this->getId();
        if ($id <= 0 || !self::execute('UPDATE meeting_booking SET manage_token = :key WHERE id = :id AND manage_token IS NULL',
            ['id' => $id, 'key' => bin2hex(random_bytes(32))]) || !$this->load($id, true) || !$this->get('manage_token')) {
            throw new \RuntimeException('storage');
        }
    }

    public function rescheduleDelivery(): array
    {
        return json_decode((string)$this->get('reschedule_delivery'), true) ?: [];
    }

    public static function upcomingForUser(int $userId, \DateTimeInterface $now): array
    {
        if ($userId <= 0) { return []; }
        return self::upcoming('IDuser = :owner OR IDuser_guest = :guest', ['owner' => $userId, 'guest' => $userId], $now);
    }

    public static function upcomingForGuestEmail(string $email, \DateTimeInterface $now): array
    {
        return self::upcoming('guest_email = :email', ['email' => $email], $now);
    }

    private static function upcoming(string $filter, array $parameters, \DateTimeInterface $now): array
    {
        $storageNow = \DateTimeImmutable::createFromInterface($now)->setTimezone(new \DateTimeZone(date_default_timezone_get()));
        $rows = self::fetchAll("SELECT * FROM meeting_booking WHERE status = 'confirmed' AND start_at > :now AND ($filter)
            ORDER BY start_at, id", $parameters + ['now' => $storageNow]);
        if (!is_array($rows)) { throw new \RuntimeException('storage'); }
        return array_map(static function (array $row): self {
            $booking = new self();
            $booking->hydrateFromDatabaseRow($row, true);
            return $booking;
        }, $rows);
    }

    public static function pendingIntervals(int $userId, \DateTimeInterface $start, \DateTimeInterface $end, string $except = ''): array
    {
        $params = ['uid' => $userId, 'start' => $start, 'end' => $end];
        if ($except !== '') { $params['token'] = $except; }
        $rows = self::fetchAll("SELECT start_at, end_at, pending_start_at, pending_end_at, preparation_minutes, closing_minutes FROM meeting_booking
            WHERE IDuser = :uid AND (status = 'pending' OR (status = 'confirmed' AND pending_start_at IS NOT NULL))
            AND DATE_SUB(LEAST(start_at, COALESCE(pending_start_at, start_at)), INTERVAL preparation_minutes MINUTE) < :end
            AND DATE_ADD(GREATEST(end_at, COALESCE(pending_end_at, end_at)), INTERVAL closing_minutes MINUTE) > :start"
            . ($except !== '' ? ' AND token <> :token' : ''), $params);
        if (!is_array($rows)) { throw new \RuntimeException('storage'); }
        $intervals = [];
        foreach ($rows as $row) {
            foreach (['', 'pending_'] as $prefix) {
                if ($row[$prefix . 'start_at'] === null) { continue; }
                $intervals[] = [(new \DateTimeImmutable($row[$prefix . 'start_at']))->modify('-' . (int)$row['preparation_minutes'] . ' minutes'),
                    (new \DateTimeImmutable($row[$prefix . 'end_at']))->modify('+' . (int)$row['closing_minutes'] . ' minutes')];
            }
        }
        return $intervals;
    }
}

<?php
declare(strict_types=1);

namespace dbObject;

class VideoTranslation extends DbObject
{
    private const LEASE_SECONDS = 120;

    public static function tableName() { return 'video_translation'; }

    public static function rules()
    {
        return [
            [['id', 'last_sequence'], 'integer'],
            [['id', 'last_sequence'], 'safe'],
            [['IDuser', 'IDorganization'], 'fk'],
            [['token_hash', 'languages'], 'string'],
            [['continuous'], 'boolean'],
            [['active_until', 'expires_at'], 'datetime'],
        ];
    }

    public static function attributeLength() { return ['token_hash' => 64, 'languages' => 38]; }

    public static function attributeLabels()
    {
        return [
            'IDuser' => 'Hôte',
            'IDorganization' => 'Organisation',
            'token_hash' => 'Empreinte du lien',
            'languages' => 'Langues cibles',
            'continuous' => 'Texte continu',
            'last_sequence' => 'Dernier fragment',
            'active_until' => 'Diffusion active jusqu’à',
            'expires_at' => 'Expiration du lien',
        ];
    }

    public static function createForOwner(int $userId, int $organizationId, array $languages, string $token, bool $continuous = false): self
    {
        $now = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
        $share = new self();
        $share->set('IDuser', $userId);
        $share->set('IDorganization', $organizationId ?: null);
        $share->set('token_hash', hash('sha256', $token));
        $share->set('languages', implode(',', $languages));
        $share->set('continuous', $continuous);
        $share->set('active_until', $now->modify('+' . self::LEASE_SECONDS . ' seconds'));
        $share->set('expires_at', $now->modify('+24 hours'));
        if (empty($share->save()['status'])) throw new \RuntimeException('Could not create translation share.');
        return $share;
    }

    public static function findForOwner(int $id, int $userId): ?self
    {
        $row = self::fetchRow('SELECT * FROM video_translation WHERE id = :id AND IDuser = :owner',
            ['id' => $id, 'owner' => $userId]);
        if ($row === false) {
            if (self::getLastDbError() !== null) throw new \RuntimeException('Could not load translation share.');
            return null;
        }
        $utc = new \DateTimeZone('UTC');
        $row['active_until'] = new \DateTimeImmutable($row['active_until'], $utc);
        $row['expires_at'] = new \DateTimeImmutable($row['expires_at'], $utc);
        $share = new self();
        $share->hydrateFromDatabaseRow($row, true);
        return $share;
    }

    public function isActive(): bool
    {
        $now = new \DateTimeImmutable();
        return $this->get('active_until') > $now && $this->get('expires_at') > $now;
    }

    public function languages(): array { return explode(',', (string)$this->get('languages')); }

    public function isContinuous(): bool { return (bool)$this->get('continuous'); }

    public function keepAlive(): void
    {
        if (!self::execute('UPDATE video_translation SET active_until = DATE_ADD(UTC_TIMESTAMP(), INTERVAL :lease SECOND)
            WHERE id = :id AND active_until > UTC_TIMESTAMP() AND expires_at > UTC_TIMESTAMP()',
            ['id' => (int)$this->getId(), 'lease' => self::LEASE_SECONDS])) {
            throw new \RuntimeException('Could not renew translation share.');
        }
    }

    public function endBroadcast(): void
    {
        if (!self::execute('UPDATE video_translation SET active_until = LEAST(active_until, UTC_TIMESTAMP()) WHERE id = :id',
            ['id' => (int)$this->getId()])) {
            throw new \RuntimeException('Could not close translation share.');
        }
    }

    // Revise the previous fragment and publish the next one in the same transaction.
    public function append(int $sequence, array $translations, ?array $previous = null): ?array
    {
        $pdo = self::getPdo();
        $ownTransaction = !$pdo->inTransaction();
        if ($ownTransaction) $pdo->beginTransaction();
        try {
            $id = (int)$this->getId();
            $statement = self::prepareAndExecute('UPDATE video_translation
                SET last_sequence = :sequence, active_until = DATE_ADD(UTC_TIMESTAMP(), INTERVAL :lease SECOND)
                WHERE id = :id AND last_sequence = :previous AND active_until > UTC_TIMESTAMP() AND expires_at > UTC_TIMESTAMP()',
                ['id' => $id, 'sequence' => $sequence, 'previous' => $sequence - 1, 'lease' => self::LEASE_SECONDS]);
            if ($statement === false) throw new \RuntimeException('Could not advance translation share.');
            $affected = $statement->rowCount();
            $statement->closeCursor();
            self::finishSqlPerformanceStatement($statement, 'execute', true, $affected);
            if ($affected === 1) {
                if ($previous !== null && $sequence > 1) VideoTranslationChunk::replace($id, $sequence - 1, $previous);
                $saved = VideoTranslationChunk::store($id, $sequence, $translations);
            } else {
                $saved = VideoTranslationChunk::findTranslations($id, $sequence);
            }
            if ($ownTransaction) $pdo->commit();
            return $saved;
        } catch (\Throwable $error) {
            if ($ownTransaction && $pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
    }

    public static function readForGuest(string $token, int $after): ?array
    {
        $row = self::fetchRow('SELECT id, languages, continuous, last_sequence, (active_until > UTC_TIMESTAMP()) AS active
            FROM video_translation WHERE token_hash = :token AND expires_at > UTC_TIMESTAMP()',
            ['token' => hash('sha256', $token)]);
        if ($row === false) {
            if (self::getLastDbError() !== null) throw new \RuntimeException('Could not read translation share.');
            return null;
        }
        $continuous = (bool)$row['continuous'];
        $page = (int)$row['last_sequence'] > $after ? VideoTranslationChunk::readAfter((int)$row['id'], $after, !$continuous)
            : ['chunks' => [], 'after' => $after, 'more' => false, 'previous' => null];
        return ['languages' => explode(',', $row['languages']), 'active' => (bool)$row['active'], 'continuous' => $continuous] + $page;
    }

    public static function purgeExpired(): int
    {
        $statement = self::prepareAndExecute('DELETE FROM video_translation WHERE expires_at <= UTC_TIMESTAMP() LIMIT 100');
        if ($statement === false) throw new \RuntimeException('Could not purge expired translation shares.');
        $deleted = $statement->rowCount();
        $statement->closeCursor();
        self::finishSqlPerformanceStatement($statement, 'execute', true, $deleted);
        return $deleted;
    }
}

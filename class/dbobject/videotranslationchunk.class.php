<?php
declare(strict_types=1);

namespace dbObject;

class VideoTranslationChunk extends DbObject
{
    private const PAGE_SIZE = 25;

    public static function tableName() { return 'video_translation_chunk'; }

    public static function rules()
    {
        return [
            [['id', 'sequence'], 'integer'],
            [['id', 'sequence'], 'safe'],
            [['IDvideo_translation'], 'fk'],
            [['translations'], 'string'],
        ];
    }

    public static function attributeLength() { return ['translations' => 65535]; }

    public static function attributeLabels()
    {
        return ['IDvideo_translation' => 'Diffusion', 'sequence' => 'Numéro du fragment', 'translations' => 'Textes traduits'];
    }

    public static function store(int $id, int $sequence, array $translations): array
    {
        $chunk = new self();
        $chunk->set('IDvideo_translation', $id);
        $chunk->set('sequence', $sequence);
        $chunk->set('translations', json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        if (empty($chunk->save()['status'])) throw new \RuntimeException('Could not save translation fragment.');
        return $translations;
    }

    public static function findTranslations(int $id, int $sequence): ?array
    {
        $text = self::fetchValue('SELECT translations FROM video_translation_chunk WHERE IDvideo_translation = :id AND sequence = :sequence',
            ['id' => $id, 'sequence' => $sequence]);
        if ($text !== false) return json_decode($text, true, 512, JSON_THROW_ON_ERROR);
        if (self::getLastDbError() !== null) throw new \RuntimeException('Could not read translation fragment.');
        return null;
    }

    public static function replace(int $id, int $sequence, array $translations): void
    {
        if (!self::execute('UPDATE video_translation_chunk SET translations = :translations
            WHERE IDvideo_translation = :id AND sequence = :sequence', [
                'id' => $id, 'sequence' => $sequence,
                'translations' => json_encode($translations, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ])) {
            throw new \RuntimeException('Could not revise translation fragment.');
        }
    }

    public static function readAfter(int $id, int $after, bool $withPrevious = false): array
    {
        $includePrevious = $withPrevious && $after > 0;
        $rows = self::fetchAll('SELECT sequence, translations FROM video_translation_chunk
            WHERE IDvideo_translation = :id AND sequence > :after ORDER BY sequence LIMIT :limit',
            ['id' => $id, 'after' => $includePrevious ? $after - 1 : $after,
                'limit' => self::PAGE_SIZE + 1 + (int)$includePrevious]);
        if ($rows === false) throw new \RuntimeException('Could not read translation fragments.');

        $previous = null;
        if ($includePrevious && (int)($rows[0]['sequence'] ?? 0) === $after) {
            $row = array_shift($rows);
            if ($rows !== []) $previous = json_decode($row['translations'], true, 512, JSON_THROW_ON_ERROR);
        }
        $more = count($rows) > self::PAGE_SIZE;
        if ($more) $rows = array_slice($rows, 0, self::PAGE_SIZE);
        $chunks = [];
        foreach ($rows as $row) {
            $after = (int)$row['sequence'];
            $chunks[] = json_decode($row['translations'], true, 512, JSON_THROW_ON_ERROR);
        }
        return ['chunks' => $chunks, 'after' => $after, 'more' => $more, 'previous' => $previous];
    }
}

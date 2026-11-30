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

    public static function readAfter(int $id, int $after): array
    {
        $rows = self::fetchAll('SELECT sequence, translations FROM video_translation_chunk
            WHERE IDvideo_translation = :id AND sequence > :after ORDER BY sequence LIMIT :limit',
            ['id' => $id, 'after' => $after, 'limit' => self::PAGE_SIZE + 1]);
        if ($rows === false) throw new \RuntimeException('Could not read translation fragments.');

        $more = count($rows) > self::PAGE_SIZE;
        if ($more) array_pop($rows);
        $chunks = [];
        foreach ($rows as $row) {
            $after = (int)$row['sequence'];
            $chunks[] = json_decode($row['translations'], true, 512, JSON_THROW_ON_ERROR);
        }
        return ['chunks' => $chunks, 'after' => $after, 'more' => $more];
    }
}

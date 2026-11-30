<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/shared_functions.php';
require_once dirname(__DIR__) . '/common/visio_translation_broadcast.php';

use dbObject\User;
use dbObject\VideoTranslation;
use dbObject\VideoTranslationChunk;

function translationCheck(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

$firstSource = 'On voudrait que les responsables de ce projet';
$secondSource = 'accordent davantage de temps à la présentation.';
translationCheck(visioTranslationRestoreLiteralBlock('', $firstSource, $secondSource, $firstSource . ' ' . $secondSource) === $firstSource,
    'A revision cannot keep the verb and the rest of the next source block twice.');
translationCheck(visioTranslationRestoreLiteralBlock($firstSource, $secondSource, '', $firstSource . ' ' . $secondSource) === $secondSource,
    'The new fragment does not restate the earlier beginning of the same sentence.');
$earlier = 'Les équipes ont terminé la première partie et, au moins pour certaines, et au moins pour certaines, elles attendent la suite du projet';
$continuation = 'pour préparer la prochaine réunion.';
$leaked = 'Les équipes ont terminé la première partie et, au moins pour certaines, elles attendent la suite du projet ' . $continuation;
translationCheck(visioTranslationRestoreLiteralBlock($earlier, $continuation, '', $leaked) === $continuation,
    'A long echo can omit a few words from the earlier source.');
$deliberate = 'Nous devons regarder toutes les pièces du dossier.';
translationCheck(visioTranslationRestoreLiteralBlock($deliberate, $deliberate, '', $deliberate) === $deliberate,
    'A long repetition in the spoken source remains present.');
translationCheck(visioTranslationRestoreLiteralBlock($deliberate, $deliberate, '', $deliberate . ' ' . $deliberate) === $deliberate,
    'The current block keeps its spoken repetition while removing an extra copy of the earlier block.');
$translation = 'We would like the project managers to take more time for the presentation.';
translationCheck(visioTranslationRestoreLiteralBlock($firstSource, $secondSource, '', $translation) === $translation,
    'A translation into another language is preserved when literal source alignment is unavailable.');

$pdo = VideoTranslation::getPdo();
$pdo->beginTransaction();
try {
    $owner = new User();
    $owner->set('email', 'visio-translation-' . bin2hex(random_bytes(8)) . '@example.invalid');
    $owner->set('active', 1);
    translationCheck(!empty($owner->save()['status']), 'Create the host fixture.');
    $ownerId = (int)$owner->getId();
    $token = visioBase64Url(random_bytes(32));
    $share = VideoTranslation::createForOwner($ownerId, 0, ['fr', 'de', 'it'], $token);
    $id = (int)$share->getId();

    translationCheck($share->get('token_hash') === hash('sha256', $token), 'Store only the reader token hash.');
    translationCheck(VideoTranslation::readForGuest(str_repeat('A', 43), 0) === null, 'Reject other reader tokens.');
    translationCheck(VideoTranslation::findForOwner($id, $ownerId + 1) === null, 'Reject a different host account.');
    $loaded = VideoTranslation::findForOwner($id, $ownerId);
    translationCheck($loaded !== null && $loaded->isActive(), 'The owner can load an active share.');
    $loaded->keepAlive();
    $first = ['fr' => 'À bientôt !', 'de' => 'Bis bald!', 'it' => 'A presto!'];
    translationCheck($loaded->append(2, $first) === null, 'A gap in the sequence is rejected.');
    translationCheck($loaded->append(1, $first) === $first, 'Publish the first part in every language.');
    translationCheck($loaded->append(1, ['fr' => 'Doublon']) === $first, 'An interrupted response can be retried safely.');
    $page = VideoTranslation::readForGuest($token, 0);
    translationCheck(!$page['continuous'] && $page['chunks'] === [$first] && $page['previous'] === null,
        'Show the provisional fragment immediately in an existing broadcast.');

    $firstRevision = ['fr' => 'À très bientôt, tout le monde !', 'de' => 'Bis sehr bald, zusammen!', 'it' => 'A prestissimo, a tutti!'];
    $second = ['fr' => 'Merci.', 'de' => 'Danke.', 'it' => 'Grazie.'];
    translationCheck($loaded->append(2, $second, $firstRevision) === $second, 'Publish the second part with a revision of the first.');
    $page = VideoTranslation::readForGuest($token, 1);
    translationCheck($page['previous'] === $firstRevision && $page['chunks'] === [$second] && $page['after'] === 2,
        'A connected reader gets the revised first part and the provisional second part together.');
    $page = VideoTranslation::readForGuest($token, 2);
    translationCheck($page['previous'] === null && $page['chunks'] === [], 'An idle poll sends no repeated revision.');
    translationCheck($loaded->append(2, $first, $first) === $second, 'Retrying a publication returns its stored text.');
    translationCheck($loaded->append(4, $first, $first) === null, 'A gap cannot modify a stored fragment.');
    translationCheck(VideoTranslationChunk::findTranslations($id, 1) === $firstRevision, 'Retries preserve the finalized revision.');

    $secondRevision = ['fr' => 'Merci beaucoup.', 'de' => 'Vielen Dank.', 'it' => 'Grazie mille.'];
    translationCheck($loaded->append(3, $first, $secondRevision) === $first, 'Revise the latest fragment when the next part comes in.');
    $page = VideoTranslation::readForGuest($token, 1);
    translationCheck($page['previous'] === $firstRevision && $page['chunks'] === [$secondRevision, $first],
        'A reader catching up gets the latest revision for each affected fragment.');
    for ($sequence = 4; $sequence <= 27; $sequence++) {
        translationCheck($loaded->append($sequence, $first) === $first, 'Publish later fragments in order.');
    }

    $page = VideoTranslation::readForGuest($token, 0);
    translationCheck($page['active'] && $page['languages'] === ['fr', 'de', 'it'], 'The reader sees exactly the selected languages.');
    translationCheck($page['after'] === 25 && $page['more'] && $page['chunks'][0] === $firstRevision && $page['chunks'][1] === $secondRevision,
        'A reader joining late gets the latest text and a bounded batch with intact UTF-8.');
    $page = VideoTranslation::readForGuest($token, $page['after']);
    translationCheck($page['after'] === 27 && !$page['more'] && count($page['chunks']) === 2, 'The reader resumes from the cursor.');

    $loaded->endBroadcast();
    $loaded->keepAlive();
    $page = VideoTranslation::readForGuest($token, 26);
    translationCheck(!$page['active'] && $page['chunks'] === [$first], 'The finished broadcast remains readable and cannot restart.');
    translationCheck($loaded->append(28, $first, $firstRevision) === null, 'A finished broadcast refuses new fragments and revisions.');
    translationCheck(VideoTranslationChunk::findTranslations($id, 27) === $first, 'The last available version stays readable at the end.');

    $loaded = VideoTranslation::findForOwner($id, $ownerId);
    $loaded->set('expires_at', new DateTimeImmutable('-1 minute', new DateTimeZone('UTC')));
    translationCheck(!empty($loaded->save()['status']), 'Expire the test link.');
    translationCheck(VideoTranslation::readForGuest($token, 0) === null, 'Reject expired reader tokens.');
    translationCheck(VideoTranslation::purgeExpired() >= 1, 'Purge expired shares.');
    translationCheck(VideoTranslationChunk::findTranslations($id, 1) === null, 'The purge also removes transcript text.');

    $continuousToken = visioBase64Url(random_bytes(32));
    $continuous = VideoTranslation::createForOwner($ownerId, 0, ['fr', 'de', 'it'], $continuousToken, true);
    $publish = static function (int $sequence, array $deltas) use ($ownerId, $continuous): array {
        return visioUpdateTranslationBroadcast([
            'broadcast' => 'publish',
            'id' => $continuous->getId(),
            'sequence' => $sequence,
            'translations' => json_encode($deltas, JSON_THROW_ON_ERROR),
        ], $ownerId, static fn (string $key): string => $key);
    };
    $deltas = [['fr' => ' Bon', 'de' => ' Guten'], ['fr' => 'jour', 'de' => ' ', 'it' => ' Ciao'], ['fr' => ' !', 'de' => 'Tag!']];
    translationCheck($publish(1, ['en' => 'Hello'])[0] === 422, 'Reject a delta outside the selected languages.');
    foreach ($deltas as $index => $batch) {
        translationCheck($publish($index + 1, $batch) === [200, ['translations' => $batch]],
            'Store asynchronous language deltas and their whitespace as received.');
    }
    translationCheck($publish(2, ['fr' => 'Doublon']) === [200, ['translations' => $deltas[1]]],
        'A retried Realtime batch returns the stored deltas.');
    $page = VideoTranslation::readForGuest($continuousToken, 0);
    translationCheck($page['continuous'] && $page['chunks'] === $deltas, 'A late reader receives the exact deltas in order.');
    $page = VideoTranslation::readForGuest($continuousToken, 1);
    translationCheck(!$page['resumable'] && $page['previous'] === null && $page['chunks'] === array_slice($deltas, 1),
        'Older Realtime broadcasts stay compatible.');

    $resumeToken = visioBase64Url(random_bytes(32));
    $languages = ['fr', 'de'];
    $initial = VideoTranslation::createForOwner($ownerId, 0, $languages, $resumeToken, true, true);
    $initialId = (int)$initial->getId();
    $expiry = $initial->get('expires_at')->getTimestamp();
    translationCheck((int)$initial->get('generation') === 1, 'A resumable broadcast starts with its own writer generation.');
    translationCheck($initial->append(1, ['de' => 'Hallo.']) === ['de' => 'Hallo.'], 'Append before reloading.');
    $initial->endBroadcast();
    $page = VideoTranslation::readForGuest($resumeToken, 1);
    translationCheck(!$page['active'] && $page['resumable'], 'A reader can wait when the host pauses.');
    translationCheck(VideoTranslation::resumeForOwner($ownerId + 1, 0, $languages, $resumeToken) === null
        && VideoTranslation::resumeForOwner($ownerId, 1, $languages, $resumeToken) === null
        && VideoTranslation::resumeForOwner($ownerId, 0, ['it'], $resumeToken) === null,
        'A reader token cannot resume a different account, organization or set of languages.');

    $resumed = VideoTranslation::resumeForOwner($ownerId, 0, $languages, $resumeToken);
    translationCheck($resumed !== null && (int)$resumed->getId() === $initialId && $resumed->isActive()
        && (int)$resumed->get('generation') === 2 && (int)$resumed->get('last_sequence') === 1
        && $resumed->get('expires_at')->getTimestamp() === $expiry, 'Resume the same reader link and cursor with a new writer.');
    $initial->endBroadcast();
    translationCheck($initial->append(1, ['de' => 'Früherer Ausschnitt']) === null
        && $initial->append(2, ['de' => 'Früherer Ausschnitt']) === null, 'A stale writer cannot publish or retry after a reload.');
    translationCheck($resumed->append(2, ['de' => ' Guten Abend.']) === ['de' => ' Guten Abend.'], 'Append after reloading.');
    $page = VideoTranslation::readForGuest($resumeToken, 1);
    translationCheck($page['active'] && $page['chunks'] === [['de' => ' Guten Abend.']],
        'Continue from the same cursor even after a delayed stop from the old page.');
    $resumed->set('expires_at', new DateTimeImmutable('-1 minute', new DateTimeZone('UTC')));
    translationCheck(!empty($resumed->save()['status'])
        && VideoTranslation::resumeForOwner($ownerId, 0, $languages, $resumeToken) === null, 'An expired link cannot be resumed.');
    echo "OK visio translation\n";
} finally {
    $pdo->rollBack();
}

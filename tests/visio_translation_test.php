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
    for ($sequence = 2; $sequence <= 27; $sequence++) {
        translationCheck($loaded->append($sequence, $first) === $first, 'Publish later fragments in order.');
    }

    $page = VideoTranslation::readForGuest($token, 0);
    translationCheck($page['active'] && $page['languages'] === ['fr', 'de', 'it'], 'The reader sees exactly the selected languages.');
    translationCheck($page['after'] === 25 && $page['more'] && $page['chunks'][0] === $first, 'The reader gets a bounded batch with intact UTF-8.');
    $page = VideoTranslation::readForGuest($token, $page['after']);
    translationCheck($page['after'] === 27 && !$page['more'] && count($page['chunks']) === 2, 'The reader resumes from the cursor.');

    $loaded->endBroadcast();
    $loaded->keepAlive();
    $page = VideoTranslation::readForGuest($token, 26);
    translationCheck(!$page['active'] && $page['chunks'] === [$first], 'The finished broadcast remains readable and cannot restart.');
    translationCheck($loaded->append(28, $first) === null, 'A finished broadcast refuses new fragments.');

    $loaded = VideoTranslation::findForOwner($id, $ownerId);
    $loaded->set('expires_at', new DateTimeImmutable('-1 minute', new DateTimeZone('UTC')));
    translationCheck(!empty($loaded->save()['status']), 'Expire the test link.');
    translationCheck(VideoTranslation::readForGuest($token, 0) === null, 'Reject expired reader tokens.');
    translationCheck(VideoTranslation::purgeExpired() >= 1, 'Purge expired shares.');
    translationCheck(VideoTranslationChunk::findTranslations($id, 1) === null, 'The purge also removes transcript text.');
    echo "OK visio translation\n";
} finally {
    $pdo->rollBack();
}

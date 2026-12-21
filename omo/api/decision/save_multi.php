<?php
require_once __DIR__ . '/ui_translations.php';
require_once dirname(__DIR__) . '/bootstrap.php';
require_once __DIR__ . '/modules/context.php';
require_once __DIR__ . '/modules/registry.php';
require_once __DIR__ . '/modules/common.php';
require_once dirname(__DIR__, 3) . '/common/notification_center.php';

use dbObject\DbObject;
use dbObject\DecisionProcess;

header('Content-Type: application/json; charset=UTF-8');

function omoDecisionMultiSaveRespond(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function omoDecisionMultiSaveExecute(string $saveFile, array $postData): OmoDecisionModuleCapturedResponse
{
    $_POST = $postData;
    try {
        require $saveFile;
    } catch (OmoDecisionModuleCapturedResponse $response) {
        return $response;
    }

    throw new RuntimeException('Le module n’a retourné aucun résultat.');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    omoDecisionMultiSaveRespond(405, [
        'status' => false,
        'message' => omoDecisionUiT('methode_non_autorisee'),
    ]);
}

$serializedGroups = $_POST['groups'] ?? [];
if (!is_array($serializedGroups) || count($serializedGroups) < 1 || count($serializedGroups) > 100) {
    omoDecisionMultiSaveRespond(400, [
        'status' => false,
        'message' => omoDecisionUiT('la_liste_des_questions_est_invalide'),
    ]);
}

$saveFiles = [
    DecisionProcess::METHOD_SIMPLE_VOTE => __DIR__ . '/modules/vote/save.php',
    DecisionProcess::METHOD_MAJORITY_JUDGMENT => __DIR__ . '/modules/majority_judgment/save.php',
    DecisionProcess::METHOD_CONSENT => __DIR__ . '/modules/consent/save.php',
    DecisionProcess::METHOD_CONSULTATION_ONLY => __DIR__ . '/modules/consultation_only/save.php',
];
$groupPayloads = [];
$deletedGroupIds = $_POST['deleted_groups'] ?? [];
if (!is_array($deletedGroupIds) || count($deletedGroupIds) > 100
    || array_filter($deletedGroupIds, static fn($id) => !is_scalar($id) || !ctype_digit((string)$id) || (int)$id <= 0)) {
    omoDecisionMultiSaveRespond(400, ['status' => false, 'message' => omoDecisionUiT('la_liste_des_questions_est_invalide')]);
}
$deletedGroupIds = array_values(array_unique(array_map('intval', $deletedGroupIds)));
foreach ($serializedGroups as $groupIndex => $serializedGroup) {
    if (!is_string($serializedGroup) || strlen($serializedGroup) > 2000000) {
        omoDecisionMultiSaveRespond(400, [
            'status' => false,
            'message' => omoDecisionUiT('le_contenu_d_une_question_est_invalide'),
        ]);
    }
    $groupData = [];
    parse_str($serializedGroup, $groupData);
    $method = DecisionProcess::normalizeEvaluationMethod((string)($groupData['method'] ?? $groupData['evaluation_method'] ?? ''));
    if (!isset($saveFiles[$method])) {
        omoDecisionMultiSaveRespond(400, [
            'status' => false,
            'message' => omoDecisionUiT('le_mode_d_une_question_est_invalide'),
        ]);
    }
    $groupPayloads[] = [
        'originalIndex' => (int)$groupIndex,
        'method' => $method,
        'saveFile' => $saveFiles[$method],
        'postData' => $groupData,
    ];
}

$decisionId = (int)($groupPayloads[0]['postData']['id'] ?? 0);
$isCreatingDecision = $decisionId <= 0;
if ($isCreatingDecision && $deletedGroupIds) {
    omoDecisionMultiSaveRespond(400, ['status' => false, 'message' => omoDecisionUiT('la_liste_des_questions_est_invalide')]);
}
$batchDecision = new DecisionProcess();
if (!$isCreatingDecision && !$batchDecision->load($decisionId)) {
    omoDecisionMultiSaveRespond(404, [
        'status' => false,
        'message' => omoDecisionUiT('prise_de_decision_introuvable'),
    ]);
}
foreach ($groupPayloads as $groupPayload) {
    if (in_array((int)($groupPayload['postData']['gid'] ?? 0), $deletedGroupIds, true)) {
        omoDecisionMultiSaveRespond(400, ['status' => false, 'message' => omoDecisionUiT('la_liste_des_questions_est_invalide')]);
    }
    if ((!$isCreatingDecision && (int)($groupPayload['postData']['id'] ?? 0) !== $decisionId)
        || ($isCreatingDecision && (int)($groupPayload['postData']['id'] ?? 0) !== 0)) {
        omoDecisionMultiSaveRespond(400, [
            'status' => false,
            'message' => omoDecisionUiT('les_questions_n_appartiennent_pas_au_meme_scrutin'),
        ]);
    }
}

$primaryGroup = $isCreatingDecision ? null : $batchDecision->getPrimaryGroup(false);
$primaryGroupId = $primaryGroup ? (int)$primaryGroup->getId() : 0;
$desiredStatus = DecisionProcess::normalizeStatus((string)($groupPayloads[count($groupPayloads) - 1]['postData']['status'] ?? ($isCreatingDecision ? DecisionProcess::STATUS_DRAFT : $batchDecision->get('status'))));
$originalStatus = $isCreatingDecision
    ? DecisionProcess::STATUS_DRAFT
    : DecisionProcess::normalizeStatus($batchDecision->get('status'));
usort($groupPayloads, static function (array $left, array $right) use ($primaryGroupId): int {
    $leftPrimary = (int)($left['postData']['gid'] ?? 0) === $primaryGroupId;
    $rightPrimary = (int)($right['postData']['gid'] ?? 0) === $primaryGroupId;
    if ($leftPrimary === $rightPrimary) {
        return $left['originalIndex'] <=> $right['originalIndex'];
    }
    return $leftPrimary ? 1 : -1;
});

$pdo = DbObject::getPdo();
if (!$pdo) {
    omoDecisionMultiSaveRespond(500, [
        'status' => false,
        'message' => omoDecisionUiT('connexion_a_la_base_impossible'),
    ]);
}

$originalPost = $_POST;
$accessInput = $groupPayloads[count($groupPayloads) - 1]['postData'];
$accessLocked = !$isCreatingDecision && $batchDecision->hasEvaluationStarted();
$results = [];
$failureCode = 500;
$GLOBALS['omoDecisionCaptureModuleResponse'] = true;
$GLOBALS['omoDecisionDeferProposalNotifications'] = true;
$GLOBALS['omoDecisionDeferredProposalIds'] = [];

try {
    $pdo->beginTransaction();
    $lastExecutionIndex = count($groupPayloads) - 1;
    foreach ($groupPayloads as $executionIndex => $groupPayload) {
        if ($isCreatingDecision && $executionIndex > 0) {
            $groupPayload['postData']['id'] = $decisionId;
            $groupPayload['postData']['gid'] = 0;
            $groupPayload['postData']['group_action'] = 'create';
        }
        $groupPayload['postData']['status'] = $executionIndex === $lastExecutionIndex ? $desiredStatus : $originalStatus;
        // A due evaluation would lock the remaining blocks when their context is reloaded.
        if (!$accessLocked && $executionIndex !== $lastExecutionIndex) {
            // A removed consultation must not be validated against its previous active status.
            if ($originalStatus === DecisionProcess::STATUS_CONSULTATION && empty($groupPayload['postData']['consultation_start_at'])) {
                $groupPayload['postData']['status'] = DecisionProcess::STATUS_DRAFT;
            }
            $groupPayload['postData']['evaluation_start_at'] = '';
            $groupPayload['postData']['evaluation_end_at'] = '';
        }
        // Apply access changes once every question has passed its existing permission check.
        // An editor may narrow the scope and lose their own access in this save.
        unset($groupPayload['postData']['visibility_type'], $groupPayload['postData']['edit_visibility_type']);
        $response = omoDecisionMultiSaveExecute($groupPayload['saveFile'], $groupPayload['postData']);
        if ($response->statusCode >= 400 || empty($response->payload['status'])) {
            $failureCode = $response->statusCode;
            throw new RuntimeException((string)($response->payload['message'] ?? omoDecisionUiT('impossible_d_enregistrer_cette_question')));
        }
        if ($isCreatingDecision && $decisionId <= 0) {
            $decisionId = (int)($response->payload['decisionId'] ?? 0);
            if ($decisionId <= 0) {
                throw new RuntimeException(omoDecisionUiT('copy.impossible_de_creer_le_scrutin'));
            }
        }
        $results[$groupPayload['originalIndex']] = $response->payload;
    }
    if (!$batchDecision->load($decisionId, true)) throw new RuntimeException('decision_visibility_load_failed');
    if ($deletedGroupIds) {
        $deleteResult = $batchDecision->deleteDecisionGroupsForManager($deletedGroupIds, (int)($_SESSION['currentUser'] ?? 0));
        if (empty($deleteResult['status'])) {
            $failureCode = (int)($deleteResult['code'] ?? 400);
            throw new RuntimeException((string)$deleteResult['message']);
        }
    }
    $missingProposals = $batchDecision->enforceProposalMinimum($originalStatus);
    $accessResult = $batchDecision->saveVisibilityRulesFromInput($accessInput, $accessLocked);
    if (empty($accessResult['status'])) {
        $failureCode = 400;
        throw new RuntimeException((string)($accessResult['text'] ?? omoDecisionUiT('visibilite_invalide_pour_cette_prise_de_decision')));
    }
    $pdo->commit();
    ksort($results);
    $results = array_values($results);
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_POST = $originalPost;
    unset($GLOBALS['omoDecisionCaptureModuleResponse'], $GLOBALS['omoDecisionDeferProposalNotifications']);
    $GLOBALS['omoDecisionDeferredProposalIds'] = [];
    omoDecisionMultiSaveRespond($failureCode, [
        'status' => false,
        'message' => trim($exception->getMessage()) !== ''
            ? $exception->getMessage()
            : 'Impossible d’enregistrer toutes les questions.',
    ]);
}

$_POST = $originalPost;
$proposalIds = array_values(array_unique(array_map('intval', (array)$GLOBALS['omoDecisionDeferredProposalIds'])));
unset(
    $GLOBALS['omoDecisionCaptureModuleResponse'],
    $GLOBALS['omoDecisionDeferProposalNotifications'],
    $GLOBALS['omoDecisionDeferredProposalIds']
);

if ($batchDecision->load($decisionId, true)) {
    notificationCenterDispatchDecisionSaved($batchDecision, $isCreatingDecision ? null : $originalStatus, $proposalIds);
}

omoDecisionMultiSaveRespond(200, [
    'status' => true,
    'message' => omoDecisionUiT($missingProposals ? 'scrutin_en_preparation_propositions' : 'scrutin_enregistre'),
    'results' => $results,
]);

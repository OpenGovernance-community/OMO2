<?php
declare(strict_types=1);

use dbObject\DecisionGroup;
use dbObject\DecisionProcess;
use dbObject\DecisionProposal;
use dbObject\DecisionResponse;

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once dirname(__DIR__) . '/omo/api/decision/modules/majority_judgment/shared.php';
$GLOBALS['dbName'] = ''; // Use the built-in language catalog without a database.

$proposal = new DecisionProposal();
$proposal->hydrateFromDatabaseRow(['id' => 1, 'start_at' => '2026-12-21 12:00:00'], true);
$group = new class extends DecisionGroup {
    public array $items = [];
    public function getProposals($activeOnly = false) { return new ArrayObject($this->items); }
};
$group->items = [$proposal];
$group->set('decision_type', DecisionProcess::TYPE_DECISION);
$group->set('evaluation_method', DecisionProcess::METHOD_MAJORITY_JUDGMENT);
$decision = new DecisionProcess();
foreach ([
    [[], null], [[0], 0], [[1], 1], [[2], 2], [[3], null],
    [[4], 4], [[5], 5], [[6], 6], [[2, 6], 2], [[2, 4, 6], 4],
    [[3, 3, 4], 4], [[0, 2, 6], 2],
] as [$scores, $expected]) {
    $responses = [];
    foreach ($scores as $score) {
        $response = new DecisionResponse();
        $response->set('parameters', ['majority_judgment' => ['scores' => [1 => $score]]]);
        $responses[] = $response;
    }
    $stats = omoDecisionMajorityJudgmentBuildStats([$proposal], $responses, $group);
    $positive = in_array($expected, [4, 5, 6], true);
    if ($stats[1]['majority_score'] !== $expected || $stats[1]['has_positive_majority'] !== $positive
        || $decision->getCalendarWinningProposalId($group, $responses) !== ($positive ? 1 : null)) {
        throw new RuntimeException('Unexpected majority judgment for ' . json_encode($scores));
    }
}
$settings = omoDecisionMajorityJudgmentMergeConfigIntoParameters([], ['allow_negative_majority' => true]);
$group->set('parameters', $settings);
if (!omoDecisionMajorityJudgmentBuildConfig($group)['allow_negative_majority']) {
    throw new RuntimeException('The exception must survive saving the block settings.');
}
$other = new DecisionProposal();
$other->hydrateFromDatabaseRow(['id' => 2, 'start_at' => '2026-12-22 12:00:00'], true);
foreach ([
    [[0], 1], [[3], null], [[3, 3], null], [[0, 2], 2], [[2, 2], null], [[2, 4], 2], [[3, 0], 2],
] as [$scores, $expected]) {
    $group->items = count($scores) === 1 ? [$proposal] : [$proposal, $other];
    $response = new DecisionResponse();
    $response->set('parameters', ['majority_judgment' => ['scores' => array_combine(range(1, count($scores)), $scores)]]);
    $stats = omoDecisionMajorityJudgmentBuildStats($group->items, [$response], $group);
    if ($decision->getCalendarWinningProposalId($group, [$response]) !== $expected
        || ($expected === 2 && $stats[1]['can_confirm'])
        || ($expected && !$stats[$expected]['can_confirm'])) {
        throw new RuntimeException('Unexpected exception result for ' . json_encode($scores));
    }
}
$group->set('decision_type', DecisionProcess::TYPE_CONSULTATION);
if (omoDecisionMajorityJudgmentBuildConfig($group)['allow_negative_majority']
    || $decision->getCalendarWinningProposalId($group, [$response]) !== null) {
    throw new RuntimeException('A consultation must ignore the decision-only setting.');
}
echo "Decision majority threshold tests passed.\n";

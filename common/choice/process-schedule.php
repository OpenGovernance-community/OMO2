<?php

use dbObject\DecisionProcess;

function omoDecisionScheduleGetSourceLang(): array
{
    return [
        'decisions.schedule.blocked' => ['text' => 'Évaluation bloquée', 'context' => 'Warning heading above the dates of a draft ballot.'],
        'decisions.schedule.blocked_due' => ['text' => 'La date de début est atteinte, mais l’évaluation n’a pas démarré. Le scrutin reste en préparation.', 'context' => 'An evaluation could not start on the scheduled date.'],
        'decisions.schedule.blocked_future' => ['text' => 'La date de début est enregistrée, mais le scrutin restera en préparation si des blocs sont encore vides à cette date.', 'context' => 'A scheduled evaluation still needs proposals.'],
        'decisions.schedule.blocked_action' => ['text' => 'Ajoutez au moins une proposition dans chaque bloc indiqué, puis enregistrez le scrutin.', 'context' => 'How to complete the empty blocks before voting.'],
        'decisions.schedule.blocked_group' => ['text' => 'Bloc {position}', 'context' => 'Position of an empty ballot block.'],
        'decisions.schedule.consultation' => ['text' => "Définir une phase d'élaboration", 'context' => 'Checkbox opening the dates of the proposal and discussion phase.'],
        'decisions.schedule.consultation_help' => ['text' => "La phase d'élaboration précède le vote. Elle permet de recueillir les propositions et d'en débattre avant leur évaluation.", 'context' => 'Explanation of the elaboration phase next to its scheduling checkbox.'],
        'decisions.schedule.evaluation' => ['text' => "Définir une phase d'évaluation", 'context' => 'Checkbox opening the dates of the voting phase.'],
        'decisions.schedule.evaluation_help' => ['text' => "La phase d'évaluation est la période pendant laquelle les participants votent sur les propositions selon la méthode du scrutin.", 'context' => 'Explanation of the evaluation phase next to its scheduling checkbox.'],
        'decisions.schedule.start' => ['text' => 'Début', 'context' => 'Label for the start date and time of a decision phase.'],
        'decisions.schedule.end' => ['text' => 'Fin', 'context' => 'Label for the end date and time of a decision phase.'],
        'decisions.schedule.finish.label' => ['text' => 'Clôturer maintenant', 'context' => 'Action ending the evaluation immediately once every participant has finished.'],
        'decisions.schedule.finish.help' => ['text' => 'Tous les participants ont répondu. Fixer la fin de l’évaluation à maintenant et afficher les résultats.', 'context' => 'Tooltip for early evaluation completion.'],
        'decisions.schedule.finish.confirm' => ['text' => 'Clôturer le scrutin maintenant ? La fin de l’évaluation sera fixée à maintenant. Les modifications non enregistrées seront perdues.', 'context' => 'Confirmation before immediate evaluation completion and editor reload.'],
        'decisions.schedule.finish.pending' => ['text' => 'Clôture en cours…', 'context' => 'Progress label during early evaluation completion.'],
        'decisions.schedule.finish.error' => ['text' => 'Impossible de clôturer le scrutin pour le moment.', 'context' => 'Fallback error when early evaluation completion fails.'],
    ];
}

function omoDecisionRenderProcessStageActions(?DecisionProcess $decision, array $context, array $lang, array $sourceLang, callable $escape): string
{
    if (!$decision || ($context['intent'] ?? 'manage') !== 'manage' || empty($context['canManage']) || !empty($context['isDuplicate'])) return '';
    $interrupt = $decision->canInterruptEvaluation();
    if (!$interrupt && !$decision->canFinishEvaluationNow()) return '';
    $label = t($interrupt ? 'decisions.edit.interrupt.label' : 'decisions.schedule.finish.label', [], $lang, $sourceLang);
    $help = t($interrupt ? 'decisions.edit.interrupt.help' : 'decisions.schedule.finish.help', [], $lang, $sourceLang);
    $payload = ['oid' => (int)$context['organizationId'], 'id' => (int)$decision->getId(), 'decision_action' => $interrupt ? 'interrupt' : 'finish_evaluation'];
    return '<button type="button" class="generic-action-button generic-action-button--' . ($interrupt ? 'secondary' : 'main') . '" '
        . ($interrupt ? 'data-omo-decision-interrupt' : 'data-omo-decision-finish')
        . ' title="' . $escape($help) . '" data-request-url="' . $escape(omoDecisionBuildActionUrl())
        . '" data-request-payload="' . $escape(json_encode($payload, JSON_THROW_ON_ERROR)) . '">' . $escape($label) . '</button>';
}

function omoDecisionRenderProcessSchedule(?DecisionProcess $decision, bool $canEditStartDates, bool $canEditEndDates, array $lang, array $sourceLang, callable $escape, bool $consultationOnly = false, bool $readonlyStart = false): string
{
    ob_start();
    $blockedGroups = $consultationOnly ? [] : $decision?->getBlockedEvaluationGroups();
    if ($blockedGroups):
        $due = DecisionProcess::normalizeDateTimeValue($decision->get('evaluation_start_at')) <= new DateTimeImmutable();
        ?>
        <aside class="generic-section generic-section--stack generic-section--warning" role="alert" data-omo-decision-evaluation-warning>
            <strong class="generic-card-title"><?= $escape(t('decisions.schedule.blocked', [], $lang, $sourceLang)) ?></strong>
            <div><?= $escape(t($due ? 'decisions.schedule.blocked_due' : 'decisions.schedule.blocked_future', [], $lang, $sourceLang)) ?></div>
            <div><?= $escape(t('decisions.schedule.blocked_action', [], $lang, $sourceLang)) ?></div>
            <ul>
                <?php foreach ($blockedGroups as $group): ?>
                <li><?= $escape(t('decisions.schedule.blocked_group', ['position' => $group['position']], $lang, $sourceLang)) ?><?= $group['title'] !== '' ? ' · ' . $escape($group['title']) : '' ?></li>
                <?php endforeach; ?>
            </ul>
        </aside>
        <?php
    endif;
    foreach ($consultationOnly ? ['consultation'] : ['consultation', 'evaluation'] as $phase) {
        $values = [];
        foreach (['start', 'end'] as $boundary) {
            $value = $decision ? DecisionProcess::normalizeDateTimeValue($decision->get($phase . '_' . $boundary . '_at')) : null;
            $values[$boundary] = $value instanceof DateTimeInterface ? $value->format('Y-m-d\TH:i') : '';
        }
        $checked = $values['start'] !== '' || $values['end'] !== '';
        $label = t('decisions.schedule.' . $phase, [], $lang, $sourceLang);
        $help = t('decisions.schedule.' . $phase . '_help', [], $lang, $sourceLang);
        ?>
        <div class="generic-accordion generic-accordion--collapsible generic-accordion--action-only generic-accordion--inline<?= $checked ? '' : ' is-collapsed' ?>" data-generic-accordion data-omo-decision-schedule-phase="<?= $escape($phase) ?>">
            <div class="generic-accordion__header">
                <div class="generic-heading-with-help">
                    <label class="generic-checkbox"><input type="checkbox" data-generic-accordion-toggle<?= $checked ? ' checked' : '' ?><?= $canEditStartDates ? '' : ' disabled' ?>><span><?= $escape($label) ?></span></label>
                    <details class="generic-context-help generic-context-help--compact" data-generic-context-help-hover><summary aria-label="<?= $escape($help) ?>">?</summary><div class="generic-context-help__content"><?= $escape($help) ?></div></details>
                </div>
            </div>
            <div class="generic-accordion__content generic-form-grid generic-form-grid--pair generic-form-grid--compact">
                <?php foreach (['start', 'end'] as $boundary): ?>
                <label class="generic-form-field">
                    <span class="generic-form-label"><?= $escape(t('decisions.schedule.' . $boundary, [], $lang, $sourceLang)) ?></span>
                    <input type="datetime-local" name="<?= $escape($phase . '_' . $boundary . '_at') ?>" class="generic-form-control generic-form-control--compact" value="<?= $escape($values[$boundary]) ?>"<?= ($boundary === 'start' ? $canEditStartDates : $canEditEndDates) ? '' : ($boundary === 'start' && $readonlyStart ? ' readonly' : ' disabled') ?>>
                </label>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }
    return ob_get_clean();
}

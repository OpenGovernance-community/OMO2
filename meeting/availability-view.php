<?php
function meetingIcon(string $name): string
{
    $paths = [
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/>',
        'repeat' => '<path d="m17 2 4 4-4 4M3 11V9a3 3 0 0 1 3-3h15M7 22l-4-4 4-4m14-1v2a3 3 0 0 1-3 3H3"/>',
        'arrow' => '<path d="M4 12h16m-6-6 6 6-6 6"/>',
        'previous' => '<path d="m14 6-6 6 6 6"/>', 'next' => '<path d="m10 6 6 6-6 6"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'user' => '<circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2Z"/>',
        'note' => '<path d="M14 2H5v20h14V7Zm0 0v5h5M8 12h8m-8 4h6"/>',
    ];
    return '<svg class="meeting-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ($paths[$name] ?? $paths['calendar']) . '</svg>';
}

function meetingMonthKeys(): array
{
    return [1 => 'january', 'february', 'march', 'april', 'may', 'june',
        'july', 'august', 'september', 'october', 'november', 'december'];
}

function meetingFormatDay(DateTimeInterface $date): string
{
    return $date->format('j') . ' ' . mb_strtolower(meetingT(meetingMonthKeys()[(int)$date->format('n')])) . ' ' . $date->format('Y');
}

function meetingRenderAvailability(string $path, DateTimeImmutable $month, DateTimeImmutable $now, array $dayResults,
    ?DateTimeImmutable $selectedDay, ?array $selectedSlot, int $durationMinutes, int $preparationMinutes, callable $renderSelection,
    ?int $maxDuration = null, ?string $methodId = null, ?DateTimeInterface $originalStart = null): void
{
    $currentMonth = $now->modify('first day of this month')->setTime(0, 0);
    $monthKeys = meetingMonthKeys();
    $weekdays = meetingWeekdayKeys();
    $selectedDate = $selectedDay?->format('Y-m-d');
    $monthData = [
        'month' => $month->format('Y-m'),
        'path' => $path,
        'selectedDate' => $selectedDate,
        'defaultDate' => $originalStart?->format('Y-m-d') ?? '',
        'defaultMonth' => ($originalStart ?? $currentMonth)->format('Y-m'),
        'originalStartEpoch' => $originalStart?->getTimestamp(),
        'durationSlots' => intdiv($durationMinutes, 30),
        'maxDuration' => $maxDuration ?? $durationMinutes,
        'preparationMinutes' => $preparationMinutes,
        'days' => [],
        'dates' => [],
        'weekdays' => [],
        'labels' => [],
    ];
    foreach ($dayResults as $date => $result) {
        $dateObject = new DateTimeImmutable($date, $month->getTimezone());
        $monthData['dates'][$date] = meetingFormatDay($dateObject);
        $monthData['weekdays'][$date] = meetingT($weekdays[(int)$dateObject->format('N')]);
        $monthData['days'][$date] = ['state' => $result['state'], 'workingCount' => $result['workingCount'] ?? 0,
            'busySlotCount' => $result['busySlotCount'] ?? 0, 'slots' => array_map(static fn(array $slot): array => [
                'time' => $slot['time'], 'end' => $slot['end']->format('H:i'), 'startEpoch' => $slot['start']->getTimestamp(),
                'free' => $slot['free'], 'pause' => $slot['pause'], 'bookable' => $slot['bookable'],
                'beforeFree' => $slot['before_free'], 'afterFree' => $slot['after_free'],
            ], $result['slots'])];
    }
    foreach (['free', 'partial', 'full', 'closed', 'day_availability', 'select_day', 'day_hint', 'select_time', 'no_slots', 'pause',
        'occupied', 'loading_month', 'unavailable', 'continue', 'range_unavailable', 'duration_limited', 'reschedule_current'] as $key) {
        $monthData['labels'][$key] = meetingT($key);
    }
    if ($originalStart) {
        $monthData['labels']['duration_limited'] = meetingT('reschedule_duration_limited', ['minutes' => $durationMinutes]);
    }

    $url = static function (array $query, string $fragment = '') use ($path, $maxDuration, $durationMinutes, $methodId): string {
        if ($maxDuration !== null) { $query['duration'] = $durationMinutes; }
        if ($methodId !== null) { $query['method'] = $methodId; }
        return $path . (str_contains($path, '?') ? '&' : '?') . http_build_query($query, '', '&', PHP_QUERY_RFC3986) . $fragment;
    };
    $labels = $monthData['labels'];
    ?>
    <div class="meeting-layout">
        <section class="generic-soft-panel generic-soft-panel--elevated generic-soft-panel--stack" aria-labelledby="meeting-month">
            <div class="meeting-month-nav">
                <h2 id="meeting-month" class="generic-card-title generic-card-title--large"><?= meetingEscape(meetingT($monthKeys[(int)$month->format('n')]) . ' ' . $month->format('Y')) ?></h2>
                <nav aria-label="<?= meetingEscape(meetingT('availability')) ?>">
                    <?php if ($month > $currentMonth): ?><a class="generic-action-button generic-action-button--secondary generic-action-button--icon-only" href="<?= meetingEscape($url(['month' => $month->modify('-1 month')->format('Y-m')])) ?>" aria-label="<?= meetingEscape(meetingT('previous')) ?>"><?= meetingIcon('previous') ?></a><?php else: ?><button class="generic-action-button generic-action-button--secondary generic-action-button--icon-only generic-action-button--unavailable" disabled aria-label="<?= meetingEscape(meetingT('previous')) ?>"><?= meetingIcon('previous') ?></button><?php endif; ?>
                    <a class="generic-action-button generic-action-button--secondary" href="<?= meetingEscape($url(['date' => $now->format('Y-m-d')], '#meeting-times')) ?>"><?= meetingEscape(meetingT('today')) ?></a>
                    <?php if ($month->modify('+1 month') <= $now->modify('+365 days')): ?><a class="generic-action-button generic-action-button--secondary generic-action-button--icon-only" href="<?= meetingEscape($url(['month' => $month->modify('+1 month')->format('Y-m')])) ?>" aria-label="<?= meetingEscape(meetingT('next')) ?>"><?= meetingIcon('next') ?></a><?php else: ?><button class="generic-action-button generic-action-button--secondary generic-action-button--icon-only generic-action-button--unavailable" disabled aria-label="<?= meetingEscape(meetingT('next')) ?>"><?= meetingIcon('next') ?></button><?php endif; ?>
                </nav>
            </div>
            <div class="meeting-calendar">
                <?php foreach ($weekdays as $label): ?><span class="meeting-calendar__weekday" title="<?= meetingEscape(meetingT($label)) ?>"><?= meetingEscape(mb_substr(meetingT($label), 0, 3)) ?></span><?php endforeach; ?>
                <?php for ($i = 1; $i < (int)$month->format('N'); $i++): ?><span aria-hidden="true"></span><?php endfor; ?>
                <?php foreach ($dayResults as $date => $data): ?>
                    <?php
                    $dayLabel = !empty($data['workingCount']) ? meetingT('day_availability', ['free' => $data['workingCount'] - $data['busySlotCount'], 'total' => $data['workingCount']]) : meetingT($data['label'] ?? $data['state']);
                    $dateLabel = $monthData['dates'][$date] . ' : ' . $dayLabel;
                    $occupationAttributes = !empty($data['busySlotCount']) ? ' data-busy-slots="' . (int)$data['busySlotCount'] . '" style="--param-freebusy-busy-hue:' . (48 * (1 - $data['busySlotCount'] / $data['workingCount'])) . '"' : '';
                    ?>
                    <?php if ($data['state'] === 'closed'): ?><span class="meeting-calendar__day" data-state="closed" title="<?= meetingEscape($dayLabel) ?>" aria-label="<?= meetingEscape($dateLabel) ?>"><strong><?= (int)substr($date, -2) ?></strong></span>
                    <?php else: ?><a class="meeting-calendar__day" data-date="<?= meetingEscape($date) ?>" data-state="<?= $data['state'] ?>"<?= $occupationAttributes ?> title="<?= meetingEscape($dayLabel) ?>" href="<?= meetingEscape($url(['date' => $date], '#meeting-times')) ?>" aria-label="<?= meetingEscape($dateLabel) ?>" <?= $selectedDate === $date ? 'aria-current="date"' : '' ?>><strong><?= (int)substr($date, -2) ?></strong></a><?php endif; ?>
                <?php endforeach; ?>
            </div>
            <ul class="meeting-legend" aria-label="<?= meetingEscape(meetingT('availability')) ?>"><?php foreach (['free', 'occupation', 'closed'] as $state): ?><li data-state="<?= $state ?>"><span class="meeting-status-dot" aria-hidden="true"></span><?= meetingEscape(meetingT($state === 'closed' ? 'closed_short' : ($state === 'occupation' ? 'occupation_scale' : $state))) ?></li><?php endforeach; ?></ul>
        </section>
        <aside id="meeting-times" class="generic-soft-panel generic-soft-panel--elevated generic-soft-panel--stack meeting-times" aria-labelledby="meeting-day">
            <?php if (!$selectedDay): ?>
                <div class="meeting-empty"><span class="meeting-icon-disc"><?= meetingIcon('calendar') ?></span><h2 id="meeting-day" class="generic-card-title generic-card-title--large"><?= meetingEscape(meetingT('select_day')) ?></h2><p class="meeting-muted"><?= meetingEscape(meetingT('day_hint')) ?></p></div>
            <?php elseif ($selectedSlot): ?>
                <div class="meeting-selection">
                    <p class="meeting-eyebrow"><?= meetingEscape($monthData['weekdays'][$selectedDate]) ?></p>
                    <div class="meeting-selection__line"><h2 id="meeting-day" class="generic-card-title generic-card-title--big"><?= meetingEscape($monthData['dates'][$selectedDate]) ?></h2><strong class="meeting-selection__time"><?= meetingEscape($selectedSlot['time'] . ' - ' . $selectedSlot['booking_end']->format('H:i')) ?></strong></div>
                    <a href="<?= meetingEscape($url(['date' => $selectedDate], '#meeting-times')) ?>"><?= meetingEscape(meetingT('change_time')) ?></a>
                </div>
                <?php $renderSelection($selectedDay, $selectedSlot); ?>
            <?php else: ?>
                <div><p class="meeting-eyebrow"><?= meetingEscape($monthData['weekdays'][$selectedDate]) ?></p><h2 id="meeting-day" class="generic-card-title generic-card-title--large"><?= meetingEscape($monthData['dates'][$selectedDate]) ?></h2></div>
                <p class="meeting-muted"><?= meetingEscape(meetingT('select_time')) ?></p>
                <?php $selectedDayResult = $dayResults[$selectedDate]; ?>
                <?php if ($selectedDayResult['state'] === 'full' || !$selectedDayResult['slots']): ?><p class="generic-help-text"><?= meetingEscape(meetingT('no_slots')) ?></p><?php endif; ?>
                <div class="meeting-slots">
                    <?php $inPause = false; foreach ($selectedDayResult['slots'] as $slot): ?>
                        <?php if ($slot['pause']): ?>
                            <?php if (!$inPause): ?><div class="meeting-slots__pause" role="separator" aria-label="<?= meetingEscape(meetingT('pause')) ?>"></div><?php endif; ?>
                            <?php $inPause = true; continue; ?>
                        <?php endif; ?>
                        <?php
                        $inPause = false;
                        $label = $slot['time'] . ' - ' . $slot['end']->format('H:i');
                        $status = $slot['start'] == $originalStart ? $labels['reschedule_current'] : $labels[$slot['free'] ? 'duration_limited' : 'occupied'];
                        ?>
                        <?php if ($slot['selection_time'] !== null): ?><a class="generic-action-button generic-action-button--choice meeting-slot" href="<?= meetingEscape($url(['date' => $selectedDate, 'time' => $slot['selection_time']], '#meeting-times')) ?>"><?= meetingEscape($label) ?></a>
                        <?php elseif ($slot['free']): ?><button class="generic-action-button generic-action-button--choice generic-action-button--choice-limited meeting-slot" disabled title="<?= meetingEscape($status) ?>" aria-label="<?= meetingEscape($label . ' : ' . $status) ?>"><?= meetingEscape($label) ?></button>
                        <?php else: ?><button class="generic-action-button generic-action-button--secondary generic-action-button--unavailable meeting-slot" disabled aria-label="<?= meetingEscape($label . ' : ' . $status) ?>"><?= meetingEscape($label) ?></button><?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
    <script type="application/json" data-meeting-month-data><?= json_encode($monthData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
    <script defer src="<?= meetingEscape(commonAssetUrl('/common/calendar/availability-model.js')) ?>"></script>
    <script defer src="<?= meetingEscape(commonAssetUrl('/common/calendar/availability-view.js')) ?>"></script>
    <script defer src="<?= meetingEscape(commonAssetUrl('/meeting/meeting.js')) ?>"></script>
    <?php
}

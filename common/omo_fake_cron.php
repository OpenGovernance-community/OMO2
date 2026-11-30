<?php
require_once __DIR__ . '/faq_fake_cron.php';
require_once __DIR__ . '/stats_ethercalc_sync.php';
require_once __DIR__ . '/stats_spreadsheet_sync.php';
require_once __DIR__ . '/notification_center.php';
require_once __DIR__ . '/omo_cron_log.php';
require_once __DIR__ . '/omo_maintenance_lock.php';
require_once __DIR__ . '/organization_backup.php';
require_once __DIR__ . '/performance_monitor.php';

if (!function_exists('omo_run_fake_cron_maintenance')) {
    function omo_run_fake_cron_maintenance($checklistLimit = 50, $force = false, $source = 'unknown')
    {
        return commonPerformanceCron('cron', (string)$source, static fn () => omoRunMaintenanceLocked(
            static fn (): array => omo_run_fake_cron_maintenance_tasks($checklistLimit, $force, $source),
            (string)$source,
            (bool)$force || $source === 'organization_import'
        ));
    }

    function omo_run_fake_cron_maintenance_tasks($checklistLimit, $force, $source)
    {
        $logContext = omoCronStartMaintenanceLog($source);
        $failedTasks = array();
        $result = [
            'organizationBackupsSent' => 0,
            'calDavCacheEntriesDeleted' => 0,
            'faqProcessed' => 0,
            'checklistProjectsCreated' => 0,
            'checklistRecurringProjectsCreated' => 0,
            'checklistRunsCompleted' => 0,
            'ethercalcIndicatorsSynced' => 0,
            'spreadsheetIndicatorsSynced' => 0,
            'decisionNotificationsProcessed' => 0,
            'eventNotificationsProcessed' => 0,
            'pvReviewsClosed' => 0,
            'pvNotificationsProcessed' => 0,
            'meetingParticipantsFrozen' => 0,
            'meetingOccurrencesCreated' => 0,
            'meetingDocumentTitlesRepaired' => 0,
            'projectsReactivated' => 0,
        ];

        $runTask = static function ($name, $errorPrefix, callable $callback) use (&$failedTasks) {
            try {
                return (int)commonPerformanceCron('task', (string)$name, $callback);
            } catch (\Throwable $exception) {
                $failedTasks[] = (string)$name;
                error_log((string)$errorPrefix . $exception->getMessage());
                return 0;
            }
        };

        $result['performanceSamplesAggregated'] = $runTask(
            'performance_aggregation', 'OMO performance aggregation failed: ',
            static fn () => \dbObject\PerformanceRequest::aggregate()
        );

        $result['organizationBackupsSent'] = $runTask(
            'organization_backups',
            'OMO organization backup maintenance failed: ',
            static fn () => omoProcessOrganizationBackups((string)$source)
        );

        $result['calDavCacheEntriesDeleted'] = $runTask(
            'caldav_cache_cleanup',
            'OMO fake cron CalDAV cache cleanup failed: ',
            static function () {
                return \dbObject\CalDavCache::cleanup() + \dbObject\CalDavRateLimit::cleanup();
            }
        );

        $result['videoTranslationsDeleted'] = $runTask(
            'video_translation_cleanup',
            'OMO live translation cleanup failed: ',
            static fn () => \dbObject\VideoTranslation::purgeExpired()
        );

        $result['faqProcessed'] = $runTask(
            'faq_reliability',
            'OMO fake cron FAQ maintenance failed: ',
            static function () {
                return faq_maybe_run_fake_cron();
            }
        );
        $result['checklistProjectsCreated'] = $runTask(
            'checklist_activation',
            'OMO fake cron timed checklist maintenance failed: ',
            static function () use ($checklistLimit) {
                return \dbObject\ChecklistRunItem::activatePendingBatch($checklistLimit);
            }
        );
        $result['checklistRecurringProjectsCreated'] = $runTask(
            'checklist_recurrence',
            'OMO fake cron recurring checklist maintenance failed: ',
            static function () use ($checklistLimit) {
                return \dbObject\ChecklistItemRecurrence::activateDueBatch($checklistLimit);
            }
        );
        $result['checklistProjectsCreated'] += $result['checklistRecurringProjectsCreated'];
        $result['checklistRunsCompleted'] = $runTask(
            'checklist_completion',
            'OMO fake cron checklist status synchronization failed: ',
            static function () {
                return \dbObject\ChecklistRun::syncRunningBatch(100);
            }
        );
        $result['ethercalcIndicatorsSynced'] = $runTask(
            'ethercalc_indicators',
            'OMO fake cron EtherCalc indicator synchronization failed: ',
            static function () {
                return omoStatsMaybeSynchronizeEthercalcIndicators(20);
            }
        );
        $result['spreadsheetIndicatorsSynced'] = $runTask(
            'spreadsheet_indicators',
            'OMO fake cron spreadsheet indicator synchronization failed: ',
            static function () {
                return omoStatsMaybeSynchronizeSpreadsheetIndicators(20);
            }
        );
        $result['decisionNotificationsProcessed'] = $runTask(
            'decision_notifications',
            'OMO fake cron decision notification maintenance failed: ',
            static function () use ($force) {
                return notificationCenterMaybeProcessDecisionLifecycle(200, $force);
            }
        );
        $result['meetingDocumentTitlesRepaired'] = $runTask(
            'meeting_document_titles', 'OMO meeting document title repair failed: ',
            static fn () => \dbObject\EventRecurrence::repairLegacyDocumentTitlesBatch(20)
        );
        $result['meetingParticipantsFrozen'] = $runTask(
            'meeting_participants', 'OMO meeting participant snapshot failed: ',
            static fn () => \dbObject\Event::freezePastMeetingParticipantsBatch(200)
        );
        $result['meetingOccurrencesCreated'] = $runTask(
            'meeting_recurrence', 'OMO meeting récurrence maintenance failed: ',
            static fn () => \dbObject\EventRecurrence::generateDueBatch(100)
        );
        $result['eventNotificationsProcessed'] = $runTask(
            'event_notifications',
            'OMO fake cron event notification maintenance failed: ',
            static function () use ($force) {
                return notificationCenterMaybeProcessEventLifecycle(200, $force);
            }
        );
        $result['pvReviewsClosed'] = $runTask(
            'pv_review_closure', 'OMO PV review maintenance failed: ',
            static fn () => \dbObject\Document::closeDuePvReviewsBatch(200)
        );
        $result['pvNotificationsProcessed'] = $runTask(
            'pv_notifications', 'OMO PV notification maintenance failed: ',
            static fn () => \dbObject\DocumentPvNotification::processPending(200)
        );
        $result['meetingInvitationsProcessed'] = $runTask(
            'meeting_invitations', 'OMO recurring invitation maintenance failed: ',
            static fn () => notificationCenterProcessRecurringInvitations(200)
        );
        $result['projectsReactivated'] = $runTask(
            'project_blocked_reactivation',
            'OMO fake cron blocked project reactivation failed: ',
            static function () {
                return \dbObject\Project::reactivateDueBlockedBatch(200);
            }
        );
        $result['objectMailRecipientsProcessed'] = $runTask(
            'object_mail',
            'OMO object mail maintenance failed: ',
            static fn () => \dbObject\ObjectMail::processBatch(20)
        );
        omoCronFinishMaintenanceLog($logContext, $failedTasks);
        $result['performanceFailedTasks'] = $failedTasks;

        return $result;
    }
}

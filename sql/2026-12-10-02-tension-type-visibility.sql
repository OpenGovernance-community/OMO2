-- @migration
-- Existing tensions were listed only for their authors.
ALTER TABLE `tension`
  ADD COLUMN `tension_type` varchar(30) NOT NULL DEFAULT 'general' AFTER `description`,
  ADD COLUMN `visibility_type` varchar(30) NOT NULL DEFAULT 'self' AFTER `tension_type`,
  ADD COLUMN `revision` int unsigned NOT NULL DEFAULT 1 AFTER `visibility_type`,
  ADD COLUMN `expected` text DEFAULT NULL,
  ADD COLUMN `impact` text DEFAULT NULL,
  ADD COLUMN `immediate_measure` text DEFAULT NULL,
  ADD COLUMN `causes` text DEFAULT NULL,
  ADD COLUMN `personal_need` text DEFAULT NULL,
  ADD COLUMN `governance_context` text DEFAULT NULL,
  ADD COLUMN `next_step` text DEFAULT NULL,
  ADD COLUMN `verification` text DEFAULT NULL,
  ADD COLUMN `outcome` text DEFAULT NULL;

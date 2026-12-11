-- @migration
CREATE TABLE IF NOT EXISTS `tension_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `IDorganization` int(11) NOT NULL,
  `revision` int unsigned NOT NULL DEFAULT 1,
  `configuration` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tension_settings_organization` (`IDorganization`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `tension`
  ADD COLUMN `follow_up` mediumtext DEFAULT NULL AFTER `outcome`,
  ADD COLUMN `handled_at` datetime DEFAULT NULL AFTER `follow_up`;

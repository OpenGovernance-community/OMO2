-- @migration
CREATE TABLE IF NOT EXISTS `video_translation` (
    `id` int NOT NULL AUTO_INCREMENT,
    `IDuser` int NOT NULL,
    `IDorganization` int DEFAULT NULL,
    `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `languages` varchar(38) CHARACTER SET ascii NOT NULL,
    `last_sequence` int unsigned NOT NULL DEFAULT 0,
    `active_until` datetime NOT NULL,
    `expires_at` datetime NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `video_translation_token` (`token_hash`),
    KEY `video_translation_expiry` (`expires_at`),
    CONSTRAINT `video_translation_user_fk` FOREIGN KEY (`IDuser`) REFERENCES `user` (`id`) ON DELETE CASCADE,
    CONSTRAINT `video_translation_org_fk` FOREIGN KEY (`IDorganization`) REFERENCES `organization` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `video_translation_chunk` (
    `id` int NOT NULL AUTO_INCREMENT,
    `IDvideo_translation` int NOT NULL,
    `sequence` int unsigned NOT NULL,
    `translations` text NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `video_translation_chunk_sequence` (`IDvideo_translation`, `sequence`),
    CONSTRAINT `video_translation_chunk_fk` FOREIGN KEY (`IDvideo_translation`) REFERENCES `video_translation` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

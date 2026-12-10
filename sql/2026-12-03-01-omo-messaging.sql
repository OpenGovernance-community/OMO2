-- @migration

CREATE TABLE IF NOT EXISTS `chat_topic` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `IDorganization` int(11) NOT NULL,
    `IDholon` int(11) NOT NULL,
    `IDuser_created` int(11) DEFAULT NULL,
    `title` varchar(120) NOT NULL,
    `active` tinyint(1) NOT NULL DEFAULT 1,
    `client_key` char(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_chat_topic_request` (`IDholon`, `IDuser_created`, `client_key`),
    KEY `idx_chat_topic_channels` (`IDorganization`, `IDholon`, `active`),
    CONSTRAINT `fk_chat_topic_organization` FOREIGN KEY (`IDorganization`) REFERENCES `organization` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_chat_topic_holon` FOREIGN KEY (`IDholon`) REFERENCES `holon` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_chat_topic_creator` FOREIGN KEY (`IDuser_created`) REFERENCES `user` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `chat_thread`
    ADD COLUMN IF NOT EXISTS `IDchat_topic` int(11) DEFAULT NULL,
    ADD UNIQUE KEY IF NOT EXISTS `uniq_chat_thread_topic` (`IDchat_topic`),
    ADD CONSTRAINT `fk_chat_thread_topic` FOREIGN KEY IF NOT EXISTS (`IDchat_topic`)
        REFERENCES `chat_topic` (`id`) ON DELETE CASCADE;

ALTER TABLE `chat_message`
    ADD COLUMN IF NOT EXISTS `client_key` char(32) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    ADD UNIQUE KEY IF NOT EXISTS `uniq_chat_message_request` (`IDchat_thread`, `IDuser`, `client_key`);

CREATE TABLE IF NOT EXISTS `chat_topic_read` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `IDchat_topic` int(11) NOT NULL,
    `IDuser` int(11) NOT NULL,
    `IDchat_message` int(11) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_chat_topic_read_user` (`IDchat_topic`, `IDuser`),
    CONSTRAINT `fk_chat_topic_read_topic` FOREIGN KEY (`IDchat_topic`) REFERENCES `chat_topic` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_chat_topic_read_user` FOREIGN KEY (`IDuser`) REFERENCES `user` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_chat_topic_read_message` FOREIGN KEY (`IDchat_message`) REFERENCES `chat_message` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `messaging_mobile_session` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `IDuser` int(11) NOT NULL,
    `security_version` int(11) NOT NULL,
    `code_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    `code_challenge` char(43) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    `token_hash` char(64) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    `expires_at` datetime NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_messaging_mobile_code` (`code_hash`),
    UNIQUE KEY `uniq_messaging_mobile_token` (`token_hash`),
    KEY `idx_messaging_mobile_expiry` (`IDuser`, `expires_at`),
    CONSTRAINT `fk_messaging_mobile_user` FOREIGN KEY (`IDuser`) REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

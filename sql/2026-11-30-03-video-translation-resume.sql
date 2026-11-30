-- @migration
ALTER TABLE video_translation
    ADD COLUMN IF NOT EXISTS generation int unsigned NOT NULL DEFAULT 0;

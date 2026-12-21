-- @migration
ALTER TABLE video_translation
    ADD COLUMN IF NOT EXISTS continuous tinyint(1) NOT NULL DEFAULT 0;

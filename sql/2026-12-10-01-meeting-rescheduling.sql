-- @migration
ALTER TABLE meeting_booking
    ADD COLUMN IF NOT EXISTS manage_token char(64) DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS schedule_revision int unsigned NOT NULL DEFAULT 0,
    ADD COLUMN IF NOT EXISTS pending_start_at datetime DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS pending_end_at datetime DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS reschedule_delivery text DEFAULT NULL,
    ADD KEY IF NOT EXISTS meeting_guest_upcoming (IDuser_guest, status, start_at),
    ADD KEY IF NOT EXISTS meeting_email_upcoming (guest_email, status, start_at);

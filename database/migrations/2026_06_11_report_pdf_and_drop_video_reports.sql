-- Talentia: store PDF path on scout reports; remove unused video moderation reports
-- Run: mysql -u root -p talentia < database/migrations/2026_06_11_report_pdf_and_drop_video_reports.sql

ALTER TABLE scout_reports
  ADD COLUMN pdf_path VARCHAR(255) NULL AFTER payload;

-- Video moderation reports are no longer used in the product.
DROP TABLE IF EXISTS reports;

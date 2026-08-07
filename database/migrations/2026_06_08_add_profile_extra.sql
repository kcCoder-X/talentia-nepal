-- Run this on an existing Talentia DB to add the new signup fields container.
ALTER TABLE profiles ADD COLUMN extra JSON NULL AFTER achievements;

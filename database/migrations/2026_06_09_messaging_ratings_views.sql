-- Talentia — adds unique video views, user ratings, message read tracking
USE talentia;

-- Unique views: one row per (user, video). Anonymous views aren't counted here.
CREATE TABLE IF NOT EXISTS video_views (
  user_id    INT UNSIGNED NOT NULL,
  video_id   INT UNSIGNED NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, video_id),
  CONSTRAINT fk_vv_user  FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
  CONSTRAINT fk_vv_video FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Ratings: any logged-in user can rate any other user 1..5 (one rating per pair, upsert)
CREATE TABLE IF NOT EXISTS ratings (
  rater_id   INT UNSIGNED NOT NULL,
  ratee_id   INT UNSIGNED NOT NULL,
  stars      TINYINT UNSIGNED NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (rater_id, ratee_id),
  CONSTRAINT fk_rate_rater FOREIGN KEY (rater_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_rate_ratee FOREIGN KEY (ratee_id) REFERENCES users(id) ON DELETE CASCADE,
  CHECK (rater_id <> ratee_id),
  CHECK (stars BETWEEN 1 AND 5),
  INDEX idx_ratings_ratee (ratee_id)
) ENGINE=InnoDB;

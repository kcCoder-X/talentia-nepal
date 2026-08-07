-- Talentia — Sports Talent Scouting Platform
-- MySQL 8 / MariaDB 10.4+  •  utf8mb4  •  InnoDB

CREATE DATABASE IF NOT EXISTS talentia
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;
USE talentia;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS sessions;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS follows;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS likes;
DROP TABLE IF EXISTS videos;
DROP TABLE IF EXISTS profiles;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS sports;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------- Sports ----------
CREATE TABLE sports (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(60)  NOT NULL,
  slug       VARCHAR(60)  NOT NULL UNIQUE,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO sports (name, slug) VALUES
  ('Football',  'football'),
  ('Cricket',   'cricket'),
  ('Volleyball','volleyball'),
  ('Basketball','basketball'),
  ('Tennis',    'tennis'),
  ('Badminton', 'badminton'),
  ('Athletics', 'athletics');

-- ---------- Users ----------
CREATE TABLE users (
  id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name              VARCHAR(120) NOT NULL,
  email             VARCHAR(190) NOT NULL UNIQUE,
  password_hash     VARCHAR(255) NOT NULL,
  role              ENUM('athlete','scout','admin') NOT NULL DEFAULT 'athlete',
  email_verified_at TIMESTAMP    NULL,
  is_banned         TINYINT(1)   NOT NULL DEFAULT 0,
  created_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_users_role (role)
) ENGINE=InnoDB;

-- ---------- Profiles ----------
CREATE TABLE profiles (
  user_id      INT UNSIGNED PRIMARY KEY,
  bio          TEXT         NULL,
  location     VARCHAR(120) NULL,
  dob          DATE         NULL,
  sport_id     INT UNSIGNED NULL,
  avatar_path  VARCHAR(255) NULL,
  cover_path   VARCHAR(255) NULL,
  phone        VARCHAR(40)  NULL,
  achievements TEXT         NULL,
  extra        JSON         NULL,
  updated_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_profiles_user  FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
  CONSTRAINT fk_profiles_sport FOREIGN KEY (sport_id) REFERENCES sports(id) ON DELETE SET NULL,
  INDEX idx_profiles_location (location),
  INDEX idx_profiles_sport (sport_id)
) ENGINE=InnoDB;

-- ---------- Videos ----------
CREATE TABLE videos (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id          INT UNSIGNED NOT NULL,
  title            VARCHAR(180) NOT NULL,
  description      TEXT         NULL,
  file_path        VARCHAR(255) NOT NULL,
  thumb_path       VARCHAR(255) NULL,
  size_bytes       BIGINT UNSIGNED NOT NULL DEFAULT 0,
  duration_seconds INT UNSIGNED NULL,
  views            INT UNSIGNED NOT NULL DEFAULT 0,
  created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_videos_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_videos_user (user_id),
  INDEX idx_videos_created (created_at),
  FULLTEXT KEY ft_videos_title_desc (title, description)
) ENGINE=InnoDB;

-- ---------- Likes ----------
CREATE TABLE likes (
  user_id    INT UNSIGNED NOT NULL,
  video_id   INT UNSIGNED NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, video_id),
  CONSTRAINT fk_likes_user  FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
  CONSTRAINT fk_likes_video FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE,
  INDEX idx_likes_video_created (video_id, created_at)
) ENGINE=InnoDB;

-- ---------- Comments ----------
CREATE TABLE comments (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  video_id   INT UNSIGNED NOT NULL,
  user_id    INT UNSIGNED NOT NULL,
  body       VARCHAR(1000) NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_comments_video FOREIGN KEY (video_id) REFERENCES videos(id) ON DELETE CASCADE,
  CONSTRAINT fk_comments_user  FOREIGN KEY (user_id)  REFERENCES users(id)  ON DELETE CASCADE,
  INDEX idx_comments_video (video_id, created_at)
) ENGINE=InnoDB;

-- ---------- Follows ----------
CREATE TABLE follows (
  follower_id INT UNSIGNED NOT NULL,
  followee_id INT UNSIGNED NOT NULL,
  created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (follower_id, followee_id),
  CONSTRAINT fk_follows_follower FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_follows_followee FOREIGN KEY (followee_id) REFERENCES users(id) ON DELETE CASCADE,
  CHECK (follower_id <> followee_id)
) ENGINE=InnoDB;

-- ---------- Messages (scout → athlete contact) ----------
CREATE TABLE messages (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  from_user  INT UNSIGNED NOT NULL,
  to_user    INT UNSIGNED NOT NULL,
  body       VARCHAR(2000) NOT NULL,
  read_at    TIMESTAMP    NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_msg_from FOREIGN KEY (from_user) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_msg_to   FOREIGN KEY (to_user)   REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_msg_to (to_user, created_at)
) ENGINE=InnoDB;

-- ---------- Remember-me sessions ----------
CREATE TABLE sessions (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNSIGNED NOT NULL,
  selector   CHAR(24)     NOT NULL UNIQUE,
  token_hash CHAR(64)     NOT NULL,
  expires_at DATETIME     NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_sessions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ---------- Seed default admin ----------
-- Email:    admin@talentia.local
-- Password: Admin@123   (CHANGE IMMEDIATELY after first login)
INSERT INTO users (name, email, password_hash, role, email_verified_at)
VALUES (
  'Talentia Admin',
  'admin@talentia.local',
  '$2y$12$USSpl7ng2aCk.OC1ZmhTVeaTgJPlXR1ZPEK1.8wzNgau7GSxts1oy',
  'admin',
  CURRENT_TIMESTAMP
);
INSERT INTO profiles (user_id, bio, location) VALUES (LAST_INSERT_ID(), 'Platform administrator.', 'Kathmandu, Nepal');

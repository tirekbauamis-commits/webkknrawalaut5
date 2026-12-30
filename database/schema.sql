CREATE DATABASE IF NOT EXISTS kkn_plp_unila_2027
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kkn_plp_unila_2027;

CREATE TABLE IF NOT EXISTS members (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  role VARCHAR(180) NOT NULL DEFAULT 'Belum ditentukan',
  photo VARCHAR(255) NOT NULL DEFAULT '',
  photo_position VARCHAR(32) NOT NULL DEFAULT '50% 42%',
  photo_zoom DECIMAL(3,2) NOT NULL DEFAULT 1.00,
  instagram VARCHAR(100) NOT NULL DEFAULT '',
  favorite_song VARCHAR(180) NOT NULL DEFAULT '',
  favorite_playlist_url VARCHAR(255) NOT NULL DEFAULT '',
  birth_info VARCHAR(180) NOT NULL DEFAULT '',
  bio TEXT NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO members (id, name, role, bio) VALUES
 (1,'Febi Pangestu','Ketua Kelompok',''),
 (2,'Septa Eka Darmawan','Wakil Ketua',''),
 (3,'Viona Az-Zahwa Susilo','Bendahara',''),
 (4,'Amelya Sayekti','Bendahara',''),
 (5,'Umi Latifah','Humas',''),
 (6,'Jechika Dwi Aryanti','Humas',''),
 (7,'Salsabila Aulia Shafi','Publikasi dan Dokumentasi (PUBDOK)',''),
 (8,'Mentari Tiara Putri','Publikasi dan Dokumentasi (PUBDOK)',''),
 (9,'Aulia Kharisma','Publikasi dan Dokumentasi (PUBDOK)',''),
 (10,'Frizca Azzahra Fasyah','Sekretaris',''),
 (11,'Sella Selviana','Sekretaris','')
ON DUPLICATE KEY UPDATE name=VALUES(name), role=VALUES(role);

CREATE TABLE IF NOT EXISTS weekly_activities (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  week_number SMALLINT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  description TEXT NOT NULL,
  activity_date DATE NULL,
  photo_path VARCHAR(255) NOT NULL DEFAULT '',
  video_url VARCHAR(500) NOT NULL DEFAULT '',
  notes TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS articles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  cover VARCHAR(255) NOT NULL DEFAULT '',
  author VARCHAR(120) NOT NULL DEFAULT '',
  published_at DATE NULL,
  summary TEXT NOT NULL,
  body LONGTEXT NOT NULL,
  category VARCHAR(100) NOT NULL DEFAULT ''
);
CREATE TABLE IF NOT EXISTS documentation (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  media_path VARCHAR(255) NOT NULL,
  media_type ENUM('image','video') NOT NULL DEFAULT 'image',
  category VARCHAR(100) NOT NULL DEFAULT '',
  taken_at DATE NULL
);
CREATE TABLE IF NOT EXISTS hki_archives (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(220) NOT NULL,
  description TEXT NOT NULL,
  creator VARCHAR(180) NOT NULL DEFAULT '',
  issued_at DATE NULL,
  certificate_number VARCHAR(120) NOT NULL DEFAULT '',
  cover VARCHAR(255) NOT NULL DEFAULT '',
  document_url VARCHAR(255) NOT NULL DEFAULT ''
);

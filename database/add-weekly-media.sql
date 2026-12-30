USE kkn_plp_unila_2027;
ALTER TABLE weekly_activities
  ADD COLUMN photo_path VARCHAR(255) NOT NULL DEFAULT '' AFTER activity_date,
  ADD COLUMN video_url VARCHAR(500) NOT NULL DEFAULT '' AFTER photo_path;

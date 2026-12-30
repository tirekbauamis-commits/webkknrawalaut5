USE kkn_plp_unila_2027;
ALTER TABLE members
  ADD COLUMN photo_zoom DECIMAL(3,2) NOT NULL DEFAULT 1.00 AFTER photo_position;

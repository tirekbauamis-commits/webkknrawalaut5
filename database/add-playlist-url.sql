USE kkn_plp_unila_2027;
ALTER TABLE members
  ADD COLUMN favorite_playlist_url VARCHAR(255) NOT NULL DEFAULT '' AFTER favorite_song;

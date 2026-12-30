USE kkn_plp_unila_2027;
UPDATE members SET role = CASE id
  WHEN 3 THEN 'Bendahara'
  WHEN 5 THEN 'Humas'
  WHEN 7 THEN 'Publikasi dan Dokumentasi (PUBDOK)'
  WHEN 8 THEN 'Publikasi dan Dokumentasi (PUBDOK)'
  WHEN 10 THEN 'Sekretaris'
  ELSE role
END
WHERE id IN (3, 5, 7, 8, 10);

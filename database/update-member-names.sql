UPDATE members SET name = CASE id
  WHEN 1 THEN 'Febi Pangestu'
  WHEN 2 THEN 'Septa Eka Darmawan'
  WHEN 3 THEN 'Viona Az-Zahwa Susilo'
  WHEN 4 THEN 'Amelya Sayekti'
  WHEN 5 THEN 'Umi Latifah'
  WHEN 6 THEN 'Jechika Dwi Aryanti'
  WHEN 7 THEN 'Salsabila Aulia Shafi'
  WHEN 8 THEN 'Mentari Tiara Putri'
  WHEN 9 THEN 'Aulia Kharisma'
  WHEN 10 THEN 'Frizca Azzahra Fasyah'
  WHEN 11 THEN 'Sella Selviana'
END
WHERE id BETWEEN 1 AND 11;

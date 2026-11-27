-- =====================================================================
-- Desa Konoha - seed user admin (password sengaja lemah untuk lab IR)
-- Import: mysql -u root konoha_db < database/seed_admin_users.sql
--
-- Idempoten tanpa mengubah skema: tiap baris memakai INSERT ... SELECT
-- dengan syarat username belum ada, jadi aman dijalankan berulang.
-- Password disimpan MD5 karena mengikuti logika login admin/index.php
-- yang sudah ada (tidak saya ubah).
--
-- Daftar akun (username / password):
--   joko / qwerty123          naruto / admin1234        budi / password
--   sakura / sakura123        sasuke / 12345678         hinata / hinata123
--   kakashi / kakashi123      shikamaru / shika123      ino / ino12345
--   choji / choji123          rocklee / rocklee123      tenten / tenten123
--   gaara / gaara123          itachi / itachi123        jiraiya / jiraiya123
--   tsunade / tsunade123      konohamaru / konoha123    andi / andi1234
--   sinta / sinta123          rizky / rizky123          dewi / dewi1234
--   admin2 / admin123         operator / operator123
-- =====================================================================

USE konoha_db;

INSERT INTO admin (username, password)
SELECT seed.u, seed.p FROM (
    SELECT 'joko' AS u, '3fc0a7acf087f549ac2b266baf94b8b1' AS p
    UNION ALL SELECT 'naruto', 'c93ccd78b2076528346216b3b2f701e6'
    UNION ALL SELECT 'budi', '5f4dcc3b5aa765d61d8327deb882cf99'
    UNION ALL SELECT 'sakura', 'd1df49745f75a81137379b4bfe468258'
    UNION ALL SELECT 'sasuke', '25d55ad283aa400af464c76d713c07ad'
    UNION ALL SELECT 'hinata', '956e0cd79051bf37dafffaed259946b6'
    UNION ALL SELECT 'kakashi', '3cb19a3b0a0dc95986ea8460ec006662'
    UNION ALL SELECT 'shikamaru', '6788cf13ac6c48dfc6c47b55e90fff9a'
    UNION ALL SELECT 'ino', 'd0de676e41c2c73096bcf5c3c7b497b6'
    UNION ALL SELECT 'choji', '4d2c4125e7415958288bae29f5cef431'
    UNION ALL SELECT 'rocklee', 'def1599f05478d90ede7c01638d61ac8'
    UNION ALL SELECT 'tenten', 'b3bed79e7d80ad5ec497d7b7eead6819'
    UNION ALL SELECT 'gaara', '05e68101b416e55847ac808a67f4a54d'
    UNION ALL SELECT 'itachi', 'ed52bad12534085693087a150b13a004'
    UNION ALL SELECT 'jiraiya', '46b32578460a3f4c1efa3bd290241ff4'
    UNION ALL SELECT 'tsunade', '955a6aa1e199d8566f66024710464fab'
    UNION ALL SELECT 'konohamaru', 'f248dea3c8a40198862b81ed6ef2d473'
    UNION ALL SELECT 'andi', '1d69ded7713f92f0f41ddfc0cdbcdb80'
    UNION ALL SELECT 'sinta', 'ad388556cdd6816279c1cc334c925a09'
    UNION ALL SELECT 'rizky', '3f8afa119a51363baea7cfc88bc22783'
    UNION ALL SELECT 'dewi', 'f4ed75134075f2a782676c2b8bf842a9'
    UNION ALL SELECT 'admin2', '0192023a7bbd73250516f069df18b500'
    UNION ALL SELECT 'operator', '2407bd807d6ca01d1bcd766c730cec9a'
) AS seed
WHERE NOT EXISTS (
    SELECT 1 FROM admin a WHERE a.username = seed.u
);

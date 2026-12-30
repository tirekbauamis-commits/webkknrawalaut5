# KKN-PLP Rawa Laut 5 — FKIP Universitas Lampung

Website jurnal kelompok memakai React/Vite untuk tampilan, PHP untuk API admin, dan MySQL/MariaDB untuk penyimpanan bersama. Panduan file GitHub dan hosting ada di [DEPLOYMENT.md](DEPLOYMENT.md).

## Menjalankan tampilan lokal

```powershell
npm.cmd install
npm.cmd run build
```

Lalu buka `dist/index.html` dengan Live Server. Ini hanya pratinjau tampilan; Live Server tidak menjalankan PHP atau menyediakan penyimpanan bersama.

## Menjalankan admin lokal dengan Laragon

1. Salin proyek ke folder `C:\laragon\www\web-kkn`.
2. Jalankan Apache dan MySQL dari Laragon.
3. Impor `database/schema.sql` melalui phpMyAdmin.
4. Buat `api/admin-config.local.php` dari contoh di `api/admin-config.example.php` dan atur password admin.
5. Build dengan `npm.cmd run build`, lalu buka `http://web-kkn.test`.

Untuk mengubah koneksi MySQL, atur environment `KKN_DB_HOST`, `KKN_DB_USER`, `KKN_DB_PASS`, dan `KKN_DB_NAME`.

## Agar perubahan admin berlaku di semua perangkat

Deploy ke hosting yang memiliki PHP 8.2+, MySQL/MariaDB, dan penyimpanan file persisten. Semua perangkat harus membuka domain hosting yang sama. Biodata dan jurnal disimpan di database; foto unggahan disimpan di `uploads/`. GitHub Pages dan Live Server hanya dapat menyajikan pratinjau statis.

Folder `dist/`, `node_modules/`, log, password, dan foto unggahan lokal tidak perlu masuk GitHub. Foto bawaan yang ingin tampil di situs ada di `public/images/` dan perlu ikut di-commit.

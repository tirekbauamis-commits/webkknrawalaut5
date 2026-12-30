# KKN-PLP Rawa Laut 5 — FKIP Universitas Lampung

Frontend React/Vite, API PHP, MySQL/MariaDB. Produksi menggunakan satu domain hosting PHP/MySQL agar biodata, jurnal, dan foto yang disimpan admin tampil untuk semua pengunjung dan perangkat. Panduan Zenhosta ada di [DEPLOYMENT.md](DEPLOYMENT.md).

## Build

```powershell
npm.cmd ci
npm.cmd run build
```

Upload `index.php`, `admin.php`, `.htaccess`, `api/`, `dist/`, dan `uploads/` ke folder website Zenhosta. Buat database lewat cPanel, impor `database/schema.sql`, lalu buat `api/config.local.php` dan `api/admin-config.local.php` langsung di server dari file contoh.

Jangan masukkan konfigurasi password/database, `node_modules/`, `dist/`, log, atau foto unggahan lokal ke GitHub. Foto bawaan ada di `public/images/`; foto yang dipilih admin disimpan permanen di folder `uploads/` hosting.

# KKN-PLP Rawa Laut 5 — FKIP Universitas Lampung 2027

Frontend React/Vite dan API PHP yang memakai MySQL/MariaDB Laragon.

Panduan menyiapkan repository GitHub dan mengunggah situs ke hosting PHP/MySQL ada di [DEPLOYMENT.md](DEPLOYMENT.md). GitHub Pages tidak menjalankan API PHP atau database MySQL.

## Menyiapkan Laragon

1. Salin folder proyek ini ke `C:\laragon\www\web-kkn` (atau folder `www` milik instalasi Laragon Anda).
2. Buka Laragon, klik **Start All** untuk menyalakan Apache dan MySQL.
3. Klik **Database** atau buka `http://localhost/phpmyadmin`.
4. Di phpMyAdmin, pilih **Import**, pilih `database/schema.sql` dari folder proyek, lalu klik **Import/Go**. Ini membuat database `kkn_plp_unila_2027`, tabel-tabel konten, dan 11 nama anggota.
5. Buka terminal di `C:\laragon\www\web-kkn`, jalankan `npm install`, lalu `npm run build`.
6. Buka `http://web-kkn.test` di browser. Bila alamat itu belum tersedia, klik **Reload** di Laragon agar virtual host dibuat.

Laragon biasanya menggunakan pengguna database `root` tanpa kata sandi. Jika konfigurasi MySQL Anda berbeda, atur environment `KKN_DB_HOST`, `KKN_DB_USER`, `KKN_DB_PASS`, dan `KKN_DB_NAME` untuk Apache/PHP.

## Pengembangan

Untuk membuka situs dengan Live Server:

1. Dari terminal PowerShell pada folder proyek, jalankan `npm.cmd run build`.
2. Buka folder `dist`, lalu klik kanan `index.html` dan pilih **Open with Live Server**.
3. Jika browser masih menampilkan halaman putih, hentikan Live Server, jalankan lagi build lokal di atas, lalu buka kembali `dist/index.html`. Jangan buka `index.html` di folder utama dengan Live Server karena React perlu dibuild terlebih dahulu.

Folder `dist` lokal memang tidak masuk GitHub. GitHub Actions membuatnya saat menerbitkan situs. Foto bawaan disimpan di `public/images` dan ikut disalin saat build. Tombol **Kelola jurnal** pada situs statis menyimpan perubahan di browser admin itu saja; upload foto lewat fitur tersebut tidak otomatis masuk ke situs publik atau perangkat pengunjung lain.

Di hosting, siapkan PHP dan MySQL, impor `database/schema.sql`, lalu konfigurasi kata sandi admin di `api/admin-config.local.php` atau environment `KKN_ADMIN_PASSWORD`. Situs menggunakan API dan menyimpan perubahan ke database serta folder `uploads/`.
## Mengelola data

- Ubah konten melalui phpMyAdmin pada database `kkn_plp_unila_2027`.
- Profil anggota ada di tabel `members`; kolom `role`, `instagram`, `favorite_playlist_url`, `birth_info`, dan `bio` bisa diisi ketika datanya tersedia.
- Biodata anggota, tautan Instagram dan playlist, posisi foto, serta foto dapat diedit setelah login di `/admin.html`. Semua perubahan profil disimpan ke database dan foto disimpan di folder `uploads/`. Endpoint perubahan profil menolak permintaan tanpa sesi admin dan token CSRF.
- Tabel `weekly_activities`, `articles`, `documentation`, dan `hki_archives` sudah disediakan untuk konten berikutnya.
- Nama anggota awal dan urutan tampilan berasal dari `database/schema.sql`.
- Bila database sebelumnya sudah diimpor, jalankan `database/update-member-roles.sql` dan `database/update-member-names.sql` melalui tab SQL phpMyAdmin agar jabatan dan nama terbaru ikut diperbarui.
- Jika tabel anggota sudah dibuat sebelum kontrol zoom ditambahkan, jalankan `database/add-photo-zoom.sql` sekali melalui tab SQL phpMyAdmin.
- Untuk kolom playlist Spotify di database yang sudah ada, jalankan `database/add-playlist-url.sql` sekali melalui tab SQL phpMyAdmin.
- Jika tabel jurnal mingguan sudah ada, jalankan `database/add-weekly-media.sql` sekali untuk menambahkan kolom foto dan video.
- Live Server menggunakan penyimpanan lokal browser. Hosting menggunakan PHP, MySQL, dan folder `uploads/` untuk penyimpanan permanen.

## Mengelola jurnal mingguan

1. Salin `api/admin-config.example.php` menjadi `api/admin-config.local.php`.
2. Edit file lokal itu dan ganti nilai return dengan kata sandi admin yang unik. File lokal ini diabaikan Git.
3. Nyalakan Laragon, lalu build ulang dengan `npm.cmd run build`.
4. Buka `http://web-kkn.test/admin.html` dan masuk menggunakan kata sandi tadi.
5. Tambahkan atau edit biodata, tautan Instagram dan playlist Spotify, posisi serta foto 11 anggota, juga nomor minggu, tanggal, deskripsi, catatan, video, dan foto kegiatan. Pengunjung yang tidak login hanya dapat melihat konten.

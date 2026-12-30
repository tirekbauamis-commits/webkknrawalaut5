# Deploy ke Zenhosta

## Alur produksi

Situs produksi, API PHP, database MySQL, dan folder foto harus berada di akun hosting/domain Zenhosta yang sama. Seluruh HP dan browser membuka domain produksi yang sama; semua membaca database MySQL yang sama. GitHub menyimpan kode sumber, bukan database live.

Zenhosta menyediakan cPanel, MySQL Databases/phpMyAdmin, hosting PHP, dan `.htaccess`. Lihat panduan resmi [hosting cPanel](https://www.zenhosta.com/hosting-cpanel/) dan [upload website](https://www.zenhosta.com/cara-upload-website-ke-hosting/). Pastikan versi PHP aktif minimal 8.2 serta ekstensi `mysqli` dan `fileinfo` tersedia.

## Build untuk hosting

Di PowerShell, dari folder proyek:

```powershell
npm.cmd ci
npm.cmd run build
```

Jalankan build dari komputer lokal atau shell yang **tidak** menetapkan `GITHUB_ACTIONS=true`; build harus memakai base `/` untuk domain Zenhosta. Folder `dist/` akan dibuat di proyek. Upload `index.php`, `admin.php`, `.htaccess`, folder `api/`, folder hasil build `dist/`, dan folder `uploads/` ke `public_html`.

File `.htaccess` diawali titik. Jika mengunggah satu-satu lewat cPanel, aktifkan **Settings → Show Hidden Files (dotfiles)**. Mengunggah ZIP paket hosting juga bisa mempertahankan nama `.htaccess`.

## Database dan konfigurasi rahasia

1. Di cPanel, buat database MySQL serta user khusus, lalu berikan user itu akses penuh ke database.
2. Di phpMyAdmin, pilih database baru tersebut dan impor `database/schema.sql` dari proyek lokal.
3. Di cPanel File Manager, salin `api/config.example.php` menjadi `api/config.local.php`. Isi host (biasanya `localhost`), nama database, user, dan password sesuai cPanel.
4. Salin `api/admin-config.example.php` menjadi `api/admin-config.local.php` dan ubah password admin menjadi password kuat yang baru.
5. Jangan unggah `api/config.local.php` atau `api/admin-config.local.php` ke GitHub. `.gitignore` sudah mengecualikan keduanya.
6. Pastikan `uploads/` dapat ditulis oleh PHP. Jangan hapus folder ini saat memperbarui file situs.

## Menguji sinkronisasi

Buka domain HTTPS Zenhosta, login lewat **Kelola jurnal**, lalu ubah satu biodata atau kegiatan dan tekan simpan. Buka domain yang sama di HP atau browser lain; perubahan harus terbaca dari database. Admin di browser kedua perlu login sendiri. Foto baru tersimpan di `uploads/` dan path-nya disimpan di database.

Alamat GitHub Pages lama, jika masih aktif, hanya pratinjau statis: PHP tidak berjalan di sana, sehingga data MySQL Zenhosta tidak terhubung. Bagikan domain Zenhosta sebagai satu-satunya alamat produksi setelah DNS dan SSL aktif.

## GitHub

Commit `.github/`, `api/` tanpa file konfigurasi lokal, `database/`, `public/`, `src/`, `uploads/.gitkeep`, `.htaccess`, entry PHP/HTML, `package.json`, `package-lock.json`, `vite.config.js`, `.gitignore`, dan dokumentasi. Jangan commit `node_modules/`, `dist/`, log, password, atau foto unggahan lokal.

Saat memperbarui situs, build lagi lalu unggah file aplikasi yang berubah. Jangan menimpa database atau menghapus file di `uploads/`. Simpan backup database dan foto secara berkala.

## Lokal

Untuk menguji API di Laragon, nyalakan Apache dan MySQL, impor `database/schema.sql`, lalu buat `api/config.local.php` dan `api/admin-config.local.php` seperti di atas. Buka alamat Laragon, misalnya `http://web-kkn.test`; Live Server hanya untuk pratinjau frontend, bukan untuk menguji PHP atau penyimpanan bersama.

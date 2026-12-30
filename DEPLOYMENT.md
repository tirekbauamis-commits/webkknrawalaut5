# Hosting KKN-PLP Rawa Laut 5

## Hosting live dengan admin lintas perangkat

Gunakan hosting web yang menjalankan PHP 8.2+ dan MySQL/MariaDB. GitHub menyimpan kode sumber; hosting PHP menyajikan situs dan API, sementara MySQL menyimpan biodata/jurnal dan folder `uploads/` menyimpan foto. GitHub Pages atau Live Server saja tidak dapat menyediakan perubahan admin bersama.

### Yang diunggah ke GitHub

Commit kode sumber proyek, termasuk:

- `.github/`
- `api/` (tanpa `api/admin-config.local.php`)
- `database/`
- `public/` (termasuk seluruh foto di `public/images/`)
- `src/`
- `uploads/.gitkeep`
- `.htaccess`, `admin.php`, `index.php`, `index.html`
- `package.json`, `package-lock.json`, `vite.config.js`
- `README.md`, `DEPLOYMENT.md`

Jangan commit `.env`, `api/admin-config.local.php`, password database/admin, `node_modules/`, log, atau foto yang baru diunggah lewat situs. `.gitignore` sudah mengabaikan rahasia, `dist/`, dan isi lokal `uploads/`.

### Yang diunggah ke hosting PHP

Build aplikasi dengan `npm ci` lalu `npm run build`. Ke document root hosting, unggah:

- `index.php`, `admin.php`, `.htaccess`
- seluruh folder `dist/` hasil build
- seluruh folder `api/`, kecuali file contoh dapat tetap disertakan; buat `api/admin-config.local.php` langsung di server
- folder `uploads/` yang dapat ditulis oleh PHP

Impor `database/schema.sql` sekali lewat phpMyAdmin. Atur kredensial `KKN_DB_HOST`, `KKN_DB_USER`, `KKN_DB_PASS`, dan `KKN_DB_NAME` di hosting. Buat `api/admin-config.local.php` di server dari `api/admin-config.example.php`, lalu ganti nilainya dengan password admin yang kuat. Jangan menimpa atau menghapus database dan `uploads/` saat memperbarui kode.

File `.htaccess` mengarahkan permintaan `/assets/` dan `/images/` ke file build di `dist/`. Hosting Apache harus mengizinkan aturan `.htaccess` (`AllowOverride All`). Situs dan `/api/` perlu berada pada domain/origin yang sama agar sesi login PHP dan token keamanan bekerja.

Setelah deploy, buka domain hosting dari HP atau komputer, masuk lewat **Kelola jurnal**, lalu simpan perubahan. Semua perangkat yang membuka domain yang sama akan membaca data dari database yang sama. Foto anggota dan kegiatan disimpan di `uploads/`; pilih hosting yang menjaga file itu tetap ada dan menyediakan penyimpanan persisten.

## Pratinjau lokal

- Tampilan saja: jalankan `npm.cmd run build`, kemudian buka `dist/index.html` melalui Live Server. Login dan penyimpanan bersama tidak tersedia pada Live Server.
- Uji API/admin lokal: jalankan Laragon (Apache dan MySQL), impor schema, pastikan proyek berada di `C:\laragon\www\web-kkn`, lalu buka `http://web-kkn.test`. Jangan gunakan URL Live Server untuk menguji PHP.

## GitHub Pages

Workflow `.github/workflows/pages.yml` dapat menerbitkan pratinjau statis. Pada alamat `*.github.io`, pengunjung dapat melihat situs, tetapi admin tidak aktif karena Pages tidak menjalankan PHP/MySQL. Untuk admin lintas perangkat, gunakan domain hosting PHP/MySQL seperti dijelaskan di atas.

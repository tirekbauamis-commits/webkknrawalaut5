# KKN-PLP Rawa Laut 5 — FKIP Universitas Lampung

Website jurnal publik kelompok, diterbitkan gratis memakai GitHub Pages. Tidak ada menu login/admin. Siapa pun dapat membuka alamat berikut:

<https://tirekbauamis-commits.github.io/webkknrawalaut5/>

Kalau pemilik ingin perubahan, saya perbarui konten proyek lalu mengirim commit ke branch `main`. GitHub Actions membangun dan menerbitkan versi terbaru agar semua pengunjung melihat perubahan yang sama.

## Menjalankan lokal

1. Jalankan `npm.cmd ci`.
2. Jalankan `npm.cmd run dev`.

Daftar anggota dan jurnal awal berada di `src/main.jsx`. Foto yang akan ditampilkan pada kartu perlu disimpan di `public/images/members/` dan dirujuk dari data anggota. Jangan menyimpan data rahasia ke repository publik.

# KKN-PLP Rawa Laut 5 — FKIP Universitas Lampung

Website publik kelompok yang dipublikasikan gratis dengan GitHub Pages. Semua pengunjung memakai halaman yang sama. Tidak ada menu login atau admin di situs.

## Alamat website

<https://tirekbauamis-commits.github.io/webkknrawalaut5/>

Konten yang saya ubah atas permintaan pemilik akan dikirim ke branch `main` dan dipublikasikan otomatis oleh GitHub Actions. Foto kartu, TTL, playlist, dan jurnal yang sudah ada di Supabase tetap dibaca oleh website.

## Supabase untuk konten bersama

Buat project Supabase, lalu jalankan `supabase/setup.sql` sekali di SQL Editor. Simpan Project URL dan publishable/anon key sebagai repository secrets di GitHub: `VITE_SUPABASE_URL` dan `VITE_SUPABASE_ANON_KEY`. Jangan pernah memakai atau mengunggah `service_role` key. Situs hanya membaca data publik; tidak ada fitur edit di browser.

Jika pengaturan tersebut sudah ada, jangan reset tabel atau bucket karena itu tempat foto dan biodata lama tersimpan.

## Menjalankan lokal

1. Jalankan `npm.cmd ci`.
2. Salin `.env.example` menjadi `.env.local` dan isi URL serta publishable/anon key.
3. Jalankan `npm.cmd run dev`.

Jangan commit `.env.local` atau kredensial rahasia.

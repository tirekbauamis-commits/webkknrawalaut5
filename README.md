# KKN-PLP Rawa Laut 5 — FKIP Universitas Lampung

Website jurnal kelompok: GitHub Pages untuk situs, Supabase untuk admin lintas perangkat, database bersama, dan foto unggahan. Panduan setup ada di [DEPLOYMENT.md](DEPLOYMENT.md).

## GitHub Pages

Alamat gratis: <https://tirekbauamis-commits.github.io/webkknrawalaut5/>. Agar data admin aktif, buat project Supabase dan tambahkan repository secrets `VITE_SUPABASE_URL` serta `VITE_SUPABASE_ANON_KEY`; lihat panduan deploy.

## Menjalankan lokal

1. `npm.cmd install`
2. Salin `.env.example` ke `.env.local`, lalu isi URL dan publishable/anon key Supabase.
3. Jalankan `npm.cmd run dev`.

Jangan masukkan password, service-role key, atau `.env.local` ke GitHub. Kunci publishable/anon memang dipakai frontend, dan akses datanya dibatasi oleh Row Level Security serta daftar admin di Supabase.

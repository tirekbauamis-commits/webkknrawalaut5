# GitHub Pages publik

Website diterbitkan di <https://tirekbauamis-commits.github.io/webkknrawalaut5/>. Situs ini hanya berisi tampilan publik: tidak ada login admin dan tidak ada form edit. Jika pemilik ingin menambah atau mengubah konten, perubahan dilakukan pada proyek lalu dipush ke branch `main`; GitHub Actions membangun ulang situs agar semua orang melihat versi yang sama.

## Foto anggota, biodata, dan playlist

Website membaca tabel `members` dan `weekly_activities` serta file foto di bucket publik Supabase. Data lama tidak perlu dihapus atau dibuat ulang. Untuk project baru, jalankan `supabase/setup.sql` sekali di SQL Editor.

Di GitHub, buka **Settings → Secrets and variables → Actions** dan pastikan repository secrets berikut berisi nilai project Supabase: `VITE_SUPABASE_URL` dan `VITE_SUPABASE_ANON_KEY`. Gunakan publishable/anon key saja. Jangan gunakan service-role key.

Jika tabel/bucket Supabase lama berisi foto, TTL, atau playlist, situs akan menampilkannya setelah secrets terpasang dan Pages selesai dibuild. Kalau nilainya memang belum pernah tersimpan di Supabase, kirim foto dan data yang ingin ditampilkan; saya bisa memasukkannya ke konten proyek.

## Publikasi

Setiap commit ke `main` otomatis menjalankan workflow `.github/workflows/pages.yml`. URL publik dapat dibuka siapa saja tanpa akun. Tidak perlu unggah folder `dist/` manual.

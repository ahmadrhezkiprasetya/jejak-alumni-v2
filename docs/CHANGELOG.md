# Changelog Pengembangan Jejak Alumni (SMK Wikrama Bogor)

Ringkasan tahapan pengembangan aplikasi **Jejak Alumni**:

1. **Setup Dasar & Skema Database (9 Tabel)**
   Menyiapkan proyek Laravel 13, MySQL (`jejak_alumni`), konfigurasi `SCHOOL_NAME`, 9 tabel relasional (`users`, `jurusans`, `alumni_profiles`, `career_histories`, `events`, `event_registrations`, `testimonials`, `job_posts`, `verification_logs`), model Eloquent beserta relasinya, dan seeder awal (7 jurusan + 36 siswa kelas XI `PPLG XI-3` berdomain `@smkwikrama.sch.id`).

2. **Autentikasi, Middleware & Validasi**
   Implementasi register 2 langkah (`DB::transaction` ke `users` & `alumni_profiles` berstatus `pending`), login/logout manual, ubah password, middleware `CheckRole` & `EnsureAlumniVerified`, halaman `/menunggu-verifikasi` (status `pending` dan catatan penolakan), serta panel verifikasi admin + pencatatan audit ke `verification_logs`.

3. **Fitur Utama Alumni & Admin**
   - Edit profil & linimasa riwayat karier (`/profil`, `/profil/karier`), dengan reset otomatis ke `pending` bila data inti diubah.
   - Master Data Jurusan (`/admin/jurusan`) dengan proteksi penghapusan jika masih dipakai alumni, serta Direktori Alumni (`/direktori`) mode Polaroid/Daftar.
   - Event reuni dengan penguncian kuota (`lockForUpdate()`), tiket cetak QR Code (`/tiket/{registration}`), dan check-in QR admin (`/admin/checkin/{kode_tiket}`).
   - Testimoni dengan pratinjau langsung + moderasi admin, papan lowongan/beasiswa aktif, dashboard 4 grafik Chart.js, DataTables, serta export `.xlsx` dan `.pdf`.

4. **Pembaruan Antarmuka, Konsolidasi Struktur & Dokumentasi**
   Menerapkan tata letak navigasi sidebar bersih dengan komponen seragam (`Plus Jakarta Sans` & `DM Mono`), menggabungkan controller terkait serta form Blade `admin/{event,job,jurusan}/form.blade.php` dengan query scope Eloquent, command `php artisan uji:raw-sql`, serta dokumentasi pengguna (DOCX/PDF), 1 DFD, 1 ERD, dan konversi ORM ke SQL.

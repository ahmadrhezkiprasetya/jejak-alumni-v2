# Jejak Alumni (SMK Wikrama Bogor)

**Jejak Alumni** adalah aplikasi web berbasis Laravel dengan antarmuka bersih dan terstruktur bertema buku tahunan digital untuk mendata lulusan **SMK Wikrama Bogor**, memverifikasi keabsahan alumni oleh pihak sekolah, mendokumentasikan riwayat karier (*tracer study*), mengelola acara reuni bertiket QR Code, menampung testimoni, serta menyalurkan informasi lowongan dan beasiswa.

## Fitur Utama & Alur Tiap Fitur

1. **Autentikasi Manual & Multi-Role (`admin`, `alumni`)**
   Pengunjung mendaftar melalui formulir 2 langkah (data akun + angkatan & 7 jurusan SMK Wikrama Bogor: PPLG, DKV, TJKT, MPLB, KLN, PMN, HTL) yang menyimpan data `users` dan `alumni_profiles` sekaligus menggunakan `DB::transaction`. Saat login menggunakan `username` dan `password`, sistem mengarahkan admin ke `/admin`, alumni terverifikasi ke beranda, dan alumni `pending`/`rejected` ke `/menunggu-verifikasi`.

2. **Verifikasi Akun & Log Keputusan Admin**
   Admin meninjau pendaftar baru pada `/admin/verifikasi`, lalu menyetujui atau menolak (wajib menyertakan alasan perbaikan). Setiap keputusan tersimpan ke `alumni_profiles` dan `verification_logs` dalam satu transaksi database.

3. **Profil Alumni & Timeline Riwayat Karier**
   Alumni dapat memperbarui status saat ini (`Bekerja`, `Wirausaha`, `Kuliah`, `Belum Bekerja`), instansi, kontak, dan foto profil. Jika alumni terverifikasi mengubah data inti selain `bio`, `foto`, dan `linkedin_url`, status verifikasi otomatis kembali menjadi `pending`; alumni terverifikasi juga dapat menambah riwayat karier dalam tampilan timeline vertikal.

4. **Master Data Jurusan (`jurusans`)**
   Admin mengelola daftar kode dan nama kompetensi keahlian sekolah beserta pencarian dan pengurutan, lengkap dengan palet pill warna tetap per kode jurusan lewat helper `Jurusan::warna()`. Sistem menolak penghapusan jurusan apabila jurusan tersebut masih terhubung dengan data alumni.

5. **Direktori Alumni Terverifikasi**
   Alumni terverifikasi dan admin dapat mencari rekan lintas angkatan dengan pilihan tampilan Polaroid (kartu) atau Daftar, filter pill status, filter jurusan/angkatan, serta pengurutan (`nama`, `angkatan`, `terbaru`) yang tetap terjaga saat berpindah halaman paginasi.

6. **Event Reuni, Tiket QR Code & Check-in**
   Admin membuat event beserta kuota peserta, sedangkan alumni terverifikasi dapat mendaftar menggunakan penguncian baris (`lockForUpdate()`) agar kuota tidak melebihi batas. Setiap pendaftaran menerbitkan tiket cetak (`x-ticket`) berisi QR Code yang ketika dipindai admin di `/admin/checkin/{kode_tiket}` otomatis mengubah status kehadiran menjadi `hadir`.

7. **Testimoni & Info Lowongan / Beasiswa**
   Alumni terverifikasi menulis testimoni dengan pratinjau langsung kartu testimoni (*live preview*) yang berstatus awal `pending` hingga disetujui admin untuk tampil di halaman beranda publik. Admin juga mengelola info lowongan dan beasiswa yang hanya terlihat alumni selama berstatus aktif dan belum melewati tenggat waktu.

8. **Dashboard Statistik, DataTables & Export Excel/PDF**
   Dashboard admin menampilkan kartu bento angka serta 4 grafik Chart.js (alumni per angkatan, per jurusan, status karier, dan pendaftar event). Halaman data alumni admin dan peserta event dilengkapi filter Eloquent, DataTables, serta unduhan laporan `.xlsx` (Laravel Excel) dan `.pdf` (Dompdf).

## Keputusan Desain & Catatan Sederhana

- **Identitas Sekolah:** memakai **SMK Wikrama Bogor** beserta 7 jurusan (PPLG, DKV, TJKT, MPLB, KLN, PMN, HTL).
- **Konfigurasi MySQL:** menggunakan database `jejak_alumni`. Pada lingkungan pengembangan lokal Laragon MySQL 8, port diatur ke `3308` di `.env` (ubah ke `3306` bila MySQL lokal memakai port standar).
- **Kredensial Demo:** seluruh data dummy (36 siswa kelas XI PPLG XI-3 berdomain `@smkwikrama.sch.id` sebagai alumni simulasi) dibuat lewat seeder manual realistis tanpa `lorem ipsum`.

## Cara Instalasi & Menjalankan Lokal

```bash
# 1. Masuk ke folder proyek dan pasang dependensi PHP & JS
composer install
npm install

# 2. Salin konfigurasi environment dan sesuaikan koneksi MySQL (jejak_alumni)
cp .env.example .env
php artisan key:generate

# 3. Buat database MySQL bernama `jejak_alumni`, lalu migrasi & isi data dummy
php artisan migrate:fresh --seed

# 4. Buat tautan folder publik untuk foto profil dan poster event
php artisan storage:link

# 5. Jalankan build aset frontend (atau `npm run dev` saat pengembangan)
npm run build

# 6. Jalankan server lokal Laravel
php artisan serve
```

> Untuk mode pengembangan aktif, jalankan `npm run dev` dan `php artisan serve` pada dua terminal terpisah.

## Daftar Akun Demo

| Role / Kondisi | Username | Password | Catatan |
|---|---|---|---|
| **Admin Sekolah** | `admin` | `admin12345` | Akses penuh `/admin/*` & direktori |
| **Alumni Terverifikasi** | `muhamad.fedliansyah` | `password123` | Akses direktori, event, tiket QR, testimoni, lowongan |
| **Alumni Menunggu (Pending)** | `dyaza.iftikhar` | `password123` | Diarahkan ke `/menunggu-verifikasi` |
| **Alumni Ditolak (Rejected)** | `daniyal.hafiidz` | `password123` | Menampilkan catatan penolakan & tombol perbaiki profil |

## Peta Route Utama

| Method | URL | Controller@method | Akses |
|---|---|---|---|
| `GET` | `/` | `HomeController@index` | Publik |
| `GET/POST` | `/register` | `AuthController@showRegister` / `register` | Guest |
| `GET/POST` | `/login` | `AuthController@showLogin` / `login` | Guest |
| `POST` | `/logout` | `AuthController@logout` | Auth |
| `GET/PUT` | `/ubah-password` | `AuthController@editPassword` / `updatePassword` | Auth |
| `GET` | `/menunggu-verifikasi` | `ProfileController@status` | Alumni |
| `GET/PUT` | `/profil` | `ProfileController@edit` / `update` | Alumni |
| `CRUD` | `/profil/karier` | `ProfileController@createCareer..destroyCareer` | Alumni Verified |
| `GET` | `/direktori`, `/direktori/{profile}` | `DirectoryController@index` / `show` | Alumni Verified, Admin |
| `GET` | `/event`, `/event/{event:slug}` | `EventController@index` / `show` | Alumni Verified |
| `POST/DELETE` | `/event/{event}/daftar` | `EventController@register` / `cancel` | Alumni Verified |
| `GET` | `/tiket/{registration}` | `EventController@ticket` | Pemilik Tiket |
| `GET/POST` | `/testimoni`, `/testimoni/buat` | `TestimonialController@index` / `store` | Alumni Verified |
| `GET` | `/lowongan`, `/lowongan/{job}` | `JobController@index` / `show` | Alumni Verified |
| `GET` | `/admin` | `Admin\DashboardController@index` | Admin |
| `GET/POST` | `/admin/verifikasi` | `Admin\AlumniController@verificationIndex` / `approve` / `reject` | Admin |
| `resource` | `/admin/jurusan` | `Admin\JurusanController` | Admin |
| `GET` | `/admin/alumni` | `Admin\AlumniController@index` | Admin |
| `GET` | `/admin/alumni/export/excel` & `/pdf` | `Admin\AlumniController@exportExcel` / `exportPdf` | Admin |
| `resource` | `/admin/event` | `Admin\EventController` | Admin |
| `GET` | `/admin/event/{event}/peserta/export/{format}` | `Admin\EventController@exportPeserta` | Admin |
| `GET` | `/admin/checkin/{kode_tiket}` | `Admin\EventController@checkin` | Admin |
| `GET/PATCH` | `/admin/testimoni` | `Admin\TestimonialController@index` / `update` | Admin |
| `resource` | `/admin/lowongan` | `Admin\JobController` | Admin |

## Dokumentasi

- [docs/PANDUAN_PENGGUNA.docx](docs/PANDUAN_PENGGUNA.docx) (serta [docs/PANDUAN_PENGGUNA.pdf](docs/PANDUAN_PENGGUNA.pdf)): panduan ringkas Admin dan Alumni lengkap dengan DFD, ERD, dan screenshot inti.
- [docs/diagrams/](docs/diagrams/): file sumber Draw.io & PNG untuk DFD (`dfd.drawio` / `dfd.png`), Flowchart Alur Sistem (`flowchart.drawio` / `flowchart.png`), dan ERD 9 tabel (`erd.drawio` / `erd.png`).
- [docs/orm-raw-sql/Konversi_ORM_ke_SQL.docx](docs/orm-raw-sql/Konversi_ORM_ke_SQL.docx) & [docs/orm-raw-sql/](docs/orm-raw-sql/): 5 proses konversi Eloquent ORM ke Raw SQL yang dapat diuji lewat `php artisan uji:raw-sql`.
- [docs/CHANGELOG.md](docs/CHANGELOG.md): ringkasan tahapan pengembangan aplikasi.

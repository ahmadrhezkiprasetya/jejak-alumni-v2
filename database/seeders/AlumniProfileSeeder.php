<?php

namespace Database\Seeders;

use App\Models\AlumniProfile;
use App\Models\Jurusan;
use App\Models\User;
use App\Models\VerificationLog;
use Illuminate\Database\Seeder;

//seeder //profil //akun
class AlumniProfileSeeder extends Seeder
{
    public function run(): void
    {
        $sekolah = config('app.school_name', 'SMK Wikrama Bogor');
        $admin = User::where('role', 'admin')->first();
        $jurusanMap = Jurusan::pluck('id', 'kode');
        $alumniUsers = User::where('role', 'alumni')->orderBy('id')->get();

        // setiap data dipasangkan langsung ke kode jurusan agar instansi dan jabatannya realistis
        $profilList = [
            ['jurusan' => 'PPLG', 'angkatan' => 2023, 'status' => 'Bekerja', 'instansi' => 'PT Telkom Indonesia', 'jabatan' => 'Junior Software Engineer', 'kota' => 'Bandung'],
            ['jurusan' => 'DKV', 'angkatan' => 2022, 'status' => 'Bekerja', 'instansi' => 'Studio Aksara Kreatif', 'jabatan' => 'Graphic & Brand Designer', 'kota' => 'Bogor'],
            ['jurusan' => 'TJKT', 'angkatan' => 2021, 'status' => 'Bekerja', 'instansi' => 'PT Biznet Networks', 'jabatan' => 'Network Operations Engineer', 'kota' => 'Jakarta'],
            ['jurusan' => 'MPLB', 'angkatan' => 2023, 'status' => 'Bekerja', 'instansi' => 'Bank Mandiri', 'jabatan' => 'Staff Administrasi Operasional', 'kota' => 'Bogor'],
            ['jurusan' => 'KLN', 'angkatan' => 2020, 'status' => 'Wirausaha', 'instansi' => 'Dapur Rempah Pajajaran', 'jabatan' => 'Pemilik & Head Chef', 'kota' => 'Bogor'],
            ['jurusan' => 'PMN', 'angkatan' => 2022, 'status' => 'Bekerja', 'instansi' => 'PT Paragon Technology', 'jabatan' => 'Digital Marketing Specialist', 'kota' => 'Tangerang'],
            ['jurusan' => 'HTL', 'angkatan' => 2021, 'status' => 'Bekerja', 'instansi' => 'Hotel Aston Bogor', 'jabatan' => 'Front Office Supervisor', 'kota' => 'Bogor'],
            ['jurusan' => 'PPLG', 'angkatan' => 2020, 'status' => 'Bekerja', 'instansi' => 'PT Tokopedia', 'jabatan' => 'Backend Developer', 'kota' => 'Jakarta'],
            ['jurusan' => 'DKV', 'angkatan' => 2024, 'status' => 'Kuliah', 'instansi' => 'Institut Seni Indonesia Yogyakarta', 'jabatan' => 'Desain Komunikasi Visual', 'kota' => 'Yogyakarta'],
            ['jurusan' => 'TJKT', 'angkatan' => 2022, 'status' => 'Bekerja', 'instansi' => 'PT Indosat Ooredoo Hutchison', 'jabatan' => 'Cloud Infrastructure Technician', 'kota' => 'Jakarta'],
            ['jurusan' => 'MPLB', 'angkatan' => 2019, 'status' => 'Bekerja', 'instansi' => 'PT Astra International', 'jabatan' => 'Procurement Administration', 'kota' => 'Jakarta'],
            ['jurusan' => 'KLN', 'angkatan' => 2023, 'status' => 'Bekerja', 'instansi' => 'Padma Hotel Bandung', 'jabatan' => 'Pastry Commis Chef', 'kota' => 'Bandung'],
            ['jurusan' => 'PMN', 'angkatan' => 2021, 'status' => 'Bekerja', 'instansi' => 'PT Shopee International Indonesia', 'jabatan' => 'Marketplace Growth Analyst', 'kota' => 'Jakarta'],
            ['jurusan' => 'HTL', 'angkatan' => 2022, 'status' => 'Bekerja', 'instansi' => 'The Alana Hotel & Conference', 'jabatan' => 'Guest Relations Officer', 'kota' => 'Sentul'],
            ['jurusan' => 'PPLG', 'angkatan' => 2023, 'status' => 'Kuliah', 'instansi' => 'Universitas Indonesia', 'jabatan' => 'Sistem Informasi', 'kota' => 'Depok'],
            ['jurusan' => 'DKV', 'angkatan' => 2020, 'status' => 'Bekerja', 'instansi' => 'CV Karya Grafika', 'jabatan' => 'UI/UX Designer', 'kota' => 'Bandung'],
            ['jurusan' => 'KLN', 'angkatan' => 2024, 'status' => 'Wirausaha', 'instansi' => 'Kopi Seduh Nusantara', 'jabatan' => 'Founder & Roaster', 'kota' => 'Bogor'],
            ['jurusan' => 'HTL', 'angkatan' => 2023, 'status' => 'Kuliah', 'instansi' => 'Politeknik Pariwisata NHI Bandung', 'jabatan' => 'Manajemen Perhotelan', 'kota' => 'Bandung'],
            ['jurusan' => 'PPLG', 'angkatan' => 2022, 'status' => 'Bekerja', 'instansi' => 'PT Ruangguru', 'jabatan' => 'Frontend Engineer', 'kota' => 'Jakarta'],
            ['jurusan' => 'TJKT', 'angkatan' => 2021, 'status' => 'Wirausaha', 'instansi' => 'RakitPC Bogor', 'jabatan' => 'Pemilik & Teknisi Jaringan', 'kota' => 'Bogor'],
            ['jurusan' => 'MPLB', 'angkatan' => 2022, 'status' => 'Kuliah', 'instansi' => 'Universitas Brawijaya', 'jabatan' => 'Administrasi Bisnis', 'kota' => 'Malang'],
            ['jurusan' => 'KLN', 'angkatan' => 2021, 'status' => 'Bekerja', 'instansi' => 'Hotel Santika Bogor', 'jabatan' => 'Junior Sous Chef', 'kota' => 'Bogor'],
            ['jurusan' => 'PMN', 'angkatan' => 2022, 'status' => 'Bekerja', 'instansi' => 'PT Mitra Adiperkasa', 'jabatan' => 'E-Commerce Merchandiser', 'kota' => 'Jakarta'],
            ['jurusan' => 'HTL', 'angkatan' => 2020, 'status' => 'Bekerja', 'instansi' => 'Hotel Salak The Heritage', 'jabatan' => 'Bell Desk & Concierge', 'kota' => 'Bogor'],
            ['jurusan' => 'DKV', 'angkatan' => 2024, 'status' => 'Kuliah', 'instansi' => 'Universitas Negeri Malang', 'jabatan' => 'Desain Komunikasi Visual', 'kota' => 'Malang'],
            ['jurusan' => 'TJKT', 'angkatan' => 2025, 'status' => 'Belum Bekerja', 'instansi' => null, 'jabatan' => null, 'kota' => 'Depok'],
            ['jurusan' => 'PMN', 'angkatan' => 2024, 'status' => 'Wirausaha', 'instansi' => 'Katalog Lokal Bogor', 'jabatan' => 'Social Media Strategist', 'kota' => 'Bogor'],
            ['jurusan' => 'PPLG', 'angkatan' => 2024, 'status' => 'Kuliah', 'instansi' => 'Politeknik Negeri Jakarta', 'jabatan' => 'Teknik Informatika', 'kota' => 'Depok'],
            ['jurusan' => 'MPLB', 'angkatan' => 2023, 'status' => 'Belum Bekerja', 'instansi' => null, 'jabatan' => null, 'kota' => 'Bekasi'],
            ['jurusan' => 'KLN', 'angkatan' => 2025, 'status' => 'Belum Bekerja', 'instansi' => null, 'jabatan' => null, 'kota' => 'Cianjur'],
            ['jurusan' => 'PPLG', 'angkatan' => 2024, 'status' => 'Bekerja', 'instansi' => 'PT Kreasi Kode Nusantara', 'jabatan' => 'Fullstack Web Developer', 'kota' => 'Bandung'],
            ['jurusan' => 'DKV', 'angkatan' => 2025, 'status' => 'Wirausaha', 'instansi' => 'Tyaga Visual Studio', 'jabatan' => 'Desainer Ilustrasi', 'kota' => 'Bogor'],
            ['jurusan' => 'PPLG', 'angkatan' => 2022, 'status' => 'Bekerja', 'instansi' => 'PT Maju Jaya', 'jabatan' => 'Staff IT', 'kota' => 'Bogor'],
            ['jurusan' => 'PMN', 'angkatan' => 2024, 'status' => 'Belum Bekerja', 'instansi' => null, 'jabatan' => null, 'kota' => 'Jakarta'],
            ['jurusan' => 'HTL', 'angkatan' => 2024, 'status' => 'Bekerja', 'instansi' => 'Penginapan Puncak', 'jabatan' => 'Front Desk', 'kota' => 'Bogor'],
            ['jurusan' => 'MPLB', 'angkatan' => 2025, 'status' => 'Belum Bekerja', 'instansi' => null, 'jabatan' => null, 'kota' => 'Bogor'],
        ];

        $catatanTolak = [
            'Nama instansi dan posisi kerja masih terlalu umum, mohon lengkapi nama perusahaan resmi.',
            'Nomor HP tidak aktif saat dihubungi tim BKK sekolah.',
            'Tahun lulus tidak sesuai arsip buku induk angkatan, silakan perbarui.',
        ];

        //alumni berprestasi
        $prestasiMap = [
            0 => 'Juara 1 LKS Web Technologies Tingkat Provinsi Jawa Barat',
            1 => 'Peraih Penghargaan Desain Kemasan UMKM Terbaik 2024',
            4 => 'Finalis Wirausaha Muda Kuliner Nusantara 2023',
            7 => 'Best Backend Engineer Award & Pembicara Seminar Alumni',
        ];

        foreach ($alumniUsers as $index => $user) {
            $detail = $profilList[$index] ?? $profilList[0];
            $jurusanId = $jurusanMap[$detail['jurusan']] ?? $jurusanMap->first();
            $angkatan = $detail['angkatan'];

            if ($index < 24) {
                $statusVerifikasi = 'verified';
                $catatan = 'Data sesuai arsip kelulusan sekolah.';
                $verifiedAt = now()->subDays(30 - $index);
            } elseif ($index < 32) {
                $statusVerifikasi = 'pending';
                $catatan = null;
                $verifiedAt = null;
            } else {
                $statusVerifikasi = 'rejected';
                $catatan = $catatanTolak[($index - 32) % count($catatanTolak)];
                $verifiedAt = now()->subDays(5);
            }

            $profile = AlumniProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'jurusan_id' => $jurusanId,
                    'angkatan' => $angkatan,
                    'no_hp' => '08123456'.str_pad((string) (1000 + $index), 4, '0', STR_PAD_LEFT),
                    'kota' => $detail['kota'],
                    'bio' => 'Alumni '.$sekolah.' jurusan '.$detail['jurusan'].' angkatan '.$angkatan.' yang aktif berkarya dan terbuka untuk berbagi pengalaman.',
                    'status_saat_ini' => $detail['status'],
                    'nama_instansi' => $detail['instansi'],
                    'jabatan' => $detail['jabatan'],
                    'linkedin_url' => 'https://linkedin.com/in/'.str_replace('.', '-', $user->username),
                    'status_verifikasi' => $statusVerifikasi,
                    'catatan_verifikasi' => $catatan,
                    'verified_at' => $verifiedAt,
                    'is_berprestasi' => isset($prestasiMap[$index]), //alumni berprestasi
                    'prestasi' => $prestasiMap[$index] ?? null, //alumni berprestasi
                ]
            );

            if ($admin && in_array($statusVerifikasi, ['verified', 'rejected'], true) && $profile->verificationLogs()->count() === 0) {
                VerificationLog::create([
                    'alumni_profile_id' => $profile->id,
                    'admin_id' => $admin->id,
                    'aksi' => $statusVerifikasi,
                    'catatan' => $catatan,
                ]);
            }
        }
    }
}

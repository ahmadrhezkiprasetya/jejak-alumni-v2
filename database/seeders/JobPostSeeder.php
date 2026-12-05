<?php

namespace Database\Seeders;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Database\Seeder;

//seeder //lowongan
// mengisi 8 data lowongan kerja dan beasiswa
class JobPostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $jobs = [
            [
                'judul' => 'Junior Laravel Web Developer',
                'perusahaan' => 'PT Nusantara Digital Kreasi',
                'lokasi' => 'Bandung / Hybrid',
                'tipe' => 'Full-time',
                'deskripsi' => 'Dicari lulusan SMK PPLG atau sederajat yang memahami dasar PHP, Laravel, Git, dan HTML/CSS untuk bergabung dalam tim pengembangan produk internal.',
                'no_telp' => '081288901122', //no telp
                'link_lamaran' => 'https://karir.nusantaradigital.id/laravel-dev',
                'deadline' => now()->addDays(25)->toDateString(),
                'is_active' => true,
            ],
            [
                'judul' => 'Network Support & Fiber Technician',
                'perusahaan' => 'PT Cakrawala Net Indonesia',
                'lokasi' => 'Surabaya',
                'tipe' => 'Full-time',
                'deskripsi' => 'Menangani instalasi jaringan pelanggan korporat, troubleshooting router Mikrotik, dan pemeliharaan perangkat akses.',
                'no_telp' => '081344556677', //no telp
                'link_lamaran' => 'https://rekrutmen.cakrawalanet.id/network',
                'deadline' => now()->addDays(18)->toDateString(),
                'is_active' => true,
            ],
            [
                'judul' => 'Magang Desainer Konten Sosial Media',
                'perusahaan' => 'Studio Aksara Kreatif',
                'lokasi' => 'Yogyakarta',
                'tipe' => 'Magang',
                'deskripsi' => 'Program magang 3 bulan bagi alumni DKV untuk memproduksi konten visual kampanye UMKM dan identitas merek.',
                'no_telp' => '085677889900', //no telp
                'link_lamaran' => 'https://studioaksara.id/magang',
                'deadline' => now()->addDays(30)->toDateString(),
                'is_active' => true,
            ],
            [
                'judul' => 'Beasiswa Sarjana Terapan Vokasi Unggulan 2027',
                'perusahaan' => 'Kementerian Pendidikan & Politeknik Mitra',
                'lokasi' => 'Nasional',
                'tipe' => 'Beasiswa',
                'deskripsi' => 'Beasiswa biaya pendidikan penuh dan tunjangan hidup bagi lulusan SMK berprestasi maksimal 2 tahun setelah kelulusan.',
                'no_telp' => '02157901234', //no telp
                'link_lamaran' => 'https://beasiswa-vokasi.kemdikbud.go.id',
                'deadline' => now()->addDays(45)->toDateString(),
                'is_active' => true,
            ],
            [
                'judul' => 'Part-time Admin Marketplace & Layanan Pelanggan',
                'perusahaan' => 'Kopi Seduh Nusantara',
                'lokasi' => 'Malang (Remote)',
                'tipe' => 'Part-time',
                'deskripsi' => 'Mengelola katalog toko daring, membalas pesan pelanggan, serta merekap pesanan harian dengan jadwal kerja fleksibel.',
                'no_telp' => '082133445566', //no telp
                'link_lamaran' => 'https://kopiseduh.id/karir',
                'deadline' => now()->addDays(15)->toDateString(),
                'is_active' => true,
            ],
            [
                'judul' => 'Freelance Motion Graphic Editor',
                'perusahaan' => 'Agensi Lintas Visual',
                'lokasi' => 'Remote',
                'tipe' => 'Freelance',
                'deskripsi' => 'Mengerjakan paket video explainer berdurasi 60 detik berbasis proyek untuk klien edukasi dan teknologi.',
                'no_telp' => '087811223344', //no telp
                'link_lamaran' => 'https://lintasvisual.id/freelance',
                'deadline' => null,
                'is_active' => true,
            ],
            [
                'judul' => 'Staff Administrasi Gudang & Pembukuan',
                'perusahaan' => 'PT Sentosa Logistik Jawa',
                'lokasi' => 'Semarang',
                'tipe' => 'Full-time',
                'deskripsi' => 'Lowongan khusus lulusan MPLB yang mahir Microsoft Excel dan pengelolaan arsip surat jalan.',
                'no_telp' => '081922334455', //no telp
                'link_lamaran' => 'https://sentosalogistik.id/lowongan',
                'deadline' => now()->subDays(7)->toDateString(),
                'is_active' => true,
            ],
            [
                'judul' => 'Beasiswa Bootcamp Fullstack JS Batch Sebelumnya',
                'perusahaan' => 'Akademi Kode Terbuka',
                'lokasi' => 'Jakarta',
                'tipe' => 'Beasiswa',
                'deskripsi' => 'Pelatihan intensif 12 minggu dengan penyaluran kerja bagi lulusan SMK yang telah tutup pendaftarannya.',
                'no_telp' => '085299887766', //no telp
                'link_lamaran' => 'https://akademikode.id',
                'deadline' => now()->subDays(20)->toDateString(),
                'is_active' => false,
            ],
        ];

        foreach ($jobs as $job) {
            JobPost::updateOrCreate(
                ['judul' => $job['judul'], 'perusahaan' => $job['perusahaan']],
                array_merge($job, ['posted_by' => $admin->id])
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Database\Seeder;

//seeder //event
// mengisi 6 event reuni dan seminar beserta pendaftar dummy
class EventSeeder extends Seeder
{
    public function run(): void
    {
        $sekolah = config('app.school_name', 'SMK Wikrama Bogor');
        $admin = User::where('role', 'admin')->first();
        $verifiedUsers = User::where('role', 'alumni')
            ->whereHas('alumniProfile', fn ($q) => $q->where('status_verifikasi', 'verified'))
            ->orderBy('id')
            ->get();

        $eventsData = [
            [
                'judul' => 'Temu Kangen Akbar Lintas Angkatan 2027',
                'slug' => 'temu-kangen-akbar-lintas-angkatan-2027',
                'deskripsi' => 'Pertemuan tahunan seluruh angkatan alumni '.$sekolah.' untuk mempererat silaturahmi, sesi berbagi karier, dan ramah tamah bersama guru purna tugas.',
                'lokasi' => 'Aula Utama '.$sekolah,
                'tanggal_mulai' => now()->addDays(21)->setTime(9, 0),
                'kuota' => 20,
            ],
            [
                'judul' => 'Bincang Karier: Menembus Industri Teknologi & Kreatif',
                'slug' => 'bincang-karier-industri-teknologi-kreatif',
                'deskripsi' => 'Diskusi panel bersama alumni senior yang berkarier di perusahaan teknologi, agensi desain, dan studio gim nasional.',
                'lokasi' => 'Ruang Multimedia Lantai 2 & Zoom',
                'tanggal_mulai' => now()->addDays(42)->setTime(13, 30),
                'kuota' => 80,
            ],
            [
                'judul' => 'Klinik Portofolio & Persiapan Beasiswa Vokasi',
                'slug' => 'klinik-portofolio-persiapan-beasiswa-vokasi',
                'deskripsi' => 'Sesi bedah CV, penyusunan portofolio GitHub dan Behance, serta tips lolos wawancara beasiswa perguruan tinggi vokasi.',
                'lokasi' => 'Perpustakaan Digital Sekolah',
                'tanggal_mulai' => now()->addDays(65)->setTime(10, 0),
                'kuota' => null,
            ],
            [
                'judul' => 'Reuni & Bazar UMKM Alumni 2026',
                'slug' => 'reuni-bazar-umkm-alumni-2026',
                'deskripsi' => 'Pameran produk kuliner, kriya, dan jasa kreatif karya alumni wirausaha yang dihadiri lebih dari seratus lulusan.',
                'lokasi' => 'Lapangan Tengah '.$sekolah,
                'tanggal_mulai' => now()->subDays(45)->setTime(8, 30),
                'kuota' => 150,
            ],
            [
                'judul' => 'Workshop Jaringan Cloud & Keamanan Siber Dasar',
                'slug' => 'workshop-jaringan-cloud-keamanan-siber',
                'deskripsi' => 'Pelatihan intensif konfigurasi server Linux dan praktik keamanan jaringan bersama alumni jurusan TJKT.',
                'lokasi' => 'Lab Jaringan Gedung B',
                'tanggal_mulai' => now()->subDays(95)->setTime(9, 0),
                'kuota' => 50,
            ],
            [
                'judul' => 'Career Day Bursa Kerja Khusus 2025',
                'slug' => 'career-day-bursa-kerja-khusus-2025',
                'deskripsi' => 'Rekrutmen langsung bersama 15 perusahaan mitra industri untuk alumni baru dan pencari kerja.',
                'lokasi' => 'GOR '.$sekolah,
                'tanggal_mulai' => now()->subDays(180)->setTime(8, 0),
                'kuota' => 120,
            ],
        ];

        foreach ($eventsData as $idx => $item) {
            $event = Event::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['created_by' => $admin->id])
            );

            // event pertama dibuat hampir penuh (18 dari 20 kuota terisi)
            if ($idx === 0) {
                foreach ($verifiedUsers->take(18) as $uIdx => $user) {
                    EventRegistration::firstOrCreate(
                        ['event_id' => $event->id, 'user_id' => $user->id],
                        [
                            'kode_tiket' => 'JJK-TK27-'.str_pad((string) ($uIdx + 1), 3, '0', STR_PAD_LEFT),
                            'status_kehadiran' => 'terdaftar',
                        ]
                    );
                }
            } elseif ($idx === 1) {
                foreach ($verifiedUsers->take(6) as $uIdx => $user) {
                    EventRegistration::firstOrCreate(
                        ['event_id' => $event->id, 'user_id' => $user->id],
                        [
                            'kode_tiket' => 'JJK-BK27-'.str_pad((string) ($uIdx + 1), 3, '0', STR_PAD_LEFT),
                            'status_kehadiran' => 'terdaftar',
                        ]
                    );
                }
            } elseif ($idx >= 3) {
                foreach ($verifiedUsers->take(8) as $uIdx => $user) {
                    EventRegistration::firstOrCreate(
                        ['event_id' => $event->id, 'user_id' => $user->id],
                        [
                            'kode_tiket' => 'JJK-PST'.$idx.'-'.str_pad((string) ($uIdx + 1), 3, '0', STR_PAD_LEFT),
                            'status_kehadiran' => $uIdx % 4 === 0 ? 'terdaftar' : 'hadir',
                        ]
                    );
                }
            }
        }
    }
}

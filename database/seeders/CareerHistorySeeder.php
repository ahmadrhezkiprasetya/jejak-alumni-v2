<?php

namespace Database\Seeders;

use App\Models\AlumniProfile;
use App\Models\CareerHistory;
use Illuminate\Database\Seeder;

//seeder //karier
// mengisi 1-3 riwayat karier untuk alumni yang sudah terverifikasi
class CareerHistorySeeder extends Seeder
{
    public function run(): void
    {
        $verifiedProfiles = AlumniProfile::where('status_verifikasi', 'verified')->get();

        foreach ($verifiedProfiles as $idx => $profile) {
            if ($profile->careerHistories()->count() > 0) {
                continue;
            }

            $lulus = $profile->angkatan;

            CareerHistory::create([
                'alumni_profile_id' => $profile->id,
                'jenis' => 'Kerja',
                'instansi' => 'CV Solusi Vokasi Mandiri',
                'posisi' => 'Peserta Magang Industri',
                'tahun_mulai' => $lulus,
                'tahun_selesai' => min((int) date('Y'), $lulus + 1),
            ]);

            if ($profile->status_saat_ini !== 'Belum Bekerja' && $profile->nama_instansi) {
                $jenis = match ($profile->status_saat_ini) {
                    'Kuliah' => 'Kuliah',
                    'Wirausaha' => 'Wirausaha',
                    default => 'Kerja',
                };

                CareerHistory::create([
                    'alumni_profile_id' => $profile->id,
                    'jenis' => $jenis,
                    'instansi' => $profile->nama_instansi,
                    'posisi' => $profile->jabatan ?? 'Anggota Tim',
                    'tahun_mulai' => min((int) date('Y'), $lulus + 1),
                    'tahun_selesai' => null,
                ]);
            }

            if ($idx % 3 === 0) {
                CareerHistory::create([
                    'alumni_profile_id' => $profile->id,
                    'jenis' => 'Wirausaha',
                    'instansi' => 'Proyek Freelance Nusantara',
                    'posisi' => 'Kontributor Proyek Lepas',
                    'tahun_mulai' => $lulus,
                    'tahun_selesai' => min((int) date('Y'), $lulus + 2),
                ]);
            }
        }
    }
}

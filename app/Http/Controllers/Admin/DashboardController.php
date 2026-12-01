<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlumniProfile;
use App\Models\Event;
use App\Models\Jurusan;
use App\Models\Testimonial;
use Illuminate\Support\Str;

// ==================== //admin //dashboard //chart ====================
class DashboardController extends Controller
{
    public function index()
    {
        $verifikasiCounts = AlumniProfile::selectRaw('status_verifikasi, COUNT(*) as total')
            ->groupBy('status_verifikasi')
            ->pluck('total', 'status_verifikasi');

        $cards = [
            'total_alumni' => $verifikasiCounts->sum(),
            'terverifikasi' => $verifikasiCounts['verified'] ?? 0,
            'menunggu_verifikasi' => $verifikasiCounts['pending'] ?? 0,
            'event_mendatang' => Event::waktu('mendatang')->count(),
            'testimoni_menunggu' => Testimonial::where('status', 'pending')->count(),
        ];

        $perAngkatan = AlumniProfile::selectRaw('angkatan, COUNT(*) as total')
            ->groupBy('angkatan')
            ->orderBy('angkatan')
            ->get();

        $perJurusan = Jurusan::query()
            ->join('alumni_profiles', 'jurusans.id', '=', 'alumni_profiles.jurusan_id')
            ->select('jurusans.kode', 'jurusans.nama')
            ->selectRaw('COUNT(alumni_profiles.id) as alumni_profiles_count')
            ->groupBy('jurusans.id', 'jurusans.kode', 'jurusans.nama')
            ->havingRaw('COUNT(alumni_profiles.id) >= ?', [1])
            ->orderBy('jurusans.kode')
            ->get();

        $perStatus = AlumniProfile::selectRaw('status_saat_ini, COUNT(*) as total')
            ->groupBy('status_saat_ini')
            ->get();

        $perEvent = Event::withCount('activeRegistrations')
            ->orderByDesc('tanggal_mulai')
            ->take(6)
            ->get()
            ->reverse()
            ->values();

        $chartData = [
            'angkatan' => [
                'labels' => $perAngkatan->pluck('angkatan')->map('strval')->values(),
                'values' => $perAngkatan->pluck('total')->map('intval')->values(),
            ],
            'jurusan' => [
                'labels' => $perJurusan->pluck('kode')->values(),
                'values' => $perJurusan->pluck('alumni_profiles_count')->map('intval')->values(),
            ],
            'status' => [
                'labels' => $perStatus->pluck('status_saat_ini')->values(),
                'values' => $perStatus->pluck('total')->map('intval')->values(),
            ],
            'event' => [
                'labels' => $perEvent->pluck('judul')->map(fn ($j) => Str::limit($j, 22))->values(),
                'values' => $perEvent->pluck('active_registrations_count')->map('intval')->values(),
            ],
        ];

        $pendingTerbaru = AlumniProfile::with(['user', 'jurusan'])
            ->where('status_verifikasi', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('cards', 'chartData', 'pendingTerbaru'));
    }
}

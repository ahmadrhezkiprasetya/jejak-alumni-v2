<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use App\Models\Event;
use App\Models\Jurusan;
use App\Models\Testimonial;

// ==================== //beranda ====================
class HomeController extends Controller
{
    public function index()
    {
        $statusCounts = AlumniProfile::verified()
            ->selectRaw('status_saat_ini, COUNT(*) as total')
            ->groupBy('status_saat_ini')
            ->pluck('total', 'status_saat_ini');

        $totalAlumni = $statusCounts->sum();
        $bekerja = $statusCounts['Bekerja'] ?? 0;
        $kuliah = $statusCounts['Kuliah'] ?? 0;
        $wirausaha = $statusCounts['Wirausaha'] ?? 0;
        $totalJurusan = Jurusan::count();

        //alumni berprestasi
        $alumniBerprestasi = AlumniProfile::with(['user', 'jurusan'])
            ->verified()
            ->berprestasi()
            ->orderByDesc('verified_at')
            ->take(4)
            ->get();

        $featuredAlumni = AlumniProfile::with(['user', 'jurusan'])
            ->verified()
            ->orderByDesc('verified_at')
            ->take(4)
            ->get();

        $upcomingEvents = Event::withCount('activeRegistrations')
            ->waktu('mendatang')
            ->orderBy('tanggal_mulai')
            ->take(2)
            ->get();

        $testimonials = Testimonial::with(['user.alumniProfile.jurusan'])
            ->approved()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('home.index', compact(
            'totalAlumni',
            'bekerja',
            'kuliah',
            'wirausaha',
            'totalJurusan',
            'alumniBerprestasi', //alumni berprestasi
            'featuredAlumni',
            'upcomingEvents',
            'testimonials'
        ));
    }
}

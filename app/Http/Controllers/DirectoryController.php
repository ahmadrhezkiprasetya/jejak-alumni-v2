<?php

namespace App\Http\Controllers;

use App\Models\AlumniProfile;
use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Http\Request;

// ==================== //direktori //search ====================
class DirectoryController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $angkatan = $request->query('angkatan');
        $jurusanId = $request->query('jurusan_id');
        $status = $request->query('status');
        $urut = in_array($request->query('urut'), ['nama', 'angkatan', 'terbaru'], true) ? $request->query('urut') : 'nama';
        $arah = $request->query('arah') === 'desc' ? 'desc' : 'asc';

        $profiles = AlumniProfile::with(['user', 'jurusan'])
            ->verified()
            ->filter([
                'cari' => $cari,
                'angkatan' => $angkatan,
                'jurusan_id' => $jurusanId,
                'status_saat_ini' => $status,
            ], includeJabatan: true, includeUsername: false)
            ->when(
                $urut === 'nama',
                fn ($q) => $q->orderBy(User::select('name')->whereColumn('users.id', 'alumni_profiles.user_id'), $arah),
                fn ($q) => $q->orderBy($urut === 'angkatan' ? 'angkatan' : 'verified_at', $arah)
            )
            ->paginate(12)
            ->withQueryString();

        $jurusans = Jurusan::orderBy('kode')->get();
        $angkatanList = AlumniProfile::verified()->distinct()->orderByDesc('angkatan')->pluck('angkatan');

        return view('directory.index', compact(
            'profiles',
            'jurusans',
            'angkatanList',
            'cari',
            'angkatan',
            'jurusanId',
            'status',
            'urut',
            'arah'
        ));
    }

    public function show(Request $request, AlumniProfile $profile)
    {
        if ($profile->status_verifikasi !== 'verified' && $request->user()->role !== 'admin') {
            abort(404);
        }

        $profile->load(['user', 'jurusan', 'careerHistories']);

        return view('directory.show', compact('profile'));
    }
}

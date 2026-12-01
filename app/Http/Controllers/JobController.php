<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;

// ==================== //lowongan //search ====================
class JobController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $tipe = $request->query('tipe', '');
        $urut = in_array($request->query('urut'), ['created_at', 'deadline', 'judul'], true) ? $request->query('urut') : 'created_at';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $jobs = JobPost::with('posterUser')
            ->aktif()
            ->cari($cari)
            ->when($tipe !== '', fn ($q) => $q->where('tipe', $tipe))
            ->orderBy($urut, $arah)
            ->paginate(10)
            ->withQueryString();

        return view('jobs.index', compact('jobs', 'cari', 'tipe', 'urut', 'arah'));
    }

    public function show(JobPost $job)
    {
        $sudahLewat = $job->deadline && $job->deadline->lt(now()->startOfDay());
        if (! $job->is_active || $sudahLewat) {
            abort(404);
        }

        $job->load('posterUser');

        return view('jobs.show', compact('job'));
    }
}

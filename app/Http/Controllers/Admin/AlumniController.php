<?php

namespace App\Http\Controllers\Admin;

use App\Exports\AlumniExport;
use App\Http\Controllers\Controller;
use App\Models\AlumniProfile;
use App\Models\Jurusan;
use App\Models\User;
use App\Models\VerificationLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AlumniController extends Controller
{
    // ==================== //admin //search //export ====================
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $angkatan = $request->query('angkatan');
        $jurusanId = $request->query('jurusan_id');
        $statusVerifikasi = $request->query('status_verifikasi');
        $statusSaatIni = $request->query('status_saat_ini');
        $urut = in_array($request->query('urut'), ['nama', 'angkatan', 'status_verifikasi', 'terbaru'], true)
            ? $request->query('urut')
            : 'terbaru';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $profiles = $this->filteredQuery($request)
            ->when(
                $urut === 'nama',
                fn ($q) => $q->orderBy(User::select('name')->whereColumn('users.id', 'alumni_profiles.user_id'), $arah),
                fn ($q) => $q->orderBy($urut === 'terbaru' ? 'created_at' : $urut, $arah)
            )
            ->paginate(15)
            ->withQueryString();

        $jurusans = Jurusan::orderBy('kode')->get();
        $angkatanList = AlumniProfile::distinct()->orderByDesc('angkatan')->pluck('angkatan');

        return view('admin.alumni.index', compact(
            'profiles',
            'jurusans',
            'angkatanList',
            'cari',
            'angkatan',
            'jurusanId',
            'statusVerifikasi',
            'statusSaatIni',
            'urut',
            'arah'
        ));
    }

    public function exportExcel(Request $request)
    {
        $filters = $request->only(['cari', 'angkatan', 'jurusan_id', 'status_verifikasi', 'status_saat_ini']);

        return Excel::download(new AlumniExport($filters), 'data-alumni-'.now()->format('Ymd-His').'.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $profiles = $this->filteredQuery($request)->orderByDesc('angkatan')->orderBy('id')->get();

        $ringkasanStatus = collect(['Bekerja', 'Wirausaha', 'Kuliah', 'Belum Bekerja'])
            ->mapWithKeys(fn ($s) => [$s => $profiles->where('status_saat_ini', $s)->count()])
            ->all();

        $pdf = Pdf::loadView('admin.alumni.pdf', [
            'profiles' => $profiles,
            'ringkasanStatus' => $ringkasanStatus,
            'tanggalCetak' => now()->translatedFormat('d F Y, H:i').' WIB',
            'filterAngkatan' => $request->query('angkatan'),
            'filterJurusan' => $request->query('jurusan_id') ? Jurusan::find($request->query('jurusan_id')) : null,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-alumni-'.now()->format('Ymd-His').'.pdf');
    }

    private function filteredQuery(Request $request)
    {
        return AlumniProfile::with(['user', 'jurusan'])
            ->filter($request->only(['cari', 'angkatan', 'jurusan_id', 'status_verifikasi', 'status_saat_ini']));
    }

    // ==================== //admin //verifikasi //search ====================
    public function verificationIndex(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'rejected', 'verified'], true)
            ? $request->query('status')
            : 'pending';
        $cari = trim((string) $request->query('cari', ''));

        $profiles = AlumniProfile::with(['user', 'jurusan'])
            ->filter(['cari' => $cari, 'status_verifikasi' => $status])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $groupedCounts = AlumniProfile::selectRaw('status_verifikasi, COUNT(*) as total')
            ->groupBy('status_verifikasi')
            ->pluck('total', 'status_verifikasi');

        $counts = [
            'pending' => $groupedCounts['pending'] ?? 0,
            'rejected' => $groupedCounts['rejected'] ?? 0,
            'verified' => $groupedCounts['verified'] ?? 0,
        ];

        $logs = VerificationLog::with(['alumniProfile.user', 'admin'])->latest()->take(8)->get();

        return view('admin.verification.index', compact('profiles', 'status', 'cari', 'counts', 'logs'));
    }

    public function approve(Request $request, AlumniProfile $profile)
    {
        $validated = $request->validate(['catatan' => ['nullable', 'string', 'max:255']]);
        $catatan = $validated['catatan'] ?? 'Data alumni sesuai arsip sekolah.';

        $this->simpanKeputusan($request->user()->id, $profile, 'verified', $catatan);

        return back()->with('success', 'Akun '.$profile->user->name.' berhasil diverifikasi.');
    }

    public function reject(Request $request, AlumniProfile $profile)
    {
        $validated = $request->validate([
            'catatan' => ['required', 'string', 'min:5', 'max:255'],
        ], [
            'catatan.required' => 'Catatan alasan penolakan wajib diisi.',
            'catatan.min' => 'Catatan alasan minimal 5 karakter.',
            'catatan.max' => 'Catatan alasan maksimal 255 karakter.',
        ]);

        $this->simpanKeputusan($request->user()->id, $profile, 'rejected', $validated['catatan']);

        return back()->with('success', 'Pengajuan akun '.$profile->user->name.' ditolak dengan catatan perbaikan.');
    }

    private function simpanKeputusan(int $adminId, AlumniProfile $profile, string $aksi, string $catatan): void
    {
        DB::transaction(function () use ($adminId, $profile, $aksi, $catatan) {
            $profile->update([
                'status_verifikasi' => $aksi,
                'catatan_verifikasi' => $catatan,
                'verified_at' => now(),
            ]);

            VerificationLog::create([
                'alumni_profile_id' => $profile->id,
                'admin_id' => $adminId,
                'aksi' => $aksi,
                'catatan' => $catatan,
            ]);
        });
    }
}

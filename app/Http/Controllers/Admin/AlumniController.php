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
use Yajra\DataTables\Facades\DataTables; //yajra

class AlumniController extends Controller
{
    // ==================== //admin //yajra //search //export ====================
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->filteredQuery($request)->select('alumni_profiles.*');

            return DataTables::eloquent($query)
                ->addColumn('nama_akun', function (AlumniProfile $profile) {
                    $name = e($profile->user?->name ?? '-');
                    $username = e($profile->user?->username ?? '-');
                    $badge = $profile->is_berprestasi
                        ? ' <span class="nm-badge nm-badge-warning ml-1">Berprestasi</span>'
                        : '';

                    return '<div class="font-bold text-[var(--nm-text)]">'.$name.$badge.'</div>'
                        .'<div class="font-mono text-xs text-[var(--nm-text-muted)]">@'.$username.'</div>';
                })
                ->filterColumn('nama_akun', function ($q, $keyword) {
                    $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$keyword}%")
                        ->orWhere('username', 'like', "%{$keyword}%"));
                })
                ->orderColumn('nama_akun', function ($q, $order) {
                    $q->orderBy(User::select('name')->whereColumn('users.id', 'alumni_profiles.user_id'), $order);
                })
                ->addColumn('jurusan_badge', function (AlumniProfile $profile) {
                    $warna = e($profile->jurusan?->warnaKelas() ?? 'bg-lemon text-ink');
                    $kode = e($profile->jurusan?->kode ?? '-');

                    return '<span class="nm-badge '.$warna.'">'.$kode.'</span>';
                })
                ->filterColumn('jurusan_badge', function ($q, $keyword) {
                    $q->whereHas('jurusan', fn ($j) => $j->where('kode', 'like', "%{$keyword}%")
                        ->orWhere('nama', 'like', "%{$keyword}%"));
                })
                ->editColumn('angkatan', fn (AlumniProfile $profile) => '<span class="font-mono text-[var(--nm-text)]">'.e((string) $profile->angkatan).'</span>')
                ->addColumn('status_karier', function (AlumniProfile $profile) {
                    $tone = match ($profile->status_saat_ini) {
                        'Bekerja' => 'nm-badge-success',
                        'Wirausaha' => 'nm-badge-warning',
                        'Kuliah' => 'nm-badge-primary',
                        'Belum Bekerja' => 'nm-badge-danger',
                        default => 'nm-badge-neutral',
                    };

                    return '<span class="nm-badge '.$tone.'">'.e($profile->status_saat_ini).'</span>';
                })
                ->filterColumn('status_karier', fn ($q, $keyword) => $q->where('status_saat_ini', 'like', "%{$keyword}%"))
                ->orderColumn('status_karier', fn ($q, $order) => $q->orderBy('status_saat_ini', $order))
                ->addColumn('instansi_kota', function (AlumniProfile $profile) {
                    $instansi = e($profile->nama_instansi ?? '-');
                    $kota = e($profile->kota ?? '-');

                    return '<div class="font-semibold text-[var(--nm-text)]">'.$instansi.'</div>'
                        .'<div class="text-xs text-[var(--nm-text-muted)]">'.$kota.'</div>';
                })
                ->filterColumn('instansi_kota', function ($q, $keyword) {
                    $q->where(fn ($sub) => $sub->where('nama_instansi', 'like', "%{$keyword}%")->orWhere('kota', 'like', "%{$keyword}%"));
                })
                ->addColumn('verifikasi_badge', function (AlumniProfile $profile) {
                    $tone = match ($profile->status_verifikasi) {
                        'verified' => 'nm-badge-success',
                        'pending' => 'nm-badge-warning',
                        'rejected' => 'nm-badge-danger',
                        default => 'nm-badge-neutral',
                    };
                    $label = match ($profile->status_verifikasi) {
                        'verified' => 'VERIFIED',
                        'pending' => 'PENDING',
                        'rejected' => 'DITOLAK',
                        default => strtoupper((string) $profile->status_verifikasi),
                    };

                    return '<span class="nm-badge '.$tone.'">'.$label.'</span>';
                })
                ->orderColumn('verifikasi_badge', fn ($q, $order) => $q->orderBy('status_verifikasi', $order))
                ->addColumn('aksi', function (AlumniProfile $profile) {
                    $detailUrl = e(route('directory.show', $profile));
                    $payload = e(json_encode([
                        'action' => route('admin.alumni.prestasi', $profile),
                        'name' => $profile->user?->name ?? '',
                        'is_berprestasi' => (bool) $profile->is_berprestasi,
                        'prestasi' => $profile->prestasi ?? '',
                    ], JSON_HEX_APOS | JSON_HEX_QUOT));

                    return '<div class="flex flex-wrap items-center gap-2">'
                        .'<a href="'.$detailUrl.'" class="nm-btn min-h-[34px] px-3 py-1 text-xs nm-btn-secondary">Detail</a>'
                        .'<button type="button" onclick="window.dispatchEvent(new CustomEvent(\'open-prestasi-modal\', { detail: '.$payload.' }))" class="nm-btn min-h-[34px] px-3 py-1 text-xs nm-btn-warning">Prestasi</button>'
                        .'</div>';
                })
                ->rawColumns(['nama_akun', 'jurusan_badge', 'angkatan', 'status_karier', 'instansi_kota', 'verifikasi_badge', 'aksi'])
                ->toJson();
        }

        $totalAlumni = AlumniProfile::count();
        $jurusans = Jurusan::orderBy('kode')->get();
        $angkatanList = AlumniProfile::distinct()->orderByDesc('angkatan')->pluck('angkatan');
        $angkatan = $request->query('angkatan');
        $jurusanId = $request->query('jurusan_id');
        $statusVerifikasi = $request->query('status_verifikasi');

        return view('admin.alumni.index', compact(
            'totalAlumni',
            'jurusans',
            'angkatanList',
            'angkatan',
            'jurusanId',
            'statusVerifikasi'
        ));
    }

    //alumni berprestasi
    public function updatePrestasi(Request $request, AlumniProfile $profile)
    {
        $validated = $request->validate([
            'is_berprestasi' => ['nullable', 'boolean'],
            'prestasi' => ['nullable', 'string', 'max:255'],
        ], [
            'prestasi.max' => 'Keterangan prestasi maksimal 255 karakter.',
        ]);

        $profile->update([
            'is_berprestasi' => $request->boolean('is_berprestasi'),
            'prestasi' => $validated['prestasi'] ?: null,
        ]);

        return back()->with('success', 'Status prestasi '.$profile->user->name.' berhasil diperbarui.');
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

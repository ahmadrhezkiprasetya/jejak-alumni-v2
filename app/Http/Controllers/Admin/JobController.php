<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables; //yajra

// ==================== //admin //lowongan //yajra //no telp ====================
class JobController extends Controller
{
    public function index(Request $request)
    {
        $tipe = $request->query('tipe', '');
        $status = $request->query('status', 'semua');

        if ($request->ajax()) {
            $query = JobPost::with('posterUser')
                ->select('job_posts.*')
                ->when($tipe !== '', fn ($q) => $q->where('tipe', $tipe))
                ->when($status === 'aktif', fn ($q) => $q->where('is_active', true))
                ->when($status === 'nonaktif', fn ($q) => $q->where('is_active', false));

            return DataTables::eloquent($query)
                ->addColumn('posisi_perusahaan', function (JobPost $job) {
                    return '<div class="font-bold text-[var(--nm-text)]">'.e($job->judul).'</div>'
                        .'<div class="text-xs text-[var(--nm-text-muted)]">'.e($job->perusahaan).'</div>';
                })
                ->filterColumn('posisi_perusahaan', function ($q, $keyword) {
                    $q->where(fn ($sub) => $sub->where('judul', 'like', "%{$keyword}%")->orWhere('perusahaan', 'like', "%{$keyword}%"));
                })
                ->orderColumn('posisi_perusahaan', fn ($q, $order) => $q->orderBy('judul', $order))
                ->addColumn('pengirim', function (JobPost $job) {
                    $nama = e($job->posterUser?->name ?? 'Admin');
                    $role = $job->posterUser?->role === 'alumni' ? 'Alumni' : 'Admin';
                    $tone = $role === 'Alumni' ? 'nm-badge-primary' : 'nm-badge-neutral';

                    return '<div class="text-xs font-semibold text-[var(--nm-text)]">'.$nama.'</div>'
                        .'<span class="nm-badge '.$tone.' mt-1">'.$role.'</span>';
                })
                ->filterColumn('pengirim', function ($q, $keyword) {
                    $q->whereHas('posterUser', fn ($u) => $u->where('name', 'like', "%{$keyword}%"));
                })
                ->editColumn('no_telp', fn (JobPost $job) => '<span class="font-mono text-xs text-[var(--nm-text)]">'.e($job->no_telp ?? '-').'</span>')
                ->addColumn('tipe_badge', function (JobPost $job) {
                    $tone = $job->tipe === 'Beasiswa' ? 'nm-badge-warning' : 'nm-badge-neutral';

                    return '<span class="nm-badge '.$tone.'">'.e($job->tipe).'</span>';
                })
                ->filterColumn('tipe_badge', fn ($q, $keyword) => $q->where('tipe', 'like', "%{$keyword}%"))
                ->orderColumn('tipe_badge', fn ($q, $order) => $q->orderBy('tipe', $order))
                ->editColumn('lokasi', fn (JobPost $job) => '<span class="text-xs text-[var(--nm-text-soft)]">'.e($job->lokasi).'</span>')
                ->addColumn('deadline_fmt', fn (JobPost $job) => '<span class="font-mono text-xs text-[var(--nm-text-soft)]">'.($job->deadline ? $job->deadline->format('d/m/Y') : 'Terbuka').'</span>')
                ->orderColumn('deadline_fmt', fn ($q, $order) => $q->orderBy('deadline', $order))
                ->addColumn('status_badge', function (JobPost $job) {
                    $tone = $job->is_active ? 'nm-badge-success' : 'nm-badge-danger';
                    $label = $job->is_active ? 'AKTIF' : 'NONAKTIF';

                    return '<span class="nm-badge '.$tone.'">'.$label.'</span>';
                })
                ->orderColumn('status_badge', fn ($q, $order) => $q->orderBy('is_active', $order))
                ->addColumn('aksi', function (JobPost $job) {
                    $editUrl = e(route('admin.lowongan.edit', $job));
                    $deletePayload = e(json_encode([
                        'action' => route('admin.lowongan.destroy', $job),
                        'label' => 'lowongan '.$job->judul,
                    ], JSON_HEX_APOS | JSON_HEX_QUOT));

                    return '<div class="flex items-center gap-2">'
                        .'<a href="'.$editUrl.'" class="nm-btn min-h-[34px] px-3 py-1 text-xs nm-btn-secondary">Edit</a>'
                        .'<button type="button" onclick="window.dispatchEvent(new CustomEvent(\'open-delete-modal\', { detail: '.$deletePayload.' }))" class="nm-btn min-h-[34px] px-3 py-1 text-xs nm-btn-danger">Hapus</button>'
                        .'</div>';
                })
                ->rawColumns(['posisi_perusahaan', 'pengirim', 'no_telp', 'tipe_badge', 'lokasi', 'deadline_fmt', 'status_badge', 'aksi'])
                ->toJson();
        }

        return view('admin.job.index', compact('tipe', 'status'));
    }

    public function create()
    {
        return view('admin.job.form', ['job' => null]);
    }

    public function store(Request $request)
    {
        JobPost::create(['posted_by' => $request->user()->id, ...$this->validatedPayload($request)]);

        return redirect()->route('admin.lowongan.index')->with('success', 'Lowongan baru berhasil diterbitkan.');
    }

    public function edit(JobPost $lowongan)
    {
        return view('admin.job.form', ['job' => $lowongan]);
    }

    public function update(Request $request, JobPost $lowongan)
    {
        $lowongan->update($this->validatedPayload($request));

        return redirect()->route('admin.lowongan.index')->with('success', 'Data lowongan berhasil diperbarui.');
    }

    public function destroy(JobPost $lowongan)
    {
        $lowongan->delete();

        return redirect()->route('admin.lowongan.index')->with('success', 'Lowongan berhasil dihapus.');
    }

    private function validatedPayload(Request $request): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'perusahaan' => ['required', 'string', 'max:150'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tipe' => ['required', Rule::in(['Full-time', 'Part-time', 'Magang', 'Freelance', 'Beasiswa'])],
            'deskripsi' => ['required', 'string'],
            'no_telp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'], //no telp
            'link_lamaran' => ['nullable', 'url', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'judul.required' => 'Judul lowongan wajib diisi.',
            'perusahaan.required' => 'Nama perusahaan atau lembaga wajib diisi.',
            'lokasi.required' => 'Lokasi kerja wajib diisi.',
            'tipe.required' => 'Tipe lowongan wajib dipilih.',
            'deskripsi.required' => 'Deskripsi lowongan wajib diisi.',
            'no_telp.required' => 'Nomor telepon kontak wajib diisi.',
            'no_telp.regex' => 'Format nomor telepon tidak valid (8-20 karakter angka).',
            'link_lamaran.url' => 'Link lamaran harus berupa URL yang valid.',
        ]);

        return [
            'judul' => $validated['judul'],
            'perusahaan' => $validated['perusahaan'],
            'lokasi' => $validated['lokasi'],
            'tipe' => $validated['tipe'],
            'deskripsi' => $validated['deskripsi'],
            'no_telp' => $validated['no_telp'], //no telp
            'link_lamaran' => $validated['link_lamaran'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// ==================== //admin //lowongan //search ====================
class JobController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $tipe = $request->query('tipe', '');
        $status = $request->query('status', 'semua');
        $urut = in_array($request->query('urut'), ['created_at', 'deadline', 'judul'], true) ? $request->query('urut') : 'created_at';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $jobs = JobPost::with('posterUser')
            ->cari($cari, includeLokasi: false)
            ->when($tipe !== '', fn ($q) => $q->where('tipe', $tipe))
            ->when($status === 'aktif', fn ($q) => $q->where('is_active', true))
            ->when($status === 'nonaktif', fn ($q) => $q->where('is_active', false))
            ->orderBy($urut, $arah)
            ->paginate(15)
            ->withQueryString();

        return view('admin.job.index', compact('jobs', 'cari', 'tipe', 'status', 'urut', 'arah'));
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
            'link_lamaran' => ['nullable', 'url', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'judul.required' => 'Judul lowongan wajib diisi.',
            'perusahaan.required' => 'Nama perusahaan atau lembaga wajib diisi.',
            'lokasi.required' => 'Lokasi kerja wajib diisi.',
            'tipe.required' => 'Tipe lowongan wajib dipilih.',
            'deskripsi.required' => 'Deskripsi lowongan wajib diisi.',
            'link_lamaran.url' => 'Link lamaran harus berupa URL yang valid.',
        ]);

        return [
            'judul' => $validated['judul'],
            'perusahaan' => $validated['perusahaan'],
            'lokasi' => $validated['lokasi'],
            'tipe' => $validated['tipe'],
            'deskripsi' => $validated['deskripsi'],
            'link_lamaran' => $validated['link_lamaran'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}

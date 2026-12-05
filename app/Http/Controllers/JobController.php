<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// ==================== //lowongan //search //rekomendasi kerja ====================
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

    public function show(Request $request, JobPost $job)
    {
        $sudahLewat = $job->deadline && $job->deadline->lt(now()->startOfDay());
        $isOwner = $job->posted_by === $request->user()->id;

        if ((! $job->is_active || $sudahLewat) && ! $isOwner) {
            abort(404);
        }

        $job->load('posterUser');

        return view('jobs.show', compact('job'));
    }

    //rekomendasi kerja
    public function create()
    {
        return view('jobs.form', ['job' => null]);
    }

    public function store(Request $request)
    {
        JobPost::create([
            'posted_by' => $request->user()->id,
            'is_active' => true,
            ...$this->validatedPayload($request),
        ]);

        return redirect()->route('jobs.index')->with('success', 'Rekomendasi kerja berhasil diterbitkan.');
    }

    public function edit(Request $request, JobPost $job)
    {
        $this->authorizeOwner($request, $job);

        return view('jobs.form', compact('job'));
    }

    public function update(Request $request, JobPost $job)
    {
        $this->authorizeOwner($request, $job);
        $job->update($this->validatedPayload($request));

        return redirect()->route('jobs.show', $job)->with('success', 'Rekomendasi kerja berhasil diperbarui.');
    }

    public function destroy(Request $request, JobPost $job)
    {
        $this->authorizeOwner($request, $job);
        $job->delete();

        return redirect()->route('jobs.index')->with('success', 'Rekomendasi kerja berhasil dihapus.');
    }

    private function authorizeOwner(Request $request, JobPost $job): void
    {
        if ($job->posted_by !== $request->user()->id) {
            abort(403, 'Anda tidak boleh mengubah lowongan milik pengguna lain.');
        }
    }

    private function validatedPayload(Request $request): array
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'perusahaan' => ['required', 'string', 'max:150'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tipe' => ['required', Rule::in(['Full-time', 'Part-time', 'Magang', 'Freelance', 'Beasiswa'])],
            'no_telp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'], //no telp
            'link_lamaran' => ['nullable', 'url', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'deskripsi' => ['required', 'string'],
        ], [
            'judul.required' => 'Judul lowongan wajib diisi.',
            'perusahaan.required' => 'Nama perusahaan atau lembaga wajib diisi.',
            'lokasi.required' => 'Lokasi kerja wajib diisi.',
            'tipe.required' => 'Tipe lowongan wajib dipilih.',
            'no_telp.required' => 'Nomor telepon kontak wajib diisi.',
            'no_telp.regex' => 'Format nomor telepon tidak valid (8-20 karakter angka).',
            'link_lamaran.url' => 'Link lamaran harus berupa URL yang valid.',
            'deskripsi.required' => 'Deskripsi lowongan wajib diisi.',
        ]);

        return [
            'judul' => $validated['judul'],
            'perusahaan' => $validated['perusahaan'],
            'lokasi' => $validated['lokasi'],
            'tipe' => $validated['tipe'],
            'no_telp' => $validated['no_telp'], //no telp
            'link_lamaran' => $validated['link_lamaran'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
            'deskripsi' => $validated['deskripsi'],
        ];
    }
}

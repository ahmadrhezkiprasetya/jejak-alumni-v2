<?php

namespace App\Http\Controllers;

use App\Models\CareerHistory;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // ==================== //verifikasi //notif //akun ====================
    public function status(Request $request)
    {
        $profile = $request->user()->alumniProfile()->with(['jurusan', 'verificationLogs.admin'])->first();

        return view('profile.status', compact('profile'));
    }

    // ==================== //profil //akun ====================
    public function edit(Request $request)
    {
        $user = $request->user();
        $profile = $user->alumniProfile()
            ->with(['jurusan', 'careerHistories', 'verificationLogs.admin'])
            ->firstOrFail();
        $jurusans = Jurusan::orderBy('nama')->get();

        return view('profile.edit', compact('user', 'profile', 'jurusans'));
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $profile = $user->alumniProfile()->firstOrFail();
        $validated = $this->validateProfile($request);

        $coreChanged = $this->hasCoreChanges($user, $profile, $validated);
        $fotoPath = $profile->foto;

        if ($request->hasFile('foto')) {
            if ($fotoPath && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('avatars', 'public');
        }

        $wasVerified = $profile->status_verifikasi === 'verified';
        $wasRejected = $profile->status_verifikasi === 'rejected';
        $resetPending = ($wasVerified && $coreChanged) || $wasRejected;

        DB::transaction(function () use ($user, $profile, $validated, $fotoPath, $resetPending) {
            $user->update(['name' => $validated['name']]);

            $belumKerja = $validated['status_saat_ini'] === 'Belum Bekerja';
            $profile->update([
                'jurusan_id' => $validated['jurusan_id'],
                'angkatan' => $validated['angkatan'],
                'status_saat_ini' => $validated['status_saat_ini'],
                'nama_instansi' => $belumKerja ? null : ($validated['nama_instansi'] ?? null),
                'jabatan' => $belumKerja ? null : ($validated['jabatan'] ?? null),
                'no_hp' => $validated['no_hp'] ?? null,
                'kota' => $validated['kota'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'prestasi' => $validated['prestasi'] ?? null, //alumni berprestasi
                'linkedin_url' => $validated['linkedin_url'] ?? null,
                'foto' => $fotoPath,
                'status_verifikasi' => $resetPending ? 'pending' : $profile->status_verifikasi,
                'catatan_verifikasi' => $resetPending ? null : $profile->catatan_verifikasi,
                'verified_at' => $resetPending ? null : $profile->verified_at,
            ]);
        });

        if ($wasVerified && $coreChanged) {
            return redirect()->route('alumni.status')
                ->with('warning', 'Profil diperbarui. Karena ada perubahan data inti, akun perlu diverifikasi ulang oleh admin.');
        }

        if ($wasRejected) {
            return redirect()->route('alumni.status')
                ->with('success', 'Perbaikan profil berhasil dikirim untuk diverifikasi ulang oleh admin.');
        }

        return redirect()->route('profile.edit')->with('success', 'Profil alumni berhasil diperbarui.');
    }

    private function validateProfile(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'jurusan_id' => ['required', 'exists:jurusans,id'],
            'angkatan' => ['required', 'digits:4', 'integer', 'min:1990', 'max:'.date('Y')],
            'status_saat_ini' => ['required', Rule::in(['Bekerja', 'Wirausaha', 'Kuliah', 'Belum Bekerja'])],
            'nama_instansi' => [
                Rule::requiredIf(fn () => $request->input('status_saat_ini') !== 'Belum Bekerja'),
                'nullable',
                'string',
                'max:150',
            ],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'no_hp' => ['nullable', 'regex:/^[0-9]{9,15}$/'],
            'kota' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'prestasi' => ['nullable', 'string', 'max:255'], //alumni berprestasi
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'jurusan_id.required' => 'Jurusan wajib dipilih.',
            'angkatan.required' => 'Tahun lulus wajib diisi.',
            'angkatan.digits' => 'Tahun lulus harus 4 digit.',
            'status_saat_ini.required' => 'Status saat ini wajib dipilih.',
            'nama_instansi.required' => 'Nama instansi wajib diisi jika status bukan Belum Bekerja.',
            'no_hp.regex' => 'Nomor HP harus terdiri dari 9 sampai 15 digit angka.',
            'linkedin_url.url' => 'Tautan LinkedIn harus berupa URL yang valid.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);
    }

    private function hasCoreChanges($user, $profile, array $validated): bool
    {
        if ($user->name !== $validated['name']) {
            return true;
        }

        return collect(['jurusan_id', 'angkatan', 'no_hp', 'kota', 'status_saat_ini', 'nama_instansi', 'jabatan'])
            ->contains(fn ($kolom) => (string) ($profile->$kolom ?? '') !== (string) ($validated[$kolom] ?? ''));
    }

    // ==================== //karier ====================
    public function createCareer()
    {
        return view('profile.career-form', ['career' => null]);
    }

    public function storeCareer(Request $request)
    {
        $request->user()->alumniProfile()->firstOrFail()->careerHistories()->create($this->validateCareer($request));

        return redirect()->route('profile.edit')->with('success', 'Riwayat karier berhasil ditambahkan.');
    }

    public function editCareer(Request $request, CareerHistory $career)
    {
        $this->authorizeCareer($request, $career);

        return view('profile.career-form', compact('career'));
    }

    public function updateCareer(Request $request, CareerHistory $career)
    {
        $this->authorizeCareer($request, $career);
        $career->update($this->validateCareer($request));

        return redirect()->route('profile.edit')->with('success', 'Riwayat karier berhasil diperbarui.');
    }

    public function destroyCareer(Request $request, CareerHistory $career)
    {
        $this->authorizeCareer($request, $career);
        $career->delete();

        return redirect()->route('profile.edit')->with('success', 'Riwayat karier berhasil dihapus.');
    }

    private function authorizeCareer(Request $request, CareerHistory $career): void
    {
        if ($career->alumni_profile_id !== $request->user()->alumniProfile?->id) {
            abort(403, 'Anda tidak boleh mengubah riwayat karier milik alumni lain.');
        }
    }

    private function validateCareer(Request $request): array
    {
        return $request->validate([
            'jenis' => ['required', Rule::in(['Kerja', 'Kuliah', 'Wirausaha'])],
            'instansi' => ['required', 'string', 'max:150'],
            'posisi' => ['required', 'string', 'max:150'],
            'tahun_mulai' => ['required', 'digits:4', 'integer', 'min:1990', 'max:'.date('Y')],
            'tahun_selesai' => ['nullable', 'digits:4', 'integer', 'gte:tahun_mulai', 'max:'.((int) date('Y') + 5)],
        ], [
            'jenis.required' => 'Jenis riwayat wajib dipilih.',
            'instansi.required' => 'Nama instansi atau kampus wajib diisi.',
            'posisi.required' => 'Jabatan atau program studi wajib diisi.',
            'tahun_mulai.required' => 'Tahun mulai wajib diisi.',
            'tahun_mulai.digits' => 'Tahun mulai harus 4 digit angka.',
            'tahun_selesai.digits' => 'Tahun selesai harus 4 digit angka.',
            'tahun_selesai.gte' => 'Tahun selesai tidak boleh lebih awal dari tahun mulai.',
        ]);
    }
}

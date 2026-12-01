<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// ==================== //admin //jurusan //search ====================
class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $urut = in_array($request->query('urut'), ['kode', 'nama', 'created_at'], true) ? $request->query('urut') : 'kode';
        $arah = $request->query('arah') === 'desc' ? 'desc' : 'asc';

        $jurusans = Jurusan::withCount('alumniProfiles')
            ->when($cari !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('kode', 'like', "%{$cari}%")
                ->orWhere('nama', 'like', "%{$cari}%")))
            ->orderBy($urut, $arah)
            ->paginate(15)
            ->withQueryString();

        return view('admin.jurusan.index', compact('jurusans', 'cari', 'urut', 'arah'));
    }

    public function create()
    {
        return view('admin.jurusan.form', ['jurusan' => null]);
    }

    public function store(Request $request)
    {
        Jurusan::create($this->validateJurusan($request));

        return redirect()->route('admin.jurusan.index')->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('admin.jurusan.form', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $jurusan->update($this->validateJurusan($request, $jurusan));

        return redirect()->route('admin.jurusan.index')->with('success', 'Data jurusan berhasil diperbarui.');
    }

    public function destroy(Jurusan $jurusan)
    {
        if ($jurusan->alumniProfiles()->exists()) {
            return back()->with('error', 'Jurusan tidak dapat dihapus karena masih digunakan oleh data alumni.');
        }

        $jurusan->delete();

        return redirect()->route('admin.jurusan.index')->with('success', 'Data jurusan berhasil dihapus.');
    }

    private function validateJurusan(Request $request, ?Jurusan $jurusan = null): array
    {
        $request->merge(['kode' => strtoupper(trim((string) $request->input('kode')))]);
        $uniqueKode = Rule::unique('jurusans', 'kode')->ignore($jurusan?->id);

        return $request->validate([
            'kode' => ['required', 'string', 'max:10', $uniqueKode],
            'nama' => ['required', 'string', 'max:100'],
        ], [
            'kode.required' => 'Kode jurusan wajib diisi.',
            'kode.max' => 'Kode jurusan maksimal 10 karakter.',
            'kode.unique' => $jurusan ? 'Kode jurusan sudah digunakan jurusan lain.' : 'Kode jurusan sudah terdaftar.',
            'nama.required' => 'Nama jurusan wajib diisi.',
            'nama.max' => 'Nama jurusan maksimal 100 karakter.',
        ]);
    }
}

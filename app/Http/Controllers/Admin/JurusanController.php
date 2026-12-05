<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables; //yajra

// ==================== //admin //jurusan //yajra ====================
class JurusanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Jurusan::withCount('alumniProfiles')->select('jurusans.*');

            return DataTables::eloquent($query)
                ->addColumn('kode_badge', fn (Jurusan $jurusan) => '<span class="nm-badge font-mono font-bold '.e($jurusan->warnaKelas()).'">'.e($jurusan->kode).'</span>')
                ->filterColumn('kode_badge', fn ($q, $keyword) => $q->where('kode', 'like', "%{$keyword}%"))
                ->orderColumn('kode_badge', fn ($q, $order) => $q->orderBy('kode', $order))
                ->editColumn('nama', fn (Jurusan $jurusan) => '<span class="font-bold text-[var(--nm-text)]">'.e($jurusan->nama).'</span>')
                ->addColumn('jumlah_alumni', fn (Jurusan $jurusan) => '<span class="font-mono text-xs text-[var(--nm-text-soft)]">'.$jurusan->alumni_profiles_count.' alumni</span>')
                ->orderColumn('jumlah_alumni', fn ($q, $order) => $q->orderBy('alumni_profiles_count', $order))
                ->addColumn('aksi', function (Jurusan $jurusan) {
                    $editUrl = e(route('admin.jurusan.edit', $jurusan));
                    $deletePayload = e(json_encode([
                        'action' => route('admin.jurusan.destroy', $jurusan),
                        'label' => 'jurusan '.$jurusan->nama,
                    ], JSON_HEX_APOS | JSON_HEX_QUOT));

                    return '<div class="flex items-center gap-2">'
                        .'<a href="'.$editUrl.'" class="nm-btn min-h-[34px] px-3 py-1 text-xs nm-btn-secondary">Edit</a>'
                        .'<button type="button" onclick="window.dispatchEvent(new CustomEvent(\'open-delete-modal\', { detail: '.$deletePayload.' }))" class="nm-btn min-h-[34px] px-3 py-1 text-xs nm-btn-danger">Hapus</button>'
                        .'</div>';
                })
                ->rawColumns(['kode_badge', 'nama', 'jumlah_alumni', 'aksi'])
                ->toJson();
        }

        return view('admin.jurusan.index');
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

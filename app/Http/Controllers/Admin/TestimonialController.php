<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// ==================== //admin //testimoni //search ====================
class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['semua', 'pending', 'approved', 'rejected'], true)
            ? $request->query('status')
            : 'semua';
        $cari = trim((string) $request->query('cari', ''));
        $urut = in_array($request->query('urut'), ['created_at', 'judul', 'status'], true) ? $request->query('urut') : 'created_at';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $testimonials = Testimonial::with(['user.alumniProfile.jurusan'])
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->when($cari !== '', fn ($q) => $q->where(fn ($sub) => $sub
                ->where('judul', 'like', "%{$cari}%")
                ->orWhere('isi', 'like', "%{$cari}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$cari}%"))))
            ->orderBy($urut, $arah)
            ->paginate(12)
            ->withQueryString();

        return view('admin.testimonial.index', compact('testimonials', 'status', 'cari', 'urut', 'arah'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);

        $testimonial->update(['status' => $validated['status']]);

        return back()->with('success', $validated['status'] === 'approved'
            ? 'Testimoni disetujui dan tampil di beranda.'
            : 'Testimoni ditolak.');
    }
}

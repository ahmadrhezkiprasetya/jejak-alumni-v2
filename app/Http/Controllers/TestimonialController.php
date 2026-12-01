<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

// ==================== //testimoni ====================
class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $myTestimonials = $request->user()->testimonials()->latest()->get();
        $approvedTestimonials = Testimonial::with(['user.alumniProfile.jurusan'])
            ->approved()
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('testimonials.index', compact('myTestimonials', 'approvedTestimonials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:100'],
            'isi' => ['required', 'string', 'min:30', 'max:800'],
        ], [
            'judul.required' => 'Judul testimoni wajib diisi.',
            'judul.max' => 'Judul testimoni maksimal 100 karakter.',
            'isi.required' => 'Isi testimoni wajib diisi.',
            'isi.min' => 'Isi testimoni minimal 30 karakter agar bermakna.',
            'isi.max' => 'Isi testimoni maksimal 800 karakter.',
        ]);

        $request->user()->testimonials()->create([
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'status' => 'pending',
        ]);

        return redirect()->route('testimonials.index')
            ->with('success', 'Testimoni terkirim dan menunggu persetujuan admin sebelum tampil di beranda.');
    }
}

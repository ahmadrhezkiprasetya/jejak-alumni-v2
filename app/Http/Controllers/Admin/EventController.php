<?php

namespace App\Http\Controllers\Admin;

use App\Exports\EventParticipantsExport;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

// ==================== //admin //event //search ====================
class EventController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari', ''));
        $waktu = in_array($request->query('waktu'), ['semua', 'mendatang', 'selesai'], true) ? $request->query('waktu') : 'semua';
        $urut = in_array($request->query('urut'), ['tanggal_mulai', 'judul', 'created_at'], true) ? $request->query('urut') : 'tanggal_mulai';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';

        $events = Event::withCount('activeRegistrations')
            ->cari($cari)
            ->waktu($waktu)
            ->orderBy($urut, $arah)
            ->paginate(10)
            ->withQueryString();

        return view('admin.event.index', compact('events', 'cari', 'waktu', 'urut', 'arah'));
    }

    public function create()
    {
        return view('admin.event.form', ['event' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateEvent($request, false);
        $slug = Str::slug($validated['judul']);
        if (Event::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(5));
        }

        Event::create([
            'created_by' => $request->user()->id,
            'slug' => $slug,
            'poster' => $request->hasFile('poster') ? $request->file('poster')->store('posters', 'public') : null,
            ...$this->eventPayload($validated),
        ]);

        return redirect()->route('admin.event.index')->with('success', 'Event alumni berhasil dibuat.');
    }

    public function show(Event $event)
    {
        $event->loadCount('activeRegistrations');
        $registrations = $event->registrations()->with(['user.alumniProfile.jurusan'])->latest()->get();

        return view('admin.event.show', compact('event', 'registrations'));
    }

    public function edit(Event $event)
    {
        return view('admin.event.form', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $this->validateEvent($request, true);
        $posterPath = $event->poster;

        if ($request->hasFile('poster')) {
            if ($posterPath && Storage::disk('public')->exists($posterPath)) {
                Storage::disk('public')->delete($posterPath);
            }
            $posterPath = $request->file('poster')->store('posters', 'public');
        }

        $event->update([...$this->eventPayload($validated), 'poster' => $posterPath]);

        return redirect()->route('admin.event.show', $event)->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $poster = $event->poster;
        DB::transaction(function () use ($event) {
            $event->registrations()->delete();
            $event->delete();
        });

        if ($poster && Storage::disk('public')->exists($poster)) {
            Storage::disk('public')->delete($poster);
        }

        return redirect()->route('admin.event.index')
            ->with('success', 'Event beserta seluruh daftar pesertanya telah dihapus.');
    }

    public function updateAttendance(Request $request, Event $event, EventRegistration $registration)
    {
        if ($registration->event_id !== $event->id) {
            abort(404);
        }

        $validated = $request->validate([
            'status_kehadiran' => ['required', Rule::in(['terdaftar', 'hadir', 'batal'])],
        ]);

        $registration->update(['status_kehadiran' => $validated['status_kehadiran']]);

        return back()->with('success', 'Status kehadiran '.$registration->user->name.' diperbarui menjadi '.$validated['status_kehadiran'].'.');
    }

    // ==================== //export ====================
    public function exportPeserta(Event $event, string $format)
    {
        $slugNama = 'peserta-'.$event->slug.'-'.now()->format('Ymd');

        if ($format === 'excel') {
            return Excel::download(new EventParticipantsExport($event), $slugNama.'.xlsx');
        }

        if ($format === 'pdf') {
            $registrations = $event->registrations()->with(['user.alumniProfile.jurusan'])->orderBy('id')->get();
            $pdf = Pdf::loadView('admin.event.peserta-pdf', [
                'event' => $event,
                'registrations' => $registrations,
                'tanggalCetak' => now()->translatedFormat('d F Y, H:i').' WIB',
            ])->setPaper('a4', 'portrait');

            return $pdf->download($slugNama.'.pdf');
        }

        abort(404);
    }

    // ==================== //checkin //qrcode ====================
    public function checkin(string $kode_tiket)
    {
        $registration = EventRegistration::with(['event', 'user.alumniProfile.jurusan'])
            ->where('kode_tiket', $kode_tiket)
            ->firstOrFail();

        $sudahHadirSebelumnya = $registration->status_kehadiran === 'hadir';
        $dibatalkan = $registration->status_kehadiran === 'batal';

        if (! $dibatalkan && ! $sudahHadirSebelumnya) {
            $registration->update(['status_kehadiran' => 'hadir']);
        }

        return view('admin.event.checkin', compact('registration', 'sudahHadirSebelumnya', 'dibatalkan'));
    }

    private function eventPayload(array $validated): array
    {
        return [
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'lokasi' => $validated['lokasi'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'kuota' => $validated['kuota'] ?? null,
        ];
    }

    private function validateEvent(Request $request, bool $isUpdate): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tanggal_mulai' => $isUpdate ? ['required', 'date'] : ['required', 'date', 'after:now'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul.required' => 'Judul event wajib diisi.',
            'judul.max' => 'Judul event maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi event wajib diisi.',
            'lokasi.required' => 'Lokasi pelaksanaan wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal dan jam mulai wajib diisi.',
            'tanggal_mulai.after' => 'Tanggal mulai harus setelah waktu sekarang.',
            'kuota.integer' => 'Kuota harus berupa angka bulat.',
            'kuota.min' => 'Kuota minimal 1 peserta.',
            'poster.image' => 'Poster harus berupa file gambar.',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
        ]);
    }
}

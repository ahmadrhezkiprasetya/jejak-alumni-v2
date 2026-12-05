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
use Yajra\DataTables\Facades\DataTables; //yajra

// ==================== //admin //event //yajra ====================
class EventController extends Controller
{
    public function index(Request $request)
    {
        $waktu = in_array($request->query('waktu'), ['semua', 'mendatang', 'selesai'], true) ? $request->query('waktu') : 'semua';

        if ($request->ajax()) {
            $query = Event::withCount('activeRegistrations')
                ->select('events.*')
                ->waktu($waktu);

            return DataTables::eloquent($query)
                ->addColumn('event_info', function (Event $event) {
                    return '<a href="'.e(route('admin.event.show', $event)).'" class="font-bold text-[var(--nm-text)] hover:text-[var(--nm-primary)] transition-colors">'.e($event->judul).'</a>'
                        .'<div class="text-xs text-[var(--nm-text-muted)]">'.e($event->lokasi).'</div>';
                })
                ->filterColumn('event_info', function ($q, $keyword) {
                    $q->where(fn ($sub) => $sub->where('judul', 'like', "%{$keyword}%")->orWhere('lokasi', 'like', "%{$keyword}%"));
                })
                ->orderColumn('event_info', fn ($q, $order) => $q->orderBy('judul', $order))
                ->addColumn('jadwal', function (Event $event) {
                    $status = $event->tanggal_mulai->isPast() ? 'Selesai' : 'Mendatang';

                    return '<div class="font-mono text-xs text-[var(--nm-text)]">'.e($event->tanggal_mulai->translatedFormat('d M Y, H:i')).'</div>'
                        .'<span class="text-xs text-[var(--nm-text-muted)]">'.$status.'</span>';
                })
                ->orderColumn('jadwal', fn ($q, $order) => $q->orderBy('tanggal_mulai', $order))
                ->addColumn('peserta_kuota', fn (Event $event) => '<span class="font-mono text-xs font-semibold text-[var(--nm-text)]">'.$event->active_registrations_count.' / '.($event->kuota ?? 'Tanpa batas').'</span>')
                ->orderColumn('peserta_kuota', fn ($q, $order) => $q->orderBy('active_registrations_count', $order))
                ->addColumn('aksi', function (Event $event) {
                    $showUrl = e(route('admin.event.show', $event));
                    $editUrl = e(route('admin.event.edit', $event));
                    $deletePayload = e(json_encode([
                        'action' => route('admin.event.destroy', $event),
                        'label' => 'event '.$event->judul,
                    ], JSON_HEX_APOS | JSON_HEX_QUOT));

                    return '<div class="flex flex-wrap items-center gap-2">'
                        .'<a href="'.$showUrl.'" class="nm-btn min-h-[34px] px-3 py-1 text-xs nm-btn-success">Peserta</a>'
                        .'<a href="'.$editUrl.'" class="nm-btn min-h-[34px] px-3 py-1 text-xs nm-btn-secondary">Edit</a>'
                        .'<button type="button" onclick="window.dispatchEvent(new CustomEvent(\'open-delete-modal\', { detail: '.$deletePayload.' }))" class="nm-btn min-h-[34px] px-3 py-1 text-xs nm-btn-danger">Hapus</button>'
                        .'</div>';
                })
                ->rawColumns(['event_info', 'jadwal', 'peserta_kuota', 'aksi'])
                ->toJson();
        }

        return view('admin.event.index', compact('waktu'));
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

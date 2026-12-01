<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EventController extends Controller
{
    // ==================== //event //search ====================
    public function index(Request $request)
    {
        $waktu = $request->query('waktu') === 'selesai' ? 'selesai' : 'mendatang';
        $cari = trim((string) $request->query('cari', ''));

        $events = Event::withCount('activeRegistrations')
            ->waktu($waktu)
            ->cari($cari)
            ->orderBy('tanggal_mulai', $waktu === 'selesai' ? 'desc' : 'asc')
            ->paginate(9)
            ->withQueryString();

        $myRegistrations = $request->user()
            ->eventRegistrations()
            ->where('status_kehadiran', '!=', 'batal')
            ->get()
            ->keyBy('event_id');

        return view('events.index', compact('events', 'waktu', 'cari', 'myRegistrations'));
    }

    public function show(Request $request, Event $event)
    {
        $event->loadCount('activeRegistrations');

        $registration = $event->registrations()
            ->where('user_id', $request->user()->id)
            ->where('status_kehadiran', '!=', 'batal')
            ->first();

        return view('events.show', compact('event', 'registration'));
    }

    // ==================== //event //pendaftaran ====================
    public function register(Request $request, Event $event)
    {
        if ($event->tanggal_mulai->isPast()) {
            return back()->with('error', 'Pendaftaran ditutup karena event sudah berlalu.');
        }

        $hasil = DB::transaction(function () use ($request, $event) {
            $lockedEvent = Event::whereKey($event->id)->lockForUpdate()->firstOrFail();

            $existing = EventRegistration::where('event_id', $lockedEvent->id)
                ->where('user_id', $request->user()->id)
                ->first();

            if ($existing && $existing->status_kehadiran !== 'batal') {
                return 'already';
            }

            if ($lockedEvent->isFull()) {
                return 'full';
            }

            EventRegistration::updateOrCreate(
                ['event_id' => $lockedEvent->id, 'user_id' => $request->user()->id],
                ['kode_tiket' => 'JJK-'.strtoupper(Str::random(8)), 'status_kehadiran' => 'terdaftar']
            );

            return 'created';
        });

        return match ($hasil) {
            'already' => redirect()->route('events.show', $event)->with('info', 'Kamu sudah terdaftar di event ini.'),
            'full' => back()->with('error', 'Kuota penuh, pendaftaran tidak dapat diproses.'),
            default => redirect()->route('events.show', $event)->with('success', 'Pendaftaran event berhasil! Tiket QR kamu sudah diterbitkan.'),
        };
    }

    public function cancel(Request $request, Event $event)
    {
        if ($event->tanggal_mulai->isPast()) {
            return back()->with('error', 'Tidak dapat membatalkan pendaftaran pada event yang sudah selesai.');
        }

        $registration = EventRegistration::where('event_id', $event->id)
            ->where('user_id', $request->user()->id)
            ->where('status_kehadiran', 'terdaftar')
            ->first();

        if (! $registration) {
            return back()->with('error', 'Data pendaftaran aktif tidak ditemukan.');
        }

        $registration->update(['status_kehadiran' => 'batal']);

        return redirect()->route('events.show', $event)->with('success', 'Pendaftaran event berhasil dibatalkan.');
    }

    // ==================== //tiket //qrcode ====================
    public function ticket(Request $request, EventRegistration $registration)
    {
        if ($registration->user_id !== $request->user()->id) {
            abort(403, 'Tiket ini bukan milik akun Anda.');
        }

        if ($registration->status_kehadiran === 'batal') {
            abort(404);
        }

        $registration->load(['event', 'user.alumniProfile.jurusan']);
        $checkinUrl = route('admin.checkin', $registration->kode_tiket);
        $qrSvg = QrCode::size(180)->margin(1)->generate($checkinUrl);

        return view('events.ticket', compact('registration', 'qrSvg', 'checkinUrl'));
    }
}

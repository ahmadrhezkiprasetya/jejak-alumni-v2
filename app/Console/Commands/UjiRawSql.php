<?php

namespace App\Console\Commands;

use App\Models\AlumniProfile;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\Jurusan;
use App\Models\User;
use App\Models\VerificationLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

//sql
class UjiRawSql extends Command
{
    protected $signature = 'uji:raw-sql';

    protected $description = 'Uji kesesuaian hasil antara 5 proses ORM Eloquent dan raw SQL berparameter binding';

    public function handle(): int
    {
        $semuaSama = true;

        $this->info('Uji Perbandingan ORM Eloquent vs Raw SQL (Jejak Alumni)');
        $this->newLine();

        // proses 1: ORM tanpa relasi (pencarian jurusan)
        $pola = '%a%';
        $orm1 = Jurusan::where('kode', 'like', $pola)
            ->orWhere('nama', 'like', $pola)
            ->orderBy('kode', 'asc')
            ->get(['id', 'kode', 'nama'])
            ->map(fn ($j) => [
                'id' => (int) $j->id,
                'kode' => (string) $j->kode,
                'nama' => (string) $j->nama,
            ])
            ->values()
            ->all();

        $raw1 = collect(DB::select(
            'SELECT id, kode, nama FROM jurusans WHERE kode LIKE ? OR nama LIKE ? ORDER BY kode ASC',
            [$pola, $pola]
        ))->map(fn ($r) => [
            'id' => (int) $r->id,
            'kode' => (string) $r->kode,
            'nama' => (string) $r->nama,
        ])->values()->all();

        $semuaSama = $this->laporkanHasil('1. Daftar Jurusan (tanpa relasi)', $orm1, $raw1) && $semuaSama;

        // proses 2: ORM dengan relasi (direktori alumni verified berstatus Bekerja)
        $orm2 = AlumniProfile::with(['user', 'jurusan'])
            ->where('status_verifikasi', 'verified')
            ->where('status_saat_ini', 'Bekerja')
            ->orderBy('angkatan', 'desc')
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($p) => [
                'id' => (int) $p->id,
                'nama_alumni' => (string) $p->user->name,
                'kode_jurusan' => (string) $p->jurusan->kode,
                'angkatan' => (int) $p->angkatan,
                'status_saat_ini' => (string) $p->status_saat_ini,
                'nama_instansi' => (string) ($p->nama_instansi ?? ''),
            ])
            ->values()
            ->all();

        $raw2 = collect(DB::select(
            'SELECT alumni_profiles.id, users.name AS nama_alumni, jurusans.kode AS kode_jurusan, alumni_profiles.angkatan, alumni_profiles.status_saat_ini, COALESCE(alumni_profiles.nama_instansi, "") AS nama_instansi FROM alumni_profiles INNER JOIN users ON users.id = alumni_profiles.user_id INNER JOIN jurusans ON jurusans.id = alumni_profiles.jurusan_id WHERE alumni_profiles.status_verifikasi = ? AND alumni_profiles.status_saat_ini = ? ORDER BY alumni_profiles.angkatan DESC, alumni_profiles.id ASC',
            ['verified', 'Bekerja']
        ))->map(fn ($r) => [
            'id' => (int) $r->id,
            'nama_alumni' => (string) $r->nama_alumni,
            'kode_jurusan' => (string) $r->kode_jurusan,
            'angkatan' => (int) $r->angkatan,
            'status_saat_ini' => (string) $r->status_saat_ini,
            'nama_instansi' => (string) $r->nama_instansi,
        ])->values()->all();

        $semuaSama = $this->laporkanHasil('2. Direktori Alumni (JOIN users & jurusans)', $orm2, $raw2) && $semuaSama;

        // proses 3: ORM dengan relasi (daftar peserta sebuah event)
        $event = Event::orderBy('id')->firstOrFail();
        $orm3 = EventRegistration::with(['event', 'user.alumniProfile.jurusan'])
            ->where('event_id', $event->id)
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn ($reg) => [
                'id' => (int) $reg->id,
                'kode_tiket' => (string) $reg->kode_tiket,
                'nama_event' => (string) $reg->event->judul,
                'nama_peserta' => (string) $reg->user->name,
                'kode_jurusan' => (string) ($reg->user->alumniProfile?->jurusan?->kode ?? ''),
                'angkatan' => (int) ($reg->user->alumniProfile?->angkatan ?? 0),
                'status_kehadiran' => (string) $reg->status_kehadiran,
            ])
            ->values()
            ->all();

        $raw3 = collect(DB::select(
            'SELECT event_registrations.id, event_registrations.kode_tiket, events.judul AS nama_event, users.name AS nama_peserta, COALESCE(jurusans.kode, "") AS kode_jurusan, COALESCE(alumni_profiles.angkatan, 0) AS angkatan, event_registrations.status_kehadiran FROM event_registrations INNER JOIN events ON events.id = event_registrations.event_id INNER JOIN users ON users.id = event_registrations.user_id LEFT JOIN alumni_profiles ON alumni_profiles.user_id = users.id LEFT JOIN jurusans ON jurusans.id = alumni_profiles.jurusan_id WHERE event_registrations.event_id = ? ORDER BY event_registrations.id ASC',
            [$event->id]
        ))->map(fn ($r) => [
            'id' => (int) $r->id,
            'kode_tiket' => (string) $r->kode_tiket,
            'nama_event' => (string) $r->nama_event,
            'nama_peserta' => (string) $r->nama_peserta,
            'kode_jurusan' => (string) $r->kode_jurusan,
            'angkatan' => (int) $r->angkatan,
            'status_kehadiran' => (string) $r->status_kehadiran,
        ])->values()->all();

        $semuaSama = $this->laporkanHasil('3. Peserta Event (JOIN event_registrations, events, users)', $orm3, $raw3) && $semuaSama;

        // proses 4: Transaction (uji pada data pending lalu rollback agar seeder tetap bersih)
        $target = AlumniProfile::where('status_verifikasi', 'pending')->orderBy('id')->firstOrFail();
        $admin = User::where('role', 'admin')->orderBy('id')->firstOrFail();
        $waktuUji = now()->format('Y-m-d H:i:s');
        $catatanUji = 'Verifikasi uji komparasi ORM vs Raw SQL';

        DB::beginTransaction();
        $target->update([
            'status_verifikasi' => 'verified',
            'catatan_verifikasi' => $catatanUji,
            'verified_at' => $waktuUji,
        ]);
        $logOrm = VerificationLog::create([
            'alumni_profile_id' => $target->id,
            'admin_id' => $admin->id,
            'aksi' => 'verified',
            'catatan' => $catatanUji,
        ]);
        $orm4 = [[
            'alumni_profile_id' => (int) $target->id,
            'status_verifikasi' => (string) $target->fresh()->status_verifikasi,
            'catatan_verifikasi' => (string) $target->fresh()->catatan_verifikasi,
            'log_aksi' => (string) $logOrm->aksi,
            'admin_id' => (int) $logOrm->admin_id,
        ]];
        DB::rollBack();

        DB::statement('START TRANSACTION');
        DB::update(
            'UPDATE alumni_profiles SET status_verifikasi = ?, catatan_verifikasi = ?, verified_at = ?, updated_at = ? WHERE id = ?',
            ['verified', $catatanUji, $waktuUji, $waktuUji, $target->id]
        );
        DB::insert(
            'INSERT INTO verification_logs (alumni_profile_id, admin_id, aksi, catatan, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)',
            [$target->id, $admin->id, 'verified', $catatanUji, $waktuUji, $waktuUji]
        );
        $raw4 = collect(DB::select(
            'SELECT p.id AS alumni_profile_id, p.status_verifikasi, p.catatan_verifikasi, l.aksi AS log_aksi, l.admin_id FROM alumni_profiles p INNER JOIN verification_logs l ON l.alumni_profile_id = p.id WHERE p.id = ? ORDER BY l.id DESC LIMIT 1',
            [$target->id]
        ))->map(fn ($r) => [
            'alumni_profile_id' => (int) $r->alumni_profile_id,
            'status_verifikasi' => (string) $r->status_verifikasi,
            'catatan_verifikasi' => (string) $r->catatan_verifikasi,
            'log_aksi' => (string) $r->log_aksi,
            'admin_id' => (int) $r->admin_id,
        ])->values()->all();
        DB::statement('ROLLBACK');

        $semuaSama = $this->laporkanHasil('4. Verifikasi Alumni (Transaction + Rollback)', $orm4, $raw4) && $semuaSama;

        // proses 5: Agregasi kompleks (COUNT, GROUP BY, HAVING per jurusan)
        $minimalAlumni = 1;
        $orm5 = Jurusan::query()
            ->join('alumni_profiles', 'jurusans.id', '=', 'alumni_profiles.jurusan_id')
            ->select('jurusans.kode', 'jurusans.nama')
            ->selectRaw('COUNT(alumni_profiles.id) as alumni_profiles_count')
            ->groupBy('jurusans.id', 'jurusans.kode', 'jurusans.nama')
            ->havingRaw('COUNT(alumni_profiles.id) >= ?', [$minimalAlumni])
            ->orderBy('jurusans.kode', 'asc')
            ->get()
            ->map(fn ($row) => [
                'kode' => (string) $row->kode,
                'nama' => (string) $row->nama,
                'alumni_profiles_count' => (int) $row->alumni_profiles_count,
            ])
            ->values()
            ->all();

        $raw5 = collect(DB::select(
            'SELECT jurusans.kode, jurusans.nama, COUNT(alumni_profiles.id) AS alumni_profiles_count FROM jurusans INNER JOIN alumni_profiles ON alumni_profiles.jurusan_id = jurusans.id GROUP BY jurusans.id, jurusans.kode, jurusans.nama HAVING COUNT(alumni_profiles.id) >= ? ORDER BY jurusans.kode ASC',
            [$minimalAlumni]
        ))->map(fn ($r) => [
            'kode' => (string) $r->kode,
            'nama' => (string) $r->nama,
            'alumni_profiles_count' => (int) $r->alumni_profiles_count,
        ])->values()->all();

        $semuaSama = $this->laporkanHasil('5. Statistik Jurusan (JOIN, COUNT, GROUP BY, HAVING)', $orm5, $raw5) && $semuaSama;

        $this->newLine();
        if (! $semuaSama) {
            $this->error('Ada proses yang hasilnya berbeda antara ORM dan Raw SQL.');

            return self::FAILURE;
        }

        $this->info('Semua 5 proses menghasilkan data SAMA antara ORM dan Raw SQL.');

        return self::SUCCESS;
    }

    // bandingkan larik hasil ORM dan Raw SQL lalu tampilkan ringkasannya di terminal
    private function laporkanHasil(string $judul, array $ormRows, array $rawRows): bool
    {
        $sama = $ormRows === $rawRows;
        $status = $sama ? 'SAMA' : 'BEDA';

        $this->line(sprintf(
            '[%s] %s | ORM: %d baris | Raw SQL: %d baris',
            $status,
            $judul,
            count($ormRows),
            count($rawRows)
        ));

        foreach (array_slice($rawRows, 0, 3) as $idx => $row) {
            $this->line('   Baris '.($idx + 1).': '.json_encode($row, JSON_UNESCAPED_UNICODE));
        }

        return $sama;
    }
}

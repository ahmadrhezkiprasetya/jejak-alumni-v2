-- Proses 3: ORM dengan relasi (JOIN event_registrations, events, users, alumni_profiles, jurusans)
-- Sumber: App\Http\Controllers\Admin\EventController@exportPeserta
SELECT
    event_registrations.id,
    event_registrations.kode_tiket,
    events.judul AS nama_event,
    users.name AS nama_peserta,
    jurusans.kode AS kode_jurusan,
    alumni_profiles.angkatan,
    event_registrations.status_kehadiran
FROM event_registrations
INNER JOIN events ON events.id = event_registrations.event_id
INNER JOIN users ON users.id = event_registrations.user_id
LEFT JOIN alumni_profiles ON alumni_profiles.user_id = users.id
LEFT JOIN jurusans ON jurusans.id = alumni_profiles.jurusan_id
WHERE event_registrations.event_id = ?
ORDER BY event_registrations.id ASC;

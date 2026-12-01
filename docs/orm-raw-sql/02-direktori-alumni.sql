-- Proses 2: ORM dengan relasi (INNER JOIN alumni_profiles -> users dan jurusans)
-- Sumber: App\Http\Controllers\DirectoryController@index
SELECT
    alumni_profiles.id,
    users.name AS nama_alumni,
    jurusans.kode AS kode_jurusan,
    alumni_profiles.angkatan,
    alumni_profiles.status_saat_ini,
    alumni_profiles.nama_instansi
FROM alumni_profiles
INNER JOIN users ON users.id = alumni_profiles.user_id
INNER JOIN jurusans ON jurusans.id = alumni_profiles.jurusan_id
WHERE alumni_profiles.status_verifikasi = ?
  AND alumni_profiles.status_saat_ini = ?
ORDER BY alumni_profiles.angkatan DESC, alumni_profiles.id ASC;

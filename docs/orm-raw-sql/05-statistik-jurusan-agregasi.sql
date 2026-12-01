-- Proses 5: ORM agregasi kompleks (JOIN, COUNT, GROUP BY, HAVING dengan binding)
-- Sumber: App\Http\Controllers\Admin\DashboardController@index
SELECT
    jurusans.kode,
    jurusans.nama,
    COUNT(alumni_profiles.id) AS alumni_profiles_count
FROM jurusans
INNER JOIN alumni_profiles ON alumni_profiles.jurusan_id = jurusans.id
GROUP BY jurusans.id, jurusans.kode, jurusans.nama
HAVING COUNT(alumni_profiles.id) >= ?
ORDER BY jurusans.kode ASC;

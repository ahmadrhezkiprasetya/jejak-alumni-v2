-- Proses 1: ORM tanpa relasi (satu tabel: jurusans)
-- Sumber: App\Http\Controllers\Admin\JurusanController@index
SELECT
    id,
    kode,
    nama
FROM jurusans
WHERE kode LIKE ?
   OR nama LIKE ?
ORDER BY kode ASC;

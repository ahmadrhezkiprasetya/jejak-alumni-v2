-- Proses 4: ORM dengan database transaction (update alumni_profiles dan insert verification_logs)
-- Sumber: App\Http\Controllers\Admin\VerificationController@approve
START TRANSACTION;

UPDATE alumni_profiles
SET status_verifikasi = ?,
    catatan_verifikasi = ?,
    verified_at = ?,
    updated_at = ?
WHERE id = ?;

INSERT INTO verification_logs (
    alumni_profile_id,
    admin_id,
    aksi,
    catatan,
    created_at,
    updated_at
)
VALUES (?, ?, ?, ?, ?, ?);

-- Gunakan COMMIT jika kedua query berhasil, atau ROLLBACK bila terjadi kegagalan
COMMIT;
-- ROLLBACK;

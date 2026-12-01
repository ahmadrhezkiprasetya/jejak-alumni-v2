<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

//seeder //testimoni
// mengisi 10 testimoni alumni (7 approved, 2 pending, 1 rejected)
class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $verifiedUsers = User::where('role', 'alumni')
            ->whereHas('alumniProfile', fn ($q) => $q->where('status_verifikasi', 'verified'))
            ->orderBy('id')
            ->get();

        $items = [
            [
                'judul' => 'Bekal Praktik Coding Sejak Bangku SMK Sangat Terasa',
                'isi' => 'Selama tiga tahun di jurusan PPLG, kami terbiasa mengerjakan proyek aplikasi nyata dari guru kejuruan. Pengalaman itu membuat saya percaya diri saat menjalani tes teknis pertama di industri.',
                'status' => 'approved',
            ],
            [
                'judul' => 'Jejaring Alumni Membuka Peluang Magang Pertama Saya',
                'isi' => 'Melalui informasi yang dibagikan kakak tingkat, saya berhasil lolos program magang sebelum wisuda kelulusan. Kini setelah dua tahun bekerja, saya senang bisa membantu adik kelas lewat portal ini.',
                'status' => 'approved',
            ],
            [
                'judul' => 'Disiplin Bengkel dan Lab Membentuk Mental Kerja',
                'isi' => 'Kebiasaan mencatat dokumentasi jaringan dan bekerja dalam tenggat waktu di sekolah terbawa sampai ke dunia kerja. Lingkungan sekolah yang suportif benar-benar mempersiapkan mental profesional.',
                'status' => 'approved',
            ],
            [
                'judul' => 'Dari Tugas Portofolio DKV Menjadi Studio Mandiri',
                'isi' => 'Awalnya proyek desain hanya tugas mata pelajaran produktif, tetapi bimbingan guru membuat kami berani menerima klien pertama. Sekarang Studio Aksara sudah berjalan tiga tahun bersama sesama alumni.',
                'status' => 'approved',
            ],
            [
                'judul' => 'Lulusan SMK Juga Bisa Bersaing di Kampus Negeri',
                'isi' => 'Banyak yang mengira lulusan SMK hanya langsung bekerja, padahal dasar logika dan praktik membuat saya cepat beradaptasi saat kuliah teknik. Forum alumni membantu saya menyiapkan jalur seleksi masuk.',
                'status' => 'approved',
            ],
            [
                'judul' => 'BKK Sekolah Aktif Mengawal Transisi Lulusan',
                'isi' => 'Pendataan tracer study melalui portal ini membuat kami tetap terhubung dengan wali kelas dan bursa kerja sekolah. Setiap info lowongan terverifikasi terasa jauh lebih terpercaya.',
                'status' => 'approved',
            ],
            [
                'judul' => 'Komunikasi Lintas Angkatan Jadi Jauh Lebih Rapi',
                'isi' => 'Sebelumnya info reuni dan lowongan selalu tenggelam di grup chat yang terpisah-pisah. Sekarang seluruh kabar kegiatan resmi sekolah bisa langsung dipantau dalam satu tempat.',
                'status' => 'approved',
            ],
            [
                'judul' => 'Pengalaman Kerja Pertama di Bidang Administrasi',
                'isi' => 'Materi korespondensi dan pengolahan arsip digital dari jurusan MPLB langsung saya terapkan di kantor. Semoga makin banyak perusahaan mitra yang membuka jalur khusus alumni.',
                'status' => 'pending',
            ],
            [
                'judul' => 'Semangat Berkembang Bersama Komunitas Pemasaran',
                'isi' => 'Kampanye pemasaran digital yang dulu diuji saat praktik lapangan ternyata sangat relevan dengan kebutuhan UMKM saat ini. Terima kasih atas ruang kolaborasi bagi para alumni muda.',
                'status' => 'pending',
            ],
            [
                'judul' => 'Komentar Singkat Tanpa Konteks',
                'isi' => 'Sekolah bagus banget pokoknya mantap sekali semua guru ramah dan teman seru.',
                'status' => 'rejected',
            ],
        ];

        foreach ($items as $idx => $item) {
            $user = $verifiedUsers[$idx % $verifiedUsers->count()];
            Testimonial::updateOrCreate(
                ['user_id' => $user->id, 'judul' => $item['judul']],
                ['isi' => $item['isi'], 'status' => $item['status']]
            );
        }
    }
}

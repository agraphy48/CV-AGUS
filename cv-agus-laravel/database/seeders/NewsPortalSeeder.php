<?php

namespace Database\Seeders;

use App\Models\NewsArticle;
use App\Models\NewsCategory;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsPortalSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Teknologi', 'slug' => 'teknologi', 'color' => '#0ea5e9'],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'color' => '#f59e0b'],
            ['name' => 'Penelitian', 'slug' => 'penelitian', 'color' => '#10b981'],
            ['name' => 'Pengabdian', 'slug' => 'pengabdian', 'color' => '#8b5cf6'],
            ['name' => 'Berita Kampus', 'slug' => 'berita-kampus', 'color' => '#ef4444'],
        ];

        foreach ($categories as $cat) {
            NewsCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $author = User::firstOrCreate(
            ['email' => 'agus@polsri.ac.id'],
            ['name' => 'Agus Setiawan', 'password' => bcrypt('admin123'), 'role' => 'admin']
        );

        $samples = [
            [
                'title' => 'POLSRI Kembangkan Sistem Informasi Akademik Terintegrasi',
                'slug' => 'polsri-sistem-informasi-akademik',
                'category' => 'teknologi',
                'excerpt' => 'Politeknik Negeri Sriwijaya meluncurkan portal akademik baru yang mengintegrasikan data perkuliahan, nilai, dan presensi.',
                'content' => "<p>Politeknik Negeri Sriwijaya (POLSRI) resmi meluncurkan Sistem Informasi Akademik Terintegrasi yang dirancang untuk menyatukan berbagai layanan akademik dalam satu platform.</p><p>Sistem ini dibangun dengan pendekatan modern menggunakan REST API dan arsitektur berbasis layanan, sehingga memudahkan integrasi antar modul seperti perkuliahan, penilaian, dan presensi.</p><h2>Fitur Utama</h2><p>Beberapa fitur andalan yang dihadirkan antara lain dashboard mahasiswa, portal dosen, manajemen jadwal, dan laporan akademik real-time.</p>",
            ],
            [
                'title' => 'Pelatihan Keamanan Siber untuk UMKM Kota Palembang',
                'slug' => 'pelatihan-keamanan-siber-umkm',
                'category' => 'pengabdian',
                'excerpt' => 'Dosen POLSRI mengadakan pelatihan keamanan siber bagi pelaku usaha mikro kecil dan menengah di Palembang.',
                'content' => "<p>Program pengabdian kepada masyarakat kembali digelar oleh tim dosen POLSRI dengan tema keamanan siber untuk kewirausahaan online.</p><p>Pelatihan ini menyasar pelaku UMKM yang mulai merambah penjualan daring, dengan materi tentang keamanan akun, pengenalan phising, dan praktik transaksi digital yang aman.</p>",
            ],
            [
                'title' => 'Mahasiswa D4 Manajemen Informatika Raih Juara Lomba Karya Tulis',
                'slug' => 'mahasiswa-d4-juara-karya-tulis',
                'category' => 'berita-kampus',
                'excerpt' => 'Prestasi membanggakan ditorehkan mahasiswa D4 Manajemen Informatika pada ajang lomba karya tulis tingkat nasional.',
                'content' => "<p>Tim mahasiswa Program Studi D4 Manajemen Informatika POLSRI berhasil meraih juara pada ajang lomba karya tulis ilmiah tingkat nasional yang diselenggarakan di Jakarta.</p><p>Karya tulis mereka mengangkat tema penerapan data mining untuk analisis perilaku konsumen, yang dinilai inovatif dan aplikatif oleh dewan juri.</p>",
            ],
        ];

        foreach ($samples as $idx => $sample) {
            NewsArticle::updateOrCreate(
                ['slug' => $sample['slug']],
                [
                    'title' => $sample['title'],
                    'excerpt' => $sample['excerpt'],
                    'content' => $sample['content'],
                    'category_id' => NewsCategory::where('slug', $sample['category'])->value('id'),
                    'author_id' => $author->id,
                    'status' => 'published',
                    'meta_title' => $sample['title'],
                    'meta_description' => $sample['excerpt'],
                    'published_at' => now()->subHours($idx),
                ]
            );
        }
    }
}

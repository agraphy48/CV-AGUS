<?php

namespace Database\Seeders;

use App\Models\WorkExperience;
use App\Models\Project;
use Illuminate\Database\Seeder;

class PortofolioProfesionalSeeder extends Seeder
{
    public function run(): void
    {
        $workExperiences = [
            [
                'position' => 'Dosen Tetap (Lektor)',
                'company' => 'Politeknik Negeri Sriwijaya (POLSRI)',
                'location' => 'Palembang, Sumatera Selatan',
                'start_date' => '2019',
                'end_date' => 'Sekarang',
                'is_current' => true,
                'type' => 'Pendidikan',
                'description' => 'Mengampu mata kuliah pemrograman web, manajemen database, dan data mining untuk program D3 & D4 Manajemen Informatika.',
                'achievements' => [
                    'Penulis modul ajar & kurikulum vokasi berbasis proyek industri',
                    'Pembimbing riset terapan mahasiswa di bidang sistem informasi',
                    'Aktif pada tridharma: pengajaran, penelitian, dan PkM',
                ],
                'icon' => 'GraduationCap',
            ],
            [
                'position' => 'Software Engineer / Web Developer',
                'company' => 'CV. Teknologi Informasi Nusantara',
                'location' => 'Palembang, Sumatera Selatan',
                'start_date' => '2016',
                'end_date' => '2019',
                'is_current' => false,
                'type' => 'Profesional',
                'description' => 'Pengembangan sistem informasi dan aplikasi web untuk instansi pemerintahan serta usaha mikro kecil dan menengah (UMKM).',
                'achievements' => [
                    'Merancang & mengembangkan sistem informasi terintegrasi',
                    'Optimasi arsitektur basis data untuk performa aplikasi',
                    'Mengelola siklus pengembangan dari analisis kebutuhan hingga deployment',
                ],
                'icon' => 'Code',
            ],
            [
                'position' => 'IT Consultant / Freelance',
                'company' => 'Proyek Mandiri & Mitra Swasta',
                'location' => 'Sumatera Selatan',
                'start_date' => '2015',
                'end_date' => '2019',
                'is_current' => false,
                'type' => 'Profesional',
                'description' => 'Konsultasi dan implementasi teknologi informasi untuk perusahaan, koperasi, dan instansi pendidikan.',
                'achievements' => [
                    'Implementasi sistem penjualan & inventori berbasis web',
                    'Pelatihan digitalisasi administrasi bagi pelaku UMKM',
                    'Audit & perbaikan infrastruktur jaringan sederhana',
                ],
                'icon' => 'Briefcase',
            ],
        ];

        foreach ($workExperiences as $data) {
            WorkExperience::updateOrCreate(
                ['position' => $data['position'], 'company' => $data['company']],
                $data
            );
        }

        $projects = [
            [
                'title' => 'Sistem Informasi Akademik Terintegrasi',
                'client' => 'Politeknik Negeri Sriwijaya',
                'year' => '2024',
                'category' => 'Sistem Informasi',
                'status' => 'Selesai',
                'description' => 'Pengembangan portal akademik untuk pengelolaan data perkuliahan, nilai, dan presensi yang terintegrasi dengan basis data kampus.',
                'tech_stack' => ['Laravel', 'MySQL', 'React', 'REST API'],
                'link' => 'https://polsri.ac.id',
                'sort_order' => 1,
            ],
            [
                'title' => 'Aplikasi Point of Sale & Inventori UMKM',
                'client' => 'UMKM Mitra Binaan',
                'year' => '2023',
                'category' => 'Aplikasi Bisnis',
                'status' => 'Selesai',
                'description' => 'Aplikasi kasir dan manajemen stok untuk pelaku usaha kecil dengan laporan penjualan real-time dan manajemen produk.',
                'tech_stack' => ['PHP', 'MySQL', 'Bootstrap', 'Chart.js'],
                'link' => 'https://polsri.ac.id',
                'sort_order' => 2,
            ],
            [
                'title' => 'Sistem Monitoring Data Statistik Daerah',
                'client' => 'Dinas Instansi Pemerintah',
                'year' => '2022',
                'category' => 'Data & Analitik',
                'status' => 'Selesai',
                'description' => 'Platform visualisasi dan monitoring data statistik dengan fitur dashboard analitik untuk mendukung pengambilan keputusan.',
                'tech_stack' => ['React', 'Node.js', 'MongoDB', 'D3.js'],
                'link' => 'https://polsri.ac.id',
                'sort_order' => 3,
            ],
            [
                'title' => 'Digitalisasi Administrasi Koperasi',
                'client' => 'Koperasi Sekunder',
                'year' => '2021',
                'category' => 'Aplikasi Bisnis',
                'status' => 'Selesai',
                'description' => 'Sistem pengelolaan simpan pinjam dan keanggotaan koperasi berbasis web dengan laporan keuangan otomatis.',
                'tech_stack' => ['Laravel', 'MySQL', 'Tailwind CSS'],
                'link' => 'https://polsri.ac.id',
                'sort_order' => 4,
            ],
        ];

        foreach ($projects as $data) {
            Project::updateOrCreate(
                ['title' => $data['title']],
                $data
            );
        }
    }
}

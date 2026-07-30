<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\Course;
use App\Models\Publication;
use App\Models\BookHki;
use App\Models\PkmProject;
use App\Models\Certification;
use App\Models\Award;
use App\Models\Organization;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::firstOrCreate(
            ['email' => 'admin@polsri.ac.id'],
            [
                'name' => 'Agus Setiawan',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );

        // Create profile
        Profile::firstOrCreate(
            ['email' => 'agus.setiawan@polsri.ac.id'],
            [
                'name' => 'Agus Setiawan',
                'degree' => 'M.Kom.',
                'title' => 'Dosen Tetap Program Studi Manajemen Informatika',
                'institution' => 'Politeknik Negeri Sriwijaya (POLSRI)',
                'department' => 'Jurusan Manajemen Informatika',
                'study_program' => 'D3 & D4 Manajemen Informatika',
                'nidn' => '0012088801',
                'nip' => '198808122019031012',
                'functional_rank' => 'Lektor',
                'kum_points' => 200,
                'employment_status' => 'PNS Kemendikbudristek',
                'email' => 'agus.setiawan@polsri.ac.id',
                'office_location' => 'Gedung Manajemen Informatika Lt. 2, Kampus POLSRI Bukit Besar, Jl. Srijaya Negara, Bukit Lama, Kec. Ilir Barat I, Kota Palembang, Sumatera Selatan 30139',
                'bio' => 'Dosen tetap Program Studi Manajemen Informatika, Politeknik Negeri Sriwijaya (Polsri). Fokus riset pada pengembangan sistem informasi terintegrasi, optimasi arsitektur basis data, dan analitika data terapan.',
                'citations' => 142,
                'h_index' => 6,
                'i10_index' => 4,
                'sinta_score_3yr' => 34.5,
                'sinta_score_overall' => 78.2,
                'google_scholar' => 'https://scholar.google.co.id/citations?user=AgusSetiawanPolsri',
                'sinta' => 'https://sinta.kemdikbud.go.id/authors/profile/6712390',
                'scopus' => 'https://www.scopus.com/authid/detail.uri?authorId=57218902100',
                'orcid' => 'https://orcid.org/0000-0002-1827-3921',
                'research_gate' => 'https://www.researchgate.net/profile/Agus-Setiawan-48',
                'avatar_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBlQokWDp8hwy_eDQsxM40gJejx2GsSdsIxrflRYBgOExnKNXvp2_3-k3bsyMFQP5EZ2F7NIywbc5UoqkUQxm-5jf5TJUYUWAfTkFapmwzTp2dapX5KiID2Nv64uJiO-QybuSbseFujFaAjSbgdThJ8cjCOXmePga2Q0TVfGAQlUHxYFIu9brUCYM1C9-eyYCqtgAxxH6etoqREiCE398wRb9VhXBU2yw33uZtSUFJwCz8J7lqbx_1Mcw-DJzsSRHyhzA',
                'hero_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBlQokWDp8hwy_eDQsxM40gJejx2GsSdsIxrflRYBgOExnKNXvp2_3-k3bsyMFQP5EZ2F7NIywbc5UoqkUQxm-5jf5TJUYUWAfTkFapmwzTp2dapX5KiID2Nv64uJiO-QybuSbseFujFaAjSbgdThJ8cjCOXmePga2Q0TVfGAQlUHxYFIu9brUCYM1C9-eyYCqtgAxxH6etoqREiCE398wRb9VhXBU2yw33uZtSUFJwCz8J7lqbx_1Mcw-DJzsSRHyhzA',
                'status_badge' => 'Dosen Tetap • Manajemen Informatika POLSRI',
                'academic_year' => '2024/2025',
            ]
        );

        // Create courses
        $courses = [
            [
                'code' => 'MI203',
                'title' => 'Pemrograman Web',
                'english_title' => 'Web Programming',
                'semester' => 3,
                'sks' => 3,
                'category' => 'Teori & Praktikum',
                'program' => 'D3 Manajemen Informatika',
                'description' => 'Mata kuliah ini membahas konsep dan implementasi pengembangan aplikasi web modern menggunakan framework Laravel.',
                'learning_outcomes' => json_encode(['Mahasiswa mampu merancang arsitektur web', 'Mahasiswa mampu mengimplementasikan MVC pattern', 'Mahasiswa mampu membangun REST API']),
                'syllabus' => json_encode([
                    ['week' => 1, 'topic' => 'Pengantar Web & Arsitektur', 'outcomes' => 'Memahami arsitektur web', 'sub_topics' => ['HTTP', 'Client-Server', 'URL Structure']],
                    ['week' => 2, 'topic' => 'HTML5 & CSS3 Modern', 'outcomes' => 'Mampu membuat layout responsif', 'sub_topics' => ['Semantic HTML', 'Flexbox', 'Grid']],
                ]),
                'recommended_textbooks' => json_encode(['Laravel: Up & Running', 'PHP & MySQL: Server-side Development']),
                'icon_name' => 'Globe',
            ],
            [
                'code' => 'MI301',
                'title' => 'Manajemen Basis Data',
                'english_title' => 'Database Management',
                'semester' => 5,
                'sks' => 3,
                'category' => 'Teori & Praktikum',
                'program' => 'D3 Manajemen Informatika',
                'description' => 'Mata kuliah ini membahas konsep perancangan dan pengelolaan basis data relasional.',
                'learning_outcomes' => json_encode(['Mahasiswa mampu merancang ERD', 'Mahasiswa mampu menulis query SQL kompleks', 'Mahasiswa mampu mengoptimasi performa database']),
                'syllabus' => json_encode([
                    ['week' => 1, 'topic' => 'Konsep Basis Data', 'outcomes' => 'Memahami model data relasional', 'sub_topics' => ['Entity Relationship', 'Normalization', 'Keys']],
                ]),
                'recommended_textbooks' => json_encode(['Database System Concepts', 'SQL Performance Explained']),
                'icon_name' => 'Database',
            ],
            [
                'code' => 'MI401',
                'title' => 'Data Mining',
                'english_title' => 'Data Mining',
                'semester' => 7,
                'sks' => 3,
                'category' => 'Teori',
                'program' => 'D4 Manajemen Informatika',
                'description' => 'Mata kuliah ini membahas teknik ekstraksi pengetahuan dari data menggunakan algoritma machine learning.',
                'learning_outcomes' => json_encode(['Mahasiswa mampu memahami konsep data mining', 'Mahasiswa mampu menerapkan algoritma klasifikasi', 'Mahasiswa mampu melakukan evaluasi model']),
                'syllabus' => json_encode([
                    ['week' => 1, 'topic' => 'Pengantar Data Mining', 'outcomes' => 'Memahami KDD process', 'sub_topics' => ['Data Preprocessing', 'CRISP-DM', 'Tools']],
                ]),
                'recommended_textbooks' => json_encode(['Data Mining: Concepts and Techniques', 'Introduction to Machine Learning']),
                'icon_name' => 'BarChart3',
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }

        // Create publications
        $publications = [
            [
                'title' => 'Optimasi Kinerja Query Basis Data Menggunakan Indeks Komposit pada Sistem Informasi Akademik',
                'authors' => json_encode(['Agus Setiawan', 'M. Imanullah', 'Rika Sadariawati']),
                'year' => 2024,
                'journal_or_conference' => 'Jurnal Teknologi Informasi dan Ilmu Komputer (JTIIK)',
                'publisher' => 'Universitas Brawijaya',
                'type' => 'Jurnal',
                'indexation' => 'SINTA 2',
                'doi' => '10.25126/jtiik.2024.123456',
                'url' => 'https://jtiik.ub.ac.id/index.php/jtiik/article/view/12345',
                'citation_count' => 8,
                'abstract' => 'Penelitian ini mengkaji penerapan indeks komposit pada basis data sistem informasi akademik untuk meningkatkan performa query.',
                'keywords' => json_encode(['database optimization', 'composite index', 'academic information system', 'query performance']),
            ],
            [
                'title' => 'Rancang Bangun Sistem Informasi Geografis Pemetaan UMKM Berbasis Web',
                'authors' => json_encode(['Agus Setiawan', 'Nyimas Sopiah', 'Ahmad Riyadi']),
                'year' => 2023,
                'journal_or_conference' => 'International Conference on Information Technology Research (ICITech 2023)',
                'publisher' => 'IEEE',
                'type' => 'Prosiding',
                'indexation' => 'Scopus',
                'doi' => '10.1109/ICITech.2023.1234567',
                'url' => 'https://ieeexplore.ieee.org/document/1234567',
                'citation_count' => 15,
                'abstract' => 'Penelitian ini mengembangkan sistem informasi geografis untuk pemetaan UMKM di Kota Palembang.',
                'keywords' => json_encode(['GIS', 'UMKM', 'web mapping', 'geospatial']),
            ],
            [
                'title' => 'Penerapan Algoritma K-Nearest Neighbor untuk Klasifikasi Kelayakan Kredit UMKM',
                'authors' => json_encode(['Agus Setiawan', 'Rizka Hadiwiyanti']),
                'year' => 2024,
                'journal_or_conference' => 'Jurnal Nasional Komputasi dan Teknologi Informasi',
                'publisher' => 'Universitas Komputer Indonesia',
                'type' => 'Jurnal',
                'indexation' => 'SINTA 4',
                'doi' => '10.32736/jnkti.v7i2.5678',
                'citation_count' => 5,
                'abstract' => 'Penelitian ini menerapkan algoritma KNN untuk mengklasifikasikan kelayakan kredit UMKM.',
                'keywords' => json_encode(['KNN', 'credit scoring', 'UMKM', 'classification']),
            ],
        ];

        foreach ($publications as $pub) {
            Publication::create($pub);
        }

        // Create books and HKI
        BookHki::create([
            'type' => 'Buku Ajar',
            'title' => 'Pemrograman Web dengan Laravel 11: Konsep dan Praktik',
            'year' => 2024,
            'registration_number' => '978-623-123-456-7',
            'publisher_or_agency' => 'Penerbit Andi Yogyakarta',
            'description' => 'Buku ajar pemrograman web menggunakan framework Laravel 11 yang mencakup konsep MVC, Eloquent ORM, dan REST API.',
        ]);

        BookHki::create([
            'type' => 'Hak Cipta HKI',
            'title' => 'Sistem Informasi Monitoring Skripsi (SIMONSKRIPSI)',
            'year' => 2023,
            'registration_number' => 'EC00202312345',
            'publisher_or_agency' => 'Kementerian Hukum dan HAM RI',
            'description' => 'Aplikasi berbasis web untuk monitoring progress skripsi mahasiswa Program Studi Manajemen Informatika POLSRI.',
        ]);

        // Create PKM projects
        PkmProject::create([
            'title' => 'Pelatihan Pengembangan Website Desa Wisata untuk Pokdarwis Desa Wisata Pulau Kemaro',
            'year' => 2024,
            'location' => 'Desa Wisata Pulau Kemaro, Palembang',
            'target_community' => 'Kelompok Sadar Wisata (Pokdarwis)',
            'partner' => 'Dinas Pariwisata Kota Palembang',
            'description' => 'Kegiatan pengabdian masyarakat berupa pelatihan pengembangan website desa wisata untuk meningkatkan promosi wisata.',
            'outcomes' => json_encode(['Website desa wisata', 'Modul pelatihan', 'Pendampingan teknis']),
            'image_url' => '/images/pkm/pulau-kemaro.jpg',
            'funding_source' => 'PNBP POLSRI',
        ]);

        PkmProject::create([
            'title' => 'Sosialisasi dan Pelatihan Literasi Digital bagi UMKM Binaan Kecamatan Ilir Barat I',
            'year' => 2023,
            'location' => 'Kecamatan Ilir Barat I, Palembang',
            'target_community' => 'Pelaku UMKM',
            'partner' => 'Kecamatan Ilir Barat I',
            'description' => 'Pelatihan literasi digital untuk membantu UMKM dalam pemasaran online dan manajemen keuangan digital.',
            'outcomes' => json_encode(['Modul literasi digital', 'Pendampingan UMKM', 'Katalog produk digital']),
            'image_url' => '/images/pkm/umkm-ib1.jpg',
            'funding_source' => 'Mandiri',
        ]);

        // Create certifications
        Certification::create([
            'title' => 'Sertifikat Pendidik Dosen (Serdos Professional Teacher)',
            'issuer' => 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi RI',
            'year' => 2021,
            'certificate_no' => '211001088801/SERDOS/2021',
            'type' => 'Pendidik',
            'icon' => 'Award',
        ]);

        Certification::create([
            'title' => 'BNSP Junior Web Developer',
            'issuer' => 'Badan Nasional Sertifikasi Profesi (BNSP) & LSP Komputer',
            'year' => 2023,
            'valid_until' => '2026',
            'certificate_no' => 'REG.KOM/621/00192/2023',
            'type' => 'Profesi',
            'icon' => 'BadgeCheck',
        ]);

        Certification::create([
            'title' => 'MikroTik Certified Network Associate (MTCNA)',
            'issuer' => 'MikroTik RouterOS SIA Latvia',
            'year' => 2022,
            'valid_until' => '2025',
            'type' => 'Teknis',
            'icon' => 'ShieldCheck',
        ]);

        Certification::create([
            'title' => 'Oracle Database SQL Certified Associate',
            'issuer' => 'Oracle University',
            'year' => 2020,
            'type' => 'Teknis',
            'icon' => 'Database',
        ]);

        // Create awards
        Award::create([
            'title' => 'Best Paper Award',
            'event' => 'IEEE International Conference on Information Technology Research (ICITech 2024)',
            'issuer' => 'IEEE Indonesia Section',
            'year' => 2024,
            'category' => 'Riset Terapan UI/UX & Web Systems',
        ]);

        Award::create([
            'title' => 'Dosen Berprestasi Bidang Tridharma Peringkat II',
            'event' => 'Anugerah Kinerja Dosen Politeknik Negeri Sriwijaya 2023',
            'issuer' => 'Direktur Politeknik Negeri Sriwijaya',
            'year' => 2023,
            'category' => 'Kinerja Pengajaran & PkM',
        ]);

        // Create organizations
        Organization::create([
            'role' => 'Pengurus Bidang Penelitian & Pengabdian',
            'organization_name' => 'APTIKOM Wilayah Sumatera Selatan',
            'period' => '2022 - Sekarang',
            'level' => 'Nasional',
        ]);

        Organization::create([
            'role' => 'Member / Anggota Profesional',
            'organization_name' => 'IEEE Indonesia Section',
            'period' => '2021 - Sekarang',
            'level' => 'Internasional',
        ]);

        Organization::create([
            'role' => 'Sekretaris Tim Penjaminan Mutu Jurusan',
            'organization_name' => 'Jurusan Manajemen Informatika POLSRI',
            'period' => '2023 - Sekarang',
            'level' => 'Institusi',
        ]);

        Organization::create([
            'role' => 'Panitia Pelaksana Wisuda & Penerimaan Mahasiswa Baru',
            'organization_name' => 'Politeknik Negeri Sriwijaya',
            'period' => '2022 - 2024',
            'level' => 'Institusi',
        ]);
    }
}

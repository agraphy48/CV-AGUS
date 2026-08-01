<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseDataSeeder extends Seeder
{
    public function run(): void
    {
        // --- Profile ---
        \App\Models\Profile::updateOrCreate(
            ['id' => 3],
            [
                'name' => 'Agus Setiawan',
                'degree' => 'M.Kom.',
                'title' => 'Dosen Tetap Program Studi Manajemen Informatika',
                'institution' => 'Politeknik Negeri Sriwijaya (POLSRI)',
                'department' => 'Jurusan Manajemen Informatika',
                'study_program' => 'D4 Manajemen Informatika',
                'nidn' => '0304089103',
                'nip' => '199108042025061004',
                'functional_rank' => 'Asissten Ahli',
                'kum_points' => 200,
                'employment_status' => 'PNS Kemendikbudristek',
                'email' => 'agus48@polsri.ac.id',
                'office_location' => 'Gedung Manajemen Informatika Lt. 2, Kampus POLSRI Bukit Besar, Jl. Srijaya Negara, Bukit Lama, Kec. Ilir Barat I, Kota Palembang, Sumatera Selatan 30139',
                'bio' => 'Dosen tetap Program Studi Manajemen Informatika, Politeknik Negeri Sriwijaya (Polsri). Fokus riset pada pengembangan sistem informasi terintegrasi, optimasi arsitektur basis data, dan analitika data terapan.',
                'avatar_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBlQokWDp8hwy_eDQsxM40gJejx2GsSdsIxrflRYBgOExnKNXvp2_3-k3bsyMFQP5EZ2F7NIywbc5UoqkUQxm-5jf5TJUYUWAfTkFapmwzTp2dapX5KiID2Nv64uJiO-QybuSbseFujFaAjSbgdThJ8cjCOXmePga2Q0TVfGAQlUHxYFIu9brUCYM1C9-eyYCqtgAxxH6etoqREiCE398wRb9VhXBU2yw33uZtSUFJwCz8J7lqbx_1Mcw-DJzsSRHyhzA',
                'hero_image_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBlQokWDp8hwy_eDQsxM40gJejx2GsSdsIxrflRYBgOExnKNXvp2_3-k3bsyMFQP5EZ2F7NIywbc5UoqkUQxm-5jf5TJUYUWAfTkFapmwzTp2dapX5KiID2Nv64uJiO-QybuSbseFujFaAjSbgdThJ8cjCOXmePga2Q0TVfGAQlUHxYFIu9brUCYM1C9-eyYCqtgAxxH6etoqREiCE398wRb9VhXBU2yw33uZtSUFJwCz8J7lqbx_1Mcw-DJzsSRHyhzA',
                'status_badge' => 'Dosen Tetap •  D4 Manajemen Informatika POLSRI',
                'academic_year' => '2024/2025',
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
            ]
        );

        // --- Course ---
        \App\Models\Course::updateOrCreate(
            ['id' => 10],
            [
                'code' => 'MI203',
                'title' => 'Pemrograman Webs',
                'english_title' => 'Web Programming',
                'semester' => 3,
                'sks' => 3,
                'category' => 'Teori & Praktikum',
                'program' => 'D3 Manajemen Informatika',
                'description' => 'Mata kuliah ini membahas konsep dan implementasi pengembangan aplikasi web modern menggunakan framework Laravel.',
                'prerequisites' => null,
                'learning_outcomes' => array (
  0 => 'Mahasiswa mampu merancang arsitektur web',
  1 => 'Mahasiswa mampu mengimplementasikan MVC pattern',
  2 => 'Mahasiswa mampu membangun REST API',
),
                'syllabus' => array (
  0 => 
  array (
    'week' => 1,
    'topic' => 'Pengantar Web & Arsitektur',
    'outcomes' => 'Memahami arsitektur web',
    'sub_topics' => 
    array (
      0 => 'HTTP',
      1 => 'Client-Server',
      2 => 'URL Structure',
    ),
  ),
  1 => 
  array (
    'week' => 2,
    'topic' => 'HTML5 & CSS3 Modern',
    'outcomes' => 'Mampu membuat layout responsif',
    'sub_topics' => 
    array (
      0 => 'Semantic HTML',
      1 => 'Flexbox',
      2 => 'Grid',
    ),
  ),
),
                'recommended_textbooks' => array (
  0 => 'Laravel: Up & Running',
  1 => 'PHP & MySQL: Server-side Development',
),
                'materials_url' => null,
                'icon_name' => 'Globe',
            ]
        );
        \App\Models\Course::updateOrCreate(
            ['id' => 11],
            [
                'code' => 'MI301',
                'title' => 'Manajemen Basis Data',
                'english_title' => 'Database Management',
                'semester' => 5,
                'sks' => 3,
                'category' => 'Teori & Praktikum',
                'program' => 'D3 Manajemen Informatika',
                'description' => 'Mata kuliah ini membahas konsep perancangan dan pengelolaan basis data relasional.',
                'prerequisites' => null,
                'learning_outcomes' => array (
  0 => 'Mahasiswa mampu merancang ERD',
  1 => 'Mahasiswa mampu menulis query SQL kompleks',
  2 => 'Mahasiswa mampu mengoptimasi performa database',
),
                'syllabus' => array (
  0 => 
  array (
    'week' => 1,
    'topic' => 'Konsep Basis Data',
    'outcomes' => 'Memahami model data relasional',
    'sub_topics' => 
    array (
      0 => 'Entity Relationship',
      1 => 'Normalization',
      2 => 'Keys',
    ),
  ),
),
                'recommended_textbooks' => array (
  0 => 'Database System Concepts',
  1 => 'SQL Performance Explained',
),
                'materials_url' => null,
                'icon_name' => 'Database',
            ]
        );
        \App\Models\Course::updateOrCreate(
            ['id' => 12],
            [
                'code' => 'MI401',
                'title' => 'Data Mining',
                'english_title' => 'Data Mining',
                'semester' => 7,
                'sks' => 3,
                'category' => 'Teori',
                'program' => 'D4 Manajemen Informatika',
                'description' => 'Mata kuliah ini membahas teknik ekstraksi pengetahuan dari data menggunakan algoritma machine learning.',
                'prerequisites' => null,
                'learning_outcomes' => array (
  0 => 'Mahasiswa mampu memahami konsep data mining',
  1 => 'Mahasiswa mampu menerapkan algoritma klasifikasi',
  2 => 'Mahasiswa mampu melakukan evaluasi model',
),
                'syllabus' => array (
  0 => 
  array (
    'week' => 1,
    'topic' => 'Pengantar Data Mining',
    'outcomes' => 'Memahami KDD process',
    'sub_topics' => 
    array (
      0 => 'Data Preprocessing',
      1 => 'CRISP-DM',
      2 => 'Tools',
    ),
  ),
),
                'recommended_textbooks' => array (
  0 => 'Data Mining: Concepts and Techniques',
  1 => 'Introduction to Machine Learning',
),
                'materials_url' => null,
                'icon_name' => 'BarChart3',
            ]
        );

        // --- Publication ---
        \App\Models\Publication::updateOrCreate(
            ['id' => 10],
            [
                'title' => 'Optimasi Kinerja Query Basis Data Menggunakan Indeks Komposit pada Sistem Informasi Akademik',
                'authors' => array (
  0 => 'Agus Setiawan',
  1 => 'M. Imanullah',
  2 => 'Rika Sadariawati',
),
                'year' => 2025,
                'journal_or_conference' => 'Jurnal Teknologi Informasi dan Ilmu Komputer (JTIIK)',
                'publisher' => 'Universitas Brawijaya',
                'type' => 'Jurnal',
                'indexation' => 'SINTA 2',
                'doi' => '10.25126/jtiik.2024.123456',
                'url' => 'https://jtiik.ub.ac.id/index.php/jtiik/article/view/12345',
                'citation_count' => 8,
                'abstract' => 'Penelitian ini mengkaji penerapan indeks komposit pada basis data sistem informasi akademik untuk meningkatkan performa query.',
                'keywords' => array (
  0 => 'database optimization',
  1 => 'composite index',
  2 => 'academic information system',
  3 => 'query performance',
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 11],
            [
                'title' => 'Rancang Bangun Sistem Informasi Geografis Pemetaan UMKM Berbasis Web',
                'authors' => array (
  0 => 'Agus Setiawan',
  1 => 'Nyimas Sopiah',
  2 => 'Ahmad Riyadi',
),
                'year' => 2023,
                'journal_or_conference' => 'International Conference on Information Technology Research (ICITech 2023)',
                'publisher' => 'IEEE',
                'type' => 'Prosiding',
                'indexation' => 'Scopus',
                'doi' => '10.1109/ICITech.2023.1234567',
                'url' => 'https://ieeexplore.ieee.org/document/1234567',
                'citation_count' => 15,
                'abstract' => 'Penelitian ini mengembangkan sistem informasi geografis untuk pemetaan UMKM di Kota Palembang.',
                'keywords' => array (
  0 => 'GIS',
  1 => 'UMKM',
  2 => 'web mapping',
  3 => 'geospatial',
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 12],
            [
                'title' => 'Penerapan Algoritma K-Nearest Neighbor untuk Klasifikasi Kelayakan Kredit UMKM',
                'authors' => array (
  0 => 'Agus Setiawan',
  1 => 'Rizka Hadiwiyanti',
),
                'year' => 2024,
                'journal_or_conference' => 'Jurnal Nasional Komputasi dan Teknologi Informasi',
                'publisher' => 'Universitas Komputer Indonesia',
                'type' => 'Jurnal',
                'indexation' => 'SINTA 4',
                'doi' => '10.32736/jnkti.v7i2.5678',
                'url' => null,
                'citation_count' => 5,
                'abstract' => 'Penelitian ini menerapkan algoritma KNN untuk mengklasifikasikan kelayakan kredit UMKM.',
                'keywords' => array (
  0 => 'KNN',
  1 => 'credit scoring',
  2 => 'UMKM',
  3 => 'classification',
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 13],
            [
                'title' => 'Aplikasi Smart Title Checker Laporan Mahasiswa Menggunakan Metode Cosine Similarity Berbasis Website Pada Politeknik Xyz',
                'authors' => array (
  0 => 'YS Permana',
  1 => 'M Syahril',
  2 => 'A Setiawan',
  3 => 'SR Mustafa',
),
                'year' => 2026,
                'journal_or_conference' => 'Riau Jurnal Teknik Informatika 5 (2), 227-238, 2026',
                'publisher' => null,
                'type' => 'Jurnal',
                'indexation' => 'Google Scholar',
                'doi' => null,
                'url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pYJrOS0AAAAJ&sortby=pubdate&citation_for_view=pYJrOS0AAAAJ:4e5Qn2KL_jwC',
                'citation_count' => 0,
                'abstract' => 'Disinkronkan otomatis dari Google Scholar.',
                'keywords' => array (
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 14],
            [
                'title' => 'PELATIHAN KEAMANAN SIBER DALAM KEWIRAUSAHAAN ONLINE BAGI SISWA SMK SWAKARYA PALEMBANG: PENINGKATAN KOMPETENSI PRAKTIS DALAM MENGELOLA KEAMANAN AKUN DAN DATA USAHA',
                'authors' => array (
  0 => 'A Setiawan',
  1 => 'TV Yance',
  2 => 'MW Perdana',
  3 => 'A Mariza',
),
                'year' => 2025,
                'journal_or_conference' => 'Jurnal Pengabdian kepada Masyarakat (JUMPA) 2 (2), 66-76, 2025',
                'publisher' => null,
                'type' => 'Jurnal',
                'indexation' => 'Google Scholar',
                'doi' => null,
                'url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pYJrOS0AAAAJ&sortby=pubdate&citation_for_view=pYJrOS0AAAAJ:sfnaS5RM6jYC',
                'citation_count' => 1,
                'abstract' => 'Disinkronkan otomatis dari Google Scholar.',
                'keywords' => array (
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 15],
            [
                'title' => 'Implementasi CRM Web Mobile untuk Efisiensi Perencanaan Pembelian dan Penyediaan Jasa PT. Semesta Jaring Media',
                'authors' => array (
  0 => 'A Setiawan',
  1 => 'S Oktapriandi',
),
                'year' => 2025,
                'journal_or_conference' => 'Jusikom: Jurnal Sistem Komputer Musirawas 10 (1), 51-64, 2025',
                'publisher' => null,
                'type' => 'Jurnal',
                'indexation' => 'Google Scholar',
                'doi' => null,
                'url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pYJrOS0AAAAJ&sortby=pubdate&citation_for_view=pYJrOS0AAAAJ:wUn16MOA3RoC',
                'citation_count' => 0,
                'abstract' => 'Disinkronkan otomatis dari Google Scholar.',
                'keywords' => array (
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 16],
            [
                'title' => 'Implementation of Bayes Theorem-Based Expert System for Heavy Equipment Engine Damage Diagnosis',
                'authors' => array (
  0 => 'S Oktapriandi',
  1 => 'A Setiawan',
  2 => 'YS Permana',
),
                'year' => 2025,
                'journal_or_conference' => 'Proceeding of International Conference on Finance, Economics, Management …, 2025',
                'publisher' => null,
                'type' => 'Jurnal',
                'indexation' => 'Google Scholar',
                'doi' => null,
                'url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pYJrOS0AAAAJ&sortby=pubdate&citation_for_view=pYJrOS0AAAAJ:iyewoVqAXLQC',
                'citation_count' => 0,
                'abstract' => 'Disinkronkan otomatis dari Google Scholar.',
                'keywords' => array (
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 17],
            [
                'title' => 'Perlindungan data pribadi dalam teknologi AI: Analisis peran hukum dan kepatuhan regulasi bisnis digital',
                'authors' => array (
  0 => 'TV Yance',
  1 => 'A Setiawan',
  2 => 'A Khairunissa',
),
                'year' => 2025,
                'journal_or_conference' => 'Jurnal Ilmu Hukum 14 (2), 191-207, 2025',
                'publisher' => null,
                'type' => 'Jurnal',
                'indexation' => 'Google Scholar',
                'doi' => null,
                'url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pYJrOS0AAAAJ&sortby=pubdate&citation_for_view=pYJrOS0AAAAJ:ji7lAbPyDbYC',
                'citation_count' => 3,
                'abstract' => 'Disinkronkan otomatis dari Google Scholar.',
                'keywords' => array (
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 18],
            [
                'title' => 'Aplikasi Budidaya Ayam Doc (Day Old Chicken) Berbasis Web Mobile',
                'authors' => array (
  0 => 'A Setiawan',
  1 => 'E Eko',
),
                'year' => 2022,
                'journal_or_conference' => 'JUTIM (Jurnal Teknik Informatika Musirawas) 7 (2), 137-147, 2022',
                'publisher' => null,
                'type' => 'Jurnal',
                'indexation' => 'Google Scholar',
                'doi' => null,
                'url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pYJrOS0AAAAJ&sortby=pubdate&citation_for_view=pYJrOS0AAAAJ:m92CDrhVnKEC',
                'citation_count' => 3,
                'abstract' => 'Disinkronkan otomatis dari Google Scholar.',
                'keywords' => array (
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 19],
            [
                'title' => 'The optimization of website visibility and traffic by implementing search engine optimization (SEO) in Palembang Polytechnic of tourism',
                'authors' => array (
  0 => 'A Setiawan',
  1 => 'Z Harahap',
  2 => 'D Syamsuar',
  3 => 'YN Kunang',
),
                'year' => 2020,
                'journal_or_conference' => 'CommIT (Communication and Information Technology) Journal 14 (1), 31-44, 2020',
                'publisher' => null,
                'type' => 'Jurnal',
                'indexation' => 'Google Scholar',
                'doi' => null,
                'url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pYJrOS0AAAAJ&sortby=pubdate&citation_for_view=pYJrOS0AAAAJ:m4fbC6XIj1kC',
                'citation_count' => 84,
                'abstract' => 'Disinkronkan otomatis dari Google Scholar.',
                'keywords' => array (
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );
        \App\Models\Publication::updateOrCreate(
            ['id' => 20],
            [
                'title' => 'MAXIMIZE WEBSITE VISIBILITY AND BRANDING BY IMPLEMENTATION TECHNIQUES OF SEARCH ENGINE OPTIMIZATION (SEO)',
                'authors' => array (
  0 => 'S Agus',
  1 => 'S Dedi',
  2 => 'K Yesi Novaria',
),
                'year' => 2019,
                'journal_or_conference' => 'Universitas Bina Darma, 2019',
                'publisher' => null,
                'type' => 'Jurnal',
                'indexation' => 'Google Scholar',
                'doi' => null,
                'url' => 'https://scholar.google.com/citations?view_op=view_citation&hl=en&user=pYJrOS0AAAAJ&sortby=pubdate&citation_for_view=pYJrOS0AAAAJ:QUX0mv85b1cC',
                'citation_count' => 0,
                'abstract' => 'Disinkronkan otomatis dari Google Scholar.',
                'keywords' => array (
),
                'pdf_url' => null,
                'bibtex' => null,
            ]
        );

        // --- BookHki ---
        \App\Models\BookHki::updateOrCreate(
            ['id' => 7],
            [
                'type' => 'Buku Ajar',
                'title' => 'Pemrograman Web dengan Laravel 11: Konsep dan Praktik',
                'year' => 2024,
                'registration_number' => '978-623-123-456-7',
                'publisher_or_agency' => 'Penerbit Andi Yogyakarta',
                'description' => 'Buku ajar pemrograman web menggunakan framework Laravel 11 yang mencakup konsep MVC, Eloquent ORM, dan REST API.',
                'link' => null,
            ]
        );
        \App\Models\BookHki::updateOrCreate(
            ['id' => 8],
            [
                'type' => 'Hak Cipta HKI',
                'title' => 'Sistem Informasi Monitoring Skripsi (SIMONSKRIPSI)',
                'year' => 2023,
                'registration_number' => 'EC00202312345',
                'publisher_or_agency' => 'Kementerian Hukum dan HAM RI',
                'description' => 'Aplikasi berbasis web untuk monitoring progress skripsi mahasiswa Program Studi Manajemen Informatika POLSRI.',
                'link' => null,
            ]
        );

        // --- PkmProject ---
        \App\Models\PkmProject::updateOrCreate(
            ['id' => 7],
            [
                'title' => 'Pelatihan Pengembangan Website Desa Wisata untuk Pokdarwis Desa Wisata Pulau Kemaro',
                'year' => 2024,
                'location' => 'Desa Wisata Pulau Kemaro, Palembang',
                'target_community' => 'Kelompok Sadar Wisata (Pokdarwis)',
                'partner' => 'Dinas Pariwisata Kota Palembang',
                'description' => 'Kegiatan pengabdian masyarakat berupa pelatihan pengembangan website desa wisata untuk meningkatkan promosi wisata.',
                'outcomes' => array (
  0 => 'Website desa wisata',
  1 => 'Modul pelatihan',
  2 => 'Pendampingan teknis',
),
                'image_url' => 'pkm-images/01KYVRS4NVJJWK4P9NJW1T0Q7M.jpg',
                'gallery_urls' => array (
),
                'funding_source' => 'PNBP POLSRI',
            ]
        );
        \App\Models\PkmProject::updateOrCreate(
            ['id' => 8],
            [
                'title' => 'Sosialisasi dan Pelatihan Literasi Digital bagi UMKM Binaan Kecamatan Ilir Barat I',
                'year' => 2023,
                'location' => 'Kecamatan Ilir Barat I, Palembang',
                'target_community' => 'Pelaku UMKM',
                'partner' => 'Kecamatan Ilir Barat I',
                'description' => 'Pelatihan literasi digital untuk membantu UMKM dalam pemasaran online dan manajemen keuangan digital.',
                'outcomes' => array (
  0 => 'Modul literasi digital',
  1 => 'Pendampingan UMKM',
  2 => 'Katalog produk digital',
),
                'image_url' => 'pkm-images/01KYVRV81MM79EZ2B5HWWDC9HY.jpg',
                'gallery_urls' => array (
),
                'funding_source' => 'Mandiri',
            ]
        );

        // --- Certification ---
        \App\Models\Certification::updateOrCreate(
            ['id' => 13],
            [
                'title' => 'Sertifikat Pendidik Dosen (Serdos Professional Teacher)',
                'issuer' => 'Kementerian Pendidikan, Kebudayaan, Riset, dan Teknologi RI',
                'year' => 2021,
                'valid_until' => null,
                'certificate_no' => '211001088801/SERDOS/2021',
                'type' => 'Pendidik',
                'icon' => 'Award',
            ]
        );
        \App\Models\Certification::updateOrCreate(
            ['id' => 14],
            [
                'title' => 'Junior Mobile Developer',
                'issuer' => 'Badan Nasional Sertifikasi Profesi (BNSP) & LSP Komputer',
                'year' => 2026,
                'valid_until' => '2029',
                'certificate_no' => 'REG.KOM/621/00192/2026',
                'type' => 'Profesi',
                'icon' => 'Code',
            ]
        );
        \App\Models\Certification::updateOrCreate(
            ['id' => 15],
            [
                'title' => 'MikroTik Certified Network Associate (MTCNA)',
                'issuer' => 'MikroTik RouterOS SIA Latvia',
                'year' => 2022,
                'valid_until' => '2025',
                'certificate_no' => null,
                'type' => 'Teknis',
                'icon' => 'ShieldCheck',
            ]
        );
        \App\Models\Certification::updateOrCreate(
            ['id' => 16],
            [
                'title' => 'Oracle Database SQL Certified Associate',
                'issuer' => 'Oracle University',
                'year' => 2020,
                'valid_until' => null,
                'certificate_no' => null,
                'type' => 'Teknis',
                'icon' => 'Database',
            ]
        );

        // --- Award ---
        \App\Models\Award::updateOrCreate(
            ['id' => 7],
            [
                'title' => 'Best Paper Award',
                'event' => 'IEEE International Conference on Information Technology Research (ICITech 2024)',
                'issuer' => 'IEEE Indonesia Section',
                'year' => 2024,
                'category' => 'Riset Terapan UI/UX & Web Systems',
            ]
        );
        \App\Models\Award::updateOrCreate(
            ['id' => 8],
            [
                'title' => 'Dosen Berprestasi Bidang Tridharma Peringkat II',
                'event' => 'Anugerah Kinerja Dosen Politeknik Negeri Sriwijaya 2023',
                'issuer' => 'Direktur Politeknik Negeri Sriwijaya',
                'year' => 2023,
                'category' => 'Kinerja Pengajaran & PkM',
            ]
        );

        // --- Organization ---
        \App\Models\Organization::updateOrCreate(
            ['id' => 13],
            [
                'role' => 'Pengurus Bidang Penelitian & Pengabdian',
                'organization_name' => 'APTIKOM Wilayah Sumatera Selatan',
                'period' => '2022 - Sekarang',
                'level' => 'Nasional',
            ]
        );
        \App\Models\Organization::updateOrCreate(
            ['id' => 14],
            [
                'role' => 'Member / Anggota Profesional',
                'organization_name' => 'IEEE Indonesia Section',
                'period' => '2021 - Sekarang',
                'level' => 'Internasional',
            ]
        );
        \App\Models\Organization::updateOrCreate(
            ['id' => 15],
            [
                'role' => 'Sekretaris Tim Penjaminan Mutu Jurusan',
                'organization_name' => 'Jurusan Manajemen Informatika POLSRI',
                'period' => '2023 - Sekarang',
                'level' => 'Institusi',
            ]
        );
        \App\Models\Organization::updateOrCreate(
            ['id' => 16],
            [
                'role' => 'Panitia Pelaksana Wisuda & Penerimaan Mahasiswa Baru',
                'organization_name' => 'Politeknik Negeri Sriwijaya',
                'period' => '2022 - 2024',
                'level' => 'Institusi',
            ]
        );

        // --- WorkExperience ---
        \App\Models\WorkExperience::updateOrCreate(
            ['id' => 8],
            [
                'position' => 'Dosen Tetap (Lektor)',
                'company' => 'Politeknik Negeri Sriwijaya (POLSRI)',
                'location' => 'Palembang, Sumatera Selatan',
                'start_date' => '2019',
                'end_date' => 'Sekarang',
                'is_current' => true,
                'type' => 'Pendidikan',
                'description' => 'Mengampu mata kuliah pemrograman web, manajemen database, dan data mining untuk program D3 & D4 Manajemen Informatika.',
                'achievements' => array (
  0 => 'Penulis modul ajar & kurikulum vokasi berbasis proyek industri',
  1 => 'Pembimbing riset terapan mahasiswa di bidang sistem informasi',
  2 => 'Aktif pada tridharma: pengajaran, penelitian, dan PkM',
),
                'icon' => 'GraduationCap',
            ]
        );
        \App\Models\WorkExperience::updateOrCreate(
            ['id' => 9],
            [
                'position' => 'Software Engineer / Web Developer',
                'company' => 'CV. Teknologi Informasi Nusantara',
                'location' => 'Palembang, Sumatera Selatan',
                'start_date' => '2016',
                'end_date' => '2019',
                'is_current' => false,
                'type' => 'Profesional',
                'description' => 'Pengembangan sistem informasi dan aplikasi web untuk instansi pemerintahan serta usaha mikro kecil dan menengah (UMKM).',
                'achievements' => array (
  0 => 'Merancang & mengembangkan sistem informasi terintegrasi',
  1 => 'Optimasi arsitektur basis data untuk performa aplikasi',
  2 => 'Mengelola siklus pengembangan dari analisis kebutuhan hingga deployment',
),
                'icon' => 'Code',
            ]
        );
        \App\Models\WorkExperience::updateOrCreate(
            ['id' => 10],
            [
                'position' => 'IT Consultant / Freelance',
                'company' => 'Proyek Mandiri & Mitra Swasta',
                'location' => 'Sumatera Selatan',
                'start_date' => '2015',
                'end_date' => '2019',
                'is_current' => false,
                'type' => 'Profesional',
                'description' => 'Konsultasi dan implementasi teknologi informasi untuk perusahaan, koperasi, dan instansi pendidikan.',
                'achievements' => array (
  0 => 'Implementasi sistem penjualan & inventori berbasis web',
  1 => 'Pelatihan digitalisasi administrasi bagi pelaku UMKM',
  2 => 'Audit & perbaikan infrastruktur jaringan sederhana',
),
                'icon' => 'Briefcase',
            ]
        );

        // --- Project ---
        \App\Models\Project::updateOrCreate(
            ['id' => 10],
            [
                'title' => 'Sistem Informasi Akademik Terintegrasi',
                'client' => 'Politeknik Negeri Sriwijaya',
                'year' => '2024',
                'category' => 'Sistem Informasi',
                'status' => 'Selesai',
                'description' => 'Pengembangan portal akademik untuk pengelolaan data perkuliahan, nilai, dan presensi yang terintegrasi dengan basis data kampus.',
                'tech_stack' => array (
  0 => 'Laravel',
  1 => 'MySQL',
  2 => 'React',
  3 => 'REST API',
),
                'image_url' => null,
                'link' => 'https://polsri.ac.id',
                'sort_order' => 1,
            ]
        );
        \App\Models\Project::updateOrCreate(
            ['id' => 11],
            [
                'title' => 'Aplikasi Point of Sale & Inventori UMKM',
                'client' => 'UMKM Mitra Binaan',
                'year' => '2023',
                'category' => 'Aplikasi Bisnis',
                'status' => 'Selesai',
                'description' => 'Aplikasi kasir dan manajemen stok untuk pelaku usaha kecil dengan laporan penjualan real-time dan manajemen produk.',
                'tech_stack' => array (
  0 => 'PHP',
  1 => 'MySQL',
  2 => 'Bootstrap',
  3 => 'Chart.js',
),
                'image_url' => null,
                'link' => 'https://polsri.ac.id',
                'sort_order' => 2,
            ]
        );
        \App\Models\Project::updateOrCreate(
            ['id' => 12],
            [
                'title' => 'Sistem Monitoring Data Statistik Daerah',
                'client' => 'Dinas Instansi Pemerintah',
                'year' => '2022',
                'category' => 'Data & Analitik',
                'status' => 'Selesai',
                'description' => 'Platform visualisasi dan monitoring data statistik dengan fitur dashboard analitik untuk mendukung pengambilan keputusan.',
                'tech_stack' => array (
  0 => 'React',
  1 => 'Node.js',
  2 => 'MongoDB',
  3 => 'D3.js',
),
                'image_url' => null,
                'link' => 'https://polsri.ac.id',
                'sort_order' => 3,
            ]
        );
        \App\Models\Project::updateOrCreate(
            ['id' => 13],
            [
                'title' => 'Digitalisasi Administrasi Koperasi',
                'client' => 'Koperasi Sekunder',
                'year' => '2021',
                'category' => 'Aplikasi Bisnis',
                'status' => 'Selesai',
                'description' => 'Sistem pengelolaan simpan pinjam dan keanggotaan koperasi berbasis web dengan laporan keuangan otomatis.',
                'tech_stack' => array (
  0 => 'Laravel',
  1 => 'MySQL',
  2 => 'Tailwind CSS',
),
                'image_url' => null,
                'link' => 'https://polsri.ac.id',
                'sort_order' => 4,
            ]
        );

    }
}

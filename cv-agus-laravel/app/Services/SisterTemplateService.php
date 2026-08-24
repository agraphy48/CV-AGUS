<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SisterTemplateService
{
    /**
     * @var array<string, array{headers: array<string, string>, example: array<string, string>}>
     */
    private array $definitions = [
        'pendidikan' => [
            'headers' => [
                'kode_mk' => 'Kode MK',
                'nama_mata_kuliah' => 'Nama Mata Kuliah',
                'nama_mata_kuliah_inggris' => 'Nama Mata Kuliah (Inggris)',
                'semester' => 'Semester',
                'sks' => 'SKS',
                'program_studi' => 'Program Studi',
                'kategori' => 'Kategori',
                'deskripsi' => 'Deskripsi',
            ],
            'example' => [
                'kode_mk' => 'MI203',
                'nama_mata_kuliah' => 'Pemrograman Web',
                'nama_mata_kuliah_inggris' => 'Web Programming',
                'semester' => '3',
                'sks' => '3',
                'program_studi' => 'D3 Manajemen Informatika',
                'kategori' => 'Teori & Praktikum',
                'deskripsi' => 'Konsep dan implementasi pengembangan aplikasi web modern.',
            ],
        ],
        'penelitian' => [
            'headers' => [
                'tahun' => 'Tahun',
                'judul_penelitian' => 'Judul Penelitian',
                'penulis' => 'Penulis',
                'jenis' => 'Jenis',
                'nama_jurnal_prosiding' => 'Nama Jurnal/Prosiding',
                'penerbit' => 'Penerbit',
                'indeksasi' => 'Indeksasi',
                'doi' => 'DOI',
                'url' => 'URL',
                'jumlah_sitasi' => 'Jumlah Sitasi',
                'abstrak' => 'Abstrak',
                'kata_kunci' => 'Kata Kunci',
            ],
            'example' => [
                'tahun' => '2024',
                'judul_penelitian' => 'Optimasi Kinerja Query Basis Data Menggunakan Indeks Komposit',
                'penulis' => 'Agus Setiawan, M. Imanullah',
                'jenis' => 'Jurnal',
                'nama_jurnal_prosiding' => 'Jurnal Teknologi Informasi dan Ilmu Komputer (JTIIK)',
                'penerbit' => 'Universitas Brawijaya',
                'indeksasi' => 'SINTA 2',
                'doi' => '10.25126/jtiik.2024.123456',
                'url' => 'https://jtiik.ub.ac.id/index.php/jtiik/article/view/12345',
                'jumlah_sitasi' => '8',
                'abstrak' => 'Penelitian ini mengkaji penerapan indeks komposit pada basis data sistem informasi akademik.',
                'kata_kunci' => 'database optimization, composite index, query performance',
            ],
        ],
        'pengabdian' => [
            'headers' => [
                'tahun' => 'Tahun',
                'judul_pengabdian' => 'Judul Pengabdian',
                'lokasi' => 'Lokasi',
                'mitra' => 'Mitra',
                'kelompok_sasaran' => 'Kelompok Sasaran',
                'deskripsi' => 'Deskripsi',
                'luaran' => 'Luaran',
                'sumber_dana' => 'Sumber Dana',
            ],
            'example' => [
                'tahun' => '2024',
                'judul_pengabdian' => 'Pelatihan Pengembangan Website Desa Wisata',
                'lokasi' => 'Desa Wisata Pulau Kemaro, Palembang',
                'mitra' => 'Dinas Pariwisata Kota Palembang',
                'kelompok_sasaran' => 'Kelompok Sadar Wisata (Pokdarwis)',
                'deskripsi' => 'Pelatihan pengembangan website desa wisata untuk meningkatkan promosi wisata.',
                'luaran' => 'Website desa wisata, Modul pelatihan, Pendampingan teknis',
                'sumber_dana' => 'PNBP POLSRI',
            ],
        ],
    ];

    public function categories(): array
    {
        return array_keys($this->definitions);
    }

    public function build(string $category): Spreadsheet
    {
        if (!isset($this->definitions[$category])) {
            throw new \InvalidArgumentException("Unknown Sister import category: {$category}");
        }

        $def = $this->definitions[$category];
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(ucfirst($category));

        $col = 1;
        foreach ($def['headers'] as $key => $label) {
            $coord = Coordinate::stringFromColumnIndex($col) . '1';
            $sheet->setCellValue($coord, $label);
            $sheet->getStyle($coord)->getFont()->setBold(true);
            $sheet->getStyle($coord)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setRGB('F59E0B');
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($col))->setWidth(28);
            $col++;
        }

        $col = 1;
        foreach ($def['headers'] as $key => $label) {
            $coord = Coordinate::stringFromColumnIndex($col) . '2';
            $sheet->setCellValue($coord, $def['example'][$key] ?? '');
            $col++;
        }

        $sheet->freezePane('A2');

        return $spreadsheet;
    }
}

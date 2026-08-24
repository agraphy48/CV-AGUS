<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Concerns\HasSisterImportActions;
use App\Filament\Resources\CourseResource;
use App\Services\SisterImportService;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCourses extends ListRecords
{
    use HasSisterImportActions;

    protected static string $resource = CourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->sisterImportActions('pendidikan', function (array $row, SisterImportService $service): ?array {
                if ($row['kode_mk'] === '' || $row['nama_mata_kuliah'] === '') {
                    return null;
                }

                $category = in_array($row['kategori'], ['Teori', 'Praktikum', 'Teori & Praktikum'], true)
                    ? $row['kategori']
                    : 'Teori & Praktikum';

                return [
                    'code' => $row['kode_mk'],
                    'title' => $row['nama_mata_kuliah'],
                    'english_title' => $row['nama_mata_kuliah_inggris'] ?: $row['nama_mata_kuliah'],
                    'semester' => (int) ($row['semester'] ?: 1),
                    'sks' => (int) ($row['sks'] ?: 2),
                    'category' => $category,
                    'program' => $row['program_studi'] ?: 'D3 Manajemen Informatika',
                    'description' => $row['deskripsi'] ?: '-',
                    'learning_outcomes' => [],
                    'syllabus' => [],
                    'recommended_textbooks' => [],
                    'icon_name' => 'BookOpen',
                ];
            }),
            Actions\CreateAction::make()
                ->label('Tambah Baru')
                ->icon('heroicon-o-plus'),
        ];
    }
}

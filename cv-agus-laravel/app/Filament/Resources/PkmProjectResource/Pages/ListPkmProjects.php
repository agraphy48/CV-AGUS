<?php

namespace App\Filament\Resources\PkmProjectResource\Pages;

use App\Filament\Concerns\HasSisterImportActions;
use App\Filament\Resources\PkmProjectResource;
use App\Services\SisterImportService;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPkmProjects extends ListRecords
{
    use HasSisterImportActions;

    protected static string $resource = PkmProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ...$this->sisterImportActions('pengabdian', function (array $row, SisterImportService $service): ?array {
                if ($row['judul_pengabdian'] === '') {
                    return null;
                }

                return [
                    'title' => $row['judul_pengabdian'],
                    'year' => (int) ($row['tahun'] ?: date('Y')),
                    'location' => $row['lokasi'] ?: '-',
                    'target_community' => $row['kelompok_sasaran'] ?: '-',
                    'partner' => $row['mitra'] ?: '-',
                    'description' => $row['deskripsi'] ?: '-',
                    'outcomes' => $service->splitList($row['luaran']),
                    'funding_source' => $row['sumber_dana'] ?: null,
                ];
            }),
            Actions\CreateAction::make()
                ->label('Tambah Baru')
                ->icon('heroicon-o-plus'),
        ];
    }
}

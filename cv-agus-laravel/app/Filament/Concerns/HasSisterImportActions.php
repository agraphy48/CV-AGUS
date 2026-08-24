<?php

namespace App\Filament\Concerns;

use App\Services\SisterImportService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

trait HasSisterImportActions
{
    /**
     * Build the "Unduh Template Sister" + "Import dari Sister" header actions.
     *
     * @param callable(array<string,string>, SisterImportService): (array|null) $mapRowToAttributes
     *        Return null to skip a row (e.g. missing required column).
     */
    protected function sisterImportActions(string $category, callable $mapRowToAttributes): array
    {
        return [
            Action::make('sisterTemplate')
                ->label('Unduh Template Sister')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->url(route('sister.template', $category))
                ->openUrlInNewTab(),

            Action::make('sisterImport')
                ->label('Import dari Sister')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('info')
                ->modalDescription('Untuk kolom yang berisi beberapa nilai (Penulis, Kata Kunci, Luaran), pisahkan tiap nilai dengan koma.')
                ->form([
                    FileUpload::make('file')
                        ->label('File Excel/CSV Sister')
                        ->helperText('Gunakan template yang sudah diunduh, isi datanya, lalu upload di sini.')
                        ->required()
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv',
                        ])
                        ->disk('local')
                        ->directory('sister-imports')
                        ->visibility('private'),
                ])
                ->action(function (array $data) use ($mapRowToAttributes, $category) {
                    $absolutePath = Storage::disk('local')->path($data['file']);
                    $service = app(SisterImportService::class);
                    $rows = $service->readRows($absolutePath);

                    $model = static::getResource()::getModel();
                    $created = 0;
                    $skipped = 0;

                    foreach ($rows as $row) {
                        $attributes = $mapRowToAttributes($row, $service);
                        if ($attributes === null) {
                            $skipped++;
                            continue;
                        }
                        $model::create($attributes);
                        $created++;
                    }

                    Storage::disk('local')->delete($data['file']);

                    Notification::make()
                        ->title("Import {$category} selesai")
                        ->body("{$created} data ditambahkan" . ($skipped > 0 ? ", {$skipped} baris dilewati (kolom wajib kosong)." : '.'))
                        ->success()
                        ->send();
                }),
        ];
    }
}

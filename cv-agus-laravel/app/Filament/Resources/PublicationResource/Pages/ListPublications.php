<?php

namespace App\Filament\Resources\PublicationResource\Pages;

use App\Filament\Resources\PublicationResource;
use App\Services\GoogleScholarService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListPublications extends ListRecords
{
    protected static string $resource = PublicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('syncGoogleScholar')
                ->label('Sync Google Scholar')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Sinkronisasi Google Scholar')
                ->modalDescription('Ambil publikasi terbaru dari akun Google Scholar dan tambahkan otomatis ke daftar. Data yang sudah ada hanya diperbarui jumlah sitasinya.')
                ->modalSubmitActionLabel('Mulai Sinkronisasi')
                ->action(function (): void {
                    $service = app(GoogleScholarService::class);

                    try {
                        $publications = $service->fetchPublications();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Gagal mengambil data dari Google Scholar')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();

                        return;
                    }

                    if (count($publications) === 0) {
                        Notification::make()
                            ->title('Tidak ada publikasi ditemukan')
                            ->body('Periksa kembali ID Google Scholar dan koneksi internet.')
                            ->warning()
                            ->send();

                        return;
                    }

                    $stats = $service->sync($publications);

                    Notification::make()
                        ->title('Sinkronisasi selesai')
                        ->body("Ditambahkan: {$stats['added']} • Diperbarui: {$stats['updated']}")
                        ->success()
                        ->send();

                    $this->resetTable();
                }),
            Actions\CreateAction::make()
                ->label('Tambah Baru')
                ->icon('heroicon-o-plus'),
        ];
    }
}

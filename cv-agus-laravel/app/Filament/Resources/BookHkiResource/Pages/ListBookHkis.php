<?php

namespace App\Filament\Resources\BookHkiResource\Pages;

use App\Filament\Resources\BookHkiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBookHkis extends ListRecords
{
    protected static string $resource = BookHkiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Baru')
                ->icon('heroicon-o-plus'),
        ];
    }
}

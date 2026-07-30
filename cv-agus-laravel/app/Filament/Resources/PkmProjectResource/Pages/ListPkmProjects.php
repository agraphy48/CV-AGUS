<?php

namespace App\Filament\Resources\PkmProjectResource\Pages;

use App\Filament\Resources\PkmProjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPkmProjects extends ListRecords
{
    protected static string $resource = PkmProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Tambah Baru')
                ->icon('heroicon-o-plus'),
        ];
    }
}

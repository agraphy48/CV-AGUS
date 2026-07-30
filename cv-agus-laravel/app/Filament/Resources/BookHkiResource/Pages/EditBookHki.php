<?php

namespace App\Filament\Resources\BookHkiResource\Pages;

use App\Filament\Resources\BookHkiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBookHki extends EditRecord
{
    protected static string $resource = BookHkiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

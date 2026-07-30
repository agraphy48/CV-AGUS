<?php

namespace App\Filament\Resources\PkmProjectResource\Pages;

use App\Filament\Resources\PkmProjectResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPkmProject extends EditRecord
{
    protected static string $resource = PkmProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

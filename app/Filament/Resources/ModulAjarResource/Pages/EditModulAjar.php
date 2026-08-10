<?php

namespace App\Filament\Resources\ModulAjarResource\Pages;

use App\Filament\Resources\ModulAjarResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditModulAjar extends EditRecord
{
    protected static string $resource = ModulAjarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\ModulAjarResource\Pages;

use App\Filament\Resources\ModulAjarResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListModulAjars extends ListRecords
{
    protected static string $resource = ModulAjarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

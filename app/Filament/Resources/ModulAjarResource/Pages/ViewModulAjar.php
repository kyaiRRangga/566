<?php

namespace App\Filament\Resources\ModulAjarResource\Pages;

use App\Filament\Resources\ModulAjarResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewModulAjar extends ViewRecord
{
    protected static string $resource = ModulAjarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->color('success')
                ->visible(fn () => auth()->user()?->isGuru() || auth()->user()?->isAdmin()),
        ];
    }
}

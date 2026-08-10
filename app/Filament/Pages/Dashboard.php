<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\TugasBelumDikerjakan;
use App\Filament\Widgets\TugasMenungguTable;
use App\Filament\Widgets\UserRoleDistribution;
use App\Filament\Widgets\WelcomeBanner;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Dashboard';

    public function getColumns(): int|string|array
    {
        return 3;
    }

    public function getWidgets(): array
    {
        return [
            WelcomeBanner::class,
            StatsOverview::class,
            UserRoleDistribution::class,
            TugasMenungguTable::class,
            TugasBelumDikerjakan::class,
        ];
    }
}

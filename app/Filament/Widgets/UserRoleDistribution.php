<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class UserRoleDistribution extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Peran Pengguna';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $siswa = User::where('role', User::ROLE_SISWA)->count();
        $guru = User::where('role', User::ROLE_GURU)->count();
        $admin = User::where('role', User::ROLE_ADMIN)->count();

        return [
            'datasets' => [
                [
                    'data' => [$siswa, $guru, $admin],
                    'backgroundColor' => ['#10b981', '#3b82f6', '#ec4899'],
                ],
            ],
            'labels' => ['Siswa', 'Guru', 'Admin'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }
}

<?php

namespace App\Filament\Widgets;

use App\Models\Materi;
use App\Models\PengumpulanTugas;
use App\Models\Pertemuan;
use App\Models\Presensi;
use App\Models\Tugas;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();

        if ($user?->isAdmin()) {
            return [
                Stat::make('Total Pengguna', User::count())
                    ->description('Seluruh civitas akademik')
                    ->descriptionIcon('heroicon-m-users')
                    ->color('success'),
                Stat::make('Total Bahan Ajar', Materi::count())
                    ->description('Modul materi aktif')
                    ->descriptionIcon('heroicon-m-book-open')
                    ->color('success'),
                Stat::make('Total Penugasan', Tugas::count())
                    ->description('Tugas beredar di sistem')
                    ->descriptionIcon('heroicon-m-clipboard-document-list')
                    ->color('warning'),
                Stat::make('Total Sesi Kelas', Pertemuan::count())
                    ->description('Sesi pertemuan & absensi')
                    ->descriptionIcon('heroicon-m-calendar-days')
                    ->color('danger'),
            ];
        }

        if ($user?->isGuru()) {
            return [
                Stat::make('Materi Saya', Materi::where('guru_id', $user->id)->count())
                    ->description('Bahan ajar yang Anda buat')
                    ->descriptionIcon('heroicon-m-book-open')
                    ->color('success'),
                Stat::make('Penugasan Aktif', Tugas::where('guru_id', $user->id)->count())
                    ->description('Tugas yang Anda berikan')
                    ->descriptionIcon('heroicon-m-clipboard-document-list')
                    ->color('warning'),
                Stat::make('Sesi Pertemuan Terbuka', Pertemuan::where('guru_id', $user->id)->where('is_open', true)->count())
                    ->description('Absensi sedang berlangsung')
                    ->descriptionIcon('heroicon-m-calendar-days')
                    ->color('success'),
            ];
        }

        if ($user?->isSiswa()) {
            $completed = PengumpulanTugas::where('siswa_id', $user->id)->count();
            $kehadiran = Presensi::where('siswa_id', $user->id)->count();

            return [
                Stat::make('Tugas Diselesaikan', $completed)
                    ->description('Tugas yang sudah disubmit')
                    ->descriptionIcon('heroicon-m-check-circle')
                    ->color('success'),
                Stat::make('Total Kehadiran', $kehadiran)
                    ->description('Grafik kehadiran Anda')
                    ->descriptionIcon('heroicon-m-check-badge')
                    ->color('info'),
                Stat::make('Total Bahan Ajar', Materi::count())
                    ->description('Materi tersedia untuk dipelajari')
                    ->descriptionIcon('heroicon-m-book-open')
                    ->color('success'),
            ];
        }

        return [];
    }
}

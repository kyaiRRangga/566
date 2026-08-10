<?php

namespace App\Filament\Widgets;

use App\Models\PengumpulanTugas;
use App\Models\Tugas;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TugasBelumDikerjakan extends BaseWidget
{
    protected static ?string $heading = 'Tugas yang Belum Anda Kerjakan';

    protected int|string|array $columnSpan = 2;

    public function table(Table $table): Table
    {
        $siswaId = auth()->id();

        $doneIds = PengumpulanTugas::where('siswa_id', $siswaId)->pluck('tugas_id');

        return $table
            ->query(
                Tugas::query()->whereNotIn('id', $doneIds)
            )
            ->columns([
                TextColumn::make('judul')
                    ->label('Judul Tugas')
                    ->weight('bold'),
                TextColumn::make('guru.name')
                    ->label('Diberikan Oleh'),
                TextColumn::make('created_at')
                    ->label('Tenggat Terbitkan')
                    ->badge()
                    ->color('danger')
                    ->dateTime('d M Y'),
            ])
            ->actions([
                Tables\Actions\Action::make('kerjakan')
                    ->label('Kerjakan Sekarang')
                    ->icon('heroicon-m-pencil-square')
                    ->color('success')
                    ->action(function (Tugas $record): void {
                        redirect()->to(TugasResource::getUrl('view', ['record' => $record->id]));
                    }),
            ])
            ->paginated(false);
    }

    public static function canView(): bool
    {
        return auth()->user()?->isSiswa() ?? false;
    }
}

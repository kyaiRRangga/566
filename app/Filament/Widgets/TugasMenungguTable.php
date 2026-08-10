<?php

namespace App\Filament\Widgets;

use App\Models\PengumpulanTugas;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TugasMenungguTable extends BaseWidget
{
    protected static ?string $heading = 'Perlu Tindakan: Tugas Menunggu Validasi';

    protected int|string|array $columnSpan = 2;

    public function table(Table $table): Table
    {
        $guruId = auth()->id();

        return $table
            ->query(
                PengumpulanTugas::query()
                    ->where('status_validasi', PengumpulanTugas::STATUS_MENUNGGU)
                    ->whereHas('tugas', fn ($q) => $q->where('guru_id', $guruId))
            )
            ->columns([
                TextColumn::make('siswa.name')
                    ->label('Nama Siswa')
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('tugas.judul')
                    ->label('Judul Tugas'),
                TextColumn::make('updated_at')
                    ->label('Waktu Submit')
                    ->badge()
                    ->color('warning')
                    ->dateTime('d M Y, H:i'),
            ])
            ->actions([
                Tables\Actions\Action::make('beri_nilai')
                    ->label('Beri Nilai')
                    ->icon('heroicon-m-plus')
                    ->color('success')
                    ->action(function (PengumpulanTugas $record): void {
                        redirect()->to(TugasResource::getUrl('view', ['record' => $record->tugas_id]));
                    }),
            ])
            ->paginated(false);
    }

    public static function canView(): bool
    {
        return auth()->user()?->isGuru() ?? false;
    }
}

<?php

namespace App\Filament\Resources\PertemuanResource\RelationManagers;

use App\Models\Presensi;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PresensiRelationManager extends RelationManager
{
    protected static string $relationship = 'presensis';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('status')
                    ->label('Status Kehadiran')
                    ->required()
                    ->options(Presensi::getStatuses()),
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                TextColumn::make('siswa.name')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => Presensi::getStatuses()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        Presensi::STATUS_HADIR => 'success',
                        Presensi::STATUS_SAKIT => 'warning',
                        Presensi::STATUS_ALPA => 'danger',
                        Presensi::STATUS_IZIN => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('keterangan')
                    ->label('Keterangan/Alasan')
                    ->limit(40)
                    ->placeholder('-'),
                TextColumn::make('updated_at')
                    ->label('Waktu Rekam')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(Presensi::getStatuses()),
            ])
            ->actions([
                Tables\Actions\Action::make('ubah_status')
                    ->label('Ubah Status')
                    ->icon('heroicon-m-pencil-square')
                    ->color('success')
                    ->modalWidth('sm')
                    ->visible(fn () => auth()->user()?->isGuru() || auth()->user()?->isAdmin())
                    ->form([
                        Select::make('status')
                            ->label('Status Kehadiran')
                            ->required()
                            ->options([
                                'hadir' => 'Hadir',
                                'sakit' => 'Sakit',
                                'izin' => 'Izin',
                                'alpa' => 'Alpa (Tanpa Keterangan)',
                            ]),
                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3),
                    ])
                    ->fillForm(fn (Presensi $record): array => [
                        'status' => $record->status,
                        'keterangan' => $record->keterangan,
                    ])
                    ->action(function (array $data, Presensi $record): void {
                        $record->update($data);
                    }),
                Tables\Actions\Action::make('isi_kehadiran')
                    ->label('Isi Kehadiran')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->modalWidth('md')
                    ->visible(function (Presensi $record) {
                        $user = auth()->user();

                        if (! $user?->isSiswa()) {
                            return false;
                        }

                        return $record->pertemuan->is_open && $record->siswa_id === $user->id;
                    })
                    ->form([
                        Select::make('status')
                            ->label('Status Kehadiran')
                            ->required()
                            ->options([
                                'hadir' => 'Hadir',
                                'sakit' => 'Sakit',
                                'izin' => 'Izin',
                                'alpa' => 'Alpa (Tanpa Keterangan)',
                            ]),
                        Textarea::make('keterangan')
                            ->label('Keterangan (Lampiran/Surat)')
                            ->rows(3),
                    ])
                    ->action(function (array $data, Presensi $record): void {
                        $record->update($data);
                    }),
            ])
            ->bulkActions([]);
    }
}

<?php

namespace App\Filament\Resources\TugasResource\RelationManagers;

use App\Models\PengumpulanTugas;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PengumpulanTugasRelationManager extends RelationManager
{
    protected static string $relationship = 'pengumpulanTugas';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('link_gdrive')
                    ->label('Tautan File Tugas')
                    ->url(),
                Textarea::make('komentar_siswa')
                    ->label('Catatan dari Siswa'),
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
                TextColumn::make('status_validasi')
                    ->label('Status Sistem')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => PengumpulanTugas::getStatuses()[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        PengumpulanTugas::STATUS_MENUNGGU => 'warning',
                        PengumpulanTugas::STATUS_VALID => 'success',
                        PengumpulanTugas::STATUS_TIDAK_VALID => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('nilai')
                    ->label('Nilai Akhir')
                    ->placeholder('-'),
                TextColumn::make('updated_at')
                    ->label('Waktu Aksi')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_validasi')
                    ->label('Status')
                    ->options(PengumpulanTugas::getStatuses()),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Pengumpulan')
                    ->color('success'),
            ])
            ->actions([
                Tables\Actions\Action::make('pengecekan_nilai')
                    ->label('Pengecekan & Nilai')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->modalWidth('6xl')
                    ->modalHeading('Pengecekan & Penilaian Tugas')
                    ->visible(fn () => auth()->user()?->isGuru() || auth()->user()?->isAdmin())
                    ->form([
                        Placeholder::make('preview_tugas')
                            ->label('Preview Tugas Siswa')
                            ->content(fn (PengumpulanTugas $record) => view('components.iframe-preview', ['url' => resolveMediaUrl($record->link_gdrive)])),
                        Textarea::make('komentar_siswa')
                            ->label('Catatan dari Siswa')
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('status_validasi')
                            ->label('Status Validasi Tugas')
                            ->required()
                            ->options([
                                'valid' => 'Terima',
                                'tidak_valid' => 'Tolak – Minta Revisi',
                            ]),
                        TextInput::make('nilai')
                            ->label('Berikan Nilai Akhir')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100),
                        Textarea::make('catatan_guru')
                            ->label('Catatan/Feedback Tambahan'),
                    ])
                    ->fillForm(fn (PengumpulanTugas $record): array => [
                        'status_validasi' => $record->status_validasi === 'menunggu' ? null : $record->status_validasi,
                        'nilai' => $record->nilai,
                        'catatan_guru' => $record->catatan_guru,
                    ])
                    ->action(function (array $data, PengumpulanTugas $record): void {
                        $record->update([
                            'status_validasi' => $data['status_validasi'],
                            'nilai' => $data['nilai'] ?? null,
                            'catatan_guru' => $data['catatan_guru'] ?? null,
                        ]);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->color('danger'),
                ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PertemuanResource\Pages;
use App\Filament\Resources\PertemuanResource\RelationManagers;
use App\Models\Pertemuan;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PertemuanResource extends Resource
{
    protected static ?string $model = Pertemuan::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Sesi Pertemuan';

    protected static ?string $modelLabel = 'Sesi Pertemuan';

    protected static ?string $pluralModelLabel = 'Sesi Pertemuan';

    protected static ?string $navigationGroup = 'Akademik';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('modul_ajar_id')
                    ->label('Modul Terkait')
                    ->relationship('modulAjar', 'mata_pelajaran')
                    ->searchable()
                    ->preload(),
                TextInput::make('judul')
                    ->label('Topik Pertemuan')
                    ->required()
                    ->maxLength(255),
                DateTimePicker::make('waktu_mulai')
                    ->label('Jadwal Pelaksanaan')
                    ->required(),
                Toggle::make('is_open')
                    ->label('Buka Presensi')
                    ->default(false),
                Textarea::make('deskripsi')
                    ->label('Agenda / Deskripsi Singkat')
                    ->rows(4),
            ])
            ->columns(1);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Sesi Pertemuan')
                    ->schema([
                        TextEntry::make('judul')->label('Topik Pertemuan'),
                        TextEntry::make('waktu_mulai')
                            ->label('Jadwal Pelaksanaan')
                            ->badge()
                            ->color('warning')
                            ->dateTime('d M Y, H:i'),
                        TextEntry::make('deskripsi')
                            ->label('Agenda / Deskripsi Singkat')
                            ->placeholder('-'),
                        TextEntry::make('is_open')
                            ->label('Status Presensi')
                            ->badge()
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Terbuka' : 'Tertutup')
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                    ])
                    ->columns(3),
                Section::make('Materi Pembelajaran')
                    ->description('Diambil dari Bahan Ajar yang terhubung melalui Modul Ajar.')
                    ->schema([
                        TextEntry::make('modulAjar.materi.judul')
                            ->label('Topik Materi')
                            ->placeholder('-'),
                        TextEntry::make('modulAjar.materi.konten')
                            ->label('Uraian Materi')
                            ->html()
                            ->placeholder('-'),
                        TextEntry::make('modulAjar.materi.lampiran_link')
                            ->label('Media Eksternal (Video/Dokumen)')
                            ->visible(fn (Pertemuan $record) => filled($record->modulAjar?->materi?->lampiran_link))
                            ->url(fn (Pertemuan $record) => $record->modulAjar->materi->lampiran_link)
                            ->openUrlInNewTab()
                            ->color('info'),
                        ViewEntry::make('lampiran_preview')
                            ->label('Pratinjau Media')
                            ->view('components.media-preview')
                            ->visible(function (Pertemuan $record) {
                                $materi = $record->modulAjar?->materi;

                                return filled($materi?->lampiran_file) || filled($materi?->lampiran_link);
                            }),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Sesi Pertemuan')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('modulAjar.mata_pelajaran')
                    ->label('Modul Terkait')
                    ->badge()
                    ->color('info')
                    ->placeholder('-'),
                TextColumn::make('waktu_mulai')
                    ->label('Waktu Mulai')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                ToggleColumn::make('is_open')
                    ->label('Status Presensi')
                    ->onColor('success')
                    ->offColor('gray')
                    ->onIcon('heroicon-m-check-circle')
                    ->offIcon('heroicon-m-x-circle'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_open')
                    ->label('Presensi Terbuka'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->color('info'),
                Tables\Actions\EditAction::make()
                    ->color('success'),
                Tables\Actions\DeleteAction::make()
                    ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->color('danger'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PresensiRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPertemuans::route('/'),
            'create' => Pages\CreatePertemuan::route('/create'),
            'view' => Pages\ViewPertemuan::route('/{record}'),
            'edit' => Pages\EditPertemuan::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('modulAjar.materi');
    }

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user?->isAdmin() || $user?->isGuru() || $user?->isSiswa();
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isGuru() ?? false;
    }

    public static function canEdit(mixed $record): bool
    {
        return auth()->user()?->isGuru() || auth()->user()?->isAdmin();
    }

    public static function canDelete(mixed $record): bool
    {
        return auth()->user()?->isGuru() || auth()->user()?->isAdmin();
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MateriResource\Pages;
use App\Models\Materi;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MateriResource extends Resource
{
    protected static ?string $model = Materi::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Bahan Ajar';

    protected static ?string $modelLabel = 'Bahan Ajar';

    protected static ?string $pluralModelLabel = 'Bahan Ajars';

    protected static ?string $navigationGroup = 'E-Learning';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('guru_id')
                    ->label('Guru Pengampu')
                    ->relationship('guru', 'name')
                    ->default(fn (): ?int => auth()->user()?->isGuru() ? auth()->id() : null)
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('judul')
                    ->label('Judul Materi')
                    ->required()
                    ->maxLength(255),
                RichEditor::make('konten')
                    ->label('Isi Materi')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('lampiran_file')
                    ->label('Unggah File Lampiran (Opsional)')
                    ->disk(config('filament.default_filesystem_disk'))
                    ->directory('lampiran')
                    ->columnSpanFull(),
                TextInput::make('lampiran_link')
                    ->label('Tautan Referensi Eksternal (Opsional)')
                    ->url()
                    ->placeholder('https://')
                    ->columnSpanFull(),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Judul Materi')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('guru.name')
                    ->label('Guru Pengampu')
                    ->sortable(),
                TextColumn::make('modulAjars_count')
                    ->label('Lihat Modul Ajar')
                    ->color('warning')
                    ->formatStateUsing(fn ($record) => $record->modulAjars()->exists() ? 'Lihat Modul Ajar' : null)
                    ->url(fn (Materi $record): ?string => $record->modulAjars()->exists()
                        ? ModulAjarResource::getUrl('view', ['record' => $record->modulAjars()->first()->id])
                        : null)
                    ->visible(fn () => auth()->user()?->isAdmin() || auth()->user()?->isGuru()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('guru_id')
                    ->label('Guru Pengampu')
                    ->relationship('guru', 'name'),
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

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Utama')
                    ->schema([
                        TextEntry::make('judul')->label('Judul Materi'),
                        TextEntry::make('guru.name')->label('Guru Pengampu'),
                        TextEntry::make('created_at')
                            ->label('Diterbitkan Pada')
                            ->dateTime('d M Y'),
                    ])
                    ->columns(3),
                Section::make('Konten Pembelajaran')
                    ->schema([
                        TextEntry::make('konten')
                            ->label('')
                            ->html(),
                    ]),
                Section::make('Lampiran & Referensi Eksternal')
                    ->schema([
                        TextEntry::make('lampiran_file')
                            ->label('File Lampiran')
                            ->visible(fn ($state) => filled($state))
                            ->formatStateUsing(fn ($state) => $state)
                            ->url(fn ($state) => resolveMediaUrl($state))
                            ->openUrlInNewTab()
                            ->color('info'),
                        TextEntry::make('lampiran_link')
                            ->label('Tautan Referensi Eksternal')
                            ->visible(fn ($state) => filled($state))
                            ->url(fn ($state) => $state)
                            ->openUrlInNewTab()
                            ->color('info'),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMateris::route('/'),
            'create' => Pages\CreateMateri::route('/create'),
            'view' => Pages\ViewMateri::route('/{record}'),
            'edit' => Pages\EditMateri::route('/{record}/edit'),
        ];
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

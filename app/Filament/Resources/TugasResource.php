<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TugasResource\Pages;
use App\Filament\Resources\TugasResource\RelationManagers;
use App\Models\Tugas;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TugasResource extends Resource
{
    protected static ?string $model = Tugas::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Penugasan';

    protected static ?string $modelLabel = 'Penugasan';

    protected static ?string $pluralModelLabel = 'Penugasan';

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
                    ->label('Judul Tugas')
                    ->required()
                    ->maxLength(255),
                RichEditor::make('instruksi_pengumpulan')
                    ->label('Instruksi Tugas')
                    ->required(),
                TextInput::make('link_gdrive')
                    ->label('Tautan Folder Google Drive (Opsional)')
                    ->url()
                    ->helperText('Tempelkan tautan folder Google Drive yang berisi instruksi/dokumen pendukung.'),
                Textarea::make('deskripsi')
                    ->label('Instruksi Tambahan Pengumpulan (Opsional)')
                    ->placeholder('Contoh: Buat folder dengan format NAMA_KELAS, lalu upload file tugas ke dalamnya.')
                    ->rows(4),
            ])
            ->columns(1);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Penugasan')
                    ->schema([
                        TextEntry::make('judul')->label('Judul Tugas'),
                        TextEntry::make('guru.name')->label('Diberikan Oleh'),
                        TextEntry::make('created_at')
                            ->label('Waktu Diterbitkan')
                            ->dateTime('d M Y, H:i'),
                    ])
                    ->columns(3),
                Section::make('Instruksi Pengerjaan')
                    ->schema([
                        TextEntry::make('instruksi_pengumpulan')
                            ->label('')
                            ->html(),
                    ]),
                Section::make('Instruksi Tambahan')
                    ->schema([
                        TextEntry::make('deskripsi')
                            ->label('')
                            ->placeholder('-'),
                        TextEntry::make('link_gdrive')
                            ->label('Tautan Folder Google Drive')
                            ->visible(fn ($state) => filled($state))
                            ->url(fn ($state) => $state)
                            ->openUrlInNewTab()
                            ->color('info'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Judul Tugas')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('guru.name')
                    ->label('Diberikan Oleh'),
                TextColumn::make('pengumpulanTugas_count')
                    ->label('Total Pengumpulan')
                    ->counts('pengumpulanTugas')
                    ->badge()
                    ->color('info'),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                //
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
            RelationManagers\PengumpulanTugasRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTugas::route('/'),
            'create' => Pages\CreateTugas::route('/create'),
            'view' => Pages\ViewTugas::route('/{record}'),
            'edit' => Pages\EditTugas::route('/{record}/edit'),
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

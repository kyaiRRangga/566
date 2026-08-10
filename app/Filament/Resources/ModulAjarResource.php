<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ModulAjarResource\Pages;
use App\Models\ModulAjar;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\Tabs as InfolistTabs;
use Filament\Infolists\Components\Tabs\Tab as InfolistTab;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ModulAjarResource extends Resource
{
    protected static ?string $model = ModulAjar::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Modul Ajar';

    protected static ?string $modelLabel = 'Modul Ajar';

    protected static ?string $pluralModelLabel = 'Modul Ajars';

    protected static ?string $navigationGroup = 'E-Learning';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Modul Ajar')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Informasi Umum')
                            ->icon('heroicon-m-information-circle')
                            ->schema([
                                Select::make('materi_id')
                                    ->label('Integrasi Bahan Ajar (Opsional)')
                                    ->relationship('materi', 'judul')
                                    ->searchable()
                                    ->preload()
                                    ->helperText('Tautkan Modul ini dengan Bahan Ajar yang sudah dibuat sebelumnya.')
                                    ->columnSpan(2),
                                TextInput::make('mata_pelajaran')
                                    ->label('Mata Pelajaran')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(1),
                                TextInput::make('jurusan')
                                    ->maxLength(255)
                                    ->columnSpan(1),
                                TextInput::make('penyusun')
                                    ->label('Nama Penyusun')
                                    ->required()
                                    ->maxLength(255)
                                    ->default(fn () => auth()->user()?->name)
                                    ->columnSpan(1),
                                TextInput::make('institusi')
                                    ->default('SMK Indonesia Emas')
                                    ->maxLength(255)
                                    ->columnSpan(1),
                                TextInput::make('tahun_penyusunan')
                                    ->maxLength(255)
                                    ->columnSpan(1),
                                TextInput::make('jenjang_sekolah')
                                    ->placeholder('SMK/Fase F')
                                    ->maxLength(255)
                                    ->columnSpan(1),
                                TextInput::make('alokasi_waktu')
                                    ->placeholder('contoh: 2 × 45 Menit')
                                    ->maxLength(255)
                                    ->columnSpan(1),
                                RichEditor::make('kompetensi_awal')
                                    ->label('Kompetensi Awal (Prasyarat)')
                                    ->columnSpan(2),
                                TagsInput::make('profil_pelajar_pancasila')
                                    ->label('Profil Pelajar Pancasila')
                                    ->placeholder('Tambah dimensi profil pelajar')
                                    ->columnSpan(2),
                                RichEditor::make('sarana_prasarana')
                                    ->label('Sarana Prasarana')
                                    ->columnSpan(2),
                            ])
                            ->columns(2),
                        Tab::make('Komponen Inti')
                            ->icon('heroicon-m-squares-2x2')
                            ->schema([
                                RichEditor::make('tujuan_pembelajaran')
                                    ->label('Tujuan Pembelajaran')
                                    ->required()
                                    ->columnSpanFull(),
                                RichEditor::make('kegiatan_pembelajaran')
                                    ->label('Skenario Kegiatan Pembelajaran')
                                    ->helperText('Uraikan langkah Pendahuluan, Inti, dan Penutup.')
                                    ->columnSpanFull(),
                                RichEditor::make('asesmen')
                                    ->label('Instrumen Asesmen (Diagnostik/Formatif/Sumatif)')
                                    ->columnSpanFull(),
                                RichEditor::make('pengayaan_remedial')
                                    ->label('Program Pengayaan & Remedial')
                                    ->columnSpanFull(),
                            ])
                            ->columns(1),
                        Tab::make('Lampiran')
                            ->icon('heroicon-m-paper-clip')
                            ->schema([
                                FileUpload::make('lkpd_file')
                                    ->label('Lembar Kerja Peserta Didik (LKPD)')
                                    ->disk(config('filament.default_filesystem_disk'))
                                    ->directory('lkpd')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->helperText('Unggah instrumen LKPD dalam format PDF.')
                                    ->columnSpan(2),
                                TextInput::make('link_lampiran')
                                    ->label('Atau Tautkan Link Eksternal (Google Drive / YouTube / Web)')
                                    ->url()
                                    ->helperText('Jika file terlalu besar, Anda bisa menempelkan link Google Drive atau YouTube di sini.')
                                    ->live()
                                    ->columnSpan(2),
                                Placeholder::make('preview_tautan')
                                    ->label('Preview Tautan')
                                    ->content(fn ($get) => view('components.iframe-preview', ['url' => $get('link_lampiran')]))
                                    ->columnSpan(2),
                            ])
                            ->columns(2),
                    ]),
            ])
            ->columns(1);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistTabs::make('Modul Ajar')
                    ->columnSpanFull()
                    ->tabs([
                        InfolistTab::make('Informasi Umum')
                            ->icon('heroicon-m-information-circle')
                            ->schema([
                                TextEntry::make('materi.judul')->label('Integrasi Bahan Ajar')->placeholder('-')->columnSpan(2),
                                TextEntry::make('mata_pelajaran')->label('Mata Pelajaran')->columnSpan(1),
                                TextEntry::make('jurusan')->label('Jurusan')->columnSpan(1),
                                TextEntry::make('penyusun')->label('Nama Penyusun')->columnSpan(1),
                                TextEntry::make('institusi')->label('Institusi')->columnSpan(1),
                                TextEntry::make('tahun_penyusunan')->label('Tahun Penyusunan')->columnSpan(1),
                                TextEntry::make('jenjang_sekolah')->label('Jenjang Sekolah')->columnSpan(1),
                                TextEntry::make('alokasi_waktu')->label('Alokasi Waktu')->columnSpan(1),
                                TextEntry::make('kompetensi_awal')->label('Kompetensi Awal (Prasyarat)')->html()->columnSpan(2),
                                TextEntry::make('profil_pelajar_pancasila')
                                    ->label('Profil Pelajar Pancasila')
                                    ->badge()
                                    ->columnSpan(2),
                                TextEntry::make('sarana_prasarana')->label('Sarana Prasarana')->html()->columnSpan(2),
                            ])
                            ->columns(2),
                        InfolistTab::make('Komponen Inti')
                            ->icon('heroicon-m-squares-2x2')
                            ->schema([
                                TextEntry::make('tujuan_pembelajaran')->label('Tujuan Pembelajaran')->html()->columnSpanFull(),
                                TextEntry::make('kegiatan_pembelajaran')->label('Skenario Kegiatan Pembelajaran')->html()->columnSpanFull(),
                                TextEntry::make('asesmen')->label('Instrumen Asesmen')->html()->columnSpanFull(),
                                TextEntry::make('pengayaan_remedial')->label('Program Pengayaan & Remedial')->html()->columnSpanFull(),
                            ])
                            ->columns(1),
                        InfolistTab::make('Lampiran')
                            ->icon('heroicon-m-paper-clip')
                            ->schema([
                                TextEntry::make('lkpd_file')
                                    ->label('LKPD (PDF)')
                                    ->visible(fn (ModulAjar $record) => filled($record->lkpd_file))
                                    ->formatStateUsing(fn (ModulAjar $record) => $record->lkpd_file)
                                    ->columnSpanFull(),
                                ViewEntry::make('lkpd_preview')
                                    ->label('Pratinjau LKPD')
                                    ->view('components.pdf-viewer')
                                    ->visible(fn (ModulAjar $record) => filled($record->lkpd_file))
                                    ->columnSpanFull(),
                                TextEntry::make('link_lampiran')
                                    ->label('Tautan Eksternal')
                                    ->visible(fn (ModulAjar $record) => filled($record->link_lampiran))
                                    ->url(fn (ModulAjar $record) => $record->link_lampiran)
                                    ->openUrlInNewTab()
                                    ->columnSpanFull(),
                                ViewEntry::make('link_preview')
                                    ->label('Preview Tautan')
                                    ->view('components.iframe-preview')
                                    ->visible(fn (ModulAjar $record) => filled($record->link_lampiran))
                                    ->columnSpanFull(),
                            ])
                            ->columns(1),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('mata_pelajaran')
                    ->label('Mata Pelajaran')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('jurusan')
                    ->label('Jurusan')
                    ->searchable(),
                TextColumn::make('penyusun')
                    ->label('Penyusun'),
                TextColumn::make('materi.judul')
                    ->label('Bahan Ajar Terkait')
                    ->placeholder('-'),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jurusan')
                    ->options(fn () => ModulAjar::query()->pluck('jurusan')->filter()->unique()->values()->mapWithKeys(fn ($v) => [$v => $v])->all()),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListModulAjars::route('/'),
            'create' => Pages\CreateModulAjar::route('/create'),
            'view' => Pages\ViewModulAjar::route('/{record}'),
            'edit' => Pages\EditModulAjar::route('/{record}/edit'),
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

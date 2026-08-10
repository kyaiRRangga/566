<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuizResource\Pages;
use App\Filament\Resources\QuizResource\RelationManagers;
use App\Models\HasilQuiz;
use App\Models\Materi;
use App\Models\Pertemuan;
use App\Models\Quiz;
use App\Models\Tugas;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QuizResource extends Resource
{
    protected static ?string $model = Quiz::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'Quiz';

    protected static ?string $modelLabel = 'Quiz';

    protected static ?string $pluralModelLabel = 'Quiz';

    protected static ?string $navigationGroup = 'Akademik';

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
                    ->label('Judul Kuis')
                    ->required()
                    ->maxLength(255)
                    ->datalist(function () {
                        $guruId = auth()->id();

                        return Tugas::where('guru_id', $guruId)->pluck('judul')
                            ->merge(Pertemuan::where('guru_id', $guruId)->pluck('judul'))
                            ->merge(Materi::where('guru_id', $guruId)->pluck('judul'))
                            ->unique()
                            ->values()
                            ->all();
                    })
                    ->helperText('Ketik bebas atau pilih saran dari Tugas/Pertemuan/Materi yang sudah ada.'),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')
                    ->label('Judul Kuis')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('guru.name')
                    ->label('Dibuat Oleh'),
                TextColumn::make('pertanyaanQuizzes_count')
                    ->label('Jumlah Soal')
                    ->counts('pertanyaanQuizzes')
                    ->badge()
                    ->color('success'),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->color('success')
                    ->visible(fn () => auth()->user()?->isGuru() || auth()->user()?->isAdmin()),
                Tables\Actions\DeleteAction::make()
                    ->color('danger')
                    ->visible(fn () => auth()->user()?->isGuru() || auth()->user()?->isAdmin()),
                Tables\Actions\Action::make('kerjakan_kuis')
                    ->label('Kerjakan Kuis')
                    ->icon('heroicon-m-pencil-square')
                    ->color('success')
                    ->visible(function (Quiz $record) {
                        $user = auth()->user();

                        if (! $user?->isSiswa()) {
                            return false;
                        }

                        return ! HasilQuiz::where('quiz_id', $record->id)
                            ->where('siswa_id', $user->id)
                            ->exists();
                    })
                    ->modalWidth('4xl')
                    ->modalHeading('Kerjakan Kuis')
                    ->modalSubmitActionLabel('Submit')
                    ->form(fn (Quiz $record): array => $record->pertanyaanQuizzes()
                        ->get()
                        ->map(fn ($q, $i) => Radio::make("jawaban_{$q->id}")
                            ->label(($i + 1).'. '.strip_tags($q->pertanyaan))
                            ->options([
                                'a' => $q->opsi_a,
                                'b' => $q->opsi_b,
                                'c' => $q->opsi_c,
                                'd' => $q->opsi_d,
                            ])
                            ->required()
                            ->columnSpanFull())
                        ->all())
                    ->action(function (array $data, Quiz $record): void {
                        $user = auth()->user();
                        $questions = $record->pertanyaanQuizzes()->get();
                        $correct = 0;

                        foreach ($questions as $q) {
                            $answer = $data["jawaban_{$q->id}"] ?? null;

                            if ($answer === $q->jawaban_benar) {
                                $correct++;
                            }
                        }

                        $skor = $questions->count() > 0
                            ? (int) round(($correct / $questions->count()) * 100)
                            : 0;

                        HasilQuiz::updateOrCreate(
                            ['quiz_id' => $record->id, 'siswa_id' => $user->id],
                            ['skor' => $skor],
                        );

                        Notification::make()
                            ->title('Kuis berhasil diselesaikan.')
                            ->success()
                            ->send();
                    }),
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
            RelationManagers\PertanyaanQuizRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuizzes::route('/'),
            'create' => Pages\CreateQuiz::route('/create'),
            'edit' => Pages\EditQuiz::route('/{record}/edit'),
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

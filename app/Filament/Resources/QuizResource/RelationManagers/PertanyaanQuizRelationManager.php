<?php

namespace App\Filament\Resources\QuizResource\RelationManagers;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PertanyaanQuizRelationManager extends RelationManager
{
    protected static string $relationship = 'pertanyaanQuizzes';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Textarea::make('pertanyaan')
                    ->label('Pertanyaan / Soal')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
                TextInput::make('opsi_a')
                    ->label('Pilihan A')
                    ->required()
                    ->maxLength(255),
                TextInput::make('opsi_b')
                    ->label('Pilihan B')
                    ->required()
                    ->maxLength(255),
                TextInput::make('opsi_c')
                    ->label('Pilihan C')
                    ->required()
                    ->maxLength(255),
                TextInput::make('opsi_d')
                    ->label('Pilihan D')
                    ->required()
                    ->maxLength(255),
                Select::make('jawaban_benar')
                    ->label('Kunci Jawaban')
                    ->required()
                    ->options([
                        'a' => 'Pilihan A',
                        'b' => 'Pilihan B',
                        'c' => 'Pilihan C',
                        'd' => 'Pilihan D',
                    ]),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('pertanyaan')
            ->columns([
                TextColumn::make('pertanyaan')
                    ->label('Pertanyaan')
                    ->limit(50)
                    ->html(false),
                TextColumn::make('opsi_a')->label('A'),
                TextColumn::make('opsi_b')->label('B'),
                TextColumn::make('opsi_c')->label('C'),
                TextColumn::make('opsi_d')->label('D'),
                TextColumn::make('jawaban_benar')
                    ->label('Kunci')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn (string $state): string => strtoupper($state)),
            ])
            ->filters([])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah Soal')
                    ->icon('heroicon-m-plus')
                    ->color('success')
                    ->modalWidth('4xl')
                    ->modalHeading('Tambah Soal Kuis'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Edit')
                    ->color('warning')
                    ->modalWidth('4xl')
                    ->modalHeading('Edit Soal Kuis'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->color('danger'),
                ]),
            ]);
    }
}

<?php

namespace App\Filament\Resources\TugasResource\Pages;

use App\Filament\Resources\TugasResource;
use App\Models\PengumpulanTugas;
use Filament\Actions;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;

class ViewTugas extends ViewRecord
{
    protected static string $resource = TugasResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        if (auth()->user()?->isSiswa() && $this->record) {
            $this->record->loadMissing('pengumpulanTugas');
        }
    }

    protected function getHeaderActions(): array
    {
        $user = auth()->user();

        $actions = [];

        if ($user?->isGuru() || $user?->isAdmin()) {
            $actions[] = Actions\EditAction::make()->color('success');
            $actions[] = Actions\DeleteAction::make()->color('danger');
        }

        if ($user?->isSiswa()) {
            $actions[] = Actions\Action::make('tandai_dikumpulkan')
                ->label('Tandai Tugas Dikumpulkan')
                ->icon('heroicon-m-check-badge')
                ->color('success')
                ->modalWidth('lg')
                ->modalHeading('Konfirmasi Pengumpulan')
                ->disabled(fn (): bool => $this->record->pengumpulanTugas()->where('siswa_id', $user->id)->exists())
                ->form([
                    TextInput::make('link_gdrive')
                        ->label('Tautan File Tugas (Link Google Drive / YouTube / dll)')
                        ->url()
                        ->helperText('Tempelkan link file tugas Anda di sini. Kosongkan jika Anda sudah mengunggah langsung ke Folder Google Drive Guru.'),
                    Textarea::make('komentar_siswa')
                        ->label('Catatan Tambahan untuk Guru (Opsional)')
                        ->rows(3),
                ])
                ->action(function (array $data) use ($user): void {
                    $this->record->pengumpulanTugas()->create([
                        'siswa_id' => $user->id,
                        'status_validasi' => PengumpulanTugas::STATUS_MENUNGGU,
                        'link_gdrive' => $data['link_gdrive'] ?? null,
                        'komentar_siswa' => $data['komentar_siswa'] ?? null,
                    ]);

                    Notification::make()
                        ->title('Tugas berhasil dikumpulkan.')
                        ->success()
                        ->send();
                });
        }

        return $actions;
    }
}

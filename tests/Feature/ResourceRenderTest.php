<?php

use App\Filament\Resources\MateriResource\Pages\CreateMateri;
use App\Filament\Resources\MateriResource\Pages\ListMateris;
use App\Filament\Resources\MateriResource\Pages\ViewMateri;
use App\Filament\Resources\ModulAjarResource\Pages\CreateModulAjar;
use App\Filament\Resources\ModulAjarResource\Pages\ListModulAjars;
use App\Filament\Resources\ModulAjarResource\Pages\ViewModulAjar;
use App\Filament\Resources\PertemuanResource\Pages\CreatePertemuan;
use App\Filament\Resources\PertemuanResource\Pages\ListPertemuans;
use App\Filament\Resources\PertemuanResource\Pages\ViewPertemuan;
use App\Filament\Resources\QuizResource\Pages\CreateQuiz;
use App\Filament\Resources\QuizResource\Pages\ListQuizzes;
use App\Filament\Resources\TugasResource\Pages\CreateTugas;
use App\Filament\Resources\TugasResource\Pages\ListTugas;
use App\Filament\Resources\TugasResource\Pages\ViewTugas;
use App\Models\Materi;
use App\Models\ModulAjar;
use App\Models\Pertemuan;
use App\Models\Tugas;
use App\Models\User;
use Livewire\Livewire;

it('renders guru list pages', function () {
    $guru = User::where('email', 'guru@lms.test')->firstOrFail();

    $this->actingAs($guru);

    Livewire::test(ListMateris::class)->assertOk();
    Livewire::test(ListModulAjars::class)->assertOk();
    Livewire::test(ListTugas::class)->assertOk();
    Livewire::test(ListPertemuans::class)->assertOk();
    Livewire::test(ListQuizzes::class)->assertOk();
});

it('renders guru create forms', function () {
    $guru = User::where('email', 'guru@lms.test')->firstOrFail();

    $this->actingAs($guru);

    Livewire::test(CreateMateri::class)->assertOk();
    Livewire::test(CreateModulAjar::class)->assertOk();
    Livewire::test(CreateTugas::class)->assertOk();
    Livewire::test(CreatePertemuan::class)->assertOk();
    Livewire::test(CreateQuiz::class)->assertOk();
});

it('renders view pages for guru', function () {
    $guru = User::where('email', 'guru@lms.test')->firstOrFail();

    $this->actingAs($guru);

    $materi = Materi::firstOrFail();
    $modul = ModulAjar::firstOrFail();
    $tugas = Tugas::firstOrFail();
    $pertemuan = Pertemuan::firstOrFail();

    Livewire::test(ViewMateri::class, ['record' => $materi->id])->assertOk();
    Livewire::test(ViewModulAjar::class, ['record' => $modul->id])->assertOk();
    Livewire::test(ViewTugas::class, ['record' => $tugas->id])->assertOk();
    Livewire::test(ViewPertemuan::class, ['record' => $pertemuan->id])->assertOk();
});

it('renders siswa view pages', function () {
    $siswa = User::where('email', 'siswa1@lms.test')->firstOrFail();

    $this->actingAs($siswa);

    $tugas = Tugas::firstOrFail();
    $pertemuan = Pertemuan::firstOrFail();

    Livewire::test(ViewTugas::class, ['record' => $tugas->id])->assertOk();
    Livewire::test(ViewPertemuan::class, ['record' => $pertemuan->id])->assertOk();
});

<?php

use App\Filament\Resources\MateriResource;
use App\Filament\Resources\ModulAjarResource;
use App\Filament\Resources\PertemuanResource;
use App\Filament\Resources\QuizResource;
use App\Filament\Resources\QuizResource\Pages\EditQuiz;
use App\Filament\Resources\QuizResource\Pages\ListQuizzes;
use App\Filament\Resources\QuizResource\RelationManagers\PertanyaanQuizRelationManager;
use App\Filament\Resources\TugasResource;
use App\Filament\Resources\UserResource;
use App\Models\HasilQuiz;
use App\Models\Quiz;
use App\Models\User;
use Filament\Tables;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

it('admin can access user resource', function () {
    $admin = User::where('email', 'admin@lms.test')->firstOrFail();

    $this->actingAs($admin);

    expect(QuizResource::canViewAny())->toBeTrue();
    expect(UserResource::canViewAny())->toBeTrue();
});

it('guru cannot access user resource', function () {
    $guru = User::where('email', 'guru@lms.test')->firstOrFail();

    $this->actingAs($guru);

    expect(UserResource::canViewAny())->toBeFalse();
});

it('siswa cannot create or edit any resource', function () {
    $siswa = User::where('email', 'siswa1@lms.test')->firstOrFail();

    $this->actingAs($siswa);

    expect(MateriResource::canCreate())->toBeFalse();
    expect(ModulAjarResource::canCreate())->toBeFalse();
    expect(TugasResource::canCreate())->toBeFalse();
    expect(PertemuanResource::canCreate())->toBeFalse();
    expect(QuizResource::canCreate())->toBeFalse();
});

it('quiz list renders for siswa', function () {
    $siswa = User::where('email', 'siswa1@lms.test')->firstOrFail();

    $this->actingAs($siswa);

    Livewire::test(ListQuizzes::class)
        ->assertOk();
});

it('siswa can submit quiz via modal and score is saved', function () {
    DB::beginTransaction();

    $siswa = User::where('email', 'siswa1@lms.test')->firstOrFail();
    $quiz = Quiz::firstOrFail();

    $this->actingAs($siswa);

    HasilQuiz::where('quiz_id', $quiz->id)->where('siswa_id', $siswa->id)->delete();

    $question = $quiz->pertanyaanQuizzes()->first();

    $data = [];
    foreach ($quiz->pertanyaanQuizzes as $q) {
        $data["jawaban_{$q->id}"] = $q->jawaban_benar;
    }

    Livewire::test(ListQuizzes::class)
        ->callTableAction('kerjakan_kuis', $quiz->id, data: $data)
        ->assertHasNoTableActionErrors();

    $hasil = HasilQuiz::where('quiz_id', $quiz->id)->where('siswa_id', $siswa->id)->first();

    expect($hasil)->not->toBeNull();
    expect($hasil->skor)->toBe(100);

    DB::rollBack();
});

it('quiz question create modal saves question', function () {
    DB::beginTransaction();

    $guru = User::where('email', 'guru@lms.test')->firstOrFail();
    $quiz = Quiz::firstOrFail();

    $this->actingAs($guru);

    $countBefore = $quiz->pertanyaanQuizzes()->count();

    Livewire::test(PertanyaanQuizRelationManager::class, [
        'ownerRecord' => $quiz,
        'pageClass' => EditQuiz::class,
    ])
        ->callTableAction(Tables\Actions\CreateAction::class, data: [
            'pertanyaan' => 'Soal baru?',
            'opsi_a' => 'A1',
            'opsi_b' => 'B1',
            'opsi_c' => 'C1',
            'opsi_d' => 'D1',
            'jawaban_benar' => 'a',
        ])
        ->assertHasNoTableActionErrors();

    expect($quiz->pertanyaanQuizzes()->count())->toBe($countBefore + 1);

    DB::rollBack();
});

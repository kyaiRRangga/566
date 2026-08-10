<?php

use App\Models\Materi;
use App\Models\User;
use Illuminate\Support\Facades\DB;

it('guru only sees own materis', function () {
    DB::beginTransaction();

    $guru = User::where('email', 'guru@lms.test')->firstOrFail();
    $other = User::factory()->create(['role' => 'guru']);

    Materi::create(['guru_id' => $other->id, 'judul' => 'Materi Guru Lain', 'konten' => 'x']);

    $this->actingAs($guru);

    $ids = Materi::pluck('guru_id')->unique()->all();

    expect($ids)->each->toBe($guru->id);

    DB::rollBack();
});

it('admin sees everything', function () {
    DB::beginTransaction();

    $admin = User::where('email', 'admin@lms.test')->firstOrFail();
    $guru = User::where('email', 'guru@lms.test')->firstOrFail();

    Materi::create(['guru_id' => $guru->id, 'judul' => 'Materi Publik', 'konten' => 'x']);

    $this->actingAs($admin);

    $count = Materi::count();

    expect($count)->toBeGreaterThanOrEqual(2);

    DB::rollBack();
});

<?php

use App\Models\User;
use Livewire\Livewire;

it('loads custom theme on dashboard for admin', function () {
    $admin = User::where('email', 'admin@lms.test')->firstOrFail();

    $this->actingAs($admin);

    Livewire::test(\App\Filament\Pages\Dashboard::class)
        ->assertOk();
});

it('renders role badge in authenticated layout', function () {
    $guru = User::where('email', 'guru@lms.test')->firstOrFail();

    $this->actingAs($guru);

    $view = view('filament.role-badge')->render();

    expect($view)->toContain('GURU');
    expect($view)->toContain('bg-blue-500');
});

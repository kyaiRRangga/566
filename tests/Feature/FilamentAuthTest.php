<?php

use App\Models\User;
use Filament\Pages\Auth\Login;
use Livewire\Livewire;

it('allows admin to login to the panel and reach dashboard', function () {
    $admin = User::where('email', 'admin@lms.test')->firstOrFail();

    Livewire::test(Login::class)
        ->fillForm([
            'email' => $admin->email,
            'password' => 'password',
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticated();
});

it('allows guru to login to the panel', function () {
    $guru = User::where('email', 'guru@lms.test')->firstOrFail();

    Livewire::test(Login::class)
        ->fillForm([
            'email' => $guru->email,
            'password' => 'password',
        ])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticated();
});

<?php

use App\Filament\Pages\Dashboard;
use App\Models\User;
use Livewire\Livewire;

it('renders the admin dashboard for admin', function () {
    $admin = User::where('email', 'admin@lms.test')->firstOrFail();

    $this->actingAs($admin);

    Livewire::test(Dashboard::class)
        ->assertOk();
});

it('renders the admin dashboard for guru', function () {
    $guru = User::where('email', 'guru@lms.test')->firstOrFail();

    $this->actingAs($guru);

    Livewire::test(Dashboard::class)
        ->assertOk();
});

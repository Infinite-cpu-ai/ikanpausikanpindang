<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('draws the decorative swimming sea life behind the login page', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('data-sea-life', false)
        ->assertSee('aria-hidden="true"', false);
});

it('draws the decorative swimming sea life behind the registration form', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('registrations.create'))
        ->assertOk()
        ->assertSee('data-sea-life', false);
});

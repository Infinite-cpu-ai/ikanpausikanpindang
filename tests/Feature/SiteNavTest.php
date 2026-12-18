<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the register button to guests on every public page', function (string $path) {
    $this->get($path)
        ->assertOk()
        ->assertSee('aria-label="Navigasi utama"', false)
        ->assertSee('Tentang acara')
        ->assertSee('Daftar')
        ->assertDontSee('Tiket saya');
})->with(['/', '/kebijakan-privasi']);

it('shows the same account links on the home and registration pages when logged in', function (string $path) {
    $this->actingAs(User::factory()->create())
        ->get($path)
        ->assertOk()
        ->assertSee('Tentang acara')
        ->assertSee('Tiket saya')
        ->assertSee('Keluar')
        ->assertDontSee('Panitia');
})->with(['/', '/pendaftaran', '/kebijakan-privasi']);

it('shows the committee link only to admins', function () {
    $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))
        ->get('/')
        ->assertSee('Panitia');
});

<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'services.supabase.url' => 'https://example.supabase.co',
        'services.supabase.anon_key' => 'anon-test-key',
        'services.supabase.admin_emails' => ['panitia@example.com'],
    ]);
});

function fakeSupabaseUser(string $email, ?string $confirmedAt = '2026-12-01T00:00:00Z'): void
{
    Http::fake([
        'example.supabase.co/auth/v1/user' => Http::response([
            'id' => '8c1e6f3a-6b8e-4e0a-9d3c-0f6f7a1b2c3d',
            'email' => $email,
            'email_confirmed_at' => $confirmedAt,
        ]),
    ]);
}

it('shows the login page to guests', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Password')
        ->assertSee('Masuk dengan Google');
});

it('creates a participant session from a valid Supabase token', function () {
    fakeSupabaseUser('Peserta@Example.com');

    $response = $this->postJson(route('auth.session'), ['access_token' => 'valid-token']);

    $response->assertOk()->assertJsonPath('redirect', route('registrations.create'));
    $user = User::firstWhere('email', 'peserta@example.com');
    expect($user)->not->toBeNull()
        ->and($user->role)->toBe(User::ROLE_PARTICIPANT)
        ->and($user->supabase_id)->toBe('8c1e6f3a-6b8e-4e0a-9d3c-0f6f7a1b2c3d');
    $this->assertAuthenticatedAs($user);
    Http::assertSent(fn ($request) => $request->hasHeader('apikey', 'anon-test-key')
        && $request->hasHeader('Authorization', 'Bearer valid-token'));
});

it('promotes configured admin emails to admin', function () {
    fakeSupabaseUser('panitia@example.com');

    $this->postJson(route('auth.session'), ['access_token' => 'valid-token'])->assertOk();

    expect(User::firstWhere('email', 'panitia@example.com')->isAdmin())->toBeTrue();
});

it('rejects a token that Supabase does not accept', function () {
    Http::fake(['example.supabase.co/auth/v1/user' => Http::response(['msg' => 'invalid JWT'], 401)]);

    $this->postJson(route('auth.session'), ['access_token' => 'bad-token'])->assertUnauthorized();

    $this->assertGuest();
    expect(User::count())->toBe(0);
});

it('rejects an account whose email is not confirmed', function () {
    fakeSupabaseUser('peserta@example.com', null);

    $this->postJson(route('auth.session'), ['access_token' => 'valid-token'])->assertUnauthorized();

    $this->assertGuest();
});

it('requires an access token', function () {
    $this->postJson(route('auth.session'), [])->assertUnprocessable();
});

it('logs the user out', function () {
    $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect(route('home'));

    $this->assertGuest();
});

it('serves a public privacy policy page', function () {
    config(['mail.from.address' => 'panitia@example.com']);

    $this->get(route('privacy'))
        ->assertOk()
        ->assertSee('Kebijakan Privasi')
        ->assertSee('Supabase')
        ->assertSee('panitia@example.com');
});

it('uses the username chosen at registration as the display name', function () {
    Http::fake([
        'example.supabase.co/auth/v1/user' => Http::response([
            'id' => '1b2c3d4e-0000-4000-8000-000000000001',
            'email' => 'budi@example.com',
            'email_confirmed_at' => '2026-12-01T00:00:00Z',
            'user_metadata' => ['username' => 'budi_laut'],
        ]),
    ]);

    $this->postJson(route('auth.session'), ['access_token' => 'valid-token'])->assertOk();

    expect(User::firstWhere('email', 'budi@example.com')->name)->toBe('budi_laut');
});

<?php

use App\Mail\RegistrationConfirmation;
use App\Models\Registration;
use App\Models\ScheduleSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

it('redirects guests to the login page', function () {
    $this->get('/pendaftaran')->assertRedirect(route('login'));
    $this->post('/pendaftaran', [])->assertRedirect(route('login'));
});

it('renders the registration form', function () {
    $response = $this->actingAs(User::factory()->create())->get('/pendaftaran');

    $response
        ->assertOk()
        ->assertSee('Amankan tempatmu di')
        ->assertSee('Laut Bercerita.')
        ->assertSee('Laki-laki')
        ->assertSee('Perempuan')
        ->assertSee('Other')
        ->assertSee('Kirim pendaftaran');
});

it('registers valid data without needing a confirmation email', function () {
    Mail::fake();

    $registration = [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'phone' => '08123456789',
        'gender' => 'male',
        'schedule' => ['sunday-14-morning', 'saturday-20-closing'],
        'notes' => 'Saya siap bergabung.',
        'agree' => '1',
    ];

    $response = $this->actingAs(User::factory()->create(['email' => 'budi@example.com']))->post('/pendaftaran', $registration);

    $response->assertRedirect();
    $response->assertRedirectContains('/pendaftaran/tiket/LB27-');
    Mail::assertNothingSent();

    $storedRegistration = Registration::where('email', $registration['email'])->first();
    expect($storedRegistration)->not->toBeNull();

    $ticketResponse = $this->actingAs($storedRegistration->user)->get(route('registrations.ticket', $storedRegistration->ticket_code));
    $ticketResponse
        ->assertOk()
        ->assertSee($storedRegistration->ticket_code)
        ->assertSee('Pendaftaran berhasil!');

    expect((new RegistrationConfirmation($registration))->envelope()->subject)
        ->toBe('🌊 Halo Budi Santoso, pendaftaran kamu berhasil 🫧');
});

it('completes the registration even when the mailer is unavailable', function () {
    Mail::shouldReceive('to')->never();

    $response = $this->actingAs(User::factory()->create())->from('/pendaftaran')->post('/pendaftaran', [
        'name' => 'Budi Santoso',
        'phone' => '08123456789',
        'gender' => 'male',
        'schedule' => ['sunday-14-morning'],
        'agree' => '1',
    ]);

    $response->assertRedirectContains('/pendaftaran/tiket/LB27-')->assertSessionHasNoErrors();

    expect(Registration::count())->toBe(1)
        ->and(ScheduleSlot::where('schedule_key', 'sunday-14-morning')->value('registered_count'))->toBe(1);
});

it('accepts a custom gender label when other is selected', function () {
    $registration = [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'phone' => '08123456789',
        'gender' => 'other',
        'gender_other' => 'Non-biner',
        'schedule' => ['sunday-14-morning'],
        'agree' => '1',
    ];

    Mail::fake();

    $response = $this->actingAs(User::factory()->create(['email' => 'budi@example.com']))->post('/pendaftaran', $registration);

    $response
        ->assertRedirectContains('/pendaftaran/tiket/LB27-')
        ->assertSessionHasNoErrors();
});

it('renders a polished confirmation email with registration details', function () {
    $registration = [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'phone' => '08123456789',
        'gender' => 'male',
        'schedule' => ['sunday-14-morning'],
        'notes' => 'Saya siap bergabung.',
        'ticket_code' => 'LB27-TEST1234',
    ];

    $registration['ticket_code'] = 'LB27-TEST1234';
    $html = (new RegistrationConfirmation($registration))->render();

    expect($html)
        ->toContain('Registrasi terkonfirmasi')
        ->toContain('IKANPAUS')
        ->toContain('IKANPINDANG')
        ->toContain('Festival laut &amp; konservasi')
        ->toContain('LB27-TEST1234')
        ->toContain('Buka tiket invitation')
        ->toContain('Pendaftaran berhasil!')
        ->toContain('Registrasi &amp; sarapan pesisir')
        ->toContain('Saya siap bergabung.')
        ->toContain('background: #082f4d')
        ->not->toContain('wave-transition')
        ->not->toContain('@keyframes')
        ->not->toContain('animation:')
        ->not->toContain('🌊')
        ->not->toContain('🫧')
        ->not->toContain('○')
        ->not->toContain('〰');
});

it('rejects invalid registration data without sending email', function () {
    Mail::fake();

    $response = $this->actingAs(User::factory()->create())->from('/pendaftaran')->post('/pendaftaran', [
        'name' => '',
        'phone' => '',
        'gender' => 'unknown',
        'gender_other' => '',
        'schedule' => [],
        'agree' => '0',
    ]);

    $response
        ->assertRedirect('/pendaftaran')
        ->assertSessionHasErrors(['name', 'phone', 'gender', 'schedule', 'agree']);
    Mail::assertNothingSent();
});

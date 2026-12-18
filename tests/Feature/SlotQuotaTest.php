<?php

use App\Mail\RegistrationConfirmation;
use App\Models\Registration;
use App\Models\ScheduleSlot;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

function registrationPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Budi Santoso',
        'phone' => '08123456789',
        'gender' => 'male',
        'schedule' => ['sunday-14-morning'],
        'agree' => '1',
    ], $overrides);
}

it('seeds one slot per schedule from the event config', function () {
    expect(ScheduleSlot::count())->toBe(count(config('event.schedules')))
        ->and(ScheduleSlot::first()->quota)->toBe(config('event.default_quota'));
});

it('exposes the remaining seats as JSON', function () {
    ScheduleSlot::where('schedule_key', 'monday-15')->update(['quota' => 10, 'registered_count' => 4]);

    $this->getJson(route('slots.index'))
        ->assertOk()
        ->assertJsonPath('monday-15.quota', 10)
        ->assertJsonPath('monday-15.remaining', 6);
});

it('takes one seat for every chosen schedule', function () {
    Mail::fake();

    $this->actingAs(User::factory()->create())
        ->post('/pendaftaran', registrationPayload(['schedule' => ['sunday-14-morning', 'monday-15']]))
        ->assertRedirectContains('/pendaftaran/tiket/LB27-');

    expect(ScheduleSlot::where('schedule_key', 'sunday-14-morning')->value('registered_count'))->toBe(1)
        ->and(ScheduleSlot::where('schedule_key', 'monday-15')->value('registered_count'))->toBe(1)
        ->and(ScheduleSlot::where('schedule_key', 'tuesday-16')->value('registered_count'))->toBe(0);
});

it('rejects a registration when a chosen schedule is full', function () {
    Mail::fake();
    ScheduleSlot::where('schedule_key', 'monday-15')->update(['quota' => 5, 'registered_count' => 5]);

    $this->actingAs(User::factory()->create())
        ->from('/pendaftaran')
        ->post('/pendaftaran', registrationPayload(['schedule' => ['sunday-14-morning', 'monday-15']]))
        ->assertRedirect('/pendaftaran')
        ->assertSessionHasErrors('schedule');

    expect(Registration::count())->toBe(0)
        ->and(ScheduleSlot::where('schedule_key', 'sunday-14-morning')->value('registered_count'))->toBe(0);
    Mail::assertNothingSent();
});

it('disables full schedules on the form', function () {
    ScheduleSlot::where('schedule_key', 'monday-15')->update(['quota' => 5, 'registered_count' => 5]);

    $this->actingAs(User::factory()->create())
        ->get('/pendaftaran')
        ->assertOk()
        ->assertSee('Penuh')
        ->assertSee('Sisa 50 slot');
});

it('allows only one registration per account', function () {
    Mail::fake();
    $user = User::factory()->create();

    $this->actingAs($user)->post('/pendaftaran', registrationPayload());
    $this->actingAs($user->fresh())->post('/pendaftaran', registrationPayload(['schedule' => ['monday-15']]))
        ->assertRedirectContains('/pendaftaran/tiket/LB27-');

    expect(Registration::count())->toBe(1)
        ->and(ScheduleSlot::where('schedule_key', 'monday-15')->value('registered_count'))->toBe(0);
});

it('uses the login email instead of a submitted email', function () {
    Mail::fake();
    $user = User::factory()->create(['email' => 'asli@example.com']);

    $this->actingAs($user)->post('/pendaftaran', registrationPayload(['email' => 'orang-lain@example.com']));

    Mail::assertSent(RegistrationConfirmation::class, fn ($mail) => $mail->hasTo('asli@example.com'));
    expect(Registration::first()->email)->toBe('asli@example.com');
});

it('returns the seats when the registration is cancelled', function () {
    Mail::fake();
    $user = User::factory()->create();
    $this->actingAs($user)->post('/pendaftaran', registrationPayload(['schedule' => ['sunday-14-morning', 'monday-15']]));

    $this->actingAs($user->fresh())->delete('/pendaftaran')->assertRedirect(route('registrations.create'));

    expect(Registration::count())->toBe(0)
        ->and(ScheduleSlot::sum('registered_count'))->toBe(0);
});

it('only lets the owner or an admin open a ticket', function () {
    Mail::fake();
    $owner = User::factory()->create();
    $this->actingAs($owner)->post('/pendaftaran', registrationPayload());
    $ticketUrl = route('registrations.ticket', Registration::first()->ticket_code);

    $this->actingAs($owner)->get($ticketUrl)->assertOk();
    $this->actingAs(User::factory()->create())->get($ticketUrl)->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))->get($ticketUrl)->assertOk();
    auth()->logout();
    $this->get($ticketUrl)->assertRedirect(route('login'));
});

it('streams the remaining seats as server-sent events', function () {
    config(['event.stream_seconds' => 0]);
    ScheduleSlot::where('schedule_key', 'monday-15')->update(['quota' => 10, 'registered_count' => 4]);

    $response = $this->get(route('slots.events'))->assertOk();

    expect($response->headers->get('Content-Type'))->toContain('text/event-stream');

    $body = $response->streamedContent();
    preg_match('/^data: (.+)$/m', $body, $matches);

    expect(json_decode($matches[1], true)['monday-15'])->toBe(['quota' => 10, 'remaining' => 6]);
});

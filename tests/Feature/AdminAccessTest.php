<?php

use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('keeps the admin panel away from guests and participants', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs(User::factory()->create())->post(route('admin.check-in'), ['ticket_code' => 'LB27-ABCD1234'])->assertForbidden();
});

it('shows registrations and quotas to admins', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    Registration::create([
        'ticket_code' => 'LB27-ABCD1234', 'name' => 'Budi Santoso', 'email' => 'budi@example.com',
        'phone' => '0812', 'gender' => 'male', 'schedule' => ['monday-15'],
    ]);

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('LB27-ABCD1234')
        ->assertSee('Budi Santoso')
        ->assertSee('Kuota per kegiatan');
});

it('checks a participant in once', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $registration = Registration::create([
        'ticket_code' => 'LB27-ABCD1234', 'name' => 'Budi Santoso', 'email' => 'budi@example.com',
        'phone' => '0812', 'gender' => 'male', 'schedule' => ['monday-15'],
    ]);

    $this->actingAs($admin)->post(route('admin.check-in'), ['ticket_code' => 'lb27-abcd1234'])
        ->assertSessionHas('status', 'Check-in berhasil: Budi Santoso.');
    $firstCheckIn = $registration->fresh()->checked_in_at;

    $this->actingAs($admin)->post(route('admin.check-in'), ['ticket_code' => 'LB27-ABCD1234']);

    expect($firstCheckIn)->not->toBeNull()
        ->and($registration->fresh()->checked_in_at->equalTo($firstCheckIn))->toBeTrue();
});

it('reports unknown and malformed ticket codes', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($admin)->post(route('admin.check-in'), ['ticket_code' => 'LB27-ZZZZZZZZ'])
        ->assertSessionHasErrors('ticket_code');
    $this->actingAs($admin)->post(route('admin.check-in'), ['ticket_code' => 'salah'])
        ->assertSessionHasErrors('ticket_code');
});

it('serves the live summary only to admins', function () {
    $this->getJson(route('admin.summary'))->assertUnauthorized();
    $this->actingAs(User::factory()->create())->getJson(route('admin.summary'))->assertForbidden();

    Registration::create([
        'ticket_code' => 'LB27-ABCD1234', 'name' => 'Budi Santoso', 'email' => 'budi@example.com',
        'phone' => '0812', 'gender' => 'male', 'schedule' => ['monday-15'],
    ]);

    $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN]))
        ->getJson(route('admin.summary'))
        ->assertOk()
        ->assertJsonPath('registrations.0.code', 'LB27-ABCD1234')
        ->assertJsonPath('registrations.0.schedules', 1)
        ->assertJsonPath('slots.0.quota', 100);
});

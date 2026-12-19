<?php

use App\Http\Controllers\Admin\CheckInController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RealtimeController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\SlotEventController;
use App\Models\ScheduleSlot;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'event' => config('event'),
        'slots' => ScheduleSlot::all()->keyBy('schedule_key'),
    ]);
})->name('home');

Route::view('/kebijakan-privasi', 'privacy', ['event' => config('event')])->name('privacy');

Route::get('/realtime', [RealtimeController::class, 'show'])->name('realtime');
Route::get('/api/activities', [RealtimeController::class, 'activities'])->name('activities.index');
Route::get('/api/attendees', AttendeeController::class)->name('attendees.index');
Route::get('/api/slots', SlotController::class)->name('slots.index');
Route::get('/events', SlotEventController::class)->name('slots.events');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'create'])->name('login');
});

Route::post('/auth/session', [AuthController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('auth.session');

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/pendaftaran', [RegistrationController::class, 'create'])
        ->name('registrations.create');
    Route::post('/pendaftaran', [RegistrationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('registrations.store');
    Route::delete('/pendaftaran', [RegistrationController::class, 'destroy'])
        ->name('registrations.destroy');
    Route::get('/tiket-saya', [RegistrationController::class, 'mine'])
        ->name('registrations.mine');
    Route::get('/pendaftaran/tiket/{ticketCode}', [RegistrationController::class, 'ticket'])
        ->where('ticketCode', 'LB[0-9]{2}-[A-Z0-9]{8}')
        ->name('registrations.ticket');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/summary', [DashboardController::class, 'summary'])->name('summary');
        Route::post('/check-in', [CheckInController::class, 'store'])->name('check-in');
    });
});

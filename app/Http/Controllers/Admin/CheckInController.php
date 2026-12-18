<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\ScheduleActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CheckInController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['ticket_code' => strtoupper(trim((string) $request->input('ticket_code')))]);

        $validated = $request->validate([
            'ticket_code' => ['required', 'string', 'regex:/^LB[0-9]{2}-[A-Z0-9]{8}$/'],
        ], [
            'ticket_code.regex' => 'Format kode tiket tidak valid. Contoh: LB27-ABCD1234.',
        ]);

        $registration = Registration::where('ticket_code', $validated['ticket_code'])->first();

        if ($registration === null) {
            return back()->withErrors(['ticket_code' => 'Kode tiket tidak ditemukan.'])->withInput();
        }

        if ($registration->checked_in_at !== null) {
            return back()->with('status', "{$registration->name} sudah check-in sejak {$registration->checked_in_at->format('d M H:i')}.");
        }

        $registration->update(['checked_in_at' => now()]);
        $registration->attendees()->update(['checked_in_at' => $registration->checked_in_at]);
        ScheduleActivity::record(ScheduleActivity::CHECKED_IN, $registration, $registration->schedule);

        return back()->with('status', "Check-in berhasil: {$registration->name}.");
    }
}

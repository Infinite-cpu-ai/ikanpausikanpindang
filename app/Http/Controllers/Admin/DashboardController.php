<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\ScheduleSlot;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'event' => config('event'),
            'slots' => ScheduleSlot::orderBy('id')->get(),
            'registrations' => Registration::latest()->get(),
        ]);
    }

    /**
     * The same numbers as the dashboard, as JSON. The page refetches this
     * whenever Supabase Realtime reports a change, so the admin sees new
     * registrations and quota without reloading.
     */
    public function summary(): JsonResponse
    {
        $schedules = config('event.schedules');

        return response()->json([
            'slots' => ScheduleSlot::orderBy('id')->get()->map(fn (ScheduleSlot $slot): array => [
                'key' => $slot->schedule_key,
                'day' => $schedules[$slot->schedule_key]['day'] ?? '',
                'time' => $schedules[$slot->schedule_key]['time'] ?? '',
                'title' => $schedules[$slot->schedule_key]['title'] ?? $slot->schedule_key,
                'count' => $slot->registered_count,
                'quota' => $slot->quota,
                'remaining' => $slot->remaining(),
            ]),
            'registrations' => Registration::latest()->get()->map(fn (Registration $registration): array => [
                'code' => $registration->ticket_code,
                'name' => $registration->name,
                'email' => $registration->email,
                'phone' => $registration->phone,
                'schedules' => count($registration->schedule),
                'checked_in' => $registration->checked_in_at?->format('d M H:i'),
            ]),
        ])->header('Cache-Control', 'no-store');
    }
}

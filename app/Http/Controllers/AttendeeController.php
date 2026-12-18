<?php

namespace App\Http\Controllers;

use App\Models\ScheduleAttendee;
use App\Models\ScheduleSlot;
use Illuminate\Http\JsonResponse;

class AttendeeController extends Controller
{
    /**
     * Who is signed up per agenda, with shortened names only. Used for the
     * first paint of the live list and as a polling fallback when the
     * realtime connection is not available.
     */
    public function __invoke(): JsonResponse
    {
        $attendees = ScheduleAttendee::query()
            ->orderBy('id')
            ->get(['id', 'schedule_key', 'display_name', 'checked_in_at'])
            ->groupBy('schedule_key');

        $payload = ScheduleSlot::all()->mapWithKeys(fn (ScheduleSlot $slot): array => [
            $slot->schedule_key => [
                'quota' => $slot->quota,
                'count' => $slot->registered_count,
                'attendees' => ($attendees[$slot->schedule_key] ?? collect())
                    ->map(fn (ScheduleAttendee $attendee): array => [
                        'id' => $attendee->id,
                        'name' => $attendee->display_name,
                        'checked_in' => $attendee->checked_in_at !== null,
                    ])
                    ->values(),
            ],
        ]);

        return response()->json($payload)->header('Cache-Control', 'no-store');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ScheduleSlot;
use Illuminate\Http\JsonResponse;

class SlotController extends Controller
{
    /**
     * Snapshot of the remaining seats, used as the first paint and as a
     * fallback when the realtime connection is not available.
     */
    public function __invoke(): JsonResponse
    {
        $slots = ScheduleSlot::all()->mapWithKeys(fn (ScheduleSlot $slot): array => [
            $slot->schedule_key => [
                'quota' => $slot->quota,
                'remaining' => $slot->remaining(),
            ],
        ]);

        return response()->json($slots);
    }
}

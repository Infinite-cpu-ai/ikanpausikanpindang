<?php

namespace App\Http\Controllers;

use App\Models\ScheduleActivity;
use App\Models\ScheduleSlot;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class RealtimeController extends Controller
{
    public function show(): View
    {
        return view('realtime', [
            'event' => config('event'),
            'slots' => ScheduleSlot::all()->keyBy('schedule_key'),
        ]);
    }

    /**
     * The latest changes, newest first. Times are formatted in WIB so the
     * first paint and the live rows read the same.
     */
    public function activities(): JsonResponse
    {
        $activities = ScheduleActivity::query()
            ->latest('id')
            ->limit(30)
            ->get()
            ->map(fn (ScheduleActivity $activity): array => [
                'id' => $activity->id,
                'schedule_key' => $activity->schedule_key,
                'name' => $activity->display_name,
                'action' => $activity->action,
                'time' => $activity->created_at->setTimezone('Asia/Jakarta')->format('H:i:s'),
            ]);

        return response()->json($activities)->header('Cache-Control', 'no-store');
    }
}

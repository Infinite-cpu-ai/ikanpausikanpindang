<?php

namespace App\Http\Controllers;

use App\Models\ScheduleSlot;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SlotEventController extends Controller
{
    /**
     * Server-Sent Events stream of the remaining seats (the `/events` endpoint
     * from the Week 11 slides). PHP cannot hold a Supabase websocket open, so
     * the stream watches the table and pushes a message whenever it changes.
     * The connection is closed after `event.stream_seconds`; EventSource
     * reconnects by itself, which keeps PHP workers from being held forever.
     */
    public function __invoke(): StreamedResponse
    {
        $lifetime = (int) config('event.stream_seconds', 25);
        $interval = (int) config('event.stream_interval_ms', 1000);

        return response()->stream(function () use ($lifetime, $interval): void {
            $startedAt = microtime(true);
            $lastPayload = null;
            $lastBeat = $startedAt;

            echo "retry: 2000\n\n";

            do {
                $payload = json_encode($this->snapshot());

                if ($payload !== $lastPayload) {
                    echo "data: {$payload}\n\n";
                    $lastPayload = $payload;
                    $lastBeat = microtime(true);
                } elseif (microtime(true) - $lastBeat >= 10) {
                    echo ": keep-alive\n\n";
                    $lastBeat = microtime(true);
                }

                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();

                if (connection_aborted()) {
                    return;
                }

                usleep($interval * 1000);
            } while (microtime(true) - $startedAt < $lifetime);
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-transform',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /**
     * @return array<string, array{quota: int, remaining: int}>
     */
    private function snapshot(): array
    {
        return ScheduleSlot::all()->mapWithKeys(fn (ScheduleSlot $slot): array => [
            $slot->schedule_key => [
                'quota' => $slot->quota,
                'remaining' => $slot->remaining(),
            ],
        ])->all();
    }
}

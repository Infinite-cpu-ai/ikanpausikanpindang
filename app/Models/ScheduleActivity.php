<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['schedule_key', 'display_name', 'action'])]
class ScheduleActivity extends Model
{
    public const UPDATED_AT = null;

    public const REGISTERED = 'registered';

    public const CANCELLED = 'cancelled';

    public const CHECKED_IN = 'checked_in';

    /**
     * Record one change per agenda for a registration.
     *
     * @param  array<int, string>  $scheduleKeys
     */
    public static function record(string $action, Registration $registration, array $scheduleKeys): void
    {
        $displayName = ScheduleAttendee::shortName($registration->name);

        foreach ($scheduleKeys as $key) {
            static::create([
                'schedule_key' => $key,
                'display_name' => $displayName,
                'action' => $action,
            ]);
        }
    }
}

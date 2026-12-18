<?php

namespace Database\Factories;

use App\Models\ScheduleAttendee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScheduleAttendee>
 */
class ScheduleAttendeeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'schedule_key' => 'sunday-14-morning',
            'display_name' => ScheduleAttendee::shortName(fake()->name()),
            'checked_in_at' => null,
        ];
    }
}

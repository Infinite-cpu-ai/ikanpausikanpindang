<?php

namespace Database\Factories;

use App\Models\ScheduleSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScheduleSlot>
 */
class ScheduleSlotFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'schedule_key' => fake()->unique()->slug(2),
            'quota' => 50,
            'registered_count' => 0,
        ];
    }

    public function full(): static
    {
        return $this->state(fn (array $attributes): array => [
            'registered_count' => $attributes['quota'],
        ]);
    }
}

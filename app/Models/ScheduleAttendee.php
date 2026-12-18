<?php

namespace App\Models;

use Database\Factories\ScheduleAttendeeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['registration_id', 'schedule_key', 'display_name', 'checked_in_at'])]
class ScheduleAttendee extends Model
{
    /** @use HasFactory<ScheduleAttendeeFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    /**
     * Shorten a full name for the public list: the first name and the initial
     * of the last one ("Hanzelius K."), or three letters and stars for a
     * single word ("Ika***").
     */
    public static function shortName(string $name): string
    {
        $parts = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) === 0) {
            return 'Peserta';
        }

        if (count($parts) === 1) {
            return Str::substr($parts[0], 0, 3).'***';
        }

        return Str::limit($parts[0], 14, '').' '.Str::upper(Str::substr(end($parts), 0, 1)).'.';
    }
}

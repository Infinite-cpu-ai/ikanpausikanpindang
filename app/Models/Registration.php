<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = [
        'user_id',
        'ticket_code',
        'name',
        'email',
        'phone',
        'gender',
        'gender_other',
        'schedule',
        'notes',
        'checked_in_at',
    ];

    protected function casts(): array
    {
        return [
            'schedule' => 'array',
            'checked_in_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

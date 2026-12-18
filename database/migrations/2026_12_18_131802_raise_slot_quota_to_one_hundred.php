<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Every agenda now holds the quota from config/event.php (100 seats).
     */
    public function up(): void
    {
        DB::table('schedule_slots')->update(['quota' => (int) config('event.default_quota', 100)]);
    }

    public function down(): void
    {
        DB::table('schedule_slots')->update(['quota' => 50]);
    }
};

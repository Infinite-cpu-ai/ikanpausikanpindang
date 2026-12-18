<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The row level security policy alone is not enough: the browser roles
     * also need the SELECT privilege, otherwise Supabase Realtime never
     * delivers postgres_changes events for the slot counters.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared('GRANT SELECT ON public.schedule_slots TO anon, authenticated');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared('REVOKE SELECT ON public.schedule_slots FROM anon, authenticated');
    }
};

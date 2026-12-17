<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Supabase exposes every table in the public schema through its REST API,
     * so row level security is enabled everywhere. Laravel connects with the
     * database owner role, which bypasses these policies. Only the slot
     * counters are readable by the browser, for realtime updates.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared(<<<'SQL'
            DO $$
            DECLARE t record;
            BEGIN
                FOR t IN SELECT tablename FROM pg_tables WHERE schemaname = 'public' LOOP
                    EXECUTE format('ALTER TABLE public.%I ENABLE ROW LEVEL SECURITY', t.tablename);
                END LOOP;
            END $$;
        SQL);

        DB::unprepared('DROP POLICY IF EXISTS "slots are publicly readable" ON public.schedule_slots');
        DB::unprepared('CREATE POLICY "slots are publicly readable" ON public.schedule_slots FOR SELECT TO anon, authenticated USING (true)');

        DB::unprepared(<<<'SQL'
            DO $$
            BEGIN
                IF EXISTS (SELECT 1 FROM pg_publication WHERE pubname = 'supabase_realtime')
                   AND NOT EXISTS (
                       SELECT 1 FROM pg_publication_tables
                       WHERE pubname = 'supabase_realtime' AND tablename = 'schedule_slots'
                   ) THEN
                    ALTER PUBLICATION supabase_realtime ADD TABLE public.schedule_slots;
                END IF;
            END $$;
        SQL);
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared('DROP POLICY IF EXISTS "slots are publicly readable" ON public.schedule_slots');
    }
};

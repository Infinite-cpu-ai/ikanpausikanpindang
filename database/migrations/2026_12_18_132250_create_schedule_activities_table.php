<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Append-only feed of what happened (registered, cancelled, checked in).
     * It is readable by the browser so the public /realtime page can show each
     * change the moment Supabase Realtime delivers it.
     */
    public function up(): void
    {
        Schema::create('schedule_activities', function (Blueprint $table) {
            $table->id();
            $table->string('schedule_key');
            $table->string('display_name');
            $table->string('action');
            $table->timestamp('created_at')->useCurrent();
        });

        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared('ALTER TABLE public.schedule_activities ENABLE ROW LEVEL SECURITY');
        DB::unprepared('GRANT SELECT ON public.schedule_activities TO anon, authenticated');
        DB::unprepared('DROP POLICY IF EXISTS "activities are publicly readable" ON public.schedule_activities');
        DB::unprepared('CREATE POLICY "activities are publicly readable" ON public.schedule_activities FOR SELECT TO anon, authenticated USING (true)');

        DB::unprepared(<<<'SQL'
            DO $$
            BEGIN
                IF EXISTS (SELECT 1 FROM pg_publication WHERE pubname = 'supabase_realtime')
                   AND NOT EXISTS (
                       SELECT 1 FROM pg_publication_tables
                       WHERE pubname = 'supabase_realtime' AND tablename = 'schedule_activities'
                   ) THEN
                    ALTER PUBLICATION supabase_realtime ADD TABLE public.schedule_activities;
                END IF;
            END $$;
        SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_activities');
    }
};

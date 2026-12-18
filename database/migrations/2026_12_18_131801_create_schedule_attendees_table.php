<?php

use App\Models\ScheduleAttendee;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row per person per agenda. It holds only what may be shown publicly
     * (a shortened name), so the browser can read it through Supabase Realtime
     * without ever touching the registrations table.
     */
    public function up(): void
    {
        Schema::create('schedule_attendees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->string('schedule_key')->index();
            $table->string('display_name');
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();

            $table->unique(['registration_id', 'schedule_key']);
        });

        DB::table('registrations')->orderBy('id')->each(function (object $registration): void {
            $now = now();

            foreach (json_decode($registration->schedule, true) ?? [] as $key) {
                DB::table('schedule_attendees')->insert([
                    'registration_id' => $registration->id,
                    'schedule_key' => $key,
                    'display_name' => ScheduleAttendee::shortName($registration->name),
                    'checked_in_at' => $registration->checked_in_at,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared('ALTER TABLE public.schedule_attendees ENABLE ROW LEVEL SECURITY');
        DB::unprepared('ALTER TABLE public.schedule_attendees REPLICA IDENTITY FULL');
        DB::unprepared('GRANT SELECT ON public.schedule_attendees TO anon, authenticated');
        DB::unprepared('DROP POLICY IF EXISTS "attendees are publicly readable" ON public.schedule_attendees');
        DB::unprepared('CREATE POLICY "attendees are publicly readable" ON public.schedule_attendees FOR SELECT TO anon, authenticated USING (true)');

        DB::unprepared(<<<'SQL'
            DO $$
            BEGIN
                IF EXISTS (SELECT 1 FROM pg_publication WHERE pubname = 'supabase_realtime')
                   AND NOT EXISTS (
                       SELECT 1 FROM pg_publication_tables
                       WHERE pubname = 'supabase_realtime' AND tablename = 'schedule_attendees'
                   ) THEN
                    ALTER PUBLICATION supabase_realtime ADD TABLE public.schedule_attendees;
                END IF;
            END $$;
        SQL);
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_attendees');
    }
};

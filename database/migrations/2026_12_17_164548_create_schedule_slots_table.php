<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedule_slots', function (Blueprint $table) {
            $table->id();
            $table->string('schedule_key')->unique();
            $table->unsignedInteger('quota');
            $table->unsignedInteger('registered_count')->default(0);
            $table->timestamps();
        });

        $defaultQuota = (int) config('event.default_quota', 50);
        $now = now();

        $rows = collect(array_keys(config('event.schedules', [])))
            ->map(fn (string $key): array => [
                'schedule_key' => $key,
                'quota' => $defaultQuota,
                'registered_count' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->all();

        DB::table('schedule_slots')->insert($rows);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_slots');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('availabilities', function (Blueprint $table) {
                $table->foreignUuid('schedule_id')
                ->nullable()
                ->after('doctor_id')
                ->constrained('doctor_schedules')
                ->nullOnDelete();

            $table->unique(
                ['schedule_id', 'date', 'start_time', 'end_time'],
                'availability_schedule_slot_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('availabilities', function (Blueprint $table) {
            $table->dropUnique('availability_schedule_slot_unique');

            $table->dropForeign(['schedule_id']);
            $table->dropColumn('schedule_id');
        });
    }
};

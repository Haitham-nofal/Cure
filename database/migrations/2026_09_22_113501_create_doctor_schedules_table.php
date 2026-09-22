<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
   Schema::create('doctor_schedules', function (Blueprint $table) {
    $table->uuid('id')->primary();

    $table->foreignUuid('doctor_id')
        ->constrained('doctors')
        ->cascadeOnDelete();

    $table->date('start_date');

    $table->time('start_time');

    $table->time('end_time');

    $table->enum('repeat_type', [
        'once',
        'daily',
        'weekly',
        'monthly',
    ])->default('once');

    $table->date('repeat_until')->nullable();

    $table->boolean('is_active')->default(true);

    $table->timestamps();

    $table->index(
        ['doctor_id', 'start_date', 'repeat_type', 'is_active'],
        'doctor_schedule_lookup_idx'
    );
});
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_schedules');
    }
};
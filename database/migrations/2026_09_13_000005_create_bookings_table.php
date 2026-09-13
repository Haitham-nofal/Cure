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
        Schema::create('bookings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignUuid('slot_id')->unique()->constrained('availabilities')->cascadeOnDelete();
            $table->string('consultation_type'); // video | audio | in_person
            $table->date('date');
            $table->time('time');
            $table->string('status')->default('pending'); // pending|confirmed|completed|cancelled|rescheduled|rejected|expired
            $table->decimal('price', 10, 2);
            $table->string('payment_status')->default('unpaid'); // unpaid|paid|failed|refunded
            $table->string('cancelled_by')->nullable(); // patient | doctor | system
            $table->text('cancel_reason')->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'status']);
            $table->index(['doctor_id', 'date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

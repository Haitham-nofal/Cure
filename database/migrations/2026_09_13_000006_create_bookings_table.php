<?php

use App\Enums\BookingStatus;
use App\Enums\ConsultationType;
use App\Enums\PaymentStatus;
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
            $table->ulid('id')->primary();
            $table->foreignUlid('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUlid('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignUlid('slot_id')->unique()->constrained('availabilities')->cascadeOnDelete();
            $table->string('consultation_type')->default(ConsultationType::CHAT->value);
            $table->date('date');
            $table->time('time');
            $table->string('status')->default(BookingStatus::PENDING->value);
            $table->decimal('price', 10, 2);
            $table->string('payment_status')->default(PaymentStatus::PENDING->value);
            $table->string('cancelled_by')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'status']);
            $table->index(['doctor_id', 'status', 'date']);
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

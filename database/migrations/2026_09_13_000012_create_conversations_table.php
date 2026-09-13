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
        Schema::create('conversations', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUlid('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->ulid('last_message_id')->nullable();
            $table->timestamp('last_message_at')->nullable();
            $table->unsignedInteger('patient_unread_count')->default(0);
            $table->unsignedInteger('doctor_unread_count')->default(0);
            $table->boolean('is_deleted_by_patient')->default(false);
            $table->boolean('is_deleted_by_doctor')->default(false);
            $table->timestamps();

            $table->unique(['patient_id', 'doctor_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};

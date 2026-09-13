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
        Schema::create('doctors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('specialist_id')->constrained('specialists')->cascadeOnDelete();
            $table->text('about');
            $table->string('experience');
            $table->string('education')->nullable();
            $table->string('certificates')->nullable();
            $table->string('languages')->nullable();
            $table->decimal('consultation_price', 10, 2);
            $table->double('latitude', 10, 7);
            $table->double('longitude', 10, 7);
            $table->string('opening_hours');
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->integer('ratings_count')->default(0);
            $table->timestamps();

            $table->index(['rating_avg', 'consultation_price']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};

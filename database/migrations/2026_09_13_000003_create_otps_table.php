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
        Schema::create('otps', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('phone')->index();
            $table->string('code');
            $table->string('type'); // login | register | reset_password
            $table->timestamp('expires_at');
            $table->integer('attempts_count')->default(0);
            $table->boolean('is_used')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['phone', 'type', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otps');
    }
};

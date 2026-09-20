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
        Schema::table('otps', function (Blueprint $table) {
            $table->dropColumn('is_used');
            $table->unsignedTinyInteger('attempts_count')->default(0)->change();
            $table->dropIndex(['phone']);
            $table->index(['phone', 'type', 'verified_at'], 'otps_phone_type_verified_idx');
            $table->index('expires_at', 'otps_expires_at_idx');
            $table->unsignedTinyInteger('resend_count')->default(0)->after('attempts_count');
            $table->timestamp('resend_available_at')->nullable()->after('expires_at');
            $table->string('token', 64)->nullable()->unique()->after('verified_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('otps', function (Blueprint $table) {
            $table->dropIndex('otps_phone_type_verified_idx');
            $table->dropIndex('otps_expires_at_idx');
            $table->dropColumn(['resend_count', 'resend_available_at', 'token']);
            $table->integer('attempts_count')->default(0)->change();
            $table->boolean('is_used')->default(false);
            $table->index(['phone']);
        });
    }
};

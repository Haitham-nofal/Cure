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
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['user_id']);

            $table->dropIndex(['user_id', 'is_read']);

            $table->dropColumn([
                'user_id',
                'title',
                'body',
                'is_read',
            ]);

            $table->string('type')->change();

            $table->uuidMorphs('notifiable');

            $table->text('data');

            $table->timestamp('read_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropMorphs('notifiable');

            $table->dropColumn([
                'data',
                'read_at',
            ]);

            $table->uuid('user_id');

            $table->string('title');
            $table->text('body');
            $table->boolean('is_read')->default(false);

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->index(['user_id', 'is_read']);
        });
    }
};
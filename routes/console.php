<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('users:delete-unverified', function () {
    $count = User::Inactive()->where('created_at', '<=', now()->subDays(15))->forceDelete();

    $this->info("Deleted {$count} unverified user(s).");

})->purpose('Delete accounts that were never verified within 15 days')->twiceMonthly(1, 16, '00:00');

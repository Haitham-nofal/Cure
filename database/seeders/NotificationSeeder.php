<?php

namespace Database\Seeders;

use App\Models\User;
use App\Notifications\TestNotification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        $patient = User::where(
            'email',
            'patient@cure.com'
        )->first();

        if (!$patient) {
            return;
        }

        $patient->notify(
            new TestNotification()
        );
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
     
      
        $this->call([
            SpecialistSeeder::class,
            UserSeeder::class,
            DoctorSeeder::class,
            AvailabilitySeeder::class,
            PaymentMethodSeeder::class,
            BookingSeeder::class,
            PaymentSeeder::class,
            RatingSeeder::class,
            FavoriteSeeder::class,
            SearchHistorySeeder::class,
            NotificationSeeder::class,
            ConversationSeeder::class,
            FaqSeeder::class,
            PolicySeeder::class,
        ]);
    }
}

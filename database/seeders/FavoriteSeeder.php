<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Favorite;
use App\Models\User;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patient = User::where('email', 'patient@cure.com')->first();
        $doctors = Doctor::take(2)->get();

        if (! $patient) {
            return;
        }

        foreach ($doctors as $doctor) {
            Favorite::firstOrCreate([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
            ]);
        }
    }
}

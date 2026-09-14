<?php

namespace Database\Seeders;

use App\Models\Specialist;
use Illuminate\Database\Seeder;

class SpecialistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specialists = [
            ['name' => 'Cardiologist', 'icone' => 'heart'],
            ['name' => 'Dermatologist', 'icone' => 'sparkles'],
            ['name' => 'Pediatrician', 'icone' => 'baby'],
            ['name' => 'Neurologist', 'icone' => 'brain'],
            ['name' => 'Orthopedic Surgeon', 'icone' => 'bone'],
            ['name' => 'Psychiatrist', 'icone' => 'smile'],
            ['name' => 'General Physician', 'icone' => 'activity'],
            ['name' => 'Ophthalmologist', 'icone' => 'eye'],
            ['name' => 'Dentist', 'icone' => 'shield'],
            ['name' => 'ENT Specialist', 'icone' => 'ear'],
        ];

        foreach ($specialists as $specialist) {
            Specialist::firstOrCreate(
                ['name' => $specialist['name']],
                ['icone' => $specialist['icone']]
            );
        }
    }
}

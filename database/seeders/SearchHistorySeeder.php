<?php

namespace Database\Seeders;

use App\Models\SearchHistory;
use App\Models\User;
use Illuminate\Database\Seeder;

class SearchHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patient = User::where('email', 'patient@cure.com')->first();

        if (! $patient) {
            return;
        }

        $searches = [
            ['keyword' => 'Cardiologist', 'filters' => ['rating' => 4.5, 'experience' => '10+']],
            ['keyword' => 'Dermatologist acne consultation', 'filters' => ['price_max' => 150]],
            ['keyword' => 'Pediatrician', 'filters' => ['consultation_type' => 'video']],
        ];

        foreach ($searches as $search) {
            SearchHistory::create([
                'patient_id' => $patient->id,
                'keyword' => $search['keyword'],
                'filters' => $search['filters'],
            ]);
        }
    }
}

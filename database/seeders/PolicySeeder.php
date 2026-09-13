<?php

namespace Database\Seeders;

use App\Models\Policy;
use Illuminate\Database\Seeder;

class PolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $policies = [
            [
                'type' => 'privacy',
                'version' => 'v1.2',
                'content' => "Privacy Policy for Cure Medical Consultation App.\n\nWe prioritize HIPAA and GDPR data protection principles. We strictly encrypt and protect all confidential patient consultation records, health metrics, and personal identifiers. Health data is never sold or shared with third parties without explicit user consent.",
            ],
            [
                'type' => 'terms',
                'version' => 'v1.1',
                'content' => "Terms of Service for Cure Medical Consultation App.\n\nBy accessing or using Cure, you agree to comply with our clinical consultation terms, payment policies, and community guidelines. Cure connects verified patients with independent, licensed medical practitioners for telehealth consultations.",
            ],
        ];

        foreach ($policies as $policy) {
            Policy::firstOrCreate(
                [
                    'type' => $policy['type'],
                    'version' => $policy['version'],
                ],
                [
                    'content' => $policy['content'],
                ]
            );
        }
    }
}

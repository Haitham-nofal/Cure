<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'category' => 'consultation',
                'question' => 'How does video consultation work on Cure?',
                'answer' => 'Once your booking is confirmed, you will receive a secured video room link in your appointments dashboard. Simply tap join at the scheduled time to connect directly with your certified doctor.',
            ],
            [
                'category' => 'booking',
                'question' => 'Can I reschedule or cancel my appointment?',
                'answer' => 'Yes, you can reschedule or cancel an appointment up to 2 hours before the session start time directly from your bookings screen without incurring cancellation penalties.',
            ],
            [
                'category' => 'payment',
                'question' => 'What payment methods are supported?',
                'answer' => 'We accept all major credit and debit cards (Visa, MasterCard, American Express) powered securely through Stripe. You can also save payment methods for one-click checkout.',
            ],
            [
                'category' => 'prescriptions',
                'question' => 'Will I receive a digital prescription after the visit?',
                'answer' => 'Yes, licensed doctors on Cure can issue official digital prescriptions and consultation notes directly accessible from your consultation history and messaging tab.',
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::firstOrCreate(
                ['question' => $faq['question']],
                [
                    'category' => $faq['category'],
                    'answer' => $faq['answer'],
                ]
            );
        }
    }
}

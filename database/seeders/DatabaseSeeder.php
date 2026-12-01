<?php

namespace Database\Seeders;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test@mail.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password123'),
            ]
        );

        $initialSubscriptions = [
            [
                'name' => 'Adobe Creative Cloud',
                'price' => 77.49,
                'currency' => 'USD',
                'category' => 'Design',
                'billing_cycle' => 'monthly',
                'renewal_date' => '2026-12-25',
                'next_billing_date' => '2026-12-25',
                'is_active' => true,
                'remind_days_before' => 3,
                'payment_method' => 'Mastercard •••• 8821',
                'card_color' => '#F7D267',
                'icon_color' => '#000000',
                'logo_type' => 'adobe',
                'notes' => 'All Apps photography & design suite',
            ],
            [
                'name' => 'OpenAI ChatGPT Plus',
                'price' => 42.25,
                'currency' => 'USD',
                'category' => 'Productivity',
                'billing_cycle' => 'monthly',
                'renewal_date' => '2026-12-05',
                'next_billing_date' => '2026-12-05',
                'is_active' => true,
                'remind_days_before' => 3,
                'payment_method' => 'Visa •••• 4242',
                'card_color' => '#BFDCF6',
                'icon_color' => '#0f172a',
                'logo_type' => 'openai',
                'notes' => 'ChatGPT Plus & API usage credits',
            ],
            [
                'name' => 'Medium',
                'price' => 13.08,
                'currency' => 'USD',
                'category' => 'Productivity',
                'billing_cycle' => 'monthly',
                'renewal_date' => '2026-12-12',
                'next_billing_date' => '2026-12-12',
                'is_active' => true,
                'remind_days_before' => 2,
                'payment_method' => 'PayPal',
                'card_color' => '#C4E4D8',
                'icon_color' => '#000000',
                'logo_type' => 'medium',
                'notes' => 'Unlimited membership reading',
            ],
            [
                'name' => 'Spotify Premium',
                'price' => 5.99,
                'currency' => 'USD',
                'category' => 'Music',
                'billing_cycle' => 'monthly',
                'renewal_date' => '2026-11-28',
                'next_billing_date' => '2026-11-28',
                'is_active' => true,
                'remind_days_before' => 2,
                'payment_method' => 'Apple Pay',
                'card_color' => '#D7F0DC',
                'icon_color' => '#1DB954',
                'logo_type' => 'spotify',
                'notes' => 'Student Premium subscription',
            ],
            [
                'name' => 'Notion',
                'price' => 12.00,
                'currency' => 'USD',
                'category' => 'Productivity',
                'billing_cycle' => 'monthly',
                'renewal_date' => '2026-11-30',
                'next_billing_date' => '2026-11-30',
                'is_active' => true,
                'remind_days_before' => 2,
                'payment_method' => 'Visa •••• 4242',
                'card_color' => '#EFE8DE',
                'icon_color' => '#000000',
                'logo_type' => 'notion',
                'notes' => 'Workspace Plus plan',
            ],
            [
                'name' => 'Dropbox',
                'price' => 10.00,
                'currency' => 'USD',
                'category' => 'Cloud',
                'billing_cycle' => 'monthly',
                'renewal_date' => '2026-12-18',
                'next_billing_date' => '2026-12-18',
                'is_active' => true,
                'remind_days_before' => 5,
                'payment_method' => 'Google Pay',
                'card_color' => '#D8E8F8',
                'icon_color' => '#0061FF',
                'logo_type' => 'dropbox',
                'notes' => 'Cloud backup storage 2TB',
            ],
            [
                'name' => 'Netflix',
                'price' => 15.49,
                'currency' => 'USD',
                'category' => 'Entertainment',
                'billing_cycle' => 'monthly',
                'renewal_date' => '2026-12-01',
                'next_billing_date' => '2026-12-01',
                'is_active' => true,
                'remind_days_before' => 3,
                'payment_method' => 'Mastercard •••• 8821',
                'card_color' => '#FEE2E2',
                'icon_color' => '#E50914',
                'logo_type' => 'netflix',
                'notes' => 'Standard HD streaming plan',
            ],
        ];

        foreach ($initialSubscriptions as $sub) {
            Subscription::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => $sub['name'],
                ],
                $sub
            );
        }
    }
}

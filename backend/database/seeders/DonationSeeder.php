<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Database\Seeder;

class DonationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'employee')->get();
        $campaigns = Campaign::where('status', 'active')->get();

        // Create sample donations for each campaign
        foreach ($campaigns as $campaign) {
            $donationCount = rand(5, 15);
            
            for ($i = 0; $i < $donationCount; $i++) {
                $amount = rand(25, 500);
                $isAnonymous = rand(0, 10) < 3; // 30% chance of anonymous donation
                
                Donation::create([
                    'user_id' => $users->random()->id,
                    'campaign_id' => $campaign->id,
                    'amount' => $amount,
                    'currency' => 'USD',
                    'status' => 'completed',
                    'payment_method' => 'card',
                    'transaction_id' => 'mock_' . uniqid(),
                    'payment_gateway' => 'mock',
                    'payment_details' => [
                        'gateway' => 'mock',
                        'payment_method' => 'card',
                        'amount' => $amount,
                        'currency' => 'USD',
                    ],
                    'message' => $this->getRandomMessage(),
                    'is_anonymous' => $isAnonymous,
                    'is_company_match' => rand(0, 10) < 4, // 40% chance of company match
                    'company_match_amount' => rand(0, 10) < 4 ? $amount * 0.5 : 0,
                    'processed_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }

        // Update campaign current amounts based on donations
        foreach ($campaigns as $campaign) {
            $totalDonations = $campaign->donations()
                ->where('status', 'completed')
                ->sum('amount');
            
            $campaign->update(['current_amount' => $totalDonations]);
        }
    }

    private function getRandomMessage(): ?string
    {
        $messages = [
            'Happy to support this cause!',
            'Keep up the great work!',
            'This is such an important initiative.',
            'Proud to be part of this community.',
            'Every little bit helps!',
            'Thank you for making a difference.',
            'This cause is close to my heart.',
            'Hope this helps!',
            'Great work, keep it up!',
            'Supporting our community together.',
            null, // 50% chance of no message
        ];

        return $messages[array_rand($messages)];
    }
} 
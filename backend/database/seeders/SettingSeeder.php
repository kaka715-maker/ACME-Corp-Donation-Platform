<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'app_name',
                'value' => 'ACME Corp Donation Platform',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Application name displayed throughout the platform',
                'is_public' => true,
            ],
            [
                'key' => 'app_description',
                'value' => 'Employee donation platform for ACME Corp CSR initiatives',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Application description',
                'is_public' => true,
            ],
            [
                'key' => 'contact_email',
                'value' => 'donations@acme.com',
                'type' => 'string',
                'group' => 'general',
                'description' => 'Contact email for support',
                'is_public' => true,
            ],

            // Payment Settings
            [
                'key' => 'payment_gateway',
                'value' => 'mock',
                'type' => 'string',
                'group' => 'payment',
                'description' => 'Default payment gateway (mock, stripe, paypal)',
                'is_public' => false,
            ],
            [
                'key' => 'min_donation_amount',
                'value' => '1.00',
                'type' => 'float',
                'group' => 'payment',
                'description' => 'Minimum donation amount in USD',
                'is_public' => true,
            ],
            [
                'key' => 'max_donation_amount',
                'value' => '10000.00',
                'type' => 'float',
                'group' => 'payment',
                'description' => 'Maximum donation amount in USD',
                'is_public' => true,
            ],
            [
                'key' => 'default_currency',
                'value' => 'USD',
                'type' => 'string',
                'group' => 'payment',
                'description' => 'Default currency for donations',
                'is_public' => true,
            ],

            // Campaign Settings
            [
                'key' => 'campaign_approval_required',
                'value' => 'false',
                'type' => 'boolean',
                'group' => 'campaigns',
                'description' => 'Whether campaigns require admin approval before going live',
                'is_public' => false,
            ],
            [
                'key' => 'max_campaign_duration_days',
                'value' => '365',
                'type' => 'integer',
                'group' => 'campaigns',
                'description' => 'Maximum campaign duration in days',
                'is_public' => true,
            ],
            [
                'key' => 'min_campaign_goal',
                'value' => '100.00',
                'type' => 'float',
                'group' => 'campaigns',
                'description' => 'Minimum campaign goal amount',
                'is_public' => true,
            ],
            [
                'key' => 'max_campaign_goal',
                'value' => '100000.00',
                'type' => 'float',
                'group' => 'campaigns',
                'description' => 'Maximum campaign goal amount',
                'is_public' => true,
            ],

            // Company Matching
            [
                'key' => 'enable_company_matching',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'matching',
                'description' => 'Enable company matching for donations',
                'is_public' => true,
            ],
            [
                'key' => 'company_match_rate',
                'value' => '0.5',
                'type' => 'float',
                'group' => 'matching',
                'description' => 'Company match rate (0.5 = 50% match)',
                'is_public' => true,
            ],
            [
                'key' => 'max_company_match_per_donation',
                'value' => '1000.00',
                'type' => 'float',
                'group' => 'matching',
                'description' => 'Maximum company match per donation',
                'is_public' => true,
            ],

            // Email Settings
            [
                'key' => 'send_donation_confirmation',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'email',
                'description' => 'Send email confirmation for donations',
                'is_public' => false,
            ],
            [
                'key' => 'send_campaign_updates',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'email',
                'description' => 'Send email updates for campaign progress',
                'is_public' => false,
            ],

            // Security Settings
            [
                'key' => 'require_strong_passwords',
                'value' => 'true',
                'type' => 'boolean',
                'group' => 'security',
                'description' => 'Require strong passwords for user accounts',
                'is_public' => false,
            ],
            [
                'key' => 'session_timeout_minutes',
                'value' => '120',
                'type' => 'integer',
                'group' => 'security',
                'description' => 'Session timeout in minutes',
                'is_public' => false,
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
} 
<?php

namespace Database\Seeders;

use App\Models\InvestmentPackage;
use Illuminate\Database\Seeder;

class InvestmentPackageSeeder extends Seeder
{
    public function run()
    {
        $packages = [
            [
                'name' => 'Bronze Vault',
                'min_amount' => 150,
                'referral_reward' => 5,
                'description' => 'Perfect starter plan for new investors with steady 1% daily returns',
                'daily_return' => 1.0,
                'duration' => 15,
                'color' => 'linear-gradient(135deg, #CD7F32 0%, #B87333 100%)',
                'icon' => 'fas fa-coins',
                'is_active' => true,
            ],
            [
                'name' => 'Silver Vault',
                'min_amount' => 500,
                'referral_reward' => 20,
                'description' => 'Most popular choice among investors with enhanced returns',
                'daily_return' => 1.2,
                'duration' => 20,
                'color' => 'linear-gradient(135deg, #C0C0C0 0%, #A8A8A8 100%)',
                'icon' => 'fas fa-shield-alt',
                'is_active' => true,
            ],
            [
                'name' => 'Gold Vault',
                'min_amount' => 1000,
                'referral_reward' => 40,
                'description' => 'Premium plan with best returns for serious investors',
                'daily_return' => 1.5,
                'duration' => 30,
                'color' => 'linear-gradient(135deg, #FFD700 0%, #FFA500 100%)',
                'icon' => 'fas fa-gem',
                'is_active' => true,
            ],
            [
                'name' => 'Platinum Vault',
                'min_amount' => 5000,
                'referral_reward' => 200,
                'description' => 'Elite plan for maximum returns and exclusive benefits',
                'daily_return' => 2.0,
                'duration' => 45,
                'color' => 'linear-gradient(135deg, #E5E4E2 0%, #BCC6CC 100%)',
                'icon' => 'fas fa-crown',
                'is_active' => true,
            ]
        ];

        foreach ($packages as $package) {
            InvestmentPackage::create($package);
        }

        $this->command->info('Investment packages seeded successfully!');
        $this->command->info('Available packages:');
        foreach ($packages as $package) {
            $this->command->info("- {$package['name']}: {$package['daily_return']}% daily for {$package['duration']} days (Min: \${$package['min_amount']})");
        }
    }
}
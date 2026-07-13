<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        // Exchange rate: 1 USD = 270 PKR
        $exchangeRate = 270;
        
        $plans = [
            [
                'title' => 'Bronze Card',
                'amount' => round(10000 / $exchangeRate, 2), // 35.09 USD
                'watch_videos' => '3',
                'income' => round(20000 / $exchangeRate, 2), // Total Return: 20,000 PKR = 70.18 USD
                'img1' => 'uploads/plans/bronze-card.png',
                'img2' => 'uploads/plans/bronze-detail.png',
                'lvl1' => '9',
                'lvl2' => '2',
                'lvl3' => '1',
                'expire' => '365',
                'daily_income' => round(56 / $exchangeRate, 4), // Daily: 56 PKR = 0.1965 USD
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Silver Card',
                'amount' => round(25000 / $exchangeRate, 2), // 87.72 USD
                'watch_videos' => '2',
                'income' => round(50000 / $exchangeRate, 2), // Total Return: 50,000 PKR = 175.44 USD
                'img1' => 'uploads/plans/silver-card.png',
                'img2' => 'uploads/plans/silver-detail.png',
                'lvl1' => '9',
                'lvl2' => '2',
                'lvl3' => '1',
                'expire' => '365',
                'daily_income' => round(139 / $exchangeRate, 4), // Daily: 139 PKR = 0.4877 USD
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Gold Card',
                'amount' => round(50000 / $exchangeRate, 2), // 175.44 USD
                'watch_videos' => '2',
                'income' => round(100000 / $exchangeRate, 2), // Total Return: 100,000 PKR = 350.88 USD
                'img1' => 'uploads/plans/gold-card.png',
                'img2' => 'uploads/plans/gold-detail.png',
                'lvl1' => '9',
                'lvl2' => '2',
                'lvl3' => '1',
                'expire' => '365',
                'daily_income' => round(278 / $exchangeRate, 4), // Daily: 278 PKR = 0.9754 USD
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Platinum Card',
                'amount' => round(75000 / $exchangeRate, 2), // 263.16 USD
                'watch_videos' => '2',
                'income' => round(150000 / $exchangeRate, 2), // Total Return: 150,000 PKR = 526.32 USD
                'img1' => 'uploads/plans/platinum-card.png',
                'img2' => 'uploads/plans/platinum-detail.png',
                'lvl1' => '9',
                'lvl2' => '2',
                'lvl3' => '1',
                'expire' => '365',
                'daily_income' => round(417 / $exchangeRate, 4), // Daily: 417 PKR = 1.4632 USD
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Diamond Card',
                'amount' => round(100000 / $exchangeRate, 2), // 350.88 USD
                'watch_videos' => '1',
                'income' => round(200000 / $exchangeRate, 2), // Total Return: 200,000 PKR = 701.75 USD
                'img1' => 'uploads/plans/diamond-card.png',
                'img2' => 'uploads/plans/diamond-detail.png',
                'lvl1' => '9',
                'lvl2' => '2',
                'lvl3' => '1',
                'expire' => '365',
                'daily_income' => round(556 / $exchangeRate, 4), // Daily: 556 PKR = 1.9509 USD
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Insert new plans
        DB::table('plans')->insert($plans);
        
        echo "✅ 5 new cards added successfully!\n\n";
        echo "Card Details (PKR → USD):\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
        echo "Bronze   | Investment: $" . round(10000 / $exchangeRate, 2) . " | Total Return: $" . round(20000 / $exchangeRate, 2) . " | Daily: $" . round(56 / $exchangeRate, 4) . "\n";
        echo "Silver   | Investment: $" . round(25000 / $exchangeRate, 2) . " | Total Return: $" . round(50000 / $exchangeRate, 2) . " | Daily: $" . round(139 / $exchangeRate, 4) . "\n";
        echo "Gold     | Investment: $" . round(50000 / $exchangeRate, 2) . " | Total Return: $" . round(100000 / $exchangeRate, 2) . " | Daily: $" . round(278 / $exchangeRate, 4) . "\n";
        echo "Platinum | Investment: $" . round(75000 / $exchangeRate, 2) . " | Total Return: $" . round(150000 / $exchangeRate, 2) . " | Daily: $" . round(417 / $exchangeRate, 4) . "\n";
        echo "Diamond  | Investment: $" . round(100000 / $exchangeRate, 2) . " | Total Return: $" . round(200000 / $exchangeRate, 2) . " | Daily: $" . round(556 / $exchangeRate, 4) . "\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }
}
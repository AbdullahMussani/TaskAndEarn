<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RanksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ranks = [
            [
                'level' => 1,
                'name' => 'Spark Initiator',
                'direct_business_required' => 5000,
                'instant_reward' => 200,
            ],
            [
                'level' => 2,
                'name' => 'Momentum Builder',
                'direct_business_required' => 5000,
                'instant_reward' => 250,
            ],
            [
                'level' => 3,
                'name' => 'Velocity Achiever',
                'direct_business_required' => 5000,
                'instant_reward' => 300,
            ],
            [
                'level' => 4,
                'name' => 'Authority Leader',
                'direct_business_required' => 5000,
                'instant_reward' => 350,
            ],
            [
                'level' => 5,
                'name' => 'Dominion Controller',
                'direct_business_required' => 5000,
                'instant_reward' => 400,
            ],
            [
                'level' => 6,
                'name' => 'Supreme Strategist',
                'direct_business_required' => 5000,
                'instant_reward' => 500,
            ],
            [
                'level' => 7,
                'name' => 'Imperial Crown Elite',
                'direct_business_required' => 5000,
                'instant_reward' => 700,
            ],
        ];

        foreach ($ranks as $rank) {
             \App\Models\Rank::updateOrCreate(
                ['level' => $rank['level']],
                $rank
            );
        }
    }
}

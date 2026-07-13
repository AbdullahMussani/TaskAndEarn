<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $exists = DB::table('invest_plans')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['diamond plus'])
            ->exists();

        if ($exists) {
            return;
        }

        $diamond = DB::table('invest_plans')
            ->whereRaw('LOWER(TRIM(name)) in (?, ?)', ['diamond', 'diamond plan'])
            ->orderByDesc('id')
            ->first();

        if ($diamond) {
            DB::table('invest_plans')->insert([
                'name' => 'Diamond Plus',
                'amount' => $diamond->amount,
                'limit' => $diamond->limit,
                'duration' => $diamond->duration,
                'daily_earning' => $diamond->daily_earning,
                'monthly_earning' => $diamond->monthly_earning,
                'total_profit' => $diamond->total_profit,
                'daily_per' => $diamond->daily_per,
                'monthly_per' => $diamond->monthly_per,
                'monthly_max_earn' => $diamond->monthly_max_earn ?? $diamond->monthly_earning,
                'lvl1_bonus' => $diamond->lvl1_bonus,
                'lvl2_bonus' => $diamond->lvl2_bonus,
                'lvl3_bonus' => $diamond->lvl3_bonus,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return;
        }

        // Fallback creation if old diamond plan is missing.
        DB::table('invest_plans')->insert([
            'name' => 'Diamond Plus',
            'amount' => '100000',
            'limit' => '2x',
            'duration' => '12',
            'daily_earning' => '0',
            'monthly_earning' => '0',
            'total_profit' => '0',
            'daily_per' => '0',
            'monthly_per' => '0',
            'monthly_max_earn' => '0',
            'lvl1_bonus' => '6',
            'lvl2_bonus' => '5',
            'lvl3_bonus' => '4',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('invest_plans')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['diamond plus'])
            ->delete();
    }
};

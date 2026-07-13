<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spread_incomes', function (Blueprint $table) {
            $table->id();

            // Upline who receives spread
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Downline who generated the spread
            $table->foreignId('from_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Downline investment reference (optional but recommended)
            $table->foreignId('invest_id')
                ->nullable()
                ->constrained('investments')
                ->nullOnDelete();

            // Level distance (1..10)
            $table->unsignedTinyInteger('level')->default(1);

            // Amount of spread earned
            $table->decimal('amount', 16, 4)->default(0);

            // Date used for "one spread per day per level per investment"
            $table->date('spread_date');

            $table->timestamps();

            // Helpful indexes
            $table->index(['user_id', 'created_at'], 'idx_spread_user_created');
            $table->index(['from_user_id', 'created_at'], 'idx_spread_from_created');
            $table->index(['invest_id', 'created_at'], 'idx_spread_invest_created');

            // ✅ Prevent duplicates per day per level per investment per upline/downline
            $table->unique(
                ['user_id', 'from_user_id', 'invest_id', 'level', 'spread_date'],
                'uniq_spread_daily'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spread_incomes');
    }
};

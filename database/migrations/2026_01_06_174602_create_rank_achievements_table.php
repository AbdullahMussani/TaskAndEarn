<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rank_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('rank_id')->nullable()->constrained()->onDelete('cascade');
            $table->decimal('direct_business_at_achievement', 15, 2);
            $table->decimal('instant_reward_amount', 15, 2);
            $table->boolean('instant_reward_paid')->default(false);
            $table->timestamp('achieved_at');
            $table->timestamp('reward_paid_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('rank_id');
            $table->index('achieved_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rank_achievements');
    }
};

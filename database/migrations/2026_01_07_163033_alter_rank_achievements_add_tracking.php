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
        Schema::table('rank_achievements', function (Blueprint $table) {
            // Track cumulative business for current cycle
            $table->decimal('current_cycle_business', 15, 2)->default(0)->after('direct_business_at_achievement');
            
            // Expiration tracking
            $table->timestamp('expires_at')->nullable()->after('achieved_at');
            
            // Mark which achievement is currently active (only one per user)
            $table->boolean('is_current_active')->default(false)->after('instant_reward_paid');
            
            // Indexes
            $table->index(['user_id', 'is_current_active']);
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rank_achievements', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'is_current_active']);
            $table->dropIndex(['expires_at']);
            $table->dropColumn(['current_cycle_business', 'expires_at', 'is_current_active']);
        });
    }
};

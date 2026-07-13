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
        Schema::create('rank_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('parent_user_id')->constrained('users')->onDelete('cascade');
            $table->integer('parent_level'); // 1-7 (which upline level)
            $table->integer('month'); // 1-12
            $table->integer('year'); // 2026, 2027, etc.
            $table->string('period'); // "2026-01" for easy filtering
            $table->decimal('parent_total_earning', 15, 2); // Parent's total monthly earnings
            $table->decimal('salary_percentage', 5, 2)->default(3.00); // 3%
            $table->decimal('salary_amount', 15, 2); // Calculated salary (3% of parent earning)
            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('parent_user_id');
            $table->index('period');
            $table->index(['user_id', 'period']);
            $table->index('is_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rank_salaries');
    }
};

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
        Schema::create('invest_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('amount');
            $table->string('limit')->nullable();
            $table->string('duration')->default('0');
            $table->string('daily_earning')->default('0');
            $table->string('monthly_earning')->default('0');
            $table->string('total_profit')->default('0');
            $table->string('daily_per')->default(0);
            $table->string('monthly_per')->default(0);
            $table->string('lvl1_bonus')->default(10);
            $table->string('lvl2_bonus')->default(5);
            $table->string('lvl3_bonus')->default(3);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invest_plans');
    }
};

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
        Schema::create('merchant_plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('security_deposit')->default('0');
            $table->string('reff_target')->default('0');
            $table->string('card_target')->default('0');
            $table->string('basic_salary')->default('0');
            $table->string('incentive')->default('0');
            $table->string('total_salary')->default('0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_plans');
    }
};

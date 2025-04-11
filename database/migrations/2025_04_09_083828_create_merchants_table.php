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
        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->constrained()->onDelete('cascade');
            $table->foreignId('merchant_plan_id')->references('id')->on('merchant_plans');
            $table->string('uid')->nullable();
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('selfie')->nullable();
            $table->string('selfie_status')->nullable();
            $table->string('kyc_status')->nullable();
            $table->string('referrals')->nullable();
            $table->string('security_deposit')->default('0');
            $table->string('payment_method')->nullable();
            $table->string('trans_id')->nullable();
            $table->string('attachment')->nullable();
            $table->string('cv')->nullable();
            $table->string('remarks')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchants');
    }
};

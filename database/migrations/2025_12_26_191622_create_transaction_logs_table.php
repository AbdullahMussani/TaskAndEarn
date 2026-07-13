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
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('investment_id')->nullable();
            $table->string('tx_hash')->unique();
            $table->string('from_address');
            $table->string('to_address');
            $table->decimal('amount', 20, 8);
            $table->string('currency', 10)->default('USDT');
            $table->unsignedBigInteger('block_number')->nullable();
            $table->boolean('verified')->default(false);
            $table->text('verification_data')->nullable();
            $table->string('status')->default('pending'); // pending, verified, failed
            $table->text('error_message')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('investment_id')->references('id')->on('investments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_logs');
    }
};

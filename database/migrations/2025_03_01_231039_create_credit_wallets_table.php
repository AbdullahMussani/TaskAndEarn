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
        Schema::create('credit_wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->constrained()->onDelete('cascade');
            $table->foreignId('from_id')->nullable()->references('id')->on('users');
            $table->foreignId('withdraw_id')->nullable()->references('id')->on('withdraws');
            $table->float('amount')->nullable();
            $table->float('fee')->nullable();
            $table->string('source')->nullable();
            $table->string('remarks')->nullable();
            $table->enum('status', ['pending','approved', 'cancel','verified'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_wallets');
    }
};

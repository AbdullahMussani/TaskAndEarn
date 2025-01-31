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
        Schema::create('promo_uses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->constrained()->onDelete('cascade');
            $table->foreignId('from_id')->references('id')->on('users')->constrained()->onDelete('cascade');
            $table->foreignId('promo_id')->references('id')->on('promos')->constrained()->onDelete('cascade');
            $table->foreignId('plan_id')->references('id')->on('plans')->constrained()->onDelete('cascade');
            $table->string('discount')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promo_uses');
    }
};

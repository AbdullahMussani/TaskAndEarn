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
        Schema::create('ranks', function (Blueprint $table) {
            $table->id();
            $table->integer('level')->unique(); // 1-7
            $table->string('name'); // Spark Initiator, Momentum Builder, etc.
            $table->decimal('direct_business_required', 15, 2); // $5,000 per level
            $table->decimal('instant_reward', 15, 2); // $200-$700
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ranks');
    }
};

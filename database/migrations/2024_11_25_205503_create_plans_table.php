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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('amount')->default('0');
            $table->string('watch-videos')->default('0');
            $table->string('income')->default('0');
            $table->string('img1');
            $table->string('img2');
            $table->string('lvl1')->default(0);
            $table->string('lvl2')->default(0);
            $table->string('lvl3')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};

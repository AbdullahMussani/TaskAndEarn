<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profit_resume_plan_whitelist', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('invest_plan_id')->unique();
            $table->unsignedBigInteger('added_by')->nullable();
            $table->timestamps();

            $table->foreign('invest_plan_id')->references('id')->on('invest_plans')->cascadeOnDelete();
            $table->foreign('added_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profit_resume_plan_whitelist');
    }
};

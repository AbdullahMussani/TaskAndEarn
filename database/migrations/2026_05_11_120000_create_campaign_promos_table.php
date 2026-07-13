<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_promos', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->boolean('is_active')->default(false);
            $table->unsignedBigInteger('personal_target_pkr');
            $table->unsignedBigInteger('level_1_cap_pkr');
            $table->unsignedBigInteger('level_2_cap_pkr');
            $table->unsignedBigInteger('level_3_cap_pkr');
            $table->text('reward_text')->nullable();
            $table->unsignedBigInteger('reward_cash_pkr')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_promos');
    }
};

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
        Schema::table('task_views', function (Blueprint $table) {
            $table->enum('status', ['pending','approved', 'cancel', 'proccess','on_hold'])->default('approved');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('task_views', function (Blueprint $table) {
            //
        });
    }
};

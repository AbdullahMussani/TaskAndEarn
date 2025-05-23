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
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('balance', 16, 8)->change();
            $table->decimal('total_earning', 16, 8)->change(); // optional
        });
      
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {   
        Schema::table('users', function (Blueprint $table) {
            $table->string('balance')->change();
            $table->string('total_earning')->change(); // optional
        });
    }
};

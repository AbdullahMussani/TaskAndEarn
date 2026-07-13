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
            // avatar ko LONGTEXT bana rahe hain taake base64 easily save ho jaye
            $table->longText('avatar')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Wapis string karne ke liye (agar kabhi rollback karna ho)
            $table->string('avatar')->default('uploads/users/default.png')->change();
        });
    }
};

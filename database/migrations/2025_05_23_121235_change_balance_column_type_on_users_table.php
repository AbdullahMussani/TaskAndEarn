<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // NOTE: type change requires doctrine/dbal
        // composer require doctrine/dbal --no-interaction

        Schema::table('users', function (Blueprint $table) {
            // balance
            if (!Schema::hasColumn('users', 'balance')) {
                $table->decimal('balance', 16, 8)->default(0);
            } else {
                // if already exists, change type
                $table->decimal('balance', 16, 8)->default(0)->change();
            }

            // total_earning
            if (!Schema::hasColumn('users', 'total_earning')) {
                $table->decimal('total_earning', 16, 8)->default(0);
            } else {
                $table->decimal('total_earning', 16, 8)->default(0)->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert conservatively (optional):
            if (Schema::hasColumn('users', 'balance')) {
                $table->string('balance')->change();
            }
            if (Schema::hasColumn('users', 'total_earning')) {
                $table->string('total_earning')->change();
            }
        });
    }
};

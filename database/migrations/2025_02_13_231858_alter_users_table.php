<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // invest_plan
            if (!Schema::hasColumn('users', 'invest_plan')) {
                if (Schema::hasColumn('users', 'plan')) {
                    $table->string('invest_plan')->default('0')->after('plan');
                } else {
                    $table->string('invest_plan')->default('0')->after('id');
                }
            }

            // total_investment
            if (!Schema::hasColumn('users', 'total_investment')) {
                if (Schema::hasColumn('users', 'total_deposits')) {
                    $table->string('total_investment')->default('0')->after('total_deposits');
                } else {
                    $table->string('total_investment')->default('0')->after('invest_plan');
                }
            }

            // level_income
            if (!Schema::hasColumn('users', 'level_income')) {
                if (Schema::hasColumn('users', 'plan')) {
                    $table->string('level_income')->default('0')->after('plan');
                } else {
                    $table->string('level_income')->default('0')->after('invest_plan');
                }
            }

            // profit
            if (!Schema::hasColumn('users', 'profit')) {
                $table->string('profit')->default('0')->after('invest_plan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'profit')) {
                $table->dropColumn('profit');
            }
            if (Schema::hasColumn('users', 'level_income')) {
                $table->dropColumn('level_income');
            }
            if (Schema::hasColumn('users', 'total_investment')) {
                $table->dropColumn('total_investment');
            }
            if (Schema::hasColumn('users', 'invest_plan')) {
                $table->dropColumn('invest_plan');
            }
        });
    }
};

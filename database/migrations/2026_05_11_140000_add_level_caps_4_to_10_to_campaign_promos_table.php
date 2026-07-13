<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaign_promos', function (Blueprint $table) {
            $table->unsignedBigInteger('level_4_cap_pkr')->nullable()->after('level_3_cap_pkr');
            $table->unsignedBigInteger('level_5_cap_pkr')->nullable()->after('level_4_cap_pkr');
            $table->unsignedBigInteger('level_6_cap_pkr')->nullable()->after('level_5_cap_pkr');
            $table->unsignedBigInteger('level_7_cap_pkr')->nullable()->after('level_6_cap_pkr');
            $table->unsignedBigInteger('level_8_cap_pkr')->nullable()->after('level_7_cap_pkr');
            $table->unsignedBigInteger('level_9_cap_pkr')->nullable()->after('level_8_cap_pkr');
            $table->unsignedBigInteger('level_10_cap_pkr')->nullable()->after('level_9_cap_pkr');
        });
    }

    public function down(): void
    {
        Schema::table('campaign_promos', function (Blueprint $table) {
            $table->dropColumn([
                'level_4_cap_pkr',
                'level_5_cap_pkr',
                'level_6_cap_pkr',
                'level_7_cap_pkr',
                'level_8_cap_pkr',
                'level_9_cap_pkr',
                'level_10_cap_pkr',
            ]);
        });
    }
};

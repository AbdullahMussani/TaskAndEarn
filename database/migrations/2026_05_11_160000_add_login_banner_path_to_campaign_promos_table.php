<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaign_promos', function (Blueprint $table) {
            $table->string('login_banner_path', 512)->nullable()->after('reward_cash_pkr');
        });
    }

    public function down(): void
    {
        Schema::table('campaign_promos', function (Blueprint $table) {
            $table->dropColumn('login_banner_path');
        });
    }
};

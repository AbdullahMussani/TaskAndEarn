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
        // Withdraws
        Schema::table('withdraws', function (Blueprint $table) {
            if (!Schema::hasColumn('withdraws', 'attachment_data')) {
                $table->longText('attachment_data')->nullable();
            }
            if (!Schema::hasColumn('withdraws', 'attachment_mime')) {
                $table->string('attachment_mime', 100)->nullable();
            }
        });

        // Deposits
        Schema::table('deposits', function (Blueprint $table) {
            if (!Schema::hasColumn('deposits', 'attachment_data')) {
                $table->longText('attachment_data')->nullable();
            }
            if (!Schema::hasColumn('deposits', 'attachment_mime')) {
                $table->string('attachment_mime', 100)->nullable();
            }
        });

        // Investments
        Schema::table('investments', function (Blueprint $table) {
            if (!Schema::hasColumn('investments', 'attachment_data')) {
                $table->longText('attachment_data')->nullable();
            }
            if (!Schema::hasColumn('investments', 'attachment_mime')) {
                $table->string('attachment_mime', 100)->nullable();
            }
        });

        // Purchase cards
        Schema::table('purchase_cards', function (Blueprint $table) {
            if (!Schema::hasColumn('purchase_cards', 'attachment_data')) {
                $table->longText('attachment_data')->nullable();
            }
            if (!Schema::hasColumn('purchase_cards', 'attachment_mime')) {
                $table->string('attachment_mime', 100)->nullable();
            }
        });

        // Merchants
        Schema::table('merchants', function (Blueprint $table) {
            if (!Schema::hasColumn('merchants', 'attachment_data')) {
                $table->longText('attachment_data')->nullable();
            }
            if (!Schema::hasColumn('merchants', 'attachment_mime')) {
                $table->string('attachment_mime', 100)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('withdraws', function (Blueprint $table) {
            if (Schema::hasColumn('withdraws', 'attachment_data')) {
                $table->dropColumn('attachment_data');
            }
            if (Schema::hasColumn('withdraws', 'attachment_mime')) {
                $table->dropColumn('attachment_mime');
            }
        });

        Schema::table('deposits', function (Blueprint $table) {
            if (Schema::hasColumn('deposits', 'attachment_data')) {
                $table->dropColumn('attachment_data');
            }
            if (Schema::hasColumn('deposits', 'attachment_mime')) {
                $table->dropColumn('attachment_mime');
            }
        });

        Schema::table('investments', function (Blueprint $table) {
            if (Schema::hasColumn('investments', 'attachment_data')) {
                $table->dropColumn('attachment_data');
            }
            if (Schema::hasColumn('investments', 'attachment_mime')) {
                $table->dropColumn('attachment_mime');
            }
        });

        Schema::table('purchase_cards', function (Blueprint $table) {
            if (Schema::hasColumn('purchase_cards', 'attachment_data')) {
                $table->dropColumn('attachment_data');
            }
            if (Schema::hasColumn('purchase_cards', 'attachment_mime')) {
                $table->dropColumn('attachment_mime');
            }
        });

        Schema::table('merchants', function (Blueprint $table) {
            if (Schema::hasColumn('merchants', 'attachment_data')) {
                $table->dropColumn('attachment_data');
            }
            if (Schema::hasColumn('merchants', 'attachment_mime')) {
                $table->dropColumn('attachment_mime');
            }
        });
    }
};


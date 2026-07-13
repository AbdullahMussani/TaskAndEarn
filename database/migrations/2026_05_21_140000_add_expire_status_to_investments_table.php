<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ensure investments.status accepts "expire" (plan finished / cap reached).
     * MySQL rejects invalid ENUM values with "Data truncated for column 'status'".
     */
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE investments MODIFY COLUMN status "
            . "ENUM('pending','approved','cancel','revert','on_hold','expire') NOT NULL DEFAULT 'pending'"
        );
    }

    public function down(): void
    {
        DB::table('investments')->where('status', 'expire')->update(['status' => 'approved']);

        DB::statement(
            "ALTER TABLE investments MODIFY COLUMN status "
            . "ENUM('pending','approved','cancel','revert','on_hold') NOT NULL DEFAULT 'pending'"
        );
    }
};

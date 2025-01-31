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
        Schema::create('withdraws', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->constrained()->onDelete('cascade');
            $table->decimal('amount', 18, 8)->default(0.00000000);
            $table->decimal('charges', 18, 8)->default(0.00000000);
            $table->string('currency')->nullable();
            $table->string('trx')->nullable();
            $table->text('detail')->nullable();
            $table->text('payment_address')->nullable();
            $table->text('admin_feedback')->nullable();
            $table->enum('status', ['pending','approved', 'cancel', 'proccess','on_hold'])->default('pending');
            $table->string('action_date')->nullable();
            $table->string('action_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdraws');
    }
};

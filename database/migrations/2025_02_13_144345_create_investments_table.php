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
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->constrained()->onDelete('cascade');
            $table->string('trx')->nullable();
            $table->text('invest_plan')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('currency')->nullable();
            $table->string('rate')->nullable();
            $table->string('trans_id')->nullable();
            $table->decimal('amount', 18, 8)->default(0.00000000);
            $table->text('detail')->nullable();
            $table->string('admin_feedback')->nullable();
            $table->enum('status', ['pending','approved', 'cancel', 'revert','on_hold'])->default('pending');
            $table->enum('invest_type', ['real','gift','dummy'])->default('real');
            $table->string('action_date')->nullable();
            $table->string('action_by')->nullable();
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};

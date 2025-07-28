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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('payment_method')->nullable(); // upi, card, etc.
            $table->enum('payment_status', ['online', 'cash_on_delivery'])->default('cash_on_delivery');
            $table->string('transaction_id')->nullable(); // UPI txn, card ref, etc.

            $table->decimal('amount', 10, 2)->default(0);
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');

            $table->timestamps();

            // Foreign key constraints
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('user_accounts')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

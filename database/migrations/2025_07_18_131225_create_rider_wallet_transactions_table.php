<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::create('rider_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rider_id');
            $table->decimal('amount', 10, 2);
            $table->enum('action_type', ['credit', 'debit']);
            $table->string('payment_mode')->default('wallet'); // e.g., wallet, bank, UPI
            $table->enum('status', ['pending', 'success', 'failed'])->default('success');
            $table->string('description')->nullable();
            $table->timestamp('transacted_at')->nullable(); // optional custom timestamp
            $table->timestamps();

            $table->foreign('rider_id')->references('id')->on('rider_registration')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rider_wallet_transactions');
    }
};
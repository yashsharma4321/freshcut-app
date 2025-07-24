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
        Schema::create('vendor_withdrawals', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('vendor_id');
    $table->decimal('amount', 10, 2);
    $table->string('method')->nullable(); // e.g., bank, UPI, etc.
    $table->string('transaction_id')->nullable();
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->timestamps();

    $table->foreign('vendor_id')->references('id')->on('vendor_registration')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_withdrawals');
    }
};

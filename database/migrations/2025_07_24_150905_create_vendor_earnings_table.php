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
       Schema::create('vendor_earnings', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('vendor_id');
    $table->unsignedBigInteger('order_id')->nullable();
    $table->decimal('amount', 10, 2);
    $table->string('description')->nullable();
    $table->enum('type', ['credit', 'debit'])->default('credit');
    $table->enum('status', ['pending', 'completed'])->default('completed');
    $table->timestamps();

    $table->foreign('vendor_id')->references('id')->on('vendor_registration')->onDelete('cascade');
    $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_earnings');
    }
};

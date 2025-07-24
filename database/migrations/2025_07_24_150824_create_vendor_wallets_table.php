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
       Schema::create('vendor_wallets', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('vendor_id')->unique(); // one wallet per vendor
    $table->decimal('balance', 10, 2)->default(0);
    $table->decimal('total_earned', 10, 2)->default(0);
    $table->decimal('total_withdrawn', 10, 2)->default(0);
    $table->timestamps();

    $table->foreign('vendor_id')->references('id')->on('vendor_registration')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_wallets');
    }
};

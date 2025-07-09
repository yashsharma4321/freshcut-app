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
        Schema::create('order_status_logs', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('order_id');
    $table->string('status'); // example: pending, vendor_accepted, etc.
    $table->string('changed_by'); // 'vendor', 'rider', 'system', etc.
    $table->timestamp('changed_at')->default(DB::raw('CURRENT_TIMESTAMP'));

    $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_status_logs');
    }
};

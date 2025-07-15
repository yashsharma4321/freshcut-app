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
        Schema::create('user_addresses', function (Blueprint $table) {
       $table->id();
       $table->unsignedBigInteger('user_id');
       $table->string('address_line')->nullable();
       $table->string('city')->nullable();
       $table->string('state')->nullable();
       $table->string('postal_code')->nullable();
       $table->string('country')->nullable();
       $table->decimal('latitude', 10, 7)->nullable();
       $table->decimal('longitude', 10, 7)->nullable();
       $table->timestamps();

    $table->foreign('user_id')->references('id')->on('user_accounts')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_addresses');
    }
};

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
    Schema::create('vendor_registration', function (Blueprint $table) {
        $table->id();
        
        // Required fields
        $table->string('first_name');
        $table->string('last_name');
        $table->string('phone_number');
        $table->string('password'); // Confirm password generally not stored separately
        
        // Optional fields (nullable)
        $table->string('shop_name')->nullable();
        $table->string('owner_name')->nullable();
        $table->text('shop_address')->nullable();
        $table->string('pin_code')->nullable();
        $table->string('fssai_license_number')->nullable();
        $table->string('food_license_number')->nullable();
        $table->string('pan_number')->nullable();
        $table->string('shop_photo')->nullable();        // Path to uploaded photo
        $table->string('food_license_photo')->nullable(); // Path to uploaded photo

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_registration');
    }
};

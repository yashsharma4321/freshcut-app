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
       Schema::create('rider_registration', function (Blueprint $table) {
    $table->id();
    $table->string('first_name');
    $table->string('last_name');
    $table->string('phone_number')->unique();
      $table->string('password');
      
    $table->string('email')->nullable()->unique();

  
   
    $table->date('date_of_birth')->nullable();
    $table->text('address')->nullable();

    $table->string('pincode')->nullable();
    $table->string('pan_number')->nullable();
    $table->string('driving_licence_number')->nullable();
    $table->string('driving_licence_photo')->nullable(); // store path
    $table->string('profile_photo')->nullable();         // store path
    $table->integer('orders_delivered')->default(0);
    $table->enum('status', ['active', 'inactive'])->default('active'); // Current Status
    $table->enum('availability', ['available', 'unavailable'])->default('available'); // Availability
    $table->timestamps(); // joined_date will be created_at
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rider_registration');
    }
};

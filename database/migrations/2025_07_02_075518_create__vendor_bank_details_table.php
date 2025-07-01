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
    Schema::create('vendor_bank_details', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('vendor_id'); // foreign key to vendor
        $table->string('account_holder_name');
        $table->string('account_number');
        $table->string('ifsc_code');
        $table->string('upi_id')->nullable(); // optional
        $table->timestamps();

        // Foreign key constraint (assuming vendor_registrations table)
        $table->foreign('vendor_id')->references('id')->on('vendor_registration')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_vendor_bank_details');
    }
};

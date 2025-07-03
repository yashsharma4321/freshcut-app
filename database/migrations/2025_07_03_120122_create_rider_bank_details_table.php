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
       Schema::create('rider_bank_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rider_id'); // foreign key to rider_registration
            $table->string('account_holder_name');
            $table->string('bank_name');
            $table->string('account_number');
            $table->string('ifsc_code');
            $table->string('branch_name')->nullable();
            $table->string('upi_id')->nullable();
            $table->timestamps();

            $table->foreign('rider_id')->references('id')->on('rider_registration')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rider_bank_details');
    }
};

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
        Schema::create('rider_wallets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rider_id');
            $table->decimal('balance', 10, 2)->default(0.00);
            $table->timestamps();

            $table->foreign('rider_id')->references('id')->on('rider_registration')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('rider_wallets');
    }
};

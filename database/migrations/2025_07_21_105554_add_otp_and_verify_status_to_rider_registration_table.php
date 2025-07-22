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
        Schema::table('rider_registration', function (Blueprint $table) {
            $table->string('otp')->nullable()->after('phone_number'); // adjust position if needed
            $table->enum('verify_status', ['pending', 'verify', 'rejected'])->default('pending')->after('otp');
        });
    }

    public function down()
    {
        Schema::table('rider_registration', function (Blueprint $table) {
            $table->dropColumn(['otp', 'verify_status']);
        });
    }
};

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
        Schema::table('vendor_registration', function (Blueprint $table) {
            $table->string('otp')->nullable()->after('phone_number'); // or after any column you prefer
        });
    }

    public function down()
    {
        Schema::table('vendor_registration', function (Blueprint $table) {
            $table->dropColumn('otp');
        });
    }
};

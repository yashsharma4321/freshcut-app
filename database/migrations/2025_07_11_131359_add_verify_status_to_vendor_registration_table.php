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
            $table->enum('verify_status', ['pending', 'verify'])->default('pending')->after('otp');
        });
    }

    public function down()
    {
        Schema::table('vendor_registration', function (Blueprint $table) {
            $table->dropColumn('verify_status');
        });
    }
};

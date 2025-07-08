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
            $table->unsignedBigInteger('order_id')->nullable()->after('longitude');
            $table->enum('accept_status', ['pending', 'accepted', 'ignored'])->default('pending')->after('order_id');
            $table->string('vendor_code')->unique()->nullable()->after('accept_status');
        });
    }

    public function down()
    {
        Schema::table('vendor_registration', function (Blueprint $table) {
            $table->dropColumn(['order_id', 'accept_status', 'vendor_code']);
        });
    }
};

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
        $table->string('rider_code')->unique()->nullable()->after('id');
    });
}

public function down()
{
    Schema::table('rider_registration', function (Blueprint $table) {
        $table->dropColumn('rider_code');
    });
}
};

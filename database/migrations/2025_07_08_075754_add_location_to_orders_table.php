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
    Schema::table('orders', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->string('location')->nullable()->after('status'); // or after any other column you prefer
    });
}

public function down()
{
    Schema::table('orders', function (Illuminate\Database\Schema\Blueprint $table) {
        $table->dropColumn('location');
    });
}

};

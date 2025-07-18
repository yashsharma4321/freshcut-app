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
    Schema::table('orders', function (Blueprint $table) {
        $table->decimal('vendor_amount', 10, 2)->nullable()->after('total_amount'); // adjust position as needed
        $table->decimal('admin_amount', 10, 2)->nullable()->after('vendor_amount');
    });
}

public function down()
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn(['vendor_amount', 'admin_amount']);
    });
}

};

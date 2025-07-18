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
        Schema::table('cart_items', function (Blueprint $table) {
            // Drop wrong foreign key first
            $table->dropForeign(['user_id']); // Only if foreign key exists

            // Add correct foreign key
            $table->foreign('user_id')->references('id')->on('user_accounts')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['user_id']);

            // Revert back to users table if needed
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};

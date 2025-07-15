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
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->string('house_no')->nullable()->after('user_id');
            $table->string('floor')->nullable()->after('house_no');
            $table->string('landmark')->nullable()->after('floor');
            $table->enum('label', ['home', 'work', 'other'])->default('home')->after('landmark');
            $table->string('receiver_phone_number', 15)->nullable()->after('label');
        });
    }

    public function down()
    {
        Schema::table('user_addresses', function (Blueprint $table) {
            $table->dropColumn([
                'house_no',
                'floor',
                'landmark',
                'label',
                'receiver_phone_number',
            ]);
        });
    }
};

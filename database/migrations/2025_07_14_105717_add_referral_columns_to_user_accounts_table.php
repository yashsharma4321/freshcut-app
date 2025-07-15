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
        Schema::table('user_accounts', function (Blueprint $table) {
            $table->string('referrer_code')->nullable()->after('referral_code');
            $table->unsignedBigInteger('referrer_id')->nullable()->after('referrer_code');

            // Optional: foreign key to user_accounts.id
            $table->foreign('referrer_id')->references('id')->on('user_accounts')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('user_accounts', function (Blueprint $table) {
            $table->dropForeign(['referrer_id']);
            $table->dropColumn(['referrer_code', 'referrer_id']);
        });
    }
};

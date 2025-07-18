<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rider_wallets', function (Blueprint $table) {
            $table->decimal('last_credited_amount', 10, 2)->nullable()->after('balance');
            $table->decimal('last_debited_amount', 10, 2)->nullable()->after('last_credited_amount');
            $table->timestamp('last_updated_at')->nullable()->after('last_debited_amount');
        });
    }

    public function down(): void
    {
        Schema::table('rider_wallets', function (Blueprint $table) {
            $table->dropColumn([
                'last_credited_amount',
                'last_debited_amount',
                'last_updated_at'
            ]);
        });
    }
};

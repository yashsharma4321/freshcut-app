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
        Schema::table('vendor_banks', function (Blueprint $table) {
            $table->unsignedBigInteger('vendor_id')->after('id');

            // Optional: add a foreign key if 'vendor_id' refers to users table
            // $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_banks', function (Blueprint $table) {
            $table->dropColumn('vendor_id');
        });
    }
};

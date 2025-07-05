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
        Schema::table('users', function (Blueprint $table) {
            // Change ENUM to VARCHAR (e.g., max 50 chars)
            $table->string('role', 50)->change();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert back to ENUM if needed
            $table->enum('role', ['super admin', 'admin', 'manager', 'auditor'])->change();
        });
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorsTable extends Migration
{
    public function up()
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id(); // Sr.No.
            $table->unsignedBigInteger('user_id')->nullable(); // Partner Info. (User ID)
            $table->string('contact')->unique(); // Contact (phone/email)
            $table->string('store_name'); // Store Name
            $table->string('password'); // Password (hashed)
            $table->string('location')->nullable(); // Location
            $table->enum('status', ['active', 'inactive'])->default('active'); // Status
            $table->timestamps(); // created_at = Reg. Date

            // Foreign key constraint (optional)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('vendors');
    }
}

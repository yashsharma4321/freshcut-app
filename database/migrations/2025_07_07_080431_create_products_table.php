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
       Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('category_id');
            $table->string('category_name');

            $table->string('product_image')->nullable();
            $table->string('product_name');
            $table->string('product_variant')->nullable();

            $table->integer('quantity');
            $table->enum('unit', ['piece', 'kg', 'g', 'ltr', 'ml']);

            $table->decimal('mrp', 10, 2);
            $table->decimal('selling_price', 10, 2);
            $table->string('save_offer')->nullable();

            $table->timestamps();

            // Foreign key constraint
            $table->foreign('category_id')
                  ->references('id')->on('categories')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

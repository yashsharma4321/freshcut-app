<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('code')->unique();
            $table->enum('type', ['flat', 'percentage', 'buy_one_get_one', 'free_shipping']);
            $table->decimal('amount', 8, 2)->nullable(); // for flat/percentage
            $table->decimal('min_order_amount', 8, 2)->nullable();

            // Nullable product/category relation
            $table->unsignedBigInteger('product_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();

            // Optional for display purposes if you want
            $table->string('product_name')->nullable();
            $table->string('category_name')->nullable();

            $table->date('start_date');
            $table->date('end_date');

            $table->enum('status', ['active', 'inactive'])->default('inactive');

            $table->timestamps();

            // Optional: If you want to keep foreign keys uncomment below:
            // $table->foreign('product_id')->references('id')->on('products')->onDelete('set null');
            // $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
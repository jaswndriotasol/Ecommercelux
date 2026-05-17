<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cj_products', function (Blueprint $table) {
            $table->id();
            $table->string('cj_pid')->unique();           // CJ product ID
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('main_image')->nullable();
            $table->json('images')->nullable();
            $table->decimal('cj_price', 10, 2)->default(0);   // CJ cost in USD
            $table->decimal('sell_price', 10, 2)->default(0);  // Our selling price in INR
            $table->string('sku')->nullable();
            $table->integer('stock')->default(0);
            $table->string('category_name')->nullable();
            $table->json('shipping_info')->nullable();
            $table->boolean('is_published')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cj_products');
    }
};

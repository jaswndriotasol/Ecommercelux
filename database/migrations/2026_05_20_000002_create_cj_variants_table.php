<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cj_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cj_product_id')->constrained('cj_products')->cascadeOnDelete();
            $table->string('cj_vid')->unique();            // CJ variant ID
            $table->string('sku');
            $table->string('name')->nullable();
            $table->string('size')->nullable();
            $table->string('color')->nullable();
            $table->string('image')->nullable();
            $table->decimal('cj_price', 10, 2)->default(0);
            $table->decimal('sell_price', 10, 2)->default(0);
            $table->integer('stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cj_variants');
    }
};

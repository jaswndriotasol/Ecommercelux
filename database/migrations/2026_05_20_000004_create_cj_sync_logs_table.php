<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cj_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('type');           // product_import|stock_sync|order_submit|order_sync|image_download
            $table->string('status');         // success|failed
            $table->string('reference')->nullable();  // product ID, order ID etc.
            $table->text('message')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cj_sync_logs');
    }
};

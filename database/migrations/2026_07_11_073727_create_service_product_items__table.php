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
        Schema::create('service_product_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prouduct_id')->references('id')->on('products')->cascadeOnDelete();
            $table->foreignId('service_id')->references('id')->on('service_products')->cascadeOnDelete();
            $table->string('value',200)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_product_items');
    }
};

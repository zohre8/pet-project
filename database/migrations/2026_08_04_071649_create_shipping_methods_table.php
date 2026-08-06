<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_methods', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('key')->unique();
            $table->unsignedBigInteger('cost')->default(0);
            $table->unsignedTinyInteger('delivery_days_min')->nullable();
            $table->unsignedTinyInteger('delivery_days_max')->nullable();
            $table->enum('status', ['active', 'pending'])->default('active');
            $table->integer('sort')->default(1000);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_methods');
    }
};

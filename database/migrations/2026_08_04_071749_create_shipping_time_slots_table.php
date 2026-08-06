<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_time_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipping_method_id')->constrained('shipping_methods')->cascadeOnDelete();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedBigInteger('extra_cost')->default(0);
            $table->unsignedInteger('capacity')->nullable();
            $table->enum('status', ['active', 'pending'])->default('active');
            $table->timestamps();

            $table->index(['shipping_method_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_time_slots');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            $table->string('gateway_key');
            $table->unsignedBigInteger('amount');

            $table->string('authority')->nullable()->index();
            $table->string('ref_id')->nullable()->index();
            $table->string('card_pan')->nullable();

            $table->enum('status', ['pending', 'success', 'failed', 'canceled'])->default('pending');

            $table->string('description')->nullable();
            $table->json('request_payload')->nullable();
            $table->json('callback_payload')->nullable();
            $table->string('ip_address')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};

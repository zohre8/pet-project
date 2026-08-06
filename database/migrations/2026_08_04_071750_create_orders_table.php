<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->foreignId('address_id')->nullable()->constrained('addresses')->nullOnDelete();
            $table->json('address_snapshot')->nullable();

            $table->foreignId('shipping_method_id')->nullable()->constrained('shipping_methods')->nullOnDelete();
            $table->string('shipping_title_snapshot')->nullable();
            $table->unsignedBigInteger('shipping_cost')->default(0);

            $table->foreignId('shipping_time_slot_id')->nullable()->constrained('shipping_time_slots')->nullOnDelete();
            $table->string('shipping_time_slot_snapshot')->nullable();

            $table->string('payment_method_key')->nullable();

            $table->unsignedBigInteger('subtotal')->default(0);

            $table->string('coupon_code')->nullable();
            $table->unsignedBigInteger('discount_amount')->default(0);
            $table->string('gift_card_code')->nullable();
            $table->unsignedBigInteger('gift_card_amount')->default(0);

            $table->unsignedBigInteger('total')->default(0);

            $table->enum('status', [
                'pending_payment',
                'processing',
                'shipped',
                'delivered',
                'canceled',
                'expired',
            ])->default('pending_payment');

            $table->timestamp('reserved_until')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('tracking_code')->nullable();
            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['status', 'reserved_until']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

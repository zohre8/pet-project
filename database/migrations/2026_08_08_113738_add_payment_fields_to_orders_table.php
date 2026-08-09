<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_source', ['gateway', 'wallet', 'cod'])->nullable()->after('payment_method_key');
            $table->unsignedBigInteger('paid_amount')->default(0)->after('total');
            $table->timestamp('refunded_at')->nullable()->after('paid_at');
            $table->text('refund_note')->nullable()->after('refunded_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_source', 'paid_amount', 'refunded_at', 'refund_note']);
        });
    }
};

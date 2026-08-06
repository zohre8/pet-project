<?php

namespace App\Console\Commands;

use App\Services\Order\OrderService;
use Illuminate\Console\Command;

class ReleaseExpiredOrders extends Command
{
    protected $signature = 'orders:release-expired';

    protected $description = 'آزادسازی موجودی رزروشده سفارش‌های پرداخت‌نشده‌ی منقضی';

    public function handle(OrderService $orderService)
    {
        $count = $orderService->releaseExpiredOrders();

        $this->info("{$count} سفارش منقضی آزاد شد.");

        return self::SUCCESS;
    }
}

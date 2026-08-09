<?php

namespace App\Services\Wallet;

use App\Models\Wallet;
use App\Models\WalletChargeRequest;
use Illuminate\Support\Facades\DB;

class WalletService
{
    public function walletOf(int $userId): Wallet
    {
        return Wallet::firstOrCreate(['user_id' => $userId], ['balance' => 0]);
    }

    public function balance(int $userId): int
    {
        return $this->walletOf($userId)->balance;
    }

    public function deductForOrder(int $userId, int $amount, int $orderId): void
    {
        DB::transaction(function () use ($userId, $amount, $orderId) {

            $wallet = Wallet::where('user_id', $userId)->lockForUpdate()->first()
                ?? $this->walletOf($userId);

            if (!$wallet->hasBalance($amount)) {
                throw new \Exception('موجودی کیف پول کافی نیست');
            }

            $wallet->decrement('balance', $amount);

            $wallet->transactions()->create([
                'type' => 'deduct',
                'amount' => -$amount,
                'order_id' => $orderId,
                'description' => 'کسر بابت پرداخت سفارش',
            ]);
        });
    }

    public function refundForOrder(int $userId, int $amount, int $orderId): void
    {
        DB::transaction(function () use ($userId, $amount, $orderId) {

            $wallet = $this->walletOf($userId);

            $wallet->increment('balance', $amount);

            $wallet->transactions()->create([
                'type' => 'refund',
                'amount' => $amount,
                'order_id' => $orderId,
                'description' => 'بازگشت وجه بابت لغو/انقضای سفارش',
            ]);
        });
    }

    public function approveChargeRequest(WalletChargeRequest $request, int $approvedAmount, int $adminId, ?string $note = null): void
    {
        DB::transaction(function () use ($request, $approvedAmount, $adminId, $note) {

            $wallet = $this->walletOf($request->user_id);

            $wallet->increment('balance', $approvedAmount);

            $transaction = $wallet->transactions()->create([
                'type' => 'charge',
                'amount' => $approvedAmount,
                'description' => 'شارژ کیف پول (تایید رسید واریزی)',
            ]);

            $request->update([
                'approved_amount' => $approvedAmount,
                'status' => 'approved',
                'admin_note' => $note,
                'reviewed_by' => $adminId,
                'reviewed_at' => now(),
            ]);

            $transaction->update(['wallet_charge_request_id' => $request->id]);
        });
    }

    public function rejectChargeRequest(WalletChargeRequest $request, int $adminId, string $note): void
    {
        $request->update([
            'status' => 'rejected',
            'admin_note' => $note,
            'reviewed_by' => $adminId,
            'reviewed_at' => now(),
        ]);
    }
}

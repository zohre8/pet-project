<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function chargeRequest()
    {
        return $this->belongsTo(WalletChargeRequest::class, 'wallet_charge_request_id');
    }

    public function typeLabel()
    {
        return match ($this->type) {
            'charge' => 'واریز (شارژ کیف پول)',
            'deduct' => 'کسر بابت خرید',
            'refund' => 'بازگشت وجه',
            'manual_adjust' => 'اصلاح دستی توسط ادمین',
            default => $this->type,
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftCard extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function transactions()
    {
        return $this->hasMany(GiftCardTransaction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isExpired()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function hasBalance(int $amount)
    {
        return $this->balance >= $amount;
    }

    public function deduct(int $amount, ?int $orderId = null)
    {
        $this->decrement('balance', $amount);

        $this->transactions()->create([
            'order_id' => $orderId,
            'amount' => -$amount,
            'description' => 'مصرف در سفارش',
        ]);
    }

    public function refund(int $amount, ?int $orderId = null)
    {
        $this->increment('balance', $amount);

        $this->transactions()->create([
            'order_id' => $orderId,
            'amount' => $amount,
            'description' => 'بازگشت وجه (سفارش لغو/منقضی شد)',
        ]);
    }
}

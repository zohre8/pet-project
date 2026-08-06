<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'address_snapshot' => 'array',
        'reserved_until' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class);
    }

    public function shippingMethod()
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions()
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    public function lastTransaction()
    {
        return $this->hasOne(PaymentTransaction::class)->latestOfMany();
    }
    public function timeSlot()
    {
        return $this->belongsTo(ShippingTimeSlot::class, 'shipping_time_slot_id');
    }
    public function scopeMine($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByShipping($query, $shippingMethodId)
    {
        return $query->when($shippingMethodId, function ($q) use ($shippingMethodId) {
            $q->where('shipping_method_id', $shippingMethodId);
        });
    }

    public function scopeByStatus($query, $status)
    {
        return $query->when($status, function ($q) use ($status) {
            $q->where('status', $status);
        });
    }

    public function isExpired()
    {
        return $this->status === 'pending_payment'
            && $this->reserved_until
            && $this->reserved_until->isPast();
    }

    public function statusLabel()
    {
        return match ($this->status) {
            'pending_payment' => 'در انتظار پرداخت',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل شده',
            'canceled' => 'لغو شده',
            'expired' => 'منقضی شده',
            default => $this->status,
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->code)) {
                $order->code = 'ORD-' . now()->format('ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(6));
            }
        });
    }
}

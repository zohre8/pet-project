<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'extra_services' => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    public function extraServicesTotal()
    {
        if (empty($this->extra_services)) {
            return 0;
        }

        return array_sum(array_column($this->extra_services, 'price'));
    }

    public function lineTotal()
    {
        return ($this->price + $this->extraServicesTotal()) * $this->qty;
    }
}

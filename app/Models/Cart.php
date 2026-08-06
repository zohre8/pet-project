<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function total()
    {
        return $this->items->sum(function ($item) {
            return $item->price * $item->qty;
        });
    }

    public function totalQty()
    {
        return $this->items->sum('qty');
    }
}

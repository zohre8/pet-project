<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingTimeSlot extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'date' => 'date',
    ];

    public function shippingMethod()
    {
        return $this->belongsTo(ShippingMethod::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString());
    }

    public function isFull()
    {
        if (is_null($this->capacity)) {
            return false;
        }

        return $this->orders()->whereNotIn('status', ['canceled', 'expired'])->count() >= $this->capacity;
    }

    public function label()
    {
        return verta($this->date)->format('l d F') . ' — ' . substr($this->start_time, 0, 5) . ' تا ' . substr($this->end_time, 0, 5);
    }
}

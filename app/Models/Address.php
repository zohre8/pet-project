<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function toSnapshot()
    {
        return [
            'receiver_name' => $this->receiver_name,
            'receiver_mobile' => $this->receiver_mobile,
            'province_id' => $this->province_id,
            'province_title' => $this->province->name,
            'city_id' => $this->city_id,
            'city_title' => $this->city->name,
            'address' => $this->address,
            'postal_code' => $this->postal_code,
            'plaque' => $this->plaque,
            'unit' => $this->unit,
        ];
    }
}

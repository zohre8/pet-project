<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceItem extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function service()
    {
        return $this->belongsTo(ServiceProduct::class, 'service_product_id');
    }

      public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
    }
}

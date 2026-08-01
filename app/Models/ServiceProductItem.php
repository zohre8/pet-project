<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceProductItem extends Model
{
    use HasFactory;
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function service()
    {
        return $this->belongsTo(ServiceProduct::class, 'service_product_id');
    }

    public function serviceProductItem()
    {
        return $this->belongsTo(ServiceItem::class, 'service_product_item_id');
    }
}

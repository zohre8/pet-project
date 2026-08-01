<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function items()
    {
        return $this->hasMany(AttributeItem::class, 'attribute_id');
    }


       public function product()
    {
        return $this->belongsTo(Product::class);
    }

   public function attribute()
{
    return $this->belongsTo(Attribute::class, 'attribute_id');
}


public function attributeItem()
{
    return $this->belongsTo(AttributeItem::class, 'attribute_item_id');
}
     public function langs()
    {
        return $this->morphMany('App\Models\Lang', 'langs');
    }
    public function lang_active()
    {
        return $this->morphOne('App\Models\Lang', 'langs')->where('lang',app()->getLocale())->where('col_name','status')->where('text','active');
    }
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($item) {



            if(count($item->langs))
            {
                foreach ($item->langs as $lang)
                {
                    $lang->delete();
                }
            }

        });
    }
}

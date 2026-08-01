<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttributeItem extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];
    public function attribute()
    {
        return $this->belongsTo(Attribute::class, 'attribute_id');
    }
    public function productAttributes()
    {
        return $this->hasMany(ProductAttribute::class, 'attribute_item_id');
    }

    public function productVariants()
    {
        return $this->hasMany(ProductVariant::class, 'attribute_item_id');
    }

    public function isUsedInProducts(): bool
    {
         return $this->productAttributes()->exists() || $this->productVariants()->exists();

        //   return ProductAttribute::query()
        // ->where('attribute_item_id', $this->id)
        // ->whereExists(function ($query) {
        //     $query->selectRaw(1)
        //         ->from('product_variants')
        //         ->whereColumn('product_variants.product_id', 'product_attributes.product_id')
        //         ->whereColumn('product_variants.attribute_item_id', 'product_attributes.attribute_item_id');
        // })
        // ->exists();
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

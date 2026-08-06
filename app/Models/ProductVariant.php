<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];
    protected $appends = ['is_favorite'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function prices()
    {
        return $this->hasMany(ProductVariantPrice::class, 'variant_id');
    }

       public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
    }

    public function getDiscountPercentAttribute()
    {
        if (!$this->vip_price || $this->price <= 0) {
            return 0;
        }

        return round((($this->price - $this->vip_price) / $this->price) * 100);
    }

    public function scopeHasDiscount($query)
    {
        return $query
            ->active()
            ->where('vip_price', '>', 0)
            ->whereHas('product', function ($q) {
                $q->active()
                ->where('discount_status', 'active');
            });
    }


    public function attribute()
    {
        return $this->belongsTo(Attribute::class,'attribute_id');
    }

    //  public function variant()
    // {
    //     return $this->belongsTo(ProductVariant::class,'product_id');
    // }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'product_variant_id');
    }



    public function setFavoritesCache($favorites = [])
    {
        $this->favoritesCache = $favorites;

        return $this;
    }

    public function getIsFavoriteAttribute()
    {
        if (!auth()->check()) {
            return false;
        }

        if (isset($this->favoritesCache)) {
            return in_array($this->id, $this->favoritesCache);
        }

        return $this->wishlists()
            ->where('user_id', auth()->id())
            ->exists();
    }

    public function attributeItem()
    {
        return $this->belongsTo(AttributeItem::class,'attribute_item_id');
    }


    public function langs()
    {
        return $this->morphMany('App\Models\Lang', 'langs');
    }
    public function lang_active()
    {
        return $this->morphOne('App\Models\Lang', 'langs')->where('lang',app()->getLocale())->where('col_name','status')->where('text','active');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'variant_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class, 'variant_id');
    }

    public function decreaseStock(int $qty)
    {
        $this->decrement('stock', $qty);
    }

    public function increaseStock(int $qty)
    {
        $this->increment('stock', $qty);
    }

    public function hasStock(int $qty)
    {
        return $this->stock >= $qty;
    }

    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($item) {
            if($item->photo)
            {
                if(is_file($item->photo->path))
                {
                    File::delete($item->photo->path);
                    delete_directory($item->photo->path);
                }
                $item->photo->delete();
            }
            if(count($item->gallery))
            {
                foreach ($item->gallery as $photo)
                {
                    if(is_file($photo->path))
                    {
                        File::delete($photo->path);
                        delete_directory($photo->path);
                    }
                    $photo->delete();
                }
            }

            if(count($item->langs))
            {
                foreach ($item->langs as $lang)
                {
                    $lang->delete();
                }
            }

        });
    }

    public function scopeFilterPrice($query, $minPrice = null, $maxPrice = null)
    {
        if ($minPrice) {
            $query->whereRaw("
                (CASE
                    WHEN vip_price > 0 THEN vip_price
                    ELSE price
                END) >= ?
            ", [$minPrice]);
        }

        if ($maxPrice) {
            $query->whereRaw("
                (CASE
                    WHEN vip_price > 0 THEN vip_price
                    ELSE price
                END) <= ?
            ", [$maxPrice]);
        }
        return $query;
    }

    public function scopeOrderByFinalPrice($query, $direction = 'asc')
    {
        return $query->orderByRaw("
            CASE
                WHEN vip_price > 0 THEN vip_price
                ELSE price
            END {$direction}
        ");
    }



    public function scopeOrderByPopular($query)
    {
        return $query->orderBy(
            Product::select('seen')
                ->whereColumn('products.id', 'product_variants.product_id'),
            'desc'
        );
    }

    public function scopeOrderBySales($query)
    {
        return $query->orderBy(
            Product::select('sales_count')
                ->whereColumn('products.id', 'product_variants.product_id'),
            'desc'
        );
    }

    public function scopeOrderByDiscount($query)
    {
        return $query
            ->where('vip_price', '>', 0)
            ->whereHas('product', function ($q) {
                $q->where('discount_status', 'active');
            })
            ->orderByRaw("
                ((price - vip_price) / price) DESC
            ");
    }
}

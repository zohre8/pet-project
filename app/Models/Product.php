<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Product extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'tags' => 'array',
    ];

    public function photo()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status','active')->where('type','photo');
    }
    public function gallery()
    {
        return $this->morphMany('App\Models\Photo', 'pictures')->where('status','active')->where('type','gallery');
    }
    public function category()
    {
        return $this->belongsTo(Category::class,'category_id');
    }

    public function categories()
    {
        return $this->belongsToMany(
            Category::class,
            'product_categories',
            'product_id',
            'category_id'
        );
    }

    public function getLeafCategoriesAttribute()
    {
        return $this->categories->filter(function ($category) {

            return !$this->categories->contains(function ($cat) use ($category) {

                return $cat->parent_id == $category->id;

            });

        });
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class,'brand_id');
    }

    /**
     * model product
     */

    public function variants()
    {
        return $this->hasMany(ProductVariant::class ,'product_id' );
    }

    public function serviceValue($serviceId)
    {
        $productService = $this->services
            ->where('service_product_id', $serviceId)
            ->first();

        if (! $productService) {
            return '-';
        }

        $service = $productService->service;

        switch ($service->type) {

            case 'month':
                return $productService->value . ' ماه';

            case 'price':
                return number_format($productService->value) . ' تومان';

            default:
                return 'دارد';
        }
    }

    public function firstVariant()
    {
        return $this->hasOne(ProductVariant::class)->where('status','active')->oldestOfMany();
    }

    public function getPriceRangeAttribute()
{
    $prices = $this->variants
        ->where('status', 'active')
        ->map(function ($variant) {

            return $variant->vip_price > 0
                ? $variant->vip_price
                : $variant->price;

        });

    return [
        'min' => $prices->min(),
        'max' => $prices->max(),
    ];
}


    public function productServices()
    {
        return $this->hasOne(ServiceProductItem::class,'prouduct_id')->where('status','active');
    }

    public function textServices()
    {
        return $this->hasMany(ServiceProductItem::class, 'prouduct_id')
            ->where('status', 'active')
            ->whereHas('service', function ($q) {
                $q->where('type', 'text');
            })
            ->with('service');
    }

    public function typeServices()
    {
         return $this->hasMany(ServiceProductItem::class, 'prouduct_id')
        ->where('status', 'active')
        ->whereHas('service', function ($q) {
            $q->whereIn('type', ['text', 'month']);
        })
        ->with('service');
    }


    // public function tags()
    // {
    //     return $this->belongsToMany(Tag::class , 'product_tags');
    // }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class,'product_id');
    }


    public function services()
    {
        return $this->hasMany(ServiceProductItem::class,'prouduct_id');
    }

    public function comments()
    {
        return $this->hasMany(ProductComment::class,'product_id');
    }

     public function questions()
    {
        return $this->hasMany(ProductQuestion::class,'product_id');
    }

    public function averageRating()
    {
        return round($this->comments()
            ->where('status', 'active')
            ->avg('rating'), 1);
    }

    public function ratingStars()
    {
        $average = $this->averageRating();

        return [
            'full' => floor($average),
            'empty' => 5 - floor($average),
        ];
    }

    public function ratingCount($star)
    {
        return $this->comments()
            ->where('status', 'active')
            ->where('rating', $star)
            ->count();
    }

    public function ratingTotal()
    {
        return $this->comments()
            ->where('status', 'active')
            ->count();
    }

    public function ratingPercent($star)
    {
        $total = $this->ratingTotal();

        if ($total == 0) {
            return 0;
        }

        return round(($this->ratingCount($star) * 100) / $total);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function discounts()
    {
         return $this->hasMany(ProductDiscount::class);
    }

     public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
    }
    public function scopeDiscountActive($query)
    {
        return $query->where('discount_status', 'active');
    }

    // public function scopeSpecialActive($query)
    // {
    //     return $query->where('special_offers', 'active');
    // }

    protected $appends = ['is_favorite'];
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

    public function scopeSpecialActive($query)
    {
        return $query->whereHas('variants', function($q){
            $q->where('vip_price', '>', 0);
        });
    }

    public function getImagesAttribute()
    {
        $images = $this->gallery->collect();

        if ($this->photo) {
            $images->prepend($this->photo);
        }

        return $images;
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
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class, 'product_id');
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
}

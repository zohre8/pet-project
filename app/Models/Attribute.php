<?php

namespace App\Models;

use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    use HasFactory;

     protected $guarded = ['id', 'created_at', 'updated_at'];


    public function photo()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status','active')->where('type','photo');
    }

    public function items()
    {
        return $this->hasMany(AttributeItem::class);
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function products()
    {
        return $this->belongsToMany(
            Product::class,
            'product_attributes',
            'attribute_id',
            'product_id'
        );
    }

    public function canChangeStatus()
    {
        if ($this->products()->exists()) {
            return false;
        }

        if ($this->items()->exists()) {
            return false;
        }

        return true;
    }

    public function productVariants()
    {
    return $this->hasMany(ProductVariant::class, 'attribute_id');
    }

    public function isUsedInProducts()
    {
        return $this->productVariants()->exists();
    }

    public function isFilterInProducts()
    {
        return $this->products()->exists();
    }
    public function langs()
    {
        return $this->morphMany('App\Models\Lang', 'langs');
    }
    public function lang_active()
    {
        return $this->morphOne('App\Models\Lang', 'langs')
        ->where('lang',app()->getLocale())
        ->where('col_name','status')
        ->where('text','active');
    }
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($item) {

            if ($item->products()->exists()) {
                throw new \Exception('این ویژگی به محصول متصل است. امکان حذف وجود ندارد');
            }

            if ($item->items()->exists()) {
                throw new \Exception('این ویژگی دارای زیر آیتم است. امکان حذف وجود ندارد');
            }

            if($item->photo)
            {
                if(is_file($item->photo->path))
                {
                    File::delete($item->photo->path);
                    delete_directory($item->photo->path);
                }
                $item->photo->delete();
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

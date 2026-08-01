<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

     protected $guarded = ['id', 'created_at', 'updated_at'];


     public function tags()
     {
        return $this->belongsToMany(Product::class, 'product_tags');
     }

     public function isUsedInProducts(): bool
    {
        return Product::whereJsonContains('tags', (string) $this->id)
            ->orWhereJsonContains('tags', $this->id)
            ->exists();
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

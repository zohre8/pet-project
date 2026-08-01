<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuLink extends Model
{
    use HasFactory;
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
    }

   public function getTypePlaceAttribute()
    {
        return match ($this->location) {
            'header' => 'هدر',
            'footer' => 'فوتر',
            default => 'ثبت نشده',
        };
    }

    public function getTypeStatusAttribute()
    {
        return match ($this->type) {
            'quick_links' => '<span class="badge badge-success">دسترسی سریع</span>',
            'customer_service' => '<span class="badge badge-success">خدمات مشتریان</span>',
            default => '<span class="badge badge-warning">نامشخص</span>',
        };
    }

    public function getLocationTitleAttribute()
    {
        return match ($this->location) {
            'header' => 'منوهای هدر',
            'footer' => 'منوهای فوتر',
            default => 'نامشخص',
        };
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

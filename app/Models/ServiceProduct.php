<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class ServiceProduct extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

     public function icon()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status', 'active')->where('type', 'icon');
    }
     public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

      public function serviceItems()
    {
        return $this->hasMany(ServiceItem::class,'service_product_id')->where('status', 'active');
    }


     public function type()
    {
        return match ($this->type) {
            'none' => ' -----',
            'price' =>'مالی',
            'month' => 'ماه',
            'text' => 'متن',
            default =>'نامشخص',
        };
    }

       public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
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

            if ($item->icon) {
                if (is_file($item->icon->path)) {
                    File::delete($item->icon->path);
                    delete_directory($item->icon->path);
                }
                if (is_file($item->icon->thumbnail)) {
                    File::delete($item->icon->thumbnail);
                    delete_directory($item->icon->thumbnail);
                }
                $item->icon->delete();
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

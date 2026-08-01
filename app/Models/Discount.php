<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory;
     protected $guarded = ['id', 'created_at', 'updated_at'];


     public function tags()
     {
        return $this->belongsToMany(Product::class, 'product_tags');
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

       public function expireDate()
    {
         if (!$this->expires_at) {
        return '-';
    }

    return my_jdate($this->expires_at, 'Y/m/d H:i');
        // if (!$this->expires_at) {
        //     return '-';
        // }

        // if (lang_admin() == 'fa') {
        //     return my_jdate($this->expires_at, 'Y/m/d H:i');
        // }

        // return \Carbon\Carbon::parse($this->expires_at)->format('Y-m-d H:i');
    }
}

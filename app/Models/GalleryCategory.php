<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class GalleryCategory extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];
    public function galleries()
    {
        return $this->hasMany('App\Models\Gallery', 'category_id');
    }
    public function gallery_p()
    {
        return $this->hasMany('App\Models\Gallery', 'category_id')->where('type','photo');
    }
    public function gallery_v()
    {
        return $this->hasMany('App\Models\Gallery', 'category_id')->where('type','video');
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
            if(count($item->galleries))
            {
                foreach ($item->galleries as $gallery)
                {
                    File::delete($gallery->file);
                    delete_directory($gallery->file);
                    $gallery->delete();
                }
            }
            if(is_file($item->pic))
            {
                File::delete($item->pic);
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
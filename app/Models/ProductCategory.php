<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class ProductCategory extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function photo()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status','active')->where('type','photo');
    }
    public function parent()
    {
        return $this->belongsTo('App\Models\ProductCategory', 'parent_id');
    }
    public function childs()
    {
        return $this->hasMAny('App\Models\ProductCategory', 'parent_id')->orderBy('sort');
    }
    public static function childs_active($id)
    {
        $cats=ProductCategory::where('parent_id',$id)->orderBy('sort');
        if (default_lang() == app()->getLocale()) {
            $cats = $cats->where('status', 'active');
        } else {
            $cats = $cats->whereHas('lang_active');
        }
        $cats=$cats->get();
        return $cats;
    }
    public function products()
    {
        return $this->hasMAny('App\Models\Product', 'category_id');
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
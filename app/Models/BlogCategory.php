<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogCategory extends Model
{
    use HasFactory;
     protected $guarded = ['id', 'created_at', 'updated_at'];

    public function photo()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status','active')->where('type','photo');
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class,'category_id');
    }

    public function isUsedInBlogs(): bool
    {
        return $this->blogs()->exists();
    }

    public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
    }

    public function blog()
    {
        return $this->belongsTo(Blog::class);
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

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Blog extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function photo()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status','active')->where('type','photo');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function blogCategory()
    {
        return $this->belongsTo(BlogCategory::class,'category_id');
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class,'blog_id')->whereNull('parent_id');;
    }

    public function getReadingTimeAttribute()
    {
        $text = strip_tags($this->text);

        $words = preg_split('/\s+/u', trim($text));

        return max(1, ceil(count($words) / 180));
    }

    public function getShortTextAttribute()
    {
        $content = $this->text;

        preg_match_all('/<(ul|li|h1|h2|h3|p|figure).*?<\/\1>/is', $content, $matches);

        if (!empty($matches[0])) {
            return implode('', array_slice($matches[0], 0, 2));
        }

        return $content;
    }


    public function getLongTextAttribute()
    {
        $content = $this->text;

        preg_match_all('/<(ul|li|h1|h2|h3|p|figure).*?<\/\1>/is', $content, $matches);


        if (!empty($matches[0])) {

            return implode('', array_slice($matches[0], 2));
        }

        return '';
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

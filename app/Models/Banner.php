<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;


class Banner extends Model
{
    use HasFactory;
     protected $guarded = ['id', 'created_at', 'updated_at'];

    public function photo()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status','active')->where('type','photo');
    }
    public function photo_default()
    {
        return $this->morphOne('App\Models\Photo', 'pictures')->where('status','active')->where('type','photo_default');
    }

    public function type_place()
    {
        switch ($this->type)
        {
            case 'index_1':
                $res='صفحه اصلی(کنار اسلایدر)';
                break;
            case 'index_2':
                $res='صفحه اصلی(زیر پیشنهادات ویژه)';
                break;
            default:
                $res='ثبت نشده';
                break;

        }
        return $res;
    }
    public function type_status()
    {
        switch ($this->status)
        {
            case 'active':
                $res='<span class="badge badge-success">انتشار</span>';
                break;
            case 'pending':
                $res='<span class="badge badge-danger">عدم انتشار</span>';
                break;
            default:
                $res='<span class="badge badge-warning">نامشخص</span>';
                break;

        }
        return $res;
    }

    public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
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
            if($item->photo_default)
            {
                if(is_file($item->photo_default->path))
                {
                    File::delete($item->photo_default->path);
                    delete_directory($item->photo_default->path);
                }
                $item->photo_default->delete();
            }
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogComment extends Model
{
    use HasFactory;

     protected $guarded = ['id', 'created_at', 'updated_at'];

      public function blog()
    {
        return $this->belongsTo(Blog::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(BlogComment::class, 'parent_id');
    }


      public function langs()
    {
        return $this->morphMany(Lang::class, 'langs');
    }

     public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
    }

     public function replies()
    {
        return $this->hasMany(BlogComment::class, 'parent_id')
            ->where('status', 'active')
            ->with(['user', 'replies'])
            ->latest();
    }
}

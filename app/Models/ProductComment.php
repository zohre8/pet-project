<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductComment extends Model
{
    use HasFactory;

     protected $guarded = ['id', 'created_at', 'updated_at'];

      public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(ProductComment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(ProductComment::class, 'parent_id')->orderBy('id');
    }

      public function langs()
    {
        return $this->morphMany(Lang::class, 'langs');
    }

    public function reactions()
    {
        return $this->hasMany(ProductCommentReaction::class,'comment_id');
    }

      public function getLikesCountAttribute()
    {
        return $this->reactions->where('type', 'like')->count();
    }

    public function getDislikesCountAttribute()
    {
        return $this->reactions->where('type', 'dislike')->count();
    }

     public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
    }

    public function recommendText()
    {
        return match ($this->recommend) {
            'yes' => 'خرید این محصول را پیشنهاد می‌کنم',
            'no' => 'خرید این محصول را پیشنهاد نمی‌کنم',
            'neutral' => 'نظری ندارم',
            default => 'ثبت نشده',
        };
    }

    public function recommendIcon()
    {
        return match ($this->recommend) {
            'yes' => 'bi-hand-thumbs-up text-success',
            'no' => 'bi-hand-thumbs-down text-danger',
            'neutral' => 'bi-dash-circle text-secondary',
            default => 'bi-question-circle text-muted',
        };
    }
}

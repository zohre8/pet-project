<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductQuestion extends Model
{
    use HasFactory;

     protected $guarded = ['id', 'created_at', 'updated_at'];
      public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(ProductQuestion::class, 'parent_id');
    }

      public function replies()
    {
        return $this->hasMany(ProductQuestion::class, 'parent_id')
            ->orderBy('id');
    }

    public function answer()
    {
        return $this->hasOne(ProductQuestion::class, 'parent_id')
            ->where('status', 'active')
            ->with('user');
    }

     public function scopeActive($query)
    {
        if (default_lang() == lang()) {
            return $query->where('status', 'active');
        }

        return $query->whereHas('lang_active');
    }

}

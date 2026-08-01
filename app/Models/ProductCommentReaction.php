<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCommentReaction extends Model
{
    use HasFactory;


    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function comment()
    {
        return $this->belongsTo(ProductComment::class,'comment_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getLikesAttribute()
    {
        return ProductCommentReaction::where('comment_id', $this->id)
            ->where('type', 'like')
            ->count();
    }

    public function getDislikesAttribute()
    {
        return ProductCommentReaction::where('comment_id', $this->id)
            ->where('type', 'dislike')
            ->count();
    }
}

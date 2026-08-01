<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Redirect extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function user_create()
    {
        return $this->belongsTo('App\Models\User', 'user_id_create');
    }
    public function user_edit()
    {
        return $this->belongsTo('App\Models\User', 'user_id_edit');
    }

}
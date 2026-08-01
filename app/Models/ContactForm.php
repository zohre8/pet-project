<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class ContactForm extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public static function show_seen($item)
    {
        $item->seen='yes';
        $item->update();
    }
}
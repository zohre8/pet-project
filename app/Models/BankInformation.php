<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class BankInformation extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];
    protected $table = 'bank_informations';
}

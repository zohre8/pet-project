<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class WalletChargeRequest extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function receipt()
    {
        return $this->morphOne(Photo::class, 'pictures')->where('status', 'active')->where('type', 'receipt');
    }

    public function statusLabel()
    {
        return match ($this->status) {
            'pending' => 'در انتظار بررسی',
            'approved' => 'تایید شده',
            'rejected' => 'رد شده',
            default => $this->status,
        };
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($item) {
            if ($item->receipt) {
                if (is_file(public_path($item->receipt->path))) {
                    File::delete(public_path($item->receipt->path));
                }
                $item->receipt->delete();
            }
        });
    }
}

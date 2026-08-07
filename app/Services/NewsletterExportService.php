<?php

namespace App\Services;

use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Storage;

class NewsletterExportService
{
    public function createExcel($ids)
    {

        $items = NewsletterSubscriber::whereIn('id',$ids)->get();
        $filename = 'newsletter_'.time().'.csv';
        $path = storage_path('app/public/'.$filename);
        $file = fopen($path,'w');

        fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($file,[
            'ایدی',
            'ایمیل',
            'تاریخ ثبت'
        ]);
        foreach($items as $key=>$item){
            fputcsv($file,[
                $key+1,
                $item->email,
               my_jdate($item->created_at,'d F Y')
            ]);
        }

        fclose($file);
        return asset('storage/'.$filename);

    }
}

<?php

use App\Models\Lang;
use App\Models\LangSet;
use App\Models\SiteWord;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

if (!function_exists('captcha')) {
    function captcha()
    {
        header('Content-type: image/jpeg');
        $image_name = rand(100, 120);
        $string = rand(1000, 9999);
        session(['captcha_code' => $string]);
        $font_size = 30;
        $img_width = 150;
        $img_height = 40;

        $image = imagecreate($img_width, $img_height); // create background image with dimensions
        imagecolorallocate($image, 255, 255, 255); // set background color
        $text_color = imagecolorallocate($image, 0, 0, 0); // set captcha text color
        imagettftext($image, $font_size, 0, 15, 30, $text_color, 'Vazir-Bold.ttf', $string);
        $image_name = 'captcha' . '/' . $image_name . '.png';
        imagejpeg($image, $image_name);
        imagedestroy($image);
        return $image_name;
//            return 44;
    }
}

if (!function_exists('generateSlug')) {
    function generateSlug($title)
    {
        // تبدیل به حروف کوچک
        $slug = strtolower($title);

        // حذف کاراکترهای غیرمجاز
        $slug = preg_replace('/[^a-z0-9\-]/', '-', $slug);

        // جایگزینی فاصله‌ها با '-'
        $slug = preg_replace('/\s+/', '-', $slug);

        // حذف کاراکترهای اضافی '-'
        $slug = trim($slug, '-');

        return $slug;
    }
}



if (!function_exists('generatePersichSlug')) {
    function generatePersichSlug($title)
    {
        $title = str_replace(
            ['ي', 'ك'],
            ['ی', 'ک'],
            $title
        );

        // تبدیل حروف انگلیسی به کوچک
        $title = mb_strtolower($title, 'UTF-8');

        $slug = trim($title);
        $slug = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $slug);
        $slug = preg_replace('/[\s]+/u', '-', $slug);
        $slug = preg_replace('/-+/u', '-', $slug);

        return trim($slug, '-');
    }
}

if (!function_exists('limitText')) {
     function limitText($text, $limit = 28, $end = '...')
    {
        return Str::limit($text, $limit, $end);
    }
}

if (!function_exists('clean_link')) {

    function clean_link($value)
    {
        return trim(
            preg_replace('/\s+/', '_', $value)
        );
    }

}

if (!function_exists('optimize_img')) {
    function optimize_img($path)
    {
        $WEBSERVICE = 'http://api.resmush.it/ws.php?img=';
        $optimized_png_arr = json_decode(file_get_contents($WEBSERVICE . urlencode(url($path))));

        if (isset($optimized_png_arr->dest)) {
            $optimized_png_url = $optimized_png_arr->dest;

            $fp = fopen($path, 'w+');

            $ch = curl_init($optimized_png_url);
            curl_setopt($ch, CURLOPT_FILE, $fp);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_TIMEOUT, 1000);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla5.0');
            curl_exec($ch);

            curl_close($ch);
            fclose($fp);
        }
    }
}

if (!function_exists('ip_address')) {
    function ip_address()
    {
        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if (getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if (getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if (getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if (getenv('HTTP_FORWARDED'))
            $ipaddress = getenv('HTTP_FORWARDED');
        else if (getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        return $ipaddress;
    }
}

if (!function_exists('isFile')) {
    function isFile($url)
    {

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($code == 200) {
            $status = true;
        } else {
            $status = false;
        }
        curl_close($ch);
        return $status;
    }
}


if (!function_exists('default_lang')) {
    function default_lang()
    {
        return LangSet::where('status', 'default')->firstOrFail()->lang;
    }
}
if (!function_exists('dir_set')) {
    function dir_set()
    {
        return LangSet::where('lang', app()->getLocale())->firstOrFail()->align;
    }
}
if (!function_exists('font_farsi')) {
    function font_farsi()
    {
        return LangSet::where('lang', app()->getLocale())->firstOrFail()->farsi_font;
    }
}

if (!function_exists('tab_langs')) {
    function tab_langs()
    {
        return LangSet::get();
    }
}

if (!function_exists('menu_langs')) {
    function menu_langs()
    {
        return LangSet::whereIN('status', ['active', 'default'])->where('lang', '!=', app()->getLocale())->get();
    }
}
if (!function_exists('site_lang')) {
    function site_lang()
    {
        return LangSet::where('lang', app()->getLocale())->first();
    }
}

if (!function_exists('to_gregorian_datetime')) {
    function to_gregorian_datetime($datetime)
    {
        if (!$datetime) {
            return null;
        }

        // اگر زبان پنل فارسی نبود، همان مقدار را برگردان
        // if (lang_admin() != 'fa') {
        //     return $datetime;
        // }

        // تبدیل اعداد فارسی و عربی به انگلیسی
        $datetime = str_replace(
            ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹','٠','١','٢','٣','٤','٥','٦','٧','٨','٩'],
            ['0','1','2','3','4','5','6','7','8','9','0','1','2','3','4','5','6','7','8','9'],
            $datetime
        );

        $parts = explode(' ', trim($datetime));

        $date = explode('/', str_replace('-', '/', $parts[0]));

        if (count($date) != 3) {
            return $datetime;
        }

        require_once('jdf.php');

        list($gy, $gm, $gd) = jalali_to_gregorian(
            (int)$date[0],
            (int)$date[1],
            (int)$date[2]
        );

        $time = $parts[1] ?? '00:00:00';

        // اگر ثانیه نداشت اضافه کن
        if (substr_count($time, ':') == 1) {
            $time .= ':00';
        }

        return sprintf('%04d-%02d-%02d %s', $gy, $gm, $gd, $time);
    }
}

if (!function_exists('to_jalali_datetime')) {
    function to_jalali_datetime($datetime)
    {
        if (!$datetime) {
            return null;
        }

        if (lang_admin() != 'fa') {
            return $datetime;
        }

        return my_jdate($datetime, 'Y/m/d H:i');
    }
}

if (!function_exists('lang_admin')) {
    function lang_admin()
    {
        return session('admin-lang');
    }
}
if (!function_exists('lang')) {
    function lang()
    {
        return app()->getLocale();
    }
}
if (!function_exists('store_lang')) {
    function store_lang($item, $request, $cols, $type, $end = null)
    {
        $langs = LangSet::all();

        if ($type == 'edit') {
            foreach ($item->langs as $l_del) {
                $l_del->delete();
            }
        }
        foreach ($langs as $lang) {
            foreach ($cols as $col) {
                if ($end == 'not_request') {

                    $crm_lang_en = CrmLang::where('value', $item->$col)->first();

                    if ($crm_lang_en) {
                        $crm_lang = CrmLang::where('parent_id', $crm_lang_en->id)->where('lang', $lang->lang)->first();

                        if ($crm_lang) {
                            $new_l = new Lang();
                            $new_l->col_name = $col;
                            $new_l->lang = $lang->lang;
                            $new_l->text = $crm_lang->value;
                            $item->langs()->save($new_l);
                        }
                    }
                } else {
                    $col_lang = $col . '_' . $lang->lang;
                    if (!blank($request->$col_lang)) {
                        $new_l = new Lang();
                        $new_l->col_name = $col;
                        $new_l->lang = $lang->lang;
                        $new_l->text = $request->$col_lang;
                        $item->langs()->save($new_l);
                    }
                }
            }
        }
    }
}
if (!function_exists('read_lang')) {
    function read_lang($item, $col_name, $lang = null)
    {
        $lang = $lang == null ? lang() : $lang;
        $lang_def = LangSet::where('lang', $lang)->first();

        if ($lang_def->status == 'default') {
            $text = $item->$col_name;
        } else {
            $lang_item = $item->langs->where('lang', $lang_def->lang)->where('col_name', $col_name)->first();
            if ($lang_item)
                $text = $lang_item->text;
            else
                $text = null;
        }

        return $text;
    }
}
if (!function_exists('read_lang_word')) {
    function read_lang_word($slug,$lang=null)
    {
        $item = SiteWord::where('slug', $slug)->first();

        if (!$item) {
            return null;
        }
        $col_name = 'word';
        $lang = $lang== null ? app()->getLocale() : $lang;
        $lang_def = LangSet::where('lang', $lang)->first();

        if ($lang_def->lang == 'fa') {
            $text = $item->$col_name;
        } else {
            $text = null;
            if ($item->langs && count($item->langs)) {
                $lang_item = $item->langs->where('lang', $lang_def->lang)->where('col_name', $col_name)->first();

                if ($lang_item)
                    $text = $lang_item->text;
            }
        }
        return $text;
    }
}
if (!function_exists('status_check')) {
    function status_check($item, $lang = null)
    {
        $status = false;
        $lang = $lang ?? lang();
        $lang_def = LangSet::where('lang', $lang)->first();

        if ($lang_def->status == 'default')
            $status = $item->status == 'active' ? true : false;
        else {
            $lang_item = $item->langs->where('lang', $lang_def->lang)->where('col_name', 'status')->first();
            if ($lang_item)
                $status = $lang_item->text == 'active' ? true : false;
        }

        return $status;
    }
}
if (!function_exists('status_check_all')) {
    function status_check_all($items, $lang = null)
    {
        $lang = $lang ?? app()->getLocale();
        $items = $items->filter(function ($item) use ($lang) {
            if (status_check($item, $lang)) {
                return $item;
            }
        });

        return $items;
    }
}
if (!function_exists('num_to_en')) {
    function num_to_en($data)
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $output = str_replace($persian, $english, $data);
        return $output;
    }
}
if (!function_exists('type_file')) {
    function type_file($item)
    {
        $type = explode('.', $item);
        $end = end($type);
        return $end;
    }
}
if (!function_exists('explode_last')) {
    function explode_last($item, $joda)
    {
        $type = explode($joda, $item);
        $end = end($type);
        return $end;
    }
}
if (!function_exists('phone_check')) {
    function phone_check($item)
    {
        $number = '';
        $number .= substr($item, 0, 3);
        $number .= '-';
        $number .= substr($item, 3);
        return $number;
    }
}
if (!function_exists('status')) {
    function status($item)
    {
        switch ($item) {
            case 'active':
            {
                return '<span class="badge badge-success">فعال</span>';
                break;
            }
            case 'pending':
            {
                return '<span class="badge badge-warning">درحال بررسی</span>';
                break;
            }
            case 'blocked':
            {
                return '<span class="badge badge-danger">مسدود</span>';
                break;
            }
            case 'cancel':
            {
                return '<span class="badge badge-danger">کنسل</span>';
                break;
            }
            case 'inactive':
            {
                return '<span class="badge badge-danger">غیرفعال</span>';
                break;
            }
        }
    }
}
// if (!function_exists('file_store')) {
//     function file_store($u_file, $u_path)
//     {
//         $file = $u_file;
//         $originalName = $u_file->getClientOriginalName();
//         $destinationPath = $u_path . my_jdate(date('Y/m/d'), 'Y-m-d') . '/' . time();
//         $file->move($destinationPath, $originalName);
//         return $destinationPath . '/' . $originalName;
//     }
// }
//new

/*if (!function_exists('file_store')) {

    function file_store($u_file, $u_path)
    {
        $folder = trim($u_path, '/') . '/' . my_jdate(date('Y/m/d'), 'Y-m-d') . '/' . time();

        $folderPath = real_public_path($folder);
        $thumbFolderPath = real_public_path($folder . '/thumbs');

        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        if (!is_dir($thumbFolderPath)) {
            mkdir($thumbFolderPath, 0777, true);
        }

        $filename = Str::uuid() . '.webp';

        $mainPath = $folder . '/' . $filename;
        $thumbPath = $folder . '/thumbs/' . $filename;

        $mainFullPath = real_public_path($mainPath);
        $thumbFullPath = real_public_path($thumbPath);

        $manager = new ImageManager(new Driver());

        $manager->read($u_file)
            ->scaleDown(width: 2000)
            ->encode(new WebpEncoder(quality: 85))
            ->save($mainFullPath);

        $manager->read($u_file)
            ->scale(width: 250)
            ->encode(new WebpEncoder(quality: 90))
            ->save($thumbFullPath);

        return [
            'path' => $mainPath,
            'thumbnail' => $thumbPath,
        ];
    }
}*/

if (!function_exists('file_store')) {

    function file_store($u_file, $u_path)
    {
        $folder = trim($u_path, '/').'/'.my_jdate(date('Y/m/d'), 'Y-m-d').'/'.time();

        if (!is_dir(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }

        if (!is_dir(public_path($folder.'/thumbs'))) {
            mkdir(public_path($folder.'/thumbs'), 0777, true);
        }

        $filename = Str::uuid().'.webp';

        $mainPath = $folder.'/'.$filename;
        $thumbPath = $folder.'/thumbs/'.$filename;

        Image::read($u_file)
            ->scaleDown(width: 2000)
            ->encode(new WebpEncoder(quality: 85))
            ->save(public_path($mainPath));

        Image::read($u_file)
            ->scale(width: 250)
            ->encode(new WebpEncoder(quality: 90))
            ->save(public_path($thumbPath));

        return [
            'path' => $mainPath,
            'thumbnail' => $thumbPath,
        ];
    }
}

if (!function_exists('video_store')) {

    function video_store($u_file, $u_path)
    {
        $originalName = time().'_'.$u_file->getClientOriginalName();

        $destinationPath = public_path(
            trim($u_path, '/') . '/' . my_jdate(date('Y/m/d'), 'Y-m-d')
        );

        if (!is_dir($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $u_file->move($destinationPath, $originalName);

        return trim($u_path, '/') . '/' . my_jdate(date('Y/m/d'), 'Y-m-d') . '/' . $originalName;
    }
}

if (!function_exists('delete_directory')) {
    function delete_directory($path)
    {
        $path_array = explode('/', $path);
        $file_name = '/' . end($path_array);
        $directory_name = str_replace($file_name, '', $path);
        File::deleteDirectory($directory_name);

        $pre_path_array = explode('/', $directory_name);
        $pre_file_name = '/' . end($pre_path_array);
        $pre_directory_name = str_replace($pre_file_name, '', $directory_name);
        $arr1 = scandir($pre_directory_name);
        unset($arr1[0], $arr1[1]);

        if (count($arr1) == 0)
            File::deleteDirectory($pre_directory_name);
    }
}

if (!function_exists('my_gdate')) {
    function my_gdate($data)
    {
        $data = str_replace('-', '/', $data);
        $data = explode('/', $data);
        if (count($data) > 2) {
            require_once('jdf.php');
            $date = jalali_to_gregorian($data[0], $data[1], $data[2], '/');
            return $date;
        }
        return false;
    }
}
if (!function_exists('my_jdate')) {
    function my_jdate($date, $type)
    {
        $timestamp = (strtotime($date));
        require_once('jdf.php');
        $jalali_date = jdate($type, $timestamp);
        return $jalali_date;
    }
}

if (!function_exists('array_pluck')) {
    function array_pluck($items, $value, $title, $defult = null)
    {
        $r = [];
        if ($defult != null) {
            $r = [$defult[0] => $defult[1]];
        }

        $r += Arr::pluck($items, $value, $title);
        return $r;

    }
}
if (!function_exists('array_pluck2')) {
    function array_pluck2($items, $value, $value2, $title, $defult = null)
    {
        $r = [];
        if ($defult != null) {
            $r = [$defult[0] => $defult[1]];
        }

        $r += Arr::pluck($items, $value, $title);
        return $r;

    }
}

if (!function_exists('is_admin_panel')) {
    function is_admin_panel(): bool
    {
        return request()->routeIs('admin.*');
    }
}

if (!function_exists('panel_route')) {
    function panel_route(string $name, $params = [])
    {
        $prefix = is_admin_panel() ? 'admin.' : 'front.';
        return route($prefix . $name, $params);
    }
}

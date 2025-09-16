<?php

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Modules\Cart\Models\Cart;
use Modules\Ims\Models\Banner;
use Modules\Product\Models\Product;

if (! function_exists('routeModule')) {
    function routeModule($model, $resource = null)
    {
        if (is_string($model)) {
            return route(Str::lower($model));
        }
        $resource_before = $resource ?? Str::before(class_basename($model), '_');
        $resource_after  = $resource ?? Str::after(class_basename($model), '_');
        if ($resource_after === 'Group') {
            return route(Str::lower("{$resource_before}.{$resource_after}"), $model);
        } else {
            $relate = Str::lower($resource_before) . 'Group';
            if ($model->$relate) {
                return route(Str::lower("{$resource_before}.detail"), [$model->$relate, $model]);
            } else {
                return route(Str::lower("{$resource_before}.detail"), [$model]);
            }
        }
    }
}

function paginator($data)
{
    if (! empty($data)) {
        $perPage     = 20;
        $currentPage = request()->input('page', 1);
        $offset      = ($currentPage - 1) * $perPage;

        $paginator = new LengthAwarePaginator(
            $data->slice($offset, $perPage),
            $data->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        return $paginator;
    }
}

function setting($table_setting)
{
    $data = [];
    if (! empty($table_setting)) {
        $data['setting'] = DB::table($table_setting)
            ->where("lang", Config("ims.cur.lang"))
            ->get();
        $data['setting'] = Arr::pluck($data['setting'], "setting_value", "setting_key");
        return $data;
    }
}

// function lang($table_lang){
//     if(!empty($table_lang)){
//         $data[$table_lang] = DB::table($table_lang)
//             ->where("lang", Config("ims.cur.lang"))
//             ->get()
//             ->pluck("lang_value", "lang_key");
//         return $data[$table_lang];
//     }
// }

function banner($banner, $show_mod)
{
    if (! empty($banner)) {
        $data = Banner::where("lang", Config("ims.cur.lang"))
            ->where("group_name", $banner)
            ->when($show_mod ?? null, function ($query) use ($show_mod) {
                $query->where('show_mod', $show_mod);
            })
            ->get()->toArray();
        return $data;
    }
}

// mã hóa chuỗi
function encrypt_decrypt($action, $string, $secret_key, $secret_iv)
{
    $output         = false;
    $encrypt_method = "AES-256-CBC";
    // $secret_key = 'This is my secret key';
    // $secret_iv = 'This is my secret iv';
    // hash
    $key = hash('sha256', $secret_key);
    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
    $iv = substr(hash('sha256', $secret_iv), 0, 16);
    if ($action == 'encrypt') {
        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        // $output = bin2hex($output);
    } else if ($action == 'decrypt') {
        // $output = openssl_decrypt($this->base64_decode($string), $encrypt_method, $key, 0, $iv);
        // $string = hex2bin($string);
        $output = openssl_decrypt($string, $encrypt_method, $key, 0, $iv);
    }
    return $output;
}

// kiểm tra độ sáng banner
function getBrightness($img_path)
{
    if (file_exists($img_path)) { //path
        $gdHandle = imagecreatefromstring(file_get_contents($img_path));
        $width    = imagesx($gdHandle);
        $height   = imagesy($gdHandle);

        $totalBrightness = 0;
        for ($x = 0; $x < $width; $x++) {
            for ($y = 0; $y < $height; $y++) {
                $rgb = imagecolorat($gdHandle, $x, $y);

                $red   = ($rgb >> 16) & 0xFF;
                $green = ($rgb >> 8) & 0xFF;
                $blue  = $rgb & 0xFF;

                $totalBrightness += (max($red, $green, $blue) + min($red, $green, $blue)) / 2;
            }
        }
        imagedestroy($gdHandle);
        return ($totalBrightness / ($width * $height)) / 2.55;
    }
}

if (! function_exists('price_format')) {
    function price_format($price)
    {
        return number_format($price, 0, '', '.') . 'đ';
    }
}

<?php

use Carbon\Carbon;
use Morilog\Jalali\Jalalian;

if (!function_exists("generateFileName")) {
    function generateFileName(\Illuminate\Http\UploadedFile $file)
    {
        $extension = $file->getClientOriginalExtension();
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $name = preg_replace("/[^a-zA-Z0-9]+/", "", $name); // Remove special characters
        return $name . '_' . time() . '.' . $extension;
    }
}

if (!function_exists("storeFile")) {
    function storeFile(\Illuminate\Http\UploadedFile $file,string $dir)
    {
        if (!$file) return '';
        $fileName = generateFileName($file);
        $filePath = $file->storeAs($dir, $fileName, 'public');
        $url = asset('storage/' . $filePath);
        return $url;
    }
}
if (!function_exists('parse_jalali')) {
    function parse_jalali($date)
    {
        return function ($type) use ($date) {
            try {
                $gregorianDate = Carbon::parse($date);
                $persianDate = Jalalian::fromCarbon($gregorianDate);
                $types = [
                    'full' => 'Y/m/d H:i:s',
                    'time' => 'H:i:s',
                    'date' => 'Y/m/d'
                ];
                $o = _o($types);
                $current_type = $o($type, 'full');
                return $persianDate->format($current_type);
            } catch (\Throwable $th) {
                return $date;
            }
        };
    }
}
if (!function_exists('_o')) {
    function _o($arr)
    {
        return function ($selector, $default) use ($arr) {
            $ex = explode(".", $selector);
            $re = array_reduce($ex, function ($acc, $i) use ($default) {
                try {
                    $acc = $acc[$i];
                } catch (\Throwable $th) {
                    $acc = null;
                }
                return $acc;
            }, $arr);
            if (!$re) {
                return $default;
            } else {
                return $re;
            }
        };
    }
}

<?php

use Illuminate\Support\Str;

if (!function_exists('get_trans_name_file')) {
    /**
     * @param string|\Illuminate\Http\UploadedFile $file
     *
     * @return string
     */
    function get_trans_name_file($file)
    {
        if (is_string($file)) {
            $extension = pathinfo($file, PATHINFO_EXTENSION);
            $filename = pathinfo($file, PATHINFO_FILENAME);
        } else {
            $extension = mb_strtolower($file->getClientOriginalExtension());
            $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        }

        return Str::slug($filename) . '.' . $extension;
    }
}

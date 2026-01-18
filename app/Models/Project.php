<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    //
    protected $guarded = [];

    public static string $disk = "custom";

    public static function UploadImage($file)
    {
        $path = $file->store('/covers', [
            "disk" => static::$disk
        ]);

        return $path;
    }
}

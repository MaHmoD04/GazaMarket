<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/** صور الموقع محفوظة في public/storage مباشرة. */
class PublicImage
{
    public static function store(UploadedFile $file, string $folder): string
    {
        // الامتداد من محتوى الملف وليس من اسمه، حتى لا يُرفع ملف تنفيذي باسم صورة
        $name = time().'_'.Str::random(16).'.'.$file->extension();
        $file->move(public_path("storage/$folder"), $name);

        return "$folder/$name";
    }

    public static function delete(?string $path): void
    {
        if ($path && preg_match('#^(products|ads)/[^/\\\\]+$#', $path)) {
            File::delete(public_path("storage/$path"));
        }
    }
}

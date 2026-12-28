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

        self::shrink(public_path("storage/$folder/$name"));

        return "$folder/$name";
    }

    /** تصغير الصور العريضة حتى تفتح الصفحات بسرعة. يُتخطى إن لم تتوفر إضافة GD. */
    private static function shrink(string $path, int $max = 1280): void
    {
        $info = function_exists('imagescale') ? @getimagesize($path) : false;
        if (! $info || $info[0] <= $max || $info[0] * $info[1] > 16_000_000) {
            return;
        }
        $jpeg = $info[2] === IMAGETYPE_JPEG;
        // إعادة الحفظ تمسح اتجاه صورة الجوال، فلا نلمسها إن تعذرت قراءته
        if ($jpeg && ! function_exists('exif_read_data')) {
            return;
        }
        $angle = $jpeg ? [3 => 180, 6 => -90, 8 => 90][@exif_read_data($path)['Orientation'] ?? 1] ?? 0 : 0;
        $image = @imagecreatefromstring(file_get_contents($path));
        if (! $image) {
            return;
        }
        if ($angle) {
            $image = imagerotate($image, $angle, 0);
        }
        $image = imagescale($image, min($max, imagesx($image)));
        imagesavealpha($image, true);
        match ($info[2]) {
            IMAGETYPE_JPEG => imagejpeg($image, $path, 82),
            IMAGETYPE_PNG => imagepng($image, $path, 8),
            IMAGETYPE_WEBP => imagewebp($image, $path, 82),
            default => null,
        };
    }

    public static function delete(?string $path): void
    {
        if ($path && preg_match('#^(products|ads)/[^/\\\\]+$#', $path)) {
            File::delete(public_path("storage/$path"));
        }
    }
}

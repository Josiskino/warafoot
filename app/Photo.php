<?php

namespace App;

/**
 * Lighter copies of uploaded pictures.
 *
 * Uploads can weigh several megabytes. Pages ask for a width instead, the copy
 * is built once on first request, then served as a plain static file.
 */
class Photo
{
    const WIDTHS = [160, 480, 900, 1800];

    const FOLDER = '_vignettes';

    public static function url($path, $width)
    {
        if (! $path) {
            return asset('assets/logos/JWSC LOGO 2-1.png');
        }

        if (is_file(self::cachePath($path, $width))) {
            return asset('storage/app/public/'.self::FOLDER.'/'.$width.'/'.$path.'.webp');
        }

        return route('photo', ['width' => $width, 'path' => $path]);
    }

    public static function srcset($path, array $widths)
    {
        return implode(', ', array_map(function ($width) use ($path) {
            return self::url($path, $width).' '.$width.'w';
        }, $widths));
    }

    public static function cachePath($path, $width)
    {
        return storage_path('app/public/'.self::FOLDER.'/'.$width.'/'.$path.'.webp');
    }

    /** Builds the light copy. Returns false when the picture cannot be read. */
    public static function build($path, $width)
    {
        $source = storage_path('app/public/'.$path);
        $size = @getimagesize($source);

        // Beyond 40 megapixels the picture would not fit in memory.
        if (! $size || $size[0] * $size[1] > 40000000 || ! function_exists('imagewebp')) {
            return false;
        }

        @ini_set('memory_limit', '512M');
        $image = @imagecreatefromstring(file_get_contents($source));

        if (! $image) {
            return false;
        }

        $image = self::upright($image, $source, $size[2]);

        $newWidth = min($width, imagesx($image));
        $newHeight = max(1, (int) round(imagesy($image) * $newWidth / imagesx($image)));
        $copy = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($copy, false);
        imagesavealpha($copy, true);
        imagecopyresampled($copy, $image, 0, 0, 0, 0, $newWidth, $newHeight, imagesx($image), imagesy($image));

        $target = self::cachePath($path, $width);
        @mkdir(dirname($target), 0755, true);

        // Written aside then renamed, so nobody is served half a picture.
        $draft = $target.'.'.uniqid();

        return @imagewebp($copy, $draft, 80) && @rename($draft, $target);
    }

    private static function upright($image, $source, $type)
    {
        if ($type !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($source);
        $turns = [3 => 180, 6 => -90, 8 => 90];
        $orientation = $exif['Orientation'] ?? 1;

        return isset($turns[$orientation]) ? imagerotate($image, $turns[$orientation], 0) : $image;
    }

    /** Picture shown when a link is shared: 1200 x 630 JPEG, light enough for WhatsApp. */
    public static function sharePath($path)
    {
        return storage_path('app/public/'.self::FOLDER.'/partage/'.$path.'.jpg');
    }

    public static function buildShare($path)
    {
        $source = storage_path('app/public/'.$path);
        $size = @getimagesize($source);

        if (! $size || $size[0] * $size[1] > 40000000) {
            return false;
        }

        @ini_set('memory_limit', '512M');
        $image = @imagecreatefromstring(file_get_contents($source));

        if (! $image) {
            return false;
        }

        $image = self::upright($image, $source, $size[2]);
        $width = imagesx($image);
        $height = imagesy($image);
        $canvas = imagecreatetruecolor(1200, 630);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 16, 32, 75));

        // Landscape pictures fill the frame, the others stay whole on the club navy.
        $scale = $width / $height >= 1.3 ? max(1200 / $width, 630 / $height) : min(1200 / $width, 630 / $height);
        $newWidth = (int) round($width * $scale);
        $newHeight = (int) round($height * $scale);
        imagecopyresampled($canvas, $image, intdiv(1200 - $newWidth, 2), intdiv(630 - $newHeight, 3), 0, 0, $newWidth, $newHeight, $width, $height);

        $target = self::sharePath($path);
        @mkdir(dirname($target), 0755, true);
        $draft = $target.'.'.uniqid();

        return @imagejpeg($canvas, $draft, 82) && @rename($draft, $target);
    }
}

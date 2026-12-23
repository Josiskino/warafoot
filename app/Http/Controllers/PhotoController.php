<?php

namespace App\Http\Controllers;

use App\Photo;

class PhotoController extends Controller
{
    public function show($width, $path)
    {
        abort_unless(in_array((int) $width, Photo::WIDTHS, true), 404);
        abort_if(strpos($path, Photo::FOLDER) === 0, 404);

        $root = realpath(storage_path('app/public'));
        $source = realpath($root.'/'.$path);

        abort_unless($source && strpos($source, $root.DIRECTORY_SEPARATOR) === 0 && is_file($source), 404);

        $path = substr($source, strlen($root) + 1);

        if (is_file(Photo::cachePath($path, $width)) || Photo::build($path, (int) $width)) {
            return response()->file(Photo::cachePath($path, $width), [
                'Content-Type' => 'image/webp',
                'Cache-Control' => 'public, max-age=31536000',
            ]);
        }

        return redirect(asset('storage/app/public/'.$path));
    }
}

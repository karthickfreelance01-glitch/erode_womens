<?php

namespace App\Support;

class Img
{
    /**
     * Public URL for an image under public/images, falling back to a
     * placeholder when the file has not been added yet.
     */
    public static function url(?string $path): string
    {
        $path = ltrim((string) $path, '/');
        if ($path === '') {
            return asset('images/placeholder.svg');
        }
        if (preg_match('#^https?://#', $path)) {
            return $path;
        }
        $rel = str_starts_with($path, 'images/') || str_starts_with($path, 'uploads/') ? $path : 'images/' . $path;

        return file_exists(public_path($rel)) ? asset($rel) : asset('images/placeholder.svg');
    }
}

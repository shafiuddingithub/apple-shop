<?php

namespace App\Helper;

class ImageFallback
{
    public static function resolve(?string $image, string $fallbackPath): ?string
    {
        if (parse_url($image ?? '', PHP_URL_HOST) !== 'photo.teamrabbil.com') {
            return $image;
        }

        return asset($fallbackPath);
    }
}

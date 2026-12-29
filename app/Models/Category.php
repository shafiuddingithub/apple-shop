<?php

namespace App\Models;

use App\Helper\ImageFallback;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function toArray(): array
    {
        $attributes = parent::toArray();
        $imageNumber = ((max(1, (int) $this->getKey()) - 1) % 6) + 1;
        $attributes['categoryImg'] = ImageFallback::resolve(
            $attributes['categoryImg'] ?? null,
            "assets/images/cat_img{$imageNumber}.png"
        );

        return $attributes;
    }
}

<?php

namespace App\Models;

use App\Helper\ImageFallback;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductSlider extends Model
{
    public function getImageAttribute(?string $value): ?string
    {
        return ImageFallback::resolve($value, 'assets/images/product-banner.svg');
    }
}

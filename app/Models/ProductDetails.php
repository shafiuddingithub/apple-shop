<?php

namespace App\Models;

use App\Helper\ImageFallback;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductDetails extends Model
{
    public function getImg1Attribute(?string $value): ?string
    {
        return ImageFallback::resolve($value, 'assets/images/product-laptop.svg');
    }

    public function getImg2Attribute(?string $value): ?string
    {
        return ImageFallback::resolve($value, 'assets/images/product-laptop.svg');
    }

    public function getImg3Attribute(?string $value): ?string
    {
        return ImageFallback::resolve($value, 'assets/images/product-laptop.svg');
    }

    public function getImg4Attribute(?string $value): ?string
    {
        return ImageFallback::resolve($value, 'assets/images/product-laptop.svg');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

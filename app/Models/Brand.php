<?php

namespace App\Models;

use App\Helper\ImageFallback;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    public function toArray(): array
    {
        $attributes = parent::toArray();
        $attributes['brandImg'] = ImageFallback::resolve(
            $attributes['brandImg'] ?? null,
            'assets/images/brand-logo.svg'
        );

        return $attributes;
    }
}

<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDetails;
use App\Models\ProductSlider;
use Tests\TestCase;

class ImageFallbackTest extends TestCase
{
    public function test_unavailable_remote_images_use_local_assets(): void
    {
        $product = (new Product())->forceFill(['id' => 16, 'image' => 'https://photo.teamrabbil.com/product.jpg']);
        $slider = (new ProductSlider())->forceFill(['id' => 2, 'image' => 'http://photo.teamrabbil.com/slider.png']);
        $category = (new Category())->forceFill(['id' => 7, 'categoryImg' => 'https://photo.teamrabbil.com/category.png']);
        $brand = (new Brand())->forceFill(['id' => 8, 'brandImg' => 'https://photo.teamrabbil.com/brand.png']);
        $details = (new ProductDetails())->forceFill([
            'img1' => 'https://photo.teamrabbil.com/detail1.jpg',
            'img2' => 'https://photo.teamrabbil.com/detail2.jpg',
            'img3' => 'https://photo.teamrabbil.com/detail3.jpg',
            'img4' => 'https://photo.teamrabbil.com/detail4.jpg',
        ]);

        $this->assertSame(asset('assets/images/product-laptop.svg'), $product->image);
        $this->assertSame(asset('assets/images/product-banner.svg'), $slider->image);
        $this->assertSame(asset('assets/images/cat_img1.png'), $category->toArray()['categoryImg']);
        $this->assertSame(asset('assets/images/brand-logo.svg'), $brand->toArray()['brandImg']);
        $this->assertSame(asset('assets/images/product-laptop.svg'), $details->img1);
        $this->assertSame(asset('assets/images/product-laptop.svg'), $details->img2);
        $this->assertSame(asset('assets/images/product-laptop.svg'), $details->img3);
        $this->assertSame(asset('assets/images/product-laptop.svg'), $details->img4);
    }

    public function test_other_image_hosts_are_not_rewritten(): void
    {
        $url = 'https://images.example.com/product.jpg';
        $product = (new Product())->forceFill(['id' => 1, 'image' => $url]);

        $this->assertSame($url, $product->image);
    }
}

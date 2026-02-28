<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function index()
    {
        // Dữ liệu mẫu để giao diện không bị trống khi deploy
        $products = [
            ['name' => 'iPhone 15 Pro Max', 'price' => 29990000, 'old_price' => 34990000, 'image' => 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/i/p/iphone-15-pro-max_3.png'],
            ['name' => 'Samsung Galaxy S24 Ultra', 'price' => 26500000, 'old_price' => 33990000, 'image' => 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/s/s/ss-s24-ultra-xam-2.png'],
            ['name' => 'Xiaomi 14 Ultra', 'price' => 19990000, 'old_price' => 22990000, 'image' => 'https://cdn2.cellphones.com.vn/insecure/rs:fill:358:358/q:90/plain/https://cellphones.com.vn/media/catalog/product/x/i/xiaomi-14-trang_1.png'],
        ];

        return view('home', compact('products'));
    }
}

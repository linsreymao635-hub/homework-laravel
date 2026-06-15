<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = Category::first();

        Product::create([
            'category_id' => 2,
            'name' => 'iPhone 15 Pro',
            'image' => 'iphone15.jpg',
            'price' => 1299.99,
            'stock' => 20,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => 3,
            'name' => 'Samsung Galaxy S25',
            'image' => 'samsung-s25.jpg',
            'price' => 1199.99,
            'stock' => 15,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => 2,
            'name' => 'MacBook Pro M4',
            'image' => 'macbook-m4.jpg',
            'price' => 2499.99,
            'stock' => 10,
            'is_active' => true,
        ]);
    }
}
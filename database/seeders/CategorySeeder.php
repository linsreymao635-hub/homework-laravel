<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'nh na ke hv',
            'description' => 'yes I know',
        ]);

        Category::create([
            'name' => 'hello',
            'description' => 'yes I know hehe',
        ]);

        Category::create([
            'name' => 'nh na ke hev',
            'description' => 'yes I know yon',
        ]);
    }
}
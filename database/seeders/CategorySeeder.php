<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Joran Tegek',
                'slug' => 'joran-tegek',
                'description' => 'Koleksi joran tegek berkualitas tinggi',
                'icon' => '🎣'
            ],
            [
                'name' => 'Reel',
                'slug' => 'reel',
                'description' => 'Reel dari merk terpercaya',
                'icon' => '⚙️'
            ],
            [
                'name' => 'Umpan & Aksesoris',
                'slug' => 'umpan-aksesoris',
                'description' => 'Umpan, senar, dan perlengkapan lain',
                'icon' => '🪱'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
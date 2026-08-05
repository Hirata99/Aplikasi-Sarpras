<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fasilitas',  'is_sensitive' => false],
            ['name' => 'Kebersihan', 'is_sensitive' => false],
            ['name' => 'Bullying',   'is_sensitive' => true],
            ['name' => 'Lainnya',    'is_sensitive' => false],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category['name']], $category);
        }
    }
}
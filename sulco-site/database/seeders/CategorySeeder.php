<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'MPB', 'code' => 'BR', 'color' => '#ff6a00', 'sort_order' => 1],
            ['name' => 'Jazz', 'code' => 'JZ', 'color' => '#3291b4', 'sort_order' => 2],
            ['name' => 'Rock', 'code' => 'RK', 'color' => '#9d5acb', 'sort_order' => 3],
            ['name' => 'Hip-hop', 'code' => 'HH', 'color' => '#d8483a', 'sort_order' => 4],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category['name']], $category);
        }
    }
}

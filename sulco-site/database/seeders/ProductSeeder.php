<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $products = [
            [
                'category_id' => $categories['MPB'],
                'title' => 'Clube da Esquina',
                'artist' => 'Milton Nascimento & Lô Borges',
                'genre' => 'MPB',
                'price' => 189.90,
                'year' => 1972,
                'colors' => ['#f8ce74', '#ff6a00', '#9f2c00'],
                'badge' => 'Essencial',
                'stock' => 12,
            ],
            [
                'category_id' => $categories['Jazz'],
                'title' => 'Kind of Blue',
                'artist' => 'Miles Davis',
                'genre' => 'Jazz',
                'price' => 159.90,
                'year' => 1959,
                'colors' => ['#98def6', '#197aa8', '#063852'],
                'badge' => 'Importado',
                'stock' => 8,
            ],
            [
                'category_id' => $categories['MPB'],
                'title' => 'Transa',
                'artist' => 'Caetano Veloso',
                'genre' => 'MPB',
                'price' => 139.90,
                'year' => 1972,
                'colors' => ['#ffe178', '#d89800', '#5c3f00'],
                'badge' => null,
                'stock' => 16,
            ],
            [
                'category_id' => $categories['Rock'],
                'title' => 'The Dark Side of the Moon',
                'artist' => 'Pink Floyd',
                'genre' => 'Rock',
                'price' => 219.90,
                'year' => 1973,
                'colors' => ['#cf9bff', '#7a32b7', '#2b0c42'],
                'badge' => 'Últimas unidades',
                'stock' => 3,
            ],
            [
                'category_id' => $categories['Hip-hop'],
                'title' => 'Sobrevivendo no Inferno',
                'artist' => "Racionais MC's",
                'genre' => 'Hip-hop',
                'price' => 179.90,
                'year' => 1997,
                'colors' => ['#ff8a7e', '#c23429', '#52120e'],
                'badge' => null,
                'stock' => 9,
            ],
            [
                'category_id' => $categories['Rock'],
                'title' => 'Nevermind',
                'artist' => 'Nirvana',
                'genre' => 'Grunge',
                'price' => 169.90,
                'year' => 1991,
                'colors' => ['#7ddfd3', '#147c73', '#073d38'],
                'badge' => null,
                'stock' => 11,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['title' => $product['title']], $product);
        }
    }
}

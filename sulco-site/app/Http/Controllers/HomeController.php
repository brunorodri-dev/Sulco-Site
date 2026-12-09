<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categoryName = $request->query('categoria');

        $categories = Category::query()
            ->withCount('products')
            ->with(['products' => fn ($query) => $query->orderBy('id')])
            ->orderBy('sort_order')
            ->get();

        $products = Product::query()
            ->with('category')
            ->byCategoryName($categoryName)
            ->orderBy('id')
            ->get();

        $slides = collect([
            ['title' => 'CLUBE DA<br>ESQUINA', 'label' => 'EDIÇÃO DA SEMANA', 'product' => 'Clube da Esquina'],
            ['title' => 'KIND OF<br>BLUE', 'label' => 'CLÁSSICO ESSENCIAL', 'product' => 'Kind of Blue'],
            ['title' => 'DARK SIDE<br>OF THE MOON', 'label' => 'PRENSAGEM ESPECIAL', 'product' => 'The Dark Side of the Moon'],
            ['title' => 'SOBREVIVENDO<br>NO INFERNO', 'label' => 'BRASIL EM VINIL', 'product' => 'Sobrevivendo no Inferno'],
        ])->map(function ($slide) {
            $product = Product::where('title', $slide['product'])->first();

            if (! $product) {
                return null;
            }

            return [
                'title' => $slide['title'],
                'label' => $slide['label'],
                'product' => $product,
            ];
        })->filter()->values();

        $manifestoProduct = Product::where('title', 'Sobrevivendo no Inferno')->first()
            ?? Product::first();

        return view('home', [
            'categories' => $categories,
            'products' => $products,
            'slides' => $slides,
            'manifestoProduct' => $manifestoProduct,
            'activeCategory' => $categoryName ?: 'Todos',
        ]);
    }

    public function catalog(Request $request)
    {
        $categoryName = $request->query('categoria') ?: 'Todos';

        $categories = Category::query()
            ->withCount('products')
            ->orderBy('sort_order')
            ->get();

        $products = Product::query()
            ->with('category')
            ->byCategoryName($categoryName)
            ->orderBy('title')
            ->get();

        return view('catalog', [
            'categories' => $categories,
            'products' => $products,
            'activeCategory' => $categoryName,
        ]);
    }
}

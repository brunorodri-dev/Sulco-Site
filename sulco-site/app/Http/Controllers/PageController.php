<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PageController extends Controller
{
    public function about()
    {
        return view('about', [
            'product' => Product::where('title', 'Transa')->first() ?? Product::first(),
        ]);
    }
}

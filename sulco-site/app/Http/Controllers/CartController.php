<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart)
    {
        return view('cart', [
            'summary' => $cart->summary(),
        ]);
    }

    public function add(Request $request, Product $product, Cart $cart)
    {
        if (! $cart->add($product->id)) {
            return back()->with('error', 'Este disco está esgotado.');
        }

        return back()->with('status', $product->title.' foi adicionado ao carrinho.');
    }

    public function update(Request $request, Product $product, Cart $cart)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
        ]);

        $cart->update($product->id, $data['quantity']);

        return back();
    }

    public function remove(Product $product, Cart $cart)
    {
        $cart->remove($product->id);

        return back()->with('status', 'Disco removido do carrinho.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Services\Cart;
use App\Services\Checkout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(Cart $cart, Checkout $checkout)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        return view('checkout', [
            'step' => 1,
            'summary' => $cart->summary(),
            'address' => $checkout->address(),
            'payment' => $checkout->payment(),
        ]);
    }

    public function storeAddress(Request $request, Cart $cart, Checkout $checkout): RedirectResponse
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'zip' => ['required', 'string', 'max:12'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'region' => ['required', 'string', 'size:2'],
        ]);

        $data['region'] = mb_strtoupper($data['region']);

        $checkout->storeAddress($data);

        return redirect()->route('checkout.payment');
    }

    public function payment(Cart $cart, Checkout $checkout)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        if (! $checkout->hasAddress()) {
            return redirect()->route('checkout.index')->with('error', 'Informe o endereço de entrega.');
        }

        return view('checkout', [
            'step' => 2,
            'summary' => $cart->summary(),
            'address' => $checkout->address(),
            'payment' => $checkout->payment(),
        ]);
    }

    public function storePayment(Request $request, Cart $cart, Checkout $checkout): RedirectResponse
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        if (! $checkout->hasAddress()) {
            return redirect()->route('checkout.index')->with('error', 'Informe o endereço de entrega.');
        }

        $data = $request->validate([
            'payment' => ['required', 'in:credit,pix,boleto'],
        ]);

        $checkout->storePayment($data['payment']);

        return redirect()->route('checkout.review');
    }

    public function review(Cart $cart, Checkout $checkout)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        if (! $checkout->hasAddress()) {
            return redirect()->route('checkout.index')->with('error', 'Informe o endereço de entrega.');
        }

        if (! $checkout->hasPayment()) {
            return redirect()->route('checkout.payment')->with('error', 'Escolha a forma de pagamento.');
        }

        return view('checkout', [
            'step' => 3,
            'summary' => $cart->summary(),
            'address' => $checkout->address(),
            'payment' => $checkout->payment(),
        ]);
    }

    public function confirm(Request $request, Cart $cart, Checkout $checkout): RedirectResponse
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio.');
        }

        if (! $checkout->hasAddress() || ! $checkout->hasPayment()) {
            return redirect()->route('checkout.index')->with('error', 'Complete as etapas do checkout.');
        }

        $order = $checkout->createOrder($cart, $request->user());

        return redirect()->route('orders.success', $order);
    }
}

<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class Cart
{
    private const SESSION_KEY = 'cart';

    public const FREE_SHIPPING_THRESHOLD = 299.0;

    public const SHIPPING_COST = 19.9;

    public function raw(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    private function put(array $cart): void
    {
        Session::put(self::SESSION_KEY, $cart);
    }

    public function lines(): Collection
    {
        $raw = $this->raw();

        if ($raw === []) {
            return collect();
        }

        $products = Product::whereIn('id', array_keys($raw))->get()->keyBy('id');

        return collect($raw)
            ->map(function ($quantity, $id) use ($products) {
                $product = $products->get((int) $id);

                if (! $product) {
                    return null;
                }

                $quantity = max(0, min((int) $quantity, (int) $product->stock));

                if ($quantity === 0) {
                    return null;
                }

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'total' => (float) $product->price * $quantity,
                ];
            })
            ->filter()
            ->values();
    }

    public function count(): int
    {
        return (int) $this->lines()->sum('quantity');
    }

    public function subtotal(): float
    {
        return (float) $this->lines()->sum('total');
    }

    public function shipping(): float
    {
        $subtotal = $this->subtotal();

        if ($subtotal <= 0) {
            return 0.0;
        }

        return $subtotal >= self::FREE_SHIPPING_THRESHOLD ? 0.0 : self::SHIPPING_COST;
    }

    public function total(): float
    {
        return $this->subtotal() + $this->shipping();
    }

    public function isEmpty(): bool
    {
        return $this->lines()->isEmpty();
    }

    public function add(int $productId, int $quantity = 1): bool
    {
        $product = Product::find($productId);

        if (! $product || $product->stock <= 0) {
            return false;
        }

        $cart = $this->raw();
        $current = (int) ($cart[$productId] ?? 0);
        $cart[$productId] = min($current + max(1, $quantity), (int) $product->stock);
        $this->put($cart);

        return true;
    }

    public function update(int $productId, int $quantity): void
    {
        $product = Product::find($productId);
        $cart = $this->raw();

        if (! $product) {
            unset($cart[$productId]);
            $this->put($cart);

            return;
        }

        $quantity = max(0, min($quantity, (int) $product->stock));

        if ($quantity === 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }

        $this->put($cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        $this->put($cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function summary(): array
    {
        $lines = $this->lines();

        return [
            'lines' => $lines,
            'count' => (int) $lines->sum('quantity'),
            'subtotal' => $this->subtotal(),
            'shipping' => $this->shipping(),
            'total' => $this->total(),
        ];
    }
}

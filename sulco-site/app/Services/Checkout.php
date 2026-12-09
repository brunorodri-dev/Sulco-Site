<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class Checkout
{
    private const SESSION_KEY = 'checkout';

    public function address(): array
    {
        return Session::get(self::SESSION_KEY.'.address', []);
    }

    public function payment(): ?string
    {
        return Session::get(self::SESSION_KEY.'.payment');
    }

    public function hasAddress(): bool
    {
        return $this->address() !== [];
    }

    public function hasPayment(): bool
    {
        return in_array($this->payment(), ['credit', 'pix', 'boleto'], true);
    }

    public function storeAddress(array $data): void
    {
        Session::put(self::SESSION_KEY.'.address', $data);
    }

    public function storePayment(string $payment): void
    {
        Session::put(self::SESSION_KEY.'.payment', $payment);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function createOrder(Cart $cart, ?User $user): Order
    {
        $address = $this->address();
        $payment = $this->payment() ?? 'credit';
        $summary = $cart->summary();

        $order = DB::transaction(function () use ($address, $payment, $summary, $user) {
            $order = Order::create([
                'user_id' => $user?->id,
                'code' => $this->uniqueCode(),
                'customer_name' => $address['name'],
                'email' => $user?->email,
                'zip' => $address['zip'],
                'address' => $address['address'],
                'city' => $address['city'],
                'region' => $address['region'],
                'payment_method' => $payment,
                'subtotal' => $summary['subtotal'],
                'shipping' => $summary['shipping'],
                'total' => $summary['total'],
                'status' => 'preparing',
            ]);

            foreach ($summary['lines'] as $line) {
                $product = $line['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'title' => $product->title,
                    'artist' => $product->artist,
                    'price' => $product->price,
                    'quantity' => $line['quantity'],
                ]);

                $product->update([
                    'stock' => max(0, (int) $product->stock - (int) $line['quantity']),
                ]);
            }

            return $order;
        });

        $cart->clear();
        $this->clear();

        return $order;
    }

    private function uniqueCode(): string
    {
        do {
            $code = 'SLC-'.now()->year.'-'.str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}

<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::query()->exists()) {
            return;
        }

        $products = Product::pluck('id', 'title');

        $customers = [
            ['name' => 'Luiza Martins', 'email' => 'luiza@email.com'],
            ['name' => 'Caio Almeida', 'email' => 'caio@email.com'],
            ['name' => 'Renata Freire', 'email' => 'renata@email.com'],
        ];

        $users = collect($customers)->mapWithKeys(function ($customer) {
            $user = User::updateOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'password' => Hash::make('password'),
                    'is_admin' => false,
                    'email_verified_at' => now(),
                ]
            );

            return [$customer['email'] => $user];
        });

        $orders = [
            [
                'user' => 'luiza@email.com',
                'date' => '2026-12-04 10:30:00',
                'status' => 'shipped',
                'payment' => 'credit',
                'items' => [
                    ['title' => 'Clube da Esquina', 'quantity' => 1],
                    ['title' => 'Kind of Blue', 'quantity' => 1],
                ],
            ],
            [
                'user' => 'caio@email.com',
                'date' => '2026-12-03 15:10:00',
                'status' => 'delivered',
                'payment' => 'pix',
                'items' => [
                    ['title' => 'Kind of Blue', 'quantity' => 1],
                ],
            ],
            [
                'user' => 'renata@email.com',
                'date' => '2026-12-02 09:45:00',
                'status' => 'delivered',
                'payment' => 'boleto',
                'items' => [
                    ['title' => 'Transa', 'quantity' => 2],
                ],
            ],
        ];

        foreach ($orders as $data) {
            $user = $users[$data['user']];
            $subtotal = 0.0;

            foreach ($data['items'] as $item) {
                $product = Product::find($products[$item['title']]);
                $subtotal += (float) $product->price * $item['quantity'];
            }

            $shipping = $subtotal >= 299 ? 0.0 : 19.9;

            $order = Order::create([
                'user_id' => $user->id,
                'code' => 'SLC-2026-'.str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT),
                'customer_name' => $user->name,
                'email' => $user->email,
                'zip' => '01310-100',
                'address' => 'Av. Paulista, 1000',
                'city' => 'São Paulo',
                'region' => 'SP',
                'payment_method' => $data['payment'],
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => $subtotal + $shipping,
                'status' => $data['status'],
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::find($products[$item['title']]);

                $order->items()->create([
                    'product_id' => $product->id,
                    'title' => $product->title,
                    'artist' => $product->artist,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                ]);
            }

            $order->created_at = $data['date'];
            $order->updated_at = $data['date'];
            $order->save();
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', [
            'orders' => $orders,
        ]);
    }

    public function success(Order $order)
    {
        return view('success', [
            'order' => $order->load('items'),
        ]);
    }

    public function show(Order $order)
    {
        return view('tracking', [
            'order' => $order->load('items'),
        ]);
    }
}

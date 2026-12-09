<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $monthOrders = Order::query()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month);

        $revenue = (float) (clone $monthOrders)->sum('total');
        $ordersCount = (clone $monthOrders)->count();
        $productsCount = Product::count();
        $customersCount = User::where('is_admin', false)->count();
        $recentOrders = Order::withCount('items')->latest()->take(6)->get();

        return view('admin.dashboard', [
            'revenue' => $revenue,
            'ordersCount' => $ordersCount,
            'productsCount' => $productsCount,
            'customersCount' => $customersCount,
            'recentOrders' => $recentOrders,
        ]);
    }
}

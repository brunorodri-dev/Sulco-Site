<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::query()
            ->where('is_admin', false)
            ->withCount('orders')
            ->withSum('orders', 'total')
            ->orderBy('name')
            ->get();

        return view('admin.customers.index', [
            'customers' => $customers,
        ]);
    }
}

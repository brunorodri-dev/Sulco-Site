<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/discos', [HomeController::class, 'catalog'])->name('catalog');
Route::get('/sobre', [PageController::class, 'about'])->name('about');

Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrinho/adicionar/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/carrinho/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrinho/{product}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/endereco', [CheckoutController::class, 'storeAddress'])->name('checkout.address');
Route::get('/checkout/pagamento', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::post('/checkout/pagamento', [CheckoutController::class, 'storePayment'])->name('checkout.payment.store');
Route::get('/checkout/revisao', [CheckoutController::class, 'review'])->name('checkout.review');
Route::post('/checkout/confirmar', [CheckoutController::class, 'confirm'])->name('checkout.confirm');

Route::get('/pedido/{order:code}/confirmado', [OrderController::class, 'success'])->name('orders.success');
Route::get('/pedido/{order:code}', [OrderController::class, 'show'])->name('orders.show');

Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::middleware('auth')->group(function () {
    Route::get('/meus-pedidos', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('produtos', AdminProductController::class)
        ->names('products')
        ->parameters(['produtos' => 'product']);

    Route::resource('categorias', AdminCategoryController::class)
        ->names('categories')
        ->parameters(['categorias' => 'category']);

    Route::get('pedidos', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('pedidos/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('clientes', [AdminCustomerController::class, 'index'])->name('customers.index');
});

require __DIR__.'/auth.php';

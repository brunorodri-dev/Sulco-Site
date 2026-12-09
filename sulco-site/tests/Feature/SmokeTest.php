<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk();
        $this->get('/discos')->assertOk();
        $this->get('/discos?categoria=Jazz')->assertOk();
        $this->get('/sobre')->assertOk();
        $this->get('/carrinho')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/forgot-password')->assertOk();
    }

    public function test_customer_pages_render(): void
    {
        $customer = User::where('is_admin', false)->firstOrFail();

        $this->actingAs($customer)->get('/profile')->assertOk();
        $this->actingAs($customer)->get('/meus-pedidos')->assertOk();

        $order = Order::firstOrFail();
        $this->get(route('orders.show', $order))->assertOk();
        $this->get(route('orders.success', $order))->assertOk();
    }

    public function test_checkout_flow_creates_an_order(): void
    {
        $customer = User::where('is_admin', false)->firstOrFail();
        $product = Product::firstOrFail();
        $stock = $product->stock;

        $this->actingAs($customer)->post(route('cart.add', $product))->assertRedirect();
        $this->actingAs($customer)->get('/carrinho')->assertOk();
        $this->actingAs($customer)->get('/checkout')->assertOk();

        $this->actingAs($customer)->post('/checkout/endereco', [
            'name' => 'Cliente Teste',
            'zip' => '01000-000',
            'address' => 'Rua das Agulhas, 33',
            'city' => 'São Paulo',
            'region' => 'sp',
        ])->assertRedirect(route('checkout.payment'));

        $this->actingAs($customer)->get('/checkout/pagamento')->assertOk();
        $this->actingAs($customer)->post('/checkout/pagamento', [
            'payment' => 'pix',
        ])->assertRedirect(route('checkout.review'));

        $this->actingAs($customer)->get('/checkout/revisao')->assertOk();
        $response = $this->actingAs($customer)->post('/checkout/confirmar');

        $order = Order::latest('id')->firstOrFail();
        $response->assertRedirect(route('orders.success', $order));
        $this->actingAs($customer)->get(route('orders.success', $order))->assertOk();
        $this->assertSame('pix', $order->payment_method);
        $this->assertSame($stock - 1, $product->fresh()->stock);
    }

    public function test_admin_pages_render(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $product = Product::firstOrFail();
        $category = Category::firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/produtos')->assertOk();
        $this->actingAs($admin)->get('/admin/produtos/create')->assertOk();
        $this->actingAs($admin)->get(route('admin.products.edit', $product))->assertOk();
        $this->actingAs($admin)->get('/admin/categorias')->assertOk();
        $this->actingAs($admin)->get('/admin/categorias/create')->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.edit', $category))->assertOk();
        $this->actingAs($admin)->get('/admin/pedidos')->assertOk();
        $this->actingAs($admin)->get('/admin/clientes')->assertOk();
    }

    public function test_admin_can_create_update_and_delete_a_product(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $category = Category::firstOrFail();

        $payload = [
            'title' => 'Disco de Teste',
            'artist' => 'Artista Teste',
            'category_id' => $category->id,
            'genre' => 'Teste',
            'price' => '99.90',
            'year' => 2020,
            'stock' => 5,
            'badge' => 'Novo',
            'colors' => ['#111111', '#222222', '#333333'],
        ];

        $this->actingAs($admin)->post('/admin/produtos', $payload)->assertRedirect(route('admin.products.index'));

        $product = Product::where('title', 'Disco de Teste')->firstOrFail();

        $payload['title'] = 'Disco de Teste Editado';
        $this->actingAs($admin)->put(route('admin.products.update', $product), $payload)
            ->assertRedirect(route('admin.products.index'));

        $this->assertSame('Disco de Teste Editado', $product->fresh()->title);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertNull(Product::find($product->id));
    }

    public function test_admin_can_update_order_status(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $order = Order::firstOrFail();

        $this->actingAs($admin)->patch(route('admin.orders.status', $order), [
            'status' => 'shipped',
        ])->assertRedirect();

        $this->assertSame('shipped', $order->fresh()->status);
    }
}

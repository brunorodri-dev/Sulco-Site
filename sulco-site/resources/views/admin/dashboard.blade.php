@extends('layouts.admin')

@section('title', 'Visão geral — Painel SULCO.')
@section('heading', 'Visão geral')

@section('content')
<div class="admin-page-head">
    <div>
        <h1>Visão geral</h1>
        <p>O movimento do mês em uma agulhada só.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.products.create') }}"><x-icon name="plus" :size="18" /> Novo disco</a>
</div>

<div class="stat-grid">
    <div class="stat-card highlight">
        <span>Receita do mês</span>
        <strong>{{ money($revenue) }}</strong>
        <small>{{ $ordersCount }} {{ $ordersCount === 1 ? 'pedido' : 'pedidos' }} confirmados</small>
    </div>
    <div class="stat-card">
        <span>Discos no acervo</span>
        <strong>{{ $productsCount }}</strong>
        <small>Títulos disponíveis</small>
    </div>
    <div class="stat-card">
        <span>Clientes</span>
        <strong>{{ $customersCount }}</strong>
        <small>Contas cadastradas</small>
    </div>
</div>

<div class="admin-panel">
    <div class="panel-head">
        <h2>Pedidos recentes</h2>
        <a href="{{ route('admin.orders.index') }}">Ver todos <x-icon name="arrow" :size="16" /></a>
    </div>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Cliente</th>
                    <th>Itens</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->items_count }}</td>
                        <td>{{ money($order->total) }}</td>
                        <td><x-status-pill :status="$order->status" /></td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-cell">Nenhum pedido por enquanto.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

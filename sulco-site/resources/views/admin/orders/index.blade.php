@extends('layouts.admin')

@section('title', 'Pedidos — Painel SULCO.')
@section('heading', 'Pedidos')

@section('content')
<div class="admin-page-head">
    <div>
        <h1>Pedidos</h1>
        <p>{{ $orders->total() }} pedidos registrados.</p>
    </div>
</div>

<div class="admin-panel">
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
                @forelse ($orders as $order)
                    <tr>
                        <td><strong>{{ $order->code }}</strong></td>
                        <td>
                            <div class="table-product">
                                <div>
                                    <strong>{{ $order->customer_name }}</strong>
                                    <small>{{ $order->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $order->items_count }}</td>
                        <td>{{ money($order->total) }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="status-form">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" aria-label="Status do pedido {{ $order->code }}">
                                    @foreach ($statuses as $key => $label)
                                        <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-cell">Nenhum pedido registrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">{{ $orders->links('pagination::simple-default') }}</div>
</div>
@endsection

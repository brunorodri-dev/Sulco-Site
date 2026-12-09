@extends('layouts.app')

@section('title', 'SULCO. — Meus pedidos')

@section('content')
<main class="inner-page">
    <x-page-title kicker="Seu histórico" title="MEUS <em>PEDIDOS.</em>" :count="$orders->total().' pedidos'" />

    @if ($orders->isEmpty())
        <section class="empty-state">
            <div><x-icon name="box" :size="54" /></div>
            <h2>Nenhum pedido por aqui ainda.</h2>
            <p>Quando sua coleção começar a girar, você poderá acompanhar tudo nesta página.</p>
            <a class="btn btn-primary" href="{{ route('home') }}">Explorar discos <x-icon name="arrow" /></a>
        </section>
    @else
        <div class="admin-panel">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Data</th>
                            <th>Itens</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->code }}</td>
                                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td><x-status-pill :status="$order->status" /></td>
                                <td>{{ money($order->total) }}</td>
                                <td><a class="table-action" href="{{ route('orders.show', $order) }}">Acompanhar</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $orders->links('pagination::simple-default') }}</div>
        </div>
    @endif
</main>
@endsection

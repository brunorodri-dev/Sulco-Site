@extends('layouts.admin')

@section('title', 'Clientes — Painel SULCO.')
@section('heading', 'Clientes')

@section('content')
<div class="admin-page-head">
    <div>
        <h1>Clientes</h1>
        <p>{{ $customers->count() }} contas cadastradas.</p>
    </div>
</div>

<div class="admin-panel">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>E-mail</th>
                    <th>Pedidos</th>
                    <th>Total gasto</th>
                    <th>Desde</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>
                            <div class="table-product">
                                <div class="avatar small">{{ initials($customer->name) }}</div>
                                <div><strong>{{ $customer->name }}</strong></div>
                            </div>
                        </td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->orders_count }}</td>
                        <td>{{ money($customer->orders_sum_total ?? 0) }}</td>
                        <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-cell">Nenhum cliente cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

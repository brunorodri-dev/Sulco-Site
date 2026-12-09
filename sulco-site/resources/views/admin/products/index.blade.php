@extends('layouts.admin')

@section('title', 'Discos — Painel SULCO.')
@section('heading', 'Discos')

@section('content')
<div class="admin-page-head">
    <div>
        <h1>Discos</h1>
        <p>{{ $products->count() }} títulos no acervo.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.products.create') }}"><x-icon name="plus" :size="18" /> Novo disco</a>
</div>

<div class="admin-panel">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Disco</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="table-product">
                                <div class="table-vinyl"><x-vinyl :product="$product" /></div>
                                <div>
                                    <strong>{{ $product->title }}</strong>
                                    <small>{{ $product->artist }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category?->name }}</td>
                        <td>{{ money($product->price) }}</td>
                        <td><span class="stock {{ $product->isLowStock() ? 'low' : '' }}">{{ $product->stock }} un.</span></td>
                        <td class="row-actions">
                            <a href="{{ route('admin.products.edit', $product) }}">Editar</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Remover este disco do acervo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-cell">Nenhum disco cadastrado.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

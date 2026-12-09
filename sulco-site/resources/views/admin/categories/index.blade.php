@extends('layouts.admin')

@section('title', 'Categorias — Painel SULCO.')
@section('heading', 'Categorias')

@section('content')
<div class="admin-page-head">
    <div>
        <h1>Categorias</h1>
        <p>Organize o acervo por estilo.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.categories.create') }}"><x-icon name="plus" :size="18" /> Nova categoria</a>
</div>

<div class="admin-panel">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Código</th>
                    <th>Cor</th>
                    <th>Discos</th>
                    <th>Ordem</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>
                            <div class="category-name">
                                <span class="color-dot" style="background:{{ $category->color }}"></span>
                                <strong>{{ $category->name }}</strong>
                            </div>
                        </td>
                        <td>{{ $category->code }}</td>
                        <td><code>{{ $category->color }}</code></td>
                        <td>{{ $category->products_count }}</td>
                        <td>{{ $category->sort_order }}</td>
                        <td class="row-actions">
                            <a href="{{ route('admin.categories.edit', $category) }}">Editar</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Excluir esta categoria?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-cell">Nenhuma categoria cadastrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

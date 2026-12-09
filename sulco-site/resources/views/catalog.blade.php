@extends('layouts.app')

@section('title', 'SULCO. — Catálogo de discos')

@section('content')
<main class="inner-page catalog-page">
    <x-page-title kicker="Acervo completo" title="TODOS OS <em>DISCOS.</em>" :count="$products->count().' títulos'" />

    <div class="catalog-filter catalog-filter-light">
        <a class="filter-chip {{ $activeCategory === 'Todos' ? 'active' : '' }}" href="{{ route('catalog') }}">Todos</a>
        @foreach ($categories as $category)
            <a class="filter-chip {{ $activeCategory === $category->name ? 'active' : '' }}" href="{{ route('catalog', ['categoria' => $category->name]) }}">{{ $category->name }}</a>
        @endforeach
    </div>

    <div class="product-grid">
        @forelse ($products as $product)
            <x-product-card :product="$product" />
        @empty
            <p class="empty-note">Nenhum disco encontrado nesta categoria.</p>
        @endforelse
    </div>
</main>
@endsection

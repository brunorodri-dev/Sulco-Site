@props(['product'])

<article class="product-card">
    <div class="product-art">
        @if ($product->badge)
            <span class="product-badge">{{ $product->badge }}</span>
        @endif
        <x-vinyl :product="$product" />
        <span class="record-shadow"></span>
    </div>
    <div class="product-meta">
        <span>{{ $product->genre }} · {{ $product->year }}</span>
        <h3>{{ $product->title }}</h3>
        <p>{{ $product->artist }}</p>
        <div class="product-bottom">
            <strong>{{ money($product->price) }}</strong>
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <button type="submit" aria-label="Adicionar {{ $product->title }} ao carrinho">
                    <x-icon name="plus" :size="18" /><span>Adicionar</span>
                </button>
            </form>
        </div>
    </div>
</article>

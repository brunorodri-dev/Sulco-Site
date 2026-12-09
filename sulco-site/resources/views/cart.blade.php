@extends('layouts.app')

@section('title', 'SULCO. — Seu carrinho')

@section('content')
<main class="inner-page">
    <x-page-title kicker="Sua seleção" title="SEU <em>CARRINHO.</em>" :count="str_pad($summary['count'], 2, '0', STR_PAD_LEFT).' itens'" />

    @if ($summary['lines']->isNotEmpty())
        <div class="cart-layout">
            <section class="cart-list">
                <div class="list-labels">
                    <span>Produto</span>
                    <span>Quantidade</span>
                    <span>Total</span>
                </div>

                @foreach ($summary['lines'] as $line)
                    @php($product = $line['product'])
                    <article class="cart-line">
                        <div class="cart-product">
                            <x-vinyl :product="$product" />
                            <div>
                                <small>{{ $product->genre }} · {{ $product->year }}</small>
                                <h3>{{ $product->title }}</h3>
                                <p>{{ $product->artist }}</p>
                                <form method="POST" action="{{ route('cart.remove', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Remover</button>
                                </form>
                            </div>
                        </div>

                        <div class="quantity">
                            <form method="POST" action="{{ route('cart.update', $product) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ $line['quantity'] - 1 }}">
                                <button type="submit" aria-label="Diminuir"><x-icon name="minus" :size="15" /></button>
                            </form>
                            <span>{{ str_pad($line['quantity'], 2, '0', STR_PAD_LEFT) }}</span>
                            <form method="POST" action="{{ route('cart.update', $product) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="quantity" value="{{ $line['quantity'] + 1 }}">
                                <button type="submit" aria-label="Aumentar"><x-icon name="plus" :size="15" /></button>
                            </form>
                        </div>

                        <strong>{{ money($line['total']) }}</strong>
                    </article>
                @endforeach

                <a class="continue-link" href="{{ route('home') }}"><x-icon name="left" :size="16" /> Continuar comprando</a>
            </section>

            <x-order-summary :summary="$summary" action-label="Ir para o checkout" :action-url="route('checkout.index')" />
        </div>
    @else
        <section class="empty-state">
            <div><x-icon name="disc" :size="54" /></div>
            <h2>Seu toca-discos está esperando.</h2>
            <p>Adicione alguns clássicos e volte para finalizar.</p>
            <a class="btn btn-primary" href="{{ route('home') }}">Explorar discos <x-icon name="arrow" /></a>
        </section>
    @endif
</main>
@endsection

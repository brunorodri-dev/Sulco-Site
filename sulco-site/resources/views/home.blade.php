@extends('layouts.app')

@section('title', 'SULCO. — Discos que ficam')

@section('content')
<main>
    <section class="hero">
        <div class="hero-light">
            <span class="eyebrow dark">Desde 2011 · São Paulo</span>
            <h1>SOM QUE<br>DEIXA <em>MARCA.</em></h1>
            <p>Curadoria de vinis para quem não escuta música pela metade. Clássicos, raridades e novas prensagens em um só giro.</p>
            <div class="hero-actions">
                <a class="btn btn-primary" href="{{ route('catalog') }}">Explorar discos <x-icon name="arrow" :size="18" /></a>
                <a class="text-link" href="#manifesto">Conheça a SULCO</a>
            </div>
            <div class="hero-stats">
                <div><strong>2k+</strong><span>títulos no acervo</span></div>
                <div><strong>48h</strong><span>para despacho</span></div>
                <div><strong>4.9</strong><span>avaliação média</span></div>
            </div>
        </div>

        <div class="hero-dark">
            @foreach ($slides as $index => $slide)
                <div class="hero-slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}">
                    <div class="hero-copy">
                        <span>{{ $slide['label'] }}</span>
                        <strong>{!! $slide['title'] !!}</strong>
                        <small>{{ $slide['product']->artist }}</small>
                    </div>
                    <div class="hero-disc">
                        <span class="orbit orbit-one"></span>
                        <span class="orbit orbit-two"></span>
                        <x-vinyl :product="$slide['product']" large />
                    </div>
                    <div class="hero-price">
                        <span>A partir de</span>
                        <strong>{{ money($slide['product']->price) }}</strong>
                    </div>
                    <form method="POST" action="{{ route('cart.add', $slide['product']) }}">
                        @csrf
                        <button class="round-add" type="submit" aria-label="Adicionar {{ $slide['product']->title }}"><x-icon name="plus" :size="25" /></button>
                    </form>
                </div>
            @endforeach

            <div class="slide-control">
                <button type="button" data-slide-prev aria-label="Disco anterior"><x-icon name="left" :size="17" /></button>
                <div class="slide-dots">
                    @foreach ($slides as $index => $slide)
                        <button type="button" class="slide-dot {{ $index === 0 ? 'selected' : '' }}" data-slide-dot="{{ $index }}" aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>
                <button type="button" data-slide-next aria-label="Próximo disco"><x-icon name="arrow" :size="17" /></button>
            </div>
        </div>
    </section>

    <div class="trust-strip">
        <span>COMPRA 100% SEGURA</span><i></i>
        <span>EMBALAGEM REFORÇADA</span><i></i>
        <span>CURADORIA ESPECIALIZADA</span><i></i>
        <span>ENVIO PARA TODO O BRASIL</span>
    </div>

    <section class="section category-section" id="categorias">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Encontre seu ritmo</span>
                <h2>POR ONDE<br>VOCÊ QUER <em>COMEÇAR?</em></h2>
            </div>
            <p>Dos pilares da música brasileira aos discos que mudaram o som do mundo.</p>
        </div>
        <div class="category-grid">
            @foreach ($categories as $index => $category)
                <a class="category-card" style="--cat-color:{{ $category->color }}" href="{{ route('home', ['categoria' => $category->name]) }}#destaques">
                    <span class="category-index">0{{ $index + 1 }}</span>
                    <x-vinyl :product="$category->products->first()" />
                    <div>
                        <small>{{ $category->code }} / {{ $category->products_count }} títulos</small>
                        <strong>{{ $category->name }}</strong>
                    </div>
                    <span class="category-arrow"><x-icon name="arrow" /></span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="section dark-section" id="destaques">
        <div class="section-heading light">
            <div>
                <span class="eyebrow">Na vitrola agora</span>
                <h2>DISCOS EM<br><em>DESTAQUE.</em></h2>
            </div>
            <p>Uma seleção que atravessa décadas, gêneros e fronteiras. Escolhidos à mão pela nossa equipe.</p>
        </div>
        <div class="catalog-filter">
            <a class="filter-chip {{ $activeCategory === 'Todos' ? 'active' : '' }}" href="{{ route('home') }}#destaques">Todos</a>
            @foreach ($categories as $category)
                <a class="filter-chip {{ $activeCategory === $category->name ? 'active' : '' }}" href="{{ route('home', ['categoria' => $category->name]) }}#destaques">{{ $category->name }}</a>
            @endforeach
        </div>
        <div class="product-grid">
            @forelse ($products as $product)
                <x-product-card :product="$product" />
            @empty
                <p class="empty-note">Nenhum disco encontrado nesta categoria.</p>
            @endforelse
        </div>
        <div class="center-action">
            <a class="btn btn-outline" href="{{ route('catalog') }}">Ver catálogo completo <x-icon name="arrow" :size="18" /></a>
        </div>
    </section>

    <section class="manifesto section" id="manifesto">
        <div class="manifesto-number">33⅓</div>
        <div class="manifesto-copy">
            <span class="eyebrow">Nosso manifesto</span>
            <h2>NÃO É SÓ<br>MÚSICA. É <em>RITUAL.</em></h2>
            <p>Abaixar a agulha. Ouvir o chiado. Virar o lado. A SULCO existe para preservar a experiência de ouvir um álbum inteiro — como ele foi pensado.</p>
            <a class="btn btn-dark" href="{{ route('about') }}">Nossa história <x-icon name="arrow" :size="18" /></a>
        </div>
        <div class="manifesto-art">
            @if ($manifestoProduct)
                <x-vinyl :product="$manifestoProduct" large />
            @endif
        </div>
    </section>

    <section class="newsletter">
        <div>
            <span class="eyebrow">Fique no giro</span>
            <h2>NOVIDADES<br>DIRETO DO <em>SULCO.</em></h2>
        </div>
        <form method="POST" action="{{ route('newsletter.store') }}">
            @csrf
            <p>Lançamentos, reposições e histórias que merecem ser ouvidas.</p>
            <label>
                <span>Seu melhor e-mail</span>
                <input name="email" type="email" value="{{ old('email') }}" placeholder="voce@email.com" required>
                <button type="submit" aria-label="Cadastrar e-mail"><x-icon name="arrow" /></button>
            </label>
            @error('email')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </form>
    </section>
</main>
@endsection

@extends('layouts.app')

@section('title', 'SULCO. — Nossa história')

@section('content')
<main class="inner-page about-page">
    <x-page-title kicker="Nossa história" title="SOBRE A <em>SULCO.</em>" />

    <section class="manifesto">
        <div class="manifesto-number">33⅓</div>
        <div class="manifesto-copy">
            <span class="eyebrow">Desde 2011</span>
            <h2>NÃO É SÓ<br>MÚSICA. É <em>RITUAL.</em></h2>
            <p>A SULCO nasceu em São Paulo com uma ideia simples: tratar o disco como objeto de afeto. Cada título do nosso acervo é escolhido à mão, ouvido até o fim e embalado para atravessar o país.</p>
            <p>Acreditamos que abaixar a agulha é um gesto que merece tempo. Por isso, nossa curadoria mistura clássicos, raridades e novas prensagens — sempre com a mesma pergunta: este disco merece girar na sua vitrola?</p>
            <a class="btn btn-dark" href="{{ route('catalog') }}">Explorar o catálogo <x-icon name="arrow" :size="18" /></a>
        </div>
        <div class="manifesto-art">
            @if ($product)
                <x-vinyl :product="$product" large />
            @endif
        </div>
    </section>
</main>
@endsection

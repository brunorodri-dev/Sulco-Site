@props([
    'product' => null,
    'quoteTitle' => 'A MÚSICA<br>LEMBRA QUEM<br>VOCÊ É.',
    'quoteText' => 'Volte para o seu acervo.',
])

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f3f0e9">
    <title>@yield('title', 'SULCO. — Sua conta')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sulco.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    @include('partials.header')

    <main class="auth-page">
        <section class="auth-art">
            <a class="brand inverse" href="{{ route('home') }}">SULCO<span>.</span></a>
            <div class="auth-disc"><x-vinyl :product="$product" large /></div>
            <div class="auth-quote">
                <span>“</span>
                <h2>{!! $quoteTitle !!}</h2>
                <p>{{ $quoteText }}</p>
            </div>
        </section>
        <section class="auth-form">
            <a class="back-link" href="{{ route('home') }}"><x-icon name="left" :size="17" /> Voltar para a loja</a>
            <div class="form-wrap">
                {{ $slot }}
            </div>
        </section>
    </main>
    <div class="toast" role="status" aria-live="polite" @if (session('status')) data-message="{{ session('status') }}" @endif></div>
</body>
</html>

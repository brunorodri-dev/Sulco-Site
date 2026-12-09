<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f3f0e9">
    <meta name="description" content="SULCO — discos que ficam. Histórias que giram.">
    <title>@yield('title', 'SULCO. — Discos que ficam')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sulco.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    <div class="toast" role="status" aria-live="polite" @if (session('error')) data-message="{{ session('error') }}" @elseif (session('status')) data-message="{{ session('status') }}" @endif></div>
</body>
</html>

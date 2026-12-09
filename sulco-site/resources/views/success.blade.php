@extends('layouts.app')

@section('title', 'SULCO. — Pedido confirmado')

@section('content')
<main class="inner-page success-page">
    <section class="success-card">
        <div class="success-icon"><x-icon name="check" :size="34" /></div>
        <span class="eyebrow">Seu pedido está confirmado</span>
        <h1>AGULHA NO<br><em>DISCO.</em></h1>
        <p>Obrigado por escolher a SULCO. Seu próximo ritual já está sendo preparado.</p>
        <div class="order-code">
            <small>NÚMERO DO PEDIDO</small>
            <strong>{{ $order->code }}</strong>
        </div>
        <div class="success-actions">
            <a class="btn btn-primary" href="{{ route('orders.show', $order) }}">Acompanhar pedido <x-icon name="arrow" :size="18" /></a>
            <a class="btn btn-outline" href="{{ route('home') }}">Voltar para a loja</a>
        </div>
    </section>
</main>
@endsection

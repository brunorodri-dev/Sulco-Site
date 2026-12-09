@extends('layouts.app')

@section('title', 'SULCO. — Acompanhar pedido')

@section('content')
<main class="inner-page tracking-page">
    <x-page-title kicker="O caminho dos seus discos" title="ACOMPANHE <em>SEU PEDIDO.</em>" />

    @php($status = $order->status)
    @php($preparing = $status === 'preparing')
    @php($shipped = $status === 'shipped')
    @php($delivered = $status === 'delivered')

    <section class="tracking-card">
        <div class="tracking-head">
            <div>
                <span class="eyebrow">Pedido confirmado</span>
                <h2>{{ $order->code }}</h2>
            </div>
            <x-status-pill :status="$order->status" />
        </div>
        <p>Estamos preparando sua embalagem para que seus discos cheguem em perfeito estado.</p>

        <div class="tracking-timeline">
            <div class="timeline-item done">
                <span><x-icon name="check" :size="16" /></span>
                <div><strong>Pedido confirmado</strong><small>Pagamento aprovado</small></div>
            </div>
            <div class="timeline-item {{ $preparing ? 'active' : 'done' }}">
                <span>02</span>
                <div><strong>Preparando seu pedido</strong><small>Embalagem reforçada em andamento</small></div>
            </div>
            <div class="timeline-item {{ $shipped ? 'active' : ($delivered ? 'done' : '') }}">
                <span>03</span>
                <div><strong>Em trânsito</strong><small>Você receberá o código de rastreio</small></div>
            </div>
            <div class="timeline-item {{ $delivered ? 'done active' : '' }}">
                <span>04</span>
                <div><strong>Entregue</strong><small>Hora de girar o lado A</small></div>
            </div>
        </div>

        <div class="tracking-details">
            <div class="review-card">
                <h3>Seus discos</h3>
                @foreach ($order->items as $item)
                    <div class="review-line">
                        <span>{{ $item->quantity }} × {{ $item->title }}</span>
                        <strong>{{ money($item->lineTotal()) }}</strong>
                    </div>
                @endforeach
            </div>
            <div class="review-card">
                <h3>Entrega</h3>
                <div class="review-address">
                    <p>{{ $order->customer_name }}, {{ $order->address }}, {{ $order->city }} / {{ $order->region }} · CEP {{ $order->zip }}</p>
                </div>
                <div class="review-address">
                    <strong>Total</strong>
                    <p>{{ money($order->total) }}</p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

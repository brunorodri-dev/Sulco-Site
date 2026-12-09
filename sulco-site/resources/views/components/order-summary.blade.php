@props(['summary', 'actionLabel' => null, 'actionUrl' => null, 'compact' => false])

<aside class="order-summary {{ $compact ? 'compact' : '' }}">
    <span class="eyebrow">Resumo do pedido</span>
    <div class="summary-row">
        <span>Subtotal</span>
        <strong>{{ money($summary['subtotal']) }}</strong>
    </div>
    <div class="summary-row">
        <span>Entrega</span>
        <strong>{{ $summary['shipping'] == 0 ? 'Grátis' : money($summary['shipping']) }}</strong>
    </div>
    @if ($summary['shipping'] > 0)
        <p class="shipping-note">Frete grátis em pedidos acima de {{ money(299) }}</p>
    @endif
    <div class="summary-total">
        <span>Total</span>
        <strong>{{ money($summary['total']) }}</strong>
    </div>
    @if ($actionLabel && $actionUrl)
        <a class="btn btn-primary full-button" href="{{ $actionUrl }}">{{ $actionLabel }} <x-icon name="arrow" :size="18" /></a>
    @endif
    <div class="secure-note"><x-icon name="check" :size="16" /> Compra segura · embalagem reforçada</div>
</aside>

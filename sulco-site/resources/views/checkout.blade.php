@extends('layouts.app')

@section('title', 'SULCO. — Finalizar compra')

@section('content')
<main class="inner-page checkout-page">
    <x-page-title kicker="Quase lá" title="FINALIZAR <em>COMPRA.</em>" />

    <div class="checkout-layout">
        <section class="checkout-main">
            <div class="checkout-steps">
                @foreach (['Endereço', 'Pagamento', 'Revisão'] as $index => $label)
                    @php($number = $index + 1)
                    <div class="checkout-step {{ $step === $number ? 'active' : '' }} {{ $step > $number ? 'done' : '' }}">
                        <span>
                            @if ($step > $number)
                                <x-icon name="check" :size="15" />
                            @else
                                0{{ $number }}
                            @endif
                        </span>
                        <b>{{ $label }}</b>
                    </div>
                @endforeach
            </div>

            @if ($step === 1)
                <form method="POST" action="{{ route('checkout.address') }}">
                    @csrf
                    <h2>Endereço</h2>
                    <div class="checkout-fields">
                        <label>Nome completo
                            <input name="name" autocomplete="name" required value="{{ old('name', $address['name'] ?? auth()->user()?->name) }}">
                            @error('name')<small class="field-error">{{ $message }}</small>@enderror
                        </label>
                        <label>CEP
                            <input name="zip" inputmode="numeric" placeholder="00000-000" required value="{{ old('zip', $address['zip'] ?? '') }}">
                            @error('zip')<small class="field-error">{{ $message }}</small>@enderror
                        </label>
                        <label>Endereço
                            <input name="address" autocomplete="street-address" placeholder="Rua, número e complemento" required value="{{ old('address', $address['address'] ?? '') }}">
                            @error('address')<small class="field-error">{{ $message }}</small>@enderror
                        </label>
                        <div class="split-fields">
                            <label>Cidade
                                <input name="city" required value="{{ old('city', $address['city'] ?? '') }}">
                                @error('city')<small class="field-error">{{ $message }}</small>@enderror
                            </label>
                            <label>Estado
                                <input name="region" maxlength="2" required value="{{ old('region', $address['region'] ?? '') }}">
                                @error('region')<small class="field-error">{{ $message }}</small>@enderror
                            </label>
                        </div>
                    </div>
                    <div class="checkout-actions">
                        <button class="btn btn-primary" type="submit">Continuar <x-icon name="arrow" :size="18" /></button>
                    </div>
                </form>
            @elseif ($step === 2)
                <form method="POST" action="{{ route('checkout.payment.store') }}">
                    @csrf
                    <h2>Pagamento</h2>
                    <div class="payment-options">
                        <label>
                            <input type="radio" name="payment" value="credit" @checked(($payment ?? 'credit') === 'credit')>
                            <span><strong>Cartão de crédito</strong><small>Até 3x sem juros</small></span>
                        </label>
                        <label>
                            <input type="radio" name="payment" value="pix" @checked($payment === 'pix')>
                            <span><strong>Pix</strong><small>Confirmação imediata</small></span>
                        </label>
                        <label>
                            <input type="radio" name="payment" value="boleto" @checked($payment === 'boleto')>
                            <span><strong>Boleto bancário</strong><small>Vencimento em 2 dias úteis</small></span>
                        </label>
                    </div>
                    @error('payment')<small class="field-error">{{ $message }}</small>@enderror
                    <div class="checkout-actions">
                        <a class="back-link" href="{{ route('checkout.index') }}"><x-icon name="left" :size="16" /> Voltar</a>
                        <button class="btn btn-primary" type="submit">Continuar <x-icon name="arrow" :size="18" /></button>
                    </div>
                </form>
            @else
                <form method="POST" action="{{ route('checkout.confirm') }}">
                    @csrf
                    <h2>Revisão</h2>
                    <div class="review-card">
                        <h3>Seus discos</h3>
                        @foreach ($summary['lines'] as $line)
                            <div class="review-line">
                                <span>{{ $line['quantity'] }} × {{ $line['product']->title }}</span>
                                <strong>{{ money($line['total']) }}</strong>
                            </div>
                        @endforeach
                        <div class="review-address">
                            <strong>Entrega</strong>
                            <p>{{ $address['name'] }}, {{ $address['address'] }}, {{ $address['city'] }} / {{ $address['region'] }} · CEP {{ $address['zip'] }}</p>
                        </div>
                        <div class="review-address">
                            <strong>Pagamento</strong>
                            <p>{{ ['credit' => 'Cartão de crédito', 'pix' => 'Pix', 'boleto' => 'Boleto bancário'][$payment] ?? $payment }}</p>
                        </div>
                    </div>
                    <div class="checkout-actions">
                        <a class="back-link" href="{{ route('checkout.payment') }}"><x-icon name="left" :size="16" /> Voltar</a>
                        <button class="btn btn-primary" type="submit">Confirmar pedido <x-icon name="check" :size="18" /></button>
                    </div>
                </form>
            @endif
        </section>

        <x-order-summary :summary="$summary" />
    </div>
</main>
@endsection

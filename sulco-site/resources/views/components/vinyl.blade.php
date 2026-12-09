@props(['product' => null, 'large' => false])

@php
    $colors = $product?->palette() ?? ['#f8ce74', '#ff6a00', '#9f2c00'];
@endphp

<div class="vinyl-wrap {{ $large ? 'vinyl-large' : '' }}" style="--vinyl-a:{{ $colors[0] }};--vinyl-b:{{ $colors[1] }};--vinyl-c:{{ $colors[2] }}">
    <div class="record-disc">
        @for ($i = 0; $i < 12; $i++)
            <i style="inset:{{ 9 + $i * 3.4 }}%"></i>
        @endfor
        <span class="record-label"><b>SULCO</b><small>33⅓ RPM</small></span>
        <span class="record-hole"></span>
    </div>
</div>

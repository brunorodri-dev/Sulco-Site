@props(['status' => 'preparing', 'label' => null])

<span class="status-pill {{ $status === 'delivered' ? 'delivered' : '' }}">
    {{ $label ?? (\App\Models\Order::STATUSES[$status] ?? $status) }}
</span>

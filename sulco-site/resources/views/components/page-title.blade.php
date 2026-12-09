@props(['kicker' => null, 'title', 'count' => null])

<div class="page-title">
    @if ($kicker)
        <span class="eyebrow">{{ $kicker }}</span>
    @endif
    <h1>{!! $title !!}</h1>
    @if ($count)
        <span class="title-count">{{ $count }}</span>
    @endif
</div>

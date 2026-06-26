@props(['variant' => 'neutral'])

@php
    $variants = [
        'neutral' => 'bg-surface-2 text-muted border-line',
        'crimson' => 'bg-crimson-950 text-crimson-300 border-crimson-700/50',
        'live'    => 'bg-crimson-950 text-crimson-300 border-crimson-700/50',
        'win'     => 'bg-win/10 text-win border-win/20',
        'loss'    => 'bg-loss/10 text-loss border-loss/20',
        'tier'    => 'bg-surface-2 text-ink border-line-2',
    ];
@endphp

<span {{ $attributes->class([
    'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium',
    $variants[$variant] ?? $variants['neutral'],
]) }}>
    @if ($variant === 'live')
        <span class="relative flex h-1.5 w-1.5">
            <span class="absolute inline-flex h-full w-full animate-live rounded-full bg-live"></span>
            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-live"></span>
        </span>
    @endif
    {{ $slot }}
</span>

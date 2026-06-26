@props(['team', 'size' => 'md'])

@php
    $sizes = [
        'sm' => 'h-8 w-8 text-[10px] rounded-lg',
        'md' => 'h-11 w-11 text-xs rounded-xl',
        'lg' => 'h-16 w-16 text-base rounded-2xl',
    ];
    $cls = $sizes[$size] ?? $sizes['md'];
@endphp

@if ($team?->logo_url)
    <img src="{{ $team->logo_url }}" alt="{{ $team->name }}"
         {{ $attributes->class(['shrink-0 object-contain bg-surface-2 border border-line p-1.5', $cls]) }}>
@else
    <span {{ $attributes->class([
        'grid shrink-0 place-items-center border border-line bg-surface-2 font-bold uppercase tracking-wide text-ink',
        $cls,
    ]) }}>
        {{ $team?->initials ?? '—' }}
    </span>
@endif

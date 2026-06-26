@props([
    'eyebrow' => null,
    'title',
    'href' => null,
    'linkLabel' => 'Смотреть все',
])

<div {{ $attributes->class(['flex items-end justify-between gap-4']) }}>
    <div>
        @if ($eyebrow)
            <p class="mb-1.5 text-xs font-semibold uppercase tracking-wider text-crimson-500">{{ $eyebrow }}</p>
        @endif
        <h2 class="text-xl font-bold text-ink sm:text-2xl">{{ $title }}</h2>
    </div>

    @if ($href)
        <a href="{{ $href }}" class="group inline-flex shrink-0 items-center gap-1 text-sm font-medium text-muted transition-colors hover:text-ink">
            {{ $linkLabel }}
            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
        </a>
    @endif
</div>

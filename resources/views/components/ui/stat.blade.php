@props([
    'label',
    'value',
    'sub' => null,
    'trend' => null,   // 'up' | 'down' | null
    'accent' => false, // render value in crimson
])

<div {{ $attributes->class(['rounded-2xl border border-line bg-surface p-5 card-hover']) }}>
    <p class="text-xs font-medium uppercase tracking-wider text-faint">{{ $label }}</p>
    <div class="mt-2 flex items-end gap-2">
        <span @class([
            'font-mono text-3xl font-bold leading-none tracking-tight',
            'text-crimson-500' => $accent,
            'text-ink' => ! $accent,
        ])>{{ $value }}</span>

        @if ($trend)
            <span @class([
                'mb-0.5 inline-flex items-center gap-0.5 text-xs font-semibold',
                'text-win' => $trend === 'up',
                'text-loss' => $trend === 'down',
            ])>
                @if ($trend === 'up')
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8"/></svg>
                @else
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l6 6 4-4 8 8"/></svg>
                @endif
                {{ $sub }}
            </span>
        @elseif ($sub)
            <span class="mb-0.5 text-xs text-faint">{{ $sub }}</span>
        @endif
    </div>
</div>

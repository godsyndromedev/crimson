@props(['title' => null, 'sub' => null, 'options'])

<x-ui.card>
    @if ($title)
        <div class="mb-4 flex items-start justify-between gap-3">
            <div>
                <h3 class="font-semibold text-ink">{{ $title }}</h3>
                @if ($sub)
                    <p class="mt-0.5 text-xs text-faint">{{ $sub }}</p>
                @endif
            </div>
            {{ $actions ?? '' }}
        </div>
    @endif

    <div x-data="apexChart(@js($options))" class="-mx-1"></div>
</x-ui.card>

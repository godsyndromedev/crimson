@props(['class' => ''])

<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'group inline-flex items-center gap-2.5 '.$class]) }}>
    <span class="relative grid h-8 w-8 place-items-center">
        <span class="absolute inset-0 rotate-45 rounded-[7px] bg-crimson-500 transition-colors group-hover:bg-crimson-400"></span>
        <span class="absolute inset-[5px] rotate-45 rounded-[4px] bg-bg"></span>
        <span class="relative h-1.5 w-1.5 rounded-full bg-crimson-400"></span>
    </span>
    <span class="text-lg font-bold tracking-tight text-ink">CRIMSON</span>
</a>

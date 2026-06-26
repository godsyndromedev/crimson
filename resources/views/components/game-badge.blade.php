@props(['game'])

<span {{ $attributes->class(['inline-flex items-center gap-1.5 text-xs font-medium text-muted']) }}>
    <span class="h-2 w-2 rounded-[3px]" style="background: {{ $game->accent }}"></span>
    {{ $game->short_name }}
</span>

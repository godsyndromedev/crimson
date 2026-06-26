@props(['padding' => 'p-5', 'hover' => false])

<div {{ $attributes->class([
    'rounded-2xl border border-line bg-surface',
    $padding,
    'card-hover' => $hover,
]) }}>
    {{ $slot }}
</div>

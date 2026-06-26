@props(['match'])

@php
    $a = $match->teamA;
    $b = $match->teamB;
    $finished = $match->status === 'finished';
    $live = $match->status === 'live';
    $aWon = $finished && $match->winner_team_id === $match->team_a_id;
    $bWon = $finished && $match->winner_team_id === $match->team_b_id;
@endphp

<a href="{{ route('matches.show', $match) }}"
   class="block rounded-2xl border border-line bg-surface p-4 card-hover sm:p-5">

    {{-- Header --}}
    <div class="flex items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-2 text-xs text-faint">
            <x-game-badge :game="$match->game" />
            <span class="text-line-2">·</span>
            <span class="truncate">{{ $match->tournament_name ?? 'Товарищеский' }}</span>
        </div>

        @if ($live)
            <x-ui.badge variant="live">LIVE</x-ui.badge>
        @elseif ($finished)
            <span class="shrink-0 text-xs font-medium text-faint">Завершён</span>
        @else
            <span class="shrink-0 text-xs font-medium text-muted">{{ $match->begin_at?->format('d.m · H:i') }}</span>
        @endif
    </div>

    {{-- Teams --}}
    <div class="mt-4 grid grid-cols-[1fr_auto_1fr] items-center gap-3">
        {{-- Team A --}}
        <div class="flex items-center gap-3">
            <x-team-logo :team="$a" size="md" />
            <span @class([
                'truncate text-sm font-semibold',
                'text-ink' => ! $finished || $aWon,
                'text-faint' => $finished && ! $aWon,
            ])>{{ $a?->name ?? 'TBD' }}</span>
        </div>

        {{-- Center: score or VS --}}
        <div class="px-2 text-center">
            @if ($finished || $live)
                <div class="flex items-center gap-2 font-mono text-2xl font-bold">
                    <span @class(['text-ink' => $aWon || $live, 'text-faint' => $finished && ! $aWon])>{{ $match->team_a_score }}</span>
                    <span class="text-line-2">:</span>
                    <span @class(['text-ink' => $bWon || $live, 'text-faint' => $finished && ! $bWon])>{{ $match->team_b_score }}</span>
                </div>
            @else
                <span class="font-mono text-sm font-medium text-faint">VS</span>
            @endif
            <p class="mt-1 text-[10px] uppercase tracking-wider text-faint">BO{{ $match->best_of }}</p>
        </div>

        {{-- Team B --}}
        <div class="flex items-center justify-end gap-3">
            <span @class([
                'truncate text-right text-sm font-semibold',
                'text-ink' => ! $finished || $bWon,
                'text-faint' => $finished && ! $bWon,
            ])>{{ $b?->name ?? 'TBD' }}</span>
            <x-team-logo :team="$b" size="md" />
        </div>
    </div>
</a>

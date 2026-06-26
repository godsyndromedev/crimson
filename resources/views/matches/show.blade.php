<x-layouts.app :title="($match->teamA?->name ?? 'TBD').' vs '.($match->teamB?->name ?? 'TBD')">
    @php
        $a = $match->teamA; $b = $match->teamB;
        $finished = $match->status === 'finished';
        $live = $match->status === 'live';
        $aWon = $finished && $match->winner_team_id === $match->team_a_id;
        $bWon = $finished && $match->winner_team_id === $match->team_b_id;
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('matches.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-muted transition-colors hover:text-ink">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
            Назад
        </a>

        {{-- Scoreboard --}}
        <x-ui.card class="mt-5 overflow-hidden" padding="p-0">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-6 py-3 text-xs">
                <div class="flex items-center gap-2 text-muted">
                    <x-game-badge :game="$match->game" />
                    <span class="text-line-2">·</span>
                    <span>{{ $match->tournament_name }}</span>
                    @if ($match->stage)<span class="text-line-2">·</span><span class="text-faint">{{ $match->stage }}</span>@endif
                </div>
                <div class="flex items-center gap-3">
                    @if ($live)
                        <x-ui.badge variant="live">LIVE</x-ui.badge>
                    @elseif ($finished)
                        <span class="text-faint">{{ $match->begin_at?->format('d.m.Y · H:i') }}</span>
                    @else
                        <x-ui.badge variant="crimson">{{ $match->begin_at?->format('d.m · H:i') }}</x-ui.badge>
                    @endif
                    <span class="rounded-md border border-line px-1.5 py-0.5 text-[10px] font-semibold uppercase text-faint">BO{{ $match->best_of }}</span>
                </div>
            </div>

            <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-4 px-6 py-8">
                {{-- Team A --}}
                <a href="{{ $a ? route('teams.show', $a) : '#' }}" class="flex flex-col items-center gap-3 text-center">
                    <x-team-logo :team="$a" size="lg" />
                    <span @class(['text-base font-bold sm:text-lg', 'text-ink' => ! $finished || $aWon, 'text-faint' => $finished && ! $aWon])>{{ $a?->name ?? 'TBD' }}</span>
                </a>

                {{-- Score --}}
                <div class="px-2 text-center">
                    @if ($finished || $live)
                        <div class="flex items-center gap-3 font-mono text-5xl font-bold">
                            <span @class(['text-ink' => $aWon || $live, 'text-faint' => $finished && ! $aWon])>{{ $match->team_a_score }}</span>
                            <span class="text-line-2">:</span>
                            <span @class(['text-ink' => $bWon || $live, 'text-faint' => $finished && ! $bWon])>{{ $match->team_b_score }}</span>
                        </div>
                        <p class="mt-2 text-xs uppercase tracking-wider {{ $live ? 'text-crimson-400' : 'text-faint' }}">{{ $live ? 'идёт' : 'финал' }}</p>
                    @else
                        <div class="font-mono text-3xl font-bold text-faint">VS</div>
                    @endif
                </div>

                {{-- Team B --}}
                <a href="{{ $b ? route('teams.show', $b) : '#' }}" class="flex flex-col items-center gap-3 text-center">
                    <x-team-logo :team="$b" size="lg" />
                    <span @class(['text-base font-bold sm:text-lg', 'text-ink' => ! $finished || $bWon, 'text-faint' => $finished && ! $bWon])>{{ $b?->name ?? 'TBD' }}</span>
                </a>
            </div>

            @if ($match->stream_url && ! $finished)
                <div class="border-t border-line px-6 py-3 text-center">
                    <a href="{{ $match->stream_url }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 text-sm font-medium text-crimson-400 hover:text-crimson-300">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4 2 2 6v14h5v2h3l2-2h4l4-4V2H4Zm15 11-3 3h-4l-2 2v-2H6V4h13v9Z"/></svg>
                        Смотреть трансляцию
                    </a>
                </div>
            @endif
        </x-ui.card>

        {{-- Maps --}}
        @if ($match->maps->isNotEmpty())
            <h2 class="mt-10 text-sm font-semibold uppercase tracking-wider text-faint">{{ $isCs2 ? 'Карты' : 'Игры' }}</h2>
            <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($match->maps as $map)
                    <x-ui.card padding="p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-ink">{{ $isCs2 ? str_replace('de_', '', $map->name) : $map->name }}</span>
                            <span class="text-[10px] uppercase tracking-wider text-faint">#{{ $map->position }}</span>
                        </div>
                        <div class="mt-3 flex items-center justify-between font-mono text-2xl font-bold">
                            <span @class(['text-ink' => $map->winner_team_id === $match->team_a_id, 'text-faint' => $map->winner_team_id !== $match->team_a_id])>{{ $map->team_a_rounds }}</span>
                            <span class="text-xs font-normal text-faint">{{ $isCs2 ? 'раунды' : 'киллы' }}</span>
                            <span @class(['text-ink' => $map->winner_team_id === $match->team_b_id, 'text-faint' => $map->winner_team_id !== $match->team_b_id])>{{ $map->team_b_rounds }}</span>
                        </div>
                    </x-ui.card>
                @endforeach
            </div>
        @endif

        {{-- Player stats --}}
        @if ($rosterA->isNotEmpty() || $rosterB->isNotEmpty())
            <h2 class="mt-10 text-sm font-semibold uppercase tracking-wider text-faint">Статистика игроков</h2>
            <div class="mt-3 grid gap-4 lg:grid-cols-2">
                @foreach ([[$a, $rosterA], [$b, $rosterB]] as [$team, $roster])
                    <x-ui.card padding="p-0" class="overflow-hidden">
                        <div class="flex items-center gap-2.5 border-b border-line px-5 py-3.5">
                            <x-team-logo :team="$team" size="sm" />
                            <span class="text-sm font-bold text-ink">{{ $team?->name ?? 'TBD' }}</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-line text-[11px] uppercase tracking-wider text-faint">
                                        <th class="px-5 py-2 text-left font-medium">Игрок</th>
                                        <th class="px-2 py-2 text-center font-medium">{{ $isCs2 ? 'K-D-A' : 'Герой' }}</th>
                                        @if ($isCs2)
                                            <th class="px-2 py-2 text-center font-medium">ADR</th>
                                            <th class="px-5 py-2 text-right font-medium">Рейт.</th>
                                        @else
                                            <th class="px-2 py-2 text-center font-medium">K-D-A</th>
                                            <th class="px-5 py-2 text-right font-medium">GPM</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($roster as $row)
                                        <tr class="border-b border-line/50 last:border-0">
                                            <td class="px-5 py-2.5">
                                                <div class="font-medium text-ink">{{ $row->player?->nickname ?? '—' }}</div>
                                                <div class="text-[11px] text-faint">{{ $row->player?->role }}</div>
                                            </td>
                                            @if ($isCs2)
                                                <td class="px-2 py-2.5 text-center font-mono text-muted">{{ $row->kills }}-{{ $row->deaths }}-{{ $row->assists }}</td>
                                                <td class="px-2 py-2.5 text-center font-mono text-muted">{{ $row->adr }}</td>
                                                <td class="px-5 py-2.5 text-right font-mono font-semibold {{ $row->rating >= 1.1 ? 'text-win' : ($row->rating < 0.95 ? 'text-loss' : 'text-ink') }}">{{ number_format($row->rating, 2) }}</td>
                                            @else
                                                <td class="px-2 py-2.5 text-center text-xs text-muted">{{ $row->hero }}</td>
                                                <td class="px-2 py-2.5 text-center font-mono text-muted">{{ $row->kills }}-{{ $row->deaths }}-{{ $row->assists }}</td>
                                                <td class="px-5 py-2.5 text-right font-mono font-semibold text-ink">{{ $row->gpm }}</td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </x-ui.card>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>

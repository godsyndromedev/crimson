<x-layouts.app :title="$team->name">
    @php $isCs2 = $team->game->slug === 'cs2'; @endphp

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('teams.index', ['game' => $team->game->slug]) }}"
           class="inline-flex items-center gap-1.5 text-sm text-muted transition-colors hover:text-ink">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6"/></svg>
            Все команды
        </a>

        {{-- Header --}}
        <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-5">
                <x-team-logo :team="$team" size="lg" />
                <div>
                    <div class="flex items-center gap-2">
                        @if ($team->world_ranking)<span class="font-mono text-sm font-bold text-crimson-500">#{{ $team->world_ranking }}</span>@endif
                        <x-game-badge :game="$team->game" />
                    </div>
                    <h1 class="mt-0.5 text-3xl font-bold text-ink">{{ $team->name }}</h1>
                    <p class="text-sm text-faint">{{ $team->country }} · {{ $team->total_matches }} матчей сыграно</p>
                </div>
            </div>

            @auth
                @php $isFav = auth()->user()->favoriteTeams()->whereKey($team->id)->exists(); @endphp
                <form method="POST" action="{{ route('teams.favorite', $team) }}">
                    @csrf
                    <button class="inline-flex items-center gap-2 rounded-xl border px-4 py-2 text-sm font-semibold transition-colors
                        {{ $isFav ? 'border-crimson-700 bg-crimson-950 text-crimson-300' : 'border-line bg-surface text-ink hover:border-line-2' }}">
                        <svg class="h-4 w-4" fill="{{ $isFav ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.5 8.9 8.7l-5.7.83 4.13 4.02-.98 5.68L11.48 16.5l5.1 2.73-.97-5.68 4.13-4.02-5.7-.83-2.56-5.2Z"/></svg>
                        {{ $isFav ? 'В избранном' : 'В избранное' }}
                    </button>
                </form>
            @endauth
        </div>

        {{-- KPI --}}
        <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <x-ui.stat label="Win rate" :value="rtrim(rtrim(number_format($team->win_rate, 1), '0'), '.').'%'" accent />
            <x-ui.stat label="Победы" :value="$team->wins" />
            <x-ui.stat label="Поражения" :value="$team->losses" />
            <x-ui.stat label="Сила (rating)" :value="number_format($team->rating ?? 0, 2)" />
        </div>

        {{-- Roster --}}
        <h2 class="mt-10 text-sm font-semibold uppercase tracking-wider text-faint">Состав</h2>
        <x-ui.card class="mt-3 overflow-hidden" padding="p-0">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-line text-[11px] uppercase tracking-wider text-faint">
                            <th class="px-5 py-2.5 text-left font-medium">Игрок</th>
                            <th class="px-3 py-2.5 text-left font-medium">Роль</th>
                            @if ($isCs2)
                                <th class="px-3 py-2.5 text-center font-medium">Рейтинг</th>
                                <th class="px-5 py-2.5 text-right font-medium">K/D</th>
                            @else
                                <th class="px-3 py-2.5 text-center font-medium">GPM</th>
                                <th class="px-5 py-2.5 text-right font-medium">XPM</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($team->players as $player)
                            <tr class="border-b border-line/50 last:border-0">
                                <td class="px-5 py-3 font-semibold text-ink">{{ $player->nickname }}</td>
                                <td class="px-3 py-3 text-muted">{{ $player->role }}</td>
                                @if ($isCs2)
                                    <td class="px-3 py-3 text-center font-mono text-ink">{{ number_format($player->rating ?? 0, 2) }}</td>
                                    <td class="px-5 py-3 text-right font-mono text-muted">{{ number_format($player->kd ?? 0, 2) }}</td>
                                @else
                                    <td class="px-3 py-3 text-center font-mono text-ink">{{ $player->gpm }}</td>
                                    <td class="px-5 py-3 text-right font-mono text-muted">{{ $player->xpm }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-ui.card>

        {{-- Recent matches --}}
        <h2 class="mt-10 text-sm font-semibold uppercase tracking-wider text-faint">Последние матчи</h2>
        @if ($recent->isNotEmpty())
            <div class="mt-3 flex flex-wrap gap-1.5">
                @foreach ($recent as $m)
                    @php $won = $m->winner_team_id === $team->id; @endphp
                    <span class="grid h-7 w-7 place-items-center rounded-md text-xs font-bold {{ $won ? 'bg-win/15 text-win' : 'bg-loss/15 text-loss' }}">{{ $won ? 'W' : 'L' }}</span>
                @endforeach
            </div>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($recent as $m)
                    <x-match-card :match="$m" />
                @endforeach
            </div>
        @else
            <p class="mt-3 text-sm text-faint">Нет сыгранных матчей.</p>
        @endif
    </div>
</x-layouts.app>

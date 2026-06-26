<x-layouts.app title="Команды">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-semibold uppercase tracking-wider text-crimson-500">Рейтинг и составы</p>
            <h1 class="text-3xl font-bold text-ink">Команды</h1>
        </div>

        {{-- Game filter --}}
        <div class="mt-8 flex flex-wrap gap-2">
            <a href="{{ route('teams.index') }}"
               @class(['rounded-lg border px-3 py-1.5 text-sm font-medium transition-colors',
                   'border-line-2 bg-surface-2 text-ink' => ! $gameSlug,
                   'border-line text-muted hover:text-ink' => $gameSlug])>Все игры</a>
            @foreach ($games as $game)
                <a href="{{ route('teams.index', ['game' => $game->slug]) }}"
                   @class(['inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-sm font-medium transition-colors',
                       'border-line-2 bg-surface-2 text-ink' => $gameSlug === $game->slug,
                       'border-line text-muted hover:text-ink' => $gameSlug !== $game->slug])>
                    <span class="h-2 w-2 rounded-[3px]" style="background: {{ $game->accent }}"></span>
                    {{ $game->short_name }}
                </a>
            @endforeach
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($teams as $team)
                <a href="{{ route('teams.show', $team) }}" class="rounded-2xl border border-line bg-surface p-5 card-hover">
                    <div class="flex items-center gap-4">
                        <x-team-logo :team="$team" size="lg" />
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                @if ($team->world_ranking)
                                    <span class="font-mono text-xs font-bold text-crimson-500">#{{ $team->world_ranking }}</span>
                                @endif
                                <x-game-badge :game="$team->game" />
                            </div>
                            <h3 class="mt-1 truncate text-lg font-bold text-ink">{{ $team->name }}</h3>
                            <p class="text-xs text-faint">{{ $team->country }}</p>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-3 gap-2 border-t border-line pt-4 text-center">
                        <div>
                            <div class="font-mono text-lg font-bold text-ink">{{ rtrim(rtrim(number_format($team->win_rate, 1), '0'), '.') }}%</div>
                            <div class="text-[10px] uppercase tracking-wider text-faint">Win rate</div>
                        </div>
                        <div>
                            <div class="font-mono text-lg font-bold text-win">{{ $team->wins }}</div>
                            <div class="text-[10px] uppercase tracking-wider text-faint">Победы</div>
                        </div>
                        <div>
                            <div class="font-mono text-lg font-bold text-loss">{{ $team->losses }}</div>
                            <div class="text-[10px] uppercase tracking-wider text-faint">Поражения</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-layouts.app>

<x-layouts.app>
    {{-- ───────────────────────── Hero ───────────────────────── --}}
    <section class="relative overflow-hidden border-b border-line">
        <div class="absolute inset-0 bg-grid opacity-[0.55]"></div>
        <div class="absolute inset-x-0 top-0 h-[420px] hero-glow"></div>
        <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-bg to-transparent"></div>

        <div class="relative mx-auto max-w-7xl px-4 pb-20 pt-20 sm:px-6 sm:pt-28 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-line bg-surface/70 px-3 py-1 text-xs font-medium text-muted backdrop-blur">
                    <span class="h-1.5 w-1.5 rounded-full bg-crimson-500"></span>
                    CS2 · Dota 2 · обновляется в реальном времени
                </span>

                <h1 class="mt-6 text-balance text-4xl font-bold tracking-tight text-ink sm:text-6xl">
                    Аналитика киберспортивных
                    <span class="bg-gradient-to-r from-crimson-400 to-crimson-600 bg-clip-text text-transparent">матчей</span>
                </h1>

                <p class="mx-auto mt-5 max-w-xl text-balance text-lg text-muted">
                    Расписание, результаты и глубокая статистика команд и игроков
                    Counter-Strike 2 и Dota 2 — в одном минималистичном интерфейсе.
                </p>

                <div class="mt-9 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('analytics') }}"
                       class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-crimson-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-crimson-950/50 transition-colors hover:bg-crimson-400 sm:w-auto">
                        Открыть аналитику
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('matches.index') }}"
                       class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-line bg-surface px-6 py-3 text-sm font-semibold text-ink transition-colors hover:border-line-2 sm:w-auto">
                        Смотреть матчи
                    </a>
                </div>
            </div>

            {{-- Stat band --}}
            <div class="mx-auto mt-16 grid max-w-3xl grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ([
                    ['Матчей', $stats['matches']],
                    ['Команд', $stats['teams']],
                    ['Игроков', $stats['players']],
                    ['В эфире', $stats['live']],
                ] as [$label, $value])
                    <div class="rounded-2xl border border-line bg-surface/70 p-4 text-center backdrop-blur">
                        <div class="font-mono text-3xl font-bold text-ink">{{ $value }}</div>
                        <div class="mt-1 text-xs uppercase tracking-wider text-faint">{{ $label }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ───────────────────────── Live now ───────────────────────── --}}
    @if ($live->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <x-section-heading title="Сейчас в эфире" eyebrow="Live" :href="route('matches.index', ['status' => 'upcoming'])" />
            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                @foreach ($live as $match)
                    <x-match-card :match="$match" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ──────────────── Upcoming + Leaderboard ──────────────── --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <x-section-heading title="Ближайшие матчи" eyebrow="Расписание" :href="route('matches.index')" />
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @forelse ($upcoming as $match)
                        <x-match-card :match="$match" />
                    @empty
                        <p class="text-sm text-faint">Нет запланированных матчей.</p>
                    @endforelse
                </div>
            </div>

            <div>
                <x-section-heading title="Топ команд" eyebrow="Рейтинг" :href="route('teams.index')" />
                <x-ui.card class="mt-6" padding="p-2">
                    <ol>
                        @foreach ($topTeams as $i => $team)
                            <a href="{{ route('teams.show', $team) }}"
                               class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition-colors hover:bg-surface-2">
                                <span class="w-5 text-center font-mono text-sm font-bold {{ $i < 3 ? 'text-crimson-500' : 'text-faint' }}">{{ $i + 1 }}</span>
                                <x-team-logo :team="$team" size="sm" />
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-semibold text-ink">{{ $team->name }}</div>
                                    <div class="flex items-center gap-1.5 text-xs text-faint">
                                        <x-game-badge :game="$team->game" />
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-mono text-sm font-bold text-ink">{{ rtrim(rtrim(number_format($team->win_rate, 1), '0'), '.') }}%</div>
                                    <div class="text-[10px] text-faint">{{ $team->wins }}-{{ $team->losses }}</div>
                                </div>
                            </a>
                        @endforeach
                    </ol>
                </x-ui.card>
            </div>
        </div>
    </section>

    {{-- ───────────────────────── Results ───────────────────────── --}}
    @if ($results->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <x-section-heading title="Последние результаты" eyebrow="Завершено" :href="route('matches.index', ['status' => 'results'])" />
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($results as $match)
                    <x-match-card :match="$match" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- ───────────────────────── Games ───────────────────────── --}}
    <section class="border-t border-line bg-surface/30">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-5 md:grid-cols-2">
                @foreach ($games as $game)
                    <a href="{{ route('matches.index', ['game' => $game->slug]) }}"
                       class="group relative overflow-hidden rounded-2xl border border-line bg-surface p-7 card-hover">
                        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full opacity-20 blur-2xl transition-opacity group-hover:opacity-40"
                             style="background: {{ $game->accent }}"></div>
                        <div class="relative">
                            <span class="inline-flex items-center gap-2 rounded-lg border border-line px-2.5 py-1 text-xs font-semibold uppercase tracking-wider text-ink">
                                <span class="h-2 w-2 rounded-[3px]" style="background: {{ $game->accent }}"></span>
                                {{ $game->short_name }}
                            </span>
                            <h3 class="mt-4 text-2xl font-bold text-ink">{{ $game->name }}</h3>
                            <p class="mt-1 text-sm text-muted">{{ $game->tagline }}</p>
                            <div class="mt-6 inline-flex items-center gap-1 text-sm font-medium text-crimson-400">
                                Матчи и статистика
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.app>

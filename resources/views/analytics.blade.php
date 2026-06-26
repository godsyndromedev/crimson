<x-layouts.app title="Аналитика">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Header + game switch --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-crimson-500">Дашборд</p>
                <h1 class="text-3xl font-bold text-ink">Аналитика — {{ $game->short_name }}</h1>
            </div>

            <div class="inline-flex rounded-xl border border-line bg-surface p-1">
                @foreach ($games as $g)
                    <a href="{{ route('analytics', ['game' => $g->slug]) }}"
                       @class([
                           'inline-flex items-center gap-1.5 rounded-lg px-4 py-1.5 text-sm font-medium transition-colors',
                           'bg-crimson-500 text-white' => $gameSlug === $g->slug,
                           'text-muted hover:text-ink' => $gameSlug !== $g->slug,
                       ])>
                        <span class="h-2 w-2 rounded-[3px]" style="background: {{ $gameSlug === $g->slug ? '#fff' : $g->accent }}"></span>
                        {{ $g->short_name }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- KPIs --}}
        <div class="mt-8 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <x-ui.stat label="Матчей сыграно" :value="$kpis['matches']" accent />
            <x-ui.stat label="Команд в базе" :value="$kpis['teams']" />
            <x-ui.stat label="Сейчас в эфире" :value="$kpis['live']" :sub="$kpis['live'] ? 'live' : null" :trend="$kpis['live'] ? 'up' : null" />
            <x-ui.stat label="Анонсировано" :value="$kpis['upcoming']" />
        </div>

        {{-- Charts --}}
        <div class="mt-6 grid gap-4 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <x-ui.chart title="Активность матчей" sub="Сыграно за последние 14 дней" :options="$areaChart" />
            </div>

            <div class="lg:col-span-1">
                <x-ui.chart :title="$pickTitle" :sub="$pickSub" :options="$donut" />
            </div>

            <div class="lg:col-span-2">
                <x-ui.chart title="Рейтинг команд по win rate" sub="Топ-8 команд, %" :options="$barChart" />
            </div>

            {{-- Top players --}}
            <div class="lg:col-span-1">
                <x-ui.card padding="p-0" class="overflow-hidden">
                    <div class="border-b border-line px-5 py-4">
                        <h3 class="font-semibold text-ink">Лучшие игроки</h3>
                        <p class="mt-0.5 text-xs text-faint">{{ $isCs2 ? 'По рейтингу' : 'По GPM' }}</p>
                    </div>
                    <ol>
                        @foreach ($topPlayers as $i => $player)
                            <li class="flex items-center gap-3 border-b border-line/50 px-5 py-3 last:border-0">
                                <span class="w-4 text-center font-mono text-xs font-bold {{ $i < 3 ? 'text-crimson-500' : 'text-faint' }}">{{ $i + 1 }}</span>
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-semibold text-ink">{{ $player->nickname }}</div>
                                    <div class="truncate text-xs text-faint">{{ $player->team?->name }}</div>
                                </div>
                                <span class="font-mono text-sm font-bold text-ink">{{ $isCs2 ? number_format($player->rating ?? 0, 2) : $player->gpm }}</span>
                            </li>
                        @endforeach
                    </ol>
                </x-ui.card>
            </div>
        </div>

        <p class="mt-6 text-xs text-faint">
            Данные демонстрационные (сид). Подключите API-ключи в <code class="rounded bg-surface-2 px-1.5 py-0.5 text-crimson-300">.env</code>, чтобы загрузить реальные матчи — см. README.
        </p>
    </div>
</x-layouts.app>

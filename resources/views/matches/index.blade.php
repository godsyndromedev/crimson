<x-layouts.app title="Матчи">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">

        {{-- Page header --}}
        <div class="flex flex-col gap-1">
            <p class="text-xs font-semibold uppercase tracking-wider text-crimson-500">Расписание и результаты</p>
            <h1 class="text-3xl font-bold text-ink">Матчи</h1>
        </div>

        {{-- Filters --}}
        <div class="mt-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            {{-- Status tabs --}}
            <div class="inline-flex rounded-xl border border-line bg-surface p-1">
                @foreach (['upcoming' => 'Предстоящие', 'results' => 'Результаты'] as $value => $label)
                    <a href="{{ request()->fullUrlWithQuery(['status' => $value, 'page' => null]) }}"
                       @class([
                           'rounded-lg px-4 py-1.5 text-sm font-medium transition-colors',
                           'bg-crimson-500 text-white' => $tab === $value,
                           'text-muted hover:text-ink' => $tab !== $value,
                       ])>{{ $label }}</a>
                @endforeach
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                {{-- Game pills --}}
                <div class="flex flex-wrap gap-2">
                    <a href="{{ request()->fullUrlWithQuery(['game' => null, 'page' => null]) }}"
                       @class(['rounded-lg border px-3 py-1.5 text-sm font-medium transition-colors',
                           'border-line-2 bg-surface-2 text-ink' => ! $gameSlug,
                           'border-line text-muted hover:text-ink' => $gameSlug])>Все</a>
                    @foreach ($games as $game)
                        <a href="{{ request()->fullUrlWithQuery(['game' => $game->slug, 'page' => null]) }}"
                           @class(['inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-sm font-medium transition-colors',
                               'border-line-2 bg-surface-2 text-ink' => $gameSlug === $game->slug,
                               'border-line text-muted hover:text-ink' => $gameSlug !== $game->slug])>
                            <span class="h-2 w-2 rounded-[3px]" style="background: {{ $game->accent }}"></span>
                            {{ $game->short_name }}
                        </a>
                    @endforeach
                </div>

                {{-- Search --}}
                <form method="GET" class="relative">
                    <input type="hidden" name="status" value="{{ $tab }}">
                    @if ($gameSlug)<input type="hidden" name="game" value="{{ $gameSlug }}">@endif
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-faint" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3-3"/></svg>
                    <input name="q" value="{{ $q }}" placeholder="Поиск команды…"
                           class="w-full rounded-lg border border-line bg-surface py-2 pl-9 pr-3 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600 sm:w-56">
                </form>
            </div>
        </div>

        {{-- Match grid --}}
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($matches as $match)
                <x-match-card :match="$match" />
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-line bg-surface/40 py-16 text-center">
                    <p class="text-sm text-muted">Матчи не найдены.</p>
                    <a href="{{ route('matches.index') }}" class="mt-2 inline-block text-sm font-medium text-crimson-400 hover:text-crimson-300">Сбросить фильтры</a>
                </div>
            @endforelse
        </div>

        <x-ui.pager :paginator="$matches" />
    </div>
</x-layouts.app>

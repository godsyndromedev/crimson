<x-layouts.app title="Профиль">
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">

        @if (session('status'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="mb-6 flex items-center gap-2 rounded-xl border border-crimson-700/50 bg-crimson-950 px-4 py-3 text-sm text-crimson-300">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                {{ session('status') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="flex items-center gap-5">
            <span class="grid h-16 w-16 place-items-center rounded-2xl text-xl font-bold text-white" style="background: {{ $user->avatar_color }}">
                {{ $user->initials }}
            </span>
            <div>
                <h1 class="text-2xl font-bold text-ink">{{ $user->name }}</h1>
                <p class="text-sm text-faint">{{ $user->email }}</p>
                @if ($user->favoriteGame)
                    <div class="mt-1"><x-game-badge :game="$user->favoriteGame" /></div>
                @endif
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-5">
            {{-- Settings --}}
            <div class="lg:col-span-3">
                <x-ui.card>
                    <h2 class="text-lg font-bold text-ink">Настройки профиля</h2>
                    <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-ink">Имя</label>
                                <input name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                                @error('name')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-ink">E-mail</label>
                                <input name="email" type="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                                @error('email')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-ink">О себе</label>
                            <textarea name="bio" rows="2" maxlength="280" placeholder="Пара слов о себе…"
                                      class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">{{ old('bio', $user->bio) }}</textarea>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-ink">Любимая игра</label>
                                <select name="favorite_game_id"
                                        class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                                    <option value="">— не выбрано —</option>
                                    @foreach ($games as $game)
                                        <option value="{{ $game->id }}" @selected(old('favorite_game_id', $user->favorite_game_id) == $game->id)>{{ $game->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-ink">Цвет аватара</label>
                                <input name="avatar_color" type="color" value="{{ old('avatar_color', $user->avatar_color) }}"
                                       class="h-[42px] w-full cursor-pointer rounded-lg border border-line bg-surface px-2">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-ink">Steam ID</label>
                                <input name="steam_id" value="{{ old('steam_id', $user->steam_id) }}" placeholder="7656119…"
                                       class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-ink">Dota Account ID</label>
                                <input name="dota_account_id" value="{{ old('dota_account_id', $user->dota_account_id) }}" placeholder="напр. 321580662"
                                       class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                            </div>
                        </div>

                        <button type="submit" class="rounded-xl bg-crimson-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-crimson-950/40 transition-colors hover:bg-crimson-400">
                            Сохранить
                        </button>
                    </form>
                </x-ui.card>
            </div>

            {{-- Sidebar: favourites --}}
            <div class="space-y-6 lg:col-span-2">
                <x-ui.card>
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-faint">Избранные команды</h2>
                    @if ($user->favoriteTeams->isNotEmpty())
                        <div class="mt-3 space-y-1">
                            @foreach ($user->favoriteTeams as $team)
                                <div class="flex items-center gap-3 rounded-xl px-2 py-1.5 hover:bg-surface-2">
                                    <x-team-logo :team="$team" size="sm" />
                                    <a href="{{ route('teams.show', $team) }}" class="min-w-0 flex-1 truncate text-sm font-medium text-ink hover:text-crimson-300">{{ $team->name }}</a>
                                    <form method="POST" action="{{ route('teams.favorite', $team) }}">
                                        @csrf
                                        <button class="grid h-7 w-7 place-items-center rounded-md text-faint transition-colors hover:bg-crimson-950 hover:text-crimson-300" title="Убрать">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-3 text-sm text-faint">Пока пусто. Добавьте команды ниже или со страницы команды.</p>
                    @endif

                    <div class="mt-4 border-t border-line pt-4">
                        <p class="mb-2 text-xs font-medium uppercase tracking-wider text-faint">Добавить</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($suggestedTeams as $team)
                                @continue($user->favoriteTeams->contains($team->id))
                                <form method="POST" action="{{ route('teams.favorite', $team) }}">
                                    @csrf
                                    <button class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs font-medium text-muted transition-colors hover:border-line-2 hover:text-ink">
                                        <span class="text-crimson-500">+</span> {{ $team->initials }}
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>
                </x-ui.card>

                @if ($upcoming->isNotEmpty())
                    <x-ui.card>
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-faint">Матчи избранных</h2>
                        <div class="mt-3 space-y-2">
                            @foreach ($upcoming as $m)
                                <a href="{{ route('matches.show', $m) }}" class="block rounded-xl border border-line p-3 text-sm hover:border-line-2">
                                    <div class="flex items-center justify-between text-xs text-faint">
                                        <x-game-badge :game="$m->game" />
                                        <span>{{ $m->begin_at?->format('d.m · H:i') }}</span>
                                    </div>
                                    <div class="mt-1.5 font-medium text-ink">{{ $m->teamA?->name }} <span class="text-faint">vs</span> {{ $m->teamB?->name }}</div>
                                </a>
                            @endforeach
                        </div>
                    </x-ui.card>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>

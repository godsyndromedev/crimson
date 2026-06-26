<x-layouts.app title="Регистрация">
    <div class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-md flex-col justify-center px-4 py-12">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-ink">Создать аккаунт</h1>
            <p class="mt-1.5 text-sm text-muted">Сохраняйте любимые команды и личную аналитику.</p>
        </div>

        <x-ui.card class="mt-8">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-ink">Имя</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                           class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                    @error('name')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-ink">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                    @error('email')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="favorite_game_id" class="mb-1.5 block text-sm font-medium text-ink">Любимая игра <span class="text-faint">(необязательно)</span></label>
                    <select id="favorite_game_id" name="favorite_game_id"
                            class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                        <option value="">— не выбрано —</option>
                        @foreach ($games as $game)
                            <option value="{{ $game->id }}" @selected(old('favorite_game_id') == $game->id)>{{ $game->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Пароль</label>
                    <input id="password" name="password" type="password" required
                           class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                    @error('password')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-ink">Повторите пароль</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                </div>

                <button type="submit" class="w-full rounded-xl bg-crimson-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-crimson-950/40 transition-colors hover:bg-crimson-400">
                    Зарегистрироваться
                </button>
            </form>
        </x-ui.card>

        <p class="mt-6 text-center text-sm text-muted">
            Уже есть аккаунт?
            <a href="{{ route('login') }}" class="font-medium text-crimson-400 hover:text-crimson-300">Войти</a>
        </p>
    </div>
</x-layouts.app>

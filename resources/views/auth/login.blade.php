<x-layouts.app title="Вход">
    <div class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-md flex-col justify-center px-4 py-12">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-ink">С возвращением</h1>
            <p class="mt-1.5 text-sm text-muted">Войдите, чтобы следить за командами и аналитикой.</p>
        </div>

        <x-ui.card class="mt-8">
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-ink">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                    @error('email')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Пароль</label>
                    <input id="password" name="password" type="password" required
                           class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-faint focus:border-crimson-600 focus:outline-none focus:ring-1 focus:ring-crimson-600">
                    @error('password')<p class="mt-1.5 text-xs text-loss">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-line bg-surface text-crimson-500 focus:ring-crimson-600">
                    Запомнить меня
                </label>

                <button type="submit" class="w-full rounded-xl bg-crimson-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-crimson-950/40 transition-colors hover:bg-crimson-400">
                    Войти
                </button>
            </form>
        </x-ui.card>

        <p class="mt-6 text-center text-sm text-muted">
            Нет аккаунта?
            <a href="{{ route('register') }}" class="font-medium text-crimson-400 hover:text-crimson-300">Зарегистрироваться</a>
        </p>

        <div class="mt-4 rounded-xl border border-line bg-surface/50 p-3 text-center text-xs text-faint">
            Демо-доступ: <span class="font-mono text-muted">demo@crimson.gg</span> / <span class="font-mono text-muted">password</span>
        </div>
    </div>
</x-layouts.app>

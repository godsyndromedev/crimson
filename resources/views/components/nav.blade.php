@php
    $links = [
        ['route' => 'home', 'label' => 'Главная', 'match' => 'home'],
        ['route' => 'matches.index', 'label' => 'Матчи', 'match' => 'matches.*'],
        ['route' => 'analytics', 'label' => 'Аналитика', 'match' => 'analytics'],
        ['route' => 'teams.index', 'label' => 'Команды', 'match' => 'teams.*'],
    ];
@endphp

<header
    x-data="{ open: false }"
    class="sticky top-0 z-50 border-b border-line/80 bg-bg/80 backdrop-blur-xl"
>
    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-8">
            <x-brand />

            <div class="hidden items-center gap-1 md:flex">
                @foreach ($links as $link)
                    <a
                        href="{{ route($link['route']) }}"
                        @class([
                            'rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                            'text-ink bg-surface' => request()->routeIs($link['match']),
                            'text-muted hover:text-ink hover:bg-surface/60' => ! request()->routeIs($link['match']),
                        ])
                    >{{ $link['label'] }}</a>
                @endforeach
            </div>
        </div>

        <div class="hidden items-center gap-3 md:flex">
            @auth
                <div x-data="{ menu: false }" class="relative">
                    <button
                        @click="menu = !menu" @click.outside="menu = false"
                        class="flex items-center gap-2 rounded-lg py-1.5 pl-1.5 pr-2.5 transition-colors hover:bg-surface"
                    >
                        <span class="grid h-7 w-7 place-items-center rounded-md text-xs font-bold text-white"
                              style="background: {{ auth()->user()->avatar_color ?? '#e11d2e' }}">
                            {{ auth()->user()->initials }}
                        </span>
                        <span class="text-sm font-medium text-ink">{{ auth()->user()->name }}</span>
                    </button>
                    <div
                        x-show="menu" x-cloak x-transition.origin.top.right
                        class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-line bg-surface-2 p-1.5 shadow-2xl shadow-black/40"
                    >
                        <a href="{{ route('profile') }}" class="block rounded-lg px-3 py-2 text-sm text-muted transition-colors hover:bg-surface hover:text-ink">Профиль</a>
                        <a href="{{ route('analytics') }}" class="block rounded-lg px-3 py-2 text-sm text-muted transition-colors hover:bg-surface hover:text-ink">Моя аналитика</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-muted transition-colors hover:bg-crimson-950 hover:text-crimson-300">Выйти</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition-colors hover:text-ink">Войти</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-crimson-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-crimson-950/50 transition-colors hover:bg-crimson-400">Регистрация</a>
            @endauth
        </div>

        <!-- Mobile toggle -->
        <button @click="open = !open" class="grid h-10 w-10 place-items-center rounded-lg text-muted hover:bg-surface md:hidden" aria-label="Меню">
            <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-show="open" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </nav>

    <!-- Mobile menu -->
    <div x-show="open" x-cloak x-transition class="border-t border-line md:hidden">
        <div class="space-y-1 px-4 py-4">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}"
                   @class([
                       'block rounded-lg px-3 py-2.5 text-sm font-medium',
                       'bg-surface text-ink' => request()->routeIs($link['match']),
                       'text-muted hover:bg-surface/60 hover:text-ink' => ! request()->routeIs($link['match']),
                   ])>{{ $link['label'] }}</a>
            @endforeach

            <div class="mt-3 border-t border-line pt-3">
                @auth
                    <a href="{{ route('profile') }}" class="block rounded-lg px-3 py-2.5 text-sm text-muted hover:text-ink">Профиль</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-lg px-3 py-2.5 text-left text-sm text-crimson-300">Выйти</button>
                    </form>
                @else
                    <div class="flex gap-2">
                        <a href="{{ route('login') }}" class="flex-1 rounded-lg border border-line px-3 py-2.5 text-center text-sm font-medium text-ink">Войти</a>
                        <a href="{{ route('register') }}" class="flex-1 rounded-lg bg-crimson-500 px-3 py-2.5 text-center text-sm font-semibold text-white">Регистрация</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>

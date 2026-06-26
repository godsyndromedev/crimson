<footer class="border-t border-line/80 bg-bg">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
            <div class="max-w-sm">
                <x-brand />
                <p class="mt-3 text-sm text-faint">
                    Аналитика киберспортивных матчей — Counter-Strike 2 и Dota 2.
                    Расписание, результаты и статистика в одном месте.
                </p>
            </div>

            <div class="flex flex-wrap gap-x-8 gap-y-3 text-sm">
                <a href="{{ route('matches.index') }}" class="text-muted transition-colors hover:text-ink">Матчи</a>
                <a href="{{ route('analytics') }}" class="text-muted transition-colors hover:text-ink">Аналитика</a>
                <a href="{{ route('teams.index') }}" class="text-muted transition-colors hover:text-ink">Команды</a>
            </div>
        </div>

        <div class="mt-8 flex flex-col items-start justify-between gap-3 border-t border-line/60 pt-6 text-xs text-faint sm:flex-row sm:items-center">
            <p>© {{ date('Y') }} CRIMSON. Учебный проект.</p>
            <p>Источники данных: PandaScore · OpenDota · STRATZ</p>
        </div>
    </div>
</footer>

@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="mt-8 flex items-center justify-between border-t border-line pt-5 text-sm">
        <p class="text-faint">Страница {{ $paginator->currentPage() }} из {{ $paginator->lastPage() }}</p>

        <div class="flex gap-2">
            @if ($paginator->previousPageUrl())
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded-lg border border-line bg-surface px-3 py-1.5 font-medium text-ink transition-colors hover:border-line-2">← Назад</a>
            @else
                <span class="cursor-not-allowed rounded-lg border border-line/60 px-3 py-1.5 text-faint">← Назад</span>
            @endif

            @if ($paginator->nextPageUrl())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded-lg border border-line bg-surface px-3 py-1.5 font-medium text-ink transition-colors hover:border-line-2">Вперёд →</a>
            @else
                <span class="cursor-not-allowed rounded-lg border border-line/60 px-3 py-1.5 text-faint">Вперёд →</span>
            @endif
        </div>
    </nav>
@endif

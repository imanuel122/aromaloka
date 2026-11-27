@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-center gap-1.5" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="rounded-lg px-3.5 py-2 text-sm text-gray-300" aria-hidden="true">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya"
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition hover:bg-gray-100">‹</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-sm text-muted">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page"
                            class="rounded-lg bg-brand-dark px-3.5 py-2 text-sm font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                            class="rounded-lg px-3.5 py-2 text-sm font-medium transition hover:bg-gray-100">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya"
                class="rounded-lg px-3.5 py-2 text-sm font-medium transition hover:bg-gray-100">›</a>
        @else
            <span class="rounded-lg px-3.5 py-2 text-sm text-gray-300" aria-hidden="true">›</span>
        @endif
    </nav>
@endif

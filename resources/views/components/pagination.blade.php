@if ($paginator->hasPages())
    <nav aria-label="الصفحات" class="mt-8 flex items-center justify-center gap-4">
        @if (! $paginator->onFirstPage())<a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn">السابق</a>@endif
        <span class="text-sm text-muted">صفحة {{ $paginator->currentPage() }} من {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn">التالي</a>@endif
    </nav>
@endif

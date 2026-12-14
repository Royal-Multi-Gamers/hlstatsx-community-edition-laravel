@props(['paginator'])

@if($paginator->hasPages())
    <nav class="hlx-pagination" aria-label="{{ __('Page navigation') }}">
        @if($paginator->onFirstPage())
            <span class="hlx-page-link is-disabled" aria-hidden="true">&laquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="hlx-page-link" rel="prev" aria-label="{{ __('Previous') }}">&laquo;</a>
        @endif

        @foreach($paginator->getUrlRange(max(1, $paginator->currentPage() - 3), min($paginator->lastPage(), $paginator->currentPage() + 3)) as $page => $url)
            @if($page == $paginator->currentPage())
                <span class="hlx-page-link active" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="hlx-page-link">{{ $page }}</a>
            @endif
        @endforeach

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="hlx-page-link" rel="next" aria-label="{{ __('Next') }}">&raquo;</a>
        @else
            <span class="hlx-page-link is-disabled" aria-hidden="true">&raquo;</span>
        @endif

        <span class="hlx-pagination__summary">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} / {{ format_number($paginator->total()) }}
        </span>
    </nav>
@endif

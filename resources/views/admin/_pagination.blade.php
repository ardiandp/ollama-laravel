@if (isset($paginator) && $paginator->hasPages())
    <div class="pagination">
        @if ($paginator->onFirstPage())
            <span class="page disabled">&laquo;</span>
        @else
            <a class="page" href="{{ $paginator->url(1) }}" rel="prev">&laquo;</a>
        @endif

        @for ($i = 1; $i <= $paginator->lastPage(); $i++)
            @if ($i === $paginator->currentPage())
                <span class="page active">{{ $i }}</span>
            @else
                <a class="page" href="{{ $paginator->url($i) }}">{{ $i }}</a>
            @endif
        @endfor

        @if ($paginator->hasMorePages())
            <a class="page" href="{{ $paginator->url($paginator->currentPage() + 1) }}" rel="next">&raquo;</a>
        @else
            <span class="page disabled">&raquo;</span>
        @endif
    </div>
@endif
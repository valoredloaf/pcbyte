@if ($paginator->hasPages())
    <div class="pager">
        @if ($paginator->onFirstPage())
            <span class="btn-sm ghost" style="opacity:.5">Previous</span>
        @else
            <a class="btn-sm ghost" href="{{ $paginator->previousPageUrl() }}">Previous</a>
        @endif
        <span class="small">&nbsp; Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }} &nbsp;</span>
        @if ($paginator->hasMorePages())
            <a class="btn-sm ghost" href="{{ $paginator->nextPageUrl() }}">Next</a>
        @else
            <span class="btn-sm ghost" style="opacity:.5">Next</span>
        @endif
    </div>
@endif
<div class="admin-list-pagination">
    <span class="small text-muted {{ $items->hasPages() ? 'd-sm-none' : '' }}">
        @if ($items->total())
            Showing {{ $items->firstItem() }}–{{ $items->lastItem() }} of {{ $items->total() }}
        @else
            0 results
        @endif
    </span>
    {{ $items->onEachSide(1)->links('pagination::bootstrap-5') }}
</div>

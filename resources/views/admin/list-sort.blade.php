@php
    $active = ($filters['sort'] ?? 'menu_order') === $column;
    $direction = $filters['direction'] ?? 'asc';
    $nextDirection = $active && $direction === 'asc' ? 'desc' : 'asc';
@endphp
<th scope="col" @if ($active) aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}" @endif>
    <a class="admin-list-sort" href="{{ route($listRoute, [...$filters, 'sort' => $column, 'direction' => $nextDirection]) }}">
        {{ $label }} <span aria-hidden="true">{{ $active ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
    </a>
</th>

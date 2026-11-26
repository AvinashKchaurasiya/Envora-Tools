<form class="admin-list-filters card settings-section mb-3" method="get" action="{{ route($listRoute) }}" aria-label="List filters">
    @foreach (['sort', 'direction'] as $field)
        @if (isset($filters[$field]))
            <input type="hidden" name="{{ $field }}" value="{{ $filters[$field] }}">
        @endif
    @endforeach
    <label class="admin-list-search">Search
        <input type="search" name="q" class="form-control" value="{{ $filters['q'] ?? '' }}" maxlength="120" placeholder="Name or slug">
    </label>
    @foreach ($selectFilters as $field => [$label, $options])
        <label>{{ $label }}
            <select name="{{ $field }}" class="form-select">
                <option value="">All</option>
                @foreach ($options as $value => $caption)
                    <option value="{{ $value }}" @selected(isset($filters[$field]) && (string) $filters[$field] === (string) $value)>{{ $caption }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
    <label>Rows per page
        <select name="per_page" class="form-select">
            @foreach ([10, 25, 50] as $size)
                <option value="{{ $size }}" @selected((int) ($filters['per_page'] ?? 10) === $size)>{{ $size }}</option>
            @endforeach
        </select>
    </label>
    <div class="admin-list-filter-actions">
        <button class="btn btn-primary" type="submit">Apply filters</button>
        <a class="btn btn-light" href="{{ route($listRoute) }}">Reset</a>
    </div>
</form>

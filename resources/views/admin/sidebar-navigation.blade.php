<nav class="admin-nav" aria-label="Admin navigation">
    @foreach (collect(config('admin.sidebar'))->except('sign_out')->groupBy('group', preserveKeys: true) as $group => $items)
        <span class="admin-nav-label">{{ $group }}</span>
        @foreach ($items as $key => $item)
            @php($active = isset($item['active']) && request()->routeIs($item['active']))
            <a @class(['active' => $active]) href="{{ route($item['route']) }}" data-sidebar-menu="{{ $key }}"
                @if ($active) aria-current="true" @endif
                @if ($item['confirm_edit'] ?? false) data-confirm-edit @endif
                @if ($item['new_tab'] ?? false) target="_blank" rel="noopener" @endif>
                @include('admin.sidebar-icon', ['menuKey' => $key, 'menuItem' => $item])
                {{ $item['label'] }}
            </a>
        @endforeach
    @endforeach
</nav>

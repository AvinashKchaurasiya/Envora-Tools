@extends('admin.layouts.app')
@section('title', 'Tools') @section('page_heading', 'Tools')
@section('content_class', 'admin-content-wide')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 mb-1">Manage tools</h1>
            <p class="text-muted mb-0">Publishing, homepage visibility, ordering and SEO.</p>
        </div><a class="btn btn-primary" href="{{ route('admin.tools.create') }}">Add tool</a>
    </div>
    @php($listRoute = 'admin.tools.index')
    @include('admin.list-filters', ['selectFilters' => [
        'category' => ['Category', $categoryOptions],
        'status' => ['Status', [1 => 'Published', 0 => 'Hidden']],
        'featured' => ['Featured', [1 => 'Yes', 0 => 'No']],
    ]])
    <div class="card settings-section">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        @include('admin.list-sort', ['column' => 'name', 'label' => 'Tool'])
                        @include('admin.list-sort', ['column' => 'category', 'label' => 'Category'])
                        @include('admin.list-sort', ['column' => 'menu_order', 'label' => 'Order'])
                        @include('admin.list-sort', ['column' => 'is_featured', 'label' => 'Featured'])
                        @include('admin.list-sort', ['column' => 'is_active', 'label' => 'Status'])
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>@forelse($tools as $tool)
                    <tr>
                        <td><strong>{{ $tool->name }}</strong>
                            <div class="small text-muted">/tools/{{ $tool->slug }}</div>
                        </td>
                        <td>{{ $tool->category->name }}</td>
                        <td>{{ $tool->menu_order }}</td>
                        <td>{{ $tool->is_featured ? 'Yes' : 'No' }}</td>
                        <td><span
                                class="badge {{ $tool->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $tool->is_active ? 'Published' : 'Hidden' }}</span>
                        </td>
                        <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary"
                                data-confirm-edit href="{{ route('admin.tools.edit', $tool) }}">Edit</a>
                            <form class="d-inline" method="post" action="{{ route('admin.tools.destroy', $tool) }}"
                                data-confirm-delete="Delete this tool?" onsubmit="return confirm('Delete this tool?')">@csrf @method('DELETE')<button
                                    class="btn btn-sm btn-outline-danger">Delete</button></form>
                        </td>
                </tr>@empty<tr>
                        <td colspan="6" class="text-center py-5 text-muted">No tools match this list.</td>
                    </tr>@endforelse
                </tbody>
            </table>
        </div>
        @include('admin.list-pagination', ['items' => $tools])
    </div>
@endsection

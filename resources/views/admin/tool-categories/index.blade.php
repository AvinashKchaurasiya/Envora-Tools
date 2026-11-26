@extends('admin.layouts.app')
@section('title', 'Tool Categories')
@section('page_heading', 'Tool Categories')
@section('content_class', 'admin-content-wide')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 mb-1">Tool categories</h1>
            <p class="text-muted mb-0">Control category-wise menu groups and visibility.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.tool-categories.create') }}">Add category</a>
    </div>

    @php($listRoute = 'admin.tool-categories.index')
    @include('admin.list-filters', ['selectFilters' => [
        'status' => ['Status', [1 => 'Active', 0 => 'Hidden']],
        'menu' => ['Menu', [1 => 'Shown', 0 => 'Hidden']],
    ]])

    <div class="card settings-section">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        @include('admin.list-sort', ['column' => 'name', 'label' => 'Name'])
                        @include('admin.list-sort', ['column' => 'tools_count', 'label' => 'Tools'])
                        @include('admin.list-sort', ['column' => 'menu_order', 'label' => 'Order'])
                        @include('admin.list-sort', ['column' => 'is_active', 'label' => 'Status'])
                        @include('admin.list-sort', ['column' => 'show_in_menu', 'label' => 'Menu'])
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td><strong>{{ $category->name }}</strong><div class="small text-muted">/{{ $category->slug }}</div></td>
                            <td>{{ $category->tools_count }}</td>
                            <td>{{ $category->menu_order }}</td>
                            <td><span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $category->is_active ? 'Active' : 'Hidden' }}</span></td>
                            <td>{{ $category->show_in_menu ? 'Shown' : 'Hidden' }}</td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" data-confirm-edit href="{{ route('admin.tool-categories.edit', $category) }}">Edit</a>
                                <form class="d-inline" method="post" action="{{ route('admin.tool-categories.destroy', $category) }}"
                                    data-confirm-delete="Delete this category and all its tools?" onsubmit="return confirm('Delete this category and all its tools?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">No categories match this list.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('admin.list-pagination', ['items' => $categories])
    </div>
@endsection

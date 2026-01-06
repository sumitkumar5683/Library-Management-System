@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <div class="card-header"
        style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
        <div></div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Add New Category
        </a>
    </div>

    <!-- Search -->
    <div class="filter-bar">
        <form action="{{ route('categories.index') }}" method="GET" class="search-box" style="flex: 1;">
            <input type="text" name="search" class="form-control" placeholder="Search categories..."
                value="{{ request('search') }}">
            <i class="fas fa-search"></i>
        </form>
    </div>

    <!-- Categories Table -->
    <div class="card">
        @if($categories->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Books</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div
                                            style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-layer-group" style="color: white;"></i>
                                        </div>
                                        <div>
                                            <span style="font-weight: 600;">{{ $category->name }}</span>
                                            @if($category->description)
                                                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px;">
                                                    {{ Str::limit($category->description, 50) }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td><code
                                        style="background: var(--bg-darker); padding: 4px 8px; border-radius: 6px;">{{ $category->slug }}</code>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $category->books_count }} books</span>
                                </td>
                                <td>
                                    @if($category->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('categories.show', $category) }}" class="action-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('categories.edit', $category) }}" class="action-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($category->books_count == 0)
                                            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                                style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $categories->appends(request()->query())->links('pagination.custom') }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-layer-group"></i>
                <h3>No Categories Found</h3>
                <p>There are no categories yet.</p>
                <a href="{{ route('categories.create') }}" class="btn btn-primary">Add First Category</a>
            </div>
        @endif
    </div>
@endsection
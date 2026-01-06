@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <div class="card-header"
        style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
        <div></div>
        <a href="{{ route('books.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Add New Book
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-bar">
        <div class="search-box">
            <input type="text" class="form-control" id="searchInput" placeholder="Search books by title, author, or ISBN..."
                value="{{ request('search') }}">
            <i class="fas fa-search"></i>
        </div>

        <select class="form-control" style="width: auto; min-width: 180px;" id="categoryFilter">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select class="form-control" style="width: auto; min-width: 150px;" id="statusFilter">
            <option value="">All Status</option>
            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
            <option value="unavailable" {{ request('status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
        </select>
    </div>

    <!-- Books Grid -->
    @if($books->count() > 0)
        <div class="book-grid">
            @foreach($books as $book)
                <div class="book-card">
                    <div class="book-cover">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                        @else
                            <i class="fas fa-book"></i>
                        @endif
                    </div>
                    <div class="book-info">
                        <h3 class="book-title">{{ $book->title }}</h3>
                        <p class="book-author">by {{ $book->author }}</p>
                        <div class="book-meta">
                            @if($book->available_copies > 0)
                                <span class="badge badge-success">
                                    {{ $book->available_copies }}/{{ $book->total_copies }} Available
                                </span>
                            @else
                                <span class="badge badge-danger">Unavailable</span>
                            @endif
                            <div class="actions">
                                <a href="{{ route('books.show', $book) }}" class="action-btn" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('books.edit', $book) }}" class="action-btn" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination">
            {{ $books->appends(request()->query())->links('pagination.custom') }}
        </div>
    @else
        <div class="card">
            <div class="empty-state">
                <i class="fas fa-book"></i>
                <h3>No Books Found</h3>
                <p>There are no books matching your criteria.</p>
                <a href="{{ route('books.create') }}" class="btn btn-primary">Add First Book</a>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const statusFilter = document.getElementById('statusFilter');

            let searchTimeout;

            function applyFilters() {
                const params = new URLSearchParams();

                if (searchInput.value) params.set('search', searchInput.value);
                if (categoryFilter.value) params.set('category', categoryFilter.value);
                if (statusFilter.value) params.set('status', statusFilter.value);

                window.location.href = '{{ route("books.index") }}?' + params.toString();
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(applyFilters, 500);
            });

            categoryFilter.addEventListener('change', applyFilters);
            statusFilter.addEventListener('change', applyFilters);
        </script>
    @endpush
@endsection
@extends('frontend.layout')

@section('title', 'Book Catalog')

@section('content')
    <!-- Page Header -->
    <section style="padding: 140px 0 60px; background: var(--bg-section);">
        <div class="container">
            <div class="section-header" style="margin-bottom: 0;">
                <div class="section-badge">
                    <i class="fas fa-book-open"></i>
                    <span>Our Collection</span>
                </div>
                <h1 class="section-title">Book <span>Catalog</span></h1>
                <p class="section-desc">Browse through our extensive collection of books and find your next read.</p>
            </div>
        </div>
    </section>

    <!-- Catalog Section -->
    <section style="padding: 60px 0;">
        <div class="container">
            <!-- Filters -->
            <div
                style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 40px; padding: 24px; background: var(--bg-card); border-radius: 16px; border: 1px solid var(--border-color);">
                <div style="flex: 1; min-width: 250px; position: relative;">
                    <i class="fas fa-search"
                        style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    <input type="text" id="searchInput" class="form-control"
                        placeholder="Search books by title, author, ISBN..." value="{{ request('search') }}"
                        style="padding-left: 45px;">
                </div>
                <select id="categoryFilter" class="form-control" style="width: auto; min-width: 200px;">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Books Grid -->
            @if($books->count() > 0)
                <div class="books-grid">
                    @foreach($books as $book)
                        <a href="{{ route('book.details', $book) }}" class="book-card">
                            <div class="book-cover">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                                @else
                                    <i class="fas fa-book"></i>
                                @endif
                                @if($book->available_copies > 0)
                                    <span class="book-badge">Available</span>
                                @else
                                    <span class="book-badge" style="background: rgba(239, 68, 68, 0.8);">Borrowed</span>
                                @endif
                            </div>
                            <div class="book-info">
                                <p class="book-category">{{ $book->category->name ?? 'General' }}</p>
                                <h4 class="book-title">{{ $book->title }}</h4>
                                <p class="book-author">by {{ $book->author }}</p>
                                <div class="book-footer">
                                    @if($book->available_copies > 0)
                                        <span class="book-status">{{ $book->available_copies }} available</span>
                                    @else
                                        <span class="book-status unavailable">Unavailable</span>
                                    @endif
                                    <span class="book-link">
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="display: flex; justify-content: center; margin-top: 48px;">
                    {{ $books->appends(request()->query())->links('pagination.custom') }}
                </div>
            @else
                <div style="text-align: center; padding: 80px 20px;">
                    <div
                        style="width: 100px; height: 100px; background: var(--bg-card); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
                        <i class="fas fa-book" style="font-size: 2.5rem; color: var(--text-muted);"></i>
                    </div>
                    <h3 style="font-size: 1.5rem; margin-bottom: 12px;">No Books Found</h3>
                    <p style="color: var(--text-secondary); margin-bottom: 24px;">We couldn't find any books matching your
                        criteria.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-primary">
                        <i class="fas fa-undo"></i>
                        Clear Filters
                    </a>
                </div>
            @endif
        </div>
    </section>

    @push('scripts')
        <script>
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');

            let searchTimeout;

            function applyFilters() {
                const params = new URLSearchParams();

                if (searchInput.value) params.set('search', searchInput.value);
                if (categoryFilter.value) params.set('category', categoryFilter.value);

                window.location.href = '{{ route("catalog") }}?' + params.toString();
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(applyFilters, 500);
            });

            categoryFilter.addEventListener('change', applyFilters);
        </script>
    @endpush
@endsection
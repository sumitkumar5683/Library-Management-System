@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <div class="card" style="margin-bottom: 32px;">
        <div class="card-header">
            <div>
                <h3 class="card-title">{{ $category->name }}</h3>
                @if($category->description)
                    <p style="color: var(--text-secondary); margin-top: 4px;">{{ $category->description }}</p>
                @endif
            </div>
            <div class="actions">
                <a href="{{ route('categories.edit', $category) }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-edit"></i>
                    Edit
                </a>
                @if($category->books_count == 0)
                    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display: inline;"
                        onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                            Delete
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div style="display: flex; gap: 24px;">
            <div class="stat-card" style="flex: 1; margin: 0;">
                <div class="stat-icon primary">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Books</div>
                    <div class="stat-value">{{ $category->books_count }}</div>
                </div>
            </div>

            <div class="stat-card" style="flex: 1; margin: 0;">
                <div class="stat-icon {{ $category->is_active ? 'success' : 'danger' }}">
                    <i class="fas {{ $category->is_active ? 'fa-check' : 'fa-times' }}"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Status</div>
                    <div class="stat-value">{{ $category->is_active ? 'Active' : 'Inactive' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Books in Category -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-book" style="margin-right: 10px; color: var(--primary);"></i>
                Books in this Category
            </h3>
            <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i>
                Add Book
            </a>
        </div>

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
                                    <span class="badge badge-success">{{ $book->available_copies }} Available</span>
                                @else
                                    <span class="badge badge-danger">Unavailable</span>
                                @endif
                                <a href="{{ route('books.show', $book) }}" class="action-btn" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination">
                {{ $books->links('pagination.custom') }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-book"></i>
                <h3>No Books</h3>
                <p>There are no books in this category yet.</p>
                <a href="{{ route('books.create') }}" class="btn btn-primary">Add Book</a>
            </div>
        @endif
    </div>
@endsection
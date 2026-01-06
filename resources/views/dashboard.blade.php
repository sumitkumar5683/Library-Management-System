@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Books</div>
                <div class="stat-value">{{ number_format($stats['total_books']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Members</div>
                <div class="stat-value">{{ number_format($stats['total_members']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon info">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Active Borrowings</div>
                <div class="stat-value">{{ number_format($stats['active_borrowings']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon danger">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Overdue Books</div>
                <div class="stat-value">{{ number_format($stats['overdue_books']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Categories</div>
                <div class="stat-value">{{ number_format($stats['total_categories']) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Available Copies</div>
                <div class="stat-value">{{ number_format($stats['available_books']) }}</div>
            </div>
        </div>
    </div>

    <div class="grid-2" style="margin-bottom: 32px;">
        <!-- Recent Borrowings -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-clock" style="margin-right: 10px; color: var(--primary);"></i>
                    Recent Borrowings
                </h3>
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary btn-sm">View All</a>
            </div>

            @if($recentBorrowings->count() > 0)
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Member</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentBorrowings as $borrowing)
                                <tr>
                                    <td>{{ Str::limit($borrowing->book->title, 25) }}</td>
                                    <td>{{ $borrowing->member->name }}</td>
                                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                                    <td>
                                        @if($borrowing->status === 'returned')
                                            <span class="badge badge-success">Returned</span>
                                        @elseif($borrowing->isOverdue())
                                            <span class="badge badge-danger">Overdue</span>
                                        @else
                                            <span class="badge badge-info">Borrowed</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No recent borrowings</p>
                </div>
            @endif
        </div>

        <!-- Overdue Books -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-exclamation-circle" style="margin-right: 10px; color: var(--danger);"></i>
                    Overdue Books
                </h3>
                <a href="{{ route('borrowings.overdue') }}" class="btn btn-danger btn-sm">View All</a>
            </div>

            @if($overdueBorrowings->count() > 0)
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Member</th>
                                <th>Days Overdue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($overdueBorrowings as $borrowing)
                                <tr>
                                    <td>{{ Str::limit($borrowing->book->title, 25) }}</td>
                                    <td>{{ $borrowing->member->name }}</td>
                                    <td>
                                        <span class="badge badge-danger">
                                            {{ $borrowing->daysOverdue() }} days
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-check-circle" style="color: var(--secondary);"></i>
                    <p>No overdue books</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Popular Books -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-fire" style="margin-right: 10px; color: var(--warning);"></i>
                Popular Books
            </h3>
            <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">View All Books</a>
        </div>

        @if($popularBooks->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Times Borrowed</th>
                            <th>Available</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($popularBooks as $book)
                            <tr>
                                <td>
                                    <a href="{{ route('books.show', $book) }}" style="color: var(--primary-light);">
                                        {{ $book->title }}
                                    </a>
                                </td>
                                <td>{{ $book->author }}</td>
                                <td>
                                    <span class="badge badge-primary">{{ $book->category->name ?? 'N/A' }}</span>
                                </td>
                                <td>{{ $book->borrowings_count }}</td>
                                <td>
                                    @if($book->available_copies > 0)
                                        <span class="badge badge-success">{{ $book->available_copies }} /
                                            {{ $book->total_copies }}</span>
                                    @else
                                        <span class="badge badge-danger">Unavailable</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-book"></i>
                <p>No books in the library yet</p>
                <a href="{{ route('books.create') }}" class="btn btn-primary">Add First Book</a>
            </div>
        @endif
    </div>
@endsection
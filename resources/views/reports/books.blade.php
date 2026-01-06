@extends('layouts.app')

@section('title', 'Book Report')

@section('content')
    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Books</div>
                <div class="stat-value">{{ $stats['total_books'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon info">
                <i class="fas fa-copy"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Copies</div>
                <div class="stat-value">{{ $stats['total_copies'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Available</div>
                <div class="stat-value">{{ $stats['available_copies'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-hand-holding"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Borrowed</div>
                <div class="stat-value">{{ $stats['borrowed_copies'] }}</div>
            </div>
        </div>
    </div>

    <div class="grid-2" style="gap: 24px; margin-bottom: 24px;">
        <!-- By Category -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Books by Category</h3>
            </div>

            @if($byCategory->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach($byCategory as $category)
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="flex: 1;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                                    <span>{{ $category->name }}</span>
                                    <span style="color: var(--text-muted);">{{ $category->books_count }}</span>
                                </div>
                                <div style="height: 8px; background: var(--bg-darker); border-radius: 4px; overflow: hidden;">
                                    <div
                                        style="height: 100%; width: {{ ($category->books_count / $stats['total_books']) * 100 }}%; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 4px;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: var(--text-muted);">No categories found.</p>
            @endif
        </div>

        <!-- Popular Books -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Most Popular Books</h3>
            </div>

            @if($popularBooks->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    @foreach($popularBooks as $index => $book)
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div
                                style="width: 28px; height: 28px; background: var(--bg-darker); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 600;">
                                {{ $index + 1 }}
                            </div>
                            <div style="flex: 1;">
                                <div style="font-weight: 500;">{{ Str::limit($book->title, 30) }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $book->author }}</div>
                            </div>
                            <span class="badge badge-info">{{ $book->borrowings_count }} times</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: var(--text-muted);">No borrowing data yet.</p>
            @endif
        </div>
    </div>
@endsection
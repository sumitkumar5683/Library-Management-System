@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <div class="grid-2" style="gap: 32px;">
        <!-- Book Details -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Book Details</h3>
                <div class="actions">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-edit"></i>
                        Edit
                    </a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" style="display: inline;"
                        onsubmit="return confirm('Are you sure you want to delete this book?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            <div style="display: flex; gap: 24px;">
                <div style="flex-shrink: 0;">
                    @if($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                            style="width: 180px; height: 250px; object-fit: cover; border-radius: 12px;">
                    @else
                        <div
                            style="width: 180px; height: 250px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-book" style="font-size: 4rem; color: rgba(255,255,255,0.3);"></i>
                        </div>
                    @endif
                </div>

                <div style="flex: 1;">
                    <h2 style="font-size: 1.5rem; margin-bottom: 8px;">{{ $book->title }}</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 20px;">by {{ $book->author }}</p>

                    <div style="display: grid; gap: 12px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">ISBN:</span>
                            <span>{{ $book->isbn }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Category:</span>
                            <span class="badge badge-primary">{{ $book->category->name ?? 'N/A' }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Publisher:</span>
                            <span>{{ $book->publisher ?? 'N/A' }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Published Year:</span>
                            <span>{{ $book->published_year ?? 'N/A' }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Location:</span>
                            <span>{{ $book->location ?? 'N/A' }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Total Copies:</span>
                            <span>{{ $book->total_copies }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: var(--text-muted);">Available:</span>
                            @if($book->available_copies > 0)
                                <span class="badge badge-success">{{ $book->available_copies }} copies</span>
                            @else
                                <span class="badge badge-danger">Not Available</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if($book->description)
                <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border-color);">
                    <h4 style="margin-bottom: 12px; color: var(--text-secondary);">Description</h4>
                    <p style="white-space: pre-line;">{{ $book->description }}</p>
                </div>
            @endif
        </div>

        <!-- Borrowing History -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history" style="margin-right: 10px; color: var(--info);"></i>
                    Borrowing History
                </h3>
            </div>

            @if($book->borrowings->count() > 0)
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Issue Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($book->borrowings as $borrowing)
                                <tr>
                                    <td>
                                        <a href="{{ route('members.show', $borrowing->member) }}"
                                            style="color: var(--primary-light);">
                                            {{ $borrowing->member->name }}
                                        </a>
                                    </td>
                                    <td>{{ $borrowing->issue_date->format('M d, Y') }}</td>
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
                    <p>No borrowing history</p>
                </div>
            @endif
        </div>
    </div>
@endsection
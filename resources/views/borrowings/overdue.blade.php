@extends('layouts.app')

@section('title', 'Overdue Books')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-exclamation-triangle" style="margin-right: 10px; color: var(--danger);"></i>
                Overdue Books
            </h3>
        </div>

        @if($borrowings->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Expected Fine</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowings as $borrowing)
                            <tr>
                                <td>
                                    <a href="{{ route('books.show', $borrowing->book) }}" style="color: var(--primary-light);">
                                        {{ Str::limit($borrowing->book->title, 30) }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('members.show', $borrowing->member) }}" style="color: var(--primary-light);">
                                        {{ $borrowing->member->name }}
                                    </a>
                                    <p style="font-size: 0.8rem; color: var(--text-muted);">{{ $borrowing->member->email }}</p>
                                </td>
                                <td>{{ $borrowing->issue_date->format('M d, Y') }}</td>
                                <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge badge-danger">{{ $borrowing->daysOverdue() }} days</span>
                                </td>
                                <td>
                                    <span class="badge badge-warning">₹{{ number_format($borrowing->calculateFine(), 2) }}</span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('borrowings.show', $borrowing) }}" class="action-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST"
                                            style="display: inline;" onsubmit="return confirm('Confirm book return?')">
                                            @csrf
                                            <button type="submit" class="action-btn" title="Return Book"
                                                style="background: var(--secondary); color: white; border-color: var(--secondary);">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $borrowings->links('pagination.custom') }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-check-circle" style="color: var(--secondary);"></i>
                <h3>No Overdue Books</h3>
                <p>All books have been returned on time. Great job!</p>
            </div>
        @endif
    </div>
@endsection
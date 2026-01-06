@extends('layouts.app')

@section('title', 'Borrowing Report')

@section('content')
    <!-- Date Filter -->
    <div class="card" style="margin-bottom: 24px;">
        <form action="{{ route('reports.borrowings') }}" method="GET"
            style="display: flex; gap: 16px; align-items: flex-end; flex-wrap: wrap;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
            </div>
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i>
                Apply Filter
            </button>
        </form>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Issued</div>
                <div class="stat-value">{{ $stats['total_issued'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Returned</div>
                <div class="stat-value">{{ $stats['total_returned'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon danger">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Overdue</div>
                <div class="stat-value">{{ $stats['total_overdue'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-rupee-sign"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Fines</div>
                <div class="stat-value">₹{{ number_format($stats['total_fines'], 2) }}</div>
            </div>
        </div>
    </div>

    <!-- Borrowings Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Borrowing Records ({{ $startDate }} to {{ $endDate }})</h3>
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
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Fine</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowings as $borrowing)
                            <tr>
                                <td>{{ Str::limit($borrowing->book->title, 25) }}</td>
                                <td>{{ $borrowing->member->name }}</td>
                                <td>{{ $borrowing->issue_date->format('M d, Y') }}</td>
                                <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                                <td>{{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : '-' }}</td>
                                <td>
                                    @if($borrowing->status === 'returned')
                                        <span class="badge badge-success">Returned</span>
                                    @elseif($borrowing->isOverdue())
                                        <span class="badge badge-danger">Overdue</span>
                                    @else
                                        <span class="badge badge-info">Borrowed</span>
                                    @endif
                                </td>
                                <td>
                                    @if($borrowing->fine_amount > 0)
                                        ₹{{ number_format($borrowing->fine_amount, 2) }}
                                    @else
                                        -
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
                <p>No borrowings found for the selected period.</p>
            </div>
        @endif
    </div>
@endsection
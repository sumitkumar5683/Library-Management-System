@extends('layouts.app')

@section('title', 'Fine Report')

@section('content')
    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-rupee-sign"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Fines</div>
                <div class="stat-value">₹{{ number_format($stats['total_fines'], 2) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Collected</div>
                <div class="stat-value">₹{{ number_format($stats['collected_fines'], 2) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon danger">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Pending</div>
                <div class="stat-value">₹{{ number_format($stats['pending_fines'], 2) }}</div>
            </div>
        </div>
    </div>

    <!-- Fines Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Fine Records</h3>
        </div>

        @if($fines->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Fine Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fines as $fine)
                            <tr>
                                <td>{{ Str::limit($fine->book->title, 25) }}</td>
                                <td>
                                    <a href="{{ route('members.show', $fine->member) }}" style="color: var(--primary-light);">
                                        {{ $fine->member->name }}
                                    </a>
                                </td>
                                <td>{{ $fine->due_date->format('M d, Y') }}</td>
                                <td>{{ $fine->return_date ? $fine->return_date->format('M d, Y') : '-' }}</td>
                                <td>
                                    <span class="badge badge-warning">₹{{ number_format($fine->fine_amount, 2) }}</span>
                                </td>
                                <td>
                                    @if($fine->fine_paid)
                                        <span class="badge badge-success">Paid</span>
                                    @else
                                        <span class="badge badge-danger">Pending</span>
                                    @endif
                                </td>
                                <td>
                                    @if(!$fine->fine_paid)
                                        <form action="{{ route('borrowings.pay-fine', $fine) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i>
                                                Mark Paid
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-check-circle" style="color: var(--secondary);"></i>
                <h3>No Fines</h3>
                <p>No fine records found.</p>
            </div>
        @endif
    </div>
@endsection
@extends('layouts.app')

@section('title', $member->name)

@section('content')
<div class="grid-2" style="gap: 32px;">
    <!-- Member Details -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Member Details</h3>
            <div class="actions">
                <a href="{{ route('members.edit', $member) }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-edit"></i>
                    Edit
                </a>
                <form action="{{ route('members.destroy', $member) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this member?')">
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
                @if($member->photo)
                    <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 16px;">
                @else
                    <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; color: white;">
                        {{ strtoupper(substr($member->name, 0, 2)) }}
                    </div>
                @endif
            </div>
            
            <div style="flex: 1;">
                <h2 style="font-size: 1.5rem; margin-bottom: 4px;">{{ $member->name }}</h2>
                <p style="color: var(--text-secondary); margin-bottom: 12px;">{{ $member->member_id }}</p>
                
                <div style="display: flex; gap: 8px; margin-bottom: 16px;">
                    @if($member->status === 'active')
                        <span class="badge badge-success">Active</span>
                    @elseif($member->status === 'expired')
                        <span class="badge badge-warning">Expired</span>
                    @else
                        <span class="badge badge-danger">Suspended</span>
                    @endif
                    <span class="badge badge-primary">{{ ucfirst($member->membership_type) }}</span>
                </div>
                
                <div style="display: grid; gap: 8px;">
                    <div style="display: flex; align-items: center; gap: 10px; color: var(--text-secondary);">
                        <i class="fas fa-envelope" style="width: 16px;"></i>
                        <span>{{ $member->email }}</span>
                    </div>
                    @if($member->phone)
                    <div style="display: flex; align-items: center; gap: 10px; color: var(--text-secondary);">
                        <i class="fas fa-phone" style="width: 16px;"></i>
                        <span>{{ $member->phone }}</span>
                    </div>
                    @endif
                    @if($member->address)
                    <div style="display: flex; align-items: center; gap: 10px; color: var(--text-secondary);">
                        <i class="fas fa-map-marker-alt" style="width: 16px;"></i>
                        <span>{{ $member->address }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div style="margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border-color);">
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
                <div>
                    <span style="color: var(--text-muted); font-size: 0.85rem;">Membership Start</span>
                    <p style="font-weight: 600;">{{ $member->membership_start->format('M d, Y') }}</p>
                </div>
                <div>
                    <span style="color: var(--text-muted); font-size: 0.85rem;">Membership End</span>
                    <p style="font-weight: 600;">{{ $member->membership_end->format('M d, Y') }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-pie" style="margin-right: 10px; color: var(--info);"></i>
                Statistics
            </h3>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px;">
            <div class="stat-card" style="padding: 16px;">
                <div class="stat-icon primary" style="width: 48px; height: 48px; font-size: 1.25rem;">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Borrowed</div>
                    <div class="stat-value" style="font-size: 1.5rem;">{{ $stats['total_borrowed'] }}</div>
                </div>
            </div>
            
            <div class="stat-card" style="padding: 16px;">
                <div class="stat-icon info" style="width: 48px; height: 48px; font-size: 1.25rem;">
                    <i class="fas fa-hand-holding"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Currently Borrowed</div>
                    <div class="stat-value" style="font-size: 1.5rem;">{{ $stats['currently_borrowed'] }}</div>
                </div>
            </div>
            
            <div class="stat-card" style="padding: 16px;">
                <div class="stat-icon danger" style="width: 48px; height: 48px; font-size: 1.25rem;">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Overdue</div>
                    <div class="stat-value" style="font-size: 1.5rem;">{{ $stats['overdue'] }}</div>
                </div>
            </div>
            
            <div class="stat-card" style="padding: 16px;">
                <div class="stat-icon warning" style="width: 48px; height: 48px; font-size: 1.25rem;">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Pending Fines</div>
                    <div class="stat-value" style="font-size: 1.5rem;">₹{{ number_format($stats['total_fines'], 2) }}</div>
                </div>
            </div>
        </div>
        
        @if($member->canBorrow())
            <div class="alert alert-success" style="margin-top: 24px;">
                <i class="fas fa-check-circle"></i>
                <span>This member can borrow more books.</span>
            </div>
        @else
            <div class="alert alert-warning" style="margin-top: 24px;">
                <i class="fas fa-exclamation-triangle"></i>
                <span>This member cannot borrow more books (limit reached or membership issue).</span>
            </div>
        @endif
    </div>
</div>

<!-- Borrowing History -->
<div class="card" style="margin-top: 32px;">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-history" style="margin-right: 10px; color: var(--primary);"></i>
            Borrowing History
        </h3>
    </div>
    
    @if($member->borrowings->count() > 0)
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Fine</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($member->borrowings as $borrowing)
                    <tr>
                        <td>
                            <a href="{{ route('books.show', $borrowing->book) }}" style="color: var(--primary-light);">
                                {{ Str::limit($borrowing->book->title, 35) }}
                            </a>
                        </td>
                        <td>{{ $borrowing->issue_date->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>{{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : '-' }}</td>
                        <td>
                            @if($borrowing->fine_amount > 0)
                                <span class="{{ $borrowing->fine_paid ? 'badge badge-success' : 'badge badge-danger' }}">
                                    ₹{{ $borrowing->fine_amount }}
                                    @if($borrowing->fine_paid) (Paid) @endif
                                </span>
                            @else
                                -
                            @endif
                        </td>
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
@endsection

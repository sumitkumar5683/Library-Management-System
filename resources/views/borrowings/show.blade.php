@extends('layouts.app')

@section('title', 'Borrowing Details')

@section('content')
    <div class="grid-2" style="gap: 32px;">
        <!-- Borrowing Details -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Borrowing Details</h3>
                @if($borrowing->status === 'borrowed')
                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" style="display: inline;"
                        onsubmit="return confirm('Confirm book return?')">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-undo"></i>
                            Return Book
                        </button>
                    </form>
                @endif
            </div>

            <div style="display: grid; gap: 16px;">
                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Status:</span>
                    @if($borrowing->status === 'returned')
                        <span class="badge badge-success">Returned</span>
                    @elseif($borrowing->isOverdue())
                        <span class="badge badge-danger">Overdue ({{ $borrowing->daysOverdue() }} days)</span>
                    @else
                        <span class="badge badge-info">Borrowed</span>
                    @endif
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Issue Date:</span>
                    <span>{{ $borrowing->issue_date->format('M d, Y') }}</span>
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Due Date:</span>
                    <span>{{ $borrowing->due_date->format('M d, Y') }}</span>
                </div>

                @if($borrowing->return_date)
                    <div
                        style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-muted);">Return Date:</span>
                        <span>{{ $borrowing->return_date->format('M d, Y') }}</span>
                    </div>
                @endif

                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Issued By:</span>
                    <span>{{ $borrowing->issuedBy->name }}</span>
                </div>

                @if($borrowing->returnedTo)
                    <div
                        style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-muted);">Returned To:</span>
                        <span>{{ $borrowing->returnedTo->name }}</span>
                    </div>
                @endif

                @if($borrowing->fine_amount > 0)
                    <div
                        style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-muted);">Fine Amount:</span>
                        <span class="{{ $borrowing->fine_paid ? 'badge badge-success' : 'badge badge-danger' }}">
                            ₹{{ number_format($borrowing->fine_amount, 2) }}
                            @if($borrowing->fine_paid) (Paid) @endif
                        </span>
                    </div>

                    @if(!$borrowing->fine_paid)
                        <form action="{{ route('borrowings.pay-fine', $borrowing) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning" style="width: 100%;">
                                <i class="fas fa-rupee-sign"></i>
                                Mark Fine as Paid
                            </button>
                        </form>
                    @endif
                @endif

                @if($borrowing->notes)
                    <div style="padding: 12px 0;">
                        <span style="color: var(--text-muted); display: block; margin-bottom: 8px;">Notes:</span>
                        <p>{{ $borrowing->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Book & Member Info -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Book Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-book" style="margin-right: 10px; color: var(--primary);"></i>
                        Book
                    </h3>
                </div>

                <div style="display: flex; gap: 16px;">
                    @if($borrowing->book->cover_image)
                        <img src="{{ asset('storage/' . $borrowing->book->cover_image) }}" alt="{{ $borrowing->book->title }}"
                            style="width: 80px; height: 110px; object-fit: cover; border-radius: 8px;">
                    @else
                        <div
                            style="width: 80px; height: 110px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-book" style="font-size: 2rem; color: rgba(255,255,255,0.3);"></i>
                        </div>
                    @endif
                    <div>
                        <h4 style="margin-bottom: 4px;">{{ $borrowing->book->title }}</h4>
                        <p style="color: var(--text-secondary); margin-bottom: 8px;">by {{ $borrowing->book->author }}</p>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">ISBN: {{ $borrowing->book->isbn }}</p>
                        <a href="{{ route('books.show', $borrowing->book) }}"
                            style="color: var(--primary-light); font-size: 0.85rem;">View Book →</a>
                    </div>
                </div>
            </div>

            <!-- Member Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user" style="margin-right: 10px; color: var(--secondary);"></i>
                        Member
                    </h3>
                </div>

                <div style="display: flex; gap: 16px;">
                    @if($borrowing->member->photo)
                        <img src="{{ asset('storage/' . $borrowing->member->photo) }}" alt="{{ $borrowing->member->name }}"
                            style="width: 60px; height: 60px; object-fit: cover; border-radius: 12px;">
                    @else
                        <div
                            style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 700; color: white;">
                            {{ strtoupper(substr($borrowing->member->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <h4 style="margin-bottom: 4px;">{{ $borrowing->member->name }}</h4>
                        <p style="color: var(--text-secondary); font-size: 0.9rem;">{{ $borrowing->member->member_id }}</p>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">{{ $borrowing->member->email }}</p>
                        <a href="{{ route('members.show', $borrowing->member) }}"
                            style="color: var(--primary-light); font-size: 0.85rem;">View Member →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
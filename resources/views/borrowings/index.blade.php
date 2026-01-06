@extends('layouts.app')

@section('title', 'Borrowings')

@section('content')
    <div class="card-header"
        style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
        <div></div>
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Issue Book
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-bar">
        <div class="search-box">
            <input type="text" class="form-control" id="searchInput" placeholder="Search by book title or member..."
                value="{{ request('search') }}">
            <i class="fas fa-search"></i>
        </div>

        <select class="form-control" style="width: auto; min-width: 150px;" id="statusFilter">
            <option value="">All Status</option>
            <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
        </select>
    </div>

    <!-- Borrowings Table -->
    <div class="card">
        @if($borrowings->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Fine</th>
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
                                    <p style="font-size: 0.8rem; color: var(--text-muted);">{{ $borrowing->book->isbn }}</p>
                                </td>
                                <td>
                                    <a href="{{ route('members.show', $borrowing->member) }}" style="color: var(--primary-light);">
                                        {{ $borrowing->member->name }}
                                    </a>
                                    <p style="font-size: 0.8rem; color: var(--text-muted);">{{ $borrowing->member->member_id }}</p>
                                </td>
                                <td>{{ $borrowing->issue_date->format('M d, Y') }}</td>
                                <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                                <td>
                                    @if($borrowing->status === 'returned')
                                        <span class="badge badge-success">Returned</span>
                                    @elseif($borrowing->isOverdue())
                                        <span class="badge badge-danger">Overdue ({{ $borrowing->daysOverdue() }} days)</span>
                                    @else
                                        <span class="badge badge-info">Borrowed</span>
                                    @endif
                                </td>
                                <td>
                                    @if($borrowing->fine_amount > 0)
                                        <span class="{{ $borrowing->fine_paid ? 'badge badge-success' : 'badge badge-warning' }}">
                                            ₹{{ number_format($borrowing->fine_amount, 2) }}
                                            @if($borrowing->fine_paid) <i class="fas fa-check"></i> @endif
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('borrowings.show', $borrowing) }}" class="action-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($borrowing->status === 'borrowed')
                                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST"
                                                style="display: inline;" onsubmit="return confirm('Confirm book return?')">
                                                @csrf
                                                <button type="submit" class="action-btn" title="Return Book"
                                                    style="background: var(--secondary); color: white; border-color: var(--secondary);">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @if($borrowing->fine_amount > 0 && !$borrowing->fine_paid)
                                            <form action="{{ route('borrowings.pay-fine', $borrowing) }}" method="POST"
                                                style="display: inline;">
                                                @csrf
                                                <button type="submit" class="action-btn" title="Mark Fine Paid"
                                                    style="background: var(--warning); color: white; border-color: var(--warning);">
                                                    <i class="fas fa-rupee-sign"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $borrowings->appends(request()->query())->links('pagination.custom') }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-exchange-alt"></i>
                <h3>No Borrowings Found</h3>
                <p>There are no borrowing records matching your criteria.</p>
                <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Issue Book</a>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');

            let searchTimeout;

            function applyFilters() {
                const params = new URLSearchParams();

                if (searchInput.value) params.set('search', searchInput.value);
                if (statusFilter.value) params.set('status', statusFilter.value);

                window.location.href = '{{ route("borrowings.index") }}?' + params.toString();
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(applyFilters, 500);
            });

            statusFilter.addEventListener('change', applyFilters);
        </script>
    @endpush
@endsection
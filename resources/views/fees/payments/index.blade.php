@extends('layouts.app')

@section('title', 'Fee Payments')

@section('content')
    <!-- Stats -->
    <div class="stats-grid" style="margin-bottom: 32px;">
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Collected</div>
                <div class="stat-value">₹{{ number_format($stats['total_collected'], 2) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Pending</div>
                <div class="stat-value">₹{{ number_format($stats['pending_amount'], 2) }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon danger">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Overdue</div>
                <div class="stat-value">{{ $stats['overdue_count'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">This Month</div>
                <div class="stat-value">₹{{ number_format($stats['this_month'], 2) }}</div>
            </div>
        </div>
    </div>

    <div class="card-header"
        style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; gap: 12px;">
            <a href="{{ route('fee-payments.overdue') }}" class="btn btn-danger btn-sm">
                <i class="fas fa-exclamation-circle"></i>
                View Overdue
            </a>
        </div>
        <a href="{{ route('fee-payments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Create Invoice
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-bar">
        <div class="search-box" style="flex: 1;">
            <input type="text" id="searchInput" class="form-control" placeholder="Search by invoice or member..."
                value="{{ request('search') }}">
            <i class="fas fa-search"></i>
        </div>

        <select id="statusFilter" class="form-control" style="width: auto; min-width: 150px;">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option>
            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
        </select>

        <select id="feeTypeFilter" class="form-control" style="width: auto; min-width: 150px;">
            <option value="">All Fee Types</option>
            @foreach($feeTypes as $feeType)
                <option value="{{ $feeType->id }}" {{ request('fee_type') == $feeType->id ? 'selected' : '' }}>
                    {{ $feeType->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Payments Table -->
    <div class="card">
        @if($payments->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Member</th>
                            <th>Fee Type</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>
                                    <code
                                        style="background: var(--bg-darker); padding: 4px 8px; border-radius: 6px;">{{ $payment->invoice_number }}</code>
                                </td>
                                <td>
                                    <a href="{{ route('members.show', $payment->member) }}" style="color: var(--primary-light);">
                                        {{ $payment->member->name }}
                                    </a>
                                    <p style="font-size: 0.8rem; color: var(--text-muted);">{{ $payment->member->member_id }}</p>
                                </td>
                                <td>{{ $payment->feeType->name }}</td>
                                <td>₹{{ number_format($payment->amount, 2) }}</td>
                                <td style="color: var(--secondary);">₹{{ number_format($payment->paid_amount, 2) }}</td>
                                <td style="color: {{ $payment->balance > 0 ? 'var(--danger)' : 'var(--secondary)' }};">
                                    ₹{{ number_format($payment->balance, 2) }}
                                </td>
                                <td>
                                    {{ $payment->due_date->format('M d, Y') }}
                                    @if($payment->isOverdue())
                                        <br><small style="color: var(--danger);">{{ $payment->daysOverdue() }} days overdue</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $payment->status_badge }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('fee-payments.show', $payment) }}" class="action-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($payment->status !== 'paid')
                                            <a href="{{ route('fee-payments.edit', $payment) }}" class="action-btn" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('fee-payments.receipt', $payment) }}" class="action-btn" title="Receipt"
                                            target="_blank">
                                            <i class="fas fa-receipt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $payments->appends(request()->query())->links('pagination.custom') }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-file-invoice-dollar"></i>
                <h3>No Fee Payments Found</h3>
                <p>Create your first invoice to start collecting fees.</p>
                <a href="{{ route('fee-payments.create') }}" class="btn btn-primary">Create Invoice</a>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const feeTypeFilter = document.getElementById('feeTypeFilter');

            let searchTimeout;

            function applyFilters() {
                const params = new URLSearchParams();

                if (searchInput.value) params.set('search', searchInput.value);
                if (statusFilter.value) params.set('status', statusFilter.value);
                if (feeTypeFilter.value) params.set('fee_type', feeTypeFilter.value);

                window.location.href = '{{ route("fee-payments.index") }}?' + params.toString();
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(applyFilters, 500);
            });

            statusFilter.addEventListener('change', applyFilters);
            feeTypeFilter.addEventListener('change', applyFilters);
        </script>
    @endpush
@endsection
@extends('layouts.app')

@section('title', 'Fee Types')

@section('content')
    <div class="card-header"
        style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
        <div></div>
        <a href="{{ route('fee-types.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Add Fee Type
        </a>
    </div>

    <!-- Search -->
    <div class="filter-bar">
        <form action="{{ route('fee-types.index') }}" method="GET" class="search-box" style="flex: 1;">
            <input type="text" name="search" class="form-control" placeholder="Search fee types..."
                value="{{ request('search') }}">
            <i class="fas fa-search"></i>
        </form>
    </div>

    <!-- Fee Types Table -->
    <div class="card">
        @if($feeTypes->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Amount</th>
                            <th>Frequency</th>
                            <th>Payments</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feeTypes as $feeType)
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div
                                            style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--secondary), var(--warning)); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-rupee-sign" style="color: white;"></i>
                                        </div>
                                        <div>
                                            <span style="font-weight: 600;">{{ $feeType->name }}</span>
                                            @if($feeType->description)
                                                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 2px;">
                                                    {{ Str::limit($feeType->description, 40) }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        style="font-size: 1.1rem; font-weight: 600; color: var(--secondary);">₹{{ number_format($feeType->amount, 2) }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ $feeType->frequency_label }}</span>
                                </td>
                                <td>
                                    <span class="badge badge-primary">{{ $feeType->payments_count }} payments</span>
                                </td>
                                <td>
                                    @if($feeType->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('fee-types.edit', $feeType) }}" class="action-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($feeType->payments_count == 0)
                                            <form action="{{ route('fee-types.destroy', $feeType) }}" method="POST"
                                                style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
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
                {{ $feeTypes->appends(request()->query())->links('pagination.custom') }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-file-invoice-dollar"></i>
                <h3>No Fee Types Found</h3>
                <p>Create fee types to start managing student fees.</p>
                <a href="{{ route('fee-types.create') }}" class="btn btn-primary">Add First Fee Type</a>
            </div>
        @endif
    </div>
@endsection
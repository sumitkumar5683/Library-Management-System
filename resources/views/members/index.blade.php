@extends('layouts.app')

@section('title', 'Members')

@section('content')
    <div class="card-header"
        style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
        <div></div>
        <a href="{{ route('members.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Add New Member
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-bar">
        <div class="search-box">
            <input type="text" class="form-control" id="searchInput" placeholder="Search members by name, email, or ID..."
                value="{{ request('search') }}">
            <i class="fas fa-search"></i>
        </div>

        <select class="form-control" style="width: auto; min-width: 150px;" id="statusFilter">
            <option value="">All Status</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
        </select>

        <select class="form-control" style="width: auto; min-width: 180px;" id="typeFilter">
            <option value="">All Types</option>
            <option value="standard" {{ request('membership_type') == 'standard' ? 'selected' : '' }}>Standard</option>
            <option value="premium" {{ request('membership_type') == 'premium' ? 'selected' : '' }}>Premium</option>
            <option value="student" {{ request('membership_type') == 'student' ? 'selected' : '' }}>Student</option>
        </select>
    </div>

    <!-- Members Grid -->
    @if($members->count() > 0)
        <div class="member-grid">
            @foreach($members as $member)
                <div class="member-card">
                    <div class="member-avatar">
                        @if($member->photo)
                            <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}">
                        @else
                            {{ strtoupper(substr($member->name, 0, 2)) }}
                        @endif
                    </div>
                    <div class="member-info">
                        <h3 class="member-name">{{ $member->name }}</h3>
                        <p class="member-email">{{ $member->email }}</p>
                        <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                            <span class="badge badge-primary">{{ $member->member_id }}</span>
                            @if($member->status === 'active')
                                <span class="badge badge-success">Active</span>
                            @elseif($member->status === 'expired')
                                <span class="badge badge-warning">Expired</span>
                            @else
                                <span class="badge badge-danger">Suspended</span>
                            @endif
                            @if($member->active_borrowings_count > 0)
                                <span class="badge badge-info">{{ $member->active_borrowings_count }} books</span>
                            @endif
                        </div>
                    </div>
                    <div class="actions" style="flex-shrink: 0;">
                        <a href="{{ route('members.show', $member) }}" class="action-btn" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('members.edit', $member) }}" class="action-btn" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination">
            {{ $members->appends(request()->query())->links('pagination.custom') }}
        </div>
    @else
        <div class="card">
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h3>No Members Found</h3>
                <p>There are no members matching your criteria.</p>
                <a href="{{ route('members.create') }}" class="btn btn-primary">Add First Member</a>
            </div>
        </div>
    @endif

    @push('scripts')
        <script>
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const typeFilter = document.getElementById('typeFilter');

            let searchTimeout;

            function applyFilters() {
                const params = new URLSearchParams();

                if (searchInput.value) params.set('search', searchInput.value);
                if (statusFilter.value) params.set('status', statusFilter.value);
                if (typeFilter.value) params.set('membership_type', typeFilter.value);

                window.location.href = '{{ route("members.index") }}?' + params.toString();
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(applyFilters, 500);
            });

            statusFilter.addEventListener('change', applyFilters);
            typeFilter.addEventListener('change', applyFilters);
        </script>
    @endpush
@endsection
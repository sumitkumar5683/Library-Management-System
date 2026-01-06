@extends('layouts.app')

@section('title', 'Member Report')

@section('content')
    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Total Members</div>
                <div class="stat-value">{{ $stats['total_members'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Active Members</div>
                <div class="stat-value">{{ $stats['active_members'] }}</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon danger">
                <i class="fas fa-user-times"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">Expired</div>
                <div class="stat-value">{{ $stats['expired_members'] }}</div>
            </div>
        </div>
    </div>

    <!-- Membership Types -->
    <div class="card" style="margin-bottom: 24px;">
        <div class="card-header">
            <h3 class="card-title">Membership Distribution</h3>
        </div>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;">
            <div style="text-align: center; padding: 20px; background: var(--bg-darker); border-radius: 12px;">
                <div style="font-size: 2rem; font-weight: 700; color: var(--primary-light);">
                    {{ $stats['by_type']['standard'] }}</div>
                <div style="color: var(--text-secondary);">Standard</div>
            </div>
            <div style="text-align: center; padding: 20px; background: var(--bg-darker); border-radius: 12px;">
                <div style="font-size: 2rem; font-weight: 700; color: var(--warning);">{{ $stats['by_type']['premium'] }}
                </div>
                <div style="color: var(--text-secondary);">Premium</div>
            </div>
            <div style="text-align: center; padding: 20px; background: var(--bg-darker); border-radius: 12px;">
                <div style="font-size: 2rem; font-weight: 700; color: var(--secondary);">{{ $stats['by_type']['student'] }}
                </div>
                <div style="color: var(--text-secondary);">Student</div>
            </div>
        </div>
    </div>

    <!-- Members Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Members</h3>
        </div>

        @if($members->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Member ID</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Books Borrowed</th>
                            <th>Total Fines</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($members as $member)
                            <tr>
                                <td><code>{{ $member->member_id }}</code></td>
                                <td>
                                    <a href="{{ route('members.show', $member) }}" style="color: var(--primary-light);">
                                        {{ $member->name }}
                                    </a>
                                </td>
                                <td><span class="badge badge-primary">{{ ucfirst($member->membership_type) }}</span></td>
                                <td>
                                    @if($member->status === 'active')
                                        <span class="badge badge-success">Active</span>
                                    @elseif($member->status === 'expired')
                                        <span class="badge badge-warning">Expired</span>
                                    @else
                                        <span class="badge badge-danger">Suspended</span>
                                    @endif
                                </td>
                                <td>{{ $member->borrowings_count }}</td>
                                <td>₹{{ number_format($member->borrowings_sum_fine_amount ?? 0, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <p>No members found.</p>
            </div>
        @endif
    </div>
@endsection
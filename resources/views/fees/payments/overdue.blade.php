@extends('layouts.app')

@section('title', 'Overdue Fees')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-exclamation-triangle" style="margin-right: 10px; color: var(--danger);"></i>
                Overdue Fee Payments
            </h3>
        </div>

        @if($payments->count() > 0)
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Member</th>
                            <th>Fee Type</th>
                            <th>Balance</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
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
                                    <p style="font-size: 0.8rem; color: var(--text-muted);">{{ $payment->member->email }}</p>
                                </td>
                                <td>{{ $payment->feeType->name }}</td>
                                <td style="color: var(--danger); font-weight: 600;">
                                    ₹{{ number_format($payment->balance, 2) }}
                                </td>
                                <td>{{ $payment->due_date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge badge-danger">{{ $payment->daysOverdue() }} days</span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('fee-payments.show', $payment) }}" class="action-btn"
                                            title="View & Collect">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $payments->links('pagination.custom') }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-check-circle" style="color: var(--secondary);"></i>
                <h3>No Overdue Payments</h3>
                <p>All fees have been paid on time. Great job!</p>
            </div>
        @endif
    </div>
@endsection
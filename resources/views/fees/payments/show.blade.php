@extends('layouts.app')

@section('title', 'Invoice ' . $feePayment->invoice_number)

@section('content')
    <div class="grid-2" style="gap: 32px;">
        <!-- Payment Details -->
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Invoice Details</h3>
                    <code
                        style="background: var(--bg-darker); padding: 4px 8px; border-radius: 6px; margin-top: 8px; display: inline-block;">{{ $feePayment->invoice_number }}</code>
                </div>
                <span class="badge badge-{{ $feePayment->status_badge }}" style="font-size: 1rem; padding: 8px 16px;">
                    {{ ucfirst($feePayment->status) }}
                </span>
            </div>

            <div style="display: grid; gap: 16px;">
                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Fee Type:</span>
                    <span style="font-weight: 600;">{{ $feePayment->feeType->name }}</span>
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Amount:</span>
                    <span style="font-size: 1.1rem;">₹{{ number_format($feePayment->amount, 2) }}</span>
                </div>

                @if($feePayment->discount > 0)
                    <div
                        style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-muted);">Discount:</span>
                        <span style="color: var(--secondary);">- ₹{{ number_format($feePayment->discount, 2) }}</span>
                    </div>
                @endif

                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Net Amount:</span>
                    <span
                        style="font-size: 1.1rem; font-weight: 600;">₹{{ number_format($feePayment->net_amount, 2) }}</span>
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Paid Amount:</span>
                    <span
                        style="font-size: 1.1rem; font-weight: 600; color: var(--secondary);">₹{{ number_format($feePayment->paid_amount, 2) }}</span>
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Balance:</span>
                    <span
                        style="font-size: 1.25rem; font-weight: 700; color: {{ $feePayment->balance > 0 ? 'var(--danger)' : 'var(--secondary)' }};">
                        ₹{{ number_format($feePayment->balance, 2) }}
                    </span>
                </div>

                <div
                    style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                    <span style="color: var(--text-muted);">Due Date:</span>
                    <span>{{ $feePayment->due_date->format('M d, Y') }}</span>
                </div>

                @if($feePayment->paid_date)
                    <div
                        style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-muted);">Paid Date:</span>
                        <span>{{ $feePayment->paid_date->format('M d, Y') }}</span>
                    </div>
                @endif

                @if($feePayment->payment_method)
                    <div
                        style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-muted);">Payment Method:</span>
                        <span>{{ ucfirst(str_replace('_', ' ', $feePayment->payment_method)) }}</span>
                    </div>
                @endif

                @if($feePayment->transaction_id)
                    <div
                        style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-muted);">Transaction ID:</span>
                        <code>{{ $feePayment->transaction_id }}</code>
                    </div>
                @endif

                @if($feePayment->collector)
                    <div
                        style="display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid var(--border-color);">
                        <span style="color: var(--text-muted);">Collected By:</span>
                        <span>{{ $feePayment->collector->name }}</span>
                    </div>
                @endif

                @if($feePayment->remarks)
                    <div style="padding: 12px 0;">
                        <span style="color: var(--text-muted); display: block; margin-bottom: 8px;">Remarks:</span>
                        <p>{{ $feePayment->remarks }}</p>
                    </div>
                @endif
            </div>

            <div style="display: flex; gap: 12px; margin-top: 24px;">
                <a href="{{ route('fee-payments.receipt', $feePayment) }}" class="btn btn-secondary" target="_blank">
                    <i class="fas fa-print"></i>
                    Print Receipt
                </a>
                @if($feePayment->status !== 'paid')
                    <a href="{{ route('fee-payments.edit', $feePayment) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i>
                        Edit
                    </a>
                @endif
            </div>
        </div>

        <!-- Right Column -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Member Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user" style="margin-right: 10px; color: var(--primary);"></i>
                        Member
                    </h3>
                </div>

                <div style="display: flex; gap: 16px;">
                    @if($feePayment->member->photo)
                        <img src="{{ asset('storage/' . $feePayment->member->photo) }}" alt="{{ $feePayment->member->name }}"
                            style="width: 60px; height: 60px; object-fit: cover; border-radius: 12px;">
                    @else
                        <div
                            style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary), var(--secondary)); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; font-weight: 700; color: white;">
                            {{ strtoupper(substr($feePayment->member->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <h4 style="margin-bottom: 4px;">{{ $feePayment->member->name }}</h4>
                        <p style="color: var(--text-secondary); font-size: 0.9rem;">{{ $feePayment->member->member_id }}</p>
                        <p style="font-size: 0.85rem; color: var(--text-muted);">{{ $feePayment->member->email }}</p>
                        <a href="{{ route('members.show', $feePayment->member) }}"
                            style="color: var(--primary-light); font-size: 0.85rem;">View Member →</a>
                    </div>
                </div>
            </div>

            <!-- Collect Payment -->
            @if($feePayment->status !== 'paid')
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-money-bill-wave" style="margin-right: 10px; color: var(--secondary);"></i>
                            Collect Payment
                        </h3>
                    </div>

                    <form action="{{ route('fee-payments.collect', $feePayment) }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label class="form-label">Amount (₹) *</label>
                            <input type="number" name="amount" class="form-control" required step="0.01" min="0.01"
                                max="{{ $feePayment->balance }}" value="{{ $feePayment->balance }}" placeholder="Enter amount">
                            <small style="color: var(--text-muted); margin-top: 8px; display: block;">
                                Maximum: ₹{{ number_format($feePayment->balance, 2) }}
                            </small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Payment Method *</label>
                            <select name="payment_method" class="form-control" required>
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="upi">UPI</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="online">Online</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Transaction ID</label>
                            <input type="text" name="transaction_id" class="form-control" placeholder="Optional">
                        </div>

                        <button type="submit" class="btn btn-success" style="width: 100%;">
                            <i class="fas fa-check"></i>
                            Collect Payment
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
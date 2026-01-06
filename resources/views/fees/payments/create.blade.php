@extends('layouts.app')

@section('title', 'Create Invoice')

@section('content')
    <div class="card" style="max-width: 700px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-file-invoice" style="margin-right: 10px; color: var(--secondary);"></i>
                Create Fee Invoice
            </h3>
        </div>

        <form action="{{ route('fee-payments.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Select Member *</label>
                <select name="member_id" class="form-control" required>
                    <option value="">-- Select Member --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} ({{ $member->member_id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Fee Type *</label>
                <select name="fee_type_id" class="form-control" required id="feeTypeSelect">
                    <option value="">-- Select Fee Type --</option>
                    @foreach($feeTypes as $feeType)
                        <option value="{{ $feeType->id }}" data-amount="{{ $feeType->amount }}" {{ old('fee_type_id') == $feeType->id ? 'selected' : '' }}>
                            {{ $feeType->name }} - ₹{{ number_format($feeType->amount, 2) }} ({{ $feeType->frequency_label }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid-2" style="gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Amount (₹) *</label>
                    <input type="number" name="amount" id="amountInput" class="form-control" value="{{ old('amount') }}"
                        required step="0.01" min="0">
                </div>

                <div class="form-group">
                    <label class="form-label">Discount (₹)</label>
                    <input type="number" name="discount" class="form-control" value="{{ old('discount', 0) }}" step="0.01"
                        min="0">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Due Date *</label>
                <input type="date" name="due_date" class="form-control"
                    value="{{ old('due_date', date('Y-m-d', strtotime('+30 days'))) }}" required>
            </div>

            <div style="padding: 20px; background: var(--bg-darker); border-radius: 12px; margin-bottom: 24px;">
                <h4 style="margin-bottom: 16px; color: var(--text-secondary);">Initial Payment (Optional)</h4>

                <div class="grid-2" style="gap: 20px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Amount Paid (₹)</label>
                        <input type="number" name="paid_amount" class="form-control" value="{{ old('paid_amount', 0) }}"
                            step="0.01" min="0">
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-control">
                            <option value="">-- Select --</option>
                            <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Card</option>
                            <option value="upi" {{ old('payment_method') == 'upi' ? 'selected' : '' }}>UPI</option>
                            <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                                Bank Transfer</option>
                            <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>Online</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 16px; margin-bottom: 0;">
                    <label class="form-label">Transaction ID</label>
                    <input type="text" name="transaction_id" class="form-control" value="{{ old('transaction_id') }}"
                        placeholder="Transaction reference number">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" class="form-control" rows="2"
                    placeholder="Any additional notes...">{{ old('remarks') }}</textarea>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-file-invoice"></i>
                    Create Invoice
                </button>
                <a href="{{ route('fee-payments.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.getElementById('feeTypeSelect').addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                const amount = selectedOption.dataset.amount;
                if (amount) {
                    document.getElementById('amountInput').value = amount;
                }
            });
        </script>
    @endpush
@endsection
@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')
    <div class="card" style="max-width: 700px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit" style="margin-right: 10px; color: var(--secondary);"></i>
                Edit Invoice: {{ $feePayment->invoice_number }}
            </h3>
        </div>

        <form action="{{ route('fee-payments.update', $feePayment) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Select Member *</label>
                <select name="member_id" class="form-control" required>
                    <option value="">-- Select Member --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id', $feePayment->member_id) == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} ({{ $member->member_id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Fee Type *</label>
                <select name="fee_type_id" class="form-control" required>
                    <option value="">-- Select Fee Type --</option>
                    @foreach($feeTypes as $feeType)
                        <option value="{{ $feeType->id }}" {{ old('fee_type_id', $feePayment->fee_type_id) == $feeType->id ? 'selected' : '' }}>
                            {{ $feeType->name }} - ₹{{ number_format($feeType->amount, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid-2" style="gap: 20px;">
                <div class="form-group">
                    <label class="form-label">Amount (₹) *</label>
                    <input type="number" name="amount" class="form-control" value="{{ old('amount', $feePayment->amount) }}"
                        required step="0.01" min="0">
                </div>

                <div class="form-group">
                    <label class="form-label">Discount (₹)</label>
                    <input type="number" name="discount" class="form-control"
                        value="{{ old('discount', $feePayment->discount) }}" step="0.01" min="0">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Due Date *</label>
                <input type="date" name="due_date" class="form-control"
                    value="{{ old('due_date', $feePayment->due_date->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Remarks</label>
                <textarea name="remarks" class="form-control" rows="2"
                    placeholder="Any additional notes...">{{ old('remarks', $feePayment->remarks) }}</textarea>
            </div>

            <div style="padding: 16px; background: var(--bg-darker); border-radius: 12px; margin-bottom: 24px;">
                <p style="color: var(--text-muted); margin-bottom: 8px;">Payment Status</p>
                <div style="display: flex; justify-content: space-between;">
                    <span>Paid: <strong
                            style="color: var(--secondary);">₹{{ number_format($feePayment->paid_amount, 2) }}</strong></span>
                    <span>Balance: <strong
                            style="color: var(--danger);">₹{{ number_format($feePayment->balance, 2) }}</strong></span>
                </div>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i>
                    Update Invoice
                </button>
                <a href="{{ route('fee-payments.show', $feePayment) }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Edit Fee Type')

@section('content')
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit" style="margin-right: 10px; color: var(--secondary);"></i>
                Edit Fee Type
            </h3>
        </div>

        <form action="{{ route('fee-types.update', $feeType) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Fee Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $feeType->name) }}" required
                    placeholder="e.g., Library Membership Fee">
            </div>

            <div class="form-group">
                <label class="form-label">Amount (₹) *</label>
                <input type="number" name="amount" class="form-control" value="{{ old('amount', $feeType->amount) }}"
                    required step="0.01" min="0" placeholder="Enter amount">
            </div>

            <div class="form-group">
                <label class="form-label">Frequency *</label>
                <select name="frequency" class="form-control" required>
                    <option value="one_time" {{ old('frequency', $feeType->frequency) == 'one_time' ? 'selected' : '' }}>One
                        Time</option>
                    <option value="monthly" {{ old('frequency', $feeType->frequency) == 'monthly' ? 'selected' : '' }}>Monthly
                    </option>
                    <option value="quarterly" {{ old('frequency', $feeType->frequency) == 'quarterly' ? 'selected' : '' }}>
                        Quarterly</option>
                    <option value="yearly" {{ old('frequency', $feeType->frequency) == 'yearly' ? 'selected' : '' }}>Yearly
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"
                    placeholder="Brief description of this fee">{{ old('description', $feeType->description) }}</textarea>
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $feeType->is_active) ? 'checked' : '' }} style="width: 20px; height: 20px; accent-color: var(--primary);">
                    <span>Active</span>
                </label>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i>
                    Update Fee Type
                </button>
                <a href="{{ route('fee-types.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
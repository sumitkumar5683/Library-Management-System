@extends('layouts.app')

@section('title', 'Add Fee Type')

@section('content')
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-file-invoice-dollar" style="margin-right: 10px; color: var(--secondary);"></i>
                Fee Type Information
            </h3>
        </div>

        <form action="{{ route('fee-types.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Fee Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required
                    placeholder="e.g., Library Membership Fee">
            </div>

            <div class="form-group">
                <label class="form-label">Amount (₹) *</label>
                <input type="number" name="amount" class="form-control" value="{{ old('amount') }}" required step="0.01"
                    min="0" placeholder="Enter amount">
            </div>

            <div class="form-group">
                <label class="form-label">Frequency *</label>
                <select name="frequency" class="form-control" required>
                    <option value="one_time" {{ old('frequency') == 'one_time' ? 'selected' : '' }}>One Time</option>
                    <option value="monthly" {{ old('frequency') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="quarterly" {{ old('frequency') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                    <option value="yearly" {{ old('frequency') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"
                    placeholder="Brief description of this fee">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                        style="width: 20px; height: 20px; accent-color: var(--primary);">
                    <span>Active</span>
                </label>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i>
                    Save Fee Type
                </button>
                <a href="{{ route('fee-types.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
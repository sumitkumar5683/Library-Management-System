@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="card" style="max-width: 800px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-cog" style="margin-right: 10px; color: var(--primary);"></i>
                Library Settings
            </h3>
        </div>

        <form action="{{ route('settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Library Name</label>
                <input type="text" name="library_name" class="form-control" value="{{ $settings['library_name'] }}"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label">Fine Per Day (₹)</label>
                <input type="number" name="fine_per_day" class="form-control" value="{{ $settings['fine_per_day'] }}"
                    min="0" step="0.01" required>
                <small style="color: var(--text-muted); margin-top: 8px; display: block;">
                    Amount charged for each day a book is overdue.
                </small>
            </div>

            <div class="form-group">
                <label class="form-label">Default Loan Period (Days)</label>
                <input type="number" name="default_loan_days" class="form-control"
                    value="{{ $settings['default_loan_days'] }}" min="1" max="60" required>
                <small style="color: var(--text-muted); margin-top: 8px; display: block;">
                    Default number of days a book can be borrowed.
                </small>
            </div>

            <div style="padding: 20px; background: var(--bg-darker); border-radius: 12px; margin-bottom: 24px;">
                <h4 style="margin-bottom: 16px; color: var(--text-secondary);">Book Limits by Membership Type</h4>

                <div class="grid-3" style="gap: 16px;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Standard Members</label>
                        <input type="number" name="max_books_standard" class="form-control"
                            value="{{ $settings['max_books_standard'] }}" min="1" max="20" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Premium Members</label>
                        <input type="number" name="max_books_premium" class="form-control"
                            value="{{ $settings['max_books_premium'] }}" min="1" max="30" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Student Members</label>
                        <input type="number" name="max_books_student" class="form-control"
                            value="{{ $settings['max_books_student'] }}" min="1" max="10" required>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i>
                Save Settings
            </button>
        </form>
    </div>
@endsection
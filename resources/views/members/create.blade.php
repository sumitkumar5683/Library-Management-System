@extends('layouts.app')

@section('title', 'Add New Member')

@section('content')
    <div class="card" style="max-width: 800px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-plus" style="margin-right: 10px; color: var(--primary);"></i>
                Member Information
            </h3>
        </div>

        <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required
                    placeholder="Enter full name">
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required
                        placeholder="Enter email address">
                </div>

                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}"
                        placeholder="Enter phone number">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3"
                    placeholder="Enter full address">{{ old('address') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Membership Type *</label>
                <select name="membership_type" class="form-control" required>
                    <option value="standard" {{ old('membership_type') == 'standard' ? 'selected' : '' }}>Standard (5 books
                        max)</option>
                    <option value="premium" {{ old('membership_type') == 'premium' ? 'selected' : '' }}>Premium (10 books max)
                    </option>
                    <option value="student" {{ old('membership_type') == 'student' ? 'selected' : '' }}>Student (3 books max)
                    </option>
                </select>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Membership Start Date *</label>
                    <input type="date" name="membership_start" class="form-control"
                        value="{{ old('membership_start', date('Y-m-d')) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Membership End Date *</label>
                    <input type="date" name="membership_end" class="form-control"
                        value="{{ old('membership_end', date('Y-m-d', strtotime('+1 year'))) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Photo</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
                <small style="color: var(--text-muted); margin-top: 8px; display: block;">
                    Accepted formats: JPEG, PNG, JPG. Max size: 2MB
                </small>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i>
                    Save Member
                </button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
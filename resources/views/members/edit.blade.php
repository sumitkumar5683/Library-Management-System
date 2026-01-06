@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')
    <div class="card" style="max-width: 800px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-edit" style="margin-right: 10px; color: var(--primary);"></i>
                Edit Member
            </h3>
        </div>

        <form action="{{ route('members.update', $member) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Member ID</label>
                <input type="text" class="form-control" value="{{ $member->member_id }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $member->name) }}" required
                    placeholder="Enter full name">
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $member->email) }}"
                        required placeholder="Enter email address">
                </div>

                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $member->phone) }}"
                        placeholder="Enter phone number">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3"
                    placeholder="Enter full address">{{ old('address', $member->address) }}</textarea>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Membership Type *</label>
                    <select name="membership_type" class="form-control" required>
                        <option value="standard" {{ old('membership_type', $member->membership_type) == 'standard' ? 'selected' : '' }}>Standard (5 books max)</option>
                        <option value="premium" {{ old('membership_type', $member->membership_type) == 'premium' ? 'selected' : '' }}>Premium (10 books max)</option>
                        <option value="student" {{ old('membership_type', $member->membership_type) == 'student' ? 'selected' : '' }}>Student (3 books max)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>Active
                        </option>
                        <option value="expired" {{ old('status', $member->status) == 'expired' ? 'selected' : '' }}>Expired
                        </option>
                        <option value="suspended" {{ old('status', $member->status) == 'suspended' ? 'selected' : '' }}>
                            Suspended</option>
                    </select>
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Membership Start Date *</label>
                    <input type="date" name="membership_start" class="form-control"
                        value="{{ old('membership_start', $member->membership_start->format('Y-m-d')) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Membership End Date *</label>
                    <input type="date" name="membership_end" class="form-control"
                        value="{{ old('membership_end', $member->membership_end->format('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Photo</label>
                @if($member->photo)
                    <div style="margin-bottom: 12px;">
                        <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}"
                            style="max-width: 100px; border-radius: 8px;">
                    </div>
                @endif
                <input type="file" name="photo" class="form-control" accept="image/*">
                <small style="color: var(--text-muted); margin-top: 8px; display: block;">
                    Leave empty to keep current photo.
                </small>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i>
                    Update Member
                </button>
                <a href="{{ route('members.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
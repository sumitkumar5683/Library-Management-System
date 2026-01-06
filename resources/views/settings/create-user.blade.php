@extends('layouts.app')

@section('title', 'Add New User')

@section('content')
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-plus" style="margin-right: 10px; color: var(--primary);"></i>
                Create New User
            </h3>
        </div>

        <form action="{{ route('settings.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required
                    placeholder="Enter full name">
            </div>

            <div class="form-group">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required
                    placeholder="Enter email address">
            </div>

            <div class="form-group">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter password"
                    minlength="8">
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password *</label>
                <input type="password" name="password_confirmation" class="form-control" required
                    placeholder="Confirm password">
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i>
                    Create User
                </button>
                <a href="{{ route('settings.users') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
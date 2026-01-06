@extends('layouts.app')

@section('title', 'Issue Book')

@section('content')
    <div class="card" style="max-width: 700px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-hand-holding" style="margin-right: 10px; color: var(--primary);"></i>
                Issue Book to Member
            </h3>
        </div>

        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Select Book *</label>
                <select name="book_id" class="form-control" required id="bookSelect">
                    <option value="">Search and select a book...</option>
                    @foreach($books as $book)
                        <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                            {{ $book->title }} by {{ $book->author }} ({{ $book->available_copies }} available) - ISBN:
                            {{ $book->isbn }}
                        </option>
                    @endforeach
                </select>
                @if($books->count() == 0)
                    <small style="color: var(--warning); margin-top: 8px; display: block;">
                        <i class="fas fa-exclamation-triangle"></i> No available books at the moment.
                    </small>
                @endif
            </div>

            <div class="form-group">
                <label class="form-label">Select Member *</label>
                <select name="member_id" class="form-control" required id="memberSelect">
                    <option value="">Search and select a member...</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                            {{ $member->name }} - {{ $member->member_id }} ({{ $member->email }})
                        </option>
                    @endforeach
                </select>
                @if($members->count() == 0)
                    <small style="color: var(--warning); margin-top: 8px; display: block;">
                        <i class="fas fa-exclamation-triangle"></i> No active members available.
                    </small>
                @endif
            </div>

            <div class="form-group">
                <label class="form-label">Due Date *</label>
                <input type="date" name="due_date" class="form-control"
                    value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}"
                    min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                <small style="color: var(--text-muted); margin-top: 8px; display: block;">
                    Default loan period is 14 days.
                </small>
            </div>

            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3"
                    placeholder="Any additional notes...">{{ old('notes') }}</textarea>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg" {{ $books->count() == 0 || $members->count() == 0 ? 'disabled' : '' }}>
                    <i class="fas fa-check"></i>
                    Issue Book
                </button>
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
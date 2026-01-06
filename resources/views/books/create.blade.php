@extends('layouts.app')

@section('title', 'Add New Book')

@section('content')
    <div class="card" style="max-width: 800px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-book" style="margin-right: 10px; color: var(--primary);"></i>
                Book Information
            </h3>
        </div>

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">ISBN *</label>
                    <input type="text" name="isbn" class="form-control" value="{{ old('isbn') }}" required
                        placeholder="Enter ISBN">
                </div>

                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Book Title *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required
                    placeholder="Enter book title">
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Author *</label>
                    <input type="text" name="author" class="form-control" value="{{ old('author') }}" required
                        placeholder="Enter author name">
                </div>

                <div class="form-group">
                    <label class="form-label">Publisher</label>
                    <input type="text" name="publisher" class="form-control" value="{{ old('publisher') }}"
                        placeholder="Enter publisher name">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Published Year</label>
                    <input type="number" name="published_year" class="form-control" value="{{ old('published_year') }}"
                        min="1000" max="{{ date('Y') }}" placeholder="e.g., 2024">
                </div>

                <div class="form-group">
                    <label class="form-label">Total Copies *</label>
                    <input type="number" name="total_copies" class="form-control" value="{{ old('total_copies', 1) }}"
                        min="1" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Location (Shelf/Rack)</label>
                <input type="text" name="location" class="form-control" value="{{ old('location') }}"
                    placeholder="e.g., Shelf A-12">
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"
                    placeholder="Enter book description">{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Cover Image</label>
                <input type="file" name="cover_image" class="form-control" accept="image/*">
                <small style="color: var(--text-muted); margin-top: 8px; display: block;">
                    Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB
                </small>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i>
                    Save Book
                </button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
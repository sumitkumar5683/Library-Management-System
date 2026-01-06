@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
    <div class="card" style="max-width: 800px;">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit" style="margin-right: 10px; color: var(--primary);"></i>
                Edit Book
            </h3>
        </div>

        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">ISBN *</label>
                    <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}" required
                        placeholder="Enter ISBN">
                </div>

                <div class="form-group">
                    <label class="form-label">Category *</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Book Title *</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required
                    placeholder="Enter book title">
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Author *</label>
                    <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}"
                        required placeholder="Enter author name">
                </div>

                <div class="form-group">
                    <label class="form-label">Publisher</label>
                    <input type="text" name="publisher" class="form-control"
                        value="{{ old('publisher', $book->publisher) }}" placeholder="Enter publisher name">
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Published Year</label>
                    <input type="number" name="published_year" class="form-control"
                        value="{{ old('published_year', $book->published_year) }}" min="1000" max="{{ date('Y') }}"
                        placeholder="e.g., 2024">
                </div>

                <div class="form-group">
                    <label class="form-label">Total Copies *</label>
                    <input type="number" name="total_copies" class="form-control"
                        value="{{ old('total_copies', $book->total_copies) }}" min="1" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Location (Shelf/Rack)</label>
                <input type="text" name="location" class="form-control" value="{{ old('location', $book->location) }}"
                    placeholder="e.g., Shelf A-12">
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"
                    placeholder="Enter book description">{{ old('description', $book->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Cover Image</label>
                @if($book->cover_image)
                    <div style="margin-bottom: 12px;">
                        <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                            style="max-width: 150px; border-radius: 8px;">
                    </div>
                @endif
                <input type="file" name="cover_image" class="form-control" accept="image/*">
                <small style="color: var(--text-muted); margin-top: 8px; display: block;">
                    Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB. Leave empty to keep current image.
                </small>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 32px;">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i>
                    Update Book
                </button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary btn-lg">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
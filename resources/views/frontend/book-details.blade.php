@extends('frontend.layout')

@section('title', $book->title)

    @section('content')
        <!-- Page Header -->
        <section style="padding: 140px 0 60px; background: var(--bg-section);">
            <div class="container">
                <nav style="margin-bottom: 24px;">
                    <a href="{{ route('catalog') }}" style="color: var(--text-secondary); font-size: 0.9rem;">
                        <i class="fas fa-arrow-left" style="margin-right: 8px;"></i>
                        Back to Catalog
                    </a>
                </nav>

                <div style="display: grid; grid-template-columns: 300px 1fr; gap: 60px; align-items: start;">
                    <!-- Book Cover -->
                    <div style="position: sticky; top: 120px;">
                        <div
                            style="aspect-ratio: 3/4; background: var(--gradient-1); border-radius: 20px; overflow: hidden; box-shadow: var(--shadow-lg);">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <div
                                    style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-book" style="font-size: 5rem; color: rgba(255,255,255,0.3);"></i>
                                </div>
                            @endif
                        </div>

                        @if($book->available_copies > 0)
                            <div
                                style="margin-top: 24px; padding: 20px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: 12px; text-align: center;">
                                <i class="fas fa-check-circle"
                                    style="font-size: 1.5rem; color: var(--accent); margin-bottom: 8px;"></i>
                                <p style="font-weight: 600; color: var(--accent);">{{ $book->available_copies }} of
                                    {{ $book->total_copies }} copies available</p>
                            </div>
                        @else
                            <div
                                style="margin-top: 24px; padding: 20px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 12px; text-align: center;">
                                <i class="fas fa-times-circle" style="font-size: 1.5rem; color: #EF4444; margin-bottom: 8px;"></i>
                                <p style="font-weight: 600; color: #EF4444;">Currently Unavailable</p>
                            </div>
                        @endif
                    </div>

                    <!-- Book Details -->
                    <div>
                        <span
                            style="display: inline-block; padding: 6px 16px; background: rgba(139, 92, 246, 0.15); border-radius: 20px; font-size: 0.85rem; color: var(--primary-light); margin-bottom: 16px;">
                            {{ $book->category->name ?? 'General' }}
                        </span>

                        <h1 style="font-size: 2.75rem; margin-bottom: 12px;">{{ $book->title }}</h1>
                        <p style="font-size: 1.25rem; color: var(--text-secondary); margin-bottom: 32px;">by <span
                                style="color: var(--primary-light);">{{ $book->author }}</span></p>

                        <!-- Book Info Grid -->
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 40px;">
                            <div
                                style="padding: 20px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px;">
                                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 4px;">ISBN</p>
                                <p style="font-weight: 600;">{{ $book->isbn }}</p>
                            </div>

                            @if($book->publisher)
                                <div
                                    style="padding: 20px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px;">
                                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 4px;">Publisher</p>
                                    <p style="font-weight: 600;">{{ $book->publisher }}</p>
                                </div>
                            @endif

                            @if($book->published_year)
                                <div
                                    style="padding: 20px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px;">
                                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 4px;">Published Year</p>
                                    <p style="font-weight: 600;">{{ $book->published_year }}</p>
                                </div>
                            @endif

                            @if($book->location)
                                <div
                                    style="padding: 20px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px;">
                                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 4px;">Location</p>
                                    <p style="font-weight: 600;">{{ $book->location }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Description -->
                        @if($book->description)
                            <div style="margin-bottom: 40px;">
                                <h3 style="font-size: 1.25rem; margin-bottom: 16px;">Description</h3>
                                <p style="color: var(--text-secondary); white-space: pre-line; line-height: 1.8;">
                                    {{ $book->description }}</p>
                            </div>
                        @endif

                        <!-- How to Borrow -->
                        <div
                            style="padding: 30px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px;">
                            <h3 style="font-size: 1.25rem; margin-bottom: 20px;">
                                <i class="fas fa-info-circle" style="margin-right: 10px; color: var(--primary-light);"></i>
                                How to Borrow
                            </h3>
                            <div style="display: grid; gap: 16px;">
                                <div style="display: flex; align-items: center; gap: 16px;">
                                    <div
                                        style="width: 32px; height: 32px; background: var(--gradient-1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; font-weight: 600;">
                                        1</div>
                                    <p style="color: var(--text-secondary);">Visit our library with your membership card</p>
                                </div>
                                <div style="display: flex; align-items: center; gap: 16px;">
                                    <div
                                        style="width: 32px; height: 32px; background: var(--gradient-1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; font-weight: 600;">
                                        2</div>
                                    <p style="color: var(--text-secondary);">Find the book at location:
                                        <strong>{{ $book->location ?? 'Ask librarian' }}</strong></p>
                                </div>
                                <div style="display: flex; align-items: center; gap: 16px;">
                                    <div
                                        style="width: 32px; height: 32px; background: var(--gradient-1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; font-weight: 600;">
                                        3</div>
                                    <p style="color: var(--text-secondary);">Present the book at the checkout counter</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Related Books -->
        @if($relatedBooks->count() > 0)
            <section style="padding: 80px 0; background: var(--bg-dark);">
                <div class="container">
                    <h2 style="font-size: 1.75rem; margin-bottom: 32px;">Related Books</h2>
                    <div class="books-grid">
                        @foreach($relatedBooks as $related)
                            <a href="{{ route('book.details', $related) }}" class="book-card">
                                <div class="book-cover">
                                    @if($related->cover_image)
                                        <img src="{{ asset('storage/' . $related->cover_image) }}" alt="{{ $related->title }}">
                                    @else
                                        <i class="fas fa-book"></i>
                                    @endif
                                </div>
                                <div class="book-info">
                                    <p class="book-category">{{ $related->category->name ?? 'General' }}</p>
                                    <h4 class="book-title">{{ $related->title }}</h4>
                                    <p class="book-author">by {{ $related->author }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @endsection

    @push('styles')
        <style>
            @media (max-width: 768px) {
                section>.container>div {
                    grid-template-columns: 1fr !important;
                }

                section>.container>div>div:first-child {
                    position: static !important;
                    max-width: 250px;
                    margin: 0 auto;
                }
            }
        </style>
    @endpush
@endsection
@extends('frontend.layout')

@section('title', 'Welcome to LibraryPro')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <div class="hero-badge">
                        <i class="fas fa-sparkles"></i>
                        <span>Private Library Management</span>
                    </div>
                    <h1 class="hero-title">
                        Discover Your Next <span>Great Read</span>
                    </h1>
                    <p class="hero-desc">
                        Explore our vast collection of books across multiple genres. Your gateway to knowledge,
                        imagination, and endless learning opportunities.
                    </p>
                    <div class="hero-buttons">
                        <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-book-open"></i>
                            Browse Catalog
                        </a>
                        <a href="{{ route('about') }}" class="btn btn-outline btn-lg">
                            Learn More
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <div class="hero-stat-value">{{ number_format($stats['total_books']) }}+</div>
                            <div class="hero-stat-label">Books</div>
                        </div>
                        <div class="hero-stat">
                            <div class="hero-stat-value">{{ number_format($stats['total_members']) }}+</div>
                            <div class="hero-stat-label">Members</div>
                        </div>
                        <div class="hero-stat">
                            <div class="hero-stat-value">{{ number_format($stats['total_categories']) }}+</div>
                            <div class="hero-stat-label">Categories</div>
                        </div>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="hero-image-wrapper">
                        <div class="hero-books">
                            <div class="hero-book"><i class="fas fa-book"></i></div>
                            <div class="hero-book"><i class="fas fa-book"></i></div>
                            <div class="hero-book"><i class="fas fa-book"></i></div>
                        </div>

                        <div class="floating-card card-1">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <span>Easy Borrowing</span>
                                <p style="font-size: 0.8rem; color: var(--text-muted);">Quick & Simple</p>
                            </div>
                        </div>

                        <div class="floating-card card-2">
                            <i class="fas fa-users"></i>
                            <div>
                                <span>{{ $stats['total_members'] }}+ Members</span>
                                <p style="font-size: 0.8rem; color: var(--text-muted);">Join Today</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-star"></i>
                    <span>Why Choose Us</span>
                </div>
                <h2 class="section-title">Everything You Need in <span>One Place</span></h2>
                <p class="section-desc">Experience the best library management with our cutting-edge features designed for
                    book lovers.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="feature-title">Easy Search</h3>
                    <p class="feature-desc">Find any book instantly with our powerful search feature. Search by title,
                        author, ISBN, or category.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <h3 class="feature-title">Quick Borrowing</h3>
                    <p class="feature-desc">Borrow books with just a few clicks. Track your borrowings and due dates
                        effortlessly.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3 class="feature-title">Multiple Categories</h3>
                    <p class="feature-desc">Explore books across various genres - Fiction, Science, Technology, History, and
                        more.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    @if($categories->count() > 0)
        <section class="categories">
            <div class="container">
                <div class="section-header">
                    <div class="section-badge">
                        <i class="fas fa-layer-group"></i>
                        <span>Browse by Category</span>
                    </div>
                    <h2 class="section-title">Popular <span>Categories</span></h2>
                    <p class="section-desc">Explore our diverse collection organized by your favorite genres.</p>
                </div>

                <div class="categories-grid">
                    @php
                        $icons = ['fa-book', 'fa-atom', 'fa-laptop-code', 'fa-landmark', 'fa-brain', 'fa-child'];
                    @endphp
                    @foreach($categories as $index => $category)
                        <a href="{{ route('catalog') }}?category={{ $category->id }}" class="category-card">
                            <div class="category-icon">
                                <i class="fas {{ $icons[$index % count($icons)] }}"></i>
                            </div>
                            <h4 class="category-name">{{ $category->name }}</h4>
                            <p class="category-count">{{ $category->books_count }} Books</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Featured Books Section -->
    @if($featuredBooks->count() > 0)
        <section class="books">
            <div class="container">
                <div class="section-header">
                    <div class="section-badge">
                        <i class="fas fa-fire"></i>
                        <span>New Arrivals</span>
                    </div>
                    <h2 class="section-title">Featured <span>Books</span></h2>
                    <p class="section-desc">Check out our latest additions to the library collection.</p>
                </div>

                <div class="books-grid">
                    @foreach($featuredBooks->take(8) as $book)
                        <a href="{{ route('book.details', $book) }}" class="book-card">
                            <div class="book-cover">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                                @else
                                    <i class="fas fa-book"></i>
                                @endif
                                @if($book->available_copies > 0)
                                    <span class="book-badge">Available</span>
                                @else
                                    <span class="book-badge" style="background: rgba(239, 68, 68, 0.8);">Borrowed</span>
                                @endif
                            </div>
                            <div class="book-info">
                                <p class="book-category">{{ $book->category->name ?? 'General' }}</p>
                                <h4 class="book-title">{{ $book->title }}</h4>
                                <p class="book-author">by {{ $book->author }}</p>
                                <div class="book-footer">
                                    @if($book->available_copies > 0)
                                        <span class="book-status">{{ $book->available_copies }} available</span>
                                    @else
                                        <span class="book-status unavailable">Unavailable</span>
                                    @endif
                                    <span class="book-link">
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div style="text-align: center; margin-top: 48px;">
                    <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg">
                        View All Books
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <div class="cta-content">
                <div class="cta-text">
                    <h2>Become a Member <span
                            style="background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Today</span>
                    </h2>
                    <p>Join our library and get access to thousands of books, exclusive events, and a community of book
                        lovers.</p>
                    <div class="cta-features">
                        <div class="cta-feature">
                            <i class="fas fa-check"></i>
                            <span>Unlimited Borrowing</span>
                        </div>
                        <div class="cta-feature">
                            <i class="fas fa-check"></i>
                            <span>No Hidden Fees</span>
                        </div>
                        <div class="cta-feature">
                            <i class="fas fa-check"></i>
                            <span>Priority Access</span>
                        </div>
                        <div class="cta-feature">
                            <i class="fas fa-check"></i>
                            <span>24/7 Support</span>
                        </div>
                    </div>
                    <div style="margin-top: 32px;">
                        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus"></i>
                            Register Now
                        </a>
                    </div>
                </div>

                <div class="cta-image">
                    <div
                        style="background: var(--gradient-1); border-radius: 24px; padding: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-book-open" style="font-size: 8rem; color: rgba(255,255,255,0.3);"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@extends('frontend.layout')

@section('title', 'About Us')

@section('content')
    <!-- Page Header -->
    <section style="padding: 140px 0 80px; background: var(--bg-section); position: relative; overflow: hidden;">
        <div
            style="position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, rgba(139, 92, 246, 0.2) 0%, transparent 70%); top: -100px; right: -100px;">
        </div>
        <div class="container" style="position: relative;">
            <div class="section-header" style="margin-bottom: 0;">
                <div class="section-badge">
                    <i class="fas fa-heart"></i>
                    <span>About Us</span>
                </div>
                <h1 class="section-title">Our Story, Your <span>Journey</span></h1>
                <p class="section-desc">Discover the passion behind LibraryPro and our commitment to spreading knowledge.
                </p>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section style="padding: 80px 0;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                <div>
                    <h2 style="font-size: 2.25rem; margin-bottom: 24px;">A Place Where Knowledge <span
                            style="background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Comes
                            Alive</span></h2>
                    <p style="color: var(--text-secondary); margin-bottom: 20px; font-size: 1.1rem; line-height: 1.8;">
                        LibraryPro is more than just a library management system – it's a gateway to endless knowledge and
                        imagination. Founded with a passion for books and reading, we strive to make literature accessible
                        to everyone.
                    </p>
                    <p style="color: var(--text-secondary); margin-bottom: 20px; font-size: 1.1rem; line-height: 1.8;">
                        Our mission is to create a seamless experience for book lovers, making it easy to discover, borrow,
                        and explore a vast collection of books across various genres.
                    </p>
                    <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.8;">
                        Whether you're a student seeking academic resources, a professional looking for industry insights,
                        or simply someone who loves to read, LibraryPro has something for everyone.
                    </p>
                </div>
                <div style="position: relative;">
                    <div
                        style="background: var(--gradient-1); border-radius: 24px; padding: 80px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-book-reader" style="font-size: 10rem; color: rgba(255,255,255,0.3);"></i>
                    </div>
                    <div
                        style="position: absolute; bottom: -30px; left: -30px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; padding: 24px; box-shadow: var(--shadow-lg);">
                        <div style="font-size: 2rem; font-weight: 700; color: var(--primary-light); margin-bottom: 4px;">10+
                        </div>
                        <div style="color: var(--text-secondary);">Years of Excellence</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section style="padding: 80px 0; background: var(--bg-section);">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 30px;">
                <div
                    style="text-align: center; padding: 40px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px;">
                    <div
                        style="width: 70px; height: 70px; background: rgba(139, 92, 246, 0.15); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-book" style="font-size: 1.75rem; color: var(--primary-light);"></i>
                    </div>
                    <div
                        style="font-size: 2.5rem; font-weight: 700; background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 8px;">
                        {{ number_format($stats['total_books']) }}+
                    </div>
                    <div style="color: var(--text-secondary);">Books in Collection</div>
                </div>

                <div
                    style="text-align: center; padding: 40px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px;">
                    <div
                        style="width: 70px; height: 70px; background: rgba(16, 185, 129, 0.15); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-users" style="font-size: 1.75rem; color: var(--accent);"></i>
                    </div>
                    <div
                        style="font-size: 2.5rem; font-weight: 700; background: var(--gradient-2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 8px;">
                        {{ number_format($stats['total_members']) }}+
                    </div>
                    <div style="color: var(--text-secondary);">Happy Members</div>
                </div>

                <div
                    style="text-align: center; padding: 40px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px;">
                    <div
                        style="width: 70px; height: 70px; background: rgba(245, 158, 11, 0.15); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-layer-group" style="font-size: 1.75rem; color: var(--secondary);"></i>
                    </div>
                    <div
                        style="font-size: 2.5rem; font-weight: 700; background: var(--gradient-3); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 8px;">
                        {{ number_format($stats['total_categories']) }}+
                    </div>
                    <div style="color: var(--text-secondary);">Categories</div>
                </div>

                <div
                    style="text-align: center; padding: 40px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 20px;">
                    <div
                        style="width: 70px; height: 70px; background: rgba(59, 130, 246, 0.15); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="fas fa-clock" style="font-size: 1.75rem; color: #3B82F6;"></i>
                    </div>
                    <div
                        style="font-size: 2.5rem; font-weight: 700; background: linear-gradient(135deg, #3B82F6, #8B5CF6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 8px;">
                        24/7</div>
                    <div style="color: var(--text-secondary);">Online Access</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section style="padding: 80px 0;">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">
                    <i class="fas fa-gem"></i>
                    <span>Our Values</span>
                </div>
                <h2 class="section-title">What We <span>Believe In</span></h2>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-universal-access"></i>
                    </div>
                    <h3 class="feature-title">Accessibility</h3>
                    <p class="feature-desc">We believe knowledge should be accessible to everyone, regardless of background
                        or location.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="feature-title">Community</h3>
                    <p class="feature-desc">Building a vibrant community of readers who share their love for books and
                        learning.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-rocket"></i>
                    </div>
                    <h3 class="feature-title">Innovation</h3>
                    <p class="feature-desc">Constantly improving our services to provide the best library experience
                        possible.</p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        @media (max-width: 768px) {
            section>.container>div[style*="grid-template-columns: 1fr 1fr"] {
                grid-template-columns: 1fr !important;
            }

            section>.container>div[style*="grid-template-columns: repeat(4"] {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }
    </style>
@endpush
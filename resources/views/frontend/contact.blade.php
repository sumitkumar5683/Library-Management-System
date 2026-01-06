@extends('frontend.layout')

@section('title', 'Contact Us')

@section('content')
    <!-- Page Header -->
    <section style="padding: 140px 0 60px; background: var(--bg-section);">
        <div class="container">
            <div class="section-header" style="margin-bottom: 0;">
                <div class="section-badge">
                    <i class="fas fa-envelope"></i>
                    <span>Get In Touch</span>
                </div>
                <h1 class="section-title">Contact <span>Us</span></h1>
                <p class="section-desc">Have questions? We'd love to hear from you. Send us a message and we'll respond as
                    soon as possible.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section style="padding: 60px 0 100px;">
        <div class="container">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px;">
                <!-- Contact Form -->
                <div>
                    <h2 style="font-size: 1.75rem; margin-bottom: 32px;">Send us a Message</h2>

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div
                            style="padding: 16px 24px; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 12px; margin-bottom: 24px; color: #EF4444;">
                            <ul style="margin: 0; padding-left: 20px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label class="form-label">Your Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required
                                placeholder="Enter your name">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required
                                placeholder="Enter your email">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Subject *</label>
                            <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required
                                placeholder="What is this regarding?">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" required
                                placeholder="Write your message here...">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i>
                            Send Message
                        </button>
                    </form>
                </div>

                <!-- Contact Info -->
                <div>
                    <h2 style="font-size: 1.75rem; margin-bottom: 32px;">Contact Information</h2>

                    <div style="display: flex; flex-direction: column; gap: 24px; margin-bottom: 40px;">
                        <div
                            style="display: flex; gap: 20px; padding: 24px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px;">
                            <div
                                style="width: 56px; height: 56px; background: rgba(139, 92, 246, 0.15); border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-map-marker-alt"
                                    style="font-size: 1.25rem; color: var(--primary-light);"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 1rem; margin-bottom: 4px; font-family: 'Inter', sans-serif;">Our
                                    Location</h4>
                                <p style="color: var(--text-secondary);">123 Library Street, Knowledge City, State 12345</p>
                            </div>
                        </div>

                        <div
                            style="display: flex; gap: 20px; padding: 24px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px;">
                            <div
                                style="width: 56px; height: 56px; background: rgba(16, 185, 129, 0.15); border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-phone" style="font-size: 1.25rem; color: var(--accent);"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 1rem; margin-bottom: 4px; font-family: 'Inter', sans-serif;">Phone
                                    Number</h4>
                                <p style="color: var(--text-secondary);">+91 123 456 7890</p>
                            </div>
                        </div>

                        <div
                            style="display: flex; gap: 20px; padding: 24px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px;">
                            <div
                                style="width: 56px; height: 56px; background: rgba(245, 158, 11, 0.15); border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-envelope" style="font-size: 1.25rem; color: var(--secondary);"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 1rem; margin-bottom: 4px; font-family: 'Inter', sans-serif;">Email
                                    Address</h4>
                                <p style="color: var(--text-secondary);">info@librarypro.com</p>
                            </div>
                        </div>

                        <div
                            style="display: flex; gap: 20px; padding: 24px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px;">
                            <div
                                style="width: 56px; height: 56px; background: rgba(59, 130, 246, 0.15); border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="fas fa-clock" style="font-size: 1.25rem; color: #3B82F6;"></i>
                            </div>
                            <div>
                                <h4 style="font-size: 1rem; margin-bottom: 4px; font-family: 'Inter', sans-serif;">Opening
                                    Hours</h4>
                                <p style="color: var(--text-secondary);">Mon - Sat: 9:00 AM - 8:00 PM<br>Sunday: 10:00 AM -
                                    5:00 PM</p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <h3 style="font-size: 1.1rem; margin-bottom: 16px; font-family: 'Inter', sans-serif;">Follow Us</h3>
                    <div style="display: flex; gap: 12px;">
                        <a href="#"
                            style="width: 50px; height: 50px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: var(--text-secondary); transition: var(--transition);">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#"
                            style="width: 50px; height: 50px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: var(--text-secondary); transition: var(--transition);">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#"
                            style="width: 50px; height: 50px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: var(--text-secondary); transition: var(--transition);">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#"
                            style="width: 50px; height: 50px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 14px; display: flex; align-items: center; justify-content: center; color: var(--text-secondary); transition: var(--transition);">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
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
        }
    </style>
@endpush
@extends('layouts/site')

@section('title', 'Contact Us')

@section('content')
<!-- Page Hero -->
<div class="page-hero" style="background-image: url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?q=80&w=1600');">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <h1>Contact Us</h1>
        <p>Get in touch with our merchandising team for production inquiries, partnerships, and business collaborations.</p>
        <div class="breadcrumb">
            <a href="/">Home</a> <span>/</span> <span>Contact Us</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Left: Contact Info Card -->
            <div class="contact-card">
                <div>
                    <h3 style="font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; color: #fff; margin-bottom: 10px;">Corporate Headquarters</h3>
                    <p style="font-size: 14px; color: rgba(255,255,255,0.6);">Reach out to our merchandising team for production booking, partnerships, and general inquiries.</p>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="contact-item-details">
                        <h4>Office Address</h4>
                        <p>{{ $contact ? $contact->address : 'Plot 12, Sector 3, Uttara, Dhaka-1230, Bangladesh' }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="contact-item-details">
                        <h4>Phone Number</h4>
                        <p>{{ $contact ? $contact->phone : '+880 2 8932456' }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="contact-item-details">
                        <h4>Email Address</h4>
                        <p>{{ $contact ? $contact->email : 'info@texeurop.com' }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="contact-item-details">
                        <h4>Working Hours</h4>
                        <p>Sun - Thu: 8:00 AM - 5:00 PM (Bangladesh Time)</p>
                    </div>
                </div>

                @if($contact && $contact->map_iframe)
                    <div style="border-radius: 8px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                        {!! $contact->map_iframe !!}
                    </div>
                @endif
            </div>

            <!-- Right: Contact Form -->
            <div>
                <h3 style="font-family: 'Montserrat', sans-serif; font-size: 26px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">Send Us a Message</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 30px;">Fill out the form below and our team will respond within 24-48 hours.</p>

                <form action="{{ route('site.contact.submit') }}" method="POST">
                    @csrf

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Your full name" value="{{ old('name') }}" required>
                            @error('name')
                                <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="your@email.com" value="{{ old('email') }}" required>
                            @error('email')
                                <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" id="subject" name="subject" class="form-control" placeholder="e.g. Knitwear Production Inquiry" value="{{ old('subject') }}">
                        @error('subject')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">Message Details *</label>
                        <textarea id="message" name="message" class="form-control" rows="6" placeholder="Describe your production requirements, order quantities, fabric specifications..." required>{{ old('message') }}</textarea>
                        @error('message')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-paper-plane"></i> Send Inquiry
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Office Locations -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Our Locations</div>
            <h2 class="section-title">Global Presence</h2>
            <p class="section-subtitle">Representative offices serving clients across major fashion markets worldwide.</p>
        </div>

        <div class="why-grid">
            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-building"></i></div>
                <h3>Head Office - Bangladesh</h3>
                <p>Plot 12, Sector 3, Uttara, Dhaka-1230, Bangladesh<br>Phone: +880 2 8932456</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-earth-americas"></i></div>
                <h3>USA Representative</h3>
                <p>New York Office, 5th Avenue, Manhattan<br>Phone: +1 (212) 555-0123</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-earth-europe"></i></div>
                <h3>Europe Representative</h3>
                <p>London Office, Oxford Street, UK<br>Phone: +44 20 7946 0958</p>
            </div>
        </div>
    </div>
</section>
@endsection

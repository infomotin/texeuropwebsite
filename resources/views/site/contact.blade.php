@extends('layouts/site')

@section('title', 'Contact Us - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

@section('styles')
<style>
    .page-hero-custom {
        position: relative; min-height: 400px;
        background: linear-gradient(135deg, #0C2340 0%, #1B6B6D 100%);
        display: flex; align-items: center; overflow: hidden;
    }
    .page-hero-custom::before {
        content: ''; position: absolute; top: -30%; right: -10%;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(200,151,62,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .page-hero-custom .hero-inner {
        position: relative; z-index: 2; max-width: 1200px;
        margin: 0 auto; padding: 80px 24px; width: 100%;
    }
    .page-hero-custom h1 { font-size: 44px; font-weight: 800; color: #fff; margin-bottom: 12px; }
    .page-hero-custom h1 .highlight { color: var(--accent); }
    .page-hero-custom p { font-size: 17px; color: rgba(255,255,255,0.7); max-width: 600px; line-height: 1.7; }
    .page-hero-custom .breadcrumb { margin-top: 20px; font-size: 13px; color: rgba(255,255,255,0.45); }
    .page-hero-custom .breadcrumb a { color: rgba(255,255,255,0.65); }
    .page-hero-custom .breadcrumb a:hover { color: var(--accent); }

    @media (max-width: 768px) {
        .page-hero-custom h1 { font-size: 30px; }
    }
</style>
@endsection

@section('content')
<div class="page-hero-custom">
    <div class="hero-inner">
        <div class="breadcrumb"><a href="/">Home</a> <span>/</span> <span>Contact</span></div>
        <h1>Get in <span class="highlight">Touch</span></h1>
        <p>Connect with us for inquiries, quotes, and partnership opportunities.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Left: Contact Info Card -->
            <div class="contact-card">
                <div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #fff; margin-bottom: 8px;">Headquarters</h3>
                    <p style="font-size: 14px; color: rgba(255,255,255,0.5);">We're here to help with your sourcing needs.</p>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="contact-item-details">
                        <h4>Office Address</h4>
                        <p>{{ $siteBasic['contact_address'] ?: ($contact ? $contact->address : 'Vogra, Joydevpur, Gazipur, Bangladesh') }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="contact-item-details">
                        <h4>Phone</h4>
                        <p>{{ $siteBasic['contact_phone'] ?: ($contact ? $contact->phone : '+880-2-9262163') }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="contact-item-details">
                        <h4>Email</h4>
                        <p>{{ $siteBasic['contact_email'] ?: ($contact ? $contact->email : 'info@texeurop.com') }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="contact-item-details">
                        <h4>Working Hours</h4>
                        <p>Sunday - Thursday: 9:00 AM - 6:00 PM (BST)</p>
                    </div>
                </div>

                @if(!empty($siteBasic['google_map_embed']))
                    <div style="border-radius: 10px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1); margin-top: 24px;">
                        {!! $siteBasic['google_map_embed'] !!}
                    </div>
                @elseif($contact && $contact->map_iframe)
                    <div style="border-radius: 10px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1); margin-top: 24px;">
                        {!! $contact->map_iframe !!}
                    </div>
                @endif
            </div>

            <!-- Right: Contact Form -->
            <div>
                <h3 style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">Send Us a Message</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 30px;">Fill out the form below and our team will respond within 24 hours.</p>

                <form action="{{ route('site.contact.submit') }}" method="POST">
                    @csrf
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Your full name" value="{{ old('name') }}" required>
                            @error('name') <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="your@email.com" value="{{ old('email') }}" required>
                            @error('email') <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" id="subject" name="subject" class="form-control" placeholder="How can we help?" value="{{ old('subject') }}">
                        @error('subject') <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="message" class="form-label">Message *</label>
                        <textarea id="message" name="message" class="form-control" rows="6" placeholder="Tell us about your sourcing requirements..." required>{{ old('message') }}</textarea>
                        @error('message') <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Office Locations -->
@if(isset($offices) && $offices->count())
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Our Locations</div>
            <h2 class="section-title">Office Locations</h2>
            <p class="section-subtitle">Visit us at any of our offices worldwide.</p>
        </div>
        <div class="why-grid">
            @foreach($offices as $office)
            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid {{ $office->icon }}"></i></div>
                <h3>{{ $office->trans('title') }}</h3>
                <p>{!! nl2br(e($office->trans('content'))) !!}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection

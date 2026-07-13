@extends('layouts/site')

@section('title', __t('contact_page.title', 'Contact Us') . ' - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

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
        <div class="breadcrumb"><a href="/">{{ __t('breadcrumb.home', 'Home') }}</a> <span>/</span> <span>{{ __t('contact_page.breadcrumb_contact', 'Contact') }}</span></div>
        <h1>{!! __t('contact_page.title_html', 'Get in <span class="highlight">Touch</span>') !!}</h1>
        <p>{{ __t('contact_page.subtitle', 'Connect with us for inquiries, quotes, and partnership opportunities.') }}</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Left: Contact Info Card -->
            <div class="contact-card">
                <div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 22px; font-weight: 700; color: #fff; margin-bottom: 8px;">{{ __t('contact_page.headquarters', 'Headquarters') }}</h3>
                    <p style="font-size: 14px; color: rgba(255,255,255,0.5);">{{ __t('contact_page.headquarters_desc', "We're here to help with your sourcing needs.") }}</p>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="contact-item-details">
                        <h4>{{ __t('contact_page.office_address', 'Office Address') }}</h4>
                        <p>{{ $siteBasic['contact_address'] ?: ($contact ? $contact->address : 'Vogra, Joydevpur, Gazipur, Bangladesh') }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="contact-item-details">
                        <h4>{{ __t('contact_page.phone', 'Phone') }}</h4>
                        <p>{{ $siteBasic['contact_phone'] ?: ($contact ? $contact->phone : '+880-2-9262163') }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="contact-item-details">
                        <h4>{{ __t('contact_page.email', 'Email') }}</h4>
                        <p>{{ $siteBasic['contact_email'] ?: ($contact ? $contact->email : 'info@texeurop.com') }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="contact-item-details">
                        <h4>{{ __t('contact_page.hours', 'Working Hours') }}</h4>
                        <p>{{ __t('contact_page.hours_value', 'Sunday - Thursday: 9:00 AM - 6:00 PM (BST)') }}</p>
                    </div>
                </div>

                @if(!empty($siteBasic['google_map_embed']))
                    <div style="border-radius: 10px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1); margin-top: 24px;">
                        @if(str_contains($siteBasic['google_map_embed'], '<iframe'))
                            {!! $siteBasic['google_map_embed'] !!}
                        @else
                            <iframe src="{{ $siteBasic['google_map_embed'] }}" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        @endif
                    </div>
                @elseif($contact && $contact->map_iframe)
                    <div style="border-radius: 10px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1); margin-top: 24px;">
                        @if(str_contains($contact->map_iframe, '<iframe'))
                            {!! $contact->map_iframe !!}
                        @else
                            <iframe src="{{ $contact->map_iframe }}" width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Right: Contact Form -->
            <div>
                <h3 style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">{{ __t('contact_page.form_heading', 'Send Us a Message') }}</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 30px;">{{ __t('contact_page.form_desc', 'Fill out the form below and our team will respond within 24 hours.') }}</p>

                <form action="{{ route('site.contact.submit') }}" method="POST">
                    @csrf
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="name" class="form-label">{{ __t('contact_page.name_label', 'Full Name *') }}</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="{{ __t('contact_page.name_placeholder', 'Your full name') }}" value="{{ old('name') }}" required>
                            @error('name') <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">{{ __t('contact_page.email_label', 'Email Address *') }}</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="{{ __t('contact_page.email_placeholder', 'your@email.com') }}" value="{{ old('email') }}" required>
                            @error('email') <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="subject" class="form-label">{{ __t('contact_page.subject_label', 'Subject') }}</label>
                        <input type="text" id="subject" name="subject" class="form-control" placeholder="{{ __t('contact_page.subject_placeholder', 'How can we help?') }}" value="{{ old('subject') }}">
                        @error('subject') <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label for="message" class="form-label">{{ __t('contact_page.message_label', 'Message *') }}</label>
                        <textarea id="message" name="message" class="form-control" rows="6" placeholder="{{ __t('contact_page.message_placeholder', 'Tell us about your sourcing requirements...') }}" required>{{ old('message') }}</textarea>
                        @error('message') <div style="color: #dc3545; font-size: 12px; margin-top: 5px;">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> {{ __t('contact_page.send_btn', 'Send Message') }}</button>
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
            <div class="section-label">{{ __t('contact_page.locations_label', 'Our Locations') }}</div>
            <h2 class="section-title">{{ __t('contact_page.locations_heading', 'Office Locations') }}</h2>
            <p class="section-subtitle">{{ __t('contact_page.locations_subtitle', 'Visit us at any of our offices worldwide.') }}</p>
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

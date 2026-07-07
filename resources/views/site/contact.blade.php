@extends('layouts/site')

@section('title', __('contact_page.title'))

@section('content')
<!-- Page Hero -->
<div class="page-hero" style="background-image: url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?q=80&w=1600');">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <h1>{{ __('contact_page.title') }}</h1>
        <p>{{ __('contact_page.subtitle') }}</p>
        <div class="breadcrumb">
            <a href="/">{{ __('breadcrumb.home') }}</a> <span>/</span> <span>{{ __('contact_page.title') }}</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Left: Contact Info Card -->
            <div class="contact-card">
                <div>
                    <h3 style="font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; color: #fff; margin-bottom: 10px;">{{ __('contact_page.headquarters') }}</h3>
                    <p style="font-size: 14px; color: rgba(255,255,255,0.6);">{{ __('contact_page.headquarters_desc') }}</p>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="contact-item-details">
                        <h4>{{ __('contact_page.office_address') }}</h4>
                        <p>{{ $siteBasic['contact_address'] ?: ($contact ? $contact->address : 'Plot 22-25, Adamjee Export Processing Zone, Siddhirganj, Narayanganj-1431, Dhaka, Bangladesh') }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-phone"></i></div>
                    <div class="contact-item-details">
                        <h4>{{ __('contact_page.phone') }}</h4>
                        <p>{{ $siteBasic['contact_phone'] ?: ($contact ? $contact->phone : '+880 2 8932456') }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div class="contact-item-details">
                        <h4>{{ __('contact_page.email') }}</h4>
                        <p>{{ $siteBasic['contact_email'] ?: ($contact ? $contact->email : 'info@texeurop.com') }}</p>
                    </div>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-clock"></i></div>
                    <div class="contact-item-details">
                        <h4>{{ __('contact_page.hours') }}</h4>
                        <p>{{ __('contact_page.hours_value') }}</p>
                    </div>
                </div>

                @if(!empty($siteBasic['google_map_embed']))
                    <div style="border-radius: 8px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                        {!! $siteBasic['google_map_embed'] !!}
                    </div>
                @elseif($contact && $contact->map_iframe)
                    <div style="border-radius: 8px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);">
                        {!! $contact->map_iframe !!}
                    </div>
                @endif
            </div>

            <!-- Right: Contact Form -->
            <div>
                <h3 style="font-family: 'Montserrat', sans-serif; font-size: 26px; font-weight: 700; color: var(--primary); margin-bottom: 8px;">{{ __('contact_page.form_heading') }}</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 30px;">{{ __('contact_page.form_desc') }}</p>

                <form action="{{ route('site.contact.submit') }}" method="POST">
                    @csrf

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="name" class="form-label">{{ __('contact_page.name_label') }} *</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="{{ __('contact_page.name_placeholder') }}" value="{{ old('name') }}" required>
                            @error('name')
                                <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">{{ __('contact_page.email_label') }} *</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="{{ __('contact_page.email_placeholder') }}" value="{{ old('email') }}" required>
                            @error('email')
                                <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject" class="form-label">{{ __('contact_page.subject_label') }}</label>
                        <input type="text" id="subject" name="subject" class="form-control" placeholder="{{ __('contact_page.subject_placeholder') }}" value="{{ old('subject') }}">
                        @error('subject')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">{{ __('contact_page.message_label') }} *</label>
                        <textarea id="message" name="message" class="form-control" rows="6" placeholder="{{ __('contact_page.message_placeholder') }}" required>{{ old('message') }}</textarea>
                        @error('message')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-paper-plane"></i> {{ __('contact_page.send_btn') }}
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
            <div class="section-label">{{ __('contact_page.locations_label') }}</div>
            <h2 class="section-title">{{ __('contact_page.locations_heading') }}</h2>
            <p class="section-subtitle">{{ __('contact_page.locations_subtitle') }}</p>
        </div>

        <div class="why-grid">
            @forelse($offices as $office)
            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid {{ $office->icon }}"></i></div>
                <h3>{{ $office->trans('title') }}</h3>
                <p>{!! nl2br(e($office->trans('content'))) !!}</p>
            </div>
            @empty
            <p style="color: var(--text-muted);">No office locations configured yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection

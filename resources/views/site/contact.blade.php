@extends('layouts/site')

@section('title', 'Contact Us')

@section('content')
<!-- Page Banner Header -->
<div style="background-color: var(--dark); color: #ffffff; padding: 60px 0; border-bottom: 3px solid var(--primary);">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 700; margin-bottom: 10px;">Contact Us</h1>
        <div style="font-size: 13px; color: var(--text-muted);">
            <a href="/" style="color: #fff; text-decoration: underline;">Home</a> / <span style="color: var(--primary);">Contact Us</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <!-- Left: Contact info -->
            <div class="contact-card">
                <div>
                    <h3 style="font-size: 24px; font-weight: 700; color: var(--dark); margin-bottom: 15px;">Corporate Headquarters</h3>
                    <p style="font-size: 15px; color: var(--text-muted);">Reach out to our merchandising reps or logistics office for apparel booking queries.</p>
                </div>

                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="contact-item-details">
                        <h4>Office Address</h4>
                        <p>{{ $contact ? $contact->address : 'House 12, Road 4, Sector 3, Uttara, Dhaka, Bangladesh' }}</p>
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

                @if($contact && $contact->map_iframe)
                    <div style="border-radius: 6px; overflow: hidden; border: 1px solid var(--border);">
                        {!! $contact->map_iframe !!}
                    </div>
                @endif
            </div>

            <!-- Right: Contact form -->
            <div>
                <h3 style="font-size: 24px; font-weight: 700; color: var(--dark); margin-bottom: 25px;">Send Us a Message</h3>
                
                <form action="{{ route('site.contact.submit') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name <span style="color: var(--primary);">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="John Doe" value="{{ old('name') }}" required>
                        @error('name')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address <span style="color: var(--primary);">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="john@example.com" value="{{ old('email') }}" required>
                        @error('email')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" id="subject" name="subject" class="form-control" placeholder="e.g. Booking inquiry" value="{{ old('subject') }}">
                        @error('subject')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">Message Details <span style="color: var(--primary);">*</span></label>
                        <textarea id="message" name="message" class="form-control" rows="6" placeholder="Describe your inquiry..." required>{{ old('message') }}</textarea>
                        @error('message')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary" style="height: 45px; width: 150px;">
                        <i class="fa-solid fa-paper-plane" style="margin-right: 8px;"></i> Send Inquiry
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

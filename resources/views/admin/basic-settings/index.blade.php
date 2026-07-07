@extends('layouts/admin')

@section('title', 'Website Basic Settings')

@section('styles')
<style>
.setting-section { margin-bottom: 30px; }
.setting-section-title { font-size: 16px; font-weight: 700; color: #fff; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; gap: 10px; }
.setting-section-title i { color: var(--primary); }
.logo-preview { width: 120px; height: 60px; border: 2px dashed var(--border-color); border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; background: var(--bg-dark); }
.logo-preview img { max-width: 100%; max-height: 100%; object-fit: contain; }
.logo-preview.empty { color: var(--text-muted); font-size: 11px; text-align: center; }
.favicon-preview { width: 48px; height: 48px; }
.upload-area { display: flex; align-items: center; gap: 15px; }
.upload-actions { display: flex; flex-direction: column; gap: 5px; }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Website Basic Settings</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Manage company name, logo, contact details, and other essential website information.</p>
    </div>
</div>

<form action="{{ route('admin.basic-settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Company Identity -->
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <div class="setting-section">
                <div class="setting-section-title">
                    <i class="fa-solid fa-building"></i> Company Identity
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Website / Company Name <span style="color: #ef4444;">*</span></label>
                        <input type="text" name="website_name" class="form-control" value="{{ $settings['website_name']->value ?? 'TexEurop' }}" required>
                        <small style="color: var(--text-muted);">Displayed in header, footer, and browser tab.</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Website Tagline / Subtitle</label>
                        <input type="text" name="website_tagline" class="form-control" value="{{ $settings['website_tagline']->value ?? 'Global Textile & Apparel' }}" placeholder="e.g. Global Textile & Apparel">
                        <small style="color: var(--text-muted);">Shown below the logo in the header.</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Industry Name</label>
                        <input type="text" name="industry_name" class="form-control" value="{{ $settings['industry_name']->value ?? '' }}" placeholder="e.g. Textile & Apparel Manufacturing">
                        <small style="color: var(--text-muted);">Industry or sector description.</small>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Motto / Slogan</label>
                        <input type="text" name="motto" class="form-control" value="{{ $settings['motto']->value ?? '' }}" placeholder="e.g. Quality Without Compromise">
                        <small style="color: var(--text-muted);">Company motto or slogan.</small>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Company Description</label>
                    <textarea name="company_description" class="form-control" rows="3" placeholder="Brief description of the company...">{{ $settings['company_description']->value ?? '' }}</textarea>
                    <small style="color: var(--text-muted);">Short description used in footer and meta tags.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Branding / Logos -->
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <div class="setting-section">
                <div class="setting-section-title">
                    <i class="fa-solid fa-image"></i> Branding & Logos
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 30px;">
                    <!-- Main Logo -->
                    <div>
                        <label class="form-label">Main Logo (Header)</label>
                        <div class="upload-area">
                            <div class="logo-preview {{ empty($settings['logo']->value ?? '') ? 'empty' : '' }}">
                                @if(!empty($settings['logo']->value))
                                    <img src="{{ asset('storage/' . $settings['logo']->value) }}" alt="Main Logo">
                                @else
                                    <span>No Logo</span>
                                @endif
                            </div>
                            <div class="upload-actions">
                                <input type="file" name="logo" class="form-control" accept="image/*" style="width: 200px;">
                                @if(!empty($settings['logo']->value))
                                    <a href="{{ route('admin.basic-settings.reset-logo', 'main') }}" class="btn btn-danger btn-sm" onclick="return confirm('Remove logo?');" style="font-size: 11px; padding: 3px 8px;">
                                        <i class="fa-solid fa-trash"></i> Remove
                                    </a>
                                @endif
                            </div>
                        </div>
                        <small style="color: var(--text-muted);">Recommended: SVG or PNG with transparent background. Max 2MB.</small>
                    </div>

                    <!-- Footer Logo -->
                    <div>
                        <label class="form-label">Footer Logo</label>
                        <div class="upload-area">
                            <div class="logo-preview {{ empty($settings['footer_logo']->value ?? '') ? 'empty' : '' }}">
                                @if(!empty($settings['footer_logo']->value))
                                    <img src="{{ asset('storage/' . $settings['footer_logo']->value) }}" alt="Footer Logo">
                                @else
                                    <span>No Logo</span>
                                @endif
                            </div>
                            <div class="upload-actions">
                                <input type="file" name="footer_logo" class="form-control" accept="image/*" style="width: 200px;">
                                @if(!empty($settings['footer_logo']->value))
                                    <a href="{{ route('admin.basic-settings.reset-logo', 'footer') }}" class="btn btn-danger btn-sm" onclick="return confirm('Remove footer logo?');" style="font-size: 11px; padding: 3px 8px;">
                                        <i class="fa-solid fa-trash"></i> Remove
                                    </a>
                                @endif
                            </div>
                        </div>
                        <small style="color: var(--text-muted);">Optional. Used in the footer section.</small>
                    </div>

                    <!-- Favicon -->
                    <div>
                        <label class="form-label">Favicon / Tab Icon</label>
                        <div class="upload-area">
                            <div class="logo-preview favicon-preview {{ empty($settings['favicon']->value ?? '') ? 'empty' : '' }}">
                                @if(!empty($settings['favicon']->value))
                                    <img src="{{ asset('storage/' . $settings['favicon']->value) }}" alt="Favicon">
                                @else
                                    <span>No Icon</span>
                                @endif
                            </div>
                            <div class="upload-actions">
                                <input type="file" name="favicon" class="form-control" accept="image/*" style="width: 200px;">
                                @if(!empty($settings['favicon']->value))
                                    <a href="{{ route('admin.basic-settings.reset-logo', 'favicon') }}" class="btn btn-danger btn-sm" onclick="return confirm('Remove favicon?');" style="font-size: 11px; padding: 3px 8px;">
                                        <i class="fa-solid fa-trash"></i> Remove
                                    </a>
                                @endif
                            </div>
                        </div>
                        <small style="color: var(--text-muted);">Browser tab icon. Recommended: 32x32 or 64x64 PNG/ICO.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Information -->
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <div class="setting-section">
                <div class="setting-section-title">
                    <i class="fa-solid fa-address-card"></i> Contact Information
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="form-label">Main Contact Phone</label>
                        <input type="text" name="contact_phone" class="form-control" value="{{ $settings['contact_phone']->value ?? '' }}" placeholder="e.g. +880 2 8932456">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Main Contact Email</label>
                        <input type="email" name="contact_email" class="form-control" value="{{ $settings['contact_email']->value ?? '' }}" placeholder="e.g. info@texeurop.com">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Office Address</label>
                    <textarea name="contact_address" class="form-control" rows="2" placeholder="Full company address...">{{ $settings['contact_address']->value ?? '' }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Google Map -->
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <div class="setting-section">
                <div class="setting-section-title">
                    <i class="fa-solid fa-map-location-dot"></i> Google Map
                </div>
                <div class="form-group">
                    <label class="form-label">Google Map Address (for display)</label>
                    <input type="text" name="google_map_address" class="form-control" value="{{ $settings['google_map_address']->value ?? '' }}" placeholder="e.g. Narayanganj EPZ, Dhaka, Bangladesh">
                </div>
                <div class="form-group">
                    <label class="form-label">Google Map Embed Code (iframe)</label>
                    <textarea name="google_map_embed" class="form-control" rows="4" placeholder='<iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'>{{ $settings['google_map_embed']->value ?? '' }}</textarea>
                    <small style="color: var(--text-muted);">Paste the full iframe code from Google Maps "Share" > "Embed a map" option.</small>
                </div>
                @if(!empty($settings['google_map_embed']->value))
                    <div style="margin-top: 10px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border-color); max-width: 500px;">
                        {!! $settings['google_map_embed']->value !!}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer / Copyright -->
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <div class="setting-section">
                <div class="setting-section-title">
                    <i class="fa-solid fa-copyright"></i> Footer & Copyright
                </div>
                <div class="form-group">
                    <label class="form-label">Copyright Text</label>
                    <input type="text" name="copyright_text" class="form-control" value="{{ $settings['copyright_text']->value ?? '' }}" placeholder="e.g. TexEurop Ltd.">
                    <small style="color: var(--text-muted);">Company name shown in the copyright line. Year is added automatically.</small>
                </div>
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end; gap: 10px;">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Basic Settings</button>
    </div>
</form>
@endsection

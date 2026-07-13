@extends('layouts/site')

@section('title', __t('certifications_page.title', 'Certifications & Compliance') . ' - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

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

    .cert-showcase { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; }
    .cert-card {
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); padding: 36px 28px;
        text-align: center; transition: var(--transition);
        position: relative; overflow: hidden;
    }
    .cert-card::before {
        content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
        background: linear-gradient(90deg, var(--accent), var(--teal));
        opacity: 0; transition: var(--transition);
    }
    .cert-card:hover { border-color: var(--accent); box-shadow: var(--shadow-md); transform: translateY(-4px); }
    .cert-card:hover::before { opacity: 1; }
    .cert-card-logo { height: 60px; object-fit: contain; margin: 0 auto 16px; }
    .cert-card-icon {
        width: 72px; height: 72px; border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px; font-size: 28px; color: #fff;
        background: linear-gradient(135deg, var(--accent), var(--accent-hover));
    }
    .cert-card h3 { font-family: 'DM Sans', sans-serif; font-size: 18px; margin-bottom: 8px; }
    .cert-card p { font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px; }
    .cert-card a { font-size: 13px; color: var(--accent); font-weight: 600; }

    .compliance-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
    .compliance-card {
        display: flex; gap: 20px; padding: 28px;
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); transition: var(--transition);
    }
    .compliance-card:hover { border-color: var(--accent); box-shadow: var(--shadow-md); }
    .compliance-icon {
        width: 52px; height: 52px; min-width: 52px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; color: #fff;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
    }
    .compliance-card h3 { font-size: 16px; margin-bottom: 6px; }
    .compliance-card p { font-size: 13px; color: var(--text-muted); line-height: 1.6; }

    .audit-timeline { position: relative; padding-left: 30px; }
    .audit-timeline::before {
        content: ''; position: absolute; left: 12px; top: 0; bottom: 0; width: 2px;
        background: linear-gradient(to bottom, var(--accent), var(--teal));
    }
    .audit-item { position: relative; margin-bottom: 30px; padding-left: 24px; }
    .audit-item::before {
        content: ''; position: absolute; left: -24px; top: 4px; width: 10px; height: 10px;
        background: var(--accent); border-radius: 50%; border: 2px solid var(--white);
        box-shadow: 0 0 0 3px rgba(200,151,62,0.2);
    }
    .audit-item h4 { font-family: 'DM Sans', sans-serif; font-size: 15px; margin-bottom: 4px; }
    .audit-item p { font-size: 13px; color: var(--text-muted); line-height: 1.6; }

    @media (max-width: 768px) {
        .page-hero-custom h1 { font-size: 30px; }
        .compliance-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="page-hero-custom">
    <div class="hero-inner">
        <div class="breadcrumb"><a href="/">{{ __t('breadcrumb.home', 'Home') }}</a> <span>/</span> <span>{{ __t('certifications_page.breadcrumb_certifications', 'Certifications') }}</span></div>
        <h1>{!! __t('certifications_page.title_html', 'Certifications <span class="highlight">& Compliance</span>') !!}</h1>
        <p>{{ __t('certifications_page.subtitle', 'Internationally recognized standards validating our commitment to quality, safety, and ethical manufacturing.') }}</p>
    </div>
</div>

@if($certifications->count())
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('certifications_page.our_certifications', 'Our Certifications') }}</div>
            <h2 class="section-title">{{ __t('certifications_page.verified_accredited', 'Verified & Accredited') }}</h2>
            <p class="section-subtitle">{{ __t('certifications_page.every_cert_desc', 'Every certification represents a commitment to international standards.') }}</p>
        </div>
        <div class="cert-showcase">
            @foreach($certifications as $cert)
            <a href="{{ route('site.certifications.detail', [$cert->id, \Illuminate\Support\Str::slug($cert->name)]) }}" style="text-decoration: none; display: block;">
                <div class="cert-card">
                    @if($cert->logo)
                        <img src="{{ Str::startsWith($cert->logo, 'http') ? $cert->logo : asset('storage/' . $cert->logo) }}" alt="{{ $cert->name }}" class="cert-card-logo">
                    @else
                        <div class="cert-card-icon"><i class="fa-solid fa-award"></i></div>
                    @endif
                    <h3>{{ $cert->name }}</h3>
                    <p>{{ $cert->description ?? 'Internationally recognized certification validating compliance with global standards.' }}</p>
                    <div style="margin-top: 12px; font-size: 13px; color: var(--accent); font-weight: 600;">
                        {{ __t('certifications_page.learn_more', 'Learn More') }} <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                    </div>
                    @if($cert->extranet_link)
                        <a href="{{ $cert->extranet_link }}" target="_blank" onclick="event.stopPropagation();" style="font-size: 13px; color: var(--accent); font-weight: 600; display: inline-block; margin-top: 8px;">{{ __t('certifications_page.verify_cert', 'Verify Certification') }} <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 11px;"></i></a>
                    @endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@else
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('certifications_page.our_certifications', 'Our Certifications') }}</div>
            <h2 class="section-title">{{ __t('certifications_page.verified_accredited', 'Verified & Accredited') }}</h2>
            <p class="section-subtitle">{{ __t('certifications_page.every_cert_desc', 'Every certification represents a commitment to international standards.') }}</p>
        </div>
        <div class="cert-showcase">
            @php
                $defaultCerts = [
                    ['name' => 'BSCI', 'icon' => 'fa-handshake', 'desc' => 'Business Social Compliance Initiative — Ensuring fair labor conditions and environmental protection.'],
                    ['name' => 'OEKO-TEX Standard 100', 'icon' => 'fa-leaf', 'desc' => 'Testing for harmful substances. Ensures every component is safe for human health.'],
                    ['name' => 'SEDEX/SMETA', 'icon' => 'fa-shield-halved', 'desc' => 'Ethical trade audit covering labor rights, health & safety, and environment.'],
                    ['name' => 'WRAP', 'icon' => 'fa-certificate', 'desc' => 'Worldwide Responsible Accredited Production — 12 principles for ethical manufacturing.'],
                    ['name' => 'ISO 9001:2015', 'icon' => 'fa-check-double', 'desc' => 'Quality Management System ensuring consistent product quality.'],
                    ['name' => 'ISO 14001:2015', 'icon' => 'fa-tree', 'desc' => 'Environmental Management System for minimizing environmental impact.'],
                    ['name' => 'LEED Certification', 'icon' => 'fa-building', 'desc' => 'Green building certification for factory infrastructure sustainability.'],
                    ['name' => 'GOTS', 'icon' => 'fa-seedling', 'desc' => 'Global Organic Textile Standard for organic textiles processing.'],
                ];
            @endphp
            @foreach($defaultCerts as $cert)
            <div class="cert-card">
                <div class="cert-card-icon"><i class="fa-solid {{ $cert['icon'] }}"></i></div>
                <h3>{{ $cert['name'] }}</h3>
                <p>{{ $cert['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('certifications_page.compliance_framework', 'Compliance Framework') }}</div>
            <h2 class="section-title">{{ __t('certifications_page.safety_compliance_programs', 'Safety & Compliance Programs') }}</h2>
            <p class="section-subtitle">{{ __t('certifications_page.compliance_subtitle', 'Industry-leading compliance programs ensuring worker safety.') }}</p>
        </div>
        <div class="compliance-grid">
            <div class="compliance-card">
                <div class="compliance-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <div>
                    <h3>{{ __t('certifications_page.national_code', 'National Building Code') }}</h3>
                    <p>{{ __t('certifications_page.national_code_desc', 'Structural, fire, and electrical safety inspections across all factory buildings.') }}</p>
                </div>
            </div>
            <div class="compliance-card">
                <div class="compliance-icon"><i class="fa-solid fa-fire-extinguisher"></i></div>
                <div>
                    <h3>{{ __t('certifications_page.fire_program', 'Fire Safety Program') }}</h3>
                    <p>{{ __t('certifications_page.fire_program_desc', 'Prevention, detection, and evacuation systems with regular drills.') }}</p>
                </div>
            </div>
            <div class="compliance-card">
                <div class="compliance-icon"><i class="fa-solid fa-person-falling-burst"></i></div>
                <div>
                    <h3>{{ __t('certifications_page.structural', 'Structural Integrity') }}</h3>
                    <p>{{ __t('certifications_page.structural_desc', 'Regular assessments by independent engineers with remediation programs.') }}</p>
                </div>
            </div>
            <div class="compliance-card">
                <div class="compliance-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                <div>
                    <h3>{{ __t('certifications_page.worker_safety', 'Worker Health & Safety') }}</h3>
                    <p>{{ __t('certifications_page.worker_safety_desc', 'On-site medical facilities, occupational health programs, and PPE provision.') }}</p>
                </div>
            </div>
            <div class="compliance-card">
                <div class="compliance-icon"><i class="fa-solid fa-droplet"></i></div>
                <div>
                    <h3>{{ __t('certifications_page.chemical', 'Chemical Management') }}</h3>
                    <p>{{ __t('certifications_page.chemical_desc', 'ZDHC MRSL compliance and restricted substance lists.') }}</p>
                </div>
            </div>
            <div class="compliance-card">
                <div class="compliance-icon"><i class="fa-solid fa-leaf"></i></div>
                <div>
                    <h3>{{ __t('certifications_page.environmental', 'Environmental Compliance') }}</h3>
                    <p>{{ __t('certifications_page.environmental_desc', 'Effluent treatment, emissions monitoring, and waste management.') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); text-align: center; padding: 80px 0;">
    <div class="container">
        <h2 style="font-size: 36px; color: #fff; margin-bottom: 14px;">{{ __t('certifications_page.trust_heading', 'Compliance You Can Trust') }}</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.65); max-width: 560px; margin: 0 auto 32px; line-height: 1.7; position: relative;">{{ __t('certifications_page.trust_desc', 'Request our compliance documentation or schedule a factory visit to see our standards firsthand.') }}</p>
        <a href="/contact" class="btn btn-primary btn-lg" style="position: relative;">{{ __t('certifications_page.request_doc', 'Request Documentation') }}</a>
    </div>
</section>
@endsection

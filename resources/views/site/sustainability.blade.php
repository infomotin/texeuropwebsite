@extends('layouts/site')

@section('title', __t('sustainability_page.title', 'Sustainability'))

@section('content')
<!-- Page Hero -->
<div class="page-hero" style="background-image: url('https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=1600');">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <h1>{{ __t('sustainability_page.title', 'Sustainability') }}</h1>
        <p>{{ __t('sustainability_page.subtitle', 'Building a greener future through responsible manufacturing, renewable energy, and environmental stewardship.') }}</p>
        <div class="breadcrumb">
            <a href="/">{{ __t('breadcrumb.home', 'Home') }}</a> <span>/</span> <span>{{ __t('sustainability_page.title', 'Sustainability') }}</span>
        </div>
    </div>
</div>

<!-- Sustainability Overview -->
<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-content">
                <div class="section-label">{{ __t('sustainability_page.vision_label', 'Our Vision') }}</div>
                <h2>{{ __t('sustainability_page.vision_heading', 'Committed to Sustainable Manufacturing') }}</h2>
                <p>{{ __t('sustainability_page.vision_text1', 'At TexEurop, sustainability is not just a policy — it is the foundation of everything we do. As a vertically integrated textile manufacturer in Bangladesh, we recognize our responsibility to protect the environment while delivering world-class garments.') }}</p>
                <p>{{ __t('sustainability_page.vision_text2', 'Our sustainability strategy encompasses water conservation, renewable energy, waste reduction, chemical management, and community development across all our manufacturing facilities.') }}</p>

                <div class="about-features">
                    <div class="about-feature-item">
                        <i class="fa-solid fa-droplet"></i>
                        <span>{{ __t('sustainability_page.feature_water', '100% Water Recycling') }}</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-solar-panel"></i>
                        <span>{{ __t('sustainability_page.feature_solar', '1.5MW Solar Power') }}</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-recycle"></i>
                        <span>{{ __t('sustainability_page.feature_waste', 'Zero Waste to Landfill') }}</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-tree"></i>
                        <span>{{ __t('sustainability_page.feature_carbon', 'Carbon Neutral by 2030') }}</span>
                    </div>
                </div>
            </div>

            <div>
                <img src="https://images.unsplash.com/photo-1532601224476-15c79f2f7a51?q=80&w=800" alt="Sustainability" style="width: 100%; border-radius: 12px; box-shadow: 0 15px 40px rgba(0,0,0,0.12);">
            </div>
        </div>
    </div>
</section>

<!-- Key Sustainability Pillars -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('sustainability_page.pillars_label', 'Our Pillars') }}</div>
            <h2 class="section-title">{{ __t('sustainability_page.pillars_heading', 'Sustainability Pillars') }}</h2>
            <p class="section-subtitle">{{ __t('sustainability_page.pillars_subtitle', 'Six core focus areas driving our environmental and social responsibility initiatives.') }}</p>
        </div>

        <div class="divisions-grid" style="grid-template-columns: repeat(3, 1fr);">
            @forelse($pillars as $pillar)
            <div class="division-card" style="border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.06);">
                <div class="division-card-body" style="padding: 40px 30px; text-align: center;">
                    <div class="division-card-icon" style="position: relative; top: 0; left: 0; margin: 0 auto 20px; background: linear-gradient(135deg, #0ea5e9, #0284c7);"><i class="fa-solid {{ $pillar->icon }}"></i></div>
                    <h3>{{ $pillar->trans('title') }}</h3>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.7;">{{ $pillar->trans('content') }}</p>
                    @if($pillar->subtitle)
                        <span class="division-card-tag" style="margin-top: 15px;">{{ $pillar->trans('subtitle') }}</span>
                    @endif
                </div>
            </div>
            @empty
            <p style="color: var(--text-muted);">{{ __t('sustainability_page.no_pillars', 'No sustainability pillars configured yet.') }}</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Reports & Policy Library -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('sustainability_page.reports_label', 'Documentation') }}</div>
            <h2 class="section-title">{{ __t('sustainability_page.reports_heading', 'Reports & Policy Library') }}</h2>
            <p class="section-subtitle">{{ __t('sustainability_page.reports_subtitle', 'Access our sustainability reports, environmental policies, and compliance documentation.') }}</p>
        </div>

        <div class="report-grid">
            <div class="report-card">
                <div class="report-card-bg" style="background-image: url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=800');"></div>
                <div class="report-card-overlay">
                    <a href="#" class="report-card-btn"><i class="fa-solid fa-file-pdf"></i> {{ __t('sustainability_page.view_report', 'View Report') }}</a>
                </div>
            </div>

            <div class="report-card">
                <div class="report-card-bg" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800');"></div>
                <div class="report-card-overlay">
                    <a href="#" class="report-card-btn"><i class="fa-solid fa-file-pdf"></i> {{ __t('sustainability_page.view_report', 'View Report') }}</a>
                </div>
            </div>

            <div class="report-card">
                <div class="report-card-bg" style="background-image: url('https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?q=80&w=800');"></div>
                <div class="report-card-overlay">
                    <a href="#" class="report-card-btn"><i class="fa-solid fa-file-pdf"></i> {{ __t('sustainability_page.view_report', 'View Report') }}</a>
                </div>
            </div>
        </div>

        <!-- Policy List -->
        <div style="margin-top: 60px;">
            <h3 style="font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; color: var(--primary); margin-bottom: 30px;">{{ __t('sustainability_page.policies_heading', 'Environmental Policies') }}</h3>

            <div style="display: grid; gap: 15px;">
                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">{{ __t('sustainability_page.policy_env_title', 'Environmental Management Policy') }}</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">{{ __t('sustainability_page.policy_env_desc', 'Comprehensive policy covering water, energy, waste, and chemical management across all operations.') }}</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __t('sustainability_page.download', 'Download') }}</a>
                </div>

                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">{{ __t('sustainability_page.policy_carbon_title', 'Carbon Footprint Reduction Strategy') }}</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">{{ __t('sustainability_page.policy_carbon_desc', 'Our roadmap to achieving carbon neutrality by 2030 through renewable energy and efficiency measures.') }}</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __t('sustainability_page.download', 'Download') }}</a>
                </div>

                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">{{ __t('sustainability_page.policy_water_title', 'Water Stewardship Policy') }}</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">{{ __t('sustainability_page.policy_water_desc', 'Commitment to responsible water use, recycling, and zero liquid discharge from manufacturing.') }}</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __t('sustainability_page.download', 'Download') }}</a>
                </div>

                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">{{ __t('sustainability_page.policy_social_title', 'Social Compliance & Worker Welfare Policy') }}</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">{{ __t('sustainability_page.policy_social_desc', 'Fair labor practices, health & safety standards, and community development programs.') }}</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __t('sustainability_page.download', 'Download') }}</a>
                </div>

                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">{{ __t('sustainability_page.policy_zdhc_title', 'ZDHC Chemical Management Policy') }}</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">{{ __t('sustainability_page.policy_zdhc_desc', 'Zero Discharge of Hazardous Chemicals compliance and MRSL adherence across supply chain.') }}</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __t('sustainability_page.download', 'Download') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Certifications -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('sustainability_page.compliance_label', 'Compliance') }}</div>
            <h2 class="section-title">{{ __t('sustainability_page.compliance_heading', 'Our Certifications') }}</h2>
            <p class="section-subtitle">{{ __t('sustainability_page.compliance_subtitle', 'Internationally recognized certifications validating our commitment to quality and sustainability.') }}</p>
        </div>

        <div class="divisions-grid" style="grid-template-columns: repeat(4, 1fr);">
            @forelse($certifications as $cert)
            <div class="why-card" style="padding: 35px 25px;">
                <div class="why-card-icon" style="width: 70px; height: 70px; font-size: 28px;"><i class="fa-solid {{ $cert->icon }}"></i></div>
                <h3 style="font-size: 16px;">{{ $cert->trans('title') }}</h3>
                <p style="font-size: 13px;">{{ $cert->trans('content') }}</p>
            </div>
            @empty
            <p style="color: var(--text-muted);">{{ __t('awards.no_certs', 'No certifications configured yet.') }}</p>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-dark section" style="text-align: center;">
    <div class="container">
        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 800; color: #fff; margin-bottom: 20px;">{{ __t('sustainability_page.cta_heading', 'Partner With Us for Sustainable Fashion') }}</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto 35px; line-height: 1.8;">{{ __t('sustainability_page.cta_desc', 'Join leading global brands who choose TexEurop for responsible, sustainable, and premium quality garment manufacturing.') }}</p>
        <a href="/contact" class="btn btn-primary">{{ __t('cta.get_in_touch', 'Get In Touch') }}</a>
    </div>
</section>
@endsection

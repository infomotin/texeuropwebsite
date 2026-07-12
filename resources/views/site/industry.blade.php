@extends('layouts/site')

@section('title', __t('content.content_block.94.title', 'Bangladesh Garment Industry') . ' - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

@section('styles')
<style>
    .page-hero-custom {
        position: relative;
        min-height: 400px;
        background: linear-gradient(135deg, #0C2340 0%, #1B6B6D 100%);
        display: flex;
        align-items: center;
        overflow: hidden;
    }
    .page-hero-custom::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(200,151,62,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .page-hero-custom .hero-inner {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: 0 auto;
        padding: 80px 24px;
        width: 100%;
    }
    .page-hero-custom h1 {
        font-size: 44px;
        font-weight: 800;
        color: #fff;
        margin-bottom: 12px;
    }
    .page-hero-custom h1 .highlight { color: var(--accent); }
    .page-hero-custom p {
        font-size: 17px;
        color: rgba(255,255,255,0.7);
        max-width: 600px;
        line-height: 1.7;
    }
    .page-hero-custom .breadcrumb {
        margin-top: 20px;
        font-size: 13px;
        color: rgba(255,255,255,0.45);
    }
    .page-hero-custom .breadcrumb a { color: rgba(255,255,255,0.65); }
    .page-hero-custom .breadcrumb a:hover { color: var(--accent); }

    .stat-card-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 32px 24px;
        text-align: center;
        transition: var(--transition);
    }
    .stat-card:hover { border-color: var(--accent); transform: translateY(-4px); box-shadow: var(--shadow-md); }
    .stat-card-icon {
        width: 52px; height: 52px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 14px; font-size: 20px; color: #fff;
        background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    }
    .stat-card-value {
        font-family: 'Playfair Display', serif;
        font-size: 30px; font-weight: 700; color: var(--primary); margin-bottom: 4px;
    }
    .stat-card-label { font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }

    .timeline { position: relative; padding: 20px 0; }
    .timeline::before {
        content: ''; position: absolute; left: 50%; top: 0; bottom: 0; width: 2px;
        background: linear-gradient(to bottom, var(--accent), var(--teal));
        transform: translateX(-50%);
    }
    .timeline-item { display: flex; align-items: flex-start; margin-bottom: 50px; position: relative; }
    .timeline-item:nth-child(odd) { flex-direction: row-reverse; }
    .timeline-content {
        width: 45%; background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); padding: 28px; box-shadow: var(--shadow-sm);
        transition: var(--transition);
    }
    .timeline-content:hover { box-shadow: var(--shadow-md); border-color: var(--accent); }
    .timeline-dot {
        position: absolute; left: 50%; top: 10px; width: 16px; height: 16px;
        background: var(--accent); border: 3px solid var(--white); border-radius: 50%;
        transform: translateX(-50%); box-shadow: 0 0 0 4px rgba(200,151,62,0.2); z-index: 2;
    }
    .timeline-year {
        font-family: 'Playfair Display', serif; font-size: 14px; font-weight: 700;
        color: var(--accent); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;
    }
    .timeline-content h3 { font-size: 18px; margin-bottom: 8px; }
    .timeline-content p { font-size: 14px; color: var(--text-muted); line-height: 1.7; }

    .advantage-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
    .advantage-card {
        display: flex; gap: 20px; padding: 28px;
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); transition: var(--transition);
    }
    .advantage-card:hover { border-color: var(--accent); box-shadow: var(--shadow-md); transform: translateY(-2px); }
    .advantage-icon {
        width: 52px; height: 52px; min-width: 52px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; color: #fff;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
    }
    .advantage-card h3 { font-size: 17px; margin-bottom: 6px; }
    .advantage-card p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }

    .segment-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .segment-card {
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); overflow: hidden; transition: var(--transition);
    }
    .segment-card:hover { border-color: var(--accent); box-shadow: var(--shadow-lg); transform: translateY(-4px); }
    .segment-card-img { height: 180px; overflow: hidden; background: var(--section-alt); }
    .segment-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
    .segment-card:hover .segment-card-img img { transform: scale(1.05); }
    .segment-card-body { padding: 24px; }
    .segment-card-body h3 { font-size: 18px; margin-bottom: 8px; }
    .segment-card-body p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }
    .segment-tag {
        display: inline-block; padding: 4px 12px; border-radius: 50px;
        font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
        background: var(--accent-light); color: var(--accent-dark); margin-top: 12px;
    }

    @media (max-width: 1024px) {
        .stat-card-grid { grid-template-columns: repeat(2, 1fr); }
        .timeline::before { left: 20px; }
        .timeline-item, .timeline-item:nth-child(odd) { flex-direction: row; padding-left: 50px; }
        .timeline-content { width: 100%; }
        .timeline-dot { left: 20px; }
    }
    @media (max-width: 768px) {
        .page-hero-custom h1 { font-size: 30px; }
        .stat-card-grid { grid-template-columns: 1fr; }
        .advantage-grid { grid-template-columns: 1fr; }
        .segment-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<!-- Hero -->
<div class="page-hero-custom">
    <div class="hero-inner">
        <div class="breadcrumb">
            <a href="/">{{ __t('breadcrumb.home', 'Home') }}</a> <span>/</span> <span>{{ __t('industry_page.breadcrumb_industry', 'Industry Overview') }}</span>
        </div>
        <h1>{!! __t('industry_page.title_html', 'Bangladesh <span class="highlight">Garment Industry</span>') !!}</h1>
        <p>{{ __t('industry_page.subtitle', "The world's second-largest apparel exporter, combining scale, skilled labor, competitive pricing, and a growing commitment to sustainability.") }}</p>
    </div>
</div>

<!-- Industry Stats -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('industry_page.stats_label', 'Industry at a Glance') }}</div>
            <h2 class="section-title">{{ __t('industry_page.stats_heading', 'Bangladesh RMG by the Numbers') }}</h2>
            <p class="section-subtitle">{{ __t('industry_page.stats_subtitle', 'A powerhouse driving global fashion supply chains with unmatched scale and value.') }}</p>
        </div>
        <div class="stat-card-grid">
            @foreach($stats as $stat)
            <div class="stat-card">
                <div class="stat-card-icon"><i class="fa-solid {{ $stat['icon'] }}"></i></div>
                <div class="stat-card-value">{{ $stat['value'] }}</div>
                <div class="stat-card-label">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Timeline -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('industry_page.journey_label', 'Our Journey') }}</div>
            <h2 class="section-title">{{ __t('industry_page.journey_heading', 'Industry Evolution') }}</h2>
            <p class="section-subtitle">{{ __t('industry_page.journey_subtitle', 'From modest beginnings to a global manufacturing leader.') }}</p>
        </div>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">{{ __t('industry_page.timeline_1977_year', '1977') }}</div>
                    <h3>{{ __t('industry_page.timeline_1977_title', 'First Export Order') }}</h3>
                    <p>{{ __t('industry_page.timeline_1977_desc', 'Bangladesh ships its first garment export — a small order of shirts to a European buyer.') }}</p>
                </div>
                <div class="timeline-dot"></div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">{{ __t('industry_page.timeline_1985_year', '1985') }}</div>
                    <h3>{{ __t('industry_page.timeline_1985_title', 'EPZ Era') }}</h3>
                    <p>{{ __t('industry_page.timeline_1985_desc', 'Export Processing Zones attract foreign investment and accelerate factory construction.') }}</p>
                </div>
                <div class="timeline-dot"></div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">{{ __t('industry_page.timeline_2005_year', '2005') }}</div>
                    <h3>{{ __t('industry_page.timeline_2005_title', 'Post-MFA Adaptation') }}</h3>
                    <p>{{ __t('industry_page.timeline_2005_desc', 'End of the Multi-Fiber Arrangement. Bangladesh adapts through cost efficiency and vertical integration.') }}</p>
                </div>
                <div class="timeline-dot"></div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">{{ __t('industry_page.timeline_2013_year', '2013') }}</div>
                    <h3>{{ __t('industry_page.timeline_2013_title', 'Safety Revolution') }}</h3>
                    <p>{{ __t('industry_page.timeline_2013_desc', 'Rana Plaza transforms the industry. Accord and Alliance drive unprecedented safety improvements.') }}</p>
                </div>
                <div class="timeline-dot"></div>
            </div>
            <div class="timeline-item">
                <div class="timeline-content">
                    <div class="timeline-year">{{ __t('industry_page.timeline_2020s_year', '2020s') }}</div>
                    <h3>{{ __t('industry_page.timeline_2020s_title', 'Green Factory Revolution') }}</h3>
                    <p>{{ __t('industry_page.timeline_2020s_desc', 'Bangladesh leads with 230+ LEED-certified factories and growing renewable energy adoption.') }}</p>
                </div>
                <div class="timeline-dot"></div>
            </div>
        </div>
    </div>
</section>

<!-- Advantages -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('industry_page.edge_label', 'Competitive Edge') }}</div>
            <h2 class="section-title">{{ __t('industry_page.edge_heading', 'Why Source from Bangladesh') }}</h2>
            <p class="section-subtitle">{{ __t('industry_page.edge_subtitle', 'Strategic advantages that make Bangladesh the preferred sourcing destination.') }}</p>
        </div>
        <div class="advantage-grid">
            <div class="advantage-card">
                <div class="advantage-icon"><i class="fa-solid fa-coins"></i></div>
                <div>
                    <h3>{{ __t('industry_page.adv_cost', 'Cost Competitiveness') }}</h3>
                    <p>{{ __t('industry_page.adv_cost_desc', 'Among the lowest production costs globally with government incentives and bonded warehouse facilities.') }}</p>
                </div>
            </div>
            <div class="advantage-card">
                <div class="advantage-icon"><i class="fa-solid fa-users"></i></div>
                <div>
                    <h3>{{ __t('industry_page.adv_workforce', 'Massive Skilled Workforce') }}</h3>
                    <p>{{ __t('industry_page.adv_workforce_desc', 'Over 4 million workers with deep expertise in woven, knit, and sweater production.') }}</p>
                </div>
            </div>
            <div class="advantage-card">
                <div class="advantage-icon"><i class="fa-solid fa-industry"></i></div>
                <div>
                    <h3>{{ __t('industry_page.adv_vertical', 'Vertical Integration') }}</h3>
                    <p>{{ __t('industry_page.adv_vertical_desc', 'From spinning to finishing — fully integrated supply chains reduce lead times.') }}</p>
                </div>
            </div>
            <div class="advantage-card">
                <div class="advantage-icon"><i class="fa-solid fa-clock"></i></div>
                <div>
                    <h3>{{ __t('industry_page.adv_turnaround', 'Quick Turnaround') }}</h3>
                    <p>{{ __t('industry_page.adv_turnaround_desc', 'Streamlined production with 60-90 day lead times and efficient port operations.') }}</p>
                </div>
            </div>
            <div class="advantage-card">
                <div class="advantage-icon"><i class="fa-solid fa-handshake"></i></div>
                <div>
                    <h3>{{ __t('industry_page.adv_trade', 'Trade Agreements') }}</h3>
                    <p>{{ __t('industry_page.adv_trade_desc', 'Duty-free access to EU, UK, and Australian markets under GSP/EBA programs.') }}</p>
                </div>
            </div>
            <div class="advantage-card">
                <div class="advantage-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <div>
                    <h3>{{ __t('industry_page.adv_safety', 'Compliance & Safety') }}</h3>
                    <p>{{ __t('industry_page.adv_safety_desc', 'Industry-leading safety standards through national and international programs.') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Segments -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('industry_page.make_label', 'What We Make') }}</div>
            <h2 class="section-title">{{ __t('industry_page.make_heading', 'Key Product Segments') }}</h2>
            <p class="section-subtitle">{{ __t('industry_page.make_subtitle', 'Bangladesh specializes in a diverse range of garment categories.') }}</p>
        </div>
        <div class="segment-grid">
            <div class="segment-card">
                <div class="segment-card-img">
                    <img src="https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?q=80&w=600" alt="Woven">
                </div>
                <div class="segment-card-body">
                    <h3>{{ __t('industry_page.segment_woven', 'Woven Garments') }}</h3>
                    <p>{{ __t('industry_page.segment_woven_desc', 'Shirts, trousers, jackets, dresses, and outerwear for global markets.') }}</p>
                    <span class="segment-tag">{{ __t('industry_page.segment_woven_tag', '55% of exports') }}</span>
                </div>
            </div>
            <div class="segment-card">
                <div class="segment-card-img">
                    <img src="https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=600" alt="Knit">
                </div>
                <div class="segment-card-body">
                    <h3>{{ __t('industry_page.segment_knit', 'Knitwear') }}</h3>
                    <p>{{ __t('industry_page.segment_knit_desc', 'T-shirts, polo shirts, sweatshirts, underwear, and activewear.') }}</p>
                    <span class="segment-tag">{{ __t('industry_page.segment_knit_tag', '35% of exports') }}</span>
                </div>
            </div>
            <div class="segment-card">
                <div class="segment-card-img">
                    <img src="https://images.unsplash.com/photo-1434389677669-e08b4cda3a00?q=80&w=600" alt="Sweaters">
                </div>
                <div class="segment-card-body">
                    <h3>{{ __t('industry_page.segment_sweater', 'Sweaters') }}</h3>
                    <p>{{ __t('industry_page.segment_sweater_desc', 'Full-range sweater production from flat-knit to jacquard.') }}</p>
                    <span class="segment-tag">{{ __t('industry_page.segment_sweater_tag', '10% of exports') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Certifications -->
@if($certifications->count())
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('industry_page.recognition_label', 'Recognition') }}</div>
            <h2 class="section-title">{{ __t('industry_page.recognition_heading', 'Industry Certifications') }}</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px;">
            @foreach($certifications as $cert)
            <div style="text-align: center; padding: 28px 20px; background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-lg); transition: var(--transition);" onmouseover="this.style.borderColor='var(--accent)'; this.style.transform='translateY(-3px)'" onmouseout="this.style.borderColor='var(--border)'; this.style.transform='none'">
                @if($cert->logo)
                    <img src="{{ Str::startsWith($cert->logo, 'http') ? $cert->logo : asset('storage/' . $cert->logo) }}" alt="{{ $cert->name }}" style="height: 50px; object-fit: contain; margin: 0 auto 12px;">
                @else
                    <div style="width: 60px; height: 60px; border-radius: 14px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px; background: linear-gradient(135deg, var(--accent), var(--accent-hover)); color: #fff; font-size: 24px;">
                        <i class="fa-solid fa-award"></i>
                    </div>
                @endif
                <h4 style="font-family: 'DM Sans', sans-serif; font-size: 14px; margin-bottom: 4px;">{{ $cert->name }}</h4>
                @if($cert->extranet_link)
                    <a href="{{ $cert->extranet_link }}" target="_blank" style="font-size: 12px; color: var(--accent);">Verify <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i></a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="cta-section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); text-align: center; padding: 80px 0;">
    <div class="container">
        <h2 style="font-size: 36px; color: #fff; margin-bottom: 14px;">{{ __t('industry_page.cta_heading', 'Ready to Source from Bangladesh?') }}</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.65); max-width: 560px; margin: 0 auto 32px; line-height: 1.7; position: relative;">{{ __t('industry_page.cta_subtitle', "Connect with verified manufacturers and explore Bangladesh's garment capabilities.") }}</p>
        <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; position: relative;">
            <a href="/supplier-directory" class="btn btn-primary btn-lg">{{ __t('industry_page.cta_browse', 'Browse Suppliers') }}</a>
            <a href="/contact" class="btn btn-outline-light btn-lg">{{ __t('industry_page.cta_contact', 'Contact Us') }}</a>
        </div>
    </div>
</section>
@endsection

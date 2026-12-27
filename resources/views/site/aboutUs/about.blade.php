@extends('layouts/site')

@section('title', __t('about_page.title', 'About Us - TexEurop'))

@section('styles')
<style>
    /* ===== Compact Page Breadcrumb Bar (matches site/page.blade.php) ===== */
    .page-breadcrumb-bar {
        background: var(--light-bg);
        border-bottom: 1px solid var(--border);
        padding: 18px 0;
    }
    .page-breadcrumb-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }
    .page-breadcrumb-title {
        font-size: 24px;
        font-weight: 700;
        color: var(--primary);
        margin: 0;
        line-height: 1.25;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .page-breadcrumb-title::before {
        content: '';
        width: 4px;
        height: 22px;
        border-radius: 4px;
        background: var(--accent);
        display: inline-block;
        flex-shrink: 0;
    }
    .page-breadcrumb-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--text-muted);
        margin: 0;
        padding: 6px 14px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-full);
    }
    .page-breadcrumb-nav a {
        color: var(--text-muted);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-weight: 500;
        transition: var(--transition-fast);
    }
    .page-breadcrumb-nav a:hover {
        color: var(--accent);
    }
    .page-breadcrumb-nav .sep {
        font-size: 10px;
        color: var(--text-light);
    }
    .page-breadcrumb-nav .current {
        color: var(--accent);
        font-weight: 600;
    }
    body.dark-mode .page-breadcrumb-nav {
        background: var(--dark-alt);
    }

    /* ===== Shared Section Helpers ===== */
    .about-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }
    .about-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.8px;
        color: var(--accent);
        background: var(--accent-light);
        padding: 6px 14px;
        border-radius: var(--radius-full);
        margin-bottom: 14px;
    }
    .about-heading {
        font-family: 'Playfair Display', serif;
        font-size: 36px;
        font-weight: 700;
        color: var(--primary);
        line-height: 1.25;
        margin: 0 0 14px;
    }
    .about-lead {
        font-size: 15px;
        color: var(--text-muted);
        line-height: 1.8;
        margin: 0 0 16px;
    }

    /* ===== Who We Are Split ===== */
    .about-overview-grid {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 48px;
        align-items: center;
    }
    .about-checklist {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 24px;
    }
    .about-check-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main);
        background: var(--light-bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 12px 14px;
    }
    .about-check-item i {
        color: var(--accent);
        font-size: 15px;
        flex-shrink: 0;
    }
    .about-highlight-panel {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
        border-radius: var(--radius-2xl);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        height: 380px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .about-overview-slider {
        position: relative;
        width: 100%;
        height: 100%;
    }
    .about-overview-slide {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        transition: opacity 0.9s ease;
        z-index: 1;
        display: block;
    }
    .about-overview-slide.active {
        opacity: 1;
        z-index: 2;
    }
    .about-overview-dots {
        position: absolute;
        bottom: 14px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 8px;
        z-index: 3;
        padding: 6px 10px;
        background: rgba(15, 23, 42, 0.45);
        backdrop-filter: blur(6px);
        border-radius: var(--radius-full);
    }
    .about-overview-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.45);
        border: none;
        padding: 0;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .about-overview-dot.active {
        width: 22px;
        border-radius: 999px;
        background: var(--accent);
    }
    .about-highlight-fallback {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: rgba(255,255,255,0.45);
        font-size: 13px;
        padding: 40px;
    }
    .about-highlight-fallback i {
        font-size: 56px;
        opacity: 0.45;
    }

    /* ===== Stats Strip ===== */
    .about-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .about-stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: 28px 20px;
        text-align: center;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }
    .about-stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        opacity: 0;
        transition: var(--transition);
    }
    .about-stat-card:nth-child(1)::before { background: linear-gradient(90deg, #f97316, #f59e0b); }
    .about-stat-card:nth-child(2)::before { background: linear-gradient(90deg, #06b6d4, #0891b2); }
    .about-stat-card:nth-child(3)::before { background: linear-gradient(90deg, #8b5cf6, #7c3aed); }
    .about-stat-card:nth-child(4)::before { background: linear-gradient(90deg, #22c55e, #84cc16); }
    .about-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
        border-color: transparent;
    }
    .about-stat-card:hover::before {
        opacity: 1;
    }
    .about-stat-num {
        font-family: 'Playfair Display', serif;
        font-size: 34px;
        font-weight: 700;
        color: var(--primary);
        line-height: 1.1;
        margin-bottom: 6px;
    }
    .about-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    /* ===== Commitment Cards ===== */
    .about-commit-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }
    .about-commit-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        overflow: hidden;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
    }
    .about-commit-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-lg);
        border-color: var(--accent);
    }
    .about-commit-media {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .about-commit-media.teal-bg {
        background: linear-gradient(135deg, #0891b2 0%, #0f172a 100%);
    }
    .about-commit-media.green-bg {
        background: linear-gradient(135deg, #15803d 0%, #0f172a 100%);
    }
    .about-commit-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        position: relative;
        z-index: 2;
    }
    .about-commit-card:hover .about-commit-media img {
        transform: scale(1.06);
    }
    .about-commit-fallback {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255,255,255,0.22);
        font-size: 62px;
        z-index: 1;
    }
    .about-commit-body {
        padding: 26px 24px 28px;
        flex: 1;
    }
    .about-commit-icon {
        width: 44px;
        height: 44px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #fff;
        margin-bottom: 16px;
    }
    .about-commit-card:nth-child(1) .about-commit-icon { background: linear-gradient(135deg, #f97316, #f59e0b); }
    .about-commit-card:nth-child(2) .about-commit-icon { background: linear-gradient(135deg, #06b6d4, #0891b2); }
    .about-commit-card:nth-child(3) .about-commit-icon { background: linear-gradient(135deg, #22c55e, #16a34a); }
    .about-commit-body h3 {
        font-size: 18px;
        font-weight: 700;
        color: var(--primary);
        margin: 0 0 10px;
    }
    .about-commit-body p {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.75;
        margin: 0;
    }

    /* ===== Mission & Vision ===== */
    .about-mv-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }
    .about-mv-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: 36px 32px;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
    }
    .about-mv-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    .about-mv-card.mission::before { background: linear-gradient(90deg, #f97316, #f59e0b); }
    .about-mv-card.vision::before { background: linear-gradient(90deg, #06b6d4, #8b5cf6); }
    .about-mv-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
    }
    .about-mv-icon {
        width: 54px;
        height: 54px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: #fff;
        margin-bottom: 20px;
    }
    .about-mv-card.mission .about-mv-icon {
        background: linear-gradient(135deg, #f97316, #f59e0b);
        box-shadow: 0 6px 18px rgba(249,115,22,0.28);
    }
    .about-mv-card.vision .about-mv-icon {
        background: linear-gradient(135deg, #06b6d4, #8b5cf6);
        box-shadow: 0 6px 18px rgba(6,182,212,0.28);
    }
    .about-mv-card h3 {
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        font-weight: 700;
        color: var(--primary);
        margin: 0 0 12px;
    }
    .about-mv-card p {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.85;
        margin: 0;
    }

    /* ===== Why Choose Us ===== */
    .about-why-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .about-why-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: 30px 22px;
        text-align: center;
        transition: var(--transition);
    }
    .about-why-card:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-md);
        border-color: var(--accent);
    }
    .about-why-icon {
        width: 58px;
        height: 58px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        font-size: 22px;
        color: #fff;
    }
    .about-why-card:nth-child(1) .about-why-icon { background: linear-gradient(135deg, #f97316, #f59e0b); box-shadow: 0 6px 16px rgba(249,115,22,0.25); }
    .about-why-card:nth-child(2) .about-why-icon { background: linear-gradient(135deg, #06b6d4, #8b5cf6); box-shadow: 0 6px 16px rgba(6,182,212,0.25); }
    .about-why-card:nth-child(3) .about-why-icon { background: linear-gradient(135deg, #8b5cf6, #f43f5e); box-shadow: 0 6px 16px rgba(139,92,246,0.25); }
    .about-why-card:nth-child(4) .about-why-icon { background: linear-gradient(135deg, #22c55e, #84cc16); box-shadow: 0 6px 16px rgba(34,197,94,0.25); }
    .about-why-card h4 {
        font-size: 16px;
        font-weight: 700;
        color: var(--primary);
        margin: 0 0 8px;
    }
    .about-why-card p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.7;
        margin: 0;
    }

    /* ===== Closing CTA Banner ===== */
    .about-cta-box {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #0f172a 100%);
        border-radius: var(--radius-2xl);
        padding: 56px 32px;
        text-align: center;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }
    .about-cta-box::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 420px;
        height: 420px;
        background: radial-gradient(circle, rgba(249,115,22,0.14) 0%, transparent 70%);
        border-radius: 50%;
    }
    .about-cta-box::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -10%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(6,182,212,0.12) 0%, transparent 70%);
        border-radius: 50%;
    }
    .about-cta-box h2 {
        font-family: 'Playfair Display', serif;
        font-size: 34px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 14px;
        position: relative;
        z-index: 2;
    }
    .about-cta-box p {
        font-size: 15px;
        color: rgba(255,255,255,0.78);
        line-height: 1.8;
        max-width: 650px;
        margin: 0 auto 28px;
        position: relative;
        z-index: 2;
    }
    .about-cta-actions {
        display: flex;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }

    /* ===== Responsive ===== */
    @media (max-width: 1024px) {
        .about-overview-grid { grid-template-columns: 1fr; gap: 32px; }
        .about-stats-grid { grid-template-columns: repeat(2, 1fr); }
        .about-commit-grid { grid-template-columns: 1fr; }
        .about-why-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .page-breadcrumb-bar { padding: 14px 0; }
        .page-breadcrumb-title { font-size: 20px; }
        .page-breadcrumb-inner { flex-direction: column; align-items: flex-start; gap: 10px; }
        .about-heading { font-size: 28px; }
        .about-checklist { grid-template-columns: 1fr; }
        .about-stats-grid { grid-template-columns: 1fr 1fr; gap: 14px; }
        .about-mv-grid { grid-template-columns: 1fr; }
        .about-why-grid { grid-template-columns: 1fr; }
        .about-cta-box { padding: 40px 20px; }
        .about-cta-box h2 { font-size: 26px; }
    }
</style>
@endsection

@section('content')

<!-- Compact Page Header & Breadcrumb -->
<div class="page-breadcrumb-bar">
    <div class="container">
        <div class="page-breadcrumb-inner">
            <h1 class="page-breadcrumb-title">{{ __t('about_page.heading', 'About Us') }}</h1>
            <nav class="page-breadcrumb-nav" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>{{ __t('breadcrumb.home', 'Home') }}</span>
                </a>
                <i class="fa-solid fa-chevron-right sep"></i>
                <span class="current">{{ __t('about_page.heading', 'About Us') }}</span>
            </nav>
        </div>
    </div>
</div>

<!-- 1. Company Overview (Who We Are) -->
<section class="section">
    <div class="about-container">
        <div class="about-overview-grid">
            <div>
                <div class="about-eyebrow">
                    <i class="fa-solid fa-industry"></i>
                    {{ __t('about_page.section_heading', 'Who We Are') }}
                </div>
                <h2 class="about-heading">
                    {{ __t('about_page.who_heading', 'Welcome to TexEurop') }}
                </h2>
                <p class="about-lead">
                    {{ __t('about_page.who_text_1', 'TexEurop specialises in manufacturing organic cotton and fast fashion knitwear for global brands, independent boutiques and specialist retailers.') }}
                </p>
                <p class="about-lead">
                    {{ __t('about_page.who_text_2', 'We believe in combining modern technology, skilled professionals, and efficient production processes to deliver quality products and reliable manufacturing solutions to our customers.') }}
                </p>

                <div class="about-checklist">
                    <div class="about-check-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ __t('about_page.check_1', 'Organic & Sustainable Knitwear') }}</span>
                    </div>
                    <div class="about-check-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ __t('about_page.check_2', 'Strict International Compliance') }}</span>
                    </div>
                    <div class="about-check-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ __t('about_page.check_3', 'Modern In-House Production') }}</span>
                    </div>
                    <div class="about-check-item">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ __t('about_page.check_4', 'On-Time Global Export Delivery') }}</span>
                    </div>
                </div>
            </div>

            @php
                $overviewImages = $about->overview_images ?? null;
                if (is_string($overviewImages)) {
                    $overviewImages = json_decode($overviewImages, true);
                }
                if (empty($overviewImages) && !empty($about->overview_image)) {
                    $overviewImages = [$about->overview_image];
                }
                $overviewImages = is_array($overviewImages) ? array_values(array_filter($overviewImages)) : [];
                if (empty($overviewImages)) {
                    $overviewImages = [
                        'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=1000&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1520006403909-838d6b92c22e?q=80&w=1000&auto=format&fit=crop',
                        'https://images.unsplash.com/photo-1584917865442-de89df76afd3?q=80&w=1000&auto=format&fit=crop',
                    ];
                }
            @endphp
            <div class="about-highlight-panel" id="aboutOverviewSlider">
                <div class="about-overview-slider">
                    @foreach($overviewImages as $idx => $imgPath)
                        <img src="{{ Str::startsWith($imgPath, ['http://', 'https://']) ? $imgPath : asset('storage/' . $imgPath) }}"
                             alt="{{ __t('about_page.who_heading', 'TexEurop') }}"
                             class="about-overview-slide {{ $idx === 0 ? 'active' : '' }}">
                    @endforeach
                    @if(count($overviewImages) > 1)
                        <div class="about-overview-dots">
                            @foreach($overviewImages as $idx => $imgPath)
                                <button type="button"
                                        class="about-overview-dot {{ $idx === 0 ? 'active' : '' }}"
                                        data-index="{{ $idx }}"
                                        aria-label="Slide {{ $idx + 1 }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Factory Key Facts Strip -->
<section class="section section-bg" style="padding: 56px 0;">
    <div class="about-container">
        <div class="about-stats-grid">
            <div class="about-stat-card">
                <div class="about-stat-num">{{ __t('about_page.stat_1_value', '30+') }}</div>
                <div class="about-stat-label">{{ __t('about_page.stat_1_label', 'Years of Experience') }}</div>
            </div>
            <div class="about-stat-card">
                <div class="about-stat-num">{{ __t('about_page.stat_2_value', '2,500+') }}</div>
                <div class="about-stat-label">{{ __t('about_page.stat_2_label', 'Skilled Workforce') }}</div>
            </div>
            <div class="about-stat-card">
                <div class="about-stat-num">{{ __t('about_page.stat_3_value', '1M+') }}</div>
                <div class="about-stat-label">{{ __t('about_page.stat_3_label', 'Monthly Capacity (Pcs)') }}</div>
            </div>
            <div class="about-stat-card">
                <div class="about-stat-num">{{ __t('about_page.stat_4_value', '20+') }}</div>
                <div class="about-stat-label">{{ __t('about_page.stat_4_label', 'Export Countries') }}</div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Our Core Commitments -->
<section class="section">
    <div class="about-container">
        <div class="section-header">
            <div class="section-label">{{ __t('about_page.commitment_label', 'Our Standards') }}</div>
            <h2 class="section-title">{{ __t('about_page.commitment_heading', 'Our Core Commitments') }}</h2>
            <p class="section-subtitle">
                {{ __t('about_page.commitment_subtitle', 'The company has specialised in manufacturing organic cotton and fast fashion knitwear for global brands, independent boutiques and specialist retailers.') }}
            </p>
        </div>

        <div class="about-commit-grid">
            <!-- Compliance -->
            <div class="about-commit-card">
                <div class="about-commit-media">
                    <div class="about-commit-fallback"><i class="fa-solid fa-shield-halved"></i></div>
                    <img src="{{ asset('site/images/compliance.jpg') }}" alt="Compliance" onerror="this.style.display='none'">
                </div>
                <div class="about-commit-body">
                    <div class="about-commit-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3>{{ __t('about_page.compliance_heading', 'Compliance') }}</h3>
                    <p>{{ __t('about_page.compliance_text', 'Our factory maintains full compliance with international laws, Human Rights, Social Compliance, Technical Compliance, C-TPAT, Labor Law and other rules and instructions from concerned authorities.') }}</p>
                </div>
            </div>

            <!-- Employee & Social Commitment -->
            <div class="about-commit-card">
                <div class="about-commit-media teal-bg">
                    <div class="about-commit-fallback"><i class="fa-solid fa-people-group"></i></div>
                    <img src="{{ asset('site/images/employee-commitment.jpg') }}" alt="Employee and Social Commitment" onerror="this.style.display='none'">
                </div>
                <div class="about-commit-body">
                    <div class="about-commit-icon"><i class="fa-solid fa-people-group"></i></div>
                    <h3>{{ __t('about_page.employee_heading', 'Employee & Social Commitment') }}</h3>
                    <p>{{ __t('about_page.employee_text', 'As an organisation, our strength is focused on our employees and the development of their skills, enabling us to offer the best products and services to our customers. Through sponsorship, we also support local, regional and national sports and charity activities.') }}</p>
                </div>
            </div>

            <!-- Sustainable Development -->
            <div class="about-commit-card">
                <div class="about-commit-media green-bg">
                    <div class="about-commit-fallback"><i class="fa-solid fa-leaf"></i></div>
                    <img src="{{ asset('site/images/sustainable-development.jpg') }}" alt="Sustainable Development" onerror="this.style.display='none'">
                </div>
                <div class="about-commit-body">
                    <div class="about-commit-icon"><i class="fa-solid fa-leaf"></i></div>
                    <h3>{{ __t('about_page.sustainable_heading', 'Sustainable Development') }}</h3>
                    <p>{{ __t('about_page.sustainable_text', 'Since the beginning, we have always strived to provide the best quality products to our customers that are sourced and manufactured ethically. We continuously work towards reducing plastic consumption and improving sustainability. Our facilities maintain OEKO-TEX and other compliance standards, with a focus on energy conservation, waste management and a safe working environment.') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Mission & Vision -->
<section class="section section-bg">
    <div class="about-container">
        <div class="about-mv-grid">
            <div class="about-mv-card mission">
                <div class="about-mv-icon"><i class="fa-solid fa-bullseye"></i></div>
                <h3>{{ __t('about_page.mission_heading', 'Our Mission') }}</h3>
                <p>{{ __t('about_page.mission_text', 'Our mission is to provide high-quality knitwear and reliable manufacturing solutions while maintaining professional standards, operational efficiency, and customer satisfaction.') }}</p>
            </div>

            <div class="about-mv-card vision">
                <div class="about-mv-icon"><i class="fa-solid fa-eye"></i></div>
                <h3>{{ __t('about_page.vision_heading', 'Our Vision') }}</h3>
                <p>{{ __t('about_page.vision_text', 'Our vision is to become a trusted name in the global knitwear manufacturing industry through innovation, sustainable practices, product excellence, and lasting customer relationships.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Why Choose Us -->
<section class="section">
    <div class="about-container">
        <div class="section-header">
            <div class="section-label">{{ __t('about_page.why_label', 'Our Strengths') }}</div>
            <h2 class="section-title">{{ __t('about_page.why_heading', 'Why Choose TexEurop') }}</h2>
            <p class="section-subtitle">{{ __t('about_page.why_subtitle', 'We are dedicated to delivering value through quality, commitment, and continuous improvement.') }}</p>
        </div>

        <div class="about-why-grid">
            <div class="about-why-card">
                <div class="about-why-icon"><i class="fa-solid fa-medal"></i></div>
                <h4>{{ __t('about_page.quality_heading', 'Quality Commitment') }}</h4>
                <p>{{ __t('about_page.quality_text', 'We prioritize quality and consistency in every aspect of our operations.') }}</p>
            </div>

            <div class="about-why-card">
                <div class="about-why-icon"><i class="fa-solid fa-lightbulb"></i></div>
                <h4>{{ __t('about_page.innovation_heading', 'Innovation') }}</h4>
                <p>{{ __t('about_page.innovation_text', 'We embrace modern ideas and technologies to improve our processes.') }}</p>
            </div>

            <div class="about-why-card">
                <div class="about-why-icon"><i class="fa-solid fa-users"></i></div>
                <h4>{{ __t('about_page.team_heading', 'Skilled Team') }}</h4>
                <p>{{ __t('about_page.team_text', 'Our people are the foundation of our commitment to excellence.') }}</p>
            </div>

            <div class="about-why-card">
                <div class="about-why-icon"><i class="fa-solid fa-handshake"></i></div>
                <h4>{{ __t('about_page.trust_heading', 'Customer Trust') }}</h4>
                <p>{{ __t('about_page.trust_text', 'We value lasting relationships built on trust, transparency, and reliability.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- 6. Closing CTA Section -->
<section class="section" style="padding-top: 0;">
    <div class="about-container">
        <div class="about-cta-box">
            <h2>{{ __t('about_page.closing_heading', 'Growing Together with Excellence') }}</h2>
            <p>{{ __t('about_page.closing_text', 'At TexEurop, we look forward to building meaningful partnerships and creating a better future through quality, innovation, sustainability, and dedication.') }}</p>
            <div class="about-cta-actions">
                <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">
                    <i class="fa-solid fa-paper-plane"></i> {{ __t('nav.get_quote', 'Get a Quote') }}
                </a>
                <a href="{{ url('/catalog') }}" class="btn btn-outline-light btn-lg">
                    <i class="fa-solid fa-shirt"></i> {{ __t('about_page.view_catalog', 'View Product Catalog') }}
                </a>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('aboutOverviewSlider');
    if (!container) return;

    const slides = container.querySelectorAll('.about-overview-slide');
    const dots = container.querySelectorAll('.about-overview-dot');
    if (slides.length <= 1) return;

    let current = 0;
    let timer = null;
    const interval = 4000;

    function goTo(index) {
        slides[current].classList.remove('active');
        if (dots[current]) dots[current].classList.remove('active');
        current = (index + slides.length) % slides.length;
        slides[current].classList.add('active');
        if (dots[current]) dots[current].classList.add('active');
    }

    function start() {
        stop();
        timer = setInterval(function() {
            goTo(current + 1);
        }, interval);
    }

    function stop() {
        if (timer) clearInterval(timer);
    }

    dots.forEach(function(dot, idx) {
        dot.addEventListener('click', function() {
            goTo(idx);
            start();
        });
    });

    container.addEventListener('mouseenter', stop);
    container.addEventListener('mouseleave', start);

    start();
});
</script>

@endsection

@extends('layouts/site')

@section('title', $siteBasic['website_name'] ?: 'TexEurop')

@section('styles')
<style>
    /* Hero */
    .hero-section {
        position: relative;
        min-height: 90vh;
        background: linear-gradient(135deg, #0C2340 0%, #1B6B6D 60%, #0C2340 100%);
        display: flex;
        align-items: center;
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 700px;
        height: 700px;
        background: radial-gradient(circle, rgba(200,151,62,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-section::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -5%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(27,107,109,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        width: 100%;
    }
    .hero-inner { max-width: 720px; }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(200,151,62,0.12);
        border: 1px solid rgba(200,151,62,0.25);
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 12px;
        color: var(--accent);
        text-transform: uppercase;
        letter-spacing: 2.5px;
        font-weight: 600;
        margin-bottom: 28px;
    }
    .hero-badge i { font-size: 13px; }
    .hero-title {
        font-size: 54px;
        font-weight: 800;
        color: #fff;
        line-height: 1.1;
        margin-bottom: 20px;
    }
    .hero-title .highlight { color: var(--accent); }
    .hero-desc {
        font-size: 17px;
        color: rgba(255,255,255,0.7);
        line-height: 1.8;
        margin-bottom: 36px;
        max-width: 580px;
    }
    .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
    .hero-stats {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0,0,0,0.35);
        backdrop-filter: blur(16px);
        border-top: 1px solid rgba(255,255,255,0.08);
        z-index: 3;
    }
    .hero-stats-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 24px;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 20px;
    }
    .hero-stat { text-align: center; }
    .hero-stat-num {
        font-family: 'Playfair Display', serif;
        font-size: 28px;
        font-weight: 700;
        color: var(--accent);
        line-height: 1;
    }
    .hero-stat-label {
        font-size: 11px;
        color: rgba(255,255,255,0.5);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 6px;
    }

    /* Trust Bar */
    .trust-bar {
        background: var(--white);
        border-bottom: 1px solid var(--border);
        padding: 16px 0;
    }
    .trust-bar-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 30px;
    }
    .trust-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-main);
    }
    .trust-item i {
        font-size: 20px;
        color: var(--accent);
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--accent-light);
        border-radius: 8px;
    }

    /* About Section */
    .about-v2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }
    .about-img-wrapper {
        position: relative;
        border-radius: var(--radius-xl);
        overflow: hidden;
    }
    .about-img-wrapper img {
        width: 100%;
        height: 420px;
        object-fit: cover;
    }
    .about-img-badge {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: rgba(12,35,64,0.9);
        backdrop-filter: blur(10px);
        border-radius: var(--radius-lg);
        padding: 16px 24px;
        color: #fff;
        text-align: center;
    }
    .about-img-badge .num {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        font-weight: 700;
        color: var(--accent);
        line-height: 1;
    }
    .about-img-badge .label {
        font-size: 11px;
        color: rgba(255,255,255,0.6);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 4px;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
    }
    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 32px 24px;
        text-align: center;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--accent), var(--teal));
        opacity: 0;
        transition: var(--transition);
    }
    .stat-card:hover {
        border-color: var(--accent);
        box-shadow: var(--shadow-md);
        transform: translateY(-4px);
    }
    .stat-card:hover::before { opacity: 1; }
    .stat-card-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        font-size: 20px;
        color: #fff;
        background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    }
    .stat-card-value {
        font-family: 'Playfair Display', serif;
        font-size: 30px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 4px;
    }
    .stat-card-label {
        font-size: 12px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Process Steps */
    .process-steps {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0;
        position: relative;
    }
    .process-steps::before {
        content: '';
        position: absolute;
        top: 40px;
        left: 12.5%;
        right: 12.5%;
        height: 2px;
        background: linear-gradient(90deg, var(--accent), var(--teal), var(--accent));
    }
    .process-step {
        text-align: center;
        padding: 0 16px;
        position: relative;
    }
    .process-step-num {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        font-family: 'Playfair Display', serif;
        font-size: 26px;
        font-weight: 700;
        background: var(--white);
        border: 3px solid var(--accent);
        color: var(--accent);
        position: relative;
        z-index: 2;
        transition: var(--transition);
    }
    .process-step:hover .process-step-num {
        background: var(--accent);
        color: #fff;
        transform: scale(1.1);
    }
    .process-step h3 {
        font-family: 'DM Sans', sans-serif;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .process-step p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.6;
    }

    /* CTA */
    .cta-section {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        text-align: center;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }
    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(200,151,62,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .cta-section h2 {
        font-size: 36px;
        color: #fff;
        margin-bottom: 14px;
        position: relative;
    }
    .cta-section p {
        font-size: 16px;
        color: rgba(255,255,255,0.65);
        max-width: 560px;
        margin: 0 auto 32px;
        line-height: 1.7;
        position: relative;
    }

    @media (max-width: 1024px) {
        .hero-stats-inner { grid-template-columns: repeat(3, 1fr); }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .about-v2 { grid-template-columns: 1fr; gap: 40px; }
        .process-steps { grid-template-columns: repeat(2, 1fr); gap: 30px; }
        .process-steps::before { display: none; }
    }
    @media (max-width: 768px) {
        .hero-title { font-size: 32px; }
        .hero-desc { font-size: 15px; }
        .hero-stats-inner { grid-template-columns: repeat(2, 1fr); }
        .stats-grid { grid-template-columns: 1fr; }
        .process-steps { grid-template-columns: 1fr; }
        .cta-section h2 { font-size: 28px; }
    }
</style>
@endsection

@section('content')

<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="hero-content">
        <div class="hero-inner">
            <div class="hero-badge">
                <i class="fa-solid fa-industry"></i>
                Bangladesh Garment Industry
            </div>
            <h1 class="hero-title">
                The World's Premier<br>
                <span class="highlight">Sourcing Destination</span><br>
                for Quality Apparel
            </h1>
            <p class="hero-desc">
                Connecting global buyers with Bangladesh's 4,500+ garment manufacturers. 
                Verified suppliers, certified factories, and world-class production capabilities.
            </p>
            <div class="hero-actions">
                <a href="/supplier-directory" class="btn btn-primary btn-lg">Browse Suppliers</a>
                <a href="/contact" class="btn btn-outline-light btn-lg">Request Quote</a>
            </div>
        </div>
    </div>
    <div class="hero-stats">
        <div class="hero-stats-inner">
            <div class="hero-stat">
                <div class="hero-stat-num">$38.7B</div>
                <div class="hero-stat-label">Annual Exports</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">4,500+</div>
                <div class="hero-stat-label">Active Factories</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">4M+</div>
                <div class="hero-stat-label">Skilled Workers</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">230+</div>
                <div class="hero-stat-label">LEED Factories</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">160+</div>
                <div class="hero-stat-label">Export Destinations</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">7%</div>
                <div class="hero-stat-label">Global Market Share</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== TRUST BAR ===== -->
<section class="trust-bar">
    <div class="trust-bar-inner">
        <div class="trust-item"><i class="fa-solid fa-shield-halved"></i> BSCI</div>
        <div class="trust-item"><i class="fa-solid fa-leaf"></i> OEKO-TEX</div>
        <div class="trust-item"><i class="fa-solid fa-certificate"></i> SEDEX</div>
        <div class="trust-item"><i class="fa-solid fa-check-double"></i> WRAP</div>
        <div class="trust-item"><i class="fa-solid fa-building"></i> LEED</div>
        <div class="trust-item"><i class="fa-solid fa-seedling"></i> GOTS</div>
        <div class="trust-item"><i class="fa-solid fa-award"></i> ISO 9001</div>
    </div>
</section>

<!-- ===== ABOUT SECTION ===== -->
<section class="section">
    <div class="container">
        <div class="about-v2">
            <div>
                <div class="section-label">About TexEurop</div>
                <h2 style="font-size: 34px; margin-bottom: 16px;">Bangladesh's Gateway to Global Apparel Sourcing</h2>
                <p style="font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">
                    TexEurop is the premier B2B platform connecting international buyers with Bangladesh's world-class garment manufacturers. 
                    We simplify the sourcing process by providing verified suppliers, transparent capacity data, and comprehensive compliance information.
                </p>
                <p style="font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 24px;">
                    Bangladesh is the world's second-largest apparel exporter, producing $38.7 billion in annual exports. 
                    With 230+ LEED-certified green factories and 4 million skilled workers, the industry combines scale, quality, and sustainability.
                </p>
                <div class="about-features">
                    <div class="about-feature-item"><i class="fa-solid fa-check"></i> Verified Manufacturers</div>
                    <div class="about-feature-item"><i class="fa-solid fa-check"></i> Certified Factories</div>
                    <div class="about-feature-item"><i class="fa-solid fa-check"></i> Compliance Verified</div>
                    <div class="about-feature-item"><i class="fa-solid fa-check"></i> Direct Factory Contact</div>
                </div>
                <div style="margin-top: 28px; display: flex; gap: 12px;">
                    <a href="/industry" class="btn btn-dark">Industry Overview</a>
                    <a href="/supplier-directory" class="btn btn-outline">View Suppliers</a>
                </div>
            </div>
            <div class="about-img-wrapper">
                <img src="https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=800" alt="Garment Manufacturing">
                <div class="about-img-badge">
                    <div class="num">30+</div>
                    <div class="label">Years of Excellence</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== PRODUCT CATEGORIES ===== -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">What We Make</div>
            <h2 class="section-title">Product Categories</h2>
            <p class="section-subtitle">Bangladesh specializes in a diverse range of garment categories for global markets.</p>
        </div>

        @php
            $categories = \App\Models\ProductCategory::where('status', 'active')->orderBy('order')->withCount('products')->get();
        @endphp

        @if($categories->count())
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px;">
            @foreach($categories as $category)
            <div class="catalog-category-card">
                <h3 class="catalog-category-title">{{ $category->name }}</h3>
                <div class="catalog-category-image">
                    @if($category->image)
                        @if(Str::startsWith($category->image, 'http'))
                            <img src="{{ $category->image }}" alt="{{ $category->name }}">
                        @else
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
                        @endif
                    @else
                        <img src="https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=400" alt="{{ $category->name }}">
                    @endif
                </div>
                @if($category->description)
                    <p class="catalog-category-desc">{{ Str::limit($category->description, 100) }}</p>
                @endif
                <a href="/catalog/{{ $category->slug }}" class="btn btn-outline btn-sm" style="width: 100%;">View Products</a>
            </div>
            @endforeach
        </div>
        @else
        <p style="text-align: center; color: var(--text-muted);">No product categories available yet.</p>
        @endif
    </div>
</section>

<!-- ===== MANUFACTURING CAPABILITIES ===== -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Capabilities</div>
            <h2 class="section-title">Manufacturing Excellence</h2>
            <p class="section-subtitle">From raw material to finished garment — vertically integrated production.</p>
        </div>

        <div class="process-steps">
            <div class="process-step">
                <div class="process-step-num">01</div>
                <h3>Sourcing</h3>
                <p>Certified raw materials with full traceability.</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">02</div>
                <h3>Spinning & Weaving</h3>
                <p>Yarn production, knitting, and weaving.</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">03</div>
                <h3>Dyeing & Finishing</h3>
                <p>Color matching, treatment, and quality control.</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">04</div>
                <h3>Cut-Make-Trim</h3>
                <p>Precision cutting, sewing, and packaging.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== WHY BANGLADESH ===== -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Competitive Edge</div>
            <h2 class="section-title">Why Source from Bangladesh</h2>
            <p class="section-subtitle">Strategic advantages that make Bangladesh the preferred sourcing destination.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-icon"><i class="fa-solid fa-coins"></i></div>
                <div class="stat-card-value">Cost</div>
                <div class="stat-card-label">Competitive Production</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon"><i class="fa-solid fa-users"></i></div>
                <div class="stat-card-value">4M+</div>
                <div class="stat-card-label">Skilled Workers</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon"><i class="fa-solid fa-industry"></i></div>
                <div class="stat-card-value">Vertical</div>
                <div class="stat-card-label">Integrated Supply Chain</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-icon"><i class="fa-solid fa-leaf"></i></div>
                <div class="stat-card-value">230+</div>
                <div class="stat-card-label">LEED Green Factories</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== SUSTAINABILITY ===== -->
<section class="section" style="background: linear-gradient(135deg, #0C2340 0%, #1B6B6D 100%); color: #fff; position: relative; overflow: hidden;">
    <div style="position: absolute; top: -40%; right: -10%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(200,151,62,0.08) 0%, transparent 70%); border-radius: 50%;"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
            <div>
                <div class="section-label" style="color: var(--accent);">Sustainability</div>
                <h2 style="font-size: 34px; color: #fff; margin-bottom: 16px;">Leading Green Manufacturing</h2>
                <p style="font-size: 15px; color: rgba(255,255,255,0.7); line-height: 1.8; margin-bottom: 16px;">
                    Bangladesh leads the world in green garment manufacturing with 230+ LEED-certified factories — 
                    the highest number of any country. Our commitment to sustainability is verified by international standards.
                </p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 24px;">
                    <div style="padding: 16px; background: rgba(255,255,255,0.06); border-radius: var(--radius-lg); border: 1px solid rgba(255,255,255,0.08);">
                        <div style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--accent);">92</div>
                        <div style="font-size: 12px; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.5px;">Platinum LEED</div>
                    </div>
                    <div style="padding: 16px; background: rgba(255,255,255,0.06); border-radius: var(--radius-lg); border: 1px solid rgba(255,255,255,0.08);">
                        <div style="font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; color: var(--accent);">124</div>
                        <div style="font-size: 12px; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 0.5px;">Gold LEED</div>
                    </div>
                </div>
                <a href="/sustainability" class="btn btn-primary" style="margin-top: 28px;">Learn More</a>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1532601224476-15c79f2f7a51?q=80&w=800" alt="Sustainable Manufacturing" style="width: 100%; border-radius: var(--radius-xl); box-shadow: var(--shadow-xl);">
            </div>
        </div>
    </div>
</section>

<!-- ===== CLIENTS ===== -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Our Partners</div>
            <h2 class="section-title">Trusted by Global Brands</h2>
            <p class="section-subtitle">Leading retailers and brands source from Bangladesh manufacturers.</p>
        </div>

        @php
            $clients = \App\Models\Client::where('status', 'active')->orderBy('sort_order')->get();
        @endphp

        @if($clients->count())
        <div style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 40px;">
            @foreach($clients->take(8) as $client)
            <div style="text-align: center; opacity: 0.6; transition: opacity 0.3s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.6'">
                @if($client->logo)
                    @if(Str::startsWith($client->logo, 'http'))
                        <img src="{{ $client->logo }}" alt="{{ $client->name }}" style="height: 40px; object-fit: contain;">
                    @else
                        <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" style="height: 40px; object-fit: contain;">
                    @endif
                @else
                    <div style="font-family: 'DM Sans', sans-serif; font-size: 16px; font-weight: 700; color: var(--text-muted);">{{ $client->name }}</div>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <p style="text-align: center; color: var(--text-muted);">No client logos available yet.</p>
        @endif
    </div>
</section>

<!-- ===== NEWS ===== -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Latest Updates</div>
            <h2 class="section-title">News & Insights</h2>
            <p class="section-subtitle">Industry news, company updates, and sourcing insights.</p>
        </div>

        @php
            $posts = \App\Models\Post::where('status', 'published')->latest()->limit(3)->get();
            $posts = $posts->reject(function ($post) { return $post->isBanned(); });
        @endphp

        @if($posts->count())
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;">
            @foreach($posts as $post)
            <div class="catalog-category-card" style="text-align: left; padding: 0; overflow: hidden;">
                <div style="height: 200px; overflow: hidden;">
                    @if($post->image)
                        @if(Str::startsWith($post->image, 'http'))
                            <img src="{{ $post->image }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                    @else
                        <img src="https://images.unsplash.com/photo-1504711434969-e33886168d6c?q=80&w=600" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @endif
                </div>
                <div style="padding: 24px;">
                    <div style="font-size: 12px; color: var(--accent); font-weight: 600; margin-bottom: 8px;">{{ $post->created_at->format('M d, Y') }}</div>
                    <h3 style="font-family: 'DM Sans', sans-serif; font-size: 17px; font-weight: 700; margin-bottom: 8px;">{{ $post->title }}</h3>
                    <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6;">{{ Str::limit(strip_tags($post->content ?? ''), 100) }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p style="text-align: center; color: var(--text-muted);">No news articles available yet.</p>
        @endif
    </div>
</section>

<!-- ===== CTA ===== -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Source from Bangladesh?</h2>
        <p>Connect with verified manufacturers. Get quotes within 24 hours. Start your sourcing journey today.</p>
        <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; position: relative;">
            <a href="/supplier-directory" class="btn btn-primary btn-lg">Browse Suppliers</a>
            <a href="/contact" class="btn btn-outline-light btn-lg">Request Quote</a>
        </div>
    </div>
</section>

@endsection

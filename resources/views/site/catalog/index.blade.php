@extends('layouts/site')

@section('title', __t('catalog_page.title', 'Product Catalog') . ' - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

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
        text-align: center;
    }
    .page-hero-custom h1 { font-size: 44px; font-weight: 800; color: #fff; margin-bottom: 12px; }
    .page-hero-custom h1 .highlight { color: var(--accent); }
    .page-hero-custom p { font-size: 17px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto; line-height: 1.7; }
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
        <div class="breadcrumb"><a href="/">Home</a> <span>/</span> <span>Product Catalog</span></div>
        <h1>Product <span class="highlight">Catalog</span></h1>
        <p>Explore our complete range of garment categories and find the right products for your market.</p>
    </div>
</div>

<!-- Catalog Logo Banner -->
<section class="section" style="padding-bottom: 0;">
    <div class="container" style="text-align: center;">
        @if(!empty($siteBasic['logo']))
            <img src="{{ asset('storage/' . $siteBasic['logo']) }}" alt="{{ $siteBasic['website_name'] }} Logo" style="max-height: 70px; max-width: 220px; object-fit: contain; margin-bottom: 12px;">
        @endif
        <h2 style="font-family: 'Playfair Display', serif; font-size: 26px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 2px;">
            {{ $siteBasic['website_name'] ?: 'TEXEUROP' }}
        </h2>
        <div style="font-family: 'DM Sans', sans-serif; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 3px; margin-top: 4px;">
            {{ $siteBasic['website_tagline'] ?: 'Global Textile & Apparel' }}
        </div>
    </div>
</section>

<!-- Product Categories -->
<section class="section">
    <div class="container">
        @if($categories->isEmpty())
            <p style="text-align: center; color: var(--text-muted); font-size: 16px; padding: 40px 0;">No product categories available yet.</p>
        @else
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
                            <p class="catalog-category-desc">{{ Str::limit($category->description, 120) }}</p>
                        @endif
                        <a href="/catalog/{{ $category->slug }}" class="btn btn-dark catalog-btn" style="width: 100%;">View Collection</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Downloads -->
@if($documents->count())
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Downloads</div>
            <h2 class="section-title">Product Documents</h2>
            <p class="section-subtitle">Downloadable catalogs, specifications, and documentation.</p>
        </div>
        <div class="documents-grid">
            @foreach($documents as $doc)
                <div class="document-card">
                    @if($doc->cover_image)
                        <div class="document-card-cover">
                            @if(Str::startsWith($doc->cover_image, 'http'))
                                <img src="{{ $doc->cover_image }}" alt="{{ $doc->title }}">
                            @else
                                <img src="{{ asset('storage/' . $doc->cover_image) }}" alt="{{ $doc->title }}">
                            @endif
                        </div>
                    @else
                        <div class="document-card-icon">
                            <i class="fa-solid {{ $doc->icon ?: 'fa-file-pdf' }}"></i>
                        </div>
                    @endif
                    <h3>{{ $doc->title }}</h3>
                    @if($doc->description)
                        <p>{{ Str::limit($doc->description, 100) }}</p>
                    @endif
                    <a href="{{ asset('storage/' . $doc->file_path) }}" class="btn btn-primary btn-sm document-download-btn" download style="width: 100%;">
                        <i class="fa-solid fa-download"></i> Download {{ strtoupper($doc->file_type) }}
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="cta-section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); text-align: center; padding: 80px 0;">
    <div class="container">
        <h2 style="font-size: 36px; color: #fff; margin-bottom: 14px;">Need Custom Products?</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.65); max-width: 560px; margin: 0 auto 32px; line-height: 1.7; position: relative;">We manufacture to your exact specifications. Get in touch for a custom quote.</p>
        <a href="/contact" class="btn btn-primary btn-lg" style="position: relative;">Request Quote</a>
    </div>
</section>
@endsection

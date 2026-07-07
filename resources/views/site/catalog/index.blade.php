@extends('layouts/site')

@section('title', __('catalog_page.title'))

@section('content')
<!-- Page Hero -->
<div class="page-hero" style="background-image: url('https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=1600');">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <h1>{{ __('catalog_page.title') }}</h1>
        <p>{{ __('catalog_page.subtitle') }}</p>
        <div class="breadcrumb">
            <a href="/">{{ __('breadcrumb.home') }}</a> <span>/</span> <span>{{ __('catalog_page.title') }}</span>
        </div>
    </div>
</div>

<!-- Catalog Logo Banner -->
<section class="section" style="padding-bottom: 0;">
    <div class="container" style="text-align: center;">
        @if(!empty($siteBasic['logo']))
            <img src="{{ asset('storage/' . $siteBasic['logo']) }}" alt="{{ $siteBasic['website_name'] }} Logo" style="max-height: 80px; max-width: 250px; object-fit: contain; margin-bottom: 15px;">
        @endif
        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 28px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 2px;">
            {{ $siteBasic['website_name'] ?: 'TEXEUROP' }}
        </h2>
        <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 3px; margin-top: 5px;">
            {{ $siteBasic['website_tagline'] ?: 'Global Textile & Apparel' }}
        </div>
    </div>
</section>

<!-- Product Categories Grid (Urmi Catalog Style) -->
<section class="section">
    <div class="container">
        @if($categories->isEmpty())
            <p style="text-align: center; color: var(--text-muted); font-size: 16px; padding: 40px 0;">{{ __('catalog_page.no_categories') }}</p>
        @else
            <div class="catalog-grid">
                @foreach($categories as $category)
                    <div class="catalog-category-card">
                        <h2 class="catalog-category-title">{{ $category->name }}</h2>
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
                        <a href="/catalog/{{ $category->slug }}" class="btn btn-dark catalog-btn">{{ __('catalog_page.see_collection') }}</a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Downloadable Documents Section -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __('catalog_page.downloads_label') }}</div>
            <h2 class="section-title">{{ __('catalog_page.downloads_heading') }}</h2>
            <p class="section-subtitle">{{ __('catalog_page.downloads_subtitle') }}</p>
        </div>

        @if($documents->isEmpty())
            <p style="text-align: center; color: var(--text-muted); font-size: 16px;">{{ __('catalog_page.no_documents') }}</p>
        @else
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
                        <a href="{{ asset('storage/' . $doc->file_path) }}" class="btn btn-primary document-download-btn" download>
                            <i class="fa-solid fa-download"></i> {{ __('catalog_page.download') }} {{ strtoupper($doc->file_type) }}
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- CTA -->
<section class="section-dark section" style="text-align: center;">
    <div class="container">
        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 800; color: #fff; margin-bottom: 20px;">{{ __('catalog_page.cta_heading') }}</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto 35px; line-height: 1.8;">{{ __('catalog_page.cta_text') }}</p>
        <a href="/contact" class="btn btn-primary">{{ __('cta.get_in_touch') }}</a>
    </div>
</section>
@endsection

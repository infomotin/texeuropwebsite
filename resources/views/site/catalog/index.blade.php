@extends('layouts/site')

@section('title', 'Product Catalog')

@section('content')
<!-- Page Hero -->
<div class="page-hero" style="background-image: url('https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=1600');">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <h1>Product Catalog</h1>
        <p>Explore our complete range of textile and apparel products, from formal wear to activewear and everything in between.</p>
        <div class="breadcrumb">
            <a href="/">Home</a> <span>/</span> <span>Product Catalog</span>
        </div>
    </div>
</div>

<!-- Catalog Logo Banner -->
<section class="section" style="padding-bottom: 0;">
    <div class="container" style="text-align: center;">
        <img src="https://urmigroup.com/wp-content/uploads/2019/12/URMI-CATATLOG-e1577788491959.jpg" alt="TexEurop Catalog" style="max-width: 500px; width: 100%; height: auto;">
    </div>
</section>

<!-- Product Categories Grid (Urmi Catalog Style) -->
<section class="section">
    <div class="container">
        @if($categories->isEmpty())
            <p style="text-align: center; color: var(--text-muted); font-size: 16px; padding: 40px 0;">No product categories available yet. Please check back later.</p>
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
                        <a href="/catalog/{{ $category->slug }}" class="btn btn-dark catalog-btn">SEE COLLECTION</a>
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
            <div class="section-label">Downloads</div>
            <h2 class="section-title">Company Profile & Reports</h2>
            <p class="section-subtitle">Download our company profile, sustainability report, and environmental policy documents.</p>
        </div>

        @if($documents->isEmpty())
            <p style="text-align: center; color: var(--text-muted); font-size: 16px;">No documents available for download yet.</p>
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
                            <i class="fa-solid fa-download"></i> Download {{ strtoupper($doc->file_type) }}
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
        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 800; color: #fff; margin-bottom: 20px;">Need Custom Manufacturing?</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto 35px; line-height: 1.8;">Contact our merchandising team to discuss your custom garment requirements, fabric specifications, and production timelines.</p>
        <a href="/contact" class="btn btn-primary">Get In Touch</a>
    </div>
</section>
@endsection

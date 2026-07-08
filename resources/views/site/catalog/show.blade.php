@extends('layouts/site')

@section('title', $category->name . ' - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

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

    @media (max-width: 768px) {
        .page-hero-custom h1 { font-size: 30px; }
    }
</style>
@endsection

@section('content')
<div class="page-hero-custom" style="background-image: url('{{ $category->image ? (Str::startsWith($category->image, 'http') ? $category->image : asset('storage/' . $category->image)) : 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1600' }}'); background-size: cover; background-position: center;">
    <div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(12,35,64,0.9) 0%, rgba(27,107,109,0.8) 100%);"></div>
    <div class="hero-inner">
        <div class="breadcrumb"><a href="/">Home</a> <span>/</span> <a href="/catalog">Catalog</a> <span>/</span> <span>{{ $category->name }}</span></div>
        <h1>{{ $category->name }}</h1>
        @if($category->description)
            <p>{{ $category->description }}</p>
        @endif
    </div>
</div>

<section class="section">
    <div class="container">
        @if($products->isEmpty())
            <p style="text-align: center; color: var(--text-muted); font-size: 16px; padding: 40px 0;">No products in this category yet.</p>
        @else
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        <div class="product-card-image">
                            @if($product->image)
                                @if(Str::startsWith($product->image, 'http'))
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}">
                                @else
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @endif
                            @else
                                <img src="https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=400" alt="{{ $product->name }}">
                            @endif
                        </div>
                        <div class="product-card-body">
                            <h3>{{ $product->name }}</h3>
                            @if($product->fabric_type)
                                <span class="product-tag">{{ $product->fabric_type }}</span>
                            @endif
                            @if($product->description)
                                <p>{{ Str::limit($product->description, 120) }}</p>
                            @endif
                            <div class="product-meta">
                                @if($product->moq)
                                    <span><i class="fa-solid fa-box"></i> MOQ: {{ $product->moq }}</span>
                                @endif
                                @if($product->lead_time)
                                    <span><i class="fa-solid fa-clock"></i> {{ $product->lead_time }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div style="text-align: center; margin-top: 40px;">
            <a href="/catalog" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Back to Categories</a>
        </div>
    </div>
</section>
@endsection

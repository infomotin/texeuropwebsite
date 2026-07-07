@extends('layouts/site')

@section('title', $category->name . ' - ' . __('catalog_page.title'))

@section('content')
<!-- Page Hero -->
<div class="page-hero" style="background-image: url('{{ $category->image ? (Str::startsWith($category->image, 'http') ? $category->image : asset('storage/' . $category->image)) : 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1600' }}');">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <h1>{{ $category->name }}</h1>
        @if($category->description)
            <p>{{ $category->description }}</p>
        @endif
        <div class="breadcrumb">
            <a href="/">{{ __('breadcrumb.home') }}</a> <span>/</span> <a href="/catalog">{{ __('catalog_page.title') }}</a> <span>/</span> <span>{{ $category->name }}</span>
        </div>
    </div>
</div>

<!-- Products Grid -->
<section class="section">
    <div class="container">
        @if($products->isEmpty())
            <p style="text-align: center; color: var(--text-muted); font-size: 16px; padding: 40px 0;">{{ __('catalog_page.no_products') }}</p>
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
                                    <span><i class="fa-solid fa-box"></i> {{ __('catalog_page.moq') }}: {{ $product->moq }}</span>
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
            <a href="/catalog" class="btn btn-outline-primary"><i class="fa-solid fa-arrow-left"></i> {{ __('catalog_page.back_to_categories') }}</a>
        </div>
    </div>
</section>
@endsection

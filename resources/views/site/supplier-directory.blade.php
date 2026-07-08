@extends('layouts/site')

@section('title', 'Supplier Directory - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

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

    .filter-bar {
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); padding: 24px;
        margin-bottom: 40px; display: flex; gap: 16px;
        flex-wrap: wrap; align-items: flex-end;
    }
    .filter-group { flex: 1; min-width: 180px; }
    .filter-group label {
        display: block; font-size: 12px; font-weight: 600; color: var(--text-muted);
        text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;
    }
    .filter-group select, .filter-group input {
        width: 100%; padding: 10px 14px; border: 1px solid var(--border);
        border-radius: var(--radius); font-size: 14px; font-family: 'DM Sans', sans-serif;
        background: var(--white); color: var(--text-main); transition: var(--transition-fast);
    }
    .filter-group select:focus, .filter-group input:focus {
        outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(200,151,62,0.12);
    }
    .filter-actions { display: flex; gap: 8px; }

    .product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .product-card {
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); overflow: hidden; transition: var(--transition);
    }
    .product-card:hover { border-color: var(--accent); box-shadow: var(--shadow-md); transform: translateY(-4px); }
    .product-card-img { height: 220px; overflow: hidden; background: var(--section-alt); position: relative; }
    .product-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
    .product-card:hover .product-card-img img { transform: scale(1.05); }
    .product-card-badge {
        position: absolute; top: 12px; left: 12px; padding: 4px 12px;
        border-radius: 50px; font-size: 11px; font-weight: 600;
        background: var(--accent); color: #fff;
    }
    .product-card-body { padding: 20px; }
    .product-card-body h3 { font-family: 'DM Sans', sans-serif; font-size: 17px; margin-bottom: 6px; }
    .product-card-body .product-category {
        font-size: 12px; color: var(--accent); font-weight: 600;
        text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;
    }
    .product-card-body p { font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 12px; }
    .product-meta-row { display: flex; gap: 16px; flex-wrap: wrap; }
    .product-meta-item { display: flex; align-items: center; gap: 6px; font-size: 12px; color: var(--text-muted); }
    .product-meta-item i { color: var(--accent); font-size: 13px; }

    .empty-state { text-align: center; padding: 80px 20px; background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-lg); }
    .empty-state i { font-size: 48px; color: var(--text-light); margin-bottom: 16px; }
    .empty-state h3 { font-family: 'DM Sans', sans-serif; font-size: 20px; margin-bottom: 8px; }
    .empty-state p { font-size: 14px; color: var(--text-muted); }

    .pagination-links { display: flex; justify-content: center; gap: 8px; margin-top: 40px; }
    .pagination-links a, .pagination-links span {
        display: inline-flex; align-items: center; justify-content: center;
        width: 40px; height: 40px; border-radius: var(--radius); font-size: 14px; font-weight: 600;
        border: 1px solid var(--border); transition: var(--transition);
    }
    .pagination-links a:hover { background: var(--accent); color: #fff; border-color: var(--accent); }
    .pagination-links .active { background: var(--accent); color: #fff; border-color: var(--accent); }
    .pagination-links .disabled { opacity: 0.4; pointer-events: none; }

    @media (max-width: 1024px) { .product-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 768px) {
        .page-hero-custom h1 { font-size: 30px; }
        .filter-bar { flex-direction: column; }
        .filter-group { min-width: 100%; }
        .product-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="page-hero-custom">
    <div class="hero-inner">
        <div class="breadcrumb"><a href="/">Home</a> <span>/</span> <span>Supplier Directory</span></div>
        <h1>Supplier <span class="highlight">Directory</span></h1>
        <p>Browse our complete product range and find the right manufacturers for your sourcing needs.</p>
    </div>
</div>

<section class="section" style="padding-bottom: 0;">
    <div class="container">
        <form method="GET" action="{{ route('site.supplier-directory') }}" class="filter-bar">
            <div class="filter-group">
                <label for="search">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Product name, SKU...">
            </div>
            <div class="filter-group">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ $cat->products_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label for="fabric">Fabric Type</label>
                <select id="fabric" name="fabric">
                    <option value="">All Fabrics</option>
                    @foreach($fabricTypes as $fabric)
                        <option value="{{ $fabric }}" {{ request('fabric') == $fabric ? 'selected' : '' }}>
                            {{ $fabric }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-search"></i> Filter</button>
                <a href="{{ route('site.supplier-directory') }}" class="btn btn-outline btn-sm">Clear</a>
            </div>
        </form>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <p style="font-size: 14px; color: var(--text-muted);">
                Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
            </p>
        </div>

        @if($products->count())
            <div class="product-grid">
                @foreach($products as $product)
                <div class="product-card">
                    <div class="product-card-img">
                        @if($product->image)
                            @if(Str::startsWith($product->image, 'http'))
                                <img src="{{ $product->image }}" alt="{{ $product->name }}">
                            @else
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @endif
                        @else
                            <img src="https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=600" alt="{{ $product->name }}">
                        @endif
                        @if($product->sku)
                            <span class="product-card-badge">{{ $product->sku }}</span>
                        @endif
                    </div>
                    <div class="product-card-body">
                        <div class="product-category">{{ $product->productCategory->name ?? 'General' }}</div>
                        <h3>{{ $product->name }}</h3>
                        @if($product->description)
                            <p>{{ Str::limit($product->description, 100) }}</p>
                        @endif
                        <div class="product-meta-row">
                            @if($product->fabric_type)
                                <span class="product-meta-item"><i class="fa-solid fa-tag"></i> {{ $product->fabric_type }}</span>
                            @endif
                            @if($product->moq)
                                <span class="product-meta-item"><i class="fa-solid fa-box"></i> MOQ: {{ $product->moq }}</span>
                            @endif
                            @if($product->lead_time)
                                <span class="product-meta-item"><i class="fa-solid fa-clock"></i> {{ $product->lead_time }}</span>
                            @endif
                        </div>
                        <a href="/catalog/{{ $product->productCategory->slug ?? '#' }}" class="btn btn-outline btn-sm" style="margin-top: 16px; width: 100%;">View Category</a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="pagination-links">
                @if($products->onFirstPage())
                    <span class="disabled"><i class="fa-solid fa-chevron-left"></i></span>
                @else
                    <a href="{{ $products->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i></a>
                @endif
                @foreach($products->getUrlRange(max(1, $products->currentPage() - 2), min($products->lastPage(), $products->currentPage() + 2)) as $page => $url)
                    <a href="{{ $url }}" class="{{ $page == $products->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                @endforeach
                @if($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}"><i class="fa-solid fa-chevron-right"></i></a>
                @else
                    <span class="disabled"><i class="fa-solid fa-chevron-right"></i></span>
                @endif
            </div>
        @else
            <div class="empty-state">
                <i class="fa-solid fa-box-open"></i>
                <h3>No products found</h3>
                <p>Try adjusting your filters or search terms.</p>
                <a href="{{ route('site.supplier-directory') }}" class="btn btn-primary btn-sm" style="margin-top: 16px;">Clear Filters</a>
            </div>
        @endif
    </div>
</section>

<section class="cta-section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); text-align: center; padding: 80px 0;">
    <div class="container">
        <h2 style="font-size: 36px; color: #fff; margin-bottom: 14px;">Can't Find What You Need?</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.65); max-width: 560px; margin: 0 auto 32px; line-height: 1.7; position: relative;">We manufacture custom garments to your exact specifications. Send us your requirements.</p>
        <a href="/contact" class="btn btn-primary btn-lg" style="position: relative;">Request Custom Quote</a>
    </div>
</section>
@endsection

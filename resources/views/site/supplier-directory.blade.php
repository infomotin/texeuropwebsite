@extends('layouts/site')

@section('title', __t('content.content_block.136.title', 'RMG Supplier Directory') . ' - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

@section('styles')
<style>
    /* ===== PREMIUM B2B DIRECTORY DESIGN ===== */
    .directory-hero {
        background: linear-gradient(135deg, #053321 0%, #006A4E 60%, #1e293b 100%);
        padding: 90px 0;
        text-align: center;
        color: #fff;
        position: relative;
    }
    .directory-hero h1 {
        font-family: 'Montserrat', sans-serif;
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 12px;
        letter-spacing: -0.5px;
        color: #fff;
    }
    .directory-hero p {
        font-size: 16px;
        color: rgba(255,255,255,0.85);
        max-width: 650px;
        margin: 0 auto;
        line-height: 1.6;
    }
    .directory-layout {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 30px;
        margin-top: 40px;
    }
    
    /* Filters Sidebar */
    .filter-sidebar {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 24px;
        height: fit-content;
        position: sticky;
        top: 100px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }
    .filter-section {
        margin-bottom: 24px;
        padding-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
    }
    .filter-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .filter-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .filter-select, .filter-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        font-size: 13.5px;
        background: #fff;
        color: var(--text-main);
        transition: border-color 0.2s;
    }
    .filter-select:focus, .filter-input:focus {
        outline: none;
        border-color: #006A4E;
    }
    .btn-apply {
        width: 100%;
        background: #006A4E;
        color: #fff;
        border: 1px solid #006A4E;
        padding: 11px;
        border-radius: var(--radius);
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }
    .btn-apply:hover {
        background: #053321;
        border-color: #053321;
    }
    .btn-clear {
        display: block;
        text-align: center;
        font-size: 12.5px;
        color: var(--text-muted);
        text-decoration: none;
        margin-top: 12px;
        font-weight: 600;
    }
    .btn-clear:hover {
        color: #006A4E;
    }

    /* Supplier Grid & Cards */
    .supplier-cards-container {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }
    .supplier-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 30px;
        display: grid;
        grid-template-columns: 100px 1fr 200px;
        gap: 24px;
        align-items: start;
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.01);
    }
    .supplier-card:hover {
        border-color: #006A4E;
        box-shadow: 0 10px 20px rgba(0,106,78,0.04);
        transform: translateY(-2px);
    }
    .supplier-logo-box {
        width: 100px;
        height: 100px;
        border-radius: var(--radius);
        background: #f8fafc;
        border: 1px dashed var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        color: #006A4E;
    }
    .supplier-info h2 {
        font-family: 'Montserrat', sans-serif;
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 6px;
    }
    .supplier-location {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .supplier-location i {
        color: #006A4E;
    }
    .supplier-desc {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 16px;
    }
    .tag-group {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 8px;
    }
    .category-tag {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: rgba(0,106,78,0.06);
        color: #006A4E;
        padding: 4px 10px;
        border-radius: 50px;
    }
    .cert-tag {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fef3c7;
        padding: 3px 9px;
        border-radius: 50px;
    }
    .cert-tag.leed {
        background: #ecfdf5;
        color: #059669;
        border-color: #d1fae5;
    }
    .supplier-metrics {
        background: #f8fafc;
        border-left: 3px solid #006A4E;
        padding: 16px;
        border-radius: 0 var(--radius) var(--radius) 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .metric-item {
        margin-bottom: 12px;
    }
    .metric-item:last-child {
        margin-bottom: 0;
    }
    .metric-label {
        font-size: 11px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
    }
    .metric-value {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
    }
    .btn-inquire {
        width: 100%;
        background: #006A4E;
        color: #fff;
        border: 1px solid #006A4E;
        padding: 10px;
        border-radius: var(--radius);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-decoration: none;
        display: block;
        text-align: center;
        transition: all 0.2s;
        margin-top: 12px;
    }
    .btn-inquire:hover {
        background: #053321;
        border-color: #053321;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
    }
    .empty-state i {
        font-size: 48px;
        color: var(--text-light);
        margin-bottom: 16px;
    }
    .empty-state h3 {
        font-size: 20px;
        margin-bottom: 8px;
    }

    .pagination-links {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 40px;
    }
    .pagination-links a, .pagination-links span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: var(--radius);
        font-size: 14px;
        font-weight: 600;
        border: 1px solid var(--border);
        text-decoration: none;
        color: var(--text-main);
        transition: all 0.2s;
    }
    .pagination-links a:hover {
        background: #006A4E;
        color: #fff;
        border-color: #006A4E;
    }
    .pagination-links .active {
        background: #006A4E;
        color: #fff;
        border-color: #006A4E;
    }
    .pagination-links .disabled {
        opacity: 0.4;
        pointer-events: none;
    }

    @media (max-width: 1024px) {
        .supplier-card {
            grid-template-columns: 80px 1fr;
        }
        .supplier-metrics {
            grid-column: span 2;
            flex-direction: row;
            justify-content: space-around;
            padding: 12px;
            border-left: none;
            border-top: 3px solid #006A4E;
            border-radius: 0 0 var(--radius) var(--radius);
        }
        .btn-inquire {
            margin-top: 0;
            width: auto;
            align-self: center;
        }
    }
    @media (max-width: 768px) {
        .directory-layout {
            grid-template-columns: 1fr;
        }
        .filter-sidebar {
            position: relative;
            top: 0;
            margin-bottom: 20px;
        }
    }
</style>
@endsection

@section('content')
<!-- Hero -->
<div class="directory-hero">
    <div class="container">
        <h1>{{ __t('supplier_page.title', 'RMG Supplier Directory') }}</h1>
        <p>{{ __t('supplier_page.subtitle', 'Direct access to verified garment manufacturers and vertical factories in Bangladesh. Match your production scope, volume, and certifications.') }}</p>
        <div class="breadcrumb" style="justify-content: center; margin-top: 16px;">
            <a href="/" style="color: rgba(255,255,255,0.7); text-decoration: none;">{{ __t('breadcrumb.home', 'Home') }}</a> <span style="margin: 0 8px; color: rgba(255,255,255,0.4);">/</span> <span style="color: #fff;">Supplier Directory</span>
        </div>
    </div>
</div>

<!-- Main Directory -->
<section class="section" style="background: #f8fafc; padding: 60px 0;">
    <div class="container">
        <div class="directory-layout">
            
            <!-- Filters Sidebar -->
            <aside class="filter-sidebar">
                <form method="GET" action="{{ route('site.supplier-directory') }}">
                    
                    <div class="filter-section">
                        <h4 class="filter-title">{{ __t('supplier_page.search_label', 'Search Directory') }}</h4>
                        <input type="text" name="search" class="filter-input" value="{{ request('search') }}" placeholder="{{ __t('supplier_page.search_placeholder', 'Factory name, keyword...') }}">
                    </div>
                    
                    <div class="filter-section">
                        <h4 class="filter-title">{{ __t('supplier_page.category_label', 'Product Category') }}</h4>
                        <select name="category" class="filter-select">
                            <option value="">{{ __t('supplier_page.all_categories', 'All Categories') }}</option>
                            @foreach($distinctCategories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-section">
                        <h4 class="filter-title">{{ __t('supplier_page.certification_label', 'Certification') }}</h4>
                        <select name="certification" class="filter-select">
                            <option value="">{{ __t('supplier_page.all_certifications', 'All Certifications') }}</option>
                            @foreach($distinctCertifications as $cert)
                                <option value="{{ $cert }}" {{ request('certification') == $cert ? 'selected' : '' }}>{{ $cert }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-section">
                        <h4 class="filter-title">{{ __t('supplier_page.location_label', 'Location Region') }}</h4>
                        <select name="location" class="filter-select">
                            <option value="">{{ __t('supplier_page.all_regions', 'All Regions') }}</option>
                            @foreach($distinctLocations as $loc)
                                <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn-apply"><i class="fa-solid fa-filter"></i> {{ __t('supplier_page.apply_filters', 'Apply Filters') }}</button>
                    <a href="{{ route('site.supplier-directory') }}" class="btn-clear">{{ __t('supplier_page.clear_all', 'Clear All') }}</a>
                </form>
            </aside>

            <!-- Results List -->
            <main>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <p style="font-size: 14px; color: var(--text-muted); font-weight: 500;">
                        Showing {{ $suppliers->firstItem() ?? 0 }}-{{ $suppliers->lastItem() ?? 0 }} {{ __t('supplier_page.of', 'of') }} {{ $suppliers->total() }} {{ __t('supplier_page.partners', 'Sourcing Partners') }}
                    </p>
                </div>

                @if($suppliers->count())
                    <div class="supplier-cards-container">
                        @foreach($suppliers as $supplier)
                            <div class="supplier-card">
                                <div class="supplier-logo-box">
                                    <i class="fa-solid fa-industry"></i>
                                </div>
                                <div class="supplier-info">
                                    <h2>{{ $supplier->name }}</h2>
                                    <div class="supplier-location">
                                        <i class="fa-solid fa-location-dot"></i> {{ $supplier->location }}
                                    </div>
                                    <p class="supplier-desc">{{ $supplier->description }}</p>
                                    
                                    <div class="tag-group">
                                        @if($supplier->product_categories)
                                            @foreach($supplier->product_categories as $cat)
                                                <span class="category-tag">{{ $cat }}</span>
                                            @endforeach
                                        @endif
                                    </div>

                                    <div class="tag-group">
                                        @if($supplier->certifications)
                                            @foreach($supplier->certifications as $cert)
                                                <span class="cert-tag {{ Str::contains(Str::lower($cert), 'leed') ? 'leed' : '' }}">{{ $cert }}</span>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                                <div class="supplier-metrics">
                                    <div class="metric-item">
                                        <div class="metric-label">{{ __t('supplier_page.monthly_capacity', 'Monthly Capacity') }}</div>
                                        <div class="metric-value">{{ $supplier->capacity ?? 'N/A' }}</div>
                                    </div>
                                    <div class="metric-item">
                                        <div class="metric-label">{{ __t('supplier_page.trust_score', 'Trust Score') }}</div>
                                        <div class="metric-value" style="color: #006A4E;">{{ __t('supplier_page.verified', 'Verified') }}</div>
                                    </div>
                                    <a href="/contact?category={{ urlencode($supplier->product_categories[0] ?? '') }}&company={{ urlencode($supplier->name) }}" class="btn-inquire">{{ __t('supplier_page.send_rfq', 'Send B2B RFQ') }}</a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-links">
                        @if($suppliers->onFirstPage())
                            <span class="disabled"><i class="fa-solid fa-chevron-left"></i></span>
                        @else
                            <a href="{{ $suppliers->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i></a>
                        @endif

                        @foreach($suppliers->getUrlRange(max(1, $suppliers->currentPage() - 2), min($suppliers->lastPage(), $suppliers->currentPage() + 2)) as $page => $url)
                            <a href="{{ $url }}" class="{{ $page == $suppliers->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                        @endforeach

                        @if($suppliers->hasMorePages())
                            <a href="{{ $suppliers->nextPageUrl() }}"><i class="fa-solid fa-chevron-right"></i></a>
                        @else
                            <span class="disabled"><i class="fa-solid fa-chevron-right"></i></span>
                        @endif
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa-solid fa-industry" style="opacity: 0.3;"></i>
                        <h3>{{ __t('supplier_page.no_results', 'No factories match your filter') }}</h3>
                        <p>{{ __t('supplier_page.no_results_desc', 'Try clearing some options or entering a different search term.') }}</p>
                        <a href="{{ route('site.supplier-directory') }}" class="btn" style="background: #006A4E; color: #fff; margin-top: 16px; border-color: #006A4E;">{{ __t('supplier_page.reset_filters', 'Reset Sourcing Filters') }}</a>
                    </div>
                @endif
            </main>

        </div>
    </div>
</section>

<!-- Sustainability & Compliance CTA -->
<section class="section" style="background: #006A4E; color: #fff; text-align: center; padding: 75px 0;">
    <div class="container">
        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 32px; font-weight: 800; color: #fff; margin-bottom: 16px;">{{ __t('supplier_page.cta_heading', 'Leading Global Green Manufacturing') }}</h2>
        <p style="font-size: 15px; color: rgba(255,255,255,0.85); max-width: 600px; margin: 0 auto 35px; line-height: 1.8;">{{ __t('supplier_page.cta_subtitle', 'Our factories are checked regularly to maintain international safety, social audits, and carbon-neutral targets. Contact our head merchandising office directly for large-scale custom contracts.') }}</p>
        <a href="/contact" class="btn" style="background: #fff; color: #006A4E; border-color: #fff; font-weight: 700;">{{ __t('supplier_page.cta_btn', 'Initiate Global Sourcing RFQ') }}</a>
    </div>
</section>
@endsection

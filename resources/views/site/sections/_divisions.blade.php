<!-- Product Categories -->
<section class="section {{ ($section->bg_type ?? '') === 'alt' ? 'section-bg' : '' }}" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="fa-solid fa-layer-group"></i> {{ __t('catalog_page.label', 'What We Make') }}</div>
            <h2 class="section-title">{{ __t('catalog_page.title', 'Product Categories') }}</h2>
            <p class="section-subtitle">{{ __t('catalog_page.subtitle', 'Bangladesh specializes in a diverse range of garment categories for global markets.') }}</p>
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
                <a href="/catalog/{{ $category->slug }}" class="btn btn-outline btn-sm catalog-btn"><i class="fa-solid fa-arrow-right"></i> {{ __t('catalog_page.view_products', 'View Products') }}</a>
            </div>
            @endforeach
        </div>
        @else
        <p style="text-align: center; color: var(--text-muted);">{{ __t('catalog_page.no_categories', 'No product categories available yet.') }}</p>
        @endif
    </div>
</section>

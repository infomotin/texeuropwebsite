@php
    $breadcrumbTitle = $title ?? '';
    $breadcrumbSubtitle = $subtitle ?? null;
    $breadcrumbImage = $image ?? 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=1600&auto=format&fit=crop';
    $breadcrumbItems = $items ?? [];
@endphp

<!-- Base Page Hero & Breadcrumb -->
<div class="page-hero" style="background-image: url('{{ $breadcrumbImage }}');">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <h1>{{ $breadcrumbTitle }}</h1>
        @if (!empty($breadcrumbSubtitle))
            <p>{{ $breadcrumbSubtitle }}</p>
        @endif
        <div class="breadcrumb">
            <a href="{{ url('/') }}">{{ __t('breadcrumb.home', 'Home') }}</a>
            @foreach ($breadcrumbItems as $item)
                <span>/</span>
                @if (!empty($item['url']))
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                @else
                    <span>{{ $item['label'] }}</span>
                @endif
            @endforeach
            <span>/</span>
            <span>{{ $breadcrumbTitle }}</span>
        </div>
    </div>
</div>

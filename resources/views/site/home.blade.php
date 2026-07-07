@extends('layouts/site')

@section('title', __('hero.main_heading'))

@section('styles')
<style>
    .hero-slider { --hero-height: {{ $heroHeight ?? '600' }}px; }
    @foreach($sections as $sec)
    .section-{{ $sec->key }} { padding-top: {{ $sec->padding_top }}px; padding-bottom: {{ $sec->padding_bottom }}px; }
    @endforeach
</style>
@endsection

@section('content')
@php
    $activeSections = $sections->pluck('key')->toArray();
@endphp

@foreach($sections as $sec)
    @if($sec->key === 'hero_slider')
<!-- Hero Slider -->
<div class="hero-slider">
    @if($sliders->isEmpty())
        <div class="slide-item active" style="background-image: url('https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1600');">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <div class="slide-badge">{{ __('hero.welcome_badge') }}</div>
                <h2>{{ __('hero.main_heading') }}</h2>
                <p>{{ __('hero.main_text') }}</p>
                <div class="slide-btn-group">
                    <a href="/contact" class="btn btn-primary">{{ __('hero.partner_btn') }}</a>
                    <a href="/sustainability" class="btn btn-outline">{{ __('hero.sustainability_btn') }}</a>
                </div>
            </div>
        </div>
    @else
        @foreach($sliders as $index => $slide)
            <div class="slide-item {{ $index === 0 ? 'active' : '' }}" style="background-image: url('{{ Str::startsWith($slide->image, 'http') ? $slide->image : asset('storage/' . $slide->image) }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="slide-badge">{{ __('hero.group_badge') }}</div>
                    <h2>{{ $slide->title }}</h2>
                    <p>{{ __('hero.experience_text') }}</p>
                    <div class="slide-btn-group">
                        @if($slide->link)
                            <a href="{{ $slide->link }}" class="btn btn-primary">{{ __('hero.explore_btn') }}</a>
                        @else
                            <a href="/contact" class="btn btn-primary">{{ __('hero.partner_btn') }}</a>
                        @endif
                        <a href="/sustainability" class="btn btn-outline">{{ __('nav.sustainability') }}</a>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

    @elseif($sec->key === 'statistics')
<!-- Statistics Bar -->
<div class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">30+</div>
                <div class="stat-label">{{ __('stats.years') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">35M+</div>
                <div class="stat-label">{{ __('stats.pieces') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">2,500+</div>
                <div class="stat-label">{{ __('stats.professionals') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">{{ __('stats.etp') }}</div>
            </div>
        </div>
    </div>
</div>

    @elseif($sec->key === 'about')
<!-- About Corporate At A Glance -->
<section class="section section-{{ $sec->key }}">
    <div class="container">
        <div class="about-grid">
            <div class="about-content">
                <div class="section-label">{{ __('about.label') }}</div>
                <h2>{{ __('about.heading') }}</h2>
                <p>{{ __('about.text1') }}</p>
                <p>{{ __('about.text2') }}</p>

                <div class="about-features">
                    <div class="about-feature-item">
                        <i class="fa-solid fa-certificate"></i>
                        <span>{{ __('about.oekotex') }}</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-leaf"></i>
                        <span>{{ __('about.etp') }}</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-solar-panel"></i>
                        <span>{{ __('about.solar') }}</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-industry"></i>
                        <span>{{ __('about.leed') }}</span>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 10px; flex-wrap: wrap;">
                    <a href="/sustainability" class="btn btn-dark">{{ __('about.legacy_btn') }}</a>
                    <a href="/careers" class="btn btn-outline-primary">{{ __('about.join_btn') }}</a>
                </div>
            </div>

            <div class="about-video-wrapper">
                @php
                    $firstVid = \App\Models\VideoGallery::where('status', 'active')->first();
                    $youtubeId = '';
                    if ($firstVid && preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|win/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $firstVid->video_url, $match)) {
                        $youtubeId = $match[1];
                    }
                    $thumbUrl = $firstVid && $firstVid->thumbnail_path ? asset('storage/' . $firstVid->thumbnail_path) : ($youtubeId ? "https://img.youtube.com/vi/{$youtubeId}/maxresdefault.jpg" : 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=800');
                    $videoLink = $firstVid ? $firstVid->video_url : 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';
                @endphp
                <img src="{{ $thumbUrl }}" alt="{{ $siteBasic['website_name'] }} Factory Tour" style="width: 100%; display: block;">
                <a href="{{ $videoLink }}" target="_blank" class="video-play-btn">
                    <i class="fa-solid fa-play"></i>
                </a>
            </div>
        </div>
    </div>
</section>

    @elseif($sec->key === 'divisions')
<!-- Business Divisions -->
<section class="section section-bg section-{{ $sec->key }}">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __('divisions.label') }}</div>
            <h2 class="section-title">{{ __('divisions.heading') }}</h2>
            <p class="section-subtitle">{{ __('divisions.subtitle') }}</p>
        </div>

        <div class="divisions-grid">
            <div class="division-card">
                <div class="division-card-img" style="background-image: url('https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=600');"></div>
                <div class="division-card-body">
                    <div class="division-card-icon"><i class="fa-solid fa-shirt"></i></div>
                    <h3>{{ __('divisions.apparel') }}</h3>
                    <p>{{ __('divisions.apparel_desc') }}</p>
                    <span class="division-card-tag">{{ __('divisions.apparel_tag') }}</span>
                </div>
            </div>

            <div class="division-card">
                <div class="division-card-img" style="background-image: url('https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=600');"></div>
                <div class="division-card-body">
                    <div class="division-card-icon"><i class="fa-solid fa-scissors"></i></div>
                    <h3>{{ __('divisions.textiles') }}</h3>
                    <p>{{ __('divisions.textiles_desc') }}</p>
                    <span class="division-card-tag">{{ __('divisions.textiles_tag') }}</span>
                </div>
            </div>

            <div class="division-card">
                <div class="division-card-img" style="background-image: url('https://images.unsplash.com/photo-1473973916745-608385c77a39?q=80&w=600');"></div>
                <div class="division-card-body">
                    <div class="division-card-icon"><i class="fa-solid fa-seedling"></i></div>
                    <h3>{{ __('divisions.sustainability') }}</h3>
                    <p>{{ __('divisions.sustainability_desc') }}</p>
                    <span class="division-card-tag">{{ __('divisions.sustainability_tag') }}</span>
                </div>
            </div>

            <div class="division-card">
                <div class="division-card-img" style="background-image: url('https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?q=80&w=600');"></div>
                <div class="division-card-body">
                    <div class="division-card-icon"><i class="fa-solid fa-flask-vial"></i></div>
                    <h3>{{ __('divisions.rnd') }}</h3>
                    <p>{{ __('divisions.rnd_desc') }}</p>
                    <span class="division-card-tag">{{ __('divisions.rnd_tag') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>

    @elseif($sec->key === 'why_choose_us')
<!-- Why Choose Us -->
<section class="section section-{{ $sec->key }}">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __('why.label') }}</div>
            <h2 class="section-title">{{ __('why.heading') }}</h2>
            <p class="section-subtitle">{{ __('why.subtitle') }}</p>
        </div>

        <div class="why-grid">
            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-building"></i></div>
                <h3>{{ __('why.integration') }}</h3>
                <p>{{ __('why.integration_desc') }}</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-award"></i></div>
                <h3>{{ __('why.certifications') }}</h3>
                <p>{{ __('why.certifications_desc') }}</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-leaf"></i></div>
                <h3>{{ __('why.eco') }}</h3>
                <p>{{ __('why.eco_desc') }}</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-users"></i></div>
                <h3>{{ __('why.workforce') }}</h3>
                <p>{{ __('why.workforce_desc') }}</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-truck-fast"></i></div>
                <h3>{{ __('why.supply_chain') }}</h3>
                <p>{{ __('why.supply_chain_desc') }}</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-lightbulb"></i></div>
                <h3>{{ __('why.innovation') }}</h3>
                <p>{{ __('why.innovation_desc') }}</p>
            </div>
        </div>
    </div>
</section>

    @elseif($sec->key === 'sustainability')
<!-- Sustainability Preview -->
<section class="section-dark section section-{{ $sec->key }}">
    <div class="container">
        <div class="section-header">
            <div class="section-label" style="color: var(--accent);">{{ __('sustainability.label') }}</div>
            <h2 class="section-title" style="color: #fff;">{{ __('sustainability.heading') }}</h2>
            <p class="section-subtitle" style="color: rgba(255,255,255,0.7);">{{ __('sustainability.subtitle') }}</p>
        </div>

        <div class="sustainability-grid">
            <div class="sustainability-card">
                <div class="sustainability-card-bg" style="background-image: url('https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800');"></div>
                <div class="sustainability-card-overlay">
                    <div class="sustainability-card-icon"><i class="fa-solid fa-solar-panel"></i></div>
                    <h3>{{ __('sustainability.solar') }}</h3>
                    <p>{{ __('sustainability.solar_desc') }}</p>
                    <a href="/sustainability" class="sustainability-card-btn">{{ __('sustainability.learn_more') }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="sustainability-card">
                <div class="sustainability-card-bg" style="background-image: url('https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=800');"></div>
                <div class="sustainability-card-overlay">
                    <div class="sustainability-card-icon"><i class="fa-solid fa-droplet"></i></div>
                    <h3>{{ __('sustainability.water') }}</h3>
                    <p>{{ __('sustainability.water_desc') }}</p>
                    <a href="/sustainability" class="sustainability-card-btn">{{ __('sustainability.learn_more') }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="sustainability-card">
                <div class="sustainability-card-bg" style="background-image: url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800');"></div>
                <div class="sustainability-card-overlay">
                    <div class="sustainability-card-icon"><i class="fa-solid fa-tree"></i></div>
                    <h3>{{ __('sustainability.carbon') }}</h3>
                    <p>{{ __('sustainability.carbon_desc') }}</p>
                    <a href="/sustainability" class="sustainability-card-btn">{{ __('sustainability.learn_more') }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 50px;">
            <a href="/sustainability" class="btn btn-primary">{{ __('sustainability.view_reports') }}</a>
        </div>
    </div>
</section>

    @elseif($sec->key === 'news_notices')
<!-- News & Notices -->
<section class="section section-{{ $sec->key }}">
    <div class="container">
        <div class="split-grid">
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                    <i class="fa-regular fa-newspaper" style="color: var(--accent); font-size: 20px;"></i>
                    <h3 style="font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; color: var(--primary);">{{ __('news.corporate') }}</h3>
                </div>

                @if($posts->isEmpty())
                    <p style="color: var(--text-muted); font-size: 14px;">{{ __('news.no_news') }}</p>
                @else
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                        @foreach($posts as $post)
                            <div class="post-card">
                                <div class="post-img" style="background-image: url('{{ $post->image ? asset('storage/' . $post->image) : 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=600' }}');"></div>
                                <div class="post-body">
                                    <span class="post-meta">{{ $post->created_at->format('d M, Y') }}</span>
                                    <h3>{{ $post->title }}</h3>
                                    <p>{{ Str::limit(strip_tags($post->content), 100) }}</p>
                                    @php
                                        $readTime = $post->custom_fields['read_time'] ?? 3;
                                    @endphp
                                    <div style="margin-top: auto; display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--text-muted); border-top: 1px solid var(--border); padding-top: 15px;">
                                        <span><i class="fa-regular fa-clock"></i> {{ $readTime }} {{ __('news.min_read') }}</span>
                                        <a href="/blog/{{ $post->slug }}" style="color: var(--accent); font-weight: 700;">{{ __('news.read_more') }} <i class="fa-solid fa-angle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                    <i class="fa-solid fa-bullhorn" style="color: var(--accent); font-size: 20px;"></i>
                    <h3 style="font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; color: var(--primary);">{{ __('news.notice_board') }}</h3>
                </div>

                @if($notices->isEmpty())
                    <p style="color: var(--text-muted); font-size: 14px;">{{ __('news.no_notices') }}</p>
                @else
                    <div class="notice-list">
                        @foreach($notices as $notice)
                            <div class="notice-card">
                                <span class="notice-date">{{ $notice->created_at->format('M d, Y') }}</span>
                                <h4>{{ $notice->title }}</h4>
                                <p>{{ $notice->content }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

    @elseif($sec->key === 'clients')
<!-- Clients Section -->
<section class="section section-bg section-{{ $sec->key }}">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __('clients.label') }}</div>
            <h2 class="section-title">{{ __('clients.heading') }}</h2>
            <p class="section-subtitle">{{ __('clients.subtitle') }}</p>
        </div>
        @if(!$clients->isEmpty())
            <div class="clients-grid">
                @foreach($clients as $client)
                    <div class="client-logo-wrapper" data-description="{{ $client->description }}" data-url="{{ $client->url_link ?: $client->website_url ?: '/' }}">
                        <div class="client-logo" title="{{ $client->name }}">
                            @if($client->logo)
                                <img src="{{ $client->logo_url }}" alt="{{ $client->name }}">
                            @else
                                <span style="font-weight: 600; color: var(--text-muted); font-size: 14px;">{{ $client->name }}</span>
                            @endif
                        </div>
                        <div class="client-logo-desc">{{ $client->description ?: $client->name }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

    @elseif($sec->key === 'awards')
<!-- Awards & Certifications Section -->
<section class="section section-{{ $sec->key }}">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __('awards.label') }}</div>
            <h2 class="section-title">{{ __('awards.heading') }}</h2>
            <p class="section-subtitle">{{ __('awards.subtitle') }}</p>
        </div>
        @if(!$awards->isEmpty())
            <div class="awards-track-wrapper">
                <div class="awards-track" id="awardsTrack">
                    @foreach($awards as $award)
                        <div class="award-card" data-name="{{ $award->name }}" data-description="{{ $award->description }}" data-link="{{ $award->extranet_link ?: '/' }}">
                            <div class="award-logo">
                                @if($award->logo)
                                    <img src="{{ $award->logo_url }}" alt="{{ $award->name }}">
                                @else
                                    <i class="fa-solid fa-award" style="font-size: 36px; color: var(--accent);"></i>
                                @endif
                            </div>
                            <div class="award-name">{{ $award->name }}</div>
                        </div>
                    @endforeach
                    @foreach($awards as $award)
                        <div class="award-card" data-name="{{ $award->name }}" data-description="{{ $award->description }}" data-link="{{ $award->extranet_link ?: '/' }}">
                            <div class="award-logo">
                                @if($award->logo)
                                    <img src="{{ $award->logo_url }}" alt="{{ $award->name }}">
                                @else
                                    <i class="fa-solid fa-award" style="font-size: 36px; color: var(--accent);"></i>
                                @endif
                            </div>
                            <div class="award-name">{{ $award->name }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Award Popup Modal -->
<div class="award-popup-overlay" id="awardPopup">
    <div class="award-popup-content">
        <button class="award-popup-close" id="awardPopupClose">&times;</button>
        <div class="award-popup-logo" id="awardPopupLogo"></div>
        <h3 id="awardPopupName"></h3>
        <p id="awardPopupDesc"></p>
        <a id="awardPopupLink" href="" target="_blank" rel="noopener" class="btn btn-dark">
            <i class="fa-solid fa-external-link-alt"></i> {{ __('awards.visit') }}
        </a>
    </div>
</div>

    @elseif($sec->key === 'gallery')
<!-- Media Gallery -->
<section class="section section-{{ $sec->key }}">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __('gallery.label') }}</div>
            <h2 class="section-title">{{ __('gallery.heading') }}</h2>
            <p class="section-subtitle">{{ __('gallery.subtitle') }}</p>
        </div>

        @if(!$albums->isEmpty())
            <div class="gallery-filter-tabs" id="galleryTabs">
                <button class="gallery-tab active" data-filter="all">
                    <i class="fa-solid fa-border-all"></i> {{ __('gallery.all') }}
                </button>
                @foreach($albums as $album)
                    <button class="gallery-tab" data-filter="album-{{ $album->id }}">
                        {{ $album->title }}
                        <span class="tab-count">{{ $album->images->count() }}</span>
                    </button>
                @endforeach
            </div>

            <div class="gallery-zoom-grid" id="galleryGrid">
                @foreach($allImages as $image)
                    <div class="gallery-zoom-item" data-category="album-{{ $image->album_id }}" data-caption="{{ $image->title ?? $image->album->title }}">
                        <img src="{{ $image->url }}" alt="{{ $image->alt_text ?? 'Factory' }}" loading="lazy">
                        <div class="gallery-zoom-overlay">
                            <span class="gallery-zoom-cat">{{ $image->album->title }}</span>
                            <i class="fa-solid fa-expand"></i>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if(!$videos->isEmpty())
            <div style="margin-top: 50px;">
                <h3 style="font-family: 'Montserrat', sans-serif; font-size: 22px; font-weight: 700; color: var(--primary); margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-play" style="color: var(--accent);"></i> {{ __('gallery.video_showcase') }}
                </h3>
                <div class="gallery-grid">
                    @foreach($videos as $vid)
                        @php
                            $youtubeId = '';
                            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|win/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $vid->video_url, $match)) {
                                $youtubeId = $match[1];
                            }
                            $thumb = $vid->thumbnail_path ? asset('storage/' . $vid->thumbnail_path) : ($youtubeId ? "https://img.youtube.com/vi/{$youtubeId}/0.jpg" : 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=500');
                            $gifThumb = $youtubeId ? "https://img.youtube.com/vi/{$youtubeId}/mqdefault.jpg" : $thumb;
                        @endphp
                        <div class="gallery-item video-item"
                             data-video="{{ $youtubeId ? 'https://www.youtube.com/embed/' . $youtubeId . '?autoplay=1&rel=0' : $vid->video_url }}"
                             data-title="{{ $vid->title }}"
                             style="cursor: pointer;">
                            <div class="gallery-image" style="background-image: url('{{ $gifThumb }}');"></div>
                            <div class="video-play-btn"><i class="fa-solid fa-play"></i></div>
                            <div class="gallery-caption">
                                <span>{{ $vid->category ?: __('gallery.corporate') }}</span>
                                <h4>{{ $vid->title }}</h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Video Lightbox Modal -->
<div class="video-lightbox" id="videoLightbox">
    <div class="video-lightbox-backdrop" id="videoBackdrop"></div>
    <div class="video-lightbox-content">
        <button class="video-lightbox-close" id="videoClose">&times;</button>
        <div class="video-lightbox-title" id="videoTitle"></div>
        <div class="video-lightbox-player">
            <iframe id="videoFrame" src="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
        </div>
    </div>
</div>

    @elseif($sec->key === 'cta')
<!-- CTA Section -->
<section class="section-dark section section-{{ $sec->key }}" style="text-align: center;">
    <div class="container">
        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 38px; font-weight: 800; color: #fff; margin-bottom: 20px;">{{ __('cta.heading') }}</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto 35px; line-height: 1.8;">{{ __('cta.text') }}</p>
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="/contact" class="btn btn-primary">{{ __('cta.get_in_touch') }}</a>
            <a href="/careers" class="btn btn-outline">{{ __('cta.view_positions') }}</a>
        </div>
    </div>
</section>

    @endif
@endforeach
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hero slider auto-rotation
        const slides = document.querySelectorAll('.slide-item');
        if (slides.length > 1) {
            let activeIndex = 0;
            setInterval(function() {
                slides[activeIndex].classList.remove('active');
                activeIndex = (activeIndex + 1) % slides.length;
                slides[activeIndex].classList.add('active');
            }, 5000);
        }

        // Awards popup
        const awardCards = document.querySelectorAll('.award-card');
        const popup = document.getElementById('awardPopup');
        const popupClose = document.getElementById('awardPopupClose');
        const popupLogo = document.getElementById('awardPopupLogo');
        const popupName = document.getElementById('awardPopupName');
        const popupDesc = document.getElementById('awardPopupDesc');
        const popupLink = document.getElementById('awardPopupLink');

        if (popup) {
            awardCards.forEach(function(card) {
                card.addEventListener('click', function(e) {
                    var name = card.getAttribute('data-name');
                    var description = card.getAttribute('data-description');
                    var link = card.getAttribute('data-link');
                    var logoImg = card.querySelector('.award-logo img');

                    popupName.textContent = name;
                    popupDesc.textContent = description;

                    if (logoImg) {
                        popupLogo.innerHTML = '<img src="' + logoImg.src + '" alt="' + name + '">';
                    } else {
                        popupLogo.innerHTML = '<i class="fa-solid fa-award" style="font-size: 48px; color: var(--accent);"></i>';
                    }

                    popupLink.href = link;
                    if (link === '/') {
                        popupLink.innerHTML = '<i class="fa-solid fa-house"></i> {{ __('awards.homepage') }}';
                    } else {
                        popupLink.innerHTML = '<i class="fa-solid fa-external-link-alt"></i> {{ __('awards.visit') }}';
                    }

                    popup.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            });

            popupClose.addEventListener('click', function() {
                popup.classList.remove('active');
                document.body.style.overflow = '';
            });

            popup.addEventListener('click', function(e) {
                if (e.target === popup) {
                    popup.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && popup.classList.contains('active')) {
                    popup.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        }

        // Clients: clicking opens external link
        document.querySelectorAll('.client-logo-wrapper').forEach(function(wrapper) {
            wrapper.addEventListener('click', function() {
                var url = wrapper.getAttribute('data-url');
                if (url) {
                    window.open(url, '_blank');
                }
            });
        });
    });
</script>
@endsection

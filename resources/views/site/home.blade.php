@extends('layouts/site')

@section('title', 'Global Textile & Apparel Manufacturer')

@section('content')
<!-- Hero Slider -->
<div class="hero-slider">
    @if($sliders->isEmpty())
        <div class="slide-item active" style="background-image: url('https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1600');">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <div class="slide-badge">Welcome to TexEurop</div>
                <h2>Bangladesh's Premier Textile & Apparel Manufacturer</h2>
                <p>Delivering premium garment solutions worldwide with sustainable operations, advanced manufacturing, and 30+ years of textile excellence.</p>
                <div class="slide-btn-group">
                    <a href="/contact" class="btn btn-primary">Partner With Us</a>
                    <a href="/sustainability" class="btn btn-outline">Our Sustainability</a>
                </div>
            </div>
        </div>
    @else
        @foreach($sliders as $index => $slide)
            <div class="slide-item {{ $index === 0 ? 'active' : '' }}" style="background-image: url('{{ Str::startsWith($slide->image, 'http') ? $slide->image : asset('storage/' . $slide->image) }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="slide-badge">TexEurop Group</div>
                    <h2>{{ $slide->title }}</h2>
                    <p>Experience sustainable operations, advanced supply chain automation, and premium fabric development for global fashion brands.</p>
                    <div class="slide-btn-group">
                        @if($slide->link)
                            <a href="{{ $slide->link }}" class="btn btn-primary">Explore Division</a>
                        @else
                            <a href="/contact" class="btn btn-primary">Partner With Us</a>
                        @endif
                        <a href="/sustainability" class="btn btn-outline">Sustainability</a>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>

<!-- Statistics Bar -->
<div class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">30+</div>
                <div class="stat-label">Years of Legacy</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">35M+</div>
                <div class="stat-label">Apparel Pieces / Year</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">2,500+</div>
                <div class="stat-label">Skilled Professionals</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">100%</div>
                <div class="stat-label">ETP Water Recycling</div>
            </div>
        </div>
    </div>
</div>

<!-- About Corporate At A Glance -->
<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-content">
                <div class="section-label">About TexEurop</div>
                <h2>Bangladesh's Leading Vertically Integrated Garment Manufacturer</h2>
                <p>TexEurop has established itself as a trusted name in the global apparel industry, operating from state-of-the-art manufacturing complexes in Bangladesh. We provide end-to-end services from fabric spinning to finished garment shipping.</p>
                <p>Our vertically integrated facilities hold ISO 9001, GOTS, Oeko-Tex Standard 100, and LEED certifications, prioritizing biological ETP water purification and solar energy to minimize our production carbon footprint.</p>

                <div class="about-features">
                    <div class="about-feature-item">
                        <i class="fa-solid fa-certificate"></i>
                        <span>OEKO-TEX & GOTS Certified</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-leaf"></i>
                        <span>Zero Discharge ETP Plant</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-solar-panel"></i>
                        <span>1.5MW Rooftop Solar</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-industry"></i>
                        <span>LEED Green Factory</span>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 10px;">
                    <a href="/sustainability" class="btn btn-dark">Our Legacy</a>
                    <a href="/careers" class="btn btn-outline-primary">Join Our Team</a>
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
                <img src="{{ $thumbUrl }}" alt="TexEurop Factory Tour" style="width: 100%; display: block;">
                <a href="{{ $videoLink }}" target="_blank" class="video-play-btn">
                    <i class="fa-solid fa-play"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Business Divisions -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Our Divisions</div>
            <h2 class="section-title">Core Business Divisions</h2>
            <p class="section-subtitle">Integrating operations from spinning yarn to retail-ready fashion apparel for global brands.</p>
        </div>

        <div class="divisions-grid">
            <div class="division-card">
                <div class="division-card-img" style="background-image: url('https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=600');"></div>
                <div class="division-card-body">
                    <div class="division-card-icon"><i class="fa-solid fa-shirt"></i></div>
                    <h3>Apparel Manufacturing</h3>
                    <p>State-of-the-art sewing units with computerized cutting, CAD markers, and automated finishing producing 35M+ garments annually.</p>
                    <span class="division-card-tag">Knitwear & Woven</span>
                </div>
            </div>

            <div class="division-card">
                <div class="division-card-img" style="background-image: url('https://images.unsplash.com/photo-1581783898377-1c85bf937427?q=80&w=600');"></div>
                <div class="division-card-body">
                    <div class="division-card-icon"><i class="fa-solid fa-scissors"></i></div>
                    <h3>Textiles & Spinning</h3>
                    <p>Advanced spinning and dyeing units producing high-quality organic jersey, rib, pique, and interlock fabrics with bio-processing.</p>
                    <span class="division-card-tag">GOTS Organic Yarn</span>
                </div>
            </div>

            <div class="division-card">
                <div class="division-card-img" style="background-image: url('https://images.unsplash.com/photo-1473973916745-608385c77a39?q=80&w=600');"></div>
                <div class="division-card-body">
                    <div class="division-card-icon"><i class="fa-solid fa-seedling"></i></div>
                    <h3>Sustainability & ETP</h3>
                    <p>Operating a biological Effluent Treatment Plant ensuring zero toxic discharges, alongside 1.5MW rooftop solar power arrays.</p>
                    <span class="division-card-tag">Zero Discharge</span>
                </div>
            </div>

            <div class="division-card">
                <div class="division-card-img" style="background-image: url('https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?q=80&w=600');"></div>
                <div class="division-card-body">
                    <div class="division-card-icon"><i class="fa-solid fa-flask-vial"></i></div>
                    <h3>R&D Innovation Lab</h3>
                    <p>Researching smart fabric blends, cooling finishes, and ecological washing solutions for next-generation active apparel.</p>
                    <span class="division-card-tag">3D Prototyping</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Why TexEurop</div>
            <h2 class="section-title">Why Global Brands Choose Us</h2>
            <p class="section-subtitle">Combining decades of expertise with modern technology and sustainable practices.</p>
        </div>

        <div class="why-grid">
            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-building"></i></div>
                <h3>Vertical Integration</h3>
                <p>Complete control from yarn spinning to finished garments, ensuring quality consistency and faster turnaround times for all orders.</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-award"></i></div>
                <h3>Global Certifications</h3>
                <p>ISO 9001, GOTS, Oeko-Tex Standard 100, WRAP, BSCI, and SEDEX certified facilities meeting international compliance standards.</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-leaf"></i></div>
                <h3>Eco-Friendly Production</h3>
                <p>Biological ETP water treatment, 1.5MW solar power, rainwater harvesting, and zero-waste initiatives reducing environmental impact.</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-users"></i></div>
                <h3>Skilled Workforce</h3>
                <p>2,500+ trained professionals with ongoing skill development programs ensuring precision craftsmanship and operational excellence.</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-truck-fast"></i></div>
                <h3>Global Supply Chain</h3>
                <p>Strategic partnerships with logistics providers ensuring on-time delivery to major fashion markets across Europe, USA, and Asia.</p>
            </div>

            <div class="why-card">
                <div class="why-card-icon"><i class="fa-solid fa-lightbulb"></i></div>
                <h3>R&D Innovation</h3>
                <p>In-house design lab developing smart fabric blends, cooling finishes, and 3D visual prototyping for next-generation apparel.</p>
            </div>
        </div>
    </div>
</section>

<!-- Sustainability Preview -->
<section class="section-dark section">
    <div class="container">
        <div class="section-header">
            <div class="section-label" style="color: var(--accent);">Our Commitment</div>
            <h2 class="section-title" style="color: #fff;">Sustainability at TexEurop</h2>
            <p class="section-subtitle" style="color: rgba(255,255,255,0.7);">Building a greener future through responsible manufacturing and environmental stewardship.</p>
        </div>

        <div class="sustainability-grid">
            <div class="sustainability-card">
                <div class="sustainability-card-bg" style="background-image: url('https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=800');"></div>
                <div class="sustainability-card-overlay">
                    <div class="sustainability-card-icon"><i class="fa-solid fa-solar-panel"></i></div>
                    <h3>Solar Energy</h3>
                    <p>1.5MW rooftop solar arrays powering our manufacturing operations with clean renewable energy.</p>
                    <a href="/sustainability" class="sustainability-card-btn">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="sustainability-card">
                <div class="sustainability-card-bg" style="background-image: url('https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?q=80&w=800');"></div>
                <div class="sustainability-card-overlay">
                    <div class="sustainability-card-icon"><i class="fa-solid fa-droplet"></i></div>
                    <h3>Water Recycling</h3>
                    <p>Biological ETP ensuring zero toxic liquid discharges with 100% water recycling and treatment.</p>
                    <a href="/sustainability" class="sustainability-card-btn">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>

            <div class="sustainability-card">
                <div class="sustainability-card-bg" style="background-image: url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=800');"></div>
                <div class="sustainability-card-overlay">
                    <div class="sustainability-card-icon"><i class="fa-solid fa-tree"></i></div>
                    <h3>Carbon Neutrality</h3>
                    <p>LEED certified green factory with comprehensive carbon offset and environmental management programs.</p>
                    <a href="/sustainability" class="sustainability-card-btn">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 50px;">
            <a href="/sustainability" class="btn btn-primary">View All Sustainability Reports</a>
        </div>
    </div>
</section>

<!-- News & Notices -->
<section class="section">
    <div class="container">
        <div class="split-grid">
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 30px;">
                    <i class="fa-regular fa-newspaper" style="color: var(--accent); font-size: 20px;"></i>
                    <h3 style="font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; color: var(--primary);">Corporate News</h3>
                </div>

                @if($posts->isEmpty())
                    <p style="color: var(--text-muted); font-size: 14px;">No news articles published yet.</p>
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
                                        <span><i class="fa-regular fa-clock"></i> {{ $readTime }} min read</span>
                                        <a href="/blog/{{ $post->slug }}" style="color: var(--accent); font-weight: 700;">Read More <i class="fa-solid fa-angle-right"></i></a>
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
                    <h3 style="font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; color: var(--primary);">Notice Board</h3>
                </div>

                @if($notices->isEmpty())
                    <p style="color: var(--text-muted); font-size: 14px;">No notices published currently.</p>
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

<!-- Clients Section -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Our Partners</div>
            <h2 class="section-title">Trusted by Global Brands</h2>
            <p class="section-subtitle">Proudly serving leading fashion retailers and brands across Europe, North America, and Asia.</p>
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

<!-- Awards & Certifications Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Our Credentials</div>
            <h2 class="section-title">Awards & Certifications</h2>
            <p class="section-subtitle">Internationally recognized certifications and awards validating our quality, sustainability, and ethical manufacturing standards.</p>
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
            <i class="fa-solid fa-external-link-alt"></i> Visit Extranet
        </a>
    </div>
</div>

<!-- Media Gallery -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">Gallery</div>
            <h2 class="section-title">Media & Factory Showcase</h2>
            <p class="section-subtitle">A visual tour of our production departments, spinning plants, and corporate projects.</p>
        </div>

        <!-- Category Filter Tabs -->
        @if(!$albums->isEmpty())
            <div class="gallery-filter-tabs" id="galleryTabs">
                <button class="gallery-tab active" data-filter="all">
                    <i class="fa-solid fa-border-all"></i> All
                </button>
                @foreach($albums as $album)
                    <button class="gallery-tab" data-filter="album-{{ $album->id }}">
                        {{ $album->title }}
                        <span class="tab-count">{{ $album->images->count() }}</span>
                    </button>
                @endforeach
            </div>

            <!-- Gallery Grid -->
            <div class="gallery-zoom-grid" id="galleryGrid">
                {{-- All images random 9 --}}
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
                    <i class="fa-solid fa-circle-play" style="color: var(--accent);"></i> Video Showcase
                </h3>
                <div class="gallery-grid">
                    @foreach($videos as $vid)
                        @php
                            $youtubeId = '';
                            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|win/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $vid->video_url, $match)) {
                                $youtubeId = $match[1];
                            }
                            $thumb = $vid->thumbnail_path ? asset('storage/' . $vid->thumbnail_path) : ($youtubeId ? "https://img.youtube.com/vi/{$youtubeId}/0.jpg" : 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=500');
                            // Use animated GIF thumbnail for YouTube (shows preview without loading video)
                            $gifThumb = $youtubeId ? "https://img.youtube.com/vi/{$youtubeId}/mqdefault.jpg" : $thumb;
                        @endphp
                        <div class="gallery-item video-item" 
                             data-video="{{ $youtubeId ? 'https://www.youtube.com/embed/' . $youtubeId . '?autoplay=1&rel=0' : $vid->video_url }}"
                             data-title="{{ $vid->title }}"
                             style="cursor: pointer;">
                            <div class="gallery-image" style="background-image: url('{{ $gifThumb }}');"></div>
                            <div class="video-play-btn"><i class="fa-solid fa-play"></i></div>
                            <div class="gallery-caption">
                                <span>{{ $vid->category ?: 'Corporate' }}</span>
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

<!-- CTA Section -->
<section class="section-dark section" style="text-align: center;">
    <div class="container">
        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 38px; font-weight: 800; color: #fff; margin-bottom: 20px;">Ready to Partner With TexEurop?</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto 35px; line-height: 1.8;">Join the world's leading fashion brands who trust TexEurop for premium quality garments and sustainable manufacturing.</p>
        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="/contact" class="btn btn-primary">Get In Touch</a>
            <a href="/careers" class="btn btn-outline">View Open Positions</a>
        </div>
    </div>
</section>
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
                        popupLink.innerHTML = '<i class="fa-solid fa-house"></i> Visit Homepage';
                    } else {
                        popupLink.innerHTML = '<i class="fa-solid fa-external-link-alt"></i> Visit Extranet';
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

        // Clients description popups (already handled by CSS)

        // Awards track drag-to-scroll
        const trackWrapper = document.querySelector('.awards-track-wrapper');
        if (trackWrapper) {
            const track = document.getElementById('awardsTrack');
            let isDown = false;
            let startX = 0;
            let scrollLeft = 0;

            trackWrapper.addEventListener('mousedown', function(e) {
                isDown = true;
                trackWrapper.classList.add('active');
                startX = e.pageX - trackWrapper.offsetLeft;
                scrollLeft = trackWrapper.scrollLeft;
                track.style.animationPlayState = 'paused';
            });

            trackWrapper.addEventListener('mouseleave', function() {
                isDown = false;
                trackWrapper.classList.remove('active');
                track.style.animationPlayState = '';
            });

            trackWrapper.addEventListener('mouseup', function() {
                isDown = false;
                trackWrapper.classList.remove('active');
                track.style.animationPlayState = '';
            });

            trackWrapper.addEventListener('mousemove', function(e) {
                if (!isDown) return;
                e.preventDefault();
                var x = e.pageX - trackWrapper.offsetLeft;
                var walk = (x - startX) * 1.5;
                trackWrapper.scrollLeft = scrollLeft - walk;
            });

            // Touch support
            trackWrapper.addEventListener('touchstart', function(e) {
                isDown = true;
                startX = e.touches[0].pageX - trackWrapper.offsetLeft;
                scrollLeft = trackWrapper.scrollLeft;
                track.style.animationPlayState = 'paused';
            });

            trackWrapper.addEventListener('touchend', function() {
                isDown = false;
                track.style.animationPlayState = '';
            });

            trackWrapper.addEventListener('touchmove', function(e) {
                if (!isDown) return;
                var x = e.touches[0].pageX - trackWrapper.offsetLeft;
                var walk = (x - startX) * 1.5;
                trackWrapper.scrollLeft = scrollLeft - walk;
            });
        }
    });
</script>
@endsection

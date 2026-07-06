@extends('layouts/site')

@section('title', 'Global Textile & Apparel Manufacturer')

@section('content')
<!-- 1. Hero Slider Carousel -->
<div class="hero-slider">
    @if($sliders->isEmpty())
        <!-- Fallback static slide -->
        <div class="slide-item active" style="background-image: url('https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1200');">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h2>Redefining Design & Manufacturing</h2>
                <p>Delivering premium garment solutions and GOTS-certified organic apparel shipments worldwide.</p>
                <a href="/contact" class="btn btn-primary">Partner With Us</a>
            </div>
        </div>
    @else
        @foreach($sliders as $index => $slide)
            <div class="slide-item {{ $index === 0 ? 'active' : '' }}" style="background-image: url('{{ Str::startsWith($slide->image, 'http') ? $slide->image : asset('storage/' . $slide->image) }}');">
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <h2>{{ $slide->title }}</h2>
                    <p>Experience sustainable operations, advanced supply automation, and premium fabric development.</p>
                    @if($slide->link)
                        <a href="{{ $slide->link }}" class="btn btn-primary">Explore Division</a>
                    @else
                        <a href="/contact" class="btn btn-primary">Partner With Us</a>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
</div>

<!-- 2. Statistics Counter Bar (Urmi Group Style) -->
<div style="background-color: var(--dark); color: #ffffff; padding: 30px 0; border-bottom: 4px solid var(--primary);">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; text-align: center;">
            <div style="border-right: 1px solid rgba(255,255,255,0.1); padding: 10px;">
                <h3 style="font-size: 32px; font-weight: 700; color: var(--primary);">30+</h3>
                <p style="font-size: 13px; color: var(--text-muted); text-transform: uppercase; margin-top: 5px;">Years of Textile Legacy</p>
            </div>
            <div style="border-right: 1px solid rgba(255,255,255,0.1); padding: 10px;">
                <h3 style="font-size: 32px; font-weight: 700; color: var(--primary);">35M+</h3>
                <p style="font-size: 13px; color: var(--text-muted); text-transform: uppercase; margin-top: 5px;">Apparel Pieces / Year</p>
            </div>
            <div style="border-right: 1px solid rgba(255,255,255,0.1); padding: 10px;">
                <h3 style="font-size: 32px; font-weight: 700; color: var(--primary);">2,500+</h3>
                <p style="font-size: 13px; color: var(--text-muted); text-transform: uppercase; margin-top: 5px;">Skilled Professionals</p>
            </div>
            <div style="padding: 10px;">
                <h3 style="font-size: 32px; font-weight: 700; color: var(--primary);">100%</h3>
                <p style="font-size: 13px; color: var(--text-muted); text-transform: uppercase; margin-top: 5px;">Biological ETP Water Recycling</p>
            </div>
        </div>
    </div>
</div>

<!-- 3. Corporate At A Glance Section (Urmi Group Style) -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 50px; align-items: center;">
            <!-- Left: Corporate intro -->
            <div>
                <h3 style="color: var(--primary); font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 10px;">TexEurop at a Glance</h3>
                <h2 style="font-size: 32px; font-weight: 700; color: var(--dark); margin-bottom: 25px; line-height: 1.2;">We manufacture apparel with a vision for sustainability.</h2>
                <p style="font-size: 15px; color: var(--text-main); margin-bottom: 20px;">TexEurop has established itself as a leading name in global apparel manufacturing. Operating out of our state-of-the-art complexes, we provide end-to-end services from fabric spinning to shipping sewing garments.</p>
                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 30px;">Our facilities hold ISO, GOTS, Oeko-Tex, and LEED certifications, prioritizing biological ETP water purification and clean solar energy arrays to keep our production carbon footprint minimal.</p>
                
                <div style="display: flex; gap: 15px;">
                    <a href="/about" class="btn btn-primary">Our Legacy</a>
                    <a href="/careers" class="btn btn-outline" style="border-color: var(--primary); color: var(--primary);">Join Our Team</a>
                </div>
            </div>
            
            <!-- Right: Corporate Video Embed Frame -->
            <div style="position: relative; border-radius: 8px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 1px solid var(--border);">
                @php
                    $firstVid = \App\Models\VideoGallery::where('status', 'active')->first();
                    $youtubeId = '';
                    if ($firstVid && preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|win/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $firstVid->video_url, $match)) {
                        $youtubeId = $match[1];
                    }
                    $thumbUrl = $firstVid && $firstVid->thumbnail_path ? asset('storage/' . $firstVid->thumbnail_path) : ($youtubeId ? "https://img.youtube.com/vi/{$youtubeId}/maxresdefault.jpg" : 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=600');
                    $videoLink = $firstVid ? $firstVid->video_url : 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';
                @endphp
                <img src="{{ $thumbUrl }}" style="width: 100%; display: block; filter: brightness(0.85);">
                <a href="{{ $videoLink }}" target="_blank" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 70px; height: 70px; background-color: var(--primary); color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; box-shadow: 0 0 30px rgba(22, 163, 74, 0.6);">
                    <i class="fa-solid fa-play"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 4. Business Divisions Grid (Urmi Group Style) -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Core Business Divisions</h2>
            <p class="section-subtitle">Integrating operations from spinning yarn to retail-ready apparel fashion.</p>
        </div>
        
        <div class="pillars-grid">
            <div class="pillar-card" style="text-align: left; padding: 30px;">
                <div class="pillar-icon" style="text-align: left;"><i class="fa-solid fa-shirt"></i></div>
                <h3 style="font-size: 18px; margin-bottom: 10px;">Apparel Division</h3>
                <p style="font-size: 13px; line-height: 1.5; color: var(--text-muted); margin-bottom: 15px;">Equipped with high-end sewing machinery, computerized cutting tables, and computerized CAD markers to produce 35M+ garments annually.</p>
                <span style="font-size: 12px; color: var(--primary); font-weight: bold;">Seam-free & Activewear</span>
            </div>
            
            <div class="pillar-card" style="text-align: left; padding: 30px;">
                <div class="pillar-icon" style="text-align: left;"><i class="fa-solid fa-scissors"></i></div>
                <h3 style="font-size: 18px; margin-bottom: 10px;">Textiles & Spinning</h3>
                <p style="font-size: 13px; line-height: 1.5; color: var(--text-muted); margin-bottom: 15px;">Dyeing and spinning units producing high-quality organic jersey, rib, pique, and interlock fabrics with bio-processing technologies.</p>
                <span style="font-size: 12px; color: var(--primary); font-weight: bold;">GOTS Organic Yarn</span>
            </div>
            
            <div class="pillar-card" style="text-align: left; padding: 30px;">
                <div class="pillar-icon" style="text-align: left;"><i class="fa-solid fa-seedling"></i></div>
                <h3 style="font-size: 18px; margin-bottom: 10px;">Sustainability & ETP</h3>
                <p style="font-size: 13px; line-height: 1.5; color: var(--text-muted); margin-bottom: 15px;">Operating a biological Effluent Treatment Plant (ETP) ensuring zero toxic liquid discharges, alongside 1.5MW rooftop solar power arrays.</p>
                <span style="font-size: 12px; color: var(--primary); font-weight: bold;">Zero Discharge ETP</span>
            </div>

            <div class="pillar-card" style="text-align: left; padding: 30px;">
                <div class="pillar-icon" style="text-align: left;"><i class="fa-solid fa-flask-vial"></i></div>
                <h3 style="font-size: 18px; margin-bottom: 10px;">Design Lab (R&D)</h3>
                <p style="font-size: 13px; line-height: 1.5; color: var(--text-muted); margin-bottom: 15px;">Researching smart fabric blends, cooling finishes, and ecological washing solutions to craft next-generation active apparel.</p>
                <span style="font-size: 12px; color: var(--primary); font-weight: bold;">3D Visual Prototyping</span>
            </div>
        </div>
    </div>
</section>

<!-- 5. Splits Grid: News & Notices Bulletin -->
<section class="section">
    <div class="container">
        <div class="split-grid">
            <!-- Left: News Articles -->
            <div>
                <h3 style="font-size: 24px; font-weight: 700; color: var(--dark); margin-bottom: 30px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-regular fa-newspaper" style="color: var(--primary);"></i> Corporate News & Highlights
                </h3>
                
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
                                        <a href="/blog/{{ $post->slug }}" style="color: var(--primary); font-weight: 600;">Read More <i class="fa-solid fa-angle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right: Notices Bulletin Board -->
            <div>
                <h3 style="font-size: 24px; font-weight: 700; color: var(--dark); margin-bottom: 30px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-bullhorn" style="color: var(--primary);"></i> Notice Board
                </h3>
                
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

<!-- 6. Media Galleries (Urmi Group Photo Showcase) -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Media & Factory Showcase</h2>
            <p class="section-subtitle">A visual tour of our production departments, spinning plants, and corporate projects.</p>
        </div>

        <div style="margin-bottom: 40px;">
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-regular fa-image" style="color: var(--primary);"></i> Picture Galleries
            </h3>
            
            @if($images->isEmpty())
                <p style="color: var(--text-muted); font-size: 14px;">No images in photo gallery.</p>
            @else
                <div class="gallery-grid">
                    @foreach($images as $img)
                        <div class="gallery-item">
                            <div class="gallery-image" style="background-image: url('{{ Str::startsWith($img->image_path, 'http') ? $img->image_path : asset('storage/' . $img->image_path) }}');"></div>
                            <div class="gallery-caption">
                                <span>{{ $img->category ?: 'Factory Floor' }}</span>
                                <h4>{{ $img->title ?: 'Weaving plant' }}</h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div style="margin-top: 50px;">
            <h3 style="font-size: 20px; font-weight: 600; color: var(--dark); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-circle-play" style="color: var(--primary);"></i> Video Showcase
            </h3>
            
            @if($videos->isEmpty())
                <p style="color: var(--text-muted); font-size: 14px;">No videos in video gallery.</p>
            @else
                <div class="gallery-grid">
                    @foreach($videos as $vid)
                        @php
                            $youtubeId = '';
                            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|win/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $vid->video_url, $match)) {
                                $youtubeId = $match[1];
                            }
                            $thumb = $vid->thumbnail_path ? asset('storage/' . $vid->thumbnail_path) : ($youtubeId ? "https://img.youtube.com/vi/{$youtubeId}/0.jpg" : 'https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=500');
                        @endphp
                        <a href="{{ $vid->video_url }}" target="_blank" class="gallery-item">
                            <div class="gallery-image" style="background-image: url('{{ $thumb }}');"></div>
                            <div class="video-play-btn"><i class="fa-solid fa-play"></i></div>
                            <div class="gallery-caption">
                                <span>{{ $vid->category ?: 'Corporate' }}</span>
                                <h4>{{ $vid->title }}</h4>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.slide-item');
        if (slides.length <= 1) return;

        let activeIndex = 0;
        
        setInterval(function() {
            slides[activeIndex].classList.remove('active');
            activeIndex = (activeIndex + 1) % slides.length;
            slides[activeIndex].classList.add('active');
        }, 5000);
    });
</script>
@endsection

<!-- Hero Section -->
<section class="hero-section" style="{{ $section->bg_type !== 'default' ? 'background:' . $section->bg_type : '' }}">
    <div class="hero-content">
        <div class="hero-inner">
            <div class="hero-badge">
                <i class="{{ cb('hero_badge', 'icon') }}"></i>
                {{ cb('hero_badge') }}
            </div>
            <h1 class="hero-title">
                {{ cb('hero_title') }}<br>
                <span class="highlight">{{ cb('hero_title', 'content') }}</span><br>
                <span class="highlight-teal">{{ cb('hero_title', 'subtitle') }}</span>
            </h1>
            <p class="hero-desc">{!! cb('hero_desc') !!}</p>
            <div class="hero-actions">
                <a href="{{ cb('hero_btn1', 'url') }}" class="btn btn-primary btn-lg"><i class="{{ cb('hero_btn1', 'icon') }}"></i> {{ cb('hero_btn1') }}</a>
                <a href="{{ cb('hero_btn2', 'url') }}" class="btn btn-outline-light btn-lg"><i class="{{ cb('hero_btn2', 'icon') }}"></i> {{ cb('hero_btn2') }}</a>
            </div>
        </div>
    </div>
    <div class="hero-stats">
        <div class="hero-stats-inner">
            @foreach(cbGroup('home_stats') as $stat)
            <div class="hero-stat">
                <div class="hero-stat-num">{{ $stat->title }}</div>
                <div class="hero-stat-label">{{ $stat->content }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="about-v2">
            <div>
                <div class="section-label"><i class="{{ cb('about_label', 'icon') }}"></i> {{ cb('about_label') }}</div>
                <h2 style="font-size: 36px; margin-bottom: 16px;">{{ cb('about_title') }}</h2>
                <p style="font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 16px;">{{ cb('about_desc1') }}</p>
                <p style="font-size: 15px; color: var(--text-muted); line-height: 1.8; margin-bottom: 24px;">{{ cb('about_desc2') }}</p>
                <div class="about-features">
                    @foreach(['about_feature_1','about_feature_2','about_feature_3','about_feature_4'] as $fk)
                    <div class="about-feature-item"><i class="{{ cb($fk, 'icon') }}"></i> {{ cb($fk) }}</div>
                    @endforeach
                </div>
                <div style="margin-top: 28px; display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="{{ cb('about_btn1', 'url') }}" class="btn btn-dark"><i class="{{ cb('about_btn1', 'icon') }}"></i> {{ cb('about_btn1') }}</a>
                    <a href="{{ cb('about_btn2', 'url') }}" class="btn btn-outline"><i class="{{ cb('about_btn2', 'icon') }}"></i> {{ cb('about_btn2') }}</a>
                </div>
            </div>
            <div class="about-img-wrapper">
                <img src="https://images.unsplash.com/photo-1558171813-4c088753af8f?q=80&w=800" alt="Garment Manufacturing">
                <div class="about-img-badge">
                    <div class="num">{{ cb('about_badge_num') }}</div>
                    <div class="label">{{ cb('about_badge_num', 'content') }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

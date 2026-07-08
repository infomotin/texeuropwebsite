<!-- CTA Section -->
<section class="cta-section" style="padding: {{ $section->padding_top ?? 90 }}px 0 {{ $section->padding_bottom ?? 90 }}px;">
    <div class="container">
        <h2>{{ cb('cta_title') }}</h2>
        <p>{{ cb('cta_desc') }}</p>
        <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; position: relative; z-index: 2;">
            <a href="{{ cb('cta_btn1', 'url') }}" class="btn btn-primary btn-lg"><i class="{{ cb('cta_btn1', 'icon') }}"></i> {{ cb('cta_btn1') }}</a>
            <a href="{{ cb('cta_btn2', 'url') }}" class="btn btn-outline-light btn-lg"><i class="{{ cb('cta_btn2', 'icon') }}"></i> {{ cb('cta_btn2') }}</a>
        </div>
    </div>
</section>

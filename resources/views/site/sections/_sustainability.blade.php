<!-- Sustainability -->
<section class="section" style="background: linear-gradient(135deg, #0f172a 0%, #06b6d4 50%, #0f172a 100%); color: #fff; position: relative; overflow: hidden; padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div style="position: absolute; top: -40%; right: -10%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(249,115,22,0.06) 0%, transparent 70%); border-radius: 50%;"></div>
    <div class="container" style="position: relative; z-index: 2;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
            <div>
                <div class="section-label" style="color: #fff; background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.15);"><i class="{{ cb('sust_label', 'icon') }}"></i> {{ cb('sust_label') }}</div>
                <h2 style="font-size: 36px; color: #fff; margin-bottom: 16px;">{{ cb('sust_title') }}</h2>
                <p style="font-size: 15px; color: rgba(255,255,255,0.65); line-height: 1.8; margin-bottom: 16px;">{{ cb('sust_desc') }}</p>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 24px;">
                    <div style="padding: 18px; background: rgba(255,255,255,0.05); border-radius: var(--radius-xl); border: 1px solid rgba(255,255,255,0.08);">
                        <div style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #f97316;">{{ cb('sust_stat_1') }}</div>
                        <div style="font-size: 11px; color: rgba(255,255,255,0.45); text-transform: uppercase; letter-spacing: 1px;">{{ cb('sust_stat_1', 'content') }}</div>
                    </div>
                    <div style="padding: 18px; background: rgba(255,255,255,0.05); border-radius: var(--radius-xl); border: 1px solid rgba(255,255,255,0.08);">
                        <div style="font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: #06b6d4;">{{ cb('sust_stat_2') }}</div>
                        <div style="font-size: 11px; color: rgba(255,255,255,0.45); text-transform: uppercase; letter-spacing: 1px;">{{ cb('sust_stat_2', 'content') }}</div>
                    </div>
                </div>
                <a href="{{ cb('sust_btn', 'url') }}" class="btn btn-primary" style="margin-top: 28px;"><i class="{{ cb('sust_btn', 'icon') }}"></i> {{ cb('sust_btn') }}</a>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1532601224476-15c79f2f7a51?q=80&w=800" alt="Sustainable Manufacturing" style="width: 100%; border-radius: var(--radius-2xl); box-shadow: 0 24px 64px rgba(0,0,0,0.3);">
            </div>
        </div>
    </div>
</section>

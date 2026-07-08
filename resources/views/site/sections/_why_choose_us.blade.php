<!-- Manufacturing Process / Why Choose Us -->
<section class="section" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="{{ cb('process_label', 'icon') }}"></i> {{ cb('process_label') }}</div>
            <h2 class="section-title">{{ cb('process_title') }}</h2>
            <p class="section-subtitle">{{ cb('process_subtitle') }}</p>
        </div>
        <div class="process-steps">
            @php $steps = cbGroup('home_process')->filter(fn($b) => str_starts_with($b->key, 'process_') && is_numeric(substr($b->key, -1))); @endphp
            @foreach($steps as $step)
            <div class="process-step">
                <div class="process-step-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                <h3>{{ $step->title }}</h3>
                <p>{{ $step->content }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Why Bangladesh Stats -->
<section class="section {{ ($section->bg_type ?? '') === 'alt' ? 'section-bg' : '' }}" style="padding: 0;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="{{ cb('why_label', 'icon') }}"></i> {{ cb('why_label') }}</div>
            <h2 class="section-title">{{ cb('why_title') }}</h2>
            <p class="section-subtitle">{{ cb('why_subtitle') }}</p>
        </div>
        <div class="stats-grid">
            @php $cards = cbGroup('home_why_bd')->filter(fn($b) => str_starts_with($b->key, 'why_card_')); @endphp
            @foreach($cards as $card)
            <div class="stat-card">
                <div class="stat-card-icon"><i class="{{ $card->icon }}"></i></div>
                <div class="stat-card-value">{{ $card->title }}</div>
                <div class="stat-card-label">{{ $card->content }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

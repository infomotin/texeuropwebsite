@extends('layouts/site')

@section('title', __t('certifications_page.title', 'Certifications & Compliance') . ' - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

@section('styles')
<style>
    .cert-container {
        max-width: 1600px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* ===== Trust Stats Strip ===== */
    .cert-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .cert-stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: 26px 20px;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
    }
    .cert-stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        opacity: 0;
        transition: var(--transition);
    }
    .cert-stat-card:nth-child(1)::before { background: linear-gradient(90deg, #f97316, #f59e0b); }
    .cert-stat-card:nth-child(2)::before { background: linear-gradient(90deg, #06b6d4, #0891b2); }
    .cert-stat-card:nth-child(3)::before { background: linear-gradient(90deg, #8b5cf6, #7c3aed); }
    .cert-stat-card:nth-child(4)::before { background: linear-gradient(90deg, #22c55e, #84cc16); }
    .cert-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
        border-color: transparent;
    }
    .cert-stat-card:hover::before { opacity: 1; }
    .cert-stat-num {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        font-weight: 700;
        color: var(--primary);
        line-height: 1.1;
        margin-bottom: 6px;
    }
    .cert-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.6px;
    }

    /* ===== Certifications Showcase Cards (5 per row, Auto-Slider > 5) ===== */
    .cert-showcase {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 18px;
    }
    .cert-slider-wrap {
        position: relative;
    }
    .cert-slider-viewport {
        overflow: hidden;
        width: 100%;
        padding: 6px 0;
    }
    .cert-slider-track {
        display: flex;
        align-items: stretch;
        gap: 18px;
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }
    .cert-slider-track .cert-card {
        flex: 0 0 calc((100% - 72px) / 5);
        min-width: 0;
        height: 410px;
    }
    .cert-slider-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        border: 1px solid var(--border);
        background: var(--white);
        color: var(--primary);
        box-shadow: var(--shadow-sm);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 5;
        font-size: 13px;
        transition: var(--transition-fast);
    }
    .cert-slider-nav:hover {
        background: var(--accent);
        border-color: var(--accent);
        color: #fff;
    }
    .cert-slider-nav.prev { left: -16px; }
    .cert-slider-nav.next { right: -16px; }
    body.dark-mode .cert-slider-nav {
        background: var(--dark-alt);
        color: #fff;
    }
    .cert-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: 30px 22px 24px;
        text-align: center;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease, border-color 0.3s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .cert-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .cert-card:nth-child(4n+1)::before { background: linear-gradient(90deg, #f97316, #f59e0b); }
    .cert-card:nth-child(4n+2)::before { background: linear-gradient(90deg, #06b6d4, #0891b2); }
    .cert-card:nth-child(4n+3)::before { background: linear-gradient(90deg, #8b5cf6, #7c3aed); }
    .cert-card:nth-child(4n+4)::before { background: linear-gradient(90deg, #22c55e, #16a34a); }
    .cert-card:hover {
        border-color: transparent;
        box-shadow: var(--shadow-lg);
        transform: translateY(-6px);
    }
    .cert-card:hover::before { opacity: 1; }

    .cert-card-media {
        width: 100%;
        height: 145px;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        border: none;
        border-radius: 0;
        padding: 0;
        overflow: hidden;
    }
    .cert-card-media img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }
    .cert-card-icon {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        font-size: 26px;
        color: #fff;
    }
    .cert-card:nth-child(4n+1) .cert-card-icon { background: linear-gradient(135deg, #f97316, #f59e0b); box-shadow: 0 8px 20px rgba(249,115,22,0.28); }
    .cert-card:nth-child(4n+2) .cert-card-icon { background: linear-gradient(135deg, #06b6d4, #0891b2); box-shadow: 0 8px 20px rgba(6,182,212,0.28); }
    .cert-card:nth-child(4n+3) .cert-card-icon { background: linear-gradient(135deg, #8b5cf6, #f43f5e); box-shadow: 0 8px 20px rgba(139,92,246,0.28); }
    .cert-card:nth-child(4n+4) .cert-card-icon { background: linear-gradient(135deg, #22c55e, #84cc16); box-shadow: 0 8px 20px rgba(34,197,94,0.28); }

    .cert-card h3 {
        font-family: 'DM Sans', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: var(--primary);
        margin: 0 0 10px;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 44px;
    }
    .cert-card p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.65;
        margin: 0 0 16px;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cert-card-actions {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
        padding-top: 14px;
        border-top: 1px solid var(--border);
    }
    .cert-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 700;
        color: var(--accent);
        text-decoration: none;
        transition: var(--transition-fast);
    }
    .cert-link:hover {
        color: var(--accent-hover);
        transform: translateX(2px);
    }
    .cert-link-verify {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        text-decoration: none;
        padding: 4px 10px;
        border-radius: var(--radius-full);
        background: var(--light-bg);
        border: 1px solid var(--border);
        transition: var(--transition-fast);
    }
    .cert-link-verify:hover {
        color: var(--primary);
        border-color: var(--primary);
    }

    /* ===== Compliance Framework Cards ===== */
    .compliance-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }
    .compliance-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: var(--radius-xl);
        padding: 28px 24px;
        transition: var(--transition);
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .compliance-card:hover {
        border-color: var(--accent);
        box-shadow: var(--shadow-md);
        transform: translateY(-4px);
    }
    .compliance-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #fff;
    }
    .compliance-card:nth-child(1) .compliance-icon { background: linear-gradient(135deg, #f97316, #f59e0b); box-shadow: 0 6px 16px rgba(249,115,22,0.25); }
    .compliance-card:nth-child(2) .compliance-icon { background: linear-gradient(135deg, #f43f5e, #e11d48); box-shadow: 0 6px 16px rgba(244,63,94,0.25); }
    .compliance-card:nth-child(3) .compliance-icon { background: linear-gradient(135deg, #06b6d4, #0891b2); box-shadow: 0 6px 16px rgba(6,182,212,0.25); }
    .compliance-card:nth-child(4) .compliance-icon { background: linear-gradient(135deg, #8b5cf6, #7c3aed); box-shadow: 0 6px 16px rgba(139,92,246,0.25); }
    .compliance-card:nth-child(5) .compliance-icon { background: linear-gradient(135deg, #0ea5e9, #2563eb); box-shadow: 0 6px 16px rgba(14,165,233,0.25); }
    .compliance-card:nth-child(6) .compliance-icon { background: linear-gradient(135deg, #22c55e, #16a34a); box-shadow: 0 6px 16px rgba(34,197,94,0.25); }
    .compliance-card h3 {
        font-size: 17px;
        font-weight: 700;
        color: var(--primary);
        margin: 0 0 6px;
    }
    .compliance-card p {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.7;
        margin: 0;
    }

    /* ===== Closing CTA Box (matches about.blade.php) ===== */
    .cert-cta-box {
        position: relative;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #0f172a 100%);
        border-radius: var(--radius-2xl);
        padding: 56px 32px;
        text-align: center;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }
    .cert-cta-box::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 420px;
        height: 420px;
        background: radial-gradient(circle, rgba(249,115,22,0.14) 0%, transparent 70%);
        border-radius: 50%;
    }
    .cert-cta-box::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -10%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(6,182,212,0.12) 0%, transparent 70%);
        border-radius: 50%;
    }
    .cert-cta-box h2 {
        font-family: 'Playfair Display', serif;
        font-size: 34px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 14px;
        position: relative;
        z-index: 2;
    }
    .cert-cta-box p {
        font-size: 15px;
        color: rgba(255,255,255,0.78);
        line-height: 1.8;
        max-width: 620px;
        margin: 0 auto 28px;
        position: relative;
        z-index: 2;
    }
    .cert-cta-actions {
        display: flex;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }

    body.dark-mode .cert-card,
    body.dark-mode .compliance-card,
    body.dark-mode .cert-stat-card {
        background: var(--dark-alt);
    }

    /* ===== Responsive ===== */
    @media (max-width: 1024px) {
        .cert-stats-grid { grid-template-columns: repeat(2, 1fr); }
        .cert-showcase { grid-template-columns: repeat(3, 1fr); }
        .cert-slider-track .cert-card { flex: 0 0 calc((100% - 36px) / 3); }
        .cert-slider-nav.prev { left: 6px; }
        .cert-slider-nav.next { right: 6px; }
        .compliance-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .cert-stats-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
        .cert-showcase { grid-template-columns: 1fr; }
        .cert-slider-track .cert-card { flex: 0 0 100%; }
        .compliance-grid { grid-template-columns: 1fr; }
        .cert-cta-box { padding: 40px 20px; }
        .cert-cta-box h2 { font-size: 26px; }
    }
</style>
@endsection

@section('content')

    <!-- Central Base Breadcrumb -->
    @include('site.partials.breadcrumb', [
        'title' => __t('certifications_page.title', 'Certifications & Compliance'),
        'subtitle' => __t('certifications_page.subtitle', 'Internationally recognized standards validating our commitment to quality, safety, and ethical manufacturing.'),
        'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=1600&auto=format&fit=crop',
    ])
    <!-- Verified & Accredited Certifications -->
    <section class="section">
        <div class="cert-container">
            <div class="section-header">
                <div class="section-label">{{ __t('certifications_page.our_certifications', 'Our Certifications') }}</div>
                <h2 class="section-title">{{ __t('certifications_page.verified_accredited', 'Verified & Accredited') }}</h2>
                <p class="section-subtitle">{{ __t('certifications_page.every_cert_desc', 'Every certification represents a commitment to international standards.') }}</p>
            </div>

            @if ($certifications->count())
                @if ($certifications->count() > 5)
                    <div class="cert-slider-wrap" id="certSlider">
                        <button type="button" class="cert-slider-nav prev" id="certSliderPrev" aria-label="Previous certifications">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <div class="cert-slider-viewport">
                            <div class="cert-slider-track" id="certSliderTrack">
                                @foreach ($certifications as $cert)
                                    <div class="cert-card">
                                        @if ($cert->logo)
                                            <div class="cert-card-media">
                                                <img src="{{ Str::startsWith($cert->logo, ['http://', 'https://']) ? $cert->logo : asset('storage/' . $cert->logo) }}"
                                                    alt="{{ $cert->name }}">
                                            </div>
                                        @else
                                            <div class="cert-card-icon"><i class="fa-solid fa-award"></i></div>
                                        @endif
                                        <h3>{{ $cert->name }}</h3>
                                        <p>{{ $cert->description ?? 'Internationally recognized certification validating compliance with global standards.' }}</p>
                                        <div class="cert-card-actions">
                                            <a href="{{ route('site.certifications.detail', [$cert->id, \Illuminate\Support\Str::slug($cert->name)]) }}"
                                                class="cert-link">
                                                {{ __t('certifications_page.learn_more', 'Learn More') }}
                                                <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
                                            </a>
                                            @if ($cert->extranet_link)
                                                <a href="{{ $cert->extranet_link }}" target="_blank" rel="noopener"
                                                    class="cert-link-verify">
                                                    {{ __t('certifications_page.verify_cert', 'Verify') }}
                                                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <button type="button" class="cert-slider-nav next" id="certSliderNext" aria-label="Next certifications">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                @else
                    <div class="cert-showcase">
                        @foreach ($certifications as $cert)
                            <div class="cert-card">
                                @if ($cert->logo)
                                    <div class="cert-card-media">
                                        <img src="{{ Str::startsWith($cert->logo, ['http://', 'https://']) ? $cert->logo : asset('storage/' . $cert->logo) }}"
                                            alt="{{ $cert->name }}">
                                    </div>
                                @else
                                    <div class="cert-card-icon"><i class="fa-solid fa-award"></i></div>
                                @endif
                                <h3>{{ $cert->name }}</h3>
                                <p>{{ $cert->description ?? 'Internationally recognized certification validating compliance with global standards.' }}</p>
                                <div class="cert-card-actions">
                                    <a href="{{ route('site.certifications.detail', [$cert->id, \Illuminate\Support\Str::slug($cert->name)]) }}"
                                        class="cert-link">
                                        {{ __t('certifications_page.learn_more', 'Learn More') }}
                                        <i class="fa-solid fa-arrow-right" style="font-size: 10px;"></i>
                                    </a>
                                    @if ($cert->extranet_link)
                                        <a href="{{ $cert->extranet_link }}" target="_blank" rel="noopener"
                                            class="cert-link-verify">
                                            {{ __t('certifications_page.verify_cert', 'Verify') }}
                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <div style="text-align: center; padding: 60px 24px; color: var(--text-muted);">
                    <i class="fa-solid fa-certificate" style="font-size: 42px; opacity: 0.25; margin-bottom: 12px; display: block;"></i>
                    <p style="margin: 0;">{{ __t('certifications_page.no_data', 'No certifications found.') }}</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Safety & Compliance Programs -->
    <section class="section section-bg">
        <div class="cert-container">
            <div class="section-header">
                <div class="section-label">{{ __t('certifications_page.compliance_framework', 'Compliance Framework') }}</div>
                <h2 class="section-title">{{ __t('certifications_page.safety_compliance_programs', 'Safety & Compliance Programs') }}</h2>
                <p class="section-subtitle">{{ __t('certifications_page.compliance_subtitle', 'Industry-leading compliance programs ensuring worker safety.') }}</p>
            </div>

            <div class="compliance-grid">
                <div class="compliance-card">
                    <div class="compliance-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div>
                        <h3>{{ __t('certifications_page.national_code', 'National Building Code') }}</h3>
                        <p>{{ __t('certifications_page.national_code_desc', 'Structural, fire, and electrical safety inspections across all factory buildings.') }}</p>
                    </div>
                </div>
                <div class="compliance-card">
                    <div class="compliance-icon"><i class="fa-solid fa-fire-extinguisher"></i></div>
                    <div>
                        <h3>{{ __t('certifications_page.fire_program', 'Fire Safety Program') }}</h3>
                        <p>{{ __t('certifications_page.fire_program_desc', 'Prevention, detection, and evacuation systems with regular drills.') }}</p>
                    </div>
                </div>
                <div class="compliance-card">
                    <div class="compliance-icon"><i class="fa-solid fa-person-falling-burst"></i></div>
                    <div>
                        <h3>{{ __t('certifications_page.structural', 'Structural Integrity') }}</h3>
                        <p>{{ __t('certifications_page.structural_desc', 'Regular assessments by independent engineers with remediation programs.') }}</p>
                    </div>
                </div>
                <div class="compliance-card">
                    <div class="compliance-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                    <div>
                        <h3>{{ __t('certifications_page.worker_safety', 'Worker Health & Safety') }}</h3>
                        <p>{{ __t('certifications_page.worker_safety_desc', 'On-site medical facilities, occupational health programs, and PPE provision.') }}</p>
                    </div>
                </div>
                <div class="compliance-card">
                    <div class="compliance-icon"><i class="fa-solid fa-droplet"></i></div>
                    <div>
                        <h3>{{ __t('certifications_page.chemical', 'Chemical Management') }}</h3>
                        <p>{{ __t('certifications_page.chemical_desc', 'ZDHC MRSL compliance and restricted substance lists.') }}</p>
                    </div>
                </div>
                <div class="compliance-card">
                    <div class="compliance-icon"><i class="fa-solid fa-leaf"></i></div>
                    <div>
                        <h3>{{ __t('certifications_page.environmental', 'Environmental Compliance') }}</h3>
                        <p>{{ __t('certifications_page.environmental_desc', 'Effluent treatment, emissions monitoring, and waste management.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing CTA Section -->
    <section class="section">
        <div class="cert-container">
            <div class="cert-cta-box">
                <h2>{{ __t('certifications_page.trust_heading', 'Compliance You Can Trust') }}</h2>
                <p>{{ __t('certifications_page.trust_desc', 'Request our compliance documentation or schedule a factory visit to see our standards firsthand.') }}</p>
                <div class="cert-cta-actions">
                    <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-file-shield"></i> {{ __t('certifications_page.request_doc', 'Request Documentation') }}
                    </a>
                    <a href="{{ url('/catalog') }}" class="btn btn-outline-light btn-lg">
                        <i class="fa-solid fa-shirt"></i> {{ __t('about_page.view_catalog', 'View Product Catalog') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const wrap = document.getElementById('certSlider');
            const track = document.getElementById('certSliderTrack');
            const prevBtn = document.getElementById('certSliderPrev');
            const nextBtn = document.getElementById('certSliderNext');
            if (!wrap || !track) return;

            const cards = track.querySelectorAll('.cert-card');
            if (cards.length <= 5) return;

            let index = 0;
            let timer = null;
            const gap = 18;

            function visibleCount() {
                if (window.innerWidth <= 640) return 1;
                if (window.innerWidth <= 1024) return 3;
                return 5;
            }

            function maxIndex() {
                return Math.max(0, cards.length - visibleCount());
            }

            function updateSlide() {
                const max = maxIndex();
                if (index > max) index = 0;
                if (index < 0) index = max;
                const step = cards[0].getBoundingClientRect().width + gap;
                track.style.transform = 'translateX(-' + (index * step) + 'px)';
            }

            function start() {
                stop();
                timer = setInterval(function() {
                    index++;
                    updateSlide();
                }, 3800);
            }

            function stop() {
                if (timer) clearInterval(timer);
            }

            if (prevBtn) prevBtn.addEventListener('click', function() { index--; updateSlide(); start(); });
            if (nextBtn) nextBtn.addEventListener('click', function() { index++; updateSlide(); start(); });
            wrap.addEventListener('mouseenter', stop);
            wrap.addEventListener('mouseleave', start);
            window.addEventListener('resize', updateSlide);

            updateSlide();
            start();
        });
    </script>

@endsection

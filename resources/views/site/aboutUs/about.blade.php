@extends('layouts/site')

@section('title', __t('about_page.title', 'About Us - TexEurop'))

@section('styles')
    <style>
        /* ===== Compact Page Breadcrumb Bar (matches site/page.blade.php) ===== */
        .page-breadcrumb-bar {
            background: var(--light-bg);
            border-bottom: 1px solid var(--border);
            padding: 18px 0;
        }

        .page-breadcrumb-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .page-breadcrumb-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
            line-height: 1.25;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-breadcrumb-title::before {
            content: '';
            width: 4px;
            height: 22px;
            border-radius: 4px;
            background: var(--accent);
            display: inline-block;
            flex-shrink: 0;
        }

        .page-breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
            padding: 6px 14px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-full);
        }

        .page-breadcrumb-nav a {
            color: var(--text-muted);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
            transition: var(--transition-fast);
        }

        .page-breadcrumb-nav a:hover {
            color: var(--accent);
        }

        .page-breadcrumb-nav .sep {
            font-size: 10px;
            color: var(--text-light);
        }

        .page-breadcrumb-nav .current {
            color: var(--accent);
            font-weight: 600;
        }

        body.dark-mode .page-breadcrumb-nav {
            background: var(--dark-alt);
        }

        /* ===== Shared Section Helpers ===== */
        .about-container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 0px;
        }

        .about-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            color: var(--accent);
            background: var(--accent-light);
            padding: 6px 14px;
            border-radius: var(--radius-full);
            margin-bottom: 14px;
        }

        .about-heading {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.25;
            margin: 0 0 14px;
        }

        .about-lead {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.8;
            margin: 0 0 16px;
        }

        /* ===== Who We Are Split ===== */
        .about-overview-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 48px;
            align-items: center;
        }

        .about-checklist {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 24px;
        }

        .about-check-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            background: var(--light-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 12px 14px;
        }

        .about-check-item i {
            color: var(--accent);
            font-size: 15px;
            flex-shrink: 0;
        }

        /* ===== Infinite 3D Spiral / Tornado Gallery ===== */
        .infinite-spiral-wrap {
            position: relative;
            width: 100%;
            height: 400px;
            overflow: hidden;
            -webkit-mask-image: linear-gradient(to bottom, transparent 0%, black 2%, black 98%, transparent 100%);
            mask-image: linear-gradient(to bottom, transparent 0%, black 2%, black 98%, transparent 100%);
        }

        .infinite-spiral {
            isolation: isolate;
            width: 100%;
            height: 100%;
            min-height: 360px;
            position: relative;
            overflow: hidden;
            perspective: 1000px;
            user-select: none;
        }

        .infinite-spiral__stage {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .infinite-spiral__item {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 155px;
            height: 205px;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.55);
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16);
            background: var(--light-bg);
            will-change: transform, opacity, filter;
            transform-origin: center center;
            cursor: pointer;
        }

        .infinite-spiral__item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            pointer-events: none;
        }

        .infinite-spiral__item:hover {
            filter: none !important;
            opacity: 1 !important;
            z-index: 200 !important;
            box-shadow: 0 24px 55px rgba(15, 23, 42, 0.28);
        }

        @media (max-width: 1024px) {
            .infinite-spiral-wrap {
                height: 480px;
            }

            .infinite-spiral__item {
                width: 135px;
                height: 180px;
            }
        }

        @media (max-width: 640px) {
            .infinite-spiral-wrap {
                height: 400px;
            }

            .infinite-spiral__item {
                width: 115px;
                height: 152px;
                border-radius: 12px;
            }
        }

        /* ===== Stats Strip (Grid <= 4, Auto-Slider > 4) ===== */
        .about-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .about-stats-slider-wrap {
            position: relative;
        }

        .about-stats-viewport {
            overflow: hidden;
            width: 100%;
            padding: 6px 0;
        }

        .about-stats-track {
            display: flex;
            gap: 20px;
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .about-stats-track .about-stat-card {
            flex: 0 0 calc((100% - 60px) / 4);
            min-width: 0;
        }

        .about-stats-nav {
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

        .about-stats-nav:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .about-stats-nav.prev {
            left: -16px;
        }

        .about-stats-nav.next {
            right: -16px;
        }

        body.dark-mode .about-stats-nav {
            background: var(--dark-alt);
            color: #fff;
        }

        @media (max-width: 1024px) {

            .about-stats-track .about-stat-card,
            .about-stats-track .about-commit-card,
            .about-stats-track .about-why-card {
                flex: 0 0 calc((100% - 20px) / 2);
            }

            .about-stats-nav.prev {
                left: 6px;
            }

            .about-stats-nav.next {
                right: 6px;
            }
        }

        @media (max-width: 640px) {

            .about-stats-track .about-stat-card,
            .about-stats-track .about-commit-card,
            .about-stats-track .about-why-card {
                flex: 0 0 100%;
            }
        }

        .about-stats-track.cols-3 .about-commit-card {
            flex: 0 0 calc((100% - 40px) / 3);
            min-width: 0;
        }

        .about-stats-track.cols-4 .about-why-card {
            flex: 0 0 calc((100% - 60px) / 4);
            min-width: 0;
        }

        .about-stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 28px 20px;
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .about-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            opacity: 0;
            transition: var(--transition);
        }

        .about-stat-card:nth-child(4n+1)::before {
            background: linear-gradient(90deg, #f97316, #f59e0b);
        }

        .about-stat-card:nth-child(4n+2)::before {
            background: linear-gradient(90deg, #06b6d4, #0891b2);
        }

        .about-stat-card:nth-child(4n+3)::before {
            background: linear-gradient(90deg, #8b5cf6, #7c3aed);
        }

        .about-stat-card:nth-child(4n+4)::before {
            background: linear-gradient(90deg, #22c55e, #84cc16);
        }

        .about-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: transparent;
        }

        .about-stat-card:hover::before {
            opacity: 1;
        }

        .about-stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .about-stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        /* ===== Commitment Cards ===== */
        .about-commit-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .about-commit-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            overflow: hidden;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .about-commit-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
            border-color: var(--accent);
        }

        .about-commit-media {
            position: relative;
            height: 200px;
            overflow: hidden;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .about-commit-media.teal-bg {
            background: linear-gradient(135deg, #0891b2 0%, #0f172a 100%);
        }

        .about-commit-media.green-bg {
            background: linear-gradient(135deg, #15803d 0%, #0f172a 100%);
        }

        .about-commit-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
            position: relative;
            z-index: 2;
        }

        .about-commit-card:hover .about-commit-media img {
            transform: scale(1.06);
        }

        .about-commit-fallback {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.22);
            font-size: 62px;
            z-index: 1;
        }

        .about-commit-body {
            padding: 26px 24px 28px;
            flex: 1;
        }

        .about-commit-body h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 10px;
        }

        .about-commit-body p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.75;
            margin: 0;
        }

        /* ===== Mission & Vision ===== */
        .about-mv-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .about-mv-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 36px 32px;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }

        .about-mv-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .about-mv-card.vision {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            border-color: transparent;
        }

        .about-mv-card.vision h3 {
            color: #ffffff;
        }

        .about-mv-card.vision p {
            color: rgba(255, 255, 255, 0.78);
        }

        .about-mv-card.mission::before {
            background: linear-gradient(90deg, #f97316, #f59e0b);
        }

        .about-mv-card.vision::before {
            background: linear-gradient(90deg, #06b6d4, #8b5cf6);
        }

        .about-mv-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .about-mv-icon {
            width: 54px;
            height: 54px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
            margin-bottom: 20px;
        }

        .about-mv-card.mission .about-mv-icon {
            background: linear-gradient(135deg, #f97316, #f59e0b);
            box-shadow: 0 6px 18px rgba(249, 115, 22, 0.28);
        }

        .about-mv-card.vision .about-mv-icon {
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            box-shadow: 0 6px 18px rgba(6, 182, 212, 0.28);
        }

        .about-mv-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 12px;
        }

        .about-mv-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.85;
            margin: 0;
        }

        /* ===== Why Choose Us ===== */
        .about-why-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .about-why-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 30px 22px;
            text-align: center;
            transition: var(--transition);
        }

        .about-why-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: var(--accent);
        }

        .about-why-icon {
            width: 58px;
            height: 58px;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            font-size: 22px;
            color: #fff;
            overflow: hidden;
        }

        .about-why-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .about-why-card:nth-child(4n+1) .about-why-icon {
            background: linear-gradient(135deg, #f97316, #f59e0b);
            box-shadow: 0 6px 16px rgba(249, 115, 22, 0.25);
        }

        .about-why-card:nth-child(4n+2) .about-why-icon {
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            box-shadow: 0 6px 16px rgba(6, 182, 212, 0.25);
        }

        .about-why-card:nth-child(4n+3) .about-why-icon {
            background: linear-gradient(135deg, #8b5cf6, #f43f5e);
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.25);
        }

        .about-why-card:nth-child(4n+4) .about-why-icon {
            background: linear-gradient(135deg, #22c55e, #84cc16);
            box-shadow: 0 6px 16px rgba(34, 197, 94, 0.25);
        }

        .about-why-card h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 8px;
        }

        .about-why-card p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.7;
            margin: 0;
        }

        /* ===== Closing CTA Banner ===== */
        .about-cta-box {
            position: relative;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #0f172a 100%);
            border-radius: var(--radius-2xl);
            padding: 56px 32px;
            text-align: center;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .about-cta-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.14) 0%, transparent 70%);
            border-radius: 50%;
        }

        .about-cta-box::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -10%;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.12) 0%, transparent 70%);
            border-radius: 50%;
        }

        .about-cta-box h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 14px;
            position: relative;
            z-index: 2;
        }

        .about-cta-box p {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.78);
            line-height: 1.8;
            max-width: 650px;
            margin: 0 auto 28px;
            position: relative;
            z-index: 2;
        }

        .about-cta-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
        }

        /* ===== Responsive ===== */
        @media (max-width: 1024px) {
            .about-overview-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .about-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .about-commit-grid {
                grid-template-columns: 1fr;
            }

            .about-why-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .page-breadcrumb-bar {
                padding: 14px 0;
            }

            .page-breadcrumb-title {
                font-size: 20px;
            }

            .page-breadcrumb-inner {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .about-heading {
                font-size: 28px;
            }

            .about-checklist {
                grid-template-columns: 1fr;
            }

            .about-stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 14px;
            }

            .about-mv-grid {
                grid-template-columns: 1fr;
            }

            .about-why-grid {
                grid-template-columns: 1fr;
            }

            .about-cta-box {
                padding: 40px 20px;
            }

            .about-cta-box h2 {
                font-size: 26px;
            }
        }
    </style>
@endsection

@section('content')

    <!-- Central Base Breadcrumb -->
    @include('site.partials.breadcrumb', [
        'title' => __t('about_page.heading', 'About Us'),
        'subtitle' => __t(
            'about_page.breadcrumb_subtitle',
            'Building excellence through quality knitwear manufacturing, innovation, and ethical compliance.'),
        'image' => 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=1600&auto=format&fit=crop',
    ])

    @php
        $overview = $about->overview ?? [];
        $statsList = $about->stats ?? [];
        $commitments = $about->commitments ?? [];
        $missionVision = $about->mission_vision ?? [];
        $whyChooseUs = $about->why_choose_us ?? [];
        $closingCta = $about->closing_cta ?? [];
    @endphp

    <!-- 1. Company Overview (Who We Are) -->
    @php
        $highlightsList = $overview['highlights'] ?? [];
        if (empty($highlightsList) || !is_array($highlightsList)) {
            $highlightsList = [
                __t('about_page.check_1', 'Organic & Sustainable Knitwear'),
                __t('about_page.check_2', 'Strict International Compliance'),
                __t('about_page.check_3', 'Modern In-House Production'),
                __t('about_page.check_4', 'On-Time Global Export Delivery'),
            ];
        }
    @endphp
    <section class="section">
        <div class="about-container">
            <div class="about-overview-grid">
                <div>
                    <div class="about-eyebrow">
                        <i class="fa-solid fa-industry"></i>
                        {{ $overview['section_heading'] ?? __t('about_page.section_heading', 'Who We Are') }}
                    </div>
                    <h2 class="about-heading">
                        {{ $overview['who_heading'] ?? __t('about_page.who_heading', 'Welcome to TexEurop') }}
                    </h2>
                    @if (!empty($overview['who_text_1']))
                        <p class="about-lead">{!! nl2br(e($overview['who_text_1'])) !!}</p>
                    @else
                        <p class="about-lead">
                            {{ __t('about_page.who_text_1', 'TexEurop specialises in manufacturing organic cotton and fast fashion knitwear for global brands, independent boutiques and specialist retailers.') }}
                        </p>
                        <p class="about-lead">
                            {{ __t('about_page.who_text_2', 'We believe in combining modern technology, skilled professionals, and efficient production processes to deliver quality products and reliable manufacturing solutions to our customers.') }}
                        </p>
                    @endif

                    @if (!empty($overview['who_text_2']))
                        <p class="about-lead">{{ $overview['who_text_2'] }}</p>
                    @endif

                    <div class="about-checklist">
                        @foreach ($highlightsList as $highlight)
                            <div class="about-check-item">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>{{ $highlight }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                @php
                    $overviewImages = $overview['overview_images'] ?? [];
                    $overviewImages = is_array($overviewImages) ? array_values(array_filter($overviewImages)) : [];
                    if (empty($overviewImages)) {
                        $overviewImages = [
                            'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=700&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1441986300917-64674bd600d8?q=80&w=700&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?q=80&w=700&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1520006403909-838d6b92c22e?q=80&w=800&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1612423284934-2850a4ea6b0f?q=80&w=800&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?q=80&w=700&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=700&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1567401893414-76b7b1e5a7a5?q=80&w=700&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?q=80&w=700&auto=format&fit=crop',
                            'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?q=80&w=700&auto=format&fit=crop',
                        ];
                    }
                    $spiralSourceCount = count($overviewImages);
                    $spiralTotal = max(10, $spiralSourceCount);
                @endphp
                <div class="infinite-spiral-wrap">
                    <div class="infinite-spiral" id="aboutInfiniteSpiral">
                        <div class="infinite-spiral__stage" role="list" aria-label="Infinite spiral gallery">
                            @for ($i = 0; $i < $spiralTotal; $i++)
                                @php
                                    $imagePath = $overviewImages[$i % $spiralSourceCount];
                                    $imageUrl = Str::startsWith($imagePath, ['http://', 'https://'])
                                        ? $imagePath
                                        : asset('storage/' . $imagePath);
                                @endphp
                                <div class="infinite-spiral__item" role="listitem"
                                    aria-label="{{ $overview['who_heading'] ?? 'TexEurop' }} {{ $i + 1 }}">
                                    <img src="{{ $imageUrl }}"
                                        alt="{{ $overview['who_heading'] ?? 'TexEurop' }} {{ $i + 1 }}"
                                        loading="lazy">
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Factory Key Facts Strip -->
    @php
        if (empty($statsList) || !is_array($statsList)) {
            $statsList = [
                [
                    'value' => __t('about_page.stat_1_value', '30+'),
                    'label' => __t('about_page.stat_1_label', 'Years of Experience'),
                ],
                [
                    'value' => __t('about_page.stat_2_value', '2,500+'),
                    'label' => __t('about_page.stat_2_label', 'Skilled Workforce'),
                ],
                [
                    'value' => __t('about_page.stat_3_value', '1M+'),
                    'label' => __t('about_page.stat_3_label', 'Monthly Capacity (Pcs)'),
                ],
                [
                    'value' => __t('about_page.stat_4_value', '20+'),
                    'label' => __t('about_page.stat_4_label', 'Export Countries'),
                ],
            ];
        }
        $isStatsSlider = count($statsList) > 4;
    @endphp
    <section class="section section-bg" style="padding: 56px 0;">
        <div class="about-container">
            <div class="section-header" style="margin-bottom: 36px;">
                <div class="section-label">{{ __t('about_page.stats_label', 'Key Facts') }}</div>
                <h2 class="section-title">{{ __t('about_page.stats_heading', 'TexEurop at a Glance') }}</h2>
            </div>
            @if ($isStatsSlider)
                <div class="about-stats-slider-wrap" id="aboutStatsSlider">
                    <button type="button" class="about-stats-nav prev" id="aboutStatsPrev" aria-label="Previous stats">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="about-stats-viewport">
                        <div class="about-stats-track" id="aboutStatsTrack">
                            @foreach ($statsList as $statItem)
                                <div class="about-stat-card">
                                    <div class="about-stat-num">{{ $statItem['value'] ?? '' }}</div>
                                    <div class="about-stat-label">{{ $statItem['label'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="about-stats-nav next" id="aboutStatsNext" aria-label="Next stats">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            @else
                <div class="about-stats-grid">
                    @foreach ($statsList as $statItem)
                        <div class="about-stat-card">
                            <div class="about-stat-num">{{ $statItem['value'] ?? '' }}</div>
                            <div class="about-stat-label">{{ $statItem['label'] ?? '' }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 3. Our Core Commitments -->
    @php
        $commitmentCardsList = $commitments['cards'] ?? [];
        if (empty($commitmentCardsList) || !is_array($commitmentCardsList)) {
            $commitmentCardsList = [
                [
                    'title' => __t('about_page.compliance_heading', 'Compliance'),
                    'text' => __t(
                        'about_page.compliance_text',
                        'Our factory maintains full compliance with international laws, Human Rights, Social Compliance, Technical Compliance, C-TPAT, Labor Law and other rules and instructions from concerned authorities.',
                    ),
                    'image' => null,
                ],
                [
                    'title' => __t('about_page.employee_heading', 'Employee & Social Commitment'),
                    'text' => __t(
                        'about_page.employee_text',
                        'As an organisation, our strength is focused on our employees and the development of their skills, enabling us to offer the best products and services to our customers. Through sponsorship, we also support local, regional and national sports and charity activities.',
                    ),
                    'image' => null,
                ],
                [
                    'title' => __t('about_page.sustainable_heading', 'Sustainable Development'),
                    'text' => __t(
                        'about_page.sustainable_text',
                        'Since the beginning, we have always strived to provide the best quality products to our customers that are sourced and manufactured ethically. We continuously work towards reducing plastic consumption and improving sustainability. Our facilities maintain OEKO-TEX and other compliance standards, with a focus on energy conservation, waste management and a safe working environment.',
                    ),
                    'image' => null,
                ],
            ];
        }
        $commitmentBgClasses = ['', 'teal-bg', 'green-bg'];
        $commitmentFallbackIcons = ['fa-shield-halved', 'fa-people-group', 'fa-leaf'];
    @endphp
    <section class="section">
        <div class="about-container">
            <div class="section-header">
                <div class="section-label">
                    {{ $commitments['label'] ?? __t('about_page.commitment_label', 'Our Standards') }}</div>
                <h2 class="section-title">
                    {{ $commitments['heading'] ?? __t('about_page.commitment_heading', 'Our Core Commitments') }}</h2>
                <p class="section-subtitle">
                    {{ $commitments['subtitle'] ?? __t('about_page.commitment_subtitle', 'The company has specialised in manufacturing organic cotton and fast fashion knitwear for global brands, independent boutiques and specialist retailers.') }}
                </p>
            </div>

            @if (count($commitmentCardsList) > 3)
                <div class="about-stats-slider-wrap" id="aboutCommitSlider">
                    <button type="button" class="about-stats-nav prev" id="aboutCommitPrev"
                        aria-label="Previous commitments">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="about-stats-viewport">
                        <div class="about-stats-track cols-3" id="aboutCommitTrack">
                            @foreach ($commitmentCardsList as $index => $commitmentCard)
                                <div class="about-commit-card">
                                    <div
                                        class="about-commit-media {{ $commitmentBgClasses[$index % count($commitmentBgClasses)] }}">
                                        <div class="about-commit-fallback">
                                            <i
                                                class="fa-solid {{ $commitmentFallbackIcons[$index % count($commitmentFallbackIcons)] }}"></i>
                                        </div>
                                        @if (!empty($commitmentCard['image']))
                                            <img src="{{ asset('storage/' . $commitmentCard['image']) }}"
                                                alt="{{ $commitmentCard['title'] ?? '' }}"
                                                onerror="this.style.display='none'">
                                        @endif
                                    </div>
                                    <div class="about-commit-body">
                                        <h3>{{ $commitmentCard['title'] ?? '' }}</h3>
                                        <p>{{ $commitmentCard['text'] ?? '' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="about-stats-nav next" id="aboutCommitNext" aria-label="Next commitments">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            @else
                <div class="about-commit-grid">
                    @foreach ($commitmentCardsList as $index => $commitmentCard)
                        <div class="about-commit-card">
                            <div
                                class="about-commit-media {{ $commitmentBgClasses[$index % count($commitmentBgClasses)] }}">
                                <div class="about-commit-fallback">
                                    <i
                                        class="fa-solid {{ $commitmentFallbackIcons[$index % count($commitmentFallbackIcons)] }}"></i>
                                </div>
                                @if (!empty($commitmentCard['image']))
                                    <img src="{{ asset('storage/' . $commitmentCard['image']) }}"
                                        alt="{{ $commitmentCard['title'] ?? '' }}" onerror="this.style.display='none'">
                                @endif
                            </div>
                            <div class="about-commit-body">
                                <h3>{{ $commitmentCard['title'] ?? '' }}</h3>
                                <p>{{ $commitmentCard['text'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 4. Mission & Vision -->
    <section class="section section-bg">
        <div class="about-container">
            <div class="section-header" style="margin-bottom: 40px;">
                <div class="section-label">{{ $missionVision['label'] ?? __t('about_page.mv_label', 'Our Direction') }}</div>
                <h2 class="section-title">{{ $missionVision['section_heading'] ?? __t('about_page.mv_heading', 'Mission & Vision') }}</h2>
            </div>
            <div class="about-mv-grid">
                <div class="about-mv-card mission">
                    <div class="about-mv-icon"><i class="fa-solid fa-bullseye"></i></div>
                    <h3>{{ $missionVision['mission_heading'] ?? __t('about_page.mission_heading', 'Our Mission') }}</h3>
                    <p>{{ $missionVision['mission_text'] ?? __t('about_page.mission_text', 'Our mission is to provide high-quality knitwear and reliable manufacturing solutions while maintaining professional standards, operational efficiency, and customer satisfaction.') }}
                    </p>
                </div>

                <div class="about-mv-card vision">
                    <div class="about-mv-icon"><i class="fa-solid fa-eye"></i></div>
                    <h3>{{ $missionVision['vision_heading'] ?? __t('about_page.vision_heading', 'Our Vision') }}</h3>
                    <p>{{ $missionVision['vision_text'] ?? __t('about_page.vision_text', 'Our vision is to become a trusted name in the global knitwear manufacturing industry through innovation, sustainable practices, product excellence, and lasting customer relationships.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Why Choose Us -->
    @php
        $whyCardsList = $whyChooseUs['cards'] ?? [];
        if (empty($whyCardsList) || !is_array($whyCardsList)) {
            $whyCardsList = [
                [
                    'icon' => 'fa-medal',
                    'title' => __t('about_page.quality_heading', 'Quality Commitment'),
                    'text' => __t(
                        'about_page.quality_text',
                        'We prioritize quality and consistency in every aspect of our operations.',
                    ),
                ],
                [
                    'icon' => 'fa-lightbulb',
                    'title' => __t('about_page.innovation_heading', 'Innovation'),
                    'text' => __t(
                        'about_page.innovation_text',
                        'We embrace modern ideas and technologies to improve our processes.',
                    ),
                ],
                [
                    'icon' => 'fa-users',
                    'title' => __t('about_page.team_heading', 'Skilled Team'),
                    'text' => __t(
                        'about_page.team_text',
                        'Our people are the foundation of our commitment to excellence.',
                    ),
                ],
                [
                    'icon' => 'fa-handshake',
                    'title' => __t('about_page.trust_heading', 'Customer Trust'),
                    'text' => __t(
                        'about_page.trust_text',
                        'We value lasting relationships built on trust, transparency, and reliability.',
                    ),
                ],
            ];
        }
    @endphp
    <section class="section">
        <div class="about-container">
            <div class="section-header">
                <div class="section-label">{{ $whyChooseUs['label'] ?? __t('about_page.why_label', 'Our Strengths') }}
                </div>
                <h2 class="section-title">
                    {{ $whyChooseUs['heading'] ?? __t('about_page.why_heading', 'Why Choose TexEurop') }}</h2>
                <p class="section-subtitle">
                    {{ $whyChooseUs['subtitle'] ?? __t('about_page.why_subtitle', 'We are dedicated to delivering value through quality, commitment, and continuous improvement.') }}
                </p>
            </div>

            @if (count($whyCardsList) > 4)
                <div class="about-stats-slider-wrap" id="aboutWhySlider">
                    <button type="button" class="about-stats-nav prev" id="aboutWhyPrev"
                        aria-label="Previous strengths">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="about-stats-viewport">
                        <div class="about-stats-track cols-4" id="aboutWhyTrack">
                            @foreach ($whyCardsList as $whyCard)
                                <div class="about-why-card">
                                    <div class="about-why-icon">
                                        @if (!empty($whyCard['icon_image']))
                                            <img src="{{ asset('storage/' . $whyCard['icon_image']) }}"
                                                alt="{{ $whyCard['title'] ?? '' }}">
                                        @else
                                            <i class="fa-solid {{ $whyCard['icon'] ?? 'fa-star' }}"></i>
                                        @endif
                                    </div>
                                    <h4>{{ $whyCard['title'] ?? '' }}</h4>
                                    <p>{{ $whyCard['text'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="about-stats-nav next" id="aboutWhyNext" aria-label="Next strengths">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            @else
                <div class="about-why-grid">
                    @foreach ($whyCardsList as $whyCard)
                        <div class="about-why-card">
                            <div class="about-why-icon">
                                @if (!empty($whyCard['icon_image']))
                                    <img src="{{ asset('storage/' . $whyCard['icon_image']) }}"
                                        alt="{{ $whyCard['title'] ?? '' }}">
                                @else
                                    <i class="fa-solid {{ $whyCard['icon'] ?? 'fa-star' }}"></i>
                                @endif
                            </div>
                            <h4>{{ $whyCard['title'] ?? '' }}</h4>
                            <p>{{ $whyCard['text'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- 6. Closing CTA Section -->
    <section class="section" style="padding-top: 0;">
        <div class="about-container">
            <div class="about-cta-box">
                <h2>{{ $closingCta['heading'] ?? __t('about_page.closing_heading', 'Growing Together with Excellence') }}
                </h2>
                <p>{{ $closingCta['text'] ?? __t('about_page.closing_text', 'At TexEurop, we look forward to building meaningful partnerships and creating a better future through quality, innovation, sustainability, and dedication.') }}
                </p>
                <div class="about-cta-actions">
                    <a href="{{ url(!empty($closingCta['cta_button_link']) ? $closingCta['cta_button_link'] : '/contact') }}"
                        class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-paper-plane"></i>
                        {{ !empty($closingCta['cta_button_text']) ? $closingCta['cta_button_text'] : __t('nav.get_quote', 'Get a Quote') }}
                    </a>
                    <a href="{{ url(!empty($closingCta['view_catalog_link']) ? $closingCta['view_catalog_link'] : '/catalog') }}"
                        class="btn btn-outline-light btn-lg">
                        <i class="fa-solid fa-shirt"></i>
                        {{ !empty($closingCta['view_catalog_text']) ? $closingCta['view_catalog_text'] : __t('about_page.view_catalog', 'View Product Catalog') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const spiral = document.getElementById('aboutInfiniteSpiral');
            if (!spiral) return;

            const items = Array.from(spiral.querySelectorAll('.infinite-spiral__item'));
            const count = items.length;
            if (count === 0) return;

            let progress = 0;
            let paused = false;
            let lastTime = performance.now();
            const speed = 0.045; // full vertical cycles per second
            const turns = 1.6; // number of tornado/helix turns from top to bottom

            function render(now) {
                const dt = Math.min((now - lastTime) / 1000, 0.05);
                lastTime = now;

                if (!paused) {
                    progress = (progress + speed * dt) % 1;
                }

                const rect = spiral.getBoundingClientRect();
                const radiusX = Math.max(70, Math.min(rect.width * 0.28, 130));
                const travelY = rect.height + 240;

                for (let i = 0; i < count; i++) {
                    // t goes 0 (top) -> 1 (bottom) seamlessly
                    const t = (i / count + progress) % 1;
                    const angle = t * turns * Math.PI * 2;

                    // 3D helix coordinates
                    const x = Math.sin(angle) * radiusX;
                    const y = (t - 0.5) * travelY;
                    const depth = (Math.cos(angle) + 1) / 2; // 0 = back, 1 = front

                    // Scale larger in front, smaller in back
                    const scale = 0.68 + depth * 0.52;

                    // Subtle edge fade only right at top and bottom edges
                    let edgeFade = 1;
                    if (t < 0.04) edgeFade = t / 0.04;
                    else if (t > 0.96) edgeFade = (1 - t) / 0.04;
                    const opacity = Math.max(0, Math.min(1, edgeFade * (0.78 + depth * 0.22)));

                    // Light depth-of-field blur (crisp in front, gentle blur in back)
                    const blurPx = (1 - depth) * 1.6;
                    const zIndex = Math.round(depth * 100);

                    const el = items[i];
                    el.style.transform =
                        'translate(-50%, -50%) translate3d(' +
                        x.toFixed(2) + 'px, ' +
                        y.toFixed(2) + 'px, 0px) scale(' +
                        scale.toFixed(3) + ')';
                    el.style.opacity = opacity.toFixed(3);
                    el.style.visibility = opacity < 0.02 ? 'hidden' : 'visible';
                    el.style.filter = blurPx < 0.25 ? 'none' : 'blur(' + blurPx.toFixed(1) + 'px)';
                    el.style.zIndex = zIndex;
                }

                requestAnimationFrame(render);
            }

            spiral.addEventListener('mouseenter', function() {
                paused = true;
            });
            spiral.addEventListener('mouseleave', function() {
                paused = false;
            });

            requestAnimationFrame(render);
        });

        // Shared Auto-Sliding Carousel Helper
        function initAboutCarousel(wrapId, trackId, prevId, nextId, cardSelector, desktopVisible, intervalMs) {
            const wrap = document.getElementById(wrapId);
            const track = document.getElementById(trackId);
            const prevBtn = document.getElementById(prevId);
            const nextBtn = document.getElementById(nextId);
            if (!wrap || !track) return;

            const cards = track.querySelectorAll(cardSelector);
            if (cards.length <= desktopVisible) return;

            let index = 0;
            let timer = null;
            const gap = 20;

            function visibleCount() {
                if (window.innerWidth <= 640) return 1;
                if (window.innerWidth <= 1024) return 2;
                return desktopVisible;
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
                }, intervalMs);
            }

            function stop() {
                if (timer) clearInterval(timer);
            }

            if (prevBtn) prevBtn.addEventListener('click', function() {
                index--;
                updateSlide();
                start();
            });
            if (nextBtn) nextBtn.addEventListener('click', function() {
                index++;
                updateSlide();
                start();
            });
            wrap.addEventListener('mouseenter', stop);
            wrap.addEventListener('mouseleave', start);
            window.addEventListener('resize', updateSlide);

            updateSlide();
            start();
        }

        document.addEventListener('DOMContentLoaded', function() {
            initAboutCarousel('aboutStatsSlider', 'aboutStatsTrack', 'aboutStatsPrev', 'aboutStatsNext',
                '.about-stat-card', 4, 3500);
            initAboutCarousel('aboutCommitSlider', 'aboutCommitTrack', 'aboutCommitPrev', 'aboutCommitNext',
                '.about-commit-card', 3, 4000);
            initAboutCarousel('aboutWhySlider', 'aboutWhyTrack', 'aboutWhyPrev', 'aboutWhyNext', '.about-why-card',
                4, 3800);
        });
    </script>

@endsection

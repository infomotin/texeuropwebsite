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
            font-family: var(--font-main);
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
            font-family: var(--font-main);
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
            gap: 28px;
            align-items: stretch;
        }

        .about-mv-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-2xl);
            padding: 44px 40px;
            position: relative;
            overflow: hidden;
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
        }

        .about-mv-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            z-index: 2;
        }

        .about-mv-card::after {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .about-mv-card.mission::before {
            background: linear-gradient(90deg, #f97316, #f59e0b);
        }

        .about-mv-card.mission::after {
            background: radial-gradient(circle, rgba(249, 115, 22, 0.12) 0%, transparent 70%);
        }

        .about-mv-card.vision {
            background: linear-gradient(135deg, #0f172a 0%, #162e4c 55%, #1e3a5f 100%);
            border-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 18px 42px rgba(15, 23, 42, 0.2);
        }

        .about-mv-card.vision::before {
            background: linear-gradient(90deg, #06b6d4, #8b5cf6);
        }

        .about-mv-card.vision::after {
            background: radial-gradient(circle, rgba(6, 182, 212, 0.2) 0%, transparent 70%);
        }

        .about-mv-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 22px 48px rgba(15, 23, 42, 0.14);
        }

        .about-mv-card.vision:hover {
            box-shadow: 0 24px 52px rgba(15, 23, 42, 0.3);
        }

        .about-mv-watermark {
            position: absolute;
            right: 22px;
            bottom: 12px;
            font-size: 118px;
            line-height: 1;
            pointer-events: none;
            z-index: 0;
            transition: transform 0.4s ease;
        }

        .about-mv-card.mission .about-mv-watermark {
            color: rgba(249, 115, 22, 0.06);
        }

        .about-mv-card.vision .about-mv-watermark {
            color: rgba(255, 255, 255, 0.05);
        }

        .about-mv-card:hover .about-mv-watermark {
            transform: scale(1.06) rotate(-4deg);
        }

        .about-mv-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 26px;
            position: relative;
            z-index: 1;
        }

        .about-mv-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
            transition: transform 0.3s ease;
        }

        .about-mv-card:hover .about-mv-icon {
            transform: scale(1.08);
        }

        .about-mv-card.mission .about-mv-icon {
            background: linear-gradient(135deg, #f97316, #f59e0b);
            box-shadow: 0 10px 24px rgba(249, 115, 22, 0.32);
        }

        .about-mv-card.vision .about-mv-icon {
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            box-shadow: 0 10px 24px rgba(6, 182, 212, 0.32);
        }

        .about-mv-card h3 {
            font-family: var(--font-main);
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 16px;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .about-mv-card h3::before {
            content: '';
            width: 28px;
            height: 3px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .about-mv-card.mission h3::before {
            background: linear-gradient(90deg, #f97316, #f59e0b);
        }

        .about-mv-card.vision h3 {
            color: #ffffff;
        }

        .about-mv-card.vision h3::before {
            background: linear-gradient(90deg, #06b6d4, #8b5cf6);
        }

        .about-mv-card p {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.9;
            margin: 0;
            position: relative;
            z-index: 1;
        }

        .about-mv-card.vision p {
            color: rgba(255, 255, 255, 0.8);
        }

        body.dark-mode .about-mv-card.mission {
            background: var(--dark-alt);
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
            font-family: var(--font-main);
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

    @if (!$about)
        <section class="section">
            <div class="about-container" style="text-align: center; padding: 80px 24px;">
                <i class="fa-solid fa-folder-open" style="font-size: 48px; color: var(--text-light); margin-bottom: 16px; display: block;"></i>
                <h2 style="font-size: 24px; font-weight: 700; color: var(--primary); margin: 0 0 8px;">No Data Found</h2>
                <p style="font-size: 14px; color: var(--text-muted); margin: 0;">About Us page content is not available right now.</p>
            </div>
        </section>
    @else
        @php
            $overview = $about->overview ?? [];
            $statsData = $about->stats ?? [];
            if (is_array($statsData) && array_key_exists('items', $statsData)) {
                $statsLabel = $statsData['label'] ?? null;
                $statsHeading = $statsData['heading'] ?? null;
                $statsList = is_array($statsData['items']) ? array_values($statsData['items']) : [];
            } else {
                $statsLabel = null;
                $statsHeading = null;
                $statsList = is_array($statsData) ? array_values($statsData) : [];
            }
            $commitments = $about->commitments ?? [];
            $commitmentCardsList = is_array($commitments['cards'] ?? null) ? array_values($commitments['cards']) : [];
            $missionVision = $about->mission_vision ?? [];
            $whyChooseUs = $about->why_choose_us ?? [];
            $whyCardsList = is_array($whyChooseUs['cards'] ?? null) ? array_values($whyChooseUs['cards']) : [];
            $closingCta = $about->closing_cta ?? [];

            $highlightsList = is_array($overview['highlights'] ?? null) ? array_values(array_filter($overview['highlights'])) : [];
            $overviewImages = is_array($overview['overview_images'] ?? null) ? array_values(array_filter($overview['overview_images'])) : [];
            $commitmentBgClasses = ['', 'teal-bg', 'green-bg'];
            $commitmentFallbackIcons = ['fa-shield-halved', 'fa-people-group', 'fa-leaf'];
        @endphp

        <!-- 1. Company Overview (Who We Are) -->
        @if (!empty($overview['section_heading']) || !empty($overview['who_heading']) || !empty($overview['who_text_1']) || !empty($overview['who_text_2']) || count($highlightsList) > 0 || count($overviewImages) > 0)
            <section class="section">
                <div class="about-container">
                    <div class="about-overview-grid" @if (count($overviewImages) === 0) style="grid-template-columns: 1fr;" @endif>
                        <div>
                            @if (!empty($overview['section_heading']))
                                <div class="about-eyebrow">
                                    <i class="fa-solid fa-industry"></i>
                                    {{ $overview['section_heading'] }}
                                </div>
                            @endif
                            @if (!empty($overview['who_heading']))
                                <h2 class="about-heading">{{ $overview['who_heading'] }}</h2>
                            @endif
                            @if (!empty($overview['who_text_1']))
                                <p class="about-lead">{!! nl2br(e($overview['who_text_1'])) !!}</p>
                            @endif
                            @if (!empty($overview['who_text_2']))
                                <p class="about-lead">{!! nl2br(e($overview['who_text_2'])) !!}</p>
                            @endif
                            @if (count($highlightsList) > 0)
                                <div class="about-checklist">
                                    @foreach ($highlightsList as $highlight)
                                        <div class="about-check-item">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>{{ $highlight }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        @if (count($overviewImages) > 0)
                            @php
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
                                                aria-label="{{ $overview['who_heading'] ?? '' }} {{ $i + 1 }}">
                                                <img src="{{ $imageUrl }}"
                                                    alt="{{ $overview['who_heading'] ?? '' }} {{ $i + 1 }}"
                                                    loading="lazy">
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        <!-- 2. Factory Key Facts Strip -->
        @if (count($statsList) > 0)
            <section class="section section-bg" style="padding: 56px 0;">
                <div class="about-container">
                    <div class="section-header" style="margin-bottom: 36px;">
                        <div class="section-label">{{ !empty($statsLabel) ? $statsLabel : __t('about_page.stats_label', 'Key Facts') }}</div>
                        <h2 class="section-title">{{ !empty($statsHeading) ? $statsHeading : __t('about_page.stats_heading', 'TEXEUROP (BD) at a Glance') }}</h2>
                    </div>
                    @if (count($statsList) > 4)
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
        @endif

        <!-- 3. Our Core Commitments -->
        @if (!empty($commitments['label']) || !empty($commitments['heading']) || !empty($commitments['subtitle']) || count($commitmentCardsList) > 0)
            <section class="section">
                <div class="about-container">
                    @if (!empty($commitments['label']) || !empty($commitments['heading']) || !empty($commitments['subtitle']))
                        <div class="section-header">
                            @if (!empty($commitments['label']))
                                <div class="section-label">{{ $commitments['label'] }}</div>
                            @endif
                            @if (!empty($commitments['heading']))
                                <h2 class="section-title">{{ $commitments['heading'] }}</h2>
                            @endif
                            @if (!empty($commitments['subtitle']))
                                <p class="section-subtitle">{{ $commitments['subtitle'] }}</p>
                            @endif
                        </div>
                    @endif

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
                                            <div class="about-commit-media {{ $commitmentBgClasses[$index % count($commitmentBgClasses)] }}">
                                                <div class="about-commit-fallback">
                                                    <i class="fa-solid {{ $commitmentFallbackIcons[$index % count($commitmentFallbackIcons)] }}"></i>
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
                    @elseif (count($commitmentCardsList) > 0)
                        <div class="about-commit-grid">
                            @foreach ($commitmentCardsList as $index => $commitmentCard)
                                <div class="about-commit-card">
                                    <div class="about-commit-media {{ $commitmentBgClasses[$index % count($commitmentBgClasses)] }}">
                                        <div class="about-commit-fallback">
                                            <i class="fa-solid {{ $commitmentFallbackIcons[$index % count($commitmentFallbackIcons)] }}"></i>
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
                    @endif
                </div>
            </section>
        @endif

        <!-- 4. Mission & Vision -->
        @if (!empty($missionVision['mission_heading']) || !empty($missionVision['mission_text']) || !empty($missionVision['vision_heading']) || !empty($missionVision['vision_text']))
            <section class="section section-bg">
                <div class="about-container">
                    <div class="section-header" style="margin-bottom: 40px;">
                        <div class="section-label">{{ $missionVision['label'] ?? __t('about_page.mv_label', 'Our Direction') }}</div>
                        <h2 class="section-title">{{ $missionVision['section_heading'] ?? __t('about_page.mv_heading', 'Mission & Vision') }}</h2>
                    </div>
                    <div class="about-mv-grid">
                        @if (!empty($missionVision['mission_heading']) || !empty($missionVision['mission_text']))
                            <div class="about-mv-card mission">
                                <i class="fa-solid fa-bullseye about-mv-watermark" aria-hidden="true"></i>
                                <div class="about-mv-top">
                                    <div class="about-mv-icon"><i class="fa-solid fa-bullseye"></i></div>
                                </div>
                                <h3>{{ $missionVision['mission_heading'] ?? '' }}</h3>
                                <p>{{ $missionVision['mission_text'] ?? '' }}</p>
                            </div>
                        @endif

                        @if (!empty($missionVision['vision_heading']) || !empty($missionVision['vision_text']))
                            <div class="about-mv-card vision">
                                <i class="fa-solid fa-eye about-mv-watermark" aria-hidden="true"></i>
                                <div class="about-mv-top">
                                    <div class="about-mv-icon"><i class="fa-solid fa-eye"></i></div>
                                </div>
                                <h3>{{ $missionVision['vision_heading'] ?? '' }}</h3>
                                <p>{{ $missionVision['vision_text'] ?? '' }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        <!-- 5. Why Choose Us -->
        @if (!empty($whyChooseUs['label']) || !empty($whyChooseUs['heading']) || !empty($whyChooseUs['subtitle']) || count($whyCardsList) > 0)
            <section class="section">
                <div class="about-container">
                    @if (!empty($whyChooseUs['label']) || !empty($whyChooseUs['heading']) || !empty($whyChooseUs['subtitle']))
                        <div class="section-header">
                            @if (!empty($whyChooseUs['label']))
                                <div class="section-label">{{ $whyChooseUs['label'] }}</div>
                            @endif
                            @if (!empty($whyChooseUs['heading']))
                                <h2 class="section-title">{{ $whyChooseUs['heading'] }}</h2>
                            @endif
                            @if (!empty($whyChooseUs['subtitle']))
                                <p class="section-subtitle">{{ $whyChooseUs['subtitle'] }}</p>
                            @endif
                        </div>
                    @endif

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
                    @elseif (count($whyCardsList) > 0)
                        <div class="about-why-grid">
                            @foreach ($whyCardsList as $whyCard)
                                <div class="about-why-card">
                                    <div class="about-why-icon">
                                        @if (!empty($whyCard['icon_image']))
                                            <img src="{{ asset('storage/' . $whyCard['icon_image']) }}"
                                                alt="{{ $whyCard['title'] ?? '' }}">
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
        @endif

        <!-- 6. Closing CTA Section -->
        @if (!empty($closingCta['heading']) || !empty($closingCta['text']) || !empty($closingCta['cta_button_text']) || !empty($closingCta['view_catalog_text']))
            <section class="section" style="padding-top: 0;">
                <div class="about-container">
                    <div class="about-cta-box">
                        @if (!empty($closingCta['heading']))
                            <h2>{{ $closingCta['heading'] }}</h2>
                        @endif
                        @if (!empty($closingCta['text']))
                            <p>{{ $closingCta['text'] }}</p>
                        @endif
                        @if (!empty($closingCta['cta_button_text']) || !empty($closingCta['view_catalog_text']))
                            <div class="about-cta-actions">
                                @if (!empty($closingCta['cta_button_text']))
                                    <a href="{{ url($closingCta['cta_button_link'] ?: '/contact') }}"
                                        class="btn btn-primary btn-lg">
                                        <i class="fa-solid fa-paper-plane"></i> {{ $closingCta['cta_button_text'] }}
                                    </a>
                                @endif
                                @if (!empty($closingCta['view_catalog_text']))
                                    <a href="{{ url($closingCta['view_catalog_link'] ?: '/catalog') }}"
                                        class="btn btn-outline-light btn-lg">
                                        <i class="fa-solid fa-shirt"></i> {{ $closingCta['view_catalog_text'] }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif
    @endif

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

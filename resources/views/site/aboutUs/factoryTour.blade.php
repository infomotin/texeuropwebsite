@extends('layouts/site')

@section('title', __t('factory_tour.title', 'Factory Tour - TexEurop'))

@section('styles')
    <style>
        /* ===== Shared Container & Section Helpers ===== */
        .ft-container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .ft-eyebrow {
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

        .ft-heading {
            font-family: var(--font-main);
            font-size: 36px;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.25;
            margin: 0 0 14px;
        }

        .ft-lead {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.8;
            margin: 0 0 18px;
        }

        /* ===== 1. Intro & Virtual Tour Video Split ===== */
        .ft-intro-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 48px;
            align-items: center;
        }

        .ft-highlights {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 24px;
        }

        .ft-highlight-item {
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
            transition: var(--transition-fast);
        }

        .ft-highlight-item:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
        }

        .ft-highlight-item i {
            color: var(--accent);
            font-size: 15px;
            flex-shrink: 0;
        }

        .ft-video-card {
            position: relative;
            border-radius: var(--radius-2xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
            aspect-ratio: 16 / 10;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            cursor: pointer;
            group: true;
        }

        .ft-video-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ft-video-card:hover img {
            transform: scale(1.05);
        }

        .ft-video-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.15) 0%, rgba(15, 23, 42, 0.72) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            text-align: center;
        }

        .ft-play-btn {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            border: none;
            background: var(--accent);
            color: #fff;
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-left: 4px;
            cursor: pointer;
            box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.55);
            animation: ftPulse 2.2s infinite;
            transition: transform 0.25s ease;
        }

        .ft-video-card:hover .ft-play-btn {
            transform: scale(1.1);
        }

        @keyframes ftPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.55);
            }
            70% {
                box-shadow: 0 0 0 22px rgba(249, 115, 22, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(249, 115, 22, 0);
            }
        }

        .ft-video-caption {
            position: absolute;
            left: 22px;
            right: 22px;
            bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #fff;
            text-align: left;
        }

        .ft-video-caption strong {
            display: block;
            font-size: 16px;
            font-weight: 700;
        }

        .ft-video-caption span {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
        }

        .ft-duration-badge {
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(6px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: var(--radius-full);
            white-space: nowrap;
        }

        /* ===== 2. Key Facility Metrics Strip ===== */
        .ft-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .ft-stat-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 28px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
        }

        .ft-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            opacity: 0;
            transition: var(--transition);
        }

        .ft-stat-card:nth-child(4n+1)::before {
            background: linear-gradient(90deg, #f97316, #f59e0b);
        }

        .ft-stat-card:nth-child(4n+2)::before {
            background: linear-gradient(90deg, #06b6d4, #0891b2);
        }

        .ft-stat-card:nth-child(4n+3)::before {
            background: linear-gradient(90deg, #8b5cf6, #7c3aed);
        }

        .ft-stat-card:nth-child(4n+4)::before {
            background: linear-gradient(90deg, #22c55e, #84cc16);
        }

        .ft-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: transparent;
        }

        .ft-stat-card:hover::before {
            opacity: 1;
        }

        .ft-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--accent-light);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin: 0 auto 14px;
        }

        .ft-stat-num {
            font-family: var(--font-main);
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .ft-stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        /* ===== 3. Interactive Production Floor Journey ===== */
        .ft-journey-wrap {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 28px;
            align-items: stretch;
        }

        .ft-stage-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .ft-stage-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            width: 100%;
            text-align: left;
            padding: 15px 18px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            background: var(--white);
            color: var(--text-main);
            cursor: pointer;
            transition: var(--transition-fast);
        }

        .ft-stage-btn:hover {
            border-color: var(--accent);
            transform: translateX(4px);
        }

        .ft-stage-btn.active {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            border-color: transparent;
            color: #fff;
            box-shadow: var(--shadow-md);
        }

        .ft-stage-num {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--light-bg);
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: var(--transition-fast);
        }

        .ft-stage-btn.active .ft-stage-num {
            background: var(--accent);
            color: #fff;
        }

        .ft-stage-meta strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.25;
        }

        .ft-stage-meta span {
            display: block;
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .ft-stage-btn.active .ft-stage-meta span {
            color: rgba(255, 255, 255, 0.72);
        }

        .ft-stage-panel {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-2xl);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: var(--shadow-sm);
        }

        .ft-stage-media {
            position: relative;
            min-height: 360px;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            overflow: hidden;
        }

        .ft-stage-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: opacity 0.3s ease, transform 0.5s ease;
        }

        .ft-stage-panel:hover .ft-stage-media img {
            transform: scale(1.04);
        }

        .ft-stage-tag {
            position: absolute;
            top: 18px;
            left: 18px;
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(6px);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: var(--radius-full);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .ft-stage-body {
            padding: 36px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .ft-stage-body h3 {
            font-family: var(--font-main);
            font-size: 26px;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 12px;
        }

        .ft-stage-body p {
            font-size: 14.5px;
            color: var(--text-muted);
            line-height: 1.8;
            margin: 0 0 22px;
        }

        .ft-spec-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .ft-spec-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--text-main);
            padding: 9px 12px;
            background: var(--light-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        .ft-spec-list li i {
            color: var(--accent);
            font-size: 13px;
            width: 16px;
            text-align: center;
        }

        /* ===== 4. Filterable Factory Gallery ===== */
        .ft-filter-bar {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 30px;
        }

        .ft-filter-btn {
            padding: 9px 20px;
            border-radius: var(--radius-full);
            border: 1px solid var(--border);
            background: var(--white);
            color: var(--text-main);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-fast);
        }

        .ft-filter-btn:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .ft-filter-btn.active {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
            box-shadow: 0 6px 18px rgba(249, 115, 22, 0.25);
        }

        .ft-gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .ft-gallery-item {
            position: relative;
            border-radius: var(--radius-xl);
            overflow: hidden;
            aspect-ratio: 4 / 3;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            border: 1px solid var(--border);
            cursor: pointer;
            transition: var(--transition);
        }

        .ft-gallery-item.is-hidden {
            display: none;
        }

        .ft-gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.55s ease;
        }

        .ft-gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .ft-gallery-item:hover img {
            transform: scale(1.07);
        }

        .ft-gallery-caption {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 42%, rgba(15, 23, 42, 0.85) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 20px;
            opacity: 0.96;
            transition: var(--transition-fast);
        }

        .ft-gallery-caption span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #fb923c;
            margin-bottom: 4px;
        }

        .ft-gallery-caption strong {
            font-size: 16px;
            font-weight: 700;
            color: #fff;
        }

        .ft-gallery-zoom {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            opacity: 0;
            transform: scale(0.85);
            transition: var(--transition-fast);
        }

        .ft-gallery-item:hover .ft-gallery-zoom {
            opacity: 1;
            transform: scale(1);
        }

        /* ===== 5. Safety & Sustainability Pillars ===== */
        .ft-safety-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .ft-safety-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 28px 22px;
            text-align: center;
            transition: var(--transition);
        }

        .ft-safety-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-md);
            border-color: var(--accent);
        }

        .ft-safety-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 22px;
            color: #fff;
        }

        .ft-safety-card:nth-child(4n+1) .ft-safety-icon {
            background: linear-gradient(135deg, #f97316, #f59e0b);
            box-shadow: 0 6px 16px rgba(249, 115, 22, 0.25);
        }

        .ft-safety-card:nth-child(4n+2) .ft-safety-icon {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
            box-shadow: 0 6px 16px rgba(6, 182, 212, 0.25);
        }

        .ft-safety-card:nth-child(4n+3) .ft-safety-icon {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            box-shadow: 0 6px 16px rgba(34, 197, 94, 0.25);
        }

        .ft-safety-card:nth-child(4n+4) .ft-safety-icon {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            box-shadow: 0 6px 16px rgba(139, 92, 246, 0.25);
        }

        .ft-safety-card h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 8px;
        }

        .ft-safety-card p {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.7;
            margin: 0;
        }

        /* ===== 6. Closing CTA Box (Matches About Page) ===== */
        .ft-cta-box {
            position: relative;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 55%, #0f172a 100%);
            border-radius: var(--radius-2xl);
            padding: 56px 32px;
            text-align: center;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .ft-cta-box::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.14) 0%, transparent 70%);
            border-radius: 50%;
        }

        .ft-cta-box::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -10%;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.12) 0%, transparent 70%);
            border-radius: 50%;
        }

        .ft-cta-box h2 {
            font-family: var(--font-main);
            font-size: 34px;
            font-weight: 700;
            color: #fff;
            margin: 0 0 14px;
            position: relative;
            z-index: 2;
        }

        .ft-cta-box p {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.78);
            line-height: 1.8;
            max-width: 660px;
            margin: 0 auto 28px;
            position: relative;
            z-index: 2;
        }

        .ft-cta-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
            position: relative;
            z-index: 2;
        }

        /* ===== Lightbox & Video Modal ===== */
        .ft-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(2, 6, 23, 0.88);
            backdrop-filter: blur(6px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .ft-modal.open {
            display: flex;
        }

        .ft-modal-content {
            position: relative;
            max-width: 960px;
            width: 100%;
            background: #0f172a;
            border-radius: var(--radius-xl);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.5);
        }

        .ft-modal-close {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(15, 23, 42, 0.8);
            color: #fff;
            font-size: 16px;
            cursor: pointer;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition-fast);
        }

        .ft-modal-close:hover {
            background: var(--accent);
            border-color: var(--accent);
        }

        .ft-modal-img-wrap {
            position: relative;
            background: #020617;
            display: flex;
            align-items: center;
            justify-content: center;
            max-height: 74vh;
        }

        .ft-modal-img-wrap img {
            max-width: 100%;
            max-height: 74vh;
            object-fit: contain;
            display: block;
        }

        .ft-modal-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(15, 23, 42, 0.72);
            color: #fff;
            font-size: 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition-fast);
        }

        .ft-modal-nav:hover {
            background: var(--accent);
            border-color: var(--accent);
        }

        .ft-modal-nav.prev {
            left: 16px;
        }

        .ft-modal-nav.next {
            right: 16px;
        }

        .ft-modal-footer {
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #fff;
        }

        .ft-modal-footer span {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #fb923c;
            font-weight: 700;
            display: block;
        }

        .ft-modal-footer strong {
            font-size: 15px;
        }

        .ft-modal-counter {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.65);
            white-space: nowrap;
        }

        .ft-video-placeholder {
            aspect-ratio: 16 / 9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            text-align: center;
            color: #fff;
            background: radial-gradient(circle at center, #1e3a5f 0%, #0f172a 75%);
        }

        .ft-video-placeholder i {
            font-size: 48px;
            color: var(--accent);
            margin-bottom: 16px;
        }

        /* ===== Dark Mode ===== */
        body.dark-mode .ft-stat-card,
        body.dark-mode .ft-stage-btn:not(.active),
        body.dark-mode .ft-stage-panel,
        body.dark-mode .ft-filter-btn:not(.active),
        body.dark-mode .ft-safety-card {
            background: var(--dark-alt);
        }

        /* ===== Responsive ===== */
        @media (max-width: 1100px) {
            .ft-journey-wrap {
                grid-template-columns: 1fr;
            }

            .ft-stage-list {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 1024px) {
            .ft-intro-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .ft-stats-grid,
            .ft-safety-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .ft-gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .ft-stage-list {
                grid-template-columns: repeat(2, 1fr);
            }

            .ft-stage-panel {
                grid-template-columns: 1fr;
            }

            .ft-stage-media {
                min-height: 240px;
            }
        }

        @media (max-width: 640px) {
            .ft-container {
                padding: 0 16px;
            }

            .ft-heading {
                font-size: 28px;
            }

            .ft-highlights,
            .ft-stage-list,
            .ft-gallery-grid,
            .ft-safety-grid {
                grid-template-columns: 1fr;
            }

            .ft-stats-grid {
                grid-template-columns: 1fr 1fr;
                gap: 14px;
            }

            .ft-stage-body {
                padding: 24px 20px;
            }

            .ft-cta-box {
                padding: 40px 20px;
            }

            .ft-cta-box h2 {
                font-size: 26px;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Central Base Breadcrumb -->
    @include('site.partials.breadcrumb', [
        'title' => __t('factory_tour.heading', 'Factory Tour'),
        'subtitle' => __t(
            'factory_tour.breadcrumb_subtitle',
            'Step inside our vertically integrated knitwear manufacturing facility and explore every stage of production.'
        ),
        'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1600&auto=format&fit=crop',
        'items' => [
            ['label' => __t('about_page.heading', 'About Us'), 'url' => route('site.about-us')],
        ],
    ])

    <!-- 1. Factory Overview & Virtual Tour Video -->
    <section class="section">
        <div class="ft-container">
            <div class="ft-intro-grid">
                <div>
                    <div class="ft-eyebrow">
                        <i class="fa-solid fa-industry"></i>
                        {{ __t('factory_tour.intro_label', 'Inside TexEurop') }}
                    </div>
                    <h2 class="ft-heading">{{ __t('factory_tour.intro_heading', 'Modern Knitwear Production Built for Global Standards') }}</h2>
                    <p class="ft-lead">
                        {{ __t(
                            'factory_tour.intro_text_1',
                            'Designed for efficiency, precision, and worker well-being, our manufacturing campus brings knitting, dyeing, cutting, sewing, lab testing, and finishing under one roof to guarantee consistent quality and dependable lead times.'
                        ) }}
                    </p>
                    <p class="ft-lead">
                        {{ __t(
                            'factory_tour.intro_text_2',
                            'Take a guided visual walk through our production floors to see the technology, skilled craftsmanship, and strict compliance standards behind every garment we export.'
                        ) }}
                    </p>
                    <div class="ft-highlights">
                        <div class="ft-highlight-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>{{ __t('factory_tour.hl_1', 'Vertically Integrated Setup') }}</span>
                        </div>
                        <div class="ft-highlight-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>{{ __t('factory_tour.hl_2', 'Automated CAD & Cutting') }}</span>
                        </div>
                        <div class="ft-highlight-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>{{ __t('factory_tour.hl_3', 'In-House Testing Lab') }}</span>
                        </div>
                        <div class="ft-highlight-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>{{ __t('factory_tour.hl_4', 'Safe & Compliant Floor') }}</span>
                        </div>
                    </div>
                </div>

                <div class="ft-video-card" id="ftVideoTrigger" role="button" tabindex="0" aria-label="Watch virtual factory tour">
                    <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=1200&auto=format&fit=crop"
                        alt="TexEurop Factory Virtual Tour">
                    <div class="ft-video-overlay">
                        <button type="button" class="ft-play-btn" aria-label="Play factory tour video">
                            <i class="fa-solid fa-play"></i>
                        </button>
                    </div>
                    <div class="ft-video-caption">
                        <div>
                            <strong>{{ __t('factory_tour.video_title', 'Virtual Campus Walkthrough') }}</strong>
                            <span>{{ __t('factory_tour.video_sub', 'From yarn cone to export-ready shipment') }}</span>
                        </div>
                        <div class="ft-duration-badge">
                            <i class="fa-regular fa-clock"></i> 03:45
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Key Facility Metrics -->
    <section class="section section-bg" style="padding: 56px 0;">
        <div class="ft-container">
            <div class="section-header" style="margin-bottom: 36px;">
                <div class="section-label">{{ __t('factory_tour.stats_label', 'Facility Snapshot') }}</div>
                <h2 class="section-title">{{ __t('factory_tour.stats_heading', 'Capacity & Infrastructure at a Glance') }}</h2>
            </div>
            <div class="ft-stats-grid">
                <div class="ft-stat-card">
                    <div class="ft-stat-icon"><i class="fa-solid fa-vector-square"></i></div>
                    <div class="ft-stat-num">150K+</div>
                    <div class="ft-stat-label">{{ __t('factory_tour.stat_1', 'Sq. Ft. Floor Area') }}</div>
                </div>
                <div class="ft-stat-card">
                    <div class="ft-stat-icon"><i class="fa-solid fa-gears"></i></div>
                    <div class="ft-stat-num">40+</div>
                    <div class="ft-stat-label">{{ __t('factory_tour.stat_2', 'Production Lines') }}</div>
                </div>
                <div class="ft-stat-card">
                    <div class="ft-stat-icon"><i class="fa-solid fa-shirt"></i></div>
                    <div class="ft-stat-num">1M+</div>
                    <div class="ft-stat-label">{{ __t('factory_tour.stat_3', 'Monthly Capacity (PCS)') }}</div>
                </div>
                <div class="ft-stat-card">
                    <div class="ft-stat-icon"><i class="fa-solid fa-shield-halved"></i></div>
                    <div class="ft-stat-num">99.2%</div>
                    <div class="ft-stat-label">{{ __t('factory_tour.stat_4', 'First-Pass QC Rate') }}</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Interactive Step-by-Step Production Journey -->
    <section class="section">
        <div class="ft-container">
            <div class="section-header">
                <div class="section-label">{{ __t('factory_tour.journey_label', 'Production Flow') }}</div>
                <h2 class="section-title">{{ __t('factory_tour.journey_heading', 'Explore Our Manufacturing Departments') }}</h2>
                <p class="section-subtitle">
                    {{ __t('factory_tour.journey_subtitle', 'Click any stage below to inspect the equipment, workflow, and quality controls inside each floor.') }}
                </p>
            </div>

            <div class="ft-journey-wrap">
                <div class="ft-stage-list" id="ftStageList" role="tablist" aria-label="Production stages">
                    <button type="button" class="ft-stage-btn active" data-stage="0" role="tab" aria-selected="true">
                        <span class="ft-stage-num">01</span>
                        <span class="ft-stage-meta">
                            <strong>Knitting & Yarn Store</strong>
                            <span>Circular & flat-knit precision</span>
                        </span>
                    </button>
                    <button type="button" class="ft-stage-btn" data-stage="1" role="tab" aria-selected="false">
                        <span class="ft-stage-num">02</span>
                        <span class="ft-stage-meta">
                            <strong>Dyeing & Finishing</strong>
                            <span>Eco-friendly color consistency</span>
                        </span>
                    </button>
                    <button type="button" class="ft-stage-btn" data-stage="2" role="tab" aria-selected="false">
                        <span class="ft-stage-num">03</span>
                        <span class="ft-stage-meta">
                            <strong>CAD & Automated Cutting</strong>
                            <span>Zero-waste marker planning</span>
                        </span>
                    </button>
                    <button type="button" class="ft-stage-btn" data-stage="3" role="tab" aria-selected="false">
                        <span class="ft-stage-num">04</span>
                        <span class="ft-stage-meta">
                            <strong>Sewing & Assembly</strong>
                            <span>Lean modular garment lines</span>
                        </span>
                    </button>
                    <button type="button" class="ft-stage-btn" data-stage="4" role="tab" aria-selected="false">
                        <span class="ft-stage-num">05</span>
                        <span class="ft-stage-meta">
                            <strong>Quality Lab & Inspection</strong>
                            <span>AQL 1.5/2.5 & shrinkage checks</span>
                        </span>
                    </button>
                    <button type="button" class="ft-stage-btn" data-stage="5" role="tab" aria-selected="false">
                        <span class="ft-stage-num">06</span>
                        <span class="ft-stage-meta">
                            <strong>Packing & Export Dispatch</strong>
                            <span>Barcode-verified carton loading</span>
                        </span>
                    </button>
                </div>

                <div class="ft-stage-panel" id="ftStagePanel">
                    <div class="ft-stage-media">
                        <span class="ft-stage-tag" id="ftStageTag">Stage 01 • Knitting</span>
                        <img id="ftStageImg"
                            src="https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?q=80&w=1000&auto=format&fit=crop"
                            alt="Knitting & Yarn Store">
                    </div>
                    <div class="ft-stage-body">
                        <h3 id="ftStageTitle">Knitting & Yarn Store</h3>
                        <p id="ftStageDesc">
                            Our climate-controlled yarn warehouse stocks certified organic, BCI cotton, and blended yarns. High-speed circular knitting machines convert yarn into single jersey, fleece, rib, interlock, and pique fabrics with uniform GSM and loop tension.
                        </p>
                        <ul class="ft-spec-list" id="ftStageSpecs">
                            <li><i class="fa-solid fa-check"></i><span>Single Jersey, Fleece, Rib & Pique capability</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Automated yarn tension & GSM monitoring</span></li>
                            <li><i class="fa-solid fa-check"></i><span>Full lot traceability from raw cone to roll</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Filterable Factory Photo Gallery -->
    <section class="section section-bg">
        <div class="ft-container">
            <div class="section-header">
                <div class="section-label">{{ __t('factory_tour.gallery_label', 'Photo Gallery') }}</div>
                <h2 class="section-title">{{ __t('factory_tour.gallery_heading', 'Snapshots from the Floor') }}</h2>
                <p class="section-subtitle">
                    {{ __t('factory_tour.gallery_subtitle', 'Browse real moments across our production departments, machinery bays, quality lab, and workspace.') }}
                </p>
            </div>

            <div class="ft-filter-bar" id="ftFilterBar">
                <button type="button" class="ft-filter-btn active" data-filter="all">All Areas</button>
                <button type="button" class="ft-filter-btn" data-filter="production">Production</button>
                <button type="button" class="ft-filter-btn" data-filter="machinery">Machinery</button>
                <button type="button" class="ft-filter-btn" data-filter="quality">Quality Lab</button>
                <button type="button" class="ft-filter-btn" data-filter="safety">Safety & Welfare</button>
            </div>

            <div class="ft-gallery-grid" id="ftGalleryGrid">
                <div class="ft-gallery-item" data-category="production"
                    data-src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?q=80&w=1200&auto=format&fit=crop"
                    data-title="Precision Sewing Floor" data-cat="Production">
                    <img src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?q=80&w=800&auto=format&fit=crop" alt="Precision Sewing Floor" loading="lazy">
                    <div class="ft-gallery-zoom"><i class="fa-solid fa-expand"></i></div>
                    <div class="ft-gallery-caption">
                        <span>Production</span>
                        <strong>Precision Sewing Floor</strong>
                    </div>
                </div>

                <div class="ft-gallery-item" data-category="machinery"
                    data-src="https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?q=80&w=1200&auto=format&fit=crop"
                    data-title="Fabric Knitting & Rolling" data-cat="Machinery">
                    <img src="https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?q=80&w=800&auto=format&fit=crop" alt="Fabric Knitting & Rolling" loading="lazy">
                    <div class="ft-gallery-zoom"><i class="fa-solid fa-expand"></i></div>
                    <div class="ft-gallery-caption">
                        <span>Machinery</span>
                        <strong>Fabric Knitting & Rolling</strong>
                    </div>
                </div>

                <div class="ft-gallery-item" data-category="quality"
                    data-src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=1200&auto=format&fit=crop"
                    data-title="In-House Textile Testing Lab" data-cat="Quality Lab">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=800&auto=format&fit=crop" alt="In-House Textile Testing Lab" loading="lazy">
                    <div class="ft-gallery-zoom"><i class="fa-solid fa-expand"></i></div>
                    <div class="ft-gallery-caption">
                        <span>Quality Lab</span>
                        <strong>In-House Textile Testing Lab</strong>
                    </div>
                </div>

                <div class="ft-gallery-item" data-category="production"
                    data-src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=1200&auto=format&fit=crop"
                    data-title="Finished Garment Inspection" data-cat="Production">
                    <img src="https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=800&auto=format&fit=crop" alt="Finished Garment Inspection" loading="lazy">
                    <div class="ft-gallery-zoom"><i class="fa-solid fa-expand"></i></div>
                    <div class="ft-gallery-caption">
                        <span>Production</span>
                        <strong>Finished Garment Inspection</strong>
                    </div>
                </div>

                <div class="ft-gallery-item" data-category="machinery"
                    data-src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1200&auto=format&fit=crop"
                    data-title="Automated Workflow Engineering" data-cat="Machinery">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=800&auto=format&fit=crop" alt="Automated Workflow Engineering" loading="lazy">
                    <div class="ft-gallery-zoom"><i class="fa-solid fa-expand"></i></div>
                    <div class="ft-gallery-caption">
                        <span>Machinery</span>
                        <strong>Automated Workflow Engineering</strong>
                    </div>
                </div>

                <div class="ft-gallery-item" data-category="safety"
                    data-src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=1200&auto=format&fit=crop"
                    data-title="Skilled Workforce & Team Safety" data-cat="Safety & Welfare">
                    <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=800&auto=format&fit=crop" alt="Skilled Workforce & Team Safety" loading="lazy">
                    <div class="ft-gallery-zoom"><i class="fa-solid fa-expand"></i></div>
                    <div class="ft-gallery-caption">
                        <span>Safety & Welfare</span>
                        <strong>Skilled Workforce & Team Safety</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Safety, Compliance & Sustainability -->
    <section class="section">
        <div class="ft-container">
            <div class="section-header">
                <div class="section-label">{{ __t('factory_tour.safety_label', 'Responsible Manufacturing') }}</div>
                <h2 class="section-title">{{ __t('factory_tour.safety_heading', 'Safety, Welfare & Environmental Care') }}</h2>
            </div>
            <div class="ft-safety-grid">
                <div class="ft-safety-card">
                    <div class="ft-safety-icon"><i class="fa-solid fa-fire-extinguisher"></i></div>
                    <h4>Fire & Building Safety</h4>
                    <p>Automated smoke detection, sprinkler networks, wide marked exits, and regular emergency evacuation drills.</p>
                </div>
                <div class="ft-safety-card">
                    <div class="ft-safety-icon"><i class="fa-solid fa-wind"></i></div>
                    <h4>Clean & Ventilated Floor</h4>
                    <p>Daylight-optimized halls with industrial cooling and air circulation for a comfortable working climate.</p>
                </div>
                <div class="ft-safety-card">
                    <div class="ft-safety-icon"><i class="fa-solid fa-droplet"></i></div>
                    <h4>Water & Waste Control</h4>
                    <p>Responsible effluent treatment processes and structured fabric scrap recycling across production zones.</p>
                </div>
                <div class="ft-safety-card">
                    <div class="ft-safety-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                    <h4>Worker Health & Welfare</h4>
                    <p>On-site medical room, clean drinking water stations, childcare support, and fair ethical labor policies.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Closing CTA Section -->
    <section class="section" style="padding-top: 0;">
        <div class="ft-container">
            <div class="ft-cta-box">
                <h2>{{ __t('factory_tour.cta_heading', 'Want to Visit Our Facility in Person?') }}</h2>
                <p>
                    {{ __t(
                        'factory_tour.cta_text',
                        'We welcome global buyers, sourcing teams, and audit partners to tour our campus and meet the people behind every garment.'
                    ) }}
                </p>
                <div class="ft-cta-actions">
                    <a href="{{ url('/contact') }}" class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-calendar-check"></i> {{ __t('factory_tour.cta_primary', 'Schedule a Factory Visit') }}
                    </a>
                    <a href="{{ url('/catalog') }}" class="btn btn-outline-light btn-lg">
                        <i class="fa-solid fa-shirt"></i> {{ __t('factory_tour.cta_secondary', 'View Product Catalog') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div class="ft-modal" id="ftLightbox" role="dialog" aria-modal="true" aria-label="Gallery preview">
        <div class="ft-modal-content">
            <button type="button" class="ft-modal-close" id="ftLightboxClose" aria-label="Close preview">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="ft-modal-img-wrap">
                <button type="button" class="ft-modal-nav prev" id="ftLightboxPrev" aria-label="Previous image">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <img id="ftLightboxImg" src="" alt="">
                <button type="button" class="ft-modal-nav next" id="ftLightboxNext" aria-label="Next image">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
            <div class="ft-modal-footer">
                <div>
                    <span id="ftLightboxCat"></span>
                    <strong id="ftLightboxTitle"></strong>
                </div>
                <div class="ft-modal-counter" id="ftLightboxCounter"></div>
            </div>
        </div>
    </div>

    <!-- Video Modal -->
    <div class="ft-modal" id="ftVideoModal" role="dialog" aria-modal="true" aria-label="Factory tour video">
        <div class="ft-modal-content">
            <button type="button" class="ft-modal-close" id="ftVideoClose" aria-label="Close video">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="ft-video-placeholder">
                <i class="fa-solid fa-circle-play"></i>
                <h3 style="margin: 0 0 8px; font-size: 22px;">{{ __t('factory_tour.video_modal_title', 'Virtual Factory Tour Video') }}</h3>
                <p style="margin: 0; max-width: 460px; color: rgba(255,255,255,0.75); font-size: 14px;">
                    {{ __t('factory_tour.video_modal_text', 'Connect your factory walkthrough video URL (YouTube / Vimeo / MP4) here to stream it directly in this modal.') }}
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ===== Interactive Production Stages =====
            const stages = [
                {
                    tag: 'Stage 01 • Knitting',
                    title: 'Knitting & Yarn Store',
                    desc: 'Our climate-controlled yarn warehouse stocks certified organic, BCI cotton, and blended yarns. High-speed circular knitting machines convert yarn into single jersey, fleece, rib, interlock, and pique fabrics with uniform GSM and loop tension.',
                    img: 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?q=80&w=1000&auto=format&fit=crop',
                    specs: [
                        'Single Jersey, Fleece, Rib & Pique capability',
                        'Automated yarn tension & GSM monitoring',
                        'Full lot traceability from raw cone to roll'
                    ]
                },
                {
                    tag: 'Stage 02 • Dyeing',
                    title: 'Dyeing & Finishing',
                    desc: 'Precision recipe control and spectrophotometer color matching ensure batch-to-batch shade consistency across large export orders. Fabrics are enzyme-washed, compacted, and stabilized to control shrinkage.',
                    img: 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?q=80&w=1000&auto=format&fit=crop',
                    specs: [
                        'Lab-dip color matching under D65 lightboxes',
                        'Low-liquor-ratio eco-efficient dyeing baths',
                        'Compacting & stentering for dimensional stability'
                    ]
                },
                {
                    tag: 'Stage 03 • Cutting',
                    title: 'CAD & Automated Cutting',
                    desc: 'Digital pattern grading and automated marker planning maximize fabric utilization while keeping every panel accurate to tolerance. Cut panels are bundled with barcoded shade tags before moving to sewing.',
                    img: 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1000&auto=format&fit=crop',
                    specs: [
                        'CAD marker optimization for minimal wastage',
                        'Relaxation tables for knit fabric recovery',
                        '100% panel numbering and shade-band checking'
                    ]
                },
                {
                    tag: 'Stage 04 • Sewing',
                    title: 'Sewing & Assembly',
                    desc: 'Modular lean sewing lines are balanced for both high-volume basics and fast-fashion capsules. Specialized overlock, flatlock, and cover-stitch machines deliver clean seams and reliable daily output.',
                    img: 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?q=80&w=1000&auto=format&fit=crop',
                    specs: [
                        'Real-time inline end-of-line defect tracking',
                        'Quick-changeover lines for short lead times',
                        'Specialized trims, taping & embroidery support'
                    ]
                },
                {
                    tag: 'Stage 05 • Quality Lab',
                    title: 'Quality Lab & Inspection',
                    desc: 'Every batch passes physical lab testing and strict AQL inspection checkpoints—covering color fastness, pilling, shrinkage, seam strength, and garment measurement audits prior to packing.',
                    img: 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?q=80&w=1000&auto=format&fit=crop',
                    specs: [
                        'AQL 1.5 / 2.5 pre-final & final inspections',
                        'Wash, rub & perspiration color-fastness tests',
                        'Conveyor needle detection for 100% metal safety'
                    ]
                },
                {
                    tag: 'Stage 06 • Dispatch',
                    title: 'Packing & Export Dispatch',
                    desc: 'Steam-pressed, folded, and poly-bagged garments are assorted into export-grade cartons with barcode scanning and weight verification, ready for container loading and on-time global delivery.',
                    img: 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=1000&auto=format&fit=crop',
                    specs: [
                        'Custom buyer labeling, hangtags & assortment',
                        'Humidity-controlled finished goods warehouse',
                        'Barcode carton scanning & shipment tracking'
                    ]
                }
            ];

            const stageButtons = document.querySelectorAll('.ft-stage-btn');
            const stageTag = document.getElementById('ftStageTag');
            const stageTitle = document.getElementById('ftStageTitle');
            const stageDesc = document.getElementById('ftStageDesc');
            const stageImg = document.getElementById('ftStageImg');
            const stageSpecs = document.getElementById('ftStageSpecs');

            stageButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const idx = parseInt(btn.getAttribute('data-stage'), 10);
                    const data = stages[idx];
                    if (!data) return;

                    stageButtons.forEach(function(b) {
                        b.classList.remove('active');
                        b.setAttribute('aria-selected', 'false');
                    });
                    btn.classList.add('active');
                    btn.setAttribute('aria-selected', 'true');

                    stageImg.style.opacity = '0.3';
                    setTimeout(function() {
                        stageTag.textContent = data.tag;
                        stageTitle.textContent = data.title;
                        stageDesc.textContent = data.desc;
                        stageImg.src = data.img;
                        stageImg.alt = data.title;
                        stageSpecs.innerHTML = data.specs.map(function(s) {
                            return '<li><i class="fa-solid fa-check"></i><span>' + s + '</span></li>';
                        }).join('');
                        stageImg.style.opacity = '1';
                    }, 120);
                });
            });

            // ===== Gallery Filtering =====
            const filterBtns = document.querySelectorAll('.ft-filter-btn');
            const galleryItems = Array.from(document.querySelectorAll('.ft-gallery-item'));

            filterBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const filter = btn.getAttribute('data-filter');
                    filterBtns.forEach(function(b) { b.classList.remove('active'); });
                    btn.classList.add('active');

                    galleryItems.forEach(function(item) {
                        const cat = item.getAttribute('data-category');
                        if (filter === 'all' || cat === filter) {
                            item.classList.remove('is-hidden');
                        } else {
                            item.classList.add('is-hidden');
                        }
                    });
                });
            });

            // ===== Lightbox Modal =====
            const lightbox = document.getElementById('ftLightbox');
            const lbImg = document.getElementById('ftLightboxImg');
            const lbTitle = document.getElementById('ftLightboxTitle');
            const lbCat = document.getElementById('ftLightboxCat');
            const lbCounter = document.getElementById('ftLightboxCounter');
            const lbClose = document.getElementById('ftLightboxClose');
            const lbPrev = document.getElementById('ftLightboxPrev');
            const lbNext = document.getElementById('ftLightboxNext');

            let visibleItems = [];
            let currentIndex = 0;

            function showLightboxAt(idx) {
                if (!visibleItems.length) return;
                currentIndex = (idx + visibleItems.length) % visibleItems.length;
                const el = visibleItems[currentIndex];
                lbImg.src = el.getAttribute('data-src');
                lbImg.alt = el.getAttribute('data-title');
                lbTitle.textContent = el.getAttribute('data-title');
                lbCat.textContent = el.getAttribute('data-cat');
                lbCounter.textContent = (currentIndex + 1) + ' / ' + visibleItems.length;
            }

            galleryItems.forEach(function(item) {
                item.addEventListener('click', function() {
                    visibleItems = galleryItems.filter(function(el) {
                        return !el.classList.contains('is-hidden');
                    });
                    const idx = visibleItems.indexOf(item);
                    showLightboxAt(idx >= 0 ? idx : 0);
                    lightbox.classList.add('open');
                });
            });

            function closeLightbox() {
                lightbox.classList.remove('open');
            }

            lbClose.addEventListener('click', closeLightbox);
            lbPrev.addEventListener('click', function() { showLightboxAt(currentIndex - 1); });
            lbNext.addEventListener('click', function() { showLightboxAt(currentIndex + 1); });
            lightbox.addEventListener('click', function(e) {
                if (e.target === lightbox) closeLightbox();
            });

            // ===== Video Modal =====
            const videoModal = document.getElementById('ftVideoModal');
            const videoTrigger = document.getElementById('ftVideoTrigger');
            const videoClose = document.getElementById('ftVideoClose');

            function openVideo() {
                videoModal.classList.add('open');
            }
            function closeVideo() {
                videoModal.classList.remove('open');
            }

            videoTrigger.addEventListener('click', openVideo);
            videoTrigger.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openVideo();
                }
            });
            videoClose.addEventListener('click', closeVideo);
            videoModal.addEventListener('click', function(e) {
                if (e.target === videoModal) closeVideo();
            });

            // ===== Keyboard Controls =====
            document.addEventListener('keydown', function(e) {
                if (lightbox.classList.contains('open')) {
                    if (e.key === 'Escape') closeLightbox();
                    if (e.key === 'ArrowLeft') showLightboxAt(currentIndex - 1);
                    if (e.key === 'ArrowRight') showLightboxAt(currentIndex + 1);
                } else if (videoModal.classList.contains('open')) {
                    if (e.key === 'Escape') closeVideo();
                }
            });
        });
    </script>
@endsection

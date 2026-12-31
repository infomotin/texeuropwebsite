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
            grid-template-columns: 581px 1fr;
            box-shadow: var(--shadow-sm);
        }
        .ft-stage-media {
            position: relative;
            width: 581px;
            height: 487px;
            max-width: 100%;
            /* background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); */
            overflow: hidden;
        }
        .ft-stage-media img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: fill;
            object-position: center;
            display: block;
            transition: opacity 0.3s ease, transform 0.5s ease;
        }
        .ft-stage-panel:hover .ft-stage-media img {
            transform: scale(1.04);
        }
        /* .ft-stage-tag {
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
        } */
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
        /* ===== Equipment / Machinery Capacity Grid ===== */
        .ft-equip-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .ft-equip-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 24px 22px;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
        }
        .ft-equip-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--accent);
        }
        .ft-equip-head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 14px;
        }
        .ft-equip-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--accent-light);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .ft-equip-title h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary);
            margin: 0 0 2px;
            line-height: 1.25;
        }
        .ft-equip-title span {
            display: block;
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }
        .ft-equip-card p {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.65;
            margin: 0 0 18px;
            flex: 1;
        }
        .ft-equip-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .ft-equip-badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 12px;
            border-radius: var(--radius-full);
            background: var(--light-bg);
            border: 1px solid var(--border);
            font-size: 11.5px;
            font-weight: 700;
            color: var(--primary);
            white-space: nowrap;
        }
        /* ===== Equipment Slider (> 6 cards) ===== */
        .ft-equip-slider-wrap {
            position: relative;
        }
        .ft-equip-viewport {
            overflow: hidden;
            width: 100%;
            padding: 6px 0;
        }
        .ft-equip-track {
            display: flex;
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        .ft-equip-slide {
            flex: 0 0 100%;
            min-width: 100%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            align-content: start;
        }
        .ft-equip-nav {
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
        .ft-equip-nav:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }
        .ft-equip-nav.prev {
            left: -16px;
        }
        .ft-equip-nav.next {
            right: -16px;
        }
        body.dark-mode .ft-equip-nav {
            background: var(--dark-alt);
            color: #fff;
        }
        @media (max-width: 1024px) {
            .ft-equip-slide {
                grid-template-columns: repeat(2, 1fr);
            }
            .ft-equip-nav.prev {
                left: 6px;
            }
            .ft-equip-nav.next {
                right: 6px;
            }
        }
        @media (max-width: 640px) {
            .ft-equip-slide {
                grid-template-columns: 1fr;
            }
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
        body.dark-mode .ft-equip-card,
        body.dark-mode .ft-safety-card {
            background: var(--dark-alt);
        }
        body.dark-mode .ft-equip-badge {
            background: var(--dark-bg, rgba(255, 255, 255, 0.06));
            color: #e2e8f0;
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
            .ft-gallery-grid,
            .ft-equip-grid {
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
                width: 100%;
                height: auto;
                aspect-ratio: 581 / 487;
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
            .ft-equip-grid,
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
            'Step inside our vertically integrated knitwear manufacturing facility and explore every stage of production.'),
        'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?q=80&w=1600&auto=format&fit=crop',
        'items' => [['label' => __t('about_page.heading', 'About Us'), 'url' => route('site.about-us')]],
    ])
    @if (!$factoryTour)
        <section class="section">
            <div class="ft-container" style="text-align: center; padding: 80px 24px;">
                <i class="fa-solid fa-folder-open"
                    style="font-size: 48px; color: var(--text-light); margin-bottom: 16px; display: block;"></i>
                <h2 style="font-size: 24px; font-weight: 700; color: var(--primary); margin: 0 0 8px;">No Data Found</h2>
                <p style="font-size: 14px; color: var(--text-muted); margin: 0;">Factory Tour page content is not available
                    right now.</p>
            </div>
        </section>
    @else
        @php
            $overview = $factoryTour->overview ?? [];
            $highlightsList = is_array($overview['highlights'] ?? null)
                ? array_values(array_filter($overview['highlights']))
                : [];
            $journey = $factoryTour->journey ?? [];
            $stageList = is_array($journey['stages'] ?? null) ? array_values($journey['stages']) : [];
            $gallery = $factoryTour->gallery ?? [];
            $galleryItems = is_array($gallery['items'] ?? null) ? array_values($gallery['items']) : [];
            $galleryCategories = array_values(
                array_unique(array_filter(array_map(fn($g) => trim($g['category'] ?? ''), $galleryItems))),
            );
            $equipment = $factoryTour->equipment ?? [];
            $equipmentCards = is_array($equipment['cards'] ?? null) ? array_values($equipment['cards']) : [];
            $safety = $factoryTour->safety ?? [];
            $safetyCards = is_array($safety['cards'] ?? null) ? array_values($safety['cards']) : [];
            $closingCta = $factoryTour->closing_cta ?? [];
            $resolveImg = function ($path, $fallback = '') {
                if (empty($path)) {
                    return $fallback;
                }
                return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
                    ? $path
                    : asset('storage/' . $path);
            };
        @endphp
        <!-- 1. Factory Overview & Virtual Tour Video -->
        @if (
            !empty($overview['intro_label']) ||
                !empty($overview['intro_heading']) ||
                !empty($overview['intro_text_1']) ||
                count($highlightsList) > 0 ||
                !empty($overview['video_url']))
            <section class="section">
                <div class="ft-container">
                    <div class="ft-intro-grid">
                        <div>
                            @if (!empty($overview['intro_label']))
                                <div class="ft-eyebrow">
                                    <i class="fa-solid fa-industry"></i>
                                    {{ $overview['intro_label'] }}
                                </div>
                            @endif
                            @if (!empty($overview['intro_heading']))
                                <h2 class="ft-heading">{{ $overview['intro_heading'] }}</h2>
                            @endif
                            @if (!empty($overview['intro_text_1']))
                                <p class="ft-lead">{!! nl2br(e($overview['intro_text_1'])) !!}</p>
                            @endif
                            @if (count($highlightsList) > 0)
                                <div class="ft-highlights">
                                    @foreach ($highlightsList as $hl)
                                        <div class="ft-highlight-item">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <span>{{ $hl }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="ft-video-card" id="ftVideoTrigger" role="button" tabindex="0"
                            aria-label="Watch virtual factory tour" data-video-url="{{ $overview['video_url'] ?? '' }}">
                            <div class="ft-video-overlay">
                                <button type="button" class="ft-play-btn" aria-label="Play factory tour video">
                                    <i class="fa-solid fa-play"></i>
                                </button>
                            </div>
                            <div class="ft-video-caption">
                                <div>
                                    @if (!empty($overview['video_title']))
                                        <strong>{{ $overview['video_title'] }}</strong>
                                    @endif
                                    @if (!empty($overview['video_sub']))
                                        <span>{{ $overview['video_sub'] }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <!-- 5. Machinery & Production Capacity -->
        @if (count($equipmentCards) > 0)
            <section class="section">
                <div class="ft-container">
                    @if (!empty($equipment['label']) || !empty($equipment['heading']))
                        <div class="section-header">
                            @if (!empty($equipment['label']))
                                <div class="section-label">{{ $equipment['label'] }}</div>
                            @endif
                            @if (!empty($equipment['heading']))
                                <h2 class="section-title">{{ $equipment['heading'] }}</h2>
                            @endif
                        </div>
                    @endif
                    @if (count($equipmentCards) > 6)
                        <div class="ft-equip-slider-wrap" id="ftEquipSlider">
                            <button type="button" class="ft-equip-nav prev" id="ftEquipPrev" aria-label="Previous equipment">
                                <i class="fa-solid fa-chevron-left"></i>
                            </button>
                            <div class="ft-equip-viewport">
                                <div class="ft-equip-track" id="ftEquipTrack">
                                    @foreach (array_chunk($equipmentCards, 6) as $equipChunk)
                                        <div class="ft-equip-slide">
                                            @foreach ($equipChunk as $eq)
                                                <div class="ft-equip-card">
                                                    <div class="ft-equip-head">
                                                        <div class="ft-equip-icon"><i class="{{ $eq['icon'] ?? 'fa-solid fa-gears' }}"></i>
                                                        </div>
                                                        <div class="ft-equip-title">
                                                            <h4>{{ $eq['title'] ?? '' }}</h4>
                                                            @if (!empty($eq['subtitle']))
                                                                <span>{{ $eq['subtitle'] }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    @if (!empty($eq['desc']))
                                                        <p>{{ $eq['desc'] }}</p>
                                                    @endif
                                                    @if (!empty($eq['badges']) && is_array($eq['badges']))
                                                        <div class="ft-equip-badges">
                                                            @foreach ($eq['badges'] as $badge)
                                                                <span class="ft-equip-badge">{{ $badge }}</span>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <button type="button" class="ft-equip-nav next" id="ftEquipNext" aria-label="Next equipment">
                                <i class="fa-solid fa-chevron-right"></i>
                            </button>
                        </div>
                    @else
                        <div class="ft-equip-grid">
                            @foreach ($equipmentCards as $eq)
                                <div class="ft-equip-card">
                                    <div class="ft-equip-head">
                                        <div class="ft-equip-icon"><i class="{{ $eq['icon'] ?? 'fa-solid fa-gears' }}"></i>
                                        </div>
                                        <div class="ft-equip-title">
                                            <h4>{{ $eq['title'] ?? '' }}</h4>
                                            @if (!empty($eq['subtitle']))
                                                <span>{{ $eq['subtitle'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if (!empty($eq['desc']))
                                        <p>{{ $eq['desc'] }}</p>
                                    @endif
                                    @if (!empty($eq['badges']) && is_array($eq['badges']))
                                        <div class="ft-equip-badges">
                                            @foreach ($eq['badges'] as $badge)
                                                <span class="ft-equip-badge">{{ $badge }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @endif
        <!-- 3. Interactive Step-by-Step Production Journey -->
        @if (count($stageList) > 0)
            @php
                $firstStage = $stageList[0];
                $stagesPayload = array_map(
                    function ($s, $idx) use ($resolveImg) {
                        return [
                            'tag' => !empty($s['tag']) ? $s['tag'] : 'Stage ' . str_pad($idx + 1, 2, '0', STR_PAD_LEFT),
                            'title' => $s['title'] ?? '',
                            'desc' => $s['desc'] ?? '',
                            'img' => $resolveImg($s['image'] ?? null),
                            'specs' => is_array($s['specs'] ?? null) ? array_values(array_filter($s['specs'])) : [],
                        ];
                    },
                    $stageList,
                    array_keys($stageList),
                );
            @endphp
            <section class="section">
                <div class="ft-container">
                    @if (!empty($journey['label']) || !empty($journey['heading']) || !empty($journey['subtitle']))
                        <div class="section-header">
                            @if (!empty($journey['label']))
                                <div class="section-label">{{ $journey['label'] }}</div>
                            @endif
                            @if (!empty($journey['heading']))
                                <h2 class="section-title">{{ $journey['heading'] }}</h2>
                            @endif
                            @if (!empty($journey['subtitle']))
                                <p class="section-subtitle">{{ $journey['subtitle'] }}</p>
                            @endif
                        </div>
                    @endif
                    <div class="ft-journey-wrap">
                        <div class="ft-stage-list" id="ftStageList" role="tablist" aria-label="Production stages">
                            @foreach ($stageList as $idx => $stg)
                                <button type="button" class="ft-stage-btn {{ $idx === 0 ? 'active' : '' }}"
                                    data-stage="{{ $idx }}" role="tab"
                                    aria-selected="{{ $idx === 0 ? 'true' : 'false' }}">
                                    <span class="ft-stage-num">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="ft-stage-meta">
                                        <strong>{{ $stg['title'] ?? '' }}</strong>
                                        <span>{{ $stg['subtitle'] ?? '' }}</span>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                        <div class="ft-stage-panel" id="ftStagePanel">
                            <div class="ft-stage-media">
                                {{-- <span class="ft-stage-tag" id="ftStageTag">{{ $stagesPayload[0]['tag'] }}</span> --}}
                                <img id="ftStageImg" src="{{ $stagesPayload[0]['img'] }}"
                                    alt="{{ $stagesPayload[0]['title'] }}"
                                    style="{{ empty($stagesPayload[0]['img']) ? 'display:none;' : '' }}">
                            </div>
                            <div class="ft-stage-body">
                                <h3 id="ftStageTitle">{{ $stagesPayload[0]['title'] }}</h3>
                                <p id="ftStageDesc">{{ $stagesPayload[0]['desc'] }}</p>
                                <ul class="ft-spec-list" id="ftStageSpecs">
                                    @foreach ($stagesPayload[0]['specs'] as $spec)
                                        <li><i class="fa-solid fa-check"></i><span>{{ $spec }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <!-- 4. Filterable Factory Photo Gallery -->
        @if (count($galleryItems) > 0)
            <section class="section section-bg">
                <div class="ft-container">
                    @if (!empty($gallery['label']) || !empty($gallery['heading']) || !empty($gallery['subtitle']))
                        <div class="section-header">
                            @if (!empty($gallery['label']))
                                <div class="section-label">{{ $gallery['label'] }}</div>
                            @endif
                            @if (!empty($gallery['heading']))
                                <h2 class="section-title">{{ $gallery['heading'] }}</h2>
                            @endif
                            @if (!empty($gallery['subtitle']))
                                <p class="section-subtitle">{{ $gallery['subtitle'] }}</p>
                            @endif
                        </div>
                    @endif
                    @if (count($galleryCategories) > 1)
                        <div class="ft-filter-bar" id="ftFilterBar">
                            <button type="button" class="ft-filter-btn active" data-filter="all">All Areas</button>
                            @foreach ($galleryCategories as $cat)
                                <button type="button" class="ft-filter-btn"
                                    data-filter="{{ \Illuminate\Support\Str::slug($cat) }}">{{ $cat }}</button>
                            @endforeach
                        </div>
                    @endif
                    <div class="ft-equip-slider-wrap" id="ftGallerySlider">
                        <button type="button" class="ft-equip-nav prev" id="ftGalleryPrev" aria-label="Previous gallery photos" style="display: none;">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <div class="ft-equip-viewport">
                            <div class="ft-equip-track" id="ftGalleryTrack">
                                <div class="ft-equip-slide">
                                    @foreach ($galleryItems as $g)
                                        @php
                                            $gImg = $resolveImg($g['image'] ?? null);
                                            $gCat = $g['category'] ?? 'Production';
                                        @endphp
                                        <div class="ft-gallery-item" data-category="{{ \Illuminate\Support\Str::slug($gCat) }}"
                                            data-src="{{ $gImg }}" data-title="{{ $g['title'] ?? '' }}"
                                            data-cat="{{ $gCat }}">
                                            @if (!empty($gImg))
                                                <img src="{{ $gImg }}" alt="{{ $g['title'] ?? '' }}" loading="lazy">
                                                <div class="ft-gallery-zoom"><i class="fa-solid fa-expand"></i></div>
                                            @endif
                                            <div class="ft-gallery-caption">
                                                <span>{{ $gCat }}</span>
                                                <strong>{{ $g['title'] ?? '' }}</strong>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <button type="button" class="ft-equip-nav next" id="ftGalleryNext" aria-label="Next gallery photos" style="display: none;">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </section>
        @endif
        
        <!-- 6. Safety, Compliance & Sustainability -->
        @if (count($safetyCards) > 0)
            <section class="section">
                <div class="ft-container">
                    @if (!empty($safety['label']) || !empty($safety['heading']))
                        <div class="section-header">
                            @if (!empty($safety['label']))
                                <div class="section-label">{{ $safety['label'] }}</div>
                            @endif
                            @if (!empty($safety['heading']))
                                <h2 class="section-title">{{ $safety['heading'] }}</h2>
                            @endif
                        </div>
                    @endif
                    <div class="ft-safety-grid">
                        @foreach ($safetyCards as $sf)
                            <div class="ft-safety-card">
                                <div class="ft-safety-icon"><i
                                        class="{{ $sf['icon'] ?? 'fa-solid fa-shield-halved' }}"></i></div>
                                <h4>{{ $sf['title'] ?? '' }}</h4>
                                <p>{{ $sf['text'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        <!-- 7. Closing CTA Section -->
        @if (
            !empty($closingCta['heading']) ||
                !empty($closingCta['text']) ||
                !empty($closingCta['primary_text']) ||
                !empty($closingCta['secondary_text']))
            <section class="section" style="padding-top: 0;">
                <div class="ft-container">
                    <div class="ft-cta-box">
                        @if (!empty($closingCta['heading']))
                            <h2>{{ $closingCta['heading'] }}</h2>
                        @endif
                        @if (!empty($closingCta['text']))
                            <p>{{ $closingCta['text'] }}</p>
                        @endif
                        @if (!empty($closingCta['primary_text']) || !empty($closingCta['secondary_text']))
                            <div class="ft-cta-actions">
                                @if (!empty($closingCta['primary_text']))
                                    <a href="{{ url($closingCta['primary_link'] ?: '/contact') }}"
                                        class="btn btn-primary btn-lg">
                                        <i class="fa-solid fa-calendar-check"></i> {{ $closingCta['primary_text'] }}
                                    </a>
                                @endif
                                @if (!empty($closingCta['secondary_text']))
                                    <a href="{{ url($closingCta['secondary_link'] ?: '/catalog') }}"
                                        class="btn btn-outline-light btn-lg">
                                        <i class="fa-solid fa-shirt"></i> {{ $closingCta['secondary_text'] }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif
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
                <div id="ftVideoContainer"></div>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // ===== Interactive Production Stages =====
                const stages = @json($stagesPayload ?? []);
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
                        if (stageImg) stageImg.style.opacity = '0.3';
                        setTimeout(function() {
                            if (stageTag) stageTag.textContent = data.tag;
                            if (stageTitle) stageTitle.textContent = data.title;
                            if (stageDesc) stageDesc.textContent = data.desc;
                            if (stageImg) {
                                if (data.img) {
                                    stageImg.src = data.img;
                                    stageImg.alt = data.title;
                                    stageImg.style.display = 'block';
                                    stageImg.style.opacity = '1';
                                } else {
                                    stageImg.removeAttribute('src');
                                    stageImg.style.display = 'none';
                                }
                            }
                            if (stageSpecs) {
                                stageSpecs.innerHTML = (data.specs || []).map(function(s) {
                                    const safe = s.replace(/&/g, '&amp;').replace(/</g,
                                        '&lt;').replace(/>/g, '&gt;');
                                    return '<li><i class="fa-solid fa-check"></i><span>' +
                                        safe + '</span></li>';
                                }).join('');
                            }
                        }, 120);
                    });
                });
                // ===== Gallery Filtering & Slider (> 6 cards) =====
                const filterBtns = document.querySelectorAll('.ft-filter-btn');
                const galleryWrap = document.getElementById('ftGallerySlider');
                const galleryTrack = document.getElementById('ftGalleryTrack');
                const galleryPrev = document.getElementById('ftGalleryPrev');
                const galleryNext = document.getElementById('ftGalleryNext');
                const galleryItems = Array.from(document.querySelectorAll('.ft-gallery-item'));
                const galleryPerSlide = 6;
                let gallerySlideIdx = 0;
                let gallerySlideCount = 1;
                let galleryTimer = null;
                let activeGalleryFilter = 'all';

                function stopGallerySlider() {
                    if (galleryTimer) {
                        clearInterval(galleryTimer);
                        galleryTimer = null;
                    }
                }

                function updateGallerySlide() {
                    if (!galleryTrack) return;
                    if (gallerySlideIdx >= gallerySlideCount) gallerySlideIdx = 0;
                    if (gallerySlideIdx < 0) gallerySlideIdx = gallerySlideCount - 1;
                    galleryTrack.style.transform = 'translateX(-' + (gallerySlideIdx * 100) + '%)';
                }

                function startGallerySlider() {
                    stopGallerySlider();
                    if (gallerySlideCount <= 1) return;
                    galleryTimer = setInterval(function() {
                        gallerySlideIdx++;
                        updateGallerySlide();
                    }, 4000);
                }

                function renderGallery(filter) {
                    if (!galleryTrack) return;
                    activeGalleryFilter = filter;
                    const matched = galleryItems.filter(function(item) {
                        return filter === 'all' || item.getAttribute('data-category') === filter;
                    });
                    galleryTrack.innerHTML = '';
                    gallerySlideIdx = 0;

                    for (let i = 0; i < matched.length; i += galleryPerSlide) {
                        const slide = document.createElement('div');
                        slide.className = 'ft-equip-slide';
                        matched.slice(i, i + galleryPerSlide).forEach(function(item) {
                            item.classList.remove('is-hidden');
                            slide.appendChild(item);
                        });
                        galleryTrack.appendChild(slide);
                    }

                    gallerySlideCount = Math.max(1, Math.ceil(matched.length / galleryPerSlide));
                    const showNav = gallerySlideCount > 1;
                    if (galleryPrev) galleryPrev.style.display = showNav ? 'inline-flex' : 'none';
                    if (galleryNext) galleryNext.style.display = showNav ? 'inline-flex' : 'none';
                    updateGallerySlide();
                    startGallerySlider();
                }

                if (galleryPrev) galleryPrev.addEventListener('click', function() {
                    gallerySlideIdx--;
                    updateGallerySlide();
                    startGallerySlider();
                });
                if (galleryNext) galleryNext.addEventListener('click', function() {
                    gallerySlideIdx++;
                    updateGallerySlide();
                    startGallerySlider();
                });
                if (galleryWrap) {
                    galleryWrap.addEventListener('mouseenter', stopGallerySlider);
                    galleryWrap.addEventListener('mouseleave', startGallerySlider);
                }

                filterBtns.forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const filter = btn.getAttribute('data-filter');
                        filterBtns.forEach(function(b) {
                            b.classList.remove('active');
                        });
                        btn.classList.add('active');
                        renderGallery(filter);
                    });
                });

                renderGallery('all');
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
                        if (!item.getAttribute('data-src')) return;
                        visibleItems = galleryItems.filter(function(el) {
                            const catMatch = activeGalleryFilter === 'all' || el.getAttribute('data-category') === activeGalleryFilter;
                            return catMatch && el.getAttribute('data-src');
                        });
                        const idx = visibleItems.indexOf(item);
                        showLightboxAt(idx >= 0 ? idx : 0);
                        if (lightbox) lightbox.classList.add('open');
                    });
                });
                function closeLightbox() {
                    if (lightbox) lightbox.classList.remove('open');
                }
                if (lbClose) lbClose.addEventListener('click', closeLightbox);
                if (lbPrev) lbPrev.addEventListener('click', function() {
                    showLightboxAt(currentIndex - 1);
                });
                if (lbNext) lbNext.addEventListener('click', function() {
                    showLightboxAt(currentIndex + 1);
                });
                if (lightbox) {
                    lightbox.addEventListener('click', function(e) {
                        if (e.target === lightbox) closeLightbox();
                    });
                }
                // ===== Video Modal =====
                const videoModal = document.getElementById('ftVideoModal');
                const videoTrigger = document.getElementById('ftVideoTrigger');
                const videoClose = document.getElementById('ftVideoClose');
                const videoContainer = document.getElementById('ftVideoContainer');
                function toEmbedUrl(rawUrl) {
                    const u = (rawUrl || '').trim();
                    if (!u) return '';
                    // YouTube: watch?v=, youtu.be/, shorts/, embed/
                    const ytMatch = u.match(/(?:youtube\.com\/(?:watch\?.*v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
                    if (ytMatch && ytMatch[1]) {
                        return 'https://www.youtube.com/embed/' + ytMatch[1] + '?autoplay=1&rel=0';
                    }
                    // Vimeo
                    const vimeoMatch = u.match(/vimeo\.com\/(?:video\/)?(\d+)/);
                    if (vimeoMatch && vimeoMatch[1]) {
                        return 'https://player.vimeo.com/video/' + vimeoMatch[1] + '?autoplay=1';
                    }
                    return u;
                }
                function openVideo() {
                    if (!videoModal || !videoContainer) return;
                    const rawUrl = (videoTrigger && videoTrigger.getAttribute('data-video-url')) || '';
                    const url = toEmbedUrl(rawUrl);
                    if (url !== '') {
                        if (/\.(mp4|webm|ogg)(\?.*)?$/i.test(url)) {
                            videoContainer.innerHTML =
                                '<video controls autoplay style="width:100%;max-height:75vh;display:block;background:#000;"><source src="' +
                                url + '"></video>';
                        } else {
                            videoContainer.innerHTML = '<div style="aspect-ratio:16/9;background:#000;"><iframe src="' +
                                url +
                                '" style="width:100%;height:100%;border:0;" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>';
                        }
                    } else {
                        videoContainer.innerHTML =
                            '<div class="ft-video-placeholder"><i class="fa-solid fa-circle-play"></i><h3 style="margin:0 0 8px;font-size:22px;">Virtual Factory Tour Video</h3><p style="margin:0;max-width:460px;color:rgba(255,255,255,0.75);font-size:14px;">Add a YouTube URL or MP4 link from the admin panel to stream the walkthrough here.</p></div>';
                    }
                    videoModal.classList.add('open');
                }
                function closeVideo() {
                    if (!videoModal) return;
                    videoModal.classList.remove('open');
                    if (videoContainer) videoContainer.innerHTML = '';
                }
                if (videoTrigger) {
                    videoTrigger.addEventListener('click', openVideo);
                    videoTrigger.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            openVideo();
                        }
                    });
                }
                if (videoClose) videoClose.addEventListener('click', closeVideo);
                if (videoModal) {
                    videoModal.addEventListener('click', function(e) {
                        if (e.target === videoModal) closeVideo();
                    });
                }
                // ===== Keyboard Controls =====
                document.addEventListener('keydown', function(e) {
                    if (lightbox && lightbox.classList.contains('open')) {
                        if (e.key === 'Escape') closeLightbox();
                        if (e.key === 'ArrowLeft') showLightboxAt(currentIndex - 1);
                        if (e.key === 'ArrowRight') showLightboxAt(currentIndex + 1);
                    } else if (videoModal && videoModal.classList.contains('open')) {
                        if (e.key === 'Escape') closeVideo();
                    }
                });
                // ===== Equipment Carousel (> 6 cards) =====
                (function() {
                    const wrap = document.getElementById('ftEquipSlider');
                    const track = document.getElementById('ftEquipTrack');
                    const prevBtn = document.getElementById('ftEquipPrev');
                    const nextBtn = document.getElementById('ftEquipNext');
                    if (!wrap || !track) return;

                    const slides = track.querySelectorAll('.ft-equip-slide');
                    if (slides.length <= 1) return;

                    let index = 0;
                    let timer = null;

                    function updateSlide() {
                        if (index >= slides.length) index = 0;
                        if (index < 0) index = slides.length - 1;
                        track.style.transform = 'translateX(-' + (index * 100) + '%)';
                    }

                    function start() {
                        stop();
                        timer = setInterval(function() {
                            index++;
                            updateSlide();
                        }, 4000);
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

                    updateSlide();
                    start();
                })();
            });
        </script>
    @endif
@endsection

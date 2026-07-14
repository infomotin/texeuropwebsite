@extends('layouts/site')

@section('title', $siteBasic['website_name'] ?: 'TexEurop')

@section('styles')
<style>
    .hero-section {
        position: relative;
        min-height: 92vh;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: #020617;
    }
    .hero-slider-container {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    .hero-slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        visibility: hidden;
        transition: opacity 1.2s cubic-bezier(0.4, 0, 0.2, 1), visibility 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1;
        display: flex;
        align-items: center;
        overflow: hidden;
    }
    .hero-slide.active {
        opacity: 1;
        visibility: visible;
        z-index: 2;
    }
    
    /* Background Image Zoom (Ken Burns) */
    .slide-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        z-index: 1;
        transition: transform 8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        transform: scale(1.03);
    }
    .hero-slide.active .slide-bg {
        transform: scale(1.1);
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
        width: 100%;
    }
    .hero-inner {
        max-width: 720px;
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(249,115,22,0.12);
        border: 1px solid rgba(249,115,22,0.25);
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 12px;
        color: var(--accent);
        text-transform: uppercase;
        letter-spacing: 2.5px;
        font-weight: 600;
        margin-bottom: 28px;
    }
    .hero-badge i {
        font-size: 13px;
    }
    .hero-title {
        font-size: 56px;
        font-weight: 800;
        color: #fff;
        line-height: 1.15;
        margin-bottom: 20px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    .hero-desc {
        font-size: 18px;
        color: rgba(255,255,255,0.85);
        line-height: 1.8;
        margin-bottom: 36px;
        max-width: 580px;
        text-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }
    .hero-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }
    
    /* Sequential slide items animation */
    .hero-slide .animate-item {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94), transform 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    .hero-slide.active .animate-item {
        opacity: 1;
        transform: translateY(0);
    }
    .hero-slide.active .hero-badge {
        transition-delay: 0.15s;
    }
    .hero-slide.active .hero-title {
        transition-delay: 0.3s;
    }
    .hero-slide.active .hero-desc {
        transition-delay: 0.45s;
    }
    .hero-slide.active .hero-actions {
        transition-delay: 0.6s;
    }
    
    /* Slider Arrow Controls */
    .slider-arrow {
        position: absolute;
        top: calc(50% - 80px);
        transform: translateY(-50%);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #fff;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        transition: all 0.3s ease;
        opacity: 0;
    }
    .hero-section:hover .slider-arrow {
        opacity: 1;
    }
    .prev-arrow {
        left: 30px;
    }
    .next-arrow {
        right: 30px;
    }
    .slider-arrow:hover {
        background: var(--accent);
        border-color: var(--accent);
        transform: translateY(-50%) scale(1.1);
        box-shadow: 0 0 15px rgba(249, 115, 22, 0.4);
    }
    @media (max-width: 768px) {
        .slider-arrow { display: none; }
    }
    
    /* Slider Dots Indicators */
    .slider-dots {
        position: absolute;
        bottom: 120px;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 10px;
        z-index: 10;
        transition: all 0.3s ease;
    }
    .slider-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.35);
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .slider-dot.active {
        background: var(--accent);
        transform: scale(1.1);
        width: 24px;
        border-radius: 50px;
    }
    
    .hero-stats {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 100px;
        background: rgba(15,23,42,0.65);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-top: 1px solid rgba(255,255,255,0.06);
        z-index: 3;
        overflow: hidden;
    }
    .hero-stats-inner {
        max-width: 1240px;
        margin: 0 auto;
        padding: 12px 24px;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 12px;
        height: 100%;
        align-items: center;
    }
    .hero-stat {
        text-align: center;
        padding: 6px;
        border-radius: var(--radius-lg);
        transition: var(--transition);
    }
    .hero-stat:hover {
        background: rgba(255,255,255,0.05);
    }
    .hero-stat-num {
        font-family: 'Playfair Display', serif;
        font-size: 26px;
        font-weight: 700;
        color: var(--accent);
        line-height: 1.1;
    }
    .hero-stat-label {
        font-size: 10px;
        color: rgba(255,255,255,0.45);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 4px;
        line-height: 1.3;
    }
    .trust-bar { background: var(--white); border-bottom: 1px solid var(--border); padding: 18px 0; }
    .trust-bar-inner { max-width: 1240px; margin: 0 auto; padding: 0 24px; display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 32px; }
    .trust-item { display: flex; align-items: center; gap: 10px; font-size: 13px; font-weight: 600; color: var(--text-main); transition: var(--transition); }
    .trust-item:hover { transform: translateY(-2px); }
    .trust-item i { font-size: 18px; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: var(--radius); transition: var(--transition); }
    .trust-item:nth-child(1) i { color: #f97316; background: rgba(249,115,22,0.1); }
    .trust-item:nth-child(2) i { color: #22c55e; background: rgba(34,197,94,0.1); }
    .trust-item:nth-child(3) i { color: #8b5cf6; background: rgba(139,92,246,0.1); }
    .trust-item:nth-child(4) i { color: #06b6d4; background: rgba(6,182,212,0.1); }
    .trust-item:nth-child(5) i { color: #f43f5e; background: rgba(244,63,94,0.1); }
    .trust-item:nth-child(6) i { color: #84cc16; background: rgba(132,204,22,0.1); }
    .trust-item:nth-child(7) i { color: #f59e0b; background: rgba(245,158,11,0.1); }
    .about-v2 { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
    .about-img-wrapper { position: relative; border-radius: var(--radius-2xl); overflow: hidden; }
    .about-img-wrapper img { width: 100%; height: 440px; object-fit: cover; }
    .about-img-badge { position: absolute; bottom: 20px; right: 20px; background: rgba(15,23,42,0.9); backdrop-filter: blur(12px); border-radius: var(--radius-xl); padding: 18px 28px; color: #fff; text-align: center; border: 1px solid rgba(255,255,255,0.08); }
    .about-img-badge .num { font-family: 'Playfair Display', serif; font-size: 34px; font-weight: 700; background: linear-gradient(135deg, #f97316, #f59e0b); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; line-height: 1; }
    .about-img-badge .label { font-size: 11px; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1px; margin-top: 4px; }
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
    .stat-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); padding: 32px 24px; text-align: center; transition: var(--transition); position: relative; overflow: hidden; }
    .stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px; opacity: 0; transition: var(--transition); }
    .stat-card:nth-child(1)::before { background: linear-gradient(90deg, #f97316, #f59e0b); }
    .stat-card:nth-child(2)::before { background: linear-gradient(90deg, #06b6d4, #8b5cf6); }
    .stat-card:nth-child(3)::before { background: linear-gradient(90deg, #8b5cf6, #f43f5e); }
    .stat-card:nth-child(4)::before { background: linear-gradient(90deg, #22c55e, #84cc16); }
    .stat-card:hover { border-color: var(--accent); box-shadow: var(--shadow-lg); transform: translateY(-6px); }
    .stat-card:hover::before { opacity: 1; }
    .stat-card-icon { width: 56px; height: 56px; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; font-size: 22px; color: #fff; }
    .stat-card:nth-child(1) .stat-card-icon { background: linear-gradient(135deg, #f97316, #f59e0b); box-shadow: 0 4px 15px rgba(249,115,22,0.3); }
    .stat-card:nth-child(2) .stat-card-icon { background: linear-gradient(135deg, #06b6d4, #8b5cf6); box-shadow: 0 4px 15px rgba(6,182,212,0.3); }
    .stat-card:nth-child(3) .stat-card-icon { background: linear-gradient(135deg, #8b5cf6, #f43f5e); box-shadow: 0 4px 15px rgba(139,92,246,0.3); }
    .stat-card:nth-child(4) .stat-card-icon { background: linear-gradient(135deg, #22c55e, #84cc16); box-shadow: 0 4px 15px rgba(34,197,94,0.3); }
    .stat-card-value { font-family: 'Playfair Display', serif; font-size: 30px; font-weight: 700; color: var(--primary); margin-bottom: 4px; }
    .stat-card-label { font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
    .process-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; position: relative; }
    .process-steps::before { content: ''; position: absolute; top: 44px; left: 12.5%; right: 12.5%; height: 3px; background: var(--gradient-rainbow); border-radius: 3px; }
    .process-step { text-align: center; padding: 0 16px; position: relative; }
    .process-step-num { width: 88px; height: 88px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; font-family: 'Playfair Display', serif; font-size: 28px; font-weight: 700; background: var(--white); border: 3px solid transparent; position: relative; z-index: 2; transition: var(--transition); }
    .process-step:nth-child(1) .process-step-num { border-color: #f97316; color: #f97316; }
    .process-step:nth-child(2) .process-step-num { border-color: #06b6d4; color: #06b6d4; }
    .process-step:nth-child(3) .process-step-num { border-color: #8b5cf6; color: #8b5cf6; }
    .process-step:nth-child(4) .process-step-num { border-color: #22c55e; color: #22c55e; }
    .process-step:nth-child(1):hover .process-step-num { background: #f97316; color: #fff; transform: scale(1.1); }
    .process-step:nth-child(2):hover .process-step-num { background: #06b6d4; color: #fff; transform: scale(1.1); }
    .process-step:nth-child(3):hover .process-step-num { background: #8b5cf6; color: #fff; transform: scale(1.1); }
    .process-step:nth-child(4):hover .process-step-num { background: #22c55e; color: #fff; transform: scale(1.1); }
    .process-step h3 { font-family: 'DM Sans', sans-serif; font-size: 16px; font-weight: 700; margin-bottom: 6px; }
    .process-step p { font-size: 13px; color: var(--text-muted); line-height: 1.6; }
    .cta-section { background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%); text-align: center; padding: 90px 0; position: relative; overflow: hidden; }
    .cta-section::before { content: ''; position: absolute; top: -50%; right: -10%; width: 500px; height: 500px; background: radial-gradient(circle, rgba(249,115,22,0.08) 0%, transparent 70%); border-radius: 50%; }
    .cta-section::after { content: ''; position: absolute; bottom: -30%; left: -5%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(6,182,212,0.06) 0%, transparent 70%); border-radius: 50%; }
    .cta-section h2 { font-size: 38px; color: #fff; margin-bottom: 14px; position: relative; z-index: 2; }
    .cta-section p { font-size: 16px; color: rgba(255,255,255,0.6); max-width: 560px; margin: 0 auto 32px; line-height: 1.7; position: relative; z-index: 2; }
    @media (max-width: 1024px) {
        .hero-stats-inner { grid-template-columns: repeat(3, 1fr); }
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .about-v2 { grid-template-columns: 1fr; gap: 40px; }
        .process-steps { grid-template-columns: repeat(2, 1fr); gap: 30px; }
        .process-steps::before { display: none; }
    }
    @media (max-width: 768px) {
        .hero-title { font-size: 34px; }
        .hero-desc { font-size: 15px; }
        .slider-dots { bottom: 120px; }
        .hero-stats { height: 90px; }
        .hero-stats-inner { grid-template-columns: repeat(2, 1fr); gap: 8px; padding: 8px 16px; }
        .hero-stat { padding: 4px; }
        .hero-stat-num { font-size: 20px; }
        .hero-stat-label { font-size: 9px; }
        .stats-grid { grid-template-columns: 1fr; }
        .process-steps { grid-template-columns: 1fr; }
        .cta-section h2 { font-size: 28px; }
    }
</style>
@endsection

@section('content')

{{-- ============================================
     DYNAMIC HOMEPAGE SECTIONS
     Sections are rendered based on HomepageSection
     ordering from the admin panel.
     Admin: /admin/sections (reorder, toggle, template)
     ============================================ --}}

@foreach($sections as $section)
    @if(view()->exists('site.sections._' . $section->key))
        @include('site.sections._' . $section->key, ['section' => $section])
    @endif
@endforeach

@endsection

@extends('layouts/site')

@section('title', __t('content.content_block.107.title', 'Supply Chain & Process') . ' - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

@section('styles')
<style>
    .page-hero-custom {
        position: relative; min-height: 400px;
        background: linear-gradient(135deg, #0C2340 0%, #1B6B6D 100%);
        display: flex; align-items: center; overflow: hidden;
    }
    .page-hero-custom::before {
        content: ''; position: absolute; top: -30%; right: -10%;
        width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(200,151,62,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .page-hero-custom .hero-inner {
        position: relative; z-index: 2; max-width: 1200px;
        margin: 0 auto; padding: 80px 24px; width: 100%;
    }
    .page-hero-custom h1 { font-size: 44px; font-weight: 800; color: #fff; margin-bottom: 12px; }
    .page-hero-custom h1 .highlight { color: var(--accent); }
    .page-hero-custom p { font-size: 17px; color: rgba(255,255,255,0.7); max-width: 600px; line-height: 1.7; }
    .page-hero-custom .breadcrumb { margin-top: 20px; font-size: 13px; color: rgba(255,255,255,0.45); }
    .page-hero-custom .breadcrumb a { color: rgba(255,255,255,0.65); }
    .page-hero-custom .breadcrumb a:hover { color: var(--accent); }

    .process-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; position: relative; }
    .process-steps::before {
        content: ''; position: absolute; top: 40px; left: 12.5%; right: 12.5%; height: 2px;
        background: linear-gradient(90deg, var(--accent), var(--teal), var(--accent));
    }
    .process-step { text-align: center; padding: 0 16px; position: relative; }
    .process-step-num {
        width: 80px; height: 80px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 18px; font-family: 'Playfair Display', serif;
        font-size: 26px; font-weight: 700; background: var(--white);
        border: 3px solid var(--accent); color: var(--accent);
        position: relative; z-index: 2; transition: var(--transition);
    }
    .process-step:hover .process-step-num { background: var(--accent); color: #fff; transform: scale(1.1); }
    .process-step h3 { font-family: 'DM Sans', sans-serif; font-size: 15px; font-weight: 700; margin-bottom: 6px; }
    .process-step p { font-size: 13px; color: var(--text-muted); line-height: 1.6; }

    .quality-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .quality-card {
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); padding: 32px 24px;
        text-align: center; transition: var(--transition);
    }
    .quality-card:hover { border-color: var(--accent); box-shadow: var(--shadow-md); transform: translateY(-4px); }
    .quality-icon {
        width: 64px; height: 64px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px; font-size: 26px; color: #fff;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
    }
    .quality-card h3 { font-size: 17px; margin-bottom: 8px; }
    .quality-card p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }

    .timeline-vertical { position: relative; padding-left: 40px; }
    .timeline-vertical::before {
        content: ''; position: absolute; left: 15px; top: 0; bottom: 0; width: 2px;
        background: linear-gradient(to bottom, var(--accent), var(--teal));
    }
    .tv-item { position: relative; margin-bottom: 40px; padding-left: 30px; }
    .tv-item::before {
        content: ''; position: absolute; left: -33px; top: 4px; width: 12px; height: 12px;
        background: var(--accent); border-radius: 50%; border: 3px solid var(--white);
        box-shadow: 0 0 0 3px rgba(200,151,62,0.2);
    }
    .tv-item h3 { font-size: 18px; margin-bottom: 6px; }
    .tv-item p { font-size: 14px; color: var(--text-muted); line-height: 1.7; }

    @media (max-width: 1024px) {
        .process-steps { grid-template-columns: repeat(2, 1fr); gap: 30px; }
        .process-steps::before { display: none; }
        .quality-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .page-hero-custom h1 { font-size: 30px; }
        .process-steps { grid-template-columns: 1fr; }
        .quality-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="page-hero-custom">
    <div class="hero-inner">
        <div class="breadcrumb"><a href="/">{{ __t('breadcrumb.home', 'Home') }}</a> <span>/</span> <span>{{ __t('supply_page.breadcrumb_supply', 'Supply Chain') }}</span></div>
        <h1>{!! __t('supply_page.title_html', 'Supply Chain <span class="highlight">& Process</span>') !!}</h1>
        <p>{{ __t('supply_page.subtitle', 'Transparent, efficient, and quality-driven manufacturing from raw material to final delivery.') }}</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('supply_page.how_work', 'How We Work') }}</div>
            <h2 class="section-title">{{ __t('supply_page.process_title', 'Manufacturing Process') }}</h2>
            <p class="section-subtitle">{{ __t('supply_page.process_subtitle', 'A structured 8-step process ensuring quality and timely delivery.') }}</p>
        </div>
        <div class="process-steps">
            <div class="process-step">
                <div class="process-step-num">01</div>
                <h3>{{ __t('supply_page.step_1_title', 'Sourcing') }}</h3>
                <p>{{ __t('supply_page.step_1_desc', 'Raw materials from certified suppliers with full traceability.') }}</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">02</div>
                <h3>{{ __t('supply_page.step_2_title', 'Sampling') }}</h3>
                <p>{{ __t('supply_page.step_2_desc', 'Proto, fit, and production samples approved before bulk.') }}</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">03</div>
                <h3>{{ __t('supply_page.step_3_title', 'Cutting') }}</h3>
                <p>{{ __t('supply_page.step_3_desc', 'Automated CAD/CAM systems for precision and minimal waste.') }}</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">04</div>
                <h3>{{ __t('supply_page.step_4_title', 'Sewing') }}</h3>
                <p>{{ __t('supply_page.step_4_desc', 'Skilled operators with inline quality inspection.') }}</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">05</div>
                <h3>{{ __t('supply_page.step_5_title', 'Finishing') }}</h3>
                <p>{{ __t('supply_page.step_5_desc', 'Washing, pressing, labeling per buyer specifications.') }}</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">06</div>
                <h3>{{ __t('supply_page.step_6_title', 'Quality Control') }}</h3>
                <p>{{ __t('supply_page.step_6_desc', 'Multi-point AQL 2.5 inspection system.') }}</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">07</div>
                <h3>{{ __t('supply_page.step_7_title', 'Packing') }}</h3>
                <p>{{ __t('supply_page.step_7_desc', 'Per buyer specs with accurate barcoding and labeling.') }}</p>
            </div>
            <div class="process-step">
                <div class="process-step-num">08</div>
                <h3>{{ __t('supply_page.step_8_title', 'Delivery') }}</h3>
                <p>{{ __t('supply_page.step_8_desc', 'Efficient logistics with real-time shipment tracking.') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('supply_page.quality_label', 'Quality First') }}</div>
            <h2 class="section-title">{{ __t('supply_page.quality_heading', 'Quality Assurance System') }}</h2>
            <p class="section-subtitle">{{ __t('supply_page.quality_subtitle', 'Rigorous quality management at every stage.') }}</p>
        </div>
        <div class="quality-grid">
            <div class="quality-card">
                <div class="quality-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                <h3>{{ __t('supply_page.qa_inline', 'Inline Inspection') }}</h3>
                <p>{{ __t('supply_page.qa_inline_desc', 'Real-time monitoring during sewing with dedicated QC inspectors.') }}</p>
            </div>
            <div class="quality-card">
                <div class="quality-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                <h3>{{ __t('supply_page.qa_endline', 'End-Line Check') }}</h3>
                <p>{{ __t('supply_page.qa_endline_desc', '100% inspection of finished garments before packaging.') }}</p>
            </div>
            <div class="quality-card">
                <div class="quality-icon"><i class="fa-solid fa-flask-vial"></i></div>
                <h3>{{ __t('supply_page.qa_lab', 'Lab Testing') }}</h3>
                <p>{{ __t('supply_page.qa_lab_desc', 'In-house and third-party testing for strength, colorfastness, compliance.') }}</p>
            </div>
            <div class="quality-card">
                <div class="quality-icon"><i class="fa-solid fa-chart-bar"></i></div>
                <h3>{{ __t('supply_page.qa_aql', 'AQL Audit') }}</h3>
                <p>{{ __t('supply_page.qa_aql_desc', 'Final random inspection using AQL 2.5 standards.') }}</p>
            </div>
            <div class="quality-card">
                <div class="quality-icon"><i class="fa-solid fa-certificate"></i></div>
                <h3>{{ __t('supply_page.qa_compliance', 'Compliance Check') }}</h3>
                <p>{{ __t('supply_page.qa_compliance_desc', 'Verification of labels, tags, and packaging against tech packs.') }}</p>
            </div>
            <div class="quality-card">
                <div class="quality-icon"><i class="fa-solid fa-database"></i></div>
                <h3>{{ __t('supply_page.qa_trace', 'Traceability') }}</h3>
                <p>{{ __t('supply_page.qa_trace_desc', 'Full batch traceability from fiber to finished garment.') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __t('supply_page.ops_label', 'Integrated Operations') }}</div>
            <h2 class="section-title">{{ __t('supply_page.ops_heading', 'Vertical Integration') }}</h2>
            <p class="section-subtitle">{{ __t('supply_page.ops_subtitle', 'Full control from yarn to finished garment.') }}</p>
        </div>
        <div class="timeline-vertical">
            <div class="tv-item">
                <h3>{{ __t('supply_page.ops_spinning', 'Spinning & Yarn Production') }}</h3>
                <p>{{ __t('supply_page.ops_spinning_desc', 'In-house mills produce premium yarn from raw cotton and synthetic fibers.') }}</p>
            </div>
            <div class="tv-item">
                <h3>{{ __t('supply_page.ops_knitting', 'Weaving & Knitting') }}</h3>
                <p>{{ __t('supply_page.ops_knitting_desc', 'State-of-the-art looms and knitting machines produce a wide range of fabrics.') }}</p>
            </div>
            <div class="tv-item">
                <h3>{{ __t('supply_page.ops_dyeing', 'Dyeing & Finishing') }}</h3>
                <p>{{ __t('supply_page.ops_dyeing_desc', 'Computerized color matching, low-liquor ratio machines, and effluent treatment.') }}</p>
            </div>
            <div class="tv-item">
                <h3>{{ __t('supply_page.ops_printing', 'Printing & Embellishment') }}</h3>
                <p>{{ __t('supply_page.ops_printing_desc', 'Screen, digital, sublimation printing, and embroidery under one roof.') }}</p>
            </div>
            <div class="tv-item">
                <h3>{{ __t('supply_page.ops_cmt', 'Cut-Make-Trim') }}</h3>
                <p>{{ __t('supply_page.ops_cmt_desc', 'Full CMT operations with automated cutting and comprehensive finishing.') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); text-align: center; padding: 80px 0;">
    <div class="container">
        <h2 style="font-size: 36px; color: #fff; margin-bottom: 14px;">{{ __t('supply_page.cta_heading', "Let's Build Your Supply Chain") }}</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.65); max-width: 560px; margin: 0 auto 32px; line-height: 1.7; position: relative;">{{ __t('supply_page.cta_subtitle', 'Partner with us for a reliable, transparent, and quality-driven manufacturing supply chain.') }}</p>
        <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; position: relative;">
            <a href="/contact" class="btn btn-primary btn-lg">{{ __t('supply_page.cta_order', 'Start Your Order') }}</a>
            <a href="/supplier-directory" class="btn btn-outline-light btn-lg">{{ __t('supply_page.cta_browse', 'Browse Products') }}</a>
        </div>
    </div>
</section>
@endsection

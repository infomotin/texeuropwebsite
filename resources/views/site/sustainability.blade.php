@extends('layouts/site')

@section('title', __('sustainability_page.title'))

@section('content')
<!-- Page Hero -->
<div class="page-hero" style="background-image: url('https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=1600');">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <h1>{{ __('sustainability_page.title') }}</h1>
        <p>{{ __('sustainability_page.subtitle') }}</p>
        <div class="breadcrumb">
            <a href="/">{{ __('breadcrumb.home') }}</a> <span>/</span> <span>{{ __('sustainability_page.title') }}</span>
        </div>
    </div>
</div>

<!-- Sustainability Overview -->
<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-content">
                <div class="section-label">{{ __('sustainability_page.vision_label') }}</div>
                <h2>{{ __('sustainability_page.vision_heading') }}</h2>
                <p>At TexEurop, sustainability is not just a policy — it is the foundation of everything we do. As a vertically integrated textile manufacturer in Bangladesh, we recognize our responsibility to protect the environment while delivering world-class garments.</p>
                <p>Our sustainability strategy encompasses water conservation, renewable energy, waste reduction, chemical management, and community development across all our manufacturing facilities.</p>

                <div class="about-features">
                    <div class="about-feature-item">
                        <i class="fa-solid fa-droplet"></i>
                        <span>{{ __('sustainability_page.feature_water') }}</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-solar-panel"></i>
                        <span>{{ __('sustainability_page.feature_solar') }}</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-recycle"></i>
                        <span>{{ __('sustainability_page.feature_waste') }}</span>
                    </div>
                    <div class="about-feature-item">
                        <i class="fa-solid fa-tree"></i>
                        <span>{{ __('sustainability_page.feature_carbon') }}</span>
                    </div>
                </div>
            </div>

            <div>
                <img src="https://images.unsplash.com/photo-1532601224476-15c79f2f7a51?q=80&w=800" alt="Sustainability" style="width: 100%; border-radius: 12px; box-shadow: 0 15px 40px rgba(0,0,0,0.12);">
            </div>
        </div>
    </div>
</section>

<!-- Key Sustainability Pillars -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __('sustainability_page.pillars_label') }}</div>
            <h2 class="section-title">{{ __('sustainability_page.pillars_heading') }}</h2>
            <p class="section-subtitle">Six core focus areas driving our environmental and social responsibility initiatives.</p>
        </div>

        <div class="divisions-grid" style="grid-template-columns: repeat(3, 1fr);">
            <div class="division-card" style="border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.06);">
                <div class="division-card-body" style="padding: 40px 30px; text-align: center;">
                    <div class="division-card-icon" style="position: relative; top: 0; left: 0; margin: 0 auto 20px; background: linear-gradient(135deg, #0ea5e9, #0284c7);"><i class="fa-solid fa-droplet"></i></div>
                    <h3>Water Management</h3>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.7;">Biological ETP treating 100% of industrial wastewater with advanced membrane technology, achieving zero liquid discharge and 85% water recycling.</p>
                    <span class="division-card-tag" style="margin-top: 15px;">Zero Liquid Discharge</span>
                </div>
            </div>

            <div class="division-card" style="border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.06);">
                <div class="division-card-body" style="padding: 40px 30px; text-align: center;">
                    <div class="division-card-icon" style="position: relative; top: 0; left: 0; margin: 0 auto 20px; background: linear-gradient(135deg, #f59e0b, #d97706);"><i class="fa-solid fa-solar-panel"></i></div>
                    <h3>Renewable Energy</h3>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.7;">1.5MW rooftop solar arrays generating clean electricity, reducing 2,800 tonnes of CO2 emissions annually while powering 40% of our operations.</p>
                    <span class="division-card-tag" style="margin-top: 15px;">1.5MW Solar Capacity</span>
                </div>
            </div>

            <div class="division-card" style="border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.06);">
                <div class="division-card-body" style="padding: 40px 30px; text-align: center;">
                    <div class="division-card-icon" style="position: relative; top: 0; left: 0; margin: 0 auto 20px; background: linear-gradient(135deg, #22c55e, #16a34a);"><i class="fa-solid fa-recycle"></i></div>
                    <h3>Waste Reduction</h3>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.7;">Comprehensive waste management with fabric recycling, paperless operations, and partnerships ensuring zero waste goes to landfill from our facilities.</p>
                    <span class="division-card-tag" style="margin-top: 15px;">Zero Landfill Waste</span>
                </div>
            </div>

            <div class="division-card" style="border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.06);">
                <div class="division-card-body" style="padding: 40px 30px; text-align: center;">
                    <div class="division-card-icon" style="position: relative; top: 0; left: 0; margin: 0 auto 20px; background: linear-gradient(135deg, #8b5cf6, #7c3aed);"><i class="fa-solid fa-flask"></i></div>
                    <h3>Chemical Management</h3>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.7;">ZDHC compliant chemical management system with MRSL adherence, ensuring safer chemistry throughout our dyeing and finishing operations.</p>
                    <span class="division-card-tag" style="margin-top: 15px;">ZDHC Compliant</span>
                </div>
            </div>

            <div class="division-card" style="border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.06);">
                <div class="division-card-body" style="padding: 40px 30px; text-align: center;">
                    <div class="division-card-icon" style="position: relative; top: 0; left: 0; margin: 0 auto 20px; background: linear-gradient(135deg, #ec4899, #db2777);"><i class="fa-solid fa-users"></i></div>
                    <h3>Social Compliance</h3>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.7;">Fair wages, safe working conditions, women empowerment programs, and community health initiatives benefiting 2,500+ workers and their families.</p>
                    <span class="division-card-tag" style="margin-top: 15px;">WRAP & BSCI Certified</span>
                </div>
            </div>

            <div class="division-card" style="border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.06);">
                <div class="division-card-body" style="padding: 40px 30px; text-align: center;">
                    <div class="division-card-icon" style="position: relative; top: 0; left: 0; margin: 0 auto 20px; background: linear-gradient(135deg, #06b6d4, #0891b2);"><i class="fa-solid fa-building"></i></div>
                    <h3>Green Building</h3>
                    <p style="font-size: 14px; color: var(--text-muted); line-height: 1.7;">LEED certified factory buildings with energy-efficient HVAC, natural lighting, rainwater harvesting, and green landscaping throughout our campus.</p>
                    <span class="division-card-tag" style="margin-top: 15px;">LEED Certified</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reports & Policy Library -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __('sustainability_page.reports_label') }}</div>
            <h2 class="section-title">{{ __('sustainability_page.reports_heading') }}</h2>
            <p class="section-subtitle">Access our sustainability reports, environmental policies, and compliance documentation.</p>
        </div>

        <div class="report-grid">
            <div class="report-card">
                <div class="report-card-bg" style="background-image: url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?q=80&w=800');"></div>
                <div class="report-card-overlay">
                    <a href="#" class="report-card-btn"><i class="fa-solid fa-file-pdf"></i> {{ __('sustainability_page.view_report') }}</a>
                </div>
            </div>

            <div class="report-card">
                <div class="report-card-bg" style="background-image: url('https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=800');"></div>
                <div class="report-card-overlay">
                    <a href="#" class="report-card-btn"><i class="fa-solid fa-file-pdf"></i> {{ __('sustainability_page.view_report') }}</a>
                </div>
            </div>

            <div class="report-card">
                <div class="report-card-bg" style="background-image: url('https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?q=80&w=800');"></div>
                <div class="report-card-overlay">
                    <a href="#" class="report-card-btn"><i class="fa-solid fa-file-pdf"></i> {{ __('sustainability_page.view_report') }}</a>
                </div>
            </div>
        </div>

        <!-- Policy List -->
        <div style="margin-top: 60px;">
            <h3 style="font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; color: var(--primary); margin-bottom: 30px;">{{ __('sustainability_page.policies_heading') }}</h3>

            <div style="display: grid; gap: 15px;">
                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">Environmental Management Policy</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">Comprehensive policy covering water, energy, waste, and chemical management across all operations.</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __('sustainability_page.download') }}</a>
                </div>

                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">Carbon Footprint Reduction Strategy</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">Our roadmap to achieving carbon neutrality by 2030 through renewable energy and efficiency measures.</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __('sustainability_page.download') }}</a>
                </div>

                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">Water Stewardship Policy</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">Commitment to responsible water use, recycling, and zero liquid discharge from manufacturing.</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __('sustainability_page.download') }}</a>
                </div>

                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">Social Compliance & Worker Welfare Policy</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">Fair labor practices, health & safety standards, and community development programs.</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __('sustainability_page.download') }}</a>
                </div>

                <div class="notice-card" style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--primary);">ZDHC Chemical Management Policy</h4>
                        <p style="font-size: 13px; color: var(--text-muted); margin-top: 5px;">Zero Discharge of Hazardous Chemicals compliance and MRSL adherence across supply chain.</p>
                    </div>
                    <a href="#" class="btn btn-primary" style="padding: 10px 20px; font-size: 12px;">{{ __('sustainability_page.download') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Certifications -->
<section class="section section-bg">
    <div class="container">
        <div class="section-header">
            <div class="section-label">{{ __('sustainability_page.compliance_label') }}</div>
            <h2 class="section-title">{{ __('sustainability_page.compliance_heading') }}</h2>
            <p class="section-subtitle">Internationally recognized certifications validating our commitment to quality and sustainability.</p>
        </div>

        <div class="divisions-grid" style="grid-template-columns: repeat(4, 1fr);">
            <div class="why-card" style="padding: 35px 25px;">
                <div class="why-card-icon" style="width: 70px; height: 70px; font-size: 28px;"><i class="fa-solid fa-certificate"></i></div>
                <h3 style="font-size: 16px;">OEKO-TEX Standard 100</h3>
                <p style="font-size: 13px;">Products tested for harmful substances, safe for human use.</p>
            </div>

            <div class="why-card" style="padding: 35px 25px;">
                <div class="why-card-icon" style="width: 70px; height: 70px; font-size: 28px;"><i class="fa-solid fa-leaf"></i></div>
                <h3 style="font-size: 16px;">GOTS Certified</h3>
                <p style="font-size: 13px;">Global Organic Textile Standard for organic fibers and eco-processing.</p>
            </div>

            <div class="why-card" style="padding: 35px 25px;">
                <div class="why-card-icon" style="width: 70px; height: 70px; font-size: 28px;"><i class="fa-solid fa-shield-halved"></i></div>
                <h3 style="font-size: 16px;">WRAP Certified</h3>
                <p style="font-size: 13px;">Worldwide Responsible Accredited Production for ethical manufacturing.</p>
            </div>

            <div class="why-card" style="padding: 35px 25px;">
                <div class="why-card-icon" style="width: 70px; height: 70px; font-size: 28px;"><i class="fa-solid fa-building"></i></div>
                <h3 style="font-size: 16px;">LEED Green Building</h3>
                <p style="font-size: 13px;">Energy-efficient factory design with sustainable building practices.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-dark section" style="text-align: center;">
    <div class="container">
        <h2 style="font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 800; color: #fff; margin-bottom: 20px;">Partner With Us for Sustainable Fashion</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.7); max-width: 600px; margin: 0 auto 35px; line-height: 1.8;">Join leading global brands who choose TexEurop for responsible, sustainable, and premium quality garment manufacturing.</p>
        <a href="/contact" class="btn btn-primary">{{ __('cta.get_in_touch') }}</a>
    </div>
</section>
@endsection

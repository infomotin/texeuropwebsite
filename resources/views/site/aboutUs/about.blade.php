
@extends('layouts/site')

@section('title', __t('about_page.title', 'About Us - TexEurop'))

@section('content')

<!-- Page Banner Header -->
<div style="background-color: var(--dark); color: #ffffff; padding: 60px 0; border-bottom: 3px solid var(--primary);">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 700; margin-bottom: 10px;">
            {{ __t('about_page.heading', 'About Us') }}
        </h1>

        <div style="font-size: 13px; color: var(--text-muted);">
            <a href="/" style="color: #fff; text-decoration: underline;">
                {{ __t('breadcrumb.home', 'Home') }}
            </a>
            /
            <span style="color: var(--primary);">
                {{ __t('about_page.heading', 'About Us') }}
            </span>
        </div>
    </div>
</div>


<!-- About Us Main Section -->
<section class="section">
    <div class="container" style="max-width: 1200px;">

        <!-- Introduction -->
        {{-- <div class="section-header">
            <h2 class="section-title">
                {{ __t('about_page.section_heading', 'Who We Are') }}
            </h2>

            <p class="section-subtitle">
                {{ __t('about_page.section_subtitle', 'Building excellence through innovation, quality manufacturing, and customer satisfaction.') }}
            </p>
        </div> --}}


        <!-- Company Introduction -->
        {{-- <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 35px; align-items: center; margin-bottom: 70px;">

            <div>
                <h3 style="color: var(--dark); font-size: 26px; font-weight: 700; margin-bottom: 20px;">
                    {{ __t('about_page.who_heading', 'Welcome to TexEurop') }}
                </h3>

                <p style="color: var(--text-muted); font-size: 15px; line-height: 1.9; margin-bottom: 15px;">
                    {{ __t('about_page.who_text_1', 'TexEurop specialises in manufacturing organic cotton and fast fashion knitwear for global brands, independent boutiques and specialist retailers.') }}
                </p>

                <p style="color: var(--text-muted); font-size: 15px; line-height: 1.9;">
                    {{ __t('about_page.who_text_2', 'We believe in combining modern technology, skilled professionals, and efficient production processes to deliver quality products and reliable manufacturing solutions to our customers.') }}
                </p>
            </div>

            <div style="background-color: var(--light-bg); border: 1px solid var(--border); border-radius: 8px; padding: 40px; text-align: center;">
                <i class="fa-solid fa-industry" style="font-size: 65px; color: var(--primary); margin-bottom: 20px;"></i>

                <h3 style="color: var(--dark); font-size: 22px; font-weight: 700; margin-bottom: 12px;">
                    {{ __t('about_page.company_heading', 'Quality & Innovation') }}
                </h3>

                <p style="color: var(--text-muted); font-size: 14px; line-height: 1.8;">
                    {{ __t('about_page.company_text', 'Driven by quality, powered by innovation, and focused on delivering excellence.') }}
                </p>
            </div>

        </div> --}}


        <!-- About Us Commitment Section -->
        <div style="margin-bottom: 75px;">

            <div class="section-header" style="margin-bottom: 55px;">
                {{-- <h2 class="section-title">
                    {{ __t('about_page.commitment_heading', 'About Us') }}
                </h2> --}}

                <p class="section-subtitle" style="max-width: 1100px; margin: 0 auto;">
                    {{ __t('about_page.commitment_subtitle', 'The company has specialised in manufacturing organic cotton and fast fashion knitwear for global brands, independent boutiques and specialist retailers.') }}
                </p>
            </div>


            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">

                <!-- Compliance -->
                <div style="text-align: center;">

                    <img
                        src="{{ asset('site/images/compliance.jpg') }}"
                        alt="Compliance"
                        style="width: 100%; height: 205px; object-fit: cover; border-radius: 3px; margin-bottom: 25px;"
                    >

                    <h3 style="font-size: 18px; font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                        {{ __t('about_page.compliance_heading', 'COMPLIANCE') }}
                    </h3>

                    <div style="width: 35px; height: 2px; background: #999; margin: 0 auto 20px;"></div>

                    <p style="font-size: 13px; line-height: 1.8; color: var(--text-muted);">
                        {{ __t('about_page.compliance_text', 'Our factory maintains full compliance with international laws, Human Rights, Social Compliance, Technical Compliance, C-TPAT, Labor Law and other rules and instructions from concerned authorities.') }}
                    </p>

                </div>


                <!-- Employee & Social Commitment -->
                <div style="text-align: center;">

                    <img
                        src="{{ asset('site/images/employee-commitment.jpg') }}"
                        alt="Employee and Social Commitment"
                        style="width: 100%; height: 205px; object-fit: cover; border-radius: 3px; margin-bottom: 25px;"
                    >

                    <h3 style="font-size: 18px; font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                        {{ __t('about_page.employee_heading', 'EMPLOYEE & SOCIAL COMMITMENT') }}
                    </h3>

                    <div style="width: 35px; height: 2px; background: #999; margin: 0 auto 20px;"></div>

                    <p style="font-size: 13px; line-height: 1.8; color: var(--text-muted);">
                        {{ __t('about_page.employee_text', 'As an organisation, our strength is focused on our employees and the development of their skills, enabling us to offer the best products and services to our customers. Through sponsorship, we also support local, regional and national sports and charity activities.') }}
                    </p>

                </div>


                <!-- Sustainable Development -->
                <div style="text-align: center;">

                    <img
                        src="{{ asset('site/images/sustainable-development.jpg') }}"
                        alt="Sustainable Development"
                        style="width: 100%; height: 205px; object-fit: cover; border-radius: 3px; margin-bottom: 25px;"
                    >

                    <h3 style="font-size: 18px; font-weight: 500; color: var(--dark); margin-bottom: 10px;">
                        {{ __t('about_page.sustainable_heading', 'SUSTAINABLE DEVELOPMENT') }}
                    </h3>

                    <div style="width: 35px; height: 2px; background: #999; margin: 0 auto 20px;"></div>

                    <p style="font-size: 13px; line-height: 1.8; color: var(--text-muted);">
                        {{ __t('about_page.sustainable_text', 'Since the beginning, we have always strived to provide the best quality products to our customers that are sourced and manufactured ethically. We continuously work towards reducing plastic consumption and improving sustainability. Our facilities maintain OEKO-TEX and other compliance standards, with a focus on energy conservation, waste management and a safe working environment.') }}
                    </p>

                </div>

            </div>
        </div>


        <!-- Mission & Vision Section -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin-bottom: 75px;">

            <!-- Mission -->
            <div style="padding: 35px; background-color: var(--light-bg); border: 1px solid var(--border); border-radius: 8px;">

                <i class="fa-solid fa-bullseye" style="font-size: 36px; color: var(--primary); margin-bottom: 18px;"></i>

                <h3 style="color: var(--dark); font-size: 22px; font-weight: 700; margin-bottom: 15px;">
                    {{ __t('about_page.mission_heading', 'Our Mission') }}
                </h3>

                <p style="color: var(--text-muted); font-size: 14px; line-height: 1.9;">
                    {{ __t('about_page.mission_text', 'Our mission is to provide high-quality knitwear and reliable manufacturing solutions while maintaining professional standards, operational efficiency, and customer satisfaction.') }}
                </p>

            </div>


            <!-- Vision -->
            <div style="padding: 35px; background-color: var(--light-bg); border: 1px solid var(--border); border-radius: 8px;">

                <i class="fa-solid fa-eye" style="font-size: 36px; color: var(--primary); margin-bottom: 18px;"></i>

                <h3 style="color: var(--dark); font-size: 22px; font-weight: 700; margin-bottom: 15px;">
                    {{ __t('about_page.vision_heading', 'Our Vision') }}
                </h3>

                <p style="color: var(--text-muted); font-size: 14px; line-height: 1.9;">
                    {{ __t('about_page.vision_text', 'Our vision is to become a trusted name in the global knitwear manufacturing industry through innovation, sustainable practices, product excellence, and lasting customer relationships.') }}
                </p>

            </div>

        </div>


        <!-- Why Choose Us Section -->
        <div style="margin-bottom: 75px;">

            <div class="section-header">
                <h2 class="section-title">
                    {{ __t('about_page.why_heading', 'Why Choose TexEurop') }}
                </h2>

                <p class="section-subtitle">
                    {{ __t('about_page.why_subtitle', 'We are dedicated to delivering value through quality, commitment, and continuous improvement.') }}
                </p>
            </div>


            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">

                <!-- Quality -->
                <div style="text-align: center; padding: 25px 20px; border: 1px solid var(--border); border-radius: 8px;">

                    <i class="fa-solid fa-medal" style="font-size: 35px; color: var(--primary); margin-bottom: 15px;"></i>

                    <h4 style="color: var(--dark); font-weight: 700; margin-bottom: 10px;">
                        {{ __t('about_page.quality_heading', 'Quality Commitment') }}
                    </h4>

                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.8;">
                        {{ __t('about_page.quality_text', 'We prioritize quality and consistency in every aspect of our operations.') }}
                    </p>

                </div>


                <!-- Innovation -->
                <div style="text-align: center; padding: 25px 20px; border: 1px solid var(--border); border-radius: 8px;">

                    <i class="fa-solid fa-lightbulb" style="font-size: 35px; color: var(--primary); margin-bottom: 15px;"></i>

                    <h4 style="color: var(--dark); font-weight: 700; margin-bottom: 10px;">
                        {{ __t('about_page.innovation_heading', 'Innovation') }}
                    </h4>

                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.8;">
                        {{ __t('about_page.innovation_text', 'We embrace modern ideas and technologies to improve our processes.') }}
                    </p>

                </div>


                <!-- Team -->
                <div style="text-align: center; padding: 25px 20px; border: 1px solid var(--border); border-radius: 8px;">

                    <i class="fa-solid fa-users" style="font-size: 35px; color: var(--primary); margin-bottom: 15px;"></i>

                    <h4 style="color: var(--dark); font-weight: 700; margin-bottom: 10px;">
                        {{ __t('about_page.team_heading', 'Skilled Team') }}
                    </h4>

                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.8;">
                        {{ __t('about_page.team_text', 'Our people are the foundation of our commitment to excellence.') }}
                    </p>

                </div>


                <!-- Trust -->
                <div style="text-align: center; padding: 25px 20px; border: 1px solid var(--border); border-radius: 8px;">

                    <i class="fa-solid fa-handshake" style="font-size: 35px; color: var(--primary); margin-bottom: 15px;"></i>

                    <h4 style="color: var(--dark); font-weight: 700; margin-bottom: 10px;">
                        {{ __t('about_page.trust_heading', 'Customer Trust') }}
                    </h4>

                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.8;">
                        {{ __t('about_page.trust_text', 'We value lasting relationships built on trust, transparency, and reliability.') }}
                    </p>

                </div>

            </div>
        </div>


        <!-- Closing Section -->
        <div style="background-color: var(--dark); color: #ffffff; padding: 45px 30px; border-radius: 8px; text-align: center; border-bottom: 3px solid var(--primary);">

            <h2 style="font-size: 28px; font-weight: 700; margin-bottom: 15px;">
                {{ __t('about_page.closing_heading', 'Growing Together with Excellence') }}
            </h2>

            <p style="font-size: 14px; line-height: 1.9; color: var(--text-muted); max-width: 700px; margin: 0 auto;">
                {{ __t('about_page.closing_text', 'At TexEurop, we look forward to building meaningful partnerships and creating a better future through quality, innovation, sustainability, and dedication.') }}
            </p>

        </div>

    </div>
</section>

@endsection

<!-- Hero Section -->
<section class="hero-section" style="{{ $section->bg_type !== 'default' ? 'background:' . $section->bg_type : '' }}">
    <div class="hero-slider-container">
        @foreach($sliders as $index => $slide)
            @php
                // Subtitle / Badge Text
                $badgeText = $slide->subtitle;
                if (empty($badgeText)) {
                    $parts = preg_split('/\s*(?:—|–|-)\s*/u', $slide->title, 2);
                    if (count($parts) > 1) {
                        $badgeText = trim($parts[0]);
                    } else {
                        $badgeText = __t('hero.group_badge', 'TexEurop Group');
                        if (str_contains($slide->link, 'sustainability')) {
                            $badgeText = __t('nav.sustainability', 'Sustainability');
                        } elseif (str_contains($slide->link, 'clients')) {
                            $badgeText = __t('hero.global_reach', 'Global Reach');
                        }
                    }
                }
                
                // Title Text
                $parts = preg_split('/\s*(?:—|–|-)\s*/u', $slide->title, 2);
                $titleText = count($parts) > 1 ? trim($parts[1]) : $slide->title;

                // Description Text
                $desc = $slide->description;
                if (empty($desc)) {
                    $desc = __t('hero.main_text', 'Delivering premium garment solutions worldwide with sustainable operations, advanced manufacturing, and 30+ years of textile excellence.');
                    if (str_contains($slide->link, 'about')) {
                        $desc = __t('hero.about_desc', 'Established in 1995, we are a leading apparel exporter vertically integrated from yarn spinning to finished garments.');
                    } elseif (str_contains($slide->link, 'sustainability')) {
                        $desc = __t('hero.sustainability_desc', 'Operating a LEED Platinum certified green factory in Narayanganj EPZ with zero liquid discharge and solar power.');
                    } elseif (str_contains($slide->link, 'products') || str_contains($slide->link, 'supplier') || str_contains($slide->link, 'catalog')) {
                        $desc = __t('hero.products_desc', 'World-class knitwear, woven apparel, denim, activewear and outerwear produced with top-tier efficiency.');
                    } elseif (str_contains($slide->link, 'clients')) {
                        $desc = __t('hero.clients_desc', 'We manufacture and export premium apparel for world-leading fashion brands across 30+ countries.');
                    }
                }

                // Button Text
                $btnText = $slide->button_text;
                if (empty($btnText)) {
                    $btnText = __t('hero.explore_btn', 'Explore Division');
                    if (str_contains($slide->link, 'about')) {
                        $btnText = __t('hero.about_btn', 'About Us');
                    } elseif (str_contains($slide->link, 'sustainability')) {
                        $btnText = __t('hero.sustainability_btn', 'Our Sustainability');
                    } elseif (str_contains($slide->link, 'products') || str_contains($slide->link, 'supplier') || str_contains($slide->link, 'catalog')) {
                        $btnText = __t('hero.supplier_btn', 'Supplier Directory');
                    } elseif (str_contains($slide->link, 'clients')) {
                        $btnText = __t('hero.clients_btn', 'Our Clients');
                    }
                }
            @endphp
            <div class="hero-slide {{ $index === 0 ? 'active' : '' }}">
                <div class="slide-bg" style="background-image: linear-gradient(180deg, rgba(15, 23, 42, 0.75) 0%, rgba(15, 23, 42, 0.55) 50%, rgba(15, 23, 42, 0.8) 100%), url('{{ $slide->image }}');"></div>
                <div class="hero-content">
                    <div class="hero-inner">
                        <div class="hero-badge animate-item">
                            <i class="fa-solid fa-award"></i>
                            {{ $badgeText }}
                        </div>
                        <h1 class="hero-title animate-item">
                            {{ $titleText }}
                        </h1>
                        <p class="hero-desc animate-item">{{ $desc }}</p>
                        <div class="hero-actions animate-item">
                            @php $slideLink = $slide->link; @endphp
                        @if(str_contains($slideLink, 'clients')) @php $slideLink = '/supplier-directory'; @endphp @endif
                        <a href="{{ $slideLink }}" class="btn btn-primary btn-lg"><i class="fa-solid fa-arrow-right"></i> {{ $btnText }}</a>
                            <a href="/contact" class="btn btn-outline-light btn-lg"><i class="fa-solid fa-envelope"></i> {{ __t('hero.request_quote', 'Request a Quote') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Slider Controls -->
    @if(count($sliders) > 1)
        <button class="slider-arrow prev-arrow" aria-label="Previous Slide"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="slider-arrow next-arrow" aria-label="Next Slide"><i class="fa-solid fa-chevron-right"></i></button>
        
        <div class="slider-dots">
            @foreach($sliders as $index => $slide)
                <span class="slider-dot {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}"></span>
            @endforeach
        </div>
    @endif

    <!-- Fixed Grounding Stats Bar -->
    <div class="hero-stats">
        <div class="hero-stats-inner">
            @foreach(cbGroup('home_stats') as $stat)
            <div class="hero-stat">
                <div class="hero-stat-num">{{ $stat->title }}</div>
                <div class="hero-stat-label">{{ $stat->content }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.slider-dot');
        const prevArrow = document.querySelector('.prev-arrow');
        const nextArrow = document.querySelector('.next-arrow');
        let currentSlide = 0;
        let slideInterval;
        const intervalTime = 6000;

        if (slides.length <= 1) return;

        function showSlide(index) {
            slides[currentSlide].classList.remove('active');
            if (dots.length > 0) dots[currentSlide].classList.remove('active');
            
            currentSlide = (index + slides.length) % slides.length;
            
            slides[currentSlide].classList.add('active');
            if (dots.length > 0) dots[currentSlide].classList.add('active');
        }

        function nextSlide() {
            showSlide(currentSlide + 1);
        }

        function prevSlide() {
            showSlide(currentSlide - 1);
        }

        function startSlideTimer() {
            stopSlideTimer();
            slideInterval = setInterval(nextSlide, intervalTime);
        }

        function stopSlideTimer() {
            if (slideInterval) clearInterval(slideInterval);
        }

        if (nextArrow) nextArrow.addEventListener('click', function() {
            nextSlide();
            startSlideTimer();
        });

        if (prevArrow) prevArrow.addEventListener('click', function() {
            prevSlide();
            startSlideTimer();
        });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                showSlide(index);
                startSlideTimer();
            });
        });

        // Pause slideshow on hover
        const container = document.querySelector('.hero-section');
        if (container) {
            container.addEventListener('mouseenter', stopSlideTimer);
            container.addEventListener('mouseleave', startSlideTimer);
        }

        startSlideTimer();
    });
</script>

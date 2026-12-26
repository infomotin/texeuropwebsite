<!-- Hero Section -->
<section class="hero-section" style="{{ $section->bg_type !== 'default' ? 'background:' . $section->bg_type : '' }}">
    <div class="hero-slider-container">
        @foreach($sliders as $index => $slide)
            @php
                $badgeText = $slide->subtitle ?: '';
                $titleText = $slide->title ?: '';
                $desc = $slide->description ?: '';
                $btnText = $slide->button_text ?: 'Learn More';
                $slideLink = $slide->link ?: '#';
            @endphp
            <div class="hero-slide {{ $index === 0 ? 'active' : '' }}">
                <div class="slide-bg" style="background-image: linear-gradient(180deg, rgba(15, 23, 42, 0.75) 0%, rgba(15, 23, 42, 0.55) 50%, rgba(15, 23, 42, 0.8) 100%), url('{{ asset('storage/' . $slide->image) }}');"></div>
                <div class="hero-content">
                    <div class="hero-inner">
                        @if($badgeText)
                        <div class="hero-badge animate-item">
                            <i class="fa-solid fa-award"></i>
                            {{ $badgeText }}
                        </div>
                        @endif
                        @if($titleText)
                        <h1 class="hero-title animate-item">
                            {{ $titleText }}
                        </h1>
                        @endif
                        @if($desc)
                        <p class="hero-desc animate-item">{{ $desc }}</p>
                        @endif
                        <div class="hero-actions animate-item">
                            <a href="{{ $slideLink }}" class="btn btn-primary btn-lg"><i class="fa-solid fa-arrow-right"></i> {{ $btnText }}</a>
                            <a href="/contact" class="btn btn-outline-light btn-lg"><i class="fa-solid fa-envelope"></i> Request a Quote</a>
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

        const container = document.querySelector('.hero-section');
        if (container) {
            container.addEventListener('mouseenter', stopSlideTimer);
            container.addEventListener('mouseleave', startSlideTimer);
        }

        startSlideTimer();
    });
</script>

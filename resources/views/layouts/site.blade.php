<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __t('nav.home', 'Home')) | {{ $siteBasic['website_name'] }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @if (!empty($siteBasic['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $siteBasic['favicon']) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>

<body
    style="--primary: {{ $siteColors['primary'] }}; --accent: {{ $siteColors['accent'] }}; --accent-hover: {{ $siteColors['accent_hover'] }}; --accent-light: {{ $siteColors['accent_light'] }}; --dark: {{ $siteColors['dark'] }}; --dark-alt: {{ $siteColors['dark_alt'] }}; --text-main: {{ $siteColors['text_main'] }}; --text-muted: {{ $siteColors['text_muted'] }}; --gold: {{ $siteColors['gold'] }};">
    @php
        $topBanner = \App\Models\HeaderBanner::where('status', 'active')->first();
        $navMenu = \App\Models\Menu::where('location', 'header')->first();
        $footerQuickLinks = \App\Models\Menu::where('location', 'footer_column_1')->first();
        $footerConfig = \App\Models\FooterContent::where('status', 'active')->first();
        $contactInfo = \App\Models\ContactConfig::first();
        $currentLocale = app()->getLocale();
    @endphp

    <!-- Language Switcher Bar -->
    <div class="lang-bar">
        <a href="{{ route('lang.switch', 'en') }}" class="{{ $currentLocale === 'en' ? 'active' : '' }}"><img
                src="https://flagcdn.com/16x12/gb.png" srcset="https://flagcdn.com/32x24/gb.png 2x" alt=""
                class="flag-img"> EN</a>
        <a href="{{ route('lang.switch', 'ru') }}" class="{{ $currentLocale === 'ru' ? 'active' : '' }}"><img
                src="https://flagcdn.com/16x12/ru.png" srcset="https://flagcdn.com/32x24/ru.png 2x" alt=""
                class="flag-img"> RU</a>
        <a href="{{ route('lang.switch', 'de') }}" class="{{ $currentLocale === 'de' ? 'active' : '' }}"><img
                src="https://flagcdn.com/16x12/de.png" srcset="https://flagcdn.com/32x24/de.png 2x" alt=""
                class="flag-img"> DE</a>
        <a href="{{ route('lang.switch', 'fr') }}" class="{{ $currentLocale === 'fr' ? 'active' : '' }}"><img
                src="https://flagcdn.com/16x12/fr.png" srcset="https://flagcdn.com/32x24/fr.png 2x" alt=""
                class="flag-img"> FR</a>
        <a href="{{ route('lang.switch', 'it') }}" class="{{ $currentLocale === 'it' ? 'active' : '' }}"><img
                src="https://flagcdn.com/16x12/it.png" srcset="https://flagcdn.com/32x24/it.png 2x" alt=""
                class="flag-img"> IT</a>
    </div>

    <!-- Top Bar -->
    @if (($siteSettings['show_top_bar'] ?? '1') === '1')
        <div class="top-bar">
            <div class="container">
                <div class="top-bar-left">
                    <span><i class="fa-solid fa-phone"></i>
                        {{ $siteBasic['contact_phone'] ?: ($contactInfo ? $contactInfo->phone : '+880-2-9262163') }}</span>
                    <span><i class="fa-solid fa-envelope"></i>
                        {{ $siteBasic['contact_email'] ?: ($contactInfo ? $contactInfo->email : 'info@texeurop.com') }}</span>
                    <span><i class="fa-solid fa-location-dot"></i>
                        {{ $siteBasic['contact_address'] ?: ($contactInfo ? $contactInfo->address : 'Dhaka, Bangladesh') }}</span>
                </div>
                <div class="top-bar-right">
                    @if ($footerConfig && !empty($footerConfig->content_json['facebook_link']))
                        <a href="{{ $footerConfig->content_json['facebook_link'] }}" target="_blank"
                            class="top-bar-social"><i class="fa-brands fa-facebook-f"></i></a>
                    @endif
                    @if ($footerConfig && !empty($footerConfig->content_json['linkedin_link']))
                        <a href="{{ $footerConfig->content_json['linkedin_link'] }}" target="_blank"
                            class="top-bar-social"><i class="fa-brands fa-linkedin-in"></i></a>
                    @endif
                    @if ($footerConfig && !empty($footerConfig->content_json['twitter_link']))
                        <a href="{{ $footerConfig->content_json['twitter_link'] }}" target="_blank"
                            class="top-bar-social"><i class="fa-brands fa-twitter"></i></a>
                    @endif
                    <a href="#" class="top-bar-social"><i class="fa-brands fa-youtube"></i></a>
                    <a href="/contact" class="top-bar-cta"><i class="fa-solid fa-paper-plane"></i>
                        {{ __t('nav.get_quote', 'Get a Quote') }}</a>
                </div>
            </div>
        </div>
    @endif

    <!-- Certification Banner -->
    @php
        $certBanner = cbFirst('cert_banner');
        $showCertBanner = \App\Models\SiteSetting::get('show_cert_banner', '1') === '1';
    @endphp
    @if ($certBanner && $showCertBanner)
        <div class="cert-banner">
            <div class="container">
                <div class="cert-banner-inner">
                    <div class="cert-badges">
                        @php
                            $badgeIcons = [
                                'oeko-tex' => 'fa-solid fa-leaf',
                                'gots' => 'fa-solid fa-seedling',
                                'wrap' => 'fa-solid fa-check-double',
                                'bsci' => 'fa-solid fa-shield-halved',
                                'sedex' => 'fa-solid fa-certificate',
                                'iso' => 'fa-solid fa-award',
                                'leed' => 'fa-solid fa-building',
                                'grs' => 'fa-solid fa-recycle',
                                'default' => 'fa-solid fa-certificate',
                            ];
                        @endphp
                        @foreach (explode(',', $certBanner->subtitle ?? 'OEKO-TEX,GOTS,WRAP') as $badge)
                            @php
                                $badge = trim($badge);
                                $badgeKey = strtolower(str_replace([' ', '-'], ['-', '-'], $badge));
                                $icon =
                                    $badgeIcons[$badgeKey] ??
                                    ($badgeIcons[Str::slug($badge)] ?? $badgeIcons['default']);
                            @endphp
                            <span class="cert-badge"><i class="{{ $icon }}"></i> {{ $badge }}</span>
                        @endforeach
                    </div>
                    <div class="cert-banner-text">
                        <i class="{{ $certBanner->icon }}"></i>
                        <span>{!! $certBanner->content !!}</span>
                    </div>
                    <a href="{{ $certBanner->url }}"
                        class="cert-banner-link">{{ __t('topbar.learn_more', 'Learn More') }} <i
                            class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    @endif

    <!-- Primary Navigation -->
    <header class="site-header">
        <div class="header-container">
            <a href="/" class="logo">
                @if (!empty($siteBasic['logo']))
                    <img src="{{ asset('storage/' . $siteBasic['logo']) }}" alt="{{ $siteBasic['website_name'] }}">
                @else
                    <div class="logo-icon">
                        <span
                            style="font-family: var(--font-heading); font-size: 28px; font-weight: 800; color: #fff; line-height: 1;">T</span>
                    </div>
                @endif
                <div class="logo-text-wrap">
                    <div class="logo-text">
                        {{ !empty($siteBasic['website_name']) ? $siteBasic['website_name'] : 'TEXEUROP' }}
                    </div>
                    <div class="logo-subtitle">{{ $siteBasic['website_tagline'] ?: 'Global Textile & Apparel' }}</div>
                </div>
            </a>

            <nav>
                <ul class="nav-menu">
                    @if ($navMenu && is_array($navMenu->items))
                        @foreach ($navMenu->items as $itemIdx => $item)
                            @php
                                $hasChildren = !empty($item['children']);
                                $itemTitle = __t(
                                    'content.menu.' . $navMenu->id . '.item_' . $itemIdx . '.title',
                                    $item['title'] ?? '',
                                );
                            @endphp
                            <li class="nav-item">
                                <a href="{{ $item['url'] }}" target="{{ $item['target'] ?? '_self' }}"
                                    class="nav-link {{ ($item['url'] === '/' ? Request::is('/') : Request::is(trim($item['url'], '/'))) ? 'active' : '' }}">
                                    {{ $itemTitle }}
                                    @if ($hasChildren)
                                        <i class="fa-solid fa-chevron-down" style="font-size: 9px;"></i>
                                    @endif
                                </a>
                                @if ($hasChildren)
                                    <ul class="dropdown-menu">
                                        @foreach ($item['children'] as $childIdx => $child)
                                            @php
                                                $childTitle = __t(
                                                    'content.menu.' .
                                                        $navMenu->id .
                                                        '.item_' .
                                                        $itemIdx .
                                                        '.child_' .
                                                        $childIdx .
                                                        '.title',
                                                    $child['title'] ?? '',
                                                );
                                            @endphp
                                            <li class="dropdown-item">
                                                <a href="{{ $child['url'] }}"
                                                    target="{{ $child['target'] ?? '_self' }}">{{ $childTitle }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    @endif
                </ul>

                <!-- Mobile Language Switcher -->
                <div class="mobile-lang-switcher">
                    @foreach (['en' => ['GB', 'EN'], 'ru' => ['RU', 'RU'], 'de' => ['DE', 'DE'], 'fr' => ['FR', 'FR'], 'it' => ['IT', 'IT']] as $code => $info)
                        <a href="{{ route('lang.switch', $code) }}"
                            class="lang-link {{ $currentLocale === $code ? 'active' : '' }}"
                            title="{{ $info[1] }}"><img
                                src="https://flagcdn.com/16x12/{{ strtolower($info[0]) }}.png"
                                srcset="https://flagcdn.com/32x24/{{ strtolower($info[0]) }}.png 2x" alt=""
                                class="flag-img"> {{ $info[1] }}</a>
                    @endforeach
                </div>
            </nav>

            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Navigation">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <!-- Mobile Nav Overlay -->
    <div class="nav-overlay" id="navOverlay"></div>

    <!-- Main Content -->
    <main>
        @if (session('success'))
            <div class="container" style="margin-top: 20px;">
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="container" style="margin-top: 20px;">
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="site-footer">
        <!-- Rainbow Accent Bar -->
        <div class="footer-accent-bar"></div>

        <div class="footer-main">
            <div class="container">
                <div class="footer-grid">
                    <!-- About Column -->
                    <div class="footer-column footer-about">
                        <h4>{{ $siteBasic['website_name'] ?: 'TexEurop' }}</h4>
                        <p>{{ $siteBasic['company_description'] ?: 'Premier B2B platform connecting global buyers with Bangladesh\'s world-class garment manufacturers. Trusted by leading brands worldwide for quality, compliance, and sustainability.' }}
                        </p>
                        @if (!empty($siteBasic['footer_logo']))
                            <img src="{{ asset('storage/' . $siteBasic['footer_logo']) }}"
                                alt="{{ $siteBasic['website_name'] }}"
                                style="height: 30px; max-width: 120px; object-fit: contain; margin-top: 16px; opacity: 0.7;">
                        @endif
                        <div class="social-links">
                            @if ($footerConfig && !empty($footerConfig->content_json['facebook_link']))
                                <a href="{{ $footerConfig->content_json['facebook_link'] }}" target="_blank"
                                    class="social-link"><i class="fa-brands fa-facebook-f"></i></a>
                            @endif
                            @if ($footerConfig && !empty($footerConfig->content_json['twitter_link']))
                                <a href="{{ $footerConfig->content_json['twitter_link'] }}" target="_blank"
                                    class="social-link"><i class="fa-brands fa-twitter"></i></a>
                            @endif
                            @if ($footerConfig && !empty($footerConfig->content_json['linkedin_link']))
                                <a href="{{ $footerConfig->content_json['linkedin_link'] }}" target="_blank"
                                    class="social-link"><i class="fa-brands fa-linkedin-in"></i></a>
                            @endif
                            <a href="#" class="social-link"><i class="fa-brands fa-youtube"></i></a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="footer-column">
                        <h4>{{ __t('footer.quick_links', 'Quick Links') }}</h4>
                        <ul class="footer-links">
                            @if ($footerQuickLinks && is_array($footerQuickLinks->items))
                                @foreach ($footerQuickLinks->items as $flItem)
                                    <li><a href="{{ $flItem['url'] ?? '#' }}">{{ $flItem['title'] ?? '' }}</a></li>
                                @endforeach
                            @endif
                        </ul>
                    </div>

                    <!-- Contact Info -->
                    <div class="footer-column">
                        <h4>{{ __t('footer.contact_us', 'Contact Us') }}</h4>
                        <ul class="footer-links">
                            @php
                                $address =
                                    $siteBasic['contact_address'] ?:
                                    ($contactInfo
                                        ? $contactInfo->address
                                        : 'Vogra, Joydevpur, Gazipur, Bangladesh');
                                $phone =
                                    $siteBasic['contact_phone'] ?:
                                    ($contactInfo
                                        ? $contactInfo->phone
                                        : '+880-2-9262163');
                                $email =
                                    $siteBasic['contact_email'] ?:
                                    ($contactInfo
                                        ? $contactInfo->email
                                        : 'info@texeurop.com');
                            @endphp
                            <li>
                                <a href="javascript:void(0)">
                                    <i class="fa-solid fa-location-dot"
                                        style="color: var(--accent); width: 16px; text-align: center;"></i>
                                    {{ $address }}
                                </a>
                            </li>
                            <li>
                                <a href="tel:{{ $phone }}">
                                    <i class="fa-solid fa-phone"
                                        style="color: var(--teal); width: 16px; text-align: center;"></i>
                                    {{ $phone }}
                                </a>
                            </li>
                            <li>
                                <a href="mailto:{{ $email }}">
                                    <i class="fa-solid fa-envelope"
                                        style="color: var(--purple); width: 16px; text-align: center;"></i>
                                    {{ $email }}
                                </a>
                            </li>
                        </ul>

                        <!-- Newsletter -->
                        <div class="footer-newsletter">
                            <h4 style="margin-top: 24px; font-size: 14px;">
                                {{ __t('footer.stay_updated', 'Stay Updated') }}</h4>
                            <form class="footer-newsletter-form" onsubmit="return false;">
                                <input type="email" class="footer-newsletter-input"
                                    placeholder="{{ __t('footer.email_placeholder', 'Your email address') }}">
                                <button type="submit" class="footer-newsletter-btn"><i
                                        class="fa-solid fa-paper-plane"></i></button>
                            </form>
                        </div>
                    </div>

                    <!-- Industry Stats + CTA -->
                    <div class="footer-column footer-subscribe">
                        <h4>{{ __t('footer.rmg_heading', 'Bangladesh RMG') }}</h4>
                        <p
                            style="font-size: 13px; color: rgba(255,255,255,0.45); line-height: 1.7; margin-bottom: 20px;">
                            {{ __t('footer.rmg_desc', "The world's 2nd largest apparel exporter with 4,500+ factories, 4M+ skilled workers, and 230+ LEED-certified green factories.") }}
                        </p>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 24px;">
                            @foreach (cbGroup('footer_stat') as $fstat)
                                <div class="footer-stat-card">
                                    <div class="footer-stat-num">{{ $fstat->title }}</div>
                                    <div class="footer-stat-label">{{ $fstat->content }}</div>
                                </div>
                            @endforeach
                        </div>
                        <a href="/contact" class="nav-cta" style="width: 100%; justify-content: center;"><i
                                class="fa-solid fa-rocket"></i>
                            {{ __t('footer.start_sourcing', 'Start Sourcing Today') }}</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container"
                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div>
                    {{ $footerConfig ? $footerConfig->content_json['copyright'] ?? '' : '© ' . date('Y') . ' ' . ($siteBasic['copyright_text'] ?: 'TexEurop Ltd.') . '. ' . __t('footer.all_rights', 'All Rights Reserved') . '.' }}
                </div>
                <div class="footer-bottom-links">
                    <a href="/contact">{{ __t('footer.contact', 'Contact') }}</a>
                    <a href="/privacy-policy">{{ __t('footer.privacy_policy', 'Privacy Policy') }}</a>
                    <a href="/terms-conditions">{{ __t('footer.terms_of_service', 'Terms of Service') }}</a>
                    <a href="/admin/login">{{ __t('footer.admin', 'Admin') }}</a>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')

    <!-- Dark Mode Toggle -->
    <button class="dark-mode-toggle" id="darkModeToggle" aria-label="Toggle Dark Mode">
        <span class="icon-moon"><i class="fa-solid fa-moon"></i></span>
        <span class="icon-sun"><i class="fa-solid fa-sun"></i></span>
    </button>

    <!-- Back to Top -->
    <button class="back-to-top" id="backToTop" aria-label="Back to Top">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script>
        (function() {
            // Dark mode
            const toggle = document.getElementById('darkModeToggle');
            const body = document.body;
            const STORAGE_KEY = 'texeurop-dark-mode';
            if (localStorage.getItem(STORAGE_KEY) === 'true') body.classList.add('dark-mode');
            toggle.addEventListener('click', function() {
                body.classList.toggle('dark-mode');
                localStorage.setItem(STORAGE_KEY, body.classList.contains('dark-mode'));
            });

            // Header scroll logic for homepage
            const header = document.querySelector('.site-header');
            const isHomepage = {{ Request::is('/') ? 'true' : 'false' }};

            if (isHomepage && header) {
                function handleHeaderScroll() {
                    if (window.scrollY > 50) {
                        header.classList.add('header-scrolled');
                    } else {
                        header.classList.remove('header-scrolled');
                    }
                }

                window.addEventListener('scroll', handleHeaderScroll);
                handleHeaderScroll();
            }

            // Mobile menu
            const mobileToggle = document.getElementById('mobileMenuToggle');
            const nav = document.querySelector('nav');
            const overlay = document.getElementById('navOverlay');

            function closeNav() {
                mobileToggle.classList.remove('active');
                nav.classList.remove('open');
                overlay.classList.remove('active');
                body.style.overflow = '';
            }

            function openNav() {
                mobileToggle.classList.add('active');
                nav.classList.add('open');
                overlay.classList.add('active');
                body.style.overflow = 'hidden';
            }
            mobileToggle.addEventListener('click', function() {
                nav.classList.contains('open') ? closeNav() : openNav();
            });
            overlay.addEventListener('click', closeNav);

            // Mobile dropdown toggle
            document.querySelectorAll('.nav-item').forEach(function(item) {
                const link = item.querySelector('.nav-link');
                const dropdown = item.querySelector('.dropdown-menu');
                if (dropdown) {
                    link.addEventListener('click', function(e) {
                        if (window.innerWidth <= 768) {
                            e.preventDefault();
                            item.classList.toggle('dropdown-open');
                        }
                    });
                }
            });
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) closeNav();
            });

            // Back to top
            const backToTop = document.getElementById('backToTop');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 400) {
                    backToTop.classList.add('visible');
                } else {
                    backToTop.classList.remove('visible');
                }
            });
            backToTop.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Gallery filter tabs
            const tabs = document.querySelectorAll('.gallery-tab');
            const items = document.querySelectorAll('.gallery-zoom-item');
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    tabs.forEach(function(t) {
                        t.classList.remove('active');
                    });
                    tab.classList.add('active');
                    var filter = tab.dataset.filter;
                    items.forEach(function(item) {
                        if (filter === 'all' || item.dataset.category === filter) {
                            item.classList.remove('hidden');
                        } else {
                            item.classList.add('hidden');
                        }
                    });
                });
            });

            // Video lightbox
            var videoLightbox = document.getElementById('videoLightbox');
            var videoFrame = document.getElementById('videoFrame');
            var videoTitle = document.getElementById('videoTitle');
            var videoClose = document.getElementById('videoClose');
            var videoBackdrop = document.getElementById('videoBackdrop');
            if (videoLightbox) {
                document.querySelectorAll('.video-item').forEach(function(item) {
                    item.addEventListener('click', function() {
                        videoFrame.src = item.dataset.video;
                        videoTitle.textContent = item.dataset.title;
                        videoLightbox.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    });
                });

                function closeVideoLightbox() {
                    videoLightbox.classList.remove('active');
                    videoFrame.src = '';
                    document.body.style.overflow = '';
                }
                if (videoClose) videoClose.addEventListener('click', closeVideoLightbox);
                if (videoBackdrop) videoBackdrop.addEventListener('click', closeVideoLightbox);
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && videoLightbox.classList.contains('active')) closeVideoLightbox();
                });
            }
        })();
    </script>

    <!-- Lightbox -->
    <div class="lightbox-overlay" id="lightbox">
        <button class="lightbox-close" id="lightboxClose">&times;</button>
        <button class="lightbox-nav lightbox-prev" id="lightboxPrev"><i
                class="fa-solid fa-chevron-left"></i></button>
        <button class="lightbox-nav lightbox-next" id="lightboxNext"><i
                class="fa-solid fa-chevron-right"></i></button>
        <img src="" alt="" id="lightboxImg">
        <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>

    <script>
        (function() {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightboxImg');
            const lightboxCaption = document.getElementById('lightboxCaption');
            let items = [],
                currentIndex = 0;

            function openLightbox(index) {
                items = Array.from(document.querySelectorAll('.gallery-zoom-item'));
                currentIndex = index;
                updateLightbox();
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.classList.remove('active');
                document.body.style.overflow = '';
            }

            function updateLightbox() {
                const item = items[currentIndex];
                const img = item.querySelector('img');
                lightboxImg.src = img.src;
                lightboxImg.alt = img.alt;
                lightboxCaption.textContent = item.dataset.caption || '';
            }
            document.querySelectorAll('.gallery-zoom-item').forEach(function(item, index) {
                item.addEventListener('click', function() {
                    openLightbox(index);
                });
            });
            document.getElementById('lightboxClose').addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', function(e) {
                if (e.target === lightbox) closeLightbox();
            });
            document.getElementById('lightboxPrev').addEventListener('click', function() {
                currentIndex = (currentIndex - 1 + items.length) % items.length;
                updateLightbox();
            });
            document.getElementById('lightboxNext').addEventListener('click', function() {
                currentIndex = (currentIndex + 1) % items.length;
                updateLightbox();
            });
            document.addEventListener('keydown', function(e) {
                if (!lightbox.classList.contains('active')) return;
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowLeft') {
                    currentIndex = (currentIndex - 1 + items.length) % items.length;
                    updateLightbox();
                }
                if (e.key === 'ArrowRight') {
                    currentIndex = (currentIndex + 1) % items.length;
                    updateLightbox();
                }
            });
        })();
    </script>
</body>

</html>

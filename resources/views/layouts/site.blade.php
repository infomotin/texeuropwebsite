<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('nav.home')) | TexEurop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <style>
        .lang-bar { position: fixed; top: 50%; right: 0; transform: translateY(-50%); z-index: 9999; display: flex; flex-direction: column; border-radius: 8px 0 0 8px; overflow: hidden; box-shadow: -2px 0 12px rgba(0,0,0,0.15); }
        .lang-bar a { display: flex; align-items: center; gap: 6px; padding: 8px 12px; font-size: 11px; font-weight: 600; text-decoration: none; color: #fff; background: var(--primary, #003849); border-bottom: 1px solid rgba(255,255,255,0.1); transition: all 0.2s; white-space: nowrap; }
        .lang-bar a:last-child { border-bottom: none; }
        .lang-bar a:hover { background: var(--accent, #107eb6); padding-left: 16px; }
        .lang-bar a.active { background: var(--accent, #107eb6); font-weight: 800; }
        .lang-bar a .flag { font-size: 16px; line-height: 1; }
        @media (max-width: 768px) {
            .lang-bar { top: auto; bottom: 80px; right: 10px; flex-direction: row; border-radius: 8px; }
            .lang-bar a { padding: 8px 10px; border-bottom: none; border-right: 1px solid rgba(255,255,255,0.1); font-size: 10px; flex-direction: column; gap: 2px; }
            .lang-bar a:last-child { border-right: none; }
            .lang-bar a .flag { font-size: 18px; }
        }
    </style>
    @yield('styles')
</head>
<body style="--primary: {{ $siteColors['primary'] }}; --accent: {{ $siteColors['accent'] }}; --accent-hover: {{ $siteColors['accent_hover'] }}; --accent-light: {{ $siteColors['accent_light'] }}; --dark: {{ $siteColors['dark'] }}; --dark-alt: {{ $siteColors['dark_alt'] }}; --text-main: {{ $siteColors['text_main'] }}; --text-muted: {{ $siteColors['text_muted'] }}; --gold: {{ $siteColors['gold'] }};">
    @php
        $topBanner = \App\Models\HeaderBanner::where('status', 'active')->first();
        $navMenu = \App\Models\Menu::where('location', 'header')->first();
        $footerConfig = \App\Models\FooterContent::where('status', 'active')->first();
        $contactInfo = \App\Models\ContactConfig::first();
        $currentLocale = app()->getLocale();
    @endphp

    <!-- Language Switcher Bar -->
    <div class="lang-bar">
        <a href="{{ route('lang.switch', 'en') }}" class="{{ $currentLocale === 'en' ? 'active' : '' }}"><span class="flag">🇬🇧</span> EN</a>
        <a href="{{ route('lang.switch', 'ru') }}" class="{{ $currentLocale === 'ru' ? 'active' : '' }}"><span class="flag">🇷🇺</span> RU</a>
        <a href="{{ route('lang.switch', 'de') }}" class="{{ $currentLocale === 'de' ? 'active' : '' }}"><span class="flag">🇩🇪</span> DE</a>
        <a href="{{ route('lang.switch', 'fr') }}" class="{{ $currentLocale === 'fr' ? 'active' : '' }}"><span class="flag">🇫🇷</span> FR</a>
        <a href="{{ route('lang.switch', 'it') }}" class="{{ $currentLocale === 'it' ? 'active' : '' }}"><span class="flag">🇮🇹</span> IT</a>
    </div>

    <!-- Top Bar -->
    @if(($siteSettings['show_top_bar'] ?? '1') === '1')
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-left">
                <span><i class="fa-solid fa-phone"></i> {{ $contactInfo ? $contactInfo->phone : '+880 2-XXXXXXX' }}</span>
                <span><i class="fa-solid fa-envelope"></i> {{ $contactInfo ? $contactInfo->email : 'info@texeurop.com' }}</span>
                <span><i class="fa-solid fa-location-dot"></i> {{ $contactInfo ? $contactInfo->address : __('footer.headquarters') }}</span>
            </div>
            <div class="top-bar-right">
                @if($footerConfig && !empty($footerConfig->content_json['facebook_link']))
                    <a href="{{ $footerConfig->content_json['facebook_link'] }}" target="_blank" class="top-bar-social"><i class="fa-brands fa-facebook-f"></i></a>
                @endif
                @if($footerConfig && !empty($footerConfig->content_json['linkedin_link']))
                    <a href="{{ $footerConfig->content_json['linkedin_link'] }}" target="_blank" class="top-bar-social"><i class="fa-brands fa-linkedin-in"></i></a>
                @endif
                @if($footerConfig && !empty($footerConfig->content_json['twitter_link']))
                    <a href="{{ $footerConfig->content_json['twitter_link'] }}" target="_blank" class="top-bar-social"><i class="fa-brands fa-x-twitter"></i></a>
                @endif
                <a href="#" class="top-bar-social"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>
    </div>
    @endif

    <!-- Header Banner -->
    @if($topBanner)
        <div style="background: linear-gradient(90deg, var(--accent) 0%, var(--primary) 100%); color: #fff; padding: 10px 20px; font-size: 13px; font-weight: 500; text-align: center;">
            <div class="container" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
                <span><i class="fa-solid fa-bullhorn"></i> <strong>{{ $topBanner->title }}:</strong> {{ $topBanner->content }}</span>
                @if($topBanner->link)
                    <a href="{{ $topBanner->link }}" style="text-decoration: underline; color: #fff; font-weight: bold; margin-left: 10px;">{{ __('topbar.learn_more') }}</a>
                @endif
            </div>
        </div>
    @endif

    <!-- Primary Navigation -->
    <header class="site-header">
        <div class="header-container">
            <a href="/" class="logo">
                <div>
                    <div class="logo-text">TEX<span>EUROP</span></div>
                    <div style="font-size: 9px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 2px; margin-top: -2px;">{{ __('topbar.logo_subtitle') }}</div>
                </div>
            </a>

            <nav>
                <ul class="nav-menu">
                    <li><a href="/" class="nav-link {{ Request::is('/') ? 'active' : '' }}">{{ __('nav.home') }}</a></li>

                    @if($navMenu && is_array($navMenu->items))
                        @foreach($navMenu->items as $item)
                            @if(strtolower($item['title'] ?? '') === 'home' || $item['url'] === '/')
                                @continue
                            @endif
                            @php
                                $hasChildren = !empty($item['children']);
                            @endphp
                            <li class="nav-item">
                                <a href="{{ $item['url'] }}" target="{{ $item['target'] ?? '_self' }}" class="nav-link">
                                    {{ $item['title'] }}
                                    @if($hasChildren)
                                        <i class="fa-solid fa-chevron-down" style="font-size: 9px;"></i>
                                    @endif
                                </a>
                                @if($hasChildren)
                                    <ul class="dropdown-menu">
                                        @foreach($item['children'] as $child)
                                            <li class="dropdown-item">
                                                <a href="{{ $child['url'] }}" target="{{ $child['target'] ?? '_self' }}">{{ $child['title'] }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    @endif

                    <li><a href="/sustainability" class="nav-link {{ Request::is('sustainability*') ? 'active' : '' }}">{{ __('nav.sustainability') }}</a></li>
                    <li><a href="/catalog" class="nav-link {{ Request::is('catalog*') ? 'active' : '' }}">{{ __('nav.catalog') }}</a></li>
                    <li><a href="/careers" class="nav-link {{ Request::is('careers*') ? 'active' : '' }}">{{ __('nav.careers') }}</a></li>
                    <li><a href="/contact" class="nav-link {{ Request::is('contact*') ? 'active' : '' }}">{{ __('nav.contact') }}</a></li>
                </ul>
            </nav>
            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle Navigation">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <!-- Mobile Nav Overlay -->
    <div class="nav-overlay" id="navOverlay"></div>

    <!-- Main Content -->
    <main>
        @if(session('success'))
            <div class="container" style="margin-top: 20px;">
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="container" style="margin-top: 20px;">
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- About Column -->
                <div class="footer-column footer-about">
                    <h4>{{ __('footer.about_title') }}</h4>
                    <p>{{ __('footer.about_text') }}</p>
                    <div class="social-links">
                        @if($footerConfig && !empty($footerConfig->content_json['facebook_link']))
                            <a href="{{ $footerConfig->content_json['facebook_link'] }}" target="_blank" class="social-link"><i class="fa-brands fa-facebook-f"></i></a>
                        @endif
                        @if($footerConfig && !empty($footerConfig->content_json['twitter_link']))
                            <a href="{{ $footerConfig->content_json['twitter_link'] }}" target="_blank" class="social-link"><i class="fa-brands fa-x-twitter"></i></a>
                        @endif
                        @if($footerConfig && !empty($footerConfig->content_json['linkedin_link']))
                            <a href="{{ $footerConfig->content_json['linkedin_link'] }}" target="_blank" class="social-link"><i class="fa-brands fa-linkedin-in"></i></a>
                        @endif
                        <a href="#" class="social-link"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-column">
                    <h4>{{ __('footer.quick_links') }}</h4>
                    <ul class="footer-links">
                        <li><a href="/">{{ __('footer.home') }}</a></li>
                        <li><a href="/catalog">{{ __('footer.product_catalog') }}</a></li>
                        <li><a href="/sustainability">{{ __('footer.sustainability') }}</a></li>
                        <li><a href="/careers">{{ __('footer.careers') }}</a></li>
                        <li><a href="/contact">{{ __('footer.contact_us') }}</a></li>
                        @if($navMenu && is_array($navMenu->items))
                            @foreach(array_slice($navMenu->items, 0, 3) as $item)
                                <li><a href="{{ $item['url'] }}">{{ $item['title'] }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-column">
                    <h4>{{ __('footer.headquarters') }}</h4>
                    <ul class="footer-links">
                        @if($contactInfo)
                            <li style="display: flex; gap: 10px; align-items: flex-start;">
                                <i class="fa-solid fa-location-dot" style="color: var(--accent); margin-top: 4px;"></i>
                                <span>{{ $contactInfo->address }}</span>
                            </li>
                            <li style="display: flex; gap: 10px; align-items: center;">
                                <i class="fa-solid fa-phone" style="color: var(--accent);"></i>
                                <span>{{ $contactInfo->phone }}</span>
                            </li>
                            <li style="display: flex; gap: 10px; align-items: center;">
                                <i class="fa-solid fa-envelope" style="color: var(--accent);"></i>
                                <span>{{ $contactInfo->email }}</span>
                            </li>
                        @else
                            <li>Uttara, Dhaka, Bangladesh</li>
                            <li>info@texeurop.com</li>
                        @endif
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="footer-column footer-subscribe">
                    <h4>{{ __('footer.newsletter') }}</h4>
                    <p>{{ __('footer.newsletter_text') }}</p>
                    <form action="{{ route('site.subscribe') }}" method="POST" class="subscribe-form">
                        @csrf
                        <input type="email" name="email" class="subscribe-input" placeholder="{{ __('footer.email_placeholder') }}" required>
                        <button type="submit" class="subscribe-btn">{{ __('footer.subscribe') }}</button>
                    </form>
                    @error('email')
                        <div style="color: #f87171; font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div>
                    {{ $footerConfig ? ($footerConfig->content_json['copyright'] ?? '') : '© ' . date('Y') . ' TexEurop Ltd. ' . __('footer.all_rights') }}
                </div>
                <div>
                    <a href="/admin/login">{{ __('nav.admin') }}</a>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')

    <!-- Dark Mode Toggle Button -->
    <button class="dark-mode-toggle" id="darkModeToggle" aria-label="Toggle Dark Mode">
        <span class="icon-moon"><i class="fa-solid fa-moon"></i></span>
        <span class="icon-sun"><i class="fa-solid fa-sun"></i></span>
    </button>

    <script>
        (function() {
            // Dark mode toggle
            const toggle = document.getElementById('darkModeToggle');
            const body = document.body;
            const STORAGE_KEY = 'texeurop-dark-mode';

            if (localStorage.getItem(STORAGE_KEY) === 'true') {
                body.classList.add('dark-mode');
            }

            toggle.addEventListener('click', function() {
                body.classList.toggle('dark-mode');
                localStorage.setItem(STORAGE_KEY, body.classList.contains('dark-mode'));
            });

            // Mobile menu toggle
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

            // Close nav on resize to desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) closeNav();
            });

            // Gallery filter tabs
            const tabs = document.querySelectorAll('.gallery-tab');
            const items = document.querySelectorAll('.gallery-zoom-item');
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    tabs.forEach(function(t) { t.classList.remove('active'); });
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

            document.querySelectorAll('.video-item').forEach(function(item) {
                item.addEventListener('click', function() {
                    var url = item.dataset.video;
                    var title = item.dataset.title;
                    videoFrame.src = url;
                    videoTitle.textContent = title;
                    videoLightbox.classList.add('active');
                    document.body.style.overflow = 'hidden';
                });
            });

            function closeVideoLightbox() {
                videoLightbox.classList.remove('active');
                videoFrame.src = '';
                document.body.style.overflow = '';
            }

            videoClose.addEventListener('click', closeVideoLightbox);
            videoBackdrop.addEventListener('click', closeVideoLightbox);
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && videoLightbox.classList.contains('active')) {
                    closeVideoLightbox();
                }
            });
        })();
    </script>

    <!-- Lightbox -->
    <div class="lightbox-overlay" id="lightbox">
        <button class="lightbox-close" id="lightboxClose">&times;</button>
        <button class="lightbox-nav lightbox-prev" id="lightboxPrev"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="lightbox-nav lightbox-next" id="lightboxNext"><i class="fa-solid fa-chevron-right"></i></button>
        <img src="" alt="" id="lightboxImg">
        <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>

    <script>
        (function() {
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightboxImg');
            const lightboxCaption = document.getElementById('lightboxCaption');
            let items = [];
            let currentIndex = 0;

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
                item.addEventListener('click', function() { openLightbox(index); });
            });

            document.getElementById('lightboxClose').addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', function(e) { if (e.target === lightbox) closeLightbox(); });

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
                if (e.key === 'ArrowLeft') { currentIndex = (currentIndex - 1 + items.length) % items.length; updateLightbox(); }
                if (e.key === 'ArrowRight') { currentIndex = (currentIndex + 1) % items.length; updateLightbox(); }
            });
        })();
    </script>
</body>
</html>

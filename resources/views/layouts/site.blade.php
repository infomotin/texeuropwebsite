<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Global Garments Manufacturer') | TexEurop</title>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Public styles resembling urmigroup.com -->
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @yield('styles')
</head>
<body>
    @php
        $topBanner = \App\Models\HeaderBanner::where('status', 'active')->first();
        $navMenu = \App\Models\Menu::where('location', 'header')->first();
        $footerConfig = \App\Models\FooterContent::where('status', 'active')->first();
        $contactInfo = \App\Models\ContactConfig::first();
    @endphp

    <!-- 1. Top Header Banner Alert -->
    @if($topBanner)
        <div style="background-color: var(--primary); color: #ffffff; padding: 10px 20px; font-size: 13px; font-weight: 500; text-align: center; position: relative; z-index: 1100;">
            <div class="container" style="display: flex; justify-content: center; align-items: center; gap: 10px;">
                <span><i class="fa-solid fa-bullhorn"></i> <strong>{{ $topBanner->title }}:</strong> {{ $topBanner->content }}</span>
                @if($topBanner->link)
                    <a href="{{ $topBanner->link }}" style="text-decoration: underline; color: #fff; font-weight: bold; margin-left: 10px;">Learn More</a>
                @endif
            </div>
        </div>
    @endif

    <!-- 2. Primary Navigation Header -->
    <header class="site-header">
        <div class="header-container">
            <a href="/" class="logo">
                TEX<span>EUROP</span>
            </a>
            
            <!-- Navbar Menu from Database Menu Builder -->
            <nav>
                <ul class="nav-menu">
                    <li><a href="/" class="nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a></li>
                    
                    @if($navMenu && is_array($navMenu->items))
                        @foreach($navMenu->items as $item)
                            @php
                                $hasChildren = !empty($item['children']);
                            @endphp
                            
                            <li class="nav-item">
                                <a href="{{ $item['url'] }}" target="{{ $item['target'] ?? '_self' }}" class="nav-link">
                                    {{ $item['title'] }}
                                    @if($hasChildren)
                                        <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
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
                    @else
                        <!-- Fallback menus -->
                        <li><a href="/careers" class="nav-link">Careers</a></li>
                        <li><a href="/contact" class="nav-link">Contact</a></li>
                    @endif
                    
                    <li><a href="/careers" class="nav-link {{ Request::is('careers*') ? 'active' : '' }}">Careers</a></li>
                    <li><a href="/contact" class="nav-link {{ Request::is('contact*') ? 'active' : '' }}">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- 3. Page Main Content -->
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

    <!-- 4. Site Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Column 1: About -->
                <div class="footer-column footer-about">
                    <h4 style="color: #ffffff;">TexEurop Ltd.</h4>
                    <p>Leading apparel exporter and smart manufacturing partner offering GOTS and Oeko-Tex certified organic yarn production and clothing shipments globally.</p>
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
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="footer-column">
                    <h4 style="color: #ffffff;">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="/">Home</a></li>
                        <li><a href="/careers">HR Careers</a></li>
                        <li><a href="/contact">Get In Touch</a></li>
                        @if($navMenu && is_array($navMenu->items))
                            @foreach(array_slice($navMenu->items, 0, 3) as $item)
                                <li><a href="{{ $item['url'] }}">{{ $item['title'] }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>

                <!-- Column 3: Contact Info -->
                <div class="footer-column">
                    <h4 style="color: #ffffff;">Headquarters</h4>
                    <ul class="footer-links" style="color: var(--text-muted); font-size: 14px;">
                        @if($contactInfo)
                            <li style="display: flex; gap: 8px; align-items: flex-start; margin-bottom: 5px;"><i class="fa-solid fa-location-dot" style="color: var(--primary); margin-top: 4px;"></i> <span>{{ $contactInfo->address }}</span></li>
                            <li style="display: flex; gap: 8px; align-items: center; margin-bottom: 5px;"><i class="fa-solid fa-phone" style="color: var(--primary);"></i> <span>{{ $contactInfo->phone }}</span></li>
                            <li style="display: flex; gap: 8px; align-items: center; margin-bottom: 5px;"><i class="fa-solid fa-envelope" style="color: var(--primary);"></i> <span>{{ $contactInfo->email }}</span></li>
                        @else
                            <li>Uttara, Dhaka, Bangladesh</li>
                            <li>info@texeurop.com</li>
                        @endif
                    </ul>
                </div>

                <!-- Column 4: Newsletter -->
                <div class="footer-column footer-subscribe">
                    <h4 style="color: #ffffff;">Newsletter</h4>
                    <p>Subscribe to our corporate mailing list for industry reports and notice board news updates.</p>
                    <form action="{{ route('site.subscribe') }}" method="POST" class="subscribe-form">
                        @csrf
                        <input type="email" name="email" class="subscribe-input" placeholder="Your Email Address" required>
                        <button type="submit" class="subscribe-btn">Subscribe</button>
                    </form>
                    @error('email')
                        <div style="color: #f87171; font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div>
                    {{ $footerConfig ? ($footerConfig->content_json['copyright'] ?? '') : '© ' . date('Y') . ' TexEurop Ltd. All rights reserved.' }}
                </div>
                <div>
                    Powered by <a href="/admin/login" style="color: var(--primary); text-decoration: underline;">TexEurop Control Panel</a>
                </div>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>

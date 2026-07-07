<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | TexEurop Control Panel</title>
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Nalika Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
                    TEX<span style="color: #ffffff;">EUROP</span>
                </a>
            </div>
            
            <nav class="sidebar-menu">
                <!-- Group 1: Overview & Settings -->
                <div class="menu-section">System</div>
                <a href="{{ route('admin.dashboard') }}" class="menu-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i> Dashboard
                </a>
                @if(Auth::user()->hasPermission('view-users'))
                <a href="{{ route('admin.users.index') }}" class="menu-item {{ Route::is('admin.users.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users-gear"></i> User Management
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-roles'))
                <a href="{{ route('admin.roles.index') }}" class="menu-item {{ Route::is('admin.roles.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-shield"></i> Roles & RBAC
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-custom_fields'))
                <a href="{{ route('admin.custom_fields.index') }}" class="menu-item {{ Route::is('admin.custom_fields.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-gears"></i> Form Builder
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-bans'))
                <a href="{{ route('admin.bans.index') }}" class="menu-item {{ Route::is('admin.bans.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-ban"></i> Ban Manager
                </a>
                @endif

                <!-- Group 2: Content Management -->
                <div class="menu-section" style="margin-top: 15px;">Content</div>
                @if(Auth::user()->hasPermission('view-posts'))
                <a href="{{ route('admin.posts.index') }}" class="menu-item {{ Route::is('admin.posts.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-pen"></i> Posts
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-pages'))
                <a href="{{ route('admin.pages.index') }}" class="menu-item {{ Route::is('admin.pages.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-compass-drafting"></i> Page Builder
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-menus'))
                <a href="{{ route('admin.menus.index') }}" class="menu-item {{ Route::is('admin.menus.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-bars-staggered"></i> Menu Builder
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-notices'))
                <a href="{{ route('admin.crud.index', 'notices') }}" class="menu-item {{ request()->is('admin/crud/notices*') ? 'active' : '' }}">
                    <i class="fa-solid fa-bullhorn"></i> Notices
                </a>
                @endif
                <a href="{{ route('admin.translations.index') }}" class="menu-item {{ Route::is('admin.translations.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-language"></i> Translation Manager
                </a>
                <a href="{{ route('admin.content-blocks.index') }}" class="menu-item {{ Route::is('admin.content-blocks.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-cubes"></i> Content Blocks
                </a>

                <!-- Group 3: Design & Layout -->
                <div class="menu-section" style="margin-top: 15px;">Appearance</div>
                <a href="{{ route('admin.basic-settings.index') }}" class="menu-item {{ Route::is('admin.basic-settings.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-globe"></i> Website Setup
                </a>
                @if(Auth::user()->hasPermission('view-sliders'))
                <a href="{{ route('admin.crud.index', 'sliders') }}" class="menu-item {{ request()->is('admin/crud/sliders*') ? 'active' : '' }}">
                    <i class="fa-solid fa-images"></i> Sliders Carousel
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-header_banners'))
                <a href="{{ route('admin.crud.index', 'header_banners') }}" class="menu-item {{ request()->is('admin/crud/header_banners*') ? 'active' : '' }}">
                    <i class="fa-solid fa-rectangle-ad"></i> Header Banner
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-footer_contents'))
                <a href="{{ route('admin.crud.index', 'footer_contents') }}" class="menu-item {{ request()->is('admin/crud/footer_contents*') ? 'active' : '' }}">
                    <i class="fa-solid fa-shoe-prints"></i> Footer Layout
                </a>
                @endif

                <!-- Group 4: Media Galleries -->
                <div class="menu-section" style="margin-top: 15px;">Media</div>
                @if(Auth::user()->hasPermission('view-image_galleries'))
                <a href="{{ route('admin.albums.index') }}" class="menu-item {{ Route::is('admin.albums.*') ? 'active' : '' }}">
                    <i class="fa-regular fa-images"></i> Image Albums
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-image_galleries'))
                <a href="{{ route('admin.crud.index', 'image_galleries') }}" class="menu-item {{ request()->is('admin/crud/image_galleries*') ? 'active' : '' }}">
                    <i class="fa-regular fa-image"></i> Single Images
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-video_galleries'))
                <a href="{{ route('admin.crud.index', 'video_galleries') }}" class="menu-item {{ request()->is('admin/crud/video_galleries*') ? 'active' : '' }}">
                    <i class="fa-solid fa-circle-play"></i> Video Gallery
                </a>
                @endif

                <!-- Group 4b: Product Catalog -->
                <div class="menu-section" style="margin-top: 15px;">Product Catalog</div>
                @if(Auth::user()->hasPermission('view-product_categories'))
                <a href="{{ route('admin.crud.index', 'product_categories') }}" class="menu-item {{ request()->is('admin/crud/product_categories*') ? 'active' : '' }}">
                    <i class="fa-solid fa-tags"></i> Categories
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-products'))
                <a href="{{ route('admin.crud.index', 'products') }}" class="menu-item {{ request()->is('admin/crud/products*') ? 'active' : '' }}">
                    <i class="fa-solid fa-box-open"></i> Products
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-downloadable_documents'))
                <a href="{{ route('admin.crud.index', 'downloadable_documents') }}" class="menu-item {{ request()->is('admin/crud/downloadable_documents*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-arrow-down"></i> Documents
                </a>
                @endif

                <!-- Group 5: Inquiries -->
                <div class="menu-section" style="margin-top: 15px;">Communications</div>
                @if(Auth::user()->hasPermission('view-clients'))
                <a href="{{ route('admin.crud.index', 'clients') }}" class="menu-item {{ request()->is('admin/crud/clients*') ? 'active' : '' }}">
                    <i class="fa-solid fa-handshake"></i> Clients & Partners
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-award_certifications'))
                <a href="{{ route('admin.crud.index', 'award_certifications') }}" class="menu-item {{ request()->is('admin/crud/award_certifications*') ? 'active' : '' }}">
                    <i class="fa-solid fa-award"></i> Awards & Certifications
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-contact_configs'))
                <a href="{{ route('admin.crud.index', 'contact_configs') }}" class="menu-item {{ request()->is('admin/crud/contact_configs*') ? 'active' : '' }}">
                    <i class="fa-regular fa-address-card"></i> Contact Details
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-subscribers'))
                <a href="{{ route('admin.crud.index', 'subscribers') }}" class="menu-item {{ request()->is('admin/crud/subscribers*') ? 'active' : '' }}">
                    <i class="fa-regular fa-envelope"></i> Subscribers
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-contact_submissions'))
                <a href="{{ route('admin.crud.index', 'contact_submissions') }}" class="menu-item {{ request()->is('admin/crud/contact_submissions*') ? 'active' : '' }}">
                    <i class="fa-solid fa-inbox"></i> Submissions
                </a>
                @endif

                <!-- Group 6: HR / Recruitment -->
                <div class="menu-section" style="margin-top: 15px;">Careers</div>
                @if(Auth::user()->hasPermission('view-job_circulars'))
                <a href="{{ route('admin.crud.index', 'job_circulars') }}" class="menu-item {{ request()->is('admin/crud/job_circulars*') ? 'active' : '' }}">
                    <i class="fa-solid fa-briefcase"></i> Job Circulars
                </a>
                @endif
                @if(Auth::user()->hasPermission('view-resumes'))
                <a href="{{ route('admin.resumes.index') }}" class="menu-item {{ Route::is('admin.resumes.*') ? 'active' : '' }}">
                    <i class="fa-regular fa-file-pdf"></i> Resumes / CVs
                </a>
                @endif

                <!-- Group 8: Design & Layout -->
                <div class="menu-section" style="margin-top: 15px;">Design & Layout</div>
                <a href="{{ route('admin.sections.index') }}" class="menu-item {{ Route::is('admin.sections.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-grip"></i> Section Manager
                </a>
                <a href="{{ route('admin.theme.index') }}" class="menu-item {{ Route::is('admin.theme.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-palette"></i> Theme Customizer
                </a>
                <a href="{{ route('admin.optimization.index') }}" class="menu-item {{ Route::is('admin.optimization.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> Image Optimization
                </a>
                <a href="{{ route('admin.developer.index') }}" class="menu-item {{ Route::is('admin.developer.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-code"></i> Developer Dashboard
                </a>
                <a href="{{ route('admin.templates.index') }}" class="menu-item {{ Route::is('admin.templates.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i> Layout Templates
                </a>

                <!-- Group 7: Integrations -->
                <div class="menu-section" style="margin-top: 15px;">Integrations</div>
                @if(Auth::user()->hasPermission('view-live_data_plans'))
                <a href="{{ route('admin.live_data.index') }}" class="menu-item {{ Route::is('admin.live_data.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-share-nodes"></i> Social Planner
                </a>
                @endif
            </nav>
        </aside>
        
        <!-- Main Panel Body -->
        <div class="main-wrapper">
            <header class="header">
                <div class="header-search">
                    <button type="button" id="sidebarToggle" class="sidebar-toggle-btn" title="Toggle Sidebar" style="display:inline-flex;align-items:center;justify-content:center;">
                        <i class="fa-solid fa-bars" style="margin:0;"></i>
                    </button>
                    <span style="color: var(--text-muted); font-size: 13px; margin-left: 12px;">
                        <i class="fa-solid fa-calendar-days"></i> {{ date('l, d F Y') }}
                    </span>
                </div>
                <div class="header-user">
                    <span class="user-name">
                        <i class="fa-regular fa-user" style="color: var(--primary);"></i> {{ Auth::user()->name }}
                    </span>
                    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </button>
                    </form>
                </div>
            </header>
            
            <main class="content-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    @yield('scripts')
    <script>
    (function() {
        const sidebar = document.querySelector('.sidebar');
        const toggle = document.getElementById('sidebarToggle');
        const container = document.querySelector('.admin-container');
        const saved = localStorage.getItem('sidebar_collapsed');
        if (saved === 'true') {
            sidebar.classList.add('collapsed');
            container.classList.add('sidebar-collapsed');
        }
        toggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
            container.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('collapsed'));
        });
    })();
    </script>
</body>
</html>

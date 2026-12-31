<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | TexEurop Control Panel</title>
    @if (!empty($siteBasic['favicon']))
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $siteBasic['favicon']) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom Nalika Theme CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @yield('styles')
    <style>
        .stat-item {
            padding: 12px 20px;
            background: var(--bg-dark);
            border-radius: 8px;
            border: 1px solid var(--border-color);
            font-size: 13px;
        }

        .stat-item .stat-num {
            font-size: 22px;
            font-weight: 700;
            color: #fff;
        }

        .stat-item .stat-label {
            color: var(--text-muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    </style>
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
                <a href="{{ route('admin.dashboard') }}"
                    class="menu-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i> Dashboard
                </a>
                @if (Auth::user()->hasPermission('view-users'))
                    <a href="{{ route('admin.users.index') }}"
                        class="menu-item {{ Route::is('admin.users.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users-gear"></i> User Management
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-roles'))
                    <a href="{{ route('admin.roles.index') }}"
                        class="menu-item {{ Route::is('admin.roles.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-shield"></i> Roles & RBAC
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-custom_fields'))
                    <a href="{{ route('admin.custom_fields.index') }}"
                        class="menu-item {{ Route::is('admin.custom_fields.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-gears"></i> Form Builder
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-bans'))
                    <a href="{{ route('admin.bans.index') }}"
                        class="menu-item {{ Route::is('admin.bans.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-ban"></i> Ban Manager
                    </a>
                @endif

                <!-- Group 2: Content Management -->
                <div class="menu-section" style="margin-top: 15px;">Content</div>
                @if (Auth::user()->hasPermission('view-posts'))
                    <a href="{{ route('admin.posts.index') }}"
                        class="menu-item {{ Route::is('admin.posts.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-pen"></i> Posts
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-pages'))
                    <a href="{{ route('admin.pages.index') }}"
                        class="menu-item {{ Route::is('admin.pages.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-compass-drafting"></i> Page Builder
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-menus'))
                    <a href="{{ route('admin.menus.index') }}"
                        class="menu-item {{ Route::is('admin.menus.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-bars-staggered"></i> Menu Builder
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-notices'))
                    <a href="{{ route('admin.crud.index', 'notices') }}"
                        class="menu-item {{ request()->is('admin/crud/notices*') ? 'active' : '' }}">
                        <i class="fa-solid fa-bullhorn"></i> Notices
                    </a>
                @endif
                <a href="{{ route('admin.translations.index') }}"
                    class="menu-item {{ Route::is('admin.translations.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-language"></i> Translation Manager
                </a>
                <a href="{{ route('admin.content-blocks.index') }}"
                    class="menu-item {{ Route::is('admin.content-blocks.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-cubes"></i> Content Blocks
                </a>

                <!-- Group 3: Design & Layout -->
                <div class="menu-section" style="margin-top: 15px;">Appearance</div>
                <a href="{{ route('admin.basic-settings.index') }}"
                    class="menu-item {{ Route::is('admin.basic-settings.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-globe"></i> Website Setup
                </a>
                @if (Auth::user()->hasPermission('view-sliders'))
                    <a href="{{ route('admin.hero-slider.index') }}"
                        class="menu-item {{ request()->is('admin/hero-slider*') ? 'active' : '' }}">
                        <i class="fa-solid fa-images"></i> Hero Slider
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-header_banners'))
                    <a href="{{ route('admin.crud.index', 'header_banners') }}"
                        class="menu-item {{ request()->is('admin/crud/header_banners*') ? 'active' : '' }}">
                        <i class="fa-solid fa-rectangle-ad"></i> Header Banner
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-footer_contents'))
                    <a href="{{ route('admin.crud.index', 'footer_contents') }}"
                        class="menu-item {{ request()->is('admin/crud/footer_contents*') ? 'active' : '' }}">
                        <i class="fa-solid fa-shoe-prints"></i> Footer Layout
                    </a>
                @endif

                <!-- Group 4: Media Galleries -->
                <div class="menu-section" style="margin-top: 15px;">Media</div>
                @if (Auth::user()->hasPermission('view-image_galleries'))
                    <a href="{{ route('admin.albums.index') }}"
                        class="menu-item {{ Route::is('admin.albums.*') ? 'active' : '' }}">
                        <i class="fa-regular fa-images"></i> Image Albums
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-image_galleries'))
                    <a href="{{ route('admin.crud.index', 'image_galleries') }}"
                        class="menu-item {{ request()->is('admin/crud/image_galleries*') ? 'active' : '' }}">
                        <i class="fa-regular fa-image"></i> Single Images
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-video_galleries'))
                    <a href="{{ route('admin.crud.index', 'video_galleries') }}"
                        class="menu-item {{ request()->is('admin/crud/video_galleries*') ? 'active' : '' }}">
                        <i class="fa-solid fa-circle-play"></i> Video Gallery
                    </a>
                @endif

                <!-- Group 4b: Product Catalog -->
                <div class="menu-section" style="margin-top: 15px;">Product Catalog</div>
                @if (Auth::user()->hasPermission('view-product_categories'))
                    <a href="{{ route('admin.crud.index', 'product_categories') }}"
                        class="menu-item {{ request()->is('admin/crud/product_categories*') ? 'active' : '' }}">
                        <i class="fa-solid fa-tags"></i> Categories
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-products'))
                    <a href="{{ route('admin.crud.index', 'products') }}"
                        class="menu-item {{ request()->is('admin/crud/products*') ? 'active' : '' }}">
                        <i class="fa-solid fa-box-open"></i> Products
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-downloadable_documents'))
                    <a href="{{ route('admin.crud.index', 'downloadable_documents') }}"
                        class="menu-item {{ request()->is('admin/crud/downloadable_documents*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-arrow-down"></i> Documents
                    </a>
                @endif
                <a href="{{ route('admin.dpp.index') }}"
                    class="menu-item {{ Route::is('admin.dpp.*') || Route::is('admin.dpp-crud.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-passport"></i> Digital Product Passports
                </a>
                <div style="padding-left: 20px; margin-top: 5px;">
                    <a href="{{ route('admin.dpp-crud.index', 'dpp-buyers') }}"
                        class="menu-item {{ Route::is('admin.dpp-crud.index') && request()->route('entity') == 'dpp-buyers' ? 'active' : '' }}"
                        style="font-size: 13px;">
                        <i class="fa-solid fa-user-tie"></i> Buyers
                    </a>
                    <a href="{{ route('admin.dpp-crud.index', 'dpp-categories') }}"
                        class="menu-item {{ Route::is('admin.dpp-crud.index') && request()->route('entity') == 'dpp-categories' ? 'active' : '' }}"
                        style="font-size: 13px;">
                        <i class="fa-solid fa-tags"></i> Categories
                    </a>
                    <a href="{{ route('admin.dpp-crud.index', 'dpp-subcategories') }}"
                        class="menu-item {{ Route::is('admin.dpp-crud.index') && request()->route('entity') == 'dpp-subcategories' ? 'active' : '' }}"
                        style="font-size: 13px;">
                        <i class="fa-solid fa-layer-group"></i> Subcategories
                    </a>
                    <a href="{{ route('admin.dpp-crud.index', 'dpp-suppliers') }}"
                        class="menu-item {{ Route::is('admin.dpp-crud.index') && request()->route('entity') == 'dpp-suppliers' ? 'active' : '' }}"
                        style="font-size: 13px;">
                        <i class="fa-solid fa-truck-field"></i> Suppliers
                    </a>
                </div>

                <!-- Group 5: Inquiries -->
                <div class="menu-section" style="margin-top: 15px;">Communications</div>
                @if (Auth::user()->hasPermission('view-clients'))
                    <a href="{{ route('admin.crud.index', 'clients') }}"
                        class="menu-item {{ request()->is('admin/crud/clients*') ? 'active' : '' }}">
                        <i class="fa-solid fa-handshake"></i> Clients & Partners
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-award_certifications'))
                    <a href="{{ route('admin.crud.index', 'award_certifications') }}"
                        class="menu-item {{ request()->is('admin/crud/award_certifications*') ? 'active' : '' }}">
                        <i class="fa-solid fa-award"></i> Awards & Certifications
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-contact_configs'))
                    <a href="{{ route('admin.crud.index', 'contact_configs') }}"
                        class="menu-item {{ request()->is('admin/crud/contact_configs*') ? 'active' : '' }}">
                        <i class="fa-regular fa-address-card"></i> Contact Details
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-subscribers'))
                    <a href="{{ route('admin.crud.index', 'subscribers') }}"
                        class="menu-item {{ request()->is('admin/crud/subscribers*') ? 'active' : '' }}">
                        <i class="fa-regular fa-envelope"></i> Subscribers
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-contact_submissions'))
                    <a href="{{ route('admin.crud.index', 'contact_submissions') }}"
                        class="menu-item {{ request()->is('admin/crud/contact_submissions*') ? 'active' : '' }}">
                        <i class="fa-solid fa-inbox"></i> Submissions
                    </a>
                @endif

                <!-- Group 6: HR / Recruitment -->
                <div class="menu-section" style="margin-top: 15px;">Careers</div>
                @if (Auth::user()->hasPermission('view-job_circulars'))
                    <a href="{{ route('admin.crud.index', 'job_circulars') }}"
                        class="menu-item {{ request()->is('admin/crud/job_circulars*') ? 'active' : '' }}">
                        <i class="fa-solid fa-briefcase"></i> Job Circulars
                    </a>
                @endif
                @if (Auth::user()->hasPermission('view-resumes'))
                    <a href="{{ route('admin.resumes.index') }}"
                        class="menu-item {{ Route::is('admin.resumes.*') ? 'active' : '' }}">
                        <i class="fa-regular fa-file-pdf"></i> Resumes / CVs
                    </a>
                @endif
                {{-- about us --}}
                <div class="menu-section" style="margin-top: 15px;">About Us</div>

                <a href="{{ route('admin.about.index') }}"
                    class="menu-item {{ request()->is('admin/about*') ? 'active' : '' }}">
                    <i class="fa-solid fa-briefcase"></i> Company Overview
                </a>
                <a href="{{ route('admin.factory-tour.index') }}"
                    class="menu-item {{ request()->is('admin/factory-tour*') ? 'active' : '' }}">
                    <i class="fa-solid fa-industry"></i> Factory Tour
                </a>
                <a href="{{ route('admin.resumes.index') }}"
                    class="menu-item {{ Route::is('admin.resumes.*') ? 'active' : '' }}">
                    <i class="fa-regular fa-file-pdf"></i> Resumes / CVs
                </a>

                <!-- Group 8: Design & Layout -->
                <div class="menu-section" style="margin-top: 15px;">Design & Layout</div>
                <a href="{{ route('admin.sections.index') }}"
                    class="menu-item {{ Route::is('admin.sections.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-grip"></i> Section Manager
                </a>
                <a href="{{ route('admin.theme.index') }}"
                    class="menu-item {{ Route::is('admin.theme.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-palette"></i> Theme Customizer
                </a>
                <a href="{{ route('admin.optimization.index') }}"
                    class="menu-item {{ Route::is('admin.optimization.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i> Image Optimization
                </a>
                <a href="{{ route('admin.developer.index') }}"
                    class="menu-item {{ Route::is('admin.developer.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-code"></i> Developer Dashboard
                </a>
                <a href="{{ route('admin.templates.index') }}"
                    class="menu-item {{ Route::is('admin.templates.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-layer-group"></i> Layout Templates
                </a>

                <!-- Group 7: Integrations -->
                <div class="menu-section" style="margin-top: 15px;">Integrations</div>
                @if (Auth::user()->hasPermission('view-live_data_plans'))
                    <a href="{{ route('admin.live_data.index') }}"
                        class="menu-item {{ Route::is('admin.live_data.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-share-nodes"></i> Social Planner
                    </a>
                @endif

                <!-- Group 10: SOC -->
                <div class="menu-section" style="margin-top: 15px;">SOC</div>
                <a href="{{ route('admin.soc.index') }}"
                    class="menu-item {{ Route::is('admin.soc.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-shield-halved"></i> SOC Dashboard
                </a>

                <!-- Group 9: Help & Documentation -->
                <div class="menu-section" style="margin-top: 15px;">Manual</div>
                <a href="{{ route('admin.user-manual') }}"
                    class="menu-item {{ Route::is('admin.user-manual') ? 'active' : '' }}">
                    <i class="fa-solid fa-book"></i> Website User Manual
                </a>
            </nav>
        </aside>

        <!-- Main Panel Body -->
        <div class="main-wrapper">
            <header class="header">
                <div class="header-search" style="display: flex; align-items: center; gap: 15px; flex: 1;">
                    <button type="button" id="sidebarToggle" class="sidebar-toggle-btn" title="Toggle Sidebar"
                        style="display:inline-flex;align-items:center;justify-content:center; flex-shrink: 0;">
                        <i class="fa-solid fa-bars" style="margin:0;"></i>
                    </button>
                    <form action="{{ route('admin.search') }}" method="GET"
                        style="display: flex; align-items: center; position: relative; margin-left: 12px; flex: 1; max-width: 420px;"
                        id="globalSearchForm">
                        <input type="text" name="q" placeholder="Search posts, pages, options, products..."
                            value="{{ request('q') }}"
                            style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12); color: #fff; padding: 6px 12px 6px 36px; border-radius: 20px; font-size: 13px; width: 100%; transition: all 0.3s ease; outline: none;"
                            id="globalSearchInput" autocomplete="off">
                        <i class="fa-solid fa-magnifying-glass"
                            style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,0.4); font-size: 13px;"></i>
                        <div id="searchDropdown"
                            style="display: none; position: absolute; top: calc(100% + 8px); left: 0; right: 0; background: #152036; border: 1px solid rgba(255,255,255,0.15); border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.5); z-index: 1001; max-height: 350px; overflow-y: auto; text-align: left;">
                            <!-- AJAX results populate here -->
                        </div>
                    </form>
                    <span style="color: var(--text-muted); font-size: 13px; flex-shrink: 0;">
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
                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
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

            // Real-time Global AJAX Search
            const searchInput = document.getElementById('globalSearchInput');
            const searchDropdown = document.getElementById('searchDropdown');
            let searchTimeout = null;

            if (searchInput && searchDropdown) {
                searchInput.addEventListener('input', function() {
                    const query = this.value.trim();
                    clearTimeout(searchTimeout);

                    if (query.length < 2) {
                        searchDropdown.style.display = 'none';
                        searchDropdown.innerHTML = '';
                        return;
                    }

                    searchTimeout = setTimeout(function() {
                        fetch('{{ route('admin.search') }}?q=' + encodeURIComponent(query), {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                searchDropdown.innerHTML = '';
                                if (data.length === 0) {
                                    searchDropdown.innerHTML =
                                        '<div style="padding: 12px; color: rgba(255,255,255,0.5); font-size: 13px;"><i class="fa-solid fa-circle-info"></i> No results found</div>';
                                } else {
                                    data.forEach(item => {
                                        const row = document.createElement('a');
                                        row.href = item.url;
                                        row.style.display = 'flex';
                                        row.style.alignItems = 'center';
                                        row.style.gap = '12px';
                                        row.style.padding = '10px 12px';
                                        row.style.borderBottom =
                                            '1px solid rgba(255,255,255,0.06)';
                                        row.style.color = '#fff';
                                        row.style.textDecoration = 'none';
                                        row.style.transition = 'background 0.2s';
                                        row.addEventListener('mouseenter', () => row.style
                                            .background = 'rgba(255,255,255,0.06)');
                                        row.addEventListener('mouseleave', () => row.style
                                            .background = 'transparent');

                                        row.innerHTML = `
                                    <div style="font-size: 14px; color: var(--primary); width: 20px; text-align: center;"><i class="${item.icon}"></i></div>
                                    <div style="flex: 1; min-width: 0;">
                                        <div style="font-weight: 600; font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${item.title}</div>
                                        <div style="font-size: 11px; color: rgba(255,255,255,0.5); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${item.desc}</div>
                                    </div>
                                    <span style="font-size: 9px; padding: 2px 6px; border-radius: 4px; background: rgba(255,255,255,0.1); text-transform: uppercase; font-weight: 700; flex-shrink: 0; color: rgba(255,255,255,0.7);">${item.type}</span>
                                `;
                                        searchDropdown.appendChild(row);
                                    });
                                }
                                searchDropdown.style.display = 'block';
                            });
                    }, 300);
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                        searchDropdown.style.display = 'none';
                    }
                });

                // Re-open dropdown on focus if it has items
                searchInput.addEventListener('focus', function() {
                    if (searchDropdown.children.length > 0 && this.value.trim().length >= 2) {
                        searchDropdown.style.display = 'block';
                    }
                });
            }
        })();
    </script>
</body>

</html>

@extends('layouts/site')

@section('title', __t('content.content_block.131.title', 'News & Resources') . ' - ' . ($siteBasic['website_name'] ?: 'TexEurop'))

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

    .resource-tabs { display: flex; gap: 8px; margin-bottom: 30px; flex-wrap: wrap; }
    .resource-tab {
        padding: 10px 24px; border-radius: 50px; font-size: 13px; font-weight: 600;
        border: 1px solid var(--border); background: var(--white); color: var(--text-muted);
        cursor: pointer; transition: var(--transition);
    }
    .resource-tab:hover { border-color: var(--accent); color: var(--accent); }
    .resource-tab.active { background: var(--accent); color: #fff; border-color: var(--accent); }

    .blog-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .blog-card {
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); overflow: hidden; transition: var(--transition);
    }
    .blog-card:hover { border-color: var(--accent); box-shadow: var(--shadow-md); transform: translateY(-4px); }
    .blog-card-img { height: 200px; overflow: hidden; background: var(--section-alt); }
    .blog-card-img img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
    .blog-card:hover .blog-card-img img { transform: scale(1.05); }
    .blog-card-body { padding: 24px; }
    .blog-card-date { font-size: 12px; color: var(--accent); font-weight: 600; margin-bottom: 8px; }
    .blog-card-body h3 { font-family: 'DM Sans', sans-serif; font-size: 18px; margin-bottom: 8px; }
    .blog-card-body h3 a:hover { color: var(--accent); }
    .blog-card-body p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }

    .notice-list { display: grid; gap: 12px; }
    .notice-item {
        display: flex; align-items: center; gap: 16px; padding: 18px 24px;
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); transition: var(--transition);
    }
    .notice-item:hover { border-color: var(--accent); box-shadow: var(--shadow-sm); }
    .notice-icon {
        width: 44px; height: 44px; min-width: 44px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; color: #fff;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
    }
    .notice-item h4 { font-family: 'DM Sans', sans-serif; font-size: 15px; margin-bottom: 2px; }
    .notice-item p { font-size: 12px; color: var(--text-muted); }
    .notice-date { font-size: 11px; color: var(--text-light); white-space: nowrap; margin-left: auto; }

    .download-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
    .download-card {
        display: flex; align-items: center; gap: 16px; padding: 20px;
        background: var(--white); border: 1px solid var(--border);
        border-radius: var(--radius-lg); transition: var(--transition);
    }
    .download-card:hover { border-color: var(--accent); box-shadow: var(--shadow-md); }
    .download-icon {
        width: 48px; height: 48px; min-width: 48px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; color: #fff;
        background: linear-gradient(135deg, var(--accent), var(--accent-hover));
    }
    .download-card h4 { font-family: 'DM Sans', sans-serif; font-size: 14px; margin-bottom: 2px; }
    .download-card p { font-size: 12px; color: var(--text-muted); }
    .download-card a { font-size: 12px; color: var(--accent); font-weight: 600; }

    .empty-state { text-align: center; padding: 60px 20px; }
    .empty-state i { font-size: 48px; color: var(--text-light); margin-bottom: 16px; }
    .empty-state h3 { font-family: 'DM Sans', sans-serif; font-size: 20px; margin-bottom: 8px; }
    .empty-state p { font-size: 14px; color: var(--text-muted); }

    .pagination-links { display: flex; justify-content: center; gap: 8px; margin-top: 40px; }
    .pagination-links a, .pagination-links span {
        display: inline-flex; align-items: center; justify-content: center;
        width: 40px; height: 40px; border-radius: var(--radius); font-size: 14px; font-weight: 600;
        border: 1px solid var(--border); transition: var(--transition);
    }
    .pagination-links a:hover { background: var(--accent); color: #fff; border-color: var(--accent); }
    .pagination-links .active { background: var(--accent); color: #fff; border-color: var(--accent); }
    .pagination-links .disabled { opacity: 0.4; pointer-events: none; }

    @media (max-width: 1024px) { .blog-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 768px) {
        .page-hero-custom h1 { font-size: 30px; }
        .blog-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="page-hero-custom">
    <div class="hero-inner">
        <div class="breadcrumb"><a href="/">{{ __t('breadcrumb.home', 'Home') }}</a> <span>/</span> <span>{{ __t('resources_page.breadcrumb_resources', 'Resources') }}</span></div>
        <h1>{!! __t('resources_page.title_html', 'News & <span class="highlight">Resources</span>') !!}</h1>
        <p>{{ __t('resources_page.subtitle', 'Industry insights, company news, and downloadable documents from') }} {{ $siteBasic['website_name'] ?: 'TexEurop' }}.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="resource-tabs">
            <button class="resource-tab active" data-tab="blog" onclick="switchTab('blog')">{{ __t('resources_page.tab_blog', 'News & Blog') }}</button>
            <button class="resource-tab" data-tab="notices" onclick="switchTab('notices')">{{ __t('resources_page.tab_notices', 'Notices') }}</button>
            <button class="resource-tab" data-tab="downloads" onclick="switchTab('downloads')">{{ __t('resources_page.tab_downloads', 'Downloads') }}</button>
        </div>

        <div id="tab-blog" class="tab-content">
            @if($posts->count())
                <div class="blog-grid">
                    @foreach($posts as $post)
                    <div class="blog-card">
                        <div class="blog-card-img">
                            @if($post->image)
                                @if(Str::startsWith($post->image, 'http'))
                                    <img src="{{ $post->image }}" alt="{{ $post->title }}">
                                @else
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                                @endif
                            @else
                                <img src="https://images.unsplash.com/photo-1504711434969-e33886168d6c?q=80&w=600" alt="{{ $post->title }}">
                            @endif
                        </div>
                        <div class="blog-card-body">
                            <div class="blog-card-date">{{ $post->created_at->format('M d, Y') }}</div>
                            <h3><a href="#">{{ $post->title }}</a></h3>
                            <p>{{ Str::limit(strip_tags($post->content ?? ''), 120) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($posts->hasPages())
                <div class="pagination-links">
                    @if($posts->onFirstPage())
                        <span class="disabled"><i class="fa-solid fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $posts->previousPageUrl() }}"><i class="fa-solid fa-chevron-left"></i></a>
                    @endif
                    @foreach($posts->getUrlRange(max(1, $posts->currentPage() - 2), min($posts->lastPage(), $posts->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" class="{{ $page == $posts->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                    @endforeach
                    @if($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}"><i class="fa-solid fa-chevron-right"></i></a>
                    @else
                        <span class="disabled"><i class="fa-solid fa-chevron-right"></i></span>
                    @endif
                </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-newspaper"></i>
                    <h3>{{ __t('resources_page.no_articles', 'No articles yet') }}</h3>
                    <p>{{ __t('resources_page.no_articles_desc', 'Check back soon for industry news and company updates.') }}</p>
                </div>
            @endif
        </div>

        <div id="tab-notices" class="tab-content" style="display: none;">
            @if($notices->count())
                <div class="notice-list">
                    @foreach($notices as $notice)
                    <div class="notice-item">
                        <div class="notice-icon"><i class="fa-solid fa-bullhorn"></i></div>
                        <div>
                            <h4>{{ $notice->title }}</h4>
                            <p>{{ Str::limit($notice->content, 100) }}</p>
                        </div>
                        <span class="notice-date">{{ $notice->created_at->format('M d, Y') }}</span>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-bullhorn"></i>
                    <h3>{{ __t('resources_page.no_notices', 'No notices') }}</h3>
                    <p>{{ __t('resources_page.no_notices_desc', 'There are no current notices or announcements.') }}</p>
                </div>
            @endif
        </div>

        <div id="tab-downloads" class="tab-content" style="display: none;">
            @if($documents->count())
                <div class="download-grid">
                    @foreach($documents as $doc)
                    <div class="download-card">
                        <div class="download-icon"><i class="fa-solid {{ $doc->icon ?: 'fa-file-pdf' }}"></i></div>
                        <div>
                            <h4>{{ $doc->title }}</h4>
                            <p>{{ strtoupper($doc->file_type) }} @if($doc->description) &middot; {{ Str::limit($doc->description, 50) }} @endif</p>
                            <a href="{{ asset('storage/' . $doc->file_path) }}" download>{{ __t('resources_page.download', 'Download') }} <i class="fa-solid fa-download" style="font-size: 11px;"></i></a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-file-arrow-down"></i>
                    <h3>{{ __t('resources_page.no_downloads', 'No downloads available') }}</h3>
                    <p>{{ __t('resources_page.no_downloads_desc', 'Downloadable documents will appear here once uploaded.') }}</p>
                </div>
            @endif
        </div>
    </div>
</section>

<section class="cta-section" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); text-align: center; padding: 80px 0;">
    <div class="container">
        <h2 style="font-size: 36px; color: #fff; margin-bottom: 14px;">{{ __t('resources_page.cta_heading', 'Stay Informed') }}</h2>
        <p style="font-size: 16px; color: rgba(255,255,255,0.65); max-width: 560px; margin: 0 auto 32px; line-height: 1.7; position: relative;">{{ __t('resources_page.cta_subtitle', 'Subscribe for the latest industry insights and company updates.') }}</p>
        <form action="{{ route('site.subscribe') }}" method="POST" style="display: flex; gap: 10px; max-width: 450px; margin: 0 auto; position: relative;">
            @csrf
            <input type="email" name="email" placeholder="{{ __t('resources_page.email_placeholder', 'Your email address') }}" required style="flex: 1; padding: 12px 18px; border: none; border-radius: var(--radius); font-size: 14px; font-family: 'DM Sans', sans-serif;">
            <button type="submit" class="btn btn-primary">{{ __t('resources_page.subscribe_btn', 'Subscribe') }}</button>
        </form>
    </div>
</section>
@endsection

@section('scripts')
<script>
    function switchTab(tab) {
        document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.resource-tab').forEach(el => el.classList.remove('active'));
        document.getElementById('tab-' + tab).style.display = 'block';
        document.querySelector('[data-tab="' + tab + '"]').classList.add('active');
    }
</script>
@endsection

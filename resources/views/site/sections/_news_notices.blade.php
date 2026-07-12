<!-- News & Notices -->
<section class="section {{ ($section->bg_type ?? '') === 'alt' ? 'section-bg' : '' }}" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="fa-solid fa-newspaper"></i> {{ __t('news.label', 'Latest Updates') }}</div>
            <h2 class="section-title">{{ __t('news.title', 'News & Insights') }}</h2>
            <p class="section-subtitle">{{ __t('news.subtitle', 'Industry news, company updates, and sourcing insights.') }}</p>
        </div>

        @php
            $posts = \App\Models\Post::where('status', 'published')->latest()->limit(3)->get();
            $posts = $posts->reject(function ($post) { return $post->isBanned(); });
        @endphp

        @if($posts->count())
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px;">
            @foreach($posts as $post)
            <div class="catalog-category-card" style="text-align: left; padding: 0; overflow: hidden;">
                <div style="height: 200px; overflow: hidden;">
                    @if($post->image)
                        @if(Str::startsWith($post->image, 'http'))
                            <img src="{{ $post->image }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @endif
                    @else
                        <img src="https://images.unsplash.com/photo-1504711434969-e33886168d6c?q=80&w=600" alt="{{ $post->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @endif
                </div>
                <div style="padding: 24px;">
                    <div style="font-size: 12px; color: var(--accent); font-weight: 600; margin-bottom: 8px; display: flex; align-items: center; gap: 6px;"><i class="fa-regular fa-calendar"></i> {{ $post->created_at->format('M d, Y') }}</div>
                    <h3 style="font-family: 'DM Sans', sans-serif; font-size: 17px; font-weight: 700; margin-bottom: 8px;">{{ $post->title }}</h3>
                    <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6;">{{ Str::limit(strip_tags($post->content ?? ''), 100) }}</p>
                    <a href="#" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: var(--accent); margin-top: 12px;">{{ __t('news.read_more', 'Read More') }} <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p style="text-align: center; color: var(--text-muted);">{{ __t('news.no_articles', 'No news articles available yet.') }}</p>
        @endif
    </div>
</section>

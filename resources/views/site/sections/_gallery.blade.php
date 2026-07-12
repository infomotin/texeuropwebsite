<!-- Media Gallery -->
<section class="section" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="fa-solid fa-images"></i> {{ __t('gallery.label', 'Gallery') }}</div>
            <h2 class="section-title">{{ __t('gallery.title', 'Media Gallery') }}</h2>
            <p class="section-subtitle">{{ __t('gallery.subtitle', 'Photos and videos from our facilities and events.') }}</p>
        </div>

        @php
            $galleries = \App\Models\ImageGallery::where('status', 'active')->latest()->limit(8)->get();
        @endphp

        @if($galleries->count())
        <div class="gallery-grid">
            @foreach($galleries as $gallery)
                @if($gallery->cover_image)
                <div class="gallery-zoom-item" data-caption="{{ $gallery->title }}">
                    @if(Str::startsWith($gallery->cover_image, 'http'))
                        <img src="{{ $gallery->cover_image }}" alt="{{ $gallery->title }}">
                    @else
                        <img src="{{ asset('storage/' . $gallery->cover_image) }}" alt="{{ $gallery->title }}">
                    @endif
                </div>
                @endif
            @endforeach
        </div>
        @else
        <p style="text-align: center; color: var(--text-muted);">{{ __t('gallery.no_items', 'No gallery items available yet.') }}</p>
        @endif
    </div>
</section>

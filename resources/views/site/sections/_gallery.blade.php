<!-- Media Gallery -->
<section class="section" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="fa-solid fa-images"></i> {{ __t('gallery.label', 'Gallery') }}</div>
            <h2 class="section-title">{{ __t('gallery.title', 'Media Gallery') }}</h2>
            <p class="section-subtitle">{{ __t('gallery.subtitle', 'Photos and videos from our facilities and events.') }}</p>
        </div>

        @php
            $albums = \App\Models\ImageAlbum::with(['images' => function($q) {
                $q->inRandomOrder()->limit(9);
            }])->where('status', 'active')->orderBy('sort_order')->get();

            $allImages = \App\Models\AlbumImage::whereHas('album', function($q) {
                $q->where('status', 'active');
            })->inRandomOrder()->limit(8)->get();
        @endphp

        @if($albums->count())
        <style>
            .gallery-filters { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; margin-bottom: 32px; }
            .gallery-filter-btn { padding: 8px 20px; border-radius: 50px; border: 1px solid var(--border); background: var(--white); color: var(--text-main); font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.3s ease; }
            .gallery-filter-btn:hover, .gallery-filter-btn.active { background: var(--primary); color: #fff; border-color: var(--primary); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(36,202,161,0.3); }
            .gallery-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
            .gallery-item { position: relative; border-radius: var(--radius-lg); overflow: hidden; aspect-ratio: 4/3; cursor: pointer; }
            .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
            .gallery-item:hover img { transform: scale(1.1); }
            .gallery-item-overlay { position: absolute; inset: 0; background: linear-gradient(180deg, transparent 40%, rgba(0,0,0,0.7) 100%); opacity: 0; transition: opacity 0.4s ease; display: flex; flex-direction: column; justify-content: flex-end; padding: 16px; }
            .gallery-item:hover .gallery-item-overlay { opacity: 1; }
            .gallery-item-title { color: #fff; font-size: 13px; font-weight: 600; margin-bottom: 4px; }
            .gallery-item-cat { color: rgba(255,255,255,0.6); font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
            .gallery-item-zoom { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(0); width: 48px; height: 48px; background: rgba(255,255,255,0.15); backdrop-filter: blur(8px); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 18px; transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1); }
            .gallery-item:hover .gallery-item-zoom { transform: translate(-50%, -50%) scale(1); }
            .gallery-empty { text-align: center; padding: 60px 20px; color: var(--text-muted); }
            .gallery-empty i { font-size: 48px; opacity: 0.15; margin-bottom: 16px; display: block; }

            /* Lightbox */
            .gallery-lightbox { display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.92); backdrop-filter: blur(12px); align-items: center; justify-content: center; }
            .gallery-lightbox.active { display: flex; }
            .lightbox-close { position: absolute; top: 20px; right: 24px; width: 44px; height: 44px; border-radius: 50%; background: rgba(255,255,255,0.1); border: none; color: #fff; font-size: 20px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s; z-index: 10; }
            .lightbox-close:hover { background: rgba(255,255,255,0.2); }
            .lightbox-img { max-width: 85vw; max-height: 80vh; border-radius: 8px; object-fit: contain; box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
            .lightbox-caption { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); color: #fff; font-size: 14px; text-align: center; background: rgba(0,0,0,0.5); padding: 10px 24px; border-radius: 8px; max-width: 600px; }
            .lightbox-nav { position: absolute; top: 50%; transform: translateY(-50%); width: 50px; height: 50px; border-radius: 50%; background: rgba(255,255,255,0.1); border: none; color: #fff; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.2s; }
            .lightbox-nav:hover { background: rgba(255,255,255,0.25); }
            .lightbox-prev { left: 20px; }
            .lightbox-next { right: 20px; }

            @media (max-width: 1024px) { .gallery-grid { grid-template-columns: repeat(3, 1fr); } }
            @media (max-width: 768px) { .gallery-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; } }
            @media (max-width: 480px) { .gallery-grid { grid-template-columns: 1fr; } }
        </style>

        <div class="gallery-filters">
            <button class="gallery-filter-btn active" data-filter="all">All</button>
            @foreach($albums as $album)
                <button class="gallery-filter-btn" data-filter="{{ $album->slug }}">{{ $album->title }}</button>
            @endforeach
        </div>

        <div class="gallery-grid" id="galleryGrid">
            @foreach($allImages as $img)
            <div class="gallery-item" data-category="{{ $img->album->slug ?? '' }}" data-src="{{ $img->image_path }}" data-caption="{{ $img->title ?? $img->album->title ?? '' }}">
                @if(Str::startsWith($img->image_path, 'http'))
                    <img src="{{ $img->image_path }}" alt="{{ $img->alt_text ?: $img->title }}" loading="lazy">
                @else
                    <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $img->alt_text ?: $img->title }}" loading="lazy">
                @endif
                <div class="gallery-item-overlay">
                    <div class="gallery-item-zoom"><i class="fa-solid fa-expand"></i></div>
                    <div class="gallery-item-title">{{ $img->title }}</div>
                    <div class="gallery-item-cat">{{ $img->album->title ?? '' }}</div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Lightbox -->
        <div class="gallery-lightbox" id="galleryLightbox">
            <button class="lightbox-close" id="lightboxClose"><i class="fa-solid fa-xmark"></i></button>
            <button class="lightbox-nav lightbox-prev" id="lightboxPrev"><i class="fa-solid fa-chevron-left"></i></button>
            <img class="lightbox-img" id="lightboxImg" src="" alt="">
            <button class="lightbox-nav lightbox-next" id="lightboxNext"><i class="fa-solid fa-chevron-right"></i></button>
            <div class="lightbox-caption" id="lightboxCaption"></div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.gallery-filter-btn');
            const items = document.querySelectorAll('.gallery-item');
            const grid = document.getElementById('galleryGrid');
            const lightbox = document.getElementById('galleryLightbox');
            const lightboxImg = document.getElementById('lightboxImg');
            const lightboxCaption = document.getElementById('lightboxCaption');
            let currentIndex = 0;
            let visibleItems = [];

            function getVisibleItems() {
                return Array.from(grid.querySelectorAll('.gallery-item')).filter(el => el.style.display !== 'none');
            }

            function updateVisible() {
                visibleItems = getVisibleItems();
            }

            filterBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    const filter = this.dataset.filter;

                    items.forEach(item => {
                        if (filter === 'all' || item.dataset.category === filter) {
                            item.style.display = '';
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.9)';
                            setTimeout(() => {
                                item.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, Math.random() * 200);
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    updateVisible();
                });
            });

            items.forEach((item) => {
                item.addEventListener('click', function() {
                    updateVisible();
                    currentIndex = visibleItems.indexOf(this);
                    openLightbox();
                });
            });

            function openLightbox() {
                if (!visibleItems[currentIndex]) return;
                const item = visibleItems[currentIndex];
                lightboxImg.src = item.dataset.src;
                lightboxCaption.textContent = item.dataset.caption;
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeLightbox() {
                lightbox.classList.remove('active');
                document.body.style.overflow = '';
            }

            document.getElementById('lightboxClose').addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', function(e) {
                if (e.target === lightbox) closeLightbox();
            });

            document.getElementById('lightboxPrev').addEventListener('click', function(e) {
                e.stopPropagation();
                currentIndex = (currentIndex - 1 + visibleItems.length) % visibleItems.length;
                openLightbox();
            });

            document.getElementById('lightboxNext').addEventListener('click', function(e) {
                e.stopPropagation();
                currentIndex = (currentIndex + 1) % visibleItems.length;
                openLightbox();
            });

            document.addEventListener('keydown', function(e) {
                if (!lightbox.classList.contains('active')) return;
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowLeft') { currentIndex = (currentIndex - 1 + visibleItems.length) % visibleItems.length; openLightbox(); }
                if (e.key === 'ArrowRight') { currentIndex = (currentIndex + 1) % visibleItems.length; openLightbox(); }
            });

            updateVisible();
        });
        </script>

        @else
        <div class="gallery-empty">
            <i class="fa-solid fa-images"></i>
            <p>{{ __t('gallery.no_items', 'No gallery items available yet.') }}</p>
        </div>
        @endif
    </div>
</section>

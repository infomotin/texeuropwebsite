<!-- Awards & Certifications -->
<section class="section {{ ($section->bg_type ?? '') === 'alt' ? 'section-bg' : '' }}" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="fa-solid fa-award"></i> {{ __t('awards.label', 'Our Credentials') }}</div>
            <h2 class="section-title">{{ __t('awards.heading', 'Awards & Certifications') }}</h2>
            <p class="section-subtitle">{{ __t('awards.subtitle', 'Internationally recognized certifications and awards validating our quality, sustainability, and ethical manufacturing standards.') }}</p>
        </div>

        @php
            $certs = \App\Models\AwardCertification::where('status', 'active')->orderBy('sort_order')->get();
        @endphp

        @if($certs->count())

        <style>
            .aw-track-wrap {
                overflow: hidden;
                mask-image: linear-gradient(to right, transparent, #000 6%, #000 94%, transparent);
                -webkit-mask-image: linear-gradient(to right, transparent, #000 6%, #000 94%, transparent);
                padding: 20px 0 40px;
            }
            .aw-track {
                display: flex;
                gap: 24px;
                width: max-content;
                animation: aw-scroll 45s linear infinite;
            }
            .aw-track:hover {
                animation-play-state: paused;
            }
            .aw-track .aw-card {
                width: 210px;
                flex-shrink: 0;
                padding: 8px 0;
                transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            }
            .aw-track .aw-card:hover {
                transform: scale(1.15);
                z-index: 10;
            }
            .aw-track .aw-card .aw-inner {
                transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
            }
            .aw-track .aw-card:hover .aw-inner {
                transform: scale(1.15);
                box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            }
            @keyframes aw-scroll {
                0% { transform: translateX(0); }
                100% { transform: translateX(-50%); }
            }
            @media (max-width: 480px) {
                .aw-track .aw-card { width: 170px; }
            }
        </style>

        <div class="aw-track-wrap">
            <div class="aw-track">
                @foreach($certs as $cert)
                <div class="aw-card">
                    <a href="{{ route('site.certifications.detail', [$cert->id, \Illuminate\Support\Str::slug($cert->name)]) }}" style="text-decoration: none; display: block;">
                        <div class="aw-inner" style="text-align: center; padding: 28px 18px; background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); height: 100%; cursor: pointer;">
                            @if($cert->logo)
                                @if(Str::startsWith($cert->logo, 'http'))
                                    <img src="{{ $cert->logo }}" alt="{{ $cert->name }}" style="height: 56px; object-fit: contain; margin: 0 auto 10px;">
                                @else
                                    <img src="{{ asset('storage/' . $cert->logo) }}" alt="{{ $cert->name }}" style="height: 56px; object-fit: contain; margin: 0 auto 10px;">
                                @endif
                            @endif
                            <h3 style="font-size: 14px; font-weight: 700; margin-bottom: 4px; color: var(--text-main);">{{ $cert->name }}</h3>
                            @if($cert->description)
                                <p style="font-size: 12px; color: var(--text-muted); line-height: 1.4;">{{ Str::limit($cert->description, 60) }}</p>
                            @endif
                            <div style="margin-top: 10px; font-size: 12px; color: var(--primary); font-weight: 600;"><i class="fa-solid fa-arrow-right"></i> Learn More</div>
                        </div>
                    </a>
                </div>
                @endforeach
                @foreach($certs as $cert)
                <div class="aw-card" aria-hidden="true">
                    <a href="{{ route('site.certifications.detail', [$cert->id, \Illuminate\Support\Str::slug($cert->name)]) }}" style="text-decoration: none; display: block;">
                        <div class="aw-inner" style="text-align: center; padding: 28px 18px; background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); height: 100%; cursor: pointer;">
                            @if($cert->logo)
                                @if(Str::startsWith($cert->logo, 'http'))
                                    <img src="{{ $cert->logo }}" alt="{{ $cert->name }}" style="height: 56px; object-fit: contain; margin: 0 auto 10px;">
                                @else
                                    <img src="{{ asset('storage/' . $cert->logo) }}" alt="{{ $cert->name }}" style="height: 56px; object-fit: contain; margin: 0 auto 10px;">
                                @endif
                            @endif
                            <h3 style="font-size: 14px; font-weight: 700; margin-bottom: 4px; color: var(--text-main);">{{ $cert->name }}</h3>
                            @if($cert->description)
                                <p style="font-size: 12px; color: var(--text-muted); line-height: 1.4;">{{ Str::limit($cert->description, 60) }}</p>
                            @endif
                            <div style="margin-top: 10px; font-size: 12px; color: var(--primary); font-weight: 600;"><i class="fa-solid fa-arrow-right"></i> Learn More</div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>

        @else
        <p style="text-align: center; color: var(--text-muted);">{{ __t('awards.no_certs', 'No certifications configured yet.') }}</p>
        @endif
    </div>
</section>
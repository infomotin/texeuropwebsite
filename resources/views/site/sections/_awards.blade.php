<!-- Awards & Certifications -->
<section class="section {{ ($section->bg_type ?? '') === 'alt' ? 'section-bg' : '' }}" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="fa-solid fa-award"></i> {{ __t('awards.label', 'Recognition') }}</div>
            <h2 class="section-title">{{ __t('awards.heading', 'Industry Certifications') }}</h2>
            <p class="section-subtitle">{{ __t('awards.subtitle', 'Internationally recognized standards validating our commitment to quality and sustainability.') }}</p>
        </div>

        @php
            $certs = \App\Models\AwardCertification::where('status', 'active')->orderBy('sort_order')->get();
        @endphp

        @if($certs->count())
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
            @foreach($certs as $cert)
            <div style="text-align: center; padding: 24px; background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); transition: var(--transition);" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='var(--shadow-lg)'" onmouseout="this.style.transform=''; this.style.boxShadow=''">
                @if($cert->logo)
                    @if(Str::startsWith($cert->logo, 'http'))
                        <img src="{{ $cert->logo }}" alt="{{ $cert->name }}" style="height: 60px; object-fit: contain; margin: 0 auto 12px;">
                    @else
                        <img src="{{ asset('storage/' . $cert->logo) }}" alt="{{ $cert->name }}" style="height: 60px; object-fit: contain; margin: 0 auto 12px;">
                    @endif
                @endif
                <h3 style="font-family: 'DM Sans', sans-serif; font-size: 14px; font-weight: 700; margin-bottom: 4px;">{{ $cert->name }}</h3>
                @if($cert->description)
                    <p style="font-size: 12px; color: var(--text-muted);">{{ Str::limit($cert->description, 60) }}</p>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <p style="text-align: center; color: var(--text-muted);">{{ __t('awards.no_certs', 'No certifications configured yet.') }}</p>
        @endif
    </div>
</section>

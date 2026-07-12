<!-- Clients & Partners -->
<section class="section" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="fa-solid fa-handshake"></i> {{ __t('clients.label', 'Our Partners') }}</div>
            <h2 class="section-title">{{ __t('clients.heading', 'Trusted by Global Brands') }}</h2>
            <p class="section-subtitle">{{ __t('clients.subtitle', 'Leading retailers and brands source from Bangladesh manufacturers.') }}</p>
        </div>

        @if(isset($clients) && $clients->count())
        <div style="display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 40px;">
            @foreach($clients->take(8) as $client)
            <div style="text-align: center; opacity: 0.5; transition: all 0.3s; cursor: default;" onmouseover="this.style.opacity='1'; this.style.transform='translateY(-4px)'" onmouseout="this.style.opacity='0.5'; this.style.transform='translateY(0)'">
                @if($client->logo)
                    @if(Str::startsWith($client->logo, 'http'))
                        <img src="{{ $client->logo }}" alt="{{ $client->name }}" style="height: 44px; object-fit: contain;">
                    @else
                        <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" style="height: 44px; object-fit: contain;">
                    @endif
                @else
                    <div style="font-family: 'DM Sans', sans-serif; font-size: 16px; font-weight: 700; color: var(--text-muted);">{{ $client->name }}</div>
                @endif
            </div>
            @endforeach
        </div>
        @else
        <p style="text-align: center; color: var(--text-muted);">{{ __t('clients.no_clients', 'No client logos available yet.') }}</p>
        @endif
    </div>
</section>

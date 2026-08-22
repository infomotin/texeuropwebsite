<!-- Clients & Partners -->
<section class="section" style="padding: {{ $section->padding_top ?? 80 }}px 0 {{ $section->padding_bottom ?? 80 }}px;">
    <div class="container">
        <div class="section-header">
            <div class="section-label"><i class="fa-solid fa-handshake"></i> {{ __t('clients.label', 'Our Partners') }}</div>
            <h2 class="section-title">{{ __t('clients.heading', 'Trusted by Global Brands') }}</h2>
            <p class="section-subtitle">{{ __t('clients.subtitle', 'Proudly serving leading fashion retailers and brands across Europe, North America, and Asia.') }}</p>
        </div>

        @if(isset($clients) && $clients->count())

        <style>
            .clients-marquee {
                overflow: hidden;
                mask-image: linear-gradient(to right, transparent, #000 6%, #000 94%, transparent);
                -webkit-mask-image: linear-gradient(to right, transparent, #000 6%, #000 94%, transparent);
                padding: 20px 0 40px;
            }
            .clients-track {
                display: flex;
                gap: 40px;
                width: max-content;
                animation: clients-scroll 45s linear infinite;
            }
            .clients-track:hover {
                animation-play-state: paused;
            }
            .clients-track .client-card {
                width: 180px;
                flex-shrink: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
                background: var(--white);
                border: 1px solid var(--border);
                border-radius: var(--radius-xl);
                transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
                text-decoration: none;
                cursor: pointer;
            }
            .clients-track .client-card:hover {
                transform: scale(1.2);
                box-shadow: 0 20px 60px rgba(0,0,0,0.12);
                z-index: 10;
            }
            .clients-track .client-card img {
                height: 44px;
                object-fit: contain;
                transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            }
            .clients-track .client-card:hover img {
                transform: scale(1.1);
            }
            .clients-track .client-card .client-name {
                font-size: 13px;
                font-weight: 600;
                color: var(--text-main);
                text-align: center;
            }
            @keyframes clients-scroll {
                0% { transform: translateX(0); }
                100% { transform: translateX(-50%); }
            }
            @media (max-width: 480px) {
                .clients-track .client-card { width: 150px; }
            }
        </style>

        <div class="clients-marquee">
            <div class="clients-track">
                @foreach($clients as $client)
                @if($client->slug)
                <a href="{{ route('site.client.detail', $client->slug) }}" class="client-card">
                @else
                <div class="client-card">
                @endif
                    @if($client->logo)
                        @if(Str::startsWith($client->logo, 'http'))
                            <img src="{{ $client->logo }}" alt="{{ $client->name }}">
                        @else
                            <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}">
                        @endif
                    @else
                        <div class="client-name">{{ $client->name }}</div>
                    @endif
                @if($client->slug)
                </a>
                @else
                </div>
                @endif
                @endforeach
                @foreach($clients as $client)
                @if($client->slug)
                <a href="{{ route('site.client.detail', $client->slug) }}" class="client-card" aria-hidden="true">
                @else
                <div class="client-card" aria-hidden="true">
                @endif
                    @if($client->logo)
                        @if(Str::startsWith($client->logo, 'http'))
                            <img src="{{ $client->logo }}" alt="{{ $client->name }}">
                        @else
                            <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}">
                        @endif
                    @else
                        <div class="client-name">{{ $client->name }}</div>
                    @endif
                @if($client->slug)
                </a>
                @else
                </div>
                @endif
                @endforeach
            </div>
        </div>

        @else
        <p style="text-align: center; color: var(--text-muted);">{{ __t('clients.no_clients', 'No client logos available yet.') }}</p>
        @endif
    </div>
</section>
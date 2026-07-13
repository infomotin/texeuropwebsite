@extends('layouts/site')

@section('title', $client->name . ' - Clients & Partners')

@section('styles')
<style>
.client-detail-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    padding: 80px 0 60px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.client-detail-hero::before {
    content: '';
    position: absolute;
    top: -50%; right: -10%;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(249,115,22,0.08) 0%, transparent 70%);
    border-radius: 50%;
}
.client-detail-hero img {
    height: 80px; object-fit: contain; margin-bottom: 20px;
}
.client-detail-hero h1 { color: #fff; font-size: 36px; font-weight: 700; margin-bottom: 8px; }
.client-detail-hero .meta { color: rgba(255,255,255,0.5); font-size: 14px; }
.client-detail-hero .meta span { margin: 0 12px; }
.client-detail-hero .meta strong { color: rgba(255,255,255,0.8); }

.client-section { padding: 60px 0; }
.client-section:nth-child(even) { background: var(--section-bg); }
.client-section-title { font-size: 18px; font-weight: 700; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
.client-section-title i { color: var(--accent); }

.client-desc-text { font-size: 15px; color: var(--text-muted); line-height: 1.8; max-width: 800px; }

.client-meta-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; }
.client-meta-card {
    background: var(--white); border: 1px solid var(--border);
    border-radius: var(--radius-xl); padding: 20px; text-align: center;
}
.client-meta-card .label { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
.client-meta-card .value { font-size: 16px; font-weight: 700; color: var(--primary); margin-top: 4px; }

.other-clients-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
.other-client-card {
    text-align: center; padding: 24px; background: var(--white);
    border: 1px solid var(--border); border-radius: var(--radius-xl);
    transition: var(--transition); text-decoration: none; display: block;
}
.other-client-card:hover { border-color: var(--accent); transform: translateY(-4px); box-shadow: var(--shadow-lg); }
.other-client-card img { height: 44px; object-fit: contain; margin-bottom: 10px; }
.other-client-card h3 { font-size: 13px; font-weight: 700; color: var(--text-main); margin-bottom: 2px; }
.other-client-card p { font-size: 12px; color: var(--text-muted); margin: 0; }

@media (max-width: 768px) {
    .other-clients-grid { grid-template-columns: 1fr 1fr; }
    .client-detail-hero h1 { font-size: 26px; }
}
</style>
@endsection

@section('content')

<div class="client-detail-hero">
    <div class="container">
        @if($client->logo)
            @if(Str::startsWith($client->logo, 'http'))
                <img src="{{ $client->logo }}" alt="{{ $client->name }}">
            @else
                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}">
            @endif
        @endif
        <h1>{{ $client->name }}</h1>
        <div class="meta">
            @if($client->industry)<span>Industry: <strong>{{ $client->industry }}</strong></span>@endif
            @if($client->location)<span>Location: <strong>{{ $client->location }}</strong></span>@endif
            @if($client->partnership_since)<span>Partner Since: <strong>{{ $client->partnership_since }}</strong></span>@endif
        </div>
    </div>
</div>

<div class="client-section">
    <div class="container">
        <h2 class="client-section-title" style="margin-top:0;"><i class="fa-solid fa-building"></i> About {{ $client->name }}</h2>
        @if($client->long_description)
            <div class="client-desc-text">{{ $client->long_description }}</div>
        @elseif($client->description)
            <div class="client-desc-text">{{ $client->description }}</div>
        @endif

        @if($client->website_url || $client->url_link)
            <div style="margin-top: 24px; display: flex; gap: 12px;">
                @if($client->website_url)
                    <a href="{{ $client->website_url }}" target="_blank" class="btn btn-primary"><i class="fa-solid fa-globe"></i> Visit Website</a>
                @endif
                @if($client->url_link)
                    <a href="{{ $client->url_link }}" target="_blank" class="btn btn-outline"><i class="fa-solid fa-up-right-from-square"></i> Learn More</a>
                @endif
            </div>
        @endif
    </div>
</div>

@if($client->industry || $client->location || $client->partnership_since)
<div class="client-section">
    <div class="container">
        <h2 class="client-section-title"><i class="fa-solid fa-circle-info"></i> Partnership Details</h2>
        <div class="client-meta-grid">
            @if($client->industry)
            <div class="client-meta-card">
                <div class="label">Industry</div>
                <div class="value" style="font-size:14px;">{{ $client->industry }}</div>
            </div>
            @endif
            @if($client->location)
            <div class="client-meta-card">
                <div class="label">Location</div>
                <div class="value" style="font-size:14px;">{{ $client->location }}</div>
            </div>
            @endif
            @if($client->partnership_since)
            <div class="client-meta-card">
                <div class="label">Partner Since</div>
                <div class="value">{{ $client->partnership_since }}</div>
            </div>
            @endif
        </div>
    </div>
</div>
@endif

@if($otherClients->count() > 0)
<div class="client-section">
    <div class="container">
        <h2 class="client-section-title"><i class="fa-solid fa-handshake"></i> Other Partners</h2>
        <div class="other-clients-grid">
            @foreach($otherClients as $oc)
            <a href="{{ route('site.client.detail', $oc->slug) }}" class="other-client-card">
                @if($oc->logo)
                    @if(Str::startsWith($oc->logo, 'http'))
                        <img src="{{ $oc->logo }}" alt="{{ $oc->name }}">
                    @else
                        <img src="{{ asset('storage/' . $oc->logo) }}" alt="{{ $oc->name }}">
                    @endif
                @endif
                <h3>{{ $oc->name }}</h3>
                @if($oc->industry)<p>{{ $oc->industry }}</p>@endif
            </a>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection

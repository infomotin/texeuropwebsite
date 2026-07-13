@extends('layouts/site')

@section('title', $certification->name . ' - Certifications')

@section('styles')
<style>
.cert-detail-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
    padding: 80px 0 60px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.cert-detail-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(249,115,22,0.08) 0%, transparent 70%);
    border-radius: 50%;
}
.cert-detail-hero img {
    height: 90px;
    object-fit: contain;
    margin-bottom: 20px;
    filter: brightness(0) invert(1);
}
.cert-detail-hero h1 { color: #fff; font-size: 36px; font-weight: 700; margin-bottom: 8px; }
.cert-detail-hero .issuing { color: rgba(255,255,255,0.5); font-size: 14px; }
.cert-detail-hero .issuing strong { color: rgba(255,255,255,0.8); }

.cert-section { padding: 60px 0; }
.cert-section:nth-child(even) { background: var(--section-bg); }
.cert-section-title { font-size: 18px; font-weight: 700; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
.cert-section-title i { color: var(--accent); }

.cert-desc-text { font-size: 15px; color: var(--text-muted); line-height: 1.8; }

.cert-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
.cert-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); padding: 24px; transition: var(--transition); }
.cert-card:hover { border-color: var(--accent); transform: translateY(-4px); box-shadow: var(--shadow-lg); }
.cert-card-icon { width: 44px; height: 44px; border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center; font-size: 18px; color: #fff; margin-bottom: 14px; }
.cert-card-icon.gold { background: linear-gradient(135deg, #f97316, #f59e0b); }
.cert-card-icon.blue { background: linear-gradient(135deg, #06b6d4, #8b5cf6); }
.cert-card-icon.green { background: linear-gradient(135deg, #22c55e, #84cc16); }
.cert-card-icon.pink { background: linear-gradient(135deg, #f43f5e, #ec4899); }
.cert-card h3 { font-size: 15px; font-weight: 700; margin-bottom: 6px; }
.cert-card p { font-size: 13px; color: var(--text-muted); line-height: 1.6; }

.cert-meta-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; }
.cert-meta-card { background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); padding: 20px; text-align: center; }
.cert-meta-card .label { font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
.cert-meta-card .value { font-size: 16px; font-weight: 700; color: var(--primary); margin-top: 4px; }

.related-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.related-card { text-align: center; padding: 24px; background: var(--white); border: 1px solid var(--border); border-radius: var(--radius-xl); transition: var(--transition); text-decoration: none; display: block; }
.related-card:hover { border-color: var(--accent); transform: translateY(-4px); box-shadow: var(--shadow-lg); }
.related-card img { height: 50px; object-fit: contain; margin-bottom: 12px; }
.related-card h3 { font-size: 14px; font-weight: 700; color: var(--text-main); margin-bottom: 4px; }
.related-card p { font-size: 12px; color: var(--text-muted); margin: 0; }

@media (max-width: 768px) {
    .related-grid { grid-template-columns: 1fr; }
    .cert-detail-hero h1 { font-size: 26px; }
}
</style>
@endsection

@section('content')

<div class="cert-detail-hero">
    <div class="container">
        @if($certification->logo)
            @if(Str::startsWith($certification->logo, 'http'))
                <img src="{{ $certification->logo }}" alt="{{ $certification->name }}">
            @else
                <img src="{{ asset('storage/' . $certification->logo) }}" alt="{{ $certification->name }}">
            @endif
        @endif
        <h1>{{ $certification->name }}</h1>
        @if($certification->issuing_body)
            <div class="issuing">Issued by: <strong>{{ $certification->issuing_body }}</strong></div>
        @endif
    </div>
</div>

<div class="cert-section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 360px; gap: 60px; align-items: start;">
            <div>
                <h2 class="cert-section-title" style="margin-top:0;"><i class="fa-solid fa-circle-info"></i> About This Certification</h2>
                @if($certification->long_description)
                    <div class="cert-desc-text">{{ $certification->long_description }}</div>
                @else
                    <div class="cert-desc-text">{{ $certification->description }}</div>
                @endif

                @if($certification->extranet_link)
                    <div style="margin-top: 24px;">
                        <a href="{{ $certification->extranet_link }}" target="_blank" class="btn btn-primary"><i class="fa-solid fa-up-right-from-square"></i> Verify Certificate</a>
                    </div>
                @endif
            </div>
            <div>
                <div class="cert-meta-grid" style="grid-template-columns: 1fr;">
                    @if($certification->issuing_body)
                    <div class="cert-meta-card">
                        <div class="label">Issuing Body</div>
                        <div class="value" style="font-size: 14px;">{{ $certification->issuing_body }}</div>
                    </div>
                    @endif
                    @if($certification->validity_period)
                    <div class="cert-meta-card">
                        <div class="label">Validity Period</div>
                        <div class="value">{{ $certification->validity_period }}</div>
                    </div>
                    @endif
                    @if($certification->expiry_date)
                    <div class="cert-meta-card">
                        <div class="label">Expiry Date</div>
                        <div class="value">{{ $certification->expiry_date->format('d M Y') }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($certification->key_highlights && count($certification->key_highlights) > 0)
<div class="cert-section">
    <div class="container">
        <h2 class="cert-section-title"><i class="fa-solid fa-star"></i> Key Highlights</h2>
        <div class="cert-grid">
            @foreach($certification->key_highlights as $i => $highlight)
            <div class="cert-card">
                <div class="cert-card-icon {{ ['gold','blue','green','pink'][$i % 4] }}"><i class="fa-solid fa-{{ ['medal','check','shield','trophy'][$i % 4] }}"></i></div>
                <h3>{{ $highlight }}</h3>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($certification->requirements && count($certification->requirements) > 0)
<div class="cert-section">
    <div class="container">
        <h2 class="cert-section-title"><i class="fa-solid fa-list-check"></i> Requirements</h2>
        <div style="max-width: 700px;">
            @foreach($certification->requirements as $req)
            <div style="display: flex; gap: 12px; align-items: flex-start; padding: 12px 0; border-bottom: 1px solid var(--border);">
                <div style="width: 24px; height: 24px; border-radius: 50%; background: rgba(249,115,22,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 2px;">
                    <i class="fa-solid fa-check" style="font-size: 11px; color: var(--accent);"></i>
                </div>
                <div style="font-size: 14px; color: var(--text-muted);">{{ $req }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($certification->benefits && count($certification->benefits) > 0)
<div class="cert-section">
    <div class="container">
        <h2 class="cert-section-title"><i class="fa-solid fa-gem"></i> Benefits</h2>
        <div class="cert-grid">
            @foreach($certification->benefits as $i => $benefit)
            <div class="cert-card">
                <div class="cert-card-icon {{ ['green','blue','gold','pink'][$i % 4] }}"><i class="fa-solid fa-{{ ['thumbs-up','handshake','award','leaf'][$i % 4] }}"></i></div>
                <p>{{ $benefit }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($related->count() > 0)
<div class="cert-section">
    <div class="container">
        <h2 class="cert-section-title"><i class="fa-solid fa-award"></i> Other Certifications</h2>
        <div class="related-grid">
            @foreach($related as $rel)
            <a href="{{ route('site.certifications.detail', [$rel->id, \Illuminate\Support\Str::slug($rel->name)]) }}" class="related-card">
                @if($rel->logo)
                    @if(Str::startsWith($rel->logo, 'http'))
                        <img src="{{ $rel->logo }}" alt="{{ $rel->name }}">
                    @else
                        <img src="{{ asset('storage/' . $rel->logo) }}" alt="{{ $rel->name }}">
                    @endif
                @endif
                <h3>{{ $rel->name }}</h3>
                <p>{{ $rel->description }}</p>
            </a>
            @endforeach
        </div>
        <div style="text-align: center; margin-top: 32px;">
            <a href="{{ route('site.certifications') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> View All Certifications</a>
        </div>
    </div>
</div>
@endif

@endsection

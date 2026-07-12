@extends('layouts.site')

@section('title', 'Digital Product Passport - ' . $passport->passport_uid)

@section('styles')
<style>
    .dpp-page { padding: 60px 0; background: #f8fafc; }
    .dpp-header { text-align: center; margin-bottom: 40px; }
    .dpp-header h1 { font-size: 28px; font-weight: 700; color: var(--dark, #1a1a2e); margin-bottom: 8px; }
    .dpp-header .uid { font-family: monospace; font-size: 18px; color: var(--primary, #003849); background: rgba(0,56,73,0.08); display: inline-block; padding: 6px 20px; border-radius: 6px; letter-spacing: 1px; }
    .dpp-badge { display: inline-block; background: var(--accent, #107eb6); color: #fff; padding: 4px 14px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; margin-bottom: 12px; }
    .dpp-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; max-width: 1000px; margin: 0 auto; }
    .dpp-card { background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); padding: 24px; border: 1px solid #eef2f6; }
    .dpp-card.full-width { grid-column: 1 / -1; }
    .dpp-card-title { font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted, #6b7a8d); margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
    .dpp-card-title i { color: var(--primary, #003849); }
    .product-info-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
    .product-info-row:last-child { border-bottom: none; }
    .product-info-label { color: var(--text-muted, #6b7a8d); font-weight: 500; }
    .product-info-value { font-weight: 600; color: var(--text-main, #2d3748); }
    .material-item { padding: 12px; background: #f8fafc; border-radius: 8px; margin-bottom: 10px; border-left: 3px solid var(--accent, #107eb6); }
    .material-item:last-child { margin-bottom: 0; }
    .material-type { font-size: 11px; text-transform: uppercase; font-weight: 700; color: var(--accent, #107eb6); letter-spacing: 1px; }
    .material-name { font-size: 15px; font-weight: 600; color: var(--text-main, #2d3748); margin: 4px 0; }
    .material-meta { font-size: 12px; color: var(--text-muted, #6b7a8d); display: flex; flex-wrap: wrap; gap: 8px; margin-top: 4px; }
    .material-meta span { display: inline-flex; align-items: center; gap: 4px; }
    .cert-tag { display: inline-block; background: rgba(16,126,182,0.1); color: var(--accent, #107eb6); padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; margin: 3px; }
    .footprint-value { font-size: 28px; font-weight: 700; color: var(--dark, #1a1a2e); }
    .footprint-unit { font-size: 14px; color: var(--text-muted, #6b7a8d); font-weight: 400; }
    .footprint-label { font-size: 13px; color: var(--text-muted, #6b7a8d); margin-top: 4px; }
    .dpp-footer { text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #eef2f6; max-width: 1000px; margin-left: auto; margin-right: auto; }
    .dpp-footer p { color: var(--text-muted, #6b7a8d); font-size: 13px; margin: 0; }
    .dpp-scanner-hint { background: #fffbe6; border: 1px solid #fde68a; border-radius: 8px; padding: 12px 20px; margin-bottom: 30px; max-width: 1000px; margin-left: auto; margin-right: auto; display: flex; align-items: center; gap: 12px; color: #92400e; font-size: 14px; }
    .dpp-scanner-hint i { font-size: 20px; }
    @media (max-width: 768px) { .dpp-grid { grid-template-columns: 1fr; } .dpp-header h1 { font-size: 22px; } }
</style>
@endsection

@section('content')
<div class="dpp-page">
    <div class="container">
        <div class="dpp-scanner-hint">
            <i class="fa-solid fa-qrcode"></i>
            <span><strong>Digital Product Passport</strong> — You scanned a QR code on a TexEurop product. This passport provides full transparency on materials, supply chain, environmental impact, and circularity.</span>
        </div>

        <div class="dpp-header">
            <span class="dpp-badge"><i class="fa-solid fa-passport"></i> EU Digital Product Passport</span>
            <h1>{{ $passport->product ? $passport->product->name : 'TexEurop Product' }}</h1>
            <div class="uid">{{ $passport->passport_uid }}</div>
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 10px;">Compliant with EU Ecodesign for Sustainable Products Regulation (ESPR)</p>
        </div>

        <div class="dpp-grid">
            <!-- Product Details -->
            <div class="dpp-card">
                <div class="dpp-card-title"><i class="fa-solid fa-box"></i> Product Information</div>
                @if($passport->product)
                    @if($passport->product->product_image)
                    <div style="margin-bottom: 15px; text-align: center;">
                        <img src="{{ asset('storage/' . $passport->product->product_image) }}" 
                             alt="{{ $passport->product->name }}" 
                             style="max-width: 100%; max-height: 250px; border-radius: 8px; border: 1px solid #eef2f6; object-fit: contain;">
                    </div>
                    @endif
                    @if($passport->product->sku)
                    <div class="product-info-row"><span class="product-info-label">SKU</span><span class="product-info-value">{{ $passport->product->sku }}</span></div>
                    @endif
                    @if($passport->product->order_no)
                    <div class="product-info-row"><span class="product-info-label">Order No.</span><span class="product-info-value">{{ $passport->product->order_no }}</span></div>
                    @endif
                    @if($passport->product->style)
                    <div class="product-info-row"><span class="product-info-label">Style</span><span class="product-info-value">{{ $passport->product->style }}</span></div>
                    @endif
                    <div class="product-info-row"><span class="product-info-label">Category</span><span class="product-info-value">{{ $passport->product->category->name ?? '—' }}</span></div>
                    @if($passport->product->subcategory)
                    <div class="product-info-row"><span class="product-info-label">Subcategory</span><span class="product-info-value">{{ $passport->product->subcategory->name }}</span></div>
                    @endif
                    @if($passport->product->description)
                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #f0f0f0; font-size: 13px; color: var(--text-muted);">{{ $passport->product->description }}</div>
                    @endif
                @else
                    <p style="color: var(--text-muted); font-style: italic; text-align: center; padding: 20px 0;"><i class="fa-solid fa-circle-info"></i> Standalone passport — product details not specified.</p>
                @endif
            </div>

            <!-- Buyer & EU Representative -->
            <div class="dpp-card">
                <div class="dpp-card-title"><i class="fa-solid fa-user-tie"></i> Buyer & EU Entity</div>
                @if($passport->buyer)
                    <div style="font-size: 16px; font-weight: 600; color: var(--dark);">{{ $passport->buyer->name }}</div>
                    @if($passport->buyer->company)<div style="font-size: 13px; color: var(--text-muted);">{{ $passport->buyer->company }}</div>@endif
                    @if($passport->buyer->country)<div style="font-size: 12px; color: #94a3b8;"><i class="fa-solid fa-location-dot"></i> {{ $passport->buyer->country }}</div>@endif
                @else
                    <p style="color: var(--text-muted); font-style: italic;">No buyer specified.</p>
                @endif
                @if($passport->eu_representative)
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #f0f0f0;">
                    <div style="font-size: 12px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">EU Responsible Entity</div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-main);">{{ $passport->eu_representative }}</div>
                </div>
                @endif
            </div>

            <!-- Materials & Components (full width) -->
            <div class="dpp-card full-width">
                <div class="dpp-card-title"><i class="fa-solid fa-boxes"></i> Materials & Components</div>
                @if($passport->materials && count($passport->materials) > 0)
                    @foreach($passport->materials as $material)
                    <div class="material-item">
                        <div class="material-type">{{ $material->material_type }}</div>
                        <div class="material-name">{{ $material->material_name }}</div>
                        <div class="material-meta">
                            @if($material->origin_country)<span><i class="fa-solid fa-location-dot"></i> {{ $material->origin_country }}</span>@endif
                            @if($material->percentage)<span><i class="fa-solid fa-percent"></i> {{ $material->percentage }}%</span>@endif
                            @if($material->supplier)<span><i class="fa-solid fa-truck"></i> {{ $material->supplier->name }}</span>@endif
                        </div>
                        @if($material->chemical_name)
                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">
                            <i class="fa-solid fa-flask"></i> Chemical: {{ $material->chemical_name }}
                            @if($material->chemical_origin_country) (Origin: {{ $material->chemical_origin_country }}) @endif
                        </div>
                        @endif
                        @if($material->certificate_name)
                        <div style="font-size: 11px; margin-top: 4px;">
                            <i class="fa-solid fa-certificate" style="color: #f59e0b;"></i> {{ $material->certificate_name }}
                            @if($material->certificate_file)<a href="{{ asset('storage/' . $material->certificate_file) }}" target="_blank" style="color: var(--accent); margin-left: 6px;">[View]</a>@endif
                        </div>
                        @endif
                        @if($material->notes)<div style="font-size: 11px; color: #94a3b8; margin-top: 2px; font-style: italic;">{{ $material->notes }}</div>@endif
                    </div>
                    @endforeach
                @else
                    <p style="color: var(--text-muted); font-style: italic;">No material data available.</p>
                @endif
            </div>

            <!-- Environmental Footprint -->
            <div class="dpp-card full-width" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 36px; color: #f59e0b; margin-bottom: 8px;"><i class="fa-solid fa-cloud"></i></div>
                    <div class="footprint-value">{{ number_format($passport->carbon_footprint, 2) }} <span class="footprint-unit">kg CO₂e</span></div>
                    <div class="footprint-label">Carbon Footprint</div>
                </div>
                <div style="text-align: center; padding: 20px; border-left: 1px solid #eef2f6; border-right: 1px solid #eef2f6;">
                    <div style="font-size: 36px; color: #3b82f6; margin-bottom: 8px;"><i class="fa-solid fa-droplet"></i></div>
                    <div class="footprint-value">{{ number_format($passport->water_footprint, 2) }} <span class="footprint-unit">L</span></div>
                    <div class="footprint-label">Water Footprint</div>
                </div>
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 36px; color: #22c55e; margin-bottom: 8px;"><i class="fa-solid fa-certificate"></i></div>
                    <div class="footprint-value" style="font-size: 20px;">{{ $passport->certifications->count() }} <span class="footprint-unit">Certifications</span></div>
                    <div class="footprint-label">Sustainability Credentials</div>
                </div>
            </div>

            <!-- Certifications -->
            @if($passport->certifications && count($passport->certifications) > 0)
            <div class="dpp-card full-width">
                <div class="dpp-card-title"><i class="fa-solid fa-award"></i> Certifications</div>
                @php $certs = $passport->certifications; @endphp
                <div class="cert-marquee-wrapper">
                    <div class="cert-marquee-track" style="animation-duration: {{ max(count($certs) * 4, 16) }}s;">
                        @foreach($certs as $cert)
                            <span class="cert-tag"><i class="fa-solid fa-check-circle" style="margin-right: 5px;"></i>{{ $cert->certificate_name }}</span>
                        @endforeach
                        @foreach($certs as $cert)
                            <span class="cert-tag"><i class="fa-solid fa-check-circle" style="margin-right: 5px;"></i>{{ $cert->certificate_name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Recycling Instructions -->
            <div class="dpp-card full-width">
                <div class="dpp-card-title"><i class="fa-solid fa-recycle"></i> Recycling & End-of-Life</div>
                @if($passport->recycling_instructions)
                    <p style="font-size: 14px; line-height: 1.7; color: var(--text-main, #2d3748);">{{ $passport->recycling_instructions }}</p>
                @else
                    <p style="color: var(--text-muted); font-style: italic;">No recycling instructions provided.</p>
                @endif
            </div>
        </div>

        <div class="dpp-footer">
            <p><i class="fa-solid fa-passport" style="color: var(--primary);"></i> This Digital Product Passport was issued by <strong>TexEurop Group</strong> — A leading Bangladeshi RMG manufacturer. Passport UID: <strong>{{ $passport->passport_uid }}</strong> | Issued: {{ $passport->created_at ? \Carbon\Carbon::parse($passport->created_at)->format('d M Y') : 'N/A' }} | <a href="{{ route('site.contact') }}" style="color: var(--accent);">Contact us</a> for verification.</p>
        </div>
    </div>
</div>
@endsection
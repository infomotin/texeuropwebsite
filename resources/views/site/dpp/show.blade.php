@extends('layouts.site')

@section('title', 'Digital Product Passport — ' . ($passport->product->name ?? 'TexEurop'))

@section('styles')
<style>
    .dpp-page{padding:40px 0 60px;background:linear-gradient(135deg,#f0f4f8 0%,#e8edf3 100%);min-height:100vh}
    .dpp-top-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
    .dpp-eu-badge{display:inline-flex;align-items:center;gap:6px;background:#003399;color:#fff;padding:5px 14px;border-radius:4px;font-size:11px;font-weight:700;letter-spacing:.5px;text-transform:uppercase}
    .dpp-eu-badge img{height:16px}
    .dpp-header{text-align:center;margin-bottom:32px}
    .dpp-header h1{font-size:26px;font-weight:700;color:var(--dark,#0f172a);margin:10px 0 6px;line-height:1.3}
    .dpp-uid{font-family:'SF Mono',SFMono-Regular,Consolas,'Liberation Mono',Menlo,monospace;font-size:15px;color:#fff;background:var(--primary,#0f172a);display:inline-block;padding:6px 20px;border-radius:6px;letter-spacing:2px}
    .dpp-status{display:inline-flex;align-items:center;gap:5px;margin-top:8px;font-size:12px;font-weight:600;color:#16a34a}
    .dpp-status::before{content:'';width:7px;height:7px;border-radius:50%;background:#16a34a;animation:pulse-dot 2s infinite}
    @keyframes pulse-dot{0%,100%{opacity:1}50%{opacity:.4}}
    .dpp-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:1060px;margin:0 auto}
    .dpp-card{background:#fff;border-radius:10px;box-shadow:0 1px 6px rgba(0,0,0,.06);padding:22px;border:1px solid #e5e7eb}
    .dpp-card.full{grid-column:1/-1}
    .dpp-card-head{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#64748b;margin-bottom:14px;display:flex;align-items:center;gap:7px;padding-bottom:10px;border-bottom:1px solid #f1f5f9}
    .dpp-card-head i{color:var(--primary,#0f172a);font-size:14px}
    .info-row{display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f8fafc;font-size:13px}
    .info-row:last-child{border-bottom:none}
    .info-label{color:#64748b;font-weight:500}
    .info-val{font-weight:600;color:#1e293b;text-align:right;max-width:60%}
    .mat-card{padding:14px;background:#f8fafc;border-radius:8px;margin-bottom:10px;border-left:3px solid var(--accent,#f97316);transition:box-shadow .15s}
    .mat-card:hover{box-shadow:0 2px 8px rgba(0,0,0,.06)}
    .mat-card:last-child{margin-bottom:0}
    .mat-type{font-size:10px;text-transform:uppercase;font-weight:700;color:var(--accent,#f97316);letter-spacing:1px;margin-bottom:2px}
    .mat-name{font-size:14px;font-weight:600;color:#1e293b;margin-bottom:4px}
    .mat-meta{font-size:11px;color:#64748b;display:flex;flex-wrap:wrap;gap:10px}
    .mat-meta span{display:inline-flex;align-items:center;gap:3px}
    .mat-chemical{font-size:11px;color:#64748b;margin-top:3px;padding:4px 8px;background:#fff3cd;border-radius:4px;display:inline-flex;align-items:center;gap:4px}
    .mat-cert{font-size:11px;color:#d97706;margin-top:3px}
    .mat-notes{font-size:10px;color:#94a3b8;margin-top:2px;font-style:italic}
    .footprint-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:0}
    .fp-box{text-align:center;padding:20px 10px}
    .fp-box+.fp-box{border-left:1px solid #f1f5f9}
    .fp-icon{font-size:28px;margin-bottom:6px}
    .fp-val{font-size:24px;font-weight:800;color:var(--dark,#0f172a);line-height:1}
    .fp-unit{font-size:12px;font-weight:400;color:#64748b}
    .fp-label{font-size:11px;color:#94a3b8;margin-top:4px}
    .cert-marquee-wrapper{overflow:hidden;position:relative;width:100%;padding:8px 0}
    .cert-marquee-track{display:flex;flex-wrap:nowrap;gap:10px;width:max-content;animation:cert-marquee 20s linear infinite}
    .cert-marquee-track .cert-pill{white-space:nowrap;flex-shrink:0;padding:5px 14px;font-size:12px;font-weight:600;background:linear-gradient(135deg,rgba(16,126,182,.08),rgba(16,126,182,.15));color:#0e7490;border:1px solid rgba(16,126,182,.2);border-radius:20px;display:inline-flex;align-items:center;gap:5px}
    @keyframes cert-marquee{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
    .cert-marquee-wrapper:hover .cert-marquee-track{animation-play-state:paused}
    .dpp-timeline{position:relative;padding-left:24px}
    .dpp-timeline::before{content:'';position:absolute;left:8px;top:4px;bottom:4px;width:2px;background:#e2e8f0;border-radius:1px}
    .tl-item{position:relative;margin-bottom:12px;font-size:12px;color:#475569;line-height:1.6}
    .tl-item::before{content:'';position:absolute;left:-20px;top:5px;width:8px;height:8px;border-radius:50%;background:var(--accent,#f97316);border:2px solid #fff;box-shadow:0 0 0 2px var(--accent,#f97316)}
    .dpp-footer{text-align:center;margin-top:36px;padding-top:20px;border-top:1px solid #e2e8f0;max-width:1060px;margin-left:auto;margin-right:auto}
    .dpp-footer p{color:#64748b;font-size:12px;margin:0;line-height:1.7}
    .dpp-footer a{color:var(--accent,#f97316);text-decoration:none;font-weight:600}
    .dpp-scanner-hint{background:linear-gradient(135deg,#fffbeb,#fef3c7);border:1px solid #fde68a;border-radius:10px;padding:14px 20px;margin-bottom:24px;max-width:1060px;margin-left:auto;margin-right:auto;display:flex;align-items:center;gap:12px;color:#92400e;font-size:13px}
    .dpp-scanner-hint i{font-size:22px;color:#d97706}
    @media(max-width:768px){.dpp-grid{grid-template-columns:1fr}.dpp-header h1{font-size:20px}.footprint-grid{grid-template-columns:1fr}.fp-box+.fp-box{border-left:none;border-top:1px solid #f1f5f9}}
</style>
@endsection

@section('content')
<div class="dpp-page">
    <div class="container">

        {{-- Scanner Banner --}}
        <div class="dpp-scanner-hint">
            <i class="fa-solid fa-qrcode"></i>
            <div>
                <strong>Digital Product Passport</strong> — This passport provides full traceability on materials, supply chain, environmental impact, and circularity for this TexEurop garment. Compliant with <strong>EU Ecodesign for Sustainable Products Regulation (ESPR)</strong>.
            </div>
        </div>

        {{-- Header --}}
        <div class="dpp-header">
            <div class="dpp-eu-badge">
                <svg width="18" height="12" viewBox="0 0 18 12" fill="none"><rect width="18" height="12" rx="2" fill="#003399"/><circle cx="9" cy="6" r="4" fill="none"/><g fill="#FFCC00"><circle cx="9" cy="2" r="1"/><circle cx="12.5" cy="3.2" r="1"/><circle cx="13.5" cy="6" r="1"/><circle cx="12.5" cy="8.8" r="1"/><circle cx="9" cy="10" r="1"/><circle cx="5.5" cy="8.8" r="1"/><circle cx="4.5" cy="6" r="1"/><circle cx="5.5" cy="3.2" r="1"/></g></svg>
                EU Digital Product Passport
            </div>
            <h1>{{ $passport->product->name ?? 'TexEurop Product' }}</h1>
            <div class="dpp-uid">{{ $passport->passport_uid }}</div>
            <div class="dpp-status">Active — Verified</div>
        </div>

        <div class="dpp-grid">

            {{-- Product Information --}}
            <div class="dpp-card">
                <div class="dpp-card-head"><i class="fa-solid fa-box"></i> Product Information</div>
                @if($passport->product)
                    @if($passport->product->product_image)
                    <div style="text-align:center;margin-bottom:14px">
                        <img src="{{ asset('storage/' . $passport->product->product_image) }}" alt="{{ $passport->product->name }}" style="max-width:100%;max-height:220px;border-radius:8px;border:1px solid #e5e7eb;object-fit:contain">
                    </div>
                    @endif
                    <div class="info-row"><span class="info-label">Product Name</span><span class="info-val">{{ $passport->product->name }}</span></div>
                    @if($passport->product->sku)
                    <div class="info-row"><span class="info-label">SKU</span><span class="info-val" style="font-family:monospace">{{ $passport->product->sku }}</span></div>
                    @endif
                    @if($passport->product->order_no)
                    <div class="info-row"><span class="info-label">Order No.</span><span class="info-val" style="font-family:monospace">{{ $passport->product->order_no }}</span></div>
                    @endif
                    @if($passport->product->style)
                    <div class="info-row"><span class="info-label">Style</span><span class="info-val">{{ $passport->product->style }}</span></div>
                    @endif
                    <div class="info-row"><span class="info-label">Category</span><span class="info-val">{{ $passport->product->category->name ?? '—' }}</span></div>
                    @if($passport->product->subcategory)
                    <div class="info-row"><span class="info-label">Subcategory</span><span class="info-val">{{ $passport->product->subcategory->name }}</span></div>
                    @endif
                    @if($passport->product->description)
                    <div style="margin-top:12px;padding-top:10px;border-top:1px solid #f1f5f9;font-size:12px;color:#64748b;line-height:1.6">{{ $passport->product->description }}</div>
                    @endif
                @else
                    <p style="color:#94a3b8;font-style:italic;text-align:center;padding:16px 0"><i class="fa-solid fa-circle-info"></i> Product details not specified.</p>
                @endif
            </div>

            {{-- Buyer & Supply Chain --}}
            <div class="dpp-card">
                <div class="dpp-card-head"><i class="fa-solid fa-building"></i> Buyer & Supply Chain</div>
                @if($passport->buyer)
                    <div style="font-size:15px;font-weight:700;color:var(--dark,#0f172a);margin-bottom:4px">{{ $passport->buyer->name }}</div>
                    @if($passport->buyer->company)
                    <div style="font-size:12px;color:#64748b;margin-bottom:2px">{{ $passport->buyer->company }}</div>
                    @endif
                    @if($passport->buyer->country)
                    <div style="font-size:11px;color:#94a3b8;margin-bottom:12px"><i class="fa-solid fa-location-dot"></i> {{ $passport->buyer->country }}</div>
                    @endif
                @else
                    <p style="color:#94a3b8;font-style:italic;font-size:13px;margin-bottom:12px">No buyer specified.</p>
                @endif
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:12px">
                    <div style="font-size:10px;text-transform:uppercase;font-weight:700;color:#16a34a;letter-spacing:1px;margin-bottom:4px"><i class="fa-solid fa-industry"></i> Manufacturing Facility</div>
                    <div style="font-size:13px;font-weight:600;color:#1e293b">TexEurop Bangladesh Ltd.</div>
                    <div style="font-size:11px;color:#64748b">Gazipur, Dhaka Division, Bangladesh</div>
                    <div style="font-size:11px;color:#64748b">BGMEA Factory ID: TW-00472</div>
                </div>
                @if($passport->eu_representative)
                <div style="margin-top:12px;padding:10px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px">
                    <div style="font-size:10px;text-transform:uppercase;font-weight:700;color:#2563eb;letter-spacing:1px;margin-bottom:3px"><i class="fa-solid fa-landmark"></i> EU Responsible Person (Art. 22 GPSR)</div>
                    <div style="font-size:12px;font-weight:600;color:#1e293b">{{ $passport->eu_representative }}</div>
                </div>
                @endif
            </div>

            {{-- Materials & Components --}}
            <div class="dpp-card full">
                <div class="dpp-card-head"><i class="fa-solid fa-layer-group"></i> Materials & Components</div>
                @if($passport->materials && count($passport->materials) > 0)
                    @foreach($passport->materials as $material)
                    <div class="mat-card">
                        <div class="mat-type">{{ $material->material_type }} {{ $material->percentage ? '· ' . $material->percentage . '%' : '' }}</div>
                        <div class="mat-name">{{ $material->material_name }}</div>
                        <div class="mat-meta">
                            @if($material->origin_country)<span><i class="fa-solid fa-location-dot"></i> {{ $material->origin_country }}</span>@endif
                            @if($material->supplier)<span><i class="fa-solid fa-truck"></i> {{ $material->supplier->name }}</span>@endif
                            @if($material->supplier && $material->supplier->factory_location)<span><i class="fa-solid fa-industry"></i> {{ $material->supplier->factory_location }}</span>@endif
                        </div>
                        @if($material->chemical_name)
                        <div class="mat-chemical"><i class="fa-solid fa-flask"></i> {{ $material->chemical_name }}@if($material->chemical_origin_country) — Origin: {{ $material->chemical_origin_country }}@endif</div>
                        @endif
                        @if($material->certificate_name)
                        <div class="mat-cert"><i class="fa-solid fa-certificate"></i> {{ $material->certificate_name }}</div>
                        @endif
                        @if($material->notes)
                        <div class="mat-notes">{{ $material->notes }}</div>
                        @endif
                    </div>
                    @endforeach
                @else
                    <p style="color:#94a3b8;font-style:italic;font-size:13px">No material data available.</p>
                @endif
            </div>

            {{-- Environmental Impact --}}
            <div class="dpp-card full">
                <div class="dpp-card-head"><i class="fa-solid fa-leaf"></i> Environmental Impact</div>
                <div class="footprint-grid">
                    <div class="fp-box">
                        <div class="fp-icon" style="color:#d97706"><i class="fa-solid fa-cloud"></i></div>
                        <div class="fp-val">{{ number_format($passport->carbon_footprint, 2) }} <span class="fp-unit">kg CO₂e</span></div>
                        <div class="fp-label">Carbon Footprint</div>
                        <div style="font-size:10px;color:#94a3b8;margin-top:2px">Cradle-to-gate per unit</div>
                    </div>
                    <div class="fp-box">
                        <div class="fp-icon" style="color:#2563eb"><i class="fa-solid fa-droplet"></i></div>
                        <div class="fp-val">{{ number_format($passport->water_footprint, 1) }} <span class="fp-unit">L</span></div>
                        <div class="fp-label">Water Footprint</div>
                        <div style="font-size:10px;color:#94a3b8;margin-top:2px">Process water per unit</div>
                    </div>
                    <div class="fp-box">
                        <div class="fp-icon" style="color:#16a34a"><i class="fa-solid fa-seedling"></i></div>
                        <div class="fp-val" style="font-size:20px">{{ $passport->certifications->count() }} <span class="fp-unit">Active</span></div>
                        <div class="fp-label">Certifications</div>
                        <div style="font-size:10px;color:#94a3b8;margin-top:2px">Verified standards</div>
                    </div>
                </div>
            </div>

            {{-- Certifications Marquee --}}
            @if($passport->certifications && count($passport->certifications) > 0)
            <div class="dpp-card full">
                <div class="dpp-card-head"><i class="fa-solid fa-award"></i> Certifications & Compliance</div>
                @php $certs = $passport->certifications; @endphp
                <div class="cert-marquee-wrapper">
                    <div class="cert-marquee-track" style="animation-duration:{{ max(count($certs) * 5, 18) }}s">
                        @foreach($certs as $cert)
                            <span class="cert-pill"><i class="fa-solid fa-circle-check"></i> {{ $cert->certificate_name }}</span>
                        @endforeach
                        @foreach($certs as $cert)
                            <span class="cert-pill"><i class="fa-solid fa-circle-check"></i> {{ $cert->certificate_name }}</span>
                        @endforeach
                    </div>
                </div>
                {{-- Certification Details Table --}}
                <div style="margin-top:14px;overflow-x:auto">
                    <table style="width:100%;font-size:12px;border-collapse:collapse">
                        <thead>
                            <tr style="background:#f8fafc;text-align:left">
                                <th style="padding:8px 10px;color:#64748b;font-weight:600;border-bottom:1px solid #e2e8f0">Certification</th>
                                <th style="padding:8px 10px;color:#64748b;font-weight:600;border-bottom:1px solid #e2e8f0">Issuing Body</th>
                                <th style="padding:8px 10px;color:#64748b;font-weight:600;border-bottom:1px solid #e2e8f0;text-align:right">Valid Until</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($certs as $cert)
                            <tr>
                                <td style="padding:8px 10px;border-bottom:1px solid #f1f5f9;color:#1e293b;font-weight:600">{{ $cert->certificate_name }}</td>
                                <td style="padding:8px 10px;border-bottom:1px solid #f1f5f9;color:#64748b">{{ $cert->issuing_body ?? '—' }}</td>
                                <td style="padding:8px 10px;border-bottom:1px solid #f1f5f9;color:#64748b;text-align:right;white-space:nowrap">{{ $cert->valid_until ? \Carbon\Carbon::parse($cert->valid_until)->format('d M Y') : '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- Recycling & Circular Economy --}}
            <div class="dpp-card full">
                <div class="dpp-card-head"><i class="fa-solid fa-recycle"></i> Recycling & Circular Economy</div>
                @if($passport->recycling_instructions)
                <div style="font-size:13px;line-height:1.7;color:#475569">{{ $passport->recycling_instructions }}</div>
                @else
                <p style="color:#94a3b8;font-style:italic;font-size:13px">No recycling instructions provided.</p>
                @endif
            </div>

            {{-- Traceability Timeline --}}
            <div class="dpp-card full">
                <div class="dpp-card-head"><i class="fa-solid fa-route"></i> Product Journey — Traceability</div>
                <div class="dpp-timeline">
                    <div class="tl-item"><strong>Raw Material Sourcing</strong> — Cotton sourced from certified organic farms; recycled polyester from post-consumer PET bottles</div>
                    <div class="tl-item"><strong>Yarn Spinning</strong> — Processed at Noman Spinning Mills, Gazipur, Bangladesh. GOTS/GRS certified facility.</div>
                    <div class="tl-item"><strong>Dyeing & Finishing</strong> — Indigo dyeing (denim) or reactive dyeing (knitwear) at ZDHC-compliant wet processing unit, Chattogram. Archroma® dyes used.</div>
                    <div class="tl-item"><strong>Cut, Make & Trim (CMT)</strong> — Manufactured at TexEurop Bangladesh Ltd., Gazipur. BGMEA member, SEDEX audited, WRAP certified.</div>
                    <div class="tl-item"><strong>Quality Assurance</strong> — AQL 2.5 inspection. OEKO-TEX Standard 100 tested for harmful substances.</div>
                    <div class="tl-item"><strong>Shipment to EU</strong> — Sea freight via Chittagong Port → Hamburg, Germany. EU Responsible Person: TexEurop GmbH, Berlin.</div>
                </div>
            </div>

        </div>

        {{-- Footer --}}
        <div class="dpp-footer">
            <div style="margin-bottom:10px">
                <span style="display:inline-flex;align-items:center;gap:5px;font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:1px"><i class="fa-solid fa-shield-halved" style="color:var(--primary,#0f172a)"></i> Verified by TexEurop Group</span>
            </div>
            <p>
                Digital Product Passport <strong>{{ $passport->passport_uid }}</strong> issued by <strong>TexEurop Bangladesh Ltd.</strong><br>
                Registered Office: TexEurop GmbH, Friedrichstraße 123, 10117 Berlin, Germany | Factory: Gazipur, Bangladesh<br>
                Issued: {{ $passport->created_at ? \Carbon\Carbon::parse($passport->created_at)->format('d M Y') : 'N/A' }} · <a href="{{ route('site.contact') }}">Contact for verification</a>
            </p>
            <div style="margin-top:12px;padding:10px;background:#f8fafc;border-radius:6px;display:inline-block">
                <span style="font-size:10px;color:#94a3b8">This passport is compliant with <strong style="color:#475569">EU Regulation 2024/1781</strong> — Ecodesign for Sustainable Products Regulation (ESPR)</span>
            </div>
        </div>

    </div>
</div>
@endsection

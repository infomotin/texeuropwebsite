@extends('layouts.admin')

@section('title', 'Digital Product Passports')

@php
    use SimpleSoftwareIO\QrCode\Facades\QrCode;
@endphp

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">
            <i class="fa-solid fa-passport" style="color: var(--primary);"></i> Digital Product Passports
        </h2>
        <p style="color: var(--text-muted); font-size: 14px;">
            Standalone DPP system — Manage buyers, products (with categories & subcategories), 
            materials (yarn, buttons, labels, zippers, chemicals) with supplier & certificate info, 
            and generate QR codes for public product transparency.
        </p>
    </div>
    <div>
        <a href="{{ route('admin.dpp.import') }}" class="btn btn-success" style="margin-right: 8px;">
            <i class="fa-solid fa-file-import"></i> Import from Excel
        </a>
        <a href="{{ route('admin.dpp.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Create Passport
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Passports ({{ $passports->total() }} total)</span>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($passports->isEmpty())
            <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">
                No passports found. 
                <a href="{{ route('admin.dpp.create') }}" style="color: var(--primary);">Create the first one</a>.
            </p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">QR</th>
                            <th>UID / Buyer</th>
                            <th>Product</th>
                            <th>Materials</th>
                            <th>Certifications</th>
                            <th>Carbon</th>
                            <th>Status</th>
                            <th style="width: 200px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($passports as $passport)
                        @php
                            $dppUrl = route('site.dpp.show', $passport->passport_uid);
                        @endphp
                        <tr>
                            <td>
                                <div style="position: relative; display: inline-block;" title="Scan to view DPP">
                                    {!! QrCode::size(40)->margin(0)->generate($dppUrl) !!}
                                </div>
                            </td>
                            <td>
                                <strong style="color: var(--primary); font-family: monospace; font-size: 13px;">{{ $passport->passport_uid }}</strong>
                                @if($passport->buyer)
                                    <div style="color: var(--text-muted); font-size: 11px;">
                                        <i class="fa-solid fa-user-tie"></i> {{ $passport->buyer->name }}
                                        @if($passport->buyer->company) ({{ $passport->buyer->company }}) @endif
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($passport->product)
                                    <div style="display: flex; gap: 8px; align-items: flex-start;">
                                        @if($passport->product->product_image)
                                            <img src="{{ asset('storage/' . $passport->product->product_image) }}" 
                                                 alt="Product image" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border-color); flex-shrink: 0;">
                                        @endif
                                        <div>
                                            <span style="color: #fff;">{{ $passport->product->name }}</span>
                                            @if($passport->product->sku)
                                                <div style="color: var(--text-muted); font-size: 11px;">SKU: {{ $passport->product->sku }}</div>
                                            @endif
                                            @if($passport->product->order_no || $passport->product->style)
                                                <div style="color: var(--text-muted); font-size: 10px;">
                                                    @if($passport->product->order_no) Order: {{ $passport->product->order_no }} @endif
                                                    @if($passport->product->order_no && $passport->product->style) | @endif
                                                    @if($passport->product->style) Style: {{ $passport->product->style }} @endif
                                                </div>
                                            @endif
                                            @if($passport->product->category)
                                                <div style="color: var(--text-muted); font-size: 10px;">
                                                    {{ $passport->product->category->name }}
                                                    @if($passport->product->subcategory) / {{ $passport->product->subcategory->name }} @endif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span style="color: var(--text-muted); font-style: italic;">No product</span>
                                @endif
                            </td>
                            <td>
                                @php $matCount = $passport->materials->count(); @endphp
                                @if($matCount > 0)
                                    <span style="color: #22c55e; font-size: 12px;">
                                        <i class="fa-solid fa-boxes"></i> {{ $matCount }} item(s)
                                    </span>
                                    <div style="font-size: 10px; color: var(--text-muted); margin-top: 2px;">
                                        @foreach($passport->materials->take(3) as $m)
                                            <div>{{ $m->material_type }}: {{ $m->material_name }}</div>
                                        @endforeach
                                        @if($matCount > 3) <div>+{{ $matCount - 3 }} more...</div> @endif
                                    </div>
                                @else
                                    <span style="color: var(--text-muted);">—</span>
                                @endif
                            </td>
                            <td>
                                @php $certCount = $passport->certifications->count(); @endphp
                                @if($certCount > 0)
                                    <div style="display: flex; flex-wrap: wrap; gap: 3px;">
                                        @foreach($passport->certifications as $cert)
                                            <span style="background: rgba(245,158,11,0.15); color: #f59e0b; padding: 2px 6px; border-radius: 4px; font-size: 10px; font-weight: 600; white-space: nowrap;">{{ $cert->certificate_name }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span style="color: var(--text-muted);">—</span>
                                @endif
                            </td>
                            <td>
                                @if($passport->carbon_footprint > 0)
                                    <span style="color: #f59e0b; font-size: 12px;">{{ number_format($passport->carbon_footprint, 1) }} kg</span>
                                @else
                                    <span style="color: var(--text-muted);">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $passport->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($passport->status) }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 6px; flex-wrap: wrap;">
                                    <a href="{{ $dppUrl }}" target="_blank" class="btn btn-info btn-sm" style="padding: 4px 8px;" title="View Public DPP Page">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="{{ route('site.dpp.tag', $passport->passport_uid) }}" target="_blank" class="btn btn-secondary btn-sm" style="padding: 4px 8px; background: var(--border-color);" title="Print QR Tag">
                                        <i class="fa-solid fa-tag"></i>
                                    </a>
                                    <a href="#" onclick="event.preventDefault(); downloadQR('{{ $dppUrl }}', '{{ $passport->passport_uid }}')" class="btn btn-secondary btn-sm" style="padding: 4px 8px; background: var(--border-color);" title="Download QR Code">
                                        <i class="fa-solid fa-qrcode"></i>
                                    </a>
                                    <a href="{{ route('admin.dpp.edit', $passport->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.dpp.destroy', $passport->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete passport {{ $passport->passport_uid }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="padding: 20px; border-top: 1px solid var(--border-color);">
                <x-admin-pagination :paginator="$passports" />
            </div>
        @endif
    </div>
</div>

<canvas id="qrCanvas" style="display: none;"></canvas>
<script>
function downloadQR(url, uid) {
    const canvas = document.getElementById('qrCanvas');
    const ctx = canvas.getContext('2d');
    canvas.width = 300;
    canvas.height = 300;
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, 300, 300);
    const img = new Image();
    img.crossOrigin = 'anonymous';
    const qrApiUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=' + encodeURIComponent(url);
    img.src = qrApiUrl;
    img.onload = function() {
        ctx.drawImage(img, 25, 15, 250, 250);
        ctx.fillStyle = '#000000';
        ctx.font = '12px monospace';
        ctx.textAlign = 'center';
        ctx.fillText(uid, 150, 290);
        const link = document.createElement('a');
        link.download = uid + '-QR.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    };
    img.onerror = function() { window.open(url, '_blank'); };
}
</script>
@endsection
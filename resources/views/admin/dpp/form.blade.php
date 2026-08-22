@extends('layouts.admin')

@section('title', isset($passport) ? 'Edit Digital Product Passport' : 'Create Digital Product Passport')

@section('content')
<div style="max-width: 1000px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h2 style="font-weight: 600; color: #ffffff;">
                <i class="fa-solid fa-passport" style="color: var(--primary);"></i>
                {{ isset($passport) ? 'Edit Digital Product Passport' : 'Create Digital Product Passport' }}
            </h2>
            <p style="color: var(--text-muted); font-size: 14px;">
                Complete standalone DPP system. Manage buyers, products (category/subcategory), materials with suppliers, chemicals & certificates.
            </p>
        </div>
        <a href="{{ route('admin.dpp.index') }}" class="btn btn-secondary" style="background: var(--border-color);">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Passport Details</span>
        </div>
        <div class="card-body">
            <form action="{{ isset($passport) ? route('admin.dpp.update', $passport->id) : route('admin.dpp.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($passport)) @method('PUT') @endif

                <!-- Section: Buyer & Identification -->
                <h4 style="color: #fff; margin-bottom: 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                    <i class="fa-solid fa-user-tie" style="color: var(--primary);"></i> Buyer & Identification
                </h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label" for="buyer_id">Buyer</label>
                        <select name="buyer_id" id="buyer_id" class="form-control">
                            <option value="">— Select Buyer (Optional) —</option>
                            @foreach($buyers as $buyer)
                                <option value="{{ $buyer->id }}" {{ old('buyer_id', $passport->buyer_id ?? '') == $buyer->id ? 'selected' : '' }}>
                                    {{ $buyer->name }} @if($buyer->company) ({{ $buyer->company }}) @endif
                                </option>
                            @endforeach
                        </select>
                        @error('buyer_id') <div style="color: #ef4444; font-size: 12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="passport_uid">Passport UID <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="passport_uid" id="passport_uid" class="form-control" 
                               value="{{ old('passport_uid', $passport->passport_uid ?? $suggestedUid) }}" required style="font-family: monospace;">
                        @error('passport_uid') <div style="color: #ef4444; font-size: 12px;">{{ $message }}</div> @enderror
                    </div>
                </div>

                <!-- Section: Product -->
                <h4 style="color: #fff; margin: 25px 0 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                    <i class="fa-solid fa-box" style="color: var(--primary);"></i> Product Information
                </h4>

                <!-- Product Name + SKU -->
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label" for="product_name">Product Name <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="product_name" id="product_name" class="form-control" 
                               value="{{ old('product_name', $passport->product->name ?? '') }}" placeholder="e.g. GOTS Organic Cotton Polo Shirt" required>
                        @error('product_name') <div style="color: #ef4444; font-size: 12px;">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="product_sku">SKU</label>
                        <input type="text" name="product_sku" id="product_sku" class="form-control" 
                               value="{{ old('product_sku', $passport->product->sku ?? '') }}" placeholder="e.g. TE-KW-001">
                    </div>
                </div>

                <!-- Order No + Style -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px;">
                    <div class="form-group">
                        <label class="form-label" for="order_no">Order No. <span style="color: var(--text-muted); font-size: 11px; font-weight: 400;">(Optional)</span></label>
                        <input type="text" name="order_no" id="order_no" class="form-control" 
                               value="{{ old('order_no', $passport->product->order_no ?? '') }}" placeholder="e.g. ORD-2026-001">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="style">Style <span style="color: var(--text-muted); font-size: 11px; font-weight: 400;">(Optional)</span></label>
                        <input type="text" name="style" id="style" class="form-control" 
                               value="{{ old('style', $passport->product->style ?? '') }}" placeholder="e.g. Polo Classic V2">
                    </div>
                </div>

                <!-- Category + Subcategory -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 10px;">
                    <div class="form-group">
                        <label class="form-label" for="category_id">Category</label>
                        <select name="category_id" id="category_id" class="form-control" onchange="loadSubcategories(this.value)">
                            <option value="">— Select Category —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $passport->product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="subcategory_id">Subcategory</label>
                        <select name="subcategory_id" id="subcategory_id" class="form-control">
                            <option value="">— Select Subcategory —</option>
                            @if(isset($passport) && $passport->product && $passport->product->subcategory)
                                <option value="{{ $passport->product->subcategory_id }}" selected>{{ $passport->product->subcategory->name }}</option>
                            @endif
                        </select>
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group" style="margin-top: 10px;">
                    <label class="form-label" for="product_description">Product Description</label>
                    <textarea name="product_description" id="product_description" class="form-control" rows="2" 
                              placeholder="Brief product description...">{{ old('product_description', $passport->product->description ?? '') }}</textarea>
                </div>

                <!-- Product Image -->
                <div class="form-group" style="margin-top: 10px;">
                    <label class="form-label" for="product_image">Product Image (Optional)</label>
                    <input type="file" name="product_image" id="product_image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    @if(!empty($passport->product) && !empty($passport->product->product_image))
                        <div style="margin-top: 8px;">
                            <img src="{{ asset('storage/' . $passport->product->product_image) }}" 
                                 alt="Current product image" style="max-width: 200px; max-height: 150px; border-radius: 6px; border: 1px solid var(--border-color);">
                        </div>
                    @endif
                    @error('product_image') <div style="color: #ef4444; font-size: 12px;">{{ $message }}</div> @enderror
                </div>

                <!-- Section: Materials / Components -->
                <h4 style="color: #fff; margin: 25px 0 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                    <i class="fa-solid fa-boxes" style="color: var(--primary);"></i> Materials & Components
                </h4>
                <p style="color: var(--text-muted); font-size: 12px; margin-bottom: 10px;">
                    Add yarn, buttons, labels, zippers, threads, interlining, chemicals, packaging, etc. Each item can link to a supplier with certificate.
                </p>

                <div id="materials-wrapper">
                    @php
                        $materials = old('material_types', $passport->materials ?? []);
                        $matCount = is_array($materials) && count($materials) > 0 ? count($materials) : 0;
                    @endphp
                    @if($matCount > 0)
                        @foreach($materials as $i => $mat)
                            @php
                                $matArr = $mat instanceof \App\Models\DppMaterial ? $mat : (object) $mat;
                            @endphp
                            <div class="material-row card" style="margin-bottom: 12px; background: #1a273f; border: 1px solid var(--border-color);">
                                <div class="card-body" style="padding: 15px;">
                                    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px;">
                                        <select name="material_types[]" class="form-control" style="flex: 1;">
                                            <option value="">— Type —</option>
                                            @foreach(['yarn', 'button', 'label', 'zipper', 'thread', 'interlining', 'chemical', 'packaging', 'trimming', 'elastic', 'lace', 'embroidery'] as $mt)
                                                <option value="{{ $mt }}" {{ ($matArr->material_type ?? '') == $mt ? 'selected' : '' }}>{{ ucfirst($mt) }}</option>
                                            @endforeach
                                        </select>
                                        <input type="text" name="material_names[]" class="form-control" value="{{ $matArr->material_name ?? '' }}" placeholder="Material name" style="flex: 2;">
                                        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.material-row').remove()" style="flex-shrink: 0;">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                        <input type="text" name="material_origins[]" class="form-control" value="{{ $matArr->origin_country ?? '' }}" placeholder="Origin country" style="flex: 1;">
                                        <input type="number" name="material_percentages[]" class="form-control" value="{{ $matArr->percentage ?? '' }}" placeholder="%" min="0" max="100" step="0.1" style="width: 80px;">
                                        <select name="material_suppliers[]" class="form-control" style="flex: 2;">
                                            <option value="">— Supplier —</option>
                                            @foreach($suppliers as $sup)
                                                <option value="{{ $sup->id }}" {{ ($matArr->supplier_id ?? '') == $sup->id ? 'selected' : '' }}>
                                                    {{ $sup->name }} ({{ $sup->type }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if(($matArr->material_type ?? '') === 'chemical')
                                    <div style="display: flex; gap: 10px; margin-top: 8px;">
                                        <input type="text" name="material_chemicals[]" class="form-control" value="{{ $matArr->chemical_name ?? '' }}" placeholder="Chemical name" style="flex: 2;">
                                        <input type="text" name="material_chemical_origins[]" class="form-control" value="{{ $matArr->chemical_origin_country ?? '' }}" placeholder="Chemical origin country" style="flex: 1;">
                                    </div>
                                    @endif
                                    <div style="display: flex; gap: 10px; margin-top: 8px; align-items: center;">
                                        <input type="file" name="material_cert_files[]" class="form-control" style="flex: 2; padding: 4px;" accept=".pdf,.jpg,.jpeg,.png">
                                        <input type="text" name="material_cert_names[]" class="form-control" value="{{ $matArr->certificate_name ?? '' }}" placeholder="Certificate name" style="flex: 1;">
                                        <input type="text" name="material_notes[]" class="form-control" value="{{ $matArr->notes ?? '' }}" placeholder="Notes" style="flex: 1;">
                                    </div>
                                    @if($matArr->certificate_file ?? false)
                                        <div style="margin-top: 5px; font-size: 11px;">
                                            <a href="{{ asset('storage/' . $matArr->certificate_file) }}" target="_blank" style="color: var(--primary);">
                                                <i class="fa-solid fa-file"></i> View uploaded certificate
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Empty row -->
                        <div class="material-row card" style="margin-bottom: 12px; background: #1a273f; border: 1px solid var(--border-color);">
                            <div class="card-body" style="padding: 15px;">
                                <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px;">
                                    <select name="material_types[]" class="form-control" style="flex: 1;">
                                        <option value="">— Type —</option>
                                        @foreach(['yarn', 'button', 'label', 'zipper', 'thread', 'interlining', 'chemical', 'packaging', 'trimming', 'elastic', 'lace', 'embroidery'] as $mt)
                                            <option value="{{ $mt }}">{{ ucfirst($mt) }}</option>
                                        @endforeach
                                    </select>
                                    <input type="text" name="material_names[]" class="form-control" placeholder="Material name" style="flex: 2;">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.material-row').remove()" style="flex-shrink: 0;">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <input type="text" name="material_origins[]" class="form-control" placeholder="Origin country" style="flex: 1;">
                                    <input type="number" name="material_percentages[]" class="form-control" placeholder="%" min="0" max="100" step="0.1" style="width: 80px;">
                                    <select name="material_suppliers[]" class="form-control" style="flex: 2;">
                                        <option value="">— Supplier —</option>
                                        @foreach($suppliers as $sup)
                                            <option value="{{ $sup->id }}">{{ $sup->name }} ({{ $sup->type }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div style="display: flex; gap: 10px; margin-top: 8px; align-items: center;">
                                    <input type="text" name="material_chemicals[]" class="form-control" placeholder="Chemical name (if dyeing/chemical)" style="flex: 2;">
                                    <input type="text" name="material_chemical_origins[]" class="form-control" placeholder="Chemical origin country" style="flex: 1;">
                                </div>
                                <div style="display: flex; gap: 10px; margin-top: 8px; align-items: center;">
                                    <input type="file" name="material_cert_files[]" class="form-control" style="flex: 2; padding: 4px;" accept=".pdf,.jpg,.jpeg,.png">
                                    <input type="text" name="material_cert_names[]" class="form-control" placeholder="Certificate name" style="flex: 1;">
                                    <input type="text" name="material_notes[]" class="form-control" placeholder="Notes" style="flex: 1;">
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                <button type="button" id="add-material" class="btn btn-sm btn-secondary" style="background: var(--border-color);">
                    <i class="fa-solid fa-plus"></i> Add Material
                </button>

                <!-- Section: Certifications -->
                <h4 style="color: #fff; margin: 25px 0 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                    <i class="fa-solid fa-certificate" style="color: #f59e0b;"></i> Certifications (per passport)
                </h4>

                <div id="certs-wrapper">
                    @php
                        $certs = old('cert_names', $passport->certifications ?? []);
                        $certCount = is_array($certs) && count($certs) > 0 ? count($certs) : 0;
                    @endphp
                    @if($certCount > 0)
                        @foreach($certs as $i => $cert)
                            @php $certArr = $cert instanceof \App\Models\DppCertification ? $cert : (object) $cert; @endphp
                            <div class="cert-row" style="display: flex; gap: 10px; margin-bottom: 8px; align-items: center; flex-wrap: wrap;">
                                <input type="text" name="cert_names[]" class="form-control" value="{{ $certArr->certificate_name ?? '' }}" placeholder="Certificate name (e.g. GOTS)" style="flex: 2;">
                                <input type="text" name="cert_bodies[]" class="form-control" value="{{ $certArr->issuing_body ?? '' }}" placeholder="Issuing body" style="flex: 2;">
                                <input type="date" name="cert_valid_until[]" class="form-control" value="{{ $certArr->valid_until ? ($certArr->valid_until instanceof \Carbon\Carbon ? $certArr->valid_until->format('Y-m-d') : $certArr->valid_until) : '' }}" style="flex: 1;">
                                <input type="file" name="cert_files[]" class="form-control" style="flex: 1; padding: 4px;" accept=".pdf,.jpg,.jpeg,.png">
                                @if($certArr->certificate_file ?? false)
                                    <span style="font-size: 11px;"><a href="{{ asset('storage/' . $certArr->certificate_file) }}" target="_blank" style="color: var(--primary);">View</a></span>
                                @endif
                                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.cert-row').remove()">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                        @endforeach
                    @else
                        <div class="cert-row" style="display: flex; gap: 10px; margin-bottom: 8px; align-items: center; flex-wrap: wrap;">
                            <input type="text" name="cert_names[]" class="form-control" placeholder="Certificate name (e.g. GOTS)" style="flex: 2;">
                            <input type="text" name="cert_bodies[]" class="form-control" placeholder="Issuing body" style="flex: 2;">
                            <input type="date" name="cert_valid_until[]" class="form-control" style="flex: 1;">
                            <input type="file" name="cert_files[]" class="form-control" style="flex: 1; padding: 4px;" accept=".pdf,.jpg,.jpeg,.png">
                            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.cert-row').remove()">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    @endif
                </div>
                <button type="button" id="add-cert" class="btn btn-sm btn-secondary" style="background: var(--border-color);">
                    <i class="fa-solid fa-plus"></i> Add Certification
                </button>

                <!-- Section: Environmental & EU -->
                <h4 style="color: #fff; margin: 25px 0 15px; border-bottom: 1px solid var(--border-color); padding-bottom: 8px;">
                    <i class="fa-solid fa-leaf" style="color: #22c55e;"></i> Environmental Impact & EU Compliance
                </h4>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label"><i class="fa-solid fa-cloud" style="color: #f59e0b;"></i> Carbon Footprint (kg CO₂e)</label>
                        <input type="number" name="carbon_footprint" class="form-control" value="{{ old('carbon_footprint', $passport->carbon_footprint ?? '') }}" min="0" step="0.01" placeholder="0.00">
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fa-solid fa-droplet" style="color: #3b82f6;"></i> Water Footprint (Liters)</label>
                        <input type="number" name="water_footprint" class="form-control" value="{{ old('water_footprint', $passport->water_footprint ?? '') }}" min="0" step="0.01" placeholder="0.00">
                    </div>
                </div>

                <div class="form-group" style="margin-top: 10px;">
                    <label class="form-label"><i class="fa-solid fa-recycle" style="color: #22c55e;"></i> Recycling & End-of-Life Instructions</label>
                    <textarea name="recycling_instructions" class="form-control" rows="2" placeholder="How to recycle/dispose...">{{ old('recycling_instructions', $passport->recycling_instructions ?? '') }}</textarea>
                </div>

                <div class="form-group" style="margin-top: 10px;">
                    <label class="form-label"><i class="fa-solid fa-building-columns" style="color: var(--primary);"></i> EU Responsible / Representative</label>
                    <input type="text" name="eu_representative" class="form-control" value="{{ old('eu_representative', $passport->eu_representative ?? '') }}" placeholder="e.g. TexEurop GmbH, Berlin, Germany">
                </div>

                <!-- Status -->
                <div class="form-group" style="margin-top: 15px;">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" style="max-width: 200px;">
                        <option value="active" {{ old('status', $passport->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="draft" {{ old('status', $passport->status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                <!-- Submit -->
                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                    <a href="{{ route('admin.dpp.index') }}" class="btn btn-secondary" style="background: var(--border-color);">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> {{ isset($passport) ? 'Save Changes' : 'Create Passport' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Load subcategories via AJAX
function loadSubcategories(categoryId) {
    const subSelect = document.getElementById('subcategory_id');
    subSelect.innerHTML = '<option value="">Loading...</option>';
    if (!categoryId) {
        subSelect.innerHTML = '<option value="">— Select Subcategory —</option>';
        return;
    }
    fetch('/admin/dpp/subcategories/' + categoryId)
        .then(r => r.json())
        .then(data => {
            subSelect.innerHTML = '<option value="">— Select Subcategory —</option>';
            data.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.name;
                subSelect.appendChild(opt);
            });
        })
        .catch(() => {
            subSelect.innerHTML = '<option value="">— Select Subcategory —</option>';
        });
}

// Add material row
document.getElementById('add-material').addEventListener('click', function() {
    const wrapper = document.getElementById('materials-wrapper');
    const row = document.createElement('div');
    row.className = 'material-row card';
    row.style.cssText = 'margin-bottom: 12px; background: #1a273f; border: 1px solid var(--border-color);';
    row.innerHTML = `
        <div class="card-body" style="padding: 15px;">
            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px;">
                <select name="material_types[]" class="form-control" style="flex: 1;">
                    <option value="">— Type —</option>
                    ${['yarn','button','label','zipper','thread','interlining','chemical','packaging','trimming','elastic','lace','embroidery'].map(t => '<option value="'+t+'">'+t.charAt(0).toUpperCase()+t.slice(1)+'</option>').join('')}
                </select>
                <input type="text" name="material_names[]" class="form-control" placeholder="Material name" style="flex: 2;">
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.material-row').remove()" style="flex-shrink: 0;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="text" name="material_origins[]" class="form-control" placeholder="Origin country" style="flex: 1;">
                <input type="number" name="material_percentages[]" class="form-control" placeholder="%" min="0" max="100" step="0.1" style="width: 80px;">
                <select name="material_suppliers[]" class="form-control" style="flex: 2;">
                    <option value="">— Supplier —</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}">{{ $sup->name }} ({{ $sup->type }})</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 8px;">
                <input type="text" name="material_chemicals[]" class="form-control" placeholder="Chemical name (if dyeing/chemical)" style="flex: 2;">
                <input type="text" name="material_chemical_origins[]" class="form-control" placeholder="Chemical origin country" style="flex: 1;">
            </div>
            <div style="display: flex; gap: 10px; margin-top: 8px; align-items: center;">
                <input type="file" name="material_cert_files[]" class="form-control" style="flex: 2; padding: 4px;" accept=".pdf,.jpg,.jpeg,.png">
                <input type="text" name="material_cert_names[]" class="form-control" placeholder="Certificate name" style="flex: 1;">
                <input type="text" name="material_notes[]" class="form-control" placeholder="Notes" style="flex: 1;">
            </div>
        </div>
    `;
    wrapper.appendChild(row);
});

// Add certification row
document.getElementById('add-cert').addEventListener('click', function() {
    const wrapper = document.getElementById('certs-wrapper');
    const row = document.createElement('div');
    row.className = 'cert-row';
    row.style.cssText = 'display: flex; gap: 10px; margin-bottom: 8px; align-items: center; flex-wrap: wrap;';
    row.innerHTML = `
        <input type="text" name="cert_names[]" class="form-control" placeholder="Certificate name" style="flex: 2;">
        <input type="text" name="cert_bodies[]" class="form-control" placeholder="Issuing body" style="flex: 2;">
        <input type="date" name="cert_valid_until[]" class="form-control" style="flex: 1;">
        <input type="file" name="cert_files[]" class="form-control" style="flex: 1; padding: 4px;" accept=".pdf,.jpg,.jpeg,.png">
        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.cert-row').remove()">
            <i class="fa-solid fa-xmark"></i>
        </button>
    `;
    wrapper.appendChild(row);
});
</script>
@endsection
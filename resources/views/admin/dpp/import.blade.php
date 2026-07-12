@extends('layouts.admin')

@section('title', 'Import DPP from Excel')

@section('content')
<div style="max-width: 900px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h2 style="font-weight: 600; color: #ffffff;">
                <i class="fa-solid fa-file-import" style="color: var(--primary);"></i> Import DPP from Excel
            </h2>
            <p style="color: var(--text-muted); font-size: 14px;">
                Download the template, fill in your data, attach product photos, then upload to bulk-import Digital Product Passports.
            </p>
        </div>
        <a href="{{ route('admin.dpp.index') }}" class="btn btn-secondary" style="background: var(--border-color);">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <!-- Step 1: Download Template -->
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-download" style="color: #22c55e; margin-right: 6px;"></i> Step 1: Download Template</span>
        </div>
        <div class="card-body">
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 15px;">
                Download the Excel template with example data. The template has 33 columns covering passport, product, materials, and certifications.
            </p>
            <a href="{{ route('admin.dpp.template.download') }}" class="btn btn-success">
                <i class="fa-solid fa-file-excel"></i> Download Template (.xlsx)
            </a>
            <div style="margin-top: 15px; padding: 12px; background: rgba(34,197,94,0.08); border: 1px solid rgba(34,197,94,0.2); border-radius: 6px;">
                <p style="color: #22c55e; font-size: 12px; font-weight: 600; margin-bottom: 6px;">
                    <i class="fa-solid fa-circle-info"></i> Template Columns (Required marked with *)
                </p>
                <div style="color: var(--text-muted); font-size: 12px; line-height: 1.8;">
                    <strong>Passport:</strong> Passport UID*, Buyer Name<br>
                    <strong>Product:</strong> Product Name*, SKU, Order No., Style, Category, Subcategory, Description, Product Image Filename<br>
                    <strong>Environmental:</strong> Carbon Footprint, Water Footprint, Recycling Instructions, EU Representative, Status<br>
                    <strong>Material 1:</strong> Type, Name, Origin, %, Supplier Name, Cert Name<br>
                    <strong>Material 2:</strong> Type, Name, Origin, %, Supplier Name, Cert Name<br>
                    <strong>Certification 1:</strong> Name, Issuing Body, Valid Until<br>
                    <strong>Certification 2:</strong> Name, Issuing Body, Valid Until
                </div>
            </div>
        </div>
    </div>

    <!-- Step 2: Upload -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-upload" style="color: var(--primary); margin-right: 6px;"></i> Step 2: Upload Excel + Photos</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.dpp.import.process') }}" method="POST" enctype="multipart/form-data" id="importForm">
                @csrf

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" for="excel_file">
                        Excel File <span style="color: var(--danger);">*</span>
                    </label>
                    <input type="file" name="excel_file" id="excel_file" class="form-control" 
                           accept=".xlsx,.xls,.csv" required>
                    @error('excel_file') <div style="color: #ef4444; font-size: 12px;">{{ $message }}</div> @enderror
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" for="photos">
                        Product Photos <span style="color: var(--text-muted); font-size: 11px; font-weight: 400;">(Optional — match filenames to "Product Image Filename" column)</span>
                    </label>
                    <input type="file" name="photos[]" id="photos" class="form-control" 
                           accept=".jpg,.jpeg,.png,.webp" multiple>
                    <p style="color: var(--text-muted); font-size: 12px; margin-top: 5px;">
                        Select all product images at once. Filenames in the Excel must match exactly (e.g. <code>polo-shirt.jpg</code>).
                    </p>
                    @error('photos.*') <div style="color: #ef4444; font-size: 12px;">{{ $message }}</div> @enderror
                    <div id="photoPreview" style="margin-top: 10px; display: flex; gap: 8px; flex-wrap: wrap;"></div>
                </div>

                <div style="padding: 12px; background: rgba(0,56,73,0.08); border: 1px solid rgba(0,56,73,0.2); border-radius: 6px; margin-bottom: 20px;">
                    <p style="color: var(--primary); font-size: 12px; font-weight: 600; margin-bottom: 6px;">
                        <i class="fa-solid fa-triangle-exclamation"></i> Important Notes
                    </p>
                    <ul style="color: var(--text-muted); font-size: 12px; line-height: 1.8; margin: 0; padding-left: 18px;">
                        <li>Passports with existing UIDs will be <strong>skipped</strong> (no duplicates)</li>
                        <li>Buyer, Category, Subcategory, and Supplier names must <strong>match existing records</strong> exactly</li>
                        <li>Material and Certification columns beyond the 2nd set are ignored</li>
                        <li>Status defaults to <code>active</code> if left empty</li>
                        <li>Product photos are optional — leave "Product Image Filename" blank if no photo</li>
                    </ul>
                </div>

                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <a href="{{ route('admin.dpp.index') }}" class="btn btn-secondary" style="background: var(--border-color);">Cancel</a>
                    <button type="submit" class="btn btn-primary" id="importBtn">
                        <i class="fa-solid fa-file-import"></i> Import Passports
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('photos').addEventListener('change', function(e) {
    const preview = document.getElementById('photoPreview');
    preview.innerHTML = '';
    const files = Array.from(e.target.files);
    if (files.length > 0) {
        const info = document.createElement('div');
        info.style.cssText = 'color: var(--text-muted); font-size: 12px; width: 100%; margin-bottom: 4px;';
        info.textContent = files.length + ' file(s) selected:';
        preview.appendChild(info);
    }
    files.forEach(function(file) {
        const tag = document.createElement('span');
        tag.style.cssText = 'background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); border-radius: 4px; padding: 3px 8px; font-size: 11px; color: var(--text-muted);';
        tag.textContent = file.name;
        preview.appendChild(tag);
    });
});

document.getElementById('importForm').addEventListener('submit', function() {
    const btn = document.getElementById('importBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Importing...';
});
</script>
@endsection

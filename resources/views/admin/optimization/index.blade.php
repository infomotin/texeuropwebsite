@extends('layouts/admin')

@section('title', 'Image Optimization')

@section('styles')
<style>
    .stat-box { background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 8px; padding: 20px; text-align: center; }
    .stat-value { font-size: 28px; font-weight: 700; color: #fff; }
    .stat-label { font-size: 11px; color: var(--text-muted); margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
    .quality-slider { width: 100%; accent-color: var(--primary); }
    .quality-value { font-size: 18px; font-weight: 700; color: var(--primary); min-width: 40px; display: inline-block; }
    .toggle-wrapper { display: flex; align-items: center; gap: 12px; }
    .toggle { position: relative; width: 44px; height: 24px; flex-shrink: 0; }
    .toggle input { opacity: 0; width: 0; height: 0; }
    .toggle-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background: #555; border-radius: 24px; transition: 0.3s; }
    .toggle-slider::before { content: ''; position: absolute; height: 18px; width: 18px; left: 3px; bottom: 3px; background: #fff; border-radius: 50%; transition: 0.3s; }
    .toggle input:checked + .toggle-slider { background: var(--primary); }
    .toggle input:checked + .toggle-slider::before { transform: translateX(20px); }
    .progress-bar { height: 6px; background: var(--border-color); border-radius: 3px; overflow: hidden; margin-top: 16px; display: none; }
    .progress-bar-fill { height: 100%; background: var(--primary); border-radius: 3px; width: 0%; transition: width 0.3s; }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Image Optimization</h2>
        <p style="color: var(--text-muted); font-size: 14px;">
            Auto-resize, compress, and convert images to WebP for faster page loads.
            Settings apply to all new uploads across the site.
        </p>
    </div>
</div>

<!-- Stats Row -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
    <div class="stat-box">
        <div class="stat-value">{{ $imageStats['total_files'] }}</div>
        <div class="stat-label">Total Images</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ $imageStats['total_size_mb'] }} MB</div>
        <div class="stat-label">Total Storage</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ $imageStats['webp_files'] }}</div>
        <div class="stat-label">WebP Files</div>
    </div>
</div>

<form action="{{ route('admin.optimization.update') }}" method="POST">
    @csrf

    <div class="card" style="margin-bottom: 20px;">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-sliders"></i> Optimization Settings</span>
        </div>
        <div class="card-body">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">

                <!-- Left Column -->
                <div>
                    <div class="form-group">
                        <div class="toggle-wrapper">
                            <label class="toggle">
                                <input type="hidden" name="optimization_enabled" value="0">
                                <input type="checkbox" name="optimization_enabled" value="1" {{ ($settings['optimization_enabled']->value ?? '1') === '1' ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                            <div>
                                <strong style="color: #fff;">Auto-Optimize Images</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">Resize & compress every uploaded image automatically</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Max Width (px)</label>
                        <input type="number" name="optimization_max_width" class="form-control" value="{{ $settings['optimization_max_width']->value ?? '1920' }}" min="100" max="4000">
                        <small class="form-text">Images wider than this will be resized proportionally.</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Max Height (px)</label>
                        <input type="number" name="optimization_max_height" class="form-control" value="{{ $settings['optimization_max_height']->value ?? '1920' }}" min="100" max="4000">
                        <small class="form-text">Images taller than this will be resized proportionally.</small>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div class="form-group">
                        <label class="form-label">JPEG / WebP Quality: <span class="quality-value" id="qualityDisplay">{{ $settings['optimization_quality']->value ?? '80' }}</span>%</label>
                        <input type="range" name="optimization_quality" id="qualitySlider" class="quality-slider" value="{{ $settings['optimization_quality']->value ?? '80' }}" min="10" max="100">
                        <div style="display: flex; justify-content: space-between; font-size: 10px; color: var(--text-muted);">
                            <span>Smaller</span>
                            <span>Better quality</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="toggle-wrapper">
                            <label class="toggle">
                                <input type="hidden" name="optimization_convert_webp" value="0">
                                <input type="checkbox" name="optimization_convert_webp" value="1" {{ ($settings['optimization_convert_webp']->value ?? '1') === '1' ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                            <div>
                                <strong style="color: #fff;">Generate WebP</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">Create .webp copies alongside originals for modern browsers</div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="toggle-wrapper">
                            <label class="toggle">
                                <input type="hidden" name="optimization_keep_original" value="0">
                                <input type="checkbox" name="optimization_keep_original" value="1" {{ ($settings['optimization_keep_original']->value ?? '0') === '1' ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                            <div>
                                <strong style="color: #fff;">Keep Original</strong>
                                <div style="font-size: 11px; color: var(--text-muted);">Save a copy of the full-resolution original before resizing</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid var(--border-color); display: flex; gap: 12px; justify-content: flex-end;">
                <a href="{{ route('admin.optimization.reset') }}" class="btn btn-warning" onclick="return confirm('Reset all optimization settings to defaults?');">
                    <i class="fa-solid fa-rotate-left"></i> Reset Defaults
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Save Settings
                </button>
            </div>
        </div>
    </div>
</form>

<!-- Scan & Optimize Existing -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-magnifying-glass"></i> Optimize Existing Images</span>
    </div>
    <div class="card-body">
        <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 16px;">
            Scan all uploaded images and apply current optimization settings (resize, compress, generate WebP).
            Original files will be overwritten unless "Keep Original" is enabled.
        </p>

        <div id="scanProgress" class="progress-bar">
            <div class="progress-bar-fill" id="scanProgressFill"></div>
        </div>

        <div id="scanResult" style="display: none; margin-bottom: 16px; padding: 12px; border-radius: 6px; background: rgba(36, 202, 161, 0.1); border: 1px solid var(--primary); color: var(--primary); font-size: 13px;"></div>

        <div style="display: flex; gap: 12px;">
            <form action="{{ route('admin.optimization.scan') }}" method="POST" id="scanForm" onsubmit="return startScan(this);">
                @csrf
                <button type="submit" class="btn btn-primary" id="scanBtn">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Scan & Optimize All Images
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Quality slider live display
    const slider = document.getElementById('qualitySlider');
    const display = document.getElementById('qualityDisplay');
    if (slider && display) {
        slider.addEventListener('input', function() {
            display.textContent = this.value;
        });
    }

    // Scan form
    function startScan(form) {
        const btn = document.getElementById('scanBtn');
        const progress = document.getElementById('scanProgress');
        const fill = document.getElementById('scanProgressFill');
        const result = document.getElementById('scanResult');

        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Optimizing...';
        progress.style.display = 'block';
        fill.style.width = '60%';
        result.style.display = 'none';

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(r => r.text()).then(html => {
            fill.style.width = '100%';
            setTimeout(() => {
                // Reload to show updated stats
                window.location.reload();
            }, 1000);
        }).catch(() => {
            fill.style.width = '0%';
            progress.style.display = 'none';
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-wand-magic-sparkles"></i> Scan & Optimize All Images';
        });

        return false;
    }
</script>
@endsection

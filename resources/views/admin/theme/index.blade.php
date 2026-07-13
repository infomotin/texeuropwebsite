@extends('layouts/admin')

@section('title', 'Theme Customizer')

@section('styles')
<style>
.color-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.color-item { display: flex; flex-direction: column; gap: 8px; }
.color-label { font-size: 12px; color: var(--text-muted); font-weight: 500; }
.color-picker-wrapper { display: flex; gap: 10px; align-items: center; }
.color-picker { width: 48px; height: 48px; border: 2px solid var(--border-color); border-radius: 8px; cursor: pointer; padding: 0; overflow: hidden; }
.color-picker::-webkit-color-swatch-wrapper { padding: 0; }
.color-picker::-webkit-color-swatch { border: none; border-radius: 6px; }
.color-hex { font-family: monospace; font-size: 13px; color: var(--text-muted); }
.preview-bar { height: 6px; border-radius: 3px; margin-top: 4px; transition: all 0.3s; }
.layout-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.layout-card { background: var(--bg-card); border: 2px solid var(--border-color); border-radius: 8px; padding: 20px; cursor: pointer; transition: all 0.3s; text-align: center; }
.layout-card:hover { border-color: var(--primary); }
.layout-card.active { border-color: var(--primary); background: rgba(36,202,161,0.05); }
.layout-card-icon { font-size: 32px; color: var(--primary); margin-bottom: 10px; }
.layout-card-title { font-size: 14px; font-weight: 600; color: #fff; }
.layout-card-desc { font-size: 11px; color: var(--text-muted); margin-top: 5px; }
.tab-btn { background: none; border: none; color: var(--text-muted); font-size: 14px; font-weight: 600; padding: 12px 20px; cursor: pointer; border-bottom: 2px solid transparent; transition: all 0.3s; font-family: inherit; }
.tab-btn:hover { color: var(--primary); }
.tab-btn.active { color: var(--primary); border-bottom-color: var(--primary); }
.tab-content { display: none; }
.tab-content.active { display: block; }
</style>
@endsection

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Theme Customizer</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Customize colors, layout, header, and footer settings across the entire frontend.</p>
    </div>
    <form action="{{ route('admin.theme.reset') }}" method="POST" onsubmit="return confirm('Reset all theme settings to defaults?');">
        @csrf
        <button type="submit" class="btn btn-warning"><i class="fa-solid fa-rotate-left"></i> Reset Defaults</button>
    </form>
</div>

<form action="{{ route('admin.theme.update-colors') }}" method="POST">
    @csrf

    <!-- Tabs -->
    <div class="card">
        <div style="display: flex; gap: 0; border-bottom: 1px solid var(--border-color); padding: 0 20px;">
            <button type="button" class="tab-btn active" onclick="switchTab('colors', this)">Color Profile</button>
            <button type="button" class="tab-btn" onclick="switchTab('layout', this)">Layout Settings</button>
        </div>

        <!-- Colors Tab -->
        <div class="tab-content active" id="tab-colors">
            <div class="card-body">
                <div class="color-grid">
                    <div class="color-item">
                        <label class="color-label">Primary Color</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="color_primary" value="{{ $settings['color_primary']->value ?? '#003849' }}" class="color-picker" oninput="this.nextElementSibling.textContent=this.value">
                            <span class="color-hex">{{ $settings['color_primary']->value ?? '#003849' }}</span>
                        </div>
                        <div class="preview-bar" style="background: {{ $settings['color_primary']->value ?? '#003849' }};"></div>
                    </div>
                    <div class="color-item">
                        <label class="color-label">Accent Color</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="color_accent" value="{{ $settings['color_accent']->value ?? '#107eb6' }}" class="color-picker" oninput="this.nextElementSibling.textContent=this.value">
                            <span class="color-hex">{{ $settings['color_accent']->value ?? '#107eb6' }}</span>
                        </div>
                        <div class="preview-bar" style="background: {{ $settings['color_accent']->value ?? '#107eb6' }};"></div>
                    </div>
                    <div class="color-item">
                        <label class="color-label">Accent Hover</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="color_accent_hover" value="{{ $settings['color_accent_hover']->value ?? '#0d6a9a' }}" class="color-picker" oninput="this.nextElementSibling.textContent=this.value">
                            <span class="color-hex">{{ $settings['color_accent_hover']->value ?? '#0d6a9a' }}</span>
                        </div>
                        <div class="preview-bar" style="background: {{ $settings['color_accent_hover']->value ?? '#0d6a9a' }};"></div>
                    </div>
                    <div class="color-item">
                        <label class="color-label">Accent Light</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="color_accent_light" value="{{ $settings['color_accent_light']->value ?? '#e8f4f8' }}" class="color-picker" oninput="this.nextElementSibling.textContent=this.value">
                            <span class="color-hex">{{ $settings['color_accent_light']->value ?? '#e8f4f8' }}</span>
                        </div>
                        <div class="preview-bar" style="background: {{ $settings['color_accent_light']->value ?? '#e8f4f8' }};"></div>
                    </div>
                    <div class="color-item">
                        <label class="color-label">Dark Background</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="color_dark" value="{{ $settings['color_dark']->value ?? '#1a1a2e' }}" class="color-picker" oninput="this.nextElementSibling.textContent=this.value">
                            <span class="color-hex">{{ $settings['color_dark']->value ?? '#1a1a2e' }}</span>
                        </div>
                        <div class="preview-bar" style="background: {{ $settings['color_dark']->value ?? '#1a1a2e' }};"></div>
                    </div>
                    <div class="color-item">
                        <label class="color-label">Dark Alt Background</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="color_dark_alt" value="{{ $settings['color_dark_alt']->value ?? '#16213e' }}" class="color-picker" oninput="this.nextElementSibling.textContent=this.value">
                            <span class="color-hex">{{ $settings['color_dark_alt']->value ?? '#16213e' }}</span>
                        </div>
                        <div class="preview-bar" style="background: {{ $settings['color_dark_alt']->value ?? '#16213e' }};"></div>
                    </div>
                    <div class="color-item">
                        <label class="color-label">Text Main</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="color_text_main" value="{{ $settings['color_text_main']->value ?? '#2d3748' }}" class="color-picker" oninput="this.nextElementSibling.textContent=this.value">
                            <span class="color-hex">{{ $settings['color_text_main']->value ?? '#2d3748' }}</span>
                        </div>
                        <div class="preview-bar" style="background: {{ $settings['color_text_main']->value ?? '#2d3748' }};"></div>
                    </div>
                    <div class="color-item">
                        <label class="color-label">Text Muted</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="color_text_muted" value="{{ $settings['color_text_muted']->value ?? '#6b7a8d' }}" class="color-picker" oninput="this.nextElementSibling.textContent=this.value">
                            <span class="color-hex">{{ $settings['color_text_muted']->value ?? '#6b7a8d' }}</span>
                        </div>
                        <div class="preview-bar" style="background: {{ $settings['color_text_muted']->value ?? '#6b7a8d' }};"></div>
                    </div>
                    <div class="color-item">
                        <label class="color-label">Gold / Highlight</label>
                        <div class="color-picker-wrapper">
                            <input type="color" name="color_gold" value="{{ $settings['color_gold']->value ?? '#c8a951' }}" class="color-picker" oninput="this.nextElementSibling.textContent=this.value">
                            <span class="color-hex">{{ $settings['color_gold']->value ?? '#c8a951' }}</span>
                        </div>
                        <div class="preview-bar" style="background: {{ $settings['color_gold']->value ?? '#c8a951' }};"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Layout Tab -->
        <div class="tab-content" id="tab-layout">
            <div class="card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div>
                        <h4 style="color: #fff; font-size: 15px; font-weight: 600; margin-bottom: 20px;">Header Settings</h4>
                        <div class="form-group">
                            <label class="form-label">Header Style</label>
                            <select name="header_style" class="form-control">
                                <option value="default" {{ ($settings['header_style']->value ?? '') === 'default' ? 'selected' : '' }}>Default</option>
                                <option value="transparent" {{ ($settings['header_style']->value ?? '') === 'transparent' ? 'selected' : '' }}>Transparent (Overlay)</option>
                                <option value="compact" {{ ($settings['header_style']->value ?? '') === 'compact' ? 'selected' : '' }}>Compact</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Header Layout</label>
                            <select name="header_layout" class="form-control">
                                <option value="standard" {{ ($settings['header_layout']->value ?? '') === 'standard' ? 'selected' : '' }}>Standard (Logo Left, Nav Right)</option>
                                <option value="centered" {{ ($settings['header_layout']->value ?? '') === 'centered' ? 'selected' : '' }}>Centered (Logo Center)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Show Top Info Bar</label>
                            <select name="show_top_bar" class="form-control">
                                <option value="1" {{ ($settings['show_top_bar']->value ?? '1') === '1' ? 'selected' : '' }}>Show</option>
                                <option value="0" {{ ($settings['show_top_bar']->value ?? '1') === '0' ? 'selected' : '' }}>Hide</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Show Certification Banner</label>
                            <select name="show_cert_banner" class="form-control">
                                <option value="1" {{ ($settings['show_cert_banner']->value ?? '1') === '1' ? 'selected' : '' }}>Show</option>
                                <option value="0" {{ ($settings['show_cert_banner']->value ?? '1') === '0' ? 'selected' : '' }}>Hide</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <h4 style="color: #fff; font-size: 15px; font-weight: 600; margin-bottom: 20px;">Footer & Sections</h4>
                        <div class="form-group">
                            <label class="form-label">Footer Style</label>
                            <select name="footer_style" class="form-control">
                                <option value="default" {{ ($settings['footer_style']->value ?? '') === 'default' ? 'selected' : '' }}>Default</option>
                                <option value="minimal" {{ ($settings['footer_style']->value ?? '') === 'minimal' ? 'selected' : '' }}>Minimal</option>
                                <option value="dark" {{ ($settings['footer_style']->value ?? '') === 'dark' ? 'selected' : '' }}>Dark</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Hero Section Height (px)</label>
                            <input type="number" name="hero_height" class="form-control" value="{{ $settings['hero_height']->value ?? '600' }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Default Section Spacing (px)</label>
                            <input type="number" name="section_spacing" class="form-control" value="{{ $settings['section_spacing']->value ?? '100' }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px;">
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Theme Settings</button>
    </div>
</form>
@endsection

@section('scripts')
<script>
function switchTab(tab, btn) {
    document.querySelectorAll('.tab-content').forEach(function(el) { el.classList.remove('active'); });
    document.querySelectorAll('.tab-btn').forEach(function(el) { el.classList.remove('active'); });
    document.getElementById('tab-' + tab).classList.add('active');
    btn.classList.add('active');
}

document.addEventListener('DOMContentLoaded', function() {
    // Live preview color changes
    document.querySelectorAll('.color-picker').forEach(function(picker) {
        picker.addEventListener('input', function() {
            var bar = this.closest('.color-item').querySelector('.preview-bar');
            if (bar) bar.style.background = this.value;
        });
    });
});
</script>
@endsection

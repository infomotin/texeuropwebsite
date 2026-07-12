@php
    $moduleMap = [
        'posts' => \App\Models\Post::class,
        'pages' => \App\Models\Page::class,
        'products' => \App\Models\Product::class,
        'product_categories' => \App\Models\ProductCategory::class,
        'job_circulars' => \App\Models\JobCircular::class,
        'notices' => \App\Models\Notice::class,
        'sliders' => \App\Models\Slider::class,
        'content_blocks' => \App\Models\ContentBlock::class,
        'content-blocks' => \App\Models\ContentBlock::class,
        'dpp' => \App\Models\DppPassport::class,
    ];

    $modelClass = $moduleMap[$module ?? ''] ?? null;
@endphp

@if($modelClass)
    @php
        $instance = $model ?? new $modelClass();
        $translatable = $instance->translatable ?? ['title', 'content'];
        $prefix = app(\App\Services\LanguageService::class)->getModelPrefix($modelClass);
        $locales = ['ru' => '🇷🇺 Russian', 'de' => '🇩🇪 German', 'fr' => '🇫🇷 French', 'it' => '🇮🇹 Italian'];
    @endphp

    <div class="card" style="margin-top: 30px; border: 1px solid rgba(255,255,255,0.08); background: #152036;">
        <div class="card-header" style="background: rgba(255,255,255,0.02); display: flex; align-items: center; justify-content: space-between; padding: 15px 20px;">
            <span class="card-title" style="font-size: 14px; font-weight: 600; color: #fff;"><i class="fa-solid fa-language" style="color: var(--primary); margin-right: 8px;"></i> Translate to Other Languages</span>
            <span style="font-size: 11px; color: var(--text-muted);">Leave empty to fallback to English</span>
        </div>
        <div class="card-body" style="padding: 20px;">
            <!-- Tabs for Locales -->
            <div style="display: flex; gap: 8px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 12px; margin-bottom: 20px; overflow-x: auto;">
                @foreach($locales as $code => $name)
                    <button type="button" class="btn btn-sm lang-tab-btn" data-lang="{{ $code }}" style="background: rgba(255,255,255,0.04); color: rgba(255,255,255,0.7); border: 1px solid rgba(255,255,255,0.08); font-size: 12px; padding: 6px 12px; border-radius: 4px; transition: all 0.2s;" onclick="switchLangTab(this, '{{ $code }}')">
                        {{ $name }}
                    </button>
                @endforeach
            </div>

            @foreach($locales as $code => $name)
                <div class="lang-tab-content lang-tab-{{ $code }}" style="display: none;">
                    @foreach($translatable as $field)
                        @php
                            $val = '';
                            if ($instance->id) {
                                $key = "{$prefix}.{$instance->id}.{$field}";
                                $val = app(\App\Services\LanguageService::class)->getKey($key, $code) ?? '';
                            }
                        @endphp
                        <div class="form-group" style="margin-bottom: 18px; text-align: left;">
                            <label class="form-label" style="font-size: 12px; text-transform: capitalize; color: #fff;">
                                {{ str_replace('_', ' ', $field) }} ({{ strtoupper($code) }})
                            </label>
                            @if($field === 'content' || $field === 'description' || $field === 'requirements')
                                <textarea name="translations[{{ $code }}][{{ $field }}]" class="form-control" rows="5" placeholder="Enter translated {{ $field }}...">{{ $val }}</textarea>
                            @else
                                <input type="text" name="translations[{{ $code }}][{{ $field }}]" class="form-control" value="{{ $val }}" placeholder="Enter translated {{ $field }}...">
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <script>
    function switchLangTab(btn, code) {
        // Deactivate all tabs
        document.querySelectorAll('.lang-tab-btn').forEach(b => {
            b.style.background = 'rgba(255,255,255,0.04)';
            b.style.color = 'rgba(255,255,255,0.7)';
            b.style.borderColor = 'rgba(255,255,255,0.08)';
        });
        document.querySelectorAll('.lang-tab-content').forEach(c => c.style.display = 'none');

        // Activate selected
        btn.style.background = 'var(--primary)';
        btn.style.color = '#fff';
        btn.style.borderColor = 'var(--primary)';
        
        const content = document.querySelector('.lang-tab-' + code);
        if (content) {
            content.style.display = 'block';
        }
    }

    // Initialize first tab
    document.addEventListener('DOMContentLoaded', function() {
        const firstBtn = document.querySelector('.lang-tab-btn');
        if (firstBtn) {
            firstBtn.click();
        }
    });
    </script>
@endif

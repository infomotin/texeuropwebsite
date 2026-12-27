@extends('layouts/admin')

@php
    $record = $record ?? null;
    $commitmentCards = $record ? $record->commitmentCards ?? collect() : collect();
    $whyCards = $record ? $record->whyCards ?? collect() : collect();
@endphp

@section('title', ($record ? 'Edit' : 'Create') . ' About Page')

@section('styles')
    <style>
        .ab-form-wrap {
            max-width: 960px;
            margin: 0 auto;
        }

        .ab-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .ab-card-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.02);
        }

        .ab-card-header i {
            color: var(--primary);
            font-size: 15px;
        }

        .ab-card-header h4 {
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }

        .ab-card-body {
            padding: 20px;
        }

        .ab-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .ab-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .ab-subcard {
            padding: 16px;
            background: rgba(0, 0, 0, 0.16);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            margin-bottom: 14px;
        }

        .ab-subcard:last-child {
            margin-bottom: 0;
        }

        .ab-subcard-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ab-help {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .ab-error {
            color: var(--danger);
            font-size: 11px;
            margin-top: 5px;
        }

        .ab-repeater-row {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 10px;
        }

        .ab-repeater-row:last-child {
            margin-bottom: 0;
        }

        .ab-repeater-row .form-control {
            flex: 1;
            margin: 0;
        }

        .ab-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            background: var(--bg-dark);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: all 0.2s;
        }

        .ab-icon-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .ab-icon-btn.ab-btn-add {
            background: rgba(36, 202, 161, 0.12);
            border-color: rgba(36, 202, 161, 0.3);
            color: var(--primary);
        }

        .ab-icon-btn.ab-btn-add:hover {
            background: var(--primary);
            color: #fff;
        }

        .ab-icon-btn.ab-btn-remove {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.25);
            color: #ef4444;
        }

        .ab-icon-btn.ab-btn-remove:hover {
            background: #ef4444;
            color: #fff;
        }

        @media (max-width: 768px) {

            .ab-grid-2,
            .ab-grid-4 {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div class="ab-form-wrap">
        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="font-weight: 600; color: #ffffff; margin: 0;">{{ $record ? 'Edit' : 'Create' }} About Page</h2>
                <p style="color: var(--text-muted); font-size: 13px; margin: 4px 0 0;">Manage all sections displayed on the
                    frontend About Us page.</p>
            </div>
            <a href="{{ route('site.about-us') }}" target="_blank" class="btn btn-secondary">
                <i class="fa-solid fa-eye"></i> Preview Page
            </a>
        </div>

        <form action="{{ $record ? route('admin.about.update', $record->id) : route('admin.about.store') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @if ($record)
                @method('PUT')
            @endif

            {{-- 1. WHO WE ARE (Company Overview) --}}
            <div class="ab-card">
                <div class="ab-card-header">
                    <i class="fa-solid fa-industry"></i>
                    <h4>1. Company Overview (Who We Are)</h4>
                </div>
                <div class="ab-card-body">
                    <div class="ab-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="section_heading">Eyebrow Label</label>
                            <input type="text" id="section_heading" name="section_heading" class="form-control"
                                value="{{ old('section_heading', $record->section_heading ?? '') }}"
                                placeholder="Who We Are">
                            @error('section_heading')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="who_heading">Main Heading</label>
                            <input type="text" id="who_heading" name="who_heading" class="form-control"
                                value="{{ old('who_heading', $record->who_heading ?? '') }}"
                                placeholder="Welcome to TexEurop">
                            @error('who_heading')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="who_text_1">Intro Paragraph</label>
                        <textarea id="who_text_1" name="who_text_1" class="form-control" rows="3"
                            placeholder="TexEurop specialises in manufacturing organic cotton and fast fashion knitwear...">{{ old('who_text_1', $record->who_text_1 ?? '') }}</textarea>
                        @error('who_text_1')
                            <div class="ab-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="ab-subcard" style="margin-top: 16px;">
                        <div class="ab-subcard-title" style="justify-content: space-between;">
                            <span><i class="fa-solid fa-circle-check"></i> Checklist Highlights</span>
                        </div>
                        @php
                            $highlights = old('highlights', $record->highlights ?? null);
                            if (is_string($highlights)) {
                                $highlights = json_decode($highlights, true);
                            }
                            if (empty($highlights) || !is_array($highlights)) {
                                $highlights = array_values(
                                    array_filter([
                                        $record->check_1 ?? '',
                                        $record->check_2 ?? '',
                                        $record->check_3 ?? '',
                                        $record->check_4 ?? '',
                                    ]),
                                );
                            }
                            if (empty($highlights)) {
                                $highlights = [''];
                            }
                        @endphp
                        <div id="highlights-repeater">
                            @foreach ($highlights as $idx => $item)
                                <div class="ab-repeater-row">
                                    <input type="text" name="highlights[]" class="form-control"
                                        value="{{ $item }}" placeholder="Enter highlight item...">
                                    <button type="button" class="ab-icon-btn ab-btn-add" onclick="addHighlightRow(this)"
                                        title="Add row">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                    <button type="button" class="ab-icon-btn ab-btn-remove"
                                        onclick="removeHighlightRow(this)" title="Remove row">
                                        <i class="fa-solid fa-minus"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        @error('highlights')
                            <div class="ab-error">{{ $message }}</div>
                        @enderror
                        <div class="ab-help">Use <strong>+</strong> to add more highlights or <strong>-</strong> to remove a
                            row.</div>
                    </div>

                    <div class="ab-subcard">
                        <div class="ab-subcard-title"><i class="fa-solid fa-images"></i> Right Side Images (Auto-Sliding)</div>
                        @php
                            $existingOverviewImages = $record->overview_images ?? null;
                            if (is_string($existingOverviewImages)) {
                                $existingOverviewImages = json_decode($existingOverviewImages, true);
                            }
                            if (empty($existingOverviewImages) && !empty($record->overview_image)) {
                                $existingOverviewImages = [$record->overview_image];
                            }
                            $existingOverviewImages = is_array($existingOverviewImages) ? array_values(array_filter($existingOverviewImages)) : [];
                        @endphp

                        @if(count($existingOverviewImages) > 0)
                            <div id="existing-overview-images" style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                                @foreach($existingOverviewImages as $imgPath)
                                    <div class="ab-img-thumb" style="position: relative; width: 110px; height: 80px; border-radius: 6px; overflow: hidden; border: 1px solid var(--border-color);">
                                        <img src="{{ asset('storage/' . $imgPath) }}" alt="Overview" style="width: 100%; height: 100%; object-fit: cover;">
                                        <input type="hidden" name="existing_overview_images[]" value="{{ $imgPath }}">
                                        <button type="button" onclick="this.parentElement.remove()" title="Remove image"
                                            style="position: absolute; top: 4px; right: 4px; width: 22px; height: 22px; border-radius: 50%; border: none; background: rgba(239,68,68,0.9); color: #fff; font-size: 11px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" for="overview_images">Upload Multiple Images</label>
                            <input type="file" id="overview_images" name="overview_images[]" class="form-control" accept="image/*" multiple onchange="previewOverviewImages(this)">
                            <div class="ab-help">You can select multiple images (Ctrl/Cmd + click). They will auto-change one by one on the About page. Recommended: 800×600px.</div>
                            <div id="overview-images-preview" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;"></div>
                            @error('overview_images')<div class="ab-error">{{ $message }}</div>@enderror
                            @error('overview_images.*')<div class="ab-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. KEY FACTS / STATS STRIP --}}
            <div class="ab-card">
                <div class="ab-card-header">
                    <i class="fa-solid fa-chart-simple"></i>
                    <h4>2. Factory Key Facts / Stats Strip (4 Metrics)</h4>
                </div>
                <div class="ab-card-body">
                    @php
                        $defaultStats = [
                            1 => ['value' => '30+', 'label' => 'Years of Experience'],
                            2 => ['value' => '2,500+', 'label' => 'Skilled Workforce'],
                            3 => ['value' => '1M+', 'label' => 'Monthly Capacity (Pcs)'],
                            4 => ['value' => '20+', 'label' => 'Export Countries'],
                        ];
                    @endphp
                    <div class="ab-grid-2">
                        @foreach ($defaultStats as $n => $ds)
                            <div class="ab-subcard" style="margin-bottom: 0;">
                                <div class="ab-subcard-title">Stat {{ $n }}</div>
                                <div class="form-group">
                                    <label class="form-label" for="stat_{{ $n }}_value">Value</label>
                                    <input type="text" id="stat_{{ $n }}_value"
                                        name="stat_{{ $n }}_value" class="form-control"
                                        value="{{ old("stat_{$n}_value", $record->{"stat_{$n}_value"} ?? '') }}"
                                        placeholder="{{ $ds['value'] }}">
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="form-label" for="stat_{{ $n }}_label">Label</label>
                                    <input type="text" id="stat_{{ $n }}_label"
                                        name="stat_{{ $n }}_label" class="form-control"
                                        value="{{ old("stat_{$n}_label", $record->{"stat_{$n}_label"} ?? '') }}"
                                        placeholder="{{ $ds['label'] }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 3. CORE COMMITMENTS --}}
            <div class="ab-card">
                <div class="ab-card-header">
                    <i class="fa-solid fa-shield-halved"></i>
                    <h4>3. Our Core Commitments (3 Cards)</h4>
                </div>
                <div class="ab-card-body">
                    <div class="ab-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="commitment_label">Section Label</label>
                            <input type="text" id="commitment_label" name="commitment_label" class="form-control"
                                value="{{ old('commitment_label', $record->commitment_label ?? '') }}"
                                placeholder="Our Standards">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="commitment_heading">Section Heading</label>
                            <input type="text" id="commitment_heading" name="commitment_heading" class="form-control"
                                value="{{ old('commitment_heading', $record->commitment_heading ?? '') }}"
                                placeholder="Our Core Commitments">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="commitment_subtitle">Section Subtitle</label>
                        <textarea id="commitment_subtitle" name="commitment_subtitle" class="form-control" rows="2"
                            placeholder="The company has specialised in manufacturing organic cotton...">{{ old('commitment_subtitle', $record->commitment_subtitle ?? '') }}</textarea>
                    </div>

                    @php
                        $cCards = old('cards.commitment', $commitmentCards->toArray());
                        $cDefaults = [
                            ['title' => 'Compliance', 'icon' => 'fa-shield-halved', 'text' => '', 'image' => ''],
                            [
                                'title' => 'Employee & Social Commitment',
                                'icon' => 'fa-people-group',
                                'text' => '',
                                'image' => '',
                            ],
                            ['title' => 'Sustainable Development', 'icon' => 'fa-leaf', 'text' => '', 'image' => ''],
                        ];
                        if (empty($cCards)) {
                            $cCards = $cDefaults;
                        }
                    @endphp

                    @foreach ($cCards as $i => $c)
                        <div class="ab-subcard">
                            <div class="ab-subcard-title"><i
                                    class="fa-solid {{ $c['icon'] ?? ($cDefaults[$i]['icon'] ?? 'fa-star') }}"></i>
                                Commitment Card {{ $i + 1 }}</div>
                            <div class="ab-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Card Title</label>
                                    <input type="text" name="cards[commitment][{{ $i }}][title]"
                                        class="form-control" value="{{ $c['title'] ?? '' }}"
                                        placeholder="{{ $cDefaults[$i]['title'] ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Icon (FontAwesome class)</label>
                                    <input type="text" name="cards[commitment][{{ $i }}][icon]"
                                        class="form-control" value="{{ $c['icon'] ?? ($cDefaults[$i]['icon'] ?? '') }}"
                                        placeholder="fa-shield-halved">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Description</label>
                                <textarea name="cards[commitment][{{ $i }}][text]" class="form-control" rows="3">{{ $c['text'] ?? '' }}</textarea>
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Card Image</label>
                                @if (!empty($c['image']))
                                    <div style="margin-bottom: 8px;">
                                        <img src="{{ asset('storage/' . $c['image']) }}" alt="Preview"
                                            style="max-height: 70px; border-radius: 6px;">
                                    </div>
                                @endif
                                <input type="file" name="cards[commitment][{{ $i }}][image]"
                                    class="form-control" accept="image/*">
                                <input type="hidden" name="cards[commitment][{{ $i }}][existing_image]"
                                    value="{{ $c['image'] ?? '' }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 4. MISSION & VISION --}}
            <div class="ab-card">
                <div class="ab-card-header">
                    <i class="fa-solid fa-bullseye"></i>
                    <h4>4. Mission & Vision</h4>
                </div>
                <div class="ab-card-body">
                    <div class="ab-grid-2">
                        <div class="ab-subcard" style="margin-bottom: 0;">
                            <div class="ab-subcard-title"><i class="fa-solid fa-bullseye"></i> Mission</div>
                            <div class="form-group">
                                <label class="form-label" for="mission_heading">Heading</label>
                                <input type="text" id="mission_heading" name="mission_heading" class="form-control"
                                    value="{{ old('mission_heading', $record->mission_heading ?? '') }}"
                                    placeholder="Our Mission">
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" for="mission_text">Description</label>
                                <textarea id="mission_text" name="mission_text" class="form-control" rows="4">{{ old('mission_text', $record->mission_text ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="ab-subcard" style="margin-bottom: 0;">
                            <div class="ab-subcard-title"><i class="fa-solid fa-eye"></i> Vision</div>
                            <div class="form-group">
                                <label class="form-label" for="vision_heading">Heading</label>
                                <input type="text" id="vision_heading" name="vision_heading" class="form-control"
                                    value="{{ old('vision_heading', $record->vision_heading ?? '') }}"
                                    placeholder="Our Vision">
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" for="vision_text">Description</label>
                                <textarea id="vision_text" name="vision_text" class="form-control" rows="4">{{ old('vision_text', $record->vision_text ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. WHY CHOOSE US --}}
            <div class="ab-card">
                <div class="ab-card-header">
                    <i class="fa-solid fa-star"></i>
                    <h4>5. Why Choose TexEurop (4 Cards)</h4>
                </div>
                <div class="ab-card-body">
                    <div class="ab-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="why_label">Section Label</label>
                            <input type="text" id="why_label" name="why_label" class="form-control"
                                value="{{ old('why_label', $record->why_label ?? '') }}" placeholder="Our Strengths">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="why_heading">Section Heading</label>
                            <input type="text" id="why_heading" name="why_heading" class="form-control"
                                value="{{ old('why_heading', $record->why_heading ?? '') }}"
                                placeholder="Why Choose TexEurop">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="why_subtitle">Section Subtitle</label>
                        <textarea id="why_subtitle" name="why_subtitle" class="form-control" rows="2"
                            placeholder="We are dedicated to delivering value through quality, commitment, and continuous improvement.">{{ old('why_subtitle', $record->why_subtitle ?? '') }}</textarea>
                    </div>

                    @php
                        $wCards = old('cards.why', $whyCards->toArray());
                        $wDefaults = [
                            ['icon' => 'fa-medal', 'title' => 'Quality Commitment', 'text' => ''],
                            ['icon' => 'fa-lightbulb', 'title' => 'Innovation', 'text' => ''],
                            ['icon' => 'fa-users', 'title' => 'Skilled Team', 'text' => ''],
                            ['icon' => 'fa-handshake', 'title' => 'Customer Trust', 'text' => ''],
                        ];
                        if (empty($wCards)) {
                            $wCards = $wDefaults;
                        }
                    @endphp

                    <div class="ab-grid-2">
                        @foreach ($wCards as $i => $c)
                            <div class="ab-subcard" style="margin-bottom: 0;">
                                <div class="ab-subcard-title"><i
                                        class="fa-solid {{ $c['icon'] ?? ($wDefaults[$i]['icon'] ?? 'fa-star') }}"></i>
                                    Card {{ $i + 1 }}</div>
                                <div class="form-group">
                                    <label class="form-label">Icon (FontAwesome class)</label>
                                    <input type="text" name="cards[why][{{ $i }}][icon]"
                                        class="form-control" value="{{ $c['icon'] ?? ($wDefaults[$i]['icon'] ?? '') }}"
                                        placeholder="fa-medal">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="cards[why][{{ $i }}][title]"
                                        class="form-control" value="{{ $c['title'] ?? '' }}"
                                        placeholder="{{ $wDefaults[$i]['title'] ?? '' }}">
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="form-label">Description</label>
                                    <textarea name="cards[why][{{ $i }}][text]" class="form-control" rows="2">{{ $c['text'] ?? '' }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 6. CLOSING CTA BANNER --}}
            <div class="ab-card">
                <div class="ab-card-header">
                    <i class="fa-solid fa-bullhorn"></i>
                    <h4>6. Closing CTA Banner</h4>
                </div>
                <div class="ab-card-body">
                    <div class="form-group">
                        <label class="form-label" for="closing_heading">Heading</label>
                        <input type="text" id="closing_heading" name="closing_heading" class="form-control"
                            value="{{ old('closing_heading', $record->closing_heading ?? '') }}"
                            placeholder="Growing Together with Excellence">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="closing_text">Description</label>
                        <textarea id="closing_text" name="closing_text" class="form-control" rows="2"
                            placeholder="At TexEurop, we look forward to building meaningful partnerships...">{{ old('closing_text', $record->closing_text ?? '') }}</textarea>
                    </div>
                    <div class="ab-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="cta_button_text">Primary Button Text</label>
                            <input type="text" id="cta_button_text" name="cta_button_text" class="form-control"
                                value="{{ old('cta_button_text', $record->cta_button_text ?? '') }}"
                                placeholder="Get a Quote">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="cta_button_link">Primary Button Link</label>
                            <input type="text" id="cta_button_link" name="cta_button_link" class="form-control"
                                value="{{ old('cta_button_link', $record->cta_button_link ?? '') }}"
                                placeholder="/contact">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" for="view_catalog_text">Secondary Button Text</label>
                            <input type="text" id="view_catalog_text" name="view_catalog_text" class="form-control"
                                value="{{ old('view_catalog_text', $record->view_catalog_text ?? '') }}"
                                placeholder="View Product Catalog">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" for="view_catalog_link">Secondary Button Link</label>
                            <input type="text" id="view_catalog_link" name="view_catalog_link" class="form-control"
                                value="{{ old('view_catalog_link', $record->view_catalog_link ?? '') }}"
                                placeholder="/catalog">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin: 24px 0 40px;">
                <a href="{{ route('admin.about.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> {{ $record ? 'Save Changes' : 'Publish Content' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        function createHighlightRow() {
            var row = document.createElement('div');
            row.className = 'ab-repeater-row';
            row.innerHTML =
                '<input type="text" name="highlights[]" class="form-control" placeholder="Enter highlight item...">' +
                '<button type="button" class="ab-icon-btn ab-btn-add" onclick="addHighlightRow(this)" title="Add row">' +
                '<i class="fa-solid fa-plus"></i>' +
                '</button>' +
                '<button type="button" class="ab-icon-btn ab-btn-remove" onclick="removeHighlightRow(this)" title="Remove row">' +
                '<i class="fa-solid fa-minus"></i>' +
                '</button>';
            return row;
        }

        function addHighlightRow(btn) {
            var container = document.getElementById('highlights-repeater');
            var newRow = createHighlightRow();
            if (btn) {
                var currentRow = btn.closest('.ab-repeater-row');
                currentRow.insertAdjacentElement('afterend', newRow);
            } else {
                container.appendChild(newRow);
            }
            var input = newRow.querySelector('input');
            if (input) input.focus();
        }

        function removeHighlightRow(btn) {
            var container = document.getElementById('highlights-repeater');
            var rows = container.querySelectorAll('.ab-repeater-row');
            if (rows.length <= 1) {
                rows[0].querySelector('input').value = '';
                rows[0].querySelector('input').focus();
                return;
            }
            btn.closest('.ab-repeater-row').remove();
        }

        function previewOverviewImages(input) {
            var preview = document.getElementById('overview-images-preview');
            preview.innerHTML = '';
            if (!input.files) return;
            Array.from(input.files).forEach(function(file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var wrap = document.createElement('div');
                    wrap.style.cssText = 'width: 110px; height: 80px; border-radius: 6px; overflow: hidden; border: 1px solid var(--border-color);';
                    wrap.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;">';
                    preview.appendChild(wrap);
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
@endsection

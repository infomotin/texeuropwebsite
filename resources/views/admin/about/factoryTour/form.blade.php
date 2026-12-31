@extends('layouts/admin')

@php
    $record = $record ?? null;
    $overview = $record->overview ?? [];
    $stats = $record->stats ?? [];
    $journey = $record->journey ?? [];
    $gallery = $record->gallery ?? [];
    $equipment = $record->equipment ?? [];
    $safety = $record->safety ?? [];
    $closingCta = $record->closing_cta ?? [];
@endphp

@section('title', ($record ? 'Edit' : 'Create') . ' Factory Tour Page')

@section('styles')
    <style>
        .ftf-wrap {
            max-width: 980px;
            margin: 0 auto;
        }
        .ftf-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .ftf-card-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            background: rgba(255, 255, 255, 0.02);
        }
        .ftf-card-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ftf-card-header i {
            color: var(--primary);
            font-size: 15px;
        }
        .ftf-card-header h4 {
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            margin: 0;
        }
        .ftf-card-body {
            padding: 20px;
        }
        .ftf-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .ftf-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }
        .ftf-subcard {
            padding: 16px;
            background: rgba(0, 0, 0, 0.16);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            margin-bottom: 14px;
        }
        .ftf-subcard:last-child {
            margin-bottom: 0;
        }
        .ftf-subcard-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }
        .ftf-help {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
        }
        .ftf-error {
            color: var(--danger);
            font-size: 11px;
            margin-top: 5px;
        }
        .ftf-repeater-row {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 10px;
        }
        .ftf-repeater-row:last-child {
            margin-bottom: 0;
        }
        .ftf-repeater-row .form-control {
            flex: 1;
            margin: 0;
        }
        .ftf-icon-btn {
            width: 34px;
            height: 34px;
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
        .ftf-icon-btn.sm {
            width: 26px;
            height: 26px;
            font-size: 11px;
        }
        .ftf-icon-btn.add {
            background: rgba(36, 202, 161, 0.12);
            border-color: rgba(36, 202, 161, 0.3);
            color: var(--primary);
        }
        .ftf-icon-btn.add:hover {
            background: var(--primary);
            color: #fff;
        }
        .ftf-icon-btn.remove {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.25);
            color: #ef4444;
        }
        .ftf-icon-btn.remove:hover {
            background: #ef4444;
            color: #fff;
        }
        @media (max-width: 768px) {
            .ftf-grid-2,
            .ftf-grid-3 {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div class="ftf-wrap">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h2 style="font-weight: 600; color: #ffffff; margin: 0;">{{ $record ? 'Edit' : 'Create' }} Factory Tour Page</h2>
                <p style="color: var(--text-muted); font-size: 13px; margin: 4px 0 0;">Manage all sections displayed on the frontend Factory Tour page.</p>
            </div>
            <a href="{{ route('site.factory-tour') }}" target="_blank" class="btn btn-secondary">
                <i class="fa-solid fa-eye"></i> Preview Page
            </a>
        </div>

        <form action="{{ $record ? route('admin.factory-tour.update', $record->id) : route('admin.factory-tour.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if ($record)
                @method('PUT')
            @endif

            {{-- 1. OVERVIEW & VIRTUAL TOUR VIDEO --}}
            <div class="ftf-card">
                <div class="ftf-card-header">
                    <div class="ftf-card-header-left">
                        <i class="fa-solid fa-industry"></i>
                        <h4>1. Factory Overview & Virtual Tour Video</h4>
                    </div>
                </div>
                <div class="ftf-card-body">
                    <div class="ftf-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="intro_label">Eyebrow Label <span style="color: var(--danger);">*</span></label>
                            <input type="text" id="intro_label" name="intro_label" class="form-control"
                                value="{{ old('intro_label', $overview['intro_label'] ?? '') }}"
                                placeholder="Inside TexEurop" required>
                            @error('intro_label')<div class="ftf-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="intro_heading">Main Heading <span style="color: var(--danger);">*</span></label>
                            <input type="text" id="intro_heading" name="intro_heading" class="form-control"
                                value="{{ old('intro_heading', $overview['intro_heading'] ?? '') }}"
                                placeholder="Modern Knitwear Production Built for Global Standards" required>
                            @error('intro_heading')<div class="ftf-error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="intro_text_1">Intro Paragraph 1</label>
                        <textarea id="intro_text_1" name="intro_text_1" class="form-control" rows="3"
                            placeholder="Designed for efficiency, precision, and worker well-being...">{{ old('intro_text_1', $overview['intro_text_1'] ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="intro_text_2">Intro Paragraph 2</label>
                        <textarea id="intro_text_2" name="intro_text_2" class="form-control" rows="2"
                            placeholder="Take a guided visual walk through our production floors...">{{ old('intro_text_2', $overview['intro_text_2'] ?? '') }}</textarea>
                    </div>

                    <div class="ftf-subcard">
                        <div class="ftf-subcard-title">
                            <span><i class="fa-solid fa-circle-check"></i> Highlights</span>
                        </div>
                        @php
                            $highlights = old('highlights', $overview['highlights'] ?? ['']);
                            if (empty($highlights) || !is_array($highlights)) $highlights = [''];
                        @endphp
                        <div id="highlights-repeater">
                            @foreach ($highlights as $item)
                                <div class="ftf-repeater-row">
                                    <input type="text" name="highlights[]" class="form-control"
                                        value="{{ $item }}" placeholder="e.g. Vertically Integrated Setup">
                                    <button type="button" class="ftf-icon-btn add" onclick="addHighlightRow(this)"><i class="fa-solid fa-plus"></i></button>
                                    <button type="button" class="ftf-icon-btn remove" onclick="removeHighlightRow(this)"><i class="fa-solid fa-minus"></i></button>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="ftf-subcard">
                        <div class="ftf-subcard-title">
                            <span><i class="fa-solid fa-video"></i> Virtual Tour Video Card</span>
                        </div>
                        <div class="ftf-grid-2">
                            <div class="form-group">
                                <label class="form-label" for="video_title">Video Title</label>
                                <input type="text" id="video_title" name="video_title" class="form-control"
                                    value="{{ old('video_title', $overview['video_title'] ?? '') }}"
                                    placeholder="Virtual Campus Walkthrough">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="video_duration">Duration</label>
                                <input type="text" id="video_duration" name="video_duration" class="form-control"
                                    value="{{ old('video_duration', $overview['video_duration'] ?? '') }}"
                                    placeholder="03:45">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="video_sub">Video Subtitle</label>
                            <input type="text" id="video_sub" name="video_sub" class="form-control"
                                value="{{ old('video_sub', $overview['video_sub'] ?? '') }}"
                                placeholder="From yarn cone to export-ready shipment">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="video_url">Video Embed URL (Optional)</label>
                            <input type="text" id="video_url" name="video_url" class="form-control"
                                value="{{ old('video_url', $overview['video_url'] ?? '') }}"
                                placeholder="https://www.youtube.com/embed/...">
                            <div class="ftf-help">Paste a YouTube embed URL or direct MP4 URL.</div>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Video Thumbnail Image</label>
                            @if (!empty($overview['video_thumbnail']))
                                <div style="margin-bottom: 8px;">
                                    <img src="{{ asset('storage/' . $overview['video_thumbnail']) }}" alt="Thumbnail"
                                        style="max-height: 90px; border-radius: 6px; border: 1px solid var(--border-color);">
                                </div>
                            @endif
                            <input type="file" name="video_thumbnail" class="form-control" accept="image/*">
                            <input type="hidden" name="existing_video_thumbnail" value="{{ $overview['video_thumbnail'] ?? '' }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. FACILITY SNAPSHOT METRICS --}}
            <div class="ftf-card">
                <div class="ftf-card-header">
                    <div class="ftf-card-header-left">
                        <i class="fa-solid fa-chart-simple"></i>
                        <h4>2. Facility Snapshot Metrics</h4>
                    </div>
                    <button type="button" class="ftf-icon-btn add" onclick="addStatRow()" style="width: auto; height: 28px; padding: 0 10px; font-size: 11px; gap: 5px;">
                        <i class="fa-solid fa-plus"></i> Add Stat
                    </button>
                </div>
                <div class="ftf-card-body">
                    <div class="ftf-grid-2">
                        <div class="form-group">
                            <label class="form-label">Section Label</label>
                            <input type="text" name="stats_label" class="form-control"
                                value="{{ old('stats_label', $stats['label'] ?? '') }}" placeholder="Facility Snapshot">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Section Heading</label>
                            <input type="text" name="stats_heading" class="form-control"
                                value="{{ old('stats_heading', $stats['heading'] ?? '') }}" placeholder="Capacity & Infrastructure at a Glance">
                        </div>
                    </div>
                    @php
                        $statsList = old('stats', $stats['items'] ?? [['icon' => '', 'value' => '', 'label' => '']]);
                        if (empty($statsList) || !is_array($statsList)) $statsList = [['icon' => '', 'value' => '', 'label' => '']];
                    @endphp
                    <div class="ftf-grid-2" id="stats-repeater">
                        @foreach ($statsList as $i => $st)
                            <div class="ftf-subcard ftf-stat-row" style="margin-bottom: 0;">
                                <div class="ftf-subcard-title">
                                    <span class="ftf-stat-title">Stat {{ $i + 1 }}</span>
                                    <div style="display: flex; gap: 6px;">
                                        <button type="button" class="ftf-icon-btn sm add" onclick="addStatRow(this)"><i class="fa-solid fa-plus"></i></button>
                                        <button type="button" class="ftf-icon-btn sm remove" onclick="removeStatRow(this)"><i class="fa-solid fa-minus"></i></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Icon Class (FontAwesome)</label>
                                    <input type="text" name="stats[{{ $i }}][icon]" class="form-control"
                                        value="{{ $st['icon'] ?? '' }}" placeholder="fa-solid fa-vector-square">
                                </div>
                                <div class="ftf-grid-2">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label class="form-label">Value</label>
                                        <input type="text" name="stats[{{ $i }}][value]" class="form-control"
                                            value="{{ $st['value'] ?? '' }}" placeholder="150K+">
                                    </div>
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label class="form-label">Label</label>
                                        <input type="text" name="stats[{{ $i }}][label]" class="form-control"
                                            value="{{ $st['label'] ?? '' }}" placeholder="Sq. Ft. Floor Area">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 3. INTERACTIVE PRODUCTION FLOW --}}
            <div class="ftf-card">
                <div class="ftf-card-header">
                    <div class="ftf-card-header-left">
                        <i class="fa-solid fa-diagram-project"></i>
                        <h4>3. Production Flow / Departments</h4>
                    </div>
                    <button type="button" class="ftf-icon-btn add" onclick="addStageRow()" style="width: auto; height: 28px; padding: 0 10px; font-size: 11px; gap: 5px;">
                        <i class="fa-solid fa-plus"></i> Add Stage
                    </button>
                </div>
                <div class="ftf-card-body">
                    <div class="ftf-grid-2">
                        <div class="form-group">
                            <label class="form-label">Section Label</label>
                            <input type="text" name="journey_label" class="form-control"
                                value="{{ old('journey_label', $journey['label'] ?? '') }}" placeholder="Production Flow">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Section Heading</label>
                            <input type="text" name="journey_heading" class="form-control"
                                value="{{ old('journey_heading', $journey['heading'] ?? '') }}" placeholder="Explore Our Manufacturing Departments">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Section Subtitle</label>
                        <textarea name="journey_subtitle" class="form-control" rows="2"
                            placeholder="Click any stage below to inspect the equipment, workflow...">{{ old('journey_subtitle', $journey['subtitle'] ?? '') }}</textarea>
                    </div>
                    @php
                        $stageList = old('stages', $journey['stages'] ?? [['tag' => '', 'title' => '', 'subtitle' => '', 'desc' => '', 'specs' => [], 'image' => '']]);
                        if (empty($stageList) || !is_array($stageList)) $stageList = [['tag' => '', 'title' => '', 'subtitle' => '', 'desc' => '', 'specs' => [], 'image' => '']];
                    @endphp
                    <div id="stages-repeater">
                        @foreach ($stageList as $i => $stg)
                            @php
                                $specsText = $stg['specs_text'] ?? (is_array($stg['specs'] ?? null) ? implode("\n", $stg['specs']) : '');
                            @endphp
                            <div class="ftf-subcard ftf-stage-row">
                                <div class="ftf-subcard-title">
                                    <span class="ftf-stage-title">Stage {{ $i + 1 }}</span>
                                    <div style="display: flex; gap: 6px;">
                                        <button type="button" class="ftf-icon-btn sm add" onclick="addStageRow(this)"><i class="fa-solid fa-plus"></i></button>
                                        <button type="button" class="ftf-icon-btn sm remove" onclick="removeStageRow(this)"><i class="fa-solid fa-minus"></i></button>
                                    </div>
                                </div>
                                <div class="ftf-grid-3">
                                    <div class="form-group">
                                        <label class="form-label">Badge Tag</label>
                                        <input type="text" name="stages[{{ $i }}][tag]" class="form-control"
                                            value="{{ $stg['tag'] ?? '' }}" placeholder="Stage 01 • Knitting">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="stages[{{ $i }}][title]" class="form-control"
                                            value="{{ $stg['title'] ?? '' }}" placeholder="Knitting & Yarn Store">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Short Subtitle</label>
                                        <input type="text" name="stages[{{ $i }}][subtitle]" class="form-control"
                                            value="{{ $stg['subtitle'] ?? '' }}" placeholder="Circular & flat-knit precision">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <textarea name="stages[{{ $i }}][desc]" class="form-control" rows="2"
                                        placeholder="Describe this production stage...">{{ $stg['desc'] ?? '' }}</textarea>
                                </div>
                                <div class="ftf-grid-2">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label class="form-label">Specs / Bullet Points (1 per line)</label>
                                        <textarea name="stages[{{ $i }}][specs_text]" class="form-control" rows="3"
                                            placeholder="Single Jersey, Fleece, Rib & Pique&#10;Automated tension monitoring">{{ $specsText }}</textarea>
                                    </div>
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label class="form-label">Stage Image</label>
                                        @if (!empty($stg['image']))
                                            <div style="margin-bottom: 6px;">
                                                <img src="{{ asset('storage/' . $stg['image']) }}" alt="Stage"
                                                    style="max-height: 60px; border-radius: 6px;">
                                            </div>
                                        @endif
                                        <input type="file" name="stages[{{ $i }}][image]" class="form-control" accept="image/*">
                                        <input type="hidden" name="stages[{{ $i }}][existing_image]" value="{{ $stg['image'] ?? '' }}">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 4. PHOTO GALLERY --}}
            <div class="ftf-card">
                <div class="ftf-card-header">
                    <div class="ftf-card-header-left">
                        <i class="fa-solid fa-images"></i>
                        <h4>4. Photo Gallery</h4>
                    </div>
                    <button type="button" class="ftf-icon-btn add" onclick="addGalleryRow()" style="width: auto; height: 28px; padding: 0 10px; font-size: 11px; gap: 5px;">
                        <i class="fa-solid fa-plus"></i> Add Photo
                    </button>
                </div>
                <div class="ftf-card-body">
                    <div class="ftf-grid-2">
                        <div class="form-group">
                            <label class="form-label">Section Label</label>
                            <input type="text" name="gallery_label" class="form-control"
                                value="{{ old('gallery_label', $gallery['label'] ?? '') }}" placeholder="Photo Gallery">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Section Heading</label>
                            <input type="text" name="gallery_heading" class="form-control"
                                value="{{ old('gallery_heading', $gallery['heading'] ?? '') }}" placeholder="Snapshots from the Floor">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Section Subtitle</label>
                        <textarea name="gallery_subtitle" class="form-control" rows="2"
                            placeholder="Browse real moments across our production departments...">{{ old('gallery_subtitle', $gallery['subtitle'] ?? '') }}</textarea>
                    </div>
                    @php
                        $galleryList = old('gallery', $gallery['items'] ?? [['category' => '', 'title' => '', 'image' => '']]);
                        if (empty($galleryList) || !is_array($galleryList)) $galleryList = [['category' => '', 'title' => '', 'image' => '']];
                    @endphp
                    <div class="ftf-grid-2" id="gallery-repeater">
                        @foreach ($galleryList as $i => $g)
                            <div class="ftf-subcard ftf-gallery-row" style="margin-bottom: 0;">
                                <div class="ftf-subcard-title">
                                    <span class="ftf-gallery-title">Photo {{ $i + 1 }}</span>
                                    <div style="display: flex; gap: 6px;">
                                        <button type="button" class="ftf-icon-btn sm add" onclick="addGalleryRow(this)"><i class="fa-solid fa-plus"></i></button>
                                        <button type="button" class="ftf-icon-btn sm remove" onclick="removeGalleryRow(this)"><i class="fa-solid fa-minus"></i></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Category</label>
                                    <input type="text" name="gallery[{{ $i }}][category]" class="form-control"
                                        value="{{ $g['category'] ?? '' }}" placeholder="Production / Machinery / Quality Lab / Safety & Welfare">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="gallery[{{ $i }}][title]" class="form-control"
                                        value="{{ $g['title'] ?? '' }}" placeholder="Precision Sewing Floor">
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="form-label">Image</label>
                                    @if (!empty($g['image']))
                                        <div style="margin-bottom: 6px;">
                                            <img src="{{ asset('storage/' . $g['image']) }}" alt="Gallery"
                                                style="max-height: 60px; border-radius: 6px;">
                                        </div>
                                    @endif
                                    <input type="file" name="gallery[{{ $i }}][image]" class="form-control" accept="image/*">
                                    <input type="hidden" name="gallery[{{ $i }}][existing_image]" value="{{ $g['image'] ?? '' }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 5. EQUIPMENT / MACHINERY & PRODUCTION CAPACITY --}}
            <div class="ftf-card">
                <div class="ftf-card-header">
                    <div class="ftf-card-header-left">
                        <i class="fa-solid fa-gears"></i>
                        <h4>5. Machinery & Production Capacity (Equipment)</h4>
                    </div>
                    <button type="button" class="ftf-icon-btn add" onclick="addEquipRow()" style="width: auto; height: 28px; padding: 0 10px; font-size: 11px; gap: 5px;">
                        <i class="fa-solid fa-plus"></i> Add Card
                    </button>
                </div>
                <div class="ftf-card-body">
                    <div class="ftf-grid-2">
                        <div class="form-group">
                            <label class="form-label">Section Label</label>
                            <input type="text" name="equipment_label" class="form-control"
                                value="{{ old('equipment_label', $equipment['label'] ?? '') }}" placeholder="Equipment">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Section Heading</label>
                            <input type="text" name="equipment_heading" class="form-control"
                                value="{{ old('equipment_heading', $equipment['heading'] ?? '') }}" placeholder="Machinery & Production Capacity">
                        </div>
                    </div>
                    @php
                        $equipList = old('equipment', $equipment['cards'] ?? [['icon' => '', 'title' => '', 'subtitle' => '', 'desc' => '', 'badges' => []]]);
                        if (empty($equipList) || !is_array($equipList)) $equipList = [['icon' => '', 'title' => '', 'subtitle' => '', 'desc' => '', 'badges' => []]];
                    @endphp
                    <div class="ftf-grid-2" id="equip-repeater">
                        @foreach ($equipList as $i => $eq)
                            @php
                                $badgesText = $eq['badges_text'] ?? (is_array($eq['badges'] ?? null) ? implode(', ', $eq['badges']) : '');
                            @endphp
                            <div class="ftf-subcard ftf-equip-row" style="margin-bottom: 0;">
                                <div class="ftf-subcard-title">
                                    <span class="ftf-equip-title">Equipment {{ $i + 1 }}</span>
                                    <div style="display: flex; gap: 6px;">
                                        <button type="button" class="ftf-icon-btn sm add" onclick="addEquipRow(this)"><i class="fa-solid fa-plus"></i></button>
                                        <button type="button" class="ftf-icon-btn sm remove" onclick="removeEquipRow(this)"><i class="fa-solid fa-minus"></i></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Icon Class (FontAwesome)</label>
                                    <input type="text" name="equipment[{{ $i }}][icon]" class="form-control"
                                        value="{{ $eq['icon'] ?? '' }}" placeholder="fa-solid fa-layer-group">
                                </div>
                                <div class="ftf-grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="equipment[{{ $i }}][title]" class="form-control"
                                            value="{{ $eq['title'] ?? '' }}" placeholder="Knitting Machines">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Subtitle</label>
                                        <input type="text" name="equipment[{{ $i }}][subtitle]" class="form-control"
                                            value="{{ $eq['subtitle'] ?? '' }}" placeholder="Circular & Flat Knit">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <textarea name="equipment[{{ $i }}][desc]" class="form-control" rows="2"
                                        placeholder="Describe machine capabilities...">{{ $eq['desc'] ?? '' }}</textarea>
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="form-label">Badges (comma separated)</label>
                                    <input type="text" name="equipment[{{ $i }}][badges_text]" class="form-control"
                                        value="{{ $badgesText }}" placeholder="16 Ton/Day, Circular & Flat">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 6. SAFETY, WELFARE & ENVIRONMENTAL CARE --}}
            <div class="ftf-card">
                <div class="ftf-card-header">
                    <div class="ftf-card-header-left">
                        <i class="fa-solid fa-shield-halved"></i>
                        <h4>6. Safety, Welfare & Environmental Care</h4>
                    </div>
                    <button type="button" class="ftf-icon-btn add" onclick="addSafetyRow()" style="width: auto; height: 28px; padding: 0 10px; font-size: 11px; gap: 5px;">
                        <i class="fa-solid fa-plus"></i> Add Card
                    </button>
                </div>
                <div class="ftf-card-body">
                    <div class="ftf-grid-2">
                        <div class="form-group">
                            <label class="form-label">Section Label</label>
                            <input type="text" name="safety_label" class="form-control"
                                value="{{ old('safety_label', $safety['label'] ?? '') }}" placeholder="Responsible Manufacturing">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Section Heading</label>
                            <input type="text" name="safety_heading" class="form-control"
                                value="{{ old('safety_heading', $safety['heading'] ?? '') }}" placeholder="Safety, Welfare & Environmental Care">
                        </div>
                    </div>
                    @php
                        $safetyList = old('safety', $safety['cards'] ?? [['icon' => '', 'title' => '', 'text' => '']]);
                        if (empty($safetyList) || !is_array($safetyList)) $safetyList = [['icon' => '', 'title' => '', 'text' => '']];
                    @endphp
                    <div class="ftf-grid-2" id="safety-repeater">
                        @foreach ($safetyList as $i => $sf)
                            <div class="ftf-subcard ftf-safety-row" style="margin-bottom: 0;">
                                <div class="ftf-subcard-title">
                                    <span class="ftf-safety-title">Card {{ $i + 1 }}</span>
                                    <div style="display: flex; gap: 6px;">
                                        <button type="button" class="ftf-icon-btn sm add" onclick="addSafetyRow(this)"><i class="fa-solid fa-plus"></i></button>
                                        <button type="button" class="ftf-icon-btn sm remove" onclick="removeSafetyRow(this)"><i class="fa-solid fa-minus"></i></button>
                                    </div>
                                </div>
                                <div class="ftf-grid-2">
                                    <div class="form-group">
                                        <label class="form-label">Icon Class</label>
                                        <input type="text" name="safety[{{ $i }}][icon]" class="form-control"
                                            value="{{ $sf['icon'] ?? '' }}" placeholder="fa-solid fa-fire-extinguisher">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Title</label>
                                        <input type="text" name="safety[{{ $i }}][title]" class="form-control"
                                            value="{{ $sf['title'] ?? '' }}" placeholder="Fire & Building Safety">
                                    </div>
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="form-label">Description</label>
                                    <textarea name="safety[{{ $i }}][text]" class="form-control" rows="2"
                                        placeholder="Describe safety measure...">{{ $sf['text'] ?? '' }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 7. CLOSING CTA BANNER --}}
            <div class="ftf-card">
                <div class="ftf-card-header">
                    <div class="ftf-card-header-left">
                        <i class="fa-solid fa-bullhorn"></i>
                        <h4>7. Closing CTA Banner</h4>
                    </div>
                </div>
                <div class="ftf-card-body">
                    <div class="form-group">
                        <label class="form-label" for="cta_heading">Heading</label>
                        <input type="text" id="cta_heading" name="cta_heading" class="form-control"
                            value="{{ old('cta_heading', $closingCta['heading'] ?? '') }}"
                            placeholder="Want to Visit Our Facility in Person?">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="cta_text">Description</label>
                        <textarea id="cta_text" name="cta_text" class="form-control" rows="2"
                            placeholder="We welcome global buyers, sourcing teams, and audit partners...">{{ old('cta_text', $closingCta['text'] ?? '') }}</textarea>
                    </div>
                    <div class="ftf-grid-2">
                        <div class="form-group">
                            <label class="form-label">Primary Button Text</label>
                            <input type="text" name="cta_primary_text" class="form-control"
                                value="{{ old('cta_primary_text', $closingCta['primary_text'] ?? '') }}"
                                placeholder="Schedule a Factory Visit">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Primary Button Link</label>
                            <input type="text" name="cta_primary_link" class="form-control"
                                value="{{ old('cta_primary_link', $closingCta['primary_link'] ?? '') }}"
                                placeholder="/contact">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Secondary Button Text</label>
                            <input type="text" name="cta_secondary_text" class="form-control"
                                value="{{ old('cta_secondary_text', $closingCta['secondary_text'] ?? '') }}"
                                placeholder="View Product Catalog">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label">Secondary Button Link</label>
                            <input type="text" name="cta_secondary_link" class="form-control"
                                value="{{ old('cta_secondary_link', $closingCta['secondary_link'] ?? '') }}"
                                placeholder="/catalog">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin: 24px 0 40px;">
                <a href="{{ route('admin.factory-tour.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> {{ $record ? 'Save Changes' : 'Publish Content' }}
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        function addHighlightRow(btn) {
            var container = document.getElementById('highlights-repeater');
            var row = document.createElement('div');
            row.className = 'ftf-repeater-row';
            row.innerHTML =
                '<input type="text" name="highlights[]" class="form-control" placeholder="e.g. Vertically Integrated Setup">' +
                '<button type="button" class="ftf-icon-btn add" onclick="addHighlightRow(this)"><i class="fa-solid fa-plus"></i></button>' +
                '<button type="button" class="ftf-icon-btn remove" onclick="removeHighlightRow(this)"><i class="fa-solid fa-minus"></i></button>';
            btn ? btn.closest('.ftf-repeater-row').insertAdjacentElement('afterend', row) : container.appendChild(row);
        }
        function removeHighlightRow(btn) {
            var rows = document.querySelectorAll('#highlights-repeater .ftf-repeater-row');
            if (rows.length <= 1) { rows[0].querySelector('input').value = ''; return; }
            btn.closest('.ftf-repeater-row').remove();
        }

        function reindex(containerSel, rowSel, titleSel, titlePrefix, prefix, fields) {
            document.querySelectorAll(containerSel + ' ' + rowSel).forEach(function(row, idx) {
                var t = row.querySelector(titleSel);
                if (t) t.textContent = titlePrefix + ' ' + (idx + 1);
                fields.forEach(function(f) {
                    var el = row.querySelector('[data-field="' + f + '"], [name*="[' + f + ']"]');
                    if (el) el.name = prefix + '[' + idx + '][' + f + ']';
                });
            });
        }

        function addStatRow(btn) {
            var container = document.getElementById('stats-repeater');
            var card = document.createElement('div');
            card.className = 'ftf-subcard ftf-stat-row';
            card.style.marginBottom = '0';
            card.innerHTML =
                '<div class="ftf-subcard-title"><span class="ftf-stat-title">Stat</span><div style="display:flex;gap:6px;">' +
                '<button type="button" class="ftf-icon-btn sm add" onclick="addStatRow(this)"><i class="fa-solid fa-plus"></i></button>' +
                '<button type="button" class="ftf-icon-btn sm remove" onclick="removeStatRow(this)"><i class="fa-solid fa-minus"></i></button></div></div>' +
                '<div class="form-group"><label class="form-label">Icon Class (FontAwesome)</label><input type="text" data-field="icon" class="form-control" placeholder="fa-solid fa-vector-square"></div>' +
                '<div class="ftf-grid-2">' +
                '<div class="form-group" style="margin-bottom:0;"><label class="form-label">Value</label><input type="text" data-field="value" class="form-control" placeholder="150K+"></div>' +
                '<div class="form-group" style="margin-bottom:0;"><label class="form-label">Label</label><input type="text" data-field="label" class="form-control" placeholder="Sq. Ft. Floor Area"></div></div>';
            btn ? btn.closest('.ftf-stat-row').insertAdjacentElement('afterend', card) : container.appendChild(card);
            reindex('#stats-repeater', '.ftf-stat-row', '.ftf-stat-title', 'Stat', 'stats', ['icon', 'value', 'label']);
        }
        function removeStatRow(btn) {
            var rows = document.querySelectorAll('#stats-repeater .ftf-stat-row');
            if (rows.length <= 1) { rows[0].querySelectorAll('input').forEach(function(el){ el.value = ''; }); return; }
            btn.closest('.ftf-stat-row').remove();
            reindex('#stats-repeater', '.ftf-stat-row', '.ftf-stat-title', 'Stat', 'stats', ['icon', 'value', 'label']);
        }

        function addStageRow(btn) {
            var container = document.getElementById('stages-repeater');
            var card = document.createElement('div');
            card.className = 'ftf-subcard ftf-stage-row';
            card.innerHTML =
                '<div class="ftf-subcard-title"><span class="ftf-stage-title">Stage</span><div style="display:flex;gap:6px;">' +
                '<button type="button" class="ftf-icon-btn sm add" onclick="addStageRow(this)"><i class="fa-solid fa-plus"></i></button>' +
                '<button type="button" class="ftf-icon-btn sm remove" onclick="removeStageRow(this)"><i class="fa-solid fa-minus"></i></button></div></div>' +
                '<div class="ftf-grid-3">' +
                '<div class="form-group"><label class="form-label">Badge Tag</label><input type="text" data-field="tag" class="form-control" placeholder="Stage 01 • Knitting"></div>' +
                '<div class="form-group"><label class="form-label">Title</label><input type="text" data-field="title" class="form-control" placeholder="Knitting & Yarn Store"></div>' +
                '<div class="form-group"><label class="form-label">Short Subtitle</label><input type="text" data-field="subtitle" class="form-control" placeholder="Circular & flat-knit precision"></div></div>' +
                '<div class="form-group"><label class="form-label">Description</label><textarea data-field="desc" class="form-control" rows="2" placeholder="Describe this production stage..."></textarea></div>' +
                '<div class="ftf-grid-2">' +
                '<div class="form-group" style="margin-bottom:0;"><label class="form-label">Specs / Bullet Points (1 per line)</label><textarea data-field="specs_text" class="form-control" rows="3"></textarea></div>' +
                '<div class="form-group" style="margin-bottom:0;"><label class="form-label">Stage Image</label><input type="file" data-field="image" class="form-control" accept="image/*"><input type="hidden" data-field="existing_image" value=""></div></div>';
            btn ? btn.closest('.ftf-stage-row').insertAdjacentElement('afterend', card) : container.appendChild(card);
            reindex('#stages-repeater', '.ftf-stage-row', '.ftf-stage-title', 'Stage', 'stages', ['tag', 'title', 'subtitle', 'desc', 'specs_text', 'image', 'existing_image']);
        }
        function removeStageRow(btn) {
            var rows = document.querySelectorAll('#stages-repeater .ftf-stage-row');
            if (rows.length <= 1) { rows[0].querySelectorAll('input,textarea').forEach(function(el){ el.value = ''; }); return; }
            btn.closest('.ftf-stage-row').remove();
            reindex('#stages-repeater', '.ftf-stage-row', '.ftf-stage-title', 'Stage', 'stages', ['tag', 'title', 'subtitle', 'desc', 'specs_text', 'image', 'existing_image']);
        }

        function addGalleryRow(btn) {
            var container = document.getElementById('gallery-repeater');
            var card = document.createElement('div');
            card.className = 'ftf-subcard ftf-gallery-row';
            card.style.marginBottom = '0';
            card.innerHTML =
                '<div class="ftf-subcard-title"><span class="ftf-gallery-title">Photo</span><div style="display:flex;gap:6px;">' +
                '<button type="button" class="ftf-icon-btn sm add" onclick="addGalleryRow(this)"><i class="fa-solid fa-plus"></i></button>' +
                '<button type="button" class="ftf-icon-btn sm remove" onclick="removeGalleryRow(this)"><i class="fa-solid fa-minus"></i></button></div></div>' +
                '<div class="form-group"><label class="form-label">Category</label><input type="text" data-field="category" class="form-control" placeholder="Production"></div>' +
                '<div class="form-group"><label class="form-label">Title</label><input type="text" data-field="title" class="form-control" placeholder="Precision Sewing Floor"></div>' +
                '<div class="form-group" style="margin-bottom:0;"><label class="form-label">Image</label><input type="file" data-field="image" class="form-control" accept="image/*"><input type="hidden" data-field="existing_image" value=""></div>';
            btn ? btn.closest('.ftf-gallery-row').insertAdjacentElement('afterend', card) : container.appendChild(card);
            reindex('#gallery-repeater', '.ftf-gallery-row', '.ftf-gallery-title', 'Photo', 'gallery', ['category', 'title', 'image', 'existing_image']);
        }
        function removeGalleryRow(btn) {
            var rows = document.querySelectorAll('#gallery-repeater .ftf-gallery-row');
            if (rows.length <= 1) { rows[0].querySelectorAll('input').forEach(function(el){ el.value = ''; }); return; }
            btn.closest('.ftf-gallery-row').remove();
            reindex('#gallery-repeater', '.ftf-gallery-row', '.ftf-gallery-title', 'Photo', 'gallery', ['category', 'title', 'image', 'existing_image']);
        }

        function addEquipRow(btn) {
            var container = document.getElementById('equip-repeater');
            var card = document.createElement('div');
            card.className = 'ftf-subcard ftf-equip-row';
            card.style.marginBottom = '0';
            card.innerHTML =
                '<div class="ftf-subcard-title"><span class="ftf-equip-title">Equipment</span><div style="display:flex;gap:6px;">' +
                '<button type="button" class="ftf-icon-btn sm add" onclick="addEquipRow(this)"><i class="fa-solid fa-plus"></i></button>' +
                '<button type="button" class="ftf-icon-btn sm remove" onclick="removeEquipRow(this)"><i class="fa-solid fa-minus"></i></button></div></div>' +
                '<div class="form-group"><label class="form-label">Icon Class (FontAwesome)</label><input type="text" data-field="icon" class="form-control" placeholder="fa-solid fa-layer-group"></div>' +
                '<div class="ftf-grid-2">' +
                '<div class="form-group"><label class="form-label">Title</label><input type="text" data-field="title" class="form-control" placeholder="Knitting Machines"></div>' +
                '<div class="form-group"><label class="form-label">Subtitle</label><input type="text" data-field="subtitle" class="form-control" placeholder="Circular & Flat Knit"></div></div>' +
                '<div class="form-group"><label class="form-label">Description</label><textarea data-field="desc" class="form-control" rows="2"></textarea></div>' +
                '<div class="form-group" style="margin-bottom:0;"><label class="form-label">Badges (comma separated)</label><input type="text" data-field="badges_text" class="form-control" placeholder="16 Ton/Day, Circular & Flat"></div>';
            btn ? btn.closest('.ftf-equip-row').insertAdjacentElement('afterend', card) : container.appendChild(card);
            reindex('#equip-repeater', '.ftf-equip-row', '.ftf-equip-title', 'Equipment', 'equipment', ['icon', 'title', 'subtitle', 'desc', 'badges_text']);
        }
        function removeEquipRow(btn) {
            var rows = document.querySelectorAll('#equip-repeater .ftf-equip-row');
            if (rows.length <= 1) { rows[0].querySelectorAll('input,textarea').forEach(function(el){ el.value = ''; }); return; }
            btn.closest('.ftf-equip-row').remove();
            reindex('#equip-repeater', '.ftf-equip-row', '.ftf-equip-title', 'Equipment', 'equipment', ['icon', 'title', 'subtitle', 'desc', 'badges_text']);
        }

        function addSafetyRow(btn) {
            var container = document.getElementById('safety-repeater');
            var card = document.createElement('div');
            card.className = 'ftf-subcard ftf-safety-row';
            card.style.marginBottom = '0';
            card.innerHTML =
                '<div class="ftf-subcard-title"><span class="ftf-safety-title">Card</span><div style="display:flex;gap:6px;">' +
                '<button type="button" class="ftf-icon-btn sm add" onclick="addSafetyRow(this)"><i class="fa-solid fa-plus"></i></button>' +
                '<button type="button" class="ftf-icon-btn sm remove" onclick="removeSafetyRow(this)"><i class="fa-solid fa-minus"></i></button></div></div>' +
                '<div class="ftf-grid-2">' +
                '<div class="form-group"><label class="form-label">Icon Class</label><input type="text" data-field="icon" class="form-control" placeholder="fa-solid fa-fire-extinguisher"></div>' +
                '<div class="form-group"><label class="form-label">Title</label><input type="text" data-field="title" class="form-control" placeholder="Fire & Building Safety"></div></div>' +
                '<div class="form-group" style="margin-bottom:0;"><label class="form-label">Description</label><textarea data-field="text" class="form-control" rows="2"></textarea></div>';
            btn ? btn.closest('.ftf-safety-row').insertAdjacentElement('afterend', card) : container.appendChild(card);
            reindex('#safety-repeater', '.ftf-safety-row', '.ftf-safety-title', 'Card', 'safety', ['icon', 'title', 'text']);
        }
        function removeSafetyRow(btn) {
            var rows = document.querySelectorAll('#safety-repeater .ftf-safety-row');
            if (rows.length <= 1) { rows[0].querySelectorAll('input,textarea').forEach(function(el){ el.value = ''; }); return; }
            btn.closest('.ftf-safety-row').remove();
            reindex('#safety-repeater', '.ftf-safety-row', '.ftf-safety-title', 'Card', 'safety', ['icon', 'title', 'text']);
        }
    </script>
@endsection

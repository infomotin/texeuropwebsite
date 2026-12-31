@extends('layouts/admin')

@php
    $record = $record ?? null;
    $overview = $record->overview ?? [];
    $commitments = $record->commitments ?? [];
    $missionVision = $record->mission_vision ?? [];
    $whyChooseUs = $record->why_choose_us ?? [];
    $closingCta = $record->closing_cta ?? [];
    $commitmentCards = collect($commitments['cards'] ?? []);
    $whyCards = collect($whyChooseUs['cards'] ?? []);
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
                            <label class="form-label" for="section_heading">Eyebrow Label <span style="color: var(--danger);">*</span></label>
                            <input type="text" id="section_heading" name="section_heading" class="form-control"
                                value="{{ old('section_heading', $overview['section_heading'] ?? '') }}"
                                placeholder="Who We Are" required>
                            @error('section_heading')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="who_heading">Main Heading <span style="color: var(--danger);">*</span></label>
                            <input type="text" id="who_heading" name="who_heading" class="form-control"
                                value="{{ old('who_heading', $overview['who_heading'] ?? '') }}"
                                placeholder="Welcome to TexEurop" required>
                            @error('who_heading')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="who_text_1">Intro Paragraph</label>
                        <textarea id="who_text_1" name="who_text_1" class="form-control" rows="3"
                            placeholder="TexEurop specialises in manufacturing organic cotton and fast fashion knitwear...">{{ old('who_text_1', $overview['who_text_1'] ?? '') }}</textarea>
                        @error('who_text_1')
                            <div class="ab-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="ab-subcard" style="margin-top: 16px;">
                        <div class="ab-subcard-title" style="justify-content: space-between;">
                            <span><i class="fa-solid fa-circle-check"></i> Checklist Highlights</span>
                        </div>
                        @php
                            $highlights = old('highlights', $overview['highlights'] ?? []);
                            if (empty($highlights) || !is_array($highlights)) {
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
                        <div class="ab-subcard-title" style="justify-content: space-between;">
                            <span><i class="fa-solid fa-images"></i> Right Side Images (3D Spiral)</span>
                        </div>
                        @php
                            $existingOverviewImages = session()->hasOldInput()
                                ? old('existing_overview_images', [])
                                : ($overview['overview_images'] ?? []);
                            if (is_string($existingOverviewImages)) {
                                $existingOverviewImages = json_decode($existingOverviewImages, true);
                            }
                            $existingOverviewImages = is_array($existingOverviewImages)
                                ? array_values(array_filter($existingOverviewImages))
                                : [];
                        @endphp

                        @if (count($existingOverviewImages) > 0)
                            <div id="existing-overview-images"
                                style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                                @foreach ($existingOverviewImages as $imgPath)
                                    <div class="ab-img-thumb"
                                        style="position: relative; width: 110px; height: 80px; border-radius: 6px; overflow: hidden; border: 1px solid var(--border-color);">
                                        <img src="{{ asset('storage/' . $imgPath) }}" alt="Overview"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                        <input type="hidden" name="existing_overview_images[]"
                                            value="{{ $imgPath }}">
                                        <button type="button" onclick="this.parentElement.remove()" title="Remove image"
                                            style="position: absolute; top: 4px; right: 4px; width: 22px; height: 22px; border-radius: 50%; border: none; background: rgba(239,68,68,0.9); color: #fff; font-size: 11px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div id="overview-images-repeater">
                            <div class="ab-repeater-row">
                                <img class="ab-row-preview" alt=""
                                    style="display:none; width: 52px; height: 38px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color); flex-shrink: 0;">
                                <input type="file" name="overview_images[]" class="form-control" accept="image/*"
                                    onchange="previewOverviewRowImage(this)">
                                <button type="button" class="ab-icon-btn ab-btn-add" onclick="addOverviewImageRow(this)"
                                    title="Add image row">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                                <button type="button" class="ab-icon-btn ab-btn-remove"
                                    onclick="removeOverviewImageRow(this)" title="Remove image row">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        @error('overview_images')
                            <div class="ab-error">{{ $message }}</div>
                        @enderror
                        @error('overview_images.*')
                            <div class="ab-error">{{ $message }}</div>
                        @enderror
                        <div class="ab-help">Use <strong>+</strong> to add more images or <strong>-</strong> to remove a
                            row. Recommended: 600×800px (portrait).</div>
                    </div>
                </div>
            </div>

            {{-- 2. KEY FACTS / STATS STRIP --}}
            <div class="ab-card">
                <div class="ab-card-header" style="justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-chart-simple"></i>
                        <h4>2. Factory Key Facts / Stats Strip</h4>
                    </div>
                    <button type="button" class="ab-icon-btn ab-btn-add" onclick="addStatRow()"
                        title="Add More"
                        style="width: auto; height: 28px; padding: 0 10px; font-size: 11px; gap: 5px;">
                        <i class="fa-solid fa-plus"></i> Add More
                    </button>
                </div>
                <div class="ab-card-body">
                    @php
                        $statsRaw = $record->stats ?? null;
                        if (is_string($statsRaw)) {
                            $statsRaw = json_decode($statsRaw, true);
                        }
                        if (is_array($statsRaw) && array_key_exists('items', $statsRaw)) {
                            $statsLabel = $statsRaw['label'] ?? '';
                            $statsHeading = $statsRaw['heading'] ?? '';
                            $statsExistingItems = is_array($statsRaw['items']) ? $statsRaw['items'] : [];
                        } else {
                            $statsLabel = '';
                            $statsHeading = '';
                            $statsExistingItems = is_array($statsRaw) ? $statsRaw : [];
                        }

                        $statsList = old('stats', $statsExistingItems);
                        if (empty($statsList) || !is_array($statsList)) {
                            $statsList = array_values(array_filter([
                                !empty($record->stat_1_value) || !empty($record->stat_1_label) ? ['value' => $record->stat_1_value ?? '', 'label' => $record->stat_1_label ?? ''] : null,
                                !empty($record->stat_2_value) || !empty($record->stat_2_label) ? ['value' => $record->stat_2_value ?? '', 'label' => $record->stat_2_label ?? ''] : null,
                                !empty($record->stat_3_value) || !empty($record->stat_3_label) ? ['value' => $record->stat_3_value ?? '', 'label' => $record->stat_3_label ?? ''] : null,
                                !empty($record->stat_4_value) || !empty($record->stat_4_label) ? ['value' => $record->stat_4_value ?? '', 'label' => $record->stat_4_label ?? ''] : null,
                            ]));
                        }
                        if (empty($statsList)) {
                            $statsList = [['value' => '', 'label' => '']];
                        }
                    @endphp
                    <div class="ab-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="stats_label">Section Label</label>
                            <input type="text" id="stats_label" name="stats_label" class="form-control"
                                value="{{ old('stats_label', $statsLabel) }}" placeholder="Key Facts">
                            @error('stats_label')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="stats_heading">Section Heading</label>
                            <input type="text" id="stats_heading" name="stats_heading" class="form-control"
                                value="{{ old('stats_heading', $statsHeading) }}" placeholder="TexEurop at a Glance">
                            @error('stats_heading')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="ab-grid-2" id="stats-repeater">
                        @foreach ($statsList as $i => $st)
                            <div class="ab-subcard ab-stat-row" style="margin-bottom: 0;">
                                <div class="ab-subcard-title" style="justify-content: space-between;">
                                    <span class="ab-stat-title">Stat {{ $i + 1 }}</span>
                                    <div style="display: flex; gap: 6px;">
                                        <button type="button" class="ab-icon-btn ab-btn-add" onclick="addStatRow(this)"
                                            title="Add stat" style="width: 26px; height: 26px; font-size: 11px;">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>
                                        <button type="button" class="ab-icon-btn ab-btn-remove" onclick="removeStatRow(this)"
                                            title="Remove stat" style="width: 26px; height: 26px; font-size: 11px;">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Value</label>
                                    <input type="text" name="stats[{{ $i }}][value]" class="form-control"
                                        value="{{ $st['value'] ?? '' }}" placeholder="e.g. 30+">
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="form-label">Label</label>
                                    <input type="text" name="stats[{{ $i }}][label]" class="form-control"
                                        value="{{ $st['label'] ?? '' }}" placeholder="e.g. Years of Experience">
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('stats')<div class="ab-error">{{ $message }}</div>@enderror
                    <div class="ab-help" style="margin-top: 10px;">Use <strong>+</strong> to add more stats or <strong>-</strong> to remove a card.</div>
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
                            <label class="form-label" for="commitment_label">Section Label <span class="ab-commitment-req" style="color: var(--danger); display: none;">*</span></label>
                            <input type="text" id="commitment_label" name="commitment_label" class="form-control"
                                value="{{ old('commitment_label', $commitments['label'] ?? '') }}"
                                placeholder="Our Standards">
                            @error('commitment_label')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="commitment_heading">Section Heading <span class="ab-commitment-req" style="color: var(--danger); display: none;">*</span></label>
                            <input type="text" id="commitment_heading" name="commitment_heading" class="form-control"
                                value="{{ old('commitment_heading', $commitments['heading'] ?? '') }}"
                                placeholder="Our Core Commitments">
                            @error('commitment_heading')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="commitment_subtitle">Section Subtitle</label>
                        <textarea id="commitment_subtitle" name="commitment_subtitle" class="form-control" rows="2"
                            placeholder="The company has specialised in manufacturing organic cotton...">{{ old('commitment_subtitle', $commitments['subtitle'] ?? '') }}</textarea>
                    </div>

                    @php
                        $cCards = old('cards.commitment', $commitmentCards->toArray());
                        if (empty($cCards)) {
                            $cCards = [['title' => '', 'text' => '', 'image' => '']];
                        }
                    @endphp

                    <div style="display: flex; justify-content: flex-end; margin-bottom: 12px;">
                        <button type="button" class="ab-icon-btn ab-btn-add" onclick="addCommitmentCard()"
                            title="Add More"
                            style="width: auto; height: 28px; padding: 0 10px; font-size: 11px; gap: 5px;">
                            <i class="fa-solid fa-plus"></i> Add More Card
                        </button>
                    </div>

                    <div id="commitment-cards-repeater">
                        @foreach ($cCards as $i => $c)
                            <div class="ab-subcard ab-commitment-row">
                                <div class="ab-subcard-title" style="justify-content: space-between;">
                                    <span class="ab-commitment-title">Commitment Card {{ $i + 1 }}</span>
                                    <div style="display: flex; gap: 6px;">
                                        <button type="button" class="ab-icon-btn ab-btn-add" onclick="addCommitmentCard(this)"
                                            title="Add card" style="width: 26px; height: 26px; font-size: 11px;">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>
                                        <button type="button" class="ab-icon-btn ab-btn-remove" onclick="removeCommitmentCard(this)"
                                            title="Remove card" style="width: 26px; height: 26px; font-size: 11px;">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Card Title</label>
                                    <input type="text" name="cards[commitment][{{ $i }}][title]"
                                        class="form-control" value="{{ $c['title'] ?? '' }}"
                                        placeholder="Enter card title...">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <textarea name="cards[commitment][{{ $i }}][text]" class="form-control" rows="3"
                                        placeholder="Enter description...">{{ $c['text'] ?? '' }}</textarea>
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="form-label">Card Image</label>
                                    @php
                                        $existingCommitmentImg = $c['image'] ?? ($c['existing_image'] ?? '');
                                    @endphp
                                    @if (!empty($existingCommitmentImg))
                                        <div style="margin-bottom: 8px;">
                                            <img src="{{ site_image($existingCommitmentImg) }}" alt="Preview"
                                                style="max-height: 70px; border-radius: 6px;">
                                        </div>
                                    @endif
                                    <input type="file" name="cards[commitment][{{ $i }}][image]"
                                        class="form-control" accept="image/*">
                                    <input type="hidden" name="cards[commitment][{{ $i }}][existing_image]"
                                        value="{{ $existingCommitmentImg }}">
                                    @error("cards.commitment.{$i}.image")
                                        <div class="ab-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        @endforeach
                    </div>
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
                                    value="{{ old('mission_heading', $missionVision['mission_heading'] ?? '') }}"
                                    placeholder="Our Mission">
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" for="mission_text">Description</label>
                                <textarea id="mission_text" name="mission_text" class="form-control" rows="4">{{ old('mission_text', $missionVision['mission_text'] ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="ab-subcard" style="margin-bottom: 0;">
                            <div class="ab-subcard-title"><i class="fa-solid fa-eye"></i> Vision</div>
                            <div class="form-group">
                                <label class="form-label" for="vision_heading">Heading</label>
                                <input type="text" id="vision_heading" name="vision_heading" class="form-control"
                                    value="{{ old('vision_heading', $missionVision['vision_heading'] ?? '') }}"
                                    placeholder="Our Vision">
                            </div>
                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label" for="vision_text">Description</label>
                                <textarea id="vision_text" name="vision_text" class="form-control" rows="4">{{ old('vision_text', $missionVision['vision_text'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. WHY CHOOSE US --}}
            <div class="ab-card">
                <div class="ab-card-header" style="justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-star"></i>
                        <h4>5. Why Choose TexEurop</h4>
                    </div>
                    <button type="button" class="ab-icon-btn ab-btn-add" onclick="addWhyCard()"
                        title="Add More"
                        style="width: auto; height: 28px; padding: 0 10px; font-size: 11px; gap: 5px;">
                        <i class="fa-solid fa-plus"></i> Add More Card
                    </button>
                </div>
                <div class="ab-card-body">
                    <div class="ab-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="why_label">Section Label <span class="ab-why-req" style="color: var(--danger); display: none;">*</span></label>
                            <input type="text" id="why_label" name="why_label" class="form-control"
                                value="{{ old('why_label', $whyChooseUs['label'] ?? '') }}" placeholder="Our Strengths">
                            @error('why_label')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="why_heading">Section Heading <span class="ab-why-req" style="color: var(--danger); display: none;">*</span></label>
                            <input type="text" id="why_heading" name="why_heading" class="form-control"
                                value="{{ old('why_heading', $whyChooseUs['heading'] ?? '') }}"
                                placeholder="Why Choose TexEurop">
                            @error('why_heading')
                                <div class="ab-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="why_subtitle">Section Subtitle</label>
                        <textarea id="why_subtitle" name="why_subtitle" class="form-control" rows="2"
                            placeholder="We are dedicated to delivering value through quality, commitment, and continuous improvement.">{{ old('why_subtitle', $whyChooseUs['subtitle'] ?? '') }}</textarea>
                    </div>

                    @php
                        $wCards = old('cards.why', $whyCards->toArray());
                        if (empty($wCards)) {
                            $wCards = [['icon_image' => '', 'title' => '', 'text' => '']];
                        }
                    @endphp

                    <div class="ab-grid-2" id="why-cards-repeater">
                        @foreach ($wCards as $i => $c)
                            <div class="ab-subcard ab-why-row" style="margin-bottom: 0;">
                                <div class="ab-subcard-title" style="justify-content: space-between;">
                                    <span class="ab-why-title">Card {{ $i + 1 }}</span>
                                    <div style="display: flex; gap: 6px;">
                                        <button type="button" class="ab-icon-btn ab-btn-add" onclick="addWhyCard(this)"
                                            title="Add card" style="width: 26px; height: 26px; font-size: 11px;">
                                            <i class="fa-solid fa-plus"></i>
                                        </button>
                                        <button type="button" class="ab-icon-btn ab-btn-remove" onclick="removeWhyCard(this)"
                                            title="Remove card" style="width: 26px; height: 26px; font-size: 11px;">
                                            <i class="fa-solid fa-minus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Icon Image (58×58px)</label>
                                    @php
                                        $existingWhyImg = $c['icon_image'] ?? ($c['existing_icon_image'] ?? '');
                                    @endphp
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <img class="ab-why-preview"
                                            src="{{ !empty($existingWhyImg) ? site_image($existingWhyImg) : '' }}"
                                            alt=""
                                            style="width: 58px; height: 58px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border-color); flex-shrink: 0; {{ !empty($existingWhyImg) ? 'display:block;' : 'display:none;' }}">
                                        <input type="file" name="cards[why][{{ $i }}][icon_image]"
                                            class="form-control" accept="image/*" onchange="previewWhyIconImage(this)">
                                    </div>
                                    <input type="hidden" name="cards[why][{{ $i }}][existing_icon_image]"
                                        value="{{ $existingWhyImg }}">
                                    @error("cards.why.{$i}.icon_image")
                                        <div class="ab-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="cards[why][{{ $i }}][title]"
                                        class="form-control" value="{{ $c['title'] ?? '' }}"
                                        placeholder="Enter card title...">
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="form-label">Description</label>
                                    <textarea name="cards[why][{{ $i }}][text]" class="form-control" rows="2"
                                        placeholder="Enter description...">{{ $c['text'] ?? '' }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="ab-help" style="margin-top: 10px;">Use <strong>+</strong> to add more cards or <strong>-</strong> to remove a card. Icon images are shown in a 58×58px box.</div>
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
                        <label class="form-label" for="closing_heading">Heading <span class="ab-cta-req" style="color: var(--danger); display: none;">*</span></label>
                        <input type="text" id="closing_heading" name="closing_heading" class="form-control"
                            value="{{ old('closing_heading', $closingCta['heading'] ?? '') }}"
                            placeholder="Growing Together with Excellence">
                        @error('closing_heading')
                            <div class="ab-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="closing_text">Description</label>
                        <textarea id="closing_text" name="closing_text" class="form-control" rows="2"
                            placeholder="At TexEurop, we look forward to building meaningful partnerships...">{{ old('closing_text', $closingCta['text'] ?? '') }}</textarea>
                    </div>
                    <div class="ab-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="cta_button_text">Primary Button Text</label>
                            <input type="text" id="cta_button_text" name="cta_button_text" class="form-control"
                                value="{{ old('cta_button_text', $closingCta['cta_button_text'] ?? '') }}"
                                placeholder="Get a Quote">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="cta_button_link">Primary Button Link</label>
                            <input type="text" id="cta_button_link" name="cta_button_link" class="form-control"
                                value="{{ old('cta_button_link', $closingCta['cta_button_link'] ?? '') }}"
                                placeholder="/contact">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" for="view_catalog_text">Secondary Button Text</label>
                            <input type="text" id="view_catalog_text" name="view_catalog_text" class="form-control"
                                value="{{ old('view_catalog_text', $closingCta['view_catalog_text'] ?? '') }}"
                                placeholder="View Product Catalog">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label class="form-label" for="view_catalog_link">Secondary Button Link</label>
                            <input type="text" id="view_catalog_link" name="view_catalog_link" class="form-control"
                                value="{{ old('view_catalog_link', $closingCta['view_catalog_link'] ?? '') }}"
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

        function createOverviewImageRow() {
            var row = document.createElement('div');
            row.className = 'ab-repeater-row';
            row.innerHTML =
                '<img class="ab-row-preview" alt="" style="display:none; width: 52px; height: 38px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color); flex-shrink: 0;">' +
                '<input type="file" name="overview_images[]" class="form-control" accept="image/*" onchange="previewOverviewRowImage(this)">' +
                '<button type="button" class="ab-icon-btn ab-btn-add" onclick="addOverviewImageRow(this)" title="Add image row">' +
                '<i class="fa-solid fa-plus"></i>' +
                '</button>' +
                '<button type="button" class="ab-icon-btn ab-btn-remove" onclick="removeOverviewImageRow(this)" title="Remove image row">' +
                '<i class="fa-solid fa-minus"></i>' +
                '</button>';
            return row;
        }

        function addOverviewImageRow(btn) {
            var container = document.getElementById('overview-images-repeater');
            var newRow = createOverviewImageRow();
            if (btn) {
                var currentRow = btn.closest('.ab-repeater-row');
                currentRow.insertAdjacentElement('afterend', newRow);
            } else {
                container.appendChild(newRow);
            }
        }

        function removeOverviewImageRow(btn) {
            var container = document.getElementById('overview-images-repeater');
            var rows = container.querySelectorAll('.ab-repeater-row');
            if (rows.length <= 1) {
                var row = rows[0];
                row.querySelector('input[type="file"]').value = '';
                var img = row.querySelector('.ab-row-preview');
                img.src = '';
                img.style.display = 'none';
                return;
            }
            btn.closest('.ab-repeater-row').remove();
        }

        function previewOverviewRowImage(input) {
            var img = input.closest('.ab-repeater-row').querySelector('.ab-row-preview');
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    img.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                img.src = '';
                img.style.display = 'none';
            }
        }

        function reindexStats() {
            var rows = document.querySelectorAll('#stats-repeater .ab-stat-row');
            rows.forEach(function(row, idx) {
                row.querySelector('.ab-stat-title').textContent = 'Stat ' + (idx + 1);
                var inputs = row.querySelectorAll('input');
                if (inputs[0]) inputs[0].name = 'stats[' + idx + '][value]';
                if (inputs[1]) inputs[1].name = 'stats[' + idx + '][label]';
            });
        }

        function addStatRow(btn) {
            var container = document.getElementById('stats-repeater');
            var card = document.createElement('div');
            card.className = 'ab-subcard ab-stat-row';
            card.style.marginBottom = '0';
            card.innerHTML =
                '<div class="ab-subcard-title" style="justify-content: space-between;">' +
                    '<span class="ab-stat-title">Stat</span>' +
                    '<div style="display: flex; gap: 6px;">' +
                        '<button type="button" class="ab-icon-btn ab-btn-add" onclick="addStatRow(this)" title="Add stat" style="width: 26px; height: 26px; font-size: 11px;">' +
                            '<i class="fa-solid fa-plus"></i>' +
                        '</button>' +
                        '<button type="button" class="ab-icon-btn ab-btn-remove" onclick="removeStatRow(this)" title="Remove stat" style="width: 26px; height: 26px; font-size: 11px;">' +
                            '<i class="fa-solid fa-minus"></i>' +
                        '</button>' +
                    '</div>' +
                '</div>' +
                '<div class="form-group">' +
                    '<label class="form-label">Value</label>' +
                    '<input type="text" class="form-control" placeholder="e.g. 30+">' +
                '</div>' +
                '<div class="form-group" style="margin-bottom: 0;">' +
                    '<label class="form-label">Label</label>' +
                    '<input type="text" class="form-control" placeholder="e.g. Years of Experience">' +
                '</div>';

            if (btn) {
                btn.closest('.ab-stat-row').insertAdjacentElement('afterend', card);
            } else {
                container.appendChild(card);
            }
            reindexStats();
            var firstInput = card.querySelector('input');
            if (firstInput) firstInput.focus();
        }

        function removeStatRow(btn) {
            var rows = document.querySelectorAll('#stats-repeater .ab-stat-row');
            if (rows.length <= 1) {
                rows[0].querySelectorAll('input').forEach(function(inp) { inp.value = ''; });
                rows[0].querySelector('input').focus();
                return;
            }
            btn.closest('.ab-stat-row').remove();
            reindexStats();
        }

        function reindexCommitmentCards() {
            var rows = document.querySelectorAll('#commitment-cards-repeater .ab-commitment-row');
            rows.forEach(function(row, idx) {
                row.querySelector('.ab-commitment-title').textContent = 'Commitment Card ' + (idx + 1);
                var titleInput = row.querySelector('input[type="text"]');
                var textArea = row.querySelector('textarea');
                var fileInput = row.querySelector('input[type="file"]');
                var hiddenInput = row.querySelector('input[type="hidden"]');
                if (titleInput) titleInput.name = 'cards[commitment][' + idx + '][title]';
                if (textArea) textArea.name = 'cards[commitment][' + idx + '][text]';
                if (fileInput) fileInput.name = 'cards[commitment][' + idx + '][image]';
                if (hiddenInput) hiddenInput.name = 'cards[commitment][' + idx + '][existing_image]';
            });
        }

        function addCommitmentCard(btn) {
            var container = document.getElementById('commitment-cards-repeater');
            var card = document.createElement('div');
            card.className = 'ab-subcard ab-commitment-row';
            card.innerHTML =
                '<div class="ab-subcard-title" style="justify-content: space-between;">' +
                    '<span class="ab-commitment-title">Commitment Card</span>' +
                    '<div style="display: flex; gap: 6px;">' +
                        '<button type="button" class="ab-icon-btn ab-btn-add" onclick="addCommitmentCard(this)" title="Add card" style="width: 26px; height: 26px; font-size: 11px;">' +
                            '<i class="fa-solid fa-plus"></i>' +
                        '</button>' +
                        '<button type="button" class="ab-icon-btn ab-btn-remove" onclick="removeCommitmentCard(this)" title="Remove card" style="width: 26px; height: 26px; font-size: 11px;">' +
                            '<i class="fa-solid fa-minus"></i>' +
                        '</button>' +
                    '</div>' +
                '</div>' +
                '<div class="form-group">' +
                    '<label class="form-label">Card Title</label>' +
                    '<input type="text" class="form-control" placeholder="Enter card title...">' +
                '</div>' +
                '<div class="form-group">' +
                    '<label class="form-label">Description</label>' +
                    '<textarea class="form-control" rows="3" placeholder="Enter description..."></textarea>' +
                '</div>' +
                '<div class="form-group" style="margin-bottom: 0;">' +
                    '<label class="form-label">Card Image</label>' +
                    '<input type="file" class="form-control" accept="image/*">' +
                    '<input type="hidden" value="">' +
                '</div>';

            if (btn) {
                btn.closest('.ab-commitment-row').insertAdjacentElement('afterend', card);
            } else {
                container.appendChild(card);
            }
            reindexCommitmentCards();
            var firstInput = card.querySelector('input[type="text"]');
            if (firstInput) firstInput.focus();
        }

        function removeCommitmentCard(btn) {
            var rows = document.querySelectorAll('#commitment-cards-repeater .ab-commitment-row');
            if (rows.length <= 1) {
                rows[0].querySelectorAll('input[type="text"], textarea, input[type="file"], input[type="hidden"]').forEach(function(el) { el.value = ''; });
                rows[0].querySelector('input[type="text"]').focus();
                return;
            }
            btn.closest('.ab-commitment-row').remove();
            reindexCommitmentCards();
        }

        function reindexWhyCards() {
            var rows = document.querySelectorAll('#why-cards-repeater .ab-why-row');
            rows.forEach(function(row, idx) {
                row.querySelector('.ab-why-title').textContent = 'Card ' + (idx + 1);
                var fileInput = row.querySelector('input[type="file"]');
                var hiddenInput = row.querySelector('input[type="hidden"]');
                var titleInput = row.querySelector('input[type="text"]');
                var textArea = row.querySelector('textarea');
                if (fileInput) fileInput.name = 'cards[why][' + idx + '][icon_image]';
                if (hiddenInput) hiddenInput.name = 'cards[why][' + idx + '][existing_icon_image]';
                if (titleInput) titleInput.name = 'cards[why][' + idx + '][title]';
                if (textArea) textArea.name = 'cards[why][' + idx + '][text]';
            });
        }

        function addWhyCard(btn) {
            var container = document.getElementById('why-cards-repeater');
            var card = document.createElement('div');
            card.className = 'ab-subcard ab-why-row';
            card.style.marginBottom = '0';
            card.innerHTML =
                '<div class="ab-subcard-title" style="justify-content: space-between;">' +
                    '<span class="ab-why-title">Card</span>' +
                    '<div style="display: flex; gap: 6px;">' +
                        '<button type="button" class="ab-icon-btn ab-btn-add" onclick="addWhyCard(this)" title="Add card" style="width: 26px; height: 26px; font-size: 11px;">' +
                            '<i class="fa-solid fa-plus"></i>' +
                        '</button>' +
                        '<button type="button" class="ab-icon-btn ab-btn-remove" onclick="removeWhyCard(this)" title="Remove card" style="width: 26px; height: 26px; font-size: 11px;">' +
                            '<i class="fa-solid fa-minus"></i>' +
                        '</button>' +
                    '</div>' +
                '</div>' +
                '<div class="form-group">' +
                    '<label class="form-label">Icon Image (58×58px)</label>' +
                    '<div style="display: flex; align-items: center; gap: 10px;">' +
                        '<img class="ab-why-preview" alt="" style="display:none; width: 58px; height: 58px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border-color); flex-shrink: 0;">' +
                        '<input type="file" class="form-control" accept="image/*" onchange="previewWhyIconImage(this)">' +
                    '</div>' +
                    '<input type="hidden" value="">' +
                '</div>' +
                '<div class="form-group">' +
                    '<label class="form-label">Title</label>' +
                    '<input type="text" class="form-control" placeholder="Enter card title...">' +
                '</div>' +
                '<div class="form-group" style="margin-bottom: 0;">' +
                    '<label class="form-label">Description</label>' +
                    '<textarea class="form-control" rows="2" placeholder="Enter description..."></textarea>' +
                '</div>';

            if (btn) {
                btn.closest('.ab-why-row').insertAdjacentElement('afterend', card);
            } else {
                container.appendChild(card);
            }
            reindexWhyCards();
            var titleInput = card.querySelector('input[type="text"]');
            if (titleInput) titleInput.focus();
        }

        function removeWhyCard(btn) {
            var rows = document.querySelectorAll('#why-cards-repeater .ab-why-row');
            if (rows.length <= 1) {
                var row = rows[0];
                row.querySelectorAll('input[type="text"], textarea, input[type="file"], input[type="hidden"]').forEach(function(el) { el.value = ''; });
                var img = row.querySelector('.ab-why-preview');
                if (img) { img.src = ''; img.style.display = 'none'; }
                row.querySelector('input[type="text"]').focus();
                return;
            }
            btn.closest('.ab-why-row').remove();
            reindexWhyCards();
        }

        function previewWhyIconImage(input) {
            var img = input.closest('.ab-why-row').querySelector('.ab-why-preview');
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    img.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                img.src = '';
                img.style.display = 'none';
            }
        }

        function syncCommitmentHeaderRequired() {
            var rows = document.querySelectorAll('#commitment-cards-repeater .ab-commitment-row');
            var hasData = false;
            rows.forEach(function(row) {
                var title = row.querySelector('input[type="text"]');
                var text = row.querySelector('textarea');
                var file = row.querySelector('input[type="file"]');
                var existing = row.querySelector('input[type="hidden"]');
                if (
                    (title && title.value.trim() !== '') ||
                    (text && text.value.trim() !== '') ||
                    (file && file.files && file.files.length > 0) ||
                    (existing && existing.value.trim() !== '')
                ) {
                    hasData = true;
                }
            });

            var labelInput = document.getElementById('commitment_label');
            var headingInput = document.getElementById('commitment_heading');
            if (labelInput) labelInput.required = hasData;
            if (headingInput) headingInput.required = hasData;
            document.querySelectorAll('.ab-commitment-req').forEach(function(star) {
                star.style.display = hasData ? 'inline' : 'none';
            });
        }

        function syncWhyHeaderRequired() {
            var rows = document.querySelectorAll('#why-cards-repeater .ab-why-row');
            var hasData = false;
            rows.forEach(function(row) {
                var title = row.querySelector('input[type="text"]');
                var text = row.querySelector('textarea');
                var file = row.querySelector('input[type="file"]');
                var existing = row.querySelector('input[type="hidden"]');
                if (
                    (title && title.value.trim() !== '') ||
                    (text && text.value.trim() !== '') ||
                    (file && file.files && file.files.length > 0) ||
                    (existing && existing.value.trim() !== '')
                ) {
                    hasData = true;
                }
            });

            var labelInput = document.getElementById('why_label');
            var headingInput = document.getElementById('why_heading');
            if (labelInput) labelInput.required = hasData;
            if (headingInput) headingInput.required = hasData;
            document.querySelectorAll('.ab-why-req').forEach(function(star) {
                star.style.display = hasData ? 'inline' : 'none';
            });
        }

        function syncCtaHeadingRequired() {
            var ids = ['cta_button_text', 'cta_button_link', 'view_catalog_text', 'view_catalog_link'];
            var hasData = ids.some(function(id) {
                var el = document.getElementById(id);
                return el && el.value.trim() !== '';
            });

            var headingInput = document.getElementById('closing_heading');
            if (headingInput) headingInput.required = hasData;
            document.querySelectorAll('.ab-cta-req').forEach(function(star) {
                star.style.display = hasData ? 'inline' : 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            var commitmentContainer = document.getElementById('commitment-cards-repeater');
            if (commitmentContainer) {
                commitmentContainer.addEventListener('input', syncCommitmentHeaderRequired);
                commitmentContainer.addEventListener('change', syncCommitmentHeaderRequired);
                syncCommitmentHeaderRequired();
            }

            var whyContainer = document.getElementById('why-cards-repeater');
            if (whyContainer) {
                whyContainer.addEventListener('input', syncWhyHeaderRequired);
                whyContainer.addEventListener('change', syncWhyHeaderRequired);
                syncWhyHeaderRequired();
            }

            ['cta_button_text', 'cta_button_link', 'view_catalog_text', 'view_catalog_link'].forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.addEventListener('input', syncCtaHeadingRequired);
            });
            syncCtaHeadingRequired();
        });
    </script>
@endsection

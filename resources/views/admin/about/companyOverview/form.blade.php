@extends('layouts/admin')

@php
    $record = $record ?? null;
    $module = $module ?? 'about';
    $commitmentCards = $record ? $record->commitmentCards : collect();
    $whyCards = $record ? $record->whyCards : collect();
@endphp

@section('title', ($record ? 'Edit' : 'Create') . ' About Page')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">{{ $record ? 'Edit' : 'Create' }} About Page</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Fill out the fields to publish content.</p>
</div>

<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">About Page Details</span>
    </div>
    <div class="card-body">
        <form action="{{ $record ? route('admin.crud.update', [$module, $record->id]) : route('admin.crud.store', $module) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if($record) @method('PUT') @endif

            {{-- ===== Single fields (loop) ===== --}}
            @php
                $singleFields = [
                    'section_title'        => ['type' => 'text',     'label' => 'Section Title'],
                    'section_subtitle'     => ['type' => 'textarea', 'label' => 'Section Subtitle'],
                    'who_heading'          => ['type' => 'text',     'label' => 'Who Heading'],
                    'who_text_1'           => ['type' => 'textarea', 'label' => 'Who Text 1'],
                    'who_text_2'           => ['type' => 'textarea', 'label' => 'Who Text 2'],
                    'company_heading'      => ['type' => 'text',     'label' => 'Company Heading'],
                    'company_text'         => ['type' => 'textarea', 'label' => 'Company Text'],
                    'commitment_heading'   => ['type' => 'text',     'label' => 'Commitment Heading'],
                    'commitment_subtitle'  => ['type' => 'textarea', 'label' => 'Commitment Subtitle'],
                    'mission_heading'      => ['type' => 'text',     'label' => 'Mission Heading'],
                    'mission_text'         => ['type' => 'textarea', 'label' => 'Mission Text'],
                    'vision_heading'       => ['type' => 'text',     'label' => 'Vision Heading'],
                    'vision_text'          => ['type' => 'textarea', 'label' => 'Vision Text'],
                    'why_heading'          => ['type' => 'text',     'label' => 'Why Heading'],
                    'why_subtitle'         => ['type' => 'textarea', 'label' => 'Why Subtitle'],
                    'closing_heading'      => ['type' => 'text',     'label' => 'Closing Heading'],
                    'closing_text'         => ['type' => 'textarea', 'label' => 'Closing Text'],
                ];
            @endphp

            @foreach($singleFields as $key => $f)
                <div class="form-group">
                    <label class="form-label" for="field_{{ $key }}">{{ $f['label'] }}</label>
                    @if($f['type'] === 'textarea')
                        <textarea id="field_{{ $key }}" name="{{ $key }}" class="form-control" rows="3">{{ old($key, $record->$key ?? '') }}</textarea>
                    @else
                        <input type="text" id="field_{{ $key }}" name="{{ $key }}" class="form-control" value="{{ old($key, $record->$key ?? '') }}">
                    @endif
                    @error($key)<div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>@enderror
                </div>
            @endforeach

            {{-- ===== Commitment Cards (repeatable) ===== --}}
            <h3 style="color:#fff; margin: 30px 0 15px;">Commitment Cards (Compliance / Employee / Sustainable)</h3>
            <div id="commitment-cards">
                @php
                    $cCards = old('cards.commitment', $commitmentCards->toArray());
                    if (empty($cCards)) $cCards = [['title'=>'','text'=>'','image'=>''], ['title'=>'','text'=>'','image'=>''], ['title'=>'','text'=>'','image'=>'']];
                @endphp
                @foreach($cCards as $i => $c)
                    <div class="card" style="margin-bottom:15px; padding:15px; border:1px solid var(--border-color);">
                        <div class="form-group">
                            <label class="form-label">Title</label>
                            <input type="text" name="cards[commitment][{{ $i }}][title]" class="form-control"
                                   value="{{ $c['title'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Text</label>
                            <textarea name="cards[commitment][{{ $i }}][text]" class="form-control" rows="3">{{ $c['text'] ?? '' }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Image</label>
                            @if(!empty($c['image']))
                                <img src="{{ asset('storage/'.$c['image']) }}" style="max-height:50px; margin-bottom:8px;">
                            @endif
                            <input type="file" name="cards[commitment][{{ $i }}][image]" class="form-control">
                            <input type="hidden" name="cards[commitment][{{ $i }}][existing_image]" value="{{ $c['image'] ?? '' }}">
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ===== Why Cards (repeatable) ===== --}}
            <h3 style="color:#fff; margin: 30px 0 15px;">Why Choose Us Cards</h3>
            <div id="why-cards">
                @php
                    $wCards = old('cards.why', $whyCards->toArray());
                    if (empty($wCards)) $wCards = array_fill(0, 4, ['title'=>'','text'=>'','icon'=>'']);
                @endphp
                @foreach($wCards as $i => $c)
                    <div class="card" style="margin-bottom:15px; padding:15px; border:1px solid var(--border-color);">
                        <div class="form-group">
                            <label class="form-label">Icon (FontAwesome class)</label>
                            <input type="text" name="cards[why][{{ $i }}][icon]" class="form-control"
                                   value="{{ $c['icon'] ?? '' }}" placeholder="fa-medal">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Title</label>
                            <input type="text" name="cards[why][{{ $i }}][title]" class="form-control"
                                   value="{{ $c['title'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Text</label>
                            <textarea name="cards[why][{{ $i }}][text]" class="form-control" rows="3">{{ $c['text'] ?? '' }}</textarea>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:30px;">
                <a href="{{ route('admin.crud.index', $module) }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> {{ $record ? 'Save Changes' : 'Publish Content' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
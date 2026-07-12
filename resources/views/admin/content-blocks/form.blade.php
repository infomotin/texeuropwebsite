@extends('layouts.admin')

@section('title', $block ? 'Edit Content Block' : 'New Content Block')

@section('content')
<div style="max-width: 700px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <div>
            <h2 style="font-weight: 600; color: #ffffff;">
                <i class="fa-solid fa-cube" style="color: var(--primary);"></i>
                {{ $block ? 'Edit Content Block' : 'New Content Block' }}
            </h2>
            <p style="color: var(--text-muted); font-size: 14px;">Group: <strong style="color: #fff;">{{ $group }}</strong></p>
        </div>
        <a href="{{ route('admin.content-blocks.index', ['group' => $group]) }}" class="btn btn-secondary" style="background: var(--border-color);">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ $block ? route('admin.content-blocks.update', $block->id) : route('admin.content-blocks.store') }}" method="POST">
                @csrf
                @if($block) @method('PUT') @endif

                <input type="hidden" name="group" value="{{ $group }}">

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Key <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="key" class="form-control" value="{{ old('key', $block->key ?? '') }}" placeholder="e.g. sustainability_pillar_water" required>
                        @error('key') <div style="color: #ef4444; font-size: 12px;">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Title <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $block->title ?? '') }}" placeholder="e.g. Water Management" required>
                        @error('title') <div style="color: #ef4444; font-size: 12px;">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Subtitle / Tag</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $block->subtitle ?? '') }}" placeholder="e.g. Zero Liquid Discharge">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Icon (FontAwesome class)</label>
                        <input type="text" name="icon" class="form-control" value="{{ old('icon', $block->icon ?? '') }}" placeholder="e.g. fa-droplet">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">URL / Link</label>
                        <input type="text" name="url" class="form-control" value="{{ old('url', $block->url ?? '') }}" placeholder="e.g. /sustainability">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $block->sort_order ?? 0) }}" min="0">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Content / Description</label>
                    <textarea name="content" class="form-control" rows="4" placeholder="Describe this block...">{{ old('content', $block->content ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label class="checkbox-label" style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $block->is_active ?? true) ? 'checked' : '' }} style="width: 16px; height: 16px;">
                        <span style="color: var(--text-main); font-size: 14px;">Active (visible on frontend)</span>
                    </label>
                </div>

                <!-- Inject Translation Tabs Component -->
                @include('admin.partials.translations', ['module' => 'content_blocks', 'model' => $block])

                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-color);">
                    <a href="{{ route('admin.content-blocks.index', ['group' => $group]) }}" class="btn btn-secondary" style="background: var(--border-color);">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> {{ $block ? 'Update' : 'Create' }} Block
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

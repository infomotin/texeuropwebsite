@extends('layouts/admin')

@section('title', 'Edit Scheduled Post')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Edit Scheduled Post: {{ $plan->title }}</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Modify social post details, platform queues, and schedules.</p>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <span class="card-title">Modify Queue Record</span>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.live_data.update', $plan->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="platform" class="form-label">Target Platform</label>
                <select name="platform" id="platform" class="form-control" required>
                    <option value="facebook" {{ old('platform', $plan->platform) == 'facebook' ? 'selected' : '' }}>Facebook</option>
                    <option value="twitter" {{ old('platform', $plan->platform) == 'twitter' ? 'selected' : '' }}>Twitter / X</option>
                    <option value="linkedin" {{ old('platform', $plan->platform) == 'linkedin' ? 'selected' : '' }}>LinkedIn</option>
                </select>
                @error('platform')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="title" class="form-label">Post Title / Campaign</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Summer Promo Facebook campaign" value="{{ old('title', $plan->title) }}" required>
                @error('title')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="post_content" class="form-label">Post Content Body</label>
                <textarea name="post_content" id="post_content" class="form-control" rows="5" placeholder="Write caption copy, hashtags, etc..." required>{{ old('post_content', $plan->post_content) }}</textarea>
                @error('post_content')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="media_url" class="form-label">Media URL Asset Link (Optional)</label>
                <input type="text" name="media_url" id="media_url" class="form-control" placeholder="e.g. https://images.unsplash.com/..." value="{{ old('media_url', $plan->media_url) }}">
                @error('media_url')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="scheduled_at" class="form-label">Scheduled Date & Time (Optional)</label>
                <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control" value="{{ old('scheduled_at', $plan->scheduled_at ? $plan->scheduled_at->format('Y-m-d\TH:i') : '') }}">
                <small class="form-text">Leave blank to keep as manual draft.</small>
                @error('scheduled_at')
                    <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Inject Custom Dynamic Metadata Fields -->
            @include('admin.partials.dynamic_fields', ['module' => 'live_data_plans', 'model' => $plan])

            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px;">
                <a href="{{ route('admin.live_data.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Update Post
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

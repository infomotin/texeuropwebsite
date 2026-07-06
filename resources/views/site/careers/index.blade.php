@extends('layouts/site')

@section('title', __('careers_page.title'))

@section('content')
<!-- Page Banner Header -->
<div style="background-color: var(--dark); color: #ffffff; padding: 60px 0; border-bottom: 3px solid var(--primary);">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 700; margin-bottom: 10px;">{{ __('careers_page.heading') }}</h1>
        <div style="font-size: 13px; color: var(--text-muted);">
            <a href="/" style="color: #fff; text-decoration: underline;">{{ __('breadcrumb.home') }}</a> / <span style="color: var(--primary);">{{ __('careers_page.heading') }}</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width: 900px;">
        <div class="section-header">
            <h2 class="section-title">{{ __('careers_page.section_heading') }}</h2>
            <p class="section-subtitle">{{ __('careers_page.section_subtitle') }}</p>
        </div>

        @if($jobs->isEmpty())
            <div style="text-align: center; padding: 60px 0; background-color: var(--light-bg); border-radius: 8px; border: 1px solid var(--border);">
                <i class="fa-solid fa-briefcase" style="font-size: 48px; color: var(--text-muted); margin-bottom: 15px; display: block;"></i>
                <h3 style="color: var(--dark); font-weight: 600;">{{ __('careers_page.no_openings_heading') }}</h3>
                <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">{{ __('careers_page.no_openings_text') }}</p>
            </div>
        @else
            <div class="circular-list">
                @foreach($jobs as $job)
                    <div class="circular-card">
                        <div class="circular-info">
                            <h3>{{ $job->title }}</h3>
                            <div class="circular-meta">
                                @if(!empty($job->custom_fields['department']))
                                    <span><i class="fa-solid fa-network-wired"></i> {{ $job->custom_fields['department'] }}</span>
                                @endif
                                @if($job->salary_range)
                                    <span><i class="fa-solid fa-wallet"></i> {{ $job->salary_range }}</span>
                                @endif
                                @if($job->deadline)
                                    <span><i class="fa-solid fa-calendar-xmark"></i> {{ __('careers_page.deadline') }}: {{ $job->deadline->format('M d, Y') }}</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('site.careers.show', $job->id) }}" class="btn btn-primary">
                                {{ __('careers_page.apply_now') }} <i class="fa-solid fa-circle-arrow-right" style="margin-left: 8px;"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection

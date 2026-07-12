@extends('layouts/site')

@section('title', __t('careers_page.title', 'Careers at TexEurop'))

@section('content')
<!-- Page Banner Header -->
<div style="background-color: var(--dark); color: #ffffff; padding: 60px 0; border-bottom: 3px solid var(--primary);">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 700; margin-bottom: 10px;">{{ __t('careers_page.heading', 'Careers & Openings') }}</h1>
        <div style="font-size: 13px; color: var(--text-muted);">
            <a href="/" style="color: #fff; text-decoration: underline;">{{ __t('breadcrumb.home', 'Home') }}</a> / <span style="color: var(--primary);">{{ __t('careers_page.heading', 'Careers & Openings') }}</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width: 900px;">
        <div class="section-header">
            <h2 class="section-title">{{ __t('careers_page.section_heading', 'Join Our Production Team') }}</h2>
            <p class="section-subtitle">{{ __t('careers_page.section_subtitle', 'Fostering smart manufacturing environments, complete medical benefits, and progressive career growth paths.') }}</p>
        </div>

        @if($jobs->isEmpty())
            <div style="text-align: center; padding: 60px 0; background-color: var(--light-bg); border-radius: 8px; border: 1px solid var(--border);">
                <i class="fa-solid fa-briefcase" style="font-size: 48px; color: var(--text-muted); margin-bottom: 15px; display: block;"></i>
                <h3 style="color: var(--dark); font-weight: 600;">{{ __t('careers_page.no_openings_heading', 'No Openings Currently') }}</h3>
                <p style="color: var(--text-muted); font-size: 14px; margin-top: 5px;">{{ __t('careers_page.no_openings_text', 'We don\'t have active circulars right now. Check back soon or send general inquiries.') }}</p>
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
                                    <span><i class="fa-solid fa-calendar-xmark"></i> {{ __t('careers_page.deadline', 'Deadline') }}: {{ $job->deadline->format('M d, Y') }}</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('site.careers.show', $job->id) }}" class="btn btn-primary">
                                {{ __t('careers_page.apply_now', 'Apply Now') }} <i class="fa-solid fa-circle-arrow-right" style="margin-left: 8px;"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection

@extends('layouts/site')

@section('title', $job->title)

@section('content')
<!-- Page Banner Header -->
<div style="background-color: var(--dark); color: #ffffff; padding: 60px 0; border-bottom: 3px solid var(--primary);">
    <div class="container">
        <h1 style="font-size: 38px; font-weight: 700; margin-bottom: 10px;">{{ $job->title }}</h1>
        <div style="font-size: 13px; color: var(--text-muted);">
            <a href="/" style="color: #fff; text-decoration: underline;">{{ __t('breadcrumb.home', 'Home') }}</a> / <a href="/careers" style="color: #fff; text-decoration: underline;">{{ __t('nav.careers', 'Careers') }}</a> / <span style="color: var(--primary);">{{ __t('careers_page.apply', 'Apply') }}</span>
        </div>
    </div>
</div>

<section class="section">
    <div class="container" style="max-width: 1000px;">
        <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 50px;">
            <!-- Left Column: Job details -->
            <div>
                <div style="background-color: var(--light-bg); border-radius: 8px; padding: 30px; border: 1px solid var(--border); margin-bottom: 30px;">
                    <h3 style="font-size: 22px; font-weight: 700; color: var(--dark); margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">
                        {{ __t('careers_page.job_details', 'Job Details') }}
                    </h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; font-size: 14px;">
                        @if(!empty($job->custom_fields['department']))
                            <div>
                                <strong style="color: var(--text-muted);">{{ __t('careers_page.department', 'Department') }}:</strong>
                                <div style="font-weight: 600; color: var(--dark); margin-top: 3px;"><i class="fa-solid fa-network-wired" style="color: var(--primary);"></i> {{ $job->custom_fields['department'] }}</div>
                            </div>
                        @endif
                        @if($job->salary_range)
                            <div>
                                <strong style="color: var(--text-muted);">{{ __t('careers_page.salary_range', 'Salary Range') }}:</strong>
                                <div style="font-weight: 600; color: var(--dark); margin-top: 3px;"><i class="fa-solid fa-wallet" style="color: var(--primary);"></i> {{ $job->salary_range }}</div>
                            </div>
                        @endif
                        @if($job->deadline)
                            <div>
                                <strong style="color: var(--text-muted);">{{ __t('careers_page.application_deadline', 'Application Deadline') }}:</strong>
                                <div style="font-weight: 600; color: var(--dark); margin-top: 3px;"><i class="fa-solid fa-calendar-xmark" style="color: var(--primary);"></i> {{ $job->deadline->format('d M, Y') }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                <div style="margin-bottom: 40px;">
                    <h3 style="font-size: 22px; font-weight: 700; color: var(--dark); margin-bottom: 15px;">{{ __t('careers_page.position_desc', 'Position Description') }}</h3>
                    <div style="white-space: pre-line; font-size: 15px; color: var(--text-main); margin-bottom: 30px;">{!! $job->description !!}</div>
                </div>

                @if($job->requirements)
                    <div style="margin-bottom: 40px;">
                        <h3 style="font-size: 22px; font-weight: 700; color: var(--dark); margin-bottom: 15px;">{{ __t('careers_page.candidate_reqs', 'Candidate Requirements') }}</h3>
                        <div style="white-space: pre-line; font-size: 15px; color: var(--text-main);">{!! $job->requirements !!}</div>
                    </div>
                @endif
            </div>

            <!-- Right Column: Apply Form -->
            <div class="card" style="border-top: 3px solid var(--primary); padding: 30px; height: fit-content; background: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border-radius: 8px; border: 1px solid var(--border);">
                <h3 style="font-size: 22px; font-weight: 700; color: var(--dark); margin-bottom: 25px;">{{ __t('careers_page.apply_title', 'Apply for Job') }}</h3>
                
                <form action="{{ route('site.careers.apply', $job->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="form-group">
                        <label for="applicant_name" class="form-label">{{ __t('careers_page.name_label', 'Full Name') }} <span style="color: var(--primary);">*</span></label>
                        <input type="text" id="applicant_name" name="applicant_name" class="form-control" placeholder="John Doe" value="{{ old('applicant_name') }}" required>
                        @error('applicant_name')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="applicant_email" class="form-label">{{ __t('careers_page.email_label', 'Email Address') }} <span style="color: var(--primary);">*</span></label>
                        <input type="email" id="applicant_email" name="applicant_email" class="form-control" placeholder="john@example.com" value="{{ old('applicant_email') }}" required>
                        @error('applicant_email')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="resume_file" class="form-label">{{ __t('careers_page.resume_label', 'CV / Resume File') }} <span style="color: var(--primary);">*</span></label>
                        <input type="file" id="resume_file" name="resume_file" class="form-control" accept=".pdf,.doc,.docx" required>
                        <small class="form-text" style="color: var(--text-muted); display: block; margin-top: 5px;">{{ __t('careers_page.resume_hint', 'Accepts: PDF, DOC, DOCX formats (Max 10MB).') }}</small>
                        @error('resume_file')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="cover_letter" class="form-label">{{ __t('careers_page.cover_label', 'Cover Letter (Optional)') }}</label>
                        <textarea id="cover_letter" name="cover_letter" class="form-control" rows="5" placeholder="{{ __t('careers_page.cover_placeholder', 'Tell us why you are a great fit for this position...') }}">{{ old('cover_letter') }}</textarea>
                        @error('cover_letter')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 45px; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-file-arrow-up" style="margin-right: 8px;"></i> {{ __t('careers_page.submit_btn', 'Submit Application') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection

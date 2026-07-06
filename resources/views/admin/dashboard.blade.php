@extends('layouts/admin')

@section('title', 'Dashboard Overview')

@section('content')
<!-- Dashboard Welcome Header -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Control Panel Overview</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Welcome back, {{ Auth::user()->name }}. Here is what is happening across the TexEurop portal today.</p>
    </div>
    <div style="display: flex; gap: 10px;">
        @if(Auth::user()->hasPermission('create-posts'))
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> New Post
            </a>
        @endif
        @if(Auth::user()->hasPermission('create-pages'))
            <a href="{{ route('admin.pages.create') }}" class="btn btn-secondary">
                <i class="fa-solid fa-compass-drafting"></i> New Page
            </a>
        @endif
    </div>
</div>

<!-- Widget Grid -->
<div class="dashboard-grid">
    <!-- Card 1: Posts -->
    <div class="widget-card">
        <div class="widget-details">
            <h3>{{ $stats['posts'] }}</h3>
            <p>Total Posts</p>
        </div>
        <div class="widget-icon">
            <i class="fa-solid fa-file-pen"></i>
        </div>
    </div>

    <!-- Card 2: Submissions -->
    <div class="widget-card blue">
        <div class="widget-details">
            <h3>{{ $stats['submissions'] }}</h3>
            <p>Unread Submissions</p>
        </div>
        <div class="widget-icon">
            <i class="fa-solid fa-inbox"></i>
        </div>
    </div>

    <!-- Card 3: Resumes -->
    <div class="widget-card warning">
        <div class="widget-details">
            <h3>{{ $stats['resumes'] }}</h3>
            <p>Received CVs</p>
        </div>
        <div class="widget-icon">
            <i class="fa-regular fa-file-pdf"></i>
        </div>
    </div>

    <!-- Card 4: Subscribers -->
    <div class="widget-card danger">
        <div class="widget-details">
            <h3>{{ $stats['subscribers'] }}</h3>
            <p>Subscribers</p>
        </div>
        <div class="widget-icon">
            <i class="fa-regular fa-envelope"></i>
        </div>
    </div>
</div>

<!-- Extra Stats Secondary Grid -->
<div class="dashboard-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-bottom: 30px;">
    <div class="widget-card" style="padding: 15px; border-bottom: 2px solid var(--primary);">
        <div style="display: flex; align-items: center; gap: 15px;">
            <i class="fa-solid fa-bullhorn" style="font-size: 24px; color: var(--primary);"></i>
            <div>
                <h4 style="font-size: 18px; color: #fff;">{{ $stats['notices'] }}</h4>
                <p style="font-size: 12px; color: var(--text-muted);">Active Notices</p>
            </div>
        </div>
    </div>
    <div class="widget-card blue" style="padding: 15px; border-bottom: 2px solid var(--secondary);">
        <div style="display: flex; align-items: center; gap: 15px;">
            <i class="fa-solid fa-briefcase" style="font-size: 24px; color: var(--secondary);"></i>
            <div>
                <h4 style="font-size: 18px; color: #fff;">{{ $stats['jobs'] }}</h4>
                <p style="font-size: 12px; color: var(--text-muted);">Active Job Openings</p>
            </div>
        </div>
    </div>
    <div class="widget-card warning" style="padding: 15px; border-bottom: 2px solid var(--warning);">
        <div style="display: flex; align-items: center; gap: 15px;">
            <i class="fa-solid fa-share-nodes" style="font-size: 24px; color: var(--warning);"></i>
            <div>
                <h4 style="font-size: 18px; color: #fff;">{{ $stats['social_plans'] }}</h4>
                <p style="font-size: 12px; color: var(--text-muted);">Scheduled Posts</p>
            </div>
        </div>
    </div>
    <div class="widget-card danger" style="padding: 15px; border-bottom: 2px solid var(--danger);">
        <div style="display: flex; align-items: center; gap: 15px;">
            <i class="fa-solid fa-ban" style="font-size: 24px; color: var(--danger);"></i>
            <div>
                <h4 style="font-size: 18px; color: #fff;">{{ $stats['bans'] }}</h4>
                <p style="font-size: 12px; color: var(--text-muted);">Active Bans</p>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Logs Grid -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 30px;">
    <!-- Recent Submissions -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-inbox" style="color: var(--secondary);"></i> Recent Contact Form Inquiries</span>
            @if(Auth::user()->hasPermission('view-contact_submissions'))
                <a href="{{ route('admin.crud.index', 'contact_submissions') }}" class="btn btn-secondary btn-sm">View All</a>
            @endif
        </div>
        <div class="card-body">
            @if($recentSubmissions->isEmpty())
                <p style="color: var(--text-muted); font-size: 13px;">No inquiry submissions received yet.</p>
            @else
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Subject</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSubmissions as $sub)
                            <tr>
                                <td>
                                    <div style="font-weight: 500;">{{ $sub->name }}</div>
                                    <div style="font-size: 11px; color: var(--text-muted);">{{ $sub->email }}</div>
                                </td>
                                <td>{{ Str::limit($sub->subject, 30) }}</td>
                                <td>
                                    <span class="badge {{ $sub->status == 'unread' ? 'badge-danger' : 'badge-success' }}">
                                        {{ $sub->status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Job Applications -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-regular fa-file-pdf" style="color: var(--warning);"></i> Recent Job Applications</span>
            @if(Auth::user()->hasPermission('view-resumes'))
                <a href="{{ route('admin.resumes.index') }}" class="btn btn-warning btn-sm">View All</a>
            @endif
        </div>
        <div class="card-body">
            @if($recentResumes->isEmpty())
                <p style="color: var(--text-muted); font-size: 13px;">No job circular resumes received yet.</p>
            @else
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Applicant</th>
                                <th>Circular</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentResumes as $res)
                            <tr>
                                <td>
                                    <div style="font-weight: 500;">{{ $res->applicant_name }}</div>
                                    <div style="font-size: 11px; color: var(--text-muted);">{{ $res->applicant_email }}</div>
                                </td>
                                <td>{{ $res->jobCircular ? Str::limit($res->jobCircular->title, 25) : 'General Application' }}</td>
                                <td>
                                    <span class="badge {{ $res->status == 'pending' ? 'badge-warning' : ($res->status == 'hired' ? 'badge-success' : 'badge-danger') }}">
                                        {{ $res->status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Scheduled Social Posts -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-share-nodes" style="color: var(--primary);"></i> Scheduled Social Media Content Plan</span>
        @if(Auth::user()->hasPermission('view-live_data_plans'))
            <a href="{{ route('admin.live_data.index') }}" class="btn btn-primary btn-sm">View Calendar</a>
        @endif
    </div>
    <div class="card-body">
        @if($upcomingSocialPlans->isEmpty())
            <p style="color: var(--text-muted); font-size: 13px;">No social content planned yet. Schedule one in the Social Planner module.</p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Platform</th>
                            <th>Campaign/Title</th>
                            <th>Content Snippet</th>
                            <th>Scheduled Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($upcomingSocialPlans as $plan)
                        <tr>
                            <td>
                                <span style="text-transform: uppercase; font-weight: 600; color: var(--secondary);">
                                    @if($plan->platform == 'facebook')
                                        <i class="fa-brands fa-facebook"></i> Facebook
                                    @elseif($plan->platform == 'twitter')
                                        <i class="fa-brands fa-x-twitter"></i> X / Twitter
                                    @else
                                        <i class="fa-brands fa-linkedin"></i> LinkedIn
                                    @endif
                                </span>
                            </td>
                            <td><strong>{{ $plan->title }}</strong></td>
                            <td>{{ Str::limit($plan->post_content, 60) }}</td>
                            <td>{{ $plan->scheduled_at->format('M d, Y - h:i A') }}</td>
                            <td>
                                <span class="badge badge-info">{{ $plan->status }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts/admin')

@section('title', 'Social Post Planner')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">Social Media Planner</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Plan, schedule, and test API integrations for Facebook, Twitter, and LinkedIn.</p>
    </div>
    @if(Auth::user()->hasPermission('create-live_data_plans'))
        <a href="{{ route('admin.live_data.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-calendar-plus"></i> Schedule Social Post
        </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Content Pipeline</span>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($plans->isEmpty())
            <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No scheduled social posts found. Click "Schedule Social Post" to start.</p>
        @else
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Platform</th>
                            <th>Campaign Title</th>
                            <th>Post Content</th>
                            <th>Scheduled Time</th>
                            <th>Status</th>
                            <th>API Logs</th>
                            <th style="width: 250px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($plans as $plan)
                        <tr>
                            <td>
                                <span style="text-transform: uppercase; font-weight: 600;">
                                    @if($plan->platform == 'facebook')
                                        <i class="fa-brands fa-facebook" style="color: var(--secondary);"></i> Facebook
                                    @elseif($plan->platform == 'twitter')
                                        <i class="fa-brands fa-x-twitter" style="color: #ffffff;"></i> Twitter
                                    @else
                                        <i class="fa-brands fa-linkedin" style="color: var(--primary);"></i> LinkedIn
                                    @endif
                                </span>
                            </td>
                            <td><strong>{{ $plan->title }}</strong></td>
                            <td>
                                {{ Str::limit($plan->post_content, 50) }}
                                @if($plan->media_url)
                                    <div style="font-size: 11px; margin-top: 3px;"><a href="{{ $plan->media_url }}" target="_blank" style="color: var(--primary); text-decoration: underline;"><i class="fa-solid fa-link"></i> Attached Media</a></div>
                                @endif
                            </td>
                            <td>{{ $plan->scheduled_at ? $plan->scheduled_at->format('M d, Y - h:i A') : 'Manual trigger' }}</td>
                            <td>
                                <span class="badge {{ $plan->status == 'posted' ? 'badge-success' : ($plan->status == 'failed' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $plan->status }}
                                </span>
                            </td>
                            <td>
                                @if($plan->response_log)
                                    <button class="btn btn-secondary btn-sm" style="font-size: 10px; padding: 2px 6px;" onclick="showLogModal({{ $plan->id }})">
                                        <i class="fa-solid fa-code"></i> View Response
                                    </button>
                                    <div id="log_data_{{ $plan->id }}" style="display: none;">{{ $plan->response_log }}</div>
                                @else
                                    <span style="color: var(--text-muted); font-size: 11px;">No logs</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 8px;">
                                    <!-- Trigger Post Now -->
                                    @if($plan->status == 'planned' && Auth::user()->hasPermission('execute-live_data_plans'))
                                        <form action="{{ route('admin.live_data.execute', $plan->id) }}" method="POST" style="margin-bottom: 0;">
                                            @csrf
                                            <button type="submit" class="btn btn-primary btn-sm" style="padding: 4px 8px; font-size: 11px;">
                                                <i class="fa-solid fa-paper-plane"></i> Publish Now
                                            </button>
                                        </form>
                                    @endif

                                    @if(Auth::user()->hasPermission('edit-live_data_plans'))
                                        <a href="{{ route('admin.live_data.edit', $plan->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endif

                                    @if(Auth::user()->hasPermission('delete-live_data_plans'))
                                        <form action="{{ route('admin.live_data.destroy', $plan->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this content plan?');" style="margin-bottom: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px;">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="padding: 20px; border-top: 1px solid var(--border-color);">
                <x-admin-pagination :paginator="$plans" />
            </div>
        @endif
    </div>
</div>

<!-- Modal for JSON Response Logs -->
<div id="log-modal" class="modal-overlay">
    <div class="modal-content" style="max-width: 600px;">
        <div class="card" style="margin-bottom: 0; border: none;">
            <div class="card-header">
                <span class="card-title"><i class="fa-solid fa-square-poll-horizontal"></i> Platform API Response Log</span>
                <button type="button" class="btn btn-danger btn-sm" onclick="closeLogModal()" style="padding: 4px 8px;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="card-body">
                <pre id="modal-log-body" style="background-color: var(--bg-darker); padding: 15px; border-radius: 4px; border: 1px solid var(--border-color); color: var(--primary); font-family: monospace; overflow-x: auto; font-size: 13px;"></pre>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function showLogModal(id) {
        const rawLog = document.getElementById('log_data_' + id).innerText;
        const modal = document.getElementById('log-modal');
        const pre = document.getElementById('modal-log-body');
        
        try {
            // Attempt to pretty format JSON
            const parsed = JSON.parse(rawLog);
            pre.innerText = JSON.stringify(parsed, null, 4);
        } catch(e) {
            pre.innerText = rawLog;
        }

        modal.classList.add('active');
    }

    function closeLogModal() {
        document.getElementById('log-modal').classList.remove('active');
    }

    // Close on overlay click
    document.getElementById('log-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLogModal();
        }
    });
</script>
@endsection

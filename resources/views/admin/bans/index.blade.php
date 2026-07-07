@extends('layouts/admin')

@section('title', 'Ban Manager')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Ban & Content Suspension Manager</h2>
    <p style="color: var(--text-muted); font-size: 14px;">Administrate active locks, restrict users, or take down inappropriate posts or pages.</p>
</div>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 30px;">
    <!-- Left Column: Create suspension -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Apply Suspension</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.bans.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="ban_type" class="form-label">Suspension Type</label>
                    <select name="type" id="ban_type" class="form-control" required>
                        <option value="user">User Account</option>
                        <option value="post">Blog Post Content</option>
                        <option value="page">Page Content</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="identifier" class="form-label" id="identifier_label">User Email Address</label>
                    <input type="text" name="identifier" id="identifier" class="form-control" placeholder="e.g. editor@texeurop.com" required>
                    <small class="form-text" id="identifier_help">Specify the exact email of the user account to suspend.</small>
                    @error('identifier')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="reason" class="form-label">Reason for Ban</label>
                    <textarea name="reason" id="reason" class="form-control" rows="4" placeholder="Enter infraction details..." required>{{ old('reason') }}</textarea>
                    @error('reason')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="expires_at" class="form-label">Expiry Date (Optional)</label>
                    <input type="datetime-local" name="expires_at" id="expires_at" class="form-control" value="{{ old('expires_at') }}">
                    <small class="form-text">Leave blank for permanent suspension.</small>
                    @error('expires_at')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-danger" style="width: 100%;">
                    <i class="fa-solid fa-ban"></i> Apply Suspension
                </button>
            </form>
        </div>
    </div>

    <!-- Right Column: Banned list -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Suspension Records</span>
        </div>
        <div class="card-body" style="padding: 0;">
            @if($bans->isEmpty())
                <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No active suspensions found.</p>
            @else
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Target Type</th>
                                <th>Target ID / Detail</th>
                                <th>Reason</th>
                                <th>Applied By</th>
                                <th>Expires</th>
                                <th>Status</th>
                                <th style="width: 120px; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bans as $ban)
                            <tr>
                                <td>
                                    @if(str_contains($ban->banable_type, 'User'))
                                        <span class="badge badge-danger"><i class="fa-solid fa-user"></i> User</span>
                                    @elseif(str_contains($ban->banable_type, 'Post'))
                                        <span class="badge badge-info"><i class="fa-solid fa-file-pen"></i> Post</span>
                                    @else
                                        <span class="badge badge-warning"><i class="fa-solid fa-compass-drafting"></i> Page</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        // Attempt to load the relationship to display name
                                        $target = $ban->banable;
                                        $display = 'Unknown (Deleted)';
                                        if ($target) {
                                            if ($target instanceof \App\Models\User) {
                                                $display = $target->name . ' (' . $target->email . ')';
                                            } else {
                                                $display = $target->title . ' (ID: ' . $target->id . ')';
                                            }
                                        }
                                    @endphp
                                    <strong>{{ $display }}</strong>
                                </td>
                                <td>{{ Str::limit($ban->reason, 40) }}</td>
                                <td>{{ $ban->bannedBy ? $ban->bannedBy->name : 'System' }}</td>
                                <td>
                                    @if($ban->expires_at)
                                        {{ $ban->expires_at->format('M d, Y H:i') }}
                                        @if($ban->expires_at->isPast() && $ban->status == 'active')
                                            <span style="color: var(--text-muted); font-size: 10px; display: block;">(Expired)</span>
                                        @endif
                                    @else
                                        <span style="color: var(--danger);">Permanent</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $isActive = $ban->status == 'active' && (!$ban->expires_at || $ban->expires_at->isFuture());
                                    @endphp
                                    <span class="badge {{ $isActive ? 'badge-danger' : 'badge-success' }}">
                                        {{ $isActive ? 'Active' : 'Revoked/Expired' }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    @if($isActive && Auth::user()->hasPermission('revoke-bans'))
                                        <form action="{{ route('admin.bans.revoke', $ban->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to revoke this suspension?');">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-sm" style="padding: 4px 8px;">
                                                <i class="fa-solid fa-unlock"></i> Revoke
                                            </button>
                                        </form>
                                    @else
                                        <span style="color: var(--text-muted); font-size: 12px;">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="padding: 20px; border-top: 1px solid var(--border-color);">
                    <x-admin-pagination :paginator="$bans" />
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('ban_type');
        const label = document.getElementById('identifier_label');
        const help = document.getElementById('identifier_help');
        const input = document.getElementById('identifier');

        function updateLabels() {
            const val = typeSelect.value;
            if (val === 'user') {
                label.innerText = 'User Email Address';
                help.innerText = 'Specify the exact email of the user account to suspend.';
                input.placeholder = 'e.g. editor@texeurop.com';
            } else if (val === 'post') {
                label.innerText = 'Blog Post Slug';
                help.innerText = 'Specify the URL slug of the post to suspend.';
                input.placeholder = 'e.g. innovations-in-textile-manufacturing-2026';
            } else if (val === 'page') {
                label.innerText = 'Page Slug';
                help.innerText = 'Specify the URL slug of the page to suspend.';
                input.placeholder = 'e.g. about';
            }
        }

        typeSelect.addEventListener('change', updateLabels);
    });
</script>
@endsection

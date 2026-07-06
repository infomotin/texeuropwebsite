@extends('layouts/admin')

@section('title', 'Ban Manager')

@section('content')
<div style="margin-bottom: 30px;">
    <h2 style="font-weight: 600; color: #ffffff;">Ban & Suspension Manager</h2>
    <p style="color: var(--text-muted); font-size: 14px;">
        Restrict user accounts and hide inappropriate content (posts, pages) from the public site.
        Banned users cannot log in; banned content is hidden from visitors.
    </p>
</div>

<div style="display: grid; grid-template-columns: 400px 1fr; gap: 30px;">
    <!-- Left Column: Create suspension -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-ban"></i> Apply New Suspension</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.bans.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="ban_type" class="form-label">Target Type</label>
                    <select name="type" id="ban_type" class="form-control" required>
                        <option value="user" {{ old('type', $prefillType ?? '') === 'user' ? 'selected' : '' }}>User Account (by email)</option>
                        <option value="post" {{ old('type', $prefillType ?? '') === 'post' ? 'selected' : '' }}>Blog Post (by slug)</option>
                        <option value="page" {{ old('type', $prefillType ?? '') === 'page' ? 'selected' : '' }}>Page (by slug)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="identifier" class="form-label" id="identifier_label">User Email</label>
                    <input type="text" name="identifier" id="identifier" class="form-control" list="entity-list" placeholder="Start typing to search..." value="{{ old('identifier', $prefillIdentifier ?? '') }}" autocomplete="off" required>
                    <datalist id="entity-list">
                        @foreach($users as $user)
                            <option value="{{ $user->email }}" data-label="User: {{ $user->name }}">
                        @endforeach
                        @foreach($posts as $post)
                            <option value="{{ $post->slug }}" data-label="Post: {{ $post->title }}">
                        @endforeach
                        @foreach($pages as $page)
                            <option value="{{ $page->slug }}" data-label="Page: {{ $page->title }}">
                        @endforeach
                    </datalist>
                    <small class="form-text" id="identifier_help">Pick from the dropdown suggestions or type the exact value.</small>
                    @error('identifier')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="reason" class="form-label">Reason for Suspension</label>
                    <textarea name="reason" id="reason" class="form-control" rows="4" placeholder="Describe why this entity is being suspended..." required>{{ old('reason') }}</textarea>
                    @error('reason')
                        <div style="color: var(--danger); font-size: 11px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="expires_at" class="form-label">Expires (optional — leave blank for permanent)</label>
                    <input type="datetime-local" name="expires_at" id="expires_at" class="form-control" value="{{ old('expires_at') }}">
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

    <!-- Right Column: Records -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fa-solid fa-list"></i> Suspension Records</span>
        </div>
        <div class="card-body" style="padding: 0;">
            <!-- Filter bar -->
            <div style="padding: 10px 20px; border-bottom: 1px solid var(--border-color); background: var(--bg-card);">
                <form method="GET" action="{{ route('admin.bans.index') }}" style="display: flex; gap: 10px; align-items: center;">
                    <select name="type" class="form-control" style="width: auto; min-width: 120px; padding: 4px 8px; font-size: 12px;">
                        <option value="">All Types</option>
                        <option value="user" {{ request('type') === 'user' ? 'selected' : '' }}>Users</option>
                        <option value="post" {{ request('type') === 'post' ? 'selected' : '' }}>Posts</option>
                        <option value="page" {{ request('type') === 'page' ? 'selected' : '' }}>Pages</option>
                    </select>
                    <select name="status" class="form-control" style="width: auto; min-width: 120px; padding: 4px 8px; font-size: 12px;">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="revoked" {{ request('status') === 'revoked' ? 'selected' : '' }}>Revoked</option>
                        <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm" style="padding: 4px 12px; font-size: 12px;">Filter</button>
                    <a href="{{ route('admin.bans.index') }}" class="btn btn-secondary btn-sm" style="background-color: var(--border-color); padding: 4px 12px; font-size: 12px;">Clear</a>
                </form>
            </div>

            @if($bans->isEmpty())
                <p style="color: var(--text-muted); font-size: 14px; padding: 30px; text-align: center;">No suspension records found.</p>
            @else
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Target</th>
                                <th>Detail</th>
                                <th>Reason</th>
                                <th>Applied By</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th style="width: 140px; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bans as $ban)
                            @php
                                $target = $ban->banable;
                                $isActive = $ban->status == 'active' && (!$ban->expires_at || $ban->expires_at->isFuture());
                                $typeLabel = '';
                                $typeIcon = '';
                                $frontendLink = null;
                                $adminLink = null;
                                if ($target instanceof \App\Models\User) {
                                    $typeLabel = 'User';
                                    $typeIcon = 'fa-solid fa-user';
                                    $display = $target->name . ' (' . $target->email . ')';
                                    $adminLink = route('admin.users.edit', $target->id);
                                } elseif ($target instanceof \App\Models\Post) {
                                    $typeLabel = 'Post';
                                    $typeIcon = 'fa-solid fa-file-pen';
                                    $display = $target->title . ' (ID: ' . $target->id . ')';
                                    $frontendLink = route('site.posts.show', $target->slug);
                                    $adminLink = route('admin.posts.edit', $target->id);
                                } elseif ($target instanceof \App\Models\Page) {
                                    $typeLabel = 'Page';
                                    $typeIcon = 'fa-solid fa-compass-drafting';
                                    $display = $target->title . ' (ID: ' . $target->id . ')';
                                    $frontendLink = url('/' . $target->slug);
                                    $adminLink = route('admin.pages.edit', $target->id);
                                } else {
                                    $display = 'Unknown (deleted)';
                                }
                            @endphp
                            <tr>
                                <td>
                                    <span class="badge {{ $typeLabel === 'User' ? 'badge-danger' : ($typeLabel === 'Post' ? 'badge-info' : 'badge-warning') }}" style="font-size: 10px;">
                                        <i class="{{ $typeIcon }}"></i> {{ $typeLabel }}
                                    </span>
                                </td>
                                <td>
                                    <strong style="font-size: 13px;">{{ $display }}</strong>
                                    <div style="display: flex; gap: 8px; margin-top: 4px;">
                                        @if($adminLink)
                                            <a href="{{ $adminLink }}" class="btn btn-sm" style="padding: 1px 6px; font-size: 10px; background: transparent; border: 1px solid var(--border-color); color: var(--text-muted);" title="Edit in admin">
                                                <i class="fa-solid fa-pen-to-square"></i> Admin
                                            </a>
                                        @endif
                                        @if($frontendLink)
                                            <a href="{{ $frontendLink }}" target="_blank" class="btn btn-sm" style="padding: 1px 6px; font-size: 10px; background: transparent; border: 1px solid var(--border-color); color: var(--text-muted);" title="View on site">
                                                <i class="fa-solid fa-up-right-from-square"></i> Frontend
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td style="max-width: 160px;">
                                    <span title="{{ $ban->reason }}">{{ Str::limit($ban->reason, 35) }}</span>
                                </td>
                                <td style="font-size: 12px;">{{ $ban->bannedBy ? $ban->bannedBy->name : 'System' }}</td>
                                <td style="font-size: 12px;">
                                    @if($ban->expires_at)
                                        {{ $ban->expires_at->format('M d, Y H:i') }}
                                        @if($ban->expires_at->isPast())
                                            <span style="color: var(--text-muted); font-size: 10px; display: block;">(expired)</span>
                                        @else
                                            <span style="color: var(--warning); font-size: 10px; display: block;">
                                                {{ $ban->expires_at->diffForHumans() }}
                                            </span>
                                        @endif
                                    @else
                                        <span style="color: var(--danger); font-weight: 600;">Permanent</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $isActive ? 'badge-danger' : 'badge-success' }}" style="font-size: 10px;">
                                        {{ $isActive ? 'Active' : ($ban->status === 'revoked' ? 'Revoked' : 'Expired') }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    @if($isActive && Auth::user()->hasPermission('revoke-bans'))
                                        <form action="{{ route('admin.bans.revoke', $ban->id) }}" method="POST" onsubmit="return confirm('Revoke this suspension?');">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-sm" style="padding: 4px 8px;">
                                                <i class="fa-solid fa-unlock"></i> Revoke
                                            </button>
                                        </form>
                                    @else
                                        <span style="color: var(--text-muted); font-size: 11px;">—</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($bans->hasPages())
                    <div style="padding: 20px; border-top: 1px solid var(--border-color);">
                        {{ $bans->links() }}
                    </div>
                @endif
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
        const datalist = document.getElementById('entity-list');

        function updateLabels() {
            // Clear datalist and repopulate based on type
            while (datalist.firstChild) {
                datalist.removeChild(datalist.firstChild);
            }

            const val = typeSelect.value;
            if (val === 'user') {
                label.innerText = 'User Email';
                help.innerText = 'Start typing a name or email, then pick from suggestions.';
                input.placeholder = 'e.g. editor@texeurop.com';
                @foreach($users as $user)
                    var opt = document.createElement('option');
                    opt.value = '{{ $user->email }}';
                    opt.setAttribute('data-label', 'User: {{ $user->name }}');
                    datalist.appendChild(opt);
                @endforeach
            } else if (val === 'post') {
                label.innerText = 'Post Slug';
                help.innerText = 'Start typing a post title, then pick from suggestions.';
                input.placeholder = 'e.g. innovations-in-textile';
                @foreach($posts as $post)
                    var opt = document.createElement('option');
                    opt.value = '{{ $post->slug }}';
                    opt.setAttribute('data-label', 'Post: {{ $post->title }}');
                    datalist.appendChild(opt);
                @endforeach
            } else if (val === 'page') {
                label.innerText = 'Page Slug';
                help.innerText = 'Start typing a page title, then pick from suggestions.';
                input.placeholder = 'e.g. about-us';
                @foreach($pages as $page)
                    var opt = document.createElement('option');
                    opt.value = '{{ $page->slug }}';
                    opt.setAttribute('data-label', 'Page: {{ $page->title }}');
                    datalist.appendChild(opt);
                @endforeach
            }
        }

        typeSelect.addEventListener('change', updateLabels);
    });
</script>
@endsection

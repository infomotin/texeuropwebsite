@extends('layouts/admin')

@section('title', 'User Activity Log')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">
            <i class="fa-solid fa-clock-rotate-left" style="color: var(--primary);"></i> Activity Log
        </h2>
        <p style="color: var(--text-muted); font-size: 14px;">
            Tracking activity for <strong style="color: #fff;">{{ $user->name }}</strong> ({{ $user->email }})
        </p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="background-color: var(--border-color);">
        <i class="fa-solid fa-arrow-left"></i> Back to Users
    </a>
</div>

<!-- User Summary Card -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="display: flex; gap: 30px; align-items: center; flex-wrap: wrap;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 20px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div style="font-size: 16px; font-weight: 600; color: #fff;">{{ $user->name }}</div>
                <div style="font-size: 13px; color: var(--text-muted);">{{ $user->email }}</div>
            </div>
        </div>
        <div style="display: flex; gap: 25px; font-size: 13px;">
            <div>
                <span style="color: var(--text-muted);">Total Activities:</span>
                <strong style="color: #fff;">{{ $activities->total() }}</strong>
            </div>
            <div>
                <span style="color: var(--text-muted);">Roles:</span>
                @foreach($user->roles as $role)
                    <span class="badge badge-info" style="font-size: 10px;">{{ $role->display_name }}</span>
                @endforeach
            </div>
            <div>
                <span style="color: var(--text-muted);">Joined:</span>
                <strong style="color: #fff;">{{ $user->created_at->format('d M Y') }}</strong>
            </div>
        </div>
    </div>
</div>

<!-- Activity Timeline -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Activity Timeline</span>
    </div>
    <div class="card-body">
        @forelse($activities as $activity)
            <div style="display: flex; gap: 15px; padding: 15px 0; border-bottom: 1px solid var(--border-color);">
                <div style="flex-shrink: 0;">
                    @php
                        $iconMap = [
                            'login' => 'fa-right-to-bracket',
                            'logout' => 'fa-right-from-bracket',
                            'account_created' => 'fa-user-plus',
                            'profile_updated' => 'fa-user-pen',
                            'password_reset' => 'fa-key',
                            'role_changed' => 'fa-user-shield',
                            'create' => 'fa-plus',
                            'update' => 'fa-pen',
                            'delete' => 'fa-trash',
                        ];
                        $colorMap = [
                            'login' => 'var(--success)',
                            'logout' => 'var(--text-muted)',
                            'account_created' => 'var(--primary)',
                            'profile_updated' => 'var(--accent)',
                            'password_reset' => 'var(--danger)',
                            'role_changed' => '#f59e0b',
                        ];
                    @endphp
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(16,126,182,0.15); display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid {{ $iconMap[$activity->action] ?? 'fa-circle-info' }}" style="font-size: 14px; color: {{ $colorMap[$activity->action] ?? 'var(--accent)' }};"></i>
                    </div>
                </div>
                <div style="flex: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <strong style="color: #fff; font-size: 13px;">{{ ucfirst(str_replace('_', ' ', $activity->action)) }}</strong>
                            @if($activity->module)
                                <span style="font-size: 11px; color: var(--text-muted);"> in {{ ucfirst(str_replace('_', ' ', $activity->module)) }}</span>
                            @endif
                        </div>
                        <span style="font-size: 11px; color: var(--text-muted); white-space: nowrap;">
                            {{ $activity->created_at->format('d M Y, H:i') }}
                        </span>
                    </div>
                    @if($activity->description)
                        <p style="font-size: 12px; color: var(--text-muted); margin: 4px 0 0;">{{ $activity->description }}</p>
                    @endif
                    @if($activity->ip_address)
                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 4px;">
                            <i class="fa-solid fa-globe" style="margin-right: 3px;"></i> {{ $activity->ip_address }}
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fa-solid fa-clock-rotate-left" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                No activity recorded for this user yet.
            </div>
        @endforelse
    </div>
</div>

@if($activities->hasPages())
    <div style="margin-top: 20px; display: flex; justify-content: center;">
        <x-admin-pagination :paginator="$activities" />
    </div>
@endif
@endsection

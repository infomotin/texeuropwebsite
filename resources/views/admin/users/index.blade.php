@extends('layouts/admin')

@section('title', 'User Management')

@php
    use App\Models\BanLog;
@endphp

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">User Management</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Manage administrative users, assign roles, and control access privileges.</p>
    </div>
    @if(Auth::user()->hasPermission('create-users'))
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add New User
        </a>
    @endif
</div>

<!-- Search & Filter -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.users.index') }}" style="display: flex; gap: 12px; align-items: flex-end; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                <label class="form-label" style="font-size: 12px;">Search Users</label>
                <input type="text" name="search" class="form-control" placeholder="Name or email..." value="{{ request('search') }}">
            </div>
            <div class="form-group" style="min-width: 180px; margin-bottom: 0;">
                <label class="form-label" style="font-size: 12px;">Filter by Role</label>
                <select name="role" class="form-control">
                    <option value="">All Roles</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>{{ $role->display_name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="submit" class="btn btn-primary" style="padding: 8px 16px;">
                    <i class="fa-solid fa-magnifying-glass"></i> Search
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="background-color: var(--border-color); padding: 8px 16px;">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card">
    <div class="card-header">
        <span class="card-title">All Users ({{ $users->total() }})</span>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th style="width: 260px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 36px; height: 36px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 600; font-size: 14px;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong style="color: #fff;">{{ $user->name }}</strong>
                                    @if($user->id === Auth::id())
                                        <span style="font-size: 10px; color: var(--success); margin-left: 5px;">(You)</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @foreach($user->roles as $role)
                                <span class="badge badge-info" style="font-size: 10px; margin-right: 3px;">
                                    {{ $role->display_name }}
                                </span>
                            @endforeach
                        </td>
                        <td>
                            @php
                                $banLog = BanLog::where('banable_type', get_class($user))->where('banable_id', $user->id)->active()->first();
                                $banInfo = $banLog ? ['id' => $banLog->id, 'expires_at' => $banLog->expires_at, 'reason' => $banLog->reason] : null;
                            @endphp
                            @if($banInfo)
                                <span class="badge badge-danger" style="font-size: 10px;" title="{{ $banInfo['reason'] }}">
                                    <i class="fa-solid fa-ban"></i> Banned
                                </span>
                                @if($banInfo['expires_at'])
                                    <span style="font-size: 9px; color: var(--text-muted); display: block; margin-top: 2px;">
                                        until {{ $banInfo['expires_at']->format('d M Y') }}
                                    </span>
                                @else
                                    <span style="font-size: 9px; color: var(--danger); display: block; margin-top: 2px;">Permanent</span>
                                @endif
                            @elseif($user->email_verified_at)
                                <span class="badge badge-success" style="font-size: 10px;">Active</span>
                            @else
                                <span class="badge badge-warning" style="font-size: 10px;">Unverified</span>
                            @endif
                        </td>
                        <td style="font-size: 12px; color: var(--text-muted);">
                            {{ $user->created_at->format('d M Y') }}
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 6px; flex-wrap: wrap;">
                                @if(Auth::user()->hasPermission('edit-users'))
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px; font-size: 11px;">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                @endif
                                @if(Auth::user()->hasPermission('edit-users'))
                                    <a href="{{ route('admin.users.activities', $user->id) }}" class="btn btn-info btn-sm" style="padding: 4px 8px; font-size: 11px;">
                                        <i class="fa-solid fa-clock-rotate-left"></i> Activity
                                    </a>
                                @endif
                                @if(Auth::user()->hasPermission('edit-users'))
                                    <a href="{{ route('admin.users.reset-password', $user->id) }}" class="btn btn-secondary btn-sm" style="padding: 4px 8px; font-size: 11px; background-color: var(--border-color);">
                                        <i class="fa-solid fa-key"></i> Reset
                                    </a>
                                @endif
                                @if(Auth::user()->hasPermission('create-bans') && !$user->hasRole('super-admin') && $user->id !== Auth::id())
                                    @php
                                        $banLog2 = BanLog::where('banable_type', get_class($user))->where('banable_id', $user->id)->active()->first();
                                        $banInfo2 = $banLog2 ? ['id' => $banLog2->id] : null;
                                    @endphp
                                    @if($banInfo2)
                                        <a href="{{ route('admin.bans.index', ['prefill_type' => 'user', 'prefill_identifier' => $user->email]) }}" class="btn btn-success btn-sm" style="padding: 4px 8px; font-size: 11px;" title="Ban is active — click to manage">
                                            <i class="fa-solid fa-unlock"></i> Banned
                                        </a>
                                    @else
                                        <a href="{{ route('admin.bans.index', ['prefill_type' => 'user', 'prefill_identifier' => $user->email]) }}" class="btn btn-sm" style="padding: 4px 8px; font-size: 11px; background: transparent; border: 1px solid var(--border-color); color: var(--text-muted);" title="Ban this user">
                                            <i class="fa-solid fa-ban"></i> Ban
                                        </a>
                                    @endif
                                @endif
                                @if(Auth::user()->hasPermission('delete-users') && !$user->hasRole('super-admin') && $user->id !== Auth::id())
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" style="padding: 4px 8px; font-size: 11px;">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">
                            <i class="fa-solid fa-users-slash" style="font-size: 30px; display: block; margin-bottom: 10px;"></i>
                            No users found matching your criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if($users->hasPages())
    <div style="margin-top: 20px; display: flex; justify-content: center;">
        <x-admin-pagination :paginator="$users" />
    </div>
@endif
@endsection

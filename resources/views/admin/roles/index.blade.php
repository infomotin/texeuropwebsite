@extends('layouts/admin')

@section('title', 'Manage Roles')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <div>
        <h2 style="font-weight: 600; color: #ffffff;">User Roles & RBAC</h2>
        <p style="color: var(--text-muted); font-size: 14px;">Define administrative roles and configure access privileges for system modules.</p>
    </div>
    @if(Auth::user()->hasPermission('create-roles'))
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add New Role
        </a>
    @endif
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">System Roles</span>
    </div>
    <div class="card-body" style="padding: 0;">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Display Name</th>
                        <th>Role Identifier (Slug)</th>
                        <th>Description</th>
                        <th>Assigned Permissions</th>
                        <th style="width: 150px; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td>
                            <strong style="color: #fff;">{{ $role->display_name }}</strong>
                        </td>
                        <td><code>{{ $role->name }}</code></td>
                        <td>{{ $role->description ?: 'No description provided.' }}</td>
                        <td>
                            <span class="badge badge-info" style="font-size: 11px;">
                                {{ $role->permissions_count }} permission(s)
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                @if(Auth::user()->hasPermission('edit-roles'))
                                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-warning btn-sm" style="padding: 4px 8px;">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                @endif
                                @if(Auth::user()->hasPermission('delete-roles') && !in_array($role->name, ['super-admin', 'editor', 'moderator']))
                                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this role?');">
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
    </div>
</div>
@endsection

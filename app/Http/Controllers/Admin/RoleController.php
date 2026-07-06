<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of system roles.
     */
    public function index()
    {
        $roles = Role::withCount('permissions')->get();
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show form to create a new role.
     */
    public function create()
    {
        // Group permissions by their module for a clean visual grid in the view
        $permissions = Permission::all()->groupBy(function($item) {
            // e.g. "view-posts" -> split by dash, take last part
            $parts = explode('-', $item->name);
            return end($parts);
        });

        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Store new role and sync permissions.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name|regex:/^[a-z0-9-]+$/|max:50',
            'display_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ], [
            'name.regex' => 'The system name must contain only lowercase letters, numbers, and dashes.'
        ]);

        $role = Role::create($request->only(['name', 'display_name', 'description']));

        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role "' . $role->display_name . '" created successfully.');
    }

    /**
     * Show form to edit role.
     */
    public function edit(Role $role)
    {
        // Don't allow editing system-critical super-admin name/permissions if necessary
        // (Wait, we can allow editing details but maybe not key fields)
        
        $permissions = Permission::all()->groupBy(function($item) {
            $parts = explode('-', $item->name);
            return end($parts);
        });

        $activePermissions = $role->permissions()->pluck('permissions.id')->toArray();

        return view('admin.roles.edit', compact('role', 'permissions', 'activePermissions'));
    }

    /**
     * Update role.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'display_name' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update($request->only(['display_name', 'description']));

        // Protect Super Admin role from losing permissions accidentally
        if ($role->name === 'super-admin') {
            // Keep all permissions synced
            $role->permissions()->sync(Permission::pluck('id')->toArray());
        } else {
            $role->permissions()->sync($request->input('permissions', []));
        }

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role "' . $role->display_name . '" updated successfully.');
    }

    /**
     * Remove role.
     */
    public function destroy(Role $role)
    {
        if ($role->name === 'super-admin' || $role->name === 'editor' || $role->name === 'moderator') {
            return back()->with('error', 'Default system roles cannot be deleted.');
        }

        $role->permissions()->detach();
        $role->users()->detach();
        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}

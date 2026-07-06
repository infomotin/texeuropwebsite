<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display all users.
     */
    public function index(Request $request)
    {
        $query = User::with('roles');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('roles.name', $request->role);
            });
        }

        $users = $query->withCount('roles')->latest()->paginate(15);
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Show create user form.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store new user.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
        ]);

        $user->roles()->attach($request->roles);

        // Log the activity
        UserActivity::log(
            $user,
            'account_created',
            'users',
            'Account created by ' . auth()->user()->name,
            ['created_by' => auth()->id(), 'roles' => Role::whereIn('id', $request->roles)->pluck('name')->toArray()]
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'User "' . $user->name . '" created successfully.');
    }

    /**
     * Show edit user form.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        $activeRoles = $user->roles()->pluck('roles.id')->toArray();

        return view('admin.users.edit', compact('user', 'roles', 'activeRoles'));
    }

    /**
     * Update user details and roles.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Protect super-admin from losing role
        if ($user->hasRole('super-admin')) {
            // Keep super-admin role always attached
        } else {
            $user->roles()->sync($request->roles);
        }

        UserActivity::log(
            $user,
            'profile_updated',
            'users',
            'Profile updated by ' . auth()->user()->name,
            ['updated_by' => auth()->id()]
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'User "' . $user->name . '" updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        if ($user->hasRole('super-admin')) {
            return back()->with('error', 'The Super Administrator account cannot be deleted.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $userName = $user->name;
        $user->roles()->detach();
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User "' . $userName . '" deleted successfully.');
    }

    /**
     * Show user activity log.
     */
    public function activities(User $user)
    {
        $activities = UserActivity::where('user_id', $user->id)
            ->latest()
            ->paginate(20);

        return view('admin.users.activities', compact('user', 'activities'));
    }

    /**
     * Show password reset form for a user.
     */
    public function resetPasswordForm(User $user)
    {
        return view('admin.users.reset-password', compact('user'));
    }

    /**
     * Reset user's password (admin action).
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        UserActivity::log(
            $user,
            'password_reset',
            'users',
            'Password reset by ' . auth()->user()->name,
            ['reset_by' => auth()->id()]
        );

        return redirect()->route('admin.users.index')
            ->with('success', 'Password for "' . $user->name . '" has been reset successfully.');
    }
}

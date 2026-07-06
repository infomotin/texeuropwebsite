<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BanLog;
use App\Models\User;
use App\Models\Post;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BanController extends Controller
{
    /**
     * Display a listing of banned users and content.
     */
    public function index()
    {
        $bans = BanLog::with('bannedBy')->latest()->paginate(10);
        return view('admin.bans.index', compact('bans'));
    }

    /**
     * Store a newly created ban in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:user,post,page',
            'identifier' => 'required|string',
            'reason' => 'required|string|max:1000',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $type = $request->type;
        $identifier = trim($request->identifier);

        $banableType = '';
        $banableId = null;
        $displayName = '';

        if ($type === 'user') {
            $user = User::where('email', $identifier)->first();
            if (!$user) {
                return back()->with('error', 'User with email "' . $identifier . '" not found.')->withInput();
            }
            if ($user->hasRole('super-admin')) {
                return back()->with('error', 'Super administrators cannot be suspended.')->withInput();
            }
            $banableType = User::class;
            $banableId = $user->id;
            $displayName = $user->name . ' (' . $user->email . ')';
        } elseif ($type === 'post') {
            $post = Post::where('slug', $identifier)->first();
            if (!$post) {
                return back()->with('error', 'Post with slug "' . $identifier . '" not found.')->withInput();
            }
            $banableType = Post::class;
            $banableId = $post->id;
            $displayName = 'Post: ' . $post->title;
        } elseif ($type === 'page') {
            $page = Page::where('slug', $identifier)->first();
            if (!$page) {
                return back()->with('error', 'Page with slug "' . $identifier . '" not found.')->withInput();
            }
            $banableType = Page::class;
            $banableId = $page->id;
            $displayName = 'Page: ' . $page->title;
        }

        // Check if there is already an active ban for this entity
        $exists = BanLog::where('banable_type', $banableType)
            ->where('banable_id', $banableId)
            ->active()
            ->exists();

        if ($exists) {
            return back()->with('error', 'An active suspension already exists for this ' . $type . '.')->withInput();
        }

        BanLog::create([
            'banable_type' => $banableType,
            'banable_id' => $banableId,
            'reason' => $request->reason,
            'banned_by' => Auth::id(),
            'expires_at' => $request->expires_at,
            'status' => 'active',
        ]);

        return redirect()->route('admin.bans.index')
            ->with('success', 'Suspension successfully activated for: ' . $displayName);
    }

    /**
     * Revoke (expire) an active ban.
     */
    public function revoke($id)
    {
        $ban = BanLog::findOrFail($id);
        $ban->update([
            'status' => 'revoked',
        ]);

        return redirect()->route('admin.bans.index')
            ->with('success', 'Suspension successfully revoked.');
    }
}

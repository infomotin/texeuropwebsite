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
    public function index(Request $request)
    {
        $query = BanLog::with('bannedBy');

        // Filter by type
        if ($request->filled('type')) {
            $typeMap = [
                'user' => User::class,
                'post' => Post::class,
                'page' => Page::class,
            ];
            if (isset($typeMap[$request->type])) {
                $query->where('banable_type', $typeMap[$request->type]);
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'revoked') {
                $query->where('status', 'revoked');
            } elseif ($request->status === 'expired') {
                $query->where('status', 'active')
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', now());
            }
        }

        $bans = $query->latest()->paginate(10)->withQueryString();

        // Pass all users, posts, pages for autocomplete datalist
        $users = User::select('id', 'name', 'email')->orderBy('name')->get();
        $posts = Post::select('id', 'title', 'slug')->orderBy('title')->get();
        $pages = Page::select('id', 'title', 'slug')->orderBy('title')->get();

        // Support pre-fill from query params (e.g. quick-ban from user list)
        $prefillType = $request->get('prefill_type');
        $prefillIdentifier = $request->get('prefill_identifier');

        return view('admin.bans.index', compact('bans', 'users', 'posts', 'pages', 'prefillType', 'prefillIdentifier'));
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
